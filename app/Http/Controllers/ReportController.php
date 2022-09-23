<?php

namespace App\Http\Controllers;

use App\Exports\CrackingReportsGlobal;
use App\Exports\CuttingReportsGlobal;
use App\Exports\IncomingReportsGlobal;
use App\Exports\IncomingReportsSummary;
use App\Exports\SortirReportsGlobal;
use App\Exports\TransferReportsGlobal;
use App\Exports\TransferReportsSummary;
use App\Exports\UVReportsGlobal;
use App\Exports\WIPReports;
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
    public function incoming_global(Request $request)
    {
        $dateStart = date('Y-m-d 00:00:00', strtotime($request['date_start']));
        $dateEnd = date('Y-m-d 23:59:59', strtotime($request['date_end']));
        $printExcel = (new IncomingReportsGlobal)->label($request['label'])->startDate($dateStart)->endDate($dateEnd)->download('Global Report - Incoming | ' . date($dateStart).' - ' . date($dateEnd) . '.xlsx');
        if($printExcel) {
            return $printExcel;
            //return json_encode(['code'=>1,'message'=>'Print Berhasil']);
        } else {
            //return json_encode(['code'=>0,'message'=>'Print Error']);
        }
    }

    public function incoming_summary(Request $request)
    {
        $date = date('Y-m-d', strtotime($request['date']));
        $printExcel = (new IncomingReportsSummary)->label($request['label'])->date($date)->truckNumber($request['truck_number'])->container($request['container'])->download('Summary Report - Incoming | '. date($date). '.xlsx');
        if($printExcel) {
            return $printExcel;
            //return json_encode(['code'=>1,'message'=>'Print Berhasil']);
        } else {
            //return json_encode(['code'=>0,'message'=>'Print Error']);
        }
    }

    public function transfer_global(Request $request)
    {
        $dateStart = date('Y-m-d 00:00:00', strtotime($request['date_start']));
        $dateEnd = date('Y-m-d 23:59:59', strtotime($request['date_end']));
        $printExcel = (new TransferReportsGlobal)->label($request['label'])->startDate($dateStart)->endDate($dateEnd)->download('Global Report - Trf. Produksi | ' . date($dateStart) . ' - ' . date($dateEnd) . '.xlsx');
        if ($printExcel) {
            return $printExcel;
            //return json_encode(['code'=>1,'message'=>'Print Berhasil']);
        } else {
            //return json_encode(['code'=>0,'message'=>'Print Error']);
        }
    }

    public function transfer_summary(Request $request)
    {
        $date = date('Y-m-d', strtotime($request['date']));
        $printExcel = (new TransferReportsSummary)->label($request['label'])->date($date)->download('Summary Report - Trf. Produksi | ' . date($date) . '.xlsx');
        if ($printExcel) {
            return $printExcel;
            //return json_encode(['code'=>1,'message'=>'Print Berhasil']);
        } else {
            //return json_encode(['code'=>0,'message'=>'Print Error']);
        }
    }

    public function cracking_day(Request $request)
    {
        
        $printExcel = (new CrackingReportsGlobal)->download('Laporan Cracking | X.KAY.EFT.1.xlsx');
        if ($printExcel) {
            return $printExcel;
            //return json_encode(['code'=>1,'message'=>'Print Berhasil']);
        } else {
            //return json_encode(['code'=>0,'message'=>'Print Error']);
        }
    }

    public function sortir_day(Request $request)
    {

        $printExcel = (new SortirReportsGlobal)->download('Laporan Sortir | X.KAY.EFT.1.xlsx');
        if ($printExcel) {
            return $printExcel;
            //return json_encode(['code'=>1,'message'=>'Print Berhasil']);
        } else {
            //return json_encode(['code'=>0,'message'=>'Print Error']);
        }
    }
    public function cutting_day(Request $request)
    {

        $printExcel = (new CuttingReportsGlobal)->download('Laporan Cutting | X.KAY.EFT.1.xlsx');
        if ($printExcel) {
            return $printExcel;
            //return json_encode(['code'=>1,'message'=>'Print Berhasil']);
        } else {
            //return json_encode(['code'=>0,'message'=>'Print Error']);
        }
    }
    public function ultraviolet_day(Request $request)
    {

        $printExcel = (new UVReportsGlobal)->download('Laporan UV | X.KAY.EFT.1.xlsx');
        if ($printExcel) {
            return $printExcel;
            //return json_encode(['code'=>1,'message'=>'Print Berhasil']);
        } else {
            //return json_encode(['code'=>0,'message'=>'Print Error']);
        }
    }

    public function wip_report(Request $request)
    {
        $date = date('Y-m-d', strtotime($request['date']));
        $printExcel = (new WIPReports)->download('Laporan Pallet - P1.xlsx');
        if($printExcel) {
            return $printExcel;
            //return json_encode(['code'=>1,'message'=>'Print Berhasil']);
        } else {
            //return json_encode(['code'=>0,'message'=>'Print Error']);
        }
    }
    

}
