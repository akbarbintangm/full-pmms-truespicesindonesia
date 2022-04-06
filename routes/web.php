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

Route::get('/', function () {
    return view('auth/login');
});

Auth::routes();

// Dashboard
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
