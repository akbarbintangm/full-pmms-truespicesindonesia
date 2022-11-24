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

class IncomingReportsSummary implements FromView, WithStyles
{
    use Exportable;

    public function label(int $idl)
    {
        $this->idl = $idl;
        return $this;
    }

    public function firstDate($firstDate)
    {
        $this->firstDate = $firstDate;
        return $this;
    }

    public function lastDate($lastDate)
    {
        $this->lastDate = $lastDate;
        return $this;
    }

    public function truckNumber(string $truckNumber)
    {
        $this->truck_number = $truckNumber;
        return $this;
    }

    public function container(string $container)
    {
        $this->container = $container;
        return $this;
    }

    public function estimation($estimation)
    {
        $this->estimation = $estimation;
        return $this;
    }

    public function styles(Worksheet $sheet)
    {
        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize('18');
        $sheet->getStyle('A2')->getFont()->setBold(false)->setSize('14');
        $sheet->getStyle('A4')->getFont()->setBold(true)->setSize('14');
        $sheet->getStyle('A5')->getFont()->setBold(false)->setSize('12');
        $sheet->getStyle('A6')->getFont()->setBold(true)->setSize('12');
        $sheet->getStyle('A7')->getFont()->setBold(true)->setSize('12');
        $sheet->getStyle('A8')->getFont()->setBold(true)->setSize('12');
        $sheet->getStyle('A9')->getFont()->setBold(true)->setSize('12');
        $sheet->getStyle('A10')->getFont()->setBold(true)->setSize('12');
        $sheet->getStyle('A11')->getFont()->setBold(true)->setSize('12');
        $sheet->getStyle('A12')->getFont()->setBold(true)->setSize('12');
        $sheet->getStyle('A13')->getFont()->setBold(true)->setSize('12');
        // Column Table
        $sheet->getStyle('A15')->getFont()->setBold(true)->setSize('12');
        $sheet->getStyle('B15')->getFont()->setBold(true)->setSize('12');
        $sheet->getStyle('C15')->getFont()->setBold(true)->setSize('12');
        $sheet->getStyle('D15')->getFont()->setBold(true)->setSize('12');
        $sheet->getStyle('E15')->getFont()->setBold(true)->setSize('12');
        // Table TTD
        $sheet->getStyle('A22')->getFont()->setBold(true)->setSize('12');
        $sheet->getStyle('B22')->getFont()->setBold(true)->setSize('12');
        $sheet->getStyle('C22')->getFont()->setBold(true)->setSize('12');
        $sheet->getStyle('D22')->getFont()->setBold(true)->setSize('12');
        $sheet->getStyle('E22')->getFont()->setBold(true)->setSize('12');
        foreach (range('A', 'E') as $column) {
            $sheet->getColumnDimension($column)->setAutoSize(true);
        }
        $sheet->setTitle('Summary - Incoming');
        $sheet->getStyle('A15:E15')->applyFromArray([
            'borders' => [
                'allBorders' => [
                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                    'color' => ['argb' => '000000'],
                ],
            ]
        ]);
        $sheet->getStyle('A16:E16')->applyFromArray([
            'borders' => [
                'allBorders' => [
                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                    'color' => ['argb' => '000000'],
                ],
            ]
        ]);
        return $sheet;
    }

    // public function drawings()
    // {
    //     $drawing = new Drawing();
    //     $drawing->setName('Logo');
    //     $drawing->setDescription('TrueSpices Indonesia');
    //     $drawing->setPath(public_path('/lib/images/logo-full.png'));
    //     $drawing->setHeight(90);
    //     $drawing->setCoordinates('A1');

    //     return $drawing;
    // }

    public function view(): View
    {
        $dataSummary = DB::table('labels')
            ->join('raw_materials', 'raw_materials.id', 'labels.id_bahan_baku')
            ->join('suppliers', 'suppliers.id', 'labels.id_supplier')
            ->select(
                'labels.*',
                'raw_materials.nama_bahan_baku',
                'suppliers.nama_supplier'
            )
            ->where('labels.id', $this->idl)
            ->first();
        $sumSackTotal = DB::table('label_details')->select('label_details.berat_sak')->whereBetween('label_details.created_at', [$this->firstDate, $this->lastDate])->where('id_label', $this->idl)->pluck('label_details.berat_sak')->count();
        $sumBrutoTotal = DB::table('label_details')->select('label_details.berat_bruto')->whereBetween('label_details.created_at', [$this->firstDate, $this->lastDate])->where('id_label', $this->idl)->pluck('label_details.berat_bruto')->sum();
        $pluckDataSack = DB::table('label_details')->select('label_details.berat_sak')->whereBetween('label_details.created_at', [$this->firstDate, $this->lastDate])->where('id_label', $this->idl)->pluck('label_details.berat_sak')->first();
        $sumNettoTotal = DB::table('label_details')->select('label_details.berat_netto')->whereBetween('label_details.created_at', [$this->firstDate, $this->lastDate])->where('id_label', $this->idl)->pluck('label_details.berat_netto')->sum();
        $deviationTotal = $this->estimation - $sumNettoTotal;
        return view('report.incoming-summary', [
            'dataSummary' => $dataSummary,
            'sumSackTotal' => number_format($sumSackTotal,2),
            'sumBrutoTotal' => number_format($sumBrutoTotal,2),
            'pluckDataSack' => $pluckDataSack,
            'sumNettoTotal' => number_format($sumNettoTotal,2),
            'deviationTotal' => number_format($deviationTotal,2),
            'truckNumber' => $this->truck_number,
            'container' => $this->container,
            'estimation' => number_format($this->estimation,2),
        ]);
    }
}
