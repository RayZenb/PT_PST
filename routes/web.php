<?php

use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\CompanyProfileController as AdminCompanyProfileController;
use App\Http\Controllers\Admin\ContactMessageController as AdminContactMessageController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\GalleryController as AdminGalleryController;
use App\Http\Controllers\Admin\NewsController as AdminNewsController;
use App\Http\Controllers\Admin\SiteSettingController as AdminSiteSettingController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/profil', [ProfileController::class, 'index'])->name('profile');

Route::get('/berita', [NewsController::class, 'index'])->name('news.index');
Route::get('/berita/{slug}', [NewsController::class, 'show'])->name('news.show');

Route::get('/galeri', [GalleryController::class, 'index'])->name('gallery');

Route::get('/kontak', [ContactController::class, 'index'])->name('contact.index');
Route::post('/kontak', [ContactController::class, 'store'])->name('contact.store');

/*
|--------------------------------------------------------------------------
| Authentication Routes
|--------------------------------------------------------------------------
*/
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

/*
|--------------------------------------------------------------------------
| Admin Panel Routes
|--------------------------------------------------------------------------
*/
Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'role:admin,editor'])
    ->group(function (): void {
        Route::get('/', fn () => redirect()->route('admin.dashboard'))->name('index');
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

        // Categories
        Route::get('/categories', [AdminCategoryController::class, 'index'])->name('categories.index');
        Route::get('/categories/create', [AdminCategoryController::class, 'create'])->name('categories.create');
        Route::post('/categories', [AdminCategoryController::class, 'store'])->name('categories.store');
        Route::get('/categories/{token}/edit', [AdminCategoryController::class, 'edit'])->name('categories.edit');
        Route::put('/categories/{token}', [AdminCategoryController::class, 'update'])->name('categories.update');
        Route::delete('/categories/{token}', [AdminCategoryController::class, 'destroy'])->name('categories.destroy');

        // News
        Route::get('/news', [AdminNewsController::class, 'index'])->name('news.index');
        Route::get('/news/create', [AdminNewsController::class, 'create'])->name('news.create');
        Route::post('/news', [AdminNewsController::class, 'store'])->name('news.store');
        Route::get('/news/{token}/edit', [AdminNewsController::class, 'edit'])->name('news.edit');
        Route::put('/news/{token}', [AdminNewsController::class, 'update'])->name('news.update');
        Route::delete('/news/{token}', [AdminNewsController::class, 'destroy'])->name('news.destroy');

        // Company Profile
        Route::get('/profile', [AdminCompanyProfileController::class, 'edit'])->name('profile.edit');
        Route::put('/profile', [AdminCompanyProfileController::class, 'update'])->name('profile.update');

        // Galleries
        Route::get('/galleries', [AdminGalleryController::class, 'index'])->name('galleries.index');
        Route::get('/galleries/create', [AdminGalleryController::class, 'create'])->name('galleries.create');
        Route::post('/galleries', [AdminGalleryController::class, 'store'])->name('galleries.store');
        Route::get('/galleries/{token}/edit', [AdminGalleryController::class, 'edit'])->name('galleries.edit');
        Route::put('/galleries/{token}', [AdminGalleryController::class, 'update'])->name('galleries.update');
        Route::delete('/galleries/{token}', [AdminGalleryController::class, 'destroy'])->name('galleries.destroy');

        // Contact Messages
        Route::get('/messages', [AdminContactMessageController::class, 'index'])->name('messages.index');
        Route::get('/messages/{token}', [AdminContactMessageController::class, 'show'])->name('messages.show');
        Route::patch('/messages/{token}/toggle-read', [AdminContactMessageController::class, 'toggleRead'])->name('messages.toggle-read');
        Route::delete('/messages/{token}', [AdminContactMessageController::class, 'destroy'])->name('messages.destroy');

        // Admin-only routes
        Route::middleware('role:admin')->group(function (): void {
            // Site Settings
            Route::get('/settings', [AdminSiteSettingController::class, 'edit'])->name('settings.edit');
            Route::put('/settings', [AdminSiteSettingController::class, 'update'])->name('settings.update');

            // User Management
            Route::get('/users', [AdminUserController::class, 'index'])->name('users.index');
            Route::get('/users/create', [AdminUserController::class, 'create'])->name('users.create');
            Route::post('/users', [AdminUserController::class, 'store'])->name('users.store');
            Route::get('/users/{token}/edit', [AdminUserController::class, 'edit'])->name('users.edit');
            Route::put('/users/{token}', [AdminUserController::class, 'update'])->name('users.update');
            Route::delete('/users/{token}', [AdminUserController::class, 'destroy'])->name('users.destroy');
        });
    });
