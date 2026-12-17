<?php

namespace App\Providers;

use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Ekstensi yang boleh lewat endpoint upload sementara Livewire (/livewire/upload-file).
     * Semua FileUpload di admin GeoMap hanya gambar. Tambahkan di sini bila ada form baru
     * yang butuh tipe lain. SVG sengaja tidak diizinkan (bisa membawa script).
     */
    public const LIVEWIRE_UPLOAD_EXTENSIONS = ['jpg', 'jpeg', 'png', 'webp', 'gif', 'avif'];

    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        if ($this->app->environment('production')) {
            URL::forceScheme('https');
        }

        // SECURITY (revisi 2026-12, belajar dari insiden RCE upload Livewire di katili.dev
        // 2026-12-09): rule bawaan Livewire tidak membatasi tipe file, sehingga `.php` bisa
        // diunggah ke folder sementara. Batasi ke gambar, simpan di disk privat `local`
        // (bukan `public` yang bisa diakses web), dan perketat throttle-nya.
        config([
            'livewire.temporary_file_upload.disk' => 'local',
            'livewire.temporary_file_upload.rules' => [
                'required',
                'file',
                'mimes:'.implode(',', self::LIVEWIRE_UPLOAD_EXTENSIONS),
                'max:20480',
            ],
            'livewire.temporary_file_upload.middleware' => 'throttle:30,1',
        ]);
    }
}
