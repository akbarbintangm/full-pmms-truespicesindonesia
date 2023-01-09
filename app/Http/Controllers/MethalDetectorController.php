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

class MethalDetectorController extends Controller
{
    public function index()
    {
        $initialsName = Auth::user()->name;
        $name_array = explode(' ', trim($initialsName));
        $firstName = $name_array[0];
        $lastName = $name_array[count($name_array) - 1];
        return view('warehouse/metal-detector', compact('firstName', 'lastName'));
    }

    public function get_count_metal_detector(Request $request)
    {
        if ($request->ajax()) {
            $countTotalSample = DB::table('methal_detectors')
                ->select('methal_detectors.*')
                ->count();
            if ($countTotalSample) {
                return json_encode(['code' => 1, 'count' => $countTotalSample]);
            } else {
                return json_encode(['code' => 0, 'count' => '0']);
            }
        } else {
            return redirect()
                ->back()
                ->with('danger', 'Akses tidak diijinkan!');
        }
    }

    public function get_shift_metal_detector(Request $request)
    {
        if ($request->ajax()) {
            $term = trim($request->q);
            if (empty($term)) {
                $tags = DB::table('shifts')
                    ->select('shifts.*')
                    ->get();
                $formatted_tags = [];
                foreach ($tags as $tag) {
                    $formatted_tags[] = ['id' => $tag->id, 'text' => $tag->shift . ' (' . $tag->work_hour_first . ' - ' . $tag->work_hour_last . ' WIB)'];
                }
                return response()->json($formatted_tags);
            }
            $tags = DB::table('shifts')
                ->select('shifts.*')
                ->where('shifts.shift', 'LIKE', "%$term%")
                ->orWhere('shifts.id', 'LIKE', "%$term%")
                ->orWhere('shifts.work_hour_first', 'LIKE', "%$term%")
                ->orWhere('shifts.work_hour_last', 'LIKE', "%$term%")
                ->get();
            $formatted_tags = [];
            foreach ($tags as $tag) {
                $formatted_tags[] = ['id' => $tag->id, 'text' => $tag->shift . ' (' . $tag->work_hour_first . ' - ' . $tag->work_hour_last . ' WIB)'];
            }
            return response()->json($formatted_tags);
        } else {
            return redirect()
                ->back()
                ->with('danger', 'Akses tidak diijinkan!');
        }
    }

    public function get_pallet_metal_detector(Request $request)
    {
        if ($request->ajax()) {
            $term = trim($request->q);
            if (empty($term)) {
                $tags = DB::table('pallet_productions')
                    ->select('pallet_productions.*')
                    //->where('pallet_productions.status', 1)
                    ->get();
                $formatted_tags = [];
                foreach ($tags as $tag) {
                    $formatted_tags[] = ['id' => $tag->id, 'text' => $tag->pallet_code_barcode];
                }
                return response()->json($formatted_tags);
            }
            $tags = DB::table('pallet_productions')
                ->select('pallet_productions.*')
                ->where('pallet_productions.pallet_code', 'LIKE', "%$term%")
                ->orWhere('pallet_productions.pallet_code_barcode', 'LIKE', "%$term%")
                ->get();
            $formatted_tags = [];
            foreach ($tags as $tag) {
                $formatted_tags[] = ['id' => $tag->id, 'text' => $tag->pallet_code_barcode];
            }
            return response()->json($formatted_tags);
        } else {
            return redirect()
                ->back()
                ->with('danger', 'Akses tidak diijinkan!');
        }
    }

    public function get_all_metal_detector(Request $request)
    {
        if ($request->ajax()) {
            $dataMetalDetector = DB::table('methal_detectors')
                ->join('users as users1', 'users1.id', 'methal_detectors.created_by')
                ->join('shifts', 'shifts.id', 'methal_detectors.shift')
                ->join('pallet_productions', 'pallet_productions.id', 'methal_detectors.id_pallet_production')
                ->select('methal_detectors.id', 'methal_detectors.status', 'pallet_productions.pallet_code', 'shifts.shift', 'methal_detectors.created_at', 'users1.name as created_by');
            return Datatables::of($dataMetalDetector)
                ->addIndexColumn()
                ->addColumn('pallet', function ($row) {
                    $dataMetalDetector['id'] = $row->id;
                    $dataMetalDetector['pallet_code'] = $row->pallet_code;
                    return view('components.warehouse.metal-detector.pallet', $dataMetalDetector);
                })
                ->addColumn('shift', function ($row) {
                    $dataMetalDetector['id'] = $row->id;
                    $dataMetalDetector['shift'] = $row->shift;
                    return view('components.warehouse.metal-detector.shift', $dataMetalDetector);
                })
                ->addColumn('total', function ($row) {
                    $dataMetalDetector['id'] = $row->id;
                    $dataMetalDetector['total'] = DB::table('methal_detector_details')
                        ->select('methal_detector_details.*')
                        ->where('methal_detector_details.id_methal_detector', $row->id)
                        ->count();
                    return view('components.warehouse.metal-detector.total', $dataMetalDetector);
                })
                ->addColumn('created', function ($row) {
                    $dataMetalDetector['id'] = $row->id;
                    $dataMetalDetector['created_at'] = $row->created_at;
                    $dataMetalDetector['created_by'] = $row->created_by;
                    return view('components.warehouse.metal-detector.created', $dataMetalDetector);
                })
                ->addColumn('action', function ($row) {
                    $dataMetalDetector['id'] = $row->id;
                    $dataMetalDetector['pallet_code'] = $row->pallet_code;
                    $dataMetalDetector['shift'] = $row->shift;
                    return view('components.warehouse.metal-detector.action', $dataMetalDetector);
                })
                ->rawColumns(['pallet', 'shift', 'total', 'created', 'action'])
                ->escapeColumns([])
                ->make();
        } else {
            return redirect()
                ->back()
                ->with('danger', 'Akses tidak diijinkan!');
        }
    }

    public function get_today_metal_detector(Request $request)
    {
        if ($request->ajax()) {
            $dataMetalDetector = DB::table('methal_detectors')
                ->join('users as users1', 'users1.id', 'methal_detectors.created_by')
                ->join('shifts', 'shifts.id', 'methal_detectors.shift')
                ->join('pallet_productions', 'pallet_productions.id', 'methal_detectors.id_pallet_production')
                ->select('methal_detectors.id', 'methal_detectors.status', 'pallet_productions.pallet_code', 'shifts.shift', 'methal_detectors.created_at', 'users1.name as created_by')
                ->where('methal_detectors.created_at', '>=', Carbon::now()->today());
            return Datatables::of($dataMetalDetector)
                ->addIndexColumn()
                ->addColumn('pallet', function ($row) {
                    $dataMetalDetector['id'] = $row->id;
                    $dataMetalDetector['pallet_code'] = $row->pallet_code;
                    return view('components.warehouse.metal-detector.pallet', $dataMetalDetector);
                })
                ->addColumn('shift', function ($row) {
                    $dataMetalDetector['id'] = $row->id;
                    $dataMetalDetector['shift'] = $row->shift;
                    return view('components.warehouse.metal-detector.shift', $dataMetalDetector);
                })
                ->addColumn('total', function ($row) {
                    $dataMetalDetector['id'] = $row->id;
                    $dataMetalDetector['total'] = DB::table('methal_detector_details')
                        ->select('methal_detector_details.*')
                        ->where('methal_detector_details.id_methal_detector', $row->id)
                        ->count();
                    return view('components.warehouse.metal-detector.total', $dataMetalDetector);
                })
                ->addColumn('created', function ($row) {
                    $dataMetalDetector['id'] = $row->id;
                    $dataMetalDetector['created_at'] = $row->created_at;
                    $dataMetalDetector['created_by'] = $row->created_by;
                    return view('components.warehouse.metal-detector.created', $dataMetalDetector);
                })
                ->addColumn('action', function ($row) {
                    $dataMetalDetector['id'] = $row->id;
                    $dataMetalDetector['pallet_code'] = $row->pallet_code;
                    $dataMetalDetector['shift'] = $row->shift;
                    return view('components.warehouse.metal-detector.action', $dataMetalDetector);
                })
                ->rawColumns(['pallet', 'shift', 'total', 'created', 'action'])
                ->escapeColumns([])
                ->make();
        } else {
            return redirect()
                ->back()
                ->with('danger', 'Akses tidak diijinkan!');
        }
    }

    public function get_yesterday_metal_detector(Request $request)
    {
        if ($request->ajax()) {
            $dataMetalDetector = DB::table('methal_detectors')
                ->join('users as users1', 'users1.id', 'methal_detectors.created_by')
                ->join('shifts', 'shifts.id', 'methal_detectors.shift')
                ->join('pallet_productions', 'pallet_productions.id', 'methal_detectors.id_pallet_production')
                ->select('methal_detectors.id', 'methal_detectors.status', 'pallet_productions.pallet_code', 'shifts.shift', 'methal_detectors.created_at', 'users1.name as created_by')
                ->where('methal_detectors.created_at', '>=', Carbon::now()->yesterday());
            return Datatables::of($dataMetalDetector)
                ->addIndexColumn()
                ->addColumn('pallet', function ($row) {
                    $dataMetalDetector['id'] = $row->id;
                    $dataMetalDetector['pallet_code'] = $row->pallet_code;
                    return view('components.warehouse.metal-detector.pallet', $dataMetalDetector);
                })
                ->addColumn('shift', function ($row) {
                    $dataMetalDetector['id'] = $row->id;
                    $dataMetalDetector['shift'] = $row->shift;
                    return view('components.warehouse.metal-detector.shift', $dataMetalDetector);
                })
                ->addColumn('total', function ($row) {
                    $dataMetalDetector['id'] = $row->id;
                    $dataMetalDetector['total'] = DB::table('methal_detector_details')
                        ->select('methal_detector_details.*')
                        ->where('methal_detector_details.id_methal_detector', $row->id)
                        ->count();
                    return view('components.warehouse.metal-detector.total', $dataMetalDetector);
                })
                ->addColumn('created', function ($row) {
                    $dataMetalDetector['id'] = $row->id;
                    $dataMetalDetector['created_at'] = $row->created_at;
                    $dataMetalDetector['created_by'] = $row->created_by;
                    return view('components.warehouse.metal-detector.created', $dataMetalDetector);
                })
                ->addColumn('action', function ($row) {
                    $dataMetalDetector['id'] = $row->id;
                    $dataMetalDetector['pallet_code'] = $row->pallet_code;
                    $dataMetalDetector['shift'] = $row->shift;
                    return view('components.warehouse.metal-detector.action', $dataMetalDetector);
                })
                ->rawColumns(['pallet', 'shift', 'total', 'created', 'action'])
                ->escapeColumns([])
                ->make();
        } else {
            return redirect()
                ->back()
                ->with('danger', 'Akses tidak diijinkan!');
        }
    }

    public function get_weekly_metal_detector(Request $request)
    {
        if ($request->ajax()) {
            $dataMetalDetector = DB::table('methal_detectors')
                ->join('users as users1', 'users1.id', 'methal_detectors.created_by')
                ->join('shifts', 'shifts.id', 'methal_detectors.shift')
                ->join('pallet_productions', 'pallet_productions.id', 'methal_detectors.id_pallet_production')
                ->select('methal_detectors.id', 'methal_detectors.status', 'pallet_productions.pallet_code', 'shifts.shift', 'methal_detectors.created_at', 'users1.name as created_by')
                ->where('methal_detectors.created_at', [Carbon::now()->startOfWeek(), Carbon::now()->endOfWeek()]);
            return Datatables::of($dataMetalDetector)
                ->addIndexColumn()
                ->addColumn('pallet', function ($row) {
                    $dataMetalDetector['id'] = $row->id;
                    $dataMetalDetector['pallet_code'] = $row->pallet_code;
                    return view('components.warehouse.metal-detector.pallet', $dataMetalDetector);
                })
                ->addColumn('shift', function ($row) {
                    $dataMetalDetector['id'] = $row->id;
                    $dataMetalDetector['shift'] = $row->shift;
                    return view('components.warehouse.metal-detector.shift', $dataMetalDetector);
                })
                ->addColumn('total', function ($row) {
                    $dataMetalDetector['id'] = $row->id;
                    $dataMetalDetector['total'] = DB::table('methal_detector_details')
                        ->select('methal_detector_details.*')
                        ->where('methal_detector_details.id_methal_detector', $row->id)
                        ->count();
                    return view('components.warehouse.metal-detector.total', $dataMetalDetector);
                })
                ->addColumn('created', function ($row) {
                    $dataMetalDetector['id'] = $row->id;
                    $dataMetalDetector['created_at'] = $row->created_at;
                    $dataMetalDetector['created_by'] = $row->created_by;
                    return view('components.warehouse.metal-detector.created', $dataMetalDetector);
                })
                ->addColumn('action', function ($row) {
                    $dataMetalDetector['id'] = $row->id;
                    $dataMetalDetector['pallet_code'] = $row->pallet_code;
                    $dataMetalDetector['shift'] = $row->shift;
                    return view('components.warehouse.metal-detector.action', $dataMetalDetector);
                })
                ->rawColumns(['pallet', 'shift', 'total', 'created', 'action'])
                ->escapeColumns([])
                ->make();
        } else {
            return redirect()
                ->back()
                ->with('danger', 'Akses tidak diijinkan!');
        }
    }

    public function get_monthly_metal_detector(Request $request)
    {
        if ($request->ajax()) {
            $dataMetalDetector = DB::table('methal_detectors')
                ->join('users as users1', 'users1.id', 'methal_detectors.created_by')
                ->join('shifts', 'shifts.id', 'methal_detectors.shift')
                ->join('pallet_productions', 'pallet_productions.id', 'methal_detectors.id_pallet_production')
                ->select('methal_detectors.id', 'methal_detectors.status', 'pallet_productions.pallet_code', 'shifts.shift', 'methal_detectors.created_at', 'users1.name as created_by')
                ->where('methal_detectors.created_at', [Carbon::now()->startOfMonth(), Carbon::now()->endOfMonth()]);
            return Datatables::of($dataMetalDetector)
                ->addIndexColumn()
                ->addColumn('pallet', function ($row) {
                    $dataMetalDetector['id'] = $row->id;
                    $dataMetalDetector['pallet_code'] = $row->pallet_code;
                    return view('components.warehouse.metal-detector.pallet', $dataMetalDetector);
                })
                ->addColumn('shift', function ($row) {
                    $dataMetalDetector['id'] = $row->id;
                    $dataMetalDetector['shift'] = $row->shift;
                    return view('components.warehouse.metal-detector.shift', $dataMetalDetector);
                })
                ->addColumn('total', function ($row) {
                    $dataMetalDetector['id'] = $row->id;
                    $dataMetalDetector['total'] = DB::table('methal_detector_details')
                        ->select('methal_detector_details.*')
                        ->where('methal_detector_details.id_methal_detector', $row->id)
                        ->count();
                    return view('components.warehouse.metal-detector.total', $dataMetalDetector);
                })
                ->addColumn('created', function ($row) {
                    $dataMetalDetector['id'] = $row->id;
                    $dataMetalDetector['created_at'] = $row->created_at;
                    $dataMetalDetector['created_by'] = $row->created_by;
                    return view('components.warehouse.metal-detector.created', $dataMetalDetector);
                })
                ->addColumn('action', function ($row) {
                    $dataMetalDetector['id'] = $row->id;
                    $dataMetalDetector['pallet_code'] = $row->pallet_code;
                    $dataMetalDetector['shift'] = $row->shift;
                    return view('components.warehouse.metal-detector.action', $dataMetalDetector);
                })
                ->rawColumns(['pallet', 'shift', 'total', 'created', 'action'])
                ->escapeColumns([])
                ->make();
        } else {
            return redirect()
                ->back()
                ->with('danger', 'Akses tidak diijinkan!');
        }
    }

    public function add_metal_detector(Request $request)
    {
        if ($request->ajax()) {
            $shift = $request['shift'];
            $pallet = $request['pallet'];
            $getShiftCode = DB::table('shifts')
                ->select('shifts.*')
                ->where('shifts.id', $pallet)
                ->select('*')
                ->first();
            $getPalletCode = DB::table('pallet_productions')
                ->select('pallet_productions.*')
                ->where('pallet_productions.id', $pallet)
                ->select('*')
                ->first();
            if ($shift != null || $pallet != null) {
                $addMetalDetector = DB::table('methal_detectors')->insertGetId([
                    'id_pallet_production' => $pallet,
                    'shift' => $shift,
                    'status' => 0,
                    'created_by' => Auth::user()->id,
                    'created_at' => Carbon::now(),
                    'updated_by' => Auth::user()->id,
                    'updated_at' => Carbon::now(),
                ]);
                if ($addMetalDetector) {
                    DB::table('histories')->insert([
                        'name_history' => 'Save Metal Detector',
                        'content_history' => 'Simpan Metal Detector Berhasil - ' . $getShiftCode->shift . ' - ' . $getPalletCode->pallet_code,
                        'alert_history' => 'success',
                        'action_history' => 'plus',
                        'status' => 1,
                        'created_by' => Auth::user()->id,
                        'created_at' => Carbon::now(),
                        'updated_by' => Auth::user()->id,
                        'updated_at' => Carbon::now(),
                    ]);
                    return json_encode(['code' => 1, 'message' => 'Simpan Metal Detector Berhasil']);
                } else {
                    return json_encode(['code' => 0, 'message' => 'Simpan Metal Detector gagal.']);
                }
            } else {
                return json_encode(['code' => 0, 'message' => 'Input Metal Detector tidak boleh kosong.']);
            }
        } else {
            return redirect()
                ->back()
                ->with('danger', 'Akses tidak diijinkan!');
        }
    }

    public function update_metal_detector(Request $request, $id)
    {
        if ($request->ajax()) {
            $shift = $request['shift'];
            $pallet = $request['pallet'];
            $getShiftCode = DB::table('shifts')
                ->select('shifts.*')
                ->where('shifts.id', $pallet)
                ->select('*')
                ->first();
            $getPalletCode = DB::table('pallet_productions')
                ->select('pallet_productions.*')
                ->where('pallet_productions.id', $pallet)
                ->select('*')
                ->first();
            if ($shift != null || $pallet != null) {
                $updateMetalDetector = DB::table('methal_detectors')
                    ->where('id', $id)
                    ->update([
                        'id_pallet_production' => $pallet,
                        'shift' => $shift,
                        'updated_by' => Auth::user()->id,
                        'updated_at' => Carbon::now(),
                    ]);
                if ($updateMetalDetector) {
                    DB::table('histories')->insert([
                        'name_history' => 'Update Metal Detector',
                        'content_history' => 'Update Metal Detector Berhasil - ' . $getShiftCode->shift . ' - ' . $getPalletCode->pallet_code,
                        'alert_history' => 'warning',
                        'action_history' => 'edit',
                        'status' => 1,
                        'created_by' => Auth::user()->id,
                        'created_at' => Carbon::now(),
                        'updated_by' => Auth::user()->id,
                        'updated_at' => Carbon::now(),
                    ]);
                    return json_encode(['code' => 1, 'message' => 'Update Metal Detector Berhasil']);
                } else {
                    return json_encode(['code' => 0, 'message' => 'Update Metal Detector gagal.']);
                }
            } else {
                return json_encode(['code' => 0, 'message' => 'Input Metal Detector tidak boleh kosong.']);
            }
        } else {
            return redirect()
                ->back()
                ->with('danger', 'Akses tidak diijinkan!');
        }
    }

    public function destroy_metal_detector(Request $request, $id)
    {
        if ($request->ajax()) {
            $getDataMetalDetector = DB::table('methal_detectors')
                ->join('shifts', 'shifts.id', 'methal_detectors.shift')
                ->join('pallet_productions', 'pallet_productions.id', 'methal_detectors.id_pallet_production')
                ->select('methal_detectors.id', 'methal_detectors.status', 'pallet_productions.pallet_code', 'shifts.shift', 'methal_detectors.created_at')
                ->where('methal_detectors.id', $id)
                ->first();
            $getDataDetailMetalDetector = DB::table('methal_detector_details')
                ->join('methal_detectors', 'methal_detectors.id', 'methal_detector_details.id_methal_detector')
                ->select('*')
                ->where('id_methal_detector', $id)
                ->get();
            foreach ($getDataDetailMetalDetector as $key => $getDataDetailMetalDetector) {
                $updateUV = DB::table('plug_sample_details')
                    ->where('id_plug_sample', $getDataDetailMetalDetector->id_plug_sample)
                    ->where('id', $getDataDetailMetalDetector->id_plug_sample_detail)
                    ->update([
                        'status' => 0,
                        'updated_by' => Auth::user()->id,
                        'updated_at' => Carbon::now(),
                    ]);
            }
            $deleteMetalDetector = DB::table('methal_detectors')
                ->where('id', $id)
                ->delete();
            $deleteMetalDetectorDetail = DB::table('methal_detector_details')
                ->where('id_methal_detector', $id)
                ->delete();
            if ($deleteMetalDetector || $deleteMetalDetectorDetail) {
                DB::table('histories')->insert([
                    'name_history' => 'Delete Metal Detector',
                    'content_history' => 'Hapus Metal Detector Berhasil - ' . $getDataMetalDetector->shift . ' - ' . $getDataMetalDetector->pallet_code,
                    'alert_history' => 'danger',
                    'action_history' => 'trash',
                    'status' => 1,
                    'created_by' => Auth::user()->id,
                    'created_at' => Carbon::now(),
                    'updated_by' => Auth::user()->id,
                    'updated_at' => Carbon::now(),
                ]);
                return json_encode(['code' => 1, 'message' => 'Hapus Metal Detector Berhasil']);
            } else {
                return json_encode(['code' => 0, 'message' => 'Hapus Metal Detector gagal.']);
            }
        } else {
            return redirect()
                ->back()
                ->with('danger', 'Akses tidak diijinkan!');
        }
    }
}
