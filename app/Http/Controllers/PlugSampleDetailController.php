<?php

namespace App\Http\Controllers;

use DataTables;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Str;

class PlugSampleDetailController extends Controller
{
    /*
    For Status in Plug Samples
    0 in Sample
    1 in Metal Detector
    2 in Rapid Test
    3 in Warehouse
    4 in Product Authority
     */

    public function role()
    {
        if (Auth::user()->role == 'SA' || Auth::user()->role == 'FIN' || Auth::user()->role == 'MO' || Auth::user()->role == 'HRD' || Auth::user()->role == 'AUD' || Auth::user()->role == 'KW' || Auth::user()->role == 'AWH') {
            return 'grant';
        } elseif (Auth::user()->role == 'AP') {
            return 'grant';
        } elseif (Auth::user()->role == 'KP' || Auth::user()->role == 'SP') {
            return 'grant';
        } elseif (Auth::user()->role == 'KQC' || Auth::user()->role == 'QC') {
            return 'grant';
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
            $countDataDetailSample = DB::table('plug_sample_details')
                ->select('plug_sample_details.*')
                ->where('plug_sample_details.id_plug_sample', $id)
                ->count();
            $dataSample = DB::table('plug_samples')
                ->join('users as users1', 'users1.id', 'plug_samples.created_by')
                ->join('shifts', 'shifts.id', 'plug_samples.shift')
                ->select('plug_samples.id', 'plug_samples.date_sample', 'plug_samples.status', 'shifts.shift', 'plug_samples.created_at', 'users1.name as created_by')
                ->where('plug_samples.id', $id)
                ->first();
            $dataDetailSample = DB::table('plug_sample_details')
                ->join('plug_samples', 'plug_samples.id', 'plug_sample_details.id_plug_sample')
                ->select('*')
                ->where('id_plug_sample', $id)
                ->get();
            return view('warehouse/detail-plug-sample', compact('firstName', 'lastName', 'countDataDetailSample', 'dataSample', 'dataDetailSample'));
        } elseif ($this->role() == 'redirect') {
            return redirect()
                ->route('dashboard')
                ->with('warning', 'Anda tidak diperbolehkan masuk ke QC Sample!');
        } else {
            Auth::Logout();
            return redirect()
                ->route('auth-login')
                ->with('info', 'Akun Anda tidak diperbolehkan masuk kedalam sistem.');
        }
    }

    public function get_count_detail_plug_sample(Request $request, $id)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $countTotalSample = DB::table('plug_sample_details')
                    ->select('plug_sample_details.*')
                    ->where('plug_sample_details.id_plug_sample', $id)
                    ->count();
                if ($countTotalSample) {
                    return json_encode(['code' => 1, 'count' => $countTotalSample]);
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
                ->with('warning', 'Anda tidak diperbolehkan masuk ke QC Sample!');
        } else {
            Auth::Logout();
            return redirect()
                ->route('auth-login')
                ->with('info', 'Akun Anda tidak diperbolehkan masuk kedalam sistem.');
        }
    }

    public function all_detail_plug_sample(Request $request, $id)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $dataDetailSample = DB::table('plug_sample_details')
                    ->join('ultraviolets', 'ultraviolets.id', 'plug_sample_details.id_ultraviolet')
                    ->select('ultraviolets.label_ultraviolet', 'plug_sample_details.id', 'plug_sample_details.id_plug_sample', 'plug_sample_details.id_ultraviolet', 'plug_sample_details.label_sample', 'plug_sample_details.no_bagian', 'plug_sample_details.berat_sampel', 'plug_sample_details.sampel', 'plug_sample_details.hasil_sampel', 'plug_sample_details.status')
                    ->where('plug_sample_details.id_plug_sample', $id);
                return Datatables::of($dataDetailSample)
                    ->addIndexColumn()
                    ->addColumn('check', function ($row) {
                        $dataDetailSample['id'] = $row->id;
                        $dataDetailSample['id_ultraviolet'] = $row->id_ultraviolet;
                        $dataDetailSample['status'] = $row->status;
                        return view('components.warehouse.plug-sample.detail.check', $dataDetailSample);
                    })
                    ->addColumn('label', function ($row) {
                        $dataDetailSample['id'] = $row->id;
                        $dataDetailSample['label_sample'] = $row->label_sample;
                        $dataDetailSample['label_ultraviolet'] = $row->label_ultraviolet;
                        $dataDetailSample['no_bagian'] = $row->no_bagian;
                        return view('components.warehouse.plug-sample.detail.label', $dataDetailSample);
                    })
                    ->addColumn('sack_weight', function ($row) {
                        $dataDetailSample['id'] = $row->id;
                        $dataDetailSample['berat_sampel'] = $row->berat_sampel;
                        return view('components.warehouse.plug-sample.detail.sack-weight', $dataDetailSample);
                    })
                    ->addColumn('status_sample', function ($row) {
                        $dataDetailSample['id'] = $row->id;
                        $dataDetailSample['sampel'] = $row->sampel;
                        return view('components.warehouse.plug-sample.detail.status-sample', $dataDetailSample);
                    })
                    ->addColumn('sample_result', function ($row) {
                        $dataDetailSample['id'] = $row->id;
                        $dataDetailSample['hasil_sampel'] = $row->hasil_sampel;
                        return view('components.warehouse.plug-sample.detail.sample-result', $dataDetailSample);
                    })
                    ->addColumn('status', function ($row) {
                        $dataDetailSample['id'] = $row->id;
                        $dataDetailSample['status'] = $row->status;
                        return view('components.warehouse.plug-sample.detail.status', $dataDetailSample);
                    })
                    ->addColumn('save', function ($row) {
                        $dataDetailSample['id'] = $row->id;
                        $dataDetailSample['sampel'] = $row->sampel;
                        $dataDetailSample['hasil_sampel'] = $row->hasil_sampel;
                        $dataDetailSample['status'] = $row->status;
                        return view('components.warehouse.plug-sample.detail.button-save', $dataDetailSample);
                    })
                    ->addColumn('reset', function ($row) {
                        $dataDetailSample['id'] = $row->id;
                        $dataDetailSample['sampel'] = $row->sampel;
                        $dataDetailSample['hasil_sampel'] = $row->hasil_sampel;
                        $dataDetailSample['status'] = $row->status;
                        return view('components.warehouse.plug-sample.detail.button-delete', $dataDetailSample);
                    })
                    ->rawColumns(['check', 'label', 'sack_weight', 'status_sample', 'sample_result', 'status', 'save', 'reset'])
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
                ->with('warning', 'Anda tidak diperbolehkan masuk ke QC Sample!');
        } else {
            Auth::Logout();
            return redirect()
                ->route('auth-login')
                ->with('info', 'Akun Anda tidak diperbolehkan masuk kedalam sistem.');
        }
    }

    public function add_detail_plug_sample(Request $request, $id)
    {
        /* Unused, Backlog */if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $barcodeSample = Str::upper(Str::squish($request['barcode']));
                if ($barcodeSample != null) {
                    $checkBarcodeInUV = DB::table('ultraviolets')
                        ->select('*')
                        ->where('label_sample', $barcodeSample)
                        ->where('status', 0)
                        ->where('status_sample', 0)
                        ->where('ketentuan_karung', '>=', 10.04)
                        ->where('status_sorting', 1)
                        ->where('status_final', 1)
                        ->whereNotIn('status_ultraviolet', [94, 96, 97, 98, 99])
                        ->get();
                    $checkIfBarcodeInUVExists = DB::table('ultraviolets')
                        ->select('*')
                        ->where('label_sample', $barcodeSample)
                        ->where('status', 1)
                        ->where('status_sample', 1)
                        ->where('ketentuan_karung', '>=', 10.04)
                        ->where('status_sorting', 1)
                        ->where('status_final', 1)
                        ->whereNotIn('status_ultraviolet', [94, 96, 97, 98, 99])
                        ->first();
                    if ($checkBarcodeInUV) {
                        foreach ($checkBarcodeInUV as $key => $checkBarcodeInUV) {
                            for ($sackLists = 0; $sackLists < $checkBarcodeInUV->hasil_bagi_karung; $sackLists++) {
                                $addDetailSample = DB::table('plug_sample_details')->insertGetId([
                                    'id_plug_sample' => $id,
                                    'id_ultraviolet' => $checkBarcodeInUV->id,
                                    'label_sample' => $barcodeSample,
                                    'label_sample_barcode' => $barcodeSample,
                                    'no_bagian' => $sackLists + 1,
                                    'berat_sampel' => $checkBarcodeInUV->ketentuan_karung,
                                    'sampel' => 0,
                                    'hasil_sampel' => 0,
                                    'status' => 0,
                                    'created_by' => Auth::user()->id,
                                    'created_at' => Carbon::now(),
                                    'updated_by' => Auth::user()->id,
                                    'updated_at' => Carbon::now(),
                                ]);
                                $updateSampleInUV = DB::table('ultraviolets')
                                    ->where('label_sample', $barcodeSample)
                                    ->where('status', 0)
                                    ->where('ketentuan_karung', '>=', 10.04)
                                    ->where('status_sorting', 1)
                                    ->where('status_final', 1)
                                    ->update([
                                        'status' => 1,
                                        'updated_by' => Auth::user()->id,
                                        'updated_at' => Carbon::now(),
                                    ]);
                            }
                        }
                        $updateSampleInUV = DB::table('ultraviolets')
                            ->where('label_sample', $barcodeSample)
                            ->where('status_sample', 0)
                            ->where('ketentuan_karung', '>=', 10.04)
                            ->where('status_sorting', 1)
                            ->where('status_final', 1)
                            ->update([
                                'status_sample' => 1,
                                'updated_by' => Auth::user()->id,
                                'updated_at' => Carbon::now(),
                            ]);
                        if ($updateSampleInUV) {
                            $countDataDetailSample = DB::table('plug_sample_details')
                                ->where('id_plug_sample', $id)
                                ->where('label_sample', $barcodeSample)
                                ->where('status', 0)
                                ->select('*')
                                ->count();
                            DB::table('histories')->insert([
                                'name_history' => 'Add Detail Sample',
                                'content_history' => 'Tambah Detail Sample Berhasil - ' . $barcodeSample . ' - ' . $countDataDetailSample . ' Karung',
                                'alert_history' => 'success',
                                'action_history' => 'plus',
                                'status' => 1,
                                'created_by' => Auth::user()->id,
                                'created_at' => Carbon::now(),
                                'updated_by' => Auth::user()->id,
                                'updated_at' => Carbon::now(),
                            ]);
                            return json_encode(['code' => 1, 'message' => 'Barcode Sampel ' . $barcodeSample . ' berhasil disimpan']);
                        }
                    } elseif ($checkIfBarcodeInUVExists) {
                        return json_encode(['code' => 0, 'message' => 'Barcode Sampel sudah ada di Detail Sampel!']);
                    } else {
                        return json_encode(['code' => 0, 'message' => 'Barcode Sampel tidak ada di UV!']);
                    }
                } else {
                    return json_encode(['code' => 0, 'message' => 'Input Barcode Sampel tidak boleh kosong!']);
                }
            } else {
                return redirect()
                    ->back()
                    ->with('danger', 'Akses tidak diijinkan!');
            }
        } elseif ($this->role() == 'redirect') {
            return redirect()
                ->route('dashboard')
                ->with('warning', 'Anda tidak diperbolehkan masuk ke QC Sample!');
        } else {
            Auth::Logout();
            return redirect()
                ->route('auth-login')
                ->with('info', 'Akun Anda tidak diperbolehkan masuk kedalam sistem.');
        }
    }

    public function update_detail_plug_sample(Request $request, $id, $sid)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $sampleWeight = $request['sample'];
                $idDetailPlugSample = $request['sid'];
                if ($sampleWeight != null || $sampleWeight != 0) {
                    $getDataDetailSample = DB::table('plug_sample_details')
                        ->join('ultraviolets', 'ultraviolets.id', 'plug_sample_details.id_ultraviolet')
                        ->where('plug_sample_details.id', $idDetailPlugSample)
                        ->select('plug_sample_details.berat_sampel', 'plug_sample_details.no_bagian', 'ultraviolets.label_ultraviolet')
                        ->first();
                    $calcSample = number_format($getDataDetailSample->berat_sampel - $sampleWeight, 2);
                    $updateDetailSample = DB::table('plug_sample_details')
                        ->where('id', $idDetailPlugSample)
                        ->update([
                            'sampel' => $sampleWeight,
                            'hasil_sampel' => $calcSample,
                            'updated_by' => Auth::user()->id,
                            'updated_at' => Carbon::now(),
                        ]);
                    if ($updateDetailSample) {
                        DB::table('histories')->insert([
                            'name_history' => 'Update Detail Sample',
                            'content_history' => 'Update Detail Sample Berhasil - ' . $getDataDetailSample->label_ultraviolet . '/ ' . $getDataDetailSample->no_bagian,
                            'alert_history' => 'warning',
                            'action_history' => 'edit',
                            'status' => 1,
                            'created_by' => Auth::user()->id,
                            'created_at' => Carbon::now(),
                            'updated_by' => Auth::user()->id,
                            'updated_at' => Carbon::now(),
                        ]);
                        return json_encode(['code' => 1, 'message' => 'Input Sampel ' . $getDataDetailSample->label_ultraviolet . '/' . $getDataDetailSample->no_bagian . ' berhasil!']);
                    } else {
                        return json_encode(['code' => 0, 'message' => 'Input Sampel gagal disimpan!']);
                    }
                } else {
                    return json_encode(['code' => 0, 'message' => 'Input Sampel tidak boleh kosong!']);
                }
            } else {
                return redirect()
                    ->back()
                    ->with('danger', 'Akses tidak diijinkan!');
            }
        } elseif ($this->role() == 'redirect') {
            return redirect()
                ->route('dashboard')
                ->with('warning', 'Anda tidak diperbolehkan masuk ke QC Sample!');
        } else {
            Auth::Logout();
            return redirect()
                ->route('auth-login')
                ->with('info', 'Akun Anda tidak diperbolehkan masuk kedalam sistem.');
        }
    }

    public function reset_detail_plug_sample(Request $request, $id, $sid)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $idDetailPlugSample = $request['sid'];
                if ($idDetailPlugSample != null || $idDetailPlugSample != 0) {
                    $getDataDetailSample = DB::table('plug_sample_details')
                        ->join('ultraviolets', 'ultraviolets.id', 'plug_sample_details.id_ultraviolet')
                        ->where('plug_sample_details.id', $idDetailPlugSample)
                        ->select('plug_sample_details.no_bagian', 'ultraviolets.label_ultraviolet')
                        ->first();
                    $updateDetailSample = DB::table('plug_sample_details')
                        ->where('id', $idDetailPlugSample)
                        ->update([
                            'sampel' => null,
                            'hasil_sampel' => 0,
                            'updated_by' => Auth::user()->id,
                            'updated_at' => Carbon::now(),
                        ]);
                    if ($updateDetailSample) {
                        DB::table('histories')->insert([
                            'name_history' => 'Reset Detail Sample',
                            'content_history' => 'Reset Detail Sample Berhasil - ' . $getDataDetailSample->label_ultraviolet . '/ ' . $getDataDetailSample->no_bagian,
                            'alert_history' => 'warning',
                            'action_history' => 'edit',
                            'status' => 1,
                            'created_by' => Auth::user()->id,
                            'created_at' => Carbon::now(),
                            'updated_by' => Auth::user()->id,
                            'updated_at' => Carbon::now(),
                        ]);
                        return json_encode(['code' => 1, 'message' => 'Reset Sampel ' . $getDataDetailSample->label_ultraviolet . '/' . $getDataDetailSample->no_bagian . ' berhasil!']);
                    } else {
                        return json_encode(['code' => 0, 'message' => 'Reset Sampel gagal disimpan!']);
                    }
                } else {
                    return json_encode(['code' => 0, 'message' => 'Reset Sampel tidak boleh kosong!']);
                }
            } else {
                return redirect()
                    ->back()
                    ->with('danger', 'Akses tidak diijinkan!');
            }
        } elseif ($this->role() == 'redirect') {
            return redirect()
                ->route('dashboard')
                ->with('warning', 'Anda tidak diperbolehkan masuk ke QC Sample!');
        } else {
            Auth::Logout();
            return redirect()
                ->route('auth-login')
                ->with('info', 'Akun Anda tidak diperbolehkan masuk kedalam sistem.');
        }
    }

    public function destroy_detail_plug_sample(Request $request, $id, $data)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $newData = str_replace('-', ',', $data);
                $arrayData = explode(',', $newData);
                $checkRequestDataSample = $request['data'];
                if ($checkRequestDataSample != null) {
                    foreach ($arrayData as $key => $arrayData) {
                        $updateSampleInUV = DB::table('ultraviolets')
                            ->where('id', $arrayData)
                            ->where('status', 1)
                            ->where('status_sample', 1)
                            ->update([
                                'status' => 0,
                                'status_sample' => 0,
                                'updated_by' => Auth::user()->id,
                                'updated_at' => Carbon::now(),
                            ]);
                        $getDataDetailSample = DB::table('plug_sample_details')
                            ->where('id_ultraviolet', $arrayData)
                            ->pluck('label_sample')
                            ->first();
                        $getNumberDataDetailSample = DB::table('plug_sample_details')
                            ->where('id_ultraviolet', $arrayData)
                            ->select('*')
                            ->count();
                        if ($updateSampleInUV) {
                            DB::table('histories')->insert([
                                'name_history' => 'Delete Detail Sample',
                                'content_history' => 'Hapus Detail Sample Berhasil - ' . $getDataDetailSample . ' - ' . $getNumberDataDetailSample . ' Karung',
                                'alert_history' => 'danger',
                                'action_history' => 'trash',
                                'status' => 1,
                                'created_by' => Auth::user()->id,
                                'created_at' => Carbon::now(),
                                'updated_by' => Auth::user()->id,
                                'updated_at' => Carbon::now(),
                            ]);
                            $deleteDataDetailSample = DB::table('plug_sample_details')
                                ->where('id_ultraviolet', $arrayData)
                                ->delete();
                        }
                    }
                    return json_encode(['code' => 1, 'message' => 'Hapus Sampel berhasil!']);
                } else {
                    return json_encode(['code' => 0, 'message' => 'Hapus Sampel gagal!']);
                }
            } else {
                return redirect()
                    ->back()
                    ->with('danger', 'Akses tidak diijinkan!');
            }
        } elseif ($this->role() == 'redirect') {
            return redirect()
                ->route('dashboard')
                ->with('warning', 'Anda tidak diperbolehkan masuk ke QC Sample!');
        } else {
            Auth::Logout();
            return redirect()
                ->route('auth-login')
                ->with('info', 'Akun Anda tidak diperbolehkan masuk kedalam sistem.');
        }
    }
}
