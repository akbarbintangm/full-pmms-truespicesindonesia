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
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class TransferReportsSummary implements FromView, WithStyles
{
    use Exportable;

    public function label(int $idl)
    {
        $this->idl = $idl;
        return $this;
    }

    public function date(string $date)
    {
        $this->date = $date;
        return $this;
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
            'A5'
        )->getFont()->setBold(false)->setSize('12');
        $sheet->getStyle(
            'A6'
        )->getFont()->setBold(true)->setSize('12');
        $sheet->getStyle(
            'A7'
        )->getFont()->setBold(true)->setSize('12');
        $sheet->getStyle(
            'A8'
        )->getFont()->setBold(true)->setSize('12');
        $sheet->getStyle(
            'A9'
        )->getFont()->setBold(true)->setSize('12');
        $sheet->getStyle(
            'A10'
        )->getFont()->setBold(true)->setSize('12');
        $sheet->getStyle(
            'A11'
        )->getFont()->setBold(true)->setSize('12');
        $sheet->getStyle('A12')->getFont()->setBold(true)->setSize('12');
        $sheet->getStyle('A13')->getFont()->setBold(true)->setSize('12');

        // Column Table
        $sheet->getStyle('A15')->getFont()->setBold(true)->setSize('12');
        $sheet->getStyle('B15')->getFont()->setBold(true)->setSize('12');
        $sheet->getStyle('C15')->getFont()->setBold(true)->setSize('12');
        $sheet->getStyle(
            'D15'
        )->getFont()->setBold(true)->setSize('12');
        $sheet->getStyle('E15')->getFont()->setBold(true)->setSize('12');

        // Table TTD
        $sheet->getStyle('A22')->getFont()->setBold(true)->setSize('12');
        $sheet->getStyle('B22')->getFont()->setBold(true)->setSize('12');
        $sheet->getStyle('C22')->getFont()->setBold(true)->setSize('12');
        $sheet->getStyle(
            'D22'
        )->getFont()->setBold(true)->setSize('12');
        $sheet->getStyle('E22')->getFont()->setBold(true)->setSize('12');

        foreach (range('A', 'E') as $column) {
            $sheet->getColumnDimension($column)->setAutoSize(true);
        }

        $sheet->setTitle('Summary - Incoming | ' . date('d-m-Y'));

        $sheet->getStyle('A15:E15')->applyFromArray([
            'borders' => [
                'outline' => [
                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                    'color' => ['argb' => '000000'],
                ],
            ]
        ]);
        $sheet->getStyle('A16:E16')->applyFromArray([
            'borders' => [
                'outline' => [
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
        $dataTransfer = DB::table('productions')
            ->join('users as users1', 'users1.id', 'productions.created_by')
            ->join('production_details', 'production_details.id_production', 'productions.id')
            ->join(
                'labels',
                'labels.id',
                'productions.id_label'
            )
            ->join('label_details', 'label_details.id_label', 'production_details.id_label')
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
                'users1.name as created_by'
            )
            ->where('productions.id', $this->idl)
            // ->where('productions.id_l', $this->idl)
            ->first();
        $sumSackTotal = DB::table('production_details')->select('production_details.berat_sak_tf')->where('id_label', $this->idl)->pluck('production_details.berat_sak_tf')->count();
        $sumNettoTotal = DB::table('production_details')->select('production_details.berat_netto_tf')->where('id_label', $this->idl)->pluck('production_details.berat_netto_tf')->sum();
        $sumBersihTotal = DB::table('production_details')->select(
            'production_details.berat_bersih'
        )->where('id_label', $this->idl)->pluck('production_details.berat_bersih')->sum();
        $sumSusutTotal = DB::table('production_details')->select('production_details.susut')->where('id_label', $this->idl)->pluck('production_details.susut')->sum();
        $pluckDataLabel = DB::table('labels')->select('labels.label')->where('id', $this->idl)->pluck(
            'labels.label'
        )->first();
        $pluckDataProductName = DB::table('raw_materials')->select('raw_materials.nama_bahan_baku')->where('id', $this->idl)->pluck('raw_materials.nama_bahan_baku')->first();
        return view('report.transfer-summary', [
            'dataTransfer' => $dataTransfer,
            'sumSackTotal' => $sumSackTotal,
            'sumBersihTotal' => $sumBersihTotal,
            'sumSusutTotal' =>
            $sumSusutTotal,
            'sumNettoTotal' => $sumNettoTotal,
            'pluckDataLabel' => $pluckDataLabel,
            'pluckDataProductName' => $pluckDataProductName
        ]);
    }
}
