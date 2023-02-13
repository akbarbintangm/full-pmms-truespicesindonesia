<?php

namespace App\Exports;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;
use Illuminate\Support\Arr;
use Illuminate\Support\Collection;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\WithDrawings;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\FromCollection;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class ShipmentsTemplateReports implements FromView, WithStyles, WithDrawings
{
    use Exportable;

    public function id(int $id)
    {
        $this->id = $id;
        return $this;
    }

    public function styles(Worksheet $sheet)
    {
        $sheet->getColumnDimension('A')->setWidth(13);
        // Table TTD
        foreach (range('B', 'F') as $column) {
            $sheet->getColumnDimension($column)->setAutoSize(true);
        }

        $count_label = DB::table('shipment_details')
            ->join('shipments', 'shipments.id', 'shipment_details.id_shipment')
            ->where('shipment_details.id_shipment', $this->id)
            ->count();

        // Rumus Excel Sesuai/Tidak Sesuai Packing List
        // =IF(D4="","",IF(G4="","",IF(ISNA(MATCH(E4,$G$4:$G$1503,0)),"TIDAK SESUAI PACKING LIST","SESUAI PACKING LIST")))

        // Rumus Duplikat
        // =IF(E4="","",IF(COUNTIF($E$4:$E$1501,E4)>1,"DUPLIKAT","OK"))
        for ($c = 16; $c <= $count_label + 15; $c++) {
            $sheet->setCellValue('F' . $c, '=IF(C' . $c . '="","",IF(D' . $c . '="","",IF(ISNA(MATCH(C' . $c . ',$D$16:$D$' . $count_label + 15 . ',0)),"TIDAK SESUAI PACKING LIST","SESUAI PACKING LIST")))');
            $sheet->setCellValue('E' . $c, '=IF(C' . $c . '="","",IF(COUNTIF($C$16:$C$' . $count_label + 15 . ',C' . $c . ')>1,"DUPLIKAT","OK"))');
        }
        // set judul sheet
        $dataAuthorityProduct = DB::table('shipments')
            ->select('shipments.*')
            ->where('shipments.id', $this->id)
            ->first();
        $sheet->setTitle('Shipment (' . $dataAuthorityProduct->passport_number . ')');
        $sheet->getStyle('A12:D12')->applyFromArray([
            'borders' => [
                'allBorders' => [
                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                    'color' => ['argb' => '000000'],
                ],
            ],
        ]);
        return $sheet;
    }

    public function drawings()
    {
        $drawing = new Drawing();
        $drawing->setName('Logo');
        $drawing->setDescription('TrueSpices Indonesia');
        $drawing->setPath(public_path('lib/images/logo-a.png'));
        $drawing->setHeight(70);
        $drawing->setCoordinates('A1');
        $drawing->setOffsetX(0.7);
        $drawing->setOffsetY(0.6);
        return $drawing;
    }

    public function view(): View
    {
        $getDataShipment = DB::table('shipments')
            ->where('id', $this->id)
            ->select('*')
            ->first();
        $dataShipmentGoods = [];
        $dataShipmentGoods = array_fill_keys(array_keys($dataShipmentGoods), 0);
        $dataGoods1 = DB::table('shipments')
            ->join('ultraviolets', 'ultraviolets.id', 'shipments.id_product_1')
            ->select('shipments.*', 'ultraviolets.label_ultraviolet')
            ->where('shipments.id', $this->id)
            ->first();
        if ($dataGoods1) {
            $replaceLabel1 = str_replace(['/'], '.', $dataGoods1->label_ultraviolet);
            $getNameLabelGoods1 = explode('.', $replaceLabel1);
            array_push($dataShipmentGoods, [
                'name_goods' => $getNameLabelGoods1[1],
                'total_goods' => $dataGoods1->total_product_1,
            ]);
        }
        $dataGoods2 = DB::table('shipments')
            ->join('ultraviolets', 'ultraviolets.id', 'shipments.id_product_2')
            ->select('shipments.*', 'ultraviolets.label_ultraviolet')
            ->where('shipments.id', $this->id)
            ->first();
        if ($dataGoods2) {
            $replaceLabel2 = str_replace(['/'], '.', $dataGoods2->label_ultraviolet);
            $getNameLabelGoods2 = explode('.', $replaceLabel2);
            array_push($dataShipmentGoods, [
                'name_goods' => $getNameLabelGoods2[1],
                'total_goods' => $dataGoods2->total_product_2,
            ]);
        }
        $dataGoods3 = DB::table('shipments')
            ->join('ultraviolets', 'ultraviolets.id', 'shipments.id_product_3')
            ->select('shipments.*', 'ultraviolets.label_ultraviolet')
            ->where('shipments.id', $this->id)
            ->first();
        if ($dataGoods3) {
            $replaceLabel3 = str_replace(['/'], '.', $dataGoods3->label_ultraviolet);
            $getNameLabelGoods3 = explode('.', $replaceLabel3);
            array_push($dataShipmentGoods, [
                'name_goods' => $getNameLabelGoods3[1],
                'total_goods' => $dataGoods3->total_product_3,
            ]);
        }
        $dataGoods4 = DB::table('shipments')
            ->join('ultraviolets', 'ultraviolets.id', 'shipments.id_product_4')
            ->select('shipments.*', 'ultraviolets.label_ultraviolet')
            ->where('shipments.id', $this->id)
            ->first();
        if ($dataGoods4) {
            $replaceLabel4 = str_replace(['/'], '.', $dataGoods4->label_ultraviolet);
            $getNameLabelGoods4 = explode('.', $replaceLabel4);
            array_push($dataShipmentGoods, [
                'name_goods' => $getNameLabelGoods4[1],
                'total_goods' => $dataGoods4->total_product_4,
            ]);
        }
        $dataGoods5 = DB::table('shipments')
            ->join('ultraviolets', 'ultraviolets.id', 'shipments.id_product_5')
            ->select('shipments.*', 'ultraviolets.label_ultraviolet')
            ->where('shipments.id', $this->id)
            ->first();
        if ($dataGoods5) {
            $replaceLabel5 = str_replace(['/'], '.', $dataGoods5->label_ultraviolet);
            $getNameLabelGoods5 = explode('.', $replaceLabel5);
            array_push($dataShipmentGoods, [
                'name_goods' => $getNameLabelGoods5[1],
                'total_goods' => $dataGoods5->total_product_5,
            ]);
        }
        $dataGoods6 = DB::table('shipments')
            ->join('ultraviolets', 'ultraviolets.id', 'shipments.id_product_6')
            ->select('shipments.*', 'ultraviolets.label_ultraviolet')
            ->where('shipments.id', $this->id)
            ->first();
        if ($dataGoods6) {
            $replaceLabel6 = str_replace(['/'], '.', $dataGoods6->label_ultraviolet);
            $getNameLabelGoods6 = explode('.', $replaceLabel6);
            array_push($dataShipmentGoods, [
                'name_goods' => $getNameLabelGoods6[1],
                'total_goods' => $dataGoods6->total_product_6,
            ]);
        }
        $dataGoods7 = DB::table('shipments')
            ->join('ultraviolets', 'ultraviolets.id', 'shipments.id_product_7')
            ->select('shipments.*', 'ultraviolets.label_ultraviolet')
            ->where('shipments.id', $this->id)
            ->first();
        if ($dataGoods7) {
            $replaceLabel7 = str_replace(['/'], '.', $dataGoods7->label_ultraviolet);
            $getNameLabelGoods7 = explode('.', $replaceLabel7);
            array_push($dataShipmentGoods, [
                'name_goods' => $getNameLabelGoods7[1],
                'total_goods' => $dataGoods7->total_product_7,
            ]);
        }
        $dataGoods8 = DB::table('shipments')
            ->join('ultraviolets', 'ultraviolets.id', 'shipments.id_product_8')
            ->select('shipments.*', 'ultraviolets.label_ultraviolet')
            ->where('shipments.id', $this->id)
            ->first();
        if ($dataGoods8) {
            $replaceLabel8 = str_replace(['/'], '.', $dataGoods8->label_ultraviolet);
            $getNameLabelGoods8 = explode('.', $replaceLabel8);
            array_push($dataShipmentGoods, [
                'name_goods' => $getNameLabelGoods8[1],
                'total_goods' => $dataGoods8->total_product_8,
            ]);
        }
        $dataGoods9 = DB::table('shipments')
            ->join('ultraviolets', 'ultraviolets.id', 'shipments.id_product_9')
            ->select('shipments.*', 'ultraviolets.label_ultraviolet')
            ->where('shipments.id', $this->id)
            ->first();
        if ($dataGoods9) {
            $replaceLabel9 = str_replace(['/'], '.', $dataGoods9->label_ultraviolet);
            $getNameLabelGoods9 = explode('.', $replaceLabel9);
            array_push($dataShipmentGoods, [
                'name_goods' => $getNameLabelGoods9[1],
                'total_goods' => $dataGoods9->total_product_9,
            ]);
        }
        $dataGoods10 = DB::table('shipments')
            ->join('ultraviolets', 'ultraviolets.id', 'shipments.id_product_10')
            ->select('shipments.*', 'ultraviolets.label_ultraviolet')
            ->where('shipments.id', $this->id)
            ->first();
        if ($dataGoods10) {
            $replaceLabel10 = str_replace(['/'], '.', $dataGoods10->label_ultraviolet);
            $getNameLabelGoods10 = explode('.', $replaceLabel10);
            array_push($dataShipmentGoods, [
                'name_goods' => $getNameLabelGoods10[1],
                'total_goods' => $dataGoods10->total_product_10,
            ]);
        }
        $getCodePalletOfDetailShipment = DB::table('racking_details')
            ->join('shipment_details', 'shipment_details.id_racking_detail', 'racking_details.id')
            ->join('pallet_productions', 'pallet_productions.id', 'racking_details.id_pallet_production')
            ->select('pallet_productions.pallet_code')
            ->where('shipment_details.id_shipment', $this->id)
            ->groupBy('racking_details.id_pallet_production')
            ->get();
        $getDataPalletOfDetailShipment = DB::table('racking_details')
            ->join('shipment_details', 'shipment_details.id_racking_detail', 'racking_details.id')
            ->join('pallet_productions', 'pallet_productions.id', 'racking_details.id_pallet_production')
            ->select('pallet_productions.pallet_code', 'racking_details.id_pallet_production')
            ->where('shipment_details.id_shipment', $this->id)
            ->groupBy('racking_details.id_pallet_production')
            ->get();
        $getCountDataPalletOfDetailShipment = DB::table('racking_details')
            ->join('shipment_details', 'shipment_details.id_racking_detail', 'racking_details.id')
            ->join('pallet_productions', 'pallet_productions.id', 'racking_details.id_pallet_production')
            ->select('racking_details.id_pallet_production')
            ->where('shipment_details.id_shipment', $this->id)
            ->groupBy('racking_details.id_pallet_production')
            ->count();
        $dataShipmentDetailPalletBatch = [];
        $dataShipmentDetailPalletBatch = array_fill_keys(array_keys($dataShipmentDetailPalletBatch), 0);
        $dataShipmentDetail = [];
        $dataShipmentDetail = array_fill_keys(array_keys($dataShipmentDetail), /* $getDataShipment->row_excel */ 0);
        foreach ($getDataPalletOfDetailShipment as $key => $getDataPalletOfDetailShipment) {
            array_push($dataShipmentDetailPalletBatch, [
                'id_batch' => $getDataPalletOfDetailShipment->id_pallet_production,
                'pallet_key' => $key,
                'name_pallet_batch' => $getDataPalletOfDetailShipment->pallet_code,
            ]);
        }
        $numberKey = 0;
        foreach ($dataShipmentDetailPalletBatch as $key => $dataShipmentDetailPalletBatchValue) {
            $getDataDetailShipmentByPallet = DB::table('shipment_details')
                ->join('plug_sample_details', 'plug_sample_details.id', 'shipment_details.id_plug_sample_detail')
                ->join('racking_details', 'racking_details.id', 'shipment_details.id_racking_detail')
                ->join('rackings', 'rackings.id', 'shipment_details.id_racking')
                ->join('pallet_productions', 'pallet_productions.id', 'racking_details.id_pallet_production')
                ->select('plug_sample_details.label_sample_barcode')
                ->where('rackings.id_pallet_production', $dataShipmentDetailPalletBatchValue['id_batch'])
                ->where('racking_details.id_pallet_production', $dataShipmentDetailPalletBatchValue['id_batch'])
                ->where('pallet_productions.id', $dataShipmentDetailPalletBatchValue['id_batch'])
                ->where('shipment_details.id_shipment', $this->id)
                ->get();
            foreach ($getDataDetailShipmentByPallet as $keys => $getDataDetailShipmentByPallet) {
                array_push($dataShipmentDetail, [
                    'key' => $numberKey++,
                    'label_key' => $keys,
                    'pallet_key' => $key,
                    'name_pallet_batch' => $dataShipmentDetailPalletBatchValue['name_pallet_batch'],
                    'shipment_label' => $getDataDetailShipmentByPallet->label_sample_barcode,
                ]);
            }
        }
        $getDataShipmentDetail = DB::table('shipment_details')
            ->join('plug_sample_details', 'plug_sample_details.id', 'shipment_details.id_plug_sample_detail')
            ->join('rackings', 'rackings.id', 'shipment_details.id_racking')
            ->join('racking_details', 'racking_details.id', 'shipment_details.id_racking_detail')
            ->join('pallet_productions', 'pallet_productions.id', 'rackings.id_pallet_production')
            ->where('shipment_details.id_shipment', $this->id)
            ->get();
        return view('report.shipment-template-report', [
            'dataShipmentGoods' => $dataShipmentGoods,
            'getDataShipment' => $getDataShipment,
            'getCodePalletOfDetailShipment' => $getCodePalletOfDetailShipment,
            'getDataPalletOfDetailShipment' => $getDataPalletOfDetailShipment,
            'dataShipmentDetailPalletBatch' => $dataShipmentDetailPalletBatch,
            'dataShipmentDetail' => $dataShipmentDetail,
        ])
            ->with('dataShipmentGoods', json_encode($dataShipmentGoods, true))
            ->with('dataShipmentDetailPalletBatch', json_encode($dataShipmentDetailPalletBatch, true))
            ->with('dataShipmentDetail', json_encode($dataShipmentDetail, true));
    }
}
