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

class LabelZ implements FromView, WithStyles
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
        foreach (range('A', 'C') as $column) {
            $sheet->getColumnDimension($column)->setAutoSize(true);
        }
        if ($this->status == 'ultraviolet') {
            $sheet->setTitle('Label Z - Reject UV');
            return $sheet;
        }
        if ($this->status == 'sorting') {
            $sheet->setTitle('Label Z - Reject Sortir');
            return $sheet;
        }
    }

    public function view(): View
    {
        $printAllRejectLabel = DB::table('ultraviolets')
            ->join('labels', 'labels.id', 'ultraviolets.id_label')
            ->join('raw_materials', 'raw_materials.id', 'labels.id_bahan_baku')
            ->select('ultraviolets.*', 'raw_materials.nama_bahan_baku')
            ->where('ultraviolets.id_share_line', $this->id)
            ->where('ultraviolets.id_production', $this->idp)
            ->where('ultraviolets.id_label', $this->idl)
            ->where('ultraviolets.status_sorting', 0)
            ->whereIn('ultraviolets.id', $this->number)
            ->get();
        return view('report.label-z', [
            'printAllRejectLabel' => $printAllRejectLabel,
        ]);
    }
}
