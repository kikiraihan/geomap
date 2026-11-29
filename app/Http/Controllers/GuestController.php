<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\Product;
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
            ->orderBy('updated_at', 'DESC')
            ->take(3)
            ->get();

        $settings = $this->publicSettings();

        // Produk dinamis (admin → Produk). Dipakai section "Produk" dan link menu.
        $products = Product::forSite();

        return view('guest.home', compact('latestBlogs', 'settings', 'products'));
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
        $blog = Blog::published()
            ->orderBy('updated_at', 'DESC')
            ->paginate(12);

        return view('guest.blog-list', compact('blog'));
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
