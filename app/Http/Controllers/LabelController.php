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

    public function create(Request $request)
    {
        /* Validate */
        $validated = $request->validate([
            'berat_estimasi' => 'required|max:255',
            'no_po' => 'required|max:255',
            'bahan_baku' => 'required|max:255',
            'supplier' => 'required|max:255',
        ],[
            'berat_estimasi' => 'This Field is Required',
            'no_po' => 'This Field is Required',
            'bahan_baku' => 'This Field is Required',
            'supplier' => 'This Field is Required',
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
        /* DB::table('label_details')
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
            ]); */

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
            'berat_estimasi' => 'required',
            'no_po' => 'required',
            'bahan_baku' => 'required',
            'supplier' => 'required',
        ],[
            'berat_estimasi' => 'This Field is Required',
            'no_po' => 'This Field is Required',
            'bahan_baku' => 'This Field is Required',
            'supplier' => 'This Field is Required',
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
        $initialsName = Auth::user()->name;
        $name_array = explode(' ',trim($initialsName));
        $firstName = $name_array[0];
        $lastName = $name_array[count($name_array)-1];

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
                'labels.*')
            ->where('label_details.id_label', $id)
            ->get();

        return view('label/detail-label-print', compact(
            'firstName',
            'lastName',
            'countTotalSackWeight',
            'countTotalDetailLabel',
            'countTotalWeightEstimation',
            'dataLabel',
            'dataDetailLabel'
        ));
    }

    public function save_detail(Request $request, $id)
    {
        return redirect()->route('transfer-produksi')->with('success', 'Tambah Incoming Bahan Baku dan Print Label selesai, Silahkan isi form Transfer Produksi.');
    }

    public function save_print_label(Request $request, $id, $sid)
    {
        if($request->ajax()) {
            /* Fetch Row Labels */
            $id_labels = DB::table('labels')->where('id',$id)->pluck('id')->first();
            $labels = DB::table('labels')->where('id',$id)->pluck('label')->first();
            $labels_barcodes = DB::table('labels')->where('id',$id)->pluck('label_barcode')->first();

            /* Fetch Row Label Detail */
            $labels_details_data = DB::table('label_details')->where('id_label',$id)->where('no_bagian',$sid)->first();

            if(!$labels_details_data) {
                $label_detail = $labels.'/'.$sid;
                $label_detail_barcode = $labels_barcodes.$sid;

                // Insert to DB for new data labels detail
                $label_detail_save = DB::table('label_details')
                ->insert([
                    'id_label'=>$id,
                    'no_bagian'=>$sid,
                    'berat_bruto'=>$request['berat_bruto'],
                    'berat_sak'=>$request['berat_sak'],
                    'berat_netto'=>$request['berat_netto'],
                    'label_detail'=>$label_detail,
                    'label_detail_barcode'=>$label_detail_barcode,
                    'created_by'=>Auth::user()->id,
                    'created_at'=>Carbon::now(),
                    'updated_by'=>Auth::user()->id,
                    'updated_at'=>Carbon::now()
                ]);

                /* return Response::json(); */
                return Response()->json($label_detail_save);
            }
            else {
                /* Update data */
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

                /* return Response::json(); */
                return Response()->json($label_detail_update);
            }
        }
    }

    public function delete_detail(Request $request, $id, $sid)
    {
        /* Delete Data */
        DB::table('label_details')
        ->where('label_details.id_label', $id)
        ->where('label_details.no_bagian', $sid)
        ->delete();

        /* return Response::json(); */
        return Response()->json();
    }

    public function delete_all_detail(Request $request, $id)
    {
        /* Delete Data */
        DB::table('label_details')
        ->where('label_details.id_label', $id)
        ->delete();

        /* return Response::json(); */
        return Response()->json();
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

        return view('label/print-label', compact(
                'printDetailLabel'
            ))/* ->with('success', 'Label berhasil di Print.') */;
    }

    public function print_all_label(Request $request, $id)
    {
        if($request->ajax()) {
            $printAllDetailLabel = DB::table('label_details')
                ->join('labels', 'labels.id', 'label_details.id_label')
                ->join('raw_materials', 'raw_materials.id', 'labels.id_bahan_baku')
                ->select('label_details.*','raw_materials.nama_bahan_baku')
                ->where('label_details.id_label', $id)
                ->where('label_details.no_bagian', $request['check'])
                ->get();
            return view('label/print-semua-label', compact(
                'printAllDetailLabel'
            )) /* ->with('success', 'Label berhasil di Print.') */;
            /* $data = array(
                'check'  => $request['check']
            );
            return json_encode($data); */
        }
    }
}
