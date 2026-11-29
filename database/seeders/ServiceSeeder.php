<?php

namespace Database\Seeders;

use App\Models\Service;
use App\Models\ServiceType;
use Illuminate\Database\Seeder;

/**
 * Katalog layanan awal, disusun dari konten GeoMap yang sudah ada (Jenis Peta,
 * Pengolahan Data Spasial, foto udara drone). Harga sengaja "sesuai kebutuhan" —
 * isi tarif dari admin → Layanan.
 *
 * Tidak dipanggil DatabaseSeeder. Jalankan manual:
 *   php artisan db:seed --class=ServiceSeeder
 * Aman diulang: data dicocokkan lewat slug, tidak menduplikasi.
 */
class ServiceSeeder extends Seeder
{
    public function run(): void
    {
        $files = ['JPEG', 'PDF', 'SHP'];

        $catalog = [
            [
                'type' => ['name' => 'Pembuatan Peta', 'slug' => 'pembuatan-peta', 'icon' => 'fas fa-map-marked-alt',
                    'description' => 'Peta siap pakai untuk penelitian, proyek, dan perizinan — dikerjakan dengan ArcGIS.'],
                'services' => [
                    ['name' => 'Peta Penelitian (Skripsi/Tesis)', 'tagline' => 'Peta lokasi penelitian, titik sampel, sampai peta hasil analisis.', 'is_featured' => true, 'badge_label' => 'Paling dicari',
                        'features' => ['Peta lokasi penelitian / titik sampel', 'Layout sesuai format kampus', 'Revisi sampai sesuai']],
                    ['name' => 'Peta Tematik', 'tagline' => 'Jaringan jalan, sungai, sebaran fasilitas, kepadatan penduduk, dan lainnya.',
                        'features' => ['Peta administrasi wilayah', 'Peta sebaran fasilitas', 'Peta kepadatan penduduk']],
                    ['name' => 'Peta Fisik Wilayah', 'tagline' => 'Kontur, topografi, kemiringan lereng, curah hujan, jenis tanah, geologi.',
                        'features' => ['Peta kontur & topografi', 'Peta kemiringan lereng', 'Peta curah hujan, jenis tanah, geologi']],
                    ['name' => 'Peta Izin Usaha (SHP untuk OSS)', 'tagline' => 'Polygon lokasi usaha dalam format SHP untuk OSS RBA.',
                        'deliverables' => ['SHP', 'PDF']],
                ],
            ],
            [
                'type' => ['name' => 'Pengolahan Data Spasial', 'slug' => 'pengolahan-data-spasial', 'icon' => 'fas fa-layer-group',
                    'description' => 'Analisis data spasial untuk penelitian, perencanaan wilayah, dan kajian bencana.'],
                'services' => [
                    ['name' => 'Digitasi Peta', 'tagline' => 'Peta cetak atau citra menjadi data vektor yang bisa diolah.'],
                    ['name' => 'Analisis Overlay', 'tagline' => 'Tumpang susun beberapa layer sesuai kebutuhan kajian Anda.'],
                    ['name' => 'Perubahan Penggunaan / Tutupan Lahan', 'tagline' => 'Perbandingan tutupan lahan antar tahun.'],
                    ['name' => 'Kemampuan & Kesesuaian Lahan', 'tagline' => 'Analisis kemampuan dan kesesuaian lahan untuk perencanaan.'],
                    ['name' => 'Potensi Bencana', 'tagline' => 'Longsor, banjir, tsunami, dan lainnya.'],
                    ['name' => 'Penentuan Lokasi Optimum', 'tagline' => 'Memilih lokasi terbaik berdasarkan kriteria spasial.'],
                ],
            ],
            [
                'type' => ['name' => 'Foto Udara Drone', 'slug' => 'foto-udara-drone', 'icon' => 'fas fa-satellite',
                    'description' => 'Pengambilan dan pengolahan foto udara untuk pemetaan kawasan.'],
                'services' => [
                    ['name' => 'Pengolahan Hasil Foto Udara Drone', 'tagline' => 'Foto udara diolah menjadi peta kawasan.'],
                ],
            ],
        ];

        foreach ($catalog as $t => $group) {
            $type = ServiceType::updateOrCreate(
                ['slug' => $group['type']['slug']],
                $group['type'] + ['is_active' => true, 'sort_order' => $t]
            );

            foreach ($group['services'] as $s => $service) {
                Service::updateOrCreate(
                    ['slug' => \Illuminate\Support\Str::slug($service['name'])],
                    $service + [
                        'service_type_id' => $type->id,
                        'price_type' => 'quote',
                        'deliverables' => $service['deliverables'] ?? $files,
                        'is_active' => true,
                        'sort_order' => $s,
                    ]
                );
            }
        }
    }
}
