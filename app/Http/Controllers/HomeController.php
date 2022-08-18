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

class HomeController extends Controller
{
    /* public function __construct()
    {
        $this->middleware('auth');
    } */

    public function index()
    {
        $initialsName = Auth::user()->name;
        $name_array = explode(' ',trim($initialsName));
        $firstName = $name_array[0];
        $lastName = $name_array[count($name_array)-1];
        $countTotalProductions = DB::table('productions')->where('status',1)->count();
        $countTotalLabel = DB::table('labels')->where('status',1)->count();
        $countTotalRawMaterial = DB::table('raw_materials')->where('status',1)->count();
        $countTotalSupplier = DB::table('suppliers')->where('status',1)->count();
        return view('home', compact(
            'firstName',
            'lastName',
            'countTotalProductions',
            'countTotalLabel',
            'countTotalRawMaterial',
            'countTotalSupplier'
        ));
    }

    public function get_all_production(Request $request)
    {
        if ($request->ajax()) {
            $dataHome = DB::table('share_lines')
                                ->join('productions','productions.id','share_lines.id_production')
                                ->join('labels','labels.id','share_lines.id_label')
                                ->join('raw_materials','raw_materials.id','labels.id_bahan_baku')
                                ->join('suppliers','suppliers.id','labels.id_supplier')
                                ->join('users as users1','users1.id','share_lines.created_by')
                                ->join('users as users_leader','users_leader.id','share_lines.id_leader')
                                ->join('users as users_line','users_line.id','share_lines.id_user_line')
                                ->join('users as users_supervisor','users_supervisor.id','share_lines.id_supervisor')
                                ->select(
                                    'share_lines.id',
                                    'share_lines.id_production',
                                    'share_lines.id_label',
                                    'labels.label',
                                    'raw_materials.kode_bahan_baku as kode_bahan_baku',
                                    'raw_materials.nama_bahan_baku as nama_bahan_baku',
                                    'suppliers.kode_supplier as kode_supplier',
                                    'suppliers.nama_supplier as nama_supplier',
                                    'share_lines.line',
                                    'users_leader.name as user_leader',
                                    'users_line.name as user_line',
                                    'users_supervisor.name as user_supervisor',
                                    'share_lines.shift',
                                    'share_lines.status',
                                    'share_lines.created_at',
                                    'users1.name as created_by'
                                );
            return Datatables::of($dataHome)
                    ->addIndexColumn()
                    ->addColumn('label', function($row){
                        $dataHome['id'] = $row->id;
                        $dataHome['label'] = $row->label;
                        return view('components.home.label', $dataHome);
                    })
                    ->addColumn('bahan_baku', function($row){
                        $dataHome['id'] = $row->id;
                        $dataHome['kode_bahan_baku'] = $row->kode_bahan_baku;
                        $dataHome['nama_bahan_baku'] = $row->nama_bahan_baku;
                        return view('components.home.bahan-baku', $dataHome);
                    })
                    ->addColumn('supplier', function($row){
                        $dataHome['id'] = $row->id;
                        $dataHome['kode_supplier'] = $row->kode_supplier;
                        $dataHome['nama_supplier'] = $row->nama_supplier;
                        return view('components.home.supplier', $dataHome);
                    })
                    ->addColumn('line', function($row){
                        $dataHome['id'] = $row->id;
                        $dataHome['line'] = $row->line;
                        return view('components.home.line', $dataHome);
                    })
                    ->addColumn('leader', function($row){
                        $dataHome['id'] = $row->id;
                        $dataHome['user_leader'] = $row->user_leader;
                        return view('components.home.leader', $dataHome);
                    })
                    ->addColumn('shift', function($row){
                        $dataHome['id'] = $row->id;
                        $dataHome['shift'] = $row->shift;
                        return view('components.home.shift', $dataHome);
                    })
                    ->addColumn('supervisor', function($row){
                        $dataHome['id'] = $row->id;
                        $dataHome['user_supervisor'] = $row->user_supervisor;
                        return view('components.home.supervisor', $dataHome);
                    })
                    ->addColumn('keterangan', function($row){
                        $dataHome['created_by'] = $row->created_by;
                        $dataHome['created_at'] = $row->created_at;
                        return view('components.home.date', $dataHome);
                    })
                    ->addColumn('action', function($row){
                        $dataHome['id'] = $row->id;
                        $dataHome['id_production'] = $row->id_production;
                        $dataHome['id_label'] = $row->id_label;
                        return view('components.home.button-action', $dataHome);
                    })
                    ->rawColumns(['label','bahan_baku','supplier','line','leader','shift','supervisor','keterangan','action'])
                    ->escapeColumns([])
                    ->make();
        } else {
            return redirect()->back()->with('danger','Akses tidak diijinkan!');
        }
    }
}
