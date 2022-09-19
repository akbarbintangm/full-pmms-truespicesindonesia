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


class IncomingReportsGlobal implements FromView, WithStyles
{
    use Exportable;

    public function label(int $idl)
    {
        $this->idl = $idl;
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
        $pluckDataSack = DB::table('label_details')->where('id_label',$this->idl)->pluck('berat_sak')->first();
        $pluckDateLabel = DB::table('labels')->where('labels.id',$this->idl)->pluck('created_at')->first();
        $dataGlobal = DB::table('label_details')
            ->join('labels','labels.id','label_details.id_label')
            ->join('raw_materials','raw_materials.id','labels.id_bahan_baku')
            ->select(
                'label_details.*',
                'raw_materials.nama_bahan_baku',
            )->where('labels.id',$this->idl)
            //->whereBetween('label_details.created_at', [$this->start_date, $this->end_date])
            ->get();
        return view('report.incoming-global', [
            'dataGlobal' => $dataGlobal,
            'pluckDataSack' => $pluckDataSack,
            'pluckDateLabel' => $pluckDateLabel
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

        $sheet->getStyle(
            'A6'
        )->getFont()->setBold(true)->setSize('12');
        $sheet->getStyle(
            'B6'
        )->getFont()->setBold(true)->setSize('12');


        // Column Table
        $sheet->getStyle('A7')->getFont()->setBold(true)->setSize('12');
        $sheet->getStyle('B7')->getFont()->setBold(true)->setSize('12');
        $sheet->getStyle('C7')->getFont()->setBold(true)->setSize('12');
        $sheet->getStyle(
            'D7'
        )->getFont()->setBold(true)->setSize('12');
        $sheet->getStyle('E7')->getFont()->setBold(true)->setSize('12');
        $sheet->getStyle('F7')->getFont()->setBold(true)->setSize('12');


        foreach (range('A', 'F') as $column) {
            $sheet->getColumnDimension($column)->setAutoSize(true);
        }

        $sheet->setTitle('Global - Incoming');

        $sheet->getStyle('A7:F7')->applyFromArray([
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


        return $sheet;
    }
}
