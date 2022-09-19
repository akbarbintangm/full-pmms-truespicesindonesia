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


class TransferReportsGlobal implements FromView, WithStyles
{
    use Exportable;

    public function label(int $idl)
    {
        $this->idl = $idl;
        return $this;
    }
    public function label_id(int $id_label)
    {
        $this->id_label = $id_label;
        return $this;
    }

    public function startDate(string $startDate)
    {
        $this->start_date = $startDate;
        return $this;
    }

    public function endDate(string $endDate)
    {
        $this->end_date = $endDate;
        return $this;
    }

    public function view(): View
    {
        $dataGlobal =
            DB::table('productions')
            ->join('users as users1', 'users1.id', 'productions.created_by')
            ->join('production_details', 'production_details.id_production', 'productions.id')
            ->join('labels', 'labels.id', 'productions.id_label')
            ->join('label_details', 'label_details.id_label', 'production_details.id_label')
            ->join('suppliers', 'suppliers.id', 'labels.id_supplier')
            ->join('raw_materials', 'raw_materials.id', 'labels.id_bahan_baku')
            ->select(
                'productions.*',
                'production_details.no_bagian',
                'production_details.berat_netto_tf',
                'production_details.berat_sak_tf',
                'production_details.berat_bruto_tf',
                'production_details.berat_bersih',
                'label_details.label_detail',
                'raw_materials.kode_bahan_baku',
                'raw_materials.nama_bahan_baku',
                'suppliers.nama_supplier',
                'suppliers.kode_supplier',
                'users1.name as created_by'
            )
            ->where('productions.id', $this->idl)
            // ->where('productions.id_l', $this->idl)
            ->get();
        return view('report.transfer-global', [
            'dataGlobal' => $dataGlobal,
        ]);
    }

    public function styles(Worksheet $sheet)
    {


        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize('18');
        $sheet->getStyle(
            'A2'
        )->getFont()->setBold(false)->setSize('14');
        $sheet->getStyle(
            'A4'
        )->getFont()->setBold(true)->setSize('14');


        // Column Table
        $sheet->getStyle('A6')->getFont()->setBold(true)->setSize('12');
        $sheet->getStyle('B6')->getFont()->setBold(true)->setSize('12');
        $sheet->getStyle('C6')->getFont()->setBold(true)->setSize('12');
        $sheet->getStyle(
            'D6'
        )->getFont()->setBold(true)->setSize('12');
        $sheet->getStyle('E6')->getFont()->setBold(true)->setSize('12');
        $sheet->getStyle('F6')->getFont()->setBold(true)->setSize('12');
        $sheet->getStyle(
            'G6'
        )->getFont()->setBold(true)->setSize('12');
        $sheet->getStyle('H6')->getFont()->setBold(true)->setSize('12');


        foreach (range('A', 'H') as $column) {
            $sheet->getColumnDimension($column)->setAutoSize(true);
        }

        $sheet->setTitle('Global - Incoming');

        $sheet->getStyle('A6:H6')->applyFromArray([
            'borders' => [
                'outline' => [
                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                    'color' => ['argb' => '000000'],
                ],
            ]
        ]);


        return $sheet;
    }
}
