<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\Region;
use App\Models\Setting;
use App\Models\User;
use App\Services\PayTRService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class PaytrAndLegalTest extends TestCase
{
    use RefreshDatabase;

    public function test_legal_pages_render_and_footer_has_paytr_requirements(): void
    {
        $routes = [
            route('legal.kvkk'),
            route('legal.distance_sales'),
            route('legal.pre_information'),
            route('legal.delivery_returns'),
            route('legal.privacy'),
            route('legal.cookies'),
            '/sayfa/gizlilik-politikasi',
        ];

        foreach ($routes as $url) {
            $response = $this->get($url);
            $response->assertStatus(200);
        }

        $home = $this->get(route('home'));
        $home->assertStatus(200)
            ->assertDontSee('<title>Laravel</title>', false)
            ->assertSee('İstanbul Çiçek Evi')
            ->assertSee('Mesafeli Satış Sözleşmesi')
            ->assertSee('Ön Bilgilendirme Formu')
            ->assertSee('KVKK')
            ->assertSee('Teslimat')
            ->assertSee('VISA')
            ->assertSee('Mastercard')
            ->assertSee('TROY')
            ->assertSee('PayTR 256-Bit SSL');

        $this->get(route('login'))
            ->assertStatus(200)
            ->assertDontSee('<title>Laravel</title>', false)
            ->assertSee('İstanbul Çiçek Evi');
    }

    public function test_admin_can_manage_legal_texts_and_paytr_settings(): void
    {
        $admin = User::factory()->create([
            'is_admin' => true,
            'role' => 'superadmin',
        ]);

        $this->actingAs($admin)
            ->get(route('dashboard'))
            ->assertStatus(200)
            ->assertDontSee('<title>Laravel</title>', false)
            ->assertSee('Yönetim Paneli');

        $this->actingAs($admin)
            ->get(route('admin.legal.index'))
            ->assertStatus(200)
            ->assertSee('KVKK Aydınlatma Metni');

        $this->actingAs($admin)
            ->post(route('admin.legal.store'), [
                'legal_kvkk_content' => '## Özel KVKK Test Başlığı',
                'company_name' => 'İstanbul Çiçek Evi A.Ş.',
                'tax_office' => 'Kadıköy',
                'tax_number' => '1234567890',
                'mersis_number' => '0123456789000019',
            ])
            ->assertRedirect();

        $this->get(route('legal.kvkk'))
            ->assertStatus(200)
            ->assertSee('Özel KVKK Test Başlığı');

        $this->get(route('contact'))
            ->assertStatus(200)
            ->assertSee('Kadıköy')
            ->assertSee('0123456789000019');

        Http::fake([
            'https://www.paytr.com/odeme/api/get-token' => Http::response([
                'status' => 'success',
                'token' => 'test-paytr-token-123',
            ], 200),
        ]);

        $this->actingAs($admin)
            ->post(route('admin.marketing.store'), [
                'paytr_active' => '1',
                'paytr_test_mode' => '1',
                'paytr_merchant_id' => '999999',
                'paytr_merchant_key' => 'secretkey123',
                'paytr_merchant_salt' => 'secretsalt456',
                'paytr_max_installment' => '6',
            ])
            ->assertRedirect();

        $this->actingAs($admin)
            ->post(route('admin.marketing.payment.test'))
            ->assertRedirect(route('admin.marketing.payment'))
            ->assertSessionHas('success');
    }

    public function test_checkout_requires_legal_acceptances_and_handles_paytr_flow_and_callback(): void
    {
        $category = Category::create([
            'name' => 'Güller',
            'slug' => 'guller',
            'is_active' => true,
        ]);

        $product = Product::create([
            'category_id' => $category->id,
            'name' => 'Kırmızı Gül Buketi',
            'slug' => 'kirmizi-gul-buketi',
            'price' => 750,
            'is_active' => true,
            'in_stock' => true,
        ]);

        $region = Region::create([
            'name' => 'Kadıköy',
            'is_active' => true,
        ]);

        Setting::setValue('paytr_active', '1');
        Setting::setValue('paytr_test_mode', '1');
        Setting::setValue('paytr_merchant_id', '999999');
        Setting::setValue('paytr_merchant_key', 'secretkey123');
        Setting::setValue('paytr_merchant_salt', 'secretsalt456');

        $cart = [
            $product->id => [
                'id' => $product->id,
                'name' => $product->name,
                'price' => 750,
                'quantity' => 1,
                'image' => null,
                'slug' => $product->slug,
            ],
        ];

        // Onay kutucukları olmadan doğrulama hatası vermeli
        $this->withSession(['cart' => $cart])
            ->post(route('checkout.process'), [
                'customer_name' => 'Ahmet Yılmaz',
                'customer_phone' => '05551112233',
                'address' => 'Bağdat Cad. No: 10',
                'region_id' => $region->id,
                'payment_method' => 'paytr',
            ])
            ->assertSessionHasErrors(['terms_accepted', 'flower_freshness_accepted']);

        Http::fake([
            'https://www.paytr.com/odeme/api/get-token' => Http::response([
                'status' => 'success',
                'token' => 'iframe-token-xyz',
            ], 200),
        ]);

        // Yasal onaylarla sipariş oluşturulduğunda PayTR iFrame ekranına yönlendirmeli
        $checkoutRes = $this->withSession(['cart' => $cart])
            ->post(route('checkout.process'), [
                'customer_name' => 'Ahmet Yılmaz',
                'customer_phone' => '05551112233',
                'customer_email' => 'ahmet@example.com',
                'address' => 'Bağdat Cad. No: 10',
                'region_id' => $region->id,
                'payment_method' => 'paytr',
                'terms_accepted' => '1',
                'flower_freshness_accepted' => '1',
            ]);

        $order = Order::firstOrFail();
        $checkoutRes->assertRedirect(route('paytr.iframe', $order->order_number));

        $this->get(route('paytr.iframe', $order->order_number))
            ->assertStatus(200)
            ->assertSee('https://www.paytr.com/odeme/guvenli/iframe-token-xyz');

        // PayTR HMAC Callback Doğrulama Testi (Alfanümerik / Tiresiz merchant_oid ile)
        $merchantOid = str_replace('-', '', $order->order_number);
        $totalAmount = '75000';
        $hash = base64_encode(hash_hmac('sha256', $merchantOid . 'secretsalt456' . 'success' . $totalAmount, 'secretkey123', true));

        $this->post(route('paytr.callback'), [
            'merchant_oid' => $merchantOid,
            'status' => 'success',
            'total_amount' => $totalAmount,
            'hash' => $hash,
        ])->assertStatus(200)->assertSee('OK');

        $order->refresh();
        $this->assertEquals('Ödeme Alındı (Onaylandı)', $order->status);
        $this->assertEquals('paid', $order->payment_status);
    }

    public function test_bank_transfer_iban_payment_is_removed_from_checkout_admin_and_rejected(): void
    {
        $admin = User::factory()->create([
            'is_admin' => true,
            'role' => 'superadmin',
        ]);

        $category = Category::create([
            'name' => 'Güller',
            'slug' => 'guller-iban-test',
            'is_active' => true,
        ]);

        $product = Product::create([
            'category_id' => $category->id,
            'name' => 'Özel Buket',
            'slug' => 'ozel-buket-iban-test',
            'price' => 900,
            'is_active' => true,
            'in_stock' => true,
        ]);

        $region = Region::create([
            'name' => 'Kadıköy',
            'is_active' => true,
        ]);

        Setting::setValue('bank_iban', 'TR000000000000000000000000');

        $cart = [
            $product->id => [
                'id' => $product->id,
                'name' => $product->name,
                'price' => 900,
                'quantity' => 1,
                'image' => null,
                'slug' => $product->slug,
            ],
        ];

        $this->withSession(['cart' => $cart])
            ->get(route('cart.index'))
            ->assertStatus(200)
            ->assertDontSee('Havale');

        $this->withSession(['cart' => $cart])
            ->get(route('checkout'))
            ->assertStatus(200)
            ->assertDontSee('bank_transfer')
            ->assertDontSee('IBAN')
            ->assertDontSee('Banka Havalesi')
            ->assertSee('Kapıda Ödeme');

        $this->withSession(['cart' => $cart])
            ->post(route('checkout.process'), [
                'customer_name' => 'Ayşe Demir',
                'customer_phone' => '05551112233',
                'address' => 'Moda Cad. No: 5',
                'region_id' => $region->id,
                'payment_method' => 'bank_transfer',
                'terms_accepted' => '1',
                'flower_freshness_accepted' => '1',
            ])
            ->assertSessionHasErrors(['payment_method']);

        $this->actingAs($admin)
            ->get(route('admin.marketing.payment'))
            ->assertStatus(200)
            ->assertDontSee('bank_iban')
            ->assertDontSee('IBAN Numarası')
            ->assertSee('Kapıda Ödeme Seçeneği');

        $this->actingAs($admin)
            ->get(route('dashboard'))
            ->assertStatus(200)
            ->assertDontSee('API testi &amp; IBAN', false);
    }
}
