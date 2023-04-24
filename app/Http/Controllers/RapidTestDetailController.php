<?php

namespace App\Http\Controllers;

use DataTables;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class RapidTestDetailController extends Controller
{
    /*
    For Status in Rapid Test

    0 in Rapid Test
    1 in Warehouse / Racking

    0 in Not Passed
    1 in Passed
    10 in Rapid (draft)
    99 ready for in Remaining Result
    98 in Remaining Result
    97 in Mushroom
    96 in Disabled Remaining Result
     */

    public function role()
    {
        if (Auth::user()->role == 'SA' || Auth::user()->role == 'DU' || Auth::user()->role == 'FIN' || Auth::user()->role == 'MO' || Auth::user()->role == 'HRD' || Auth::user()->role == 'AUD' || Auth::user()->role == 'KW' || Auth::user()->role == 'AWH') {
            return 'grant';
        } elseif (Auth::user()->role == 'AP') {
            return 'redirect';
        } elseif (Auth::user()->role == 'KP' /* || Auth::user()->role == 'SP' */) {
            return 'grant';
        } elseif (Auth::user()->role == 'SP') {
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
            $countDataDetailRapidTest = DB::table('rapid_test_details')
                ->select('rapid_test_details.*')
                ->where('rapid_test_details.id_rapid_test', $id)
                ->count();
            $checkStatusDataDetailRapidTest = DB::table('rapid_test_details')
                ->where('rapid_test_details.id_rapid_test', $id)
                ->pluck('rapid_test_details.status_sack')
                ->first();
            $dataRapidTest = DB::table('rapid_tests')
                ->join('users as users1', 'users1.id', 'rapid_tests.created_by')
            /* ->join('shifts', 'shifts.id', 'rapid_tests.shift') */
                ->join('pallet_productions', 'pallet_productions.id', 'rapid_tests.id_pallet_production')
                ->select('rapid_tests.id', 'rapid_tests.date_rapid_test', 'rapid_tests.status_sack', 'rapid_tests.status', /* 'shifts.shift', */'pallet_productions.pallet_code', 'rapid_tests.created_at', 'users1.name as created_by')
                ->where('rapid_tests.id', $id)
                ->first();
            /* $dataSampleInRapidTest = DB::table('rapid_tests')
                ->where('rapid_tests.id', $id)
                ->pluck('rapid_tests.sample_in')
                ->first();
            $dataSampleOutRapidTest = DB::table('rapid_tests')
                ->where('rapid_tests.id', $id)
                ->pluck('rapid_tests.sample_out')
                ->first(); */
            $dataDetailRapidTest = DB::table('rapid_test_details')
                ->join('rapid_tests', 'rapid_tests.id', 'rapid_test_details.id_rapid_test')
                ->select('*')
                ->where('id_rapid_test', $id)
                ->get();

            return view('warehouse/detail-rapid-test', compact('firstName', 'lastName', /* 'dataSampleInRapidTest', 'dataSampleOutRapidTest', */ 'checkStatusDataDetailRapidTest', 'countDataDetailRapidTest', 'dataRapidTest', 'dataDetailRapidTest'));
        } elseif ($this->role() == 'redirect') {
            return redirect()
                ->route('dashboard')
                ->with('warning', 'Anda tidak diperbolehkan masuk ke Rapid Test!');
        } else {
            Auth::Logout();

            return redirect()
                ->route('auth-login')
                ->with('info', 'Akun Anda tidak diperbolehkan masuk kedalam sistem.');
        }
    }

    public function action_list_detail_rapid_test(Request $request, $id)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $term = trim($request->q);
                if (empty($term)) {
                    $formatted_tags = [];
                    $formatted_tags[] = ['id' => 0, 'text' => 'Tidak Lolos [Reprocess]'];
                    $formatted_tags[] = ['id' => 1, 'text' => 'Lolos'];

                    return response()->json($formatted_tags);
                }
                $formatted_tags[] = ['id' => 0, 'text' => 'Tidak Lolos [Reprocess]'];
                $formatted_tags[] = ['id' => 1, 'text' => 'Lolos'];

                return response()->json($formatted_tags);
            } else {
                return redirect()
                    ->back()
                    ->with('danger', 'Akses tidak diijinkan!');
            }
        } elseif ($this->role() == 'redirect') {
            return redirect()
                ->route('dashboard')
                ->with('warning', 'Anda tidak diperbolehkan masuk ke Rapid Test!');
        } else {
            Auth::Logout();

            return redirect()
                ->route('auth-login')
                ->with('info', 'Akun Anda tidak diperbolehkan masuk kedalam sistem.');
        }
    }

    public function get_sample_in_detail_rapid_test(Request $request, $id)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $pluckSampleWeightRapidTest = DB::table('rapid_tests')
                    ->where('rapid_tests.id', $id)
                    ->pluck('rapid_tests.sample_in')
                    ->first();
                if ($pluckSampleWeightRapidTest) {
                    return json_encode(['code' => 1, 'count' => $pluckSampleWeightRapidTest]);
                } else {
                    return json_encode(['code' => 0, 'count' => null]);
                }
            } else {
                return redirect()
                    ->back()
                    ->with('danger', 'Akses tidak diijinkan!');
            }
        } elseif ($this->role() == 'redirect') {
            return redirect()
                ->route('dashboard')
                ->with('warning', 'Anda tidak diperbolehkan masuk ke Rapid Test!');
        } else {
            Auth::Logout();

            return redirect()
                ->route('auth-login')
                ->with('info', 'Akun Anda tidak diperbolehkan masuk kedalam sistem.');
        }
    }

    public function get_sample_out_detail_rapid_test(Request $request, $id)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $pluckSampleWeightRapidTest = DB::table('rapid_tests')
                    ->where('rapid_tests.id', $id)
                    ->pluck('rapid_tests.sample_out')
                    ->first();
                if ($pluckSampleWeightRapidTest) {
                    return json_encode(['code' => 1, 'count' => $pluckSampleWeightRapidTest]);
                } else {
                    return json_encode(['code' => 0, 'count' => null]);
                }
            } else {
                return redirect()
                    ->back()
                    ->with('danger', 'Akses tidak diijinkan!');
            }
        } elseif ($this->role() == 'redirect') {
            return redirect()
                ->route('dashboard')
                ->with('warning', 'Anda tidak diperbolehkan masuk ke Rapid Test!');
        } else {
            Auth::Logout();

            return redirect()
                ->route('auth-login')
                ->with('info', 'Akun Anda tidak diperbolehkan masuk kedalam sistem.');
        }
    }

    public function save_sample_in_detail_rapid_test(Request $request, $id)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $sampleIn = $request['sample_in'];
                if ($sampleIn != null) {
                    $updateSampleInRapidTest = DB::table('rapid_tests')
                        ->where('id', $id)
                        ->update([
                            'sample_in' => $sampleIn,
                            'updated_by' => Auth::user()->id,
                            'updated_at' => Carbon::now(),
                        ]);
                    if ($updateSampleInRapidTest) {
                        DB::table('histories')->insert([
                            'name_history' => 'Update Sample In Rapid Test',
                            'content_history' => 'Update Sample In Rapid Test Berhasil',
                            'alert_history' => 'success',
                            'action_history' => 'edit',
                            'status' => 1,
                            'created_by' => Auth::user()->id,
                            'created_at' => Carbon::now(),
                            'updated_by' => Auth::user()->id,
                            'updated_at' => Carbon::now(),
                        ]);
                        return json_encode(['code' => 1, 'message' => 'Berhasil simpan ambil berat Sampel In!']);
                    } else {
                        return json_encode(['code' => 0, 'message' => 'Gagal simpan ambil berat Sampel In!']);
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
                ->route('dashboard')
                ->with('warning', 'Anda tidak diperbolehkan masuk ke Rapid Test!');
        } else {
            Auth::Logout();

            return redirect()
                ->route('auth-login')
                ->with('info', 'Akun Anda tidak diperbolehkan masuk kedalam sistem.');
        }
    }

    public function save_sample_out_detail_rapid_test(Request $request, $id)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $sampleOut = $request['sample_out'];
                if ($sampleOut != null) {
                    $updateSampleOutRapidTest = DB::table('rapid_tests')
                        ->where('id', $id)
                        ->update([
                            'sample_out' => $sampleOut,
                            'updated_by' => Auth::user()->id,
                            'updated_at' => Carbon::now(),
                        ]);
                    if ($updateSampleOutRapidTest) {
                        DB::table('histories')->insert([
                            'name_history' => 'Update Sample Out Rapid Test',
                            'content_history' => 'Update Sample Out Rapid Test Berhasil',
                            'alert_history' => 'success',
                            'action_history' => 'edit',
                            'status' => 1,
                            'created_by' => Auth::user()->id,
                            'created_at' => Carbon::now(),
                            'updated_by' => Auth::user()->id,
                            'updated_at' => Carbon::now(),
                        ]);
                        return json_encode(['code' => 1, 'message' => 'Berhasil simpan ambil berat Sampel Out!']);
                    } else {
                        return json_encode(['code' => 0, 'message' => 'Gagal simpan ambil berat Sampel Out!']);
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
                ->route('dashboard')
                ->with('warning', 'Anda tidak diperbolehkan masuk ke Rapid Test!');
        } else {
            Auth::Logout();

            return redirect()
                ->route('auth-login')
                ->with('info', 'Akun Anda tidak diperbolehkan masuk kedalam sistem.');
        }
    }

    public function get_count_detail_rapid_test(Request $request, $id)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $countTotalRapidTest = DB::table('rapid_test_details')
                    ->select('rapid_test_details.*')
                    ->where('rapid_test_details.id_rapid_test', $id)
                    ->count();
                if ($countTotalRapidTest) {
                    return json_encode(['code' => 1, 'count' => $countTotalRapidTest]);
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
                ->with('warning', 'Anda tidak diperbolehkan masuk ke Rapid Test!');
        } else {
            Auth::Logout();

            return redirect()
                ->route('auth-login')
                ->with('info', 'Akun Anda tidak diperbolehkan masuk kedalam sistem.');
        }
    }

    public function all_detail_rapid_test(Request $request, $id)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $dataDetailRapidTest = DB::table('rapid_test_details')
                    ->join('ultraviolets', 'ultraviolets.id', 'rapid_test_details.id_ultraviolet')
                    ->join('plug_sample_details', 'plug_sample_details.id', 'rapid_test_details.id_plug_sample_detail')
                    ->where('rapid_test_details.id_rapid_test', $id)
                    ->whereIn('rapid_test_details.status_sack', [10, 1])
                    ->select('ultraviolets.label_ultraviolet', 'rapid_test_details.id', 'rapid_test_details.reprocess', 'rapid_test_details.sack_weight', 'rapid_test_details.sack_weight_to_production', 'rapid_test_details.sack_weight_after_reprocess', 'rapid_test_details.id_plug_sample_detail', 'rapid_test_details.id_rapid_test', 'rapid_test_details.id_ultraviolet', 'plug_sample_details.no_bagian', 'plug_sample_details.hasil_sampel', 'plug_sample_details.sampel', 'rapid_test_details.status_sack', 'rapid_test_details.status');

                return Datatables::of($dataDetailRapidTest)
                    ->addIndexColumn()
                    ->addColumn('check', function ($row) {
                        $dataDetailRapidTest['id'] = $row->id;
                        $dataDetailRapidTest['id_plug_sample_detail'] = $row->id_plug_sample_detail;
                        $dataDetailRapidTest['status'] = $row->status;

                        return view('components.warehouse.rapid-test.detail.all.check', $dataDetailRapidTest);
                    })
                    ->addColumn('label', function ($row) {
                        $dataDetailRapidTest['id'] = $row->id;
                        $dataDetailRapidTest['label_ultraviolet'] = $row->label_ultraviolet;
                        $dataDetailRapidTest['no_bagian'] = $row->no_bagian;
                        $dataDetailRapidTest['hasil_sampel'] = $row->hasil_sampel;

                        return view('components.warehouse.rapid-test.detail.all.label', $dataDetailRapidTest);
                    })
                    ->addColumn('status_sack', function ($row) {
                        $dataDetailRapidTest['id'] = $row->id;
                        $dataDetailRapidTest['hasil_sampel'] = $row->hasil_sampel;
                        $dataDetailRapidTest['status_sack'] = $row->status_sack;

                        return view('components.warehouse.rapid-test.detail.all.status-sack', $dataDetailRapidTest);
                    })
                    ->addColumn('sack_status', function ($row) {
                        $dataDetailRapidTest['id'] = $row->id;
                        $dataDetailRapidTest['status_sack'] = $row->status_sack;
                        $dataDetailRapidTest['reprocess'] = $row->reprocess;

                        return view('components.warehouse.rapid-test.detail.all.sack-status', $dataDetailRapidTest);
                    })
                    ->addColumn('status', function ($row) {
                        $dataDetailRapidTest['id'] = $row->id;
                        $dataDetailRapidTest['status'] = $row->status;

                        return view('components.warehouse.rapid-test.detail.all.status', $dataDetailRapidTest);
                    })
                    ->addColumn('save', function ($row) {
                        $dataDetailRapidTest['id'] = $row->id;
                        $dataDetailRapidTest['reprocess'] = $row->reprocess;
                        $dataDetailRapidTest['status_sack'] = $row->status_sack;
                        $dataDetailRapidTest['status'] = $row->status;

                        return view('components.warehouse.rapid-test.detail.all.button-save', $dataDetailRapidTest);
                    })
                    ->addColumn('reset', function ($row) {
                        $dataDetailRapidTest['id'] = $row->id;
                        $dataDetailRapidTest['reprocess'] = $row->reprocess;
                        $dataDetailRapidTest['status_sack'] = $row->status_sack;
                        $dataDetailRapidTest['status'] = $row->status;

                        return view('components.warehouse.rapid-test.detail.all.button-delete', $dataDetailRapidTest);
                    })
                    ->rawColumns(['check', 'label', 'status_sack', 'status', 'save', 'reset'])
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
                ->with('warning', 'Anda tidak diperbolehkan masuk ke Rapid Test!');
        } else {
            Auth::Logout();

            return redirect()
                ->route('auth-login')
                ->with('info', 'Akun Anda tidak diperbolehkan masuk kedalam sistem.');
        }
    }

    public function reprocesses_detail_rapid_test(Request $request, $id)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $dataDetailRapidTest = DB::table('rapid_test_details')
                    ->join('ultraviolets', 'ultraviolets.id', 'rapid_test_details.id_ultraviolet')
                    ->join('plug_sample_details', 'plug_sample_details.id', 'rapid_test_details.id_plug_sample_detail')
                    ->where('rapid_test_details.id_rapid_test', $id)
                    ->whereIn('rapid_test_details.status_sack', [0, 99, 98, 97, 96])
                    ->select('ultraviolets.label_ultraviolet', 'rapid_test_details.id', 'rapid_test_details.reprocess', 'rapid_test_details.sack_weight', 'rapid_test_details.sack_weight_to_production', 'rapid_test_details.sack_weight_after_reprocess', 'rapid_test_details.id_plug_sample_detail', 'rapid_test_details.id_rapid_test', 'rapid_test_details.id_ultraviolet', 'plug_sample_details.no_bagian', 'plug_sample_details.hasil_sampel', 'plug_sample_details.sampel', 'rapid_test_details.status_sack', 'rapid_test_details.status');

                return Datatables::of($dataDetailRapidTest)
                    ->addIndexColumn()
                    ->addColumn('check', function ($row) {
                        $dataDetailRapidTest['id'] = $row->id;
                        $dataDetailRapidTest['id_plug_sample_detail'] = $row->id_plug_sample_detail;
                        $dataDetailRapidTest['status'] = $row->status;

                        return view('components.warehouse.rapid-test.detail.reprocess.check', $dataDetailRapidTest);
                    })
                    ->addColumn('label', function ($row) {
                        $dataDetailRapidTest['id'] = $row->id;
                        $dataDetailRapidTest['label_ultraviolet'] = $row->label_ultraviolet;
                        $dataDetailRapidTest['no_bagian'] = $row->no_bagian;
                        $dataDetailRapidTest['hasil_sampel'] = $row->hasil_sampel;

                        return view('components.warehouse.rapid-test.detail.reprocess.label', $dataDetailRapidTest);
                    })
                    ->addColumn('sack_weight', function ($row) {
                        $dataDetailRapidTest['id'] = $row->id;
                        $dataDetailRapidTest['hasil_sampel'] = $row->hasil_sampel;
                        $dataDetailRapidTest['status_sack'] = $row->status_sack;
                        $dataDetailRapidTest['sack_weight'] = $row->sack_weight;
                        $dataDetailRapidTest['sack_weight_to_production'] = $row->sack_weight_to_production;
                        $dataDetailRapidTest['sack_weight_after_reprocess'] = $row->sack_weight_after_reprocess;

                        return view('components.warehouse.rapid-test.detail.reprocess.sack-weight', $dataDetailRapidTest);
                    })
                    ->addColumn('sack_weight_to_production', function ($row) {
                        $dataDetailRapidTest['id'] = $row->id;
                        $dataDetailRapidTest['hasil_sampel'] = $row->hasil_sampel;
                        $dataDetailRapidTest['status_sack'] = $row->status_sack;
                        $dataDetailRapidTest['sack_weight'] = $row->sack_weight;
                        $dataDetailRapidTest['sack_weight_to_production'] = $row->sack_weight_to_production;
                        $dataDetailRapidTest['sack_weight_after_reprocess'] = $row->sack_weight_after_reprocess;

                        return view('components.warehouse.rapid-test.detail.reprocess.sack-weight-to-production', $dataDetailRapidTest);
                    })
                    ->addColumn('sack_weight_after_reprocess', function ($row) {
                        $dataDetailRapidTest['id'] = $row->id;
                        $dataDetailRapidTest['hasil_sampel'] = $row->hasil_sampel;
                        $dataDetailRapidTest['status_sack'] = $row->status_sack;
                        $dataDetailRapidTest['sack_weight'] = $row->sack_weight;
                        $dataDetailRapidTest['sack_weight_to_production'] = $row->sack_weight_to_production;
                        $dataDetailRapidTest['sack_weight_after_reprocess'] = $row->sack_weight_after_reprocess;

                        return view('components.warehouse.rapid-test.detail.reprocess.sack-weight-after-reprocess', $dataDetailRapidTest);
                    })
                    ->addColumn('status_sack', function ($row) {
                        $dataDetailRapidTest['id'] = $row->id;
                        $dataDetailRapidTest['status_sack'] = $row->status_sack;

                        return view('components.warehouse.rapid-test.detail.reprocess.status-sack', $dataDetailRapidTest);
                    })
                    ->addColumn('sack_status', function ($row) {
                        $dataDetailRapidTest['id'] = $row->id;
                        $dataDetailRapidTest['status_sack'] = $row->status_sack;
                        $dataDetailRapidTest['reprocess'] = $row->reprocess;

                        return view('components.warehouse.rapid-test.detail.reprocess.sack-status', $dataDetailRapidTest);
                    })
                    ->addColumn('reprocess', function ($row) {
                        $dataDetailRapidTest['id'] = $row->id;
                        $dataDetailRapidTest['reprocess'] = $row->reprocess;

                        return view('components.warehouse.rapid-test.detail.reprocess.reprocess', $dataDetailRapidTest);
                    })
                    ->addColumn('status', function ($row) {
                        $dataDetailRapidTest['id'] = $row->id;
                        $dataDetailRapidTest['status'] = $row->status;

                        return view('components.warehouse.rapid-test.detail.reprocess.status', $dataDetailRapidTest);
                    })
                    ->addColumn('save', function ($row) {
                        $dataDetailRapidTest['id'] = $row->id;
                        $dataDetailRapidTest['reprocess'] = $row->reprocess;
                        $dataDetailRapidTest['status_sack'] = $row->status_sack;
                        $dataDetailRapidTest['status'] = $row->status;

                        return view('components.warehouse.rapid-test.detail.reprocess.button-save', $dataDetailRapidTest);
                    })
                    ->addColumn('reset', function ($row) {
                        $dataDetailRapidTest['id'] = $row->id;
                        $dataDetailRapidTest['reprocess'] = $row->reprocess;
                        $dataDetailRapidTest['status_sack'] = $row->status_sack;
                        $dataDetailRapidTest['status'] = $row->status;

                        return view('components.warehouse.rapid-test.detail.reprocess.button-delete', $dataDetailRapidTest);
                    })
                    ->rawColumns(['label', 'sack_weight', 'sack_weight_to_production', 'sack_weight_after_reprocess', 'status_sack', 'sack_status', 'reprocess', 'status', 'save', 'reset'])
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
                ->with('warning', 'Anda tidak diperbolehkan masuk ke Rapid Test!');
        } else {
            Auth::Logout();

            return redirect()
                ->route('auth-login')
                ->with('info', 'Akun Anda tidak diperbolehkan masuk kedalam sistem.');
        }
    }

    public function action_detail_rapid_test(Request $request, $id)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $action = $request['action'];
                $dataDetailRapidTest = DB::table('rapid_test_details')
                    ->join('rapid_tests', 'rapid_tests.id', 'rapid_test_details.id_rapid_test')
                    ->join('pallet_productions', 'pallet_productions.id', 'rapid_tests.id_pallet_production')
                    ->join('ultraviolets', 'ultraviolets.id', 'rapid_test_details.id_ultraviolet')
                    ->join('plug_sample_details', 'plug_sample_details.id', 'rapid_test_details.id_plug_sample_detail')
                    ->select('pallet_productions.pallet_code', 'ultraviolets.label_ultraviolet', 'rapid_test_details.id', 'rapid_test_details.sack_weight', 'rapid_test_details.id_plug_sample_detail', 'rapid_test_details.id_rapid_test', 'rapid_test_details.id_ultraviolet', 'plug_sample_details.no_bagian', 'plug_sample_details.hasil_sampel', 'plug_sample_details.sampel', 'rapid_test_details.status_sack', 'rapid_test_details.status')
                    ->where('rapid_test_details.id_rapid_test', $id)
                    ->get();
                if ($action != '') {
                    $updateStatusRapidTest = DB::table('rapid_tests')
                        ->where('id', $id)
                        ->where('status_sack', null)
                        ->orWhere('status_sack', 10)
                        ->update([
                            'status_sack' => $action,
                            'updated_by' => Auth::user()->id,
                            'updated_at' => Carbon::now(),
                        ]);
                    foreach ($dataDetailRapidTest as $key => $dataDetailRapidTest) {
                        $updateBulkStatusRapidTest = DB::table('rapid_test_details')
                            ->where('rapid_test_details.id_rapid_test', $id)
                            ->where('status_sack', null)
                            ->orWhere('status_sack', 10)
                            ->update([
                                'status_sack' => $action,
                                'updated_by' => Auth::user()->id,
                                'updated_at' => Carbon::now(),
                            ]);
                        if ($updateBulkStatusRapidTest) {
                            DB::table('histories')->insert([
                                'name_history' => 'Update Status Detail Rapid Test',
                                'content_history' => 'Update Status Detail Rapid Test Berhasil - '.$dataDetailRapidTest->pallet_code,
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

                    return json_encode(['code' => 1, 'message' => 'Update Status Rapid Test berhasil!']);
                } else {
                    return json_encode(['code' => 0, 'message' => 'Update Status Rapid Test gagal!']);
                }
            } else {
                return redirect()
                    ->back()
                    ->with('danger', 'Akses tidak diijinkan!');
            }
        } elseif ($this->role() == 'redirect') {
            return redirect()
                ->route('dashboard')
                ->with('warning', 'Anda tidak diperbolehkan masuk ke Rapid Test!');
        } else {
            Auth::Logout();

            return redirect()
                ->route('auth-login')
                ->with('info', 'Akun Anda tidak diperbolehkan masuk kedalam sistem.');
        }
    }

    public function reset_action_detail_rapid_test(Request $request, $id)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $dataDetailRapidTest = DB::table('rapid_test_details')
                    ->join('rapid_tests', 'rapid_tests.id', 'rapid_test_details.id_rapid_test')
                    ->join('pallet_productions', 'pallet_productions.id', 'rapid_tests.id_pallet_production')
                    ->join('ultraviolets', 'ultraviolets.id', 'rapid_test_details.id_ultraviolet')
                    ->join('plug_sample_details', 'plug_sample_details.id', 'rapid_test_details.id_plug_sample_detail')
                    ->select('pallet_productions.pallet_code', 'ultraviolets.label_ultraviolet', 'rapid_test_details.id', 'rapid_test_details.sack_weight', 'rapid_test_details.id_plug_sample_detail', 'rapid_test_details.id_rapid_test', 'rapid_test_details.id_ultraviolet', 'plug_sample_details.no_bagian', 'plug_sample_details.hasil_sampel', 'plug_sample_details.sampel', 'rapid_test_details.status_sack', 'rapid_test_details.status')
                    ->where('rapid_test_details.id_rapid_test', $id)
                    ->get();
                foreach ($dataDetailRapidTest as $key => $dataDetailRapidTest) {
                    $updateBulkStatusRapidTest = DB::table('rapid_test_details')
                        ->where('rapid_test_details.id_rapid_test', $id)
                        ->whereIn('status_sack', [1, 99, 97, 10])
                        ->update([
                            'status_sack' => 10,
                            'reprocess' => 0,
                            'sack_weight_to_production' => null,
                            'sack_weight_after_reprocess' => null,
                            'updated_by' => Auth::user()->id,
                            'updated_at' => Carbon::now(),
                        ]);
                    if ($updateBulkStatusRapidTest) {
                        DB::table('histories')->insert([
                            'name_history' => 'Reset Status Detail Rapid Test',
                            'content_history' => 'Reset Status Detail Rapid Test Berhasil - '.$dataDetailRapidTest->pallet_code,
                            'alert_history' => 'warning',
                            'action_history' => 'edit',
                            'status' => 1,
                            'created_by' => Auth::user()->id,
                            'created_at' => Carbon::now(),
                            'updated_by' => Auth::user()->id,
                            'updated_at' => Carbon::now(),
                        ]);
                    }
                }

                return json_encode(['code' => 1, 'message' => 'Update Status Rapid Test berhasil!']);
            } else {
                return redirect()
                    ->back()
                    ->with('danger', 'Akses tidak diijinkan!');
            }
        } elseif ($this->role() == 'redirect') {
            return redirect()
                ->route('dashboard')
                ->with('warning', 'Anda tidak diperbolehkan masuk ke Rapid Test!');
        } else {
            Auth::Logout();

            return redirect()
                ->route('auth-login')
                ->with('info', 'Akun Anda tidak diperbolehkan masuk kedalam sistem.');
        }
    }

    public function add_detail_rapid_test(Request $request, $id)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $barcode = Str::upper(Str::squish($request['barcode']));
                if ($barcode != null || ! $barcode || $barcode != '') {
                    $getDataRapidTest = DB::table('rapid_tests')
                        ->where('id', $id)
                        ->select('*')
                        ->first();
                    $getActiveMetalDetectorDataSampleDetail = DB::table('metal_detector_details')
                        ->join('plug_sample_details', 'plug_sample_details.id', 'metal_detector_details.id_plug_sample_detail')
                        ->where('plug_sample_details.label_sample_barcode', $barcode)
                        ->where('metal_detector_details.status', 1)
                        ->select('*')
                        ->first();
                    $getActiveRackingDataSampleDetail = DB::table('metal_detector_details')
                        ->join('plug_sample_details', 'plug_sample_details.id', 'metal_detector_details.id_plug_sample_detail')
                        ->where('plug_sample_details.label_sample_barcode', $barcode)
                        ->where('plug_sample_details.status', 2)
                        ->select('*')
                        ->first();
                    $getLabelDataSampleDetail = DB::table('plug_sample_details')
                        ->where('label_sample_barcode', $barcode)
                        ->select('*')
                        ->first();
                    if (! $getLabelDataSampleDetail) {
                        return json_encode(['code' => 0, 'message' => 'Input Scan Sampel pada Sampel tidak ditemukan!']);
                    } elseif ($getActiveMetalDetectorDataSampleDetail) {
                        return json_encode(['code' => 0, 'message' => 'Input Scan Sampel pada Rapid Test Sudah ada!']);
                    } elseif ($getActiveRackingDataSampleDetail) {
                        return json_encode(['code' => 0, 'message' => 'Input Scan Sampel ada di Racking!']);
                    } elseif ($getLabelDataSampleDetail || ! $getActiveMetalDetectorDataSampleDetail || ! $getActiveRackingDataSampleDetail) {
                        $getDataSampleDetail = DB::table('metal_detector_details')
                            ->join('plug_sample_details', 'plug_sample_details.id', 'metal_detector_details.id_plug_sample_detail')
                            ->where('plug_sample_details.label_sample_barcode', $barcode)
                            ->where('metal_detector_details.status', 0)
                            ->whereNotIn('metal_detector_details.status', [1])
                            ->whereNotIn('plug_sample_details.status', [3])
                            ->whereNot('plug_sample_details.berat_sampel', 0)
                            ->whereNot('plug_sample_details.sampel', 0)
                            ->whereNot('plug_sample_details.sampel', null)
                            ->whereNot('plug_sample_details.hasil_sampel', 0)
                            ->select('plug_sample_details.hasil_sampel', 'plug_sample_details.label_sample', 'metal_detector_details.*')
                            ->first();
                        if ($getDataSampleDetail) {
                            $addDetailRapidTest = DB::table('rapid_test_details')->insertGetId([
                                'id_pallet_production' => $getDataRapidTest->id_pallet_production,
                                'id_rapid_test' => $getDataRapidTest->id,
                                'id_plug_sample' => $getDataSampleDetail->id_plug_sample,
                                'id_plug_sample_detail' => $getDataSampleDetail->id_plug_sample_detail,
                                'id_metal_detector' => $getDataSampleDetail->id_metal_detector,
                                'id_metal_detector_detail' => $getDataSampleDetail->id,
                                'id_ultraviolet' => $getDataSampleDetail->id_ultraviolet,
                                'sack_weight' => $getDataSampleDetail->hasil_sampel,
                                'sack_weight_to_production' => null,
                                'sack_weight_after_reprocess' => null,
                                'status_sack' => 10,
                                'status' => 0,
                                'created_by' => Auth::user()->id,
                                'created_at' => Carbon::now(),
                                'updated_by' => Auth::user()->id,
                                'updated_at' => Carbon::now(),
                            ]);
                            if ($addDetailRapidTest) {
                                $updateDetailSample = DB::table('metal_detector_details')
                                    ->join('plug_sample_details', 'plug_sample_details.id', 'metal_detector_details.id_plug_sample_detail')
                                    ->where('plug_sample_details.label_sample_barcode', $barcode)
                                    ->update([
                                        'metal_detector_details.status' => 1,
                                        'metal_detector_details.updated_by' => Auth::user()->id,
                                        'metal_detector_details.updated_at' => Carbon::now(),
                                    ]);
                                if ($updateDetailSample) {
                                    DB::table('histories')->insert([
                                        'name_history' => 'Add Detail Rapid Test',
                                        'content_history' => 'Tambah Detail Rapid Test Berhasil - '.$getDataSampleDetail->label_sample,
                                        'alert_history' => 'success',
                                        'action_history' => 'plus',
                                        'status' => 1,
                                        'created_by' => Auth::user()->id,
                                        'created_at' => Carbon::now(),
                                        'updated_by' => Auth::user()->id,
                                        'updated_at' => Carbon::now(),
                                    ]);

                                    return json_encode(['code' => 1, 'message' => 'Input Scan Rapid Test '.$getDataSampleDetail->label_sample.' berhasil!']);
                                } else {
                                    return json_encode(['code' => 0, 'message' => 'Input Scan Rapid Test gagal disimpan!']);
                                }
                            } else {
                                return json_encode(['code' => 0, 'message' => 'Input Scan Rapid Test gagal disimpan!']);
                            }
                        } else {
                            return json_encode(['code' => 0, 'message' => 'Sampel tidak mempunyai berat sampel!']);
                        }
                    } else {
                        return json_encode(['code' => 0, 'message' => 'Input Scan Sampel salah!']);
                    }
                } else {
                    return json_encode(['code' => 0, 'message' => 'Input Scan Rapid Test tidak boleh kosong!']);
                }
            } else {
                return redirect()
                    ->back()
                    ->with('danger', 'Akses tidak diijinkan!');
            }
        } elseif ($this->role() == 'redirect') {
            return redirect()
                ->route('dashboard')
                ->with('warning', 'Anda tidak diperbolehkan masuk ke Rapid Test!');
        } else {
            Auth::Logout();

            return redirect()
                ->route('auth-login')
                ->with('info', 'Akun Anda tidak diperbolehkan masuk kedalam sistem.');
        }
    }

    public function update_detail_rapid_test(Request $request, $id, $sid)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $action = $request['action'];
                $statusSack = $request['sack'];
                $weightSack = $request['weight'];
                $weightSackToProduction = $request['weight_to_production'];
                $weightSackAfterReprocess = $request['weight_after_reprocess'];
                $idDetailRapidTest = $request['sid'];
                if ($idDetailRapidTest != '') {
                    $getDataDetailRapidTest = DB::table('rapid_test_details')
                        ->join('ultraviolets', 'ultraviolets.id', 'rapid_test_details.id_ultraviolet')
                        ->join('plug_sample_details', 'plug_sample_details.id', 'rapid_test_details.id_plug_sample_detail')
                        ->where('rapid_test_details.id', $idDetailRapidTest)
                        ->select('rapid_test_details.reprocess', 'plug_sample_details.hasil_sampel', 'plug_sample_details.no_bagian', 'ultraviolets.label_ultraviolet')
                        ->first();
                    if ($action == 'reprocess') {
                        if ($weightSackToProduction != null) {
                            $updateDetailRapidTestWeight = DB::table('rapid_test_details')
                                ->where('id', $idDetailRapidTest)
                                ->update([
                                    'sack_weight_to_production' => $weightSackToProduction,
                                    'updated_by' => Auth::user()->id,
                                    'updated_at' => Carbon::now(),
                                ]);
                        } else {
                            return json_encode(['code' => 0, 'message' => 'Input Reprocess Rapid Test tidak boleh kosong!']);
                        }
                        if ($weightSackAfterReprocess != null) {
                            $updateDetailRapidTestReprocess = DB::table('rapid_test_details')
                                ->where('id', $idDetailRapidTest)
                                ->update([
                                    'sack_weight_after_reprocess' => $weightSackAfterReprocess,
                                    'updated_by' => Auth::user()->id,
                                    'updated_at' => Carbon::now(),
                                ]);
                        } else {
                            return json_encode(['code' => 0, 'message' => 'Input Reprocess Rapid Test tidak boleh kosong!']);
                        }
                        if($statusSack == '0') {
                            $updateDetailRapidTestStatus = DB::table('rapid_test_details')
                                ->where('id', $idDetailRapidTest)
                                ->update([
                                    'sack_weight_to_production' => null,
                                    'sack_weight_after_reprocess' => null,
                                    'reprocess' => $getDataDetailRapidTest->reprocess + 1,
                                    'status_sack' => 0,
                                    'updated_by' => Auth::user()->id,
                                    'updated_at' => Carbon::now(),
                                ]);
                        } elseif($statusSack == '1' || $statusSack == '99' || $statusSack == '98' || $statusSack == '97' || $statusSack == '96') {
                            if ($statusSack == '1') {
                                $updateDetailRapidTestStatus = DB::table('rapid_test_details')
                                ->where('id', $idDetailRapidTest)
                                ->update([
                                    'reprocess' => $getDataDetailRapidTest->reprocess + 1,
                                    'status_sack' => $statusSack,
                                    'updated_by' => Auth::user()->id,
                                    'updated_at' => Carbon::now(),
                                ]);
                            } elseif($statusSack == '99' || $statusSack == '98' || $statusSack == '97' || $statusSack == '96') {
                                $updateDetailRapidTestStatus = DB::table('rapid_test_details')
                                ->where('id', $idDetailRapidTest)
                                ->update([
                                    'status_sack' => $statusSack,
                                    'updated_by' => Auth::user()->id,
                                    'updated_at' => Carbon::now(),
                                ]);
                            }

                            $updateDetailRapidTestStatus = DB::table('rapid_test_details')
                                ->where('id', $idDetailRapidTest)
                                ->update([
                                    'reprocess' => $getDataDetailRapidTest->reprocess + 1,
                                    'status_sack' => $statusSack,
                                    'updated_by' => Auth::user()->id,
                                    'updated_at' => Carbon::now(),
                                ]);
                        } else {
                            $updateDetailRapidTestStatus = DB::table('rapid_test_details')
                                ->where('id', $idDetailRapidTest)
                                ->update([
                                    'status_sack' => 0,
                                    'updated_by' => Auth::user()->id,
                                    'updated_at' => Carbon::now(),
                                ]);
                        }
                        if ($updateDetailRapidTestWeight || $updateDetailRapidTestReprocess || $updateDetailRapidTestStatus) {
                            DB::table('histories')->insert([
                                'name_history' => 'Update Detail Reprocess Rapid Test',
                                'content_history' => 'Update Detail Reprocess Rapid Test Berhasil - '.$getDataDetailRapidTest->label_ultraviolet.'/'.$getDataDetailRapidTest->no_bagian.' - Reprocess ke - ',
                                'alert_history' => 'warning',
                                'action_history' => 'edit',
                                'status' => 1,
                                'created_by' => Auth::user()->id,
                                'created_at' => Carbon::now(),
                                'updated_by' => Auth::user()->id,
                                'updated_at' => Carbon::now(),
                            ]);

                            return json_encode(['code' => 1, 'message' => 'Input Reprocess Rapid Test '.$getDataDetailRapidTest->label_ultraviolet.'/'.$getDataDetailRapidTest->no_bagian.' berhasil!']);
                        } else {
                            return json_encode(['code' => 0, 'message' => 'Input Reprocess Rapid Test gagal disimpan!']);
                        }
                    } elseif ($action == 'passed') {
                        if ($statusSack != '' || $statusSack != ' ') {
                            $updateDetailRapidTest = DB::table('rapid_test_details')
                                ->where('id', $idDetailRapidTest)
                                ->update([
                                    'reprocess' => 0,
                                    'sack_weight_to_production' => null,
                                    'sack_weight_after_reprocess' => null,
                                    'status_sack' => $statusSack,
                                    'updated_by' => Auth::user()->id,
                                    'updated_at' => Carbon::now(),
                                ]);
                            if ($updateDetailRapidTest) {
                                DB::table('histories')->insert([
                                    'name_history' => 'Update Detail Rapid Test',
                                    'content_history' => 'Update Detail Rapid Test Berhasil - '.$getDataDetailRapidTest->label_ultraviolet.'/'.$getDataDetailRapidTest->no_bagian,
                                    'alert_history' => 'warning',
                                    'action_history' => 'edit',
                                    'status' => 1,
                                    'created_by' => Auth::user()->id,
                                    'created_at' => Carbon::now(),
                                    'updated_by' => Auth::user()->id,
                                    'updated_at' => Carbon::now(),
                                ]);

                                return json_encode(['code' => 1, 'message' => 'Input Status Rapid Test '.$getDataDetailRapidTest->label_ultraviolet.'/'.$getDataDetailRapidTest->no_bagian.' berhasil!']);
                            } else {
                                return json_encode(['code' => 0, 'message' => 'Input Status Rapid Test gagal disimpan!']);
                            }
                        } else {
                            return json_encode(['code' => 0, 'message' => 'Input Status Rapid Test tidak boleh kosong!']);
                        }
                    } else {
                        return json_encode(['code' => 0, 'message' => 'Input Rapid Test tidak boleh kosong!']);
                    }
                } else {
                    return json_encode(['code' => 0, 'message' => 'Input Rapid Test tidak boleh kosong!']);
                }
            } else {
                return redirect()
                    ->back()
                    ->with('danger', 'Akses tidak diijinkan!');
            }
        } elseif ($this->role() == 'redirect') {
            return redirect()
                ->route('dashboard')
                ->with('warning', 'Anda tidak diperbolehkan masuk ke Rapid Test!');
        } else {
            Auth::Logout();

            return redirect()
                ->route('auth-login')
                ->with('info', 'Akun Anda tidak diperbolehkan masuk kedalam sistem.');
        }
    }

    public function move_detail_rapid_test(Request $request, $id, $sid)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $idDetailRapidTest = $request['sid'];
                if ($idDetailRapidTest != '') {
                    $getDataDetailRapidTest = DB::table('rapid_test_details')
                        ->join('ultraviolets', 'ultraviolets.id', 'rapid_test_details.id_ultraviolet')
                        ->join('plug_sample_details', 'plug_sample_details.id', 'rapid_test_details.id_plug_sample_detail')
                        ->where('rapid_test_details.id', $idDetailRapidTest)
                        ->select('rapid_test_details.status_sack', 'plug_sample_details.no_bagian', 'ultraviolets.label_ultraviolet')
                        ->first();
                    if ($getDataDetailRapidTest->status_sack == 99) {
                        $updateDetailRapidTest = DB::table('rapid_test_details')
                            ->where('id', $idDetailRapidTest)
                            ->update([
                                'status_sack' => 98,
                                'updated_by' => Auth::user()->id,
                                'updated_at' => Carbon::now(),
                            ]);
                    } elseif($getDataDetailRapidTest->status_sack == 97) {
                        $updateDetailRapidTest = DB::table('rapid_test_details')
                            ->where('id', $idDetailRapidTest)
                            ->update([
                                'status_sack' => 96,
                                'updated_by' => Auth::user()->id,
                                'updated_at' => Carbon::now(),
                            ]);
                    }
                    if ($updateDetailRapidTest) {
                        DB::table('histories')->insert([
                            'name_history' => 'Pindah Detail Rapid Test',
                            'content_history' => 'Pindah Detail Rapid Test Berhasil - '.$getDataDetailRapidTest->label_ultraviolet.'/ '.$getDataDetailRapidTest->no_bagian,
                            'alert_history' => 'warning',
                            'action_history' => 'edit',
                            'status' => 1,
                            'created_by' => Auth::user()->id,
                            'created_at' => Carbon::now(),
                            'updated_by' => Auth::user()->id,
                            'updated_at' => Carbon::now(),
                        ]);

                        return json_encode(['code' => 1, 'message' => 'Pindah Rapid Test '.$getDataDetailRapidTest->label_ultraviolet.'/'.$getDataDetailRapidTest->no_bagian.' berhasil!']);
                    } else {
                        return json_encode(['code' => 0, 'message' => 'Pindah Rapid Test gagal disimpan!']);
                    }
                } else {
                    return json_encode(['code' => 0, 'message' => 'Input Status Rapid Test tidak boleh kosong!']);
                }
            } else {
                return redirect()
                    ->back()
                    ->with('danger', 'Akses tidak diijinkan!');
            }
        } elseif ($this->role() == 'redirect') {
            return redirect()
                ->route('dashboard')
                ->with('warning', 'Anda tidak diperbolehkan masuk ke Rapid Test!');
        } else {
            Auth::Logout();

            return redirect()
                ->route('auth-login')
                ->with('info', 'Akun Anda tidak diperbolehkan masuk kedalam sistem.');
        }
    }

    public function reset_detail_rapid_test(Request $request, $id, $sid)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $action = $request['action'];
                $idDetailRapidTest = $request['sid'];
                if ($idDetailRapidTest != '') {
                    $getDataDetailRapidTest = DB::table('rapid_test_details')
                        ->join('ultraviolets', 'ultraviolets.id', 'rapid_test_details.id_ultraviolet')
                        ->join('plug_sample_details', 'plug_sample_details.id', 'rapid_test_details.id_plug_sample_detail')
                        ->where('rapid_test_details.id', $idDetailRapidTest)
                        ->select('plug_sample_details.no_bagian', 'ultraviolets.label_ultraviolet')
                        ->first();
                    if ($action == 'passed') {
                        $updateDetailRapidTest = DB::table('rapid_test_details')
                            ->where('id', $idDetailRapidTest)
                            ->update([
                                'reprocess' => 0,
                                'status_sack' => 10,
                                'sack_weight_to_production' => null,
                                'sack_weight_after_reprocess' => null,
                                'updated_by' => Auth::user()->id,
                                'updated_at' => Carbon::now(),
                            ]);
                        if ($updateDetailRapidTest) {
                            DB::table('histories')->insert([
                                'name_history' => 'Reset Detail Reprocess Rapid Test',
                                'content_history' => 'Reset Detail Reprocess Rapid Test Berhasil - '.$getDataDetailRapidTest->label_ultraviolet.'/ '.$getDataDetailRapidTest->no_bagian,
                                'alert_history' => 'warning',
                                'action_history' => 'edit',
                                'status' => 1,
                                'created_by' => Auth::user()->id,
                                'created_at' => Carbon::now(),
                                'updated_by' => Auth::user()->id,
                                'updated_at' => Carbon::now(),
                            ]);

                            return json_encode(['code' => 1, 'message' => 'Reset Status Reprocess Rapid Test '.$getDataDetailRapidTest->label_ultraviolet.'/'.$getDataDetailRapidTest->no_bagian.' berhasil!']);
                        } else {
                            return json_encode(['code' => 0, 'message' => 'Reset Status Reprocess Rapid Test gagal disimpan!']);
                        }
                    } elseif ($action == 'reprocess') {
                        $updateDetailRapidTest = DB::table('rapid_test_details')
                            ->where('id', $idDetailRapidTest)
                            ->update([
                                'reprocess' => 0,
                                'status_sack' => 0,
                                'sack_weight_to_production' => null,
                                'sack_weight_after_reprocess' => null,
                                'updated_by' => Auth::user()->id,
                                'updated_at' => Carbon::now(),
                            ]);
                        if ($updateDetailRapidTest) {
                            DB::table('histories')->insert([
                                'name_history' => 'Reset Detail Reprocess Rapid Test',
                                'content_history' => 'Reset Detail Reprocess Rapid Test Berhasil - '.$getDataDetailRapidTest->label_ultraviolet.'/ '.$getDataDetailRapidTest->no_bagian,
                                'alert_history' => 'warning',
                                'action_history' => 'edit',
                                'status' => 1,
                                'created_by' => Auth::user()->id,
                                'created_at' => Carbon::now(),
                                'updated_by' => Auth::user()->id,
                                'updated_at' => Carbon::now(),
                            ]);

                            return json_encode(['code' => 1, 'message' => 'Reset Status Rapid Test '.$getDataDetailRapidTest->label_ultraviolet.'/'.$getDataDetailRapidTest->no_bagian.' berhasil!']);
                        } else {
                            return json_encode(['code' => 0, 'message' => 'Reset Status Rapid Test gagal disimpan!']);
                        }
                    } else {
                        return json_encode(['code' => 0, 'message' => 'Reset Status Rapid Test gagal disimpan!']);
                    }
                } else {
                    return json_encode(['code' => 0, 'message' => 'Reset Status Rapid Test gagal disimpan!']);
                }
            } else {
                return redirect()
                    ->back()
                    ->with('danger', 'Akses tidak diijinkan!');
            }
        } elseif ($this->role() == 'redirect') {
            return redirect()
                ->route('dashboard')
                ->with('warning', 'Anda tidak diperbolehkan masuk ke Rapid Test!');
        } else {
            Auth::Logout();

            return redirect()
                ->route('auth-login')
                ->with('info', 'Akun Anda tidak diperbolehkan masuk kedalam sistem.');
        }
    }

    public function destroy_detail_rapid_test(Request $request, $id, $data)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $newData = str_replace('-', ',', $data);
                $arrayData = explode(',', $newData);
                $checkRequestDataSample = $request['data'];
                if ($checkRequestDataSample != null) {
                    foreach ($arrayData as $key => $arrayData) {
                        $updateRapidTestInSample = DB::table('metal_detector_details')
                            ->where('id_plug_sample_detail', $arrayData)
                            ->where('status', 1)
                            ->update([
                                'status' => 0,
                                'updated_by' => Auth::user()->id,
                                'updated_at' => Carbon::now(),
                            ]);
                        $getDataDetailRapidTest = DB::table('rapid_test_details')
                            ->join('ultraviolets', 'ultraviolets.id', 'rapid_test_details.id_ultraviolet')
                            ->join('plug_sample_details', 'plug_sample_details.id', 'rapid_test_details.id_plug_sample_detail')
                            ->where('rapid_test_details.id_rapid_test', $id)
                            ->where('rapid_test_details.id_plug_sample_detail', $arrayData)
                            ->select('plug_sample_details.*')
                            ->first();
                        if ($updateRapidTestInSample) {
                            DB::table('histories')->insert([
                                'name_history' => 'Delete Detail Rapid Test',
                                'content_history' => 'Hapus Detail Rapid Test Berhasil - '.$getDataDetailRapidTest->label_sample,
                                'alert_history' => 'danger',
                                'action_history' => 'trash',
                                'status' => 1,
                                'created_by' => Auth::user()->id,
                                'created_at' => Carbon::now(),
                                'updated_by' => Auth::user()->id,
                                'updated_at' => Carbon::now(),
                            ]);
                            $deleteDataDetailRapidTest = DB::table('rapid_test_details')
                                ->where('id_plug_sample_detail', $arrayData)
                                ->delete();
                        }
                    }

                    return json_encode(['code' => 1, 'message' => 'Hapus Rapid Test berhasil!']);
                } else {
                    return json_encode(['code' => 0, 'message' => 'Hapus Rapid Test gagal!']);
                }
            } else {
                return redirect()
                    ->back()
                    ->with('danger', 'Akses tidak diijinkan!');
            }
        } elseif ($this->role() == 'redirect') {
            return redirect()
                ->route('dashboard')
                ->with('warning', 'Anda tidak diperbolehkan masuk ke Rapid Test!');
        } else {
            Auth::Logout();

            return redirect()
                ->route('auth-login')
                ->with('info', 'Akun Anda tidak diperbolehkan masuk kedalam sistem.');
        }
    }

    public function finish_detail_rapid_test(Request $request, $id)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $getDataRapidTest = DB::table('rapid_tests')
                    ->join('pallet_productions', 'pallet_productions.id', 'rapid_tests.id_pallet_production')
                    ->select('rapid_tests.*', 'pallet_productions.pallet_code')
                    ->where('rapid_tests.id', $id)
                    ->first();
                $updateDataRapidTest = DB::table('rapid_tests')
                    ->where('id', $id)
                    ->update([
                        'status' => 1,
                        'updated_by' => Auth::user()->id,
                        'updated_at' => Carbon::now(),
                    ]);
                $updatePalletProductionCode = DB::table('pallet_productions')
                    ->where('id', $getDataRapidTest->id_pallet_production)
                    ->update([
                        'status_sack' => 1,
                        'updated_by' => Auth::user()->id,
                        'updated_at' => Carbon::now(),
                    ]);
                if ($updateDataRapidTest || $updatePalletProductionCode) {
                    DB::table('histories')->insert([
                        'name_history' => 'Finish Rapid Test',
                        'content_history' => 'Finish Rapid Test Berhasil - '.$getDataRapidTest->pallet_code,
                        'alert_history' => 'success',
                        'action_history' => 'check',
                        'status' => 1,
                        'created_by' => Auth::user()->id,
                        'created_at' => Carbon::now(),
                        'updated_by' => Auth::user()->id,
                        'updated_at' => Carbon::now(),
                    ]);
                }

                return json_encode(['code' => 1, 'message' => 'Finish Rapid Test berhasil!']);
            } else {
                return redirect()
                    ->back()
                    ->with('danger', 'Akses tidak diijinkan!');
            }
        } elseif ($this->role() == 'redirect') {
            return redirect()
                ->route('dashboard')
                ->with('warning', 'Anda tidak diperbolehkan masuk ke Rapid Test!');
        } else {
            Auth::Logout();

            return redirect()
                ->route('auth-login')
                ->with('info', 'Akun Anda tidak diperbolehkan masuk kedalam sistem.');
        }
    }
}
