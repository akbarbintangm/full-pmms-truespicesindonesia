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
use \Kbs1\Abbreviations\HasAbbreviation;

class PlugSampleController extends Controller
{
    public function index(Request $request)
    {
        $initialsName = Auth::user()->name;
        $name_array = explode(' ', trim($initialsName));
        $firstName = $name_array[0];
        $lastName = $name_array[count($name_array) - 1];
        return view('warehouse/plug-sample', compact(
            'firstName',
            'lastName'
        ));
    }

    public function get_count_plug_sample(Request $request)
    {
        if($request->ajax()) {
            $countTotalSample = DB::table('plug_samples')
                ->select('plug_samples.*')
                ->count();
            if ($countTotalSample) {
                return json_encode(['code' => 1, 'count' => $countTotalSample]);
            } else {
                return json_encode(['code' => 0, 'count' => '0']);
            }
        } else {
            return redirect()->back()->with('danger', 'Akses tidak diijinkan!');
        }
    }

    public function get_all_plug_sample(Request $request)
    {
        if($request->ajax()) {
            $dataSample = DB::table('plug_samples')
                ->join('users as users1', 'users1.id', 'plug_samples.created_by')
                ->join('shifts', 'shifts.id', 'plug_samples.shift')
                ->select(
                    'plug_samples.id',
                    'plug_samples.date_sample',
                    'plug_samples.status',
                    'shifts.shift',
                    'plug_samples.created_at',
                    'users1.name as created_by'
                );
            return Datatables::of($dataSample)
                ->addIndexColumn()
                ->addColumn('shift', function ($row) {
                    $dataSample['id'] = $row->id;
                    $dataSample['shift'] = $row->shift;
                    return view('components.warehouse.plug-sample.shift', $dataSample);
                })
                ->addColumn('total', function ($row) {
                    $dataSample['id'] = $row->id;
                    $dataSample['total'] = DB::table('plug_sample_details')
                        ->select('plug_sample_details.*')
                        ->where('plug_sample_details.id_plug_sample',$row->id)
                        ->count();
                    return view('components.warehouse.plug-sample.total', $dataSample);
                })
                ->addColumn('created', function ($row) {
                    $dataSample['id'] = $row->id;
                    $dataSample['created_at'] = $row->created_at;
                    $dataSample['created_by'] = $row->created_by;
                    return view('components.warehouse.plug-sample.created', $dataSample);
                })
                ->addColumn('action', function ($row) {
                    $dataSample['id'] = $row->id;
                    $dataSample['date_sample'] = $row->date_sample;
                    $dataSample['shift'] = $row->shift;
                    return view('components.warehouse.plug-sample.action', $dataSample);
                })
                ->rawColumns([
                    'shift',
                    'total',
                    'created',
                    'action'
                ])
                ->escapeColumns([])
                ->make();
        } else {
            return redirect()->back()->with('danger', 'Akses tidak diijinkan!');
        }
    }

    public function get_today_plug_sample(Request $request)
    {
        if($request->ajax()) {
            $dataSample = DB::table('plug_samples')
                ->join('users as users1', 'users1.id', 'plug_samples.created_by')
                ->join('shifts', 'shifts.id', 'plug_samples.shift')
                ->select(
                    'plug_samples.id',
                    'plug_samples.date_sample',
                    'plug_samples.status',
                    'shifts.shift',
                    'plug_samples.created_at',
                    'users1.name as created_by'
                )->where('plug_samples.created_at', '>=', Carbon::now()->today());
            return Datatables::of($dataSample)
                ->addIndexColumn()
                ->addColumn('shift', function ($row) {
                    $dataSample['id'] = $row->id;
                    $dataSample['shift'] = $row->shift;
                    return view('components.warehouse.plug-sample.shift', $dataSample);
                })
                ->addColumn('total', function ($row) {
                    $dataSample['id'] = $row->id;
                    $dataSample['total'] = DB::table('plug_sample_details')
                        ->select('plug_sample_details.*')
                        ->where('plug_sample_details.id_plug_sample',$row->id)
                        ->count();
                    return view('components.warehouse.plug-sample.total', $dataSample);
                })
                ->addColumn('created', function ($row) {
                    $dataSample['id'] = $row->id;
                    $dataSample['created_at'] = $row->created_at;
                    $dataSample['created_by'] = $row->created_by;
                    return view('components.warehouse.plug-sample.created', $dataSample);
                })
                ->addColumn('action', function ($row) {
                    $dataSample['id'] = $row->id;
                    $dataSample['date_sample'] = $row->date_sample;
                    $dataSample['shift'] = $row->shift;
                    return view('components.warehouse.plug-sample.action', $dataSample);
                })
                ->rawColumns([
                    'shift',
                    'total',
                    'created',
                    'action'
                ])
                ->escapeColumns([])
                ->make();
        } else {
            return redirect()->back()->with('danger', 'Akses tidak diijinkan!');
        }
    }

    public function get_yesterday_plug_sample(Request $request)
    {
        if($request->ajax()) {
            $dataSample = DB::table('plug_samples')
                ->join('users as users1', 'users1.id', 'plug_samples.created_by')
                ->join('shifts', 'shifts.id', 'plug_samples.shift')
                ->select(
                    'plug_samples.id',
                    'plug_samples.date_sample',
                    'plug_samples.status',
                    'shifts.shift',
                    'plug_samples.created_at',
                    'users1.name as created_by'
                )->where('plug_samples.created_at', '>=', Carbon::now()->yesterday());
            return Datatables::of($dataSample)
                ->addIndexColumn()
                ->addColumn('shift', function ($row) {
                    $dataSample['id'] = $row->id;
                    $dataSample['shift'] = $row->shift;
                    return view('components.warehouse.plug-sample.shift', $dataSample);
                })
                ->addColumn('total', function ($row) {
                    $dataSample['id'] = $row->id;
                    $dataSample['total'] = DB::table('plug_sample_details')
                        ->select('plug_sample_details.*')
                        ->where('plug_sample_details.id_plug_sample',$row->id)
                        ->count();
                    return view('components.warehouse.plug-sample.total', $dataSample);
                })
                ->addColumn('created', function ($row) {
                    $dataSample['id'] = $row->id;
                    $dataSample['created_at'] = $row->created_at;
                    $dataSample['created_by'] = $row->created_by;
                    return view('components.warehouse.plug-sample.created', $dataSample);
                })
                ->addColumn('action', function ($row) {
                    $dataSample['id'] = $row->id;
                    $dataSample['date_sample'] = $row->date_sample;
                    $dataSample['shift'] = $row->shift;
                    return view('components.warehouse.plug-sample.action', $dataSample);
                })
                ->rawColumns([
                    'shift',
                    'total',
                    'created',
                    'action'
                ])
                ->escapeColumns([])
                ->make();
        } else {
            return redirect()->back()->with('danger', 'Akses tidak diijinkan!');
        }
    }

    public function get_weekly_plug_sample(Request $request)
    {
        if($request->ajax()) {
            $dataSample = DB::table('plug_samples')
                ->join('users as users1', 'users1.id', 'plug_samples.created_by')
                ->join('shifts', 'shifts.id', 'plug_samples.shift')
                ->select(
                    'plug_samples.id',
                    'plug_samples.date_sample',
                    'plug_samples.status',
                    'shifts.shift',
                    'plug_samples.created_at',
                    'users1.name as created_by'
                )->whereBetween('plug_samples.created_at', [
                    Carbon::now()->startOfWeek(),
                    Carbon::now()->endOfWeek()
                ]);
            return Datatables::of($dataSample)
                ->addIndexColumn()
                ->addColumn('shift', function ($row) {
                    $dataSample['id'] = $row->id;
                    $dataSample['shift'] = $row->shift;
                    return view('components.warehouse.plug-sample.shift', $dataSample);
                })
                ->addColumn('total', function ($row) {
                    $dataSample['id'] = $row->id;
                    $dataSample['total'] = DB::table('plug_sample_details')
                        ->select('plug_sample_details.*')
                        ->where('plug_sample_details.id_plug_sample',$row->id)
                        ->count();
                    return view('components.warehouse.plug-sample.total', $dataSample);
                })
                ->addColumn('created', function ($row) {
                    $dataSample['id'] = $row->id;
                    $dataSample['created_at'] = $row->created_at;
                    $dataSample['created_by'] = $row->created_by;
                    return view('components.warehouse.plug-sample.created', $dataSample);
                })
                ->addColumn('action', function ($row) {
                    $dataSample['id'] = $row->id;
                    $dataSample['date_sample'] = $row->date_sample;
                    $dataSample['shift'] = $row->shift;
                    return view('components.warehouse.plug-sample.action', $dataSample);
                })
                ->rawColumns([
                    'shift',
                    'total',
                    'created',
                    'action'
                ])
                ->escapeColumns([])
                ->make();
        } else {
            return redirect()->back()->with('danger', 'Akses tidak diijinkan!');
        }
    }

    public function get_monthly_plug_sample(Request $request)
    {
        if($request->ajax()) {
            $dataSample = DB::table('plug_samples')
                ->join('users as users1', 'users1.id', 'plug_samples.created_by')
                ->join('shifts', 'shifts.id', 'plug_samples.shift')
                ->select(
                    'plug_samples.id',
                    'plug_samples.date_sample',
                    'plug_samples.status',
                    'shifts.shift',
                    'plug_samples.created_at',
                    'users1.name as created_by'
                )->whereBetween('plug_samples.created_at', [
                    Carbon::now()->startOfMonth(),
                    Carbon::now()->endOfMonth()
                ]);
            return Datatables::of($dataSample)
                ->addIndexColumn()
                ->addColumn('shift', function ($row) {
                    $dataSample['id'] = $row->id;
                    $dataSample['shift'] = $row->shift;
                    return view('components.warehouse.plug-sample.shift', $dataSample);
                })
                ->addColumn('total', function ($row) {
                    $dataSample['id'] = $row->id;
                    $dataSample['total'] = DB::table('plug_sample_details')
                        ->select('plug_sample_details.*')
                        ->where('plug_sample_details.id_plug_sample',$row->id)
                        ->count();
                    return view('components.warehouse.plug-sample.total', $dataSample);
                })
                ->addColumn('created', function ($row) {
                    $dataSample['id'] = $row->id;
                    $dataSample['created_at'] = $row->created_at;
                    $dataSample['created_by'] = $row->created_by;
                    return view('components.warehouse.plug-sample.created', $dataSample);
                })
                ->addColumn('action', function ($row) {
                    $dataSample['id'] = $row->id;
                    $dataSample['date_sample'] = $row->date_sample;
                    $dataSample['shift'] = $row->shift;
                    return view('components.warehouse.plug-sample.action', $dataSample);
                })
                ->rawColumns([
                    'shift',
                    'total',
                    'created',
                    'action'
                ])
                ->escapeColumns([])
                ->make();
        } else {
            return redirect()->back()->with('danger', 'Akses tidak diijinkan!');
        }
    }

    public function get_shift_plug_sample(Request $request)
    {
        if ($request->ajax()) {
            $term = trim($request->q);
            if (empty($term)) {
                $tags = DB::table('shifts')->select('shifts.*')->get();
                $formatted_tags = [];
                foreach ($tags as $tag) {
                    $formatted_tags[] = ['id' => $tag->id, 'text' => $tag->shift . ' (' . $tag->work_hour_first . ' - ' . $tag->work_hour_last . ' WIB)'];
                }
                return response()->json($formatted_tags);
            }
            $tags = DB::table('shifts')->select('shifts.*')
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
            return redirect()->back()->with('danger', 'Akses tidak diijinkan!');
        }
    }

    public function add_plug_sample(Request $request)
    {
        if($request->ajax()) {
            $shift = $request['shift'];
            $dateSample = date('Y-m-d', strtotime($request['date_sample']));
            if($shift != null || $dateSample != null) {
                $addSample = DB::table('plug_samples')
                    ->insertGetId([
                        'shift' => $shift,
                        'date_sample' => $dateSample,
                        'status' => 0,
                        'created_by' => Auth::user()->id,
                        'created_at' => Carbon::now(),
                        'updated_by' => Auth::user()->id,
                        'updated_at' => Carbon::now()
                    ]);
                if($addSample) {
                    DB::table('histories')
                        ->insert([
                            'name_history' => 'Save Sample',
                            'content_history' => 'Simpan Sample Berhasil - '.$shift.' - '.$dateSample,
                            'alert_history' => 'success',
                            'action_history' => 'plus',
                            'status' => 1,
                            'created_by' => Auth::user()->id,
                            'created_at' => Carbon::now(),
                            'updated_by' => Auth::user()->id,
                            'updated_at' => Carbon::now()
                        ]);
                    return json_encode(['code' => 1, 'message' => 'Simpan Sample Berhasil']);
                } else {
                    return json_encode(['code' => 0, 'message' => 'Simpan Sample gagal.']);
                }
            } else {
                return json_encode(['code' => 0, 'message' => 'Input Sample tidak boleh kosong.']);
            }
        } else {
            return redirect()->back()->with('danger', 'Akses tidak diijinkan!');
        }
    }

    public function update_plug_sample(Request $request, $id)
    {
        if($request->ajax()) {
            $idSample = $request['id'];
            $shift = $request['shift'];
            $dateSample = date('Y-m-d', strtotime($request['date_sample']));
            if($idSample != null || $shift != null || $dateSample != null) {
                $updateSample = DB::table('plug_samples')
                    ->where('id', $id)
                    ->update([
                        'shift' => $shift,
                        'date_sample' => $dateSample,
                        'updated_by' => Auth::user()->id,
                        'updated_at' => Carbon::now()
                    ]);
                if($updateSample) {
                    DB::table('histories')
                        ->insert([
                            'name_history' => 'Update Sample',
                            'content_history' => 'Update Sample Berhasil - '.$shift.' - '.$dateSample,
                            'alert_history' => 'warning',
                            'action_history' => 'edit',
                            'status' => 1,
                            'created_by' => Auth::user()->id,
                            'created_at' => Carbon::now(),
                            'updated_by' => Auth::user()->id,
                            'updated_at' => Carbon::now()
                        ]);
                    return json_encode(['code' => 1, 'message' => 'Update Sample Berhasil']);
                } else {
                    return json_encode(['code' => 0, 'message' => 'Update Sample gagal.']);
                }
            } else {
                return json_encode(['code' => 0, 'message' => 'Input Sample tidak boleh kosong.']);
            }
        } else {
            return redirect()->back()->with('danger', 'Akses tidak diijinkan!');
        }
    }

    public function destroy_plug_sample(Request $request, $id)
    {
        if($request->ajax()) {
            $getDataSample = DB::table('plug_samples')
                ->join('shifts', 'shifts.id', 'plug_samples.shift')
                ->select(
                    'plug_samples.id',
                    'plug_samples.date_sample',
                    'plug_samples.status',
                    'shifts.shift',
                    'plug_samples.created_at')
                ->where('plug_samples.id', $id)
                ->first();
            $getDataDetailSample = DB::table('plug_sample_details')
                ->join('plug_samples', 'plug_samples.id', 'plug_sample_details.id_plug_sample')
                ->select('*')
                ->where('id_plug_sample', $id)
                ->get();
            $deleteSample = DB::table('plug_samples')
                ->where('id', $id)
                ->delete();
            $deleteSampleDetail = DB::table('plug_sample_details')
                ->where('id_plug_sample', $id)
                ->delete();
            if($deleteSample || $deleteSampleDetail) {
                DB::table('histories')
                    ->insert([
                        'name_history' => 'Delete Sample',
                        'content_history' => 'Hapus Sample Berhasil - '.$getDataSample->shift.' - '.$getDataSample->date_sample,
                        'alert_history' => 'danger',
                        'action_history' => 'trash',
                        'status' => 1,
                        'created_by' => Auth::user()->id,
                        'created_at' => Carbon::now(),
                        'updated_by' => Auth::user()->id,
                        'updated_at' => Carbon::now()
                    ]);
                return json_encode(['code' => 1, 'message' => 'Hapus Sample Berhasil']);
            } else {
                return json_encode(['code' => 0, 'message' => 'Hapus Sample gagal.']);
            }
        } else {
            return redirect()->back()->with('danger', 'Akses tidak diijinkan!');
        }
    }

}
