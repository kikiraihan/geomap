<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

/**
 * Contoh produk awal. Tidak dipanggil DatabaseSeeder — jalankan manual:
 *   php artisan db:seed --class=ProductSeeder
 * Setelah itu isi/ubah dari admin → Produk.
 */
class ProductSeeder extends Seeder
{
    public function run(): void
    {
        Product::updateOrCreate(
            ['slug' => 'geomap-viewer'],
            [
                'name' => 'GeoMap Viewer',
                'category' => 'Peta & Data',
                'status' => 'soon',
                'tagline' => 'Bagikan peta hasil pesanan sebagai tautan interaktif.',
                'description' => 'Klien bisa zoom, menyalakan/mematikan layer, dan mengunduh SHP tanpa perlu install ArcGIS.',
                'audience' => ['Mahasiswa yang butuh peta skripsi', 'Konsultan & instansi perencanaan'],
                'features' => ['Peta interaktif di browser', 'Atur layer on/off', 'Unduh SHP / KML'],
                'cta_text' => 'Daftar tunggu',
                'monogram' => 'GV',
                'is_featured' => true,
                'is_active' => true,
                'sort_order' => 0,
            ]
        );
    }
}
