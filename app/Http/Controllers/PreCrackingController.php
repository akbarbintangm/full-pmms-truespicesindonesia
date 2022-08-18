<?php

namespace App\Http\Controllers;

use App\Models\PreCracking;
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

class PreCrackingController extends Controller
{
    public function index(Request $request, $id, $sid)
    {
        $initialsName = Auth::user()->name;
        $name_array = explode(' ', trim($initialsName));
        $firstName = $name_array[0];
        $lastName = $name_array[count($name_array)-1];
        $countTotalPreCracking = DB::table('pre_crackings')
                                        ->select('pre_crackings.*')
                                        ->where('pre_crackings.id_production',$id)
                                        ->where('pre_crackings.id_label',$sid)
                                        ->count();
        $countTotalGrossWeight = DB::table('pre_crackings')
                                    ->select('pre_crackings.*')
                                    ->where('pre_crackings.id_production',$id)
                                    ->where('pre_crackings.id_label',$sid)
                                    ->pluck('pre_crackings.berat_kusam')
                                    ->sum();
        $countTotalNetWeight = DB::table('production_details')
                                    ->join('labels', 'labels.id', 'production_details.id_label')
                                    ->select('production_details.*','labels.id')
                                    ->where('production_details.id_production',$id)
                                    ->where('production_details.id_label', $sid)
                                    ->pluck('production_details.berat_bersih')
                                    ->sum();
        $countTotalSackWeight = DB::table('productions')
                                ->join('labels', 'labels.id', 'productions.id_label')
                                ->join('label_details','label_details.id_label','labels.id')
                                ->select('label_details.*','labels.*','productions.*')
                                ->where('productions.id',$id)
                                ->first();
        $dataPreCracking = DB::table('productions')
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
                                ->where('productions.id',$id)
                                ->where('productions.id_label',$sid)
                                ->first();
        if(!$dataPreCracking) {
            return redirect()->route('transfer-produksi')->with('danger','Data Incoming, Transfer, Pre-Cracking, dan Cracking belum terisi. Mohon isi data terlebih dahulu.');
        } else if(!$countTotalSackWeight) {
            return redirect()->route('label-print')->with('danger','Data Detail Incoming belum terisi.');
        } else {
            return view('produksi/pre-cracking', compact(
                'firstName',
                'lastName',
                'countTotalPreCracking',
                'countTotalSackWeight',
                'dataPreCracking',
                'countTotalGrossWeight',
                'countTotalNetWeight',
            ));
        }
    }

    public function get_all(Request $request, $id, $sid)
    {
        if ($request->ajax()) {
            $dataPreCracking = DB::table('pre_crackings')
                                ->join('users as users1','users1.id','pre_crackings.created_by')
                                ->join('productions','productions.id','pre_crackings.id_production')
                                ->join('label_details','label_details.no_bagian','pre_crackings.no_bagian')
                                ->select(
                                    'pre_crackings.id',
                                    'pre_crackings.id_label',
                                    'pre_crackings.no_bagian',
                                    'pre_crackings.berat_netto_pre_crack',
                                    'pre_crackings.berat_kusam',
                                    'pre_crackings.berat_tidak_kusam',
                                    'pre_crackings.susut_pre_crack',
                                    'pre_crackings.status',
                                    'label_details.label_detail',
                                    'label_details.label_detail_barcode',
                                    'pre_crackings.created_at',
                                    'users1.name as created_by'
                                )
                                ->where('productions.id',$id)
                                ->where('pre_crackings.id_production',$id)
                                ->where('pre_crackings.id_label',$sid)
                                ->where('label_details.id_label',$sid);
            return Datatables::of($dataPreCracking)
                    ->addIndexColumn()
                    ->addColumn('no_bagian', function($row){
                        $dataPreCracking['no_bagian'] = $row->no_bagian;
                        $dataPreCracking['id_label'] = $row->id_label;
                        return view('components.production.pre-cracking.no-bagian', $dataPreCracking);
                    })
                    ->addColumn('label_barcode', function($row){
                        $dataPreCracking['no_bagian'] = $row->no_bagian;
                        $dataPreCracking['label_detail'] = $row->label_detail;
                        return view('components.production.pre-cracking.label-barcode', $dataPreCracking);
                    })
                    ->addColumn('berat_netto_pre_crack', function($row){
                        $dataPreCracking['no_bagian'] = $row->no_bagian;
                        $dataPreCracking['berat_netto_pre_crack'] = $row->berat_netto_pre_crack;
                        return view('components.production.pre-cracking.berat-netto', $dataPreCracking);
                    })
                    ->addColumn('berat_kusam', function($row){
                        $dataPreCracking['no_bagian'] = $row->no_bagian;
                        $dataPreCracking['berat_kusam'] = $row->berat_kusam;
                        return view('components.production.pre-cracking.berat-kusam', $dataPreCracking);
                    })
                    ->addColumn('berat_tidak_kusam', function($row){
                        $dataPreCracking['no_bagian'] = $row->no_bagian;
                        $dataPreCracking['berat_tidak_kusam'] = $row->berat_tidak_kusam;
                        return view('components.production.pre-cracking.berat-tidak-kusam', $dataPreCracking);
                    })
                    ->addColumn('susut_pre_crack', function($row){
                        $dataPreCracking['no_bagian'] = $row->no_bagian;
                        $dataPreCracking['susut_pre_crack'] = $row->susut_pre_crack;
                        return view('components.production.pre-cracking.susut', $dataPreCracking);
                    })
                    ->addColumn('status', function($row){
                        $dataPreCracking['no_bagian'] = $row->no_bagian;
                        $dataPreCracking['status'] = $row->status;
                        return view('components.production.pre-cracking.status', $dataPreCracking);
                    })
                    ->addColumn('save', function($row){
                        $dataPreCracking['no_bagian'] = $row->no_bagian;
                        $dataPreCracking['berat_netto_pre_crack'] = $row->berat_netto_pre_crack;
                        $dataPreCracking['berat_kusam'] = $row->berat_kusam;
                        $dataPreCracking['berat_tidak_kusam'] = $row->berat_tidak_kusam;
                        $dataPreCracking['susut_pre_crack'] = $row->susut_pre_crack;
                        $dataPreCracking['status'] = $row->status;
                        return view('components.production.pre-cracking.button-save', $dataPreCracking);
                    })
                    ->addColumn('reset', function($row){
                        $dataPreCracking['status'] = $row->status;
                        $dataPreCracking['no_bagian'] = $row->no_bagian;
                        return view('components.production.pre-cracking.button-reset', $dataPreCracking);
                    })
                    /* ->addColumn('keterangan', function($row){
                        $dataPreCracking['created_by'] = $row->created_by;
                        $dataPreCracking['created_at'] = $row->created_at;
                        return view('components.production.pre-cracking.date', $dataPreCracking);
                    }) */
                    /* ->addColumn('action', function($row){
                        $dataPreCracking['id'] = $row->id;
                        return view('components.production.pre-cracking.button-action', $dataPreCracking);
                    }) */
                    ->rawColumns(['no_bagian','label_barcode','berat_netto_pre_crack','berat_kusam','berat_tidak_kusam','susut','save','reset'/* ,'keterangan','action' */])
                    ->escapeColumns([])
                    ->make();
        } else {
            return redirect()->back()->with('danger','Akses tidak diijinkan!');
        }
    }

    public function get_count(Request $request, $id, $sid)
    {
        if ($request->ajax()) {
            $countTotalPreCracking = DB::table('pre_crackings')
                ->select('pre_crackings.*')
                ->where('pre_crackings.id_production',$id)
                ->where('pre_crackings.id_label',$sid)
                ->count();
            if ($countTotalPreCracking) {
                return json_encode(['code'=>1,'count'=>$countTotalPreCracking]);
            } else {
                return json_encode(['code'=>0,'count'=>'0']);
            }
        } else {
            return redirect()->back()->with('danger','Akses tidak diijinkan!');
        }
    }

    public function get_net_weight(Request $request, $id, $sid)
    {
        if ($request->ajax()) {
            $countTotalNetWeight = DB::table('production_details')
                                    ->select('production_details.*')
                                    ->where('production_details.id_production',$id)
                                    ->where('production_details.id_label',$sid)
                                    ->pluck('production_details.berat_netto_tf')
                                    ->sum();
            if ($countTotalNetWeight) {
                return json_encode(['code'=>1,'net_weights'=>$countTotalNetWeight]);
            } else {
                return json_encode(['code'=>0,'net_weights'=>'0']);
            }
        } else {
            return redirect()->back()->with('danger','Akses tidak diijinkan!');
        }
    }

    public function get_gross_weight(Request $request, $id, $sid)
    {
        if ($request->ajax()) {
            $countTotalGrossWeight = DB::table('pre_crackings')
                                    ->select('pre_crackings.*')
                                    ->where('pre_crackings.id_production',$id)
                                    ->where('pre_crackings.id_label',$sid)
                                    ->pluck('pre_crackings.berat_kusam')
                                    ->sum();
            if ($countTotalGrossWeight) {
                return json_encode(['code'=>1,'gross_weights'=>$countTotalGrossWeight]);
            } else {
                return json_encode(['code'=>0,'gross_weights'=>'0']);
            }
        } else {
            return redirect()->back()->with('danger','Akses tidak diijinkan!');
        }
    }

    public function search(Request $request, $id, $sid)
    {
        if($request->ajax()) {
            $get_id_label = DB::table('production_details')
                            ->join('labels','labels.id','production_details.id_label')
                            ->join('label_details','label_details.id_label','labels.id')
                            ->select(
                                'production_details.id',
                                'labels.id',
                                'label_details.label_detail_barcode'
                            )
                            ->where('label_details.label_detail_barcode',$request['searchbarcode'])
                            ->where('production_details.id_production',$id)
                            ->where('production_details.id_label',$sid)
                            ->where('production_details.status',0)
                            ->pluck('labels.id')
                            ->first();
            $get_no_bagian = DB::table('production_details')
                            ->join('labels','labels.id','production_details.id_label')
                            ->join('label_details','label_details.id_label','labels.id')
                            ->select(
                                'production_details.*',
                                'labels.label',
                                'label_details.no_bagian',
                            )
                            ->where('label_details.label_detail_barcode',$request['searchbarcode'])
                            ->where('production_details.id_production',$id)
                            ->where('production_details.id_label',$sid)
                            ->where('production_details.status',0)
                            ->pluck('label_details.no_bagian')
                            ->first();
            $get_id_detail = DB::table('pre_crackings')
                            ->where('pre_crackings.id_production',$id)
                            ->where('pre_crackings.id_label',$sid)
                            ->where('pre_crackings.no_bagian',$get_no_bagian)
                            ->where('pre_crackings.status',0)
                            ->pluck('pre_crackings.no_bagian')
                            ->first();
            $get_berat_netto = DB::table('label_details')
                            ->select('label_details.*')
                            ->where('label_details.label_detail_barcode',$request['searchbarcode'])
                            ->where('label_details.id_label',$sid)
                            ->where('label_details.status',1)
                            ->pluck('label_details.berat_netto')
                            ->first();
            $check_data = DB::table('production_details')
                            ->join('users as users1','users1.id','production_details.created_by')
                            ->join('labels','labels.id','production_details.id_label')
                            ->join('label_details','label_details.id_label','labels.id')
                            ->select(
                                'production_details.*',
                                'labels.label',
                                'users1.name as created_by'
                            )
                            ->where('production_details.id_production',$id)
                            ->where('production_details.id_label',$sid)
                            ->where('production_details.status',0)
                            ->where('label_details.label_detail_barcode',$request['searchbarcode'])
                            ->get()
                            ->toArray();
            if(!$check_data) {
                return json_encode(['code'=>0,'message'=>'Data tidak cocok dengan Form Label yang dipilih!']);
            } else if (!$get_berat_netto) {
                return json_encode(['code'=>0,'message'=>'Data belum mengisi Detail Transfer!']);
            } else if ($check_data && $get_berat_netto) {
                if(!$get_id_detail) {
                    $addPreCracking = DB::table('pre_crackings')
                    ->insert([
                        'id_production'=>$id,
                        'id_label'=>$get_id_label,
                        'no_bagian'=>$get_no_bagian,
                        'berat_netto_pre_crack'=>$get_berat_netto,
                        'berat_kusam'=>0,
                        'berat_tidak_kusam'=>0,
                        'susut_pre_crack'=>0,
                        'status'=>0,
                        'created_by'=>Auth::user()->id,
                        'created_at'=>Carbon::now(),
                        'updated_by'=>Auth::user()->id,
                        'updated_at'=>Carbon::now()
                    ]);
                    DB::table('production_details')
                    ->where('id_label',$get_id_label)
                    ->where('no_bagian',$get_no_bagian)
                    ->update(array(
                        'status'=>1,
                        'updated_by'=>Auth::user()->id,
                        'updated_at'=>Carbon::now()
                    ));
                    DB::table('histories')
                    ->insert([
                        'name_history'=>'Add Pre Cracking',
                        'content_history'=>'Tambah Pre Cracking - '.$get_id_label.' - '.$get_no_bagian,
                        'alert_history'=>'success',
                        'action_history'=>'check',
                        'status'=>1,
                        'created_by'=>Auth::user()->id,
                        'created_at'=>Carbon::now(),
                        'updated_by'=>Auth::user()->id,
                        'updated_at'=>Carbon::now()
                    ]);
                    DB::table('histories')
                    ->insert([
                        'name_history'=>'Update Detail Transfer',
                        'content_history'=>'Update Detail Transfer - '.$get_id_label.' - '.$get_no_bagian,
                        'alert_history'=>'success',
                        'action_history'=>'plus',
                        'status'=>1,
                        'created_by'=>Auth::user()->id,
                        'created_at'=>Carbon::now(),
                        'updated_by'=>Auth::user()->id,
                        'updated_at'=>Carbon::now()
                    ]);
                    if ($addPreCracking) {
                        return json_encode(['code'=>1,'message'=>'Tambah Pre Cracking Berhasil: '.$request['searchbarcode']]);
                    } else {
                        return json_encode(['code'=>0,'message'=>'Tambah gagal']);
                    }
                }
                else {
                    return json_encode(['code'=>2,'message'=>'Data sudah ada di kolom tabel atau di Form Lain!']);
                }
            }
        } else {
            return redirect()->back()->with('danger','Akses tidak diijinkan!');
        }
    }

    public function create(Request $request)
    {
        //
    }

    public function store(Request $request)
    {
        //
    }

    public function save( Request $request, $id, $sid, $tid)
    {
        if($request->ajax()) {
            $get_label = DB::table('label_details')
                            ->select('label_details.*')
                            ->where('label_details.id_label',$sid)
                            ->where('label_details.no_bagian',$tid)
                            ->where('label_details.status',1)
                            ->pluck('label_details.label_detail')
                            ->first();
            $get_label_barcode = DB::table('label_details')
                            ->select('label_details.*')
                            ->where('label_details.id_label',$sid)
                            ->where('label_details.no_bagian',$tid)
                            ->where('label_details.status',1)
                            ->pluck('label_details.label_detail_barcode')
                            ->first();
            $get_bruto_tf = DB::table('production_details')
                            ->select('production_details.*')
                            ->where('production_details.id_production',$sid)
                            ->where('production_details.id_label',$sid)
                            ->where('production_details.no_bagian',$tid)
                            ->where('production_details.status',1)
                            ->pluck('production_details.berat_bruto_tf')
                            ->first();
            $get_sak_tf = DB::table('production_details')
                            ->select('production_details.*')
                            ->where('production_details.id_production',$sid)
                            ->where('production_details.id_label',$sid)
                            ->where('production_details.no_bagian',$tid)
                            ->where('production_details.status',1)
                            ->pluck('production_details.berat_sak_tf')
                            ->first();
            $pre_crackings_data = DB::table('pre_crackings')
                                    ->where('id_production',$id)
                                    ->where('id_label',$sid)
                                    ->where('no_bagian',$tid)
                                    ->first();
            $crackings_data = DB::table('crackings')
                                    ->where('id_production',$id)
                                    ->where('id_label',$sid)
                                    ->where('no_bagian',$tid)
                                    ->first();
            if(!$pre_crackings_data) {
                return json_encode(['code'=>0,'message'=>'Tambah gagal']);
            }
            else {
                $pre_crackings_update = DB::table('pre_crackings')
                ->where('id_production',$id)
                ->where('id_label',$sid)
                ->where('no_bagian',$tid)
                ->update(array(
                    'berat_netto_pre_crack'=>$request['berat_netto'],
                    'berat_kusam'=>$request['berat_kusam'],
                    'berat_tidak_kusam'=>$request['berat_tidak_kusam'],
                    'susut_pre_crack'=>$request['susut'],
                    'status'=>1,
                    'updated_by'=>Auth::user()->id,
                    'updated_at'=>Carbon::now()
                ));
                DB::table('histories')
                ->insert([
                    'name_history'=>'Save Pre Cracking',
                    'content_history'=>'Simpan Pre Cracking - '.$sid.' - '.$tid,
                    'alert_history'=>'success',
                    'action_history'=>'check',
                    'status'=>1,
                    'created_by'=>Auth::user()->id,
                    'created_at'=>Carbon::now(),
                    'updated_by'=>Auth::user()->id,
                    'updated_at'=>Carbon::now()
                ]);
                if ($pre_crackings_update) {
                    if (!$crackings_data) {
                        $label_new_net = $get_label.'/0';
                        $label_barcode_new_net = $get_label_barcode.'0';
                        $label_new_gross = $get_label.'/1';
                        $label_barcode_new_gross = $get_label_barcode.'1';
                        $add_cracking_net = DB::table('crackings')
                        ->insert([
                            'id_production'=>$id,
                            'id_label'=>$sid,
                            'no_bagian'=>$tid,
                            'berat_kusam_cracking'=>0,
                            'berat_tidak_kusam_cracking'=>$request['berat_tidak_kusam'],
                            'berat_bruto_tf_cracking'=>$get_bruto_tf,
                            'berat_sak_tf_cracking'=>$get_sak_tf,
                            'berat_bruto_cracking'=>0,
                            'berat_netto_cracking'=>0,
                            'berat_bersih_cracking'=>0,
                            'susut_cracking'=>0,
                            'label_cracking'=>$label_new_net,
                            'label_cracking_barcode'=>$label_barcode_new_net,
                            'status'=>0,
                            'created_by'=>Auth::user()->id,
                            'created_at'=>Carbon::now(),
                            'updated_by'=>Auth::user()->id,
                            'updated_at'=>Carbon::now()
                        ]);
                        $add_cracking_gross = DB::table('crackings')
                        ->insert([
                            'id_production'=>$id,
                            'id_label'=>$sid,
                            'no_bagian'=>$tid,
                            'berat_kusam_cracking'=>$request['berat_kusam'],
                            'berat_tidak_kusam_cracking'=>0,
                            'berat_bruto_tf_cracking'=>$get_bruto_tf,
                            'berat_sak_tf_cracking'=>$get_sak_tf,
                            'berat_bruto_cracking'=>0,
                            'berat_netto_cracking'=>0,
                            'berat_bersih_cracking'=>0,
                            'susut_cracking'=>0,
                            'label_cracking'=>$label_new_gross,
                            'label_cracking_barcode'=>$label_barcode_new_gross,
                            'status'=>0,
                            'created_by'=>Auth::user()->id,
                            'created_at'=>Carbon::now(),
                            'updated_by'=>Auth::user()->id,
                            'updated_at'=>Carbon::now()
                        ]);
                        DB::table('histories')
                        ->insert([
                            'name_history'=>'Save Cracking',
                            'content_history'=>'Simpan Cracking Tidak Kusam - '.$sid.' - '.$tid,
                            'alert_history'=>'success',
                            'action_history'=>'check',
                            'status'=>1,
                            'created_by'=>Auth::user()->id,
                            'created_at'=>Carbon::now(),
                            'updated_by'=>Auth::user()->id,
                            'updated_at'=>Carbon::now()
                        ]);
                        DB::table('histories')
                        ->insert([
                            'name_history'=>'Save Cracking',
                            'content_history'=>'Simpan Cracking Kusam - '.$sid.' - '.$tid,
                            'alert_history'=>'success',
                            'action_history'=>'check',
                            'status'=>1,
                            'created_by'=>Auth::user()->id,
                            'created_at'=>Carbon::now(),
                            'updated_by'=>Auth::user()->id,
                            'updated_at'=>Carbon::now()
                        ]);
                        if($add_cracking_net && $add_cracking_gross) {
                            return json_encode(['code'=>1,'message'=>'Simpan Pre Cracking Berhasil, serta ditambahkan ke Cracking.']);
                        } else {
                            return json_encode(['code'=>0,'message'=>'Simpan gagal, serta gagal ditambahkan ke Cracking.']);
                        }
                    } else {
                        $delete_cracking = DB::table('crackings')
                        ->where('id_production',$id)
                        ->where('id_label',$sid)
                        ->where('no_bagian',$tid)
                        ->delete();
                        $label_new_net = $get_label.'/0';
                        $label_barcode_new_net = $get_label_barcode.'0';
                        $label_new_gross = $get_label.'/1';
                        $label_barcode_new_gross = $get_label_barcode.'1';
                        $add_cracking_net = DB::table('crackings')
                        ->insert([
                            'id_production'=>$id,
                            'id_label'=>$sid,
                            'no_bagian'=>$tid,
                            'berat_kusam_cracking'=>0,
                            'berat_tidak_kusam_cracking'=>$request['berat_tidak_kusam'],
                            'berat_bruto_tf_cracking'=>$get_bruto_tf,
                            'berat_sak_tf_cracking'=>$get_sak_tf,
                            'berat_bruto_cracking'=>0,
                            'berat_netto_cracking'=>0,
                            'berat_bersih_cracking'=>0,
                            'susut_cracking'=>0,
                            'label_cracking'=>$label_new_net,
                            'label_cracking_barcode'=>$label_barcode_new_net,
                            'status'=>0,
                            'created_by'=>Auth::user()->id,
                            'created_at'=>Carbon::now(),
                            'updated_by'=>Auth::user()->id,
                            'updated_at'=>Carbon::now()
                        ]);
                        $add_cracking_gross = DB::table('crackings')
                        ->insert([
                            'id_production'=>$id,
                            'id_label'=>$sid,
                            'no_bagian'=>$tid,
                            'berat_kusam_cracking'=>$request['berat_kusam'],
                            'berat_tidak_kusam_cracking'=>0,
                            'berat_bruto_tf_cracking'=>$get_bruto_tf,
                            'berat_sak_tf_cracking'=>$get_sak_tf,
                            'berat_bruto_cracking'=>0,
                            'berat_netto_cracking'=>0,
                            'berat_bersih_cracking'=>0,
                            'susut_cracking'=>0,
                            'label_cracking'=>$label_new_gross,
                            'label_cracking_barcode'=>$label_barcode_new_gross,
                            'status'=>0,
                            'created_by'=>Auth::user()->id,
                            'created_at'=>Carbon::now(),
                            'updated_by'=>Auth::user()->id,
                            'updated_at'=>Carbon::now()
                        ]);
                        DB::table('histories')
                        ->insert([
                            'name_history'=>'Save Cracking',
                            'content_history'=>'Simpan Cracking Tidak Kusam - '.$sid.' - '.$tid,
                            'alert_history'=>'success',
                            'action_history'=>'check',
                            'status'=>1,
                            'created_by'=>Auth::user()->id,
                            'created_at'=>Carbon::now(),
                            'updated_by'=>Auth::user()->id,
                            'updated_at'=>Carbon::now()
                        ]);
                        DB::table('histories')
                        ->insert([
                            'name_history'=>'Save Cracking',
                            'content_history'=>'Simpan Cracking Kusam - '.$sid.' - '.$tid,
                            'alert_history'=>'success',
                            'action_history'=>'check',
                            'status'=>1,
                            'created_by'=>Auth::user()->id,
                            'created_at'=>Carbon::now(),
                            'updated_by'=>Auth::user()->id,
                            'updated_at'=>Carbon::now()
                        ]);
                        if($add_cracking_net && $add_cracking_gross) {
                            return json_encode(['code'=>1,'message'=>'Simpan Pre Cracking Berhasil, serta ditambahkan ke Cracking.']);
                        } else {
                            return json_encode(['code'=>0,'message'=>'Simpan gagal, serta gagal ditambahkan ke Cracking.']);
                        }
                    }
                } else {
                    return json_encode(['code'=>0,'message'=>'Simpan gagal']);
                }
            }
        } else {
            return redirect()->back()->with('danger','Akses tidak diijinkan!');
        }
    }

    public function save_all( Request $request, $id, $sid)
    {
        return redirect()->route('mesin-cracking', ['id'=>$id, 'sid'=>$sid])->with('success', 'Simpan Pre Cracking berhasil. Mohon isi data Cracking.');
    }

    public function show()
    {
        //
    }

    public function edit()
    {
        //
    }

    public function update(Request $request)
    {
        //
    }

    public function print( Request $request, $id, $sid, $tid)
    {
        $printCracking = DB::table('crackings')
            ->join('labels', 'labels.id', 'crackings.id_label')
            ->join('raw_materials', 'raw_materials.id', 'labels.id_bahan_baku')
            ->select('crackings.*','raw_materials.nama_bahan_baku')
            ->where('crackings.id_label', $sid)
            ->where('crackings.no_bagian', $tid)
            ->get();
        DB::table('histories')
            ->insert([
                'name_history'=>'Print Cracking',
                'content_history'=>'Print Cracking - '.$id.$sid.$tid,
                'alert_history'=>'success',
                'action_history'=>'plus',
                'status'=>1,
                'created_by'=>Auth::user()->id,
                'created_at'=>Carbon::now(),
                'updated_by'=>Auth::user()->id,
                'updated_at'=>Carbon::now()
            ]);
        return view('produksi/print-cracking', compact(
                'printCracking'
            ))/* ->with('success', 'Label berhasil di Print.') */;
    }

    public function print_all( Request $request, $id, $sid, $data)
    {
        $newData = str_replace('-',',',$data);
        $arrayData = explode(',',$newData);
        $printAllCracking = DB::table('crackings')
            ->join('labels', 'labels.id', 'crackings.id_label')
            ->join('raw_materials', 'raw_materials.id', 'labels.id_bahan_baku')
            ->select('crackings.*','raw_materials.nama_bahan_baku')
            ->where('crackings.id_label', $sid)
            ->whereIn('crackings.no_bagian', $arrayData)
            ->get();
        DB::table('histories')
            ->insert([
                'name_history'=>'Print Cracking',
                'content_history'=>'Print Cracking - '.$id.$data,
                'alert_history'=>'success',
                'action_history'=>'plus',
                'status'=>1,
                'created_by'=>Auth::user()->id,
                'created_at'=>Carbon::now(),
                'updated_by'=>Auth::user()->id,
                'updated_at'=>Carbon::now()
            ]);
        return view('label/print-semua-cracking', compact(
                'printAllCracking'
            ));
    }

    public function destroy( Request $request, $id, $sid, $tid)
    {
        if($request->ajax()) {
            $delete_pre_cracking = DB::table('pre_crackings')
            ->where('pre_crackings.id_production', $id)
            ->where('pre_crackings.id_label', $sid)
            ->where('pre_crackings.no_bagian', $tid)
            ->delete();
            $nonactive_pre_cracking = DB::table('production_details')
            ->where('production_details.id_production', $id)
            ->where('production_details.id_label', $sid)
            ->where('production_details.no_bagian', $tid)
            ->update(array(
                'status'=>0,
                'updated_by'=>Auth::user()->id,
                'updated_at'=>Carbon::now()
            ));
            DB::table('histories')
            ->insert([
                'name_history'=>'Delete Pre Cracking',
                'content_history'=>'Delete Pre Cracking - '.$sid.$tid,
                'alert_history'=>'success',
                'action_history'=>'plus',
                'status'=>1,
                'created_by'=>Auth::user()->id,
                'created_at'=>Carbon::now(),
                'updated_by'=>Auth::user()->id,
                'updated_at'=>Carbon::now()
            ]);
            DB::table('histories')
            ->insert([
                'name_history'=>'Update Detail Transfer',
                'content_history'=>'Update Detail Transfer - '.$sid.$tid,
                'alert_history'=>'success',
                'action_history'=>'plus',
                'status'=>1,
                'created_by'=>Auth::user()->id,
                'created_at'=>Carbon::now(),
                'updated_by'=>Auth::user()->id,
                'updated_at'=>Carbon::now()
            ]);
            if ($delete_pre_cracking) {
                return json_encode(['code'=>1,'message'=>'Hapus Pre Cracking berhasil. <br> Pre Cracking. : '.$id]);
            } else {
                return json_encode(['code'=>0,'message'=>'Pre Cracking gagal dihapus, mohon coba sekali lagi.']);
            }
        } else {
            return redirect()->back()->with('danger','Akses tidak diijinkan!');
        }
    }

    public function destroy_all( Request $request, $id, $sid)
    {
        if($request->ajax()) {
            $delete_all_pre_cracking = DB::table('pre_crackings')
            ->where('pre_crackings.id_production', $id)
            ->where('pre_crackings.id_label', $sid)
            ->delete();
            $nonactive_all_pre_cracking = DB::table('production_details')
            ->where('production_details.id_production', $id)
            ->where('production_details.id_label', $sid)
            ->update(array(
                'status'=>0,
                'updated_by'=>Auth::user()->id,
                'updated_at'=>Carbon::now()
            ));
            DB::table('histories')
            ->insert([
                'name_history'=>'Delete Pre Cracking',
                'content_history'=>'Delete Pre Cracking - '.$sid,
                'alert_history'=>'success',
                'action_history'=>'plus',
                'status'=>1,
                'created_by'=>Auth::user()->id,
                'created_at'=>Carbon::now(),
                'updated_by'=>Auth::user()->id,
                'updated_at'=>Carbon::now()
            ]);
            DB::table('histories')
            ->insert([
                'name_history'=>'Update Detail Transfer',
                'content_history'=>'Update Detail Transfer - '.$sid,
                'alert_history'=>'success',
                'action_history'=>'plus',
                'status'=>1,
                'created_by'=>Auth::user()->id,
                'created_at'=>Carbon::now(),
                'updated_by'=>Auth::user()->id,
                'updated_at'=>Carbon::now()
            ]);
            if ($delete_all_pre_cracking) {
                return json_encode(['code'=>1,'message'=>'Hapus Pre Cracking berhasil. <br> Pre Cracking. : '.$id]);
            } else {
                return json_encode(['code'=>0,'message'=>'Pre Cracking gagal dihapus, mohon coba sekali lagi.']);
            }
        } else {
            return redirect()->back()->with('danger','Akses tidak diijinkan!');
        }
    }
}
