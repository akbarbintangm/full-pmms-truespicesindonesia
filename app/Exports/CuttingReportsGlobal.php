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

class CuttingReportsGlobal implements FromView, WithStyles
{
    use Exportable;

    public function label(int $label)
    {
        $this->label = $label;
        return $this;
    }

    public function production(int $production)
    {
        $this->production = $production;
        return $this;
    }

    public function share_line(int $share_line)
    {
        $this->share_line = $share_line;
        return $this;
    }

    public function styles(Worksheet $sheet)
    {
        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize('18');
        $sheet->getStyle('A3')->getFont()->setBold(true)->setSize('12');
        $sheet->getStyle('A4')->getFont()->setBold(true)->setSize('12');
        $sheet->getStyle('A5')->getFont()->setBold(true)->setSize('12');
        $sheet->getStyle('A6')->getFont()->setBold(true)->setSize('12');
        $sheet->getStyle('A7')->getFont()->setBold(true)->setSize('12');
        $sheet->getStyle('A8')->getFont()->setBold(true)->setSize('12');
        $sheet->getStyle('D3')->getFont()->setBold(true)->setSize('12');
        // Column Table
        $sheet->getStyle('A13')->getFont()->setBold(true)->setSize('12');
        $sheet->getStyle('B13')->getFont()->setBold(true)->setSize('12');
        $sheet->getStyle('C13')->getFont()->setBold(true)->setSize('12');
        $sheet->getStyle('C14')->getFont()->setBold(true)->setSize('12');
        $sheet->getStyle('D14')->getFont()->setBold(true)->setSize('12');
        $sheet->getStyle('D13')->getFont()->setBold(true)->setSize('12');
        $sheet->getStyle('E13')->getFont()->setBold(true)->setSize('12');
        $sheet->getStyle('E14')->getFont()->setBold(true)->setSize('12');
        $sheet->getStyle('F13')->getFont()->setBold(true)->setSize('12');
        $sheet->getStyle('F14')->getFont()->setBold(true)->setSize('12');
        $sheet->getStyle('G13')->getFont()->setBold(true)->setSize('12');
        $sheet->getStyle('G14')->getFont()->setBold(true)->setSize('12');
        $sheet->getStyle('H13')->getFont()->setBold(true)->setSize('12');
        $sheet->getStyle('H14')->getFont()->setBold(true)->setSize('12');
        $sheet->getStyle('I13')->getFont()->setBold(true)->setSize('12');
        $sheet->getStyle('J13')->getFont()->setBold(true)->setSize('12');
        foreach (range('A', 'J') as $column) {
            $sheet->getColumnDimension($column)->setAutoSize(true);
        }
        $sheet->setTitle('Global - Cutting');
        $sheet->getStyle('D3')->applyFromArray([
            'borders' => [
                'outline' => [
                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                    'color' => ['argb' => '000000'],
                ],
            ]
        ]);
        $sheet->getStyle('C14')->applyFromArray([
            'borders' => [
                'outline' => [
                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                    'color' => ['argb' => '000000'],
                ],
            ]
        ]);
        $sheet->getStyle('D14')->applyFromArray([
            'borders' => [
                'outline' => [
                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                    'color' => ['argb' => '000000'],
                ],
            ]
        ]);
        $sheet->getStyle('E14')->applyFromArray([
            'borders' => [
                'outline' => [
                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                    'color' => ['argb' => '000000'],
                ],
            ]
        ]);
        $sheet->getStyle('F14')->applyFromArray([
            'borders' => [
                'outline' => [
                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                    'color' => ['argb' => '000000'],
                ],
            ]
        ]);
        $sheet->getStyle('G14')->applyFromArray([
            'borders' => [
                'outline' => [
                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                    'color' => ['argb' => '000000'],
                ],
            ]
        ]);
        $sheet->getStyle('H14')->applyFromArray([
            'borders' => [
                'outline' => [
                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                    'color' => ['argb' => '000000'],
                ],
            ]
        ]);
        $sheet->getStyle('D4:D11')->applyFromArray([
            'borders' => [
                'outline' => [
                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                    'color' => ['argb' => '000000'],
                ],
            ]
        ]);
        // Border Column Table
        $sheet->getStyle('A13:A14')->applyFromArray([
            'borders' => [
                'outline' => [
                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                    'color' => ['argb' => '000000'],
                ],
            ]
        ]);
        $sheet->getStyle('B13:B14')->applyFromArray([
            'borders' => [
                'outline' => [
                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                    'color' => ['argb' => '000000'],
                ],
            ]
        ]);
        $sheet->getStyle('C13:E13')->applyFromArray([
            'borders' => [
                'outline' => [
                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                    'color' => ['argb' => '000000'],
                ],
            ]
        ]);
        $sheet->getStyle('F13:H13')->applyFromArray([
            'borders' => [
                'outline' => [
                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                    'color' => ['argb' => '000000'],
                ],
            ]
        ]);
        $sheet->getStyle('I13:I14')->applyFromArray([
            'borders' => [
                'outline' => [
                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                    'color' => ['argb' => '000000'],
                ],
            ]
        ]);
        return $sheet;
    }

    public function view(): View
    {
        $getLabels = DB::table('productions')
            ->join('labels', 'labels.id', 'productions.id_label')
            ->join('suppliers', 'suppliers.id', 'labels.id_supplier')
            ->join('raw_materials', 'raw_materials.id', 'labels.id_bahan_baku')
            ->select(
                'productions.*',
                'labels.label',
                'labels.no_po',
                'raw_materials.kode_bahan_baku',
                'raw_materials.nama_bahan_baku',
                'suppliers.nama_supplier',
                'suppliers.kode_supplier',
            )
            ->where('productions.id', $this->production)
            ->where('productions.id_label', $this->label)
            ->first();
        $dataCutting = DB::table('cuttings')
            ->join('label_details','label_details.no_bagian', 'cuttings.no_bagian')
            ->join('productions', 'productions.id', 'cuttings.id_production')
            ->join('share_lines', 'share_lines.id', 'cuttings.id_share_line')
            ->join('crackings', 'crackings.no_bagian', 'cuttings.no_bagian')
            ->select('cuttings.*','label_details.label_detail','label_details.berat_sak','crackings.berat_netto_cracking',)
            ->where('cuttings.id_share_line', $this->share_line)
            ->where('cuttings.id_production', $this->production)
            ->where('cuttings.id_label', $this->label)
            ->where('label_details.id_label', $this->label)
            ->where('productions.id', $this->production)
            ->where('share_lines.id', $this->share_line)
            ->where('crackings.id_production', $this->production)
            ->where('crackings.id_label', $this->label)
            ->get();
        $pluckNumberCutting = DB::table('cuttings')
            ->select('cuttings.no_urut','cuttings.produk_bahan_baku','cuttings.no_bagian','cuttings.total_reproses')
            ->where('cuttings.id_share_line', $this->share_line)
            ->where('cuttings.id_production', $this->production)
            ->where('cuttings.id_label', $this->label)
            ->get();
        $dataCuttingArray = [];
        $dataCuttingArray = array_fill_keys(array_keys($dataCuttingArray), 0);
        foreach($pluckNumberCutting as $key=>$pluckNumberCutting) {
            $newNumber = $key;
            $labelCutting = DB::table('cuttings')
                ->join('label_details', 'label_details.id_label', 'cuttings.id_label')
                ->where('cuttings.id_share_line', $this->share_line)
                ->where('cuttings.id_production', $this->production)
                ->where('cuttings.id_label', $this->label)
                ->where('label_details.id_label', $this->label)
                ->where('cuttings.no_urut',$pluckNumberCutting->no_urut)
                ->where('cuttings.no_bagian',$pluckNumberCutting->no_bagian)
                ->where('cuttings.total_reproses',$pluckNumberCutting->total_reproses)
                ->pluck('label_details.label_detail')
                ->first();
            $productFinishCutting = DB::table('cuttings')
                ->where('cuttings.id_share_line', $this->share_line)
                ->where('cuttings.id_production', $this->production)
                ->where('cuttings.id_label', $this->label)
                ->where('cuttings.no_urut',$pluckNumberCutting->no_urut)
                ->where('cuttings.no_bagian',$pluckNumberCutting->no_bagian)
                ->where('cuttings.total_reproses',$pluckNumberCutting->total_reproses)
                ->where('cuttings.status_sorting',1)
                ->pluck('cuttings.produk_bahan_baku')
                ->first();
            $nettoFinishSorting = DB::table('sortings')
                ->where('sortings.id_share_line', $this->share_line)
                ->where('sortings.id_production', $this->production)
                ->where('sortings.id_label', $this->label)
                ->where('sortings.id',$pluckNumberCutting->produk_bahan_baku)
                ->where('sortings.no_bagian',$pluckNumberCutting->no_bagian)
                ->where('sortings.total_reproses',$pluckNumberCutting->total_reproses)
                ->where('sortings.status_sorting',1)
                ->pluck('sortings.berat_netto_sorting')
                ->first();
            $nettoFinishCutting = DB::table('cuttings')
                ->where('cuttings.id_share_line', $this->share_line)
                ->where('cuttings.id_production', $this->production)
                ->where('cuttings.id_label', $this->label)
                ->where('cuttings.no_urut',$pluckNumberCutting->no_urut)
                ->where('cuttings.no_bagian',$pluckNumberCutting->no_bagian)
                ->where('cuttings.total_reproses',$pluckNumberCutting->total_reproses)
                ->where('cuttings.status_sorting',1)
                ->pluck('cuttings.berat_netto_cutting')
                ->first();
            $reprocessFinishCutting = DB::table('cuttings')
                ->where('cuttings.id_share_line', $this->share_line)
                ->where('cuttings.id_production', $this->production)
                ->where('cuttings.id_label', $this->label)
                ->where('cuttings.no_urut',$pluckNumberCutting->no_urut)
                ->where('cuttings.no_bagian',$pluckNumberCutting->no_bagian)
                ->where('cuttings.total_reproses',$pluckNumberCutting->total_reproses)
                ->where('cuttings.status_sorting',1)
                ->pluck('cuttings.total_reproses')
                ->first();
            $productRejectCutting = DB::table('cuttings')
                ->where('cuttings.id_share_line', $this->share_line)
                ->where('cuttings.id_production', $this->production)
                ->where('cuttings.id_label', $this->label)
                ->where('cuttings.no_urut',$pluckNumberCutting->no_urut)
                ->where('cuttings.no_bagian',$pluckNumberCutting->no_bagian)
                ->where('cuttings.total_reproses',$pluckNumberCutting->total_reproses)
                ->where('cuttings.status_sorting',0)
                ->pluck('cuttings.produk_bahan_baku')
                ->first();
            $nettoRejectSorting = DB::table('sortings')
                ->where('sortings.id_share_line', $this->share_line)
                ->where('sortings.id_production', $this->production)
                ->where('sortings.id_label', $this->label)
                ->where('sortings.id',$pluckNumberCutting->produk_bahan_baku)
                ->where('sortings.no_bagian',$pluckNumberCutting->no_bagian)
                ->where('sortings.total_reproses',$pluckNumberCutting->total_reproses)
                ->where('sortings.status_sorting',0)
                ->pluck('sortings.berat_netto_sorting')
                ->first();
            $nettoRejectCutting = DB::table('cuttings')
                ->where('cuttings.id_share_line', $this->share_line)
                ->where('cuttings.id_production', $this->production)
                ->where('cuttings.id_label', $this->label)
                ->where('cuttings.no_urut',$pluckNumberCutting->no_urut)
                ->where('cuttings.no_bagian',$pluckNumberCutting->no_bagian)
                ->where('cuttings.total_reproses',$pluckNumberCutting->total_reproses)
                ->where('cuttings.status_sorting',0)
                ->pluck('cuttings.berat_netto_cutting')
                ->first();
            $reprocessRejectCutting = DB::table('cuttings')
                ->where('cuttings.id_share_line', $this->share_line)
                ->where('cuttings.id_production', $this->production)
                ->where('cuttings.id_label', $this->label)
                ->where('cuttings.no_urut',$pluckNumberCutting->no_urut)
                ->where('cuttings.no_bagian',$pluckNumberCutting->no_bagian)
                ->where('cuttings.total_reproses',$pluckNumberCutting->total_reproses)
                ->where('cuttings.status_sorting',0)
                ->pluck('cuttings.total_reproses')
                ->first();
            $shrinkCutting = DB::table('cuttings')
                ->where('cuttings.id_share_line', $this->share_line)
                ->where('cuttings.id_production', $this->production)
                ->where('cuttings.id_label', $this->label)
                ->where('cuttings.no_bagian',$pluckNumberCutting->no_bagian)
                ->pluck('cuttings.susut_cutting')
                ->first();
            array_push($dataCuttingArray, [
                'number' => $pluckNumberCutting->no_bagian,
                'label' => $labelCutting,
                'product_finish' => $productFinishCutting,
                'netto_finish_sorting' => $nettoFinishSorting,
                'netto_finish' => $nettoFinishCutting,
                'reprocess_finish' => $reprocessFinishCutting,
                'product_reject' => $productRejectCutting,
                'netto_reject_sorting' => $nettoRejectSorting,
                'netto_reject' => $nettoRejectCutting,
                'reprocess_reject' => $reprocessRejectCutting,
                'shrink' => $shrinkCutting
            ]);
        }
        $pluckLastSorting = DB::table('sortings')
            ->where('sortings.id_share_line', $this->share_line)
            ->where('sortings.id_production', $this->production)
            ->where('sortings.id_label', $this->label)
            ->latest('sortings.id')
            ->pluck('sortings.created_at')
            ->first();
        $pluckLastCutting = DB::table('cuttings')
            ->where('cuttings.id_share_line', $this->share_line)
            ->where('cuttings.id_production', $this->production)
            ->where('cuttings.id_label', $this->label)
            ->latest('cuttings.id')
            ->pluck('cuttings.created_at')
            ->first();
        $dataShareLine = DB::table('share_lines')
            ->join('users as leader','leader.id','share_lines.id_leader')
            ->join('users as supervisor','supervisor.id','share_lines.id_supervisor')
            ->select('share_lines.*','leader.name as leader','supervisor.name as supervisor')
            ->where('share_lines.id',$this->share_line)
            ->first();
        $pluckDataUserShareLine = DB::table('share_lines')
            ->where('share_lines.id',$this->share_line)
            ->pluck('share_lines.id_user_line')
            ->first();
        $explodedUserLine = explode(',',$pluckDataUserShareLine);
        $usersForLine = DB::table('users')
            ->select('users.name')
            ->whereIn('users.id',$explodedUserLine)
            ->get();
        return view('report.cutting-global',[
            'dataCutting' => $dataCutting,
            'getLabels' => $getLabels,
            'dataShareLine' => $dataShareLine,
            'usersForLine' => $usersForLine,
            'pluckLastSorting' => $pluckLastSorting,
            'pluckLastCutting' => $pluckLastCutting
        ])->with('dataCuttingArray', json_encode($dataCuttingArray, true));
    }
}
