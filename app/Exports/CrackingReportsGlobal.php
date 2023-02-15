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

class CrackingReportsGlobal implements FromView, WithStyles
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

    public function styles(Worksheet $sheet)
    {
        $pluckLabelTransfer = DB::table('labels')
            ->where('id', $this->label)
            ->pluck('label')
            ->first();
        $sheet
            ->getStyle('A1')
            ->getFont()
            ->setBold(true)
            ->setSize('18');
        $sheet
            ->getStyle('A2')
            ->getFont()
            ->setBold(false)
            ->setSize('14');
        $sheet
            ->getStyle('A4')
            ->getFont()
            ->setBold(true)
            ->setSize('14');
        $sheet
            ->getStyle('A6')
            ->getFont()
            ->setBold(true)
            ->setSize('14');
        $sheet
            ->getStyle('C6')
            ->getFont()
            ->setBold(true)
            ->setSize('14');
        $sheet
            ->getStyle('E6')
            ->getFont()
            ->setBold(true)
            ->setSize('14');
        $sheet
            ->getStyle('A7')
            ->getFont()
            ->setBold(true)
            ->setSize('12');
        $sheet
            ->getStyle('B7')
            ->getFont()
            ->setBold(true)
            ->setSize('12');
        $sheet
            ->getStyle('C7')
            ->getFont()
            ->setBold(true)
            ->setSize('12');
        $sheet
            ->getStyle('D7')
            ->getFont()
            ->setBold(true)
            ->setSize('12');
        $sheet
            ->getStyle('E7')
            ->getFont()
            ->setBold(true)
            ->setSize('12');
        $sheet
            ->getStyle('F7')
            ->getFont()
            ->setBold(true)
            ->setSize('12');
        $sheet
            ->getStyle('G7')
            ->getFont()
            ->setBold(true)
            ->setSize('12');
        foreach (range('A', 'G') as $column) {
            $sheet->getColumnDimension($column)->setAutoSize(true);
        }
        $sheet->setTitle('Cracking | ' . $pluckLabelTransfer);
        $sheet->getStyle('A7:G7')->applyFromArray([
            'borders' => [
                'allBorders' => [
                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                    'color' => ['argb' => '000000'],
                ],
            ],
        ]);
        $sheet->getStyle('A6:B6')->applyFromArray([
            'borders' => [
                'allBorders' => [
                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                    'color' => ['argb' => '000000'],
                ],
            ],
        ]);
        $sheet->getStyle('C6:D6')->applyFromArray([
            'borders' => [
                'allBorders' => [
                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                    'color' => ['argb' => '000000'],
                ],
            ],
        ]);
        return $sheet;
    }

    public function view(): View
    {
        $firstHour = DB::table('productions')
            ->where('productions.id', $this->production)
            ->where('productions.id_label', $this->label)
            ->pluck('productions.created_at')
            ->first();
        $lastHour = DB::table('crackings')
            ->where('crackings.id_production', $this->production)
            ->where('crackings.id_label', $this->label)
            ->latest('crackings.id')
            ->pluck('crackings.created_at')
            ->first();
        $pluckLabelTransfer = DB::table('labels')
            ->where('id', $this->label)
            ->pluck('label')
            ->first();
        $shift = DB::table('productions')
            ->where('productions.id', $this->production)
            ->where('productions.id_label', $this->label)
            ->pluck('productions.shift')
            ->first();
        $sumSusutTotal = DB::table('crackings')
            ->select('crackings.susut_cracking')
            ->where('crackings.id_production', $this->production)
            ->where('crackings.id_label', $this->label)
            ->pluck('crackings.susut_cracking')
            ->sum();
        $sumNettoTotal = DB::table('crackings')
            ->select('crackings.berat_netto_cracking')
            ->where('crackings.id_production', $this->production)
            ->where('crackings.id_label', $this->label)
            ->pluck('crackings.berat_netto_cracking')
            ->sum();
        $dataGlobal = DB::table('crackings')
            ->select('crackings.*')
            ->where('crackings.id_production', $this->production)
            ->where('crackings.id_label', $this->label)
            ->get();
        return view('report.cracking-global', [
            'pluckLabelTransfer' => $pluckLabelTransfer,
            'dataGlobal' => $dataGlobal,
            'firstHour' => $firstHour,
            'lastHour' => $lastHour,
            'shift' => $shift,
            'sumSusutTotal' => number_format($sumSusutTotal, 2),
            'sumNettoTotal' => number_format($sumNettoTotal, 2),
        ]);
    }
}
