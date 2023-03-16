<?php

namespace App\Http\Controllers;

use DataTables;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PlugSampleController extends Controller
{
    public function role()
    {
        if (Auth::user()->role == 'SA' || Auth::user()->role == 'DU' || Auth::user()->role == 'FIN' || Auth::user()->role == 'MO' || Auth::user()->role == 'HRD' || Auth::user()->role == 'AUD' || Auth::user()->role == 'KW' || Auth::user()->role == 'AWH') {
            return 'grant';
        } elseif (Auth::user()->role == 'AP') {
            return 'grant';
        } elseif (Auth::user()->role == 'KP' || Auth::user()->role == 'SP') {
            return 'grant';
        } elseif (Auth::user()->role == 'KQC' || Auth::user()->role == 'QC') {
            return 'grant';
        } elseif (Auth::user()->role == 'KB' || Auth::user()->role == '' || Auth::user()->role == ' ' || Auth::user()->role == null) {
            return 'logout';
        }
    }

    public function index(Request $request)
    {
        if ($this->role() == 'grant') {
            $initialsName = Auth::user()->name;
            $name_array = explode(' ', trim($initialsName));
            $firstName = $name_array[0];
            $lastName = $name_array[count($name_array) - 1];

            return view('warehouse/plug-sample', compact('firstName', 'lastName'));
        } elseif ($this->role() == 'redirect') {
            return redirect()
                ->route('dashboard')
                ->with('warning', 'Anda tidak diperbolehkan masuk ke QC Sample!');
        } else {
            Auth::Logout();

            return redirect()
                ->route('auth-login')
                ->with('info', 'Akun Anda tidak diperbolehkan masuk kedalam sistem.');
        }
    }

    public function get_count_plug_sample(Request $request)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $countTotalSample = DB::table('plug_samples')
                    ->select('plug_samples.*')
                    ->where('plug_samples.status', 0)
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
        } elseif ($this->role() == 'redirect') {
            return redirect()
                ->route('dashboard')
                ->with('warning', 'Anda tidak diperbolehkan masuk ke QC Sample!');
        } else {
            Auth::Logout();

            return redirect()
                ->route('auth-login')
                ->with('info', 'Akun Anda tidak diperbolehkan masuk kedalam sistem.');
        }
    }

    public function get_all_plug_sample(Request $request)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $dataSample = DB::table('plug_samples')
                    ->join('users as users1', 'users1.id', 'plug_samples.created_by')
                    ->join('shifts', 'shifts.id', 'plug_samples.shift')
                    ->select('plug_samples.id', 'plug_samples.id_production', 'plug_samples.id_label', 'plug_samples.date_sample', 'plug_samples.status', 'shifts.shift', 'plug_samples.created_at', 'users1.name as created_by');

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
                            ->where('plug_sample_details.id_plug_sample', $row->id)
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
                        $dataSample['id_production'] = $row->id_production;
                        $dataSample['id_label'] = $row->id_label;
                        $dataSample['date_sample'] = $row->date_sample;
                        $dataSample['shift'] = $row->shift;

                        return view('components.warehouse.plug-sample.action', $dataSample);
                    })
                    ->rawColumns(['shift', 'total', 'created', 'action'])
                    ->escapeColumns([])
                    ->make();
            } else {
                return redirect()
                    ->back()
                    ->with('danger', 'Akses tidak diijinkan!');
            }
        } elseif ($this->role() == 'redirect') {
            return redirect()
                ->route('dashboard')
                ->with('warning', 'Anda tidak diperbolehkan masuk ke QC Sample!');
        } else {
            Auth::Logout();

            return redirect()
                ->route('auth-login')
                ->with('info', 'Akun Anda tidak diperbolehkan masuk kedalam sistem.');
        }
    }

    public function get_today_plug_sample(Request $request)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $dataSample = DB::table('plug_samples')
                    ->join('users as users1', 'users1.id', 'plug_samples.created_by')
                    ->join('shifts', 'shifts.id', 'plug_samples.shift')
                    ->select('plug_samples.id', 'plug_samples.id_production', 'plug_samples.id_label', 'plug_samples.date_sample', 'plug_samples.status', 'shifts.shift', 'plug_samples.created_at', 'users1.name as created_by')
                    ->where('plug_samples.created_at', '>=', Carbon::now()->today());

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
                            ->where('plug_sample_details.id_plug_sample', $row->id)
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
                        $dataSample['id_production'] = $row->id_production;
                        $dataSample['id_label'] = $row->id_label;
                        $dataSample['date_sample'] = $row->date_sample;
                        $dataSample['shift'] = $row->shift;

                        return view('components.warehouse.plug-sample.action', $dataSample);
                    })
                    ->rawColumns(['shift', 'total', 'created', 'action'])
                    ->escapeColumns([])
                    ->make();
            } else {
                return redirect()
                    ->back()
                    ->with('danger', 'Akses tidak diijinkan!');
            }
        } elseif ($this->role() == 'redirect') {
            return redirect()
                ->route('dashboard')
                ->with('warning', 'Anda tidak diperbolehkan masuk ke QC Sample!');
        } else {
            Auth::Logout();

            return redirect()
                ->route('auth-login')
                ->with('info', 'Akun Anda tidak diperbolehkan masuk kedalam sistem.');
        }
    }

    public function get_yesterday_plug_sample(Request $request)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $dataSample = DB::table('plug_samples')
                    ->join('users as users1', 'users1.id', 'plug_samples.created_by')
                    ->join('shifts', 'shifts.id', 'plug_samples.shift')
                    ->select('plug_samples.id', 'plug_samples.id_production', 'plug_samples.id_label', 'plug_samples.date_sample', 'plug_samples.status', 'shifts.shift', 'plug_samples.created_at', 'users1.name as created_by')
                    ->where('plug_samples.created_at', '>=', Carbon::now()->yesterday());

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
                            ->where('plug_sample_details.id_plug_sample', $row->id)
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
                        $dataSample['id_production'] = $row->id_production;
                        $dataSample['id_label'] = $row->id_label;
                        $dataSample['date_sample'] = $row->date_sample;
                        $dataSample['shift'] = $row->shift;

                        return view('components.warehouse.plug-sample.action', $dataSample);
                    })
                    ->rawColumns(['shift', 'total', 'created', 'action'])
                    ->escapeColumns([])
                    ->make();
            } else {
                return redirect()
                    ->back()
                    ->with('danger', 'Akses tidak diijinkan!');
            }
        } elseif ($this->role() == 'redirect') {
            return redirect()
                ->route('dashboard')
                ->with('warning', 'Anda tidak diperbolehkan masuk ke QC Sample!');
        } else {
            Auth::Logout();

            return redirect()
                ->route('auth-login')
                ->with('info', 'Akun Anda tidak diperbolehkan masuk kedalam sistem.');
        }
    }

    public function get_weekly_plug_sample(Request $request)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $dataSample = DB::table('plug_samples')
                    ->join('users as users1', 'users1.id', 'plug_samples.created_by')
                    ->join('shifts', 'shifts.id', 'plug_samples.shift')
                    ->select('plug_samples.id', 'plug_samples.id_production', 'plug_samples.id_label', 'plug_samples.date_sample', 'plug_samples.status', 'shifts.shift', 'plug_samples.created_at', 'users1.name as created_by')
                    ->whereBetween('plug_samples.created_at', [Carbon::now()->startOfWeek(), Carbon::now()->endOfWeek()]);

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
                            ->where('plug_sample_details.id_plug_sample', $row->id)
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
                        $dataSample['id_production'] = $row->id_production;
                        $dataSample['id_label'] = $row->id_label;
                        $dataSample['date_sample'] = $row->date_sample;
                        $dataSample['shift'] = $row->shift;

                        return view('components.warehouse.plug-sample.action', $dataSample);
                    })
                    ->rawColumns(['shift', 'total', 'created', 'action'])
                    ->escapeColumns([])
                    ->make();
            } else {
                return redirect()
                    ->back()
                    ->with('danger', 'Akses tidak diijinkan!');
            }
        } elseif ($this->role() == 'redirect') {
            return redirect()
                ->route('dashboard')
                ->with('warning', 'Anda tidak diperbolehkan masuk ke QC Sample!');
        } else {
            Auth::Logout();

            return redirect()
                ->route('auth-login')
                ->with('info', 'Akun Anda tidak diperbolehkan masuk kedalam sistem.');
        }
    }

    public function get_monthly_plug_sample(Request $request)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $dataSample = DB::table('plug_samples')
                    ->join('users as users1', 'users1.id', 'plug_samples.created_by')
                    ->join('shifts', 'shifts.id', 'plug_samples.shift')
                    ->select('plug_samples.id', 'plug_samples.id_production', 'plug_samples.id_label', 'plug_samples.date_sample', 'plug_samples.status', 'shifts.shift', 'plug_samples.created_at', 'users1.name as created_by')
                    ->whereBetween('plug_samples.created_at', [Carbon::now()->startOfMonth(), Carbon::now()->endOfMonth()]);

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
                            ->where('plug_sample_details.id_plug_sample', $row->id)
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
                        $dataSample['id_production'] = $row->id_production;
                        $dataSample['id_label'] = $row->id_label;
                        $dataSample['date_sample'] = $row->date_sample;
                        $dataSample['shift'] = $row->shift;

                        return view('components.warehouse.plug-sample.action', $dataSample);
                    })
                    ->rawColumns(['shift', 'total', 'created', 'action'])
                    ->escapeColumns([])
                    ->make();
            } else {
                return redirect()
                    ->back()
                    ->with('danger', 'Akses tidak diijinkan!');
            }
        } elseif ($this->role() == 'redirect') {
            return redirect()
                ->route('dashboard')
                ->with('warning', 'Anda tidak diperbolehkan masuk ke QC Sample!');
        } else {
            Auth::Logout();

            return redirect()
                ->route('auth-login')
                ->with('info', 'Akun Anda tidak diperbolehkan masuk kedalam sistem.');
        }
    }

    public function get_shift_plug_sample(Request $request)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $term = trim($request->q);
                if (empty($term)) {
                    $tags = DB::table('shifts')
                        ->select('shifts.*')
                        ->get();
                    $formatted_tags = [];
                    foreach ($tags as $tag) {
                        $formatted_tags[] = ['id' => $tag->id, 'text' => $tag->shift.' ('.$tag->work_hour_first.' - '.$tag->work_hour_last.' WIB)'];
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
                    $formatted_tags[] = ['id' => $tag->id, 'text' => $tag->shift.' ('.$tag->work_hour_first.' - '.$tag->work_hour_last.' WIB)'];
                }

                return response()->json($formatted_tags);
            } else {
                return redirect()
                    ->back()
                    ->with('danger', 'Akses tidak diijinkan!');
            }
        } elseif ($this->role() == 'redirect') {
            return redirect()
                ->route('dashboard')
                ->with('warning', 'Anda tidak diperbolehkan masuk ke QC Sample!');
        } else {
            Auth::Logout();

            return redirect()
                ->route('auth-login')
                ->with('info', 'Akun Anda tidak diperbolehkan masuk kedalam sistem.');
        }
    }

    public function get_label_plug_sample(Request $request)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $term = trim($request->q);
                if (empty($term)) {
                    $tags = DB::table('productions')
                        ->join('shifts', 'shifts.id', 'productions.shift')
                        ->join('labels', 'labels.id', 'productions.id_label')
                        ->select('productions.id as id', 'productions.tanggal_permintaan as tanggal_permintaan', 'shifts.shift as shift', 'productions.id_label as ids', 'labels.label as labels', 'productions.updated_at')
                        ->get();
                    $formatted_tags = [];
                    foreach ($tags as $tag) {
                        $date = date('d M Y H:i:s', strtotime($tag->updated_at));
                        $formatted_tags[] = ['id' => $tag->id.'-'.$tag->ids, 'text' => $tag->labels.' ['.$tag->shift.' - '.$date.' WIB]'];
                    }

                    return response()->json($formatted_tags);
                }
                $tags = DB::table('productions')
                    ->join('shifts', 'shifts.id', 'productions.shift')
                    ->join('labels', 'labels.id', 'productions.id_label')
                    ->select('productions.id as id', 'productions.tanggal_permintaan as tanggal_permintaan', 'shifts.shift as shift', 'productions.id_label as ids', 'labels.label as labels', 'productions.updated_at')
                    ->where('labels.label', 'LIKE', "%$term%")
                    ->get();
                $formatted_tags = [];
                foreach ($tags as $tag) {
                    $date = date('d M Y H:i:s', strtotime($tag->updated_at));
                    $formatted_tags[] = ['id' => $tag->id.'-'.$tag->ids, 'text' => $tag->labels.' ['.$tag->shift.' - '.$date.' WIB]'];
                }

                return response()->json($formatted_tags);
            } else {
                return redirect()
                    ->back()
                    ->with('danger', 'Akses tidak diijinkan!');
            }
        } elseif ($this->role() == 'redirect') {
            return redirect()
                ->route('dashboard')
                ->with('warning', 'Anda tidak diperbolehkan masuk ke QC Sample!');
        } else {
            Auth::Logout();

            return redirect()
                ->route('auth-login')
                ->with('info', 'Akun Anda tidak diperbolehkan masuk kedalam sistem.');
        }
    }

    public function get_po_plug_sample(Request $request)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $term = trim($request->q);
                if (empty($term)) {
                    $tags = DB::table('labels')
                        ->select('labels.*')
                        ->get();
                    $formatted_tags = [];
                    foreach ($tags as $tag) {
                        $formatted_tags[] = ['id' => $tag->id, 'text' => $tag->label];
                    }

                    return response()->json($formatted_tags);
                }
                $tags = DB::table('labels')
                    ->select('labels.*')
                    ->where('labels.label', 'LIKE', "%$term%")
                    ->orWhere('labels.label_barcode', 'LIKE', "%$term%")
                    ->get();
                $formatted_tags = [];
                foreach ($tags as $tag) {
                    $formatted_tags[] = ['id' => $tag->id, 'text' => $tag->label];
                }

                return response()->json($formatted_tags);
            } else {
                return redirect()
                    ->back()
                    ->with('danger', 'Akses tidak diijinkan!');
            }
        } elseif ($this->role() == 'redirect') {
            return redirect()
                ->route('dashboard')
                ->with('warning', 'Anda tidak diperbolehkan masuk ke QC Sample!');
        } else {
            Auth::Logout();

            return redirect()
                ->route('auth-login')
                ->with('info', 'Akun Anda tidak diperbolehkan masuk kedalam sistem.');
        }
    }

    public function get_rapid_test_plug_sample(Request $request)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $term = trim($request->q);
                if (empty($term)) {
                    $tags = DB::table('labels')
                        ->select('labels.*')
                        ->get();
                    $formatted_tags = [];
                    foreach ($tags as $tag) {
                        $formatted_tags[] = ['id' => $tag->id, 'text' => $tag->label];
                    }

                    return response()->json($formatted_tags);
                }
                $tags = DB::table('labels')
                    ->select('labels.*')
                    ->where('labels.label', 'LIKE', "%$term%")
                    ->orWhere('labels.label_barcode', 'LIKE', "%$term%")
                    ->get();
                $formatted_tags = [];
                foreach ($tags as $tag) {
                    $formatted_tags[] = ['id' => $tag->id, 'text' => $tag->label];
                }

                return response()->json($formatted_tags);
            } else {
                return redirect()
                    ->back()
                    ->with('danger', 'Akses tidak diijinkan!');
            }
        } elseif ($this->role() == 'redirect') {
            return redirect()
                ->route('dashboard')
                ->with('warning', 'Anda tidak diperbolehkan masuk ke QC Sample!');
        } else {
            Auth::Logout();

            return redirect()
                ->route('auth-login')
                ->with('info', 'Akun Anda tidak diperbolehkan masuk kedalam sistem.');
        }
    }

    public function get_supervisor_plug_sample(Request $request)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $term = trim($request->q);
                if (empty($term)) {
                    $tags = DB::table('users')
                        ->select('users.*')
                        ->where('users.status', 1)
                        ->get();
                    $formatted_tags = [];
                    foreach ($tags as $tag) {
                        $formatted_tags[] = ['id' => $tag->id, 'text' => $tag->name];
                    }

                    return response()->json($formatted_tags);
                }
                $tags = DB::table('users')
                    ->select('users.*')
                    ->where('users.status', 1)
                    ->where('users.name', 'LIKE', "%$term%")
                    ->get();
                $formatted_tags = [];
                foreach ($tags as $tag) {
                    $formatted_tags[] = ['id' => $tag->id, 'text' => $tag->name];
                }

                return response()->json($formatted_tags);
            } else {
                return redirect()
                    ->back()
                    ->with('danger', 'Akses tidak diijinkan!');
            }
        } elseif ($this->role() == 'redirect') {
            return redirect()
                ->route('dashboard')
                ->with('warning', 'Anda tidak diperbolehkan masuk ke QC Sample!');
        } else {
            Auth::Logout();

            return redirect()
                ->route('auth-login')
                ->with('info', 'Akun Anda tidak diperbolehkan masuk kedalam sistem.');
        }
    }

    public function add_plug_sample(Request $request)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $statusForm = $request['status_form'];
                $po = $request['po'];
                $label = $request['label'];
                $explodedLabel = str_replace('-', ',', $label);
                $labelProduction = explode(',', $explodedLabel);
                $supervisorProduction = $request['supervisor'];
                $shift = $request['shift'];
                $dateSample = date('Y-m-d', strtotime($request['date_sample']));
                $dateSampleNow = date('Y-m-d', strtotime(Carbon::now()));
                if ($statusForm != null) {
                    if ($statusForm == 'share-line') {
                        if ($label != null || $supervisorProduction != null || $shift != null) {
                            $UVInLabelProduction = DB::table('ultraviolets')
                                ->join('share_lines', 'share_lines.id', 'ultraviolets.id_share_line')
                                ->where('ultraviolets.id_production', $labelProduction[0])
                                ->where('ultraviolets.id_label', $labelProduction[1])
                                ->where('ultraviolets.status', 0)
                                ->where('ultraviolets.status_sample', 0)
                                ->where('ultraviolets.ketentuan_karung', '>=', 10.04)
                                ->whereIn('ultraviolets.status_sorting', [1])
                            //->whereNotIn('ultraviolets.status_ultraviolet', [92, 93])
                                ->whereNotIn('ultraviolets.status_ultraviolet', [92, 93, 94, 96, 97, 98, 99])
                                ->where('share_lines.shift', $shift)
                                ->where('share_lines.id_supervisor', $supervisorProduction)
                                ->whereNot('ultraviolets.hasil_bagi_karung', 0)
                                ->select('ultraviolets.*')
                                ->get();
                            if ($UVInLabelProduction) {
                                $addSample = DB::table('plug_samples')->insertGetId([
                                    'shift' => $shift,
                                    'id_production' => $labelProduction[0],
                                    'id_label' => $labelProduction[1],
                                    'date_sample' => $dateSampleNow,
                                    'status' => 0,
                                    'created_by' => Auth::user()->id,
                                    'created_at' => Carbon::now(),
                                    'updated_by' => Auth::user()->id,
                                    'updated_at' => Carbon::now(),
                                ]);
                                if ($addSample) {
                                    foreach ($UVInLabelProduction as $key => $UVInLabelProduction) {
                                        $labelShortened = str_replace(['/'], '.', $UVInLabelProduction->label_ultraviolet);
                                        $labelShortenedArray = explode('.', $labelShortened);
                                        $labelSampleShortened = $labelShortenedArray[0].'.'.$labelShortenedArray[1].'.'.$labelShortenedArray[2].'.'.$labelShortenedArray[3];
                                        $labelSampleShortenedBarcode = $labelShortenedArray[0].$labelShortenedArray[1].$labelShortenedArray[2].$labelShortenedArray[3];
                                        $labelSampleShipment = $labelShortenedArray[1];
                                        $labelSampleShipmentBarcode = $labelShortenedArray[1];
                                        for ($sackLists = 0; $sackLists < $UVInLabelProduction->hasil_bagi_karung; $sackLists++) {
                                            $quickAddDetailSample = DB::table('plug_sample_details')->insertGetId([
                                                'id_plug_sample' => $addSample,
                                                'id_ultraviolet' => $UVInLabelProduction->id,
                                                'label_sample' => $UVInLabelProduction->label_ultraviolet.'/'.$sackLists + 1,
                                                'label_sample_barcode' => $UVInLabelProduction->label_ultraviolet_barcode.$sackLists + 1,
                                                'label_sample_short' => $labelSampleShortened,
                                                'label_sample_short_barcode' => $labelSampleShortenedBarcode,
                                                'label_sample_shipment' => $labelSampleShipment,
                                                'label_sample_shipment_barcode' => $labelSampleShipmentBarcode,
                                                'no_bagian' => $sackLists + 1,
                                                'berat_sampel' => $UVInLabelProduction->ketentuan_karung,
                                                'sampel' => null,
                                                'hasil_sampel' => 0,
                                                'status' => 0,
                                                'created_by' => Auth::user()->id,
                                                'created_at' => Carbon::now(),
                                                'updated_by' => Auth::user()->id,
                                                'updated_at' => Carbon::now(),
                                            ]);
                                        }
                                        $updateSampleInUV = DB::table('ultraviolets')
                                            ->where('id', $UVInLabelProduction->id)
                                            ->where('label_ultraviolet', $UVInLabelProduction->label_ultraviolet)
                                            ->where('label_ultraviolet_barcode', $UVInLabelProduction->label_ultraviolet_barcode)
                                            ->where('status', 0)
                                            ->where('ketentuan_karung', '>=', 10.04)
                                            ->where('status_sorting', 1)
                                            ->where('status_final', 1)
                                            ->update([
                                                'status' => 1,
                                                'status_sample' => 1,
                                                'updated_by' => Auth::user()->id,
                                                'updated_at' => Carbon::now(),
                                            ]);
                                    }
                                    DB::table('histories')->insert([
                                        'name_history' => 'Save Sample',
                                        'content_history' => 'Simpan Sample Berhasil - '.$shift.' - '.$dateSample,
                                        'alert_history' => 'success',
                                        'action_history' => 'plus',
                                        'status' => 1,
                                        'created_by' => Auth::user()->id,
                                        'created_at' => Carbon::now(),
                                        'updated_by' => Auth::user()->id,
                                        'updated_at' => Carbon::now(),
                                    ]);

                                    return json_encode(['code' => 1, 'message' => 'Simpan Sample Berhasil']);
                                } else {
                                    return json_encode(['code' => 0, 'message' => 'Simpan Sample gagal.']);
                                }
                            } else {
                                return json_encode(['code' => 0, 'message' => 'Share Line tidak Ditemukan!']);
                            }
                        } else {
                            return json_encode(['code' => 0, 'message' => 'Input Sample tidak boleh kosong.']);
                        }
                    }
                    if ($statusForm == 'sh') {
                        if ($po != null || $shift != null) {
                            $UVInLabelProduction = DB::table('ultraviolets')
                                ->where('ultraviolets.id_label', $po)
                            // ->where('ultraviolets.id_production', null)
                            // ->where('ultraviolets.id_share_line', null)
                                ->where('ultraviolets.status', 0)
                                ->where('ultraviolets.status_sample', 0)
                                ->where('ultraviolets.ketentuan_karung', '>=', 10.04)
                                ->where('ultraviolets.berat_bruto_ultraviolet', 0)
                                ->where('ultraviolets.berat_keranjang_ultraviolet', 0)
                                ->where('ultraviolets.berat_netto_ultraviolet', 0)
                                ->where('ultraviolets.susut_ultraviolet', 0)
                                ->whereIn('ultraviolets.status_sorting', [1])
                                ->whereIn('ultraviolets.status_final', [1])
                                ->whereIn('ultraviolets.status_ultraviolet', [92, 93])
                            //->whereNotIn('ultraviolets.status_ultraviolet', [94, 96, 97, 98, 99])
                                ->select('ultraviolets.*')
                                ->get();
                            if ($UVInLabelProduction) {
                                $addSample = DB::table('plug_samples')->insertGetId([
                                    'shift' => $shift,
                                    'id_production' => 0,
                                    'id_label' => $po,
                                    'date_sample' => $dateSampleNow,
                                    'status' => 0,
                                    'created_by' => Auth::user()->id,
                                    'created_at' => Carbon::now(),
                                    'updated_by' => Auth::user()->id,
                                    'updated_at' => Carbon::now(),
                                ]);
                                if ($addSample) {
                                    foreach ($UVInLabelProduction as $key => $UVInLabelProduction) {
                                        $labelShortened = str_replace(['/'], '.', $UVInLabelProduction->label_ultraviolet);
                                        $labelShortenedArray = explode('.', $labelShortened);
                                        $labelSampleShortened = $labelShortenedArray[0].'.'.$labelShortenedArray[1].'.'.$labelShortenedArray[2].'.'.$labelShortenedArray[3];
                                        $labelSampleShortenedBarcode = $labelShortenedArray[0].$labelShortenedArray[1].$labelShortenedArray[2].$labelShortenedArray[3];
                                        $labelSampleShipment = $labelShortenedArray[1];
                                        $labelSampleShipmentBarcode = $labelShortenedArray[1];
                                        $getDataSHFinish = DB::table('ultraviolets')
                                        //->where('ultraviolets.status', 0)
                                        //->where('ultraviolets.status_sample', 0)
                                            ->where('ultraviolets.no_bagian', '<', $UVInLabelProduction->no_bagian)
                                            ->where('ultraviolets.produk_bahan_baku', $UVInLabelProduction->produk_bahan_baku)
                                            ->where('ultraviolets.status_sorting', 1)
                                            ->where('ultraviolets.status_final', 1)
                                        //->where('ultraviolets.id_production',$idp)
                                            ->where('ultraviolets.id_label', $po)
                                            ->where('ultraviolets.label_ultraviolet', $UVInLabelProduction->label_ultraviolet)
                                            ->whereIn('ultraviolets.status_ultraviolet', [93])
                                            ->pluck('ultraviolets.hasil_bagi_karung')
                                            ->sum();
                                        if ($getDataSHFinish) {
                                            $sackNumber = $getDataSHFinish;
                                        } else {
                                            $sackNumber = 0;
                                        }
                                        for ($sackLists = 0; $sackLists < $UVInLabelProduction->hasil_bagi_karung; $sackLists++) {
                                            $quickAddDetailSample = DB::table('plug_sample_details')->insertGetId([
                                                'id_plug_sample' => $addSample,
                                                'id_ultraviolet' => $UVInLabelProduction->id,
                                                'label_sample' => $UVInLabelProduction->label_ultraviolet.'/'.$sackLists + $sackNumber + 1,
                                                'label_sample_barcode' => $UVInLabelProduction->label_ultraviolet_barcode.$sackLists + $sackNumber + 1,
                                                'label_sample_short' => $labelSampleShortened,
                                                'label_sample_short_barcode' => $labelSampleShortenedBarcode,
                                                'label_sample_shipment' => $labelSampleShipment,
                                                'label_sample_shipment_barcode' => $labelSampleShipmentBarcode,
                                                'no_bagian' => $sackLists + $sackNumber + 1,
                                                'berat_sampel' => $UVInLabelProduction->ketentuan_karung,
                                                'sampel' => null,
                                                'hasil_sampel' => 0,
                                                'status' => 0,
                                                'created_by' => Auth::user()->id,
                                                'created_at' => Carbon::now(),
                                                'updated_by' => Auth::user()->id,
                                                'updated_at' => Carbon::now(),
                                            ]);
                                        }
                                        $updateSampleInUV = DB::table('ultraviolets')
                                            ->where('id', $UVInLabelProduction->id)
                                            ->where('label_ultraviolet', $UVInLabelProduction->label_ultraviolet)
                                            ->where('label_ultraviolet_barcode', $UVInLabelProduction->label_ultraviolet_barcode)
                                            ->where('status', 0)
                                            ->where('ketentuan_karung', '>=', 10.04)
                                            ->where('status_sorting', 1)
                                            ->where('status_final', 1)
                                            ->update([
                                                'status' => 1,
                                                'status_sample' => 1,
                                                'updated_by' => Auth::user()->id,
                                                'updated_at' => Carbon::now(),
                                            ]);
                                    }
                                    DB::table('histories')->insert([
                                        'name_history' => 'Save Sample',
                                        'content_history' => 'Simpan Sample Berhasil - '.$shift.' - '.$dateSampleNow,
                                        'alert_history' => 'success',
                                        'action_history' => 'plus',
                                        'status' => 1,
                                        'created_by' => Auth::user()->id,
                                        'created_at' => Carbon::now(),
                                        'updated_by' => Auth::user()->id,
                                        'updated_at' => Carbon::now(),
                                    ]);

                                    return json_encode(['code' => 1, 'message' => 'Simpan Sample Berhasil']);
                                } else {
                                    return json_encode(['code' => 0, 'message' => 'Simpan Sample gagal.']);
                                }
                            } else {
                                return json_encode(['code' => 0, 'message' => 'Sisa Hasil tidak Ditemukan!']);
                            }
                        } else {
                            return json_encode(['code' => 0, 'message' => 'Input Sample tidak boleh kosong.']);
                        }
                    } elseif ($statusForm == 'sample') {
                        if ($shift != null || $dateSample != null) {
                            $addSample = DB::table('plug_samples')->insertGetId([
                                'shift' => $shift,
                                'date_sample' => $dateSample,
                                'status' => 0,
                                'created_by' => Auth::user()->id,
                                'created_at' => Carbon::now(),
                                'updated_by' => Auth::user()->id,
                                'updated_at' => Carbon::now(),
                            ]);
                            if ($addSample) {
                                DB::table('histories')->insert([
                                    'name_history' => 'Save Sample',
                                    'content_history' => 'Simpan Sample Berhasil - '.$shift.' - '.$dateSample,
                                    'alert_history' => 'success',
                                    'action_history' => 'plus',
                                    'status' => 1,
                                    'created_by' => Auth::user()->id,
                                    'created_at' => Carbon::now(),
                                    'updated_by' => Auth::user()->id,
                                    'updated_at' => Carbon::now(),
                                ]);

                                return json_encode(['code' => 1, 'message' => 'Simpan Sample Berhasil']);
                            } else {
                                return json_encode(['code' => 0, 'message' => 'Simpan Sample gagal.']);
                            }
                        } else {
                            return json_encode(['code' => 0, 'message' => 'Input Sample tidak boleh kosong.']);
                        }
                    } else {
                        return json_encode(['code' => 0, 'message' => 'Input Sample salah perintah!']);
                    }
                } else {
                    return json_encode(['code' => 0, 'message' => 'Input Sample tidak boleh kosong.']);
                }
            } else {
                return redirect()
                    ->back()
                    ->with('danger', 'Akses tidak diijinkan!');
            }
        } elseif ($this->role() == 'redirect') {
            return redirect()
                ->route('dashboard')
                ->with('warning', 'Anda tidak diperbolehkan masuk ke QC Sample!');
        } else {
            Auth::Logout();

            return redirect()
                ->route('auth-login')
                ->with('info', 'Akun Anda tidak diperbolehkan masuk kedalam sistem.');
        }
    }

    public function update_plug_sample(Request $request, $id)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $idSample = $request['id'];
                $shift = $request['shift'];
                $dateSample = date('Y-m-d', strtotime($request['date_sample']));
                if ($idSample != null || $shift != null || $dateSample != null) {
                    $updateSample = DB::table('plug_samples')
                        ->where('id', $id)
                        ->update([
                            'shift' => $shift,
                            'date_sample' => $dateSample,
                            'updated_by' => Auth::user()->id,
                            'updated_at' => Carbon::now(),
                        ]);
                    if ($updateSample) {
                        DB::table('histories')->insert([
                            'name_history' => 'Update Sample',
                            'content_history' => 'Update Sample Berhasil - '.$shift.' - '.$dateSample,
                            'alert_history' => 'warning',
                            'action_history' => 'edit',
                            'status' => 1,
                            'created_by' => Auth::user()->id,
                            'created_at' => Carbon::now(),
                            'updated_by' => Auth::user()->id,
                            'updated_at' => Carbon::now(),
                        ]);

                        return json_encode(['code' => 1, 'message' => 'Update Sample Berhasil']);
                    } else {
                        return json_encode(['code' => 0, 'message' => 'Update Sample gagal.']);
                    }
                } else {
                    return json_encode(['code' => 0, 'message' => 'Input Sample tidak boleh kosong.']);
                }
            } else {
                return redirect()
                    ->back()
                    ->with('danger', 'Akses tidak diijinkan!');
            }
        } elseif ($this->role() == 'redirect') {
            return redirect()
                ->route('dashboard')
                ->with('warning', 'Anda tidak diperbolehkan masuk ke QC Sample!');
        } else {
            Auth::Logout();

            return redirect()
                ->route('auth-login')
                ->with('info', 'Akun Anda tidak diperbolehkan masuk kedalam sistem.');
        }
    }

    public function destroy_plug_sample(Request $request, $id)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $checkDataMetalDetector = DB::table('metal_detector_details')
                    ->where('id_plug_sample', $id)
                    ->select('*')
                    ->first();
                $checkDataRapidTest = DB::table('rapid_test_details')
                    ->where('id_plug_sample', $id)
                    ->select('*')
                    ->first();
                $checkDataRacking = DB::table('racking_details')
                    ->where('id_plug_sample', $id)
                    ->select('*')
                    ->first();
                $checkDataAuthrorityProduct = DB::table('authority_product_details')
                    ->where('id_plug_sample', $id)
                    ->select('*')
                    ->first();
                if (! $checkDataMetalDetector || ! $checkDataRapidTest || ! $checkDataRacking || ! $checkDataAuthrorityProduct) {
                    $checkDataDetail = DB::table('plug_sample_details')
                        ->where('id_plug_sample', $id)
                        ->select('*')
                        ->first();
                    if (! $checkDataDetail) {
                        $getDataSample = DB::table('plug_samples')
                            ->join('shifts', 'shifts.id', 'plug_samples.shift')
                            ->select('plug_samples.*', 'shifts.shift')
                            ->where('plug_samples.id', $id)
                            ->first();
                        $getDataDetailSample = DB::table('plug_sample_details')
                            ->join('plug_samples', 'plug_samples.id', 'plug_sample_details.id_plug_sample')
                            ->select('*')
                            ->where('id_plug_sample', $id)
                            ->get();
                        foreach ($getDataDetailSample as $key => $getDataDetailSample) {
                            $updateUV = DB::table('ultraviolets')
                                ->where('id', $getDataDetailSample->id_ultraviolet)
                                ->update([
                                    'status' => 0,
                                    'status_sample' => 0,
                                    'updated_by' => Auth::user()->id,
                                    'updated_at' => Carbon::now(),
                                ]);
                            $checkSampleInUV = DB::table('ultraviolets')
                                ->where('id', $getDataDetailSample->id_ultraviolet)
                                ->where('id_plug_sample', $id)
                                ->select('*')
                                ->get();
                            if ($checkSampleInUV) {
                                $deleteSampleInUV = DB::table('ultraviolets')
                                    ->where('id', $getDataDetailSample->id_ultraviolet)
                                    ->where('id_plug_sample', $id)
                                    ->delete();
                            }
                        }
                        $deleteSample = DB::table('plug_samples')
                            ->where('id', $id)
                            ->delete();
                        $deleteSampleDetail = DB::table('plug_sample_details')
                            ->where('id_plug_sample', $id)
                            ->delete();
                        if ($deleteSample || $deleteSampleDetail) {
                            DB::table('histories')->insert([
                                'name_history' => 'Delete Sample',
                                'content_history' => 'Hapus Sample Berhasil - '.$getDataSample->shift.' - '.$getDataSample->date_sample,
                                'alert_history' => 'danger',
                                'action_history' => 'trash',
                                'status' => 1,
                                'created_by' => Auth::user()->id,
                                'created_at' => Carbon::now(),
                                'updated_by' => Auth::user()->id,
                                'updated_at' => Carbon::now(),
                            ]);

                            return json_encode(['code' => 1, 'message' => 'Hapus Sample Berhasil']);
                        } else {
                            return json_encode(['code' => 0, 'message' => 'Hapus Sample gagal.']);
                        }
                    } else {
                        return json_encode(['code' => 0, 'message' => 'Data Detail Sample Masih Ada!']);
                    }
                } elseif ($checkDataMetalDetector) {
                    return json_encode(['code' => 0, 'message' => 'Data Sample Ada di Metal Detector!']);
                } elseif ($checkDataRapidTest) {
                    return json_encode(['code' => 0, 'message' => 'Data Sample Ada di Rapid Test!']);
                } elseif ($checkDataRacking) {
                    return json_encode(['code' => 0, 'message' => 'Data Sample Ada di Racking!']);
                } elseif ($checkDataAuthrorityProduct) {
                    return json_encode(['code' => 0, 'message' => 'Data Sample Ada di OKKPD!']);
                }
            } else {
                return redirect()
                    ->back()
                    ->with('danger', 'Akses tidak diijinkan!');
            }
        } elseif ($this->role() == 'redirect') {
            return redirect()
                ->route('dashboard')
                ->with('warning', 'Anda tidak diperbolehkan masuk ke QC Sample!');
        } else {
            Auth::Logout();

            return redirect()
                ->route('auth-login')
                ->with('info', 'Akun Anda tidak diperbolehkan masuk kedalam sistem.');
        }
    }
}
