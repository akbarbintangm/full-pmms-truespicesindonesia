<?php

namespace App\Http\Controllers;

use DataTables;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Str;

class ShareLineController extends Controller
{
    public function role()
    {
        if (Auth::user()->role == 'SA' || Auth::user()->role == 'DU' || Auth::user()->role == 'FIN' || Auth::user()->role == 'MO' || Auth::user()->role == 'HRD' || Auth::user()->role == 'AUD' || Auth::user()->role == 'KW' || Auth::user()->role == 'AWH' || Auth::user()->role == 'KP' || Auth::user()->role == 'SP') {
            return 'grant';
        } elseif (Auth::user()->role == 'AP') {
            return 'grant';
        } elseif (Auth::user()->role == 'KQC' || Auth::user()->role == 'QC') {
            return 'redirect';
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

            return view('produksi/share-line/share-line', compact('firstName', 'lastName'));
        } elseif ($this->role() == 'redirect') {
            return redirect()
                ->route('dashboard')
                ->with('warning', 'Anda tidak diperbolehkan masuk ke Produksi Harian!');
        } else {
            Auth::Logout();

            return redirect()
                ->route('auth-login')
                ->with('info', 'Akun Anda tidak diperbolehkan masuk kedalam sistem.');
        }
    }

    public function get_share_line_all(Request $request)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $dataShareLine = DB::table('share_lines')
                    ->join('shifts', 'shifts.id', 'share_lines.shift')
                    ->join('productions', 'productions.id', 'share_lines.id_production')
                    ->join('labels', 'labels.id', 'share_lines.id_label')
                    ->join('users as users1', 'users1.id', 'share_lines.created_by')
                    ->join('users as users_leader', 'users_leader.id', 'share_lines.id_leader')
                    ->join('users as users_line', 'users_line.id', 'share_lines.id_user_line')
                    ->join('users as users_supervisor', 'users_supervisor.id', 'share_lines.id_supervisor')
                    ->select('share_lines.id', 'share_lines.shift as shifts', 'share_lines.id_supervisor', 'share_lines.id_production', 'share_lines.id_label', 'labels.label', 'share_lines.line', 'users_leader.name as user_leader', 'share_lines.id_user_line as user_line', 'users_supervisor.name as user_supervisor', 'shifts.shift', 'shifts.work_hour_first', 'shifts.work_hour_last', 'share_lines.status', 'share_lines.created_at', 'users1.name as created_by')
                    ->orderBy('share_lines.created_at', 'DESC');

                return Datatables::of($dataShareLine)
                    ->addIndexColumn()
                    ->addColumn('label', function ($row) {
                        $dataShareLine['id'] = $row->id;
                        $dataShareLine['label'] = $row->label;

                        return view('components.production.share-line.label', $dataShareLine);
                    })
                    ->addColumn('line', function ($row) {
                        $dataShareLine['id'] = $row->id;
                        $dataShareLine['line'] = $row->line;

                        return view('components.production.share-line.line', $dataShareLine);
                    })
                    ->addColumn('leader', function ($row) {
                        $dataShareLine['id'] = $row->id;
                        $dataShareLine['user_leader'] = $row->user_leader;

                        return view('components.production.share-line.leader', $dataShareLine);
                    })
                    ->addColumn('shift', function ($row) {
                        $dataShareLine['id'] = $row->id;
                        $dataShareLine['shift'] = $row->shift;

                        return view('components.production.share-line.shift', $dataShareLine);
                    })
                    ->addColumn('supervisor', function ($row) {
                        $dataShareLine['id'] = $row->id;
                        $dataShareLine['user_supervisor'] = $row->user_supervisor;

                        return view('components.production.share-line.supervisor', $dataShareLine);
                    })
                    ->addColumn('keterangan', function ($row) {
                        $dataShareLine['created_by'] = $row->created_by;
                        $dataShareLine['created_at'] = $row->created_at;

                        return view('components.production.share-line.date', $dataShareLine);
                    })
                    ->addColumn('sorting', function ($row) {
                        $dataShareLine['id'] = $row->id;
                        $dataShareLine['id_production'] = $row->id_production;
                        $dataShareLine['id_label'] = $row->id_label;

                        return view('components.production.share-line.sorting', $dataShareLine);
                    })
                    ->addColumn('action', function ($row) {
                        $shiftShareLine = $row->work_hour_first . ' - ' . $row->work_hour_last;
                        $getUserShareLine = DB::table('share_lines')
                            ->where('share_lines.id', $row->id)
                            ->pluck('share_lines.id_user_line')
                            ->first();
                        $explodedUserLine = explode(',', $getUserShareLine);
                        $userShareLine = DB::table('users')
                            ->select('users.name')
                            ->whereIn('users.id', $explodedUserLine)
                            ->get();
                        $dataShareLine['id'] = $row->id;
                        $dataShareLine['id_production'] = $row->id_production;
                        $dataShareLine['id_label'] = $row->id_label;
                        $dataShareLine['id_supervisor'] = $row->id_supervisor;
                        $dataShareLine['id_shift'] = $row->shifts;
                        $dataShareLine['label'] = $row->label;
                        $dataShareLine['shift'] = $shiftShareLine;
                        $dataShareLine['line'] = $row->line;
                        $dataShareLine['user_line'] = $userShareLine;
                        $dataShareLine['user_leader'] = $row->user_leader;
                        $dataShareLine['user_supervisor'] = $row->user_supervisor;

                        return view('components.production.share-line.button-action', $dataShareLine);
                    })
                    ->rawColumns(['label', 'line', 'leader', 'shift', 'supervisor', 'keterangan', 'sorting', 'action'])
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
                ->with('warning', 'Anda tidak diperbolehkan masuk ke Produksi Harian!');
        } else {
            Auth::Logout();

            return redirect()
                ->route('auth-login')
                ->with('info', 'Akun Anda tidak diperbolehkan masuk kedalam sistem.');
        }
    }

    public function get_share_line_today(Request $request)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $dataShareLine = DB::table('share_lines')
                    ->join('shifts', 'shifts.id', 'share_lines.shift')
                    ->join('productions', 'productions.id', 'share_lines.id_production')
                    ->join('labels', 'labels.id', 'share_lines.id_label')
                    ->join('users as users1', 'users1.id', 'share_lines.created_by')
                    ->join('users as users_leader', 'users_leader.id', 'share_lines.id_leader')
                    ->join('users as users_line', 'users_line.id', 'share_lines.id_user_line')
                    ->join('users as users_supervisor', 'users_supervisor.id', 'share_lines.id_supervisor')
                    ->where('share_lines.created_at', '>=', Carbon::now()->today())
                    ->select('share_lines.id', 'share_lines.shift as shifts', 'share_lines.id_supervisor', 'share_lines.id_production', 'share_lines.id_label', 'labels.label', 'share_lines.line', 'users_leader.name as user_leader', 'share_lines.id_user_line as user_line', 'users_supervisor.name as user_supervisor', 'shifts.shift', 'shifts.work_hour_first', 'shifts.work_hour_last', 'share_lines.status', 'share_lines.created_at', 'users1.name as created_by')
                    ->orderBy('share_lines.created_at', 'DESC');

                return Datatables::of($dataShareLine)
                    ->addIndexColumn()
                    ->addColumn('label', function ($row) {
                        $dataShareLine['id'] = $row->id;
                        $dataShareLine['label'] = $row->label;

                        return view('components.production.share-line.label', $dataShareLine);
                    })
                    ->addColumn('line', function ($row) {
                        $dataShareLine['id'] = $row->id;
                        $dataShareLine['line'] = $row->line;

                        return view('components.production.share-line.line', $dataShareLine);
                    })
                    ->addColumn('leader', function ($row) {
                        $dataShareLine['id'] = $row->id;
                        $dataShareLine['user_leader'] = $row->user_leader;

                        return view('components.production.share-line.leader', $dataShareLine);
                    })
                    ->addColumn('shift', function ($row) {
                        $dataShareLine['id'] = $row->id;
                        $dataShareLine['shift'] = $row->shift;

                        return view('components.production.share-line.shift', $dataShareLine);
                    })
                    ->addColumn('supervisor', function ($row) {
                        $dataShareLine['id'] = $row->id;
                        $dataShareLine['user_supervisor'] = $row->user_supervisor;

                        return view('components.production.share-line.supervisor', $dataShareLine);
                    })
                    ->addColumn('keterangan', function ($row) {
                        $dataShareLine['created_by'] = $row->created_by;
                        $dataShareLine['created_at'] = $row->created_at;

                        return view('components.production.share-line.date', $dataShareLine);
                    })
                    ->addColumn('sorting', function ($row) {
                        $dataShareLine['id'] = $row->id;
                        $dataShareLine['id_production'] = $row->id_production;
                        $dataShareLine['id_label'] = $row->id_label;

                        return view('components.production.share-line.sorting', $dataShareLine);
                    })
                    ->addColumn('action', function ($row) {
                        $shiftShareLine = $row->work_hour_first . ' - ' . $row->work_hour_last;
                        $getUserShareLine = DB::table('share_lines')
                            ->where('share_lines.id', $row->id)
                            ->pluck('share_lines.id_user_line')
                            ->first();
                        $explodedUserLine = explode(',', $getUserShareLine);
                        $userShareLine = DB::table('users')
                            ->select('users.name')
                            ->whereIn('users.id', $explodedUserLine)
                            ->get();
                        $dataShareLine['id'] = $row->id;
                        $dataShareLine['id_production'] = $row->id_production;
                        $dataShareLine['id_label'] = $row->id_label;
                        $dataShareLine['id_supervisor'] = $row->id_supervisor;
                        $dataShareLine['id_shift'] = $row->shifts;
                        $dataShareLine['label'] = $row->label;
                        $dataShareLine['shift'] = $shiftShareLine;
                        $dataShareLine['line'] = $row->line;
                        $dataShareLine['user_line'] = $userShareLine;
                        $dataShareLine['user_leader'] = $row->user_leader;
                        $dataShareLine['user_supervisor'] = $row->user_supervisor;

                        return view('components.production.share-line.button-action', $dataShareLine);
                    })
                    ->rawColumns(['label', 'line', 'leader', 'shift', 'supervisor', 'keterangan', 'sorting', 'action'])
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
                ->with('warning', 'Anda tidak diperbolehkan masuk ke Produksi Harian!');
        } else {
            Auth::Logout();

            return redirect()
                ->route('auth-login')
                ->with('info', 'Akun Anda tidak diperbolehkan masuk kedalam sistem.');
        }
    }

    public function get_share_line_yesterday(Request $request)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $dataShareLine = DB::table('share_lines')
                    ->join('shifts', 'shifts.id', 'share_lines.shift')
                    ->join('productions', 'productions.id', 'share_lines.id_production')
                    ->join('labels', 'labels.id', 'share_lines.id_label')
                    ->join('users as users1', 'users1.id', 'share_lines.created_by')
                    ->join('users as users_leader', 'users_leader.id', 'share_lines.id_leader')
                    ->join('users as users_line', 'users_line.id', 'share_lines.id_user_line')
                    ->join('users as users_supervisor', 'users_supervisor.id', 'share_lines.id_supervisor')
                    ->where('share_lines.created_at', '>=', Carbon::now()->yesterday())
                    ->select('share_lines.id', 'share_lines.shift as shifts', 'share_lines.id_supervisor', 'share_lines.id_production', 'share_lines.id_label', 'labels.label', 'share_lines.line', 'users_leader.name as user_leader', 'share_lines.id_user_line as user_line', 'users_supervisor.name as user_supervisor', 'shifts.shift', 'shifts.work_hour_first', 'shifts.work_hour_last', 'share_lines.status', 'share_lines.created_at', 'users1.name as created_by')
                    ->orderBy('share_lines.created_at', 'DESC');

                return Datatables::of($dataShareLine)
                    ->addIndexColumn()
                    ->addColumn('label', function ($row) {
                        $dataShareLine['id'] = $row->id;
                        $dataShareLine['label'] = $row->label;

                        return view('components.production.share-line.label', $dataShareLine);
                    })
                    ->addColumn('line', function ($row) {
                        $dataShareLine['id'] = $row->id;
                        $dataShareLine['line'] = $row->line;

                        return view('components.production.share-line.line', $dataShareLine);
                    })
                    ->addColumn('leader', function ($row) {
                        $dataShareLine['id'] = $row->id;
                        $dataShareLine['user_leader'] = $row->user_leader;

                        return view('components.production.share-line.leader', $dataShareLine);
                    })
                    ->addColumn('shift', function ($row) {
                        $dataShareLine['id'] = $row->id;
                        $dataShareLine['shift'] = $row->shift;

                        return view('components.production.share-line.shift', $dataShareLine);
                    })
                    ->addColumn('supervisor', function ($row) {
                        $dataShareLine['id'] = $row->id;
                        $dataShareLine['user_supervisor'] = $row->user_supervisor;

                        return view('components.production.share-line.supervisor', $dataShareLine);
                    })
                    ->addColumn('keterangan', function ($row) {
                        $dataShareLine['created_by'] = $row->created_by;
                        $dataShareLine['created_at'] = $row->created_at;

                        return view('components.production.share-line.date', $dataShareLine);
                    })
                    ->addColumn('sorting', function ($row) {
                        $dataShareLine['id'] = $row->id;
                        $dataShareLine['id_production'] = $row->id_production;
                        $dataShareLine['id_label'] = $row->id_label;

                        return view('components.production.share-line.sorting', $dataShareLine);
                    })
                    ->addColumn('action', function ($row) {
                        $shiftShareLine = $row->work_hour_first . ' - ' . $row->work_hour_last;
                        $getUserShareLine = DB::table('share_lines')
                            ->where('share_lines.id', $row->id)
                            ->pluck('share_lines.id_user_line')
                            ->first();
                        $explodedUserLine = explode(',', $getUserShareLine);
                        $userShareLine = DB::table('users')
                            ->select('users.name')
                            ->whereIn('users.id', $explodedUserLine)
                            ->get();
                        $dataShareLine['id'] = $row->id;
                        $dataShareLine['id_production'] = $row->id_production;
                        $dataShareLine['id_label'] = $row->id_label;
                        $dataShareLine['id_supervisor'] = $row->id_supervisor;
                        $dataShareLine['id_shift'] = $row->shifts;
                        $dataShareLine['label'] = $row->label;
                        $dataShareLine['shift'] = $shiftShareLine;
                        $dataShareLine['line'] = $row->line;
                        $dataShareLine['user_line'] = $userShareLine;
                        $dataShareLine['user_leader'] = $row->user_leader;
                        $dataShareLine['user_supervisor'] = $row->user_supervisor;

                        return view('components.production.share-line.button-action', $dataShareLine);
                    })
                    ->rawColumns(['label', 'line', 'leader', 'shift', 'supervisor', 'keterangan', 'sorting', 'action'])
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
                ->with('warning', 'Anda tidak diperbolehkan masuk ke Produksi Harian!');
        } else {
            Auth::Logout();

            return redirect()
                ->route('auth-login')
                ->with('info', 'Akun Anda tidak diperbolehkan masuk kedalam sistem.');
        }
    }

    public function get_share_line_weekly(Request $request)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $dataShareLine = DB::table('share_lines')
                    ->join('shifts', 'shifts.id', 'share_lines.shift')
                    ->join('productions', 'productions.id', 'share_lines.id_production')
                    ->join('labels', 'labels.id', 'share_lines.id_label')
                    ->join('users as users1', 'users1.id', 'share_lines.created_by')
                    ->join('users as users_leader', 'users_leader.id', 'share_lines.id_leader')
                    ->join('users as users_line', 'users_line.id', 'share_lines.id_user_line')
                    ->join('users as users_supervisor', 'users_supervisor.id', 'share_lines.id_supervisor')
                    ->whereBetween('share_lines.created_at', [Carbon::now()->startOfWeek(), Carbon::now()->endOfWeek()])
                    ->select('share_lines.id', 'share_lines.shift as shifts', 'share_lines.id_supervisor', 'share_lines.id_production', 'share_lines.id_label', 'labels.label', 'share_lines.line', 'users_leader.name as user_leader', 'share_lines.id_user_line as user_line', 'users_supervisor.name as user_supervisor', 'shifts.shift', 'shifts.work_hour_first', 'shifts.work_hour_last', 'share_lines.status', 'share_lines.created_at', 'users1.name as created_by')
                    ->orderBy('share_lines.created_at', 'DESC');

                return Datatables::of($dataShareLine)
                    ->addIndexColumn()
                    ->addColumn('label', function ($row) {
                        $dataShareLine['id'] = $row->id;
                        $dataShareLine['label'] = $row->label;

                        return view('components.production.share-line.label', $dataShareLine);
                    })
                    ->addColumn('line', function ($row) {
                        $dataShareLine['id'] = $row->id;
                        $dataShareLine['line'] = $row->line;

                        return view('components.production.share-line.line', $dataShareLine);
                    })
                    ->addColumn('leader', function ($row) {
                        $dataShareLine['id'] = $row->id;
                        $dataShareLine['user_leader'] = $row->user_leader;

                        return view('components.production.share-line.leader', $dataShareLine);
                    })
                    ->addColumn('shift', function ($row) {
                        $dataShareLine['id'] = $row->id;
                        $dataShareLine['shift'] = $row->shift;

                        return view('components.production.share-line.shift', $dataShareLine);
                    })
                    ->addColumn('supervisor', function ($row) {
                        $dataShareLine['id'] = $row->id;
                        $dataShareLine['user_supervisor'] = $row->user_supervisor;

                        return view('components.production.share-line.supervisor', $dataShareLine);
                    })
                    ->addColumn('keterangan', function ($row) {
                        $dataShareLine['created_by'] = $row->created_by;
                        $dataShareLine['created_at'] = $row->created_at;

                        return view('components.production.share-line.date', $dataShareLine);
                    })
                    ->addColumn('sorting', function ($row) {
                        $dataShareLine['id'] = $row->id;
                        $dataShareLine['id_production'] = $row->id_production;
                        $dataShareLine['id_label'] = $row->id_label;

                        return view('components.production.share-line.sorting', $dataShareLine);
                    })
                    ->addColumn('action', function ($row) {
                        $shiftShareLine = $row->work_hour_first . ' - ' . $row->work_hour_last;
                        $getUserShareLine = DB::table('share_lines')
                            ->where('share_lines.id', $row->id)
                            ->pluck('share_lines.id_user_line')
                            ->first();
                        $explodedUserLine = explode(',', $getUserShareLine);
                        $userShareLine = DB::table('users')
                            ->select('users.name')
                            ->whereIn('users.id', $explodedUserLine)
                            ->get();
                        $dataShareLine['id'] = $row->id;
                        $dataShareLine['id_production'] = $row->id_production;
                        $dataShareLine['id_label'] = $row->id_label;
                        $dataShareLine['id_supervisor'] = $row->id_supervisor;
                        $dataShareLine['id_shift'] = $row->shifts;
                        $dataShareLine['label'] = $row->label;
                        $dataShareLine['shift'] = $shiftShareLine;
                        $dataShareLine['line'] = $row->line;
                        $dataShareLine['user_line'] = $userShareLine;
                        $dataShareLine['user_leader'] = $row->user_leader;
                        $dataShareLine['user_supervisor'] = $row->user_supervisor;

                        return view('components.production.share-line.button-action', $dataShareLine);
                    })
                    ->rawColumns(['label', 'line', 'leader', 'shift', 'supervisor', 'keterangan', 'sorting', 'action'])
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
                ->with('warning', 'Anda tidak diperbolehkan masuk ke Produksi Harian!');
        } else {
            Auth::Logout();

            return redirect()
                ->route('auth-login')
                ->with('info', 'Akun Anda tidak diperbolehkan masuk kedalam sistem.');
        }
    }

    public function get_share_line_monthly(Request $request)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $dataShareLine = DB::table('share_lines')
                    ->join('shifts', 'shifts.id', 'share_lines.shift')
                    ->join('productions', 'productions.id', 'share_lines.id_production')
                    ->join('labels', 'labels.id', 'share_lines.id_label')
                    ->join('users as users1', 'users1.id', 'share_lines.created_by')
                    ->join('users as users_leader', 'users_leader.id', 'share_lines.id_leader')
                    ->join('users as users_line', 'users_line.id', 'share_lines.id_user_line')
                    ->join('users as users_supervisor', 'users_supervisor.id', 'share_lines.id_supervisor')
                    ->whereBetween('share_lines.created_at', [Carbon::now()->startOfMonth(), Carbon::now()->endOfMonth()])
                    ->select('share_lines.id', 'share_lines.shift as shifts', 'share_lines.id_supervisor', 'share_lines.id_production', 'share_lines.id_label', 'labels.label', 'share_lines.line', 'users_leader.name as user_leader', 'share_lines.id_user_line as user_line', 'users_supervisor.name as user_supervisor', 'shifts.shift', 'shifts.work_hour_first', 'shifts.work_hour_last', 'share_lines.status', 'share_lines.created_at', 'users1.name as created_by')
                    ->orderBy('share_lines.created_at', 'DESC');

                return Datatables::of($dataShareLine)
                    ->addIndexColumn()
                    ->addColumn('label', function ($row) {
                        $dataShareLine['id'] = $row->id;
                        $dataShareLine['label'] = $row->label;

                        return view('components.production.share-line.label', $dataShareLine);
                    })
                    ->addColumn('line', function ($row) {
                        $dataShareLine['id'] = $row->id;
                        $dataShareLine['line'] = $row->line;

                        return view('components.production.share-line.line', $dataShareLine);
                    })
                    ->addColumn('leader', function ($row) {
                        $dataShareLine['id'] = $row->id;
                        $dataShareLine['user_leader'] = $row->user_leader;

                        return view('components.production.share-line.leader', $dataShareLine);
                    })
                    ->addColumn('shift', function ($row) {
                        $dataShareLine['id'] = $row->id;
                        $dataShareLine['shift'] = $row->shift;

                        return view('components.production.share-line.shift', $dataShareLine);
                    })
                    ->addColumn('supervisor', function ($row) {
                        $dataShareLine['id'] = $row->id;
                        $dataShareLine['user_supervisor'] = $row->user_supervisor;

                        return view('components.production.share-line.supervisor', $dataShareLine);
                    })
                    ->addColumn('keterangan', function ($row) {
                        $dataShareLine['created_by'] = $row->created_by;
                        $dataShareLine['created_at'] = $row->created_at;

                        return view('components.production.share-line.date', $dataShareLine);
                    })
                    ->addColumn('sorting', function ($row) {
                        $dataShareLine['id'] = $row->id;
                        $dataShareLine['id_production'] = $row->id_production;
                        $dataShareLine['id_label'] = $row->id_label;

                        return view('components.production.share-line.sorting', $dataShareLine);
                    })
                    ->addColumn('action', function ($row) {
                        $shiftShareLine = $row->work_hour_first . ' - ' . $row->work_hour_last;
                        $getUserShareLine = DB::table('share_lines')
                            ->where('share_lines.id', $row->id)
                            ->pluck('share_lines.id_user_line')
                            ->first();
                        $explodedUserLine = explode(',', $getUserShareLine);
                        $userShareLine = DB::table('users')
                            ->select('users.name')
                            ->whereIn('users.id', $explodedUserLine)
                            ->get();
                        $dataShareLine['id'] = $row->id;
                        $dataShareLine['id_production'] = $row->id_production;
                        $dataShareLine['id_label'] = $row->id_label;
                        $dataShareLine['id_supervisor'] = $row->id_supervisor;
                        $dataShareLine['id_shift'] = $row->shifts;
                        $dataShareLine['label'] = $row->label;
                        $dataShareLine['shift'] = $shiftShareLine;
                        $dataShareLine['line'] = $row->line;
                        $dataShareLine['user_line'] = $userShareLine;
                        $dataShareLine['user_leader'] = $row->user_leader;
                        $dataShareLine['user_supervisor'] = $row->user_supervisor;

                        return view('components.production.share-line.button-action', $dataShareLine);
                    })
                    ->rawColumns(['label', 'line', 'leader', 'shift', 'supervisor', 'keterangan', 'sorting', 'action'])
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
                ->with('warning', 'Anda tidak diperbolehkan masuk ke Produksi Harian!');
        } else {
            Auth::Logout();

            return redirect()
                ->route('auth-login')
                ->with('info', 'Akun Anda tidak diperbolehkan masuk kedalam sistem.');
        }
    }

    public function get_lines_share_line(Request $request)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $dataLines = DB::table('lines')
                    ->select('lines.line', 'lines.id')
                    ->where('lines.status', 1)
                    ->get()
                    ->sortBy('lines.line');
                if ($dataLines) {
                    $BladeElement = '';
                    foreach ($dataLines as $key => $dataLine) {
                        $idLoop = $dataLine->id;
                        $lowerLine = $dataLine->line;
                        $upperLine = $dataLine->line;
                        $BladeElement .=
                            '
                        <li>
                            <div class="custom-control custom-radio custom-control-pro no-control"><input autocomplete="off" class="custom-control-input" id="line-' .
                            $lowerLine .
                            '" name="lines" required="required" type="radio" value="' .
                            $dataLine->line .
                            '"><label class="custom-control-label" for="line-' .
                            $lowerLine .
                            '"><strong>' .
                            $dataLine->line .
                            '</strong></label>
                            </div>
                        </li>
                    ';
                    }
                    $blade[] = [
                        'id' => $idLoop,
                        'lines_lower' => $lowerLine,
                        'lines_upper' => $upperLine,
                        'elements' => $BladeElement,
                    ];

                    return json_encode(['code' => 1, 'message' => 'Data View Line Berhasil', 'elements' => $blade]);
                } else {
                    return json_encode(['code' => 0, 'message' => 'Belum Mengisi Daftar Line', 'elements' => 'Line Kosong.']);
                }
            } else {
                return redirect()
                    ->back()
                    ->with('danger', 'Akses tidak diijinkan!');
            }
        } elseif ($this->role() == 'redirect') {
            return redirect()
                ->route('dashboard')
                ->with('warning', 'Anda tidak diperbolehkan masuk ke Produksi Harian!');
        } else {
            Auth::Logout();

            return redirect()
                ->route('auth-login')
                ->with('info', 'Akun Anda tidak diperbolehkan masuk kedalam sistem.');
        }
    }

    public function get_lines_other_share_line(Request $request)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $term = trim($request->q);
                if (empty($term)) {
                    $tags = DB::table('lines')
                        ->select('lines.*')
                        ->get();
                    $formatted_tags = [];
                    foreach ($tags as $tag) {
                        $formatted_tags[] = ['id' => $tag->id, 'text' => 'Line ' . $tag->line];
                    }

                    return response()->json($formatted_tags);
                }
                $tags = DB::table('lines')
                    ->select('lines.*')
                    ->where('lines.line', 'LIKE', "%$term%")
                    ->get();
                $formatted_tags = [];
                foreach ($tags as $tag) {
                    $formatted_tags[] = ['id' => $tag->id, 'text' => 'Line ' . $tag->line];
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
                ->with('warning', 'Anda tidak diperbolehkan masuk ke Produksi Harian!');
        } else {
            Auth::Logout();

            return redirect()
                ->route('auth-login')
                ->with('info', 'Akun Anda tidak diperbolehkan masuk kedalam sistem.');
        }
    }

    public function get_shift_share_line(Request $request)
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
        } elseif ($this->role() == 'redirect') {
            return redirect()
                ->route('dashboard')
                ->with('warning', 'Anda tidak diperbolehkan masuk ke Produksi Harian!');
        } else {
            Auth::Logout();

            return redirect()
                ->route('auth-login')
                ->with('info', 'Akun Anda tidak diperbolehkan masuk kedalam sistem.');
        }
    }

    public function get_lines_update_share_line(Request $request)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $dataLines = DB::table('lines')
                    ->select('lines.line', 'lines.id')
                    ->where('lines.status', 1)
                    ->get()
                    ->sortBy('lines.line');
                if ($dataLines) {
                    $BladeElement = '';
                    foreach ($dataLines as $key => $dataLine) {
                        $idLoop = $dataLine->id;
                        $lowerLine = $dataLine->line;
                        $upperLine = $dataLine->line;
                        $BladeElement .=
                            '
                        <li>
                            <div class="custom-control custom-radio custom-control-pro no-control"><input autocomplete="off" class="custom-control-input" id="line-' .
                            $lowerLine .
                            '-update" name="lines_update" required="required" type="radio" value="' .
                            $dataLine->line .
                            '"><label class="custom-control-label" for="line-' .
                            $lowerLine .
                            '-update"><strong>' .
                            $dataLine->line .
                            '</strong></label>
                            </div>
                        </li>
                    ';
                    }
                    $blade[] = [
                        'id' => $idLoop,
                        'lines_lower' => $lowerLine,
                        'lines_upper' => $upperLine,
                        'elements' => $BladeElement,
                    ];

                    return json_encode(['code' => 1, 'message' => 'Data View Line Berhasil', 'elements' => $blade]);
                } else {
                    return json_encode(['code' => 0, 'message' => 'Belum Mengisi Daftar Line', 'elements' => 'Line Kosong.']);
                }
            } else {
                return redirect()
                    ->back()
                    ->with('danger', 'Akses tidak diijinkan!');
            }
        } elseif ($this->role() == 'redirect') {
            return redirect()
                ->route('dashboard')
                ->with('warning', 'Anda tidak diperbolehkan masuk ke Produksi Harian!');
        } else {
            Auth::Logout();

            return redirect()
                ->route('auth-login')
                ->with('info', 'Akun Anda tidak diperbolehkan masuk kedalam sistem.');
        }
    }

    public function get_count_share_line(Request $request)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $countTotalShareLine = DB::table('share_lines')
                    ->where('status', 1)
                    ->count();
                if ($countTotalShareLine) {
                    return json_encode(['code' => 1, 'count' => $countTotalShareLine]);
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
                ->with('warning', 'Anda tidak diperbolehkan masuk ke Produksi Harian!');
        } else {
            Auth::Logout();

            return redirect()
                ->route('auth-login')
                ->with('info', 'Akun Anda tidak diperbolehkan masuk kedalam sistem.');
        }
    }

    public function get_label_share_line(Request $request)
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
                        $formatted_tags[] = ['id' => $tag->id . '-' . $tag->ids, 'text' => $tag->labels . ' [' . $tag->shift . ' - ' . $date . ' WIB]'];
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
                    $formatted_tags[] = ['id' => $tag->id . '-' . $tag->ids, 'text' => $tag->labels . ' [' . $tag->shift . ' - ' . $date . ' WIB]'];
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
                ->with('warning', 'Anda tidak diperbolehkan masuk ke Produksi Harian!');
        } else {
            Auth::Logout();

            return redirect()
                ->route('auth-login')
                ->with('info', 'Akun Anda tidak diperbolehkan masuk kedalam sistem.');
        }
    }

    public function get_label_po(Request $request)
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
                ->with('warning', 'Anda tidak diperbolehkan masuk ke Produksi Harian!');
        } else {
            Auth::Logout();

            return redirect()
                ->route('auth-login')
                ->with('info', 'Akun Anda tidak diperbolehkan masuk kedalam sistem.');
        }
    }

    public function get_leader_share_line(Request $request)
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
                ->with('warning', 'Anda tidak diperbolehkan masuk ke Produksi Harian!');
        } else {
            Auth::Logout();

            return redirect()
                ->route('auth-login')
                ->with('info', 'Akun Anda tidak diperbolehkan masuk kedalam sistem.');
        }
    }

    public function get_user_share_line(Request $request)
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
                ->with('warning', 'Anda tidak diperbolehkan masuk ke Produksi Harian!');
        } else {
            Auth::Logout();

            return redirect()
                ->route('auth-login')
                ->with('info', 'Akun Anda tidak diperbolehkan masuk kedalam sistem.');
        }
    }

    public function get_supervisor_share_line(Request $request)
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
                ->with('warning', 'Anda tidak diperbolehkan masuk ke Produksi Harian!');
        } else {
            Auth::Logout();

            return redirect()
                ->route('auth-login')
                ->with('info', 'Akun Anda tidak diperbolehkan masuk kedalam sistem.');
        }
    }

    public function store(Request $request)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $newData = str_replace('-', ',', $request['id_label']);
                $idData = explode(',', $newData);
                $list_user = $request['id_user_line'];
                $list_user = implode(',', $list_user);
                if ($request['id_label'] != null || $request['id_user_line'] != null) {
                    $pluck_label = DB::table('labels')
                        ->where('labels.id', $idData[1])
                        ->pluck('labels.label')
                        ->first();
                    $add_share_line = DB::table('share_lines')->insert([
                        'id_production' => $idData[0],
                        'id_label' => $idData[1],
                        'line' => $request['line'],
                        'id_leader' => $request['id_leader'],
                        'id_user_line' => $list_user,
                        'id_supervisor' => $request['id_supervisor'],
                        'shift' => $request['shift'],
                        'status' => 1,
                        'created_by' => Auth::user()->id,
                        'created_at' => Carbon::now(),
                        'updated_by' => Auth::user()->id,
                        'updated_at' => Carbon::now(),
                    ]);
                    DB::table('histories')->insert([
                        'name_history' => 'Add Share Line',
                        'content_history' => 'Tambah Share Line - ' . $pluck_label,
                        'alert_history' => 'success',
                        'action_history' => 'plus',
                        'status' => 1,
                        'created_by' => Auth::user()->id,
                        'created_at' => Carbon::now(),
                        'updated_by' => Auth::user()->id,
                        'updated_at' => Carbon::now(),
                    ]);
                    if ($add_share_line) {
                        return json_encode(['code' => 1, 'message' => 'Simpan Share Line Berhasil. ' . $pluck_label]);
                    } else {
                        return json_encode(['code' => 0, 'message' => 'Simpan Share Line ' . $pluck_label . ' gagal']);
                    }
                } else {
                    return json_encode(['code' => 0, 'message' => 'Data Share Line tidak boleh kosong!']);
                }
            } else {
                return redirect()
                    ->back()
                    ->with('danger', 'Akses tidak diijinkan!');
            }
        } elseif ($this->role() == 'redirect') {
            return redirect()
                ->route('dashboard')
                ->with('warning', 'Anda tidak diperbolehkan masuk ke Produksi Harian!');
        } else {
            Auth::Logout();

            return redirect()
                ->route('auth-login')
                ->with('info', 'Akun Anda tidak diperbolehkan masuk kedalam sistem.');
        }
    }

    public function update(Request $request, $id)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $newData = str_replace('-', ',', $request['id_label']);
                $idData = explode(',', $newData);
                $list_user = $request['id_user_line'];
                $list_user = implode(',', $list_user);
                if ($request['id_label'] != null || $request['id_user_line'] != null) {
                    $pluck_label = DB::table('labels')
                        ->where('labels.id', $idData[1])
                        ->pluck('labels.label')
                        ->first();
                    $update_share_line = DB::table('share_lines')
                        ->where('share_lines.id', $id)
                        ->update([
                            'id_production' => $idData[0],
                            'id_label' => $idData[1],
                            'line' => $request['line'],
                            'id_leader' => $request['id_leader'],
                            'id_user_line' => $list_user,
                            'id_supervisor' => $request['id_supervisor'],
                            'shift' => $request['shift'],
                            'updated_by' => Auth::user()->id,
                            'updated_at' => Carbon::now(),
                        ]);
                    DB::table('histories')->insert([
                        'name_history' => 'Update Share Line',
                        'content_history' => 'Update Share Line - ' . $pluck_label,
                        'alert_history' => 'warning',
                        'action_history' => 'edit',
                        'status' => 1,
                        'created_by' => Auth::user()->id,
                        'created_at' => Carbon::now(),
                        'updated_by' => Auth::user()->id,
                        'updated_at' => Carbon::now(),
                    ]);
                    if ($update_share_line) {
                        return json_encode(['code' => 1, 'message' => 'Update Share Line ' . $pluck_label . ' berhasil.']);
                    } else {
                        return json_encode(['code' => 0, 'message' => 'Update Share Line ' . $pluck_label . ' gagal.']);
                    }
                } else {
                    return json_encode(['code' => 0, 'message' => 'Data Share Line tidak boleh kosong!']);
                }
            } else {
                return redirect()
                    ->back()
                    ->with('danger', 'Akses tidak diijinkan!');
            }
        } elseif ($this->role() == 'redirect') {
            return redirect()
                ->route('dashboard')
                ->with('warning', 'Anda tidak diperbolehkan masuk ke Produksi Harian!');
        } else {
            Auth::Logout();

            return redirect()
                ->route('auth-login')
                ->with('info', 'Akun Anda tidak diperbolehkan masuk kedalam sistem.');
        }
    }

    public function destroy(Request $request, $id)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $newDataLine = DB::table('share_lines')
                    ->where('id', $id)
                    ->pluck('line')
                    ->first();
                $newDataLabel = DB::table('share_lines')
                    ->where('id', $id)
                    ->pluck('id_label')
                    ->first();
                $pluck_label = DB::table('labels')
                    ->where('labels.id', $newDataLabel)
                    ->pluck('labels.label')
                    ->first();
                $checkDataSorting = DB::table('sortings')
                    ->where('id_share_line', $id)
                    ->first();
                $checkDataCutting = DB::table('cuttings')
                    ->where('id_share_line', $id)
                    ->first();
                $checkDataReprocess = DB::table('reprocesses')
                    ->where('id_share_line', $id)
                    ->first();
                $checkDataUV = DB::table('ultraviolets')
                    ->where('id_share_line', $id)
                    ->first();
                if (!$checkDataSorting && !$checkDataCutting && !$checkDataReprocess && !$checkDataUV) {
                    $deleteShareLine = DB::table('share_lines')
                        ->where('share_lines.id', $id)
                        ->delete();
                    DB::table('histories')->insert([
                        'name_history' => 'Delete Share Line',
                        'content_history' => 'Hapus Share Line Berhasil - Line ' . $newDataLine . ', Label ' . $pluck_label,
                        'alert_history' => 'danger',
                        'action_history' => 'trash',
                        'status' => 1,
                        'created_by' => Auth::user()->id,
                        'created_at' => Carbon::now(),
                        'updated_by' => Auth::user()->id,
                        'updated_at' => Carbon::now(),
                    ]);
                    if ($deleteShareLine) {
                        return json_encode(['code' => 1, 'message' => 'Share Line berhasil dihapus - Line ' . $newDataLine . ', Label ' . $pluck_label]);
                    } else {
                        return json_encode(['code' => 0, 'message' => 'Share Line gagal dihapus, mohon coba lagi.']);
                    }
                } elseif ($checkDataSorting) {
                    return json_encode(['code' => 2, 'message' => 'Share Line ' . $newDataLine . ' dengan Label ' . $pluck_label . ' <br> Terhubung di Sortir']);
                } elseif ($checkDataCutting) {
                    return json_encode(['code' => 2, 'message' => 'Share Line ' . $newDataLine . ' dengan Label ' . $pluck_label . ' <br> Terhubung di Cutting.']);
                } elseif ($checkDataReprocess) {
                    return json_encode(['code' => 2, 'message' => 'Share Line ' . $newDataLine . ' dengan Label ' . $pluck_label . ' <br> Terhubung di Reproses.']);
                } elseif ($checkDataUV) {
                    return json_encode(['code' => 2, 'message' => 'Share Line ' . $newDataLine . ' dengan Label ' . $pluck_label . ' <br> Terhubung di Ultraviolet.']);
                } else {
                    return json_encode(['code' => 2, 'message' => 'Share Line ' . $newDataLine . ' dengan Label ' . $pluck_label . ' <br> Terhubung di Data Lain.']);
                }
            } else {
                return redirect()
                    ->back()
                    ->with('danger', 'Akses tidak diijinkan!');
            }
        } elseif ($this->role() == 'redirect') {
            return redirect()
                ->route('dashboard')
                ->with('warning', 'Anda tidak diperbolehkan masuk ke Produksi Harian!');
        } else {
            Auth::Logout();

            return redirect()
                ->route('auth-login')
                ->with('info', 'Akun Anda tidak diperbolehkan masuk kedalam sistem.');
        }
    }

    public function view_sh(Request $request, $data)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                /* $exploded = str_replace('-',',',$data);
                $labels = explode(',',$exploded); */
                return json_encode(['code' => 1, 'message' => 'View Table Sisa Hasil Finish UV dan Reject UV berhasil.', 'id_production' => /* $labels[0] */0, 'id_label' => $data]);
            } else {
                return redirect()
                    ->back()
                    ->with('danger', 'Akses tidak diijinkan!');
            }
        } elseif ($this->role() == 'redirect') {
            return redirect()
                ->route('dashboard')
                ->with('warning', 'Anda tidak diperbolehkan masuk ke Produksi Harian!');
        } else {
            Auth::Logout();

            return redirect()
                ->route('auth-login')
                ->with('info', 'Akun Anda tidak diperbolehkan masuk kedalam sistem.');
        }
    }

    public function all_finish_sh(Request $request, $idp, $idl)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $tableSHFinish = DB::table('ultraviolets')
                    ->join('users as users1', 'users1.id', 'ultraviolets.created_by')
                    ->select('ultraviolets.*', 'users1.name')
                    ->where('ultraviolets.status_sorting', 1)
                    ->where('ultraviolets.status_final', 1)
                    //->where('ultraviolets.id_production',$idp)
                    ->where('ultraviolets.id_label', $idl)
                    ->whereIn('ultraviolets.status_ultraviolet', [93])
                    ->get();
                $tableSHFinishFromUV = DB::table('ultraviolets')
                    ->join('users as users1', 'users1.id', 'ultraviolets.created_by')
                    ->select('ultraviolets.*', 'users1.name')
                    ->where('ultraviolets.status_sorting', 1)
                    ->where('ultraviolets.status_final', 1)
                    //->where('ultraviolets.id_production',$idp)
                    ->where('ultraviolets.id_label', $idl)
                    ->whereNotIn('ultraviolets.status_ultraviolet', [92, 93, 94, 96, 97, 98, 99])
                    ->whereNot('ultraviolets.berat_bruto_ultraviolet', 0)
                    ->whereNot('ultraviolets.berat_keranjang_ultraviolet', 0)
                    ->whereNot('ultraviolets.berat_netto_ultraviolet', 0)
                    ->whereNot('ultraviolets.susut_ultraviolet', null)
                    ->whereNot('ultraviolets.total_berat', null)
                    // ->whereNot('ultraviolets.ketentuan_karung',null)
                    // ->whereNot('ultraviolets.hasil_bagi_karung',null)
                    ->whereNot('ultraviolets.sisa_hasil_berat', null)
                    ->whereNot('ultraviolets.sisa_hasil_berat_sh', null)
                    ->groupBy('ultraviolets.produk_bahan_baku')
                    ->get();
                $dataSHFinish = [];
                $dataSHFinish = array_fill_keys(array_keys($dataSHFinish), 0);
                $dataReturnSHFinish['tab_status'] = 'finish';
                foreach ($tableSHFinish as $key => $tableSHFinish) {
                    $dataReturnSHFinish['status'] = 'printed';
                    $dataReturnSHFinish['status_ultraviolet'] = $tableSHFinish->status;
                    $dataReturnSHFinish['id'] = $tableSHFinish->id;
                    $dataReturnSHFinish['produk_bahan_baku'] = $tableSHFinish->produk_bahan_baku;
                    $dataReturnSHFinish['ketentuan_karung'] = $tableSHFinish->ketentuan_karung;
                    $dataReturnSHFinish['hasil_bagi_karung'] = $tableSHFinish->hasil_bagi_karung;
                    $getDataSHFinish = DB::table('ultraviolets')
                        ->where('ultraviolets.no_bagian', '<', $tableSHFinish->no_bagian)
                        ->where('ultraviolets.produk_bahan_baku', $tableSHFinish->produk_bahan_baku)
                        ->where('ultraviolets.status_sorting', 1)
                        ->where('ultraviolets.status_final', 1)
                        //->where('ultraviolets.id_production',$idp)
                        ->where('ultraviolets.id_label', $idl)
                        ->where('ultraviolets.label_ultraviolet', $tableSHFinish->label_ultraviolet)
                        ->whereIn('ultraviolets.status_ultraviolet', [93])
                        ->whereNotIn('ultraviolets.status_ultraviolet', [94])
                        ->pluck('ultraviolets.hasil_bagi_karung')
                        ->sum();
                    if ($getDataSHFinish) {
                        $dataReturnSHFinish['hasil_bagi_karung_sebelumnya'] = $getDataSHFinish;
                    } else {
                        $dataReturnSHFinish['hasil_bagi_karung_sebelumnya'] = 0;
                    }
                    $dataReturnSHFinish['label_ultraviolet'] = $tableSHFinish->label_ultraviolet;
                    $dataReturnSHFinish['total_berat'] = $tableSHFinish->total_berat;
                    $dataReturnSHFinish['sisa_hasil_berat'] = $tableSHFinish->sisa_hasil_berat;
                    $dataReturnSHFinish['user'] = $tableSHFinish->name;
                    $dataReturnSHFinish['created_at'] = $tableSHFinish->created_at;
                    $number = View::make('components.production.share-line.sh.finish.number', $dataReturnSHFinish);
                    $product = View::make('components.production.share-line.sh.finish.product', $dataReturnSHFinish);
                    $label = View::make('components.production.share-line.sh.finish.label', $dataReturnSHFinish);
                    $remainingResult = View::make('components.production.share-line.sh.finish.remaining-result', $dataReturnSHFinish);
                    $sack = View::make('components.production.share-line.sh.finish.sack', $dataReturnSHFinish);
                    $result = View::make('components.production.share-line.sh.finish.result', $dataReturnSHFinish);
                    $printed = View::make('components.production.share-line.sh.finish.printed', $dataReturnSHFinish);
                    $save = View::make('components.production.share-line.sh.finish.save', $dataReturnSHFinish);
                    $getDataSHFinish = DB::table('ultraviolets')
                        ->where('ultraviolets.id', $tableSHFinish->id)
                        ->where('ultraviolets.produk_bahan_baku', $tableSHFinish->produk_bahan_baku)
                        ->where('ultraviolets.status_sorting', 1)
                        ->where('ultraviolets.status_final', 1)
                        //->where('ultraviolets.id_production',$idp)
                        ->where('ultraviolets.id_label', $idl)
                        ->whereIn('ultraviolets.status_ultraviolet', [93])
                        ->whereNotIn('ultraviolets.status_ultraviolet', [94])
                        ->pluck('ultraviolets.no_bagian')
                        ->first();
                    if ($getDataSHFinish == 1) {
                        $reset = View::make('components.production.share-line.sh.finish.reset', $dataReturnSHFinish);
                    } else {
                        $reset = '';
                    }
                    $copy = View::make('components.production.share-line.sh.finish.copy', $dataReturnSHFinish);
                    array_push($dataSHFinish, [
                        'number' => "$number",
                        'product' => "$product",
                        'label' => "$label",
                        'remaining_result' => "$remainingResult",
                        'sack' => "$sack",
                        'result' => "$result",
                        'printed' => "$printed",
                        'save' => "$save",
                        'reset' => "$reset",
                        'copy' => "$copy",
                        'code' => 1,
                    ]);
                }
                foreach ($tableSHFinishFromUV as $key => $tableSHFinishFromUV) {
                    $totalWeightOld = DB::table('ultraviolets')
                        ->select('ultraviolets.*')
                        ->where('ultraviolets.status_sorting', 1)
                        ->where('ultraviolets.status_final', 1)
                        //->where('ultraviolets.id_production',$idp)
                        ->where('ultraviolets.id_label', $idl)
                        ->where('ultraviolets.produk_bahan_baku', $tableSHFinishFromUV->produk_bahan_baku)
                        ->whereNotIn('ultraviolets.status_ultraviolet', [92, 93, 94, 96, 97, 98, 99])
                        ->whereNot('ultraviolets.berat_bruto_ultraviolet', 0)
                        ->whereNot('ultraviolets.berat_keranjang_ultraviolet', 0)
                        ->whereNot('ultraviolets.berat_netto_ultraviolet', 0)
                        ->whereNot('ultraviolets.susut_ultraviolet', null)
                        ->whereNot('ultraviolets.total_berat', null)
                        //->whereNot('ultraviolets.ketentuan_karung',null)
                        //->whereNot('ultraviolets.hasil_bagi_karung',null)
                        ->whereNot('ultraviolets.sisa_hasil_berat', null)
                        ->whereNot('ultraviolets.sisa_hasil_berat_sh', null)
                        ->pluck('ultraviolets.sisa_hasil_berat_sh')
                        ->sum();
                    $getDataSHFinish = DB::table('ultraviolets')
                        ->where('ultraviolets.produk_bahan_baku', $tableSHFinishFromUV->produk_bahan_baku)
                        ->where('ultraviolets.status_sorting', 1)
                        ->where('ultraviolets.status_final', 1)
                        //->where('ultraviolets.id_production',$idp)
                        ->where('ultraviolets.id_label', $idl)
                        ->whereIn('ultraviolets.status_ultraviolet', [93])
                        ->whereNotIn('ultraviolets.status_ultraviolet', [94])
                        ->select('ultraviolets.sisa_hasil_berat_sh', 'ultraviolets.ketentuan_karung')
                        ->first();
                    $dataReturnSHFinish['status'] = 'unprinted';
                    $dataReturnSHFinish['status_ultraviolet'] = $tableSHFinishFromUV->status;
                    $dataReturnSHFinish['id'] = 0;
                    $dataReturnSHFinish['produk_bahan_baku'] = $tableSHFinishFromUV->produk_bahan_baku;
                    $dataReturnSHFinish['label_ultraviolet'] = '';
                    $dataReturnSHFinish['user'] = $tableSHFinishFromUV->name;
                    $dataReturnSHFinish['created_at'] = $tableSHFinishFromUV->created_at;
                    if ($getDataSHFinish) {
                        $totalWeight = $totalWeightOld /* + $getDataSHFinish->sisa_hasil_berat_sh */;
                        $sackWeight = $getDataSHFinish->ketentuan_karung;
                        $deviationSackForNew = number_format(~~($totalWeight / $getDataSHFinish->ketentuan_karung), 2);
                        $totalFinal = number_format($totalWeight - $getDataSHFinish->ketentuan_karung * $deviationSackForNew, 2);
                        $reset = '';
                    } else {
                        $totalWeight = $totalWeightOld;
                        $sackWeight = null;
                        $totalFinal = 0;
                        $reset = View::make('components.production.share-line.sh.finish.reset', $dataReturnSHFinish);
                    }
                    $dataReturnSHFinish['total_weight'] = $totalWeight;
                    $dataReturnSHFinish['sack_weight'] = $sackWeight;
                    $dataReturnSHFinish['total_final'] = $totalFinal;
                    $number = View::make('components.production.share-line.sh.finish.number', $dataReturnSHFinish);
                    $product = View::make('components.production.share-line.sh.finish.product', $dataReturnSHFinish);
                    $label = View::make('components.production.share-line.sh.finish.label', $dataReturnSHFinish);
                    $remainingResult = View::make('components.production.share-line.sh.finish.remaining-result', $dataReturnSHFinish);
                    $sack = View::make('components.production.share-line.sh.finish.sack', $dataReturnSHFinish);
                    $result = View::make('components.production.share-line.sh.finish.result', $dataReturnSHFinish);
                    $printed = View::make('components.production.share-line.sh.finish.printed', $dataReturnSHFinish);
                    $save = View::make('components.production.share-line.sh.finish.save', $dataReturnSHFinish);
                    $copy = View::make('components.production.share-line.sh.finish.copy', $dataReturnSHFinish);
                    //if ($totalWeight >= $getDataSHFinish->ketentuan_karung) {
                    array_push($dataSHFinish, [
                        'number' => "$number",
                        'product' => "$product",
                        'label' => "$label",
                        'remaining_result' => "$remainingResult",
                        'sack' => "$sack",
                        'result' => "$result",
                        'printed' => "$printed",
                        'save' => "$save",
                        'reset' => "$reset",
                        'copy' => "$copy",
                        'code' => 1,
                    ]);
                }

                return json_encode($dataSHFinish);
            } else {
                return redirect()
                    ->back()
                    ->with('danger', 'Akses tidak diijinkan!');
            }
        } elseif ($this->role() == 'redirect') {
            return redirect()
                ->route('dashboard')
                ->with('warning', 'Anda tidak diperbolehkan masuk ke Produksi Harian!');
        } else {
            Auth::Logout();

            return redirect()
                ->route('auth-login')
                ->with('info', 'Akun Anda tidak diperbolehkan masuk kedalam sistem.');
        }
    }

    public function all_packing_sh(Request $request, $idp, $idl)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $tableSHFinish = DB::table('ultraviolets')
                    ->join('users as users1', 'users1.id', 'ultraviolets.created_by')
                    ->select('ultraviolets.*', 'users1.name')
                    ->where('ultraviolets.status_sorting', 1)
                    ->where('ultraviolets.status_final', 1)
                    //->where('ultraviolets.id_production',$idp)
                    ->where('ultraviolets.id_label', $idl)
                    ->whereIn('ultraviolets.status_ultraviolet', [92])
                    ->get();
                $tableSHFinishFromSHFinish = DB::table('ultraviolets')
                    ->join('users as users1', 'users1.id', 'ultraviolets.created_by')
                    ->select('ultraviolets.*', 'users1.name')
                    ->where('ultraviolets.status_sorting', 1)
                    ->where('ultraviolets.status_final', 1)
                    //->where('ultraviolets.id_production',$idp)
                    ->where('ultraviolets.id_label', $idl)
                    ->whereIn('ultraviolets.status_ultraviolet', [93])
                    ->whereNot('ultraviolets.total_berat', null)
                    ->whereNot('ultraviolets.sisa_hasil_berat', null)
                    ->whereNot('ultraviolets.sisa_hasil_berat_sh', null)
                    ->groupBy('ultraviolets.produk_bahan_baku')
                    ->get();
                $dataSHFinish = [];
                $dataSHFinish = array_fill_keys(array_keys($dataSHFinish), 0);
                $dataReturnSHFinish['tab_status'] = 'packing';
                foreach ($tableSHFinish as $key => $tableSHFinish) {
                    $dataReturnSHFinish['status'] = 'printed';
                    $dataReturnSHFinish['status_ultraviolet'] = $tableSHFinish->status;
                    $dataReturnSHFinish['id'] = $tableSHFinish->id;
                    $dataReturnSHFinish['produk_bahan_baku'] = $tableSHFinish->produk_bahan_baku;
                    $dataReturnSHFinish['ketentuan_karung'] = $tableSHFinish->ketentuan_karung;
                    $dataReturnSHFinish['hasil_bagi_karung'] = $tableSHFinish->hasil_bagi_karung;
                    $getDataSHFinish = DB::table('ultraviolets')
                        ->where('ultraviolets.no_bagian', '<', $tableSHFinish->no_bagian)
                        ->where('ultraviolets.produk_bahan_baku', $tableSHFinish->produk_bahan_baku)
                        ->where('ultraviolets.status_sorting', 1)
                        ->where('ultraviolets.status_final', 1)
                        //->where('ultraviolets.id_production',$idp)
                        ->where('ultraviolets.id_label', $idl)
                        ->where('ultraviolets.label_ultraviolet', $tableSHFinish->label_ultraviolet)
                        ->whereIn('ultraviolets.status_ultraviolet', [93])
                        ->whereNotIn('ultraviolets.status_ultraviolet', [94])
                        ->pluck('ultraviolets.hasil_bagi_karung')
                        ->sum();
                    if ($getDataSHFinish) {
                        $dataReturnSHFinish['hasil_bagi_karung_sebelumnya'] = $getDataSHFinish;
                    } else {
                        $dataReturnSHFinish['hasil_bagi_karung_sebelumnya'] = 0;
                    }
                    $dataReturnSHFinish['label_ultraviolet'] = $tableSHFinish->label_ultraviolet;
                    $dataReturnSHFinish['total_berat'] = $tableSHFinish->total_berat;
                    $dataReturnSHFinish['sisa_hasil_berat'] = $tableSHFinish->sisa_hasil_berat;
                    $dataReturnSHFinish['user'] = $tableSHFinish->name;
                    $dataReturnSHFinish['created_at'] = $tableSHFinish->created_at;
                    $number = View::make('components.production.share-line.sh.finish.number', $dataReturnSHFinish);
                    $product = View::make('components.production.share-line.sh.finish.product', $dataReturnSHFinish);
                    $label = View::make('components.production.share-line.sh.finish.label', $dataReturnSHFinish);
                    $remainingResult = View::make('components.production.share-line.sh.finish.remaining-result', $dataReturnSHFinish);
                    $sack = View::make('components.production.share-line.sh.finish.sack', $dataReturnSHFinish);
                    $result = View::make('components.production.share-line.sh.finish.result', $dataReturnSHFinish);
                    $printed = View::make('components.production.share-line.sh.finish.printed', $dataReturnSHFinish);
                    $save = View::make('components.production.share-line.sh.finish.save', $dataReturnSHFinish);
                    $getDataSHFinish = DB::table('ultraviolets')
                        ->where('ultraviolets.id', $tableSHFinish->id)
                        ->where('ultraviolets.produk_bahan_baku', $tableSHFinish->produk_bahan_baku)
                        ->where('ultraviolets.status_sorting', 1)
                        ->where('ultraviolets.status_final', 1)
                        //->where('ultraviolets.id_production',$idp)
                        ->where('ultraviolets.id_label', $idl)
                        ->whereIn('ultraviolets.status_ultraviolet', [92])
                        ->whereNotIn('ultraviolets.status_ultraviolet', [94])
                        ->pluck('ultraviolets.no_bagian')
                        ->first();
                    if ($getDataSHFinish == 1) {
                        $reset = View::make('components.production.share-line.sh.finish.reset', $dataReturnSHFinish);
                    } else {
                        $reset = '';
                    }
                    $copy = View::make('components.production.share-line.sh.finish.copy', $dataReturnSHFinish);
                    array_push($dataSHFinish, [
                        'number' => "$number",
                        'product' => "$product",
                        'label' => "$label",
                        'remaining_result' => "$remainingResult",
                        'sack' => "$sack",
                        'result' => "$result",
                        'printed' => "$printed",
                        'save' => "$save",
                        'reset' => "$reset",
                        'copy' => "$copy",
                        'code' => 1,
                    ]);
                }
                foreach ($tableSHFinishFromSHFinish as $key => $tableSHFinishFromSHFinish) {
                    $totalWeightOldest = DB::table('ultraviolets')
                        ->select('ultraviolets.*')
                        ->where('ultraviolets.status_sorting', 1)
                        ->where('ultraviolets.status_final', 1)
                        //->where('ultraviolets.id_production',$idp)
                        ->where('ultraviolets.id_label', $idl)
                        ->where('ultraviolets.produk_bahan_baku', $tableSHFinishFromSHFinish->produk_bahan_baku)
                        ->whereNotIn('ultraviolets.status_ultraviolet', [92, 93, 94, 96, 97, 98, 99])
                        ->whereNot('ultraviolets.berat_bruto_ultraviolet', 0)
                        ->whereNot('ultraviolets.berat_keranjang_ultraviolet', 0)
                        ->whereNot('ultraviolets.berat_netto_ultraviolet', 0)
                        ->whereNot('ultraviolets.susut_ultraviolet', null)
                        ->whereNot('ultraviolets.total_berat', null)
                        //->whereNot('ultraviolets.ketentuan_karung',null)
                        //->whereNot('ultraviolets.hasil_bagi_karung',null)
                        ->whereNot('ultraviolets.sisa_hasil_berat', null)
                        ->whereNot('ultraviolets.sisa_hasil_berat_sh', null)
                        ->pluck('ultraviolets.sisa_hasil_berat_sh')
                        ->sum();
                    $totalWeightOld = DB::table('ultraviolets')
                        ->select('ultraviolets.*')
                        ->where('ultraviolets.status_sorting', 1)
                        ->where('ultraviolets.status_final', 1)
                        //->where('ultraviolets.id_production',$idp)
                        ->where('ultraviolets.id_label', $idl)
                        ->where('ultraviolets.produk_bahan_baku', $tableSHFinishFromSHFinish->produk_bahan_baku)
                        ->whereIn('ultraviolets.status_ultraviolet', [93])
                        ->whereNot('ultraviolets.total_berat', null)
                        ->whereNot('ultraviolets.sisa_hasil_berat', null)
                        ->whereNot('ultraviolets.sisa_hasil_berat_sh', null)
                        ->pluck('ultraviolets.sisa_hasil_berat_sh')
                        ->sum();
                    $getDataUVFinishForSum = DB::table('ultraviolets')
                        ->select('ultraviolets.*')
                        ->where('ultraviolets.status_sorting', 1)
                        ->where('ultraviolets.status_final', 1)
                        //->where('ultraviolets.id_production',$idp)
                        ->where('ultraviolets.id_label', $idl)
                        ->where('ultraviolets.produk_bahan_baku', $tableSHFinishFromSHFinish->produk_bahan_baku)
                        ->whereNotIn('ultraviolets.status_ultraviolet', [92, 93, 94, 96, 97, 98, 99])
                        ->whereNot('ultraviolets.berat_bruto_ultraviolet', 0)
                        ->whereNot('ultraviolets.berat_keranjang_ultraviolet', 0)
                        ->whereNot('ultraviolets.berat_netto_ultraviolet', 0)
                        ->whereNot('ultraviolets.susut_ultraviolet', null)
                        ->whereNot('ultraviolets.total_berat', null)
                        //->whereNot('ultraviolets.ketentuan_karung',null)
                        //->whereNot('ultraviolets.hasil_bagi_karung',null)
                        ->whereNot('ultraviolets.sisa_hasil_berat', null)
                        ->whereNot('ultraviolets.sisa_hasil_berat_sh', null)
                        ->pluck('ultraviolets.sisa_hasil_berat_sh')
                        ->sum();
                    $getDataSHFinish = DB::table('ultraviolets')
                        ->where('ultraviolets.produk_bahan_baku', $tableSHFinishFromSHFinish->produk_bahan_baku)
                        ->where('ultraviolets.status_sorting', 1)
                        ->where('ultraviolets.status_final', 1)
                        //->where('ultraviolets.id_production',$idp)
                        ->where('ultraviolets.id_label', $idl)
                        ->whereIn('ultraviolets.status_ultraviolet', [92])
                        ->whereNotIn('ultraviolets.status_ultraviolet', [94])
                        ->select('ultraviolets.sisa_hasil_berat_sh', 'ultraviolets.ketentuan_karung')
                        ->first();
                    $dataReturnSHFinish['status'] = 'unprinted';
                    $dataReturnSHFinish['status_ultraviolet'] = $tableSHFinishFromSHFinish->status;
                    $dataReturnSHFinish['id'] = 0;
                    $dataReturnSHFinish['produk_bahan_baku'] = $tableSHFinishFromSHFinish->produk_bahan_baku;
                    $dataReturnSHFinish['label_ultraviolet'] = '';
                    $dataReturnSHFinish['user'] = $tableSHFinishFromSHFinish->name;
                    $dataReturnSHFinish['created_at'] = $tableSHFinishFromSHFinish->created_at;
                    if ($getDataSHFinish) {
                        $totalWeight = $totalWeightOldest + $totalWeightOld + $getDataUVFinishForSum + $getDataSHFinish->sisa_hasil_berat_sh;
                        $sackWeight = $getDataSHFinish->ketentuan_karung;
                        $deviationSackForNew = number_format(~~($totalWeight / $getDataSHFinish->ketentuan_karung), 2);
                        $totalFinal = number_format($totalWeight - $getDataSHFinish->ketentuan_karung * $deviationSackForNew, 2);
                        $reset = '';
                    } else {
                        $totalWeight = $totalWeightOld + $getDataUVFinishForSum;
                        $sackWeight = null;
                        $totalFinal = 0;
                        $reset = View::make('components.production.share-line.sh.finish.reset', $dataReturnSHFinish);
                    }
                    $dataReturnSHFinish['total_weight'] = $totalWeight;
                    $dataReturnSHFinish['sack_weight'] = $sackWeight;
                    $dataReturnSHFinish['total_final'] = $totalFinal;
                    $number = View::make('components.production.share-line.sh.finish.number', $dataReturnSHFinish);
                    $product = View::make('components.production.share-line.sh.finish.product', $dataReturnSHFinish);
                    $label = View::make('components.production.share-line.sh.finish.label', $dataReturnSHFinish);
                    $remainingResult = View::make('components.production.share-line.sh.finish.remaining-result', $dataReturnSHFinish);
                    $sack = View::make('components.production.share-line.sh.finish.sack', $dataReturnSHFinish);
                    $result = View::make('components.production.share-line.sh.finish.result', $dataReturnSHFinish);
                    $printed = View::make('components.production.share-line.sh.finish.printed', $dataReturnSHFinish);
                    $save = View::make('components.production.share-line.sh.finish.save', $dataReturnSHFinish);
                    $copy = View::make('components.production.share-line.sh.finish.copy', $dataReturnSHFinish);
                    array_push($dataSHFinish, [
                        'number' => "$number",
                        'product' => "$product",
                        'label' => "$label",
                        'remaining_result' => "$remainingResult",
                        'sack' => "$sack",
                        'result' => "$result",
                        'printed' => "$printed",
                        'save' => "$save",
                        'reset' => "$reset",
                        'copy' => "$copy",
                        'code' => 1,
                    ]);
                }

                return json_encode($dataSHFinish);
            } else {
                return redirect()
                    ->back()
                    ->with('danger', 'Akses tidak diijinkan!');
            }
        } elseif ($this->role() == 'redirect') {
            return redirect()
                ->route('dashboard')
                ->with('warning', 'Anda tidak diperbolehkan masuk ke Produksi Harian!');
        } else {
            Auth::Logout();

            return redirect()
                ->route('auth-login')
                ->with('info', 'Akun Anda tidak diperbolehkan masuk kedalam sistem.');
        }
    }

    public function all_sorting_cutting_sh(Request $request, $idp, $idl)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $tableSHSortingCutting = DB::table('ultraviolets')
                    ->join('users as users1', 'users1.id', 'ultraviolets.created_by')
                    ->select('ultraviolets.*', 'users1.name')
                    ->where('ultraviolets.status_sorting', 0)
                    ->where('ultraviolets.status_final', 1)
                    //->where('ultraviolets.id_production',$idp)
                    ->where('ultraviolets.id_label', $idl)
                    ->whereIn('ultraviolets.status_ultraviolet', [93])
                    ->get();
                $tableSHSortingCuttingFromUV = DB::table('ultraviolets')
                    ->join('users as users1', 'users1.id', 'ultraviolets.created_by')
                    ->select('ultraviolets.*', 'users1.name')
                    ->where('ultraviolets.status_sorting', 0)
                    ->where('ultraviolets.status_final', 1)
                    //->where('ultraviolets.id_production',$idp)
                    ->where('ultraviolets.id_label', $idl)
                    ->whereNotIn('ultraviolets.status_ultraviolet', [92, 93, 94, 96, 97, 98, 99])
                    ->whereNot('ultraviolets.sisa_hasil_berat', null)
                    ->whereNot('ultraviolets.sisa_hasil_berat_sh', null)
                    ->groupBy('ultraviolets.produk_bahan_baku')
                    ->get();
                $dataSHSortingCutting = [];
                $dataSHSortingCutting = array_fill_keys(array_keys($dataSHSortingCutting), 0);
                $dataReturnSHSortingCutting['tab_status'] = 'reject';
                foreach ($tableSHSortingCutting as $key => $tableSHSortingCutting) {
                    $totalWeight = DB::table('ultraviolets')
                        ->select('ultraviolets.*')
                        ->where('ultraviolets.status_sorting', 0)
                        ->where('ultraviolets.status_final', 0)
                        //->where('ultraviolets.id_production',$idp)
                        ->where('ultraviolets.id_label', $idl)
                        ->where('ultraviolets.produk_bahan_baku', $tableSHSortingCutting->produk_bahan_baku)
                        ->whereNotIn('ultraviolets.status_ultraviolet', [92, 93, 94, 96, 97, 98, 99])
                        ->whereNot('ultraviolets.sisa_hasil_berat', null)
                        ->whereNot('ultraviolets.sisa_hasil_berat_sh', null)
                        ->pluck('ultraviolets.sisa_hasil_berat_sh')
                        ->sum();
                    $dataReturnSHSortingCutting['status'] = 'printed';
                    $dataReturnSHSortingCutting['id'] = $tableSHSortingCutting->id;
                    $dataReturnSHSortingCutting['produk_bahan_baku'] = $tableSHSortingCutting->produk_bahan_baku;
                    $dataReturnSHSortingCutting['label_ultraviolet'] = $tableSHSortingCutting->label_ultraviolet;
                    $dataReturnSHSortingCutting['no_bagian'] = $tableSHSortingCutting->no_bagian;
                    $dataReturnSHSortingCutting['total_berat'] = $tableSHSortingCutting->sisa_hasil_berat;
                    $dataReturnSHSortingCutting['total_weight'] = $totalWeight;
                    $dataReturnSHSortingCutting['user'] = $tableSHSortingCutting->name;
                    $dataReturnSHSortingCutting['created_at'] = $tableSHSortingCutting->created_at;
                    $number = View::make('components.production.share-line.sh.sorting-cutting.number', $dataReturnSHSortingCutting);
                    $product = View::make('components.production.share-line.sh.sorting-cutting.product', $dataReturnSHSortingCutting);
                    $label = View::make('components.production.share-line.sh.sorting-cutting.label', $dataReturnSHSortingCutting);
                    $remainingResult = View::make('components.production.share-line.sh.sorting-cutting.remaining-result', $dataReturnSHSortingCutting);
                    //$sack = View::make('components.production.share-line.sh.sorting-cutting.sack', $dataReturnSHSortingCutting);
                    //$result = View::make('components.production.share-line.sh.sorting-cutting.result', $dataReturnSHSortingCutting);
                    $printed = View::make('components.production.share-line.sh.sorting-cutting.printed', $dataReturnSHSortingCutting);
                    $save = View::make('components.production.share-line.sh.sorting-cutting.save', $dataReturnSHSortingCutting);
                    $reset = View::make('components.production.share-line.sh.sorting-cutting.reset', $dataReturnSHSortingCutting);
                    $copy = View::make('components.production.share-line.sh.sorting-cutting.copy', $dataReturnSHSortingCutting);
                    array_push($dataSHSortingCutting, [
                        'number' => "$number",
                        'product' => "$product",
                        'label' => "$label",
                        'remaining_result' => "$remainingResult",
                        //'sack'=>"$sack",
                        //'result'=>"$result",
                        'printed' => "$printed",
                        'save' => "$save",
                        'reset' => "$reset",
                        'copy' => "$copy",
                        'code' => 1,
                    ]);
                }
                foreach ($tableSHSortingCuttingFromUV as $key => $tableSHSortingCuttingFromUV) {
                    $totalWeight = DB::table('ultraviolets')
                        ->select('ultraviolets.*')
                        ->where('ultraviolets.status_sorting', 0)
                        ->where('ultraviolets.status_final', 1)
                        //->where('ultraviolets.id_production',$idp)
                        ->where('ultraviolets.id_label', $idl)
                        ->where('ultraviolets.produk_bahan_baku', $tableSHSortingCuttingFromUV->produk_bahan_baku)
                        ->whereNotIn('ultraviolets.status_ultraviolet', [92, 93, 94, 96, 97, 98, 99])
                        ->whereNot('ultraviolets.sisa_hasil_berat', null)
                        ->whereNot('ultraviolets.sisa_hasil_berat_sh', null)
                        ->pluck('ultraviolets.sisa_hasil_berat_sh')
                        ->sum();
                    $dataReturnSHSortingCutting['status'] = 'unprinted';
                    $dataReturnSHSortingCutting['id'] = 0;
                    $dataReturnSHSortingCutting['produk_bahan_baku'] = $tableSHSortingCuttingFromUV->produk_bahan_baku;
                    $dataReturnSHSortingCutting['label_ultraviolet'] = '';
                    $dataReturnSHSortingCutting['no_bagian'] = '';
                    $dataReturnSHSortingCutting['total_weight'] = $totalWeight;
                    //$dataReturnSHSortingCutting['total_final'] = 0;
                    $dataReturnSHSortingCutting['user'] = $tableSHSortingCuttingFromUV->name;
                    $dataReturnSHSortingCutting['created_at'] = $tableSHSortingCuttingFromUV->created_at;
                    $number = View::make('components.production.share-line.sh.sorting-cutting.number', $dataReturnSHSortingCutting);
                    $product = View::make('components.production.share-line.sh.sorting-cutting.product', $dataReturnSHSortingCutting);
                    $label = View::make('components.production.share-line.sh.sorting-cutting.label', $dataReturnSHSortingCutting);
                    $remainingResult = View::make('components.production.share-line.sh.sorting-cutting.remaining-result', $dataReturnSHSortingCutting);
                    //$sack = View::make('components.production.share-line.sh.sorting-cutting.sack', $dataReturnSHSortingCutting);
                    //$result = View::make('components.production.share-line.sh.sorting-cutting.result', $dataReturnSHSortingCutting);
                    $printed = View::make('components.production.share-line.sh.sorting-cutting.printed', $dataReturnSHSortingCutting);
                    $save = View::make('components.production.share-line.sh.sorting-cutting.save', $dataReturnSHSortingCutting);
                    $reset = View::make('components.production.share-line.sh.sorting-cutting.reset', $dataReturnSHSortingCutting);
                    $copy = View::make('components.production.share-line.sh.sorting-cutting.copy', $dataReturnSHSortingCutting);
                    array_push($dataSHSortingCutting, [
                        'number' => "$number",
                        'product' => "$product",
                        'label' => "$label",
                        'remaining_result' => "$remainingResult",
                        //'sack'=>"$sack",
                        //'result'=>"$result",
                        'printed' => "$printed",
                        'save' => "$save",
                        'reset' => "$reset",
                        'copy' => "$copy",
                        'code' => 1,
                    ]);
                }

                return json_encode($dataSHSortingCutting);
            } else {
                return redirect()
                    ->back()
                    ->with('danger', 'Akses tidak diijinkan!');
            }
        } elseif ($this->role() == 'redirect') {
            return redirect()
                ->route('dashboard')
                ->with('warning', 'Anda tidak diperbolehkan masuk ke Produksi Harian!');
        } else {
            Auth::Logout();

            return redirect()
                ->route('auth-login')
                ->with('info', 'Akun Anda tidak diperbolehkan masuk kedalam sistem.');
        }
    }

    public function all_reject_sh(Request $request, $idp, $idl)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $tableSHReject = DB::table('ultraviolets')
                    ->join('users as users1', 'users1.id', 'ultraviolets.created_by')
                    ->select('ultraviolets.*', 'users1.name')
                    ->where('ultraviolets.status_sorting', 0)
                    ->where('ultraviolets.status_final', 0)
                    //->where('ultraviolets.id_production',$idp)
                    ->where('ultraviolets.id_label', $idl)
                    ->whereIn('ultraviolets.status_ultraviolet', [93])
                    ->get();
                $tableSHRejectFromUV = DB::table('ultraviolets')
                    ->join('users as users1', 'users1.id', 'ultraviolets.created_by')
                    ->select('ultraviolets.*', 'users1.name')
                    ->where('ultraviolets.status_sorting', 0)
                    ->where('ultraviolets.status_final', 0)
                    //->where('ultraviolets.id_production',$idp)
                    ->where('ultraviolets.id_label', $idl)
                    ->whereNotIn('ultraviolets.status_ultraviolet', [92, 93, 94, 96, 97, 98, 99])
                    ->whereNot('ultraviolets.sisa_hasil_berat', null)
                    ->whereNot('ultraviolets.sisa_hasil_berat_sh', null)
                    ->groupBy('ultraviolets.produk_bahan_baku')
                    ->get();
                $dataSHReject = [];
                $dataSHReject = array_fill_keys(array_keys($dataSHReject), 0);
                $dataReturnSHReject['tab_status'] = 'reject';
                foreach ($tableSHReject as $key => $tableSHReject) {
                    $totalWeight = DB::table('ultraviolets')
                        ->select('ultraviolets.*')
                        ->where('ultraviolets.status_sorting', 0)
                        ->where('ultraviolets.status_final', 0)
                        //->where('ultraviolets.id_production',$idp)
                        ->where('ultraviolets.id_label', $idl)
                        ->where('ultraviolets.produk_bahan_baku', $tableSHReject->produk_bahan_baku)
                        ->whereNotIn('ultraviolets.status_ultraviolet', [92, 93, 94, 96, 97, 98, 99])
                        ->whereNot('ultraviolets.sisa_hasil_berat', null)
                        ->whereNot('ultraviolets.sisa_hasil_berat_sh', null)
                        ->pluck('ultraviolets.sisa_hasil_berat_sh')
                        ->sum();
                    $dataReturnSHReject['status'] = 'printed';
                    $dataReturnSHReject['id'] = $tableSHReject->id;
                    $dataReturnSHReject['produk_bahan_baku'] = $tableSHReject->produk_bahan_baku;
                    $dataReturnSHReject['label_ultraviolet'] = $tableSHReject->label_ultraviolet;
                    $dataReturnSHReject['no_bagian'] = $tableSHReject->no_bagian;
                    $dataReturnSHReject['total_berat'] = $tableSHReject->sisa_hasil_berat;
                    $dataReturnSHReject['total_weight'] = $totalWeight;
                    $dataReturnSHReject['user'] = $tableSHReject->name;
                    $dataReturnSHReject['created_at'] = $tableSHReject->created_at;
                    $number = View::make('components.production.share-line.sh.reject.number', $dataReturnSHReject);
                    $product = View::make('components.production.share-line.sh.reject.product', $dataReturnSHReject);
                    $label = View::make('components.production.share-line.sh.reject.label', $dataReturnSHReject);
                    $remainingResult = View::make('components.production.share-line.sh.reject.remaining-result', $dataReturnSHReject);
                    //$sack = View::make('components.production.share-line.sh.reject.sack', $dataReturnSHReject);
                    //$result = View::make('components.production.share-line.sh.reject.result', $dataReturnSHReject);
                    $printed = View::make('components.production.share-line.sh.reject.printed', $dataReturnSHReject);
                    $save = View::make('components.production.share-line.sh.reject.save', $dataReturnSHReject);
                    $reset = View::make('components.production.share-line.sh.reject.reset', $dataReturnSHReject);
                    $copy = View::make('components.production.share-line.sh.reject.copy', $dataReturnSHReject);
                    array_push($dataSHReject, [
                        'number' => "$number",
                        'product' => "$product",
                        'label' => "$label",
                        'remaining_result' => "$remainingResult",
                        //'sack'=>"$sack",
                        //'result'=>"$result",
                        'printed' => "$printed",
                        'save' => "$save",
                        'reset' => "$reset",
                        'copy' => "$copy",
                        'code' => 1,
                    ]);
                }
                foreach ($tableSHRejectFromUV as $key => $tableSHRejectFromUV) {
                    $totalWeight = DB::table('ultraviolets')
                        ->select('ultraviolets.*')
                        ->where('ultraviolets.status_sorting', 0)
                        ->where('ultraviolets.status_final', 0)
                        //->where('ultraviolets.id_production',$idp)
                        ->where('ultraviolets.id_label', $idl)
                        ->where('ultraviolets.produk_bahan_baku', $tableSHRejectFromUV->produk_bahan_baku)
                        ->whereNotIn('ultraviolets.status_ultraviolet', [92, 93, 94, 96, 97, 98, 99])
                        ->whereNot('ultraviolets.sisa_hasil_berat', null)
                        ->whereNot('ultraviolets.sisa_hasil_berat_sh', null)
                        ->pluck('ultraviolets.sisa_hasil_berat_sh')
                        ->sum();
                    $dataReturnSHReject['status'] = 'unprinted';
                    $dataReturnSHReject['id'] = 0;
                    $dataReturnSHReject['produk_bahan_baku'] = $tableSHRejectFromUV->produk_bahan_baku;
                    $dataReturnSHReject['label_ultraviolet'] = '';
                    $dataReturnSHReject['no_bagian'] = '';
                    $dataReturnSHReject['total_weight'] = $totalWeight;
                    //$dataReturnSHReject['total_final'] = 0;
                    $dataReturnSHReject['user'] = $tableSHRejectFromUV->name;
                    $dataReturnSHReject['created_at'] = $tableSHRejectFromUV->created_at;
                    $number = View::make('components.production.share-line.sh.reject.number', $dataReturnSHReject);
                    $product = View::make('components.production.share-line.sh.reject.product', $dataReturnSHReject);
                    $label = View::make('components.production.share-line.sh.reject.label', $dataReturnSHReject);
                    $remainingResult = View::make('components.production.share-line.sh.reject.remaining-result', $dataReturnSHReject);
                    //$sack = View::make('components.production.share-line.sh.reject.sack', $dataReturnSHReject);
                    //$result = View::make('components.production.share-line.sh.reject.result', $dataReturnSHReject);
                    $printed = View::make('components.production.share-line.sh.reject.printed', $dataReturnSHReject);
                    $save = View::make('components.production.share-line.sh.reject.save', $dataReturnSHReject);
                    $reset = View::make('components.production.share-line.sh.reject.reset', $dataReturnSHReject);
                    $copy = View::make('components.production.share-line.sh.reject.copy', $dataReturnSHReject);
                    array_push($dataSHReject, [
                        'number' => "$number",
                        'product' => "$product",
                        'label' => "$label",
                        'remaining_result' => "$remainingResult",
                        //'sack'=>"$sack",
                        //'result'=>"$result",
                        'printed' => "$printed",
                        'save' => "$save",
                        'reset' => "$reset",
                        'copy' => "$copy",
                        'code' => 1,
                    ]);
                }

                return json_encode($dataSHReject);
            } else {
                return redirect()
                    ->back()
                    ->with('danger', 'Akses tidak diijinkan!');
            }
        } elseif ($this->role() == 'redirect') {
            return redirect()
                ->route('dashboard')
                ->with('warning', 'Anda tidak diperbolehkan masuk ke Produksi Harian!');
        } else {
            Auth::Logout();

            return redirect()
                ->route('auth-login')
                ->with('info', 'Akun Anda tidak diperbolehkan masuk kedalam sistem.');
        }
    }

    public function add_finish_sh(Request $request, $idp, $idl)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $product = $request['product'];
                $sackWeightBeforeDev = $request['sack'];
                $sack = number_format($sackWeightBeforeDev, 2);
                $weightBeforeDev = $request['weight'];
                $weight = number_format($weightBeforeDev, 2);
                $remainingBeforeDev = $request['remaining'];
                $remaining = number_format($remainingBeforeDev, 2);
                $status = $request['status'];
                $newDate = date('dmy', strtotime(Carbon::now()));
                if ($status == 'packing') {
                    $statusUV = 92;
                    $getDataUVFinishFromSH = DB::table('ultraviolets')
                        ->where('ultraviolets.status_sorting', 1)
                        ->where('ultraviolets.status_final', 1)
                        //->where('ultraviolets.id_production',$idp)
                        ->where('ultraviolets.id_label', $idl)
                        ->where('ultraviolets.produk_bahan_baku', $product)
                        ->whereIn('ultraviolets.status_ultraviolet', [93])
                        ->whereNot('ultraviolets.total_berat', null)
                        ->whereNot('ultraviolets.sisa_hasil_berat', null)
                        ->whereNot('ultraviolets.sisa_hasil_berat_sh', null)
                        ->whereNot('ultraviolets.ketentuan_karung', 0)
                        ->whereNot('ultraviolets.ketentuan_karung', null)
                        ->select('ultraviolets.*')
                        ->first();
                    $getSumDataSHFinishBeforeFromUV = DB::table('ultraviolets')
                        ->where('ultraviolets.status_sorting', 1)
                        ->where('ultraviolets.status_final', 1)
                        //->where('ultraviolets.id_production',$idp)
                        ->where('ultraviolets.id_label', $idl)
                        ->where('ultraviolets.produk_bahan_baku', $product)
                        ->whereIn('ultraviolets.status_ultraviolet', [93])
                        ->whereNot('ultraviolets.total_berat', null)
                        ->whereNot('ultraviolets.sisa_hasil_berat', null)
                        ->whereNot('ultraviolets.sisa_hasil_berat_sh', null)
                        ->pluck('ultraviolets.sisa_hasil_berat_sh')
                        ->sum();
                    if ($getDataUVFinishFromSH) {
                        $pluckShareLine = 'P';
                        $setCodeIO = 'i';
                        $pluckShift = '1';
                        $replaceLabel = str_replace(['/'], '.', $getDataUVFinishFromSH->label_ultraviolet);
                        $explodedLabel = explode('.', $replaceLabel);
                        $labelUltravioletSH = $explodedLabel[0] . '.' . $explodedLabel[1] . '.' . $explodedLabel[2] . '.' . $explodedLabel[3] . '/' . $newDate . '/' . $pluckShareLine;
                        $labelUltravioletBarcodeSH = $explodedLabel[0] . $explodedLabel[1] . $explodedLabel[2] . $explodedLabel[3] . $newDate . $pluckShareLine;
                        $labelSampleBarcodeSH = $explodedLabel[0] . $explodedLabel[1] . $explodedLabel[2] . $explodedLabel[3];
                    }
                } elseif ($status == 'finish') {
                    $statusUV = 93;
                    $getDataUVFinish = DB::table('ultraviolets')
                        ->where('ultraviolets.status_sorting', 1)
                        ->where('ultraviolets.status_final', 1)
                        //->where('ultraviolets.id_production',$idp)
                        ->where('ultraviolets.id_label', $idl)
                        ->where('ultraviolets.produk_bahan_baku', $product)
                        ->whereNotIn('ultraviolets.status_ultraviolet', [92, 93, 94, 96, 97, 98, 99])
                        ->whereNot('ultraviolets.berat_bruto_ultraviolet', 0)
                        ->whereNot('ultraviolets.berat_keranjang_ultraviolet', 0)
                        ->whereNot('ultraviolets.berat_netto_ultraviolet', 0)
                        ->whereNot('ultraviolets.sisa_hasil_berat_sh', null)
                        ->whereNot('ultraviolets.ketentuan_karung', 0)
                        ->whereNot('ultraviolets.ketentuan_karung', null)
                        ->select('ultraviolets.*')
                        ->first();
                    $getSumDataSHFinishBeforeFromUV = DB::table('ultraviolets')
                        ->where('ultraviolets.status_sorting', 1)
                        ->where('ultraviolets.status_final', 1)
                        //->where('ultraviolets.id_production',$idp)
                        ->where('ultraviolets.id_label', $idl)
                        ->where('ultraviolets.produk_bahan_baku', $product)
                        ->whereNotIn('ultraviolets.status_ultraviolet', [92, 93, 94, 96, 97, 98, 99])
                        ->whereNot('ultraviolets.berat_bruto_ultraviolet', 0)
                        ->whereNot('ultraviolets.berat_keranjang_ultraviolet', 0)
                        ->whereNot('ultraviolets.berat_netto_ultraviolet', 0)
                        ->whereNot('ultraviolets.sisa_hasil_berat', null)
                        ->whereNot('ultraviolets.sisa_hasil_berat_sh', null)
                        ->pluck('ultraviolets.sisa_hasil_berat_sh')
                        ->sum();
                    if ($getDataUVFinish) {
                        $pluckShareLine = 'GB';
                        $setCodeIO = 'i';
                        $pluckShift = '1';
                        $replaceLabel = str_replace(['/'], '.', $getDataUVFinish->label_ultraviolet);
                        $explodedLabel = explode('.', $replaceLabel);
                        $labelUltravioletSH = $explodedLabel[0] . '.' . $explodedLabel[1] . '.' . $explodedLabel[2] . '.' . $explodedLabel[3] . '/' . $newDate . '/' . $pluckShareLine;
                        $labelUltravioletBarcodeSH = $explodedLabel[0] . $explodedLabel[1] . $explodedLabel[2] . $explodedLabel[3] . $newDate . $pluckShareLine;
                        $labelSampleBarcodeSH = $explodedLabel[0] . $explodedLabel[1] . $explodedLabel[2] . $explodedLabel[3];
                    }
                }
                $checkDataSHFinish = DB::table('ultraviolets')
                    ->select('ultraviolets.*')
                    ->where('ultraviolets.status_sorting', 1)
                    ->where('ultraviolets.status_final', 1)
                    //->where('ultraviolets.id_production',$idp)
                    ->where('ultraviolets.id_label', $idl)
                    ->whereIn('ultraviolets.status_ultraviolet', [$statusUV])
                    ->where('ultraviolets.produk_bahan_baku', $product)
                    ->first();
                $getNumberSH = DB::table('ultraviolets')
                    ->where('ultraviolets.status_sorting', 1)
                    ->where('ultraviolets.status_final', 1)
                    //->where('ultraviolets.id_production',$idp)
                    ->where('ultraviolets.id_label', $idl)
                    ->where('ultraviolets.produk_bahan_baku', $product)
                    ->whereIn('ultraviolets.status_ultraviolet', [$statusUV])
                    ->latest('ultraviolets.created_at')
                    ->pluck('ultraviolets.no_bagian')
                    ->first();
                $getSumDataSHFinishBefore = $weight;
                if (!$checkDataSHFinish) {
                    $deviationSack = number_format(~~($getSumDataSHFinishBefore / $sack), 2);
                    $finalSumDeviationSack = number_format($getSumDataSHFinishBefore - $sack * $deviationSack, 2);
                    if ($finalSumDeviationSack == $sack) {
                        $deviationSackForNew = number_format($getSumDataSHFinishBefore / $sack, 2);
                        $finalSumDeviationSackForNew = 0;
                    } else {
                        $deviationSackForNew = $deviationSack;
                        $finalSumDeviationSackForNew = $finalSumDeviationSack;
                    }
                    $addDataSHFinish = DB::table('ultraviolets')->insert([
                        'id_production' => $idp,
                        'id_label' => $idl,
                        'no_bagian' => $getNumberSH + 1,
                        'produk_bahan_baku' => $product,
                        'berat_bruto_ultraviolet' => 0,
                        'berat_keranjang_ultraviolet' => 0,
                        'berat_netto_ultraviolet' => 0,
                        'susut_ultraviolet' => 0,
                        'status_sorting' => 1,
                        'status_final' => 1,
                        'total_berat' => $getSumDataSHFinishBefore,
                        'ketentuan_karung' => $sack,
                        'hasil_bagi_karung' => $deviationSackForNew,
                        'sisa_hasil_berat' => $finalSumDeviationSackForNew,
                        'sisa_hasil_berat_sh' => $finalSumDeviationSackForNew,
                        'status_ultraviolet' => $statusUV,
                        'label_ultraviolet' => $labelUltravioletSH,
                        'label_ultraviolet_barcode' => $labelUltravioletBarcodeSH,
                        'label_sample' => $labelSampleBarcodeSH,
                        'status' => 0,
                        'status_sample' => 0,
                        'created_by' => Auth::user()->id,
                        'created_at' => Carbon::now(),
                        'updated_by' => Auth::user()->id,
                        'updated_at' => Carbon::now(),
                    ]);
                    if ($addDataSHFinish) {
                        if ($statusUV == 93) {
                            $updateRemainingSHForUV = DB::table('ultraviolets')
                                ->where('ultraviolets.produk_bahan_baku', $product)
                                ->where('ultraviolets.status_sorting', 1)
                                ->where('ultraviolets.status_final', 1)
                                //->where('ultraviolets.id_production',$idp)
                                ->where('ultraviolets.id_label', $idl)
                                ->whereNotIn('ultraviolets.status_ultraviolet', [92, 93, 94, 96, 97, 98, 99])
                                ->whereNot('ultraviolets.total_berat', null)
                                ->whereNot('ultraviolets.sisa_hasil_berat', null)
                                ->whereNot('ultraviolets.sisa_hasil_berat_sh', null)
                                ->update([
                                    'sisa_hasil_berat_sh' => null,
                                    'updated_by' => Auth::user()->id,
                                    'updated_at' => Carbon::now(),
                                ]);
                        } else {
                            $updateRemainingSHForUV = DB::table('ultraviolets')
                                ->where('ultraviolets.produk_bahan_baku', $product)
                                ->where('ultraviolets.status_sorting', 1)
                                ->where('ultraviolets.status_final', 1)
                                //->where('ultraviolets.id_production',$idp)
                                ->where('ultraviolets.id_label', $idl)
                                ->whereIn('ultraviolets.status_ultraviolet', [93])
                                ->whereNot('ultraviolets.total_berat', null)
                                ->whereNot('ultraviolets.sisa_hasil_berat', null)
                                ->whereNot('ultraviolets.sisa_hasil_berat_sh', null)
                                ->update([
                                    'sisa_hasil_berat_sh' => null,
                                    'updated_by' => Auth::user()->id,
                                    'updated_at' => Carbon::now(),
                                ]);
                        }
                        $historySHUV = DB::table('histories')->insert([
                            'name_history' => 'Add Remaining of UV',
                            'content_history' => 'Tambah Sisa Hasil ' . $product . ' dari UV.',
                            'alert_history' => 'success',
                            'action_history' => 'plus',
                            'status' => 1,
                            'created_by' => Auth::user()->id,
                            'created_at' => Carbon::now(),
                            'updated_by' => Auth::user()->id,
                            'updated_at' => Carbon::now(),
                        ]);

                        return json_encode(['code' => 1, 'message' => 'Tambah UV Sisa Hasil Berhasil. Produk UV: ' . $product]);
                    } else {
                        return json_encode(['code' => 0, 'message' => 'Tambah UV Sisa Hasil Gagal. Produk UV: ' . $product]);
                    }
                } else {
                    $getDataSHFinish = DB::table('ultraviolets')
                        ->where('ultraviolets.produk_bahan_baku', $product)
                        ->where('ultraviolets.status_sorting', 1)
                        ->where('ultraviolets.status_final', 1)
                        //->where('ultraviolets.id_production',$idp)
                        ->where('ultraviolets.id_label', $idl)
                        ->whereIn('ultraviolets.status_ultraviolet', [$statusUV])
                        ->whereNotIn('ultraviolets.status_ultraviolet', [94])
                        ->select('ultraviolets.no_bagian', 'ultraviolets.ketentuan_karung', 'ultraviolets.total_berat', 'ultraviolets.label_ultraviolet', 'ultraviolets.label_ultraviolet_barcode', 'ultraviolets.label_sample')
                        ->first();
                    $pluckDate = DB::table('share_lines')
                        //->where('share_lines.id',$id)
                        ->where('share_lines.id_production', $idp)
                        ->where('share_lines.id_label', $idl)
                        ->pluck('share_lines.created_at')
                        ->first();
                    $replaceLabel = str_replace(['/'], '.', $getDataSHFinish->label_ultraviolet);
                    $explodedLabel = explode('.', $replaceLabel);
                    $labelUltravioletSHNew = $explodedLabel[0] . '.' . $explodedLabel[1] . '.' . $explodedLabel[2] . '.' . $explodedLabel[3] . '/' . $newDate . '/' . $explodedLabel[5];
                    $labelUltravioletBarcodeSHNew = $explodedLabel[0] . $explodedLabel[1] . $explodedLabel[2] . $explodedLabel[3] . $newDate . $explodedLabel[5];
                    $labelSampleBarcodeSHNew = $explodedLabel[0] . $explodedLabel[1] . $explodedLabel[2] . $explodedLabel[3];
                    $sumDataSHForNew = $getSumDataSHFinishBefore /* + $getDataSHFinish->total_berat */;
                    $deviationSack = number_format(~~($sumDataSHForNew / $getDataSHFinish->ketentuan_karung), 2);
                    $finalSumDeviationSack = number_format($sumDataSHForNew - $getDataSHFinish->ketentuan_karung * $deviationSack, 2);
                    if ($finalSumDeviationSack == number_format($getDataSHFinish->ketentuan_karung, 2)) {
                        $deviationSackForNew = number_format($sumDataSHForNew / $getDataSHFinish->ketentuan_karung, 2);
                        $finalSumDeviationSackForNew = 0;
                    } else {
                        $deviationSackForNew = $deviationSack;
                        $finalSumDeviationSackForNew = $finalSumDeviationSack;
                    }
                    if ($getDataSHFinish) {
                        $addNewDataSHFinish = DB::table('ultraviolets')->insertGetId([
                            'id_production' => $idp,
                            'id_label' => $idl,
                            'no_bagian' => $getNumberSH + 1,
                            'produk_bahan_baku' => $product,
                            'berat_bruto_ultraviolet' => 0,
                            'berat_keranjang_ultraviolet' => 0,
                            'berat_netto_ultraviolet' => 0,
                            'susut_ultraviolet' => 0,
                            'status_sorting' => 1,
                            'status_final' => 1,
                            'total_berat' => $sumDataSHForNew,
                            'ketentuan_karung' => $getDataSHFinish->ketentuan_karung,
                            'hasil_bagi_karung' => $deviationSackForNew,
                            'sisa_hasil_berat' => $finalSumDeviationSackForNew,
                            'sisa_hasil_berat_sh' => $finalSumDeviationSackForNew,
                            'status_ultraviolet' => $statusUV,
                            'label_ultraviolet' => $labelUltravioletSHNew,
                            'label_ultraviolet_barcode' => $labelUltravioletBarcodeSHNew,
                            'label_sample' => $labelSampleBarcodeSHNew,
                            'status' => 0,
                            'status_sample' => 0,
                            'created_by' => Auth::user()->id,
                            'created_at' => Carbon::now(),
                            'updated_by' => Auth::user()->id,
                            'updated_at' => Carbon::now(),
                        ]);
                        if ($addNewDataSHFinish) {
                            if ($statusUV == 93) {
                                $updateRemainingSHForUV = DB::table('ultraviolets')
                                    ->where('ultraviolets.produk_bahan_baku', $product)
                                    ->where('ultraviolets.status_sorting', 1)
                                    ->where('ultraviolets.status_final', 1)
                                    //->where('ultraviolets.id_production',$idp)
                                    ->where('ultraviolets.id_label', $idl)
                                    ->whereNotIn('ultraviolets.status_ultraviolet', [92, 93, 94, 96, 97, 98, 99])
                                    ->whereNot('ultraviolets.total_berat', null)
                                    ->whereNot('ultraviolets.sisa_hasil_berat', null)
                                    ->whereNot('ultraviolets.sisa_hasil_berat_sh', null)
                                    ->update([
                                        'sisa_hasil_berat_sh' => null,
                                        'updated_by' => Auth::user()->id,
                                        'updated_at' => Carbon::now(),
                                    ]);
                            } else {
                                $updateRemainingSHForUV = DB::table('ultraviolets')
                                    ->where('ultraviolets.produk_bahan_baku', $product)
                                    ->where('ultraviolets.status_sorting', 1)
                                    ->where('ultraviolets.status_final', 1)
                                    //->where('ultraviolets.id_production',$idp)
                                    ->where('ultraviolets.id_label', $idl)
                                    ->whereIn('ultraviolets.status_ultraviolet', [93])
                                    ->whereNot('ultraviolets.total_berat', null)
                                    ->whereNot('ultraviolets.sisa_hasil_berat', null)
                                    ->whereNot('ultraviolets.sisa_hasil_berat_sh', null)
                                    ->update([
                                        'sisa_hasil_berat_sh' => null,
                                        'updated_by' => Auth::user()->id,
                                        'updated_at' => Carbon::now(),
                                    ]);
                            }
                            $historySHUV = DB::table('histories')->insert([
                                'name_history' => 'Add Remaining of UV',
                                'content_history' => 'Tambah Sisa Hasil ' . $product . ' dari UV.',
                                'alert_history' => 'success',
                                'action_history' => 'plus',
                                'status' => 1,
                                'created_by' => Auth::user()->id,
                                'created_at' => Carbon::now(),
                                'updated_by' => Auth::user()->id,
                                'updated_at' => Carbon::now(),
                            ]);

                            return json_encode(['code' => 1, 'message' => 'Tambah UV Sisa Hasil Berhasil. Produk UV: ' . $product]);
                        } else {
                            return json_encode(['code' => 0, 'message' => 'Tambah UV Sisa Hasil Gagal. Produk UV: ' . $product]);
                        }
                    }
                }
            } else {
                return redirect()
                    ->back()
                    ->with('danger', 'Akses tidak diijinkan!');
            }
        } elseif ($this->role() == 'redirect') {
            return redirect()
                ->route('dashboard')
                ->with('warning', 'Anda tidak diperbolehkan masuk ke Produksi Harian!');
        } else {
            Auth::Logout();

            return redirect()
                ->route('auth-login')
                ->with('info', 'Akun Anda tidak diperbolehkan masuk kedalam sistem.');
        }
    }

    public function store_reject_sh(Request $request, $idp, $idl)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $product = $request['product'];
                $weight = $request['weight'];
                $getDataUVReject = DB::table('ultraviolets')
                    ->where('ultraviolets.status_sorting', 0)
                    ->where('ultraviolets.status_final', 0)
                    //->where('ultraviolets.id_production',$idp)
                    ->where('ultraviolets.id_label', $idl)
                    ->where('ultraviolets.produk_bahan_baku', $product)
                    ->whereNotIn('ultraviolets.status_ultraviolet', [92, 93, 94, 96, 97, 98, 99])
                    ->whereNot('ultraviolets.sisa_hasil_berat', null)
                    ->whereNot('ultraviolets.sisa_hasil_berat_sh', null)
                    ->whereNotNull('ultraviolets.label_ultraviolet')
                    ->select('ultraviolets.*')
                    ->first();
                $getSumDataSHRejectBeforeFromUV = DB::table('ultraviolets')
                    ->where('ultraviolets.status_sorting', 0)
                    ->where('ultraviolets.status_final', 0)
                    //->where('ultraviolets.id_production',$idp)
                    ->where('ultraviolets.id_label', $idl)
                    ->where('ultraviolets.produk_bahan_baku', $product)
                    ->whereNotIn('ultraviolets.status_ultraviolet', [92, 93, 94, 96, 97, 98, 99])
                    ->whereNot('ultraviolets.sisa_hasil_berat', null)
                    ->whereNot('ultraviolets.sisa_hasil_berat_sh', null)
                    ->pluck('ultraviolets.sisa_hasil_berat_sh')
                    ->sum();
                $pluckShareLine = 'GB';
                $setCodeIO = 'i';
                $pluckShift = '1';
                $newDate = date('dmy', strtotime(Carbon::now()));
                $replaceLabel = str_replace(['/'], '.', $getDataUVReject->label_ultraviolet);
                $explodedLabel = explode('.', $replaceLabel);
                $labelUltravioletSH = $explodedLabel[0] . '.' . $explodedLabel[1] . '.' . $explodedLabel[2] . '.' . $explodedLabel[3] . '/' . $newDate . '/' . $pluckShareLine;
                $labelUltravioletBarcodeSH = $explodedLabel[0] . $explodedLabel[1] . $explodedLabel[2] . $explodedLabel[3] . $newDate . $pluckShareLine;
                $labelSampleBarcodeSH = $explodedLabel[0] . $explodedLabel[1] . $explodedLabel[2] . $explodedLabel[3];
                $checkDataSHReject = DB::table('ultraviolets')
                    ->select('ultraviolets.*')
                    ->where('ultraviolets.status_sorting', 0)
                    ->where('ultraviolets.status_final', 0)
                    //->where('ultraviolets.id_production',$idp)
                    ->where('ultraviolets.id_label', $idl)
                    ->whereIn('ultraviolets.status_ultraviolet', [93])
                    ->where('ultraviolets.produk_bahan_baku', $product)
                    ->first();
                $getNumberSH = DB::table('ultraviolets')
                    ->where('ultraviolets.status_sorting', 0)
                    ->where('ultraviolets.status_final', 0)
                    //->where('ultraviolets.id_production',$idp)
                    ->where('ultraviolets.id_label', $idl)
                    ->where('ultraviolets.produk_bahan_baku', $product)
                    ->whereIn('ultraviolets.status_ultraviolet', [93])
                    ->latest('ultraviolets.created_at')
                    ->pluck('ultraviolets.no_bagian')
                    ->first();
                if ($getSumDataSHRejectBeforeFromUV == $weight) {
                    $getSumDataSHRejectBefore = $getSumDataSHRejectBeforeFromUV;
                } else {
                    $getSumDataSHRejectBefore = $weight;
                }
                if (!$checkDataSHReject) {
                    $addDataSHReject = DB::table('ultraviolets')->insert([
                        'id_production' => $idp,
                        'id_label' => $idl,
                        'no_bagian' => $getNumberSH + 1,
                        'produk_bahan_baku' => $product,
                        'berat_bruto_ultraviolet' => 0,
                        'berat_keranjang_ultraviolet' => 0,
                        'berat_netto_ultraviolet' => 0,
                        'susut_ultraviolet' => 0,
                        'status_sorting' => 0,
                        'status_final' => 0,
                        'total_berat' => $getSumDataSHRejectBefore,
                        /* 'ketentuan_karung'=>$sack,
                        'hasil_bagi_karung'=>$deviationSack, */
                        'sisa_hasil_berat' => $getSumDataSHRejectBefore,
                        'sisa_hasil_berat_sh' => $getSumDataSHRejectBefore,
                        'status_ultraviolet' => 93,
                        'label_ultraviolet' => $labelUltravioletSH,
                        'label_ultraviolet_barcode' => $labelUltravioletBarcodeSH,
                        'label_sample' => $labelSampleBarcodeSH,
                        'status' => 0,
                        'status_sample' => 0,
                        'created_by' => Auth::user()->id,
                        'created_at' => Carbon::now(),
                        'updated_by' => Auth::user()->id,
                        'updated_at' => Carbon::now(),
                    ]);
                    if ($addDataSHReject) {
                        $updateRemainingSHForUV = DB::table('ultraviolets')
                            ->where('ultraviolets.produk_bahan_baku', $product)
                            ->where('ultraviolets.status_sorting', 0)
                            ->where('ultraviolets.status_final', 0)
                            //->where('ultraviolets.id_production',$idp)
                            ->where('ultraviolets.id_label', $idl)
                            ->whereNotIn('ultraviolets.status_ultraviolet', [92, 93, 94, 96, 97, 98, 99])
                            ->whereNot('ultraviolets.sisa_hasil_berat', null)
                            ->whereNot('ultraviolets.sisa_hasil_berat_sh', null)
                            ->update([
                                'sisa_hasil_berat_sh' => null,
                                'updated_by' => Auth::user()->id,
                                'updated_at' => Carbon::now(),
                            ]);
                        $historySHUV = DB::table('histories')->insert([
                            'name_history' => 'Add Remaining of UV',
                            'content_history' => 'Tambah Sisa Hasil ' . $product . ' dari UV.',
                            'alert_history' => 'success',
                            'action_history' => 'plus',
                            'status' => 1,
                            'created_by' => Auth::user()->id,
                            'created_at' => Carbon::now(),
                            'updated_by' => Auth::user()->id,
                            'updated_at' => Carbon::now(),
                        ]);

                        return json_encode(['code' => 1, 'message' => 'Tambah UV Sisa Hasil Berhasil. Produk UV: ' . $product]);
                    } else {
                        return json_encode(['code' => 0, 'message' => 'Tambah UV Sisa Hasil Gagal. Produk UV: ' . $product]);
                    }
                } else {
                    $getDataSHReject = DB::table('ultraviolets')
                        ->where('ultraviolets.produk_bahan_baku', $product)
                        ->where('ultraviolets.status_sorting', 0)
                        ->where('ultraviolets.status_final', 0)
                        //->where('ultraviolets.id_production',$idp)
                        ->where('ultraviolets.id_label', $idl)
                        ->whereIn('ultraviolets.status_ultraviolet', [93])
                        ->whereNotIn('ultraviolets.status_ultraviolet', [94])
                        ->select('ultraviolets.no_bagian', /* 'ultraviolets.ketentuan_karung', */'ultraviolets.sisa_hasil_berat_sh', 'ultraviolets.label_ultraviolet', 'ultraviolets.label_ultraviolet_barcode', 'ultraviolets.label_sample')
                        ->first();
                    $sumDataSHForNew = $getSumDataSHRejectBefore;
                    if ($getDataSHReject) {
                        $addNewDataSHReject = DB::table('ultraviolets')->insertGetId([
                            'id_production' => $idp,
                            'id_label' => $idl,
                            'no_bagian' => $getNumberSH + 1,
                            'produk_bahan_baku' => $product,
                            'berat_bruto_ultraviolet' => 0,
                            'berat_keranjang_ultraviolet' => 0,
                            'berat_netto_ultraviolet' => 0,
                            'susut_ultraviolet' => 0,
                            'status_sorting' => 0,
                            'status_final' => 0,
                            'total_berat' => $sumDataSHForNew,
                            /* 'ketentuan_karung'=>$getDataSHReject->ketentuan_karung,
                            'hasil_bagi_karung'=>$deviationSackForNew, */
                            'sisa_hasil_berat' => $sumDataSHForNew,
                            'sisa_hasil_berat_sh' => $sumDataSHForNew,
                            'status_ultraviolet' => 93,
                            'label_ultraviolet' => $getDataSHReject->label_ultraviolet,
                            'label_ultraviolet_barcode' => $getDataSHReject->label_ultraviolet_barcode,
                            'label_sample' => $getDataSHReject->label_sample,
                            'status' => 0,
                            'status_sample' => 0,
                            'created_by' => Auth::user()->id,
                            'created_at' => Carbon::now(),
                            'updated_by' => Auth::user()->id,
                            'updated_at' => Carbon::now(),
                        ]);
                        if ($addNewDataSHReject) {
                            $updateRemainingSHForUV = DB::table('ultraviolets')
                                ->where('ultraviolets.produk_bahan_baku', $product)
                                ->where('ultraviolets.status_sorting', 0)
                                ->where('ultraviolets.status_final', 0)
                                //->where('ultraviolets.id_production',$idp)
                                ->where('ultraviolets.id_label', $idl)
                                ->whereNotIn('ultraviolets.status_ultraviolet', [92, 93, 94, 96, 97, 98, 99])
                                ->whereNot('ultraviolets.sisa_hasil_berat', null)
                                ->whereNot('ultraviolets.sisa_hasil_berat_sh', null)
                                ->update([
                                    'sisa_hasil_berat_sh' => null,
                                    'updated_by' => Auth::user()->id,
                                    'updated_at' => Carbon::now(),
                                ]);
                            $historySHUV = DB::table('histories')->insert([
                                'name_history' => 'Add Remaining of UV',
                                'content_history' => 'Tambah Sisa Hasil ' . $product . ' dari UV.',
                                'alert_history' => 'success',
                                'action_history' => 'plus',
                                'status' => 1,
                                'created_by' => Auth::user()->id,
                                'created_at' => Carbon::now(),
                                'updated_by' => Auth::user()->id,
                                'updated_at' => Carbon::now(),
                            ]);

                            return json_encode(['code' => 1, 'message' => 'Tambah UV Sisa Hasil Berhasil. Produk UV: ' . $product]);
                        } else {
                            return json_encode(['code' => 0, 'message' => 'Tambah UV Sisa Hasil Gagal. Produk UV: ' . $product]);
                        }
                    }
                }
            } else {
                return redirect()
                    ->back()
                    ->with('danger', 'Akses tidak diijinkan!');
            }
        } elseif ($this->role() == 'redirect') {
            return redirect()
                ->route('dashboard')
                ->with('warning', 'Anda tidak diperbolehkan masuk ke Produksi Harian!');
        } else {
            Auth::Logout();

            return redirect()
                ->route('auth-login')
                ->with('info', 'Akun Anda tidak diperbolehkan masuk kedalam sistem.');
        }
    }

    public function store_sorting_cutting_sh(Request $request, $idp, $idl)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $product = $request['product'];
                $weight = $request['weight'];
                $newDate = date('dmy', strtotime(Carbon::now()));
                $getDataUVSortingCutting = DB::table('ultraviolets')
                    ->where('ultraviolets.status_sorting', 0)
                    ->where('ultraviolets.status_final', 1)
                    //->where('ultraviolets.id_production',$idp)
                    ->where('ultraviolets.id_label', $idl)
                    ->where('ultraviolets.produk_bahan_baku', $product)
                    ->whereNotIn('ultraviolets.status_ultraviolet', [92, 93, 94, 96, 97, 98, 99])
                    ->whereNot('ultraviolets.sisa_hasil_berat', null)
                    ->whereNot('ultraviolets.sisa_hasil_berat_sh', null)
                    ->whereNotNull('ultraviolets.label_ultraviolet')
                    ->select('ultraviolets.*')
                    ->first();
                $getSumDataSHRejectBeforeFromUV = DB::table('ultraviolets')
                    ->select('ultraviolets.*')
                    ->where('ultraviolets.status_sorting', 0)
                    ->where('ultraviolets.status_final', 1)
                    //->where('ultraviolets.id_production',$idp)
                    ->where('ultraviolets.id_label', $idl)
                    ->where('ultraviolets.produk_bahan_baku', $product)
                    ->whereNotIn('ultraviolets.status_ultraviolet', [92, 93, 94, 96, 97, 98, 99])
                    ->whereNot('ultraviolets.sisa_hasil_berat', null)
                    ->whereNot('ultraviolets.sisa_hasil_berat_sh', null)
                    ->pluck('ultraviolets.sisa_hasil_berat_sh')
                    ->sum();
                $pluckShareLine = 'GB';
                $setCodeIO = 'i';
                $pluckShift = '1';
                $replaceLabel = str_replace(['/'], '.', $getDataUVSortingCutting->label_ultraviolet);
                $explodedLabel = explode('.', $replaceLabel);
                $labelUltravioletSH = $explodedLabel[0] . '.' . $explodedLabel[1] . '.' . $explodedLabel[2] . '.' . $explodedLabel[3] . '/' . $newDate . '/' . $pluckShareLine;
                $labelUltravioletBarcodeSH = $explodedLabel[0] . $explodedLabel[1] . $explodedLabel[2] . $explodedLabel[3] . $newDate . $pluckShareLine;
                $labelSampleBarcodeSH = $explodedLabel[0] . $explodedLabel[1] . $explodedLabel[2] . $explodedLabel[3];
                $checkDataSHReject = DB::table('ultraviolets')
                    ->select('ultraviolets.*')
                    ->where('ultraviolets.status_sorting', 0)
                    ->where('ultraviolets.status_final', 1)
                    //->where('ultraviolets.id_production',$idp)
                    ->where('ultraviolets.id_label', $idl)
                    ->whereIn('ultraviolets.status_ultraviolet', [93])
                    ->where('ultraviolets.produk_bahan_baku', $product)
                    ->first();
                $getNumberSH = DB::table('ultraviolets')
                    ->where('ultraviolets.status_sorting', 0)
                    ->where('ultraviolets.status_final', 1)
                    //->where('ultraviolets.id_production',$idp)
                    ->where('ultraviolets.id_label', $idl)
                    ->where('ultraviolets.produk_bahan_baku', $product)
                    ->whereIn('ultraviolets.status_ultraviolet', [93])
                    ->latest('ultraviolets.created_at')
                    ->pluck('ultraviolets.no_bagian')
                    ->first();
                if ($getSumDataSHRejectBeforeFromUV == $weight) {
                    $getSumDataSHRejectBefore = $getSumDataSHRejectBeforeFromUV;
                } else {
                    $getSumDataSHRejectBefore = $weight;
                }
                if (!$checkDataSHReject) {
                    $addDataSHReject = DB::table('ultraviolets')->insert([
                        'id_production' => $idp,
                        'id_label' => $idl,
                        'no_bagian' => $getNumberSH + 1,
                        'produk_bahan_baku' => $product,
                        'berat_bruto_ultraviolet' => 0,
                        'berat_keranjang_ultraviolet' => 0,
                        'berat_netto_ultraviolet' => 0,
                        'susut_ultraviolet' => 0,
                        'status_sorting' => 0,
                        'status_final' => 1,
                        'total_berat' => $getSumDataSHRejectBefore,
                        /* 'ketentuan_karung'=>$sack,
                        'hasil_bagi_karung'=>$deviationSack, */
                        'sisa_hasil_berat' => $getSumDataSHRejectBefore,
                        'sisa_hasil_berat_sh' => $getSumDataSHRejectBefore,
                        'status_ultraviolet' => 93,
                        'label_ultraviolet' => $labelUltravioletSH,
                        'label_ultraviolet_barcode' => $labelUltravioletBarcodeSH,
                        'label_sample' => $labelSampleBarcodeSH,
                        'status' => 0,
                        'status_sample' => 0,
                        'created_by' => Auth::user()->id,
                        'created_at' => Carbon::now(),
                        'updated_by' => Auth::user()->id,
                        'updated_at' => Carbon::now(),
                    ]);
                    if ($addDataSHReject) {
                        $updateRemainingSHForUV = DB::table('ultraviolets')
                            ->where('ultraviolets.produk_bahan_baku', $product)
                            ->where('ultraviolets.status_sorting', 0)
                            ->where('ultraviolets.status_final', 1)
                            //->where('ultraviolets.id_production',$idp)
                            ->where('ultraviolets.id_label', $idl)
                            ->whereNotIn('ultraviolets.status_ultraviolet', [92, 93, 94, 96, 97, 98, 99])
                            ->whereNot('ultraviolets.sisa_hasil_berat', null)
                            ->whereNot('ultraviolets.sisa_hasil_berat_sh', null)
                            ->update([
                                'sisa_hasil_berat_sh' => null,
                                'updated_by' => Auth::user()->id,
                                'updated_at' => Carbon::now(),
                            ]);
                        $historySHUV = DB::table('histories')->insert([
                            'name_history' => 'Add Remaining of UV',
                            'content_history' => 'Tambah Sisa Hasil ' . $product . ' dari UV.',
                            'alert_history' => 'success',
                            'action_history' => 'plus',
                            'status' => 1,
                            'created_by' => Auth::user()->id,
                            'created_at' => Carbon::now(),
                            'updated_by' => Auth::user()->id,
                            'updated_at' => Carbon::now(),
                        ]);

                        return json_encode(['code' => 1, 'message' => 'Tambah UV Sisa Hasil Berhasil. Produk UV: ' . $product]);
                    } else {
                        return json_encode(['code' => 0, 'message' => 'Tambah UV Sisa Hasil Gagal. Produk UV: ' . $product]);
                    }
                } else {
                    $getDataSHReject = DB::table('ultraviolets')
                        ->where('ultraviolets.produk_bahan_baku', $product)
                        ->where('ultraviolets.status_sorting', 0)
                        ->where('ultraviolets.status_final', 1)
                        //->where('ultraviolets.id_production',$idp)
                        ->where('ultraviolets.id_label', $idl)
                        ->whereIn('ultraviolets.status_ultraviolet', [93])
                        ->whereNotIn('ultraviolets.status_ultraviolet', [94])
                        ->select('ultraviolets.no_bagian', /* 'ultraviolets.ketentuan_karung', */'ultraviolets.sisa_hasil_berat_sh', 'ultraviolets.label_ultraviolet', 'ultraviolets.label_ultraviolet_barcode', 'ultraviolets.label_sample')
                        ->first();
                    $sumDataSHForNew = $getSumDataSHRejectBefore;
                    if ($getDataSHReject) {
                        $addNewDataSHReject = DB::table('ultraviolets')->insertGetId([
                            'id_production' => $idp,
                            'id_label' => $idl,
                            'no_bagian' => $getNumberSH + 1,
                            'produk_bahan_baku' => $product,
                            'berat_bruto_ultraviolet' => 0,
                            'berat_keranjang_ultraviolet' => 0,
                            'berat_netto_ultraviolet' => 0,
                            'susut_ultraviolet' => 0,
                            'status_sorting' => 0,
                            'status_final' => 1,
                            'total_berat' => $sumDataSHForNew,
                            /* 'ketentuan_karung'=>$getDataSHReject->ketentuan_karung,
                            'hasil_bagi_karung'=>$deviationSackForNew, */
                            'sisa_hasil_berat' => $sumDataSHForNew,
                            'sisa_hasil_berat_sh' => $sumDataSHForNew,
                            'status_ultraviolet' => 93,
                            'label_ultraviolet' => $getDataSHReject->label_ultraviolet,
                            'label_ultraviolet_barcode' => $getDataSHReject->label_ultraviolet_barcode,
                            'label_sample' => $getDataSHReject->label_sample,
                            'status' => 0,
                            'status_sample' => 0,
                            'created_by' => Auth::user()->id,
                            'created_at' => Carbon::now(),
                            'updated_by' => Auth::user()->id,
                            'updated_at' => Carbon::now(),
                        ]);
                        if ($addNewDataSHReject) {
                            $updateRemainingSHForUV = DB::table('ultraviolets')
                                ->where('ultraviolets.produk_bahan_baku', $product)
                                ->where('ultraviolets.status_sorting', 0)
                                ->where('ultraviolets.status_final', 1)
                                //->where('ultraviolets.id_production',$idp)
                                ->where('ultraviolets.id_label', $idl)
                                ->whereNotIn('ultraviolets.status_ultraviolet', [92, 93, 94, 96, 97, 98, 99])
                                ->whereNot('ultraviolets.sisa_hasil_berat', null)
                                ->whereNot('ultraviolets.sisa_hasil_berat_sh', null)
                                ->update([
                                    'sisa_hasil_berat_sh' => null,
                                    'updated_by' => Auth::user()->id,
                                    'updated_at' => Carbon::now(),
                                ]);
                            $historySHUV = DB::table('histories')->insert([
                                'name_history' => 'Add Remaining of UV',
                                'content_history' => 'Tambah Sisa Hasil ' . $product . ' dari UV.',
                                'alert_history' => 'success',
                                'action_history' => 'plus',
                                'status' => 1,
                                'created_by' => Auth::user()->id,
                                'created_at' => Carbon::now(),
                                'updated_by' => Auth::user()->id,
                                'updated_at' => Carbon::now(),
                            ]);

                            return json_encode(['code' => 1, 'message' => 'Tambah UV Sisa Hasil Berhasil. Produk UV: ' . $product]);
                        } else {
                            return json_encode(['code' => 0, 'message' => 'Tambah UV Sisa Hasil Gagal. Produk UV: ' . $product]);
                        }
                    }
                }
            } else {
                return redirect()
                    ->back()
                    ->with('danger', 'Akses tidak diijinkan!');
            }
        } elseif ($this->role() == 'redirect') {
            return redirect()
                ->route('dashboard')
                ->with('warning', 'Anda tidak diperbolehkan masuk ke Produksi Harian!');
        } else {
            Auth::Logout();

            return redirect()
                ->route('auth-login')
                ->with('info', 'Akun Anda tidak diperbolehkan masuk kedalam sistem.');
        }
    }

    public function reset_sh(Request $request, $idp, $idl)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $id = $request['id'];
                $status = $request['status'];
                $getDataSH = DB::table('ultraviolets')
                    ->select('ultraviolets.*')
                    ->where('ultraviolets.id', $id)
                    ->get();
                if ($status == 'finish') {
                    $statusUV = 93;
                    foreach ($getDataSH as $key => $getDataSH) {
                        $getDataUVForUpdate = DB::table('ultraviolets')
                            // ->whereNot('status_ultraviolet', [90, 91, 92, 93, 94])
                            ->where('produk_bahan_baku', $getDataSH->produk_bahan_baku)
                            ->where('status_sorting', $getDataSH->status_sorting)
                            ->where('status_final', $getDataSH->status_final)
                            ->where('id_label', $getDataSH->id_label)
                            ->select('ultraviolets.*')
                            ->get();
                        foreach ($getDataUVForUpdate as $key => $getDataUVForUpdate) {
                            $updateUV = DB::table('ultraviolets')
                                ->where('id', $getDataUVForUpdate->id)
                                ->update([
                                    'sisa_hasil_berat_sh' => $getDataUVForUpdate->sisa_hasil_berat,
                                ]);
                        }
                    }
                } elseif ($status == 'packing') {
                    $statusUV = 92;
                    foreach ($getDataSH as $key => $getDataSH) {
                        $getDataUVForUpdate = DB::table('ultraviolets')
                            ->where('status_ultraviolet', 93)
                            ->where('produk_bahan_baku', $getDataSH->produk_bahan_baku)
                            ->where('status_sorting', $getDataSH->status_sorting)
                            ->where('status_final', $getDataSH->status_final)
                            ->where('id_label', $getDataSH->id_label)
                            ->select('ultraviolets.*')
                            ->get();
                        foreach ($getDataUVForUpdate as $key => $getDataUVForUpdate) {
                            $updateUV = DB::table('ultraviolets')
                                ->where('id', $getDataUVForUpdate->id)
                                ->update([
                                    'sisa_hasil_berat_sh' => $getDataUVForUpdate->sisa_hasil_berat,
                                ]);
                        }
                    }
                } elseif ($status == 'reject') {
                    $statusUV = 93;
                    foreach ($getDataSH as $key => $getDataSH) {
                        $getDataUVForUpdate = DB::table('ultraviolets')
                            // ->whereNot('status_ultraviolet', [90, 91, 92, 93, 94])
                            ->where('produk_bahan_baku', $getDataSH->produk_bahan_baku)
                            ->where('status_sorting', $getDataSH->status_sorting)
                            ->where('status_final', $getDataSH->status_final)
                            ->where('id_label', $getDataSH->id_label)
                            ->select('ultraviolets.*')
                            ->get();
                        foreach ($getDataUVForUpdate as $key => $getDataUVForUpdate) {
                            $updateUV = DB::table('ultraviolets')
                                ->where('id', $getDataUVForUpdate->id)
                                ->update([
                                    'sisa_hasil_berat_sh' => $getDataUVForUpdate->sisa_hasil_berat,
                                ]);
                        }
                    }
                }
                $deleteOldDataSH = DB::table('ultraviolets')
                    ->where('ultraviolets.produk_bahan_baku', $getDataSH->produk_bahan_baku)
                    ->where('ultraviolets.status_ultraviolet', 94)
                    ->delete();
                /* $deleteOldDataSH = DB::table('ultraviolets')
                ->where('ultraviolets.produk_bahan_baku', $getDataSH->produk_bahan_baku)
                ->where('ultraviolets.status_ultraviolet', $statusUV)
                ->whereNot('ultraviolets.id', $id)
                ->delete(); */
                $deleteDataSH = DB::table('ultraviolets')
                    ->where('ultraviolets.id', $id)
                    ->delete();
                if ($deleteDataSH) {
                    $historySHUV = DB::table('histories')->insert([
                        'name_history' => 'Delete Remaining of UV',
                        'content_history' => 'Reset Sisa Hasil dari UV.',
                        'alert_history' => 'danger',
                        'action_history' => 'trash',
                        'status' => 1,
                        'created_by' => Auth::user()->id,
                        'created_at' => Carbon::now(),
                        'updated_by' => Auth::user()->id,
                        'updated_at' => Carbon::now(),
                    ]);

                    return json_encode(['code' => 1, 'message' => 'Hapus UV Sisa Hasil Berhasil.']);
                } else {
                    return json_encode(['code' => 0, 'message' => 'Hapus UV Sisa Hasil Gagal.']);
                }
            } else {
                return redirect()
                    ->back()
                    ->with('danger', 'Akses tidak diijinkan!');
            }
        } elseif ($this->role() == 'redirect') {
            return redirect()
                ->route('dashboard')
                ->with('warning', 'Anda tidak diperbolehkan masuk ke Produksi Harian!');
        } else {
            Auth::Logout();

            return redirect()
                ->route('auth-login')
                ->with('info', 'Akun Anda tidak diperbolehkan masuk kedalam sistem.');
        }
    }

    public function print_sh(Request $request, $idp, $idl, $id)
    {
        $pluckLabel = DB::table('labels')
            ->where('labels.id', $idl)
            ->pluck('labels.label')
            ->first();
        $arrayData = $id;
        $printAllSHLabel = DB::table('ultraviolets')
            ->join('labels', 'labels.id', 'ultraviolets.id_label')
            ->join('raw_materials', 'raw_materials.id', 'labels.id_bahan_baku')
            ->select('ultraviolets.*', 'raw_materials.nama_bahan_baku')
            ->whereIn('ultraviolets.id', [$arrayData])
            ->orWhere('ultraviolets.produk_bahan_baku', $arrayData)
            ->where('ultraviolets.id_label', $idl)
            //->where('ultraviolets.id_production',$idp)
            //->where('ultraviolets.status_sorting', 1)
            ->whereIn('ultraviolets.status_ultraviolet', [93])
            ->whereNotIn('ultraviolets.status_ultraviolet', [0, 94, 95, 96, 97, 98, 99])
            ->first();
        if ($printAllSHLabel->status_sorting == 1) {
            $updateHistoryPrint[] = [
                'name_history' => 'Print Remaining UV Ultraviolet Finish',
                'content_history' => 'Print Sisa Hasil Ultraviolet Finish - By Product ' . $printAllSHLabel->produk_bahan_baku . ', Label ' . $printAllSHLabel->label_ultraviolet . ', ' . $printAllSHLabel->hasil_bagi_karung . ' Karung.',
                'alert_history' => 'info',
                'action_history' => 'printer-fill',
                'status' => 1,
                'created_by' => Auth::user()->id,
                'created_at' => Carbon::now(),
                'updated_by' => Auth::user()->id,
                'updated_at' => Carbon::now(),
            ];
            $getDataSHFinish = DB::table('ultraviolets')
                ->where('ultraviolets.no_bagian', '<', $printAllSHLabel->no_bagian)
                ->where('ultraviolets.produk_bahan_baku', $printAllSHLabel->produk_bahan_baku)
                ->where('ultraviolets.status_sorting', 1)
                ->where('ultraviolets.status_final', 1)
                //->where('ultraviolets.id_production',$idp)
                ->where('ultraviolets.id_label', $idl)
                ->where('ultraviolets.label_ultraviolet', $printAllSHLabel->label_ultraviolet)
                ->whereIn('ultraviolets.status_ultraviolet', [93])
                ->whereNotIn('ultraviolets.status_ultraviolet', [94])
                ->pluck('ultraviolets.hasil_bagi_karung')
                ->sum();
            if ($getDataSHFinish) {
                $dataSHFinishBefore = $getDataSHFinish;
            } else {
                $dataSHFinishBefore = 0;
            }
            for ($value = 0; $value < $printAllSHLabel->hasil_bagi_karung; $value++) {
                $explodedLabelNew = DB::table('ultraviolets')
                    ->where('ultraviolets.id', $arrayData)
                    ->orWhere('ultraviolets.produk_bahan_baku', $arrayData)
                    //->where('ultraviolets.id_production',$idp)
                    ->where('ultraviolets.id_label', $idl)
                    ->where('ultraviolets.label_ultraviolet', $printAllSHLabel->label_ultraviolet)
                    ->where('ultraviolets.status_sorting', 1)
                    ->whereIn('ultraviolets.status_ultraviolet', [93])
                    ->whereNotIn('ultraviolets.status_ultraviolet', [0, 94, 95, 96, 97, 98, 99])
                    ->pluck('ultraviolets.label_ultraviolet')
                    ->first();
                $explodedLabelBarcodeNew = DB::table('ultraviolets')
                    ->where('ultraviolets.id', $arrayData)
                    ->orWhere('ultraviolets.produk_bahan_baku', $arrayData)
                    //->where('ultraviolets.id_production',$idp)
                    ->where('ultraviolets.id_label', $idl)
                    ->where('ultraviolets.label_ultraviolet', $printAllSHLabel->label_ultraviolet)
                    ->where('ultraviolets.status_sorting', 1)
                    ->whereIn('ultraviolets.status_ultraviolet', [93])
                    ->whereNotIn('ultraviolets.status_ultraviolet', [0, 94, 95, 96, 97, 98, 99])
                    ->pluck('ultraviolets.label_ultraviolet_barcode')
                    ->first();
                $explodedProductNew = DB::table('ultraviolets')
                    ->where('ultraviolets.id', $arrayData)
                    ->orWhere('ultraviolets.produk_bahan_baku', $arrayData)
                    //->where('ultraviolets.id_production',$idp)
                    ->where('ultraviolets.id_label', $idl)
                    ->where('ultraviolets.label_ultraviolet', $printAllSHLabel->label_ultraviolet)
                    ->where('ultraviolets.status_sorting', 1)
                    ->whereIn('ultraviolets.status_ultraviolet', [93])
                    ->whereNotIn('ultraviolets.status_ultraviolet', [0, 94, 95, 96, 97, 98, 99])
                    ->pluck('ultraviolets.produk_bahan_baku')
                    ->first();
                $explodedWeightNew = DB::table('ultraviolets')
                    ->where('ultraviolets.id', $arrayData)
                    ->orWhere('ultraviolets.produk_bahan_baku', $arrayData)
                    //->where('ultraviolets.id_production',$idp)
                    ->where('ultraviolets.id_label', $idl)
                    ->where('ultraviolets.label_ultraviolet', $printAllSHLabel->label_ultraviolet)
                    ->where('ultraviolets.status_sorting', 1)
                    ->whereIn('ultraviolets.status_ultraviolet', [93])
                    ->whereNotIn('ultraviolets.status_ultraviolet', [0, 94, 95, 96, 97, 98, 99])
                    ->pluck('ultraviolets.ketentuan_karung')
                    ->first();
                if ($dataSHFinishBefore != 0) {
                    $dataReturnLabel[] = [
                        'produk_bahan_baku' => $explodedProductNew,
                        'ketentuan_karung' => $explodedWeightNew,
                        'label_ultraviolet' => $explodedLabelNew . '/' . $value + 1 + $dataSHFinishBefore,
                        'label_ultraviolet_barcode' => $explodedLabelBarcodeNew . $value + 1 + $dataSHFinishBefore,
                    ];
                } else {
                    $dataReturnLabel[] = [
                        'produk_bahan_baku' => $explodedProductNew,
                        'ketentuan_karung' => $explodedWeightNew,
                        'label_ultraviolet' => $explodedLabelNew . '/' . $value + 1,
                        'label_ultraviolet_barcode' => $explodedLabelBarcodeNew . $value + 1,
                    ];
                }
                /* $dataReturnLabel[] = [
                'produk_bahan_baku' => $explodedProductNew,
                'ketentuan_karung' => $explodedWeightNew,
                'label_ultraviolet' => $explodedLabelNew . '/' . $value + 1,
                'label_ultraviolet_barcode' => $explodedLabelBarcodeNew . $value + 1,
                ]; */
            }
        } else {
            $updateHistoryPrint[] = [
                'name_history' => 'Print Remaining UV Reject Ultraviolet',
                'content_history' => 'Print Sisa Hasil Ultraviolet Reject - By Product ' . $printAllSHLabel->produk_bahan_baku . ', Label ' . $printAllSHLabel->label_ultraviolet . ', 1 Karung.',
                'alert_history' => 'info',
                'action_history' => 'printer-fill',
                'status' => 1,
                'created_by' => Auth::user()->id,
                'created_at' => Carbon::now(),
                'updated_by' => Auth::user()->id,
                'updated_at' => Carbon::now(),
            ];
            $printAllSHRejectLabel = DB::table('ultraviolets')
                ->join('labels', 'labels.id', 'ultraviolets.id_label')
                ->join('raw_materials', 'raw_materials.id', 'labels.id_bahan_baku')
                ->select('ultraviolets.*', 'raw_materials.nama_bahan_baku')
                ->whereIn('ultraviolets.id', [$arrayData])
                ->orWhere('ultraviolets.produk_bahan_baku', $arrayData)
                //->where('ultraviolets.id_production',$idp)
                ->where('ultraviolets.id_label', $idl)
                ->where('ultraviolets.status_sorting', 0)
                ->whereIn('ultraviolets.status_ultraviolet', [93])
                ->whereNotIn('ultraviolets.status_ultraviolet', [0, 94, 95, 96, 97, 98, 99])
                ->get();
            foreach ($printAllSHRejectLabel as $key => $printAllSHRejectLabel) {
                $dataReturnLabel[] = [
                    'produk_bahan_baku' => $printAllSHRejectLabel->produk_bahan_baku,
                    'sisa_hasil_berat_sh' => $printAllSHRejectLabel->sisa_hasil_berat_sh,
                    'ketentuan_karung' => 0,
                    'label_ultraviolet' => $printAllSHRejectLabel->label_ultraviolet . '/' . $printAllSHRejectLabel->no_bagian,
                    'label_ultraviolet_barcode' => $printAllSHRejectLabel->label_ultraviolet_barcode . $printAllSHRejectLabel->no_bagian,
                ];
            }
        }
        DB::table('histories')->insert($updateHistoryPrint);

        return view('produksi/share-line/print-semua-sh-ultraviolet', compact('printAllSHLabel'))->with('dataReturnLabel', json_encode($dataReturnLabel, true));
    }
}