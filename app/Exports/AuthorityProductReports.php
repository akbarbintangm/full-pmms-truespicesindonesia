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

class AuthorityProductReports implements FromView, WithStyles, WithDrawings
{
    use Exportable;

    public function id(int $id)
    {
        $this->id = $id;
        return $this;
    }

    public function styles(Worksheet $sheet)
    {
        $sheet->getColumnDimension('A')->setWidth(13);
        $sheet->getColumnDimension('E')->setWidth(13);
        $sheet->getColumnDimension('I')->setWidth(13);

        $sheet->getColumnDimension('D')->setWidth(1);
        $sheet->getColumnDimension('H')->setWidth(1);

        // Table TTD
        foreach (range('B', 'C') as $column) {
            $sheet->getColumnDimension($column)->setAutoSize(true);
        }
        foreach (range('F', 'G') as $column) {
            $sheet->getColumnDimension($column)->setAutoSize(true);
        }
        foreach (range('J', 'K') as $column) {
            $sheet->getColumnDimension($column)->setAutoSize(true);
        }
        // set judul sheet
        $dataAuthorityProduct = DB::table('authority_products')
            ->select('authority_products.*')
            ->where('authority_products.id', $this->id)
            ->first();
        $sheet->setTitle('OKKPD (' . date('d-m-Y', strtotime($dataAuthorityProduct->date_authority_product)) . ')');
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

    public function drawings()
    {
        $drawing = new Drawing();
        $drawing->setName('Logo');
        $drawing->setDescription('TrueSpices Indonesia');
        $drawing->setPath(public_path('lib/images/logo-a.png'));
        $drawing->setHeight(70);
        $drawing->setCoordinates('A1');
        $drawing->setOffsetX(0.7);
        $drawing->setOffsetY(0.6);

        return $drawing;
    }

    public function view(): View
    {
        return view('report.authority-product-report');
    }
}
