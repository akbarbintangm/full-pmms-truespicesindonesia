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
        // Column Table
        $sheet->getStyle('A13')->
        getFont()->setBold(true)->setSize('12');
        $sheet->getStyle('A14')->getFont()->setBold(true)->setSize('12');
        $sheet->getStyle(
        'B13')->getFont()->setBold(true)->setSize('12');
        $sheet->getStyle('B14')->getFont()->setBold(true)->setSize('12');
        $sheet->getStyle('C13')->getFont()->setBold(true)->setSize('12');
        $sheet->getStyle('C14')->getFont()->setBold(true)->setSize('12');
        $sheet->getStyle('D14')->getFont()->setBold(true)->setSize('12');
        $sheet->getStyle('D13')->getFont()->setBold(true)->setSize('12');
        $sheet->getStyle('E13')->getFont()->setBold(true)->setSize('12');
        $sheet->getStyle('E14')->getFont()->setBold(true)->setSize('12');
        $sheet->getStyle('F13')->getFont()->setBold(true)->setSize('12');
        $sheet->getStyle('F14')->getFont()->setBold(true)->setSize('12');
        $sheet->getStyle('G13')->getFont()->setBold(true)->setSize('12');
        $sheet->getStyle('G14')->getFont()->setBold(true)->setSize('12');
        foreach (range('A', 'G') as $column) {
            $sheet->getColumnDimension($column)->setAutoSize(true);
        }
        $sheet->setTitle('Cutting | ' . $fetchLabel);
        $sheet->getStyle('D3')->applyFromArray([
            'borders' => [
                'allBorders' => [
                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                    'color' => ['argb' => '000000'],
                ],
            ]
        ]);
        $sheet->getStyle('C14')->applyFromArray([
            'borders' => [
                'allBorders' => [
                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                    'color' => ['argb' => '000000'],
                ],
            ]
        ]);
        $sheet->getStyle('D14')->applyFromArray([
            'borders' => [
                'allBorders' => [
                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                    'color' => ['argb' => '000000'],
                ],
            ]
        ]);
        $sheet->getStyle('E14')->applyFromArray([
            'borders' => [
                'allBorders' => [
                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                    'color' => ['argb' => '000000'],
                ],
            ]
        ]);
        $sheet->getStyle('F14')->applyFromArray([
            'borders' => [
                'allBorders' => [
                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                    'color' => ['argb' => '000000'],
                ],
            ]
        ]);
        $sheet->getStyle('G14')->applyFromArray([
            'borders' => [
                'allBorders' => [
                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                    'color' => ['argb' => '000000'],
                ],
            ]
        ]);
        
        $sheet->getStyle('D4:D11')->applyFromArray([
            'borders' => [
                'allBorders' => [
                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                    'color' => ['argb' => '000000'],
                ],
            ]
        ]);
        // Border Column Table
        $sheet->getStyle('A13:A14')->applyFromArray([
            'borders' => [
                'allBorders' => [
                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                    'color' => ['argb' => '000000'],
                ],
            ]
        ]);
        $sheet->getStyle('B13:B14')->applyFromArray([
            'borders' => [
                'allBorders' => [
                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                    'color' => ['argb' => '000000'],
                ],
            ]
        ]);
        $sheet->getStyle('C13:E13')->applyFromArray([
            'borders' => [
                'allBorders' => [
                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                    'color' => ['argb' => '000000'],
                ],
            ]
        ]);
        $sheet->getStyle('F13:G13')->applyFromArray([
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
        /*
        $dataMax = [];
        $dataMax = array_fill_keys(array_keys($dataMax), 0);
        $pluckMaxNumberFinish = DB::table('cuttings')
            ->select('cuttings.*')
            ->where('cuttings.id_share_line', $this->share_line)
            ->where('cuttings.id_production', $this->production)
            ->where('cuttings.id_label', $this->label)
            ->where('cuttings.status_sorting', 1)
            ->where('cuttings.total_reproses', 0)
            ->whereNotIn('cuttings.status',[2,99])
            ->whereNot('cuttings.total_reproses','>=',1)
            ->groupBy(['cuttings.produk_bahan_baku'])
            ->pluck('cuttings.no_urut')
            ->count();
        $pluckMaxNumberReject = DB::table('cuttings')
            ->select('cuttings.*')
            ->where('cuttings.id_share_line', $this->share_line)
            ->where('cuttings.id_production', $this->production)
            ->where('cuttings.id_label', $this->label)
            ->where('cuttings.status_sorting', 0)
            ->where('cuttings.total_reproses', 0)
            ->whereNotIn('cuttings.status',[2,99])
            ->whereNot('cuttings.total_reproses','>=',1)
            ->groupBy(['cuttings.produk_bahan_baku'])
            ->pluck('cuttings.no_urut')
            ->count();
        array_push($dataMax, [
            'number_finish' => $pluckMaxNumberFinish,
            'number_reject' => $pluckMaxNumberReject
        ]);
        $totalMaxFinish = 0;
        $totalMaxReject = 0;
        foreach ($dataMax as $key=>$dataMax) {
            $totalMaxFinish += $pluckMaxNumberFinish;
            $totalMaxReject += $pluckMaxNumberReject;
        }
        if ($totalMaxFinish == $totalMaxReject) {
            $numberID = $totalMaxFinish;
            $fetchCuttings = DB::table('cuttings')
                ->select('cuttings.produk_bahan_baku','cuttings.no_bagian','cuttings.status','cuttings.finish_tracing','cuttings.reject_tracing')
                ->where('cuttings.id_share_line', $this->share_line)
                ->where('cuttings.id_production', $this->production)
                ->where('cuttings.id_label', $this->label)
                ->where('cuttings.status_sorting', 1)
                ->where('cuttings.total_reproses', 0)
                ->whereNotIn('cuttings.status',[2,99])
                ->whereNot('cuttings.total_reproses','>=',1)
                ->get();
        } else if($totalMaxFinish >= $totalMaxReject) {
            $numberID = $totalMaxFinish;
            $fetchCuttings = DB::table('cuttings')
                ->select('cuttings.produk_bahan_baku','cuttings.no_bagian','cuttings.no_urut','cuttings.status','cuttings.finish_tracing','cuttings.reject_tracing')
                ->where('cuttings.id_share_line', $this->share_line)
                ->where('cuttings.id_production', $this->production)
                ->where('cuttings.id_label', $this->label)
                ->where('cuttings.status_sorting', 1)
                ->where('cuttings.total_reproses', 0)
                ->whereNotIn('cuttings.status',[2,99])
                ->whereNot('cuttings.total_reproses','>=',1)
                ->get();
        } else if ($totalMaxFinish <= $totalMaxReject) {
            $numberID = $totalMaxReject;
            $fetchCuttings = DB::table('cuttings')
                ->select('cuttings.produk_bahan_baku','cuttings.no_bagian','cuttings.no_urut','cuttings.status','cuttings.finish_tracing','cuttings.reject_tracing')
                ->where('cuttings.id_share_line', $this->share_line)
                ->where('cuttings.id_production', $this->production)
                ->where('cuttings.id_label', $this->label)
                ->where('cuttings.status_sorting', 0)
                ->where('cuttings.total_reproses', 0)
                ->whereNotIn('cuttings.status',[2,99])
                ->whereNot('cuttings.total_reproses','>=',1)
                ->get();
        }
        foreach($fetchCuttings as $key=>$fetchCuttings) {
            if(!property_exists($fetchCuttings, "no_urut")) {
                $no_urut = null;
                $getNumberFinish = DB::table('cuttings')
                    ->where('cuttings.id_share_line', $this->share_line)
                    ->where('cuttings.id_production', $this->production)
                    ->where('cuttings.id_label', $this->label)
                    ->where('cuttings.status_sorting',1)
                    ->where('cuttings.no_bagian', $fetchCuttings->no_bagian)
                    //->where('cuttings.no_urut', $fetchCuttings->no_urut)
                    ->where('cuttings.total_reproses',0)
                    ->whereNotIn('cuttings.status',[2,99])
                    ->pluck('cuttings.no_urut')
                    ->first();
                $getNumberReject = DB::table('cuttings')
                    ->where('cuttings.id_share_line', $this->share_line)
                    ->where('cuttings.id_production', $this->production)
                    ->where('cuttings.id_label', $this->label)
                    ->where('cuttings.status_sorting',0)
                    ->where('cuttings.no_bagian', $fetchCuttings->no_bagian)
                    //->where('cuttings.no_urut', $fetchCuttings->no_urut)
                    ->where('cuttings.total_reproses',0)
                    ->whereNotIn('cuttings.status',[2,99])
                    ->pluck('cuttings.no_urut')
                    ->first();
                $labelCutting = DB::table('cuttings')
                    ->join('label_details', 'label_details.id_label', 'cuttings.id_label')
                    ->where('cuttings.id_share_line', $this->share_line)
                    ->where('cuttings.id_production', $this->production)
                    ->where('cuttings.id_label', $this->label)
                    ->where('label_details.id_label', $this->label)
                    ->where('label_details.no_bagian', $fetchCuttings->no_bagian)
                    ->where('cuttings.no_bagian',$fetchCuttings->no_bagian)
                    //->where('cuttings.no_urut',$fetchCuttings->no_urut)
                    ->pluck('label_details.label_detail')
                    ->first();
                $totalCracking = DB::table('crackings')
                    ->where('crackings.id_production', $this->production)
                    ->where('crackings.id_label', $this->label)
                    ->where('crackings.no_bagian',$fetchCuttings->no_bagian)
                    ->pluck('crackings.berat_netto_cracking')
                    ->first();
                $sackWeight = DB::table('label_details')
                    ->where('label_details.id_label', $this->label)
                    ->pluck('label_details.berat_sak')
                    ->first();
                $getProductFinish = DB::table('cuttings')
                    ->where('cuttings.id_share_line', $this->share_line)
                    ->where('cuttings.id_production', $this->production)
                    ->where('cuttings.id_label', $this->label)
                    ->where('cuttings.status_sorting',1)
                    ->where('cuttings.no_bagian', $fetchCuttings->no_bagian)
                    //->where('cuttings.no_urut', $fetchCuttings->no_urut)
                    ->where('cuttings.total_reproses',0)
                    ->whereNotIn('cuttings.status',[2,99])
                    ->pluck('cuttings.produk_bahan_baku')
                    ->first();
                if($fetchCuttings->status == 1) {
                    $getNettoFinishSorting = DB::table('sortings')
                        ->where('sortings.id_share_line', $this->share_line)
                        ->where('sortings.id_production', $this->production)
                        ->where('sortings.id_label', $this->label)
                        ->where('sortings.status_sorting',1)
                        ->where('sortings.no_bagian', $fetchCuttings->no_bagian)
                        ->where('sortings.no_urut', $getNumberFinish)
                        ->where('sortings.produk_bahan_baku',$getProductFinish)
                        ->whereNot('sortings.status',[2])
                        ->pluck('sortings.berat_netto_sorting')
                        ->sum();
                } else if($fetchCuttings->status == 4) {
                    $getFinishTracing = DB::table('cuttings')
                        ->where('cuttings.id_share_line', $this->share_line)
                        ->where('cuttings.id_production', $this->production)
                        ->where('cuttings.id_label', $this->label)
                        ->where('cuttings.status_sorting',1)
                        ->where('cuttings.no_bagian', $fetchCuttings->no_bagian)
                        ->where('cuttings.no_urut', $getNumberFinish)
                        ->where('cuttings.produk_bahan_baku',$fetchCuttings->finish_tracing)
                        ->whereNot('cuttings.status',[2])
                        ->pluck('cuttings.berat_netto_cutting')
                        ->sum();
                    $getRejectTracing = DB::table('cuttings')
                        ->where('cuttings.id_share_line', $this->share_line)
                        ->where('cuttings.id_production', $this->production)
                        ->where('cuttings.id_label', $this->label)
                        ->where('cuttings.status_sorting',0)
                        ->where('cuttings.no_bagian', $fetchCuttings->no_bagian)
                        ->where('cuttings.no_urut', $getNumberFinish)
                        ->where('cuttings.produk_bahan_baku',$fetchCuttings->reject_tracing)
                        ->whereNot('cuttings.status',[2])
                        ->pluck('cuttings.berat_netto_cutting')
                        ->sum();
                    $getNettoFinishSorting = $getFinishTracing + $getRejectTracing;
                }
                $getNettoFinish = DB::table('cuttings')
                    ->where('cuttings.id_share_line', $this->share_line)
                    ->where('cuttings.id_production', $this->production)
                    ->where('cuttings.id_label', $this->label)
                    ->where('cuttings.status_sorting',1)
                    ->where('cuttings.no_bagian', $fetchCuttings->no_bagian)
                    //->where('cuttings.no_urut', $fetchCuttings->no_urut)
                    ->where('cuttings.produk_bahan_baku',$getProductFinish)
                    ->whereNotIn('cuttings.status',[2,99])
                    ->pluck('cuttings.berat_netto_cutting')
                    ->sum();
                $getProductReject = DB::table('cuttings')
                    ->where('cuttings.id_share_line', $this->share_line)
                    ->where('cuttings.id_production', $this->production)
                    ->where('cuttings.id_label', $this->label)
                    ->where('cuttings.status_sorting',0)
                    ->where('cuttings.no_bagian', $fetchCuttings->no_bagian)
                    //->where('cuttings.no_urut', $fetchCuttings->no_urut)
                    ->where('cuttings.total_reproses',0)
                    ->whereNotIn('cuttings.status',[2,99])
                    ->pluck('cuttings.produk_bahan_baku')
                    ->first();
                $getNettoRejectSorting = DB::table('sortings')
                    ->where('sortings.id_share_line', $this->share_line)
                    ->where('sortings.id_production', $this->production)
                    ->where('sortings.id_label', $this->label)
                    ->where('sortings.status_sorting',0)
                    ->where('sortings.no_bagian', $fetchCuttings->no_bagian)
                    ->where('sortings.no_urut', $getNumberReject)
                    ->where('sortings.produk_bahan_baku',$getProductFinish)
                    ->whereNot('sortings.status',[2])
                    ->pluck('sortings.berat_netto_sorting')
                    ->sum();
                $getNettoReject = DB::table('cuttings')
                    ->where('cuttings.id_share_line', $this->share_line)
                    ->where('cuttings.id_production', $this->production)
                    ->where('cuttings.id_label', $this->label)
                    ->where('cuttings.status_sorting',0)
                    ->where('cuttings.no_bagian', $fetchCuttings->no_bagian)
                    //->where('cuttings.no_urut', $fetchCuttings->no_urut)
                    ->where('cuttings.produk_bahan_baku',$getProductReject)
                    ->whereNotIn('cuttings.status',[2,99])
                    ->pluck('cuttings.berat_netto_cutting')
                    ->sum();
                $shrinkCutting = DB::table('cuttings')
                    ->where('cuttings.id_share_line', $this->share_line)
                    ->where('cuttings.id_production', $this->production)
                    ->where('cuttings.id_label', $this->label)
                    ->where('cuttings.no_bagian',$fetchCuttings->no_bagian)
                    ->pluck('cuttings.susut_cutting')
                    ->first();
            } else {
                //$no_urut = $fetchCuttings->no_urut;
                $labelCutting = DB::table('cuttings')
                    ->join('label_details', 'label_details.id_label', 'cuttings.id_label')
                    ->where('cuttings.id_share_line', $this->share_line)
                    ->where('cuttings.id_production', $this->production)
                    ->where('cuttings.id_label', $this->label)
                    ->where('label_details.id_label', $this->label)
                    ->where('label_details.no_bagian', $fetchCuttings->no_bagian)
                    ->where('cuttings.no_bagian',$fetchCuttings->no_bagian)
                    ->where('cuttings.no_urut',$fetchCuttings->no_urut)
                    ->pluck('label_details.label_detail')
                    ->first();
                $totalCracking = DB::table('crackings')
                    ->where('crackings.id_production', $this->production)
                    ->where('crackings.id_label', $this->label)
                    ->where('crackings.no_bagian',$fetchCuttings->no_bagian)
                    ->pluck('crackings.berat_netto_cracking')
                    ->first();
                $sackWeight = DB::table('label_details')
                    ->where('label_details.id_label', $this->label)
                    ->pluck('label_details.berat_sak')
                    ->first();
                $getProductFinish = DB::table('cuttings')
                    ->where('cuttings.id_share_line', $this->share_line)
                    ->where('cuttings.id_production', $this->production)
                    ->where('cuttings.id_label', $this->label)
                    ->where('cuttings.status_sorting',1)
                    ->where('cuttings.no_bagian', $fetchCuttings->no_bagian)
                    ->where('cuttings.no_urut', $fetchCuttings->no_urut)
                    ->where('cuttings.total_reproses',0)
                    ->whereNotIn('cuttings.status',[2,99])
                    ->pluck('cuttings.produk_bahan_baku')
                    ->first();
                if($fetchCuttings->status == 1) {
                    $getNettoFinishSorting = DB::table('sortings')
                        ->where('sortings.id_share_line', $this->share_line)
                        ->where('sortings.id_production', $this->production)
                        ->where('sortings.id_label', $this->label)
                        ->where('sortings.status_sorting',1)
                        ->where('sortings.no_bagian', $fetchCuttings->no_bagian)
                        ->where('sortings.produk_bahan_baku',$getProductFinish)
                        ->whereNot('sortings.status',[2])
                        ->pluck('sortings.berat_netto_sorting')
                        ->sum();
                } else if($fetchCuttings->status == 4) {
                    $getFinishTracing = DB::table('cuttings')
                        ->where('cuttings.id_share_line', $this->share_line)
                        ->where('cuttings.id_production', $this->production)
                        ->where('cuttings.id_label', $this->label)
                        ->where('cuttings.status_sorting',1)
                        ->where('cuttings.no_bagian', $fetchCuttings->no_bagian)
                        ->where('cuttings.produk_bahan_baku',$fetchCuttings->finish_tracing)
                        ->whereNot('cuttings.status',[2])
                        ->pluck('cuttings.berat_netto_cutting')
                        ->sum();
                    $getRejectTracing = DB::table('cuttings')
                        ->where('cuttings.id_share_line', $this->share_line)
                        ->where('cuttings.id_production', $this->production)
                        ->where('cuttings.id_label', $this->label)
                        ->where('cuttings.status_sorting',0)
                        ->where('cuttings.no_bagian', $fetchCuttings->no_bagian)
                        ->where('cuttings.produk_bahan_baku',$fetchCuttings->reject_tracing)
                        ->whereNot('cuttings.status',[2])
                        ->pluck('cuttings.berat_netto_cutting')
                        ->sum();
                    $getNettoFinishSorting = $getFinishTracing + $getRejectTracing;
                }
                $getNettoFinish = DB::table('cuttings')
                    ->where('cuttings.id_share_line', $this->share_line)
                    ->where('cuttings.id_production', $this->production)
                    ->where('cuttings.id_label', $this->label)
                    ->where('cuttings.status_sorting',1)
                    ->where('cuttings.no_bagian', $fetchCuttings->no_bagian)
                    //->where('cuttings.no_urut', $fetchCuttings->no_urut)
                    ->where('cuttings.produk_bahan_baku',$getProductFinish)
                    ->whereNotIn('cuttings.status',[2,99])
                    ->pluck('cuttings.berat_netto_cutting')
                    ->sum();
                $getProductReject = DB::table('cuttings')
                    ->where('cuttings.id_share_line', $this->share_line)
                    ->where('cuttings.id_production', $this->production)
                    ->where('cuttings.id_label', $this->label)
                    ->where('cuttings.status_sorting',0)
                    ->where('cuttings.no_bagian', $fetchCuttings->no_bagian)
                    ->where('cuttings.no_urut', $fetchCuttings->no_urut)
                    ->where('cuttings.total_reproses',0)
                    ->whereNotIn('cuttings.status',[2,99])
                    ->pluck('cuttings.produk_bahan_baku')
                    ->first();
                $getNettoRejectSorting = DB::table('sortings')
                    ->where('sortings.id_share_line', $this->share_line)
                    ->where('sortings.id_production', $this->production)
                    ->where('sortings.id_label', $this->label)
                    ->where('sortings.status_sorting',0)
                    ->where('sortings.no_bagian', $fetchCuttings->no_bagian)
                    //->where('sortings.no_urut', $fetchCuttings->no_urut)
                    ->where('sortings.produk_bahan_baku',$getProductFinish)
                    ->whereNot('sortings.status',[2])
                    ->pluck('sortings.berat_netto_sorting')
                    ->sum();
                $getNettoReject = DB::table('cuttings')
                    ->where('cuttings.id_share_line', $this->share_line)
                    ->where('cuttings.id_production', $this->production)
                    ->where('cuttings.id_label', $this->label)
                    ->where('cuttings.status_sorting',0)
                    ->where('cuttings.no_bagian', $fetchCuttings->no_bagian)
                    //->where('cuttings.no_urut', $fetchCuttings->no_urut)
                    ->where('cuttings.produk_bahan_baku',$getProductReject)
                    ->whereNotIn('cuttings.status',[2,99])
                    ->pluck('cuttings.berat_netto_cutting')
                    ->sum();
                $shrinkCutting = DB::table('cuttings')
                    ->where('cuttings.id_share_line', $this->share_line)
                    ->where('cuttings.id_production', $this->production)
                    ->where('cuttings.id_label', $this->label)
                    ->where('cuttings.no_bagian',$fetchCuttings->no_bagian)
                    ->pluck('cuttings.susut_cutting')
                    ->first();
            }
            array_push($dataCuttingArray, [
                'number' => $fetchCuttings->no_bagian,
                'label' => $labelCutting,
                'cracking_weight' => $totalCracking,
                'sack_weight' => $sackWeight,
                'product_finish' => $getProductFinish,
                'netto_finish' => $getNettoFinish,
                'netto_finish_sorting' => $getNettoFinishSorting,
                'reprocess_finish' => '',
                'product_reject' => /* $getProductReject,
                'netto_reject' => /* $getNettoReject,
                'netto_reject_sorting' => /* $getNettoRejectSorting,
                'reprocess_reject' => '',
                'shrink' => $shrinkCutting
            ]);
        } */
        $dataCuttingProduct = [];
        $dataCuttingProduct = array_fill_keys(array_keys($dataCuttingProduct), 0);
        $dataCuttingByProduct = [];
        $dataCuttingByProduct = array_fill_keys(array_keys($dataCuttingByProduct), 0);
        $dataInputTotalWeight = DB::table('cuttings')
            ->where('cuttings.id_share_line', $this->share_line)
            ->where('cuttings.id_production', $this->production)
            ->where('cuttings.id_label', $this->label)
            //->where('cuttings.status_sorting',1)
            ->whereNot('cuttings.status',4)
            ->pluck('cuttings.berat_netto_cutting')
            ->sum();
        $sumTotalShrinkCutting = DB::table('cuttings')
            ->where('cuttings.id_share_line', $this->share_line)
            ->where('cuttings.id_production', $this->production)
            ->where('cuttings.id_label', $this->label)
            ->where('cuttings.status_sorting',1)
            ->whereNotIn('cuttings.status',[4,5])
            ->pluck('cuttings.susut_cutting')
            ->sum();
        $sumTotalShrinkRejectCutting = DB::table('cuttings')
            ->where('cuttings.id_share_line', $this->share_line)
            ->where('cuttings.id_production', $this->production)
            ->where('cuttings.id_label', $this->label)
            ->where('cuttings.status_sorting',0)
            ->whereNotIn('cuttings.status',[4,5])
            ->pluck('cuttings.berat_netto_cutting')
            ->sum();
        $sumTotalShrinkDustCutting = DB::table('cuttings')
            ->where('cuttings.id_share_line', $this->share_line)
            ->where('cuttings.id_production', $this->production)
            ->where('cuttings.id_label', $this->label)
            ->whereIn('cuttings.status',[5])
            ->pluck('cuttings.berat_netto_cutting')
            ->sum();
        $sumNettoProduct = DB::table('sortings')
            ->where('sortings.id_share_line', $this->share_line)
            ->where('sortings.id_production', $this->production)
            ->where('sortings.id_label', $this->label)
            //->where('sortings.no_bagian', $row->no_bagian)
            //->where('sortings.no_urut', $row->no_urut)
            ->whereIn('sortings.status', [1])
            ->pluck('sortings.berat_netto_sorting')
            ->sum();
        $finalSumShrink = $sumTotalShrinkCutting - $sumTotalShrinkRejectCutting - $sumTotalShrinkDustCutting;
        $calcPercentsShrink = number_format($finalSumShrink/$sumNettoProduct*100,2);
        $subTotalProductNetto = DB::table('cuttings')
            ->where('cuttings.id_share_line', $this->share_line)
            ->where('cuttings.id_production', $this->production)
            ->where('cuttings.id_label', $this->label)
            ->whereIn('cuttings.status',[1,3,5,99])
            ->pluck('cuttings.berat_netto_cutting')
            ->sum();
        $subTotalProductPercent = number_format($subTotalProductNetto/$sumNettoProduct*100,2);
        $subTotalByProductNetto = DB::table('cuttings')
            ->where('cuttings.id_share_line', $this->share_line)
            ->where('cuttings.id_production', $this->production)
            ->where('cuttings.id_label', $this->label)
            ->whereIn('cuttings.status',[3,6,99])
            ->pluck('cuttings.berat_netto_cutting')
            ->sum();
        $subTotalByProductPercent = number_format($subTotalByProductNetto/$sumNettoProduct*100,2);
        $getDataCuttingProduct = DB::table('cuttings')
            ->where('cuttings.id_share_line', $this->share_line)
            ->where('cuttings.id_production', $this->production)
            ->where('cuttings.id_label', $this->label)
            ->whereIn('cuttings.status',[1,3,4,5])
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
                ->pluck('cuttings.berat_netto_cutting')
                ->sum();
            $finalSumCutting = $sumTotalShrinkCutting - $sumTotalShrinkRejectCutting - $sumTotalShrinkDustCutting;
            $sumNettoProduct = DB::table('sortings')
                ->where('sortings.id_share_line', $this->share_line)
                ->where('sortings.id_production', $this->production)
                ->where('sortings.id_label', $this->label)
                //->where('sortings.no_bagian', $getDataCuttingProduct->no_bagian)
                //->where('sortings.no_urut', $getDataCuttingProduct->no_urut)
                ->whereIn('sortings.status', [1])
                ->pluck('sortings.berat_netto_sorting')
                ->sum();
            $calcForPercent = $sumNettoProduct - $finalSumCutting;
            $calcPercents = number_format($getDataCuttingProduct->berat_netto_cutting/$sumNettoProduct*100,2);
            array_push($dataCuttingProduct, [
                'number' => $getDataCuttingProduct->no_bagian,
                'product' => $getDataCuttingProduct->produk_bahan_baku,
                'target' => '-',
                'netto' => $getDataCuttingProduct->berat_netto_cutting,
                'percent' => $calcPercents,
                'deviation' => '0%',
            ]);
        }
        $getDataCuttingByProduct = DB::table('cuttings')
            ->where('cuttings.id_share_line', $this->share_line)
            ->where('cuttings.id_production', $this->production)
            ->where('cuttings.id_label', $this->label)
            ->whereIn('cuttings.status',[3,6])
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
                ->pluck('cuttings.berat_netto_cutting')
                ->sum();
            $finalSumCutting = $sumTotalShrinkCutting - $sumTotalShrinkRejectCutting - $sumTotalShrinkDustCutting;
            $sumNettoProduct = DB::table('sortings')
                ->where('sortings.id_share_line', $this->share_line)
                ->where('sortings.id_production', $this->production)
                ->where('sortings.id_label', $this->label)
                //->where('sortings.no_bagian', $getDataCuttingByProduct->no_bagian)
                //->where('sortings.no_urut', $getDataCuttingByProduct->no_urut)
                ->whereIn('sortings.status', [1])
                ->pluck('sortings.berat_netto_sorting')
                ->sum();
            $calcForPercent = $sumNettoProduct - $finalSumCutting;
            $calcPercents = number_format($getDataCuttingByProduct->berat_netto_cutting/$sumNettoProduct*100,2);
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
            'finalSumShrink' => $finalSumShrink,
            'calcPercentsShrink' => $calcPercentsShrink,
            'subTotalProductNetto' => $subTotalProductNetto,
            'subTotalProductPercent' => $subTotalProductPercent,
            'subTotalByProductNetto' => $subTotalByProductNetto,
            'subTotalByProductPercent' => $subTotalByProductPercent,
            /* 'dataCuttingProduct' => $dataCuttingProduct,
            'dataCuttingDustProduct' => $dataCuttingDustProduct,
            'dataCuttingTracingProduct' => $dataCuttingTracingProduct,
            'dataCuttingRejectProduct' => $dataCuttingRejectProduct, */
            'dataCuttingProduct' => $dataCuttingProduct,
            'dataCuttingByProduct' => $dataCuttingByProduct,
            'getLabels' => $getLabels,
            'dataShareLine' => $dataShareLine,
            'usersForLine' => $usersForLine,
            'pluckLastSorting' => $pluckLastSorting,
            'pluckLastCutting' => $pluckLastCutting
        ])
        ->with('dataCuttingProduct', json_encode($dataCuttingProduct, true))
        ->with('dataCuttingByProduct', json_encode($dataCuttingByProduct, true))
        ;
        // return view('report.cutting-global');
    }
}
