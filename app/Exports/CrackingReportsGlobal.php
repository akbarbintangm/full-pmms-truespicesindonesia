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


class CrackingReportsGlobal implements FromView, WithStyles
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
        $sheet->getStyle('A2')->getFont()->setBold(false)->setSize('14');
        $sheet->getStyle('A4')->getFont()->setBold(true)->setSize('14');
        $sheet->getStyle('A6')->getFont()->setBold(true)->setSize('14');
        $sheet->getStyle('C6')->getFont()->setBold(true)->setSize('14');
        // Column Table
        $sheet->getStyle('A7')->getFont()->setBold(true)->setSize('12');
        $sheet->getStyle('B7')->getFont()->setBold(true)->setSize('12');
        $sheet->getStyle('C7')->getFont()->setBold(true)->setSize('12');
        $sheet->getStyle('D7')->getFont()->setBold(true)->setSize('12');
        $sheet->getStyle('E7')->getFont()->setBold(true)->setSize('12');
        $sheet->getStyle('F7')->getFont()->setBold(true)->setSize('12');
        $sheet->getStyle('G7')->getFont()->setBold(true)->setSize('12');
        foreach (range('A', 'G') as $column) {
            $sheet->getColumnDimension($column)->setAutoSize(true);
        }
        $sheet->setTitle('Global - Incoming');
        $sheet->getStyle('A7:G7')->applyFromArray([
            'borders' => [
                'outline' => [
                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                    'color' => ['argb' => '000000'],
                ],
            ]
        ]);
        $sheet->getStyle('A6:B6')->applyFromArray([
            'borders' => [
                'outline' => [
                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                    'color' => ['argb' => '000000'],
                ],
            ]
        ]);
        $sheet->getStyle('C6:D6')->applyFromArray([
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
        return view('report.cracking-global');
    }
}
