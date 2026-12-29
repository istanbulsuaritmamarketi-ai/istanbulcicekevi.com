<?php

namespace Tests\Feature;

use App\Models\Coupon;
use App\Models\Order;
use App\Models\Region;
use App\Models\ServiceRequest;
use App\Models\Setting;
use App\Models\User;
use App\Services\ImageOptimizerService;
use App\Support\DisAdres;
use App\Support\SiparisErisimi;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Testing\TestResponse;
use Illuminate\Validation\ValidationException;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class GuvenlikTest extends TestCase
{
    use RefreshDatabase;

    private const SIZMIS = 'yalnizca-testte-sizmis-sayilan-sifre';

    public function test_sizmis_sifre_dogru_olsa_bile_yonetim_hesabinda_kabul_edilmez(): void
    {
        config(['guvenlik.sizan_sifreler' => [hash('sha256', self::SIZMIS)]]);
        $yonetici = $this->hesap('superadmin', self::SIZMIS);
        $musteri = $this->hesap('customer', self::SIZMIS, 'musteri@ornek.test');

        $this->post(route('login'), ['login' => $yonetici->email, 'password' => self::SIZMIS])->assertSessionHasErrors('login');
        $this->assertGuest();

        $this->post(route('login'), ['login' => $musteri->email, 'password' => self::SIZMIS])->assertSessionHasNoErrors();
        $this->assertAuthenticatedAs($musteri);
    }

    public function test_komut_yonetici_sifresini_degistirir(): void
    {
        $yonetici = $this->hesap('superadmin', self::SIZMIS);

        $this->artisan('admin:sifre', ['eposta' => $yonetici->email])
            ->expectsQuestion('Yeni şifre (en az 12 karakter, yazarken görünmez)', 'Yepyeni-Sifre-2026')
            ->expectsQuestion('Yeni şifre (tekrar)', 'Yepyeni-Sifre-2026')
            ->assertSuccessful();

        $this->assertTrue(Hash::check('Yepyeni-Sifre-2026', $yonetici->fresh()->password));
    }

    public function test_rolu_belirtilmeyen_hesap_musteri_olur(): void
    {
        $hesap = User::create(['name' => 'Yeni', 'email' => 'yeni@ornek.test', 'password' => 'bir-sifre-123']);

        $this->assertSame('customer', $hesap->fresh()->role);
        $this->assertFalse($hesap->fresh()->yoneticiMi());
    }

    public function test_siparis_numarasini_bilen_yabanci_kisisel_bilgileri_goremez(): void
    {
        $siparis = $this->siparis();
        $takip = route('order.track', ['order_number' => $siparis->order_number]);

        $this->get(route('cart.success', $siparis->order_number))->assertRedirect($takip);
        $this->get(route('paytr.fail', $siparis->order_number))->assertRedirect($takip);

        $this->get($takip)->assertOk()
            ->assertSee($siparis->order_number)
            ->assertDontSee('Gizli Sokak')
            ->assertDontSee('Gizli Alıcı');
    }

    public function test_siparis_baglantidaki_anahtarla_acilir(): void
    {
        $siparis = $this->siparis();

        $this->get(route('cart.success', ['order' => $siparis->order_number, 't' => 'yanlis']))->assertRedirect();
        $this->get(route('cart.success', ['order' => $siparis->order_number, 't' => SiparisErisimi::anahtar($siparis)]))
            ->assertOk()->assertSee($siparis->order_number);
    }

    public function test_hesabim_yalnizca_hesabin_kendi_siparislerini_gosterir(): void
    {
        $musteri = $this->hesap('customer', 'Musteri-Sifre-1');
        $musteri->update(['phone' => '05551234567']);
        $yabanci = $this->siparis();
        $kendi = $this->siparis(['user_id' => $musteri->id, 'order_number' => 'ORDKENDI1']);

        $this->actingAs($musteri)->get(route('customer.account'))->assertOk()
            ->assertSee($kendi->order_number)
            ->assertDontSee($yabanci->order_number);
    }

    public function test_odeme_bildirimi_anahtarlar_bosken_kabul_edilmez(): void
    {
        $siparis = $this->siparis();

        $this->bildirim($siparis, 'success', '', '')->assertStatus(400);
        $this->assertSame('Sipariş alındı', $siparis->fresh()->status);
    }

    public function test_gec_gelen_basarisiz_bildirim_odenmis_siparisi_bozmaz(): void
    {
        foreach (['paytr_merchant_id' => '1', 'paytr_merchant_key' => 'anahtar', 'paytr_merchant_salt' => 'tuz'] as $k => $v) {
            Setting::updateOrCreate(['key' => $k], ['value' => $v]);
        }
        $siparis = $this->siparis();

        $this->bildirim($siparis, 'success', 'anahtar', 'tuz')->assertOk();
        $odendi = $siparis->fresh()->status;
        $this->assertSame('Ödeme Alındı (Onaylandı)', $odendi);

        $this->bildirim($siparis, 'failed', 'anahtar', 'tuz')->assertOk();
        $this->assertSame($odendi, $siparis->fresh()->status);
    }

    public function test_ziyaretci_kendi_kuponunu_uretemez(): void
    {
        $musteri = $this->hesap('customer', 'Musteri-Sifre-1');

        $this->actingAs($musteri)->postJson(route('leads.store'), ['phone' => '05551234567', 'coupon_code' => 'BEDAVA100'])->assertOk();

        $this->assertDatabaseMissing((new Coupon)->getTable(), ['code' => 'BEDAVA100']);
    }

    public function test_servis_ve_iletisim_formu_yonetici_alanlarini_kabul_etmez(): void
    {
        $this->post(route('service.store'), [
            'customer_name' => 'Deneme', 'customer_phone' => '05551234567', 'region_id' => $this->bolge()->id,
            'address' => 'Adres', 'service_type' => 'Bakım', 'preferred_date' => now()->addDays(2)->toDateString(),
            'preferred_time' => '09:00', 'service_price' => 9999, 'admin_notes' => 'dışarıdan',
        ])->assertSessionHasNoErrors();
        $talep = ServiceRequest::latest('id')->firstOrFail();
        $this->assertNull($talep->admin_notes);
        $this->assertNotEquals(9999, $talep->service_price);

        $this->post(route('contact.store'), ['name' => 'Deneme', 'phone' => '05551234567', 'message' => 'Merhaba', 'is_read' => 1])
            ->assertSessionHasNoErrors();
        $this->assertDatabaseHas('contact_messages', ['name' => 'Deneme', 'is_read' => 0]);
    }

    public function test_gorsel_olmayan_dosya_ve_kodlu_svg_yuklenemez(): void
    {
        foreach (['resim.jpg' => '<?php echo 1;', 'logo.svg' => '<svg xmlns="http://www.w3.org/2000/svg"><script>alert(1)</script></svg>'] as $ad => $icerik) {
            $yol = tempnam(sys_get_temp_dir(), 'gorsel');
            file_put_contents($yol, $icerik);

            try {
                ImageOptimizerService::optimizeAndStore(new UploadedFile($yol, $ad, null, null, true), 'deneme');
                $this->fail("{$ad} kabul edildi");
            } catch (ValidationException) {
                $this->addToAssertionCount(1);
            }
        }
    }

    #[DataProvider('icAdresler')]
    public function test_panel_ic_ag_adreslerine_istek_atmaz(string $adres): void
    {
        $this->assertFalse(DisAdres::guvenli($adres));
    }

    /** @return array<string, array{string}> */
    public static function icAdresler(): array
    {
        return [
            'yerel' => ['http://127.0.0.1/'],
            'ic ag' => ['http://192.168.1.1/'],
            'bulut ust verisi' => ['http://169.254.169.254/latest/meta-data/'],
            'ipv6 yerel' => ['http://[::1]/'],
            'dosya' => ['file:///etc/passwd'],
        ];
    }

    public function test_guvenlik_basliklari_gonderilir(): void
    {
        $this->get('/')->assertHeader('X-Frame-Options', 'SAMEORIGIN')
            ->assertHeader('X-Content-Type-Options', 'nosniff')
            ->assertHeader('Content-Security-Policy');
    }

    public function test_gorsel_rotasi_klasor_disina_cikamaz(): void
    {
        foreach (['..%2f..%2f..%2f..%2fcomposer.json', '../../../../composer.json', '..%2f..%2findex.php'] as $yol) {
            $this->get('/storage/products/'.$yol)->assertNotFound();
        }
    }

    private function hesap(string $rol, string $sifre, string $eposta = 'yonetici@ornek.test'): User
    {
        return User::factory()->create([
            'email' => $eposta, 'password' => $sifre, 'role' => $rol, 'is_admin' => $rol === 'superadmin',
        ]);
    }

    private function bolge(): Region
    {
        return Region::first() ?? Region::create(['name' => 'Deneme', 'slug' => 'deneme', 'is_active' => true]);
    }

    /** @param  array<string, mixed>  $ek */
    private function siparis(array $ek = []): Order
    {
        $siparis = new Order;
        $siparis->forceFill([
            'order_number' => 'ORDGIZLI1',
            'customer_name' => 'Gizli Alıcı',
            'customer_phone' => '05551234567',
            'address' => 'Gizli Sokak No: 1',
            'region_id' => $this->bolge()->id,
            'total_amount' => 100,
            'status' => 'Sipariş alındı',
            ...$ek,
        ])->save();

        return $siparis;
    }

    private function bildirim(Order $siparis, string $durum, string $anahtar, string $tuz): TestResponse
    {
        return $this->post(route('paytr.callback'), [
            'merchant_oid' => $siparis->order_number,
            'status' => $durum,
            'total_amount' => '10000',
            'hash' => base64_encode(hash_hmac('sha256', $siparis->order_number.$tuz.$durum.'10000', $anahtar, true)),
        ]);
    }
}
