<?php

use App\Http\Controllers\Admin\BrandController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';

// Route::get('/', function () {
//     return view('welcome');
// });

Route::get('/', [PageController::class, 'welcome'])->name('home.page');
Route::get('/store', [PageController::class, 'store'])->name('store.page');
Route::get('/contact-us', [PageController::class, 'contact'])->name('contact.page');

Route::view('/storefront-preview', 'storefront-preview')->name('storefront.preview');
Route::view('/faq-preview', 'faq-preview')->name('faq.preview');
Route::view('/test', 'reviews-preview')->name('test');

Route::resource('admin/brand', BrandController::class)->except(['show'])->middleware(['auth', 'check.admin']);
