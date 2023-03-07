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

class SupplierController extends Controller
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
            return view('master/supplier', compact('firstName', 'lastName'));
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

    public function get_last_id_suppliers(Request $request)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $lastID = DB::table('suppliers')->max('id');
                if ($lastID) {
                    return json_encode(['code' => 1, 'id' => $lastID + 1]);
                } else {
                    return json_encode(['code' => 0, 'id' => '0']);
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

    public function get_count_suppliers(Request $request)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $countTotalSupplier = DB::table('suppliers')
                    ->where('status', 1)
                    ->count();
                if ($countTotalSupplier) {
                    return json_encode(['code' => 1, 'count' => $countTotalSupplier]);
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

    public function get_all_suppliers(Request $request)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $dataSuppliers = DB::table('suppliers')
                    ->join('users as users1', 'users1.id', 'suppliers.created_by')
                    ->select('suppliers.id', 'suppliers.nama_supplier', 'suppliers.kode_supplier', 'suppliers.no_kode_supplier', 'suppliers.created_at', 'users1.name as created_by')
                    ->where('suppliers.status', 1);
                return Datatables::of($dataSuppliers)
                    ->addIndexColumn()
                    ->addColumn('kode_supplier', function ($row) {
                        $dataSuppliers['kode_supplier'] = $row->kode_supplier;
                        return view('components.master.supplier.kode', $dataSuppliers);
                    })
                    ->addColumn('nama_supplier', function ($row) {
                        $dataSuppliers['nama_supplier'] = $row->nama_supplier;
                        return view('components.master.supplier.name', $dataSuppliers);
                    })
                    ->addColumn('keterangan', function ($row) {
                        $dataSuppliers['created_by'] = $row->created_by;
                        $dataSuppliers['created_at'] = $row->created_at;
                        return view('components.master.supplier.date', $dataSuppliers);
                    })
                    ->addColumn('action', function ($row) {
                        $dataSuppliers['id'] = $row->id;
                        $dataSuppliers['nama_supplier'] = $row->nama_supplier;
                        $dataSuppliers['kode_supplier'] = $row->kode_supplier;
                        $dataSuppliers['no_kode_supplier'] = $row->no_kode_supplier;
                        return view('components.master.supplier.button-action', $dataSuppliers);
                    })
                    ->rawColumns(['kode_supplier', 'nama_supplier', 'keterangan', 'action'])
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
                $newName = Str::squish(Str::title($request['nama_supplier']));
                $newCode = Str::squish(Str::upper($request['kode_supplier']));
                $checkData = DB::table('suppliers')
                    ->select('suppliers.*')
                    ->where('suppliers.nama_supplier', $newName)
                    ->orWhere('suppliers.kode_supplier', $newCode)
                    ->first();
                $lastID = DB::table('suppliers')
                    ->latest()
                    ->pluck('no_kode_supplier')
                    ->first();
                $newNumCode = $lastID + 1;
                if (!$checkData) {
                    $addSupplier = DB::table('suppliers')->insert([
                        'nama_supplier' => $newName,
                        'kode_supplier' => $newCode,
                        'no_kode_supplier' => $newNumCode,
                        'status' => 1,
                        'created_by' => Auth::user()->id,
                        'created_at' => Carbon::now(),
                        'updated_by' => Auth::user()->id,
                        'updated_at' => Carbon::now(),
                    ]);
                    DB::table('histories')->insert([
                        'name_history' => 'Add Supplier',
                        'content_history' => 'Tambah Supplier: ' . $newCode . ' - ' . $newName,
                        'alert_history' => 'success',
                        'action_history' => 'plus',
                        'status' => 1,
                        'created_by' => Auth::user()->id,
                        'created_at' => Carbon::now(),
                        'updated_by' => Auth::user()->id,
                        'updated_at' => Carbon::now(),
                    ]);
                    if ($addSupplier) {
                        return json_encode(['code' => 1, 'message' => 'Tambah Supplier berhasil. <br>' . $newCode . ' - ' . $newName]);
                    } else {
                        return json_encode(['code' => 0, 'message' => 'Supplier ' . $newCode . ' - ' . $newName . ' gagal ditambahkan, mohon isikan dengan sekali lagi.']);
                    }
                } else {
                    return json_encode(['code' => 2, 'message' => 'Data Nama/Kode sudah ada di Database. <br>' . $newCode . ' - ' . $newName]);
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
                $newName = Str::squish(Str::title($request['nama_supplier']));
                $newCode = Str::squish(Str::upper($request['kode_supplier']));
                $checkData = DB::table('suppliers')
                    ->select('suppliers.*')
                    ->whereNot('suppliers.id', $id)
                    ->where('suppliers.nama_supplier', $newName)
                    ->first();
                $checkDataLast = DB::table('suppliers')
                    ->select('suppliers.*')
                    ->whereNot('suppliers.id', $id)
                    ->where('suppliers.kode_supplier', $newCode)
                    ->first();
                if (!$checkData && !$checkDataLast) {
                    $editSupplier = DB::table('suppliers')
                        ->where('suppliers.id', $id)
                        ->update([
                            'nama_supplier' => $newName,
                            'kode_supplier' => $newCode,
                            'updated_by' => Auth::user()->id,
                            'updated_at' => Carbon::now(),
                        ]);
                    $getLabel = DB::table('labels')
                        ->select('labels.*')
                        ->where('id_supplier', $id)
                        ->orWhere('id', $request['id'])
                        ->get();
                    if ($getLabel) {
                        foreach ($getLabel as $key => $newLabels) {
                            $explodedLabel = explode('.', $newLabels->label);
                            $newLabel = $explodedLabel[0] . '.' . $explodedLabel[1] . '.' . $request['kode_supplier'] . '.' . $explodedLabel[3];
                            $newLabelBarcode = $explodedLabel[0] . $explodedLabel[1] . $request['kode_supplier'] . $explodedLabel[3];
                            $searchOldLabel = DB::table('labels')
                                ->select('labels.*')
                                ->where('id_supplier', $id)
                                ->orWhere('id', $request['id'])
                                ->where('id', $newLabels->id)
                                ->pluck('id')
                                ->first();
                            if ($searchOldLabel) {
                                DB::table('labels')
                                    ->where('id_supplier', $id)
                                    ->orWhere('id', $request['id'])
                                    ->where('id', $searchOldLabel)
                                    ->update([
                                        'label' => $newLabel,
                                        'label_barcode' => $newLabelBarcode,
                                    ]);
                                DB::table('histories')->insert([
                                    'name_history' => 'Edit Code Supplier',
                                    'content_history' => 'Edit Kode Supplier pada Label Incoming - ' . $newLabel,
                                    'alert_history' => 'success',
                                    'action_history' => 'edit',
                                    'status' => 1,
                                    'created_by' => Auth::user()->id,
                                    'created_at' => Carbon::now(),
                                    'updated_by' => Auth::user()->id,
                                    'updated_at' => Carbon::now(),
                                ]);
                            }
                        }
                    }
                    $getLabelDetail = DB::table('label_details')
                        ->join('labels', 'labels.id', 'label_details.id_label')
                        ->select('label_details.*', 'labels.id_supplier')
                        ->where('labels.id_supplier', $id)
                        ->get();
                    if ($getLabelDetail) {
                        foreach ($getLabelDetail as $key => $newLabelDetails) {
                            $replaceLabelDetail = str_replace(['/'], '.', $newLabelDetails->label_detail);
                            $explodedLabelDetail = explode('.', $replaceLabelDetail);
                            $newLabelDetail = $explodedLabelDetail[0] . '.' . $explodedLabelDetail[1] . '.' . $request['kode_supplier'] . '.' . $explodedLabelDetail[3] . '/' . $newLabelDetails->no_bagian;
                            $newLabelDetailBarcode = $explodedLabelDetail[0] . $explodedLabelDetail[1] . $request['kode_supplier'] . $explodedLabelDetail[3] . $newLabelDetails->no_bagian;
                            $searchOldLabelDetail = DB::table('label_details')
                                ->join('labels', 'labels.id', 'label_details.id_label')
                                ->where('label_details.id', $newLabelDetails->id)
                                ->where('label_details.no_bagian', $newLabelDetails->no_bagian)
                                ->where('labels.id_supplier', $id)
                                ->pluck('label_details.id')
                                ->first();
                            $searchOldSackLabelDetail = DB::table('label_details')
                                ->join('labels', 'labels.id', 'label_details.id_label')
                                ->where('label_details.id', $newLabelDetails->id)
                                ->where('label_details.no_bagian', $newLabelDetails->no_bagian)
                                ->where('labels.id_supplier', $id)
                                ->pluck('label_details.no_bagian')
                                ->first();
                            if ($searchOldLabelDetail && $searchOldSackLabelDetail) {
                                $input = DB::table('label_details')
                                    ->join('labels', 'labels.id', 'label_details.id_label')
                                    ->select('label_details.*', 'labels.id_supplier')
                                    ->where('label_details.id', $searchOldLabelDetail)
                                    ->where('label_details.no_bagian', $searchOldSackLabelDetail)
                                    ->where('labels.id_supplier', $id)
                                    ->update([
                                        'label_details.label_detail' => $newLabelDetail,
                                        'label_details.label_detail_barcode' => $newLabelDetailBarcode,
                                        'label_details.updated_by' => Auth::user()->id,
                                        'label_details.updated_at' => Carbon::now(),
                                    ]);
                                DB::table('histories')->insert([
                                    'name_history' => 'Edit Code Supplier',
                                    'content_history' => 'Edit Kode Supplier pada Detaail Label Incoming - ' . $newLabelDetail,
                                    'alert_history' => 'success',
                                    'action_history' => 'edit',
                                    'status' => 1,
                                    'created_by' => Auth::user()->id,
                                    'created_at' => Carbon::now(),
                                    'updated_by' => Auth::user()->id,
                                    'updated_at' => Carbon::now(),
                                ]);
                            }
                        }
                    }
                    DB::table('histories')->insert([
                        'name_history' => 'Edit Supplier',
                        'content_history' => 'Edit Supplier: ' . $newCode . ' - ' . $newName,
                        'alert_history' => 'success',
                        'action_history' => 'edit',
                        'status' => 1,
                        'created_by' => Auth::user()->id,
                        'created_at' => Carbon::now(),
                        'updated_by' => Auth::user()->id,
                        'updated_at' => Carbon::now(),
                    ]);
                    if ($editSupplier) {
                        return json_encode(['code' => 1, 'message' => 'Edit Supplier berhasil. <br>' . $newCode . ' - ' . $newName . '<br>Anda harus print ulang semua detail print yang sudah didata sebelumnya.']);
                    } else {
                        return json_encode(['code' => 0, 'message' => 'Supplier ' . $newCode . ' - ' . $newName . ' gagal diedit, mohon isikan dengan sekali lagi.']);
                    }
                } else {
                    return json_encode(['code' => 2, 'message' => 'Data Nama/Kode sudah ada di Database. <br>' . $newCode . ' - ' . $newName]);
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
                $newCode = DB::table('suppliers')
                    ->where('id', $id)
                    ->pluck('kode_supplier')
                    ->first();
                $newName = DB::table('suppliers')
                    ->where('id', $id)
                    ->pluck('nama_supplier')
                    ->first();
                $checkDataLabel = DB::table('labels')
                    ->where('id_supplier', $id)
                    ->first();
                if (!$checkDataLabel) {
                    DB::table('histories')->insert([
                        'name_history' => 'Delete Supplier',
                        'content_history' => 'Hapus Supplier: ' . $newCode . ' - ' . $newName,
                        'alert_history' => 'danger',
                        'action_history' => 'trash',
                        'status' => 1,
                        'created_by' => Auth::user()->id,
                        'created_at' => Carbon::now(),
                        'updated_by' => Auth::user()->id,
                        'updated_at' => Carbon::now(),
                    ]);
                    /* $deleteSupplier = DB::table('suppliers')
                    ->where('id', $id)
                    ->update(array(
                        'status'=>0,
                        'updated_by'=>Auth::user()->id,
                        'updated_at'=>Carbon::now()
                    )); */
                    $deleteSupplier = DB::table('suppliers')
                        ->where('suppliers.id', $id)
                        ->delete();
                    if ($deleteSupplier) {
                        return json_encode(['code' => 1, 'message' => 'Hapus Supplier berhasil. <br>' . $newCode . ' - ' . $newName]);
                    } else {
                        return json_encode(['code' => 0, 'message' => 'Supplier ' . $newCode . ' - ' . $newName . ' gagal dihapus, mohon isikan dengan sekali lagi.']);
                    }
                } else {
                    return json_encode(['code' => 2, 'message' => 'Data Terhubung dalam Label Incoming. <br>' . $newCode . ' - ' . $newName]);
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
