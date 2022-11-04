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

class ProductionReportsSummary implements FromView, WithStyles
{
    use Exportable;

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

    public function styles(Worksheet $sheet)
    {
        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize('18');
        // Header
        $sheet->getStyle('A3')->getFont()->setBold(
        true)->setSize('12');
        $sheet->getStyle('A4')->getFont()->setBold(
        true)->setSize('12');
        $sheet->getStyle('A5')->getFont()->setBold(
        true)->setSize('12');
        $sheet->getStyle('A6')->getFont()->setBold(true)->setSize('12');
        $sheet->getStyle(
        'D3')->getFont()->setBold(true)->setSize('12');
        $sheet->getStyle(
        'D4')->getFont()->setBold(true)->setSize('12');
        $sheet->getStyle(
        'D5')->getFont()->setBold(true)->setSize('12');
        $sheet->getStyle('D6')->getFont()->setBold(true)->setSize('12');
        // Column Table
        // $sheet->getStyle('A15')->getFont()->setBold(true)->setSize('12');
        // $sheet->getStyle('B15')->getFont()->setBold(true)->setSize('12');
        // $sheet->getStyle('C15')->getFont()->setBold(true)->setSize('12');
        // $sheet->getStyle('D15')->getFont()->setBold(true)->setSize('12');
        // $sheet->getStyle('E15')->getFont()->setBold(true)->setSize('12');
        // // Table TTD
        // $sheet->getStyle('A22')->getFont()->setBold(true)->setSize('12');
        // $sheet->getStyle('B22')->getFont()->setBold(true)->setSize('12');
        // $sheet->getStyle('C22')->getFont()->setBold(true)->setSize('12');
        // $sheet->getStyle('D22')->getFont()->setBold(true)->setSize('12');
        // $sheet->getStyle('E22')->getFont()->setBold(true)->setSize('12');
        foreach (range('A', 'E') as $column) {
            $sheet->getColumnDimension($column)->setAutoSize(true);
        }
        $sheet->setTitle('PROD. NMSA - 1 | '. date('d-m-Y'));
        $sheet->getStyle('A8:E13')->applyFromArray([
            'borders' => [
                'allBorders' => [
                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                    'color' => ['argb' => '000000'],
                ],
            ]
        ]);
        return $sheet;
    }

    public function view(): View
    {
        $labels = DB::table('labels')
            ->where('id',$this->label)
            ->select('labels.*')
            ->first();
        $production = DB::table('productions')
            ->where('id',$this->production)
            ->select('productions.*')
            ->first();
        $rawMaterials = DB::table('raw_materials')
            ->where('id',$labels->id_bahan_baku)
            ->select('raw_materials.*')
            ->first();
        $supplier = DB::table('suppliers')
            ->where('id',$labels->id_supplier)
            ->select('suppliers.*')
            ->first();
        $shift = DB::table('shifts')
            ->where('id',$this->shift)
            ->select('shifts.*')
            ->first();
        $supervisor = DB::table('users')
            ->where('id',$this->supervisor)
            ->select('users.*')
            ->first();
        $totalManPower = 0;
        $workHours = 0;
        $dataCrackingProduct = [];
        $dataCrackingProduct = array_fill_keys(array_keys($dataCrackingProduct), 0);
        /* Cracking */
        $sumCrackingByLabelAndShift = DB::table('crackings')
            ->join('productions','productions.id','crackings.id_production')
            ->join('labels','labels.id','crackings.id_label')
            ->join('shifts','shifts.id','productions.shift')
            ->where('crackings.id_production',$this->production)
            ->where('crackings.id_label',$this->label)
            ->where('productions.id',$this->production)
            ->where('productions.shift',$this->shift)
            ->where('labels.id',$this->label)
            ->pluck('crackings.berat_netto_cracking')
            ->sum();
        $sumShrinkCrackingByLabelAndShift = DB::table('crackings')
            ->join('productions','productions.id','crackings.id_production')
            ->join('labels','labels.id','crackings.id_label')
            ->join('shifts','shifts.id','productions.shift')
            ->where('crackings.id_production',$this->production)
            ->where('crackings.id_label',$this->label)
            ->where('productions.id',$this->production)
            ->where('productions.shift',$this->shift)
            ->where('labels.id',$this->label)
            ->pluck('crackings.susut_cracking')
            ->sum();
        $totalSumCrackingByLabelAndShift = $sumCrackingByLabelAndShift + $sumShrinkCrackingByLabelAndShift;
        $calcPercents = $sumCrackingByLabelAndShift/$totalSumCrackingByLabelAndShift*100;
        $calcForShrinkPercents = $sumShrinkCrackingByLabelAndShift/$totalSumCrackingByLabelAndShift*100;
        $getCrackingByLabelAndShift = DB::table('crackings')
            ->join('productions','productions.id','crackings.id_production')
            ->join('labels','labels.id','crackings.id_label')
            ->join('shifts','shifts.id','productions.shift')
            ->join('raw_materials','raw_materials.id','labels.id_bahan_baku')
            ->where('crackings.id_production',$this->production)
            ->where('crackings.id_label',$this->label)
            ->where('productions.id',$this->production)
            ->where('productions.shift',$this->shift)
            ->where('labels.id',$this->label)
            ->select('crackings.*','raw_materials.nama_bahan_baku')
            ->first();
        array_push($dataCrackingProduct, [
            'number' => '',
            'product' => $getCrackingByLabelAndShift->nama_bahan_baku,
            'target' => '-',
            'netto' => $sumCrackingByLabelAndShift,
            'percent' => $calcPercents,
            'deviation' => '0%',
        ]);
        /* Sorting */
        $dataSortingProduct = [];
        $dataSortingProduct = array_fill_keys(array_keys($dataSortingProduct), 0);
        $dataSortingByProduct = [];
        $dataSortingByProduct = array_fill_keys(array_keys($dataSortingByProduct), 0);
        $dataInputTotalWeightSorting = DB::table('sortings')
            ->join('share_lines', 'share_lines.id', 'sortings.id_share_line')
            //->where('sortings.status_sorting',1)
            //->where('sortings.id_share_line', $this->share_line)
            ->where('sortings.id_production', $this->production)
            ->where('sortings.id_label', $this->label)
            //->whereIn('sortings.status',[/* 0, */1])
            ->whereNot('sortings.berat_bruto_sorting',0)
            ->whereNot('sortings.berat_keranjang_sorting',0)
            ->whereNot('sortings.berat_netto_sorting',0)
            ->whereNot('sortings.susut_sorting',null)
            ->where('share_lines.shift',$this->shift)
            ->where('share_lines.id_supervisor',$this->supervisor)
            ->pluck('sortings.berat_netto_sorting')
            ->sum();
        $subTotalProductNettoSorting = DB::table('sortings')
            ->join('share_lines', 'share_lines.id', 'sortings.id_share_line')
            //->where('sortings.id_share_line', $this->share_line)
            ->where('sortings.id_production', $this->production)
            ->where('sortings.id_label', $this->label)
            ->whereIn('sortings.status_sorting',[1])
            ->whereNotIn('sortings.status',[96,97,98,99])
            ->where('share_lines.shift',$this->shift)
            ->where('share_lines.id_supervisor',$this->supervisor)
            ->pluck('sortings.berat_netto_sorting')
            ->sum();
        $subTotalProductPercentSorting = number_format($subTotalProductNettoSorting/$dataInputTotalWeightSorting*100,2);
        $subTotalByProductNettoSorting = DB::table('sortings')
            ->join('share_lines', 'share_lines.id', 'sortings.id_share_line')
            //->where('sortings.id_share_line', $this->share_line)
            ->where('sortings.id_production', $this->production)
            ->where('sortings.id_label', $this->label)
            ->whereIn('sortings.status_sorting',[0])
            ->whereNotIn('sortings.status',[96,97,98,99])
            ->where('share_lines.shift',$this->shift)
            ->where('share_lines.id_supervisor',$this->supervisor)
            ->pluck('sortings.berat_netto_sorting')
            ->sum();
        $subTotalByProductPercentSorting = number_format($subTotalByProductNettoSorting/$dataInputTotalWeightSorting*100,2);
        $finalSumShrinkSorting = ($dataInputTotalWeightSorting - ($subTotalProductNettoSorting + $subTotalByProductNettoSorting));
        $calcPercentsShrinkSorting = number_format($finalSumShrinkSorting/$dataInputTotalWeightSorting*100,2);
        $getDataSortingProduct = DB::table('sortings')
            ->join('share_lines', 'share_lines.id', 'sortings.id_share_line')
            //->where('sortings.id_share_line', $this->share_line)
            ->where('sortings.id_production', $this->production)
            ->where('sortings.id_label', $this->label)
            ->whereIn('sortings.status_sorting',[1])
            ->whereNotIn('sortings.status',[96,97,98,99])
            ->where('share_lines.shift',$this->shift)
            ->where('share_lines.id_supervisor',$this->supervisor)
            ->select('sortings.*')
            ->get();
        foreach($getDataSortingProduct as $key=>$getDataSortingProduct) {
            $sumTotalShrinkSorting = DB::table('sortings')
                ->join('share_lines', 'share_lines.id', 'sortings.id_share_line')
                //->where('sortings.id_share_line', $this->share_line)
                ->where('sortings.id_production', $this->production)
                ->where('sortings.id_label', $this->label)
                ->where('sortings.no_bagian', $getDataSortingProduct->no_bagian)
                ->where('sortings.no_urut', $getDataSortingProduct->no_urut)
                ->where('sortings.status_sorting',1)
                ->whereNotIn('sortings.status',[96,97,98,99])
                ->where('share_lines.shift',$this->shift)
                ->where('share_lines.id_supervisor',$this->supervisor)
                ->pluck('sortings.susut_sorting')
                ->sum();
            $sumTotalShrinkRejectSorting = DB::table('sortings')
                ->join('share_lines', 'share_lines.id', 'sortings.id_share_line')
                //->where('sortings.id_share_line', $this->share_line)
                ->where('sortings.id_production', $this->production)
                ->where('sortings.id_label', $this->label)
                ->where('sortings.no_bagian', $getDataSortingProduct->no_bagian)
                ->where('sortings.no_urut', $getDataSortingProduct->no_urut)
                ->where('sortings.status_sorting',0)
                ->where('share_lines.shift',$this->shift)
                ->where('share_lines.id_supervisor',$this->supervisor)
                ->pluck('sortings.berat_netto_sorting')
                ->sum();
            $finalSumSorting = $sumTotalShrinkSorting - $sumTotalShrinkRejectSorting;
            $calcForPercentSorting = $dataInputTotalWeightSorting - $finalSumSorting;
            $calcPercentsSorting = number_format($getDataSortingProduct->berat_netto_sorting/$dataInputTotalWeightSorting*100,2);
            array_push($dataSortingProduct, [
                'number' => $getDataSortingProduct->no_bagian,
                'product' => $getDataSortingProduct->produk_bahan_baku,
                'target' => '-',
                'netto' => $getDataSortingProduct->berat_netto_sorting,
                'percent' => $calcPercentsSorting,
                'deviation' => '0%',
            ]);
        }
        $getDataSortingByProduct = DB::table('sortings')
            ->join('share_lines', 'share_lines.id', 'sortings.id_share_line')
            //->where('sortings.id_share_line', $this->share_line)
            ->where('sortings.id_production', $this->production)
            ->where('sortings.id_label', $this->label)
            ->whereIn('sortings.status_sorting',[0])
            ->whereNotIn('sortings.status',[96,97,98,99])
            ->where('share_lines.shift',$this->shift)
            ->where('share_lines.id_supervisor',$this->supervisor)
            ->select('sortings.*')
            ->get();
        foreach($getDataSortingByProduct as $key=>$getDataSortingByProduct) {
            $sumTotalShrinkSorting = DB::table('sortings')
                ->join('share_lines', 'share_lines.id', 'sortings.id_share_line')
                //->where('sortings.id_share_line', $this->share_line)
                ->where('sortings.id_production', $this->production)
                ->where('sortings.id_label', $this->label)
                ->where('sortings.no_bagian', $getDataSortingByProduct->no_bagian)
                ->where('sortings.no_urut', $getDataSortingProduct->no_urut)
                ->where('sortings.status_sorting',1)
                ->whereNotIn('sortings.status',[96,97,98,99])
                ->where('share_lines.shift',$this->shift)
                ->where('share_lines.id_supervisor',$this->supervisor)
                ->pluck('sortings.susut_sorting')
                ->sum();
            $sumTotalShrinkRejectSorting = DB::table('sortings')
                ->join('share_lines', 'share_lines.id', 'sortings.id_share_line')
                //->where('sortings.id_share_line', $this->share_line)
                ->where('sortings.id_production', $this->production)
                ->where('sortings.id_label', $this->label)
                ->where('sortings.no_bagian', $getDataSortingByProduct->no_bagian)
                ->where('sortings.no_urut', $getDataSortingProduct->no_urut)
                ->where('sortings.status_sorting',0)
                ->whereNotIn('sortings.status',[96,97,98,99])
                ->where('share_lines.shift',$this->shift)
                ->where('share_lines.id_supervisor',$this->supervisor)
                ->pluck('sortings.berat_netto_sorting')
                ->sum();
            $finalSumSorting = $sumTotalShrinkSorting - $sumTotalShrinkRejectSorting;
            $calcForPercentSorting = $dataInputTotalWeightSorting - $finalSumSorting;
            $calcPercentsSorting = number_format($getDataSortingByProduct->berat_netto_sorting/$dataInputTotalWeightSorting*100,2);
            array_push($dataSortingByProduct, [
                'number' => $getDataSortingByProduct->no_bagian,
                'product' => $getDataSortingByProduct->produk_bahan_baku,
                'target' => '-',
                'netto' => $getDataSortingByProduct->berat_netto_sorting,
                'percent' => $calcPercentsSorting,
                'deviation' => '0%',
            ]);
        }
        /* Cutting */
        $dataCuttingProduct = [];
        $dataCuttingProduct = array_fill_keys(array_keys($dataCuttingProduct), 0);
        $dataCuttingByProduct = [];
        $dataCuttingByProduct = array_fill_keys(array_keys($dataCuttingByProduct), 0);
        $dataInputTotalWeightCutting = DB::table('sortings')
            ->join('share_lines', 'share_lines.id', 'sortings.id_share_line')
            //->where('sortings.status_sorting',1)
            //->where('sortings.id_share_line', $this->share_line)
            ->where('sortings.id_production', $this->production)
            ->where('sortings.id_label', $this->label)
            ->whereIn('sortings.status',[/* 0, */1])
            ->whereNot('sortings.berat_bruto_sorting',0)
            ->whereNot('sortings.berat_keranjang_sorting',0)
            ->whereNot('sortings.berat_netto_sorting',0)
            ->whereNot('sortings.susut_sorting',null)
            ->where('share_lines.shift',$this->shift)
            ->where('share_lines.id_supervisor',$this->supervisor)
            ->pluck('sortings.berat_netto_sorting')
            ->sum();
        $sumTotalShrinkCutting = DB::table('cuttings')
            ->join('share_lines', 'share_lines.id', 'cuttings.id_share_line')
            //->where('cuttings.id_share_line', $this->share_line)
            ->where('cuttings.id_production', $this->production)
            ->where('cuttings.id_label', $this->label)
            ->where('cuttings.status_sorting',1)
            ->where('cuttings.finish_tracing',null)
            ->where('cuttings.reject_tracing',null)
            ->whereNotIn('cuttings.status',[4,5])
            ->where('share_lines.shift',$this->shift)
            ->where('share_lines.id_supervisor',$this->supervisor)
            ->pluck('cuttings.susut_cutting')
            ->sum();
        $sumTotalShrinkRejectCutting = DB::table('cuttings')
            ->join('share_lines', 'share_lines.id', 'cuttings.id_share_line')
            //->where('cuttings.id_share_line', $this->share_line)
            ->where('cuttings.id_production', $this->production)
            ->where('cuttings.id_label', $this->label)
            ->where('cuttings.status_sorting',0)
            ->where('cuttings.finish_tracing',null)
            ->where('cuttings.reject_tracing',null)
            ->whereNotIn('cuttings.status',[4,5])
            ->where('share_lines.shift',$this->shift)
            ->where('share_lines.id_supervisor',$this->supervisor)
            ->pluck('cuttings.berat_netto_cutting')
            ->sum();
        $sumTotalShrinkDustCutting = DB::table('cuttings')
            ->join('share_lines', 'share_lines.id', 'cuttings.id_share_line')
            //->where('cuttings.id_share_line', $this->share_line)
            ->where('cuttings.id_production', $this->production)
            ->where('cuttings.id_label', $this->label)
            ->whereIn('cuttings.status',[5])
            ->where('cuttings.finish_tracing',null)
            ->where('cuttings.reject_tracing',null)
            ->where('share_lines.shift',$this->shift)
            ->where('share_lines.id_supervisor',$this->supervisor)
            ->pluck('cuttings.berat_netto_cutting')
            ->sum();
        $finalSumShrinkCutting = $sumTotalShrinkCutting - $sumTotalShrinkRejectCutting - $sumTotalShrinkDustCutting;
        $calcPercentsShrinkCutting = number_format($finalSumShrinkCutting/$dataInputTotalWeightCutting*100,2);
        $subTotalProductDustNettoCutting = DB::table('cuttings')
            ->join('share_lines', 'share_lines.id', 'cuttings.id_share_line')
            //->where('cuttings.id_share_line', $this->share_line)
            ->where('cuttings.id_production', $this->production)
            ->where('cuttings.id_label', $this->label)
            ->whereIn('cuttings.status_sorting',[0])
            ->whereIn('cuttings.status',[5])
            ->where('cuttings.produk_bahan_baku','LIKE','%Debu Ayakan%')
            ->where('cuttings.finish_tracing',null)
            ->where('cuttings.reject_tracing',null)
            ->where('share_lines.shift',$this->shift)
            ->where('share_lines.id_supervisor',$this->supervisor)
            ->pluck('cuttings.berat_netto_cutting')
            ->sum();
        $subTotalProductTracingNettoCutting = DB::table('cuttings')
            ->join('share_lines', 'share_lines.id', 'cuttings.id_share_line')
            //->where('cuttings.id_share_line', $this->share_line)
            ->where('cuttings.id_production', $this->production)
            ->where('cuttings.id_label', $this->label)
            ->whereIn('cuttings.status_sorting',[1])
            ->whereIn('cuttings.status',[3,4])
            //->whereNot('cuttings.status',[1,99])
            ->whereNot('cuttings.finish_tracing',null)
            ->whereNot('cuttings.reject_tracing',null)
            ->where('share_lines.shift',$this->shift)
            ->where('share_lines.id_supervisor',$this->supervisor)
            ->pluck('cuttings.berat_netto_cutting')
            ->sum();
        $subTotalProductFinishNettoCutting = DB::table('cuttings')
            ->join('share_lines', 'share_lines.id', 'cuttings.id_share_line')
            //->where('cuttings.id_share_line', $this->share_line)
            ->where('cuttings.id_production', $this->production)
            ->where('cuttings.id_label', $this->label)
            ->whereIn('cuttings.status_sorting',[1])
            ->whereIn('cuttings.status',[1,3])
            ->where('cuttings.finish_tracing',null)
            ->where('cuttings.reject_tracing',null)
            ->where('share_lines.shift',$this->shift)
            ->where('share_lines.id_supervisor',$this->supervisor)
            ->pluck('cuttings.berat_netto_cutting')
            ->sum();
        $subTotalProductNettoCutting = $subTotalProductDustNettoCutting+$subTotalProductTracingNettoCutting+$subTotalProductFinishNettoCutting;
        $subTotalProductPercentCutting = number_format($subTotalProductNettoCutting/$dataInputTotalWeightCutting*100,2);
        $subTotalByProductNettoCutting = DB::table('cuttings')
            ->join('share_lines', 'share_lines.id', 'cuttings.id_share_line')
            //->where('cuttings.id_share_line', $this->share_line)
            ->where('cuttings.id_production', $this->production)
            ->where('cuttings.id_label', $this->label)
            ->where('cuttings.status_sorting',0)
            //->whereIn('cuttings.status',[3,6,99])
            ->where('cuttings.finish_tracing',null)
            ->where('cuttings.reject_tracing',null)
            ->whereNot('cuttings.produk_bahan_baku','LIKE','%Debu Ayakan%')
            ->where('share_lines.shift',$this->shift)
            ->where('share_lines.id_supervisor',$this->supervisor)
            ->pluck('cuttings.berat_netto_cutting')
            ->sum();
        $subTotalByProductPercentCutting = number_format($subTotalByProductNettoCutting/$dataInputTotalWeightCutting*100,2);
        $getDataCuttingTracingProduct = DB::table('cuttings')
            ->join('share_lines', 'share_lines.id', 'cuttings.id_share_line')
            //->where('cuttings.id_share_line', $this->share_line)
            ->where('cuttings.id_production', $this->production)
            ->where('cuttings.id_label', $this->label)
            ->whereIn('cuttings.status_sorting',[1])
            ->whereIn('cuttings.status',[3,4])
            ->whereNot('cuttings.finish_tracing',null)
            ->whereNot('cuttings.reject_tracing',null)
            ->whereNot('cuttings.total_reproses','>=',1)
            ->where('share_lines.shift',$this->shift)
            ->where('share_lines.id_supervisor',$this->supervisor)
            ->select('cuttings.*')
            ->get();
        if($getDataCuttingTracingProduct) {
            foreach($getDataCuttingTracingProduct as $key=>$getDataCuttingTracingProduct) {
                $sumTotalShrinkCutting = DB::table('cuttings')
                    ->join('share_lines', 'share_lines.id', 'cuttings.id_share_line')
                    //->where('cuttings.id_share_line', $this->share_line)
                    ->where('cuttings.id_production', $this->production)
                    ->where('cuttings.id_label', $this->label)
                    ->where('cuttings.no_bagian', $getDataCuttingTracingProduct->no_bagian)
                    ->where('cuttings.no_urut', $getDataCuttingTracingProduct->no_urut)
                    ->where('cuttings.status_sorting',1)
                    ->where('cuttings.finish_tracing',null)
                    ->where('cuttings.reject_tracing',null)
                    ->whereNotIn('cuttings.status',[4,5])
                    ->where('share_lines.shift',$this->shift)
                    ->where('share_lines.id_supervisor',$this->supervisor)
                    ->pluck('cuttings.susut_cutting')
                    ->sum();
                $sumTotalShrinkRejectCutting = DB::table('cuttings')
                    ->join('share_lines', 'share_lines.id', 'cuttings.id_share_line')
                    //->where('cuttings.id_share_line', $this->share_line)
                    ->where('cuttings.id_production', $this->production)
                    ->where('cuttings.id_label', $this->label)
                    ->where('cuttings.no_bagian', $getDataCuttingTracingProduct->no_bagian)
                    ->where('cuttings.no_urut', $getDataCuttingTracingProduct->no_urut)
                    ->where('cuttings.status_sorting',0)
                    ->where('cuttings.finish_tracing',null)
                    ->where('cuttings.reject_tracing',null)
                    ->whereNotIn('cuttings.status',[4,5])
                    ->where('share_lines.shift',$this->shift)
                    ->where('share_lines.id_supervisor',$this->supervisor)
                    ->pluck('cuttings.berat_netto_cutting')
                    ->sum();
                $sumTotalShrinkDustCutting = DB::table('cuttings')
                    ->join('share_lines', 'share_lines.id', 'cuttings.id_share_line')
                    //->where('cuttings.id_share_line', $this->share_line)
                    ->where('cuttings.id_production', $this->production)
                    ->where('cuttings.id_label', $this->label)
                    ->where('cuttings.no_bagian', $getDataCuttingTracingProduct->no_bagian)
                    ->where('cuttings.no_urut', $getDataCuttingTracingProduct->no_urut)
                    ->whereIn('cuttings.status',[3,5])
                    ->where('cuttings.finish_tracing',null)
                    ->where('cuttings.reject_tracing',null)
                    ->where('share_lines.shift',$this->shift)
                    ->where('share_lines.id_supervisor',$this->supervisor)
                    ->pluck('cuttings.berat_netto_cutting')
                    ->sum();
                $finalSumCutting = $sumTotalShrinkCutting - $sumTotalShrinkRejectCutting - $sumTotalShrinkDustCutting;
                $dataInputTotalWeightCutting = DB::table('sortings')
                ->join('share_lines', 'share_lines.id', 'sortings.id_share_line')
                    ->join('share_lines', 'share_lines.id', 'sortings.id_share_line')
                    //->where('sortings.id_share_line', $this->share_line)
                    ->where('sortings.id_production', $this->production)
                    ->where('sortings.id_label', $this->label)
                    //->where('sortings.no_bagian', $getDataCuttingTracingProduct->no_bagian)
                    //->where('sortings.no_urut', $getDataCuttingTracingProduct->no_urut)
                    ->whereIn('sortings.status', [1])
                    ->where('share_lines.shift',$this->shift)
                    ->where('share_lines.id_supervisor',$this->supervisor)
                    ->pluck('sortings.berat_netto_sorting')
                    ->sum();
                $calcForPercentCutting = $dataInputTotalWeightCutting - $finalSumCutting;
                $calcPercentsCutting = number_format($getDataCuttingTracingProduct->berat_netto_cutting/$dataInputTotalWeightCutting*100,2);
                array_push($dataCuttingProduct, [
                    'number' => $getDataCuttingTracingProduct->no_bagian,
                    'product' => $getDataCuttingTracingProduct->produk_bahan_baku,
                    'target' => '-',
                    'netto' => $getDataCuttingTracingProduct->berat_netto_cutting,
                    'percent' => $calcPercentsCutting,
                    'deviation' => '0%',
                ]);
            }
        }
        $getDataCuttingProduct = DB::table('cuttings')
            ->join('share_lines', 'share_lines.id', 'cuttings.id_share_line')
            //->where('cuttings.id_share_line', $this->share_line)
            ->where('cuttings.id_production', $this->production)
            ->where('cuttings.id_label', $this->label)
            ->whereIn('cuttings.status_sorting',[1])
            ->whereIn('cuttings.status',[1,3])
            ->where('cuttings.finish_tracing',null)
            ->where('cuttings.reject_tracing',null)
            ->whereNot('cuttings.total_reproses','>=',1)
            ->where('share_lines.shift',$this->shift)
            ->where('share_lines.id_supervisor',$this->supervisor)
            ->select('cuttings.*')
            ->get();
        foreach($getDataCuttingProduct as $key=>$getDataCuttingProduct) {
            $sumTotalShrinkCutting = DB::table('cuttings')
                ->join('share_lines', 'share_lines.id', 'cuttings.id_share_line')
                //->where('cuttings.id_share_line', $this->share_line)
                ->where('cuttings.id_production', $this->production)
                ->where('cuttings.id_label', $this->label)
                ->where('cuttings.no_bagian', $getDataCuttingProduct->no_bagian)
                ->where('cuttings.no_urut', $getDataCuttingProduct->no_urut)
                ->where('cuttings.status_sorting',1)
                ->where('cuttings.finish_tracing',null)
                ->where('cuttings.reject_tracing',null)
                ->whereNotIn('cuttings.status',[4,5])
                ->where('share_lines.shift',$this->shift)
                ->where('share_lines.id_supervisor',$this->supervisor)
                ->pluck('cuttings.susut_cutting')
                ->sum();
            $sumTotalShrinkRejectCutting = DB::table('cuttings')
                ->join('share_lines', 'share_lines.id', 'cuttings.id_share_line')
                //->where('cuttings.id_share_line', $this->share_line)
                ->where('cuttings.id_production', $this->production)
                ->where('cuttings.id_label', $this->label)
                ->where('cuttings.no_bagian', $getDataCuttingProduct->no_bagian)
                ->where('cuttings.no_urut', $getDataCuttingProduct->no_urut)
                ->where('cuttings.status_sorting',0)
                ->where('cuttings.finish_tracing',null)
                ->where('cuttings.reject_tracing',null)
                ->whereNotIn('cuttings.status',[4,5])
                ->where('share_lines.shift',$this->shift)
                ->where('share_lines.id_supervisor',$this->supervisor)
                ->pluck('cuttings.berat_netto_cutting')
                ->sum();
            $sumTotalShrinkDustCutting = DB::table('cuttings')
                ->join('share_lines', 'share_lines.id', 'cuttings.id_share_line')
                //->where('cuttings.id_share_line', $this->share_line)
                ->where('cuttings.id_production', $this->production)
                ->where('cuttings.id_label', $this->label)
                ->where('cuttings.no_bagian', $getDataCuttingProduct->no_bagian)
                ->where('cuttings.no_urut', $getDataCuttingProduct->no_urut)
                ->whereIn('cuttings.status',[3,5])
                ->where('cuttings.finish_tracing',null)
                ->where('cuttings.reject_tracing',null)
                ->where('share_lines.shift',$this->shift)
                ->where('share_lines.id_supervisor',$this->supervisor)
                ->pluck('cuttings.berat_netto_cutting')
                ->sum();
            $finalSumCutting = $sumTotalShrinkCutting - $sumTotalShrinkRejectCutting - $sumTotalShrinkDustCutting;
            $dataInputTotalWeightCutting = DB::table('sortings')
                ->join('share_lines', 'share_lines.id', 'sortings.id_share_line')
                //->where('sortings.id_share_line', $this->share_line)
                ->where('sortings.id_production', $this->production)
                ->where('sortings.id_label', $this->label)
                //->where('sortings.no_bagian', $getDataCuttingProduct->no_bagian)
                //->where('sortings.no_urut', $getDataCuttingProduct->no_urut)
                ->whereIn('sortings.status', [1])
                ->where('share_lines.shift',$this->shift)
                ->where('share_lines.id_supervisor',$this->supervisor)
                ->pluck('sortings.berat_netto_sorting')
                ->sum();
            $calcForPercentCutting = $dataInputTotalWeightCutting - $finalSumCutting;
            $calcPercentsCutting = number_format($getDataCuttingProduct->berat_netto_cutting/$dataInputTotalWeightCutting*100,2);
            array_push($dataCuttingProduct, [
                'number' => $getDataCuttingProduct->no_bagian,
                'product' => $getDataCuttingProduct->produk_bahan_baku,
                'target' => '-',
                'netto' => $getDataCuttingProduct->berat_netto_cutting,
                'percent' => $calcPercentsCutting,
                'deviation' => '0%',
            ]);
        }
        $getDataCuttingDustProduct = DB::table('cuttings')
            ->join('share_lines', 'share_lines.id', 'cuttings.id_share_line')
            //->where('cuttings.id_share_line', $this->share_line)
            ->where('cuttings.id_production', $this->production)
            ->where('cuttings.id_label', $this->label)
            ->whereIn('cuttings.status_sorting',[0])
            ->whereIn('cuttings.status',[5])
            ->where('cuttings.finish_tracing',null)
            ->where('cuttings.reject_tracing',null)
            ->where('cuttings.produk_bahan_baku','LIKE','%Debu Ayakan%')
            ->whereNot('cuttings.total_reproses','>=',1)
            ->where('share_lines.shift',$this->shift)
            ->where('share_lines.id_supervisor',$this->supervisor)
            ->select('cuttings.*')
            ->get();
        foreach($getDataCuttingDustProduct as $key=>$getDataCuttingDustProduct) {
            $sumTotalShrinkCutting = DB::table('cuttings')
                ->join('share_lines', 'share_lines.id', 'cuttings.id_share_line')
                //->where('cuttings.id_share_line', $this->share_line)
                ->where('cuttings.id_production', $this->production)
                ->where('cuttings.id_label', $this->label)
                ->where('cuttings.no_bagian', $getDataCuttingDustProduct->no_bagian)
                ->where('cuttings.no_urut', $getDataCuttingDustProduct->no_urut)
                ->where('cuttings.status_sorting',1)
                ->where('cuttings.finish_tracing',null)
                ->where('cuttings.reject_tracing',null)
                ->whereNotIn('cuttings.status',[4,5])
                ->where('share_lines.shift',$this->shift)
                ->where('share_lines.id_supervisor',$this->supervisor)
                ->pluck('cuttings.susut_cutting')
                ->sum();
            $sumTotalShrinkRejectCutting = DB::table('cuttings')
                ->join('share_lines', 'share_lines.id', 'cuttings.id_share_line')
                //->where('cuttings.id_share_line', $this->share_line)
                ->where('cuttings.id_production', $this->production)
                ->where('cuttings.id_label', $this->label)
                ->where('cuttings.no_bagian', $getDataCuttingDustProduct->no_bagian)
                ->where('cuttings.no_urut', $getDataCuttingDustProduct->no_urut)
                ->where('cuttings.status_sorting',0)
                ->where('cuttings.finish_tracing',null)
                ->where('cuttings.reject_tracing',null)
                ->whereNotIn('cuttings.status',[4,5])
                ->where('share_lines.shift',$this->shift)
                ->where('share_lines.id_supervisor',$this->supervisor)
                ->pluck('cuttings.berat_netto_cutting')
                ->sum();
            $sumTotalShrinkDustCutting = DB::table('cuttings')
                ->join('share_lines', 'share_lines.id', 'cuttings.id_share_line')
                //->where('cuttings.id_share_line', $this->share_line)
                ->where('cuttings.id_production', $this->production)
                ->where('cuttings.id_label', $this->label)
                ->where('cuttings.no_bagian', $getDataCuttingDustProduct->no_bagian)
                ->where('cuttings.no_urut', $getDataCuttingDustProduct->no_urut)
                ->whereIn('cuttings.status',[3,5])
                ->where('cuttings.finish_tracing',null)
                ->where('cuttings.reject_tracing',null)
                ->where('share_lines.shift',$this->shift)
                ->where('share_lines.id_supervisor',$this->supervisor)
                ->pluck('cuttings.berat_netto_cutting')
                ->sum();
            $finalSumCutting = $sumTotalShrinkCutting - $sumTotalShrinkRejectCutting - $sumTotalShrinkDustCutting;
            $dataInputTotalWeightCutting = DB::table('sortings')
                ->join('share_lines', 'share_lines.id', 'sortings.id_share_line')
                //->where('sortings.id_share_line', $this->share_line)
                ->where('sortings.id_production', $this->production)
                ->where('sortings.id_label', $this->label)
                //->where('sortings.no_bagian', $getDataCuttingDustProduct->no_bagian)
                //->where('sortings.no_urut', $getDataCuttingDustProduct->no_urut)
                ->whereIn('sortings.status', [1])
                ->where('share_lines.shift',$this->shift)
                ->where('share_lines.id_supervisor',$this->supervisor)
                ->pluck('sortings.berat_netto_sorting')
                ->sum();
            $calcForPercentCutting = $dataInputTotalWeightCutting - $finalSumCutting;
            $calcPercentsCutting = number_format($getDataCuttingDustProduct->berat_netto_cutting/$dataInputTotalWeightCutting*100,2);
            array_push($dataCuttingProduct, [
                'number' => $getDataCuttingDustProduct->no_bagian,
                'product' => $getDataCuttingDustProduct->produk_bahan_baku,
                'target' => '-',
                'netto' => $getDataCuttingDustProduct->berat_netto_cutting,
                'percent' => $calcPercentsCutting,
                'deviation' => '0%',
            ]);
        }
        $getDataCuttingByProduct = DB::table('cuttings')
            ->join('share_lines', 'share_lines.id', 'cuttings.id_share_line')
            //->where('cuttings.id_share_line', $this->share_line)
            ->where('cuttings.id_production', $this->production)
            ->where('cuttings.id_label', $this->label)
            ->where('cuttings.status_sorting',0)
            //->whereIn('cuttings.status',[3,6])
            ->where('cuttings.finish_tracing',null)
            ->where('cuttings.reject_tracing',null)
            ->whereNot('cuttings.produk_bahan_baku','LIKE','%Debu Ayakan%')
            ->whereNot('cuttings.total_reproses','>=',1)
            ->where('share_lines.shift',$this->shift)
            ->where('share_lines.id_supervisor',$this->supervisor)
            ->select('cuttings.*')
            ->get();
        foreach($getDataCuttingByProduct as $key=>$getDataCuttingByProduct) {
            $sumTotalShrinkCutting = DB::table('cuttings')
                ->join('share_lines', 'share_lines.id', 'cuttings.id_share_line')
                //->where('cuttings.id_share_line', $this->share_line)
                ->where('cuttings.id_production', $this->production)
                ->where('cuttings.id_label', $this->label)
                ->where('cuttings.no_bagian', $getDataCuttingByProduct->no_bagian)
                ->where('cuttings.no_urut', $getDataCuttingByProduct->no_urut)
                ->where('cuttings.status_sorting',1)
                ->where('cuttings.finish_tracing',null)
                ->where('cuttings.reject_tracing',null)
                ->whereNotIn('cuttings.status',[4,5])
                ->where('share_lines.shift',$this->shift)
                ->where('share_lines.id_supervisor',$this->supervisor)
                ->pluck('cuttings.susut_cutting')
                ->sum();
            $sumTotalShrinkRejectCutting = DB::table('cuttings')
                ->join('share_lines', 'share_lines.id', 'cuttings.id_share_line')
                //->where('cuttings.id_share_line', $this->share_line)
                ->where('cuttings.id_production', $this->production)
                ->where('cuttings.id_label', $this->label)
                ->where('cuttings.no_bagian', $getDataCuttingByProduct->no_bagian)
                ->where('cuttings.no_urut', $getDataCuttingByProduct->no_urut)
                ->where('cuttings.status_sorting',0)
                ->where('cuttings.finish_tracing',null)
                ->where('cuttings.reject_tracing',null)
                ->whereNotIn('cuttings.status',[4,5])
                ->where('share_lines.shift',$this->shift)
                ->where('share_lines.id_supervisor',$this->supervisor)
                ->pluck('cuttings.berat_netto_cutting')
                ->sum();
            $sumTotalShrinkDustCutting = DB::table('cuttings')
                ->join('share_lines', 'share_lines.id', 'cuttings.id_share_line')
                //->where('cuttings.id_share_line', $this->share_line)
                ->where('cuttings.id_production', $this->production)
                ->where('cuttings.id_label', $this->label)
                ->where('cuttings.no_bagian', $getDataCuttingByProduct->no_bagian)
                ->where('cuttings.no_urut', $getDataCuttingByProduct->no_urut)
                ->whereIn('cuttings.status',[3,5])
                ->where('cuttings.finish_tracing',null)
                ->where('cuttings.reject_tracing',null)
                ->where('share_lines.shift',$this->shift)
                ->where('share_lines.id_supervisor',$this->supervisor)
                ->pluck('cuttings.berat_netto_cutting')
                ->sum();
            $finalSumCutting = $sumTotalShrinkCutting - $sumTotalShrinkRejectCutting - $sumTotalShrinkDustCutting;
            $dataInputTotalWeightCutting = DB::table('sortings')
                ->join('share_lines', 'share_lines.id', 'sortings.id_share_line')
                //->where('sortings.id_share_line', $this->share_line)
                ->where('sortings.id_production', $this->production)
                ->where('sortings.id_label', $this->label)
                //->where('sortings.no_bagian', $getDataCuttingByProduct->no_bagian)
                //->where('sortings.no_urut', $getDataCuttingByProduct->no_urut)
                ->whereIn('sortings.status', [1])
                ->where('share_lines.shift',$this->shift)
                ->where('share_lines.id_supervisor',$this->supervisor)
                ->pluck('sortings.berat_netto_sorting')
                ->sum();
            $calcForPercentCutting = $dataInputTotalWeightCutting - $finalSumCutting;
            $calcPercentsCutting = number_format($getDataCuttingByProduct->berat_netto_cutting/$dataInputTotalWeightCutting*100,2);
            array_push($dataCuttingByProduct, [
                'number' => $getDataCuttingByProduct->no_bagian,
                'product' => $getDataCuttingByProduct->produk_bahan_baku,
                'target' => '-',
                'netto' => $getDataCuttingByProduct->berat_netto_cutting,
                'percent' => $calcPercentsCutting,
                'deviation' => '0%',
            ]);
        }
        /* UV */
        $dataUltravioletProduct = [];
        $dataUltravioletProduct = array_fill_keys(array_keys($dataUltravioletProduct), 0);
        $dataUltravioletByProduct = [];
        $dataUltravioletByProduct = array_fill_keys(array_keys($dataUltravioletByProduct), 0);
        $dataFinishSorting = DB::table('sortings')
            ->join('share_lines', 'share_lines.id', 'sortings.id_share_line')
            //->where('sortings.status_sorting',1)
            //->where('sortings.id_share_line', $this->share_line)
            ->where('sortings.id_production', $this->production)
            ->where('sortings.id_label', $this->label)
            ->whereIn('sortings.status',[/* 0, */3])
            ->whereNot('sortings.berat_bruto_sorting',0)
            ->whereNot('sortings.berat_keranjang_sorting',0)
            ->whereNot('sortings.berat_netto_sorting',0)
            ->whereNot('sortings.susut_sorting',null)
            ->where('share_lines.shift',$this->shift)
            ->where('share_lines.id_supervisor',$this->supervisor)
            ->pluck('sortings.berat_netto_sorting')
            ->sum();
        $dataFinishCutting = DB::table('cuttings')
            ->join('share_lines', 'share_lines.id', 'cuttings.id_share_line')
            //->where('cuttings.status_sorting',1)
            //->where('cuttings.id_share_line', $this->share_line)
            ->where('cuttings.id_production', $this->production)
            ->where('cuttings.id_label', $this->label)
            //->whereIn('cuttings.status',[/* 1, */3])
            ->whereIn('cuttings.status',[4,3])
            ->whereNot('cuttings.status',99)
            ->whereNot('cuttings.berat_bruto_cutting',0)
            ->whereNot('cuttings.berat_keranjang_cutting',0)
            ->whereNot('cuttings.berat_netto_cutting',0)
            ->whereNot('cuttings.susut_cutting',null)
            ->where('share_lines.shift',$this->shift)
            ->where('share_lines.id_supervisor',$this->supervisor)
            ->pluck('cuttings.berat_netto_cutting')
            ->sum();
        $calcFinishUltraviolet = $dataFinishSorting + $dataFinishCutting;
        $subTotalProductNettoUltraviolet = DB::table('ultraviolets')
            ->join('share_lines', 'share_lines.id', 'ultraviolets.id_share_line')
            //->where('ultraviolets.id_share_line', $this->share_line)
            ->where('ultraviolets.id_production', $this->production)
            ->where('ultraviolets.id_label', $this->label)
            ->whereIn('ultraviolets.status_sorting',[1,0])
            ->whereNot('ultraviolets.produk_bahan_baku','LIKE','%Jamur UV%')
            ->whereNot('ultraviolets.produk_bahan_baku','LIKE','%Jamur UV Jamur%')
            ->whereNotIn('ultraviolets.status',[96,97,98,99])
            ->whereNotIn('ultraviolets.status_ultraviolet',[96,97,98,99])
            ->where('share_lines.shift',$this->shift)
            ->where('share_lines.id_supervisor',$this->supervisor)
            ->pluck('ultraviolets.berat_netto_ultraviolet')
            ->sum();
        $subTotalProductPercentUltraviolet = number_format($subTotalProductNettoUltraviolet/$calcFinishUltraviolet*100,2);
        $subTotalByProductNettoUltraviolet = DB::table('ultraviolets')
            ->join('share_lines', 'share_lines.id', 'ultraviolets.id_share_line')
            //->where('ultraviolets.id_share_line', $this->share_line)
            ->where('ultraviolets.id_production', $this->production)
            ->where('ultraviolets.id_label', $this->label)
            ->whereIn('ultraviolets.status_sorting',[0])
            ->where('ultraviolets.produk_bahan_baku','LIKE','%Jamur UV%')
            ->whereNotIn('ultraviolets.status',[96,97,98,99])
            ->whereNotIn('ultraviolets.status_ultraviolet',[96,97,98,99])
            ->where('share_lines.shift',$this->shift)
            ->where('share_lines.id_supervisor',$this->supervisor)
            ->pluck('ultraviolets.berat_netto_ultraviolet')
            ->sum();
        $subTotalByProductPercentUltraviolet = number_format($subTotalByProductNettoUltraviolet/$calcFinishUltraviolet*100,2);
        $finalSumShrinkUltraviolet = ($calcFinishUltraviolet - ($subTotalProductNettoUltraviolet + $subTotalByProductNettoUltraviolet));
        $calcPercentsShrinkUltraviolet = number_format($finalSumShrinkUltraviolet/$calcFinishUltraviolet*100,2);
        $getDataUltravioletProduct = DB::table('ultraviolets')
            ->join('share_lines', 'share_lines.id', 'ultraviolets.id_share_line')
            //->where('ultraviolets.id_share_line', $this->share_line)
            ->where('ultraviolets.id_production', $this->production)
            ->where('ultraviolets.id_label', $this->label)
            ->whereIn('ultraviolets.status_sorting',[1,0])
            ->whereNot('ultraviolets.produk_bahan_baku','LIKE','%Jamur UV%')
            ->whereNot('ultraviolets.produk_bahan_baku','LIKE','%Jamur UV Jamur%')
            ->whereNotIn('ultraviolets.status',[96,97,98,99])
            ->whereNotIn('ultraviolets.status_ultraviolet',[96,97,98,99])
            ->where('share_lines.shift',$this->shift)
            ->where('share_lines.id_supervisor',$this->supervisor)
            ->select('ultraviolets.*')
            ->get();
        foreach($getDataUltravioletProduct as $key=>$getDataUltravioletProduct) {
            $sumTotalShrinkUltraviolet = DB::table('ultraviolets')
                ->join('share_lines', 'share_lines.id', 'ultraviolets.id_share_line')
                //->where('ultraviolets.id_share_line', $this->share_line)
                ->where('ultraviolets.id_production', $this->production)
                ->where('ultraviolets.id_label', $this->label)
                ->where('ultraviolets.no_bagian', $getDataUltravioletProduct->no_bagian)
                ->where('ultraviolets.status_sorting',1)
                ->whereNotIn('ultraviolets.status',[96,97,98,99])
                ->where('share_lines.shift',$this->shift)
                ->where('share_lines.id_supervisor',$this->supervisor)
                ->pluck('ultraviolets.susut_ultraviolet')
                ->sum();
            $sumTotalShrinkRejectUltraviolet = DB::table('ultraviolets')
                ->join('share_lines', 'share_lines.id', 'ultraviolets.id_share_line')
                //->where('ultraviolets.id_share_line', $this->share_line)
                ->where('ultraviolets.id_production', $this->production)
                ->where('ultraviolets.id_label', $this->label)
                ->where('ultraviolets.no_bagian', $getDataUltravioletProduct->no_bagian)
                ->where('ultraviolets.status_sorting',0)
                ->whereNotIn('ultraviolets.status_ultraviolet',[96,97,98,99])
                ->where('share_lines.shift',$this->shift)
                ->where('share_lines.id_supervisor',$this->supervisor)
                ->pluck('ultraviolets.berat_netto_ultraviolet')
                ->sum();
            $finalSumUltraviolet = $sumTotalShrinkUltraviolet - $sumTotalShrinkRejectUltraviolet;
            $calcForPercentUltraviolet = $calcFinishUltraviolet - $finalSumUltraviolet;
            $calcPercentsUltraviolet = number_format($getDataUltravioletProduct->berat_netto_ultraviolet/$calcFinishUltraviolet*100,2);
            array_push($dataUltravioletProduct, [
                'number' => $getDataUltravioletProduct->no_bagian,
                'product' => $getDataUltravioletProduct->produk_bahan_baku,
                'target' => '-',
                'netto' => $getDataUltravioletProduct->berat_netto_ultraviolet,
                'percent' => $calcPercentsUltraviolet,
                'deviation' => '0%',
            ]);
        }
        $getDataUltravioletByProduct = DB::table('ultraviolets')
            ->join('share_lines', 'share_lines.id', 'ultraviolets.id_share_line')
            //->where('ultraviolets.id_share_line', $this->share_line)
            ->where('ultraviolets.id_production', $this->production)
            ->where('ultraviolets.id_label', $this->label)
            ->whereIn('ultraviolets.status_sorting',[0])
            ->where('ultraviolets.produk_bahan_baku','LIKE','%Jamur UV%')
            //->where('ultraviolets.produk_bahan_baku','LIKE','%Jamur UV Jamur%')
            ->whereNotIn('ultraviolets.status',[96,97,98,99])
            ->whereNotIn('ultraviolets.status_ultraviolet',[96,97,98,99])
            ->where('share_lines.shift',$this->shift)
            ->where('share_lines.id_supervisor',$this->supervisor)
            ->select('ultraviolets.*')
            ->get();
        foreach($getDataUltravioletByProduct as $key=>$getDataUltravioletByProduct) {
            $sumTotalShrinkUltraviolet = DB::table('ultraviolets')
                ->join('share_lines', 'share_lines.id', 'ultraviolets.id_share_line')
                //->where('ultraviolets.id_share_line', $this->share_line)
                ->where('ultraviolets.id_production', $this->production)
                ->where('ultraviolets.id_label', $this->label)
                ->where('ultraviolets.no_bagian', $getDataUltravioletByProduct->no_bagian)
                ->where('ultraviolets.status_sorting',1)
                ->whereNotIn('ultraviolets.status',[96,97,98,99])
                ->whereNotIn('ultraviolets.status_ultraviolet',[96,97,98,99])
                ->where('share_lines.shift',$this->shift)
                ->where('share_lines.id_supervisor',$this->supervisor)
                ->pluck('ultraviolets.susut_ultraviolet')
                ->sum();
            $sumTotalShrinkRejectUltraviolet = DB::table('ultraviolets')
                ->join('share_lines', 'share_lines.id', 'ultraviolets.id_share_line')
                //->where('ultraviolets.id_share_line', $this->share_line)
                ->where('ultraviolets.id_production', $this->production)
                ->where('ultraviolets.id_label', $this->label)
                ->where('ultraviolets.no_bagian', $getDataUltravioletByProduct->no_bagian)
                ->where('ultraviolets.status_sorting',0)
                ->whereNotIn('ultraviolets.status',[96,97,98,99])
                ->whereNotIn('ultraviolets.status_ultraviolet',[96,97,98,99])
                ->where('share_lines.shift',$this->shift)
                ->where('share_lines.id_supervisor',$this->supervisor)
                ->pluck('ultraviolets.berat_netto_ultraviolet')
                ->sum();
            $finalSumUltraviolet = $sumTotalShrinkUltraviolet - $sumTotalShrinkRejectUltraviolet;
            $calcForPercentUltraviolet = $calcFinishUltraviolet - $finalSumUltraviolet;
            $calcPercentsUltraviolet = number_format($getDataUltravioletByProduct->berat_netto_ultraviolet/$calcFinishUltraviolet*100,2);
            array_push($dataUltravioletByProduct, [
                'number' => $getDataUltravioletByProduct->no_bagian,
                'product' => $getDataUltravioletByProduct->produk_bahan_baku,
                'target' => '-',
                'netto' => $getDataUltravioletByProduct->berat_netto_ultraviolet,
                'percent' => $calcPercentsUltraviolet,
                'deviation' => '0%',
            ]);
        }
        /* Others */
        /* Summary */
        /* Total Production */
        return view('report.production-summary',[
            'labels' => $labels,
            'production' => $production,
            'rawMaterials' => $rawMaterials,
            'supplier' => $supplier,
            'shift' => $shift,
            'supervisor' => $supervisor,
            'totalManPower' => $totalManPower,
            'workHours' => $workHours,
            /* Cracking */
            'sumCrackingByLabelAndShift' => $sumCrackingByLabelAndShift,
            'sumShrinkCrackingByLabelAndShift' => $sumShrinkCrackingByLabelAndShift,
            'totalSumCrackingByLabelAndShift' => $totalSumCrackingByLabelAndShift,
            'calcForShrinkPercents' => $calcForShrinkPercents,
            'dataCrackingProduct' => $dataCrackingProduct,
            /* Sorting */
            'dataInputTotalWeightSorting' => $dataInputTotalWeightSorting,
            'finalSumShrinkSorting' => $finalSumShrinkSorting,
            'calcPercentsShrinkSorting' => $calcPercentsShrinkSorting,
            'subTotalProductNettoSorting' => $subTotalProductNettoSorting,
            'subTotalProductPercentSorting' => $subTotalProductPercentSorting,
            'subTotalByProductNettoSorting' => $subTotalByProductNettoSorting,
            'subTotalByProductPercentSorting' => $subTotalByProductPercentSorting,
            'dataSortingProduct' => $dataSortingProduct,
            'dataSortingByProduct' => $dataSortingByProduct,
            /* Cutting */
            'dataInputTotalWeightCutting' => $dataInputTotalWeightCutting,
            'finalSumShrinkCutting' => $finalSumShrinkCutting,
            'calcPercentsShrinkCutting' => $calcPercentsShrinkCutting,
            'subTotalProductNettoCutting' => $subTotalProductNettoCutting,
            'subTotalProductPercentCutting' => $subTotalProductPercentCutting,
            'subTotalByProductNettoCutting' => $subTotalByProductNettoCutting,
            'subTotalByProductPercentCutting' => $subTotalByProductPercentCutting,
            'dataCuttingProduct' => $dataCuttingProduct,
            'dataCuttingByProduct' => $dataCuttingByProduct,
            /* Ultraviolet */
            'dataInputTotalWeightUltraviolet' => $calcFinishUltraviolet,
            'finalSumShrinkUltraviolet' => $finalSumShrinkUltraviolet,
            'calcPercentsShrinkUltraviolet' => $calcPercentsShrinkUltraviolet,
            'subTotalProductNettoUltraviolet' => $subTotalProductNettoUltraviolet,
            'subTotalProductPercentUltraviolet' => $subTotalProductPercentUltraviolet,
            'subTotalByProductNettoUltraviolet' => $subTotalByProductNettoUltraviolet,
            'subTotalByProductPercentUltraviolet' => $subTotalByProductPercentUltraviolet,
            'dataUltravioletProduct' => $dataUltravioletProduct,
            'dataUltravioletByProduct' => $dataUltravioletByProduct,
        ])
        ->with('dataCrackingProduct', json_encode($dataCrackingProduct, true))

        ->with('dataSortingProduct', json_encode($dataSortingProduct, true))
        ->with('dataSortingByProduct', json_encode($dataSortingByProduct, true))

        ->with('dataCuttingProduct', json_encode($dataCuttingProduct, true))
        ->with('dataCuttingByProduct', json_encode($dataCuttingByProduct, true))

        ->with('dataUltravioletProduct', json_encode($dataUltravioletProduct, true))
        ->with('dataUltravioletByProduct', json_encode($dataUltravioletByProduct, true))
        ;
    }
}
