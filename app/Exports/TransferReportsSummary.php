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

class TransferReportsSummary implements FromView, WithStyles
{
    use Exportable;

    public function label($idl)
    {
        $this->idl = $idl;
        return $this;
    }

    public function shift($shift)
    {
        $this->shift = $shift;
        return $this;
    }

    public function date($date)
    {
        $this->date = $date;
        return $this;
    }

    public function styles(Worksheet $sheet)
    {
        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize('18');
        $sheet->getStyle('A2')->getFont()->setBold(false)->setSize('14');
        $sheet->getStyle('A4')->getFont()->setBold(true)->setSize('14');
        $sheet->getStyle('A5')->getFont()->setBold(false)->setSize('12');
        $sheet->getStyle('A6')->getFont()->setBold(true)->setSize('12');
        $sheet->getStyle('A8')->getFont()->setBold(true)->setSize('12');
        $sheet->getStyle('A10')->getFont()->setBold(true)->setSize('12');
        $sheet->getStyle('B10')->getFont()->setBold(true)->setSize('12');
        $sheet->getStyle('C10')->getFont()->setBold(true)->setSize('12');
        $sheet->getStyle('D10')->getFont()->setBold(true)->setSize('12');
        // Column Table
        $sheet->getStyle('E10')->getFont()->setBold(true)->setSize('12');
        $sheet->getStyle('F10')->getFont()->setBold(true)->setSize('12');
        // Table TTD
        $sheet->getStyle('A17')->getFont()->setBold(true)->setSize('12');
        $sheet->getStyle('B17')->getFont()->setBold(true)->setSize('12');
        $sheet->getStyle('C17')->getFont()->setBold(true)->setSize('12');
        $sheet->getStyle('D17')->getFont()->setBold(true)->setSize('12');
        $sheet->getStyle('E17')->getFont()->setBold(true)->setSize('12');
        $sheet->getStyle('F17')->getFont()->setBold(true)->setSize('12');
        foreach (range('A', 'F') as $column) {
            $sheet->getColumnDimension($column)->setAutoSize(true);
        }
        $sheet->setTitle('Summary - Transfer');
        $sheet->getStyle('A10:F10')->applyFromArray([
            'borders' => [
                'allBorders' => [
                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                    'color' => ['argb' => '000000'],
                ],
            ]
        ]);
        $sheet->getStyle('A11:F11')->applyFromArray([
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
        $pluckProductionTransfer = DB::table('productions')->where('productions.shift',$this->shift)->where('productions.id_label',$this->idl)->where('productions.tanggal_permintaan', $this->date)->pluck('productions.id')->first();
        $pluckRawMaterialTransfer = DB::table('labels')->where('labels.id',$this->idl)->pluck('labels.id_bahan_baku')->first();
        $dataSummary = DB::table('productions')
            ->join('labels','labels.id','productions.id_label')
            ->join('label_details', 'label_details.id_label', 'productions.id_label')
            ->join('raw_materials', 'raw_materials.id', 'labels.id_bahan_baku')
            ->select(
                'productions.*',
                'label_details.label_detail',
                'raw_materials.nama_bahan_baku'
            )
            ->where('productions.id',$pluckProductionTransfer)
            ->where('productions.shift', $this->shift)
            ->where('productions.tanggal_permintaan', $this->date)
            ->where('label_details.id_label',$this->idl)
            ->where('labels.id',$this->idl)
            ->where('labels.id_bahan_baku',$pluckRawMaterialTransfer)
            ->where('raw_materials.id',$pluckRawMaterialTransfer)
            ->first();
        $sumSackTotal = DB::table('production_details')->select('production_details.berat_sak_tf')->where('production_details.id_label', $this->idl)->where('production_details.id_production',$pluckProductionTransfer)->pluck('production_details.berat_sak_tf')->count();
        $sumNettoTotal = DB::table('production_details')->select('production_details.berat_netto_tf')->where('production_details.id_label', $this->idl)->where('production_details.id_production',$pluckProductionTransfer)->pluck('production_details.berat_netto_tf')->sum();
        $sumBersihTotal = DB::table('production_details')->select('production_details.berat_bersih')->where('production_details.id_label', $this->idl)->where('production_details.id_production',$pluckProductionTransfer)->pluck('production_details.berat_bersih')->sum();
        $sumSusutTotal = DB::table('production_details')->select('production_details.susut')->where('production_details.id_label', $this->idl)->where('production_details.id_production',$pluckProductionTransfer)->pluck('production_details.susut')->sum();
        $pluckDataLabel = DB::table('labels')->select('labels.label')->where('labels.id', $this->idl)->pluck('labels.label')->first();
        $pluckDataProductName = DB::table('raw_materials')->select('raw_materials.nama_bahan_baku')->where('raw_materials.id', $pluckRawMaterialTransfer)->pluck('raw_materials.nama_bahan_baku')->first();
        return view('report.transfer-summary', [
            'dataSummary' => $dataSummary,
            'sumSackTotal' => $sumSackTotal,
            'sumNettoTotal' => number_format($sumNettoTotal,2),
            'sumBersihTotal' => number_format($sumBersihTotal,2),
            'sumSusutTotal' => number_format($sumSusutTotal,2),
            'pluckDataLabel' => $pluckDataLabel,
            'pluckDataProductName' => $pluckDataProductName,
            'dateDemand' => $this->date,
        ]);
    }
}
