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

class ProductionController extends Controller
{
    public function role()
    {
        if (Auth::user()->role == 'SA' || Auth::user()->role == 'FIN' || Auth::user()->role == 'MO' || Auth::user()->role == 'HRD' || Auth::user()->role == 'AUD' || Auth::user()->role == 'KW' || Auth::user()->role == 'AWH' || Auth::user()->role == 'KP' || Auth::user()->role == 'SP') {
            return 'grant';
        } elseif (Auth::user()->role == 'AP') {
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
            return view('produksi/transfer-produksi/transfer-produksi', compact('firstName', 'lastName'));
        } elseif ($this->role() == 'redirect') {
            return redirect()
                ->route('dashboard')
                ->with('warning', 'Anda tidak diperbolehkan masuk ke Transfer Produksi!');
        } else {
            Auth::Logout();
            return redirect()
                ->route('auth-login')
                ->with('info', 'Akun Anda tidak diperbolehkan masuk kedalam sistem.');
        }
    }

    public function get_count_trf_production(Request $request)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $countTotalProductions = DB::table('productions')->count();
                if ($countTotalProductions) {
                    return json_encode(['code' => 1, 'count' => $countTotalProductions]);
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
                ->with('warning', 'Anda tidak diperbolehkan masuk ke Transfer Produksi!');
        } else {
            Auth::Logout();
            return redirect()
                ->route('auth-login')
                ->with('info', 'Akun Anda tidak diperbolehkan masuk kedalam sistem.');
        }
    }

    public function get_shift(Request $request)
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
                ->with('warning', 'Anda tidak diperbolehkan masuk ke Transfer Produksi!');
        } else {
            Auth::Logout();
            return redirect()
                ->route('auth-login')
                ->with('info', 'Akun Anda tidak diperbolehkan masuk kedalam sistem.');
        }
    }

    public function get_label(Request $request)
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
                ->with('warning', 'Anda tidak diperbolehkan masuk ke Transfer Produksi!');
        } else {
            Auth::Logout();
            return redirect()
                ->route('auth-login')
                ->with('info', 'Akun Anda tidak diperbolehkan masuk kedalam sistem.');
        }
    }

    public function get_all_trf_production(Request $request)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $dataTransferProduction = DB::table('productions')
                    ->join('shifts', 'shifts.id', 'productions.shift')
                    ->join('users as users1', 'users1.id', 'productions.created_by')
                    ->join('labels', 'labels.id', 'productions.id_label')
                    ->select('productions.id', 'productions.id_label', 'productions.tanggal_permintaan', 'labels.label as labels', 'shifts.shift', 'productions.jumlah_permintaan', 'productions.created_at', 'users1.name as created_by');
                return Datatables::of($dataTransferProduction)
                    ->addIndexColumn()
                    ->addColumn('tanggal_permintaan', function ($row) {
                        $dataTransferProduction['tanggal_permintaan'] = $row->tanggal_permintaan;
                        return view('components.production.transfer-production.tanggal-permintaan', $dataTransferProduction);
                    })
                    ->addColumn('label', function ($row) {
                        $dataTransferProduction['labels'] = $row->labels;
                        return view('components.production.transfer-production.label', $dataTransferProduction);
                    })
                    ->addColumn('shift', function ($row) {
                        $dataTransferProduction['shift'] = $row->shift;
                        return view('components.production.transfer-production.shift', $dataTransferProduction);
                    })
                    ->addColumn('jumlah_permintaan', function ($row) {
                        $dataTransferProduction['jumlah_permintaan'] = $row->jumlah_permintaan;
                        return view('components.production.transfer-production.jumlah-permintaan', $dataTransferProduction);
                    })
                    ->addColumn('keterangan', function ($row) {
                        $dataTransferProduction['created_by'] = $row->created_by;
                        $dataTransferProduction['created_at'] = $row->created_at;
                        return view('components.production.transfer-production.date', $dataTransferProduction);
                    })
                    ->addColumn('action', function ($row) {
                        $dataTransferProduction['id'] = $row->id;
                        $dataTransferProduction['id_label'] = $row->id_label;
                        $dataTransferProduction['tanggal_permintaan'] = $row->tanggal_permintaan;
                        $dataTransferProduction['labels'] = $row->labels;
                        $dataTransferProduction['shift'] = $row->shift;
                        $dataTransferProduction['jumlah_permintaan'] = $row->jumlah_permintaan;
                        return view('components.production.transfer-production.button-action', $dataTransferProduction);
                    })
                    ->rawColumns(['label', 'berat_estimasi', 'keterangan', 'action'])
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
                ->with('warning', 'Anda tidak diperbolehkan masuk ke Transfer Produksi!');
        } else {
            Auth::Logout();
            return redirect()
                ->route('auth-login')
                ->with('info', 'Akun Anda tidak diperbolehkan masuk kedalam sistem.');
        }
    }

    public function get_today_trf_production(Request $request)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $dataTransferProduction = DB::table('productions')
                    ->join('shifts', 'shifts.id', 'productions.shift')
                    ->join('users as users1', 'users1.id', 'productions.created_by')
                    ->join('labels', 'labels.id', 'productions.id_label')
                    ->where('productions.created_at', '>=', Carbon::now()->today())
                    ->select('productions.id', 'productions.id_label', 'productions.tanggal_permintaan', 'labels.label as labels', 'shifts.shift', 'productions.jumlah_permintaan', 'productions.created_at', 'users1.name as created_by');
                return Datatables::of($dataTransferProduction)
                    ->addIndexColumn()
                    ->addColumn('tanggal_permintaan', function ($row) {
                        $dataTransferProduction['tanggal_permintaan'] = $row->tanggal_permintaan;
                        return view('components.production.transfer-production.tanggal-permintaan', $dataTransferProduction);
                    })
                    ->addColumn('label', function ($row) {
                        $dataTransferProduction['labels'] = $row->labels;
                        return view('components.production.transfer-production.label', $dataTransferProduction);
                    })
                    ->addColumn('shift', function ($row) {
                        $dataTransferProduction['shift'] = $row->shift;
                        return view('components.production.transfer-production.shift', $dataTransferProduction);
                    })
                    ->addColumn('jumlah_permintaan', function ($row) {
                        $dataTransferProduction['jumlah_permintaan'] = $row->jumlah_permintaan;
                        return view('components.production.transfer-production.jumlah-permintaan', $dataTransferProduction);
                    })
                    ->addColumn('keterangan', function ($row) {
                        $dataTransferProduction['created_by'] = $row->created_by;
                        $dataTransferProduction['created_at'] = $row->created_at;
                        return view('components.production.transfer-production.date', $dataTransferProduction);
                    })
                    ->addColumn('action', function ($row) {
                        $dataTransferProduction['id'] = $row->id;
                        $dataTransferProduction['id_label'] = $row->id_label;
                        $dataTransferProduction['tanggal_permintaan'] = $row->tanggal_permintaan;
                        $dataTransferProduction['labels'] = $row->labels;
                        $dataTransferProduction['shift'] = $row->shift;
                        $dataTransferProduction['jumlah_permintaan'] = $row->jumlah_permintaan;
                        return view('components.production.transfer-production.button-action', $dataTransferProduction);
                    })
                    ->rawColumns(['label', 'berat_estimasi', 'keterangan', 'action'])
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
                ->with('warning', 'Anda tidak diperbolehkan masuk ke Transfer Produksi!');
        } else {
            Auth::Logout();
            return redirect()
                ->route('auth-login')
                ->with('info', 'Akun Anda tidak diperbolehkan masuk kedalam sistem.');
        }
    }

    public function get_yesterday_trf_production(Request $request)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $dataTransferProduction = DB::table('productions')
                    ->join('shifts', 'shifts.id', 'productions.shift')
                    ->join('users as users1', 'users1.id', 'productions.created_by')
                    ->join('labels', 'labels.id', 'productions.id_label')
                    ->where('productions.created_at', '>=', Carbon::now()->yesterday())
                    ->select('productions.id', 'productions.id_label', 'productions.tanggal_permintaan', 'labels.label as labels', 'shifts.shift', 'productions.jumlah_permintaan', 'productions.created_at', 'users1.name as created_by');
                return Datatables::of($dataTransferProduction)
                    ->addIndexColumn()
                    ->addColumn('tanggal_permintaan', function ($row) {
                        $dataTransferProduction['tanggal_permintaan'] = $row->tanggal_permintaan;
                        return view('components.production.transfer-production.tanggal-permintaan', $dataTransferProduction);
                    })
                    ->addColumn('label', function ($row) {
                        $dataTransferProduction['labels'] = $row->labels;
                        return view('components.production.transfer-production.label', $dataTransferProduction);
                    })
                    ->addColumn('shift', function ($row) {
                        $dataTransferProduction['shift'] = $row->shift;
                        return view('components.production.transfer-production.shift', $dataTransferProduction);
                    })
                    ->addColumn('jumlah_permintaan', function ($row) {
                        $dataTransferProduction['jumlah_permintaan'] = $row->jumlah_permintaan;
                        return view('components.production.transfer-production.jumlah-permintaan', $dataTransferProduction);
                    })
                    ->addColumn('keterangan', function ($row) {
                        $dataTransferProduction['created_by'] = $row->created_by;
                        $dataTransferProduction['created_at'] = $row->created_at;
                        return view('components.production.transfer-production.date', $dataTransferProduction);
                    })
                    ->addColumn('action', function ($row) {
                        $dataTransferProduction['id'] = $row->id;
                        $dataTransferProduction['id_label'] = $row->id_label;
                        $dataTransferProduction['tanggal_permintaan'] = $row->tanggal_permintaan;
                        $dataTransferProduction['labels'] = $row->labels;
                        $dataTransferProduction['shift'] = $row->shift;
                        $dataTransferProduction['jumlah_permintaan'] = $row->jumlah_permintaan;
                        return view('components.production.transfer-production.button-action', $dataTransferProduction);
                    })
                    ->rawColumns(['label', 'berat_estimasi', 'keterangan', 'action'])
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
                ->with('warning', 'Anda tidak diperbolehkan masuk ke Transfer Produksi!');
        } else {
            Auth::Logout();
            return redirect()
                ->route('auth-login')
                ->with('info', 'Akun Anda tidak diperbolehkan masuk kedalam sistem.');
        }
    }
    public function get_weekly_trf_production(Request $request)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $dataTransferProduction = DB::table('productions')
                    ->join('shifts', 'shifts.id', 'productions.shift')
                    ->join('users as users1', 'users1.id', 'productions.created_by')
                    ->join('labels', 'labels.id', 'productions.id_label')
                    ->whereBetween('productions.created_at', [Carbon::now()->startOfWeek(), Carbon::now()->endOfWeek()])
                    ->select('productions.id', 'productions.id_label', 'productions.tanggal_permintaan', 'labels.label as labels', 'shifts.shift', 'productions.jumlah_permintaan', 'productions.created_at', 'users1.name as created_by');
                return Datatables::of($dataTransferProduction)
                    ->addIndexColumn()
                    ->addColumn('tanggal_permintaan', function ($row) {
                        $dataTransferProduction['tanggal_permintaan'] = $row->tanggal_permintaan;
                        return view('components.production.transfer-production.tanggal-permintaan', $dataTransferProduction);
                    })
                    ->addColumn('label', function ($row) {
                        $dataTransferProduction['labels'] = $row->labels;
                        return view('components.production.transfer-production.label', $dataTransferProduction);
                    })
                    ->addColumn('shift', function ($row) {
                        $dataTransferProduction['shift'] = $row->shift;
                        return view('components.production.transfer-production.shift', $dataTransferProduction);
                    })
                    ->addColumn('jumlah_permintaan', function ($row) {
                        $dataTransferProduction['jumlah_permintaan'] = $row->jumlah_permintaan;
                        return view('components.production.transfer-production.jumlah-permintaan', $dataTransferProduction);
                    })
                    ->addColumn('keterangan', function ($row) {
                        $dataTransferProduction['created_by'] = $row->created_by;
                        $dataTransferProduction['created_at'] = $row->created_at;
                        return view('components.production.transfer-production.date', $dataTransferProduction);
                    })
                    ->addColumn('action', function ($row) {
                        $dataTransferProduction['id'] = $row->id;
                        $dataTransferProduction['id_label'] = $row->id_label;
                        $dataTransferProduction['tanggal_permintaan'] = $row->tanggal_permintaan;
                        $dataTransferProduction['labels'] = $row->labels;
                        $dataTransferProduction['shift'] = $row->shift;
                        $dataTransferProduction['jumlah_permintaan'] = $row->jumlah_permintaan;
                        return view('components.production.transfer-production.button-action', $dataTransferProduction);
                    })
                    ->rawColumns(['label', 'berat_estimasi', 'keterangan', 'action'])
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
                ->with('warning', 'Anda tidak diperbolehkan masuk ke Transfer Produksi!');
        } else {
            Auth::Logout();
            return redirect()
                ->route('auth-login')
                ->with('info', 'Akun Anda tidak diperbolehkan masuk kedalam sistem.');
        }
    }

    public function get_monthly_trf_production(Request $request)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $dataTransferProduction = DB::table('productions')
                    ->join('shifts', 'shifts.id', 'productions.shift')
                    ->join('users as users1', 'users1.id', 'productions.created_by')
                    ->join('labels', 'labels.id', 'productions.id_label')
                    ->whereBetween('productions.created_at', [Carbon::now()->startOfMonth(), Carbon::now()->endOfMonth()])
                    ->select('productions.id', 'productions.id_label', 'productions.tanggal_permintaan', 'labels.label as labels', 'shifts.shift', 'productions.jumlah_permintaan', 'productions.created_at', 'users1.name as created_by');
                return Datatables::of($dataTransferProduction)
                    ->addIndexColumn()
                    ->addColumn('tanggal_permintaan', function ($row) {
                        $dataTransferProduction['tanggal_permintaan'] = $row->tanggal_permintaan;
                        return view('components.production.transfer-production.tanggal-permintaan', $dataTransferProduction);
                    })
                    ->addColumn('label', function ($row) {
                        $dataTransferProduction['labels'] = $row->labels;
                        return view('components.production.transfer-production.label', $dataTransferProduction);
                    })
                    ->addColumn('shift', function ($row) {
                        $dataTransferProduction['shift'] = $row->shift;
                        return view('components.production.transfer-production.shift', $dataTransferProduction);
                    })
                    ->addColumn('jumlah_permintaan', function ($row) {
                        $dataTransferProduction['jumlah_permintaan'] = $row->jumlah_permintaan;
                        return view('components.production.transfer-production.jumlah-permintaan', $dataTransferProduction);
                    })
                    ->addColumn('keterangan', function ($row) {
                        $dataTransferProduction['created_by'] = $row->created_by;
                        $dataTransferProduction['created_at'] = $row->created_at;
                        return view('components.production.transfer-production.date', $dataTransferProduction);
                    })
                    ->addColumn('action', function ($row) {
                        $dataTransferProduction['id'] = $row->id;
                        $dataTransferProduction['id_label'] = $row->id_label;
                        $dataTransferProduction['tanggal_permintaan'] = $row->tanggal_permintaan;
                        $dataTransferProduction['labels'] = $row->labels;
                        $dataTransferProduction['shift'] = $row->shift;
                        $dataTransferProduction['jumlah_permintaan'] = $row->jumlah_permintaan;
                        return view('components.production.transfer-production.button-action', $dataTransferProduction);
                    })
                    ->rawColumns(['label', 'berat_estimasi', 'keterangan', 'action'])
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
                ->with('warning', 'Anda tidak diperbolehkan masuk ke Transfer Produksi!');
        } else {
            Auth::Logout();
            return redirect()
                ->route('auth-login')
                ->with('info', 'Akun Anda tidak diperbolehkan masuk kedalam sistem.');
        }
    }
    public function create_trf_production(Request $request)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $demand = $request['jumlah_permintaan'];
                $totalDemand = Str::squish($demand);
                $date = $request['tanggal_permintaan'];
                $id_label = $request['label'];
                $shift = $request['shift'];
                if ($demand != null || $date != null || $id_label != null || $shift != null) {
                    if (!str_contains($totalDemand, ' ')) {
                        $label = DB::table('labels')
                            ->where('labels.id', $id_label)
                            ->pluck('labels.label')
                            ->first();
                        $addTransferProduction = DB::table('productions')->insert([
                            'tanggal_permintaan' => $date,
                            'id_label' => $id_label,
                            'shift' => $shift,
                            'jumlah_permintaan' => $totalDemand,
                            'status' => 1,
                            'created_by' => Auth::user()->id,
                            'created_at' => Carbon::now(),
                            'updated_by' => Auth::user()->id,
                            'updated_at' => Carbon::now(),
                        ]);
                        DB::table('histories')->insert([
                            'name_history' => 'Add Transfer Production',
                            'content_history' => 'Tambah Transfer Produksi. ' . $label . ' - ' . $date,
                            'alert_history' => 'success',
                            'action_history' => 'plus',
                            'status' => 1,
                            'created_by' => Auth::user()->id,
                            'created_at' => Carbon::now(),
                            'updated_by' => Auth::user()->id,
                            'updated_at' => Carbon::now(),
                        ]);
                        if ($addTransferProduction) {
                            return json_encode(['code' => 1, 'message' => 'Transfer Produksi berhasil dibuat. ' . $label . ' - ' . $date]);
                        } else {
                            return json_encode(['code' => 0, 'message' => 'Transfer Produksi ' . $label . ' - ' . $date . ' gagal dibuat, mohon coba lagi.']);
                        }
                    } else {
                        return json_encode(['code' => 0, 'message' => 'Transfer Produksi gagal dibuat, mohon coba lagi. Error: Tidak diijinkan angka dengan spasi.']);
                    }
                } else {
                    return json_encode(['code' => 0, 'message' => 'Transfer Produksi gagal dibuat, Data Tidak Boleh Kosong!']);
                }
            } else {
                return redirect()
                    ->back()
                    ->with('danger', 'Akses tidak diijinkan!');
            }
        } elseif ($this->role() == 'redirect') {
            return redirect()
                ->route('dashboard')
                ->with('warning', 'Anda tidak diperbolehkan masuk ke Transfer Produksi!');
        } else {
            Auth::Logout();
            return redirect()
                ->route('auth-login')
                ->with('info', 'Akun Anda tidak diperbolehkan masuk kedalam sistem.');
        }
    }

    public function update_trf_production(Request $request, $id)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $demand = $request['jumlah_permintaan'];
                $totalDemand = Str::squish($demand);
                $date = $request['tanggal_permintaan'];
                $id_label = $request['label'];
                $shift = $request['shift'];
                if ($demand != null || $date != null || $id_label != null || $shift != null) {
                    if (!str_contains($totalDemand, ' ')) {
                        $label = DB::table('labels')
                            ->where('labels.id', $id_label)
                            ->pluck('labels.label')
                            ->first();
                        $editTransferProduction = DB::table('productions')
                            ->where('id', $id)
                            ->orWhere('id', $request['id'])
                            ->update([
                                'tanggal_permintaan' => $date,
                                'id_label' => $id_label,
                                'shift' => $shift,
                                'jumlah_permintaan' => $totalDemand,
                                'created_by' => Auth::user()->id,
                                'created_at' => Carbon::now(),
                                'updated_by' => Auth::user()->id,
                                'updated_at' => Carbon::now(),
                            ]);
                        DB::table('histories')->insert([
                            'name_history' => 'Update Transfer Production',
                            'content_history' => 'Edit Transfer Produksi Berhasil ' . $label . ' - ' . $date,
                            'alert_history' => 'warning',
                            'action_history' => 'edit',
                            'status' => 1,
                            'created_by' => Auth::user()->id,
                            'created_at' => Carbon::now(),
                            'updated_by' => Auth::user()->id,
                            'updated_at' => Carbon::now(),
                        ]);
                        if ($editTransferProduction) {
                            return json_encode(['code' => 1, 'message' => 'Transfer Produksi berhasil diupdate. ' . $label . ' - ' . $date]);
                        } else {
                            return json_encode(['code' => 0, 'message' => 'Transfer Produksi ' . $label . ' - ' . $date . ' gagal diupdate, mohon coba lagi.']);
                        }
                    } else {
                        return json_encode(['code' => 0, 'message' => 'Transfer Produksi gagal dibuat, mohon coba lagi. Error: Tidak diijinkan angka dengan spasi.']);
                    }
                } else {
                    return json_encode(['code' => 0, 'message' => 'Transfer Produksi gagal dibuat, Data Tidak Boleh Kosong!']);
                }
            } else {
                return redirect()
                    ->back()
                    ->with('danger', 'Akses tidak diijinkan!');
            }
        } elseif ($this->role() == 'redirect') {
            return redirect()
                ->route('dashboard')
                ->with('warning', 'Anda tidak diperbolehkan masuk ke Transfer Produksi!');
        } else {
            Auth::Logout();
            return redirect()
                ->route('auth-login')
                ->with('info', 'Akun Anda tidak diperbolehkan masuk kedalam sistem.');
        }
    }

    public function delete_trf_production(Request $request, $id)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $newDataId = DB::table('productions')
                    ->where('id', $id)
                    ->pluck('tanggal_permintaan')
                    ->first();
                $newDataLabel = DB::table('productions')
                    ->where('id', $id)
                    ->pluck('id_label')
                    ->first();
                $pluck_label = DB::table('labels')
                    ->where('labels.id', $newDataLabel)
                    ->pluck('labels.label')
                    ->first();
                $checkDataDetailProduction = DB::table('production_details')
                    ->where('id_production', $id)
                    ->first();
                $checkDataPreCracking = DB::table('pre_crackings')
                    ->where('id_production', $id)
                    ->first();
                $checkDataCracking = DB::table('crackings')
                    ->where('id_production', $id)
                    ->first();
                $checkDataShareLine = DB::table('share_lines')
                    ->where('id_production', $id)
                    ->first();
                $checkDataSorting = DB::table('sortings')
                    ->where('id_production', $id)
                    ->first();
                $checkDataCutting = DB::table('cuttings')
                    ->where('id_production', $id)
                    ->first();
                $checkDataReprocess = DB::table('reprocesses')
                    ->where('id_production', $id)
                    ->first();
                $checkDataUV = DB::table('ultraviolets')
                    ->where('id_production', $id)
                    ->first();
                if (!$checkDataDetailProduction && !$checkDataPreCracking && !$checkDataCracking && !$checkDataShareLine && !$checkDataSorting && !$checkDataCutting && !$checkDataReprocess && !$checkDataUV) {
                    $deleteTransferProduction = DB::table('productions')
                        ->where('productions.id', $id)
                        ->delete();
                    DB::table('histories')->insert([
                        'name_history' => 'Delete Transfer Production',
                        'content_history' => 'Hapus Transfer Produksi Berhasil - ' . $newDataId,
                        'alert_history' => 'danger',
                        'action_history' => 'trash',
                        'status' => 1,
                        'created_by' => Auth::user()->id,
                        'created_at' => Carbon::now(),
                        'updated_by' => Auth::user()->id,
                        'updated_at' => Carbon::now(),
                    ]);
                    if ($deleteTransferProduction) {
                        return json_encode(['code' => 1, 'message' => 'Transfer Produksi berhasil dihapus. ' . $newDataId]);
                    } else {
                        return json_encode(['code' => 0, 'message' => 'Transfer Produksi ' . $newDataId . ' gagal dihapus, mohon coba lagi.']);
                    }
                } elseif ($checkDataDetailProduction) {
                    return json_encode(['code' => 2, 'message' => 'Produksi ' . $newDataId . ' dengan Label ' . $pluck_label . ' <br> Terhubung di Detail Produksi.']);
                } elseif ($checkDataPreCracking) {
                    return json_encode(['code' => 2, 'message' => 'Produksi ' . $newDataId . ' dengan Label ' . $pluck_label . ' <br> Terhubung di Pre Cracking.']);
                } elseif ($checkDataCracking) {
                    return json_encode(['code' => 2, 'message' => 'Produksi ' . $newDataId . ' dengan Label ' . $pluck_label . ' <br> Terhubung di Cracking.']);
                } elseif ($checkDataShareLine) {
                    return json_encode(['code' => 2, 'message' => 'Produksi ' . $newDataId . ' dengan Label ' . $pluck_label . ' <br> Terhubung di Share Line.']);
                } elseif ($checkDataSorting) {
                    return json_encode(['code' => 2, 'message' => 'Produksi ' . $newDataId . ' dengan Label ' . $pluck_label . ' <br> Terhubung di Sortir.']);
                } elseif ($checkDataCutting) {
                    return json_encode(['code' => 2, 'message' => 'Produksi ' . $newDataId . ' dengan Label ' . $pluck_label . ' <br> Terhubung di Cutting.']);
                } elseif ($checkDataReprocess) {
                    return json_encode(['code' => 2, 'message' => 'Produksi ' . $newDataId . ' dengan Label ' . $pluck_label . ' <br> Terhubung di Reproses.']);
                } elseif ($checkDataUV) {
                    return json_encode(['code' => 2, 'message' => 'Produksi ' . $newDataId . ' dengan Label ' . $pluck_label . ' <br> Terhubung di Ultraviolet.']);
                } else {
                    return json_encode(['code' => 2, 'message' => 'Produksi ' . $newDataId . ' dengan Label ' . $pluck_label . ' <br> Terhubung di Data Lain.']);
                }
            } else {
                return redirect()
                    ->back()
                    ->with('danger', 'Akses tidak diijinkan!');
            }
        } elseif ($this->role() == 'redirect') {
            return redirect()
                ->route('dashboard')
                ->with('warning', 'Anda tidak diperbolehkan masuk ke Transfer Produksi!');
        } else {
            Auth::Logout();
            return redirect()
                ->route('auth-login')
                ->with('info', 'Akun Anda tidak diperbolehkan masuk kedalam sistem.');
        }
    }

    /* Undefined */

    public function next_step2()
    {
        $initialsName = Auth::user()->name;
        $name_array = explode(' ', trim($initialsName));
        $firstName = $name_array[0];
        $lastName = $name_array[count($name_array) - 1];
        return view('produksi/step-2', compact('firstName', 'lastName'));
    }

    public function proses_kemas()
    {
        $initialsName = Auth::user()->name;
        $name_array = explode(' ', trim($initialsName));
        $firstName = $name_array[0];
        $lastName = $name_array[count($name_array) - 1];
        return view('produksi/proses-kemas', compact('firstName', 'lastName'));
    }

    public function report_production()
    {
        $initialsName = Auth::user()->name;
        $name_array = explode(' ', trim($initialsName));
        $firstName = $name_array[0];
        $lastName = $name_array[count($name_array) - 1];
        return view('produksi/report-harian-produksi', compact('firstName', 'lastName'));
    }

    public function report_detail_production()
    {
        $initialsName = Auth::user()->name;
        $name_array = explode(' ', trim($initialsName));
        $firstName = $name_array[0];
        $lastName = $name_array[count($name_array) - 1];
        return view('produksi/report-detail-produksi', compact('firstName', 'lastName'));
    }

    public function detail_line()
    {
        $initialsName = Auth::user()->name;
        $name_array = explode(' ', trim($initialsName));
        $firstName = $name_array[0];
        $lastName = $name_array[count($name_array) - 1];
        return view('produksi/detail-line', compact('firstName', 'lastName'));
    }

    public function detail_production()
    {
        $initialsName = Auth::user()->name;
        $name_array = explode(' ', trim($initialsName));
        $firstName = $name_array[0];
        $lastName = $name_array[count($name_array) - 1];
        return view('produksi/detail-produksi', compact('firstName', 'lastName'));
    }
}
