<?php

namespace App\Http\Controllers;

use DataTables;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class LabelDetailController extends Controller
{
    public function role()
    {
        if (Auth::user()->role == 'SA' || Auth::user()->role == 'DU' || Auth::user()->role == 'FIN' || Auth::user()->role == 'MO' || Auth::user()->role == 'HRD' || Auth::user()->role == 'AUD' || Auth::user()->role == 'KW' || Auth::user()->role == 'AWH' || Auth::user()->role == 'KQC' || Auth::user()->role == 'QC' || Auth::user()->role == 'KP' || Auth::user()->role == 'SP') {
            return 'grant';
        } elseif (Auth::user()->role == 'AP') {
            return 'redirect';
        } elseif (Auth::user()->role == 'KB' || Auth::user()->role == '' || Auth::user()->role == ' ' || Auth::user()->role == null) {
            return 'logout';
        }
    }

    public function index(Request $request, $id)
    {
        if ($this->role() == 'grant') {
            $initialsName = Auth::user()->name;
            $name_array = explode(' ', trim($initialsName));
            $firstName = $name_array[0];
            $lastName = $name_array[count($name_array) - 1];
            $listSackWeight = DB::table('sack_weights')->get();
            $countTotalSackWeight = DB::table('label_details')
                ->join('labels', 'labels.id', 'label_details.id_label')
                ->select('label_details.berat_sak', 'labels.id')
                ->where('label_details.id_label', $id)
                ->where('labels.id', $id)
                ->first();
            $countTotalSampleWeight = DB::table('labels')
                ->where('labels.id', $id)
                ->pluck('berat_sampel')
                ->first();
            $notes = DB::table('labels')
                ->where('labels.id', $id)
                ->pluck('notes')
                ->first();
            $dataLabel = DB::table('labels')
                ->join('raw_materials', 'raw_materials.id', 'labels.id_bahan_baku')
                ->join('suppliers', 'suppliers.id', 'labels.id_supplier')
                ->join('users as users1', 'users1.id', 'labels.created_by')
                ->select('raw_materials.nama_bahan_baku', 'raw_materials.kode_bahan_baku', 'suppliers.nama_supplier', 'suppliers.kode_supplier', 'labels.*', 'users1.name as created_by')
                ->where('labels.id', $id)
                ->first();
            $dataDetailLabel = DB::table('label_details')
                ->join('labels', 'labels.id', 'label_details.id_label')
                ->select('label_details.id_label', 'label_details.no_bagian', 'label_details.berat_bruto', 'label_details.berat_sak', 'label_details.berat_netto', 'label_details.label_detail', 'label_details.label_detail_barcode', 'label_details.status', 'labels.*')
                ->where('label_details.id_label', $id)
                ->where('labels.id', $id)
                ->get();

            return view('label/detail-label-print', compact('firstName', 'lastName', 'listSackWeight', 'countTotalSampleWeight', 'countTotalSackWeight', 'dataLabel', 'dataDetailLabel', 'notes'));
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

    public function get_count_sack_label(Request $request, $id)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $countTotalDetailLabel = DB::table('label_details')
                    ->join('labels', 'labels.id', 'label_details.id_label')
                    ->select('label_details.*', 'labels.*')
                    ->where('label_details.id_label', $id)
                    ->where('labels.id', $id)
                    ->count();
                if ($countTotalDetailLabel) {
                    return json_encode(['code' => 1, 'count_label' => $countTotalDetailLabel]);
                } else {
                    return json_encode(['code' => 0, 'count_label' => '0']);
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

    public function get_total_sack_weight(Request $request, $id)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $countTotalWeightEstimation = DB::table('label_details')
                    ->join('labels', 'labels.id', 'label_details.id_label')
                    ->select('label_details.*', 'labels.id')
                    ->where('label_details.id_label', $id)
                    ->where('labels.id', $id)
                    ->pluck('label_details.berat_netto')
                    ->sum();
                if ($countTotalWeightEstimation) {
                    return json_encode(['code' => 1, 'weights_label' => number_format($countTotalWeightEstimation, 2)]);
                } else {
                    return json_encode(['code' => 0, 'weights_label' => '0']);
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

    public function get_total_sack_weight_sample(Request $request, $id)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $countTotalWeightEstimation = DB::table('label_details')
                    ->join('labels', 'labels.id', 'label_details.id_label')
                    ->select('label_details.*', 'labels.id')
                    ->where('label_details.id_label', $id)
                    ->where('labels.id', $id)
                    ->pluck('label_details.berat_netto')
                    ->sum();
                $countTotalSampleWeight = DB::table('labels')
                    ->where('labels.id', $id)
                    ->pluck('berat_sampel')
                    ->first();
                $sampleWeights = $countTotalWeightEstimation - $countTotalSampleWeight;
                if ($sampleWeights) {
                    return json_encode(['code' => 1, 'weights_label' => number_format($sampleWeights, 2)]);
                } else {
                    return json_encode(['code' => 0, 'weights_label' => '0']);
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

    public function get_sack_weight(Request $request, $id)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $getSackWeightBefore = DB::table('label_details')
                    ->join('labels', 'labels.id', 'label_details.id_label')
                    ->select('label_details.berat_sak', 'labels.id')
                    ->where('label_details.id_label', $id)
                    ->where('labels.id', $id)
                    ->first();
                $listSackWeight = DB::table('sack_weights')
                    ->where('status', 1)
                    ->get();
                $sackLists = '';
                if (! $getSackWeightBefore) {
                    $sackLists .= '<option disabled="disabled" selected="selected" value="default_option">- Berat Sak (Kg) -</option>';
                    foreach ($listSackWeight as $key => $listSackWeight) {
                        $sackLists .= '<option value="'.$listSackWeight->sack_weight.'">'.$listSackWeight->sack_weight.' Kg</option>';
                    }
                } else {
                    $sackLists .= '<option disabled="disabled" value="default_option">- Berat Sak Lama (Kg) -</option>';
                    $sackLists .= '<option selected="selected" value="'.$getSackWeightBefore->berat_sak.'">'.$getSackWeightBefore->berat_sak.' Kg</option>';
                    $sackLists .= '<option disabled="disabled" value="default_option">- Berat Sak Baru (Kg) -</option>';
                    foreach ($listSackWeight as $key => $listSackWeight) {
                        $sackLists .= '<option value="'.$listSackWeight->sack_weight.'">'.$listSackWeight->sack_weight.' Kg</option>';
                    }
                }
                $data = [
                    'sack_weights' => $sackLists,
                    'code' => 1,
                ];

                return json_encode($data);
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

    public function save_sample_weight(Request $request, $id)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $sampleWeight = $request['sample_weight'];
                if ($sampleWeight != null) {
                    $updateSampleWeightBefore = DB::table('labels')
                        ->where('labels.id', $id)
                        ->update([
                            'berat_sampel' => $sampleWeight,
                            'updated_by' => Auth::user()->id,
                            'updated_at' => Carbon::now(),
                        ]);
                    DB::table('histories')->insert([
                        'name_history' => 'Add Sample Weight',
                        'content_history' => 'Tambah Berat Sample - '.$sampleWeight.' Kg',
                        'alert_history' => 'warning',
                        'action_history' => 'edit',
                        'status' => 1,
                        'created_by' => Auth::user()->id,
                        'created_at' => Carbon::now(),
                        'updated_by' => Auth::user()->id,
                        'updated_at' => Carbon::now(),
                    ]);
                    if ($updateSampleWeightBefore) {
                        return json_encode(['code' => 1, 'message' => 'Update Berat Sample berhasil. <br> Berat: '.$sampleWeight.' Kg']);
                    } else {
                        return json_encode(['code' => 0, 'message' => 'Berat Sample '.$sampleWeight.' Kg gagal ditambahkan, mohon isikan ulang.']);
                    }
                } else {
                    return json_encode(['code' => 0, 'message' => 'Input Berat Sample kosong, mohon isikan ulang.']);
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

    public function save_notes(Request $request, $id)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $notes = $request['sample_notes'];
                if ($notes != null) {
                    $updateNotesBefore = DB::table('labels')
                        ->where('labels.id', $id)
                        ->update([
                            'notes' => $notes,
                            'updated_by' => Auth::user()->id,
                            'updated_at' => Carbon::now(),
                        ]);
                    DB::table('histories')->insert([
                        'name_history' => 'Add Notes',
                        'content_history' => 'Tambah Catatan : '.$notes,
                        'alert_history' => 'warning',
                        'action_history' => 'edit',
                        'status' => 1,
                        'created_by' => Auth::user()->id,
                        'created_at' => Carbon::now(),
                        'updated_by' => Auth::user()->id,
                        'updated_at' => Carbon::now(),
                    ]);
                    if ($updateNotesBefore) {
                        return json_encode(['code' => 1, 'message' => 'Update Notes berhasil. <br> Catatan : '.$notes]);
                    } else {
                        return json_encode(['code' => 0, 'message' => 'Notes '.$notes.' gagal ditambahkan, mohon isikan ulang.']);
                    }
                } else {
                    return json_encode(['code' => 0, 'message' => 'Input notes kosong, mohon isikan ulang.']);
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

    public function get_all_detail_label(Request $request, $id)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $dataDetailLabel = DB::table('label_details')
                    ->join('labels', 'labels.id', 'label_details.id_label')
                    ->select(
                        'label_details.id',
                        'label_details.id_label',
                        'label_details.no_bagian',
                        'label_details.berat_bruto',
                        'label_details.berat_sak',
                        'label_details.berat_netto',
                        'label_details.label_detail',
                        'label_details.label_detail_barcode',
                        'label_details.status',
                    )
                    ->where('label_details.id_label', $id)
                    ->where('labels.id', $id);

                return Datatables::of($dataDetailLabel)
                    ->addIndexColumn()
                    ->addColumn('check', function ($row) {
                        $dataDetailLabel['no_bagian'] = $row->no_bagian;

                        return view('components.label.detail.check-button', $dataDetailLabel);
                    })
                    ->addColumn('no_bagian', function ($row) {
                        $dataDetailLabel['no_bagian'] = $row->no_bagian;

                        return view('components.label.detail.no-bagian', $dataDetailLabel);
                    })
                    ->addColumn('berat_bruto', function ($row) {
                        $dataDetailLabel['no_bagian'] = $row->no_bagian;
                        $dataDetailLabel['berat_bruto'] = $row->berat_bruto;

                        return view('components.label.detail.berat-bruto', $dataDetailLabel);
                    })
                    ->addColumn('berat_sak', function ($row) {
                        $dataDetailLabel['no_bagian'] = $row->no_bagian;
                        $dataDetailLabel['berat_sak'] = $row->berat_sak;

                        return view('components.label.detail.berat-sak', $dataDetailLabel);
                    })
                    ->addColumn('berat_netto', function ($row) {
                        $dataDetailLabel['no_bagian'] = $row->no_bagian;
                        $dataDetailLabel['berat_netto'] = $row->berat_netto;

                        return view('components.label.detail.berat-netto', $dataDetailLabel);
                    })
                    ->addColumn('status', function ($row) {
                        $dataDetailLabel['no_bagian'] = $row->no_bagian;
                        $dataDetailLabel['status'] = $row->status;

                        return view('components.label.detail.status', $dataDetailLabel);
                    })
                /* ->addColumn('keterangan', function($row){
                $dataDetailLabel['created_by'] = $row->created_by;
                $dataDetailLabel['created_at'] = $row->created_at;
                return view('components.label.detail.date', $dataDetailLabel);
                }) */
                    ->addColumn('print', function ($row) {
                        $dataDetailLabel['id'] = $row->id;
                        $dataDetailLabel['no_bagian'] = $row->no_bagian;
                        $dataDetailLabel['status'] = $row->status;

                        return view('components.label.detail.button-print', $dataDetailLabel);
                    })
                    ->addColumn('delete', function ($row) {
                        $dataDetailLabel['id'] = $row->id;
                        $dataDetailLabel['no_bagian'] = $row->no_bagian;
                        $dataDetailLabel['status'] = $row->status;

                        return view('components.label.detail.button-delete', $dataDetailLabel);
                    })
                    ->rawColumns(['check', 'no_bagian', 'berat_bruto', 'berat_sak', 'berat_netto', 'status' /* ,'keterangan' */, 'print', 'delete'])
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

    public function add_sack_weight(Request $request)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $addSackWeight = DB::table('sack_weights')->insert([
                    'sack_weight' => $request['berat_sak_baru'],
                    'status' => 1,
                    'created_by' => Auth::user()->id,
                    'created_at' => Carbon::now(),
                    'updated_by' => Auth::user()->id,
                    'updated_at' => Carbon::now(),
                ]);
                DB::table('histories')->insert([
                    'name_history' => 'Add Sack Weight',
                    'content_history' => 'Tambah Berat Sak - '.$request['berat_sak_baru'].' Kg',
                    'alert_history' => 'success',
                    'action_history' => 'plus',
                    'status' => 1,
                    'created_by' => Auth::user()->id,
                    'created_at' => Carbon::now(),
                    'updated_by' => Auth::user()->id,
                    'updated_at' => Carbon::now(),
                ]);
                if ($addSackWeight) {
                    return json_encode(['code' => 1, 'message' => 'Tambah Berat Sak berhasil. <br> Berat: '.$request['berat_sak_baru'].' Kg']);
                } else {
                    return json_encode(['code' => 0, 'message' => 'Berat Sak '.$request['berat_sak_baru'].' Kg gagal ditambahkan, mohon isikan ulang.']);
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

    public function add_detail(Request $request, $id)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                // $sackWeight = $request['berat_sak'];
                $sackWeight = 0;
                $lastID = DB::table('label_details')
                    ->where('id_label', $id)
                    ->latest()
                    ->pluck('no_bagian')
                    ->first();
                $newNoBagian = $lastID + 1;
                $id_labels = DB::table('labels')
                    ->where('id', $id)
                    ->pluck('id')
                    ->first();
                $labels = DB::table('labels')
                    ->where('id', $id)
                    ->pluck('label')
                    ->first();
                $labels_barcodes = DB::table('labels')
                    ->where('id', $id)
                    ->pluck('label_barcode')
                    ->first();
                $labels_details_data = DB::table('label_details')
                    ->where('id_label', $id)
                    ->where('no_bagian', $newNoBagian)
                    ->first();
                $label_detail = $labels.'/'.$newNoBagian;
                $label_detail_barcode = $labels_barcodes.$newNoBagian;
                if (! $labels_details_data) {
                    if ($sackWeight == null || $sackWeight == 0 || $sackWeight == '' || $sackWeight == ' ') {
                        $add_label_detail = DB::table('label_details')->insert([
                            'id_label' => $id,
                            'no_bagian' => $newNoBagian,
                            'berat_bruto' => '',
                            'berat_sak' => '',
                            'berat_netto' => '',
                            'label_detail' => $label_detail,
                            'label_detail_barcode' => $label_detail_barcode,
                            'status' => 0,
                            'created_by' => Auth::user()->id,
                            'created_at' => Carbon::now(),
                            'updated_by' => Auth::user()->id,
                            'updated_at' => Carbon::now(),
                        ]);
                    } else {
                        $add_label_detail = DB::table('label_details')->insert([
                            'id_label' => $id,
                            'no_bagian' => $newNoBagian,
                            'berat_bruto' => '',
                            'berat_sak' => $sackWeight,
                            'berat_netto' => '',
                            'label_detail' => $label_detail,
                            'label_detail_barcode' => $label_detail_barcode,
                            'status' => 0,
                            'created_by' => Auth::user()->id,
                            'created_at' => Carbon::now(),
                            'updated_by' => Auth::user()->id,
                            'updated_at' => Carbon::now(),
                        ]);
                    }
                    DB::table('histories')->insert([
                        'name_history' => 'Add Detail Label',
                        'content_history' => 'Tambah Detail Label - '.$label_detail,
                        'alert_history' => 'success',
                        'action_history' => 'plus',
                        'status' => 1,
                        'created_by' => Auth::user()->id,
                        'created_at' => Carbon::now(),
                        'updated_by' => Auth::user()->id,
                        'updated_at' => Carbon::now(),
                    ]);
                    if ($add_label_detail) {
                        return json_encode(['code' => 1, 'message' => 'Tambah Label Incoming Berhasil. Label: '.$label_detail]);
                    } else {
                        return json_encode(['code' => 0, 'message' => 'Tambah Label '.$label_detail.' gagal, mohon ulang sekali lagi.']);
                    }
                } else {
                    $update_label_detail = DB::table('label_details')
                        ->where('id_label', $id)
                        ->where('no_bagian', $newNoBagian)
                        ->update([
                            'berat_bruto' => $request['berat_bruto'],
                            'berat_sak' => $request['berat_sak'],
                            'berat_netto' => $request['berat_netto'],
                            'updated_by' => Auth::user()->id,
                            'updated_at' => Carbon::now(),
                        ]);
                    DB::table('histories')->insert([
                        'name_history' => 'Update Detail Label',
                        'content_history' => 'Update Detail Label - '.$label_detail,
                        'alert_history' => 'warning',
                        'action_history' => 'plus',
                        'status' => 1,
                        'created_by' => Auth::user()->id,
                        'created_at' => Carbon::now(),
                        'updated_by' => Auth::user()->id,
                        'updated_at' => Carbon::now(),
                    ]);
                    if ($update_label_detail) {
                        return json_encode(['code' => 1, 'message' => 'Update Label Incoming Berhasil. Label: '.$label_detail]);
                    } else {
                        return json_encode(['code' => 0, 'message' => 'Update Label '.$label_detail.' gagal, mohon ulang sekali lagi.']);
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
                ->with('warning', 'Anda tidak diperbolehkan masuk ke Incoming Bahan Baku!');
        } else {
            Auth::Logout();

            return redirect()
                ->route('auth-login')
                ->with('info', 'Akun Anda tidak diperbolehkan masuk kedalam sistem.');
        }
    }

    public function save_detail(Request $request, $id)
    {
        return redirect()
            ->route('transfer-produksi')
            ->with('success', 'Tambah Incoming Bahan Baku dan Print Label selesai, Silahkan isi form Transfer Produksi.');
    }

    public function save_print_label(Request $request, $id, $sid)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $id_labels = DB::table('labels')
                    ->where('id', $id)
                    ->pluck('id')
                    ->first();
                $labels = DB::table('labels')
                    ->where('id', $id)
                    ->pluck('label')
                    ->first();
                $labels_barcodes = DB::table('labels')
                    ->where('id', $id)
                    ->pluck('label_barcode')
                    ->first();
                $labels_details_data = DB::table('label_details')
                    ->where('id_label', $id)
                    ->where('no_bagian', $sid)
                    ->first();
                if (! $labels_details_data) {
                    $label_detail = $labels.'/'.$sid;
                    $label_detail_barcode = $labels_barcodes.$sid;
                    $label_detail_save = DB::table('label_details')->insert([
                        'id_label' => $id,
                        'no_bagian' => $sid,
                        'berat_bruto' => $request['berat_bruto'],
                        'berat_sak' => $request['berat_sak'],
                        'berat_netto' => $request['berat_netto'],
                        'label_detail' => $label_detail,
                        'label_detail_barcode' => $label_detail_barcode,
                        'status' => 0,
                        'created_by' => Auth::user()->id,
                        'created_at' => Carbon::now(),
                        'updated_by' => Auth::user()->id,
                        'updated_at' => Carbon::now(),
                    ]);
                    DB::table('histories')->insert([
                        'name_history' => 'Add Detail Label',
                        'content_history' => 'Tambah Detail Label - '.$label_detail,
                        'alert_history' => 'success',
                        'action_history' => 'plus',
                        'status' => 1,
                        'created_by' => Auth::user()->id,
                        'created_at' => Carbon::now(),
                        'updated_by' => Auth::user()->id,
                        'updated_at' => Carbon::now(),
                    ]);
                    if ($label_detail_save) {
                        return json_encode(['code' => 1, 'message' => 'Print Label Incoming '.$label_detail.' Berhasil']);
                    } else {
                        return json_encode(['code' => 0, 'message' => 'Print Label Incoming '.$label_detail.' gagal, mohon ulang sekali lagi.']);
                    }
                } else {
                    $pluck_label_detail = DB::table('label_details')
                        ->where('label_details.id_label', $id)
                        ->where('label_details.no_bagian', $sid)
                        ->pluck('label_details.label_detail')
                        ->first();
                    $label_detail_update = DB::table('label_details')
                        ->where('id_label', $id)
                        ->where('no_bagian', $sid)
                        ->update([
                            'berat_bruto' => $request['berat_bruto'],
                            'berat_sak' => $request['berat_sak'],
                            'berat_netto' => $request['berat_netto'],
                            'updated_by' => Auth::user()->id,
                            'updated_at' => Carbon::now(),
                        ]);
                    DB::table('histories')->insert([
                        'name_history' => 'Update Detail Label',
                        'content_history' => 'Update Detail Label - '.$pluck_label_detail,
                        'alert_history' => 'warning',
                        'action_history' => 'edit',
                        'status' => 1,
                        'created_by' => Auth::user()->id,
                        'created_at' => Carbon::now(),
                        'updated_by' => Auth::user()->id,
                        'updated_at' => Carbon::now(),
                    ]);
                    if ($label_detail_update) {
                        return json_encode(['code' => 1, 'message' => 'Print Label Incoming '.$pluck_label_detail.' Berhasil']);
                    } else {
                        return json_encode(['code' => 0, 'message' => 'Print Label Incoming '.$pluck_label_detail.' gagal, mohon ulang sekali lagi.']);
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
                ->with('warning', 'Anda tidak diperbolehkan masuk ke Incoming Bahan Baku!');
        } else {
            Auth::Logout();

            return redirect()
                ->route('auth-login')
                ->with('info', 'Akun Anda tidak diperbolehkan masuk kedalam sistem.');
        }
    }

    public function delete_detail(Request $request, $id, $sid)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $pluck_label_detail = DB::table('label_details')
                    ->where('label_details.id_label', $id)
                    ->where('label_details.no_bagian', $sid)
                    ->pluck('label_details.label_detail')
                    ->first();
                $delete_label_detail = DB::table('label_details')
                    ->where('label_details.id_label', $id)
                    ->where('label_details.no_bagian', $sid)
                    ->delete();
                DB::table('histories')->insert([
                    'name_history' => 'Delete Detail Label',
                    'content_history' => 'Hapus Detail Label - '.$pluck_label_detail,
                    'alert_history' => 'danger',
                    'action_history' => 'trash',
                    'status' => 1,
                    'created_by' => Auth::user()->id,
                    'created_at' => Carbon::now(),
                    'updated_by' => Auth::user()->id,
                    'updated_at' => Carbon::now(),
                ]);
                if ($delete_label_detail) {
                    return json_encode(['code' => 1, 'message' => 'Hapus Label Incoming berhasil. <br> Karung No. : '.$sid]);
                } else {
                    return json_encode(['code' => 0, 'message' => 'Label Incoming '.$pluck_label_detail.' gagal dihapus, mohon coba sekali lagi.']);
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

    public function delete_all_detail(Request $request, $id)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $labels = DB::table('labels')
                    ->where('id', $id)
                    ->pluck('label')
                    ->first();
                $delete_all_detail = DB::table('label_details')
                    ->where('label_details.id_label', $id)
                    ->delete();
                DB::table('histories')->insert([
                    'name_history' => 'Delete Detail Label',
                    'content_history' => 'Delete Detail Label - '.$labels,
                    'alert_history' => 'danger',
                    'action_history' => 'trash',
                    'status' => 1,
                    'created_by' => Auth::user()->id,
                    'created_at' => Carbon::now(),
                    'updated_by' => Auth::user()->id,
                    'updated_at' => Carbon::now(),
                ]);

                return json_encode(['code' => 1, 'message' => 'Label Incoming '.$labels.' Berhasil dikosongkan']);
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

    public function print_label(Request $request, $id, $sid)
    {
        $pluck_label_detail = DB::table('label_details')
            ->where('label_details.id_label', $id)
            ->where('label_details.no_bagian', $sid)
            ->pluck('label_details.label_detail')
            ->first();
        $printDetailLabel = DB::table('label_details')
            ->join('labels', 'labels.id', 'label_details.id_label')
            ->join('raw_materials', 'raw_materials.id', 'labels.id_bahan_baku')
            ->select('label_details.*', 'raw_materials.nama_bahan_baku')
            ->where('label_details.id_label', $id)
            ->where('label_details.no_bagian', $sid)
            ->first();
        DB::table('histories')->insert([
            'name_history' => 'Print Detail Label',
            'content_history' => 'Print Detail Label - '.$pluck_label_detail,
            'alert_history' => 'info',
            'action_history' => 'printer-fill',
            'status' => 1,
            'created_by' => Auth::user()->id,
            'created_at' => Carbon::now(),
            'updated_by' => Auth::user()->id,
            'updated_at' => Carbon::now(),
        ]);

        return view('label/print-label', compact('printDetailLabel'));
    }

    public function print_all_label(Request $request, $id, $data)
    {
        $labels = DB::table('labels')
            ->where('id', $id)
            ->pluck('label')
            ->first();
        $newData = str_replace('-', ',', $data);
        $arrayData = explode(',', $newData);
        $printAllDetailLabel = DB::table('label_details')
            ->join('labels', 'labels.id', 'label_details.id_label')
            ->join('raw_materials', 'raw_materials.id', 'labels.id_bahan_baku')
            ->select('label_details.*', 'raw_materials.nama_bahan_baku')
            ->where('label_details.id_label', $id)
            ->whereIn('label_details.no_bagian', $arrayData)
            ->get();
        DB::table('histories')->insert([
            'name_history' => 'Print Detail Label',
            'content_history' => 'Print Detail Label '.$labels.', No Karung: '.$newData,
            'alert_history' => 'info',
            'action_history' => 'printer-fill',
            'status' => 1,
            'created_by' => Auth::user()->id,
            'created_at' => Carbon::now(),
            'updated_by' => Auth::user()->id,
            'updated_at' => Carbon::now(),
        ]);

        return view('label/print-semua-label', compact('printAllDetailLabel'));
    }
}
