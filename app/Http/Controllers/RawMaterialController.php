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

class RawMaterialController extends Controller
{
    public function index()
    {
        $initialsName = Auth::user()->name;
        $name_array = explode(' ',trim($initialsName));
        $firstName = $name_array[0];
        $lastName = $name_array[count($name_array)-1];
        $countTotalRawMaterial = DB::table('raw_materials')->where('status',1)->count();
        return view('master/bahan-baku', compact(
            'firstName',
            'lastName',
            'countTotalRawMaterial'
        ));
    }

    public function get_last_id_raw_material(Request $request) {
        if ($request->ajax()) {
            $lastID = DB::table('raw_materials')->max('id');
            if ($lastID) {
                return json_encode(['code'=>1,'id'=>$lastID+1]);
            } else {
                return json_encode(['code'=>0,'id'=>'0']);
            }
        } else {
            return redirect()->back()->with('danger','Akses tidak diijinkan!');
        }
    }

    public function get_count_raw_material(Request $request) {
        if ($request->ajax()) {
            $countTotalRawMaterial = DB::table('raw_materials')->where('status',1)->count();
            if ($countTotalRawMaterial) {
                return json_encode(['code'=>1,'count'=>$countTotalRawMaterial]);
            } else {
                return json_encode(['code'=>0,'count'=>'0']);
            }
        } else {
            return redirect()->back()->with('danger','Akses tidak diijinkan!');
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
                        'raw_materials.produk_bahan_baku',
                        'raw_materials.status',
                        'raw_materials.created_at',
                        'users1.name as created_by'
                    )
                    ->where('raw_materials.status',1)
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
                    ->addColumn('produk_bahan_baku', function($row){
                        $dataRawMaterials['produk_bahan_baku'] = $row->produk_bahan_baku;
                        return view('components.master.raw-material.produk-bahan-baku', $dataRawMaterials);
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
                        $dataRawMaterials['produk_bahan_baku'] = $row->produk_bahan_baku;
                        $dataRawMaterials['status'] = $row->status;
                        return view('components.master.raw-material.button-action', $dataRawMaterials);
                    })
                    ->rawColumns(['kode_bahan_baku','nama_bahan_baku','produk_bahan_baku','keterangan','action'])
                    ->escapeColumns([])
                    ->make();
        } else {
            return redirect()->back()->with('danger','Akses tidak diijinkan!');
        }
    }

    public function create(Request $request)
    {
        //if($request->ajax()) {
            $newName = Str::squish(Str::title($request['nama_bahan_baku']));
            $newCode = Str::squish(Str::upper($request['kode_bahan_baku']));
            if(!str_contains($newCode, ' ')) {
                $oldProduct = $request['produk_bahan_baku'];
                $explodedProduct = explode(',',$oldProduct);
                $implodedProduct = implode(',',$explodedProduct);
                foreach($explodedProduct as $key=>$explodedProducts) {
                    if(str_contains($explodedProducts, ' ')) {
                        $newProductTitle[$key] = Str::squish(Str::title($explodedProducts));
                        $newProductUpper[$key] = null;
                    } else if(!str_contains($explodedProducts, ' ')) {
                        $newProductTitle[$key] = null;
                        $newProductUpper[$key] = Str::squish(Str::upper($explodedProducts));
                    } else {
                        $newProductTitle[$key] = null;
                        $newProductUpper[$key] = null;
                    }
                }
                $checkData = DB::table('raw_materials')
                    ->select('raw_materials.*')
                    ->where('raw_materials.nama_bahan_baku',$newName)
                    ->orWhere('raw_materials.kode_bahan_baku',$newCode)
                    ->first();
                $lastID = DB::table('raw_materials')->latest()->pluck('no_kode_bahan_baku')->first();
                $newNumCode = $lastID + 1;
                if($newProductTitle) {
                    $implodedProductTitle = implode(',',$newProductTitle);
                    $implodedProductUpper = implode(',',$newProductUpper);
                    $returnProduct =  $implodedProductTitle.','.$implodedProductUpper;
                    $arrayProducts = explode(',',$returnProduct);
                    $filterNullProducts = array_filter($arrayProducts);
                    $lastReturnProduct = implode(',',$filterNullProducts);
                    if(!$checkData) {
                        $addRawMaterial = DB::table('raw_materials')
                        ->insert([
                            'nama_bahan_baku'=>$newName,
                            'kode_bahan_baku'=>$newCode,
                            'no_kode_bahan_baku'=>$newNumCode,
                            'produk_bahan_baku'=>$lastReturnProduct,
                            'status'=>1,
                            'created_by'=>Auth::user()->id,
                            'created_at'=>Carbon::now(),
                            'updated_by'=>Auth::user()->id,
                            'updated_at'=>Carbon::now()
                        ]);
                        DB::table('histories')
                        ->insert([
                            'name_history'=>'Add Raw Materials',
                            'content_history'=>'Tambah Bahan Baku: '.$newCode.' - '.$newName,
                            'alert_history'=>'success',
                            'action_history'=>'plus',
                            'status'=>1,
                            'created_by'=>Auth::user()->id,
                            'created_at'=>Carbon::now(),
                            'updated_by'=>Auth::user()->id,
                            'updated_at'=>Carbon::now()
                        ]);
                        if ($addRawMaterial) {
                            return json_encode(['code'=>1,'message'=>'Tambah Bahan Baku berhasil.<br>'.$newCode.' - '.$newName]);
                        } else {
                            return json_encode(['code'=>0,'message'=>'Nama Bahan Baku '.$newCode.' - '.$newName.' gagal ditambahkan, mohon isikan dengan sekali lagi.']);
                        }
                    } else {
                        return json_encode(['code'=>2,'message'=>'Data Nama/Kode sudah ada di Database. <br>'.$newCode.' - '.$newName]);
                    }
                } else if($newProductUpper) {
                    $implodedProductTitle = implode(',',$newProductTitle);
                    $implodedProductUpper = implode(',',$newProductUpper);
                    $returnProduct =  $implodedProductTitle.','.$implodedProductUpper;
                    $arrayProducts = explode(',',$returnProduct);
                    $filterNullProducts = array_filter($arrayProducts);
                    $lastReturnProduct = implode(',',$filterNullProducts);
                    if(!$checkData) {
                        $addRawMaterial = DB::table('raw_materials')
                        ->insert([
                            'nama_bahan_baku'=>$newName,
                            'kode_bahan_baku'=>$newCode,
                            'no_kode_bahan_baku'=>$newNumCode,
                            'produk_bahan_baku'=>$lastReturnProduct,
                            'status'=>1,
                            'created_by'=>Auth::user()->id,
                            'created_at'=>Carbon::now(),
                            'updated_by'=>Auth::user()->id,
                            'updated_at'=>Carbon::now()
                        ]);
                        DB::table('histories')
                        ->insert([
                            'name_history'=>'Add Raw Materials',
                            'content_history'=>'Tambah Bahan Baku: '.$newCode.' - '.$newName,
                            'alert_history'=>'success',
                            'action_history'=>'plus',
                            'status'=>1,
                            'created_by'=>Auth::user()->id,
                            'created_at'=>Carbon::now(),
                            'updated_by'=>Auth::user()->id,
                            'updated_at'=>Carbon::now()
                        ]);
                        if ($addRawMaterial) {
                            return json_encode(['code'=>1,'message'=>'Tambah Bahan Baku berhasil.<br>'.$newCode.' - '.$newName]);
                        } else {
                            return json_encode(['code'=>0,'message'=>'Nama Bahan Baku '.$newCode.' - '.$newName.' gagal ditambahkan, mohon isikan dengan sekali lagi.']);
                        }
                    } else {
                        return json_encode(['code'=>2,'message'=>'Data Nama/Kode sudah ada di Database. <br>'.$newCode.' - '.$newName]);
                    }
                } else if($newProductTitle && $newProductUpper) {
                    $implodedProductTitle = implode(',',$newProductTitle);
                    $implodedProductUpper = implode(',',$newProductUpper);
                    $returnProduct =  $implodedProductTitle.','.$implodedProductUpper;
                    $arrayProducts = explode(',',$returnProduct);
                    $filterNullProducts = array_filter($arrayProducts);
                    $lastReturnProduct = implode(',',$filterNullProducts);
                    if(!$checkData) {
                        $addRawMaterial = DB::table('raw_materials')
                        ->insert([
                            'nama_bahan_baku'=>$newName,
                            'kode_bahan_baku'=>$newCode,
                            'no_kode_bahan_baku'=>$newNumCode,
                            'produk_bahan_baku'=>$lastReturnProduct,
                            'status'=>1,
                            'created_by'=>Auth::user()->id,
                            'created_at'=>Carbon::now(),
                            'updated_by'=>Auth::user()->id,
                            'updated_at'=>Carbon::now()
                        ]);
                        DB::table('histories')
                        ->insert([
                            'name_history'=>'Add Raw Materials',
                            'content_history'=>'Tambah Bahan Baku: '.$newCode.' - '.$newName,
                            'alert_history'=>'success',
                            'action_history'=>'plus',
                            'status'=>1,
                            'created_by'=>Auth::user()->id,
                            'created_at'=>Carbon::now(),
                            'updated_by'=>Auth::user()->id,
                            'updated_at'=>Carbon::now()
                        ]);
                        if ($addRawMaterial) {
                            return json_encode(['code'=>1,'message'=>'Tambah Bahan Baku berhasil.<br>'.$newCode.' - '.$newName]);
                        } else {
                            return json_encode(['code'=>0,'message'=>'Nama Bahan Baku '.$newCode.' - '.$newName.' gagal ditambahkan, mohon isikan dengan sekali lagi.']);
                        }
                    } else {
                        return json_encode(['code'=>2,'message'=>'Data Nama/Kode sudah ada di Database. <br>'.$newCode.' - '.$newName]);
                    }
                } else if(!$newProductTitle && !$implodedProductUpper) {
                    return json_encode(['code'=>0,'message'=>'Nama Bahan Baku '.$newCode.' - '.$newName.' gagal ditambahkan, mohon isikan dengan sekali lagi.']);
                }
            } else {
                return json_encode(['code'=>0,'message'=>'Nama Bahan Baku '.$newCode.' - '.$newName.' gagal ditambahkan, mohon isikan dengan benar. Error: Kode tidak diijinkan dengan spasi.']);
            }
        /* } else {
            return redirect()->back()->with('danger','Akses tidak diijinkan!');
        } */
    }

    public function update($id, Request $request)
    {
        if($request->ajax()) {
            $newName = Str::squish(Str::title($request['nama_bahan_baku']));
            $newCode = Str::squish(Str::upper($request['kode_bahan_baku']));
            if(!str_contains($newCode, ' ')) {
                $oldProduct = $request['produk_bahan_baku'];
                $explodedProduct = explode(',',$oldProduct);
                $implodedProduct = implode(',',$explodedProduct);
                foreach($explodedProduct as $key=>$explodedProducts) {
                    if(str_contains($explodedProducts, ' ')) {
                        $newProductTitle[$key] = Str::squish(Str::title($explodedProducts));
                        $newProductUpper[$key] = null;
                    } else if(!str_contains($explodedProducts, ' ')) {
                        $newProductTitle[$key] = null;
                        $newProductUpper[$key] = Str::squish(Str::upper($explodedProducts));
                    } else {
                        $newProductTitle[$key] = null;
                        $newProductUpper[$key] = null;
                    }
                }
                $checkData = DB::table('raw_materials')
                    ->select('raw_materials.*')
                    ->whereNot('raw_materials.id',$id)
                    ->where('raw_materials.nama_bahan_baku',$newName)
                    ->where('raw_materials.kode_bahan_baku',$newCode)
                    ->first();
                $lastID = DB::table('raw_materials')->latest()->pluck('no_kode_bahan_baku')->first();
                $newNumCode = $lastID + 1;
                if($newProductTitle) {
                    $implodedProductTitle = implode(',',$newProductTitle);
                    $implodedProductUpper = implode(',',$newProductUpper);
                    $returnProduct =  $implodedProductTitle.','.$implodedProductUpper;
                    $arrayProducts = explode(',',$returnProduct);
                    $filterNullProducts = array_filter($arrayProducts);
                    $lastReturnProduct = implode(',',$filterNullProducts);
                    if(!$checkData) {
                        $editRawMaterial = DB::table('raw_materials')
                            ->where('id', $id)
                            ->orWhere('id', $request['id'])
                            ->update(array(
                                'nama_bahan_baku'=>$newName,
                                'kode_bahan_baku'=>$newCode,
                                'produk_bahan_baku'=>$lastReturnProduct,
                                'updated_by'=>Auth::user()->id,
                                'updated_at'=>Carbon::now()
                            ));
                        $getLabel = DB::table('labels')->select('labels.*')->where('id_bahan_baku',$id)->get();
                        if($getLabel) {
                            foreach($getLabel as $key=>$newLabels) {
                                $explodedLabel = explode('.', $newLabels->label);
                                $newLabel = $explodedLabel[0].'.'.$request['kode_bahan_baku'].'.'.$explodedLabel[2].'.'.$explodedLabel[3];
                                $newLabelBarcode = $explodedLabel[0].$request['kode_bahan_baku'].$explodedLabel[2].$explodedLabel[3];
                                $searchOldLabel = DB::table('labels')->select('labels.*')->where('id_bahan_baku',$id)->where('id',$newLabels->id)->pluck('id')->first();
                                if($searchOldLabel) {
                                    DB::table('labels')
                                    ->where('id_bahan_baku',$id)
                                    ->where('id',$searchOldLabel)
                                    ->update(array(
                                        'label'=>$newLabel,
                                        'label_barcode'=>$newLabelBarcode
                                    ));
                                    DB::table('histories')
                                    ->insert([
                                        'name_history'=>'Edit Code Raw Material',
                                        'content_history'=>'Edit Kode Bahan Baku pada Label Incoming - '.$newLabel,
                                        'alert_history'=>'success',
                                        'action_history'=>'edit',
                                        'status'=>1,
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
                            foreach($getLabelDetail as $key=>$newLabelDetails) {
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
                                        'content_history'=>'Edit Kode Bahan Baku pada Detail Label Incoming - '.$newLabelDetail,
                                        'alert_history'=>'success',
                                        'action_history'=>'edit',
                                        'status'=>1,
                                        'created_by'=>Auth::user()->id,
                                        'created_at'=>Carbon::now(),
                                        'updated_by'=>Auth::user()->id,
                                        'updated_at'=>Carbon::now()
                                    ]);
                                }
                            }
                        }
                        /* $getCracking = DB::table('crackings')->join('labels','labels.id','crackings.id_label')->select('crackings.*','labels.id_bahan_baku')->where('labels.id_bahan_baku',$id)->get();
                        if($getCracking) {
                            foreach($getCracking as $key=>$newCracking) {
                                $replaceLabelCracking = str_replace(['/'], '.', $newCracking->label_cracking);
                                $explodedLabelCracking = explode('.', $replaceLabelCracking);
                                $newLabelCracking = $explodedLabelCracking[0].'.'.$request['kode_bahan_baku'].'.'.$explodedLabelCracking[2].'.'.$explodedLabelCracking[3].'/'.$newCracking->no_bagian.'/'.$explodedLabelCracking[5];
                                $newLabelCrackingBarcode = $explodedLabelCracking[0].$request['kode_bahan_baku'].$explodedLabelCracking[2].$explodedLabelCracking[3].$newCracking->no_bagian.$explodedLabelCracking[5];
                                $searchOldLabelCracking = DB::table('crackings')
                                                        ->join('labels','labels.id','crackings.id_label')
                                                        ->where('crackings.id',$newCracking->id)
                                                        ->where('crackings.no_bagian',$newCracking->no_bagian)
                                                        ->where('labels.id_bahan_baku',$id)
                                                        ->pluck('crackings.id')
                                                        ->first();
                                $searchOldSackLabelCracking = DB::table('crackings')
                                                        ->join('labels','labels.id','crackings.id_label')
                                                        ->where('crackings.id',$newCracking->id)
                                                        ->where('crackings.no_bagian',$newCracking->no_bagian)
                                                        ->where('labels.id_bahan_baku',$id)
                                                        ->pluck('crackings.no_bagian')
                                                        ->first();
                                if($searchOldLabelCracking && $searchOldSackLabelCracking) {
                                    $input = DB::table('crackings')
                                    ->join('labels','labels.id','crackings.id_label')
                                    ->select('crackings.*','labels.id_bahan_baku')
                                    ->where('crackings.id',$searchOldLabelCracking)
                                    ->where('crackings.no_bagian',$searchOldSackLabelCracking)
                                    ->where('labels.id_bahan_baku',$id)
                                    ->update(array(
                                            'crackings.label_cracking'=>$newLabelCracking,
                                            'crackings.label_cracking_barcode'=>$newLabelCrackingBarcode,
                                            'crackings.updated_by'=>Auth::user()->id,
                                            'crackings.updated_at'=>Carbon::now()
                                    ));
                                    DB::table('histories')
                                    ->insert([
                                        'name_history'=>'Edit Code Raw Material',
                                        'content_history'=>'Edit Kode Bahan Baku pada Cracking - '.$newLabelCracking,
                                        'alert_history'=>'success',
                                        'action_history'=>'edit',
                                        'status'=>1,
                                        'created_by'=>Auth::user()->id,
                                        'created_at'=>Carbon::now(),
                                        'updated_by'=>Auth::user()->id,
                                        'updated_at'=>Carbon::now()
                                    ]);
                                }
                            }
                        } */
                        DB::table('histories')
                        ->insert([
                            'name_history'=>'Edit Raw Material',
                            'content_history'=>'Edit Bahan Baku: '.$newCode.' - '.$newName,
                            'alert_history'=>'success',
                            'action_history'=>'edit',
                            'status'=>1,
                            'created_by'=>Auth::user()->id,
                            'created_at'=>Carbon::now(),
                            'updated_by'=>Auth::user()->id,
                            'updated_at'=>Carbon::now()
                        ]);
                        if ($editRawMaterial) {
                            return json_encode(['code'=>1,'message'=>'Edit Bahan Baku berhasil.<br>'.$newCode.' - '.$newName.'<br> Anda harus print ulang semua detail print yang sudah didata sebelumnya.']);
                        } else {
                            return json_encode(['code'=>0,'message'=>'Nama Bahan Baku '.$newCode.' - '.$newName.' gagal diedit, mohon isikan dengan sekali lagi.']);
                        }
                    } else {
                        return json_encode(['code'=>2,'message'=>'Data Nama/Kode sudah ada di Database. <br>'.$newCode.' - '.$newName]);
                    }
                } else if($newProductUpper) {
                    $implodedProductTitle = implode(',',$newProductTitle);
                    $implodedProductUpper = implode(',',$newProductUpper);
                    $returnProduct =  $implodedProductTitle.','.$implodedProductUpper;
                    $arrayProducts = explode(',',$returnProduct);
                    $filterNullProducts = array_filter($arrayProducts);
                    $lastReturnProduct = implode(',',$filterNullProducts);
                    if(!$checkData) {
                        $editRawMaterial = DB::table('raw_materials')
                            ->where('id', $id)
                            ->orWhere('id', $request['id'])
                            ->update(array(
                                'nama_bahan_baku'=>$newName,
                                'kode_bahan_baku'=>$newCode,
                                'produk_bahan_baku'=>$lastReturnProduct,
                                'updated_by'=>Auth::user()->id,
                                'updated_at'=>Carbon::now()
                            ));
                        $getLabel = DB::table('labels')->select('labels.*')->where('id_bahan_baku',$id)->get();
                        if($getLabel) {
                            foreach($getLabel as $key=>$newLabels) {
                                $explodedLabel = explode('.', $newLabels->label);
                                $newLabel = $explodedLabel[0].'.'.$request['kode_bahan_baku'].'.'.$explodedLabel[2].'.'.$explodedLabel[3];
                                $newLabelBarcode = $explodedLabel[0].$request['kode_bahan_baku'].$explodedLabel[2].$explodedLabel[3];
                                $searchOldLabel = DB::table('labels')->select('labels.*')->where('id_bahan_baku',$id)->where('id',$newLabels->id)->pluck('id')->first();
                                if($searchOldLabel) {
                                    DB::table('labels')
                                    ->where('id_bahan_baku',$id)
                                    ->where('id',$searchOldLabel)
                                    ->update(array(
                                        'label'=>$newLabel,
                                        'label_barcode'=>$newLabelBarcode
                                    ));
                                    DB::table('histories')
                                    ->insert([
                                        'name_history'=>'Edit Code Raw Material',
                                        'content_history'=>'Edit Kode Bahan Baku pada Label Incoming - '.$newLabel,
                                        'alert_history'=>'success',
                                        'action_history'=>'edit',
                                        'status'=>1,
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
                            foreach($getLabelDetail as $key=>$newLabelDetails) {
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
                                        'content_history'=>'Edit Kode Bahan Baku pada Detail Label Incoming - '.$newLabelDetail,
                                        'alert_history'=>'success',
                                        'action_history'=>'edit',
                                        'status'=>1,
                                        'created_by'=>Auth::user()->id,
                                        'created_at'=>Carbon::now(),
                                        'updated_by'=>Auth::user()->id,
                                        'updated_at'=>Carbon::now()
                                    ]);
                                }
                            }
                        }
                        /* $getCracking = DB::table('crackings')->join('labels','labels.id','crackings.id_label')->select('crackings.*','labels.id_bahan_baku')->where('labels.id_bahan_baku',$id)->get();
                        if($getCracking) {
                            foreach($getCracking as $key=>$newCracking) {
                                $replaceLabelCracking = str_replace(['/'], '.', $newCracking->label_cracking);
                                $explodedLabelCracking = explode('.', $replaceLabelCracking);
                                $newLabelCracking = $explodedLabelCracking[0].'.'.$request['kode_bahan_baku'].'.'.$explodedLabelCracking[2].'.'.$explodedLabelCracking[3].'/'.$newCracking->no_bagian.'/'.$explodedLabelCracking[5];
                                $newLabelCrackingBarcode = $explodedLabelCracking[0].$request['kode_bahan_baku'].$explodedLabelCracking[2].$explodedLabelCracking[3].$newCracking->no_bagian.$explodedLabelCracking[5];
                                $searchOldLabelCracking = DB::table('crackings')
                                                        ->join('labels','labels.id','crackings.id_label')
                                                        ->where('crackings.id',$newCracking->id)
                                                        ->where('crackings.no_bagian',$newCracking->no_bagian)
                                                        ->where('labels.id_bahan_baku',$id)
                                                        ->pluck('crackings.id')
                                                        ->first();
                                $searchOldSackLabelCracking = DB::table('crackings')
                                                        ->join('labels','labels.id','crackings.id_label')
                                                        ->where('crackings.id',$newCracking->id)
                                                        ->where('crackings.no_bagian',$newCracking->no_bagian)
                                                        ->where('labels.id_bahan_baku',$id)
                                                        ->pluck('crackings.no_bagian')
                                                        ->first();
                                if($searchOldLabelCracking && $searchOldSackLabelCracking) {
                                    $input = DB::table('crackings')
                                    ->join('labels','labels.id','crackings.id_label')
                                    ->select('crackings.*','labels.id_bahan_baku')
                                    ->where('crackings.id',$searchOldLabelCracking)
                                    ->where('crackings.no_bagian',$searchOldSackLabelCracking)
                                    ->where('labels.id_bahan_baku',$id)
                                    ->update(array(
                                            'crackings.label_cracking'=>$newLabelCracking,
                                            'crackings.label_cracking_barcode'=>$newLabelCrackingBarcode,
                                            'crackings.updated_by'=>Auth::user()->id,
                                            'crackings.updated_at'=>Carbon::now()
                                    ));
                                    DB::table('histories')
                                    ->insert([
                                        'name_history'=>'Edit Code Raw Material',
                                        'content_history'=>'Edit Kode Bahan Baku pada Cracking - '.$newLabelCracking,
                                        'alert_history'=>'success',
                                        'action_history'=>'edit',
                                        'status'=>1,
                                        'created_by'=>Auth::user()->id,
                                        'created_at'=>Carbon::now(),
                                        'updated_by'=>Auth::user()->id,
                                        'updated_at'=>Carbon::now()
                                    ]);
                                }
                            }
                        } */
                        DB::table('histories')
                        ->insert([
                            'name_history'=>'Edit Raw Material',
                            'content_history'=>'Edit Bahan Baku: '.$newCode.' - '.$newName,
                            'alert_history'=>'success',
                            'action_history'=>'edit',
                            'status'=>1,
                            'created_by'=>Auth::user()->id,
                            'created_at'=>Carbon::now(),
                            'updated_by'=>Auth::user()->id,
                            'updated_at'=>Carbon::now()
                        ]);
                        if ($editRawMaterial) {
                            return json_encode(['code'=>1,'message'=>'Edit Bahan Baku berhasil.<br>'.$newCode.' - '.$newName.'<br> Anda harus print ulang semua detail print yang sudah didata sebelumnya.']);
                        } else {
                            return json_encode(['code'=>0,'message'=>'Nama Bahan Baku '.$newCode.' - '.$newName.' gagal diedit, mohon isikan dengan sekali lagi.']);
                        }
                    } else {
                        return json_encode(['code'=>2,'message'=>'Data Nama/Kode sudah ada di Database. <br>'.$newCode.' - '.$newName]);
                    }
                } else if($newProductTitle && $newProductUpper) {
                    $implodedProductTitle = implode(',',$newProductTitle);
                    $implodedProductUpper = implode(',',$newProductUpper);
                    $returnProduct =  $implodedProductTitle.','.$implodedProductUpper;
                    $arrayProducts = explode(',',$returnProduct);
                    $filterNullProducts = array_filter($arrayProducts);
                    $lastReturnProduct = implode(',',$filterNullProducts);
                    if(!$checkData) {
                        $editRawMaterial = DB::table('raw_materials')
                            ->where('id', $id)
                            ->orWhere('id', $request['id'])
                            ->update(array(
                                'nama_bahan_baku'=>$newName,
                                'kode_bahan_baku'=>$newCode,
                                'produk_bahan_baku'=>$lastReturnProduct,
                                'updated_by'=>Auth::user()->id,
                                'updated_at'=>Carbon::now()
                            ));
                        $getLabel = DB::table('labels')->select('labels.*')->where('id_bahan_baku',$id)->get();
                        if($getLabel) {
                            foreach($getLabel as $key=>$newLabels) {
                                $explodedLabel = explode('.', $newLabels->label);
                                $newLabel = $explodedLabel[0].'.'.$request['kode_bahan_baku'].'.'.$explodedLabel[2].'.'.$explodedLabel[3];
                                $newLabelBarcode = $explodedLabel[0].$request['kode_bahan_baku'].$explodedLabel[2].$explodedLabel[3];
                                $searchOldLabel = DB::table('labels')->select('labels.*')->where('id_bahan_baku',$id)->where('id',$newLabels->id)->pluck('id')->first();
                                if($searchOldLabel) {
                                    DB::table('labels')
                                    ->where('id_bahan_baku',$id)
                                    ->where('id',$searchOldLabel)
                                    ->update(array(
                                        'label'=>$newLabel,
                                        'label_barcode'=>$newLabelBarcode
                                    ));
                                    DB::table('histories')
                                    ->insert([
                                        'name_history'=>'Edit Code Raw Material',
                                        'content_history'=>'Edit Kode Bahan Baku pada Label Incoming - '.$newLabel,
                                        'alert_history'=>'success',
                                        'action_history'=>'edit',
                                        'status'=>1,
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
                            foreach($getLabelDetail as $key=>$newLabelDetails) {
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
                                        'content_history'=>'Edit Kode Bahan Baku pada Detail Label Incoming - '.$newLabelDetail,
                                        'alert_history'=>'success',
                                        'action_history'=>'edit',
                                        'status'=>1,
                                        'created_by'=>Auth::user()->id,
                                        'created_at'=>Carbon::now(),
                                        'updated_by'=>Auth::user()->id,
                                        'updated_at'=>Carbon::now()
                                    ]);
                                }
                            }
                        }
                        /* $getCracking = DB::table('crackings')->join('labels','labels.id','crackings.id_label')->select('crackings.*','labels.id_bahan_baku')->where('labels.id_bahan_baku',$id)->get();
                        if($getCracking) {
                            foreach($getCracking as $key=>$newCracking) {
                                $replaceLabelCracking = str_replace(['/'], '.', $newCracking->label_cracking);
                                $explodedLabelCracking = explode('.', $replaceLabelCracking);
                                $newLabelCracking = $explodedLabelCracking[0].'.'.$request['kode_bahan_baku'].'.'.$explodedLabelCracking[2].'.'.$explodedLabelCracking[3].'/'.$newCracking->no_bagian.'/'.$explodedLabelCracking[5];
                                $newLabelCrackingBarcode = $explodedLabelCracking[0].$request['kode_bahan_baku'].$explodedLabelCracking[2].$explodedLabelCracking[3].$newCracking->no_bagian.$explodedLabelCracking[5];
                                $searchOldLabelCracking = DB::table('crackings')
                                                        ->join('labels','labels.id','crackings.id_label')
                                                        ->where('crackings.id',$newCracking->id)
                                                        ->where('crackings.no_bagian',$newCracking->no_bagian)
                                                        ->where('labels.id_bahan_baku',$id)
                                                        ->pluck('crackings.id')
                                                        ->first();
                                $searchOldSackLabelCracking = DB::table('crackings')
                                                        ->join('labels','labels.id','crackings.id_label')
                                                        ->where('crackings.id',$newCracking->id)
                                                        ->where('crackings.no_bagian',$newCracking->no_bagian)
                                                        ->where('labels.id_bahan_baku',$id)
                                                        ->pluck('crackings.no_bagian')
                                                        ->first();
                                if($searchOldLabelCracking && $searchOldSackLabelCracking) {
                                    $input = DB::table('crackings')
                                    ->join('labels','labels.id','crackings.id_label')
                                    ->select('crackings.*','labels.id_bahan_baku')
                                    ->where('crackings.id',$searchOldLabelCracking)
                                    ->where('crackings.no_bagian',$searchOldSackLabelCracking)
                                    ->where('labels.id_bahan_baku',$id)
                                    ->update(array(
                                            'crackings.label_cracking'=>$newLabelCracking,
                                            'crackings.label_cracking_barcode'=>$newLabelCrackingBarcode,
                                            'crackings.updated_by'=>Auth::user()->id,
                                            'crackings.updated_at'=>Carbon::now()
                                    ));
                                    DB::table('histories')
                                    ->insert([
                                        'name_history'=>'Edit Code Raw Material',
                                        'content_history'=>'Edit Kode Bahan Baku pada Cracking - '.$newLabelCracking,
                                        'alert_history'=>'success',
                                        'action_history'=>'edit',
                                        'status'=>1,
                                        'created_by'=>Auth::user()->id,
                                        'created_at'=>Carbon::now(),
                                        'updated_by'=>Auth::user()->id,
                                        'updated_at'=>Carbon::now()
                                    ]);
                                }
                            }
                        } */
                        DB::table('histories')
                        ->insert([
                            'name_history'=>'Edit Raw Material',
                            'content_history'=>'Edit Bahan Baku: '.$newCode.' - '.$newName,
                            'alert_history'=>'success',
                            'action_history'=>'edit',
                            'status'=>1,
                            'created_by'=>Auth::user()->id,
                            'created_at'=>Carbon::now(),
                            'updated_by'=>Auth::user()->id,
                            'updated_at'=>Carbon::now()
                        ]);
                        if ($editRawMaterial) {
                            return json_encode(['code'=>1,'message'=>'Edit Bahan Baku berhasil.<br>'.$newCode.' - '.$newName.'<br> Anda harus print ulang semua detail print yang sudah didata sebelumnya.']);
                        } else {
                            return json_encode(['code'=>0,'message'=>'Nama Bahan Baku '.$newCode.' - '.$newName.' gagal diedit, mohon isikan dengan sekali lagi.']);
                        }
                    } else {
                        return json_encode(['code'=>2,'message'=>'Data Nama/Kode sudah ada di Database. <br>'.$newCode.' - '.$newName]);
                    }
                } else if(!$newProductTitle && !$implodedProductUpper) {
                    return json_encode(['code'=>0,'message'=>'Nama Bahan Baku '.$newCode.' - '.$newName.' gagal ditambahkan, mohon isikan dengan sekali lagi.']);
                }
            } else {
                return json_encode(['code'=>0,'message'=>'Nama Bahan Baku '.$newCode.' - '.$newName.' gagal diupdate, mohon isikan dengan benar. Error: Kode tidak diijinkan dengan spasi.']);
            }
        } else {
            return redirect()->back()->with('danger','Akses tidak diijinkan!');
        }
    }

    public function destroy(Request $request, $id)
    {
        if ($request->ajax()) {
            $newCode = DB::table('raw_materials')->where('id',$id)->pluck('kode_bahan_baku')->first();
            $newName = DB::table('raw_materials')->where('id',$id)->pluck('nama_bahan_baku')->first();
            $checkDataLabel = DB::table('labels')->where('id_bahan_baku',$id)->first();
            if(!$checkDataLabel) {
                DB::table('histories')
                ->insert([
                    'name_history'=>'Deactivate Raw Material',
                    'content_history'=>'Nonaktif Bahan Baku: '.$newCode.' - '.$newName,
                    'alert_history'=>'danger',
                    'action_history'=>'trash',
                    'status'=>1,
                    'created_by'=>Auth::user()->id,
                    'created_at'=>Carbon::now(),
                    'updated_by'=>Auth::user()->id,
                    'updated_at'=>Carbon::now()
                ]);
                /* DB::table('raw_materials')
                ->where('id', $id)
                ->orWhere('id', $request['id'])
                ->delete(); */
                $deleteRawMaterial = DB::table('raw_materials')
                ->where('id', $id)
                ->orWhere('id', $request['id'])
                ->update(array(
                    'status'=>0,
                    'updated_by'=>Auth::user()->id,
                    'updated_at'=>Carbon::now()
                ));
                if ($deleteRawMaterial) {
                    return json_encode(['code'=>1,'message'=>'Hapus Bahan Baku berhasil.<br>'.$newCode.' - '.$newName]);
                } else {
                    return json_encode(['code'=>0,'message'=>'Nama Bahan Baku '.$newCode.' - '.$newName.' gagal dihapus, mohon isikan dengan sekali lagi.']);
                }
            } else {
                return json_encode(['code'=>2,'message'=>'Data Terhubung dalam Label Incoming. <br>'.$newCode.' - '.$newName]);
            }
        } else {
            return redirect()->back()->with('danger','Akses tidak diijinkan!');
        }
    }
}
