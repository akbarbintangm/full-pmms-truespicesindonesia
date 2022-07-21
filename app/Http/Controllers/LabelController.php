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
use Intervention\Image\ImageManager;

class LabelController extends Controller
{
    public function index()
    {
        $countTotalLabel = DB::table('labels')->count();
        $lastID = DB::table('labels')->orderBy('id', 'DESC')->first();
        $allLabels = DB::table('labels')
            ->join('users as users1', 'users1.id', 'labels.created_by')
            ->select('labels.*', 'users1.name as created_by')
            ->get();;
        $listRawMaterial = DB::table('raw_materials')->get();
        $listSupplier = DB::table('suppliers')->get();
        $listRawMaterials = DB::table('raw_materials')->get();
        $listSuppliers = DB::table('suppliers')->get();
        return view('label/label-print', compact(
            'countTotalLabel',
            'lastID',
            'allLabels',
            'listRawMaterial',
            'listSupplier',
            'listRawMaterials',
            'listSuppliers'
        ));
    }

    public function create(Request $request)
    {
        /* Validate */
        $validated = $request->validate([
            'berat_estimasi' => 'required|max:255',
            'no_po' => 'required|max:255',
            'bahan_baku' => 'required|max:255',
            'supplier' => 'required|max:255',
        ], [
            'berat_estimasi' => 'required|max:255',
            'no_po' => 'required|max:255',
            'bahan_baku' => 'required|max:255',
            'supplier' => 'required|max:255',
        ]);

        /* Converting to Text */
        $label = 'X' . '.' . $validated['bahan_baku'] . '.' . $validated['supplier'] . '.' . $validated['no_po'];
        $label_barcode = 'X' . $validated['bahan_baku'] . $validated['supplier'] . $validated['no_po'];

        /* Fetch data Supplier & Raw Material from code select */
        $raw_material = DB::table('raw_materials')->where('kode_bahan_baku', $validated['bahan_baku'])->pluck('id')->first();
        $supplier = DB::table('suppliers')->where('kode_supplier', $validated['supplier'])->pluck('id')->first();

        // Insert to DB
        DB::table('labels')
            ->insert([
                'label' => $label,
                'label_barcode' => $label_barcode,
                'berat_estimasi' => $validated['berat_estimasi'],
                'no_po' => $validated['no_po'],
                'id_bahan_baku' => $raw_material,
                'id_supplier' => $supplier,
                'created_by' => Auth::user()->id,
                'created_at' => Carbon::now(),
                'updated_by' => Auth::user()->id,
                'updated_at' => Carbon::now()
            ]);

        /* Fetch Row */
        $labels = DB::table('labels')->where('label', $label)->pluck('id')->first();
        $no_bagian = 1;
        $label_detail = $label . '/' . $no_bagian;
        $label_detail_barcode = $label_barcode . $no_bagian;

        // Insert to DB
        DB::table('label_details')
            ->insert([
                'id_label' => $labels,
                'no_bagian' => $no_bagian,
                'berat_bruto' => 0,
                'berat_sak' => 0,
                'berat_netto' => 0,
                'label_detail' => $label_detail,
                'label_detail_barcode' => $label_detail_barcode,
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

        return redirect()->route('label-print')->with('success', 'Tambah Label berhasil.');
    }

    public function update(Request $request, $id)
    {
        /* Validate */
        $validated = $request->validate([
            'berat_estimasi' => 'required|max:255',
            'no_po' => 'required|max:255',
            'bahan_baku' => 'required|max:255',
            'supplier' => 'required|max:255',
        ], [
            'berat_estimasi' => 'required|max:255',
            'no_po' => 'required|max:255',
            'bahan_baku' => 'required|max:255',
            'supplier' => 'required|max:255',
        ]);

        /* Converting to Text */
        $label = 'X' . '.' . $validated['bahan_baku'] . '.' . $validated['supplier'] . '.' . $validated['no_po'];
        $label_barcode = 'X' . $validated['bahan_baku'] . $validated['supplier'] . $validated['no_po'];

        /* Fetch data Supplier & Raw Material from code select */
        $raw_material = DB::table('raw_materials')->where('kode_bahan_baku', $validated['bahan_baku'])->pluck('id')->first();
        $supplier = DB::table('suppliers')->where('kode_supplier', $validated['supplier'])->pluck('id')->first();

        // Insert to DB
        DB::table('labels')
            ->where('id', $id)
            ->update(array(
                'label' => $label,
                'label_barcode' => $label_barcode,
                'berat_estimasi' => $validated['berat_estimasi'],
                'no_po' => $validated['no_po'],
                'id_bahan_baku' => $raw_material,
                'id_supplier' => $supplier,
                'created_by' => Auth::user()->id,
                'created_at' => Carbon::now(),
                'updated_by' => Auth::user()->id,
                'updated_at' => Carbon::now()
            ));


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

        return redirect()->route('label-print')->with('success', 'Edit Label berhasil.');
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
        DB::table('labels')
            ->where('labels.id', $id)
            ->delete();

        DB::table('label_details')
            ->where('label_details.id_label', $id)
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

        return back()->with(['success' => 'Data Label berhasil dihapus.']);
    }

    public function detail(Request $request, $id)
    {
        $dataLabel = DB::table('labels')
            ->join('raw_materials', 'raw_materials.id', 'labels.id_bahan_baku')
            ->join('suppliers', 'suppliers.id', 'labels.id_supplier')
            ->join('users as users1', 'users1.id', 'labels.created_by')
            ->select('raw_materials.*', 'suppliers.*', 'labels.*', 'users1.name as created_by')
            ->where('labels.id', $id)
            ->first();
        $dataDetailLabel = DB::table('label_details')
            ->join('labels', 'labels.id', 'label_details.id_label')
            ->select('label_details.*', 'labels.*')
            ->where('label_details.id_label', $id)
            ->get();
        return view('label/detail-label-print', compact(
            'dataLabel',
            'dataDetailLabel'
        ));
    }

    public function print_label(Request $request, $id, $sid)
    {
        $printDetailLabel = DB::table('label_details')
            ->where('label_details.id_label', $id)
            ->where('label_details.no_bagian', $sid)
            ->first();
        return view('label/print-label', compact(
            'printDetailLabel'
        ));
    }
}
