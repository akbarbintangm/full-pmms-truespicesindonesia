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

class UltravioletController extends Controller
{
    public function index(Request $request, $id, $idp, $idl)
    {
        $initialsName = Auth::user()->name;
        $name_array = explode(' ', trim($initialsName));
        $firstName = $name_array[0];
        $lastName = $name_array[count($name_array) - 1];
        $countTotalUltraviolet = DB::table('ultraviolets')
                                        ->select('ultraviolets.*')
                                        ->where('ultraviolets.id_share_line',$id)
                                        ->where('ultraviolets.id_production',$idp)
                                        ->where('ultraviolets.id_label',$idl)
                                        ->count();
        $sumTotalFinishUltraviolet = DB::table('ultraviolets')
                                    ->select('ultraviolets.*')
                                    ->where('ultraviolets.id_share_line',$id)
                                    ->where('ultraviolets.id_production',$idp)
                                    ->where('ultraviolets.id_label',$idl)
                                    ->where('ultraviolets.status_sorting',1)
                                    ->select('ultraviolets.berat_bruto_ultraviolet')
                                    ->pluck('ultraviolets.berat_bruto_ultraviolet')
                                    ->sum();
        $sumTotalRejectUltraviolet = DB::table('ultraviolets')
                                    ->select('ultraviolets.*')
                                    ->where('ultraviolets.id_share_line',$id)
                                    ->where('ultraviolets.id_production',$idp)
                                    ->where('ultraviolets.id_label',$idl)
                                    ->where('ultraviolets.status_sorting',0)
                                    ->select('ultraviolets.berat_bruto_ultraviolet')
                                    ->pluck('ultraviolets.berat_bruto_ultraviolet')
                                    ->sum();
        $sumTotalShrinkUltraviolet = DB::table('ultraviolets')
                                    ->select('ultraviolets.*')
                                    ->where('ultraviolets.id_share_line',$id)
                                    ->where('ultraviolets.id_production',$idp)
                                    ->where('ultraviolets.id_label',$idl)
                                    ->select('ultraviolets.susut_ultraviolet')
                                    ->pluck('ultraviolets.susut_ultraviolet')
                                    ->sum();
        $dataShareLine = DB::table('share_lines')
                            ->where('share_lines.id',$id)
                            ->first();
        $dataUltraviolet = DB::table('productions')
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
        if (!$dataUltraviolet) {
            return redirect()->route('transfer-produksi')->with('danger','Data Incoming, Transfer, Pre-Cracking, dan Cracking belum terisi. Mohon isi data terlebih dahulu.');
        } else if (!$dataShareLine) {
            return redirect()->route('share-line')->with('danger','Data Share Line belum terisi.');
        } else {
            return view('produksi/ultraviolet', compact(
                'firstName',
                'lastName',
                'countTotalUltraviolet',
                'sumTotalFinishUltraviolet',
                'sumTotalRejectUltraviolet',
                'sumTotalShrinkUltraviolet',
                'dataShareLine',
                'dataUltraviolet'
            ));
        }
    }


}
