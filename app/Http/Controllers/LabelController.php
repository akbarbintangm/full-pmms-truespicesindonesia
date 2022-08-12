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

class LabelController extends Controller
{
    public function index()
    {
        $initialsName = Auth::user()->name;
        $name_array = explode(' ',trim($initialsName));
        $firstName = $name_array[0];
        $lastName = $name_array[count($name_array)-1];
        $countTotalLabel = DB::table('labels')->count();
        $allLabels = DB::table('labels')
                    ->join('users as users1','users1.id','labels.created_by')
                    ->join('raw_materials','raw_materials.id','labels.id_bahan_baku')
                    ->join('suppliers','suppliers.id','labels.id_supplier')
                    ->select(
                        'labels.*',
                        'raw_materials.nama_bahan_baku',
                        'raw_materials.kode_bahan_baku',
                        'suppliers.nama_supplier',
                        'suppliers.kode_supplier',
                        'users1.name as created_by')
                    ->get();
        $listRawMaterial = DB::table('raw_materials')->get();
        $listSupplier = DB::table('suppliers')->get();
        $listRawMaterials = DB::table('raw_materials')->get();
        $listSuppliers = DB::table('suppliers')->get();
        $listRawMaterials2 = DB::table('raw_materials')->get();
        $listSuppliers2 = DB::table('suppliers')->get();
        return view('label/label-print', compact(
            'firstName',
            'lastName',
            'countTotalLabel',
            'allLabels',
            'listRawMaterial',
            'listSupplier',
            'listRawMaterials',
            'listSuppliers',
            'listRawMaterials2',
            'listSuppliers2'
        ));
    }

    public function get_count_label_print(Request $request) {
        if ($request->ajax()) {
            $countTotalLabel = DB::table('labels')->count();
            if ($countTotalLabel) {
                return json_encode(['code'=>1,'count'=>$countTotalLabel]);
            } else {
                return json_encode(['code'=>0,'count'=>'0']);
            }
        }
    }

    public function get_all_label_print(Request $request) {
        if ($request->ajax()) {
            $dataLabel = DB::table('labels')
                    ->join('users as users1','users1.id','labels.created_by')
                    ->join('raw_materials','raw_materials.id','labels.id_bahan_baku')
                    ->join('suppliers','suppliers.id','labels.id_supplier')
                    ->select(
                        'labels.id',
                        'labels.label',
                        'labels.label_barcode',
                        'labels.berat_estimasi',
                        'labels.no_po',
                        'raw_materials.nama_bahan_baku',
                        'raw_materials.kode_bahan_baku',
                        'suppliers.nama_supplier',
                        'suppliers.kode_supplier',
                        'labels.created_at',
                        'users1.name as created_by'
                    );
            return Datatables::of($dataLabel)
                    ->addIndexColumn()
                    ->addColumn('label', function($row){
                        $dataLabel['label'] = $row->label;
                        return view('components.label.label', $dataLabel);
                    })
                    ->addColumn('berat_estimasi', function($row){
                        $dataLabel['berat_estimasi'] = $row->berat_estimasi;
                        return view('components.label.berat-estimasi', $dataLabel);
                    })
                    ->addColumn('keterangan', function($row){
                        $dataLabel['created_by'] = $row->created_by;
                        $dataLabel['created_at'] = $row->created_at;
                        return view('components.label.date', $dataLabel);
                    })
                    ->addColumn('action', function($row){
                        $dataLabel['id'] = $row->id;
                        $dataLabel['label'] = $row->label;
                        $dataLabel['label_barcode'] = $row->label_barcode;
                        $dataLabel['berat_estimasi'] = $row->berat_estimasi;
                        $dataLabel['no_po'] = $row->no_po;
                        $dataLabel['nama_bahan_baku'] = $row->nama_bahan_baku;
                        $dataLabel['kode_bahan_baku'] = $row->kode_bahan_baku;
                        $dataLabel['nama_supplier'] = $row->nama_supplier;
                        $dataLabel['kode_supplier'] = $row->kode_supplier;
                        return view('components.label.button-action', $dataLabel);
                    })
                    ->rawColumns(['label','berat_estimasi','keterangan','action'])
                    ->escapeColumns([])
                    ->make();
        }
    }

    public function create(Request $request)
    {
        /* $validated = $request->validate([
            'berat_estimasi' => 'required|max:255',
            'no_po' => 'required|max:255',
            'bahan_baku' => 'required|max:255',
            'supplier' => 'required|max:255',
        ],[
            'berat_estimasi' => 'This Field is Required',
            'no_po' => 'This Field is Required',
            'bahan_baku' => 'This Field is Required',
            'supplier' => 'This Field is Required',
        ]); */
        if ($request->ajax()) {
            $label = 'X' . '.' . $request['bahan_baku'] . '.' . $request['supplier'] . '.' . $request['no_po'];
            $label_barcode = 'X' . $request['bahan_baku'] . $request['supplier'] . $request['no_po'];
            $raw_material = DB::table('raw_materials')->where('kode_bahan_baku', $request['bahan_baku'])->pluck('id')->first();
            $supplier = DB::table('suppliers')->where('kode_supplier', $request['supplier'])->pluck('id')->first();
            $addLabel = DB::table('labels')
            ->insert([
                'label' => $label,
                'label_barcode' => $label_barcode,
                'berat_estimasi' => $request['berat_estimasi'],
                'no_po' => $request['no_po'],
                'id_bahan_baku' => $raw_material,
                'id_supplier' => $supplier,
                'created_by' => Auth::user()->id,
                'created_at' => Carbon::now(),
                'updated_by' => Auth::user()->id,
                'updated_at' => Carbon::now()
            ]);
            DB::table('histories')
            ->insert([
                'name_history'=>'Add Label',
                'content_history'=>'Tambah Label Berhasil - '.$label,
                'alert_history'=>'success',
                'action_history'=>'check',
                'created_by'=>Auth::user()->id,
                'created_at'=>Carbon::now(),
                'updated_by'=>Auth::user()->id,
                'updated_at'=>Carbon::now()
            ]);
            if($addLabel) {
                return json_encode(['code'=>1,'message'=>'Label berhasil ditambahkan. Label: '.$label]);
            } else {
                return json_encode(['code'=>0,'message'=>'Label gagal ditambahkan. Label: '.$label.', mohon coba lagi.']);
            }
        }
    }

    public function update(Request $request, $id)
    {
        /* $validated = $request->validate([
            'berat_estimasi' => 'required',
            'no_po' => 'required',
            'bahan_baku' => 'required',
            'supplier' => 'required',
        ],[
            'berat_estimasi' => 'This Field is Required',
            'no_po' => 'This Field is Required',
            'bahan_baku' => 'This Field is Required',
            'supplier' => 'This Field is Required',
        ]); */
        if ($request->ajax()) {
            $label = 'X' . '.' . $request['bahan_baku'] . '.' . $request['supplier'] . '.' . $request['no_po'];
            $label_barcode = 'X' . $request['bahan_baku'] . $request['supplier'] . $request['no_po'];
            $raw_material = DB::table('raw_materials')->where('kode_bahan_baku', $request['bahan_baku'])->pluck('id')->first();
            $supplier = DB::table('suppliers')->where('kode_supplier', $request['supplier'])->pluck('id')->first();
            $editLabel = DB::table('labels')
                ->where('id', $id)
                ->update(array(
                    'label' => $label,
                    'label_barcode' => $label_barcode,
                    'berat_estimasi' => $request['berat_estimasi'],
                    'no_po' => $request['no_po'],
                    'id_bahan_baku' => $raw_material,
                    'id_supplier' => $supplier,
                    'created_by' => Auth::user()->id,
                    'created_at' => Carbon::now(),
                    'updated_by' => Auth::user()->id,
                    'updated_at' => Carbon::now()
                ));
            $noLabel = DB::table('label_details')->select('no_bagian')->where('id_label', $id)->get();
            foreach($noLabel as $key => $newNoLabel) {
                if($noLabel) {
                    $label_detail = $label.'/'.$newNoLabel->no_bagian;
                    $label_detail_barcode = $label_barcode.$newNoLabel->no_bagian;
                    $label_detail_save = DB::table('label_details')
                    ->where('id_label', $id)
                    ->where('no_bagian', $newNoLabel->no_bagian)
                    ->update(array(
                            'label_detail'=>$label_detail,
                            'label_detail_barcode'=>$label_detail_barcode,
                            'updated_by'=>Auth::user()->id,
                            'updated_at'=>Carbon::now()
                    ));
                }
                else {}
            }
            DB::table('histories')
            ->insert([
                'name_history'=>'Edit Label',
                'content_history'=>'Update Label Berhasil - '.$label,
                'alert_history'=>'success',
                'action_history'=>'check',
                'created_by'=>Auth::user()->id,
                'created_at'=>Carbon::now(),
                'updated_by'=>Auth::user()->id,
                'updated_at'=>Carbon::now()
            ]);
            if($editLabel) {
                return json_encode(['code'=>1,'message'=>'Label berhasil ditambahkan. Label: '.$label]);
            } else {
                return json_encode(['code'=>0,'message'=>'Label gagal ditambahkan. Label: '.$label.', mohon coba lagi.']);
            }
        }
    }

    public function destroy(Request $request, $id)
    {
        if ($request->ajax()) {
            $pluckId = DB::table('labels')->where('id',$id)->pluck('label');
            $newDataId = str_replace(array('[','"',']'), '', $pluckId[0]);
            DB::table('histories')
                ->insert([
                    'name_history'=>'Delete Label',
                    'content_history'=>'Hapus Label '.$newDataId,
                    'alert_history'=>'danger',
                    'action_history'=>'trash',
                    'created_by'=>Auth::user()->id,
                    'created_at'=>Carbon::now(),
                    'updated_by'=>Auth::user()->id,
                    'updated_at'=>Carbon::now()
                ]);
            $deleteLabel = DB::table('labels')
                ->where('labels.id', $id)
                ->delete();
            $deleteLabelDetail = DB::table('label_details')
                ->where('label_details.id_label', $id)
                ->delete();
            if($deleteLabel) {
                return json_encode(['code'=>1,'message'=>'Data Label berhasil dihapus']);
            } else {
                return json_encode(['code'=>0,'message'=>'Data Label gagal dihapus, mohon coba lagi.']);
            }
        }
    }

    public function detail(Request $request, $id)
    {
        $initialsName = Auth::user()->name;
        $name_array = explode(' ',trim($initialsName));
        $firstName = $name_array[0];
        $lastName = $name_array[count($name_array)-1];
        $listSackWeight = DB::table('sack_weights')->get();
        $countTotalSackWeight = DB::table('label_details')
                                ->join('labels', 'labels.id', 'label_details.id_label')
                                ->select('label_details.berat_sak','labels.id')
                                ->where('labels.id',$id)
                                ->first();
        $countTotalDetailLabel = DB::table('label_details')
                        ->join('labels', 'labels.id', 'label_details.id_label')
                        ->select('label_details.*','labels.*')
                        ->where('label_details.id_label', $id)
                        ->count();
        $countTotalWeightEstimation = DB::table('label_details')
                                    ->join('labels', 'labels.id', 'label_details.id_label')
                                    ->select('label_details.*','labels.id')
                                    ->where('label_details.id_label', $id)
                                    ->pluck('label_details.berat_netto')
                                    ->sum();
        $dataLabel = DB::table('labels')
            ->join('raw_materials', 'raw_materials.id', 'labels.id_bahan_baku')
            ->join('suppliers', 'suppliers.id', 'labels.id_supplier')
            ->join('users as users1', 'users1.id', 'labels.created_by')
            ->select(
                'raw_materials.nama_bahan_baku',
                'raw_materials.kode_bahan_baku',
                'suppliers.nama_supplier',
                'suppliers.kode_supplier',
                'labels.*',
                'users1.name as created_by')
            ->where('labels.id', $id)
            ->first();
        $dataDetailLabel = DB::table('label_details')
            ->join('labels', 'labels.id', 'label_details.id_label')
            ->select(
                'label_details.id_label',
                'label_details.no_bagian',
                'label_details.berat_bruto',
                'label_details.berat_sak',
                'label_details.berat_netto',
                'label_details.label_detail',
                'label_details.label_detail_barcode',
                'label_details.status',
                'labels.*')
            ->where('label_details.id_label', $id)
            ->get();
        return view('label/detail-label-print', compact(
            'firstName',
            'lastName',
            'listSackWeight',
            'countTotalSackWeight',
            'countTotalDetailLabel',
            'countTotalWeightEstimation',
            'dataLabel',
            'dataDetailLabel'
        ));
    }

    public function get_count_sack_label(Request $request, $id) {
        if ($request->ajax()) {
            $countTotalDetailLabel = DB::table('label_details')
                        ->join('labels', 'labels.id', 'label_details.id_label')
                        ->select('label_details.*','labels.*')
                        ->where('label_details.id_label', $id)
                        ->count();
            if ($countTotalDetailLabel) {
                return json_encode(['code'=>1,'count_label'=>$countTotalDetailLabel]);
            } else {
                return json_encode(['code'=>0,'count_label'=>'0']);
            }
        }
    }

    public function get_total_sack_weight(Request $request, $id) {
        if ($request->ajax()) {
            $countTotalWeightEstimation = DB::table('label_details')
                                    ->join('labels', 'labels.id', 'label_details.id_label')
                                    ->select('label_details.*','labels.id')
                                    ->where('label_details.id_label', $id)
                                    ->pluck('label_details.berat_netto')
                                    ->sum();
            if ($countTotalWeightEstimation) {
                return json_encode(['code'=>1,'weights_label'=>$countTotalWeightEstimation]);
            } else {
                return json_encode(['code'=>0,'weights_label'=>'0']);
            }
        }
    }

    public function get_sack_weight(Request $request, $id)
    {
        if($request->ajax()) {
            $getSackWeightBefore = DB::table('label_details')
                                ->join('labels', 'labels.id', 'label_details.id_label')
                                ->select('label_details.berat_sak','labels.id')
                                ->where('labels.id',$id)
                                ->first();
            $listSackWeight = DB::table('sack_weights')->where('status','Aktif')->get();
            $sackLists = '';
            if(!$getSackWeightBefore) {
                $sackLists .= '<option value="default_option" disabled="disabled" selected="selected">- Berat Sak (Kg) -</option>';
                foreach($listSackWeight as $key => $listSackWeight) {
                    $sackLists .= '
                        <option value="'.$listSackWeight->sack_weight.'">'.$listSackWeight->sack_weight.' Kg</option>
                    ';
                }
            } else {
                $sackLists .= '<option value="default_option" disabled="disabled">- Berat Sak Lama (Kg) -</option>';
                $sackLists .= '<option value="'.$getSackWeightBefore->berat_sak.'" selected="selected">'.$getSackWeightBefore->berat_sak.' Kg</option>';
                $sackLists .= '<option value="default_option" disabled="disabled">- Berat Sak Baru (Kg) -</option>';
                foreach($listSackWeight as $key => $listSackWeight) {
                    $sackLists .= '
                        <option value="'.$listSackWeight->sack_weight.'">'.$listSackWeight->sack_weight.' Kg</option>
                    ';
                }
            }
            $data = array(
                'sack_weights'  => $sackLists,
                'code' => 1
            );
            return json_encode($data);
        }
    }

    public function get_all_detail_label(Request $request, $id) {
        if ($request->ajax()) {
            $dataDetailLabel = DB::table('label_details')
                                ->join('labels', 'labels.id', 'label_details.id_label')
                                ->select(
                                    'label_details.id',
                                    'label_details.id_label',
                                    'label_details.no_bagian',
                                    'label_details.berat_bruto',
                                    'label_details.berat_sak',
                                    'label_details.berat_netto',
                                    'label_details.label_detail',
                                    'label_details.label_detail_barcode',
                                    'label_details.status'
                                    /* 'labels.*' */)
                                ->where('label_details.id_label', $id);
            return Datatables::of($dataDetailLabel)
                    ->addIndexColumn()
                    ->addColumn('check', function($row){
                        $dataDetailLabel['no_bagian'] = $row->no_bagian;
                        return view('components.label.detail.check-button', $dataDetailLabel);
                    })
                    ->addColumn('no_bagian', function($row){
                        $dataDetailLabel['no_bagian'] = $row->no_bagian;
                        return view('components.label.detail.no-bagian', $dataDetailLabel);
                    })
                    ->addColumn('berat_bruto', function($row){
                        $dataDetailLabel['no_bagian'] = $row->no_bagian;
                        $dataDetailLabel['berat_bruto'] = $row->berat_bruto;
                        return view('components.label.detail.berat-bruto', $dataDetailLabel);
                    })
                    ->addColumn('berat_sak', function($row){
                        $dataDetailLabel['no_bagian'] = $row->no_bagian;
                        $dataDetailLabel['berat_sak'] = $row->berat_sak;
                        return view('components.label.detail.berat-sak', $dataDetailLabel);
                    })
                    ->addColumn('berat_netto', function($row){
                        $dataDetailLabel['no_bagian'] = $row->no_bagian;
                        $dataDetailLabel['berat_netto'] = $row->berat_netto;
                        return view('components.label.detail.berat-netto', $dataDetailLabel);
                    })
                    ->addColumn('status', function($row){
                        $dataDetailLabel['no_bagian'] = $row->no_bagian;
                        $dataDetailLabel['status'] = $row->status;
                        return view('components.label.detail.status', $dataDetailLabel);
                    })
                    /* ->addColumn('keterangan', function($row){
                        $dataDetailLabel['created_by'] = $row->created_by;
                        $dataDetailLabel['created_at'] = $row->created_at;
                        return view('components.label.detail.date', $dataDetailLabel);
                    }) */
                    ->addColumn('print', function($row){
                        $dataDetailLabel['id'] = $row->id;
                        $dataDetailLabel['no_bagian'] = $row->no_bagian;
                        $dataDetailLabel['status'] = $row->status;
                        return view('components.label.detail.button-print', $dataDetailLabel);
                    })
                    ->addColumn('delete', function($row){
                        $dataDetailLabel['id'] = $row->id;
                        $dataDetailLabel['no_bagian'] = $row->no_bagian;
                        $dataDetailLabel['status'] = $row->status;
                        return view('components.label.detail.button-delete', $dataDetailLabel);
                    })
                    ->rawColumns(['check','no_bagian','berat_bruto','berat_sak','berat_netto','status'/* ,'keterangan' */,'print','delete'])
                    ->escapeColumns([])
                    ->make();
        }
    }

    public function add_sack_weight(Request $request)
    {
        /* $request = $request->validate([
            'berat_sak_baru' => 'required|max:255'
        ], [
            'berat_sak_baru' => 'The Field is required'
        ]); */
        if($request->ajax()) {
            $addSackWeight = DB::table('sack_weights')
            ->insert([
                'sack_weight' => $request['berat_sak_baru'],
                'status' => 'Aktif',
                'created_by' => Auth::user()->id,
                'created_at' => Carbon::now(),
                'updated_by' => Auth::user()->id,
                'updated_at' => Carbon::now()
            ]);
            DB::table('histories')
            ->insert([
                'name_history'=>'Add Sack Weight',
                'content_history'=>'Tambah Berat Sak - '.$request['berat_sak_baru'].' Kg',
                'alert_history'=>'success',
                'action_history'=>'plus',
                'created_by'=>Auth::user()->id,
                'created_at'=>Carbon::now(),
                'updated_by'=>Auth::user()->id,
                'updated_at'=>Carbon::now()
            ]);
            if ($addSackWeight) {
                return json_encode(['code'=>1,'message'=>'Tambah Berat Sak berhasil. <br> Berat: '.$request['berat_sak_baru'].' Kg']);
            } else {
                return json_encode(['code'=>0,'message'=>'Nama Berat Sak '.$request['berat_sak_baru'].' Kg gagal ditambahkan, mohon isikan dengan sekali lagi.']);
            }
        }
    }

    public function add_detail(Request $request, $id) {
        if($request->ajax()) {
            $lastID = DB::table('label_details')->where('id_label',$id)->latest()->pluck('no_bagian')->first();
            $newNoBagian = $lastID + 1;
            $id_labels = DB::table('labels')->where('id',$id)->pluck('id')->first();
            $labels = DB::table('labels')->where('id',$id)->pluck('label')->first();
            $labels_barcodes = DB::table('labels')->where('id',$id)->pluck('label_barcode')->first();
            $labels_details_data = DB::table('label_details')->where('id_label',$id)->where('no_bagian',$newNoBagian)->first();
            $label_detail = $labels.'/'.$newNoBagian;
            $label_detail_barcode = $labels_barcodes.$newNoBagian;
            if(!$labels_details_data) {
                $add_label_detail = DB::table('label_details')
                ->insert([
                    'id_label'=>$id,
                    'no_bagian'=>$newNoBagian,
                    'berat_bruto'=>0,
                    'berat_sak'=>$request['berat_sak'],
                    'berat_netto'=>0,
                    'label_detail'=>$label_detail,
                    'label_detail_barcode'=>$label_detail_barcode,
                    'status'=>0,
                    'created_by'=>Auth::user()->id,
                    'created_at'=>Carbon::now(),
                    'updated_by'=>Auth::user()->id,
                    'updated_at'=>Carbon::now()
                ]);
                DB::table('histories')
                ->insert([
                    'name_history'=>'Add Detail Label',
                    'content_history'=>'Tambah Detail Label - '.$label_detail,
                    'alert_history'=>'success',
                    'action_history'=>'plus',
                    'created_by'=>Auth::user()->id,
                    'created_at'=>Carbon::now(),
                    'updated_by'=>Auth::user()->id,
                    'updated_at'=>Carbon::now()
                ]);
                if ($add_label_detail) {
                    return json_encode(['code'=>1,'message'=>'Tambah Data Label Incoming Berhasil']);
                } else {
                    return json_encode(['code'=>0,'message'=>'Tambah Data Label Incoming gagal, mohon ulangi sekali lagi.']);
                }
            } else {
                $update_label_detail = DB::table('label_details')
                ->where('id_label',$id)
                ->where('no_bagian',$newNoBagian)
                ->update(array(
                    'berat_bruto'=>$request['berat_bruto'],
                    'berat_sak'=>$request['berat_sak'],
                    'berat_netto'=>$request['berat_netto'],
                    'updated_by'=>Auth::user()->id,
                    'updated_at'=>Carbon::now()
                ));
                DB::table('histories')
                ->insert([
                    'name_history'=>'Update Detail Label',
                    'content_history'=>'Update Detail Label - '.$label_detail,
                    'alert_history'=>'success',
                    'action_history'=>'plus',
                    'created_by'=>Auth::user()->id,
                    'created_at'=>Carbon::now(),
                    'updated_by'=>Auth::user()->id,
                    'updated_at'=>Carbon::now()
                ]);
                if ($update_label_detail) {
                    return json_encode(['code'=>1,'message'=>'Update Data Label Incoming Berhasil']);
                } else {
                    return json_encode(['code'=>0,'message'=>'Update Data Label Incoming gagal, mohon ulangi sekali lagi.']);
                }
            }
        }
    }

    public function save_detail(Request $request, $id)
    {
        return redirect()->route('transfer-produksi')->with('success', 'Tambah Incoming Bahan Baku dan Print Label selesai, Silahkan isi form Transfer Produksi.');
    }

    public function save_print_label(Request $request, $id, $sid)
    {
        if($request->ajax()) {
            $id_labels = DB::table('labels')->where('id',$id)->pluck('id')->first();
            $labels = DB::table('labels')->where('id',$id)->pluck('label')->first();
            $labels_barcodes = DB::table('labels')->where('id',$id)->pluck('label_barcode')->first();
            $labels_details_data = DB::table('label_details')->where('id_label',$id)->where('no_bagian',$sid)->first();
            if(!$labels_details_data) {
                $label_detail = $labels.'/'.$sid;
                $label_detail_barcode = $labels_barcodes.$sid;
                $label_detail_save = DB::table('label_details')
                ->insert([
                    'id_label'=>$id,
                    'no_bagian'=>$sid,
                    'berat_bruto'=>$request['berat_bruto'],
                    'berat_sak'=>$request['berat_sak'],
                    'berat_netto'=>$request['berat_netto'],
                    'label_detail'=>$label_detail,
                    'label_detail_barcode'=>$label_detail_barcode,
                    'status'=>0,
                    'created_by'=>Auth::user()->id,
                    'created_at'=>Carbon::now(),
                    'updated_by'=>Auth::user()->id,
                    'updated_at'=>Carbon::now()
                ]);
                DB::table('histories')
                ->insert([
                    'name_history'=>'Add Detail Label',
                    'content_history'=>'Tambah Detail Label - '.$label_detail,
                    'alert_history'=>'success',
                    'action_history'=>'plus',
                    'created_by'=>Auth::user()->id,
                    'created_at'=>Carbon::now(),
                    'updated_by'=>Auth::user()->id,
                    'updated_at'=>Carbon::now()
                ]);
                if ($label_detail_save) {
                    return json_encode(['code'=>1,'message'=>'Print Data Label Incoming Berhasil']);
                } else {
                    return json_encode(['code'=>0,'message'=>'Print Data Label Incoming gagal, mohon ulangi sekali lagi.']);
                }
            }
            else {
                $label_detail_update = DB::table('label_details')
                ->where('id_label',$id)
                ->where('no_bagian',$sid)
                ->update(array(
                    'berat_bruto'=>$request['berat_bruto'],
                    'berat_sak'=>$request['berat_sak'],
                    'berat_netto'=>$request['berat_netto'],
                    'updated_by'=>Auth::user()->id,
                    'updated_at'=>Carbon::now()
                ));
                DB::table('histories')
                ->insert([
                    'name_history'=>'Update Detail Label',
                    'content_history'=>'Update Detail Label - '.$id,
                    'alert_history'=>'success',
                    'action_history'=>'plus',
                    'created_by'=>Auth::user()->id,
                    'created_at'=>Carbon::now(),
                    'updated_by'=>Auth::user()->id,
                    'updated_at'=>Carbon::now()
                ]);
                if ($label_detail_update) {
                    return json_encode(['code'=>1,'message'=>'Print Data Label Incoming Berhasil']);
                } else {
                    return json_encode(['code'=>0,'message'=>'Print Data Label Incoming gagal, mohon ulangi sekali lagi.']);
                }
            }
        }
    }

    public function delete_detail(Request $request, $id, $sid)
    {
        if($request->ajax()) {
            $delete_label_detail = DB::table('label_details')
            ->where('label_details.id_label', $id)
            ->where('label_details.no_bagian', $sid)
            ->delete();
            DB::table('histories')
            ->insert([
                'name_history'=>'Update Detail Label',
                'content_history'=>'Update Detail Label - '.$id.$sid,
                'alert_history'=>'success',
                'action_history'=>'plus',
                'created_by'=>Auth::user()->id,
                'created_at'=>Carbon::now(),
                'updated_by'=>Auth::user()->id,
                'updated_at'=>Carbon::now()
            ]);
            if ($delete_label_detail) {
                return json_encode(['code'=>1,'message'=>'Hapus Label Incoming berhasil. <br> Karung No. : '.$sid]);
            } else {
                return json_encode(['code'=>0,'message'=>'Label Incoming gagal dihapus, mohon coba sekali lagi.']);
            }
        }
    }

    public function delete_all_detail(Request $request, $id)
    {
        if($request->ajax()) {
            $delete_all_detail = DB::table('label_details')
            ->where('label_details.id_label', $id)
            ->delete();
            DB::table('histories')
            ->insert([
                'name_history'=>'Update Detail Label',
                'content_history'=>'Update Detail Label - '.$id,
                'alert_history'=>'success',
                'action_history'=>'plus',
                'created_by'=>Auth::user()->id,
                'created_at'=>Carbon::now(),
                'updated_by'=>Auth::user()->id,
                'updated_at'=>Carbon::now()
            ]);
            if ($delete_all_detail) {
                return json_encode(['code'=>1,'message'=>'Hapus Label Incoming berhasil. <br> Label Incoming. : '.$id]);
            } else {
                return json_encode(['code'=>0,'message'=>'Label Incoming gagal dihapus, mohon coba sekali lagi.']);
            }
        }
    }

    public function print_label(Request $request, $id, $sid)
    {
        $printDetailLabel = DB::table('label_details')
            ->join('labels', 'labels.id', 'label_details.id_label')
            ->join('raw_materials', 'raw_materials.id', 'labels.id_bahan_baku')
            ->select('label_details.*','raw_materials.nama_bahan_baku')
            ->where('label_details.id_label', $id)
            ->where('label_details.no_bagian', $sid)
            ->first();
        DB::table('histories')
            ->insert([
                'name_history'=>'Print Detail Label',
                'content_history'=>'Print Detail Label - '.$id.$sid,
                'alert_history'=>'success',
                'action_history'=>'plus',
                'created_by'=>Auth::user()->id,
                'created_at'=>Carbon::now(),
                'updated_by'=>Auth::user()->id,
                'updated_at'=>Carbon::now()
            ]);
        return view('label/print-label', compact(
                'printDetailLabel'
            ))/* ->with('success', 'Label berhasil di Print.') */;
    }

    public function print_all_label(Request $request, $id, $data)
    {
        $newData = str_replace('-',',',$data);
        $arrayData = explode(',',$newData);
        $printAllDetailLabel = DB::table('label_details')
            ->join('labels', 'labels.id', 'label_details.id_label')
            ->join('raw_materials', 'raw_materials.id', 'labels.id_bahan_baku')
            ->select('label_details.*','raw_materials.nama_bahan_baku')
            ->where('label_details.id_label', $id)
            ->whereIn('label_details.no_bagian', $arrayData)
            ->get();
        DB::table('histories')
            ->insert([
                'name_history'=>'Print Detail Label',
                'content_history'=>'Print Detail Label - '.$id.$data,
                'alert_history'=>'success',
                'action_history'=>'plus',
                'created_by'=>Auth::user()->id,
                'created_at'=>Carbon::now(),
                'updated_by'=>Auth::user()->id,
                'updated_at'=>Carbon::now()
            ]);
        return view('label/print-semua-label', compact(
                'printAllDetailLabel'
            ));
    }
}
