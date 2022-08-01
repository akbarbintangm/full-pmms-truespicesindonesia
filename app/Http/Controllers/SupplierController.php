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
use Intervention\Image\ImageManager;

class SupplierController extends Controller
{
    public function index()
    {
        $initialsName = Auth::user()->name;
        $name_array = explode(' ',trim($initialsName));
        $firstName = $name_array[0];
        $lastName = $name_array[count($name_array)-1];

        $countTotalSupplier = DB::table('suppliers')->count();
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

    public function create(Request $request)
    {
        /* Validate */
        $validated = $request->validate([
            'nama_supplier' => 'required|max:255',
            'kode_supplier' => 'required|max:255',
            'no_kode_supplier' => 'required'
        ], [
            'nama_supplier' => 'The Field is required',
            'kode_supplier' => 'The Field is required',
            'no_kode_supplier' => 'The Field is required'
        ]);

        // Insert to DB
        DB::table('suppliers')
            ->insert([
                'nama_supplier' => $validated['nama_supplier'],
                'kode_supplier' => $validated['kode_supplier'],
                'no_kode_supplier' => $validated['no_kode_supplier'],
                'created_by' => Auth::user()->id,
                'created_at' => Carbon::now(),
                'updated_by' => Auth::user()->id,
                'updated_at' => Carbon::now()
            ]);


        /* Insert to History */
        /* DB::table('histories')
        ->insert([
            'name_history'=>'Success Register Account',
            'content_history'=>'Not Verified',
            'created_by'=>$newData,
            'created_at'=>Carbon::now(),
            'updated_by'=>$newData,
            'updated_at'=>Carbon::now()
        ]); */

        return redirect()->route('supplier')->with('success', 'Tambah Supplier berhasil.');
    }

    /* public function confirm($id)
    {
        // Update to DB
        DB::table('suppliers')
        ->where('id',$id)
        ->update(array(
            'status'=>'Aktif',
            'created_by'=>Auth::supplier()->id,
            'created_at'=>Carbon::now(),
            'updated_by'=>Auth::supplier()->id,
            'updated_at'=>Carbon::now()
        ));
        return redirect()->route('supplier')->with('success', 'Data berhasil dikonfirmasi.');
    }

    public function unconfirm($id)
    {
        // Update to DB
        DB::table('suppliers')
        ->where('id',$id)
        ->update(array(
            'status'=>'Nonaktif',
            'created_by'=>Auth::supplier()->id,
            'created_at'=>Carbon::now(),
            'updated_by'=>Auth::supplier()->id,
            'updated_at'=>Carbon::now()
        ));
        return redirect()->route('supplier')->with('success', 'Data berhasil dibatal konfirmasi.');
    } */

    public function update($id, Request $request)
    {
        $validated = $request->validate([
            'nama_supplier' => 'required|max:255',
            'kode_supplier' => 'required|max:255',
            'no_kode_supplier' => 'required',
        ], [
            'nama_supplier' => 'The Field is required',
            'kode_supplier' => 'The Field is required',
            'no_kode_supplier' => 'The Field is required',
        ]);
        DB::table('suppliers')
            ->where('id', $id)
            ->update(array(
                'nama_supplier' => $validated['nama_supplier'],
                'kode_supplier' => $validated['kode_supplier'],
                'no_kode_supplier' => $validated['no_kode_supplier'],
                'created_by' => Auth::user()->id,
                'created_at' => Carbon::now(),
                'updated_by' => Auth::user()->id,
                'updated_at' => Carbon::now()
            ));
        $getLabel = DB::table('labels')->select('labels.*')->where('id_supplier',$id)->get();
        foreach($getLabel as $key => $newLabels) {
            $explodedLabel = explode('.', $newLabels->label);
            $newLabel = $explodedLabel[0].'.'.$explodedLabel[1].'.'.$validated['kode_supplier'].'.'.$explodedLabel[3];
            $newLabelBarcode = $explodedLabel[0].$explodedLabel[1].$validated['kode_supplier'].$explodedLabel[3];
            $searchOldLabel = DB::table('labels')->select('labels.*')->where('id_supplier',$id)->where('id',$newLabels->id)->pluck('id')->first();
            if($searchOldLabel) {
                DB::table('labels')
                ->where('id_supplier',$id)
                ->where('id',$searchOldLabel)
                ->update(array(
                    'label' => $newLabel,
                    'label_barcode' => $newLabelBarcode
                ));
            }
        }
        $getLabelDetail = DB::table('label_details')->join('labels','labels.id','label_details.id_label')->select('label_details.*','labels.id_supplier')->where('labels.id_supplier',$id)->get();
        foreach($getLabelDetail as $key => $newLabelDetails) {
            $replaceLabelDetail = str_replace(['/'], '.', $newLabelDetails->label_detail);
            $explodedLabelDetail = explode('.', $replaceLabelDetail);
            $newLabelDetail = $explodedLabelDetail[0].'.'.$explodedLabelDetail[1].'.'.$validated['kode_supplier'].'.'.$explodedLabelDetail[3].'/'.$newLabelDetails->no_bagian;
            $newLabelDetailBarcode = $explodedLabelDetail[0].$explodedLabelDetail[1].$validated['kode_supplier'].$explodedLabelDetail[3].$newLabelDetails->no_bagian;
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
            }
        }
        return redirect()->route('supplier')->with('success', 'Data Supplier berhasil diedit. Anda harus print ulang semua detail print yang sudah didata sebelumnya.');
    }

    public function destroy($id)
    {
        /* Insert to History */
        /* DB::table('histories')
        ->insert([
            'name_history'=>'Admin has changed the Products Information',
            'content_history'=>'All product created by '.$newOldEmailProfile,
            'created_by'=>Auth::supplier()->id,
            'created_at'=>Carbon::now(),
            'updated_by'=>Auth::supplier()->id,
            'updated_at'=>Carbon::now()
        ]); */

        /* Delete Row from DB */
        /* DB::table('histories')
        ->where('histories.created_by', Auth::supplier()->id)
        ->where('histories.updated_by', Auth::supplier()->id)
        ->delete(); */

        /* Delete Row from DB */
        DB::table('suppliers')
            ->where('suppliers.id', $id)
            ->delete();

        /* Insert to History */
        /* DB::table('histories')
        ->insert([
            'name_history'=>$newOldEmailProfile.' Deleted Account',
            'content_history'=>'History and Files has been deleted.',
            'created_by'=>Auth::supplier()->id,
            'created_at'=>Carbon::now(),
            'updated_by'=>Auth::supplier()->id,
            'updated_at'=>Carbon::now()
        ]); */

        return back()->with(['success' => 'Data Supplier berhasil dihapus.']);
    }
}
