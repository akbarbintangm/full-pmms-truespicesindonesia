<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;
use Illuminate\Support\Arr;
use Illuminate\Support\Collection;
use DataTables;
use Response;
use \Kbs1\Abbreviations\HasAbbreviation;

class ReprocessController extends Controller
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
    */
    public function index(Request $request, $id, $idp, $idl)
    {
        $initialsName = Auth::user()->name;
        $name_array = explode(' ', trim($initialsName));
        $firstName = $name_array[0];
        $lastName = $name_array[count($name_array) - 1];
        $countTotalReprocess = DB::table('reprocesses')
                                        ->select('reprocesses.*')
                                        ->where('reprocesses.id_share_line',$id)
                                        ->where('reprocesses.id_production',$idp)
                                        ->where('reprocesses.id_label',$idl)
                                        ->count();
        $sumTotalFinishReprocess = DB::table('reprocesses')
                                    ->where('reprocesses.id_share_line',$id)
                                    ->where('reprocesses.id_production',$idp)
                                    ->where('reprocesses.id_label',$idl)
                                    ->where('reprocesses.status_sorting',1)
                                    ->select('reprocesses.berat_netto_reproses')
                                    ->pluck('reprocesses.berat_netto_reproses')
                                    ->sum();
        $sumTotalRejectReprocess = DB::table('reprocesses')
                                    ->where('reprocesses.id_share_line',$id)
                                    ->where('reprocesses.id_production',$idp)
                                    ->where('reprocesses.id_label',$idl)
                                    ->where('reprocesses.status_sorting',0)
                                    ->select('reprocesses.berat_netto_reproses')
                                    ->pluck('reprocesses.berat_netto_reproses')
                                    ->sum();
        $sumTotalShrinkReprocess = DB::table('reprocesses')
                                    ->select('reprocesses.*')
                                    ->where('reprocesses.id_share_line',$id)
                                    ->where('reprocesses.id_production',$idp)
                                    ->where('reprocesses.id_label',$idl)
                                    /* ->groupBy('reprocesses.no_bagian') */
                                    ->pluck('reprocesses.susut_reproses')
                                    ->sum();
        $dataShareLine = DB::table('share_lines')
                            ->join('users as leader','leader.id','share_lines.id_leader')
                            ->join('users as supervisor','supervisor.id','share_lines.id_supervisor')
                            ->select('share_lines.*','leader.name as leader','supervisor.name as supervisor')
                            ->where('share_lines.id',$id)
                            ->first();
        $pluckDataUserShareLine = DB::table('share_lines')
                            ->where('share_lines.id',$id)
                            ->pluck('share_lines.id_user_line')
                            ->first();
        $explodedUserLine = explode(',',$pluckDataUserShareLine);
        $usersForLine = DB::table('users')
                            ->select('users.name')
                            ->whereIn('users.id',$explodedUserLine)
                            ->get();
        $dataReprocess = DB::table('productions')
                                ->join('users as users1','users1.id','productions.created_by')
                                ->join('labels','labels.id','productions.id_label')
                                ->join('suppliers','suppliers.id','labels.id_supplier')
                                ->join('raw_materials','raw_materials.id','labels.id_bahan_baku')
                                ->select(
                                    'productions.*',
                                    'labels.label',
                                    'raw_materials.kode_bahan_baku',
                                    'raw_materials.nama_bahan_baku',
                                    'suppliers.nama_supplier',
                                    'suppliers.kode_supplier',
                                    'users1.name as created_by'
                                )
                                ->where('productions.id',$idp)
                                ->where('productions.id_label',$idl)
                                ->first();
        $checkDataSorting = DB::table('sortings')
                                ->select('sortings.*')
                                ->where('sortings.id_share_line',$id)
                                ->where('sortings.id_production',$idp)
                                ->where('sortings.id_label',$idl)
                                ->first();
        if (!$checkDataSorting) {
            return redirect()->route('sortir', ['id' => $id, 'idp' => $idp, 'idl' => $idl])->with('danger','Data Sortir belum terisi. Mohon isi data terlebih dahulu.');
        } else {
            if (!$dataReprocess) {
                return redirect()->route('transfer-produksi')->with('danger','Data Incoming, Transfer, Pre-Cracking, dan Cracking belum terisi. Mohon isi data terlebih dahulu.');
            } else if (!$dataShareLine) {
                return redirect()->route('share-line')->with('danger','Data Share Line belum terisi.');
            } else {
                return view('produksi/share-line/reproses', compact(
                    'firstName',
                    'lastName',
                    'countTotalReprocess',
                    'sumTotalFinishReprocess',
                    'sumTotalRejectReprocess',
                    'sumTotalShrinkReprocess',
                    'dataShareLine',
                    'usersForLine',
                    'dataReprocess'
                ));
            }
        }
    }

    public function get_count_reprocess(Request $request, $id, $idp, $idl)
    {
        if ($request->ajax()) {
            $countTotalCutting = DB::table('reprocesses')
                ->select('reprocesses.*')
                ->where('reprocesses.id_share_line', $id)
                ->where('reprocesses.id_production', $idp)
                ->where('reprocesses.id_label', $idl)
                ->count();
            if ($countTotalCutting) {
                return json_encode(['code' => 1, 'count' => $countTotalCutting]);
            } else {
                return json_encode(['code' => 0, 'count' => '0']);
            }
        } else {
            return redirect()->back()->with('danger', 'Akses tidak diijinkan!');
        }
    }

    public function get_finish_reprocess(Request $request, $id, $idp, $idl)
    {
        if ($request->ajax()) {
            $sumTotalFinishCutting = DB::table('reprocesses')
                ->where('reprocesses.id_share_line', $id)
                ->where('reprocesses.id_production', $idp)
                ->where('reprocesses.id_label', $idl)
                ->where('reprocesses.status_sorting',1)
                ->select('reprocesses.berat_netto_reproses')
                ->pluck('reprocesses.berat_netto_reproses')
                ->sum();
            if ($sumTotalFinishCutting) {
                return json_encode(['code' => 1, 'count' => $sumTotalFinishCutting]);
            } else {
                return json_encode(['code' => 0, 'count' => '0']);
            }
        } else {
            return redirect()->back()->with('danger', 'Akses tidak diijinkan!');
        }
    }

    public function get_reject_reprocess(Request $request, $id, $idp, $idl)
    {
        if ($request->ajax()) {
            $sumTotalRejectCutting = DB::table('reprocesses')
                ->where('reprocesses.id_share_line', $id)
                ->where('reprocesses.id_production', $idp)
                ->where('reprocesses.id_label', $idl)
                ->where('reprocesses.status_sorting',0)
                ->select('reprocesses.berat_netto_reproses')
                ->pluck('reprocesses.berat_netto_reproses')
                ->sum();
            if ($sumTotalRejectCutting) {
                return json_encode(['code' => 1, 'count' => $sumTotalRejectCutting]);
            } else {
                return json_encode(['code' => 0, 'count' => '0']);
            }
        } else {
            return redirect()->back()->with('danger', 'Akses tidak diijinkan!');
        }
    }

    public function get_shrink_reprocess(Request $request, $id, $idp, $idl)
    {
        if ($request->ajax()) {
            $sumTotalShrinkCutting = DB::table('reprocesses')
                ->select('reprocesses.*')
                ->where('reprocesses.id_share_line', $id)
                ->where('reprocesses.id_production', $idp)
                ->where('reprocesses.id_label', $idl)
                /* ->groupBy('reprocesses.no_bagian') */
                ->pluck('reprocesses.susut_reproses')
                ->sum();
            if ($sumTotalShrinkCutting) {
                return json_encode(['code' => 1, 'count' => $sumTotalShrinkCutting]);
            } else {
                return json_encode(['code' => 0, 'count' => '0']);
            }
        } else {
            return redirect()->back()->with('danger', 'Akses tidak diijinkan!');
        }
    }

    /* Unused */
    public function get_all_finish_reprocess(Request $request, $id, $idp, $idl)
    {
        if ($request->ajax()) {
            $dataFinishReprocess = DB::table('reprocesses')
                ->join('users as users1', 'users1.id', 'reprocesses.created_by')
                ->join('label_details','label_details.no_bagian', 'reprocesses.no_bagian')
                ->join('productions', 'productions.id', 'reprocesses.id_production')
                ->join('share_lines', 'share_lines.id', 'reprocesses.id_share_line')
                ->select(
                    'reprocesses.id',
                    'reprocesses.id_share_line',
                    'reprocesses.id_production',
                    'reprocesses.id_label',
                    'reprocesses.no_bagian',
                    'label_details.label_detail',
                    'reprocesses.produk_bahan_baku',
                    'reprocesses.berat_bruto_reproses',
                    'reprocesses.berat_keranjang_reproses',
                    'reprocesses.berat_netto_reproses',
                    'reprocesses.susut_reproses',
                    'reprocesses.status_sorting',
                    'reprocesses.status',
                    'reprocesses.created_at',
                    'users1.name as created_by'
                )
                ->where('reprocesses.status_sorting',1)
                ->where('reprocesses.id_share_line', $id)
                ->where('reprocesses.id_production', $idp)
                ->where('reprocesses.id_label', $idl)
                ->where('label_details.id_label', $idl)
                ->where('productions.id', $idp)
                ->where('share_lines.id', $id);
            return Datatables::of($dataFinishReprocess)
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
                    $data .= $row->produk_bahan_baku;
                    return $data;
                })
                ->addColumn('sorting_netto', function ($row) {
                    $sortingNetto = DB::table('sortings')
                        ->select('sortings.*')
                        ->where('sortings.id_share_line',$row->id_share_line)
                        ->where('sortings.id_production',$row->id_production)
                        ->where('sortings.id_label',$row->id_label)
                        ->where('sortings.no_bagian',$row->no_bagian)
                        ->where('sortings.produk_bahan_baku',$row->produk_bahan_baku)
                        ->where('sortings.status_sorting',1)
                        ->pluck('sortings.berat_netto_sorting')
                        ->first();
                    if($sortingNetto) {
                        $data = '';
                        $data .= $sortingNetto;
                        return $data;
                    } else {
                        $data = 0;
                        return $data;
                    }
                })
                ->addColumn('berat_bruto_reproses', function ($row) {
                    $dataFinishReprocess['id'] = $row->id;
                    $dataFinishReprocess['no_bagian'] = $row->no_bagian;
                    $dataFinishReprocess['berat_bruto_reproses'] = $row->berat_bruto_reproses;
                    return view('components.production.reprocess.finish.berat-bruto-cutting', $dataFinishReprocess);
                })
                ->addColumn('berat_keranjang_reproses', function ($row) {
                    $dataFinishReprocess['id'] = $row->id;
                    $dataFinishReprocess['no_bagian'] = $row->no_bagian;
                    $dataFinishReprocess['berat_keranjang_reproses'] = $row->berat_keranjang_reproses;
                    return view('components.production.reprocess.finish.berat-keranjang-cutting', $dataFinishReprocess);
                })
                ->addColumn('berat_netto_reproses', function ($row) {
                    $dataFinishReprocess['id'] = $row->id;
                    $dataFinishReprocess['no_bagian'] = $row->no_bagian;
                    $dataFinishReprocess['berat_netto_reproses'] = $row->berat_netto_reproses;
                    return view('components.production.reprocess.finish.berat-netto-cutting', $dataFinishReprocess);
                })
                ->addColumn('susut_reproses', function ($row) {
                    $dataFinishReprocess['id'] = $row->id;
                    $dataFinishReprocess['no_bagian'] = $row->no_bagian;
                    $dataFinishReprocess['susut_reproses'] = $row->susut_reproses;
                    return view('components.production.reprocess.finish.susut-cutting', $dataFinishReprocess);
                })
                ->addColumn('status', function ($row) {
                    $dataFinishReprocess['id'] = $row->id;
                    $dataFinishReprocess['no_bagian'] = $row->no_bagian;
                    $dataFinishReprocess['status'] = $row->status;
                    return view('components.production.reprocess.finish.status', $dataFinishReprocess);
                })
                ->addColumn('save', function ($row) {
                    $dataFinishReprocess['id'] = $row->id;
                    $dataFinishReprocess['no_bagian'] = $row->no_bagian;
                    $dataFinishReprocess['status'] = $row->status;
                    $dataFinishReprocess['berat_bruto_reproses'] = $row->berat_bruto_reproses;
                    return view('components.production.reprocess.finish.button-save', $dataFinishReprocess);
                })
                ->addColumn('reset', function ($row) {
                    $dataFinishReprocess['id'] = $row->id;
                    $dataFinishReprocess['no_bagian'] = $row->no_bagian;
                    $dataFinishReprocess['status'] = $row->status;
                    return view('components.production.reprocess.finish.button-reset', $dataFinishReprocess);
                })
                ->addColumn('reprocess', function ($row) {
                    $dataFinishReprocess['id'] = $row->id;
                    $dataFinishReprocess['no_bagian'] = $row->no_bagian;
                    $dataFinishReprocess['status'] = $row->status;
                    return view('components.production.reprocess.finish.button-reprocess', $dataFinishReprocess);
                })
                ->rawColumns([
                    'no_bagian',
                    'label_detail',
                    'produk_bahan_baku',
                    'sorting_netto',
                    'berat_bruto_reproses',
                    'berat_keranjang_reproses',
                    'berat_netto_reproses',
                    'susut_reproses',
                    'status',
                    'save',
                    'reset',
                    'reprocess'
                ])
                ->escapeColumns([])
                ->make();
        } else {
            return redirect()->back()->with('danger', 'Akses tidak diijinkan!');
        }
    }

    public function get_all_reject_reprocess(Request $request, $id, $idp, $idl)
    {
        if ($request->ajax()) {
            $dataRejectReprocess = DB::table('reprocesses')
                ->join('users as users1', 'users1.id', 'reprocesses.created_by')
                ->join('label_details','label_details.no_bagian', 'reprocesses.no_bagian')
                ->join('productions', 'productions.id', 'reprocesses.id_production')
                ->join('share_lines', 'share_lines.id', 'reprocesses.id_share_line')
                ->select(
                    'reprocesses.id',
                    'reprocesses.id_share_line',
                    'reprocesses.id_production',
                    'reprocesses.id_label',
                    'reprocesses.no_bagian',
                    'label_details.label_detail',
                    'reprocesses.produk_bahan_baku',
                    'reprocesses.berat_bruto_reproses',
                    'reprocesses.berat_keranjang_reproses',
                    'reprocesses.berat_netto_reproses',
                    'reprocesses.susut_reproses',
                    'reprocesses.total_reproses',
                    'reprocesses.transfer_finish_sorting',
                    'reprocesses.transfer_reject_sorting',
                    'reprocesses.status_sorting',
                    'reprocesses.status',
                    'reprocesses.created_at',
                    'users1.name as created_by'
                )
                ->where('reprocesses.status_sorting',0)
                ->where('reprocesses.id_share_line', $id)
                ->where('reprocesses.id_production', $idp)
                ->where('reprocesses.id_label', $idl)
                ->where('label_details.id_label', $idl)
                ->where('productions.id', $idp)
                ->where('share_lines.id', $id);
            return Datatables::of($dataRejectReprocess)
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
                    if($row->total_reproses == 0 || $row->total_reproses == null) {
                        $data .= $row->produk_bahan_baku;
                        return $data;
                    } else {
                        $data .= $row->produk_bahan_baku . ' (R'.$row->total_reproses.')';
                        return $data;
                    }
                })
                ->addColumn('sorting_netto', function ($row) {
                    $sortingNetto = DB::table('sortings')
                        ->select('sortings.*')
                        ->where('sortings.id_share_line',$row->id_share_line)
                        ->where('sortings.id_production',$row->id_production)
                        ->where('sortings.id_label',$row->id_label)
                        ->where('sortings.no_bagian',$row->no_bagian)
                        ->where('sortings.produk_bahan_baku',$row->produk_bahan_baku)
                        ->where('sortings.status_sorting',0)
                        ->pluck('sortings.berat_netto_sorting')
                        ->first();
                    if($sortingNetto) {
                        $data = '';
                        $data .= $sortingNetto;
                        $dataRejectReprocess['id'] = $row->id;
                        $dataRejectReprocess['no_bagian'] = $row->no_bagian;
                        $dataRejectReprocess['data'] = $data;
                        return view('components.production.reprocess.reject.berat-netto-sorting', $dataRejectReprocess);
                    } else {
                        $data = '0 Kg';
                        return $data;
                    }
                })
                ->addColumn('berat_bruto_reproses', function ($row) {
                    $dataRejectReprocess['id'] = $row->id;
                    $dataRejectReprocess['no_bagian'] = $row->no_bagian;
                    $dataRejectReprocess['berat_bruto_reproses'] = $row->berat_bruto_reproses;
                    return view('components.production.reprocess.reject.berat-bruto-reproses', $dataRejectReprocess);
                })
                ->addColumn('berat_keranjang_reproses', function ($row) {
                    $dataRejectReprocess['id'] = $row->id;
                    $dataRejectReprocess['no_bagian'] = $row->no_bagian;
                    $dataRejectReprocess['berat_keranjang_reproses'] = $row->berat_keranjang_reproses;
                    return view('components.production.reprocess.reject.berat-keranjang-reproses', $dataRejectReprocess);
                })
                ->addColumn('berat_netto_reproses', function ($row) {
                    $dataRejectReprocess['id'] = $row->id;
                    $dataRejectReprocess['no_bagian'] = $row->no_bagian;
                    $dataRejectReprocess['berat_netto_reproses'] = $row->berat_netto_reproses;
                    return view('components.production.reprocess.reject.berat-netto-reproses', $dataRejectReprocess);
                })
                ->addColumn('susut_reproses', function ($row) {
                    $dataRejectReprocess['id'] = $row->id;
                    $dataRejectReprocess['no_bagian'] = $row->no_bagian;
                    $dataRejectReprocess['susut_reproses'] = $row->susut_reproses;
                    return view('components.production.reprocess.reject.susut-reproses', $dataRejectReprocess);
                })
                ->addColumn('status', function ($row) {
                    $dataRejectReprocess['id'] = $row->id;
                    $dataRejectReprocess['no_bagian'] = $row->no_bagian;
                    $dataRejectReprocess['status'] = $row->status;
                    $dataRejectReprocess['total_reproses'] = $row->total_reproses;
                    $dataRejectReprocess['transfer_finish_sorting'] = $row->transfer_finish_sorting;
                    $dataRejectReprocess['transfer_reject_sorting'] = $row->transfer_reject_sorting;
                    return view('components.production.reprocess.reject.status', $dataRejectReprocess);
                })
                ->addColumn('save', function ($row) {
                    $dataRejectReprocess['id'] = $row->id;
                    $dataRejectReprocess['no_bagian'] = $row->no_bagian;
                    $dataRejectReprocess['status'] = $row->status;
                    $dataRejectReprocess['total_reproses'] = $row->total_reproses;
                    $dataRejectReprocess['transfer_finish_sorting'] = $row->transfer_finish_sorting;
                    $dataRejectReprocess['transfer_reject_sorting'] = $row->transfer_reject_sorting;
                    $dataRejectReprocess['berat_bruto_reproses'] = $row->berat_bruto_reproses;
                    return view('components.production.reprocess.reject.button-save', $dataRejectReprocess);
                })
                ->addColumn('reset', function ($row) {
                    $dataRejectReprocess['id'] = $row->id;
                    $dataRejectReprocess['no_bagian'] = $row->no_bagian;
                    $dataRejectReprocess['status'] = $row->status;
                    $dataRejectReprocess['total_reproses'] = $row->total_reproses;
                    $dataRejectReprocess['transfer_finish_sorting'] = $row->transfer_finish_sorting;
                    $dataRejectReprocess['transfer_reject_sorting'] = $row->transfer_reject_sorting;
                    return view('components.production.reprocess.reject.button-reset', $dataRejectReprocess);
                })
                /* ->addColumn('reprocess', function ($row) {
                    $dataRejectReprocess['id'] = $row->id;
                    $dataRejectReprocess['no_bagian'] = $row->no_bagian;
                    $dataRejectReprocess['status'] = $row->status;
                    return view('components.production.reprocess.reject.button-reprocess', $dataRejectReprocess);
                }) */
                ->rawColumns([
                    'no_bagian',
                    'label_detail',
                    'produk_bahan_baku',
                    'sorting_netto',
                    'berat_bruto_reproses',
                    'berat_keranjang_reproses',
                    'berat_netto_reproses',
                    'susut_reproses',
                    'status',
                    'save',
                    'reset',
                    /* 'reprocess' */
                ])
                ->escapeColumns([])
                ->make();
        } else {
            return redirect()->back()->with('danger', 'Akses tidak diijinkan!');
        }
    }

    /* Unused */
    public function get_all_finish_sorting(Request $request, $id, $idp, $idl)
    {
        if ($request->ajax()) {
            $dataFinishSorting = DB::table('sortings')
                ->join('users as users1', 'users1.id', 'sortings.created_by')
                ->join('label_details','label_details.no_bagian', 'sortings.no_bagian')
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
                    'sortings.status_sorting',
                    'sortings.status',
                    'sortings.created_at',
                    'users1.name as created_by'
                )
                ->where('sortings.status_sorting',1)
                ->where('sortings.id_share_line', $id)
                ->where('sortings.id_production', $idp)
                ->where('sortings.id_label', $idl)
                ->where('label_details.id_label', $idl)
                ->where('productions.id', $idp)
                ->where('share_lines.id', $id)
                ->whereNot('sortings.berat_bruto_sorting',0)
                ->whereNot('sortings.berat_keranjang_sorting',0)
                ->whereNot('sortings.berat_netto_sorting',0)
                ->whereNotIn('sortings.status',[1,2,3]);
            return Datatables::of($dataFinishSorting)
                ->addIndexColumn()
                ->addColumn('check', function($row){
                    $dataFinishSorting['id'] = $row->id;
                    $dataFinishSorting['no_bagian'] = $row->no_bagian;
                    return view('components.production.reprocess.finish-sorting.check-button', $dataFinishSorting);
                })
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
                    $data .= $row->produk_bahan_baku;
                    return $data;
                })
                ->addColumn('berat_bruto_sorting', function ($row) {
                    $dataFinishSorting['id'] = $row->id;
                    $dataFinishSorting['no_bagian'] = $row->no_bagian;
                    $dataFinishSorting['berat_bruto_sorting'] = $row->berat_bruto_sorting;
                    return view('components.production.reprocess.finish-sorting.berat-bruto-sortir', $dataFinishSorting);
                })
                ->addColumn('berat_keranjang_sorting', function ($row) {
                    $dataFinishSorting['id'] = $row->id;
                    $dataFinishSorting['no_bagian'] = $row->no_bagian;
                    $dataFinishSorting['berat_keranjang_sorting'] = $row->berat_keranjang_sorting;
                    return view('components.production.reprocess.finish-sorting.berat-keranjang-sortir', $dataFinishSorting);
                })
                ->addColumn('berat_netto_sorting', function ($row) {
                    $dataFinishSorting['id'] = $row->id;
                    $dataFinishSorting['no_bagian'] = $row->no_bagian;
                    $dataFinishSorting['berat_netto_sorting'] = $row->berat_netto_sorting;
                    return view('components.production.reprocess.finish-sorting.berat-netto-sortir', $dataFinishSorting);
                })
                ->addColumn('status', function ($row) {
                    $dataFinishSorting['id'] = $row->id;
                    $dataFinishSorting['no_bagian'] = $row->no_bagian;
                    $dataFinishSorting['status'] = $row->status;
                    return view('components.production.reprocess.finish-sorting.status', $dataFinishSorting);
                })
                ->rawColumns([
                    'check',
                    'no_bagian',
                    'label_detail',
                    'produk_bahan_baku',
                    'berat_bruto_sorting',
                    'berat_keranjang_sorting',
                    'berat_netto_sorting',
                    'status'
                ])
                ->escapeColumns([])
                ->make();
        } else {
            return redirect()->back()->with('danger', 'Akses tidak diijinkan!');
        }
    }

    public function get_all_reject_sorting(Request $request, $id, $idp, $idl)
    {
        if ($request->ajax()) {
            $dataRejectSorting = DB::table('sortings')
                ->join('users as users1', 'users1.id', 'sortings.created_by')
                ->join('label_details','label_details.no_bagian', 'sortings.no_bagian')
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
                ->where('sortings.status_sorting',0)
                ->where('sortings.id_share_line', $id)
                ->where('sortings.id_production', $idp)
                ->where('sortings.id_label', $idl)
                ->where('label_details.id_label', $idl)
                ->where('productions.id', $idp)
                ->where('share_lines.id', $id)
                ->whereNot('sortings.berat_bruto_sorting',0)
                ->whereNot('sortings.berat_keranjang_sorting',0)
                ->whereNot('sortings.berat_netto_sorting',0)
                ->whereNotIn('sortings.status',[1,2,3]);
            return Datatables::of($dataRejectSorting)
                ->addIndexColumn()
                ->addColumn('check', function($row){
                    $dataRejectSorting['id'] = $row->id;
                    $dataRejectSorting['no_bagian'] = $row->no_bagian;
                    return view('components.production.reprocess.reject-sorting.check-button', $dataRejectSorting);
                })
                ->addColumn('no_bagian', function ($row) {
                    $data = null;
                    $data .= $row->no_bagian;
                    return $data;
                })
                ->addColumn('label_detail', function ($row) {
                    $data = null;
                    $data .= $row->label_detail;
                    return $data;
                })
                ->addColumn('produk_bahan_baku', function ($row) {
                    $data = '';
                    if($row->total_reproses == 0 || $row->total_reproses == null) {
                        $data .= $row->produk_bahan_baku;
                        return $data;
                    } else {
                        $data .= $row->produk_bahan_baku . ' (R'.$row->total_reproses.')';
                        return $data;
                    }
                })
                ->addColumn('berat_bruto_sorting', function ($row) {
                    /* $dataRejectSorting['id'] = $row->id;
                    $dataRejectSorting['no_bagian'] = $row->no_bagian;
                    $dataRejectSorting['berat_bruto_sorting'] = $row->berat_bruto_sorting;
                    return view('components.production.reprocess.reject-sorting.berat-bruto-sortir', $dataRejectSorting); */
                    $data = null;
                    $data .= $row->berat_bruto_sorting.' Kg';
                    return $data;
                })
                ->addColumn('berat_keranjang_sorting', function ($row) {
                    /* $dataRejectSorting['id'] = $row->id;
                    $dataRejectSorting['no_bagian'] = $row->no_bagian;
                    $dataRejectSorting['berat_keranjang_sorting'] = $row->berat_keranjang_sorting;
                    return view('components.production.reprocess.reject-sorting.berat-keranjang-sortir', $dataRejectSorting); */
                    $data = null;
                    $data .= $row->berat_keranjang_sorting.' Kg';
                    return $data;
                })
                ->addColumn('berat_netto_sorting', function ($row) {
                    /* $dataRejectSorting['id'] = $row->id;
                    $dataRejectSorting['no_bagian'] = $row->no_bagian;
                    $dataRejectSorting['berat_netto_sorting'] = $row->berat_netto_sorting;
                    return view('components.production.reprocess.reject-sorting.berat-netto-sortir', $dataRejectSorting); */
                    $data = null;
                    $data .= $row->berat_netto_sorting.' Kg';
                    return $data;
                })
                ->addColumn('status', function ($row) {
                    $dataRejectSorting['id'] = $row->id;
                    $dataRejectSorting['no_bagian'] = $row->no_bagian;
                    $dataRejectSorting['status'] = $row->status;
                    return view('components.production.reprocess.reject-sorting.status', $dataRejectSorting);
                })
                ->rawColumns([
                    'check',
                    'no_bagian',
                    'label_detail',
                    'produk_bahan_baku',
                    'berat_bruto_sorting',
                    'berat_keranjang_sorting',
                    'berat_netto_sorting',
                    'status'
                ])
                ->escapeColumns([])
                ->make();
        } else {
            return redirect()->back()->with('danger', 'Akses tidak diijinkan!');
        }
    }

    /* Unused */
    public function get_all_finish_cutting(Request $request, $id, $idp, $idl)
    {
        if ($request->ajax()) {
            $dataFinishSorting = DB::table('cuttings')
                ->join('users as users1', 'users1.id', 'cuttings.created_by')
                ->join('label_details','label_details.no_bagian', 'cuttings.no_bagian')
                ->join('productions', 'productions.id', 'cuttings.id_production')
                ->join('share_lines', 'share_lines.id', 'cuttings.id_share_line')
                ->select(
                    'cuttings.id',
                    'cuttings.id_share_line',
                    'cuttings.id_production',
                    'cuttings.id_label',
                    'cuttings.no_bagian',
                    'label_details.label_detail',
                    'cuttings.produk_bahan_baku',
                    'cuttings.berat_bruto_cutting',
                    'cuttings.berat_keranjang_cutting',
                    'cuttings.berat_netto_cutting',
                    'cuttings.susut_cutting',
                    'cuttings.status_sorting',
                    'cuttings.status',
                    'cuttings.created_at',
                    'users1.name as created_by'
                )
                ->where('cuttings.status_sorting',1)
                ->where('cuttings.id_share_line', $id)
                ->where('cuttings.id_production', $idp)
                ->where('cuttings.id_label', $idl)
                ->where('label_details.id_label', $idl)
                ->where('productions.id', $idp)
                ->where('share_lines.id', $id)
                ->whereNot('cuttings.berat_bruto_cutting',0)
                ->whereNot('cuttings.berat_keranjang_cutting',0)
                ->whereNot('cuttings.berat_netto_cutting',0)
                ->whereNotIn('cuttings.status',[0,2,3]);
            return Datatables::of($dataFinishSorting)
                ->addIndexColumn()
                ->addColumn('check', function($row){
                    $dataFinishSorting['id'] = $row->id;
                    $dataFinishSorting['no_bagian'] = $row->no_bagian;
                    return view('components.production.reprocess.finish-cutting.check-button', $dataFinishSorting);
                })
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
                    $data .= $row->produk_bahan_baku;
                    return $data;
                })
                ->addColumn('berat_bruto_cutting', function ($row) {
                    $dataFinishSorting['id'] = $row->id;
                    $dataFinishSorting['no_bagian'] = $row->no_bagian;
                    $dataFinishSorting['berat_bruto_cutting'] = $row->berat_bruto_cutting;
                    return view('components.production.reprocess.finish-cutting.berat-bruto-cutting', $dataFinishSorting);
                })
                ->addColumn('berat_keranjang_cutting', function ($row) {
                    $dataFinishSorting['id'] = $row->id;
                    $dataFinishSorting['no_bagian'] = $row->no_bagian;
                    $dataFinishSorting['berat_keranjang_cutting'] = $row->berat_keranjang_cutting;
                    return view('components.production.reprocess.finish-cutting.berat-keranjang-cutting', $dataFinishSorting);
                })
                ->addColumn('berat_netto_cutting', function ($row) {
                    $dataFinishSorting['id'] = $row->id;
                    $dataFinishSorting['no_bagian'] = $row->no_bagian;
                    $dataFinishSorting['berat_netto_cutting'] = $row->berat_netto_cutting;
                    return view('components.production.reprocess.finish-cutting.berat-netto-cutting', $dataFinishSorting);
                })
                ->addColumn('status', function ($row) {
                    $dataFinishSorting['id'] = $row->id;
                    $dataFinishSorting['no_bagian'] = $row->no_bagian;
                    $dataFinishSorting['status'] = $row->status;
                    return view('components.production.reprocess.finish-cutting.status', $dataFinishSorting);
                })
                ->rawColumns([
                    'check',
                    'no_bagian',
                    'label_detail',
                    'produk_bahan_baku',
                    'berat_bruto_cutting',
                    'berat_keranjang_cutting',
                    'berat_netto_cutting',
                    'status'
                ])
                ->escapeColumns([])
                ->make();
        } else {
            return redirect()->back()->with('danger', 'Akses tidak diijinkan!');
        }
    }

    /* Unused */
    public function get_all_reject_cutting(Request $request, $id, $idp, $idl)
    {
        if ($request->ajax()) {
            $dataRejectSorting = DB::table('cuttings')
                ->join('users as users1', 'users1.id', 'cuttings.created_by')
                ->join('label_details','label_details.no_bagian', 'cuttings.no_bagian')
                ->join('productions', 'productions.id', 'cuttings.id_production')
                ->join('share_lines', 'share_lines.id', 'cuttings.id_share_line')
                ->select(
                    'cuttings.id',
                    'cuttings.id_share_line',
                    'cuttings.id_production',
                    'cuttings.id_label',
                    'cuttings.no_bagian',
                    'label_details.label_detail',
                    'cuttings.produk_bahan_baku',
                    'cuttings.berat_bruto_cutting',
                    'cuttings.berat_keranjang_cutting',
                    'cuttings.berat_netto_cutting',
                    'cuttings.susut_cutting',
                    'cuttings.status_sorting',
                    'cuttings.status',
                    'cuttings.created_at',
                    'users1.name as created_by'
                )
                ->where('cuttings.status_sorting',0)
                ->where('cuttings.id_share_line', $id)
                ->where('cuttings.id_production', $idp)
                ->where('cuttings.id_label', $idl)
                ->where('label_details.id_label', $idl)
                ->where('productions.id', $idp)
                ->where('share_lines.id', $id)
                ->whereNot('cuttings.berat_bruto_cutting',0)
                ->whereNot('cuttings.berat_keranjang_cutting',0)
                ->whereNot('cuttings.berat_netto_cutting',0)
                ->whereNotIn('cuttings.status',[0,2,3]);
            return Datatables::of($dataRejectSorting)
                ->addIndexColumn()
                ->addColumn('check', function($row){
                    $dataRejectSorting['id'] = $row->id;
                    $dataRejectSorting['no_bagian'] = $row->no_bagian;
                    return view('components.production.reprocess.reject-cutting.check-button', $dataRejectSorting);
                })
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
                    $data .= $row->produk_bahan_baku;
                    return $data;
                })
                ->addColumn('berat_bruto_cutting', function ($row) {
                    $dataRejectSorting['id'] = $row->id;
                    $dataRejectSorting['no_bagian'] = $row->no_bagian;
                    $dataRejectSorting['berat_bruto_cutting'] = $row->berat_bruto_cutting;
                    return view('components.production.reprocess.reject-cutting.berat-bruto-cutting', $dataRejectSorting);
                })
                ->addColumn('berat_keranjang_cutting', function ($row) {
                    $dataRejectSorting['id'] = $row->id;
                    $dataRejectSorting['no_bagian'] = $row->no_bagian;
                    $dataRejectSorting['berat_keranjang_cutting'] = $row->berat_keranjang_cutting;
                    return view('components.production.reprocess.reject-cutting.berat-keranjang-cutting', $dataRejectSorting);
                })
                ->addColumn('berat_netto_cutting', function ($row) {
                    $dataRejectSorting['id'] = $row->id;
                    $dataRejectSorting['no_bagian'] = $row->no_bagian;
                    $dataRejectSorting['berat_netto_cutting'] = $row->berat_netto_cutting;
                    return view('components.production.reprocess.reject-cutting.berat-netto-cutting', $dataRejectSorting);
                })
                ->addColumn('status', function ($row) {
                    $dataRejectSorting['id'] = $row->id;
                    $dataRejectSorting['no_bagian'] = $row->no_bagian;
                    $dataRejectSorting['status'] = $row->status;
                    return view('components.production.reprocess.reject-cutting.status', $dataRejectSorting);
                })
                ->rawColumns([
                    'check',
                    'no_bagian',
                    'label_detail',
                    'produk_bahan_baku',
                    'berat_bruto_cutting',
                    'berat_keranjang_cutting',
                    'berat_netto_cutting',
                    'status'
                ])
                ->escapeColumns([])
                ->make();
        } else {
            return redirect()->back()->with('danger', 'Akses tidak diijinkan!');
        }
    }

    public function add_reject_sorting(Request $request, $id, $idp, $idl)
    {
        //if ($request->ajax()) {
            $products = $request['reject_product_sorting_lists'];
            $productLists = implode(',',$products);
            $pluck_label = DB::table('labels')->where('labels.id', $idl)->pluck('labels.label')->first();
            foreach ($products as $key=>$product) {
                $pluck_no_bagian[] = DB::table('sortings')
                    ->where('id', $product)
                    ->where('id_share_line', $id)
                    ->where('id_production', $idp)
                    ->where('id_label', $idl)
                    ->pluck('no_bagian')
                    ->first();
                $pluck_product[] = DB::table('sortings')
                    ->where('id', $product)
                    ->where('id_share_line', $id)
                    ->where('id_production', $idp)
                    ->where('id_label', $idl)
                    ->pluck('produk_bahan_baku')
                    ->first();
                $pluck_status_sorting[] = DB::table('sortings')
                    ->where('id', $product)
                    ->where('id_share_line', $id)
                    ->where('id_production', $idp)
                    ->where('id_label', $idl)
                    ->pluck('status_sorting')
                    ->first();
                $get_latest_reprocess[] = DB::table('sortings')
                    ->where('id_share_line', $id)
                    ->where('id_production', $idp)
                    ->where('id_label', $idl)
                    ->where('id', $product)
                    ->pluck('total_reproses')
                    ->first();
                $dataReprocess[] = [
                    'id_share_line' => $id,
                    'id_production' => $idp,
                    'id_label' => $idl,
                    'no_bagian' => $pluck_no_bagian[$key],
                    'produk_bahan_baku' => $pluck_product[$key],
                    'berat_bruto_reproses' => 0,
                    'berat_keranjang_reproses' => 0,
                    'berat_netto_reproses' => 0,
                    'susut_reproses' => 0,
                    'total_reproses' => $get_latest_reprocess[$key]+1,
                    'status_sorting' => $pluck_status_sorting[$key],
                    'status' => 2,
                    'created_by' => Auth::user()->id,
                    'created_at' => Carbon::now(),
                    'updated_by' => Auth::user()->id,
                    'updated_at' => Carbon::now()
                ];
                $historyDataReprocess[] = [
                    'name_history' => 'Add Reprocess Reject',
                    'content_history' => 'Tambah Reproses Reject - '.$pluck_label.' - '.$pluck_no_bagian[$key].' - '.$pluck_product[$key],
                    'alert_history' => 'success',
                    'action_history' => 'plus',
                    'status' => 1,
                    'created_by' => Auth::user()->id,
                    'created_at' => Carbon::now(),
                    'updated_by' => Auth::user()->id,
                    'updated_at' => Carbon::now()
                ];
                $historyDataUpdateSorting[] = [
                    'name_history' => 'Update Sorting Reject',
                    'content_history' => 'Update Sortir Reject - '.$pluck_label.' - '.$pluck_no_bagian[$key].' - '.$pluck_product[$key],
                    'alert_history' => 'warning',
                    'action_history' => 'edit',
                    'status' => 1,
                    'created_by' => Auth::user()->id,
                    'created_at' => Carbon::now(),
                    'updated_by' => Auth::user()->id,
                    'updated_at' => Carbon::now()
                ];
            }
            $noBagianArray = implode(',',$pluck_no_bagian);
            $productArray = implode(',',$pluck_product);
            $addReprocess[] = DB::table('reprocesses')->insert($dataReprocess);
            if($addReprocess) {
                $historyReprocess[] = DB::table('histories')->insert($historyDataReprocess);
                $updateSorting = DB::table('sortings')
                    ->whereIn('sortings.id', $products)
                    ->where('sortings.id_share_line', $id)
                    ->where('sortings.id_production', $idp)
                    ->where('sortings.id_label', $idl)
                    ->update(array(
                        'status' => 2,
                        'updated_by' => Auth::user()->id,
                        'updated_at' => Carbon::now()
                    ));
                if($updateSorting) {
                    $historySorting[] = DB::table('histories')->insert($historyDataUpdateSorting);
                    return json_encode(['code' => 1, 'message' => 'Data Berhasil Masuk. '.$pluck_label.' - '.$noBagianArray.' - '.$productArray]);
                } else {
                    return json_encode(['code' => 0, 'message' => 'Data Gagal Update']);
                }
            } else {
                return json_encode(['code' => 0, 'message' => 'Data Gagal Masuk']);
            }
        /* } else {
            return redirect()->back()->with('danger', 'Akses tidak diijinkan!');
        } */
    }

    public function store(Request $request, $id, $idp, $idl, $sid, $zid)
    {
        if ($request->ajax()) {
            $pluck_label = DB::table('labels')->where('labels.id', $idl)->pluck('labels.label')->first();
            $pluck_product = DB::table('reprocesses')
                ->where('id', $zid)
                ->where('id_share_line', $id)
                ->where('id_production', $idp)
                ->where('id_label', $idl)
                ->where('no_bagian', $sid)
                ->pluck('produk_bahan_baku')
                ->first();
            $cutting_data = DB::table('reprocesses')
                ->where('id', $zid)
                ->where('id_share_line', $id)
                ->where('id_production', $idp)
                ->where('id_label', $idl)
                ->where('no_bagian', $sid)
                ->get();
            if (!$cutting_data) {
                return json_encode(['code' => 0, 'message' => 'Tambah data Reproses gagal']);
            } else {
                $cutting_update = DB::table('reprocesses')
                    ->where('id', $zid)
                    ->where('id_share_line', $id)
                    ->where('id_production', $idp)
                    ->where('id_label', $idl)
                    ->where('no_bagian', $sid)
                    ->update(array(
                        'berat_bruto_reproses' => $request['berat_bruto_reproses'],
                        'berat_keranjang_reproses' => $request['berat_keranjang_reproses'],
                        'berat_netto_reproses' => $request['berat_netto_reproses'],
                        'transfer_finish_sorting' => 0,
                        'transfer_reject_sorting' => 0,
                        'updated_by' => Auth::user()->id,
                        'updated_at' => Carbon::now()
                    ));
                if($cutting_update) {
                    $get_netto_sorting = DB::table('sortings')
                        ->select('sortings.*')
                        ->where('sortings.id_production', $idp)
                        ->where('sortings.id_label', $idl)
                        ->where('sortings.no_bagian', $sid)
                        ->where('sortings.produk_bahan_baku',$pluck_product)
                        ->pluck('sortings.berat_netto_sorting')
                        ->first();
                    $shrinkReprocess = ($get_netto_sorting - $request['berat_netto_reproses']);
                    $calcShrinkCutting = DB::table('reprocesses')
                        ->where('reprocesses.id_share_line', $id)
                        ->where('reprocesses.id_production', $idp)
                        ->where('reprocesses.id_label', $idl)
                        ->where('reprocesses.no_bagian',$sid)
                        ->where('reprocesses.id',$zid)
                        ->update(array(
                            'susut_reproses' => $shrinkReprocess,
                            'updated_by' => Auth::user()->id,
                            'updated_at' => Carbon::now()
                    ));
                    if ($shrinkReprocess) {
                        $dataSelectedReprocess = DB::table('reprocesses')
                            ->where('id', $zid)
                            ->where('id_share_line', $id)
                            ->where('id_production', $idp)
                            ->where('id_label', $idl)
                            ->where('no_bagian', $sid)
                            ->pluck('status_sorting')
                            ->first();
                        if ($dataSelectedReprocess == 1) {
                            /* $addUltraviolet = DB::table('ultraviolets')
                            ->insert([
                                'id_share_line' => $id,
                                'id_production' => $idp,
                                'id_label' => $idl,
                                'no_bagian' => $sid,
                                'berat_netto_sorting' => $request['berat_netto_sorting'],
                                'berat_bruto_ultraviolet' => 0,
                                'berat_keranjang_ultraviolet' => 0,
                                'berat_netto_ultraviolet' => 0,
                                'susut_ultraviolet' => 0,
                                'status_sorting' => 1,
                                'status' => 0,
                                'created_by' => Auth::user()->id,
                                'created_at' => Carbon::now(),
                                'updated_by' => Auth::user()->id,
                                'updated_at' => Carbon::now()
                            ]); */
                            /* if($addUltraviolet) { */
                                /* $updateFinalCutting = DB::table('cuttings')
                                ->where('sortings.id',$zid)
                                ->where('sortings.id_share_line', $id)
                                ->where('sortings.id_production', $idp)
                                ->where('sortings.id_label', $idl)
                                ->where('sortings.no_bagian',$sid)
                                ->update(array(
                                    'status' => 1,
                                    'updated_by' => Auth::user()->id,
                                    'updated_at' => Carbon::now()
                                )); */
                                DB::table('histories')
                                ->insert([
                                    'name_history' => 'Save Reprocess Finish',
                                    'content_history' => 'Simpan Reproses Finish Berhasil - '.$pluck_label.' - '.$sid.' - '.$pluck_product,
                                    'alert_history' => 'warning',
                                    'action_history' => 'edit',
                                    'status' => 1,
                                    'created_by' => Auth::user()->id,
                                    'created_at' => Carbon::now(),
                                    'updated_by' => Auth::user()->id,
                                    'updated_at' => Carbon::now()
                                ]);
                                /* DB::table('histories')
                                ->insert([
                                    'name_history' => 'Save Ultraviolet Finish',
                                    'content_history' => 'Simpan Ultraviolet Finish Berhasil - '.$pluck_label.' - '.$sid.' - '.$pluck_product,
                                    'alert_history' => 'success',
                                    'action_history' => 'plus',
                                    'status' => 1,
                                    'created_by' => Auth::user()->id,
                                    'created_at' => Carbon::now(),
                                    'updated_by' => Auth::user()->id,
                                    'updated_at' => Carbon::now()
                                ]); */
                                return json_encode(['code' => 1, 'message' => 'Simpan Reproses Finish Berhasil - '.$pluck_label.' - '.$sid.' - '.$pluck_product]);
                            /* } else {
                                return json_encode(['code' => 0, 'message' => 'Simpan gagal']);
                            } */
                        } else if ($dataSelectedReprocess == 0) {
                            /* $addUltraviolet = DB::table('ultraviolets')
                            ->insert([
                                'id_share_line' => $id,
                                'id_production' => $idp,
                                'id_label' => $idl,
                                'no_bagian' => $sid,
                                'berat_netto_sorting' => $request['berat_netto_sorting'],
                                'berat_bruto_ultraviolet' => 0,
                                'berat_keranjang_ultraviolet' => 0,
                                'berat_netto_ultraviolet' => 0,
                                'susut_ultraviolet' => 0,
                                'status_sorting' => 0,
                                'status' => 0,
                                'created_by' => Auth::user()->id,
                                'created_at' => Carbon::now(),
                                'updated_by' => Auth::user()->id,
                                'updated_at' => Carbon::now()
                            ]); */
                            /* if($addUltraviolet) { */
                                /* $updateFinalCutting = DB::table('cuttings')
                                ->where('sortings.id_share_line', $id)
                                ->where('sortings.id_production', $idp)
                                ->where('sortings.id_label', $idl)
                                ->where('sortings.no_bagian',$sid)
                                ->update(array(
                                    'status' => 1,
                                    'updated_by' => Auth::user()->id,
                                    'updated_at' => Carbon::now()
                                )); */
                                DB::table('histories')
                                ->insert([
                                    'name_history' => 'Save Reprocess Reject',
                                    'content_history' => 'Simpan Reproses Reject Berhasil - '.$pluck_label.' - '.$sid.' - '.$pluck_product,
                                    'alert_history' => 'warning',
                                    'action_history' => 'edit',
                                    'status' => 1,
                                    'created_by' => Auth::user()->id,
                                    'created_at' => Carbon::now(),
                                    'updated_by' => Auth::user()->id,
                                    'updated_at' => Carbon::now()
                                ]);
                                /* DB::table('histories')
                                ->insert([
                                    'name_history' => 'Save Ultraviolet Reject',
                                    'content_history' => 'Simpan Ultraviolet Reject Berhasil - '.$pluck_label.' - '.$sid.' - '.$pluck_product,
                                    'alert_history' => 'success',
                                    'action_history' => 'plus',
                                    'status' => 1,
                                    'created_by' => Auth::user()->id,
                                    'created_at' => Carbon::now(),
                                    'updated_by' => Auth::user()->id,
                                    'updated_at' => Carbon::now()
                                ]); */
                                return json_encode(['code' => 1, 'message' => 'Simpan Reproses Reject Berhasil - '.$pluck_label.' - '.$sid.' - '.$pluck_product]);
                            /* } else {
                                return json_encode(['code' => 0, 'message' => 'Simpan Reproses gagal]);
                            } */
                        } else {
                            return json_encode(['code' => 0, 'message' => 'Simpan Reproses gagal']);
                        }
                    } else {
                        return json_encode(['code' => 0, 'message' => 'Simpan Reproses gagal']);
                    }
                } else {
                    return json_encode(['code' => 0, 'message' => 'Simpan Reproses gagal']);
                }
            }
        } else {
            return redirect()->back()->with('danger', 'Akses tidak diijinkan!');
        }
    }

    public function destroy(Request $request, $id, $idp, $idl, $sid, $zid)
    {
        if ($request->ajax()) {
            $pluck_label = DB::table('labels')->where('labels.id', $idl)->pluck('labels.label')->first();
            $pluck_product = DB::table('reprocesses')
                ->where('id', $zid)
                ->where('id_share_line', $id)
                ->where('id_production', $idp)
                ->where('id_label', $idl)
                ->where('no_bagian', $sid)
                ->pluck('produk_bahan_baku')
                ->first();
            $deleteReprocess = DB::table('reprocesses')
                ->where('reprocesses.id', $zid)
                ->where('reprocesses.id_production', $idp)
                ->where('reprocesses.id_label', $idl)
                ->where('reprocesses.no_bagian', $sid)
                ->where('reprocesses.id', $zid)
                ->delete();
            $dataReprocessForDelete = DB::table('reprocesses')
                ->where('reprocesses.id_production', $idp)
                ->where('reprocesses.id_label', $idl)
                ->where('reprocesses.no_bagian', $sid)
                ->where('reprocesses.id', $zid)
                ->select('reprocesses.status_sorting')
                ->first();
            if(!$dataReprocessForDelete) {
                DB::table('sortings')
                ->where('sortings.id_production', $idp)
                ->where('sortings.id_label', $idl)
                ->where('sortings.no_bagian', $sid)
                ->where('sortings.produk_bahan_baku', $pluck_product)
                ->update(array(
                    'status' => 0,
                    'updated_by' => Auth::user()->id,
                    'updated_at' => Carbon::now()
                ));
                DB::table('histories')
                ->insert([
                    'name_history' => 'Update Sorting',
                    'content_history' => 'Update Sortir - '.$pluck_label.' - '.$sid.' - '.$pluck_product,
                    'alert_history' => 'warning',
                    'action_history' => 'edit',
                    'status' => 1,
                    'created_by' => Auth::user()->id,
                    'created_at' => Carbon::now(),
                    'updated_by' => Auth::user()->id,
                    'updated_at' => Carbon::now()
                ]);
                if ($deleteReprocess) {
                    DB::table('histories')
                    ->insert([
                        'name_history' => 'Delete Reprocess',
                        'content_history' => 'Delete Reproses - '.$pluck_label.' - '.$sid.' - '.$pluck_product,
                        'alert_history' => 'danger',
                        'action_history' => 'trash',
                        'status' => 1,
                        'created_by' => Auth::user()->id,
                        'created_at' => Carbon::now(),
                        'updated_by' => Auth::user()->id,
                        'updated_at' => Carbon::now()
                    ]);
                    return json_encode(['code' => 1, 'message' => 'Hapus Reproses berhasil. Reproses. - '.$pluck_label.' - '.$sid.' - '.$pluck_product]);
                } else {
                    return json_encode(['code' => 0, 'message' => 'Reproses gagal dihapus, mohon coba sekali lagi.']);
                }
            } else {
                if ($deleteReprocess) {
                    DB::table('histories')
                    ->insert([
                        'name_history' => 'Delete Reprocess',
                        'content_history' => 'Delete Reproses - '.$pluck_label.' - '.$sid.' - '.$pluck_product,
                        'alert_history' => 'danger',
                        'action_history' => 'trash',
                        'status' => 1,
                        'created_by' => Auth::user()->id,
                        'created_at' => Carbon::now(),
                        'updated_by' => Auth::user()->id,
                        'updated_at' => Carbon::now()
                    ]);
                    return json_encode(['code' => 1, 'message' => 'Hapus Reproses berhasil. Reproses. - '.$pluck_label.' - '.$sid.' - '.$pluck_product]);
                } else {
                    return json_encode(['code' => 0, 'message' => 'Reproses gagal dihapus, mohon coba sekali lagi.']);
                }
            }
        } else {
            return redirect()->back()->with('danger', 'Akses tidak diijinkan!');
        }
    }
}
