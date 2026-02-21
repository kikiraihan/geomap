<?php

namespace Database\Seeders;

use App\Models\Blog;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class BlogSeeder extends Seeder
{
    /**
     * Seed sample blog posts.
     */
    public function run(): void
    {
        $posts = [
            'Peta Administrasi Kabupaten Gowa',
            'Analisis Kemiringan Lereng Menggunakan ArcGIS',
            'Tutorial Digitasi Peta dengan ArcGIS Pro',
            'Pengolahan Data DEM untuk Peta Kontur',
            'Peta Penggunaan Lahan Kota Makassar 2024',
            'Cara Membuat Peta Lokasi Penelitian',
            'Overlay Analysis untuk Kesesuaian Lahan',
            'Peta Sebaran Fasilitas Kesehatan',
            'Foto Udara Drone untuk Pemetaan',
            'Tips Membuat Layout Peta yang Profesional',
            'Pengolahan Citra Satelit Landsat',
            'Peta Jaringan Jalan Kabupaten Maros',
            'SHP Polygon untuk OSS RBA',
            'Analisis Potensi Bencana Longsor',
            'Peta Curah Hujan Sulawesi Selatan',
        ];

        foreach ($posts as $i => $title) {
            Blog::create([
                'title' => $title,
                'slug' => Str::slug($title),
                'text' => '<p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat.</p><p>Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum.</p>',
                'meta_description' => 'Artikel tentang ' . $title . ' oleh GeoMap.web.id — jasa pembuatan peta profesional.',
                'is_published' => true,
                'published_at' => now()->subDays(15 - $i),
            ]);
        }
    }
}
