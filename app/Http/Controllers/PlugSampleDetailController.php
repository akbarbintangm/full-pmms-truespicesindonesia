<?php

namespace App\Http\Controllers;

use DataTables;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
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
        if (Auth::user()->role == 'SA' || Auth::user()->role == 'DU' || Auth::user()->role == 'FIN' || Auth::user()->role == 'MO' || Auth::user()->role == 'HRD' || Auth::user()->role == 'AUD' || Auth::user()->role == 'KW' || Auth::user()->role == 'AWH') {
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

    public function print_finish_sh_plug_sample(Request $request, $id, $data)
    {
        $arrayData = $data;
        $printAllFinishLabel = DB::table('ultraviolets')
            ->select('ultraviolets.*')
            ->where('ultraviolets.id_plug_sample', $id)
            ->where('ultraviolets.status_sorting', 1)
            ->whereIn('ultraviolets.id', [$arrayData])
            ->first();
        $updateHistoryPrint[] = [
            'name_history' => 'Print Finish Mix Ultraviolet',
            'content_history' => 'Print Finish Mix Ultraviolet - By Product '.$printAllFinishLabel->produk_bahan_baku.', Label '.$printAllFinishLabel->label_ultraviolet.', '.$printAllFinishLabel->hasil_bagi_karung.' Karung.',
            'alert_history' => 'info',
            'action_history' => 'printer-fill',
            'status' => 1,
            'created_by' => Auth::user()->id,
            'created_at' => Carbon::now(),
            'updated_by' => Auth::user()->id,
            'updated_at' => Carbon::now(),
        ];
        for ($value = 0; $value < $printAllFinishLabel->hasil_bagi_karung; $value++) {
            $explodedLabelNew = DB::table('ultraviolets')
                ->where('ultraviolets.id_plug_sample', $id)
                ->where('ultraviolets.status_sorting', 1)
                ->where('ultraviolets.id', $arrayData)
                ->pluck('ultraviolets.label_ultraviolet')
                ->first();
            $explodedLabelBarcodeNew = DB::table('ultraviolets')
                ->where('ultraviolets.id_plug_sample', $id)
                ->where('ultraviolets.status_sorting', 1)
                ->where('ultraviolets.id', $arrayData)
                ->pluck('ultraviolets.label_ultraviolet_barcode')
                ->first();
            $explodedProductNew = DB::table('ultraviolets')
                ->where('ultraviolets.id_plug_sample', $id)
                ->where('ultraviolets.status_sorting', 1)
                ->where('ultraviolets.id', $arrayData)
                ->pluck('ultraviolets.produk_bahan_baku')
                ->first();
            $explodedWeightNew = DB::table('ultraviolets')
                ->where('ultraviolets.id_plug_sample', $id)
                ->where('ultraviolets.status_sorting', 1)
                ->where('ultraviolets.id', $arrayData)
                ->pluck('ultraviolets.ketentuan_karung')
                ->first();
            $dataReturnLabel[] = [
                'produk_bahan_baku' => $explodedProductNew,
                'ketentuan_karung' => number_format($explodedWeightNew, 0),
                'label_ultraviolet' => $explodedLabelNew.'/'.$value + 1,
                'label_ultraviolet_barcode' => $explodedLabelBarcodeNew.$value + 1,
            ];
        }
        DB::table('histories')->insert($updateHistoryPrint);

        return view('produksi/share-line/print-semua-finish-ultraviolet', compact('printAllFinishLabel'))->with('dataReturnLabel', json_encode($dataReturnLabel, true));
    }

    public function print_finish_sh_detail_plug_sample(Request $request, $id, $data, $sid)
    {
        $printAllFinishLabel = DB::table('ultraviolets')
            ->select('ultraviolets.*')
            ->where('ultraviolets.id_plug_sample', $id)
            ->where('ultraviolets.status_sorting', 1)
            ->where('ultraviolets.id', $data)
            ->first();
        $printAllFinishLabelPlugSample = DB::table('plug_sample_details')
            ->select('plug_sample_details.*')
            ->where('plug_sample_details.id_plug_sample', $id)
            ->where('plug_sample_details.id', $sid)
            ->first();
        $updateHistoryPrint[] = [
            'name_history' => 'Print Finish Mix Ultraviolet',
            'content_history' => 'Print Finish Mix Ultraviolet - By Product '.$printAllFinishLabel->produk_bahan_baku.', Label '.$printAllFinishLabelPlugSample->label_sample,
            'alert_history' => 'info',
            'action_history' => 'printer-fill',
            'status' => 1,
            'created_by' => Auth::user()->id,
            'created_at' => Carbon::now(),
            'updated_by' => Auth::user()->id,
            'updated_at' => Carbon::now(),
        ];
        $dataReturnLabel[] = [
            'produk_bahan_baku' => $printAllFinishLabel->produk_bahan_baku,
            'ketentuan_karung' => number_format($printAllFinishLabel->ketentuan_karung, 0),
            'label_ultraviolet' => $printAllFinishLabelPlugSample->label_sample,
            'label_ultraviolet_barcode' => $printAllFinishLabelPlugSample->label_sample_barcode,
        ];
        DB::table('histories')->insert($updateHistoryPrint);

        return view('produksi/share-line/print-semua-finish-ultraviolet', compact('printAllFinishLabel'))->with('dataReturnLabel', json_encode($dataReturnLabel, true));
    }

    public function get_sh_detail_plug_sample(Request $request, $id)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $dataSHSample = DB::table('ultraviolets')
                    ->select('ultraviolets.*')
                    ->where('ultraviolets.id_plug_sample', $id)
                    ->first();
                $dataSHProductSample = [];
                if ($dataSHSample) {
                    $dataSHProductSample = [
                        'code_product' => $dataSHSample->label_ultraviolet,
                        'name_product' => $dataSHSample->produk_bahan_baku,
                        'weight_product' => $dataSHSample->berat_netto_ultraviolet,
                        'sack_weight_product' => $dataSHSample->ketentuan_karung,
                        'deviation_product' => $dataSHSample->hasil_bagi_karung,
                        'residual_product' => $dataSHSample->sisa_hasil_berat,
                        'note_product' => $dataSHSample->note_plug_sample,
                        'type_product' => $dataSHSample->status_ultraviolet,
                        'id_ultraviolet' => $dataSHSample->id,
                        'id_plug_sample' => $dataSHSample->id_plug_sample,
                        'code' => 1,
                    ];

                    return json_encode($dataSHProductSample);
                } else {
                    $dataSHProductSample = [
                        'code_product' => null,
                        'name_product' => null,
                        'weight_product' => null,
                        'sack_weight_product' => null,
                        'deviation_product' => null,
                        'residual_product' => null,
                        'note_product' => null,
                        'type_product' => null,
                        'id_ultraviolet' => null,
                        'id_plug_sample' => null,
                        'code' => 1,
                    ];

                    return json_encode($dataSHProductSample);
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
                    ->addColumn('print', function ($row) {
                        $dataDetailSample['id'] = $row->id;
                        $dataDetailSample['id_ultraviolet'] = $row->id_ultraviolet;
                        $dataDetailSample['sampel'] = $row->sampel;
                        $dataDetailSample['hasil_sampel'] = $row->hasil_sampel;
                        $dataDetailSample['status'] = $row->status;
                        $checkUltravioletId = DB::table('ultraviolets')
                            ->where('id', $row->id_ultraviolet)
                            ->pluck('id_plug_sample')
                            ->first();
                        $dataDetailSample['id_plug_sample_in_ultraviolet'] = $checkUltravioletId;

                        return view('components.warehouse.plug-sample.detail.button-print', $dataDetailSample);
                    })
                    ->addColumn('reset', function ($row) {
                        $dataDetailSample['id'] = $row->id;
                        $dataDetailSample['sampel'] = $row->sampel;
                        $dataDetailSample['hasil_sampel'] = $row->hasil_sampel;
                        $dataDetailSample['status'] = $row->status;

                        return view('components.warehouse.plug-sample.detail.button-delete', $dataDetailSample);
                    })
                    ->rawColumns(['check', 'label', 'sack_weight', 'status_sample', 'sample_result', 'status', 'save', 'print', 'reset'])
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
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $typeAddLabel = $request['type_label'];
                $codeProduct = $request['code_product'];
                $nameProduct = Str::title($request['name_product']);
                $weightProduct = number_format($request['weight_product'], 2);
                $sackWeightProduct = number_format($request['sack_weight_product'], 2);
                $deviationSackProduct = number_format($request['deviation_sack_product'], 0);
                $residualSackProduct = number_format($request['residual_sack_product'], 2);
                $noteProduct = $request['note_product'];
                if ($typeAddLabel != null || $codeProduct != null || $nameProduct != null || $weightProduct != null || $sackWeightProduct != null || $deviationSackProduct != null || $residualSackProduct != null || $noteProduct != null) {
                    if ($typeAddLabel == 'rapid_test') {
                        $statusUltraviolet = 90;
                    } elseif ($typeAddLabel == 'ultraviolet') {
                        $statusUltraviolet = 91;
                    } else {
                        $statusUltraviolet = 0;
                    }
                    $replaceLabel = str_replace(['/'], '.', $codeProduct);
                    $explodedLabel = explode('.', $replaceLabel);
                    $newLabelUltraviolet = $explodedLabel[0].'.'.$explodedLabel[1].'.'.$explodedLabel[2].'.'.$explodedLabel[3].'/'.$explodedLabel[4].'/'.$explodedLabel[5].'.'.$explodedLabel[6];
                    $newLabelBarcodeUltraviolet = $explodedLabel[0].$explodedLabel[1].$explodedLabel[2].$explodedLabel[3].$explodedLabel[4].$explodedLabel[5].$explodedLabel[6];
                    $newLabelBarcodeSample = $explodedLabel[0].$explodedLabel[1].$explodedLabel[2].$explodedLabel[3];
                    $addNewLabelInUltraviolet = DB::table('ultraviolets')
                        ->insertGetId([
                            'no_bagian' => 1,
                            'produk_bahan_baku' => $nameProduct,
                            'berat_bruto_ultraviolet' => $weightProduct,
                            'berat_keranjang_ultraviolet' => 0,
                            'berat_netto_ultraviolet' => $weightProduct,
                            'susut_ultraviolet' => 0,
                            'status_sorting' => 1,
                            'status_final' => 1,
                            'total_berat' => $weightProduct,
                            'ketentuan_karung' => $sackWeightProduct,
                            'hasil_bagi_karung' => $deviationSackProduct,
                            'sisa_hasil_berat' => $residualSackProduct,
                            'sisa_hasil_berat_sh' => $residualSackProduct,
                            'status_ultraviolet' => $statusUltraviolet,
                            'label_ultraviolet' => $newLabelUltraviolet,
                            'label_ultraviolet_barcode' => $newLabelBarcodeUltraviolet,
                            'label_sample' => $newLabelBarcodeSample,
                            'status' => 1,
                            'status_sample' => 1,
                            'id_plug_sample' => $id,
                            'id_plug_sample_detail' => $id,
                            'note_plug_sample' => $noteProduct,
                            'created_by' => Auth::user()->id,
                            'created_at' => Carbon::now(),
                            'updated_by' => Auth::user()->id,
                            'updated_at' => Carbon::now(),
                        ]);
                    if ($addNewLabelInUltraviolet) {
                        DB::table('histories')->insert([
                            'name_history' => 'Save Mix Product',
                            'content_history' => 'Simpan Mix Product Berhasil - '.$newLabelUltraviolet,
                            'alert_history' => 'success',
                            'action_history' => 'plus',
                            'status' => 1,
                            'created_by' => Auth::user()->id,
                            'created_at' => Carbon::now(),
                            'updated_by' => Auth::user()->id,
                            'updated_at' => Carbon::now(),
                        ]);
                        $UVInLabelProduction = DB::table('ultraviolets')
                            ->where('ultraviolets.id', $addNewLabelInUltraviolet)
                            ->where('ultraviolets.id_plug_sample', $id)
                            ->select('ultraviolets.*')
                            ->get();
                        if ($UVInLabelProduction) {
                            foreach ($UVInLabelProduction as $key => $UVInLabelProduction) {
                                $labelShortened = str_replace(['/'], '.', $UVInLabelProduction->label_ultraviolet);
                                $labelShortenedArray = explode('.', $labelShortened);
                                $labelSampleShortened = $labelShortenedArray[0].'.'.$labelShortenedArray[1].'.'.$labelShortenedArray[2].'.'.$labelShortenedArray[3];
                                $labelSampleShortenedBarcode = $labelShortenedArray[0].$labelShortenedArray[1].$labelShortenedArray[2].$labelShortenedArray[3];
                                $labelSampleShipment = $labelShortenedArray[1];
                                $labelSampleShipmentBarcode = $labelShortenedArray[1];
                                $getDataSHFinish = DB::table('ultraviolets')
                                    ->where('ultraviolets.no_bagian', '<', $UVInLabelProduction->no_bagian)
                                    ->where('ultraviolets.produk_bahan_baku', $UVInLabelProduction->produk_bahan_baku)
                                    ->where('ultraviolets.status_sorting', 1)
                                    ->where('ultraviolets.status_final', 1)
                                    ->where('ultraviolets.id_plug_sample', $id)
                                    ->where('ultraviolets.label_ultraviolet', $UVInLabelProduction->label_ultraviolet)
                                    ->pluck('ultraviolets.hasil_bagi_karung')
                                    ->sum();
                                if ($getDataSHFinish) {
                                    $sackNumber = $getDataSHFinish;
                                } else {
                                    $sackNumber = 0;
                                }
                                for ($sackLists = 0; $sackLists < $UVInLabelProduction->hasil_bagi_karung; $sackLists++) {
                                    $quickAddDetailSample = DB::table('plug_sample_details')->insertGetId([
                                        'id_plug_sample' => $id,
                                        'id_ultraviolet' => $UVInLabelProduction->id,
                                        'label_sample' => $UVInLabelProduction->label_ultraviolet.'/'.$sackLists + $sackNumber + 1,
                                        'label_sample_barcode' => $UVInLabelProduction->label_ultraviolet_barcode.$sackLists + $sackNumber + 1,
                                        'label_sample_short' => $labelSampleShortened,
                                        'label_sample_short_barcode' => $labelSampleShortenedBarcode,
                                        'label_sample_shipment' => $labelSampleShipment,
                                        'label_sample_shipment_barcode' => $labelSampleShipmentBarcode,
                                        'no_bagian' => $sackLists + $sackNumber + 1,
                                        'berat_sampel' => $UVInLabelProduction->ketentuan_karung,
                                        'sampel' => null,
                                        'hasil_sampel' => 0,
                                        'status' => 0,
                                        'created_by' => Auth::user()->id,
                                        'created_at' => Carbon::now(),
                                        'updated_by' => Auth::user()->id,
                                        'updated_at' => Carbon::now(),
                                    ]);
                                }
                            }
                            if ($quickAddDetailSample) {
                                DB::table('histories')->insert([
                                    'name_history' => 'Save Sample',
                                    'content_history' => 'Simpan Sample Berhasil - '.$newLabelUltraviolet,
                                    'alert_history' => 'success',
                                    'action_history' => 'plus',
                                    'status' => 1,
                                    'created_by' => Auth::user()->id,
                                    'created_at' => Carbon::now(),
                                    'updated_by' => Auth::user()->id,
                                    'updated_at' => Carbon::now(),
                                ]);

                                return json_encode(['code' => 1, 'message' => 'Simpan Sample '.$newLabelUltraviolet.' dengan Label Baru / Mix Berhasil']);
                            } else {
                                return json_encode(['code' => 0, 'message' => 'Simpan Sample dengan Label Baru Gagal!']);
                            }
                        } else {
                            return json_encode(['code' => 0, 'message' => 'Simpan Sample dengan Label Baru Gagal!']);
                        }
                    } else {
                        return json_encode(['code' => 0, 'message' => 'Simpan Sample dengan Label Baru Gagal!']);
                    }
                } else {
                    return json_encode(['code' => 0, 'message' => 'Semua Input Label Baru tidak boleh kosong!']);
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
                            'content_history' => 'Update Detail Sample Berhasil - '.$getDataDetailSample->label_ultraviolet.'/ '.$getDataDetailSample->no_bagian,
                            'alert_history' => 'warning',
                            'action_history' => 'edit',
                            'status' => 1,
                            'created_by' => Auth::user()->id,
                            'created_at' => Carbon::now(),
                            'updated_by' => Auth::user()->id,
                            'updated_at' => Carbon::now(),
                        ]);

                        return json_encode(['code' => 1, 'message' => 'Input Sampel '.$getDataDetailSample->label_ultraviolet.'/'.$getDataDetailSample->no_bagian.' berhasil!']);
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
                            'content_history' => 'Reset Detail Sample Berhasil - '.$getDataDetailSample->label_ultraviolet.'/ '.$getDataDetailSample->no_bagian,
                            'alert_history' => 'warning',
                            'action_history' => 'edit',
                            'status' => 1,
                            'created_by' => Auth::user()->id,
                            'created_at' => Carbon::now(),
                            'updated_by' => Auth::user()->id,
                            'updated_at' => Carbon::now(),
                        ]);

                        return json_encode(['code' => 1, 'message' => 'Reset Sampel '.$getDataDetailSample->label_ultraviolet.'/'.$getDataDetailSample->no_bagian.' berhasil!']);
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
                                'content_history' => 'Hapus Detail Sample Berhasil - '.$getDataDetailSample.' - '.$getNumberDataDetailSample.' Karung',
                                'alert_history' => 'danger',
                                'action_history' => 'trash',
                                'status' => 1,
                                'created_by' => Auth::user()->id,
                                'created_at' => Carbon::now(),
                                'updated_by' => Auth::user()->id,
                                'updated_at' => Carbon::now(),
                            ]);
                            $checkSampleInUV = DB::table('ultraviolets')
                                ->where('id', $arrayData)
                                ->where('id_plug_sample', $id)
                                ->select('*')
                                ->get();
                            if ($checkSampleInUV) {
                                $deleteSampleInUV = DB::table('ultraviolets')
                                    ->where('id', $arrayData)
                                    ->where('id_plug_sample', $id)
                                    ->delete();
                            }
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
