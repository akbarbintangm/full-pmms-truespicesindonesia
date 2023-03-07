<?php

namespace App\Http\Controllers;

use DataTables;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Str;

class CuttingController extends Controller
{
    /* NOTES */
    /*
    A. For Status Sorting for Sorting, Cutting, Reprocess, and Ultraviolets:
    0 are Rejected
    1 are Finished Good
    B. For Status in Cutting
    0 in Sorting
    1 in Cutting
    2 in Reprocess
    3 in Ultraviolets
    4 in New Product (Cutting)
    5 in Sieve Dust (Cutting)
    6 in Mushroom (Cutting)
     */

    public function role()
    {
        if (Auth::user()->role == 'SA' || Auth::user()->role == 'FIN' || Auth::user()->role == 'MO' || Auth::user()->role == 'HRD' || Auth::user()->role == 'AUD' || Auth::user()->role == 'KW' || Auth::user()->role == 'AWH' || Auth::user()->role == 'KP' || Auth::user()->role == 'SP') {
            return 'grant';
        } elseif (Auth::user()->role == 'AP') {
            return 'grant';
        } elseif (Auth::user()->role == 'KQC' || Auth::user()->role == 'QC') {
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
            $dataForPrintCutting = DB::table('share_lines')->select('share_lines.*')->where('share_lines.id', $id)->where('share_lines.id_label', $idl)->where('share_lines.id_production', $idp)->first();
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
            $dataCutting = DB::table('productions')
                ->join('users as users1', 'users1.id', 'productions.created_by')
                ->join('labels', 'labels.id', 'productions.id_label')
                ->join('suppliers', 'suppliers.id', 'labels.id_supplier')
                ->join('raw_materials', 'raw_materials.id', 'labels.id_bahan_baku')
                ->select(
                    'productions.*',
                    'labels.label',
                    'raw_materials.kode_bahan_baku',
                    'raw_materials.nama_bahan_baku',
                    'suppliers.nama_supplier',
                    'suppliers.kode_supplier',
                    'users1.name as created_by'
                )
                ->where('productions.id', $idp)
                ->where('productions.id_label', $idl)
                ->first();
            $checkDataSorting = DB::table('sortings')
                ->select('sortings.*')
                ->where('sortings.id_share_line', $id)
                ->where('sortings.id_production', $idp)
                ->where('sortings.id_label', $idl)
                ->first();
            if (!$checkDataSorting) {
                return redirect()->route('sortir', ['id' => $id, 'idp' => $idp, 'idl' => $idl])->with('danger', 'Data Sortir belum terisi. Mohon isi data terlebih dahulu.');
            } else {
                if (!$dataCutting) {
                    return redirect()->route('transfer-produksi')->with('danger', 'Data Incoming, Transfer, Pre-Cracking, dan Cracking belum terisi. Mohon isi data terlebih dahulu.');
                } else if (!$dataShareLine) {
                    return redirect()->route('share-line')->with('danger', 'Data Share Line belum terisi.');
                } else {
                    return view('produksi/share-line/cutting', compact(
                        'firstName',
                        'lastName',
                        'dataShareLine',
                        'usersForLine',
                        'dataCutting',
                        'dataForPrintCutting'
                    ));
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

    public function get_count_cutting(Request $request, $id, $idp, $idl)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $countTotalCutting = DB::table('cuttings')
                    ->select('cuttings.*')
                    ->where('cuttings.id_share_line', $id)
                    ->where('cuttings.id_production', $idp)
                    ->where('cuttings.id_label', $idl)
                    ->count();
                if ($countTotalCutting) {
                    return json_encode(['code' => 1, 'count' => $countTotalCutting]);
                } else {
                    return json_encode(['code' => 0, 'count' => '0']);
                }
            } else {
                return redirect()->back()->with('danger', 'Akses tidak diijinkan!');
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

    public function get_finish_cutting(Request $request, $id, $idp, $idl)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $sumTotalFinishCutting = DB::table('cuttings')
                    ->where('cuttings.id_share_line', $id)
                    ->where('cuttings.id_production', $idp)
                    ->where('cuttings.id_label', $idl)
                    ->where('cuttings.status_sorting', 1)
                // ->whereIn('cuttings.status',[1,3,99])
                // ->whereNotIn('cuttings.status',[4])
                    ->where('cuttings.finish_tracing', null)
                    ->where('cuttings.reject_tracing', null)
                    ->select('cuttings.berat_netto_cutting')
                    ->pluck('cuttings.berat_netto_cutting')
                    ->sum();
                if ($sumTotalFinishCutting) {
                    return json_encode(['code' => 1, 'count' => number_format($sumTotalFinishCutting, 2)]);
                } else {
                    return json_encode(['code' => 0, 'count' => '0']);
                }
            } else {
                return redirect()->back()->with('danger', 'Akses tidak diijinkan!');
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

    public function get_reject_cutting(Request $request, $id, $idp, $idl)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $sumTotalRejectCutting = DB::table('cuttings')
                    ->where('cuttings.id_share_line', $id)
                    ->where('cuttings.id_production', $idp)
                    ->where('cuttings.id_label', $idl)
                    ->where('cuttings.status_sorting', 0)
                    ->whereNot('cuttings.status', 4)
                    ->select('cuttings.berat_netto_cutting')
                    ->pluck('cuttings.berat_netto_cutting')
                    ->sum();
                if ($sumTotalRejectCutting) {
                    return json_encode(['code' => 1, 'count' => number_format($sumTotalRejectCutting, 2)]);
                } else {
                    return json_encode(['code' => 0, 'count' => '0']);
                }
            } else {
                return redirect()->back()->with('danger', 'Akses tidak diijinkan!');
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

    public function get_shrink_cutting(Request $request, $id, $idp, $idl)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $sumTotalShrinkCutting = DB::table('cuttings')
                    ->where('cuttings.id_share_line', $id)
                    ->where('cuttings.id_production', $idp)
                    ->where('cuttings.id_label', $idl)
                    ->where('cuttings.status_sorting', 1)
                    ->whereNotIn('cuttings.status', [4, 5])
                    ->where('cuttings.finish_tracing', null)
                    ->where('cuttings.reject_tracing', null)
                    ->pluck('cuttings.susut_cutting')
                    ->sum();
                $sumTotalShrinkRejectCutting = DB::table('cuttings')
                    ->where('cuttings.id_share_line', $id)
                    ->where('cuttings.id_production', $idp)
                    ->where('cuttings.id_label', $idl)
                    ->where('cuttings.status_sorting', 0)
                    ->whereNotIn('cuttings.status', [4, 5])
                    ->where('cuttings.finish_tracing', null)
                    ->where('cuttings.reject_tracing', null)
                    ->pluck('cuttings.berat_netto_cutting')
                    ->sum();
                $sumTotalShrinkDustCutting = DB::table('cuttings')
                    ->where('cuttings.id_share_line', $id)
                    ->where('cuttings.id_production', $idp)
                    ->where('cuttings.id_label', $idl)
                    ->whereIn('cuttings.status', [5])
                    ->where('cuttings.finish_tracing', null)
                    ->where('cuttings.reject_tracing', null)
                    ->pluck('cuttings.berat_netto_cutting')
                    ->sum();
                $finalSumCutting = $sumTotalShrinkCutting - $sumTotalShrinkRejectCutting - $sumTotalShrinkDustCutting;
                if ($finalSumCutting) {
                    return json_encode(['code' => 1, 'count' => number_format($finalSumCutting, 2)]);
                } else {
                    return json_encode(['code' => 0, 'count' => '0']);
                }
            } else {
                return redirect()->back()->with('danger', 'Akses tidak diijinkan!');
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

    public function get_all_finish_cutting(Request $request, $id, $idp, $idl)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $dataFinishCutting = DB::table('cuttings')
                    ->join('users as users1', 'users1.id', 'cuttings.created_by')
                //->join('label_details','label_details.no_bagian', 'cuttings.no_bagian')
                    ->join('productions', 'productions.id', 'cuttings.id_production')
                    ->join('share_lines', 'share_lines.id', 'cuttings.id_share_line')
                    ->select(
                        'cuttings.id',
                        'cuttings.id_share_line',
                        'cuttings.id_production',
                        'cuttings.id_label',
                        'cuttings.no_bagian',
                        'cuttings.no_urut',
                        //'label_details.label_detail',
                        'cuttings.produk_bahan_baku',
                        'cuttings.berat_bruto_cutting',
                        'cuttings.berat_keranjang_cutting',
                        'cuttings.berat_netto_cutting',
                        'cuttings.susut_cutting',
                        'cuttings.total_reproses',
                        'cuttings.status_sorting',
                        'cuttings.status',
                        'cuttings.created_at',
                        'users1.name as created_by'
                    )
                    ->where('cuttings.status_sorting', 1)
                    ->where('cuttings.id_share_line', $id)
                    ->where('cuttings.id_production', $idp)
                    ->where('cuttings.id_label', $idl)
                //->where('label_details.id_label', $idl)
                    ->where('productions.id', $idp)
                    ->where('share_lines.id', $id)
                    ->where('cuttings.finish_tracing', null)
                    ->where('cuttings.reject_tracing', null)
                    ->whereNotIn('cuttings.status', [4, 5, 6]);
                return Datatables::of($dataFinishCutting)
                    ->addIndexColumn()
                /* ->addColumn('no_bagian', function ($row) {
                $data = '';
                $data .= $row->no_bagian;
                return $data;
                })
                ->addColumn('label_detail', function ($row) {
                $data = '';
                $data .= $row->label_detail;
                return $data;
                }) */
                    ->addColumn('produk_bahan_baku', function ($row) {
                        /* $data = '';
                    if($row->total_reproses == 0 || $row->total_reproses == null) {
                    $data .= $row->produk_bahan_baku . ' (Cutting)';
                    return $data;
                    } else {
                    $data .= $row->produk_bahan_baku . ' (R'.$row->total_reproses.') (Cutting)';
                    return $data;
                    } */
                        return $row->produk_bahan_baku . ' (Cutting)';
                    })
                    ->addColumn('sorting_netto', function ($row) {
                        $sortingNetto = DB::table('sortings')
                            ->select('sortings.*')
                            ->where('sortings.id_share_line', $row->id_share_line)
                            ->where('sortings.id_production', $row->id_production)
                            ->where('sortings.id_label', $row->id_label)
                        //->where('sortings.no_bagian',$row->no_bagian)
                            ->where('sortings.produk_bahan_baku', $row->produk_bahan_baku)
                        //->where('sortings.total_reproses',$row->total_reproses)
                            ->where('sortings.status_sorting', 1)
                            ->pluck('sortings.berat_netto_sorting')
                            ->sum();
                        if ($sortingNetto) {
                            $data = '';
                            $data .= '<b id="finish-netto-sorting-' . $row->id . '">' . $sortingNetto . '</b> <b>Kg</b>';
                            return $data;
                        } else {
                            $data = '0 Kg';
                            return $data;
                        }
                    })
                    ->addColumn('berat_bruto_cutting', function ($row) {
                        $dataFinishCutting['id'] = $row->id;
                        $dataFinishCutting['no_bagian'] = $row->no_bagian;
                        $dataFinishCutting['berat_bruto_cutting'] = $row->berat_bruto_cutting;
                        return view('components.production.cutting.finish.berat-bruto-cutting', $dataFinishCutting);
                    })
                    ->addColumn('berat_keranjang_cutting', function ($row) {
                        $dataFinishCutting['id'] = $row->id;
                        $dataFinishCutting['no_bagian'] = $row->no_bagian;
                        $dataFinishCutting['berat_keranjang_cutting'] = $row->berat_keranjang_cutting;
                        return view('components.production.cutting.finish.berat-keranjang-cutting', $dataFinishCutting);
                    })
                    ->addColumn('berat_netto_cutting', function ($row) {
                        $dataFinishCutting['id'] = $row->id;
                        $dataFinishCutting['no_bagian'] = $row->no_bagian;
                        $dataFinishCutting['berat_netto_cutting'] = $row->berat_netto_cutting;
                        return view('components.production.cutting.finish.berat-netto-cutting', $dataFinishCutting);
                    })
                    ->addColumn('percents', function ($row) {
                        $sumTotalShrinkCutting = DB::table('cuttings')
                            ->where('cuttings.id_share_line', $row->id_share_line)
                            ->where('cuttings.id_production', $row->id_production)
                            ->where('cuttings.id_label', $row->id_label)
                            ->where('cuttings.no_bagian', $row->no_bagian)
                            ->where('cuttings.no_urut', $row->no_urut)
                            ->where('cuttings.status_sorting', 1)
                            ->whereNotIn('cuttings.status', [4, 5])
                            ->where('cuttings.finish_tracing', null)
                            ->where('cuttings.reject_tracing', null)
                            ->pluck('cuttings.susut_cutting')
                            ->sum();
                        $sumTotalShrinkRejectCutting = DB::table('cuttings')
                            ->where('cuttings.id_share_line', $row->id_share_line)
                            ->where('cuttings.id_production', $row->id_production)
                            ->where('cuttings.id_label', $row->id_label)
                            ->where('cuttings.no_bagian', $row->no_bagian)
                            ->where('cuttings.no_urut', $row->no_urut)
                            ->where('cuttings.status_sorting', 0)
                            ->whereNotIn('cuttings.status', [4, 5])
                            ->where('cuttings.finish_tracing', null)
                            ->where('cuttings.reject_tracing', null)
                            ->pluck('cuttings.berat_netto_cutting')
                            ->sum();
                        $sumTotalShrinkDustCutting = DB::table('cuttings')
                            ->where('cuttings.id_share_line', $row->id_share_line)
                            ->where('cuttings.id_production', $row->id_production)
                            ->where('cuttings.id_label', $row->id_label)
                            ->where('cuttings.no_bagian', $row->no_bagian)
                            ->where('cuttings.no_urut', $row->no_urut)
                            ->whereIn('cuttings.status', [3, 5])
                            ->where('cuttings.finish_tracing', null)
                            ->where('cuttings.reject_tracing', null)
                            ->pluck('cuttings.berat_netto_cutting')
                            ->sum();
                        $finalSumCutting = $sumTotalShrinkCutting - $sumTotalShrinkRejectCutting - $sumTotalShrinkDustCutting;
                        $sumNettoProduct = DB::table('sortings')
                            ->where('sortings.id_share_line', $row->id_share_line)
                            ->where('sortings.id_production', $row->id_production)
                            ->where('sortings.id_label', $row->id_label)
                        //->where('sortings.no_bagian', $row->no_bagian)
                        //->where('sortings.no_urut', $row->no_urut)
                            ->whereIn('sortings.status', [1])
                            ->pluck('sortings.berat_netto_sorting')
                            ->sum();
                        $calcForPercent = $sumNettoProduct - $finalSumCutting;
                        if ($sumNettoProduct) {
                            $calcPercents = number_format($row->berat_netto_cutting / $sumNettoProduct * 100, 2) . '%';
                            return $calcPercents;
                        } else {
                            return '0%';
                        }
                    })
                    ->addColumn('susut_cutting', function ($row) {
                        $dataFinishCutting['id'] = $row->id;
                        $dataFinishCutting['no_bagian'] = $row->no_bagian;
                        $dataFinishCutting['susut_cutting'] = $row->susut_cutting;
                        return view('components.production.cutting.finish.susut-cutting', $dataFinishCutting);
                    })
                    ->addColumn('status', function ($row) {
                        $dataFinishCutting['id'] = $row->id;
                        $dataFinishCutting['no_bagian'] = $row->no_bagian;
                        $dataFinishCutting['status'] = $row->status;
                        return view('components.production.cutting.finish.status', $dataFinishCutting);
                    })
                    ->addColumn('save', function ($row) {
                        $dataFinishCutting['id'] = $row->id;
                        $dataFinishCutting['no_bagian'] = $row->no_bagian;
                        $dataFinishCutting['status'] = $row->status;
                        $dataFinishCutting['berat_bruto_cutting'] = $row->berat_bruto_cutting;
                        return view('components.production.cutting.finish.button-save', $dataFinishCutting);
                    })
                    ->addColumn('reset', function ($row) {
                        $dataFinishCutting['id'] = $row->id;
                        $dataFinishCutting['no_bagian'] = $row->no_bagian;
                        $dataFinishCutting['status'] = $row->status;
                        return view('components.production.cutting.finish.button-reset', $dataFinishCutting);
                    })
                    ->rawColumns([
                        /* 'no_bagian',
                    'label_detail', */
                        'produk_bahan_baku',
                        'sorting_netto',
                        'berat_bruto_cutting',
                        'berat_keranjang_cutting',
                        'berat_netto_cutting',
                        'percents',
                        'susut_cutting',
                        'status',
                        'save',
                        'reset',
                    ])
                    ->escapeColumns([])
                    ->make();
            } else {
                return redirect()->back()->with('danger', 'Akses tidak diijinkan!');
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

    public function get_all_reject_cutting(Request $request, $id, $idp, $idl)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $dataRejectCutting = DB::table('cuttings')
                    ->join('users as users1', 'users1.id', 'cuttings.created_by')
                //->join('label_details','label_details.no_bagian', 'cuttings.no_bagian')
                    ->join('productions', 'productions.id', 'cuttings.id_production')
                    ->join('share_lines', 'share_lines.id', 'cuttings.id_share_line')
                    ->select(
                        'cuttings.id',
                        'cuttings.id_share_line',
                        'cuttings.id_production',
                        'cuttings.id_label',
                        'cuttings.no_bagian',
                        'cuttings.no_urut',
                        //'label_details.label_detail',
                        'cuttings.produk_bahan_baku',
                        'cuttings.berat_bruto_cutting',
                        'cuttings.berat_keranjang_cutting',
                        'cuttings.berat_netto_cutting',
                        'cuttings.susut_cutting',
                        'cuttings.total_reproses',
                        'cuttings.status_sorting',
                        'cuttings.status',
                        'cuttings.created_at',
                        'users1.name as created_by'
                    )
                    ->where('cuttings.status_sorting', 0)
                    ->where('cuttings.id_share_line', $id)
                    ->where('cuttings.id_production', $idp)
                    ->where('cuttings.id_label', $idl)
                //->where('label_details.id_label', $idl)
                    ->where('productions.id', $idp)
                    ->where('share_lines.id', $id)
                    ->where('cuttings.finish_tracing', null)
                    ->where('cuttings.reject_tracing', null)
                    ->whereNotIn('cuttings.status', [4, 5]);
                return Datatables::of($dataRejectCutting)
                    ->addIndexColumn()
                /* ->addColumn('no_bagian', function ($row) {
                $data = '';
                $data .= $row->no_bagian;
                return $data;
                })
                ->addColumn('label_detail', function ($row) {
                $data = '';
                $data .= $row->label_detail;
                return $data;
                }) */
                    ->addColumn('produk_bahan_baku', function ($row) {
                        /* $data = '';
                    if($row->total_reproses == 0 || $row->total_reproses == null) {
                    $data .= $row->produk_bahan_baku . ' (Cutting)';
                    return $data;
                    } else {
                    $data .= $row->produk_bahan_baku . ' (R'.$row->total_reproses.') (Cutting)';
                    return $data;
                    } */
                        return $row->produk_bahan_baku . ' (Cutting)';
                    })
                    ->addColumn('sorting_netto', function ($row) {
                        $pluckFinishCutting = DB::table('cuttings')
                            ->where('cuttings.id_share_line', $row->id_share_line)
                            ->where('cuttings.id_production', $row->id_production)
                            ->where('cuttings.id_label', $row->id_label)
                            ->where('cuttings.no_bagian', $row->no_bagian)
                            ->where('cuttings.status_sorting', 1)
                            ->pluck('cuttings.produk_bahan_baku')
                            ->first();
                        if ((strpos($row->produk_bahan_baku, $pluckFinishCutting) !== false) && (($row->status == 6) || ($row->status == 3))) {
                            $totalShrinkNetto = DB::table('cuttings')
                                ->where('cuttings.id_share_line', $row->id_share_line)
                                ->where('cuttings.id_production', $row->id_production)
                                ->where('cuttings.id_label', $row->id_label)
                                ->where('cuttings.no_bagian', $row->no_bagian)
                                ->where('cuttings.status_sorting', 1)
                                ->pluck('cuttings.susut_cutting')
                                ->first();
                            if ($totalShrinkNetto) {
                                $data = '';
                                $data .= '<b id="reject-netto-sorting-' . $row->id . '">' . $totalShrinkNetto . '</b> <b>Kg</b>';
                                return $data;
                            } else {
                                $data = '0 Kg';
                                return $data;
                            }
                        } else if (($row->status == 1) || ($row->status == 3)) {
                            $sortingNetto = DB::table('sortings')
                                ->select('sortings.*')
                                ->where('sortings.id_share_line', $row->id_share_line)
                                ->where('sortings.id_production', $row->id_production)
                                ->where('sortings.id_label', $row->id_label)
                            //->where('sortings.no_bagian',$row->no_bagian)
                                ->where('sortings.produk_bahan_baku', $row->produk_bahan_baku)
                            //->where('sortings.total_reproses',$row->total_reproses)
                                ->where('sortings.status_sorting', 0)
                                ->whereNot('s')
                                ->pluck('sortings.berat_netto_sorting')
                                ->sum();
                            if ($sortingNetto) {
                                $data = '';
                                $data .= '<b id="reject-netto-sorting-' . $row->id . '">' . $sortingNetto . '</b> <b>Kg</b>';
                                return $data;
                            } else {
                                $data = '0 Kg';
                                return $data;
                            }
                        }
                    })
                    ->addColumn('berat_bruto_cutting', function ($row) {
                        $dataRejectCutting['id'] = $row->id;
                        $dataRejectCutting['no_bagian'] = $row->no_bagian;
                        $dataRejectCutting['berat_bruto_cutting'] = $row->berat_bruto_cutting;
                        return view('components.production.cutting.reject.berat-bruto-cutting', $dataRejectCutting);
                    })
                    ->addColumn('berat_keranjang_cutting', function ($row) {
                        $dataRejectCutting['id'] = $row->id;
                        $dataRejectCutting['no_bagian'] = $row->no_bagian;
                        $dataRejectCutting['berat_keranjang_cutting'] = $row->berat_keranjang_cutting;
                        return view('components.production.cutting.reject.berat-keranjang-cutting', $dataRejectCutting);
                    })
                    ->addColumn('berat_netto_cutting', function ($row) {
                        $dataRejectCutting['id'] = $row->id;
                        $dataRejectCutting['no_bagian'] = $row->no_bagian;
                        $dataRejectCutting['berat_netto_cutting'] = $row->berat_netto_cutting;
                        return view('components.production.cutting.reject.berat-netto-cutting', $dataRejectCutting);
                    })
                    ->addColumn('percents', function ($row) {
                        $sumTotalShrinkCutting = DB::table('cuttings')
                            ->where('cuttings.id_share_line', $row->id_share_line)
                            ->where('cuttings.id_production', $row->id_production)
                            ->where('cuttings.id_label', $row->id_label)
                            ->where('cuttings.no_bagian', $row->no_bagian)
                            ->where('cuttings.no_urut', $row->no_urut)
                            ->where('cuttings.status_sorting', 1)
                            ->where('cuttings.finish_tracing', null)
                            ->where('cuttings.reject_tracing', null)
                            ->whereNotIn('cuttings.status', [4, 5])
                            ->pluck('cuttings.susut_cutting')
                            ->sum();
                        $sumTotalShrinkRejectCutting = DB::table('cuttings')
                            ->where('cuttings.id_share_line', $row->id_share_line)
                            ->where('cuttings.id_production', $row->id_production)
                            ->where('cuttings.id_label', $row->id_label)
                            ->where('cuttings.no_bagian', $row->no_bagian)
                            ->where('cuttings.no_urut', $row->no_urut)
                            ->where('cuttings.status_sorting', 0)
                            ->where('cuttings.finish_tracing', null)
                            ->where('cuttings.reject_tracing', null)
                            ->whereNotIn('cuttings.status', [4, 5])
                            ->pluck('cuttings.berat_netto_cutting')
                            ->sum();
                        $sumTotalShrinkDustCutting = DB::table('cuttings')
                            ->where('cuttings.id_share_line', $row->id_share_line)
                            ->where('cuttings.id_production', $row->id_production)
                            ->where('cuttings.id_label', $row->id_label)
                            ->where('cuttings.no_bagian', $row->no_bagian)
                            ->where('cuttings.no_urut', $row->no_urut)
                            ->where('cuttings.finish_tracing', null)
                            ->where('cuttings.reject_tracing', null)
                            ->whereIn('cuttings.status', [3, 5])
                            ->pluck('cuttings.berat_netto_cutting')
                            ->sum();
                        $finalSumCutting = $sumTotalShrinkCutting - $sumTotalShrinkRejectCutting - $sumTotalShrinkDustCutting;
                        $sumNettoProduct = DB::table('sortings')
                            ->where('sortings.id_share_line', $row->id_share_line)
                            ->where('sortings.id_production', $row->id_production)
                            ->where('sortings.id_label', $row->id_label)
                        //->where('sortings.no_bagian', $row->no_bagian)
                        //->where('sortings.no_urut', $row->no_urut)
                            ->whereIn('sortings.status', [1])
                            ->pluck('sortings.berat_netto_sorting')
                            ->sum();
                        $calcForPercent = $sumNettoProduct - $finalSumCutting;
                        if ($sumNettoProduct) {
                            $calcPercents = number_format($row->berat_netto_cutting / $sumNettoProduct * 100, 2) . '%';
                            return $calcPercents;
                        } else {
                            return '0%';
                        }
                    })
                    ->addColumn('susut_cutting', function ($row) {
                        $dataRejectCutting['id'] = $row->id;
                        $dataRejectCutting['no_bagian'] = $row->no_bagian;
                        $dataRejectCutting['susut_cutting'] = $row->susut_cutting;
                        return view('components.production.cutting.reject.susut-cutting', $dataRejectCutting);
                    })
                    ->addColumn('status', function ($row) {
                        $dataRejectCutting['id'] = $row->id;
                        $dataRejectCutting['no_bagian'] = $row->no_bagian;
                        $dataRejectCutting['status'] = $row->status;
                        return view('components.production.cutting.reject.status', $dataRejectCutting);
                    })
                    ->addColumn('save', function ($row) {
                        $dataRejectCutting['id'] = $row->id;
                        $dataRejectCutting['no_bagian'] = $row->no_bagian;
                        $dataRejectCutting['status'] = $row->status;
                        $dataRejectCutting['berat_bruto_cutting'] = $row->berat_bruto_cutting;
                        return view('components.production.cutting.reject.button-save', $dataRejectCutting);
                    })
                    ->addColumn('reset', function ($row) {
                        $dataRejectCutting['id'] = $row->id;
                        $dataRejectCutting['no_bagian'] = $row->no_bagian;
                        $dataRejectCutting['status'] = $row->status;
                        return view('components.production.cutting.reject.button-reset', $dataRejectCutting);
                    })
                    ->rawColumns([
                        /* 'no_bagian',
                    'label_detail', */
                        'produk_bahan_baku',
                        'sorting_netto',
                        'berat_bruto_cutting',
                        'berat_keranjang_cutting',
                        'berat_netto_cutting',
                        'percents',
                        'susut_cutting',
                        'status',
                        'save',
                        'reset',
                    ])
                    ->escapeColumns([])
                    ->make();
            } else {
                return redirect()->back()->with('danger', 'Akses tidak diijinkan!');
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

    public function get_all_reject_view_cutting(Request $request, $id, $idp, $idl)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $dataRejectCutting = DB::table('cuttings')
                    ->join('users as users1', 'users1.id', 'cuttings.created_by')
                    ->join('label_details', 'label_details.no_bagian', 'cuttings.no_bagian')
                    ->join('productions', 'productions.id', 'cuttings.id_production')
                    ->join('share_lines', 'share_lines.id', 'cuttings.id_share_line')
                    ->select(
                        'cuttings.id',
                        'cuttings.id_share_line',
                        'cuttings.id_production',
                        'cuttings.id_label',
                        'cuttings.no_bagian',
                        'cuttings.no_urut',
                        'label_details.label_detail',
                        'cuttings.produk_bahan_baku',
                        'cuttings.berat_bruto_cutting',
                        'cuttings.berat_keranjang_cutting',
                        'cuttings.berat_netto_cutting',
                        'cuttings.susut_cutting',
                        'cuttings.total_reproses',
                        'cuttings.status_sorting',
                        'cuttings.status',
                        'cuttings.created_at',
                        'users1.name as created_by'
                    )
                    ->where('cuttings.status_sorting', 0)
                    ->where('cuttings.id_share_line', $id)
                    ->where('cuttings.id_production', $idp)
                    ->where('cuttings.id_label', $idl)
                    ->where('label_details.id_label', $idl)
                    ->where('productions.id', $idp)
                    ->where('share_lines.id', $id)
                    ->where('cuttings.finish_tracing', null)
                    ->where('cuttings.reject_tracing', null)
                    ->where('cuttings.produk_bahan_baku', 'LIKE', '%Debu Ayakan%')
                    ->whereNotIn('cuttings.status', [1, 4, 6]);
                return Datatables::of($dataRejectCutting)
                    ->addIndexColumn()
                /* ->addColumn('no_bagian', function ($row) {
                $data = '';
                $data .= $row->no_bagian;
                return $data;
                })
                ->addColumn('label_detail', function ($row) {
                $data = '';
                $data .= $row->label_detail;
                return $data;
                }) */
                    ->addColumn('produk_bahan_baku', function ($row) {
                        /* $data = '';
                    if($row->total_reproses == 0 || $row->total_reproses == null) {
                    $data .= 'Jamur ' . $row->produk_bahan_baku . ' (Cutting)';
                    return $data;
                    } else {
                    $data .= 'Jamur ' . $row->produk_bahan_baku . ' (R'.$row->total_reproses.') (Cutting)';
                    return $data;
                    } */
                        /* if($row->status == 1 || $row->status == 99 || $row->status == 6) {
                    return 'Jamur ' . $row->produk_bahan_baku . ' (Cutting)';
                    } else if($row->status == 5) {
                    return 'Debu Ayakan ' . $row->produk_bahan_baku . ' (Cutting)';
                    } */
                        return $row->produk_bahan_baku . ' (Cutting)';
                    })
                    ->addColumn('shrink_before', function ($row) {
                        return $row->susut_cutting . ' Kg';
                    })
                    ->addColumn('susut_cutting', function ($row) {
                        // return $row->susut_cutting . ' Kg';
                        $dataRejectCutting['id'] = $row->id;
                        $dataRejectCutting['no_bagian'] = $row->no_bagian;
                        $dataRejectCutting['status'] = $row->status;
                        $dataRejectCutting['susut_cutting'] = $row->susut_cutting;
                        return view('components.production.cutting.reject-view.susut-cutting', $dataRejectCutting);
                    })
                    ->addColumn('percents', function ($row) {
                        $sumTotalShrinkCutting = DB::table('cuttings')
                            ->where('cuttings.id_share_line', $row->id_share_line)
                            ->where('cuttings.id_production', $row->id_production)
                            ->where('cuttings.id_label', $row->id_label)
                            ->where('cuttings.no_bagian', $row->no_bagian)
                            ->where('cuttings.no_urut', $row->no_urut)
                            ->where('cuttings.status_sorting', 1)
                            ->where('cuttings.finish_tracing', null)
                            ->where('cuttings.reject_tracing', null)
                            ->whereNotIn('cuttings.status', [4, 5])
                            ->pluck('cuttings.susut_cutting')
                            ->sum();
                        $sumTotalShrinkRejectCutting = DB::table('cuttings')
                            ->where('cuttings.id_share_line', $row->id_share_line)
                            ->where('cuttings.id_production', $row->id_production)
                            ->where('cuttings.id_label', $row->id_label)
                            ->where('cuttings.no_bagian', $row->no_bagian)
                            ->where('cuttings.no_urut', $row->no_urut)
                            ->where('cuttings.status_sorting', 0)
                            ->where('cuttings.finish_tracing', null)
                            ->where('cuttings.reject_tracing', null)
                            ->whereNotIn('cuttings.status', [4, 5])
                            ->pluck('cuttings.berat_netto_cutting')
                            ->sum();
                        $sumTotalShrinkDustCutting = DB::table('cuttings')
                            ->where('cuttings.id_share_line', $row->id_share_line)
                            ->where('cuttings.id_production', $row->id_production)
                            ->where('cuttings.id_label', $row->id_label)
                            ->where('cuttings.no_bagian', $row->no_bagian)
                            ->where('cuttings.no_urut', $row->no_urut)
                            ->where('cuttings.finish_tracing', null)
                            ->where('cuttings.reject_tracing', null)
                            ->whereIn('cuttings.status', [3, 5])
                            ->pluck('cuttings.berat_netto_cutting')
                            ->sum();
                        $finalSumCutting = $sumTotalShrinkCutting - $sumTotalShrinkRejectCutting - $sumTotalShrinkDustCutting;
                        $sumNettoProduct = DB::table('sortings')
                            ->where('sortings.id_share_line', $row->id_share_line)
                            ->where('sortings.id_production', $row->id_production)
                            ->where('sortings.id_label', $row->id_label)
                        //->where('sortings.no_bagian', $row->no_bagian)
                        //->where('sortings.no_urut', $row->no_urut)
                            ->whereIn('sortings.status', [1])
                            ->pluck('sortings.berat_netto_sorting')
                            ->sum();
                        $calcForPercent = $sumNettoProduct - $finalSumCutting;
                        if ($sumNettoProduct) {
                            $calcPercents = number_format($row->berat_netto_cutting / $sumNettoProduct * 100, 2) . '%';
                            return $calcPercents;
                        } else {
                            return '0%';
                        }
                    })
                    ->addColumn('save', function ($row) {
                        // return $row->susut_cutting . ' Kg';
                        $dataRejectCutting['id'] = $row->id;
                        $dataRejectCutting['no_bagian'] = $row->no_bagian;
                        $dataRejectCutting['status'] = $row->status;
                        $dataRejectCutting['susut_cutting'] = $row->susut_cutting;
                        return view('components.production.cutting.reject-view.button-save', $dataRejectCutting);
                    })
                    ->rawColumns([
                        /* 'no_bagian',
                    'label_detail', */
                        'produk_bahan_baku',
                        'shrink_before',
                        'susut_cutting',
                        'percents',
                        'save',
                    ])
                    ->escapeColumns([])
                    ->make();
            } else {
                return redirect()->back()->with('danger', 'Akses tidak diijinkan!');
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

    public function get_all_shrink_cutting(Request $request, $id, $idp, $idl)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $dataShrinkCutting = DB::table('cuttings')
                    ->join('users as users1', 'users1.id', 'cuttings.created_by')
                    ->join('label_details', 'label_details.no_bagian', 'cuttings.no_bagian')
                    ->join('productions', 'productions.id', 'cuttings.id_production')
                    ->join('share_lines', 'share_lines.id', 'cuttings.id_share_line')
                    ->select(
                        'cuttings.id',
                        'cuttings.id_share_line',
                        'cuttings.id_production',
                        'cuttings.id_label',
                        'cuttings.no_bagian',
                        'cuttings.no_urut',
                        'label_details.label_detail',
                        'cuttings.produk_bahan_baku',
                        'cuttings.berat_bruto_cutting',
                        'cuttings.berat_keranjang_cutting',
                        'cuttings.berat_netto_cutting',
                        'cuttings.susut_cutting',
                        'cuttings.total_reproses',
                        'cuttings.status_sorting',
                        'cuttings.status',
                        'cuttings.created_at',
                        'users1.name as created_by'
                    )
                    ->where('cuttings.id_share_line', $id)
                    ->where('cuttings.id_production', $idp)
                    ->where('cuttings.id_label', $idl)
                    ->where('label_details.id_label', $idl)
                    ->where('productions.id', $idp)
                    ->where('share_lines.id', $id)
                    ->whereNotIn('cuttings.status', [4])
                    ->where('cuttings.finish_tracing', null)
                    ->where('cuttings.reject_tracing', null)
                    ->orderBy('cuttings.no_urut', 'asc');
                return Datatables::of($dataShrinkCutting)
                    ->addIndexColumn()
                /* ->addColumn('no_bagian', function ($row) {
                $data = '';
                $data .= $row->no_bagian;
                return $data;
                })
                ->addColumn('label_detail', function ($row) {
                $data = '';
                $data .= $row->label_detail;
                return $data;
                }) */
                    ->addColumn('produk_bahan_baku', function ($row) {
                        $data = '';
                        if ($row->total_reproses == 0 || $row->total_reproses == null) {
                            $data .= $row->produk_bahan_baku . ' (Cutting)';
                            return $data;
                        } else {
                            $data .= $row->produk_bahan_baku . ' (R' . $row->total_reproses . ') (Cutting)';
                            return $data;
                        }
                    })
                    ->addColumn('finish_netto', function ($row) {
                        $finishShrink = DB::table('cuttings')
                            ->select('cuttings.*')
                            ->where('cuttings.id_share_line', $row->id_share_line)
                            ->where('cuttings.id_production', $row->id_production)
                            ->where('cuttings.id_label', $row->id_label)
                            ->where('cuttings.no_bagian', $row->no_bagian)
                            ->where('cuttings.id', $row->id)
                            ->where('cuttings.status_sorting', 1)
                            ->whereNotIn('cuttings.status', [2])
                            ->pluck('cuttings.berat_netto_cutting')
                            ->first();
                        if ($finishShrink) {
                            $data = '';
                            $data .= $finishShrink . ' Kg';
                            return $data;
                        } else {
                            $data = '0 Kg';
                            return $data;
                        }
                    })
                    ->addColumn('reject_netto', function ($row) {
                        if (strpos($row->produk_bahan_baku, 'Debu Ayakan') !== false) {
                            $data = '';
                            $data .= $row->susut_cutting . ' Kg';
                            return $data;
                        } else {
                            $rejectShrink = DB::table('cuttings')
                                ->select('cuttings.*')
                                ->where('cuttings.id_share_line', $row->id_share_line)
                                ->where('cuttings.id_production', $row->id_production)
                                ->where('cuttings.id_label', $row->id_label)
                                ->where('cuttings.no_bagian', $row->no_bagian)
                                ->where('cuttings.id', $row->id)
                                ->where('cuttings.status_sorting', 0)
                                ->whereNotIn('cuttings.status', [2])
                                ->pluck('cuttings.berat_netto_cutting')
                                ->first();
                            if ($rejectShrink) {
                                $data = '';
                                $data .= $rejectShrink . ' Kg';
                                return $data;
                            } else {
                                $data = '0 Kg';
                                return $data;
                            }
                        }
                    })
                    ->addColumn('sorting_netto', function ($row) {
                        $sortingNettoShrink = DB::table('sortings')
                            ->select('sortings.*')
                            ->where('sortings.id_share_line', $row->id_share_line)
                            ->where('sortings.id_production', $row->id_production)
                            ->where('sortings.id_label', $row->id_label)
                        //->where('sortings.no_bagian',$row->no_bagian)
                            ->where('sortings.produk_bahan_baku', $row->produk_bahan_baku)
                        //->where('sortings.total_reproses',$row->total_reproses)
                            ->whereNotIn('sortings.status', [2])
                            ->pluck('sortings.berat_netto_sorting')
                            ->sum();
                        $data = '';
                        $data .= $sortingNettoShrink . ' Kg';
                        return $data;
                    })
                    ->addColumn('percents', function ($row) {
                        $sumTotalShrinkCutting = DB::table('cuttings')
                            ->where('cuttings.id_share_line', $row->id_share_line)
                            ->where('cuttings.id_production', $row->id_production)
                            ->where('cuttings.id_label', $row->id_label)
                            ->where('cuttings.no_bagian', $row->no_bagian)
                            ->where('cuttings.no_urut', $row->no_urut)
                            ->where('cuttings.status_sorting', 1)
                            ->whereNotIn('cuttings.status', [4, 5])
                            ->where('cuttings.finish_tracing', null)
                            ->where('cuttings.reject_tracing', null)
                            ->pluck('cuttings.susut_cutting')
                            ->sum();
                        $sumTotalShrinkRejectCutting = DB::table('cuttings')
                            ->where('cuttings.id_share_line', $row->id_share_line)
                            ->where('cuttings.id_production', $row->id_production)
                            ->where('cuttings.id_label', $row->id_label)
                            ->where('cuttings.no_bagian', $row->no_bagian)
                            ->where('cuttings.no_urut', $row->no_urut)
                            ->where('cuttings.status_sorting', 0)
                            ->whereNotIn('cuttings.status', [4, 5])
                            ->where('cuttings.finish_tracing', null)
                            ->where('cuttings.reject_tracing', null)
                            ->pluck('cuttings.berat_netto_cutting')
                            ->sum();
                        $sumTotalShrinkDustCutting = DB::table('cuttings')
                            ->where('cuttings.id_share_line', $row->id_share_line)
                            ->where('cuttings.id_production', $row->id_production)
                            ->where('cuttings.id_label', $row->id_label)
                            ->where('cuttings.no_bagian', $row->no_bagian)
                            ->where('cuttings.no_urut', $row->no_urut)
                            ->whereIn('cuttings.status', [3, 5])
                            ->where('cuttings.finish_tracing', null)
                            ->where('cuttings.reject_tracing', null)
                            ->pluck('cuttings.berat_netto_cutting')
                            ->sum();
                        $finalSumCutting = $sumTotalShrinkCutting - $sumTotalShrinkRejectCutting - $sumTotalShrinkDustCutting;
                        $sumNettoProduct = DB::table('sortings')
                            ->where('sortings.id_share_line', $row->id_share_line)
                            ->where('sortings.id_production', $row->id_production)
                            ->where('sortings.id_label', $row->id_label)
                        //->where('sortings.no_bagian', $row->no_bagian)
                        //->where('sortings.no_urut', $row->no_urut)
                            ->whereIn('sortings.status', [1])
                            ->pluck('sortings.berat_netto_sorting')
                            ->sum();
                        $calcForPercent = $sumNettoProduct - $finalSumCutting;
                        if ($sumNettoProduct) {
                            $calcPercents = number_format($row->berat_netto_cutting / $sumNettoProduct * 100, 2) . '%';
                            return $calcPercents;
                        } else {
                            return '0%';
                        }
                    })
                    ->addColumn('susut', function ($row) {
                        $cuttingShrinkSieveDust = DB::table('cuttings')
                            ->where('cuttings.id_share_line', $row->id_share_line)
                            ->where('cuttings.id_production', $row->id_production)
                            ->where('cuttings.id_label', $row->id_label)
                        //->where('cuttings.no_bagian',$row->no_bagian)
                            ->where('cuttings.produk_bahan_baku', $row->produk_bahan_baku)
                        //->where('cuttings.total_reproses',$row->total_reproses)
                            ->whereIn('cuttings.status', [5])
                            ->where('cuttings.finish_tracing', null)
                            ->where('cuttings.reject_tracing', null)
                            ->pluck('cuttings.susut_cutting')
                            ->first();
                        $finalShrink = $row->susut_cutting - $cuttingShrinkSieveDust;
                        /* $data = '';
                    $data .= $row->susut_cutting.' Kg'; */
                        return $finalShrink . ' Kg';
                    })
                    ->addColumn('total_susut', function ($row) {
                        $sumTotalShrinkCutting = DB::table('cuttings')
                            ->where('cuttings.id_share_line', $row->id_share_line)
                            ->where('cuttings.id_production', $row->id_production)
                            ->where('cuttings.id_label', $row->id_label)
                            ->where('cuttings.status_sorting', 1)
                            ->whereNotIn('cuttings.status', [4, 5])
                            ->where('cuttings.finish_tracing', null)
                            ->where('cuttings.reject_tracing', null)
                            ->pluck('cuttings.susut_cutting')
                            ->sum();
                        $sumTotalShrinkRejectCutting = DB::table('cuttings')
                            ->where('cuttings.id_share_line', $row->id_share_line)
                            ->where('cuttings.id_production', $row->id_production)
                            ->where('cuttings.id_label', $row->id_label)
                            ->where('cuttings.status_sorting', 0)
                            ->whereNotIn('cuttings.status', [4, 5])
                            ->where('cuttings.finish_tracing', null)
                            ->where('cuttings.reject_tracing', null)
                            ->pluck('cuttings.berat_netto_cutting')
                            ->sum();
                        $sumTotalShrinkDustCutting = DB::table('cuttings')
                            ->where('cuttings.id_share_line', $row->id_share_line)
                            ->where('cuttings.id_production', $row->id_production)
                            ->where('cuttings.id_label', $row->id_label)
                            ->whereIn('cuttings.status', [5])
                            ->where('cuttings.finish_tracing', null)
                            ->where('cuttings.reject_tracing', null)
                            ->pluck('cuttings.berat_netto_cutting')
                            ->sum();
                        $sumNettoProduct = DB::table('sortings')
                            ->where('sortings.id_share_line', $row->id_share_line)
                            ->where('sortings.id_production', $row->id_production)
                            ->where('sortings.id_label', $row->id_label)
                        //->where('sortings.no_bagian', $row->no_bagian)
                        //->where('sortings.no_urut', $row->no_urut)
                            ->whereIn('sortings.status', [1])
                            ->pluck('sortings.berat_netto_sorting')
                            ->sum();
                        if ($sumNettoProduct) {
                            $finalSumCutting = $sumTotalShrinkCutting - $sumTotalShrinkRejectCutting - $sumTotalShrinkDustCutting;
                            $finalSum = number_format($finalSumCutting, 2) . ' Kg ';
                            $calcPercents = number_format($finalSumCutting / $sumNettoProduct * 100, 2) . '%';
                            return $finalSum . '<br>' . $calcPercents;
                        } else {
                            return null;
                        }
                    })
                    ->rawColumns([
                        /* 'no_bagian',
                    'label_detail', */
                        'produk_bahan_baku',
                        'finish_netto',
                        'reject_netto',
                        'sorting_netto',
                        'percents',
                        'susut',
                        'total_susut',
                    ])
                    ->escapeColumns([])
                    ->make();
            } else {
                return redirect()->back()->with('danger', 'Akses tidak diijinkan!');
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

    public function get_all_tracing_cutting(Request $request, $id, $idp, $idl)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $arrayDataTracing = [];
                $arrayDataTracing = array_fill_keys(array_keys($arrayDataTracing), 0);
                $numberTracing = [];
                $numberTracing = array_fill_keys(array_keys($numberTracing), 0);
                $labelTracing = [];
                $labelTracing = array_fill_keys(array_keys($labelTracing), 0);
                $productTracing = [];
                $productTracing = array_fill_keys(array_keys($productTracing), 0);
                $dataTracing = DB::table('cuttings')
                    ->join('label_details', 'label_details.no_bagian', 'cuttings.no_bagian')
                    ->join('productions', 'productions.id', 'cuttings.id_production')
                    ->join('share_lines', 'share_lines.id', 'cuttings.id_share_line')
                    ->select('cuttings.*', 'label_details.label_detail')
                    ->where('cuttings.id_share_line', $id)
                    ->where('cuttings.id_production', $idp)
                    ->where('cuttings.id_label', $idl)
                    ->where('label_details.id_label', $idl)
                    ->where('productions.id', $idp)
                    ->where('share_lines.id', $id)
                    ->where('cuttings.status_sorting', 1)
                    ->whereNot('cuttings.finish_tracing', null)
                    ->whereNot('cuttings.reject_tracing', null)
                    ->whereNot('cuttings.berat_bruto_cutting', 0)
                    ->whereNot('cuttings.berat_keranjang_cutting', 0)
                    ->whereNot('cuttings.berat_netto_cutting', 0)
                    ->whereNot('cuttings.susut_cutting', null)
                    ->whereNotIn('cuttings.status', [99, 1])
                    ->get();
                if ($dataTracing) {
                    foreach ($dataTracing as $key => $dataTracing) {
                        $newDataTracing['id'] = $dataTracing->id;
                        $newDataTracing['no_bagian'] = $dataTracing->no_bagian;
                        $newDataTracing['status'] = $dataTracing->status;
                        $statusTracing = View::make('components.production.cutting.tracing.status', $newDataTracing);
                        $saveButtonTracing = View::make('components.production.cutting.tracing.button-save', $newDataTracing);
                        $deleteButtonTracing = View::make('components.production.cutting.tracing.button-reset', $newDataTracing);
                        if ($dataTracing->reject_tracing == '0') {
                            $rejectedTracing = 'Tanpa Produk';
                        } else {
                            $rejectedTracing = $dataTracing->reject_tracing;
                        }
                        array_push($arrayDataTracing, [
                            'number' => $dataTracing->no_bagian,
                            'label' => $dataTracing->label_detail,
                            'product' => $dataTracing->produk_bahan_baku,
                            'total_weight' => $dataTracing->berat_netto_cutting . ' Kg',
                            'finish_tracing' => $dataTracing->finish_tracing,
                            'reject_tracing' => $rejectedTracing,
                            'status' => "$statusTracing",
                            'save' => "$saveButtonTracing",
                            'reset' => "$deleteButtonTracing",
                            'code' => 1,
                        ]);
                    }
                    foreach ($arrayDataTracing as $key => $valueTracing) {
                        array_push($numberTracing, [$valueTracing['number']]);
                        array_push($labelTracing, [$valueTracing['number']]);
                        array_push($productTracing, [$valueTracing['number']]);
                    }
                } else {
                    $numberTracing = '';
                    $labelTracing = '';
                    $productTracing = '';
                }
                $dataCutting = DB::table('cuttings')
                    ->join('label_details', 'label_details.no_bagian', 'cuttings.no_bagian')
                    ->join('productions', 'productions.id', 'cuttings.id_production')
                    ->join('share_lines', 'share_lines.id', 'cuttings.id_share_line')
                    ->select('cuttings.*', 'label_details.label_detail')
                    ->where('cuttings.id_share_line', $id)
                    ->where('cuttings.id_production', $idp)
                    ->where('cuttings.id_label', $idl)
                    ->where('label_details.id_label', $idl)
                    ->where('productions.id', $idp)
                    ->where('share_lines.id', $id)
                    ->where('cuttings.status_sorting', 1)
                    ->where('cuttings.finish_tracing', null)
                    ->where('cuttings.reject_tracing', null)
                    ->whereNot('cuttings.berat_bruto_cutting', 0)
                    ->whereNot('cuttings.berat_keranjang_cutting', 0)
                    ->whereNot('cuttings.berat_netto_cutting', 0)
                    ->whereNot('cuttings.susut_cutting', null)
                    ->whereNotIn('cuttings.status', [99, 4])
                    ->whereNotIn('cuttings.no_bagian', $numberTracing)
                    ->whereNotIn('cuttings.produk_bahan_baku', $productTracing)
                    ->whereNotIn('label_details.label_detail', $labelTracing)
                    ->groupBy('cuttings.no_bagian')
                    ->get();
                if ($dataCutting) {
                    foreach ($dataCutting as $key => $dataCutting) {
                        $productListsFinishCutting = DB::table('cuttings')
                            ->where('cuttings.id_share_line', $dataCutting->id_share_line)
                            ->where('cuttings.id_production', $dataCutting->id_production)
                            ->where('cuttings.id_label', $dataCutting->id_label)
                            ->where('cuttings.no_bagian', $dataCutting->no_bagian)
                            ->where('cuttings.status_sorting', 1)
                            ->where('cuttings.finish_tracing', null)
                            ->where('cuttings.reject_tracing', null)
                            ->whereNotIn('cuttings.status', [3, 4, 5])
                            ->whereNot('cuttings.status', 99)
                            ->select('cuttings.produk_bahan_baku')
                            ->groupBy('cuttings.produk_bahan_baku')
                            ->get();
                        $productListsRejectCutting = DB::table('cuttings')
                            ->where('cuttings.id_share_line', $dataCutting->id_share_line)
                            ->where('cuttings.id_production', $dataCutting->id_production)
                            ->where('cuttings.id_label', $dataCutting->id_label)
                            ->where('cuttings.no_bagian', $dataCutting->no_bagian)
                            ->where('cuttings.status_sorting', 0)
                            ->where('cuttings.finish_tracing', null)
                            ->where('cuttings.reject_tracing', null)
                            ->whereNotIn('cuttings.status', [3, 4, 5])
                            ->whereNot('cuttings.status', 99)
                            ->select('cuttings.produk_bahan_baku')
                            ->groupBy('cuttings.produk_bahan_baku')
                            ->get();
                        $dataFinishCutting['produk_cutting'] = $productListsFinishCutting;
                        $dataRejectCutting['produk_cutting'] = $productListsRejectCutting;
                        $newDataTracing['id'] = $dataCutting->id;
                        $newDataTracing['no_bagian'] = $dataCutting->no_bagian;
                        $newDataTracing['status'] = $dataCutting->status;
                        $productTracing = View::make('components.production.cutting.tracing.product', $newDataTracing);
                        $selectFinishTracing = View::make('components.production.cutting.tracing.select-finish', $dataFinishCutting);
                        $selectRejectTracing = View::make('components.production.cutting.tracing.select-reject', $dataRejectCutting);
                        $statusTracing = View::make('components.production.cutting.tracing.status', $newDataTracing);
                        $saveButtonTracing = View::make('components.production.cutting.tracing.button-save', $newDataTracing);
                        $deleteButtonTracing = View::make('components.production.cutting.tracing.button-reset', $newDataTracing);
                        array_push($arrayDataTracing, [
                            /* 'number'=>$dataCutting->no_bagian,
                            'label'=>$dataCutting->label_detail, */
                            'product' => "$productTracing",
                            'total_weight' => null,
                            'finish_tracing' => "$selectFinishTracing",
                            'reject_tracing' => "$selectRejectTracing",
                            'status' => "$statusTracing",
                            'save' => "$saveButtonTracing",
                            'reset' => "$deleteButtonTracing",
                            'code' => 1,
                        ]);
                    }
                }
                return json_encode($arrayDataTracing);
            } else {
                return redirect()->back()->with('danger', 'Akses tidak diijinkan!');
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

    public function get_all_finish_sorting(Request $request, $id, $idp, $idl)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $dataFinishSorting = DB::table('sortings')
                    ->join('users as users1', 'users1.id', 'sortings.created_by')
                    ->join('label_details', 'label_details.no_bagian', 'sortings.no_bagian')
                    ->join('productions', 'productions.id', 'sortings.id_production')
                    ->join('share_lines', 'share_lines.id', 'sortings.id_share_line')
                    ->select(
                        'sortings.id',
                        'sortings.id_share_line',
                        'sortings.id_production',
                        'sortings.id_label',
                        'sortings.no_bagian',
                        'label_details.label_detail',
                        'sortings.produk_bahan_baku',
                        'sortings.berat_bruto_sorting',
                        'sortings.berat_keranjang_sorting',
                        'sortings.berat_netto_sorting',
                        'sortings.susut_sorting',
                        'sortings.total_reproses',
                        'sortings.status_sorting',
                        'sortings.status',
                        'sortings.created_at',
                        'users1.name as created_by'
                    )
                    ->where('sortings.status_sorting', 1)
                    ->where('sortings.id_share_line', $id)
                    ->where('sortings.id_production', $idp)
                    ->where('sortings.id_label', $idl)
                    ->where('label_details.id_label', $idl)
                    ->where('productions.id', $idp)
                    ->where('share_lines.id', $id)
                    ->whereNot('sortings.berat_bruto_sorting', 0)
                    ->whereNot('sortings.berat_keranjang_sorting', 0)
                    ->whereNot('sortings.berat_netto_sorting', 0)
                    ->whereNotIn('sortings.status', [1, 2, 3])
                    ->groupBy('sortings.produk_bahan_baku');
                return Datatables::of($dataFinishSorting)
                    ->addIndexColumn()
                    ->addColumn('check', function ($row) {
                        $dataFinishSorting['id'] = $row->id;
                        $dataFinishSorting['no_bagian'] = $row->no_bagian;
                        return view('components.production.cutting.finish-sorting.check-button', $dataFinishSorting);
                    })
                /* ->addColumn('no_bagian', function ($row) {
                $data = '';
                $data .= $row->no_bagian;
                return $data;
                })
                ->addColumn('label_detail', function ($row) {
                $data = '';
                $data .= $row->label_detail;
                return $data;
                }) */
                    ->addColumn('produk_bahan_baku', function ($row) {
                        /* $data = '';
                    if($row->total_reproses == 0 || $row->total_reproses == null) {
                    $data .= $row->produk_bahan_baku;
                    return $data;
                    } else {
                    $data .= $row->produk_bahan_baku . ' (R'.$row->total_reproses.')';
                    return $data;
                    } */
                        return $row->produk_bahan_baku;
                    })
                    ->addColumn('berat_bruto_sorting', function ($row) {
                        $dataFinishSorting['id'] = $row->id;
                        $dataFinishSorting['no_bagian'] = $row->no_bagian;
                        $dataFinishSorting['produk_bahan_baku'] = $row->produk_bahan_baku;
                        $totalBruto = DB::table('sortings')->where('sortings.id_share_line', $row->id_share_line)->where('sortings.id_production', $row->id_production)->where('sortings.id_label', $row->id_label)->where('sortings.status_sorting', 1)->where('sortings.produk_bahan_baku', $row->produk_bahan_baku)->pluck('sortings.berat_bruto_sorting')->sum();
                        $dataFinishSorting['berat_bruto_sorting'] = $totalBruto;
                        return view('components.production.cutting.finish-sorting.berat-bruto-sortir', $dataFinishSorting);
                    })
                /* ->addColumn('berat_keranjang_sorting', function ($row) {
                $dataFinishSorting['id'] = $row->id;
                $dataFinishSorting['no_bagian'] = $row->no_bagian;
                $dataFinishSorting['produk_bahan_baku'] = $row->produk_bahan_baku;
                $totalCart = DB::table('sortings')->where('sortings.id_share_line',$row->id_share_line)->where('sortings.id_production',$row->id_production)->where('sortings.id_label',$row->id_label)->where('sortings.status_sorting',1)->where('sortings.produk_bahan_baku',$row->produk_bahan_baku)->pluck('sortings.berat_keranjang_sorting')->first();
                $dataFinishSorting['berat_keranjang_sorting'] = $totalCart;
                return view('components.production.cutting.finish-sorting.berat-keranjang-sortir', $dataFinishSorting);
                }) */
                    ->addColumn('berat_netto_sorting', function ($row) {
                        $dataFinishSorting['id'] = $row->id;
                        $dataFinishSorting['no_bagian'] = $row->no_bagian;
                        $dataFinishSorting['produk_bahan_baku'] = $row->produk_bahan_baku;
                        $totalNetto = DB::table('sortings')->where('sortings.id_share_line', $row->id_share_line)->where('sortings.id_production', $row->id_production)->where('sortings.id_label', $row->id_label)->where('sortings.status_sorting', 1)->where('sortings.produk_bahan_baku', $row->produk_bahan_baku)->pluck('sortings.berat_netto_sorting')->sum();
                        $dataFinishSorting['berat_netto_sorting'] = $totalNetto;
                        return view('components.production.cutting.finish-sorting.berat-netto-sortir', $dataFinishSorting);
                    })
                    ->addColumn('status', function ($row) {
                        $dataFinishSorting['id'] = $row->id;
                        $dataFinishSorting['no_bagian'] = $row->no_bagian;
                        $dataFinishSorting['status'] = $row->status;
                        return view('components.production.cutting.finish-sorting.status', $dataFinishSorting);
                    })
                    ->rawColumns([
                        'check',
                        /* 'no_bagian',
                    'label_detail', */
                        'produk_bahan_baku',
                        'berat_bruto_sorting',
                        /* 'berat_keranjang_sorting', */
                        'berat_netto_sorting',
                        'status',
                    ])
                    ->escapeColumns([])
                    ->make();
            } else {
                return redirect()->back()->with('danger', 'Akses tidak diijinkan!');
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

    public function get_all_reject_sorting(Request $request, $id, $idp, $idl)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $dataRejectSorting = DB::table('sortings')
                    ->join('users as users1', 'users1.id', 'sortings.created_by')
                    ->join('label_details', 'label_details.no_bagian', 'sortings.no_bagian')
                    ->join('productions', 'productions.id', 'sortings.id_production')
                    ->join('share_lines', 'share_lines.id', 'sortings.id_share_line')
                    ->select(
                        'sortings.id',
                        'sortings.id_share_line',
                        'sortings.id_production',
                        'sortings.id_label',
                        'sortings.no_bagian',
                        'label_details.label_detail',
                        'sortings.produk_bahan_baku',
                        'sortings.berat_bruto_sorting',
                        'sortings.berat_keranjang_sorting',
                        'sortings.berat_netto_sorting',
                        'sortings.susut_sorting',
                        'sortings.total_reproses',
                        'sortings.status_sorting',
                        'sortings.status',
                        'sortings.created_at',
                        'users1.name as created_by'
                    )
                    ->where('sortings.status_sorting', 0)
                    ->where('sortings.id_share_line', $id)
                    ->where('sortings.id_production', $idp)
                    ->where('sortings.id_label', $idl)
                    ->where('label_details.id_label', $idl)
                    ->where('productions.id', $idp)
                    ->where('share_lines.id', $id)
                    ->whereNot('sortings.berat_bruto_sorting', 0)
                    ->whereNot('sortings.berat_keranjang_sorting', 0)
                    ->whereNot('sortings.berat_netto_sorting', 0)
                    ->whereNotIn('sortings.status', [1, 2, 3])
                    ->groupBy('sortings.produk_bahan_baku');
                return Datatables::of($dataRejectSorting)
                    ->addIndexColumn()
                    ->addColumn('check', function ($row) {
                        $dataRejectSorting['id'] = $row->id;
                        $dataRejectSorting['no_bagian'] = $row->no_bagian;
                        return view('components.production.cutting.reject-sorting.check-button', $dataRejectSorting);
                    })
                /* ->addColumn('no_bagian', function ($row) {
                $data = '';
                $data .= $row->no_bagian;
                return $data;
                })
                ->addColumn('label_detail', function ($row) {
                $data = '';
                $data .= $row->label_detail;
                return $data;
                }) */
                    ->addColumn('produk_bahan_baku', function ($row) {
                        /* $data = '';
                    if($row->total_reproses == 0 || $row->total_reproses == null) {
                    $data .= $row->produk_bahan_baku;
                    return $data;
                    } else {
                    $data .= $row->produk_bahan_baku . ' (R'.$row->total_reproses.')';
                    return $data;
                    } */
                        return $row->produk_bahan_baku;
                    })
                    ->addColumn('berat_bruto_sorting', function ($row) {
                        $dataRejectSorting['id'] = $row->id;
                        $dataRejectSorting['no_bagian'] = $row->no_bagian;
                        $totalBruto = DB::table('sortings')->where('sortings.id_share_line', $row->id_share_line)->where('sortings.id_production', $row->id_production)->where('sortings.id_label', $row->id_label)->where('sortings.status_sorting', 0)->where('sortings.produk_bahan_baku', $row->produk_bahan_baku)->pluck('sortings.berat_bruto_sorting')->sum();
                        $dataRejectSorting['berat_bruto_sorting'] = $totalBruto;
                        return view('components.production.cutting.reject-sorting.berat-bruto-sortir', $dataRejectSorting);
                    })
                /* ->addColumn('berat_keranjang_sorting', function ($row) {
                $dataRejectSorting['id'] = $row->id;
                $dataRejectSorting['no_bagian'] = $row->no_bagian;
                $totalCart = DB::table('sortings')->where('sortings.id_share_line',$row->id_share_line)->where('sortings.id_production',$row->id_production)->where('sortings.id_label',$row->id_label)->where('sortings.status_sorting',0)->where('sortings.produk_bahan_baku',$row->produk_bahan_baku)->pluck('sortings.berat_keranjang_sorting')->sum();
                $dataRejectSorting['berat_keranjang_sorting'] = $totalCart;
                return view('components.production.cutting.reject-sorting.berat-keranjang-sortir', $dataRejectSorting);
                }) */
                    ->addColumn('berat_netto_sorting', function ($row) {
                        $dataRejectSorting['id'] = $row->id;
                        $dataRejectSorting['no_bagian'] = $row->no_bagian;
                        $totalNetto = DB::table('sortings')->where('sortings.id_share_line', $row->id_share_line)->where('sortings.id_production', $row->id_production)->where('sortings.id_label', $row->id_label)->where('sortings.status_sorting', 0)->where('sortings.produk_bahan_baku', $row->produk_bahan_baku)->pluck('sortings.berat_netto_sorting')->sum();
                        $dataRejectSorting['berat_netto_sorting'] = $totalNetto;
                        return view('components.production.cutting.reject-sorting.berat-netto-sortir', $dataRejectSorting);
                    })
                    ->addColumn('status', function ($row) {
                        $dataRejectSorting['id'] = $row->id;
                        $dataRejectSorting['no_bagian'] = $row->no_bagian;
                        $dataRejectSorting['status'] = $row->status;
                        return view('components.production.cutting.reject-sorting.status', $dataRejectSorting);
                    })
                    ->rawColumns([
                        'check',
                        /* 'no_bagian',
                    'label_detail', */
                        'produk_bahan_baku',
                        'berat_bruto_sorting',
                        /* 'berat_keranjang_sorting', */
                        'berat_netto_sorting',
                        'status',
                    ])
                    ->escapeColumns([])
                    ->make();
            } else {
                return redirect()->back()->with('danger', 'Akses tidak diijinkan!');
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

    public function add_finish_sorting(Request $request, $id, $idp, $idl)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $products = $request['finish_product_lists'];
                $productLists = implode(',', $products);
                $pluck_label = DB::table('labels')->where('labels.id', $idl)->pluck('labels.label')->first();
                foreach ($products as $key => $product) {
                    $newKey = $key + 1;
                    $pluck_product[] = DB::table('sortings')
                        ->where('id', $product)
                        ->where('id_share_line', $id)
                        ->where('id_production', $idp)
                        ->where('id_label', $idl)
                        ->pluck('produk_bahan_baku')
                        ->first();
                    $pluck_no_bagian[] = DB::table('sortings')
                        ->where('id', $product)
                        ->where('id_share_line', $id)
                        ->where('id_production', $idp)
                        ->where('id_label', $idl)
                        ->pluck('no_bagian')
                        ->first();
                    $pluck_no_urut[] = DB::table('sortings')
                        ->where('id', $product)
                        ->where('id_share_line', $id)
                        ->where('id_production', $idp)
                        ->where('id_label', $idl)
                        ->pluck('no_urut')
                        ->first();
                    /* $pluck_product[] = DB::table('sortings')
                    ->where('id', $product)
                    ->where('id_share_line', $id)
                    ->where('id_production', $idp)
                    ->where('id_label', $idl)
                    ->pluck('produk_bahan_baku')
                    ->first(); */
                    $pluck_status_sorting[] = DB::table('sortings')
                    /* ->where('id', $product) */
                        ->where('id_share_line', $id)
                        ->where('id_production', $idp)
                        ->where('id_label', $idl)
                        ->where('produk_bahan_baku', $pluck_product[$key])
                        ->pluck('status_sorting')
                        ->first();
                    $get_latest_reprocess[] = DB::table('sortings')
                    /* ->where('id', $product) */
                        ->where('id_share_line', $id)
                        ->where('id_production', $idp)
                        ->where('id_label', $idl)
                        ->where('produk_bahan_baku', $pluck_product[$key])
                        ->pluck('total_reproses')
                        ->first();
                    $dataCutting[] = [
                        'id_share_line' => $id,
                        'id_production' => $idp,
                        'id_label' => $idl,
                        'no_bagian' => $pluck_no_bagian[$key]/* $newKey */,
                        'no_urut' => $pluck_no_urut[$key]/* $newKey */,
                        'produk_bahan_baku' => $pluck_product[$key],
                        'berat_bruto_cutting' => 0,
                        'berat_keranjang_cutting' => 0,
                        'berat_netto_cutting' => 0,
                        'susut_cutting' => 0,
                        'total_reproses' => $get_latest_reprocess[$key],
                        'status_sorting' => $pluck_status_sorting[$key],
                        'status' => 1,
                        'created_by' => Auth::user()->id,
                        'created_at' => Carbon::now(),
                        'updated_by' => Auth::user()->id,
                        'updated_at' => Carbon::now(),
                    ];
                    $historyDataCutting[] = [
                        'name_history' => 'Add Cutting Finish',
                        'content_history' => 'Tambah Cutting Finish - ' . $pluck_label . ' - ' . $pluck_no_bagian[$key]/* $newKey */ . ' - ' . $pluck_product[$key],
                        'alert_history' => 'success',
                        'action_history' => 'plus',
                        'status' => 1,
                        'created_by' => Auth::user()->id,
                        'created_at' => Carbon::now(),
                        'updated_by' => Auth::user()->id,
                        'updated_at' => Carbon::now(),
                    ];
                    $historyDataUpdateSorting[] = [
                        'name_history' => 'Update Sorting Finish',
                        'content_history' => 'Update Sortir Finish - ' . $pluck_label . ' - ' . $pluck_no_bagian[$key]/* $newKey */ . ' - ' . $pluck_product[$key],
                        'alert_history' => 'warning',
                        'action_history' => 'edit',
                        'status' => 1,
                        'created_by' => Auth::user()->id,
                        'created_at' => Carbon::now(),
                        'updated_by' => Auth::user()->id,
                        'updated_at' => Carbon::now(),
                    ];
                }
                $noBagianArray = /* implode(',',$pluck_no_bagian) */'';
                $productArray = implode(',', $pluck_product);
                $addCutting[] = DB::table('cuttings')->insert($dataCutting);
                if ($addCutting) {
                    $historyCutting[] = DB::table('histories')->insert($historyDataCutting);
                    /* $updateSorting = DB::table('sortings')
                    ->whereIn('sortings.id', $product)
                    ->where('sortings.id_share_line', $id)
                    ->where('sortings.id_production', $idp)
                    ->where('sortings.id_label', $idl)
                    ->update(array(
                    'status' => 1,
                    'updated_by' => Auth::user()->id,
                    'updated_at' => Carbon::now()
                    )); */
                    foreach ($products as $key => $product) {
                        $pluck_product[] = DB::table('sortings')
                            ->where('id', $product)
                            ->where('id_share_line', $id)
                            ->where('id_production', $idp)
                            ->where('id_label', $idl)
                            ->where('status_sorting', 1)
                            ->pluck('produk_bahan_baku')
                            ->first();
                        $updateSorting = DB::table('sortings')
                            ->where('sortings.id_share_line', $id)
                            ->where('sortings.id_production', $idp)
                            ->where('sortings.id_label', $idl)
                            ->where('sortings.status_sorting', 1)
                            ->where('sortings.produk_bahan_baku', $pluck_product[$key])
                            ->update(array(
                                'status' => 1,
                                'updated_by' => Auth::user()->id,
                                'updated_at' => Carbon::now(),
                            ));
                    }
                    if ($updateSorting) {
                        $historySorting[] = DB::table('histories')->insert($historyDataUpdateSorting);
                        return json_encode(['code' => 1, 'message' => 'Data Berhasil Masuk. ' . $pluck_label . ' - ' . $noBagianArray . ' - ' . $productArray]);
                    } else {
                        return json_encode(['code' => 0, 'message' => 'Data Gagal Update']);
                    }
                } else {
                    return json_encode(['code' => 0, 'message' => 'Data Gagal Masuk']);
                }
            } else {
                return redirect()->back()->with('danger', 'Akses tidak diijinkan!');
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

    public function add_reject_sorting(Request $request, $id, $idp, $idl)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $products = $request['reject_product_lists'];
                $productLists = implode(',', $products);
                $pluck_label = DB::table('labels')->where('labels.id', $idl)->pluck('labels.label')->first();
                foreach ($products as $key => $product) {
                    $newKey = $key + 1;
                    $pluck_product[] = DB::table('sortings')
                        ->where('id', $product)
                        ->where('id_share_line', $id)
                        ->where('id_production', $idp)
                        ->where('id_label', $idl)
                        ->pluck('produk_bahan_baku')
                        ->first();
                    $pluck_no_bagian[] = DB::table('sortings')
                        ->where('id', $product)
                        ->where('id_share_line', $id)
                        ->where('id_production', $idp)
                        ->where('id_label', $idl)
                        ->pluck('no_bagian')
                        ->first();
                    $pluck_no_urut[] = DB::table('sortings')
                        ->where('id', $product)
                        ->where('id_share_line', $id)
                        ->where('id_production', $idp)
                        ->where('id_label', $idl)
                        ->pluck('no_urut')
                        ->first();
                    /* $pluck_product[] = DB::table('sortings')
                    ->where('id', $product)
                    ->where('id_share_line', $id)
                    ->where('id_production', $idp)
                    ->where('id_label', $idl)
                    ->pluck('produk_bahan_baku')
                    ->first(); */
                    $pluck_status_sorting[] = DB::table('sortings')
                    /* ->where('id', $product) */
                        ->where('id_share_line', $id)
                        ->where('id_production', $idp)
                        ->where('id_label', $idl)
                        ->where('produk_bahan_baku', $pluck_product[$key])
                        ->pluck('status_sorting')
                        ->first();
                    $get_latest_reprocess[] = DB::table('sortings')
                    /* ->where('id', $product) */
                        ->where('id_share_line', $id)
                        ->where('id_production', $idp)
                        ->where('id_label', $idl)
                        ->where('produk_bahan_baku', $pluck_product[$key])
                        ->pluck('total_reproses')
                        ->first();
                    $dataCutting[] = [
                        'id_share_line' => $id,
                        'id_production' => $idp,
                        'id_label' => $idl,
                        'no_bagian' => $pluck_no_bagian[$key]/* $newKey */,
                        'no_urut' => $pluck_no_urut[$key]/* $newKey */,
                        'produk_bahan_baku' => $pluck_product[$key],
                        'berat_bruto_cutting' => 0,
                        'berat_keranjang_cutting' => 0,
                        'berat_netto_cutting' => 0,
                        'susut_cutting' => 0,
                        'total_reproses' => $get_latest_reprocess[$key],
                        'status_sorting' => $pluck_status_sorting[$key],
                        'status' => 1,
                        'created_by' => Auth::user()->id,
                        'created_at' => Carbon::now(),
                        'updated_by' => Auth::user()->id,
                        'updated_at' => Carbon::now(),
                    ];
                    $historyDataCutting[] = [
                        'name_history' => 'Add Cutting Reject',
                        'content_history' => 'Tambah Cutting Reject - ' . $pluck_label . ' - ' . $pluck_no_bagian[$key]/* $newKey */ . ' - ' . $pluck_product[$key],
                        'alert_history' => 'success',
                        'action_history' => 'plus',
                        'status' => 1,
                        'created_by' => Auth::user()->id,
                        'created_at' => Carbon::now(),
                        'updated_by' => Auth::user()->id,
                        'updated_at' => Carbon::now(),
                    ];
                    $historyDataUpdateSorting[] = [
                        'name_history' => 'Update Sorting Reject',
                        'content_history' => 'Update Sortir Reject - ' . $pluck_label . ' - ' . $pluck_no_bagian[$key]/* $newKey */ . ' - ' . $pluck_product[$key],
                        'alert_history' => 'warning',
                        'action_history' => 'edit',
                        'status' => 1,
                        'created_by' => Auth::user()->id,
                        'created_at' => Carbon::now(),
                        'updated_by' => Auth::user()->id,
                        'updated_at' => Carbon::now(),
                    ];
                }
                $noBagianArray = /* implode(',',$pluck_no_bagian) */'';
                $productArray = implode(',', $pluck_product);
                $addCutting[] = DB::table('cuttings')->insert($dataCutting);
                if ($addCutting) {
                    $historyCutting[] = DB::table('histories')->insert($historyDataCutting);
                    /* $updateSorting = DB::table('sortings')
                    ->whereIn('sortings.id', $products)
                    ->where('sortings.id_share_line', $id)
                    ->where('sortings.id_production', $idp)
                    ->where('sortings.id_label', $idl)
                    ->update(array(
                    'status' => 1,
                    'updated_by' => Auth::user()->id,
                    'updated_at' => Carbon::now()
                    )); */
                    foreach ($products as $key => $product) {
                        $pluck_product[] = DB::table('sortings')
                            ->where('id', $product)
                            ->where('id_share_line', $id)
                            ->where('id_production', $idp)
                            ->where('id_label', $idl)
                            ->where('status_sorting', 0)
                            ->pluck('produk_bahan_baku')
                            ->first();
                        $updateSorting = DB::table('sortings')
                            ->where('sortings.id_share_line', $id)
                            ->where('sortings.id_production', $idp)
                            ->where('sortings.id_label', $idl)
                            ->where('sortings.status_sorting', 0)
                            ->where('sortings.produk_bahan_baku', $pluck_product[$key])
                            ->update(array(
                                'status' => 1,
                                'updated_by' => Auth::user()->id,
                                'updated_at' => Carbon::now(),
                            ));
                    }
                    if ($updateSorting) {
                        $historySorting[] = DB::table('histories')->insert($historyDataUpdateSorting);
                        return json_encode(['code' => 1, 'message' => 'Data Berhasil Masuk. ' . $pluck_label . ' - ' . $noBagianArray . ' - ' . $productArray]);
                    } else {
                        return json_encode(['code' => 0, 'message' => 'Data Gagal Update']);
                    }
                } else {
                    return json_encode(['code' => 0, 'message' => 'Data Gagal Masuk']);
                }
            } else {
                return redirect()->back()->with('danger', 'Akses tidak diijinkan!');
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

    public function store(Request $request, $id, $idp, $idl, $sid, $zid)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $pluck_label = DB::table('labels')->where('labels.id', $idl)->pluck('labels.label')->first();
                $pluck_product = DB::table('cuttings')
                    ->where('id', $zid)
                    ->where('id_share_line', $id)
                    ->where('id_production', $idp)
                    ->where('id_label', $idl)
                    ->where('no_bagian', $sid)
                    ->pluck('produk_bahan_baku')
                    ->first();
                $cutting_data = DB::table('cuttings')
                    ->where('id', $zid)
                    ->where('id_share_line', $id)
                    ->where('id_production', $idp)
                    ->where('id_label', $idl)
                    ->where('no_bagian', $sid)
                    ->get();
                /* $pluck_reprocess = DB::table('cuttings')
                ->where('id', $zid)
                ->where('id_share_line', $id)
                ->where('id_production', $idp)
                ->where('id_label', $idl)
                ->where('no_bagian', $sid)
                ->pluck('total_reproses')
                ->first(); */
                if (!$cutting_data) {
                    return json_encode(['code' => 0, 'message' => 'Tambah data Cutting gagal']);
                } else {
                    $cutting_update = DB::table('cuttings')
                        ->where('id', $zid)
                        ->where('id_share_line', $id)
                        ->where('id_production', $idp)
                        ->where('id_label', $idl)
                        ->where('no_bagian', $sid)
                    //->where('total_reproses',$pluck_reprocess)
                        ->update(array(
                            'berat_bruto_cutting' => $request['berat_bruto_cutting'],
                            'berat_keranjang_cutting' => $request['berat_keranjang_cutting'],
                            'berat_netto_cutting' => $request['berat_netto_cutting'],
                            'updated_by' => Auth::user()->id,
                            'updated_at' => Carbon::now(),
                        ));
                    if ($cutting_update) {
                        $get_netto_sorting = DB::table('sortings')
                            ->where('sortings.id_share_line', $id)
                            ->where('sortings.id_production', $idp)
                            ->where('sortings.id_label', $idl)
                        //->where('sortings.no_bagian', $sid)
                            ->where('sortings.produk_bahan_baku', $pluck_product)
                        //->where('sortings.total_reproses',$pluck_reprocess)
                            ->pluck('sortings.berat_netto_sorting')
                            ->sum();
                        $shrinkCutting = $get_netto_sorting - $request['berat_netto_cutting'];
                        $calcShrinkCutting = DB::table('cuttings')
                            ->where('id', $zid)
                            ->where('id_share_line', $id)
                            ->where('id_production', $idp)
                            ->where('id_label', $idl)
                            ->where('no_bagian', $sid)
                        //->where('total_reproses',$pluck_reprocess)
                            ->whereNotIn('status', [4, 5, 6])
                            ->update(array(
                                'susut_cutting' => $shrinkCutting,
                                'updated_by' => Auth::user()->id,
                                'updated_at' => Carbon::now(),
                            ));
                        $totalShrinkNetto = DB::table('cuttings')
                            ->where('cuttings.id_share_line', $id)
                            ->where('cuttings.id_production', $idp)
                            ->where('cuttings.id_label', $idl)
                            ->where('cuttings.no_bagian', $sid)
                            ->where('cuttings.status_sorting', 1)
                            ->pluck('cuttings.susut_cutting')
                            ->sum();
                        $shrinkMushroomCutting = $totalShrinkNetto - $request['berat_netto_cutting'];
                        $calcShrinkMushroomCutting = DB::table('cuttings')
                            ->where('id', $zid)
                            ->where('id_share_line', $id)
                            ->where('id_production', $idp)
                            ->where('id_label', $idl)
                            ->where('no_bagian', $sid)
                        //->where('total_reproses',$pluck_reprocess)
                            ->where('status', 6)
                            ->update(array(
                                /* 'berat_bruto_cutting' => $shrinkMushroomCutting,
                            'berat_netto_cutting' => $shrinkMushroomCutting, */
                                'susut_cutting' => $shrinkMushroomCutting,
                                'updated_by' => Auth::user()->id,
                                'updated_at' => Carbon::now(),
                            ));
                        //if ($calcShrinkCutting) {
                        $dataSelectedCutting = DB::table('cuttings')
                            ->where('id', $zid)
                            ->where('id_share_line', $id)
                            ->where('id_production', $idp)
                            ->where('id_label', $idl)
                            ->where('no_bagian', $sid)
                        //->where('total_reproses',$pluck_reprocess)
                            ->pluck('status_sorting')
                            ->first();
                        if ($dataSelectedCutting == 1) {
                            $pluckDataCutting = DB::table('cuttings')
                                ->where('id', $zid)
                                ->where('id_share_line', $id)
                                ->where('id_production', $idp)
                                ->where('id_label', $idl)
                                ->where('no_bagian', $sid)
                            //->where('total_reproses',$pluck_reprocess)
                                ->select('cuttings.*')
                                ->first();
                            $addSieveDust = DB::table('cuttings')->insert([
                                'id_share_line' => $id,
                                'id_production' => $idp,
                                'id_label' => $idl,
                                'no_bagian' => $sid,
                                'no_urut' => $pluckDataCutting->no_urut,
                                'produk_bahan_baku' => 'Debu Ayakan ' . $pluckDataCutting->produk_bahan_baku,
                                'berat_bruto_cutting' => 0,
                                'berat_keranjang_cutting' => 0,
                                'berat_netto_cutting' => 0,
                                'susut_cutting' => 0,
                                'total_reproses' => $pluckDataCutting->total_reproses,
                                'status_sorting' => 0,
                                'status' => 5,
                                'created_by' => Auth::user()->id,
                                'created_at' => Carbon::now(),
                                'updated_by' => Auth::user()->id,
                                'updated_at' => Carbon::now(),
                            ]);
                            $addMushroomDust = DB::table('cuttings')->insert([
                                'id_share_line' => $id,
                                'id_production' => $idp,
                                'id_label' => $idl,
                                'no_bagian' => $sid,
                                'no_urut' => $pluckDataCutting->no_urut,
                                'produk_bahan_baku' => 'Jamur ' . $pluckDataCutting->produk_bahan_baku,
                                'berat_bruto_cutting' => 0,
                                'berat_keranjang_cutting' => 0,
                                'berat_netto_cutting' => 0,
                                'susut_cutting' => $pluckDataCutting->susut_cutting,
                                'total_reproses' => $pluckDataCutting->total_reproses,
                                'status_sorting' => 0,
                                'status' => 6,
                                'created_by' => Auth::user()->id,
                                'created_at' => Carbon::now(),
                                'updated_by' => Auth::user()->id,
                                'updated_at' => Carbon::now(),
                            ]);
                            DB::table('histories')
                                ->insert([
                                    'name_history' => 'Save Cutting Finish',
                                    'content_history' => 'Simpan Cutting Finish Berhasil - ' . $pluck_label . ' - ' . $sid . ' - ' . $pluck_product,
                                    'alert_history' => 'warning',
                                    'action_history' => 'edit',
                                    'status' => 1,
                                    'created_by' => Auth::user()->id,
                                    'created_at' => Carbon::now(),
                                    'updated_by' => Auth::user()->id,
                                    'updated_at' => Carbon::now(),
                                ]);
                            return json_encode(['code' => 1, 'message' => 'Simpan Cutting Finish Berhasil - ' . $pluck_label . ' - ' . $sid . ' - ' . $pluck_product]);
                        } else if ($dataSelectedCutting == 0) {
                            DB::table('histories')
                                ->insert([
                                    'name_history' => 'Save Cutting Reject',
                                    'content_history' => 'Simpan Cutting Reject Berhasil - ' . $pluck_label . ' - ' . $sid . ' - ' . $pluck_product,
                                    'alert_history' => 'warning',
                                    'action_history' => 'edit',
                                    'status' => 1,
                                    'created_by' => Auth::user()->id,
                                    'created_at' => Carbon::now(),
                                    'updated_by' => Auth::user()->id,
                                    'updated_at' => Carbon::now(),
                                ]);
                            return json_encode(['code' => 1, 'message' => 'Simpan Cutting Reject Berhasil - ' . $pluck_label . ' - ' . $sid . ' - ' . $pluck_product]);
                        }
                        /* } else {
                    return json_encode(['code' => 0, 'message' => 'Simpan Cutting gagal']);
                    } */
                    } else {
                        return json_encode(['code' => 0, 'message' => 'Simpan Cutting gagal']);
                    }
                }
            } else {
                return redirect()->back()->with('danger', 'Akses tidak diijinkan!');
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

    public function store_reject_view(Request $request, $id, $idp, $idl, $sid, $zid)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $pluck_label = DB::table('labels')->where('labels.id', $idl)->pluck('labels.label')->first();
                $pluck_product = DB::table('cuttings')
                    ->where('id', $zid)
                    ->where('id_share_line', $id)
                    ->where('id_production', $idp)
                    ->where('id_label', $idl)
                    ->where('no_bagian', $sid)
                    ->pluck('produk_bahan_baku')
                    ->first();
                $cutting_data = DB::table('cuttings')
                    ->where('id', $zid)
                    ->where('id_share_line', $id)
                    ->where('id_production', $idp)
                    ->where('id_label', $idl)
                    ->where('no_bagian', $sid)
                    ->get();
                /* $pluck_reprocess = DB::table('cuttings')
                ->where('id', $zid)
                ->where('id_share_line', $id)
                ->where('id_production', $idp)
                ->where('id_label', $idl)
                ->where('no_bagian', $sid)
                ->pluck('total_reproses')
                ->first(); */
                if (!$cutting_data) {
                    return json_encode(['code' => 0, 'message' => 'Tambah data Cutting gagal']);
                } else {
                    $cutting_update = DB::table('cuttings')
                        ->where('id', $zid)
                        ->where('id_share_line', $id)
                        ->where('id_production', $idp)
                        ->where('id_label', $idl)
                        ->where('no_bagian', $sid)
                    //->where('total_reproses',$pluck_reprocess)
                        ->update(array(
                            'berat_bruto_cutting' => $request['susut_cutting'],
                            'berat_netto_cutting' => $request['susut_cutting'],
                            'susut_cutting' => $request['susut_cutting'],
                            'updated_by' => Auth::user()->id,
                            'updated_at' => Carbon::now(),
                        ));
                    if ($cutting_update) {
                        DB::table('histories')
                            ->insert([
                                'name_history' => 'Save Cutting Jamur',
                                'content_history' => 'Simpan Cutting Jamur Berhasil - ' . $pluck_label . ' - ' . $sid . ' - ' . $pluck_product,
                                'alert_history' => 'warning',
                                'action_history' => 'edit',
                                'status' => 1,
                                'created_by' => Auth::user()->id,
                                'created_at' => Carbon::now(),
                                'updated_by' => Auth::user()->id,
                                'updated_at' => Carbon::now(),
                            ]);
                        return json_encode(['code' => 1, 'message' => 'Simpan Cutting Jamur Berhasil - ' . $pluck_label . ' - ' . $sid . ' - ' . $pluck_product]);
                    } else {
                        return json_encode(['code' => 0, 'message' => 'Simpan Cutting Jamur gagal']);
                    }
                }
            } else {
                return redirect()->back()->with('danger', 'Akses tidak diijinkan!');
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

    public function store_tracing(Request $request, $id, $idp, $idl, $sid, $zid)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $pluck_label = DB::table('labels')->where('labels.id', $idl)->pluck('labels.label')->first();
                $newProduct = $request['new_product'];
                if (str_contains($newProduct, ' ')) {
                    $newProductTitle = Str::squish(Str::title($newProduct));
                    $newProductUpper = null;
                } else if (!str_contains($newProduct, ' ')) {
                    $newProductTitle = null;
                    $newProductUpper = Str::squish(Str::upper($newProduct));
                } else {
                    $newProductTitle = null;
                    $newProductUpper = null;
                }
                $finishProduct = $request['finish_product'];
                $rejectProduct = $request['reject_product'];
                if ($finishProduct == null) {
                    $finishProduct = '';
                } else if ($rejectProduct == null) {
                    $rejectProduct = '';
                }
                $newNumber = DB::table('cuttings')
                    ->where('id_share_line', $id)
                    ->where('id_production', $idp)
                    ->where('id_label', $idl)
                    ->where('no_bagian', $sid)
                    ->where('status_sorting', 1)
                    ->pluck('no_urut')
                    ->first();
                if ($newNumber) {
                    $newNumberForTracing = $newNumber;
                } else {
                    $newNumberForTracing = 1;
                }
                /* $pluckFinishReprocess = DB::table('cuttings')
                ->where('id_share_line', $id)
                ->where('id_production', $idp)
                ->where('id_label', $idl)
                ->where('no_bagian', $sid)
                ->where('status_sorting',1)
                ->where('produk_bahan_baku',$finishProduct)
                ->pluck('total_reproses')
                ->first();
                $pluckRejectReprocess = DB::table('cuttings')
                ->where('id_share_line', $id)
                ->where('id_production', $idp)
                ->where('id_label', $idl)
                ->where('no_bagian', $sid)
                ->where('status_sorting',0)
                ->where('produk_bahan_baku',$rejectProduct)
                ->pluck('total_reproses')
                ->first(); */
                $getBrutoFinishCutting = DB::table('cuttings')
                    ->where('id_share_line', $id)
                    ->where('id_production', $idp)
                    ->where('id_label', $idl)
                    ->where('no_bagian', $sid)
                    ->where('status_sorting', 1)
                    ->whereNot('status', 5)
                    ->where('produk_bahan_baku', $finishProduct)
                    ->pluck('berat_bruto_cutting')
                    ->sum();
                $getBrutoRejectCutting = DB::table('cuttings')
                    ->where('id_share_line', $id)
                    ->where('id_production', $idp)
                    ->where('id_label', $idl)
                    ->where('no_bagian', $sid)
                    ->where('status_sorting', 0)
                    ->whereNot('status', 5)
                    ->where('produk_bahan_baku', $rejectProduct)
                    ->pluck('berat_bruto_cutting')
                    ->sum();
                $sumBrutoForTracing = $getBrutoFinishCutting + $getBrutoRejectCutting;
                $getCartFinishCutting = DB::table('cuttings')
                    ->where('id_share_line', $id)
                    ->where('id_production', $idp)
                    ->where('id_label', $idl)
                    ->where('no_bagian', $sid)
                    ->where('status_sorting', 1)
                    ->whereNot('status', 5)
                    ->where('produk_bahan_baku', $finishProduct)
                    ->pluck('berat_keranjang_cutting')
                    ->first();
                $getCartRejectCutting = DB::table('cuttings')
                    ->where('id_share_line', $id)
                    ->where('id_production', $idp)
                    ->where('id_label', $idl)
                    ->where('no_bagian', $sid)
                    ->where('status_sorting', 0)
                    ->whereNot('status', 5)
                    ->where('produk_bahan_baku', $rejectProduct)
                    ->pluck('berat_keranjang_cutting')
                    ->first();
                $sumCartForTracing = $getCartFinishCutting/* + $getCartRejectCutting */;
                $getNettoFinishCutting = DB::table('cuttings')
                    ->where('id_share_line', $id)
                    ->where('id_production', $idp)
                    ->where('id_label', $idl)
                    ->where('no_bagian', $sid)
                    ->where('status_sorting', 1)
                    ->whereNot('status', 5)
                    ->where('produk_bahan_baku', $finishProduct)
                    ->pluck('berat_netto_cutting')
                    ->sum();
                $getNettoRejectCutting = DB::table('cuttings')
                    ->where('id_share_line', $id)
                    ->where('id_production', $idp)
                    ->where('id_label', $idl)
                    ->where('no_bagian', $sid)
                    ->where('status_sorting', 0)
                    ->whereNot('status', 5)
                    ->where('produk_bahan_baku', $rejectProduct)
                    ->pluck('berat_netto_cutting')
                    ->sum();
                $sumNettoForTracing = $getNettoFinishCutting + $getNettoRejectCutting;
                $getShrinkFinishCutting = DB::table('cuttings')
                    ->where('id_share_line', $id)
                    ->where('id_production', $idp)
                    ->where('id_label', $idl)
                    ->where('no_bagian', $sid)
                    ->where('status_sorting', 1)
                    ->whereNot('status', 5)
                    ->where('produk_bahan_baku', $finishProduct)
                    ->pluck('susut_cutting')
                    ->sum();
                $getShrinkRejectCutting = DB::table('cuttings')
                    ->where('id_share_line', $id)
                    ->where('id_production', $idp)
                    ->where('id_label', $idl)
                    ->where('no_bagian', $sid)
                    ->where('status_sorting', 0)
                    ->whereNot('status', 5)
                    ->where('produk_bahan_baku', $rejectProduct)
                    ->pluck('susut_cutting')
                    ->sum();
                $sumShrinkForTracing = $getShrinkFinishCutting + $getShrinkRejectCutting;
                if ($newProductTitle) {
                    $dataTracingCutting = [
                        'id_share_line' => $id,
                        'id_production' => $idp,
                        'id_label' => $idl,
                        'no_bagian' => $sid,
                        'no_urut' => $newNumberForTracing,
                        'produk_bahan_baku' => $newProductTitle,
                        'berat_bruto_cutting' => $sumBrutoForTracing,
                        'berat_keranjang_cutting' => $sumCartForTracing,
                        'berat_netto_cutting' => $sumNettoForTracing,
                        'susut_cutting' => $sumShrinkForTracing,
                        'total_reproses' => 0,
                        'status_sorting' => 1,
                        'finish_tracing' => $finishProduct,
                        'reject_tracing' => $rejectProduct,
                        'status' => 4,
                        'created_by' => Auth::user()->id,
                        'created_at' => Carbon::now(),
                        'updated_by' => Auth::user()->id,
                        'updated_at' => Carbon::now(),
                    ];
                } else if ($newProductUpper) {
                    $dataTracingCutting = [
                        'id_share_line' => $id,
                        'id_production' => $idp,
                        'id_label' => $idl,
                        'no_bagian' => $sid,
                        'no_urut' => $newNumberForTracing,
                        'produk_bahan_baku' => $newProductUpper,
                        'berat_bruto_cutting' => $sumBrutoForTracing,
                        'berat_keranjang_cutting' => $sumCartForTracing,
                        'berat_netto_cutting' => $sumNettoForTracing,
                        'susut_cutting' => $sumShrinkForTracing,
                        'total_reproses' => 0,
                        'status_sorting' => 1,
                        'finish_tracing' => $finishProduct,
                        'reject_tracing' => $rejectProduct,
                        'status' => 4,
                        'created_by' => Auth::user()->id,
                        'created_at' => Carbon::now(),
                        'updated_by' => Auth::user()->id,
                        'updated_at' => Carbon::now(),
                    ];
                }
                $addTracingCutting = DB::table('cuttings')->insert($dataTracingCutting);
                if ($addTracingCutting) {
                    DB::table('histories')
                        ->insert([
                            'name_history' => 'Save Cutting Tracing',
                            'content_history' => 'Simpan Cutting Produk Baru Berhasil - ' . $pluck_label . ' - ' . $sid . ' - ' . $newProduct,
                            'alert_history' => 'success',
                            'action_history' => 'plus',
                            'status' => 1,
                            'created_by' => Auth::user()->id,
                            'created_at' => Carbon::now(),
                            'updated_by' => Auth::user()->id,
                            'updated_at' => Carbon::now(),
                        ]);
                    $updateFinishCutting = DB::table('cuttings')
                        ->where('id_share_line', $id)
                        ->where('id_production', $idp)
                        ->where('id_label', $idl)
                        ->where('no_bagian', $sid)
                        ->where('status_sorting', 1)
                        ->whereNot('status', 5)
                        ->where('produk_bahan_baku', $finishProduct)
                        ->update(array(
                            'status' => 99,
                            'updated_by' => Auth::user()->id,
                            'updated_at' => Carbon::now(),
                        ));
                    $updateRejectCutting = DB::table('cuttings')
                        ->where('id_share_line', $id)
                        ->where('id_production', $idp)
                        ->where('id_label', $idl)
                        ->where('no_bagian', $sid)
                        ->where('status_sorting', 0)
                        ->whereNot('status', 5)
                        ->where('produk_bahan_baku', $rejectProduct)
                        ->update(array(
                            'status' => 99,
                            'updated_by' => Auth::user()->id,
                            'updated_at' => Carbon::now(),
                        ));
                    if ($updateFinishCutting || $updateRejectCutting) {
                        DB::table('histories')
                            ->insert([
                                'name_history' => 'Update Cutting Old Finish Product',
                                'content_history' => 'Update Cutting Produk Finish Lama Berhasil - ' . $pluck_label . ' - ' . $sid . ' - ' . $finishProduct,
                                'alert_history' => 'warning',
                                'action_history' => 'edit',
                                'status' => 1,
                                'created_by' => Auth::user()->id,
                                'created_at' => Carbon::now(),
                                'updated_by' => Auth::user()->id,
                                'updated_at' => Carbon::now(),
                            ]);
                        DB::table('histories')
                            ->insert([
                                'name_history' => 'Update Cutting Old Reject Product',
                                'content_history' => 'Update Cutting Produk Reject Lama Berhasil - ' . $pluck_label . ' - ' . $sid . ' - ' . $rejectProduct,
                                'alert_history' => 'warning',
                                'action_history' => 'edit',
                                'status' => 1,
                                'created_by' => Auth::user()->id,
                                'created_at' => Carbon::now(),
                                'updated_by' => Auth::user()->id,
                                'updated_at' => Carbon::now(),
                            ]);
                        return json_encode(['code' => 1, 'message' => 'Simpan Cutting Produk Baru Berhasil - ' . $pluck_label . ' - ' . $sid . ' - ' . $newProduct]);
                    } else {
                        return json_encode(['code' => 0, 'message' => 'Update Cutting produk Lama gagal']);
                    }
                } else {
                    return json_encode(['code' => 0, 'message' => 'Simpan Cutting produk Baru gagal']);
                }
            } else {
                return redirect()->back()->with('danger', 'Akses tidak diijinkan!');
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

    public function destroy(Request $request, $id, $idp, $idl, $sid, $zid)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $pluck_label = DB::table('labels')->where('labels.id', $idl)->pluck('labels.label')->first();
                $pluck_product = DB::table('cuttings')
                    ->where('id', $zid)
                    ->where('id_share_line', $id)
                    ->where('id_production', $idp)
                    ->where('id_label', $idl)
                    ->where('no_bagian', $sid)
                    ->whereNot('status', 5)
                    ->pluck('produk_bahan_baku')
                    ->first();
                $pluckFinishProductTracing = DB::table('cuttings')
                    ->where('id', $zid)
                    ->where('id_share_line', $id)
                    ->where('id_production', $idp)
                    ->where('id_label', $idl)
                    ->where('no_bagian', $sid)
                    ->whereNot('status', 5)
                    ->pluck('finish_tracing')
                    ->first();
                $pluckRejectProductTracing = DB::table('cuttings')
                    ->where('id', $zid)
                    ->where('id_share_line', $id)
                    ->where('id_production', $idp)
                    ->where('id_label', $idl)
                    ->where('no_bagian', $sid)
                    ->whereNot('status', 5)
                    ->pluck('reject_tracing')
                    ->first();
                $pluck_reprocess = DB::table('cuttings')
                    ->where('id', $zid)
                    ->where('id_share_line', $id)
                    ->where('id_production', $idp)
                    ->where('id_label', $idl)
                    ->where('no_bagian', $sid)
                    ->whereNot('status', 5)
                    ->pluck('total_reproses')
                    ->first();
                $deleteCutting = DB::table('cuttings')
                    ->where('id', $zid)
                    ->where('id_share_line', $id)
                    ->where('id_production', $idp)
                    ->where('id_label', $idl)
                    ->where('no_bagian', $sid)
                    ->delete();
                $deleteSieveDustCutting = DB::table('cuttings')
                    ->where('id_share_line', $id)
                    ->where('id_production', $idp)
                    ->where('id_label', $idl)
                    ->where('no_bagian', $sid)
                    ->where('status', 5)
                    ->where('produk_bahan_baku', 'Debu Ayakan ' . $pluck_product)
                    ->delete();
                $deleteMushroomCutting = DB::table('cuttings')
                    ->where('id_share_line', $id)
                    ->where('id_production', $idp)
                    ->where('id_label', $idl)
                    ->where('no_bagian', $sid)
                    ->where('status', 6)
                    ->where('produk_bahan_baku', 'Jamur ' . $pluck_product)
                    ->delete();
                $dataCuttingForDelete = DB::table('cuttings')
                    ->where('id_share_line', $id)
                    ->where('id_production', $idp)
                    ->where('id_label', $idl)
                    ->where('no_bagian', $sid)
                    ->where('id', $zid)
                    ->whereNot('status', 5)
                    ->select('status_sorting')
                    ->first();
                if ($pluckFinishProductTracing != null || $pluckRejectProductTracing != null) {
                    $updateFinishCutting = DB::table('cuttings')
                        ->where('id_share_line', $id)
                        ->where('id_production', $idp)
                        ->where('id_label', $idl)
                        ->where('no_bagian', $sid)
                        ->where('produk_bahan_baku', $pluckFinishProductTracing)
                        ->where('status_sorting', 1)
                        ->whereNot('status', 5)
                        ->update(array(
                            'status' => 1,
                            'updated_by' => Auth::user()->id,
                            'updated_at' => Carbon::now(),
                        ));
                    $updateRejectCutting = DB::table('cuttings')
                        ->where('id_share_line', $id)
                        ->where('id_production', $idp)
                        ->where('id_label', $idl)
                        ->where('no_bagian', $sid)
                        ->where('produk_bahan_baku', $pluckRejectProductTracing)
                        ->where('status_sorting', 0)
                        ->whereNot('status', 5)
                        ->update(array(
                            'status' => 1,
                            'updated_by' => Auth::user()->id,
                            'updated_at' => Carbon::now(),
                        ));
                    DB::table('histories')
                        ->insert([
                            'name_history' => 'Update Cutting',
                            'content_history' => 'Update Cutting - ' . $pluck_label . ' - ' . $sid . ' - ' . $pluck_product,
                            'alert_history' => 'warning',
                            'action_history' => 'edit',
                            'status' => 1,
                            'created_by' => Auth::user()->id,
                            'created_at' => Carbon::now(),
                            'updated_by' => Auth::user()->id,
                            'updated_at' => Carbon::now(),
                        ]);
                    return json_encode(['code' => 1, 'message' => 'Hapus Cutting Produk Bary berhasil. Cutting. - ' . $pluck_label . ' - ' . $sid . ' - ' . $pluck_product]);
                } else if (!$dataCuttingForDelete) {
                    DB::table('sortings')
                        ->where('sortings.id_share_line', $id)
                        ->where('sortings.id_production', $idp)
                        ->where('sortings.id_label', $idl)
                    //->where('sortings.no_bagian', $sid)
                        ->where('sortings.produk_bahan_baku', $pluck_product)
                    //->where('sortings.total_reproses',$pluck_reprocess)
                        ->update(array(
                            'status' => 0,
                            'updated_by' => Auth::user()->id,
                            'updated_at' => Carbon::now(),
                        ));
                    DB::table('histories')
                        ->insert([
                            'name_history' => 'Update Sorting',
                            'content_history' => 'Update Sortir - ' . $pluck_label . ' - ' . $sid . ' - ' . $pluck_product,
                            'alert_history' => 'warning',
                            'action_history' => 'edit',
                            'status' => 1,
                            'created_by' => Auth::user()->id,
                            'created_at' => Carbon::now(),
                            'updated_by' => Auth::user()->id,
                            'updated_at' => Carbon::now(),
                        ]);
                    if ($deleteCutting && $deleteSieveDustCutting && $deleteMushroomCutting) {
                        DB::table('histories')
                            ->insert([
                                'name_history' => 'Delete Cutting',
                                'content_history' => 'Delete Cutting - ' . $pluck_label . ' - ' . $sid . ' - ' . $pluck_product,
                                'alert_history' => 'danger',
                                'action_history' => 'trash',
                                'status' => 1,
                                'created_by' => Auth::user()->id,
                                'created_at' => Carbon::now(),
                                'updated_by' => Auth::user()->id,
                                'updated_at' => Carbon::now(),
                            ]);
                        return json_encode(['code' => 1, 'message' => 'Hapus Cutting berhasil. Cutting. - ' . $pluck_label . ' - ' . $sid . ' - ' . $pluck_product]);
                    } else {
                        return json_encode(['code' => 0, 'message' => 'Cutting gagal dihapus, mohon coba sekali lagi.']);
                    }
                } else {
                    if ($deleteCutting && $deleteSieveDustCutting && $deleteMushroomCutting) {
                        DB::table('histories')
                            ->insert([
                                'name_history' => 'Delete Cutting',
                                'content_history' => 'Delete Cutting - ' . $pluck_label . ' - ' . $sid . ' - ' . $pluck_product,
                                'alert_history' => 'danger',
                                'action_history' => 'trash',
                                'status' => 1,
                                'created_by' => Auth::user()->id,
                                'created_at' => Carbon::now(),
                                'updated_by' => Auth::user()->id,
                                'updated_at' => Carbon::now(),
                            ]);
                        return json_encode(['code' => 1, 'message' => 'Hapus Cutting berhasil. Cutting. - ' . $pluck_label . ' - ' . $sid . ' - ' . $pluck_product]);
                    } else {
                        return json_encode(['code' => 0, 'message' => 'Cutting gagal dihapus, mohon coba sekali lagi.']);
                    }
                }
            } else {
                return redirect()->back()->with('danger', 'Akses tidak diijinkan!');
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
