<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Auth::routes();


// Route configurations:
Route::get('/config-route', function() {
    $status = Artisan::call('route:clear');
    return '<h1>Configurations cleared</h1>';
});

// Clear configurations:
Route::get('/config-clear', function() {
    $status = Artisan::call('config:clear');
    return '<h1>Configurations cleared</h1>';
});

// Clear cache:
Route::get('/cache-clear', function() {
    $status = Artisan::call('cache:clear');
    return '<h1>Cache cleared</h1>';
});

// Clear view:
Route::get('/cache-view', function() {
    $status = Artisan::call('view:clear');
    return '<h1>Cache cleared</h1>';
});

// Clear configuration cache:
Route::get('/config-cache', function() {
    $status = Artisan::call('config:Cache');
    return '<h1>Configurations cache cleared</h1>';
});

// Dashboard
Route::get('/', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

// Authentication
Route::get('/auth-login', [App\Http\Controllers\LoginController::class, 'index'])->name('auth-login');
Route::get('/auth-register', [App\Http\Controllers\RegisterController::class, 'index'])->name('auth-register');

// Label Print
Route::get('/label-print', [App\Http\Controllers\LabelController::class, 'index'])->name('label-print');


// Supplier


// Bahan Baku


// Produksi
Route::get('/harian-produksi', [ App\Http\Controllers\ProduksiController::class, 'day_production'])->name('harian-produksi');
Route::get('/detail-produksi', [App\Http\Controllers\ProduksiController::class, 'detail_production'])->name('detail-produksi');
