<?php

namespace App\Http\Controllers;

use App\Models\RawMaterial;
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

class RawMaterialController extends Controller
{
    public function index()
    {
        $initialsName = Auth::user()->name;
        $name_array = explode(' ',trim($initialsName));
        $firstName = $name_array[0];
        $lastName = $name_array[count($name_array)-1];
        $countTotalRawMaterial = DB::table('raw_materials')->where('status','Aktif')->count();
        $lastID = DB::table('raw_materials')->latest()->first();
        $allRawMaterials = DB::table('raw_materials')
                    ->join('users as users1','users1.id','raw_materials.created_by')
                    ->select('raw_materials.*','users1.name as created_by')
                    ->get();
        return view('master/bahan-baku', compact(
            'firstName',
            'lastName',
            'countTotalRawMaterial',
            'lastID',
            'allRawMaterials'
        ));
    }

    public function get_count_raw_material(Request $request) {
        if ($request->ajax()) {
            $countTotalRawMaterial = DB::table('raw_materials')->where('status','Aktif')->count();
            if ($countTotalRawMaterial) {
                return json_encode(['code'=>1,'count'=>$countTotalRawMaterial]);
            } else {
                return json_encode(['code'=>0,'count'=>'0']);
            }
        }
    }

    public function get_all_raw_material(Request $request) {
        if ($request->ajax()) {
            $dataRawMaterials = DB::table('raw_materials')
                    ->join('users as users1','users1.id','raw_materials.created_by')
                    ->select('raw_materials.*','users1.name as created_by')
                    ->select(
                        'raw_materials.id',
                        'raw_materials.no_kode_bahan_baku',
                        'raw_materials.kode_bahan_baku',
                        'raw_materials.nama_bahan_baku',
                        'raw_materials.status',
                        'raw_materials.created_at',
                        'users1.name as created_by'
                    )
                    ->where('raw_materials.status','Aktif')
                    ;
            return Datatables::of($dataRawMaterials)
                    ->addIndexColumn()
                    ->addColumn('kode_bahan_baku', function($row){
                        $dataRawMaterials['kode_bahan_baku'] = $row->kode_bahan_baku;
                        return view('components.master.raw-material.kode-bahan-baku', $dataRawMaterials);
                    })
                    ->addColumn('nama_bahan_baku', function($row){
                        $dataRawMaterials['nama_bahan_baku'] = $row->nama_bahan_baku;
                        return view('components.master.raw-material.nama-bahan-baku', $dataRawMaterials);
                    })
                    ->addColumn('keterangan', function($row){
                        $dataRawMaterials['created_by'] = $row->created_by;
                        $dataRawMaterials['created_at'] = $row->created_at;
                        return view('components.master.raw-material.date', $dataRawMaterials);
                    })
                    ->addColumn('action', function($row){
                        $dataRawMaterials['id'] = $row->id;
                        $dataRawMaterials['no_kode_bahan_baku'] = $row->no_kode_bahan_baku;
                        $dataRawMaterials['kode_bahan_baku'] = $row->kode_bahan_baku;
                        $dataRawMaterials['nama_bahan_baku'] = $row->nama_bahan_baku;
                        $dataRawMaterials['status'] = $row->status;
                        return view('components.master.raw-material.button-action', $dataRawMaterials);
                    })
                    ->rawColumns(['kode_bahan_baku','nama_bahan_baku','keterangan','action'])
                    ->escapeColumns([])
                    ->make();
        }
    }

    public function create(Request $request)
    {
        /* $request = $request->validate([
            'nama_bahan_baku' => 'required|max:255',
            'kode_bahan_baku' => 'required|max:255',
            'no_kode_bahan_baku' => 'required',
        ], [
            'nama_bahan_baku' => 'The Field is required',
            'kode_bahan_baku' => 'The Field is required',
            'no_kode_bahan_baku' => 'The Field is required',
        ]); */
        if($request->ajax()) {
            $newName = Str::title($request['nama_bahan_baku']);
            $newCode = Str::upper($request['kode_bahan_baku']);
            $lastID = DB::table('raw_materials')->latest()->pluck('no_kode_bahan_baku')->first();
            $newNumCode = $lastID + 1;
            $addRawMaterial = DB::table('raw_materials')
            ->insert([
                'nama_bahan_baku' => $newName,
                'kode_bahan_baku' => $newCode,
                'no_kode_bahan_baku' => $newNumCode,
                'status' => 'Aktif',
                'created_by' => Auth::user()->id,
                'created_at' => Carbon::now(),
                'updated_by' => Auth::user()->id,
                'updated_at' => Carbon::now()
            ]);
            DB::table('histories')
            ->insert([
                'name_history'=>'Add Raw Materials',
                'content_history'=>'Tambah Bahan Baku - '.$newName,
                'alert_history'=>'success',
                'action_history'=>'plus',
                'created_by'=>Auth::user()->id,
                'created_at'=>Carbon::now(),
                'updated_by'=>Auth::user()->id,
                'updated_at'=>Carbon::now()
            ]);
            if ($addRawMaterial) {
                return json_encode(['code'=>1,'message'=>'Tambah Bahan Baku berhasil. <br> Nama: '.$newName]);
            } else {
                return json_encode(['code'=>0,'message'=>'Nama Bahan Baku '.$newName.' gagal ditambahkan, mohon isikan dengan sekali lagi.']);
            }
        }
    }

    public function update($id, Request $request)
    {
        /* $request = $request->validate([
            'nama_bahan_baku' => 'required|max:255',
            'kode_bahan_baku' => 'required|max:255',
            'no_kode_bahan_baku' => 'required|max:255',
        ], [
            'nama_bahan_baku' => 'The Field is required',
            'kode_bahan_baku' => 'The Field is required',
            'no_kode_bahan_baku' => 'The Field is required',
        ]); */
        if($request->ajax()) {
            $newName = Str::title($request['nama_bahan_baku']);
            $newCode = Str::upper($request['kode_bahan_baku']);
            $editRawMaterial = DB::table('raw_materials')
            ->where('id', $id)
            ->orWhere('id', $request['id'])
            ->update(array(
                'nama_bahan_baku' => $newName,
                'kode_bahan_baku' => $newCode,
                'updated_by' => Auth::user()->id,
                'updated_at' => Carbon::now()
            ));
            $getLabel = DB::table('labels')->select('labels.*')->where('id_bahan_baku',$id)->get();
            if($getLabel) {
                foreach($getLabel as $key => $newLabels) {
                    $explodedLabel = explode('.', $newLabels->label);
                    $newLabel = $explodedLabel[0].'.'.$request['kode_bahan_baku'].'.'.$explodedLabel[2].'.'.$explodedLabel[3];
                    $newLabelBarcode = $explodedLabel[0].$request['kode_bahan_baku'].$explodedLabel[2].$explodedLabel[3];
                    $searchOldLabel = DB::table('labels')->select('labels.*')->where('id_bahan_baku',$id)->where('id',$newLabels->id)->pluck('id')->first();
                    if($searchOldLabel) {
                        DB::table('labels')
                        ->where('id_bahan_baku',$id)
                        ->where('id',$searchOldLabel)
                        ->update(array(
                            'label' => $newLabel,
                            'label_barcode' => $newLabelBarcode
                        ));
                        DB::table('histories')
                        ->insert([
                            'name_history'=>'Edit Code Raw Material',
                            'content_history'=>'Edit Kode Bahan Baku pada Label Incoming - '.$newLabel,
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
            $getLabelDetail = DB::table('label_details')->join('labels','labels.id','label_details.id_label')->select('label_details.*','labels.id_bahan_baku')->where('labels.id_bahan_baku',$id)->get();
            if($getLabelDetail) {
                foreach($getLabelDetail as $key => $newLabelDetails) {
                    $replaceLabelDetail = str_replace(['/'], '.', $newLabelDetails->label_detail);
                    $explodedLabelDetail = explode('.', $replaceLabelDetail);
                    $newLabelDetail = $explodedLabelDetail[0].'.'.$request['kode_bahan_baku'].'.'.$explodedLabelDetail[2].'.'.$explodedLabelDetail[3].'/'.$newLabelDetails->no_bagian;
                    $newLabelDetailBarcode = $explodedLabelDetail[0].$request['kode_bahan_baku'].$explodedLabelDetail[2].$explodedLabelDetail[3].$newLabelDetails->no_bagian;
                    $searchOldLabelDetail = DB::table('label_details')
                                            ->join('labels','labels.id','label_details.id_label')
                                            ->where('label_details.id',$newLabelDetails->id)
                                            ->where('label_details.no_bagian',$newLabelDetails->no_bagian)
                                            ->where('labels.id_bahan_baku',$id)
                                            ->pluck('label_details.id')
                                            ->first();
                    $searchOldSackLabelDetail = DB::table('label_details')
                                            ->join('labels','labels.id','label_details.id_label')
                                            ->where('label_details.id',$newLabelDetails->id)
                                            ->where('label_details.no_bagian',$newLabelDetails->no_bagian)
                                            ->where('labels.id_bahan_baku',$id)
                                            ->pluck('label_details.no_bagian')
                                            ->first();
                    if($searchOldLabelDetail && $searchOldSackLabelDetail) {
                        $input = DB::table('label_details')
                        ->join('labels','labels.id','label_details.id_label')
                        ->select('label_details.*','labels.id_bahan_baku')
                        ->where('label_details.id',$searchOldLabelDetail)
                        ->where('label_details.no_bagian',$searchOldSackLabelDetail)
                        ->where('labels.id_bahan_baku',$id)
                        ->update(array(
                                'label_details.label_detail'=>$newLabelDetail,
                                'label_details.label_detail_barcode'=>$newLabelDetailBarcode,
                                'label_details.updated_by'=>Auth::user()->id,
                                'label_details.updated_at'=>Carbon::now()
                        ));
                        DB::table('histories')
                        ->insert([
                            'name_history'=>'Edit Code Raw Material',
                            'content_history'=>'Edit Kode Bahan Baku pada Detaail Label Incoming - '.$newLabelDetail,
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
                'name_history'=>'Edit Raw Material',
                'content_history'=>'Edit Bahan Baku - '.$newName,
                'alert_history'=>'success',
                'action_history'=>'plus',
                'created_by'=>Auth::user()->id,
                'created_at'=>Carbon::now(),
                'updated_by'=>Auth::user()->id,
                'updated_at'=>Carbon::now()
            ]);
            if($editRawMaterial) {
                return json_encode(['code'=>1,'message'=>'Edit Bahan Baku berhasil. <br> Nama: '.$newName.' <br> Anda harus print ulang semua detail print yang sudah didata sebelumnya.']);
            } else if(!$$editRawMaterial) {
                return json_encode(['code'=>0,'message'=>'Nama Bahan Baku '.$newName.' gagal diedit, mohon isikan dengan sekali lagi.']);
            }
        }
    }

    public function destroy(Request $request, $id)
    {
        if ($request->ajax()) {
            $pluckId = DB::table('raw_materials')->where('id',$id)->pluck('kode_bahan_baku');
            $newDataId = str_replace(array('[','"',']'), '', $pluckId[0]);
            DB::table('histories')
            ->insert([
                'name_history'=>'Deactivate Raw Material',
                'content_history'=>'Nonaktif Bahan Baku - '.$newDataId,
                'alert_history'=>'danger',
                'action_history'=>'trash',
                'created_by'=>Auth::user()->id,
                'created_at'=>Carbon::now(),
                'updated_by'=>Auth::user()->id,
                'updated_at'=>Carbon::now()
            ]);
            /* DB::table('raw_materials')
            ->where('id', $id)
            ->orWhere('id', $request['id'])
            ->delete(); */
            $editMenuAccess = DB::table('raw_materials')
            ->where('id', $id)
            ->orWhere('id', $request['id'])
            ->update(array(
                'status' => 'Nonaktif',
                'updated_by' => Auth::user()->id,
                'updated_at' => Carbon::now()
            ));
            if($editMenuAccess) {
                return json_encode(['code'=>1,'message'=>'Hapus bahan baku berhasil.']);
            } else {
                return json_encode(['code'=>0,'message'=>'Data bahan baku gagal dihapus.']);
            }
        }
    }
}
