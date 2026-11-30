<?php

namespace Tests\Feature;

use App\Models\Blog;
use App\Models\Product;
use App\Models\SiteSetting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LandingPageTest extends TestCase
{
    use RefreshDatabase;

    private function product(array $attributes = []): Product
    {
        return Product::create(array_merge([
            'name' => 'GeoMap Viewer',
            'status' => 'soon',
            'tagline' => 'Peta interaktif di browser',
            'is_active' => true,
        ], $attributes));
    }

    public function test_home_renders_with_no_settings_at_all(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Jasa Pembuatan Peta')
            ->assertSee('<link rel="canonical"', false)
            ->assertSee('meta name="description"', false);
    }

    public function test_home_keeps_seo_values_from_admin(): void
    {
        SiteSetting::set('seo_home', ['title' => 'Judul SEO Khusus', 'description' => 'Deskripsi SEO khusus'], 'seo');

        $this->get('/')
            ->assertOk()
            ->assertSee('<title>Judul SEO Khusus</title>', false)
            ->assertSee('Deskripsi SEO khusus');
    }

    public function test_active_products_appear_on_home_and_products_page(): void
    {
        $this->product();

        $this->get('/')->assertOk()->assertSee('GeoMap Viewer')->assertSee(route('guest.products'));
        $this->get(route('guest.products'))->assertOk()->assertSee('GeoMap Viewer')->assertSee('Peta interaktif di browser');
    }

    public function test_inactive_products_are_hidden(): void
    {
        $this->product(['is_active' => false]);

        $this->get('/')->assertOk()->assertDontSee('GeoMap Viewer')->assertDontSee('id="produk"', false);
        $this->get(route('guest.products'))->assertOk()->assertDontSee('GeoMap Viewer');
    }

    public function test_products_section_and_menu_can_be_switched_off(): void
    {
        $this->product();
        SiteSetting::set('landing_sections', ['show_products' => false, 'show_products_menu' => false]);

        $this->get('/')
            ->assertOk()
            ->assertDontSee('id="produk"', false)
            ->assertDontSee('href="'.route('guest.products').'" ', false);
    }

    public function test_tools_modal_follows_admin_toggle(): void
    {
        $this->get('/')->assertOk()->assertSee('gm-tools-modal', false);

        SiteSetting::set('landing_tools', ['enabled' => false]);

        $this->get('/')->assertOk()->assertDontSee('gm-tools-modal', false);
    }

    public function test_legacy_string_order_steps_still_render(): void
    {
        SiteSetting::set('landing_order_process', ['steps' => ['Client berkonsultasi tentang peta.', 'Peta dikirim ke client.']]);

        $this->get('/')->assertOk()->assertSee('Client berkonsultasi tentang peta.')->assertSee('Peta dikirim ke client.');
    }

    public function test_latest_blog_posts_are_listed(): void
    {
        Blog::create(['title' => 'Cara membuat peta kontur', 'text' => '<p>isi</p>', 'is_published' => true]);

        $this->get('/')->assertOk()->assertSee('Cara membuat peta kontur');
    }

    public function test_slug_is_generated_and_unique(): void
    {
        $a = $this->product();
        $b = $this->product();

        $this->assertSame('geomap-viewer', $a->slug);
        $this->assertSame('geomap-viewer-2', $b->slug);
    }

    public function test_about_gallery_uses_admin_photos_or_defaults(): void
    {
        $this->get('/')->assertOk()->assertSee('data-gallery', false)->assertSee('images/tim/all.jpg', false);

        SiteSetting::set('landing_about', [
            'heading' => 'Cerita kami',
            'paragraph_1' => '<p>Bab satu</p>',
            'gallery' => [
                ['image' => 'landing/gallery/a.jpg', 'caption' => 'Pengukuran GPS', 'place' => 'Gowa'],
                ['image' => 'landing/gallery/b.jpg', 'caption' => 'Terbang drone', 'place' => 'Maros'],
            ],
        ]);

        $this->get('/')->assertOk()
            ->assertSee('Pengukuran GPS')->assertSee('landing/gallery/b.jpg', false)
            ->assertSee('Bab satu', false)->assertSee('data-lightbox', false)
            ->assertDontSee('images/tim/all.jpg', false);
    }

    public function test_clients_section_is_hidden_without_clients(): void
    {
        $this->get('/')->assertOk()->assertDontSee('id="klien"', false);
    }

    public function test_clients_section_renders_configured_clients(): void
    {
        SiteSetting::set('landing_clients', [
            'heading' => 'Dipercaya oleh instansi',
            'description' => '',
            'items' => [
                ['name' => 'PT Bumi Raya Sejahtera', 'url' => 'https://example.com', 'logo' => null],
                ['name' => 'Dinas Tata Ruang', 'url' => null, 'logo' => null],
            ],
        ]);

        $this->get('/')
            ->assertOk()
            ->assertSee('id="klien"', false)
            ->assertSee('Dipercaya oleh instansi')
            ->assertSee('PT Bumi Raya Sejahtera')
            ->assertSee('href="https://example.com"', false)
            ->assertSee('>BRS<', false)
            ->assertSee('Dinas Tata Ruang');
    }

    public function test_clients_section_can_be_switched_off(): void
    {
        SiteSetting::set('landing_clients', ['items' => [['name' => 'Dinas Tata Ruang']]]);
        SiteSetting::set('landing_sections', ['show_clients' => false]);

        $this->get('/')->assertOk()->assertDontSee('id="klien"', false)->assertDontSee('Dinas Tata Ruang');
    }
}
