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

class LabelYZ implements FromView , WithStyles
{
    use Exportable;

    public function share_line(int $id)
    {
        $this->id = $id;
        return $this;
    }

    public function production(int $idp)
    {
        $this->idp = $idp;
        return $this;
    }

    public function label(int $idl)
    {
        $this->idl = $idl;
        return $this;
    }

    public function number($number)
    {
        $this->number = $number;
        return $this;
    }

    public function status(string $status)
    {
        $this->status = $status;
        return $this;
    }

    public function styles(Worksheet $sheet)
    {
        foreach (range('A', 'D') as $column) {
            $sheet->getColumnDimension($column)->setAutoSize(true);
        }
        $sheet->setTitle('Label Y & Z - Tidak di UV');
        return $sheet;
    }

    public function view(): View
    {
        $printAllNotUVLabel = DB::table('ultraviolets')
            ->join('labels', 'labels.id', 'ultraviolets.id_label')
            ->join('raw_materials', 'raw_materials.id', 'labels.id_bahan_baku')
            ->select('ultraviolets.*','raw_materials.nama_bahan_baku')
            ->where('ultraviolets.id_share_line', $this->id)
            ->where('ultraviolets.id_production', $this->idp)
            ->where('ultraviolets.id_label', $this->idl)
            ->where('ultraviolets.status_final',1)
            ->whereIn('ultraviolets.id', $this->number)
            //->whereIn('ultraviolets.status',[95])
            ->whereIn('ultraviolets.status_ultraviolet',[95])
            //->whereNotIn('ultraviolets.status',[0,1,96,97,98,99])
            ->whereNotIn('ultraviolets.status_ultraviolet',[0,1,96,97,98,99])
            ->get();
        if($this->status == 'ultraviolet') {
            foreach ($printAllNotUVLabel as $key => $printAllNotUVLabel) {
                $dataReturnLabel[] = [
                    'produk_bahan_baku' => $printAllNotUVLabel->produk_bahan_baku,
                    'label_ultraviolet' => $printAllNotUVLabel->label_ultraviolet,
                    'label_ultraviolet_barcode' => $printAllNotUVLabel->label_ultraviolet_barcode,
                    'ketentuan_karung' => $printAllNotUVLabel->berat_netto_ultraviolet
                ];
            }
            return view('report.label-y-z', [
                'printAllNotUVLabel' => $printAllNotUVLabel,
                'dataReturnLabel' => $dataReturnLabel
            ])->with('dataReturnLabel', json_encode($dataReturnLabel, true));
        } else if($this->status == 'residual') {
            foreach($printAllNotUVLabel as $key=>$printAllNotUVLabel) {
                $explodedSack[] = DB::table('ultraviolets')
                    ->where('ultraviolets.id_share_line', $this->id)
                    ->where('ultraviolets.id_production', $this->idp)
                    ->where('ultraviolets.id_label', $this->idl)
                    ->where('ultraviolets.status_sorting', 1)
                    ->where('ultraviolets.status_final',1)
                    ->where('ultraviolets.id', $this->number[$key])
                    //->whereIn('ultraviolets.status',[95])
                    ->whereIn('ultraviolets.status_ultraviolet',[95])
                    //->whereNotIn('ultraviolets.status',[0,1,96,97,98,99])
                    ->whereNotIn('ultraviolets.status_ultraviolet',[0,1,96,97,98,99])
                    ->pluck('ultraviolets.hasil_bagi_karung')
                    ->first();
            }
            foreach ($explodedSack as $key => $explodedLabel) {
                $explodedLabelNew = DB::table('ultraviolets')
                    ->where('ultraviolets.id_share_line', $this->id)
                    ->where('ultraviolets.id_production', $this->idp)
                    ->where('ultraviolets.id_label', $this->idl)
                    ->where('ultraviolets.status_sorting', 1)
                    ->where('ultraviolets.status_final',1)
                    ->where('ultraviolets.id', $this->number[$key])
                    //->whereIn('ultraviolets.status',[95])
                    ->whereIn('ultraviolets.status_ultraviolet',[95])
                    //->whereNotIn('ultraviolets.status',[0,1,96,97,98,99])
                    ->whereNotIn('ultraviolets.status_ultraviolet',[0,1,96,97,98,99])
                    ->pluck('ultraviolets.label_ultraviolet')
                    ->first();
                $explodedLabelBarcodeNew = DB::table('ultraviolets')
                    ->where('ultraviolets.id_share_line', $this->id)
                    ->where('ultraviolets.id_production', $this->idp)
                    ->where('ultraviolets.id_label', $this->idl)
                    ->where('ultraviolets.status_sorting', 1)
                    ->where('ultraviolets.status_final',1)
                    ->where('ultraviolets.id', $this->number[$key])
                    //->whereIn('ultraviolets.status',[95])
                    ->whereIn('ultraviolets.status_ultraviolet',[95])
                    //->whereNotIn('ultraviolets.status',[0,1,96,97,98,99])
                    ->whereNotIn('ultraviolets.status_ultraviolet',[0,1,96,97,98,99])
                    ->pluck('ultraviolets.label_ultraviolet_barcode')
                    ->first();
                $explodedProductNew = DB::table('ultraviolets')
                    ->where('ultraviolets.id_share_line', $this->id)
                    ->where('ultraviolets.id_production', $this->idp)
                    ->where('ultraviolets.id_label', $this->idl)
                    ->where('ultraviolets.status_sorting', 1)
                    ->where('ultraviolets.status_final',1)
                    ->where('ultraviolets.id', $this->number[$key])
                    //->whereIn('ultraviolets.status',[95])
                    ->whereIn('ultraviolets.status_ultraviolet',[95])
                    //->whereNotIn('ultraviolets.status',[0,1,96,97,98,99])
                    ->whereNotIn('ultraviolets.status_ultraviolet',[0,1,96,97,98,99])
                    ->pluck('ultraviolets.produk_bahan_baku')
                    ->first();
                $explodedNettoNew = DB::table('ultraviolets')
                    ->where('ultraviolets.id_share_line', $this->id)
                    ->where('ultraviolets.id_production', $this->idp)
                    ->where('ultraviolets.id_label', $this->idl)
                    ->where('ultraviolets.status_sorting', 1)
                    ->where('ultraviolets.status_final',1)
                    ->where('ultraviolets.id', $this->number[$key])
                    //->whereIn('ultraviolets.status',[95])
                    ->whereIn('ultraviolets.status_ultraviolet',[95])
                    //->whereNotIn('ultraviolets.status',[0,1,96,97,98,99])
                    ->whereNotIn('ultraviolets.status_ultraviolet',[0,1,96,97,98,99])
                    ->pluck('ultraviolets.ketentuan_karung')
                    ->first();
                for($valueKey = 0; $valueKey < $explodedSack[$key]; $valueKey++) {
                    $dataReturnLabel[] = [
                        'produk_bahan_baku' => $explodedProductNew,
                        'label_ultraviolet' => $explodedLabelNew.'/'.$valueKey+1,
                        'label_ultraviolet_barcode' => $explodedLabelBarcodeNew.$valueKey+1,
                        'ketentuan_karung' => number_format($explodedNettoNew,0)
                    ];
                }
            }
            return view('report.label-y-z', [
                'printAllNotUVLabel' => $printAllNotUVLabel,
                'dataReturnLabel' => $dataReturnLabel
            ])->with('dataReturnLabel', json_encode($dataReturnLabel, true));
        }
    }
}
