<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\HomeController;

// 1. Landing Page
Route::get('/', function () {
    return view('welcome');
})->name('welcome');

// 2. Galeri Publik
Route::get('/public-gallery', function () {
    $galleries = \App\Models\Gallery::latest()->get(); 
    return view('gallery.public', compact('galleries'));
})->name('galeri.publik');

// 3. Gabungan Middleware (Web, Auth, Verified)
Route::middleware(['web', 'auth', 'verified'])->group(function () {
    
    // Home & Profile
    Route::get('/home', [HomeController::class, 'index'])->name('home');
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // 4. Area Khusus Admin
    Route::middleware(['admin'])->group(function () {
        Route::resource('gallery', GalleryController::class);
        Route::get('/admin', [AdminController::class, 'index'])->name('admin.index');
    });
});

require __DIR__.'/auth.php';