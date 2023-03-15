<?php

namespace App\Exports;

use Illuminate\Contracts\View\View;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\WithDrawings;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class ShipmentsReports implements FromView, WithStyles, WithDrawings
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
        $sheet->getColumnDimension('E')->setWidth(13);
        $sheet->getColumnDimension('I')->setWidth(13);
        $sheet->getColumnDimension('D')->setWidth(1);
        $sheet->getColumnDimension('H')->setWidth(1);
        foreach (range('B', 'C') as $column) {
            $sheet->getColumnDimension($column)->setAutoSize(true);
        }
        foreach (range('F', 'G') as $column) {
            $sheet->getColumnDimension($column)->setAutoSize(true);
        }
        foreach (range('J', 'K') as $column) {
            $sheet->getColumnDimension($column)->setAutoSize(true);
        }
        $dataAuthorityProduct = DB::table('shipments')
            ->select('shipments.*')
            ->where('shipments.id', $this->id)
            ->first();
        $sheet->setTitle('Shipment ('.$dataAuthorityProduct->passport_number.')');
        $sheet->getStyle('A12:E12')->applyFromArray([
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
        $drawing = new Drawing;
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
            ->get();
        $getCountDataPalletOfDetailShipments = $getCountDataPalletOfDetailShipment->count();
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
                ->select('plug_sample_details.label_sample')
                ->where('rackings.id_pallet_production', $dataShipmentDetailPalletBatchValue['id_batch'])
                ->where('racking_details.id_pallet_production', $dataShipmentDetailPalletBatchValue['id_batch'])
                ->where('pallet_productions.id', $dataShipmentDetailPalletBatchValue['id_batch'])
                ->where('shipment_details.id_shipment', $this->id)
                ->get();
            foreach ($getDataDetailShipmentByPallet as $keys => $getDataDetailShipmentByPallet) {
                array_push($dataShipmentDetail, [
                    'key' => $numberKey++,
                    'label_key' => $keys+1,
                    'pallet_key' => $key+1,
                    'name_pallet_batch' => $dataShipmentDetailPalletBatchValue['name_pallet_batch'],
                    'shipment_label' => $getDataDetailShipmentByPallet->label_sample,
                ]);
            }
        }

        $columnValues = array_unique(array_column($dataShipmentDetail, 'name_pallet_batch'));
        $newDataShipmentDetail = [];
        foreach ($dataShipmentDetail as $row) {
            $rowKey = $row['label_key'];
            foreach ($columnValues as $columnValue) {
                if ($row['name_pallet_batch'] == $columnValue) {
                    $newDataShipmentDetail[$rowKey][$columnValue] = $row['shipment_label'];
                }
            }
        }













        $checkDataReportBefore = DB::table('report_download_shipments')
            ->where('id_shipment', $this->id)
            ->select('*')
            ->get();
        if ($checkDataReportBefore) {
            $deleteDataReportBefore = DB::table('report_download_shipments')
                ->where('id_shipment', $this->id)
                ->delete('*');
        }
        /* $makeMainReportShipment = DB::table('report_download_shipment')
            ->insertGetId([
                'id_shipment' => $this->id,
                'id_report_first_shipment' => null,
                'id_report_second_shipment' => null,
                'id_report_third_shipment' => null,
                'created_by' => Auth::user()->id,
                'created_at' => Carbon::now(),
                'updated_by' => Auth::user()->id,
                'updated_at' => Carbon::now(),
            ]);
        if($makeMainReportShipment) { */
            if ($getCountDataPalletOfDetailShipments <= 50) {
                //foreach($dataShipmentDetail as $key => $dataShipmentDetailRow) {
                    // $firstReportShipment[] = [];
                    /* for ($i = 1; $i < $getCountDataPalletOfDetailShipments; $i++) {
                        $row = array();
                        $row = [
                                'id_shipment' => $this->id,
                                'id_report_shipment' => null,
                                'number_sack' => $dataShipmentDetailRow['label_key'] + 1,
                            ];
                        for ($j = 1; $j <= $getCountDataPalletOfDetailShipments; $j++) {
                            $row["label_pallet_number_" . $j] = "nilai_" . $j . "_baris_" . $i . " Pallet: " . $dataShipmentDetailRow['name_pallet_batch'] . " Label: ".$dataShipmentDetailRow['shipment_label'];
                        }
                        $firstReportShipment[] = $row;
                    } */

                    /* for ($rowsForColoumns = 0; $rowsForColoumns < $getCountDataPalletOfDetailShipments; $rowsForColoumns++) {
                        $row = array();
                        $row = [
                                'id_shipment' => $this->id,
                                'id_report_shipment' => null,
                                'number_sack' => $dataShipmentDetailRow['label_key'] + 1,
                            ];
                        for ($rowColumns = 1; $rowColumns <= $getCountDataPalletOfDetailShipments; $rowColumns++) {
                            if ($dataShipmentDetailRow['pallet_key'] == $getCountDataPalletOfDetailShipments) {
                                $row["label_pallet_number_" . $rowColumns] = $dataShipmentDetailRow['shipment_label'];
                            }
                        }
                        $firstReportShipment[] = $row;
                    } */

                    /* for($numberPallet = 1; $numberPallet <= $getCountDataPalletOfDetailShipments; $numberPallet++) {
                        for($numberPallets = 1; $numberPallets <= $getCountDataPalletOfDetailShipments; $numberPallets) {
                            $firstReportShipment[]['label_pallet_number_'.$numberPallets] = $dataShipmentDetailRow['shipment_label'];
                        }

                    } */

                    /* $filteredPalletShipment = collect($dataShipmentDetailRow)->where('label_key', '=', $key + 1)->where('pallet_key', '=', $numberPallet);
                        $firstReportShipment[] = [
                            'label_pallet_number_'.$numberPallet => $filteredPalletShipment,
                        ]; */

                    /* $makeFirstReportShipment = DB::table('report_download_first_shipments')->insertGetId($firstReportShipment);
                    $makeMainReportShipment = DB::table('report_download_shipment')
                        ->insertGetId([
                            'id_shipment' => $this->id,
                            'id_report_first_shipment' => $makeFirstReportShipment,
                            'id_report_second_shipment' => null,
                            'id_report_third_shipment' => null,
                            'created_by' => Auth::user()->id,
                            'created_at' => Carbon::now(),
                            'updated_by' => Auth::user()->id,
                            'updated_at' => Carbon::now(),
                        ]);
                    $updateFirstReportShipment = DB::table('report_download_first_shipments')
                        ->where('id', $makeFirstReportShipment)
                        ->update(['id_report_shipment' => $makeMainReportShipment]); */
                //}
            //} elseif ($getCountDataPalletOfDetailShipments >= 50 && $getCountDataPalletOfDetailShipments <= 100) {
                // code...
            //} elseif ($getCountDataPalletOfDetailShipments >= 100 && $getCountDataPalletOfDetailShipments <= 150) {
                // code...
            }
        // }
        return dd($newDataShipmentDetail);
        $getDataReportShipmentDetailed = DB::table('report_download_shipments')
            ->join('report_download_first_shipments', 'report_download_first_shipments.id', 'report_download_shipments.id_report_first_shipment')
            ->join('report_download_second_shipments', 'report_download_second_shipments.id', 'report_download_shipments.id_report_second_shipment')
            ->join('report_download_third_shipments', 'report_download_third_shipments.id', 'report_download_shipments.id_report_third_shipment')
            ->select('report_download_shipment.*', 'report_download_first_shipments.*', 'report_download_second_shipments.*', 'report_download_third_shipments.*')
            ->get();
        $getDataShipmentDetail = DB::table('shipment_details')
            ->join('plug_sample_details', 'plug_sample_details.id', 'shipment_details.id_plug_sample_detail')
            ->join('rackings', 'rackings.id', 'shipment_details.id_racking')
            ->join('racking_details', 'racking_details.id', 'shipment_details.id_racking_detail')
            ->join('pallet_productions', 'pallet_productions.id', 'rackings.id_pallet_production')
            ->where('shipment_details.id_shipment', $this->id)
            ->get();

        // return view('report.shipment-report', [
        //     'getCountDataPalletOfDetailShipments' => $getCountDataPalletOfDetailShipments,
        //     'dataShipmentGoods' => $dataShipmentGoods,
        //     'getDataShipment' => $getDataShipment,
        //     'getCodePalletOfDetailShipment' => $getCodePalletOfDetailShipment,
        //     'getDataPalletOfDetailShipment' => $getDataPalletOfDetailShipment,
        //     'dataShipmentDetailPalletBatch' => $dataShipmentDetailPalletBatch,
        //     'dataShipmentDetail' => $dataShipmentDetail,
        //     'getDataReportShipmentDetailed' => $getDataReportShipmentDetailed,
        // ])
        //     ->with('dataShipmentGoods', json_encode($dataShipmentGoods, true))
        //     ->with('dataShipmentDetailPalletBatch', json_encode($dataShipmentDetailPalletBatch, true))
        //     ->with('dataShipmentDetail', json_encode($dataShipmentDetail, true));
    }
}
