<?php

use App\Http\Controllers\Admin\AuthController as AdminAuthController;
use App\Http\Controllers\Admin\ContactMessageController as AdminContactMessageController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\FaqController as AdminFaqController;
use App\Http\Controllers\Admin\PageContentController as AdminPageContentController;
use App\Http\Controllers\Admin\PostController as AdminPostController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\SettingController as AdminSettingController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\CompanyController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\FaqController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MilkworksController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\TechnologyController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Halaman Publik (setiap menu = halaman terpisah)
|--------------------------------------------------------------------------
*/
Route::get('/', HomeController::class)->name('home');
Route::get('/perusahaan', CompanyController::class)->name('company');
Route::get('/produk', ProductController::class)->name('products');
Route::get('/teknologi', TechnologyController::class)->name('technology');
Route::get('/nig-milkworks', MilkworksController::class)->name('milkworks');
Route::get('/faq', FaqController::class)->name('faq');

Route::get('/insight', [BlogController::class, 'index'])->name('blog.index');
Route::get('/insight/{post:slug}', [BlogController::class, 'show'])->name('blog.show');

Route::get('/kontak', [ContactController::class, 'index'])->name('contact');
Route::post('/kontak', [ContactController::class, 'store'])->name('contact.store');

/*
|--------------------------------------------------------------------------
| Autentikasi Dashboard Admin
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->name('admin.')->group(function () {
    Route::middleware('guest')->group(function () {
        Route::get('/login', [AdminAuthController::class, 'showLogin'])->name('login');
        Route::post('/login', [AdminAuthController::class, 'login'])->name('login.attempt');
    });

    Route::middleware('auth')->group(function () {
        Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout');

        Route::get('/dashboard', DashboardController::class)->name('dashboard');

        Route::resource('posts', AdminPostController::class)->except('show');
        Route::resource('products', AdminProductController::class)->except('show');
        Route::resource('faqs', AdminFaqController::class)->except('show');

        Route::get('/contacts', [AdminContactMessageController::class, 'index'])->name('contacts.index');
        Route::get('/contacts/{contact}', [AdminContactMessageController::class, 'show'])->name('contacts.show');
        Route::delete('/contacts/{contact}', [AdminContactMessageController::class, 'destroy'])->name('contacts.destroy');

        Route::get('/pages', [AdminPageContentController::class, 'index'])->name('pages.index');
        Route::get('/pages/{pageKey}/edit', [AdminPageContentController::class, 'edit'])->name('pages.edit');
        Route::put('/pages/{pageKey}', [AdminPageContentController::class, 'update'])->name('pages.update');

        Route::get('/settings', [AdminSettingController::class, 'edit'])->name('settings.edit');
        Route::put('/settings', [AdminSettingController::class, 'update'])->name('settings.update');
    });
});
