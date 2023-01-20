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
        foreach (range('A', 'J') as $column) {
            $sheet->getColumnDimension($column)->setAutoSize(true);
        }
        $dataMetalDetector = DB::table('metal_detectors')
            ->join('shifts', 'shifts.id', 'metal_detectors.shift')
            ->join('pallet_productions', 'pallet_productions.id', 'metal_detectors.id_pallet_production')
            ->select('metal_detectors.*', 'pallet_productions.pallet_code_barcode', 'shifts.shift as shifts')
            ->where('metal_detectors.id', $this->id)
            ->first();
        $sheet->setTitle(date('dmy', strtotime($dataMetalDetector->date_metal_detector)) . '_' . $dataMetalDetector->shifts . '_' . $dataMetalDetector->pallet_code_barcode);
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
            ->join('suppliers', 'suppliers.id', 'labels.id_supplier')
            ->where('labels.id', $dataProduct->id_label)
            ->select('labels.no_po', 'suppliers.kode_supplier')
            ->first();
        return view('report.md-report', [
            'dataMetalDetector' => $dataMetalDetector,
            'dataDetailMetalDetector' => $dataDetailMetalDetector,
            'dataProduct' => $dataProduct,
            'dataLabel' => $dataLabel,
        ]);
    }
}
