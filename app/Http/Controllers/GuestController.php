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
     * Detail satu layanan (revisi 2026-12): sampul + artikel panjang seperti blog,
     * plus kotak ringkas harga/estimasi dan layanan lain di tipe yang sama.
     */
    public function serviceShow(string $slug)
    {
        $service = Service::query()
            ->where('slug', $slug)
            ->where('is_active', true)
            ->with('type')
            ->firstOrFail();

        abort_if($service->type && ! $service->type->is_active, 404);

        $related = Service::query()->active()
            ->where('id', '!=', $service->id)
            ->when($service->service_type_id,
                fn ($q) => $q->where('service_type_id', $service->service_type_id),
                fn ($q) => $q->whereNull('service_type_id'))
            ->select(['id', 'service_type_id', 'name', 'slug', 'tagline', 'description', 'meta_description', 'image', 'price_type', 'price', 'price_min', 'price_max', 'price_unit', 'duration', 'show_price', 'sort_order'])
            ->take(3)
            ->get();

        $settings = $this->publicSettings();
        $products = Product::forSite();

        return view('guest.service-show', compact('service', 'related', 'settings', 'products'));
    }

    /**
     * Landing layanan pemetaan drone (/pemetaan-drone). Teks dari admin → Landing Page →
     * Halaman Drone; daftar paket diambil dari tipe layanan yang dipilih di sana.
     */
    public function drone()
    {
        $settings = $this->publicSettings();
        $products = Product::forSite();
        $page = $settings['landing_drone_page'] ?? [];

        $droneServices = collect();
        try {
            $typeId = $page['service_type_id'] ?? null;
            $droneServices = Service::query()->active()
                ->when($typeId,
                    fn ($q) => $q->where('service_type_id', $typeId),
                    fn ($q) => $q->whereHas('type', fn ($t) => $t->where('slug', 'like', '%drone%')))
                ->get();
        } catch (\Illuminate\Database\QueryException $e) {
            report($e);
        }

        return view('guest.drone', compact('settings', 'products', 'page', 'droneServices'));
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
