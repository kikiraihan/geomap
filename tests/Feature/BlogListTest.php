<?php

namespace Tests\Feature;

use App\Models\Blog;
use App\Support\BlogThumbnail;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class BlogListTest extends TestCase
{
    use RefreshDatabase;

    private function article(string $title, array $attrs = []): Blog
    {
        return Blog::create(array_merge(['title' => $title, 'text' => str_repeat('kata ', 600), 'is_published' => true], $attrs));
    }

    public function test_blog_list_renders_index_and_keeps_seo(): void
    {
        $this->article('Artikel Pertama');
        $this->article('Artikel Kedua');
        $this->article('Draf Rahasia', ['is_published' => false]);

        $this->get(route('guest.blog'))
            ->assertOk()
            ->assertSee('<title>Blog — GeoMap Jasa Pembuatan Peta ArcGIS</title>', false)
            ->assertSee('<link rel="canonical"', false)
            ->assertSee('Artikel Pertama')
            ->assertSee('Artikel Kedua')
            ->assertSee('Peta indeks lembar')
            ->assertSee('menit baca')
            ->assertDontSee('Draf Rahasia');
    }

    public function test_blog_list_paginates_with_themed_pager(): void
    {
        foreach (range(1, 14) as $i) {
            $this->article("Artikel {$i}");
        }

        $this->get(route('guest.blog'))->assertOk()->assertSee('rel="next"', false);
        $this->get(route('guest.blog', ['page' => 2]))->assertOk()->assertSee('rel="prev"', false);
    }

    public function test_empty_blog_list(): void
    {
        $this->get(route('guest.blog'))->assertOk()->assertSee('Belum ada artikel');
    }

    public function test_thumbnail_is_generated_on_save_and_used_in_list(): void
    {
        Storage::fake('blog');
        Storage::disk('blog')->put('covers/peta.jpg', UploadedFile::fake()->image('peta.jpg', 2400, 1600)->getContent());

        $blog = $this->article('Dengan Gambar', ['gambar' => 'covers/peta.jpg']);

        Storage::disk('blog')->assertExists(BlogThumbnail::pathFor('covers/peta.jpg'));
        [$w] = getimagesizefromstring(Storage::disk('blog')->get(BlogThumbnail::pathFor('covers/peta.jpg')));
        $this->assertSame(BlogThumbnail::THUMB_WIDTH, $w);
        $this->assertStringContainsString('thumbs/covers/peta.jpg.jpg', $blog->thumb_url);

        $this->get(route('guest.blog'))->assertOk()->assertSee('thumbs/covers/peta.jpg.jpg');
    }

    public function test_missing_thumbnail_falls_back_to_original(): void
    {
        Storage::fake('blog');
        $blog = $this->article('Tanpa File', ['gambar' => 'covers/hilang.jpg']);

        $this->assertStringContainsString('covers/hilang.jpg', $blog->thumb_url);
        $this->assertStringNotContainsString('thumbs/', $blog->thumb_url);
    }
}
