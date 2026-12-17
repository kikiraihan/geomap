<?php

use App\Http\Controllers\GuestController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Guest / Public Routes
|--------------------------------------------------------------------------
| Preserving original route paths for SEO consistency.
| Previously used Livewire components, now using regular controller.
*/

// Landing page
Route::get('/', [GuestController::class, 'home'])->name('home');

// Katalog layanan (baru — isi dari admin → Layanan)
Route::get('/layanan', [GuestController::class, 'services'])->name('guest.services');

// Detail satu layanan — halaman artikel ala blog (revisi 2026-12)
Route::get('/layanan/{slug}', [GuestController::class, 'serviceShow'])
    ->where('slug', '[A-Za-z0-9\-]+')
    ->name('guest.services.show');

// Landing khusus layanan pemetaan drone (revisi 2026-12, isi: admin → Landing Page → Halaman Drone)
Route::get('/pemetaan-drone', [GuestController::class, 'drone'])->name('guest.drone');

// Produk / aplikasi GeoMap (baru — isi dari admin → Produk)
Route::get('/produk', [GuestController::class, 'products'])->name('guest.products');

// Blog list
Route::get('/blog', [GuestController::class, 'blogList'])->name('guest.blog');

// Blog detail (by ID — preserving old URL structure for SEO)
Route::get('/blog/{id}', [GuestController::class, 'blogShow'])->name('guest.blog.show');
