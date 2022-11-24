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

class TransferReportsGlobal implements FromView, WithStyles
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

    public function startDate($startDate)
    {
        $this->start_date = $startDate;
        return $this;
    }

    public function endDate($endDate)
    {
        $this->end_date = $endDate;
        return $this;
    }

    public function styles(Worksheet $sheet)
    {
        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize('18');
        $sheet->getStyle('A2')->getFont()->setBold(false)->setSize('14');
        $sheet->getStyle('A4')->getFont()->setBold(true)->setSize('14');
        // Column Table
        $sheet->getStyle('A6')->getFont()->setBold(true)->setSize('12');
        $sheet->getStyle('B6')->getFont()->setBold(true)->setSize('12');
        $sheet->getStyle('C6')->getFont()->setBold(true)->setSize('12');
        $sheet->getStyle('D6')->getFont()->setBold(true)->setSize('12');
        $sheet->getStyle('E6')->getFont()->setBold(true)->setSize('12');
        $sheet->getStyle('F6')->getFont()->setBold(true)->setSize('12');
        $sheet->getStyle('G6')->getFont()->setBold(true)->setSize('12');
        $sheet->getStyle('H6')->getFont()->setBold(true)->setSize('12');
        $sheet->getStyle('I6')->getFont()->setBold(true)->setSize('12');
        foreach (range('B', 'I') as $column) {
            $sheet->getColumnDimension($column)->setAutoSize(true);
        }
        $sheet->setTitle('Global - Trf. Produksi');
        $sheet->getStyle('A7:I7')->applyFromArray([
            'borders' => [
                'allBorders' => [
                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                    'color' => ['argb' => '000000'],
                ],
            ]
        ]);
        return $sheet;
    }

    public function view(): View
    {
        $pluckProductionTransfer = DB::table('productions')->where('productions.shift',$this->shift)->where('productions.id_label', $this->idl)->whereBetween('productions.tanggal_permintaan', [$this->start_date, $this->end_date])->pluck('productions.id')->first();
        $pluckShift = DB::table('shifts')->where('shifts.id', $this->shift)->pluck('shifts.shift')->first();
        $pluckRawMaterialTransfer = DB::table('labels')->where('labels.id', $this->idl)->pluck('labels.id_bahan_baku')->first();
        $sumBersihTotal = DB::table('production_details')->select('production_details.berat_bersih')->where('production_details.id_production', $pluckProductionTransfer)->where('production_details.id_label', $this->idl)->pluck('production_details.berat_bersih')->sum();
        $sumBrutoTotal = DB::table('production_details')->select('production_details.berat_bruto_tf')->where('production_details.id_production', $pluckProductionTransfer)->where('production_details.id_label', $this->idl)->pluck('production_details.berat_bruto_tf')->sum();
        $sumSakTotal = DB::table('production_details')->select('production_details.berat_sak_tf')->where('production_details.id_production', $pluckProductionTransfer)->where('production_details.id_label', $this->idl)->pluck('production_details.berat_sak_tf')->sum();
        $sumSusutTotal = DB::table('production_details')->select('production_details.susut')->where('production_details.id_production', $pluckProductionTransfer)->where('production_details.id_label', $this->idl)->pluck('production_details.susut')->sum();
        $dataGlobal = DB::table('production_details')
            ->join('productions', 'productions.id', 'production_details.id_production')
            ->join('label_details', 'label_details.no_bagian', 'production_details.no_bagian')
            ->join('labels', 'labels.id', 'label_details.id_label')
            ->join('raw_materials', 'raw_materials.id', 'labels.id_bahan_baku')
            ->select(
                'productions.tanggal_permintaan',
                'productions.shift',
                'production_details.id',
                'production_details.id_label',
                'production_details.no_bagian',
                'production_details.berat_bruto_tf',
                'production_details.berat_sak_tf',
                'production_details.berat_netto_tf',
                'production_details.berat_bersih',
                'production_details.susut',
                'production_details.status',
                'label_details.label_detail',
                'label_details.label_detail_barcode',
                'raw_materials.nama_bahan_baku',
            )
            ->where('productions.id', $pluckProductionTransfer)
            ->where('productions.shift', $this->shift)
            ->whereBetween('productions.tanggal_permintaan', [$this->start_date, $this->end_date])
            ->where('productions.id_label', $this->idl)
            ->where('production_details.id_production', $pluckProductionTransfer)
            ->where('production_details.id_label', $this->idl)
            ->where('label_details.id_label', $this->idl)
            ->where('labels.id', $this->idl)
            ->where('labels.id_bahan_baku', $pluckRawMaterialTransfer)
            ->where('raw_materials.id', $pluckRawMaterialTransfer)
            ->get();
        return view('report.transfer-global', [
            'dataGlobal' => $dataGlobal,
            'pluckShift' => $pluckShift,
            'sumBrutoTotal' => number_format($sumBrutoTotal,2),
            'sumSakTotal' => number_format($sumSakTotal,2),
            'sumBersihTotal' => number_format($sumBersihTotal,2),
            'sumSusutTotal' => number_format($sumSusutTotal,2),
        ]);
    }
}
