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

class CuttingController extends Controller
{
    public function index(Request $request, $id, $idp, $idl)
    {
        $initialsName = Auth::user()->name;
        $name_array = explode(' ', trim($initialsName));
        $firstName = $name_array[0];
        $lastName = $name_array[count($name_array) - 1];
        $countTotalCutting = DB::table('cuttings')
                                        ->select('cuttings.*')
                                        ->where('cuttings.id_share_line',$id)
                                        ->where('cuttings.id_production',$idp)
                                        ->where('cuttings.id_label',$idl)
                                        ->count();
        $sumTotalFinishCutting = DB::table('cuttings')
                                    ->where('cuttings.id_share_line',$id)
                                    ->where('cuttings.id_production',$idp)
                                    ->where('cuttings.id_label',$idl)
                                    ->where('cuttings.status_sorting',1)
                                    ->select('cuttings.berat_netto_cutting')
                                    ->pluck('cuttings.berat_netto_cutting')
                                    ->sum();
        $sumTotalRejectCutting = DB::table('cuttings')
                                    ->where('cuttings.id_share_line',$id)
                                    ->where('cuttings.id_production',$idp)
                                    ->where('cuttings.id_label',$idl)
                                    ->where('cuttings.status_sorting',0)
                                    ->select('cuttings.berat_netto_cutting')
                                    ->pluck('cuttings.berat_netto_cutting')
                                    ->sum();
        $dataShareLine = DB::table('share_lines')
                            ->where('share_lines.id',$id)
                            ->first();
        $dataRawMaterial = DB::table('labels')
                                    ->join('raw_materials', 'raw_materials.id', 'labels.id_bahan_baku')
                                    ->select('labels.id', 'raw_materials.*')
                                    ->where('labels.id', $idl)
                                    ->first();
        $dataCutting = DB::table('productions')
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
                                ->where('productions.id',$idp)
                                ->where('productions.id_label',$idl)
                                ->first();
        return view('produksi/share-line/cutting', compact(
            'firstName',
            'lastName',
            'countTotalCutting',
            'sumTotalFinishCutting',
            'sumTotalRejectCutting',
            'dataShareLine',
            'dataRawMaterial',
            'dataCutting'
        ));
    }

    public function get_product_raw_material(Request $request, $id, $idp, $idl) {
        if ($request->ajax()) {
            $term = trim($request->q);
            if (empty($term)) {
                $fetch_db = DB::table('labels')
                            ->join('raw_materials', 'raw_materials.id', 'labels.id_bahan_baku')
                            ->select('labels.id', 'raw_materials.*')
                            ->where('labels.id', $idl)
                            ->where('raw_materials.status',1)
                            ->first();
                $tags = explode(',',$fetch_db->produk_bahan_baku);
                $formatted_tags = [];
                foreach ($tags as $tag) {
                    $formatted_tags[] = ['id' => $tag, 'text' => $fetch_db->nama_bahan_baku.' - '.$tag];
                }
                return response()->json($formatted_tags);
            }
            $fetch_db = DB::table('labels')
                        ->join('raw_materials', 'raw_materials.id', 'labels.id_bahan_baku')
                        ->select('labels.id', 'raw_materials.*')
                        ->where('labels.id', $idl)
                        ->where('raw_materials.status',1)
                        ->where('raw_materials.produk_bahan_baku', 'LIKE', "%$term%")
                        ->first();
            $tags = explode(',',$fetch_db->produk_bahan_baku);
            $formatted_tags = [];
            foreach ($tags as $tag) {
                $formatted_tags[] = ['id' => $tag, 'text' => $fetch_db->nama_bahan_baku.' - '.$tag];
            }
            return response()->json($formatted_tags);
        } else {
            return redirect()->back()->with('danger','Akses tidak diijinkan!');
        }
    }

    public function create()
    {
        //
    }

    public function store(Request $request)
    {
        //
    }

    public function show()
    {
        //
    }

    public function edit()
    {
        //
    }

    public function update(Request $request)
    {
        //
    }

    public function destroy()
    {
        //
    }
}
