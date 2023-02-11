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

class UVReportsGlobal implements FromView, WithStyles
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
        $fetchLabel = DB::table('labels')
            ->where('id', $this->label)
            ->pluck('label')
            ->first();

        $sheet
            ->getStyle('A1')
            ->getFont()
            ->setBold(true)
            ->setSize('18');
        $sheet
            ->getStyle('A3')
            ->getFont()
            ->setBold(true)
            ->setSize('12');
        $sheet
            ->getStyle('A4')
            ->getFont()
            ->setBold(true)
            ->setSize('12');
        $sheet
            ->getStyle('A5')
            ->getFont()
            ->setBold(true)
            ->setSize('12');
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
            ->getStyle('D3')
            ->getFont()
            ->setBold(true)
            ->setSize('12');

        foreach (range('A', 'E') as $column) {
            $sheet->getColumnDimension($column)->setAutoSize(true);
        }
        $sheet->setTitle('UV | ' . $fetchLabel);

        $sheet->getStyle('D3:D11')->applyFromArray([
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
        $getLabels = DB::table('productions')
            ->join('labels', 'labels.id', 'productions.id_label')
            ->join('suppliers', 'suppliers.id', 'labels.id_supplier')
            ->join('raw_materials', 'raw_materials.id', 'labels.id_bahan_baku')
            ->select('productions.*', 'labels.label', 'labels.no_po', 'raw_materials.kode_bahan_baku', 'raw_materials.nama_bahan_baku', 'suppliers.nama_supplier', 'suppliers.kode_supplier')
            ->where('productions.id', $this->production)
            ->where('productions.id_label', $this->label)
            ->first();
        $dataUltraviolet = DB::table('ultraviolets')
            ->join('label_details', 'label_details.no_bagian', 'ultraviolets.no_bagian')
            ->join('productions', 'productions.id', 'ultraviolets.id_production')
            ->join('share_lines', 'share_lines.id', 'ultraviolets.id_share_line')
            ->select('ultraviolets.*', 'label_details.label_detail', 'label_details.berat_sak')
            ->where('ultraviolets.id_share_line', $this->share_line)
            ->where('ultraviolets.id_production', $this->production)
            ->where('ultraviolets.id_label', $this->label)
            ->where('label_details.id_label', $this->label)
            ->where('productions.id', $this->production)
            ->where('share_lines.id', $this->share_line)
            ->get();
        /* $pluckNumberUltraviolet = DB::table('ultraviolets')
            ->select('ultraviolets.no_bagian')
            ->where('ultraviolets.id_share_line', $this->share_line)
            ->where('ultraviolets.id_production', $this->production)
            ->where('ultraviolets.id_label', $this->label)
            ->get();
        $dataUVArray = [];
        $dataUVArray = array_fill_keys(array_keys($dataUVArray), 0);
        foreach($pluckNumberUltraviolet as $key=>$pluckNumberUltraviolet) {
            $newNumber = $key;
            $productFinishUltraviolet = DB::table('ultraviolets')
                ->where('ultraviolets.status_sorting',1)
                ->where('ultraviolets.id_share_line', $this->share_line)
                ->where('ultraviolets.id_production', $this->production)
                ->where('ultraviolets.id_label', $this->label)
                ->where('ultraviolets.no_bagian',$newNumber)
                ->pluck('ultraviolets.produk_bahan_baku')
                ->first();
            $totalWeightFinishUltraviolet = DB::table('ultraviolets')
                ->where('ultraviolets.status_sorting',1)
                ->where('ultraviolets.id_share_line', $this->share_line)
                ->where('ultraviolets.id_production', $this->production)
                ->where('ultraviolets.id_label', $this->label)
                ->where('ultraviolets.no_bagian',$newNumber)
                ->pluck('ultraviolets.total_berat')
                ->first();
            $nettoWeightFinishUltraviolet = DB::table('ultraviolets')
                ->where('ultraviolets.status_sorting',1)
                ->where('ultraviolets.id_share_line', $this->share_line)
                ->where('ultraviolets.id_production', $this->production)
                ->where('ultraviolets.id_label', $this->label)
                ->where('ultraviolets.no_bagian',$newNumber)
                ->pluck('ultraviolets.berat_netto_ultraviolet')
                ->first();
            $shrinkFinishUltraviolet = DB::table('ultraviolets')
                ->where('ultraviolets.status_sorting',1)
                ->where('ultraviolets.id_share_line', $this->share_line)
                ->where('ultraviolets.id_production', $this->production)
                ->where('ultraviolets.id_label', $this->label)
                ->where('ultraviolets.no_bagian',$newNumber)
                ->pluck('ultraviolets.susut_ultraviolet')
                ->first();
            $productRejectUltraviolet = DB::table('ultraviolets')
                ->where('ultraviolets.status_sorting',0)
                ->where('ultraviolets.id_share_line', $this->share_line)
                ->where('ultraviolets.id_production', $this->production)
                ->where('ultraviolets.id_label', $this->label)
                ->where('ultraviolets.no_bagian',$newNumber)
                ->where('ultraviolets.produk_bahan_baku', 'LIKE', '%Jamur UV%')
                ->pluck('ultraviolets.produk_bahan_baku')
                ->first();
            $totalWeightRejectUltraviolet = DB::table('ultraviolets')
                ->where('ultraviolets.status_sorting',0)
                ->where('ultraviolets.id_share_line', $this->share_line)
                ->where('ultraviolets.id_production', $this->production)
                ->where('ultraviolets.id_label', $this->label)
                ->where('ultraviolets.no_bagian',$newNumber)
                ->where('ultraviolets.produk_bahan_baku', 'LIKE', '%Jamur UV%')
                ->pluck('ultraviolets.total_berat')
                ->first();
            $dataSumNetto = DB::table('ultraviolets')
                //->where('ultraviolets.status_ultraviolet',1)
                ->where('ultraviolets.id_share_line', $this->share_line)
                ->where('ultraviolets.id_production', $this->production)
                ->where('ultraviolets.id_label', $this->label)
                ->whereNot('ultraviolets.berat_bruto_ultraviolet',0)
                ->whereNot('ultraviolets.berat_keranjang_ultraviolet',0)
                ->whereNot('ultraviolets.berat_netto_ultraviolet',0)
                //->whereNot('ultraviolets.susut_ultraviolet',null)
                ->whereNotIn('ultraviolets.status_ultraviolet',[95,96,97,98,99])
                ->pluck('ultraviolets.berat_netto_ultraviolet')
                ->sum();
            $calcFinishPercents = number_format(($nettoWeightFinishUltraviolet/$dataSumNetto)*100,2) . '%';
            $calcRejectPercents = number_format(($nettoWeightRejectUltraviolet/$dataSumNetto)*100,2) . '%';
            array_push($dataUVArray, [
                'number' => $newNumber,
                'product_finish' => $productFinishUltraviolet,
                'finish_total' => $totalWeightFinishUltraviolet,
                'finish_netto' => $nettoWeightFinishUltraviolet,
                'product_reject' => $productRejectUltraviolet,
                'reject_total' => $totalWeightRejectUltraviolet,
                'shrink' => $shrinkFinishUltraviolet,
                'percent_finish' => $calcFinishPercents,
                'percent_reject' => $calcRejectPercents
            ]);
        } */
        $dataUltravioletProduct = [];
        $dataUltravioletProduct = array_fill_keys(array_keys($dataUltravioletProduct), 0);
        $dataUltravioletByProduct = [];
        $dataUltravioletByProduct = array_fill_keys(array_keys($dataUltravioletByProduct), 0);
        $dataFinishSorting = DB::table('sortings')
            //->where('sortings.status_sorting',1)
            ->where('sortings.id_share_line', $this->share_line)
            ->where('sortings.id_production', $this->production)
            ->where('sortings.id_label', $this->label)
            ->whereIn('sortings.status', [/* 0, */ 3])
            ->whereNot('sortings.berat_bruto_sorting', 0)
            ->whereNot('sortings.berat_keranjang_sorting', 0)
            ->whereNot('sortings.berat_netto_sorting', 0)
            ->whereNot('sortings.susut_sorting', null)
            ->pluck('sortings.berat_netto_sorting')
            ->sum();
        $dataFinishCutting = DB::table('cuttings')
            //->where('cuttings.status_sorting',1)
            ->where('cuttings.id_share_line', $this->share_line)
            ->where('cuttings.id_production', $this->production)
            ->where('cuttings.id_label', $this->label)
            //->whereIn('cuttings.status',[/* 1, */3])
            ->whereIn('cuttings.status', [4, 3])
            ->whereNot('cuttings.status', 99)
            ->whereNot('cuttings.berat_bruto_cutting', 0)
            ->whereNot('cuttings.berat_keranjang_cutting', 0)
            ->whereNot('cuttings.berat_netto_cutting', 0)
            ->whereNot('cuttings.susut_cutting', null)
            ->pluck('cuttings.berat_netto_cutting')
            ->sum();
        $calcFinish = $dataFinishSorting + $dataFinishCutting;
        /* $dataInputTotalWeight = DB::table('ultraviolets')
            ->where('ultraviolets.id_share_line', $this->share_line)
            ->where('ultraviolets.id_production', $this->production)
            ->where('ultraviolets.id_label', $this->label)
            //->where('ultraviolets.status_sorting',1)
            //->whereNotIn('ultraviolets.status',[95,96,97,98,99])
            ->whereNotIn('ultraviolets.status_ultraviolet',[95,96,97,98,99])
            ->pluck('ultraviolets.berat_netto_ultraviolet')
            ->sum(); */
        $subTotalProductNetto = DB::table('ultraviolets')
            ->where('ultraviolets.id_share_line', $this->share_line)
            ->where('ultraviolets.id_production', $this->production)
            ->where('ultraviolets.id_label', $this->label)
            ->whereIn('ultraviolets.status_sorting', [1, 0])
            ->whereNot('ultraviolets.produk_bahan_baku', 'LIKE', '%Jamur UV%')
            ->whereNot('ultraviolets.produk_bahan_baku', 'LIKE', '%Jamur UV Jamur%')
            //->whereNotIn('ultraviolets.status',[95,96,97,98,99])
            ->whereNotIn('ultraviolets.status_ultraviolet', [95, 96, 97, 98, 99])
            ->pluck('ultraviolets.berat_netto_ultraviolet')
            ->sum();
        $subTotalProductPercent = number_format(($subTotalProductNetto / $calcFinish) * 100, 2);
        $subTotalByProductNetto = DB::table('ultraviolets')
            ->where('ultraviolets.id_share_line', $this->share_line)
            ->where('ultraviolets.id_production', $this->production)
            ->where('ultraviolets.id_label', $this->label)
            ->whereIn('ultraviolets.status_sorting', [0])
            ->where('ultraviolets.produk_bahan_baku', 'LIKE', '%Jamur UV%')
            //->whereNotIn('ultraviolets.status',[95,96,97,98,99])
            ->whereNotIn('ultraviolets.status_ultraviolet', [95, 96, 97, 98, 99])
            ->pluck('ultraviolets.berat_netto_ultraviolet')
            ->sum();
        $subTotalByProductPercent = number_format(($subTotalByProductNetto / $calcFinish) * 100, 2);
        $finalSumShrink = $calcFinish - ($subTotalProductNetto + $subTotalByProductNetto);
        $calcPercentsShrink = number_format(($finalSumShrink / $calcFinish) * 100, 2);
        $getDataUltravioletProduct = DB::table('ultraviolets')
            ->where('ultraviolets.id_share_line', $this->share_line)
            ->where('ultraviolets.id_production', $this->production)
            ->where('ultraviolets.id_label', $this->label)
            ->whereIn('ultraviolets.status_sorting', [1, 0])
            ->whereNot('ultraviolets.produk_bahan_baku', 'LIKE', '%Jamur UV%')
            ->whereNot('ultraviolets.produk_bahan_baku', 'LIKE', '%Jamur UV Jamur%')
            //->whereNotIn('ultraviolets.status',[95,96,97,98,99])
            ->whereNotIn('ultraviolets.status_ultraviolet', [95, 96, 97, 98, 99])
            ->select('ultraviolets.*')
            ->get();
        foreach ($getDataUltravioletProduct as $key => $getDataUltravioletProduct) {
            $sumTotalShrinkUltraviolet = DB::table('ultraviolets')
                ->where('ultraviolets.id_share_line', $this->share_line)
                ->where('ultraviolets.id_production', $this->production)
                ->where('ultraviolets.id_label', $this->label)
                ->where('ultraviolets.no_bagian', $getDataUltravioletProduct->no_bagian)
                ->where('ultraviolets.status_sorting', 1)
                //->whereNotIn('ultraviolets.status',[95,96,97,98,99])
                ->pluck('ultraviolets.susut_ultraviolet')
                ->sum();
            $sumTotalShrinkRejectUltraviolet = DB::table('ultraviolets')
                ->where('ultraviolets.id_share_line', $this->share_line)
                ->where('ultraviolets.id_production', $this->production)
                ->where('ultraviolets.id_label', $this->label)
                ->where('ultraviolets.no_bagian', $getDataUltravioletProduct->no_bagian)
                ->where('ultraviolets.status_sorting', 0)
                ->whereNotIn('ultraviolets.status_ultraviolet', [95, 96, 97, 98, 99])
                ->pluck('ultraviolets.berat_netto_ultraviolet')
                ->sum();
            $finalSumUltraviolet = $sumTotalShrinkUltraviolet - $sumTotalShrinkRejectUltraviolet;
            $calcForPercent = $calcFinish - $finalSumUltraviolet;
            $calcPercents = number_format(($getDataUltravioletProduct->berat_netto_ultraviolet / $calcFinish) * 100, 2);
            array_push($dataUltravioletProduct, [
                'number' => $getDataUltravioletProduct->no_bagian,
                'product' => $getDataUltravioletProduct->produk_bahan_baku,
                'target' => '-',
                'netto' => $getDataUltravioletProduct->berat_netto_ultraviolet,
                'percent' => $calcPercents,
                'deviation' => '0%',
            ]);
        }
        $getDataUltravioletByProduct = DB::table('ultraviolets')
            ->where('ultraviolets.id_share_line', $this->share_line)
            ->where('ultraviolets.id_production', $this->production)
            ->where('ultraviolets.id_label', $this->label)
            ->whereIn('ultraviolets.status_sorting', [0])
            ->where('ultraviolets.produk_bahan_baku', 'LIKE', '%Jamur UV%')
            //->where('ultraviolets.produk_bahan_baku','LIKE','%Jamur UV Jamur%')
            //->whereNotIn('ultraviolets.status',[95,96,97,98,99])
            ->whereNotIn('ultraviolets.status_ultraviolet', [95, 96, 97, 98, 99])
            ->select('ultraviolets.*')
            ->get();
        foreach ($getDataUltravioletByProduct as $key => $getDataUltravioletByProduct) {
            $sumTotalShrinkUltraviolet = DB::table('ultraviolets')
                ->where('ultraviolets.id_share_line', $this->share_line)
                ->where('ultraviolets.id_production', $this->production)
                ->where('ultraviolets.id_label', $this->label)
                ->where('ultraviolets.no_bagian', $getDataUltravioletByProduct->no_bagian)
                ->where('ultraviolets.status_sorting', 1)
                //->whereNotIn('ultraviolets.status',[95,96,97,98,99])
                ->whereNotIn('ultraviolets.status_ultraviolet', [95, 96, 97, 98, 99])
                ->pluck('ultraviolets.susut_ultraviolet')
                ->sum();
            $sumTotalShrinkRejectUltraviolet = DB::table('ultraviolets')
                ->where('ultraviolets.id_share_line', $this->share_line)
                ->where('ultraviolets.id_production', $this->production)
                ->where('ultraviolets.id_label', $this->label)
                ->where('ultraviolets.no_bagian', $getDataUltravioletByProduct->no_bagian)
                ->where('ultraviolets.status_sorting', 0)
                //->whereNotIn('ultraviolets.status',[95,96,97,98,99])
                ->whereNotIn('ultraviolets.status_ultraviolet', [95, 96, 97, 98, 99])
                ->pluck('ultraviolets.berat_netto_ultraviolet')
                ->sum();
            $finalSumUltraviolet = $sumTotalShrinkUltraviolet - $sumTotalShrinkRejectUltraviolet;
            $calcForPercent = $calcFinish - $finalSumUltraviolet;
            $calcPercents = number_format(($getDataUltravioletByProduct->berat_netto_ultraviolet / $calcFinish) * 100, 2);
            array_push($dataUltravioletByProduct, [
                'number' => $getDataUltravioletByProduct->no_bagian,
                'product' => $getDataUltravioletByProduct->produk_bahan_baku,
                'target' => '-',
                'netto' => $getDataUltravioletByProduct->berat_netto_ultraviolet,
                'percent' => $calcPercents,
                'deviation' => '0%',
            ]);
        }
        $pluckFirstUltraviolet = DB::table('ultraviolets')
            ->where('ultraviolets.id_share_line', $this->share_line)
            ->where('ultraviolets.id_production', $this->production)
            ->where('ultraviolets.id_label', $this->label)
            /* ->latest('ultraviolets.id') */
            ->pluck('ultraviolets.created_at')
            ->first();
        $pluckLastUltraviolet = DB::table('ultraviolets')
            ->where('ultraviolets.id_share_line', $this->share_line)
            ->where('ultraviolets.id_production', $this->production)
            ->where('ultraviolets.id_label', $this->label)
            ->latest('ultraviolets.id')
            ->pluck('ultraviolets.created_at')
            ->first();
        $dataShareLine = DB::table('share_lines')
            ->join('shifts', 'shifts.id', 'share_lines.shift')
            ->join('users as leader', 'leader.id', 'share_lines.id_leader')
            ->join('users as supervisor', 'supervisor.id', 'share_lines.id_supervisor')
            ->select('share_lines.*', 'shifts.shift', 'leader.name as leader', 'supervisor.name as supervisor')
            ->where('share_lines.id', $this->share_line)
            ->first();
        $pluckDataUserShareLine = DB::table('share_lines')
            ->where('share_lines.id', $this->share_line)
            ->pluck('share_lines.id_user_line')
            ->first();
        $explodedUserLine = explode(',', $pluckDataUserShareLine);
        $usersForLine = DB::table('users')
            ->select('users.name')
            ->whereIn('users.id', $explodedUserLine)
            ->get();
        return view('report.uv-global', [
            'getLabels' => $getLabels,
            'dataShareLine' => $dataShareLine,
            'usersForLine' => $usersForLine,
            'pluckFirstUltraviolet' => $pluckFirstUltraviolet,
            'pluckLastUltraviolet' => $pluckLastUltraviolet,
            /* 'dataUltraviolet' => $dataUltraviolet */
            'dataInputTotalWeight' => number_format($calcFinish, 2),
            'finalSumShrink' => number_format($finalSumShrink, 2),
            'calcPercentsShrink' => number_format($calcPercentsShrink, 2),
            'subTotalProductNetto' => number_format($subTotalProductNetto, 2),
            'subTotalProductPercent' => number_format($subTotalProductPercent, 2),
            'subTotalByProductNetto' => number_format($subTotalByProductNetto, 2),
            'subTotalByProductPercent' => number_format($subTotalByProductPercent, 2),
            'dataUltravioletProduct' => $dataUltravioletProduct,
            'dataUltravioletByProduct' => $dataUltravioletByProduct,
        ])
            ->with('dataUltravioletProduct', json_encode($dataUltravioletProduct, true))
            ->with('dataUltravioletByProduct', json_encode($dataUltravioletByProduct, true));
    }
}
