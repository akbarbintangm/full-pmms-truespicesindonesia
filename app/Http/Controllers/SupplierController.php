<?php

namespace App\Http\Controllers;

/* use App\Models\Supplier; */
use App\Http\Requests\StoreSupplierRequest;
use App\Http\Requests\UpdateSupplierRequest;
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

class SupplierController extends Controller
{
    public function index()
    {
        $initialsName = Auth::user()->name;
        $name_array = explode(' ',trim($initialsName));
        $firstName = $name_array[0];
        $lastName = $name_array[count($name_array)-1];
        $countTotalSupplier = DB::table('suppliers')->where('status','Aktif')->count();
        $lastID = DB::table('suppliers')->latest()->first();
        $allSuppliers = DB::table('suppliers')
                    ->join('users as users1','users1.id','suppliers.created_by')
                    ->select('suppliers.*','users1.name as created_by')
                    ->get();
        return view('master/supplier', compact(
            'firstName',
            'lastName',
            'countTotalSupplier',
            'lastID',
            'allSuppliers'
        ));
    }

    public function get_count_suppliers(Request $request) {
        if ($request->ajax()) {
            $countTotalSupplier = DB::table('suppliers')->where('status','Aktif')->count();
            if ($countTotalSupplier) {
                return json_encode(['code'=>1,'count'=>$countTotalSupplier]);
            } else {
                return json_encode(['code'=>0,'count'=>'ERROR']);
            }
        }
    }

    public function get_all_suppliers(Request $request) {
        if ($request->ajax()) {
            $dataSuppliers = DB::table('suppliers')
                    ->join('users as users1','users1.id','suppliers.created_by')
                    ->select(
                        'suppliers.id',
                        'suppliers.nama_supplier',
                        'suppliers.kode_supplier',
                        'suppliers.no_kode_supplier',
                        'suppliers.created_at',
                        'users1.name as created_by'
                    )
                    ->where('suppliers.status','Aktif')
                    ;
            return Datatables::of($dataSuppliers)
                    ->addIndexColumn()
                    ->addColumn('kode_supplier', function($row){
                        $dataSuppliers['kode_supplier'] = $row->kode_supplier;
                        return view('components.master.supplier.kode', $dataSuppliers);
                    })
                    ->addColumn('nama_supplier', function($row){
                        $dataSuppliers['nama_supplier'] = $row->nama_supplier;
                        return view('components.master.supplier.name', $dataSuppliers);
                    })
                    ->addColumn('keterangan', function($row){
                        $dataSuppliers['created_by'] = $row->created_by;
                        $dataSuppliers['created_at'] = $row->created_at;
                        return view('components.master.supplier.date', $dataSuppliers);
                    })
                    ->addColumn('action', function($row){
                        $dataSuppliers['id'] = $row->id;
                        $dataSuppliers['nama_supplier'] = $row->nama_supplier;
                        $dataSuppliers['kode_supplier'] = $row->kode_supplier;
                        $dataSuppliers['no_kode_supplier'] = $row->no_kode_supplier;
                        return view('components.master.supplier.button-action', $dataSuppliers);
                    })
                    ->rawColumns(['kode_supplier','nama_supplier','keterangan','action'])
                    ->escapeColumns([])
                    ->make();
        }
    }

    public function create(Request $request)
    {
        /* $validated = $request->validate([
            'nama_supplier' => 'required|max:255',
            'kode_supplier' => 'required|max:255',
            'no_kode_supplier' => 'required'
        ], [
            'nama_supplier' => 'The Field is required',
            'kode_supplier' => 'The Field is required',
            'no_kode_supplier' => 'The Field is required'
        ]); */
        if($request->ajax()) {
            $newName = Str::title($request['nama_supplier']);
            $newCode = Str::upper($request['kode_supplier']);
            $lastID = DB::table('suppliers')->latest()->pluck('no_kode_supplier')->first();
            $newNumCode = $lastID + 1;
            $addSupplier = DB::table('suppliers')
                ->insert([
                    'nama_supplier' => $newName,
                    'kode_supplier' => $newCode,
                    'no_kode_supplier' => $newNumCode,
                    'status' => 'Aktif',
                    'created_by' => Auth::user()->id,
                    'created_at' => Carbon::now(),
                    'updated_by' => Auth::user()->id,
                    'updated_at' => Carbon::now()
                ]);
            DB::table('histories')
                ->insert([
                    'name_history'=>'Add Supplier',
                    'content_history'=>'Tambah Supplier - '.$newName,
                    'alert_history'=>'success',
                    'action_history'=>'plus',
                    'created_by'=>Auth::user()->id,
                    'created_at'=>Carbon::now(),
                    'updated_by'=>Auth::user()->id,
                    'updated_at'=>Carbon::now()
                ]);
            if ($addSupplier) {
                return json_encode(['code'=>1,'message'=>'Tambah Supplier berhasil. <br> Nama: '.$request['nama_supplier']]);
            } else {
                return json_encode(['code'=>0,'message'=>'Nama Supplier '.$request['nama_supplier'].' gagal ditambahkan, mohon isikan dengan sekali lagi.']);
            }
        }
    }

    public function update(Request $request, $id)
    {
        /* $validated = $request->validate([
            'nama_supplier' => 'required|max:255',
            'kode_supplier' => 'required|max:255',
            'no_kode_supplier' => 'required',
        ], [
            'nama_supplier' => 'The Field is required',
            'kode_supplier' => 'The Field is required',
            'no_kode_supplier' => 'The Field is required',
        ]); */
        if($request->ajax()) {
            $newName = Str::title($request['nama_supplier']);
            $newCode = Str::upper($request['kode_supplier']);
            $editSupplier = DB::table('suppliers')
            ->where('id', $id)
            ->orWhere('id', $request['id'])
            ->update(array(
                'nama_supplier' => $newName,
                'kode_supplier' => $newCode,
                'updated_by' => Auth::user()->id,
                'updated_at' => Carbon::now()
            ));
            $getLabel = DB::table('labels')->select('labels.*')->where('id_supplier',$id)->orWhere('id',$request['id'])->get();
            if($getLabel) {
                foreach($getLabel as $key => $newLabels) {
                    $explodedLabel = explode('.', $newLabels->label);
                    $newLabel = $explodedLabel[0].'.'.$explodedLabel[1].'.'.$request['kode_supplier'].'.'.$explodedLabel[3];
                    $newLabelBarcode = $explodedLabel[0].$explodedLabel[1].$request['kode_supplier'].$explodedLabel[3];
                    $searchOldLabel = DB::table('labels')->select('labels.*')->where('id_supplier',$id)->orWhere('id',$request['id'])->where('id',$newLabels->id)->pluck('id')->first();
                    if($searchOldLabel) {
                        DB::table('labels')
                        ->where('id_supplier',$id)
                        ->orWhere('id',$request['id'])
                        ->where('id',$searchOldLabel)
                        ->update(array(
                            'label' => $newLabel,
                            'label_barcode' => $newLabelBarcode
                        ));
                        DB::table('histories')
                        ->insert([
                            'name_history'=>'Edit Code Supplier',
                            'content_history'=>'Edit Kode Supplier pada Label Incoming - '.$newLabel,
                            'alert_history'=>'success',
                            'action_history'=>'plus',
                            'created_by'=>Auth::user()->id,
                            'created_at'=>Carbon::now(),
                            'updated_by'=>Auth::user()->id,
                            'updated_at'=>Carbon::now()
                        ]);
                    }
                }
            }
            $getLabelDetail = DB::table('label_details')->join('labels','labels.id','label_details.id_label')->select('label_details.*','labels.id_supplier')->where('labels.id_supplier',$id)->get();
            if($getLabelDetail) {
                foreach($getLabelDetail as $key => $newLabelDetails) {
                    $replaceLabelDetail = str_replace(['/'], '.', $newLabelDetails->label_detail);
                    $explodedLabelDetail = explode('.', $replaceLabelDetail);
                    $newLabelDetail = $explodedLabelDetail[0].'.'.$explodedLabelDetail[1].'.'.$request['kode_supplier'].'.'.$explodedLabelDetail[3].'/'.$newLabelDetails->no_bagian;
                    $newLabelDetailBarcode = $explodedLabelDetail[0].$explodedLabelDetail[1].$request['kode_supplier'].$explodedLabelDetail[3].$newLabelDetails->no_bagian;
                    $searchOldLabelDetail = DB::table('label_details')
                                            ->join('labels','labels.id','label_details.id_label')
                                            ->where('label_details.id',$newLabelDetails->id)
                                            ->where('label_details.no_bagian',$newLabelDetails->no_bagian)
                                            ->where('labels.id_supplier',$id)
                                            ->pluck('label_details.id')
                                            ->first();
                    $searchOldSackLabelDetail = DB::table('label_details')
                                            ->join('labels','labels.id','label_details.id_label')
                                            ->where('label_details.id',$newLabelDetails->id)
                                            ->where('label_details.no_bagian',$newLabelDetails->no_bagian)
                                            ->where('labels.id_supplier',$id)
                                            ->pluck('label_details.no_bagian')
                                            ->first();
                    if($searchOldLabelDetail && $searchOldSackLabelDetail) {
                        $input = DB::table('label_details')
                        ->join('labels','labels.id','label_details.id_label')
                        ->select('label_details.*','labels.id_supplier')
                        ->where('label_details.id',$searchOldLabelDetail)
                        ->where('label_details.no_bagian',$searchOldSackLabelDetail)
                        ->where('labels.id_supplier',$id)
                        ->update(array(
                                'label_details.label_detail'=>$newLabelDetail,
                                'label_details.label_detail_barcode'=>$newLabelDetailBarcode,
                                'label_details.updated_by'=>Auth::user()->id,
                                'label_details.updated_at'=>Carbon::now()
                        ));
                        DB::table('histories')
                        ->insert([
                            'name_history'=>'Edit Code Supplier',
                            'content_history'=>'Edit Kode Supplier pada Detaail Label Incoming - '.$newLabelDetail,
                            'alert_history'=>'success',
                            'action_history'=>'plus',
                            'created_by'=>Auth::user()->id,
                            'created_at'=>Carbon::now(),
                            'updated_by'=>Auth::user()->id,
                            'updated_at'=>Carbon::now()
                        ]);
                    }
                }
            }
            DB::table('histories')
            ->insert([
                'name_history'=>'Edit Supplier',
                'content_history'=>'Edit Supplier - '.$newName,
                'alert_history'=>'success',
                'action_history'=>'plus',
                'created_by'=>Auth::user()->id,
                'created_at'=>Carbon::now(),
                'updated_by'=>Auth::user()->id,
                'updated_at'=>Carbon::now()
            ]);
            if($editSupplier) {
                return json_encode(['code'=>1,'message'=>'Edit Supplier berhasil. <br> Nama: '.$newName.' <br> Anda harus print ulang semua detail print yang sudah didata sebelumnya.']);
            } else if(!$$editSupplier) {
                return json_encode(['code'=>0,'message'=>'Nama Supplier '.$newName.' gagal diedit, mohon isikan dengan sekali lagi.']);
            }
        }
    }

    public function destroy(Request $request, $id)
    {
        if($request->ajax()) {
            $pluckId = DB::table('suppliers')->where('id',$id)->pluck('nama_supplier');
            $newDataId = str_replace(array('[','"',']'), '', $pluckId[0]);
            DB::table('histories')
            ->insert([
                'name_history'=>'Deactivate Supplier',
                'content_history'=>'Nonaktif Supplier - '.$newDataId,
                'alert_history'=>'danger',
                'action_history'=>'trash',
                'created_by'=>Auth::user()->id,
                'created_at'=>Carbon::now(),
                'updated_by'=>Auth::user()->id,
                'updated_at'=>Carbon::now()
            ]);
            $editSupplier = DB::table('suppliers')
            ->where('id', $id)
            ->orWhere('id', $request['id'])
            ->update(array(
                'status' => 'Nonaktif',
                'updated_by' => Auth::user()->id,
                'updated_at' => Carbon::now()
            ));
            /* $deleteData = DB::table('suppliers')
                ->where('suppliers.id', $id)
                ->orWhere('suppliers.id', $request['id'])
                ->delete(); */
            if($editSupplier) {
                return json_encode(['code'=>1,'message'=>'Hapus supplier berhasil.']);
            } else {
                return json_encode(['code'=>0,'message'=>'Data supplier gagal dihapus.']);
            }
        }
    }
}
