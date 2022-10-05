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

class LabelX implements FromView , WithStyles 
{
    use Exportable;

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

      public function styles(Worksheet $sheet) {

        $fetchLabel = DB::table('labels')->where('id', $this->idl)->pluck('label')->first();

        foreach (range('A', 'C') as $column) {
            $sheet->getColumnDimension($column)->setAutoSize(true);
        }
        $sheet->setTitle('Label X - ' . $fetchLabel);
        return $sheet;
      }

    public function view(): View
    {
        $labels = DB::table('label_details')
            ->join('labels', 'labels.id', 'label_details.id_label')
            ->join('raw_materials', 'raw_materials.id', 'labels.id_bahan_baku')
            ->select(
                'label_details.*',
                'raw_materials.nama_bahan_baku'
            )
            ->where('labels.id', $this->idl)
            ->where('label_details.id_label', $this->idl)
            ->whereIn('label_details.no_bagian', $this->number)
            ->get();
        return view('report.label-x', [
            'labels' => $labels
        ]);
    }
}
