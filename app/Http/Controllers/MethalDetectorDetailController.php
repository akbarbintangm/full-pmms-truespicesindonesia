<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;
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

class MethalDetectorDetailController extends Controller
{
    /*
        For Status in Metal Detector
            0 in Metal Detector
            1 in Rapid Test
    */

    public function index(Request $request, $id)
    {
        $initialsName = Auth::user()->name;
        $name_array = explode(' ', trim($initialsName));
        $firstName = $name_array[0];
        $lastName = $name_array[count($name_array) - 1];
        $countDataDetailMetalDetector = DB::table('methal_detector_details')
            ->select('methal_detector_details.*')
            ->where('methal_detector_details.id_methal_detector', $id)
            ->count();
        $dataMetalDetector = DB::table('methal_detectors')
            ->join('users as users1', 'users1.id', 'methal_detectors.created_by')
            ->join('shifts', 'shifts.id', 'methal_detectors.shift')
            ->join('pallet_productions', 'pallet_productions.id', 'methal_detectors.id_pallet_production')
            ->select('methal_detectors.id', 'methal_detectors.status', 'shifts.shift', 'pallet_productions.pallet_code', 'methal_detectors.created_at', 'users1.name as created_by')
            ->where('methal_detectors.id', $id)
            ->first();
        $dataDetailMetalDetector = DB::table('methal_detector_details')
            ->join('methal_detectors', 'methal_detectors.id', 'methal_detector_details.id_methal_detector')
            ->select('*')
            ->where('id_methal_detector', $id)
            ->get();
        return view('warehouse/detail-metal-detector', compact('firstName', 'lastName', 'countDataDetailMetalDetector', 'dataMetalDetector', 'dataDetailMetalDetector'));
    }

    public function get_count_detail_metal_detector(Request $request, $id)
    {
        if ($request->ajax()) {
            $countTotalSample = DB::table('methal_detector_details')
                ->select('methal_detector_details.*')
                ->where('methal_detector_details.id_methal_detector', $id)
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
    }

    public function all_detail_metal_detector(Request $request, $id)
    {
        if ($request->ajax()) {
            $dataDetailMetalDetector = DB::table('methal_detector_details')
                ->join('ultraviolets', 'ultraviolets.id', 'methal_detector_details.id_ultraviolet')
                ->join('plug_sample_details', 'plug_sample_details.id', 'methal_detector_details.id_plug_sample_detail')
                ->select('ultraviolets.label_ultraviolet', 'methal_detector_details.id', 'methal_detector_details.id_plug_sample_detail', 'methal_detector_details.id_methal_detector', 'methal_detector_details.id_ultraviolet', 'plug_sample_details.no_bagian', 'plug_sample_details.hasil_sampel', 'plug_sample_details.sampel', 'methal_detector_details.status_sack', 'methal_detector_details.status_sample', 'methal_detector_details.status')
                ->where('methal_detector_details.id_methal_detector', $id);
            return Datatables::of($dataDetailMetalDetector)
                ->addIndexColumn()
                ->addColumn('check', function ($row) {
                    $dataDetailMetalDetector['id'] = $row->id;
                    $dataDetailMetalDetector['id_plug_sample_detail'] = $row->id_plug_sample_detail;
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
    }

    public function add_detail_metal_detector(Request $request, $id)
    {
        if ($request->ajax()) {
            $barcode = Str::upper(Str::squish($request['barcode']));
            if ($barcode != null || !$barcode || $barcode != '') {
                $getDataMetalDetector = DB::table('methal_detectors')
                    ->where('id', $id)
                    ->select('*')
                    ->first();
                $getActiveMetalDectorDataSampleDetail = DB::table('plug_sample_details')
                    ->where('label_sample_barcode', $barcode)
                    ->where('status', 1)
                    ->select('*')
                    ->first();
                $getActiveWarehouseDataSampleDetail = DB::table('plug_sample_details')
                    ->where('label_sample_barcode', $barcode)
                    ->where('status', 3)
                    ->select('*')
                    ->first();
                if ($getActiveMetalDectorDataSampleDetail) {
                    return json_encode(['code' => 0, 'message' => 'Input Scan Sampel pada Metal Detector Sudah ada!']);
                } elseif ($getActiveWarehouseDataSampleDetail) {
                    return json_encode(['code' => 0, 'message' => 'Input Scan Sampel ada di Warehouse!']);
                } else if (!$getActiveMetalDectorDataSampleDetail || !$getActiveWarehouseDataSampleDetail) {
                    $getDataSampleDetail = DB::table('plug_sample_details')
                        ->where('label_sample_barcode', $barcode)
                        ->where('status', 0)
                        ->whereNotIn('status', [1, 3])
                        ->whereNot('berat_sampel', 0)
                        ->whereNot('sampel', null)
                        ->whereNot('hasil_sampel', 0)
                        ->select('*')
                        ->first();
                    if ($getDataSampleDetail) {
                        $addDetailMetalDetector = DB::table('methal_detector_details')->insertGetId([
                            'id_pallet_production' => $getDataMetalDetector->id_pallet_production,
                            'id_methal_detector' => $getDataMetalDetector->id,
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
                                    'content_history' => 'Tambah Detail Metal Detector Berhasil - ' . $getDataSampleDetail->label_sample,
                                    'alert_history' => 'success',
                                    'action_history' => 'plus',
                                    'status' => 1,
                                    'created_by' => Auth::user()->id,
                                    'created_at' => Carbon::now(),
                                    'updated_by' => Auth::user()->id,
                                    'updated_at' => Carbon::now(),
                                ]);
                                return json_encode(['code' => 1, 'message' => 'Input Scan Metal Detector ' . $getDataSampleDetail->label_sample . ' berhasil!']);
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
    }

    public function update_detail_metal_detector(Request $request, $id, $sid)
    {
        if ($request->ajax()) {
            $statusSack = $request['sack'];
            $statusSample = $request['sample'];
            $idDetailMetalDetector = $request['sid'];
            if ($statusSack != '' || $statusSample != '') {
                $getDataDetailMetalDetector = DB::table('methal_detector_details')
                    ->join('ultraviolets', 'ultraviolets.id', 'methal_detector_details.id_ultraviolet')
                    ->join('plug_sample_details', 'plug_sample_details.id', 'methal_detector_details.id_plug_sample_detail')
                    ->where('methal_detector_details.id', $idDetailMetalDetector)
                    ->select('plug_sample_details.no_bagian', 'ultraviolets.label_ultraviolet')
                    ->first();
                $updateDetailMetalDetector = DB::table('methal_detector_details')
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
                        'content_history' => 'Update Detail Metal Detector Berhasil - ' . $getDataDetailMetalDetector->label_ultraviolet . '/ ' . $getDataDetailMetalDetector->no_bagian,
                        'alert_history' => 'warning',
                        'action_history' => 'edit',
                        'status' => 1,
                        'created_by' => Auth::user()->id,
                        'created_at' => Carbon::now(),
                        'updated_by' => Auth::user()->id,
                        'updated_at' => Carbon::now(),
                    ]);
                    return json_encode(['code' => 1, 'message' => 'Input Status Metal Detector ' . $getDataDetailMetalDetector->label_ultraviolet . '/' . $getDataDetailMetalDetector->no_bagian . ' berhasil!']);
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
    }

    public function reset_detail_metal_detector(Request $request, $id, $sid)
    {
        if ($request->ajax()) {
            $idDetailMetalDetector = $request['sid'];
            $getDataDetailMetalDetector = DB::table('methal_detector_details')
                ->join('ultraviolets', 'ultraviolets.id', 'methal_detector_details.id_ultraviolet')
                ->join('plug_sample_details', 'plug_sample_details.id', 'methal_detector_details.id_plug_sample_detail')
                ->where('methal_detector_details.id', $idDetailMetalDetector)
                ->select('plug_sample_details.no_bagian', 'ultraviolets.label_ultraviolet')
                ->first();
            $updateDetailMetalDetector = DB::table('methal_detector_details')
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
                    'content_history' => 'Reset Detail Metal Detector Berhasil - ' . $getDataDetailMetalDetector->label_ultraviolet . '/ ' . $getDataDetailMetalDetector->no_bagian,
                    'alert_history' => 'warning',
                    'action_history' => 'edit',
                    'status' => 1,
                    'created_by' => Auth::user()->id,
                    'created_at' => Carbon::now(),
                    'updated_by' => Auth::user()->id,
                    'updated_at' => Carbon::now(),
                ]);
                return json_encode(['code' => 1, 'message' => 'Reset Status Metal Detector ' . $getDataDetailMetalDetector->label_ultraviolet . '/' . $getDataDetailMetalDetector->no_bagian . ' berhasil!']);
            } else {
                return json_encode(['code' => 0, 'message' => 'Reset Status Metal Detector gagal disimpan!']);
            }
        } else {
            return redirect()
                ->back()
                ->with('danger', 'Akses tidak diijinkan!');
        }
    }

    public function destroy_detail_metal_detector(Request $request, $id, $data)
    {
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
                    $getDataDetailMetalDetector = DB::table('methal_detector_details')
                        ->join('ultraviolets', 'ultraviolets.id', 'methal_detector_details.id_ultraviolet')
                        ->join('plug_sample_details', 'plug_sample_details.id', 'methal_detector_details.id_plug_sample_detail')
                        ->where('methal_detector_details.id_methal_detector', $id)
                        ->where('methal_detector_details.id_plug_sample_detail', $arrayData)
                        ->select('plug_sample_details.no_bagian', 'ultraviolets.label_ultraviolet')
                        ->first();
                    if ($updateMetalDetectorInSample) {
                        DB::table('histories')->insert([
                            'name_history' => 'Delete Detail Metal Detector',
                            'content_history' => 'Hapus Detail Metal Detector Berhasil - ' . $getDataDetailMetalDetector->label_ultraviolet . '/' . $getDataDetailMetalDetector->no_bagian,
                            'alert_history' => 'danger',
                            'action_history' => 'trash',
                            'status' => 1,
                            'created_by' => Auth::user()->id,
                            'created_at' => Carbon::now(),
                            'updated_by' => Auth::user()->id,
                            'updated_at' => Carbon::now(),
                        ]);
                        $deleteDataDetailMetalDetector = DB::table('methal_detector_details')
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
    }
}
