<?php

namespace App\Exports;

use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\WithDrawings;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class MetalDetectorReports implements FromView, WithStyles, WithDrawings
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
            ->getStyle('1')
            ->getFont()
            ->setSize(14)
            ->setBold(true);
        $sheet->getRowDimension('1')->setRowHeight(23);
        foreach (range('A', 'C') as $column) {
            $sheet->getColumnDimension($column)->setAutoSize(true);
        }
        foreach (range('E', 'G') as $column) {
            $sheet->getColumnDimension($column)->setWidth(26);
        }
        foreach (range('H', 'K') as $column) {
            $sheet->getColumnDimension($column)->setWidth(18);
        }
        $sheet->getColumnDimension('D')->setWidth(12);
        $sheet
            ->fromArray([], null, 'D10', false, false)
            ->getStyle('D10')
            ->getAlignment()
            ->setWrapText(true);
        $sheet
            ->fromArray([], null, 'D11', false, false)
            ->getStyle('D11')
            ->getAlignment()
            ->setWrapText(true);
        $sheet
            ->fromArray([], null, 'E11', false, false)
            ->getStyle('E11')
            ->getAlignment()
            ->setWrapText(true);
        $sheet
            ->fromArray([], null, 'F11', false, false)
            ->getStyle('F11')
            ->getAlignment()
            ->setWrapText(true);
        $sheet
            ->fromArray([], null, 'G12', false, false)
            ->getStyle('G12')
            ->getAlignment()
            ->setWrapText(true);
        $sheet
            ->fromArray([], null, 'H12', false, false)
            ->getStyle('H12')
            ->getAlignment()
            ->setWrapText(true);
        $sheet
            ->fromArray([], null, 'I12', false, false)
            ->getStyle('I12')
            ->getAlignment()
            ->setWrapText(true);
        $sheet
            ->fromArray([], null, 'J12', false, false)
            ->getStyle('J12')
            ->getAlignment()
            ->setWrapText(true);
        $sheet
            ->fromArray([], null, 'K12', false, false)
            ->getStyle('K12')
            ->getAlignment()
            ->setWrapText(true);

        // Set Font Size
        $sheet
            ->getStyle('A1')
            ->getFont()
            ->setBold(true)
            ->setSize('14');
        $sheet
            ->getStyle('A4:A5')
            ->getFont()
            ->setBold(true)
            ->setSize('14');

        $sheet
            ->getStyle('B4:B5')
            ->getFont()
            ->setBold(false)
            ->setSize('14');

        $sheet
            ->getStyle('E4:E7')
            ->getFont()
            ->setBold(true)
            ->setSize('14');

        $sheet
            ->getStyle('F4:G7')
            ->getFont()
            ->setBold(false)
            ->setSize('14');

        $sheet
            ->getStyle('A18:K18')
            ->getFont()
            ->setBold(true)
            ->setSize('14');

        $sheet
            ->getStyle('A22:K22')
            ->getFont()
            ->setBold(false)
            ->setSize('14');

        $dataMetalDetector = DB::table('metal_detectors')
            ->join('shifts', 'shifts.id', 'metal_detectors.shift')
            ->join('pallet_productions', 'pallet_productions.id', 'metal_detectors.id_pallet_production')
            ->select('metal_detectors.*', 'pallet_productions.pallet_code_barcode', 'shifts.shift as shifts')
            ->where('metal_detectors.id', $this->id)
            ->first();
        $sheet->setTitle(date('dmy', strtotime($dataMetalDetector->date_metal_detector)) . '_' . $dataMetalDetector->shifts . '_' . $dataMetalDetector->pallet_code_barcode);

        return $sheet;
    }

    public function drawings()
    {
        $drawing = new Drawing();
        $drawing->setName('Logo');
        $drawing->setDescription('TrueSpices Indonesia');
        $drawing->setPath(public_path('lib/images/tsi_logo.png'));
        $drawing->setHeight(70);
        $drawing->setCoordinates('A1');
        $drawing->setOffsetX(0.7);
        $drawing->setOffsetY(0.6);
        $drawing2 = new Drawing();
        $drawing2->setName('Stamps');
        $drawing2->setDescription('TrueSpices Indonesia');
        $drawing2->setPath(public_path('lib/images/stamp_tsi.jpeg'));
        $drawing2->setHeight(70);
        $drawing2->setWidth(170);
        $drawing2->setCoordinates('G5');
        $drawing2->setOffsetX(1.5);
        $drawing2->setOffsetY(2.0);

        return [$drawing, $drawing2];
    }

    public function drawings1()
    {
        $drawing = new Drawing();
        $drawing->setName('Logo');
        $drawing->setDescription('TrueSpices Indonesia');
        $drawing->setPath(public_path('lib/images/tsi_logo.png'));
        $drawing->setHeight(70);
        $drawing->setCoordinates('A1');
        $drawing->setOffsetX(0.7);
        $drawing->setOffsetY(0.6);
        $drawing1 = new Drawing();

        return $drawing;
    }

    public function view(): View
    {
        $dataMetalDetector = DB::table('metal_detectors')
            ->join('shifts', 'shifts.id', 'metal_detectors.shift')
            ->join('pallet_productions', 'pallet_productions.id', 'metal_detectors.id_pallet_production')
            ->join('users', 'users.id', 'metal_detectors.id_supervisor')
            ->select('metal_detectors.*', 'pallet_productions.pallet_code', 'shifts.shift as shifts', 'users.name')
            ->where('metal_detectors.id', $this->id)
            ->first();
        $dataDetailMetalDetector = DB::table('metal_detector_details')
            ->join('plug_sample_details', 'plug_sample_details.id', 'metal_detector_details.id_plug_sample_detail')
            ->select('metal_detector_details.*', 'plug_sample_details.label_sample', 'plug_sample_details.hasil_sampel')
            ->where('metal_detector_details.id_metal_detector', $this->id)
            ->get();
        $getFirstDataDetailMetalDetector = DB::table('metal_detector_details')
            ->select('metal_detector_details.*')
            ->where('metal_detector_details.id_metal_detector', $this->id)
            ->first();
        $dataProduct = DB::table('ultraviolets')
            ->where('ultraviolets.id', $getFirstDataDetailMetalDetector->id_ultraviolet)
            ->select('ultraviolets.*')
            ->first();
        $dataLabel = DB::table('labels')
            ->join('raw_materials', 'raw_materials.id', 'labels.id_bahan_baku')
            ->join('suppliers', 'suppliers.id', 'labels.id_supplier')
            ->where('labels.id', $dataProduct->id_label)
            ->select('labels.no_po', 'raw_materials.nama_bahan_baku', 'suppliers.kode_supplier')
            ->first();

        return view('report.md-report', [
            'dataMetalDetector' => $dataMetalDetector,
            'dataDetailMetalDetector' => $dataDetailMetalDetector,
            'dataProduct' => $dataProduct,
            'dataLabel' => $dataLabel,
        ]);
    }
}
