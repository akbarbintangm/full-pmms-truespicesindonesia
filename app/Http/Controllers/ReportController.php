<?php

namespace App\Http\Controllers;

use App\Exports\CrackingReportsGlobal;
use App\Exports\CuttingReportsGlobal;
use App\Exports\IncomingReportsGlobal;
use App\Exports\IncomingReportsSummary;
use App\Exports\SortingReportsGlobal;
use App\Exports\TransferReportsGlobal;
use App\Exports\TransferReportsSummary;
use App\Exports\UVReportsGlobal;
use App\Exports\WIPReports;

use App\Exports\LabelX;
use App\Exports\LabelY;
use App\Exports\LabelZ;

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
use DataTables;
use Response;
use \Kbs1\Abbreviations\HasAbbreviation;
use Maatwebsite\Excel\Facades\Excel;

class ReportController extends Controller
{
    public function label_x(Request $request)
    {
        $number = str_replace('-',',',$request['number']);
        $numbers = explode(',',$number);
        $fetchLabel = DB::table('labels')->where('id',$request['label'])->pluck('label')->first();
        $printExcel = (new LabelX)->label($request['label'])->number($numbers)->download('Data Label Incoming | '.$fetchLabel.'.xlsx');
        if($printExcel) { return $printExcel; }
    }

    public function label_y(Request $request)
    {
        $number = str_replace('-',',',$request['number']);
        $numbers = explode(',',$number);
        $fetchLabel = DB::table('labels')->where('id',$request['label'])->pluck('label')->first();
        $printExcel = (new LabelY)->share_line($request['share_line'])->production($request['production'])->label($request['label'])->number($numbers)->download('Data Finish Ultraviolet | '.$fetchLabel.'.xlsx');
        if($printExcel) { return $printExcel; }
    }

    public function label_z(Request $request)
    {
        $number = str_replace('-',',',$request['number']);
        $numbers = explode(',',$number);
        $fetchLabel = DB::table('labels')->where('id',$request['label'])->pluck('label')->first();
        $printExcel = (new LabelZ)->share_line($request['share_line'])->production($request['production'])->label($request['label'])->number($numbers)->download('Data Reject Ultraviolet | '.$fetchLabel.'.xlsx');
        if($printExcel) { return $printExcel; }
    }

    public function incoming_global(Request $request)
    {
        $dateStart = date('Y-m-d 00:00:00', strtotime($request['date_start']));
        $dateEnd = date('Y-m-d 23:59:59', strtotime($request['date_end']));
        $printExcel = (new IncomingReportsGlobal)->label($request['label'])->startDate($dateStart)->endDate($dateEnd)->download('Global Report - Incoming | ' . date($dateStart).' - ' . date($dateEnd) . '.xlsx');
        if($printExcel) { return $printExcel; }
    }

    public function incoming_summary(Request $request)
    {
        $date = date('Y-m-d', strtotime($request['date']));
        $printExcel = (new IncomingReportsSummary)->label($request['label'])->date($date)->truckNumber($request['truck_number'])->container($request['container'])->download('Summary Report - Incoming | '. date($date). '.xlsx');
        if($printExcel) { return $printExcel; }
    }

    public function transfer_global(Request $request)
    {
        $dateStart = date('Y-m-d 00:00:00', strtotime($request['date_start']));
        $dateEnd = date('Y-m-d 23:59:59', strtotime($request['date_end']));
        $printExcel = (new TransferReportsGlobal)->label($request['label'])->startDate($dateStart)->endDate($dateEnd)->download('Global Report - Trf. Produksi | ' . date($dateStart) . ' - ' . date($dateEnd) . '.xlsx');
        if($printExcel) { return $printExcel; }
    }

    public function transfer_summary(Request $request)
    {
        $date = date('Y-m-d', strtotime($request['date']));
        $printExcel = (new TransferReportsSummary)->label($request['label'])->date($date)->download('Summary Report - Trf. Produksi | ' . date($date) . '.xlsx');
        if($printExcel) { return $printExcel; }
    }

    public function cracking_day(Request $request)
    {
        $fetchLabel = DB::table('labels')->where('id',$request['label'])->pluck('label')->first();
        $printExcel = (new CrackingReportsGlobal)->production($request['production'])->label($request['label'])->download('Laporan Cracking | '.$fetchLabel.'.xlsx');
        if($printExcel) { return $printExcel; }
    }

    public function sorting_day(Request $request)
    {
        $fetchLabel = DB::table('labels')->where('id',$request['label'])->pluck('label')->first();
        $printExcel = (new SortingReportsGlobal)->share_line($request['share_line'])->production($request['production'])->label($request['label'])->download('Laporan Sortir | '.$fetchLabel.'.xlsx');
        if($printExcel) { return $printExcel; }
    }

    public function cutting_day(Request $request)
    {
        $fetchLabel = DB::table('labels')->where('id',$request['label'])->pluck('label')->first();
        $printExcel = (new CuttingReportsGlobal)->share_line($request['share_line'])->production($request['production'])->label($request['label'])->download('Laporan Cutting | '.$fetchLabel.'.xlsx');
        if($printExcel) { return $printExcel; }
    }

    public function ultraviolet_day(Request $request)
    {
        /* $pluckNumberUltraviolet = DB::table('ultraviolets')
            ->select('ultraviolets.no_bagian')
            ->where('ultraviolets.id_share_line', $request['share_line'])
            ->where('ultraviolets.id_production', $request['production'])
            ->where('ultraviolets.id_label', $request['label'])
            ->get()
            ->groupBy('ultraviolets.no_bagian');
        $dataUVArray = [];
        $dataUVArray = array_fill_keys(array_keys($dataUVArray), 0);
        foreach($pluckNumberUltraviolet as $key=>$pluckNumberUltraviolet) {
            $newNumber = $key;
            $productFinishUltraviolet = DB::table('ultraviolets')
                ->where('ultraviolets.status_sorting',1)
                ->where('ultraviolets.id_share_line', $request['share_line'])
                ->where('ultraviolets.id_production', $request['production'])
                ->where('ultraviolets.id_label', $request['label'])
                ->where('ultraviolets.no_bagian',$newNumber)
                ->pluck('ultraviolets.produk_bahan_baku')
                ->first();
            $totalWeightFinishUltraviolet = DB::table('ultraviolets')
                ->where('ultraviolets.status_sorting',1)
                ->where('ultraviolets.id_share_line', $request['share_line'])
                ->where('ultraviolets.id_production', $request['production'])
                ->where('ultraviolets.id_label', $request['label'])
                ->where('ultraviolets.no_bagian',$newNumber)
                ->pluck('ultraviolets.total_berat')
                ->first();
            $nettoWeightFinishUltraviolet = DB::table('ultraviolets')
                ->where('ultraviolets.status_sorting',1)
                ->where('ultraviolets.id_share_line', $request['share_line'])
                ->where('ultraviolets.id_production', $request['production'])
                ->where('ultraviolets.id_label', $request['label'])
                ->where('ultraviolets.no_bagian',$newNumber)
                ->pluck('ultraviolets.berat_netto_ultraviolet')
                ->first();
            $shrinkFinishUltraviolet = DB::table('ultraviolets')
                ->where('ultraviolets.status_sorting',1)
                ->where('ultraviolets.id_share_line', $request['share_line'])
                ->where('ultraviolets.id_production', $request['production'])
                ->where('ultraviolets.id_label', $request['label'])
                ->where('ultraviolets.no_bagian',$newNumber)
                ->pluck('ultraviolets.susut_ultraviolet')
                ->first();
            $productFinishReject = DB::table('ultraviolets')
                ->where('ultraviolets.status_sorting',0)
                ->where('ultraviolets.id_share_line', $request['share_line'])
                ->where('ultraviolets.id_production', $request['production'])
                ->where('ultraviolets.id_label', $request['label'])
                ->where('ultraviolets.no_bagian',$newNumber)
                ->pluck('ultraviolets.produk_bahan_baku')
                ->first();
            $totalWeightRejectUltraviolet = DB::table('ultraviolets')
                ->where('ultraviolets.status_sorting',0)
                ->where('ultraviolets.id_share_line', $request['share_line'])
                ->where('ultraviolets.id_production', $request['production'])
                ->where('ultraviolets.id_label', $request['label'])
                ->where('ultraviolets.no_bagian',$newNumber)
                ->pluck('ultraviolets.total_berat')
                ->first();
            array_push($dataUVArray, [
                'number' => $newNumber,
                'product_finish' => $productFinishUltraviolet,
                'finish_total' => $totalWeightFinishUltraviolet,
                'finish_netto' => $nettoWeightFinishUltraviolet,
                'product_reject' => $productFinishReject,
                'reject_total' => $totalWeightRejectUltraviolet,
                'shrink' => $shrinkFinishUltraviolet,
            ]);
        } */
        $fetchLabel = DB::table('labels')->where('id',$request['label'])->pluck('label')->first();
        $printExcel = (new UVReportsGlobal)->share_line($request['share_line'])->production($request['production'])->label($request['label'])->download('Laporan UV | '.$fetchLabel.'.xlsx');
        if($printExcel) { return $printExcel; }
    }

    public function wip_report(Request $request)
    {
        $fetchIDPallet = DB::table('work_in_progress')->where('id',$request['wip'])->pluck('id_pallet_production')->first();
        $fetchCodePallet = DB::table('pallet_productions')->where('id',$fetchIDPallet)->pluck('pallet_code')->first();
        $replaceCodePallet = str_replace('/', '-', $fetchCodePallet);
        $date = date('Y-m-d', strtotime($request['date']));
        $printExcel = (new WIPReports)->wip($request['wip'])->date($date)->download('Laporan Pallet - '.$replaceCodePallet.'.xlsx');
        if($printExcel) { return $printExcel; }
    }
}
