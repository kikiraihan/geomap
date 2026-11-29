<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\Product;
use App\Models\Service;
use App\Models\SiteSetting;
use Illuminate\Support\Str;

class GuestController extends Controller
{
    /**
     * Landing page — home.
     */
    public function home()
    {
        $latestBlogs = Blog::published()
            ->select(['id', 'title', 'slug', 'gambar', 'updated_at'])
            ->orderBy('updated_at', 'DESC')
            ->take(3)
            ->get();

        $settings = $this->publicSettings();

        // Produk dinamis (admin → Produk). Dipakai section "Produk" dan link menu.
        $products = Product::forSite();

        return view('guest.home', compact('latestBlogs', 'settings', 'products'));
    }

    /**
     * Halaman katalog layanan: dikelompokkan per tipe layanan.
     */
    public function services()
    {
        $settings = $this->publicSettings();
        $products = Product::forSite();
        $catalog = Service::catalog();

        return view('guest.services', compact('settings', 'products', 'catalog'));
    }

    /**
     * Halaman daftar produk / aplikasi GeoMap.
     */
    public function products()
    {
        $settings = $this->publicSettings();
        $products = Product::forSite();

        return view('guest.products', compact('settings', 'products'));
    }

    /**
     * Semua pengaturan yang dipakai halaman publik bertema baru.
     *
     * @return array<string, mixed>
     */
    protected function publicSettings(): array
    {
        return SiteSetting::whereIn('group', ['landing', 'seo', 'footer', 'contact'])
            ->pluck('value', 'key')
            ->toArray();
    }

    /**
     * Blog list with pagination.
     */
    public function blogList()
    {
        // Isi artikel (`text`) tidak dimuat — cukup panjangnya untuk perkiraan waktu baca.
        $blog = Blog::published()
            ->select(['id', 'title', 'slug', 'gambar', 'meta_description', 'created_at', 'updated_at'])
            ->selectRaw('LENGTH(text) as text_length')
            ->orderBy('updated_at', 'DESC')
            ->paginate(12);

        $settings = $this->publicSettings();
        $products = Product::forSite();

        return view('guest.blog-list', compact('blog', 'settings', 'products'));
    }

    /**
     * Blog detail by ID (preserving old SEO URLs).
     */
    public function blogShow($id)
    {
        $blog = Blog::with('advertisementCards')->findOrFail($id);
        $plain = Str::limit(strip_tags($blog->text), 250);

        // Get recent related blogs for sidebar and footer CTA
        $recentBlogs = Blog::published()
            ->where('id', '!=', $id)
            ->orderBy('updated_at', 'DESC')
            ->take(3)
            ->get();

        return view('guest.blog-show', compact('blog', 'plain', 'recentBlogs'));
    }
}
