<?php

namespace App\Http\Controllers;

use DataTables;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class RackingDetailController extends Controller
{
    public function role()
    {
        if (Auth::user()->role == 'SA' || Auth::user()->role == 'DU' || Auth::user()->role == 'FIN' || Auth::user()->role == 'MO' || Auth::user()->role == 'HRD' || Auth::user()->role == 'AUD' || Auth::user()->role == 'KW' || Auth::user()->role == 'AWH') {
            return 'grant';
        } elseif (Auth::user()->role == 'AP') {
            return 'redirect';
        } elseif (Auth::user()->role == 'KP' || Auth::user()->role == 'SP') {
            return 'redirect';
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
            $countDataDetailRacking = DB::table('racking_details')
                ->select('racking_details.*')
                ->where('racking_details.id_racking', $id)
                ->count();
            $dataRacking = DB::table('rackings')
                ->join('users as users1', 'users1.id', 'rackings.created_by')
                ->join('pallet_productions', 'pallet_productions.id', 'rackings.id_pallet_production')
                ->join('pallet_warehouses', 'pallet_warehouses.id', 'rackings.id_pallet_warehouse')
                ->select('rackings.id', 'rackings.date_movement', 'rackings.status', 'pallet_warehouses.pallet_code as rack_code', 'pallet_productions.pallet_code as pallet_code', 'rackings.created_at', 'users1.name as created_by')
                ->where('rackings.id', $id)
                ->first();
            $dataDetailRacking = DB::table('racking_details')
                ->join('rackings', 'rackings.id', 'racking_details.id_racking')
                ->select('*')
                ->where('id_racking', $id)
                ->get();

            return view('warehouse/detail-racking', compact('firstName', 'lastName', 'countDataDetailRacking', 'dataRacking', 'dataDetailRacking'));
        } elseif ($this->role() == 'redirect') {
            return redirect()
                ->route('dashboard')
                ->with('warning', 'Anda tidak diperbolehkan masuk ke Racking!');
        } else {
            Auth::Logout();

            return redirect()
                ->route('auth-login')
                ->with('info', 'Akun Anda tidak diperbolehkan masuk kedalam sistem.');
        }
    }

    public function get_new_pallet_racking(Request $request, $id)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $term = trim($request->q);
                if (empty($term)) {
                    $tags = DB::table('rackings')
                        ->join('pallet_productions', 'pallet_productions.id', 'rackings.id_pallet_production')
                        ->select('pallet_productions.id', 'pallet_productions.pallet_code')
                    //->whereNot('rackings.id', $id)
                        ->whereNot('rackings.status', 1)
                        ->get();
                    $formatted_tags = [];
                    foreach ($tags as $tag) {
                        $formatted_tags[] = ['id' => $tag->id, 'text' => $tag->pallet_code];
                    }

                    return response()->json($formatted_tags);
                }
                $tags = DB::table('rackings')
                    ->join('pallet_productions', 'pallet_productions.id', 'rackings.id_pallet_production')
                    ->select('pallet_productions.id', 'pallet_productions.pallet_code')
                    ->whereNot('rackings.id', $id)
                    ->whereNot('rackings.status', 1)
                    ->where('pallet_productions.pallet_code', 'LIKE', "%$term%")
                    ->orWhere('pallet_productions.pallet_code_barcode', 'LIKE', "%$term%")
                //->whereNot('rackings.id', $id)
                    ->whereNot('rackings.status', 1)
                    ->get();
                $formatted_tags = [];
                foreach ($tags as $tag) {
                    $formatted_tags[] = ['id' => $tag->id, 'text' => $tag->pallet_code];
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
                ->with('warning', 'Anda tidak diperbolehkan masuk ke Racking!');
        } else {
            Auth::Logout();

            return redirect()
                ->route('auth-login')
                ->with('info', 'Akun Anda tidak diperbolehkan masuk kedalam sistem.');
        }
    }

    public function get_count_detail_racking(Request $request, $id)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $countTotalRacking = DB::table('racking_details')
                    ->select('racking_details.*')
                    ->where('racking_details.id_racking', $id)
                    ->count();
                if ($countTotalRacking) {
                    return json_encode(['code' => 1, 'count' => $countTotalRacking]);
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
                ->with('warning', 'Anda tidak diperbolehkan masuk ke Racking!');
        } else {
            Auth::Logout();

            return redirect()
                ->route('auth-login')
                ->with('info', 'Akun Anda tidak diperbolehkan masuk kedalam sistem.');
        }
    }

    public function all_detail_racking(Request $request, $id)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $dataDetailRacking = DB::table('racking_details')
                    ->join('plug_sample_details', 'plug_sample_details.id', 'racking_details.id_plug_sample_detail')
                    ->where('racking_details.id_racking', $id)
                    ->select('racking_details.id', 'racking_details.status_sack', 'racking_details.status as status', 'racking_details.id_plug_sample_detail', 'racking_details.id_rapid_test_detail', 'racking_details.status_merge', 'racking_details.id_merger_from_pallet', 'racking_details.id_pallet_production', 'plug_sample_details.label_sample', 'plug_sample_details.hasil_sampel', 'plug_sample_details.status as status_sample');

                return Datatables::of($dataDetailRacking)
                    ->addIndexColumn()
                    ->addColumn('check', function ($row) {
                        $dataDetailRacking['id'] = $row->id;
                        $dataDetailRacking['id_plug_sample_detail'] = $row->id_plug_sample_detail;
                        $dataDetailRacking['status'] = $row->status;

                        return view('components.warehouse.racking.detail.check', $dataDetailRacking);
                    })
                    ->addColumn('label', function ($row) {
                        $dataDetailRacking['id'] = $row->id;
                        $dataDetailRacking['label_sample'] = $row->label_sample;

                        return view('components.warehouse.racking.detail.label', $dataDetailRacking);
                    })
                    ->addColumn('weight', function ($row) {
                        $dataDetailRacking['id'] = $row->id;
                        if ($row->id_rapid_test_detail != null) {
                            $dataRapidDetails = DB::table('rapid_test_details')
                                ->join('plug_sample_details', 'plug_sample_details.id', 'rapid_test_details.id_plug_sample_detail')
                                ->where('rapid_test_details.id', $row->id_rapid_test_detail)
                                ->select('rapid_test_details.*')
                                ->first();
                            if ($dataRapidDetails->sack_weight_after_reprocess != null) {
                                $dataDetailRacking['weight'] = $dataRapidDetails->sack_weight_after_reprocess;
                            } else {
                                $dataDetailRacking['weight'] = $dataRapidDetails->sack_weight;
                            }
                        } else {
                            $dataDetailRacking['weight'] = DB::table('plug_sample_details')
                                ->where('plug_sample_details.id', $row->id_plug_sample_detail)
                                ->pluck('plug_sample_details.hasil_sampel')
                                ->first();
                        }

                        return view('components.warehouse.racking.detail.weight', $dataDetailRacking);
                    })
                    ->addColumn('status_sack', function ($row) {
                        $dataDetailRacking['id'] = $row->id;
                        if ($row->id_rapid_test_detail != null) {
                            $dataRapidDetails = DB::table('rapid_test_details')
                                ->join('plug_sample_details', 'plug_sample_details.id', 'rapid_test_details.id_plug_sample_detail')
                                ->where('rapid_test_details.id', $row->id_rapid_test_detail)
                                ->select('rapid_test_details.*')
                                ->first();
                            $dataDetailRacking['status_sack'] = $dataRapidDetails->status_sack;
                            $dataDetailRacking['reprocess'] = $dataRapidDetails->reprocess;
                            $dataDetailRacking['id_rapid_test_detail'] = $row->id_rapid_test_detail;
                        } else {
                            /* $dataSampleDetails = DB::table('plug_sample_details')
                        ->where('plug_sample_details.id', $row->id_plug_sample_detail)
                        ->select('plug_sample_details.*')
                        ->first(); */
                            $dataDetailRacking['status_sack'] = 1;
                            $dataDetailRacking['reprocess'] = 0;
                            $dataDetailRacking['id_rapid_test_detail'] = null;
                        }

                        return view('components.warehouse.racking.detail.status-sack', $dataDetailRacking);
                    })
                    ->addColumn('status', function ($row) {
                        $dataDetailRacking['id'] = $row->id;
                        $dataDetailRacking['status'] = $row->status;

                        return view('components.warehouse.racking.detail.status', $dataDetailRacking);
                    })
                    ->addColumn('history_movement', function ($row) {
                        $dataDetailRacking['id'] = $row->id;
                        $dataDetailRacking['status_merge'] = $row->status_merge;
                        $dataDetailRacking['id_merger_from_pallet'] = $row->id_merger_from_pallet;
                        $dataDetailRacking['id_pallet_production'] = $row->id_pallet_production;
                        $dataDetailRacking['pallet_code_2'] = DB::table('pallet_productions')
                            ->where('pallet_productions.id', $row->id_pallet_production)
                            ->pluck('pallet_productions.pallet_code')
                            ->first();
                        $dataDetailRacking['pallet_code_1'] = DB::table('pallet_productions')
                            ->where('pallet_productions.id', $row->id_merger_from_pallet)
                            ->pluck('pallet_productions.pallet_code')
                            ->first();

                        return view('components.warehouse.racking.detail.history-movement', $dataDetailRacking);
                    })
                    ->addColumn('movement', function ($row) {
                        $dataDetailRacking['id'] = $row->id;
                        $dataDetailRacking['status'] = $row->status;

                        return view('components.warehouse.racking.detail.movement', $dataDetailRacking);
                    })
                    ->addColumn('save', function ($row) {
                        $dataDetailRacking['id'] = $row->id;
                        $dataDetailRacking['status'] = $row->status;
                        $dataDetailRacking['status_sack'] = $row->status_sack;

                        return view('components.warehouse.racking.detail.button-save', $dataDetailRacking);
                    })
                    ->addColumn('reset', function ($row) {
                        $dataDetailRacking['id'] = $row->id;
                        $dataDetailRacking['status'] = $row->status;
                        $dataDetailRacking['status_sack'] = $row->status_sack;

                        return view('components.warehouse.racking.detail.button-delete', $dataDetailRacking);
                    })
                    ->rawColumns(['check', 'label', 'weight', 'status_sack', 'status', 'history_movement', 'movement', 'save', 'reset'])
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
                ->with('warning', 'Anda tidak diperbolehkan masuk ke Racking!');
        } else {
            Auth::Logout();

            return redirect()
                ->route('auth-login')
                ->with('info', 'Akun Anda tidak diperbolehkan masuk kedalam sistem.');
        }
    }

    public function add_detail_racking(Request $request, $id)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $barcode = Str::upper(Str::squish($request['barcode']));
                if ($barcode != null || ! $barcode || $barcode != '') {
                    $getDataRacking = DB::table('rackings')
                        ->where('id', $id)
                        ->select('*')
                        ->first();
                    $getActiveMetalDetectorDataSampleDetail = DB::table('metal_detector_details')
                        ->join('plug_sample_details', 'plug_sample_details.id', 'metal_detector_details.id_plug_sample_detail')
                        ->where('plug_sample_details.label_sample_barcode', $barcode)
                        ->where('metal_detector_details.status', 2)
                        ->select('*')
                        ->first();
                    $getActiveRapidTestDataSampleDetail = DB::table('rapid_test_details')
                        ->join('plug_sample_details', 'plug_sample_details.id', 'rapid_test_details.id_plug_sample_detail')
                        ->where('plug_sample_details.label_sample_barcode', $barcode)
                        ->where('rapid_test_details.status', 1)
                        ->whereNotIn('rapid_test_details.status_sack', [0, 99, 98])
                        ->select('*')
                        ->first();
                    $getLabelDataSampleDetail = DB::table('plug_sample_details')
                        ->where('label_sample_barcode', $barcode)
                        ->select('*')
                        ->first();
                    if (! $getLabelDataSampleDetail) {
                        return json_encode(['code' => 0, 'message' => 'Input Scan Sampel pada Sampel tidak ditemukan!']);
                    } elseif ($getActiveMetalDetectorDataSampleDetail || $getActiveRapidTestDataSampleDetail) {
                        return json_encode(['code' => 0, 'message' => 'Input Scan Sampel pada Racking Sudah ada!']);
                    } elseif ($getLabelDataSampleDetail || ! $getActiveMetalDetectorDataSampleDetail || ! $getActiveRapidTestDataSampleDetail) {
                        $getDataMetalDetectorDetail = DB::table('metal_detector_details')
                            ->join('plug_sample_details', 'plug_sample_details.id', 'metal_detector_details.id_plug_sample_detail')
                            ->where('plug_sample_details.label_sample_barcode', $barcode)
                            ->where('metal_detector_details.status', 0)
                            ->whereNotIn('metal_detector_details.status', [1, 2])
                            ->select('plug_sample_details.hasil_sampel', 'plug_sample_details.label_sample', 'metal_detector_details.*')
                            ->first();
                        $getDataRapidTestDetail = DB::table('rapid_test_details')
                            ->join('plug_sample_details', 'plug_sample_details.id', 'rapid_test_details.id_plug_sample_detail')
                            ->where('plug_sample_details.label_sample_barcode', $barcode)
                            ->where('rapid_test_details.status_sack', 1)
                            ->where('rapid_test_details.status', 0)
                            ->whereNotIn('rapid_test_details.status', [1])
                            ->whereNotIn('rapid_test_details.status_sack', [0, 99, 98])
                            ->select('plug_sample_details.hasil_sampel', 'plug_sample_details.label_sample', 'rapid_test_details.*')
                            ->first();
                        if ($getDataRapidTestDetail) {
                            $addDetailRacking = DB::table('racking_details')->insertGetId([
                                'id_pallet_production' => $getDataRacking->id_pallet_production,
                                'id_pallet_warehouse' => $getDataRacking->id_pallet_warehouse,
                                'id_racking' => $getDataRacking->id,
                                'id_rapid_test' => $getDataRapidTestDetail->id_rapid_test,
                                'id_rapid_test_detail' => $getDataRapidTestDetail->id,
                                'id_plug_sample' => $getDataRapidTestDetail->id_plug_sample,
                                'id_plug_sample_detail' => $getDataRapidTestDetail->id_plug_sample_detail,
                                'id_metal_detector' => $getDataRapidTestDetail->id_metal_detector,
                                'id_metal_detector_detail' => $getDataRapidTestDetail->id_metal_detector_detail,
                                'id_ultraviolet' => $getDataRapidTestDetail->id_ultraviolet,
                                'status_sack' => null,
                                'status_merge' => null,
                                'id_merger_from_pallet' => null,
                                'status' => 0,
                                'created_by' => Auth::user()->id,
                                'created_at' => Carbon::now(),
                                'updated_by' => Auth::user()->id,
                                'updated_at' => Carbon::now(),
                            ]);
                            if ($addDetailRacking) {
                                $updateDetailSample = DB::table('rapid_test_details')
                                    ->join('plug_sample_details', 'plug_sample_details.id', 'rapid_test_details.id_plug_sample_detail')
                                    ->where('plug_sample_details.label_sample_barcode', $barcode)
                                    ->update([
                                        'rapid_test_details.status' => 1,
                                        'rapid_test_details.updated_by' => Auth::user()->id,
                                        'rapid_test_details.updated_at' => Carbon::now(),
                                    ]);
                                if ($updateDetailSample) {
                                    DB::table('histories')->insert([
                                        'name_history' => 'Add Detail Racking from Rapid Test',
                                        'content_history' => 'Tambah Detail Racking dari Rapid Test Berhasil - '.$getDataRapidTestDetail->label_sample,
                                        'alert_history' => 'success',
                                        'action_history' => 'plus',
                                        'status' => 1,
                                        'created_by' => Auth::user()->id,
                                        'created_at' => Carbon::now(),
                                        'updated_by' => Auth::user()->id,
                                        'updated_at' => Carbon::now(),
                                    ]);

                                    return json_encode(['code' => 1, 'message' => 'Input Scan Racking dari Rapid Test '.$getDataRapidTestDetail->label_sample.' berhasil!']);
                                } else {
                                    return json_encode(['code' => 0, 'message' => 'Input Scan Racking gagal disimpan!']);
                                }
                            } else {
                                return json_encode(['code' => 0, 'message' => 'Input Scan Racking gagal disimpan!']);
                            }
                        } elseif ($getDataMetalDetectorDetail) {
                            $addDetailRacking = DB::table('racking_details')->insertGetId([
                                'id_pallet_production' => $getDataRacking->id_pallet_production,
                                'id_pallet_warehouse' => $getDataRacking->id_pallet_warehouse,
                                'id_racking' => $getDataRacking->id,
                                'id_rapid_test' => null,
                                'id_rapid_test_detail' => null,
                                'id_plug_sample' => $getDataMetalDetectorDetail->id_plug_sample,
                                'id_plug_sample_detail' => $getDataMetalDetectorDetail->id_plug_sample_detail,
                                'id_metal_detector' => $getDataMetalDetectorDetail->id_metal_detector,
                                'id_metal_detector_detail' => $getDataMetalDetectorDetail->id,
                                'id_ultraviolet' => $getDataMetalDetectorDetail->id_ultraviolet,
                                'status_sack' => null,
                                'status_merge' => null,
                                'id_merger_from_pallet' => null,
                                'status' => 0,
                                'created_by' => Auth::user()->id,
                                'created_at' => Carbon::now(),
                                'updated_by' => Auth::user()->id,
                                'updated_at' => Carbon::now(),
                            ]);
                            if ($addDetailRacking) {
                                $updateDetailSample = DB::table('metal_detector_details')
                                    ->join('plug_sample_details', 'plug_sample_details.id', 'metal_detector_details.id_plug_sample_detail')
                                    ->where('plug_sample_details.label_sample_barcode', $barcode)
                                    ->update([
                                        'metal_detector_details.status' => 2,
                                        'metal_detector_details.updated_by' => Auth::user()->id,
                                        'metal_detector_details.updated_at' => Carbon::now(),
                                    ]);
                                if ($updateDetailSample) {
                                    DB::table('histories')->insert([
                                        'name_history' => 'Add Detail Racking from Metal Detector',
                                        'content_history' => 'Tambah Detail Racking dari Metal Detector Berhasil - '.$getDataMetalDetectorDetail->label_sample,
                                        'alert_history' => 'success',
                                        'action_history' => 'plus',
                                        'status' => 1,
                                        'created_by' => Auth::user()->id,
                                        'created_at' => Carbon::now(),
                                        'updated_by' => Auth::user()->id,
                                        'updated_at' => Carbon::now(),
                                    ]);

                                    return json_encode(['code' => 1, 'message' => 'Input Scan Racking dari Metal Detector '.$getDataMetalDetectorDetail->label_sample.' berhasil!']);
                                } else {
                                    return json_encode(['code' => 0, 'message' => 'Input Scan Racking gagal disimpan!']);
                                }
                            } else {
                                return json_encode(['code' => 0, 'message' => 'Input Scan Racking gagal disimpan!']);
                            }
                        } else {
                            return json_encode(['code' => 0, 'message' => 'Sampel tidak ditemukan!']);
                        }
                    } else {
                        return json_encode(['code' => 0, 'message' => 'Input Scan Sampel salah!']);
                    }
                } else {
                    return json_encode(['code' => 0, 'message' => 'Input Scan Racking tidak boleh kosong!']);
                }
            } else {
                return redirect()
                    ->back()
                    ->with('danger', 'Akses tidak diijinkan!');
            }
        } elseif ($this->role() == 'redirect') {
            return redirect()
                ->route('dashboard')
                ->with('warning', 'Anda tidak diperbolehkan masuk ke Racking!');
        } else {
            Auth::Logout();

            return redirect()
                ->route('auth-login')
                ->with('info', 'Akun Anda tidak diperbolehkan masuk kedalam sistem.');
        }
    }

    public function update_detail_racking(Request $request, $id, $sid)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $pallet = $request['pallet'];
                if ($pallet != null) {
                    $getFormRackingForPallet = DB::table('rackings')
                        ->join('pallet_productions', 'pallet_productions.id', 'rackings.id_pallet_production')
                        ->select('rackings.*', 'pallet_productions.pallet_code')
                    // ->where('pallet_productions.id', $pallet)
                    // ->where('rackings.id_pallet_production', $pallet)
                        ->where('rackings.status', 0)
                        ->where('rackings.id', $id)
                        ->first();
                    $fetchFormRackingForPallet = DB::table('rackings')
                        ->join('pallet_productions', 'pallet_productions.id', 'rackings.id_pallet_production')
                        ->select('rackings.*', 'pallet_productions.pallet_code')
                        ->where('pallet_productions.id', $pallet)
                        ->where('rackings.id_pallet_production', $pallet)
                        ->where('rackings.status', 0)
                        ->whereNot('rackings.id', $id)
                        ->first();
                    // if ($pallet == $getFormRackingForPallet->id_pallet_production) {
                    if ($fetchFormRackingForPallet) {
                        $updateDetailRacking = DB::table('racking_details')
                            ->where('id', $sid)
                            ->where('id_racking', $id)
                            ->update([
                                //'id_pallet_production' => $fetchFormRackingForPallet->id_pallet_production,
                                'id_racking' => $fetchFormRackingForPallet->id,
                                'id_merger_from_pallet' => $pallet,
                                'updated_by' => Auth::user()->id,
                                'updated_at' => Carbon::now(),
                            ]);
                        $getNewDetailRacking = DB::table('racking_details')
                            ->join('pallet_productions as pallet_code_2', 'pallet_code_2.id', 'racking_details.id_pallet_production')
                            ->join('pallet_productions as pallet_code_1', 'pallet_code_1.id', 'racking_details.id_merger_from_pallet')
                            ->join('plug_sample_details', 'plug_sample_details.id', 'racking_details.id_plug_sample_detail')
                            ->where('racking_details.id', $sid)
                            ->select('racking_details.*', 'pallet_code_2.pallet_code as pallet_2', 'pallet_code_1.pallet_code as pallet_1', 'plug_sample_details.label_sample')
                            ->first();
                        if ($updateDetailRacking) {
                            DB::table('histories')->insert([
                                'name_history' => 'Move Racking',
                                'content_history' => 'Pemindahan Racking Berhasil '.$getNewDetailRacking->label_sample.' dari '.$getNewDetailRacking->pallet_2.' ke '.$getNewDetailRacking->pallet_1,
                                'alert_history' => 'warning',
                                'action_history' => 'edit',
                                'status' => 1,
                                'created_by' => Auth::user()->id,
                                'created_at' => Carbon::now(),
                                'updated_by' => Auth::user()->id,
                                'updated_at' => Carbon::now(),
                            ]);

                            return json_encode(['code' => 1, 'message' => 'Pemindahan Racking Berhasil '.$getNewDetailRacking->label_sample.' dari '.$getNewDetailRacking->pallet_2.' ke '.$getNewDetailRacking->pallet_1]);
                        } else {
                            return json_encode(['code' => 0, 'message' => 'Pemindahan Racking gagal disimpan!']);
                        }
                    // } else {
                        //     return json_encode(['code' => 0, 'message' => 'Pemindahan Racking gagal disimpan!']);
                    // }
                    } else {
                        return json_encode(['code' => 0, 'message' => 'Pemindahan Pallet harus beda Code Pallet!']);
                    }
                } else {
                    return json_encode(['code' => 0, 'message' => 'Harus pilih pallet!']);
                }
            } else {
                return redirect()
                    ->back()
                    ->with('danger', 'Akses tidak diijinkan!');
            }
        } elseif ($this->role() == 'redirect') {
            return redirect()
                ->route('dashboard')
                ->with('warning', 'Anda tidak diperbolehkan masuk ke Racking!');
        } else {
            Auth::Logout();

            return redirect()
                ->route('auth-login')
                ->with('info', 'Akun Anda tidak diperbolehkan masuk kedalam sistem.');
        }
    }

    public function reset_detail_racking(Request $request, $id, $sid)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $idDetailRacking = $request['sid'];
                $getDataDetailRacking = DB::table('racking_details')
                    ->join('plug_sample_details', 'plug_sample_details.id', 'racking_details.id_plug_sample_detail')
                    ->where('racking_details.id', $idDetailRacking)
                    ->select('plug_sample_details.label_sample')
                    ->first();
                $updateDetailRacking = DB::table('racking_details')
                    ->where('id', $idDetailRacking)
                    ->update([
                        'id_merger_from_pallet' => null,
                        'updated_by' => Auth::user()->id,
                        'updated_at' => Carbon::now(),
                    ]);
                if ($updateDetailRacking) {
                    DB::table('histories')->insert([
                        'name_history' => 'Reset Move Racking',
                        'content_history' => 'Reset Pemindahan Racking Berhasil - '.$getDataDetailRacking->label_sample,
                        'alert_history' => 'warning',
                        'action_history' => 'edit',
                        'status' => 1,
                        'created_by' => Auth::user()->id,
                        'created_at' => Carbon::now(),
                        'updated_by' => Auth::user()->id,
                        'updated_at' => Carbon::now(),
                    ]);

                    return json_encode(['code' => 1, 'message' => 'Reset Pemindahan Racking '.$getDataDetailRacking->label_sample.' berhasil!']);
                } else {
                    return json_encode(['code' => 0, 'message' => 'Reset Pemindahan Racking gagal disimpan!']);
                }
            } else {
                return redirect()
                    ->back()
                    ->with('danger', 'Akses tidak diijinkan!');
            }
        } elseif ($this->role() == 'redirect') {
            return redirect()
                ->route('dashboard')
                ->with('warning', 'Anda tidak diperbolehkan masuk ke Racking!');
        } else {
            Auth::Logout();

            return redirect()
                ->route('auth-login')
                ->with('info', 'Akun Anda tidak diperbolehkan masuk kedalam sistem.');
        }
    }

    public function destroy_detail_racking(Request $request, $id, $data)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $newData = str_replace('-', ',', $data);
                $arrayData = explode(',', $newData);
                $checkRequestDataSample = $request['data'];
                if ($checkRequestDataSample != null) {
                    foreach ($arrayData as $key => $arrayData) {
                        $updateRackingInRapidTest = DB::table('rapid_test_details')
                            ->where('id_plug_sample_detail', $arrayData)
                            ->where('status', 1)
                            ->update([
                                'status' => 0,
                                'updated_by' => Auth::user()->id,
                                'updated_at' => Carbon::now(),
                            ]);
                        $updateRackingInMetalDetector = DB::table('metal_detector_details')
                            ->where('id_plug_sample_detail', $arrayData)
                            ->where('status', 2)
                            ->update([
                                'status' => 0,
                                'updated_by' => Auth::user()->id,
                                'updated_at' => Carbon::now(),
                            ]);
                        $getDataDetailRacking = DB::table('racking_details')
                            ->join('ultraviolets', 'ultraviolets.id', 'racking_details.id_ultraviolet')
                            ->join('plug_sample_details', 'plug_sample_details.id', 'racking_details.id_plug_sample_detail')
                            ->where('racking_details.id_racking', $id)
                            ->where('racking_details.id_plug_sample_detail', $arrayData)
                            ->select('plug_sample_details.*')
                            ->first();
                        if ($updateRackingInRapidTest || $updateRackingInMetalDetector) {
                            DB::table('histories')->insert([
                                'name_history' => 'Delete Detail Racking',
                                'content_history' => 'Hapus Detail Racking Berhasil - '.$getDataDetailRacking->label_sample,
                                'alert_history' => 'danger',
                                'action_history' => 'trash',
                                'status' => 1,
                                'created_by' => Auth::user()->id,
                                'created_at' => Carbon::now(),
                                'updated_by' => Auth::user()->id,
                                'updated_at' => Carbon::now(),
                            ]);
                            $deleteDataDetailRacking = DB::table('racking_details')
                                ->where('id_plug_sample_detail', $arrayData)
                                ->where('status', 0)
                                ->delete();
                        }
                    }

                    return json_encode(['code' => 1, 'message' => 'Hapus Racking berhasil!']);
                } else {
                    return json_encode(['code' => 0, 'message' => 'Hapus Racking gagal!']);
                }
            } else {
                return redirect()
                    ->back()
                    ->with('danger', 'Akses tidak diijinkan!');
            }
        } elseif ($this->role() == 'redirect') {
            return redirect()
                ->route('dashboard')
                ->with('warning', 'Anda tidak diperbolehkan masuk ke Racking!');
        } else {
            Auth::Logout();

            return redirect()
                ->route('auth-login')
                ->with('info', 'Akun Anda tidak diperbolehkan masuk kedalam sistem.');
        }
    }

    public function finish_detail_racking(Request $request, $id)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $getDataRacking = DB::table('rackings')
                    ->join('pallet_productions', 'pallet_productions.id', 'rackings.id_pallet_production')
                    ->join('pallet_warehouses', 'pallet_warehouses.id', 'rackings.id_pallet_warehouse')
                    ->select('rackings.*', 'pallet_productions.pallet_code as pallet_code', 'pallet_warehouses.pallet_code as rack_code')
                    ->where('rackings.id', $id)
                    ->first();
                $updateDataRacking = DB::table('rackings')
                    ->where('id', $id)
                    ->update([
                        'status' => 1,
                        'updated_by' => Auth::user()->id,
                        'updated_at' => Carbon::now(),
                    ]);
                $updatePalletProductionCode = DB::table('pallet_productions')
                    ->where('id', $getDataRacking->id_pallet_production)
                    ->update([
                        'status_racking' => 1,
                        'updated_by' => Auth::user()->id,
                        'updated_at' => Carbon::now(),
                    ]);
                $updatePalletWarehouseCode = DB::table('pallet_warehouses')
                    ->where('id', $getDataRacking->id_pallet_warehouse)
                    ->update([
                        'status_racking' => 1,
                        'updated_by' => Auth::user()->id,
                        'updated_at' => Carbon::now(),
                    ]);
                if ($updatePalletProductionCode) {
                    DB::table('histories')->insert([
                        'name_history' => 'Finish Racking',
                        'content_history' => 'Finish Racking Berhasil - '.$getDataRacking->pallet_code.' - '.$getDataRacking->rack_code,
                        'alert_history' => 'success',
                        'action_history' => 'check',
                        'status' => 1,
                        'created_by' => Auth::user()->id,
                        'created_at' => Carbon::now(),
                        'updated_by' => Auth::user()->id,
                        'updated_at' => Carbon::now(),
                    ]);
                }

                return json_encode(['code' => 1, 'message' => 'Finish Racking berhasil!']);
            } else {
                return redirect()
                    ->back()
                    ->with('danger', 'Akses tidak diijinkan!');
            }
        } elseif ($this->role() == 'redirect') {
            return redirect()
                ->route('dashboard')
                ->with('warning', 'Anda tidak diperbolehkan masuk ke Racking!');
        } else {
            Auth::Logout();

            return redirect()
                ->route('auth-login')
                ->with('info', 'Akun Anda tidak diperbolehkan masuk kedalam sistem.');
        }
    }
}
