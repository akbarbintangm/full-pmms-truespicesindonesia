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
        $checkIncomingCarousel = DB::table('labels')
        ->where('labels.created_at', '>=', Carbon::now()->today())
        ->first();
        $checkProductivityCarousel = DB::table('share_lines')
        ->where('share_lines.created_at', '>=', Carbon::now()->today())
        ->first();
        $incomingCarousel = DB::table('labels')
        ->join('raw_materials', 'raw_materials.id', 'labels.id_bahan_baku')
        ->join('suppliers', 'suppliers.id', 'labels.id_supplier')
        ->select(
            'labels.*',
            'raw_materials.nama_bahan_baku',
            'raw_materials.kode_bahan_baku',
            'suppliers.nama_supplier',
            'suppliers.kode_supplier',
            DB::raw("(SELECT COUNT(label_details.id_label) FROM label_details WHERE label_details.id_label = labels.id GROUP BY label_details.id_label) AS total_karung"),
            DB::raw("(SELECT SUM(label_details.berat_netto) FROM label_details WHERE label_details.id_label = labels.id GROUP BY label_details.id_label) AS total_aktual"),
            DB::raw("(SELECT COUNT(case when label_details.status = '1' then 1 else null end) FROM label_details WHERE label_details.id_label = labels.id GROUP BY label_details.id_label) AS total_transfer"),
            DB::raw("(SELECT COUNT(case when label_details.status = '0' then 1 else null end) FROM label_details WHERE label_details.id_label = labels.id GROUP BY label_details.id_label) AS total_belum_transfer")
        )
        ->where('labels.created_at', '>=', Carbon::now()->today())
        ->get();
        $productivityCarousel = DB::table('share_lines')
        ->join('labels', 'labels.id', 'share_lines.id_label')
        ->join('productions', 'productions.id', 'share_lines.id_production')
        ->join('raw_materials', 'raw_materials.id', 'labels.id_bahan_baku')
        ->join('suppliers', 'suppliers.id', 'labels.id_supplier')
        ->select(
            'labels.label',
            'share_lines.*',
            'raw_materials.nama_bahan_baku',
            'raw_materials.kode_bahan_baku',
            'suppliers.nama_supplier',
            'suppliers.kode_supplier',
            DB::raw("(SELECT COUNT(sortings.id_label) FROM sortings WHERE sortings.id_label = labels.id GROUP BY sortings.id_label) AS total_karung"),
            DB::raw("(SELECT SUM(sortings.berat_netto_sorting) FROM sortings WHERE sortings.id_label = labels.id GROUP BY sortings.id_label) AS total_aktual"),
            DB::raw("(SELECT COUNT(case when sortings.status_sorting = '1' then 1 else null end) FROM sortings WHERE sortings.id_label = labels.id GROUP BY sortings.id_label) AS total_finish"),
            DB::raw("(SELECT COUNT(case when sortings.status_sorting = '0' then 1 else null end) FROM sortings WHERE sortings.id_label = labels.id GROUP BY sortings.id_label) AS total_reject")
        )
        ->where('share_lines.created_at', '>=', Carbon::now()->today())
        ->get();
        return view('home', compact(
            'firstName',
            'lastName',
            'checkIncomingCarousel',
            'checkProductivityCarousel',
            'incomingCarousel',
            'productivityCarousel'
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
                                )
                                ->where('share_lines.created_at', '>=', Carbon::now()->today())
                                ;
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

    public function get_all_finish_uv_home(Request $request, $id, $idp, $idl)
    {
        if ($request->ajax()) {
            $dataFinishUltraviolet = DB::table('ultraviolets')
                ->join('users as users1', 'users1.id', 'ultraviolets.created_by')
                ->join('label_details','label_details.no_bagian', 'ultraviolets.no_bagian')
                ->join('productions', 'productions.id', 'ultraviolets.id_production')
                ->join('share_lines', 'share_lines.id', 'ultraviolets.id_share_line')
                ->select(
                    'ultraviolets.id',
                    'ultraviolets.id_share_line',
                    'ultraviolets.id_production',
                    'ultraviolets.id_label',
                    'ultraviolets.no_bagian',
                    'label_details.label_detail',
                    'ultraviolets.berat_netto_sorting',
                    'ultraviolets.berat_keranjang_ultraviolet',
                    'ultraviolets.berat_bruto_ultraviolet',
                    'ultraviolets.berat_netto_ultraviolet',
                    'ultraviolets.susut_ultraviolet',
                    'ultraviolets.status_sorting',
                    'ultraviolets.status',
                    'ultraviolets.created_at',
                    'users1.name as created_by'
                )
                ->where('ultraviolets.status_sorting',1)
                ->where('ultraviolets.id_share_line', $id)
                ->where('ultraviolets.id_production', $idp)
                ->where('ultraviolets.id_label', $idl)
                ->where('label_details.id_label', $idl)
                ->where('share_lines.id', $id);
            return Datatables::of($dataFinishUltraviolet)
                ->addIndexColumn()
                ->addColumn('check', function ($row) {
                    $dataFinishUltraviolet['id'] = $row->id;
                    $dataFinishUltraviolet['no_bagian'] = $row->no_bagian;
                    return view('components.home.finish.check-button', $dataFinishUltraviolet);
                })
                ->addColumn('no_bagian', function ($row) {
                    $dataFinishUltraviolet['id'] = $row->id;
                    $dataFinishUltraviolet['no_bagian'] = $row->no_bagian;
                    return view('components.home.finish.no-bagian', $dataFinishUltraviolet);
                })
                ->addColumn('label_detail', function ($row) {
                    $dataFinishUltraviolet['no_bagian'] = $row->no_bagian;
                    $dataFinishUltraviolet['label_detail'] = $row->label_detail;
                    return view('components.home.finish.label-detail', $dataFinishUltraviolet);
                })
                ->addColumn('berat_netto_ultraviolet', function ($row) {
                    $dataFinishUltraviolet['no_bagian'] = $row->no_bagian;
                    $dataFinishUltraviolet['berat_netto_ultraviolet'] = $row->berat_netto_ultraviolet;
                    return view('components.home.finish.berat-netto-ultraviolet', $dataFinishUltraviolet);
                })
                ->addColumn('status', function ($row) {
                    $dataFinishUltraviolet['no_bagian'] = $row->no_bagian;
                    $dataFinishUltraviolet['status'] = $row->status;
                    return view('components.home.finish.status', $dataFinishUltraviolet);
                })
                ->rawColumns([
                    'check',
                    'no_bagian',
                    'label_detail',
                    'berat_netto_ultraviolet',
                    'status'
                ])
                ->escapeColumns([])
                ->make();
        } else {
            return redirect()->back()->with('danger', 'Akses tidak diijinkan!');
        }
    }

    public function get_all_reject_uv_home(Request $request, $id, $idp, $idl)
    {
        if ($request->ajax()) {
            $dataRejectUltraviolet = DB::table('ultraviolets')
                ->join('users as users1', 'users1.id', 'ultraviolets.created_by')
                ->join('label_details','label_details.no_bagian', 'ultraviolets.no_bagian')
                ->join('productions', 'productions.id', 'ultraviolets.id_production')
                ->join('share_lines', 'share_lines.id', 'ultraviolets.id_share_line')
                ->select(
                    'ultraviolets.id',
                    'ultraviolets.id_share_line',
                    'ultraviolets.id_production',
                    'ultraviolets.id_label',
                    'ultraviolets.no_bagian',
                    'label_details.label_detail',
                    'ultraviolets.berat_netto_sorting',
                    'ultraviolets.berat_keranjang_ultraviolet',
                    'ultraviolets.berat_bruto_ultraviolet',
                    'ultraviolets.berat_netto_ultraviolet',
                    'ultraviolets.susut_ultraviolet',
                    'ultraviolets.status_sorting',
                    'ultraviolets.status',
                    'ultraviolets.created_at',
                    'users1.name as created_by'
                )
                ->where('ultraviolets.status_sorting',0)
                ->where('ultraviolets.id_share_line', $id)
                ->where('ultraviolets.id_production', $idp)
                ->where('ultraviolets.id_label', $idl)
                ->where('label_details.id_label', $idl)
                ->where('share_lines.id', $id);
            return Datatables::of($dataRejectUltraviolet)
                ->addIndexColumn()
                ->addColumn('check', function ($row) {
                    $dataRejectUltraviolet['id'] = $row->id;
                    $dataRejectUltraviolet['no_bagian'] = $row->no_bagian;
                    return view('components.home.reject.check-button', $dataRejectUltraviolet);
                })
                ->addColumn('no_bagian', function ($row) {
                    $dataRejectUltraviolet['id'] = $row->id;
                    $dataRejectUltraviolet['no_bagian'] = $row->no_bagian;
                    return view('components.home.reject.no-bagian', $dataRejectUltraviolet);
                })
                ->addColumn('label_detail', function ($row) {
                    $dataRejectUltraviolet['no_bagian'] = $row->no_bagian;
                    $dataRejectUltraviolet['label_detail'] = $row->label_detail;
                    return view('components.home.reject.label-detail', $dataRejectUltraviolet);
                })
                ->addColumn('berat_netto_ultraviolet', function ($row) {
                    $dataRejectUltraviolet['no_bagian'] = $row->no_bagian;
                    $dataRejectUltraviolet['berat_netto_ultraviolet'] = $row->berat_netto_ultraviolet;
                    return view('components.home.reject.berat-netto-ultraviolet', $dataRejectUltraviolet);
                })
                ->addColumn('status', function ($row) {
                    $dataRejectUltraviolet['no_bagian'] = $row->no_bagian;
                    $dataRejectUltraviolet['status'] = $row->status;
                    return view('components.home.reject.status', $dataRejectUltraviolet);
                })
                ->rawColumns([
                    'check',
                    'no_bagian',
                    'label_detail',
                    'berat_netto_ultraviolet',
                    'status',
                ])
                ->escapeColumns([])
                ->make();
        } else {
            return redirect()->back()->with('danger', 'Akses tidak diijinkan!');
        }
    }
}
