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
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use Maatwebsite\Excel\Concerns\WithStyles;


class SortirReportsGlobal implements FromView, WithStyles
{
    use Exportable;

    // public function label(int $idl)
    // {
    //     $this->idl = $idl;
    //     return $this;
    // }


    public function styles(Worksheet $sheet)
    {
        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize('18');
        $sheet->getStyle('A3')->getFont()->setBold(true)->setSize('12');
        $sheet->getStyle('A4')->getFont()->setBold(true)->setSize('12');
        $sheet->getStyle('A5')->getFont()->setBold(true)->setSize('12');
        $sheet->getStyle('A6')->getFont()->setBold(true)->setSize('12');
        $sheet->getStyle('A7')->getFont()->setBold(true)->setSize('12');
        $sheet->getStyle('A8')->getFont()->setBold(true)->setSize('12');
        $sheet->getStyle('D3')->getFont()->setBold(true)->setSize('12');
        $sheet->getStyle(
        'E3')->getFont()->setBold(true)->setSize('12');
        $sheet->getStyle(
            'F3'
        )->getFont()->setBold(true)->setSize('12');
        $sheet->getStyle('E7')->getFont()->setBold(true)->setSize('12');
        // Column Table
        $sheet->getStyle('A13')->getFont()->setBold(true)->setSize('12');
        $sheet->getStyle('B13')->getFont()->setBold(true)->setSize('12');
        $sheet->getStyle('C13')->getFont()->setBold(true)->setSize('12');
        $sheet->getStyle('D13')->getFont()->setBold(true)->setSize('12');
        $sheet->getStyle('E13')->getFont()->setBold(true)->setSize('12');
        $sheet->getStyle('E14')->getFont()->setBold(true)->setSize('12');
        $sheet->getStyle('F13')->getFont()->setBold(true)->setSize('12');
        $sheet->getStyle('F14')->getFont()->setBold(true)->setSize('12');
        $sheet->getStyle('G13')->getFont()->setBold(true)->setSize('12');
        $sheet->getStyle('G14')->getFont()->setBold(true)->setSize('12');
        $sheet->getStyle('H13')->getFont()->setBold(true)->setSize('12');
        $sheet->getStyle('H14')->getFont()->setBold(true)->setSize('12');
        $sheet->getStyle('I13')->getFont()->setBold(true)->setSize('12');

        foreach (range('A', 'I') as $column) {
            $sheet->getColumnDimension($column)->setAutoSize(true);
        }
        $sheet->setTitle('Global - Sortir');
        $sheet->getStyle('D3')->applyFromArray([
            'borders' => [
                'outline' => [
                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                    'color' => ['argb' => '000000'],
                ],
            ]
        ]);
        $sheet->getStyle('E3:F3')->applyFromArray([
            'borders' => [
                'outline' => [
                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                    'color' => ['argb' => '000000'],
                ],
            ]
        ]);
        $sheet->getStyle('E14')->applyFromArray([
            'borders' => [
                'outline' => [
                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                    'color' => ['argb' => '000000'],
                ],
            ]
        ]);
        $sheet->getStyle('G3:H3')->applyFromArray([
            'borders' => [
                'outline' => [
                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                    'color' => ['argb' => '000000'],
                ],
            ]
        ]);
        $sheet->getStyle('F14')->applyFromArray([
            'borders' => [
                'outline' => [
                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                    'color' => ['argb' => '000000'],
                ],
            ]
        ]);
        $sheet->getStyle('G14')->applyFromArray([
            'borders' => [
                'outline' => [
                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                    'color' => ['argb' => '000000'],
                ],
            ]
        ]);
        $sheet->getStyle('H14')->applyFromArray([
            'borders' => [
                'outline' => [
                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                    'color' => ['argb' => '000000'],
                ],
            ]
        ]);
        $sheet->getStyle('D4:D11')->applyFromArray([
            'borders' => [
                'outline' => [
                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                    'color' => ['argb' => '000000'],
                ],
            ]
        ]);
        $sheet->getStyle('E4:F11')->applyFromArray([
            'borders' => [
                'outline' => [
                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                    'color' => ['argb' => '000000'],
                ],
            ]
        ]);
        $sheet->getStyle('G4:H11')->applyFromArray([
            'borders' => [
                'outline' => [
                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                    'color' => ['argb' => '000000'],
                ],
            ]
        ]);
        

        // Border Column Table
        $sheet->getStyle('A13:A14')->applyFromArray([
            'borders' => [
                'outline' => [
                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                    'color' => ['argb' => '000000'],
                ],
            ]
        ]);
        $sheet->getStyle('B13:B14')->applyFromArray([
            'borders' => [
                'outline' => [
                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                    'color' => ['argb' => '000000'],
                ],
            ]
        ]);
        $sheet->getStyle('C13:C14')->applyFromArray([
            'borders' => [
                'outline' => [
                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                    'color' => ['argb' => '000000'],
                ],
            ]
        ]);
        $sheet->getStyle('D13:D14')->applyFromArray([
            'borders' => [
                'outline' => [
                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                    'color' => ['argb' => '000000'],
                ],
            ]
        ]);
        $sheet->getStyle('E13:F13')->applyFromArray([
            'borders' => [
                'outline' => [
                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                    'color' => ['argb' => '000000'],
                ],
            ]
        ]);
        $sheet->getStyle('G13:H13')->applyFromArray([
            'borders' => [
                'outline' => [
                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                    'color' => ['argb' => '000000'],
                ],
            ]
        ]);
        $sheet->getStyle('I13:I14')->applyFromArray([
            'borders' => [
                'outline' => [
                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                    'color' => ['argb' => '000000'],
                ],
            ]
        ]);
        
        return $sheet;
    }

    public function view(): View
    {
        // $pluckLabelTransfer = DB::table('productions')->where('productions.id',$this->idl)->pluck('productions.id_label')->first();
        // $pluckRawMaterialTransfer = DB::table('labels')->where('labels.id',$pluckLabelTransfer)->pluck('labels.id_bahan_baku')->first();
        // $dataGlobal = DB::table('productions')
        //     ->join('users as users1', 'users1.id', 'productions.created_by')
        //     ->join('labels', 'labels.id', 'productions.id_label')
        //     ->join('suppliers', 'suppliers.id', 'labels.id_supplier')
        //     ->join('raw_materials', 'raw_materials.id', 'labels.id_bahan_baku')
        //     ->select(
        //         'productions.*',
        //         'labels.label',
        //         'raw_materials.kode_bahan_baku',
        //         'raw_materials.nama_bahan_baku',
        //         'suppliers.nama_supplier',
        //         'suppliers.kode_supplier',
        //         'users1.name as created_by'
        //     )
        //     ->where('production_details.id_production', $this->idl)
        //     ->where('production_details.id_label', $pluckLabelTransfer)
        //     ->where('productions.id', $this->idl)
        //     ->where('label_details.id_label', $pluckLabelTransfer)
        //     ->where('labels.id',$pluckLabelTransfer)
        //     ->where('labels.id_bahan_baku',$pluckRawMaterialTransfer)
        //     ->where('raw_materials.id',$pluckRawMaterialTransfer)
        //     ->get();
        return view('report.sortir-global');
    }
}
