<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\AuthorityProductController;
use App\Http\Controllers\AuthorityProductDetailController;
use App\Http\Controllers\CrackingController;
use App\Http\Controllers\CuttingController;
use App\Http\Controllers\HistoryController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LabelController;
use App\Http\Controllers\LabelDetailController;
use App\Http\Controllers\LineController;
use App\Http\Controllers\MenuAccessController;
use App\Http\Controllers\MetalDetectorController;
use App\Http\Controllers\MetalDetectorDetailController;
use App\Http\Controllers\PalletProductionController;
use App\Http\Controllers\PalletWarehouseController;
use App\Http\Controllers\PlugSampleController;
use App\Http\Controllers\PlugSampleDetailController;
use App\Http\Controllers\ProductionController;
use App\Http\Controllers\ProductionDetailController;
use App\Http\Controllers\RackingController;
use App\Http\Controllers\RackingDetailController;
use App\Http\Controllers\RapidTestController;
use App\Http\Controllers\RapidTestDetailController;
use App\Http\Controllers\RawMaterialController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\ReprocessController;
use App\Http\Controllers\SackWeightController;
use App\Http\Controllers\ShareLineController;
use App\Http\Controllers\ShiftController;
use App\Http\Controllers\ShipmentController;
use App\Http\Controllers\ShipmentDetailController;
use App\Http\Controllers\SortingController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\TrackingController;
use App\Http\Controllers\UltravioletController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\WorkInProgressController;
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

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

    return redirect()
        ->back()
        ->with('info', 'Data Cache telah dibersihkan.');
})->name('reset');
/* Login & Logout */
Route::controller(LoginController::class)->group(function () {
    Route::get('/auth-login', 'index')
        ->name('auth-login')
        ->middleware('guest');
    Route::post('/auth-login', 'login')->name('auth');
    Route::get('/auth-logout', 'logout')->name('auth-logout');
    Route::get('/reset-auth-logout', 'password_reset_logout')->name('reset-auth-logout');
});
/* Register */
Route::controller(RegisterController::class)->group(function () {
    Route::get('/auth-register', 'index')
        ->name('auth-register')
        ->middleware('guest');
    Route::post('/auth-register', 'register')->name('register');
});
Route::middleware(['auth'])->group(function () {
    /* Dashboard */
    Route::controller(HomeController::class)->group(function () {
        Route::get('/', 'index')->name('home');
        Route::get('/dashboard', 'index')->name('dashboard');
        Route::get('/dashboard/all-production', 'get_all_production')->name('all-production-home');
        Route::get('/dashboard/all-raw', 'get_all_raw')->name('all-raw-home');
        Route::get('/dashboard/all-raw-carousel', 'get_all_raw_carousel')->name('all-raw-carousel-home');
        Route::get('/dashboard/all-finish', 'get_all_finish')->name('all-finish-home');
        Route::get('/dashboard/all-finish-carousel', 'get_all_finish_carousel')->name('all-finish-carousel-home');
        Route::get('/dashboard/all-shrink-production', 'get_all_shrink_production')->name('all-shrink-production-home');
        Route::get('/dashboard/{id}/{idp}/{idl}/sorting/ultraviolet/all-finish', 'get_all_finish_uv_home')->name('all-finish-uv-home');
        Route::get('/dashboard/{id}/{idp}/{idl}/sorting/ultraviolet/all-reject', 'get_all_reject_uv_home')->name('all-reject-uv-home');
    });
    /* Log Activity */
    Route::controller(HistoryController::class)->group(function () {
        Route::get('/notifications', 'notifications')->name('notifications');
        Route::get('/notifications/get', 'get_notifications')->name('get-notifications');
    });
    /* User */
    Route::controller(UserController::class)->group(function () {
        /* Users Lists */
        Route::get('/docs', 'docs')->name('docs');
        Route::get('/user', 'index')->name('user');
        Route::get('/user/all', 'get_all_users')->name('all-user');
        Route::get('/user/last-id', 'get_last_id_users')->name('last-id-user');
        Route::get('/user/count', 'get_count_users')->name('count-user');
        Route::get('/user/add', 'create')->name('tambah-user');
        Route::get('/user/role/view', 'get_role')->name('role-user');
        Route::get('/user/{id}/update', 'update')->name('update-user');
        Route::get('/user/{id}/destroy', 'destroy')->name('hapus-user');
        /* Confirmations */
        Route::get('/user/{id}/konfirmasi', 'confirm')->name('konfirmasi-user');
        Route::get('/user/{id}/batal-konfirmasi', 'unconfirm')->name('batal-konfirmasi-user');
        /* User Profile */
        Route::get('/user/profile', 'view_profile')->name('view-profile');
        Route::post('/user/profile/update', 'update_profile')->name('update-profile');
        Route::get('/user/profile/update/password', 'update_password_profile')->name('update-password-profile');
        Route::get('/user/account-activity', 'account_activity')->name('account-activity');
        Route::get('/user/account-activity/all', 'all_account_activity')->name('all-account-activity');
        Route::get('/user/account-activity/today', 'today_account_activity')->name('today-account-activity');
        Route::get('/user/account-activity/weekly', 'weekly_account_activity')->name('weekly-account-activity');
        Route::get('/user/account-activity/monthly', 'monthly_account_activity')->name('monthly-account-activity');
    });
    /* Menu Access */
    Route::controller(MenuAccessController::class)->group(function () {
        Route::get('/menu-access', 'index')->name('menu-access');
        Route::get('/menu-access/all', 'get_all_menu_access')->name('all-menu-access');
        Route::get('/menu-access/count', 'get_count_menu_access')->name('count-menu-access');
        Route::get('/menu-access/add', 'create')->name('tambah-menu-access');
        Route::get('/menu-access/{id}/update', 'update')->name('update-menu-access');
        Route::get('/menu-access/{id}/destroy', 'destroy')->name('hapus-menu-access');
    });
    /* Berat Sak */
    Route::controller(SackWeightController::class)->group(function () {
        /* Berat Sak */
        Route::get('/berat-sak', 'index')->name('berat-sak');
        Route::get('/berat-sak/all', 'get_all_sack_weight')->name('all-berat-sak');
        Route::get('/berat-sak/count', 'get_count_sack_weight')->name('count-berat-sak');
        Route::get('/berat-sak/add', 'create')->name('tambah-berat-sak');
        Route::get('/berat-sak/{id}/update', 'update')->name('update-berat-sak');
        Route::get('/berat-sak/{id}/destroy', 'destroy')->name('hapus-berat-sak');
    });
    /* Master Data */
    /* Bahan Baku */
    Route::controller(RawMaterialController::class)->group(function () {
        Route::get('/bahan-baku', 'index')->name('bahan-baku');
        Route::get('/bahan-baku/all', 'get_all_raw_material')->name('all-bahan-baku');
        Route::get('/bahan-baku/last-id', 'get_last_id_raw_material')->name('last-id-bahan-baku');
        Route::get('/bahan-baku/count', 'get_count_raw_material')->name('count-bahan-baku');
        Route::get('/bahan-baku/add', 'create')->name('tambah-bahan-baku');
        Route::get('/bahan-baku/update/{id}', 'update')->name('update-bahan-baku');
        Route::get('/bahan-baku/destroy/{id}', 'destroy')->name('hapus-bahan-baku');
    });
    /* Supplier */
    Route::controller(SupplierController::class)->group(function () {
        Route::get('/supplier', 'index')->name('supplier');
        Route::get('/supplier/all', 'get_all_suppliers')->name('all-supplier');
        Route::get('/supplier/last-id', 'get_last_id_suppliers')->name('last-id-supplier');
        Route::get('/supplier/count', 'get_count_suppliers')->name('count-supplier');
        Route::get('/supplier/add', 'create')->name('tambah-supplier');
        Route::get('/supplier/{id}/update', 'update')->name('update-supplier');
        Route::get('/supplier/{id}/destroy', 'destroy')->name('hapus-supplier');
    });
    /* Shift */
    Route::controller(ShiftController::class)->group(function () {
        Route::get('/shift', 'index')->name('shift');
        Route::get('/shift/all', 'get_all_shifts')->name('all-shift');
        Route::get('/shift/last-id', 'get_last_id_shifts')->name('last-id-shift');
        Route::get('/shift/count', 'get_count_shifts')->name('count-shift');
        Route::get('/shift/add', 'create')->name('tambah-shift');
        Route::get('/shift/{id}/update', 'update')->name('update-shift');
        Route::get('/shift/{id}/destroy', 'destroy')->name('hapus-shift');
    });
    /* Line */
    Route::controller(LineController::class)->group(function () {
        Route::get('/line', 'index')->name('line');
        Route::get('/line/all', 'get_all_lines')->name('all-line');
        Route::get('/line/last-id', 'get_last_id_lines')->name('last-id-line');
        Route::get('/line/count', 'get_count_lines')->name('count-line');
        Route::get('/line/add', 'create')->name('tambah-line');
        Route::get('/line/{id}/update', 'update')->name('update-line');
        Route::get('/line/{id}/destroy', 'destroy')->name('hapus-line');
    });
    /* Pallet Production */
    Route::controller(PalletProductionController::class)->group(function () {
        Route::get('/pallet', 'index')->name('pallet');
        Route::get('/pallet/all', 'get_all_pallets')->name('all-pallet');
        Route::get('/pallet/last-id', 'get_last_id_pallets')->name('last-id-pallet');
        Route::get('/pallet/count', 'get_count_pallets')->name('count-pallet');
        Route::get('/pallet/add', 'create')->name('tambah-pallet');
        Route::get('/pallet/{id}/update', 'update')->name('update-pallet');
        Route::get('/pallet/{id}/print', 'print')->name('print-pallet');
        Route::get('/pallet/{id}/destroy', 'destroy')->name('hapus-pallet');
    });
    /* Pallet Warehouse */
    Route::controller(PalletWarehouseController::class)->group(function () {
        // Route::get('/pallet-warehouse', 'index')->name('pallet-warehouse');
        Route::get('/pallet-warehouse/all', 'get_all_pallet_warehouse')->name('all-pallet-warehouse');
        // Route::get('/pallet-warehouse/last-id', 'get_last_id_pallet_warehouse')->name('last-id-pallet-warehouse');
        Route::get('/pallet-warehouse/count', 'get_count_pallet_warehouse')->name('count-pallet-warehouse');
        Route::get('/pallet-warehouse/add', 'create')->name('tambah-pallet-warehouse');
        Route::get('/pallet-warehouse/{id}/update', 'update')->name('update-pallet-warehouse');
        Route::get('/pallet-warehouse/{id}/print', 'print')->name('print-pallet-warehouse');
        Route::get('/pallet-warehouse/{id}/destroy', 'destroy')->name('hapus-pallet-warehouse');
    });
    /* Label Print */
    Route::controller(LabelController::class)->group(function () {
        /* Incoming Label */
        Route::get('/label-print', 'index')->name('label-print');
        Route::get('/label-print/get/label', 'get_label')->name('get-label-print');
        Route::get('/label-print/all', 'get_all_label_print')->name('all-label-print');
        Route::get('/label-print/today', 'get_today_label_print')->name('today-label-print');
        Route::get('/label-print/yesterday', 'get_yesterday_label_print')->name('yesterday-label-print');
        Route::get('/label-print/weekly', 'get_weekly_label_print')->name('weekly-label-print');
        Route::get('/label-print/monthly', 'get_monthly_label_print')->name('monthly-label-print');
        Route::get('/label-print/count', 'get_count_label_print')->name('count-label-print');
        Route::get('/label-print/sack/add', 'add_sack_weight')->name('tambah-sak-label-print');
        Route::get('/label-print/add', 'create')->name('tambah-label-print');
        Route::get('/label-print/raw-material/view', 'get_raw_material')->name('raw-material-label-print');
        Route::get('/label-print/supplier/view', 'get_supplier')->name('supplier-label-print');
        Route::get('/label-print/{id}/update', 'update')->name('update-label-print');
        Route::get('/label-print/{id}/destroy', 'destroy')->name('hapus-label-print');
    });
    Route::controller(LabelDetailController::class)->group(function () {
        /* Incoming Detail Label */
        Route::get('/label-print/{id}/detail', 'index')->name('detail-label-print');
        Route::get('/label-print/{id}/detail/sack/get/count', 'get_count_sack_label')->name('get-count-label-print');
        Route::get('/label-print/{id}/detail/sack/get/weights', 'get_total_sack_weight')->name('get-weights-label-print');
        Route::get('/label-print/{id}/detail/sack/get/samples', 'get_total_sack_weight_sample')->name('get-weights-sample-label-print');
        Route::get('/label-print/{id}/detail/sack/get', 'get_sack_weight')->name('get-sak-label-print');
        Route::get('/label-print/{id}/detail/sample', 'save_sample_weight')->name('save-sample-weight');
        Route::get('/label-print/{id}/detail/notes', 'save_notes')->name('save-notes');
        Route::get('/label-print/{id}/detail/all', 'get_all_detail_label')->name('get-detail-label-print');
        Route::get('/label-print/{id}/detail/add', 'add_detail')->name('add-detail-label-print');
        Route::get('/label-print/{id}/detail/save', 'save_detail')->name('save-detail-label-print');
        Route::get('/label-print/{id}/detail/print/{sid}', 'save_print_label')->name('save-print-label');
        Route::get('/label-print/{id}/detail/print-label/{sid}', 'print_label')->name('print-label');
        Route::get('/label-print/{id}/detail/print-semua-label/{data}', 'print_all_label')->name('print-semua-label');
        Route::get('/label-print/{id}/detail/hapus-detail/{sid}', 'delete_detail')->name('hapus-detail-label');
        Route::get('/label-print/{id}/detail/hapus-detail', 'delete_all_detail')->name('hapus-semua-detail-label');
    });
    /* Productions [With Transfer] */
    Route::controller(ProductionController::class)->group(function () {
        /* Undefined */
        // Route::get('/report-harian-produksi', 'report_production')->name('report-harian-produksi');
        // Route::get('/report-harian-produksi/report-detail-produksi', 'report_detail_production')->name('report-detail-produksi');
        // Route::get('/report-harian-produksi', 'report_production')->name('report-harian-produksi');
        // Route::get('/report-harian-produksi/report-detail-produksi', 'report_detail_production')->name('report-detail-produksi');
        // Route::get('/report-harian-produksi/report-detail-produksi/detail-line', 'detail_line')->name('detail-line');
        // Route::get('/harian-produksi/detail-produksi', 'detail_production')->name('detail-produksi');
        // Route::get('/step-2', 'next_step2')->name('step-2');
        // Route::get('/harian-produksi/detail-produksi/step-2/proses-kemas', 'proses_kemas')->name('proses-kemas');
        /* Transfer */
        Route::get('/transfer-produksi', 'index')->name('transfer-produksi');
        Route::get('/transfer-produksi/all', 'get_all_trf_production')->name('all-transfer-produksi');
        Route::get('/transfer-produksi/today', 'get_today_trf_production')->name('today-transfer-produksi');
        Route::get('/transfer-produksi/yesterday', 'get_yesterday_trf_production')->name('yesterday-transfer-produksi');
        Route::get('/transfer-produksi/weekly', 'get_weekly_trf_production')->name('weekly-transfer-produksi');
        Route::get('/transfer-produksi/monthly', 'get_monthly_trf_production')->name('monthly-transfer-produksi');
        Route::get('/transfer-produksi/shift', 'get_shift')->name('shift-transfer-produksi');
        Route::get('/transfer-produksi/count', 'get_count_trf_production')->name('count-transfer-produksi');
        Route::get('/transfer-produksi/add', 'create_trf_production')->name('tambah-transfer-produksi');
        Route::get('/transfer-produksi/label/view', 'get_label')->name('label-transfer-produksi');
        Route::get('/transfer-produksi/{id}/update', 'update_trf_production')->name('update-transfer-produksi');
        Route::get('/transfer-produksi/{id}/destroy', 'delete_trf_production')->name('hapus-transfer-produksi');
    });
    /* Detail Transfer Production */
    Route::controller(ProductionDetailController::class)->group(function () {
        Route::get('/transfer-produksi/{id}/detail/{sid}', 'index')->name('detail-transfer-produksi');
        Route::get('/transfer-produksi/{id}/detail/{sid}/all', 'get_all')->name('all-detail-transfer-produksi');
        Route::get('/transfer-produksi/{id}/detail/{sid}/count', 'get_count')->name('count-detail-transfer-produksi');
        Route::get('/transfer-produksi/{id}/detail/{sid}/susut', 'get_susut')->name('susut-detail-transfer-produksi');
        Route::get('/transfer-produksi/{id}/detail/{sid}/cari-data-label', 'search')->name('cari-transfer-produksi');
        Route::get('/transfer-produksi/{id}/detail/{sid}/save/{tid}', 'create')->name('save-detail-transfer-produksi');
        Route::get('/transfer-produksi/{id}/detail/{sid}/demand/view', 'view_demand')->name('demand-transfer-produksi');
        Route::get('/transfer-produksi/{id}/detail/{sid}/demand/update', 'update_demand')->name('update-demand-transfer-produksi');
        Route::get('/transfer-produksi/{id}/detail/{sid}/save', 'save_all')->name('save-transfer-produksi');
        Route::get('/transfer-produksi/{id}/detail/{sid}/delete/{tid}', 'destroy')->name('hapus-detail-transfer-produksi');
        Route::get('/transfer-produksi/{id}/detail/{sid}/delete/all', 'destroy_all')->name('hapus-semua-transfer-produksi');
    });
    /* Pre Cracking */
    /* Route::controller(PreCrackingController::class)->group(function () {
    Route::get('/transfer-produksi/{id}/detail/{sid}/pre-cracking', 'index')->name('pre-cracking');
    Route::get('/transfer-produksi/{id}/detail/{sid}/pre-cracking/all', 'get_all')->name('all-pre-cracking');
    Route::get('/transfer-produksi/{id}/detail/{sid}/pre-cracking/count', 'get_count')->name('count-pre-cracking');
    Route::get('/transfer-produksi/{id}/detail/{sid}/pre-cracking/net_weight', 'get_net_weight')->name('net-weight-pre-cracking');
    Route::get('/transfer-produksi/{id}/detail/{sid}/pre-cracking/gross_weight', 'get_gross_weight')->name('gross-weight-pre-cracking');
    Route::get('/transfer-produksi/{id}/detail/{sid}/pre-cracking/search', 'search')->name('cari-pre-cracking');
    Route::get('/transfer-produksi/{id}/detail/{sid}/pre-cracking/save/{tid}', 'save')->name('simpan-pre-cracking');
    Route::get('/transfer-produksi/{id}/detail/{sid}/pre-cracking/save', 'save_all')->name('simpan-all-pre-cracking');
    Route::get('/transfer-produksi/{id}/detail/{sid}/pre-cracking/print/{tid}', 'print')->name('print-pre-cracking');
    Route::get('/transfer-produksi/{id}/detail/{sid}/pre-cracking/print-all/{data}', 'print_all')->name('print-all-pre-cracking');
    Route::get('/transfer-produksi/{id}/detail/{sid}/pre-cracking/destroy/{tid}', 'destroy')->name('hapus-pre-cracking');
    Route::get('/transfer-produksi/{id}/detail/{sid}/pre-cracking/destroy/', 'destroy_all')->name('hapus-all-pre-cracking');
    }); */
    /* Cracking */
    Route::controller(CrackingController::class)->group(function () {
        Route::get('/transfer-produksi/{id}/detail/{sid}/mesin-cracking', 'index')->name('mesin-cracking');
        Route::get('/transfer-produksi/{id}/detail/{sid}/mesin-cracking/all', 'get_all')->name('all-mesin-cracking');
        Route::get('/transfer-produksi/{id}/detail/{sid}/mesin-cracking/count', 'get_count')->name('count-mesin-cracking');
        Route::get('/transfer-produksi/{id}/detail/{sid}/mesin-cracking/susut', 'get_susut')->name('susut-mesin-cracking');
        Route::get('/transfer-produksi/{id}/detail/{sid}/mesin-cracking/search', 'search')->name('cari-mesin-cracking');
        Route::get('/transfer-produksi/{id}/detail/{sid}/mesin-cracking/save/{tid}/{fid}', 'save')->name('simpan-mesin-cracking');
        Route::get('/transfer-produksi/{id}/detail/{sid}/mesin-cracking/save', 'save_all')->name('save-mesin-cracking');
        Route::get('/transfer-produksi/{id}/detail/{sid}/mesin-cracking/save/without-cracking', 'save_all_without_cracking')->name('save-all-without-cracking');
        Route::get('/transfer-produksi/{id}/detail/{sid}/mesin-cracking/destroy/{tid}', 'destroy')->name('hapus-mesin-cracking');
        Route::get('/transfer-produksi/{id}/detail/{sid}/mesin-cracking/destroy/', 'destroy_all')->name('destroy-all-mesin-cracking');
    });
    /* Share Line */
    Route::controller(ShareLineController::class)->group(function () {
        Route::get('/share-line', 'index')->name('share-line');
        Route::get('/share-line/all', 'get_share_line_all')->name('all-share-line');
        Route::get('/share-line/today', 'get_share_line_today')->name('today-share-line');
        Route::get('/share-line/yesterday', 'get_share_line_yesterday')->name('yesterday-share-line');
        Route::get('/share-line/weekly', 'get_share_line_weekly')->name('weekly-share-line');
        Route::get('/share-line/monthly', 'get_share_line_monthly')->name('monthly-share-line');
        Route::get('/share-line/shift', 'get_shift_share_line')->name('shift-share-line');
        Route::get('/share-line/lines', 'get_lines_share_line')->name('lines-share-line');
        Route::get('/share-line/lines-other', 'get_lines_other_share_line')->name('lines-other-share-line');
        Route::get('/share-line/lines-update', 'get_lines_update_share_line')->name('lines-update-share-line');
        Route::get('/share-line/count', 'get_count_share_line')->name('count-share-line');
        Route::get('/share-line/label', 'get_label_share_line')->name('label-share-line');
        Route::get('/share-line/label/po', 'get_label_po')->name('label-po');
        Route::get('/share-line/net-gross', 'get_net_gross_share_line')->name('net-gross-share-line');
        Route::get('/share-line/leader', 'get_leader_share_line')->name('leader-share-line');
        Route::get('/share-line/user', 'get_user_share_line')->name('user-share-line');
        Route::get('/share-line/supervisor', 'get_supervisor_share_line')->name('supervisor-share-line');
        Route::get('/share-line/add', 'store')->name('tambah-share-line');
        Route::get('/share-line/{id}/update', 'update')->name('update-share-line');
        Route::get('/share-line/{id}/destroy', 'destroy')->name('hapus-share-line');
        Route::get('/share-line/sh/view/{data}', 'view_sh')->name('view-sh-data');
        Route::get('/share-line/sh/finish/all/{idp}/{idl}/history', 'all_history_finish_sh')->name('sh-history-finish-ultraviolet');
        Route::get('/share-line/sh/reject/ultraviolet/{idp}/{idl}/history', 'all_history_reject_sh')->name('sh-history-reject-ultraviolet');
        Route::get('/share-line/sh/reject/sorting-cutting/{idp}/{idl}/history', 'all_history_sorting_cutting_sh')->name('sh-history-sorting-cutting-ultraviolet');
        Route::get('/share-line/sh/finish/all/{idp}/{idl}', 'all_finish_sh')->name('sh-finish-ultraviolet');
        Route::get('/share-line/sh/finish/all/{idp}/{idl}/add', 'add_finish_sh')->name('add-sh-finish-ultraviolet');
        Route::get('/share-line/sh/packing/all/{idp}/{idl}', 'all_packing_sh')->name('sh-packing-ultraviolet');
        Route::get('/share-line/sh/packing/all/{idp}/{idl}/add', 'add_packing_sh')->name('add-sh-packing-ultraviolet');
        Route::get('/share-line/sh/reject/sorting-cutting/{idp}/{idl}', 'all_sorting_cutting_sh')->name('sh-sorting-cutting-ultraviolet');
        Route::get('/share-line/sh/reject/sorting-cutting/{idp}/{idl}/store', 'store_sorting_cutting_sh')->name('store-sh-sorting-cutting-ultraviolet');
        Route::get('/share-line/sh/reject/ultraviolet/{idp}/{idl}', 'all_reject_sh')->name('sh-reject-ultraviolet');
        Route::get('/share-line/sh/reject/ultraviolet/{idp}/{idl}/store', 'store_reject_sh')->name('store-sh-reject-ultraviolet');
        Route::get('/share-line/sh/tab/all/{idp}/{idl}/print/{id}', 'print_sh')->name('print-sh-ultraviolet');
        Route::get('/share-line/sh/tab/all/{idp}/{idl}/reset', 'reset_sh')->name('reset-sh-ultraviolet');
    });
    /* Sortir */
    Route::controller(SortingController::class)->group(function () {
        Route::get('/share-line/{id}/{idp}/{idl}/sortir', 'index')->name('sortir');
        Route::get('/share-line/{id}/{idp}/{idl}/sortir/product/{position}', 'get_product_raw_material')->name('product-sortir');
        Route::get('/share-line/{id}/{idp}/{idl}/sortir/all-finish', 'get_all_finish_sorting')->name('all-finish-sortir');
        Route::get('/share-line/{id}/{idp}/{idl}/sortir/all-reject', 'get_all_reject_sorting')->name('all-reject-sortir');
        Route::get('/share-line/{id}/{idp}/{idl}/sortir/all-shrink', 'get_all_shrink_sorting')->name('all-shrink-sortir');
        Route::get('/share-line/{id}/{idp}/{idl}/sortir/count', 'get_count_sorting')->name('count-sortir');
        Route::get('/share-line/{id}/{idp}/{idl}/sortir/cracking', 'get_cracking_sorting')->name('cracking-sortir');
        Route::get('/share-line/{id}/{idp}/{idl}/sortir/finish', 'get_finish_sorting')->name('finish-sortir');
        Route::get('/share-line/{id}/{idp}/{idl}/sortir/reject', 'get_reject_sorting')->name('reject-sortir');
        Route::get('/share-line/{id}/{idp}/{idl}/sortir/shrink', 'get_shrink_sorting')->name('shrink-sortir');
        Route::get('/share-line/{id}/{idp}/{idl}/sortir/search-finish', 'search_finish_sorting')->name('search-finish-sortir');
        Route::get('/share-line/{id}/{idp}/{idl}/sortir/search-reject', 'search_reject_sorting')->name('search-reject-sortir');
        Route::get('/share-line/{id}/{idp}/{idl}/sortir/{sid}/add/{zid}', 'store')->name('tambah-sortir');
        Route::get('/share-line/{id}/{idp}/{idl}/sortir/{sid}/destroy/{zid}', 'destroy')->name('hapus-sortir');
    });
    /* Cutting */
    Route::controller(CuttingController::class)->group(function () {
        Route::get('/share-line/{id}/{idp}/{idl}/sortir/cutting', 'index')->name('cutting');
        Route::get('/share-line/{id}/{idp}/{idl}/sortir/cutting/all-finish', 'get_all_finish_cutting')->name('all-finish-cutting');
        Route::get('/share-line/{id}/{idp}/{idl}/sortir/cutting/all-reject', 'get_all_reject_cutting')->name('all-reject-cutting');
        Route::get('/share-line/{id}/{idp}/{idl}/sortir/cutting/all-reject-view', 'get_all_reject_view_cutting')->name('all-reject-view-cutting');
        Route::get('/share-line/{id}/{idp}/{idl}/sortir/cutting/all-shrink', 'get_all_shrink_cutting')->name('all-shrink-cutting');
        Route::get('/share-line/{id}/{idp}/{idl}/sortir/cutting/all-tracing', 'get_all_tracing_cutting')->name('all-tracing-cutting');
        Route::get('/share-line/{id}/{idp}/{idl}/sortir/cutting/sorting-finish', 'get_all_finish_sorting')->name('sorting-finish-cutting');
        Route::get('/share-line/{id}/{idp}/{idl}/sortir/cutting/sorting-reject', 'get_all_reject_sorting')->name('sorting-reject-cutting');
        Route::get('/share-line/{id}/{idp}/{idl}/sortir/cutting/sorting-finish/add', 'add_finish_sorting')->name('add-sorting-finish-cutting');
        Route::get('/share-line/{id}/{idp}/{idl}/sortir/cutting/sorting-reject/add', 'add_reject_sorting')->name('add-sorting-reject-cutting');
        Route::get('/share-line/{id}/{idp}/{idl}/sortir/cutting/count', 'get_count_cutting')->name('count-cutting');
        Route::get('/share-line/{id}/{idp}/{idl}/sortir/cutting/finish', 'get_finish_cutting')->name('finish-cutting');
        Route::get('/share-line/{id}/{idp}/{idl}/sortir/cutting/reject', 'get_reject_cutting')->name('reject-cutting');
        Route::get('/share-line/{id}/{idp}/{idl}/sortir/cutting/shrink', 'get_shrink_cutting')->name('shrink-cutting');
        Route::get('/share-line/{id}/{idp}/{idl}/sortir/cutting/{sid}/add/{zid}', 'store')->name('tambah-cutting');
        Route::get('/share-line/{id}/{idp}/{idl}/sortir/cutting/{sid}/add/{zid}/reject', 'store_reject_view')->name('update-shrink-cutting');
        Route::get('/share-line/{id}/{idp}/{idl}/sortir/cutting/tracing/{sid}/add/{zid}', 'store_tracing')->name('tambah-tracing-cutting');
        Route::get('/share-line/{id}/{idp}/{idl}/sortir/cutting/{sid}/destroy/{zid}', 'destroy')->name('hapus-cutting');
    });
    /* Reprocess */
    Route::controller(ReprocessController::class)->group(function () {
        Route::get('/share-line/{id}/{idp}/{idl}/sortir/reproses', 'index')->name('reproses');
        Route::get('/share-line/{id}/{idp}/{idl}/sortir/reproses/all-reject', 'get_all_reject_reprocess')->name('all-reject-reproses');
        Route::get('/share-line/{id}/{idp}/{idl}/sortir/reproses/all-shrink', 'get_all_shrink_reprocess')->name('all-shrink-reproses');
        Route::get('/share-line/{id}/{idp}/{idl}/sortir/reproses/sorting-reject', 'get_all_reject_sorting')->name('sorting-reject-reproses');
        Route::get('/share-line/{id}/{idp}/{idl}/sortir/reproses/sorting-reject/add', 'add_reject_sorting')->name('add-sorting-reject-reproses');
        Route::get('/share-line/{id}/{idp}/{idl}/sortir/reproses/count', 'get_count_reprocess')->name('count-reproses');
        Route::get('/share-line/{id}/{idp}/{idl}/sortir/reproses/sum', 'get_sum_reprocess')->name('sum-reproses');
        Route::get('/share-line/{id}/{idp}/{idl}/sortir/reproses/{sid}/add/{zid}', 'store')->name('tambah-reproses');
        Route::get('/share-line/{id}/{idp}/{idl}/sortir/reproses/{sid}/destroy/{zid}', 'destroy')->name('hapus-reproses');
    });
    /* Ultraviolet */
    Route::controller(UltravioletController::class)->group(function () {
        /* Ultraviolets */
        Route::get('/share-line/{id}/{idp}/{idl}/ultraviolet', 'index')->name('ultraviolet');
        Route::get('/share-line/{id}/{idp}/{idl}/ultraviolet/count', 'get_count_ultraviolet')->name('count-ultraviolet');
        Route::get('/share-line/{id}/{idp}/{idl}/ultraviolet/sorting-cutting', 'get_sorting_cutting_ultraviolet')->name('sorting-cutting-ultraviolet');
        Route::get('/share-line/{id}/{idp}/{idl}/ultraviolet/finish', 'get_finish_ultraviolet')->name('finish-ultraviolet');
        Route::get('/share-line/{id}/{idp}/{idl}/ultraviolet/reject', 'get_reject_ultraviolet')->name('reject-ultraviolet');
        Route::get('/share-line/{id}/{idp}/{idl}/ultraviolet/shrink', 'get_shrink_ultraviolet')->name('shrink-ultraviolet');
        Route::get('/share-line/{id}/{idp}/{idl}/ultraviolet/product/total-weight', 'get_total_weight_product')->name('get-total-weight-product');
        Route::get('/share-line/{id}/{idp}/{idl}/ultraviolet/get-complete-not-ultraviolet', 'get_complete_not_ultraviolet')->name('complete-not-ultraviolet');
        Route::get('/share-line/{id}/{idp}/{idl}/ultraviolet/get-complete-finish', 'get_complete_finish_ultraviolet')->name('complete-finish-ultraviolet');
        Route::get('/share-line/{id}/{idp}/{idl}/ultraviolet/all-finish', 'get_all_finish_ultraviolet')->name('all-finish-ultraviolet');
        Route::get('/share-line/{id}/{idp}/{idl}/ultraviolet/all-transfer-merging', 'get_all_transfer_merging_ultraviolet')->name('all-transfer-merging-ultraviolet');
        Route::get('/share-line/{id}/{idp}/{idl}/ultraviolet/all-reject', 'get_all_reject_ultraviolet')->name('all-reject-ultraviolet');
        Route::get('/share-line/{id}/{idp}/{idl}/ultraviolet/all-reject-product', 'get_all_reject_product_ultraviolet')->name('all-reject-product-ultraviolet');
        Route::get('/share-line/{id}/{idp}/{idl}/ultraviolet/all-history', 'get_all_history_ultraviolet')->name('all-history-ultraviolet');
        Route::get('/share-line/{id}/{idp}/{idl}/ultraviolet/all-not-ultraviolet', 'get_all_not_ultraviolet')->name('all-not-ultraviolet');
        Route::get('/share-line/{id}/{idp}/{idl}/ultraviolet/all-not-passed', 'get_all_not_passed_ultraviolet')->name('all-not-passed-ultraviolet');
        Route::get('/share-line/{id}/{idp}/{idl}/ultraviolet/transfer/merging/add', 'add_transfer_merging_ultraviolet')->name('add-transfer-merging-ultraviolet');
        Route::get('/share-line/{id}/{idp}/{idl}/ultraviolet/transfer/merging/update/{sid}', 'update_transfer_merging_ultraviolet')->name('update-transfer-merging-ultraviolet');
        Route::get('/share-line/{id}/{idp}/{idl}/ultraviolet/transfer/merging/done/{sid}', 'done_transfer_merging_ultraviolet')->name('done-transfer-merging-ultraviolet');
        Route::get('/share-line/{id}/{idp}/{idl}/ultraviolet/transfer/merging/destroy/{sid}', 'destroy_transfer_merging_ultraviolet')->name('destroy-transfer-merging-ultraviolet');
        Route::get('/share-line/{id}/{idp}/{idl}/ultraviolet/transfer/merging/delete/{sid}', 'delete_transfer_merging_ultraviolet')->name('delete-transfer-merging-ultraviolet');
        Route::get('/share-line/{id}/{idp}/{idl}/ultraviolet/print/finish/view', 'view_print_finish_ultraviolet')->name('view-print-finish-ultraviolet');
        Route::get('/share-line/{id}/{idp}/{idl}/ultraviolet/print/finish/store', 'store_print_finish_ultraviolet')->name('store-print-finish-ultraviolet');
        Route::get('/share-line/{id}/{idp}/{idl}/ultraviolet/print/reject/view', 'view_label_reject_ultraviolet')->name('view-label-reject-ultraviolet');
        Route::get('/share-line/{id}/{idp}/{idl}/ultraviolet/print/reject/view/store', 'store_label_reject_ultraviolet')->name('store-label-reject-ultraviolet');
        Route::get('/share-line/{id}/{idp}/{idl}/ultraviolet/print/reject/store', 'store_print_reject_ultraviolet')->name('store-print-reject-ultraviolet');
        Route::get('/share-line/{id}/{idp}/{idl}/ultraviolet/print/not-ultraviolet/view', 'view_print_not_ultraviolet')->name('view-print-not-ultraviolet');
        Route::get('/share-line/{id}/{idp}/{idl}/ultraviolet/print/not-ultraviolet/label', 'view_label_not_ultraviolet')->name('view-label-not-ultraviolet');
        Route::get('/share-line/{id}/{idp}/{idl}/ultraviolet/print/not-ultraviolet/store', 'store_print_not_ultraviolet')->name('store-print-not-ultraviolet');
        Route::get('/share-line/{id}/{idp}/{idl}/ultraviolet/print/finish/{data}', 'print_finish_ultraviolet')->name('print-finish-ultraviolet');
        Route::get('/share-line/{id}/{idp}/{idl}/ultraviolet/print/reject/{data}', 'print_reject_ultraviolet')->name('print-reject-ultraviolet');
        Route::get('/share-line/{id}/{idp}/{idl}/ultraviolet/print/reject-product/{data}', 'print_reject_product_ultraviolet')->name('print-reject-product-ultraviolet');
        Route::get('/share-line/{id}/{idp}/{idl}/ultraviolet/print/not-ultraviolet/{data}', 'print_not_ultraviolet')->name('print-not-ultraviolet');
        Route::get('/share-line/{id}/{idp}/{idl}/ultraviolet/finish/store', 'store')->name('tambah-ultraviolet');
        Route::get('/share-line/{id}/{idp}/{idl}/ultraviolet/reject/store/product', 'store_reject_product')->name('tambah-reject-product-ultraviolet');
        Route::get('/share-line/{id}/{idp}/{idl}/ultraviolet/reject/store/{sid}', 'store_reject')->name('update-reject-ultraviolet');
        Route::get('/share-line/{id}/{idp}/{idl}/ultraviolet/not-ultraviolet/store', 'store_not_ultraviolet')->name('add-not-ultraviolet');
        Route::get('/share-line/{id}/{idp}/{idl}/ultraviolet/{sid}/destroy/{zid}', 'destroy')->name('hapus-ultraviolet');
        // By Product
        Route::get('/share-line/{id}/{idp}/{idl}/by-product', 'by_product')->name('by-product');
        Route::get('/share-line/{id}/{idp}/{idl}/by-product/count/finish', 'count_finish_by_product')->name('count-finish-by-product');
        Route::get('/share-line/{id}/{idp}/{idl}/by-product/count/reject', 'count_reject_by_product')->name('count-reject-by-product');
        Route::get('/share-line/{id}/{idp}/{idl}/by-product/view/finish', 'get_all_finish_by_product')->name('all-finish-by-product');
        Route::get('/share-line/{id}/{idp}/{idl}/by-product/view/reject', 'get_all_reject_by_product')->name('all-reject-by-product');
        Route::get('/share-line/{id}/{idp}/{idl}/by-product/view/reject/sorting-cutting', 'get_all_sorting_cutting_by_product')->name('all-sorting-cutting-by-product');
    });
    /* WIP */
    Route::controller(WorkInProgressController::class)->group(function () {
        Route::get('/wip-spreadsheet', 'wip_spreadsheet')->name('wip-spreadsheet');
        Route::get('/wip', 'index')->name('wip-produksi');
        Route::get('/wip/finish/all', 'get_all_finish_wip')->name('all-finish-wip-produksi');
        Route::get('/wip/finish/detail/{id}', 'get_detail_finish_wip')->name('detail-finish-wip-produksi');
        Route::get('/wip/count', 'get_count_wip')->name('count-wip-produksi');
        Route::get('/wip/finish', 'get_finish_wip')->name('finish-wip-produksi');
        Route::get('/wip/view/ultraviolet/finish', 'get_ultraviolet_finish')->name('ultraviolet-finish-wip-produksi');
        Route::get('/wip/view/ultraviolet/finish/detail/{id}', 'get_detail_ultraviolet_finish')->name('detail-ultraviolet-finish-wip-produksi');
        Route::get('/wip/view/pallet/production', 'get_pallet_production')->name('pallet-production-wip-produksi');
        Route::get('/wip/view/pallet/contains', 'get_contains_production')->name('contains-production-wip-produksi');
        Route::get('/wip/view/pallet/print/get', 'get_wip')->name('get-wip-produksi');
        Route::get('/wip/add', 'store')->name('tambah-wip-produksi');
        Route::get('/wip/{id}/update', 'update')->name('tambah-sak-wip-produksi');
        Route::get('/wip/{id}/destroy', 'destroy')->name('hapus-wip-produksi');
        Route::get('/wip/{id}/update/{sid}', 'update_detail')->name('edit-detail-wip-produksi');
        Route::get('/wip/{id}/reset/{sid}', 'reset_detail')->name('reset-detail-wip-produksi');
    });
    /* Plug Sample */
    Route::controller(PlugSampleController::class)->group(function () {
        Route::get('/plug-sample', 'index')->name('plug-sample');
        Route::get('/plug-sample/count', 'get_count_plug_sample')->name('count-plug-sample');
        Route::get('/plug-sample/all', 'get_all_plug_sample')->name('all-plug-sample');
        Route::get('/plug-sample/today', 'get_today_plug_sample')->name('today-plug-sample');
        Route::get('/plug-sample/yesterday', 'get_yesterday_plug_sample')->name('yesterday-plug-sample');
        Route::get('/plug-sample/weekly', 'get_weekly_plug_sample')->name('weekly-plug-sample');
        Route::get('/plug-sample/monthly', 'get_monthly_plug_sample')->name('monthly-plug-sample');
        Route::get('/plug-sample/shift', 'get_shift_plug_sample')->name('shift-plug-sample');
        Route::get('/plug-sample/po', 'get_po_plug_sample')->name('po-plug-sample');
        Route::get('/plug-sample/rapid-test', 'get_rapid_test_plug_sample')->name('rapid-test-plug-sample');
        Route::get('/plug-sample/label', 'get_label_plug_sample')->name('label-plug-sample');
        Route::get('/plug-sample/supervisor', 'get_supervisor_plug_sample')->name('supervisor-plug-sample');
        Route::get('/plug-sample/add', 'add_plug_sample')->name('add-plug-sample');
        Route::get('/plug-sample/{id}/update', 'update_plug_sample')->name('update-plug-sample');
        Route::get('/plug-sample/{id}/destroy', 'destroy_plug_sample')->name('destroy-plug-sample');
    });
    /* Plug Sample Detail */
    Route::controller(PlugSampleDetailController::class)->group(function () {
        Route::get('/plug-sample/{id}/detail-plug-sample', 'index')->name('detail-plug-sample');
        Route::get('/plug-sample/{id}/detail-plug-sample/count', 'get_count_detail_plug_sample')->name('count-detail-plug-sample');
        Route::get('/plug-sample/{id}/detail-plug-sample/sh', 'get_sh_detail_plug_sample')->name('sh-detail-plug-sample');
        Route::get('/plug-sample/{id}/detail-plug-sample/{data}/sh/print', 'print_finish_sh_plug_sample')->name('print-finish-sh-plug-sample');
        Route::get('/plug-sample/{id}/detail-plug-sample/{data}/sh/print/{sid}', 'print_finish_sh_detail_plug_sample')->name('print-finish-sh-detail-plug-sample');
        Route::get('/plug-sample/{id}/detail-plug-sample/all', 'all_detail_plug_sample')->name('all-detail-plug-sample');
        Route::get('/plug-sample/{id}/detail-plug-sample/add', 'add_detail_plug_sample')->name('add-detail-plug-sample');
        Route::get('/plug-sample/{id}/detail-plug-sample/{sid}/update', 'update_detail_plug_sample')->name('update-detail-plug-sample');
        Route::get('/plug-sample/{id}/detail-plug-sample/{sid}/reset', 'reset_detail_plug_sample')->name('reset-detail-plug-sample');
        Route::get('/plug-sample/{id}/detail-plug-sample/destroy/{data}', 'destroy_detail_plug_sample')->name('destroy-detail-plug-sample');
    });
    /* Metal Detector */
    Route::controller(MetalDetectorController::class)->group(function () {
        Route::get('/metal-detector', 'index')->name('metal-detector');
        Route::get('/metal-detector/count', 'get_count_metal_detector')->name('count-metal-detector');
        Route::get('/metal-detector/history', 'get_history_metal_detector')->name('history-metal-detector');
        Route::get('/metal-detector/all', 'get_all_metal_detector')->name('all-metal-detector');
        Route::get('/metal-detector/today', 'get_today_metal_detector')->name('today-metal-detector');
        Route::get('/metal-detector/yesterday', 'get_yesterday_metal_detector')->name('yesterday-metal-detector');
        Route::get('/metal-detector/weekly', 'get_weekly_metal_detector')->name('weekly-metal-detector');
        Route::get('/metal-detector/monthly', 'get_monthly_metal_detector')->name('monthly-metal-detector');
        Route::get('/metal-detector/shift', 'get_shift_metal_detector')->name('shift-metal-detector');
        Route::get('/metal-detector/supervisor', 'get_supervisor_metal_detector')->name('supervisor-metal-detector');
        Route::get('/metal-detector/pallet', 'get_pallet_metal_detector')->name('pallet-metal-detector');
        Route::get('/metal-detector/add', 'add_metal_detector')->name('add-metal-detector');
        Route::get('/metal-detector/{id}/update', 'update_metal_detector')->name('update-metal-detector');
        Route::get('/metal-detector/{id}/destroy', 'destroy_metal_detector')->name('destroy-metal-detector');
    });
    /* Metal Detector Detail */
    Route::controller(MetalDetectorDetailController::class)->group(function () {
        Route::get('/metal-detector/{id}/detail', 'index')->name('detail-metal-detector');
        Route::get('/metal-detector/{id}/detail-metal-detector/count', 'get_count_detail_metal_detector')->name('count-detail-metal-detector');
        Route::get('/metal-detector/{id}/detail-metal-detector/finish', 'finish_detail_metal_detector')->name('finish-detail-metal-detector');
        Route::get('/metal-detector/{id}/detail-metal-detector/all', 'all_detail_metal_detector')->name('all-detail-metal-detector');
        Route::get('/metal-detector/{id}/detail-metal-detector/add', 'add_detail_metal_detector')->name('add-detail-metal-detector');
        Route::get('/metal-detector/{id}/detail-metal-detector/{sid}/update', 'update_detail_metal_detector')->name('update-detail-metal-detector');
        Route::get('/metal-detector/{id}/detail-metal-detector/{sid}/reset', 'reset_detail_metal_detector')->name('reset-detail-metal-detector');
        Route::get('/metal-detector/{id}/detail-metal-detector/{sid}/destroy', 'destroy_detail_metal_detector')->name('destroy-detail-metal-detector');
    });
    /* Rapid Test */
    Route::controller(RapidTestController::class)->group(function () {
        Route::get('/rapid-test', 'index')->name('rapid-test');
        Route::get('/rapid-test/count', 'get_count_rapid_test')->name('count-rapid-test');
        Route::get('/rapid-test/history', 'get_history_rapid_test')->name('history-rapid-test');
        Route::get('/rapid-test/all', 'get_all_rapid_test')->name('all-rapid-test');
        Route::get('/rapid-test/today', 'get_today_rapid_test')->name('today-rapid-test');
        Route::get('/rapid-test/yesterday', 'get_yesterday_rapid_test')->name('yesterday-rapid-test');
        Route::get('/rapid-test/weekly', 'get_weekly_rapid_test')->name('weekly-rapid-test');
        Route::get('/rapid-test/monthly', 'get_monthly_rapid_test')->name('monthly-rapid-test');
        Route::get('/rapid-test/shift', 'get_shift_rapid_test')->name('shift-rapid-test');
        Route::get('/rapid-test/pallet', 'get_pallet_rapid_test')->name('pallet-rapid-test');
        Route::get('/rapid-test/add', 'add_rapid_test')->name('add-rapid-test');
        Route::get('/rapid-test/{id}/update', 'update_rapid_test')->name('update-rapid-test');
        Route::get('/rapid-test/{id}/destroy', 'destroy_rapid_test')->name('destroy-rapid-test');
        Route::get('/rapid-test/sh', 'get_sh_rapid_test')->name('sh-rapid-test');
        Route::get('/rapid-test/sh/{sid}/update', 'update_sh_rapid_test')->name('update-sh-rapid-test');
        Route::get('/rapid-test/sh/{sid}/move', 'move_sh_rapid_test')->name('move-sh-rapid-test');
        Route::get('/rapid-test/sh/{sid}/reset', 'reset_sh_rapid_test')->name('reset-sh-rapid-test');
        Route::get('/rapid-test/sh/{sid}/destroy', 'destroy_sh_rapid_test')->name('destroy-sh-rapid-test');
    });
    /* Rapid Test Detail */
    Route::controller(RapidTestDetailController::class)->group(function () {
        Route::get('/rapid-test/{id}/detail', 'index')->name('detail-rapid-test');
        Route::get('/rapid-test/{id}/detail-rapid-test/action-list', 'action_list_detail_rapid_test')->name('action-list-detail-rapid-test');
        Route::get('/rapid-test/{id}/detail-rapid-test/count', 'get_count_detail_rapid_test')->name('count-detail-rapid-test');
        Route::get('/rapid-test/{id}/detail-rapid-test/sample_in/get', 'get_sample_in_detail_rapid_test')->name('sample-in-detail-rapid-test');
        Route::get('/rapid-test/{id}/detail-rapid-test/sample_out/get', 'get_sample_out_detail_rapid_test')->name('sample-out-detail-rapid-test');
        Route::get('/rapid-test/{id}/detail-rapid-test/sample_in/save', 'save_sample_in_detail_rapid_test')->name('save-sample-in-detail-rapid-test');
        Route::get('/rapid-test/{id}/detail-rapid-test/sample_out/save', 'save_sample_out_detail_rapid_test')->name('save-sample-out-detail-rapid-test');
        Route::get('/rapid-test/{id}/detail-rapid-test/finish', 'finish_detail_rapid_test')->name('finish-detail-rapid-test');
        Route::get('/rapid-test/{id}/detail-rapid-test/all', 'all_detail_rapid_test')->name('all-detail-rapid-test');
        Route::get('/rapid-test/{id}/detail-rapid-test/reprocesses', 'reprocesses_detail_rapid_test')->name('reprocesses-detail-rapid-test');
        Route::get('/rapid-test/{id}/detail-rapid-test/add', 'add_detail_rapid_test')->name('add-detail-rapid-test');
        Route::get('/rapid-test/{id}/detail-rapid-test/action', 'action_detail_rapid_test')->name('action-detail-rapid-test');
        Route::get('/rapid-test/{id}/detail-rapid-test/reset', 'reset_action_detail_rapid_test')->name('reset-action-detail-rapid-test');
        Route::get('/rapid-test/{id}/detail-rapid-test/{sid}/update', 'update_detail_rapid_test')->name('update-detail-rapid-test');
        Route::get('/rapid-test/{id}/detail-rapid-test/{sid}/move', 'move_detail_rapid_test')->name('move-detail-rapid-test');
        Route::get('/rapid-test/{id}/detail-rapid-test/{sid}/reset', 'reset_detail_rapid_test')->name('reset-detail-rapid-test');
        Route::get('/rapid-test/{id}/detail-rapid-test/{sid}/destroy', 'destroy_detail_rapid_test')->name('destroy-detail-rapid-test');
    });
    /* Racking */
    Route::controller(RackingController::class)->group(function () {
        Route::get('/racking', 'index')->name('racking');
        Route::get('/racking/count', 'get_count_racking')->name('count-racking');
        Route::get('/racking/sack', 'get_sack_racking')->name('count-sack-racking');
        Route::get('/racking/weight', 'get_weight_racking')->name('count-weight-racking');
        Route::get('/racking/all', 'get_all_racking')->name('all-racking');
        Route::get('/racking/all-finish-goods', 'get_all_finish_goods_racking')->name('all-finish-goods-racking');
        Route::get('/racking/history', 'get_history_racking')->name('history-racking');
        Route::get('/racking/today', 'get_today_racking')->name('today-racking');
        Route::get('/racking/yesterday', 'get_yesterday_racking')->name('yesterday-racking');
        Route::get('/racking/weekly', 'get_weekly_racking')->name('weekly-racking');
        Route::get('/racking/monthly', 'get_monthly_racking')->name('monthly-racking');
        Route::get('/racking/search', 'get_search_racking')->name('search-racking');
        Route::get('/racking/pallet', 'get_pallet_racking')->name('pallet-racking');
        Route::get('/racking/pallet-warehouse', 'get_pallet_warehouse_racking')->name('pallet-warehouse-racking');
        Route::get('/racking/add', 'add_racking')->name('add-racking');
        Route::get('/racking/{id}/update', 'update_racking')->name('update-racking');
        Route::get('/racking/{id}/destroy', 'destroy_racking')->name('destroy-racking');
    });
    /* Racking Detail */
    Route::controller(RackingDetailController::class)->group(function () {
        Route::get('/racking/{id}/detail', 'index')->name('detail-racking');
        Route::get('/racking/{id}/detail-racking/pallet', 'get_new_pallet_racking')->name('new-pallet-racking');
        Route::get('/racking/{id}/detail-racking/count', 'get_count_detail_racking')->name('count-detail-racking');
        Route::get('/racking/{id}/detail-racking/all', 'all_detail_racking')->name('all-detail-racking');
        Route::get('/racking/{id}/detail-racking/finish', 'finish_detail_racking')->name('finish-detail-racking');
        Route::get('/racking/{id}/detail-racking/add', 'add_detail_racking')->name('add-detail-racking');
        Route::get('/racking/{id}/detail-racking/{sid}/update', 'update_detail_racking')->name('update-detail-racking');
        Route::get('/racking/{id}/detail-racking/{sid}/reset', 'reset_detail_racking')->name('reset-detail-racking');
        Route::get('/racking/{id}/detail-racking/{sid}/destroy', 'destroy_detail_racking')->name('destroy-detail-racking');
    });
    /* Authority Product */
    Route::controller(AuthorityProductController::class)->group(function () {
        Route::get('/authority-product', 'index')->name('authority-product');
        Route::get('/authority-product/count', 'get_count_authority_product')->name('count-authority-product');
        Route::get('/authority-product/all', 'get_all_authority_product')->name('all-authority-product');
        Route::get('/authority-product/today', 'get_today_authority_product')->name('today-authority-product');
        Route::get('/authority-product/yesterday', 'get_yesterday_authority_product')->name('yesterday-authority-product');
        Route::get('/authority-product/weekly', 'get_weekly_authority_product')->name('weekly-authority-product');
        Route::get('/authority-product/monthly', 'get_monthly_authority_product')->name('monthly-authority-product');
        Route::get('/authority-product/history', 'get_history_authority_product')->name('history-authority-product');
        Route::get('/authority-product/add', 'add_authority_product')->name('add-authority-product');
        Route::get('/authority-product/{id}/update', 'update_authority_product')->name('update-authority-product');
        Route::get('/authority-product/{id}/destroy', 'destroy_authority_product')->name('destroy-authority-product');
    });
    /* Authority Product Detail */
    Route::controller(AuthorityProductDetailController::class)->group(function () {
        Route::get('/authority-product/{id}/detail', 'index')->name('detail-authority-product');
        Route::get('/authority-product/{id}/detail-authority-product/count-sack', 'get_count_sack_detail_authority_product')->name('count-sack-detail-authority-product');
        Route::get('/authority-product/{id}/detail-authority-product/count-pallet', 'get_count_pallet_detail_authority_product')->name('count-pallet-detail-authority-product');
        Route::get('/authority-product/{id}/detail-authority-product/racking', 'get_racking_detail_authority_product')->name('get-racking-detail-authority-product');
        Route::get('/authority-product/{id}/detail-authority-product/{pid}/{rid}/move', 'save_racking_detail_authority_product')->name('save-racking-detail-authority-product');
        Route::get('/authority-product/{id}/detail-authority-product/all', 'all_detail_authority_product')->name('all-detail-authority-product');
        Route::get('/authority-product/{id}/detail-authority-product/finish', 'finish_detail_authority_product')->name('finish-detail-authority-product');
        Route::get('/authority-product/{id}/detail-authority-product/add', 'add_detail_authority_product')->name('add-detail-authority-product');
        Route::get('/authority-product/{id}/detail-authority-product/update', 'update_detail_authority_product')->name('update-detail-authority-product');
        Route::get('/authority-product/{id}/detail-authority-product/{pid}/{rid}/destroy', 'destroy_detail_authority_product')->name('destroy-detail-authority-product');
    });
    /* Shipment Product */
    Route::controller(ShipmentController::class)->group(function () {
        Route::get('/shipment', 'index')->name('shipment');
        Route::get('/shipment/count', 'get_count_shipment')->name('count-shipment');
        Route::get('/shipment/all', 'get_all_shipment')->name('all-shipment');
        Route::get('/shipment/today', 'get_today_shipment')->name('today-shipment');
        Route::get('/shipment/yesterday', 'get_yesterday_shipment')->name('yesterday-shipment');
        Route::get('/shipment/weekly', 'get_weekly_shipment')->name('weekly-shipment');
        Route::get('/shipment/monthly', 'get_monthly_shipment')->name('monthly-shipment');
        Route::get('/shipment/history', 'get_history_shipment')->name('history-shipment');
        Route::get('/shipment/goods-name', 'get_goods_name_shipment')->name('goods-name-shipment');
        Route::get('/shipment/add', 'add_shipment')->name('add-shipment');
        Route::get('/shipment/{id}/update', 'update_shipment')->name('update-shipment');
        Route::get('/shipment/{id}/destroy', 'destroy_shipment')->name('destroy-shipment');
    });
    /* Shipment Product Detail */
    Route::controller(ShipmentDetailController::class)->group(function () {
        Route::get('/shipment/{id}/detail', 'index')->name('detail-shipment');
        Route::get('/shipment/{id}/detail-shipment/all', 'all_detail_shipment')->name('all-detail-shipment');
        Route::get('/shipment/{id}/detail-shipment/finish', 'finish_detail_shipment')->name('finish-detail-shipment');
        Route::get('/shipment/{id}/detail-shipment/add', 'add_detail_shipment')->name('add-detail-shipment');
        Route::get('/shipment/{id}/detail-shipment/destroy', 'destroy_detail_shipment')->name('destroy-detail-shipment');
    });
    /* Tracking Product */
    Route::controller(TrackingController::class)->group(function () {
        Route::get('/tracking', 'index')->name('tracking');
        // Route::get('/tracking-pdf', 'export_pdf')->name('tracking-pdf');
        Route::post('/tracking-pdf', 'export_pdf')->name('tracking-pdf');
    });

    /* Reports */
    Route::controller(ReportController::class)->group(function () {
        /* Dashboard */
        Route::get('/reports/dashboard/stock-opname', 'stock_opname_report')->name('stock-opname-report');
        /* Print Labels */
        Route::get('/reports/print/labels/x', 'label_x')->name('print-label-x');
        Route::get('/reports/print/labels/y', 'label_y')->name('print-label-y');
        Route::get('/reports/print/labels/y/by-product', 'label_y_byproduct')->name('print-label-y-by-product');
        Route::get('/reports/print/labels/z', 'label_z')->name('print-label-z');
        Route::get('/reports/print/labels/y-z', 'label_y_z')->name('print-label-y-z');
        /* Incoming */
        Route::get('/reports/incoming/global', 'incoming_global')->name('incoming-global');
        Route::get('/reports/incoming/summary', 'incoming_summary')->name('incoming-summary');
        // Production
        Route::get('/reports/production/summary', 'production_summary')->name('production-summary');
        Route::get('/reports/production/summary/home', 'production_summary_home')->name('production-summary-home');
        Route::get('/reports/production/summary-po', 'production_summary_po')->name('production-summary-po');
        Route::get('/reports/production/line', 'production_by_line')->name('production-line');
        /* Transfer */
        Route::get('/reports/transfer/global', 'transfer_global')->name('transfer-global');
        Route::get('/reports/transfer/summary', 'transfer_summary')->name('transfer-summary');
        /* Cracking */
        Route::get('/reports/cracking/global', 'cracking_day')->name('cracking-day');
        /* Share Lines */
        Route::get('/reports/sortir/global', 'sorting_day')->name('sorting-day');
        Route::get('/reports/cutting/global', 'cutting_day')->name('cutting-day');
        Route::get('/reports/ultraviolet/global', 'ultraviolet_day')->name('ultraviolet-day');
        /* WIP */
        // Route::get('/reports/wip/global', 'wip_report')->name('wip-report');
        /* Plug Sample */
        Route::get('/reports/plug-sample/global', 'plug_sample_report')->name('plug-sample-report');
        /* Metal Detector */
        Route::get('/reports/metal-detector/global', 'metal_detector_report')->name('metal-detector-report');
        /* Rapid Test */
        Route::get('/reports/rapid-test/main', 'rapid_report_main')->name('rapid-report-main');
        Route::get('/reports/rapid-test/reproses', 'rapid_report_reproses')->name('rapid-report-reproses');
        /* Racking */
        Route::get('/reports/racking/global', 'racking_report')->name('racking-report');
        /* Authority Product */
        Route::get('/reports/authority-product/global', 'authority_product_reports')->name('authority-product-report');
        /* Shipment */
        Route::get('/reports/shipments/global', 'shipments_report')->name('shipments-report');
        Route::get('/reports/shipments/template', 'shipments_template_report')->name('shipments-template-report');
    });
});
