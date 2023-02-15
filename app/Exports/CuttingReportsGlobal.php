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

class CuttingReportsGlobal implements FromView, WithStyles
{
    use Exportable;

    public function label(int $label)
    {
        $this->label = $label;
        return $this;
    }

    public function production(int $production)
    {
        $this->production = $production;
        return $this;
    }

    public function share_line(int $share_line)
    {
        $this->share_line = $share_line;
        return $this;
    }

    public function styles(Worksheet $sheet)
    {
        $fetchLabel = DB::table('labels')->where('id', $this->label)->pluck('label')->first();
        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize('18');
        $sheet->getStyle('A3')->getFont()->setBold(true)->setSize('12');
        $sheet->getStyle('A4')->getFont()->setBold(true)->setSize('12');
        $sheet->getStyle('A5')->getFont()->setBold(true)->setSize('12');
        $sheet->getStyle('A6')->getFont()->setBold(true)->setSize('12');
        $sheet->getStyle('A7')->getFont()->setBold(true)->setSize('12');
        $sheet->getStyle('A8')->getFont()->setBold(true)->setSize('12');
        $sheet->getStyle('D3')->getFont()->setBold(true)->setSize('12');
        foreach (range('A', 'E') as $column) {
            $sheet->getColumnDimension($column)->setAutoSize(true);
        }
        $sheet->setTitle('Cutting | ' . $fetchLabel);
        $sheet->getStyle('D3:D11')->applyFromArray([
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
        $getLabels = DB::table('productions')
            ->join('labels', 'labels.id', 'productions.id_label')
            ->join('suppliers', 'suppliers.id', 'labels.id_supplier')
            ->join('raw_materials', 'raw_materials.id', 'labels.id_bahan_baku')
            ->select(
                'productions.*',
                'labels.label',
                'labels.no_po',
                'raw_materials.kode_bahan_baku',
                'raw_materials.nama_bahan_baku',
                'suppliers.nama_supplier',
                'suppliers.kode_supplier',
            )
            ->where('productions.id', $this->production)
            ->where('productions.id_label', $this->label)
            ->first();
        $dataCutting = DB::table('cuttings')
            ->join('label_details','label_details.no_bagian', 'cuttings.no_bagian')
            ->join('productions', 'productions.id', 'cuttings.id_production')
            ->join('share_lines', 'share_lines.id', 'cuttings.id_share_line')
            ->join('crackings', 'crackings.no_bagian', 'cuttings.no_bagian')
            ->select('cuttings.*','label_details.label_detail','label_details.berat_sak','crackings.berat_netto_cracking')
            ->where('cuttings.id_share_line', $this->share_line)
            ->where('cuttings.id_production', $this->production)
            ->where('cuttings.id_label', $this->label)
            ->where('label_details.id_label', $this->label)
            ->where('productions.id', $this->production)
            ->where('share_lines.id', $this->share_line)
            ->where('crackings.id_production', $this->production)
            ->where('crackings.id_label', $this->label)
            ->whereNot('cuttings.status',99)
            ->get();
        $dataCuttingProduct = [];
        $dataCuttingProduct = array_fill_keys(array_keys($dataCuttingProduct), 0);
        $dataCuttingByProduct = [];
        $dataCuttingByProduct = array_fill_keys(array_keys($dataCuttingByProduct), 0);
        $dataInputTotalWeight = DB::table('sortings')
            //->where('sortings.status_sorting',1)
            ->where('sortings.id_share_line', $this->share_line)
            ->where('sortings.id_production', $this->production)
            ->where('sortings.id_label', $this->label)
            ->whereIn('sortings.status',[/* 0, */1])
            ->whereNot('sortings.berat_bruto_sorting',0)
            ->whereNot('sortings.berat_keranjang_sorting',0)
            ->whereNot('sortings.berat_netto_sorting',0)
            ->whereNot('sortings.susut_sorting',null)
            ->pluck('sortings.berat_netto_sorting')
            ->sum();
        $sumTotalShrinkCutting = DB::table('cuttings')
            ->where('cuttings.id_share_line', $this->share_line)
            ->where('cuttings.id_production', $this->production)
            ->where('cuttings.id_label', $this->label)
            ->where('cuttings.status_sorting',1)
            ->where('cuttings.finish_tracing',null)
            ->where('cuttings.reject_tracing',null)
            ->whereNotIn('cuttings.status',[4,5])
            ->pluck('cuttings.susut_cutting')
            ->sum();
        $sumTotalShrinkRejectCutting = DB::table('cuttings')
            ->where('cuttings.id_share_line', $this->share_line)
            ->where('cuttings.id_production', $this->production)
            ->where('cuttings.id_label', $this->label)
            ->where('cuttings.status_sorting',0)
            ->where('cuttings.finish_tracing',null)
            ->where('cuttings.reject_tracing',null)
            ->whereNotIn('cuttings.status',[4,5])
            ->pluck('cuttings.berat_netto_cutting')
            ->sum();
        $sumTotalShrinkDustCutting = DB::table('cuttings')
            ->where('cuttings.id_share_line', $this->share_line)
            ->where('cuttings.id_production', $this->production)
            ->where('cuttings.id_label', $this->label)
            ->whereIn('cuttings.status',[5])
            ->where('cuttings.finish_tracing',null)
            ->where('cuttings.reject_tracing',null)
            ->pluck('cuttings.berat_netto_cutting')
            ->sum();
        $finalSumShrink = $sumTotalShrinkCutting - $sumTotalShrinkRejectCutting - $sumTotalShrinkDustCutting;
        $calcPercentsShrink = number_format($finalSumShrink/$dataInputTotalWeight*100,2);
        $subTotalProductDustNetto = DB::table('cuttings')
            ->where('cuttings.id_share_line', $this->share_line)
            ->where('cuttings.id_production', $this->production)
            ->where('cuttings.id_label', $this->label)
            ->whereIn('cuttings.status_sorting',[0])
            ->whereIn('cuttings.status',[5])
            ->where('cuttings.produk_bahan_baku','LIKE','%Debu Ayakan%')
            ->where('cuttings.finish_tracing',null)
            ->where('cuttings.reject_tracing',null)
            ->pluck('cuttings.berat_netto_cutting')
            ->sum();
        $subTotalProductTracingNetto = DB::table('cuttings')
            ->where('cuttings.id_share_line', $this->share_line)
            ->where('cuttings.id_production', $this->production)
            ->where('cuttings.id_label', $this->label)
            ->whereIn('cuttings.status_sorting',[1])
            ->whereIn('cuttings.status',[3,4])
            //->whereNot('cuttings.status',[1,99])
            ->whereNot('cuttings.finish_tracing',null)
            ->whereNot('cuttings.reject_tracing',null)
            ->pluck('cuttings.berat_netto_cutting')
            ->sum();
        $subTotalProductFinishNetto = DB::table('cuttings')
            ->where('cuttings.id_share_line', $this->share_line)
            ->where('cuttings.id_production', $this->production)
            ->where('cuttings.id_label', $this->label)
            ->whereIn('cuttings.status_sorting',[1])
            ->whereIn('cuttings.status',[1,3])
            ->where('cuttings.finish_tracing',null)
            ->where('cuttings.reject_tracing',null)
            ->pluck('cuttings.berat_netto_cutting')
            ->sum();
        $subTotalProductNetto = $subTotalProductDustNetto+$subTotalProductTracingNetto+$subTotalProductFinishNetto;
        $subTotalProductPercent = number_format($subTotalProductNetto/$dataInputTotalWeight*100,2);
        $subTotalByProductNetto = DB::table('cuttings')
            ->where('cuttings.id_share_line', $this->share_line)
            ->where('cuttings.id_production', $this->production)
            ->where('cuttings.id_label', $this->label)
            ->where('cuttings.status_sorting',0)
            //->whereIn('cuttings.status',[3,6,99])
            ->where('cuttings.finish_tracing',null)
            ->where('cuttings.reject_tracing',null)
            ->whereNot('cuttings.produk_bahan_baku','LIKE','%Debu Ayakan%')
            ->pluck('cuttings.berat_netto_cutting')
            ->sum();
        $subTotalByProductPercent = number_format($subTotalByProductNetto/$dataInputTotalWeight*100,2);
        $getDataCuttingTracingProduct = DB::table('cuttings')
            ->where('cuttings.id_share_line', $this->share_line)
            ->where('cuttings.id_production', $this->production)
            ->where('cuttings.id_label', $this->label)
            ->whereIn('cuttings.status_sorting',[1])
            ->whereIn('cuttings.status',[3,4])
            ->whereNot('cuttings.finish_tracing',null)
            ->whereNot('cuttings.reject_tracing',null)
            ->whereNot('cuttings.total_reproses','>=',1)
            ->select('cuttings.*')
            ->get();
        if($getDataCuttingTracingProduct) {
            foreach($getDataCuttingTracingProduct as $key=>$getDataCuttingTracingProduct) {
                $sumTotalShrinkCutting = DB::table('cuttings')
                    ->where('cuttings.id_share_line', $this->share_line)
                    ->where('cuttings.id_production', $this->production)
                    ->where('cuttings.id_label', $this->label)
                    ->where('cuttings.no_bagian', $getDataCuttingTracingProduct->no_bagian)
                    ->where('cuttings.no_urut', $getDataCuttingTracingProduct->no_urut)
                    ->where('cuttings.status_sorting',1)
                    ->where('cuttings.finish_tracing',null)
                    ->where('cuttings.reject_tracing',null)
                    ->whereNotIn('cuttings.status',[4,5])
                    ->pluck('cuttings.susut_cutting')
                    ->sum();
                $sumTotalShrinkRejectCutting = DB::table('cuttings')
                    ->where('cuttings.id_share_line', $this->share_line)
                    ->where('cuttings.id_production', $this->production)
                    ->where('cuttings.id_label', $this->label)
                    ->where('cuttings.no_bagian', $getDataCuttingTracingProduct->no_bagian)
                    ->where('cuttings.no_urut', $getDataCuttingTracingProduct->no_urut)
                    ->where('cuttings.status_sorting',0)
                    ->where('cuttings.finish_tracing',null)
                    ->where('cuttings.reject_tracing',null)
                    ->whereNotIn('cuttings.status',[4,5])
                    ->pluck('cuttings.berat_netto_cutting')
                    ->sum();
                $sumTotalShrinkDustCutting = DB::table('cuttings')
                    ->where('cuttings.id_share_line', $this->share_line)
                    ->where('cuttings.id_production', $this->production)
                    ->where('cuttings.id_label', $this->label)
                    ->where('cuttings.no_bagian', $getDataCuttingTracingProduct->no_bagian)
                    ->where('cuttings.no_urut', $getDataCuttingTracingProduct->no_urut)
                    ->whereIn('cuttings.status',[3,5])
                    ->where('cuttings.finish_tracing',null)
                    ->where('cuttings.reject_tracing',null)
                    ->pluck('cuttings.berat_netto_cutting')
                    ->sum();
                $finalSumCutting = $sumTotalShrinkCutting - $sumTotalShrinkRejectCutting - $sumTotalShrinkDustCutting;
                $dataInputTotalWeight = DB::table('sortings')
                    ->where('sortings.id_share_line', $this->share_line)
                    ->where('sortings.id_production', $this->production)
                    ->where('sortings.id_label', $this->label)
                    //->where('sortings.no_bagian', $getDataCuttingTracingProduct->no_bagian)
                    //->where('sortings.no_urut', $getDataCuttingTracingProduct->no_urut)
                    ->whereIn('sortings.status', [1])
                    ->pluck('sortings.berat_netto_sorting')
                    ->sum();
                $calcForPercent = $dataInputTotalWeight - $finalSumCutting;
                $calcPercents = number_format($getDataCuttingTracingProduct->berat_netto_cutting/$dataInputTotalWeight*100,2);
                array_push($dataCuttingProduct, [
                    'number' => $getDataCuttingTracingProduct->no_bagian,
                    'product' => $getDataCuttingTracingProduct->produk_bahan_baku,
                    'target' => '-',
                    'netto' => $getDataCuttingTracingProduct->berat_netto_cutting,
                    'percent' => $calcPercents,
                    'deviation' => '0%',
                ]);
            }
        }
        $getDataCuttingProduct = DB::table('cuttings')
            ->where('cuttings.id_share_line', $this->share_line)
            ->where('cuttings.id_production', $this->production)
            ->where('cuttings.id_label', $this->label)
            ->whereIn('cuttings.status_sorting',[1])
            ->whereIn('cuttings.status',[1,3])
            ->where('cuttings.finish_tracing',null)
            ->where('cuttings.reject_tracing',null)
            ->whereNot('cuttings.total_reproses','>=',1)
            ->select('cuttings.*')
            ->get();
        foreach($getDataCuttingProduct as $key=>$getDataCuttingProduct) {
            $sumTotalShrinkCutting = DB::table('cuttings')
                ->where('cuttings.id_share_line', $this->share_line)
                ->where('cuttings.id_production', $this->production)
                ->where('cuttings.id_label', $this->label)
                ->where('cuttings.no_bagian', $getDataCuttingProduct->no_bagian)
                ->where('cuttings.no_urut', $getDataCuttingProduct->no_urut)
                ->where('cuttings.status_sorting',1)
                ->where('cuttings.finish_tracing',null)
                ->where('cuttings.reject_tracing',null)
                ->whereNotIn('cuttings.status',[4,5])
                ->pluck('cuttings.susut_cutting')
                ->sum();
            $sumTotalShrinkRejectCutting = DB::table('cuttings')
                ->where('cuttings.id_share_line', $this->share_line)
                ->where('cuttings.id_production', $this->production)
                ->where('cuttings.id_label', $this->label)
                ->where('cuttings.no_bagian', $getDataCuttingProduct->no_bagian)
                ->where('cuttings.no_urut', $getDataCuttingProduct->no_urut)
                ->where('cuttings.status_sorting',0)
                ->where('cuttings.finish_tracing',null)
                ->where('cuttings.reject_tracing',null)
                ->whereNotIn('cuttings.status',[4,5])
                ->pluck('cuttings.berat_netto_cutting')
                ->sum();
            $sumTotalShrinkDustCutting = DB::table('cuttings')
                ->where('cuttings.id_share_line', $this->share_line)
                ->where('cuttings.id_production', $this->production)
                ->where('cuttings.id_label', $this->label)
                ->where('cuttings.no_bagian', $getDataCuttingProduct->no_bagian)
                ->where('cuttings.no_urut', $getDataCuttingProduct->no_urut)
                ->whereIn('cuttings.status',[3,5])
                ->where('cuttings.finish_tracing',null)
                ->where('cuttings.reject_tracing',null)
                ->pluck('cuttings.berat_netto_cutting')
                ->sum();
            $finalSumCutting = $sumTotalShrinkCutting - $sumTotalShrinkRejectCutting - $sumTotalShrinkDustCutting;
            $dataInputTotalWeight = DB::table('sortings')
                ->where('sortings.id_share_line', $this->share_line)
                ->where('sortings.id_production', $this->production)
                ->where('sortings.id_label', $this->label)
                //->where('sortings.no_bagian', $getDataCuttingProduct->no_bagian)
                //->where('sortings.no_urut', $getDataCuttingProduct->no_urut)
                ->whereIn('sortings.status', [1])
                ->pluck('sortings.berat_netto_sorting')
                ->sum();
            $calcForPercent = $dataInputTotalWeight - $finalSumCutting;
            $calcPercents = number_format($getDataCuttingProduct->berat_netto_cutting/$dataInputTotalWeight*100,2);
            array_push($dataCuttingProduct, [
                'number' => $getDataCuttingProduct->no_bagian,
                'product' => $getDataCuttingProduct->produk_bahan_baku,
                'target' => '-',
                'netto' => $getDataCuttingProduct->berat_netto_cutting,
                'percent' => $calcPercents,
                'deviation' => '0%',
            ]);
        }
        $getDataCuttingDustProduct = DB::table('cuttings')
            ->where('cuttings.id_share_line', $this->share_line)
            ->where('cuttings.id_production', $this->production)
            ->where('cuttings.id_label', $this->label)
            ->whereIn('cuttings.status_sorting',[0])
            ->whereIn('cuttings.status',[5])
            ->where('cuttings.finish_tracing',null)
            ->where('cuttings.reject_tracing',null)
            ->where('cuttings.produk_bahan_baku','LIKE','%Debu Ayakan%')
            ->whereNot('cuttings.total_reproses','>=',1)
            ->select('cuttings.*')
            ->get();
        foreach($getDataCuttingDustProduct as $key=>$getDataCuttingDustProduct) {
            $sumTotalShrinkCutting = DB::table('cuttings')
                ->where('cuttings.id_share_line', $this->share_line)
                ->where('cuttings.id_production', $this->production)
                ->where('cuttings.id_label', $this->label)
                ->where('cuttings.no_bagian', $getDataCuttingDustProduct->no_bagian)
                ->where('cuttings.no_urut', $getDataCuttingDustProduct->no_urut)
                ->where('cuttings.status_sorting',1)
                ->where('cuttings.finish_tracing',null)
                ->where('cuttings.reject_tracing',null)
                ->whereNotIn('cuttings.status',[4,5])
                ->pluck('cuttings.susut_cutting')
                ->sum();
            $sumTotalShrinkRejectCutting = DB::table('cuttings')
                ->where('cuttings.id_share_line', $this->share_line)
                ->where('cuttings.id_production', $this->production)
                ->where('cuttings.id_label', $this->label)
                ->where('cuttings.no_bagian', $getDataCuttingDustProduct->no_bagian)
                ->where('cuttings.no_urut', $getDataCuttingDustProduct->no_urut)
                ->where('cuttings.status_sorting',0)
                ->where('cuttings.finish_tracing',null)
                ->where('cuttings.reject_tracing',null)
                ->whereNotIn('cuttings.status',[4,5])
                ->pluck('cuttings.berat_netto_cutting')
                ->sum();
            $sumTotalShrinkDustCutting = DB::table('cuttings')
                ->where('cuttings.id_share_line', $this->share_line)
                ->where('cuttings.id_production', $this->production)
                ->where('cuttings.id_label', $this->label)
                ->where('cuttings.no_bagian', $getDataCuttingDustProduct->no_bagian)
                ->where('cuttings.no_urut', $getDataCuttingDustProduct->no_urut)
                ->whereIn('cuttings.status',[3,5])
                ->where('cuttings.finish_tracing',null)
                ->where('cuttings.reject_tracing',null)
                ->pluck('cuttings.berat_netto_cutting')
                ->sum();
            $finalSumCutting = $sumTotalShrinkCutting - $sumTotalShrinkRejectCutting - $sumTotalShrinkDustCutting;
            $dataInputTotalWeight = DB::table('sortings')
                ->where('sortings.id_share_line', $this->share_line)
                ->where('sortings.id_production', $this->production)
                ->where('sortings.id_label', $this->label)
                //->where('sortings.no_bagian', $getDataCuttingDustProduct->no_bagian)
                //->where('sortings.no_urut', $getDataCuttingDustProduct->no_urut)
                ->whereIn('sortings.status', [1])
                ->pluck('sortings.berat_netto_sorting')
                ->sum();
            $calcForPercent = $dataInputTotalWeight - $finalSumCutting;
            $calcPercents = number_format($getDataCuttingDustProduct->berat_netto_cutting/$dataInputTotalWeight*100,2);
            array_push($dataCuttingProduct, [
                'number' => $getDataCuttingDustProduct->no_bagian,
                'product' => $getDataCuttingDustProduct->produk_bahan_baku,
                'target' => '-',
                'netto' => $getDataCuttingDustProduct->berat_netto_cutting,
                'percent' => $calcPercents,
                'deviation' => '0%',
            ]);
        }
        $getDataCuttingByProduct = DB::table('cuttings')
            ->where('cuttings.id_share_line', $this->share_line)
            ->where('cuttings.id_production', $this->production)
            ->where('cuttings.id_label', $this->label)
            ->where('cuttings.status_sorting',0)
            //->whereIn('cuttings.status',[3,6])
            ->where('cuttings.finish_tracing',null)
            ->where('cuttings.reject_tracing',null)
            ->whereNot('cuttings.produk_bahan_baku','LIKE','%Debu Ayakan%')
            ->whereNot('cuttings.total_reproses','>=',1)
            ->select('cuttings.*')
            ->get();
        foreach($getDataCuttingByProduct as $key=>$getDataCuttingByProduct) {
            $sumTotalShrinkCutting = DB::table('cuttings')
                ->where('cuttings.id_share_line', $this->share_line)
                ->where('cuttings.id_production', $this->production)
                ->where('cuttings.id_label', $this->label)
                ->where('cuttings.no_bagian', $getDataCuttingByProduct->no_bagian)
                ->where('cuttings.no_urut', $getDataCuttingByProduct->no_urut)
                ->where('cuttings.status_sorting',1)
                ->where('cuttings.finish_tracing',null)
                ->where('cuttings.reject_tracing',null)
                ->whereNotIn('cuttings.status',[4,5])
                ->pluck('cuttings.susut_cutting')
                ->sum();
            $sumTotalShrinkRejectCutting = DB::table('cuttings')
                ->where('cuttings.id_share_line', $this->share_line)
                ->where('cuttings.id_production', $this->production)
                ->where('cuttings.id_label', $this->label)
                ->where('cuttings.no_bagian', $getDataCuttingByProduct->no_bagian)
                ->where('cuttings.no_urut', $getDataCuttingByProduct->no_urut)
                ->where('cuttings.status_sorting',0)
                ->where('cuttings.finish_tracing',null)
                ->where('cuttings.reject_tracing',null)
                ->whereNotIn('cuttings.status',[4,5])
                ->pluck('cuttings.berat_netto_cutting')
                ->sum();
            $sumTotalShrinkDustCutting = DB::table('cuttings')
                ->where('cuttings.id_share_line', $this->share_line)
                ->where('cuttings.id_production', $this->production)
                ->where('cuttings.id_label', $this->label)
                ->where('cuttings.no_bagian', $getDataCuttingByProduct->no_bagian)
                ->where('cuttings.no_urut', $getDataCuttingByProduct->no_urut)
                ->whereIn('cuttings.status',[3,5])
                ->where('cuttings.finish_tracing',null)
                ->where('cuttings.reject_tracing',null)
                ->pluck('cuttings.berat_netto_cutting')
                ->sum();
            $finalSumCutting = $sumTotalShrinkCutting - $sumTotalShrinkRejectCutting - $sumTotalShrinkDustCutting;
            $dataInputTotalWeight = DB::table('sortings')
                ->where('sortings.id_share_line', $this->share_line)
                ->where('sortings.id_production', $this->production)
                ->where('sortings.id_label', $this->label)
                //->where('sortings.no_bagian', $getDataCuttingByProduct->no_bagian)
                //->where('sortings.no_urut', $getDataCuttingByProduct->no_urut)
                ->whereIn('sortings.status', [1])
                ->pluck('sortings.berat_netto_sorting')
                ->sum();
            $calcForPercent = $dataInputTotalWeight - $finalSumCutting;
            $calcPercents = number_format($getDataCuttingByProduct->berat_netto_cutting/$dataInputTotalWeight*100,2);
            array_push($dataCuttingByProduct, [
                'number' => $getDataCuttingByProduct->no_bagian,
                'product' => $getDataCuttingByProduct->produk_bahan_baku,
                'target' => '-',
                'netto' => $getDataCuttingByProduct->berat_netto_cutting,
                'percent' => $calcPercents,
                'deviation' => '0%',
            ]);
        }
        $pluckLastSorting = DB::table('sortings')
            ->where('sortings.id_share_line', $this->share_line)
            ->where('sortings.id_production', $this->production)
            ->where('sortings.id_label', $this->label)
            ->latest('sortings.id')
            ->pluck('sortings.created_at')
            ->first();
        $pluckLastCutting = DB::table('cuttings')
            ->where('cuttings.id_share_line', $this->share_line)
            ->where('cuttings.id_production', $this->production)
            ->where('cuttings.id_label', $this->label)
            ->latest('cuttings.id')
            ->pluck('cuttings.created_at')
            ->first();
        $dataShareLine = DB::table('share_lines')
            ->join('shifts','shifts.id','share_lines.shift')
            ->join('users as leader','leader.id','share_lines.id_leader')
            ->join('users as supervisor','supervisor.id','share_lines.id_supervisor')
            ->select('share_lines.*','shifts.shift','leader.name as leader','supervisor.name as supervisor')
            ->where('share_lines.id',$this->share_line)
            ->first();
        $pluckDataUserShareLine = DB::table('share_lines')
            ->where('share_lines.id',$this->share_line)
            ->pluck('share_lines.id_user_line')
            ->first();
        $explodedUserLine = explode(',',$pluckDataUserShareLine);
        $usersForLine = DB::table('users')
            ->select('users.name')
            ->whereIn('users.id',$explodedUserLine)
            ->get();
        return view('report.cutting-global',[
            'dataInputTotalWeight' => $dataInputTotalWeight,
            'finalSumShrink' => number_format($finalSumShrink,2),
            'calcPercentsShrink' => number_format($calcPercentsShrink,2),
            'subTotalProductNetto' => number_format($subTotalProductNetto,2),
            'subTotalProductPercent' => number_format($subTotalProductPercent,2),
            'subTotalByProductNetto' => number_format($subTotalByProductNetto,2),
            'subTotalByProductPercent' => number_format($subTotalByProductPercent,2),
            'dataCuttingProduct' => $dataCuttingProduct,
            'dataCuttingByProduct' => $dataCuttingByProduct,
            'getLabels' => $getLabels,
            'dataShareLine' => $dataShareLine,
            'usersForLine' => $usersForLine,
            'pluckLastSorting' => $pluckLastSorting,
            'pluckLastCutting' => $pluckLastCutting
        ])
        ->with('dataCuttingProduct', json_encode($dataCuttingProduct, true))
        ->with('dataCuttingByProduct', json_encode($dataCuttingByProduct, true));
    }
}
