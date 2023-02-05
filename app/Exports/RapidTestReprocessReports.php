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

class RapidTestReprocessReports implements FromView, WithStyles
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
            ->getStyle('A11')
            ->getFont()
            ->setBold(true)
            ->setSize('12');
        $sheet
            ->getStyle('B11')
            ->getFont()
            ->setBold(true)
            ->setSize('12');
        $sheet
            ->getStyle('C11')
            ->getFont()
            ->setBold(true)
            ->setSize('12');
        $sheet
            ->getStyle('D11')
            ->getFont()
            ->setBold(true)
            ->setSize('12');
        // Column Table
        $sheet
            ->getStyle('E11')
            ->getFont()
            ->setBold(true)
            ->setSize('12');
        // Table TTD
        foreach (range('A', 'E') as $column) {
            $sheet->getColumnDimension($column)->setAutoSize(true);
        }
        $dataRapidTest = DB::table('rapid_tests')
            ->join('users as users1', 'users1.id', 'rapid_tests.created_by')
            ->join('pallet_productions', 'pallet_productions.id', 'rapid_tests.id_pallet_production')
            ->select('rapid_tests.*', 'rapid_tests.date_rapid_test as date_rapid', 'pallet_productions.pallet_code_barcode as pallet_code')
            ->where('rapid_tests.status', 0)
            ->where('rapid_tests.id', $this->id)
            ->first();
        $sheet->setTitle('RT (Main) - ' . $dataRapidTest->pallet_code . ' ' . date('d-m-y', strtotime($dataRapidTest->date_rapid)) . '');
        $sheet->getStyle('A11:E11')->applyFromArray([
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
    //     $drawing->setPath(public_path('/lib/images/logo-full.png'));
    //     $drawing->setHeight(90);
    //     $drawing->setCoordinates('A1');

    //     return $drawing;
    // }

    public function view(): View
    {
        $dataRapidTest = DB::table('rapid_tests')
            ->join('users as users1', 'users1.id', 'rapid_tests.created_by')
            ->join('pallet_productions', 'pallet_productions.id', 'rapid_tests.id_pallet_production')
            ->select('rapid_tests.id', 'rapid_tests.date_rapid_test as date_rapid', 'rapid_tests.status_rapid_test', 'rapid_tests.status', 'pallet_productions.pallet_code as pallet_code', /* 'shifts.shift', */ 'rapid_tests.created_at', 'users1.name as created_by')
            ->where('rapid_tests.status', 0)
            ->where('rapid_tests.id', $this->id)
            ->first();
        $dataDetailRapidTest = DB::table('rapid_test_details')
            ->join('ultraviolets', 'ultraviolets.id', 'rapid_test_details.id_ultraviolet')
            ->join('plug_sample_details', 'plug_sample_details.id', 'rapid_test_details.id_plug_sample_detail')
            ->where('rapid_test_details.id_rapid_test', $this->id)
            ->whereIn('rapid_test_details.status_sack', [0])
            ->select('ultraviolets.created_at as ultraviolet_created_at', 'plug_sample_details.label_sample', 'plug_sample_details.hasil_sampel', 'rapid_test_details.*')
            ->get();
        $getFirstDataDetailRapidTest = DB::table('rapid_test_details')
            ->select('rapid_test_details.*')
            ->where('rapid_test_details.id_rapid_test', $this->id)
            ->first();
        $dataProduct = DB::table('ultraviolets')
            ->where('ultraviolets.id', $getFirstDataDetailRapidTest->id_ultraviolet)
            ->select('ultraviolets.*')
            ->first();
        $dataLabel = DB::table('labels')
            ->join('raw_materials', 'raw_materials.id', 'labels.id_bahan_baku')
            ->join('suppliers', 'suppliers.id', 'labels.id_supplier')
            ->where('labels.id', $dataProduct->id_label)
            ->select('labels.no_po', 'raw_materials.nama_bahan_baku')
            ->first();
        return view('report.rapid-report-reprocess', [
            'dataRapidTest' => $dataRapidTest,
            'dataDetailRapidTest' => $dataDetailRapidTest,
            'dataProduct' => $dataProduct,
            'dataLabel' => $dataLabel,
        ]);
    }
}
