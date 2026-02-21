<?php

use App\Http\Controllers\formBlogController;
use App\Http\Livewire\Blog;
use App\Http\Livewire\GuestBlog;
use App\Http\Livewire\GuestBlogShow;
use Illuminate\Support\Facades\Route;


// ini halaman landing harusnya pake resources/views/welcome_lama.blade.php tapi nanti bikinkan file controller sendiri dan file view landing sendiri yang dicopy dari welcome_lama . 
Route::get('/', function () {
    return view('welcome');
})->name('home');

// tolong pertahankan path route serta hal2 lain terkait seo tapi kali ini gunakan blade dan controller laravel biasa. function2 interaktif gunakan javascript vanilla biasa
Route::get('/blog', GuestBlog::class)
->name('guest.blog');
Route::get('/blog/{id}', GuestBlogShow::class)
->name('guest.blog.show');


// admin tidak diperlukan lagi karena akan pindah ke filament admin panel
// Route::get('/dashboard', function () {
//         return view('dashboard');
//     })->middleware(['auth'])->name('dashboard');
// Route::get('/admin/blog', Blog::class)
//     ->middleware(['auth'])->name('blog');
// Route::get('/admin/blog/input/{id}', [formBlogController::class,'input'])
//     ->middleware(['auth'])->name('blog.input');
// Route::put('/admin/blog/update/{id}', [formBlogController::class,'updateIsi'])
//     ->middleware(['auth'])->name('blog.updateIsi');


// require __DIR__.'/auth.php';
