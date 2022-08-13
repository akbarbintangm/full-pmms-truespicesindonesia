<?php

namespace App\Http\Controllers;

use App\Models\PreCracking;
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

class PreCrackingController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request, $id, $sid)
    {
        $initialsName = Auth::user()->name;
        $name_array = explode(' ', trim($initialsName));
        $firstName = $name_array[0];
        $lastName = $name_array[count($name_array) - 1];
        $countTotalPreCracking = DB::table('pre_crackings')
                                        ->select('pre_crackings.*')
                                        ->where('pre_crackings.id_production',$id)
                                        ->where('pre_crackings.id_label',$sid)
                                        ->count();
        $countTotalGrossWeight = DB::table('pre_crackings')
                                    ->select('pre_crackings.*')
                                    ->where('pre_crackings.id_production',$id)
                                    ->where('pre_crackings.id_label',$sid)
                                    ->pluck('pre_crackings.berat_kusam')
                                    ->sum();
        $countTotalNetWeight = DB::table('production_details')
                                    ->join('labels', 'labels.id', 'production_details.id_label')
                                    ->select('production_details.*','labels.id')
                                    ->where('production_details.id_label', $sid)
                                    ->pluck('production_details.berat_bersih')
                                    ->sum();
        $countTotalSackWeight = DB::table('productions')
                                ->join('labels', 'labels.id', 'productions.id_label')
                                ->join('label_details','label_details.id_label','labels.id')
                                ->select('label_details.*','labels.*','productions.*')
                                ->where('productions.id',$id)
                                ->first();
        $dataPreCracking = DB::table('productions')
                                ->join('users as users1','users1.id','productions.created_by')
                                ->join('labels','labels.id','productions.id_label')
                                ->join('suppliers','suppliers.id','labels.id_supplier')
                                ->join('raw_materials','raw_materials.id','labels.id_bahan_baku')
                                ->select(
                                    'productions.*',
                                    'labels.label',
                                    'raw_materials.kode_bahan_baku',
                                    'raw_materials.nama_bahan_baku',
                                    'suppliers.nama_supplier',
                                    'suppliers.kode_supplier',
                                    'users1.name as created_by'
                                )
                                ->where('productions.id',$id)
                                ->where('productions.id_label',$sid)
                                ->first();
        if(!$dataPreCracking) {
            return redirect()->route('transfer-produksi')->with('danger','Data Incoming, Transfer, Pre-Cracking, dan Cracking belum terisi. Mohon isi data terlebih dahulu.');
        } else if(!$countTotalSackWeight) {
            return redirect()->route('label-print')->with('danger','Data Detail Incoming belum terisi.');
        } else {
            return view('produksi/pre-cracking', compact(
                'firstName',
                'lastName',
                'countTotalPreCracking',
                'countTotalSackWeight',
                'dataPreCracking',
                'countTotalGrossWeight',
                'countTotalNetWeight',
            ));
        }
    }

            /* $allPreCracking = DB::table('pre_crackings')
                                ->join('users as users1','users1.id','production_details.created_by')
                                ->join('productions','productions.id','production_details.id_production')
                                ->join('label_details','label_details.no_bagian','production_details.no_bagian')
                                ->select(
                                    'production_details.*',
                                    'label_details.berat_bruto',
                                    'label_details.berat_sak',
                                    'label_details.berat_netto',
                                    'label_details.label_detail',
                                    'label_details.label_detail_barcode',
                                    'users1.name as created_by'
                                )
                                ->where('productions.id',$id)
                                ->where('production_details.id_production',$id)
                                ->where('production_details.id_label',$sid)
                                ->where('label_details.id_label',$sid)
                                ->get(); */


    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\PreCracking  $preCracking
     * @return \Illuminate\Http\Response
     */
    public function show(PreCracking $preCracking)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\PreCracking  $preCracking
     * @return \Illuminate\Http\Response
     */
    public function edit(PreCracking $preCracking)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\PreCracking  $preCracking
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, PreCracking $preCracking)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\PreCracking  $preCracking
     * @return \Illuminate\Http\Response
     */
    public function destroy(PreCracking $preCracking)
    {
        //
    }
}
