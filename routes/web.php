<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\LabelController;
use App\Http\Controllers\BahanBakuController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\MenuAccessController;
use App\Http\Controllers\ProduksiController;
use App\Http\Controllers\WebsiteController;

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

/* Clear Cache */
Route::get('/reset', function () {
    $status1 = Artisan::call('route:clear');
    $status2 = Artisan::call('config:clear');
    $status3 = Artisan::call('cache:clear');
    $status4 = Artisan::call('view:clear');
    return redirect('/');
});

/* Login & Logout */
Route::controller(LoginController::class)->group(function () {
    Route::get('/auth-login', 'index')->name('auth-login');
});

/* Register */
Route::controller(RegisterController::class)->group(function () {
    Route::get('/auth-register', 'index')->name('auth-register');
});

/* Route::middleware(['auth'])->group(function () { */
/* Dashboard */
Route::controller(HomeController::class)->group(function () {
    Route::get('/', 'index')->name('home');
    Route::get('/home', 'index')->name('home');
    Route::get('/dashboard', 'index')->name('dashboard');
});

/* Label Print */
Route::controller(LabelController::class)->group(function () {
    Route::get('/label-print', 'index')->name('label-print');
    Route::get('/label-print/detail-label-print', 'detail')->name('detail-label-print');
    Route::get('/label-print/detail-label-print/print-label', 'print_label')->name('print-label');
});


/* Bahan Baku */
Route::controller(BahanBakuController::class)->group(function () {
    Route::get('/bahan-baku', 'index')->name('bahan-baku');
});

/* Supplier */
Route::controller(SupplierController::class)->group(function () {
    Route::get('/supplier', 'index')->name('supplier');
});

/* User */
Route::controller(UserController::class)->group(function () {
    Route::get('/user', 'index')->name('user');
});

/* User */
Route::controller(MenuAccessController::class)->group(function () {
    Route::get('/menu-access', 'index')->name('menu-access');
});

/* Produksi */
Route::controller(ProduksiController::class)->group(function () {
    Route::get('/report-harian-produksi', 'report_production')->name('report-harian-produksi');
    Route::get('/report-harian-produksi/report-detail-produksi', 'report_detail_production')->name('report-detail-produksi');
    Route::get('/harian-produksi', 'day_production')->name('harian-produksi');
    Route::get('/wip-produksi', 'wip_production')->name('wip-produksi');
    Route::get('/report-harian-produksi', 'report_production')->name('report-harian-produksi');
    Route::get('/report-harian-produksi/report-detail-produksi', 'report_detail_production')->name('report-detail-produksi');
    Route::get('/report-harian-produksi/report-detail-produksi/detail-line', 'detail_line')->name('detail-line');
    Route::get('/harian-produksi/detail-produksi', 'detail_production')->name('detail-produksi');
    Route::get('/harian-produksi/detail-produksi/step-2', 'next_step2')->name('step-2');
    Route::get('/harian-produksi/detail-produksi/step-2/proses-kemas', 'proses_kemas')->name('proses-kemas');
    Route::get('/transfer-produksi', 'trf_production')->name('transfer-produksi');
    Route::get('/transfer-produksi/detail-trf-produksi', 'detail_trf_production')->name('detail-trf-produksi');
    Route::get('/transfer-produksi/detail-trf-produksi/mesin-cracking', 'mesin_cracking')->name('mesin-cracking');
});
