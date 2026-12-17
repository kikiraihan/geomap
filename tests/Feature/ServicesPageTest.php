<?php

namespace Tests\Feature;

use App\Models\Service;
use App\Models\ServiceType;
use App\Models\SiteSetting;
use Database\Seeders\ServiceSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ServicesPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_empty_catalog_renders_and_keeps_landing_anchors_in_menu(): void
    {
        $this->get(route('guest.services'))->assertOk()->assertSee('Katalog layanan sedang disiapkan');
        $this->get('/')->assertOk()->assertDontSee('href="'.route('guest.services').'"', false);
    }

    public function test_catalog_groups_services_by_type_with_prices(): void
    {
        $peta = ServiceType::create(['name' => 'Pembuatan Peta', 'sort_order' => 0]);
        $olah = ServiceType::create(['name' => 'Pengolahan Data', 'sort_order' => 1]);
        Service::create(['service_type_id' => $peta->id, 'name' => 'Peta Skripsi', 'price_type' => 'fixed', 'price' => 150000, 'price_unit' => 'per peta', 'duration' => '2–3 hari', 'deliverables' => ['JPG', 'SHP']]);
        Service::create(['service_type_id' => $olah->id, 'name' => 'Analisis Overlay', 'price_type' => 'range', 'price_min' => 300000, 'price_max' => 900000]);
        Service::create(['service_type_id' => $olah->id, 'name' => 'Disembunyikan', 'is_active' => false]);
        Service::create(['service_type_id' => $olah->id, 'name' => 'Tanpa Harga', 'price_type' => 'fixed', 'price' => 1, 'show_price' => false]);

        $res = $this->get(route('guest.services'))->assertOk();
        $res->assertSeeInOrder(['Pembuatan Peta', 'Peta Skripsi', 'Pengolahan Data', 'Analisis Overlay'])
            ->assertSee('Rp 150.000')->assertSee('per peta')->assertSee('2–3 hari')
            ->assertSee('Rp 300.000 – Rp 900.000')
            ->assertSee('id="pembuatan-peta"', false)
            ->assertDontSee('Disembunyikan')
            ->assertSee('Sesuai kebutuhan');

        // Link menu "Layanan" muncul begitu ada layanan aktif.
        $this->get('/')->assertOk()->assertSee('href="'.route('guest.services').'"', false);
    }

    public function test_inactive_type_hides_its_services_and_menu_toggle_works(): void
    {
        $type = ServiceType::create(['name' => 'Rahasia', 'is_active' => false]);
        Service::create(['service_type_id' => $type->id, 'name' => 'Layanan Rahasia']);
        Service::create(['name' => 'Tanpa Tipe']);

        $this->get(route('guest.services'))->assertOk()->assertDontSee('Layanan Rahasia')->assertSee('Tanpa Tipe')->assertSee('Layanan lainnya');

        SiteSetting::set('landing_sections', ['show_services_menu' => false]);
        $this->get('/')->assertOk()->assertDontSee('>Layanan</a>', false);
    }

    public function test_seeder_is_idempotent(): void
    {
        $this->seed(ServiceSeeder::class);
        $this->seed(ServiceSeeder::class);

        $this->assertSame(3, ServiceType::count());
        $this->assertSame(11, Service::count());
        $this->get(route('guest.services'))->assertOk()->assertSee('Peta Penelitian (Skripsi/Tesis)')->assertSee('Paling dicari');
    }

    public function test_specs_are_public_but_internal_cost_is_not(): void
    {
        $s = Service::create([
            'name' => 'Peta Kontur', 'price_type' => 'fixed', 'price' => 200000,
            'specs' => [['label' => 'Skala', 'value' => '1 : 25.000']],
            'cost' => 123457, 'margin_pct' => 40,
        ]);

        $this->assertSame(205762, $s->suggested_price);
        $this->assertSame(38.3, $s->actual_margin_pct);
        $this->assertArrayNotHasKey('cost', $s->toArray());

        // Revisi 2026-12: spesifikasi tampil di halaman detail, listing cukup ringkas.
        $this->get(route('guest.services'))->assertOk()
            ->assertSee(route('guest.services.show', ['slug' => $s->slug]), false)
            ->assertDontSee('123457')->assertDontSee('123.457');
        $this->get(route('guest.services.show', ['slug' => $s->slug]))->assertOk()
            ->assertSee('Skala')->assertSee('1 : 25.000')
            ->assertDontSee('123457')->assertDontSee('123.457');
    }

    public function test_service_detail_page_shows_article_and_related(): void
    {
        $type = ServiceType::create(['name' => 'Foto Udara Drone', 'slug' => 'foto-udara-drone']);
        $s = Service::create([
            'service_type_id' => $type->id, 'name' => 'Orthophoto Kawasan', 'tagline' => 'Peta foto udara tajam.',
            'price_type' => 'range', 'price_min' => 1500000, 'price_max' => 5000000, 'duration' => '3–5 hari',
            'content' => '<h2>Contoh pekerjaan</h2><p>Kami memetakan 40 ha kebun.</p>',
            'meta_description' => 'Orthophoto drone resolusi tinggi.',
        ]);
        Service::create(['service_type_id' => $type->id, 'name' => 'Model 3D Bangunan']);

        $this->get(route('guest.services.show', ['slug' => $s->slug]))->assertOk()
            ->assertSee('<title>Orthophoto Kawasan — Layanan GeoMap.web.id</title>', false)
            ->assertSee('<meta name="description" content="Orthophoto drone resolusi tinggi."/>', false)
            ->assertSee('<h2>Contoh pekerjaan</h2>', false)
            ->assertSee('Rp 1.500.000 – Rp 5.000.000')
            ->assertSee('Model 3D Bangunan');
    }

    public function test_service_detail_without_article_falls_back_and_hidden_ones_404(): void
    {
        $s = Service::create(['name' => 'Digitasi', 'description' => 'Peta cetak jadi vektor.', 'features' => ['Digitasi garis & polygon']]);
        $this->get(route('guest.services.show', ['slug' => $s->slug]))->assertOk()
            ->assertSee('Peta cetak jadi vektor.')->assertSee('Digitasi garis &amp; polygon', false);

        $off = Service::create(['name' => 'Rahasia', 'is_active' => false]);
        $this->get(route('guest.services.show', ['slug' => $off->slug]))->assertNotFound();

        $type = ServiceType::create(['name' => 'Tipe Mati', 'is_active' => false]);
        $s2 = Service::create(['service_type_id' => $type->id, 'name' => 'Di Tipe Mati']);
        $this->get(route('guest.services.show', ['slug' => $s2->slug]))->assertNotFound();
        $this->get('/layanan/tidak-ada')->assertNotFound();
    }
}
