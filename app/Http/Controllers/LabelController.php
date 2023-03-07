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

class LabelController extends Controller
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
            return view('label/label-print', compact('firstName', 'lastName'));
        } elseif ($this->role() == 'redirect') {
            return redirect()
                ->route('transfer-produksi')
                ->with('warning', 'Anda tidak diperbolehkan masuk ke Incoming Bahan Baku!');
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
                $tags = DB::table('productions')
                    ->select('labels.*')
                    ->where('labels.label', 'LIKE', "%$term%")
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
                ->route('transfer-produksi')
                ->with('warning', 'Anda tidak diperbolehkan masuk ke Incoming Bahan Baku!');
        } else {
            Auth::Logout();
            return redirect()
                ->route('auth-login')
                ->with('info', 'Akun Anda tidak diperbolehkan masuk kedalam sistem.');
        }
    }

    public function get_count_label_print(Request $request)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $countTotalLabel = DB::table('labels')
                    ->where('status', 1)
                    ->count();
                if ($countTotalLabel) {
                    return json_encode(['code' => 1, 'count' => $countTotalLabel]);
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
                ->with('warning', 'Anda tidak diperbolehkan masuk ke Incoming Bahan Baku!');
        } else {
            Auth::Logout();
            return redirect()
                ->route('auth-login')
                ->with('info', 'Akun Anda tidak diperbolehkan masuk kedalam sistem.');
        }
    }

    public function get_raw_material(Request $request)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $term = trim($request->q);
                if (empty($term)) {
                    $tags = DB::table('raw_materials')
                        ->select('raw_materials.*')
                        ->where('raw_materials.status', 1)
                        ->get();
                    $formatted_tags = [];
                    foreach ($tags as $tag) {
                        $formatted_tags[] = ['id' => $tag->kode_bahan_baku, 'text' => $tag->kode_bahan_baku . ' - ' . $tag->nama_bahan_baku];
                    }
                    return response()->json($formatted_tags);
                }
                $tags = DB::table('raw_materials')
                    ->select('raw_materials.*')
                    ->where('raw_materials.status', 1)
                    ->where('raw_materials.nama_bahan_baku', 'LIKE', "%$term%")
                    ->orWhere('raw_materials.kode_bahan_baku', 'LIKE', "%$term%")
                    ->get();
                $formatted_tags = [];
                foreach ($tags as $tag) {
                    $formatted_tags[] = ['id' => $tag->kode_bahan_baku, 'text' => $tag->kode_bahan_baku . ' - ' . $tag->nama_bahan_baku];
                }
                return response()->json($formatted_tags);
            } else {
                return redirect()
                    ->back()
                    ->with('danger', 'Akses tidak diijinkan!');
            }
        } elseif ($this->role() == 'redirect') {
            return redirect()
                ->route('transfer-produksi')
                ->with('warning', 'Anda tidak diperbolehkan masuk ke Incoming Bahan Baku!');
        } else {
            Auth::Logout();
            return redirect()
                ->route('auth-login')
                ->with('info', 'Akun Anda tidak diperbolehkan masuk kedalam sistem.');
        }
    }

    public function get_supplier(Request $request)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $term = trim($request->q);
                if (empty($term)) {
                    $tags = DB::table('suppliers')
                        ->select('suppliers.*')
                        ->where('suppliers.status', 1)
                        ->get();
                    $formatted_tags = [];
                    foreach ($tags as $tag) {
                        $formatted_tags[] = ['id' => $tag->kode_supplier, 'text' => $tag->kode_supplier . ' - ' . $tag->nama_supplier];
                    }
                    return response()->json($formatted_tags);
                }
                $tags = DB::table('suppliers')
                    ->select('suppliers.*')
                    ->where('suppliers.status', 1)
                    ->where('suppliers.nama_supplier', 'LIKE', "%$term%")
                    ->orWhere('suppliers.kode_supplier', 'LIKE', "%$term%")
                    ->get();
                $formatted_tags = [];
                foreach ($tags as $tag) {
                    $formatted_tags[] = ['id' => $tag->kode_supplier, 'text' => $tag->kode_supplier . ' - ' . $tag->nama_supplier];
                }
                return response()->json($formatted_tags);
            } else {
                return redirect()
                    ->back()
                    ->with('danger', 'Akses tidak diijinkan!');
            }
        } elseif ($this->role() == 'redirect') {
            return redirect()
                ->route('transfer-produksi')
                ->with('warning', 'Anda tidak diperbolehkan masuk ke Incoming Bahan Baku!');
        } else {
            Auth::Logout();
            return redirect()
                ->route('auth-login')
                ->with('info', 'Akun Anda tidak diperbolehkan masuk kedalam sistem.');
        }
    }

    public function get_all_label_print(Request $request)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $dataLabel = DB::table('labels')
                    ->join('users as users1', 'users1.id', 'labels.created_by')
                    ->join('raw_materials', 'raw_materials.id', 'labels.id_bahan_baku')
                    ->join('suppliers', 'suppliers.id', 'labels.id_supplier')
                    ->select('labels.id', 'labels.label', 'labels.label_barcode', 'labels.berat_estimasi', 'labels.no_po', 'raw_materials.nama_bahan_baku', 'raw_materials.kode_bahan_baku', 'suppliers.nama_supplier', 'suppliers.kode_supplier', 'labels.created_at', 'users1.name as created_by')
                    ->where('labels.status', 1);
                return Datatables::of($dataLabel)
                    ->addIndexColumn()
                    ->addColumn('label', function ($row) {
                        $dataLabel['label'] = $row->label;
                        return view('components.label.label', $dataLabel);
                    })
                    ->addColumn('berat_estimasi', function ($row) {
                        $dataLabel['berat_estimasi'] = $row->berat_estimasi;
                        return view('components.label.berat-estimasi', $dataLabel);
                    })
                    ->addColumn('keterangan', function ($row) {
                        $dataLabel['created_by'] = $row->created_by;
                        $dataLabel['created_at'] = $row->created_at;
                        return view('components.label.date', $dataLabel);
                    })
                    ->addColumn('action', function ($row) {
                        $dataLabel['id'] = $row->id;
                        $dataLabel['label'] = $row->label;
                        $dataLabel['label_barcode'] = $row->label_barcode;
                        $dataLabel['berat_estimasi'] = $row->berat_estimasi;
                        $dataLabel['no_po'] = $row->no_po;
                        $dataLabel['nama_bahan_baku'] = $row->nama_bahan_baku;
                        $dataLabel['kode_bahan_baku'] = $row->kode_bahan_baku;
                        $dataLabel['nama_supplier'] = $row->nama_supplier;
                        $dataLabel['kode_supplier'] = $row->kode_supplier;
                        return view('components.label.button-action', $dataLabel);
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
                ->route('transfer-produksi')
                ->with('warning', 'Anda tidak diperbolehkan masuk ke Incoming Bahan Baku!');
        } else {
            Auth::Logout();
            return redirect()
                ->route('auth-login')
                ->with('info', 'Akun Anda tidak diperbolehkan masuk kedalam sistem.');
        }
    }

    public function get_today_label_print(Request $request)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $dataLabel = DB::table('labels')
                    ->join('users as users1', 'users1.id', 'labels.created_by')
                    ->join('raw_materials', 'raw_materials.id', 'labels.id_bahan_baku')
                    ->join('suppliers', 'suppliers.id', 'labels.id_supplier')
                    ->select('labels.id', 'labels.label', 'labels.label_barcode', 'labels.berat_estimasi', 'labels.no_po', 'raw_materials.nama_bahan_baku', 'raw_materials.kode_bahan_baku', 'suppliers.nama_supplier', 'suppliers.kode_supplier', 'labels.created_at', 'users1.name as created_by')
                    ->where('labels.status', 1)
                    ->where('labels.created_at', '>=', Carbon::now()->today());
                return Datatables::of($dataLabel)
                    ->addIndexColumn()
                    ->addColumn('label', function ($row) {
                        $dataLabel['label'] = $row->label;
                        return view('components.label.label', $dataLabel);
                    })
                    ->addColumn('berat_estimasi', function ($row) {
                        $dataLabel['berat_estimasi'] = $row->berat_estimasi;
                        return view('components.label.berat-estimasi', $dataLabel);
                    })
                    ->addColumn('keterangan', function ($row) {
                        $dataLabel['created_by'] = $row->created_by;
                        $dataLabel['created_at'] = $row->created_at;
                        return view('components.label.date', $dataLabel);
                    })
                    ->addColumn('action', function ($row) {
                        $dataLabel['id'] = $row->id;
                        $dataLabel['label'] = $row->label;
                        $dataLabel['label_barcode'] = $row->label_barcode;
                        $dataLabel['berat_estimasi'] = $row->berat_estimasi;
                        $dataLabel['no_po'] = $row->no_po;
                        $dataLabel['nama_bahan_baku'] = $row->nama_bahan_baku;
                        $dataLabel['kode_bahan_baku'] = $row->kode_bahan_baku;
                        $dataLabel['nama_supplier'] = $row->nama_supplier;
                        $dataLabel['kode_supplier'] = $row->kode_supplier;
                        return view('components.label.button-action', $dataLabel);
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
                ->route('transfer-produksi')
                ->with('warning', 'Anda tidak diperbolehkan masuk ke Incoming Bahan Baku!');
        } else {
            Auth::Logout();
            return redirect()
                ->route('auth-login')
                ->with('info', 'Akun Anda tidak diperbolehkan masuk kedalam sistem.');
        }
    }

    public function get_weekly_label_print(Request $request)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $dataLabel = DB::table('labels')
                    ->join('users as users1', 'users1.id', 'labels.created_by')
                    ->join('raw_materials', 'raw_materials.id', 'labels.id_bahan_baku')
                    ->join('suppliers', 'suppliers.id', 'labels.id_supplier')
                    ->select('labels.id', 'labels.label', 'labels.label_barcode', 'labels.berat_estimasi', 'labels.no_po', 'raw_materials.nama_bahan_baku', 'raw_materials.kode_bahan_baku', 'suppliers.nama_supplier', 'suppliers.kode_supplier', 'labels.created_at', 'users1.name as created_by')
                    ->where('labels.status', 1)
                    ->whereBetween('labels.created_at', [Carbon::now()->startOfWeek(), Carbon::now()->endOfWeek()]);
                return Datatables::of($dataLabel)
                    ->addIndexColumn()
                    ->addColumn('label', function ($row) {
                        $dataLabel['label'] = $row->label;
                        return view('components.label.label', $dataLabel);
                    })
                    ->addColumn('berat_estimasi', function ($row) {
                        $dataLabel['berat_estimasi'] = $row->berat_estimasi;
                        return view('components.label.berat-estimasi', $dataLabel);
                    })
                    ->addColumn('keterangan', function ($row) {
                        $dataLabel['created_by'] = $row->created_by;
                        $dataLabel['created_at'] = $row->created_at;
                        return view('components.label.date', $dataLabel);
                    })
                    ->addColumn('action', function ($row) {
                        $dataLabel['id'] = $row->id;
                        $dataLabel['label'] = $row->label;
                        $dataLabel['label_barcode'] = $row->label_barcode;
                        $dataLabel['berat_estimasi'] = $row->berat_estimasi;
                        $dataLabel['no_po'] = $row->no_po;
                        $dataLabel['nama_bahan_baku'] = $row->nama_bahan_baku;
                        $dataLabel['kode_bahan_baku'] = $row->kode_bahan_baku;
                        $dataLabel['nama_supplier'] = $row->nama_supplier;
                        $dataLabel['kode_supplier'] = $row->kode_supplier;
                        return view('components.label.button-action', $dataLabel);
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
                ->route('transfer-produksi')
                ->with('warning', 'Anda tidak diperbolehkan masuk ke Incoming Bahan Baku!');
        } else {
            Auth::Logout();
            return redirect()
                ->route('auth-login')
                ->with('info', 'Akun Anda tidak diperbolehkan masuk kedalam sistem.');
        }
    }
    public function get_monthly_label_print(Request $request)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $dataLabel = DB::table('labels')
                    ->join('users as users1', 'users1.id', 'labels.created_by')
                    ->join('raw_materials', 'raw_materials.id', 'labels.id_bahan_baku')
                    ->join('suppliers', 'suppliers.id', 'labels.id_supplier')
                    ->select('labels.id', 'labels.label', 'labels.label_barcode', 'labels.berat_estimasi', 'labels.no_po', 'raw_materials.nama_bahan_baku', 'raw_materials.kode_bahan_baku', 'suppliers.nama_supplier', 'suppliers.kode_supplier', 'labels.created_at', 'users1.name as created_by')
                    ->where('labels.status', 1)
                    ->whereBetween('labels.created_at', [Carbon::now()->startOfMonth(), Carbon::now()->endOfMonth()]);
                return Datatables::of($dataLabel)
                    ->addIndexColumn()
                    ->addColumn('label', function ($row) {
                        $dataLabel['label'] = $row->label;
                        return view('components.label.label', $dataLabel);
                    })
                    ->addColumn('berat_estimasi', function ($row) {
                        $dataLabel['berat_estimasi'] = $row->berat_estimasi;
                        return view('components.label.berat-estimasi', $dataLabel);
                    })
                    ->addColumn('keterangan', function ($row) {
                        $dataLabel['created_by'] = $row->created_by;
                        $dataLabel['created_at'] = $row->created_at;
                        return view('components.label.date', $dataLabel);
                    })
                    ->addColumn('action', function ($row) {
                        $dataLabel['id'] = $row->id;
                        $dataLabel['label'] = $row->label;
                        $dataLabel['label_barcode'] = $row->label_barcode;
                        $dataLabel['berat_estimasi'] = $row->berat_estimasi;
                        $dataLabel['no_po'] = $row->no_po;
                        $dataLabel['nama_bahan_baku'] = $row->nama_bahan_baku;
                        $dataLabel['kode_bahan_baku'] = $row->kode_bahan_baku;
                        $dataLabel['nama_supplier'] = $row->nama_supplier;
                        $dataLabel['kode_supplier'] = $row->kode_supplier;
                        return view('components.label.button-action', $dataLabel);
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
                ->route('transfer-produksi')
                ->with('warning', 'Anda tidak diperbolehkan masuk ke Incoming Bahan Baku!');
        } else {
            Auth::Logout();
            return redirect()
                ->route('auth-login')
                ->with('info', 'Akun Anda tidak diperbolehkan masuk kedalam sistem.');
        }
    }

    public function get_yesterday_label_print(Request $request)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $dataLabel = DB::table('labels')
                    ->join('users as users1', 'users1.id', 'labels.created_by')
                    ->join('raw_materials', 'raw_materials.id', 'labels.id_bahan_baku')
                    ->join('suppliers', 'suppliers.id', 'labels.id_supplier')
                    ->select('labels.id', 'labels.label', 'labels.label_barcode', 'labels.berat_estimasi', 'labels.no_po', 'raw_materials.nama_bahan_baku', 'raw_materials.kode_bahan_baku', 'suppliers.nama_supplier', 'suppliers.kode_supplier', 'labels.created_at', 'users1.name as created_by')
                    ->where('labels.status', 1)
                    ->where('labels.created_at', '>=', Carbon::now()->yesterday());
                return Datatables::of($dataLabel)
                    ->addIndexColumn()
                    ->addColumn('label', function ($row) {
                        $dataLabel['label'] = $row->label;
                        return view('components.label.label', $dataLabel);
                    })
                    ->addColumn('berat_estimasi', function ($row) {
                        $dataLabel['berat_estimasi'] = $row->berat_estimasi;
                        return view('components.label.berat-estimasi', $dataLabel);
                    })
                    ->addColumn('keterangan', function ($row) {
                        $dataLabel['created_by'] = $row->created_by;
                        $dataLabel['created_at'] = $row->created_at;
                        return view('components.label.date', $dataLabel);
                    })
                    ->addColumn('action', function ($row) {
                        $dataLabel['id'] = $row->id;
                        $dataLabel['label'] = $row->label;
                        $dataLabel['label_barcode'] = $row->label_barcode;
                        $dataLabel['berat_estimasi'] = $row->berat_estimasi;
                        $dataLabel['no_po'] = $row->no_po;
                        $dataLabel['nama_bahan_baku'] = $row->nama_bahan_baku;
                        $dataLabel['kode_bahan_baku'] = $row->kode_bahan_baku;
                        $dataLabel['nama_supplier'] = $row->nama_supplier;
                        $dataLabel['kode_supplier'] = $row->kode_supplier;
                        return view('components.label.button-action', $dataLabel);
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
                ->route('transfer-produksi')
                ->with('warning', 'Anda tidak diperbolehkan masuk ke Incoming Bahan Baku!');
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
                $PO = Str::squish($request['no_po']);
                $weightEstimation = Str::squish($request['berat_estimasi']);
                $supplier = Str::squish($request['supplier']);
                $rawMaterial = Str::squish($request['bahan_baku']);
                if ($PO != null || $weightEstimation != null || $supplier != null || $rawMaterial != null) {
                    if (!str_contains($PO, ' ') && !str_contains($weightEstimation, ' ')) {
                        $label = 'X' . '.' . $rawMaterial . '.' . $supplier . '.' . $PO;
                        $label_barcode = 'X' . $rawMaterial . $supplier . $PO;
                        $raw_material = DB::table('raw_materials')
                            ->where('kode_bahan_baku', $rawMaterial)
                            ->pluck('id')
                            ->first();
                        $supplier = DB::table('suppliers')
                            ->where('kode_supplier', $supplier)
                            ->pluck('id')
                            ->first();
                        $checkData = DB::table('labels')
                            ->select('labels.*')
                            ->where('labels.label', $label)
                            ->orWhere('labels.label_barcode', $label_barcode)
                            ->first();
                        if (!$checkData) {
                            $addLabel = DB::table('labels')->insert([
                                'label' => $label,
                                'label_barcode' => $label_barcode,
                                'berat_estimasi' => $weightEstimation,
                                'berat_sampel' => 0.0,
                                'no_po' => $PO,
                                'id_bahan_baku' => $raw_material,
                                'id_supplier' => $supplier,
                                'status' => 1,
                                'created_by' => Auth::user()->id,
                                'created_at' => Carbon::now(),
                                'updated_by' => Auth::user()->id,
                                'updated_at' => Carbon::now(),
                            ]);
                            DB::table('histories')->insert([
                                'name_history' => 'Add Label',
                                'content_history' => 'Tambah Label Berhasil - ' . $label,
                                'alert_history' => 'success',
                                'action_history' => 'plus',
                                'status' => 1,
                                'created_by' => Auth::user()->id,
                                'created_at' => Carbon::now(),
                                'updated_by' => Auth::user()->id,
                                'updated_at' => Carbon::now(),
                            ]);
                            if ($addLabel) {
                                return json_encode(['code' => 1, 'message' => 'Label berhasil ditambahkan. Label: ' . $label]);
                            } else {
                                return json_encode(['code' => 0, 'message' => 'Label ' . $label . ' gagal ditambahkan. Mohon coba lagi.']);
                            }
                        } else {
                            return json_encode(['code' => 2, 'message' => 'Data Label sudah ada di Database. <br>' . $label]);
                        }
                    } else {
                        return json_encode(['code' => 0, 'message' => 'Label gagal ditambahkan. Mohon coba lagi. Error: Tidak diijinkan angka dengan spasi.']);
                    }
                } else {
                    return json_encode(['code' => 0, 'message' => 'Input tidak boleh kosong!']);
                }
            } else {
                return redirect()
                    ->back()
                    ->with('danger', 'Akses tidak diijinkan!');
            }
        } elseif ($this->role() == 'redirect') {
            return redirect()
                ->route('transfer-produksi')
                ->with('warning', 'Anda tidak diperbolehkan masuk ke Incoming Bahan Baku!');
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
                $PO = Str::squish($request['no_po']);
                $weightEstimation = Str::squish($request['berat_estimasi']);
                $supplier = Str::squish($request['supplier']);
                $rawMaterial = Str::squish($request['bahan_baku']);
                if ($PO != null || $weightEstimation != null || $supplier != null || $rawMaterial != null) {
                    if (!str_contains($PO, ' ') && !str_contains($weightEstimation, ' ')) {
                        $label = 'X' . '.' . $request['bahan_baku'] . '.' . $request['supplier'] . '.' . $PO;
                        $label_barcode = 'X' . $request['bahan_baku'] . $request['supplier'] . $PO;
                        $raw_material = DB::table('raw_materials')
                            ->where('kode_bahan_baku', $request['bahan_baku'])
                            ->pluck('id')
                            ->first();
                        $supplier = DB::table('suppliers')
                            ->where('kode_supplier', $request['supplier'])
                            ->pluck('id')
                            ->first();
                        $checkData = DB::table('labels')
                            ->select('labels.*')
                            ->whereNot('labels.id', $id)
                            ->where('labels.label', $label)
                            ->first();
                        if (!$checkData) {
                            $editLabel = DB::table('labels')
                                ->where('id', $id)
                                ->update([
                                    'label' => $label,
                                    'label_barcode' => $label_barcode,
                                    'berat_estimasi' => $weightEstimation,
                                    'berat_sampel' => 0.0,
                                    'no_po' => $PO,
                                    'id_bahan_baku' => $raw_material,
                                    'id_supplier' => $supplier,
                                    'created_by' => Auth::user()->id,
                                    'created_at' => Carbon::now(),
                                    'updated_by' => Auth::user()->id,
                                    'updated_at' => Carbon::now(),
                                ]);
                            $noLabel = DB::table('label_details')
                                ->select('no_bagian')
                                ->where('id_label', $id)
                                ->get();
                            foreach ($noLabel as $key => $newNoLabel) {
                                if ($noLabel) {
                                    $label_detail = $label . '/' . $newNoLabel->no_bagian;
                                    $label_detail_barcode = $label_barcode . $newNoLabel->no_bagian;
                                    $label_detail_save = DB::table('label_details')
                                        ->where('id_label', $id)
                                        ->where('no_bagian', $newNoLabel->no_bagian)
                                        ->update([
                                            'label_detail' => $label_detail,
                                            'label_detail_barcode' => $label_detail_barcode,
                                            'updated_by' => Auth::user()->id,
                                            'updated_at' => Carbon::now(),
                                        ]);
                                } else {
                                }
                            }
                            DB::table('histories')->insert([
                                'name_history' => 'Edit Label',
                                'content_history' => 'Update Label Berhasil - ' . $label,
                                'alert_history' => 'warning',
                                'action_history' => 'edit',
                                'status' => 1,
                                'created_by' => Auth::user()->id,
                                'created_at' => Carbon::now(),
                                'updated_by' => Auth::user()->id,
                                'updated_at' => Carbon::now(),
                            ]);
                            if ($editLabel) {
                                return json_encode(['code' => 1, 'message' => 'Label berhasil diupdate. Label: ' . $label]);
                            } else {
                                return json_encode(['code' => 0, 'message' => 'Label ' . $label . ' gagal diupdate. Mohon coba ulang.']);
                            }
                        } else {
                            return json_encode(['code' => 2, 'message' => 'Data Label sudah ada di Database. <br>' . $label]);
                        }
                    } else {
                        return json_encode(['code' => 0, 'message' => 'Label gagal diupdate. Mohon coba lagi. Error: Tidak diijinkan angka dengan spasi.']);
                    }
                } else {
                    return json_encode(['code' => 0, 'message' => 'Input tidak boleh kosong!']);
                }
            } else {
                return redirect()
                    ->back()
                    ->with('danger', 'Akses tidak diijinkan!');
            }
        } elseif ($this->role() == 'redirect') {
            return redirect()
                ->route('transfer-produksi')
                ->with('warning', 'Anda tidak diperbolehkan masuk ke Incoming Bahan Baku!');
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
                $newDataLabel = DB::table('labels')
                    ->where('id', $id)
                    ->pluck('label')
                    ->first();
                $checkDataDetailLabel = DB::table('label_details')
                    ->where('id_label', $id)
                    ->first();
                $checkDataProduction = DB::table('productions')
                    ->where('id_label', $id)
                    ->first();
                $checkDataDetailProduction = DB::table('production_details')
                    ->where('id_label', $id)
                    ->first();
                $checkDataPreCracking = DB::table('pre_crackings')
                    ->where('id_label', $id)
                    ->first();
                $checkDataCracking = DB::table('crackings')
                    ->where('id_label', $id)
                    ->first();
                $checkDataShareLine = DB::table('share_lines')
                    ->where('id_label', $id)
                    ->first();
                $checkDataSorting = DB::table('sortings')
                    ->where('id_label', $id)
                    ->first();
                $checkDataCutting = DB::table('cuttings')
                    ->where('id_label', $id)
                    ->first();
                $checkDataReprocess = DB::table('reprocesses')
                    ->where('id_label', $id)
                    ->first();
                $checkDataUV = DB::table('ultraviolets')
                    ->where('id_label', $id)
                    ->first();
                if (!$checkDataDetailLabel && !$checkDataProduction && !$checkDataDetailProduction && !$checkDataPreCracking && !$checkDataCracking && !$checkDataShareLine && !$checkDataSorting && !$checkDataCutting && !$checkDataReprocess && !$checkDataUV) {
                    DB::table('histories')->insert([
                        'name_history' => 'Delete Label',
                        'content_history' => 'Hapus Label ' . $newDataLabel,
                        'alert_history' => 'danger',
                        'action_history' => 'trash',
                        'status' => 1,
                        'created_by' => Auth::user()->id,
                        'created_at' => Carbon::now(),
                        'updated_by' => Auth::user()->id,
                        'updated_at' => Carbon::now(),
                    ]);
                    $deleteLabel = DB::table('labels')
                        ->where('labels.id', $id)
                        ->delete();
                    if ($deleteLabel) {
                        return json_encode(['code' => 1, 'message' => 'Data Label berhasil dihapus. Label: ' . $newDataLabel]);
                    } else {
                        return json_encode(['code' => 0, 'message' => 'Data Label ' . $newDataLabel . ' gagal dihapus, mohon coba lagi.']);
                    }
                } elseif ($checkDataDetailLabel) {
                    return json_encode(['code' => 2, 'message' => 'Label ' . $newDataLabel . ' <br> Terhubung di Detail Label.']);
                } elseif ($checkDataProduction) {
                    return json_encode(['code' => 2, 'message' => 'Label ' . $newDataLabel . ' <br> Terhubung di Produksi.']);
                } elseif ($checkDataDetailProduction) {
                    return json_encode(['code' => 2, 'message' => 'Label ' . $newDataLabel . ' <br> Terhubung di Detail Produksi.']);
                } elseif ($checkDataPreCracking) {
                    return json_encode(['code' => 2, 'message' => 'Label ' . $newDataLabel . ' <br> Terhubung di Pre Cracking.']);
                } elseif ($checkDataCracking) {
                    return json_encode(['code' => 2, 'message' => 'Label ' . $newDataLabel . ' <br> Terhubung di Cracking.']);
                } elseif ($checkDataShareLine) {
                    return json_encode(['code' => 2, 'message' => 'Label ' . $newDataLabel . ' <br> Terhubung di Share Line.']);
                } elseif ($checkDataSorting) {
                    return json_encode(['code' => 2, 'message' => 'Label ' . $newDataLabel . ' <br> Terhubung di Sortir.']);
                } elseif ($checkDataCutting) {
                    return json_encode(['code' => 2, 'message' => 'Label ' . $newDataLabel . ' <br> Terhubung di Cutting.']);
                } elseif ($checkDataReprocess) {
                    return json_encode(['code' => 2, 'message' => 'Label ' . $newDataLabel . ' <br> Terhubung di Reproses.']);
                } elseif ($checkDataUV) {
                    return json_encode(['code' => 2, 'message' => 'Label ' . $newDataLabel . ' <br> Terhubung di Ultraviolet.']);
                } else {
                    return json_encode(['code' => 2, 'message' => 'Label ' . $newDataLabel . ' <br> Terhubung di Data Lain.']);
                }
            } else {
                return redirect()
                    ->back()
                    ->with('danger', 'Akses tidak diijinkan!');
            }
        } elseif ($this->role() == 'redirect') {
            return redirect()
                ->route('transfer-produksi')
                ->with('warning', 'Anda tidak diperbolehkan masuk ke Incoming Bahan Baku!');
        } else {
            Auth::Logout();
            return redirect()
                ->route('auth-login')
                ->with('info', 'Akun Anda tidak diperbolehkan masuk kedalam sistem.');
        }
    }
}
