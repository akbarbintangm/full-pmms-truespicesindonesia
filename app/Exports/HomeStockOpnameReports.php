<?php

namespace App\Exports;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Schema;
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
            ->select('labels.id', 'labels.id_bahan_baku', 'labels.created_at', 'raw_materials.nama_bahan_baku', 'raw_materials.kode_bahan_baku')
            // ->where(DB::raw("DATE_FORMAT(labels.created_at, '%Y-%m-%d')"), '=', $dateNow)
            ->groupBy('labels.id_bahan_baku')
            ->get()
            ->count();
        // Formula Raw Material
        for ($c = 8; $c <= $dataIncoming + 7; $c++) {
            $sheet->setCellValue('N' . $c, '=B' . $c . '+' . 'C' . $c . '-' . 'D' . $c . '');
        }
        $sheet->setCellValue('B' . $dataIncoming + 8, '=SUM(B8:B' . $dataIncoming + 7 . ')');
        $sheet->setCellValue('C' . $dataIncoming + 8, '=SUM(C8:C' . $dataIncoming + 7 . ')');
        $sheet->setCellValue('D' . $dataIncoming + 8, '=SUM(D8:D' . $dataIncoming + 7 . ')');
        $sheet->setCellValue('E' . $dataIncoming + 8, '=SUM(E8:E' . $dataIncoming + 7 . ')');
        $sheet->setCellValue('F' . $dataIncoming + 8, '=SUM(F8:F' . $dataIncoming + 7 . ')');
        $sheet->setCellValue('N' . $dataIncoming + 8, '=SUM(N8:N' . $dataIncoming + 7 . ')');

        // Formula Finish Goods
        $dataUltraviolet = DB::table('ultraviolets')
            ->select('ultraviolets.id', 'ultraviolets.created_at', 'ultraviolets.produk_bahan_baku')
            ->where('ultraviolets.status_sorting', 1)
            ->whereIn('ultraviolets.status_ultraviolet', [0, 1, 92, 93, 95])
            // ->where(DB::raw("DATE_FORMAT(ultraviolets.created_at, '%Y-%m-%d')"), '=', $dateNow)
            ->groupBy('ultraviolets.produk_bahan_baku')
            ->get()
            ->count();

        $sheet->getRowDimension($dataIncoming + 10)->setRowHeight(43);

        for ($c = $dataIncoming + 12; $c <= $dataUltraviolet + 31; $c++) {
            $sheet->setCellValue('N' . $c, '=B' . $c . '+' . 'J' . $c . '-' . 'K' . $c . '');
        }
        $sheet->setCellValue('B' . $dataUltraviolet + 32, '=SUM(B' . $dataIncoming + 12 . ':B' . $dataUltraviolet + 31 . ')');
        $sheet->setCellValue('G' . $dataUltraviolet + 32, '=SUM(G' . $dataIncoming + 12 . ':G' . $dataUltraviolet + 31 . ')');
        $sheet->setCellValue('J' . $dataUltraviolet + 32, '=SUM(J' . $dataIncoming + 12 . ':J' . $dataUltraviolet + 31 . ')');
        $sheet->setCellValue('K' . $dataUltraviolet + 32, '=SUM(K' . $dataIncoming + 12 . ':K' . $dataUltraviolet + 31 . ')');
        $sheet->setCellValue('N' . $dataUltraviolet + 32, '=SUM(N' . $dataIncoming + 12 . ':N' . $dataUltraviolet + 31 . ')');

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

        $dataIncoming = DB::table('labels')
            ->join('label_details', 'label_details.id_label', 'labels.id')
            ->join('raw_materials', 'raw_materials.id', 'labels.id_bahan_baku')
            ->select('labels.id', 'labels.id_bahan_baku', 'labels.created_at', 'raw_materials.nama_bahan_baku', 'raw_materials.kode_bahan_baku')
            // ->where(DB::raw("DATE_FORMAT(labels.created_at, '%Y-%m-%d')"), '=', $dateNow)
            ->groupBy('labels.id_bahan_baku')
            ->get();

        $dataUltraviolet = DB::table('ultraviolets')
            ->select('ultraviolets.id', 'ultraviolets.created_at', 'ultraviolets.produk_bahan_baku')
            ->where('ultraviolets.status_sorting', 1)
            ->whereIn('ultraviolets.status_ultraviolet', [0, 1, 92, 93, 95])
            // ->where(DB::raw("DATE_FORMAT(ultraviolets.created_at, '%Y-%m-%d')"), '=', $dateNow)
            ->groupBy('ultraviolets.produk_bahan_baku')
            ->get();

        foreach ($dataIncoming as $keys => $dataIncoming) {
            $sumNettoBefore = DB::table('label_details')
                ->join('labels', 'labels.id', 'label_details.id_label')
                ->where('labels.id_bahan_baku', $dataIncoming->id_bahan_baku)
                ->where(DB::raw("DATE_FORMAT(label_details.created_at, '%Y-%m-%d')"), '<', $dateNow)
                ->select('label_details.berat_netto')
                ->sum('label_details.berat_netto');
                // ->orderBy(floatval('label_details.created_at'), 'desc');
            $sumSampleBefore = DB::table('labels')
                ->where('id_bahan_baku', $dataIncoming->id_bahan_baku)
                ->where(DB::raw("DATE_FORMAT(created_at, '%Y-%m-%d')"), '<', $dateNow)
                ->select('berat_sampel')
                ->sum('berat_sampel');
            $sumNettoAfterSampleBefore = $sumNettoBefore;

            // Yesterday
            $sumNettoYesterday = DB::table('label_details')
                ->join('labels', 'labels.id', 'label_details.id_label')
                ->where('labels.id_bahan_baku', $dataIncoming->id_bahan_baku)
                ->where(DB::raw("DATE_FORMAT(label_details.created_at, '%Y-%m-%d')"), '=', $dateYesterday)
                ->select('label_details.berat_netto')
                ->sum('label_details.berat_netto');
                // ->orderBy('label_details.created_at', 'desc');
            $sumSampleYesterday = DB::table('labels')
                ->where('id_bahan_baku', $dataIncoming->id_bahan_baku)
                ->where(DB::raw("DATE_FORMAT(created_at, '%Y-%m-%d')"), '=', $dateYesterday)
                ->select('berat_sampel')
                ->sum('berat_sampel');
            $sumNettoAfterSampleYesterday = $sumNettoYesterday;
            $sumNettoTransferYesterday = DB::table('production_details')
                ->join('labels', 'labels.id', 'production_details.id_label')
                ->where('labels.id_bahan_baku', $dataIncoming->id_bahan_baku)
                ->where(DB::raw("DATE_FORMAT(production_details.created_at, '%Y-%m-%d')"), '<=', $dateYesterday)
                ->select('production_details.berat_netto_tf')
                ->sum('production_details.berat_netto_tf');
                // ->orderBy(floatval('production_details.created_at'), 'desc');
            $nettoTransferYesterday = $sumNettoTransferYesterday;
            $lastNettoRawYesterday = $sumNettoAfterSampleBefore - $nettoTransferYesterday;

            // dd($sumNettoAfterSampleBefore, $nettoTransferYesterday);

            // Today
            $sumNettoToday = DB::table('label_details')
                ->join('labels', 'labels.id', 'label_details.id_label')
                ->where('labels.id_bahan_baku', $dataIncoming->id_bahan_baku)
                ->where(DB::raw("DATE_FORMAT(label_details.created_at, '%Y-%m-%d')"), '=', $dateNow)
                ->select('label_details.berat_netto')
                ->sum('label_details.berat_netto');
            $sumSampleToday = DB::table('labels')
                ->where('id_bahan_baku', $dataIncoming->id_bahan_baku)
                ->where(DB::raw("DATE_FORMAT(created_at, '%Y-%m-%d')"), '=', $dateNow)
                ->select('berat_sampel')
                ->sum('berat_sampel');
            $sumNettoAfterSampleToday = $sumNettoToday;
            $sumNettoTransferToday = DB::table('production_details')
                ->join('labels', 'labels.id', 'production_details.id_label')
                ->where('labels.id_bahan_baku', $dataIncoming->id_bahan_baku)
                ->where(DB::raw("DATE_FORMAT(production_details.created_at, '%Y-%m-%d')"), '=', $dateNow)
                ->select('production_details.berat_netto_tf')
                ->sum('production_details.berat_netto_tf');
            $nettoTransferToday = $sumNettoTransferToday;
            $sumShrinkTransferToday = DB::table('production_details')
                ->join('labels', 'labels.id', 'production_details.id_label')
                ->where('labels.id_bahan_baku', $dataIncoming->id_bahan_baku)
                ->where(DB::raw("DATE_FORMAT(production_details.created_at, '%Y-%m-%d')"), '=', $dateNow)
                ->select('production_details.susut')
                ->sum('production_details.susut');
            $shrinkTransferToday = $sumShrinkTransferToday;
            $sumNettoCleanTransferToday = DB::table('production_details')
                ->join('labels', 'labels.id', 'production_details.id_label')
                ->where('labels.id_bahan_baku', $dataIncoming->id_bahan_baku)
                ->where(DB::raw("DATE_FORMAT(production_details.created_at, '%Y-%m-%d')"), '=', $dateNow)
                ->select('production_details.berat_bersih')
                ->sum('production_details.berat_bersih');
            $nettoCleanTransferToday = $sumNettoCleanTransferToday;
            $lastNettoRawToday = $sumNettoAfterSampleBefore + $sumNettoAfterSampleToday - $nettoTransferToday;
            $totalAllRaw += $lastNettoRawToday;
            array_push($dataArrayLabelRaw, [
                'key' => $keys + 1,
                'product' => $dataIncoming->nama_bahan_baku,
                'stock_netto_incoming_before' => doubleval($lastNettoRawYesterday),
                'stock_netto_incoming_today' => doubleval($sumNettoAfterSampleToday),
                'netto_transfer_today' => doubleval($nettoTransferToday),
                'shrink_transfer_today' => doubleval($shrinkTransferToday),
                'netto_clean_transfer_today' => doubleval($nettoCleanTransferToday),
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
        foreach ($dataUltraviolet as $keys => $dataUltraviolet) {
            $sumNettoUltravioletYesterday = DB::table('ultraviolets')
                ->where('ultraviolets.produk_bahan_baku', $dataUltraviolet->produk_bahan_baku)
                ->where(DB::raw("DATE_FORMAT(ultraviolets.created_at, '%Y-%m-%d')"), '<=', $dateNow)
                ->select('ultraviolets.berat_netto_ultraviolet')
                ->sum('ultraviolets.berat_netto_ultraviolet');
            $sumFinishGoodsToday = DB::table('ultraviolets')
                ->where('ultraviolets.produk_bahan_baku', $dataUltraviolet->produk_bahan_baku)
                ->where(DB::raw("DATE_FORMAT(ultraviolets.created_at, '%Y-%m-%d')"), '=', $dateNow)
                ->select('ultraviolets.berat_netto_ultraviolet')
                ->sum('ultraviolets.berat_netto_ultraviolet');
            $checkUltravioletInShipment = DB::table('shipment_details')
                ->where('id_ultraviolet', $dataUltraviolet->id)
                ->select('*')
                ->first();
            if ($checkUltravioletInShipment) {
                $getDataRackingForShipment = DB::table('racking_details')
                    ->join('rackings', 'rackings.id', 'racking_details.id_racking')
                    ->join('plug_sample_details', 'plug_sample_details.id', 'racking_details.id_plug_sample_detail')
                    ->join('shipment_details', 'shipment_details.id_racking_details', 'racking_details.id')
                    ->select('racking_details.*')
                    ->where('shipment_details.id_ultraviolet', $dataUltraviolet->id)
                    ->get();
                foreach ($getDataRackingForShipment as $key => $getDataRackingForShipment) {
                    if ($getDataRackingForShipment->id_rapid_test_detail != null) {
                        $dataRapidDetails = DB::table('rapid_test_details')
                            ->join('plug_sample_details', 'plug_sample_details.id', 'rapid_test_details.id_plug_sample_detail')
                            ->where('rapid_test_details.id', $getDataRackingForShipment->id_rapid_test_detail)
                            ->where('rapid_test_details.id_ultraviolet', $getDataRackingForShipment->id_ultraviolet)
                            ->select('rapid_test_details.*')
                            ->first();
                        if ($dataRapidDetails->sack_weight_after_reprocess != null) {
                            $countTotalWeight += $dataRapidDetails->sack_weight_after_reprocess;
                        } else {
                            $countTotalWeight += $dataRapidDetails->sack_weight;
                        }
                    } else {
                        $countTotalWeight += DB::table('plug_sample_details')
                            ->where('plug_sample_details.id', $getDataRackingForShipment->id_plug_sample_detail)
                            ->where('plug_sample_details.id_ultraviolet', $getDataRackingForShipment->id_ultraviolet)
                            ->pluck('plug_sample_details.hasil_sampel')
                            ->first();
                    }
                }
                $sumShipmentToday = $countTotalWeight;
            } else {
                $sumShipmentToday = 0;
            }
            $lastNettoUltravioletToday = $sumNettoUltravioletYesterday - $sumFinishGoodsToday - $sumShipmentToday;
            $totalAllUltraviolet += $lastNettoUltravioletToday;
            array_push($dataArrayUltraviolet, [
                'key' => $keys + 1,
                'product' => $dataUltraviolet->produk_bahan_baku,
                'stock_netto_incoming_before' => doubleval($sumNettoUltravioletYesterday),
                'stock_netto_incoming_today' => 0,
                'netto_transfer_today' => 0,
                'shrink_transfer_today' => 0,
                'netto_clean_transfer_today' => 0,
                'finish_goods_ultraviolet_today' => doubleval($sumFinishGoodsToday),
                'reject_ultraviolet_today' => 0,
                'shrink_ultraviolet_today' => 0,
                'total_ultraviolet_today' => doubleval($sumFinishGoodsToday),
                'in_shipment_today' => doubleval($sumShipmentToday),
                'shrink_shipment_today' => 0,
                'total_shipment_today' => 0,
                'last_netto_today' => doubleval($lastNettoUltravioletToday),
                'code' => 1,
            ]);
        }
        return view('report.home-stock-opname', [
            'date' => $dateNow,
            'totalAllRaw' => number_format($totalAllRaw, 2),
            'totalAllUltraviolet' => number_format($totalAllUltraviolet, 2),
            'dataArrayLabelRaw' => $dataArrayLabelRaw,
            'dataArrayUltraviolet' => $dataArrayUltraviolet,
        ])
            ->with('dataArrayLabelRaw', json_encode($dataArrayLabelRaw, true))
            ->with('dataArrayUltraviolet', json_encode($dataArrayUltraviolet, true));
    }
}
