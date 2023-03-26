<?php

namespace App\Http\Controllers;

use DataTables;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\View;

class RapidTestController extends Controller
{
    public function role()
    {
        if (Auth::user()->role == 'SA' || Auth::user()->role == 'DU' || Auth::user()->role == 'FIN' || Auth::user()->role == 'MO' || Auth::user()->role == 'HRD' || Auth::user()->role == 'AUD' || Auth::user()->role == 'KW' || Auth::user()->role == 'AWH') {
            return 'grant';
        } elseif (Auth::user()->role == 'AP') {
            return 'redirect';
        } elseif (Auth::user()->role == 'KP' /* || Auth::user()->role == 'SP' */) {
            return 'grant';
        } elseif (Auth::user()->role == 'SP') {
            return 'redirect';
        } elseif (Auth::user()->role == 'KQC' || Auth::user()->role == 'QC') {
            return 'grant';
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

            return view('warehouse/rapid-test', compact('firstName', 'lastName'));
        } elseif ($this->role() == 'redirect') {
            return redirect()
                ->route('dashboard')
                ->with('warning', 'Anda tidak diperbolehkan masuk ke Rapid Test!');
        } else {
            Auth::Logout();

            return redirect()
                ->route('auth-login')
                ->with('info', 'Akun Anda tidak diperbolehkan masuk kedalam sistem.');
        }
    }

    public function get_count_rapid_test(Request $request)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $countTotalRapidTest = DB::table('rapid_tests')
                    ->select('rapid_tests.*')
                    ->where('rapid_tests.status', 0)
                    ->count();
                if ($countTotalRapidTest) {
                    return json_encode(['code' => 1, 'count' => $countTotalRapidTest]);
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
                ->with('warning', 'Anda tidak diperbolehkan masuk ke Rapid Test!');
        } else {
            Auth::Logout();

            return redirect()
                ->route('auth-login')
                ->with('info', 'Akun Anda tidak diperbolehkan masuk kedalam sistem.');
        }
    }

    public function get_shift_rapid_test(Request $request)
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
                ->with('warning', 'Anda tidak diperbolehkan masuk ke Rapid Test!');
        } else {
            Auth::Logout();

            return redirect()
                ->route('auth-login')
                ->with('info', 'Akun Anda tidak diperbolehkan masuk kedalam sistem.');
        }
    }

    public function get_pallet_rapid_test(Request $request)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $term = trim($request->q);
                if (empty($term)) {
                    $tags = DB::table('pallet_productions')
                        ->select('pallet_productions.*')
                        ->where('pallet_productions.status_rapid_test', 1)
                        ->whereNot('pallet_productions.status_rapid_test', 0)
                        ->get();
                    $formatted_tags = [];
                    foreach ($tags as $tag) {
                        $formatted_tags[] = ['id' => $tag->id, 'text' => $tag->pallet_code];
                    }

                    return response()->json($formatted_tags);
                }
                $tags = DB::table('pallet_productions')
                    ->select('pallet_productions.*')
                    ->where('pallet_productions.status_rapid_test', 1)
                    ->whereNot('pallet_productions.status_rapid_test', 0)
                    ->where('pallet_productions.pallet_code', 'LIKE', "%$term%")
                    ->orWhere('pallet_productions.pallet_code_barcode', 'LIKE', "%$term%")
                    ->where('pallet_productions.status_rapid_test', 1)
                    ->whereNot('pallet_productions.status_rapid_test', 0)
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
                ->with('warning', 'Anda tidak diperbolehkan masuk ke Rapid Test!');
        } else {
            Auth::Logout();

            return redirect()
                ->route('auth-login')
                ->with('info', 'Akun Anda tidak diperbolehkan masuk kedalam sistem.');
        }
    }

    public function get_history_rapid_test(Request $request)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $dataRapidTest = DB::table('rapid_tests')
                    ->join('users as users1', 'users1.id', 'rapid_tests.created_by')
                //->join('shifts', 'shifts.id', 'rapid_tests.shift')
                    ->join('pallet_productions', 'pallet_productions.id', 'rapid_tests.id_pallet_production')
                    ->select('rapid_tests.id', 'rapid_tests.date_rapid_test', 'rapid_tests.status_rapid_test', 'rapid_tests.status', 'pallet_productions.pallet_code', /* 'shifts.shift', */'rapid_tests.created_at', 'users1.name as created_by')
                    ->where('rapid_tests.status', 1)
                    ->orderBy('rapid_tests.created_at', 'ASC');

                return Datatables::of($dataRapidTest)
                    ->addIndexColumn()
                    ->addColumn('pallet', function ($row) {
                        $dataRapidTest['id'] = $row->id;
                        $dataRapidTest['pallet_code'] = $row->pallet_code;

                        return view('components.warehouse.rapid-test.pallet', $dataRapidTest);
                    })
                /* ->addColumn('shift', function ($row) {
                $dataRapidTest['id'] = $row->id;
                $dataRapidTest['shift'] = $row->shift;
                return view('components.warehouse.rapid-test.shift', $dataRapidTest);
                }) */
                    ->addColumn('total', function ($row) {
                        $dataRapidTest['id'] = $row->id;
                        $dataRapidTest['total'] = DB::table('rapid_test_details')
                            ->select('rapid_test_details.*')
                            ->where('rapid_test_details.id_rapid_test', $row->id)
                            ->count();

                        return view('components.warehouse.rapid-test.total', $dataRapidTest);
                    })
                    ->addColumn('date', function ($row) {
                        $dataRapidTest['id'] = $row->id;
                        $dataRapidTest['date'] = $row->date_rapid_test;

                        return view('components.warehouse.rapid-test.date', $dataRapidTest);
                    })
                    ->addColumn('status', function ($row) {
                        $dataRapidTest['id'] = $row->id;
                        $dataRapidTest['status_rapid_test'] = $row->status_rapid_test;
                        $dataRapidTest['passed_rapid_test'] = DB::table('rapid_test_details')
                            ->where('id_rapid_test', $row->id)
                            ->where('status_sack', 1)
                            ->count();
                        $dataRapidTest['not_passed_rapid_test'] = DB::table('rapid_test_details')
                            ->where('id_rapid_test', $row->id)
                            ->where('status_sack', 0)
                            ->count();
                        $dataRapidTest['draft_rapid_test'] = DB::table('rapid_test_details')
                            ->where('id_rapid_test', $row->id)
                            ->where('status_sack', 10)
                            ->count();

                        return view('components.warehouse.rapid-test.status-rapid-test', $dataRapidTest);
                    })
                    ->addColumn('created', function ($row) {
                        $dataRapidTest['id'] = $row->id;
                        $dataRapidTest['created_at'] = $row->created_at;
                        $dataRapidTest['created_by'] = $row->created_by;

                        return view('components.warehouse.rapid-test.created', $dataRapidTest);
                    })
                    ->addColumn('action', function ($row) {
                        $dataRapidTest['id'] = $row->id;
                        $dataRapidTest['pallet_code'] = $row->pallet_code;
                        $dataRapidTest['shift'] = /* $row->shift */0;
                        $dataRapidTest['date_rapid_test'] = $row->date_rapid_test;

                        return view('components.warehouse.rapid-test.action', $dataRapidTest);
                    })
                    ->rawColumns(['pallet', /* 'shift', */'total', 'date', 'status', 'created', 'action'])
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
                ->with('warning', 'Anda tidak diperbolehkan masuk ke Rapid Test!');
        } else {
            Auth::Logout();

            return redirect()
                ->route('auth-login')
                ->with('info', 'Akun Anda tidak diperbolehkan masuk kedalam sistem.');
        }
    }

    public function get_all_rapid_test(Request $request)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $dataRapidTest = DB::table('rapid_tests')
                    ->join('users as users1', 'users1.id', 'rapid_tests.created_by')
                //->join('shifts', 'shifts.id', 'rapid_tests.shift')
                    ->join('pallet_productions', 'pallet_productions.id', 'rapid_tests.id_pallet_production')
                    ->select('rapid_tests.id', 'rapid_tests.date_rapid_test', 'rapid_tests.status_rapid_test', 'rapid_tests.status', 'pallet_productions.pallet_code', /* 'shifts.shift', */'rapid_tests.created_at', 'users1.name as created_by')
                    ->where('rapid_tests.status', 0)
                    ->orderBy('rapid_tests.created_at', 'ASC');

                return Datatables::of($dataRapidTest)
                    ->addIndexColumn()
                    ->addColumn('pallet', function ($row) {
                        $dataRapidTest['id'] = $row->id;
                        $dataRapidTest['pallet_code'] = $row->pallet_code;

                        return view('components.warehouse.rapid-test.pallet', $dataRapidTest);
                    })
                /* ->addColumn('shift', function ($row) {
                $dataRapidTest['id'] = $row->id;
                $dataRapidTest['shift'] = $row->shift;
                return view('components.warehouse.rapid-test.shift', $dataRapidTest);
                }) */
                    ->addColumn('total', function ($row) {
                        $dataRapidTest['id'] = $row->id;
                        $dataRapidTest['total'] = DB::table('rapid_test_details')
                            ->select('rapid_test_details.*')
                            ->where('rapid_test_details.id_rapid_test', $row->id)
                            ->count();

                        return view('components.warehouse.rapid-test.total', $dataRapidTest);
                    })
                    ->addColumn('date', function ($row) {
                        $dataRapidTest['id'] = $row->id;
                        $dataRapidTest['date'] = $row->date_rapid_test;

                        return view('components.warehouse.rapid-test.date', $dataRapidTest);
                    })
                    ->addColumn('status', function ($row) {
                        $dataRapidTest['id'] = $row->id;
                        $dataRapidTest['status_rapid_test'] = $row->status_rapid_test;
                        $dataRapidTest['passed_rapid_test'] = DB::table('rapid_test_details')
                            ->where('id_rapid_test', $row->id)
                            ->where('status_sack', 1)
                            ->count();
                        $dataRapidTest['not_passed_rapid_test'] = DB::table('rapid_test_details')
                            ->where('id_rapid_test', $row->id)
                            ->where('status_sack', 0)
                            ->count();
                        $dataRapidTest['draft_rapid_test'] = DB::table('rapid_test_details')
                            ->where('id_rapid_test', $row->id)
                            ->where('status_sack', 10)
                            ->count();

                        return view('components.warehouse.rapid-test.status-rapid-test', $dataRapidTest);
                    })
                    ->addColumn('created', function ($row) {
                        $dataRapidTest['id'] = $row->id;
                        $dataRapidTest['created_at'] = $row->created_at;
                        $dataRapidTest['created_by'] = $row->created_by;

                        return view('components.warehouse.rapid-test.created', $dataRapidTest);
                    })
                    ->addColumn('action', function ($row) {
                        $dataRapidTest['id'] = $row->id;
                        $dataRapidTest['pallet_code'] = $row->pallet_code;
                        $dataRapidTest['shift'] = /* $row->shift */0;
                        $dataRapidTest['date_rapid_test'] = $row->date_rapid_test;

                        return view('components.warehouse.rapid-test.action', $dataRapidTest);
                    })
                    ->rawColumns(['pallet', /* 'shift', */'total', 'date', 'status', 'created', 'action'])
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
                ->with('warning', 'Anda tidak diperbolehkan masuk ke Rapid Test!');
        } else {
            Auth::Logout();

            return redirect()
                ->route('auth-login')
                ->with('info', 'Akun Anda tidak diperbolehkan masuk kedalam sistem.');
        }
    }

    public function get_today_rapid_test(Request $request)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $dataRapidTest = DB::table('rapid_tests')
                    ->join('users as users1', 'users1.id', 'rapid_tests.created_by')
                //->join('shifts', 'shifts.id', 'rapid_tests.shift')
                    ->join('pallet_productions', 'pallet_productions.id', 'rapid_tests.id_pallet_production')
                    ->select('rapid_tests.id', 'rapid_tests.date_rapid_test', 'rapid_tests.status_rapid_test', 'rapid_tests.status', 'pallet_productions.pallet_code', /* 'shifts.shift', */'rapid_tests.created_at', 'users1.name as created_by')
                    ->where('rapid_tests.created_at', '>=', Carbon::now()->today())
                    ->where('rapid_tests.status', 0);

                return Datatables::of($dataRapidTest)
                    ->addIndexColumn()
                    ->addColumn('pallet', function ($row) {
                        $dataRapidTest['id'] = $row->id;
                        $dataRapidTest['pallet_code'] = $row->pallet_code;

                        return view('components.warehouse.rapid-test.pallet', $dataRapidTest);
                    })
                /* ->addColumn('shift', function ($row) {
                $dataRapidTest['id'] = $row->id;
                $dataRapidTest['shift'] = $row->shift;
                return view('components.warehouse.rapid-test.shift', $dataRapidTest);
                }) */
                    ->addColumn('total', function ($row) {
                        $dataRapidTest['id'] = $row->id;
                        $dataRapidTest['total'] = DB::table('rapid_test_details')
                            ->select('rapid_test_details.*')
                            ->where('rapid_test_details.id_rapid_test', $row->id)
                            ->count();

                        return view('components.warehouse.rapid-test.total', $dataRapidTest);
                    })
                    ->addColumn('date', function ($row) {
                        $dataRapidTest['id'] = $row->id;
                        $dataRapidTest['date'] = $row->date_rapid_test;

                        return view('components.warehouse.rapid-test.date', $dataRapidTest);
                    })
                    ->addColumn('status', function ($row) {
                        $dataRapidTest['id'] = $row->id;
                        $dataRapidTest['status_rapid_test'] = $row->status_rapid_test;
                        $dataRapidTest['passed_rapid_test'] = DB::table('rapid_test_details')
                            ->where('id_rapid_test', $row->id)
                            ->where('status_sack', 1)
                            ->count();
                        $dataRapidTest['not_passed_rapid_test'] = DB::table('rapid_test_details')
                            ->where('id_rapid_test', $row->id)
                            ->where('status_sack', 0)
                            ->count();
                        $dataRapidTest['draft_rapid_test'] = DB::table('rapid_test_details')
                            ->where('id_rapid_test', $row->id)
                            ->where('status_sack', 10)
                            ->count();

                        return view('components.warehouse.rapid-test.status-rapid-test', $dataRapidTest);
                    })
                    ->addColumn('created', function ($row) {
                        $dataRapidTest['id'] = $row->id;
                        $dataRapidTest['created_at'] = $row->created_at;
                        $dataRapidTest['created_by'] = $row->created_by;

                        return view('components.warehouse.rapid-test.created', $dataRapidTest);
                    })
                    ->addColumn('action', function ($row) {
                        $dataRapidTest['id'] = $row->id;
                        $dataRapidTest['pallet_code'] = $row->pallet_code;
                        $dataRapidTest['shift'] = /* $row->shift */0;
                        $dataRapidTest['date_rapid_test'] = $row->date_rapid_test;

                        return view('components.warehouse.rapid-test.action', $dataRapidTest);
                    })
                    ->rawColumns(['pallet', /* 'shift', */'total', 'date', 'status', 'created', 'action'])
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
                ->with('warning', 'Anda tidak diperbolehkan masuk ke Rapid Test!');
        } else {
            Auth::Logout();

            return redirect()
                ->route('auth-login')
                ->with('info', 'Akun Anda tidak diperbolehkan masuk kedalam sistem.');
        }
    }

    public function get_yesterday_rapid_test(Request $request)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $dataRapidTest = DB::table('rapid_tests')
                    ->join('users as users1', 'users1.id', 'rapid_tests.created_by')
                //->join('shifts', 'shifts.id', 'rapid_tests.shift')
                    ->join('pallet_productions', 'pallet_productions.id', 'rapid_tests.id_pallet_production')
                    ->select('rapid_tests.id', 'rapid_tests.date_rapid_test', 'rapid_tests.status_rapid_test', 'rapid_tests.status', 'pallet_productions.pallet_code', /* 'shifts.shift', */'rapid_tests.created_at', 'users1.name as created_by')
                    ->where('rapid_tests.created_at', '>=', Carbon::now()->yesterday())
                    ->where('rapid_tests.status', 0);

                return Datatables::of($dataRapidTest)
                    ->addIndexColumn()
                    ->addColumn('pallet', function ($row) {
                        $dataRapidTest['id'] = $row->id;
                        $dataRapidTest['pallet_code'] = $row->pallet_code;

                        return view('components.warehouse.rapid-test.pallet', $dataRapidTest);
                    })
                /* ->addColumn('shift', function ($row) {
                $dataRapidTest['id'] = $row->id;
                $dataRapidTest['shift'] = $row->shift;
                return view('components.warehouse.rapid-test.shift', $dataRapidTest);
                }) */
                    ->addColumn('total', function ($row) {
                        $dataRapidTest['id'] = $row->id;
                        $dataRapidTest['total'] = DB::table('rapid_test_details')
                            ->select('rapid_test_details.*')
                            ->where('rapid_test_details.id_rapid_test', $row->id)
                            ->count();

                        return view('components.warehouse.rapid-test.total', $dataRapidTest);
                    })
                    ->addColumn('date', function ($row) {
                        $dataRapidTest['id'] = $row->id;
                        $dataRapidTest['date'] = $row->date_rapid_test;

                        return view('components.warehouse.rapid-test.date', $dataRapidTest);
                    })
                    ->addColumn('status', function ($row) {
                        $dataRapidTest['id'] = $row->id;
                        $dataRapidTest['status_rapid_test'] = $row->status_rapid_test;
                        $dataRapidTest['passed_rapid_test'] = DB::table('rapid_test_details')
                            ->where('id_rapid_test', $row->id)
                            ->where('status_sack', 1)
                            ->count();
                        $dataRapidTest['not_passed_rapid_test'] = DB::table('rapid_test_details')
                            ->where('id_rapid_test', $row->id)
                            ->where('status_sack', 0)
                            ->count();
                        $dataRapidTest['draft_rapid_test'] = DB::table('rapid_test_details')
                            ->where('id_rapid_test', $row->id)
                            ->where('status_sack', 10)
                            ->count();

                        return view('components.warehouse.rapid-test.status-rapid-test', $dataRapidTest);
                    })
                    ->addColumn('created', function ($row) {
                        $dataRapidTest['id'] = $row->id;
                        $dataRapidTest['created_at'] = $row->created_at;
                        $dataRapidTest['created_by'] = $row->created_by;

                        return view('components.warehouse.rapid-test.created', $dataRapidTest);
                    })
                    ->addColumn('action', function ($row) {
                        $dataRapidTest['id'] = $row->id;
                        $dataRapidTest['pallet_code'] = $row->pallet_code;
                        $dataRapidTest['shift'] = /* $row->shift */0;
                        $dataRapidTest['date_rapid_test'] = $row->date_rapid_test;

                        return view('components.warehouse.rapid-test.action', $dataRapidTest);
                    })
                    ->rawColumns(['pallet', /* 'shift', */'total', 'date', 'status', 'created', 'action'])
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
                ->with('warning', 'Anda tidak diperbolehkan masuk ke Rapid Test!');
        } else {
            Auth::Logout();

            return redirect()
                ->route('auth-login')
                ->with('info', 'Akun Anda tidak diperbolehkan masuk kedalam sistem.');
        }
    }

    public function get_weekly_rapid_test(Request $request)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $dataRapidTest = DB::table('rapid_tests')
                    ->join('users as users1', 'users1.id', 'rapid_tests.created_by')
                //->join('shifts', 'shifts.id', 'rapid_tests.shift')
                    ->join('pallet_productions', 'pallet_productions.id', 'rapid_tests.id_pallet_production')
                    ->select('rapid_tests.id', 'rapid_tests.date_rapid_test', 'rapid_tests.status_rapid_test', 'rapid_tests.status', 'pallet_productions.pallet_code', /* 'shifts.shift', */'rapid_tests.created_at', 'users1.name as created_by')
                    ->where('rapid_tests.created_at', [Carbon::now()->startOfWeek(), Carbon::now()->endOfWeek()])
                    ->where('rapid_tests.status', 0);

                return Datatables::of($dataRapidTest)
                    ->addIndexColumn()
                    ->addColumn('pallet', function ($row) {
                        $dataRapidTest['id'] = $row->id;
                        $dataRapidTest['pallet_code'] = $row->pallet_code;

                        return view('components.warehouse.rapid-test.pallet', $dataRapidTest);
                    })
                /* ->addColumn('shift', function ($row) {
                $dataRapidTest['id'] = $row->id;
                $dataRapidTest['shift'] = $row->shift;
                return view('components.warehouse.rapid-test.shift', $dataRapidTest);
                }) */
                    ->addColumn('total', function ($row) {
                        $dataRapidTest['id'] = $row->id;
                        $dataRapidTest['total'] = DB::table('rapid_test_details')
                            ->select('rapid_test_details.*')
                            ->where('rapid_test_details.id_rapid_test', $row->id)
                            ->count();

                        return view('components.warehouse.rapid-test.total', $dataRapidTest);
                    })
                    ->addColumn('date', function ($row) {
                        $dataRapidTest['id'] = $row->id;
                        $dataRapidTest['date'] = $row->date_rapid_test;

                        return view('components.warehouse.rapid-test.date', $dataRapidTest);
                    })
                    ->addColumn('status', function ($row) {
                        $dataRapidTest['id'] = $row->id;
                        $dataRapidTest['status_rapid_test'] = $row->status_rapid_test;
                        $dataRapidTest['passed_rapid_test'] = DB::table('rapid_test_details')
                            ->where('id_rapid_test', $row->id)
                            ->where('status_sack', 1)
                            ->count();
                        $dataRapidTest['not_passed_rapid_test'] = DB::table('rapid_test_details')
                            ->where('id_rapid_test', $row->id)
                            ->where('status_sack', 0)
                            ->count();
                        $dataRapidTest['draft_rapid_test'] = DB::table('rapid_test_details')
                            ->where('id_rapid_test', $row->id)
                            ->where('status_sack', 10)
                            ->count();

                        return view('components.warehouse.rapid-test.status-rapid-test', $dataRapidTest);
                    })
                    ->addColumn('created', function ($row) {
                        $dataRapidTest['id'] = $row->id;
                        $dataRapidTest['created_at'] = $row->created_at;
                        $dataRapidTest['created_by'] = $row->created_by;

                        return view('components.warehouse.rapid-test.created', $dataRapidTest);
                    })
                    ->addColumn('action', function ($row) {
                        $dataRapidTest['id'] = $row->id;
                        $dataRapidTest['pallet_code'] = $row->pallet_code;
                        $dataRapidTest['shift'] = /* $row->shift */0;
                        $dataRapidTest['date_rapid_test'] = $row->date_rapid_test;

                        return view('components.warehouse.rapid-test.action', $dataRapidTest);
                    })
                    ->rawColumns(['pallet', /* 'shift', */'total', 'date', 'status', 'created', 'action'])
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
                ->with('warning', 'Anda tidak diperbolehkan masuk ke Rapid Test!');
        } else {
            Auth::Logout();

            return redirect()
                ->route('auth-login')
                ->with('info', 'Akun Anda tidak diperbolehkan masuk kedalam sistem.');
        }
    }

    public function get_monthly_rapid_test(Request $request)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $dataRapidTest = DB::table('rapid_tests')
                    ->join('users as users1', 'users1.id', 'rapid_tests.created_by')
                //->join('shifts', 'shifts.id', 'rapid_tests.shift')
                    ->join('pallet_productions', 'pallet_productions.id', 'rapid_tests.id_pallet_production')
                    ->select('rapid_tests.id', 'rapid_tests.date_rapid_test', 'rapid_tests.status_rapid_test', 'rapid_tests.status', 'pallet_productions.pallet_code', /* 'shifts.shift', */'rapid_tests.created_at', 'users1.name as created_by')
                    ->where('rapid_tests.created_at', [Carbon::now()->startOfMonth(), Carbon::now()->endOfMonth()])
                    ->where('rapid_tests.status', 0);

                return Datatables::of($dataRapidTest)
                    ->addIndexColumn()
                    ->addColumn('pallet', function ($row) {
                        $dataRapidTest['id'] = $row->id;
                        $dataRapidTest['pallet_code'] = $row->pallet_code;

                        return view('components.warehouse.rapid-test.pallet', $dataRapidTest);
                    })
                /* ->addColumn('shift', function ($row) {
                $dataRapidTest['id'] = $row->id;
                $dataRapidTest['shift'] = $row->shift;
                return view('components.warehouse.rapid-test.shift', $dataRapidTest);
                }) */
                    ->addColumn('total', function ($row) {
                        $dataRapidTest['id'] = $row->id;
                        $dataRapidTest['total'] = DB::table('rapid_test_details')
                            ->select('rapid_test_details.*')
                            ->where('rapid_test_details.id_rapid_test', $row->id)
                            ->count();

                        return view('components.warehouse.rapid-test.total', $dataRapidTest);
                    })
                    ->addColumn('date', function ($row) {
                        $dataRapidTest['id'] = $row->id;
                        $dataRapidTest['date'] = $row->date_rapid_test;

                        return view('components.warehouse.rapid-test.date', $dataRapidTest);
                    })
                    ->addColumn('status', function ($row) {
                        $dataRapidTest['id'] = $row->id;
                        $dataRapidTest['status_rapid_test'] = $row->status_rapid_test;
                        $dataRapidTest['passed_rapid_test'] = DB::table('rapid_test_details')
                            ->where('id_rapid_test', $row->id)
                            ->where('status_sack', 1)
                            ->count();
                        $dataRapidTest['not_passed_rapid_test'] = DB::table('rapid_test_details')
                            ->where('id_rapid_test', $row->id)
                            ->where('status_sack', 0)
                            ->count();
                        $dataRapidTest['draft_rapid_test'] = DB::table('rapid_test_details')
                            ->where('id_rapid_test', $row->id)
                            ->where('status_sack', 10)
                            ->count();

                        return view('components.warehouse.rapid-test.status-rapid-test', $dataRapidTest);
                    })
                    ->addColumn('created', function ($row) {
                        $dataRapidTest['id'] = $row->id;
                        $dataRapidTest['created_at'] = $row->created_at;
                        $dataRapidTest['created_by'] = $row->created_by;

                        return view('components.warehouse.rapid-test.created', $dataRapidTest);
                    })
                    ->addColumn('action', function ($row) {
                        $dataRapidTest['id'] = $row->id;
                        $dataRapidTest['pallet_code'] = $row->pallet_code;
                        $dataRapidTest['shift'] = /* $row->shift */0;
                        $dataRapidTest['date_rapid_test'] = $row->date_rapid_test;

                        return view('components.warehouse.rapid-test.action', $dataRapidTest);
                    })
                    ->rawColumns(['pallet', /* 'shift', */'total', 'date', 'status', 'created', 'action'])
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
                ->with('warning', 'Anda tidak diperbolehkan masuk ke Rapid Test!');
        } else {
            Auth::Logout();

            return redirect()
                ->route('auth-login')
                ->with('info', 'Akun Anda tidak diperbolehkan masuk kedalam sistem.');
        }
    }

    public function add_rapid_test(Request $request)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $dateRapidTest = date('Y-m-d', strtotime($request['date']));
                /* $shift = $request['shift']; */
                $pallet = $request['pallet'];
                /* $getShiftCode = DB::table('shifts')
                ->select('shifts.*')
                ->where('shifts.id', $shift)
                ->select('*')
                ->first(); */
                $getPalletCode = DB::table('pallet_productions')
                    ->select('pallet_productions.*')
                    ->where('pallet_productions.id', $pallet)
                    ->select('*')
                    ->first();
                if ( /* $shift != null || */$pallet != null || $dateRapidTest != null) {
                    $addRapidTest = DB::table('rapid_tests')->insertGetId([
                        'id_pallet_production' => $pallet,
                        'shift' => null,
                        'date_rapid_test' => $dateRapidTest,
                        'status_rapid_test' => null,
                        'status' => 0,
                        'created_by' => Auth::user()->id,
                        'created_at' => Carbon::now(),
                        'updated_by' => Auth::user()->id,
                        'updated_at' => Carbon::now(),
                    ]);
                    if ($addRapidTest) {
                        $updatePallet = DB::table('pallet_productions')
                            ->where('id', $pallet)
                            ->update([
                                'status_rapid_test' => 0,
                                'updated_by' => Auth::user()->id,
                                'updated_at' => Carbon::now(),
                            ]);
                        DB::table('histories')->insert([
                            'name_history' => 'Save Rapid Test',
                            'content_history' => 'Simpan Rapid Test Berhasil - '. /* $getShiftCode->shift */$dateRapidTest.' - '.$getPalletCode->pallet_code,
                            'alert_history' => 'success',
                            'action_history' => 'plus',
                            'status' => 1,
                            'created_by' => Auth::user()->id,
                            'created_at' => Carbon::now(),
                            'updated_by' => Auth::user()->id,
                            'updated_at' => Carbon::now(),
                        ]);

                        return json_encode(['code' => 1, 'message' => 'Simpan Rapid Test Berhasil']);
                    } else {
                        return json_encode(['code' => 0, 'message' => 'Simpan Rapid Test gagal.']);
                    }
                } else {
                    return json_encode(['code' => 0, 'message' => 'Input Rapid Test tidak boleh kosong.']);
                }
            } else {
                return redirect()
                    ->back()
                    ->with('danger', 'Akses tidak diijinkan!');
            }
        } elseif ($this->role() == 'redirect') {
            return redirect()
                ->route('dashboard')
                ->with('warning', 'Anda tidak diperbolehkan masuk ke Rapid Test!');
        } else {
            Auth::Logout();

            return redirect()
                ->route('auth-login')
                ->with('info', 'Akun Anda tidak diperbolehkan masuk kedalam sistem.');
        }
    }

    public function update_rapid_test(Request $request, $id)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $dateRapidTest = date('Y-m-d', strtotime($request['date']));
                /* $shift = $request['shift']; */
                $pallet = $request['pallet'];
                /* $getShiftCode = DB::table('shifts')
                ->select('shifts.*')
                ->where('shifts.id', $shift)
                ->select('*')
                ->first(); */
                $getPalletCode = DB::table('pallet_productions')
                    ->select('pallet_productions.*')
                    ->where('pallet_productions.id', $pallet)
                    ->select('*')
                    ->first();
                if ( /* $shift != null || */$pallet != null || $dateRapidTest != null) {
                    $getDataRapidTest = DB::table('rapid_tests')
                        ->where('id', $id)
                        ->select('*')
                        ->first();
                    $updatePalletFromRapidTest = DB::table('pallet_productions')
                        ->where('id', $getDataRapidTest->id_pallet_production)
                        ->update([
                            'status_rapid_test' => 1,
                            'updated_by' => Auth::user()->id,
                            'updated_at' => Carbon::now(),
                        ]);
                    $updatePallet = DB::table('pallet_productions')
                        ->where('id', $pallet)
                        ->update([
                            'status_rapid_test' => 0,
                            'updated_by' => Auth::user()->id,
                            'updated_at' => Carbon::now(),
                        ]);
                    $updateRapidTest = DB::table('rapid_tests')
                        ->where('id', $id)
                        ->update([
                            'id_pallet_production' => $pallet,
                            'shift' => null,
                            'date_rapid_test' => $dateRapidTest,
                            'updated_by' => Auth::user()->id,
                            'updated_at' => Carbon::now(),
                        ]);
                    if ($updateRapidTest) {
                        DB::table('histories')->insert([
                            'name_history' => 'Update Rapid Test',
                            'content_history' => 'Update Rapid Test Berhasil - '. /* $getShiftCode->shift */$dateRapidTest.' - '.$getPalletCode->pallet_code,
                            'alert_history' => 'warning',
                            'action_history' => 'edit',
                            'status' => 1,
                            'created_by' => Auth::user()->id,
                            'created_at' => Carbon::now(),
                            'updated_by' => Auth::user()->id,
                            'updated_at' => Carbon::now(),
                        ]);

                        return json_encode(['code' => 1, 'message' => 'Update Rapid Test Berhasil']);
                    } else {
                        return json_encode(['code' => 0, 'message' => 'Update Rapid Test gagal.']);
                    }
                } else {
                    return json_encode(['code' => 0, 'message' => 'Input Rapid Test tidak boleh kosong.']);
                }
            } else {
                return redirect()
                    ->back()
                    ->with('danger', 'Akses tidak diijinkan!');
            }
        } elseif ($this->role() == 'redirect') {
            return redirect()
                ->route('dashboard')
                ->with('warning', 'Anda tidak diperbolehkan masuk ke Rapid Test!');
        } else {
            Auth::Logout();

            return redirect()
                ->route('auth-login')
                ->with('info', 'Akun Anda tidak diperbolehkan masuk kedalam sistem.');
        }
    }

    public function destroy_rapid_test(Request $request, $id)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $checkDataRacking = DB::table('racking_details')
                    ->where('id_rapid_test', $id)
                    ->select('*')
                    ->first();
                $checkDataAuthrorityProduct = DB::table('authority_product_details')
                    ->where('id_rapid_test', $id)
                    ->select('*')
                    ->first();
                if (! $checkDataRacking || ! $checkDataAuthrorityProduct) {
                    $checkDataDetail = DB::table('rapid_test_details')
                        ->where('id_rapid_test', $id)
                        ->select('*')
                        ->first();
                    if (! $checkDataDetail) {
                        $getDataRapidTest = DB::table('rapid_tests')
                        //->join('shifts', 'shifts.id', 'rapid_tests.shift')
                            ->join('pallet_productions', 'pallet_productions.id', 'rapid_tests.id_pallet_production')
                            ->select('rapid_tests.*', 'pallet_productions.pallet_code' /* 'shifts.shift', */)
                            ->where('rapid_tests.id', $id)
                            ->first();
                        $updatePalletFromRapidTest = DB::table('pallet_productions')
                            ->where('id', $getDataRapidTest->id_pallet_production)
                            ->update([
                                'status_rapid_test' => 1,
                                'updated_by' => Auth::user()->id,
                                'updated_at' => Carbon::now(),
                            ]);
                        $getDataDetailRapidTest = DB::table('rapid_test_details')
                            ->join('rapid_tests', 'rapid_tests.id', 'rapid_test_details.id_rapid_test')
                            ->select('*')
                            ->where('id_rapid_test', $id)
                            ->get();
                        foreach ($getDataDetailRapidTest as $key => $getDataDetailRapidTest) {
                            $updateUV = DB::table('metal_detector_details')
                                ->where('id_metal_detector', $getDataDetailRapidTest->id_metal_detector)
                                ->where('id', $getDataDetailRapidTest->id_metal_detector_detail)
                                ->update([
                                    'status' => 0,
                                    'updated_by' => Auth::user()->id,
                                    'updated_at' => Carbon::now(),
                                ]);
                        }
                        $deleteRapidTest = DB::table('rapid_tests')
                            ->where('id', $id)
                            ->delete();
                        $deleteRapidTestDetail = DB::table('rapid_test_details')
                            ->where('id_rapid_test', $id)
                            ->delete();
                        if ($deleteRapidTest || $deleteRapidTestDetail) {
                            DB::table('histories')->insert([
                                'name_history' => 'Delete Rapid Test',
                                'content_history' => 'Hapus Rapid Test Berhasil - '. /* $getDataRapidTest->shift */$getDataRapidTest->date_rapid_test.' - '.$getDataRapidTest->pallet_code,
                                'alert_history' => 'danger',
                                'action_history' => 'trash',
                                'status' => 1,
                                'created_by' => Auth::user()->id,
                                'created_at' => Carbon::now(),
                                'updated_by' => Auth::user()->id,
                                'updated_at' => Carbon::now(),
                            ]);

                            return json_encode(['code' => 1, 'message' => 'Hapus Rapid Test Berhasil']);
                        } else {
                            return json_encode(['code' => 0, 'message' => 'Hapus Rapid Test gagal.']);
                        }
                    } else {
                        return json_encode(['code' => 0, 'message' => 'Data Detail Rapid Test Masih Ada!']);
                    }
                } elseif ($checkDataRacking) {
                    return json_encode(['code' => 0, 'message' => 'Data Rapid Test Ada di Racking!']);
                } elseif ($checkDataAuthrorityProduct) {
                    return json_encode(['code' => 0, 'message' => 'Data Rapid Test Ada di OKKPD!']);
                }
            } else {
                return redirect()
                    ->back()
                    ->with('danger', 'Akses tidak diijinkan!');
            }
        } elseif ($this->role() == 'redirect') {
            return redirect()
                ->route('dashboard')
                ->with('warning', 'Anda tidak diperbolehkan masuk ke Rapid Test!');
        } else {
            Auth::Logout();

            return redirect()
                ->route('auth-login')
                ->with('info', 'Akun Anda tidak diperbolehkan masuk kedalam sistem.');
        }
    }
}
