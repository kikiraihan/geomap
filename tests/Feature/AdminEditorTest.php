<?php

namespace Tests\Feature;

use App\Filament\RichEditor\RichEditorPreset;
use App\Models\Blog;
use App\Models\Service;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Revisi 2026-12: editor artikel lengkap (Blog & Layanan) + tab "Halaman Drone".
 */
class AdminEditorTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->create();
    }

    public function test_admin_forms_render_with_full_editor(): void
    {
        $this->actingAs($this->admin());

        $this->get('/admin/blogs/create')->assertOk()->assertSee('Isi Artikel');
        $this->get('/admin/services/create')->assertOk()->assertSee('Artikel layanan')->assertSee('Gambar sampul');
        $this->get('/admin/manage-landing-page')->assertOk()->assertSee('Halaman Drone');

        $blog = Blog::create(['title' => 'Uji', 'text' => '<p>Halo</p>', 'is_published' => true]);
        $this->get("/admin/blogs/{$blog->id}/edit")->assertOk();
        $service = Service::create(['name' => 'Uji Layanan', 'content' => '<p>Isi</p>']);
        $this->get("/admin/services/{$service->id}/edit")->assertOk();
    }

    public function test_legacy_html_is_rendered_unchanged(): void
    {
        $html = '<p style="color:red">Artikel lama <iframe src="https://www.youtube.com/embed/x"></iframe></p>';
        $this->assertSame($html, RichEditorPreset::render($html));
    }

    public function test_custom_blocks_render_escaped_and_whitelisted(): void
    {
        $config = fn (array $c) => htmlspecialchars(json_encode($c), ENT_QUOTES);
        $html = '<p>Pembuka</p>'
            .'<div data-type="customBlock" data-id="gm_image" data-config="'.$config([
                'image' => 'attachments/peta.jpg', 'width' => '33', 'align' => 'right',
                'caption' => 'Peta <script>alert(1)</script>', 'url' => 'javascript:alert(1)',
            ]).'"></div>'
            .'<div data-type="customBlock" data-id="gm_gallery" data-config="'.$config([
                'images' => [['image' => 'attachments/a.jpg', 'caption' => 'A'], ['image' => 'attachments/b.jpg', 'caption' => 'B']],
                'ratio' => '16/9; background:url(x)', 'gap' => true,
            ]).'"></div>'
            .'<p onclick="evil()">Penutup</p>';

        $out = RichEditorPreset::render($html);

        $this->assertStringContainsString('class="gm-figure gm-align-right" style="--w:33%"', $out);
        $this->assertStringContainsString('/blog-images/attachments/peta.jpg', $out);
        $this->assertStringNotContainsString('<script>', $out);
        $this->assertStringNotContainsString('javascript:', $out);
        $this->assertStringContainsString('class="gm-gallery is-cropped" style="--cols:2;--ratio:4/3"', $out);
        $this->assertStringNotContainsString('background:url', $out);
        $this->assertStringNotContainsString('onclick', $out);
        $this->assertStringContainsString('Penutup', $out);
    }

    public function test_blog_detail_renders_custom_blocks(): void
    {
        $config = htmlspecialchars(json_encode(['images' => [['image' => 'attachments/a.jpg'], ['image' => 'attachments/b.jpg']], 'ratio' => 'auto']), ENT_QUOTES);
        $blog = Blog::create([
            'title' => 'Dua Gambar', 'is_published' => true,
            'text' => '<p>Teks</p><div data-type="customBlock" data-id="gm_gallery" data-config="'.$config.'"></div>',
        ]);

        $this->get(route('guest.blog.show', ['id' => $blog->id]))->assertOk()
            ->assertSee('class="gm-gallery" style="--cols:2"', false)
            ->assertSee('css/geomap/article.css', false);
    }
}
