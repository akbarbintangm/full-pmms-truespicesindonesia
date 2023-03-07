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

class ProductionDetailController extends Controller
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

    public function index($id, $sid)
    {
        if ($this->role() == 'grant') {
            $initialsName = Auth::user()->name;
            $name_array = explode(' ', trim($initialsName));
            $firstName = $name_array[0];
            $lastName = $name_array[count($name_array) - 1];
            $countTotalDetailProduction = DB::table('production_details')
                ->join('labels', 'labels.id', 'production_details.id_label')
                ->join('productions', 'productions.id', 'production_details.id_production')
                ->select('production_details.*')
                ->where('production_details.id_production', $id)
                ->where('production_details.id_label', $sid)
                ->where('productions.id', $id)
                ->where('labels.id', $sid)
                ->count();
            $countTotalSackWeight = DB::table('productions')
                ->join('labels', 'labels.id', 'productions.id_label')
                ->join('label_details', 'label_details.id_label', 'labels.id')
                ->select('label_details.*', 'labels.*', 'productions.*')
                ->where('productions.id', $id)
                ->first();
            $dataDetailProductions = DB::table('productions')
                ->join('users as users1', 'users1.id', 'productions.created_by')
                ->join('labels', 'labels.id', 'productions.id_label')
                ->join('suppliers', 'suppliers.id', 'labels.id_supplier')
                ->join('raw_materials', 'raw_materials.id', 'labels.id_bahan_baku')
                ->select('productions.*', 'labels.label', 'raw_materials.kode_bahan_baku', 'raw_materials.nama_bahan_baku', 'suppliers.nama_supplier', 'suppliers.kode_supplier', 'users1.name as created_by')
                ->where('productions.id', $id)
                ->where('productions.id_label', $sid)
                ->first();
            if (!$countTotalSackWeight) {
                return redirect()
                    ->route('transfer-produksi')
                    ->with('danger', 'Data Detail Incoming belum terisi.');
            } else {
                return view('produksi/transfer-produksi/detail-transfer-produksi', compact('firstName', 'lastName', 'countTotalDetailProduction', 'countTotalSackWeight', 'dataDetailProductions'));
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

    public function get_count(Request $request, $id, $sid)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $viewDemand = DB::table('productions')
                    ->where('id', $id)
                    ->where('id_label', $sid)
                    ->pluck('jumlah_permintaan')
                    ->first();
                $countTotalDetailProduction = DB::table('production_details')
                    ->join('labels', 'labels.id', 'production_details.id_label')
                    ->join('productions', 'productions.id', 'production_details.id_production')
                    ->select('production_details.*')
                    ->where('production_details.id_production', $id)
                    ->where('production_details.id_label', $sid)
                    ->where('productions.id', $id)
                    ->where('labels.id', $sid)
                    ->count();
                if ($countTotalDetailProduction && $viewDemand) {
                    return json_encode(['code' => 1, 'count' => $countTotalDetailProduction, 'demand' => $viewDemand]);
                } else {
                    return json_encode(['code' => 0, 'count' => '0', 'demand' => 0]);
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

    public function view_demand(Request $request, $id, $sid)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $viewDemand = DB::table('productions')
                    ->where('id', $id)
                    ->where('id_label', $sid)
                    ->pluck('jumlah_permintaan')
                    ->first();
                if ($viewDemand) {
                    return json_encode(['code' => 1, 'count' => $viewDemand]);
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

    public function get_susut(Request $request, $id, $sid)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $countTotalSusutWeight = DB::table('production_details')
                    ->join('labels', 'labels.id', 'production_details.id_label')
                    ->join('productions', 'productions.id', 'production_details.id_production')
                    ->select('production_details.*', 'labels.id')
                    ->where('production_details.id_production', $id)
                    ->where('production_details.id_label', $sid)
                    ->where('productions.id', $id)
                    ->where('labels.id', $sid)
                    ->pluck('production_details.susut')
                    ->sum();
                if ($countTotalSusutWeight) {
                    return json_encode(['code' => 1, 'count' => number_format($countTotalSusutWeight, 2)]);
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

    public function get_all(Request $request, $id, $sid)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $dataDetailTransferProductions = DB::table('production_details')
                    ->join('users as users1', 'users1.id', 'production_details.created_by')
                    ->join('productions', 'productions.id', 'production_details.id_production')
                    ->join('label_details', 'label_details.no_bagian', 'production_details.no_bagian')
                    ->select('production_details.id', 'production_details.id_label', 'production_details.no_bagian', 'production_details.berat_bruto_tf', 'production_details.berat_sak_tf', 'production_details.berat_netto_tf', 'production_details.berat_bersih', 'production_details.susut', 'production_details.status', 'label_details.label_detail', 'label_details.label_detail_barcode', 'production_details.created_at', 'users1.name as created_by')
                    ->where('production_details.id_production', $id)
                    ->where('production_details.id_label', $sid)
                    ->where('productions.id', $id)
                    ->where('label_details.id_label', $sid);
                return Datatables::of($dataDetailTransferProductions)
                    ->addIndexColumn()
                    ->addColumn('no_bagian', function ($row) {
                        $dataDetailTransferProductions['no_bagian'] = $row->no_bagian;
                        $dataDetailTransferProductions['id_label'] = $row->id_label;
                        return view('components.production.transfer-production.detail.no-bagian', $dataDetailTransferProductions);
                    })
                    ->addColumn('label_barcode', function ($row) {
                        $dataDetailTransferProductions['no_bagian'] = $row->no_bagian;
                        $dataDetailTransferProductions['label_detail'] = $row->label_detail;
                        return view('components.production.transfer-production.detail.label-barcode', $dataDetailTransferProductions);
                    })
                    ->addColumn('berat_bruto', function ($row) {
                        $dataDetailTransferProductions['no_bagian'] = $row->no_bagian;
                        $dataDetailTransferProductions['berat_bruto_tf'] = $row->berat_bruto_tf;
                        return view('components.production.transfer-production.detail.berat-bruto', $dataDetailTransferProductions);
                    })
                    ->addColumn('berat_sak', function ($row) {
                        $dataDetailTransferProductions['no_bagian'] = $row->no_bagian;
                        $dataDetailTransferProductions['berat_sak_tf'] = $row->berat_sak_tf;
                        return view('components.production.transfer-production.detail.berat-sak', $dataDetailTransferProductions);
                    })
                    ->addColumn('berat_netto', function ($row) {
                        $dataDetailTransferProductions['no_bagian'] = $row->no_bagian;
                        $dataDetailTransferProductions['berat_netto_tf'] = $row->berat_netto_tf;
                        return view('components.production.transfer-production.detail.berat-netto', $dataDetailTransferProductions);
                    })
                    ->addColumn('berat_bersih', function ($row) {
                        $dataDetailTransferProductions['no_bagian'] = $row->no_bagian;
                        $dataDetailTransferProductions['berat_bersih'] = $row->berat_bersih;
                        return view('components.production.transfer-production.detail.berat-bersih', $dataDetailTransferProductions);
                    })
                    ->addColumn('susut', function ($row) {
                        $dataDetailTransferProductions['no_bagian'] = $row->no_bagian;
                        $dataDetailTransferProductions['susut'] = $row->susut;
                        return view('components.production.transfer-production.detail.susut', $dataDetailTransferProductions);
                    })
                    ->addColumn('status', function ($row) {
                        $dataDetailTransferProductions['no_bagian'] = $row->no_bagian;
                        $dataDetailTransferProductions['status'] = $row->status;
                        return view('components.production.transfer-production.detail.status', $dataDetailTransferProductions);
                    })
                    ->addColumn('save', function ($row) {
                        $dataDetailTransferProductions['no_bagian'] = $row->no_bagian;
                        $dataDetailTransferProductions['berat_bruto_tf'] = $row->berat_bruto_tf;
                        $dataDetailTransferProductions['berat_sak_tf'] = $row->berat_sak_tf;
                        $dataDetailTransferProductions['berat_netto_tf'] = $row->berat_netto_tf;
                        $dataDetailTransferProductions['berat_bersih'] = $row->berat_bersih;
                        $dataDetailTransferProductions['susut'] = $row->susut;
                        $dataDetailTransferProductions['status'] = $row->status;
                        return view('components.production.transfer-production.detail.button-save', $dataDetailTransferProductions);
                    })
                    ->addColumn('reset', function ($row) {
                        $dataDetailTransferProductions['status'] = $row->status;
                        $dataDetailTransferProductions['no_bagian'] = $row->no_bagian;
                        return view('components.production.transfer-production.detail.button-reset', $dataDetailTransferProductions);
                    })
                    /* ->addColumn('keterangan', function($row){
                        $dataDetailTransferProductions['created_by'] = $row->created_by;
                        $dataDetailTransferProductions['created_at'] = $row->created_at;
                        return view('components.production.transfer-production.detail.date', $dataDetailTransferProductions);
                    }) */
                    /* ->addColumn('action', function($row){
                        $dataDetailTransferProductions['id'] = $row->id;
                        return view('components.production.transfer-production.detail.button-action', $dataDetailTransferProductions);
                    }) */
                    ->rawColumns(['no_bagian', 'label_barcode', 'berat_bruto', 'berat_sak', 'berat_netto', 'berat_bersih', 'susut', 'status', 'save', 'reset' /* ,'keterangan','action' */])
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

    public function search(Request $request, $id, $sid)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $get_id_label = DB::table('productions')
                    ->join('labels', 'labels.id', 'productions.id_label')
                    ->join('label_details', 'label_details.id_label', 'labels.id')
                    ->select('productions.id', 'labels.id', 'label_details.label_detail_barcode')
                    ->where('label_details.label_detail_barcode', $request['searchbarcode'])
                    ->where('label_details.status', 0)
                    ->where('productions.id', $id)
                    ->where('productions.id_label', $sid)
                    ->pluck('labels.id')
                    ->first();
                $pluck_label = DB::table('labels')
                    ->where('labels.id', $sid)
                    ->pluck('labels.label')
                    ->first();
                $get_no_bagian = DB::table('label_details')
                    ->join('labels', 'labels.id', 'label_details.id_label')
                    ->select('label_details.*', 'labels.label')
                    ->where('label_details.label_detail_barcode', $request['searchbarcode'])
                    ->where('label_details.status', 0)
                    ->where('label_details.id_label', $sid)
                    ->pluck('label_details.no_bagian')
                    ->first();
                $get_id_detail = DB::table('production_details')
                    ->where('production_details.id_production', $id)
                    ->where('production_details.id_label', $sid)
                    ->where('production_details.no_bagian', $get_no_bagian)
                    ->where('production_details.status', 0)
                    ->pluck('production_details.no_bagian')
                    ->first();
                $get_berat_sak = DB::table('label_details')
                    ->select('label_details.*')
                    ->where('label_details.label_detail_barcode', $request['searchbarcode'])
                    ->where('label_details.status', 0)
                    ->pluck('label_details.berat_sak')
                    ->first();
                $get_berat_netto = DB::table('label_details')
                    ->select('label_details.*')
                    ->where('label_details.label_detail_barcode', $request['searchbarcode'])
                    ->where('label_details.status', 0)
                    ->pluck('label_details.berat_netto')
                    ->first();
                $check_data = DB::table('label_details')
                    ->join('users as users1', 'users1.id', 'label_details.created_by')
                    ->join('labels', 'labels.id', 'label_details.id_label')
                    ->select('label_details.*')
                    ->where('label_details.id_label', $sid)
                    ->where('label_details.status', 0)
                    ->where('label_details.label_detail_barcode', $request['searchbarcode'])
                    ->get()
                    ->toArray();
                if ($check_data) {
                    if (!$get_id_detail) {
                        $addTransferDetail = DB::table('production_details')->insert([
                            'id_production' => $id,
                            'id_label' => $get_id_label,
                            'no_bagian' => $get_no_bagian,
                            'berat_bruto_tf' => 0,
                            'berat_sak_tf' => $get_berat_sak,
                            'berat_netto_tf' => $get_berat_netto,
                            'berat_bersih' => 0,
                            'susut' => 0,
                            'status' => 0,
                            'created_by' => Auth::user()->id,
                            'created_at' => Carbon::now(),
                            'updated_by' => Auth::user()->id,
                            'updated_at' => Carbon::now(),
                        ]);
                        DB::table('label_details')
                            ->where('id_label', $get_id_label)
                            ->where('no_bagian', $get_no_bagian)
                            ->update([
                                'status' => 1,
                                'updated_by' => Auth::user()->id,
                                'updated_at' => Carbon::now(),
                            ]);
                        DB::table('histories')->insert([
                            'name_history' => 'Add Transfer Production',
                            'content_history' => 'Tambah Transfer Produksi - ' . $pluck_label . ' - ' . $get_no_bagian,
                            'alert_history' => 'success',
                            'action_history' => 'plus',
                            'status' => 1,
                            'created_by' => Auth::user()->id,
                            'created_at' => Carbon::now(),
                            'updated_by' => Auth::user()->id,
                            'updated_at' => Carbon::now(),
                        ]);
                        DB::table('histories')->insert([
                            'name_history' => 'Update Label Detail',
                            'content_history' => 'Update Label Detail - ' . $pluck_label . ' - ' . $get_no_bagian,
                            'alert_history' => 'warning',
                            'action_history' => 'edit',
                            'status' => 1,
                            'created_by' => Auth::user()->id,
                            'created_at' => Carbon::now(),
                            'updated_by' => Auth::user()->id,
                            'updated_at' => Carbon::now(),
                        ]);
                        if ($addTransferDetail) {
                            return json_encode(['code' => 1, 'message' => 'Tambah Transfer Detail Berhasil: ' . $request['searchbarcode']]);
                        } else {
                            return json_encode(['code' => 0, 'message' => 'Tambah gagal']);
                        }
                    } else {
                        return json_encode(['code' => 2, 'message' => 'Data sudah ada di kolom tabel atau di Form Lain!']);
                    }
                } elseif (!$check_data) {
                    return json_encode(['code' => 0, 'message' => 'Data tidak cocok dengan Form Label yang dipilih!']);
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

    public function create(Request $request, $id, $sid, $tid)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $pluck_label = DB::table('labels')
                    ->where('labels.id', $sid)
                    ->pluck('labels.label')
                    ->first();
                $production_details_data = DB::table('production_details')
                    ->where('id_production', $id)
                    ->where('id_label', $sid)
                    ->where('no_bagian', $tid)
                    ->first();
                if (!$production_details_data) {
                    return json_encode(['code' => 0, 'message' => 'Tambah gagal']);
                } else {
                    $production_details_update = DB::table('production_details')
                        ->where('id_production', $id)
                        ->where('id_label', $sid)
                        ->where('no_bagian', $tid)
                        ->update([
                            'berat_bruto_tf' => $request['berat_bruto'],
                            'berat_sak_tf' => $request['berat_sak'],
                            'berat_netto_tf' => $request['berat_netto'],
                            'berat_bersih' => $request['berat_bersih'],
                            'susut' => $request['susut'],
                            'updated_by' => Auth::user()->id,
                            'updated_at' => Carbon::now(),
                        ]);
                    DB::table('histories')->insert([
                        'name_history' => 'Update Transfer Production',
                        'content_history' => 'Update Transfer Produksi - ' . $pluck_label . ' - ' . $tid,
                        'alert_history' => 'warning',
                        'action_history' => 'edit',
                        'status' => 1,
                        'created_by' => Auth::user()->id,
                        'created_at' => Carbon::now(),
                        'updated_by' => Auth::user()->id,
                        'updated_at' => Carbon::now(),
                    ]);
                    if ($production_details_update) {
                        /* New Features */
                        $production_details_last = DB::table('production_details')
                            ->where('id_production', $id)
                            ->where('id_label', $sid)
                            ->where('no_bagian', $tid)
                            ->update([
                                'status' => 1,
                                'updated_by' => Auth::user()->id,
                                'updated_at' => Carbon::now(),
                            ]);
                        $get_bruto_tf = DB::table('production_details')
                            ->select('production_details.*')
                            ->where('production_details.id_production', $id)
                            ->where('production_details.id_label', $sid)
                            ->where('production_details.no_bagian', $tid)
                            ->where('production_details.status', 1)
                            ->pluck('production_details.berat_bruto_tf')
                            ->first();
                        $get_sak_tf = DB::table('production_details')
                            ->select('production_details.*')
                            ->where('production_details.id_production', $id)
                            ->where('production_details.id_label', $sid)
                            ->where('production_details.no_bagian', $tid)
                            ->where('production_details.status', 1)
                            ->pluck('production_details.berat_sak_tf')
                            ->first();
                        $add_cracking = DB::table('crackings')->insert([
                            'id_production' => $id,
                            'id_label' => $sid,
                            'no_bagian' => $tid,
                            'berat_kusam_cracking' => 0,
                            'berat_tidak_kusam_cracking' => 0,
                            'berat_bruto_tf_cracking' => $get_bruto_tf,
                            'berat_sak_tf_cracking' => /* $get_sak_tf */ 0,
                            'berat_bruto_cracking' => 0,
                            'berat_netto_cracking' => 0,
                            'berat_bersih_cracking' => 0,
                            'susut_cracking' => 0,
                            'label_cracking' => 0,
                            'label_cracking_barcode' => 0,
                            'status' => 0,
                            'created_by' => Auth::user()->id,
                            'created_at' => Carbon::now(),
                            'updated_by' => Auth::user()->id,
                            'updated_at' => Carbon::now(),
                        ]);
                        DB::table('histories')->insert([
                            'name_history' => 'Save Cracking',
                            'content_history' => 'Simpan Cracking - ' . $pluck_label . ' - ' . $tid,
                            'alert_history' => 'success',
                            'action_history' => 'plus',
                            'status' => 1,
                            'created_by' => Auth::user()->id,
                            'created_at' => Carbon::now(),
                            'updated_by' => Auth::user()->id,
                            'updated_at' => Carbon::now(),
                        ]);
                        if ($add_cracking) {
                            return json_encode(['code' => 1, 'message' => 'Simpan Transfer Detail Berhasil dan Sudah Masuk Cracking']);
                        } else {
                            return json_encode(['code' => 0, 'message' => 'Simpan gagal']);
                        }
                    } else {
                        return json_encode(['code' => 0, 'message' => 'Simpan gagal']);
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
                ->with('warning', 'Anda tidak diperbolehkan masuk ke Transfer Produksi!');
        } else {
            Auth::Logout();
            return redirect()
                ->route('auth-login')
                ->with('info', 'Akun Anda tidak diperbolehkan masuk kedalam sistem.');
        }
    }

    public function update_demand(Request $request, $id, $sid)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $pluck_label = DB::table('labels')
                    ->where('labels.id', $sid)
                    ->pluck('labels.label')
                    ->first();
                $viewDemand = DB::table('productions')
                    ->where('id', $id)
                    ->where('id_label', $sid)
                    ->pluck('jumlah_permintaan')
                    ->first();
                $totalDemand = $viewDemand + $request['total_demand'];
                $production_details_demand = DB::table('productions')
                    ->where('id', $id)
                    ->where('id_label', $sid)
                    ->update([
                        'jumlah_permintaan' => $totalDemand,
                        'updated_by' => Auth::user()->id,
                        'updated_at' => Carbon::now(),
                    ]);
                DB::table('histories')->insert([
                    'name_history' => 'Add Demand',
                    'content_history' => 'Tambah Permintaan ' . $request['total_demand'] . ' karung pada ' . $pluck_label,
                    'alert_history' => 'success',
                    'action_history' => 'plus',
                    'status' => 1,
                    'created_by' => Auth::user()->id,
                    'created_at' => Carbon::now(),
                    'updated_by' => Auth::user()->id,
                    'updated_at' => Carbon::now(),
                ]);
                if ($production_details_demand) {
                    return json_encode(['code' => 1, 'message' => 'Tambah Permintaan ' . $request['total_demand'] . ' Karung Berhasil']);
                } else {
                    return json_encode(['code' => 0, 'message' => 'Tambah Permintaan ' . $request['total_demand'] . ' gagal']);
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

    public function save_all(Request $request, $id, $sid)
    {
        // return redirect()->route('pre-cracking', ['id'=>$id, 'sid'=>$sid])->with('success', 'Simpan Detail Transfer Produksi berhasil. Mohon isi data berat kusam dan tidak kusam.');
        return redirect()
            ->route('mesin-cracking', ['id' => $id, 'sid' => $sid])
            ->with('success', 'Simpan Detail Transfer Produksi berhasil. Mohon isi data Cracking.');
    }

    public function destroy(Request $request, $id, $sid, $tid)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $pluck_label = DB::table('labels')
                    ->where('labels.id', $sid)
                    ->pluck('labels.label')
                    ->first();
                $deleteDetailTransferProduction = DB::table('production_details')
                    ->where('production_details.id_production', $id)
                    ->where('production_details.id_label', $sid)
                    ->where('production_details.no_bagian', $tid)
                    ->delete();
                DB::table('label_details')
                    ->where('id_label', $sid)
                    ->where('no_bagian', $tid)
                    ->update([
                        'status' => 0,
                        'updated_by' => Auth::user()->id,
                        'updated_at' => Carbon::now(),
                    ]);
                DB::table('histories')->insert([
                    'name_history' => 'Delete Transfer Production',
                    'content_history' => 'Hapus Transfer Produksi - ' . $pluck_label . ' - ' . $tid,
                    'alert_history' => 'danger',
                    'action_history' => 'trash',
                    'status' => 1,
                    'created_by' => Auth::user()->id,
                    'created_at' => Carbon::now(),
                    'updated_by' => Auth::user()->id,
                    'updated_at' => Carbon::now(),
                ]);
                DB::table('histories')->insert([
                    'name_history' => 'Update Label Detail',
                    'content_history' => 'Update Label Detail - ' . $pluck_label,
                    'alert_history' => 'warning',
                    'action_history' => 'edit',
                    'status' => 1,
                    'created_by' => Auth::user()->id,
                    'created_at' => Carbon::now(),
                    'updated_by' => Auth::user()->id,
                    'updated_at' => Carbon::now(),
                ]);
                if ($deleteDetailTransferProduction) {
                    return json_encode(['code' => 1, 'message' => 'Hapus Transfer Detail Berhasil ' . $pluck_label . '-' . $tid]);
                } else {
                    return json_encode(['code' => 0, 'message' => 'Hapus gagal']);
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

    public function destroy_all(Request $request, $id, $sid)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $pluck_label = DB::table('labels')
                    ->where('labels.id', $sid)
                    ->pluck('labels.label')
                    ->first();
                $deleteAllDetailTransferProduction = DB::table('production_details')
                    ->where('production_details.id_production', $id)
                    ->delete();
                DB::table('label_details')
                    ->where('id_label', $sid)
                    ->update([
                        'status' => 0,
                        'updated_by' => Auth::user()->id,
                        'updated_at' => Carbon::now(),
                    ]);
                DB::table('histories')->insert([
                    'name_history' => 'Delete Transfer Production',
                    'content_history' => 'Hapus Transfer Produksi - ' . $pluck_label,
                    'alert_history' => 'danger',
                    'action_history' => 'trash',
                    'status' => 1,
                    'created_by' => Auth::user()->id,
                    'created_at' => Carbon::now(),
                    'updated_by' => Auth::user()->id,
                    'updated_at' => Carbon::now(),
                ]);
                DB::table('histories')->insert([
                    'name_history' => 'Update Label Detail',
                    'content_history' => 'Update Label Detail - ' . $pluck_label,
                    'alert_history' => 'warning',
                    'action_history' => 'edit',
                    'status' => 1,
                    'created_by' => Auth::user()->id,
                    'created_at' => Carbon::now(),
                    'updated_by' => Auth::user()->id,
                    'updated_at' => Carbon::now(),
                ]);
                if ($deleteAllDetailTransferProduction) {
                    return json_encode(['code' => 1, 'message' => 'Hapus Transfer Detail Berhasil ' . $pluck_label]);
                } else {
                    return json_encode(['code' => 0, 'message' => 'Hapus gagal']);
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
}
