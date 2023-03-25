<?php

namespace App\Http\Controllers;

use DataTables;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Str;

class ShipmentDetailController extends Controller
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
            $dataShipment = DB::table('shipments')
                ->join('users as users1', 'users1.id', 'shipments.created_by')
                ->select('shipments.*', 'users1.name as created_by')
                ->where('shipments.id', $id)
                ->first();
            $dataShipmentGoods = [];
            $dataShipmentGoods = array_fill_keys(array_keys($dataShipmentGoods), 0);
            $dataGoods1 = DB::table('shipments')
                ->join('ultraviolets', 'ultraviolets.id', 'shipments.id_product_1')
                ->select('shipments.*', 'ultraviolets.label_ultraviolet')
                ->where('shipments.id', $id)
                ->first();
            if ($dataGoods1) {
                $replaceLabel1 = str_replace(['/'], '.', $dataGoods1->label_ultraviolet);
                $getNameLabelGoods1 = explode('.', $replaceLabel1);
                array_push($dataShipmentGoods, [
                    'name_goods' => $getNameLabelGoods1[1],
                    'total_goods' => $dataGoods1->total_product_1,
                    'code' => 1,
                ]);
            }
            $dataGoods2 = DB::table('shipments')
                ->join('ultraviolets', 'ultraviolets.id', 'shipments.id_product_2')
                ->select('shipments.*', 'ultraviolets.label_ultraviolet')
                ->where('shipments.id', $id)
                ->first();
            if ($dataGoods2) {
                $replaceLabel2 = str_replace(['/'], '.', $dataGoods2->label_ultraviolet);
                $getNameLabelGoods2 = explode('.', $replaceLabel2);
                array_push($dataShipmentGoods, [
                    'name_goods' => $getNameLabelGoods2[1],
                    'total_goods' => $dataGoods2->total_product_2,
                    'code' => 1,
                ]);
            }
            $dataGoods3 = DB::table('shipments')
                ->join('ultraviolets', 'ultraviolets.id', 'shipments.id_product_3')
                ->select('shipments.*', 'ultraviolets.label_ultraviolet')
                ->where('shipments.id', $id)
                ->first();
            if ($dataGoods3) {
                $replaceLabel3 = str_replace(['/'], '.', $dataGoods3->label_ultraviolet);
                $getNameLabelGoods3 = explode('.', $replaceLabel3);
                array_push($dataShipmentGoods, [
                    'name_goods' => $getNameLabelGoods3[1],
                    'total_goods' => $dataGoods3->total_product_3,
                    'code' => 1,
                ]);
            }
            $dataGoods4 = DB::table('shipments')
                ->join('ultraviolets', 'ultraviolets.id', 'shipments.id_product_4')
                ->select('shipments.*', 'ultraviolets.label_ultraviolet')
                ->where('shipments.id', $id)
                ->first();
            if ($dataGoods4) {
                $replaceLabel4 = str_replace(['/'], '.', $dataGoods4->label_ultraviolet);
                $getNameLabelGoods4 = explode('.', $replaceLabel4);
                array_push($dataShipmentGoods, [
                    'name_goods' => $getNameLabelGoods4[1],
                    'total_goods' => $dataGoods4->total_product_4,
                    'code' => 1,
                ]);
            }
            $dataGoods5 = DB::table('shipments')
                ->join('ultraviolets', 'ultraviolets.id', 'shipments.id_product_5')
                ->select('shipments.*', 'ultraviolets.label_ultraviolet')
                ->where('shipments.id', $id)
                ->first();
            if ($dataGoods5) {
                $replaceLabel5 = str_replace(['/'], '.', $dataGoods5->label_ultraviolet);
                $getNameLabelGoods5 = explode('.', $replaceLabel5);
                array_push($dataShipmentGoods, [
                    'name_goods' => $getNameLabelGoods5[1],
                    'total_goods' => $dataGoods5->total_product_5,
                    'code' => 1,
                ]);
            }
            $dataGoods6 = DB::table('shipments')
                ->join('ultraviolets', 'ultraviolets.id', 'shipments.id_product_6')
                ->select('shipments.*', 'ultraviolets.label_ultraviolet')
                ->where('shipments.id', $id)
                ->first();
            if ($dataGoods6) {
                $replaceLabel6 = str_replace(['/'], '.', $dataGoods6->label_ultraviolet);
                $getNameLabelGoods6 = explode('.', $replaceLabel6);
                array_push($dataShipmentGoods, [
                    'name_goods' => $getNameLabelGoods6[1],
                    'total_goods' => $dataGoods6->total_product_6,
                    'code' => 1,
                ]);
            }
            $dataGoods7 = DB::table('shipments')
                ->join('ultraviolets', 'ultraviolets.id', 'shipments.id_product_7')
                ->select('shipments.*', 'ultraviolets.label_ultraviolet')
                ->where('shipments.id', $id)
                ->first();
            if ($dataGoods7) {
                $replaceLabel7 = str_replace(['/'], '.', $dataGoods7->label_ultraviolet);
                $getNameLabelGoods7 = explode('.', $replaceLabel7);
                array_push($dataShipmentGoods, [
                    'name_goods' => $getNameLabelGoods7[1],
                    'total_goods' => $dataGoods7->total_product_7,
                    'code' => 1,
                ]);
            }
            $dataGoods8 = DB::table('shipments')
                ->join('ultraviolets', 'ultraviolets.id', 'shipments.id_product_8')
                ->select('shipments.*', 'ultraviolets.label_ultraviolet')
                ->where('shipments.id', $id)
                ->first();
            if ($dataGoods8) {
                $replaceLabel8 = str_replace(['/'], '.', $dataGoods8->label_ultraviolet);
                $getNameLabelGoods8 = explode('.', $replaceLabel8);
                array_push($dataShipmentGoods, [
                    'name_goods' => $getNameLabelGoods8[1],
                    'total_goods' => $dataGoods8->total_product_8,
                    'code' => 1,
                ]);
            }
            $dataGoods9 = DB::table('shipments')
                ->join('ultraviolets', 'ultraviolets.id', 'shipments.id_product_9')
                ->select('shipments.*', 'ultraviolets.label_ultraviolet')
                ->where('shipments.id', $id)
                ->first();
            if ($dataGoods9) {
                $replaceLabel9 = str_replace(['/'], '.', $dataGoods9->label_ultraviolet);
                $getNameLabelGoods9 = explode('.', $replaceLabel9);
                array_push($dataShipmentGoods, [
                    'name_goods' => $getNameLabelGoods9[1],
                    'total_goods' => $dataGoods9->total_product_9,
                    'code' => 1,
                ]);
            }
            $dataGoods10 = DB::table('shipments')
                ->join('ultraviolets', 'ultraviolets.id', 'shipments.id_product_10')
                ->select('shipments.*', 'ultraviolets.label_ultraviolet')
                ->where('shipments.id', $id)
                ->first();
            if ($dataGoods10) {
                $replaceLabel10 = str_replace(['/'], '.', $dataGoods10->label_ultraviolet);
                $getNameLabelGoods10 = explode('.', $replaceLabel10);
                array_push($dataShipmentGoods, [
                    'name_goods' => $getNameLabelGoods10[1],
                    'total_goods' => $dataGoods10->total_product_10,
                    'code' => 1,
                ]);
            }

            return view('warehouse/detail-shipment', compact('firstName', 'lastName', 'dataShipment'))->with('dataShipmentGoods', json_encode($dataShipmentGoods, true));
        } elseif ($this->role() == 'redirect') {
            return redirect()
                ->route('dashboard')
                ->with('warning', 'Anda tidak diperbolehkan masuk ke Shipment!');
        } else {
            Auth::Logout();

            return redirect()
                ->route('auth-login')
                ->with('info', 'Akun Anda tidak diperbolehkan masuk kedalam sistem.');
        }
    }

    public function all_detail_shipment(Request $request, $id)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $dataDetailShipment = DB::table('shipment_details')
                    ->join('plug_sample_details', 'plug_sample_details.id', 'shipment_details.id_plug_sample_detail')
                    ->join('rackings', 'rackings.id', 'shipment_details.id_racking')
                    ->join('racking_details', 'racking_details.id', 'shipment_details.id_racking_detail')
                    ->join('pallet_productions', 'pallet_productions.id', 'rackings.id_pallet_production')
                    ->where('shipment_details.id_shipment', $id)
                    ->select('pallet_productions.pallet_code', 'racking_details.id_pallet_production', 'shipment_details.id', 'shipment_details.id_shipment', 'shipment_details.status', 'shipment_details.id_plug_sample_detail', 'shipment_details.id_rapid_test_detail', 'rackings.id_pallet_production', 'plug_sample_details.label_sample', 'plug_sample_details.hasil_sampel');

                return Datatables::of($dataDetailShipment)
                    ->addIndexColumn()
                /* ->addColumn('check', function ($row) {
                $dataDetailShipment['id'] = $row->id;
                $dataDetailShipment['id_plug_sample_detail'] = $row->id_plug_sample_detail;
                return view('components.warehouse.shipment.detail.check', $dataDetailShipment);
                }) */
                    ->addColumn('pallet', function ($row) {
                        $dataDetailShipment['id'] = $row->id;
                        $dataDetailShipment['id_pallet_production'] = $row->id_pallet_production;
                        $dataDetailShipment['pallet_code'] = $row->pallet_code;

                        return view('components.warehouse.shipment.detail.pallet', $dataDetailShipment);
                    })
                    ->addColumn('label', function ($row) {
                        $dataDetailShipment['id'] = $row->id;
                        $dataDetailShipment['label_sample'] = $row->label_sample;

                        return view('components.warehouse.shipment.detail.label', $dataDetailShipment);
                    })
                    ->addColumn('weight', function ($row) {
                        $dataDetailShipment['id'] = $row->id;
                        if ($row->id_rapid_test_detail != null) {
                            $dataRapidDetails = DB::table('rapid_test_details')
                                ->join('plug_sample_details', 'plug_sample_details.id', 'rapid_test_details.id_plug_sample_detail')
                                ->where('rapid_test_details.id', $row->id_rapid_test_detail)
                                ->select('rapid_test_details.*')
                                ->first();
                            if ($dataRapidDetails->sack_weight_after_reprocess != null) {
                                $dataDetailShipment['weight'] = $dataRapidDetails->sack_weight_after_reprocess;
                            } else {
                                $dataDetailShipment['weight'] = $dataRapidDetails->sack_weight;
                            }
                        } else {
                            $dataDetailShipment['weight'] = DB::table('plug_sample_details')
                                ->where('plug_sample_details.id', $row->id_plug_sample_detail)
                                ->pluck('plug_sample_details.hasil_sampel')
                                ->first();
                        }

                        return view('components.warehouse.shipment.detail.weight', $dataDetailShipment);
                    })
                    ->addColumn('status', function ($row) {
                        $dataDetailShipment['id'] = $row->id;
                        $dataDetailShipment['status'] = $row->status;

                        return view('components.warehouse.shipment.detail.status', $dataDetailShipment);
                    })
                    ->addColumn('reset', function ($row) {
                        $dataDetailShipment['id'] = $row->id;
                        $dataDetailShipment['id_pallet_production'] = $row->id_pallet_production;
                        $dataDetailShipment['status'] = $row->status;

                        return view('components.warehouse.shipment.detail.button-delete', $dataDetailShipment);
                    })
                    ->rawColumns([/* 'check', */'pallet', 'label', 'weight', 'status', 'reset'])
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
                ->with('warning', 'Anda tidak diperbolehkan masuk ke Shipment!');
        } else {
            Auth::Logout();

            return redirect()
                ->route('auth-login')
                ->with('info', 'Akun Anda tidak diperbolehkan masuk kedalam sistem.');
        }
    }

    public function add_detail_shipment(Request $request, $id)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $dataShipmentGoods = [];
                $dataShipmentGoods = array_fill_keys(array_keys($dataShipmentGoods), 0);
                $barcode = Str::upper(Str::squish($request['barcode']));
                if ($barcode != null || ! $barcode || $barcode != '') {
                    $getDataShipment = DB::table('shipments')
                        ->where('id', $id)
                        ->select('*')
                        ->first();
                    $getActiveRackingDetail = DB::table('racking_details')
                        ->join('rackings', 'rackings.id', 'racking_details.id_racking')
                        ->join('pallet_productions', 'pallet_productions.id', 'rackings.id_pallet_production')
                        ->join('plug_sample_details', 'plug_sample_details.id', 'racking_details.id_plug_sample_detail')
                        ->where('plug_sample_details.label_sample_barcode', $barcode)
                        ->where('racking_details.status', 2)
                        ->select('racking_details.*')
                        ->first();
                    $getActiveAuthorityProductDetail = DB::table('authority_product_details')
                        ->join('rackings', 'rackings.id', 'authority_product_details.id_racking')
                        ->join('pallet_productions', 'pallet_productions.id', 'rackings.id_pallet_production')
                        ->join('plug_sample_details', 'plug_sample_details.id', 'authority_product_details.id_plug_sample_detail')
                        ->where('plug_sample_details.label_sample_barcode', $barcode)
                        ->where('authority_product_details.status_sack', 1)
                        ->where('authority_product_details.status', 1)
                        ->select('authority_product_details.*')
                        ->first();
                    $getLabelDataSampleDetail = DB::table('plug_sample_details')
                        ->where('label_sample_barcode', $barcode)
                        ->select('*')
                        ->first();
                    if (! $getLabelDataSampleDetail) {
                        return json_encode(['code' => 0, 'message' => 'Input Scan Barcode pada Sample tidak ditemukan!']);
                    } elseif ($getActiveRackingDetail || $getActiveAuthorityProductDetail) {
                        return json_encode(['code' => 0, 'message' => 'Input Scan Barcode pada Shipment Sudah ada!']);
                    } elseif ($getLabelDataSampleDetail || ! $getActiveRackingDetail || ! $getActiveAuthorityProductDetail) {
                        $getDataRackingDetail = DB::table('racking_details')
                            ->join('rackings', 'rackings.id', 'racking_details.id_racking')
                            ->join('pallet_productions', 'pallet_productions.id', 'rackings.id_pallet_production')
                            ->join('plug_sample_details', 'plug_sample_details.id', 'racking_details.id_plug_sample_detail')
                            ->where('plug_sample_details.label_sample_barcode', $barcode)
                            ->where('racking_details.status', 0)
                            ->where('rackings.status', 0)
                            ->whereNotIn('racking_details.status', [1, 2])
                            ->select('racking_details.*', 'plug_sample_details.label_sample', 'plug_sample_details.label_sample_shipment', 'pallet_productions.pallet_code')
                            ->first();
                        $getDataAuthorityProductDetail = DB::table('authority_product_details')
                            ->join('rackings', 'rackings.id', 'authority_product_details.id_racking')
                            ->join('pallet_productions', 'pallet_productions.id', 'rackings.id_pallet_production')
                            ->join('plug_sample_details', 'plug_sample_details.id', 'authority_product_details.id_plug_sample_detail')
                            ->where('plug_sample_details.label_sample_barcode', $barcode)
                            ->where('authority_product_details.status_sack', 1)
                            ->where('authority_product_details.status', 0)
                            ->select('authority_product_details.*', 'plug_sample_details.label_sample', 'plug_sample_details.label_sample_shipment', 'pallet_productions.pallet_code')
                            ->first();
                        if ($getDataRackingDetail) {
                            $addDetailShipmentWithoutRapidTestFromRacking = [
                                'id_shipment' => $getDataShipment->id,
                                'id_authority_product' => null,
                                'id_authority_product_detail' => null,
                                'id_racking' => $getDataRackingDetail->id_racking,
                                'id_racking_detail' => $getDataRackingDetail->id,
                                'id_rapid_test' => null,
                                'id_rapid_test_detail' => null,
                                'id_plug_sample' => $getDataRackingDetail->id_plug_sample,
                                'id_plug_sample_detail' => $getDataRackingDetail->id_plug_sample_detail,
                                'id_metal_detector' => $getDataRackingDetail->id_metal_detector,
                                'id_metal_detector_detail' => $getDataRackingDetail->id_metal_detector_detail,
                                'id_ultraviolet' => $getDataRackingDetail->id_ultraviolet,
                                'status' => 0,
                                'created_by' => Auth::user()->id,
                                'created_at' => Carbon::now(),
                                'updated_by' => Auth::user()->id,
                                'updated_at' => Carbon::now(),
                            ];
                            $addDetailShipmentWithRapidTestFromRacking = [
                                'id_shipment' => $getDataShipment->id,
                                'id_authority_product' => null,
                                'id_authority_product_detail' => null,
                                'id_racking' => $getDataRackingDetail->id_racking,
                                'id_racking_detail' => $getDataRackingDetail->id,
                                'id_rapid_test' => $getDataRackingDetail->id_rapid_test,
                                'id_rapid_test_detail' => $getDataRackingDetail->id_rapid_test_detail,
                                'id_plug_sample' => $getDataRackingDetail->id_plug_sample,
                                'id_plug_sample_detail' => $getDataRackingDetail->id_plug_sample_detail,
                                'id_metal_detector' => $getDataRackingDetail->id_metal_detector,
                                'id_metal_detector_detail' => $getDataRackingDetail->id_metal_detector_detail,
                                'id_ultraviolet' => $getDataRackingDetail->id_ultraviolet,
                                'status' => 0,
                                'created_by' => Auth::user()->id,
                                'created_at' => Carbon::now(),
                                'updated_by' => Auth::user()->id,
                                'updated_at' => Carbon::now(),
                            ];
                            $historyAddDetailShipmentFromRacking = [
                                'name_history' => 'Add Detail Shipment from Racking',
                                'content_history' => 'Tambah Detail Shipment dari Racking Berhasil - '.$getDataRackingDetail->pallet_code.' - '.$getDataRackingDetail->label_sample,
                                'alert_history' => 'success',
                                'action_history' => 'plus',
                                'status' => 1,
                                'created_by' => Auth::user()->id,
                                'created_at' => Carbon::now(),
                                'updated_by' => Auth::user()->id,
                                'updated_at' => Carbon::now(),
                            ];
                        }
                        if ($getDataAuthorityProductDetail) {
                            $addDetailShipmentWithoutRapidTestFromAuthorityProduct = [
                                'id_shipment' => $getDataShipment->id,
                                'id_authority_product' => $getDataAuthorityProductDetail->id_authority_product,
                                'id_authority_product_detail' => $getDataAuthorityProductDetail->id,
                                'id_racking' => $getDataAuthorityProductDetail->id_racking,
                                'id_racking_detail' => $getDataAuthorityProductDetail->id_racking_detail,
                                'id_rapid_test' => null,
                                'id_rapid_test_detail' => null,
                                'id_plug_sample' => $getDataAuthorityProductDetail->id_plug_sample,
                                'id_plug_sample_detail' => $getDataAuthorityProductDetail->id_plug_sample_detail,
                                'id_metal_detector' => $getDataAuthorityProductDetail->id_metal_detector,
                                'id_metal_detector_detail' => $getDataAuthorityProductDetail->id_metal_detector_detail,
                                'id_ultraviolet' => $getDataAuthorityProductDetail->id_ultraviolet,
                                'status' => 0,
                                'created_by' => Auth::user()->id,
                                'created_at' => Carbon::now(),
                                'updated_by' => Auth::user()->id,
                                'updated_at' => Carbon::now(),
                            ];
                            $addDetailShipmentWithRapidTestFromAuthorityProduct = [
                                'id_shipment' => $getDataShipment->id,
                                'id_authority_product' => $getDataAuthorityProductDetail->id_authority_product,
                                'id_authority_product_detail' => $getDataAuthorityProductDetail->id,
                                'id_racking' => $getDataAuthorityProductDetail->id_racking,
                                'id_racking_detail' => $getDataAuthorityProductDetail->id_racking_detail,
                                'id_rapid_test' => null,
                                'id_rapid_test_detail' => null,
                                'id_plug_sample' => $getDataAuthorityProductDetail->id_plug_sample,
                                'id_plug_sample_detail' => $getDataAuthorityProductDetail->id_plug_sample_detail,
                                'id_metal_detector' => $getDataAuthorityProductDetail->id_metal_detector,
                                'id_metal_detector_detail' => $getDataAuthorityProductDetail->id_metal_detector_detail,
                                'id_ultraviolet' => $getDataAuthorityProductDetail->id_ultraviolet,
                                'status' => 0,
                                'created_by' => Auth::user()->id,
                                'created_at' => Carbon::now(),
                                'updated_by' => Auth::user()->id,
                                'updated_at' => Carbon::now(),
                            ];
                            $historyAddDetailShipmentFromAuthorityProduct = [
                                'name_history' => 'Add Detail Shipment from Authority Product',
                                'content_history' => 'Tambah Detail Shipment dari OKKPD Berhasil - '.$getDataAuthorityProductDetail->pallet_code.' - '.$getDataAuthorityProductDetail->label_sample,
                                'alert_history' => 'success',
                                'action_history' => 'plus',
                                'status' => 1,
                                'created_by' => Auth::user()->id,
                                'created_at' => Carbon::now(),
                                'updated_by' => Auth::user()->id,
                                'updated_at' => Carbon::now(),
                            ];
                        }
                        $dataGoods1 = DB::table('shipments')
                            ->join('ultraviolets', 'ultraviolets.id', 'shipments.id_product_1')
                            ->select('shipments.*', 'ultraviolets.label_ultraviolet')
                            ->where('shipments.id', $id)
                            ->first();
                        $dataGoods2 = DB::table('shipments')
                            ->join('ultraviolets', 'ultraviolets.id', 'shipments.id_product_2')
                            ->select('shipments.*', 'ultraviolets.label_ultraviolet')
                            ->where('shipments.id', $id)
                            ->first();
                        $dataGoods3 = DB::table('shipments')
                            ->join('ultraviolets', 'ultraviolets.id', 'shipments.id_product_3')
                            ->select('shipments.*', 'ultraviolets.label_ultraviolet')
                            ->where('shipments.id', $id)
                            ->first();
                        $dataGoods4 = DB::table('shipments')
                            ->join('ultraviolets', 'ultraviolets.id', 'shipments.id_product_4')
                            ->select('shipments.*', 'ultraviolets.label_ultraviolet')
                            ->where('shipments.id', $id)
                            ->first();
                        $dataGoods5 = DB::table('shipments')
                            ->join('ultraviolets', 'ultraviolets.id', 'shipments.id_product_5')
                            ->select('shipments.*', 'ultraviolets.label_ultraviolet')
                            ->where('shipments.id', $id)
                            ->first();
                        $dataGoods6 = DB::table('shipments')
                            ->join('ultraviolets', 'ultraviolets.id', 'shipments.id_product_6')
                            ->select('shipments.*', 'ultraviolets.label_ultraviolet')
                            ->where('shipments.id', $id)
                            ->first();
                        $dataGoods7 = DB::table('shipments')
                            ->join('ultraviolets', 'ultraviolets.id', 'shipments.id_product_7')
                            ->select('shipments.*', 'ultraviolets.label_ultraviolet')
                            ->where('shipments.id', $id)
                            ->first();
                        $dataGoods8 = DB::table('shipments')
                            ->join('ultraviolets', 'ultraviolets.id', 'shipments.id_product_8')
                            ->select('shipments.*', 'ultraviolets.label_ultraviolet')
                            ->where('shipments.id', $id)
                            ->first();
                        $dataGoods9 = DB::table('shipments')
                            ->join('ultraviolets', 'ultraviolets.id', 'shipments.id_product_9')
                            ->select('shipments.*', 'ultraviolets.label_ultraviolet')
                            ->where('shipments.id', $id)
                            ->first();
                        $dataGoods10 = DB::table('shipments')
                            ->join('ultraviolets', 'ultraviolets.id', 'shipments.id_product_10')
                            ->select('shipments.*', 'ultraviolets.label_ultraviolet')
                            ->where('shipments.id', $id)
                            ->first();
                        if ($dataGoods1) {
                            $replaceLabel1 = str_replace(['/'], '.', $dataGoods1->label_ultraviolet);
                            $getNameLabelGoods1 = explode('.', $replaceLabel1);
                            $labelShipment1 = $getNameLabelGoods1[1];
                            $countDataGoods1 = DB::table('shipment_details')
                                ->join('plug_sample_details', 'plug_sample_details.id', 'shipment_details.id_plug_sample_detail')
                                ->select('shipment_details.*')
                                ->where('shipment_details.id_shipment', $id)
                                ->where('plug_sample_details.label_sample_shipment', $labelShipment1)
                                ->count();
                        }
                        if ($dataGoods2) {
                            $replaceLabel2 = str_replace(['/'], '.', $dataGoods2->label_ultraviolet);
                            $getNameLabelGoods2 = explode('.', $replaceLabel2);
                            $labelShipment2 = $getNameLabelGoods2[1];
                            $countDataGoods2 = DB::table('shipment_details')
                                ->join('plug_sample_details', 'plug_sample_details.id', 'shipment_details.id_plug_sample_detail')
                                ->select('shipment_details.*')
                                ->where('shipment_details.id_shipment', $id)
                                ->where('plug_sample_details.label_sample_shipment', $labelShipment2)
                                ->count();
                        }
                        if ($dataGoods3) {
                            $replaceLabel3 = str_replace(['/'], '.', $dataGoods3->label_ultraviolet);
                            $getNameLabelGoods3 = explode('.', $replaceLabel3);
                            $labelShipment3 = $getNameLabelGoods3[1];
                            $countDataGoods3 = DB::table('shipment_details')
                                ->join('plug_sample_details', 'plug_sample_details.id', 'shipment_details.id_plug_sample_detail')
                                ->select('shipment_details.*')
                                ->where('shipment_details.id_shipment', $id)
                                ->where('plug_sample_details.label_sample_shipment', $labelShipment3)
                                ->count();
                        }
                        if ($dataGoods4) {
                            $replaceLabel4 = str_replace(['/'], '.', $dataGoods4->label_ultraviolet);
                            $getNameLabelGoods4 = explode('.', $replaceLabel4);
                            $labelShipment4 = $getNameLabelGoods4[1];
                            $countDataGoods4 = DB::table('shipment_details')
                                ->join('plug_sample_details', 'plug_sample_details.id', 'shipment_details.id_plug_sample_detail')
                                ->select('shipment_details.*')
                                ->where('shipment_details.id_shipment', $id)
                                ->where('plug_sample_details.label_sample_shipment', $labelShipment4)
                                ->count();
                        }
                        if ($dataGoods5) {
                            $replaceLabel5 = str_replace(['/'], '.', $dataGoods5->label_ultraviolet);
                            $getNameLabelGoods5 = explode('.', $replaceLabel5);
                            $labelShipment5 = $getNameLabelGoods5[1];
                            $countDataGoods5 = DB::table('shipment_details')
                                ->join('plug_sample_details', 'plug_sample_details.id', 'shipment_details.id_plug_sample_detail')
                                ->select('shipment_details.*')
                                ->where('shipment_details.id_shipment', $id)
                                ->where('plug_sample_details.label_sample_shipment', $labelShipment5)
                                ->count();
                        }
                        if ($dataGoods6) {
                            $replaceLabel6 = str_replace(['/'], '.', $dataGoods6->label_ultraviolet);
                            $getNameLabelGoods6 = explode('.', $replaceLabel6);
                            $labelShipment6 = $getNameLabelGoods6[1];
                            $countDataGoods6 = DB::table('shipment_details')
                                ->join('plug_sample_details', 'plug_sample_details.id', 'shipment_details.id_plug_sample_detail')
                                ->select('shipment_details.*')
                                ->where('shipment_details.id_shipment', $id)
                                ->where('plug_sample_details.label_sample_shipment', $labelShipment6)
                                ->count();
                        }
                        if ($dataGoods7) {
                            $replaceLabel7 = str_replace(['/'], '.', $dataGoods7->label_ultraviolet);
                            $getNameLabelGoods7 = explode('.', $replaceLabel7);
                            $labelShipment7 = $getNameLabelGoods7[1];
                            $countDataGoods7 = DB::table('shipment_details')
                                ->join('plug_sample_details', 'plug_sample_details.id', 'shipment_details.id_plug_sample_detail')
                                ->select('shipment_details.*')
                                ->where('shipment_details.id_shipment', $id)
                                ->where('plug_sample_details.label_sample_shipment', $labelShipment7)
                                ->count();
                        }
                        if ($dataGoods8) {
                            $replaceLabel8 = str_replace(['/'], '.', $dataGoods8->label_ultraviolet);
                            $getNameLabelGoods8 = explode('.', $replaceLabel8);
                            $labelShipment8 = $getNameLabelGoods8[1];
                            $countDataGoods8 = DB::table('shipment_details')
                                ->join('plug_sample_details', 'plug_sample_details.id', 'shipment_details.id_plug_sample_detail')
                                ->select('shipment_details.*')
                                ->where('shipment_details.id_shipment', $id)
                                ->where('plug_sample_details.label_sample_shipment', $labelShipment8)
                                ->count();
                        }
                        if ($dataGoods9) {
                            $replaceLabel9 = str_replace(['/'], '.', $dataGoods9->label_ultraviolet);
                            $getNameLabelGoods9 = explode('.', $replaceLabel9);
                            $labelShipment9 = $getNameLabelGoods9[1];
                            $countDataGoods9 = DB::table('shipment_details')
                                ->join('plug_sample_details', 'plug_sample_details.id', 'shipment_details.id_plug_sample_detail')
                                ->select('shipment_details.*')
                                ->where('shipment_details.id_shipment', $id)
                                ->where('plug_sample_details.label_sample_shipment', $labelShipment9)
                                ->count();
                        }
                        if ($dataGoods10) {
                            $replaceLabel10 = str_replace(['/'], '.', $dataGoods10->label_ultraviolet);
                            $getNameLabelGoods10 = explode('.', $replaceLabel10);
                            $labelShipment10 = $getNameLabelGoods10[1];
                            $countDataGoods10 = DB::table('shipment_details')
                                ->join('plug_sample_details', 'plug_sample_details.id', 'shipment_details.id_plug_sample_detail')
                                ->select('shipment_details.*')
                                ->where('shipment_details.id_shipment', $id)
                                ->where('plug_sample_details.label_sample_shipment', $labelShipment10)
                                ->count();
                        }
                        if (($labelShipment1 && ($getDataRackingDetail && $getDataRackingDetail->label_sample_shipment == $labelShipment1)) || ($getDataAuthorityProductDetail && $getDataAuthorityProductDetail->label_sample_shipment == $labelShipment1)) {
                            if ($countDataGoods1 >= $dataGoods1->total_product_1 || $countDataGoods1 == $dataGoods1->total_product_1) {
                                return json_encode(['code' => 0, 'message' => 'Data '.$labelShipment1.' melebihi kapasitas produk! Batas: '.$dataGoods1->total_product_1]);
                            } else {
                                if ($dataGoods1 && $countDataGoods1 <= $dataGoods1->total_product_1 && $getDataRackingDetail && $getDataRackingDetail->label_sample_shipment == $labelShipment1) {
                                    if ($getDataRackingDetail->id_rapid_test == null || $getDataRackingDetail->id_rapid_test_detail == null) {
                                        $addDetailShipment = DB::table('shipment_details')->insertGetId($addDetailShipmentWithoutRapidTestFromRacking);
                                    } else {
                                        $addDetailShipment = DB::table('shipment_details')->insertGetId($addDetailShipmentWithRapidTestFromRacking);
                                    }
                                    if ($addDetailShipment) {
                                        $updateDetailSample = DB::table('racking_details')
                                            ->join('rackings', 'rackings.id', 'racking_details.id_racking')
                                            ->join('pallet_productions', 'pallet_productions.id', 'rackings.id_pallet_production')
                                            ->join('plug_sample_details', 'plug_sample_details.id', 'racking_details.id_plug_sample_detail')
                                            ->where('plug_sample_details.label_sample_barcode', $barcode)
                                            ->whereNot('racking_details.status', 1)
                                            ->update([
                                                'racking_details.status' => 2,
                                                'racking_details.updated_by' => Auth::user()->id,
                                                'racking_details.updated_at' => Carbon::now(),
                                            ]);
                                        if ($updateDetailSample) {
                                            DB::table('histories')->insert($historyAddDetailShipmentFromRacking);

                                            return json_encode(['code' => 1, 'message' => 'Input Scan Shipment dari Racking '.$getDataRackingDetail->pallet_code.' - '.$getDataRackingDetail->label_sample.' berhasil!']);
                                        } else {
                                            return json_encode(['code' => 0, 'message' => 'Input Scan Racking gagal disimpan!']);
                                        }
                                    } else {
                                        return json_encode(['code' => 0, 'message' => 'Input Scan Racking gagal disimpan!']);
                                    }
                                } elseif ($dataGoods1 && $countDataGoods1 <= $dataGoods1->total_product_1 && $getDataAuthorityProductDetail && $getDataAuthorityProductDetail->label_sample_shipment == $labelShipment1) {
                                    if ($getDataAuthorityProductDetail->id_rapid_test == null || $getDataAuthorityProductDetail->id_rapid_test_detail == null || $getDataAuthorityProductDetail->id_authority_product == null || $getDataAuthorityProductDetail->id == null) {
                                        $addDetailShipment = DB::table('shipment_details')->insertGetId($addDetailShipmentWithoutRapidTestFromAuthorityProduct);
                                    } else {
                                        $addDetailShipment = DB::table('shipment_details')->insertGetId($addDetailShipmentWithRapidTestFromAuthorityProduct);
                                    }
                                    if ($addDetailShipment) {
                                        $updateDetailSample = DB::table('authority_product_details')
                                            ->join('rackings', 'rackings.id', 'authority_product_details.id_racking')
                                            ->join('pallet_productions', 'pallet_productions.id', 'rackings.id_pallet_production')
                                            ->join('plug_sample_details', 'plug_sample_details.id', 'authority_product_details.id_plug_sample_detail')
                                            ->where('plug_sample_details.label_sample_barcode', $barcode)
                                            ->update([
                                                'authority_product_details.status' => 1,
                                                'authority_product_details.updated_by' => Auth::user()->id,
                                                'authority_product_details.updated_at' => Carbon::now(),
                                            ]);
                                        if ($updateDetailSample) {
                                            DB::table('histories')->insert($historyAddDetailShipmentFromAuthorityProduct);

                                            return json_encode(['code' => 1, 'message' => 'Input Scan Shipment dari OKKPD '.$getDataAuthorityProductDetail->pallet_code.' - '.$getDataAuthorityProductDetail->label_sample.' berhasil!']);
                                        } else {
                                            return json_encode(['code' => 0, 'message' => 'Input Scan OKKPD gagal disimpan!']);
                                        }
                                    } else {
                                        return json_encode(['code' => 0, 'message' => 'Input Scan Shipment gagal disimpan!']);
                                    }
                                }
                            }
                        } elseif (($labelShipment2 && ($getDataRackingDetail && $getDataRackingDetail->label_sample_shipment == $labelShipment2)) || ($getDataAuthorityProductDetail && $getDataAuthorityProductDetail->label_sample_shipment == $labelShipment2)) {
                            if ($countDataGoods2 >= $dataGoods2->total_product_2 || $countDataGoods2 == $dataGoods2->total_product_2) {
                                return json_encode(['code' => 0, 'message' => 'Data '.$labelShipment2.' melebihi kapasitas produk! Batas: '.$dataGoods2->total_product_2]);
                            } else {
                                if ($dataGoods2 && $countDataGoods2 <= $dataGoods2->total_product_2 && $getDataRackingDetail && $getDataRackingDetail->label_sample_shipment == $labelShipment2) {
                                    if ($getDataRackingDetail->id_rapid_test == null || $getDataRackingDetail->id_rapid_test_detail == null) {
                                        $addDetailShipment = DB::table('shipment_details')->insertGetId($addDetailShipmentWithoutRapidTestFromRacking);
                                    } else {
                                        $addDetailShipment = DB::table('shipment_details')->insertGetId($addDetailShipmentWithRapidTestFromRacking);
                                    }
                                    if ($addDetailShipment) {
                                        $updateDetailSample = DB::table('racking_details')
                                            ->join('rackings', 'rackings.id', 'racking_details.id_racking')
                                            ->join('pallet_productions', 'pallet_productions.id', 'rackings.id_pallet_production')
                                            ->join('plug_sample_details', 'plug_sample_details.id', 'racking_details.id_plug_sample_detail')
                                            ->where('plug_sample_details.label_sample_barcode', $barcode)
                                            ->whereNot('racking_details.status', 1)
                                            ->update([
                                                'racking_details.status' => 2,
                                                'racking_details.updated_by' => Auth::user()->id,
                                                'racking_details.updated_at' => Carbon::now(),
                                            ]);
                                        if ($updateDetailSample) {
                                            DB::table('histories')->insert($historyAddDetailShipmentFromRacking);

                                            return json_encode(['code' => 1, 'message' => 'Input Scan Shipment dari Racking '.$getDataRackingDetail->pallet_code.' - '.$getDataRackingDetail->label_sample.' berhasil!']);
                                        } else {
                                            return json_encode(['code' => 0, 'message' => 'Input Scan Racking gagal disimpan!']);
                                        }
                                    } else {
                                        return json_encode(['code' => 0, 'message' => 'Input Scan Racking gagal disimpan!']);
                                    }
                                } elseif ($dataGoods2 && $countDataGoods2 <= $dataGoods2->total_product_2 && $getDataAuthorityProductDetail && $getDataAuthorityProductDetail->label_sample_shipment == $labelShipment2) {
                                    if ($getDataAuthorityProductDetail->id_rapid_test == null || $getDataAuthorityProductDetail->id_rapid_test_detail == null || $getDataAuthorityProductDetail->id_authority_product == null || $getDataAuthorityProductDetail->id == null) {
                                        $addDetailShipment = DB::table('shipment_details')->insertGetId($addDetailShipmentWithoutRapidTestFromAuthorityProduct);
                                    } else {
                                        $addDetailShipment = DB::table('shipment_details')->insertGetId($addDetailShipmentWithRapidTestFromAuthorityProduct);
                                    }
                                    if ($addDetailShipment) {
                                        $updateDetailSample = DB::table('authority_product_details')
                                            ->join('rackings', 'rackings.id', 'authority_product_details.id_racking')
                                            ->join('pallet_productions', 'pallet_productions.id', 'rackings.id_pallet_production')
                                            ->join('plug_sample_details', 'plug_sample_details.id', 'authority_product_details.id_plug_sample_detail')
                                            ->where('plug_sample_details.label_sample_barcode', $barcode)
                                            ->update([
                                                'authority_product_details.status' => 1,
                                                'authority_product_details.updated_by' => Auth::user()->id,
                                                'authority_product_details.updated_at' => Carbon::now(),
                                            ]);
                                        if ($updateDetailSample) {
                                            DB::table('histories')->insert($historyAddDetailShipmentFromAuthorityProduct);

                                            return json_encode(['code' => 1, 'message' => 'Input Scan Shipment dari OKKPD '.$getDataAuthorityProductDetail->pallet_code.' - '.$getDataAuthorityProductDetail->label_sample.' berhasil!']);
                                        } else {
                                            return json_encode(['code' => 0, 'message' => 'Input Scan OKKPD gagal disimpan!']);
                                        }
                                    } else {
                                        return json_encode(['code' => 0, 'message' => 'Input Scan Shipment gagal disimpan!']);
                                    }
                                }
                            }
                        } elseif (($labelShipment3 && ($getDataRackingDetail && $getDataRackingDetail->label_sample_shipment == $labelShipment3)) || ($getDataAuthorityProductDetail && $getDataAuthorityProductDetail->label_sample_shipment == $labelShipment3)) {
                            if ($countDataGoods3 >= $dataGoods3->total_product_3 || $countDataGoods3 == $dataGoods3->total_product_3) {
                                return json_encode(['code' => 0, 'message' => 'Data '.$labelShipment3.' melebihi kapasitas produk! Batas: '.$dataGoods3->total_product_3]);
                            } else {
                                if ($dataGoods3 && $countDataGoods3 <= $dataGoods3->total_product_3 && $getDataRackingDetail && $getDataRackingDetail->label_sample_shipment == $labelShipment3) {
                                    if ($getDataRackingDetail->id_rapid_test == null || $getDataRackingDetail->id_rapid_test_detail == null) {
                                        $addDetailShipment = DB::table('shipment_details')->insertGetId($addDetailShipmentWithoutRapidTestFromRacking);
                                    } else {
                                        $addDetailShipment = DB::table('shipment_details')->insertGetId($addDetailShipmentWithRapidTestFromRacking);
                                    }
                                    if ($addDetailShipment) {
                                        $updateDetailSample = DB::table('racking_details')
                                            ->join('rackings', 'rackings.id', 'racking_details.id_racking')
                                            ->join('pallet_productions', 'pallet_productions.id', 'rackings.id_pallet_production')
                                            ->join('plug_sample_details', 'plug_sample_details.id', 'racking_details.id_plug_sample_detail')
                                            ->where('plug_sample_details.label_sample_barcode', $barcode)
                                            ->whereNot('racking_details.status', 1)
                                            ->update([
                                                'racking_details.status' => 2,
                                                'racking_details.updated_by' => Auth::user()->id,
                                                'racking_details.updated_at' => Carbon::now(),
                                            ]);
                                        if ($updateDetailSample) {
                                            DB::table('histories')->insert($historyAddDetailShipmentFromRacking);

                                            return json_encode(['code' => 1, 'message' => 'Input Scan Shipment dari Racking '.$getDataRackingDetail->pallet_code.' - '.$getDataRackingDetail->label_sample.' berhasil!']);
                                        } else {
                                            return json_encode(['code' => 0, 'message' => 'Input Scan Racking gagal disimpan!']);
                                        }
                                    } else {
                                        return json_encode(['code' => 0, 'message' => 'Input Scan Racking gagal disimpan!']);
                                    }
                                } elseif ($dataGoods3 && $countDataGoods3 <= $dataGoods3->total_product_3 && $getDataAuthorityProductDetail && $getDataAuthorityProductDetail->label_sample_shipment == $labelShipment3) {
                                    if ($getDataAuthorityProductDetail->id_rapid_test == null || $getDataAuthorityProductDetail->id_rapid_test_detail == null || $getDataAuthorityProductDetail->id_authority_product == null || $getDataAuthorityProductDetail->id == null) {
                                        $addDetailShipment = DB::table('shipment_details')->insertGetId($addDetailShipmentWithoutRapidTestFromAuthorityProduct);
                                    } else {
                                        $addDetailShipment = DB::table('shipment_details')->insertGetId($addDetailShipmentWithRapidTestFromAuthorityProduct);
                                    }
                                    if ($addDetailShipment) {
                                        $updateDetailSample = DB::table('authority_product_details')
                                            ->join('rackings', 'rackings.id', 'authority_product_details.id_racking')
                                            ->join('pallet_productions', 'pallet_productions.id', 'rackings.id_pallet_production')
                                            ->join('plug_sample_details', 'plug_sample_details.id', 'authority_product_details.id_plug_sample_detail')
                                            ->where('plug_sample_details.label_sample_barcode', $barcode)
                                            ->update([
                                                'authority_product_details.status' => 1,
                                                'authority_product_details.updated_by' => Auth::user()->id,
                                                'authority_product_details.updated_at' => Carbon::now(),
                                            ]);
                                        if ($updateDetailSample) {
                                            DB::table('histories')->insert($historyAddDetailShipmentFromAuthorityProduct);

                                            return json_encode(['code' => 1, 'message' => 'Input Scan Shipment dari OKKPD '.$getDataAuthorityProductDetail->pallet_code.' - '.$getDataAuthorityProductDetail->label_sample.' berhasil!']);
                                        } else {
                                            return json_encode(['code' => 0, 'message' => 'Input Scan OKKPD gagal disimpan!']);
                                        }
                                    } else {
                                        return json_encode(['code' => 0, 'message' => 'Input Scan Shipment gagal disimpan!']);
                                    }
                                }
                            }
                        } elseif (($labelShipment4 && ($getDataRackingDetail && $getDataRackingDetail->label_sample_shipment == $labelShipment4)) || ($getDataAuthorityProductDetail && $getDataAuthorityProductDetail->label_sample_shipment == $labelShipment4)) {
                            if ($countDataGoods4 >= $dataGoods4->total_product_4 || $countDataGoods4 == $dataGoods4->total_product_4) {
                                return json_encode(['code' => 0, 'message' => 'Data '.$labelShipment4.' melebihi kapasitas produk! Batas: '.$dataGoods4->total_product_4]);
                            } else {
                                if ($dataGoods4 && $countDataGoods4 <= $dataGoods4->total_product_4 && $getDataRackingDetail && $getDataRackingDetail->label_sample_shipment == $labelShipment4) {
                                    if ($getDataRackingDetail->id_rapid_test == null || $getDataRackingDetail->id_rapid_test_detail == null) {
                                        $addDetailShipment = DB::table('shipment_details')->insertGetId($addDetailShipmentWithoutRapidTestFromRacking);
                                    } else {
                                        $addDetailShipment = DB::table('shipment_details')->insertGetId($addDetailShipmentWithRapidTestFromRacking);
                                    }
                                    if ($addDetailShipment) {
                                        $updateDetailSample = DB::table('racking_details')
                                            ->join('rackings', 'rackings.id', 'racking_details.id_racking')
                                            ->join('pallet_productions', 'pallet_productions.id', 'rackings.id_pallet_production')
                                            ->join('plug_sample_details', 'plug_sample_details.id', 'racking_details.id_plug_sample_detail')
                                            ->where('plug_sample_details.label_sample_barcode', $barcode)
                                            ->whereNot('racking_details.status', 1)
                                            ->update([
                                                'racking_details.status' => 2,
                                                'racking_details.updated_by' => Auth::user()->id,
                                                'racking_details.updated_at' => Carbon::now(),
                                            ]);
                                        if ($updateDetailSample) {
                                            DB::table('histories')->insert($historyAddDetailShipmentFromRacking);

                                            return json_encode(['code' => 1, 'message' => 'Input Scan Shipment dari Racking '.$getDataRackingDetail->pallet_code.' - '.$getDataRackingDetail->label_sample.' berhasil!']);
                                        } else {
                                            return json_encode(['code' => 0, 'message' => 'Input Scan Racking gagal disimpan!']);
                                        }
                                    } else {
                                        return json_encode(['code' => 0, 'message' => 'Input Scan Racking gagal disimpan!']);
                                    }
                                } elseif ($dataGoods4 && $countDataGoods4 <= $dataGoods4->total_product_4 && $getDataAuthorityProductDetail && $getDataAuthorityProductDetail->label_sample_shipment == $labelShipment4) {
                                    if ($getDataAuthorityProductDetail->id_rapid_test == null || $getDataAuthorityProductDetail->id_rapid_test_detail == null || $getDataAuthorityProductDetail->id_authority_product == null || $getDataAuthorityProductDetail->id == null) {
                                        $addDetailShipment = DB::table('shipment_details')->insertGetId($addDetailShipmentWithoutRapidTestFromAuthorityProduct);
                                    } else {
                                        $addDetailShipment = DB::table('shipment_details')->insertGetId($addDetailShipmentWithRapidTestFromAuthorityProduct);
                                    }
                                    if ($addDetailShipment) {
                                        $updateDetailSample = DB::table('authority_product_details')
                                            ->join('rackings', 'rackings.id', 'authority_product_details.id_racking')
                                            ->join('pallet_productions', 'pallet_productions.id', 'rackings.id_pallet_production')
                                            ->join('plug_sample_details', 'plug_sample_details.id', 'authority_product_details.id_plug_sample_detail')
                                            ->where('plug_sample_details.label_sample_barcode', $barcode)
                                            ->update([
                                                'authority_product_details.status' => 1,
                                                'authority_product_details.updated_by' => Auth::user()->id,
                                                'authority_product_details.updated_at' => Carbon::now(),
                                            ]);
                                        if ($updateDetailSample) {
                                            DB::table('histories')->insert($historyAddDetailShipmentFromAuthorityProduct);

                                            return json_encode(['code' => 1, 'message' => 'Input Scan Shipment dari OKKPD '.$getDataAuthorityProductDetail->pallet_code.' - '.$getDataAuthorityProductDetail->label_sample.' berhasil!']);
                                        } else {
                                            return json_encode(['code' => 0, 'message' => 'Input Scan OKKPD gagal disimpan!']);
                                        }
                                    } else {
                                        return json_encode(['code' => 0, 'message' => 'Input Scan Shipment gagal disimpan!']);
                                    }
                                }
                            }
                        } elseif (($labelShipment5 && ($getDataRackingDetail && $getDataRackingDetail->label_sample_shipment == $labelShipment5)) || ($getDataAuthorityProductDetail && $getDataAuthorityProductDetail->label_sample_shipment == $labelShipment5)) {
                            if ($countDataGoods5 >= $dataGoods5->total_product_5 || $countDataGoods5 == $dataGoods5->total_product_5) {
                                return json_encode(['code' => 0, 'message' => 'Data '.$labelShipment5.' melebihi kapasitas produk! Batas: '.$dataGoods5->total_product_5]);
                            } else {
                                if ($dataGoods5 && $countDataGoods5 <= $dataGoods5->total_product_5 && $getDataRackingDetail && $getDataRackingDetail->label_sample_shipment == $labelShipment5) {
                                    if ($getDataRackingDetail->id_rapid_test == null || $getDataRackingDetail->id_rapid_test_detail == null) {
                                        $addDetailShipment = DB::table('shipment_details')->insertGetId($addDetailShipmentWithoutRapidTestFromRacking);
                                    } else {
                                        $addDetailShipment = DB::table('shipment_details')->insertGetId($addDetailShipmentWithRapidTestFromRacking);
                                    }
                                    if ($addDetailShipment) {
                                        $updateDetailSample = DB::table('racking_details')
                                            ->join('rackings', 'rackings.id', 'racking_details.id_racking')
                                            ->join('pallet_productions', 'pallet_productions.id', 'rackings.id_pallet_production')
                                            ->join('plug_sample_details', 'plug_sample_details.id', 'racking_details.id_plug_sample_detail')
                                            ->where('plug_sample_details.label_sample_barcode', $barcode)
                                            ->whereNot('racking_details.status', 1)
                                            ->update([
                                                'racking_details.status' => 2,
                                                'racking_details.updated_by' => Auth::user()->id,
                                                'racking_details.updated_at' => Carbon::now(),
                                            ]);
                                        if ($updateDetailSample) {
                                            DB::table('histories')->insert($historyAddDetailShipmentFromRacking);

                                            return json_encode(['code' => 1, 'message' => 'Input Scan Shipment dari Racking '.$getDataRackingDetail->pallet_code.' - '.$getDataRackingDetail->label_sample.' berhasil!']);
                                        } else {
                                            return json_encode(['code' => 0, 'message' => 'Input Scan Racking gagal disimpan!']);
                                        }
                                    } else {
                                        return json_encode(['code' => 0, 'message' => 'Input Scan Racking gagal disimpan!']);
                                    }
                                } elseif ($dataGoods5 && $countDataGoods5 <= $dataGoods5->total_product_5 && $getDataAuthorityProductDetail && $getDataAuthorityProductDetail->label_sample_shipment == $labelShipment5) {
                                    if ($getDataAuthorityProductDetail->id_rapid_test == null || $getDataAuthorityProductDetail->id_rapid_test_detail == null || $getDataAuthorityProductDetail->id_authority_product == null || $getDataAuthorityProductDetail->id == null) {
                                        $addDetailShipment = DB::table('shipment_details')->insertGetId($addDetailShipmentWithoutRapidTestFromAuthorityProduct);
                                    } else {
                                        $addDetailShipment = DB::table('shipment_details')->insertGetId($addDetailShipmentWithRapidTestFromAuthorityProduct);
                                    }
                                    if ($addDetailShipment) {
                                        $updateDetailSample = DB::table('authority_product_details')
                                            ->join('rackings', 'rackings.id', 'authority_product_details.id_racking')
                                            ->join('pallet_productions', 'pallet_productions.id', 'rackings.id_pallet_production')
                                            ->join('plug_sample_details', 'plug_sample_details.id', 'authority_product_details.id_plug_sample_detail')
                                            ->where('plug_sample_details.label_sample_barcode', $barcode)
                                            ->update([
                                                'authority_product_details.status' => 1,
                                                'authority_product_details.updated_by' => Auth::user()->id,
                                                'authority_product_details.updated_at' => Carbon::now(),
                                            ]);
                                        if ($updateDetailSample) {
                                            DB::table('histories')->insert($historyAddDetailShipmentFromAuthorityProduct);

                                            return json_encode(['code' => 1, 'message' => 'Input Scan Shipment dari OKKPD '.$getDataAuthorityProductDetail->pallet_code.' - '.$getDataAuthorityProductDetail->label_sample.' berhasil!']);
                                        } else {
                                            return json_encode(['code' => 0, 'message' => 'Input Scan OKKPD gagal disimpan!']);
                                        }
                                    } else {
                                        return json_encode(['code' => 0, 'message' => 'Input Scan Shipment gagal disimpan!']);
                                    }
                                }
                            }
                        } elseif (($labelShipment6 && ($getDataRackingDetail && $getDataRackingDetail->label_sample_shipment == $labelShipment6)) || ($getDataAuthorityProductDetail && $getDataAuthorityProductDetail->label_sample_shipment == $labelShipment6)) {
                            if ($countDataGoods6 >= $dataGoods6->total_product_6 || $countDataGoods6 == $dataGoods6->total_product_6) {
                                return json_encode(['code' => 0, 'message' => 'Data '.$labelShipment6.' melebihi kapasitas produk! Batas: '.$dataGoods6->total_product_6]);
                            } else {
                                if ($dataGoods6 && $countDataGoods6 <= $dataGoods6->total_product_6 && $getDataRackingDetail && $getDataRackingDetail->label_sample_shipment == $labelShipment6) {
                                    if ($getDataRackingDetail->id_rapid_test == null || $getDataRackingDetail->id_rapid_test_detail == null) {
                                        $addDetailShipment = DB::table('shipment_details')->insertGetId($addDetailShipmentWithoutRapidTestFromRacking);
                                    } else {
                                        $addDetailShipment = DB::table('shipment_details')->insertGetId($addDetailShipmentWithRapidTestFromRacking);
                                    }
                                    if ($addDetailShipment) {
                                        $updateDetailSample = DB::table('racking_details')
                                            ->join('rackings', 'rackings.id', 'racking_details.id_racking')
                                            ->join('pallet_productions', 'pallet_productions.id', 'rackings.id_pallet_production')
                                            ->join('plug_sample_details', 'plug_sample_details.id', 'racking_details.id_plug_sample_detail')
                                            ->where('plug_sample_details.label_sample_barcode', $barcode)
                                            ->whereNot('racking_details.status', 1)
                                            ->update([
                                                'racking_details.status' => 2,
                                                'racking_details.updated_by' => Auth::user()->id,
                                                'racking_details.updated_at' => Carbon::now(),
                                            ]);
                                        if ($updateDetailSample) {
                                            DB::table('histories')->insert($historyAddDetailShipmentFromRacking);

                                            return json_encode(['code' => 1, 'message' => 'Input Scan Shipment dari Racking '.$getDataRackingDetail->pallet_code.' - '.$getDataRackingDetail->label_sample.' berhasil!']);
                                        } else {
                                            return json_encode(['code' => 0, 'message' => 'Input Scan Racking gagal disimpan!']);
                                        }
                                    } else {
                                        return json_encode(['code' => 0, 'message' => 'Input Scan Racking gagal disimpan!']);
                                    }
                                } elseif ($dataGoods6 && $countDataGoods6 <= $dataGoods6->total_product_6 && $getDataAuthorityProductDetail && $getDataAuthorityProductDetail->label_sample_shipment == $labelShipment6) {
                                    if ($getDataAuthorityProductDetail->id_rapid_test == null || $getDataAuthorityProductDetail->id_rapid_test_detail == null || $getDataAuthorityProductDetail->id_authority_product == null || $getDataAuthorityProductDetail->id == null) {
                                        $addDetailShipment = DB::table('shipment_details')->insertGetId($addDetailShipmentWithoutRapidTestFromAuthorityProduct);
                                    } else {
                                        $addDetailShipment = DB::table('shipment_details')->insertGetId($addDetailShipmentWithRapidTestFromAuthorityProduct);
                                    }
                                    if ($addDetailShipment) {
                                        $updateDetailSample = DB::table('authority_product_details')
                                            ->join('rackings', 'rackings.id', 'authority_product_details.id_racking')
                                            ->join('pallet_productions', 'pallet_productions.id', 'rackings.id_pallet_production')
                                            ->join('plug_sample_details', 'plug_sample_details.id', 'authority_product_details.id_plug_sample_detail')
                                            ->where('plug_sample_details.label_sample_barcode', $barcode)
                                            ->update([
                                                'authority_product_details.status' => 1,
                                                'authority_product_details.updated_by' => Auth::user()->id,
                                                'authority_product_details.updated_at' => Carbon::now(),
                                            ]);
                                        if ($updateDetailSample) {
                                            DB::table('histories')->insert($historyAddDetailShipmentFromAuthorityProduct);

                                            return json_encode(['code' => 1, 'message' => 'Input Scan Shipment dari OKKPD '.$getDataAuthorityProductDetail->pallet_code.' - '.$getDataAuthorityProductDetail->label_sample.' berhasil!']);
                                        } else {
                                            return json_encode(['code' => 0, 'message' => 'Input Scan OKKPD gagal disimpan!']);
                                        }
                                    } else {
                                        return json_encode(['code' => 0, 'message' => 'Input Scan Shipment gagal disimpan!']);
                                    }
                                }
                            }
                        } elseif (($labelShipment7 && ($getDataRackingDetail && $getDataRackingDetail->label_sample_shipment == $labelShipment7)) || ($getDataAuthorityProductDetail && $getDataAuthorityProductDetail->label_sample_shipment == $labelShipment7)) {
                            if ($countDataGoods7 >= $dataGoods7->total_product_7 || $countDataGoods7 == $dataGoods7->total_product_7) {
                                return json_encode(['code' => 0, 'message' => 'Data '.$labelShipment7.' melebihi kapasitas produk! Batas: '.$dataGoods7->total_product_7]);
                            } else {
                                if ($dataGoods7 && $countDataGoods7 <= $dataGoods7->total_product_7 && $getDataRackingDetail && $getDataRackingDetail->label_sample_shipment == $labelShipment7) {
                                    if ($getDataRackingDetail->id_rapid_test == null || $getDataRackingDetail->id_rapid_test_detail == null) {
                                        $addDetailShipment = DB::table('shipment_details')->insertGetId($addDetailShipmentWithoutRapidTestFromRacking);
                                    } else {
                                        $addDetailShipment = DB::table('shipment_details')->insertGetId($addDetailShipmentWithRapidTestFromRacking);
                                    }
                                    if ($addDetailShipment) {
                                        $updateDetailSample = DB::table('racking_details')
                                            ->join('rackings', 'rackings.id', 'racking_details.id_racking')
                                            ->join('pallet_productions', 'pallet_productions.id', 'rackings.id_pallet_production')
                                            ->join('plug_sample_details', 'plug_sample_details.id', 'racking_details.id_plug_sample_detail')
                                            ->where('plug_sample_details.label_sample_barcode', $barcode)
                                            ->whereNot('racking_details.status', 1)
                                            ->update([
                                                'racking_details.status' => 2,
                                                'racking_details.updated_by' => Auth::user()->id,
                                                'racking_details.updated_at' => Carbon::now(),
                                            ]);
                                        if ($updateDetailSample) {
                                            DB::table('histories')->insert($historyAddDetailShipmentFromRacking);

                                            return json_encode(['code' => 1, 'message' => 'Input Scan Shipment dari Racking '.$getDataRackingDetail->pallet_code.' - '.$getDataRackingDetail->label_sample.' berhasil!']);
                                        } else {
                                            return json_encode(['code' => 0, 'message' => 'Input Scan Racking gagal disimpan!']);
                                        }
                                    } else {
                                        return json_encode(['code' => 0, 'message' => 'Input Scan Racking gagal disimpan!']);
                                    }
                                } elseif ($dataGoods7 && $countDataGoods7 <= $dataGoods7->total_product_7 && $getDataAuthorityProductDetail && $getDataAuthorityProductDetail->label_sample_shipment == $labelShipment7) {
                                    if ($getDataAuthorityProductDetail->id_rapid_test == null || $getDataAuthorityProductDetail->id_rapid_test_detail == null || $getDataAuthorityProductDetail->id_authority_product == null || $getDataAuthorityProductDetail->id == null) {
                                        $addDetailShipment = DB::table('shipment_details')->insertGetId($addDetailShipmentWithoutRapidTestFromAuthorityProduct);
                                    } else {
                                        $addDetailShipment = DB::table('shipment_details')->insertGetId($addDetailShipmentWithRapidTestFromAuthorityProduct);
                                    }
                                    if ($addDetailShipment) {
                                        $updateDetailSample = DB::table('authority_product_details')
                                            ->join('rackings', 'rackings.id', 'authority_product_details.id_racking')
                                            ->join('pallet_productions', 'pallet_productions.id', 'rackings.id_pallet_production')
                                            ->join('plug_sample_details', 'plug_sample_details.id', 'authority_product_details.id_plug_sample_detail')
                                            ->where('plug_sample_details.label_sample_barcode', $barcode)
                                            ->update([
                                                'authority_product_details.status' => 1,
                                                'authority_product_details.updated_by' => Auth::user()->id,
                                                'authority_product_details.updated_at' => Carbon::now(),
                                            ]);
                                        if ($updateDetailSample) {
                                            DB::table('histories')->insert($historyAddDetailShipmentFromAuthorityProduct);

                                            return json_encode(['code' => 1, 'message' => 'Input Scan Shipment dari OKKPD '.$getDataAuthorityProductDetail->pallet_code.' - '.$getDataAuthorityProductDetail->label_sample.' berhasil!']);
                                        } else {
                                            return json_encode(['code' => 0, 'message' => 'Input Scan OKKPD gagal disimpan!']);
                                        }
                                    } else {
                                        return json_encode(['code' => 0, 'message' => 'Input Scan Shipment gagal disimpan!']);
                                    }
                                }
                            }
                        } elseif (($labelShipment8 && ($getDataRackingDetail && $getDataRackingDetail->label_sample_shipment == $labelShipment8)) || ($getDataAuthorityProductDetail && $getDataAuthorityProductDetail->label_sample_shipment == $labelShipment8)) {
                            if ($countDataGoods8 >= $dataGoods8->total_product_8 || $countDataGoods8 == $dataGoods8->total_product_8) {
                                return json_encode(['code' => 0, 'message' => 'Data '.$labelShipment8.' melebihi kapasitas produk! Batas: '.$dataGoods8->total_product_8]);
                            } else {
                                if ($dataGoods8 && $countDataGoods8 <= $dataGoods8->total_product_8 && $getDataRackingDetail && $getDataRackingDetail->label_sample_shipment == $labelShipment8) {
                                    if ($getDataRackingDetail->id_rapid_test == null || $getDataRackingDetail->id_rapid_test_detail == null) {
                                        $addDetailShipment = DB::table('shipment_details')->insertGetId($addDetailShipmentWithoutRapidTestFromRacking);
                                    } else {
                                        $addDetailShipment = DB::table('shipment_details')->insertGetId($addDetailShipmentWithRapidTestFromRacking);
                                    }
                                    if ($addDetailShipment) {
                                        $updateDetailSample = DB::table('racking_details')
                                            ->join('rackings', 'rackings.id', 'racking_details.id_racking')
                                            ->join('pallet_productions', 'pallet_productions.id', 'rackings.id_pallet_production')
                                            ->join('plug_sample_details', 'plug_sample_details.id', 'racking_details.id_plug_sample_detail')
                                            ->where('plug_sample_details.label_sample_barcode', $barcode)
                                            ->whereNot('racking_details.status', 1)
                                            ->update([
                                                'racking_details.status' => 2,
                                                'racking_details.updated_by' => Auth::user()->id,
                                                'racking_details.updated_at' => Carbon::now(),
                                            ]);
                                        if ($updateDetailSample) {
                                            DB::table('histories')->insert($historyAddDetailShipmentFromRacking);

                                            return json_encode(['code' => 1, 'message' => 'Input Scan Shipment dari Racking '.$getDataRackingDetail->pallet_code.' - '.$getDataRackingDetail->label_sample.' berhasil!']);
                                        } else {
                                            return json_encode(['code' => 0, 'message' => 'Input Scan Racking gagal disimpan!']);
                                        }
                                    } else {
                                        return json_encode(['code' => 0, 'message' => 'Input Scan Racking gagal disimpan!']);
                                    }
                                } elseif ($dataGoods8 && $countDataGoods8 <= $dataGoods8->total_product_8 && $getDataAuthorityProductDetail && $getDataAuthorityProductDetail->label_sample_shipment == $labelShipment8) {
                                    if ($getDataAuthorityProductDetail->id_rapid_test == null || $getDataAuthorityProductDetail->id_rapid_test_detail == null || $getDataAuthorityProductDetail->id_authority_product == null || $getDataAuthorityProductDetail->id == null) {
                                        $addDetailShipment = DB::table('shipment_details')->insertGetId($addDetailShipmentWithoutRapidTestFromAuthorityProduct);
                                    } else {
                                        $addDetailShipment = DB::table('shipment_details')->insertGetId($addDetailShipmentWithRapidTestFromAuthorityProduct);
                                    }
                                    if ($addDetailShipment) {
                                        $updateDetailSample = DB::table('authority_product_details')
                                            ->join('rackings', 'rackings.id', 'authority_product_details.id_racking')
                                            ->join('pallet_productions', 'pallet_productions.id', 'rackings.id_pallet_production')
                                            ->join('plug_sample_details', 'plug_sample_details.id', 'authority_product_details.id_plug_sample_detail')
                                            ->where('plug_sample_details.label_sample_barcode', $barcode)
                                            ->update([
                                                'authority_product_details.status' => 1,
                                                'authority_product_details.updated_by' => Auth::user()->id,
                                                'authority_product_details.updated_at' => Carbon::now(),
                                            ]);
                                        if ($updateDetailSample) {
                                            DB::table('histories')->insert($historyAddDetailShipmentFromAuthorityProduct);

                                            return json_encode(['code' => 1, 'message' => 'Input Scan Shipment dari OKKPD '.$getDataAuthorityProductDetail->pallet_code.' - '.$getDataAuthorityProductDetail->label_sample.' berhasil!']);
                                        } else {
                                            return json_encode(['code' => 0, 'message' => 'Input Scan OKKPD gagal disimpan!']);
                                        }
                                    } else {
                                        return json_encode(['code' => 0, 'message' => 'Input Scan Shipment gagal disimpan!']);
                                    }
                                }
                            }
                        } elseif (($labelShipment9 && ($getDataRackingDetail && $getDataRackingDetail->label_sample_shipment == $labelShipment9)) || ($getDataAuthorityProductDetail && $getDataAuthorityProductDetail->label_sample_shipment == $labelShipment9)) {
                            if ($countDataGoods9 >= $dataGoods9->total_product_9 || $countDataGoods9 == $dataGoods9->total_product_9) {
                                return json_encode(['code' => 0, 'message' => 'Data '.$labelShipment9.' melebihi kapasitas produk! Batas: '.$dataGoods9->total_product_9]);
                            } else {
                                if ($dataGoods9 && $countDataGoods9 <= $dataGoods9->total_product_9 && $getDataRackingDetail && $getDataRackingDetail->label_sample_shipment == $labelShipment9) {
                                    if ($getDataRackingDetail->id_rapid_test == null || $getDataRackingDetail->id_rapid_test_detail == null) {
                                        $addDetailShipment = DB::table('shipment_details')->insertGetId($addDetailShipmentWithoutRapidTestFromRacking);
                                    } else {
                                        $addDetailShipment = DB::table('shipment_details')->insertGetId($addDetailShipmentWithRapidTestFromRacking);
                                    }
                                    if ($addDetailShipment) {
                                        $updateDetailSample = DB::table('racking_details')
                                            ->join('rackings', 'rackings.id', 'racking_details.id_racking')
                                            ->join('pallet_productions', 'pallet_productions.id', 'rackings.id_pallet_production')
                                            ->join('plug_sample_details', 'plug_sample_details.id', 'racking_details.id_plug_sample_detail')
                                            ->where('plug_sample_details.label_sample_barcode', $barcode)
                                            ->whereNot('racking_details.status', 1)
                                            ->update([
                                                'racking_details.status' => 2,
                                                'racking_details.updated_by' => Auth::user()->id,
                                                'racking_details.updated_at' => Carbon::now(),
                                            ]);
                                        if ($updateDetailSample) {
                                            DB::table('histories')->insert($historyAddDetailShipmentFromRacking);

                                            return json_encode(['code' => 1, 'message' => 'Input Scan Shipment dari Racking '.$getDataRackingDetail->pallet_code.' - '.$getDataRackingDetail->label_sample.' berhasil!']);
                                        } else {
                                            return json_encode(['code' => 0, 'message' => 'Input Scan Racking gagal disimpan!']);
                                        }
                                    } else {
                                        return json_encode(['code' => 0, 'message' => 'Input Scan Racking gagal disimpan!']);
                                    }
                                } elseif ($dataGoods9 && $countDataGoods9 <= $dataGoods9->total_product_9 && $getDataAuthorityProductDetail && $getDataAuthorityProductDetail->label_sample_shipment == $labelShipment9) {
                                    if ($getDataAuthorityProductDetail->id_rapid_test == null || $getDataAuthorityProductDetail->id_rapid_test_detail == null || $getDataAuthorityProductDetail->id_authority_product == null || $getDataAuthorityProductDetail->id == null) {
                                        $addDetailShipment = DB::table('shipment_details')->insertGetId($addDetailShipmentWithoutRapidTestFromAuthorityProduct);
                                    } else {
                                        $addDetailShipment = DB::table('shipment_details')->insertGetId($addDetailShipmentWithRapidTestFromAuthorityProduct);
                                    }
                                    if ($addDetailShipment) {
                                        $updateDetailSample = DB::table('authority_product_details')
                                            ->join('rackings', 'rackings.id', 'authority_product_details.id_racking')
                                            ->join('pallet_productions', 'pallet_productions.id', 'rackings.id_pallet_production')
                                            ->join('plug_sample_details', 'plug_sample_details.id', 'authority_product_details.id_plug_sample_detail')
                                            ->where('plug_sample_details.label_sample_barcode', $barcode)
                                            ->update([
                                                'authority_product_details.status' => 1,
                                                'authority_product_details.updated_by' => Auth::user()->id,
                                                'authority_product_details.updated_at' => Carbon::now(),
                                            ]);
                                        if ($updateDetailSample) {
                                            DB::table('histories')->insert($historyAddDetailShipmentFromAuthorityProduct);

                                            return json_encode(['code' => 1, 'message' => 'Input Scan Shipment dari OKKPD '.$getDataAuthorityProductDetail->pallet_code.' - '.$getDataAuthorityProductDetail->label_sample.' berhasil!']);
                                        } else {
                                            return json_encode(['code' => 0, 'message' => 'Input Scan OKKPD gagal disimpan!']);
                                        }
                                    } else {
                                        return json_encode(['code' => 0, 'message' => 'Input Scan Shipment gagal disimpan!']);
                                    }
                                }
                            }
                        } elseif (($labelShipment10 && ($getDataRackingDetail && $getDataRackingDetail->label_sample_shipment == $labelShipment10)) || ($getDataAuthorityProductDetail && $getDataAuthorityProductDetail->label_sample_shipment == $labelShipment10)) {
                            if ($countDataGoods10 >= $dataGoods10->total_product_10 || $countDataGoods10 == $dataGoods10->total_product_10) {
                                return json_encode(['code' => 0, 'message' => 'Data '.$labelShipment10.' melebihi kapasitas produk! Batas: '.$dataGoods10->total_product_10]);
                            } else {
                                if ($dataGoods10 && $countDataGoods10 <= $dataGoods10->total_product_10 && $getDataRackingDetail && $getDataRackingDetail->label_sample_shipment == $labelShipment10) {
                                    if ($getDataRackingDetail->id_rapid_test == null || $getDataRackingDetail->id_rapid_test_detail == null) {
                                        $addDetailShipment = DB::table('shipment_details')->insertGetId($addDetailShipmentWithoutRapidTestFromRacking);
                                    } else {
                                        $addDetailShipment = DB::table('shipment_details')->insertGetId($addDetailShipmentWithRapidTestFromRacking);
                                    }
                                    if ($addDetailShipment) {
                                        $updateDetailSample = DB::table('racking_details')
                                            ->join('rackings', 'rackings.id', 'racking_details.id_racking')
                                            ->join('pallet_productions', 'pallet_productions.id', 'rackings.id_pallet_production')
                                            ->join('plug_sample_details', 'plug_sample_details.id', 'racking_details.id_plug_sample_detail')
                                            ->where('plug_sample_details.label_sample_barcode', $barcode)
                                            ->whereNot('racking_details.status', 1)
                                            ->update([
                                                'racking_details.status' => 2,
                                                'racking_details.updated_by' => Auth::user()->id,
                                                'racking_details.updated_at' => Carbon::now(),
                                            ]);
                                        if ($updateDetailSample) {
                                            DB::table('histories')->insert($historyAddDetailShipmentFromRacking);

                                            return json_encode(['code' => 1, 'message' => 'Input Scan Shipment dari Racking '.$getDataRackingDetail->pallet_code.' - '.$getDataRackingDetail->label_sample.' berhasil!']);
                                        } else {
                                            return json_encode(['code' => 0, 'message' => 'Input Scan Racking gagal disimpan!']);
                                        }
                                    } else {
                                        return json_encode(['code' => 0, 'message' => 'Input Scan Racking gagal disimpan!']);
                                    }
                                } elseif ($dataGoods10 && $countDataGoods10 <= $dataGoods10->total_product_10 && $getDataAuthorityProductDetail && $getDataAuthorityProductDetail->label_sample_shipment == $labelShipment10) {
                                    if ($getDataAuthorityProductDetail->id_rapid_test == null || $getDataAuthorityProductDetail->id_rapid_test_detail == null || $getDataAuthorityProductDetail->id_authority_product == null || $getDataAuthorityProductDetail->id == null) {
                                        $addDetailShipment = DB::table('shipment_details')->insertGetId($addDetailShipmentWithoutRapidTestFromAuthorityProduct);
                                    } else {
                                        $addDetailShipment = DB::table('shipment_details')->insertGetId($addDetailShipmentWithRapidTestFromAuthorityProduct);
                                    }
                                    if ($addDetailShipment) {
                                        $updateDetailSample = DB::table('authority_product_details')
                                            ->join('rackings', 'rackings.id', 'authority_product_details.id_racking')
                                            ->join('pallet_productions', 'pallet_productions.id', 'rackings.id_pallet_production')
                                            ->join('plug_sample_details', 'plug_sample_details.id', 'authority_product_details.id_plug_sample_detail')
                                            ->where('plug_sample_details.label_sample_barcode', $barcode)
                                            ->update([
                                                'authority_product_details.status' => 1,
                                                'authority_product_details.updated_by' => Auth::user()->id,
                                                'authority_product_details.updated_at' => Carbon::now(),
                                            ]);
                                        if ($updateDetailSample) {
                                            DB::table('histories')->insert($historyAddDetailShipmentFromAuthorityProduct);

                                            return json_encode(['code' => 1, 'message' => 'Input Scan Shipment dari OKKPD '.$getDataAuthorityProductDetail->pallet_code.' - '.$getDataAuthorityProductDetail->label_sample.' berhasil!']);
                                        } else {
                                            return json_encode(['code' => 0, 'message' => 'Input Scan OKKPD gagal disimpan!']);
                                        }
                                    } else {
                                        return json_encode(['code' => 0, 'message' => 'Input Scan Shipment gagal disimpan!']);
                                    }
                                }
                            }
                        } else {
                            return json_encode(['code' => 0, 'message' => 'Input Scan Tidak Sesuai Daftar Produk!']);
                        }
                    }
                } else {
                    return json_encode(['code' => 0, 'message' => 'Input Scan Shipment tidak boleh kosong!']);
                }
            } else {
                return redirect()
                    ->back()
                    ->with('danger', 'Akses tidak diijinkan!');
            }
        } elseif ($this->role() == 'redirect') {
            return redirect()
                ->route('dashboard')
                ->with('warning', 'Anda tidak diperbolehkan masuk ke Shipment!');
        } else {
            Auth::Logout();

            return redirect()
                ->route('auth-login')
                ->with('info', 'Akun Anda tidak diperbolehkan masuk kedalam sistem.');
        }
    }

    public function destroy_detail_shipment(Request $request, $id)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $pid = $request['pid'];
                if ($pid != null) {
                    $getDataAuthorityProduct = DB::table('shipment_details')
                        ->join('rackings', 'rackings.id', 'shipment_details.id_racking')
                        ->join('racking_details', 'racking_details.id', 'shipment_details.id_racking_detail')
                        ->join('pallet_productions', 'pallet_productions.id', 'rackings.id_pallet_production')
                        ->where('shipment_details.id_shipment', $id)
                        ->whereNotNull('shipment_details.id_authority_product')
                        ->where('pallet_productions.id', $pid)
                        ->where('rackings.id_pallet_production', $pid)
                        ->where('racking_details.id_pallet_production', $pid)
                        ->select('shipment_details.id_authority_product')
                        ->groupBy('shipment_details.id_authority_product')
                        ->get();
                    $getDataRacking = DB::table('shipment_details')
                        ->join('rackings', 'rackings.id', 'shipment_details.id_racking')
                        ->join('racking_details', 'racking_details.id', 'shipment_details.id_racking_detail')
                        ->join('pallet_productions', 'pallet_productions.id', 'rackings.id_pallet_production')
                        ->where('shipment_details.id_shipment', $id)
                        ->whereNotNull('shipment_details.id_racking')
                        ->where('pallet_productions.id', $pid)
                        ->where('rackings.id_pallet_production', $pid)
                        ->where('racking_details.id_pallet_production', $pid)
                        ->select('shipment_details.id_racking')
                        ->groupBy('shipment_details.id_racking')
                        ->get();
                    if ($getDataAuthorityProduct) {
                        foreach($getDataAuthorityProduct as $key => $getDataAuthorityProduct) {
                            $updateAuthorityProductInShipment = DB::table('authority_product_details')
                                ->join('rackings', 'rackings.id', 'authority_product_details.id_racking')
                                ->join('racking_details', 'racking_details.id', 'authority_product_details.id_racking_detail')
                                ->join('pallet_productions', 'pallet_productions.id', 'rackings.id_pallet_production')
                                ->where('pallet_productions.id', $pid)
                                ->where('rackings.id_pallet_production', $pid)
                                ->where('racking_details.id_pallet_production', $pid)
                                ->where('authority_product_details.status_sack', 1)
                                ->where('authority_product_details.status', 1)
                                ->where('authority_product_details.id_authority_product', $getDataAuthorityProduct->id_authority_product)
                                ->update([
                                    'authority_product_details.status' => 0,
                                    'authority_product_details.updated_by' => Auth::user()->id,
                                    'authority_product_details.updated_at' => Carbon::now(),
                                ]);
                        }
                    }
                    if ($getDataRacking) {
                        foreach($getDataRacking as $key => $getDataRacking) {
                            $updateRackingInShipment = DB::table('racking_details')
                                ->join('rackings', 'rackings.id', 'racking_details.id_racking')
                                ->join('pallet_productions', 'pallet_productions.id', 'rackings.id_pallet_production')
                                ->where('pallet_productions.id', $pid)
                                ->where('rackings.id_pallet_production', $pid)
                                ->where('racking_details.id_pallet_production', $pid)
                                ->where('racking_details.status', 2)
                                ->where('racking_details.id_racking', $getDataRacking->id_racking)
                                ->update([
                                    'racking_details.status' => 0,
                                    'racking_details.updated_by' => Auth::user()->id,
                                    'racking_details.updated_at' => Carbon::now(),
                                ]);
                        }
                    }
                    $getPalletCode = DB::table('pallet_productions')
                        ->where('id', $pid)
                        ->select('*')
                        ->first();
                    if ($updateAuthorityProductInShipment || $updateRackingInShipment) {
                        DB::table('histories')->insert([
                            'name_history' => 'Delete Detail Shipment',
                            'content_history' => 'Hapus Detail Shipment Berhasil - '.$getPalletCode->pallet_code,
                            'alert_history' => 'danger',
                            'action_history' => 'trash',
                            'status' => 1,
                            'created_by' => Auth::user()->id,
                            'created_at' => Carbon::now(),
                            'updated_by' => Auth::user()->id,
                            'updated_at' => Carbon::now(),
                        ]);
                        $deleteDataDetailRacking = DB::table('shipment_details')
                            ->join('rackings', 'rackings.id', 'shipment_details.id_racking')
                            ->join('pallet_productions', 'pallet_productions.id', 'rackings.id_pallet_production')
                            ->where('pallet_productions.id', $pid)
                            ->where('rackings.id_pallet_production', $pid)
                            ->where('shipment_details.id_shipment', $id)
                            ->delete();

                        return json_encode(['code' => 1, 'message' => 'Hapus Shipment Berhasil!']);
                    }
                } else {
                    return json_encode(['code' => 0, 'message' => 'Hapus Shipment Gagal!']);
                }
            } else {
                return redirect()
                    ->back()
                    ->with('danger', 'Akses tidak diijinkan!');
            }
        } elseif ($this->role() == 'redirect') {
            return redirect()
                ->route('dashboard')
                ->with('warning', 'Anda tidak diperbolehkan masuk ke Shipment!');
        } else {
            Auth::Logout();

            return redirect()
                ->route('auth-login')
                ->with('info', 'Akun Anda tidak diperbolehkan masuk kedalam sistem.');
        }
    }

    public function finish_detail_shipment(Request $request, $id)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $getDataShipment = DB::table('shipments')
                    ->where('id', $id)
                    ->select('*')
                    ->first();
                $updateDataShipment = DB::table('shipments')
                    ->where('id', $id)
                    ->update([
                        'status' => 1,
                        'updated_by' => Auth::user()->id,
                        'updated_at' => Carbon::now(),
                    ]);
                if ($updateDataShipment) {
                    DB::table('histories')->insert([
                        'name_history' => 'Finish Shipment',
                        'content_history' => 'Finish Shipment Berhasil - '.$getDataShipment->date_shipment.' - '.$getDataShipment->reference_number.' - '.$getDataShipment->passport_number,
                        'alert_history' => 'success',
                        'action_history' => 'check',
                        'status' => 1,
                        'created_by' => Auth::user()->id,
                        'created_at' => Carbon::now(),
                        'updated_by' => Auth::user()->id,
                        'updated_at' => Carbon::now(),
                    ]);
                }

                return json_encode(['code' => 1, 'message' => 'Finish Shipment berhasil!']);
            } else {
                return redirect()
                    ->back()
                    ->with('danger', 'Akses tidak diijinkan!');
            }
        } elseif ($this->role() == 'redirect') {
            return redirect()
                ->route('dashboard')
                ->with('warning', 'Anda tidak diperbolehkan masuk ke Shipment!');
        } else {
            Auth::Logout();

            return redirect()
                ->route('auth-login')
                ->with('info', 'Akun Anda tidak diperbolehkan masuk kedalam sistem.');
        }
    }
}
