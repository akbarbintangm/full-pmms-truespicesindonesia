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
                    ->select('productions.*','labels.label as labels','users1.name as created_by')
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
                                /* ->join('label_details','label_details.id_label','labels.id') */
                                ->join('suppliers','suppliers.id','labels.id_supplier')
                                ->join('raw_materials','raw_materials.id','labels.id_bahan_baku')
                                ->select(
                                    'productions.*',
                                    'labels.label',
                                    'raw_materials.kode_bahan_baku',
                                    'raw_materials.nama_bahan_baku',
                                    /* 'label_details.*', */
                                    'suppliers.nama_supplier',
                                    'suppliers.kode_supplier',
                                    'users1.name as created_by'
                                )
                                ->where('productions.id',$id)
                                ->first();

        $allDetailProductions = DB::table('production_details')
                    ->join('users as users1','users1.id','production_details.created_by')
                    ->join('productions','productions.id','production_details.id_production')
                    ->join('labels','labels.id','production_details.id_label')
                    ->join('label_details','label_details.id_label','labels.id')
                    ->select(
                        'production_details.*',
                        'productions.*',
                        'labels.*',
                        'label_details.*',
                        'users1.name as created_by'
                    )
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
        /* Search Data */
        if($request->ajax()) {
            $data_label = DB::table('productions')
                            ->join('users as users1','users1.id','productions.created_by')
                            ->join('labels','labels.id','productions.id_label')
                            ->join('label_details','label_details.id_label','labels.id')
                            ->select(
                                'productions.*',
                                'labels.label',
                                'labels.label_barcode',
                                'label_details.no_bagian',
                                'label_details.berat_bruto',
                                'label_details.berat_sak',
                                'label_details.berat_netto',
                                'label_details.label_detail',
                                'label_details.label_detail_barcode',
                                'users1.name as created_by'
                            )
                            ->where('label_details.label_detail_barcode',$request['searchbarcode'])
                            ->where('productions.id',$id)
                            ->get()
                            ->toArray();
            $get_id_label = DB::table('productions')
                            ->join('labels','labels.id','productions.id_label')
                            ->join('label_details','label_details.id_label','labels.id')
                            ->select(
                                'productions.*',
                                'labels.label',
                            )
                            ->where('label_details.label_detail_barcode',$request['searchbarcode'])
                            ->where('productions.id',$id)
                            ->pluck('label_details.id')
                            ->first();
            $get_id_detail = DB::table('production_details')
                            ->where('production_details.id_label',$get_id_label)
                            ->first();
            $output = '';
            if($data_label) {
                if(!$get_id_detail) {
                    // Insert to DB for new data labels detail
                    DB::table('production_details')
                    ->insert([
                        'id_production'=>$id,
                        'id_label'=>$get_id_label,
                        'berat_bersih'=>0,
                        'susut'=>0,
                        'created_by'=>Auth::user()->id,
                        'created_at'=>Carbon::now(),
                        'updated_by'=>Auth::user()->id,
                        'updated_at'=>Carbon::now()
                    ]);
                    foreach($data_label as $key => $data_label) {
                        $output .= '
                            <tr>
                                <td>
                                    <b id="number-'.$data_label->no_bagian.'">'.$data_label->no_bagian.'</b>
                                    <input type="number" id="loop-delete" class="loop-delete" name="loop-delete" value="'.$data_label->no_bagian.'" hidden>
                                    <input type="number" id="id-'.$data_label->id.'" class="id-'.$data_label->id.'" name="transfer['.$data_label->id.'][id]" value="'.$data_label->id.'" hidden>
                                    <input type="number" id="no-bagian-'.$data_label->no_bagian.'" class="no-bagian-'.$data_label->no_bagian.'" name="transfer['.$data_label->no_bagian.'][no_bagian]" value="'.$data_label->no_bagian.'" hidden>
                                    <input type="number" id="id-label-'.$data_label->id_label.'" class="id-label-'.$data_label->id_label.'" name="transfer['.$data_label->id_label.'][id_label]" value="'.$data_label->id_label.'" hidden>
                                </td>
                                <td>
                                    <div class="form-group">
                                        <input data-idx="'.$data_label->no_bagian.'" id="berat-bruto-'.$data_label->no_bagian.'" name="transfer['.$data_label->no_bagian.'][berat_bruto]" type="number" class="input-control form-control form-control-xl form-control-outlined" placeholder="0" value="'.$data_label->berat_bruto.'">
                                    </div>
                                </td>
                                <td>
                                    <div class="form-group">
                                        <input data-idx="'.$data_label->no_bagian.'" id="berat-sak-'.$data_label->no_bagian.'" name="transfer['.$data_label->no_bagian.'][berat_sak]" type="number" class="input-control form-control form-control-xl form-control-outlined" placeholder="0" value="'.$data_label->berat_sak.'" readonly>
                                    </div>
                                </td>
                                <td>
                                    <div class="form-group">
                                        <input data-idx="'.$data_label->no_bagian.'" id="berat-netto-'.$data_label->no_bagian.'" name="transfer['.$data_label->no_bagian.'][berat_netto]" type="number" class="input-control form-control form-control-xl form-control-outlined" placeholder="0" value="'.$data_label->berat_netto.'" readonly>
                                    </div>
                                </td>
                                <td>
                                    <div class="form-group">
                                        <input data-idx="'.$data_label->no_bagian.'" id="berat-bersih-'.$data_label->no_bagian.'" name="transfer['.$data_label->no_bagian.'][berat_bersih]" type="number" class="input-control form-control form-control-xl form-control-outlined" placeholder="0" value="0" readonly>
                                    </div>
                                </td>
                                <td>
                                    <div class="form-group">
                                        <input data-idx="'.$data_label->no_bagian.'" id="berat-susut-'.$data_label->no_bagian.'" name="transfer['.$data_label->no_bagian.'][berat_susut]" type="number" class="input-control form-control form-control-xl form-control-outlined" placeholder="0" value="0" readonly>
                                    </div>
                                </td>
                                <td>
                                    <a class="reset-selected-row btn-block btn btn-danger">
                                        <em class="icon ni ni-undo"></em>
                                    </a>
                                </td>
                            </tr>';
                    }
                    $data = array(
                        'table_data'  => $output
                    );
                    return json_encode($data);
                }
                else {
                    return Response()->json('Data tidak cocok atau sudah ada di daftar');
                }
            }
        }
    }

    public function save_detail_production(Request $request, $id, $sid)
    {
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

    public function update_detail_production(Request $request, $id, $sid)
    {

    }

    public function delete_detail_production(Request $request, $id, $sid)
    {
        /* Delete Data */
        DB::table('production_details')
        ->where('production_details.id_production', $id)
        ->where('production_details.id_label', $sid)
        ->delete();

        return Response()->json();
    }

    public function delete_all_detail_production(Request $request, $id)
    {
        /* Delete Data */
        DB::table('production_details')
        ->where('production_details.id_production', $id)
        ->delete();

        return Response()->json();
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
