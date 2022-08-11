<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Hash;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductionController;
use App\Http\Controllers\CrackingController;
use App\Http\Controllers\RawMaterialController;
use App\Http\Controllers\LabelController;
use App\Http\Controllers\LabelDetailController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\SackWeightController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\MenuAccessController;
use App\Http\Controllers\HistoryController;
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
    $status5 = Artisan::call('optimize:clear');
    return redirect('/');
});
/* Login & Logout */
Route::controller(LoginController::class)->group(function () {
    Route::get('/auth-login', 'index')->name('auth-login');
    Route::post('/auth-login', 'login')->name('auth');
    Route::get('/auth-logout', 'logout')->name('auth-logout');
    Route::get('/reset-auth-logout', 'password_reset_logout')->name('reset-auth-logout');
});
/* Register */
Route::controller(RegisterController::class)->group(function () {
    Route::get('/auth-register', 'index')->name('auth-register');
    Route::post('/auth-register', 'register')->name('register');
});
Route::middleware(['auth'])->group(function () {
    /* Dashboard */
    Route::controller(HomeController::class)->group(function () {
        Route::get('/', 'index')->name('home');
        Route::get('/home', 'index')->name('home');
        Route::get('/dashboard', 'index')->name('dashboard');
    });
    /* Label Print */
    Route::controller(LabelController::class)->group(function () {
        /* Incoming Label */
        Route::get('/label-print/sack/get/{id}', 'get_sack_weight')->name('get-sak-label-print');
        Route::get('/label-print/sack/add', 'add_sack_weight')->name('tambah-sak-label-print');
        Route::get('/label-print', 'index')->name('label-print');
        Route::get('/label-print/all', 'get_all_label_print')->name('all-label-print');
        Route::get('/label-print/count', 'get_count_label_print')->name('count-label-print');
        Route::get('/label-print/add', 'create')->name('tambah-label-print');
        Route::get('/label-print/update/{id}', 'update')->name('update-label-print');
        Route::get('/label-print/destroy/{id}', 'destroy')->name('hapus-label-print');
        /* Incoming Detail Label */
        Route::get('/label-print/detail-label-print/{id}/sack/get/count', 'get_count_sack_label')->name('get-count-label-print');
        Route::get('/label-print/detail-label-print/{id}/sack/get/weights', 'get_total_sack_weight')->name('get-weights-label-print');
        Route::get('/label-print/detail-label-print/{id}/all', 'get_all_detail_label')->name('get-detail-label-print');
        Route::get('/label-print/detail-label-print/{id}', 'detail')->name('detail-label-print');
        Route::get('/label-print/detail-label-print/{id}/add', 'add_detail')->name('add-detail-label-print');
        Route::post('/label-print/detail-label-print/{id}', 'save_detail')->name('save-detail-label-print');
        Route::get('/label-print/detail-label-print/{id}/print/{sid}', 'save_print_label')->name('save-print-label');
        Route::get('/label-print/detail-label-print/{id}/print-label/{sid}', 'print_label')->name('print-label');
        Route::get('/label-print/detail-label-print/{id}/print-semua-label/{data}', 'print_all_label')->name('print-semua-label');
        Route::get('/label-print/detail-label-print/{id}/{sid}', 'delete_detail')->name('hapus-detail-label');
        Route::get('/label-print/hapus-detail/{id}', 'delete_all_detail')->name('hapus-semua-detail-label');
    });
    /* Bahan Baku */
    Route::controller(RawMaterialController::class)->group(function () {
        /* Bahan Baku */
        Route::get('/bahan-baku', 'index')->name('bahan-baku');
        Route::get('/bahan-baku/all', 'get_all_raw_material')->name('all-bahan-baku');
        Route::get('/bahan-baku/count', 'get_count_raw_material')->name('count-bahan-baku');
        Route::get('/bahan-baku/add', 'create')->name('tambah-bahan-baku');
        Route::get('/bahan-baku/update/{id}', 'update')->name('update-bahan-baku');
        Route::get('/bahan-baku/destroy/{id}', 'destroy')->name('hapus-bahan-baku');
    });
    /* Berat Sak */
    Route::controller(SackWeightController::class)->group(function () {
        /* Berat Sak */
        Route::get('/berat-sak', 'index')->name('berat-sak');
        Route::get('/berat-sak/all', 'get_all_sack_weight')->name('all-berat-sak');
        Route::get('/berat-sak/count', 'get_count_sack_weight')->name('count-berat-sak');
        Route::get('/berat-sak/add', 'create')->name('tambah-berat-sak');
        Route::get('/berat-sak/update/{id}', 'update')->name('update-berat-sak');
        Route::get('/berat-sak/destroy/{id}', 'destroy')->name('hapus-berat-sak');
    });
    /* Supplier */
    Route::controller(SupplierController::class)->group(function () {
        Route::get('/supplier', 'index')->name('supplier');
        Route::get('/supplier/all', 'get_all_suppliers')->name('all-supplier');
        Route::get('/supplier/count', 'get_count_suppliers')->name('count-supplier');
        Route::get('/supplier/add', 'create')->name('tambah-supplier');
        Route::get('/supplier/update/{id}', 'update')->name('update-supplier');
        Route::get('/supplier/destroy/{id}', 'destroy')->name('hapus-supplier');
    });
    /* User */
    Route::controller(UserController::class)->group(function () {
        /* Users Lists */
        Route::get('/user', 'index')->name('user');
        Route::get('/user/all', 'get_all_users')->name('all-user');
        Route::get('/user/count', 'get_count_users')->name('count-user');
        Route::get('/user/add', 'create')->name('tambah-user');
        Route::get('/user/update/{id}', 'update')->name('update-user');
        Route::get('/user/destroy/{id}', 'destroy')->name('hapus-user');
        /* Confirmations */
        Route::get('/user/konfirmasi/{id}', 'confirm')->name('konfirmasi-user');
        Route::get('/user/batal-konfirmasi/{id}', 'unconfirm')->name('batal-konfirmasi-user');
        /* User Profile */
        Route::get('/view-profile', 'view_profile')->name('view-profile');
        Route::post('/view-profile/update', 'update_profile')->name('update-profile');
        Route::get('/view-profile/update/password', 'update_password_profile')->name('update-password-profile');
        Route::get('/account-activity', 'account_activity')->name('account-activity');
        Route::get('/account-activity/all', 'all_account_activity')->name('all-account-activity');
        Route::get('/account-activity/today', 'today_account_activity')->name('today-account-activity');
        Route::get('/account-activity/weekly', 'weekly_account_activity')->name('weekly-account-activity');
        Route::get('/account-activity/monthly', 'monthly_account_activity')->name('monthly-account-activity');
    });
    /* Menu Access */
    Route::controller(MenuAccessController::class)->group(function () {
        Route::get('/menu-access', 'index')->name('menu-access');
        Route::get('/menu-access/all', 'get_all_menu_access')->name('all-menu-access');
        Route::get('/menu-access/count', 'get_count_menu_access')->name('count-menu-access');
        Route::get('/menu-access/add', 'create')->name('tambah-menu-access');
        Route::get('/menu-access/update/{id}', 'update')->name('update-menu-access');
        Route::get('/menu-access/destroy/{id}', 'destroy')->name('hapus-menu-access');
    });
    /* Productions */
    Route::controller(ProductionController::class)->group(function () {
        Route::get('/report-harian-produksi', 'report_production')->name('report-harian-produksi');
        Route::get('/report-harian-produksi/report-detail-produksi', 'report_detail_production')->name('report-detail-produksi');
        Route::get('/wip-produksi', 'wip_production')->name('wip-produksi');
        Route::get('/report-harian-produksi', 'report_production')->name('report-harian-produksi');
        Route::get('/report-harian-produksi/report-detail-produksi', 'report_detail_production')->name('report-detail-produksi');
        Route::get('/report-harian-produksi/report-detail-produksi/detail-line', 'detail_line')->name('detail-line');
        Route::get('/harian-produksi/detail-produksi', 'detail_production')->name('detail-produksi');
        Route::get('/harian-produksi/detail-produksi/step-2', 'next_step2')->name('step-2');
        Route::get('/harian-produksi/detail-produksi/step-2/proses-kemas', 'proses_kemas')->name('proses-kemas');
        /* Transfer */
        Route::get('/transfer-produksi', 'trf_production')->name('transfer-produksi');
        Route::get('/transfer-produksi/all', 'get_all_trf_production')->name('all-transfer-produksi');
        Route::get('/transfer-produksi/count', 'get_count_trf_production')->name('count-transfer-produksi');
        Route::get('/transfer-produksi/add', 'create_trf_production')->name('tambah-transfer-produksi');
        Route::get('/transfer-produksi/update/{id}', 'update_trf_production')->name('update-transfer-produksi');
        Route::get('/transfer-produksi/destroy/{id}', 'delete_trf_production')->name('hapus-transfer-produksi');
        /* Detail Transfer */
        Route::get('/transfer-produksi/{id}/{sid}/detail-trf-produksi', 'detail_trf_production')->name('detail-transfer-produksi');
        Route::get('/transfer-produksi/{id}/{sid}/detail-trf-produksi/all', 'get_all_dtl_trf_production')->name('all-detail-transfer-produksi');
        Route::get('/transfer-produksi/{id}/{sid}/detail-trf-produksi/count', 'get_count_dtl_trf_production')->name('count-detail-transfer-produksi');
        Route::get('/transfer-produksi/{id}/detail-trf-produksi/cari-data-label', 'search_data_label')->name('cari-transfer-produksi');
        Route::get('/transfer-produksi/{id}/detail-trf-produksi/save/{sid}/{tid}', 'save_detail_production')->name('save-detail-transfer-produksi');
        Route::get('/transfer-produksi/{id}/detail-trf-produksi/delete/{sid}/{tid}', 'delete_detail_production')->name('hapus-detail-transfer-produksi');
        Route::get('/transfer-produksi/{id}/detail-trf-produksi/hapus-detail/{sid}', 'delete_all_detail_production')->name('hapus-semua-transfer-produksi');
        Route::post('/transfer-produksi/{id}/detail-trf-produksi/save/{sid}', 'save_all_detail_production')->name('save-transfer-produksi');
        /* Cracking */
        // Route::get('/transfer-produksi/{id}/{sid}/detail-trf-produksi/mesin-cracking', 'mesin_cracking')->name('mesin-cracking');
        Route::get('/mesin-cracking', 'mesin_cracking')->name('mesin-cracking');
        Route::get('/pre-cracking', 'pre_cracking')->name('pre-cracking');

        // Share Line
        Route::get('/share-line', 'share_line')->name('share-line');

    });
    /* Log Activity */
    Route::controller(HistoryController::class)->group(function () {
        Route::get('/notifications', 'notifications')->name('notifications');
        Route::get('/notifications/get', 'get_notifications')->name('get-notifications');
    });
});
