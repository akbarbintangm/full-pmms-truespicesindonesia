<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;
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
use Kbs1\Abbreviations\HasAbbreviation;

class RackingDetailController extends Controller
{
    public function index(Request $request, $id)
    {
        $initialsName = Auth::user()->name;
        $name_array = explode(' ', trim($initialsName));
        $firstName = $name_array[0];
        $lastName = $name_array[count($name_array) - 1];
        $countDataDetailRacking = DB::table('racking_details')
            ->select('racking_details.*')
            ->where('racking_details.id_racking', $id)
            ->count();
        $dataRacking = DB::table('rackings')
            ->join('users as users1', 'users1.id', 'rackings.created_by')
            ->join('pallet_productions', 'pallet_productions.id', 'rackings.id_pallet_production')
            ->join('pallet_warehouses', 'pallet_warehouses.id', 'rackings.id_pallet_warehouse')
            ->select('rackings.id', 'rackings.date_movement', 'rackings.status', 'pallet_warehouses.pallet_code as rack_code', 'pallet_productions.pallet_code as pallet_code', 'rackings.created_at', 'users1.name as created_by')
            ->where('rackings.id', $id)
            ->first();
        $dataDetailRacking = DB::table('racking_details')
            ->join('rackings', 'rackings.id', 'racking_details.id_racking')
            ->select('*')
            ->where('id_racking', $id)
            ->get();
        return view('warehouse/detail-racking', compact('firstName', 'lastName', 'countDataDetailRacking', 'dataRacking', 'dataDetailRacking'));
    }

    public function get_new_pallet_racking(Request $request, $id)
    {
        if ($request->ajax()) {
            $term = trim($request->q);
            if (empty($term)) {
                $tags = DB::table('rackings')
                    ->join('pallet_productions', 'pallet_productions.id', 'rackings.id_pallet_production')
                    ->select('pallet_productions.id', 'pallet_productions.pallet_code')
                    ->get();
                $formatted_tags = [];
                foreach ($tags as $tag) {
                    $formatted_tags[] = ['id' => $tag->id, 'text' => $tag->pallet_code];
                }
                return response()->json($formatted_tags);
            }
            $tags = DB::table('rackings')
                    ->join('pallet_productions', 'pallet_productions.id', 'rackings.id_pallet_production')
                    ->select('pallet_productions.id', 'pallet_productions.pallet_code')
                    ->where('pallet_productions.pallet_code', 'LIKE', "%$term%")
                    ->orWhere('pallet_productions.pallet_code_barcode', 'LIKE', "%$term%")
                    ->get();
            $formatted_tags = [];
            foreach ($tags as $tag) {
                $formatted_tags[] = ['id' => $tag->id, 'text' => $tag->pallet_code];
            }
            return response()->json($formatted_tags);
        } else {
            return redirect()
                ->back()
                ->with('danger', 'Akses tidak diijinkan!');
        }
    }

    public function get_count_detail_racking(Request $request, $id)
    {
        if ($request->ajax()) {
            $countTotalRacking = DB::table('racking_details')
                ->select('racking_details.*')
                ->where('racking_details.id_racking', $id)
                ->count();
            if ($countTotalRacking) {
                return json_encode(['code' => 1, 'count' => $countTotalRacking]);
            } else {
                return json_encode(['code' => 0, 'count' => '0']);
            }
        } else {
            return redirect()
                ->back()
                ->with('danger', 'Akses tidak diijinkan!');
        }
    }

    public function all_detail_racking(Request $request, $id)
    {
        if ($request->ajax()) {
            $dataDetailRapidTest = DB::table('rackings')
                ->join('ultraviolets', 'ultraviolets.id', 'rackings.id_ultraviolet')
                ->join('plug_sample_details', 'plug_sample_details.id', 'rackings.id_plug_sample_detail')
                ->where('rackings.id_racking', $id)
                ->select('ultraviolets.label_ultraviolet', 'rackings.id', 'rackings.reprocess', 'rackings.sack_weight', 'rackings.sack_weight_to_production', 'rackings.sack_weight_after_reprocess', 'rackings.id_plug_sample_detail', 'rackings.id_racking', 'rackings.id_ultraviolet', 'plug_sample_details.no_bagian', 'plug_sample_details.hasil_sampel', 'plug_sample_details.sampel', 'rackings.status_sack', 'rackings.status');
            return Datatables::of($dataDetailRapidTest)
                ->addIndexColumn()
                ->addColumn('check', function ($row) {
                    $dataDetailRapidTest['id'] = $row->id;
                    $dataDetailRapidTest['id_plug_sample_detail'] = $row->id_plug_sample_detail;
                    return view('components.warehouse.rapid-test.detail.all.check', $dataDetailRapidTest);
                })
                ->addColumn('label', function ($row) {
                    $dataDetailRapidTest['id'] = $row->id;
                    $dataDetailRapidTest['label_ultraviolet'] = $row->label_ultraviolet;
                    $dataDetailRapidTest['no_bagian'] = $row->no_bagian;
                    $dataDetailRapidTest['hasil_sampel'] = $row->hasil_sampel;
                    return view('components.warehouse.rapid-test.detail.all.label', $dataDetailRapidTest);
                })
                ->addColumn('status_sack', function ($row) {
                    $dataDetailRapidTest['id'] = $row->id;
                    $dataDetailRapidTest['hasil_sampel'] = $row->hasil_sampel;
                    $dataDetailRapidTest['status_sack'] = $row->status_sack;
                    return view('components.warehouse.rapid-test.detail.all.status-sack', $dataDetailRapidTest);
                })
                ->addColumn('sack_status', function ($row) {
                    $dataDetailRapidTest['id'] = $row->id;
                    $dataDetailRapidTest['status_sack'] = $row->status_sack;
                    $dataDetailRapidTest['reprocess'] = $row->reprocess;
                    return view('components.warehouse.rapid-test.detail.all.sack-status', $dataDetailRapidTest);
                })
                ->addColumn('status', function ($row) {
                    $dataDetailRapidTest['id'] = $row->id;
                    $dataDetailRapidTest['status'] = $row->status;
                    return view('components.warehouse.rapid-test.detail.all.status', $dataDetailRapidTest);
                })
                ->addColumn('save', function ($row) {
                    $dataDetailRapidTest['id'] = $row->id;
                    $dataDetailRapidTest['reprocess'] = $row->reprocess;
                    $dataDetailRapidTest['status_sack'] = $row->status_sack;
                    $dataDetailRapidTest['status'] = $row->status;
                    return view('components.warehouse.rapid-test.detail.all.button-save', $dataDetailRapidTest);
                })
                ->addColumn('reset', function ($row) {
                    $dataDetailRapidTest['id'] = $row->id;
                    $dataDetailRapidTest['reprocess'] = $row->reprocess;
                    $dataDetailRapidTest['status_sack'] = $row->status_sack;
                    $dataDetailRapidTest['status'] = $row->status;
                    return view('components.warehouse.rapid-test.detail.all.button-delete', $dataDetailRapidTest);
                })
                ->rawColumns(['check', 'label', 'status_sack', 'status', 'save', 'reset'])
                ->escapeColumns([])
                ->make();
        } else {
            return redirect()
                ->back()
                ->with('danger', 'Akses tidak diijinkan!');
        }
    }
}
