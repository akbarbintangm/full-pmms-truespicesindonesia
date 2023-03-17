<?php

namespace App\Exports;

use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\WithDrawings;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class AuthorityProductReports implements FromView, WithStyles, WithDrawings
{
    use Exportable;

    public function id(int $id)
    {
        $this->id = $id;

        return $this;
    }

    public function styles(Worksheet $sheet)
    {
       // $sheet->getColumnDimension('A')->setWidth(13);
    //    $sheet->getColumnDimension('E')->setWidth(13);
    //    $sheet->getColumnDimension('I')->setWidth(13);
   //     $sheet->getColumnDimension('D')->setWidth(1);
    //    $sheet->getColumnDimension('H')->setWidth(1);
        // Table TTD
    //    foreach (range('B', 'C') as $column) {
   //         $sheet->getColumnDimension($column)->setAutoSize(true);
   //     }
   //     foreach (range('F', 'G') as $column) {
     //       $sheet->getColumnDimension($column)->setAutoSize(true);
   //     }
  //      foreach (range('J', 'K') as $column) {
   //         $sheet->getColumnDimension($column)->setAutoSize(true);
  //      }
        // set judul sheet
        $dataAuthorityProduct = DB::table('authority_products')
            ->select('authority_products.*')
            ->where('authority_products.id', $this->id)
            ->first();
        $sheet->setTitle('OKKPD ('.date('d-m-Y', strtotime($dataAuthorityProduct->date_authority_product)).')');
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
        $getDataAuthorityProduct = DB::table('authority_products')
            ->where('id', $this->id)
            ->select('*')
            ->first();
        $getCodePalletOfDetailAuthorityProduct = DB::table('racking_details')
            ->join('authority_product_details', 'authority_product_details.id_racking_detail', 'racking_details.id')
            ->join('pallet_productions', 'pallet_productions.id', 'racking_details.id_pallet_production')
            ->select('pallet_productions.pallet_code')
            ->where('authority_product_details.id_authority_product', $this->id)
            ->groupBy('racking_details.id_pallet_production')
            ->get();
        $getCountDataPalletOfDetailAuthorityProduct = DB::table('racking_details')
            ->join('authority_product_details', 'authority_product_details.id_racking_detail', 'racking_details.id')
            ->join('pallet_productions', 'pallet_productions.id', 'racking_details.id_pallet_production')
            ->select('racking_details.id_pallet_production')
            ->where('authority_product_details.id_authority_product', $this->id)
            ->groupBy('racking_details.id_pallet_production')
            ->get();
        $getCountDataPalletOfDetailAuthorityProducts = $getCountDataPalletOfDetailAuthorityProduct->count();
        $getDataPalletOfDetailAuthorityProduct = DB::table('racking_details')
            ->join('authority_product_details', 'authority_product_details.id_racking_detail', 'racking_details.id')
            ->join('pallet_productions', 'pallet_productions.id', 'racking_details.id_pallet_production')
            ->select('pallet_productions.pallet_code', 'racking_details.id_pallet_production')
            ->where('authority_product_details.id_authority_product', $this->id)
            ->groupBy('racking_details.id_pallet_production')
            ->orderBy('pallet_productions.pallet_code', 'ASC')
            ->get();
        $dataAuthorityProductDetailPalletBatch = [];
        $dataAuthorityProductDetailPalletBatch = array_fill_keys(array_keys($dataAuthorityProductDetailPalletBatch), 0);
        $dataAuthorityProductDetail = [];
        $dataAuthorityProductDetail = array_fill_keys(array_keys($dataAuthorityProductDetail), $getDataAuthorityProduct->row_excel - 1);
        foreach ($getDataPalletOfDetailAuthorityProduct as $key => $getDataPalletOfDetailAuthorityProduct) {
            array_push($dataAuthorityProductDetailPalletBatch, [
                'id_batch' => $getDataPalletOfDetailAuthorityProduct->id_pallet_production,
                'pallet_key' => $key,
                'name_pallet_batch' => $getDataPalletOfDetailAuthorityProduct->pallet_code,
            ]);
        }
        $numberKey = 0;
        foreach ($dataAuthorityProductDetailPalletBatch as $key => $dataAuthorityProductDetailPalletBatchValue) {
            $getDataDetailAuthorityProductByPallet = DB::table('authority_product_details')
                ->join('plug_sample_details', 'plug_sample_details.id', 'authority_product_details.id_plug_sample_detail')
                ->join('racking_details', 'racking_details.id', 'authority_product_details.id_racking_detail')
                ->join('rackings', 'rackings.id', 'authority_product_details.id_racking')
                ->join('pallet_productions', 'pallet_productions.id', 'racking_details.id_pallet_production')
                ->select('plug_sample_details.label_sample')
                ->where('rackings.id_pallet_production', $dataAuthorityProductDetailPalletBatchValue['id_batch'])
                ->where('racking_details.id_pallet_production', $dataAuthorityProductDetailPalletBatchValue['id_batch'])
                ->where('pallet_productions.id', $dataAuthorityProductDetailPalletBatchValue['id_batch'])
                ->where('authority_product_details.id_authority_product', $this->id)
                ->orderBy('pallet_productions.pallet_code', 'ASC')
                ->orderBy('plug_sample_details.label_sample', 'ASC')
                ->get();
            $getCountDetailAuthorityProductByPallet = count($getDataDetailAuthorityProductByPallet) - 1;
            /*  foreach ($getDataDetailAuthorityProductByPallet as $keys => $getDataDetailAuthorityProductByPallet) {
                array_push($dataAuthorityProductDetail, [
                    'key' => $numberKey++,
                    'label_key' => $keys,
                    'pallet_key' => $key,
                    'name_pallet_batch' => $dataAuthorityProductDetailPalletBatchValue['name_pallet_batch'],
                    'authority_product_label' => $getDataDetailAuthorityProductByPallet->label_sample,
                ]);
            } */
            for ($keys = 0; $keys <= $getDataAuthorityProduct->row_excel - 1; $keys++) {
                if ($keys <= $getCountDetailAuthorityProductByPallet) {
                    array_push($dataAuthorityProductDetail, [
                        'key' => $numberKey++,
                        'label_key' => $keys + 1,
                        'pallet_key' => $key + 1,
                        'name_pallet_batch' => $dataAuthorityProductDetailPalletBatchValue['name_pallet_batch'],
                        'authority_product_label' => $getDataDetailAuthorityProductByPallet[$keys]->label_sample,
                    ]);
                } else {
                    array_push($dataAuthorityProductDetail, [
                        'key' => $numberKey++,
                        'label_key' => $keys + 1,
                        'pallet_key' => '',
                        'name_pallet_batch' => '',
                        'authority_product_label' => '',
                    ]);
                }
            }
        }
        $columnValues = array_unique(array_column($dataAuthorityProductDetail, 'name_pallet_batch'));
        $newDataAuthorityProductDetail = [];
        foreach ($dataAuthorityProductDetail as $row) {
            $rowKey = $row['label_key'];
            foreach ($columnValues as $columnValue) {
                if ($row['name_pallet_batch'] == $columnValue) {
                    $newDataAuthorityProductDetail[$rowKey][$columnValue] = $row['authority_product_label'];
                }
            }
        }
        $getDataAuthorityProductDetail = DB::table('authority_product_details')
            ->join('plug_sample_details', 'plug_sample_details.id', 'authority_product_details.id_plug_sample_detail')
            ->join('rackings', 'rackings.id', 'authority_product_details.id_racking')
            ->join('racking_details', 'racking_details.id', 'authority_product_details.id_racking_detail')
            ->join('pallet_productions', 'pallet_productions.id', 'rackings.id_pallet_production')
            ->where('authority_product_details.id_authority_product', $this->id)
            ->get();

        return view('report.authority-product-report', [
            'getDataAuthorityProduct' => $getDataAuthorityProduct,
            'getCodePalletOfDetailAuthorityProduct' => $getCodePalletOfDetailAuthorityProduct,
            'getDataPalletOfDetailAuthorityProduct' => $getDataPalletOfDetailAuthorityProduct,
            'dataAuthorityProductDetailPalletBatch' => $dataAuthorityProductDetailPalletBatch,
            'newDataAuthorityProductDetail' => $newDataAuthorityProductDetail,
        ])
            ->with('newDataAuthorityProductDetail', json_encode($newDataAuthorityProductDetail, true))
            ->with('dataAuthorityProductDetailPalletBatch', json_encode($dataAuthorityProductDetailPalletBatch, true))
            ->with('dataAuthorityProductDetail', json_encode($dataAuthorityProductDetail, true));
    }
}
