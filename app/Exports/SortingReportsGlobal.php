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

class SortingReportsGlobal implements FromView, WithStyles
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
        $fetchLabel = DB::table('labels')
            ->where('id', $this->label)
            ->pluck('label')
            ->first();
        $sheet
            ->getStyle('A1')
            ->getFont()
            ->setBold(true)
            ->setSize('18');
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
            ->getStyle('A7')
            ->getFont()
            ->setBold(true)
            ->setSize('12');
        $sheet
            ->getStyle('A8')
            ->getFont()
            ->setBold(true)
            ->setSize('12');
        $sheet
            ->getStyle('D3')
            ->getFont()
            ->setBold(true)
            ->setSize('12');
        $sheet
            ->getStyle('E3')
            ->getFont()
            ->setBold(true)
            ->setSize('12');
        $sheet
            ->getStyle('F3')
            ->getFont()
            ->setBold(true)
            ->setSize('12');
        $sheet
            ->getStyle('E7')
            ->getFont()
            ->setBold(true)
            ->setSize('12');
        // Column Table
        $sheet
            ->getStyle('A13')
            ->getFont()
            ->setBold(true)
            ->setSize('12');
        $sheet
            ->getStyle('B13')
            ->getFont()
            ->setBold(true)
            ->setSize('12');
        $sheet
            ->getStyle('C13')
            ->getFont()
            ->setBold(true)
            ->setSize('12');
        $sheet
            ->getStyle('D13')
            ->getFont()
            ->setBold(true)
            ->setSize('12');
        $sheet
            ->getStyle('E13')
            ->getFont()
            ->setBold(true)
            ->setSize('12');
        $sheet
            ->getStyle('E14')
            ->getFont()
            ->setBold(true)
            ->setSize('12');
        $sheet
            ->getStyle('F13')
            ->getFont()
            ->setBold(true)
            ->setSize('12');
        $sheet
            ->getStyle('F14')
            ->getFont()
            ->setBold(true)
            ->setSize('12');
        $sheet
            ->getStyle('G13')
            ->getFont()
            ->setBold(true)
            ->setSize('12');
        $sheet
            ->getStyle('G14')
            ->getFont()
            ->setBold(true)
            ->setSize('12');
        $sheet
            ->getStyle('H13')
            ->getFont()
            ->setBold(true)
            ->setSize('12');
        $sheet
            ->getStyle('H14')
            ->getFont()
            ->setBold(true)
            ->setSize('12');
        $sheet
            ->getStyle('I14')
            ->getFont()
            ->setBold(true)
            ->setSize('12');
        $sheet
            ->getStyle('J14')
            ->getFont()
            ->setBold(true)
            ->setSize('12');
        $sheet
            ->getStyle('K13')
            ->getFont()
            ->setBold(true)
            ->setSize('12');
        $sheet
            ->getStyle('I13')
            ->getFont()
            ->setBold(true)
            ->setSize('12');
        $sheet
            ->getStyle('L13')
            ->getFont()
            ->setBold(true)
            ->setSize('12');
        foreach (range('A', 'L') as $column) {
            $sheet->getColumnDimension($column)->setAutoSize(true);
        }
        $sheet->setTitle('Sortir | ' . $fetchLabel);
        $sheet->getStyle('D3')->applyFromArray([
            'borders' => [
                'allBorders' => [
                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                    'color' => ['argb' => '000000'],
                ],
            ],
        ]);
        $sheet->getStyle('E3:F3')->applyFromArray([
            'borders' => [
                'allBorders' => [
                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                    'color' => ['argb' => '000000'],
                ],
            ],
        ]);
        $sheet->getStyle('E14')->applyFromArray([
            'borders' => [
                'allBorders' => [
                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                    'color' => ['argb' => '000000'],
                ],
            ],
        ]);
        $sheet->getStyle('G3:H3')->applyFromArray([
            'borders' => [
                'allBorders' => [
                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                    'color' => ['argb' => '000000'],
                ],
            ],
        ]);
        $sheet->getStyle('F14')->applyFromArray([
            'borders' => [
                'allBorders' => [
                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                    'color' => ['argb' => '000000'],
                ],
            ],
        ]);
        $sheet->getStyle('G14')->applyFromArray([
            'borders' => [
                'allBorders' => [
                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                    'color' => ['argb' => '000000'],
                ],
            ],
        ]);
        $sheet->getStyle('H14')->applyFromArray([
            'borders' => [
                'allBorders' => [
                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                    'color' => ['argb' => '000000'],
                ],
            ],
        ]);
        $sheet->getStyle('J14')->applyFromArray([
            'borders' => [
                'allBorders' => [
                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                    'color' => ['argb' => '000000'],
                ],
            ],
        ]);
        $sheet->getStyle('H13:J13')->applyFromArray([
            'borders' => [
                'allBorders' => [
                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                    'color' => ['argb' => '000000'],
                ],
            ],
        ]);
        $sheet->getStyle('K13:K14')->applyFromArray([
            'borders' => [
                'allBorders' => [
                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                    'color' => ['argb' => '000000'],
                ],
            ],
        ]);
        $sheet->getStyle('D4:D11')->applyFromArray([
            'borders' => [
                'allBorders' => [
                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                    'color' => ['argb' => '000000'],
                ],
            ],
        ]);
        $sheet->getStyle('E4:F11')->applyFromArray([
            'borders' => [
                'allBorders' => [
                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                    'color' => ['argb' => '000000'],
                ],
            ],
        ]);
        $sheet->getStyle('G4:H11')->applyFromArray([
            'borders' => [
                'allBorders' => [
                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                    'color' => ['argb' => '000000'],
                ],
            ],
        ]);
        // Border Column Table
        $sheet->getStyle('A13:A14')->applyFromArray([
            'borders' => [
                'allBorders' => [
                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                    'color' => ['argb' => '000000'],
                ],
            ],
        ]);
        $sheet->getStyle('B13:B14')->applyFromArray([
            'borders' => [
                'allBorders' => [
                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                    'color' => ['argb' => '000000'],
                ],
            ],
        ]);
        $sheet->getStyle('C13:C14')->applyFromArray([
            'borders' => [
                'allBorders' => [
                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                    'color' => ['argb' => '000000'],
                ],
            ],
        ]);
        $sheet->getStyle('D13:D14')->applyFromArray([
            'borders' => [
                'allBorders' => [
                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                    'color' => ['argb' => '000000'],
                ],
            ],
        ]);
        $sheet->getStyle('E13:F13')->applyFromArray([
            'borders' => [
                'allBorders' => [
                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                    'color' => ['argb' => '000000'],
                ],
            ],
        ]);
        $sheet->getStyle('G13:H13')->applyFromArray([
            'borders' => [
                'allBorders' => [
                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                    'color' => ['argb' => '000000'],
                ],
            ],
        ]);
        $sheet->getStyle('I13:I14')->applyFromArray([
            'borders' => [
                'allBorders' => [
                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                    'color' => ['argb' => '000000'],
                ],
            ],
        ]);
        $sheet->getStyle('L13:L14')->applyFromArray([
            'borders' => [
                'allBorders' => [
                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                    'color' => ['argb' => '000000'],
                ],
            ],
        ]);
        $sheet->mergeCells('G4:H11');
        $sheet->mergeCells('D5:D11');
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
        return view('report.sortir-global', [
            'dataSorting' => $dataSorting,
            'getLabels' => $getLabels,
            'dataShareLine' => $dataShareLine,
            'usersForLine' => $usersForLine,
            'pluckLastSorting' => $pluckLastSorting,
        ])->with('dataSortingArray', json_encode($dataSortingArray, true));
    }
}
