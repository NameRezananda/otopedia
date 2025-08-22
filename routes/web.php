<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Public\HomeController;
use App\Http\Controllers\Public\CompareController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\BrandController;
use App\Http\Controllers\VehicleController;
use App\Http\Controllers\FeatureController;
use App\Http\Controllers\NewsController;

// ---------------- PUBLIC ----------------
Route::get('/', [HomeController::class, 'index'])->name('home');

// Brand & Kendaraan publik
Route::get('/brands', [HomeController::class, 'brands'])->name('brands.index');
Route::get('/brands/{slug}', [HomeController::class, 'brandShow'])->name('brands.show');
Route::get('/vehicles/{slug}', [HomeController::class, 'vehicleShow'])->name('vehicles.show');

// News publik
Route::get('/news', [HomeController::class, 'newsIndex'])->name('news.index');
Route::get('/news/{slug}', [HomeController::class, 'newsShow'])->name('news.show');

// Komparasi
Route::get('/compare', [CompareController::class, 'index'])->name('compare.index');

// ---------------- ADMIN ----------------
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard', function () {
        return redirect()->route('admin.dashboard'); // arahkan ke admin
    })->middleware(['auth', 'verified'])->name('dashboard');

    Route::get('', [DashboardController::class, 'index'])->name('index');
    // CRUD via resource
    Route::resource('brands', BrandController::class)->except(['show']);
    Route::resource('vehicles', VehicleController::class)->except(['show']);
    Route::resource('features', FeatureController::class)->except(['show']);
    Route::resource('news', NewsController::class)->except(['show']);
});

require __DIR__.'/auth.php';
