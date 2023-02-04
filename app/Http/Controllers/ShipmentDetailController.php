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
}
