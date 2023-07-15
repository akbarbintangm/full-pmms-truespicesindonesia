<?php

namespace App\Exports;

use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class ProductionReportsByLine implements FromView, WithStyles
{
    use Exportable;

    public function share_line(int $share_line)
    {
        $this->share_line = $share_line;

        return $this;
    }

    public function label(string $label)
    {
        $this->label = $label;

        return $this;
    }

    public function production(string $production)
    {
        $this->production = $production;

        return $this;
    }

    public function shift(string $shift)
    {
        $this->shift = $shift;

        return $this;
    }

    public function supervisor(string $supervisor)
    {
        $this->supervisor = $supervisor;

        return $this;
    }

    public function line(string $line)
    {
        $this->line = $line;

        return $this;
    }

    public function styles(Worksheet $sheet)
    {
        $getLineIDName = DB::table('lines')
            ->where('line', $this->line)
            ->pluck('lines.line')
            ->first();


        $count_product = DB::table('sortings')
            ->join('share_lines', 'share_lines.id', '=', 'sortings.id_share_line')
            ->where('sortings.id_production', $this->production)
            ->where('sortings.id_label', $this->label)
            ->whereIn('sortings.status_sorting', [1])
            ->whereNotIn('sortings.status', [92, 93, 94, 95, 96, 97, 98, 99])
            ->where('share_lines.line', $getLineIDName)
            ->where('share_lines.shift', '=', $this->shift)
            ->where('share_lines.id_supervisor', '=', $this->supervisor)
            ->count();

        $count_byproduct = DB::table('sortings')
            ->join('share_lines', 'share_lines.id', '=', 'sortings.id_share_line')
            ->where('sortings.id_production', $this->production)
            ->where('sortings.id_label', $this->label)
            ->whereIn('sortings.status_sorting', [0])
            ->whereNotIn('sortings.status', [92, 93, 94, 95, 96, 97, 98, 99])
            ->where('share_lines.line', $getLineIDName)
            ->where('share_lines.shift', '=', $this->shift)
            ->where('share_lines.id_supervisor', '=', $this->supervisor)
            ->count();

        for ($c = 21; $c <= 20 + $count_product; $c++) {
            $sheet->setCellValue('D' . $c, '=(C' . $c . '/B19)');
            $sheet->getStyle('D' . $c)->getNumberFormat()->setFormatCode('0.00%');
        }

        $sheet->setCellValue('D' . 21 + $count_product, '=SUM(D' . 21 . ':D' . 20 + $count_product . ')');
        $sheet->getStyle('D' . 21 + $count_product)->getNumberFormat()->setFormatCode('0.00%');

        for ($d = 23 + $count_product; $d <= 22 + $count_product + $count_byproduct; $d++) {
            $sheet->setCellValue('D' . $d, '=(C' . $d . '/B19)');
            $sheet->setCellValue('D' . $d + 2, '=(C' . $d + 2 . '/B19)');
            $sheet->getStyle('D' . $d)->getNumberFormat()->setFormatCode('0.00%');
            $sheet->getStyle('D' . $d + 2)->getNumberFormat()->setFormatCode('0.00%');

        }

        $sheet->setCellValue('D' . 23 + $count_product + $count_byproduct, '=SUM(D' . 23 + $count_product . ':D' . 22 + $count_product + $count_byproduct . ')');
        $sheet->getStyle('D' . 23 + $count_product + $count_byproduct)->getNumberFormat()->setFormatCode('0.00%');
        $sheet->setCellValue('C' . 24 + $count_product + $count_byproduct, '=B19-(C' . 21 + $count_product . '+C' . 23 + $count_product + $count_byproduct.')');

        // $sheet->setCellValue('D' . 24 + $count_product + $count_byproduct, '=(C' . 24 + $count_product + $count_byproduct . '/B19)*100)');
        // SUSUT

        // dd(24 + $count_product + $count_byproduct);
        // dd(22 + $count_product + $count_byproduct);

        $sheet
            ->getStyle('A1')
            ->getFont()
            ->setBold(true)
            ->setSize('18');
        // Header
        $sheet
            ->getStyle('A3')
            ->getFont()
            ->setBold(true)
            ->setSize('12');
        $sheet
            ->getStyle('A4')
            ->getFont()
            ->setBold(true)
            ->setSize('12');
        $sheet
            ->getStyle('A5')
            ->getFont()
            ->setBold(true)
            ->setSize('12');
        $sheet
            ->getStyle('A6')
            ->getFont()
            ->setBold(true)
            ->setSize('12');
        $sheet
            ->getStyle('D3')
            ->getFont()
            ->setBold(true)
            ->setSize('12');
        $sheet
            ->getStyle('D4')
            ->getFont()
            ->setBold(true)
            ->setSize('12');
        $sheet
            ->getStyle('D5')
            ->getFont()
            ->setBold(true)
            ->setSize('12');
        $sheet
            ->getStyle('D6')
            ->getFont()
            ->setBold(true)
            ->setSize('12');
        foreach (range('A', 'E') as $column) {
            $sheet->getColumnDimension($column)->setAutoSize(true);
        }

        $sheet->setTitle('PROD. NMSA - 1 | ' . date('d-m-Y'));

        return $sheet;
    }

    public function view(): View
    {
        $getLineIDName = DB::table('lines')
            ->where('line', $this->line)
            ->pluck('lines.line')
            ->first();
        $labels = DB::table('labels')
            ->where('id', $this->label)
            ->select('labels.*')
            ->first();
        $production = DB::table('productions')
            ->where('id', $this->production)
            ->select('productions.*')
            ->first();
        $rawMaterials = DB::table('raw_materials')
            ->where('id', $labels->id_bahan_baku)
            ->select('raw_materials.*')
            ->first();
        $supplier = DB::table('suppliers')
            ->where('id', $labels->id_supplier)
            ->select('suppliers.*')
            ->first();
        $shift = DB::table('shifts')
            ->where('id', $this->shift)
            ->select('shifts.*')
            ->first();
        $supervisor = DB::table('users')
            ->where('id', $this->supervisor)
            ->select('users.*')
            ->first();
        /* $getDate = DB::table('share_lines')
            ->where('id_production', $this->production)
            ->where('id_label', $this->label)
            ->where('id_supervisor', $this->supervisor)
            ->where('shift', $this->shift)
            ->where('line', $getLineIDName)
            ->pluck('created_at')
            ->first(); */
        $getDate = DB::table('productions')->where('id', $this->production)->where('id_label', $this->label)->where('shift', $this->shift)->pluck('created_at')->first();
        $totalManPower = 0;
        $workHours = 0;
        $dataCrackingProduct = [];
        $dataCrackingProduct = array_fill_keys(array_keys($dataCrackingProduct), 0);
        /* Cracking */

        // $sumCrackingByLabelAndShift = DB::table('crackings')
        //     ->where('crackings.id_production', $this->production)
        //     ->where('crackings.id_label', $this->label)
        //     // ->where('crackings.no_bagian', $fetchSortings->no_bagian)
        //     ->pluck('crackings.berat_netto_cracking')
        //     ->first();
        // $sumCrackingByLabelAndShift = DB::table('crackings')
        //     ->join('productions', 'productions.id', 'crackings.id_production')
        //     ->join('labels', 'labels.id', 'crackings.id_label')
        //     ->join('shifts', 'shifts.id', 'productions.shift')
        //     ->where('crackings.id_production', $this->production)
        //     ->where('crackings.id_label', $this->label)
        //     ->where('productions.id', $this->production)
        //     ->where('productions.shift', $this->shift)
        //     ->where('labels.id', $this->label)
        //     ->pluck('crackings.berat_netto_cracking')
        //     ->sum();
        $sumCrackingByLabelAndShift = DB::table('sortings')
            ->join('label_details', 'label_details.no_bagian', 'sortings.no_bagian')
            ->join('crackings', 'crackings.no_bagian', 'sortings.no_bagian')
            ->where('sortings.id_share_line', $this->share_line)
            ->where('sortings.id_production', $this->production)
            ->where('sortings.id_label', $this->label)
            ->where('label_details.id_label', $this->label)
            ->where('crackings.id_production', $this->production)
            ->where('crackings.id_label', $this->label)
            ->pluck('crackings.berat_netto_cracking')
            // ->groupBy('crackings.no_bagian')
            ->first();
        $sumShrinkCrackingByLabelAndShift = DB::table('crackings')
            ->join('productions', 'productions.id', 'crackings.id_production')
            ->join('labels', 'labels.id', 'crackings.id_label')
            ->join('shifts', 'shifts.id', 'productions.shift')
            ->where('crackings.id_production', $this->production)
            ->where('crackings.id_label', $this->label)
            ->where('productions.id', $this->production)
            ->where('productions.shift', $this->shift)
            ->where('labels.id', $this->label)
            ->pluck('crackings.susut_cracking')
            ->sum();
        $totalSumCrackingByLabelAndShift = $sumCrackingByLabelAndShift + $sumShrinkCrackingByLabelAndShift;
        if (($sumCrackingByLabelAndShift && $sumShrinkCrackingByLabelAndShift) || $totalSumCrackingByLabelAndShift) {
            $calcPercents = number_format(($sumCrackingByLabelAndShift / $totalSumCrackingByLabelAndShift) * 100, 2);
            $calcForShrinkPercents = number_format(($sumShrinkCrackingByLabelAndShift / $totalSumCrackingByLabelAndShift) * 100, 2);
            $getCrackingByLabelAndShift = DB::table('crackings')
                ->join('productions', 'productions.id', 'crackings.id_production')
                ->join('labels', 'labels.id', 'crackings.id_label')
                ->join('shifts', 'shifts.id', 'productions.shift')
                ->join('raw_materials', 'raw_materials.id', 'labels.id_bahan_baku')
                ->where('crackings.id_production', $this->production)
                ->where('crackings.id_label', $this->label)
                ->where('productions.id', $this->production)
                ->where('productions.shift', $this->shift)
                ->where('labels.id', $this->label)
                ->select('crackings.*', 'raw_materials.nama_bahan_baku')
                ->first();
            array_push($dataCrackingProduct, [
                'number' => '',
                'product' => $getCrackingByLabelAndShift->nama_bahan_baku,
                'target' => '-',
                'netto' => $sumCrackingByLabelAndShift,
                'percent' => $calcPercents,
                'deviation' => '0%',
            ]);
        } else {
            $sumCrackingByLabelAndShift = 0;
            $totalSumCrackingByLabelAndShift = 0;
        }
        /* Sorting */
        $dataSortingProduct = [];
        $dataSortingProduct = array_fill_keys(array_keys($dataSortingProduct), 0);
        $dataSortingByProduct = [];
        $dataSortingByProduct = array_fill_keys(array_keys($dataSortingByProduct), 0);
        $subTotalProductNettoSorting = DB::table('sortings')
            ->join('share_lines', 'share_lines.id', 'sortings.id_share_line')
            // ->where('sortings.id_share_line', $this->share_line)
            ->where('sortings.id_production', $this->production)
            ->where('sortings.id_label', $this->label)
            ->whereIn('sortings.status_sorting', [1])
            ->whereNotIn('sortings.status', [92, 93, 94, 95, 96, 97, 98, 99])
            ->where('share_lines.line', $getLineIDName)
            ->where('share_lines.shift', $this->shift)
            ->where('share_lines.id_supervisor', $this->supervisor)
            ->pluck('sortings.berat_netto_sorting')
            ->sum();
        if ($subTotalProductNettoSorting) {
            $subTotalProductPercentSorting = number_format(($subTotalProductNettoSorting / $sumCrackingByLabelAndShift) * 100, 2);
        } else {
            $subTotalProductPercentSorting = number_format(0, 2);
        }
        $subTotalByProductNettoSorting = DB::table('sortings')
            ->join('share_lines', 'share_lines.id', 'sortings.id_share_line')
            // ->where('sortings.id_share_line', $this->share_line)
            ->where('sortings.id_production', $this->production)
            ->where('sortings.id_label', $this->label)
            ->whereIn('sortings.status_sorting', [0])
            ->whereNotIn('sortings.status', [92, 93, 94, 95, 96, 97, 98, 99])
            ->where('share_lines.line', $getLineIDName)
            ->where('share_lines.shift', $this->shift)
            ->where('share_lines.id_supervisor', $this->supervisor)
            ->pluck('sortings.berat_netto_sorting')
            ->sum();
        if ($subTotalByProductNettoSorting) {
            $subTotalByProductPercentSorting = number_format(($subTotalByProductNettoSorting / $sumCrackingByLabelAndShift) * 100, 2);
        } else {
            $subTotalByProductPercentSorting = number_format(0, 2);
        }
        if ($subTotalProductNettoSorting && $subTotalByProductNettoSorting) {
            $finalSumShrinkSorting = $sumCrackingByLabelAndShift - ($subTotalProductNettoSorting + $subTotalByProductNettoSorting);
            $calcPercentsShrinkSorting = number_format(($finalSumShrinkSorting / $sumCrackingByLabelAndShift) * 100, 2);
        } else {
            $finalSumShrinkSorting = number_format(0, 2);
            $calcPercentsShrinkSorting = number_format(0, 2);
        }
        $getDataSortingProduct = DB::table('sortings')
            ->join('share_lines', 'share_lines.id', 'sortings.id_share_line')
            // ->where('sortings.id_share_line', $this->share_line)
            ->where('sortings.id_production', $this->production)
            ->where('sortings.id_label', $this->label)
            ->whereIn('sortings.status_sorting', [1])
            ->whereNotIn('sortings.status', [92, 93, 94, 95, 96, 97, 98, 99])
            ->where('share_lines.line', $getLineIDName)
            ->where('share_lines.shift', $this->shift)
            ->where('share_lines.id_supervisor', $this->supervisor)
            ->select('sortings.*')
            ->groupBy('sortings.produk_bahan_baku')
            ->get();
        foreach ($getDataSortingProduct as $key => $getDataSortingProduct) {
            $sumTotalNettoSorting = DB::table('sortings')
                ->join('share_lines', 'share_lines.id', 'sortings.id_share_line')
                // ->where('sortings.id_share_line', $this->share_line)
                ->where('sortings.id_production', $this->production)
                ->where('sortings.id_label', $this->label)
                // ->where('sortings.no_bagian', $getDataSortingProduct->no_bagian)
                // ->where('sortings.no_urut', $getDataSortingProduct->no_urut)
                ->where('sortings.produk_bahan_baku', $getDataSortingProduct->produk_bahan_baku)
                ->where('sortings.status_sorting', 1)
                ->whereNotIn('sortings.status', [92, 93, 94, 95, 96, 97, 98, 99])
                ->where('share_lines.line', $getLineIDName)
                ->where('share_lines.shift', $this->shift)
                ->where('share_lines.id_supervisor', $this->supervisor)
                ->pluck('sortings.berat_netto_sorting')
                ->sum();
            $sumTotalShrinkSorting = DB::table('sortings')
                ->join('share_lines', 'share_lines.id', 'sortings.id_share_line')
                // ->where('sortings.id_share_line', $this->share_line)
                ->where('sortings.id_production', $this->production)
                ->where('sortings.id_label', $this->label)
                // ->where('sortings.no_bagian', $getDataSortingProduct->no_bagian)
                // ->where('sortings.no_urut', $getDataSortingProduct->no_urut)
                ->where('sortings.status_sorting', 1)
                ->whereNotIn('sortings.status', [92, 93, 94, 95, 96, 97, 98, 99])
                ->where('share_lines.line', $getLineIDName)
                ->where('share_lines.shift', $this->shift)
                ->where('share_lines.id_supervisor', $this->supervisor)
                ->pluck('sortings.susut_sorting')
                ->sum();
            $sumTotalShrinkRejectSorting = DB::table('sortings')
                ->join('share_lines', 'share_lines.id', 'sortings.id_share_line')
                // ->where('sortings.id_share_line', $this->share_line)
                ->where('sortings.id_production', $this->production)
                ->where('sortings.id_label', $this->label)
                // ->where('sortings.no_bagian', $getDataSortingProduct->no_bagian)
                // ->where('sortings.no_urut', $getDataSortingProduct->no_urut)
                ->where('sortings.status_sorting', 0)
                ->where('share_lines.line', $getLineIDName)
                ->where('share_lines.shift', $this->shift)
                ->where('share_lines.id_supervisor', $this->supervisor)
                ->pluck('sortings.berat_netto_sorting')
                ->sum();
            $finalSumSorting = $sumTotalShrinkSorting - $sumTotalShrinkRejectSorting;
            $calcForPercentSorting = $sumCrackingByLabelAndShift - $finalSumSorting;
            $calcPercentsSorting = number_format(($sumTotalNettoSorting / $sumCrackingByLabelAndShift) * 100, 2);
            array_push($dataSortingProduct, [
                'number' => $getDataSortingProduct->no_bagian,
                'product' => $getDataSortingProduct->produk_bahan_baku,
                'target' => '-',
                'netto' => $sumTotalNettoSorting,
                'percent' => $calcPercentsSorting,
                'deviation' => '0%',
            ]);
        }
        $getDataSortingByProduct = DB::table('sortings')
            ->join('share_lines', 'share_lines.id', 'sortings.id_share_line')
            // ->where('sortings.id_share_line', $this->share_line)
            ->where('sortings.id_production', $this->production)
            ->where('sortings.id_label', $this->label)
            ->whereIn('sortings.status_sorting', [0])
            ->whereNotIn('sortings.status', [92, 93, 94, 95, 96, 97, 98, 99])
            ->where('share_lines.line', $getLineIDName)
            ->where('share_lines.shift', $this->shift)
            ->where('share_lines.id_supervisor', $this->supervisor)
            ->select('sortings.*')
            ->groupBy('sortings.produk_bahan_baku')
            ->get();
        foreach ($getDataSortingByProduct as $key => $getDataSortingByProduct) {
            $sumTotalNettoSorting = DB::table('sortings')
                ->join('share_lines', 'share_lines.id', 'sortings.id_share_line')
                // ->where('sortings.id_share_line', $this->share_line)
                ->where('sortings.id_production', $this->production)
                ->where('sortings.id_label', $this->label)
                // ->where('sortings.no_bagian', $getDataSortingByProduct->no_bagian)
                // ->where('sortings.no_urut', $getDataSortingByProduct->no_urut)
                ->where('sortings.produk_bahan_baku', $getDataSortingByProduct->produk_bahan_baku)
                ->where('sortings.status_sorting', 0)
                ->whereNotIn('sortings.status', [92, 93, 94, 95, 96, 97, 98, 99])
                ->where('share_lines.line', $getLineIDName)
                ->where('share_lines.shift', $this->shift)
                ->where('share_lines.id_supervisor', $this->supervisor)
                ->pluck('sortings.berat_netto_sorting')
                ->sum();
            $sumTotalShrinkSorting = DB::table('sortings')
                ->join('share_lines', 'share_lines.id', 'sortings.id_share_line')
                // ->where('sortings.id_share_line', $this->share_line)
                ->where('sortings.id_production', $this->production)
                ->where('sortings.id_label', $this->label)
                // ->where('sortings.no_bagian', $getDataSortingByProduct->no_bagian)
                // ->where('sortings.no_urut', $getDataSortingByProduct->no_urut)
                ->where('sortings.status_sorting', 1)
                ->whereNotIn('sortings.status', [92, 93, 94, 95, 96, 97, 98, 99])
                ->where('share_lines.line', $getLineIDName)
                ->where('share_lines.shift', $this->shift)
                ->where('share_lines.id_supervisor', $this->supervisor)
                ->pluck('sortings.susut_sorting')
                ->sum();
            $sumTotalShrinkRejectSorting = DB::table('sortings')
                ->join('share_lines', 'share_lines.id', 'sortings.id_share_line')
                // ->where('sortings.id_share_line', $this->share_line)
                ->where('sortings.id_production', $this->production)
                ->where('sortings.id_label', $this->label)
                // ->where('sortings.no_bagian', $getDataSortingByProduct->no_bagian)
                // ->where('sortings.no_urut', $getDataSortingByProduct->no_urut)
                ->where('sortings.status_sorting', 0)
                ->whereNotIn('sortings.status', [92, 93, 94, 95, 96, 97, 98, 99])
                ->where('share_lines.line', $getLineIDName)
                ->where('share_lines.shift', $this->shift)
                ->where('share_lines.id_supervisor', $this->supervisor)
                ->pluck('sortings.berat_netto_sorting')
                ->sum();
            $finalSumSorting = $sumTotalShrinkSorting - $sumTotalShrinkRejectSorting;
            $calcForPercentSorting = $sumCrackingByLabelAndShift - $finalSumSorting;
            $calcPercentsSorting = number_format(($sumTotalNettoSorting / $sumCrackingByLabelAndShift) * 100, 2);
            array_push($dataSortingByProduct, [
                'number' => $getDataSortingByProduct->no_bagian,
                'product' => $getDataSortingByProduct->produk_bahan_baku,
                'target' => '-',
                'netto' => $sumTotalNettoSorting,
                'percent' => $calcPercentsSorting,
                'deviation' => '0%',
            ]);
        }
        /* Cutting */
        $dataCuttingProduct = [];
        $dataCuttingProduct = array_fill_keys(array_keys($dataCuttingProduct), 0);
        $dataCuttingByProduct = [];
        $dataCuttingByProduct = array_fill_keys(array_keys($dataCuttingByProduct), 0);
        $subTotalProductNettoCutting = null;
        $subTotalProductPercentCutting = null;
        $subTotalByProductNettoCutting = null;
        $subTotalByProductPercentCutting = null;
        $finalSumShrinkCutting = null;
        $calcPercentsShrinkCutting = null;
        $dataInputTotalWeightCutting = DB::table('sortings')
            ->join('share_lines', 'share_lines.id', 'sortings.id_share_line')
            // ->where('sortings.status_sorting',1)
            // ->where('sortings.id_share_line', $this->share_line)
            ->where('sortings.id_production', $this->production)
            ->where('sortings.id_label', $this->label)
            ->whereIn('sortings.status', [ /* 0, */1])
            ->whereNot('sortings.berat_bruto_sorting', 0)
            ->whereNot('sortings.berat_keranjang_sorting', 0)
            ->whereNot('sortings.berat_netto_sorting', 0)
            // ->whereNot('sortings.susut_sorting',null)
            ->whereNotIn('sortings.status', [99])
            ->where('share_lines.line', $getLineIDName)
            ->where('share_lines.shift', $this->shift)
            ->where('share_lines.id_supervisor', $this->supervisor)
            ->pluck('sortings.berat_netto_sorting')
            ->sum();
        if ($dataInputTotalWeightCutting) {
            $subTotalProductDustNettoCutting = DB::table('cuttings')
                ->join('share_lines', 'share_lines.id', 'cuttings.id_share_line')
                // ->where('cuttings.id_share_line', $this->share_line)
                ->where('cuttings.id_production', $this->production)
                ->where('cuttings.id_label', $this->label)
                ->whereIn('cuttings.status_sorting', [0])
                ->whereIn('cuttings.status', [5])
                ->whereNotIn('cuttings.status', [99])
                ->where('cuttings.produk_bahan_baku', 'LIKE', '%Debu Ayakan%')
                ->where('cuttings.finish_tracing', null)
                ->where('cuttings.reject_tracing', null)
                ->where('share_lines.line', $getLineIDName)
                ->where('share_lines.shift', $this->shift)
                ->where('share_lines.id_supervisor', $this->supervisor)
                ->pluck('cuttings.berat_netto_cutting')
                ->sum();
            $subTotalProductTracingNettoCutting = DB::table('cuttings')
                ->join('share_lines', 'share_lines.id', 'cuttings.id_share_line')
                // ->where('cuttings.id_share_line', $this->share_line)
                ->where('cuttings.id_production', $this->production)
                ->where('cuttings.id_label', $this->label)
                ->whereIn('cuttings.status_sorting', [1])
                ->whereIn('cuttings.status', [3, 4])
                ->whereNotIn('cuttings.status', [99])
                // ->whereNot('cuttings.status',[1,99])
                ->whereNot('cuttings.finish_tracing', null)
                ->whereNot('cuttings.reject_tracing', null)
                ->where('share_lines.line', $getLineIDName)
                ->where('share_lines.shift', $this->shift)
                ->where('share_lines.id_supervisor', $this->supervisor)
                ->pluck('cuttings.berat_netto_cutting')
                ->sum();
            $subTotalProductFinishNettoCutting = DB::table('cuttings')
                ->join('share_lines', 'share_lines.id', 'cuttings.id_share_line')
                // ->where('cuttings.id_share_line', $this->share_line)
                ->where('cuttings.id_production', $this->production)
                ->where('cuttings.id_label', $this->label)
                ->whereIn('cuttings.status_sorting', [1])
                ->whereIn('cuttings.status', [1, 3])
                ->whereNotIn('cuttings.status', [99])
                ->where('cuttings.finish_tracing', null)
                ->where('cuttings.reject_tracing', null)
                ->where('share_lines.line', $getLineIDName)
                ->where('share_lines.shift', $this->shift)
                ->where('share_lines.id_supervisor', $this->supervisor)
                ->pluck('cuttings.berat_netto_cutting')
                ->sum();
            if ($subTotalProductDustNettoCutting || $subTotalProductTracingNettoCutting || $subTotalProductFinishNettoCutting) {
                $subTotalProductNettoCutting = $subTotalProductDustNettoCutting + $subTotalProductTracingNettoCutting + $subTotalProductFinishNettoCutting;
                $subTotalProductPercentCutting = number_format(($subTotalProductNettoCutting / $dataInputTotalWeightCutting) * 100, 2);
            } else {
                $subTotalProductNettoCutting = 0;
                $subTotalProductPercentCutting = number_format(0, 2);
            }
            $subTotalByProductNettoCutting = DB::table('cuttings')
                ->join('share_lines', 'share_lines.id', 'cuttings.id_share_line')
                // ->where('cuttings.id_share_line', $this->share_line)
                ->where('cuttings.id_production', $this->production)
                ->where('cuttings.id_label', $this->label)
                ->where('cuttings.status_sorting', 0)
                ->whereNotIn('cuttings.status', [99])
                // ->whereIn('cuttings.status',[3,6,99])
                ->where('cuttings.finish_tracing', null)
                ->where('cuttings.reject_tracing', null)
                ->whereNot('cuttings.produk_bahan_baku', 'LIKE', '%Debu Ayakan%')
                ->where('share_lines.line', $getLineIDName)
                ->where('share_lines.shift', $this->shift)
                ->where('share_lines.id_supervisor', $this->supervisor)
                ->pluck('cuttings.berat_netto_cutting')
                ->sum();
            if ($subTotalByProductNettoCutting) {
                $subTotalByProductPercentCutting = number_format(($subTotalByProductNettoCutting / $dataInputTotalWeightCutting) * 100, 2);
            } else {
                $subTotalByProductPercentCutting = number_format(0, 2);
            }
            if (($subTotalProductDustNettoCutting || $subTotalProductTracingNettoCutting || $subTotalProductFinishNettoCutting) && $subTotalByProductNettoCutting) {
                $finalSumShrinkCutting = $dataInputTotalWeightCutting - ($subTotalProductNettoCutting + $subTotalByProductNettoCutting);
                $calcPercentsShrinkCutting = number_format(($finalSumShrinkCutting / $dataInputTotalWeightCutting) * 100, 2);
            } else {
                $finalSumShrinkCutting = number_format(0, 2);
                $calcPercentsShrinkCutting = number_format(0, 2);
            }
            $getDataCuttingTracingProduct = DB::table('cuttings')
                ->join('share_lines', 'share_lines.id', 'cuttings.id_share_line')
                // ->where('cuttings.id_share_line', $this->share_line)
                ->where('cuttings.id_production', $this->production)
                ->where('cuttings.id_label', $this->label)
                ->whereIn('cuttings.status_sorting', [1])
                // ->whereIn('cuttings.status',[3,4])
                ->whereNotIn('cuttings.status', [99])
                ->whereNot('cuttings.finish_tracing', null)
                ->whereNot('cuttings.reject_tracing', null)
                // ->whereNot('cuttings.total_reproses','>=',1)
                ->where('share_lines.line', $getLineIDName)
                ->where('share_lines.shift', $this->shift)
                ->where('share_lines.id_supervisor', $this->supervisor)
                ->select('cuttings.*')
                ->groupBy('cuttings.produk_bahan_baku')
                ->get();
            foreach ($getDataCuttingTracingProduct as $key => $getDataCuttingTracingProduct) {
                $sumTotalNettoCutting = DB::table('cuttings')
                    ->join('share_lines', 'share_lines.id', 'cuttings.id_share_line')
                    // ->where('cuttings.id_share_line', $this->share_line)
                    ->where('cuttings.id_production', $this->production)
                    ->where('cuttings.id_label', $this->label)
                    // ->where('cuttings.no_bagian', $getDataCuttingTracingProduct->no_bagian)
                    // ->where('cuttings.no_urut', $getDataCuttingTracingProduct->no_urut)
                    ->where('cuttings.produk_bahan_baku', $getDataCuttingTracingProduct->produk_bahan_baku)
                    ->where('cuttings.status_sorting', 1)
                    ->whereNot('cuttings.finish_tracing', null)
                    ->whereNot('cuttings.reject_tracing', null)
                    ->whereNotIn('cuttings.status', [5])
                    ->whereNotIn('cuttings.status', [99])
                    ->where('share_lines.line', $getLineIDName)
                    ->where('share_lines.shift', $this->shift)
                    ->where('share_lines.id_supervisor', $this->supervisor)
                    ->pluck('cuttings.berat_netto_cutting')
                    ->sum();
                $sumTotalShrinkCutting = DB::table('cuttings')
                    ->join('share_lines', 'share_lines.id', 'cuttings.id_share_line')
                    // ->where('cuttings.id_share_line', $this->share_line)
                    ->where('cuttings.id_production', $this->production)
                    ->where('cuttings.id_label', $this->label)
                    // ->where('cuttings.no_bagian', $getDataCuttingTracingProduct->no_bagian)
                    // ->where('cuttings.no_urut', $getDataCuttingTracingProduct->no_urut)
                    ->where('cuttings.status_sorting', 1)
                    ->where('cuttings.finish_tracing', null)
                    ->where('cuttings.reject_tracing', null)
                    ->whereNotIn('cuttings.status', [4, 5])
                    ->whereNotIn('cuttings.status', [99])
                    ->where('share_lines.line', $getLineIDName)
                    ->where('share_lines.shift', $this->shift)
                    ->where('share_lines.id_supervisor', $this->supervisor)
                    ->pluck('cuttings.susut_cutting')
                    ->sum();
                $sumTotalShrinkRejectCutting = DB::table('cuttings')
                    ->join('share_lines', 'share_lines.id', 'cuttings.id_share_line')
                    // ->where('cuttings.id_share_line', $this->share_line)
                    ->where('cuttings.id_production', $this->production)
                    ->where('cuttings.id_label', $this->label)
                    // ->where('cuttings.no_bagian', $getDataCuttingTracingProduct->no_bagian)
                    // ->where('cuttings.no_urut', $getDataCuttingTracingProduct->no_urut)
                    ->where('cuttings.status_sorting', 0)
                    ->where('cuttings.finish_tracing', null)
                    ->where('cuttings.reject_tracing', null)
                    ->whereNotIn('cuttings.status', [4, 5])
                    ->whereNotIn('cuttings.status', [99])
                    ->where('share_lines.line', $getLineIDName)
                    ->where('share_lines.shift', $this->shift)
                    ->where('share_lines.id_supervisor', $this->supervisor)
                    ->pluck('cuttings.berat_netto_cutting')
                    ->sum();
                $sumTotalShrinkDustCutting = DB::table('cuttings')
                    ->join('share_lines', 'share_lines.id', 'cuttings.id_share_line')
                    // ->where('cuttings.id_share_line', $this->share_line)
                    ->where('cuttings.id_production', $this->production)
                    ->where('cuttings.id_label', $this->label)
                    // ->where('cuttings.no_bagian', $getDataCuttingTracingProduct->no_bagian)
                    // ->where('cuttings.no_urut', $getDataCuttingTracingProduct->no_urut)
                    // ->where('cuttings.status_sorting',0)
                    ->whereIn('cuttings.status', [3, 5])
                    ->whereNotIn('cuttings.status', [99])
                    ->where('cuttings.finish_tracing', null)
                    ->where('cuttings.reject_tracing', null)
                    ->where('share_lines.line', $getLineIDName)
                    ->where('share_lines.shift', $this->shift)
                    ->where('share_lines.id_supervisor', $this->supervisor)
                    ->pluck('cuttings.berat_netto_cutting')
                    ->sum();
                $finalSumCutting = $sumTotalShrinkCutting - $sumTotalShrinkRejectCutting - $sumTotalShrinkDustCutting;
                $dataInputTotalWeightCutting = DB::table('sortings')
                    ->join('share_lines', 'share_lines.id', 'sortings.id_share_line')
                    // ->where('sortings.id_share_line', $this->share_line)
                    ->where('sortings.id_production', $this->production)
                    ->where('sortings.id_label', $this->label)
                    // ->where('sortings.no_bagian', $getDataCuttingTracingProduct->no_bagian)
                    // // ->where('sortings.no_urut', $getDataCuttingTracingProduct->no_urut)
                    ->whereIn('sortings.status', [1])
                    ->whereNotIn('sortings.status', [99])
                    ->where('share_lines.line', $getLineIDName)
                    ->where('share_lines.shift', $this->shift)
                    ->where('share_lines.id_supervisor', $this->supervisor)
                    ->pluck('sortings.berat_netto_sorting')
                    ->sum();
                $calcForPercentCutting = $dataInputTotalWeightCutting - $finalSumCutting;
                $calcPercentsCutting = number_format(($sumTotalNettoCutting / $dataInputTotalWeightCutting) * 100, 2);
                array_push($dataCuttingProduct, [
                    'number' => $getDataCuttingTracingProduct->no_bagian,
                    'product' => $getDataCuttingTracingProduct->produk_bahan_baku,
                    'target' => '-',
                    'netto' => $sumTotalNettoCutting,
                    'percent' => $calcPercentsCutting,
                    'deviation' => '0%',
                ]);
            }
            $getDataCuttingProduct = DB::table('cuttings')
                ->join('share_lines', 'share_lines.id', 'cuttings.id_share_line')
                // ->where('cuttings.id_share_line', $this->share_line)
                ->where('cuttings.id_production', $this->production)
                ->where('cuttings.id_label', $this->label)
                ->whereIn('cuttings.status_sorting', [1])
                // ->whereIn('cuttings.status',[1,3])
                ->whereNotIn('cuttings.status', [99])
                ->where('cuttings.finish_tracing', null)
                ->where('cuttings.reject_tracing', null)
                // ->whereNot('cuttings.total_reproses','>=',1)
                ->where('share_lines.line', $getLineIDName)
                ->where('share_lines.shift', $this->shift)
                ->where('share_lines.id_supervisor', $this->supervisor)
                ->select('cuttings.*')
                ->groupBy('cuttings.produk_bahan_baku')
                ->get();
            foreach ($getDataCuttingProduct as $key => $getDataCuttingProduct) {
                $sumTotalNettoCutting = DB::table('cuttings')
                    ->join('share_lines', 'share_lines.id', 'cuttings.id_share_line')
                    // ->where('cuttings.id_share_line', $this->share_line)
                    ->where('cuttings.id_production', $this->production)
                    ->where('cuttings.id_label', $this->label)
                    // ->where('cuttings.no_bagian', $getDataCuttingProduct->no_bagian)
                    // ->where('cuttings.no_urut', $getDataCuttingProduct->no_urut)
                    ->where('cuttings.produk_bahan_baku', $getDataCuttingProduct->produk_bahan_baku)
                    ->where('cuttings.status_sorting', 1)
                    ->where('cuttings.finish_tracing', null)
                    ->where('cuttings.reject_tracing', null)
                    ->whereNotIn('cuttings.status', [4, 5])
                    ->whereNotIn('cuttings.status', [99])
                    ->where('share_lines.line', $getLineIDName)
                    ->where('share_lines.shift', $this->shift)
                    ->where('share_lines.id_supervisor', $this->supervisor)
                    ->pluck('cuttings.berat_netto_cutting')
                    ->sum();
                $sumTotalShrinkCutting = DB::table('cuttings')
                    ->join('share_lines', 'share_lines.id', 'cuttings.id_share_line')
                    // ->where('cuttings.id_share_line', $this->share_line)
                    ->where('cuttings.id_production', $this->production)
                    ->where('cuttings.id_label', $this->label)
                    // ->where('cuttings.no_bagian', $getDataCuttingProduct->no_bagian)
                    // ->where('cuttings.no_urut', $getDataCuttingProduct->no_urut)
                    ->where('cuttings.status_sorting', 1)
                    ->where('cuttings.finish_tracing', null)
                    ->where('cuttings.reject_tracing', null)
                    ->whereNotIn('cuttings.status', [4, 5])
                    ->whereNotIn('cuttings.status', [99])
                    ->where('share_lines.line', $getLineIDName)
                    ->where('share_lines.shift', $this->shift)
                    ->where('share_lines.id_supervisor', $this->supervisor)
                    ->pluck('cuttings.susut_cutting')
                    ->sum();
                $sumTotalShrinkRejectCutting = DB::table('cuttings')
                    ->join('share_lines', 'share_lines.id', 'cuttings.id_share_line')
                    // ->where('cuttings.id_share_line', $this->share_line)
                    ->where('cuttings.id_production', $this->production)
                    ->where('cuttings.id_label', $this->label)
                    // ->where('cuttings.no_bagian', $getDataCuttingProduct->no_bagian)
                    // ->where('cuttings.no_urut', $getDataCuttingProduct->no_urut)
                    ->where('cuttings.status_sorting', 0)
                    ->where('cuttings.finish_tracing', null)
                    ->where('cuttings.reject_tracing', null)
                    ->whereNotIn('cuttings.status', [4, 5])
                    ->whereNotIn('cuttings.status', [99])
                    ->where('share_lines.line', $getLineIDName)
                    ->where('share_lines.shift', $this->shift)
                    ->where('share_lines.id_supervisor', $this->supervisor)
                    ->pluck('cuttings.berat_netto_cutting')
                    ->sum();
                $sumTotalShrinkDustCutting = DB::table('cuttings')
                    ->join('share_lines', 'share_lines.id', 'cuttings.id_share_line')
                    // ->where('cuttings.id_share_line', $this->share_line)
                    ->where('cuttings.id_production', $this->production)
                    ->where('cuttings.id_label', $this->label)
                    // ->where('cuttings.no_bagian', $getDataCuttingProduct->no_bagian)
                    // ->where('cuttings.no_urut', $getDataCuttingProduct->no_urut)
                    // ->where('cuttings.status_sorting',0)
                    ->whereIn('cuttings.status', [3, 5])
                    ->whereNotIn('cuttings.status', [99])
                    ->where('cuttings.finish_tracing', null)
                    ->where('cuttings.reject_tracing', null)
                    ->where('share_lines.line', $getLineIDName)
                    ->where('share_lines.shift', $this->shift)
                    ->where('share_lines.id_supervisor', $this->supervisor)
                    ->pluck('cuttings.berat_netto_cutting')
                    ->sum();
                $finalSumCutting = $sumTotalShrinkCutting - $sumTotalShrinkRejectCutting - $sumTotalShrinkDustCutting;
                $dataInputTotalWeightCutting = DB::table('sortings')
                    ->join('share_lines', 'share_lines.id', 'sortings.id_share_line')
                    // ->where('sortings.id_share_line', $this->share_line)
                    ->where('sortings.id_production', $this->production)
                    ->where('sortings.id_label', $this->label)
                    // ->where('sortings.no_bagian', $getDataCuttingProduct->no_bagian)
                    // // ->where('sortings.no_urut', $getDataCuttingProduct->no_urut)
                    ->whereIn('sortings.status', [1])
                    ->where('share_lines.line', $getLineIDName)
                    ->where('share_lines.shift', $this->shift)
                    ->where('share_lines.id_supervisor', $this->supervisor)
                    ->pluck('sortings.berat_netto_sorting')
                    ->sum();
                $calcForPercentCutting = $dataInputTotalWeightCutting - $finalSumCutting;
                $calcPercentsCutting = number_format(($sumTotalNettoCutting / $dataInputTotalWeightCutting) * 100, 2);
                array_push($dataCuttingProduct, [
                    'number' => $getDataCuttingProduct->no_bagian,
                    'product' => $getDataCuttingProduct->produk_bahan_baku,
                    'target' => '-',
                    'netto' => $sumTotalNettoCutting,
                    'percent' => $calcPercentsCutting,
                    'deviation' => '0%',
                ]);
            }
            $getDataCuttingDustProduct = DB::table('cuttings')
                ->join('share_lines', 'share_lines.id', 'cuttings.id_share_line')
                // ->where('cuttings.id_share_line', $this->share_line)
                ->where('cuttings.id_production', $this->production)
                ->where('cuttings.id_label', $this->label)
                ->whereIn('cuttings.status_sorting', [0])
                ->whereIn('cuttings.status', [5])
                ->whereNotIn('cuttings.status', [99])
                ->where('cuttings.finish_tracing', null)
                ->where('cuttings.reject_tracing', null)
                ->where('cuttings.produk_bahan_baku', 'LIKE', '%Debu Ayakan%')
                // ->whereNot('cuttings.total_reproses','>=',1)
                ->where('share_lines.line', $getLineIDName)
                ->where('share_lines.shift', $this->shift)
                ->where('share_lines.id_supervisor', $this->supervisor)
                ->select('cuttings.*')
                ->groupBy('cuttings.produk_bahan_baku')
                ->get();
            foreach ($getDataCuttingDustProduct as $key => $getDataCuttingDustProduct) {
                $sumTotalNettoCutting = DB::table('cuttings')
                    ->join('share_lines', 'share_lines.id', 'cuttings.id_share_line')
                    // ->where('cuttings.id_share_line', $this->share_line)
                    ->where('cuttings.id_production', $this->production)
                    ->where('cuttings.id_label', $this->label)
                    // ->where('cuttings.no_bagian', $getDataCuttingDustProduct->no_bagian)
                    // ->where('cuttings.no_urut', $getDataCuttingDustProduct->no_urut)
                    ->where('cuttings.produk_bahan_baku', $getDataCuttingDustProduct->produk_bahan_baku)
                    ->where('cuttings.status_sorting', 0)
                    ->where('cuttings.finish_tracing', null)
                    ->where('cuttings.reject_tracing', null)
                    ->whereIn('cuttings.status', [5])
                    ->whereNotIn('cuttings.status', [99])
                    ->where('share_lines.line', $getLineIDName)
                    ->where('share_lines.shift', $this->shift)
                    ->where('share_lines.id_supervisor', $this->supervisor)
                    ->pluck('cuttings.berat_netto_cutting')
                    ->sum();
                $sumTotalShrinkCutting = DB::table('cuttings')
                    ->join('share_lines', 'share_lines.id', 'cuttings.id_share_line')
                    // ->where('cuttings.id_share_line', $this->share_line)
                    ->where('cuttings.id_production', $this->production)
                    ->where('cuttings.id_label', $this->label)
                    // ->where('cuttings.no_bagian', $getDataCuttingDustProduct->no_bagian)
                    // ->where('cuttings.no_urut', $getDataCuttingDustProduct->no_urut)
                    ->where('cuttings.status_sorting', 1)
                    ->where('cuttings.finish_tracing', null)
                    ->where('cuttings.reject_tracing', null)
                    ->whereNotIn('cuttings.status', [4, 5])
                    ->whereNotIn('cuttings.status', [99])
                    ->where('share_lines.line', $getLineIDName)
                    ->where('share_lines.shift', $this->shift)
                    ->where('share_lines.id_supervisor', $this->supervisor)
                    ->pluck('cuttings.susut_cutting')
                    ->sum();
                $sumTotalShrinkRejectCutting = DB::table('cuttings')
                    ->join('share_lines', 'share_lines.id', 'cuttings.id_share_line')
                    // ->where('cuttings.id_share_line', $this->share_line)
                    ->where('cuttings.id_production', $this->production)
                    ->where('cuttings.id_label', $this->label)
                    // ->where('cuttings.no_bagian', $getDataCuttingDustProduct->no_bagian)
                    // ->where('cuttings.no_urut', $getDataCuttingDustProduct->no_urut)
                    ->where('cuttings.status_sorting', 0)
                    ->where('cuttings.finish_tracing', null)
                    ->where('cuttings.reject_tracing', null)
                    ->whereNotIn('cuttings.status', [4, 5])
                    ->whereNotIn('cuttings.status', [99])
                    ->where('share_lines.line', $getLineIDName)
                    ->where('share_lines.shift', $this->shift)
                    ->where('share_lines.id_supervisor', $this->supervisor)
                    ->pluck('cuttings.berat_netto_cutting')
                    ->sum();
                $sumTotalShrinkDustCutting = DB::table('cuttings')
                    ->join('share_lines', 'share_lines.id', 'cuttings.id_share_line')
                    // ->where('cuttings.id_share_line', $this->share_line)
                    ->where('cuttings.id_production', $this->production)
                    ->where('cuttings.id_label', $this->label)
                    // ->where('cuttings.no_bagian', $getDataCuttingDustProduct->no_bagian)
                    // ->where('cuttings.no_urut', $getDataCuttingDustProduct->no_urut)
                    // ->where('cuttings.status_sorting',0)
                    ->whereIn('cuttings.status', [3, 5])
                    ->whereNotIn('cuttings.status', [99])
                    ->where('cuttings.finish_tracing', null)
                    ->where('cuttings.reject_tracing', null)
                    ->where('share_lines.line', $getLineIDName)
                    ->where('share_lines.shift', $this->shift)
                    ->where('share_lines.id_supervisor', $this->supervisor)
                    ->pluck('cuttings.berat_netto_cutting')
                    ->sum();
                $finalSumCutting = $sumTotalShrinkCutting - $sumTotalShrinkRejectCutting - $sumTotalShrinkDustCutting;
                $dataInputTotalWeightCutting = DB::table('sortings')
                    ->join('share_lines', 'share_lines.id', 'sortings.id_share_line')
                    // ->where('sortings.id_share_line', $this->share_line)
                    ->where('sortings.id_production', $this->production)
                    ->where('sortings.id_label', $this->label)
                    // ->where('sortings.no_bagian', $getDataCuttingDustProduct->no_bagian)
                    // // ->where('sortings.no_urut', $getDataCuttingDustProduct->no_urut)
                    ->whereIn('sortings.status', [1])
                    ->whereNotIn('sortings.status', [99])
                    ->where('share_lines.line', $getLineIDName)
                    ->where('share_lines.shift', $this->shift)
                    ->where('share_lines.id_supervisor', $this->supervisor)
                    ->pluck('sortings.berat_netto_sorting')
                    ->sum();
                $calcForPercentCutting = $dataInputTotalWeightCutting - $finalSumCutting;
                $calcPercentsCutting = number_format(($sumTotalNettoCutting / $dataInputTotalWeightCutting) * 100, 2);
                array_push($dataCuttingProduct, [
                    'number' => $getDataCuttingDustProduct->no_bagian,
                    'product' => $getDataCuttingDustProduct->produk_bahan_baku,
                    'target' => '-',
                    'netto' => $sumTotalNettoCutting,
                    'percent' => $calcPercentsCutting,
                    'deviation' => '0%',
                ]);
            }
            $getDataCuttingByProduct = DB::table('cuttings')
                ->join('share_lines', 'share_lines.id', 'cuttings.id_share_line')
                // ->where('cuttings.id_share_line', $this->share_line)
                ->where('cuttings.id_production', $this->production)
                ->where('cuttings.id_label', $this->label)
                ->where('cuttings.status_sorting', 0)
                ->whereNotIn('cuttings.status', [99])
                // ->whereIn('cuttings.status',[3,6])
                ->where('cuttings.finish_tracing', null)
                ->where('cuttings.reject_tracing', null)
                ->whereNot('cuttings.produk_bahan_baku', 'LIKE', '%Debu Ayakan%')
                // ->whereNot('cuttings.total_reproses','>=',1)
                ->where('share_lines.line', $getLineIDName)
                ->where('share_lines.shift', $this->shift)
                ->where('share_lines.id_supervisor', $this->supervisor)
                ->select('cuttings.*')
                ->groupBy('cuttings.produk_bahan_baku')
                ->get();
            foreach ($getDataCuttingByProduct as $key => $getDataCuttingByProduct) {
                $sumTotalNettoCutting = DB::table('cuttings')
                    ->join('share_lines', 'share_lines.id', 'cuttings.id_share_line')
                    // ->where('cuttings.id_share_line', $this->share_line)
                    ->where('cuttings.id_production', $this->production)
                    ->where('cuttings.id_label', $this->label)
                    // ->where('cuttings.no_bagian', $getDataCuttingByProduct->no_bagian)
                    // ->where('cuttings.no_urut', $getDataCuttingByProduct->no_urut)
                    ->where('cuttings.produk_bahan_baku', $getDataCuttingByProduct->produk_bahan_baku)
                    ->where('cuttings.status_sorting', 0)
                    ->whereNotIn('cuttings.status', [99])
                    ->where('cuttings.finish_tracing', null)
                    ->where('cuttings.reject_tracing', null)
                    // ->whereNotIn('cuttings.status',[4,5])
                    ->where('share_lines.line', $getLineIDName)
                    ->where('share_lines.shift', $this->shift)
                    ->where('share_lines.id_supervisor', $this->supervisor)
                    ->pluck('cuttings.berat_netto_cutting')
                    ->sum();
                $sumTotalShrinkCutting = DB::table('cuttings')
                    ->join('share_lines', 'share_lines.id', 'cuttings.id_share_line')
                    // ->where('cuttings.id_share_line', $this->share_line)
                    ->where('cuttings.id_production', $this->production)
                    ->where('cuttings.id_label', $this->label)
                    // ->where('cuttings.no_bagian', $getDataCuttingByProduct->no_bagian)
                    // ->where('cuttings.no_urut', $getDataCuttingByProduct->no_urut)
                    ->where('cuttings.status_sorting', 1)
                    ->where('cuttings.finish_tracing', null)
                    ->where('cuttings.reject_tracing', null)
                    ->whereNotIn('cuttings.status', [4, 5])
                    ->whereNotIn('cuttings.status', [99])
                    ->where('share_lines.line', $getLineIDName)
                    ->where('share_lines.shift', $this->shift)
                    ->where('share_lines.id_supervisor', $this->supervisor)
                    ->pluck('cuttings.susut_cutting')
                    ->sum();
                $sumTotalShrinkRejectCutting = DB::table('cuttings')
                    ->join('share_lines', 'share_lines.id', 'cuttings.id_share_line')
                    // ->where('cuttings.id_share_line', $this->share_line)
                    ->where('cuttings.id_production', $this->production)
                    ->where('cuttings.id_label', $this->label)
                    // ->where('cuttings.no_bagian', $getDataCuttingByProduct->no_bagian)
                    // ->where('cuttings.no_urut', $getDataCuttingByProduct->no_urut)
                    ->where('cuttings.status_sorting', 0)
                    ->where('cuttings.finish_tracing', null)
                    ->where('cuttings.reject_tracing', null)
                    ->whereNotIn('cuttings.status', [4, 5])
                    ->whereNotIn('cuttings.status', [99])
                    ->where('share_lines.line', $getLineIDName)
                    ->where('share_lines.shift', $this->shift)
                    ->where('share_lines.id_supervisor', $this->supervisor)
                    ->pluck('cuttings.berat_netto_cutting')
                    ->sum();
                $sumTotalShrinkDustCutting = DB::table('cuttings')
                    ->join('share_lines', 'share_lines.id', 'cuttings.id_share_line')
                    // ->where('cuttings.id_share_line', $this->share_line)
                    ->where('cuttings.id_production', $this->production)
                    ->where('cuttings.id_label', $this->label)
                    // ->where('cuttings.no_bagian', $getDataCuttingByProduct->no_bagian)
                    // ->where('cuttings.no_urut', $getDataCuttingByProduct->no_urut)
                    // ->where('cuttings.status_sorting',0)
                    ->whereIn('cuttings.status', [3, 5])
                    ->whereNotIn('cuttings.status', [99])
                    ->where('cuttings.finish_tracing', null)
                    ->where('cuttings.reject_tracing', null)
                    ->where('share_lines.line', $getLineIDName)
                    ->where('share_lines.shift', $this->shift)
                    ->where('share_lines.id_supervisor', $this->supervisor)
                    ->pluck('cuttings.berat_netto_cutting')
                    ->sum();
                $finalSumCutting = $sumTotalShrinkCutting - $sumTotalShrinkRejectCutting - $sumTotalShrinkDustCutting;
                $dataInputTotalWeightCutting = DB::table('sortings')
                    ->join('share_lines', 'share_lines.id', 'sortings.id_share_line')
                    // ->where('sortings.id_share_line', $this->share_line)
                    ->where('sortings.id_production', $this->production)
                    ->where('sortings.id_label', $this->label)
                    // ->where('sortings.no_bagian', $getDataCuttingByProduct->no_bagian)
                    // // ->where('sortings.no_urut', $getDataCuttingByProduct->no_urut)
                    ->whereIn('sortings.status', [1])
                    ->whereNotIn('sortings.status', [99])
                    ->where('share_lines.line', $getLineIDName)
                    ->where('share_lines.shift', $this->shift)
                    ->where('share_lines.id_supervisor', $this->supervisor)
                    ->pluck('sortings.berat_netto_sorting')
                    ->sum();
                $calcForPercentCutting = $dataInputTotalWeightCutting - $finalSumCutting;
                $calcPercentsCutting = number_format(($sumTotalNettoCutting / $dataInputTotalWeightCutting) * 100, 2);
                array_push($dataCuttingByProduct, [
                    'number' => $getDataCuttingByProduct->no_bagian,
                    'product' => $getDataCuttingByProduct->produk_bahan_baku,
                    'target' => '-',
                    'netto' => $sumTotalNettoCutting,
                    'percent' => $calcPercentsCutting,
                    'deviation' => '0%',
                ]);
            }
        }
        /* UV */
        $dataUltravioletProduct = [];
        $dataUltravioletProduct = array_fill_keys(array_keys($dataUltravioletProduct), 0);
        $dataUltravioletByProduct = [];
        $dataUltravioletByProduct = array_fill_keys(array_keys($dataUltravioletByProduct), 0);
        $dataFinishSorting = DB::table('sortings')
            ->join('share_lines', 'share_lines.id', 'sortings.id_share_line')
            // ->where('sortings.status_sorting',1)
            // ->where('sortings.id_share_line', $this->share_line)
            ->where('sortings.id_production', $this->production)
            ->where('sortings.id_label', $this->label)
            // ->whereIn('sortings.status',[/* 0, */3,9])
            ->whereIn('sortings.status', [3])
            ->whereNotIn('sortings.status', [92, 93, 94, 95, 96, 97, 98, 99])
            ->where('share_lines.line', $getLineIDName)
            ->where('share_lines.shift', $this->shift)
            ->where('share_lines.id_supervisor', $this->supervisor)
            ->pluck('sortings.berat_netto_sorting')
            ->sum();
        $dataFinishCutting = DB::table('cuttings')
            ->join('share_lines', 'share_lines.id', 'cuttings.id_share_line')
            // ->where('cuttings.status_sorting',1)
            // ->where('cuttings.id_share_line', $this->share_line)
            ->where('cuttings.id_production', $this->production)
            ->where('cuttings.id_label', $this->label)
            // ->whereIn('cuttings.status',[/* 1, */3])
            // ->whereIn('cuttings.status',[4,3])
            ->whereIn('cuttings.status', [3])
            ->whereNotIn('cuttings.status', [92, 93, 94, 95, 96, 97, 98, 99])
            ->where('share_lines.line', $getLineIDName)
            ->where('share_lines.shift', $this->shift)
            ->where('share_lines.id_supervisor', $this->supervisor)
            ->pluck('cuttings.berat_netto_cutting')
            ->sum();
        // if($dataFinishSorting && $dataFinishCutting) {
        //     $calcFinishUltraviolet = $dataFinishSorting + $dataFinishCutting;
        // } else {
        //     $calcFinishUltraviolet = 0;
        // }
        $calcFinishUltraviolet = $dataFinishSorting + $dataFinishCutting;
        // $getCalcFinishUltraviolet = DB::table('ultraviolets')
        //     ->join('share_lines', 'share_lines.id', 'ultraviolets.id_share_line')
        // ->where('ultraviolets.id_share_line', $this->share_line)
        // ->where('ultraviolets.id_production', $this->production)
        //     ->where('ultraviolets.id_label', $this->label)
        //     ->whereIn('ultraviolets.status_sorting',[1,0])
        //     ->whereNotIn('ultraviolets.status_ultraviolet',[92,93,94,95,96,97,98,99])
        // ->where('share_lines.line', $getLineIDName)
        // ->where('share_lines.shift',$this->shift)
        // ->where('share_lines.id_supervisor',$this->supervisor)
        //     ->pluck('ultraviolets.berat_netto_ultraviolet')
        //     ->sum();
        // if($getCalcFinishUltraviolet) {
        //     $calcFinishUltraviolet = $getCalcFinishUltraviolet;
        // } else {
        //     $calcFinishUltraviolet = 0;
        // }
        $subTotalProductNettoUltraviolet = DB::table('ultraviolets')
            ->join('share_lines', 'share_lines.id', 'ultraviolets.id_share_line')
            // ->where('ultraviolets.id_share_line', $this->share_line)
            ->where('ultraviolets.id_production', $this->production)
            ->where('ultraviolets.id_label', $this->label)
            ->whereIn('ultraviolets.status_sorting', [1, 0])
            ->whereNot('ultraviolets.produk_bahan_baku', 'LIKE', '%Jamur UV%')
            ->whereNot('ultraviolets.produk_bahan_baku', 'LIKE', '%Jamur UV Jamur%')
            // ->whereNotIn('ultraviolets.status',[92,93,94,95,96,97,98,99])
            ->whereNotIn('ultraviolets.status_ultraviolet', [92, 93, 94, 95, 96, 97, 98, 99])
            ->where('share_lines.line', $getLineIDName)
            ->where('share_lines.shift', $this->shift)
            ->where('share_lines.id_supervisor', $this->supervisor)
            ->pluck('ultraviolets.berat_netto_ultraviolet')
            ->sum();
        if ($subTotalProductNettoUltraviolet) {
            $subTotalProductPercentUltraviolet = number_format(($subTotalProductNettoUltraviolet / $calcFinishUltraviolet) * 100, 2);
        } else {
            $subTotalProductPercentUltraviolet = number_format(0, 2);
        }
        $subTotalByProductNettoUltraviolet = DB::table('ultraviolets')
            ->join('share_lines', 'share_lines.id', 'ultraviolets.id_share_line')
            // ->where('ultraviolets.id_share_line', $this->share_line)
            ->where('ultraviolets.id_production', $this->production)
            ->where('ultraviolets.id_label', $this->label)
            ->whereIn('ultraviolets.status_sorting', [0])
            ->where('ultraviolets.produk_bahan_baku', 'LIKE', '%Jamur UV%')
            // ->whereNotIn('ultraviolets.status',[92,93,94,95,96,97,98,99])
            ->whereNotIn('ultraviolets.status_ultraviolet', [92, 93, 94, 95, 96, 97, 98, 99])
            ->where('share_lines.line', $getLineIDName)
            ->where('share_lines.shift', $this->shift)
            ->where('share_lines.id_supervisor', $this->supervisor)
            ->pluck('ultraviolets.berat_netto_ultraviolet')
            ->sum();
        if ($subTotalByProductNettoUltraviolet) {
            $subTotalByProductPercentUltraviolet = number_format(($subTotalByProductNettoUltraviolet / $calcFinishUltraviolet) * 100, 2);
        } else {
            $subTotalByProductPercentUltraviolet = number_format(0, 2);
        }
        if ($subTotalProductNettoUltraviolet && $subTotalByProductNettoUltraviolet) {
            $finalSumShrinkUltraviolet = $calcFinishUltraviolet - ($subTotalProductNettoUltraviolet + $subTotalByProductNettoUltraviolet);
            $calcPercentsShrinkUltraviolet = number_format(($finalSumShrinkUltraviolet / $calcFinishUltraviolet) * 100, 2);
        } else {
            $finalSumShrinkUltraviolet = number_format(0, 2);
            $calcPercentsShrinkUltraviolet = number_format(0, 2);
        }
        $getDataUltravioletProduct = DB::table('ultraviolets')
            ->join('share_lines', 'share_lines.id', 'ultraviolets.id_share_line')
            // ->where('ultraviolets.id_share_line', $this->share_line)
            ->where('ultraviolets.id_production', $this->production)
            ->where('ultraviolets.id_label', $this->label)
            ->whereIn('ultraviolets.status_sorting', [1])
            // ->whereNotIn('ultraviolets.status',[92,93,94,95,96,97,98,99])
            ->whereNotIn('ultraviolets.status_ultraviolet', [92, 93, 94, 95, 96, 97, 98, 99])
            ->where('share_lines.line', $getLineIDName)
            ->where('share_lines.shift', $this->shift)
            ->where('share_lines.id_supervisor', $this->supervisor)
            ->select('ultraviolets.*')
            ->groupBy('ultraviolets.produk_bahan_baku')
            ->get();
        foreach ($getDataUltravioletProduct as $key => $getDataUltravioletProduct) {
            $sumTotalNettoUltraviolet = DB::table('ultraviolets')
                ->join('share_lines', 'share_lines.id', 'ultraviolets.id_share_line')
                // ->where('ultraviolets.id_share_line', $this->share_line)
                ->where('ultraviolets.id_production', $this->production)
                ->where('ultraviolets.id_label', $this->label)
                // ->where('ultraviolets.no_bagian', $getDataUltravioletProduct->no_bagian)
                ->where('ultraviolets.produk_bahan_baku', $getDataUltravioletProduct->produk_bahan_baku)
                ->where('ultraviolets.status_sorting', 1)
                // ->whereNotIn('ultraviolets.status',[92,93,94,95,96,97,98,99])
                ->whereNotIn('ultraviolets.status_ultraviolet', [92, 93, 94, 95, 96, 97, 98, 99])
                ->where('share_lines.line', $getLineIDName)
                ->where('share_lines.shift', $this->shift)
                ->where('share_lines.id_supervisor', $this->supervisor)
                ->pluck('ultraviolets.berat_netto_ultraviolet')
                ->sum();
            $sumTotalShrinkUltraviolet = DB::table('ultraviolets')
                ->join('share_lines', 'share_lines.id', 'ultraviolets.id_share_line')
                // ->where('ultraviolets.id_share_line', $this->share_line)
                ->where('ultraviolets.id_production', $this->production)
                ->where('ultraviolets.id_label', $this->label)
                // ->where('ultraviolets.no_bagian', $getDataUltravioletProduct->no_bagian)
                ->where('ultraviolets.status_sorting', 1)
                // ->whereNotIn('ultraviolets.status',[92,93,94,95,96,97,98,99])
                ->whereNotIn('ultraviolets.status_ultraviolet', [92, 93, 94, 95, 96, 97, 98, 99])
                ->where('share_lines.line', $getLineIDName)
                ->where('share_lines.shift', $this->shift)
                ->where('share_lines.id_supervisor', $this->supervisor)
                ->pluck('ultraviolets.susut_ultraviolet')
                ->sum();
            $sumTotalShrinkRejectUltraviolet = DB::table('ultraviolets')
                ->join('share_lines', 'share_lines.id', 'ultraviolets.id_share_line')
                // ->where('ultraviolets.id_share_line', $this->share_line)
                ->where('ultraviolets.id_production', $this->production)
                ->where('ultraviolets.id_label', $this->label)
                // ->where('ultraviolets.no_bagian', $getDataUltravioletProduct->no_bagian)
                ->where('ultraviolets.status_sorting', 0)
                // ->whereNotIn('ultraviolets.status',[92,93,94,95,96,97,98,99])
                ->whereNotIn('ultraviolets.status_ultraviolet', [92, 93, 94, 95, 96, 97, 98, 99])
                ->where('share_lines.line', $getLineIDName)
                ->where('share_lines.shift', $this->shift)
                ->where('share_lines.id_supervisor', $this->supervisor)
                ->pluck('ultraviolets.berat_netto_ultraviolet')
                ->sum();
            $finalSumUltraviolet = $sumTotalShrinkUltraviolet - $sumTotalShrinkRejectUltraviolet;
            $calcForPercentUltraviolet = $calcFinishUltraviolet - $finalSumUltraviolet;
            $calcPercentsUltraviolet = number_format(($sumTotalNettoUltraviolet / $calcFinishUltraviolet) * 100, 2);
            array_push($dataUltravioletProduct, [
                'number' => $getDataUltravioletProduct->no_bagian,
                'product' => $getDataUltravioletProduct->produk_bahan_baku,
                'target' => '-',
                'netto' => $sumTotalNettoUltraviolet,
                'percent' => $calcPercentsUltraviolet,
                'deviation' => '0%',
            ]);
        }
        $getDataUltravioletProductInReject = DB::table('ultraviolets')
            ->join('share_lines', 'share_lines.id', 'ultraviolets.id_share_line')
            // ->where('ultraviolets.id_share_line', $this->share_line)
            ->where('ultraviolets.id_production', $this->production)
            ->where('ultraviolets.id_label', $this->label)
            ->whereIn('ultraviolets.status_sorting', [0])
            ->whereNot('ultraviolets.produk_bahan_baku', 'LIKE', '%Jamur UV%')
            ->whereNot('ultraviolets.produk_bahan_baku', 'LIKE', '%Jamur UV Jamur%')
            // ->whereNotIn('ultraviolets.status',[92,93,94,95,96,97,98,99])
            ->whereNotIn('ultraviolets.status_ultraviolet', [92, 93, 94, 95, 96, 97, 98, 99])
            ->where('share_lines.line', $getLineIDName)
            ->where('share_lines.shift', $this->shift)
            ->where('share_lines.id_supervisor', $this->supervisor)
            ->select('ultraviolets.*')
            ->groupBy('ultraviolets.produk_bahan_baku')
            ->get();
        foreach ($getDataUltravioletProductInReject as $key => $getDataUltravioletProductInReject) {
            $sumTotalNettoUltraviolet = DB::table('ultraviolets')
                ->join('share_lines', 'share_lines.id', 'ultraviolets.id_share_line')
                // ->where('ultraviolets.id_share_line', $this->share_line)
                ->where('ultraviolets.id_production', $this->production)
                ->where('ultraviolets.id_label', $this->label)
                // ->where('ultraviolets.no_bagian', $getDataUltravioletProductInReject->no_bagian)
                ->where('ultraviolets.produk_bahan_baku', $getDataUltravioletProductInReject->produk_bahan_baku)
                ->whereIn('ultraviolets.status_sorting', [0])
                ->whereNot('ultraviolets.produk_bahan_baku', 'LIKE', '%Jamur UV%')
                ->whereNot('ultraviolets.produk_bahan_baku', 'LIKE', '%Jamur UV Jamur%')
                // ->whereNotIn('ultraviolets.status',[92,93,94,95,96,97,98,99])
                ->whereNotIn('ultraviolets.status_ultraviolet', [92, 93, 94, 95, 96, 97, 98, 99])
                ->where('share_lines.line', $getLineIDName)
                ->where('share_lines.shift', $this->shift)
                ->where('share_lines.id_supervisor', $this->supervisor)
                ->pluck('ultraviolets.berat_netto_ultraviolet')
                ->sum();
            $sumTotalShrinkUltraviolet = DB::table('ultraviolets')
                ->join('share_lines', 'share_lines.id', 'ultraviolets.id_share_line')
                // ->where('ultraviolets.id_share_line', $this->share_line)
                ->where('ultraviolets.id_production', $this->production)
                ->where('ultraviolets.id_label', $this->label)
                // ->where('ultraviolets.no_bagian', $getDataUltravioletProductInReject->no_bagian)
                ->where('ultraviolets.status_sorting', 1)
                // ->whereNotIn('ultraviolets.status',[92,93,94,95,96,97,98,99])
                ->whereNotIn('ultraviolets.status_ultraviolet', [92, 93, 94, 95, 96, 97, 98, 99])
                ->where('share_lines.line', $getLineIDName)
                ->where('share_lines.shift', $this->shift)
                ->where('share_lines.id_supervisor', $this->supervisor)
                ->pluck('ultraviolets.susut_ultraviolet')
                ->sum();
            $sumTotalShrinkRejectUltraviolet = DB::table('ultraviolets')
                ->join('share_lines', 'share_lines.id', 'ultraviolets.id_share_line')
                // ->where('ultraviolets.id_share_line', $this->share_line)
                ->where('ultraviolets.id_production', $this->production)
                ->where('ultraviolets.id_label', $this->label)
                // ->where('ultraviolets.no_bagian', $getDataUltravioletProductInReject->no_bagian)
                ->where('ultraviolets.status_sorting', 0)
                // ->whereNotIn('ultraviolets.status',[92,93,94,95,96,97,98,99])
                ->whereNotIn('ultraviolets.status_ultraviolet', [92, 93, 94, 95, 96, 97, 98, 99])
                ->where('share_lines.line', $getLineIDName)
                ->where('share_lines.shift', $this->shift)
                ->where('share_lines.id_supervisor', $this->supervisor)
                ->pluck('ultraviolets.berat_netto_ultraviolet')
                ->sum();
            $finalSumUltraviolet = $sumTotalShrinkUltraviolet - $sumTotalShrinkRejectUltraviolet;
            $calcForPercentUltraviolet = $calcFinishUltraviolet - $finalSumUltraviolet;
            $calcPercentsUltraviolet = number_format(($sumTotalNettoUltraviolet / $calcFinishUltraviolet) * 100, 2);
            array_push($dataUltravioletProduct, [
                'number' => $getDataUltravioletProductInReject->no_bagian,
                'product' => $getDataUltravioletProductInReject->produk_bahan_baku,
                'target' => '-',
                'netto' => $sumTotalNettoUltraviolet,
                'percent' => $calcPercentsUltraviolet,
                'deviation' => '0%',
            ]);
        }
        $getDataUltravioletByProduct = DB::table('ultraviolets')
            ->join('share_lines', 'share_lines.id', 'ultraviolets.id_share_line')
            // ->where('ultraviolets.id_share_line', $this->share_line)
            ->where('ultraviolets.id_production', $this->production)
            ->where('ultraviolets.id_label', $this->label)
            ->whereIn('ultraviolets.status_sorting', [0])
            ->where('ultraviolets.produk_bahan_baku', 'LIKE', '%Jamur UV%')
            // ->where('ultraviolets.produk_bahan_baku','LIKE','%Jamur UV Jamur%')
            // ->whereNotIn('ultraviolets.status',[92,93,94,95,96,97,98,99])
            ->whereNotIn('ultraviolets.status_ultraviolet', [92, 93, 94, 95, 96, 97, 98, 99])
            ->where('share_lines.line', $getLineIDName)
            ->where('share_lines.shift', $this->shift)
            ->where('share_lines.id_supervisor', $this->supervisor)
            ->select('ultraviolets.*')
            ->groupBy('ultraviolets.produk_bahan_baku')
            ->get();
        foreach ($getDataUltravioletByProduct as $key => $getDataUltravioletByProduct) {
            $sumTotalNettoUltraviolet = DB::table('ultraviolets')
                ->join('share_lines', 'share_lines.id', 'ultraviolets.id_share_line')
                // ->where('ultraviolets.id_share_line', $this->share_line)
                ->where('ultraviolets.id_production', $this->production)
                ->where('ultraviolets.id_label', $this->label)
                // ->where('ultraviolets.no_bagian', $getDataUltravioletByProduct->no_bagian)
                ->where('ultraviolets.produk_bahan_baku', $getDataUltravioletByProduct->produk_bahan_baku)
                ->where('ultraviolets.status_sorting', 0)
                // ->whereNotIn('ultraviolets.status',[92,93,94,95,96,97,98,99])
                ->whereNotIn('ultraviolets.status_ultraviolet', [92, 93, 94, 95, 96, 97, 98, 99])
                ->where('share_lines.line', $getLineIDName)
                ->where('share_lines.shift', $this->shift)
                ->where('share_lines.id_supervisor', $this->supervisor)
                ->pluck('ultraviolets.berat_netto_ultraviolet')
                ->sum();
            $sumTotalShrinkUltraviolet = DB::table('ultraviolets')
                ->join('share_lines', 'share_lines.id', 'ultraviolets.id_share_line')
                // ->where('ultraviolets.id_share_line', $this->share_line)
                ->where('ultraviolets.id_production', $this->production)
                ->where('ultraviolets.id_label', $this->label)
                // ->where('ultraviolets.no_bagian', $getDataUltravioletByProduct->no_bagian)
                ->where('ultraviolets.status_sorting', 1)
                // ->whereNotIn('ultraviolets.status',[92,93,94,95,96,97,98,99])
                ->whereNotIn('ultraviolets.status_ultraviolet', [92, 93, 94, 95, 96, 97, 98, 99])
                ->where('share_lines.line', $getLineIDName)
                ->where('share_lines.shift', $this->shift)
                ->where('share_lines.id_supervisor', $this->supervisor)
                ->pluck('ultraviolets.susut_ultraviolet')
                ->sum();
            $sumTotalShrinkRejectUltraviolet = DB::table('ultraviolets')
                ->join('share_lines', 'share_lines.id', 'ultraviolets.id_share_line')
                // ->where('ultraviolets.id_share_line', $this->share_line)
                ->where('ultraviolets.id_production', $this->production)
                ->where('ultraviolets.id_label', $this->label)
                // ->where('ultraviolets.no_bagian', $getDataUltravioletByProduct->no_bagian)
                ->where('ultraviolets.status_sorting', 0)
                // ->whereNotIn('ultraviolets.status',[92,93,94,95,96,97,98,99])
                ->whereNotIn('ultraviolets.status_ultraviolet', [92, 93, 94, 95, 96, 97, 98, 99])
                ->where('share_lines.line', $getLineIDName)
                ->where('share_lines.shift', $this->shift)
                ->where('share_lines.id_supervisor', $this->supervisor)
                ->pluck('ultraviolets.berat_netto_ultraviolet')
                ->sum();
            $finalSumUltraviolet = $sumTotalShrinkUltraviolet - $sumTotalShrinkRejectUltraviolet;
            $calcForPercentUltraviolet = $calcFinishUltraviolet - $finalSumUltraviolet;
            $calcPercentsUltraviolet = number_format(($sumTotalNettoUltraviolet / $calcFinishUltraviolet) * 100, 2);
            array_push($dataUltravioletByProduct, [
                'number' => $getDataUltravioletByProduct->no_bagian,
                'product' => $getDataUltravioletByProduct->produk_bahan_baku,
                'target' => '-',
                'netto' => $sumTotalNettoUltraviolet,
                'percent' => $calcPercentsUltraviolet,
                'deviation' => '0%',
            ]);
        }
        /* Summary */
        $dataSummaryProduct = [];
        $dataSummaryProduct = array_fill_keys(array_keys($dataSummaryProduct), 0);
        $dataSummaryByProduct = [];
        $dataSummaryByProduct = array_fill_keys(array_keys($dataSummaryByProduct), 0);
        $dataSummaryShrinked = [];
        $dataSummaryShrinked = array_fill_keys(array_keys($dataSummaryShrinked), 0);
        $subTotalSummaryProduct = null;
        $summaryProductFromCutting = DB::table('cuttings')
            ->join('share_lines', 'share_lines.id', 'cuttings.id_share_line')
            // ->where('cuttings.id_share_line', $this->share_line)
            ->where('cuttings.id_production', $this->production)
            ->where('cuttings.id_label', $this->label)
            ->whereIn('cuttings.status_sorting', [1])
            ->whereIn('cuttings.status', [1])
            ->where('share_lines.line', $getLineIDName)
            ->where('share_lines.shift', $this->shift)
            ->where('share_lines.id_supervisor', $this->supervisor)
            ->select('cuttings.*')
            ->groupBy('cuttings.produk_bahan_baku')
            ->get();
        if ($summaryProductFromCutting) {
            foreach ($summaryProductFromCutting as $key => $summaryProductFromCutting) {
                $sumTotalNettoCutting = DB::table('cuttings')
                    ->join('share_lines', 'share_lines.id', 'cuttings.id_share_line')
                    // ->where('cuttings.id_share_line', $this->share_line)
                    ->where('cuttings.id_production', $this->production)
                    ->where('cuttings.id_label', $this->label)
                    // ->where('cuttings.no_bagian', $summaryProductFromCutting->no_bagian)
                    ->where('cuttings.produk_bahan_baku', $summaryProductFromCutting->produk_bahan_baku)
                    ->where('cuttings.status_sorting', 1)
                    ->where('cuttings.status', 1)
                    ->where('share_lines.line', $getLineIDName)
                    ->where('share_lines.shift', $this->shift)
                    ->where('share_lines.id_supervisor', $this->supervisor)
                    ->pluck('cuttings.berat_netto_cutting')
                    ->sum();
                $calcPercentsCutting = number_format(($sumTotalNettoCutting / $totalSumCrackingByLabelAndShift) * 100, 2);
                array_push($dataSummaryProduct, [
                    'number' => $summaryProductFromCutting->no_bagian,
                    'product' => $summaryProductFromCutting->produk_bahan_baku,
                    'target' => '-',
                    'netto' => $sumTotalNettoCutting,
                    'percent' => $calcPercentsCutting,
                    'deviation' => '0%',
                ]);
                $subTotalSummaryProduct += $sumTotalNettoCutting;
            }
        }
        $summaryProductFromUltraviolet = DB::table('ultraviolets')
            ->join('share_lines', 'share_lines.id', 'ultraviolets.id_share_line')
            // ->where('ultraviolets.id_share_line', $this->share_line)
            ->where('ultraviolets.id_production', $this->production)
            ->where('ultraviolets.id_label', $this->label)
            ->whereIn('ultraviolets.status_sorting', [1])
            // ->whereNotIn('ultraviolets.status',[92,93,94,95,96,97,98,99])
            ->whereNotIn('ultraviolets.status_ultraviolet', [96, 97, 98, 99])
            ->where('share_lines.line', $getLineIDName)
            ->where('share_lines.shift', $this->shift)
            ->where('share_lines.id_supervisor', $this->supervisor)
            ->select('ultraviolets.*')
            ->groupBy('ultraviolets.produk_bahan_baku')
            ->get();
        if ($summaryProductFromUltraviolet) {
            foreach ($summaryProductFromUltraviolet as $key => $summaryProductFromUltraviolet) {
                $sumTotalNettoUltraviolet = DB::table('ultraviolets')
                    ->join('share_lines', 'share_lines.id', 'ultraviolets.id_share_line')
                    // ->where('ultraviolets.id_share_line', $this->share_line)
                    ->where('ultraviolets.id_production', $this->production)
                    ->where('ultraviolets.id_label', $this->label)
                    // ->where('ultraviolets.no_bagian', $summaryProductFromUltraviolet->no_bagian)
                    ->where('ultraviolets.produk_bahan_baku', $summaryProductFromUltraviolet->produk_bahan_baku)
                    ->where('ultraviolets.status_sorting', 1)
                    // ->whereNotIn('ultraviolets.status',[92,93,94,95,96,97,98,99])
                    ->whereNotIn('ultraviolets.status_ultraviolet', [96, 97, 98, 99])
                    ->where('share_lines.line', $getLineIDName)
                    ->where('share_lines.shift', $this->shift)
                    ->where('share_lines.id_supervisor', $this->supervisor)
                    ->pluck('ultraviolets.berat_netto_ultraviolet')
                    ->sum();
                $calcPercentsUltraviolet = number_format(($sumTotalNettoUltraviolet / $totalSumCrackingByLabelAndShift) * 100, 2);
                array_push($dataSummaryProduct, [
                    'number' => $summaryProductFromUltraviolet->no_bagian,
                    'product' => $summaryProductFromUltraviolet->produk_bahan_baku,
                    'target' => '-',
                    'netto' => $sumTotalNettoUltraviolet,
                    'percent' => $calcPercentsUltraviolet,
                    'deviation' => '0%',
                ]);
                $subTotalSummaryProduct += $sumTotalNettoUltraviolet;
            }
        }
        $summaryProductFromSortingShell = DB::table('sortings')
            ->join('share_lines', 'share_lines.id', 'sortings.id_share_line')
            // ->where('sortings.id_share_line', $this->share_line)
            ->where('sortings.id_production', $this->production)
            ->where('sortings.id_label', $this->label)
            ->whereIn('sortings.status_sorting', [1])
            ->where('sortings.status', 0)
            ->where('share_lines.line', $getLineIDName)
            ->where('share_lines.shift', $this->shift)
            ->where('share_lines.id_supervisor', $this->supervisor)
            ->select('sortings.*')
            ->groupBy('sortings.produk_bahan_baku')
            ->get();
        if ($summaryProductFromSortingShell) {
            foreach ($summaryProductFromSortingShell as $key => $summaryProductFromSortingShell) {
                $sumTotalNettoSortingShell = DB::table('sortings')
                    ->join('share_lines', 'share_lines.id', 'sortings.id_share_line')
                    // ->where('sortings.id_share_line', $this->share_line)
                    ->where('sortings.id_production', $this->production)
                    ->where('sortings.id_label', $this->label)
                    // ->where('sortings.no_bagian', $summaryProductFromSortingShell->no_bagian)
                    // ->where('sortings.no_urut', $summaryProductFromSortingShell->no_urut)
                    ->where('sortings.produk_bahan_baku', $summaryProductFromSortingShell->produk_bahan_baku)
                    ->where('sortings.status_sorting', 1)
                    ->where('sortings.status', 0)
                    ->where('share_lines.line', $getLineIDName)
                    ->where('share_lines.shift', $this->shift)
                    ->where('share_lines.id_supervisor', $this->supervisor)
                    ->pluck('sortings.berat_netto_sorting')
                    ->sum();
                $calcPercentsSortingShell = number_format(($sumTotalNettoSortingShell / $totalSumCrackingByLabelAndShift) * 100, 2);
                array_push($dataSummaryProduct, [
                    'number' => $summaryProductFromSortingShell->no_bagian,
                    'product' => $summaryProductFromSortingShell->produk_bahan_baku,
                    'target' => '-',
                    'netto' => $sumTotalNettoSortingShell,
                    'percent' => $calcPercentsSortingShell,
                    'deviation' => '0%',
                ]);
                $subTotalSummaryProduct += $sumTotalNettoSortingShell;
            }
        }
        $summaryProductFromUltravioletShell = DB::table('ultraviolets')
            ->join('share_lines', 'share_lines.id', 'ultraviolets.id_share_line')
            // ->where('ultraviolets.id_share_line', $this->share_line)
            ->where('ultraviolets.id_production', $this->production)
            ->where('ultraviolets.id_label', $this->label)
            ->whereIn('ultraviolets.status_sorting', [1])
            ->where('ultraviolets.status', 95)
            ->where('ultraviolets.status_ultraviolet', 95)
            ->where('share_lines.line', $getLineIDName)
            ->where('share_lines.shift', $this->shift)
            ->where('share_lines.id_supervisor', $this->supervisor)
            ->select('ultraviolets.*')
            ->groupBy('ultraviolets.produk_bahan_baku')
            ->get();
        if ($summaryProductFromUltravioletShell) {
            foreach ($summaryProductFromUltravioletShell as $key => $summaryProductFromUltravioletShell) {
                $sumTotalNettoUltravioletShell = DB::table('ultraviolets')
                    ->join('share_lines', 'share_lines.id', 'ultraviolets.id_share_line')
                    // ->where('ultraviolets.id_share_line', $this->share_line)
                    ->where('ultraviolets.id_production', $this->production)
                    ->where('ultraviolets.id_label', $this->label)
                    // ->where('ultraviolets.no_bagian', $summaryProductFromUltravioletShell->no_bagian)
                    ->where('ultraviolets.produk_bahan_baku', $summaryProductFromUltravioletShell->produk_bahan_baku)
                    ->where('ultraviolets.status_sorting', 1)
                    ->where('ultraviolets.status_ultraviolet', 95)
                    ->where('share_lines.line', $getLineIDName)
                    ->where('share_lines.shift', $this->shift)
                    ->where('share_lines.id_supervisor', $this->supervisor)
                    ->pluck('ultraviolets.berat_netto_ultraviolet')
                    ->sum();
                $calcPercentsUltravioletShell = number_format(($sumTotalNettoUltravioletShell / $totalSumCrackingByLabelAndShift) * 100, 2);
                array_push($dataSummaryProduct, [
                    'number' => $summaryProductFromUltravioletShell->no_bagian,
                    'product' => $summaryProductFromUltravioletShell->produk_bahan_baku,
                    'target' => '-',
                    'netto' => $sumTotalNettoUltravioletShell,
                    'percent' => $calcPercentsUltravioletShell,
                    'deviation' => '0%',
                ]);
                $subTotalSummaryProduct += $sumTotalNettoUltravioletShell;
            }
        }
        $summaryProductFromCuttingDust = DB::table('cuttings')
            ->join('share_lines', 'share_lines.id', 'cuttings.id_share_line')
            // ->where('cuttings.id_share_line', $this->share_line)
            ->where('cuttings.id_production', $this->production)
            ->where('cuttings.id_label', $this->label)
            ->whereIn('cuttings.status_sorting', [0])
            ->where('cuttings.status', 5)
            ->where('share_lines.line', $getLineIDName)
            ->where('share_lines.shift', $this->shift)
            ->where('share_lines.id_supervisor', $this->supervisor)
            ->select('cuttings.*')
            ->groupBy('cuttings.produk_bahan_baku')
            ->get();
        if ($summaryProductFromCuttingDust) {
            foreach ($summaryProductFromCuttingDust as $key => $summaryProductFromCuttingDust) {
                $sumTotalNettoSortingShell = DB::table('cuttings')
                    ->join('share_lines', 'share_lines.id', 'cuttings.id_share_line')
                    // ->where('cuttings.id_share_line', $this->share_line)
                    ->where('cuttings.id_production', $this->production)
                    ->where('cuttings.id_label', $this->label)
                    // ->where('cuttings.no_bagian', $summaryProductFromCuttingDust->no_bagian)
                    // ->where('cuttings.no_urut', $summaryProductFromCuttingDust->no_urut)
                    ->where('cuttings.produk_bahan_baku', $summaryProductFromCuttingDust->produk_bahan_baku)
                    ->where('cuttings.status_sorting', 0)
                    ->where('cuttings.status', 5)
                    ->where('share_lines.line', $getLineIDName)
                    ->where('share_lines.shift', $this->shift)
                    ->where('share_lines.id_supervisor', $this->supervisor)
                    ->pluck('cuttings.berat_netto_cutting')
                    ->sum();
                $calcPercentsSortingShell = number_format(($sumTotalNettoSortingShell / $totalSumCrackingByLabelAndShift) * 100, 2);
                array_push($dataSummaryProduct, [
                    'number' => $summaryProductFromCuttingDust->no_bagian,
                    'product' => $summaryProductFromCuttingDust->produk_bahan_baku,
                    'target' => '-',
                    'netto' => $sumTotalNettoSortingShell,
                    'percent' => $calcPercentsSortingShell,
                    'deviation' => '0%',
                ]);
                $subTotalSummaryProduct += $sumTotalNettoSortingShell;
            }
        }
        $subTotalPercentsSummaryProduct = number_format(($subTotalSummaryProduct / $totalSumCrackingByLabelAndShift) * 100, 2);
        $summaryByProductFromCuttingReject = DB::table('cuttings')
            ->join('share_lines', 'share_lines.id', 'cuttings.id_share_line')
            // ->where('cuttings.id_share_line', $this->share_line)
            ->where('cuttings.id_production', $this->production)
            ->where('cuttings.id_label', $this->label)
            ->whereIn('cuttings.status_sorting', [0])
            // ->whereNotIn('cuttings.status',[92,93,94,95,96,97,98,99])
            ->whereIn('cuttings.status', [6])
            ->where('share_lines.line', $getLineIDName)
            ->where('share_lines.shift', $this->shift)
            ->where('share_lines.id_supervisor', $this->supervisor)
            ->pluck('cuttings.berat_netto_cutting')
            ->sum();
        $summaryByProductFromUltravioletReject = DB::table('ultraviolets')
            ->join('share_lines', 'share_lines.id', 'ultraviolets.id_share_line')
            // ->where('ultraviolets.id_share_line', $this->share_line)
            ->where('ultraviolets.id_production', $this->production)
            ->where('ultraviolets.id_label', $this->label)
            ->whereIn('ultraviolets.status_sorting', [0])
            // ->whereNotIn('ultraviolets.status',[92,93,94,95,96,97,98,99])
            ->whereNotIn('ultraviolets.status_ultraviolet', [ /* 95, */96, 97, 98, 99])
            ->where('ultraviolets.produk_bahan_baku', 'LIKE', '%Jamur%')
            ->where('share_lines.line', $getLineIDName)
            ->where('share_lines.shift', $this->shift)
            ->where('share_lines.id_supervisor', $this->supervisor)
            ->pluck('ultraviolets.berat_netto_ultraviolet')
            ->sum();
        if ($summaryByProductFromUltravioletReject) {
            $nettoSummaryByProduct = $summaryByProductFromUltravioletReject;
            $calcPercentsSummaryByProduct = number_format(($summaryByProductFromUltravioletReject / $totalSumCrackingByLabelAndShift) * 100, 2);
        } else {
            $nettoSummaryByProduct = $summaryByProductFromCuttingReject;
            $calcPercentsSummaryByProduct = number_format(($summaryByProductFromCuttingReject / $totalSumCrackingByLabelAndShift) * 100, 2);
        }
        array_push($dataSummaryByProduct, [
            'number' => '',
            'product' => 'Jamur',
            'target' => '-',
            'netto' => $nettoSummaryByProduct,
            'percent' => $calcPercentsSummaryByProduct,
            'deviation' => '0%',
        ]);
        $summaryByProductFromSorting = DB::table('sortings')
            ->join('share_lines', 'share_lines.id', 'sortings.id_share_line')
            // ->where('sortings.id_share_line', $this->share_line)
            ->where('sortings.id_production', $this->production)
            ->where('sortings.id_label', $this->label)
            ->whereIn('sortings.status_sorting', [0])
            ->where('sortings.status', 0)
            ->where('share_lines.line', $getLineIDName)
            ->where('share_lines.shift', $this->shift)
            ->where('share_lines.id_supervisor', $this->supervisor)
            ->select('sortings.*')
            ->groupBy('sortings.produk_bahan_baku')
            ->get();
        $sumSummaryByProductFromSorting = DB::table('sortings')
            ->join('share_lines', 'share_lines.id', 'sortings.id_share_line')
            // ->where('sortings.id_share_line', $this->share_line)
            ->where('sortings.id_production', $this->production)
            ->where('sortings.id_label', $this->label)
            ->whereIn('sortings.status_sorting', [0])
            ->where('sortings.status', 0)
            ->where('share_lines.line', $getLineIDName)
            ->where('share_lines.shift', $this->shift)
            ->where('share_lines.id_supervisor', $this->supervisor)
            ->pluck('sortings.berat_netto_sorting')
            ->sum();
        foreach ($summaryByProductFromSorting as $key => $summaryByProductFromSorting) {
            $sumTotalNettoSorting = DB::table('sortings')
                ->join('share_lines', 'share_lines.id', 'sortings.id_share_line')
                // ->where('sortings.id_share_line', $this->share_line)
                ->where('sortings.id_production', $this->production)
                ->where('sortings.id_label', $this->label)
                // ->where('sortings.no_bagian', $summaryByProductFromSorting->no_bagian)
                // ->where('sortings.no_urut', $summaryByProductFromSorting->no_urut)
                ->where('sortings.produk_bahan_baku', $summaryByProductFromSorting->produk_bahan_baku)
                ->where('sortings.status_sorting', 0)
                ->where('sortings.status', 0)
                ->where('share_lines.line', $getLineIDName)
                ->where('share_lines.shift', $this->shift)
                ->where('share_lines.id_supervisor', $this->supervisor)
                ->pluck('sortings.berat_netto_sorting')
                ->sum();
            $calcPercentsSorting = number_format(($sumTotalNettoSorting / $totalSumCrackingByLabelAndShift) * 100, 2);
            array_push($dataSummaryByProduct, [
                'number' => $summaryByProductFromSorting->no_bagian,
                'product' => $summaryByProductFromSorting->produk_bahan_baku,
                'target' => '-',
                'netto' => $sumTotalNettoSorting,
                'percent' => $calcPercentsSorting,
                'deviation' => '0%',
            ]);
        }
        $summaryByProductFromUltravioletShell = DB::table('ultraviolets')
            ->join('share_lines', 'share_lines.id', 'ultraviolets.id_share_line')
            // ->where('ultraviolets.id_share_line', $this->share_line)
            ->where('ultraviolets.id_production', $this->production)
            ->where('ultraviolets.id_label', $this->label)
            ->where('ultraviolets.status_sorting', 0)
            ->where('ultraviolets.status_ultraviolet', 95)
            ->whereNot('ultraviolets.produk_bahan_baku', 'LIKE', '%Jamur%')
            ->where('share_lines.line', $getLineIDName)
            ->where('share_lines.shift', $this->shift)
            ->where('share_lines.id_supervisor', $this->supervisor)
            ->select('ultraviolets.*')
            ->groupBy('ultraviolets.produk_bahan_baku')
            ->get();
        $sumSummaryByProductFromUltravioletShell = DB::table('ultraviolets')
            ->join('share_lines', 'share_lines.id', 'ultraviolets.id_share_line')
            // ->where('ultraviolets.id_share_line', $this->share_line)
            ->where('ultraviolets.id_production', $this->production)
            ->where('ultraviolets.id_label', $this->label)
            ->where('ultraviolets.status_sorting', 0)
            ->where('ultraviolets.status_ultraviolet', 95)
            ->whereNot('ultraviolets.produk_bahan_baku', 'LIKE', '%Jamur%')
            ->where('share_lines.line', $getLineIDName)
            ->where('share_lines.shift', $this->shift)
            ->where('share_lines.id_supervisor', $this->supervisor)
            ->pluck('ultraviolets.berat_netto_ultraviolet')
            ->sum();
        foreach ($summaryByProductFromUltravioletShell as $key => $summaryByProductFromUltravioletShell) {
            $sumTotalNettoUltravioletShell = DB::table('ultraviolets')
                ->join('share_lines', 'share_lines.id', 'ultraviolets.id_share_line')
                // ->where('ultraviolets.id_share_line', $this->share_line)
                ->where('ultraviolets.id_production', $this->production)
                ->where('ultraviolets.id_label', $this->label)
                // ->where('ultraviolets.no_bagian', $summaryByProductFromUltravioletShell->no_bagian)
                ->where('ultraviolets.produk_bahan_baku', $summaryByProductFromUltravioletShell->produk_bahan_baku)
                ->where('ultraviolets.status_sorting', 0)
                ->where('ultraviolets.status_ultraviolet', 95)
                ->whereNot('ultraviolets.produk_bahan_baku', 'LIKE', '%Jamur%')
                ->where('share_lines.line', $getLineIDName)
                ->where('share_lines.shift', $this->shift)
                ->where('share_lines.id_supervisor', $this->supervisor)
                ->pluck('ultraviolets.berat_netto_ultraviolet')
                ->sum();
            $calcPercentsUltravioletShell = number_format(($sumTotalNettoUltravioletShell / $totalSumCrackingByLabelAndShift) * 100, 2);
            array_push($dataSummaryByProduct, [
                'number' => $summaryByProductFromUltravioletShell->no_bagian,
                'product' => $summaryByProductFromUltravioletShell->produk_bahan_baku,
                'target' => '-',
                'netto' => $sumTotalNettoUltravioletShell,
                'percent' => $calcPercentsUltravioletShell,
                'deviation' => '0%',
            ]);
        }
        $subTotalSummaryByProduct = $summaryByProductFromUltravioletReject + $sumSummaryByProductFromSorting + $sumSummaryByProductFromUltravioletShell;
        $subTotalPercentsSummaryByProduct = number_format(($subTotalSummaryByProduct / $totalSumCrackingByLabelAndShift) * 100, 2);
        $getSummaryShrinkAll = $sumCrackingByLabelAndShift + $sumShrinkCrackingByLabelAndShift - $subTotalSummaryProduct - $subTotalSummaryByProduct;
        $subTotalPercentsSummaryShrinkAll = number_format(($getSummaryShrinkAll / $totalSumCrackingByLabelAndShift) * 100, 2);
        array_push($dataSummaryShrinked, [
            'number' => 1,
            'product' => 'Penyusutan',
            'target' => '-',
            'netto' => $getSummaryShrinkAll,
            'percent' => $subTotalPercentsSummaryShrinkAll,
            'deviation' => '0%',
        ]);
        /* Total Production */
        $dataTotalProduction = [];
        $dataTotalProduction = array_fill_keys(array_keys($dataTotalProduction), 0);
        $subTotalProduction = $subTotalSummaryProduct + $subTotalSummaryByProduct + $getSummaryShrinkAll;
        $subTotalPercentsTotalProduction = number_format(($subTotalProduction / $totalSumCrackingByLabelAndShift) * 100, 2);
        array_push($dataTotalProduction, [
            'number' => 1,
            'product' => '',
            'target' => '-',
            'netto' => $subTotalProduction,
            'percent' => $subTotalPercentsTotalProduction,
            'deviation' => '0%',
        ]);

        $dataShareLine = DB::table('share_lines')
            // ->join('shifts', 'shifts.id', 'share_lines.shift')
            ->join('users as leader', 'leader.id', 'share_lines.id_leader')
            ->join('users as supervisor', 'supervisor.id', 'share_lines.id_supervisor')
            ->select('share_lines.*', 'leader.name as leader', 'supervisor.name as supervisor')
            ->where('id_production', $this->production)
            ->where('id_label', $this->label)
            ->where('id_supervisor', $this->supervisor)
            ->where('shift', $this->shift)
            ->where('line', $getLineIDName)
            ->first();
        $pluckDataUserShareLine = DB::table('share_lines')
            ->where('id_production', $this->production)
            ->where('id_label', $this->label)
            ->where('id_supervisor', $this->supervisor)
            ->where('shift', $this->shift)
            ->where('line', $getLineIDName)
            ->pluck('share_lines.id_user_line')
            ->first();
        $explodedUserLine = explode(',', $pluckDataUserShareLine);
        $usersForLine = DB::table('users')
            ->select('users.name')
            ->whereIn('users.id', $explodedUserLine)
            ->get();

        return view('report.production-by-line', [
            'lines' => $getLineIDName,
            'labels' => $labels,
            'production' => $production,
            'rawMaterials' => $rawMaterials,
            'supplier' => $supplier,
            'shift' => $shift,
            'supervisor' => $supervisor,
            'totalManPower' => $totalManPower,
            'workHours' => $workHours,
            'getDate' => $getDate,
            'dataShareLine' => $dataShareLine,
            'usersForLine' => $usersForLine,
            /* Cracking */
            'sumCrackingByLabelAndShift' => number_format($sumCrackingByLabelAndShift, 2),
            'sumShrinkCrackingByLabelAndShift' => number_format($sumShrinkCrackingByLabelAndShift, 2),
            'totalSumCrackingByLabelAndShift' => number_format($totalSumCrackingByLabelAndShift, 2),
            'calcForShrinkPercents' => number_format($calcForShrinkPercents, 2),
            'dataCrackingProduct' => $dataCrackingProduct,
            /* Sorting */
            'dataInputTotalWeightSorting' => $sumCrackingByLabelAndShift,
            'finalSumShrinkSorting' => number_format($finalSumShrinkSorting, 2),
            'calcPercentsShrinkSorting' => number_format($calcPercentsShrinkSorting, 2),
            'subTotalProductNettoSorting' => number_format($subTotalProductNettoSorting, 2),
            'subTotalProductPercentSorting' => number_format($subTotalProductPercentSorting, 2),
            'subTotalByProductNettoSorting' => number_format($subTotalByProductNettoSorting, 2),
            'subTotalByProductPercentSorting' => number_format($subTotalByProductPercentSorting, 2),
            'dataSortingProduct' => $dataSortingProduct,
            'dataSortingByProduct' => $dataSortingByProduct,
            /* Cutting */
            'dataInputTotalWeightCutting' => $dataInputTotalWeightCutting,
            'finalSumShrinkCutting' => number_format($finalSumShrinkCutting, 2),
            'calcPercentsShrinkCutting' => number_format($calcPercentsShrinkCutting, 2),
            'subTotalProductNettoCutting' => number_format($subTotalProductNettoCutting, 2),
            'subTotalProductPercentCutting' => number_format($subTotalProductPercentCutting, 2),
            'subTotalByProductNettoCutting' => number_format($subTotalByProductNettoCutting, 2),
            'subTotalByProductPercentCutting' => number_format($subTotalByProductPercentCutting, 2),
            'dataCuttingProduct' => $dataCuttingProduct,
            'dataCuttingByProduct' => $dataCuttingByProduct,
            /* Ultraviolet */
            'dataInputTotalWeightUltraviolet' => $calcFinishUltraviolet,
            'finalSumShrinkUltraviolet' => number_format($finalSumShrinkUltraviolet, 2),
            'calcPercentsShrinkUltraviolet' => number_format($calcPercentsShrinkUltraviolet, 2),
            'subTotalProductNettoUltraviolet' => number_format($subTotalProductNettoUltraviolet, 2),
            'subTotalProductPercentUltraviolet' => number_format($subTotalProductPercentUltraviolet, 2),
            'subTotalByProductNettoUltraviolet' => number_format($subTotalByProductNettoUltraviolet, 2),
            'subTotalByProductPercentUltraviolet' => number_format($subTotalByProductPercentUltraviolet, 2),
            'dataUltravioletProduct' => $dataUltravioletProduct,
            'dataUltravioletByProduct' => $dataUltravioletByProduct,
            /* Summary */
            'dataSummaryProduct' => $dataSummaryProduct,
            'dataSummaryByProduct' => $dataSummaryByProduct,
            'dataSummaryShrinked' => $dataSummaryShrinked,
            'subTotalSummaryProduct' => number_format($subTotalSummaryProduct, 2),
            'subTotalPercentsSummaryProduct' => number_format($subTotalPercentsSummaryProduct, 2),
            'subTotalSummaryByProduct' => number_format($subTotalSummaryByProduct, 2),
            'subTotalPercentsSummaryByProduct' => number_format($subTotalPercentsSummaryByProduct, 2),
            'subTotalSummaryShrinkAll' => number_format($getSummaryShrinkAll, 2),
            'subTotalPercentsSummaryShrinkAll' => number_format($subTotalPercentsSummaryShrinkAll, 2),
            /* Total Production */
            'dataTotalProduction' => $dataTotalProduction,
            'subTotalProduction' => number_format($subTotalProduction, 2),
            'subTotalPercentsTotalProduction' => number_format($subTotalPercentsTotalProduction, 2),
        ])
            ->with('dataCrackingProduct', json_encode($dataCrackingProduct, true))
            ->with('dataSortingProduct', json_encode($dataSortingProduct, true))
            ->with('dataSortingByProduct', json_encode($dataSortingByProduct, true))
            ->with('dataCuttingProduct', json_encode($dataCuttingProduct, true))
            ->with('dataCuttingByProduct', json_encode($dataCuttingByProduct, true))
            ->with('dataUltravioletProduct', json_encode($dataUltravioletProduct, true))
            ->with('dataUltravioletByProduct', json_encode($dataUltravioletByProduct, true))
            ->with('dataSummaryProduct', json_encode($dataSummaryProduct, true))
            ->with('dataSummaryByProduct', json_encode($dataSummaryByProduct, true))
            ->with('dataSummaryShrinked', json_encode($dataSummaryShrinked, true))
            ->with('dataTotalProduction', json_encode($dataTotalProduction, true));
    }
}
