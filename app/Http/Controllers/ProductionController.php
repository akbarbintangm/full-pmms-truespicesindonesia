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
use Response;

class ProductionController extends Controller
{
    public function index()
    {
        //
    }

    public function day_production()
    {
        $initialsName = Auth::user()->name;
        $name_array = explode(' ',trim($initialsName));
        $firstName = $name_array[0];
        $lastName = $name_array[count($name_array)-1];

        return view('produksi/harian-produksi', compact(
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
                    ->select('productions.*','labels.*','users1.name as created_by')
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

    public function create_trf_production(Request $request)
    {
        /* Validate */
        $validated = $request->validate([
            'tanggal_permintaan' => 'required',
            'label' => 'required',
            'shift' => 'required',
            'jumlah_permintaan' => 'required',
        ],[
            'tanggal_permintaan' => 'This Field is Required',
            'label' => 'This Field is Required',
            'shift' => 'This Field is Required',
            'jumlah_permintaan' => 'This Field is Required',
        ]);

        // Insert to DB
        DB::table('productions')
            ->insert([
                'tanggal_permintaan' => $validated['tanggal_permintaan'],
                'id_label' => $validated['label'],
                'shift' => $validated['shift'],
                'jumlah_permintaan' => $validated['jumlah_permintaan'],
                'created_by' => Auth::user()->id,
                'created_at' => Carbon::now(),
                'updated_by' => Auth::user()->id,
                'updated_at' => Carbon::now()
            ]);

        /* Fetch Data */
        $productionData = DB::table('productions')
                            ->where('tanggal_permintaan',$validated['tanggal_permintaan'])
                            ->where('id_label',$validated['label'])
                            ->where('shift',$validated['shift'])
                            ->where('jumlah_permintaan',$validated['jumlah_permintaan'])
                            ->pluck('id')
                            ->first();
        // Insert to DB
        DB::table('production_details')
            ->insert([
                'id_production' => $productionData,
                'id_label' => $validated['label'],
                'berat_bersih' => 0,
                'susut' => 0,
                'created_by' => Auth::user()->id,
                'created_at' => Carbon::now(),
                'updated_by' => Auth::user()->id,
                'updated_at' => Carbon::now()
            ]);

        return redirect()->route('transfer-produksi')->with('success', 'Tambah Permintaan Produksi berhasil.');
    }

    public function update_trf_production(Request $request, $id)
    {
        /* Validate */
        $validated = $request->validate([
            'tanggal_permintaan' => 'required',
            'label' => 'required',
            'shift' => 'required',
            'jumlah_permintaan' => 'required',
        ],[
            'tanggal_permintaan' => 'This Field is Required',
            'label' => 'This Field is Required',
            'shift' => 'This Field is Required',
            'jumlah_permintaan' => 'This Field is Required',
        ]);

        // Insert to DB
        DB::table('productions')
            ->where('id', $id)
            ->update(array(
                'tanggal_permintaan' => $validated['tanggal_permintaan'],
                'id_label' => $validated['label'],
                'shift' => $validated['shift'],
                'jumlah_permintaan' => $validated['jumlah_permintaan'],
                'created_by' => Auth::user()->id,
                'created_at' => Carbon::now(),
                'updated_by' => Auth::user()->id,
                'updated_at' => Carbon::now()
            ));

        return redirect()->route('transfer-produksi')->with('success', 'Edit Permintaan Produksi berhasil.');
    }

    public function delete_trf_production(Request $request, $id)
    {
        /* Delete Row from DB */
        DB::table('productions')
            ->where('productions.id', $id)
            ->delete();

        DB::table('production_details')
            ->where('production_details.id_production', $id)
            ->delete();
    }

    public function detail_trf_production(Request $request, $id)
    {
        $initialsName = Auth::user()->name;
        $name_array = explode(' ',trim($initialsName));
        $firstName = $name_array[0];
        $lastName = $name_array[count($name_array)-1];

        $countTotalSackWeight = DB::table('productions')
                                ->join('labels', 'labels.id', 'productions.id_label')
                                ->join('label_details','label_details.id_label','labels.id')
                                ->select('label_details.*','labels.*','productions.*')
                                ->where('productions.id',$id)
                                ->first();

        $dataDetailProductions = DB::table('productions')
                                ->join('users as users1','users1.id','productions.created_by')
                                ->join('labels','labels.id','productions.id_label')
                                ->join('label_details','label_details.id_label','labels.id')
                                ->join('suppliers','suppliers.id','labels.id_supplier')
                                ->join('raw_materials','raw_materials.id','labels.id_bahan_baku')
                                ->select('raw_materials.*','productions.*','labels.*','label_details.*','suppliers.*','users1.name as created_by')
                                ->where('productions.id',$id)
                                ->first();

        $allDetailProductions = DB::table('production_details')
                    ->join('users as users1','users1.id','production_details.created_by')
                    ->join('productions','productions.id','production_details.id_production')
                    ->join('labels','labels.id','production_details.id_label')
                    ->join('label_details','label_details.id_label','labels.id')
                    ->select('production_details.*','productions.*','labels.*','label_details.*','users1.name as created_by')
                    ->where('productions.id',$id)
                    ->get();

        return view('produksi/detail-transfer-produksi', compact(
            'firstName',
            'lastName',
            'countTotalSackWeight',
            'dataDetailProductions',
            'allDetailProductions'
        ));
    }

    public function search_data_label(Request $request, $id)
    {
        if($request->ajax()) {
            /* Search Data */
                $data_label = DB::table('productions')
                ->join('users as users1','users1.id','productions.created_by')
                ->join('labels','labels.id','productions.id_label')
                ->join('label_details','label_details.id_label','labels.id')
                ->join('suppliers','suppliers.id','labels.id_supplier')
                ->join('raw_materials','raw_materials.id','labels.id_bahan_baku')
                ->select('raw_materials.*','suppliers.*','productions.*','labels.*','label_details.*','users1.name as created_by')
                ->where('productions.id',$id)
                ->where('label_details.label_detail_barcode',$request['searchbarcode'])
                ->orWhere('label_details.label_detail_barcode',$request->searchbarcode)
                ->get()
                ->toArray();
            return Response()->json($data_label);
        }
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
