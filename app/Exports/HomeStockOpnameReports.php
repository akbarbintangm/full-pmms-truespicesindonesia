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
        $dataUltraviolet = DB::table('ultraviolets')
            ->select('ultraviolets.id')
            ->where('ultraviolets.status_sorting', 1)
            ->whereIn('ultraviolets.status_ultraviolet', [0, 1, 92, 93, 95])
            ->groupBy('ultraviolets.produk_bahan_baku')
            ->get()
            ->count();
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
        $sheet
            ->fromArray([], null, 'B' . $dataIncoming + 10, false, false)
            ->getStyle('B' . $dataIncoming + 10)
            ->getAlignment()
            ->setWrapText(true);
        $sheet
            ->fromArray([], null, 'C' . $dataIncoming + 10, false, false)
            ->getStyle('C' . $dataIncoming + 10)
            ->getAlignment()
            ->setWrapText(true);
        $sheet
            ->fromArray([], null, 'D' . $dataIncoming + 11, false, false)
            ->getStyle('D' . $dataIncoming + 11)
            ->getAlignment()
            ->setWrapText(true);
        $sheet
            ->fromArray([], null, 'E' . $dataIncoming + 11, false, false)
            ->getStyle('E' . $dataIncoming + 11)
            ->getAlignment()
            ->setWrapText(true);
        $sheet
            ->fromArray([], null, 'F' . $dataIncoming + 11, false, false)
            ->getStyle('F' . $dataIncoming + 11)
            ->getAlignment()
            ->setWrapText(true);
        $sheet
            ->fromArray([], null, 'K' . $dataIncoming + 10, false, false)
            ->getStyle('K' . $dataIncoming + 10)
            ->getAlignment()
            ->setWrapText(true);
        $sheet
            ->fromArray([], null, 'N' . $dataIncoming + 10, false, false)
            ->getStyle('N' . $dataIncoming + 10)
            ->getAlignment()
            ->setWrapText(true);
        $sheet
            ->fromArray([], null, 'B' . $dataIncoming + $dataUltraviolet + 14, false, false)
            ->getStyle('B' . $dataIncoming + $dataUltraviolet + 14)
            ->getAlignment()
            ->setWrapText(true);
        $sheet
            ->fromArray([], null, 'C' . $dataIncoming + $dataUltraviolet + 14, false, false)
            ->getStyle('C' . $dataIncoming + $dataUltraviolet + 14)
            ->getAlignment()
            ->setWrapText(true);
        $sheet
            ->fromArray([], null, 'D' . $dataIncoming + $dataUltraviolet + 15, false, false)
            ->getStyle('D' . $dataIncoming + $dataUltraviolet + 15)
            ->getAlignment()
            ->setWrapText(true);
        $sheet
            ->fromArray([], null, 'E' . $dataIncoming + $dataUltraviolet + 15, false, false)
            ->getStyle('E' . $dataIncoming + $dataUltraviolet + 15)
            ->getAlignment()
            ->setWrapText(true);
        $sheet
            ->fromArray([], null, 'F' . $dataIncoming + $dataUltraviolet + 15, false, false)
            ->getStyle('F' . $dataIncoming + $dataUltraviolet + 15)
            ->getAlignment()
            ->setWrapText(true);
        $sheet
            ->fromArray([], null, 'K' . $dataIncoming + $dataUltraviolet + 14, false, false)
            ->getStyle('K' . $dataIncoming + $dataUltraviolet + 14)
            ->getAlignment()
            ->setWrapText(true);
        $sheet
            ->fromArray([], null, 'N' . $dataIncoming + $dataUltraviolet + 14, false, false)
            ->getStyle('N' . $dataIncoming + $dataUltraviolet + 14)
            ->getAlignment()
            ->setWrapText(true);
        $sheet->setTitle('DAILY SO (' . date('d-m-Y', strtotime($this->date)) . ')');

        return $sheet;
    }

    public function view(): View
    {
        $dateNow = date('Y-m-d', strtotime($this->date));
        $dateYesterday = date('Y-m-d', strtotime($this->date . '- 1 day'));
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
            $sumNettoAllYesterday = DB::table('label_details')
                ->join('labels', 'labels.id', 'label_details.id_label')
                ->where('labels.id_bahan_baku', $dataIncoming->id_bahan_baku)
                ->where(DB::raw("DATE_FORMAT(label_details.created_at, '%Y-%m-%d')"), '<', $dateYesterday)
                ->select('label_details.berat_netto')
                ->sum('label_details.berat_netto');
            $sumSampleAllYesterday = DB::table('labels')
                // ->where('id', $dataIncoming->id)
                ->where('id_bahan_baku', $dataIncoming->id_bahan_baku)
                ->where(DB::raw("DATE_FORMAT(created_at, '%Y-%m-%d')"), '<', $dateYesterday)
                ->select('berat_sampel')
                ->sum('berat_sampel');
            $sumNettoBefore = DB::table('label_details')
                ->join('labels', 'labels.id', 'label_details.id_label')
                ->where('labels.id_bahan_baku', $dataIncoming->id_bahan_baku)
                ->where(DB::raw("DATE_FORMAT(label_details.created_at, '%Y-%m-%d')"), '<', $dateNow)
                ->select('label_details.berat_netto')
                ->sum('label_details.berat_netto');
            $sumSampleBefore = DB::table('labels')
                // ->where('id', $dataIncoming->id)
                ->where('id_bahan_baku', $dataIncoming->id_bahan_baku)
                ->where(DB::raw("DATE_FORMAT(created_at, '%Y-%m-%d')"), '<', $dateNow)
                ->select('berat_sampel')
                ->sum('berat_sampel');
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
                // ->where('id', $dataIncoming->id)
                ->where('id_bahan_baku', $dataIncoming->id_bahan_baku)
                ->where(DB::raw("DATE_FORMAT(created_at, '%Y-%m-%d')"), '=', $dateNow)
                ->select('berat_sampel')
                ->sum('berat_sampel');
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
            $sumNettoAfterSampleYesterday = $sumNettoAllYesterday - $sumSampleAllYesterday;
            $sumNettoAfterSampleToday = number_format(0, 2);
            $lastNettoRawBefore = number_format(0, 2);
            $lastNettoRawToday = number_format(0, 2);
            if ($dateNow == $getDateIncoming) {
                $sumNettoAfterSampleToday = $sumCalcNettoAfterSampleToday;
                $lastNettoRawBefore = $sumNettoAfterSampleBefore - $sumNettoTransferBefore;
            } else if ($dateNow >= $getDateIncoming) {
                $sumNettoAfterSampleToday = $sumCalcNettoAfterSampleToday;
                $sumNettoTransferBeforeOld = DB::table('production_details')
                    ->join('labels', 'labels.id', 'production_details.id_label')
                    ->where('labels.id_bahan_baku', $dataIncoming->id_bahan_baku)
                    ->where(DB::raw("DATE_FORMAT(production_details.created_at, '%Y-%m-%d')"), '<', $dateNow)
                    ->select('production_details.berat_netto_tf')
                    ->sum('production_details.berat_netto_tf');
                $lastNettoRawBefore = $sumNettoAfterSampleBefore - $sumNettoTransferBeforeOld;
            } else if ($dateNow <= $getDateIncoming) {
                $sumNettoAfterSampleToday = $sumCalcNettoAfterSampleToday + $sumNettoTransferToday;
                $lastNettoRawBefore = $lastNettoRawToday + $sumNettoTransferToday;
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
                'last_netto_today' => floatval($lastNettoRawToday),
                'code' => 1,
            ]);
        }
        $dataUltraviolet = DB::table('ultraviolets')
            ->select('ultraviolets.id', 'ultraviolets.created_at', 'ultraviolets.produk_bahan_baku', DB::raw('SUM(ultraviolets.berat_netto_ultraviolet) AS last_netto'))
            ->where('ultraviolets.status_sorting', 1)
            ->whereIn('ultraviolets.status_ultraviolet', [0, 1, /* 90, 91, */92, 93, 95])
            // ->where(DB::raw("DATE_FORMAT(ultraviolets.created_at, '%Y-%m-%d')"), '=', $dateNow)
            ->groupBy('ultraviolets.produk_bahan_baku')
            ->get();
        $countAllTotalWeight = number_format(0, 2);
        $sumAllNettoUltravioletToday = number_format(0, 2);
        $sumAllNettoSampleToday = number_format(0, 2);
        $sumAllNettoMushroomToday = number_format(0, 2);
        $sumAllNettoShipmentToday = number_format(0, 2);
        $sumAllLastNettoUltravioletToday = number_format(0, 2);
        foreach ($dataUltraviolet as $keys => $dataUltraviolet) {
            $getNettoUltravioletYesterday = DB::table('ultraviolets')
                ->where('ultraviolets.produk_bahan_baku', $dataUltraviolet->produk_bahan_baku)
                ->where(DB::raw("DATE_FORMAT(ultraviolets.created_at, '%Y-%m-%d')"), '<', $dateYesterday)
                ->where('ultraviolets.status_sorting', 1)
                ->whereIn('ultraviolets.status_ultraviolet', [0, 1, /* 90, 91, */92, 93, 95])
                ->select('ultraviolets.berat_netto_ultraviolet')
                ->sum('ultraviolets.berat_netto_ultraviolet');
            $getNettoUltravioletBeforeToday = DB::table('ultraviolets')
                ->where('ultraviolets.produk_bahan_baku', $dataUltraviolet->produk_bahan_baku)
                ->where(DB::raw("DATE_FORMAT(ultraviolets.created_at, '%Y-%m-%d')"), '<', $dateNow)
                ->where('ultraviolets.status_sorting', 1)
                ->whereIn('ultraviolets.status_ultraviolet', [0, 1, /* 90, 91, */92, 93, 95])
                ->select('ultraviolets.berat_netto_ultraviolet')
                ->sum('ultraviolets.berat_netto_ultraviolet');
            $sumNettoYesterday = number_format(0, 2);
            $getNettoUltravioletToday = DB::table('ultraviolets')
                ->where('ultraviolets.produk_bahan_baku', $dataUltraviolet->produk_bahan_baku)
                ->where(DB::raw("DATE_FORMAT(ultraviolets.created_at, '%Y-%m-%d')"), '=', $dateNow)
                ->where('ultraviolets.status_sorting', 1)
                ->whereIn('ultraviolets.status_ultraviolet', [0, 1, /* 90, 91, */92, 93, 95])
                ->select('ultraviolets.berat_netto_ultraviolet')
                ->sum('ultraviolets.berat_netto_ultraviolet');
            $sumNettoToday = number_format(0, 2);
            $getWeightShipmentYesterday = number_format(0, 2);
            $getWeightShipmentBeforeToday = number_format(0, 2);
            $getWeightShipmentToday = number_format(0, 2);
            $sumAllNettoUltravioletYesterday = number_format(0, 2);
            $sumAllNettoFinishGoodsToday = number_format(0, 2);
            $lastAllNettoUltravioletToday = number_format(0, 2);
            $countTotalWeightYesterday = number_format(0, 2);
            $countTotalWeightBeforeToday = number_format(0, 2);
            $countTotalWeightToday = number_format(0, 2);
            $minusCountWeightYesterday = number_format(0, 2);
            $minusCountWeightBeforeToday = number_format(0, 2);
            $minusCountWeightToday = number_format(0, 2);
            $dataSamplingToday = number_format(0, 2);
            $dataSampleInToday = number_format(0, 2);
            $dataSampleOutToday = number_format(0, 2);
            $dataSamplingBeforeToday = number_format(0, 2);
            $dataSampleInBeforeToday = number_format(0, 2);
            $dataSampleOutBeforeToday = number_format(0, 2);
            $dataSamplingYesterday = number_format(0, 2);
            $dataSampleInYesterday = number_format(0, 2);
            $dataSampleOutYesterday = number_format(0, 2);
            $countTotalWeightMushroomToday = number_format(0, 2);
            $getWeightMushroomToday = number_format(0, 2);
            $countTotalWeightMushroomBeforeToday = number_format(0, 2);
            $getWeightMushroomBeforeToday = number_format(0, 2);
            $countTotalWeightMushroomYesterday = number_format(0, 2);
            $getWeightMushroomYesterday = number_format(0, 2);
            /* $dataRapidDetails = DB::table('rapid_test_details')
                ->join('plug_sample_details', 'plug_sample_details.id', 'rapid_test_details.id_plug_sample_detail')
                ->join('ultraviolets', 'ultraviolets.id', 'rapid_test_details.id_ultraviolet')
                ->where('ultraviolets.produk_bahan_baku', $dataUltraviolet->produk_bahan_baku)
                ->whereIn('rapid_test_details.status_sack', [97, 96])
                ->select('rapid_test_details.*')
                ->get();
            foreach ($dataRapidDetails as $key => $dataRapidDetails) {
                $minusCountWeightYesterday += number_format($countTotalWeightYesterday - $dataRapidDetails->sack_weight_after_reprocess, 2);
                $minusCountWeightBeforeToday += number_format($countTotalWeightBeforeToday - $dataRapidDetails->sack_weight_after_reprocess, 2);
                $minusCountWeightToday += number_format($countTotalWeightYesterday - $dataRapidDetails->sack_weight_after_reprocess, 2);
            }
            $countTotalWeightToday -= $minusCountWeightYesterday;
            $countTotalWeightBeforeToday -= $minusCountWeightBeforeToday;
            $countTotalWeightYesterday -= $minusCountWeightToday; */
            $getDataRapidTest = DB::table('rapid_test_details')
                ->join('ultraviolets', 'ultraviolets.id', 'rapid_test_details.id_ultraviolet')
                ->where('ultraviolets.produk_bahan_baku', $dataUltraviolet->produk_bahan_baku)
                ->select('rapid_test_details.*')
                ->groupBy('rapid_test_details.id_rapid_test')
                ->get();
            if ($getDataRapidTest) {
                foreach ($getDataRapidTest as $key => $dataRapidTest) {
                    $getDataSampleInToday = DB::table('rapid_tests')
                        ->where('rapid_tests.id', $dataRapidTest->id_rapid_test)
                        ->where(DB::raw("DATE_FORMAT(rapid_tests.updated_at, '%Y-%m-%d')"), '=', $dateNow)
                        ->select('rapid_tests.sample_in')
                        ->sum('rapid_tests.sample_in');
                    $dataSampleInToday += number_format($getDataSampleInToday, 2);
                    $getDataSampleOutToday = DB::table('rapid_tests')
                        ->where('rapid_tests.id', $dataRapidTest->id_rapid_test)
                        ->where(DB::raw("DATE_FORMAT(rapid_tests.updated_at, '%Y-%m-%d')"), '=', $dateNow)
                        ->select('rapid_tests.sample_out')
                        ->sum('rapid_tests.sample_out');
                    $dataSampleOutToday += number_format($getDataSampleOutToday, 2);
                    $getDataSampleInBeforeToday = DB::table('rapid_tests')
                        ->where('rapid_tests.id', $dataRapidTest->id_rapid_test)
                        ->where(DB::raw("DATE_FORMAT(rapid_tests.updated_at, '%Y-%m-%d')"), '<', $dateNow)
                        ->select('rapid_tests.sample_in')
                        ->sum('rapid_tests.sample_in');
                    $dataSampleInBeforeToday += number_format($getDataSampleInBeforeToday, 2);
                    $getDataSampleOutBeforeToday = DB::table('rapid_tests')
                        ->where('rapid_tests.id', $dataRapidTest->id_rapid_test)
                        ->where(DB::raw("DATE_FORMAT(rapid_tests.updated_at, '%Y-%m-%d')"), '<', $dateNow)
                        ->select('rapid_tests.sample_out')
                        ->sum('rapid_tests.sample_out');
                    $dataSampleOutBeforeToday += number_format($getDataSampleOutBeforeToday, 2);
                    $getDataSampleInYesterday = DB::table('rapid_tests')
                        ->where('rapid_tests.id', $dataRapidTest->id_rapid_test)
                        ->where(DB::raw("DATE_FORMAT(rapid_tests.updated_at, '%Y-%m-%d')"), '<', $dateYesterday)
                        ->select('rapid_tests.sample_in')
                        ->sum('rapid_tests.sample_in');
                    $dataSampleInYesterday += number_format($getDataSampleInYesterday, 2);
                    $getDataSampleOutYesterday = DB::table('rapid_tests')
                        ->where('rapid_tests.id', $dataRapidTest->id_rapid_test)
                        ->where(DB::raw("DATE_FORMAT(rapid_tests.updated_at, '%Y-%m-%d')"), '<', $dateYesterday)
                        ->select('rapid_tests.sample_out')
                        ->sum('rapid_tests.sample_out');
                    $dataSampleOutYesterday += number_format($getDataSampleOutYesterday, 2);
                }
            }
            $dataSamplingToday = $dataSampleInToday - $dataSampleOutToday;
            $dataSamplingBeforeToday = $dataSampleInBeforeToday - $dataSampleOutBeforeToday;
            $dataSamplingYesterday = $dataSampleInYesterday - $dataSampleOutYesterday;
            $getDataMushroomToday = DB::table('rapid_test_details')
                ->join('ultraviolets', 'ultraviolets.id', 'rapid_test_details.id_ultraviolet')
                ->where('ultraviolets.produk_bahan_baku', $dataUltraviolet->produk_bahan_baku)
                ->whereIn('rapid_test_details.status_sack', [96, 97])
                ->where(DB::raw("DATE_FORMAT(rapid_test_details.created_at, '%Y-%m-%d')"), '=', $dateNow)
                ->select('rapid_test_details.*')
                ->get();
            $getDataMushroomBeforeToday = DB::table('rapid_test_details')
                ->join('ultraviolets', 'ultraviolets.id', 'rapid_test_details.id_ultraviolet')
                ->where('ultraviolets.produk_bahan_baku', $dataUltraviolet->produk_bahan_baku)
                ->whereIn('rapid_test_details.status_sack', [96, 97])
                ->where(DB::raw("DATE_FORMAT(rapid_test_details.created_at, '%Y-%m-%d')"), '<', $dateNow)
                ->select('rapid_test_details.*')
                ->get();
            $getDataMushroomYesterday = DB::table('rapid_test_details')
                ->join('ultraviolets', 'ultraviolets.id', 'rapid_test_details.id_ultraviolet')
                ->where('ultraviolets.produk_bahan_baku', $dataUltraviolet->produk_bahan_baku)
                ->whereIn('rapid_test_details.status_sack', [96, 97])
                ->where(DB::raw("DATE_FORMAT(rapid_test_details.created_at, '%Y-%m-%d')"), '<', $dateYesterday)
                ->select('rapid_test_details.*')
                ->get();
            if ($getDataMushroomToday) {
                foreach ($getDataMushroomToday as $key => $getDataMushroomToday) {
                    $dataRapidDetails = DB::table('rapid_test_details')
                        ->where('rapid_test_details.id', $getDataMushroomToday->id)
                        ->select('rapid_test_details.*')
                        ->first();
                    if ($dataRapidDetails) {
                        $countTotalWeightMushroomToday += $dataRapidDetails->sack_weight_after_reprocess;
                    } else {
                        $countTotalWeightMushroomToday += 0;
                    }
                }
                $getWeightMushroomToday = $countTotalWeightMushroomToday;
            }
            if ($getDataMushroomBeforeToday) {
                foreach ($getDataMushroomBeforeToday as $key => $getDataMushroomBeforeToday) {
                    $dataRapidDetails = DB::table('rapid_test_details')
                        ->where('rapid_test_details.id', $getDataMushroomBeforeToday->id)
                        ->select('rapid_test_details.*')
                        ->first();
                    if ($dataRapidDetails) {
                        $countTotalWeightMushroomBeforeToday += $dataRapidDetails->sack_weight_after_reprocess;
                    } else {
                        $countTotalWeightMushroomBeforeToday += 0;
                    }
                }
                $getWeightMushroomBeforeToday = $countTotalWeightMushroomBeforeToday;
            }
            if ($getDataMushroomYesterday) {
                foreach ($getDataMushroomYesterday as $key => $getDataMushroomYesterday) {
                    $dataRapidDetails = DB::table('rapid_test_details')
                        ->where('rapid_test_details.id', $getDataMushroomYesterday->id)
                        ->select('rapid_test_details.*')
                        ->first();
                    if ($dataRapidDetails) {
                        $countTotalWeightMushroomYesterday += $dataRapidDetails->sack_weight_after_reprocess;
                    } else {
                        $countTotalWeightMushroomYesterday += 0;
                    }
                }
                $getWeightMushroomYesterday = $countTotalWeightMushroomYesterday;
            }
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
            if ($getDataShipmentToday) {
                foreach ($getDataShipmentToday as $key => $getDataShipmentToday) {
                    if ($getDataShipmentToday->id_rapid_test_detail != null) {
                        $dataRapidDetails = DB::table('shipment_details')
                            ->join('rapid_test_details', 'rapid_test_details.id', 'shipment_details.id_rapid_test_detail')
                            ->where('shipment_details.id_rapid_test_detail', $getDataShipmentToday->id_rapid_test_detail)
                            ->where('shipment_details.id_ultraviolet', $getDataShipmentToday->id_ultraviolet)
                            ->where('rapid_test_details.id', $getDataShipmentToday->id_rapid_test_detail)
                            ->where('rapid_test_details.id_ultraviolet', $getDataShipmentToday->id_ultraviolet)
                            ->whereNotIn('rapid_test_details.status_sack', [0, 10, 96, 97, 98, 99])
                            // ->where(DB::raw("DATE_FORMAT(shipment_details.created_at, '%Y-%m-%d')"), '=', $dateNow)
                            ->select('rapid_test_details.*')
                            ->first();
                        if ($dataRapidDetails) {
                            /* if ($dataRapidDetails->sack_weight_after_reprocess == null) {
                                $countTotalWeightToday += $dataRapidDetails->sack_weight;
                            } else {
                                $countTotalWeightToday += $dataRapidDetails->sack_weight;
                            } */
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
            if ($getDataShipmentYesterday) {
                foreach ($getDataShipmentYesterday as $key => $getDataShipmentYesterday) {
                    if ($getDataShipmentYesterday->id_rapid_test_detail != null) {
                        $dataRapidDetails = DB::table('shipment_details')
                            ->join('rapid_test_details', 'rapid_test_details.id', 'shipment_details.id_rapid_test_detail')
                            ->where('shipment_details.id_rapid_test_detail', $getDataShipmentYesterday->id_rapid_test_detail)
                            ->where('shipment_details.id_ultraviolet', $getDataShipmentYesterday->id_ultraviolet)
                            ->where('rapid_test_details.id', $getDataShipmentYesterday->id_rapid_test_detail)
                            ->where('rapid_test_details.id_ultraviolet', $getDataShipmentYesterday->id_ultraviolet)
                            ->whereNotIn('rapid_test_details.status_sack', [0, 10, 96, 97, 98, 99])
                            //->where(DB::raw("DATE_FORMAT(shipment_details.created_at, '%Y-%m-%d')"), '<', $dateYesterday)
                            ->select('rapid_test_details.*')
                            ->first();
                        if ($dataRapidDetails) {
                            /* if ($dataRapidDetails->sack_weight_after_reprocess == null) {
                                $countTotalWeightYesterday += $dataRapidDetails->sack_weight;
                            } else {
                                $countTotalWeightYesterday += $dataRapidDetails->sack_weight;
                            } */
                            $countTotalWeightYesterday += $dataRapidDetails->sack_weight;
                        }
                    } else {
                        $countTotalWeightYesterday += DB::table('shipment_details')
                            ->join('plug_sample_details', 'plug_sample_details.id', 'shipment_details.id_plug_sample_detail')
                            ->where('shipment_details.id_plug_sample_detail', $getDataShipmentYesterday->id_plug_sample_detail)
                            ->where('shipment_details.id_ultraviolet', $getDataShipmentYesterday->id_ultraviolet)
                            ->where('plug_sample_details.id', $getDataShipmentYesterday->id_plug_sample_detail)
                            ->where('plug_sample_details.id_ultraviolet', $getDataShipmentYesterday->id_ultraviolet)
                            //->where(DB::raw("DATE_FORMAT(shipment_details.created_at, '%Y-%m-%d')"), '<', $dateYesterday)
                            ->pluck('plug_sample_details.hasil_sampel')
                            ->first();
                    }
                }
                $getWeightShipmentYesterday = $countTotalWeightYesterday;
            }
            if ($getDataShipmentBeforeToday) {
                foreach ($getDataShipmentBeforeToday as $key => $getDataShipmentBeforeToday) {
                    if ($getDataShipmentBeforeToday->id_rapid_test_detail != null) {
                        $dataRapidDetails = DB::table('shipment_details')
                            ->join('rapid_test_details', 'rapid_test_details.id', 'shipment_details.id_rapid_test_detail')
                            ->where('shipment_details.id_rapid_test_detail', $getDataShipmentBeforeToday->id_rapid_test_detail)
                            ->where('shipment_details.id_ultraviolet', $getDataShipmentBeforeToday->id_ultraviolet)
                            ->where('rapid_test_details.id', $getDataShipmentBeforeToday->id_rapid_test_detail)
                            ->where('rapid_test_details.id_ultraviolet', $getDataShipmentBeforeToday->id_ultraviolet)
                            ->whereNotIn('rapid_test_details.status_sack', [0, 10, 96, 97, 98, 99])
                            //->where(DB::raw("DATE_FORMAT(shipment_details.created_at, '%Y-%m-%d')"), '<', $dateNow)
                            ->select('rapid_test_details.*')
                            ->first();
                        if ($dataRapidDetails) {
                            /* if ($dataRapidDetails->sack_weight_after_reprocess == null) {
                                $countTotalWeightBeforeToday += $dataRapidDetails->sack_weight;
                            } else {
                                $countTotalWeightBeforeToday += $dataRapidDetails->sack_weight;
                            } */
                            $countTotalWeightBeforeToday += $dataRapidDetails->sack_weight;
                        }
                    } else {
                        $countTotalWeightBeforeToday += DB::table('shipment_details')
                            ->join('plug_sample_details', 'plug_sample_details.id', 'shipment_details.id_plug_sample_detail')
                            ->where('shipment_details.id_plug_sample_detail', $getDataShipmentBeforeToday->id_plug_sample_detail)
                            ->where('shipment_details.id_ultraviolet', $getDataShipmentBeforeToday->id_ultraviolet)
                            ->where('plug_sample_details.id', $getDataShipmentBeforeToday->id_plug_sample_detail)
                            ->where('plug_sample_details.id_ultraviolet', $getDataShipmentBeforeToday->id_ultraviolet)
                            //->where(DB::raw("DATE_FORMAT(shipment_details.created_at, '%Y-%m-%d')"), '<', $dateNow)
                            ->pluck('plug_sample_details.hasil_sampel')
                            ->first();
                    }
                }
                $getWeightShipmentBeforeToday = $countTotalWeightBeforeToday;
            }
            $getDateUltraviolet = date('Y-m-d', strtotime($dataUltraviolet->created_at));
            if ($dateNow == $getDateUltraviolet) {
                $sumNettoYesterday = $getNettoUltravioletBeforeToday - $getWeightShipmentYesterday + ($getWeightMushroomYesterday - $getWeightMushroomBeforeToday) + ($dataSamplingYesterday - $dataSamplingBeforeToday);
                $sumNettoToday = $sumNettoYesterday + $getNettoUltravioletToday - $getWeightShipmentToday + ($getWeightMushroomYesterday - $getWeightMushroomBeforeToday) + ($dataSamplingYesterday - $dataSamplingBeforeToday);
            } else if ($dateNow >= $getDateUltraviolet) {
                $sumNettoYesterday = $getNettoUltravioletBeforeToday - $getWeightShipmentBeforeToday - ($getWeightMushroomYesterday + $getWeightMushroomBeforeToday) - ($dataSamplingYesterday + $dataSamplingBeforeToday);
                $sumNettoToday = $sumNettoYesterday + $getNettoUltravioletToday - $getWeightShipmentToday;
            } else if ($dateNow <= $getDateUltraviolet) {
                $sumNettoYesterday = $getNettoUltravioletBeforeToday - $getNettoUltravioletYesterday - $getWeightShipmentYesterday + ($getWeightMushroomYesterday - $getWeightMushroomBeforeToday) + ($dataSamplingYesterday - $dataSamplingBeforeToday);
                $sumNettoToday = $sumNettoYesterday + $getNettoUltravioletToday - $getWeightShipmentToday;
            }
            $countAllTotalWeight += $sumNettoYesterday;
            $sumAllNettoUltravioletToday += $getNettoUltravioletToday;
            $sumAllNettoSampleToday += $dataSamplingToday;
            $sumAllNettoMushroomToday += $getWeightMushroomToday;
            $sumAllNettoShipmentToday += $getWeightShipmentToday;
            $sumAllLastNettoUltravioletToday += $sumNettoToday - $dataSamplingToday - $getWeightMushroomToday;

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
                'in_sample_today' => floatval($dataSamplingToday),
                'in_mushroom_today' => floatval($getWeightMushroomToday),
                'in_shipment_today' => floatval($getWeightShipmentToday),
                'shrink_shipment_today' => 0,
                'total_shipment_today' => 0,
                'last_netto_today' => floatval($sumNettoToday - $dataSamplingToday - $getWeightMushroomToday),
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
                // 'reject_ultraviolet_today' => 0,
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
            'sumAllNettoSampleToday' => number_format($sumAllNettoSampleToday, 2),
            'sumAllNettoMushroomToday' => number_format($sumAllNettoMushroomToday, 2),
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
