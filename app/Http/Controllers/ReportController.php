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
// use App\Exports\WIPReports;

use App\Exports\HomeStockOpnameReports;
use App\Exports\LabelX;
use App\Exports\LabelY;
use App\Exports\LabelY_by_product;
use App\Exports\LabelYZ;
use App\Exports\LabelZ;
use App\Exports\MetalDetectorReports;
use App\Exports\ProductionReportsSummary;
use App\Exports\ProductionReportsSummaryPO;
use App\Exports\ProductionReportsByLine;
use App\Exports\RapidTestMainReports;
use App\Exports\RapidTestReprocessReports;
use App\Exports\RackingReports;
use App\Exports\AuthorityProductReports;
use App\Exports\ShipmentsReports;
use App\Exports\ShipmentsTemplateReports;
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
use Kbs1\Abbreviations\HasAbbreviation;
use Maatwebsite\Excel\Facades\Excel;

class ReportController extends Controller
{
    public function stock_opname_report(Request $request)
    {
        $date = date('Y-m-d', strtotime($request['date']));
        $printExcel = (new HomeStockOpnameReports())->date($date)->download('Laporan Stock Opname (' . date('d-m-Y', strtotime($date)) . ').xlsx');
        if ($printExcel) {
            return $printExcel;
        }
    }

    public function label_x(Request $request)
    {
        $number = str_replace('-', ',', $request['number']);
        $numbers = explode(',', $number);
        $fetchLabel = DB::table('labels')
            ->where('id', $request['label'])
            ->pluck('label')
            ->first();
        $printExcel = (new LabelX())
            ->label($request['label'])
            ->number($numbers)
            ->download('Data Label Incoming | ' . $fetchLabel . '.xlsx');
        if ($printExcel) {
            return $printExcel;
        }
    }

    public function label_y(Request $request)
    {
        $number = str_replace('-', ',', $request['number']);
        $numbers = explode(',', $number);
        $fetchLabel = DB::table('labels')
            ->where('id', $request['label'])
            ->pluck('label')
            ->first();
        $printExcel = (new LabelY())
            ->share_line($request['share_line'])
            ->production($request['production'])
            ->label($request['label'])
            ->number($numbers)
            ->download('Finish Goods Label Y - UV | ' . $fetchLabel . '.xlsx');
        if ($printExcel) {
            return $printExcel;
        }
    }

    public function label_y_byproduct(Request $request)
    {
        $fetchLabel = DB::table('labels')
            ->where('id', $request['label'])
            ->pluck('label')
            ->first();
        $printExcel = (new LabelY_by_product())
            ->share_line($request['share_line'])
            ->production($request['production'])
            ->label($request['label'])
            ->number($request['number'])
            ->download('Finish By Product | ' . $fetchLabel . '.xlsx');
        if ($printExcel) {
            return $printExcel;
        }
    }

    public function label_y_z(Request $request)
    {
        $statusRequest = $request['status'];
        $number = str_replace('-', ',', $request['number']);
        $numbers = explode(',', $number);
        $fetchLabel = DB::table('labels')
            ->where('id', $request['label'])
            ->pluck('label')
            ->first();
        if ($statusRequest == 'ultraviolet') {
            $printExcel = (new LabelYZ())
                ->share_line($request['share_line'])
                ->production($request['production'])
                ->label($request['label'])
                ->number($numbers)
                ->status($request['status'])
                ->download('Reject Label Y & Z - Tidak di UV | ' . $fetchLabel . '.xlsx');
            if ($printExcel) {
                return $printExcel;
            }
        } elseif ($statusRequest == 'residual') {
            $printExcel = (new LabelYZ())
                ->share_line($request['share_line'])
                ->production($request['production'])
                ->label($request['label'])
                ->number($numbers)
                ->status($request['status'])
                ->download('Reject Label Y - Tidak di UV | ' . $fetchLabel . '.xlsx');
            if ($printExcel) {
                return $printExcel;
            }
        }
    }

    public function label_z(Request $request)
    {
        $statusRequest = $request['status'];
        $number = str_replace('-', ',', $request['number']);
        $numbers = explode(',', $number);
        $fetchLabel = DB::table('labels')
            ->where('id', $request['label'])
            ->pluck('label')
            ->first();
        if ($statusRequest == 'ultraviolet') {
            $printExcel = (new LabelZ())
                ->share_line($request['share_line'])
                ->production($request['production'])
                ->label($request['label'])
                ->number($numbers)
                ->status($request['status'])
                ->download('Reject Label Z - UV | ' . $fetchLabel . '.xlsx');
            if ($printExcel) {
                return $printExcel;
            }
        } elseif ($statusRequest == 'sorting') {
            $printExcel = (new LabelZ())
                ->share_line($request['share_line'])
                ->production($request['production'])
                ->label($request['label'])
                ->number($numbers)
                ->status($request['status'])
                ->download('Reject Label Z - Sortir | ' . $fetchLabel . '.xlsx');
            if ($printExcel) {
                return $printExcel;
            }
        }
    }

    public function incoming_global(Request $request)
    {
        $dateStart = date('d-m-Y', strtotime($request['date_start']));
        $dateEnd = date('d-m-Y', strtotime($request['date_end']));
        $firstDate = date('Y-m-d 00:00:00', strtotime($request['date_start']));
        $lastDate = date('Y-m-d 23:59:59', strtotime($request['date_end']));
        $fetchLabel = DB::table('labels')
            ->where('id', $request['label'])
            ->pluck('label')
            ->first();
        $printExcel = (new IncomingReportsGlobal())
            ->label($request['label'])
            ->startDate($firstDate)
            ->endDate($lastDate)
            ->download('Global Report - Incoming | ' . $fetchLabel . ' [ ' . date($dateStart) . ' - ' . date($dateEnd) . ' ].xlsx');
        if ($printExcel) {
            return $printExcel;
        }
    }

    public function incoming_summary(Request $request)
    {
        $date = date('d-m-Y', strtotime($request['date']));
        $firstDate = date('Y-m-d 00:00:00', strtotime($request['date']));
        $lastDate = date('Y-m-d 23:59:59', strtotime($request['date']));
        $fetchLabel = DB::table('labels')
            ->where('id', $request['label'])
            ->pluck('label')
            ->first();
        $printExcel = (new IncomingReportsSummary())
            ->label($request['label'])
            ->firstDate($firstDate)
            ->lastDate($lastDate)
            ->truckNumber($request['truck_number'])
            ->container($request['container'])
            ->estimation($request['estimation'])
            ->download('Summary Report - Incoming | ' . $fetchLabel . ' [ ' . date($date) . ' ].xlsx');
        if ($printExcel) {
            return $printExcel;
        }
    }

    public function production_summary(Request $request)
    {
        $exploded = str_replace('-', ',', $request['label']);
        $labels = explode(',', $exploded);
        $pluckSuperVisor = DB::table('users')
            ->where('id', $request['supervisor'])
            ->pluck('name')
            ->first();
        $getDate = DB::table('share_lines')
            ->where('id_production', $labels[0])
            ->where('id_label', $labels[1])
            ->where('id_supervisor', $request['supervisor'])
            ->where('shift', $request['shift'])
            ->pluck('created_at')
            ->first();
        $pluckLabel = DB::table('labels')
            ->join('raw_materials', 'raw_materials.id', 'labels.id_bahan_baku')
            ->where('labels.id', $labels[1])
            ->select('labels.*', 'raw_materials.kode_bahan_baku')
            ->pluck('raw_materials.kode_bahan_baku')
            ->first();
        $pluckSupplier = DB::table('labels')
            ->join('suppliers', 'suppliers.id', 'labels.id_supplier')
            ->where('labels.id', $labels[1])
            ->select('labels.*', 'suppliers.kode_supplier')
            ->pluck('suppliers.kode_supplier')
            ->first();
        $printExcel = (new ProductionReportsSummary())
            ->production($labels[0])
            ->label($labels[1])
            ->shift($request['shift'])
            ->supervisor($request['supervisor'])
            ->download('LAP. PROD | ' . $pluckLabel . '.' . $pluckSupplier . '-' . $request['shift'] . ' (' . $pluckSuperVisor . ') ' . date('d-m-Y', strtotime($getDate)) . '.xlsx');
        if ($printExcel) {
            return $printExcel;
        }
    }
    
    public function production_summary_home(Request $request)
    {
        $exploded = str_replace('-', ',', $request['label']);
        $labels = explode(',', $exploded);
        $pluckSuperVisor = DB::table('users')
            ->where('id', $request['supervisor'])
            ->pluck('name')
            ->first();
        $getDate = DB::table('share_lines')
            ->where('id_production', $request['production'])
            ->where('id_label', $request['label'])
            ->where('id_supervisor', $request['supervisor'])
            ->where('shift', $request['shift'])
            ->pluck('created_at')
            ->first();
        $pluckLabel = DB::table('labels')
            ->join('raw_materials', 'raw_materials.id', 'labels.id_bahan_baku')
            ->where('labels.id', $request['label'])
            ->select('labels.*', 'raw_materials.kode_bahan_baku')
            ->pluck('raw_materials.kode_bahan_baku')
            ->first();
        $pluckSupplier = DB::table('labels')
            ->join('suppliers', 'suppliers.id', 'labels.id_supplier')
            ->where('labels.id', $request['label'])
            ->select('labels.*', 'suppliers.kode_supplier')
            ->pluck('suppliers.kode_supplier')
            ->first();
        $printExcel = (new ProductionReportsSummary())
            ->production($request['production'])
            ->label($request['label'])
            ->shift($request['shift'])
            ->supervisor($request['supervisor'])
            ->download('LAP. PROD | ' . $pluckLabel . '.' . $pluckSupplier . '-' . $request['shift'] . ' (' . $pluckSuperVisor . ') ' . date('d-m-Y', strtotime($getDate)) . '.xlsx');
        if ($printExcel) {
            return $printExcel;
        }
    }

    public function production_summary_po(Request $request)
    {
        $labels = $request['po'];
        $getDate = DB::table('share_lines')
            ->where('id_label', $labels)
            ->pluck('created_at')
            ->first();
        $pluckLabel = DB::table('labels')
            ->join('raw_materials', 'raw_materials.id', 'labels.id_bahan_baku')
            ->where('labels.id', $labels)
            ->select('labels.*', 'raw_materials.kode_bahan_baku')
            ->pluck('raw_materials.kode_bahan_baku')
            ->first();
        $getLabels = DB::table('labels')
            ->where('id', $request['po'])
            ->select('labels.*')
            ->first();
        $supplier = DB::table('suppliers')
            ->where('id', $getLabels->id_supplier)
            ->select('suppliers.*')
            ->first();
        $printExcel = (new ProductionReportsSummaryPO())->label($labels)->download('Summary PO_' . $pluckLabel . '_' . $supplier->kode_supplier . '_' . $getLabels->no_po . '.xlsx');
        if ($printExcel) {
            return $printExcel;
        }
    }

    public function production_by_line(Request $request)
    {
        $pluckLine = DB::table('lines')
            ->where('line', $request['line'])
            ->pluck('line')
            ->first();
        $pluckSuperVisor = DB::table('users')
            ->where('id', $request['supervisor'])
            ->pluck('name')
            ->first();
        $getDate = DB::table('share_lines')
            ->where('id_production', $request['production'])
            ->where('id_label', $request['label'])
            ->where('id_supervisor', $request['supervisor'])
            ->where('shift', $request['shift'])
            ->pluck('created_at')
            ->first();
        $pluckLabel = DB::table('labels')
            ->join('raw_materials', 'raw_materials.id', 'labels.id_bahan_baku')
            ->where('labels.id', $request['label'])
            ->select('labels.*', 'raw_materials.kode_bahan_baku')
            ->pluck('raw_materials.kode_bahan_baku')
            ->first();
        $pluckSupplier = DB::table('labels')
            ->join('suppliers', 'suppliers.id', 'labels.id_supplier')
            ->where('labels.id', $request['label'])
            ->select('labels.*', 'suppliers.kode_supplier')
            ->pluck('suppliers.kode_supplier')
            ->first();
        $fetchLine = DB::table('share_lines')
            ->where('id', $request['share_line'])
            ->pluck('line')
            ->first();
        $printExcel = (new ProductionReportsByLine())
            ->share_line($request['share_line'])
            ->production($request['production'])
            ->label($request['label'])
            ->shift($request['shift'])
            ->line($request['line'])
            ->supervisor($request['supervisor'])
            ->download('LAP. PROD BY LINE | ' . $pluckLabel . '.' . $pluckSupplier . '-' . $request['shift'] . ' (' . $pluckSuperVisor . ') - ' . $pluckLine . ' - ' . date('d-m-Y', strtotime($getDate)) . '.xlsx');
        if ($printExcel) {
            return $printExcel;
        }
    }

    public function transfer_global(Request $request)
    {
        $dateStart = date('Y-m-d 00:00:00', strtotime($request['date_start']));
        $dateEnd = date('Y-m-d 23:59:59', strtotime($request['date_end']));
        $fetchLabel = DB::table('labels')
            ->where('id', $request['label'])
            ->pluck('label')
            ->first();
        $fetchShift = DB::table('shifts')
            ->where('id', $request['shift'])
            ->pluck('shift')
            ->first();
        $printExcel = (new TransferReportsGlobal())
            ->label($request['label'])
            ->shift($request['shift'])
            ->startDate($dateStart)
            ->endDate($dateEnd)
            ->download('Global Report - Trf. Produksi | ' . $fetchLabel . ' - ' . $fetchShift . ' [ ' . date($dateStart) . ' - ' . date($dateEnd) . ' ].xlsx');
        if ($printExcel) {
            return $printExcel;
        }
    }

    public function transfer_summary(Request $request)
    {
        $date = date('Y-m-d', strtotime($request['date']));
        $fetchLabel = DB::table('labels')
            ->where('id', $request['label'])
            ->pluck('label')
            ->first();
        $fetchShift = DB::table('shifts')
            ->where('id', $request['shift'])
            ->pluck('shift')
            ->first();
        $printExcel = (new TransferReportsSummary())
            ->label($request['label'])
            ->shift($request['shift'])
            ->date($date)
            ->download('Summary Report - Trf. Produksi | ' . $fetchLabel . ' - ' . $fetchShift . ' - ' . date($date) . '.xlsx');
        if ($printExcel) {
            return $printExcel;
        }
    }

    public function cracking_day(Request $request)
    {
        $fetchLabel = DB::table('labels')
            ->where('id', $request['label'])
            ->pluck('label')
            ->first();
        $shift = DB::table('productions')
            ->where('productions.id', $request['production'])
            ->where('productions.id_label', $request['label'])
            ->pluck('productions.shift')
            ->first();
        $printExcel = (new CrackingReportsGlobal())
            ->production($request['production'])
            ->label($request['label'])
            ->download('Laporan Cracking | ' . $fetchLabel . ' - ' . $shift . '.xlsx');
        if ($printExcel) {
            return $printExcel;
        }
    }

    public function sorting_day(Request $request)
    {
        $fetchLabel = DB::table('labels')
            ->where('id', $request['label'])
            ->pluck('label')
            ->first();
        $fetchLine = DB::table('share_lines')
            ->where('id', $request['share_line'])
            ->pluck('line')
            ->first();
        $printExcel = (new SortingReportsGlobal())
            ->share_line($request['share_line'])
            ->production($request['production'])
            ->label($request['label'])
            ->download('Laporan Sortir | ' . $fetchLabel . ' [ ' . $fetchLine . ' ].xlsx');
        if ($printExcel) {
            return $printExcel;
        }
    }

    public function cutting_day(Request $request)
    {
        $fetchLabel = DB::table('labels')
            ->where('id', $request['label'])
            ->pluck('label')
            ->first();
        $fetchLine = DB::table('share_lines')
            ->where('id', $request['share_line'])
            ->pluck('line')
            ->first();
        $printExcel = (new CuttingReportsGlobal())
            ->share_line($request['share_line'])
            ->production($request['production'])
            ->label($request['label'])
            ->download('Laporan Cutting | ' . $fetchLabel . ' [ ' . $fetchLine . ' ].xlsx');
        if ($printExcel) {
            return $printExcel;
        }
    }

    public function ultraviolet_day(Request $request)
    {
        $fetchLabel = DB::table('labels')
            ->where('id', $request['label'])
            ->pluck('label')
            ->first();
        $fetchLine = DB::table('share_lines')
            ->where('id', $request['share_line'])
            ->pluck('line')
            ->first();
        $printExcel = (new UVReportsGlobal())
            ->share_line($request['share_line'])
            ->production($request['production'])
            ->label($request['label'])
            ->download('Laporan UV | ' . $fetchLabel . ' [ ' . $fetchLine . ' ].xlsx');
        if ($printExcel) {
            return $printExcel;
        }
    }

    /* public function wip_report(Request $request)
    {
        $fetchIDPallet = DB::table('work_in_progress')
            ->where('id', $request['wip'])
            ->pluck('id_pallet_production')
            ->first();
        $fetchCodePallet = DB::table('pallet_productions')
            ->where('id', $fetchIDPallet)
            ->pluck('pallet_code')
            ->first();
        $replaceCodePallet = str_replace('/', '-', $fetchCodePallet);
        $date = date('Y-m-d', strtotime($request['date']));
        $printExcel = (new WIPReports())
            ->wip($request['wip'])
            ->date($date)
            ->download('Laporan Pallet - ' . $replaceCodePallet . '.xlsx');
        if ($printExcel) {
            return $printExcel;
        }
    } */

    public function metal_detector_report(Request $request)
    {
        $dataMetalDetector = DB::table('metal_detectors')
            ->join('shifts', 'shifts.id', 'metal_detectors.shift')
            ->join('pallet_productions', 'pallet_productions.id', 'metal_detectors.id_pallet_production')
            ->select('metal_detectors.*', 'pallet_productions.pallet_code_barcode', 'shifts.shift as shifts')
            ->where('metal_detectors.id', $request['id'])
            ->first();
        $printExcel = (new MetalDetectorReports())->id($request['id'])->download('Laporan MD_' . date('dmy', strtotime($dataMetalDetector->date_metal_detector)) . '_' . $dataMetalDetector->shifts . '_' . $dataMetalDetector->pallet_code_barcode . '.xlsx');
        if ($printExcel) {
            return $printExcel;
        }
    }

    public function rapid_report_main(Request $request)
    {
        $dataRapidTest = DB::table('rapid_tests')
            ->join('users as users1', 'users1.id', 'rapid_tests.created_by')
            ->join('pallet_productions', 'pallet_productions.id', 'rapid_tests.id_pallet_production')
            ->select('rapid_tests.date_rapid_test as date_rapid', 'pallet_productions.pallet_code_barcode as pallet_code')
            ->where('rapid_tests.status', 0)
            ->where('rapid_tests.id', $request['id'])
            ->first();
        $printExcel = (new RapidTestMainReports())->id($request['id'])->download('Laporan Rapid Test (Main) - ' . $dataRapidTest->pallet_code . ' ' . date('d-m-y', strtotime($dataRapidTest->date_rapid)) . '.xlsx');
        if ($printExcel) {
            return $printExcel;
        }
    }

    public function rapid_report_reproses(Request $request)
    {
        $dataRapidTest = DB::table('rapid_tests')
            ->join('users as users1', 'users1.id', 'rapid_tests.created_by')
            ->join('pallet_productions', 'pallet_productions.id', 'rapid_tests.id_pallet_production')
            ->select('rapid_tests.date_rapid_test as date_rapid', 'pallet_productions.pallet_code_barcode as pallet_code')
            ->where('rapid_tests.status', 0)
            ->where('rapid_tests.id', $request['id'])
            ->first();
        $printExcel = (new RapidTestReprocessReports())->id($request['id'])->download('Laporan Rapid Test (Reproses) - ' . $dataRapidTest->pallet_code . ' ' . date('d-m-y', strtotime($dataRapidTest->date_rapid)) . '.xlsx');
        if ($printExcel) {
            return $printExcel;
        }
    }

    public function racking_report(Request $request)
    {
        $dataRacking = DB::table('rackings')
            ->join('pallet_productions', 'pallet_productions.id', 'rackings.id_pallet_production')
            ->join('pallet_warehouses', 'pallet_warehouses.id', 'rackings.id_pallet_warehouse')
            ->select('rackings.*', 'pallet_productions.pallet_code_barcode as pallet_code', 'pallet_warehouses.pallet_code_barcode as rack_code')
            ->where('rackings.id', $request['id'])
            ->first();
        $printExcel = (new RackingReports())->id($request['id'])->download('Laporan Racking ' . $dataRacking->rack_code . ' - ' . $dataRacking->pallet_code . ' (' . date('d-m-Y', strtotime($dataRacking->date_movement)) . ').xlsx');
        if ($printExcel) {
            return $printExcel;
        }
    }

    public function authority_product_reports(Request $request)
    {
        $dataAuthorityProduct = DB::table('authority_products')
            ->select('authority_products.*')
            ->where('authority_products.id', $request['id'])
            ->first();
        $printExcel = (new AuthorityProductReports())->id($request['id'])->download('Laporan OKKPD - ' . date('d-m-Y', strtotime($dataAuthorityProduct->date_authority_product)) . '.xlsx');
        if ($printExcel) {
            return $printExcel;
        }
    }

    public function shipments_report(Request $request)
    {
        $dataShipment = DB::table('shipments')
            ->select('shipments.*')
            ->where('shipments.id', $request['id'])
            ->first();
        $printExcel = (new ShipmentsReports())->id($request['id'])->download('Laporan Shipment ' . $dataShipment->passport_number . '.xlsx');
        if ($printExcel) {
            return $printExcel;
        }
    }

    public function shipments_template_report(Request $request)
    {
        $dataShipment = DB::table('shipments')
            ->select('shipments.*')
            ->where('shipments.id', $request['id'])
            ->first();
        $printExcel = (new ShipmentsTemplateReports())->id($request['id'])->download('Laporan Template Shipment ' . $dataShipment->passport_number . '.xlsx');
        if ($printExcel) {
            return $printExcel;
        }
    }
}
