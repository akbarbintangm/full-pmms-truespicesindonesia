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

class HomeStockOpnameReports implements FromView, WithStyles, WithDrawings
{
    use Exportable;

    public function date(string $date)
    {
        $this->date = $date;
        return $this;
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

    public function styles(Worksheet $sheet)
    {
        $sheet->getColumnDimension('A')->setAutoSize(true);
        foreach (range('B', 'N') as $column) {
            $sheet->getColumnDimension($column)->setWidth(12);
        }
        $sheet
            ->fromArray([], null, 'B6', false, false)
            ->getStyle('B6')
            ->getAlignment()
            ->setWrapText(true);
        $sheet
            ->fromArray([], null, 'C6', false, false)
            ->getStyle('C6')
            ->getAlignment()
            ->setWrapText(true);
        $sheet
            ->fromArray([], null, 'K6', false, false)
            ->getStyle('K6')
            ->getAlignment()
            ->setWrapText(true);
        $sheet
            ->fromArray([], null, 'N6', false, false)
            ->getStyle('N6')
            ->getAlignment()
            ->setWrapText(true);
        $sheet
            ->fromArray([], null, 'B11', false, false)
            ->getStyle('B11')
            ->getAlignment()
            ->setWrapText(true);
        $sheet
            ->fromArray([], null, 'C11', false, false)
            ->getStyle('C11')
            ->getAlignment()
            ->setWrapText(true);
        $sheet
            ->fromArray([], null, 'K11', false, false)
            ->getStyle('K11')
            ->getAlignment()
            ->setWrapText(true);
        $sheet
            ->fromArray([], null, 'N11', false, false)
            ->getStyle('N11')
            ->getAlignment()
            ->setWrapText(true);
        $sheet
            ->fromArray([], null, 'D7', false, false)
            ->getStyle('D7')
            ->getAlignment()
            ->setWrapText(true);
        $sheet
            ->fromArray([], null, 'E7', false, false)
            ->getStyle('E7')
            ->getAlignment()
            ->setWrapText(true);
        $sheet
            ->fromArray([], null, 'F7', false, false)
            ->getStyle('F7')
            ->getAlignment()
            ->setWrapText(true);
        $sheet
            ->fromArray([], null, 'D12', false, false)
            ->getStyle('D12')
            ->getAlignment()
            ->setWrapText(true);
        $sheet
            ->fromArray([], null, 'E12', false, false)
            ->getStyle('E12')
            ->getAlignment()
            ->setWrapText(true);
        $sheet
            ->fromArray([], null, 'F12', false, false)
            ->getStyle('F12')
            ->getAlignment()
            ->setWrapText(true);
        $sheet->setTitle('DAILY SO (' . date('d-m-Y', strtotime($this->date)) . ')');
        return $sheet;
    }

    public function view(): View
    {
        return view('report.home-stock-opname');
    }
}
