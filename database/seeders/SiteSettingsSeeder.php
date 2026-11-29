<?php

namespace Database\Seeders;

use App\Models\SiteSetting;
use Illuminate\Database\Seeder;

class SiteSettingsSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            [
                'key' => 'landing_hero',
                'group' => 'landing',
                'value' => [
                    'heading' => 'Jasa Pembuatan Peta',
                    'subheading' => 'Selamat datang di <span class="text-accent font-semibold">GeoMap</span>, <br> Mulai buat Peta Anda Sekarang Juga',
                    'cta_text' => 'Hubungi Kami',
                    'background_image' => '',
                ],
            ],
            [
                'key' => 'landing_features',
                'group' => 'landing',
                'value' => [
                    'items' => [
                        ['icon' => 'fas fa-award', 'title' => 'Kerja Cepat & Profesional', 'description' => 'Hasil yang berkualitas terbaik dalam waktu pengerjaan yang cepat, dan professional.'],
                        ['icon' => 'fas fa-retweet', 'title' => 'Bebas Revisi', 'description' => 'Kami selalu memberikan kesempatan revisi tanpa batas, berdasarkan kesepakatan awal.'],
                        ['icon' => 'fas fa-donate', 'title' => 'Terjangkau', 'description' => 'Kami akan terus memprioritaskan untuk memberikan yang terbaik dengan harga yang terjangkau'],
                    ],
                ],
            ],
            [
                'key' => 'landing_about',
                'group' => 'landing',
                'value' => [
                    'heading' => 'Bekerja bersama kami dengan senang hati',
                    'icon' => 'fas fa-user-friends',
                    'paragraph_1' => 'Pada saat ini, pembuatan sebuah peta sebagian besar sudah berbasis digital. Software yang paling populer digunakan dalam pembuatan atau mensimulasikan peta tersebut salah satunya adalah <b class="font-semibold text-primary-dark">ArcGIS</b> yang merupakan aplikasi pemetaan pada tingkat lanjut. Namun saat ini tenaga yang mampu mengaplikasikan software ini masih kurang, karena tergolong rumit dalam pengoperasiannya.',
                    'paragraph_2' => 'Kami menyediakan tenaga ahli dalam pembuatan peta dan pengolahan analisis data spasial berbasis <b class="font-semibold text-primary-dark">GIS <span class="italic">(Geographic Information System)</span></b>, untuk berbagai macam kebutuhan pengerjaan anda seperti tugas penelitian, skripsi, tesis, project pekerjaan pemetaan untuk Instansi Pemerintah, Swasta atau Perusahaan dan lain sebagainya. Dengan waktu pengerjaan yang cepat dan tidak ada batasan revisi hingga acc. Biaya pengerjaan terjangkau dan disesuaikan dengan ketersediaan data dan tingkat kesulitan.',
                    'image' => '',
                    'expert_title' => 'Tenaga Ahli dan Terampil',
                    'expert_description' => 'Kami menguasai pengaplikasian software <b>ArcGIS</b> untuk pembuatan peta dan pengolahan analisis data spasial berbasis <b>GIS (Geographic Information System)</b>.',
                ],
            ],
            [
                'key' => 'landing_map_types',
                'group' => 'landing',
                'value' => [
                    'heading' => 'Jenis Peta',
                    'icon' => 'fas fa-map-marked-alt',
                    'intro_text' => 'Kami melayani pembuatan berbagai Jenis Peta :',
                    'image' => '',
                    'items' => [
                        'Peta Administrasi Suatu Wilayah',
                        'Peta Tematik (Jaringan Jalan, Sungai, dll)',
                        'Peta untuk Penelitian (Skripsi/Tesis)',
                        'Peta Lokasi Penelitian/Sampel',
                        'Peta Citra Satelit',
                        'Peta Kontur',
                        'Peta Topografi',
                        'Peta Kemiringan Lereng',
                        'Peta Curah Hujan',
                        'Peta Jenis Tanah',
                        'Peta Geologi',
                        'Peta Penggunaan Lahan',
                        'Peta Tutupan Lahan',
                        'Peta DAS (Daerah Aliran Sungai)',
                        'Peta Kepadatan Penduduk',
                        'Peta Sebaran Fasilitas',
                        'Peta Izin Usaha (SHP untuk OSS)',
                        'Pengolahan Hasil Foto Udara Drone',
                        'Dan lain-lain',
                    ],
                ],
            ],
            [
                'key' => 'landing_data_processing',
                'group' => 'landing',
                'value' => [
                    'heading' => 'Pengolahan Data Spasial',
                    'intro_text' => 'Kami juga melayani berbagai Pengolahan data spasial diantaranya:',
                    'items' => [
                        'Digitasi Peta',
                        'Analisi Overlay (sesuai Pesanan)',
                        'Perubahan Penggunaan/Tutupan Lahan',
                        'Kemampuan Lahan',
                        'Kesesuaian Lahan',
                        'Potensi bencana (Longsor, Banjir, Tsunami, dll)',
                        'Penentuan Lokasi Optimum',
                        'Dan lain-lain',
                    ],
                ],
            ],
            [
                'key' => 'landing_blog',
                'group' => 'landing',
                'value' => [
                    'heading' => 'Artikel Terbaru',
                    'description' => 'Baca artikel, portofolio, dan proses pekerjaan kami.',
                ],
            ],
            [
                'key' => 'landing_team',
                'group' => 'landing',
                'value' => [
                    'heading' => 'Tim kami',
                    'description' => 'Tim GeoMap.web.id terdiri dari tenaga ahli pada bidangnya:',
                    'members' => [
                        ['name' => 'Fiqry Hidayat', 'role' => 'Leader', 'image' => ''],
                        ['name' => 'Algafari', 'role' => 'Drafter', 'image' => ''],
                        ['name' => 'Rifky Reynaldi', 'role' => 'Analis Data', 'image' => ''],
                    ],
                ],
            ],
            [
                'key' => 'landing_order_process',
                'group' => 'landing',
                'value' => [
                    'heading' => 'Proses Pemesanan',
                    'intro_text' => 'Untuk proses negosiasi dan pemesanan, jangan sungkan untuk sekedar bertanya melalui no WhatsApp 0852-9897-2355 atau klik link dibawah ini :',
                    'cta_text' => 'Hubungi Kami',
                    'steps' => [
                        'Client berkonsultasi tentang peta yang akan dibuat.',
                        'Admin akan mengirimkan contoh peta kepada client atau client mengirimkan contoh peta kepada operator.',
                        'Client akan mendapatkan informasi mengenai biaya yang akan dibayarkan.',
                        'Proses pembayaran atau DP terlebih dahulu.',
                        'Proses pengerjaan (durasi waktu pengerjaan tergantung tingkat kesulitan peta)',
                        'Peta atau data dikirimkan kepada client (jenis file yang dikirim berupa file JPEG, PDF, SHP dan lain-lain atau disesuaikan dengan kebutuhan client)',
                        'Jika peta atau data yang dikirimkan belum sesuai maka client dapat mengajukan revisi hingga sesuai.',
                    ],
                ],
            ],
            // ---- Ditambahkan saat revamp landing page (2026-11) ----
            [
                'key' => 'landing_sections',
                'group' => 'landing',
                'value' => [
                    'show_tools_strip' => true,
                    'show_map_types' => true,
                    'show_data_processing' => true,
                    'show_about' => true,
                    'show_products' => true,
                    'show_order_process' => true,
                    'show_team' => true,
                    'show_blog' => true,
                    'show_faq' => true,
                    'show_final_cta' => true,
                    'show_products_menu' => true,
                ],
            ],
            [
                'key' => 'landing_tools_strip',
                'group' => 'landing',
                'value' => [
                    'label' => 'Perangkat kerja kami',
                    'items' => ['ArcGIS', 'QGIS', 'Drone Fotogrametri', 'Citra Satelit', 'SHP · KML · GeoJSON'],
                ],
            ],
            [
                'key' => 'landing_products',
                'group' => 'landing',
                'value' => [
                    'heading' => 'Aplikasi dari GeoMap',
                    'description' => '',
                    'cta_text' => 'Semua produk',
                    'page_title' => 'Produk GeoMap',
                    'page_description' => 'Aplikasi dan alat bantu dari GeoMap untuk bekerja dengan peta dan data spasial.',
                ],
            ],
            [
                'key' => 'landing_tools',
                'group' => 'landing',
                'value' => [
                    'enabled' => true,
                    'menu_label' => 'Tools',
                    'badge' => 'SEGERA',
                    'stamp' => 'SEDANG DISURVEI',
                    'title' => 'Tools GeoMap segera hadir',
                    'description' => 'Kami sedang menyiapkan alat bantu GIS gratis yang bisa dipakai langsung di browser.',
                    'items' => ['Konversi koordinat DMS ⇄ desimal', 'Konversi KML ⇄ SHP ⇄ GeoJSON', 'Kalkulator skala peta'],
                    'cta_text' => 'Kabari saya lewat WhatsApp',
                    'cta_message' => 'Halo, kabari saya kalau Tools GeoMap sudah rilis',
                ],
            ],
            [
                'key' => 'landing_faq',
                'group' => 'landing',
                'value' => [
                    'heading' => 'Sebelum memesan',
                    'items' => [
                        ['question' => 'Berapa lama pengerjaan satu peta?', 'answer' => 'Tergantung jenis peta dan ketersediaan data. Estimasi waktu diberikan saat konsultasi, sebelum pengerjaan dimulai.'],
                        ['question' => 'Apakah bisa untuk peta skripsi / tesis?', 'answer' => 'Bisa — mulai dari peta lokasi penelitian, titik sampel, sampai peta hasil analisis.'],
                        ['question' => 'Format file apa yang saya terima?', 'answer' => 'JPEG/PDF siap cetak, SHP, atau format lain sesuai kebutuhan.'],
                        ['question' => 'Bagaimana kalau peta belum sesuai?', 'answer' => 'Ajukan revisi sampai peta sesuai dengan yang Anda butuhkan.'],
                    ],
                ],
            ],
            [
                'key' => 'landing_final_cta',
                'group' => 'landing',
                'value' => [
                    'heading' => 'Punya wilayah yang perlu dipetakan?',
                    'cta_text' => 'Mulai konsultasi gratis',
                ],
            ],
            [
                'key' => 'seo_home',
                'group' => 'seo',
                'value' => [
                    'title' => 'Jasa Pembuatan Peta ArcGIS (Profesional, Cepat dan Terjangkau)',
                    'description' => 'Kami melayani Jasa Pembuatan Peta untuk berbagai macam kebutuhan peta anda seperti Project, Penelitian, Skripsi dll. Hubungi WhatsApp : 0852-9897-2355',
                    'keywords' => 'Jasa pembuatan peta, jasa pembuatan peta arcgis, jasa pemetaan, peta desa, peta skripsi, peta lokasi penelitian, shp polygon,peta tematik, peta analisis overlay, peta kontur, peta topografi, jasa digitasi peta',
                ],
            ],
            [
                'key' => 'footer',
                'group' => 'footer',
                'value' => [
                    'company_name' => 'Geomap.web.id',
                    'description' => 'Sebuah website jasa yang bergerak dalam bidang Planologi, menyediakan jasa pembuatan peta dan analisis data spasial.',
                    'founder_info' => 'Dibangun oleh Fiqry Hidayat seorang lulusan <b class="text-sm text-accent">Teknik Perencanaan Wilayah UIN Alauiddin Makassar</b>. Salam teknokrat',
                    'instagram_url' => 'https://www.instagram.com/geomap_web.id/',
                    'instagram_handle' => '@geomap_web.id',
                ],
            ],
        ];

        foreach ($settings as $setting) {
            SiteSetting::updateOrCreate(
                ['key' => $setting['key']],
                ['group' => $setting['group'], 'value' => $setting['value']]
            );
        }
    }
}
