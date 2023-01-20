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

class MetalDetectorReports implements FromView, WithStyles
{
    use Exportable;

    // public function md(int $wip)
    // {
    //     $this->wip = $wip;
    //     return $this;
    // }

    // public function date(string $date)
    // {
    //     $this->date = $date;
    //     return $this;
    // }

    public function styles(Worksheet $sheet)
    {
        // $fetchCodePallet = DB::table('pallet_productions')->where('id', $this->wip)->pluck('pallet_code')->first();
        // $replaceCodePallet = str_replace('/', '-', $fetchCodePallet);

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
            ->getStyle('A9')
            ->getFont()
            ->setBold(true)
            ->setSize('12');
        $sheet
            ->getStyle('A12')
            ->getFont()
            ->setBold(true)
            ->setSize('12');
        $sheet
            ->getStyle('B12')
            ->getFont()
            ->setBold(true)
            ->setSize('12');
        $sheet
            ->getStyle('C12')
            ->getFont()
            ->setBold(true)
            ->setSize('12');
        $sheet
            ->getStyle('D12')
            ->getFont()
            ->setBold(true)
            ->setSize('12');
        // Column Table
        $sheet
            ->getStyle('E12')
            ->getFont()
            ->setBold(true)
            ->setSize('12');
        // Table TTD
        foreach (range('A', 'J') as $column) {
            $sheet->getColumnDimension($column)->setAutoSize(true);
        }
        // $sheet->setTitle('WIP '. $replaceCodePallet . ' | ' . date('d M Y', strtotime($this->date)));
        $sheet->getStyle('A12:E12')->applyFromArray([
            'borders' => [
                'allBorders' => [
                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                    'color' => ['argb' => '000000'],
                ],
            ],
        ]);
        return $sheet;
    }

    // public function drawings()
    // {
    //     $drawing = new Drawing();
    //     $drawing->setName('Logo');
    //     $drawing->setDescription('TrueSpices Indonesia');
    //     $drawing->setPath(public_path('lib/images/favicon.png'));
    //     $drawing->setHeight(90);
    //     $drawing->setCoordinates('A1');

    //     return $drawing;
    // }

    public function view(): View
    {
        return view('report.md-report');
    }
}
