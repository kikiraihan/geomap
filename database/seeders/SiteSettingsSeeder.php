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
