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

class HomeStockOpnameReports implements FromView, WithStyles, WithDrawings
{
    use Exportable;

    public function date(string $date)
    {
        $this->date = $date;

        return $this;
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

    public function styles(Worksheet $sheet)
    {
        $sheet->getColumnDimension('A')->setAutoSize(true);
        $sheet->getRowDimension('6')->setRowHeight(43);
        foreach (range('B', 'N') as $column) {
            $sheet->getColumnDimension($column)->setWidth(12);
        }
        $dataIncoming = DB::table('labels')
            ->join('label_details', 'label_details.id_label', 'labels.id')
            ->join('raw_materials', 'raw_materials.id', 'labels.id_bahan_baku')
            ->select('labels.id')
            ->groupBy('labels.id_bahan_baku')
            ->get()
            ->count();
        // Formula Raw Material
        /* for ($c = 8; $c <= $dataIncoming + 7; $c++) {
            $sheet->setCellValue('N'.$c, '=B'.$c.'+'.'C'.$c.'-'.'D'.$c.'');
        } */
        /* $sheet->setCellValue('B'.$dataIncoming + 8, '=SUM(B8:B'.$dataIncoming + 7 .')');
        $sheet->setCellValue('C'.$dataIncoming + 8, '=SUM(C8:C'.$dataIncoming + 7 .')');
        $sheet->setCellValue('D'.$dataIncoming + 8, '=SUM(D8:D'.$dataIncoming + 7 .')');
        $sheet->setCellValue('E'.$dataIncoming + 8, '=SUM(E8:E'.$dataIncoming + 7 .')');
        $sheet->setCellValue('F'.$dataIncoming + 8, '=SUM(F8:F'.$dataIncoming + 7 .')');
        $sheet->setCellValue('N'.$dataIncoming + 8, '=SUM(N8:N'.$dataIncoming + 7 .')'); */
        // Formula Finish Goods
        $dataUltraviolet = DB::table('ultraviolets')
            ->select('ultraviolets.id')
            ->where('ultraviolets.status_sorting', 1)
            ->whereIn('ultraviolets.status_ultraviolet', [0, 1, 92, 93, 95])
            ->groupBy('ultraviolets.produk_bahan_baku')
            ->get()
            ->count();
        // $sheet->getRowDimension($dataIncoming + 10)->setRowHeight(43);
        /* for ($c = $dataIncoming + 12; $c <= $dataIncoming + $dataUltraviolet + 12 ; $c++) {
            $sheet->setCellValue('N'.$c, '=B'.$c.'+'.'J'.$c.'-'.'K'.$c.'');
        }
        $sheet->setCellValue('B'.$dataIncoming + $dataUltraviolet + 12, '=SUM(B'.$dataIncoming + 12 .':B'.$dataIncoming + $dataUltraviolet + 11 .')');
        $sheet->setCellValue('G'.$dataIncoming + $dataUltraviolet + 12, '=SUM(G'.$dataIncoming + 12 .':G'.$dataIncoming + $dataUltraviolet + 11 .')');
        $sheet->setCellValue('J'.$dataIncoming + $dataUltraviolet + 12, '=SUM(J'.$dataIncoming + 12 .':J'.$dataIncoming + $dataUltraviolet + 11 .')');
        $sheet->setCellValue('K'.$dataIncoming + $dataUltraviolet + 12, '=SUM(K'.$dataIncoming + 12 .':K'.$dataIncoming + $dataUltraviolet + 11 .')');
        $sheet->setCellValue('N'.$dataIncoming + $dataUltraviolet + 12, '=SUM(N'.$dataIncoming + 12 .':N'.$dataIncoming + $dataUltraviolet + 11 .')'); */
        // Formula Sum Data Reject UV
        /* $dataRejectSorting = DB::table('ultraviolets')
            ->select('ultraviolets.id')
            ->where('ultraviolets.status_sorting', 0)
            ->where('ultraviolets.status_final', 0)
            ->whereNotIn('ultraviolets.status_ultraviolet', [90, 91, 92, 93, 94, 95, 96, 97, 98, 99])
            ->groupBy('ultraviolets.produk_bahan_baku')
            ->get()
            ->count(); */
        /* for ($c = $dataIncoming + $dataUltraviolet + 16; $c <= $dataIncoming + $dataUltraviolet + $dataRejectSorting + 16; $c++) {
            $sheet->setCellValue('N'.$c, '=B'.$c.'+'.'J'.$c.'-'.'K'.$c.'');
        } */
        /* $dataRejectUV = DB::table('ultraviolets')
            ->select('ultraviolets.id')
            ->where('ultraviolets.status_sorting', 0)
            ->where('ultraviolets.status_final', 1)
            ->whereNotIn('ultraviolets.status_ultraviolet', [90, 91, 92, 93, 94, 95, 96, 97, 98, 99])
            ->groupBy('ultraviolets.produk_bahan_baku')
            ->get()
            ->count(); */
        /* for ($c = $dataIncoming + $dataUltraviolet + $dataRejectSorting + 16; $c <= $dataIncoming + $dataUltraviolet + $dataRejectSorting + $dataRejectUV + 16; $c++) {
            $sheet->setCellValue('N'.$c, '=B'.$c.'+'.'J'.$c.'-'.'K'.$c.'');
        } */
        /* $dataRejectNotUV = DB::table('ultraviolets')
            ->select('ultraviolets.id')
            ->where('ultraviolets.status_sorting', 0)
            ->where('ultraviolets.status_final', 1)
            ->whereNotIn('ultraviolets.status_ultraviolet', [95])
            ->groupBy('ultraviolets.produk_bahan_baku')
            ->get()
            ->count(); */
        /* for ($c = $dataIncoming + $dataUltraviolet + $dataRejectSorting + 16; $c <= $dataIncoming + $dataUltraviolet + $dataRejectSorting + $dataRejectUV + $dataRejectNotUV + 16; $c++) {
            $sheet->setCellValue('N'.$c, '=B'.$c.'+'.'J'.$c.'-'.'K'.$c.'');
        } */
        // $sheet->setCellValue('B'.$dataIncoming + $dataUltraviolet + $dataRejectSorting + $dataRejectUV + $dataRejectNotUV + 16, '=SUM(B'.$dataIncoming + $dataUltraviolet + $dataRejectSorting + $dataRejectUV + $dataRejectNotUV + 16 .':B'.$dataIncoming + $dataUltraviolet + $dataRejectSorting + $dataRejectUV + $dataRejectNotUV + 15 .')');
        // $sheet->setCellValue('H'.$dataIncoming + $dataUltraviolet + $dataRejectSorting + $dataRejectUV + $dataRejectNotUV + 16, '=SUM(H'.$dataIncoming + $dataUltraviolet + $dataRejectSorting + $dataRejectUV + $dataRejectNotUV + 16 .':H'.$dataIncoming + $dataUltraviolet + $dataRejectSorting + $dataRejectUV + $dataRejectNotUV + 15 .')');
        // $sheet->setCellValue('J'.$dataIncoming + $dataUltraviolet + $dataRejectSorting + $dataRejectUV + $dataRejectNotUV + 16, '=SUM(J'.$dataIncoming + $dataUltraviolet + $dataRejectSorting + $dataRejectUV + $dataRejectNotUV + 16 .':J'.$dataIncoming + $dataUltraviolet + $dataRejectSorting + $dataRejectUV + $dataRejectNotUV + 15 .')');
        // $sheet->setCellValue('N'.$dataIncoming + $dataUltraviolet + $dataRejectSorting + $dataRejectUV + $dataRejectNotUV + 16, '=SUM(N'.$dataIncoming + $dataUltraviolet + $dataRejectSorting + $dataRejectUV + $dataRejectNotUV + 16 .':N'.$dataIncoming + $dataUltraviolet + $dataRejectSorting + $dataRejectUV + $dataRejectNotUV + 15 .')');
        $sheet
            ->fromArray([], null, 'B6', false, false)
            ->getStyle('B6')
            ->getAlignment()
            ->setWrapText(true);
        $sheet
            ->fromArray([], null, 'C6', false, false)
            ->getStyle('C6')
            ->getAlignment()
            ->setWrapText(true);
        $sheet
            ->fromArray([], null, 'K6', false, false)
            ->getStyle('K6')
            ->getAlignment()
            ->setWrapText(true);
        $sheet
            ->fromArray([], null, 'N6', false, false)
            ->getStyle('N6')
            ->getAlignment()
            ->setWrapText(true);
        $sheet
            ->fromArray([], null, 'B11', false, false)
            ->getStyle('B11')
            ->getAlignment()
            ->setWrapText(true);
        $sheet
            ->fromArray([], null, 'C11', false, false)
            ->getStyle('C11')
            ->getAlignment()
            ->setWrapText(true);
        $sheet
            ->fromArray([], null, 'K11', false, false)
            ->getStyle('K11')
            ->getAlignment()
            ->setWrapText(true);
        $sheet
            ->fromArray([], null, 'N11', false, false)
            ->getStyle('N11')
            ->getAlignment()
            ->setWrapText(true);
        $sheet
            ->fromArray([], null, 'D7', false, false)
            ->getStyle('D7')
            ->getAlignment()
            ->setWrapText(true);
        $sheet
            ->fromArray([], null, 'E7', false, false)
            ->getStyle('E7')
            ->getAlignment()
            ->setWrapText(true);
        $sheet
            ->fromArray([], null, 'F7', false, false)
            ->getStyle('F7')
            ->getAlignment()
            ->setWrapText(true);
        // Wrap Text Finish Goods
        $sheet
            ->fromArray([], null, 'B'.$dataIncoming + 10, false, false)
            ->getStyle('B'.$dataIncoming + 10)
            ->getAlignment()
            ->setWrapText(true);
        $sheet
            ->fromArray([], null, 'C'.$dataIncoming + 10, false, false)
            ->getStyle('C'.$dataIncoming + 10)
            ->getAlignment()
            ->setWrapText(true);
        $sheet
            ->fromArray([], null, 'D'.$dataIncoming + 11, false, false)
            ->getStyle('D'.$dataIncoming + 11)
            ->getAlignment()
            ->setWrapText(true);
        $sheet
            ->fromArray([], null, 'E'.$dataIncoming + 11, false, false)
            ->getStyle('E'.$dataIncoming + 11)
            ->getAlignment()
            ->setWrapText(true);
        $sheet
            ->fromArray([], null, 'F'.$dataIncoming + 11, false, false)
            ->getStyle('F'.$dataIncoming + 11)
            ->getAlignment()
            ->setWrapText(true);
        $sheet
            ->fromArray([], null, 'K'.$dataIncoming + 10, false, false)
            ->getStyle('K'.$dataIncoming + 10)
            ->getAlignment()
            ->setWrapText(true);
        $sheet
            ->fromArray([], null, 'N'.$dataIncoming + 10, false, false)
            ->getStyle('N'.$dataIncoming + 10)
            ->getAlignment()
            ->setWrapText(true);
        // Wrap Text By Product
        $sheet
            ->fromArray([], null, 'B'.$dataIncoming + $dataUltraviolet + 14, false, false)
            ->getStyle('B'.$dataIncoming + $dataUltraviolet + 14)
            ->getAlignment()
            ->setWrapText(true);
        $sheet
            ->fromArray([], null, 'C'.$dataIncoming + $dataUltraviolet + 14, false, false)
            ->getStyle('C'.$dataIncoming + $dataUltraviolet + 14)
            ->getAlignment()
            ->setWrapText(true);
        $sheet
            ->fromArray([], null, 'D'.$dataIncoming + $dataUltraviolet + 15, false, false)
            ->getStyle('D'.$dataIncoming + $dataUltraviolet + 15)
            ->getAlignment()
            ->setWrapText(true);
        $sheet
            ->fromArray([], null, 'E'.$dataIncoming + $dataUltraviolet + 15, false, false)
            ->getStyle('E'.$dataIncoming + $dataUltraviolet + 15)
            ->getAlignment()
            ->setWrapText(true);
        $sheet
            ->fromArray([], null, 'F'.$dataIncoming + $dataUltraviolet + 15, false, false)
            ->getStyle('F'.$dataIncoming + $dataUltraviolet + 15)
            ->getAlignment()
            ->setWrapText(true);
        $sheet
            ->fromArray([], null, 'K'.$dataIncoming + $dataUltraviolet + 14, false, false)
            ->getStyle('K'.$dataIncoming + $dataUltraviolet + 14)
            ->getAlignment()
            ->setWrapText(true);
        $sheet
            ->fromArray([], null, 'N'.$dataIncoming + $dataUltraviolet + 14, false, false)
            ->getStyle('N'.$dataIncoming + $dataUltraviolet + 14)
            ->getAlignment()
            ->setWrapText(true);
        $sheet->setTitle('DAILY SO ('.date('d-m-Y', strtotime($this->date)).')');

        return $sheet;
    }

    public function view(): View
    {
        $dateNow = date('Y-m-d', strtotime($this->date));
        $dateYesterday = date('Y-m-d', strtotime($this->date.'- 1 day'));
        $dataArrayLabelRaw = [];
        $dataArrayLabelRaw = array_fill_keys(array_keys($dataArrayLabelRaw), 0);
        $totalAllRaw = null;
        $dataArrayUltraviolet = [];
        $dataArrayUltraviolet = array_fill_keys(array_keys($dataArrayUltraviolet), 0);
        $totalAllUltraviolet = null;
        $dataArrayRejectSorting = [];
        $dataArrayRejectSorting = array_fill_keys(array_keys($dataArrayRejectSorting), 0);
        $dataArrayRejectUV = [];
        $dataArrayRejectUV = array_fill_keys(array_keys($dataArrayRejectUV), 0);
        $dataArrayRejectNotUV = [];
        $dataArrayRejectNotUV = array_fill_keys(array_keys($dataArrayRejectNotUV), 0);
        $dataIncoming = DB::table('labels')
            ->join('label_details', 'label_details.id_label', 'labels.id')
            ->join('raw_materials', 'raw_materials.id', 'labels.id_bahan_baku')
            ->select('labels.id', 'labels.id_bahan_baku', 'labels.created_at', 'raw_materials.nama_bahan_baku', 'raw_materials.kode_bahan_baku')
            // ->where(DB::raw("DATE_FORMAT(labels.created_at, '%Y-%m-%d')"), '=', $dateNow)
            ->groupBy('labels.id_bahan_baku')
            ->get();
        $lastAllNettoRawBefore = number_format(0, 2);
        $sumAllNettoAfterSampleToday = number_format(0, 2);
        $sumAllNettoTransferToday = number_format(0, 2);
        $sumAllNettoTransferShrinkToday = number_format(0, 2);
        $sumAllNettoTransferAcceptProductionToday = number_format(0, 2);
        $lastAllNettoRawToday = number_format(0, 2);
        foreach ($dataIncoming as $keys => $dataIncoming) {
            $sumNettoBefore = DB::table('label_details')
                ->join('labels', 'labels.id', 'label_details.id_label')
                ->where('labels.id_bahan_baku', $dataIncoming->id_bahan_baku)
                ->where(DB::raw("DATE_FORMAT(label_details.created_at, '%Y-%m-%d')"), '<', $dateNow)
                ->select('label_details.berat_netto')
                ->sum('label_details.berat_netto');
            $sumSampleBefore = DB::table('labels')
                ->where('id_bahan_baku', $dataIncoming->id_bahan_baku)
                ->where(DB::raw("DATE_FORMAT(created_at, '%Y-%m-%d')"), '<', $dateNow)
                ->pluck('berat_sampel')
                ->first();
            $sumNettoTransferBefore = DB::table('production_details')
                ->join('labels', 'labels.id', 'production_details.id_label')
                ->where('labels.id_bahan_baku', $dataIncoming->id_bahan_baku)
                ->where(DB::raw("DATE_FORMAT(production_details.created_at, '%Y-%m-%d')"), '<', $dateYesterday)
                ->select('production_details.berat_netto_tf')
                ->sum('production_details.berat_netto_tf');
            $sumNettoToday = DB::table('label_details')
                ->join('labels', 'labels.id', 'label_details.id_label')
                ->where('labels.id_bahan_baku', $dataIncoming->id_bahan_baku)
                ->where(DB::raw("DATE_FORMAT(label_details.created_at, '%Y-%m-%d')"), '=', $dateNow)
                ->select('label_details.berat_netto')
                ->sum('label_details.berat_netto');
            $sumSampleToday = DB::table('labels')
                ->where('id_bahan_baku', $dataIncoming->id_bahan_baku)
                ->where(DB::raw("DATE_FORMAT(created_at, '%Y-%m-%d')"), '=', $dateNow)
                ->pluck('berat_sampel')
                ->first();
            $sumNettoTransferToday = DB::table('production_details')
                ->join('labels', 'labels.id', 'production_details.id_label')
                ->where('labels.id_bahan_baku', $dataIncoming->id_bahan_baku)
                ->where(DB::raw("DATE_FORMAT(production_details.created_at, '%Y-%m-%d')"), '=', $dateNow)
                ->select('production_details.berat_netto_tf')
                ->sum('production_details.berat_netto_tf');
            $sumShrinkTransferToday = DB::table('production_details')
                ->join('labels', 'labels.id', 'production_details.id_label')
                ->where('labels.id_bahan_baku', $dataIncoming->id_bahan_baku)
                ->where(DB::raw("DATE_FORMAT(production_details.created_at, '%Y-%m-%d')"), '=', $dateNow)
                ->select('production_details.susut')
                ->sum('production_details.susut');
            $sumNettoCleanTransferToday = DB::table('production_details')
                ->join('labels', 'labels.id', 'production_details.id_label')
                ->where('labels.id_bahan_baku', $dataIncoming->id_bahan_baku)
                ->where(DB::raw("DATE_FORMAT(production_details.created_at, '%Y-%m-%d')"), '=', $dateNow)
                ->select('production_details.berat_bersih')
                ->sum('production_details.berat_bersih');
            $getDateIncoming = date('Y-m-d', strtotime($dataIncoming->created_at));
            $sumNettoAfterSampleBefore = $sumNettoBefore - $sumSampleBefore;
            $sumCalcNettoAfterSampleToday = $sumNettoToday - $sumSampleToday;
            $sumNettoAfterSampleToday = number_format(0, 2);
            $lastNettoRawBefore = number_format(0, 2);
            $lastNettoRawToday = number_format(0, 2);
            if ($dateNow == $getDateIncoming) {
                $lastNettoRawBefore = $sumNettoAfterSampleBefore - $sumNettoTransferBefore;
                $sumNettoAfterSampleToday = $sumCalcNettoAfterSampleToday;
            } else if ($dateNow >= $getDateIncoming) {
                $sumNettoTransferBeforeOld = DB::table('production_details')
                    ->join('labels', 'labels.id', 'production_details.id_label')
                    ->where('labels.id_bahan_baku', $dataIncoming->id_bahan_baku)
                    ->where(DB::raw("DATE_FORMAT(production_details.created_at, '%Y-%m-%d')"), '<', $dateNow)
                    ->select('production_details.berat_netto_tf')
                    ->sum('production_details.berat_netto_tf');
                $lastNettoRawBefore = $sumNettoAfterSampleBefore /* + $sumCalcNettoAfterSampleToday */ - $sumNettoTransferBeforeOld;
                $sumNettoAfterSampleToday = $sumCalcNettoAfterSampleToday;
            } else if ($dateNow <= $getDateIncoming) {
                $lastNettoRawBefore = $lastNettoRawToday + $sumNettoTransferToday;
                $sumNettoAfterSampleToday = $sumCalcNettoAfterSampleToday + $sumNettoTransferToday;
            }
            $lastNettoRawToday = $lastNettoRawBefore + $sumNettoAfterSampleToday - $sumNettoTransferToday;
            $lastAllNettoRawBefore += $lastNettoRawBefore;
            $sumAllNettoAfterSampleToday += $sumNettoAfterSampleToday;
            $sumAllNettoTransferToday += $sumNettoTransferToday;
            $sumAllNettoTransferShrinkToday += $sumShrinkTransferToday;
            $sumAllNettoTransferAcceptProductionToday += $sumNettoCleanTransferToday;
            $lastAllNettoRawToday += $lastNettoRawToday;
            array_push($dataArrayLabelRaw, [
                'key' => $keys + 1,
                'product' => $dataIncoming->nama_bahan_baku,
                'stock_netto_incoming_before' => floatval($lastNettoRawBefore),
                'stock_netto_incoming_today' => floatval($sumNettoAfterSampleToday),
                'netto_transfer_today' => floatval($sumNettoTransferToday),
                'shrink_transfer_today' => floatval($sumShrinkTransferToday),
                'netto_clean_transfer_today' => floatval($sumNettoCleanTransferToday),
                'finish_goods_ultraviolet_today' => 0,
                'reject_ultraviolet_today' => 0,
                'shrink_ultraviolet_today' => 0,
                'total_ultraviolet_today' => 0,
                'in_shipment_today' => 0,
                'shrink_shipment_today' => 0,
                'total_shipment_today' => 0,
                'last_netto_today' => $lastNettoRawToday,
                'code' => 1,
            ]);
        }
        $dataUltraviolet = DB::table('ultraviolets')
            ->select('ultraviolets.id', 'ultraviolets.created_at', 'ultraviolets.produk_bahan_baku', DB::raw('SUM(ultraviolets.berat_netto_ultraviolet) AS last_netto'))
            ->where('ultraviolets.status_sorting', 1)
            ->whereIn('ultraviolets.status_ultraviolet', [0, 1, /* 90, 91, */ 92, 93, 95])
            // ->where(DB::raw("DATE_FORMAT(ultraviolets.created_at, '%Y-%m-%d')"), '=', $dateNow)
            ->groupBy('ultraviolets.produk_bahan_baku')
            ->get();
        $countAllTotalWeight = number_format(0, 2);
        $sumAllNettoUltravioletToday = number_format(0, 2);
        $sumAllNettoShipmentToday = number_format(0, 2);
        $sumAllLastNettoUltravioletToday = number_format(0, 2);
        foreach ($dataUltraviolet as $keys => $dataUltraviolet) {
            $getNettoUltravioletYesterday = DB::table('ultraviolets')
                ->where('ultraviolets.produk_bahan_baku', $dataUltraviolet->produk_bahan_baku)
                ->where(DB::raw("DATE_FORMAT(ultraviolets.created_at, '%Y-%m-%d')"), '<', $dateYesterday)
                ->where('ultraviolets.status_sorting', 1)
                ->whereIn('ultraviolets.status_ultraviolet', [0, 1, /* 90, 91, */ 92, 93, 95])
                ->select('ultraviolets.berat_netto_ultraviolet')
                ->sum('ultraviolets.berat_netto_ultraviolet');
            $getNettoUltravioletBeforeToday = DB::table('ultraviolets')
                ->where('ultraviolets.produk_bahan_baku', $dataUltraviolet->produk_bahan_baku)
                ->where(DB::raw("DATE_FORMAT(ultraviolets.created_at, '%Y-%m-%d')"), '<', $dateNow)
                ->where('ultraviolets.status_sorting', 1)
                ->whereIn('ultraviolets.status_ultraviolet', [0, 1, /* 90, 91, */ 92, 93, 95])
                ->select('ultraviolets.berat_netto_ultraviolet')
                ->sum('ultraviolets.berat_netto_ultraviolet');
            $sumNettoYesterday = number_format(0, 2);
            $getNettoUltravioletToday = DB::table('ultraviolets')
                ->where('ultraviolets.produk_bahan_baku', $dataUltraviolet->produk_bahan_baku)
                ->where(DB::raw("DATE_FORMAT(ultraviolets.created_at, '%Y-%m-%d')"), '=', $dateNow)
                ->where('ultraviolets.status_sorting', 1)
                ->whereIn('ultraviolets.status_ultraviolet', [0, 1, /* 90, 91, */ 92, 93, 95])
                ->select('ultraviolets.berat_netto_ultraviolet')
                ->sum('ultraviolets.berat_netto_ultraviolet');
            $sumNettoToday = number_format(0, 2);
            $checkUltravioletInShipment = DB::table('shipment_details')
                ->join('ultraviolets', 'ultraviolets.id', 'shipment_details.id_ultraviolet')
                ->where('shipment_details.id_ultraviolet', $dataUltraviolet->id)
                ->where('ultraviolets.id', $dataUltraviolet->id)
                // ->whereIn('ultraviolets.status_ultraviolet', [0, 1, /* 90, 91, */ 92, 93, 95])
                // ->where(DB::raw("DATE_FORMAT(shipment_details.created_at, '%Y-%m-%d')"), '=', $dateNow)
                ->select('shipment_details.*')
                ->first();
            $getWeightShipmentYesterday = number_format(0, 2);
            $getWeightShipmentBeforeToday = number_format(0, 2);
            $getWeightShipmentToday = number_format(0, 2);
            $sumAllNettoUltravioletYesterday = number_format(0, 2);
            $sumAllNettoFinishGoodsToday = number_format(0, 2);
            $lastAllNettoUltravioletToday = number_format(0, 2);
            if ($checkUltravioletInShipment) {
                $countTotalWeightYesterday = number_format(0, 2);
                $countTotalWeightBeforeToday = number_format(0, 2);
                $countTotalWeightToday = number_format(0, 2);
                $getDataShipmentYesterday = DB::table('shipment_details')
                    ->join('ultraviolets', 'ultraviolets.id', 'shipment_details.id_ultraviolet')
                    ->where('ultraviolets.produk_bahan_baku', $dataUltraviolet->produk_bahan_baku)
                    ->where(DB::raw("DATE_FORMAT(shipment_details.created_at, '%Y-%m-%d')"), '<', $dateYesterday)
                    ->select('shipment_details.*')
                    ->get();
                $getDataShipmentBeforeToday = DB::table('shipment_details')
                    ->join('ultraviolets', 'ultraviolets.id', 'shipment_details.id_ultraviolet')
                    ->where('ultraviolets.produk_bahan_baku', $dataUltraviolet->produk_bahan_baku)
                    ->where(DB::raw("DATE_FORMAT(shipment_details.created_at, '%Y-%m-%d')"), '<', $dateNow)
                    ->select('shipment_details.*')
                    ->get();
                $getDataShipmentToday = DB::table('shipment_details')
                    ->join('ultraviolets', 'ultraviolets.id', 'shipment_details.id_ultraviolet')
                    ->where('ultraviolets.produk_bahan_baku', $dataUltraviolet->produk_bahan_baku)
                    ->where(DB::raw("DATE_FORMAT(shipment_details.created_at, '%Y-%m-%d')"), '=', $dateNow)
                    ->select('shipment_details.*')
                    ->get();
                if ($getDataShipmentYesterday) {
                    $getDateShipmentYesterday = date('Y-m-d', strtotime($getDataShipmentYesterday->created_at));
                    foreach ($getDataShipmentYesterday as $key => $getDataShipmentYesterday) {
                        if ($getDataShipmentYesterday->id_rapid_test_detail != null) {
                            $dataRapidDetails = DB::table('shipment_details')
                                ->join('rapid_test_details', 'rapid_test_details.id', 'shipment_details.id_rapid_test_detail')
                                ->where('shipment_details.id_rapid_test_detail', $getDataShipmentYesterday->id_rapid_test_detail)
                                ->where('shipment_details.id_ultraviolet', $getDataShipmentYesterday->id_ultraviolet)
                                ->where('rapid_test_details.id', $getDataShipmentYesterday->id_rapid_test_detail)
                                ->where('rapid_test_details.id_ultraviolet', $getDataShipmentYesterday->id_ultraviolet)
                                // ->where(DB::raw("DATE_FORMAT(shipment_details.created_at, '%Y-%m-%d')"), '=', $dateNow)
                                ->select('rapid_test_details.*')
                                ->first();
                            if ($dataRapidDetails->sack_weight_after_reprocess != null) {
                                $countTotalWeightYesterday += $dataRapidDetails->sack_weight_after_reprocess;
                            } else {
                                $countTotalWeightYesterday += $dataRapidDetails->sack_weight;
                            }
                        } else {
                            $countTotalWeightYesterday += DB::table('shipment_details')
                                ->join('plug_sample_details', 'plug_sample_details.id', 'shipment_details.id_plug_sample_detail')
                                ->where('shipment_details.id_plug_sample_detail', $getDataShipmentYesterday->id_plug_sample_detail)
                                ->where('shipment_details.id_ultraviolet', $getDataShipmentYesterday->id_ultraviolet)
                                ->where('plug_sample_details.id', $getDataShipmentYesterday->id_plug_sample_detail)
                                ->where('plug_sample_details.id_ultraviolet', $getDataShipmentYesterday->id_ultraviolet)
                                // ->where(DB::raw("DATE_FORMAT(shipment_details.created_at, '%Y-%m-%d')"), '=', $dateNow)
                                ->pluck('plug_sample_details.hasil_sampel')
                                ->first();
                        }
                    }
                    $getWeightShipmentToday = $countTotalWeightYesterday;
                } else if ($getDataShipmentBeforeToday) {
                    // $getDateShipmentToday = date('Y-m-d', strtotime($getDataShipmentBeforeToday->created_at));
                    foreach ($getDataShipmentBeforeToday as $key => $getDataShipmentBeforeToday) {
                        if ($getDataShipmentBeforeToday->id_rapid_test_detail != null) {
                            $dataRapidDetails = DB::table('shipment_details')
                                ->join('rapid_test_details', 'rapid_test_details.id', 'shipment_details.id_rapid_test_detail')
                                ->where('shipment_details.id_rapid_test_detail', $getDataShipmentBeforeToday->id_rapid_test_detail)
                                ->where('shipment_details.id_ultraviolet', $getDataShipmentBeforeToday->id_ultraviolet)
                                ->where('rapid_test_details.id', $getDataShipmentBeforeToday->id_rapid_test_detail)
                                ->where('rapid_test_details.id_ultraviolet', $getDataShipmentBeforeToday->id_ultraviolet)
                                // ->where(DB::raw("DATE_FORMAT(shipment_details.created_at, '%Y-%m-%d')"), '=', $dateNow)
                                ->select('rapid_test_details.*')
                                ->first();
                            if ($dataRapidDetails->sack_weight_after_reprocess != null) {
                                $countTotalWeightBeforeToday += $dataRapidDetails->sack_weight_after_reprocess;
                            } else {
                                $countTotalWeightBeforeToday += $dataRapidDetails->sack_weight;
                            }
                        } else {
                            $countTotalWeightBeforeToday += DB::table('shipment_details')
                                ->join('plug_sample_details', 'plug_sample_details.id', 'shipment_details.id_plug_sample_detail')
                                ->where('shipment_details.id_plug_sample_detail', $getDataShipmentBeforeToday->id_plug_sample_detail)
                                ->where('shipment_details.id_ultraviolet', $getDataShipmentBeforeToday->id_ultraviolet)
                                ->where('plug_sample_details.id', $getDataShipmentBeforeToday->id_plug_sample_detail)
                                ->where('plug_sample_details.id_ultraviolet', $getDataShipmentBeforeToday->id_ultraviolet)
                                // ->where(DB::raw("DATE_FORMAT(shipment_details.created_at, '%Y-%m-%d')"), '=', $dateNow)
                                ->pluck('plug_sample_details.hasil_sampel')
                                ->first();
                        }
                    }
                    $getWeightShipmentToday = $countTotalWeightBeforeToday;
                } else if($getDataShipmentToday) {
                    // $getDateShipmentToday = date('Y-m-d', strtotime($getDataShipmentToday->created_at));
                    foreach ($getDataShipmentToday as $key => $getDataShipmentToday) {
                        if ($getDataShipmentToday->id_rapid_test_detail != null) {
                            $dataRapidDetails = DB::table('shipment_details')
                                ->join('rapid_test_details', 'rapid_test_details.id', 'shipment_details.id_rapid_test_detail')
                                ->where('shipment_details.id_rapid_test_detail', $getDataShipmentToday->id_rapid_test_detail)
                                ->where('shipment_details.id_ultraviolet', $getDataShipmentToday->id_ultraviolet)
                                ->where('rapid_test_details.id', $getDataShipmentToday->id_rapid_test_detail)
                                ->where('rapid_test_details.id_ultraviolet', $getDataShipmentToday->id_ultraviolet)
                                // ->where(DB::raw("DATE_FORMAT(shipment_details.created_at, '%Y-%m-%d')"), '=', $dateNow)
                                ->select('rapid_test_details.*')
                                ->first();
                            if ($dataRapidDetails->sack_weight_after_reprocess != null) {
                                $countTotalWeightToday += $dataRapidDetails->sack_weight_after_reprocess;
                            } else {
                                $countTotalWeightToday += $dataRapidDetails->sack_weight;
                            }
                        } else {
                            $countTotalWeightToday += DB::table('shipment_details')
                                ->join('plug_sample_details', 'plug_sample_details.id', 'shipment_details.id_plug_sample_detail')
                                ->where('shipment_details.id_plug_sample_detail', $getDataShipmentToday->id_plug_sample_detail)
                                ->where('shipment_details.id_ultraviolet', $getDataShipmentToday->id_ultraviolet)
                                ->where('plug_sample_details.id', $getDataShipmentToday->id_plug_sample_detail)
                                ->where('plug_sample_details.id_ultraviolet', $getDataShipmentToday->id_ultraviolet)
                                // ->where(DB::raw("DATE_FORMAT(shipment_details.created_at, '%Y-%m-%d')"), '=', $dateNow)
                                ->pluck('plug_sample_details.hasil_sampel')
                                ->first();
                        }
                    }
                    $getWeightShipmentToday = $countTotalWeightToday;
                }
                if ($dateNow == $getDateShipment) {
                    $sumNettoYesterday = $getNettoUltravioletBeforeToday - $getWeightShipmentBeforeToday;
                    $sumNettoToday =  $sumNettoYesterday + $getNettoUltravioletToday - $getWeightShipmentToday;
                } else if ($dateNow >= $getDateShipment) {
                    $sumNettoYesterday = $getNettoUltravioletToday - $getWeightShipmentToday;
                    $sumNettoToday =  $sumNettoYesterday + $getNettoUltravioletToday - $getWeightShipmentToday;
                } else if ($dateNow <= $getDateShipment) {
                    $sumNettoYesterday = $getNettoUltravioletBeforeToday - $getNettoUltravioletYesterday - $getWeightShipmentYesterday;
                    $sumNettoToday =  $sumNettoYesterday + $getNettoUltravioletToday - $getWeightShipmentToday;
                }
            } else {
                $getDateUltraviolet = date('Y-m-d', strtotime($dataUltraviolet->created_at));
                if ($dateNow == $getDateUltraviolet) {
                    $sumNettoYesterday = $getNettoUltravioletBeforeToday - $getWeightShipmentBeforeToday;
                    $sumNettoToday =  $sumNettoYesterday + $getNettoUltravioletToday - $getWeightShipmentToday;
                } else if ($dateNow >= $getDateUltraviolet) {
                    $sumNettoYesterday = $getNettoUltravioletToday - $getWeightShipmentToday;
                    $sumNettoToday =  $sumNettoYesterday + $getNettoUltravioletToday - $getWeightShipmentToday;
                } else if ($dateNow <= $getDateUltraviolet) {
                    $sumNettoYesterday = $getNettoUltravioletBeforeToday - $getNettoUltravioletYesterday - $getWeightShipmentYesterday;
                    $sumNettoToday =  $sumNettoYesterday + $getNettoUltravioletToday - $getWeightShipmentToday;
                }
            }
            // $sumNettoYesterday = $getNettoUltravioletBeforeToday - $getWeightShipmentBeforeToday;
            // $sumNettoToday =  $sumNettoYesterday + $getNettoUltravioletToday - $getWeightShipmentToday;
            $countAllTotalWeight += $sumNettoYesterday;
            $sumAllNettoUltravioletToday += $getNettoUltravioletToday;
            $sumAllNettoShipmentToday += $getWeightShipmentToday;
            $sumAllLastNettoUltravioletToday += $sumNettoToday;
            array_push($dataArrayUltraviolet, [
                'key' => $keys + 1,
                'product' => $dataUltraviolet->produk_bahan_baku,
                'stock_netto_incoming_before' => floatval($sumNettoYesterday),
                'stock_netto_incoming_today' => 0,
                'netto_transfer_today' => 0,
                'shrink_transfer_today' => 0,
                'netto_clean_transfer_today' => 0,
                'finish_goods_ultraviolet_today' => floatval($getNettoUltravioletToday),
                'reject_ultraviolet_today' => 0,
                'shrink_ultraviolet_today' => 0,
                'total_ultraviolet_today' => floatval($getNettoUltravioletToday),
                'in_shipment_today' => floatval($getWeightShipmentToday),
                'shrink_shipment_today' => 0,
                'total_shipment_today' => 0,
                'last_netto_today' => floatval($sumNettoToday),
                'code' => 1,
            ]);
        }
        $dataRejectSorting = DB::table('ultraviolets')
            ->select('ultraviolets.id', 'ultraviolets.created_at', 'ultraviolets.produk_bahan_baku')
            ->where('ultraviolets.status_sorting', 0)
            ->where('ultraviolets.status_final', 0)
            ->whereNotIn('ultraviolets.status_ultraviolet', [90, 91, 92, 93, 94, 95, 96, 97, 98, 99])
            // ->where(DB::raw("DATE_FORMAT(ultraviolets.created_at, '%Y-%m-%d')"), '=', $dateNow)
            ->groupBy('ultraviolets.produk_bahan_baku')
            ->get();
        $dataRejectUV = DB::table('ultraviolets')
            ->select('ultraviolets.id', 'ultraviolets.created_at', 'ultraviolets.produk_bahan_baku')
            ->where('ultraviolets.status_sorting', 0)
            ->where('ultraviolets.status_final', 1)
            ->whereNotIn('ultraviolets.status_ultraviolet', [90, 91, 92, 93, 94, 95, 96, 97, 98, 99])
            // ->where(DB::raw("DATE_FORMAT(ultraviolets.created_at, '%Y-%m-%d')"), '=', $dateNow)
            ->groupBy('ultraviolets.produk_bahan_baku')
            ->get();
        $dataRejectNotUV = DB::table('ultraviolets')
            ->select('ultraviolets.id', 'ultraviolets.created_at', 'ultraviolets.produk_bahan_baku')
            ->where('ultraviolets.status_sorting', 0)
            ->where('ultraviolets.status_final', 1)
            ->whereIn('ultraviolets.status_ultraviolet', [95])
            // ->where(DB::raw("DATE_FORMAT(ultraviolets.created_at, '%Y-%m-%d')"), '=', $dateNow)
            ->groupBy('ultraviolets.produk_bahan_baku')
            ->get();
        $countAllTotalWeightReject = number_format(0, 2);
        $countAllTotalWeightRejectToday = number_format(0, 2);
        $sumLastAllTotalWeightRejectToday = number_format(0, 2);
        foreach ($dataRejectSorting as $keys => $dataRejectSorting) {
            $sumNettoRejectSortingYesterday = DB::table('ultraviolets')
                ->where('ultraviolets.produk_bahan_baku', $dataRejectSorting->produk_bahan_baku)
                ->where(DB::raw("DATE_FORMAT(ultraviolets.created_at, '%Y-%m-%d')"), '<', $dateNow)
                ->select('ultraviolets.berat_netto_ultraviolet')
                ->sum('ultraviolets.berat_netto_ultraviolet');
            $sumRejectSortingToday = DB::table('ultraviolets')
                ->where('ultraviolets.produk_bahan_baku', $dataRejectSorting->produk_bahan_baku)
                ->where(DB::raw("DATE_FORMAT(ultraviolets.created_at, '%Y-%m-%d')"), '=', $dateNow)
                ->select('ultraviolets.berat_netto_ultraviolet')
                ->sum('ultraviolets.berat_netto_ultraviolet');
            $lastNettoRejectToday = number_format(0, 2);
            $lastNettoRejectToday = $sumNettoRejectSortingYesterday + $sumRejectSortingToday;
            $countAllTotalWeightReject += $sumNettoRejectSortingYesterday;
            $countAllTotalWeightRejectToday += $sumRejectSortingToday;
            $sumLastAllTotalWeightRejectToday += $lastNettoRejectToday;
            array_push($dataArrayRejectSorting, [
                'key' => $keys + 1,
                'product' => $dataRejectSorting->produk_bahan_baku,
                'stock_netto_incoming_before' => floatval($sumNettoRejectSortingYesterday),
                'stock_netto_incoming_today' => 0,
                'netto_transfer_today' => 0,
                'shrink_transfer_today' => 0,
                'netto_clean_transfer_today' => 0,
                'reject_sorting_ultraviolet_today' => floatval($sumRejectSortingToday),
                'reject_ultraviolet_today' => 0,
                'shrink_ultraviolet_today' => 0,
                'total_reject_sorting_ultraviolet_today' => floatval($sumRejectSortingToday),
                'in_shipment_today' => 0,
                'shrink_shipment_today' => 0,
                'total_shipment_today' => 0,
                'last_netto_today' => floatval($lastNettoRejectToday),
                'code' => 1,
            ]);
        }
        foreach ($dataRejectUV as $keys => $dataRejectUV) {
            $sumNettoRejectUVYesterday = DB::table('ultraviolets')
                ->where('ultraviolets.produk_bahan_baku', $dataRejectUV->produk_bahan_baku)
                ->where(DB::raw("DATE_FORMAT(ultraviolets.created_at, '%Y-%m-%d')"), '<', $dateNow)
                ->select('ultraviolets.berat_netto_ultraviolet')
                ->sum('ultraviolets.berat_netto_ultraviolet');
            $sumRejectUVToday = DB::table('ultraviolets')
                ->where('ultraviolets.produk_bahan_baku', $dataRejectUV->produk_bahan_baku)
                ->where(DB::raw("DATE_FORMAT(ultraviolets.created_at, '%Y-%m-%d')"), '=', $dateNow)
                ->select('ultraviolets.berat_netto_ultraviolet')
                ->sum('ultraviolets.berat_netto_ultraviolet');
            $lastNettoRejectToday = number_format(0, 2);
            $lastNettoRejectToday = $sumNettoRejectUVYesterday + $sumRejectUVToday;
            $countAllTotalWeightReject += $sumNettoRejectUVYesterday;
            $countAllTotalWeightRejectToday += $sumRejectUVToday;
            $sumLastAllTotalWeightRejectToday += $lastNettoRejectToday;
            array_push($dataArrayRejectUV, [
                'key' => $keys + 1,
                'product' => $dataRejectUV->produk_bahan_baku,
                'stock_netto_incoming_before' => floatval($sumNettoRejectUVYesterday),
                'stock_netto_incoming_today' => 0,
                'netto_transfer_today' => 0,
                'shrink_transfer_today' => 0,
                'netto_clean_transfer_today' => 0,
                'reject_ultraviolet_today' => floatval($sumRejectUVToday),
                'reject_ultraviolet_today' => 0,
                'shrink_ultraviolet_today' => 0,
                'total_reject_ultraviolet_today' => floatval($sumRejectUVToday),
                'in_shipment_today' => 0,
                'shrink_shipment_today' => 0,
                'total_shipment_today' => 0,
                'last_netto_today' => floatval($lastNettoRejectToday),
                'code' => 1,
            ]);
        }
        foreach ($dataRejectNotUV as $keys => $dataRejectNotUV) {
            $sumNettoRejectNotUVYesterday = DB::table('ultraviolets')
                ->where('ultraviolets.produk_bahan_baku', $dataRejectNotUV->produk_bahan_baku)
                ->where(DB::raw("DATE_FORMAT(ultraviolets.created_at, '%Y-%m-%d')"), '<', $dateNow)
                ->select('ultraviolets.berat_netto_ultraviolet')
                ->sum('ultraviolets.berat_netto_ultraviolet');
            $sumRejectNotUVToday = DB::table('ultraviolets')
                ->where('ultraviolets.produk_bahan_baku', $dataRejectNotUV->produk_bahan_baku)
                ->where(DB::raw("DATE_FORMAT(ultraviolets.created_at, '%Y-%m-%d')"), '=', $dateNow)
                ->select('ultraviolets.berat_netto_ultraviolet')
                ->sum('ultraviolets.berat_netto_ultraviolet');
            $lastNettoRejectToday = number_format(0, 2);
            $lastNettoRejectToday = $sumNettoRejectNotUVYesterday + $sumRejectNotUVToday;
            $countAllTotalWeightReject += $sumNettoRejectNotUVYesterday;
            $countAllTotalWeightRejectToday += $sumRejectNotUVToday;
            $sumLastAllTotalWeightRejectToday += $lastNettoRejectToday;
            array_push($dataArrayRejectNotUV, [
                'key' => $keys + 1,
                'product' => $dataRejectNotUV->produk_bahan_baku,
                'stock_netto_incoming_before' => floatval($sumNettoRejectNotUVYesterday),
                'stock_netto_incoming_today' => 0,
                'netto_transfer_today' => 0,
                'shrink_transfer_today' => 0,
                'netto_clean_transfer_today' => 0,
                'reject_not_ultraviolet_today' => floatval($sumRejectNotUVToday),
                'reject_not_ultraviolet_today' => 0,
                'shrink_not_ultraviolet_today' => 0,
                'total_reject_not_ultraviolet_today' => floatval($sumRejectNotUVToday),
                'in_shipment_today' => 0,
                'shrink_shipment_today' => 0,
                'total_shipment_today' => 0,
                'last_netto_today' => floatval($lastNettoRejectToday),
                'code' => 1,
            ]);
        }

        return view('report.home-stock-opname', [
            'date' => $dateNow,
            'lastAllNettoRawBefore' => number_format($lastAllNettoRawBefore, 2),
            'sumAllNettoAfterSampleToday' => number_format($sumAllNettoAfterSampleToday, 2),
            'sumAllNettoTransferToday' => number_format($sumAllNettoTransferToday, 2),
            'sumAllNettoTransferShrinkToday' => number_format($sumAllNettoTransferShrinkToday, 2),
            'sumAllNettoTransferAcceptProductionToday' => number_format($sumAllNettoTransferAcceptProductionToday, 2),
            'lastAllNettoRawToday' => number_format($lastAllNettoRawToday, 2),
            'countAllTotalWeight' => number_format($countAllTotalWeight, 2),
            'sumAllNettoUltravioletToday' => number_format($sumAllNettoUltravioletToday, 2),
            'sumAllNettoShipmentToday' => number_format($sumAllNettoShipmentToday, 2),
            'sumAllLastNettoUltravioletToday' => number_format($sumAllLastNettoUltravioletToday, 2),
            'countAllTotalWeightReject' => number_format($countAllTotalWeightReject, 2),
            'countAllTotalWeightRejectToday' => number_format($countAllTotalWeightRejectToday, 2),
            'sumLastAllTotalWeightRejectToday' => number_format($sumLastAllTotalWeightRejectToday, 2),
            'dataArrayLabelRaw' => $dataArrayLabelRaw,
            'dataArrayUltraviolet' => $dataArrayUltraviolet,
            'dataArrayRejectSorting' => $dataArrayRejectSorting,
            'dataArrayRejectUV' => $dataArrayRejectUV,
        ])
            ->with('dataArrayLabelRaw', json_encode($dataArrayLabelRaw, true))
            ->with('dataArrayRejectSorting', json_encode($dataArrayRejectSorting, true))
            ->with('dataArrayRejectUV', json_encode($dataArrayRejectUV, true))
            ->with('dataArrayRejectNotUV', json_encode($dataArrayRejectNotUV, true))
            ->with('dataArrayUltraviolet', json_encode($dataArrayUltraviolet, true));
    }
}
