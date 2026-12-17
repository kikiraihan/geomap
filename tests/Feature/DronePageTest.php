<?php

namespace Tests\Feature;

use App\Models\Service;
use App\Models\ServiceType;
use App\Models\SiteSetting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Halaman /pemetaan-drone (revisi 2026-12) + ticker klien di landing.
 */
class DronePageTest extends TestCase
{
    use RefreshDatabase;

    public function test_drone_page_renders_defaults_scene_and_menu_link(): void
    {
        $this->get(route('guest.drone'))->assertOk()
            ->assertSee('<title>Pemetaan Drone — Jasa Foto Udara &amp; Fotogrametri | GeoMap.web.id</title>', false)
            ->assertSee('<link rel="canonical"', false)
            ->assertSee('data-drone-scene', false)
            ->assertSee('js/geomap/drone-scene.js', false)
            ->assertSee('Orthophoto / Orthomosaic')
            ->assertSee('Pertanyaan umum')
            ->assertDontSee('id="paket"', false);

        $this->get('/')->assertOk()->assertSee('href="'.route('guest.drone').'"', false);
    }

    public function test_drone_packages_come_from_drone_service_type(): void
    {
        $drone = ServiceType::create(['name' => 'Foto Udara Drone', 'slug' => 'foto-udara-drone']);
        $peta = ServiceType::create(['name' => 'Pembuatan Peta']);
        Service::create(['service_type_id' => $drone->id, 'name' => 'Orthophoto 10 ha', 'duration' => '2 hari']);
        Service::create(['service_type_id' => $peta->id, 'name' => 'Peta Skripsi']);

        $this->get(route('guest.drone'))->assertOk()
            ->assertSee('id="paket"', false)->assertSee('Orthophoto 10 ha')->assertDontSee('Peta Skripsi');

        // Tipe dipilih manual dari admin.
        SiteSetting::set('landing_drone_page', ['service_type_id' => $peta->id], 'landing');
        $this->get(route('guest.drone'))->assertOk()->assertSee('Peta Skripsi')->assertDontSee('Orthophoto 10 ha');
    }

    public function test_admin_texts_override_and_empty_fields_hide(): void
    {
        SiteSetting::set('landing_drone_page', [
            'title' => 'Foto Udara GeoMap', 'title_highlight' => '', 'faq' => [], 'show_outputs' => false,
        ], 'landing');
        SiteSetting::set('landing_sections', ['show_drone_menu' => false], 'landing');

        $this->get(route('guest.drone'))->assertOk()
            ->assertSee('Foto Udara GeoMap')
            ->assertDontSee('dari udara jadi peta siap pakai.')
            ->assertDontSee('Pertanyaan umum')
            ->assertDontSee('Orthophoto / Orthomosaic')
            ->assertSee('Kenapa pakai drone?');

        // Menu atas & menu HP tidak memuat link lagi; footer tetap menautkan halaman (SEO).
        $html = $this->get('/')->assertOk()->getContent();
        $this->assertSame(1, substr_count($html, 'href="'.route('guest.drone').'"'));
    }

    public function test_clients_ticker_duplicates_list_for_loop(): void
    {
        SiteSetting::set('landing_clients', ['items' => [['name' => 'Dinas PU'], ['name' => 'Universitas X']]], 'landing');

        $html = $this->get('/')->assertOk()->assertSee('client-ticker', false)->getContent();
        $this->assertSame(2, substr_count($html, '<ul class="client-row"'));
        $this->assertSame(1, preg_match_all('/<ul class="client-row"\s+aria-hidden="true"/', $html));
    }
}
