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
use Kbs1\Abbreviations\HasAbbreviation;

class ShiftController extends Controller
{
    public function role()
    {
        if (Auth::user()->role == 'SA' || Auth::user()->role == 'FIN' || Auth::user()->role == 'MO' || Auth::user()->role == 'HRD' || Auth::user()->role == 'AUD' || Auth::user()->role == 'KW' || Auth::user()->role == 'AWH' || Auth::user()->role == 'KQC' || Auth::user()->role == 'QC' || Auth::user()->role == 'KP' || Auth::user()->role == 'SP') {
            return 'grant';
        } elseif (Auth::user()->role == 'AP') {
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
            return view('master/shift', compact('firstName', 'lastName'));
        } elseif ($this->role() == 'redirect') {
            return redirect()
                ->route('transfer-produksi')
                ->with('warning', 'Anda tidak diperbolehkan masuk ke Master Data!');
        } else {
            Auth::Logout();
            return redirect()
                ->route('auth-login')
                ->with('info', 'Akun Anda tidak diperbolehkan masuk kedalam sistem.');
        }
    }

    public function get_last_id_shifts(Request $request)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $lastID = DB::table('shifts')
                    ->latest('shift')
                    ->pluck('shift')
                    ->first();
                if ($lastID) {
                    $lastIDExploded = explode(' ', $lastID);
                    $calcLastID = $lastIDExploded[1] + 1;
                    $lastIDImploded = $lastIDExploded[0] . ' ' . $calcLastID;
                    return json_encode(['code' => 1, 'id' => $lastIDImploded]);
                } else {
                    $shift = 'Shift';
                    $number = 1;
                    $newID = $shift . ' ' . $number;
                    return json_encode(['code' => 0, 'id' => $newID]);
                }
            } else {
                return redirect()
                    ->back()
                    ->with('danger', 'Akses tidak diijinkan!');
            }
        } elseif ($this->role() == 'redirect') {
            return redirect()
                ->route('transfer-produksi')
                ->with('warning', 'Anda tidak diperbolehkan masuk ke Master Data!');
        } else {
            Auth::Logout();
            return redirect()
                ->route('auth-login')
                ->with('info', 'Akun Anda tidak diperbolehkan masuk kedalam sistem.');
        }
    }

    public function get_count_shifts(Request $request)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $countTotalShift = DB::table('shifts')
                    ->where('status', 1)
                    ->count();
                if ($countTotalShift) {
                    return json_encode(['code' => 1, 'count' => $countTotalShift]);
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
                ->route('transfer-produksi')
                ->with('warning', 'Anda tidak diperbolehkan masuk ke Master Data!');
        } else {
            Auth::Logout();
            return redirect()
                ->route('auth-login')
                ->with('info', 'Akun Anda tidak diperbolehkan masuk kedalam sistem.');
        }
    }

    public function get_all_shifts(Request $request)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $dataShifts = DB::table('shifts')
                    ->join('users as users1', 'users1.id', 'shifts.created_by')
                    ->select('shifts.id', 'shifts.shift', 'shifts.work_hour_first', 'shifts.work_hour_last', 'shifts.created_at', 'users1.name as created_by')
                    ->where('shifts.status', 1);
                return Datatables::of($dataShifts)
                    ->addIndexColumn()
                    ->addColumn('shift', function ($row) {
                        $dataShifts['shift'] = $row->shift;
                        return view('components.master.shift.shift', $dataShifts);
                    })
                    ->addColumn('work_hour', function ($row) {
                        $dataShifts['work_hour_first'] = $row->work_hour_first;
                        $dataShifts['work_hour_last'] = $row->work_hour_last;
                        return view('components.master.shift.work-hour', $dataShifts);
                    })
                    ->addColumn('keterangan', function ($row) {
                        $dataShifts['created_by'] = $row->created_by;
                        $dataShifts['created_at'] = $row->created_at;
                        return view('components.master.shift.date', $dataShifts);
                    })
                    ->addColumn('action', function ($row) {
                        $dataShifts['id'] = $row->id;
                        $dataShifts['shift'] = $row->shift;
                        $dataShifts['work_hour_first'] = $row->work_hour_first;
                        $dataShifts['work_hour_last'] = $row->work_hour_last;
                        return view('components.master.shift.button-action', $dataShifts);
                    })
                    ->rawColumns(['shift', 'work_hour', 'keterangan', 'action'])
                    ->escapeColumns([])
                    ->make();
            } else {
                return redirect()
                    ->back()
                    ->with('danger', 'Akses tidak diijinkan!');
            }
        } elseif ($this->role() == 'redirect') {
            return redirect()
                ->route('transfer-produksi')
                ->with('warning', 'Anda tidak diperbolehkan masuk ke Master Data!');
        } else {
            Auth::Logout();
            return redirect()
                ->route('auth-login')
                ->with('info', 'Akun Anda tidak diperbolehkan masuk kedalam sistem.');
        }
    }

    public function create(Request $request)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $firstHour = Str::squish($request['first_hour']);
                $lastHour = Str::squish($request['last_hour']);
                $lastID = DB::table('shifts')
                    ->latest('shift')
                    ->pluck('shift')
                    ->first();
                if ($lastID) {
                    $lastIDExploded = explode(' ', $lastID);
                    $calcLastID = $lastIDExploded[1] + 1;
                    $arrayIDHour = $lastIDExploded[0] . ' ' . $calcLastID;
                    $checkData = DB::table('shifts')
                        ->where('shift', $arrayIDHour)
                        ->first();
                    if (!$checkData) {
                        $addShift = DB::table('shifts')->insert([
                            'shift' => $arrayIDHour,
                            'work_hour_first' => $firstHour,
                            'work_hour_last' => $lastHour,
                            'status' => 1,
                            'created_by' => Auth::user()->id,
                            'created_at' => Carbon::now(),
                            'updated_by' => Auth::user()->id,
                            'updated_at' => Carbon::now(),
                        ]);
                        DB::table('histories')->insert([
                            'name_history' => 'Add Shift',
                            'content_history' => 'Tambah ' . $arrayIDHour . ', dengan Jam Kerja: ' . $firstHour . ' - ' . $lastHour,
                            'alert_history' => 'success',
                            'action_history' => 'plus',
                            'status' => 1,
                            'created_by' => Auth::user()->id,
                            'created_at' => Carbon::now(),
                            'updated_by' => Auth::user()->id,
                            'updated_at' => Carbon::now(),
                        ]);
                        if ($addShift) {
                            return json_encode(['code' => 1, 'message' => 'Tambah Shift berhasil. <br>' . $arrayIDHour . ', dengan Jam Kerja: ' . $firstHour . ' - ' . $lastHour]);
                        } else {
                            return json_encode(['code' => 0, 'message' => $arrayIDHour . ', dengan Jam Kerja: ' . $firstHour . ' - ' . $lastHour . ' gagal ditambahkan, mohon isikan dengan sekali lagi.']);
                        }
                    } else {
                        return json_encode(['code' => 2, 'message' => 'Data Shift sudah ada di Database. <br>' . $arrayIDHour . ', dengan Jam Kerja: ' . $firstHour . ' - ' . $lastHour]);
                    }
                } else {
                    $shift = 'Shift';
                    $number = 1;
                    $newID = $shift . ' ' . $number;
                    $addShift = DB::table('shifts')->insert([
                        'shift' => $newID,
                        'work_hour_first' => $firstHour,
                        'work_hour_last' => $lastHour,
                        'status' => 1,
                        'created_by' => Auth::user()->id,
                        'created_at' => Carbon::now(),
                        'updated_by' => Auth::user()->id,
                        'updated_at' => Carbon::now(),
                    ]);
                    DB::table('histories')->insert([
                        'name_history' => 'Add Shift',
                        'content_history' => 'Tambah ' . $newID . ', dengan Jam Kerja: ' . $firstHour . ' - ' . $lastHour,
                        'alert_history' => 'success',
                        'action_history' => 'plus',
                        'status' => 1,
                        'created_by' => Auth::user()->id,
                        'created_at' => Carbon::now(),
                        'updated_by' => Auth::user()->id,
                        'updated_at' => Carbon::now(),
                    ]);
                    if ($addShift) {
                        return json_encode(['code' => 1, 'message' => 'Tambah Shift berhasil. <br>' . $newID . ', dengan Jam Kerja: ' . $firstHour . ' - ' . $lastHour]);
                    } else {
                        return json_encode(['code' => 0, 'message' => $newID . ', dengan Jam Kerja: ' . $firstHour . ' - ' . $lastHour . ' gagal ditambahkan, mohon isikan dengan sekali lagi.']);
                    }
                }
            } else {
                return redirect()
                    ->back()
                    ->with('danger', 'Akses tidak diijinkan!');
            }
        } elseif ($this->role() == 'redirect') {
            return redirect()
                ->route('transfer-produksi')
                ->with('warning', 'Anda tidak diperbolehkan masuk ke Master Data!');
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
                $firstHour = Str::squish($request['first_hour']);
                $lastHour = Str::squish($request['last_hour']);
                $checkDataProduction = DB::table('productions')
                    ->where('shift', $id)
                    ->first();
                $checkDataShareLine = DB::table('share_lines')
                    ->where('shift', $id)
                    ->first();
                $lastID = DB::table('shifts')
                    ->where('id', $id)
                    ->pluck('shift')
                    ->first();
                $lastIDExploded = explode(' ', $lastID);
                $arrayIDHour = $lastIDExploded[0] . ' ' . $lastIDExploded[1];
                $checkData = DB::table('shifts')
                    ->whereNot('id', $id)
                    ->where('work_hour_first', $firstHour)
                    ->where('work_hour_last', $lastHour)
                    ->first();
                if (!$checkData) {
                    if (!$checkDataProduction && !$checkDataShareLine) {
                        $updateShift = DB::table('shifts')
                            ->where('shifts.id', $id)
                            ->update([
                                'work_hour_first' => $firstHour,
                                'work_hour_last' => $lastHour,
                                'updated_by' => Auth::user()->id,
                                'updated_at' => Carbon::now(),
                            ]);
                        DB::table('histories')->insert([
                            'name_history' => 'Update Shift',
                            'content_history' => 'Update ' . $arrayIDHour . ', dengan Jam Kerja: ' . $firstHour . ' - ' . $lastHour,
                            'alert_history' => 'warning',
                            'action_history' => 'edit',
                            'status' => 1,
                            'created_by' => Auth::user()->id,
                            'created_at' => Carbon::now(),
                            'updated_by' => Auth::user()->id,
                            'updated_at' => Carbon::now(),
                        ]);
                        if ($updateShift) {
                            return json_encode(['code' => 1, 'message' => 'Update Shift berhasil. <br>' . $arrayIDHour . ', dengan Jam Kerja: ' . $firstHour . ' - ' . $lastHour]);
                        } else {
                            return json_encode(['code' => 0, 'message' => $arrayIDHour . ', dengan Jam Kerja: ' . $firstHour . ' - ' . $lastHour . ' gagal diupdate, mohon isikan dengan sekali lagi.']);
                        }
                    } elseif ($checkDataProduction) {
                        return json_encode(['code' => 2, 'message' => 'Data ' . $arrayIDHour . ' sedang digunakan di Produksi.']);
                    } elseif ($checkDataShareLine) {
                        return json_encode(['code' => 2, 'message' => 'Data ' . $arrayIDHour . ' sedang digunakan di Share Line.']);
                    } else {
                        return json_encode(['code' => 2, 'message' => 'Data ' . $arrayIDHour . ' sedang digunakan di Data Lain.']);
                    }
                } else {
                    return json_encode(['code' => 2, 'message' => 'Data Shift sudah ada di Database. <br>' . $arrayIDHour . ', dengan Jam Kerja: ' . $firstHour . ' - ' . $lastHour]);
                }
            } else {
                return redirect()
                    ->back()
                    ->with('danger', 'Akses tidak diijinkan!');
            }
        } elseif ($this->role() == 'redirect') {
            return redirect()
                ->route('transfer-produksi')
                ->with('warning', 'Anda tidak diperbolehkan masuk ke Master Data!');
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
                $firstHour = $request['first_hour'];
                $lastHour = $request['last_hour'];
                $checkDataProduction = DB::table('productions')
                    ->where('shift', $id)
                    ->first();
                $checkDataShareLine = DB::table('share_lines')
                    ->where('shift', $id)
                    ->first();
                $lastID = DB::table('shifts')
                    ->where('id', $id)
                    ->pluck('shift')
                    ->first();
                $lastIDExploded = explode(' ', $lastID);
                $arrayIDHour = $lastIDExploded[0] . ' ' . $lastIDExploded[1];
                if (!$checkDataProduction && !$checkDataShareLine) {
                    $deleteShift = DB::table('shifts')
                        ->where('id', $id)
                        ->delete();
                    DB::table('histories')->insert([
                        'name_history' => 'Delete Shift',
                        'content_history' => 'Hapus ' . $arrayIDHour . ', dengan Jam Kerja: ' . $firstHour . ' - ' . $lastHour,
                        'alert_history' => 'danger',
                        'action_history' => 'trash',
                        'status' => 1,
                        'created_by' => Auth::user()->id,
                        'created_at' => Carbon::now(),
                        'updated_by' => Auth::user()->id,
                        'updated_at' => Carbon::now(),
                    ]);
                    if ($deleteShift) {
                        return json_encode(['code' => 1, 'message' => 'Hapus Shift berhasil. <br>' . $arrayIDHour . ', dengan Jam Kerja: ' . $firstHour . ' - ' . $lastHour]);
                    } else {
                        return json_encode(['code' => 0, 'message' => $arrayIDHour . ', dengan Jam Kerja: ' . $firstHour . ' - ' . $lastHour . ' gagal dihapus, mohon isikan dengan sekali lagi.']);
                    }
                } elseif ($checkDataProduction) {
                    return json_encode(['code' => 2, 'message' => 'Data ' . $arrayIDHour . ' sedang digunakan di Produksi.']);
                } elseif ($checkDataShareLine) {
                    return json_encode(['code' => 2, 'message' => 'Data ' . $arrayIDHour . ' sedang digunakan di Share Line.']);
                } else {
                    return json_encode(['code' => 2, 'message' => 'Data ' . $arrayIDHour . ' sedang digunakan di Data Lain.']);
                }
            } else {
                return redirect()
                    ->back()
                    ->with('danger', 'Akses tidak diijinkan!');
            }
        } elseif ($this->role() == 'redirect') {
            return redirect()
                ->route('transfer-produksi')
                ->with('warning', 'Anda tidak diperbolehkan masuk ke Master Data!');
        } else {
            Auth::Logout();
            return redirect()
                ->route('auth-login')
                ->with('info', 'Akun Anda tidak diperbolehkan masuk kedalam sistem.');
        }
    }
}
