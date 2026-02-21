<?php

use App\Http\Controllers\formBlogController;
use App\Http\Livewire\Blog;
use App\Http\Livewire\GuestBlog;
use App\Http\Livewire\GuestBlogShow;
use Illuminate\Support\Facades\Route;


// guest
Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::get('/blog', GuestBlog::class)
->name('guest.blog');
Route::get('/blog/{id}', GuestBlogShow::class)
->name('guest.blog.show');


// admin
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
