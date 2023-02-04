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

class RackingReports implements FromView, WithStyles
{
    use Exportable;

    public function id(int $id)
    {
        $this->id = $id;
        return $this;
    }

    public function styles(Worksheet $sheet)
    {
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
        foreach (range('A', 'E') as $column) {
            $sheet->getColumnDimension($column)->setAutoSize(true);
        }
        // set judul sheet
        $dataRacking = DB::table('rackings')
            ->join('pallet_productions', 'pallet_productions.id', 'rackings.id_pallet_production')
            ->join('pallet_warehouses', 'pallet_warehouses.id', 'rackings.id_pallet_warehouse')
            ->select('rackings.*', 'pallet_productions.pallet_code_barcode as pallet_code', 'pallet_warehouses.pallet_code_barcode as rack_code')
            ->where('rackings.id', $this->id)
            ->first();
        $sheet->setTitle('Racking ' . $dataRacking->rack_code . '  - ' . $dataRacking->pallet_code . ' (' . date('d-m-Y', strtotime($dataRacking->date_movement)) . ')');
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

    public function view(): View
    {
        $dataRacking = DB::table('rackings')
            ->join('pallet_productions', 'pallet_productions.id', 'rackings.id_pallet_production')
            ->join('pallet_warehouses', 'pallet_warehouses.id', 'rackings.id_pallet_warehouse')
            ->select('rackings.*', 'pallet_productions.pallet_code_barcode as pallet_code', 'pallet_warehouses.pallet_code_barcode as rack_code')
            ->where('rackings.id', $this->id)
            ->first();
        $dataDetailRacking = DB::table('racking_details')
            ->join('plug_sample_details', 'plug_sample_details.id', 'racking_details.id_plug_sample_detail')
            ->join('ultraviolets', 'ultraviolets.id', 'racking_details.id_ultraviolet')
            ->join('share_lines', 'share_lines.id', 'ultraviolets.id_share_line')
            ->select('racking_details.*', 'plug_sample_details.label_sample', 'plug_sample_details.hasil_sampel', 'ultraviolets.created_at as ultraviolet_created_at')
            ->where('racking_details.id_racking', $this->id)
            ->get();
        $getFirstDataDetailRacking = DB::table('racking_details')
            ->select('racking_details.*')
            ->where('racking_details.id_racking', $this->id)
            ->first();
        $dataProduct = DB::table('ultraviolets')
            ->where('ultraviolets.id', $getFirstDataDetailRacking->id_ultraviolet)
            ->select('ultraviolets.*')
            ->first();
        $dataLabel = DB::table('labels')
            ->join('raw_materials', 'raw_materials.id', 'labels.id_bahan_baku')
            ->join('suppliers', 'suppliers.id', 'labels.id_supplier')
            ->where('labels.id', $dataProduct->id_label)
            ->select('labels.no_po', 'raw_materials.nama_bahan_baku')
            ->first();
        return view('report.racking-report', [
            'dataRacking' => $dataRacking,
            'dataDetailRacking' => $dataDetailRacking,
            'dataProduct' => $dataProduct,
            'dataLabel' => $dataLabel,
        ]);
    }
}
