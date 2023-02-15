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

class WIPReports implements FromView, WithStyles
{
    use Exportable;

    public function wip(int $wip)
    {
        $this->wip = $wip;
        return $this;
    }

    public function date(string $date)
    {
        $this->date = $date;
        return $this;
    }

    public function styles(Worksheet $sheet)
    {
        $fetchCodePallet = DB::table('pallet_productions')
            ->where('id', $this->wip)
            ->pluck('pallet_code')
            ->first();
        $replaceCodePallet = str_replace('/', '-', $fetchCodePallet);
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
        $sheet
            ->getStyle('E12')
            ->getFont()
            ->setBold(true)
            ->setSize('12');
        foreach (range('A', 'E') as $column) {
            $sheet->getColumnDimension($column)->setAutoSize(true);
        }
        $sheet->setTitle('WIP ' . $replaceCodePallet . ' | ' . date('d M Y', strtotime($this->date)));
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
    //     $drawing->setPath(public_path('/lib/images/logo-full.png'));
    //     $drawing->setHeight(90);
    //     $drawing->setCoordinates('A1');

    //     return $drawing;
    // }

    public function view(): View
    {
        $dataWIP = DB::table('work_in_progress')
            ->join('ultraviolets', 'ultraviolets.id', 'work_in_progress.id_ultraviolet')
            ->join('pallet_productions', 'pallet_productions.id', 'work_in_progress.id_pallet_production')
            ->select('work_in_progress.id', 'work_in_progress.id_ultraviolet', 'work_in_progress.id_pallet_production', 'ultraviolets.label_ultraviolet', 'ultraviolets.produk_bahan_baku', 'pallet_productions.pallet_code', 'work_in_progress.total_karung', 'work_in_progress.max_contains', 'work_in_progress.status_contains', 'work_in_progress.status', 'work_in_progress.created_at')
            ->where('work_in_progress.id', $this->wip)
            ->first();
        $dataDetailWIP = DB::table('work_in_progress_details')
            ->join('work_in_progress', 'work_in_progress.id', 'work_in_progress_details.id_work_in_progress')
            ->join('ultraviolets', 'ultraviolets.id', 'work_in_progress_details.id_ultraviolet')
            ->join('pallet_productions', 'pallet_productions.id', 'work_in_progress_details.id_pallet_production')
            ->select('work_in_progress_details.id', 'work_in_progress_details.id_ultraviolet', 'work_in_progress_details.id_pallet_production', 'ultraviolets.label_ultraviolet', 'ultraviolets.ketentuan_karung', 'ultraviolets.produk_bahan_baku', 'ultraviolets.created_at', 'pallet_productions.pallet_code', 'work_in_progress_details.no_bagian', 'work_in_progress_details.status', 'work_in_progress.status_contains')
            ->where('work_in_progress_details.id_work_in_progress', $this->wip)
            ->where('work_in_progress.id', $this->wip)
            ->get();
        return view('report.wip-report', [
            'dataWIP' => $dataWIP,
            'dataDetailWIP' => $dataDetailWIP,
            'goodsOnPalletDated' => $this->date,
        ]);
    }
}
