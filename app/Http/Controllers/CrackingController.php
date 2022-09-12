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

class CrackingController extends Controller
{
    public function index(Request $request, $id, $sid)
    {
        $initialsName = Auth::user()->name;
        $name_array = explode(' ', trim($initialsName));
        $firstName = $name_array[0];
        $lastName = $name_array[count($name_array) - 1];
        $countTotalCracking = DB::table('crackings')
            ->select('crackings.*')
            ->where('crackings.id_production', $id)
            ->where('crackings.id_label', $sid)
            ->count();
        $countTotalGrossWeight = DB::table('pre_crackings')
            ->select('pre_crackings.*')
            ->where('pre_crackings.id_production', $id)
            ->where('pre_crackings.id_label', $sid)
            ->pluck('pre_crackings.berat_kusam')
            ->sum();
        $countTotalNetWeight = DB::table('production_details')
            ->join('labels', 'labels.id', 'production_details.id_label')
            ->select('production_details.*', 'labels.id')
            ->where('production_details.id_production', $id)
            ->where('production_details.id_label', $sid)
            ->pluck('production_details.berat_bersih')
            ->sum();
        $countTotalSusutWeight = DB::table('crackings')
            ->join('labels', 'labels.id', 'crackings.id_label')
            ->select('crackings.*', 'labels.id')
            ->where('crackings.id_production', $id)
            ->where('crackings.id_label', $sid)
            ->pluck('crackings.susut_cracking')
            ->sum();
        $countTotalSackWeight = DB::table('productions')
            ->join('labels', 'labels.id', 'productions.id_label')
            ->join('label_details', 'label_details.id_label', 'labels.id')
            ->select('label_details.*', 'labels.*', 'productions.*')
            ->where('productions.id', $id)
            ->first();
        $dataCracking = DB::table('productions')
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
            ->where('productions.id', $id)
            ->where('productions.id_label', $sid)
            ->first();
        $checkDataDetailProduction = DB::table('production_details')
            ->select('production_details.*')
            ->where('production_details.id_production', $id)
            ->where('production_details.id_label', $sid)
            ->first();
        if(!$checkDataDetailProduction) {
            return redirect()->route('detail-transfer-produksi', ['id' => $id, 'sid' => $sid])->with('danger', 'Data Detail Produksi belum terisi. Mohon isi data terlebih dahulu.');
        } else {
            if (!$dataCracking) {
                return redirect()->route('transfer-produksi')->with('danger', 'Data Incoming, Transfer, Pre-Cracking, dan Cracking belum terisi. Mohon isi data terlebih dahulu.');
            } else if (!$countTotalSackWeight) {
                return redirect()->route('label-print')->with('danger', 'Data Detail Incoming belum terisi.');
            } else {
                return view('produksi/transfer-produksi/mesin-cracking', compact(
                    'firstName',
                    'lastName',
                    'countTotalCracking',
                    'countTotalSackWeight',
                    'countTotalSusutWeight',
                    'dataCracking',
                    'countTotalGrossWeight',
                    'countTotalNetWeight',
                ));
            }
        }
    }

    public function get_all_net(Request $request, $id, $sid)
    {
        if ($request->ajax()) {
            $dataCracking = DB::table('crackings')
                ->join('users as users1', 'users1.id', 'crackings.created_by')
                /* New Features */
                ->join('productions', 'productions.id', 'crackings.id_production')
                ->join('label_details', 'label_details.no_bagian', 'crackings.no_bagian')
                ->select(
                    'crackings.id',
                    'crackings.id_production',
                    'crackings.id_label',
                    'crackings.no_bagian',
                    'crackings.berat_kusam_cracking',
                    'crackings.berat_tidak_kusam_cracking',
                    'crackings.berat_bruto_tf_cracking',
                    'crackings.berat_sak_tf_cracking',
                    'crackings.berat_bruto_cracking',
                    'crackings.berat_netto_cracking',
                    'crackings.susut_cracking',
                    'crackings.status',
                    'crackings.label_cracking',
                    'crackings.label_cracking_barcode',
                    'label_details.label_detail',
                    'label_details.label_detail_barcode',
                    'crackings.created_at',
                    'users1.name as created_by'
                )
                ->where('crackings.id_production', $id)
                ->where('productions.id', $id)
                ->where('crackings.id_label', $sid)
                ->where('label_details.id_label', $sid);
                /* ->whereNotIn('crackings.berat_kusam_cracking',[0]) */;
            return Datatables::of($dataCracking)
                ->addIndexColumn()
                ->addColumn('no_bagian', function ($row) {
                    $dataCracking['id'] = $row->id;
                    $dataCracking['no_bagian'] = $row->no_bagian;
                    $dataCracking['id_label'] = $row->id_label;
                    return view('components.production.cracking.net.no-bagian', $dataCracking);
                })
                ->addColumn('label_cracking', function ($row) {
                    $dataCracking['no_bagian'] = $row->no_bagian;
                    /* $dataCracking['label_cracking'] = $row->label_cracking;
                    $dataCracking['label_cracking_barcode'] = $row->label_cracking_barcode; */
                    $dataCracking['label_detail'] = $row->label_detail;
                    $dataCracking['label_detail_barcode'] = $row->label_detail_barcode;
                    return view('components.production.cracking.net.label-cracking', $dataCracking);
                })
                ->addColumn('berat_bruto_tf_cracking', function ($row) {
                    $dataCracking['no_bagian'] = $row->no_bagian;
                    $dataCracking['berat_bruto_tf_cracking'] = $row->berat_bruto_tf_cracking;
                    return view('components.production.cracking.net.berat-bruto-tf', $dataCracking);
                })
                ->addColumn('berat_sak_tf_cracking', function ($row) {
                    $dataCracking['no_bagian'] = $row->no_bagian;
                    $dataCracking['berat_sak_tf_cracking'] = $row->berat_sak_tf_cracking;
                    return view('components.production.cracking.net.berat-sak-tf', $dataCracking);
                })
                ->addColumn('berat_bruto_cracking', function ($row) {
                    $dataCracking['no_bagian'] = $row->no_bagian;
                    $dataCracking['berat_bruto_cracking'] = $row->berat_bruto_cracking;
                    return view('components.production.cracking.net.berat-bruto-cracking', $dataCracking);
                })
                ->addColumn('berat_netto_cracking', function ($row) {
                    $dataCracking['no_bagian'] = $row->no_bagian;
                    $dataCracking['berat_netto_cracking'] = $row->berat_netto_cracking;
                    return view('components.production.cracking.net.berat-netto-cracking', $dataCracking);
                })
                ->addColumn('susut_cracking', function ($row) {
                    $dataCracking['no_bagian'] = $row->no_bagian;
                    $dataCracking['susut_cracking'] = $row->susut_cracking;
                    return view('components.production.cracking.net.susut-cracking', $dataCracking);
                })
                ->addColumn('status', function ($row) {
                    $dataCracking['no_bagian'] = $row->no_bagian;
                    $dataCracking['status'] = $row->status;
                    return view('components.production.cracking.net.status', $dataCracking);
                })
                ->addColumn('save', function ($row) {
                    $dataCracking['no_bagian'] = $row->no_bagian;
                    $dataCracking['status'] = $row->status;
                    $dataCracking['berat_bruto_cracking'] = $row->berat_bruto_cracking;
                    return view('components.production.cracking.net.button-save', $dataCracking);
                })
                ->addColumn('reset', function ($row) {
                    $dataCracking['status'] = $row->status;
                    $dataCracking['no_bagian'] = $row->no_bagian;
                    return view('components.production.cracking.net.button-reset', $dataCracking);
                })
                /* ->addColumn('keterangan', function($row){
                        $dataCracking['created_by'] = $row->created_by;
                        $dataCracking['created_at'] = $row->created_at;
                        return view('components.production.cracking.net.date', $dataCracking);
                    }) */
                /* ->addColumn('action', function($row){
                        $dataCracking['id'] = $row->id;
                        return view('components.production.cracking.net.button-action', $dataCracking);
                    }) */
                ->rawColumns([
                    'no_bagian',
                    'label_cracking',
                    'berat_bruto_tf_cracking',
                    'berat_sak_tf_cracking',
                    'berat_bruto_cracking',
                    'berat_netto_cracking',
                    'susut_cracking',
                    'status',
                    'save',
                    'reset'
                    /* ,'keterangan',
                        'action' */
                ])
                ->escapeColumns([])
                ->make();
        } else {
            return redirect()->back()->with('danger', 'Akses tidak diijinkan!');
        }
    }

    public function get_all_gross(Request $request, $id, $sid)
    {
        /* UNUSED */
        if ($request->ajax()) {
            $dataCracking = DB::table('crackings')
                ->join('users as users1', 'users1.id', 'crackings.created_by')
                ->select(
                    'crackings.id',
                    'crackings.id_production',
                    'crackings.id_label',
                    'crackings.no_bagian',
                    'crackings.berat_kusam_cracking',
                    'crackings.berat_tidak_kusam_cracking',
                    'crackings.berat_bruto_tf_cracking',
                    'crackings.berat_sak_tf_cracking',
                    'crackings.berat_bruto_cracking',
                    'crackings.berat_netto_cracking',
                    'crackings.susut_cracking',
                    'crackings.status',
                    'crackings.label_cracking',
                    'crackings.label_cracking_barcode',
                    'crackings.created_at',
                    'users1.name as created_by'
                )
                ->where('crackings.id_production', $id)
                ->where('crackings.id_label', $sid)
                ->whereNotIn('crackings.berat_tidak_kusam_cracking', [0]);
            return Datatables::of($dataCracking)
                ->addIndexColumn()
                ->addColumn('no_bagian', function ($row) {
                    $dataCracking['id'] = $row->id;
                    $dataCracking['no_bagian'] = $row->no_bagian;
                    $dataCracking['id_label'] = $row->id_label;
                    return view('components.production.cracking.gross.no-bagian', $dataCracking);
                })
                ->addColumn('label_cracking', function ($row) {
                    $dataCracking['no_bagian'] = $row->no_bagian;
                    $dataCracking['label_cracking'] = $row->label_cracking;
                    $dataCracking['label_cracking_barcode'] = $row->label_cracking_barcode;
                    return view('components.production.cracking.gross.label-cracking', $dataCracking);
                })
                ->addColumn('berat_bruto_tf_cracking', function ($row) {
                    $dataCracking['no_bagian'] = $row->no_bagian;
                    $dataCracking['berat_bruto_tf_cracking'] = $row->berat_bruto_tf_cracking;
                    return view('components.production.cracking.gross.berat-bruto-tf', $dataCracking);
                })
                ->addColumn('berat_sak_tf_cracking', function ($row) {
                    $dataCracking['no_bagian'] = $row->no_bagian;
                    $dataCracking['berat_sak_tf_cracking'] = $row->berat_sak_tf_cracking;
                    return view('components.production.cracking.gross.berat-sak-tf', $dataCracking);
                })
                ->addColumn('berat_bruto_cracking', function ($row) {
                    $dataCracking['no_bagian'] = $row->no_bagian;
                    $dataCracking['berat_bruto_cracking'] = $row->berat_bruto_cracking;
                    return view('components.production.cracking.gross.berat-bruto-cracking', $dataCracking);
                })
                ->addColumn('berat_netto_cracking', function ($row) {
                    $dataCracking['no_bagian'] = $row->no_bagian;
                    $dataCracking['berat_netto_cracking'] = $row->berat_netto_cracking;
                    return view('components.production.cracking.gross.berat-netto-cracking', $dataCracking);
                })
                ->addColumn('susut_cracking', function ($row) {
                    $dataCracking['no_bagian'] = $row->no_bagian;
                    $dataCracking['susut_cracking'] = $row->susut_cracking;
                    return view('components.production.cracking.gross.susut-cracking', $dataCracking);
                })
                ->addColumn('status', function ($row) {
                    $dataCracking['no_bagian'] = $row->no_bagian;
                    $dataCracking['status'] = $row->status;
                    return view('components.production.cracking.gross.status', $dataCracking);
                })
                ->addColumn('save', function ($row) {
                    $dataCracking['no_bagian'] = $row->no_bagian;
                    $dataCracking['status'] = $row->status;
                    $dataCracking['berat_bruto_cracking'] = $row->berat_bruto_cracking;
                    return view('components.production.cracking.gross.button-save', $dataCracking);
                })
                ->addColumn('reset', function ($row) {
                    $dataCracking['status'] = $row->status;
                    $dataCracking['no_bagian'] = $row->no_bagian;
                    return view('components.production.cracking.gross.button-reset', $dataCracking);
                })
                /* ->addColumn('keterangan', function($row){
                        $dataCracking['created_by'] = $row->created_by;
                        $dataCracking['created_at'] = $row->created_at;
                        return view('components.production.cracking.gross.date', $dataCracking);
                    }) */
                /* ->addColumn('action', function($row){
                        $dataCracking['id'] = $row->id;
                        return view('components.production.cracking.gross.button-action', $dataCracking);
                    }) */
                ->rawColumns([
                    'no_bagian',
                    'label_cracking',
                    'berat_bruto_tf_cracking',
                    'berat_sak_tf_cracking',
                    'berat_bruto_cracking',
                    'berat_netto_cracking',
                    'susut_cracking',
                    'status',
                    'save',
                    'reset'
                    /* ,'keterangan',
                        'action' */
                ])
                ->escapeColumns([])
                ->make();
        } else {
            return redirect()->back()->with('danger', 'Akses tidak diijinkan!');
        }
    }

    public function get_count(Request $request, $id, $sid)
    {
        if ($request->ajax()) {
            $countTotalCracking = DB::table('crackings')
                ->select('crackings.*')
                ->where('crackings.id_production', $id)
                ->where('crackings.id_label', $sid)
                ->count();
            if ($countTotalCracking) {
                return json_encode(['code' => 1, 'count' => $countTotalCracking]);
            } else {
                return json_encode(['code' => 0, 'count' => '0']);
            }
        } else {
            return redirect()->back()->with('danger', 'Akses tidak diijinkan!');
        }
    }

    public function get_susut(Request $request, $id, $sid)
    {
        if ($request->ajax()) {
            $countTotalSusutWeight = DB::table('crackings')
                ->join('labels', 'labels.id', 'crackings.id_label')
                ->select('crackings.*', 'labels.id')
                ->where('crackings.id_production', $id)
                ->where('crackings.id_label', $sid)
                ->pluck('crackings.susut_cracking')
                ->sum();
            if ($countTotalSusutWeight) {
                return json_encode(['code' => 1, 'count' => $countTotalSusutWeight]);
            } else {
                return json_encode(['code' => 0, 'count' => '0']);
            }
        } else {
            return redirect()->back()->with('danger', 'Akses tidak diijinkan!');
        }
    }

    public function get_net_weight(Request $request, $id, $sid)
    {
        /* UNUSED */
        if ($request->ajax()) {
            $countTotalNetWeight = DB::table('production_details')
                ->select('production_details.*')
                ->where('production_details.id_production', $id)
                ->where('production_details.id_label', $sid)
                ->pluck('production_details.berat_bersih')
                ->sum();
            if ($countTotalNetWeight) {
                return json_encode(['code' => 1, 'net_weights' => $countTotalNetWeight]);
            } else {
                return json_encode(['code' => 0, 'net_weights' => '0']);
            }
        } else {
            return redirect()->back()->with('danger', 'Akses tidak diijinkan!');
        }
    }

    public function get_gross_weight(Request $request, $id, $sid)
    {
        /* UNUSED */
        if ($request->ajax()) {
            /* $countTotalGrossWeight = DB::table('crackings')
                                    ->select('crackings.*')
                                    ->where('crackings.id_production',$id)
                                    ->where('crackings.id_label',$sid)
                                    ->pluck('crackings.berat_kusam_cracking')
                                    ->sum(); */
            $countTotalGrossWeight = DB::table('pre_crackings')
                ->select('pre_crackings.*')
                ->where('pre_crackings.id_production', $id)
                ->where('pre_crackings.id_label', $sid)
                ->pluck('pre_crackings.berat_kusam')
                ->sum();
            if ($countTotalGrossWeight) {
                return json_encode(['code' => 1, 'gross_weights' => $countTotalGrossWeight]);
            } else {
                return json_encode(['code' => 0, 'gross_weights' => '0']);
            }
        } else {
            return redirect()->back()->with('danger', 'Akses tidak diijinkan!');
        }
    }

    /* public function search(Request $request, $id, $sid)
    {
        if($request->ajax()) {
            $get_label = DB::table('pre_crackings')
            ->select('pre_crackings.*')
            ->where('pre_crackings.label_pre_crack_barcode',$request['searchbarcode'])
            ->where('pre_crackings.id_production',$id)
            ->where('pre_crackings.id_label',$sid)
            ->where('pre_crackings.status',0)
            ->pluck('pre_crackings.label_pre_crack')
            ->first();
            if($get_label) {
                $replaceLabel = str_replace(['/'], '.', $get_label);
                $explodedLabel = explode('.', $replaceLabel);
                $newLabel = $explodedLabel[0].'.'.$explodedLabel[1].'.'.$explodedLabel[2].'.'.$explodedLabel[3].'/'.$explodedLabel[4].'/'.$explodedLabel[5];
                $newLabelBarcode = $explodedLabel[0].$explodedLabel[1].$explodedLabel[2].$explodedLabel[3].$explodedLabel[4].$explodedLabel[5];
                $newRealLabel = $explodedLabel[0].'.'.$explodedLabel[1].'.'.$explodedLabel[2].'.'.$explodedLabel[3].'/'.$explodedLabel[4];
                $newRealLabelBarcode = $explodedLabel[0].$explodedLabel[1].$explodedLabel[2].$explodedLabel[3].$explodedLabel[4];
                $get_id_label = DB::table('pre_crackings')
                                ->select('pre_crackings.*')
                                ->where('pre_crackings.label_pre_crack_barcode',$request['searchbarcode'])
                                ->where('pre_crackings.id_production',$id)
                                ->where('pre_crackings.id_label',$sid)
                                ->where('pre_crackings.status',0)
                                ->pluck('pre_crackings.id_label')
                                ->first();
                $get_no_bagian = DB::table('pre_crackings')
                                ->select('pre_crackings.*')
                                ->where('pre_crackings.label_pre_crack_barcode',$request['searchbarcode'])
                                ->where('pre_crackings.id_production',$id)
                                ->where('pre_crackings.id_label',$sid)
                                ->where('pre_crackings.status',0)
                                ->pluck('pre_crackings.no_bagian')
                                ->first();
                $get_id_detail = DB::table('crackings')
                                ->where('crackings.id_production',$id)
                                ->where('crackings.id_label',$sid)
                                ->where('crackings.no_bagian',$get_no_bagian)
                                ->where('crackings.status',0)
                                ->pluck('crackings.no_bagian')
                                ->first();
                $get_berat_bruto = DB::table('production_details')
                                ->join('labels','labels.id','production_details.id_label')
                                ->join('label_details','label_details.id_label','labels.id')
                                ->select(
                                    'production_details.*',
                                    'labels.label',
                                    'label_details.no_bagian',
                                )
                                ->where('label_details.label_detail_barcode',$newRealLabelBarcode)
                                ->where('production_details.id_production',$id)
                                ->where('production_details.id_label',$sid)
                                ->where('production_details.status',1)
                                ->pluck('production_details.berat_bruto_tf')
                                ->first();
                $get_berat_sak = DB::table('production_details')
                                ->join('labels','labels.id','production_details.id_label')
                                ->join('label_details','label_details.id_label','labels.id')
                                ->select(
                                    'production_details.*',
                                    'labels.label',
                                    'label_details.no_bagian',
                                )
                                ->where('label_details.label_detail_barcode',$newRealLabelBarcode)
                                ->where('production_details.id_production',$id)
                                ->where('production_details.id_label',$sid)
                                ->where('production_details.status',1)
                                ->pluck('production_details.berat_sak_tf')
                                ->first();
                $get_berat_kusam = DB::table('pre_crackings')
                                ->select('pre_crackings.*')
                                ->where('pre_crackings.label_pre_crack_barcode',$request['searchbarcode'])
                                ->where('pre_crackings.id_production',$id)
                                ->where('pre_crackings.id_label',$sid)
                                ->where('pre_crackings.status',0)
                                ->pluck('pre_crackings.berat_kusam')
                                ->first();
                $get_berat_tidak_kusam = DB::table('pre_crackings')
                                ->select('pre_crackings.*')
                                ->where('pre_crackings.label_pre_crack_barcode',$request['searchbarcode'])
                                ->where('pre_crackings.id_production',$id)
                                ->where('pre_crackings.id_label',$sid)
                                ->where('pre_crackings.status',0)
                                ->pluck('pre_crackings.berat_tidak_kusam')
                                ->first();
                $check_data = DB::table('pre_crackings')
                                ->join('users as users1','users1.id','pre_crackings.created_by')
                                ->select(
                                    'pre_crackings.*',
                                    'users1.name as created_by'
                                )
                                ->where('pre_crackings.id_production',$id)
                                ->where('pre_crackings.id_label',$sid)
                                ->where('pre_crackings.status',0)
                                ->where('pre_crackings.label_pre_crack_barcode',$request['searchbarcode'])
                                ->get()
                                ->toArray();
                if (!$get_berat_bruto && !$get_berat_sak) {
                    return json_encode(['code'=>0,'message'=>'Data belum mengisi Detail Transfer!']);
                } else if (!$get_berat_kusam && !$get_berat_tidak_kusam) {
                    return json_encode(['code'=>0,'message'=>'Data belum mengisi Pre Cracking!']);
                } else if ($check_data && $get_berat_bruto && $get_berat_kusam && $get_berat_tidak_kusam) {
                    if(!$get_id_detail) {
                        $addCracking = DB::table('crackings')
                        ->insert([
                            'id_production'=>$id,
                            'id_label'=>$get_id_label,
                            'no_bagian'=>$get_no_bagian,
                            'berat_kusam_cracking'=>$get_berat_kusam,
                            'berat_tidak_kusam_cracking'=>$get_berat_tidak_kusam,
                            'berat_bruto_tf_cracking'=>$get_berat_bruto,
                            'berat_sak_tf_cracking'=>$get_berat_sak,
                            'berat_bruto_cracking'=>0,
                            'berat_netto_cracking'=>0,
                            'berat_bersih_cracking'=>0,
                            'susut_cracking'=>0,
                            'status'=>0,
                            'created_by'=>Auth::user()->id,
                            'created_at'=>Carbon::now(),
                            'updated_by'=>Auth::user()->id,
                            'updated_at'=>Carbon::now()
                        ]);
                        DB::table('pre_crackings')
                        ->where('id_label',$get_id_label)
                        ->where('no_bagian',$get_no_bagian)
                        ->update(array(
                            'status'=>1,
                            'updated_by'=>Auth::user()->id,
                            'updated_at'=>Carbon::now()
                        ));
                        DB::table('histories')
                        ->insert([
                            'name_history'=>'Add Cracking',
                            'content_history'=>'Tambah Cracking - '.$get_id_label.' - '.$get_no_bagian,
                            'alert_history'=>'success',
                            'action_history'=>'check',
                            'status'=>1,
                            'created_by'=>Auth::user()->id,
                            'created_at'=>Carbon::now(),
                            'updated_by'=>Auth::user()->id,
                            'updated_at'=>Carbon::now()
                        ]);
                        if ($addCracking) {
                            return json_encode(['code'=>1,'message'=>'Tambah Cracking Berhasil: '.$request['searchbarcode']]);
                        } else {
                            return json_encode(['code'=>0,'message'=>'Tambah gagal']);
                        }
                    }
                    else {
                        return json_encode(['code'=>2,'message'=>'Data sudah ada di kolom tabel atau di Form Lain!']);
                    }
                } else if(!$check_data) {
                    return json_encode(['code'=>0,'message'=>'Data tidak cocok dengan Form Label yang dipilih!']);
                }
            } else {
                return json_encode(['code'=>0,'message'=>'Data belum mengisi Pre Cracking!']);
            }
        } else {
            return redirect()->back()->with('danger','Akses tidak diijinkan!');
        }
    } */

    public function save(Request $request, $id, $sid, $tid, $fid)
    {
        if ($request->ajax()) {
            $pluck_label = DB::table('labels')->where('labels.id', $sid)->pluck('labels.label')->first();
            $crackings_data = DB::table('crackings')
                ->where('id_production', $id)
                ->where('id_label', $sid)
                ->where('no_bagian', $tid)
                ->where('id', $fid)
                ->first();
            if (!$crackings_data) {
                return json_encode(['code' => 0, 'message' => 'Tambah data Cracking gagal']);
            } else {
                $crackings_update = DB::table('crackings')
                    ->where('id_production', $id)
                    ->where('id_label', $sid)
                    ->where('no_bagian', $tid)
                    ->where('id', $fid)
                    ->update(array(
                        'berat_bruto_tf_cracking' => $request['berat_bruto_tf'],
                        'berat_sak_tf_cracking' => $request['berat_sak_tf'],
                        'berat_bruto_cracking' => $request['berat_bruto'],
                        'berat_netto_cracking' => $request['berat_netto'],
                        'susut_cracking' => $request['berat_susut'],
                        'updated_by' => Auth::user()->id,
                        'updated_at' => Carbon::now()
                    ));
                DB::table('histories')
                    ->insert([
                        'name_history' => 'Save Cracking',
                        'content_history' => 'Simpan Cracking Berhasil - '.$pluck_label.' - '.$tid,
                        'alert_history' => 'warning',
                        'action_history' => 'edit',
                        'status' => 1,
                        'created_by' => Auth::user()->id,
                        'created_at' => Carbon::now(),
                        'updated_by' => Auth::user()->id,
                        'updated_at' => Carbon::now()
                    ]);
                if ($crackings_update) {
                    return json_encode(['code' => 1, 'message' => 'Simpan Cracking Berhasil '.$pluck_label.'-'.$tid]);
                } else {
                    return json_encode(['code' => 0, 'message' => 'Simpan gagal']);
                }
            }
        } else {
            return redirect()->back()->with('danger', 'Akses tidak diijinkan!');
        }
    }

    public function save_all(Request $request, $id, $sid)
    {
        return redirect()->route('share-line')->with('success', 'Simpan Cracking berhasil. Mohon isi data Share Line.');
    }

    public function print(Request $request, $id, $sid, $tid, $fid)
    {
        /* UNUSED */
        $pluck_label = DB::table('labels')->where('labels.id', $sid)->pluck('labels.label')->first();
        $printCracking = DB::table('crackings')
            ->join('labels', 'labels.id', 'crackings.id_label')
            ->join('raw_materials', 'raw_materials.id', 'labels.id_bahan_baku')
            ->select('crackings.*', 'raw_materials.nama_bahan_baku')
            ->where('crackings.id_label', $sid)
            ->where('crackings.no_bagian', $tid)
            ->where('crackings.id', $fid)
            ->get();
        DB::table('histories')
            ->insert([
                'name_history' => 'Print Cracking',
                'content_history' => 'Print Cracking - ' . $id . $sid . $tid . $fid,
                'alert_history' => 'success',
                'action_history' => 'plus',
                'status' => 1,
                'created_by' => Auth::user()->id,
                'created_at' => Carbon::now(),
                'updated_by' => Auth::user()->id,
                'updated_at' => Carbon::now()
            ]);
        return view('produksi/transfer-produksi/print-cracking', compact(
            'printCracking'
        ));
    }

    public function print_all(Request $request, $id, $sid, $data)
    {
        /* UNUSED */
        $pluck_label = DB::table('labels')->where('labels.id', $sid)->pluck('labels.label')->first();
        $newData = str_replace('-', ',', $data);
        $arrayData = explode(',', $newData);
        $printAllCracking = DB::table('crackings')
            ->join('labels', 'labels.id', 'crackings.id_label')
            ->join('raw_materials', 'raw_materials.id', 'labels.id_bahan_baku')
            ->select('crackings.*', 'raw_materials.nama_bahan_baku')
            ->where('crackings.id_label', $sid)
            ->whereIn('crackings.no_bagian', $arrayData)
            ->get();
        DB::table('histories')
            ->insert([
                'name_history' => 'Print Cracking',
                'content_history' => 'Print Cracking - ' . $id . $data,
                'alert_history' => 'success',
                'action_history' => 'plus',
                'status' => 1,
                'created_by' => Auth::user()->id,
                'created_at' => Carbon::now(),
                'updated_by' => Auth::user()->id,
                'updated_at' => Carbon::now()
            ]);
        return view('produksi/transfer-produksi/print-semua-cracking', compact(
            'printAllCracking'
        ));
    }

    public function destroy(Request $request, $id, $sid, $tid)
    {
        if ($request->ajax()) {
            $pluck_label = DB::table('labels')->where('labels.id', $sid)->pluck('labels.label')->first();
            $delete_cracking = DB::table('crackings')
                ->where('crackings.id_production', $id)
                ->where('crackings.id_label', $sid)
                ->where('crackings.no_bagian', $tid)
                ->delete();
            /* $delete_pre_cracking = DB::table('pre_crackings')
            ->where('pre_crackings.id_production', $id)
            ->where('pre_crackings.id_label', $sid)
            ->where('pre_crackings.no_bagian', $tid)
            ->update(array(
                'status'=>0,
                'updated_by'=>Auth::user()->id,
                'updated_at'=>Carbon::now()
            )); */
            $delete_detail_production = DB::table('production_details')
                ->where('production_details.id_production', $id)
                ->where('production_details.id_label', $sid)
                ->where('production_details.no_bagian', $tid)
                ->update(array(
                    'status' => 0,
                    'updated_by' => Auth::user()->id,
                    'updated_at' => Carbon::now()
                ));
            DB::table('histories')
                ->insert([
                    'name_history' => 'Delete Cracking',
                    'content_history' => 'Delete Cracking - '.$pluck_label.' - '.$tid,
                    'alert_history' => 'danger',
                    'action_history' => 'trash',
                    'status' => 1,
                    'created_by' => Auth::user()->id,
                    'created_at' => Carbon::now(),
                    'updated_by' => Auth::user()->id,
                    'updated_at' => Carbon::now()
                ]);
            DB::table('histories')
                ->insert([
                    'name_history' => 'Update Production Detail Cracking',
                    'content_history' => 'Update Detail Produksi - '.$pluck_label.' - '.$tid,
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
                    'name_history' => 'Update Pre Cracking',
                    'content_history' => 'Update Pre Cracking - ' . $pluck_label,
                    'alert_history' => 'success',
                    'action_history' => 'plus',
                    'status' => 1,
                    'created_by' => Auth::user()->id,
                    'created_at' => Carbon::now(),
                    'updated_by' => Auth::user()->id,
                    'updated_at' => Carbon::now()
                ]); */
            if ($delete_cracking) {
                return json_encode(['code' => 1, 'message' => 'Hapus Cracking berhasil. Cracking. : '.$pluck_label.' - '.$tid]);
            } else {
                return json_encode(['code' => 0, 'message' => 'Cracking '.$pluck_label.' - '.$tid.' gagal dihapus, mohon coba ulang.']);
            }
        } else {
            return redirect()->back()->with('danger', 'Akses tidak diijinkan!');
        }
    }

    public function destroy_all(Request $request, $id, $sid)
    {
        if ($request->ajax()) {
            $pluck_label = DB::table('labels')->where('labels.id', $sid)->pluck('labels.label')->first();
            $delete_all_cracking = DB::table('crackings')
                ->where('crackings.id_production', $id)
                ->where('crackings.id_label', $sid)
                ->delete();
            $delete_all_detail_production = DB::table('production_details')
                ->where('production_details.id_production', $id)
                ->where('production_details.id_label', $sid)
                ->update(array(
                    'status' => 0,
                    'updated_by' => Auth::user()->id,
                    'updated_at' => Carbon::now()
                ));
            /* $delete_pre_cracking = DB::table('pre_crackings')
                ->where('pre_crackings.id_production', $id)
                ->where('pre_crackings.id_label', $sid)
                ->where('pre_crackings.no_bagian', $tid)
                ->update(array(
                    'status' => 0,
                    'updated_by' => Auth::user()->id,
                    'updated_at' => Carbon::now()
                )); */
            DB::table('histories')
                ->insert([
                    'name_history' => 'Delete Cracking',
                    'content_history' => 'Delete Cracking - ' . $pluck_label,
                    'alert_history' => 'danger',
                    'action_history' => 'trash',
                    'status' => 1,
                    'created_by' => Auth::user()->id,
                    'created_at' => Carbon::now(),
                    'updated_by' => Auth::user()->id,
                    'updated_at' => Carbon::now()
                ]);
            DB::table('histories')
                ->insert([
                    'name_history' => 'Update Production Detail Cracking',
                    'content_history' => 'Update Detail Produksi - '.$pluck_label,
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
                    'name_history' => 'Update Pre Cracking',
                    'content_history' => 'Update Pre Cracking - ' . $sid,
                    'alert_history' => 'success',
                    'action_history' => 'plus',
                    'status' => 1,
                    'created_by' => Auth::user()->id,
                    'created_at' => Carbon::now(),
                    'updated_by' => Auth::user()->id,
                    'updated_at' => Carbon::now()
                ]); */
            if ($delete_all_pre_cracking) {
                return json_encode(['code' => 1, 'message' => 'Hapus Cracking berhasil. <br> Cracking. : '.$pluck_label]);
            } else {
                return json_encode(['code' => 0, 'message' => 'Cracking '.$pluck_label.' gagal dihapus, mohon coba sekali lagi.']);
            }
        } else {
            return redirect()->back()->with('danger', 'Akses tidak diijinkan!');
        }
    }
}
