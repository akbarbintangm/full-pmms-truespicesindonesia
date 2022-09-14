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
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing;

class IncomingReportsGlobal implements FromView
{
    use Exportable;

    public function label(int $idl)
    {
        $this->idl = $idl;
        return $this;
    }

    public function startDate(int $startDate)
    {
        $this->start_date = $start_date;
        return $this;
    }

    public function endDate(int $endDate)
    {
        $this->end_date = $end_date;
        return $this;
    }

    public function view(): View
    {
        $pluckDataSack = DB::table('label_details')->where('id_label',$this->idl)->pluck('berat_sak')->first();
        $pluckDateLabel = DB::table('labels')->where('labels.id',$this->idl)->pluck('created_at')->first();
        $dataGlobal = DB::table('label_details')
            ->join('labels','labels.id','label_details.id_label')
            ->join('raw_materials','raw_materials.id','labels.id_bahan_baku')
            ->select(
                'label_details.*',
                'raw_materials.nama_bahan_baku',
            )->where('labels.id',$this->idl)
            ->whereBetween('label_details.created_at', array($this->start_date, $this->end_date))
            ->whereBetween('label_details.created_at', array($this->start_date, $this->end_date))
            ->get();
        return view('report.incoming-global', [
            'dataGlobal' => $dataGlobal,
            'pluckDataSack' => $pluckDataSack,
            'pluckDateLabel' => $pluckDateLabel
        ]);
    }
}
