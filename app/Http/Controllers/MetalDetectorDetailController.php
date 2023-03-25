<?php

namespace App\Http\Controllers;

use DataTables;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class MetalDetectorDetailController extends Controller
{
    /*
    For Status in Metal Detector
    0 in Metal Detector
    1 in Rapid Test
     */

    public function role()
    {
        if (Auth::user()->role == 'SA' || Auth::user()->role == 'DU' || Auth::user()->role == 'FIN' || Auth::user()->role == 'MO' || Auth::user()->role == 'HRD' || Auth::user()->role == 'AUD' || Auth::user()->role == 'KW' || Auth::user()->role == 'AWH') {
            return 'grant';
        } elseif (Auth::user()->role == 'AP') {
            return 'grant';
        } elseif (Auth::user()->role == 'KP' || Auth::user()->role == 'SP') {
            return 'grant';
        } elseif (Auth::user()->role == 'KQC' || Auth::user()->role == 'QC') {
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
            $countDataDetailMetalDetector = DB::table('metal_detector_details')
                ->select('metal_detector_details.*')
                ->where('metal_detector_details.id_metal_detector', $id)
                ->count();
            $dataMetalDetector = DB::table('metal_detectors')
                ->join('users as users1', 'users1.id', 'metal_detectors.created_by')
                ->join('shifts', 'shifts.id', 'metal_detectors.shift')
                ->join('pallet_productions', 'pallet_productions.id', 'metal_detectors.id_pallet_production')
                ->select('metal_detectors.id', 'metal_detectors.status', 'shifts.shift', 'pallet_productions.pallet_code', 'metal_detectors.created_at', 'users1.name as created_by')
                ->where('metal_detectors.id', $id)
                ->first();
            $dataDetailMetalDetector = DB::table('metal_detector_details')
                ->join('metal_detectors', 'metal_detectors.id', 'metal_detector_details.id_metal_detector')
                ->select('*')
                ->where('id_metal_detector', $id)
                ->get();

            return view('warehouse/detail-metal-detector', compact('firstName', 'lastName', 'countDataDetailMetalDetector', 'dataMetalDetector', 'dataDetailMetalDetector'));
        } elseif ($this->role() == 'redirect') {
            return redirect()
                ->route('dashboard')
                ->with('warning', 'Anda tidak diperbolehkan masuk ke Metal Detector!');
        } else {
            Auth::Logout();

            return redirect()
                ->route('auth-login')
                ->with('info', 'Akun Anda tidak diperbolehkan masuk kedalam sistem.');
        }
    }

    public function get_count_detail_metal_detector(Request $request, $id)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $countTotalMetalDetector = DB::table('metal_detector_details')
                    ->select('metal_detector_details.*')
                    ->where('metal_detector_details.id_metal_detector', $id)
                    ->count();
                if ($countTotalMetalDetector) {
                    return json_encode(['code' => 1, 'count' => $countTotalMetalDetector]);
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
                ->with('warning', 'Anda tidak diperbolehkan masuk ke Metal Detector!');
        } else {
            Auth::Logout();

            return redirect()
                ->route('auth-login')
                ->with('info', 'Akun Anda tidak diperbolehkan masuk kedalam sistem.');
        }
    }

    public function all_detail_metal_detector(Request $request, $id)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $dataDetailMetalDetector = DB::table('metal_detector_details')
                    ->join('ultraviolets', 'ultraviolets.id', 'metal_detector_details.id_ultraviolet')
                    ->join('plug_sample_details', 'plug_sample_details.id', 'metal_detector_details.id_plug_sample_detail')
                    ->select('ultraviolets.label_ultraviolet', 'metal_detector_details.id', 'metal_detector_details.id_plug_sample_detail', 'metal_detector_details.id_metal_detector', 'metal_detector_details.id_ultraviolet', 'plug_sample_details.no_bagian', 'plug_sample_details.hasil_sampel', 'plug_sample_details.sampel', 'metal_detector_details.status_sack', 'metal_detector_details.status_sample', 'metal_detector_details.status')
                    ->where('metal_detector_details.id_metal_detector', $id);

                return Datatables::of($dataDetailMetalDetector)
                    ->addIndexColumn()
                    ->addColumn('check', function ($row) {
                        $dataDetailMetalDetector['id'] = $row->id;
                        $dataDetailMetalDetector['id_plug_sample_detail'] = $row->id_plug_sample_detail;
                        $dataDetailMetalDetector['status'] = $row->status;
                        
                        return view('components.warehouse.metal-detector.detail.check', $dataDetailMetalDetector);
                    })
                    ->addColumn('label', function ($row) {
                        $dataDetailMetalDetector['id'] = $row->id;
                        $dataDetailMetalDetector['label_ultraviolet'] = $row->label_ultraviolet;
                        $dataDetailMetalDetector['no_bagian'] = $row->no_bagian;

                        return view('components.warehouse.metal-detector.detail.label', $dataDetailMetalDetector);
                    })
                    ->addColumn('status_sack', function ($row) {
                        $dataDetailMetalDetector['id'] = $row->id;
                        $dataDetailMetalDetector['hasil_sampel'] = $row->hasil_sampel;
                        $dataDetailMetalDetector['status_sack'] = $row->status_sack;

                        return view('components.warehouse.metal-detector.detail.status-sack', $dataDetailMetalDetector);
                    })
                    ->addColumn('status_sample', function ($row) {
                        $dataDetailMetalDetector['id'] = $row->id;
                        $dataDetailMetalDetector['sampel'] = $row->sampel;
                        $dataDetailMetalDetector['status_sample'] = $row->status_sample;

                        return view('components.warehouse.metal-detector.detail.status-sample', $dataDetailMetalDetector);
                    })
                    ->addColumn('status', function ($row) {
                        $dataDetailMetalDetector['id'] = $row->id;
                        $dataDetailMetalDetector['status'] = $row->status;

                        return view('components.warehouse.metal-detector.detail.status', $dataDetailMetalDetector);
                    })
                    ->addColumn('save', function ($row) {
                        $dataDetailMetalDetector['id'] = $row->id;
                        $dataDetailMetalDetector['status_sack'] = $row->status_sack;
                        $dataDetailMetalDetector['status_sample'] = $row->status_sample;
                        $dataDetailMetalDetector['status'] = $row->status;

                        return view('components.warehouse.metal-detector.detail.button-save', $dataDetailMetalDetector);
                    })
                    ->addColumn('reset', function ($row) {
                        $dataDetailMetalDetector['id'] = $row->id;
                        $dataDetailMetalDetector['status_sack'] = $row->status_sack;
                        $dataDetailMetalDetector['status_sample'] = $row->status_sample;
                        $dataDetailMetalDetector['status'] = $row->status;

                        return view('components.warehouse.metal-detector.detail.button-delete', $dataDetailMetalDetector);
                    })
                    ->rawColumns(['check', 'label', 'status_sack', 'status_sample', 'status', 'save', 'reset'])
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
                ->with('warning', 'Anda tidak diperbolehkan masuk ke Metal Detector!');
        } else {
            Auth::Logout();

            return redirect()
                ->route('auth-login')
                ->with('info', 'Akun Anda tidak diperbolehkan masuk kedalam sistem.');
        }
    }

    public function add_detail_metal_detector(Request $request, $id)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $barcode = Str::upper(Str::squish($request['barcode']));
                if ($barcode != null || ! $barcode || $barcode != '') {
                    $getDataMetalDetector = DB::table('metal_detectors')
                        ->where('id', $id)
                        ->select('*')
                        ->first();
                    $getActiveMetalDectorDataSampleDetail = DB::table('plug_sample_details')
                        ->where('label_sample_barcode', $barcode)
                        ->where('status', 1)
                        ->select('*')
                        ->first();
                    $getLabelDataSampleDetail = DB::table('plug_sample_details')
                        ->where('label_sample_barcode', $barcode)
                        ->select('*')
                        ->first();
                    if (! $getLabelDataSampleDetail) {
                        return json_encode(['code' => 0, 'message' => 'Input Scan Sampel pada Sampel tidak ditemukan!']);
                    } elseif ($getActiveMetalDectorDataSampleDetail) {
                        return json_encode(['code' => 0, 'message' => 'Input Scan Sampel pada Metal Detector Sudah ada!']);
                    } elseif ($getLabelDataSampleDetail || ! $getActiveMetalDectorDataSampleDetail) {
                        $getDataSampleDetail = DB::table('plug_sample_details')
                            ->where('label_sample_barcode', $barcode)
                            ->where('status', 0)
                            ->whereNotIn('status', [1, 3])
                        // ->whereNot('berat_sampel', 0)
                        // ->whereNot('sampel', 0)
                        // ->whereNot('sampel', null)
                        // ->whereNot('hasil_sampel', 0)
                            ->select('*')
                            ->first();
                        if ($getDataSampleDetail) {
                            $addDetailMetalDetector = DB::table('metal_detector_details')->insertGetId([
                                'id_pallet_production' => $getDataMetalDetector->id_pallet_production,
                                'id_metal_detector' => $getDataMetalDetector->id,
                                'id_plug_sample' => $getDataSampleDetail->id_plug_sample,
                                'id_plug_sample_detail' => $getDataSampleDetail->id,
                                'id_ultraviolet' => $getDataSampleDetail->id_ultraviolet,
                                'status_sack' => null,
                                'status_sample' => null,
                                'status' => 0,
                                'created_by' => Auth::user()->id,
                                'created_at' => Carbon::now(),
                                'updated_by' => Auth::user()->id,
                                'updated_at' => Carbon::now(),
                            ]);
                            if ($addDetailMetalDetector) {
                                $updateDetailSample = DB::table('plug_sample_details')
                                    ->where('label_sample_barcode', $barcode)
                                    ->update([
                                        'status' => 1,
                                        'updated_by' => Auth::user()->id,
                                        'updated_at' => Carbon::now(),
                                    ]);
                                if ($updateDetailSample) {
                                    DB::table('histories')->insert([
                                        'name_history' => 'Add Detail Metal Detector',
                                        'content_history' => 'Tambah Detail Metal Detector Berhasil - '.$getDataSampleDetail->label_sample,
                                        'alert_history' => 'success',
                                        'action_history' => 'plus',
                                        'status' => 1,
                                        'created_by' => Auth::user()->id,
                                        'created_at' => Carbon::now(),
                                        'updated_by' => Auth::user()->id,
                                        'updated_at' => Carbon::now(),
                                    ]);

                                    return json_encode(['code' => 1, 'message' => 'Input Scan Metal Detector '.$getDataSampleDetail->label_sample.' berhasil!']);
                                } else {
                                    return json_encode(['code' => 0, 'message' => 'Input Scan Metal Detector gagal disimpan!']);
                                }
                            } else {
                                return json_encode(['code' => 0, 'message' => 'Input Scan Metal Detector gagal disimpan!']);
                            }
                        } else {
                            return json_encode(['code' => 0, 'message' => 'Sampel tidak mempunyai berat sampel!']);
                        }
                    } else {
                        return json_encode(['code' => 0, 'message' => 'Input Scan Sampel salah!']);
                    }
                } else {
                    return json_encode(['code' => 0, 'message' => 'Input Scan Metal Detector tidak boleh kosong!']);
                }
            } else {
                return redirect()
                    ->back()
                    ->with('danger', 'Akses tidak diijinkan!');
            }
        } elseif ($this->role() == 'redirect') {
            return redirect()
                ->route('dashboard')
                ->with('warning', 'Anda tidak diperbolehkan masuk ke Metal Detector!');
        } else {
            Auth::Logout();

            return redirect()
                ->route('auth-login')
                ->with('info', 'Akun Anda tidak diperbolehkan masuk kedalam sistem.');
        }
    }

    public function update_detail_metal_detector(Request $request, $id, $sid)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $statusSack = $request['sack'];
                $statusSample = $request['sample'];
                $idDetailMetalDetector = $request['sid'];
                if ($statusSack != '' || $statusSample != '') {
                    $getDataDetailMetalDetector = DB::table('metal_detector_details')
                        ->join('ultraviolets', 'ultraviolets.id', 'metal_detector_details.id_ultraviolet')
                        ->join('plug_sample_details', 'plug_sample_details.id', 'metal_detector_details.id_plug_sample_detail')
                        ->where('metal_detector_details.id', $idDetailMetalDetector)
                        ->select('plug_sample_details.no_bagian', 'ultraviolets.label_ultraviolet')
                        ->first();
                    $updateDetailMetalDetector = DB::table('metal_detector_details')
                        ->where('id', $idDetailMetalDetector)
                        ->update([
                            'status_sack' => $statusSack,
                            'status_sample' => $statusSample,
                            'updated_by' => Auth::user()->id,
                            'updated_at' => Carbon::now(),
                        ]);
                    if ($updateDetailMetalDetector) {
                        DB::table('histories')->insert([
                            'name_history' => 'Update Detail Metal Detector',
                            'content_history' => 'Update Detail Metal Detector Berhasil - '.$getDataDetailMetalDetector->label_ultraviolet.'/ '.$getDataDetailMetalDetector->no_bagian,
                            'alert_history' => 'warning',
                            'action_history' => 'edit',
                            'status' => 1,
                            'created_by' => Auth::user()->id,
                            'created_at' => Carbon::now(),
                            'updated_by' => Auth::user()->id,
                            'updated_at' => Carbon::now(),
                        ]);

                        return json_encode(['code' => 1, 'message' => 'Input Status Metal Detector '.$getDataDetailMetalDetector->label_ultraviolet.'/'.$getDataDetailMetalDetector->no_bagian.' berhasil!']);
                    } else {
                        return json_encode(['code' => 0, 'message' => 'Input Status Metal Detector gagal disimpan!']);
                    }
                } else {
                    return json_encode(['code' => 0, 'message' => 'Input Status Metal Detector tidak boleh kosong!']);
                }
            } else {
                return redirect()
                    ->back()
                    ->with('danger', 'Akses tidak diijinkan!');
            }
        } elseif ($this->role() == 'redirect') {
            return redirect()
                ->route('dashboard')
                ->with('warning', 'Anda tidak diperbolehkan masuk ke Metal Detector!');
        } else {
            Auth::Logout();

            return redirect()
                ->route('auth-login')
                ->with('info', 'Akun Anda tidak diperbolehkan masuk kedalam sistem.');
        }
    }

    public function reset_detail_metal_detector(Request $request, $id, $sid)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $idDetailMetalDetector = $request['sid'];
                $getDataDetailMetalDetector = DB::table('metal_detector_details')
                    ->join('ultraviolets', 'ultraviolets.id', 'metal_detector_details.id_ultraviolet')
                    ->join('plug_sample_details', 'plug_sample_details.id', 'metal_detector_details.id_plug_sample_detail')
                    ->where('metal_detector_details.id', $idDetailMetalDetector)
                    ->select('plug_sample_details.no_bagian', 'ultraviolets.label_ultraviolet')
                    ->first();
                $updateDetailMetalDetector = DB::table('metal_detector_details')
                    ->where('id', $idDetailMetalDetector)
                    ->update([
                        'status_sack' => null,
                        'status_sample' => null,
                        'updated_by' => Auth::user()->id,
                        'updated_at' => Carbon::now(),
                    ]);
                if ($updateDetailMetalDetector) {
                    DB::table('histories')->insert([
                        'name_history' => 'Reset Detail Metal Detector',
                        'content_history' => 'Reset Detail Metal Detector Berhasil - '.$getDataDetailMetalDetector->label_ultraviolet.'/ '.$getDataDetailMetalDetector->no_bagian,
                        'alert_history' => 'warning',
                        'action_history' => 'edit',
                        'status' => 1,
                        'created_by' => Auth::user()->id,
                        'created_at' => Carbon::now(),
                        'updated_by' => Auth::user()->id,
                        'updated_at' => Carbon::now(),
                    ]);

                    return json_encode(['code' => 1, 'message' => 'Reset Status Metal Detector '.$getDataDetailMetalDetector->label_ultraviolet.'/'.$getDataDetailMetalDetector->no_bagian.' berhasil!']);
                } else {
                    return json_encode(['code' => 0, 'message' => 'Reset Status Metal Detector gagal disimpan!']);
                }
            } else {
                return redirect()
                    ->back()
                    ->with('danger', 'Akses tidak diijinkan!');
            }
        } elseif ($this->role() == 'redirect') {
            return redirect()
                ->route('dashboard')
                ->with('warning', 'Anda tidak diperbolehkan masuk ke Metal Detector!');
        } else {
            Auth::Logout();

            return redirect()
                ->route('auth-login')
                ->with('info', 'Akun Anda tidak diperbolehkan masuk kedalam sistem.');
        }
    }

    public function destroy_detail_metal_detector(Request $request, $id, $data)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $newData = str_replace('-', ',', $data);
                $arrayData = explode(',', $newData);
                $checkRequestDataSample = $request['data'];
                if ($checkRequestDataSample != null) {
                    foreach ($arrayData as $key => $arrayData) {
                        $updateMetalDetectorInSample = DB::table('plug_sample_details')
                            ->where('id', $arrayData)
                            ->where('status', 1)
                            ->update([
                                'status' => 0,
                                'updated_by' => Auth::user()->id,
                                'updated_at' => Carbon::now(),
                            ]);
                        $getDataDetailMetalDetector = DB::table('metal_detector_details')
                            ->join('ultraviolets', 'ultraviolets.id', 'metal_detector_details.id_ultraviolet')
                            ->join('plug_sample_details', 'plug_sample_details.id', 'metal_detector_details.id_plug_sample_detail')
                            ->where('metal_detector_details.id_metal_detector', $id)
                            ->where('metal_detector_details.id_plug_sample_detail', $arrayData)
                            ->select('plug_sample_details.no_bagian', 'ultraviolets.label_ultraviolet')
                            ->first();
                        if ($updateMetalDetectorInSample) {
                            DB::table('histories')->insert([
                                'name_history' => 'Delete Detail Metal Detector',
                                'content_history' => 'Hapus Detail Metal Detector Berhasil - '.$getDataDetailMetalDetector->label_ultraviolet.'/'.$getDataDetailMetalDetector->no_bagian,
                                'alert_history' => 'danger',
                                'action_history' => 'trash',
                                'status' => 1,
                                'created_by' => Auth::user()->id,
                                'created_at' => Carbon::now(),
                                'updated_by' => Auth::user()->id,
                                'updated_at' => Carbon::now(),
                            ]);
                            $deleteDataDetailMetalDetector = DB::table('metal_detector_details')
                                ->where('id_plug_sample_detail', $arrayData)
                                ->delete();
                        }
                    }

                    return json_encode(['code' => 1, 'message' => 'Hapus Metal Detector berhasil!']);
                } else {
                    return json_encode(['code' => 0, 'message' => 'Hapus Metal Detector gagal!']);
                }
            } else {
                return redirect()
                    ->back()
                    ->with('danger', 'Akses tidak diijinkan!');
            }
        } elseif ($this->role() == 'redirect') {
            return redirect()
                ->route('dashboard')
                ->with('warning', 'Anda tidak diperbolehkan masuk ke Metal Detector!');
        } else {
            Auth::Logout();

            return redirect()
                ->route('auth-login')
                ->with('info', 'Akun Anda tidak diperbolehkan masuk kedalam sistem.');
        }
    }

    public function finish_detail_metal_detector(Request $request, $id)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $getDataMetalDetector = DB::table('metal_detectors')
                    ->join('shifts', 'shifts.id', 'metal_detectors.shift')
                    ->join('pallet_productions', 'pallet_productions.id', 'metal_detectors.id_pallet_production')
                    ->select('metal_detectors.*', 'pallet_productions.pallet_code', 'shifts.shift')
                    ->where('metal_detectors.id', $id)
                    ->first();
                $updateDataMetalDetector = DB::table('metal_detectors')
                    ->where('id', $id)
                    ->update([
                        'status' => 1,
                        'updated_by' => Auth::user()->id,
                        'updated_at' => Carbon::now(),
                    ]);
                $updatePalletProductionCode = DB::table('pallet_productions')
                    ->where('id', $getDataMetalDetector->id_pallet_production)
                    ->update([
                        'status_metal_detector' => 1,
                        'updated_by' => Auth::user()->id,
                        'updated_at' => Carbon::now(),
                    ]);
                if ($updatePalletProductionCode) {
                    DB::table('histories')->insert([
                        'name_history' => 'Finish Metal Detector',
                        'content_history' => 'Finish Metal Detector Berhasil - '.$getDataMetalDetector->shift.' - '.$getDataMetalDetector->pallet_code,
                        'alert_history' => 'sucess',
                        'action_history' => 'check',
                        'status' => 1,
                        'created_by' => Auth::user()->id,
                        'created_at' => Carbon::now(),
                        'updated_by' => Auth::user()->id,
                        'updated_at' => Carbon::now(),
                    ]);
                }

                return json_encode(['code' => 1, 'message' => 'Finish Metal Detector berhasil!']);
            } else {
                return redirect()
                    ->back()
                    ->with('danger', 'Akses tidak diijinkan!');
            }
        } elseif ($this->role() == 'redirect') {
            return redirect()
                ->route('dashboard')
                ->with('warning', 'Anda tidak diperbolehkan masuk ke Metal Detector!');
        } else {
            Auth::Logout();

            return redirect()
                ->route('auth-login')
                ->with('info', 'Akun Anda tidak diperbolehkan masuk kedalam sistem.');
        }
    }
}
