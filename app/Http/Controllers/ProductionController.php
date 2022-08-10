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
        /* $checkLabelDetails = DB::table('label_details')
                    ->join('labels','labels.id','label_details.id_label')
                    ->select('label_details.*','labels.*')
                    ->get(); */
        $listLabels1 = DB::table('labels')->get();
        $listLabels2 = DB::table('labels')->get();
        return view('produksi/transfer-produksi', compact(
            'firstName',
            'lastName',
            'countTotalProductions',
            'allProductions',
            /* 'checkLabelDetails', */
            'listLabels1',
            'listLabels2'
        ));
    }

    public function get_count_trf_production(Request $request) {
        if ($request->ajax()) {
            $countTotalProductions = DB::table('labels')->count();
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
            /* $productionData = DB::table('productions')
                                ->where('tanggal_permintaan',$validated['tanggal_permintaan'])
                                ->where('id_label',$validated['label'])
                                ->where('shift',$validated['shift'])
                                ->where('jumlah_permintaan',$validated['jumlah_permintaan'])
                                ->pluck('id')
                                ->first(); */
            DB::table('histories')
                ->insert([
                    'name_history'=>'Add Transfer Production',
                    'content_history'=>'Tambah Transfer Produksi Berhasil',
                    'alert_history'=>'success',
                    'action_history'=>'plus',
                    'created_by'=>$id,
                    'created_at'=>Carbon::now(),
                    'updated_by'=>$id,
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
                $data = array(
                    'lost_data'  => 'Data tidak cocok dengan Form Label yang dipilih!'
                );
                return json_encode($data);
            }
            else if ($check_data) {
                if(!$get_id_detail) {
                    DB::table('production_details')
                    ->insert([
                        'id_production'=>$id,
                        'id_label'=>$get_id_label,
                        'no_bagian'=>$get_no_bagian,
                        'berat_bruto_tf'=>0,
                        'berat_sak_tf'=>$get_berat_sak,
                        'berat_netto_tf'=>$get_berat_netto,
                        'berat_bersih'=>0,
                        'susut'=>0,
                        'created_by'=>Auth::user()->id,
                        'created_at'=>Carbon::now(),
                        'updated_by'=>Auth::user()->id,
                        'updated_at'=>Carbon::now()
                    ]);
                    $data_label = DB::table('production_details')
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
                                ->where('label_details.label_detail_barcode',$request['searchbarcode'])
                                ->get()
                                ->toArray();
                    foreach($data_label as $key => $data_label) {
                        $output .= '
                            <tr data-id="'.$data_label->no_bagian.'">
                                <td>
                                    <b id="number-'.$data_label->no_bagian.'">'.$data_label->no_bagian.'</b>
                                    <input type="number" id="loop-delete" class="loop-delete" name="loop-delete" value="'.$data_label->no_bagian.'" hidden>
                                    <input type="number" id="id-'.$data_label->id.'" class="id-'.$data_label->id.'" name="transfer['.$data_label->id.'][id]" value="'.$data_label->id.'" hidden>
                                    <input type="number" id="no-bagian-'.$data_label->no_bagian.'" class="no-bagian-'.$data_label->no_bagian.'" name="transfer['.$data_label->no_bagian.'][no_bagian]" value="'.$data_label->no_bagian.'" hidden>
                                    <input type="number" id="id-label-'.$data_label->id_label.'" class="id-label-'.$data_label->id_label.'" name="transfer['.$data_label->id_label.'][id_label]" value="'.$data_label->id_label.'" hidden>
                                </td>
                                <td>
                                    <p>'.$data_label->label_detail.'</p>
                                </td>
                                <td>
                                    <div class="form-group">
                                        <input data-idx="'.$data_label->no_bagian.'" id="berat-bruto-'.$data_label->no_bagian.'" name="transfer['.$data_label->no_bagian.'][berat_bruto]" type="number" class="input-control form-control form-control-xl form-control-outlined" placeholder="0" value="'.$data_label->berat_bruto_tf.'">
                                    </div>
                                </td>
                                <td>
                                    <div class="form-group">
                                        <input data-idx="'.$data_label->no_bagian.'" id="berat-sak-'.$data_label->no_bagian.'" name="transfer['.$data_label->no_bagian.'][berat_sak]" type="number" class="input-control form-control form-control-xl form-control-outlined" placeholder="0" value="'.$data_label->berat_sak_tf.'" readonly>
                                    </div>
                                </td>
                                <td>
                                    <div class="form-group">
                                        <input data-idx="'.$data_label->no_bagian.'" id="berat-netto-'.$data_label->no_bagian.'" name="transfer['.$data_label->no_bagian.'][berat_netto]" type="number" class="input-control form-control form-control-xl form-control-outlined" placeholder="0" value="'.$data_label->berat_netto_tf.'" readonly>
                                    </div>
                                </td>
                                <td>
                                    <div class="form-group">
                                        <input data-idx="'.$data_label->no_bagian.'" id="berat-bersih-'.$data_label->no_bagian.'" name="transfer['.$data_label->no_bagian.'][berat_bersih]" type="number" class="input-control form-control form-control-xl form-control-outlined" placeholder="0" value="'.$data_label->berat_bersih.'" readonly>
                                    </div>
                                </td>
                                <td>
                                    <div class="form-group">
                                        <input data-idx="'.$data_label->no_bagian.'" id="berat-susut-'.$data_label->no_bagian.'" name="transfer['.$data_label->no_bagian.'][berat_susut]" type="number" class="input-control form-control form-control-xl form-control-outlined" placeholder="0" value="'.$data_label->susut.'" readonly>
                                    </div>
                                </td>
                                <td>
                                    <a data-idx="'.$data_label->no_bagian.'" id="print-button-'.$data_label->no_bagian.'" class="text-light printed btn btn-primary mb-3 text-right disabled" disabled="disabled"><em class="icon ni ni-printer-fill"></em></a>
                                </td>
                                <td>
                                    <a class="reset-selected-row btn-block btn btn-danger">
                                        <em class="icon ni ni-undo"></em>
                                    </a>
                                </td>
                            </tr>';
                    }
                    $data = array(
                        'table_data'  => $output,
                        'success_data'  => 'Data ditambahkan ke tabel!'
                    );
                    return json_encode($data);
                }
                else {
                    $data = array(
                        'warning_data'  => 'Data sudah ada di kolom tabel!'
                    );
                    return json_encode($data);
                }
            }
        }
    }

    public function save_detail_production(Request $request, $id, $sid, $tid)
    {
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
            return Response()->json('Data tidak diperbolehkan masuk dalam database');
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
            return Response()->json($production_details_update);
        }
    }

    public function update_detail_production(Request $request, $id, $sid)
    {
        //
    }

    public function delete_detail_production(Request $request, $id, $sid)
    {
        DB::table('production_details')
        ->where('production_details.id_production', $id)
        ->where('production_details.no_bagian', $sid)
        ->delete();

        return Response()->json();
    }

    public function delete_all_detail_production(Request $request, $id)
    {
        DB::table('production_details')
        ->where('production_details.id_production', $id)
        ->delete();

        return Response()->json();
    }

    public function save_all_detail_production(Request $request, $id, $sid)
    {
        return redirect()->route('mesin-cracking', ['id' => $id, 'sid' => $sid])->with('success', 'Hapus Permintaan Produksi berhasil.');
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
