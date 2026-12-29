<?php

namespace App\Support;

use App\Models\Order;
use Illuminate\Http\Request;

/**
 * Bir siparişin kişisel bilgilerini kimin görebileceğine karar verir.
 *
 * Sipariş numarası tek başına yetmez: siparişi veren oturum, hesabın sahibi, yönetim
 * ya da müşteriye giden bağlantıdaki anahtar aranır.
 */
final class SiparisErisimi
{
    private const OTURUM = 'gorulebilen_siparisler';

    public static function ver(Request $request, Order $order): void
    {
        $request->session()->put(self::OTURUM.'.'.$order->id, true);
    }

    public static function var(Request $request, Order $order): bool
    {
        $kullanici = $request->user();
        if ($kullanici && ($kullanici->yoneticiMi() || ($order->user_id && (int) $order->user_id === (int) $kullanici->id))) {
            return true;
        }

        if ($request->session()->has(self::OTURUM.'.'.$order->id)) {
            return true;
        }

        $anahtar = $request->query('t');
        if (is_string($anahtar) && hash_equals(self::anahtar($order), $anahtar)) {
            self::ver($request, $order);

            return true;
        }

        return false;
    }

    /** Müşteriye giden bağlantılara eklenen, tahmin edilemeyen sipariş anahtarı. */
    public static function anahtar(Order $order): string
    {
        return substr(hash_hmac('sha256', 'siparis|'.$order->id.'|'.$order->order_number, (string) config('app.key')), 0, 20);
    }

    /** Siparişin ayrıntılarını açan takip bağlantısı. */
    public static function takipAdresi(Order $order): string
    {
        return route('order.track', ['order_number' => $order->order_number, 't' => self::anahtar($order)]);
    }
}
