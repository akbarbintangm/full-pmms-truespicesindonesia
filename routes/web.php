<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\HistoryController;
use App\Http\Controllers\WebsiteController; /* Unused */
use App\Http\Controllers\TransactionController; /* Unused */
use App\Http\Controllers\ReportController;
use App\Http\Controllers\RawMaterialController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\SackWeightController;
use App\Http\Controllers\ShiftController;
use App\Http\Controllers\LineController;
use App\Http\Controllers\PalletProductionController; /* Coming Soon */
use App\Http\Controllers\PalletWarehouseController; /* Coming Soon */
use App\Http\Controllers\UserController;
use App\Http\Controllers\MenuAccessController;
use App\Http\Controllers\LabelController;
use App\Http\Controllers\LabelDetailController;
use App\Http\Controllers\ProductionController;
use App\Http\Controllers\ProductionDetailController;
use App\Http\Controllers\PreCrackingController; /* Unused, Backlog */
use App\Http\Controllers\CrackingController;
use App\Http\Controllers\ShareLineController;
use App\Http\Controllers\SortingController;
use App\Http\Controllers\CuttingController;
use App\Http\Controllers\ReprocessController;
use App\Http\Controllers\UltravioletController;
use App\Http\Controllers\WorkInProgressController;
use App\Http\Controllers\RapidTestController; /* Coming Soon */
use App\Http\Controllers\MethalDetectorController; /* Coming Soon */
use App\Http\Controllers\RackingController; /* Coming Soon */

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
    return redirect('/dashboard');
})->name('reset');
/* Login & Logout */
Route::controller(LoginController::class)->group(function () {
    Route::get('/auth-login', 'index')->name('auth-login')->middleware('guest');
    Route::post('/auth-login', 'login')->name('auth');
    Route::get('/auth-logout', 'logout')->name('auth-logout');
    Route::get('/reset-auth-logout', 'password_reset_logout')->name('reset-auth-logout');
});
/* Register */
Route::controller(RegisterController::class)->group(function () {
    Route::get('/auth-register', 'index')->name('auth-register')->middleware('guest');
    Route::post('/auth-register', 'register')->name('register');
});
Route::middleware(['auth'])->group(function () {
    /* Dashboard */
    Route::controller(HomeController::class)->group(function () {
        Route::get('/', 'index')->name('home');
        Route::get('/dashboard', 'index')->name('dashboard');
        Route::get('/dashboard/all-production', 'get_all_production')->name('all-production-home');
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
        Route::get('/pallet/{id}/destroy', 'destroy')->name('hapus-pallet');
    });
    /* Pallet Warehouse */
    Route::controller(PalletWarehouseController::class)->group(function () {
        Route::get('/pallet-warehouse', 'index')->name('pallet-warehouse');
        Route::get('/pallet-warehouse/all', 'get_all_pallet_warehouses')->name('all-pallet-warehouse');
        Route::get('/pallet-warehouse/last-id', 'get_last_id_pallet_warehouses')->name('last-id-pallet-warehouse');
        Route::get('/pallet-warehouse/count', 'get_count_pallet_warehouses')->name('count-pallet-warehouse');
        Route::get('/pallet-warehouse/add', 'create')->name('tambah-pallet-warehouse');
        Route::get('/pallet-warehouse/{id}/update', 'update')->name('update-pallet-warehouse');
        Route::get('/pallet-warehouse/{id}/destroy', 'destroy')->name('hapus-pallet-warehouse');
    });
    /* Label Print */
    Route::controller(LabelController::class)->group(function () {
        /* Incoming Label */
        Route::get('/label-print', 'index')->name('label-print');
        Route::get('/label-print/get/label', 'get_label')->name('get-label-print');
        Route::get('/label-print/all', 'get_all_label_print')->name('all-label-print');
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
        Route::get('/label-print/{id}/detail/sack/get', 'get_sack_weight')->name('get-sak-label-print');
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
        Route::get('/transfer-produksi/{id}/detail/{sid}/mesin-cracking/all-net', 'get_all_net')->name('all-net-mesin-cracking');
        Route::get('/transfer-produksi/{id}/detail/{sid}/mesin-cracking/all-gross', 'get_all_gross')->name('all-gross-mesin-cracking');
        Route::get('/transfer-produksi/{id}/detail/{sid}/mesin-cracking/count', 'get_count')->name('count-mesin-cracking');
        Route::get('/transfer-produksi/{id}/detail/{sid}/mesin-cracking/susut', 'get_susut')->name('susut-mesin-cracking');
        Route::get('/transfer-produksi/{id}/detail/{sid}/mesin-cracking/net_weight', 'get_net_weight')->name('net-weight-mesin-cracking');
        Route::get('/transfer-produksi/{id}/detail/{sid}/mesin-cracking/gross_weight', 'get_gross_weight')->name('gross-weight-mesin-cracking');
        Route::get('/transfer-produksi/{id}/detail/{sid}/mesin-cracking/search', 'search')->name('cari-mesin-cracking');
        Route::get('/transfer-produksi/{id}/detail/{sid}/mesin-cracking/save/{tid}/{fid}', 'save')->name('simpan-mesin-cracking');
        Route::get('/transfer-produksi/{id}/detail/{sid}/mesin-cracking/save', 'save_all')->name('save-mesin-cracking');
        Route::get('/transfer-produksi/{id}/detail/{sid}/mesin-cracking/print/{tid}/{fid}', 'print')->name('print-mesin-cracking');
        Route::get('/transfer-produksi/{id}/detail/{sid}/mesin-cracking/print/{data}', 'print_all')->name('print-all-mesin-cracking');
        Route::get('/transfer-produksi/{id}/detail/{sid}/mesin-cracking/destroy/{tid}', 'destroy')->name('hapus-mesin-cracking');
        Route::get('/transfer-produksi/{id}/detail/{sid}/mesin-cracking/destroy/', 'destroy_all')->name('destroy-all-mesin-cracking');
    });
    /* Share Line */
    Route::controller(ShareLineController::class)->group(function () {
        Route::get('/share-line', 'index')->name('share-line');
        Route::get('/share-line/all', 'get_share_line')->name('all-share-line');
        Route::get('/share-line/shift', 'get_shift_share_line')->name('shift-share-line');
        Route::get('/share-line/lines', 'get_lines_share_line')->name('lines-share-line');
        Route::get('/share-line/lines-update', 'get_lines_update_share_line')->name('lines-update-share-line');
        Route::get('/share-line/count', 'get_count_share_line')->name('count-share-line');
        Route::get('/share-line/label', 'get_label_share_line')->name('label-share-line');
        Route::get('/share-line/net-gross', 'get_net_gross_share_line')->name('net-gross-share-line');
        Route::get('/share-line/leader', 'get_leader_share_line')->name('leader-share-line');
        Route::get('/share-line/user', 'get_user_share_line')->name('user-share-line');
        Route::get('/share-line/supervisor', 'get_supervisor_share_line')->name('supervisor-share-line');
        Route::get('/share-line/add', 'store')->name('tambah-share-line');
        Route::get('/share-line/{id}/update', 'update')->name('update-share-line');
        Route::get('/share-line/{id}/destroy', 'destroy')->name('hapus-share-line');
    });
    /* Sortir */
    Route::controller(SortingController::class)->group(function () {
        Route::get('/share-line/{id}/{idp}/{idl}/sorting', 'index')->name('sortir');
        Route::get('/share-line/{id}/{idp}/{idl}/sorting/product/{position}', 'get_product_raw_material')->name('product-sortir');
        Route::get('/share-line/{id}/{idp}/{idl}/sorting/all-finish', 'get_all_finish_sorting')->name('all-finish-sortir');
        Route::get('/share-line/{id}/{idp}/{idl}/sorting/all-reject', 'get_all_reject_sorting')->name('all-reject-sortir');
        Route::get('/share-line/{id}/{idp}/{idl}/sorting/all-shrink', 'get_all_shrink_sorting')->name('all-shrink-sortir');
        Route::get('/share-line/{id}/{idp}/{idl}/sorting/count', 'get_count_sorting')->name('count-sortir');
        Route::get('/share-line/{id}/{idp}/{idl}/sorting/finish', 'get_finish_sorting')->name('finish-sortir');
        Route::get('/share-line/{id}/{idp}/{idl}/sorting/reject', 'get_reject_sorting')->name('reject-sortir');
        Route::get('/share-line/{id}/{idp}/{idl}/sorting/shrink', 'get_shrink_sorting')->name('shrink-sortir');
        Route::get('/share-line/{id}/{idp}/{idl}/sorting/search-finish', 'search_finish_sorting')->name('search-finish-sortir');
        Route::get('/share-line/{id}/{idp}/{idl}/sorting/search-reject', 'search_reject_sorting')->name('search-reject-sortir');
        Route::get('/share-line/{id}/{idp}/{idl}/sorting/{sid}/add/{zid}', 'store')->name('tambah-sortir');
        Route::get('/share-line/{id}/{idp}/{idl}/sorting/{sid}/destroy/{zid}', 'destroy')->name('hapus-sortir');
    });
    /* Cutting */
    Route::controller(CuttingController::class)->group(function () {
        Route::get('/share-line/{id}/{idp}/{idl}/sorting/cutting', 'index')->name('cutting');
        Route::get('/share-line/{id}/{idp}/{idl}/sorting/cutting/all-finish', 'get_all_finish_cutting')->name('all-finish-cutting');
        Route::get('/share-line/{id}/{idp}/{idl}/sorting/cutting/all-reject', 'get_all_reject_cutting')->name('all-reject-cutting');
        Route::get('/share-line/{id}/{idp}/{idl}/sorting/cutting/all-shrink', 'get_all_shrink_cutting')->name('all-shrink-cutting');
        Route::get('/share-line/{id}/{idp}/{idl}/sorting/cutting/sorting-finish', 'get_all_finish_sorting')->name('sorting-finish-cutting');
        Route::get('/share-line/{id}/{idp}/{idl}/sorting/cutting/sorting-reject', 'get_all_reject_sorting')->name('sorting-reject-cutting');
        Route::get('/share-line/{id}/{idp}/{idl}/sorting/cutting/sorting-finish/add', 'add_finish_sorting')->name('add-sorting-finish-cutting');
        Route::get('/share-line/{id}/{idp}/{idl}/sorting/cutting/sorting-reject/add', 'add_reject_sorting')->name('add-sorting-reject-cutting');
        Route::get('/share-line/{id}/{idp}/{idl}/sorting/cutting/count', 'get_count_cutting')->name('count-cutting');
        Route::get('/share-line/{id}/{idp}/{idl}/sorting/cutting/finish', 'get_finish_cutting')->name('finish-cutting');
        Route::get('/share-line/{id}/{idp}/{idl}/sorting/cutting/reject', 'get_reject_cutting')->name('reject-cutting');
        Route::get('/share-line/{id}/{idp}/{idl}/sorting/cutting/shrink', 'get_shrink_cutting')->name('shrink-cutting');
        Route::get('/share-line/{id}/{idp}/{idl}/sorting/cutting/{sid}/add/{zid}', 'store')->name('tambah-cutting');
        Route::get('/share-line/{id}/{idp}/{idl}/sorting/cutting/{sid}/destroy/{zid}', 'destroy')->name('hapus-cutting');
    });
    /* Reprocess */
    Route::controller(ReprocessController::class)->group(function () {
        Route::get('/share-line/{id}/{idp}/{idl}/sorting/reproses', 'index')->name('reproses');
        /* Unused */ Route::get('/share-line/{id}/{idp}/{idl}/sorting/reproses/all-finish', 'get_all_finish_reprocess')->name('all-finish-reproses');
        Route::get('/share-line/{id}/{idp}/{idl}/sorting/reproses/all-reject', 'get_all_reject_reprocess')->name('all-reject-reproses');
        Route::get('/share-line/{id}/{idp}/{idl}/sorting/reproses/all-shrink', 'get_all_shrink_reprocess')->name('all-shrink-reproses');
        /* Unused */ Route::get('/share-line/{id}/{idp}/{idl}/sorting/reproses/sorting-finish', 'get_all_finish_sorting')->name('sorting-finish-reproses');
        Route::get('/share-line/{id}/{idp}/{idl}/sorting/reproses/sorting-reject', 'get_all_reject_sorting')->name('sorting-reject-reproses');
        /* Unused */ Route::get('/share-line/{id}/{idp}/{idl}/sorting/reproses/sorting-finish/add', 'add_finish_sorting')->name('add-sorting-finish-reproses');
        Route::get('/share-line/{id}/{idp}/{idl}/sorting/reproses/sorting-reject/add', 'add_reject_sorting')->name('add-sorting-reject-reproses');
        /* Unused */ Route::get('/share-line/{id}/{idp}/{idl}/sorting/reproses/cutting-finish', 'get_all_finish_cutting')->name('cutting-finish-reproses');
        /* Unused */ Route::get('/share-line/{id}/{idp}/{idl}/sorting/reproses/cutting-reject', 'get_all_reject_cutting')->name('cutting-reject-reproses');
        /* Unused */ Route::get('/share-line/{id}/{idp}/{idl}/sorting/reproses/cutting-finish/add', 'add_finish_cutting')->name('add-cutting-finish-reproses');
        /* Unused */ Route::get('/share-line/{id}/{idp}/{idl}/sorting/reproses/cutting-reject/add', 'add_reject_cutting')->name('add-cutting-reject-reproses');
        Route::get('/share-line/{id}/{idp}/{idl}/sorting/reproses/count', 'get_count_reprocess')->name('count-reproses');
        Route::get('/share-line/{id}/{idp}/{idl}/sorting/reproses/sum', 'get_finish_reprocess')->name('sum-reproses');
        /* Unused */ Route::get('/share-line/{id}/{idp}/{idl}/sorting/reproses/reject', 'get_reject_reprocess')->name('reject-reproses');
        /* Unused */ Route::get('/share-line/{id}/{idp}/{idl}/sorting/reproses/shrink', 'get_shrink_reprocess')->name('shrink-reproses');
        Route::get('/share-line/{id}/{idp}/{idl}/sorting/reproses/{sid}/add/{zid}', 'store')->name('tambah-reproses');
        Route::get('/share-line/{id}/{idp}/{idl}/sorting/reproses/{sid}/destroy/{zid}', 'destroy')->name('hapus-reproses');
    });
    /* Ultraviolet */
    Route::controller(UltravioletController::class)->group(function () {
        /* Ultraviolets */
        Route::get('/share-line/{id}/{idp}/{idl}/sorting/ultraviolet', 'index')->name('ultraviolet');
        Route::get('/share-line/{id}/{idp}/{idl}/sorting/ultraviolet/count', 'get_count_ultraviolet')->name('count-ultraviolet');
        Route::get('/share-line/{id}/{idp}/{idl}/sorting/ultraviolet/finish', 'get_finish_ultraviolet')->name('finish-ultraviolet');
        Route::get('/share-line/{id}/{idp}/{idl}/sorting/ultraviolet/reject', 'get_reject_ultraviolet')->name('reject-ultraviolet');
        Route::get('/share-line/{id}/{idp}/{idl}/sorting/ultraviolet/shrink', 'get_shrink_ultraviolet')->name('shrink-ultraviolet');
        Route::get('/share-line/{id}/{idp}/{idl}/sorting/ultraviolet/get-complete-finish', 'get_complete_finish_ultraviolet')->name('complete-finish-ultraviolet');
        // Route::get('/share-line/{id}/{idp}/{idl}/sorting/ultraviolet/get-complete-reject', 'get_complete_reject_ultraviolet')->name('complete-reject-ultraviolet');
        Route::get('/share-line/{id}/{idp}/{idl}/sorting/ultraviolet/all-finish', 'get_all_finish_ultraviolet')->name('all-finish-ultraviolet');
        Route::get('/share-line/{id}/{idp}/{idl}/sorting/ultraviolet/all-reject', 'get_all_reject_ultraviolet')->name('all-reject-ultraviolet');
        Route::get('/share-line/{id}/{idp}/{idl}/sorting/ultraviolet/print/finish/view', 'view_print_finish_ultraviolet')->name('view-print-finish-ultraviolet');
        // Route::get('/share-line/{id}/{idp}/{idl}/sorting/ultraviolet/print/reject/view', 'view_print_reject_ultraviolet')->name('view-print-reject-ultraviolet');
        Route::get('/share-line/{id}/{idp}/{idl}/sorting/ultraviolet/print/finish/store', 'store_print_finish_ultraviolet')->name('store-print-finish-ultraviolet');
        Route::get('/share-line/{id}/{idp}/{idl}/sorting/ultraviolet/print/reject/store', 'store_print_reject_ultraviolet')->name('store-print-reject-ultraviolet');
        Route::get('/share-line/{id}/{idp}/{idl}/sorting/ultraviolet/print/finish/{data}', 'print_finish_ultraviolet')->name('print-finish-ultraviolet');
        Route::get('/share-line/{id}/{idp}/{idl}/sorting/ultraviolet/print/reject/{data}', 'print_reject_ultraviolet')->name('print-reject-ultraviolet');
        Route::get('/share-line/{id}/{idp}/{idl}/sorting/ultraviolet/finish/store', 'store')->name('tambah-ultraviolet');
        //Route::get('/share-line/{id}/{idp}/{idl}/sorting/ultraviolet/reject/store', 'store_reject')->name('tambah-reject-ultraviolet');
        //Route::get('/share-line/{id}/{idp}/{idl}/sorting/ultraviolet/reject/add', 'add_reject')->name('tambah-produk-reject-ultraviolet');
        Route::get('/share-line/{id}/{idp}/{idl}/sorting/ultraviolet/{sid}/destroy/{zid}', 'destroy')->name('hapus-ultraviolet');
        // By Product
        Route::get('/share-line/{id}/{idp}/{idl}/by-product', 'by_product')->name('by-product');
        Route::get('/share-line/{id}/{idp}/{idl}/by-product/count/finish', 'count_finish_by_product')->name('count-finish-by-product');
        Route::get('/share-line/{id}/{idp}/{idl}/by-product/count/reject', 'count_reject_by_product')->name('count-reject-by-product');
        Route::get('/share-line/{id}/{idp}/{idl}/by-product/view/finish', 'get_all_finish_by_product')->name('all-finish-by-product');
        Route::get('/share-line/{id}/{idp}/{idl}/by-product/view/reject', 'get_all_reject_by_product')->name('all-reject-by-product');
    });
    /* WIP */
    Route::controller(WorkInProgressController::class)->group(function () {
        Route::get('/wip-produksi', 'index')->name('wip-produksi');
        Route::get('/wip-produksi/finish/all', 'get_all_finish_wip')->name('all-finish-wip-produksi');
        Route::get('/wip-produksi/finish/detail/{id}', 'get_detail_finish_wip')->name('detail-finish-wip-produksi');
        Route::get('/wip-produksi/count', 'get_count_wip')->name('count-wip-produksi');
        Route::get('/wip-produksi/finish', 'get_finish_wip')->name('finish-wip-produksi');
        Route::get('/wip-produksi/view/ultraviolet/finish', 'get_ultraviolet_finish')->name('ultraviolet-finish-wip-produksi');
        Route::get('/wip-produksi/view/ultraviolet/finish/detail/{id}', 'get_detail_ultraviolet_finish')->name('detail-ultraviolet-finish-wip-produksi');
        Route::get('/wip-produksi/view/pallet/production', 'get_pallet_production')->name('pallet-production-wip-produksi');
        Route::get('/wip-produksi/view/pallet/contains', 'get_contains_production')->name('contains-production-wip-produksi');
        Route::get('/wip-produksi/add', 'store')->name('tambah-wip-produksi');
        Route::get('/wip-produksi/{id}/update', 'update')->name('update-wip-produksi');
        Route::get('/wip-produksi/{id}/destroy', 'destroy')->name('hapus-wip-produksi');
    });
    /* Reports */
    Route::controller(ReportController::class)->group(function () {
        /* Incoming */
        Route::get('/reports/incoming/global', 'incoming_global')->name('incoming-global');
        Route::get('/reports/incoming/summary', 'incoming_summary')->name('incoming-summary');
        /* Transfer */
        Route::get('/reports/transfer/global', 'transfer_global')->name('transfer-global');
        Route::get('/reports/transfer/summary', 'transfer_summary')->name('transfer-summary');
        /* Cracking */
        Route::get('/reports/cracking/global', 'cracking_global')->name('cracking-global');
        Route::get('/reports/cracking/summary', 'cracking_summary')->name('cracking-summary');
        /* Share Line */
        Route::get('/reports/share-line/global', 'share_line_global')->name('share-line-global');
        Route::get('/reports/share-line/summary', 'share_line_summary')->name('share-line-summary');
        /* Reprocess */
        Route::get('/reports/reprocess/global', 'reprocess_global')->name('reprocess-global');
        Route::get('/reports/reprocess/summary', 'reprocess_summary')->name('reprocess-summary');
        /* WIP */
        Route::get('/reports/wip/global', 'wip_global')->name('wip-global');
        Route::get('/reports/wip/summary', 'wip_summary')->name('wip-summary');
    });
    // Incoming
    Route::get("/incoming-report-global", function () {return view("report/backup/incoming-report-global");});
    Route::get("/incoming-report-summary", function () {return view("report/backup/incoming-report-summary");});
    // Transfer Produksi
    Route::get("/trf-report-global", function () {return view("report/backup/trf-report-global");});
    Route::get("/trf-report-summary", function () {return view("report/backup/trf-report-summary");});
    // Cracking
    Route::get("/cracking-report-global", function () {return view("report/backup/cracking-report-global");});
    Route::get("/cracking-report-summary", function () {return view("report/backup/cracking-report-summary");});
    // Harian Produksi (Share Line)
    Route::get("/prod-report-global", function () {return view("report/backup/prod-report-global");});
    Route::get("/prod-report-summary", function () {return view("report/backup/prod-report-summary");});
    // Cracking Ulang
    Route::get("/recracking-report-global", function () {return view("report/backup/recracking-report-global");});
    Route::get("/recracking-report-summary", function () {return view("report/backup/recracking-report-summary");});
    // WIP Produksi
    Route::get("/wip-report-global", function () {return view("report/backup/wip-report-global");});
    Route::get("/wip-report-summary", function () {return view("report/backup/wip-report-summary");});
});
