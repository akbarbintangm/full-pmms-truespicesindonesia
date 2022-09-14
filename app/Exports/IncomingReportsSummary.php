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

class IncomingReportsSummary implements FromView
{
    use Exportable;

    public function label(int $idl)
    {
        $this->idl = $idl;
        return $this;
    }

    public function date(string $date)
    {
        $this->date = $date;
        return $this;
    }

    public function truckNumber(string $truckNumber)
    {
        $this->truck_number = $truckNumber;
        return $this;
    }

    public function container(string $container)
    {
        $this->container = $container;
        return $this;
    }

    public function view(): View
    {
        $dataLabel = DB::table('labels')
            ->join('raw_materials','raw_materials.id','labels.id_bahan_baku')
            ->join('suppliers','suppliers.id','labels.id_supplier')
            ->select(
                'labels.*',
                'raw_materials.nama_bahan_baku',
                'suppliers.nama_supplier'
            )
            ->where('labels.id',$this->idl)
            ->first();
        $sumSackTotal = DB::table('label_details')->select('label_details.berat_sak')->where('id_label',$this->idl)->pluck('label_details.berat_sak')->count();
        $sumBrutoTotal = DB::table('label_details')->select('label_details.berat_bruto')->where('id_label',$this->idl)->pluck('label_details.berat_bruto')->sum();
        $pluckDataSack = DB::table('label_details')->select('label_details.berat_sak')->where('id_label',$this->idl)->pluck('label_details.berat_sak')->first();
        $sumNettoTotal = DB::table('label_details')->select('label_details.berat_netto')->where('id_label',$this->idl)->pluck('label_details.berat_netto')->sum();
        $deviationTotal = $dataLabel->berat_estimasi - $sumNettoTotal;
        return view('report.incoming-summary', [
            'dataLabel' => $dataLabel,
            'sumSackTotal' => $sumSackTotal,
            'sumBrutoTotal' => $sumBrutoTotal,
            'pluckDataSack' => $pluckDataSack,
            'sumNettoTotal' => $sumNettoTotal,
            'deviationTotal' => $deviationTotal,
            'truckNumber' => $this->truck_number,
            'container' => $this->container
        ]);
    }
}
