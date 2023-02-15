<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;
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

class HomeController extends Controller
{
    public function index()
    {
        $initialsName = Auth::user()->name;
        $name_array = explode(' ', trim($initialsName));
        $firstName = $name_array[0];
        $lastName = $name_array[count($name_array) - 1];
        $checkIncomingCarousel = DB::table('labels')
            ->where('labels.created_at', '>=', Carbon::now()->today())
            ->first();
        $checkProductivityCarousel = DB::table('share_lines')
            ->where('share_lines.created_at', '>=', Carbon::now()->today())
            ->first();
        $incomingCarousel = DB::table('labels')
            ->join('raw_materials', 'raw_materials.id', 'labels.id_bahan_baku')
            ->join('suppliers', 'suppliers.id', 'labels.id_supplier')
            ->select('labels.*', 'raw_materials.nama_bahan_baku', 'raw_materials.kode_bahan_baku', 'suppliers.nama_supplier', 'suppliers.kode_supplier', DB::raw('(SELECT COUNT(label_details.id_label) FROM label_details WHERE label_details.id_label = labels.id GROUP BY label_details.id_label) AS total_karung'), DB::raw('(SELECT SUM(label_details.berat_netto) FROM label_details WHERE label_details.id_label = labels.id GROUP BY label_details.id_label) AS total_aktual'), DB::raw("(SELECT COUNT(case when label_details.status = '1' then 1 else null end) FROM label_details WHERE label_details.id_label = labels.id GROUP BY label_details.id_label) AS total_transfer"), DB::raw("(SELECT COUNT(case when label_details.status = '0' then 1 else null end) FROM label_details WHERE label_details.id_label = labels.id GROUP BY label_details.id_label) AS total_belum_transfer"))
            ->where('labels.created_at', '>=', Carbon::now()->today())
            ->get();
        $productivityCarousel = DB::table('share_lines')
            ->join('labels', 'labels.id', 'share_lines.id_label')
            ->join('productions', 'productions.id', 'share_lines.id_production')
            ->join('raw_materials', 'raw_materials.id', 'labels.id_bahan_baku')
            ->join('suppliers', 'suppliers.id', 'labels.id_supplier')
            ->select('labels.label', 'share_lines.*', 'raw_materials.nama_bahan_baku', 'raw_materials.kode_bahan_baku', 'suppliers.nama_supplier', 'suppliers.kode_supplier', DB::raw('(SELECT COUNT(sortings.id_label) FROM sortings WHERE sortings.id_label = labels.id GROUP BY sortings.id_label) AS total_karung'), DB::raw('(SELECT SUM(sortings.berat_netto_sorting) FROM sortings WHERE sortings.id_label = labels.id GROUP BY sortings.id_label) AS total_aktual'), DB::raw("(SELECT COUNT(case when sortings.status_sorting = '1' then 1 else null end) FROM sortings WHERE sortings.id_label = labels.id GROUP BY sortings.id_label) AS total_finish"), DB::raw("(SELECT COUNT(case when sortings.status_sorting = '0' then 1 else null end) FROM sortings WHERE sortings.id_label = labels.id GROUP BY sortings.id_label) AS total_reject"))
            ->where('share_lines.created_at', '>=', Carbon::now()->today())
            ->get();
        return view('home', compact('firstName', 'lastName', 'checkIncomingCarousel', 'checkProductivityCarousel', 'incomingCarousel', 'productivityCarousel'));
    }

    public function get_all_raw_carousel(Request $request)
    {
        if ($request->ajax()) {
            $dataArrayCarouselRaw = [];
            $dataArrayCarouselRaw = array_fill_keys(array_keys($dataArrayCarouselRaw), 0);
            $rawCarousel = DB::table('labels')
                ->join('label_details', 'label_details.id_label', 'labels.id')
                ->join('raw_materials', 'raw_materials.id', 'labels.id_bahan_baku')
                ->select('labels.id', 'labels.label', 'labels.created_at', 'raw_materials.nama_bahan_baku', 'raw_materials.kode_bahan_baku')
                //->where('labels.created_at', '>=', Carbon::now()->today())
                ->where('label_details.status', 0)
                ->groupBy('labels.id_bahan_baku')
                ->get();
            if ($rawCarousel) {
                foreach ($rawCarousel as $key => $rawCarousel) {
                    $sumNetto = DB::table('label_details')
                        ->where('status', 0)
                        ->where('id_label', $rawCarousel->id)
                        //->where('created_at', '>=', Carbon::now()->today())
                        ->select('berat_netto')
                        ->sum('berat_netto');
                    $sumSample = DB::table('labels')
                        ->join('label_details', 'label_details.id_label', 'labels.id')
                        ->where('label_details.status', 0)
                        ->where('labels.id', $rawCarousel->id)
                        //->where('created_at', '>=', Carbon::now()->today())
                        ->select('labels.berat_sampel')
                        ->sum('labels.berat_sampel');
                    $sumNettoAfterSample = number_format($sumNetto - $sumSample, 2);
                    array_push($dataArrayCarouselRaw, [
                        'index' => $key + 1,
                        'code_raw' => $rawCarousel->kode_bahan_baku,
                        'name_raw' => $rawCarousel->nama_bahan_baku,
                        'created' => date('l, d M Y', strtotime($rawCarousel->created_at)),
                        'last_netto' => $sumNettoAfterSample,
                        'code' => 1,
                    ]);
                }
            }
            return json_encode($dataArrayCarouselRaw);
        } else {
            return redirect()
                ->back()
                ->with('danger', 'Akses tidak diijinkan!');
        }
    }

    public function get_all_raw(Request $request)
    {
        if ($request->ajax()) {
            $dateMin = date('Y-m-d 00:00:00', strtotime($request['date_min']));
            $dateMax = date('Y-m-d 23:53:00', strtotime($request['date_max']));
            $nameProduct = Str::squish($request['product']);
            $dataArrayLabelRaw = [];
            $dataArrayLabelRaw = array_fill_keys(array_keys($dataArrayLabelRaw), 0);
            if ($dateMin == null || $dateMax == null || $nameProduct == null) {
                $dataHome = DB::table('labels')
                    ->join('label_details', 'label_details.id_label', 'labels.id')
                    ->join('raw_materials', 'raw_materials.id', 'labels.id_bahan_baku')
                    ->select('labels.id', 'labels.created_at', 'raw_materials.nama_bahan_baku', 'raw_materials.kode_bahan_baku', DB::raw('DATE_FORMAT(labels.created_at, "%Y-%m-%d") as date'), DB::raw('COUNT(*) as count'))
                    ->where('label_details.status', 0)
                    // ->where('raw_materials.nama_bahan_baku', 'LIKE', "%$nameProduct%")
                    // ->whereBetween('labels.created_at', [$dateMin, $dateMax])
                    ->groupBy('date')
                    ->get();
            } elseif ($dateMin != null || $dateMax != null || $nameProduct != null) {
                $dataHome = DB::table('labels')
                    ->join('label_details', 'label_details.id_label', 'labels.id')
                    ->join('raw_materials', 'raw_materials.id', 'labels.id_bahan_baku')
                    ->select('labels.id', 'labels.created_at', 'raw_materials.nama_bahan_baku', 'raw_materials.kode_bahan_baku', DB::raw('DATE_FORMAT(labels.created_at, "%Y-%m-%d") as date'), DB::raw('COUNT(*) as count'))
                    ->where('label_details.status', 0)
                    ->where('raw_materials.nama_bahan_baku', 'LIKE', "%$nameProduct%")
                    ->whereBetween('labels.created_at', [$dateMin, $dateMax])
                    ->groupBy('date')
                    ->get();
            } elseif (($dateMin != null && $dateMax != null) || $nameProduct == null) {
                $dataHome = DB::table('labels')
                    ->join('label_details', 'label_details.id_label', 'labels.id')
                    ->join('raw_materials', 'raw_materials.id', 'labels.id_bahan_baku')
                    ->select('labels.id', 'labels.created_at', 'raw_materials.nama_bahan_baku', 'raw_materials.kode_bahan_baku', DB::raw('DATE_FORMAT(labels.created_at, "%Y-%m-%d") as date'), DB::raw('COUNT(*) as count'))
                    ->where('label_details.status', 0)
                    //->where('raw_materials.nama_bahan_baku', 'LIKE', "%$nameProduct%")
                    ->whereBetween('labels.created_at', [$dateMin, $dateMax])
                    ->groupBy('date')
                    ->get();
            } elseif ($nameProduct != null || ($dateMin == null || $dateMax == null)) {
                $dataHome = DB::table('labels')
                    ->join('label_details', 'label_details.id_label', 'labels.id')
                    ->join('raw_materials', 'raw_materials.id', 'labels.id_bahan_baku')
                    ->select('labels.id', 'labels.created_at', 'raw_materials.nama_bahan_baku', 'raw_materials.kode_bahan_baku', DB::raw('DATE_FORMAT(labels.created_at, "%Y-%m-%d") as date'), DB::raw('COUNT(*) as count'))
                    ->where('label_details.status', 0)
                    ->where('raw_materials.nama_bahan_baku', 'LIKE', "%$nameProduct%")
                    //->whereBetween('labels.created_at', [date('Y-m-d 00:00:00'), Carbon::now()])
                    ->groupBy('date')
                    ->get();
            } else {
                $dataHome = DB::table('labels')
                    ->join('label_details', 'label_details.id_label', 'labels.id')
                    ->join('raw_materials', 'raw_materials.id', 'labels.id_bahan_baku')
                    ->select('labels.id', 'labels.created_at', 'raw_materials.nama_bahan_baku', 'raw_materials.kode_bahan_baku', DB::raw('DATE_FORMAT(labels.created_at, "%Y-%m-%d") as date'), DB::raw('COUNT(*) as count'))
                    ->where('label_details.status', 0)
                    // ->where('raw_materials.nama_bahan_baku', 'LIKE', "%$nameProduct%")
                    // ->whereBetween('labels.created_at', [$dateMin, $dateMax])
                    ->groupBy('date')
                    ->get();
            }
            if ($dataHome) {
                foreach ($dataHome as $key => $dataHome) {
                    $dataHomeRaw['id'] = $dataHome->id;
                    $dataHomeRaw['created_at'] = $dataHome->created_at;
                    $dataHomeRaw['kode_bahan_baku'] = $dataHome->kode_bahan_baku;
                    $dataHomeRaw['nama_bahan_baku'] = $dataHome->nama_bahan_baku;
                    $sumNetto = DB::table('label_details')
                        ->where(DB::raw("DATE_FORMAT(created_at, '%Y-%m-%d')"), '=', $dataHome->date)
                        ->select('berat_netto')
                        ->sum('berat_netto');
                    $sumSample = DB::table('labels')
                        ->where(DB::raw("DATE_FORMAT(created_at, '%Y-%m-%d')"), '=', $dataHome->date)
                        ->select('berat_sampel')
                        ->sum('berat_sampel');
                    $sumNettoAfterSample = number_format($sumNetto - $sumSample, 2);
                    $dataHomeRaw['netto'] = $sumNettoAfterSample;
                    $dataDate = View::make('components.home.raw.date', $dataHomeRaw);
                    $dataProduct = View::make('components.home.raw.bahan-baku', $dataHomeRaw);
                    $dataNetto = View::make('components.home.raw.last-netto', $dataHomeRaw);
                    array_push($dataArrayLabelRaw, [
                        'DT_RowIndex' => $key + 1,
                        'date' => "$dataDate",
                        'raw' => "$dataProduct",
                        'last_netto' => "$dataNetto",
                        'code' => 1,
                    ]);
                }
            }
            return json_encode($dataArrayLabelRaw);
        } else {
            return redirect()
                ->back()
                ->with('danger', 'Akses tidak diijinkan!');
        }
    }

    public function get_all_finish_carousel(Request $request)
    {
        if ($request->ajax()) {
            /* $finishCarousel = DB::table('share_lines')
            ->join('ultraviolets', 'ultraviolets.id_share_line', 'share_lines.id')
            ->join('productions', 'productions.id', 'share_lines.id_production')
            ->join('labels', 'labels.id', 'share_lines.id_label')
            ->join('raw_materials', 'raw_materials.id', 'labels.id_bahan_baku')
            ->select('share_lines.id', 'labels.label', 'share_lines.created_at', 'raw_materials.nama_bahan_baku', 'raw_materials.kode_bahan_baku', DB::raw('(SELECT COUNT(ultraviolets.id_share_line) FROM ultraviolets WHERE ultraviolets.id_share_line = share_lines.id GROUP BY ultraviolets.id_share_line) AS total_karung'), DB::raw('(SELECT SUM(ultraviolets.berat_netto_ultraviolet) FROM ultraviolets WHERE ultraviolets.id_share_line = share_lines.id GROUP BY ultraviolets.id_share_line) AS total_netto'), DB::raw('(SELECT SUM(ultraviolets.berat_bruto_ultraviolet) FROM ultraviolets WHERE ultraviolets.id_share_line = share_lines.id GROUP BY ultraviolets.id_share_line) AS total_bruto'))
            ->where('share_lines.created_at', '>=', Carbon::now()->today())
            // ->whereNot('ultraviolets.status', 1)
            // ->groupBy('labels.id_bahan_baku')
            ->get(); */
            $dataArrayCarouselFinish = [];
            $dataArrayCarouselFinish = array_fill_keys(array_keys($dataArrayCarouselFinish), 0);
            $finishCarousel = DB::table('labels')
                ->join('label_details', 'label_details.id_label', 'labels.id')
                ->join('raw_materials', 'raw_materials.id', 'labels.id_bahan_baku')
                ->select('labels.id', 'labels.label', 'labels.created_at', 'raw_materials.nama_bahan_baku', 'raw_materials.kode_bahan_baku')
                //->where('labels.created_at', '>=', Carbon::now()->today())
                ->where('label_details.status', 0)
                ->groupBy('labels.id_bahan_baku')
                ->get();
            if ($finishCarousel) {
                foreach ($finishCarousel as $key => $finishCarousel) {
                    $sumNetto = DB::table('label_details')
                        ->where('status', 0)
                        ->where('id_label', $finishCarousel->id)
                        //->where('created_at', '>=', Carbon::now()->today())
                        ->select('berat_netto')
                        ->sum('berat_netto');
                    $sumSample = DB::table('labels')
                        ->join('label_details', 'label_details.id_label', 'labels.id')
                        ->where('label_details.status', 0)
                        ->where('labels.id', $finishCarousel->id)
                        //->where('created_at', '>=', Carbon::now()->today())
                        ->select('labels.berat_sampel')
                        ->sum('labels.berat_sampel');
                    $sumNettoAfterSample = number_format($sumNetto - $sumSample, 2);
                    array_push($dataArrayCarouselFinish, [
                        'index' => $key + 1,
                        'code_raw' => $finishCarousel->kode_bahan_baku,
                        'name_raw' => $finishCarousel->nama_bahan_baku,
                        'created' => date('l, d M Y', strtotime($finishCarousel->created_at)),
                        'last_netto' => $sumNettoAfterSample,
                        'code' => 1,
                    ]);
                }
            }
            return json_encode($dataArrayCarouselFinish);
        } else {
            return redirect()
                ->back()
                ->with('danger', 'Akses tidak diijinkan!');
        }
    }

    public function get_all_finish(Request $request)
    {
        if ($request->ajax()) {
            $dateMin = date('Y-m-d 00:00:00', strtotime($request['date_min']));
            $dateMax = date('Y-m-d 23:53:00', strtotime($request['date_max']));
            $nameProduct = Str::squish($request['product']);
            $dataArrayLabelFinish = [];
            $dataArrayLabelFinish = array_fill_keys(array_keys($dataArrayLabelFinish), 0);
            if ($dateMin == null || $dateMax == null || $nameProduct == null) {
                $dataHome = DB::table('ultraviolets')
                    ->join('racking_details', 'racking_details.id_ultraviolet', 'ultraviolets.id')
                    ->join('authority_product_details', 'authority_product_details.id_ultraviolet', 'ultraviolets.id')
                    ->select('ultraviolets.id', 'ultraviolets.created_at', 'ultraviolets.produk_bahan_baku', DB::raw('DATE_FORMAT(ultraviolets.created_at, "%Y-%m-%d") as date'), DB::raw('COUNT(*) as count'))
                    ->whereNot('racking_details.status', 2)
                    ->orWhereNot('authority_product_details.status', 1)
                    // ->where('ultraviolets.produk_bahan_baku', 'LIKE', "%$nameProduct%")
                    // ->whereBetween('ultraviolets.created_at', [$dateMin, $dateMax])
                    ->groupBy('date')
                    ->get();
            } elseif ($dateMin != null || $dateMax != null || $nameProduct != null) {
                $dataHome = DB::table('ultraviolets')
                    ->join('racking_details', 'racking_details.id_ultraviolet', 'ultraviolets.id')
                    ->join('authority_product_details', 'authority_product_details.id_ultraviolet', 'ultraviolets.id')
                    ->select('ultraviolets.id', 'ultraviolets.created_at', 'ultraviolets.produk_bahan_baku', DB::raw('DATE_FORMAT(ultraviolets.created_at, "%Y-%m-%d") as date'), DB::raw('COUNT(*) as count'))
                    ->whereNot('racking_details.status', 2)
                    ->orWhereNot('authority_product_details.status', 1)
                    ->where('ultraviolets.produk_bahan_baku', 'LIKE', "%$nameProduct%")
                    ->whereBetween('ultraviolets.created_at', [$dateMin, $dateMax])
                    ->groupBy('date')
                    ->get();
            } elseif (($dateMin != null && $dateMax != null) || $nameProduct == null) {
                $dataHome = DB::table('ultraviolets')
                    ->join('racking_details', 'racking_details.id_ultraviolet', 'ultraviolets.id')
                    ->join('authority_product_details', 'authority_product_details.id_ultraviolet', 'ultraviolets.id')
                    ->select('ultraviolets.id', 'ultraviolets.created_at', 'ultraviolets.produk_bahan_baku', DB::raw('DATE_FORMAT(ultraviolets.created_at, "%Y-%m-%d") as date'), DB::raw('COUNT(*) as count'))
                    ->whereNot('racking_details.status', 2)
                    ->orWhereNot('authority_product_details.status', 1)
                    // ->where('ultraviolets.produk_bahan_baku', 'LIKE', "%$nameProduct%")
                    ->whereBetween('ultraviolets.created_at', [$dateMin, $dateMax])
                    ->groupBy('date')
                    ->get();
            } elseif ($nameProduct != null || ($dateMin == null || $dateMax == null)) {
                $dataHome = DB::table('ultraviolets')
                    ->join('racking_details', 'racking_details.id_ultraviolet', 'ultraviolets.id')
                    ->join('authority_product_details', 'authority_product_details.id_ultraviolet', 'ultraviolets.id')
                    ->select('ultraviolets.id', 'ultraviolets.created_at', 'ultraviolets.produk_bahan_baku', DB::raw('DATE_FORMAT(ultraviolets.created_at, "%Y-%m-%d") as date'), DB::raw('COUNT(*) as count'))
                    ->whereNot('racking_details.status', 2)
                    ->orWhereNot('authority_product_details.status', 1)
                    ->where('ultraviolets.produk_bahan_baku', 'LIKE', "%$nameProduct%")
                    //->whereBetween('ultraviolets.created_at', [$dateMin, $dateMax])
                    ->groupBy('date')
                    ->get();
            } else {
                $dataHome = DB::table('ultraviolets')
                    ->join('racking_details', 'racking_details.id_ultraviolet', 'ultraviolets.id')
                    ->join('authority_product_details', 'authority_product_details.id_ultraviolet', 'ultraviolets.id')
                    ->select('ultraviolets.id', 'ultraviolets.created_at', 'ultraviolets.produk_bahan_baku', DB::raw('DATE_FORMAT(ultraviolets.created_at, "%Y-%m-%d") as date'), DB::raw('COUNT(*) as count'))
                    ->whereNot('racking_details.status', 2)
                    ->orWhereNot('authority_product_details.status', 1)
                    // ->where('ultraviolets.produk_bahan_baku', 'LIKE', "%$nameProduct%")
                    // ->whereBetween('ultraviolets.created_at', [$dateMin, $dateMax])
                    ->groupBy('date')
                    ->get();
            }
            if ($dataHome) {
                foreach ($dataHome as $key => $dataHome) {
                    $dataHomeFinish['id'] = $dataHome->id;
                    $dataHomeFinish['created_at'] = $dataHome->created_at;
                    $dataHomeFinish['nama_bahan_baku'] = $dataHome->produk_bahan_baku;
                    $sumNetto = DB::table('ultraviolets')
                        ->where(DB::raw("DATE_FORMAT(created_at, '%Y-%m-%d')"), '=', $dataHome->date)
                        ->select('berat_netto_ultraviolet')
                        ->sum('berat_netto_ultraviolet');
                    $dataHomeFinish['netto'] = number_format($sumNetto, 2);
                    $dataDate = View::make('components.home.finish-y.date', $dataHomeFinish);
                    $dataProduct = View::make('components.home.finish-y.bahan-baku', $dataHomeFinish);
                    $dataNetto = View::make('components.home.finish-y.last-netto', $dataHomeFinish);
                    array_push($dataArrayLabelFinish, [
                        'DT_RowIndex' => $key + 1,
                        'date' => "$dataDate",
                        'raw' => "$dataProduct",
                        'last_netto' => "$dataNetto",
                        'code' => 1,
                    ]);
                }
            }
            return json_encode($dataArrayLabelFinish);
        } else {
            return redirect()
                ->back()
                ->with('danger', 'Akses tidak diijinkan!');
        }
    }

    public function get_all_production(Request $request)
    {
        if ($request->ajax()) {
            $dataHome = DB::table('share_lines')
                ->join('shifts', 'shifts.id', 'share_lines.shift')
                ->join('productions', 'productions.id', 'share_lines.id_production')
                ->join('labels', 'labels.id', 'share_lines.id_label')
                ->join('raw_materials', 'raw_materials.id', 'labels.id_bahan_baku')
                ->join('suppliers', 'suppliers.id', 'labels.id_supplier')
                ->join('users as users1', 'users1.id', 'share_lines.created_by')
                ->join('users as users_leader', 'users_leader.id', 'share_lines.id_leader')
                ->join('users as users_line', 'users_line.id', 'share_lines.id_user_line')
                ->join('users as users_supervisor', 'users_supervisor.id', 'share_lines.id_supervisor')
                ->select('share_lines.id', 'share_lines.id_production', 'share_lines.id_label', 'labels.label', 'raw_materials.kode_bahan_baku as kode_bahan_baku', 'raw_materials.nama_bahan_baku as nama_bahan_baku', 'suppliers.kode_supplier as kode_supplier', 'suppliers.nama_supplier as nama_supplier', 'share_lines.line', 'users_leader.name as user_leader', 'users_line.name as user_line', 'users_supervisor.name as user_supervisor', 'shifts.shift', 'share_lines.status', 'share_lines.created_at', 'users1.name as created_by')
                ->where('share_lines.created_at', '>=', Carbon::now()->today());
            return Datatables::of($dataHome)
                ->addIndexColumn()
                ->addColumn('label', function ($row) {
                    $dataHome['id'] = $row->id;
                    $dataHome['label'] = $row->label;
                    return view('components.home.production.label', $dataHome);
                })
                ->addColumn('bahan_baku', function ($row) {
                    $dataHome['id'] = $row->id;
                    $dataHome['kode_bahan_baku'] = $row->kode_bahan_baku;
                    $dataHome['nama_bahan_baku'] = $row->nama_bahan_baku;
                    return view('components.home.production.bahan-baku', $dataHome);
                })
                ->addColumn('supplier', function ($row) {
                    $dataHome['id'] = $row->id;
                    $dataHome['kode_supplier'] = $row->kode_supplier;
                    $dataHome['nama_supplier'] = $row->nama_supplier;
                    return view('components.home.production.supplier', $dataHome);
                })
                ->addColumn('line', function ($row) {
                    $dataHome['id'] = $row->id;
                    $dataHome['line'] = $row->line;
                    return view('components.home.production.line', $dataHome);
                })
                ->addColumn('leader', function ($row) {
                    $dataHome['id'] = $row->id;
                    $dataHome['user_leader'] = $row->user_leader;
                    return view('components.home.production.leader', $dataHome);
                })
                ->addColumn('shift', function ($row) {
                    $dataHome['id'] = $row->id;
                    $dataHome['shift'] = $row->shift;
                    return view('components.home.production.shift', $dataHome);
                })
                ->addColumn('supervisor', function ($row) {
                    $dataHome['id'] = $row->id;
                    $dataHome['user_supervisor'] = $row->user_supervisor;
                    return view('components.home.production.supervisor', $dataHome);
                })
                ->addColumn('keterangan', function ($row) {
                    $dataHome['created_by'] = $row->created_by;
                    $dataHome['created_at'] = $row->created_at;
                    return view('components.home.production.date', $dataHome);
                })
                ->addColumn('action', function ($row) {
                    $dataHome['id'] = $row->id;
                    $dataHome['id_production'] = $row->id_production;
                    $dataHome['id_label'] = $row->id_label;
                    $dataHome['id_share_line'] = $row->id;
                    return view('components.home.production.button-action', $dataHome);
                })
                ->rawColumns(['label', 'bahan_baku', 'supplier', 'line', 'leader', 'shift', 'supervisor', 'keterangan', 'action'])
                ->escapeColumns([])
                ->make();
        } else {
            return redirect()
                ->back()
                ->with('danger', 'Akses tidak diijinkan!');
        }
    }

    public function get_all_finish_uv_home(Request $request, $id, $idp, $idl)
    {
        if ($request->ajax()) {
            $dataFinishUltraviolet = DB::table('ultraviolets')
                ->join('users as users1', 'users1.id', 'ultraviolets.created_by')
                ->join('label_details', 'label_details.no_bagian', 'ultraviolets.no_bagian')
                ->join('productions', 'productions.id', 'ultraviolets.id_production')
                ->join('share_lines', 'share_lines.id', 'ultraviolets.id_share_line')
                ->select('ultraviolets.id', 'ultraviolets.no_bagian', 'ultraviolets.produk_bahan_baku', 'ultraviolets.total_berat', 'ultraviolets.ketentuan_karung', 'ultraviolets.sisa_hasil_berat', 'ultraviolets.hasil_bagi_karung', 'ultraviolets.label_ultraviolet', 'ultraviolets.label_ultraviolet_barcode', 'ultraviolets.status', 'ultraviolets.created_at', 'users1.name as created_by')
                ->where('ultraviolets.status_sorting', 1)
                ->where('ultraviolets.id_share_line', $id)
                ->where('ultraviolets.id_production', $idp)
                ->where('ultraviolets.id_label', $idl)
                ->where('label_details.id_label', $idl)
                ->where('share_lines.id', $id);
            return Datatables::of($dataFinishUltraviolet)
                ->addIndexColumn()
                ->addColumn('check', function ($row) {
                    $dataFinishUltraviolet['id'] = $row->id;
                    $dataFinishUltraviolet['no_bagian'] = $row->no_bagian;
                    $dataFinishUltraviolet['total_berat'] = $row->total_berat;
                    $dataFinishUltraviolet['produk_bahan_baku'] = $row->produk_bahan_baku;
                    return view('components.home.finish.check-button', $dataFinishUltraviolet);
                })
                ->addColumn('label_ultraviolet', function ($row) {
                    $dataFinishUltraviolet['id'] = $row->id;
                    $dataFinishUltraviolet['no_bagian'] = $row->no_bagian;
                    $dataFinishUltraviolet['label_ultraviolet'] = $row->label_ultraviolet;
                    return view('components.home.finish.label-detail', $dataFinishUltraviolet);
                })
                ->addColumn('sisa_hasil_berat', function ($row) {
                    $dataFinishUltraviolet['id'] = $row->id;
                    $dataFinishUltraviolet['no_bagian'] = $row->no_bagian;
                    $dataFinishUltraviolet['sisa_hasil_berat'] = $row->sisa_hasil_berat;
                    return view('components.home.finish.sisa-hasil-berat', $dataFinishUltraviolet);
                })
                ->addColumn('status', function ($row) {
                    $dataFinishUltraviolet['no_bagian'] = $row->no_bagian;
                    $dataFinishUltraviolet['status'] = $row->status;
                    return view('components.home.finish.status', $dataFinishUltraviolet);
                })
                ->rawColumns(['check', 'label_ultraviolet', 'sisa_hasil_berat', 'status'])
                ->escapeColumns([])
                ->make();
        } else {
            return redirect()
                ->back()
                ->with('danger', 'Akses tidak diijinkan!');
        }
    }

    public function get_all_reject_uv_home(Request $request, $id, $idp, $idl)
    {
        if ($request->ajax()) {
            $dataRejectUltraviolet = DB::table('ultraviolets')
                ->join('users as users1', 'users1.id', 'ultraviolets.created_by')
                ->join('label_details', 'label_details.no_bagian', 'ultraviolets.no_bagian')
                ->join('productions', 'productions.id', 'ultraviolets.id_production')
                ->join('share_lines', 'share_lines.id', 'ultraviolets.id_share_line')
                ->select('ultraviolets.id', 'ultraviolets.no_bagian', 'ultraviolets.status', 'ultraviolets.produk_bahan_baku', 'ultraviolets.ketentuan_karung', 'ultraviolets.total_berat', 'ultraviolets.label_ultraviolet', 'ultraviolets.label_ultraviolet_barcode', 'ultraviolets.created_at', 'users1.name as created_by')
                ->where('ultraviolets.status_sorting', 0)
                ->where('ultraviolets.id_share_line', $id)
                ->where('ultraviolets.id_production', $idp)
                ->where('ultraviolets.id_label', $idl)
                ->where('label_details.id_label', $idl)
                ->where('share_lines.id', $id);
            return Datatables::of($dataRejectUltraviolet)
                ->addIndexColumn()
                ->addColumn('check', function ($row) {
                    $dataRejectUltraviolet['id'] = $row->id;
                    $dataRejectUltraviolet['no_bagian'] = $row->no_bagian;
                    $dataRejectUltraviolet['total_berat'] = $row->total_berat;
                    $dataRejectUltraviolet['produk_bahan_baku'] = $row->produk_bahan_baku;
                    return view('components.home.reject.check-button', $dataRejectUltraviolet);
                })
                ->addColumn('label', function ($row) {
                    $dataRejectUltraviolet['id'] = $row->id;
                    $dataRejectUltraviolet['no_bagian'] = $row->no_bagian;
                    $dataRejectUltraviolet['label_ultraviolet'] = $row->label_ultraviolet;
                    return view('components.home.reject.label-detail', $dataRejectUltraviolet);
                })
                ->addColumn('total_berat', function ($row) {
                    $dataRejectUltraviolet['id'] = $row->id;
                    $dataRejectUltraviolet['no_bagian'] = $row->no_bagian;
                    $dataRejectUltraviolet['total_berat'] = $row->total_berat;
                    return view('components.home.reject.total-berat', $dataRejectUltraviolet);
                })
                ->addColumn('status', function ($row) {
                    $dataRejectUltraviolet['id'] = $row->id;
                    $dataRejectUltraviolet['no_bagian'] = $row->no_bagian;
                    $dataRejectUltraviolet['status'] = $row->status;
                    return view('components.home.reject.status', $dataRejectUltraviolet);
                })
                ->rawColumns(['check', 'label', 'total_berat', 'status'])
                ->escapeColumns([])
                ->make();
        } else {
            return redirect()
                ->back()
                ->with('danger', 'Akses tidak diijinkan!');
        }
    }

    public function get_all_shrink_production(Request $request)
    {
        if ($request->ajax()) {
            $dataArrayCarouselShrinkProduction = [];
            $dataArrayCarouselShrinkProduction = array_fill_keys(array_keys($dataArrayCarouselShrinkProduction), 0);
            /* $shrinkProductionCarousel = DB::table('labels')
                ->join('label_details', 'label_details.id_label', 'labels.id')
                ->join('raw_materials', 'raw_materials.id', 'labels.id_bahan_baku')
                ->select('labels.id', 'labels.label', 'labels.created_at', 'raw_materials.nama_bahan_baku', 'raw_materials.kode_bahan_baku')
                ->where('label_details.status', 0)
                ->groupBy('labels.id_bahan_baku')
                ->get(); */
            /* if ($shrinkProductionCarousel) {
                foreach ($shrinkProductionCarousel as $key => $shrinkProductionCarousel) {
                    array_push($dataArrayCarouselShrinkProduction, [
                        'code' => null,
                        'count' => null,
                        'index' => null,
                        'code_raw' => null,
                        'name_raw' => null,
                        'created_by' => null,
                        'shift' => null,
                        'created_at' => null,
                        'percent' => null,
                        'id_label' => null,
                        'id_production' => null,
                        'id_shift' => null,
                        'id_supervisor' => null,
                    ]);
                }
            } */
            array_push($dataArrayCarouselShrinkProduction, [
                'code' => null,
                'count' => null,
                'index' => null,
                'code_raw' => null,
                'name_raw' => null,
                'created_by' => null,
                'shift' => null,
                'created_at' => null,
                'percent' => null,
                'id_label' => null,
                'id_production' => null,
                'id_shift' => null,
                'id_supervisor' => null,
            ]);
            return json_encode($dataArrayCarouselShrinkProduction);
        } else {
            return redirect()
                ->back()
                ->with('danger', 'Akses tidak diijinkan!');
        }
    }
}
