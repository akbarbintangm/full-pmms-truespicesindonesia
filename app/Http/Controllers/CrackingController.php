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

class CrackingController extends Controller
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

    public function index(Request $request, $id, $sid)
    {
        if ($this->role() == 'grant') {
            $initialsName = Auth::user()->name;
            $name_array = explode(' ', trim($initialsName));
            $firstName = $name_array[0];
            $lastName = $name_array[count($name_array) - 1];
            $dataForPrintCracking = DB::table('crackings')
                ->select('crackings.*')
                ->where('crackings.id_production', $id)
                ->where('crackings.id_label', $sid)
                ->first();
            $dataCracking = DB::table('productions')
                ->join('users as users1', 'users1.id', 'productions.created_by')
                ->join('labels', 'labels.id', 'productions.id_label')
                ->join('suppliers', 'suppliers.id', 'labels.id_supplier')
                ->join('raw_materials', 'raw_materials.id', 'labels.id_bahan_baku')
                ->select('productions.*', 'labels.label', 'raw_materials.kode_bahan_baku', 'raw_materials.nama_bahan_baku', 'suppliers.nama_supplier', 'suppliers.kode_supplier', 'users1.name as created_by')
                ->where('productions.id', $id)
                ->where('productions.id_label', $sid)
                ->first();
            $checkDataDetailProduction = DB::table('production_details')
                ->select('production_details.*')
                ->where('production_details.id_production', $id)
                ->where('production_details.id_label', $sid)
                ->first();
            $countTotalSackWeight = DB::table('productions')
                ->join('labels', 'labels.id', 'productions.id_label')
                ->join('label_details', 'label_details.id_label', 'labels.id')
                ->select('label_details.*', 'labels.*', 'productions.*')
                ->where('productions.id', $id)
                ->first();
            if (!$checkDataDetailProduction) {
                return redirect()
                    ->route('detail-transfer-produksi', ['id' => $id, 'sid' => $sid])
                    ->with('danger', 'Data Detail Produksi belum terisi. Mohon isi data terlebih dahulu.');
            } else {
                if (!$dataCracking) {
                    return redirect()
                        ->route('transfer-produksi')
                        ->with('danger', 'Data Incoming, Transfer, Pre-Cracking, dan Cracking belum terisi. Mohon isi data terlebih dahulu.');
                } elseif (!$countTotalSackWeight) {
                    return redirect()
                        ->route('label-print')
                        ->with('danger', 'Data Detail Incoming belum terisi.');
                } else {
                    return view('produksi/transfer-produksi/mesin-cracking', compact('firstName', 'lastName', 'dataCracking', 'countTotalSackWeight', 'dataForPrintCracking'));
                }
            }
        } elseif ($this->role() == 'redirect') {
            return redirect()
                ->route('dashboard')
                ->with('warning', 'Anda tidak diperbolehkan masuk ke Transfer Produksi Cracking!');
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
                $dataCracking = DB::table('crackings')
                    ->join('users as users1', 'users1.id', 'crackings.created_by')
                    ->join('productions', 'productions.id', 'crackings.id_production')
                    ->join('label_details', 'label_details.no_bagian', 'crackings.no_bagian')
                    ->select('crackings.id', 'crackings.id_production', 'crackings.id_label', 'crackings.no_bagian', 'crackings.berat_kusam_cracking', 'crackings.berat_tidak_kusam_cracking', 'crackings.berat_bruto_tf_cracking', 'crackings.berat_sak_tf_cracking', 'crackings.berat_bruto_cracking', 'crackings.berat_netto_cracking', 'crackings.susut_cracking', 'crackings.status', 'crackings.label_cracking', 'crackings.label_cracking_barcode', 'label_details.label_detail', 'label_details.label_detail_barcode', 'crackings.created_at', 'users1.name as created_by')
                    ->where('crackings.id_production', $id)
                    ->where('productions.id', $id)
                    ->where('crackings.id_label', $sid)
                    ->where('label_details.id_label', $sid);
                /* ->whereNotIn('crackings.berat_kusam_cracking',[0]) */ return Datatables::of($dataCracking)
                    ->addIndexColumn()
                    ->addColumn('no_bagian', function ($row) {
                        $dataCracking['id'] = $row->id;
                        $dataCracking['no_bagian'] = $row->no_bagian;
                        $dataCracking['id_label'] = $row->id_label;
                        return view('components.production.cracking.no-bagian', $dataCracking);
                    })
                    ->addColumn('label_cracking', function ($row) {
                        $dataCracking['no_bagian'] = $row->no_bagian;
                        /* $dataCracking['label_cracking'] = $row->label_cracking;
                         $dataCracking['label_cracking_barcode'] = $row->label_cracking_barcode; */
                        $dataCracking['label_detail'] = $row->label_detail;
                        $dataCracking['label_detail_barcode'] = $row->label_detail_barcode;
                        return view('components.production.cracking.label-cracking', $dataCracking);
                    })
                    ->addColumn('berat_bruto_tf_cracking', function ($row) {
                        $dataCracking['no_bagian'] = $row->no_bagian;
                        $dataCracking['berat_bruto_cracking'] = $row->berat_bruto_cracking;
                        $dataCracking['berat_bruto_tf'] = DB::table('production_details')
                            ->join('productions', 'productions.id', 'production_details.id_production')
                            ->join('label_details', 'label_details.no_bagian', 'production_details.no_bagian')
                            ->where('production_details.id_production', $row->id_production)
                            ->where('production_details.id_label', $row->id_label)
                            ->where('productions.id', $row->id_production)
                            ->where('label_details.id_label', $row->id_label)
                            ->where('label_details.no_bagian', $row->no_bagian)
                            ->where('production_details.no_bagian', $row->no_bagian)
                            ->pluck('production_details.berat_bersih')
                            ->first();
                        return view('components.production.cracking.berat-bruto-tf', $dataCracking);
                    })
                    ->addColumn('berat_sak_tf_cracking', function ($row) {
                        $dataCracking['no_bagian'] = $row->no_bagian;
                        $dataCracking['status'] = $row->status;
                        $dataCracking['berat_netto_cracking'] = $row->berat_netto_cracking;
                        $dataCracking['berat_sak_tf_cracking'] = $row->berat_sak_tf_cracking;
                        return view('components.production.cracking.berat-sak-tf', $dataCracking);
                    })
                    ->addColumn('berat_bruto_cracking', function ($row) {
                        $dataCracking['no_bagian'] = $row->no_bagian;
                        $dataCracking['berat_bruto_cracking'] = $row->berat_bruto_cracking;
                        return view('components.production.cracking.berat-bruto-cracking', $dataCracking);
                    })
                    ->addColumn('berat_netto_cracking', function ($row) {
                        $dataCracking['no_bagian'] = $row->no_bagian;
                        $dataCracking['berat_netto_cracking'] = $row->berat_netto_cracking;
                        return view('components.production.cracking.berat-netto-cracking', $dataCracking);
                    })
                    ->addColumn('susut_cracking', function ($row) {
                        $dataCracking['no_bagian'] = $row->no_bagian;
                        $dataCracking['susut_cracking'] = $row->susut_cracking;
                        return view('components.production.cracking.susut-cracking', $dataCracking);
                    })
                    ->addColumn('status', function ($row) {
                        $dataCracking['no_bagian'] = $row->no_bagian;
                        $dataCracking['status'] = $row->status;
                        return view('components.production.cracking.status', $dataCracking);
                    })
                    ->addColumn('save', function ($row) {
                        $dataCracking['no_bagian'] = $row->no_bagian;
                        $dataCracking['status'] = $row->status;
                        $dataCracking['berat_bruto_cracking'] = $row->berat_bruto_cracking;
                        return view('components.production.cracking.button-save', $dataCracking);
                    })
                    ->addColumn('reset', function ($row) {
                        $dataCracking['status'] = $row->status;
                        $dataCracking['no_bagian'] = $row->no_bagian;
                        return view('components.production.cracking.button-reset', $dataCracking);
                    })
                    /* ->addColumn('keterangan', function($row){
                        $dataCracking['created_by'] = $row->created_by;
                        $dataCracking['created_at'] = $row->created_at;
                        return view('components.production.cracking.date', $dataCracking);
                    }) */
                    /* ->addColumn('action', function($row){
                        $dataCracking['id'] = $row->id;
                        return view('components.production.cracking.button-action', $dataCracking);
                    }) */
                    ->rawColumns([
                        'no_bagian',
                        'label_cracking',
                        'berat_bruto_tf_cracking',
                        'berat_sak_tf_cracking',
                        'berat_bruto_cracking',
                        'berat_netto_cracking',
                        'susut_cracking',
                        'status',
                        'save',
                        'reset',
                        /* ,'keterangan',
                         'action' */
                    ])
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
                ->with('warning', 'Anda tidak diperbolehkan masuk ke Transfer Produksi Cracking!');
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
                $countTotalCracking = DB::table('crackings')
                    ->select('crackings.*')
                    ->where('crackings.id_production', $id)
                    ->where('crackings.id_label', $sid)
                    ->count();
                if ($countTotalCracking) {
                    return json_encode(['code' => 1, 'count' => $countTotalCracking]);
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
                ->with('warning', 'Anda tidak diperbolehkan masuk ke Transfer Produksi Cracking!');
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
                $countTotalSusutWeight = DB::table('crackings')
                    ->join('labels', 'labels.id', 'crackings.id_label')
                    ->select('crackings.*', 'labels.id')
                    ->where('crackings.id_production', $id)
                    ->where('crackings.id_label', $sid)
                    ->pluck('crackings.susut_cracking')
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
                ->with('warning', 'Anda tidak diperbolehkan masuk ke Transfer Produksi Cracking!');
        } else {
            Auth::Logout();
            return redirect()
                ->route('auth-login')
                ->with('info', 'Akun Anda tidak diperbolehkan masuk kedalam sistem.');
        }
    }

    public function save(Request $request, $id, $sid, $tid, $fid)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $pluck_label = DB::table('labels')
                    ->where('labels.id', $sid)
                    ->pluck('labels.label')
                    ->first();
                $crackings_data = DB::table('crackings')
                    ->where('id_production', $id)
                    ->where('id_label', $sid)
                    ->where('no_bagian', $tid)
                    ->where('id', $fid)
                    ->first();
                if (!$crackings_data) {
                    return json_encode(['code' => 0, 'message' => 'Tambah data Cracking gagal']);
                } else {
                    $crackings_update = DB::table('crackings')
                        ->where('id_production', $id)
                        ->where('id_label', $sid)
                        ->where('no_bagian', $tid)
                        ->where('id', $fid)
                        ->update([
                            'berat_bruto_tf_cracking' => $request['berat_bruto_tf'],
                            'berat_sak_tf_cracking' => $request['berat_sak_tf'],
                            'berat_bruto_cracking' => $request['berat_bruto'],
                            'berat_netto_cracking' => $request['berat_netto'],
                            'susut_cracking' => $request['berat_susut'],
                            'updated_by' => Auth::user()->id,
                            'updated_at' => Carbon::now(),
                        ]);
                    DB::table('histories')->insert([
                        'name_history' => 'Save Cracking',
                        'content_history' => 'Simpan Cracking Berhasil - ' . $pluck_label . ' - ' . $tid,
                        'alert_history' => 'warning',
                        'action_history' => 'edit',
                        'status' => 1,
                        'created_by' => Auth::user()->id,
                        'created_at' => Carbon::now(),
                        'updated_by' => Auth::user()->id,
                        'updated_at' => Carbon::now(),
                    ]);
                    if ($crackings_update) {
                        return json_encode(['code' => 1, 'message' => 'Simpan Cracking Berhasil ' . $pluck_label . '-' . $tid]);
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
                ->with('warning', 'Anda tidak diperbolehkan masuk ke Transfer Produksi Cracking!');
        } else {
            Auth::Logout();
            return redirect()
                ->route('auth-login')
                ->with('info', 'Akun Anda tidak diperbolehkan masuk kedalam sistem.');
        }
    }

    public function save_all(Request $request, $id, $sid)
    {
        return redirect()
            ->route('share-line')
            ->with('success', 'Simpan Cracking berhasil. Mohon isi data Share Line.');
    }

    public function save_all_without_cracking(Request $request, $id, $sid)
    {
        $pluck_label = DB::table('labels')
            ->where('labels.id', $sid)
            ->pluck('labels.label')
            ->first();
        $getDetailTransfer = DB::table('production_details')
            ->join('productions', 'productions.id', 'production_details.id_production')
            ->join('label_details', 'label_details.no_bagian', 'production_details.no_bagian')
            ->select('production_details.*')
            ->where('production_details.id_production', $id)
            ->where('productions.id', $id)
            ->where('production_details.id_label', $sid)
            ->where('label_details.id_label', $sid)
            ->get();
        foreach ($getDetailTransfer as $key => $getDetailTransfer) {
            $crackings_update = DB::table('crackings')
                ->where('id_production', $id)
                ->where('id_label', $sid)
                ->where('no_bagian', $getDetailTransfer->no_bagian)
                ->update([
                    'berat_bruto_tf_cracking' => $getDetailTransfer->berat_bruto_tf,
                    'berat_sak_tf_cracking' => $getDetailTransfer->berat_sak_tf,
                    'berat_bruto_cracking' => $getDetailTransfer->berat_bruto_tf,
                    'berat_netto_cracking' => $getDetailTransfer->berat_bersih,
                    'susut_cracking' => 0,
                    'updated_by' => Auth::user()->id,
                    'updated_at' => Carbon::now(),
                ]);
        }
        DB::table('histories')->insert([
            'name_history' => 'Update Cracking Without Save',
            'content_history' => 'Update Tanpa Cracking - ' . $pluck_label,
            'alert_history' => 'danger',
            'action_history' => 'trash',
            'status' => 1,
            'created_by' => Auth::user()->id,
            'created_at' => Carbon::now(),
            'updated_by' => Auth::user()->id,
            'updated_at' => Carbon::now(),
        ]);
        return redirect()
            ->route('share-line')
            ->with('success', 'Simpan Transfer tanpa Cracking berhasil. Mohon isi data Share Line.');
    }

    public function destroy(Request $request, $id, $sid, $tid)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $pluck_label = DB::table('labels')
                    ->where('labels.id', $sid)
                    ->pluck('labels.label')
                    ->first();
                $delete_cracking = DB::table('crackings')
                    ->where('crackings.id_production', $id)
                    ->where('crackings.id_label', $sid)
                    ->where('crackings.no_bagian', $tid)
                    ->delete();
                /* $delete_pre_cracking = DB::table('pre_crackings')
            ->where('pre_crackings.id_production', $id)
            ->where('pre_crackings.id_label', $sid)
            ->where('pre_crackings.no_bagian', $tid)
            ->update(array(
                'status'=>0,
                'updated_by'=>Auth::user()->id,
                'updated_at'=>Carbon::now()
            )); */
                $delete_detail_production = DB::table('production_details')
                    ->where('production_details.id_production', $id)
                    ->where('production_details.id_label', $sid)
                    ->where('production_details.no_bagian', $tid)
                    ->update([
                        'status' => 0,
                        'updated_by' => Auth::user()->id,
                        'updated_at' => Carbon::now(),
                    ]);
                DB::table('histories')->insert([
                    'name_history' => 'Delete Cracking',
                    'content_history' => 'Delete Cracking - ' . $pluck_label . ' - ' . $tid,
                    'alert_history' => 'danger',
                    'action_history' => 'trash',
                    'status' => 1,
                    'created_by' => Auth::user()->id,
                    'created_at' => Carbon::now(),
                    'updated_by' => Auth::user()->id,
                    'updated_at' => Carbon::now(),
                ]);
                DB::table('histories')->insert([
                    'name_history' => 'Update Production Detail Cracking',
                    'content_history' => 'Update Detail Produksi - ' . $pluck_label . ' - ' . $tid,
                    'alert_history' => 'warning',
                    'action_history' => 'edit',
                    'status' => 1,
                    'created_by' => Auth::user()->id,
                    'created_at' => Carbon::now(),
                    'updated_by' => Auth::user()->id,
                    'updated_at' => Carbon::now(),
                ]);
                /* DB::table('histories')
                ->insert([
                    'name_history' => 'Update Pre Cracking',
                    'content_history' => 'Update Pre Cracking - ' . $pluck_label,
                    'alert_history' => 'success',
                    'action_history' => 'plus',
                    'status' => 1,
                    'created_by' => Auth::user()->id,
                    'created_at' => Carbon::now(),
                    'updated_by' => Auth::user()->id,
                    'updated_at' => Carbon::now()
                ]); */
                if ($delete_cracking) {
                    return json_encode(['code' => 1, 'message' => 'Hapus Cracking berhasil. Cracking. : ' . $pluck_label . ' - ' . $tid]);
                } else {
                    return json_encode(['code' => 0, 'message' => 'Cracking ' . $pluck_label . ' - ' . $tid . ' gagal dihapus, mohon coba ulang.']);
                }
            } else {
                return redirect()
                    ->back()
                    ->with('danger', 'Akses tidak diijinkan!');
            }
        } elseif ($this->role() == 'redirect') {
            return redirect()
                ->route('dashboard')
                ->with('warning', 'Anda tidak diperbolehkan masuk ke Transfer Produksi Cracking!');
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
                $delete_all_cracking = DB::table('crackings')
                    ->where('crackings.id_production', $id)
                    ->where('crackings.id_label', $sid)
                    ->delete();
                $delete_all_detail_production = DB::table('production_details')
                    ->where('production_details.id_production', $id)
                    ->where('production_details.id_label', $sid)
                    ->update([
                        'status' => 0,
                        'updated_by' => Auth::user()->id,
                        'updated_at' => Carbon::now(),
                    ]);
                /* $delete_pre_cracking = DB::table('pre_crackings')
                ->where('pre_crackings.id_production', $id)
                ->where('pre_crackings.id_label', $sid)
                ->where('pre_crackings.no_bagian', $tid)
                ->update(array(
                    'status' => 0,
                    'updated_by' => Auth::user()->id,
                    'updated_at' => Carbon::now()
                )); */
                DB::table('histories')->insert([
                    'name_history' => 'Delete Cracking',
                    'content_history' => 'Delete Cracking - ' . $pluck_label,
                    'alert_history' => 'danger',
                    'action_history' => 'trash',
                    'status' => 1,
                    'created_by' => Auth::user()->id,
                    'created_at' => Carbon::now(),
                    'updated_by' => Auth::user()->id,
                    'updated_at' => Carbon::now(),
                ]);
                DB::table('histories')->insert([
                    'name_history' => 'Update Production Detail Cracking',
                    'content_history' => 'Update Detail Produksi - ' . $pluck_label,
                    'alert_history' => 'warning',
                    'action_history' => 'edit',
                    'status' => 1,
                    'created_by' => Auth::user()->id,
                    'created_at' => Carbon::now(),
                    'updated_by' => Auth::user()->id,
                    'updated_at' => Carbon::now(),
                ]);
                /* DB::table('histories')
                ->insert([
                    'name_history' => 'Update Pre Cracking',
                    'content_history' => 'Update Pre Cracking - ' . $sid,
                    'alert_history' => 'success',
                    'action_history' => 'plus',
                    'status' => 1,
                    'created_by' => Auth::user()->id,
                    'created_at' => Carbon::now(),
                    'updated_by' => Auth::user()->id,
                    'updated_at' => Carbon::now()
                ]); */
                if ($delete_all_pre_cracking) {
                    return json_encode(['code' => 1, 'message' => 'Hapus Cracking berhasil. <br> Cracking. : ' . $pluck_label]);
                } else {
                    return json_encode(['code' => 0, 'message' => 'Cracking ' . $pluck_label . ' gagal dihapus, mohon coba sekali lagi.']);
                }
            } else {
                return redirect()
                    ->back()
                    ->with('danger', 'Akses tidak diijinkan!');
            }
        } elseif ($this->role() == 'redirect') {
            return redirect()
                ->route('dashboard')
                ->with('warning', 'Anda tidak diperbolehkan masuk ke Transfer Produksi Cracking!');
        } else {
            Auth::Logout();
            return redirect()
                ->route('auth-login')
                ->with('info', 'Akun Anda tidak diperbolehkan masuk kedalam sistem.');
        }
    }
}
