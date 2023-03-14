<?php

namespace App\Http\Controllers;

use DataTables;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class SortingController extends Controller
{
    /* NOTES */
    /*
    A. For Status Sorting for Sorting, Cutting, Reprocess, and Ultraviolets:
    0 are Rejected
    1 are Finished Good
    B. For Status in Sorting
    0 in Sorting
    1 in Cutting
    2 in Reprocess
    3 in Ultraviolets
    4 in New Product (Cutting)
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
            $dataForPrintSorting = DB::table('share_lines')->select('share_lines.*')->where('share_lines.id', $id)->where('share_lines.id_label', $idl)->where('share_lines.id_production', $idp)->first();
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
            $dataSorting = DB::table('productions')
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
            if (! $dataSorting) {
                return redirect()->route('transfer-produksi')->with('danger', 'Data Incoming, Transfer, Pre-Cracking, dan Cracking belum terisi. Mohon isi data terlebih dahulu.');
            } elseif (! $dataShareLine) {
                return redirect()->route('share-line')->with('danger', 'Data Share Line belum terisi.');
            } else {
                return view('produksi/share-line/sortir', compact(
                    'firstName',
                    'lastName',
                    'dataShareLine',
                    'usersForLine',
                    'dataSorting',
                    'dataForPrintSorting'
                ));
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

    public function get_count_sorting(Request $request, $id, $idp, $idl)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $countTotalSorting = DB::table('sortings')
                    ->select('sortings.*')
                    ->where('sortings.id_share_line', $id)
                    ->where('sortings.id_production', $idp)
                    ->where('sortings.id_label', $idl)
                    ->count();
                if ($countTotalSorting) {
                    return json_encode(['code' => 1, 'count' => $countTotalSorting]);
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

    public function get_product_raw_material(Request $request, $id, $idp, $idl, $position)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $term = trim($request->q);
                if ($position == 'Finish' || $position == 'finish') {
                    $fetch_db = DB::table('labels')
                        ->join('raw_materials', 'raw_materials.id', 'labels.id_bahan_baku')
                        ->select('labels.id', 'raw_materials.*')
                        ->where('labels.id', $idl)
                        ->where('raw_materials.status', 1)
                        ->first();
                    $tags = explode(',', $fetch_db->produk_bahan_baku);
                    $check_db = DB::table('sortings')
                        ->select('produk_bahan_baku')
                        ->where('id_production', $idp)
                        ->where('id_label', $idl)
                        ->where('id_share_line', $id)
                        ->where('status_sorting', 1)
                        ->get();
                    $formatted_tags = [];
                    foreach ($tags as $key => $tag) {
                        $check_last_db = DB::table('sortings')
                            ->where('id_production', $idp)
                            ->where('id_label', $idl)
                            ->where('id_share_line', $id)
                            ->where('status_sorting', 0)
                            ->where('produk_bahan_baku', $tag)
                            ->first();
                        if ((! $check_last_db) || ($check_last_db === null)) {
                            $formatted_all_tags[] = ['id' => $tag, 'text' => $tag];
                        } elseif (($check_last_db) && (strpos($check_db, $tag) !== false)) {
                            unset($check_db[$key]);
                            $formatted_tags[] = ['id' => $tag, 'text' => $tag];
                        }
                    }
                    if ($formatted_all_tags) {
                        return response()->json($formatted_all_tags);
                    } elseif ($formatted_tags) {
                        return response()->json($formatted_tags);
                    }
                } elseif ($position == 'Reject' || $position == 'reject') {
                    $fetch_db = DB::table('labels')
                        ->join('raw_materials', 'raw_materials.id', 'labels.id_bahan_baku')
                        ->select('labels.id', 'raw_materials.*')
                        ->where('labels.id', $idl)
                        ->where('raw_materials.status', 1)
                        ->first();
                    $tags = explode(',', $fetch_db->produk_bahan_baku);
                    $check_db = DB::table('sortings')
                        ->select('produk_bahan_baku')
                        ->where('id_production', $idp)
                        ->where('id_label', $idl)
                        ->where('id_share_line', $id)
                        ->where('status_sorting', 0)
                        ->get();
                    $formatted_tags = [];
                    foreach ($tags as $key => $tag) {
                        $check_last_db = DB::table('sortings')
                            ->where('id_production', $idp)
                            ->where('id_label', $idl)
                            ->where('id_share_line', $id)
                            ->where('status_sorting', 1)
                            ->where('produk_bahan_baku', $tag)
                            ->first();
                        if ((! $check_last_db) || ($check_last_db === null)) {
                            $formatted_all_tags[] = ['id' => $tag, 'text' => $tag];
                        } elseif (($check_last_db) && (strpos($check_db, $tag) !== false)) {
                            unset($check_db[$key]);
                            $formatted_tags[] = ['id' => $tag, 'text' => $tag];
                        }
                    }
                    if ($formatted_all_tags) {
                        return response()->json($formatted_all_tags);
                    } elseif ($formatted_tags) {
                        return response()->json($formatted_tags);
                    }

                    return response()->json($formatted_tags);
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

    public function get_cracking_sorting(Request $request, $id, $idp, $idl)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $sumTotalCracking = DB::table('sortings')
                    ->join('label_details', 'label_details.no_bagian', 'sortings.no_bagian')
                    ->join('crackings', 'crackings.no_bagian', 'sortings.no_bagian')
                    ->where('sortings.id_share_line', $id)
                    ->where('sortings.id_production', $idp)
                    ->where('sortings.id_label', $idl)
                    ->where('label_details.id_label', $idl)
                    ->where('crackings.id_production', $idp)
                    ->where('crackings.id_label', $idl)
                    ->select('crackings.berat_netto_cracking')
                    ->groupBy('crackings.no_bagian')
                    ->get();
                $totalCracking = null;
                foreach ($sumTotalCracking as $key => $sumTotalCracking) {
                    $totalCracking += $sumTotalCracking->berat_netto_cracking;
                }
                if ($totalCracking) {
                    return json_encode(['code' => 1, 'count' => number_format($totalCracking, 2)]);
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

    public function get_finish_sorting(Request $request, $id, $idp, $idl)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $sumTotalFinishSorting = DB::table('sortings')
                    ->where('sortings.id_share_line', $id)
                    ->where('sortings.id_production', $idp)
                    ->where('sortings.id_label', $idl)
                    ->where('sortings.status_sorting', 1)
                    ->select('sortings.berat_netto_sorting')
                    ->pluck('sortings.berat_netto_sorting')
                    ->sum();
                if ($sumTotalFinishSorting) {
                    return json_encode(['code' => 1, 'count' => number_format($sumTotalFinishSorting, 2)]);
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

    public function get_reject_sorting(Request $request, $id, $idp, $idl)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $sumTotalRejectSorting = DB::table('sortings')
                    ->where('sortings.id_share_line', $id)
                    ->where('sortings.id_production', $idp)
                    ->where('sortings.id_label', $idl)
                    ->where('sortings.status_sorting', 0)
                    ->select('sortings.berat_netto_sorting')
                    ->pluck('sortings.berat_netto_sorting')
                    ->sum();
                if ($sumTotalRejectSorting) {
                    return json_encode(['code' => 1, 'count' => number_format($sumTotalRejectSorting, 2)]);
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

    public function get_shrink_sorting(Request $request, $id, $idp, $idl)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $sumTotalShrinkSorting = DB::table('sortings')
                    ->select('sortings.*')
                    ->where('sortings.id_share_line', $id)
                    ->where('sortings.id_production', $idp)
                    ->where('sortings.id_label', $idl)
                    ->whereNotIn('sortings.status', [2])
                    ->groupBy('sortings.no_bagian')
                    ->pluck('sortings.susut_sorting')
                    ->sum();
                if ($sumTotalShrinkSorting) {
                    return json_encode(['code' => 1, 'count' => number_format($sumTotalShrinkSorting, 2)]);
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
                        'sortings.no_urut',
                        'label_details.label_detail',
                        'sortings.produk_bahan_baku',
                        'sortings.berat_bruto_sorting',
                        'sortings.berat_keranjang_sorting',
                        'sortings.berat_netto_sorting',
                        'sortings.susut_sorting',
                        'sortings.status_sorting',
                        'sortings.total_reproses',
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
                    ->where('share_lines.id', $id);

                return Datatables::of($dataFinishSorting)
                    ->addIndexColumn()
                    ->addColumn('no_bagian', function ($row) {
                        $data = '';
                        $data .= $row->no_bagian;

                        return $data;
                    })
                    ->addColumn('label_detail', function ($row) {
                        $data = '';
                        $data .= $row->label_detail;

                        return $data;
                    })
                    ->addColumn('produk_bahan_baku', function ($row) {
                        $data = '';
                        if ($row->total_reproses == 0 || $row->total_reproses == null) {
                            $data .= $row->produk_bahan_baku;

                            return $data;
                        } else {
                            $data .= $row->produk_bahan_baku.' (R'.$row->total_reproses.')';

                            return $data;
                        }
                    })
                    ->addColumn('berat_bruto_sorting', function ($row) {
                        $dataFinishSorting['id'] = $row->id;
                        $dataFinishSorting['no_bagian'] = $row->no_bagian;
                        $dataFinishSorting['berat_bruto_sorting'] = $row->berat_bruto_sorting;

                        return view('components.production.sorting.finish.berat-bruto-sortir', $dataFinishSorting);
                    })
                    ->addColumn('berat_keranjang_sorting', function ($row) {
                        $dataFinishSorting['id'] = $row->id;
                        $dataFinishSorting['no_bagian'] = $row->no_bagian;
                        $dataFinishSorting['berat_keranjang_sorting'] = $row->berat_keranjang_sorting;

                        return view('components.production.sorting.finish.berat-keranjang-sortir', $dataFinishSorting);
                    })
                    ->addColumn('berat_netto_sorting', function ($row) {
                        $dataFinishSorting['id'] = $row->id;
                        $dataFinishSorting['no_bagian'] = $row->no_bagian;
                        $dataFinishSorting['berat_netto_sorting'] = $row->berat_netto_sorting;

                        return view('components.production.sorting.finish.berat-netto-sortir', $dataFinishSorting);
                    })
                    ->addColumn('percents', function ($row) {
                        if ($row->susut_sorting <= 0) {
                            $sumNettoProduct = DB::table('sortings')
                                ->where('sortings.no_bagian', $row->no_bagian)
                                ->where('sortings.id_share_line', $row->id_share_line)
                                ->where('sortings.id_production', $row->id_production)
                                ->where('sortings.id_label', $row->id_label)
                                ->pluck('sortings.berat_netto_sorting')
                                ->sum();
                            $shrinkPercents = ($row->susut_sorting / $sumNettoProduct);
                            $sumPercents = ((($row->berat_netto_sorting + $shrinkPercents) / $sumNettoProduct) * 100) + $shrinkPercents;
                            $calcPercents = number_format($sumPercents, 2).'%';

                            return $calcPercents;
                        } else {
                            $crackingNettoShrink = DB::table('crackings')
                                ->select('crackings.*')
                                ->where('crackings.id_production', $row->id_production)
                                ->where('crackings.id_label', $row->id_label)
                                ->where('crackings.no_bagian', $row->no_bagian)
                                ->pluck('crackings.berat_netto_cracking')
                                ->first();
                            $calcPercents = number_format(($row->berat_netto_sorting / $crackingNettoShrink) * 100, 2).'%';

                            return $calcPercents;
                        }
                    })
                    ->addColumn('status', function ($row) {
                        $dataFinishSorting['id'] = $row->id;
                        $dataFinishSorting['no_bagian'] = $row->no_bagian;
                        $dataFinishSorting['status'] = $row->status;

                        return view('components.production.sorting.finish.status', $dataFinishSorting);
                    })
                    ->addColumn('save', function ($row) {
                        $dataFinishSorting['id'] = $row->id;
                        $dataFinishSorting['no_bagian'] = $row->no_bagian;
                        $dataFinishSorting['status'] = $row->status;
                        $dataFinishSorting['berat_bruto_sorting'] = $row->berat_bruto_sorting;

                        return view('components.production.sorting.finish.button-save', $dataFinishSorting);
                    })
                    ->addColumn('reset', function ($row) {
                        $dataFinishSorting['id'] = $row->id;
                        $dataFinishSorting['no_bagian'] = $row->no_bagian;
                        $dataFinishSorting['status'] = $row->status;

                        return view('components.production.sorting.finish.button-reset', $dataFinishSorting);
                    })
                    ->rawColumns([
                        'no_bagian',
                        'label_detail',
                        'produk_bahan_baku',
                        'berat_bruto_sorting',
                        'berat_keranjang_sorting',
                        'berat_netto_sorting',
                        'percents',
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
                        'sortings.no_urut',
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
                    ->where('share_lines.id', $id);

                return Datatables::of($dataRejectSorting)
                    ->addIndexColumn()
                    ->addColumn('no_bagian', function ($row) {
                        $data = '';
                        $data .= $row->no_bagian;

                        return $data;
                    })
                    ->addColumn('label_detail', function ($row) {
                        $data = '';
                        $data .= $row->label_detail;

                        return $data;
                    })
                    ->addColumn('produk_bahan_baku', function ($row) {
                        $data = '';
                        if ($row->total_reproses == 0 || $row->total_reproses == null) {
                            $data .= $row->produk_bahan_baku;

                            return $data;
                        } else {
                            $data .= $row->produk_bahan_baku.' (R'.$row->total_reproses.')';

                            return $data;
                        }
                    })
                    ->addColumn('berat_bruto_sorting', function ($row) {
                        $dataRejectSorting['id'] = $row->id;
                        $dataRejectSorting['no_bagian'] = $row->no_bagian;
                        $dataRejectSorting['berat_bruto_sorting'] = $row->berat_bruto_sorting;

                        return view('components.production.sorting.reject.berat-bruto-sortir', $dataRejectSorting);
                    })
                    ->addColumn('berat_keranjang_sorting', function ($row) {
                        $dataRejectSorting['id'] = $row->id;
                        $dataRejectSorting['no_bagian'] = $row->no_bagian;
                        $dataRejectSorting['berat_keranjang_sorting'] = $row->berat_keranjang_sorting;

                        return view('components.production.sorting.reject.berat-keranjang-sortir', $dataRejectSorting);
                    })
                    ->addColumn('berat_netto_sorting', function ($row) {
                        $dataRejectSorting['id'] = $row->id;
                        $dataRejectSorting['no_bagian'] = $row->no_bagian;
                        $dataRejectSorting['berat_netto_sorting'] = $row->berat_netto_sorting;

                        return view('components.production.sorting.reject.berat-netto-sortir', $dataRejectSorting);
                    })
                    ->addColumn('percents', function ($row) {
                        if ($row->susut_sorting <= 0) {
                            $sumNettoProduct = DB::table('sortings')
                                ->where('sortings.no_bagian', $row->no_bagian)
                                ->where('sortings.id_share_line', $row->id_share_line)
                                ->where('sortings.id_production', $row->id_production)
                                ->where('sortings.id_label', $row->id_label)
                                ->pluck('sortings.berat_netto_sorting')
                                ->sum();
                            $shrinkPercents = ($row->susut_sorting / $sumNettoProduct);
                            $sumPercents = ((($row->berat_netto_sorting + $shrinkPercents) / $sumNettoProduct) * 100) + $shrinkPercents;
                            $calcPercents = number_format($sumPercents, 2).'%';

                            return $calcPercents;
                        } else {
                            $crackingNettoShrink = DB::table('crackings')
                                ->select('crackings.*')
                                ->where('crackings.id_production', $row->id_production)
                                ->where('crackings.id_label', $row->id_label)
                                ->where('crackings.no_bagian', $row->no_bagian)
                                ->pluck('crackings.berat_netto_cracking')
                                ->first();
                            $calcPercents = number_format(($row->berat_netto_sorting / $crackingNettoShrink) * 100, 2).'%';

                            return $calcPercents;
                        }
                    })
                    ->addColumn('status', function ($row) {
                        $dataRejectSorting['id'] = $row->id;
                        $dataRejectSorting['no_bagian'] = $row->no_bagian;
                        $dataRejectSorting['status'] = $row->status;

                        return view('components.production.sorting.reject.status', $dataRejectSorting);
                    })
                    ->addColumn('save', function ($row) {
                        $dataRejectSorting['id'] = $row->id;
                        $dataRejectSorting['no_bagian'] = $row->no_bagian;
                        $dataRejectSorting['status'] = $row->status;
                        $dataRejectSorting['berat_bruto_sorting'] = $row->berat_bruto_sorting;

                        return view('components.production.sorting.reject.button-save', $dataRejectSorting);
                    })
                    ->addColumn('reset', function ($row) {
                        $dataRejectSorting['id'] = $row->id;
                        $dataRejectSorting['no_bagian'] = $row->no_bagian;
                        $dataRejectSorting['status'] = $row->status;

                        return view('components.production.sorting.reject.button-reset', $dataRejectSorting);
                    })
                    ->rawColumns([
                        'no_bagian',
                        'label_detail',
                        'produk_bahan_baku',
                        'berat_bruto_sorting',
                        'berat_keranjang_sorting',
                        'berat_netto_sorting',
                        'percents',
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

    public function get_all_shrink_sorting(Request $request, $id, $idp, $idl)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $dataShrinkSorting = DB::table('sortings')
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
                        'sortings.no_urut',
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
                    ->where('sortings.id_share_line', $id)
                    ->where('sortings.id_production', $idp)
                    ->where('sortings.id_label', $idl)
                    ->where('label_details.id_label', $idl)
                    ->where('productions.id', $idp)
                    ->where('share_lines.id', $id)
                //->whereNotIn('sortings.status',[2])
                /* ->groupBy('label_details.label_detail') */;

                return Datatables::of($dataShrinkSorting)
                    ->addIndexColumn()
                    ->addColumn('no_bagian', function ($row) {
                        $data = '';
                        $data .= $row->no_bagian;

                        return $data;
                    })
                    ->addColumn('label_detail', function ($row) {
                        $data = '';
                        $data .= $row->label_detail;

                        return $data;
                    })
                    ->addColumn('produk_bahan_baku', function ($row) {
                        $data = '';
                        if ($row->total_reproses == 0 || $row->total_reproses == null) {
                            $data .= $row->produk_bahan_baku;

                            return $data;
                        } else {
                            $data .= $row->produk_bahan_baku.' (R'.$row->total_reproses.')';

                            return $data;
                        }
                    })
                    ->addColumn('finish_netto', function ($row) {
                        $finishShrink = DB::table('sortings')
                            ->select('sortings.*')
                            ->where('sortings.id_share_line', $row->id_share_line)
                            ->where('sortings.id_production', $row->id_production)
                            ->where('sortings.id_label', $row->id_label)
                            ->where('sortings.no_bagian', $row->no_bagian)
                            ->where('sortings.id', $row->id)
                            ->where('sortings.status_sorting', 1)
                            ->whereNotIn('sortings.status', [2])
                            ->pluck('sortings.berat_netto_sorting')
                            ->first();
                        if ($finishShrink) {
                            $data = '';
                            $data .= $finishShrink.' Kg';

                            return $data;
                        } else {
                            $data = '0 Kg';

                            return $data;
                        }
                    })
                    ->addColumn('reject_netto', function ($row) {
                        $rejectShrink = DB::table('sortings')
                            ->select('sortings.*')
                            ->where('sortings.id_share_line', $row->id_share_line)
                            ->where('sortings.id_production', $row->id_production)
                            ->where('sortings.id_label', $row->id_label)
                            ->where('sortings.no_bagian', $row->no_bagian)
                            ->where('sortings.id', $row->id)
                            ->where('sortings.status_sorting', 0)
                            ->whereNotIn('sortings.status', [2])
                            ->pluck('sortings.berat_netto_sorting')
                            ->first();
                        if ($rejectShrink) {
                            $data = '';
                            $data .= $rejectShrink.' Kg';

                            return $data;
                        } else {
                            $data = '0 Kg';

                            return $data;
                        }
                    })
                    ->addColumn('cracking_netto', function ($row) {
                        $crackingNettoShrink = DB::table('crackings')
                            ->select('crackings.*')
                            ->where('crackings.id_production', $row->id_production)
                            ->where('crackings.id_label', $row->id_label)
                            ->where('crackings.no_bagian', $row->no_bagian)
                            ->pluck('crackings.berat_netto_cracking')
                            ->first();
                        $data = '';
                        $data .= $crackingNettoShrink.' Kg';

                        return $data;
                    })
                    ->addColumn('percents', function ($row) {
                        if ($row->susut_sorting <= 0) {
                            $sumNettoProduct = DB::table('sortings')
                                ->where('sortings.no_bagian', $row->no_bagian)
                                ->where('sortings.id_share_line', $row->id_share_line)
                                ->where('sortings.id_production', $row->id_production)
                                ->where('sortings.id_label', $row->id_label)
                                ->pluck('sortings.berat_netto_sorting')
                                ->sum();
                            $shrinkPercents = ($row->susut_sorting / $sumNettoProduct);
                            $sumPercents = ((($row->berat_netto_sorting + $shrinkPercents) / $sumNettoProduct) * 100) + $shrinkPercents;
                            $calcPercents = number_format($sumPercents, 2).'%';

                            return $calcPercents;
                        } else {
                            $crackingNettoShrink = DB::table('crackings')
                                ->select('crackings.*')
                                ->where('crackings.id_production', $row->id_production)
                                ->where('crackings.id_label', $row->id_label)
                                ->where('crackings.no_bagian', $row->no_bagian)
                                ->pluck('crackings.berat_netto_cracking')
                                ->first();
                            $calcPercents = number_format(($row->berat_netto_sorting / $crackingNettoShrink) * 100, 2).'%';

                            return $calcPercents;
                        }
                    })
                    ->addColumn('susut', function ($row) {
                        if ($row->susut_sorting <= 0) {
                            $sumNettoProduct = DB::table('sortings')
                                ->where('sortings.no_bagian', $row->no_bagian)
                                ->where('sortings.id_share_line', $row->id_share_line)
                                ->where('sortings.id_production', $row->id_production)
                                ->where('sortings.id_label', $row->id_label)
                                ->pluck('sortings.berat_netto_sorting')
                                ->sum();
                            $calcPercents = number_format(($row->susut_sorting / $sumNettoProduct) * 100, 2).'%';

                            return $row->susut_sorting.' Kg ('.$calcPercents.')';
                        } else {
                            $crackingNettoShrink = DB::table('crackings')
                                ->select('crackings.*')
                                ->where('crackings.id_production', $row->id_production)
                                ->where('crackings.id_label', $row->id_label)
                                ->where('crackings.no_bagian', $row->no_bagian)
                                ->pluck('crackings.berat_netto_cracking')
                                ->first();
                            $calcPercents = number_format(($row->susut_sorting / $crackingNettoShrink) * 100, 2).'%';

                            return $row->susut_sorting.' Kg ('.$calcPercents.')';
                        }
                    })
                    ->rawColumns([
                        'no_bagian',
                        'label_detail',
                        'produk_bahan_baku',
                        'finish_netto',
                        'reject_netto',
                        'cracking_netto',
                        'percents',
                        'susut',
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

    public function search_finish_sorting(Request $request, $id, $idp, $idl)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $barcode = $request['finish_searchbarcode'];
                $products = $request['finish_product_lists'];
                $productLists = implode(',', $products);
                $pluck_label = DB::table('labels')->where('labels.id', $idl)->pluck('labels.label')->first();
                $get_no_bagian = DB::table('label_details')
                    ->where('label_details.label_detail_barcode', $barcode)
                    ->where('label_details.id_label', $idl)
                    ->pluck('label_details.no_bagian')
                    ->first();
                $get_netto_cracking = DB::table('crackings')
                    ->select('crackings.*')
                    ->where('crackings.id_production', $idp)
                    ->where('crackings.id_label', $idl)
                    ->where('crackings.no_bagian', $get_no_bagian)
                    ->pluck('crackings.berat_netto_cracking')
                    ->first();
                $check_data = DB::table('label_details')
                    ->join('users as users1', 'users1.id', 'label_details.created_by')
                    ->join('labels', 'labels.id', 'label_details.id_label')
                    ->select('label_details.*')
                    ->where('label_details.id_label', $idl)
                    ->where('label_details.status', 1)
                    ->where('label_details.label_detail_barcode', $barcode)
                    ->get();
                $transfer_reprocess = DB::table('reprocesses')
                    ->join('label_details', 'label_details.id_label', 'reprocesses.id_label')
                    ->select('reprocesses.*', 'label_details.label_detail')
                    ->where('label_details.id_label', $idl)
                    ->where('label_details.label_detail_barcode', $barcode)
                    ->where('reprocesses.id_share_line', $id)
                    ->where('reprocesses.id_production', $idp)
                    ->where('reprocesses.id_label', $idl)
                    ->where('reprocesses.no_bagian', $get_no_bagian)
                    ->where('reprocesses.transfer_finish_sorting', 0)
                    ->first();
                $pluck_reprocess = DB::table('reprocesses')
                    ->join('label_details', 'label_details.id_label', 'reprocesses.id_label')
                    ->where('label_details.id_label', $idl)
                    ->where('label_details.label_detail_barcode', $barcode)
                    ->where('reprocesses.id_share_line', $id)
                    ->where('reprocesses.id_production', $idp)
                    ->where('reprocesses.id_label', $idl)
                    ->where('reprocesses.no_bagian', $get_no_bagian)
                //->where('reprocesses.transfer_finish_sorting',0)
                    ->latest('reprocesses.id')
                    ->pluck('reprocesses.total_reproses')
                    ->first();
                $get_id_sorting = DB::table('sortings')
                    ->select('sortings.*')
                    ->where('sortings.id_share_line', $id)
                    ->where('sortings.id_production', $idp)
                    ->where('sortings.id_label', $idl)
                    ->where('sortings.no_bagian', $get_no_bagian)
                    ->where('sortings.status_sorting', 1)
                    ->where('sortings.status', 0)
                    ->where('sortings.total_reproses', $pluck_reprocess)
                    ->whereIn('sortings.produk_bahan_baku', $products)
                    ->get();
                $check_lines = DB::table('sortings')
                    ->join('label_details', 'label_details.id_label', 'sortings.id_label')
                    ->select('sortings.*', 'label_details.label_detail')
                    ->where('sortings.id_production', $idp)
                    ->where('sortings.id_label', $idl)
                    ->where('sortings.no_bagian', $get_no_bagian)
                    ->where('sortings.status_sorting', 1)
                    //->where('sortings.total_reproses', $pluck_reprocess)
                    ->where('label_details.label_detail_barcode', $barcode)
                    ->first();
                if ($pluck_reprocess) {
                    $pluck_total_reprocess = $pluck_reprocess;
                } else {
                    $pluck_total_reprocess = 0;
                }
                if ($check_data) {
                    if ($check_lines) {
                        return json_encode(['code' => 2, 'message' => 'By Product Sudah Digunakan di Share Line Lainnya : '.$barcode]);
                    } else {
                        if (! $get_id_sorting || ! $transfer_reprocess) {
                            foreach ($products as $key => $product) {
                                $newKey = $key + 1;
                                $dataSorting[] = [
                                    'id_share_line' => $id,
                                    'id_production' => $idp,
                                    'id_label' => $idl,
                                    'no_bagian' => $get_no_bagian,
                                    'no_urut' => $newKey,
                                    'produk_bahan_baku' => $product,
                                    'berat_bruto_sorting' => 0,
                                    'berat_keranjang_sorting' => 0,
                                    'berat_netto_sorting' => 0,
                                    'susut_sorting' => 0,
                                    'status_sorting' => 1,
                                    'total_reproses' => $pluck_total_reprocess,
                                    'status' => 0,
                                    'created_by' => Auth::user()->id,
                                    'created_at' => Carbon::now(),
                                    'updated_by' => Auth::user()->id,
                                    'updated_at' => Carbon::now(),
                                ];
                                $historyDataSorting[] = [
                                    'name_history' => 'Add Sorting Finish',
                                    'content_history' => 'Tambah By Product (Sortir) - '.$pluck_label.' - '.$get_no_bagian.' - '.$product,
                                    'alert_history' => 'success',
                                    'action_history' => 'plus',
                                    'status' => 1,
                                    'created_by' => Auth::user()->id,
                                    'created_at' => Carbon::now(),
                                    'updated_by' => Auth::user()->id,
                                    'updated_at' => Carbon::now(),
                                ];
                            }
                            $addSorting[] = DB::table('sortings')->insert($dataSorting);
                            if ($addSorting) {
                                $update_cracking = DB::table('crackings')
                                    ->where('crackings.id_production', $idp)
                                    ->where('crackings.id_label', $idl)
                                    ->where('crackings.no_bagian', $get_no_bagian)
                                    ->update([
                                        'status' => 1,
                                        'updated_by' => Auth::user()->id,
                                        'updated_at' => Carbon::now(),
                                    ]);
                                $getFinishSorting = DB::table('sortings')
                                    ->where('sortings.id_share_line', $id)
                                    ->where('sortings.id_production', $idp)
                                    ->where('sortings.id_label', $idl)
                                    ->where('sortings.no_bagian', $get_no_bagian)
                                    ->where('sortings.status_sorting', 1)
                                    ->whereNotIn('sortings.status', [2])
                                    ->select('sortings.*')
                                    ->pluck('sortings.berat_netto_sorting')
                                    ->sum();
                                $getRejectSorting = DB::table('sortings')
                                    ->where('sortings.id_share_line', $id)
                                    ->where('sortings.id_production', $idp)
                                    ->where('sortings.id_label', $idl)
                                    ->where('sortings.no_bagian', $get_no_bagian)
                                    ->where('sortings.status_sorting', 0)
                                    ->whereNotIn('sortings.status', [2])
                                    ->select('sortings.*')
                                    ->pluck('sortings.berat_netto_sorting')
                                    ->sum();
                                $shrinkSorting = ($get_netto_cracking - ($getFinishSorting + $getRejectSorting));
                                $calcShrinkSorting = DB::table('sortings')
                                    ->where('sortings.id_share_line', $id)
                                    ->where('sortings.id_production', $idp)
                                    ->where('sortings.id_label', $idl)
                                    ->where('sortings.no_bagian', $get_no_bagian)
                                    ->update([
                                        'susut_sorting' => $shrinkSorting,
                                        'updated_by' => Auth::user()->id,
                                        'updated_at' => Carbon::now(),
                                    ]);
                                //if($calcShrinkSorting) {
                                DB::table('histories')->insert($historyDataSorting);
                                DB::table('histories')
                                    ->insert([
                                        'name_history' => 'Update Cracking',
                                        'content_history' => 'Update Cracking - '.$pluck_label.' - '.$get_no_bagian,
                                        'alert_history' => 'warning',
                                        'action_history' => 'edit',
                                        'status' => 1,
                                        'created_by' => Auth::user()->id,
                                        'created_at' => Carbon::now(),
                                        'updated_by' => Auth::user()->id,
                                        'updated_at' => Carbon::now(),
                                    ]);

                                return json_encode(['code' => 1, 'message' => 'Tambah By Product Berhasil: '.$barcode]);
                                /* } else {
                            return json_encode(['code' => 0, 'message' => 'Tambah By Product Gagal: ' . $barcode]);
                            } */
                            } else {
                                return json_encode(['code' => 0, 'message' => 'Tambah By Product Gagal: '.$barcode]);
                            }
                        } elseif ($transfer_reprocess) {
                            foreach ($products as $key => $product) {
                                $pluckLastNumber = DB::table('sortings')
                                    ->where('sortings.id_share_line', $id)
                                    ->where('sortings.id_production', $idp)
                                    ->where('sortings.id_label', $idl)
                                    ->where('sortings.no_bagian', $get_no_bagian)
                                    ->where('sortings.produk_bahan_baku', $product)
                                    ->where('sortings.status_sorting', 1)
                                /* ->latest('sortings.id') */
                                    ->pluck('sortings.no_urut')
                                    ->first();
                                $newKey = /* $key+1+ */$pluckLastNumber;
                                $dataSortingReprocess[] = [
                                    'id_share_line' => $id,
                                    'id_production' => $idp,
                                    'id_label' => $idl,
                                    'no_bagian' => $get_no_bagian,
                                    'no_urut' => $newKey,
                                    'produk_bahan_baku' => $product,
                                    'berat_bruto_sorting' => 0,
                                    'berat_keranjang_sorting' => 0,
                                    'berat_netto_sorting' => 0,
                                    'susut_sorting' => 0,
                                    'total_reproses' => $pluck_total_reprocess,
                                    'status_sorting' => 1,
                                    'status' => 0,
                                    'created_by' => Auth::user()->id,
                                    'created_at' => Carbon::now(),
                                    'updated_by' => Auth::user()->id,
                                    'updated_at' => Carbon::now(),
                                ];
                                $historyDataSortingReprocess[] = [
                                    'name_history' => 'Add Sorting Finish from Reprocess',
                                    'content_history' => 'Tambah By Product (Sortir) dari Reproses - '.$pluck_label.' - '.$get_no_bagian.' - '.$product,
                                    'alert_history' => 'success',
                                    'action_history' => 'plus',
                                    'status' => 1,
                                    'created_by' => Auth::user()->id,
                                    'created_at' => Carbon::now(),
                                    'updated_by' => Auth::user()->id,
                                    'updated_at' => Carbon::now(),
                                ];
                            }
                            $addSortingReprocess = DB::table('sortings')->insert($dataSortingReprocess);
                            if ($addSortingReprocess) {
                                $updateReprocess = DB::table('reprocesses')
                                    ->where('id_share_line', $id)
                                    ->where('id_production', $idp)
                                    ->where('id_label', $idl)
                                    ->where('no_bagian', $get_no_bagian)
                                    ->where('total_reproses', $pluck_total_reprocess)
                                    ->where('transfer_finish_sorting', 0)
                                    ->update([
                                        'transfer_finish_sorting' => 1,
                                        'updated_by' => Auth::user()->id,
                                        'updated_at' => Carbon::now(),
                                    ]);
                                $update_cracking = DB::table('crackings')
                                    ->where('crackings.id_production', $idp)
                                    ->where('crackings.id_label', $idl)
                                    ->where('crackings.no_bagian', $get_no_bagian)
                                    ->update([
                                        'status' => 1,
                                        'updated_by' => Auth::user()->id,
                                        'updated_at' => Carbon::now(),
                                    ]);
                                $getFinishSorting = DB::table('sortings')
                                    ->where('sortings.id_share_line', $id)
                                    ->where('sortings.id_production', $idp)
                                    ->where('sortings.id_label', $idl)
                                    ->where('sortings.no_bagian', $get_no_bagian)
                                    ->where('sortings.status_sorting', 1)
                                    ->whereNotIn('sortings.status', [2])
                                    ->select('sortings.*')
                                    ->pluck('sortings.berat_netto_sorting')
                                    ->sum();
                                $getRejectSorting = DB::table('sortings')
                                    ->where('sortings.id_share_line', $id)
                                    ->where('sortings.id_production', $idp)
                                    ->where('sortings.id_label', $idl)
                                    ->where('sortings.no_bagian', $get_no_bagian)
                                    ->where('sortings.status_sorting', 0)
                                    ->whereNotIn('sortings.status', [2])
                                    ->select('sortings.*')
                                    ->pluck('sortings.berat_netto_sorting')
                                    ->sum();
                                $shrinkSorting = ($get_netto_cracking - ($getFinishSorting + $getRejectSorting));
                                $calcShrinkSortingReprocess = DB::table('sortings')
                                    ->where('sortings.id_share_line', $id)
                                    ->where('sortings.id_production', $idp)
                                    ->where('sortings.id_label', $idl)
                                    ->where('sortings.no_bagian', $get_no_bagian)
                                    ->update([
                                        'susut_sorting' => $shrinkSorting,
                                        'updated_by' => Auth::user()->id,
                                        'updated_at' => Carbon::now(),
                                    ]);
                                //if($calcShrinkSortingReprocess) {
                                DB::table('histories')->insert($historyDataSortingReprocess);
                                DB::table('histories')
                                    ->insert([
                                        'name_history' => 'Update Reprocess',
                                        'content_history' => 'Update Reproses - '.$pluck_label.' - '.$get_no_bagian,
                                        'alert_history' => 'warning',
                                        'action_history' => 'edit',
                                        'status' => 1,
                                        'created_by' => Auth::user()->id,
                                        'created_at' => Carbon::now(),
                                        'updated_by' => Auth::user()->id,
                                        'updated_at' => Carbon::now(),
                                    ]);

                                return json_encode(['code' => 1, 'message' => 'Tambah By Product dari Reproses Berhasil: '.$barcode]);
                                /* } else {
                            return json_encode(['code' => 0, 'message' => 'Tambah By Product dari Reproses Gagal: ' . $barcode]);
                            } */
                            } else {
                                return json_encode(['code' => 0, 'message' => 'Tambah By Product Gagal: '.$barcode]);
                            }
                        } elseif ($get_id_sorting) {
                            return json_encode(['code' => 2, 'message' => 'By Product Sudah Ada : '.$productLists.' - '.$barcode]);
                        }
                    }
                } else {
                    return json_encode(['code' => 0, 'message' => 'Data tidak cocok dengan Label! '.$barcode]);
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

    public function search_reject_sorting(Request $request, $id, $idp, $idl)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $barcode = $request['reject_searchbarcode'];
                $products = $request['reject_product_lists'];
                $productLists = implode(',', $products);
                $pluck_label = DB::table('labels')->where('labels.id', $idl)->pluck('labels.label')->first();
                $get_no_bagian = DB::table('label_details')
                    ->where('label_details.label_detail_barcode', $barcode)
                    ->where('label_details.id_label', $idl)
                    ->pluck('label_details.no_bagian')
                    ->first();
                $get_netto_cracking = DB::table('crackings')
                    ->select('crackings.*')
                    ->where('crackings.id_production', $idp)
                    ->where('crackings.id_label', $idl)
                    ->where('crackings.no_bagian', $get_no_bagian)
                    ->pluck('crackings.berat_netto_cracking')
                    ->first();
                $get_id_sorting = DB::table('sortings')
                    ->select('sortings.*')
                    ->where('sortings.id_share_line', $id)
                    ->where('sortings.id_production', $idp)
                    ->where('sortings.id_label', $idl)
                    ->where('sortings.no_bagian', $get_no_bagian)
                    ->where('sortings.status_sorting', 0)
                    ->where('sortings.status', 0)
                    ->whereIn('sortings.produk_bahan_baku', $products)
                    ->pluck('sortings.produk_bahan_baku')
                    ->first();
                $check_finish_sorting = DB::table('sortings')
                    ->where('id_production', $idp)
                    ->where('id_label', $idl)
                    ->where('id_share_line', $id)
                    ->where('status_sorting', 1)
                    ->first();
                $check_lines = DB::table('sortings')
                    ->join('label_details', 'label_details.id_label', 'sortings.id_label')
                    ->select('sortings.*', 'label_details.label_detail')
                    ->where('sortings.id_production', $idp)
                    ->where('sortings.id_label', $idl)
                    ->where('sortings.no_bagian', $get_no_bagian)
                    ->where('sortings.status_sorting', 0)
                    ->where('label_details.label_detail_barcode', $barcode)
                    ->first();
                $check_data = DB::table('label_details')
                    ->join('users as users1', 'users1.id', 'label_details.created_by')
                    ->join('labels', 'labels.id', 'label_details.id_label')
                    ->select('label_details.*')
                    ->where('label_details.id_label', $idl)
                    ->where('label_details.status', 1)
                    ->where('label_details.label_detail_barcode', $barcode)
                    ->get();
                $transfer_reprocess = DB::table('reprocesses')
                    ->join('users as users1', 'users1.id', 'reprocesses.created_by')
                    ->join('label_details', 'label_details.id_label', 'reprocesses.id_label')
                    ->select('reprocesses.*', 'label_details.label_detail')
                    ->where('label_details.id_label', $idl)
                    ->where('label_details.label_detail_barcode', $barcode)
                    ->where('reprocesses.id_share_line', $id)
                    ->where('reprocesses.id_production', $idp)
                    ->where('reprocesses.id_label', $idl)
                    ->where('reprocesses.no_bagian', $get_no_bagian)
                    ->where('reprocesses.transfer_reject_sorting', 0)
                    ->first();
                $pluck_reprocess = DB::table('reprocesses')
                    ->join('users as users1', 'users1.id', 'reprocesses.created_by')
                    ->join('label_details', 'label_details.id_label', 'reprocesses.id_label')
                    ->select('reprocesses.*', 'label_details.label_detail')
                    ->where('label_details.id_label', $idl)
                    ->where('label_details.label_detail_barcode', $barcode)
                    ->where('reprocesses.id_share_line', $id)
                    ->where('reprocesses.id_production', $idp)
                    ->where('reprocesses.id_label', $idl)
                    ->where('reprocesses.no_bagian', $get_no_bagian)
                //->where('reprocesses.transfer_reject_sorting',0)
                    ->latest('reprocesses.id')
                    ->pluck('reprocesses.total_reproses')
                    ->first();
                $get_total_reprocesses = DB::table('sortings')
                    ->select('sortings.*')
                    ->where('sortings.id_share_line', $id)
                    ->where('sortings.id_production', $idp)
                    ->where('sortings.id_label', $idl)
                    ->where('sortings.no_bagian', $get_no_bagian)
                    ->where('sortings.status_sorting', 0)
                    ->where('sortings.status', 0)
                    ->whereIn('sortings.produk_bahan_baku', $products)
                    ->where('sortings.total_reproses', $pluck_reprocess - 1)
                    ->pluck('sortings.produk_bahan_baku')
                    ->first();
                if ($pluck_reprocess) {
                    $pluck_total_reprocess = $pluck_reprocess;
                } else {
                    $pluck_total_reprocess = 0;
                }
                if ($check_data) {
                    if ($check_finish_sorting) {
                        if ($check_lines) {
                            return json_encode(['code' => 2, 'message' => 'By Product Sudah Digunakan di Share Line Lainnya : '.$barcode]);
                        } else {
                            if (! $get_id_sorting || ! $transfer_reprocess) {
                                foreach ($products as $key => $product) {
                                    $newKey = $key + 1;
                                    $dataSorting[] = [
                                        'id_share_line' => $id,
                                        'id_production' => $idp,
                                        'id_label' => $idl,
                                        'no_bagian' => $get_no_bagian,
                                        'no_urut' => $newKey,
                                        'produk_bahan_baku' => $product,
                                        'berat_bruto_sorting' => 0,
                                        'berat_keranjang_sorting' => 0,
                                        'berat_netto_sorting' => 0,
                                        'susut_sorting' => 0,
                                        'status_sorting' => 0,
                                        'total_reproses' => $pluck_total_reprocess,
                                        'status' => 0,
                                        'created_by' => Auth::user()->id,
                                        'created_at' => Carbon::now(),
                                        'updated_by' => Auth::user()->id,
                                        'updated_at' => Carbon::now(),
                                    ];
                                    $historyDataSorting[] = [
                                        'name_history' => 'Add Sorting Reject',
                                        'content_history' => 'Tambah Sortir Reject - '.$pluck_label.' - '.$get_no_bagian.' - '.$product,
                                        'alert_history' => 'success',
                                        'action_history' => 'plus',
                                        'status' => 1,
                                        'created_by' => Auth::user()->id,
                                        'created_at' => Carbon::now(),
                                        'updated_by' => Auth::user()->id,
                                        'updated_at' => Carbon::now(),
                                    ];
                                }
                                $addSorting[] = DB::table('sortings')->insert($dataSorting);
                                if ($addSorting) {
                                    $update_cracking = DB::table('crackings')
                                        ->where('crackings.id_production', $idp)
                                        ->where('crackings.id_label', $idl)
                                        ->where('crackings.no_bagian', $get_no_bagian)
                                        ->update([
                                            'status' => 1,
                                            'updated_by' => Auth::user()->id,
                                            'updated_at' => Carbon::now(),
                                        ]);
                                    $getFinishSorting = DB::table('sortings')
                                        ->where('sortings.id_share_line', $id)
                                        ->where('sortings.id_production', $idp)
                                        ->where('sortings.id_label', $idl)
                                        ->where('sortings.no_bagian', $get_no_bagian)
                                        ->where('sortings.status_sorting', 1)
                                        ->whereNotIn('sortings.status', [2])
                                        ->select('sortings.*')
                                        ->pluck('sortings.berat_netto_sorting')
                                        ->sum();
                                    $getRejectSorting = DB::table('sortings')
                                        ->where('sortings.id_share_line', $id)
                                        ->where('sortings.id_production', $idp)
                                        ->where('sortings.id_label', $idl)
                                        ->where('sortings.no_bagian', $get_no_bagian)
                                        ->where('sortings.status_sorting', 0)
                                        ->whereNotIn('sortings.status', [2])
                                        ->select('sortings.*')
                                        ->pluck('sortings.berat_netto_sorting')
                                        ->sum();
                                    $shrinkSorting = ($get_netto_cracking - ($getFinishSorting + $getRejectSorting));
                                    $calcShrinkSorting = DB::table('sortings')
                                        ->where('sortings.id_share_line', $id)
                                        ->where('sortings.id_production', $idp)
                                        ->where('sortings.id_label', $idl)
                                        ->where('sortings.no_bagian', $get_no_bagian)
                                        ->update([
                                            'susut_sorting' => $shrinkSorting,
                                            'updated_by' => Auth::user()->id,
                                            'updated_at' => Carbon::now(),
                                        ]);
                                    //if($calcShrinkSorting) {
                                    DB::table('histories')->insert($historyDataSorting);
                                    DB::table('histories')
                                        ->insert([
                                            'name_history' => 'Update Cracking',
                                            'content_history' => 'Update Cracking - '.$pluck_label.' - '.$get_no_bagian,
                                            'alert_history' => 'warning',
                                            'action_history' => 'edit',
                                            'status' => 1,
                                            'created_by' => Auth::user()->id,
                                            'created_at' => Carbon::now(),
                                            'updated_by' => Auth::user()->id,
                                            'updated_at' => Carbon::now(),
                                        ]);

                                    return json_encode(['code' => 1, 'message' => 'Tambah Sortir Reject Berhasil: '.$barcode]);
                                    /* } else {
                                return json_encode(['code' => 0, 'message' => 'Tambah Sortir Gagal: ' . $barcode]);
                                } */
                                } else {
                                    return json_encode(['code' => 0, 'message' => 'Tambah Sortir Gagal: '.$barcode]);
                                }
                            } elseif ($transfer_reprocess || $get_total_reprocesses) {
                                foreach ($products as $key => $product) {
                                    $pluckLastNumber = DB::table('sortings')
                                        ->where('sortings.id_share_line', $id)
                                        ->where('sortings.id_production', $idp)
                                        ->where('sortings.id_label', $idl)
                                        ->where('sortings.no_bagian', $get_no_bagian)
                                        ->where('sortings.produk_bahan_baku', $product)
                                        ->where('sortings.status_sorting', 0)
                                    /* ->latest('sortings.id') */
                                        ->pluck('sortings.no_urut')
                                        ->first();
                                    $newKey = /* $key+1+ */$pluckLastNumber;
                                    $dataSortingReprocess[] = [
                                        'id_share_line' => $id,
                                        'id_production' => $idp,
                                        'id_label' => $idl,
                                        'no_bagian' => $get_no_bagian,
                                        'no_urut' => $newKey,
                                        'produk_bahan_baku' => $product,
                                        'berat_bruto_sorting' => 0,
                                        'berat_keranjang_sorting' => 0,
                                        'berat_netto_sorting' => 0,
                                        'susut_sorting' => 0,
                                        'total_reproses' => $pluck_total_reprocess,
                                        'status_sorting' => 0,
                                        'status' => 0,
                                        'created_by' => Auth::user()->id,
                                        'created_at' => Carbon::now(),
                                        'updated_by' => Auth::user()->id,
                                        'updated_at' => Carbon::now(),
                                    ];
                                    $historyDataSortingReprocess[] = [
                                        'name_history' => 'Add Sorting Finish from Reprocess',
                                        'content_history' => 'Tambah By Product (Sortir) dari Reproses - '.$pluck_label.' - '.$get_no_bagian.' - '.$product,
                                        'alert_history' => 'success',
                                        'action_history' => 'plus',
                                        'status' => 1,
                                        'created_by' => Auth::user()->id,
                                        'created_at' => Carbon::now(),
                                        'updated_by' => Auth::user()->id,
                                        'updated_at' => Carbon::now(),
                                    ];
                                }
                                $addSortingReprocess = DB::table('sortings')->insert($dataSortingReprocess);
                                if ($addSortingReprocess) {
                                    $updateReprocess = DB::table('reprocesses')
                                        ->where('id_share_line', $id)
                                        ->where('id_production', $idp)
                                        ->where('id_label', $idl)
                                        ->where('no_bagian', $get_no_bagian)
                                        ->where('total_reproses', $pluck_total_reprocess)
                                        ->where('transfer_reject_sorting', 0)
                                        ->update([
                                            'transfer_reject_sorting' => 1,
                                            'updated_by' => Auth::user()->id,
                                            'updated_at' => Carbon::now(),
                                        ]);
                                    $update_cracking = DB::table('crackings')
                                        ->where('crackings.id_production', $idp)
                                        ->where('crackings.id_label', $idl)
                                        ->where('crackings.no_bagian', $get_no_bagian)
                                        ->update([
                                            'status' => 1,
                                            'updated_by' => Auth::user()->id,
                                            'updated_at' => Carbon::now(),
                                        ]);
                                    $getFinishSorting = DB::table('sortings')
                                        ->where('sortings.id_share_line', $id)
                                        ->where('sortings.id_production', $idp)
                                        ->where('sortings.id_label', $idl)
                                        ->where('sortings.no_bagian', $get_no_bagian)
                                        ->where('sortings.status_sorting', 1)
                                        ->whereNotIn('sortings.status', [2])
                                        ->select('sortings.*')
                                        ->pluck('sortings.berat_netto_sorting')
                                        ->sum();
                                    $getRejectSorting = DB::table('sortings')
                                        ->where('sortings.id_share_line', $id)
                                        ->where('sortings.id_production', $idp)
                                        ->where('sortings.id_label', $idl)
                                        ->where('sortings.no_bagian', $get_no_bagian)
                                        ->where('sortings.status_sorting', 0)
                                        ->whereNotIn('sortings.status', [2])
                                        ->select('sortings.*')
                                        ->pluck('sortings.berat_netto_sorting')
                                        ->sum();
                                    $shrinkSorting = ($get_netto_cracking - ($getFinishSorting + $getRejectSorting));
                                    $calcShrinkSortingReprocess = DB::table('sortings')
                                        ->where('sortings.id_share_line', $id)
                                        ->where('sortings.id_production', $idp)
                                        ->where('sortings.id_label', $idl)
                                        ->where('sortings.no_bagian', $get_no_bagian)
                                        ->update([
                                            'susut_sorting' => $shrinkSorting,
                                            'updated_by' => Auth::user()->id,
                                            'updated_at' => Carbon::now(),
                                        ]);
                                    //if($calcShrinkSortingReprocess) {
                                    DB::table('histories')->insert($historyDataSortingReprocess);
                                    DB::table('histories')
                                        ->insert([
                                            'name_history' => 'Update Reprocess',
                                            'content_history' => 'Update Reproses - '.$pluck_label.' - '.$get_no_bagian,
                                            'alert_history' => 'warning',
                                            'action_history' => 'edit',
                                            'status' => 1,
                                            'created_by' => Auth::user()->id,
                                            'created_at' => Carbon::now(),
                                            'updated_by' => Auth::user()->id,
                                            'updated_at' => Carbon::now(),
                                        ]);

                                    return json_encode(['code' => 1, 'message' => 'Tambah By Product dari Reproses Berhasil: '.$barcode]);
                                    /* } else {
                                return json_encode(['code' => 0, 'message' => 'Tambah By Product dari Reproses Gagal: ' . $barcode]);
                                } */
                                } else {
                                    return json_encode(['code' => 0, 'message' => 'Tambah By Product Gagal: '.$barcode]);
                                }
                            } elseif ($get_id_sorting || ! $get_total_reprocesses) {
                                return json_encode(['code' => 2, 'message' => 'By Product Sudah Ada : '.$productLists.' - '.$barcode]);
                            }
                        }
                    } else {
                        return json_encode(['code' => 2, 'message' => 'Sortir Finish Belum Terisi '.$barcode]);
                    }
                } else {
                    return json_encode(['code' => 0, 'message' => 'Data tidak cocok dengan Form Label yang dipilih! '.$barcode]);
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
                $pluck_product = DB::table('sortings')
                    ->where('id', $zid)
                    ->where('id_share_line', $id)
                    ->where('id_production', $idp)
                    ->where('id_label', $idl)
                    ->where('no_bagian', $sid)
                    ->pluck('produk_bahan_baku')
                    ->first();
                $sorting_data = DB::table('sortings')
                    ->where('id', $zid)
                    ->where('id_share_line', $id)
                    ->where('id_production', $idp)
                    ->where('id_label', $idl)
                    ->where('no_bagian', $sid)
                    ->get();
                $get_netto_cracking = DB::table('crackings')
                    ->select('crackings.*')
                    ->where('crackings.id_production', $idp)
                    ->where('crackings.id_label', $idl)
                    ->where('crackings.no_bagian', $sid)
                    ->pluck('crackings.berat_netto_cracking')
                    ->first();
                if (! $sorting_data) {
                    return json_encode(['code' => 0, 'message' => 'Tambah data Sorting gagal']);
                } else {
                    $sorting_update = DB::table('sortings')
                        ->where('id', $zid)
                        ->where('id_share_line', $id)
                        ->where('id_production', $idp)
                        ->where('id_label', $idl)
                        ->where('no_bagian', $sid)
                        ->update([
                            'berat_bruto_sorting' => $request['berat_bruto_sorting'],
                            'berat_keranjang_sorting' => $request['berat_keranjang_sorting'],
                            'berat_netto_sorting' => $request['berat_netto_sorting'],
                            'updated_by' => Auth::user()->id,
                            'updated_at' => Carbon::now(),
                        ]);
                    if ($sorting_update) {
                        $getFinishSorting = DB::table('sortings')
                            ->where('sortings.id_share_line', $id)
                            ->where('sortings.id_production', $idp)
                            ->where('sortings.id_label', $idl)
                            ->where('sortings.no_bagian', $sid)
                            ->where('sortings.status_sorting', 1)
                            ->whereNotIn('sortings.status', [2])
                            ->select('sortings.*')
                            ->pluck('sortings.berat_netto_sorting')
                            ->sum();
                        $getRejectSorting = DB::table('sortings')
                            ->where('sortings.id_share_line', $id)
                            ->where('sortings.id_production', $idp)
                            ->where('sortings.id_label', $idl)
                            ->where('sortings.no_bagian', $sid)
                            ->where('sortings.status_sorting', 0)
                            ->whereNotIn('sortings.status', [2])
                            ->select('sortings.*')
                            ->pluck('sortings.berat_netto_sorting')
                            ->sum();
                        $shrinkSorting = ($get_netto_cracking - ($getFinishSorting + $getRejectSorting));
                        $calcShrinkSorting = DB::table('sortings')
                            ->where('sortings.id_share_line', $id)
                            ->where('sortings.id_production', $idp)
                            ->where('sortings.id_label', $idl)
                            ->where('sortings.no_bagian', $sid)
                            ->update([
                                'susut_sorting' => $shrinkSorting,
                                'updated_by' => Auth::user()->id,
                                'updated_at' => Carbon::now(),
                            ]);
                        if ($calcShrinkSorting) {
                            $dataSelectedSorting = DB::table('sortings')
                                ->where('id', $zid)
                                ->where('id_share_line', $id)
                                ->where('id_production', $idp)
                                ->where('id_label', $idl)
                                ->where('no_bagian', $sid)
                                ->pluck('status_sorting')
                                ->first();
                            if ($dataSelectedSorting == 1) {
                                DB::table('histories')
                                    ->insert([
                                        'name_history' => 'Save Sorting Finish',
                                        'content_history' => 'Simpan Sortir Finish Berhasil - '.$pluck_label.' - '.$sid.' - '.$pluck_product,
                                        'alert_history' => 'warning',
                                        'action_history' => 'edit',
                                        'status' => 1,
                                        'created_by' => Auth::user()->id,
                                        'created_at' => Carbon::now(),
                                        'updated_by' => Auth::user()->id,
                                        'updated_at' => Carbon::now(),
                                    ]);

                                return json_encode(['code' => 1, 'message' => 'Simpan Sortir Finish Berhasil - '.$pluck_label.' - '.$sid.' - '.$pluck_product]);
                            } elseif ($dataSelectedSorting == 0) {
                                DB::table('histories')
                                    ->insert([
                                        'name_history' => 'Save Sorting Reject',
                                        'content_history' => 'Simpan Sortir Reject Berhasil - '.$pluck_label.' - '.$sid.' - '.$pluck_product,
                                        'alert_history' => 'warning',
                                        'action_history' => 'edit',
                                        'status' => 1,
                                        'created_by' => Auth::user()->id,
                                        'created_at' => Carbon::now(),
                                        'updated_by' => Auth::user()->id,
                                        'updated_at' => Carbon::now(),
                                    ]);

                                return json_encode(['code' => 1, 'message' => 'Simpan Sortir Reject Berhasil - '.$pluck_label.' - '.$sid.' - '.$pluck_product]);
                            } else {
                                return json_encode(['code' => 0, 'message' => 'Simpan Sortir gagal']);
                            }
                        } else {
                            return json_encode(['code' => 0, 'message' => 'Simpan Sortir gagal']);
                        }
                    } else {
                        return json_encode(['code' => 0, 'message' => 'Simpan Sortir gagal']);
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

    public function destroy(Request $request, $id, $idp, $idl, $sid, $zid)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $pluck_label = DB::table('labels')->where('labels.id', $idl)->pluck('labels.label')->first();
                $pluck_status = DB::table('sortings')
                    ->where('id', $zid)
                    ->where('id_share_line', $id)
                    ->where('id_production', $idp)
                    ->where('id_label', $idl)
                    ->where('no_bagian', $sid)
                    ->pluck('status_sorting')
                    ->first();
                $pluck_product = DB::table('sortings')
                    ->where('id', $zid)
                    ->where('id_share_line', $id)
                    ->where('id_production', $idp)
                    ->where('id_label', $idl)
                    ->where('no_bagian', $sid)
                    ->pluck('produk_bahan_baku')
                    ->first();
                $pluck_reprocess_status = DB::table('sortings')
                    ->where('id', $zid)
                    ->where('id_share_line', $id)
                    ->where('id_production', $idp)
                    ->where('id_label', $idl)
                    ->where('no_bagian', $sid)
                    ->pluck('total_reproses')
                    ->first();
                $get_netto_cracking = DB::table('crackings')
                    ->select('crackings.*')
                    ->where('crackings.id_production', $idp)
                    ->where('crackings.id_label', $idl)
                    ->where('crackings.no_bagian', $sid)
                    ->pluck('crackings.berat_netto_cracking')
                    ->first();
                $delete_sorting = DB::table('sortings')
                    ->where('sortings.id', $zid)
                    ->where('sortings.id_production', $idp)
                    ->where('sortings.id_label', $idl)
                    ->where('sortings.no_bagian', $sid)
                    ->delete();
                $dataSortingForDelete = DB::table('sortings')
                    ->where('sortings.id_production', $idp)
                    ->where('sortings.id_label', $idl)
                    ->where('sortings.no_bagian', $sid)
                    ->select('sortings.status_sorting')
                    ->first();
                $getFinishSorting = DB::table('sortings')
                    ->where('sortings.id_share_line', $id)
                    ->where('sortings.id_production', $idp)
                    ->where('sortings.id_label', $idl)
                    ->where('sortings.no_bagian', $sid)
                    ->where('sortings.status_sorting', 1)
                    ->whereNotIn('sortings.status', [2])
                    ->select('sortings.*')
                    ->pluck('sortings.berat_netto_sorting')
                    ->sum();
                $getRejectSorting = DB::table('sortings')
                    ->where('sortings.id_share_line', $id)
                    ->where('sortings.id_production', $idp)
                    ->where('sortings.id_label', $idl)
                    ->where('sortings.no_bagian', $sid)
                    ->where('sortings.status_sorting', 0)
                    ->whereNotIn('sortings.status', [2])
                    ->select('sortings.*')
                    ->pluck('sortings.berat_netto_sorting')
                    ->sum();
                $shrinkSorting = ($get_netto_cracking - ($getFinishSorting + $getRejectSorting));
                DB::table('sortings')
                    ->where('sortings.id_share_line', $id)
                    ->where('sortings.id_production', $idp)
                    ->where('sortings.id_label', $idl)
                    ->where('sortings.no_bagian', $sid)
                    ->update([
                        'susut_sorting' => $shrinkSorting,
                        'updated_by' => Auth::user()->id,
                        'updated_at' => Carbon::now(),
                    ]);
                if ($pluck_reprocess_status >= 1) {
                    if ($pluck_status == 1) {
                        $updateReprocess = DB::table('reprocesses')
                            ->where('reprocesses.id_share_line', $id)
                            ->where('reprocesses.id_production', $idp)
                            ->where('reprocesses.id_label', $idl)
                            ->where('reprocesses.no_bagian', $sid)
                            ->where('reprocesses.total_reproses', $pluck_reprocess_status)
                            ->update([
                                'transfer_finish_sorting' => 0,
                                'updated_by' => Auth::user()->id,
                                'updated_at' => Carbon::now(),
                            ]);
                        DB::table('histories')
                            ->insert([
                                'name_history' => 'Update Reprocess',
                                'content_history' => 'Update Reproses - '.$pluck_label.' - '.$sid.' - '.$pluck_product,
                                'alert_history' => 'warning',
                                'action_history' => 'edit',
                                'status' => 1,
                                'created_by' => Auth::user()->id,
                                'created_at' => Carbon::now(),
                                'updated_by' => Auth::user()->id,
                                'updated_at' => Carbon::now(),
                            ]);

                        return json_encode(['code' => 1, 'message' => 'Hapus Sortir dari Reproces berhasil. Cracking. : '.$pluck_label.' - '.$sid.' - '.$pluck_product]);
                    } elseif ($pluck_status == 0) {
                        $updateReprocess = DB::table('reprocesses')
                            ->where('reprocesses.id_share_line', $id)
                            ->where('reprocesses.id_production', $idp)
                            ->where('reprocesses.id_label', $idl)
                            ->where('reprocesses.no_bagian', $sid)
                            ->where('reprocesses.total_reproses', $pluck_reprocess_status)
                            ->update([
                                'transfer_reject_sorting' => 0,
                                'updated_by' => Auth::user()->id,
                                'updated_at' => Carbon::now(),
                            ]);
                        DB::table('histories')
                            ->insert([
                                'name_history' => 'Update Reprocess',
                                'content_history' => 'Update Reproses - '.$pluck_label.' - '.$sid.' - '.$pluck_product,
                                'alert_history' => 'warning',
                                'action_history' => 'edit',
                                'status' => 1,
                                'created_by' => Auth::user()->id,
                                'created_at' => Carbon::now(),
                                'updated_by' => Auth::user()->id,
                                'updated_at' => Carbon::now(),
                            ]);

                        return json_encode(['code' => 1, 'message' => 'Hapus Sortir dari Reproces berhasil. Cracking. : '.$pluck_label.' - '.$sid.' - '.$pluck_product]);
                    }
                } elseif ($pluck_reprocess_status == 0 || $pluck_reprocess_status == null || $pluck_reprocess_status <= 0) {
                    if (! $dataSortingForDelete) {
                        DB::table('crackings')
                            ->where('crackings.id_production', $idp)
                            ->where('crackings.id_label', $idl)
                            ->where('crackings.no_bagian', $sid)
                            ->update([
                                'status' => 0,
                                'updated_by' => Auth::user()->id,
                                'updated_at' => Carbon::now(),
                            ]);
                        DB::table('histories')
                            ->insert([
                                'name_history' => 'Update Cracking',
                                'content_history' => 'Update Cracking - '.$pluck_label.' - '.$sid.' - '.$pluck_product,
                                'alert_history' => 'warning',
                                'action_history' => 'edit',
                                'status' => 1,
                                'created_by' => Auth::user()->id,
                                'created_at' => Carbon::now(),
                                'updated_by' => Auth::user()->id,
                                'updated_at' => Carbon::now(),
                            ]);
                        if ($delete_sorting) {
                            DB::table('histories')
                                ->insert([
                                    'name_history' => 'Delete Sortir',
                                    'content_history' => 'Delete Sortir - '.$pluck_label.' - '.$sid.' - '.$pluck_product,
                                    'alert_history' => 'danger',
                                    'action_history' => 'trash',
                                    'status' => 1,
                                    'created_by' => Auth::user()->id,
                                    'created_at' => Carbon::now(),
                                    'updated_by' => Auth::user()->id,
                                    'updated_at' => Carbon::now(),
                                ]);

                            return json_encode(['code' => 1, 'message' => 'Hapus Sortir berhasil. Cracking. : '.$pluck_label.' - '.$sid.' - '.$pluck_product]);
                        } else {
                            return json_encode(['code' => 0, 'message' => 'Sortir gagal dihapus, mohon coba sekali lagi.']);
                        }
                    } else {
                        if ($delete_sorting) {
                            DB::table('histories')
                                ->insert([
                                    'name_history' => 'Delete Sortir',
                                    'content_history' => 'Delete Sortir - '.$pluck_label.' - '.$sid.' - '.$pluck_product,
                                    'alert_history' => 'danger',
                                    'action_history' => 'trash',
                                    'status' => 1,
                                    'created_by' => Auth::user()->id,
                                    'created_at' => Carbon::now(),
                                    'updated_by' => Auth::user()->id,
                                    'updated_at' => Carbon::now(),
                                ]);

                            return json_encode(['code' => 1, 'message' => 'Hapus Sortir berhasil. Cracking. : '.$pluck_label.' - '.$sid.' - '.$pluck_product]);
                        } else {
                            return json_encode(['code' => 0, 'message' => 'Sortir gagal dihapus, mohon coba sekali lagi.']);
                        }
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
