<?php

namespace App\Support;

/**
 * Isi bawaan halaman /pemetaan-drone (revisi 2026-12). Disimpan di satu tempat supaya
 * view dan form admin (Landing Page → Halaman Drone) memakai teks yang sama.
 *
 * Aturan sama dengan landing: key yang belum pernah disimpan = pakai bawaan; field
 * yang dikosongkan admin = disembunyikan. Form admin diisi bawaan ini saat setting
 * `landing_drone_page` belum pernah disimpan, sehingga menyimpan tab lain tidak
 * mengosongkan halaman drone.
 */
class DronePage
{
    public const SECTIONS = [
        'about' => 'Tentang layanan',
        'outputs' => 'Hasil yang diterima',
        'packages' => 'Paket (dari menu Layanan)',
        'steps' => 'Cara kerja',
        'use_cases' => 'Pemanfaatan',
        'faq' => 'FAQ',
    ];

    /**
     * @return array<string, mixed>
     */
    public static function defaults(): array
    {
        return [
            'title' => 'Pemetaan Drone',
            'title_highlight' => 'dari udara jadi peta siap pakai.',
            'description' => 'Foto udara drone diolah menjadi orthophoto beresolusi tinggi, model elevasi (DSM/DTM), garis kontur, dan model 3D — untuk perencanaan wilayah, konstruksi, tambang, perkebunan, sampai peta desa.',
            'meta_description' => 'Jasa pemetaan drone (foto udara) GeoMap: orthophoto, DSM/DTM, kontur, model 3D, dan perhitungan volume. Konsultasi gratis via WhatsApp.',
            'badges' => ['Orthophoto', 'DSM / DTM', 'Kontur', 'Model 3D', 'Volume Stockpile', 'Peta Desa'],
            'whatsapp_message' => 'Halo GeoMap, saya ingin konsultasi layanan pemetaan drone.',

            'about_title' => 'Kenapa pakai drone?',
            'about_paragraphs' => [
                'Dibanding citra satelit, foto udara drone jauh lebih tajam (hingga beberapa sentimeter per piksel), bisa diambil kapan saja sesuai jadwal proyek, dan bebas tutupan awan.',
                'Kami merencanakan jalur terbang, mengambil foto dengan overlap tinggi, memasang titik kontrol (GCP) bila perlu, lalu mengolahnya dengan fotogrametri sampai menjadi peta yang bisa langsung dipakai di ArcGIS/QGIS atau CAD.',
            ],
            'quote' => 'Setiap foto udara harus berakhir menjadi data yang bisa diukur — bukan sekadar gambar yang bagus.',
            'stats' => [
                ['value' => '± 3 cm', 'label' => 'resolusi piksel (GSD)'],
                ['value' => '80/70%', 'label' => 'overlap depan/samping'],
                ['value' => '100+ ha', 'label' => 'per hari terbang'],
                ['value' => 'SHP · TIFF', 'label' => 'siap GIS & CAD'],
            ],

            'outputs_title' => 'Apa yang Anda dapatkan',
            'outputs_description' => 'Data mentah foto udara kami olah menjadi produk yang langsung bisa dipakai.',
            'outputs' => [
                ['icon' => 'fas fa-image', 'title' => 'Orthophoto / Orthomosaic', 'description' => 'Mosaik foto udara terkoreksi geometrik (GeoTIFF), siap dijadikan peta dasar dan digitasi.'],
                ['icon' => 'fas fa-mountain', 'title' => 'DSM & DTM', 'description' => 'Model permukaan dan model terrain untuk analisis ketinggian, kemiringan lereng, dan aliran air.'],
                ['icon' => 'fas fa-wave-square', 'title' => 'Garis Kontur', 'description' => 'Kontur interval rapat dari model elevasi, dalam format SHP/DXF untuk desain dan perencanaan.'],
                ['icon' => 'fas fa-cube', 'title' => 'Model 3D & Point Cloud', 'description' => 'Model 3D bertekstur dan point cloud untuk visualisasi kawasan, bangunan, atau situs.'],
                ['icon' => 'fas fa-cubes', 'title' => 'Volume & Cut-Fill', 'description' => 'Perhitungan volume stockpile, galian-timbunan, dan monitoring progres pekerjaan tanah.'],
                ['icon' => 'fas fa-map', 'title' => 'Peta Tematik & Layout', 'description' => 'Peta penggunaan lahan, batas kawasan, atau peta desa dengan layout siap cetak.'],
            ],

            'service_type_id' => null,
            'packages_title' => 'Paket pemetaan drone',
            'packages_description' => 'Pilih paket yang mendekati kebutuhan Anda — detail, contoh hasil, dan rincian harga ada di masing-masing halaman.',

            'steps_title' => 'Dari rencana terbang sampai data di tangan',
            'steps_description' => '4 tahap sederhana, dengan update di setiap langkah.',
            'steps' => [
                ['title' => 'Konsultasi & Lokasi', 'description' => 'Ceritakan lokasi, luas, dan tujuan pemetaan. Kami cek kondisi lapangan, aturan terbang, dan output yang dibutuhkan.'],
                ['title' => 'Perencanaan Jalur', 'description' => 'Menentukan ketinggian terbang, resolusi (GSD), overlap, jalur survei, dan rencana titik kontrol (GCP).'],
                ['title' => 'Akuisisi Foto Udara', 'description' => 'Tim terbang di lokasi sesuai rencana. Foto dicek di lapangan supaya tidak ada area yang terlewat.'],
                ['title' => 'Pengolahan & Serah Terima', 'description' => 'Fotogrametri menjadi orthophoto, DSM/DTM, kontur, atau model 3D — diserahkan lengkap dengan laporan.'],
            ],

            'use_cases_title' => 'Dipakai untuk apa saja?',
            'use_cases' => [
                ['title' => 'Perencanaan & tata ruang', 'description' => 'Peta dasar detail untuk RDTR, kawasan, dan site plan.'],
                ['title' => 'Konstruksi', 'description' => 'Topografi awal, monitoring progres, dan as-built.'],
                ['title' => 'Tambang & stockpile', 'description' => 'Volume material dan pemantauan area tambang.'],
                ['title' => 'Pertanian & perkebunan', 'description' => 'Batas lahan, inventaris tanaman, dan kondisi kebun.'],
                ['title' => 'Peta desa & aset', 'description' => 'Batas desa, persil, dan inventarisasi aset.'],
                ['title' => 'Kebencanaan', 'description' => 'Pemetaan cepat area terdampak banjir atau longsor.'],
            ],

            'faq' => [
                ['question' => 'Berapa luas minimal yang bisa dipetakan?', 'answer' => 'Tidak ada batas minimal. Area kecil (di bawah 5 ha) biasanya selesai dalam sekali terbang; area besar dibagi beberapa blok.'],
                ['question' => 'Apakah harus memakai GCP?', 'answer' => 'Untuk kebutuhan ukur (kontur, volume, desain) kami sarankan GCP agar akurasi posisi terjamin. Untuk visualisasi atau peta dasar, GCP bisa opsional.'],
                ['question' => 'Saya sudah punya foto drone, bisa diolah saja?', 'answer' => 'Bisa. Kirim foto beserta info kamera/jalur terbang, kami olah menjadi orthophoto, DSM, kontur, atau model 3D.'],
                ['question' => 'Berapa lama pengerjaannya?', 'answer' => 'Tergantung luas dan output. Umumnya 1–3 hari setelah akuisisi untuk area kecil–menengah. Estimasi pasti kami berikan saat konsultasi.'],
            ],

            'cta_title' => 'Siap memetakan lokasi Anda dari udara?',
            'cta_text' => 'Ceritakan lokasi dan kebutuhan Anda. Konsultasi awal gratis — kita tentukan resolusi, output, dan estimasi biayanya bersama.',
        ];
    }

    /**
     * Nilai satu field: tersimpan (walau kosong) atau bawaan kalau belum pernah disimpan.
     *
     * @param  array<string, mixed>  $page
     */
    public static function value(array $page, string $key): mixed
    {
        return array_key_exists($key, $page) ? $page[$key] : (static::defaults()[$key] ?? null);
    }

    /**
     * Daftar (repeater/tags) tanpa item kosong.
     *
     * @param  array<string, mixed>  $page
     * @return array<int, mixed>
     */
    public static function items(array $page, string $key): array
    {
        return array_values(array_filter((array) static::value($page, $key), function ($item) {
            if (is_array($item)) {
                return collect($item)->except('icon')->filter(fn ($v) => filled($v))->isNotEmpty();
            }

            return filled($item);
        }));
    }
}
