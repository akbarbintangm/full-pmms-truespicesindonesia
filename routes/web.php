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

/* // Route configurations:
Route::get('/config-route', function() {
    $status = Artisan::call('route:clear');
    return '<h1>Route cleared</h1>';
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
}); */

// Dashboard
Route::get('/', function() {
    $status1 = Artisan::call('route:clear');
    $status2 = Artisan::call('config:clear');
    $status3 = Artisan::call('cache:clear');
    $status4 = Artisan::call('view:clear');
    return view('home');
});
Route::get('/', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
Route::get('/dashboard', [App\Http\Controllers\HomeController::class, 'index'])->name('dashboard');

// Authentication
Route::get('/auth-login', [App\Http\Controllers\LoginController::class, 'index'])->name('auth-login');
Route::get('/auth-register', [App\Http\Controllers\RegisterController::class, 'index'])->name('auth-register');

// Label Print
Route::get('/label-print', [App\Http\Controllers\LabelController::class, 'index'])->name('label-print');
Route::get('/label-print/detail-label-print', [App\Http\Controllers\LabelController::class, 'detail'])->name('detail-label-print');
Route::get('/label-print/detail-label-print/print-label', [App\Http\Controllers\LabelController::class, 'print_label'])->name('print-label');


// Supplier


// Bahan Baku
Route::get('/bahan-baku', [App\Http\Controllers\BahanBakuController::class, 'index'])->name('bahan-baku');

// Produksi
Route::get('/harian-produksi', [ App\Http\Controllers\ProduksiController::class, 'day_production'])->name('harian-produksi');
Route::get('/harian-produksi/detail-produksi', [App\Http\Controllers\ProduksiController::class, 'detail_production'])-> name('detail-produksi');
Route::get('/harian-produksi/detail-produksi/step-2', [App\Http\Controllers\ProduksiController::class, 'next_step2'])-> name('step-2');
Route::get('/transfer-produksi', [App\Http\Controllers\ProduksiController::class, 'trf_production'])->name('transfer-produksi');
