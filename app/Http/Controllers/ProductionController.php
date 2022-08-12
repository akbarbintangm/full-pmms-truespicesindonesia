<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdateUserRequest;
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

class ProductionController extends Controller
{
    public function index()
    {
        //
    }

    public function share_line()
    {
        $initialsName = Auth::user()->name;
        $name_array = explode(' ',trim($initialsName));
        $firstName = $name_array[0];
        $lastName = $name_array[count($name_array)-1];
        return view('produksi/share-line', compact(
            'firstName',
            'lastName'
        ));
    }

    public function wip_production()
    {
        $initialsName = Auth::user()->name;
        $name_array = explode(' ',trim($initialsName));
        $firstName = $name_array[0];
        $lastName = $name_array[count($name_array)-1];
        return view('produksi/wip-produksi', compact(
            'firstName',
            'lastName'
        ));
    }

    public function report_production()
    {
        $initialsName = Auth::user()->name;
        $name_array = explode(' ',trim($initialsName));
        $firstName = $name_array[0];
        $lastName = $name_array[count($name_array)-1];
        return view('produksi/report-harian-produksi', compact(
            'firstName',
            'lastName'
        ));
    }

    public function report_detail_production()
    {
        $initialsName = Auth::user()->name;
        $name_array = explode(' ',trim($initialsName));
        $firstName = $name_array[0];
        $lastName = $name_array[count($name_array)-1];
        return view('produksi/report-detail-produksi', compact(
            'firstName',
            'lastName'
        ));
    }

    public function detail_line()
    {
        $initialsName = Auth::user()->name;
        $name_array = explode(' ',trim($initialsName));
        $firstName = $name_array[0];
        $lastName = $name_array[count($name_array)-1];
        return view('produksi/detail-line', compact(
            'firstName',
            'lastName'
        ));
    }

    public function detail_production()
    {
        $initialsName = Auth::user()->name;
        $name_array = explode(' ',trim($initialsName));
        $firstName = $name_array[0];
        $lastName = $name_array[count($name_array)-1];
        return view('produksi/detail-produksi', compact(
            'firstName',
            'lastName'
        ));
    }

    public function trf_production()
    {
        $initialsName = Auth::user()->name;
        $name_array = explode(' ',trim($initialsName));
        $firstName = $name_array[0];
        $lastName = $name_array[count($name_array)-1];
        $countTotalProductions = DB::table('productions')->count();
        $allProductions = DB::table('productions')
                    ->join('users as users1','users1.id','productions.created_by')
                    ->join('labels','labels.id','productions.id_label')
                    /* ->join('label_details','label_details.id_label','labels.id') */
                    ->select('productions.*','labels.label as labels',/* 'label_details.*', */'users1.name as created_by')
                    ->get();
        $listLabels1 = DB::table('labels')->get();
        $listLabels2 = DB::table('labels')->get();
        return view('produksi/transfer-produksi', compact(
            'firstName',
            'lastName',
            'countTotalProductions',
            'allProductions',
            'listLabels1',
            'listLabels2'
        ));
    }

    public function get_count_trf_production(Request $request) {
        if ($request->ajax()) {
            $countTotalProductions = DB::table('productions')->count();
            if ($countTotalProductions) {
                return json_encode(['code'=>1,'count'=>$countTotalProductions]);
            } else {
                return json_encode(['code'=>0,'count'=>'0']);
            }
        }
    }

    public function get_all_trf_production(Request $request) {
        if ($request->ajax()) {
            $dataTransferProduction = DB::table('productions')
                    ->join('users as users1','users1.id','productions.created_by')
                    ->join('labels','labels.id','productions.id_label')
                    ->select(
                        'productions.id',
                        'productions.id_label',
                        'productions.tanggal_permintaan',
                        'labels.label as labels',
                        'productions.shift',
                        'productions.jumlah_permintaan',
                        'productions.created_at',
                        'users1.name as created_by'
                    );
            return Datatables::of($dataTransferProduction)
                    ->addIndexColumn()
                    ->addColumn('tanggal_permintaan', function($row){
                        $dataTransferProduction['tanggal_permintaan'] = $row->tanggal_permintaan;
                        return view('components.production.transfer-production.tanggal-permintaan', $dataTransferProduction);
                    })
                    ->addColumn('label', function($row){
                        $dataTransferProduction['labels'] = $row->labels;
                        return view('components.production.transfer-production.label', $dataTransferProduction);
                    })
                    ->addColumn('shift', function($row){
                        $dataTransferProduction['shift'] = $row->shift;
                        return view('components.production.transfer-production.shift', $dataTransferProduction);
                    })
                    ->addColumn('jumlah_permintaan', function($row){
                        $dataTransferProduction['jumlah_permintaan'] = $row->jumlah_permintaan;
                        return view('components.production.transfer-production.jumlah-permintaan', $dataTransferProduction);
                    })
                    ->addColumn('keterangan', function($row){
                        $dataTransferProduction['created_by'] = $row->created_by;
                        $dataTransferProduction['created_at'] = $row->created_at;
                        return view('components.production.transfer-production.date', $dataTransferProduction);
                    })
                    ->addColumn('action', function($row){
                        $dataTransferProduction['id'] = $row->id;
                        $dataTransferProduction['id_label'] = $row->id_label;
                        $dataTransferProduction['tanggal_permintaan'] = $row->tanggal_permintaan;
                        $dataTransferProduction['labels'] = $row->labels;
                        $dataTransferProduction['shift'] = $row->shift;
                        $dataTransferProduction['jumlah_permintaan'] = $row->jumlah_permintaan;
                        return view('components.production.transfer-production.button-action', $dataTransferProduction);
                    })
                    ->rawColumns(['label','berat_estimasi','keterangan','action'])
                    ->escapeColumns([])
                    ->make();
        }
    }

    public function create_trf_production(Request $request)
    {
        /* $validated = $request->validate([
            'tanggal_permintaan' => 'required',
            'label' => 'required',
            'shift' => 'required',
            'jumlah_permintaan' => 'required',
        ],[
            'tanggal_permintaan' => 'This Field is Required',
            'label' => 'This Field is Required',
            'shift' => 'This Field is Required',
            'jumlah_permintaan' => 'This Field is Required',
        ]); */
        if ($request->ajax()) {
            $addTransferProduction = DB::table('productions')
                ->insert([
                    'tanggal_permintaan' => $request['tanggal_permintaan'],
                    'id_label' => $request['label'],
                    'shift' => $request['shift'],
                    'jumlah_permintaan' => $request['jumlah_permintaan'],
                    'created_by' => Auth::user()->id,
                    'created_at' => Carbon::now(),
                    'updated_by' => Auth::user()->id,
                    'updated_at' => Carbon::now()
                ]);
            DB::table('histories')
                ->insert([
                    'name_history'=>'Add Transfer Production',
                    'content_history'=>'Tambah Transfer Produksi Berhasil',
                    'alert_history'=>'success',
                    'action_history'=>'plus',
                    'created_by'=>Auth::user()->id,
                    'created_at'=>Carbon::now(),
                    'updated_by'=>Auth::user()->id,
                    'updated_at'=>Carbon::now()
                ]);
            if($addTransferProduction) {
                return json_encode(['code'=>1,'message'=>'Transfer Produksi berhasil dibuat']);
            } else {
                return json_encode(['code'=>0,'message'=>'Transfer Produksi gagal dibuat, mohon coba lagi.']);
            }
        }
    }

    public function update_trf_production(Request $request, $id)
    {
        /* $validated = $request->validate([
            'tanggal_permintaan' => 'required',
            'label' => 'required',
            'shift' => 'required',
            'jumlah_permintaan' => 'required',
        ],[
            'tanggal_permintaan' => 'This Field is Required',
            'label' => 'This Field is Required',
            'shift' => 'This Field is Required',
            'jumlah_permintaan' => 'This Field is Required',
        ]); */
        if ($request->ajax()) {
            $editTransferProduction = DB::table('productions')
                ->where('id', $id)
                ->orWhere('id',$request['id'])
                ->update(array(
                    'tanggal_permintaan' => $request['tanggal_permintaan'],
                    'id_label' => $request['label'],
                    'shift' => $request['shift'],
                    'jumlah_permintaan' => $request['jumlah_permintaan'],
                    'created_by' => Auth::user()->id,
                    'created_at' => Carbon::now(),
                    'updated_by' => Auth::user()->id,
                    'updated_at' => Carbon::now()
                ));
            DB::table('histories')
                ->insert([
                    'name_history'=>'Update Transfer Production',
                    'content_history'=>'Edit Transfer Produksi Berhasil',
                    'alert_history'=>'success',
                    'action_history'=>'plus',
                    'created_by'=>Auth::user()->id,
                    'created_at'=>Carbon::now(),
                    'updated_by'=>Auth::user()->id,
                    'updated_at'=>Carbon::now()
                ]);
            if($editTransferProduction) {
                return json_encode(['code'=>1,'message'=>'Transfer Produksi berhasil update']);
            } else {
                return json_encode(['code'=>0,'message'=>'Transfer Produksi gagal update, mohon coba lagi.']);
            }
        }
    }

    public function delete_trf_production(Request $request, $id)
    {
        if ($request->ajax()) {
            $pluckId = DB::table('productions')->where('id',$id)->pluck('tanggal_permintaan');
            $newDataId = str_replace(array('[','"',']'), '', $pluckId[0]);
            $deleteTransferProduction = DB::table('productions')
                ->where('productions.id', $id)
                ->delete();
            DB::table('production_details')
                ->where('production_details.id_production', $id)
                ->delete();
            DB::table('histories')
                ->insert([
                    'name_history'=>'Delete Transfer Production',
                    'content_history'=>'Hapus Transfer Produksi Berhasil - '.$newDataId,
                    'alert_history'=>'success',
                    'action_history'=>'plus',
                    'created_by'=>Auth::user()->id,
                    'created_at'=>Carbon::now(),
                    'updated_by'=>Auth::user()->id,
                    'updated_at'=>Carbon::now()
                ]);
            if($deleteTransferProduction) {
                return json_encode(['code'=>1,'message'=>'Transfer Produksi berhasil dihapus']);
            } else {
                return json_encode(['code'=>0,'message'=>'Transfer Produksi gagal dihapus, mohon coba lagi.']);
            }
        }
    }

    public function detail_trf_production(Request $request, $id, $sid)
    {
        $initialsName = Auth::user()->name;
        $name_array = explode(' ',trim($initialsName));
        $firstName = $name_array[0];
        $lastName = $name_array[count($name_array)-1];
        $countTotalDetailProduction = DB::table('production_details')
                                        ->select('production_details.*')
                                        ->where('production_details.id_production',$id)
                                        ->where('production_details.id_label',$sid)
                                        ->count();
        $countTotalSackWeight = DB::table('productions')
                                ->join('labels', 'labels.id', 'productions.id_label')
                                ->join('label_details','label_details.id_label','labels.id')
                                ->select('label_details.*','labels.*','productions.*')
                                ->where('productions.id',$id)
                                ->first();
        $dataDetailProductions = DB::table('productions')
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
        $allDetailProductions = DB::table('production_details')
                                ->join('users as users1','users1.id','production_details.created_by')
                                ->join('productions','productions.id','production_details.id_production')
                                ->join('label_details','label_details.no_bagian','production_details.no_bagian')
                                ->select(
                                    'production_details.*',
                                    'label_details.berat_bruto',
                                    'label_details.berat_sak',
                                    'label_details.berat_netto',
                                    'label_details.label_detail',
                                    'label_details.label_detail_barcode',
                                    'users1.name as created_by'
                                )
                                ->where('productions.id',$id)
                                ->where('production_details.id_production',$id)
                                ->where('production_details.id_label',$sid)
                                ->where('label_details.id_label',$sid)
                                ->get();
        if(!$countTotalSackWeight) {
            return back()->with('danger','Data Detail Incoming belum terisi.');
        }
        else {
                return view('produksi/detail-transfer-produksi', compact(
                'firstName',
                'lastName',
                'countTotalDetailProduction',
                'countTotalSackWeight',
                'dataDetailProductions',
                'allDetailProductions'
            ));
        }
    }

    public function get_count_dtl_trf_production(Request $request, $id, $sid) {
        if ($request->ajax()) {
            $countTotalDetailProduction = DB::table('production_details')
                ->select('production_details.*')
                ->where('production_details.id_production',$id)
                ->where('production_details.id_label',$sid)
                ->count();
            if ($countTotalDetailProduction) {
                return json_encode(['code'=>1,'count'=>$countTotalDetailProduction]);
            } else {
                return json_encode(['code'=>0,'count'=>'0']);
            }
        }
    }

    public function get_all_dtl_trf_production(Request $request, $id, $sid) {
        if ($request->ajax()) {
            $dataDetailTransferProductions = DB::table('production_details')
                                ->join('users as users1','users1.id','production_details.created_by')
                                ->join('productions','productions.id','production_details.id_production')
                                ->join('label_details','label_details.no_bagian','production_details.no_bagian')
                                ->select(
                                    'production_details.id',
                                    'production_details.id_label',
                                    'production_details.no_bagian',
                                    'production_details.berat_bruto_tf',
                                    'production_details.berat_sak_tf',
                                    'production_details.berat_netto_tf',
                                    'production_details.berat_bersih',
                                    'production_details.susut',
                                    'production_details.status',
                                    'label_details.label_detail',
                                    'label_details.label_detail_barcode',
                                    'production_details.created_at',
                                    'users1.name as created_by'
                                )
                                ->where('productions.id',$id)
                                ->where('production_details.id_production',$id)
                                ->where('production_details.id_label',$sid)
                                ->where('label_details.id_label',$sid);
            return Datatables::of($dataDetailTransferProductions)
                    ->addIndexColumn()
                    ->addColumn('no_bagian', function($row){
                        $dataDetailTransferProductions['no_bagian'] = $row->no_bagian;
                        $dataDetailTransferProductions['id_label'] = $row->id_label;
                        return view('components.production.transfer-production.detail.no-bagian', $dataDetailTransferProductions);
                    })
                    ->addColumn('label_barcode', function($row){
                        $dataDetailTransferProductions['no_bagian'] = $row->no_bagian;
                        $dataDetailTransferProductions['label_detail'] = $row->label_detail;
                        return view('components.production.transfer-production.detail.label-barcode', $dataDetailTransferProductions);
                    })
                    ->addColumn('berat_bruto', function($row){
                        $dataDetailTransferProductions['no_bagian'] = $row->no_bagian;
                        $dataDetailTransferProductions['berat_bruto_tf'] = $row->berat_bruto_tf;
                        return view('components.production.transfer-production.detail.berat-bruto', $dataDetailTransferProductions);
                    })
                    ->addColumn('berat_sak', function($row){
                        $dataDetailTransferProductions['no_bagian'] = $row->no_bagian;
                        $dataDetailTransferProductions['berat_sak_tf'] = $row->berat_sak_tf;
                        return view('components.production.transfer-production.detail.berat-sak', $dataDetailTransferProductions);
                    })
                    ->addColumn('berat_netto', function($row){
                        $dataDetailTransferProductions['no_bagian'] = $row->no_bagian;
                        $dataDetailTransferProductions['berat_netto_tf'] = $row->berat_netto_tf;
                        return view('components.production.transfer-production.detail.berat-netto', $dataDetailTransferProductions);
                    })
                    ->addColumn('berat_bersih', function($row){
                        $dataDetailTransferProductions['no_bagian'] = $row->no_bagian;
                        $dataDetailTransferProductions['berat_bersih'] = $row->berat_bersih;
                        return view('components.production.transfer-production.detail.berat-bersih', $dataDetailTransferProductions);
                    })
                    ->addColumn('susut', function($row){
                        $dataDetailTransferProductions['no_bagian'] = $row->no_bagian;
                        $dataDetailTransferProductions['susut'] = $row->susut;
                        return view('components.production.transfer-production.detail.susut', $dataDetailTransferProductions);
                    })
                    ->addColumn('save', function($row){
                        $dataDetailTransferProductions['no_bagian'] = $row->no_bagian;
                        $dataDetailTransferProductions['berat_bruto_tf'] = $row->berat_bruto_tf;
                        $dataDetailTransferProductions['berat_sak_tf'] = $row->berat_sak_tf;
                        $dataDetailTransferProductions['berat_netto_tf'] = $row->berat_netto_tf;
                        $dataDetailTransferProductions['berat_bersih'] = $row->berat_bersih;
                        $dataDetailTransferProductions['susut'] = $row->susut;
                        return view('components.production.transfer-production.detail.button-save', $dataDetailTransferProductions);
                    })
                    ->addColumn('reset', function($row){
                        $dataDetailTransferProductions['status'] = $row->status;
                        $dataDetailTransferProductions['no_bagian'] = $row->no_bagian;
                        return view('components.production.transfer-production.detail.button-reset', $dataDetailTransferProductions);
                    })
                    /* ->addColumn('keterangan', function($row){
                        $dataDetailTransferProductions['created_by'] = $row->created_by;
                        $dataDetailTransferProductions['created_at'] = $row->created_at;
                        return view('components.production.transfer-production.detail.date', $dataDetailTransferProductions);
                    }) */
                    /* ->addColumn('action', function($row){
                        $dataDetailTransferProductions['id'] = $row->id;
                        return view('components.production.transfer-production.detail.button-action', $dataDetailTransferProductions);
                    }) */
                    ->rawColumns(['no_bagian','label_barcode','berat_bruto','berat_sak','berat_netto','berat_bersih','susut','save','reset'/* ,'keterangan','action' */])
                    ->escapeColumns([])
                    ->make();
        }
    }

    public function search_data_label(Request $request, $id)
    {
        if($request->ajax()) {
            $get_id_label = DB::table('productions')
                            ->join('labels','labels.id','productions.id_label')
                            ->join('label_details','label_details.id_label','labels.id')
                            ->select(
                                'productions.id',
                                'labels.id',
                                'label_details.label_detail_barcode'
                            )
                            ->where('label_details.label_detail_barcode',$request['searchbarcode'])
                            ->where('productions.id',$id)
                            ->pluck('labels.id')
                            ->first();
            $get_no_bagian = DB::table('productions')
                            ->join('labels','labels.id','productions.id_label')
                            ->join('label_details','label_details.id_label','labels.id')
                            ->select(
                                'productions.*',
                                'labels.label',
                                'label_details.no_bagian',
                            )
                            ->where('label_details.label_detail_barcode',$request['searchbarcode'])
                            ->where('productions.id',$id)
                            ->pluck('label_details.no_bagian')
                            ->first();
            $get_id_detail = DB::table('production_details')
                            ->where('production_details.no_bagian',$get_no_bagian)
                            ->pluck('production_details.no_bagian')
                            ->first();
            $get_berat_sak = DB::table('label_details')
                            ->select('label_details.*')
                            ->where('label_details.label_detail_barcode',$request['searchbarcode'])
                            ->pluck('label_details.berat_sak')
                            ->first();
            $get_berat_netto = DB::table('label_details')
                            ->select('label_details.*')
                            ->where('label_details.label_detail_barcode',$request['searchbarcode'])
                            ->pluck('label_details.berat_netto')
                            ->first();
            $output = '';
            $check_data = DB::table('productions')
                            ->join('users as users1','users1.id','productions.created_by')
                            ->join('labels','labels.id','productions.id_label')
                            ->join('label_details','label_details.id_label','labels.id')
                            ->select(
                                'productions.*',
                                'labels.label',
                                'users1.name as created_by'
                            )
                            ->where('label_details.label_detail_barcode',$request['searchbarcode'])
                            ->where('productions.id',$id)
                            ->get()
                            ->toArray();
            if(!$check_data) {
                return json_encode(['code'=>0,'message'=>'Data tidak cocok dengan Form Label yang dipilih!']);
            }
            else if ($check_data) {
                if(!$get_id_detail) {
                    $addTransferDetail = DB::table('production_details')
                    ->insert([
                        'id_production'=>$id,
                        'id_label'=>$get_id_label,
                        'no_bagian'=>$get_no_bagian,
                        'berat_bruto_tf'=>0,
                        'berat_sak_tf'=>$get_berat_sak,
                        'berat_netto_tf'=>$get_berat_netto,
                        'berat_bersih'=>0,
                        'susut'=>0,
                        'status'=>0,
                        'created_by'=>Auth::user()->id,
                        'created_at'=>Carbon::now(),
                        'updated_by'=>Auth::user()->id,
                        'updated_at'=>Carbon::now()
                    ]);
                    DB::table('label_details')
                    ->where('id_label',$get_id_label)
                    ->where('no_bagian',$get_no_bagian)
                    ->update(array(
                        'status'=>1,
                        'updated_by'=>Auth::user()->id,
                        'updated_at'=>Carbon::now()
                    ));
                    DB::table('histories')
                    ->insert([
                        'name_history'=>'Add Transfer Production',
                        'content_history'=>'Tambah Transfer Produksi - '.$get_id_label.' - '.$get_no_bagian,
                        'alert_history'=>'success',
                        'action_history'=>'check',
                        'created_by'=>Auth::user()->id,
                        'created_at'=>Carbon::now(),
                        'updated_by'=>Auth::user()->id,
                        'updated_at'=>Carbon::now()
                    ]);
                    if ($addTransferDetail) {
                        return json_encode(['code'=>1,'message'=>'Tambah Transfer Detail Berhasil: '.$request['searchbarcode']]);
                    } else {
                        return json_encode(['code'=>0,'message'=>'Tambah gagal']);
                    }
                }
                else {
                    return json_encode(['code'=>2,'message'=>'Data sudah ada di kolom tabel!']);
                }
            }
        }
    }

    public function save_detail_production(Request $request, $id, $sid, $tid)
    {
        if($request->ajax()) {
            $production_details_data = DB::table('production_details')
                                    ->where('id_production',$id)
                                    ->where('id_label',$sid)
                                    ->where('no_bagian',$tid)
                                    ->first();
            if(!$production_details_data) {
                /* $production_details_save = DB::table('production_details')
                ->insert([
                    'id_production'=>$id,
                    'id_label'=>$sid,
                    'no_bagian'=>$tid,
                    'berat_bruto_tf'=>$request['berat_bruto'],
                    'berat_sak_tf'=>$request['berat_sak'],
                    'berat_netto_tf'=>$request['berat_netto'],
                    'berat_bersih'=>$request['berat_bersih'],
                    'susut'=>$request['susut'],
                    'created_by'=>Auth::user()->id,
                    'created_at'=>Carbon::now(),
                    'updated_by'=>Auth::user()->id,
                    'updated_at'=>Carbon::now()
                ]); */
                return json_encode(['code'=>0,'message'=>'Tambah gagal']);
            }
            else {
                $production_details_update = DB::table('production_details')
                ->where('id_production',$id)
                ->where('id_label',$sid)
                ->where('no_bagian',$tid)
                ->update(array(
                    'berat_bruto_tf'=>$request['berat_bruto'],
                    'berat_sak_tf'=>$request['berat_sak'],
                    'berat_netto_tf'=>$request['berat_netto'],
                    'berat_bersih'=>$request['berat_bersih'],
                    'susut'=>$request['susut'],
                    'updated_by'=>Auth::user()->id,
                    'updated_at'=>Carbon::now()
                ));
                DB::table('histories')
                    ->insert([
                        'name_history'=>'Save Transfer Production',
                        'content_history'=>'Simpan Transfer Produksi - '.$sid.' - '.$tid,
                        'alert_history'=>'success',
                        'action_history'=>'check',
                        'created_by'=>Auth::user()->id,
                        'created_at'=>Carbon::now(),
                        'updated_by'=>Auth::user()->id,
                        'updated_at'=>Carbon::now()
                    ]);
                if ($production_details_update) {
                    return json_encode(['code'=>1,'message'=>'Simpan Transfer Detail Berhasil: ']);
                } else {
                    return json_encode(['code'=>0,'message'=>'Simpan gagal']);
                }
            }
        }
    }

    public function delete_detail_production(Request $request, $id, $sid, $tid)
    {
        if($request->ajax()) {
            $deleteDetailTransferProduction = DB::table('production_details')
            ->where('production_details.id_production', $id)
            ->where('production_details.id_label', $sid)
            ->where('production_details.no_bagian', $tid)
            ->delete();
            DB::table('label_details')
            ->where('id_label',$sid)
            ->where('no_bagian',$tid)
            ->update(array(
                'status'=>0,
                'updated_by'=>Auth::user()->id,
                'updated_at'=>Carbon::now()
            ));
            DB::table('histories')
            ->insert([
                'name_history'=>'Delete Transfer Production',
                'content_history'=>'Hapus Transfer Produksi - '.$sid.' - '.$tid,
                'alert_history'=>'success',
                'action_history'=>'check',
                'created_by'=>Auth::user()->id,
                'created_at'=>Carbon::now(),
                'updated_by'=>Auth::user()->id,
                'updated_at'=>Carbon::now()
            ]);
            if ($deleteDetailTransferProduction) {
                return json_encode(['code'=>1,'message'=>'Hapus Transfer Detail Berhasil: ']);
            } else {
                return json_encode(['code'=>0,'message'=>'Hapus gagal']);
            }
        }
    }

    public function delete_all_detail_production(Request $request, $id, $sid)
    {
        if($request->ajax()) {
            $deleteAllDetailTransferProduction = DB::table('production_details')
                ->where('production_details.id_production', $id)
                ->delete();
            DB::table('label_details')
            ->where('id_label',$sid)
            ->update(array(
                'status'=>0,
                'updated_by'=>Auth::user()->id,
                'updated_at'=>Carbon::now()
            ));
            DB::table('histories')
            ->insert([
                'name_history'=>'Delete Transfer Production',
                'content_history'=>'Hapus Transfer Produksi - '.$id.' - '.$sid,
                'alert_history'=>'success',
                'action_history'=>'check',
                'created_by'=>Auth::user()->id,
                'created_at'=>Carbon::now(),
                'updated_by'=>Auth::user()->id,
                'updated_at'=>Carbon::now()
            ]);
            if ($deleteAllDetailTransferProduction) {
                return json_encode(['code'=>1,'message'=>'Hapus Transfer Detail Berhasil: ']);
            } else {
                return json_encode(['code'=>0,'message'=>'Hapus gagal']);
            }
        }
    }

    public function save_all_detail_production(Request $request, $id, $sid)
    {
        return redirect()->route('pre-cracking', ['id' => $id, 'sid' => $sid])->with('success', 'Simpan Detail Transfer Produksi berhasil. Mohon isi data berat kusam dan tidak kusam.');
    }

    public function next_step2()
    {
        $initialsName = Auth::user()->name;
        $name_array = explode(' ',trim($initialsName));
        $firstName = $name_array[0];
        $lastName = $name_array[count($name_array)-1];
        return view('produksi/step-2', compact(
            'firstName',
            'lastName'
        ));
    }

    public function proses_kemas()
    {
        $initialsName = Auth::user()->name;
        $name_array = explode(' ',trim($initialsName));
        $firstName = $name_array[0];
        $lastName = $name_array[count($name_array)-1];
        return view('produksi/proses-kemas', compact(
            'firstName',
            'lastName'
        ));
    }

    public function pre_cracking()
    {
        $initialsName = Auth::user()->name;
        $name_array = explode(' ', trim($initialsName));
        $firstName = $name_array[0];
        $lastName = $name_array[count($name_array) - 1];
        return view('produksi/pre-cracking', compact(
            'firstName',
            'lastName'
        ));
    }

    public function mesin_cracking()
    {
        $initialsName = Auth::user()->name;
        $name_array = explode(' ',trim($initialsName));
        $firstName = $name_array[0];
        $lastName = $name_array[count($name_array)-1];
        return view('produksi/mesin-cracking', compact(
            'firstName',
            'lastName'
        ));
    }
}
