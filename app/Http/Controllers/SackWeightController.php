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

class SackWeightController extends Controller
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

    public function index(Request $request)
    {
        if ($this->role() == 'grant') {
            $initialsName = Auth::user()->name;
            $name_array = explode(' ', trim($initialsName));
            $firstName = $name_array[0];
            $lastName = $name_array[count($name_array) - 1];
            return view('master/berat-sak', compact('firstName', 'lastName'));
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

    public function get_count_sack_weight(Request $request)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $countTotalSackWeight = DB::table('sack_weights')
                    ->where('status', 1)
                    ->count();
                if ($countTotalSackWeight) {
                    return json_encode(['code' => 1, 'count' => $countTotalSackWeight]);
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

    public function get_all_sack_weight(Request $request)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $dataSackWeight = DB::table('sack_weights')
                    ->join('users as users1', 'users1.id', 'sack_weights.created_by')
                    ->select('sack_weights.*', 'users1.name as created_by')
                    ->select('sack_weights.id', 'sack_weights.sack_weight', 'sack_weights.status', 'sack_weights.created_at', 'users1.name as created_by')
                    ->where('sack_weights.status', 1);
                return Datatables::of($dataSackWeight)
                    ->addIndexColumn()
                    ->addColumn('sack_weight', function ($row) {
                        $dataSackWeight['sack_weight'] = $row->sack_weight;
                        return view('components.master.sack-weight.sack-weight', $dataSackWeight);
                    })
                    ->addColumn('keterangan', function ($row) {
                        $dataSackWeight['created_by'] = $row->created_by;
                        $dataSackWeight['created_at'] = $row->created_at;
                        return view('components.master.sack-weight.date', $dataSackWeight);
                    })
                    ->addColumn('action', function ($row) {
                        $dataSackWeight['id'] = $row->id;
                        $dataSackWeight['sack_weight'] = $row->sack_weight;
                        $dataSackWeight['status'] = $row->status;
                        return view('components.master.sack-weight.button-action', $dataSackWeight);
                    })
                    ->rawColumns(['sack_weight', 'keterangan', 'action'])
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
                $checkData = DB::table('sack_weights')
                    ->select('sack_weights.*')
                    ->where('sack_weight', $request['berat_sak'])
                    ->first();
                if (!$checkData) {
                    $addSackWeight = DB::table('sack_weights')->insert([
                        'sack_weight' => $request['berat_sak'],
                        'status' => 1,
                        'created_by' => Auth::user()->id,
                        'created_at' => Carbon::now(),
                        'updated_by' => Auth::user()->id,
                        'updated_at' => Carbon::now(),
                    ]);
                    DB::table('histories')->insert([
                        'name_history' => 'Add Sack Weight',
                        'content_history' => 'Tambah Berat Sak - ' . $request['berat_sak'] . ' Kg',
                        'alert_history' => 'success',
                        'action_history' => 'plus',
                        'status' => 1,
                        'created_by' => Auth::user()->id,
                        'created_at' => Carbon::now(),
                        'updated_by' => Auth::user()->id,
                        'updated_at' => Carbon::now(),
                    ]);
                    if ($addSackWeight) {
                        return json_encode(['code' => 1, 'message' => 'Tambah Berat Sak berhasil. <br> Berat: ' . $request['berat_sak'] . ' Kg']);
                    } else {
                        return json_encode(['code' => 0, 'message' => 'Berat Sak ' . $request['berat_sak'] . ' Kg gagal ditambahkan, mohon isikan dengan sekali lagi.']);
                    }
                } else {
                    return json_encode(['code' => 2, 'message' => 'Data Sak sudah ada di Database. <br>' . $request['berat_sak'] . ' Kg']);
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
                $checkData = DB::table('sack_weights')
                    ->select('sack_weights.*')
                    ->whereNot('sack_weights.id', $id)
                    ->where('sack_weight', $request['berat_sak'])
                    ->first();
                $newWeight = DB::table('sack_weights')
                    ->where('id', $id)
                    ->pluck('sack_weight')
                    ->first();
                $checkDataDetailLabel = DB::table('label_details')
                    ->where('berat_sak', $newWeight)
                    ->first();
                $checkDataDetailProduction = DB::table('production_details')
                    ->where('berat_sak_tf', $newWeight)
                    ->first();
                $checkDataCracking = DB::table('crackings')
                    ->where('berat_sak_tf_cracking', $newWeight)
                    ->first();
                if (!$checkData) {
                    if (!$checkDataDetailLabel && !$checkDataDetailProduction && !$checkDataCracking) {
                        $updateSackWeight = DB::table('sack_weights')
                            ->where('id', $id)
                            ->update([
                                'sack_weight' => $request['berat_sak'],
                                'updated_by' => Auth::user()->id,
                                'updated_at' => Carbon::now(),
                            ]);
                        DB::table('histories')->insert([
                            'name_history' => 'Edit Sack Weight',
                            'content_history' => 'Edit Berat Sak - ' . $request['berat_sak'] . ' Kg',
                            'alert_history' => 'success',
                            'action_history' => 'edit',
                            'status' => 1,
                            'created_by' => Auth::user()->id,
                            'created_at' => Carbon::now(),
                            'updated_by' => Auth::user()->id,
                            'updated_at' => Carbon::now(),
                        ]);
                        if ($updateSackWeight) {
                            return json_encode(['code' => 1, 'message' => 'Edit Berat Sak berhasil. <br> Berat: ' . $request['berat_sak'] . ' Kg']);
                        } else {
                            return json_encode(['code' => 0, 'message' => 'Berat Sak ' . $request['berat_sak'] . ' Kg gagal diupdate, mohon isikan dengan sekali lagi.']);
                        }
                    } elseif ($checkDataDetailLabel) {
                        return json_encode(['code' => 2, 'message' => 'Berat Sak ' . $newWeight . ' Kg sedang digunakan di Detail Label.']);
                    } elseif ($checkDataDetailProduction) {
                        return json_encode(['code' => 2, 'message' => 'Berat Sak ' . $newWeight . ' Kg sedang digunakan di Detail Transfer.']);
                    } elseif ($checkDataCracking) {
                        return json_encode(['code' => 2, 'message' => 'Berat Sak ' . $newWeight . ' Kg sedang digunakan di Cracking.']);
                    } else {
                        return json_encode(['code' => 2, 'message' => 'Berat Sak ' . $newWeight . ' Kg sedang digunakan di Data Lain.']);
                    }
                } else {
                    return json_encode(['code' => 2, 'message' => 'Data Sak sudah ada di Database. <br>' . $request['berat_sak'] . ' Kg']);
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
                $newWeight = DB::table('sack_weights')
                    ->where('id', $id)
                    ->pluck('sack_weight')
                    ->first();
                $checkDataDetailLabel = DB::table('label_details')
                    ->where('berat_sak', $newWeight)
                    ->first();
                $checkDataDetailProduction = DB::table('production_details')
                    ->where('berat_sak_tf', $newWeight)
                    ->first();
                $checkDataCracking = DB::table('crackings')
                    ->where('berat_sak_tf_cracking', $newWeight)
                    ->first();
                if (!$checkDataDetailLabel && !$checkDataDetailProduction && !$checkDataCracking) {
                    DB::table('histories')->insert([
                        'name_history' => 'Delete Sack Weight',
                        'content_history' => 'Hapus Berat Sak - ' . $newWeight . ' Kg',
                        'alert_history' => 'danger',
                        'action_history' => 'trash',
                        'status' => 1,
                        'created_by' => Auth::user()->id,
                        'created_at' => Carbon::now(),
                        'updated_by' => Auth::user()->id,
                        'updated_at' => Carbon::now(),
                    ]);
                    $deleteSackWeight = DB::table('sack_weights')
                        ->where('id', $id)
                        ->delete();
                    /* $deleteSackWeight = DB::table('sack_weights')
                    ->where('id', $id)
                    ->update(array(
                        'status'=>0,
                        'updated_by'=>Auth::user()->id,
                        'updated_at'=>Carbon::now()
                    )); */
                    if ($deleteSackWeight) {
                        return json_encode(['code' => 1, 'message' => 'Hapus Berat Sak berhasil. <br> Berat: ' . $newWeight . ' Kg']);
                    } else {
                        return json_encode(['code' => 0, 'message' => 'Berat Sak ' . $newWeight . ' Kg gagal diupdate, mohon isikan dengan sekali lagi.']);
                    }
                } elseif ($checkDataDetailLabel) {
                    return json_encode(['code' => 2, 'message' => 'Berat Sak ' . $newWeight . ' Kg sedang digunakan di Detail Label.']);
                } elseif ($checkDataDetailProduction) {
                    return json_encode(['code' => 2, 'message' => 'Berat Sak ' . $newWeight . ' Kg sedang digunakan di Detail Transfer.']);
                } elseif ($checkDataCracking) {
                    return json_encode(['code' => 2, 'message' => 'Berat Sak ' . $newWeight . ' Kg sedang digunakan di Cracking.']);
                } else {
                    return json_encode(['code' => 2, 'message' => 'Berat Sak ' . $newWeight . ' Kg sedang digunakan di Data Lain.']);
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
