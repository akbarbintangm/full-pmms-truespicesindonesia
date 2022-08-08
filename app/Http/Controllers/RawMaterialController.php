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

class RawMaterialController extends Controller
{
    public function index()
    {
        $initialsName = Auth::user()->name;
        $name_array = explode(' ',trim($initialsName));
        $firstName = $name_array[0];
        $lastName = $name_array[count($name_array)-1];
        $countTotalRawMaterial = DB::table('raw_materials')->count();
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

    public function create(Request $request)
    {
        $validated = $request->validate([
            'nama_bahan_baku' => 'required|max:255',
            'kode_bahan_baku' => 'required|max:255',
            'no_kode_bahan_baku' => 'required',
        ], [
            'nama_bahan_baku' => 'The Field is required',
            'kode_bahan_baku' => 'The Field is required',
            'no_kode_bahan_baku' => 'The Field is required',
        ]);
        DB::table('raw_materials')
            ->insert([
                'nama_bahan_baku' => $validated['nama_bahan_baku'],
                'kode_bahan_baku' => $validated['kode_bahan_baku'],
                'no_kode_bahan_baku' =>$validated['no_kode_bahan_baku'],
                'created_by' => Auth::user()->id,
                'created_at' => Carbon::now(),
                'updated_by' => Auth::user()->id,
                'updated_at' => Carbon::now()
            ]);
        /* DB::table('histories')
        ->insert([
            'name_history'=>'Success Register Account',
            'content_history'=>'Not Verified',
            'created_by'=>$newData,
            'created_at'=>Carbon::now(),
            'updated_by'=>$newData,
            'updated_at'=>Carbon::now()
        ]); */

        return redirect()->route('bahan-baku')->with('success', 'Tambah Bahan Baku berhasil.');
    }

    /* public function confirm($id)
    {
        DB::table('raw_materials')
        ->where('id',$id)
        ->update(array(
            'status'=>'Aktif',
            'created_by'=>Auth::supplier()->id,
            'created_at'=>Carbon::now(),
            'updated_by'=>Auth::supplier()->id,
            'updated_at'=>Carbon::now()
        ));
        return redirect()->route('bahan-baku')->with('success', 'Data berhasil dikonfirmasi.');
    }

    public function unconfirm($id)
    {
        DB::table('raw_materials')
        ->where('id',$id)
        ->update(array(
            'status'=>'Nonaktif',
            'created_by'=>Auth::supplier()->id,
            'created_at'=>Carbon::now(),
            'updated_by'=>Auth::supplier()->id,
            'updated_at'=>Carbon::now()
        ));
        return redirect()->route('bahan-baku')->with('success', 'Data berhasil dibatal konfirmasi.');
    } */

    public function update($id, Request $request)
    {
        $validated = $request->validate([
            'nama_bahan_baku' => 'required|max:255',
            'kode_bahan_baku' => 'required|max:255',
            'no_kode_bahan_baku' => 'required|max:255',
        ], [
            'nama_bahan_baku' => 'The Field is required',
            'kode_bahan_baku' => 'The Field is required',
            'no_kode_bahan_baku' => 'The Field is required',
        ]);
        DB::table('raw_materials')
        ->where('id', $id)
        ->update(array(
            'nama_bahan_baku' => $validated['nama_bahan_baku'],
            'kode_bahan_baku' => $validated['kode_bahan_baku'],
            'no_kode_bahan_baku' =>$validated['no_kode_bahan_baku'],
            'created_by' => Auth::user()->id,
            'created_at' => Carbon::now(),
            'updated_by' => Auth::user()->id,
            'updated_at' => Carbon::now()
        ));
        $getLabel = DB::table('labels')->select('labels.*')->where('id_bahan_baku',$id)->get();
        foreach($getLabel as $key => $newLabels) {
            $explodedLabel = explode('.', $newLabels->label);
            $newLabel = $explodedLabel[0].'.'.$validated['kode_bahan_baku'].'.'.$explodedLabel[2].'.'.$explodedLabel[3];
            $newLabelBarcode = $explodedLabel[0].$validated['kode_bahan_baku'].$explodedLabel[2].$explodedLabel[3];
            $searchOldLabel = DB::table('labels')->select('labels.*')->where('id_bahan_baku',$id)->where('id',$newLabels->id)->pluck('id')->first();
            if($searchOldLabel) {
                DB::table('labels')
                ->where('id_bahan_baku',$id)
                ->where('id',$searchOldLabel)
                ->update(array(
                    'label' => $newLabel,
                    'label_barcode' => $newLabelBarcode
                ));
            }
        }
        $getLabelDetail = DB::table('label_details')->join('labels','labels.id','label_details.id_label')->select('label_details.*','labels.id_bahan_baku')->where('labels.id_bahan_baku',$id)->get();
        foreach($getLabelDetail as $key => $newLabelDetails) {
            $replaceLabelDetail = str_replace(['/'], '.', $newLabelDetails->label_detail);
            $explodedLabelDetail = explode('.', $replaceLabelDetail);
            $newLabelDetail = $explodedLabelDetail[0].'.'.$validated['kode_bahan_baku'].'.'.$explodedLabelDetail[2].'.'.$explodedLabelDetail[3].'/'.$newLabelDetails->no_bagian;
            $newLabelDetailBarcode = $explodedLabelDetail[0].$validated['kode_bahan_baku'].$explodedLabelDetail[2].$explodedLabelDetail[3].$newLabelDetails->no_bagian;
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
            }
        }
        return redirect()->route('bahan-baku')->with('success', 'Data Bahan Baku berhasil diedit. Anda harus print ulang semua detail print yang sudah didata sebelumnya.');
    }

    public function destroy($id)
    {
        /* DB::table('histories')
        ->insert([
            'name_history'=>'Admin has changed the Products Information',
            'content_history'=>'All product created by '.$newOldEmailProfile,
            'created_by'=>Auth::supplier()->id,
            'created_at'=>Carbon::now(),
            'updated_by'=>Auth::supplier()->id,
            'updated_at'=>Carbon::now()
        ]); */
        /* DB::table('histories')
        ->where('histories.created_by', Auth::supplier()->id)
        ->where('histories.updated_by', Auth::supplier()->id)
        ->delete(); */
        DB::table('raw_materials')
            ->where('raw_materials.id', $id)
            ->delete();
        /* DB::table('histories')
        ->insert([
            'name_history'=>$newOldEmailProfile.' Deleted Account',
            'content_history'=>'History and Files has been deleted.',
            'created_by'=>Auth::supplier()->id,
            'created_at'=>Carbon::now(),
            'updated_by'=>Auth::supplier()->id,
            'updated_at'=>Carbon::now()
        ]); */
        return back()->with(['success' => 'Data Bahan Baku berhasil dihapus.']);
    }

    public function berat_sak()
    {
        $initialsName = Auth::user()->name;
        $name_array = explode(' ', trim($initialsName));
        $firstName = $name_array[0];
        $lastName = $name_array[count($name_array) - 1];
        return view('master/berat-sak', compact('firstName',
            'lastName'));
    }
}
