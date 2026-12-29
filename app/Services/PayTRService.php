<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Setting;
use App\Support\SiparisErisimi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class PayTRService
{
    protected array $settings;

    public function __construct()
    {
        $this->settings = Setting::query()->pluck('value', 'key')->toArray();
    }

    public function refreshSettings(): void
    {
        $this->settings = Setting::query()->pluck('value', 'key')->toArray();
    }

    public function getMerchantId(): string
    {
        return trim((string) ($this->settings['paytr_merchant_id'] ?? env('PAYTR_MERCHANT_ID', '')));
    }

    public function getMerchantKey(): string
    {
        return trim((string) ($this->settings['paytr_merchant_key'] ?? env('PAYTR_MERCHANT_KEY', '')));
    }

    public function getMerchantSalt(): string
    {
        return trim((string) ($this->settings['paytr_merchant_salt'] ?? env('PAYTR_MERCHANT_SALT', '')));
    }

    public function isTestMode(): bool
    {
        if (isset($this->settings['paytr_test_mode'])) {
            return (string) $this->settings['paytr_test_mode'] === '1';
        }
        if (isset($this->settings['paytr_mode'])) {
            return $this->settings['paytr_mode'] === 'test';
        }
        return (string) env('PAYTR_TEST_MODE', '1') === '1';
    }

    /**
     * PayTR anahtarlarının girilip girilmediğini kontrol et.
     */
    public function isConfigured(): bool
    {
        $id = $this->getMerchantId();
        $key = $this->getMerchantKey();
        $salt = $this->getMerchantSalt();

        return $id !== '' && $key !== '' && $salt !== ''
            && $id !== 'test_merchant_id'
            && $key !== 'test_merchant_key'
            && $salt !== 'test_merchant_salt';
    }

    /**
     * PayTR ödeme seçeneği müşterilere açık mı?
     */
    public function isEnabled(): bool
    {
        $active = ($this->settings['paytr_active'] ?? '0') === '1';
        return $active && $this->isConfigured();
    }

    /**
     * PayTR iFrame ödeme tokenı ve güvenli yönlendirme URL'si oluşturur.
     *
     * @return array{success: bool, status: string, token?: string, payment_url?: string, iframe_url?: string, reason?: string, error?: string}
     */
    public function createPaymentToken(Order $order, array $cart = [], string $userIp = ''): array
    {
        $this->refreshSettings();

        if (! $this->isConfigured()) {
            $msg = 'PayTR entegrasyon anahtarları (Merchant ID, Key veya Salt) henüz tanımlanmamış.';
            return [
                'success' => false,
                'status' => 'failed',
                'reason' => $msg,
                'error' => $msg,
            ];
        }

        $merchantId = $this->getMerchantId();
        $merchantKey = $this->getMerchantKey();
        $merchantSalt = $this->getMerchantSalt();

        $resolvedIp = $this->resolveClientIp($userIp);

        // PayTR merchant_oid yalnızca alfanümerik karakter kabul eder (tire "-" olmamalıdır)
        $merchantOid = str_replace('-', '', (string) $order->order_number);

        $email = trim((string) ($order->customer_email ?: ($order->user?->email ?: ($order->customer?->email ?: ''))));
        if ($email === '' || ! filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $email = 'musteri@istanbulcicekevi.com';
        }

        $paymentAmount = (int) round(((float) $order->total_amount) * 100); // Kuruş cinsinden
        $userName = mb_substr(trim((string) ($order->sender_name ?: ($order->customer_name ?: 'Değerli Müşteri'))), 0, 60);
        $userAddress = mb_substr(trim((string) ($order->address ?: 'İstanbul')), 0, 400);
        $userPhone = preg_replace('/[^0-9]/', '', (string) ($order->sender_phone ?: ($order->customer_phone ?: '05000000000')));
        if (strlen($userPhone) < 10) {
            $userPhone = '05000000000';
        }

        // Sepet içeriğini PayTR formatında hazırla ve kupon/tutar uyuşmazlığını önle
        $basketItems = [];
        $basketSumKurus = 0;

        if (! empty($cart)) {
            foreach ($cart as $item) {
                $unit = (float) ($item['price'] ?? 0);
                $qty = max(1, (int) ($item['quantity'] ?? 1));
                $basketItems[] = [
                    mb_substr((string) ($item['name'] ?? 'Çiçek Tasarımı'), 0, 100),
                    number_format($unit, 2, '.', ''),
                    $qty,
                ];
                $basketSumKurus += (int) round($unit * 100) * $qty;
            }
        } else {
            $order->loadMissing('items.product');
            foreach ($order->items as $item) {
                $unit = (float) $item->unit_price;
                $qty = max(1, (int) $item->quantity);
                $title = $item->custom_title ?: ($item->product?->name ?? 'Çiçek Tasarımı');
                $basketItems[] = [
                    mb_substr((string) $title, 0, 100),
                    number_format($unit, 2, '.', ''),
                    $qty,
                ];
                $basketSumKurus += (int) round($unit * 100) * $qty;
            }
        }

        // İndirim kuponu / küsürat farkı varsa PayTR toplam doğrulamasının geçmesi için netleştir
        if (empty($basketItems) || abs($basketSumKurus - $paymentAmount) > 1) {
            $basketItems = [[
                'İstanbul Çiçek Evi Çiçek Siparişi (' . $order->order_number . ')',
                number_format((float) $order->total_amount, 2, '.', ''),
                1,
            ]];
        }

        $userBasket = base64_encode(json_encode($basketItems, JSON_UNESCAPED_UNICODE));

        $merchantOkUrl = route('cart.success', ['order' => $order->order_number, 't' => SiparisErisimi::anahtar($order)]);
        $merchantFailUrl = route('paytr.fail', ['order' => $order->order_number, 't' => SiparisErisimi::anahtar($order)]);

        $maxInstallment = (int) ($this->settings['paytr_max_installment'] ?? 12);
        $noInstallment = $maxInstallment === 0 ? 1 : 0;
        $currency = 'TL';
        $testMode = $this->isTestMode() ? '1' : '0';

        // HMAC-SHA256 Token İmzası
        $hashStr = $merchantId . $resolvedIp . $merchantOid . $email . $paymentAmount . $userBasket . $noInstallment . $maxInstallment . $currency . $testMode;
        $paytrToken = base64_encode(hash_hmac('sha256', $hashStr . $merchantSalt, $merchantKey, true));

        $postData = [
            'merchant_id' => $merchantId,
            'user_ip' => $resolvedIp,
            'merchant_oid' => $merchantOid,
            'email' => $email,
            'payment_amount' => $paymentAmount,
            'paytr_token' => $paytrToken,
            'user_basket' => $userBasket,
            'debug_on' => $this->isTestMode() ? 1 : 0,
            'no_installment' => $noInstallment,
            'max_installment' => $maxInstallment,
            'user_name' => $userName,
            'user_address' => $userAddress,
            'user_phone' => $userPhone,
            'merchant_ok_url' => $merchantOkUrl,
            'merchant_fail_url' => $merchantFailUrl,
            'timeout_limit' => 30,
            'currency' => $currency,
            'test_mode' => $testMode,
            'lang' => 'tr',
        ];

        try {
            $response = Http::asForm()->timeout(20)->post('https://www.paytr.com/odeme/api/get-token', $postData);
            $result = $response->json();

            if (isset($result['status']) && $result['status'] === 'success') {
                return [
                    'success' => true,
                    'status' => 'success',
                    'token' => $result['token'],
                    'payment_url' => 'https://www.paytr.com/odeme/guvenli/' . $result['token'],
                    'iframe_url' => 'https://www.paytr.com/odeme/guvenli/' . $result['token'],
                ];
            }

            $reason = $result['reason'] ?? ('PayTR token oluşturulamadı (HTTP ' . $response->status() . ').');
            Log::error('PayTR Token Alınamadı', [
                'reason' => $reason,
                'response' => $result,
                'order_id' => $order->id,
                'order_number' => $order->order_number,
            ]);

            return [
                'success' => false,
                'status' => 'failed',
                'reason' => $reason,
                'error' => $reason,
            ];
        } catch (\Throwable $e) {
            Log::error('PayTR İstek Hatası: ' . $e->getMessage());
            $msg = 'PayTR sunucusuna bağlanırken hata oluştu: ' . $e->getMessage();

            return [
                'success' => false,
                'status' => 'failed',
                'reason' => $msg,
                'error' => $msg,
            ];
        }
    }

    /**
     * Geriye dönük uyumluluk için alias
     */
    public function createPaymentUrl(Order $order, array $cart, string $userIp): array
    {
        return $this->createPaymentToken($order, $cart, $userIp);
    }

    /**
     * Admin panelinden PayTR API bilgilerinin çalışıp çalışmadığını test eder.
     *
     * @return array{success: bool, message: string}
     */
    public function testConnection(string $userIp): array
    {
        $this->refreshSettings();

        if (! $this->isConfigured()) {
            return [
                'success' => false,
                'message' => 'PayTR Merchant ID, Merchant Key veya Merchant Salt henüz girilmemiş. Lütfen önce mağaza bilgilerinizi kaydedin.',
            ];
        }

        $merchantId = $this->getMerchantId();
        $merchantKey = $this->getMerchantKey();
        $merchantSalt = $this->getMerchantSalt();
        $resolvedIp = $this->resolveClientIp($userIp);

        $merchantOid = 'TEST' . date('YmdHis') . rand(10, 99);
        $email = $this->settings['email'] ?? ($this->settings['contact_email'] ?? 'info@istanbulcicekevi.com');
        $paymentAmount = 100; // 1.00 TL test tutarı
        $userBasketBase64 = base64_encode(json_encode([['PayTR Bağlantı Testi', '1.00', 1]], JSON_UNESCAPED_UNICODE));
        $testMode = '1';

        $hashStr = $merchantId . $resolvedIp . $merchantOid . $email . $paymentAmount . $userBasketBase64 . '0' . '0' . 'TL' . $testMode;
        $paytrToken = base64_encode(hash_hmac('sha256', $hashStr . $merchantSalt, $merchantKey, true));

        try {
            $response = Http::timeout(15)->asForm()->post('https://www.paytr.com/odeme/api/get-token', [
                'merchant_id' => $merchantId,
                'user_ip' => $resolvedIp,
                'merchant_oid' => $merchantOid,
                'email' => $email,
                'payment_amount' => $paymentAmount,
                'paytr_token' => $paytrToken,
                'user_basket' => $userBasketBase64,
                'debug_on' => 1,
                'no_installment' => 0,
                'max_installment' => 0,
                'user_name' => 'Bağlantı Testi',
                'user_address' => $this->settings['address'] ?? 'İstanbul',
                'user_phone' => '05550000000',
                'merchant_ok_url' => route('home'),
                'merchant_fail_url' => route('home'),
                'timeout_limit' => 30,
                'currency' => 'TL',
                'test_mode' => $testMode,
                'lang' => 'tr',
            ]);

            $result = $response->json();

            if (isset($result['status']) && $result['status'] === 'success') {
                return [
                    'success' => true,
                    'message' => 'PayTR bağlantısı başarılı! API anahtarlarınız doğrulandı ve geçerli iFrame ödeme tokenı alındı.',
                ];
            }

            return [
                'success' => false,
                'message' => 'PayTR API reddetti: ' . ($result['reason'] ?? ('HTTP ' . $response->status())),
            ];
        } catch (\Throwable $e) {
            return [
                'success' => false,
                'message' => 'PayTR sunucusuna erişilemedi: ' . $e->getMessage(),
            ];
        }
    }

    /**
     * Cloudflare / Proxy arkasındaki gerçek istemci IPv4 adresini çözer (PayTR IPv4 zorunludur).
     */
    private function resolveClientIp(string $userIp): string
    {
        foreach (['HTTP_CF_CONNECTING_IP', 'HTTP_X_FORWARDED_FOR', 'HTTP_X_REAL_IP'] as $header) {
            if (! empty($_SERVER[$header])) {
                $candidate = trim(explode(',', (string) $_SERVER[$header])[0]);
                if (filter_var($candidate, FILTER_VALIDATE_IP, FILTER_FLAG_IPV4)) {
                    return $candidate;
                }
            }
        }

        if (filter_var($userIp, FILTER_VALIDATE_IP, FILTER_FLAG_IPV4)) {
            return $userIp;
        }

        return '127.0.0.1';
    }

    /**
     * Webhook Bildiriminin (Callback) HMAC-SHA256 İmzasını Doğrula
     */
    public function verifyCallbackHash(string $merchantOid, string $status, string $totalAmount, string $receivedHash): bool
    {
        if (! $this->isConfigured()) {
            return false;
        }

        $expectedHash = base64_encode(hash_hmac(
            'sha256',
            $merchantOid . $this->getMerchantSalt() . $status . $totalAmount,
            $this->getMerchantKey(),
            true
        ));

        return hash_equals($expectedHash, $receivedHash);
    }

    public function verifyCallback(Request $request): bool
    {
        $post = $request->all();
        if (empty($post['merchant_oid']) || empty($post['status']) || empty($post['total_amount']) || empty($post['hash'])) {
            return false;
        }

        return $this->verifyCallbackHash(
            (string) $post['merchant_oid'],
            (string) $post['status'],
            (string) $post['total_amount'],
            (string) $post['hash']
        );
    }
}
