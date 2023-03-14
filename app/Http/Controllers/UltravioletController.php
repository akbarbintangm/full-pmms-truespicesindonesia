<?php

namespace App\Http\Controllers;

use Abbreviation;
use DataTables;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Str;

class UltravioletController extends Controller
{
    /* NOTES */
    /*
        A. For Status Sorting for Sorting, Cutting, Reprocess, and Ultraviolets:
            0 are Rejected
            1 are Finished Good
        B. For Status in Ultraviolets
            0 in Sorting
            1 in Cutting
            2 in Reprocess
            3 in Ultraviolets
            4 in New Product (Cutting)
            0 default in Ultraviolets
            99 in Ultraviolets Not Passed for History or Unused in Ultraviolets
            98 in Ultraviolets Moved to Transfer Merging
            97 in Ultraviolets Transfer Merging
            96 in Ultraviolets Transfer Merging moved to Finish
            95 in Ultraviolets Passed Product Just for Print
            92 in Ultraviolets Remaining Result on Packed Product For Sample (not in UV, but in Share Line)
            93 in Ultraviolets Remaining Result on Product For Sample (not in UV, but in Share Line)
            94 in Ultraviolets Disabled Remaining Result on Product For History (not in UV, but in Share Line)
            91 in Ultraviolets Mixed Product UV in QC Sample (not in Productions, but in QC Sample)
            90 in Ultraviolets Mixed Product Rapid Test in QC Sample (not in Productions, but in QC Sample)
    */

    public function role()
    {
        if (Auth::user()->role == 'SA' || Auth::user()->role == 'DU' || Auth::user()->role == 'FIN' || Auth::user()->role == 'MO' || Auth::user()->role == 'HRD' || Auth::user()->role == 'AUD' || Auth::user()->role == 'KP' || Auth::user()->role == 'SP') {
            return 'grant';
        } elseif (Auth::user()->role == 'AP') {
            return 'grant';
        } elseif (Auth::user()->role == 'KW' || Auth::user()->role == 'AWH' || Auth::user()->role == 'KQC' || Auth::user()->role == 'QC') {
            return 'redirect';
        } elseif (Auth::user()->role == 'KB' || Auth::user()->role == '' || Auth::user()->role == ' ' || Auth::user()->role == null) {
            return 'logout';
        }
    }

    public function index(Request $request, $id, $idp, $idl)
    {
        if ($this->role() == 'grant') {
            $initialsName = Auth::user()->name;
            $name_array = explode(' ', trim($initialsName));
            $firstName = $name_array[0];
            $lastName = $name_array[count($name_array) - 1];
            $dataForPrintUltraviolet = DB::table('share_lines')
                ->select('share_lines.*')
                ->where('share_lines.id', $id)
                ->where('share_lines.id_label', $idl)
                ->where('share_lines.id_production', $idp)
                ->first();
            $dataShareLine = DB::table('share_lines')
                ->join('shifts', 'shifts.id', 'share_lines.shift')
                ->join('users as leader', 'leader.id', 'share_lines.id_leader')
                ->join('users as supervisor', 'supervisor.id', 'share_lines.id_supervisor')
                ->select('share_lines.*', 'shifts.shift', 'leader.name as leader', 'supervisor.name as supervisor')
                ->where('share_lines.id', $id)
                ->first();
            $pluckDataUserShareLine = DB::table('share_lines')
                ->where('share_lines.id', $id)
                ->pluck('share_lines.id_user_line')
                ->first();
            $explodedUserLine = explode(',', $pluckDataUserShareLine);
            $usersForLine = DB::table('users')
                ->select('users.name')
                ->whereIn('users.id', $explodedUserLine)
                ->get();
            $dataUltraviolet = DB::table('productions')
                ->join('users as users1', 'users1.id', 'productions.created_by')
                ->join('labels', 'labels.id', 'productions.id_label')
                ->join('suppliers', 'suppliers.id', 'labels.id_supplier')
                ->join('raw_materials', 'raw_materials.id', 'labels.id_bahan_baku')
                ->select('productions.*', 'labels.label', 'raw_materials.kode_bahan_baku', 'raw_materials.nama_bahan_baku', 'suppliers.nama_supplier', 'suppliers.kode_supplier', 'users1.name as created_by')
                ->where('productions.id', $idp)
                ->where('productions.id_label', $idl)
                ->first();
            $checkDataSorting = DB::table('sortings')
                ->select('sortings.*')
                ->where('sortings.id_share_line', $id)
                ->where('sortings.id_production', $idp)
                ->where('sortings.id_label', $idl)
                ->first();
            if (! $checkDataSorting) {
                return redirect()
                    ->route('sortir', ['id' => $id, 'idp' => $idp, 'idl' => $idl])
                    ->with('danger', 'Data Sortir belum terisi. Mohon isi data terlebih dahulu.');
            } else {
                if (! $dataUltraviolet) {
                    return redirect()
                        ->route('transfer-produksi')
                        ->with('danger', 'Data Incoming, Transfer, Pre-Cracking, dan Cracking belum terisi. Mohon isi data terlebih dahulu.');
                } elseif (! $dataShareLine) {
                    return redirect()
                        ->route('share-line')
                        ->with('danger', 'Data Share Line belum terisi.');
                } else {
                    return view('produksi/share-line/ultraviolet', compact('firstName', 'lastName', 'dataShareLine', 'usersForLine', 'dataUltraviolet', 'dataForPrintUltraviolet'));
                }
            }
        } elseif ($this->role() == 'redirect') {
            return redirect()
                ->route('dashboard')
                ->with('warning', 'Anda tidak diperbolehkan masuk ke Produksi Harian!');
        } else {
            Auth::Logout();

            return redirect()
                ->route('auth-login')
                ->with('info', 'Akun Anda tidak diperbolehkan masuk kedalam sistem.');
        }
    }

    public function get_count_ultraviolet(Request $request, $id, $idp, $idl)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $countTotalUltraviolet = DB::table('ultraviolets')
                    ->select('ultraviolets.*')
                    ->where('ultraviolets.id_share_line', $id)
                    ->where('ultraviolets.id_production', $idp)
                    ->where('ultraviolets.id_label', $idl)
                    ->whereNotIn('ultraviolets.status_ultraviolet', [92, 93, 94, 95, 96, 97, 98, 99])
                    ->count();
                if ($countTotalUltraviolet) {
                    return json_encode(['code' => 1, 'count' => $countTotalUltraviolet]);
                } else {
                    return json_encode(['code' => 0, 'count' => '0']);
                }
            } else {
                return redirect()
                    ->back()
                    ->with('danger', 'Akses tidak diijinkan!');
            }
        } elseif ($this->role() == 'redirect') {
            return redirect()
                ->route('dashboard')
                ->with('warning', 'Anda tidak diperbolehkan masuk ke Produksi Harian!');
        } else {
            Auth::Logout();

            return redirect()
                ->route('auth-login')
                ->with('info', 'Akun Anda tidak diperbolehkan masuk kedalam sistem.');
        }
    }

    public function get_shrink_ultraviolet(Request $request, $id, $idp, $idl)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $dataFinishSorting = DB::table('sortings')
                    //->where('sortings.status_sorting',1)
                    ->where('sortings.id_share_line', $id)
                    ->where('sortings.id_production', $idp)
                    ->where('sortings.id_label', $idl)
                    ->whereIn('sortings.status', [/* 0, */ 3])
                    ->whereNot('sortings.berat_bruto_sorting', 0)
                    ->whereNot('sortings.berat_keranjang_sorting', 0)
                    ->whereNot('sortings.berat_netto_sorting', 0)
                    // ->whereNot('sortings.susut_sorting', null)
                    ->pluck('sortings.berat_netto_sorting')
                    ->sum();
                $dataFinishCutting = DB::table('cuttings')
                    //->where('cuttings.status_sorting',1)
                    ->where('cuttings.id_share_line', $id)
                    ->where('cuttings.id_production', $idp)
                    ->where('cuttings.id_label', $idl)
                    //->whereIn('cuttings.status',[/* 1, */3])
                    ->whereIn('cuttings.status', [4, 3])
                    ->whereNot('cuttings.status', 99)
                    ->whereNot('cuttings.berat_bruto_cutting', 0)
                    ->whereNot('cuttings.berat_keranjang_cutting', 0)
                    ->whereNot('cuttings.berat_netto_cutting', 0)
                    // ->whereNot('cuttings.susut_cutting', null)
                    ->pluck('cuttings.berat_netto_cutting')
                    ->sum();
                $calcFinish = $dataFinishSorting + $dataFinishCutting;
                $dataInputTotalWeight = DB::table('ultraviolets')
                    ->where('ultraviolets.id_share_line', $id)
                    ->where('ultraviolets.id_production', $idp)
                    ->where('ultraviolets.id_label', $idl)
                    //->where('ultraviolets.status_sorting',1)
                    //->whereNotIn('ultraviolets.status',[92, 93, 94, 95, 96, 97, 98, 99])
                    ->whereNotIn('ultraviolets.status_ultraviolet', [92, 93, 94, 95, 96, 97, 98, 99])
                    ->pluck('ultraviolets.berat_netto_ultraviolet')
                    ->sum();
                $subTotalProductNetto = DB::table('ultraviolets')
                    ->where('ultraviolets.id_share_line', $id)
                    ->where('ultraviolets.id_production', $idp)
                    ->where('ultraviolets.id_label', $idl)
                    ->whereIn('ultraviolets.status_sorting', [1, 0])
                    ->whereNot('ultraviolets.produk_bahan_baku', 'LIKE', '%Jamur UV%')
                    ->whereNot('ultraviolets.produk_bahan_baku', 'LIKE', '%Jamur UV Jamur%')
                    //->whereNotIn('ultraviolets.status',[92, 93, 94, 95, 96, 97, 98, 99])
                    ->whereNotIn('ultraviolets.status_ultraviolet', [92, 93, 94, 95, 96, 97, 98, 99])
                    ->pluck('ultraviolets.berat_netto_ultraviolet')
                    ->sum();
                $subTotalByProductNetto = DB::table('ultraviolets')
                    ->where('ultraviolets.id_share_line', $id)
                    ->where('ultraviolets.id_production', $idp)
                    ->where('ultraviolets.id_label', $idl)
                    ->whereIn('ultraviolets.status_sorting', [0])
                    ->where('ultraviolets.produk_bahan_baku', 'LIKE', '%Jamur UV%')
                    //->whereNotIn('ultraviolets.status',[92, 93, 94, 95, 96, 97, 98, 99])
                    ->whereNotIn('ultraviolets.status_ultraviolet', [92, 93, 94, 95, 96, 97, 98, 99])
                    ->pluck('ultraviolets.berat_netto_ultraviolet')
                    ->sum();
                $finalSumShrink = $calcFinish - ($subTotalProductNetto + $subTotalByProductNetto);
                if ($calcFinish) {
                    return json_encode(['code' => 1, 'count' => number_format($finalSumShrink, 2)]);
                } else {
                    return json_encode(['code' => 0, 'count' => '0']);
                }
            } else {
                return redirect()
                    ->back()
                    ->with('danger', 'Akses tidak diijinkan!');
            }
        } elseif ($this->role() == 'redirect') {
            return redirect()
                ->route('dashboard')
                ->with('warning', 'Anda tidak diperbolehkan masuk ke Produksi Harian!');
        } else {
            Auth::Logout();

            return redirect()
                ->route('auth-login')
                ->with('info', 'Akun Anda tidak diperbolehkan masuk kedalam sistem.');
        }
    }

    public function get_total_weight_product(Request $request, $id, $idp, $idl)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $dataFinishUltraviolet = DB::table('ultraviolets')
                    ->where('ultraviolets.id_share_line', $id)
                    ->where('ultraviolets.id_production', $idp)
                    ->where('ultraviolets.id_label', $idl)
                    ->where('ultraviolets.id', $request['id'])
                    ->where('ultraviolets.produk_bahan_baku', $request['product'])
                    ->where('ultraviolets.status_sorting', 1)
                    ->where('ultraviolets.status_final', 1)
                    ->where('ultraviolets.status', 0)
                    //->whereNotIn('ultraviolets.status',[92, 93, 94, 95, 96, 97, 98, 99])
                    ->whereNotIn('ultraviolets.status_ultraviolet', [92, 93, 94, 95, 96, 97, 98, 99])
                    /* ->whereNot('ultraviolets.berat_bruto_ultraviolet',0)
                        ->whereNot('ultraviolets.berat_keranjang_ultraviolet',0)
                        ->whereNot('ultraviolets.berat_netto_ultraviolet',0) */
                    //->whereNot('ultraviolets.susut_ultraviolet',null)
                    ->pluck('ultraviolets.total_berat')
                    ->first();
                if ($dataFinishUltraviolet) {
                    return json_encode(['code' => 1, 'count' => number_format($dataFinishUltraviolet, 2)]);
                } else {
                    return json_encode(['code' => 0, 'count' => '0']);
                }
            } else {
                return redirect()
                    ->back()
                    ->with('danger', 'Akses tidak diijinkan!');
            }
        } elseif ($this->role() == 'redirect') {
            return redirect()
                ->route('dashboard')
                ->with('warning', 'Anda tidak diperbolehkan masuk ke Produksi Harian!');
        } else {
            Auth::Logout();

            return redirect()
                ->route('auth-login')
                ->with('info', 'Akun Anda tidak diperbolehkan masuk kedalam sistem.');
        }
    }

    public function get_sorting_cutting_ultraviolet(Request $request, $id, $idp, $idl)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $dataFinishSorting = DB::table('sortings')
                    //->where('sortings.status_sorting',1)
                    ->where('sortings.id_share_line', $id)
                    ->where('sortings.id_production', $idp)
                    ->where('sortings.id_label', $idl)
                    ->whereIn('sortings.status', [/* 0, */ 3])
                    ->whereNot('sortings.berat_bruto_sorting', 0)
                    ->whereNot('sortings.berat_keranjang_sorting', 0)
                    ->whereNot('sortings.berat_netto_sorting', 0)
                    // ->whereNot('sortings.susut_sorting', null)
                    ->pluck('sortings.berat_netto_sorting')
                    ->sum();
                $dataFinishCutting = DB::table('cuttings')
                    //->where('cuttings.status_sorting',1)
                    ->where('cuttings.id_share_line', $id)
                    ->where('cuttings.id_production', $idp)
                    ->where('cuttings.id_label', $idl)
                    //->whereIn('cuttings.status',[/* 1, */3])
                    ->whereIn('cuttings.status', [4, 3])
                    ->whereNot('cuttings.status', 99)
                    ->whereNot('cuttings.berat_bruto_cutting', 0)
                    ->whereNot('cuttings.berat_keranjang_cutting', 0)
                    ->whereNot('cuttings.berat_netto_cutting', 0)
                    // ->whereNot('cuttings.susut_cutting', null)
                    ->pluck('cuttings.berat_netto_cutting')
                    ->sum();
                $calcFinish = $dataFinishSorting + $dataFinishCutting;
                if ($calcFinish) {
                    return json_encode(['code' => 1, 'count' => number_format($calcFinish, 2)]);
                } else {
                    return json_encode(['code' => 0, 'count' => '0']);
                }
            } else {
                return redirect()
                    ->back()
                    ->with('danger', 'Akses tidak diijinkan!');
            }
        } elseif ($this->role() == 'redirect') {
            return redirect()
                ->route('dashboard')
                ->with('warning', 'Anda tidak diperbolehkan masuk ke Produksi Harian!');
        } else {
            Auth::Logout();

            return redirect()
                ->route('auth-login')
                ->with('info', 'Akun Anda tidak diperbolehkan masuk kedalam sistem.');
        }
    }

    public function get_finish_ultraviolet(Request $request, $id, $idp, $idl)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $subTotalProductNetto = DB::table('ultraviolets')
                    ->where('ultraviolets.id_share_line', $id)
                    ->where('ultraviolets.id_production', $idp)
                    ->where('ultraviolets.id_label', $idl)
                    ->whereIn('ultraviolets.status_sorting', [1, 0])
                    ->whereNot('ultraviolets.produk_bahan_baku', 'LIKE', '%Jamur UV%')
                    ->whereNot('ultraviolets.produk_bahan_baku', 'LIKE', '%Jamur UV Jamur%')
                    //->whereNotIn('ultraviolets.status',[92, 93, 94, 95, 96, 97, 98, 99])
                    ->whereNotIn('ultraviolets.status_ultraviolet', [92, 93, 94, 95, 96, 97, 98, 99])
                    ->pluck('ultraviolets.berat_netto_ultraviolet')
                    ->sum();
                if ($subTotalProductNetto) {
                    return json_encode(['code' => 1, 'count' => number_format($subTotalProductNetto, 2)]);
                } else {
                    return json_encode(['code' => 0, 'count' => '0']);
                }
            } else {
                return redirect()
                    ->back()
                    ->with('danger', 'Akses tidak diijinkan!');
            }
        } elseif ($this->role() == 'redirect') {
            return redirect()
                ->route('dashboard')
                ->with('warning', 'Anda tidak diperbolehkan masuk ke Produksi Harian!');
        } else {
            Auth::Logout();

            return redirect()
                ->route('auth-login')
                ->with('info', 'Akun Anda tidak diperbolehkan masuk kedalam sistem.');
        }
    }

    public function get_reject_ultraviolet(Request $request, $id, $idp, $idl)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $subTotalByProductNetto = DB::table('ultraviolets')
                    ->where('ultraviolets.id_share_line', $id)
                    ->where('ultraviolets.id_production', $idp)
                    ->where('ultraviolets.id_label', $idl)
                    ->whereIn('ultraviolets.status_sorting', [0])
                    ->where('ultraviolets.produk_bahan_baku', 'LIKE', '%Jamur UV%')
                    //->whereNotIn('ultraviolets.status',[92, 93, 94, 95, 96, 97, 98, 99])
                    ->whereNotIn('ultraviolets.status_ultraviolet', [92, 93, 94, 95, 96, 97, 98, 99])
                    ->pluck('ultraviolets.berat_netto_ultraviolet')
                    ->sum();
                if ($subTotalByProductNetto) {
                    return json_encode(['code' => 1, 'count' => number_format($subTotalByProductNetto, 2)]);
                } else {
                    return json_encode(['code' => 0, 'count' => '0']);
                }
            } else {
                return redirect()
                    ->back()
                    ->with('danger', 'Akses tidak diijinkan!');
            }
        } elseif ($this->role() == 'redirect') {
            return redirect()
                ->route('dashboard')
                ->with('warning', 'Anda tidak diperbolehkan masuk ke Produksi Harian!');
        } else {
            Auth::Logout();

            return redirect()
                ->route('auth-login')
                ->with('info', 'Akun Anda tidak diperbolehkan masuk kedalam sistem.');
        }
    }

    public function get_complete_finish_ultraviolet(Request $request, $id, $idp, $idl)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $dataFinishUltraviolet = DB::table('ultraviolets')
                    ->join('users as users1', 'users1.id', 'ultraviolets.created_by')
                    ->join('productions', 'productions.id', 'ultraviolets.id_production')
                    ->join('share_lines', 'share_lines.id', 'ultraviolets.id_share_line')
                    ->select('ultraviolets.*')
                    ->where('ultraviolets.status_sorting', 1)
                    ->where('ultraviolets.status_final', 1)
                    ->where('ultraviolets.id_share_line', $id)
                    ->where('ultraviolets.id_production', $idp)
                    ->where('ultraviolets.id_label', $idl)
                    //->whereNotIn('ultraviolets.status',[92, 93, 94, 95, 96, 97, 98, 99])
                    ->whereNotIn('ultraviolets.status_ultraviolet', [92, 93, 94, 95, 96, 97, 98, 99])
                    ->get();
                if (! $dataFinishUltraviolet) {
                    $dataUV[] = [
                        'check' => '',
                        'number' => '',
                        'product' => '',
                        'total_weights' => '',
                        'status_final' => '',
                        'berat_bruto_ultraviolet' => '',
                        'berat_keranjang_ultraviolet' => '',
                        'berat_netto_ultraviolet' => '',
                        'percent' => '',
                        'susut_ultraviolet' => '',
                        'status' => '',
                        'code' => 1,
                    ];

                    return json_encode($dataUV);
                } else {
                    $dataUV = [];
                    foreach ($dataFinishUltraviolet as $key => $dataFinishUltraviolet) {
                        $newKey = $key + 1;
                        $checkPrint =
                            '
                        <div class="custom-control custom-control-sm custom-checkbox">
                            <input class="ultraviolet-finish-check-'.$dataFinishUltraviolet->id.' checker ultraviolet-finish-checker custom-control-input form-control" data-id="'.
                            $dataFinishUltraviolet->id.
                            '" data-idx="'.
                            $dataFinishUltraviolet->no_bagian.
                            '" id="ultraviolet-finish-check-'.
                            $dataFinishUltraviolet->id.
                            '" name="check[]" type="checkbox">
                            <label class="custom-control-label" for="ultraviolet-finish-check-'.
                            $dataFinishUltraviolet->id.
                            '"></label>
                        </div>
                    ';
                        $productLists =
                            '
                        <b class="product-name" id="product-name-'.
                            $dataFinishUltraviolet->id.
                            '">'.
                            $dataFinishUltraviolet->produk_bahan_baku.
                            '</b>
                    ';
                        $totalWeights =
                            '
                        <b class="d-none print-value" data-id="'.
                            $dataFinishUltraviolet->id.
                            '" data-idx="'.
                            $dataFinishUltraviolet->no_bagian.
                            '" data-status-sorting="'.
                            $dataFinishUltraviolet->status_sorting.
                            '" id="print-value">
                        <b class="total-weight" id="total-weight-'.
                            $dataFinishUltraviolet->id.
                            '">'.
                            $dataFinishUltraviolet->total_berat.
                            '</b> Kg
                    ';
                        if ($dataFinishUltraviolet->status_final == '1') {
                            $statusFinal =
                                '
                            <select class="select-status select-status-'.$dataFinishUltraviolet->id.' form-control form-control-lg" disabled id="select-status-'.
                                $dataFinishUltraviolet->id.
                                '" name="status_final">
                                <option disabled selected value="'.
                                $dataFinishUltraviolet->status_final.
                                '">Lolos</option>
                            </select>
                        ';
                        } else {
                            $statusFinal =
                                '
                            <select class="select-status select-status-'.$dataFinishUltraviolet->id.' form-control form-control-lg" disabled id="select-status-'.
                                $dataFinishUltraviolet->id.
                                '" name="status_final">
                                <option disabled selected value="'.
                                $dataFinishUltraviolet->status_final.
                                '">Tidak Lolos</option>
                            </select>
                        ';
                        }
                        $brutoUV =
                            '
                        <div class="form-group">
                            <input class="berat-bruto-ultraviolet input-control input-finish form-control form-control-lg form-control-outlined" data-id="'.
                            $dataFinishUltraviolet->id.
                            '" data-idx="'.
                            $dataFinishUltraviolet->no_bagian.
                            '" disabled id="finish-berat-bruto-ultraviolet-'.
                            $dataFinishUltraviolet->id.
                            '" name="ultraviolet['.
                            $dataFinishUltraviolet->id.
                            '][berat_bruto_ultraviolet]" placeholder="0" type="number" value="'.
                            $dataFinishUltraviolet->berat_bruto_ultraviolet.
                            '">
                        </div>
                    ';
                        $cartUV =
                            '
                        <div class="form-group">
                            <input class="berat-keranjang-ultraviolet input-control input-finish form-control form-control-lg form-control-outlined" data-id="'.
                            $dataFinishUltraviolet->id.
                            '" data-idx="'.
                            $dataFinishUltraviolet->no_bagian.
                            '" disabled id="finish-berat-keranjang-ultraviolet-'.
                            $dataFinishUltraviolet->id.
                            '" name="ultraviolet['.
                            $dataFinishUltraviolet->id.
                            '][berat_keranjang_ultraviolet]" placeholder="0" type="number" value="'.
                            $dataFinishUltraviolet->berat_keranjang_ultraviolet.
                            '">
                        </div>
                    ';
                        $nettoUV =
                            '
                        <div class="form-group">
                            <input class="berat-netto-ultraviolet input-control input-finish form-control form-control-lg form-control-outlined" data-id="'.
                            $dataFinishUltraviolet->id.
                            '" data-idx="'.
                            $dataFinishUltraviolet->no_bagian.
                            '" disabled id="finish-berat-netto-ultraviolet-'.
                            $dataFinishUltraviolet->id.
                            '" name="ultraviolet['.
                            $dataFinishUltraviolet->id.
                            '][berat_netto_ultraviolet]" placeholder="0" type="number" value="'.
                            $dataFinishUltraviolet->berat_netto_ultraviolet.
                            '">
                        </div>
                    ';
                        $dataFinishSorting = DB::table('sortings')
                            //->where('sortings.status_sorting',1)
                            ->where('sortings.id_share_line', $dataFinishUltraviolet->id_share_line)
                            ->where('sortings.id_production', $dataFinishUltraviolet->id_production)
                            ->where('sortings.id_label', $dataFinishUltraviolet->id_label)
                            ->whereIn('sortings.status', [/* 0, */ 3])
                            ->whereNot('sortings.berat_bruto_sorting', 0)
                            ->whereNot('sortings.berat_keranjang_sorting', 0)
                            ->whereNot('sortings.berat_netto_sorting', 0)
                            // ->whereNot('sortings.susut_sorting', null)
                            ->pluck('sortings.berat_netto_sorting')
                            ->sum();
                        $dataFinishCutting = DB::table('cuttings')
                            //->where('cuttings.status_sorting',1)
                            ->where('cuttings.id_share_line', $dataFinishUltraviolet->id_share_line)
                            ->where('cuttings.id_production', $dataFinishUltraviolet->id_production)
                            ->where('cuttings.id_label', $dataFinishUltraviolet->id_label)
                            ->whereIn('cuttings.status', [/* 1, */ 3])
                            ->orWhereIn('cuttings.status', [4, 3])
                            ->whereNot('cuttings.status', 99)
                            /* ->whereNot('cuttings.berat_bruto_cutting',0)
                            ->whereNot('cuttings.berat_keranjang_cutting',0)
                            ->whereNot('cuttings.berat_netto_cutting',0) */
                            // ->whereNot('cuttings.susut_cutting', null)
                            ->whereNotIn('cuttings.status', [92, 93, 94, 95, 96, 97, 98, 99])
                            ->pluck('cuttings.berat_netto_cutting')
                            ->sum();
                        $calcFinish = $dataFinishSorting + $dataFinishCutting;
                        $calcPercents = number_format(($dataFinishUltraviolet->berat_netto_ultraviolet / $calcFinish) * 100, 2).'%';
                        if ($calcPercents) {
                            $percentUV = $calcPercents;
                        } else {
                            $percentUV = '0%';
                        }
                        $shrinkUV =
                            '
                        <div class="form-group">
                            <input class="susut-ultraviolet input-control input-finish form-control form-control-lg form-control-outlined" data-id="'.
                            $dataFinishUltraviolet->id.
                            '" data-idx="'.
                            $dataFinishUltraviolet->no_bagian.
                            '" disabled id="finish-susut-ultraviolet-'.
                            $dataFinishUltraviolet->id.
                            '" name="ultraviolet['.
                            $dataFinishUltraviolet->id.
                            '][susut_ultraviolet]" placeholder="0" type="number" value="'.
                            $dataFinishUltraviolet->susut_ultraviolet.
                            '">
                        </div>
                    ';
                        $statusUV = '
                        <span class="badge badge-circle badge-success text-dark">
                            UV
                        </span>
                    ';
                        $dataUV[] = [
                            'check' => $checkPrint,
                            'number' => $newKey,
                            'product' => $productLists,
                            'total_weights' => $totalWeights,
                            'status_final' => $statusFinal,
                            'berat_bruto_ultraviolet' => $brutoUV,
                            'berat_keranjang_ultraviolet' => $cartUV,
                            'berat_netto_ultraviolet' => $nettoUV,
                            'percent' => $percentUV,
                            'susut_ultraviolet' => $shrinkUV,
                            'status' => $statusUV,
                            'code' => 1,
                        ];
                    }

                    return json_encode($dataUV);
                }
            } else {
                return redirect()
                    ->back()
                    ->with('danger', 'Akses tidak diijinkan!');
            }
        } elseif ($this->role() == 'redirect') {
            return redirect()
                ->route('dashboard')
                ->with('warning', 'Anda tidak diperbolehkan masuk ke Produksi Harian!');
        } else {
            Auth::Logout();

            return redirect()
                ->route('auth-login')
                ->with('info', 'Akun Anda tidak diperbolehkan masuk kedalam sistem.');
        }
    }

    public function get_complete_not_ultraviolet(Request $request, $id, $idp, $idl)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $dataNotUltraviolet = DB::table('ultraviolets')
                    ->join('users as users1', 'users1.id', 'ultraviolets.created_by')
                    ->join('productions', 'productions.id', 'ultraviolets.id_production')
                    ->join('share_lines', 'share_lines.id', 'ultraviolets.id_share_line')
                    ->select('ultraviolets.id', 'ultraviolets.id_share_line', 'ultraviolets.id_production', 'ultraviolets.id_label', 'ultraviolets.no_bagian', 'ultraviolets.produk_bahan_baku', 'ultraviolets.total_berat', 'ultraviolets.status', 'ultraviolets.status_sample', 'ultraviolets.created_at')
                    ->where('ultraviolets.status_sorting', 1)
                    ->where('ultraviolets.id_share_line', $id)
                    ->where('ultraviolets.id_production', $idp)
                    ->where('ultraviolets.id_label', $idl)
                    ->whereIn('ultraviolets.status_ultraviolet', [95])
                    //->whereIn('ultraviolets.status', [95])
                    ->whereNotIn('ultraviolets.status_ultraviolet', [0, 1, 96, 97, 98])
                    ->whereNot('ultraviolets.label_ultraviolet', null)
                    ->whereNot('ultraviolets.label_ultraviolet_barcode', null);

                return Datatables::of($dataNotUltraviolet)
                    ->addIndexColumn()
                    ->addColumn('check', function ($row) {
                        return '
                        <div class="custom-control custom-control-sm custom-checkbox">
                            <input class="not-ultraviolet-complete-check-'.$row->id.' checker not-ultraviolet-complete-checker custom-control-input form-control" data-id="'.
                            $row->id.
                            '" data-idx="'.
                            $row->no_bagian.
                            '" id="not-ultraviolet-complete-check-'.
                            $row->id.
                            '" name="check[]" type="checkbox">
                            <label class="custom-control-label" for="not-ultraviolet-complete-check-'.
                            $row->id.
                            '"></label>
                        </div>
                    ';
                    })
                    ->addColumn('number', function ($row) {
                        return $row->id;
                    })
                    ->addColumn('product', function ($row) {
                        return $row->produk_bahan_baku;
                    })
                    ->addColumn('total_berat', function ($row) {
                        return $row->total_berat.' Kg';
                    })
                    ->addColumn('status', function ($row) {
                        if ($row->status_sample == '0') {
                            return '
                            <span class="badge badge-circle badge-danger text-light">
                                UV
                            </span>
                        ';
                        } else {
                            return '
                            <span class="badge badge-circle badge-success text-dark">
                                Sample
                            </span>
                        ';
                        }
                    })
                    ->rawColumns(['check', 'number', 'product', 'total_berat', 'status'])
                    ->escapeColumns([])
                    ->make();
            } else {
                return redirect()
                    ->back()
                    ->with('danger', 'Akses tidak diijinkan!');
            }
        } elseif ($this->role() == 'redirect') {
            return redirect()
                ->route('dashboard')
                ->with('warning', 'Anda tidak diperbolehkan masuk ke Produksi Harian!');
        } else {
            Auth::Logout();

            return redirect()
                ->route('auth-login')
                ->with('info', 'Akun Anda tidak diperbolehkan masuk kedalam sistem.');
        }
    }

    public function get_all_finish_ultraviolet(Request $request, $id, $idp, $idl)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $dataFinishUltraviolet = DB::table('ultraviolets')
                    ->join('productions', 'productions.id', 'ultraviolets.id_production')
                    ->join('share_lines', 'share_lines.id', 'ultraviolets.id_share_line')
                    ->select('ultraviolets.*')
                    ->where('ultraviolets.status_sorting', 1)
                    ->where('ultraviolets.status_final', 1)
                    ->where('ultraviolets.id_share_line', $id)
                    ->where('ultraviolets.id_production', $idp)
                    ->where('ultraviolets.id_label', $idl)
                    ->whereNotIn('ultraviolets.status_ultraviolet', [95, 97, 98, 99])
                    ->get();
                $dataFinishSorting = DB::table('share_lines')
                    ->join('productions', 'productions.id', 'share_lines.id_production')
                    ->join('sortings', 'sortings.id_share_line', 'share_lines.id')
                    ->select('sortings.*')
                    ->where('sortings.status_sorting', 1)
                    ->where('sortings.id_share_line', $id)
                    ->where('sortings.id_production', $idp)
                    ->where('sortings.id_label', $idl)
                    ->whereIn('sortings.status', [0])
                    ->whereNot('sortings.berat_bruto_sorting', 0)
                    ->whereNot('sortings.berat_keranjang_sorting', 0)
                    ->whereNot('sortings.berat_netto_sorting', 0)
                    // ->whereNot('sortings.susut_sorting', null)
                    ->groupBy('sortings.produk_bahan_baku')
                    ->get();
                $dataFinishCutting = DB::table('share_lines')
                    ->join('productions', 'productions.id', 'share_lines.id_production')
                    ->join('cuttings', 'cuttings.id_share_line', 'share_lines.id')
                    ->select('cuttings.*')
                    ->where('cuttings.status_sorting', 1)
                    ->where('cuttings.id_share_line', $id)
                    ->where('cuttings.id_production', $idp)
                    ->where('cuttings.id_label', $idl)
                    ->whereIn('cuttings.status', [1, 4])
                    ->whereNot('cuttings.status', 99)
                    ->whereNot('cuttings.berat_bruto_cutting', 0)
                    ->whereNot('cuttings.berat_keranjang_cutting', 0)
                    ->whereNot('cuttings.berat_netto_cutting', 0)
                    // ->whereNot('cuttings.susut_cutting', null)
                    ->groupBy('cuttings.produk_bahan_baku')
                    ->get();
                $dataFinishArray = [];
                $dataFinishArray = array_fill_keys(array_keys($dataFinishArray), 0);
                $arrayDataFinish = [];
                $arrayDataFinish = array_fill_keys(array_keys($arrayDataFinish), 0);
                foreach ($dataFinishCutting as $key => $dataFinishCutting) {
                    array_push($dataFinishArray, [
                        'produk_bahan_baku' => $dataFinishCutting->produk_bahan_baku,
                        'status_sorting' => $dataFinishCutting->status_sorting,
                    ]);
                }
                foreach ($dataFinishSorting as $key => $dataFinishSorting) {
                    array_push($dataFinishArray, [
                        'produk_bahan_baku' => $dataFinishSorting->produk_bahan_baku,
                        'status_sorting' => $dataFinishSorting->status_sorting,
                    ]);
                }
                $lastKeyFinish = 0;
                $lastKeyUVFinish = 0;
                if ($dataFinishUltraviolet) {
                    foreach ($dataFinishUltraviolet as $key => $dataFinishUltraviolet) {
                        if ($dataFinishUltraviolet->status_ultraviolet == 96) {
                            $newKeyUVFinish = $key + 1;
                            $productLists =
                                '
                            <input class="loop-delete" data-id="'.
                                $newKeyUVFinish.
                                '" data-idx="'.
                                $newKeyUVFinish.
                                '" data-product="'.
                                $dataFinishUltraviolet->produk_bahan_baku.
                                '" hidden id="loop-delete" type="hidden">
                            <b class="product-name" id="product-name-'.
                                $newKeyUVFinish.
                                '">'.
                                $dataFinishUltraviolet->produk_bahan_baku.
                                '</b>
                        ';
                            $totalWeights =
                                '
                            <input class="print-value" data-id="'.
                                $newKeyUVFinish.
                                '" data-idx="'.
                                $newKeyUVFinish.
                                '" data-status-sorting="'.
                                $dataFinishUltraviolet->status_sorting.
                                '" hidden id="print-value" type="hidden">
                            <b class="total-weight" id="total-weight-'.
                                $newKeyUVFinish.
                                '">'.
                                $dataFinishUltraviolet->total_berat.
                                '</b> Kg
                        ';
                            $statusFinal =
                                '
                            <select class="select-status select-status-'.$newKeyUVFinish.' form-control form-control-lg" id="select-status-'.
                                $newKeyUVFinish.
                                '" name="status_final">
                                <option disabled>- Pilih Status -</option>
                                <option selected value="1">Lolos</option>
                                <option value="0">Tidak Lolos</option>
                            </select>
                        ';
                            $brutoUV =
                                '
                            <div class="form-group">
                                <input class="berat-bruto-ultraviolet input-control input-finish form-control form-control-lg form-control-outlined w-100px" data-id="'.
                                $newKeyUVFinish.
                                '" data-idx="'.
                                $newKeyUVFinish.
                                '" id="finish-berat-bruto-ultraviolet-'.
                                $newKeyUVFinish.
                                '" name="ultraviolet['.
                                $newKeyUVFinish.
                                '][berat_bruto_ultraviolet]" placeholder="0" type="number">
                            </div>
                        ';
                            $cartUV =
                                '
                            <div class="form-group">
                                <input class="berat-keranjang-ultraviolet input-control input-finish form-control form-control-lg form-control-outlined w-100px" data-id="'.
                                $newKeyUVFinish.
                                '" data-idx="'.
                                $newKeyUVFinish.
                                '" id="finish-berat-keranjang-ultraviolet-'.
                                $newKeyUVFinish.
                                '" name="ultraviolet['.
                                $newKeyUVFinish.
                                '][berat_keranjang_ultraviolet]" placeholder="0" type="number">
                            </div>
                        ';
                            $nettoUV =
                                '
                            <div class="form-group">
                                <input class="berat-netto-ultraviolet input-control input-finish form-control form-control-lg form-control-outlined w-100px" data-id="'.
                                $newKeyUVFinish.
                                '" data-idx="'.
                                $newKeyUVFinish.
                                '" id="finish-berat-netto-ultraviolet-'.
                                $newKeyUVFinish.
                                '" name="ultraviolet['.
                                $newKeyUVFinish.
                                '][berat_netto_ultraviolet]" placeholder="0" readonly type="number" value="0">
                            </div>
                        ';
                            $percentUV = '0%';
                            $shrinkUV =
                                '
                            <div class="form-group">
                                <input class="susut-ultraviolet input-control input-finish form-control form-control-lg form-control-outlined w-100px" data-id="'.
                                $newKeyUVFinish.
                                '" data-idx="'.
                                $newKeyUVFinish.
                                '" id="finish-susut-ultraviolet-'.
                                $newKeyUVFinish.
                                '" name="ultraviolet['.
                                $newKeyUVFinish.
                                '][susut_ultraviolet]" placeholder="0" readonly type="number" value="0">
                            </div>
                        ';
                            $statusUV = '
                            <span class="badge badge-circle badge-danger text-light">
                                UV
                            </span>
                        ';
                            $save =
                                '
                            <button class="text-light printed btn btn-md btn-primary btn-block mb-3 text-right" data-id="'.
                                $newKeyUVFinish.
                                '" data-idx="'.
                                $newKeyUVFinish.
                                '" id="finish-print-button-'.
                                $newKeyUVFinish.
                                '">
                                <em class="icon ni ni-check"></em>
                            </button>
                        ';
                            $reset =
                                '
                            <button class="text-light reset-selected-row btn btn-md btn-danger btn-block disabled mb-3 text-right" data-id="'.
                                $newKeyUVFinish.
                                '" data-idx="'.
                                $newKeyUVFinish.
                                '" disabled id="reset-row-'.
                                $newKeyUVFinish.
                                '">
                                <em class="icon ni ni-undo"></em>
                            </button>
                        ';
                        } else {
                            $newKeyUVFinish = $key + 1;
                            $productLists =
                                '
                            <input class="loop-delete" data-id="'.
                                $dataFinishUltraviolet->id.
                                '" data-idx="'.
                                $dataFinishUltraviolet->no_bagian.
                                '" data-product="'.
                                $dataFinishUltraviolet->produk_bahan_baku.
                                '" hidden id="loop-delete" type="hidden">
                            <b class="product-name" id="product-name-'.
                                $dataFinishUltraviolet->id.
                                '">'.
                                $dataFinishUltraviolet->produk_bahan_baku.
                                '</b>
                        ';
                            $totalWeights =
                                '
                            <input class="print-value" data-id="'.
                                $dataFinishUltraviolet->id.
                                '" data-idx="'.
                                $dataFinishUltraviolet->no_bagian.
                                '" data-status-sorting="'.
                                $dataFinishUltraviolet->status_sorting.
                                '" hidden id="print-value" type="hidden">
                            <b class="total-weight" id="total-weight-'.
                                $dataFinishUltraviolet->id.
                                '">'.
                                $dataFinishUltraviolet->total_berat.
                                '</b> Kg
                        ';
                            if ($dataFinishUltraviolet->status_final == '1') {
                                $statusFinal =
                                    '
                                <select class="select-status select-status-'.$dataFinishUltraviolet->id.' form-control form-control-lg" disabled id="select-status-'.
                                    $dataFinishUltraviolet->id.
                                    '" name="status_final">
                                    <option disabled selected value="'.
                                    $dataFinishUltraviolet->status_final.
                                    '">Lolos</option>
                                </select>
                            ';
                            } else {
                                $statusFinal =
                                    '
                                <select class="select-status select-status-'.$dataFinishUltraviolet->id.' form-control form-control-lg" disabled id="select-status-'.
                                    $dataFinishUltraviolet->id.
                                    '" name="status_final">
                                    <option disabled selected value="'.
                                    $dataFinishUltraviolet->status_final.
                                    '">Tidak Lolos</option>
                                </select>
                            ';
                            }
                            $brutoUV =
                                '
                            <div class="form-group">
                                <input class="berat-bruto-ultraviolet input-control input-finish form-control form-control-lg form-control-outlined" data-id="'.
                                $dataFinishUltraviolet->id.
                                '" data-idx="'.
                                $dataFinishUltraviolet->no_bagian.
                                '" disabled id="finish-berat-bruto-ultraviolet-'.
                                $dataFinishUltraviolet->id.
                                '" name="ultraviolet['.
                                $dataFinishUltraviolet->id.
                                '][berat_bruto_ultraviolet]" placeholder="0" type="number" value="'.
                                $dataFinishUltraviolet->berat_bruto_ultraviolet.
                                '">
                            </div>
                        ';
                            $cartUV =
                                '
                            <div class="form-group">
                                <input class="berat-keranjang-ultraviolet input-control input-finish form-control form-control-lg form-control-outlined" data-id="'.
                                $dataFinishUltraviolet->id.
                                '" data-idx="'.
                                $dataFinishUltraviolet->no_bagian.
                                '" disabled id="finish-berat-keranjang-ultraviolet-'.
                                $dataFinishUltraviolet->id.
                                '" name="ultraviolet['.
                                $dataFinishUltraviolet->id.
                                '][berat_keranjang_ultraviolet]" placeholder="0" type="number" value="'.
                                $dataFinishUltraviolet->berat_keranjang_ultraviolet.
                                '">
                            </div>
                        ';
                            $nettoUV =
                                '
                            <div class="form-group">
                                <input class="berat-netto-ultraviolet input-control input-finish form-control form-control-lg form-control-outlined" data-id="'.
                                $dataFinishUltraviolet->id.
                                '" data-idx="'.
                                $dataFinishUltraviolet->no_bagian.
                                '" disabled id="finish-berat-netto-ultraviolet-'.
                                $dataFinishUltraviolet->id.
                                '" name="ultraviolet['.
                                $dataFinishUltraviolet->id.
                                '][berat_netto_ultraviolet]" placeholder="0" type="number" value="'.
                                $dataFinishUltraviolet->berat_netto_ultraviolet.
                                '">
                            </div>
                        ';
                            $dataFinishSorting = DB::table('ultraviolets')
                                //->where('ultraviolets.status_ultraviolet',1)
                                ->where('ultraviolets.id_share_line', $dataFinishUltraviolet->id_share_line)
                                ->where('ultraviolets.id_production', $dataFinishUltraviolet->id_production)
                                ->where('ultraviolets.id_label', $dataFinishUltraviolet->id_label)
                                /* ->whereNot('ultraviolets.berat_bruto_ultraviolet',0)
                                ->whereNot('ultraviolets.berat_keranjang_ultraviolet',0)
                                ->whereNot('ultraviolets.berat_netto_ultraviolet',0) */
                                //->whereNot('ultraviolets.susut_ultraviolet',null)
                                //->whereNotIn('ultraviolets.status',[92, 93, 94, 95, 96, 97, 98, 99])
                                ->whereNotIn('ultraviolets.status_ultraviolet', [92, 93, 94, 95, 96, 97, 98, 99])
                                ->pluck('ultraviolets.berat_netto_ultraviolet')
                                ->sum();
                            $calcPercents = number_format(($dataFinishUltraviolet->berat_netto_ultraviolet / $dataFinishSorting) * 100, 2).'%';
                            $percentUV = $calcPercents;
                            $shrinkUV =
                                '
                            <div class="form-group">
                                <input class="susut-ultraviolet input-control input-finish form-control form-control-lg form-control-outlined" data-id="'.
                                $dataFinishUltraviolet->id.
                                '" data-idx="'.
                                $dataFinishUltraviolet->no_bagian.
                                '" disabled id="finish-susut-ultraviolet-'.
                                $dataFinishUltraviolet->id.
                                '" name="ultraviolet['.
                                $dataFinishUltraviolet->id.
                                '][susut_ultraviolet]" placeholder="0" type="number" value="'.
                                $dataFinishUltraviolet->susut_ultraviolet.
                                '">
                            </div>
                        ';
                            if ($dataFinishUltraviolet->status_sample == '0') {
                                $statusUV = '
                                <span class="badge badge-circle badge-danger text-light">
                                    UV
                                </span>
                            ';
                            } else {
                                $statusUV = '
                                <span class="badge badge-circle badge-success text-dark">
                                    Sample
                                </span>
                            ';
                            }
                            if ($dataFinishUltraviolet->ketentuan_karung != null || $dataFinishUltraviolet->hasil_bagi_karung != null || $dataFinishUltraviolet->sisa_hasil_berat != null || $dataFinishUltraviolet->label_ultraviolet != null || $dataFinishUltraviolet->label_ultraviolet_barcode != null) {
                                $save =
                                    '
                                <button class="text-light finish-printed btn btn-md btn-primary btn-block mb-3 text-right" data-id="'.
                                    $dataFinishUltraviolet->id.
                                    '" data-idx="'.
                                    $dataFinishUltraviolet->no_bagian.
                                    '" id="finish-printed-button-'.
                                    $dataFinishUltraviolet->id.
                                    '">
                                    <em class="icon ni ni-printer"></em>
                                </button>
                            ';
                            } else {
                                $save =
                                    '
                                <button class="text-light printed btn btn-md btn-primary btn-block btn-disabled mb-3 text-right" data-id="'.
                                    $dataFinishUltraviolet->id.
                                    '" data-idx="'.
                                    $dataFinishUltraviolet->no_bagian.
                                    '" disabled id="finish-print-button-'.
                                    $dataFinishUltraviolet->id.
                                    '">
                                    <em class="icon ni ni-check"></em>
                                </button>
                            ';
                            }
                            if ($dataFinishUltraviolet->status_sample == '0') {
                                $reset =
                                    '
                                <button class="text-light reset-selected-row btn btn-md btn-danger btn-block mb-3 text-right" data-id="'.
                                    $dataFinishUltraviolet->id.
                                    '" data-idx="'.
                                    $dataFinishUltraviolet->no_bagian.
                                    '" id="reset-row-'.
                                    $dataFinishUltraviolet->id.
                                    '">
                                    <em class="icon ni ni-undo"></em>
                                </button>
                            ';
                            } else {
                                $reset =
                                    '
                                <button class="text-light btn btn-md btn-danger btn-block btn-disabled disabled mb-3 text-right" data-id="'.
                                    $dataFinishUltraviolet->id.
                                    '" data-idx="'.
                                    $dataFinishUltraviolet->no_bagian.
                                    '" disabled id="reset-row-'.
                                    $dataFinishUltraviolet->id.
                                    '">
                                    <em class="icon ni ni-undo"></em>
                                </button>
                            ';
                            }
                        }
                        $arrayDataFinish[$key] = [
                            'number' => $newKeyUVFinish,
                            'product' => $productLists,
                            'total_weights' => $totalWeights,
                            'status_final' => $statusFinal,
                            'berat_bruto_ultraviolet' => $brutoUV,
                            'berat_keranjang_ultraviolet' => $cartUV,
                            'berat_netto_ultraviolet' => $nettoUV,
                            'percent' => $percentUV,
                            'susut_ultraviolet' => $shrinkUV,
                            'status' => $statusUV,
                            'save' => $save,
                            'reset' => $reset,
                            'code' => 1,
                        ];
                        $lastKeyUVFinish = $newKeyUVFinish + 1;
                    }
                }
                foreach ($dataFinishArray as $key => $dataFinishArray) {
                    $lastKeyUVFinish = $lastKeyUVFinish;
                    if ($lastKeyUVFinish == 0) {
                        $newKey = $key + $lastKeyUVFinish + 1;
                    } else {
                        $newKey = $key + $lastKeyUVFinish;
                    }
                    $dataFinishSorting = DB::table('sortings')
                        ->where('sortings.status_sorting', 1)
                        ->where('sortings.id_share_line', $id)
                        ->where('sortings.id_production', $idp)
                        ->where('sortings.id_label', $idl)
                        ->where('sortings.produk_bahan_baku', $dataFinishArray['produk_bahan_baku'])
                        ->whereIn('sortings.status', [0])
                        ->whereNot('sortings.berat_bruto_sorting', 0)
                        ->whereNot('sortings.berat_keranjang_sorting', 0)
                        ->whereNot('sortings.berat_netto_sorting', 0)
                        // ->whereNot('sortings.susut_sorting', null)
                        ->pluck('sortings.berat_netto_sorting')
                        ->sum();
                    $dataFinishCutting = DB::table('cuttings')
                        ->where('cuttings.status_sorting', 1)
                        ->where('cuttings.id_share_line', $id)
                        ->where('cuttings.id_production', $idp)
                        ->where('cuttings.id_label', $idl)
                        ->where('cuttings.produk_bahan_baku', $dataFinishArray['produk_bahan_baku'])
                        ->whereIn('cuttings.status', [1, 4])
                        ->whereNot('cuttings.status', 99)
                        ->whereNot('cuttings.berat_bruto_cutting', 0)
                        ->whereNot('cuttings.berat_keranjang_cutting', 0)
                        ->whereNot('cuttings.berat_netto_cutting', 0)
                        // ->whereNot('cuttings.susut_cutting', null)
                        ->pluck('cuttings.berat_netto_cutting')
                        ->sum();
                    if ($dataFinishSorting && ! $dataFinishCutting) {
                        $calcFinish = $dataFinishSorting;
                    } elseif ($dataFinishSorting && $dataFinishCutting) {
                        $calcFinish = $dataFinishSorting + $dataFinishCutting;
                    } elseif (! $dataFinishSorting && $dataFinishCutting) {
                        $calcFinish = $dataFinishCutting;
                    } else {
                        $calcFinish = 0;
                    }
                    $productLists =
                        '
                    <b class="product-name" id="product-name-'.
                        $newKey.
                        '">'.
                        $dataFinishArray['produk_bahan_baku'].
                        '</b>
                ';
                    $totalWeights =
                        '
                    <input class="print-value" data-id="'.
                        $newKey.
                        '" data-idx="'.
                        $newKey.
                        '" data-status-sorting="'.
                        $dataFinishArray['status_sorting'].
                        '" hidden id="print-value" type="hidden">
                    <b class="total-weight" id="total-weight-'.
                        $newKey.
                        '">'.
                        $calcFinish.
                        '</b> Kg
                ';
                    $statusFinal =
                        '
                    <select class="select-status select-status-'.$newKey.' form-control form-control-lg" id="select-status-'.
                        $newKey.
                        '" name="status_final">
                        <option disabled>- Pilih Status -</option>
                        <option selected value="1">Lolos</option>
                        <option value="0">Tidak Lolos</option>
                    </select>
                ';
                    $brutoUV =
                        '
                    <div class="form-group">
                        <input class="berat-bruto-ultraviolet input-control input-finish form-control form-control-lg form-control-outlined" data-id="'.
                        $newKey.
                        '" data-idx="'.
                        $newKey.
                        '" id="finish-berat-bruto-ultraviolet-'.
                        $newKey.
                        '" name="ultraviolet['.
                        $newKey.
                        '][berat_bruto_ultraviolet]" placeholder="0" type="number">
                    </div>
                ';
                    $cartUV =
                        '
                    <div class="form-group">
                        <input class="berat-keranjang-ultraviolet input-control input-finish form-control form-control-lg form-control-outlined" data-id="'.
                        $newKey.
                        '" data-idx="'.
                        $newKey.
                        '" id="finish-berat-keranjang-ultraviolet-'.
                        $newKey.
                        '" name="ultraviolet['.
                        $newKey.
                        '][berat_keranjang_ultraviolet]" placeholder="0" type="number">
                    </div>
                ';
                    $nettoUV =
                        '
                    <div class="form-group">
                        <input class="berat-netto-ultraviolet input-control input-finish form-control form-control-lg form-control-outlined" data-id="'.
                        $newKey.
                        '" data-idx="'.
                        $newKey.
                        '" id="finish-berat-netto-ultraviolet-'.
                        $newKey.
                        '" name="ultraviolet['.
                        $newKey.
                        '][berat_netto_ultraviolet]" placeholder="0" readonly type="number" value="0">
                    </div>
                ';
                    $percentUV = '0%';
                    $shrinkUV =
                        '
                    <div class="form-group">
                        <input class="susut-ultraviolet input-control input-finish form-control form-control-lg form-control-outlined" data-id="'.
                        $newKey.
                        '" data-idx="'.
                        $newKey.
                        '" id="finish-susut-ultraviolet-'.
                        $newKey.
                        '" name="ultraviolet['.
                        $newKey.
                        '][susut_ultraviolet]" placeholder="0" readonly type="number" value="0">
                    </div>
                ';
                    $statusUV = '
                    <span class="badge badge-circle badge-danger text-light">
                        UV
                    </span>
                ';
                    $save =
                        '
                    <button class="text-light printed btn btn-md btn-primary btn-block mb-3 text-right" data-id="'.
                        $newKey.
                        '" data-idx="'.
                        $newKey.
                        '" id="finish-print-button-'.
                        $newKey.
                        '">
                        <em class="icon ni ni-check"></em>
                    </button>
                ';
                    $reset =
                        '
                    <button class="text-light reset-selected-row btn btn-md btn-danger btn-block btn-disabled disabled mb-3 text-right" data-id="'.
                        $newKey.
                        '" data-idx="'.
                        $newKey.
                        '" disabled id="reset-row-'.
                        $newKey.
                        '">
                        <em class="icon ni ni-undo"></em>
                    </button>
                ';
                    $arrayDataFinish[] = [
                        'number' => $newKey,
                        'product' => $productLists,
                        'total_weights' => $totalWeights,
                        'status_final' => $statusFinal,
                        'berat_bruto_ultraviolet' => $brutoUV,
                        'berat_keranjang_ultraviolet' => $cartUV,
                        'berat_netto_ultraviolet' => $nettoUV,
                        'percent' => $percentUV,
                        'susut_ultraviolet' => $shrinkUV,
                        'status' => $statusUV,
                        'save' => $save,
                        'reset' => $reset,
                        'code' => 1,
                    ];
                    $lastKeyFinish = $newKey;
                }

                return json_encode($arrayDataFinish);
            } else {
                return redirect()
                    ->back()
                    ->with('danger', 'Akses tidak diijinkan!');
            }
        } elseif ($this->role() == 'redirect') {
            return redirect()
                ->route('dashboard')
                ->with('warning', 'Anda tidak diperbolehkan masuk ke Produksi Harian!');
        } else {
            Auth::Logout();

            return redirect()
                ->route('auth-login')
                ->with('info', 'Akun Anda tidak diperbolehkan masuk kedalam sistem.');
        }
    }

    public function get_all_reject_product_ultraviolet(Request $request, $id, $idp, $idl)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $dataRejectProductUltraviolet = DB::table('ultraviolets')
                    ->join('productions', 'productions.id', 'ultraviolets.id_production')
                    ->join('share_lines', 'share_lines.id', 'ultraviolets.id_share_line')
                    ->select('ultraviolets.*')
                    ->where('ultraviolets.status_sorting', 0)
                    ->where('ultraviolets.status_final', 1)
                    ->where('ultraviolets.id_share_line', $id)
                    ->where('ultraviolets.id_production', $idp)
                    ->where('ultraviolets.id_label', $idl)
                    //->whereNotIn('ultraviolets.status',[92, 93, 94, 95, 96, 97, 98, 99])
                    ->whereNotIn('ultraviolets.status_ultraviolet', [92, 93, 94, 95, 96, 97, 98, 99])
                    ->get();
                $dataRejectProductSorting = DB::table('share_lines')
                    ->join('productions', 'productions.id', 'share_lines.id_production')
                    ->join('sortings', 'sortings.id_share_line', 'share_lines.id')
                    ->select('sortings.*')
                    ->where('sortings.status_sorting', 0)
                    ->where('sortings.id_share_line', $id)
                    ->where('sortings.id_production', $idp)
                    ->where('sortings.id_label', $idl)
                    ->whereIn('sortings.status', [0])
                    /* ->whereNot('sortings.berat_bruto_sorting',0)
                    ->whereNot('sortings.berat_keranjang_sorting',0)
                    ->whereNot('sortings.berat_netto_sorting',0) */
                    // ->whereNot('sortings.susut_sorting', null)
                    ->groupBy('sortings.produk_bahan_baku')
                    ->get();
                $dataRejectProductCutting = DB::table('share_lines')
                    ->join('productions', 'productions.id', 'share_lines.id_production')
                    ->join('cuttings', 'cuttings.id_share_line', 'share_lines.id')
                    ->select('cuttings.*')
                    ->where('cuttings.status_sorting', 0)
                    ->where('cuttings.id_share_line', $id)
                    ->where('cuttings.id_production', $idp)
                    ->where('cuttings.id_label', $idl)
                    ->whereIn('cuttings.status', [1, 4, 6])
                    ->whereNotIn('cuttings.status', [9, 99])
                    /* ->whereNot('cuttings.berat_bruto_cutting',0)
                    ->whereNot('cuttings.berat_keranjang_cutting',0)
                    ->whereNot('cuttings.berat_netto_cutting',0) */
                    // ->whereNot('cuttings.susut_cutting', null)
                    ->groupBy('cuttings.produk_bahan_baku')
                    ->get();
                $dataRejectProductArray = [];
                $dataRejectProductArray = array_fill_keys(array_keys($dataRejectProductArray), 0);
                $arrayDataRejectProduct = [];
                $arrayDataRejectProduct = array_fill_keys(array_keys($arrayDataRejectProduct), 0);
                foreach ($dataRejectProductCutting as $key => $dataRejectProductCutting) {
                    array_push($dataRejectProductArray, [
                        'produk_bahan_baku' => $dataRejectProductCutting->produk_bahan_baku,
                        'status_sorting' => $dataRejectProductCutting->status_sorting,
                    ]);
                }
                foreach ($dataRejectProductSorting as $key => $dataRejectProductSorting) {
                    array_push($dataRejectProductArray, [
                        'produk_bahan_baku' => $dataRejectProductSorting->produk_bahan_baku,
                        'status_sorting' => $dataRejectProductSorting->status_sorting,
                    ]);
                }
                $lastKeyRejectProduct = 0;
                $lastKeyUVRejectProduct = 0;
                if ($dataRejectProductUltraviolet) {
                    foreach ($dataRejectProductUltraviolet as $key => $dataRejectProductUltraviolet) {
                        $newKeyUVRejectProduct = $key + 1;
                        $check =
                            '<div class="custom-control custom-control-sm custom-checkbox">
                        <input class="reject-product-check-'.$dataRejectProductUltraviolet->id.' checker reject-product-checker custom-control-input form-control" data-id="'.
                            $dataRejectProductUltraviolet->id.
                            '" data-idx="'.
                            $dataRejectProductUltraviolet->no_bagian.
                            '" data-products="'.
                            $dataRejectProductUltraviolet->produk_bahan_baku.
                            '" data-total-weight="'.
                            $dataRejectProductUltraviolet->total_berat.
                            '" id="reject-product-check-'.
                            $dataRejectProductUltraviolet->id.
                            '" name="check[]" type="checkbox">
                        <label class="custom-control-label" for="reject-product-check-'.
                            $dataRejectProductUltraviolet->id.
                            '"></label>
                    </div>
                    ';
                        $productLists =
                            '
                        <input class="loop-delete" data-id="'.
                            $dataRejectProductUltraviolet->id.
                            '" data-idx="'.
                            $dataRejectProductUltraviolet->no_bagian.
                            '" data-product="'.
                            $dataRejectProductUltraviolet->produk_bahan_baku.
                            '" hidden id="loop-delete" type="hidden">
                        <b class="product-name" id="product-name-'.
                            $dataRejectProductUltraviolet->id.
                            '">'.
                            $dataRejectProductUltraviolet->produk_bahan_baku.
                            '</b>
                    ';
                        $totalWeights =
                            '
                        <input class="print-value" data-id="'.
                            $dataRejectProductUltraviolet->id.
                            '" data-idx="'.
                            $dataRejectProductUltraviolet->no_bagian.
                            '" data-status-sorting="'.
                            $dataRejectProductUltraviolet->status_sorting.
                            '" hidden id="print-value" type="hidden">
                        <b class="reject-product-total-weight" id="reject-product-total-weight-'.
                            $dataRejectProductUltraviolet->id.
                            '">'.
                            $dataRejectProductUltraviolet->total_berat.
                            '</b> Kg
                    ';
                        $brutoUV =
                            '
                        <div class="form-group">
                            <input class="berat-bruto-ultraviolet input-control input-reject-product form-control form-control-lg form-control-outlined" data-id="'.
                            $dataRejectProductUltraviolet->id.
                            '" data-idx="'.
                            $dataRejectProductUltraviolet->no_bagian.
                            '" disabled id="reject-product-berat-bruto-ultraviolet-'.
                            $dataRejectProductUltraviolet->id.
                            '" name="ultraviolet['.
                            $dataRejectProductUltraviolet->id.
                            '][berat_bruto_ultraviolet]" placeholder="0" type="number" value="'.
                            $dataRejectProductUltraviolet->berat_bruto_ultraviolet.
                            '">
                        </div>
                    ';
                        $cartUV =
                            '
                        <div class="form-group">
                            <input class="berat-keranjang-ultraviolet input-control input-reject-product form-control form-control-lg form-control-outlined" data-id="'.
                            $dataRejectProductUltraviolet->id.
                            '" data-idx="'.
                            $dataRejectProductUltraviolet->no_bagian.
                            '" disabled id="reject-product-berat-keranjang-ultraviolet-'.
                            $dataRejectProductUltraviolet->id.
                            '" name="ultraviolet['.
                            $dataRejectProductUltraviolet->id.
                            '][berat_keranjang_ultraviolet]" placeholder="0" type="number" value="'.
                            $dataRejectProductUltraviolet->berat_keranjang_ultraviolet.
                            '">
                        </div>
                    ';
                        $nettoUV =
                            '
                        <div class="form-group">
                            <input class="berat-netto-ultraviolet input-control input-reject-product form-control form-control-lg form-control-outlined" data-id="'.
                            $dataRejectProductUltraviolet->id.
                            '" data-idx="'.
                            $dataRejectProductUltraviolet->no_bagian.
                            '" disabled id="reject-product-berat-netto-ultraviolet-'.
                            $dataRejectProductUltraviolet->id.
                            '" name="ultraviolet['.
                            $dataRejectProductUltraviolet->id.
                            '][berat_netto_ultraviolet]" placeholder="0" type="number" value="'.
                            $dataRejectProductUltraviolet->berat_netto_ultraviolet.
                            '">
                        </div>
                    ';
                        $dataRejectSorting = DB::table('ultraviolets')
                            //->where('ultraviolets.status_ultraviolet',1)
                            ->where('ultraviolets.id_share_line', $dataRejectProductUltraviolet->id_share_line)
                            ->where('ultraviolets.id_production', $dataRejectProductUltraviolet->id_production)
                            ->where('ultraviolets.id_label', $dataRejectProductUltraviolet->id_label)
                            /* ->whereNot('ultraviolets.berat_bruto_ultraviolet',0)
                            ->whereNot('ultraviolets.berat_keranjang_ultraviolet',0)
                            ->whereNot('ultraviolets.berat_netto_ultraviolet',0) */
                            //->whereNot('ultraviolets.susut_ultraviolet',null)
                            //->whereNotIn('ultraviolets.status',[92, 93, 94, 95, 96, 97, 98, 99])
                            ->whereNotIn('ultraviolets.status_ultraviolet', [92, 93, 94, 95, 96, 97, 98, 99])
                            ->pluck('ultraviolets.berat_netto_ultraviolet')
                            ->sum();
                        $calcPercents = number_format(($dataRejectProductUltraviolet->berat_netto_ultraviolet / $dataRejectSorting) * 100, 2).'%';
                        $percentUV = $calcPercents;
                        $shrinkUV =
                            '
                        <div class="form-group">
                            <input class="susut-ultraviolet input-control input-reject-product form-control form-control-lg form-control-outlined" data-id="'.
                            $dataRejectProductUltraviolet->id.
                            '" data-idx="'.
                            $dataRejectProductUltraviolet->no_bagian.
                            '" disabled id="reject-product-susut-ultraviolet-'.
                            $dataRejectProductUltraviolet->id.
                            '" name="ultraviolet['.
                            $dataRejectProductUltraviolet->id.
                            '][susut_ultraviolet]" placeholder="0" type="number" value="'.
                            $dataRejectProductUltraviolet->susut_ultraviolet.
                            '">
                        </div>
                    ';
                        if ($dataRejectProductUltraviolet->status_sample == '0') {
                            $statusUV = '
                            <span class="badge badge-circle badge-danger text-light">
                                UV
                            </span>
                        ';
                        } else {
                            $statusUV = '
                            <span class="badge badge-circle badge-success text-dark">
                                Sample
                            </span>
                        ';
                        }
                        if ($dataRejectProductUltraviolet->ketentuan_karung != null || $dataRejectProductUltraviolet->hasil_bagi_karung != null || $dataRejectProductUltraviolet->sisa_hasil_berat != null || $dataRejectProductUltraviolet->label_ultraviolet != null || $dataRejectProductUltraviolet->label_ultraviolet_barcode != null) {
                            $save =
                                '
                            <button class="text-light reject-product-printed btn btn-md btn-primary btn-block mb-3 text-right" data-id="'.
                                $dataRejectProductUltraviolet->id.
                                '" data-idx="'.
                                $dataRejectProductUltraviolet->no_bagian.
                                '" id="reject-product-printed-button-'.
                                $dataRejectProductUltraviolet->id.
                                '">
                                <em class="icon ni ni-check"></em>
                            </button>
                        ';
                        } else {
                            $save =
                                '
                            <button class="text-light reject-product-print btn btn-md btn-primary btn-block btn-disabled mb-3 text-right" data-id="'.
                                $dataRejectProductUltraviolet->id.
                                '" data-idx="'.
                                $dataRejectProductUltraviolet->no_bagian.
                                '" disabled id="reject-product-print-button-'.
                                $dataRejectProductUltraviolet->id.
                                '">
                                <em class="icon ni ni-check"></em>
                            </button>
                        ';
                        }
                        if ($dataRejectProductUltraviolet->status_sample == '0') {
                            $reset =
                                '
                            <button class="text-light reset-selected-row btn btn-md btn-danger btn-block mb-3 text-right" data-id="'.
                                $dataRejectProductUltraviolet->id.
                                '" data-idx="'.
                                $dataRejectProductUltraviolet->no_bagian.
                                '" id="reset-row-'.
                                $dataRejectProductUltraviolet->id.
                                '">
                                <em class="icon ni ni-undo"></em>
                            </button>
                        ';
                        } else {
                            $reset =
                                '
                            <button class="text-light btn btn-md btn-danger btn-block btn-disabled disabled mb-3 text-right" data-id="'.
                                $dataRejectProductUltraviolet->id.
                                '" data-idx="'.
                                $dataRejectProductUltraviolet->no_bagian.
                                '" disabled id="reset-row-'.
                                $dataRejectProductUltraviolet->id.
                                '">
                                <em class="icon ni ni-undo"></em>
                            </button>
                        ';
                        }
                        $arrayDataRejectProduct[$key] = [
                            'check' => $check,
                            'number' => $newKeyUVRejectProduct,
                            'product' => $productLists,
                            'total_weights' => $totalWeights,
                            'berat_bruto_ultraviolet' => $brutoUV,
                            'berat_keranjang_ultraviolet' => $cartUV,
                            'berat_netto_ultraviolet' => $nettoUV,
                            'percent' => $percentUV,
                            'susut_ultraviolet' => $shrinkUV,
                            'status' => $statusUV,
                            'save' => $save,
                            'reset' => $reset,
                            'code' => 1,
                        ];
                        $lastKeyUVRejectProduct = $newKeyUVRejectProduct + 1;
                    }
                }
                foreach ($dataRejectProductArray as $key => $dataRejectProductArray) {
                    $lastKeyUVRejectProduct = $lastKeyUVRejectProduct;
                    if ($lastKeyUVRejectProduct == 0) {
                        $newKey = $key + $lastKeyUVRejectProduct + 1;
                    } else {
                        $newKey = $key + $lastKeyUVRejectProduct;
                    }
                    $dataRejectProductSorting = DB::table('sortings')
                        ->where('sortings.status_sorting', 0)
                        ->where('sortings.id_share_line', $id)
                        ->where('sortings.id_production', $idp)
                        ->where('sortings.id_label', $idl)
                        ->where('sortings.produk_bahan_baku', $dataRejectProductArray['produk_bahan_baku'])
                        ->whereIn('sortings.status', [0])
                        /* ->whereNot('sortings.berat_bruto_sorting',0)
                        ->whereNot('sortings.berat_keranjang_sorting',0)
                        ->whereNot('sortings.berat_netto_sorting',0) */
                        // ->whereNot('sortings.susut_sorting', null)
                        ->pluck('sortings.berat_netto_sorting')
                        ->sum();
                    $dataRejectProductCutting = DB::table('cuttings')
                        ->where('cuttings.status_sorting', 0)
                        ->where('cuttings.id_share_line', $id)
                        ->where('cuttings.id_production', $idp)
                        ->where('cuttings.id_label', $idl)
                        ->where('cuttings.produk_bahan_baku', $dataRejectProductArray['produk_bahan_baku'])
                        ->whereIn('cuttings.status', [1, 4, 6])
                        ->whereNot('cuttings.status', 99)
                        /* ->whereNot('cuttings.berat_bruto_cutting',0)
                        ->whereNot('cuttings.berat_keranjang_cutting',0)
                        ->whereNot('cuttings.berat_netto_cutting',0) */
                        // ->whereNot('cuttings.susut_cutting', null)
                        ->pluck('cuttings.berat_netto_cutting')
                        ->sum();
                    if ($dataRejectProductSorting && ! $dataRejectProductCutting) {
                        $calcRejectProduct = $dataRejectProductSorting;
                    } elseif ($dataRejectProductSorting && $dataRejectProductCutting) {
                        $calcRejectProduct = $dataRejectProductSorting + $dataRejectProductCutting;
                    } elseif (! $dataRejectProductSorting && $dataRejectProductCutting) {
                        $calcRejectProduct = $dataRejectProductCutting;
                    } else {
                        $calcRejectProduct = 0;
                    }
                    $check = '<div class="custom-control custom-control-sm custom-checkbox">
                    <input class="checker custom-control-input form-control disabled" disabled="disabled" id="" name="check[]" type="checkbox">
                    <label class="custom-control-label" for=""></label>
                </div>
                ';
                    $productLists =
                        '
                    <b class="product-name" id="product-name-'.
                        $newKey.
                        '">'.
                        $dataRejectProductArray['produk_bahan_baku'].
                        '</b>
                ';
                    $totalWeights =
                        '
                    <input class="print-value" data-id="'.
                        $newKey.
                        '" data-idx="'.
                        $newKey.
                        '" data-status-sorting="'.
                        $dataRejectProductArray['status_sorting'].
                        '" hidden id="print-value" type="hidden">
                    <b class="reject-product-total-weight" id="reject-product-total-weight-'.
                        $newKey.
                        '">'.
                        $calcRejectProduct.
                        '</b> Kg
                ';
                    $brutoUV =
                        '
                    <div class="form-group">
                        <input class="berat-bruto-ultraviolet input-control input-reject-product form-control form-control-lg form-control-outlined" data-id="'.
                        $newKey.
                        '" data-idx="'.
                        $newKey.
                        '" id="reject-product-berat-bruto-ultraviolet-'.
                        $newKey.
                        '" name="ultraviolet['.
                        $newKey.
                        '][berat_bruto_ultraviolet]" placeholder="0" type="number">
                    </div>
                ';
                    $cartUV =
                        '
                    <div class="form-group">
                        <input class="berat-keranjang-ultraviolet input-control input-reject-product form-control form-control-lg form-control-outlined" data-id="'.
                        $newKey.
                        '" data-idx="'.
                        $newKey.
                        '" id="reject-product-berat-keranjang-ultraviolet-'.
                        $newKey.
                        '" name="ultraviolet['.
                        $newKey.
                        '][berat_keranjang_ultraviolet]" placeholder="0" type="number">
                    </div>
                ';
                    $nettoUV =
                        '
                    <div class="form-group">
                        <input class="berat-netto-ultraviolet input-control input-reject-product form-control form-control-lg form-control-outlined" data-id="'.
                        $newKey.
                        '" data-idx="'.
                        $newKey.
                        '" id="reject-product-berat-netto-ultraviolet-'.
                        $newKey.
                        '" name="ultraviolet['.
                        $newKey.
                        '][berat_netto_ultraviolet]" placeholder="0" readonly type="number" value="0">
                    </div>
                ';
                    $percentUV = '0%';
                    $shrinkUV =
                        '
                    <div class="form-group">
                        <input class="susut-ultraviolet input-control input-reject-product form-control form-control-lg form-control-outlined" data-id="'.
                        $newKey.
                        '" data-idx="'.
                        $newKey.
                        '" id="reject-product-susut-ultraviolet-'.
                        $newKey.
                        '" name="ultraviolet['.
                        $newKey.
                        '][susut_ultraviolet]" placeholder="0" readonly type="number" value="0">
                    </div>
                ';
                    $statusUV = '
                    <span class="badge badge-circle badge-danger text-light">
                        UV
                    </span>
                ';
                    $save =
                        '
                    <button class="text-light reject-product-print btn btn-md btn-primary btn-block btn-disabled disabled mb-3 text-right" data-id="'.
                        $newKey.
                        '" data-idx="'.
                        $newKey.
                        '" disabled id="reject-product-print-button-'.
                        $newKey.
                        '">
                        <em class="icon ni ni-check"></em>
                    </button>
                ';
                    $reset =
                        '
                    <button class="text-light reset-selected-row btn btn-md btn-danger btn-block btn-disabled disabled mb-3 text-right" data-id="'.
                        $newKey.
                        '" data-idx="'.
                        $newKey.
                        '" disabled id="reset-row-'.
                        $newKey.
                        '">
                        <em class="icon ni ni-undo"></em>
                    </button>
                ';
                    $arrayDataRejectProduct[] = [
                        'check' => $check,
                        'number' => $newKey,
                        'product' => $productLists,
                        'total_weights' => $totalWeights,
                        'berat_bruto_ultraviolet' => $brutoUV,
                        'berat_keranjang_ultraviolet' => $cartUV,
                        'berat_netto_ultraviolet' => $nettoUV,
                        'percent' => $percentUV,
                        'susut_ultraviolet' => $shrinkUV,
                        'status' => $statusUV,
                        'save' => $save,
                        'reset' => $reset,
                        'code' => 1,
                    ];
                    $lastKeyRejectProduct = $newKey;
                }

                return json_encode($arrayDataRejectProduct);
            } else {
                return redirect()
                    ->back()
                    ->with('danger', 'Akses tidak diijinkan!');
            }
        } elseif ($this->role() == 'redirect') {
            return redirect()
                ->route('dashboard')
                ->with('warning', 'Anda tidak diperbolehkan masuk ke Produksi Harian!');
        } else {
            Auth::Logout();

            return redirect()
                ->route('auth-login')
                ->with('info', 'Akun Anda tidak diperbolehkan masuk kedalam sistem.');
        }
    }

    public function get_all_reject_ultraviolet(Request $request, $id, $idp, $idl)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $dataRejectUltraviolet = DB::table('ultraviolets')
                    ->join('users as users1', 'users1.id', 'ultraviolets.created_by')
                    ->join('productions', 'productions.id', 'ultraviolets.id_production')
                    ->join('share_lines', 'share_lines.id', 'ultraviolets.id_share_line')
                    ->select('ultraviolets.*')
                    ->where('ultraviolets.status_sorting', 0)
                    ->where('ultraviolets.status_final', 0)
                    ->where('ultraviolets.id_share_line', $id)
                    ->where('ultraviolets.id_production', $idp)
                    ->where('ultraviolets.id_label', $idl)
                    //->where('ultraviolets.produk_bahan_baku', 'LIKE', '%Jamur UV%')
                    //->whereNotIn('ultraviolets.status',[92, 93, 94, 95, 96, 97, 98, 99])
                    ->whereNotIn('ultraviolets.status_ultraviolet', [92, 93, 94, 95, 96, 97, 98, 99]);

                return Datatables::of($dataRejectUltraviolet)
                    ->addIndexColumn()
                    ->addColumn('check', function ($row) {
                        $dataRejectUltraviolet['id'] = $row->id;
                        $dataRejectUltraviolet['no_bagian'] = $row->no_bagian;
                        $dataRejectUltraviolet['produk_bahan_baku'] = $row->produk_bahan_baku;
                        $dataRejectUltraviolet['total_berat'] = $row->total_berat;

                        return view('components.production.ultraviolet.reject.check', $dataRejectUltraviolet);
                    })
                    ->addColumn('number', function ($row) {
                        $dataRejectUltraviolet['id'] = $row->id;
                        $dataRejectUltraviolet['no_bagian'] = $row->no_bagian;

                        return view('components.production.ultraviolet.reject.number', $dataRejectUltraviolet);
                    })
                    ->addColumn('product', function ($row) {
                        $dataRejectUltraviolet['id'] = $row->id;
                        $dataRejectUltraviolet['no_bagian'] = $row->no_bagian;
                        $dataRejectUltraviolet['produk_bahan_baku'] = $row->produk_bahan_baku;
                        $dataRejectUltraviolet['status_sorting'] = $row->status_sorting;

                        return view('components.production.ultraviolet.reject.product', $dataRejectUltraviolet);
                    })
                    ->addColumn('netto', function ($row) {
                        $dataRejectUltraviolet['id'] = $row->id;
                        $dataRejectUltraviolet['no_bagian'] = $row->no_bagian;
                        $dataRejectUltraviolet['susut_ultraviolet'] = $row->susut_ultraviolet;
                        $dataRejectUltraviolet['susut_before_ultraviolet'] = 99;
                        $productFromReject = str_replace(['Jamur UV '], '', $row->produk_bahan_baku);
                        $getShrinkFinishUltraviolet = DB::table('ultraviolets')
                            ->where('ultraviolets.status_sorting', 1)
                            ->where('ultraviolets.status_final', 1)
                            ->where('ultraviolets.id_share_line', $row->id_share_line)
                            ->where('ultraviolets.id_production', $row->id_production)
                            ->where('ultraviolets.id_label', $row->id_label)
                            ->where('ultraviolets.produk_bahan_baku', $productFromReject)
                            ->whereNotIn('ultraviolets.status_ultraviolet', [95, 97, 98, 99])
                            ->pluck('ultraviolets.susut_ultraviolet')
                            ->first();
                        $getShrinkRejectProductUltraviolet = DB::table('ultraviolets')
                            ->where('ultraviolets.status_sorting', 0)
                            ->where('ultraviolets.status_final', 1)
                            ->where('ultraviolets.id_share_line', $row->id_share_line)
                            ->where('ultraviolets.id_production', $row->id_production)
                            ->where('ultraviolets.id_label', $row->id_label)
                            ->where('ultraviolets.produk_bahan_baku', $productFromReject)
                            ->whereNotIn('ultraviolets.status_ultraviolet', [95, 97, 98, 99])
                            ->pluck('ultraviolets.susut_ultraviolet')
                            ->first();
                        if ($getShrinkFinishUltraviolet) {
                            $dataRejectUltraviolet['susut_before_ultraviolet'] = $getShrinkFinishUltraviolet;
                        } elseif ($getShrinkRejectProductUltraviolet) {
                            $dataRejectUltraviolet['susut_before_ultraviolet'] = $getShrinkRejectProductUltraviolet;
                        }

                        return view('components.production.ultraviolet.reject.netto', $dataRejectUltraviolet);
                    })
                    ->addColumn('bruto', function ($row) {
                        $dataRejectUltraviolet['id'] = $row->id;
                        $dataRejectUltraviolet['no_bagian'] = $row->no_bagian;
                        $dataRejectUltraviolet['berat_bruto_ultraviolet'] = $row->berat_bruto_ultraviolet;
                        $dataRejectUltraviolet['susut_ultraviolet'] = $row->susut_ultraviolet;

                        return view('components.production.ultraviolet.reject.bruto', $dataRejectUltraviolet);
                    })
                    ->addColumn('actual', function ($row) {
                        $dataRejectUltraviolet['id'] = $row->id;
                        $dataRejectUltraviolet['no_bagian'] = $row->no_bagian;
                        $dataRejectUltraviolet['berat_bruto_ultraviolet'] = $row->berat_bruto_ultraviolet;

                        return view('components.production.ultraviolet.reject.actual', $dataRejectUltraviolet);
                    })
                    ->addColumn('percent', function ($row) {
                        $dataRejectSorting = DB::table('ultraviolets')
                            //->where('ultraviolets.status_ultraviolet',1)
                            ->where('ultraviolets.id_share_line', $row->id_share_line)
                            ->where('ultraviolets.id_production', $row->id_production)
                            ->where('ultraviolets.id_label', $row->id_label)
                            /* ->whereNot('ultraviolets.berat_bruto_ultraviolet',0)
                            ->whereNot('ultraviolets.berat_keranjang_ultraviolet',0)
                            ->whereNot('ultraviolets.berat_netto_ultraviolet',0) */
                            //->whereNot('ultraviolets.susut_ultraviolet',null)
                            //->whereNotIn('ultraviolets.status',[92, 93, 94, 95, 96, 97, 98, 99])
                            ->whereNotIn('ultraviolets.status_ultraviolet', [92, 93, 94, 95, 96, 97, 98, 99])
                            ->pluck('ultraviolets.berat_netto_ultraviolet')
                            ->sum();
                        $calcPercents = number_format(($row->berat_netto_ultraviolet / $dataRejectSorting) * 100, 2).'%';

                        return $calcPercents;
                    })
                    ->addColumn('lost', function ($row) {
                        $dataRejectUltraviolet['id'] = $row->id;
                        $dataRejectUltraviolet['no_bagian'] = $row->no_bagian;
                        $dataRejectUltraviolet['berat_bruto_ultraviolet'] = $row->berat_bruto_ultraviolet;
                        $dataRejectUltraviolet['susut_ultraviolet'] = $row->susut_ultraviolet;

                        return view('components.production.ultraviolet.reject.lost', $dataRejectUltraviolet);
                    })
                    ->addColumn('status', function ($row) {
                        $dataRejectUltraviolet['id'] = $row->id;
                        $dataRejectUltraviolet['no_bagian'] = $row->no_bagian;
                        $dataRejectUltraviolet['status_ultraviolet'] = $row->status_ultraviolet;

                        return view('components.production.ultraviolet.reject.status', $dataRejectUltraviolet);
                    })
                    ->addColumn('save', function ($row) {
                        $dataRejectUltraviolet['id'] = $row->id;
                        $dataRejectUltraviolet['no_bagian'] = $row->no_bagian;
                        $dataRejectUltraviolet['status_ultraviolet'] = $row->status_ultraviolet;
                        $dataRejectUltraviolet['berat_bruto_ultraviolet'] = $row->berat_bruto_ultraviolet;
                        $dataRejectUltraviolet['label_ultraviolet'] = $row->label_ultraviolet;
                        $dataRejectUltraviolet['label_ultraviolet_barcode'] = $row->label_ultraviolet_barcode;

                        return view('components.production.ultraviolet.reject.save', $dataRejectUltraviolet);
                    })
                    ->addColumn('reset', function ($row) {
                        $dataRejectUltraviolet['id'] = $row->id;
                        $dataRejectUltraviolet['no_bagian'] = $row->no_bagian;
                        $dataRejectUltraviolet['status_ultraviolet'] = $row->status_ultraviolet;
                        $dataRejectUltraviolet['berat_bruto_ultraviolet'] = $row->berat_bruto_ultraviolet;

                        return view('components.production.ultraviolet.reject.reset', $dataRejectUltraviolet);
                    })
                    ->rawColumns(['check', 'number', 'product', 'netto', 'bruto', 'actual', 'percent', 'lost', 'status', 'save', 'reset'])
                    ->escapeColumns([])
                    ->make();
            } else {
                return redirect()
                    ->back()
                    ->with('danger', 'Akses tidak diijinkan!');
            }
        } elseif ($this->role() == 'redirect') {
            return redirect()
                ->route('dashboard')
                ->with('warning', 'Anda tidak diperbolehkan masuk ke Produksi Harian!');
        } else {
            Auth::Logout();

            return redirect()
                ->route('auth-login')
                ->with('info', 'Akun Anda tidak diperbolehkan masuk kedalam sistem.');
        }
    }

    public function get_all_history_ultraviolet(Request $request, $id, $idp, $idl)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $dataHistoryUltraviolet = DB::table('ultraviolets')
                    ->join('users as users1', 'users1.id', 'ultraviolets.created_by')
                    ->join('productions', 'productions.id', 'ultraviolets.id_production')
                    ->join('share_lines', 'share_lines.id', 'ultraviolets.id_share_line')
                    ->select('ultraviolets.id', 'ultraviolets.id_share_line', 'ultraviolets.id_production', 'ultraviolets.id_label', 'ultraviolets.produk_awal', 'ultraviolets.produk_akhir', 'ultraviolets.metode', 'ultraviolets.no_bagian', 'ultraviolets.produk_bahan_baku', 'ultraviolets.total_berat', 'ultraviolets.status_final', 'ultraviolets.berat_bruto_ultraviolet', 'ultraviolets.berat_keranjang_ultraviolet', 'ultraviolets.berat_netto_ultraviolet', 'ultraviolets.susut_ultraviolet', 'ultraviolets.status', 'ultraviolets.status_sample', 'ultraviolets.created_at')
                    ->where('ultraviolets.status_sorting', 1)
                    ->where('ultraviolets.id_share_line', $id)
                    ->where('ultraviolets.id_production', $idp)
                    ->where('ultraviolets.id_label', $idl)
                    ->whereNotIn('ultraviolets.status_ultraviolet', [95, 96, 97, 98]);

                return Datatables::of($dataHistoryUltraviolet)
                    ->addIndexColumn()
                    ->addColumn('number', function ($row) {
                        return $row->no_bagian;
                    })
                    ->addColumn('product', function ($row) {
                        return $row->produk_bahan_baku;
                    })
                    ->addColumn('total_berat', function ($row) {
                        return $row->total_berat.' Kg';
                    })
                    ->addColumn('status_final', function ($row) {
                        if ($row->status_final == 0) {
                            return 'Tidak Lolos';
                        } elseif ($row->status_final == 1) {
                            return 'Lolos';
                        }
                    })
                    ->addColumn('status_transfer', function ($row) {
                        $checkIDFirstTransfer = DB::table('ultraviolets')
                            ->where('ultraviolets.status_sorting', 1)
                            ->where('ultraviolets.status_ultraviolet', 97)
                            ->where('ultraviolets.status_final', 1)
                            ->where('ultraviolets.id_share_line', $row->id_share_line)
                            ->where('ultraviolets.id_production', $row->id_production)
                            ->where('ultraviolets.id_label', $row->id_label)
                            ->where('ultraviolets.produk_awal', $row->id)
                            ->pluck('ultraviolets.produk_akhir')
                            ->first();
                        $checkIDLastTransfer = DB::table('ultraviolets')
                            ->where('ultraviolets.status_sorting', 1)
                            ->where('ultraviolets.status_ultraviolet', 97)
                            ->where('ultraviolets.status_final', 1)
                            ->where('ultraviolets.id_share_line', $row->id_share_line)
                            ->where('ultraviolets.id_production', $row->id_production)
                            ->where('ultraviolets.id_label', $row->id_label)
                            ->where('ultraviolets.produk_akhir', $row->id)
                            ->pluck('ultraviolets.produk_awal')
                            ->first();
                        $checkMethodFirstTransfer = DB::table('ultraviolets')
                            ->where('ultraviolets.status_sorting', 1)
                            ->where('ultraviolets.status_ultraviolet', 97)
                            ->where('ultraviolets.status_final', 1)
                            ->where('ultraviolets.id_share_line', $row->id_share_line)
                            ->where('ultraviolets.id_production', $row->id_production)
                            ->where('ultraviolets.id_label', $row->id_label)
                            ->where('ultraviolets.produk_awal', $row->id)
                            ->pluck('ultraviolets.metode')
                            ->first();
                        $checkMethodLastTransfer = DB::table('ultraviolets')
                            ->where('ultraviolets.status_sorting', 1)
                            ->where('ultraviolets.status_ultraviolet', 97)
                            ->where('ultraviolets.status_final', 1)
                            ->where('ultraviolets.id_share_line', $row->id_share_line)
                            ->where('ultraviolets.id_production', $row->id_production)
                            ->where('ultraviolets.id_label', $row->id_label)
                            ->where('ultraviolets.produk_akhir', $row->id)
                            ->pluck('ultraviolets.metode')
                            ->first();
                        $checkShrinkFirstTransfer = DB::table('ultraviolets')
                            ->where('ultraviolets.status_sorting', 1)
                            ->where('ultraviolets.status_ultraviolet', 97)
                            ->where('ultraviolets.status_final', 1)
                            ->where('ultraviolets.id_share_line', $row->id_share_line)
                            ->where('ultraviolets.id_production', $row->id_production)
                            ->where('ultraviolets.id_label', $row->id_label)
                            ->where('ultraviolets.produk_awal', $row->id)
                            ->pluck('ultraviolets.susut_ultraviolet')
                            ->first();
                        $checkShrinkLastTransfer = DB::table('ultraviolets')
                            ->where('ultraviolets.status_sorting', 1)
                            ->where('ultraviolets.status_ultraviolet', 97)
                            ->where('ultraviolets.status_final', 1)
                            ->where('ultraviolets.id_share_line', $row->id_share_line)
                            ->where('ultraviolets.id_production', $row->id_production)
                            ->where('ultraviolets.id_label', $row->id_label)
                            ->where('ultraviolets.produk_akhir', $row->id)
                            ->pluck('ultraviolets.susut_ultraviolet')
                            ->first();
                        $checkNettoFirstTransfer = DB::table('ultraviolets')
                            ->where('ultraviolets.status_sorting', 1)
                            ->where('ultraviolets.status_ultraviolet', 97)
                            ->where('ultraviolets.status_final', 1)
                            ->where('ultraviolets.id_share_line', $row->id_share_line)
                            ->where('ultraviolets.id_production', $row->id_production)
                            ->where('ultraviolets.id_label', $row->id_label)
                            ->where('ultraviolets.produk_awal', $row->id)
                            ->pluck('ultraviolets.berat_netto_ultraviolet')
                            ->first();
                        $checkNettoLastTransfer = DB::table('ultraviolets')
                            ->where('ultraviolets.status_sorting', 1)
                            ->where('ultraviolets.status_ultraviolet', 97)
                            ->where('ultraviolets.status_final', 1)
                            ->where('ultraviolets.id_share_line', $row->id_share_line)
                            ->where('ultraviolets.id_production', $row->id_production)
                            ->where('ultraviolets.id_label', $row->id_label)
                            ->where('ultraviolets.produk_akhir', $row->id)
                            ->pluck('ultraviolets.berat_netto_ultraviolet')
                            ->first();
                        if ($checkIDFirstTransfer) {
                            $getLastTransfer = DB::table('ultraviolets')
                                ->where('ultraviolets.status_sorting', 1)
                                ->where('ultraviolets.status_ultraviolet', 99)
                                ->where('ultraviolets.status_final', 1)
                                ->where('ultraviolets.id_share_line', $row->id_share_line)
                                ->where('ultraviolets.id_production', $row->id_production)
                                ->where('ultraviolets.id_label', $row->id_label)
                                ->where('ultraviolets.id', $checkIDFirstTransfer)
                                ->select('ultraviolets.*')
                                ->first();
                            if ($getLastTransfer) {
                                if ($checkMethodFirstTransfer == 1) {
                                    return 'Penambahan dari <b>'.$getLastTransfer->produk_bahan_baku.'</b> Sebesar <b>'.$checkShrinkFirstTransfer.'</b> Kg. Menjadi <b>'.$checkNettoFirstTransfer.'</b> Kg';
                                } elseif ($checkMethodFirstTransfer == 2) {
                                    return 'Pengurangan dari <b>'.$getLastTransfer->produk_bahan_baku.'</b> Sebesar <b>'.$checkShrinkFirstTransfer.'</b> Kg. Menjadi <b>'.$checkNettoFirstTransfer.'</b> Kg';
                                }
                            } else {
                                return 'Terjadi gagal kalkulasi, karena salah satu produk dari penggabungan dari produk lain dihapus. Catatan: Lakukan penghapusan pada produk yang digabung.';
                            }
                        } elseif ($checkIDLastTransfer) {
                            $getFirstTransfer = DB::table('ultraviolets')
                                ->where('ultraviolets.status_sorting', 1)
                                ->where('ultraviolets.status_ultraviolet', 99)
                                ->where('ultraviolets.status_final', 1)
                                ->where('ultraviolets.id_share_line', $row->id_share_line)
                                ->where('ultraviolets.id_production', $row->id_production)
                                ->where('ultraviolets.id_label', $row->id_label)
                                ->where('ultraviolets.id', $checkIDLastTransfer)
                                ->select('ultraviolets.*')
                                ->first();
                            if ($getFirstTransfer) {
                                if ($checkMethodLastTransfer == 1) {
                                    return 'Pengurangan dari <b>'.$getFirstTransfer->produk_bahan_baku.'</b> Sebesar <b>'.$checkShrinkLastTransfer.'</b> Kg. Menjadi <b>'.$checkNettoLastTransfer.'</b> Kg';
                                } elseif ($checkMethodLastTransfer == 2) {
                                    return 'Penambahan dari <b>'.$getFirstTransfer->produk_bahan_baku.'</b> Sebesar <b>'.$checkShrinkLastTransfer.'</b> Kg. Menjadi <b>'.$checkNettoLastTransfer.'</b> Kg';
                                }
                            } else {
                                return 'Terjadi gagal kalkulasi, karena salah satu produk dari penggabungan dari produk lain dihapus. Catatan: Lakukan penghapusan pada produk yang digabung.';
                            }
                        } else {
                            return 'Tidak ada status pemindahan.';
                        }
                    })
                    ->addColumn('bruto', function ($row) {
                        return $row->berat_bruto_ultraviolet.' Kg';
                    })
                    ->addColumn('keranjang', function ($row) {
                        return $row->berat_keranjang_ultraviolet.' Kg';
                    })
                    ->addColumn('netto', function ($row) {
                        return $row->berat_netto_ultraviolet.' Kg';
                    })
                    ->addColumn('percent', function ($row) {
                        return '0%';
                    })
                    ->addColumn('susut', function ($row) {
                        return $row->susut_ultraviolet.' Kg';
                    })
                    ->addColumn('status', function ($row) {
                        if ($row->status_sample == '0') {
                            return '
                            <span class="badge badge-circle badge-danger text-light">
                                UV
                            </span>
                        ';
                        } else {
                            return '
                            <span class="badge badge-circle badge-success text-dark">
                                Sample
                            </span>
                        ';
                        }
                    })
                    ->addColumn('keterangan', function ($row) {
                        return $row->created_at;
                    })
                    ->rawColumns(['number', 'product', 'total_berat', 'status_final', 'status_transfer', 'bruto', 'keranjang', 'netto', 'percent', 'susut', 'status', 'keterangan'])
                    ->escapeColumns([])
                    ->make();
            } else {
                return redirect()
                    ->back()
                    ->with('danger', 'Akses tidak diijinkan!');
            }
        } elseif ($this->role() == 'redirect') {
            return redirect()
                ->route('dashboard')
                ->with('warning', 'Anda tidak diperbolehkan masuk ke Produksi Harian!');
        } else {
            Auth::Logout();

            return redirect()
                ->route('auth-login')
                ->with('info', 'Akun Anda tidak diperbolehkan masuk kedalam sistem.');
        }
    }

    public function get_all_not_ultraviolet(Request $request, $id, $idp, $idl)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $dataNotUVUltraviolet = DB::table('ultraviolets')
                    ->join('productions', 'productions.id', 'ultraviolets.id_production')
                    ->join('share_lines', 'share_lines.id', 'ultraviolets.id_share_line')
                    ->select('ultraviolets.*')
                    //->where('ultraviolets.status_sorting',1)
                    ->where('ultraviolets.status_final', 1)
                    ->where('ultraviolets.id_share_line', $id)
                    ->where('ultraviolets.id_production', $idp)
                    ->where('ultraviolets.id_label', $idl)
                    ->whereIn('ultraviolets.status_ultraviolet', [95])
                    ->whereNotIn('ultraviolets.status_ultraviolet', [0, 1, 96, 97, 98, 99])
                    ->get();
                $dataNotUVSorting = DB::table('share_lines')
                    ->join('productions', 'productions.id', 'share_lines.id_production')
                    ->join('sortings', 'sortings.id_share_line', 'share_lines.id')
                    ->select('sortings.*')
                    //->where('sortings.status_sorting',1)
                    ->where('sortings.id_share_line', $id)
                    ->where('sortings.id_production', $idp)
                    ->where('sortings.id_label', $idl)
                    ->whereIn('sortings.status', [0])
                    ->whereNot('sortings.berat_bruto_sorting', 0)
                    ->whereNot('sortings.berat_keranjang_sorting', 0)
                    ->whereNot('sortings.berat_netto_sorting', 0)
                    // ->whereNot('sortings.susut_sorting', null)
                    ->groupBy('sortings.produk_bahan_baku')
                    ->get();
                $dataNotUVCutting = DB::table('share_lines')
                    ->join('productions', 'productions.id', 'share_lines.id_production')
                    ->join('cuttings', 'cuttings.id_share_line', 'share_lines.id')
                    ->select('cuttings.*')
                    //->where('cuttings.status_sorting',1)
                    ->where('cuttings.id_share_line', $id)
                    ->where('cuttings.id_production', $idp)
                    ->where('cuttings.id_label', $idl)
                    ->whereIn('cuttings.status', [1, 4, 6])
                    ->whereNot('cuttings.status', 99)
                    ->whereNot('cuttings.berat_bruto_cutting', 0)
                    ->whereNot('cuttings.berat_keranjang_cutting', 0)
                    ->whereNot('cuttings.berat_netto_cutting', 0)
                    // ->whereNot('cuttings.susut_cutting', null)
                    ->groupBy('cuttings.produk_bahan_baku')
                    ->get();
                $dataNotUltravioletArray = [];
                $dataNotUltravioletArray = array_fill_keys(array_keys($dataNotUltravioletArray), 0);
                foreach ($dataNotUVCutting as $key => $dataNotUVCutting) {
                    array_push($dataNotUltravioletArray, [
                        'produk_bahan_baku' => $dataNotUVCutting->produk_bahan_baku,
                        'status_sorting' => $dataNotUVCutting->status_sorting,
                    ]);
                }
                foreach ($dataNotUVSorting as $key => $dataNotUVSorting) {
                    array_push($dataNotUltravioletArray, [
                        'produk_bahan_baku' => $dataNotUVSorting->produk_bahan_baku,
                        'status_sorting' => $dataNotUVSorting->status_sorting,
                    ]);
                }
                $lastKeyNotUV = 0;
                $lastKeyUVNotUV = 0;
                if ($dataNotUVUltraviolet) {
                    foreach ($dataNotUVUltraviolet as $key => $dataNotUVUltraviolet) {
                        $newKeyUVNotUV = $key + 1;
                        $check =
                            '<div class="custom-control custom-control-sm custom-checkbox">
                            <input class="not-ultraviolet-check-'.$dataNotUVUltraviolet->id.' checker not-ultraviolet-checker custom-control-input form-control" data-id="'.
                            $dataNotUVUltraviolet->id.
                            '" data-idx="'.
                            $dataNotUVUltraviolet->no_bagian.
                            '" data-products="'.
                            $dataNotUVUltraviolet->produk_bahan_baku.
                            '" data-total-weight="'.
                            $dataNotUVUltraviolet->total_berat.
                            '" id="not-ultraviolet-check-'.
                            $dataNotUVUltraviolet->id.
                            '" name="check[]" type="checkbox">
                            <label class="custom-control-label" for="not-ultraviolet-check-'.
                            $dataNotUVUltraviolet->id.
                            '"></label>
                        </div>
                    ';
                        $productLists =
                            '
                        <input class="loop-delete" data-id="'.
                            $dataNotUVUltraviolet->id.
                            '" data-idx="'.
                            $dataNotUVUltraviolet->no_bagian.
                            '" data-product="'.
                            $dataNotUVUltraviolet->produk_bahan_baku.
                            '" hidden id="loop-delete" type="hidden">
                        <b class="product-name" id="product-name-'.
                            $dataNotUVUltraviolet->id.
                            '">'.
                            $dataNotUVUltraviolet->produk_bahan_baku.
                            '</b>
                    ';
                        $totalWeights =
                            '
                        <input class="print-value" data-id="'.
                            $dataNotUVUltraviolet->id.
                            '" data-idx="'.
                            $dataNotUVUltraviolet->no_bagian.
                            '" data-status-sorting="'.
                            $dataNotUVUltraviolet->status_sorting.
                            '" hidden id="print-value" type="hidden">
                        <b class="total-weight" id="total-weight-'.
                            $dataNotUVUltraviolet->id.
                            '">'.
                            $dataNotUVUltraviolet->total_berat.
                            '</b> Kg
                    ';
                        if ($dataNotUVUltraviolet->status_sample == '0') {
                            $statusUV = '
                            <span class="badge badge-circle badge-danger text-light">
                                UV
                            </span>
                        ';
                        } else {
                            $statusUV = '
                            <span class="badge badge-circle badge-success text-light">
                                Sample
                            </span>
                        ';
                        }
                        if ($dataNotUVUltraviolet->label_ultraviolet != null || $dataNotUVUltraviolet->label_ultraviolet_barcode != null) {
                            $save =
                                '
                            <button class="text-light not-ultraviolet-printed btn btn-md btn-primary btn-block mb-3 text-right" data-id="'.
                                $dataNotUVUltraviolet->id.
                                '" data-idx="'.
                                $dataNotUVUltraviolet->no_bagian.
                                '" id="not-ultraviolet-printed-button-'.
                                $dataNotUVUltraviolet->id.
                                '">
                                <em class="icon ni ni-printer"></em>
                            </button>
                        ';
                        } else {
                            $save =
                                '
                            <button class="text-light btn btn-md btn-primary btn-block btn-disabled mb-3 text-right" data-id="'.
                                $dataNotUVUltraviolet->id.
                                '" data-idx="'.
                                $dataNotUVUltraviolet->no_bagian.
                                '" disabled id="not-ultraviolet-print-button-'.
                                $dataNotUVUltraviolet->id.
                                '">
                                <em class="icon ni ni-check"></em>
                            </button>
                        ';
                        }
                        if ($dataNotUVUltraviolet->status_sample == '0') {
                            $reset =
                                '
                            <button class="text-light reset-selected-row btn btn-md btn-danger btn-block mb-3 text-right" data-id="'.
                                $dataNotUVUltraviolet->id.
                                '" data-idx="'.
                                $dataNotUVUltraviolet->no_bagian.
                                '" id="reset-row-'.
                                $dataNotUVUltraviolet->id.
                                '">
                                <em class="icon ni ni-undo"></em>
                            </button>
                        ';
                        } else {
                            $reset = '
                            <button class="text-light btn btn-md btn-danger btn-block btn-disabled disabled mb-3 text-right" disabled>
                                <em class="icon ni ni-undo"></em>
                            </button>
                        ';
                        }
                        $arrayDataNotUV[$key] = [
                            'check' => $check,
                            'number' => $newKeyUVNotUV,
                            'product' => $productLists,
                            'total_weights' => $totalWeights,
                            'status' => $statusUV,
                            'save' => $save,
                            'reset' => $reset,
                            'code' => 1,
                        ];
                        $lastKeyUVNotUV = $newKeyUVNotUV + 1;
                    }
                }
                foreach ($dataNotUltravioletArray as $key => $dataNotUltravioletArray) {
                    $lastKeyUVNotUV = $lastKeyUVNotUV;
                    if ($lastKeyUVNotUV == 0) {
                        $newKey = $key + $lastKeyUVNotUV + 1;
                    } else {
                        $newKey = $key + $lastKeyUVNotUV;
                    }
                    $dataNotUVSorting = DB::table('sortings')
                        ->where('sortings.status_sorting', $dataNotUltravioletArray['status_sorting'])
                        ->where('sortings.id_share_line', $id)
                        ->where('sortings.id_production', $idp)
                        ->where('sortings.id_label', $idl)
                        ->where('sortings.produk_bahan_baku', $dataNotUltravioletArray['produk_bahan_baku'])
                        ->whereIn('sortings.status', [0])
                        ->whereNot('sortings.berat_bruto_sorting', 0)
                        ->whereNot('sortings.berat_keranjang_sorting', 0)
                        ->whereNot('sortings.berat_netto_sorting', 0)
                        // ->whereNot('sortings.susut_sorting', null)
                        ->pluck('sortings.berat_netto_sorting')
                        ->sum();
                    $dataNotUVCutting = DB::table('cuttings')
                        ->where('cuttings.status_sorting', $dataNotUltravioletArray['status_sorting'])
                        ->where('cuttings.id_share_line', $id)
                        ->where('cuttings.id_production', $idp)
                        ->where('cuttings.id_label', $idl)
                        ->where('cuttings.produk_bahan_baku', $dataNotUltravioletArray['produk_bahan_baku'])
                        ->whereIn('cuttings.status', [1, 4, 6])
                        ->whereNot('cuttings.status', 99)
                        ->whereNot('cuttings.berat_bruto_cutting', 0)
                        ->whereNot('cuttings.berat_keranjang_cutting', 0)
                        ->whereNot('cuttings.berat_netto_cutting', 0)
                        // ->whereNot('cuttings.susut_cutting', null)
                        ->pluck('cuttings.berat_netto_cutting')
                        ->sum();
                    if ($dataNotUVSorting && ! $dataNotUVCutting) {
                        $calcNotUV = $dataNotUVSorting;
                    } elseif ($dataNotUVSorting && $dataNotUVCutting) {
                        $calcNotUV = $dataNotUVSorting + $dataNotUVCutting;
                    } elseif (! $dataNotUVSorting && $dataNotUVCutting) {
                        $calcNotUV = $dataNotUVCutting;
                    } else {
                        $calcNotUV = 0;
                    }
                    $check = '<div class="custom-control custom-control-sm custom-checkbox">
                    <input class="checker custom-control-input form-control disabled" disabled="disabled" id="" name="check[]" type="checkbox">
                    <label class="custom-control-label" for=""></label>
                </div>
                ';
                    $productLists =
                        '
                    <b class="product-name" id="product-name-'.
                        $newKey.
                        '">'.
                        $dataNotUltravioletArray['produk_bahan_baku'].
                        '</b>
                ';
                    $totalWeights =
                        '
                    <input class="print-value" data-id="'.
                        $newKey.
                        '" data-idx="'.
                        $newKey.
                        '" data-status-sorting="'.
                        $dataNotUltravioletArray['status_sorting'].
                        '" hidden id="print-value" type="hidden">
                    <b class="total-weight" id="total-weight-'.
                        $newKey.
                        '">'.
                        $calcNotUV.
                        '</b> Kg
                ';
                    $statusUV = '
                    <span class="badge badge-circle badge-danger text-light">
                        UV
                    </span>
                ';
                    $save =
                        '
                    <button class="text-light not-ultraviolet-print btn btn-md btn-primary btn-block mb-3 text-right" data-id="'.
                        $newKey.
                        '" data-idx="'.
                        $newKey.
                        '" id="not-ultraviolet-print-button-'.
                        $newKey.
                        '">
                        <em class="icon ni ni-check"></em>
                    </button>
                ';
                    $reset =
                        '
                    <button class="text-light reset-selected-row btn btn-md btn-danger btn-block btn-disabled disabled mb-3 text-right" data-id="'.
                        $newKey.
                        '" data-idx="'.
                        $newKey.
                        '" disabled id="reset-row-'.
                        $newKey.
                        '">
                        <em class="icon ni ni-undo"></em>
                    </button>
                ';
                    $arrayDataNotUV[] = [
                        'check' => $check,
                        'number' => $newKey,
                        'product' => $productLists,
                        'total_weights' => $totalWeights,
                        'status' => $statusUV,
                        'save' => $save,
                        'reset' => $reset,
                        'code' => 1,
                    ];
                    $lastKeyNotUV = $newKey;
                }

                return json_encode($arrayDataNotUV);
            } else {
                return redirect()
                    ->back()
                    ->with('danger', 'Akses tidak diijinkan!');
            }
        } elseif ($this->role() == 'redirect') {
            return redirect()
                ->route('dashboard')
                ->with('warning', 'Anda tidak diperbolehkan masuk ke Produksi Harian!');
        } else {
            Auth::Logout();

            return redirect()
                ->route('auth-login')
                ->with('info', 'Akun Anda tidak diperbolehkan masuk kedalam sistem.');
        }
    }

    public function get_all_not_passed_ultraviolet(Request $request, $id, $idp, $idl)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $dataHistoryUltraviolet = DB::table('ultraviolets')
                    ->join('users as users1', 'users1.id', 'ultraviolets.created_by')
                    ->join('productions', 'productions.id', 'ultraviolets.id_production')
                    ->join('share_lines', 'share_lines.id', 'ultraviolets.id_share_line')
                    ->select('ultraviolets.no_bagian', 'ultraviolets.produk_bahan_baku', 'ultraviolets.total_berat', 'ultraviolets.status_final', 'ultraviolets.berat_bruto_ultraviolet', 'ultraviolets.berat_keranjang_ultraviolet', 'ultraviolets.berat_netto_ultraviolet', 'ultraviolets.susut_ultraviolet', 'ultraviolets.status', 'ultraviolets.status_sample', 'ultraviolets.status_sorting', 'ultraviolets.created_at')
                    ->where('ultraviolets.status_sorting', 1)
                    ->where('ultraviolets.status_ultraviolet', 0)
                    ->where('ultraviolets.status_final', 0)
                    ->where('ultraviolets.id_share_line', $id)
                    ->where('ultraviolets.id_production', $idp)
                    ->where('ultraviolets.id_label', $idl)
                    ->whereNotIn('ultraviolets.status_ultraviolet', [98, 99]);

                return Datatables::of($dataHistoryUltraviolet)
                    ->addIndexColumn()
                    ->addColumn('number', function ($row) {
                        return $row->no_bagian;
                    })
                    ->addColumn('product', function ($row) {
                        return '<b class="product-name" id="product-name-'.$row->no_bagian.'">'.$row->produk_bahan_baku.'</b>';
                    })
                    ->addColumn('total_berat', function ($row) {
                        return '
                    <input class="print-value" data-id="'.
                            $row->no_bagian.
                            '" data-idx="'.
                            $row->no_bagian.
                            '" data-status-sorting="'.
                            $row->status_sorting.
                            '" hidden id="print-value" type="hidden">
                    <b class="total-weight" id="not-passed-total-weight-'.
                            $row->no_bagian.
                            '">'.
                            $row->total_berat.
                            '</b> Kg';
                    })
                    ->addColumn('status_final', function ($row) {
                        return '<select class="select-status select-status-'.$row->no_bagian.' form-control form-control-lg" id="select-status-'.
                            $row->no_bagian.
                            '" name="status_final">
                        <option disabled>- Pilih Status -</option>
                        <option selected value="1">Lolos</option>
                        <option value="0">Tidak Lolos</option>
                    </select>';
                    })
                    ->addColumn('bruto', function ($row) {
                        return '<div class="form-group">
                        <input class="berat-bruto-ultraviolet input-control input-not-passed form-control form-control-lg form-control-outlined" data-id="'.
                            $row->no_bagian.
                            '" data-idx="'.
                            $row->no_bagian.
                            '" id="not-passed-berat-bruto-ultraviolet-'.
                            $row->no_bagian.
                            '" name="ultraviolet['.
                            $row->no_bagian.
                            '][berat_bruto_ultraviolet]" placeholder="0" type="number">
                    </div>';
                    })
                    ->addColumn('keranjang', function ($row) {
                        return '<div class="form-group">
                        <input class="berat-keranjang-ultraviolet input-control input-not-passed form-control form-control-lg form-control-outlined" data-id="'.
                            $row->no_bagian.
                            '" data-idx="'.
                            $row->no_bagian.
                            '" id="not-passed-berat-keranjang-ultraviolet-'.
                            $row->no_bagian.
                            '" name="ultraviolet['.
                            $row->no_bagian.
                            '][berat_keranjang_ultraviolet]" placeholder="0" type="number">
                    </div>';
                    })
                    ->addColumn('netto', function ($row) {
                        return '<div class="form-group">
                        <input class="berat-netto-ultraviolet input-control input-not-passed form-control form-control-lg form-control-outlined" data-id="'.
                            $row->no_bagian.
                            '" data-idx="'.
                            $row->no_bagian.
                            '" id="not-passed-berat-netto-ultraviolet-'.
                            $row->no_bagian.
                            '" name="ultraviolet['.
                            $row->no_bagian.
                            '][berat_netto_ultraviolet]" placeholder="0" readonly type="number" value="0">
                    </div>';
                    })
                    ->addColumn('percent', function ($row) {
                        return '0%';
                    })
                    ->addColumn('susut', function ($row) {
                        return '<div class="form-group">
                        <input class="susut-ultraviolet input-control input-not-passed form-control form-control-lg form-control-outlined" data-id="'.
                            $row->no_bagian.
                            '" data-idx="'.
                            $row->no_bagian.
                            '" id="not-passed-susut-ultraviolet-'.
                            $row->no_bagian.
                            '" name="ultraviolet['.
                            $row->no_bagian.
                            '][susut_ultraviolet]" placeholder="0" readonly type="number" value="0">
                    </div>';
                    })
                    ->addColumn('status', function ($row) {
                        if ($row->status_sample == '0') {
                            return '
                            <span class="badge badge-circle badge-danger text-light">
                                UV
                            </span>
                        ';
                        } else {
                            return '
                            <span class="badge badge-circle badge-success text-dark">
                                Sample
                            </span>
                        ';
                        }
                    })
                    ->addColumn('save', function ($row) {
                        return '<button class="text-light printed btn btn-md btn-primary btn-block mb-3 text-right" data-id="'.
                            $row->no_bagian.
                            '" data-idx="'.
                            $row->no_bagian.
                            '" id="not-passed-print-button-'.
                            $row->no_bagian.
                            '">
                        <em class="icon ni ni-check"></em>
                    </button>';
                    })
                    ->addColumn('reset', function ($row) {
                        return '<button class="text-light reset-selected-row btn btn-md btn-danger btn-block btn-disabled disabled mb-3 text-right" data-id="'.
                            $row->no_bagian.
                            '" data-idx="'.
                            $row->no_bagian.
                            '" disabled id="reset-row-'.
                            $row->no_bagian.
                            '">
                        <em class="icon ni ni-undo"></em>
                    </button>';
                    })
                    ->rawColumns(['number', 'product', 'total_berat', 'status_final', 'bruto', 'keranjang', 'netto', 'percent', 'susut', 'status', 'save', 'reset'])
                    ->escapeColumns([])
                    ->make();
            } else {
                return redirect()
                    ->back()
                    ->with('danger', 'Akses tidak diijinkan!');
            }
        } elseif ($this->role() == 'redirect') {
            return redirect()
                ->route('dashboard')
                ->with('warning', 'Anda tidak diperbolehkan masuk ke Produksi Harian!');
        } else {
            Auth::Logout();

            return redirect()
                ->route('auth-login')
                ->with('info', 'Akun Anda tidak diperbolehkan masuk kedalam sistem.');
        }
    }

    public function get_all_transfer_merging_ultraviolet(Request $request, $id, $idp, $idl)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $dataTransferUltraviolet = DB::table('ultraviolets')
                    ->join('users as users1', 'users1.id', 'ultraviolets.created_by')
                    ->join('productions', 'productions.id', 'ultraviolets.id_production')
                    ->join('share_lines', 'share_lines.id', 'ultraviolets.id_share_line')
                    //->join('ultraviolets as produk_awal', 'produk_awal.id', 'ultraviolets.produk_awal')
                    //->join('ultraviolets as produk_akhir', 'produk_akhir.id', 'ultraviolets.produk_akhir')
                    ->select(
                        'ultraviolets.id',
                        'ultraviolets.id_production',
                        'ultraviolets.id_label',
                        'ultraviolets.id_share_line',
                        'ultraviolets.no_bagian',
                        'ultraviolets.produk_bahan_baku',
                        'ultraviolets.total_berat',
                        'ultraviolets.status_final',
                        'ultraviolets.berat_bruto_ultraviolet',
                        'ultraviolets.berat_keranjang_ultraviolet',
                        'ultraviolets.berat_netto_ultraviolet',
                        'ultraviolets.susut_ultraviolet',
                        'ultraviolets.status',
                        'ultraviolets.status_ultraviolet',
                        'ultraviolets.status_sample',
                        'ultraviolets.status_sorting',
                        'ultraviolets.produk_awal',
                        'ultraviolets.produk_akhir',
                        'ultraviolets.metode',
                        'ultraviolets.created_at',
                        /* 'produk_awal.produk_bahan_baku',
                         'produk_akhir.produk_bahan_baku' */
                    )
                    ->where('ultraviolets.status_sorting', 1)
                    ->where('ultraviolets.status_final', 1)
                    ->whereIn('ultraviolets.status_ultraviolet', [98, 97])
                    ->where('ultraviolets.id_share_line', $id)
                    ->where('ultraviolets.id_production', $idp)
                    ->where('ultraviolets.id_label', $idl);

                return Datatables::of($dataTransferUltraviolet)
                    ->addIndexColumn()
                    ->addColumn('first_product', function ($row) {
                        $getProductUltraviolet = DB::table('ultraviolets')
                            ->where('ultraviolets.status_sorting', 1)
                            ->where('ultraviolets.status_ultraviolet', 0)
                            ->where('ultraviolets.status_final', 1)
                            ->where('ultraviolets.id_share_line', $row->id_share_line)
                            ->where('ultraviolets.id_production', $row->id_production)
                            ->where('ultraviolets.id_label', $row->id_label)
                            ->select('ultraviolets.*')
                            ->get();
                        $getSelectedProduct = DB::table('ultraviolets')
                            ->where('ultraviolets.id', $row->produk_awal)
                            ->where('ultraviolets.status_sorting', 1)
                            //->where('ultraviolets.status_ultraviolet',0)
                            //->where('ultraviolets.status_final',1)
                            ->where('ultraviolets.id_share_line', $row->id_share_line)
                            ->where('ultraviolets.id_production', $row->id_production)
                            ->where('ultraviolets.id_label', $row->id_label)
                            ->pluck('ultraviolets.produk_bahan_baku')
                            ->first();
                        if ($getSelectedProduct) {
                            $dataTransferUltraviolet['produk_awal'] = $getSelectedProduct;
                        } else {
                            $dataTransferUltraviolet['produk_awal'] = $row->produk_awal;
                        }
                        if ($getProductUltraviolet) {
                            $dataTransferUltraviolet['first_product'] = $getProductUltraviolet;
                        } else {
                            $dataTransferUltraviolet['first_product'] = 0;
                        }
                        $dataTransferUltraviolet['id'] = $row->id;
                        $dataTransferUltraviolet['status_ultraviolet'] = $row->status_ultraviolet;

                        return view('components.production.ultraviolet.transfer-merging.select-first-product', $dataTransferUltraviolet);
                    })
                    ->addColumn('total_weight', function ($row) {
                        $getSelectedTotalWeight = DB::table('ultraviolets')
                            ->where('ultraviolets.id', $row->produk_awal)
                            ->where('ultraviolets.status_sorting', 1)
                            //->where('ultraviolets.status_ultraviolet',0)
                            //->where('ultraviolets.status_final',1)
                            ->where('ultraviolets.id_share_line', $row->id_share_line)
                            ->where('ultraviolets.id_production', $row->id_production)
                            ->where('ultraviolets.id_label', $row->id_label)
                            ->pluck('ultraviolets.total_berat')
                            ->first();
                        if ($getSelectedTotalWeight) {
                            $dataTransferUltraviolet['total_weight'] = $getSelectedTotalWeight;
                        } else {
                            $dataTransferUltraviolet['total_weight'] = 0;
                        }
                        $dataTransferUltraviolet['id'] = $row->id;
                        $dataTransferUltraviolet['total_berat'] = $row->total_berat;
                        $dataTransferUltraviolet['berat_netto_ultraviolet'] = $row->berat_netto_ultraviolet;

                        return view('components.production.ultraviolet.transfer-merging.total-weight', $dataTransferUltraviolet);
                    })
                    ->addColumn('calc_action', function ($row) {
                        $dataTransferUltraviolet['metode'] = $row->metode;

                        return view('components.production.ultraviolet.transfer-merging.select-action', $dataTransferUltraviolet);
                    })
                    ->addColumn('last_product', function ($row) {
                        $getProductUltraviolet = DB::table('ultraviolets')
                            ->where('ultraviolets.status_sorting', 1)
                            ->where('ultraviolets.status_ultraviolet', 0)
                            ->where('ultraviolets.status_final', 1)
                            ->where('ultraviolets.id_share_line', $row->id_share_line)
                            ->where('ultraviolets.id_production', $row->id_production)
                            ->where('ultraviolets.id_label', $row->id_label)
                            ->select('ultraviolets.*')
                            ->get();
                        $getSelectedProduct = DB::table('ultraviolets')
                            ->where('ultraviolets.id', $row->produk_akhir)
                            ->where('ultraviolets.status_sorting', 1)
                            //->where('ultraviolets.status_ultraviolet',0)
                            //->where('ultraviolets.status_final',1)
                            ->where('ultraviolets.id_share_line', $row->id_share_line)
                            ->where('ultraviolets.id_production', $row->id_production)
                            ->where('ultraviolets.id_label', $row->id_label)
                            ->pluck('ultraviolets.produk_bahan_baku')
                            ->first();
                        if ($getSelectedProduct) {
                            $dataTransferUltraviolet['produk_akhir'] = $getSelectedProduct;
                        } else {
                            $dataTransferUltraviolet['produk_akhir'] = $row->produk_akhir;
                        }
                        if ($getProductUltraviolet) {
                            $dataTransferUltraviolet['last_product'] = $getProductUltraviolet;
                        } else {
                            $dataTransferUltraviolet['last_product'] = 0;
                        }
                        $dataTransferUltraviolet['id'] = $row->id;
                        $dataTransferUltraviolet['status_ultraviolet'] = $row->status_ultraviolet;

                        return view('components.production.ultraviolet.transfer-merging.select-last-product', $dataTransferUltraviolet);
                    })
                    ->addColumn('fetch_weight', function ($row) {
                        $dataTransferUltraviolet['id'] = $row->id;
                        $dataTransferUltraviolet['berat_bruto_ultraviolet'] = $row->berat_bruto_ultraviolet;

                        return view('components.production.ultraviolet.transfer-merging.fetch-weight', $dataTransferUltraviolet);
                    })
                    ->addColumn('cart', function ($row) {
                        $dataTransferUltraviolet['id'] = $row->id;
                        $dataTransferUltraviolet['berat_keranjang_ultraviolet'] = $row->berat_keranjang_ultraviolet;

                        return view('components.production.ultraviolet.transfer-merging.cart', $dataTransferUltraviolet);
                    })
                    ->addColumn('netto', function ($row) {
                        $dataTransferUltraviolet['id'] = $row->id;
                        $dataTransferUltraviolet['berat_netto_ultraviolet'] = $row->berat_netto_ultraviolet;

                        return view('components.production.ultraviolet.transfer-merging.netto', $dataTransferUltraviolet);
                    })
                    ->addColumn('shrink', function ($row) {
                        $dataTransferUltraviolet['id'] = $row->id;
                        $dataTransferUltraviolet['susut_ultraviolet'] = $row->susut_ultraviolet;

                        return view('components.production.ultraviolet.transfer-merging.shrink', $dataTransferUltraviolet);
                    })
                    ->addColumn('action', function ($row) {
                        $getSelectedProduct = DB::table('ultraviolets')
                            ->where('ultraviolets.id', $row->produk_awal)
                            ->orWhere('ultraviolets.id', $row->produk_akhir)
                            ->where('ultraviolets.status_sorting', 1)
                            //->where('ultraviolets.status_ultraviolet',0)
                            //->where('ultraviolets.status_final',1)
                            ->where('ultraviolets.id_share_line', $row->id_share_line)
                            ->where('ultraviolets.id_production', $row->id_production)
                            ->where('ultraviolets.id_label', $row->id_label)
                            ->pluck('ultraviolets.produk_bahan_baku')
                            ->first();
                        if ($getSelectedProduct) {
                            $dataTransferUltraviolet['check_product'] = 1;
                        } else {
                            $dataTransferUltraviolet['check_product'] = 0;
                        }
                        $dataTransferUltraviolet['id'] = $row->id;
                        $dataTransferUltraviolet['berat_netto_ultraviolet'] = $row->berat_netto_ultraviolet;
                        $dataTransferUltraviolet['status_ultraviolet'] = $row->status_ultraviolet;

                        return view('components.production.ultraviolet.transfer-merging.button-action', $dataTransferUltraviolet);
                    })
                    ->rawColumns(['first_product', 'total_weight', 'calc_action', 'last_product', 'fetch_weight', 'cart', 'netto', 'shrink', /* 'status','save','reset' */ 'action'])
                    ->escapeColumns([])
                    ->make();
            } else {
                return redirect()
                    ->back()
                    ->with('danger', 'Akses tidak diijinkan!');
            }
        } elseif ($this->role() == 'redirect') {
            return redirect()
                ->route('dashboard')
                ->with('warning', 'Anda tidak diperbolehkan masuk ke Produksi Harian!');
        } else {
            Auth::Logout();

            return redirect()
                ->route('auth-login')
                ->with('info', 'Akun Anda tidak diperbolehkan masuk kedalam sistem.');
        }
    }

    public function add_transfer_merging_ultraviolet(Request $request, $id, $idp, $idl /* ,$sid */)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $pluck_number_ultraviolet = DB::table('ultraviolets')
                    ->where('status_ultraviolet', 98)
                    ->where('id_share_line', $id)
                    ->where('id_production', $idp)
                    ->where('id_label', $idl)
                    //->where('no_bagian',$sid)
                    ->latest('no_bagian')
                    ->pluck('no_bagian')
                    ->first();
                if ($pluck_number_ultraviolet) {
                    $sid = $pluck_number_ultraviolet + 1;
                } else {
                    $sid = 1;
                }
                $ultraviolet_add = DB::table('ultraviolets')->insert([
                    'id_share_line' => $id,
                    'id_production' => $idp,
                    'id_label' => $idl,
                    'no_bagian' => $sid,
                    'produk_bahan_baku' => 'Add Transfer Merging',
                    'berat_bruto_ultraviolet' => 0,
                    'berat_keranjang_ultraviolet' => 0,
                    'berat_netto_ultraviolet' => 0,
                    'susut_ultraviolet' => 0,
                    'status_sorting' => 1,
                    'status_final' => 1,
                    'total_berat' => 0,
                    'status' => 0,
                    'status_ultraviolet' => 98,
                    'status_sample' => 0,
                    'created_by' => Auth::user()->id,
                    'created_at' => Carbon::now(),
                    'updated_by' => Auth::user()->id,
                    'updated_at' => Carbon::now(),
                ]);
                if ($ultraviolet_add) {
                    DB::table('histories')->insert([
                        'name_history' => 'Add Transfer Finish Ultraviolet',
                        'content_history' => 'Tambah Penggabungan Finish Ultraviolet - '.$sid,
                        'alert_history' => 'success',
                        'action_history' => 'plus',
                        'status' => 1,
                        'created_by' => Auth::user()->id,
                        'created_at' => Carbon::now(),
                        'updated_by' => Auth::user()->id,
                        'updated_at' => Carbon::now(),
                    ]);

                    return json_encode(['code' => 1, 'message' => 'Tambah Penggabungan Finish Ultraviolet - '.$sid.' Berhasil.']);
                } else {
                    return json_encode(['code' => 0, 'message' => 'Tambah Penggabungan Finish Ultraviolet - '.$sid.' Gagal.']);
                }
            } else {
                return redirect()
                    ->back()
                    ->with('danger', 'Akses tidak diijinkan!');
            }
        } elseif ($this->role() == 'redirect') {
            return redirect()
                ->route('dashboard')
                ->with('warning', 'Anda tidak diperbolehkan masuk ke Produksi Harian!');
        } else {
            Auth::Logout();

            return redirect()
                ->route('auth-login')
                ->with('info', 'Akun Anda tidak diperbolehkan masuk kedalam sistem.');
        }
    }

    public function update_transfer_merging_ultraviolet(Request $request, $id, $idp, $idl, $sid)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $requestFirstProduct = $request['first_product'];
                $requestLastProduct = $request['last_product'];
                $requestFetchWeight = $request['fetch_weight'];
                $requestMethod = $request['method'];
                $requestCart = $request['cart'];
                $requestNetto = $request['netto'];
                $requestShrink = $request['shrink'];
                if ($requestMethod == 'plus') {
                    $newRequestMethod = 1;
                } elseif ($requestMethod == 'minus') {
                    $newRequestMethod = 2;
                }
                if ($requestFirstProduct == '' || $requestLastProduct == '' || $requestFetchWeight == '' || $requestMethod == '' || $requestCart == '' || $requestNetto == '' || $requestShrink == '') {
                    return json_encode(['code' => 0, 'message' => 'Data tidak boleh kosong']);
                } else {
                    $ultraviolet_update = DB::table('ultraviolets')
                        ->where('ultraviolets.id', $sid)
                        ->where('ultraviolets.status_sorting', 1)
                        ->where('ultraviolets.status_ultraviolet', 98)
                        ->where('ultraviolets.status_final', 1)
                        ->where('ultraviolets.id_share_line', $id)
                        ->where('ultraviolets.id_production', $idp)
                        ->where('ultraviolets.id_label', $idl)
                        ->update([
                            'produk_bahan_baku' => 'Transfer Merging',
                            'berat_bruto_ultraviolet' => $requestFetchWeight,
                            'berat_keranjang_ultraviolet' => $requestCart,
                            'berat_netto_ultraviolet' => $requestNetto,
                            'susut_ultraviolet' => $requestShrink,
                            'produk_awal' => $requestFirstProduct,
                            'produk_akhir' => $requestLastProduct,
                            'metode' => $newRequestMethod,
                            'status_sorting' => 1,
                            'status_final' => 1,
                            'total_berat' => $requestNetto,
                            'status' => 0,
                            'status_ultraviolet' => 98,
                            'status_sample' => 0,
                            'updated_by' => Auth::user()->id,
                            'updated_at' => Carbon::now(),
                        ]);
                    if ($ultraviolet_update) {
                        DB::table('histories')->insert([
                            'name_history' => 'Update Transfer Finish Ultraviolet',
                            'content_history' => 'Update Penggabungan Finish Ultraviolet - '.$sid,
                            'alert_history' => 'success',
                            'action_history' => 'plus',
                            'status' => 1,
                            'created_by' => Auth::user()->id,
                            'created_at' => Carbon::now(),
                            'updated_by' => Auth::user()->id,
                            'updated_at' => Carbon::now(),
                        ]);

                        return json_encode(['code' => 1, 'message' => 'Update Penggabungan Finish Ultraviolet - '.$sid.' Berhasil.']);
                    } else {
                        return json_encode(['code' => 0, 'message' => 'Update Penggabungan Finish Ultraviolet - '.$sid.' Gagal.']);
                    }
                }
            } else {
                return redirect()
                    ->back()
                    ->with('danger', 'Akses tidak diijinkan!');
            }
        } elseif ($this->role() == 'redirect') {
            return redirect()
                ->route('dashboard')
                ->with('warning', 'Anda tidak diperbolehkan masuk ke Produksi Harian!');
        } else {
            Auth::Logout();

            return redirect()
                ->route('auth-login')
                ->with('info', 'Akun Anda tidak diperbolehkan masuk kedalam sistem.');
        }
    }

    public function done_transfer_merging_ultraviolet(Request $request, $id, $idp, $idl, $sid)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $getDataTransferMerging = DB::table('ultraviolets')
                    ->where('ultraviolets.id', $sid)
                    ->where('ultraviolets.status_sorting', 1)
                    ->where('ultraviolets.status_ultraviolet', 98)
                    ->where('ultraviolets.status_final', 1)
                    ->where('ultraviolets.id_share_line', $id)
                    ->where('ultraviolets.id_production', $idp)
                    ->where('ultraviolets.id_label', $idl)
                    ->select('ultraviolets.*')
                    ->first();
                if ($getDataTransferMerging) {
                    $getDataFirstProduct = DB::table('ultraviolets')
                        ->where('ultraviolets.id', $getDataTransferMerging->produk_awal)
                        ->where('ultraviolets.status_sorting', 1)
                        ->where('ultraviolets.status_final', 1)
                        ->where('ultraviolets.id_share_line', $id)
                        ->where('ultraviolets.id_production', $idp)
                        ->where('ultraviolets.id_label', $idl)
                        ->select('ultraviolets.*')
                        ->first();
                    $getDataLastProduct = DB::table('ultraviolets')
                        ->where('ultraviolets.id', $getDataTransferMerging->produk_akhir)
                        ->where('ultraviolets.status_sorting', 1)
                        ->where('ultraviolets.status_final', 1)
                        ->where('ultraviolets.id_share_line', $id)
                        ->where('ultraviolets.id_production', $idp)
                        ->where('ultraviolets.id_label', $idl)
                        ->select('ultraviolets.*')
                        ->first();
                    if ($getDataTransferMerging->metode == 1) {
                        $calcLastProduct = $getDataLastProduct->total_berat - $getDataTransferMerging->susut_ultraviolet;
                    } elseif ($getDataTransferMerging->metode == 2) {
                        $calcLastProduct = $getDataLastProduct->total_berat + $getDataTransferMerging->susut_ultraviolet;
                    }
                    $disabledFirstProduct = DB::table('ultraviolets')
                        ->where('ultraviolets.id', $getDataTransferMerging->produk_awal)
                        ->where('ultraviolets.status_sorting', 1)
                        ->where('ultraviolets.status_final', 1)
                        ->where('ultraviolets.id_share_line', $id)
                        ->where('ultraviolets.id_production', $idp)
                        ->where('ultraviolets.id_label', $idl)
                        ->update([
                            'status_ultraviolet' => 99,
                            'updated_by' => Auth::user()->id,
                            'updated_at' => Carbon::now(),
                        ]);
                    $disabledLastProduct = DB::table('ultraviolets')
                        ->where('ultraviolets.id', $getDataTransferMerging->produk_akhir)
                        ->where('ultraviolets.status_sorting', 1)
                        ->where('ultraviolets.status_final', 1)
                        ->where('ultraviolets.id_share_line', $id)
                        ->where('ultraviolets.id_production', $idp)
                        ->where('ultraviolets.id_label', $idl)
                        ->update([
                            'status_ultraviolet' => 99,
                            'updated_by' => Auth::user()->id,
                            'updated_at' => Carbon::now(),
                        ]);
                    $disabledMushroomFirstProduct = DB::table('ultraviolets')
                        ->where('ultraviolets.produk_bahan_baku', 'Jamur UV '.$getDataFirstProduct->produk_bahan_baku)
                        ->where('ultraviolets.status_sorting', 0)
                        ->where('ultraviolets.status_final', 0)
                        ->where('ultraviolets.id_share_line', $id)
                        ->where('ultraviolets.id_production', $idp)
                        ->where('ultraviolets.id_label', $idl)
                        ->update([
                            'status_ultraviolet' => 99,
                            'updated_by' => Auth::user()->id,
                            'updated_at' => Carbon::now(),
                        ]);
                    $disabledMushroomLastProduct = DB::table('ultraviolets')
                        ->where('ultraviolets.produk_bahan_baku', 'Jamur UV '.$getDataLastProduct->produk_bahan_baku)
                        ->where('ultraviolets.status_sorting', 0)
                        ->where('ultraviolets.status_final', 0)
                        ->where('ultraviolets.id_share_line', $id)
                        ->where('ultraviolets.id_production', $idp)
                        ->where('ultraviolets.id_label', $idl)
                        ->update([
                            'status_ultraviolet' => 99,
                            'updated_by' => Auth::user()->id,
                            'updated_at' => Carbon::now(),
                        ]);
                    $addFirstUltraviolet = DB::table('ultraviolets')->insert([
                        'id_share_line' => $id,
                        'id_production' => $idp,
                        'id_label' => $idl,
                        'no_bagian' => $getDataFirstProduct->no_bagian,
                        'produk_bahan_baku' => $getDataFirstProduct->produk_bahan_baku,
                        'berat_bruto_ultraviolet' => 0,
                        'berat_keranjang_ultraviolet' => 0,
                        'berat_netto_ultraviolet' => 0,
                        'susut_ultraviolet' => 0,
                        'status_sorting' => 1,
                        'status_final' => 1,
                        'total_berat' => $getDataTransferMerging->berat_netto_ultraviolet,
                        'status' => 0,
                        'status_ultraviolet' => 96,
                        'status_sample' => 0,
                        'created_by' => Auth::user()->id,
                        'created_at' => Carbon::now(),
                        'updated_by' => Auth::user()->id,
                        'updated_at' => Carbon::now(),
                    ]);
                    $addLastUltraviolet = DB::table('ultraviolets')->insert([
                        'id_share_line' => $id,
                        'id_production' => $idp,
                        'id_label' => $idl,
                        'no_bagian' => $getDataLastProduct->no_bagian,
                        'produk_bahan_baku' => $getDataLastProduct->produk_bahan_baku,
                        'berat_bruto_ultraviolet' => 0,
                        'berat_keranjang_ultraviolet' => 0,
                        'berat_netto_ultraviolet' => 0,
                        'susut_ultraviolet' => 0,
                        'status_sorting' => 1,
                        'status_final' => 1,
                        'total_berat' => $calcLastProduct,
                        'status' => 0,
                        'status_ultraviolet' => 96,
                        'status_sample' => 0,
                        'created_by' => Auth::user()->id,
                        'created_at' => Carbon::now(),
                        'updated_by' => Auth::user()->id,
                        'updated_at' => Carbon::now(),
                    ]);
                    DB::table('histories')->insert([
                        'name_history' => 'Update Finish Ultraviolet',
                        'content_history' => 'Update Finish Ultraviolet - '.$sid,
                        'alert_history' => 'warning',
                        'action_history' => 'edit',
                        'status' => 1,
                        'created_by' => Auth::user()->id,
                        'created_at' => Carbon::now(),
                        'updated_by' => Auth::user()->id,
                        'updated_at' => Carbon::now(),
                    ]);
                    $ultraviolet_update = DB::table('ultraviolets')
                        ->where('ultraviolets.id', $sid)
                        ->where('ultraviolets.status_sorting', 1)
                        ->where('ultraviolets.status_ultraviolet', 98)
                        ->where('ultraviolets.status_final', 1)
                        ->where('ultraviolets.id_share_line', $id)
                        ->where('ultraviolets.id_production', $idp)
                        ->where('ultraviolets.id_label', $idl)
                        ->update([
                            'status_ultraviolet' => 97,
                            'updated_by' => Auth::user()->id,
                            'updated_at' => Carbon::now(),
                        ]);
                    if ($ultraviolet_update) {
                        DB::table('histories')->insert([
                            'name_history' => 'Update Transfer Finish Ultraviolet',
                            'content_history' => 'Update Penggabungan Finish Ultraviolet - '.$sid,
                            'alert_history' => 'success',
                            'action_history' => 'plus',
                            'status' => 1,
                            'created_by' => Auth::user()->id,
                            'created_at' => Carbon::now(),
                            'updated_by' => Auth::user()->id,
                            'updated_at' => Carbon::now(),
                        ]);

                        return json_encode(['code' => 1, 'message' => 'Update Penggabungan Finish Ultraviolet - '.$sid.' Berhasil.']);
                    } else {
                        return json_encode(['code' => 0, 'message' => 'Update Penggabungan Finish Ultraviolet - '.$sid.' Gagal.']);
                    }
                }
            } else {
                return redirect()
                    ->back()
                    ->with('danger', 'Akses tidak diijinkan!');
            }
        } elseif ($this->role() == 'redirect') {
            return redirect()
                ->route('dashboard')
                ->with('warning', 'Anda tidak diperbolehkan masuk ke Produksi Harian!');
        } else {
            Auth::Logout();

            return redirect()
                ->route('auth-login')
                ->with('info', 'Akun Anda tidak diperbolehkan masuk kedalam sistem.');
        }
    }

    public function destroy_transfer_merging_ultraviolet(Request $request, $id, $idp, $idl, $sid)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $deleteUV = DB::table('ultraviolets')
                    ->where('ultraviolets.id_share_line', $id)
                    ->where('ultraviolets.id_production', $idp)
                    ->where('ultraviolets.id_label', $idl)
                    ->where('ultraviolets.id', $sid)
                    ->delete();
                if ($deleteUV) {
                    DB::table('histories')->insert([
                        'name_history' => 'Delete Transfer Ultraviolet',
                        'content_history' => 'Delete Penggabungan Gabung Ultraviolet - '.$sid,
                        'alert_history' => 'danger',
                        'action_history' => 'trash',
                        'status' => 1,
                        'created_by' => Auth::user()->id,
                        'created_at' => Carbon::now(),
                        'updated_by' => Auth::user()->id,
                        'updated_at' => Carbon::now(),
                    ]);

                    return json_encode(['code' => 1, 'message' => 'Hapus Penggabungan Ultraviolet berhasil. Label. : '.$sid]);
                } else {
                    return json_encode(['code' => 0, 'message' => 'Penggabungan Ultraviolet gagal dihapus, mohon coba sekali lagi.']);
                }
            } else {
                return redirect()
                    ->back()
                    ->with('danger', 'Akses tidak diijinkan!');
            }
        } elseif ($this->role() == 'redirect') {
            return redirect()
                ->route('dashboard')
                ->with('warning', 'Anda tidak diperbolehkan masuk ke Produksi Harian!');
        } else {
            Auth::Logout();

            return redirect()
                ->route('auth-login')
                ->with('info', 'Akun Anda tidak diperbolehkan masuk kedalam sistem.');
        }
    }

    public function delete_transfer_merging_ultraviolet(Request $request, $id, $idp, $idl, $sid)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $pluck_label = DB::table('labels')
                    ->where('labels.id', $idl)
                    ->pluck('labels.label')
                    ->first();
                $pluckFirstProduct = DB::table('ultraviolets')
                    ->where('ultraviolets.id_share_line', $id)
                    ->where('ultraviolets.id_production', $idp)
                    ->where('ultraviolets.id_label', $idl)
                    ->where('ultraviolets.id', $sid)
                    ->pluck('ultraviolets.produk_awal')
                    ->first();
                $getFirstProduct = DB::table('ultraviolets')
                    ->where('ultraviolets.id_share_line', $id)
                    ->where('ultraviolets.id_production', $idp)
                    ->where('ultraviolets.id_label', $idl)
                    ->where('ultraviolets.id', $pluckFirstProduct)
                    ->pluck('ultraviolets.produk_bahan_baku')
                    ->first();
                $pluckLastProduct = DB::table('ultraviolets')
                    ->where('ultraviolets.id_share_line', $id)
                    ->where('ultraviolets.id_production', $idp)
                    ->where('ultraviolets.id_label', $idl)
                    ->where('ultraviolets.id', $sid)
                    ->pluck('ultraviolets.produk_akhir')
                    ->first();
                $getLastProduct = DB::table('ultraviolets')
                    ->where('ultraviolets.id_share_line', $id)
                    ->where('ultraviolets.id_production', $idp)
                    ->where('ultraviolets.id_label', $idl)
                    ->where('ultraviolets.id', $pluckLastProduct)
                    ->pluck('ultraviolets.produk_bahan_baku')
                    ->first();
                $firstPluckUltraviolet = DB::table('ultraviolets')
                    ->where('ultraviolets.id', $pluckFirstProduct)
                    ->where('ultraviolets.id_share_line', $id)
                    ->where('ultraviolets.id_production', $idp)
                    ->where('ultraviolets.id_label', $idl)
                    ->where('ultraviolets.produk_bahan_baku', $getFirstProduct)
                    ->pluck('ultraviolets.status_sorting')
                    ->first();
                $firstPluckUltraviolet_2 = DB::table('ultraviolets')
                    ->where('ultraviolets.id', $pluckFirstProduct)
                    ->where('ultraviolets.id_share_line', $id)
                    ->where('ultraviolets.id_production', $idp)
                    ->where('ultraviolets.id_label', $idl)
                    ->where('ultraviolets.produk_bahan_baku', 'LIKE', '%Jamur Uv%')
                    ->pluck('ultraviolets.produk_bahan_baku')
                    ->first();
                $lastPluckUltraviolet = DB::table('ultraviolets')
                    ->where('ultraviolets.id', $pluckFirstProduct)
                    ->where('ultraviolets.id_share_line', $id)
                    ->where('ultraviolets.id_production', $idp)
                    ->where('ultraviolets.id_label', $idl)
                    ->where('ultraviolets.produk_bahan_baku', $getFirstProduct)
                    ->pluck('ultraviolets.status_sorting')
                    ->first();
                $lastPluckUltraviolet2 = DB::table('ultraviolets')
                    ->where('ultraviolets.id', $pluckFirstProduct)
                    ->where('ultraviolets.id_share_line', $id)
                    ->where('ultraviolets.id_production', $idp)
                    ->where('ultraviolets.id_label', $idl)
                    ->where('ultraviolets.produk_bahan_baku', 'LIKE', '%Jamur Uv%')
                    ->pluck('ultraviolets.produk_bahan_baku')
                    ->first();
                if (($firstPluckUltraviolet == 1 || ($firstPluckUltraviolet == 0 && $firstPluckUltraviolet_2 == $zid)) && ($lastPluckUltraviolet == 1 || ($lastPluckUltraviolet == 0 && $lastPluckUltraviolet2 == $zid))) {
                    $firstUpdateSorting = DB::table('sortings')
                        ->where('sortings.id_share_line', $id)
                        ->where('sortings.id_production', $idp)
                        ->where('sortings.id_label', $idl)
                        ->where('sortings.produk_bahan_baku', $getFirstProduct)
                        ->where('sortings.status_sorting', $firstPluckUltraviolet)
                        ->whereNot('sortings.status', 1)
                        ->update([
                            'status' => 0,
                            'updated_by' => Auth::user()->id,
                            'updated_at' => Carbon::now(),
                        ]);
                    $firstCheckDataTracing = DB::table('cuttings')
                        ->where('cuttings.id_share_line', $id)
                        ->where('cuttings.id_production', $idp)
                        ->where('cuttings.id_label', $idl)
                        ->where('cuttings.produk_bahan_baku', $getFirstProduct)
                        ->where('cuttings.status_sorting', $firstPluckUltraviolet)
                        ->whereNotIn('cuttings.status', [2, 5, 6])
                        ->whereNot('cuttings.finish_tracing', null)
                        ->whereNot('cuttings.reject_tracing', null)
                        ->pluck('cuttings.produk_bahan_baku')
                        ->first();
                    $firstCheckDataMushroomCutting = DB::table('cuttings')
                        ->where('cuttings.id_share_line', $id)
                        ->where('cuttings.id_production', $idp)
                        ->where('cuttings.id_label', $idl)
                        ->where('cuttings.produk_bahan_baku', $getFirstProduct)
                        ->where('cuttings.status_sorting', $firstPluckUltraviolet)
                        ->where('cuttings.finish_tracing', null)
                        ->where('cuttings.reject_tracing', null)
                        ->whereNotIn('cuttings.status', [2, 4, 5])
                        ->pluck('cuttings.produk_bahan_baku')
                        ->first();
                    $lastUpdateSorting = DB::table('sortings')
                        ->where('sortings.id_share_line', $id)
                        ->where('sortings.id_production', $idp)
                        ->where('sortings.id_label', $idl)
                        ->where('sortings.produk_bahan_baku', $getLastProduct)
                        ->where('sortings.status_sorting', $lastPluckUltraviolet)
                        ->whereNot('sortings.status', 1)
                        ->update([
                            'status' => 0,
                            'updated_by' => Auth::user()->id,
                            'updated_at' => Carbon::now(),
                        ]);
                    $lastCheckDataTracing = DB::table('cuttings')
                        ->where('cuttings.id_share_line', $id)
                        ->where('cuttings.id_production', $idp)
                        ->where('cuttings.id_label', $idl)
                        ->where('cuttings.produk_bahan_baku', $getLastProduct)
                        ->where('cuttings.status_sorting', $lastPluckUltraviolet)
                        ->whereNotIn('cuttings.status', [2, 5, 6])
                        ->whereNot('cuttings.finish_tracing', null)
                        ->whereNot('cuttings.reject_tracing', null)
                        ->pluck('cuttings.produk_bahan_baku')
                        ->first();
                    $lastCheckDataMushroomCutting = DB::table('cuttings')
                        ->where('cuttings.id_share_line', $id)
                        ->where('cuttings.id_production', $idp)
                        ->where('cuttings.id_label', $idl)
                        ->where('cuttings.produk_bahan_baku', $getLastProduct)
                        ->where('cuttings.status_sorting', $lastPluckUltraviolet)
                        ->where('cuttings.finish_tracing', null)
                        ->where('cuttings.reject_tracing', null)
                        ->whereNotIn('cuttings.status', [2, 4, 5])
                        ->pluck('cuttings.produk_bahan_baku')
                        ->first();
                    if ($firstCheckDataTracing && $lastCheckDataTracing) {
                        $firstUpdateCutting = DB::table('cuttings')
                            ->where('cuttings.id_share_line', $id)
                            ->where('cuttings.id_production', $idp)
                            ->where('cuttings.id_label', $idl)
                            ->where('cuttings.produk_bahan_baku', $getFirstProduct)
                            ->where('cuttings.status_sorting', $firstPluckUltraviolet)
                            ->whereNotIn('cuttings.status', [2, 5, 6])
                            ->update([
                                'status' => 4,
                                'updated_by' => Auth::user()->id,
                                'updated_at' => Carbon::now(),
                            ]);
                        $lastUpdateCutting = DB::table('cuttings')
                            ->where('cuttings.id_share_line', $id)
                            ->where('cuttings.id_production', $idp)
                            ->where('cuttings.id_label', $idl)
                            ->where('cuttings.produk_bahan_baku', $getLastProduct)
                            ->where('cuttings.status_sorting', $lastPluckUltraviolet)
                            ->whereNotIn('cuttings.status', [2, 5, 6])
                            ->update([
                                'status' => 4,
                                'updated_by' => Auth::user()->id,
                                'updated_at' => Carbon::now(),
                            ]);
                    } elseif ($firstCheckDataMushroomCutting && $lastCheckDataMushroomCutting) {
                        $firstUpdateCutting = DB::table('cuttings')
                            ->where('cuttings.id_share_line', $id)
                            ->where('cuttings.id_production', $idp)
                            ->where('cuttings.id_label', $idl)
                            ->where('cuttings.produk_bahan_baku', $getFirstProduct)
                            ->where('cuttings.status_sorting', $firstPluckUltraviolet)
                            ->where('cuttings.finish_tracing', null)
                            ->where('cuttings.reject_tracing', null)
                            ->whereNotIn('cuttings.status', [1, 2, 4, 5])
                            ->update([
                                'status' => 6,
                                'updated_by' => Auth::user()->id,
                                'updated_at' => Carbon::now(),
                            ]);
                        $lastUpdateCutting = DB::table('cuttings')
                            ->where('cuttings.id_share_line', $id)
                            ->where('cuttings.id_production', $idp)
                            ->where('cuttings.id_label', $idl)
                            ->where('cuttings.produk_bahan_baku', $getLastProduct)
                            ->where('cuttings.status_sorting', $lastPluckUltraviolet)
                            ->where('cuttings.finish_tracing', null)
                            ->where('cuttings.reject_tracing', null)
                            ->whereNotIn('cuttings.status', [1, 2, 4, 5])
                            ->update([
                                'status' => 6,
                                'updated_by' => Auth::user()->id,
                                'updated_at' => Carbon::now(),
                            ]);
                    } else {
                        $firstUpdateCutting = DB::table('cuttings')
                            ->where('cuttings.id_share_line', $id)
                            ->where('cuttings.id_production', $idp)
                            ->where('cuttings.id_label', $idl)
                            ->where('cuttings.produk_bahan_baku', $getFirstProduct)
                            ->where('cuttings.status_sorting', $firstPluckUltraviolet)
                            ->whereNotIn('cuttings.status', [2, 4, 5, 6])
                            ->update([
                                'status' => 1,
                                'updated_by' => Auth::user()->id,
                                'updated_at' => Carbon::now(),
                            ]);
                        $lastUpdateCutting = DB::table('cuttings')
                            ->where('cuttings.id_share_line', $id)
                            ->where('cuttings.id_production', $idp)
                            ->where('cuttings.id_label', $idl)
                            ->where('cuttings.produk_bahan_baku', $getLastProduct)
                            ->where('cuttings.status_sorting', $lastPluckUltraviolet)
                            ->whereNotIn('cuttings.status', [2, 4, 5, 6])
                            ->update([
                                'status' => 1,
                                'updated_by' => Auth::user()->id,
                                'updated_at' => Carbon::now(),
                            ]);
                    }
                    if ($firstUpdateSorting && $lastUpdateSorting) {
                        $historyUpdateSorting = DB::table('histories')->insert([
                            'name_history' => 'Update Sorting',
                            'content_history' => 'Update Sortir - '.$pluck_label.' - '.$sid,
                            'alert_history' => 'warning',
                            'action_history' => 'edit',
                            'status' => 1,
                            'created_by' => Auth::user()->id,
                            'created_at' => Carbon::now(),
                            'updated_by' => Auth::user()->id,
                            'updated_at' => Carbon::now(),
                        ]);
                    } elseif ($firstUpdateCutting && $lastUpdateCutting) {
                        $historyUpdateCutting = DB::table('histories')->insert([
                            'name_history' => 'Update Cutting',
                            'content_history' => 'Update Cutting - '.$pluck_label.' - '.$sid,
                            'alert_history' => 'warning',
                            'action_history' => 'edit',
                            'status' => 1,
                            'created_by' => Auth::user()->id,
                            'created_at' => Carbon::now(),
                            'updated_by' => Auth::user()->id,
                            'updated_at' => Carbon::now(),
                        ]);
                    }
                }
                $deleteFirstProduct = DB::table('ultraviolets')
                    ->where('ultraviolets.id_share_line', $id)
                    ->where('ultraviolets.id_production', $idp)
                    ->where('ultraviolets.id_label', $idl)
                    ->where('ultraviolets.produk_bahan_baku', $getFirstProduct)
                    ->delete();
                $deleteRejectFirstUV = DB::table('ultraviolets')
                    ->where('ultraviolets.id_share_line', $id)
                    ->where('ultraviolets.id_production', $idp)
                    ->where('ultraviolets.id_label', $idl)
                    ->where('ultraviolets.produk_bahan_baku', 'Jamur UV '.$getFirstProduct)
                    ->delete();
                $deleteLastProduct = DB::table('ultraviolets')
                    ->where('ultraviolets.id_share_line', $id)
                    ->where('ultraviolets.id_production', $idp)
                    ->where('ultraviolets.id_label', $idl)
                    ->where('ultraviolets.produk_bahan_baku', $getLastProduct)
                    ->delete();
                $deleteRejectLastUV = DB::table('ultraviolets')
                    ->where('ultraviolets.id_share_line', $id)
                    ->where('ultraviolets.id_production', $idp)
                    ->where('ultraviolets.id_label', $idl)
                    ->where('ultraviolets.produk_bahan_baku', 'Jamur UV '.$getLastProduct)
                    ->delete();
                $deleteUV = DB::table('ultraviolets')
                    ->where('ultraviolets.id_share_line', $id)
                    ->where('ultraviolets.id_production', $idp)
                    ->where('ultraviolets.id_label', $idl)
                    ->where('ultraviolets.id', $sid)
                    ->delete();
                if ($deleteUV) {
                    DB::table('histories')->insert([
                        'name_history' => 'Delete Transfer Ultraviolet',
                        'content_history' => 'Delete Penggabungan Gabung Ultraviolet - '.$sid,
                        'alert_history' => 'danger',
                        'action_history' => 'trash',
                        'status' => 1,
                        'created_by' => Auth::user()->id,
                        'created_at' => Carbon::now(),
                        'updated_by' => Auth::user()->id,
                        'updated_at' => Carbon::now(),
                    ]);

                    return json_encode(['code' => 1, 'message' => 'Hapus Penggabungan Ultraviolet berhasil. Label. : '.$sid]);
                } else {
                    return json_encode(['code' => 0, 'message' => 'Penggabungan Ultraviolet gagal dihapus, mohon coba sekali lagi.']);
                }
            } else {
                return redirect()
                    ->back()
                    ->with('danger', 'Akses tidak diijinkan!');
            }
        } elseif ($this->role() == 'redirect') {
            return redirect()
                ->route('dashboard')
                ->with('warning', 'Anda tidak diperbolehkan masuk ke Produksi Harian!');
        } else {
            Auth::Logout();

            return redirect()
                ->route('auth-login')
                ->with('info', 'Akun Anda tidak diperbolehkan masuk kedalam sistem.');
        }
    }

    public function store(Request $request, $id, $idp, $idl /* ,$sid */)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $requestProduct = $request['produk_bahan_baku'];
                $requestBruto = $request['berat_bruto_ultraviolet'];
                $requestCart = $request['berat_keranjang_ultraviolet'];
                $requestNetto = $request['berat_netto_ultraviolet'];
                $requestShrink = $request['susut_ultraviolet'];
                $requestStatusSorting = $request['status_sorting'];
                $requestStatusFinal = $request['status_final'];
                if ($requestProduct == '' || $requestBruto == '' || $requestCart == '' || $requestNetto == '' || $requestShrink == '' || $requestStatusSorting == '' || $requestStatusFinal == '') {
                    return json_encode(['code' => 0, 'message' => 'Input tidak diijinkan ada yang kosong.']);
                } else {
                    $pluck_label = DB::table('labels')
                        ->where('labels.id', $idl)
                        ->pluck('labels.label')
                        ->first();
                    $pluck_number_ultraviolet = DB::table('ultraviolets')
                        ->where('id_share_line', $id)
                        ->where('id_production', $idp)
                        ->where('id_label', $idl)
                        //->where('no_bagian',$sid)
                        ->latest('no_bagian')
                        ->pluck('no_bagian')
                        ->first();
                    if ($pluck_number_ultraviolet) {
                        $sid = $pluck_number_ultraviolet + 1;
                    } else {
                        $sid = 1;
                    }
                    $ultravioletDataBefore = DB::table('ultraviolets')
                        ->where('id_share_line', $id)
                        ->where('id_production', $idp)
                        ->where('id_label', $idl)
                        ->where('produk_bahan_baku', $request['produk_bahan_baku'])
                        ->where('status_sorting', $request['status_sorting'])
                        ->whereNot('status_ultraviolet', 96)
                        ->select('total_berat', 'no_bagian', 'produk_bahan_baku')
                        ->first();
                    $ultravioletTransferDataBefore = DB::table('ultraviolets')
                        ->where('id_share_line', $id)
                        ->where('id_production', $idp)
                        ->where('id_label', $idl)
                        ->where('produk_bahan_baku', $request['produk_bahan_baku'])
                        ->where('status_sorting', $request['status_sorting'])
                        ->where('status_ultraviolet', 96)
                        ->select('total_berat', 'no_bagian', 'produk_bahan_baku')
                        ->first();
                    if ($ultravioletTransferDataBefore) {
                        $ultraviolet_update = DB::table('ultraviolets')
                            ->where('id_share_line', $id)
                            ->where('id_production', $idp)
                            ->where('id_label', $idl)
                            ->where('produk_bahan_baku', $request['produk_bahan_baku'])
                            ->where('status_sorting', $request['status_sorting'])
                            ->where('status_ultraviolet', 96)
                            ->update([
                                'berat_bruto_ultraviolet' => $request['berat_bruto_ultraviolet'],
                                'berat_keranjang_ultraviolet' => $request['berat_keranjang_ultraviolet'],
                                'berat_netto_ultraviolet' => $request['berat_netto_ultraviolet'],
                                'susut_ultraviolet' => $request['susut_ultraviolet'],
                                'status_sorting' => $request['status_sorting'],
                                'status_final' => $request['status_final'],
                                'total_berat' => $ultravioletTransferDataBefore->total_berat,
                                'sisa_hasil_berat' => $request['berat_netto_ultraviolet'],
                                'sisa_hasil_berat_sh' => $request['berat_netto_ultraviolet'],
                                'status_ultraviolet' => 0,
                                'status' => 0,
                                'status_sample' => 0,
                                'updated_by' => Auth::user()->id,
                                'updated_at' => Carbon::now(),
                            ]);
                        if ($ultraviolet_update) {
                            DB::table('histories')->insert([
                                'name_history' => 'Save Finish Ultraviolet',
                                'content_history' => 'Simpan Finish Ultraviolet - '.$request['produk_bahan_baku'].' - '.$pluck_label.' - '.$sid,
                                'alert_history' => 'success',
                                'action_history' => 'plus',
                                'status' => 1,
                                'created_by' => Auth::user()->id,
                                'created_at' => Carbon::now(),
                                'updated_by' => Auth::user()->id,
                                'updated_at' => Carbon::now(),
                            ]);
                            if ($request['status_final'] == 1 && $request['status_sorting'] == 1) {
                                $addRejectUltraviolet = DB::table('ultraviolets')->insert([
                                    'id_share_line' => $id,
                                    'id_production' => $idp,
                                    'id_label' => $idl,
                                    'no_bagian' => $ultravioletTransferDataBefore->no_bagian,
                                    'produk_bahan_baku' => 'Jamur UV '.$request['produk_bahan_baku'],
                                    'berat_bruto_ultraviolet' => $request['susut_ultraviolet'],
                                    'berat_keranjang_ultraviolet' => 0,
                                    'berat_netto_ultraviolet' => $request['susut_ultraviolet'],
                                    'susut_ultraviolet' => $request['susut_ultraviolet'],
                                    'status_sorting' => 0,
                                    'status_final' => 0,
                                    'total_berat' => $request['susut_ultraviolet'],
                                    'status' => 0,
                                    'status_sample' => 0,
                                    'created_by' => Auth::user()->id,
                                    'created_at' => Carbon::now(),
                                    'updated_by' => Auth::user()->id,
                                    'updated_at' => Carbon::now(),
                                ]);
                                DB::table('histories')->insert([
                                    'name_history' => 'Save Reject Ultraviolet',
                                    'content_history' => 'Simpan Reject Ultraviolet - '.$request['produk_bahan_baku'].' - '.$pluck_label.' - '.$sid,
                                    'alert_history' => 'success',
                                    'action_history' => 'plus',
                                    'status' => 1,
                                    'created_by' => Auth::user()->id,
                                    'created_at' => Carbon::now(),
                                    'updated_by' => Auth::user()->id,
                                    'updated_at' => Carbon::now(),
                                ]);
                            }

                            return json_encode(['code' => 1, 'message' => 'Simpan Ultraviolet '.$request['produk_bahan_baku'].' Berhasil.']);
                        }
                    } elseif ($ultravioletDataBefore) {
                        $ultraviolet_update = DB::table('ultraviolets')
                            ->where('id_share_line', $id)
                            ->where('id_production', $idp)
                            ->where('id_label', $idl)
                            ->where('produk_bahan_baku', $request['produk_bahan_baku'])
                            ->where('status_sorting', $request['status_sorting'])
                            ->update([
                                'status_ultraviolet' => 99,
                                'updated_by' => Auth::user()->id,
                                'updated_at' => Carbon::now(),
                            ]);
                        $ultraviolet_add = DB::table('ultraviolets')->insert([
                            'id_share_line' => $id,
                            'id_production' => $idp,
                            'id_label' => $idl,
                            'no_bagian' => $ultravioletDataBefore->no_bagian,
                            'produk_bahan_baku' => $ultravioletDataBefore->produk_bahan_baku,
                            'berat_bruto_ultraviolet' => $request['berat_bruto_ultraviolet'],
                            'berat_keranjang_ultraviolet' => $request['berat_keranjang_ultraviolet'],
                            'berat_netto_ultraviolet' => $request['berat_netto_ultraviolet'],
                            'susut_ultraviolet' => $request['susut_ultraviolet'],
                            'status_sorting' => $request['status_sorting'],
                            'status_final' => $request['status_final'],
                            'total_berat' => $ultravioletDataBefore->total_berat,
                            'sisa_hasil_berat' => $request['berat_netto_ultraviolet'],
                            'sisa_hasil_berat_sh' => $request['berat_netto_ultraviolet'],
                            'status' => 0,
                            'status_sample' => 0,
                            'created_by' => Auth::user()->id,
                            'created_at' => Carbon::now(),
                            'updated_by' => Auth::user()->id,
                            'updated_at' => Carbon::now(),
                        ]);
                        if ($ultraviolet_add) {
                            DB::table('histories')->insert([
                                'name_history' => 'Save Finish Ultraviolet',
                                'content_history' => 'Simpan Finish Ultraviolet - '.$request['produk_bahan_baku'].' - '.$pluck_label.' - '.$sid,
                                'alert_history' => 'success',
                                'action_history' => 'plus',
                                'status' => 1,
                                'created_by' => Auth::user()->id,
                                'created_at' => Carbon::now(),
                                'updated_by' => Auth::user()->id,
                                'updated_at' => Carbon::now(),
                            ]);
                            $updateSorting = DB::table('sortings')
                                ->where('id_share_line', $id)
                                ->where('id_production', $idp)
                                ->where('id_label', $idl)
                                //->where('status',10)
                                ->where('status_sorting', $request['status_sorting'])
                                ->where('produk_bahan_baku', $request['produk_bahan_baku'])
                                ->whereNot('status', 1)
                                ->update([
                                    'status' => 3,
                                    'updated_by' => Auth::user()->id,
                                    'updated_at' => Carbon::now(),
                                ]);
                            $updateCutting = DB::table('cuttings')
                                ->where('id_share_line', $id)
                                ->where('id_production', $idp)
                                ->where('id_label', $idl)
                                //->where('status',10)
                                ->where('status_sorting', $request['status_sorting'])
                                ->where('produk_bahan_baku', $request['produk_bahan_baku'])
                                ->whereNotIn('status', [2, 5, 6])
                                ->update([
                                    'status' => 3,
                                    'updated_by' => Auth::user()->id,
                                    'updated_at' => Carbon::now(),
                                ]);
                            if ($request['status_final'] == 1 && $request['status_sorting'] == 1) {
                                $addRejectUltraviolet = DB::table('ultraviolets')->insert([
                                    'id_share_line' => $id,
                                    'id_production' => $idp,
                                    'id_label' => $idl,
                                    'no_bagian' => $ultravioletDataBefore->no_bagian,
                                    'produk_bahan_baku' => 'Jamur UV '.$request['produk_bahan_baku'],
                                    'berat_bruto_ultraviolet' => $request['susut_ultraviolet'],
                                    'berat_keranjang_ultraviolet' => 0,
                                    'berat_netto_ultraviolet' => $request['susut_ultraviolet'],
                                    'susut_ultraviolet' => $request['susut_ultraviolet'],
                                    'status_sorting' => 0,
                                    'status_final' => 0,
                                    'total_berat' => $request['susut_ultraviolet'],
                                    'status' => 0,
                                    'status_sample' => 0,
                                    'created_by' => Auth::user()->id,
                                    'created_at' => Carbon::now(),
                                    'updated_by' => Auth::user()->id,
                                    'updated_at' => Carbon::now(),
                                ]);
                                DB::table('histories')->insert([
                                    'name_history' => 'Save Reject Ultraviolet',
                                    'content_history' => 'Simpan Reject Ultraviolet - '.$request['produk_bahan_baku'].' - '.$pluck_label.' - '.$sid,
                                    'alert_history' => 'success',
                                    'action_history' => 'plus',
                                    'status' => 1,
                                    'created_by' => Auth::user()->id,
                                    'created_at' => Carbon::now(),
                                    'updated_by' => Auth::user()->id,
                                    'updated_at' => Carbon::now(),
                                ]);
                            }

                            return json_encode(['code' => 1, 'message' => 'Simpan Ultraviolet '.$request['produk_bahan_baku'].' Berhasil.']);
                        }
                    } else {
                        $ultraviolet_update = DB::table('ultraviolets')->insert([
                            'id_share_line' => $id,
                            'id_production' => $idp,
                            'id_label' => $idl,
                            'no_bagian' => $sid,
                            'produk_bahan_baku' => $request['produk_bahan_baku'],
                            'berat_bruto_ultraviolet' => $request['berat_bruto_ultraviolet'],
                            'berat_keranjang_ultraviolet' => $request['berat_keranjang_ultraviolet'],
                            'berat_netto_ultraviolet' => $request['berat_netto_ultraviolet'],
                            'susut_ultraviolet' => $request['susut_ultraviolet'],
                            'status_sorting' => $request['status_sorting'],
                            'status_final' => $request['status_final'],
                            'total_berat' => $request['total_berat'],
                            'sisa_hasil_berat' => $request['berat_netto_ultraviolet'],
                            'sisa_hasil_berat_sh' => $request['berat_netto_ultraviolet'],
                            'status' => 0,
                            'status_sample' => 0,
                            'created_by' => Auth::user()->id,
                            'created_at' => Carbon::now(),
                            'updated_by' => Auth::user()->id,
                            'updated_at' => Carbon::now(),
                        ]);
                        if ($ultraviolet_update) {
                            DB::table('histories')->insert([
                                'name_history' => 'Save Finish Ultraviolet',
                                'content_history' => 'Simpan Finish Ultraviolet - '.$request['produk_bahan_baku'].' - '.$pluck_label.' - '.$sid,
                                'alert_history' => 'success',
                                'action_history' => 'plus',
                                'status' => 1,
                                'created_by' => Auth::user()->id,
                                'created_at' => Carbon::now(),
                                'updated_by' => Auth::user()->id,
                                'updated_at' => Carbon::now(),
                            ]);
                            $updateSorting = DB::table('sortings')
                                ->where('id_share_line', $id)
                                ->where('id_production', $idp)
                                ->where('id_label', $idl)
                                ->where('status_sorting', $request['status_sorting'])
                                ->where('produk_bahan_baku', $request['produk_bahan_baku'])
                                ->whereNot('status', 1)
                                ->update([
                                    'status' => 3,
                                    'updated_by' => Auth::user()->id,
                                    'updated_at' => Carbon::now(),
                                ]);
                            $updateCutting = DB::table('cuttings')
                                ->where('id_share_line', $id)
                                ->where('id_production', $idp)
                                ->where('id_label', $idl)
                                ->where('status_sorting', $request['status_sorting'])
                                ->where('produk_bahan_baku', $request['produk_bahan_baku'])
                                ->whereNotIn('status', [2, 5])
                                ->update([
                                    'status' => 3,
                                    'updated_by' => Auth::user()->id,
                                    'updated_at' => Carbon::now(),
                                ]);
                            if ($request['status_final'] == 1 && $request['status_sorting'] == 1) {
                                $addRejectUltraviolet = DB::table('ultraviolets')->insert([
                                    'id_share_line' => $id,
                                    'id_production' => $idp,
                                    'id_label' => $idl,
                                    'no_bagian' => $sid,
                                    'produk_bahan_baku' => 'Jamur UV '.$request['produk_bahan_baku'],
                                    'berat_bruto_ultraviolet' => $request['susut_ultraviolet'],
                                    'berat_keranjang_ultraviolet' => 0,
                                    'berat_netto_ultraviolet' => $request['susut_ultraviolet'],
                                    'susut_ultraviolet' => $request['susut_ultraviolet'],
                                    'status_sorting' => 0,
                                    'status_final' => 0,
                                    'total_berat' => $request['susut_ultraviolet'],
                                    'status' => 0,
                                    'status_sample' => 0,
                                    'created_by' => Auth::user()->id,
                                    'created_at' => Carbon::now(),
                                    'updated_by' => Auth::user()->id,
                                    'updated_at' => Carbon::now(),
                                ]);
                                DB::table('histories')->insert([
                                    'name_history' => 'Save Reject Ultraviolet',
                                    'content_history' => 'Simpan Reject Ultraviolet - '.$request['produk_bahan_baku'].' - '.$pluck_label.' - '.$sid,
                                    'alert_history' => 'success',
                                    'action_history' => 'plus',
                                    'status' => 1,
                                    'created_by' => Auth::user()->id,
                                    'created_at' => Carbon::now(),
                                    'updated_by' => Auth::user()->id,
                                    'updated_at' => Carbon::now(),
                                ]);
                            }

                            return json_encode(['code' => 1, 'message' => 'Simpan Ultraviolet '.$request['produk_bahan_baku'].' Berhasil.']);
                        } else {
                            return json_encode(['code' => 0, 'message' => 'Update Ultraviolet '.$request['produk_bahan_baku'].' Gagal']);
                        }
                    }
                }
            } else {
                return redirect()
                    ->back()
                    ->with('danger', 'Akses tidak diijinkan!');
            }
        } elseif ($this->role() == 'redirect') {
            return redirect()
                ->route('dashboard')
                ->with('warning', 'Anda tidak diperbolehkan masuk ke Produksi Harian!');
        } else {
            Auth::Logout();

            return redirect()
                ->route('auth-login')
                ->with('info', 'Akun Anda tidak diperbolehkan masuk kedalam sistem.');
        }
    }

    public function store_reject_product(Request $request, $id, $idp, $idl /* ,$sid */)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $requestProduct = $request['produk_bahan_baku'];
                $requestBruto = $request['berat_bruto_ultraviolet'];
                $requestCart = $request['berat_keranjang_ultraviolet'];
                $requestNetto = $request['berat_netto_ultraviolet'];
                $requestShrink = $request['susut_ultraviolet'];
                $requestStatusSorting = $request['status_sorting'];
                $requestStatusFinal = 1;
                $totalWeights = $request['total_berat'];
                if ($requestProduct == '' || $requestBruto == '' || $requestCart == '' || $requestNetto == '' || $requestShrink == '' || $requestStatusSorting == '') {
                    return json_encode(['code' => 0, 'message' => 'Input tidak diijinkan ada yang kosong.']);
                } else {
                    $pluck_label = DB::table('labels')
                        ->where('labels.id', $idl)
                        ->pluck('labels.label')
                        ->first();
                    $pluck_number_ultraviolet = DB::table('ultraviolets')
                        ->where('id_share_line', $id)
                        ->where('id_production', $idp)
                        ->where('id_label', $idl)
                        //->where('no_bagian',$sid)
                        ->latest('no_bagian')
                        ->pluck('no_bagian')
                        ->first();
                    if ($pluck_number_ultraviolet) {
                        $sid = $pluck_number_ultraviolet + 1;
                    } else {
                        $sid = 1;
                    }
                    $ultravioletDataBefore = DB::table('ultraviolets')
                        ->where('id_share_line', $id)
                        ->where('id_production', $idp)
                        ->where('id_label', $idl)
                        ->where('produk_bahan_baku', $requestProduct)
                        ->where('status_sorting', $requestStatusSorting)
                        ->select('total_berat', 'no_bagian', 'produk_bahan_baku')
                        ->first();
                    if ($ultravioletDataBefore) {
                        $ultraviolet_update = DB::table('ultraviolets')
                            ->where('id_share_line', $id)
                            ->where('id_production', $idp)
                            ->where('id_label', $idl)
                            ->where('produk_bahan_baku', $requestProduct)
                            ->where('status_sorting', $requestStatusSorting)
                            ->update([
                                'status_ultraviolet' => 99,
                                'updated_by' => Auth::user()->id,
                                'updated_at' => Carbon::now(),
                            ]);
                        $ultraviolet_add = DB::table('ultraviolets')->insert([
                            'id_share_line' => $id,
                            'id_production' => $idp,
                            'id_label' => $idl,
                            'no_bagian' => $ultravioletDataBefore->no_bagian,
                            'produk_bahan_baku' => $ultravioletDataBefore->produk_bahan_baku,
                            'berat_bruto_ultraviolet' => $requestBruto,
                            'berat_keranjang_ultraviolet' => $requestCart,
                            'berat_netto_ultraviolet' => $requestNetto,
                            'susut_ultraviolet' => $requestShrink,
                            'status_sorting' => 0,
                            'status_final' => 1,
                            'total_berat' => $ultravioletDataBefore->total_berat,
                            'sisa_hasil_berat' => $requestNetto,
                            'sisa_hasil_berat_sh' => $requestNetto,
                            'status' => 0,
                            'status_sample' => 0,
                            'created_by' => Auth::user()->id,
                            'created_at' => Carbon::now(),
                            'updated_by' => Auth::user()->id,
                            'updated_at' => Carbon::now(),
                        ]);
                        if ($ultraviolet_add) {
                            DB::table('histories')->insert([
                                'name_history' => 'Save Finish Ultraviolet',
                                'content_history' => 'Simpan Finish Ultraviolet - '.$requestProduct.' - '.$pluck_label.' - '.$sid,
                                'alert_history' => 'success',
                                'action_history' => 'plus',
                                'status' => 1,
                                'created_by' => Auth::user()->id,
                                'created_at' => Carbon::now(),
                                'updated_by' => Auth::user()->id,
                                'updated_at' => Carbon::now(),
                            ]);
                            // if($requestStatusFinal == 1) {
                            $addRejectUltraviolet = DB::table('ultraviolets')->insert([
                                'id_share_line' => $id,
                                'id_production' => $idp,
                                'id_label' => $idl,
                                'no_bagian' => $ultravioletDataBefore->no_bagian,
                                'produk_bahan_baku' => 'Jamur UV '.$requestProduct,
                                'berat_bruto_ultraviolet' => $requestShrink,
                                'berat_keranjang_ultraviolet' => 0,
                                'berat_netto_ultraviolet' => $requestShrink,
                                'susut_ultraviolet' => $requestShrink,
                                'status_sorting' => 0,
                                'status_final' => 0,
                                'total_berat' => $requestShrink,
                                'sisa_hasil_berat' => $requestShrink,
                                'sisa_hasil_berat_sh' => $requestShrink,
                                'status' => 0,
                                'status_sample' => 0,
                                'created_by' => Auth::user()->id,
                                'created_at' => Carbon::now(),
                                'updated_by' => Auth::user()->id,
                                'updated_at' => Carbon::now(),
                            ]);
                            DB::table('histories')->insert([
                                'name_history' => 'Save Reject Ultraviolet',
                                'content_history' => 'Simpan Reject Ultraviolet - '.$requestProduct.' - '.$pluck_label.' - '.$sid,
                                'alert_history' => 'success',
                                'action_history' => 'plus',
                                'status' => 1,
                                'created_by' => Auth::user()->id,
                                'created_at' => Carbon::now(),
                                'updated_by' => Auth::user()->id,
                                'updated_at' => Carbon::now(),
                            ]);
                            // }
                            return json_encode(['code' => 1, 'message' => 'Simpan Ultraviolet '.$requestProduct.' Berhasil.']);
                        }
                    } else {
                        $ultraviolet_update = DB::table('ultraviolets')->insert([
                            'id_share_line' => $id,
                            'id_production' => $idp,
                            'id_label' => $idl,
                            'no_bagian' => $sid,
                            'produk_bahan_baku' => $requestProduct,
                            'berat_bruto_ultraviolet' => $requestBruto,
                            'berat_keranjang_ultraviolet' => $requestCart,
                            'berat_netto_ultraviolet' => $requestNetto,
                            'susut_ultraviolet' => $requestShrink,
                            'status_sorting' => 0,
                            'status_final' => 1,
                            'total_berat' => $totalWeights,
                            'sisa_hasil_berat' => $requestNetto,
                            'sisa_hasil_berat_sh' => $requestNetto,
                            'status' => 0,
                            'status_sample' => 0,
                            'created_by' => Auth::user()->id,
                            'created_at' => Carbon::now(),
                            'updated_by' => Auth::user()->id,
                            'updated_at' => Carbon::now(),
                        ]);
                        if ($ultraviolet_update) {
                            DB::table('histories')->insert([
                                'name_history' => 'Save Finish Ultraviolet',
                                'content_history' => 'Simpan Finish Ultraviolet - '.$requestProduct.' - '.$pluck_label.' - '.$sid,
                                'alert_history' => 'success',
                                'action_history' => 'plus',
                                'status' => 1,
                                'created_by' => Auth::user()->id,
                                'created_at' => Carbon::now(),
                                'updated_by' => Auth::user()->id,
                                'updated_at' => Carbon::now(),
                            ]);
                            $updateSorting = DB::table('sortings')
                                ->where('id_share_line', $id)
                                ->where('id_production', $idp)
                                ->where('id_label', $idl)
                                ->whereNot('status', 1)
                                ->where('produk_bahan_baku', $requestProduct)
                                ->update([
                                    'status' => 3,
                                    'updated_by' => Auth::user()->id,
                                    'updated_at' => Carbon::now(),
                                ]);
                            $updateCutting = DB::table('cuttings')
                                ->where('id_share_line', $id)
                                ->where('id_production', $idp)
                                ->where('id_label', $idl)
                                ->whereNotIn('status', [2, 5])
                                ->where('produk_bahan_baku', $requestProduct)
                                ->update([
                                    'status' => 3,
                                    'updated_by' => Auth::user()->id,
                                    'updated_at' => Carbon::now(),
                                ]);
                            $addRejectUltraviolet = DB::table('ultraviolets')->insert([
                                'id_share_line' => $id,
                                'id_production' => $idp,
                                'id_label' => $idl,
                                'no_bagian' => $sid,
                                'produk_bahan_baku' => 'Jamur UV '.$requestProduct,
                                'berat_bruto_ultraviolet' => $requestShrink,
                                'berat_keranjang_ultraviolet' => 0,
                                'berat_netto_ultraviolet' => $requestShrink,
                                'susut_ultraviolet' => $requestShrink,
                                'status_sorting' => 0,
                                'status_final' => 0,
                                'total_berat' => $requestShrink,
                                'sisa_hasil_berat' => $requestShrink,
                                'sisa_hasil_berat_sh' => $requestShrink,
                                'status' => 0,
                                'status_sample' => 0,
                                'created_by' => Auth::user()->id,
                                'created_at' => Carbon::now(),
                                'updated_by' => Auth::user()->id,
                                'updated_at' => Carbon::now(),
                            ]);
                            DB::table('histories')->insert([
                                'name_history' => 'Save Reject Ultraviolet',
                                'content_history' => 'Simpan Reject Ultraviolet - '.$requestProduct.' - '.$pluck_label.' - '.$sid,
                                'alert_history' => 'success',
                                'action_history' => 'plus',
                                'status' => 1,
                                'created_by' => Auth::user()->id,
                                'created_at' => Carbon::now(),
                                'updated_by' => Auth::user()->id,
                                'updated_at' => Carbon::now(),
                            ]);

                            return json_encode(['code' => 1, 'message' => 'Simpan Ultraviolet '.$requestProduct.' Berhasil.']);
                        } else {
                            return json_encode(['code' => 0, 'message' => 'Update Ultraviolet '.$requestProduct.' Gagal']);
                        }
                    }
                }
            } else {
                return redirect()
                    ->back()
                    ->with('danger', 'Akses tidak diijinkan!');
            }
        } elseif ($this->role() == 'redirect') {
            return redirect()
                ->route('dashboard')
                ->with('warning', 'Anda tidak diperbolehkan masuk ke Produksi Harian!');
        } else {
            Auth::Logout();

            return redirect()
                ->route('auth-login')
                ->with('info', 'Akun Anda tidak diperbolehkan masuk kedalam sistem.');
        }
    }

    public function store_reject(Request $request, $id, $idp, $idl, $sid)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $pluck_label = DB::table('labels')
                    ->where('labels.id', $idl)
                    ->pluck('labels.label')
                    ->first();
                $requestActual = $request['actual_ultraviolet'];
                $requestProduct = Str::squish(Str::title($request['produk_bahan_baku']));
                $pluckShrinkUV = DB::table('ultraviolets')
                    ->where('id', $sid)
                    ->where('id_share_line', $id)
                    ->where('id_production', $idp)
                    ->where('id_label', $idl)
                    ->where('status_sorting', 0)
                    ->pluck('produk_bahan_baku')
                    ->first();
                if ($requestActual == '' || $requestProduct == '') {
                    $ultraviolet_update = DB::table('ultraviolets')
                        ->where('id', $sid)
                        ->where('id_share_line', $id)
                        ->where('id_production', $idp)
                        ->where('id_label', $idl)
                        ->where('status_sorting', 0)
                        ->update([
                            'updated_by' => Auth::user()->id,
                            'updated_at' => Carbon::now(),
                        ]);
                } else {
                    $pluckBrutoUV = DB::table('ultraviolets')
                        ->where('id', $sid)
                        ->where('id_share_line', $id)
                        ->where('id_production', $idp)
                        ->where('id_label', $idl)
                        ->where('status_sorting', 0)
                        ->pluck('berat_bruto_ultraviolet')
                        ->first();
                    $lostUV = $pluckBrutoUV - $requestActual;
                    $nettoUV = $requestActual + $lostUV;
                    $ultraviolet_update = DB::table('ultraviolets')
                        ->where('id', $sid)
                        ->where('id_share_line', $id)
                        ->where('id_production', $idp)
                        ->where('id_label', $idl)
                        ->where('status_sorting', 0)
                        ->update([
                            'produk_bahan_baku' => $requestProduct,
                            'berat_netto_ultraviolet' => $requestActual,
                            'berat_bruto_ultraviolet' => $requestActual,
                            'susut_ultraviolet' => $lostUV,
                            'sisa_hasil_berat' => $requestActual,
                            'sisa_hasil_berat_sh' => $requestActual,
                            'updated_by' => Auth::user()->id,
                            'updated_at' => Carbon::now(),
                        ]);
                }
                if ($ultraviolet_update) {
                    DB::table('histories')->insert([
                        'name_history' => 'Save Finish Ultraviolet',
                        'content_history' => 'Simpan Finish Ultraviolet - '.$request['produk_bahan_baku'].' - '.$pluck_label.' - '.$sid,
                        'alert_history' => 'success',
                        'action_history' => 'plus',
                        'status' => 1,
                        'created_by' => Auth::user()->id,
                        'created_at' => Carbon::now(),
                        'updated_by' => Auth::user()->id,
                        'updated_at' => Carbon::now(),
                    ]);

                    return json_encode(['code' => 1, 'message' => 'Simpan Ultraviolet '.$request['produk_bahan_baku'].' Berhasil.']);
                } else {
                    return json_encode(['code' => 0, 'message' => 'Simpan Ultraviolet '.$request['produk_bahan_baku'].' Gagal.']);
                }
            } else {
                return redirect()
                    ->back()
                    ->with('danger', 'Akses tidak diijinkan!');
            }
        } elseif ($this->role() == 'redirect') {
            return redirect()
                ->route('dashboard')
                ->with('warning', 'Anda tidak diperbolehkan masuk ke Produksi Harian!');
        } else {
            Auth::Logout();

            return redirect()
                ->route('auth-login')
                ->with('info', 'Akun Anda tidak diperbolehkan masuk kedalam sistem.');
        }
    }

    public function store_not_ultraviolet(Request $request, $id, $idp, $idl /* ,$sid */)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $requestProduct = $request['produk_bahan_baku'];
                $pluck_label = DB::table('labels')
                    ->where('labels.id', $idl)
                    ->pluck('labels.label')
                    ->first();
                $pluck_number_ultraviolet = DB::table('ultraviolets')
                    ->where('id_share_line', $id)
                    ->where('id_production', $idp)
                    ->where('id_label', $idl)
                    //->where('no_bagian',$sid)
                    ->latest('no_bagian')
                    ->pluck('no_bagian')
                    ->first();
                if ($pluck_number_ultraviolet) {
                    $sid = $pluck_number_ultraviolet + 1;
                } else {
                    $sid = 1;
                }
                $pluckDataFromSorting = DB::table('sortings')
                    ->where('id_share_line', $id)
                    ->where('id_production', $idp)
                    ->where('id_label', $idl)
                    ->where('produk_bahan_baku', $request['produk_bahan_baku'])
                    ->where('status', 0)
                    ->whereNot('berat_bruto_sorting', 0)
                    ->whereNot('berat_keranjang_sorting', 0)
                    ->whereNot('berat_netto_sorting', 0)
                    ->whereNot('susut_sorting', null)
                    ->select('sortings.*')
                    ->first();
                $sumBrutoFromSorting = DB::table('sortings')
                    ->where('id_share_line', $id)
                    ->where('id_production', $idp)
                    ->where('id_label', $idl)
                    ->where('produk_bahan_baku', $request['produk_bahan_baku'])
                    ->where('status', 0)
                    ->whereNot('berat_bruto_sorting', 0)
                    ->whereNot('berat_keranjang_sorting', 0)
                    ->whereNot('berat_netto_sorting', 0)
                    ->whereNot('susut_sorting', null)
                    ->pluck('berat_bruto_sorting')
                    ->sum();
                $sumNettoFromSorting = DB::table('sortings')
                    ->where('id_share_line', $id)
                    ->where('id_production', $idp)
                    ->where('id_label', $idl)
                    ->where('produk_bahan_baku', $request['produk_bahan_baku'])
                    ->where('status', 0)
                    ->whereNot('berat_bruto_sorting', 0)
                    ->whereNot('berat_keranjang_sorting', 0)
                    ->whereNot('berat_netto_sorting', 0)
                    ->whereNot('susut_sorting', null)
                    ->pluck('berat_netto_sorting')
                    ->sum();
                $sumShrinkFromSorting = DB::table('sortings')
                    ->where('id_share_line', $id)
                    ->where('id_production', $idp)
                    ->where('id_label', $idl)
                    ->where('produk_bahan_baku', $request['produk_bahan_baku'])
                    ->where('status', 0)
                    ->whereNot('berat_bruto_sorting', 0)
                    ->whereNot('berat_keranjang_sorting', 0)
                    ->whereNot('berat_netto_sorting', 0)
                    ->whereNot('susut_sorting', null)
                    ->pluck('susut_sorting')
                    ->sum();
                $pluckDataFromCutting = DB::table('cuttings')
                    ->where('id_share_line', $id)
                    ->where('id_production', $idp)
                    ->where('id_label', $idl)
                    ->where('produk_bahan_baku', $request['produk_bahan_baku'])
                    ->whereIn('status', [1, 4, 6])
                    ->whereNot('berat_bruto_cutting', 0)
                    ->whereNot('berat_keranjang_cutting', 0)
                    ->whereNot('berat_netto_cutting', 0)
                    ->whereNot('susut_cutting', null)
                    ->select('cuttings.*')
                    ->first();
                $sumBrutoFromCutting = DB::table('cuttings')
                    ->where('id_share_line', $id)
                    ->where('id_production', $idp)
                    ->where('id_label', $idl)
                    ->where('produk_bahan_baku', $request['produk_bahan_baku'])
                    ->whereIn('status', [1, 4, 6])
                    ->whereNot('berat_bruto_cutting', 0)
                    ->whereNot('berat_keranjang_cutting', 0)
                    ->whereNot('berat_netto_cutting', 0)
                    ->whereNot('susut_cutting', null)
                    ->pluck('berat_bruto_cutting')
                    ->sum();
                $sumNettoFromCutting = DB::table('cuttings')
                    ->where('id_share_line', $id)
                    ->where('id_production', $idp)
                    ->where('id_label', $idl)
                    ->where('produk_bahan_baku', $request['produk_bahan_baku'])
                    ->whereIn('status', [1, 4, 6])
                    ->whereNot('berat_bruto_cutting', 0)
                    ->whereNot('berat_keranjang_cutting', 0)
                    ->whereNot('berat_netto_cutting', 0)
                    ->whereNot('susut_cutting', null)
                    ->pluck('berat_netto_cutting')
                    ->sum();
                $sumShrinkFromCutting = DB::table('cuttings')
                    ->where('id_share_line', $id)
                    ->where('id_production', $idp)
                    ->where('id_label', $idl)
                    ->where('produk_bahan_baku', $request['produk_bahan_baku'])
                    ->whereIn('status', [1, 4, 6])
                    ->whereNot('berat_bruto_cutting', 0)
                    ->whereNot('berat_keranjang_cutting', 0)
                    ->whereNot('berat_netto_cutting', 0)
                    ->whereNot('susut_cutting', null)
                    ->pluck('susut_cutting')
                    ->sum();
                if ($pluckDataFromSorting) {
                    $addUltraviolet = DB::table('ultraviolets')->insertGetId([
                        'id_share_line' => $id,
                        'id_production' => $idp,
                        'id_label' => $idl,
                        'no_bagian' => $pluckDataFromSorting->no_bagian,
                        'produk_bahan_baku' => $pluckDataFromSorting->produk_bahan_baku,
                        'berat_bruto_ultraviolet' => $sumBrutoFromSorting,
                        'berat_keranjang_ultraviolet' => $pluckDataFromSorting->berat_keranjang_sorting,
                        'berat_netto_ultraviolet' => $sumNettoFromSorting,
                        'susut_ultraviolet' => $sumShrinkFromSorting,
                        'status_sorting' => $pluckDataFromSorting->status_sorting,
                        'status_final' => 1,
                        'total_berat' => $sumNettoFromSorting,
                        'sisa_hasil_berat' => $sumNettoFromSorting,
                        'sisa_hasil_berat_sh' => $sumNettoFromSorting,
                        'status' => 0,
                        'status_ultraviolet' => 95,
                        'status_sample' => 0,
                        'created_by' => Auth::user()->id,
                        'created_at' => Carbon::now(),
                        'updated_by' => Auth::user()->id,
                        'updated_at' => Carbon::now(),
                    ]);
                    if ($addUltraviolet) {
                        DB::table('histories')->insert([
                            'name_history' => 'Save Not Ultraviolet',
                            'content_history' => 'Simpan Produk Bukan UV - '.$pluckDataFromSorting->produk_bahan_baku.' - '.$pluck_label.' - '.$sid,
                            'alert_history' => 'success',
                            'action_history' => 'plus',
                            'status' => 1,
                            'created_by' => Auth::user()->id,
                            'created_at' => Carbon::now(),
                            'updated_by' => Auth::user()->id,
                            'updated_at' => Carbon::now(),
                        ]);
                        $updateSorting = DB::table('sortings')
                            ->where('id_share_line', $id)
                            ->where('id_production', $idp)
                            ->where('id_label', $idl)
                            //->where('status',10)
                            ->where('status_sorting', $pluckDataFromSorting->status_sorting)
                            ->where('produk_bahan_baku', $pluckDataFromSorting->produk_bahan_baku)
                            ->whereNot('status', 1)
                            ->update([
                                'status' => 9,
                                'updated_by' => Auth::user()->id,
                                'updated_at' => Carbon::now(),
                            ]);
                        $productLabel = DB::table('ultraviolets')
                            ->where('ultraviolets.id_share_line', $id)
                            ->where('ultraviolets.id_production', $idp)
                            ->where('ultraviolets.id_label', $idl)
                            ->where('ultraviolets.id', $addUltraviolet)
                            ->pluck('ultraviolets.produk_bahan_baku')
                            ->first();
                        $pluckProductName = Abbreviation::make($productLabel);
                        $setProductCode = Str::upper($pluckProductName);
                        if ($pluckDataFromSorting->status_sorting == 1) {
                            $setCodeFinish = 'Y';
                        } elseif ($pluckDataFromSorting->status_sorting == 0) {
                            $setCodeFinish = 'Z';
                        }
                        $pluckLabel = DB::table('labels')
                            ->where('labels.id', $idl)
                            ->pluck('labels.label')
                            ->first();
                        $pluckDate = DB::table('share_lines')
                            ->where('share_lines.id', $id)
                            ->where('share_lines.id_production', $idp)
                            ->where('share_lines.id_label', $idl)
                            ->pluck('share_lines.created_at')
                            ->first();
                        $newDate = Carbon::parse($pluckDate)->format('dmy');
                        $pluckShareLine = DB::table('share_lines')
                            ->where('share_lines.id', $id)
                            ->where('share_lines.id_production', $idp)
                            ->where('share_lines.id_label', $idl)
                            ->pluck('share_lines.line')
                            ->first();
                        $setCodeIO = 'i';
                        $pluckShift = DB::table('share_lines')
                            ->where('share_lines.id', $id)
                            ->where('share_lines.id_production', $idp)
                            ->where('share_lines.id_label', $idl)
                            ->pluck('share_lines.shift')
                            ->first();
                        $replaceLabel = str_replace(['/'], '.', $pluckLabel);
                        $explodedLabel = explode('.', $replaceLabel);
                        $newLabelUltraviolet = $setCodeFinish.'.'.$setProductCode.'.'.$explodedLabel[2].'.'.$explodedLabel[3].'/'.$newDate.'/'.$pluckShareLine.$setCodeIO.'.'.$pluckShift;
                        $newLabelBarcodeUltraviolet = $setCodeFinish.$setProductCode.$explodedLabel[2].$explodedLabel[3].$newDate.$pluckShareLine.$setCodeIO.$pluckShift;
                        $newLabelBarcodeSample = $setCodeFinish.$setProductCode.$explodedLabel[2].$explodedLabel[3];
                        $updateLastUV = DB::table('ultraviolets')
                            ->where('ultraviolets.id_share_line', $id)
                            ->where('ultraviolets.id_production', $idp)
                            ->where('ultraviolets.id_label', $idl)
                            ->where('ultraviolets.id', $addUltraviolet)
                            ->update([
                                'label_ultraviolet' => $newLabelUltraviolet,
                                'label_ultraviolet_barcode' => $newLabelBarcodeUltraviolet,
                                'label_sample' => $newLabelBarcodeSample,
                                'updated_by' => Auth::user()->id,
                                'updated_at' => Carbon::now(),
                            ]);
                        $historyPrintUV = [
                            'name_history' => 'Print UV Not Ultraviolet',
                            'content_history' => 'Print UV Bukan Ultraviolet, Product: '.$productLabel.' - Label: '.$newLabelUltraviolet,
                            'alert_history' => 'info',
                            'action_history' => 'printer-fill',
                            'status' => 1,
                            'created_by' => Auth::user()->id,
                            'created_at' => Carbon::now(),
                            'updated_by' => Auth::user()->id,
                            'updated_at' => Carbon::now(),
                        ];
                        if ($updateLastUV) {
                            $historyUVPrint = DB::table('histories')->insert($historyPrintUV);
                        } else {
                            return json_encode(['code' => 0, 'message' => 'Print Ultraviolet Reject Gagal']);
                        }

                        return json_encode(['code' => 1, 'message' => 'Simpan Ultraviolet '.$pluckDataFromSorting->produk_bahan_baku.' Berhasil.']);
                    }
                } elseif ($pluckDataFromCutting) {
                    $addUltraviolet = DB::table('ultraviolets')->insertGetId([
                        'id_share_line' => $id,
                        'id_production' => $idp,
                        'id_label' => $idl,
                        'no_bagian' => $pluckDataFromCutting->no_bagian,
                        'produk_bahan_baku' => $pluckDataFromCutting->produk_bahan_baku,
                        'berat_bruto_ultraviolet' => $sumBrutoFromCutting,
                        'berat_keranjang_ultraviolet' => $pluckDataFromCutting->berat_keranjang_cutting,
                        'berat_netto_ultraviolet' => $sumNettoFromCutting,
                        'susut_ultraviolet' => $sumShrinkFromCutting,
                        'status_sorting' => $pluckDataFromCutting->status_sorting,
                        'status_final' => 1,
                        'total_berat' => $sumNettoFromCutting,
                        'sisa_hasil_berat' => $sumNettoFromCutting,
                        'sisa_hasil_berat_sh' => $sumNettoFromCutting,
                        'status' => 0,
                        'status_ultraviolet' => 95,
                        'status_sample' => 0,
                        'created_by' => Auth::user()->id,
                        'created_at' => Carbon::now(),
                        'updated_by' => Auth::user()->id,
                        'updated_at' => Carbon::now(),
                    ]);
                    if ($addUltraviolet) {
                        DB::table('histories')->insert([
                            'name_history' => 'Save Not Ultraviolet',
                            'content_history' => 'Simpan Produk Bukan UV - '.$pluckDataFromCutting->produk_bahan_baku.' - '.$pluck_label.' - '.$sid,
                            'alert_history' => 'success',
                            'action_history' => 'plus',
                            'status' => 1,
                            'created_by' => Auth::user()->id,
                            'created_at' => Carbon::now(),
                            'updated_by' => Auth::user()->id,
                            'updated_at' => Carbon::now(),
                        ]);
                        $updateSorting = DB::table('cuttings')
                            ->where('id_share_line', $id)
                            ->where('id_production', $idp)
                            ->where('id_label', $idl)
                            //->where('status',10)
                            ->where('status_sorting', $pluckDataFromCutting->status_sorting)
                            ->where('produk_bahan_baku', $pluckDataFromCutting->produk_bahan_baku)
                            //->whereNot('status', 1)
                            ->update([
                                'status' => 9,
                                'updated_by' => Auth::user()->id,
                                'updated_at' => Carbon::now(),
                            ]);
                        $productLabel = DB::table('ultraviolets')
                            ->where('ultraviolets.id_share_line', $id)
                            ->where('ultraviolets.id_production', $idp)
                            ->where('ultraviolets.id_label', $idl)
                            ->where('ultraviolets.id', $addUltraviolet)
                            ->pluck('ultraviolets.produk_bahan_baku')
                            ->first();
                        $pluckProductName = Abbreviation::make($productLabel);
                        $setProductCode = Str::upper($pluckProductName);
                        if ($pluckDataFromCutting->status_sorting == 1) {
                            $setCodeFinish = 'Y';
                        } elseif ($pluckDataFromCutting->status_sorting == 0) {
                            $setCodeFinish = 'Z';
                        }
                        $pluckLabel = DB::table('labels')
                            ->where('labels.id', $idl)
                            ->pluck('labels.label')
                            ->first();
                        $pluckDate = DB::table('share_lines')
                            ->where('share_lines.id', $id)
                            ->where('share_lines.id_production', $idp)
                            ->where('share_lines.id_label', $idl)
                            ->pluck('share_lines.created_at')
                            ->first();
                        $newDate = Carbon::parse($pluckDate)->format('dmy');
                        $pluckShareLine = DB::table('share_lines')
                            ->where('share_lines.id', $id)
                            ->where('share_lines.id_production', $idp)
                            ->where('share_lines.id_label', $idl)
                            ->pluck('share_lines.line')
                            ->first();
                        $setCodeIO = 'i';
                        $pluckShift = DB::table('share_lines')
                            ->where('share_lines.id', $id)
                            ->where('share_lines.id_production', $idp)
                            ->where('share_lines.id_label', $idl)
                            ->pluck('share_lines.shift')
                            ->first();
                        $replaceLabel = str_replace(['/'], '.', $pluckLabel);
                        $explodedLabel = explode('.', $replaceLabel);
                        $newLabelUltraviolet = $setCodeFinish.'.'.$setProductCode.'.'.$explodedLabel[2].'.'.$explodedLabel[3].'/'.$newDate.'/'.$pluckShareLine.$setCodeIO.'.'.$pluckShift;
                        $newLabelBarcodeUltraviolet = $setCodeFinish.$setProductCode.$explodedLabel[2].$explodedLabel[3].$newDate.$pluckShareLine.$setCodeIO.$pluckShift;
                        $newLabelBarcodeSample = $setCodeFinish.$setProductCode.$explodedLabel[2].$explodedLabel[3];
                        $updateLastUV = DB::table('ultraviolets')
                            ->where('ultraviolets.id_share_line', $id)
                            ->where('ultraviolets.id_production', $idp)
                            ->where('ultraviolets.id_label', $idl)
                            ->where('ultraviolets.id', $addUltraviolet)
                            ->update([
                                'label_ultraviolet' => $newLabelUltraviolet,
                                'label_ultraviolet_barcode' => $newLabelBarcodeUltraviolet,
                                'label_sample' => $newLabelBarcodeSample,
                                'updated_by' => Auth::user()->id,
                                'updated_at' => Carbon::now(),
                            ]);
                        $historyPrintUV = [
                            'name_history' => 'Print UV Not Ultraviolet',
                            'content_history' => 'Print UV Bukan Ultraviolet, Product: '.$productLabel.' - Label: '.$newLabelUltraviolet,
                            'alert_history' => 'info',
                            'action_history' => 'printer-fill',
                            'status' => 1,
                            'created_by' => Auth::user()->id,
                            'created_at' => Carbon::now(),
                            'updated_by' => Auth::user()->id,
                            'updated_at' => Carbon::now(),
                        ];
                        if ($updateLastUV) {
                            $historyUVPrint = DB::table('histories')->insert($historyPrintUV);
                        } else {
                            return json_encode(['code' => 0, 'message' => 'Print Ultraviolet Reject Gagal']);
                        }

                        return json_encode(['code' => 1, 'message' => 'Simpan Ultraviolet '.$pluckDataFromCutting->produk_bahan_baku.' Berhasil.']);
                    }
                } else {
                    return json_encode(['code' => 0, 'message' => 'Produk Tidak Ditemukan!']);
                }
            } else {
                return redirect()
                    ->back()
                    ->with('danger', 'Akses tidak diijinkan!');
            }
        } elseif ($this->role() == 'redirect') {
            return redirect()
                ->route('dashboard')
                ->with('warning', 'Anda tidak diperbolehkan masuk ke Produksi Harian!');
        } else {
            Auth::Logout();

            return redirect()
                ->route('auth-login')
                ->with('info', 'Akun Anda tidak diperbolehkan masuk kedalam sistem.');
        }
    }

    public function view_print_finish_ultraviolet(Request $request, $id, $idp, $idl)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $viewPrintAllFinishLabel = DB::table('ultraviolets')
                    ->where('ultraviolets.id_share_line', $id)
                    ->where('ultraviolets.id_production', $idp)
                    ->where('ultraviolets.id_label', $idl)
                    ->where('ultraviolets.status_sorting', 1)
                    ->where('ultraviolets.status_final', 1)
                    ->whereIn('ultraviolets.no_bagian', $request['data_finish'])
                    //->whereNotIn('ultraviolets.status',[92, 93, 94, 95, 96, 97, 98, 99])
                    // ->where('ultraviolets.berat_netto_ultraviolet', '>=', 10.04)
                    ->whereNotIn('ultraviolets.status_ultraviolet', [92, 93, 94, 95, 96, 97, 98, 99])
                    ->select('ultraviolets.*')
                    ->get();
                $checkExistsLabel = DB::table('ultraviolets')
                    ->where('ultraviolets.id_share_line', $id)
                    ->where('ultraviolets.id_production', $idp)
                    ->where('ultraviolets.id_label', $idl)
                    ->where('ultraviolets.status_sorting', 1)
                    ->where('ultraviolets.status_final', 1)
                    ->whereIn('ultraviolets.no_bagian', $request['data_finish'])
                    //->whereNotIn('ultraviolets.status',[92, 93, 94, 95, 96, 97, 98, 99])
                    ->whereNotIn('ultraviolets.status_ultraviolet', [92, 93, 94, 95, 96, 97, 98, 99])
                    ->pluck('label_ultraviolet')
                    ->first();
                if ($checkExistsLabel != null) {
                    return json_encode(['code' => 2, 'message' => 'Label sudah ada, lihat jendela print.']);
                } else {
                    if ($request['data_finish'] != null || $request['data_finish']) {
                        foreach ($viewPrintAllFinishLabel as $key => $viewPrintAllFinishLabel) {
                            $pluckProductName = Abbreviation::make($viewPrintAllFinishLabel->produk_bahan_baku);
                            $setProductCode = Str::upper($pluckProductName);
                            $setCodeFinish = 'Y';
                            $pluckLabel = DB::table('labels')
                                ->where('labels.id', $idl)
                                ->pluck('labels.label')
                                ->first();
                            $pluckDate = DB::table('share_lines')
                                ->where('share_lines.id', $id)
                                ->where('share_lines.id_production', $idp)
                                ->where('share_lines.id_label', $idl)
                                ->pluck('share_lines.created_at')
                                ->first();
                            $newDate = Carbon::parse($pluckDate)->format('dmy');
                            $pluckShareLine = DB::table('share_lines')
                                ->where('share_lines.id', $id)
                                ->where('share_lines.id_production', $idp)
                                ->where('share_lines.id_label', $idl)
                                ->pluck('share_lines.line')
                                ->first();
                            $setCodeIO = 'i';
                            $pluckShift = DB::table('share_lines')
                                ->where('share_lines.id', $id)
                                ->where('share_lines.id_production', $idp)
                                ->where('share_lines.id_label', $idl)
                                ->pluck('share_lines.shift')
                                ->first();
                            $replaceLabel = str_replace(['/'], '.', $pluckLabel);
                            $explodedLabel = explode('.', $replaceLabel);
                            $newLabelUltraviolet = $setCodeFinish.'.'.''.'.'.$explodedLabel[2].'.'.$explodedLabel[3].'/'.$newDate.'/'.$pluckShareLine.$setCodeIO.'.'.$pluckShift;
                            $newLabelBarcodeUltraviolet = $setCodeFinish.''.$explodedLabel[2].$explodedLabel[3].$newDate.$pluckShareLine.$setCodeIO.$pluckShift;
                            $totalWeights = $viewPrintAllFinishLabel->berat_netto_ultraviolet;
                            $idLoop = $viewPrintAllFinishLabel->no_bagian;
                            $dataReturnFinish['id_loop'] = $idLoop;
                            $dataReturnFinish['set_code_finish'] = $setCodeFinish;
                            $dataReturnFinish['new_label'] = '.'.$explodedLabel[2].'.'.$explodedLabel[3].'/'.$newDate.'/'.$pluckShareLine.$setCodeIO.'.'.$pluckShift;
                            $dataReturnFinish['total_weights'] = $totalWeights;
                            $dataReturnFinish['product'] = $viewPrintAllFinishLabel->produk_bahan_baku;
                            $bladeElement = View::make('components.production.ultraviolet.view-print.finish.element', $dataReturnFinish);
                            $blade[] = [
                                'id' => $idLoop,
                                'data_labels' => $newLabelUltraviolet,
                                'total_weights' => $totalWeights,
                                'elements' => "$bladeElement",
                            ];
                        }

                        return json_encode(['code' => 1, 'message' => 'Data View Berhasil', 'elements' => $blade]);
                    } else {
                        return json_encode(['code' => 0, 'message' => 'Data Tidak Ada! Atau belum dipilih!']);
                    }
                }
            } else {
                return redirect()
                    ->back()
                    ->with('danger', 'Akses tidak diijinkan!');
            }
        } elseif ($this->role() == 'redirect') {
            return redirect()
                ->route('dashboard')
                ->with('warning', 'Anda tidak diperbolehkan masuk ke Produksi Harian!');
        } else {
            Auth::Logout();

            return redirect()
                ->route('auth-login')
                ->with('info', 'Akun Anda tidak diperbolehkan masuk kedalam sistem.');
        }
    }

    public function store_print_finish_ultraviolet(Request $request, $id, $idp, $idl)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $idUV = $request['id'];
                $totalWeights = $request['total_weights'];
                $sackSelect = $request['sack_select'];
                $totalSack = $request['total_sack'];
                $residualQuotient = $request['residual_quotient'];
                $dataLabel = $request['data_label'];
                foreach ($idUV as $key => $idUV) {
                    $idUVExplode = explode(',', $idUV);
                    $productLabel = DB::table('ultraviolets')
                        ->where('ultraviolets.id_share_line', $id)
                        ->where('ultraviolets.id_production', $idp)
                        ->where('ultraviolets.id_label', $idl)
                        ->where('ultraviolets.status_sorting', 1)
                        ->where('ultraviolets.no_bagian', $idUVExplode)
                        //->whereNotIn('ultraviolets.status',[92, 93, 94, 95, 96, 97, 98, 99])
                        ->whereNotIn('ultraviolets.status_ultraviolet', [92, 93, 94, 95, 96, 97, 98, 99])
                        ->pluck('ultraviolets.produk_bahan_baku')
                        ->first();
                    $replaceLabel = str_replace(['/'], '.', $dataLabel[$key]);
                    $explodedLabel = explode('.', $replaceLabel);
                    $dataLabelBarcode = $explodedLabel[0].$explodedLabel[1].$explodedLabel[2].$explodedLabel[3].$explodedLabel[4].$explodedLabel[5].$explodedLabel[6];
                    $dataLabelBarcodeSample = $explodedLabel[0].$explodedLabel[1].$explodedLabel[2].$explodedLabel[3];
                    if ($sackSelect[$key] == null || $sackSelect[$key] == '' || $totalSack[$key] == 0 || $totalSack[$key] == 'NaN') {
                        $getNettoUnder = DB::table('ultraviolets')
                            ->where('ultraviolets.id_share_line', $id)
                            ->where('ultraviolets.id_production', $idp)
                            ->where('ultraviolets.id_label', $idl)
                            ->where('ultraviolets.status_sorting', 1)
                            ->where('ultraviolets.no_bagian', $idUVExplode)
                            //->whereNotIn('ultraviolets.status',[92, 93, 94, 95, 96, 97, 98, 99])
                            ->whereNotIn('ultraviolets.status_ultraviolet', [92, 93, 94, 95, 96, 97, 98, 99])
                            ->pluck('ultraviolets.berat_netto_ultraviolet')
                            ->first();
                        $updateLastUV[] = DB::table('ultraviolets')
                            ->where('ultraviolets.id_share_line', $id)
                            ->where('ultraviolets.id_production', $idp)
                            ->where('ultraviolets.id_label', $idl)
                            ->where('ultraviolets.status_sorting', 1)
                            ->where('ultraviolets.no_bagian', $idUVExplode)
                            //->whereNotIn('ultraviolets.status',[92, 93, 94, 95, 96, 97, 98, 99])
                            ->whereNotIn('ultraviolets.status_ultraviolet', [92, 93, 94, 95, 96, 97, 98, 99])
                            ->update([
                                'ketentuan_karung' => $getNettoUnder,
                                'hasil_bagi_karung' => 0,
                                'sisa_hasil_berat' => $getNettoUnder,
                                'sisa_hasil_berat_sh' => $getNettoUnder,
                                'label_ultraviolet' => $dataLabel[$key],
                                'label_ultraviolet_barcode' => $dataLabelBarcode,
                                'label_sample' => $dataLabelBarcodeSample,
                                'updated_by' => Auth::user()->id,
                                'updated_at' => Carbon::now(),
                            ]);
                    } else {
                        $updateLastUV[] = DB::table('ultraviolets')
                            ->where('ultraviolets.id_share_line', $id)
                            ->where('ultraviolets.id_production', $idp)
                            ->where('ultraviolets.id_label', $idl)
                            ->where('ultraviolets.status_sorting', 1)
                            ->where('ultraviolets.no_bagian', $idUVExplode)
                            //->whereNotIn('ultraviolets.status',[92, 93, 94, 95, 96, 97, 98, 99])
                            ->whereNotIn('ultraviolets.status_ultraviolet', [92, 93, 94, 95, 96, 97, 98, 99])
                            ->update([
                                'ketentuan_karung' => number_format($sackSelect[$key], 2),
                                'hasil_bagi_karung' => $totalSack[$key],
                                'sisa_hasil_berat' => number_format($residualQuotient[$key], 2),
                                'sisa_hasil_berat_sh' => number_format($residualQuotient[$key], 2),
                                'label_ultraviolet' => $dataLabel[$key],
                                'label_ultraviolet_barcode' => $dataLabelBarcode,
                                'label_sample' => $dataLabelBarcodeSample,
                                'updated_by' => Auth::user()->id,
                                'updated_at' => Carbon::now(),
                            ]);
                    }
                    $historyUpdateUV[] = [
                        'name_history' => 'Update UV Finish',
                        'content_history' => 'Update UV Finish By Product, Product: '.$productLabel.' - Label: '.$dataLabel[$key],
                        'alert_history' => 'warning',
                        'action_history' => 'edit',
                        'status' => 1,
                        'created_by' => Auth::user()->id,
                        'created_at' => Carbon::now(),
                        'updated_by' => Auth::user()->id,
                        'updated_at' => Carbon::now(),
                    ];
                }
                if ($updateLastUV) {
                    DB::table('histories')->insert($historyUpdateUV);

                    return json_encode(['code' => 1, 'message' => 'Update Data Finish Product Berhasil, Silahkan lihat jendela Print Label UV']);
                } else {
                    return json_encode(['code' => 0, 'message' => 'Update Data Finish Product Gagal, mohon ulangi.']);
                }
            } else {
                return redirect()
                    ->back()
                    ->with('danger', 'Akses tidak diijinkan!');
            }
        } elseif ($this->role() == 'redirect') {
            return redirect()
                ->route('dashboard')
                ->with('warning', 'Anda tidak diperbolehkan masuk ke Produksi Harian!');
        } else {
            Auth::Logout();

            return redirect()
                ->route('auth-login')
                ->with('info', 'Akun Anda tidak diperbolehkan masuk kedalam sistem.');
        }
    }

    public function view_print_not_ultraviolet(Request $request, $id, $idp, $idl)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $viewPrintAllNotUltravioletLabel = DB::table('ultraviolets')
                    ->where('ultraviolets.id_share_line', $id)
                    ->where('ultraviolets.id_production', $idp)
                    ->where('ultraviolets.id_label', $idl)
                    ->where('ultraviolets.status_sorting', 1)
                    ->where('ultraviolets.status_final', 1)
                    ->whereIn('ultraviolets.id', $request['data_not_ultraviolet'])
                    //->whereIn('ultraviolets.status',[95])
                    ->whereIn('ultraviolets.status_ultraviolet', [95])
                    ->whereNot('ultraviolets.label_ultraviolet', null)
                    ->whereNot('ultraviolets.label_ultraviolet_barcode', null)
                    ->select('ultraviolets.*')
                    ->get();
                $checkExistsLabel = DB::table('ultraviolets')
                    ->where('ultraviolets.id_share_line', $id)
                    ->where('ultraviolets.id_production', $idp)
                    ->where('ultraviolets.id_label', $idl)
                    ->where('ultraviolets.status_sorting', 1)
                    ->where('ultraviolets.status_final', 1)
                    ->whereIn('ultraviolets.id', $request['data_not_ultraviolet'])
                    //->whereIn('ultraviolets.status',[95])
                    ->whereIn('ultraviolets.status_ultraviolet', [95])
                    ->whereNot('ultraviolets.label_ultraviolet', null)
                    ->whereNot('ultraviolets.label_ultraviolet_barcode', null)
                    ->pluck('ultraviolets.ketentuan_karung', 'ultraviolets.hasil_bagi_karung', 'ultraviolets.sisa_hasil_berat')
                    ->first();
                if ($checkExistsLabel != null) {
                    return json_encode(['code' => 2, 'message' => 'Sudah dibagi karung, lihat jendela print.']);
                } else {
                    if ($request['data_not_ultraviolet'] != null || $request['data_not_ultraviolet']) {
                        foreach ($viewPrintAllNotUltravioletLabel as $key => $viewPrintAllNotUltravioletLabel) {
                            //$newLabelUltraviolet = $viewPrintAllNotUltravioletLabel->label_ultraviolet;
                            $replaceLabel = str_replace(['/'], '.', $viewPrintAllNotUltravioletLabel->label_ultraviolet);
                            $explodedLabel = explode('.', $replaceLabel);
                            $newLabelUltraviolet = $explodedLabel[0].'.'.''.'.'.$explodedLabel[2].'.'.$explodedLabel[3].'/'.$explodedLabel[4].'/'.$explodedLabel[5].'.'.$explodedLabel[6];
                            $newLabelBarcodeUltraviolet = $explodedLabel[0].''.$explodedLabel[2].$explodedLabel[3].$explodedLabel[4].$explodedLabel[5].$explodedLabel[6];
                            //$newLabelBarcodeUltraviolet = $viewPrintAllNotUltravioletLabel->label_ultraviolet_barcode;
                            $totalWeights = $viewPrintAllNotUltravioletLabel->berat_netto_ultraviolet;
                            $idLoop = $viewPrintAllNotUltravioletLabel->id;
                            $dataReturnNotUltravioletFinish['id_loop'] = $idLoop;
                            $dataReturnNotUltravioletFinish['set_code_finish'] = $explodedLabel[0];
                            $dataReturnNotUltravioletFinish['new_label'] = '.'.$explodedLabel[2].'.'.$explodedLabel[3].'/'.$explodedLabel[4].'/'.$explodedLabel[5].'.'.$explodedLabel[6];
                            $dataReturnNotUltravioletFinish['total_weights'] = $totalWeights;
                            $dataReturnNotUltravioletFinish['product'] = $viewPrintAllNotUltravioletLabel->produk_bahan_baku;
                            $bladeElement = View::make('components.production.ultraviolet.view-print.not-ultraviolet.element', $dataReturnNotUltravioletFinish);
                            $blade[] = [
                                'id' => $idLoop,
                                'data_labels' => $newLabelUltraviolet,
                                'total_weights' => $totalWeights,
                                'elements' => "$bladeElement",
                            ];
                        }

                        return json_encode(['code' => 1, 'message' => 'Data View Berhasil', 'elements' => $blade]);
                    } else {
                        return json_encode(['code' => 0, 'message' => 'Data Tidak Ada! Atau kurang dari 10 Kg, ataupun belum dipilih!']);
                    }
                }
            } else {
                return redirect()
                    ->back()
                    ->with('danger', 'Akses tidak diijinkan!');
            }
        } elseif ($this->role() == 'redirect') {
            return redirect()
                ->route('dashboard')
                ->with('warning', 'Anda tidak diperbolehkan masuk ke Produksi Harian!');
        } else {
            Auth::Logout();

            return redirect()
                ->route('auth-login')
                ->with('info', 'Akun Anda tidak diperbolehkan masuk kedalam sistem.');
        }
    }

    public function view_label_not_ultraviolet(Request $request, $id, $idp, $idl)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $viewPrintAllNotUltravioletLabel = DB::table('ultraviolets')
                    ->where('ultraviolets.id_share_line', $id)
                    ->where('ultraviolets.id_production', $idp)
                    ->where('ultraviolets.id_label', $idl)
                    ->where('ultraviolets.status_sorting', 0)
                    //->where('ultraviolets.status_final', 1)
                    ->whereIn('ultraviolets.id', $request['data_not_ultraviolet'])
                    //->whereIn('ultraviolets.status',[95])
                    ->whereIn('ultraviolets.status_ultraviolet', [95])
                    ->whereNot('ultraviolets.label_ultraviolet', null)
                    ->whereNot('ultraviolets.label_ultraviolet_barcode', null)
                    ->select('ultraviolets.*')
                    ->get();
                $checkExistsLabel = DB::table('ultraviolets')
                    ->where('ultraviolets.id_share_line', $id)
                    ->where('ultraviolets.id_production', $idp)
                    ->where('ultraviolets.id_label', $idl)
                    ->where('ultraviolets.status_sorting', 0)
                    //->where('ultraviolets.status_final', 1)
                    ->whereIn('ultraviolets.id', $request['data_not_ultraviolet'])
                    //->whereIn('ultraviolets.status',[95])
                    ->whereIn('ultraviolets.status_ultraviolet', [95])
                    // ->whereNot('ultraviolets.label_ultraviolet', null)
                    // ->whereNot('ultraviolets.label_ultraviolet_barcode', null)
                    ->pluck('ultraviolets.ketentuan_karung', 'ultraviolets.hasil_bagi_karung', 'ultraviolets.sisa_hasil_berat')
                    ->first();
                /* if ($checkExistsLabel != null) {
                    return json_encode(['code' => 2, 'message' => 'Sudah dibagi karung, lihat jendela print.']);
                } else { */
                if ($request['data_not_ultraviolet'] != null || $request['data_not_ultraviolet']) {
                    foreach ($viewPrintAllNotUltravioletLabel as $key => $viewPrintAllNotUltravioletLabel) {
                        //$newLabelUltraviolet = $viewPrintAllNotUltravioletLabel->label_ultraviolet;
                        $replaceLabel = str_replace(['/'], '.', $viewPrintAllNotUltravioletLabel->label_ultraviolet);
                        $explodedLabel = explode('.', $replaceLabel);
                        $newLabelUltraviolet = $explodedLabel[0].'.'.''.'.'.$explodedLabel[2].'.'.$explodedLabel[3].'/'.$explodedLabel[4].'/'.$explodedLabel[5].'.'.$explodedLabel[6];
                        $newLabelBarcodeUltraviolet = $explodedLabel[0].''.$explodedLabel[2].$explodedLabel[3].$explodedLabel[4].$explodedLabel[5].$explodedLabel[6];
                        //$newLabelBarcodeUltraviolet = $viewPrintAllNotUltravioletLabel->label_ultraviolet_barcode;
                        $totalWeights = $viewPrintAllNotUltravioletLabel->berat_netto_ultraviolet;
                        $idLoop = $viewPrintAllNotUltravioletLabel->id;
                        $dataReturnNotUltravioletFinish['id_loop'] = $idLoop;
                        $dataReturnNotUltravioletFinish['set_code_finish'] = $explodedLabel[0];
                        $dataReturnNotUltravioletFinish['new_label'] = '.'.$explodedLabel[2].'.'.$explodedLabel[3].'/'.$explodedLabel[4].'/'.$explodedLabel[5].'.'.$explodedLabel[6];
                        $dataReturnNotUltravioletFinish['total_weights'] = $totalWeights;
                        $dataReturnNotUltravioletFinish['product'] = $viewPrintAllNotUltravioletLabel->produk_bahan_baku;
                        $bladeElement = View::make('components.production.ultraviolet.view-print.not-ultraviolet.element-for-labelling', $dataReturnNotUltravioletFinish);
                        $blade[] = [
                            'id' => $idLoop,
                            'data_labels' => $newLabelUltraviolet,
                            'total_weights' => $totalWeights,
                            'elements' => "$bladeElement",
                        ];
                    }

                    return json_encode(['code' => 1, 'message' => 'Data View Berhasil', 'elements' => $blade]);
                } else {
                    return json_encode(['code' => 0, 'message' => 'Data Tidak Ada! Atau kurang dari 10 Kg, ataupun belum dipilih!']);
                }
            //}
            } else {
                return redirect()
                    ->back()
                    ->with('danger', 'Akses tidak diijinkan!');
            }
        } elseif ($this->role() == 'redirect') {
            return redirect()
                ->route('dashboard')
                ->with('warning', 'Anda tidak diperbolehkan masuk ke Produksi Harian!');
        } else {
            Auth::Logout();

            return redirect()
                ->route('auth-login')
                ->with('info', 'Akun Anda tidak diperbolehkan masuk kedalam sistem.');
        }
    }

    public function store_print_not_ultraviolet(Request $request, $id, $idp, $idl)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $idUV = $request['id'];
                $totalWeights = $request['total_weights'];
                $sackSelect = $request['sack_select'];
                $totalSack = $request['total_sack'];
                $residualQuotient = $request['residual_quotient'];
                $dataLabel = $request['data_label'];
                $statusUV = $request['status_uv'];
                foreach ($idUV as $key => $idUV) {
                    $idUVExplode = explode(',', $idUV);
                    $productLabel = DB::table('ultraviolets')
                        ->where('ultraviolets.id_share_line', $id)
                        ->where('ultraviolets.id_production', $idp)
                        ->where('ultraviolets.id_label', $idl)
                        //->where('ultraviolets.status_sorting', 1)
                        ->where('ultraviolets.id', $idUVExplode)
                        //->whereIn('ultraviolets.status',[95])
                        ->whereIn('ultraviolets.status_ultraviolet', [95])
                        //->whereNotIn('ultraviolets.status',[0,1,96,97,98,99])
                        ->whereNotIn('ultraviolets.status_ultraviolet', [0, 1, 96, 97, 98, 99])
                        ->select('ultraviolets.*')
                        ->first();
                    $replaceLabel = str_replace(['/'], '.', $dataLabel[$key]);
                    $explodedLabel = explode('.', $replaceLabel);
                    $dataLabelBarcode = $explodedLabel[0].$explodedLabel[1].$explodedLabel[2].$explodedLabel[3].$explodedLabel[4].$explodedLabel[5].$explodedLabel[6];
                    $dataLabelBarcodeSample = $explodedLabel[0].$explodedLabel[1].$explodedLabel[2].$explodedLabel[3];
                    if ($statusUV == 'finish') {
                        if ($sackSelect[$key] == null || $sackSelect[$key] == '' || $totalSack[$key] == 0 || $totalSack[$key] == 'NaN') {
                            $getNettoUnder = DB::table('ultraviolets')
                                ->where('ultraviolets.id_share_line', $id)
                                ->where('ultraviolets.id_production', $idp)
                                ->where('ultraviolets.id_label', $idl)
                                //->where('ultraviolets.status_sorting', 1)
                                ->where('ultraviolets.id', $idUVExplode)
                                //->whereIn('ultraviolets.status',[95])
                                ->whereIn('ultraviolets.status_ultraviolet', [95])
                                //->whereNotIn('ultraviolets.status',[0,1,96,97,98,99])
                                ->whereNotIn('ultraviolets.status_ultraviolet', [0, 1, 96, 97, 98, 99])
                                ->pluck('ultraviolets.berat_netto_ultraviolet')
                                ->first();
                            $updateLastUV = DB::table('ultraviolets')
                                ->where('ultraviolets.id_share_line', $id)
                                ->where('ultraviolets.id_production', $idp)
                                ->where('ultraviolets.id_label', $idl)
                                //->where('ultraviolets.status_sorting', 1)
                                ->where('ultraviolets.id', $idUVExplode)
                                //->whereIn('ultraviolets.status',[95])
                                ->whereIn('ultraviolets.status_ultraviolet', [95])
                                //->whereNotIn('ultraviolets.status',[0,1,96,97,98,99])
                                ->whereNotIn('ultraviolets.status_ultraviolet', [0, 1, 96, 97, 98, 99])
                                ->update([
                                    'ketentuan_karung' => $getNettoUnder,
                                    'hasil_bagi_karung' => 1,
                                    'sisa_hasil_berat' => $getNettoUnder,
                                    'sisa_hasil_berat_sh' => $getNettoUnder,
                                    'label_ultraviolet' => $dataLabel[$key],
                                    'label_ultraviolet_barcode' => $dataLabelBarcode,
                                    'label_sample' => $dataLabelBarcodeSample,
                                    'updated_by' => Auth::user()->id,
                                    'updated_at' => Carbon::now(),
                                ]);
                            $historyUpdateUV[] = [
                                'name_history' => 'Update Not Ultraviolet',
                                'content_history' => 'Update Bukan Ultraviolet By Product, Product: '.$productLabel->produk_bahan_baku.' - Label: '.$productLabel->label_ultraviolet,
                                'alert_history' => 'warning',
                                'action_history' => 'edit',
                                'status' => 1,
                                'created_by' => Auth::user()->id,
                                'created_at' => Carbon::now(),
                                'updated_by' => Auth::user()->id,
                                'updated_at' => Carbon::now(),
                            ];
                        } else {
                            $updateLastUV = DB::table('ultraviolets')
                                ->where('ultraviolets.id_share_line', $id)
                                ->where('ultraviolets.id_production', $idp)
                                ->where('ultraviolets.id_label', $idl)
                                //->where('ultraviolets.status_sorting', 1)
                                ->where('ultraviolets.id', $idUVExplode)
                                //->whereIn('ultraviolets.status',[95])
                                ->whereIn('ultraviolets.status_ultraviolet', [95])
                                //->whereNotIn('ultraviolets.status',[0,1,96,97,98,99])
                                ->whereNotIn('ultraviolets.status_ultraviolet', [0, 1, 96, 97, 98, 99])
                                ->update([
                                    'ketentuan_karung' => number_format($sackSelect[$key], 2),
                                    'hasil_bagi_karung' => $totalSack[$key],
                                    'sisa_hasil_berat' => number_format($residualQuotient[$key], 2),
                                    'sisa_hasil_berat_sh' => number_format($residualQuotient[$key], 2),
                                    'label_ultraviolet' => $dataLabel[$key],
                                    'label_ultraviolet_barcode' => $dataLabelBarcode,
                                    'label_sample' => $dataLabelBarcodeSample,
                                    'updated_by' => Auth::user()->id,
                                    'updated_at' => Carbon::now(),
                                ]);
                            $historyUpdateUV[] = [
                                'name_history' => 'Update Not Ultraviolet',
                                'content_history' => 'Update Bukan Ultraviolet By Product, Product: '.$productLabel->produk_bahan_baku.' - Label: '.$productLabel->label_ultraviolet,
                                'alert_history' => 'warning',
                                'action_history' => 'edit',
                                'status' => 1,
                                'created_by' => Auth::user()->id,
                                'created_at' => Carbon::now(),
                                'updated_by' => Auth::user()->id,
                                'updated_at' => Carbon::now(),
                            ];
                        }
                    } elseif ($statusUV == 'reject') {
                        if ($sackSelect == null || $totalSack == null || $residualQuotient == null) {
                            $updateLastUV = DB::table('ultraviolets')
                                ->where('ultraviolets.id_share_line', $id)
                                ->where('ultraviolets.id_production', $idp)
                                ->where('ultraviolets.id_label', $idl)
                                //->where('ultraviolets.status_sorting', 1)
                                ->where('ultraviolets.id', $idUVExplode)
                                //->whereIn('ultraviolets.status',[95])
                                ->whereIn('ultraviolets.status_ultraviolet', [95])
                                //->whereNotIn('ultraviolets.status',[0,1,96,97,98,99])
                                ->whereNotIn('ultraviolets.status_ultraviolet', [0, 1, 96, 97, 98, 99])
                                ->update([
                                    /* 'ketentuan_karung' => $sackSelect[$key],
                                    'hasil_bagi_karung' => $totalSack[$key],
                                    'sisa_hasil_berat' => $residualQuotient[$key],
                                    'sisa_hasil_berat_sh' => $residualQuotient[$key], */
                                    'label_ultraviolet' => $dataLabel[$key],
                                    'label_ultraviolet_barcode' => $dataLabelBarcode,
                                    'label_sample' => $dataLabelBarcodeSample,
                                    'updated_by' => Auth::user()->id,
                                    'updated_at' => Carbon::now(),
                                ]);
                            $historyUpdateUV[] = [
                                'name_history' => 'Update Not Ultraviolet',
                                'content_history' => 'Update Bukan Ultraviolet By Product, Product: '.$productLabel->produk_bahan_baku.' - Label: '.$dataLabel[$key],
                                'alert_history' => 'warning',
                                'action_history' => 'edit',
                                'status' => 1,
                                'created_by' => Auth::user()->id,
                                'created_at' => Carbon::now(),
                                'updated_by' => Auth::user()->id,
                                'updated_at' => Carbon::now(),
                            ];
                        }
                    }
                }
                if ($updateLastUV) {
                    DB::table('histories')->insert($historyUpdateUV);

                    return json_encode(['code' => 1, 'message' => 'Update Data Tidak Di UV Berhasil, Silahkan lihat jendela Print Label UV']);
                } else {
                    return json_encode(['code' => 0, 'message' => 'Update Data Tidak Di UV Gagal, mohon ulangi.']);
                }
            } else {
                return redirect()
                    ->back()
                    ->with('danger', 'Akses tidak diijinkan!');
            }
        } elseif ($this->role() == 'redirect') {
            return redirect()
                ->route('dashboard')
                ->with('warning', 'Anda tidak diperbolehkan masuk ke Produksi Harian!');
        } else {
            Auth::Logout();

            return redirect()
                ->route('auth-login')
                ->with('info', 'Akun Anda tidak diperbolehkan masuk kedalam sistem.');
        }
    }

    public function view_label_reject_ultraviolet(Request $request, $id, $idp, $idl)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $viewPrintAllRejectLabel = DB::table('ultraviolets')
                    ->where('ultraviolets.id_share_line', $id)
                    ->where('ultraviolets.id_production', $idp)
                    ->where('ultraviolets.id_label', $idl)
                    ->where('ultraviolets.status_sorting', 0)
                    //->where('ultraviolets.status_final', 0)
                    ->whereIn('ultraviolets.id', $request['data_reject'])
                    //->whereIn('ultraviolets.status',[95])
                    // ->whereIn('ultraviolets.status_ultraviolet', [95])
                    // ->whereNot('ultraviolets.label_ultraviolet', null)
                    // ->whereNot('ultraviolets.label_ultraviolet_barcode', null)
                    ->select('ultraviolets.*')
                    ->get();
                $checkExistsLabel = DB::table('ultraviolets')
                    ->where('ultraviolets.id_share_line', $id)
                    ->where('ultraviolets.id_production', $idp)
                    ->where('ultraviolets.id_label', $idl)
                    ->where('ultraviolets.status_sorting', 0)
                    //->where('ultraviolets.status_final', 0)
                    ->whereIn('ultraviolets.id', $request['data_reject'])
                    //->whereIn('ultraviolets.status',[95])
                    //->whereIn('ultraviolets.status_ultraviolet', [95])
                    // ->whereNot('ultraviolets.label_ultraviolet', null)
                    // ->whereNot('ultraviolets.label_ultraviolet_barcode', null)
                    ->pluck('ultraviolets.ketentuan_karung', 'ultraviolets.hasil_bagi_karung', 'ultraviolets.sisa_hasil_berat')
                    ->first();
                /* if ($checkExistsLabel != null) {
                    return json_encode(['code' => 2, 'message' => 'Sudah dibagi karung, lihat jendela print.']);
                } else { */
                if ($request['data_reject'] != null || $request['data_reject']) {
                    foreach ($viewPrintAllRejectLabel as $key => $viewPrintAllRejectLabel) {
                        //if ($viewPrintAllRejectLabel->berat_netto_ultraviolet >= 10) {
                        //$newLabelUltraviolet = $viewPrintAllRejectLabel->label_ultraviolet;
                        $replaceLabel = str_replace(['/'], '.', $viewPrintAllRejectLabel->label_ultraviolet);
                        $explodedLabel = explode('.', $replaceLabel);
                        $newLabelUltraviolet = $explodedLabel[0].'.'.''.'.'.$explodedLabel[2].'.'.$explodedLabel[3].'/'.$explodedLabel[4].'/'.$explodedLabel[5].'.'.$explodedLabel[6];
                        $newLabelBarcodeUltraviolet = $explodedLabel[0].''.$explodedLabel[2].$explodedLabel[3].$explodedLabel[4].$explodedLabel[5].$explodedLabel[6];
                        //$newLabelBarcodeUltraviolet = $viewPrintAllRejectLabel->label_ultraviolet_barcode;
                        $totalWeights = $viewPrintAllRejectLabel->berat_netto_ultraviolet;
                        $idLoop = $viewPrintAllRejectLabel->id;
                        $dataReturnNotUltravioletReject['id_loop'] = $idLoop;
                        $dataReturnNotUltravioletReject['set_code_reject'] = $explodedLabel[0];
                        $dataReturnNotUltravioletReject['new_label'] = '.'.$explodedLabel[2].'.'.$explodedLabel[3].'/'.$explodedLabel[4].'/'.$explodedLabel[5].'.'.$explodedLabel[6];
                        $dataReturnNotUltravioletReject['total_weights'] = $totalWeights;
                        $dataReturnNotUltravioletReject['product'] = $viewPrintAllRejectLabel->produk_bahan_baku;
                        $bladeElement = View::make('components.production.ultraviolet.view-print.not-ultraviolet.element-for-labelling-reject', $dataReturnNotUltravioletReject);
                        $blade[] = [
                            'id' => $idLoop,
                            'data_labels' => $newLabelUltraviolet,
                            'total_weights' => $totalWeights,
                            'elements' => "$bladeElement",
                        ];
                    }

                    return json_encode(['code' => 1, 'message' => 'Data View Berhasil', 'elements' => $blade]);
                } else {
                    return json_encode(['code' => 0, 'message' => 'Data Tidak Ada! Atau kurang dari 10 Kg, ataupun belum dipilih!']);
                }
            } else {
                return redirect()
                    ->back()
                    ->with('danger', 'Akses tidak diijinkan!');
            }
        } elseif ($this->role() == 'redirect') {
            return redirect()
                ->route('dashboard')
                ->with('warning', 'Anda tidak diperbolehkan masuk ke Produksi Harian!');
        } else {
            Auth::Logout();

            return redirect()
                ->route('auth-login')
                ->with('info', 'Akun Anda tidak diperbolehkan masuk kedalam sistem.');
        }
    }

    public function store_label_reject_ultraviolet(Request $request, $id, $idp, $idl)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $idUV = $request['id'];
                $dataLabel = $request['data_label'];
                foreach ($idUV as $key => $idUV) {
                    $idUVExplode = explode(',', $idUV);
                    $productLabel = DB::table('ultraviolets')
                        ->where('ultraviolets.id_share_line', $id)
                        ->where('ultraviolets.id_production', $idp)
                        ->where('ultraviolets.id_label', $idl)
                        //->where('ultraviolets.status_sorting', 1)
                        ->where('ultraviolets.id', $idUVExplode)
                        //->whereIn('ultraviolets.status',[95])
                        //->whereIn('ultraviolets.status_ultraviolet', [95])
                        //->whereNotIn('ultraviolets.status',[0,1,96,97,98,99])
                        //->whereNotIn('ultraviolets.status_ultraviolet', [0, 1, 96, 97, 98, 99])
                        ->select('ultraviolets.*')
                        ->first();
                    $replaceLabel = str_replace(['/'], '.', $dataLabel[$key]);
                    $explodedLabel = explode('.', $replaceLabel);
                    $dataLabelBarcode = $explodedLabel[0].$explodedLabel[1].$explodedLabel[2].$explodedLabel[3].$explodedLabel[4].$explodedLabel[5].$explodedLabel[6];
                    $dataLabelBarcodeSample = $explodedLabel[0].$explodedLabel[1].$explodedLabel[2].$explodedLabel[3];
                    $updateLastUV[] = DB::table('ultraviolets')
                        ->where('ultraviolets.id_share_line', $id)
                        ->where('ultraviolets.id_production', $idp)
                        ->where('ultraviolets.id_label', $idl)
                        //->where('ultraviolets.status_sorting', 1)
                        ->where('ultraviolets.id', $idUVExplode)
                        //->whereIn('ultraviolets.status',[95])
                        //->whereIn('ultraviolets.status_ultraviolet', [95])
                        //->whereNotIn('ultraviolets.status',[0,1,96,97,98,99])
                        //->whereNotIn('ultraviolets.status_ultraviolet', [0, 1, 96, 97, 98, 99])
                        ->update([
                            'label_ultraviolet' => $dataLabel[$key],
                            'label_ultraviolet_barcode' => $dataLabelBarcode,
                            'label_sample' => $dataLabelBarcodeSample,
                            'updated_by' => Auth::user()->id,
                            'updated_at' => Carbon::now(),
                        ]);
                    $historyUpdateUV[] = [
                        'name_history' => 'Update Not Ultraviolet',
                        'content_history' => 'Update Bukan Ultraviolet By Product, Product: '.$productLabel->produk_bahan_baku.' - Label: '.$dataLabel[$key],
                        'alert_history' => 'warning',
                        'action_history' => 'edit',
                        'status' => 1,
                        'created_by' => Auth::user()->id,
                        'created_at' => Carbon::now(),
                        'updated_by' => Auth::user()->id,
                        'updated_at' => Carbon::now(),
                    ];
                }
                if ($updateLastUV) {
                    DB::table('histories')->insert($historyUpdateUV);

                    return json_encode(['code' => 1, 'message' => 'Update Data Reject Berhasil, Silahkan lihat jendela Print Label UV']);
                } else {
                    return json_encode(['code' => 0, 'message' => 'Update Data Reject Gagal, mohon ulangi.']);
                }
            } else {
                return redirect()
                    ->back()
                    ->with('danger', 'Akses tidak diijinkan!');
            }
        } elseif ($this->role() == 'redirect') {
            return redirect()
                ->route('dashboard')
                ->with('warning', 'Anda tidak diperbolehkan masuk ke Produksi Harian!');
        } else {
            Auth::Logout();

            return redirect()
                ->route('auth-login')
                ->with('info', 'Akun Anda tidak diperbolehkan masuk kedalam sistem.');
        }
    }

    public function store_print_reject_ultraviolet(Request $request, $id, $idp, $idl)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $pluck_label = DB::table('labels')
                    ->where('labels.id', $idl)
                    ->pluck('labels.label')
                    ->first();
                $idUV = $request['data_reject'];
                $product = $request['products'];
                if ($product != null) {
                    $implodedProduct = implode(',', $product);
                }
                $totalWeights = $request['total_weights'];
                $sackSelect = 0;
                $totalSack = 0;
                $residualQuotient = 0;
                if ($idUV != null || $idUV) {
                    $savePrintRejectLabel = DB::table('ultraviolets')
                        ->where('ultraviolets.id_share_line', $id)
                        ->where('ultraviolets.id_production', $idp)
                        ->where('ultraviolets.id_label', $idl)
                        ->where('ultraviolets.status_sorting', 0)
                        ->whereIn('ultraviolets.id', $idUV)
                        //->whereNotIn('ultraviolets.status',[92, 93, 94, 95, 96, 97, 98, 99])
                        ->whereNotIn('ultraviolets.status_ultraviolet', [92, 93, 94, 95, 96, 97, 98, 99])
                        ->get();
                    $checkLabel = DB::table('ultraviolets')
                        ->where('ultraviolets.id_share_line', $id)
                        ->where('ultraviolets.id_production', $idp)
                        ->where('ultraviolets.id_label', $idl)
                        ->where('ultraviolets.status_sorting', 0)
                        ->whereIn('ultraviolets.id', $idUV)
                        //->whereNotIn('ultraviolets.status',[92, 93, 94, 95, 96, 97, 98, 99])
                        ->whereNotIn('ultraviolets.status_ultraviolet', [92, 93, 94, 95, 96, 97, 98, 99])
                        ->first();
                    if (! $checkLabel || $checkLabel == null) {
                    } elseif ($savePrintRejectLabel) {
                        foreach ($savePrintRejectLabel as $key => $savePrintRejectLabel) {
                            $productLabel = DB::table('ultraviolets')
                                ->where('ultraviolets.id_share_line', $id)
                                ->where('ultraviolets.id_production', $idp)
                                ->where('ultraviolets.id_label', $idl)
                                ->where('ultraviolets.status_sorting', 0)
                                ->where('ultraviolets.id', $savePrintRejectLabel->id)
                                //->whereNotIn('ultraviolets.status',[92, 93, 94, 95, 96, 97, 98, 99])
                                ->whereNotIn('ultraviolets.status_ultraviolet', [92, 93, 94, 95, 96, 97, 98, 99])
                                ->pluck('ultraviolets.produk_bahan_baku')
                                ->first();
                            $pluckProductName = Abbreviation::make($savePrintRejectLabel->produk_bahan_baku);
                            $setProductCode = Str::upper($pluckProductName);
                            $setCodeFinish = 'Z';
                            $pluckLabel = DB::table('labels')
                                ->where('labels.id', $idl)
                                ->pluck('labels.label')
                                ->first();
                            $pluckDate = DB::table('share_lines')
                                ->where('share_lines.id', $id)
                                ->where('share_lines.id_production', $idp)
                                ->where('share_lines.id_label', $idl)
                                ->pluck('share_lines.created_at')
                                ->first();
                            $newDate = Carbon::parse($pluckDate)->format('dmy');
                            $pluckShareLine = DB::table('share_lines')
                                ->where('share_lines.id', $id)
                                ->where('share_lines.id_production', $idp)
                                ->where('share_lines.id_label', $idl)
                                ->pluck('share_lines.line')
                                ->first();
                            $setCodeIO = 'i';
                            $pluckShift = DB::table('share_lines')
                                ->where('share_lines.id', $id)
                                ->where('share_lines.id_production', $idp)
                                ->where('share_lines.id_label', $idl)
                                ->pluck('share_lines.shift')
                                ->first();
                            $replaceLabel = str_replace(['/'], '.', $pluckLabel);
                            $explodedLabel = explode('.', $replaceLabel);
                            $newLabelUltraviolet = $setCodeFinish.'.'.$setProductCode.'.'.$explodedLabel[2].'.'.$explodedLabel[3].'/'.$newDate.'/'.$pluckShareLine.$setCodeIO.'.'.$pluckShift;
                            $newLabelBarcodeUltraviolet = $setCodeFinish.$setProductCode.$explodedLabel[2].$explodedLabel[3].$newDate.$pluckShareLine.$setCodeIO.$pluckShift;
                            $newLabelBarcodeSample = $setCodeFinish.$setProductCode.$explodedLabel[2].$explodedLabel[3];
                            $updateLastUV[] = DB::table('ultraviolets')
                                ->where('ultraviolets.id_share_line', $id)
                                ->where('ultraviolets.id_production', $idp)
                                ->where('ultraviolets.id_label', $idl)
                                ->where('ultraviolets.status_sorting', 0)
                                ->where('ultraviolets.id', $savePrintRejectLabel->id)
                                //->whereNotIn('ultraviolets.status',[92, 93, 94, 95, 96, 97, 98, 99])
                                ->whereNotIn('ultraviolets.status_ultraviolet', [92, 93, 94, 95, 96, 97, 98, 99])
                                ->update([
                                    'sisa_hasil_berat' => $savePrintRejectLabel->berat_netto_ultraviolet,
                                    'sisa_hasil_berat_sh' => $savePrintRejectLabel->berat_netto_ultraviolet,
                                    'label_ultraviolet' => $newLabelUltraviolet,
                                    'label_ultraviolet_barcode' => $newLabelBarcodeUltraviolet,
                                    'label_sample' => $newLabelBarcodeSample,
                                    'updated_by' => Auth::user()->id,
                                    'updated_at' => Carbon::now(),
                                ]);
                            $historyPrintUVReject[] = [
                                'name_history' => 'Print UV Reject',
                                'content_history' => 'Print UV Reject By Product, Product: '.$productLabel.' - Label: '.$newLabelUltraviolet,
                                'alert_history' => 'info',
                                'action_history' => 'printer-fill',
                                'status' => 1,
                                'created_by' => Auth::user()->id,
                                'created_at' => Carbon::now(),
                                'updated_by' => Auth::user()->id,
                                'updated_at' => Carbon::now(),
                            ];
                        }
                        if ($updateLastUV) {
                            $historyUVPrint = DB::table('histories')->insert($historyPrintUVReject);

                            return json_encode(['code' => 1, 'message' => 'Print Ultraviolet Reject Berhasil. Silahkan lihat jendela Print.']);
                        } else {
                            return json_encode(['code' => 0, 'message' => 'Print Ultraviolet Reject Gagal']);
                        }
                    }
                } else {
                    return json_encode(['code' => 0, 'message' => 'Data Tidak Ada! Atau belum dipilih!']);
                }
            } else {
                return redirect()
                    ->back()
                    ->with('danger', 'Akses tidak diijinkan!');
            }
        } elseif ($this->role() == 'redirect') {
            return redirect()
                ->route('dashboard')
                ->with('warning', 'Anda tidak diperbolehkan masuk ke Produksi Harian!');
        } else {
            Auth::Logout();

            return redirect()
                ->route('auth-login')
                ->with('info', 'Akun Anda tidak diperbolehkan masuk kedalam sistem.');
        }
    }

    public function print_finish_ultraviolet(Request $request, $id, $idp, $idl, $data)
    {
        $pluckLabel = DB::table('labels')
            ->where('labels.id', $idl)
            ->pluck('labels.label')
            ->first();
        /* $newData = str_replace('-',',',$data);
         $arrayData = explode(',',$newData); */
        $arrayData = $data;
        $printAllFinishLabel = DB::table('ultraviolets')
            ->join('labels', 'labels.id', 'ultraviolets.id_label')
            ->join('raw_materials', 'raw_materials.id', 'labels.id_bahan_baku')
            ->select('ultraviolets.*', 'raw_materials.nama_bahan_baku')
            ->where('ultraviolets.id_share_line', $id)
            ->where('ultraviolets.id_production', $idp)
            ->where('ultraviolets.id_label', $idl)
            ->where('ultraviolets.status_sorting', 1)
            ->whereIn('ultraviolets.id', [$arrayData])
            //->whereNotIn('ultraviolets.status',[92, 93, 94, 95, 96, 97, 98, 99])
            ->whereNotIn('ultraviolets.status_ultraviolet', [92, 93, 94, 95, 96, 97, 98, 99])
            ->first();
        $updateHistoryPrint[] = [
            'name_history' => 'Print Finish Ultraviolet',
            'content_history' => 'Print Finish Ultraviolet - By Product '.$printAllFinishLabel->produk_bahan_baku.', Label '.$printAllFinishLabel->label_ultraviolet.', '.$printAllFinishLabel->hasil_bagi_karung.' Karung.',
            'alert_history' => 'info',
            'action_history' => 'printer-fill',
            'status' => 1,
            'created_by' => Auth::user()->id,
            'created_at' => Carbon::now(),
            'updated_by' => Auth::user()->id,
            'updated_at' => Carbon::now(),
        ];
        for ($value = 0; $value < $printAllFinishLabel->hasil_bagi_karung; $value++) {
            $explodedLabelNew = DB::table('ultraviolets')
                ->where('ultraviolets.id_share_line', $id)
                ->where('ultraviolets.id_production', $idp)
                ->where('ultraviolets.id_label', $idl)
                ->where('ultraviolets.status_sorting', 1)
                ->where('ultraviolets.id', $arrayData)
                //->whereNotIn('ultraviolets.status',[92, 93, 94, 95, 96, 97, 98, 99])
                ->whereNotIn('ultraviolets.status_ultraviolet', [92, 93, 94, 95, 96, 97, 98, 99])
                ->pluck('ultraviolets.label_ultraviolet')
                ->first();
            $explodedLabelBarcodeNew = DB::table('ultraviolets')
                ->where('ultraviolets.id_share_line', $id)
                ->where('ultraviolets.id_production', $idp)
                ->where('ultraviolets.id_label', $idl)
                ->where('ultraviolets.status_sorting', 1)
                ->where('ultraviolets.id', $arrayData)
                //->whereNotIn('ultraviolets.status',[92, 93, 94, 95, 96, 97, 98, 99])
                ->whereNotIn('ultraviolets.status_ultraviolet', [92, 93, 94, 95, 96, 97, 98, 99])
                ->pluck('ultraviolets.label_ultraviolet_barcode')
                ->first();
            $explodedProductNew = DB::table('ultraviolets')
                ->where('ultraviolets.id_share_line', $id)
                ->where('ultraviolets.id_production', $idp)
                ->where('ultraviolets.id_label', $idl)
                ->where('ultraviolets.status_sorting', 1)
                ->where('ultraviolets.id', $arrayData)
                //->whereNotIn('ultraviolets.status',[92, 93, 94, 95, 96, 97, 98, 99])
                ->whereNotIn('ultraviolets.status_ultraviolet', [92, 93, 94, 95, 96, 97, 98, 99])
                ->pluck('ultraviolets.produk_bahan_baku')
                ->first();
            $explodedWeightNew = DB::table('ultraviolets')
                ->where('ultraviolets.id_share_line', $id)
                ->where('ultraviolets.id_production', $idp)
                ->where('ultraviolets.id_label', $idl)
                ->where('ultraviolets.status_sorting', 1)
                ->where('ultraviolets.id', $arrayData)
                //->whereNotIn('ultraviolets.status',[92, 93, 94, 95, 96, 97, 98, 99])
                ->whereNotIn('ultraviolets.status_ultraviolet', [92, 93, 94, 95, 96, 97, 98, 99])
                ->pluck('ultraviolets.ketentuan_karung')
                ->first();
            $dataReturnLabel[] = [
                'produk_bahan_baku' => $explodedProductNew,
                'ketentuan_karung' => number_format($explodedWeightNew, 0),
                'label_ultraviolet' => $explodedLabelNew.'/'.$value + 1,
                'label_ultraviolet_barcode' => $explodedLabelBarcodeNew.$value + 1,
            ];
        }
        DB::table('histories')->insert($updateHistoryPrint);

        return view('produksi/share-line/print-semua-finish-ultraviolet', compact('printAllFinishLabel'))->with('dataReturnLabel', json_encode($dataReturnLabel, true));
    }

    public function print_reject_ultraviolet(Request $request, $id, $idp, $idl, $data /* ,$total_weight,$product */)
    {
        $pluck_label = DB::table('labels')
            ->where('labels.id', $idl)
            ->pluck('labels.label')
            ->first();
        /* $newData = str_replace('-',',',$data);
         $arrayData = explode(',',$newData); */
        $arrayData = $data;
        $printAllRejectLabel = DB::table('ultraviolets')
            ->join('labels', 'labels.id', 'ultraviolets.id_label')
            ->join('raw_materials', 'raw_materials.id', 'labels.id_bahan_baku')
            ->select('ultraviolets.*', 'raw_materials.nama_bahan_baku')
            ->where('ultraviolets.id_share_line', $id)
            ->where('ultraviolets.id_production', $idp)
            ->where('ultraviolets.id_label', $idl)
            ->where('ultraviolets.status_sorting', 0)
            ->whereIn('ultraviolets.id', [$arrayData])
            //->whereNotIn('ultraviolets.status',[92, 93, 94, 95, 96, 97, 98, 99])
            ->whereNotIn('ultraviolets.status_ultraviolet', [92, 93, 94, 95, 96, 97, 98, 99])
            ->get();
        DB::table('histories')->insert([
            'name_history' => 'Print Reject Ultraviolet',
            'content_history' => 'Print Reject Ultraviolet - Label '.$pluck_label.', No Karung '.$data,
            'alert_history' => 'info',
            'action_history' => 'printer-fill',
            'status' => 1,
            'created_by' => Auth::user()->id,
            'created_at' => Carbon::now(),
            'updated_by' => Auth::user()->id,
            'updated_at' => Carbon::now(),
        ]);

        return view('produksi/share-line/print-semua-reject-ultraviolet', compact('printAllRejectLabel'));
    }

    public function print_reject_product_ultraviolet(Request $request, $id, $idp, $idl, $data /* ,$total_weight,$product */)
    {
        $pluck_label = DB::table('labels')
            ->where('labels.id', $idl)
            ->pluck('labels.label')
            ->first();
        /* $newData = str_replace('-',',',$data);
         $arrayData = explode(',',$newData); */
        $arrayData = $data;
        $printAllRejectLabel = DB::table('ultraviolets')
            ->join('labels', 'labels.id', 'ultraviolets.id_label')
            ->join('raw_materials', 'raw_materials.id', 'labels.id_bahan_baku')
            ->select('ultraviolets.*', 'raw_materials.nama_bahan_baku')
            ->where('ultraviolets.id_share_line', $id)
            ->where('ultraviolets.id_production', $idp)
            ->where('ultraviolets.id_label', $idl)
            ->where('ultraviolets.status_sorting', 0)
            ->whereIn('ultraviolets.id', [$arrayData])
            //->whereNotIn('ultraviolets.status',[92, 93, 94, 95, 96, 97, 98, 99])
            ->whereNotIn('ultraviolets.status_ultraviolet', [92, 93, 94, 95, 96, 97, 98, 99])
            ->get();
        DB::table('histories')->insert([
            'name_history' => 'Print Reject Ultraviolet',
            'content_history' => 'Print Reject Ultraviolet - Label '.$pluck_label.', No Karung '.$data,
            'alert_history' => 'info',
            'action_history' => 'printer-fill',
            'status' => 1,
            'created_by' => Auth::user()->id,
            'created_at' => Carbon::now(),
            'updated_by' => Auth::user()->id,
            'updated_at' => Carbon::now(),
        ]);

        return view('produksi/share-line/print-semua-reject-ultraviolet', compact('printAllRejectLabel'));
    }

    public function print_not_ultraviolet(Request $request, $id, $idp, $idl, $data /* ,$total_weight,$product */)
    {
        $pluck_label = DB::table('labels')
            ->where('labels.id', $idl)
            ->pluck('labels.label')
            ->first();
        if (str_contains($data, '-')) {
            $newData = str_replace('-', ',', $data);
            $arrayData = explode(',', $newData);
        } else {
            $arrayData[] = $data;
        }
        $printAllNotUltravioletLabel = DB::table('ultraviolets')
            ->join('labels', 'labels.id', 'ultraviolets.id_label')
            ->join('raw_materials', 'raw_materials.id', 'labels.id_bahan_baku')
            ->select('ultraviolets.*', 'raw_materials.nama_bahan_baku')
            ->where('ultraviolets.id_share_line', $id)
            ->where('ultraviolets.id_production', $idp)
            ->where('ultraviolets.id_label', $idl)
            ->whereIn('ultraviolets.id', $arrayData)
            ->get();
        foreach ($printAllNotUltravioletLabel as $key => $printAllNotUltravioletLabel) {
            if ($printAllNotUltravioletLabel->status_sorting == 1) {
                for ($value = 0; $value < $printAllNotUltravioletLabel->hasil_bagi_karung; $value++) {
                    $explodedLabelNew = DB::table('ultraviolets')
                        ->where('ultraviolets.id_share_line', $id)
                        ->where('ultraviolets.id_production', $idp)
                        ->where('ultraviolets.id_label', $idl)
                        ->where('ultraviolets.status_sorting', 1)
                        ->where('ultraviolets.id', $arrayData)
                        ->whereIn('ultraviolets.status_ultraviolet', [95])
                        ->pluck('ultraviolets.label_ultraviolet')
                        ->first();
                    $explodedLabelBarcodeNew = DB::table('ultraviolets')
                        ->where('ultraviolets.id_share_line', $id)
                        ->where('ultraviolets.id_production', $idp)
                        ->where('ultraviolets.id_label', $idl)
                        ->where('ultraviolets.status_sorting', 1)
                        ->where('ultraviolets.id', $arrayData)
                        ->whereIn('ultraviolets.status_ultraviolet', [95])
                        ->pluck('ultraviolets.label_ultraviolet_barcode')
                        ->first();
                    $explodedProductNew = DB::table('ultraviolets')
                        ->where('ultraviolets.id_share_line', $id)
                        ->where('ultraviolets.id_production', $idp)
                        ->where('ultraviolets.id_label', $idl)
                        ->where('ultraviolets.status_sorting', 1)
                        ->where('ultraviolets.id', $arrayData)
                        ->whereIn('ultraviolets.status_ultraviolet', [95])
                        ->pluck('ultraviolets.produk_bahan_baku')
                        ->first();
                    $explodedWeightNew = DB::table('ultraviolets')
                        ->where('ultraviolets.id_share_line', $id)
                        ->where('ultraviolets.id_production', $idp)
                        ->where('ultraviolets.id_label', $idl)
                        ->where('ultraviolets.status_sorting', 1)
                        ->where('ultraviolets.id', $arrayData)
                        ->whereIn('ultraviolets.status_ultraviolet', [95])
                        ->pluck('ultraviolets.ketentuan_karung')
                        ->first();
                    $dataReturnLabel[] = [
                        'produk_bahan_baku' => $explodedProductNew,
                        'ketentuan_karung' => number_format($explodedWeightNew, 0),
                        'label_ultraviolet' => $explodedLabelNew.'/'.$value + 1,
                        'label_ultraviolet_barcode' => $explodedLabelBarcodeNew.$value + 1,
                    ];
                }
            } else {
                $dataReturnLabel[] = [
                    'produk_bahan_baku' => $printAllNotUltravioletLabel->produk_bahan_baku,
                    'label_ultraviolet' => $printAllNotUltravioletLabel->label_ultraviolet,
                    'label_ultraviolet_barcode' => $printAllNotUltravioletLabel->label_ultraviolet_barcode,
                ];
            }
        }
        DB::table('histories')->insert([
            'name_history' => 'Print Not Ultraviolet',
            'content_history' => 'Print Bukan Ultraviolet - Label '.$pluck_label.', No Karung '.$data,
            'alert_history' => 'info',
            'action_history' => 'printer-fill',
            'status' => 1,
            'created_by' => Auth::user()->id,
            'created_at' => Carbon::now(),
            'updated_by' => Auth::user()->id,
            'updated_at' => Carbon::now(),
        ]);

        return view('produksi/share-line/print-semua-bukan-ultraviolet', compact('printAllNotUltravioletLabel'))->with('dataReturnLabel', json_encode($dataReturnLabel, true));
    }

    public function destroy(Request $request, $id, $idp, $idl, $sid, $zid)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $pluck_label = DB::table('labels')
                    ->where('labels.id', $idl)
                    ->pluck('labels.label')
                    ->first();
                $pluck_ultraviolet = DB::table('ultraviolets')
                    ->where('ultraviolets.id', $zid)
                    ->where('ultraviolets.id_share_line', $id)
                    ->where('ultraviolets.id_production', $idp)
                    ->where('ultraviolets.id_label', $idl)
                    ->where('ultraviolets.produk_bahan_baku', $sid)
                    ->pluck('ultraviolets.status_sorting')
                    ->first();
                if ($pluck_ultraviolet == 1 || $pluck_ultraviolet == 0) {
                    $updateSorting = DB::table('sortings')
                        ->where('sortings.id_share_line', $id)
                        ->where('sortings.id_production', $idp)
                        ->where('sortings.id_label', $idl)
                        ->where('sortings.produk_bahan_baku', $sid)
                        ->where('sortings.status_sorting', $pluck_ultraviolet)
                        ->whereNot('sortings.status', 1)
                        ->update([
                            'status' => 0,
                            'updated_by' => Auth::user()->id,
                            'updated_at' => Carbon::now(),
                        ]);
                    $checkDataTracing = DB::table('cuttings')
                        ->where('cuttings.id_share_line', $id)
                        ->where('cuttings.id_production', $idp)
                        ->where('cuttings.id_label', $idl)
                        ->where('cuttings.produk_bahan_baku', $sid)
                        ->where('cuttings.status_sorting', 1)
                        //->whereIn('cuttings.status', [4])
                        ->whereIn('cuttings.status', [3, 9])
                        ->whereNot('cuttings.finish_tracing', null)
                        ->whereNot('cuttings.reject_tracing', null)
                        ->pluck('cuttings.produk_bahan_baku')
                        ->first();
                    $checkDataMushroomCutting = DB::table('cuttings')
                        ->where('cuttings.id_share_line', $id)
                        ->where('cuttings.id_production', $idp)
                        ->where('cuttings.id_label', $idl)
                        ->where('cuttings.produk_bahan_baku', $sid)
                        ->where('cuttings.status_sorting', 0)
                        ->where('cuttings.finish_tracing', null)
                        ->where('cuttings.reject_tracing', null)
                        //->whereIn('cuttings.status', [6])
                        ->whereIn('cuttings.status', [3, 9])
                        ->whereNot('cuttings.produk_bahan_baku', 'LIKE', '%Debu Ayakan%')
                        ->pluck('cuttings.produk_bahan_baku')
                        ->first();
                    if ($checkDataTracing) {
                        $updateCutting = DB::table('cuttings')
                            ->where('cuttings.id_share_line', $id)
                            ->where('cuttings.id_production', $idp)
                            ->where('cuttings.id_label', $idl)
                            ->where('cuttings.produk_bahan_baku', $sid)
                            ->where('cuttings.status_sorting', 1)
                            ->whereNot('cuttings.finish_tracing', null)
                            ->whereNot('cuttings.reject_tracing', null)
                            ->whereNotIn('cuttings.status', [2, 5, 6])
                            ->update([
                                'status' => 4,
                                'updated_by' => Auth::user()->id,
                                'updated_at' => Carbon::now(),
                            ]);
                    } elseif ($checkDataMushroomCutting) {
                        $updateCutting = DB::table('cuttings')
                            ->where('cuttings.id_share_line', $id)
                            ->where('cuttings.id_production', $idp)
                            ->where('cuttings.id_label', $idl)
                            ->where('cuttings.produk_bahan_baku', $sid)
                            ->where('cuttings.status_sorting', 0)
                            ->where('cuttings.finish_tracing', null)
                            ->where('cuttings.reject_tracing', null)
                            ->whereNotIn('cuttings.status', [1, 2, 4, 5])
                            ->update([
                                'status' => 6,
                                'updated_by' => Auth::user()->id,
                                'updated_at' => Carbon::now(),
                            ]);
                    } else {
                        $updateCutting = DB::table('cuttings')
                            ->where('cuttings.id_share_line', $id)
                            ->where('cuttings.id_production', $idp)
                            ->where('cuttings.id_label', $idl)
                            ->where('cuttings.produk_bahan_baku', $sid)
                            ->where('cuttings.status_sorting', 1)
                            ->where('cuttings.finish_tracing', null)
                            ->where('cuttings.reject_tracing', null)
                            ->whereNotIn('cuttings.status', [2, 4, 5, 6])
                            ->update([
                                'status' => 1,
                                'updated_by' => Auth::user()->id,
                                'updated_at' => Carbon::now(),
                            ]);
                    }
                    if ($updateSorting) {
                        $historyUpdateSorting = DB::table('histories')->insert([
                            'name_history' => 'Update Sorting',
                            'content_history' => 'Update Sortir - '.$pluck_label.' - '.$sid,
                            'alert_history' => 'warning',
                            'action_history' => 'edit',
                            'status' => 1,
                            'created_by' => Auth::user()->id,
                            'created_at' => Carbon::now(),
                            'updated_by' => Auth::user()->id,
                            'updated_at' => Carbon::now(),
                        ]);
                    } elseif ($updateCutting) {
                        $historyUpdateCutting = DB::table('histories')->insert([
                            'name_history' => 'Update Cutting',
                            'content_history' => 'Update Cutting - '.$pluck_label.' - '.$sid,
                            'alert_history' => 'warning',
                            'action_history' => 'edit',
                            'status' => 1,
                            'created_by' => Auth::user()->id,
                            'created_at' => Carbon::now(),
                            'updated_by' => Auth::user()->id,
                            'updated_at' => Carbon::now(),
                        ]);
                    }
                }
                $deleteUV = DB::table('ultraviolets')
                    //->where('ultraviolets.id',$zid)
                    ->where('ultraviolets.id_share_line', $id)
                    ->where('ultraviolets.id_production', $idp)
                    ->where('ultraviolets.id_label', $idl)
                    ->where('ultraviolets.produk_bahan_baku', $sid)
                    ->delete();
                $deleteRejectUV = DB::table('ultraviolets')
                    /* ->where('ultraviolets.id',$zid) */
                    ->where('ultraviolets.id_share_line', $id)
                    ->where('ultraviolets.id_production', $idp)
                    ->where('ultraviolets.id_label', $idl)
                    ->where('ultraviolets.produk_bahan_baku', 'Jamur UV '.$sid)
                    ->delete();
                if ($deleteUV) {
                    DB::table('histories')->insert([
                        'name_history' => 'Delete Ultraviolet',
                        'content_history' => 'Delete Ultraviolet - '.$pluck_label.' - '.$sid,
                        'alert_history' => 'danger',
                        'action_history' => 'trash',
                        'status' => 1,
                        'created_by' => Auth::user()->id,
                        'created_at' => Carbon::now(),
                        'updated_by' => Auth::user()->id,
                        'updated_at' => Carbon::now(),
                    ]);

                    return json_encode(['code' => 1, 'message' => 'Hapus Ultraviolet berhasil. Label. : '.$pluck_label.' - '.$sid]);
                } else {
                    return json_encode(['code' => 0, 'message' => 'Ultraviolet gagal dihapus, mohon coba sekali lagi.']);
                }
            } else {
                return redirect()
                    ->back()
                    ->with('danger', 'Akses tidak diijinkan!');
            }
        } elseif ($this->role() == 'redirect') {
            return redirect()
                ->route('dashboard')
                ->with('warning', 'Anda tidak diperbolehkan masuk ke Produksi Harian!');
        } else {
            Auth::Logout();

            return redirect()
                ->route('auth-login')
                ->with('info', 'Akun Anda tidak diperbolehkan masuk kedalam sistem.');
        }
    }

    public function by_product(Request $request, $id, $idp, $idl)
    {
        if ($this->role() == 'grant') {
            $initialsName = Auth::user()->name;
            $name_array = explode(' ', trim($initialsName));
            $firstName = $name_array[0];
            $lastName = $name_array[count($name_array) - 1];
            $dataShareLine = DB::table('share_lines')
                ->where('share_lines.id', $id)
                ->first();
            $dataUltraviolet = DB::table('productions')
                ->join('users as users1', 'users1.id', 'productions.created_by')
                ->join('labels', 'labels.id', 'productions.id_label')
                ->join('suppliers', 'suppliers.id', 'labels.id_supplier')
                ->join('raw_materials', 'raw_materials.id', 'labels.id_bahan_baku')
                ->select('productions.*', 'labels.label', 'raw_materials.kode_bahan_baku', 'raw_materials.nama_bahan_baku', 'suppliers.nama_supplier', 'suppliers.kode_supplier', 'users1.name as created_by')
                ->where('productions.id', $idp)
                ->where('productions.id_label', $idl)
                ->first();
            $checkDataSorting = DB::table('sortings')
                ->select('sortings.*')
                ->where('sortings.id_share_line', $id)
                ->where('sortings.id_production', $idp)
                ->where('sortings.id_label', $idl)
                ->first();
            $checkDataUltraviolet = DB::table('ultraviolets')
                ->select('ultraviolets.*')
                ->where('ultraviolets.id_share_line', $id)
                ->where('ultraviolets.id_production', $idp)
                ->where('ultraviolets.id_label', $idl)
                ->first();
            if (! $checkDataUltraviolet) {
                return redirect()
                    ->route('ultraviolet', ['id' => $id, 'idp' => $idp, 'idl' => $idl])
                    ->with('danger', 'Data Ultraviolet belum terisi. Mohon isi data terlebih dahulu.');
            } elseif (! $checkDataSorting) {
                return redirect()
                    ->route('sortir', ['id' => $id, 'idp' => $idp, 'idl' => $idl])
                    ->with('danger', 'Data Sortir belum terisi. Mohon isi data terlebih dahulu.');
            } else {
                if (! $dataUltraviolet) {
                    return redirect()
                        ->route('transfer-produksi')
                        ->with('danger', 'Data Incoming, Transfer, Pre-Cracking, dan Cracking belum terisi. Mohon isi data terlebih dahulu.');
                } elseif (! $dataShareLine) {
                    return redirect()
                        ->route('share-line')
                        ->with('danger', 'Data Share Line belum terisi.');
                } else {
                    return view('produksi/share-line/by-product', compact('firstName', 'lastName', 'dataShareLine', 'dataUltraviolet'));
                }
            }
        } elseif ($this->role() == 'redirect') {
            return redirect()
                ->route('dashboard')
                ->with('warning', 'Anda tidak diperbolehkan masuk ke Produksi Harian!');
        } else {
            Auth::Logout();

            return redirect()
                ->route('auth-login')
                ->with('info', 'Akun Anda tidak diperbolehkan masuk kedalam sistem.');
        }
    }

    public function count_finish_by_product(Request $request, $id, $idp, $idl)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $countTotalFinishUltraviolet = DB::table('ultraviolets')
                    ->select('ultraviolets.*')
                    ->where('ultraviolets.id_share_line', $id)
                    ->where('ultraviolets.id_production', $idp)
                    ->where('ultraviolets.id_label', $idl)
                    ->where('ultraviolets.status_sorting', 1)
                    ->where('ultraviolets.status_final', 1)
                    //->whereNotIn('ultraviolets.status',[92, 93, 94, 95, 96, 97, 98, 99])
                    ->whereNotIn('ultraviolets.status_ultraviolet', [92, 93, 94, 95, 96, 97, 98, 99])
                    ->count();
                if ($countTotalFinishUltraviolet) {
                    return json_encode(['code' => 1, 'count' => $countTotalFinishUltraviolet]);
                } else {
                    return json_encode(['code' => 0, 'count' => '0']);
                }
            } else {
                return redirect()
                    ->back()
                    ->with('danger', 'Akses tidak diijinkan!');
            }
        } elseif ($this->role() == 'redirect') {
            return redirect()
                ->route('dashboard')
                ->with('warning', 'Anda tidak diperbolehkan masuk ke Produksi Harian!');
        } else {
            Auth::Logout();

            return redirect()
                ->route('auth-login')
                ->with('info', 'Akun Anda tidak diperbolehkan masuk kedalam sistem.');
        }
    }

    public function count_reject_by_product(Request $request, $id, $idp, $idl)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $countTotalRejectUltraviolet = DB::table('ultraviolets')
                    ->select('ultraviolets.*')
                    ->where('ultraviolets.id_share_line', $id)
                    ->where('ultraviolets.id_production', $idp)
                    ->where('ultraviolets.id_label', $idl)
                    ->where('ultraviolets.status_sorting', 0)
                    //->whereNotIn('ultraviolets.status',[92, 93, 94, 95, 96, 97, 98, 99])
                    ->whereNotIn('ultraviolets.status_ultraviolet', [92, 93, 94, 95, 96, 97, 98, 99])
                    ->count();
                if ($countTotalRejectUltraviolet) {
                    return json_encode(['code' => 1, 'count' => $countTotalRejectUltraviolet]);
                } else {
                    return json_encode(['code' => 0, 'count' => '0']);
                }
            } else {
                return redirect()
                    ->back()
                    ->with('danger', 'Akses tidak diijinkan!');
            }
        } elseif ($this->role() == 'redirect') {
            return redirect()
                ->route('dashboard')
                ->with('warning', 'Anda tidak diperbolehkan masuk ke Produksi Harian!');
        } else {
            Auth::Logout();

            return redirect()
                ->route('auth-login')
                ->with('info', 'Akun Anda tidak diperbolehkan masuk kedalam sistem.');
        }
    }

    public function get_all_finish_by_product(Request $request, $id, $idp, $idl)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $dataFinishUltraviolet = DB::table('ultraviolets')
                    ->join('users as users1', 'users1.id', 'ultraviolets.created_by')
                    ->join('productions', 'productions.id', 'ultraviolets.id_production')
                    ->join('share_lines', 'share_lines.id', 'ultraviolets.id_share_line')
                    ->select('ultraviolets.id', 'ultraviolets.no_bagian', 'ultraviolets.produk_bahan_baku', 'ultraviolets.ketentuan_karung', 'ultraviolets.sisa_hasil_berat', 'ultraviolets.hasil_bagi_karung', 'ultraviolets.label_ultraviolet', 'ultraviolets.label_ultraviolet_barcode', 'ultraviolets.created_at', 'users1.name as created_by')
                    ->where('ultraviolets.status_sorting', 1)
                    ->where('ultraviolets.id_share_line', $id)
                    ->where('ultraviolets.id_production', $idp)
                    ->where('ultraviolets.id_label', $idl)
                    ->where('ultraviolets.status_final', 1)
                    //->whereNotIn('ultraviolets.status',[92, 93, 94, 95, 96, 97, 98, 99])
                    ->whereNotIn('ultraviolets.status_ultraviolet', [92, 93, 94, 95, 96, 97, 98, 99]);

                return Datatables::of($dataFinishUltraviolet)
                    ->addIndexColumn()
                    ->addColumn('product', function ($row) {
                        $dataFinishUltraviolet['id'] = $row->id;
                        $dataFinishUltraviolet['no_bagian'] = $row->no_bagian;
                        $dataFinishUltraviolet['produk_bahan_baku'] = $row->produk_bahan_baku;

                        return view('components.production.by-product.finish.product', $dataFinishUltraviolet);
                    })
                    ->addColumn('label', function ($row) {
                        $dataFinishUltraviolet['id'] = $row->id;
                        $dataFinishUltraviolet['no_bagian'] = $row->no_bagian;
                        $dataFinishUltraviolet['label_ultraviolet'] = $row->label_ultraviolet;
                        $dataFinishUltraviolet['ketentuan_karung'] = $row->ketentuan_karung;
                        $dataFinishUltraviolet['hasil_bagi_karung'] = $row->hasil_bagi_karung;

                        return view('components.production.by-product.finish.label', $dataFinishUltraviolet);
                    })
                    ->addColumn('sisa_hasil', function ($row) {
                        $dataFinishUltraviolet['id'] = $row->id;
                        $dataFinishUltraviolet['no_bagian'] = $row->no_bagian;
                        $dataFinishUltraviolet['sisa_hasil_berat'] = $row->sisa_hasil_berat;

                        return view('components.production.by-product.finish.sisa-hasil', $dataFinishUltraviolet);
                    })
                    ->addColumn('keterangan', function ($row) {
                        $dataFinishUltraviolet['created_by'] = $row->created_by;
                        $dataFinishUltraviolet['created_at'] = $row->created_at;

                        return view('components.production.by-product.finish.date', $dataFinishUltraviolet);
                    })
                    ->addColumn('action', function ($row) {
                        $dataFinishUltraviolet['id'] = $row->id;
                        $dataFinishUltraviolet['no_bagian'] = $row->no_bagian;

                        return view('components.production.by-product.finish.button-action', $dataFinishUltraviolet);
                    })
                    ->rawColumns(['product', 'label', 'sisa_hasil', 'keterangan', 'action'])
                    ->escapeColumns([])
                    ->make();
            } else {
                return redirect()
                    ->back()
                    ->with('danger', 'Akses tidak diijinkan!');
            }
        } elseif ($this->role() == 'redirect') {
            return redirect()
                ->route('dashboard')
                ->with('warning', 'Anda tidak diperbolehkan masuk ke Produksi Harian!');
        } else {
            Auth::Logout();

            return redirect()
                ->route('auth-login')
                ->with('info', 'Akun Anda tidak diperbolehkan masuk kedalam sistem.');
        }
    }

    public function get_all_reject_by_product(Request $request, $id, $idp, $idl)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $dataFinishUltraviolet = DB::table('ultraviolets')
                    ->join('users as users1', 'users1.id', 'ultraviolets.created_by')
                    ->join('productions', 'productions.id', 'ultraviolets.id_production')
                    ->join('share_lines', 'share_lines.id', 'ultraviolets.id_share_line')
                    ->select('ultraviolets.id', 'ultraviolets.no_bagian', 'ultraviolets.produk_bahan_baku', 'ultraviolets.ketentuan_karung', 'ultraviolets.berat_netto_ultraviolet', 'ultraviolets.label_ultraviolet', 'ultraviolets.label_ultraviolet_barcode', 'ultraviolets.created_at', 'ultraviolets.status', 'users1.name as created_by')
                    ->where('ultraviolets.status_sorting', 0)
                    ->where('ultraviolets.id_share_line', $id)
                    ->where('ultraviolets.id_production', $idp)
                    ->where('ultraviolets.id_label', $idl)
                    ->whereNot('ultraviolets.produk_bahan_baku', 'NOT LIKE', '%Jamur UV%')
                    //->whereNotIn('ultraviolets.status',[92, 93, 94, 95, 96, 97, 98, 99])
                    ->whereNotIn('ultraviolets.status_ultraviolet', [92, 93, 94, 95, 96, 97, 98, 99]);

                return Datatables::of($dataFinishUltraviolet)
                    ->addIndexColumn()
                    ->addColumn('check', function ($row) {
                        $dataFinishUltraviolet['id'] = $row->id;
                        $dataFinishUltraviolet['no_bagian'] = $row->no_bagian;
                        $dataFinishUltraviolet['produk_bahan_baku'] = $row->produk_bahan_baku;
                        $dataFinishUltraviolet['status'] = 'ultraviolet';

                        return view('components.production.by-product.reject.check', $dataFinishUltraviolet);
                    })
                    ->addColumn('label', function ($row) {
                        $dataFinishUltraviolet['id'] = $row->id;
                        $dataFinishUltraviolet['no_bagian'] = $row->no_bagian;
                        $dataFinishUltraviolet['label_ultraviolet'] = $row->label_ultraviolet;
                        //$dataFinishUltraviolet['ketentuan_karung'] = $row->ketentuan_karung;
                        return view('components.production.by-product.reject.label', $dataFinishUltraviolet);
                    })
                    ->addColumn('product', function ($row) {
                        $dataFinishUltraviolet['id'] = $row->id;
                        $dataFinishUltraviolet['no_bagian'] = $row->no_bagian;
                        $dataFinishUltraviolet['produk_bahan_baku'] = $row->produk_bahan_baku;

                        return view('components.production.by-product.reject.product', $dataFinishUltraviolet);
                    })
                    ->addColumn('netto', function ($row) {
                        $dataFinishUltraviolet['id'] = $row->id;
                        $dataFinishUltraviolet['no_bagian'] = $row->no_bagian;
                        $dataFinishUltraviolet['berat_netto_ultraviolet'] = $row->berat_netto_ultraviolet;

                        return view('components.production.by-product.reject.netto', $dataFinishUltraviolet);
                    })
                    ->rawColumns(['check', 'label', 'product', 'netto'])
                    ->escapeColumns([])
                    ->make();
            } else {
                return redirect()
                    ->back()
                    ->with('danger', 'Akses tidak diijinkan!');
            }
        } elseif ($this->role() == 'redirect') {
            return redirect()
                ->route('dashboard')
                ->with('warning', 'Anda tidak diperbolehkan masuk ke Produksi Harian!');
        } else {
            Auth::Logout();

            return redirect()
                ->route('auth-login')
                ->with('info', 'Akun Anda tidak diperbolehkan masuk kedalam sistem.');
        }
    }

    public function get_all_sorting_cutting_by_product(Request $request, $id, $idp, $idl)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $dataRejectUltraviolet = DB::table('ultraviolets')
                    ->join('productions', 'productions.id', 'ultraviolets.id_production')
                    ->join('share_lines', 'share_lines.id', 'ultraviolets.id_share_line')
                    ->select('ultraviolets.*')
                    ->where('ultraviolets.status_sorting', 0)
                    ->where('ultraviolets.id_share_line', $id)
                    ->where('ultraviolets.id_production', $idp)
                    ->where('ultraviolets.id_label', $idl)
                    ->where('ultraviolets.produk_bahan_baku', 'NOT LIKE', '%Jamur UV%')
                    //->whereNotIn('ultraviolets.status',[92, 93, 94, 95, 96, 97, 98, 99])
                    ->whereNotIn('ultraviolets.status_ultraviolet', [92, 93, 94, 95, 96, 97, 98, 99])
                    ->get();
                $getLastIDUltraviolet = DB::table('ultraviolets')
                    ->where('ultraviolets.id_share_line', $id)
                    ->where('ultraviolets.id_production', $idp)
                    ->where('ultraviolets.id_label', $idl)
                    ->where('ultraviolets.produk_bahan_baku', 'LIKE', '%Jamur UV%')
                    //->whereNotIn('ultraviolets.status',[92, 93, 94, 95, 96, 97, 98, 99])
                    ->whereNotIn('ultraviolets.status_ultraviolet', [92, 93, 94, 95, 96, 97, 98, 99])
                    ->latest('ultraviolets.no_bagian')
                    ->pluck('ultraviolets.no_bagian')
                    ->first();
                $dataRejectSorting = DB::table('share_lines')
                    ->join('productions', 'productions.id', 'share_lines.id_production')
                    ->join('sortings', 'sortings.id_share_line', 'share_lines.id')
                    ->select('sortings.*')
                    ->where('sortings.status_sorting', 0)
                    ->where('sortings.id_share_line', $id)
                    ->where('sortings.id_production', $idp)
                    ->where('sortings.id_label', $idl)
                    ->whereIn('sortings.status', [0])
                    ->groupBy('sortings.produk_bahan_baku')
                    ->get();
                $dataRejectCutting = DB::table('share_lines')
                    ->join('productions', 'productions.id', 'share_lines.id_production')
                    ->join('cuttings', 'cuttings.id_share_line', 'share_lines.id')
                    ->select('cuttings.*')
                    ->where('cuttings.status_sorting', 0)
                    ->where('cuttings.id_share_line', $id)
                    ->where('cuttings.id_production', $idp)
                    ->where('cuttings.id_label', $idl)
                    ->whereIn('cuttings.status', [1])
                    ->groupBy('cuttings.produk_bahan_baku')
                    ->get();
                $dataRejectArray = [];
                $dataRejectArray = array_fill_keys(array_keys($dataRejectArray), 0);
                foreach ($dataRejectCutting as $key => $dataRejectCutting) {
                    array_push($dataRejectArray, [
                        'produk_bahan_baku' => $dataRejectCutting->produk_bahan_baku,
                        'status_sorting' => $dataRejectCutting->status_sorting,
                    ]);
                }
                foreach ($dataRejectSorting as $key => $dataRejectSorting) {
                    array_push($dataRejectArray, [
                        'produk_bahan_baku' => $dataRejectSorting->produk_bahan_baku,
                        'status_sorting' => $dataRejectSorting->status_sorting,
                    ]);
                }
                $lastKeyReject = 0;
                $lastKeyUVReject = 0;
                if ($dataRejectUltraviolet) {
                    foreach ($dataRejectUltraviolet as $key => $dataRejectUltraviolet) {
                        $newKey = $key + 1;
                        $check =
                            '
                    <div class="custom-control custom-control-sm custom-checkbox">
                        <input class="sorting-cutting-reject-check-'.$dataRejectUltraviolet->no_bagian.' checker sorting-cutting-reject-checker custom-control-input form-control" data-id="'.
                            $dataRejectUltraviolet->id.
                            '" data-idx="'.
                            $dataRejectUltraviolet->no_bagian.
                            '" data-products="'.
                            $dataRejectUltraviolet->produk_bahan_baku.
                            '" data-status="sorting" id="sorting-cutting-reject-check-'.
                            $dataRejectUltraviolet->id.
                            '" name="check[]" type="checkbox">
                        <label class="custom-control-label" for="sorting-cutting-reject-check-'.
                            $dataRejectUltraviolet->no_bagian.
                            '"></label>
                    </div>
                    ';
                        $labelUltraviolets =
                            '
                        <b class="label" id="label-'.
                            $dataRejectUltraviolet->no_bagian.
                            '">'.
                            $dataRejectUltraviolet->label_ultraviolet.
                            '</b>
                    ';
                        $productLists =
                            '
                        <b class="product-name" id="product-name-'.
                            $dataRejectUltraviolet->no_bagian.
                            '">'.
                            $dataRejectUltraviolet->produk_bahan_baku.
                            '</b>
                    ';
                        $totalWeights =
                            '
                        <input class="print-value" data-id="'.
                            $dataRejectUltraviolet->id.
                            '" data-idx="'.
                            $dataRejectUltraviolet->no_bagian.
                            '" data-status-sorting="'.
                            $dataRejectUltraviolet->status_sorting.
                            '" hidden id="print-value" type="hidden">
                        <b class="total-weight" id="total-weight-'.
                            $dataRejectUltraviolet->no_bagian.
                            '">'.
                            $dataRejectUltraviolet->berat_netto_ultraviolet.
                            '</b> Kg
                    ';
                        $arrayDataReject[] = [
                            'check' => $check,
                            'number' => $dataRejectUltraviolet->no_bagian,
                            'label' => $labelUltraviolets,
                            'product' => $productLists,
                            'total_weights' => $totalWeights,
                            'code' => 1,
                        ];
                        $lastKeyUVReject = $newKey + 1;
                    }
                }
                foreach ($dataRejectArray as $key => $dataRejectArray) {
                    $lastKeyUVReject = $lastKeyUVReject;
                    if ($lastKeyUVReject == 0) {
                        $newKey = $key + $lastKeyUVReject + 1 + $getLastIDUltraviolet;
                    } else {
                        $newKey = $key + $lastKeyUVReject + $getLastIDUltraviolet;
                    }
                    $dataRejectSorting = DB::table('sortings')
                        ->where('sortings.status_sorting', 0)
                        ->where('sortings.id_share_line', $id)
                        ->where('sortings.id_production', $idp)
                        ->where('sortings.id_label', $idl)
                        ->where('sortings.produk_bahan_baku', $dataRejectArray['produk_bahan_baku'])
                        ->whereIn('sortings.status', [0])
                        ->pluck('sortings.berat_netto_sorting')
                        ->sum();
                    $dataRejectCutting = DB::table('cuttings')
                        ->where('cuttings.status_sorting', 0)
                        ->where('cuttings.id_share_line', $id)
                        ->where('cuttings.id_production', $idp)
                        ->where('cuttings.id_label', $idl)
                        ->where('cuttings.produk_bahan_baku', $dataRejectArray['produk_bahan_baku'])
                        ->whereIn('cuttings.status', [1])
                        ->pluck('cuttings.berat_netto_cutting')
                        ->sum();
                    if ($dataRejectSorting && ! $dataRejectCutting) {
                        $calcReject = $dataRejectSorting;
                    } elseif ($dataRejectSorting && $dataRejectCutting) {
                        $calcReject = $dataRejectSorting + $dataRejectCutting;
                    } elseif (! $dataRejectSorting && $dataRejectCutting) {
                        $calcReject = $dataRejectCutting;
                    } else {
                        $calcReject = 0;
                    }
                    $check =
                        '
                    <div class="custom-control custom-control-sm custom-checkbox">
                        <input class="sorting-cutting-reject-check-'.$newKey.' checker sorting-cutting-reject-checker custom-control-input form-control" data-id="'.
                        $newKey.
                        '" data-idx="'.
                        $newKey.
                        '" data-products="'.
                        $dataRejectArray['produk_bahan_baku'].
                        '" data-weights="'.
                        $calcReject.
                        '" id="sorting-cutting-reject-check-'.
                        $newKey.
                        '" name="check[]" type="checkbox">
                        <label class="custom-control-label" for="sorting-cutting-reject-check-'.
                        $newKey.
                        '"></label>
                    </div>
                ';
                    $labelUltraviolets =
                        '
                    <b class="label" id="label-'.
                        $newKey.
                        '"></b>
                ';
                    $productLists =
                        '
                    <b class="product-name" id="product-name-'.
                        $newKey.
                        '">'.
                        $dataRejectArray['produk_bahan_baku'].
                        '</b>
                ';
                    $totalWeights =
                        '
                    <input class="print-value" data-id="'.
                        $newKey.
                        '" data-idx="'.
                        $newKey.
                        '" data-status-sorting="'.
                        $dataRejectArray['status_sorting'].
                        '" hidden id="print-value" type="hidden">
                    <b class="total-weight" id="total-weight-'.
                        $newKey.
                        '">'.
                        $calcReject.
                        '</b> Kg
                ';
                    $arrayDataReject[] = [
                        'check' => $check,
                        'number' => $newKey,
                        'label' => $labelUltraviolets,
                        'product' => $productLists,
                        'total_weights' => $totalWeights,
                        'code' => 1,
                    ];
                    $lastKeyReject = $newKey;
                }

                return json_encode($arrayDataReject);
            } else {
                return redirect()
                    ->back()
                    ->with('danger', 'Akses tidak diijinkan!');
            }
        } elseif ($this->role() == 'redirect') {
            return redirect()
                ->route('dashboard')
                ->with('warning', 'Anda tidak diperbolehkan masuk ke Produksi Harian!');
        } else {
            Auth::Logout();

            return redirect()
                ->route('auth-login')
                ->with('info', 'Akun Anda tidak diperbolehkan masuk kedalam sistem.');
        }
    }
}
