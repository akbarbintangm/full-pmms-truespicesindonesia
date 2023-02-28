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

class ProductionReportsByLine implements FromView, WithStyles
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

    public function line(string $line)
    {
        $this->line = $line;
        return $this;
    }

    public function share_line(int $share_line)
    {
        $this->share_line = $share_line;
        return $this;
    }

    public function styles(Worksheet $sheet)
    {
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
        foreach (range('A', 'L') as $column) {
            $sheet->getColumnDimension($column)->setAutoSize(true);
        }

        $sheet->setTitle('PROD. BY LINE');

        return $sheet;
    }

    public function view(): View
    {
        $getLabels = DB::table('productions')
            ->join('labels', 'labels.id', 'productions.id_label')
            ->join('suppliers', 'suppliers.id', 'labels.id_supplier')
            ->join('raw_materials', 'raw_materials.id', 'labels.id_bahan_baku')
            ->select('productions.*', 'labels.label', 'labels.no_po', 'raw_materials.kode_bahan_baku', 'raw_materials.nama_bahan_baku', 'suppliers.nama_supplier', 'suppliers.kode_supplier')
            ->where('productions.id', $this->production)
            ->where('productions.id_label', $this->label)
            ->first();
        $dataSorting = DB::table('sortings')
            ->join('label_details', 'label_details.no_bagian', 'sortings.no_bagian')
            ->join('productions', 'productions.id', 'sortings.id_production')
            ->join('share_lines', 'share_lines.id', 'sortings.id_share_line')
            ->join('crackings', 'crackings.no_bagian', 'sortings.no_bagian')
            ->select('sortings.*', 'label_details.label_detail', 'label_details.berat_sak', 'crackings.berat_netto_cracking')
            ->where('sortings.id_share_line', $this->share_line)
            ->where('sortings.id_production', $this->production)
            ->where('sortings.id_label', $this->label)
            ->where('label_details.id_label', $this->label)
            ->where('productions.id', $this->production)
            ->where('share_lines.id', $this->share_line)
            ->where('crackings.id_production', $this->production)
            ->where('crackings.id_label', $this->label)
            ->get();
        $dataSortingArray = [];
        $dataSortingArray = array_fill_keys(array_keys($dataSortingArray), 0);
        $dataMax = [];
        $dataMax = array_fill_keys(array_keys($dataMax), 0);
        $pluckMaxNumberFinish = DB::table('sortings')
            ->select('sortings.*')
            ->where('sortings.id_share_line', $this->share_line)
            ->where('sortings.id_production', $this->production)
            ->where('sortings.id_label', $this->label)
            ->where('sortings.status_sorting', 1)
            ->where('sortings.total_reproses', 0)
            ->whereNot('sortings.status', 2)
            ->whereNot('sortings.total_reproses', '>=', 1)
            ->groupBy(['sortings.produk_bahan_baku'])
            ->pluck('sortings.no_urut')
            ->count();
        $pluckMaxNumberReject = DB::table('sortings')
            ->select('sortings.*')
            ->where('sortings.id_share_line', $this->share_line)
            ->where('sortings.id_production', $this->production)
            ->where('sortings.id_label', $this->label)
            ->where('sortings.status_sorting', 0)
            ->where('sortings.total_reproses', 0)
            ->whereNot('sortings.status', 2)
            ->whereNot('sortings.total_reproses', '>=', 1)
            ->groupBy(['sortings.produk_bahan_baku'])
            ->pluck('sortings.no_urut')
            ->count();
        array_push($dataMax, [
            'number_finish' => $pluckMaxNumberFinish,
            'number_reject' => $pluckMaxNumberReject,
        ]);
        $totalMaxFinish = 0;
        $totalMaxReject = 0;
        foreach ($dataMax as $key => $dataMax) {
            $totalMaxFinish += $pluckMaxNumberFinish;
            $totalMaxReject += $pluckMaxNumberReject;
        }
        if ($totalMaxFinish == $totalMaxReject) {
            $numberID = $totalMaxFinish;
            $fetchSortings = DB::table('sortings')
                ->select('sortings.produk_bahan_baku', 'sortings.no_bagian')
                ->where('sortings.id_share_line', $this->share_line)
                ->where('sortings.id_production', $this->production)
                ->where('sortings.id_label', $this->label)
                ->where('sortings.status_sorting', 1)
                ->where('sortings.total_reproses', 0)
                ->whereNot('sortings.status', 2)
                ->whereNot('sortings.total_reproses', '>=', 1)
                ->get();
        } elseif ($totalMaxFinish >= $totalMaxReject) {
            $numberID = $totalMaxFinish;
            $fetchSortings = DB::table('sortings')
                ->select('sortings.produk_bahan_baku', 'sortings.no_bagian', 'sortings.no_urut')
                ->where('sortings.id_share_line', $this->share_line)
                ->where('sortings.id_production', $this->production)
                ->where('sortings.id_label', $this->label)
                ->where('sortings.status_sorting', 1)
                ->where('sortings.total_reproses', 0)
                ->whereNot('sortings.status', 2)
                ->whereNot('sortings.total_reproses', '>=', 1)
                ->get();
        } elseif ($totalMaxFinish <= $totalMaxReject) {
            $numberID = $totalMaxReject;
            $fetchSortings = DB::table('sortings')
                ->select('sortings.produk_bahan_baku', 'sortings.no_bagian', 'sortings.no_urut')
                ->where('sortings.id_share_line', $this->share_line)
                ->where('sortings.id_production', $this->production)
                ->where('sortings.id_label', $this->label)
                ->where('sortings.status_sorting', 0)
                ->where('sortings.total_reproses', 0)
                ->whereNot('sortings.status', 2)
                ->whereNot('sortings.total_reproses', '>=', 1)
                ->get();
        }
        foreach ($fetchSortings as $key => $fetchSortings) {
            if (!property_exists($fetchSortings, 'no_urut')) {
                $labelSorting = DB::table('sortings')
                    ->join('label_details', 'label_details.id_label', 'sortings.id_label')
                    ->where('sortings.id_share_line', $this->share_line)
                    ->where('sortings.id_production', $this->production)
                    ->where('sortings.id_label', $this->label)
                    ->where('label_details.id_label', $this->label)
                    ->where('label_details.no_bagian', $fetchSortings->no_bagian)
                    ->where('sortings.no_bagian', $fetchSortings->no_bagian)
                    //->where('sortings.no_urut',$fetchSortings->no_urut)
                    ->pluck('label_details.label_detail')
                    ->first();
                $totalCracking = DB::table('crackings')
                    ->where('crackings.id_production', $this->production)
                    ->where('crackings.id_label', $this->label)
                    ->where('crackings.no_bagian', $fetchSortings->no_bagian)
                    ->pluck('crackings.berat_netto_cracking')
                    ->first();
                $sackWeight = DB::table('label_details')
                    ->where('label_details.id_label', $this->label)
                    ->pluck('label_details.berat_sak')
                    ->first();
                $getProductFinish = DB::table('sortings')
                    ->where('sortings.id_share_line', $this->share_line)
                    ->where('sortings.id_production', $this->production)
                    ->where('sortings.id_label', $this->label)
                    ->where('sortings.status_sorting', 1)
                    ->where('sortings.no_bagian', $fetchSortings->no_bagian)
                    //->where('sortings.no_urut', $fetchSortings->no_urut)
                    ->where('sortings.total_reproses', 0)
                    ->whereNot('sortings.status', 2)
                    ->pluck('sortings.produk_bahan_baku')
                    ->first();
                $getNettoFinish = DB::table('sortings')
                    ->where('sortings.id_share_line', $this->share_line)
                    ->where('sortings.id_production', $this->production)
                    ->where('sortings.id_label', $this->label)
                    ->where('sortings.status_sorting', 1)
                    ->where('sortings.no_bagian', $fetchSortings->no_bagian)
                    //->where('sortings.no_urut', $fetchSortings->no_urut)
                    ->where('sortings.produk_bahan_baku', $getProductFinish)
                    ->whereNot('sortings.status', 2)
                    ->pluck('sortings.berat_netto_sorting')
                    ->sum();
                $getProductReject = DB::table('sortings')
                    ->where('sortings.id_share_line', $this->share_line)
                    ->where('sortings.id_production', $this->production)
                    ->where('sortings.id_label', $this->label)
                    ->where('sortings.status_sorting', 0)
                    ->where('sortings.no_bagian', $fetchSortings->no_bagian)
                    //->where('sortings.no_urut', $fetchSortings->no_urut)
                    ->where('sortings.total_reproses', 0)
                    ->whereNot('sortings.status', 2)
                    ->pluck('sortings.produk_bahan_baku')
                    ->first();
                $getNettoReject = DB::table('sortings')
                    ->where('sortings.id_share_line', $this->share_line)
                    ->where('sortings.id_production', $this->production)
                    ->where('sortings.id_label', $this->label)
                    ->where('sortings.status_sorting', 0)
                    ->where('sortings.no_bagian', $fetchSortings->no_bagian)
                    //->where('sortings.no_urut', $fetchSortings->no_urut)
                    ->where('sortings.produk_bahan_baku', $getProductReject)
                    ->whereNot('sortings.status', 2)
                    ->pluck('sortings.berat_netto_sorting')
                    ->sum();
                $shrinkSorting = DB::table('sortings')
                    ->where('sortings.id_share_line', $this->share_line)
                    ->where('sortings.id_production', $this->production)
                    ->where('sortings.id_label', $this->label)
                    ->where('sortings.no_bagian', $fetchSortings->no_bagian)
                    ->pluck('sortings.susut_sorting')
                    ->first();
                if ($shrinkSorting <= 0) {
                    $sumNettoProduct = DB::table('sortings')
                        ->where('sortings.no_bagian', $fetchSortings->no_bagian)
                        ->where('sortings.id_share_line', $this->share_line)
                        ->where('sortings.id_production', $this->production)
                        ->where('sortings.id_label', $this->label)
                        ->pluck('sortings.berat_netto_sorting')
                        ->sum();
                    $shrinkFinishPercents = $shrinkSorting / $sumNettoProduct;
                    $sumFinishPercents = (($getNettoFinish + $shrinkFinishPercents) / $sumNettoProduct) * 100 + $shrinkFinishPercents;
                    $calcFinishPercents = number_format($sumFinishPercents, 2) . '%';
                    $shrinkRejectPercents = $shrinkSorting / $sumNettoProduct;
                    $sumRejectPercents = (($getNettoReject + $shrinkRejectPercents) / $sumNettoProduct) * 100 + $shrinkRejectPercents;
                    $calcRejectPercents = number_format($sumRejectPercents, 2) . '%';
                    $calcShrinkPercents = number_format(($shrinkSorting / $sumNettoProduct) * 100, 2) . '%';
                } else {
                    $crackingNettoShrink = DB::table('crackings')
                        ->where('crackings.id_production', $this->production)
                        ->where('crackings.id_label', $this->label)
                        ->where('crackings.no_bagian', $fetchSortings->no_bagian)
                        ->pluck('crackings.berat_netto_cracking')
                        ->first();
                    $calcFinishPercents = number_format(($getNettoFinish / $crackingNettoShrink) * 100, 2) . '%';
                    $calcRejectPercents = number_format(($getNettoReject / $crackingNettoShrink) * 100, 2) . '%';
                    $calcShrinkPercents = number_format(($shrinkSorting / $crackingNettoShrink) * 100, 2) . '%';
                }
            } else {
                $labelSorting = DB::table('sortings')
                    ->join('label_details', 'label_details.id_label', 'sortings.id_label')
                    ->where('sortings.id_share_line', $this->share_line)
                    ->where('sortings.id_production', $this->production)
                    ->where('sortings.id_label', $this->label)
                    ->where('label_details.id_label', $this->label)
                    ->where('label_details.no_bagian', $fetchSortings->no_bagian)
                    ->where('sortings.no_bagian', $fetchSortings->no_bagian)
                    ->where('sortings.no_urut', $fetchSortings->no_urut)
                    ->pluck('label_details.label_detail')
                    ->first();
                $totalCracking = DB::table('crackings')
                    ->where('crackings.id_production', $this->production)
                    ->where('crackings.id_label', $this->label)
                    ->where('crackings.no_bagian', $fetchSortings->no_bagian)
                    ->pluck('crackings.berat_netto_cracking')
                    ->first();
                $sackWeight = DB::table('label_details')
                    ->where('label_details.id_label', $this->label)
                    ->pluck('label_details.berat_sak')
                    ->first();
                $getProductFinish = DB::table('sortings')
                    ->where('sortings.id_share_line', $this->share_line)
                    ->where('sortings.id_production', $this->production)
                    ->where('sortings.id_label', $this->label)
                    ->where('sortings.status_sorting', 1)
                    ->where('sortings.no_bagian', $fetchSortings->no_bagian)
                    ->where('sortings.no_urut', $fetchSortings->no_urut)
                    ->where('sortings.total_reproses', 0)
                    ->whereNot('sortings.status', 2)
                    ->pluck('sortings.produk_bahan_baku')
                    ->first();
                $getNettoFinish = DB::table('sortings')
                    ->where('sortings.id_share_line', $this->share_line)
                    ->where('sortings.id_production', $this->production)
                    ->where('sortings.id_label', $this->label)
                    ->where('sortings.status_sorting', 1)
                    ->where('sortings.no_bagian', $fetchSortings->no_bagian)
                    //->where('sortings.no_urut', $fetchSortings->no_urut)
                    ->where('sortings.produk_bahan_baku', $getProductFinish)
                    ->whereNot('sortings.status', 2)
                    ->pluck('sortings.berat_netto_sorting')
                    ->sum();
                $getProductReject = DB::table('sortings')
                    ->where('sortings.id_share_line', $this->share_line)
                    ->where('sortings.id_production', $this->production)
                    ->where('sortings.id_label', $this->label)
                    ->where('sortings.status_sorting', 0)
                    ->where('sortings.no_bagian', $fetchSortings->no_bagian)
                    ->where('sortings.no_urut', $fetchSortings->no_urut)
                    ->where('sortings.total_reproses', 0)
                    ->whereNot('sortings.status', 2)
                    ->pluck('sortings.produk_bahan_baku')
                    ->first();
                $getNettoReject = DB::table('sortings')
                    ->where('sortings.id_share_line', $this->share_line)
                    ->where('sortings.id_production', $this->production)
                    ->where('sortings.id_label', $this->label)
                    ->where('sortings.status_sorting', 0)
                    ->where('sortings.no_bagian', $fetchSortings->no_bagian)
                    //->where('sortings.no_urut', $fetchSortings->no_urut)
                    ->where('sortings.produk_bahan_baku', $getProductReject)
                    ->whereNot('sortings.status', 2)
                    ->pluck('sortings.berat_netto_sorting')
                    ->sum();
                $shrinkSorting = DB::table('sortings')
                    ->where('sortings.id_share_line', $this->share_line)
                    ->where('sortings.id_production', $this->production)
                    ->where('sortings.id_label', $this->label)
                    ->where('sortings.no_bagian', $fetchSortings->no_bagian)
                    ->pluck('sortings.susut_sorting')
                    ->first();
                if ($shrinkSorting <= 0) {
                    $sumNettoProduct = DB::table('sortings')
                        ->where('sortings.no_bagian', $fetchSortings->no_bagian)
                        ->where('sortings.id_share_line', $this->share_line)
                        ->where('sortings.id_production', $this->production)
                        ->where('sortings.id_label', $this->label)
                        ->pluck('sortings.berat_netto_sorting')
                        ->sum();
                    $shrinkFinishPercents = $shrinkSorting / $sumNettoProduct;
                    $sumFinishPercents = (($getNettoFinish + $shrinkFinishPercents) / $sumNettoProduct) * 100 + $shrinkFinishPercents;
                    $calcFinishPercents = number_format($sumFinishPercents, 2) . '%';
                    $shrinkRejectPercents = $shrinkSorting / $sumNettoProduct;
                    $sumRejectPercents = (($getNettoReject + $shrinkRejectPercents) / $sumNettoProduct) * 100 + $shrinkRejectPercents;
                    $calcRejectPercents = number_format($sumRejectPercents, 2) . '%';
                    $calcShrinkPercents = number_format(($shrinkSorting / $sumNettoProduct) * 100, 2) . '%';
                } else {
                    $crackingNettoShrink = DB::table('crackings')
                        ->where('crackings.id_production', $this->production)
                        ->where('crackings.id_label', $this->label)
                        ->where('crackings.no_bagian', $fetchSortings->no_bagian)
                        ->pluck('crackings.berat_netto_cracking')
                        ->first();
                    $calcFinishPercents = number_format(($getNettoFinish / $crackingNettoShrink) * 100, 2) . '%';
                    $calcRejectPercents = number_format(($getNettoReject / $crackingNettoShrink) * 100, 2) . '%';
                    $calcShrinkPercents = number_format(($shrinkSorting / $crackingNettoShrink) * 100, 2) . '%';
                }
            }
            array_push($dataSortingArray, [
                'number' => $fetchSortings->no_bagian,
                'label' => $labelSorting,
                'cracking_weight' => $totalCracking,
                'sack_weight' => $sackWeight,
                'product_finish' => $getProductFinish,
                'netto_finish' => $getNettoFinish,
                'reprocess_finish' => '',
                'product_reject' => $getProductReject,
                'netto_reject' => $getNettoReject,
                'reprocess_reject' => '',
                'shrink' => $shrinkSorting,
                'percent_finish' => $calcFinishPercents,
                'percent_reject' => $calcRejectPercents,
                'deviation' => $calcShrinkPercents,
            ]);
        }
        $pluckLastSorting = DB::table('sortings')
            ->where('sortings.id_share_line', $this->share_line)
            ->where('sortings.id_production', $this->production)
            ->where('sortings.id_label', $this->label)
            ->latest('sortings.id')
            ->pluck('sortings.created_at')
            ->first();
        $dataShareLine = DB::table('share_lines')
            ->join('shifts', 'shifts.id', 'share_lines.shift')
            ->join('users as leader', 'leader.id', 'share_lines.id_leader')
            ->join('users as supervisor', 'supervisor.id', 'share_lines.id_supervisor')
            ->select('share_lines.*', 'shifts.shift', 'leader.name as leader', 'supervisor.name as supervisor')
            ->where('share_lines.id', $this->share_line)
            ->first();
        $pluckDataUserShareLine = DB::table('share_lines')
            ->where('share_lines.id', $this->share_line)
            ->pluck('share_lines.id_user_line')
            ->first();
        $explodedUserLine = explode(',', $pluckDataUserShareLine);
        $usersForLine = DB::table('users')
            ->select('users.name')
            ->whereIn('users.id', $explodedUserLine)
            ->get();

        // Cutting
        $getLabels = DB::table('productions')
            ->join('labels', 'labels.id', 'productions.id_label')
            ->join('suppliers', 'suppliers.id', 'labels.id_supplier')
            ->join('raw_materials', 'raw_materials.id', 'labels.id_bahan_baku')
            ->select('productions.*', 'labels.label', 'labels.no_po', 'raw_materials.kode_bahan_baku', 'raw_materials.nama_bahan_baku', 'suppliers.nama_supplier', 'suppliers.kode_supplier')
            ->where('productions.id', $this->production)
            ->where('productions.id_label', $this->label)
            ->first();
        $dataCutting = DB::table('cuttings')
            ->join('label_details', 'label_details.no_bagian', 'cuttings.no_bagian')
            ->join('productions', 'productions.id', 'cuttings.id_production')
            ->join('share_lines', 'share_lines.id', 'cuttings.id_share_line')
            ->join('crackings', 'crackings.no_bagian', 'cuttings.no_bagian')
            ->select('cuttings.*', 'label_details.label_detail', 'label_details.berat_sak', 'crackings.berat_netto_cracking')
            ->where('cuttings.id_share_line', $this->share_line)
            ->where('cuttings.id_production', $this->production)
            ->where('cuttings.id_label', $this->label)
            ->where('label_details.id_label', $this->label)
            ->where('productions.id', $this->production)
            ->where('share_lines.id', $this->share_line)
            ->where('crackings.id_production', $this->production)
            ->where('crackings.id_label', $this->label)
            ->whereNot('cuttings.status', 99)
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
            ->whereIn('sortings.status', [/* 0, */ 1])
            ->whereNot('sortings.berat_bruto_sorting', 0)
            ->whereNot('sortings.berat_keranjang_sorting', 0)
            ->whereNot('sortings.berat_netto_sorting', 0)
            ->whereNot('sortings.susut_sorting', null)
            ->pluck('sortings.berat_netto_sorting')
            ->sum();
        $sumTotalShrinkCutting = DB::table('cuttings')
            ->where('cuttings.id_share_line', $this->share_line)
            ->where('cuttings.id_production', $this->production)
            ->where('cuttings.id_label', $this->label)
            ->where('cuttings.status_sorting', 1)
            ->where('cuttings.finish_tracing', null)
            ->where('cuttings.reject_tracing', null)
            ->whereNotIn('cuttings.status', [4, 5])
            ->pluck('cuttings.susut_cutting')
            ->sum();
        $sumTotalShrinkRejectCutting = DB::table('cuttings')
            ->where('cuttings.id_share_line', $this->share_line)
            ->where('cuttings.id_production', $this->production)
            ->where('cuttings.id_label', $this->label)
            ->where('cuttings.status_sorting', 0)
            ->where('cuttings.finish_tracing', null)
            ->where('cuttings.reject_tracing', null)
            ->whereNotIn('cuttings.status', [4, 5])
            ->pluck('cuttings.berat_netto_cutting')
            ->sum();
        $sumTotalShrinkDustCutting = DB::table('cuttings')
            ->where('cuttings.id_share_line', $this->share_line)
            ->where('cuttings.id_production', $this->production)
            ->where('cuttings.id_label', $this->label)
            ->whereIn('cuttings.status', [5])
            ->where('cuttings.finish_tracing', null)
            ->where('cuttings.reject_tracing', null)
            ->pluck('cuttings.berat_netto_cutting')
            ->sum();
        $finalSumShrink = $sumTotalShrinkCutting - $sumTotalShrinkRejectCutting - $sumTotalShrinkDustCutting;
        $calcPercentsShrink = number_format(($finalSumShrink / $dataInputTotalWeight) * 100, 2);
        $subTotalProductDustNetto = DB::table('cuttings')
            ->where('cuttings.id_share_line', $this->share_line)
            ->where('cuttings.id_production', $this->production)
            ->where('cuttings.id_label', $this->label)
            ->whereIn('cuttings.status_sorting', [0])
            ->whereIn('cuttings.status', [5])
            ->where('cuttings.produk_bahan_baku', 'LIKE', '%Debu Ayakan%')
            ->where('cuttings.finish_tracing', null)
            ->where('cuttings.reject_tracing', null)
            ->pluck('cuttings.berat_netto_cutting')
            ->sum();
        $subTotalProductTracingNetto = DB::table('cuttings')
            ->where('cuttings.id_share_line', $this->share_line)
            ->where('cuttings.id_production', $this->production)
            ->where('cuttings.id_label', $this->label)
            ->whereIn('cuttings.status_sorting', [1])
            ->whereIn('cuttings.status', [3, 4])
            //->whereNot('cuttings.status',[1,99])
            ->whereNot('cuttings.finish_tracing', null)
            ->whereNot('cuttings.reject_tracing', null)
            ->pluck('cuttings.berat_netto_cutting')
            ->sum();
        $subTotalProductFinishNetto = DB::table('cuttings')
            ->where('cuttings.id_share_line', $this->share_line)
            ->where('cuttings.id_production', $this->production)
            ->where('cuttings.id_label', $this->label)
            ->whereIn('cuttings.status_sorting', [1])
            ->whereIn('cuttings.status', [1, 3])
            ->where('cuttings.finish_tracing', null)
            ->where('cuttings.reject_tracing', null)
            ->pluck('cuttings.berat_netto_cutting')
            ->sum();
        $subTotalProductNetto = $subTotalProductDustNetto + $subTotalProductTracingNetto + $subTotalProductFinishNetto;
        $subTotalProductPercent = number_format(($subTotalProductNetto / $dataInputTotalWeight) * 100, 2);
        $subTotalByProductNetto = DB::table('cuttings')
            ->where('cuttings.id_share_line', $this->share_line)
            ->where('cuttings.id_production', $this->production)
            ->where('cuttings.id_label', $this->label)
            ->where('cuttings.status_sorting', 0)
            //->whereIn('cuttings.status',[3,6,99])
            ->where('cuttings.finish_tracing', null)
            ->where('cuttings.reject_tracing', null)
            ->whereNot('cuttings.produk_bahan_baku', 'LIKE', '%Debu Ayakan%')
            ->pluck('cuttings.berat_netto_cutting')
            ->sum();
        $subTotalByProductPercent = number_format(($subTotalByProductNetto / $dataInputTotalWeight) * 100, 2);
        $getDataCuttingTracingProduct = DB::table('cuttings')
            ->where('cuttings.id_share_line', $this->share_line)
            ->where('cuttings.id_production', $this->production)
            ->where('cuttings.id_label', $this->label)
            ->whereIn('cuttings.status_sorting', [1])
            ->whereIn('cuttings.status', [3, 4])
            ->whereNot('cuttings.finish_tracing', null)
            ->whereNot('cuttings.reject_tracing', null)
            ->whereNot('cuttings.total_reproses', '>=', 1)
            ->select('cuttings.*')
            ->get();
        if ($getDataCuttingTracingProduct) {
            foreach ($getDataCuttingTracingProduct as $key => $getDataCuttingTracingProduct) {
                $sumTotalShrinkCutting = DB::table('cuttings')
                    ->where('cuttings.id_share_line', $this->share_line)
                    ->where('cuttings.id_production', $this->production)
                    ->where('cuttings.id_label', $this->label)
                    ->where('cuttings.no_bagian', $getDataCuttingTracingProduct->no_bagian)
                    ->where('cuttings.no_urut', $getDataCuttingTracingProduct->no_urut)
                    ->where('cuttings.status_sorting', 1)
                    ->where('cuttings.finish_tracing', null)
                    ->where('cuttings.reject_tracing', null)
                    ->whereNotIn('cuttings.status', [4, 5])
                    ->pluck('cuttings.susut_cutting')
                    ->sum();
                $sumTotalShrinkRejectCutting = DB::table('cuttings')
                    ->where('cuttings.id_share_line', $this->share_line)
                    ->where('cuttings.id_production', $this->production)
                    ->where('cuttings.id_label', $this->label)
                    ->where('cuttings.no_bagian', $getDataCuttingTracingProduct->no_bagian)
                    ->where('cuttings.no_urut', $getDataCuttingTracingProduct->no_urut)
                    ->where('cuttings.status_sorting', 0)
                    ->where('cuttings.finish_tracing', null)
                    ->where('cuttings.reject_tracing', null)
                    ->whereNotIn('cuttings.status', [4, 5])
                    ->pluck('cuttings.berat_netto_cutting')
                    ->sum();
                $sumTotalShrinkDustCutting = DB::table('cuttings')
                    ->where('cuttings.id_share_line', $this->share_line)
                    ->where('cuttings.id_production', $this->production)
                    ->where('cuttings.id_label', $this->label)
                    ->where('cuttings.no_bagian', $getDataCuttingTracingProduct->no_bagian)
                    ->where('cuttings.no_urut', $getDataCuttingTracingProduct->no_urut)
                    ->whereIn('cuttings.status', [3, 5])
                    ->where('cuttings.finish_tracing', null)
                    ->where('cuttings.reject_tracing', null)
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
                $calcPercents = number_format(($getDataCuttingTracingProduct->berat_netto_cutting / $dataInputTotalWeight) * 100, 2);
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
            ->whereIn('cuttings.status_sorting', [1])
            ->whereIn('cuttings.status', [1, 3])
            ->where('cuttings.finish_tracing', null)
            ->where('cuttings.reject_tracing', null)
            ->whereNot('cuttings.total_reproses', '>=', 1)
            ->select('cuttings.*')
            ->get();
        foreach ($getDataCuttingProduct as $key => $getDataCuttingProduct) {
            $sumTotalShrinkCutting = DB::table('cuttings')
                ->where('cuttings.id_share_line', $this->share_line)
                ->where('cuttings.id_production', $this->production)
                ->where('cuttings.id_label', $this->label)
                ->where('cuttings.no_bagian', $getDataCuttingProduct->no_bagian)
                ->where('cuttings.no_urut', $getDataCuttingProduct->no_urut)
                ->where('cuttings.status_sorting', 1)
                ->where('cuttings.finish_tracing', null)
                ->where('cuttings.reject_tracing', null)
                ->whereNotIn('cuttings.status', [4, 5])
                ->pluck('cuttings.susut_cutting')
                ->sum();
            $sumTotalShrinkRejectCutting = DB::table('cuttings')
                ->where('cuttings.id_share_line', $this->share_line)
                ->where('cuttings.id_production', $this->production)
                ->where('cuttings.id_label', $this->label)
                ->where('cuttings.no_bagian', $getDataCuttingProduct->no_bagian)
                ->where('cuttings.no_urut', $getDataCuttingProduct->no_urut)
                ->where('cuttings.status_sorting', 0)
                ->where('cuttings.finish_tracing', null)
                ->where('cuttings.reject_tracing', null)
                ->whereNotIn('cuttings.status', [4, 5])
                ->pluck('cuttings.berat_netto_cutting')
                ->sum();
            $sumTotalShrinkDustCutting = DB::table('cuttings')
                ->where('cuttings.id_share_line', $this->share_line)
                ->where('cuttings.id_production', $this->production)
                ->where('cuttings.id_label', $this->label)
                ->where('cuttings.no_bagian', $getDataCuttingProduct->no_bagian)
                ->where('cuttings.no_urut', $getDataCuttingProduct->no_urut)
                ->whereIn('cuttings.status', [3, 5])
                ->where('cuttings.finish_tracing', null)
                ->where('cuttings.reject_tracing', null)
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
            $calcPercents = number_format(($getDataCuttingProduct->berat_netto_cutting / $dataInputTotalWeight) * 100, 2);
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
            ->whereIn('cuttings.status_sorting', [0])
            ->whereIn('cuttings.status', [5])
            ->where('cuttings.finish_tracing', null)
            ->where('cuttings.reject_tracing', null)
            ->where('cuttings.produk_bahan_baku', 'LIKE', '%Debu Ayakan%')
            ->whereNot('cuttings.total_reproses', '>=', 1)
            ->select('cuttings.*')
            ->get();
        foreach ($getDataCuttingDustProduct as $key => $getDataCuttingDustProduct) {
            $sumTotalShrinkCutting = DB::table('cuttings')
                ->where('cuttings.id_share_line', $this->share_line)
                ->where('cuttings.id_production', $this->production)
                ->where('cuttings.id_label', $this->label)
                ->where('cuttings.no_bagian', $getDataCuttingDustProduct->no_bagian)
                ->where('cuttings.no_urut', $getDataCuttingDustProduct->no_urut)
                ->where('cuttings.status_sorting', 1)
                ->where('cuttings.finish_tracing', null)
                ->where('cuttings.reject_tracing', null)
                ->whereNotIn('cuttings.status', [4, 5])
                ->pluck('cuttings.susut_cutting')
                ->sum();
            $sumTotalShrinkRejectCutting = DB::table('cuttings')
                ->where('cuttings.id_share_line', $this->share_line)
                ->where('cuttings.id_production', $this->production)
                ->where('cuttings.id_label', $this->label)
                ->where('cuttings.no_bagian', $getDataCuttingDustProduct->no_bagian)
                ->where('cuttings.no_urut', $getDataCuttingDustProduct->no_urut)
                ->where('cuttings.status_sorting', 0)
                ->where('cuttings.finish_tracing', null)
                ->where('cuttings.reject_tracing', null)
                ->whereNotIn('cuttings.status', [4, 5])
                ->pluck('cuttings.berat_netto_cutting')
                ->sum();
            $sumTotalShrinkDustCutting = DB::table('cuttings')
                ->where('cuttings.id_share_line', $this->share_line)
                ->where('cuttings.id_production', $this->production)
                ->where('cuttings.id_label', $this->label)
                ->where('cuttings.no_bagian', $getDataCuttingDustProduct->no_bagian)
                ->where('cuttings.no_urut', $getDataCuttingDustProduct->no_urut)
                ->whereIn('cuttings.status', [3, 5])
                ->where('cuttings.finish_tracing', null)
                ->where('cuttings.reject_tracing', null)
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
            $calcPercents = number_format(($getDataCuttingDustProduct->berat_netto_cutting / $dataInputTotalWeight) * 100, 2);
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
            ->where('cuttings.status_sorting', 0)
            //->whereIn('cuttings.status',[3,6])
            ->where('cuttings.finish_tracing', null)
            ->where('cuttings.reject_tracing', null)
            ->whereNot('cuttings.produk_bahan_baku', 'LIKE', '%Debu Ayakan%')
            ->whereNot('cuttings.total_reproses', '>=', 1)
            ->select('cuttings.*')
            ->get();
        foreach ($getDataCuttingByProduct as $key => $getDataCuttingByProduct) {
            $sumTotalShrinkCutting = DB::table('cuttings')
                ->where('cuttings.id_share_line', $this->share_line)
                ->where('cuttings.id_production', $this->production)
                ->where('cuttings.id_label', $this->label)
                ->where('cuttings.no_bagian', $getDataCuttingByProduct->no_bagian)
                ->where('cuttings.no_urut', $getDataCuttingByProduct->no_urut)
                ->where('cuttings.status_sorting', 1)
                ->where('cuttings.finish_tracing', null)
                ->where('cuttings.reject_tracing', null)
                ->whereNotIn('cuttings.status', [4, 5])
                ->pluck('cuttings.susut_cutting')
                ->sum();
            $sumTotalShrinkRejectCutting = DB::table('cuttings')
                ->where('cuttings.id_share_line', $this->share_line)
                ->where('cuttings.id_production', $this->production)
                ->where('cuttings.id_label', $this->label)
                ->where('cuttings.no_bagian', $getDataCuttingByProduct->no_bagian)
                ->where('cuttings.no_urut', $getDataCuttingByProduct->no_urut)
                ->where('cuttings.status_sorting', 0)
                ->where('cuttings.finish_tracing', null)
                ->where('cuttings.reject_tracing', null)
                ->whereNotIn('cuttings.status', [4, 5])
                ->pluck('cuttings.berat_netto_cutting')
                ->sum();
            $sumTotalShrinkDustCutting = DB::table('cuttings')
                ->where('cuttings.id_share_line', $this->share_line)
                ->where('cuttings.id_production', $this->production)
                ->where('cuttings.id_label', $this->label)
                ->where('cuttings.no_bagian', $getDataCuttingByProduct->no_bagian)
                ->where('cuttings.no_urut', $getDataCuttingByProduct->no_urut)
                ->whereIn('cuttings.status', [3, 5])
                ->where('cuttings.finish_tracing', null)
                ->where('cuttings.reject_tracing', null)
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
            $calcPercents = number_format(($getDataCuttingByProduct->berat_netto_cutting / $dataInputTotalWeight) * 100, 2);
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
            ->join('shifts', 'shifts.id', 'share_lines.shift')
            ->join('users as leader', 'leader.id', 'share_lines.id_leader')
            ->join('users as supervisor', 'supervisor.id', 'share_lines.id_supervisor')
            ->select('share_lines.*', 'shifts.shift', 'leader.name as leader', 'supervisor.name as supervisor')
            ->where('share_lines.id', $this->share_line)
            ->first();
        $pluckDataUserShareLine = DB::table('share_lines')
            ->where('share_lines.id', $this->share_line)
            ->pluck('share_lines.id_user_line')
            ->first();
        $explodedUserLine = explode(',', $pluckDataUserShareLine);
        $usersForLine = DB::table('users')
            ->select('users.name')
            ->whereIn('users.id', $explodedUserLine)
            ->get();

        // UV
        $getLabels = DB::table('productions')
            ->join('labels', 'labels.id', 'productions.id_label')
            ->join('suppliers', 'suppliers.id', 'labels.id_supplier')
            ->join('raw_materials', 'raw_materials.id', 'labels.id_bahan_baku')
            ->select('productions.*', 'labels.label', 'labels.no_po', 'raw_materials.kode_bahan_baku', 'raw_materials.nama_bahan_baku', 'suppliers.nama_supplier', 'suppliers.kode_supplier')
            ->where('productions.id', $this->production)
            ->where('productions.id_label', $this->label)
            ->first();
        $dataUltraviolet = DB::table('ultraviolets')
            ->join('label_details', 'label_details.no_bagian', 'ultraviolets.no_bagian')
            ->join('productions', 'productions.id', 'ultraviolets.id_production')
            ->join('share_lines', 'share_lines.id', 'ultraviolets.id_share_line')
            ->select('ultraviolets.*', 'label_details.label_detail', 'label_details.berat_sak')
            ->where('ultraviolets.id_share_line', $this->share_line)
            ->where('ultraviolets.id_production', $this->production)
            ->where('ultraviolets.id_label', $this->label)
            ->where('label_details.id_label', $this->label)
            ->where('productions.id', $this->production)
            ->where('share_lines.id', $this->share_line)
            ->get();
        $dataUltravioletProduct = [];
        $dataUltravioletProduct = array_fill_keys(array_keys($dataUltravioletProduct), 0);
        $dataUltravioletByProduct = [];
        $dataUltravioletByProduct = array_fill_keys(array_keys($dataUltravioletByProduct), 0);
        $dataFinishSorting = DB::table('sortings')
            //->where('sortings.status_sorting',1)
            ->where('sortings.id_share_line', $this->share_line)
            ->where('sortings.id_production', $this->production)
            ->where('sortings.id_label', $this->label)
            ->whereIn('sortings.status', [/* 0, */ 3])
            ->whereNot('sortings.berat_bruto_sorting', 0)
            ->whereNot('sortings.berat_keranjang_sorting', 0)
            ->whereNot('sortings.berat_netto_sorting', 0)
            ->whereNot('sortings.susut_sorting', null)
            ->pluck('sortings.berat_netto_sorting')
            ->sum();
        $dataFinishCutting = DB::table('cuttings')
            //->where('cuttings.status_sorting',1)
            ->where('cuttings.id_share_line', $this->share_line)
            ->where('cuttings.id_production', $this->production)
            ->where('cuttings.id_label', $this->label)
            //->whereIn('cuttings.status',[/* 1, */3])
            ->whereIn('cuttings.status', [4, 3])
            ->whereNot('cuttings.status', 99)
            ->whereNot('cuttings.berat_bruto_cutting', 0)
            ->whereNot('cuttings.berat_keranjang_cutting', 0)
            ->whereNot('cuttings.berat_netto_cutting', 0)
            ->whereNot('cuttings.susut_cutting', null)
            ->pluck('cuttings.berat_netto_cutting')
            ->sum();
        $calcFinish = $dataFinishSorting + $dataFinishCutting;
        $subTotalProductNetto = DB::table('ultraviolets')
            ->where('ultraviolets.id_share_line', $this->share_line)
            ->where('ultraviolets.id_production', $this->production)
            ->where('ultraviolets.id_label', $this->label)
            ->whereIn('ultraviolets.status_sorting', [1, 0])
            ->whereNot('ultraviolets.produk_bahan_baku', 'LIKE', '%Jamur UV%')
            ->whereNot('ultraviolets.produk_bahan_baku', 'LIKE', '%Jamur UV Jamur%')
            //->whereNotIn('ultraviolets.status',[95,96,97,98,99])
            ->whereNotIn('ultraviolets.status_ultraviolet', [95, 96, 97, 98, 99])
            ->pluck('ultraviolets.berat_netto_ultraviolet')
            ->sum();
        $subTotalProductPercent = number_format(($subTotalProductNetto / $calcFinish) * 100, 2);
        $subTotalByProductNetto = DB::table('ultraviolets')
            ->where('ultraviolets.id_share_line', $this->share_line)
            ->where('ultraviolets.id_production', $this->production)
            ->where('ultraviolets.id_label', $this->label)
            ->whereIn('ultraviolets.status_sorting', [0])
            ->where('ultraviolets.produk_bahan_baku', 'LIKE', '%Jamur UV%')
            //->whereNotIn('ultraviolets.status',[95,96,97,98,99])
            ->whereNotIn('ultraviolets.status_ultraviolet', [95, 96, 97, 98, 99])
            ->pluck('ultraviolets.berat_netto_ultraviolet')
            ->sum();
        $subTotalByProductPercent = number_format(($subTotalByProductNetto / $calcFinish) * 100, 2);
        $finalSumShrink = $calcFinish - ($subTotalProductNetto + $subTotalByProductNetto);
        $calcPercentsShrink = number_format(($finalSumShrink / $calcFinish) * 100, 2);
        $getDataUltravioletProduct = DB::table('ultraviolets')
            ->where('ultraviolets.id_share_line', $this->share_line)
            ->where('ultraviolets.id_production', $this->production)
            ->where('ultraviolets.id_label', $this->label)
            ->whereIn('ultraviolets.status_sorting', [1, 0])
            ->whereNot('ultraviolets.produk_bahan_baku', 'LIKE', '%Jamur UV%')
            ->whereNot('ultraviolets.produk_bahan_baku', 'LIKE', '%Jamur UV Jamur%')
            //->whereNotIn('ultraviolets.status',[95,96,97,98,99])
            ->whereNotIn('ultraviolets.status_ultraviolet', [95, 96, 97, 98, 99])
            ->select('ultraviolets.*')
            ->get();
        foreach ($getDataUltravioletProduct as $key => $getDataUltravioletProduct) {
            $sumTotalShrinkUltraviolet = DB::table('ultraviolets')
                ->where('ultraviolets.id_share_line', $this->share_line)
                ->where('ultraviolets.id_production', $this->production)
                ->where('ultraviolets.id_label', $this->label)
                ->where('ultraviolets.no_bagian', $getDataUltravioletProduct->no_bagian)
                ->where('ultraviolets.status_sorting', 1)
                //->whereNotIn('ultraviolets.status',[95,96,97,98,99])
                ->pluck('ultraviolets.susut_ultraviolet')
                ->sum();
            $sumTotalShrinkRejectUltraviolet = DB::table('ultraviolets')
                ->where('ultraviolets.id_share_line', $this->share_line)
                ->where('ultraviolets.id_production', $this->production)
                ->where('ultraviolets.id_label', $this->label)
                ->where('ultraviolets.no_bagian', $getDataUltravioletProduct->no_bagian)
                ->where('ultraviolets.status_sorting', 0)
                ->whereNotIn('ultraviolets.status_ultraviolet', [95, 96, 97, 98, 99])
                ->pluck('ultraviolets.berat_netto_ultraviolet')
                ->sum();
            $finalSumUltraviolet = $sumTotalShrinkUltraviolet - $sumTotalShrinkRejectUltraviolet;
            $calcForPercent = $calcFinish - $finalSumUltraviolet;
            $calcPercents = number_format(($getDataUltravioletProduct->berat_netto_ultraviolet / $calcFinish) * 100, 2);
            array_push($dataUltravioletProduct, [
                'number' => $getDataUltravioletProduct->no_bagian,
                'product' => $getDataUltravioletProduct->produk_bahan_baku,
                'target' => '-',
                'netto' => $getDataUltravioletProduct->berat_netto_ultraviolet,
                'percent' => $calcPercents,
                'deviation' => '0%',
            ]);
        }
        $getDataUltravioletByProduct = DB::table('ultraviolets')
            ->where('ultraviolets.id_share_line', $this->share_line)
            ->where('ultraviolets.id_production', $this->production)
            ->where('ultraviolets.id_label', $this->label)
            ->whereIn('ultraviolets.status_sorting', [0])
            ->where('ultraviolets.produk_bahan_baku', 'LIKE', '%Jamur UV%')
            //->where('ultraviolets.produk_bahan_baku','LIKE','%Jamur UV Jamur%')
            //->whereNotIn('ultraviolets.status',[95,96,97,98,99])
            ->whereNotIn('ultraviolets.status_ultraviolet', [95, 96, 97, 98, 99])
            ->select('ultraviolets.*')
            ->get();
        foreach ($getDataUltravioletByProduct as $key => $getDataUltravioletByProduct) {
            $sumTotalShrinkUltraviolet = DB::table('ultraviolets')
                ->where('ultraviolets.id_share_line', $this->share_line)
                ->where('ultraviolets.id_production', $this->production)
                ->where('ultraviolets.id_label', $this->label)
                ->where('ultraviolets.no_bagian', $getDataUltravioletByProduct->no_bagian)
                ->where('ultraviolets.status_sorting', 1)
                //->whereNotIn('ultraviolets.status',[95,96,97,98,99])
                ->whereNotIn('ultraviolets.status_ultraviolet', [95, 96, 97, 98, 99])
                ->pluck('ultraviolets.susut_ultraviolet')
                ->sum();
            $sumTotalShrinkRejectUltraviolet = DB::table('ultraviolets')
                ->where('ultraviolets.id_share_line', $this->share_line)
                ->where('ultraviolets.id_production', $this->production)
                ->where('ultraviolets.id_label', $this->label)
                ->where('ultraviolets.no_bagian', $getDataUltravioletByProduct->no_bagian)
                ->where('ultraviolets.status_sorting', 0)
                //->whereNotIn('ultraviolets.status',[95,96,97,98,99])
                ->whereNotIn('ultraviolets.status_ultraviolet', [95, 96, 97, 98, 99])
                ->pluck('ultraviolets.berat_netto_ultraviolet')
                ->sum();
            $finalSumUltraviolet = $sumTotalShrinkUltraviolet - $sumTotalShrinkRejectUltraviolet;
            $calcForPercent = $calcFinish - $finalSumUltraviolet;
            $calcPercents = number_format(($getDataUltravioletByProduct->berat_netto_ultraviolet / $calcFinish) * 100, 2);
            array_push($dataUltravioletByProduct, [
                'number' => $getDataUltravioletByProduct->no_bagian,
                'product' => $getDataUltravioletByProduct->produk_bahan_baku,
                'target' => '-',
                'netto' => $getDataUltravioletByProduct->berat_netto_ultraviolet,
                'percent' => $calcPercents,
                'deviation' => '0%',
            ]);
        }
        $pluckFirstUltraviolet = DB::table('ultraviolets')
            ->where('ultraviolets.id_share_line', $this->share_line)
            ->where('ultraviolets.id_production', $this->production)
            ->where('ultraviolets.id_label', $this->label)
            /* ->latest('ultraviolets.id') */
            ->pluck('ultraviolets.created_at')
            ->first();
        $pluckLastUltraviolet = DB::table('ultraviolets')
            ->where('ultraviolets.id_share_line', $this->share_line)
            ->where('ultraviolets.id_production', $this->production)
            ->where('ultraviolets.id_label', $this->label)
            ->latest('ultraviolets.id')
            ->pluck('ultraviolets.created_at')
            ->first();
        $dataShareLine = DB::table('share_lines')
            ->join('shifts', 'shifts.id', 'share_lines.shift')
            ->join('users as leader', 'leader.id', 'share_lines.id_leader')
            ->join('users as supervisor', 'supervisor.id', 'share_lines.id_supervisor')
            ->select('share_lines.*', 'shifts.shift', 'leader.name as leader', 'supervisor.name as supervisor')
            ->where('share_lines.id', $this->share_line)
            ->first();
        $pluckDataUserShareLine = DB::table('share_lines')
            ->where('share_lines.id', $this->share_line)
            ->pluck('share_lines.id_user_line')
            ->first();
        $explodedUserLine = explode(',', $pluckDataUserShareLine);
        $usersForLine = DB::table('users')
            ->select('users.name')
            ->whereIn('users.id', $explodedUserLine)
            ->get();

        return view('report.production-by-line', [
            // Sortir
            'dataSorting' => $dataSorting,
            'getLabels' => $getLabels,
            'dataShareLine' => $dataShareLine,
            'usersForLine' => $usersForLine,
            'pluckLastSorting' => $pluckLastSorting,

            // Cutting
            'dataInputTotalWeight' => $dataInputTotalWeight,
            'finalSumShrink' => number_format($finalSumShrink, 2),
            'calcPercentsShrink' => number_format($calcPercentsShrink, 2),
            'subTotalProductNetto' => number_format($subTotalProductNetto, 2),
            'subTotalProductPercent' => number_format($subTotalProductPercent, 2),
            'subTotalByProductNetto' => number_format($subTotalByProductNetto, 2),
            'subTotalByProductPercent' => number_format($subTotalByProductPercent, 2),
            'dataCuttingProduct' => $dataCuttingProduct,
            'dataCuttingByProduct' => $dataCuttingByProduct,
            'getLabels' => $getLabels,
            'dataShareLine' => $dataShareLine,
            'usersForLine' => $usersForLine,
            'pluckLastSorting' => $pluckLastSorting,
            'pluckLastCutting' => $pluckLastCutting,

            // UV
            'getLabels' => $getLabels,
            'dataShareLine' => $dataShareLine,
            'usersForLine' => $usersForLine,
            'pluckFirstUltraviolet' => $pluckFirstUltraviolet,
            'pluckLastUltraviolet' => $pluckLastUltraviolet,
            /* 'dataUltraviolet' => $dataUltraviolet */
            'dataInputTotalWeight' => number_format($calcFinish, 2),
            'finalSumShrink' => number_format($finalSumShrink, 2),
            'calcPercentsShrink' => number_format($calcPercentsShrink, 2),
            'subTotalProductNetto' => number_format($subTotalProductNetto, 2),
            'subTotalProductPercent' => number_format($subTotalProductPercent, 2),
            'subTotalByProductNetto' => number_format($subTotalByProductNetto, 2),
            'subTotalByProductPercent' => number_format($subTotalByProductPercent, 2),
            'dataUltravioletProduct' => $dataUltravioletProduct,
            'dataUltravioletByProduct' => $dataUltravioletByProduct,
        ])
            ->with('dataSortingArray', json_encode($dataSortingArray, true))
            ->with('dataCuttingProduct', json_encode($dataCuttingProduct, true))
            ->with('dataCuttingByProduct', json_encode($dataCuttingByProduct, true))
            ->with('dataUltravioletProduct', json_encode($dataUltravioletProduct, true))
            ->with('dataUltravioletByProduct', json_encode($dataUltravioletByProduct, true));
    }
}
