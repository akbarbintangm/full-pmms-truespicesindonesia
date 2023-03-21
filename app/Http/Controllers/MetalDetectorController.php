<?php

namespace App\Http\Controllers;

use DataTables;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class MetalDetectorController extends Controller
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
            return 'redirect';
        } elseif (Auth::user()->role == 'KB' || Auth::user()->role == '' || Auth::user()->role == ' ' || Auth::user()->role == null) {
            return 'logout';
        }
    }

    public function index()
    {
        if ($this->role() == 'grant') {
            $initialsName = Auth::user()->name;
            $name_array = explode(' ', trim($initialsName));
            $firstName = $name_array[0];
            $lastName = $name_array[count($name_array) - 1];

            return view('warehouse/metal-detector', compact('firstName', 'lastName'));
        } elseif ($this->role() == 'redirect') {
            return redirect()
                ->route('dashboard')
                ->with('warning', 'Anda tidak diperbolehkan masuk ke Metal Detector!');
        } else {
            Auth::Logout();

            return redirect()
                ->route('auth-login')
                ->with('info', 'Akun Anda tidak diperbolehkan masuk kedalam sistem.');
        }
    }

    public function get_count_metal_detector(Request $request)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $countTotalMetalDetector = DB::table('metal_detectors')
                    ->select('metal_detectors.*')
                    ->where('metal_detectors.status', 0)
                    ->count();
                if ($countTotalMetalDetector) {
                    return json_encode(['code' => 1, 'count' => $countTotalMetalDetector]);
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
                ->with('warning', 'Anda tidak diperbolehkan masuk ke Metal Detector!');
        } else {
            Auth::Logout();

            return redirect()
                ->route('auth-login')
                ->with('info', 'Akun Anda tidak diperbolehkan masuk kedalam sistem.');
        }
    }

    public function get_supervisor_metal_detector(Request $request)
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
                ->with('warning', 'Anda tidak diperbolehkan masuk ke Metal Detector!');
        } else {
            Auth::Logout();

            return redirect()
                ->route('auth-login')
                ->with('info', 'Akun Anda tidak diperbolehkan masuk kedalam sistem.');
        }
    }

    public function get_shift_metal_detector(Request $request)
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
                ->with('warning', 'Anda tidak diperbolehkan masuk ke Metal Detector!');
        } else {
            Auth::Logout();

            return redirect()
                ->route('auth-login')
                ->with('info', 'Akun Anda tidak diperbolehkan masuk kedalam sistem.');
        }
    }

    public function get_pallet_metal_detector(Request $request)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $term = trim($request->q);
                if (empty($term)) {
                    $tags = DB::table('pallet_productions')
                        ->select('pallet_productions.*')
                        ->where('pallet_productions.status_metal_detector', 1)
                        ->whereNot('pallet_productions.status_metal_detector', 0)
                        ->get();
                    $formatted_tags = [];
                    foreach ($tags as $tag) {
                        $formatted_tags[] = ['id' => $tag->id, 'text' => $tag->pallet_code];
                    }

                    return response()->json($formatted_tags);
                }
                $tags = DB::table('pallet_productions')
                    ->select('pallet_productions.*')
                    ->where('pallet_productions.status_metal_detector', 1)
                    ->whereNot('pallet_productions.status_metal_detector', 0)
                    ->where('pallet_productions.pallet_code', 'LIKE', "%$term%")
                    ->orWhere('pallet_productions.pallet_code_barcode', 'LIKE', "%$term%")
                    ->where('pallet_productions.status_metal_detector', 1)
                    ->whereNot('pallet_productions.status_metal_detector', 0)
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
        } elseif ($this->role() == 'redirect') {
            return redirect()
                ->route('dashboard')
                ->with('warning', 'Anda tidak diperbolehkan masuk ke Metal Detector!');
        } else {
            Auth::Logout();

            return redirect()
                ->route('auth-login')
                ->with('info', 'Akun Anda tidak diperbolehkan masuk kedalam sistem.');
        }
    }

    public function get_history_metal_detector(Request $request)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $dataMetalDetector = DB::table('metal_detectors')
                    ->join('users as users1', 'users1.id', 'metal_detectors.created_by')
                    ->join('users as users2', 'users2.id', 'metal_detectors.id_supervisor')
                    ->join('shifts', 'shifts.id', 'metal_detectors.shift')
                    ->join('pallet_productions', 'pallet_productions.id', 'metal_detectors.id_pallet_production')
                    ->select('users2.name as supervisor', 'metal_detectors.date_metal_detector', 'metal_detectors.id', 'metal_detectors.status', 'pallet_productions.pallet_code', 'shifts.shift', 'metal_detectors.created_at', 'users1.name as created_by')
                    ->where('metal_detectors.status', 1);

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
                    ->addColumn('date', function ($row) {
                        $dataMetalDetector['id'] = $row->id;
                        $dataMetalDetector['date'] = $row->date_metal_detector;

                        return view('components.warehouse.metal-detector.date', $dataMetalDetector);
                    })
                    ->addColumn('total', function ($row) {
                        $dataMetalDetector['id'] = $row->id;
                        $dataMetalDetector['total'] = DB::table('metal_detector_details')
                            ->select('metal_detector_details.*')
                            ->where('metal_detector_details.id_metal_detector', $row->id)
                            ->count();

                        return view('components.warehouse.metal-detector.total', $dataMetalDetector);
                    })
                    ->addColumn('supervisor', function ($row) {
                        $dataMetalDetector['id'] = $row->id;
                        $dataMetalDetector['supervisor'] = $row->supervisor;

                        return view('components.warehouse.metal-detector.supervisor', $dataMetalDetector);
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
                        $dataMetalDetector['date'] = $row->date_metal_detector;
                        $dataMetalDetector['supervisor'] = $row->supervisor;
                        $dataMetalDetector['total'] = DB::table('metal_detector_details')
                            ->select('metal_detector_details.*')
                            ->where('metal_detector_details.id_metal_detector', $row->id)
                            ->count();

                        return view('components.warehouse.metal-detector.action', $dataMetalDetector);
                    })
                    ->rawColumns(['pallet', 'shift', 'date', 'total', 'supervisor', 'created', 'action'])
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
                ->with('warning', 'Anda tidak diperbolehkan masuk ke Metal Detector!');
        } else {
            Auth::Logout();

            return redirect()
                ->route('auth-login')
                ->with('info', 'Akun Anda tidak diperbolehkan masuk kedalam sistem.');
        }
    }

    public function get_all_metal_detector(Request $request)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $dataMetalDetector = DB::table('metal_detectors')
                    ->join('users as users1', 'users1.id', 'metal_detectors.created_by')
                    ->join('users as users2', 'users2.id', 'metal_detectors.id_supervisor')
                    ->join('shifts', 'shifts.id', 'metal_detectors.shift')
                    ->join('pallet_productions', 'pallet_productions.id', 'metal_detectors.id_pallet_production')
                    ->select('users2.name as supervisor', 'metal_detectors.date_metal_detector', 'metal_detectors.id', 'metal_detectors.status', 'pallet_productions.pallet_code', 'shifts.shift', 'metal_detectors.created_at', 'users1.name as created_by')
                    ->where('metal_detectors.status', 0)
                    ->orderBy('metal_detectors.created_at', 'ASC');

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
                    ->addColumn('date', function ($row) {
                        $dataMetalDetector['id'] = $row->id;
                        $dataMetalDetector['date'] = $row->date_metal_detector;

                        return view('components.warehouse.metal-detector.date', $dataMetalDetector);
                    })
                    ->addColumn('total', function ($row) {
                        $dataMetalDetector['id'] = $row->id;
                        $dataMetalDetector['total'] = DB::table('metal_detector_details')
                            ->select('metal_detector_details.*')
                            ->where('metal_detector_details.id_metal_detector', $row->id)
                            ->count();

                        return view('components.warehouse.metal-detector.total', $dataMetalDetector);
                    })
                    ->addColumn('supervisor', function ($row) {
                        $dataMetalDetector['id'] = $row->id;
                        $dataMetalDetector['supervisor'] = $row->supervisor;

                        return view('components.warehouse.metal-detector.supervisor', $dataMetalDetector);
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
                        $dataMetalDetector['date'] = $row->date_metal_detector;
                        $dataMetalDetector['supervisor'] = $row->supervisor;

                        return view('components.warehouse.metal-detector.action', $dataMetalDetector);
                    })
                    ->rawColumns(['pallet', 'shift', 'date', 'total', 'supervisor', 'created', 'action'])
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
                ->with('warning', 'Anda tidak diperbolehkan masuk ke Metal Detector!');
        } else {
            Auth::Logout();

            return redirect()
                ->route('auth-login')
                ->with('info', 'Akun Anda tidak diperbolehkan masuk kedalam sistem.');
        }
    }

    public function get_today_metal_detector(Request $request)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $dataMetalDetector = DB::table('metal_detectors')
                    ->join('users as users1', 'users1.id', 'metal_detectors.created_by')
                    ->join('users as users2', 'users2.id', 'metal_detectors.id_supervisor')
                    ->join('shifts', 'shifts.id', 'metal_detectors.shift')
                    ->join('pallet_productions', 'pallet_productions.id', 'metal_detectors.id_pallet_production')
                    ->select('users2.name as supervisor', 'metal_detectors.date_metal_detector', 'metal_detectors.id', 'metal_detectors.status', 'pallet_productions.pallet_code', 'shifts.shift', 'metal_detectors.created_at', 'users1.name as created_by')
                    ->where('metal_detectors.created_at', '>=', Carbon::now()->today())
                    ->where('metal_detectors.status', 0);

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
                    ->addColumn('date', function ($row) {
                        $dataMetalDetector['id'] = $row->id;
                        $dataMetalDetector['date'] = $row->date_metal_detector;

                        return view('components.warehouse.metal-detector.date', $dataMetalDetector);
                    })
                    ->addColumn('total', function ($row) {
                        $dataMetalDetector['id'] = $row->id;
                        $dataMetalDetector['total'] = DB::table('metal_detector_details')
                            ->select('metal_detector_details.*')
                            ->where('metal_detector_details.id_metal_detector', $row->id)
                            ->count();

                        return view('components.warehouse.metal-detector.total', $dataMetalDetector);
                    })
                    ->addColumn('supervisor', function ($row) {
                        $dataMetalDetector['id'] = $row->id;
                        $dataMetalDetector['supervisor'] = $row->supervisor;

                        return view('components.warehouse.metal-detector.supervisor', $dataMetalDetector);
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
                        $dataMetalDetector['date'] = $row->date_metal_detector;
                        $dataMetalDetector['supervisor'] = $row->supervisor;

                        return view('components.warehouse.metal-detector.action', $dataMetalDetector);
                    })
                    ->rawColumns(['pallet', 'shift', 'date', 'total', 'supervisor', 'created', 'action'])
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
                ->with('warning', 'Anda tidak diperbolehkan masuk ke Metal Detector!');
        } else {
            Auth::Logout();

            return redirect()
                ->route('auth-login')
                ->with('info', 'Akun Anda tidak diperbolehkan masuk kedalam sistem.');
        }
    }

    public function get_yesterday_metal_detector(Request $request)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $dataMetalDetector = DB::table('metal_detectors')
                    ->join('users as users1', 'users1.id', 'metal_detectors.created_by')
                    ->join('users as users2', 'users2.id', 'metal_detectors.id_supervisor')
                    ->join('shifts', 'shifts.id', 'metal_detectors.shift')
                    ->join('pallet_productions', 'pallet_productions.id', 'metal_detectors.id_pallet_production')
                    ->select('users2.name as supervisor', 'metal_detectors.date_metal_detector', 'metal_detectors.id', 'metal_detectors.status', 'pallet_productions.pallet_code', 'shifts.shift', 'metal_detectors.created_at', 'users1.name as created_by')
                    ->where('metal_detectors.created_at', '>=', Carbon::now()->yesterday())
                    ->where('metal_detectors.status', 0);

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
                    ->addColumn('date', function ($row) {
                        $dataMetalDetector['id'] = $row->id;
                        $dataMetalDetector['date'] = $row->date_metal_detector;

                        return view('components.warehouse.metal-detector.date', $dataMetalDetector);
                    })
                    ->addColumn('total', function ($row) {
                        $dataMetalDetector['id'] = $row->id;
                        $dataMetalDetector['total'] = DB::table('metal_detector_details')
                            ->select('metal_detector_details.*')
                            ->where('metal_detector_details.id_metal_detector', $row->id)
                            ->count();

                        return view('components.warehouse.metal-detector.total', $dataMetalDetector);
                    })
                    ->addColumn('supervisor', function ($row) {
                        $dataMetalDetector['id'] = $row->id;
                        $dataMetalDetector['supervisor'] = $row->supervisor;

                        return view('components.warehouse.metal-detector.supervisor', $dataMetalDetector);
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
                        $dataMetalDetector['date'] = $row->date_metal_detector;
                        $dataMetalDetector['supervisor'] = $row->supervisor;

                        return view('components.warehouse.metal-detector.action', $dataMetalDetector);
                    })
                    ->rawColumns(['pallet', 'shift', 'date', 'total', 'supervisor', 'created', 'action'])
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
                ->with('warning', 'Anda tidak diperbolehkan masuk ke Metal Detector!');
        } else {
            Auth::Logout();

            return redirect()
                ->route('auth-login')
                ->with('info', 'Akun Anda tidak diperbolehkan masuk kedalam sistem.');
        }
    }

    public function get_weekly_metal_detector(Request $request)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $dataMetalDetector = DB::table('metal_detectors')
                    ->join('users as users1', 'users1.id', 'metal_detectors.created_by')
                    ->join('users as users2', 'users2.id', 'metal_detectors.id_supervisor')
                    ->join('shifts', 'shifts.id', 'metal_detectors.shift')
                    ->join('pallet_productions', 'pallet_productions.id', 'metal_detectors.id_pallet_production')
                    ->select('users2.name as supervisor', 'metal_detectors.date_metal_detector', 'metal_detectors.id', 'metal_detectors.status', 'pallet_productions.pallet_code', 'shifts.shift', 'metal_detectors.created_at', 'users1.name as created_by')
                    ->where('metal_detectors.created_at', [Carbon::now()->startOfWeek(), Carbon::now()->endOfWeek()])
                    ->where('metal_detectors.status', 0);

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
                    ->addColumn('date', function ($row) {
                        $dataMetalDetector['id'] = $row->id;
                        $dataMetalDetector['date'] = $row->date_metal_detector;

                        return view('components.warehouse.metal-detector.date', $dataMetalDetector);
                    })
                    ->addColumn('total', function ($row) {
                        $dataMetalDetector['id'] = $row->id;
                        $dataMetalDetector['total'] = DB::table('metal_detector_details')
                            ->select('metal_detector_details.*')
                            ->where('metal_detector_details.id_metal_detector', $row->id)
                            ->count();

                        return view('components.warehouse.metal-detector.total', $dataMetalDetector);
                    })
                    ->addColumn('supervisor', function ($row) {
                        $dataMetalDetector['id'] = $row->id;
                        $dataMetalDetector['supervisor'] = $row->supervisor;

                        return view('components.warehouse.metal-detector.supervisor', $dataMetalDetector);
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
                        $dataMetalDetector['date'] = $row->date_metal_detector;
                        $dataMetalDetector['supervisor'] = $row->supervisor;

                        return view('components.warehouse.metal-detector.action', $dataMetalDetector);
                    })
                    ->rawColumns(['pallet', 'shift', 'date', 'total', 'supervisor', 'created', 'action'])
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
                ->with('warning', 'Anda tidak diperbolehkan masuk ke Metal Detector!');
        } else {
            Auth::Logout();

            return redirect()
                ->route('auth-login')
                ->with('info', 'Akun Anda tidak diperbolehkan masuk kedalam sistem.');
        }
    }

    public function get_monthly_metal_detector(Request $request)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $dataMetalDetector = DB::table('metal_detectors')
                    ->join('users as users1', 'users1.id', 'metal_detectors.created_by')
                    ->join('users as users2', 'users2.id', 'metal_detectors.id_supervisor')
                    ->join('shifts', 'shifts.id', 'metal_detectors.shift')
                    ->join('pallet_productions', 'pallet_productions.id', 'metal_detectors.id_pallet_production')
                    ->select('users2.name as supervisor', 'metal_detectors.date_metal_detector', 'metal_detectors.id', 'metal_detectors.status', 'pallet_productions.pallet_code', 'shifts.shift', 'metal_detectors.created_at', 'users1.name as created_by')
                    ->where('metal_detectors.created_at', [Carbon::now()->startOfMonth(), Carbon::now()->endOfMonth()])
                    ->where('metal_detectors.status', 0);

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
                    ->addColumn('date', function ($row) {
                        $dataMetalDetector['id'] = $row->id;
                        $dataMetalDetector['date'] = $row->date_metal_detector;

                        return view('components.warehouse.metal-detector.date', $dataMetalDetector);
                    })
                    ->addColumn('total', function ($row) {
                        $dataMetalDetector['id'] = $row->id;
                        $dataMetalDetector['total'] = DB::table('metal_detector_details')
                            ->select('metal_detector_details.*')
                            ->where('metal_detector_details.id_metal_detector', $row->id)
                            ->count();

                        return view('components.warehouse.metal-detector.total', $dataMetalDetector);
                    })
                    ->addColumn('supervisor', function ($row) {
                        $dataMetalDetector['id'] = $row->id;
                        $dataMetalDetector['supervisor'] = $row->supervisor;

                        return view('components.warehouse.metal-detector.supervisor', $dataMetalDetector);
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
                        $dataMetalDetector['date'] = $row->date_metal_detector;
                        $dataMetalDetector['supervisor'] = $row->supervisor;

                        return view('components.warehouse.metal-detector.action', $dataMetalDetector);
                    })
                    ->rawColumns(['pallet', 'shift', 'date', 'total', 'supervisor', 'created', 'action'])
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
                ->with('warning', 'Anda tidak diperbolehkan masuk ke Metal Detector!');
        } else {
            Auth::Logout();

            return redirect()
                ->route('auth-login')
                ->with('info', 'Akun Anda tidak diperbolehkan masuk kedalam sistem.');
        }
    }

    public function add_metal_detector(Request $request)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $shift = $request['shift'];
                $pallet = $request['pallet'];
                $supervisor = $request['supervisor'];
                $date = date('Y-m-d', strtotime($request['date']));
                $getShiftCode = DB::table('shifts')
                    ->select('shifts.*')
                    ->where('shifts.id', $shift)
                    ->select('*')
                    ->first();
                $getPalletCode = DB::table('pallet_productions')
                    ->select('pallet_productions.*')
                    ->where('pallet_productions.id', $pallet)
                    ->select('*')
                    ->first();
                $getSupervisorName = DB::table('users')
                    ->select('users.*')
                    ->where('users.id', $supervisor)
                    ->select('*')
                    ->first();
                if ($shift != null || $pallet != null || $date != null || $supervisor != null) {
                    $addMetalDetector = DB::table('metal_detectors')->insertGetId([
                        'id_pallet_production' => $pallet,
                        'shift' => $shift,
                        'date_metal_detector' => $date,
                        'id_supervisor' => $supervisor,
                        'status' => 0,
                        'created_by' => Auth::user()->id,
                        'created_at' => Carbon::now(),
                        'updated_by' => Auth::user()->id,
                        'updated_at' => Carbon::now(),
                    ]);
                    if ($addMetalDetector) {
                        $updatePallet = DB::table('pallet_productions')
                            ->where('id', $pallet)
                            ->update([
                                'status_metal_detector' => 0,
                                'updated_by' => Auth::user()->id,
                                'updated_at' => Carbon::now(),
                            ]);
                        DB::table('histories')->insert([
                            'name_history' => 'Save Metal Detector',
                            'content_history' => 'Simpan Metal Detector Berhasil - '.$date.' - '.$getShiftCode->shift.' - '.$getPalletCode->pallet_code.' - '.$getSupervisorName->name,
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
        } elseif ($this->role() == 'redirect') {
            return redirect()
                ->route('dashboard')
                ->with('warning', 'Anda tidak diperbolehkan masuk ke Metal Detector!');
        } else {
            Auth::Logout();

            return redirect()
                ->route('auth-login')
                ->with('info', 'Akun Anda tidak diperbolehkan masuk kedalam sistem.');
        }
    }

    public function update_metal_detector(Request $request, $id)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $shift = $request['shift'];
                $pallet = $request['pallet'];
                $supervisor = $request['supervisor'];
                $date = date('Y-m-d', strtotime($request['date']));
                $getShiftCode = DB::table('shifts')
                    ->select('shifts.*')
                    ->where('shifts.id', $shift)
                    ->select('*')
                    ->first();
                $getPalletCode = DB::table('pallet_productions')
                    ->select('pallet_productions.*')
                    ->where('pallet_productions.id', $pallet)
                    ->select('*')
                    ->first();
                $getSupervisorName = DB::table('users')
                    ->select('users.*')
                    ->where('users.id', $supervisor)
                    ->select('*')
                    ->first();
                if ($shift != null || $pallet != null || $date != null || $supervisor != null) {
                    $getDataMetalDetector = DB::table('metal_detectors')
                        ->where('id', $id)
                        ->select('*')
                        ->first();
                    $updatePalletFromMetalDetector = DB::table('pallet_productions')
                        ->where('id', $getDataMetalDetector->id_pallet_production)
                        ->update([
                            'status_metal_detector' => 1,
                            'updated_by' => Auth::user()->id,
                            'updated_at' => Carbon::now(),
                        ]);
                    $updatePallet = DB::table('pallet_productions')
                        ->where('id', $pallet)
                        ->update([
                            'status_metal_detector' => 0,
                            'updated_by' => Auth::user()->id,
                            'updated_at' => Carbon::now(),
                        ]);
                    $updateMetalDetector = DB::table('metal_detectors')
                        ->where('id', $id)
                        ->update([
                            'id_pallet_production' => $pallet,
                            'shift' => $shift,
                            'date_metal_detector' => $date,
                            'id_supervisor' => $supervisor,
                            'updated_by' => Auth::user()->id,
                            'updated_at' => Carbon::now(),
                        ]);
                    if ($updateMetalDetector) {
                        DB::table('histories')->insert([
                            'name_history' => 'Update Metal Detector',
                            'content_history' => 'Update Metal Detector Berhasil - '.$date.' - '.$getShiftCode->shift.' - '.$getPalletCode->pallet_code.' - '.$getSupervisorName->name,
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
        } elseif ($this->role() == 'redirect') {
            return redirect()
                ->route('dashboard')
                ->with('warning', 'Anda tidak diperbolehkan masuk ke Metal Detector!');
        } else {
            Auth::Logout();

            return redirect()
                ->route('auth-login')
                ->with('info', 'Akun Anda tidak diperbolehkan masuk kedalam sistem.');
        }
    }

    public function destroy_metal_detector(Request $request, $id)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $checkDataRapidTest = DB::table('rapid_test_details')
                    ->where('id_metal_detector', $id)
                    ->select('*')
                    ->first();
                $checkDataRacking = DB::table('racking_details')
                    ->where('id_metal_detector', $id)
                    ->select('*')
                    ->first();
                $checkDataAuthrorityProduct = DB::table('authority_product_details')
                    ->where('id_metal_detector', $id)
                    ->select('*')
                    ->first();
                if (! $checkDataRapidTest || ! $checkDataRacking || ! $checkDataAuthrorityProduct) {
                    $checkDataDetail = DB::table('metal_detector_details')
                        ->where('id_metal_detector', $id)
                        ->select('*')
                        ->first();
                    if (! $checkDataDetail) {
                        $getDataMetalDetector = DB::table('metal_detectors')
                            ->join('shifts', 'shifts.id', 'metal_detectors.shift')
                            ->join('pallet_productions', 'pallet_productions.id', 'metal_detectors.id_pallet_production')
                            ->select('metal_detectors.*', 'pallet_productions.pallet_code', 'shifts.shift')
                            ->where('metal_detectors.id', $id)
                            ->first();
                        $updatePalletFromMetalDetector = DB::table('pallet_productions')
                            ->where('id', $getDataMetalDetector->id_pallet_production)
                            ->update([
                                'status_metal_detector' => 1,
                                'updated_by' => Auth::user()->id,
                                'updated_at' => Carbon::now(),
                            ]);
                        $getDataDetailMetalDetector = DB::table('metal_detector_details')
                            ->join('metal_detectors', 'metal_detectors.id', 'metal_detector_details.id_metal_detector')
                            ->select('*')
                            ->where('id_metal_detector', $id)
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
                        $deleteMetalDetector = DB::table('metal_detectors')
                            ->where('id', $id)
                            ->delete();
                        $deleteMetalDetectorDetail = DB::table('metal_detector_details')
                            ->where('id_metal_detector', $id)
                            ->delete();
                        if ($deleteMetalDetector || $deleteMetalDetectorDetail) {
                            DB::table('histories')->insert([
                                'name_history' => 'Delete Metal Detector',
                                'content_history' => 'Hapus Metal Detector Berhasil - '.$getDataMetalDetector->shift.' - '.$getDataMetalDetector->pallet_code,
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
                            return json_encode(['code' => 0, 'message' => 'Hapus Metal Detector Gagal.']);
                        }
                    } else {
                        return json_encode(['code' => 0, 'message' => 'Data Detail Metal Detector Masih Ada!']);
                    }
                } elseif ($checkDataRapidTest) {
                    return json_encode(['code' => 0, 'message' => 'Data Metal Detector Ada di Rapid Test!']);
                } elseif ($checkDataRacking) {
                    return json_encode(['code' => 0, 'message' => 'Data Metal Detector Ada di Racking!']);
                } elseif ($checkDataAuthrorityProduct) {
                    return json_encode(['code' => 0, 'message' => 'Data Metal Detector Ada di OKKPD!']);
                }
            } else {
                return redirect()
                    ->back()
                    ->with('danger', 'Akses tidak diijinkan!');
            }
        } elseif ($this->role() == 'redirect') {
            return redirect()
                ->route('dashboard')
                ->with('warning', 'Anda tidak diperbolehkan masuk ke Metal Detector!');
        } else {
            Auth::Logout();

            return redirect()
                ->route('auth-login')
                ->with('info', 'Akun Anda tidak diperbolehkan masuk kedalam sistem.');
        }
    }
}
