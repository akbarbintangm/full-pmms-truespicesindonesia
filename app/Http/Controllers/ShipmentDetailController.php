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

class ShipmentDetailController extends Controller
{
    public function index(Request $request, $id)
    {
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
    }

    public function all_detail_shipment(Request $request, $id)
    {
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
                ->rawColumns([/* 'check', */ 'pallet', 'label', 'weight', 'status', 'reset'])
                ->escapeColumns([])
                ->make();
        } else {
            return redirect()
                ->back()
                ->with('danger', 'Akses tidak diijinkan!');
        }
    }

    public function add_detail_shipment(Request $request, $id)
    {
        if ($request->ajax()) {
            $dataShipmentGoods = [];
            $dataShipmentGoods = array_fill_keys(array_keys($dataShipmentGoods), 0);
            $barcode = Str::upper(Str::squish($request['barcode']));
            if ($barcode != null || !$barcode || $barcode != '') {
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
                    ->where('authority_product_details.status_sack',1)
                    ->where('authority_product_details.status', 1)
                    ->select('authority_product_details.*')
                    ->first();
                $getLabelDataSampleDetail = DB::table('plug_sample_details')
                    ->where('label_sample_barcode', $barcode)
                    ->select('*')
                    ->first();
                if (!$getLabelDataSampleDetail) {
                    return json_encode(['code' => 0, 'message' => 'Input Scan Barcode pada Sample tidak ditemukan!']);
                } elseif ($getActiveRackingDetail || $getActiveAuthorityProductDetail) {
                    return json_encode(['code' => 0, 'message' => 'Input Scan Barcode pada Shipment Sudah ada!']);
                } elseif ($getLabelDataSampleDetail || !$getActiveRackingDetail || !$getActiveAuthorityProductDetail) {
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
                        $countDataGoods1 = DB::table('shipment_details')
                            ->join('plug_sample_details', 'plug_sample_details.id', 'shipment_details.id_plug_sample_detail')
                            ->select('shipment_details.*')
                            ->where('shipment_details.id_shipment', $id)
                            ->where('plug_sample_details.label_sample', 'LIKE', "%$getNameLabelGoods1[0].$getNameLabelGoods1[1]%")
                            ->count();
                    } elseif ($dataGoods2) {
                        $replaceLabel2 = str_replace(['/'], '.', $dataGoods2->label_ultraviolet);
                        $getNameLabelGoods2 = explode('.', $replaceLabel2);
                        $countDataGoods2 = DB::table('shipment_details')
                            ->join('plug_sample_details', 'plug_sample_details.id', 'shipment_details.id_plug_sample_detail')
                            ->select('shipment_details.*')
                            ->where('shipment_details.id_shipment', $id)
                            ->where('plug_sample_details.label_sample', 'LIKE', "%$getNameLabelGoods2[0].$getNameLabelGoods2[2]%")
                            ->count();
                    } elseif ($dataGoods3) {
                        $replaceLabel3 = str_replace(['/'], '.', $dataGoods3->label_ultraviolet);
                        $getNameLabelGoods3 = explode('.', $replaceLabel3);
                        $countDataGoods3 = DB::table('shipment_details')
                            ->join('plug_sample_details', 'plug_sample_details.id', 'shipment_details.id_plug_sample_detail')
                            ->select('shipment_details.*')
                            ->where('shipment_details.id_shipment', $id)
                            ->where('plug_sample_details.label_sample', 'LIKE', "%$getNameLabelGoods3[0].$getNameLabelGoods3[3]%")
                            ->count();
                    } elseif ($dataGoods4) {
                        $replaceLabel4 = str_replace(['/'], '.', $dataGoods4->label_ultraviolet);
                        $getNameLabelGoods4 = explode('.', $replaceLabel4);
                        $countDataGoods4 = DB::table('shipment_details')
                            ->join('plug_sample_details', 'plug_sample_details.id', 'shipment_details.id_plug_sample_detail')
                            ->select('shipment_details.*')
                            ->where('shipment_details.id_shipment', $id)
                            ->where('plug_sample_details.label_sample', 'LIKE', "%$getNameLabelGoods4[0].$getNameLabelGoods4[4]%")
                            ->count();
                    } elseif ($dataGoods5) {
                        $replaceLabel5 = str_replace(['/'], '.', $dataGoods5->label_ultraviolet);
                        $getNameLabelGoods5 = explode('.', $replaceLabel5);
                        $countDataGoods5 = DB::table('shipment_details')
                            ->join('plug_sample_details', 'plug_sample_details.id', 'shipment_details.id_plug_sample_detail')
                            ->select('shipment_details.*')
                            ->where('shipment_details.id_shipment', $id)
                            ->where('plug_sample_details.label_sample', 'LIKE', "%$getNameLabelGoods5[0].$getNameLabelGoods5[5]%")
                            ->count();
                    } elseif ($dataGoods6) {
                        $replaceLabel6 = str_replace(['/'], '.', $dataGoods6->label_ultraviolet);
                        $getNameLabelGoods6 = explode('.', $replaceLabel6);
                        $countDataGoods6 = DB::table('shipment_details')
                            ->join('plug_sample_details', 'plug_sample_details.id', 'shipment_details.id_plug_sample_detail')
                            ->select('shipment_details.*')
                            ->where('shipment_details.id_shipment', $id)
                            ->where('plug_sample_details.label_sample', 'LIKE', "%$getNameLabelGoods6[0].$getNameLabelGoods6[6]%")
                            ->count();
                    } elseif ($dataGoods7) {
                        $replaceLabel7 = str_replace(['/'], '.', $dataGoods7->label_ultraviolet);
                        $getNameLabelGoods7 = explode('.', $replaceLabel7);
                        $countDataGoods7 = DB::table('shipment_details')
                            ->join('plug_sample_details', 'plug_sample_details.id', 'shipment_details.id_plug_sample_detail')
                            ->select('shipment_details.*')
                            ->where('shipment_details.id_shipment', $id)
                            ->where('plug_sample_details.label_sample', 'LIKE', "%$getNameLabelGoods7[0].$getNameLabelGoods7[7]%")
                            ->count();
                    } elseif ($dataGoods8) {
                        $replaceLabel8 = str_replace(['/'], '.', $dataGoods8->label_ultraviolet);
                        $getNameLabelGoods8 = explode('.', $replaceLabel8);
                        $countDataGoods8 = DB::table('shipment_details')
                            ->join('plug_sample_details', 'plug_sample_details.id', 'shipment_details.id_plug_sample_detail')
                            ->select('shipment_details.*')
                            ->where('shipment_details.id_shipment', $id)
                            ->where('plug_sample_details.label_sample', 'LIKE', "%$getNameLabelGoods8[0].$getNameLabelGoods8[8]%")
                            ->count();
                    } elseif ($dataGoods9) {
                        $replaceLabel9 = str_replace(['/'], '.', $dataGoods9->label_ultraviolet);
                        $getNameLabelGoods9 = explode('.', $replaceLabel9);
                        $countDataGoods9 = DB::table('shipment_details')
                            ->join('plug_sample_details', 'plug_sample_details.id', 'shipment_details.id_plug_sample_detail')
                            ->select('shipment_details.*')
                            ->where('shipment_details.id_shipment', $id)
                            ->where('plug_sample_details.label_sample', 'LIKE', "%$getNameLabelGoods9[0].$getNameLabelGoods9[9]%")
                            ->count();
                    } elseif ($dataGoods10) {
                        $replaceLabel10 = str_replace(['/'], '.', $dataGoods10->label_ultraviolet);
                        $getNameLabelGoods10 = explode('.', $replaceLabel10);
                        $countDataGoods10 = DB::table('shipment_details')
                            ->join('plug_sample_details', 'plug_sample_details.id', 'shipment_details.id_plug_sample_detail')
                            ->select('shipment_details.*')
                            ->where('shipment_details.id_shipment', $id)
                            ->where('plug_sample_details.label_sample', 'LIKE', "%$getNameLabelGoods10[0].$getNameLabelGoods10[10]%")
                            ->count();
                    } else {
                        return json_encode(['code' => 0, 'message' => 'Input Scan Tidak Sesuai Daftar Produk!']);
                    }
                    if ($countDataGoods1 <= $dataGoods1->total_product_1 || $countDataGoods2 <= $dataGoods2->total_product_2 || $countDataGoods3 <= $dataGoods3->total_product_3 || $countDataGoods4 <= $dataGoods4->total_product_4 || $countDataGoods5 <= $dataGoods5->total_product_5 || $countDataGoods6 <= $dataGoods6->total_product_6 || $countDataGoods7 <= $dataGoods7->total_product_7 || $countDataGoods8 <= $dataGoods8->total_product_8 || $countDataGoods9 <= $dataGoods9->total_product_9 || $countDataGoods10 <= $dataGoods10->total_product_10) {
                        $getDataRackingDetail = DB::table('racking_details')
                            ->join('rackings', 'rackings.id', 'racking_details.id_racking')
                            ->join('pallet_productions', 'pallet_productions.id', 'rackings.id_pallet_production')
                            ->join('plug_sample_details', 'plug_sample_details.id', 'racking_details.id_plug_sample_detail')
                            ->where('plug_sample_details.label_sample_barcode', $barcode)
                            ->where('racking_details.status', 0)
                            ->whereNotIn('racking_details.status', [1, 2])
                            ->select('racking_details.*', 'plug_sample_details.label_sample', 'pallet_productions.pallet_code')
                            ->first();
                        $getDataAuthorityProductDetail = DB::table('authority_product_details')
                            ->join('rackings', 'rackings.id', 'authority_product_details.id_racking')
                            ->join('pallet_productions', 'pallet_productions.id', 'rackings.id_pallet_production')
                            ->join('plug_sample_details', 'plug_sample_details.id', 'authority_product_details.id_plug_sample_detail')
                            ->where('plug_sample_details.label_sample_barcode', $barcode)
                            ->where('authority_product_details.status', 0)
                            ->whereNot('authority_product_details.status', 1)
                            ->select('authority_product_details.*', 'plug_sample_details.label_sample', 'pallet_productions.pallet_code')
                            ->first();
                        if ($getDataRackingDetail) {
                            if ($getDataRackingDetail->id_rapid_test == null || $getDataRackingDetail->id_rapid_test_detail == null) {
                                $addDetailShipment = DB::table('shipment_details')->insertGetId([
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
                                ]);
                            } else {
                                $addDetailShipment = DB::table('shipment_details')->insertGetId([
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
                                ]);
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
                                    DB::table('histories')->insert([
                                        'name_history' => 'Add Detail Shipment from Racking',
                                        'content_history' => 'Tambah Detail Shipment dari Racking Berhasil - ' . $getDataRackingDetail->pallet_code . ' - ' . $getDataRackingDetail->label_sample,
                                        'alert_history' => 'success',
                                        'action_history' => 'plus',
                                        'status' => 1,
                                        'created_by' => Auth::user()->id,
                                        'created_at' => Carbon::now(),
                                        'updated_by' => Auth::user()->id,
                                        'updated_at' => Carbon::now(),
                                    ]);
                                    return json_encode(['code' => 1, 'message' => 'Input Scan Shipment dari Racking ' . $getDataRackingDetail->pallet_code . ' - ' . $getDataRackingDetail->label_sample . ' berhasil!']);
                                } else {
                                    return json_encode(['code' => 0, 'message' => 'Input Scan Racking gagal disimpan!']);
                                }
                            } else {
                                return json_encode(['code' => 0, 'message' => 'Input Scan Racking gagal disimpan!']);
                            }
                        } elseif ($getDataAuthorityProductDetail) {
                            if ($getDataAuthorityProductDetail->id_rapid_test == null || $getDataAuthorityProductDetail->id_rapid_test_detail == null || $getDataAuthorityProductDetail->id_authority_product == null || $getDataAuthorityProductDetail->id == null) {
                                $addDetailShipment = DB::table('shipment_details')->insertGetId([
                                    'id_shipment' => $getDataShipment->id,
                                    'id_authority_product' => null,
                                    'id_authority_product_detail' => null,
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
                                ]);
                            } else {
                                $addDetailShipment = DB::table('shipment_details')->insertGetId([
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
                                ]);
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
                                    DB::table('histories')->insert([
                                        'name_history' => 'Add Detail Shipment from Authority Product',
                                        'content_history' => 'Tambah Detail Shipment dari OKKPD Berhasil - ' . $getDataAuthorityProductDetail->pallet_code . ' - ' . $getDataAuthorityProductDetail->label_sample,
                                        'alert_history' => 'success',
                                        'action_history' => 'plus',
                                        'status' => 1,
                                        'created_by' => Auth::user()->id,
                                        'created_at' => Carbon::now(),
                                        'updated_by' => Auth::user()->id,
                                        'updated_at' => Carbon::now(),
                                    ]);
                                    return json_encode(['code' => 1, 'message' => 'Input Scan Shipment dari OKKPD ' . $getDataAuthorityProductDetail->pallet_code . ' - ' . $getDataAuthorityProductDetail->label_sample . ' berhasil!']);
                                } else {
                                    return json_encode(['code' => 0, 'message' => 'Input Scan OKKPD gagal disimpan!']);
                                }
                            } else {
                                return json_encode(['code' => 0, 'message' => 'Input Scan Shipment gagal disimpan!']);
                            }
                        } else {
                            return json_encode(['code' => 0, 'message' => 'Sampel tidak ditemukan!']);
                        }
                    } elseif ($countDataGoods1 == $dataGoods1->total_product_1 || $countDataGoods2 == $dataGoods2->total_product_2 || $countDataGoods3 == $dataGoods3->total_product_3 || $countDataGoods4 == $dataGoods4->total_product_4 || $countDataGoods5 == $dataGoods5->total_product_5 || $countDataGoods6 == $dataGoods6->total_product_6 || $countDataGoods7 == $dataGoods7->total_product_7 || $countDataGoods8 == $dataGoods8->total_product_8 || $countDataGoods9 == $dataGoods9->total_product_9 || $countDataGoods10 == $dataGoods10->total_product_10) {
                        return json_encode(['code' => 0, 'message' => 'Data melebihi kapasitas produk!']);
                    } elseif ($countDataGoods1 >= $dataGoods1->total_product_1 || $countDataGoods2 >= $dataGoods2->total_product_2 || $countDataGoods3 >= $dataGoods3->total_product_3 || $countDataGoods4 >= $dataGoods4->total_product_4 || $countDataGoods5 >= $dataGoods5->total_product_5 || $countDataGoods6 >= $dataGoods6->total_product_6 || $countDataGoods7 >= $dataGoods7->total_product_7 || $countDataGoods8 >= $dataGoods8->total_product_8 || $countDataGoods9 >= $dataGoods9->total_product_9 || $countDataGoods10 >= $dataGoods10->total_product_10) {
                        return json_encode(['code' => 0, 'message' => 'Data melebihi kapasitas produk!']);
                    } else {
                        return json_encode(['code' => 0, 'message' => 'Data melebihi kapasitas produk!']);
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
    }

    public function destroy_detail_shipment(Request $request, $id)
    {
        if ($request->ajax()) {
            $pid = $request['pid'];
            if ($pid != null) {
                $updateAuthorityProductInShipment = DB::table('authority_product_details')
                    ->join('rackings', 'rackings.id', 'authority_product_details.id_racking')
                    ->join('racking_details', 'racking_details.id', 'authority_product_details.id_racking_detail')
                    ->join('pallet_productions', 'pallet_productions.id', 'rackings.id_pallet_production')
                    ->where('pallet_productions.id', $pid)
                    ->where('rackings.id_pallet_production', $pid)
                    ->where('racking_details.id_pallet_production', $pid)
                    ->where('authority_product_details.status_sack',1)
                    ->where('authority_product_details.status', 1)
                    ->update([
                        'authority_product_details.status' => 0,
                        'authority_product_details.updated_by' => Auth::user()->id,
                        'authority_product_details.updated_at' => Carbon::now(),
                    ]);
                $updateRackingInShipment = DB::table('racking_details')
                    ->join('rackings', 'rackings.id', 'racking_details.id_racking')
                    ->join('pallet_productions', 'pallet_productions.id', 'rackings.id_pallet_production')
                    ->where('pallet_productions.id', $pid)
                    ->where('rackings.id_pallet_production', $pid)
                    ->where('racking_details.id_pallet_production', $pid)
                    ->where('racking_details.status', 2)
                    ->update([
                        'racking_details.status' => 0,
                        'racking_details.updated_by' => Auth::user()->id,
                        'racking_details.updated_at' => Carbon::now(),
                    ]);
                $getPalletCode = DB::table('pallet_productions')
                    ->where('id', $pid)
                    ->select('*')
                    ->first();
                if ($updateAuthorityProductInShipment || $updateRackingInShipment) {
                    DB::table('histories')->insert([
                        'name_history' => 'Delete Detail Shipment',
                        'content_history' => 'Hapus Detail Shipment Berhasil - ' . $getPalletCode->pallet_code,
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
    }

    public function finish_detail_shipment(Request $request, $id)
    {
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
                    'content_history' => 'Finish Shipment Berhasil - ' . $getDataShipment->date_shipment . ' - ' . $getDataShipment->reference_number . ' - ' . $getDataShipment->passport_number,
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
    }
}
