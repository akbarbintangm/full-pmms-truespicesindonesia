<?php

namespace App\Http\Controllers;

use DataTables;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Str;

class HomeController extends Controller
{
    public function role()
    {
        if (Auth::user()->role == 'SA' || Auth::user()->role == 'DU' || Auth::user()->role == 'FIN' || Auth::user()->role == 'MO' || Auth::user()->role == 'HRD' || Auth::user()->role == 'AUD' || Auth::user()->role == 'KW' || Auth::user()->role == 'AWH' || Auth::user()->role == 'KQC' || Auth::user()->role == 'QC' || Auth::user()->role == 'KP' || Auth::user()->role == 'SP') {
            return 'grant';
        } elseif (Auth::user()->role == 'AP') {
            return 'redirect';
        } elseif (Auth::user()->role == 'KB' || Auth::user()->role == '' || Auth::user()->role == ' ' || Auth::user()->role == null) {
            return 'logout';
        }
    }

    public function index()
    {
        if ($this->role() == 'grant') {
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
            $checkShrinkCarousel = DB::table('share_lines')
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

            $trackSampleQC = DB::table('plug_sample_details')
                ->select('label_sample', 'berat_sampel', 'status')
                // ->whereNotIn('status', [1])
                ->groupBy('label_sample')
                ->get();

            $trackMD = DB::table('plug_sample_details as a')
                ->join('metal_detector_details as b', 'b.id_ultraviolet', '=', 'a.id_ultraviolet')
                ->select('a.label_sample', 'a.berat_sampel', 'b.status_sack', 'b.status', 'b.status_sample')
                // ->whereNotIn('b.status', [1])
                ->groupBy('a.label_sample')
                ->get();

            $trackRapid = DB::table('plug_sample_details as a')
                ->join('metal_detector_details as b', 'b.id_ultraviolet', '=', 'a.id_ultraviolet')
                ->join('rapid_test_details as c', 'c.id_ultraviolet', '=', 'b.id_ultraviolet')
                ->select('a.label_sample', 'c.sack_weight', 'c.status_sack', 'c.status')
                // ->whereNotIn('b.status', [1])
                ->groupBy('a.label_sample')
                ->get();

            $trackRacking = DB::table('plug_sample_details as a')
                ->join('metal_detector_details as b', 'b.id_ultraviolet', '=', 'a.id_ultraviolet')
                ->join('rapid_test_details as c', 'c.id_ultraviolet', '=', 'b.id_ultraviolet')
                ->join('racking_details as d', 'd.id_ultraviolet', '=', 'c.id_ultraviolet')
                ->select('a.label_sample', 'c.sack_weight', 'd.status_sack', 'd.status')
                // ->whereNotIn('b.status', [1])
                ->groupBy('a.label_sample')
                ->get();

            $query = "SELECT
            a.id_ultraviolet,
            a.id_plug_sample_detail,
            MAX(a.label_sample) AS label_sample,
            MAX(a.track_status) AS track_status
          FROM
            (
              SELECT
                id_ultraviolet,
                id as id_plug_sample_detail,
                label_sample,
                CASE
                  WHEN status = 0 THEN 'Sample QC'
                  WHEN status = 1 THEN 'Metal Detector'
                  ELSE 'Metal Detector'
                END AS track_status
              FROM
                plug_sample_details
              UNION ALL
              SELECT
                id_ultraviolet,
                id_plug_sample_detail,
                NULL AS label_sample,
                CASE
                  WHEN status = 0 THEN 'Metal Detector'
                  WHEN status = 1 THEN 'Rapid Test'
                  ELSE 'Racking'
                END AS track_status
              FROM
                metal_detector_details
              UNION ALL
              SELECT
                id_ultraviolet,
                id_plug_sample_detail,
                NULL AS label_sample,
                CASE
                  WHEN status = 0 THEN 'Rapid Test'
                  ELSE 'Racking'
                END AS track_status
              FROM
                rapid_test_details
              UNION ALL
              SELECT
                id_ultraviolet,
                id_plug_sample_detail,
                NULL AS label_sample,
                CASE
                  WHEN status = 0 THEN 'Racking'
                  WHEN status = 1 THEN 'OKKPD'
                  ELSE 'Shipment'
                END AS track_status
              FROM
                racking_details
              UNION ALL
              SELECT
                id_ultraviolet,
                id_plug_sample_detail,
                NULL AS label_sample,
                CASE
                  WHEN status = 0 THEN 'OKKPD'
                  ELSE 'Shipment'
                END AS track_status
              FROM
                authority_product_details
              UNION ALL
              SELECT
                id_ultraviolet,
                id_plug_sample_detail,
                NULL AS label_sample,
                CASE
                  WHEN status = 0 THEN 'Shipment'
                  ELSE 'Ready to Shipment'
                END AS track_status
              FROM
                shipment_details
            ) a
          GROUP BY
            a.id_ultraviolet,
            a.id_plug_sample_detail;";
            $tracking_status = DB::select($query);

            return view('home', compact('firstName', 'lastName', 'checkIncomingCarousel', 'checkProductivityCarousel', 'incomingCarousel', 'productivityCarousel', 'trackSampleQC', 'trackMD', 'trackRapid', 'trackRacking', 'tracking_status'));
        } elseif ($this->role() == 'redirect') {
            return redirect()
                ->route('transfer-produksi')
                ->with('warning', 'Anda tidak diperbolehkan masuk ke Dashboard!');
        } else {
            Auth::Logout();

            return redirect()
                ->route('auth-login')
                ->with('info', 'Akun Anda tidak diperbolehkan masuk kedalam sistem.');
        }
    }

    public function get_all_raw_carousel(Request $request)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $dataArrayCarouselRaw = [];
                $dataArrayCarouselRaw = array_fill_keys(array_keys($dataArrayCarouselRaw), 0);
                $checkRawCarouselToday = DB::table('labels')
                    // ->where('labels.created_at', '>=', Carbon::now()->today())
                    ->first();
                $rawCarousel = DB::table('labels')
                    ->join('label_details', 'label_details.id_label', 'labels.id')
                    ->join('raw_materials', 'raw_materials.id', 'labels.id_bahan_baku')
                    ->select('labels.id', 'labels.id_bahan_baku', 'labels.created_at', 'raw_materials.nama_bahan_baku', 'raw_materials.kode_bahan_baku', DB::raw('DATE_FORMAT(labels.created_at, "%Y-%m-%d") as date'), DB::raw('COUNT(*) as count'), DB::raw('SUM(label_details.berat_netto) AS netto'))
                    ->where('label_details.status', 0)
                    // ->where('raw_materials.nama_bahan_baku', 'LIKE', "%$nameProduct%")
                    // ->whereBetween('labels.created_at', [$dateMin, $dateMax])
                    ->groupBy('labels.id_bahan_baku')
                    ->orderBy('date', 'desc')
                    ->get();
                $rawCarouselSample = DB::table('labels')
                    ->join('raw_materials', 'raw_materials.id', 'labels.id_bahan_baku')
                    ->select('labels.id', 'labels.id_bahan_baku', 'labels.created_at', 'raw_materials.nama_bahan_baku', 'raw_materials.kode_bahan_baku', DB::raw('DATE_FORMAT(labels.created_at, "%Y-%m-%d") as date'), DB::raw('COUNT(*) as count'), DB::raw('SUM(labels.berat_sampel) AS sample'))
                    // ->where('label_details.status', 0)
                    // ->where('raw_materials.nama_bahan_baku', 'LIKE', "%$nameProduct%")
                    // ->whereBetween('labels.created_at', [$dateMin, $dateMax])
                    ->groupBy('labels.id_bahan_baku')
                    ->orderBy('date', 'desc')
                    ->get();
                if (!$checkRawCarouselToday) {
                    array_push($dataArrayCarouselRaw, [
                        'index' => null,
                        'code_raw' => null,
                        'name_raw' => null,
                        'created' => null,
                        'last_netto' => null,
                        'sample_netto' => null,
                        'code' => 0,
                    ]);
                } elseif ($rawCarousel) {
                    foreach ($rawCarousel as $key => $rawCarousel) {
                        $categoryId = $rawCarousel->id_bahan_baku;
                        $totalSample = 0;
                        foreach ($rawCarouselSample as $rawCarSample) {
                            if ($rawCarSample->id_bahan_baku == $categoryId) {
                                $totalSample = $rawCarousel->netto - $rawCarSample->sample;

                                break;
                            }
                        }
                        array_push($dataArrayCarouselRaw, [
                            'index' => $key + 1,
                            'code_raw' => $rawCarousel->kode_bahan_baku,
                            'name_raw' => $rawCarousel->nama_bahan_baku,
                            'created' => date('D, d F Y', strtotime(Carbon::now()->today())),
                            'last_netto' => number_format($totalSample, 2),
                            'sample_netto' => number_format($rawCarSample->sample, 2),
                            'code' => 1,
                        ]);
                    }
                } else {
                    array_push($dataArrayCarouselRaw, [
                        'index' => null,
                        'code_raw' => null,
                        'name_raw' => null,
                        'created' => null,
                        'last_netto' => null,
                        'sample_netto' => null,
                        'code' => 0,
                    ]);
                }

                return json_encode($dataArrayCarouselRaw);
            } else {
                return redirect()
                    ->back()
                    ->with('danger', 'Akses tidak diijinkan!');
            }
        } elseif ($this->role() == 'redirect') {
            return redirect()
                ->route('transfer-produksi')
                ->with('warning', 'Anda tidak diperbolehkan masuk ke Dashboard!');
        } else {
            Auth::Logout();

            return redirect()
                ->route('auth-login')
                ->with('info', 'Akun Anda tidak diperbolehkan masuk kedalam sistem.');
        }
    }

    public function get_all_raw(Request $request)
    {
        if ($this->role() == 'grant') {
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
                        ->select('labels.id', 'labels.created_at', 'labels.id_bahan_baku', 'raw_materials.nama_bahan_baku', 'raw_materials.kode_bahan_baku', DB::raw('DATE_FORMAT(labels.created_at, "%Y-%m-%d") as date'), DB::raw('COUNT(*) as count'), DB::raw('SUM(label_details.berat_netto) AS last_netto'))
                        ->where('label_details.status', 0)
                        // ->where('raw_materials.nama_bahan_baku', 'LIKE', "%$nameProduct%")
                        // ->whereBetween('labels.created_at', [$dateMin, $dateMax])
                        ->groupBy('date', 'labels.id_bahan_baku')
                        ->orderBy('date', 'desc')
                        ->get();
                } elseif ($dateMin != null || $dateMax != null || $nameProduct != null) {
                    $dataHome = DB::table('labels')
                        ->join('label_details', 'label_details.id_label', 'labels.id')
                        ->join('raw_materials', 'raw_materials.id', 'labels.id_bahan_baku')
                        ->select('labels.id', 'labels.created_at', 'labels.id_bahan_baku', 'raw_materials.nama_bahan_baku', 'raw_materials.kode_bahan_baku', DB::raw('DATE_FORMAT(labels.created_at, "%Y-%m-%d") as date'), DB::raw('COUNT(*) as count'), DB::raw('SUM(label_details.berat_netto) AS last_netto'))
                        ->where('label_details.status', 0)
                        ->where('raw_materials.nama_bahan_baku', 'LIKE', "%$nameProduct%")
                        ->whereBetween('labels.created_at', [$dateMin, $dateMax])
                        ->groupBy('date', 'labels.id_bahan_baku')
                        ->orderBy('date', 'desc')
                        ->get();
                } elseif (($dateMin != null && $dateMax != null) || $nameProduct == null) {
                    $dataHome = DB::table('labels')
                        ->join('label_details', 'label_details.id_label', 'labels.id')
                        ->join('raw_materials', 'raw_materials.id', 'labels.id_bahan_baku')
                        ->pluck('labels.id', 'labels.created_at', 'labels.id_bahan_baku', 'raw_materials.nama_bahan_baku', 'raw_materials.kode_bahan_baku', DB::raw('DATE_FORMAT(labels.created_at, "%Y-%m-%d") as date'), DB::raw('COUNT(*) as count'), DB::raw('SUM(label_details.berat_netto) AS last_netto'))
                        ->where('label_details.status', 0)
                        //->where('raw_materials.nama_bahan_baku', 'LIKE', "%$nameProduct%")
                        ->whereBetween('labels.created_at', [$dateMin, $dateMax])
                        ->groupBy('date', 'labels.id_bahan_baku')
                        ->orderBy('date', 'desc')
                        ->get();
                } elseif ($nameProduct != null || ($dateMin == null || $dateMax == null)) {
                    $dataHome = DB::table('labels')
                        ->join('label_details', 'label_details.id_label', 'labels.id')
                        ->join('raw_materials', 'raw_materials.id', 'labels.id_bahan_baku')
                        ->select('labels.id', 'labels.created_at', 'labels.id_bahan_baku', 'raw_materials.nama_bahan_baku', 'raw_materials.kode_bahan_baku', DB::raw('DATE_FORMAT(labels.created_at, "%Y-%m-%d") as date'), DB::raw('COUNT(*) as count'), DB::raw('SUM(label_details.berat_netto) AS last_netto'))
                        ->where('label_details.status', 0)
                        ->where('raw_materials.nama_bahan_baku', 'LIKE', "%$nameProduct%")
                        //->whereBetween('labels.created_at', [date('Y-m-d 00:00:00'), Carbon::now()])
                        ->groupBy('date', 'labels.id_bahan_baku')
                        ->orderBy('date', 'desc')
                        ->get();
                } else {
                    $dataHome = DB::table('labels')
                        ->join('label_details', 'label_details.id_label', 'labels.id')
                        ->join('raw_materials', 'raw_materials.id', 'labels.id_bahan_baku')
                        ->select('labels.id', 'labels.created_at', 'labels.id_bahan_baku', 'raw_materials.nama_bahan_baku', 'raw_materials.kode_bahan_baku', DB::raw('DATE_FORMAT(labels.created_at, "%Y-%m-%d") as date'), DB::raw('COUNT(*) as count'), DB::raw('SUM(label_details.berat_netto) AS last_netto'))
                        ->where('label_details.status', 0)
                        // ->where('raw_materials.nama_bahan_baku', 'LIKE', "%$nameProduct%")
                        // ->whereBetween('labels.created_at', [$dateMin, $dateMax])
                        ->groupBy('date', 'labels.id_bahan_baku')
                        ->orderBy('date', 'desc')
                        ->get();
                }
                if ($dataHome) {
                    foreach ($dataHome as $key => $dataHome) {
                        $dataHomeRaw['id'] = $dataHome->id;
                        $dataHomeRaw['created_at'] = $dataHome->created_at;
                        $dataHomeRaw['kode_bahan_baku'] = $dataHome->kode_bahan_baku;
                        $dataHomeRaw['nama_bahan_baku'] = $dataHome->nama_bahan_baku;
                        $dataHomeRaw['netto'] = number_format($dataHome->last_netto, 2);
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
        } elseif ($this->role() == 'redirect') {
            return redirect()
                ->route('transfer-produksi')
                ->with('warning', 'Anda tidak diperbolehkan masuk ke Dashboard!');
        } else {
            Auth::Logout();

            return redirect()
                ->route('auth-login')
                ->with('info', 'Akun Anda tidak diperbolehkan masuk kedalam sistem.');
        }
    }

    public function get_all_finish_carousel(Request $request)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $dataArrayCarouselFinish = [];
                $dataArrayCarouselFinish = array_fill_keys(array_keys($dataArrayCarouselFinish), 0);
                $checkFinishCarouselToday = DB::table('share_lines')
                    // ->where('share_lines.created_at', '>=', Carbon::now()->today())
                    ->first();
                $finishCarousel = DB::table('ultraviolets')
                    // ->join('share_lines', 'share_lines.id', 'ultraviolets.id_share_line')
                    // ->join('productions', 'productions.id', 'share_lines.id_production')
                    // ->join('labels', 'labels.id', 'share_lines.id_label')
                    // ->join('raw_materials', 'raw_materials.id', 'labels.id_bahan_baku')
                    ->select('ultraviolets.produk_bahan_baku', 'ultraviolets.created_at', /* 'share_lines.id', 'labels.label', 'raw_materials.nama_bahan_baku', 'raw_materials.kode_bahan_baku', */DB::raw('SUM(ultraviolets.berat_netto_ultraviolet) AS last_netto'))
                    ->where('ultraviolets.status_sorting', 1)
                    ->whereIn('ultraviolets.status_ultraviolet', [0, 1, 92, 93, 95])
                    // ->where('share_lines.created_at', '>=', Carbon::now()->today())
                    ->groupBy('ultraviolets.produk_bahan_baku')
                    ->get();
                if (!$checkFinishCarouselToday) {
                    array_push($dataArrayCarouselFinish, [
                        'index' => null,
                        'code_raw' => null,
                        'name_raw' => null,
                        'created' => null,
                        'last_netto' => null,
                        'code' => 0,
                    ]);
                } elseif ($finishCarousel) {
                    foreach ($finishCarousel as $key => $finishCarousel) {
                        $sumNetto = $finishCarousel->last_netto;
                        $countTotalWeight = number_format(0, 2);
                        $minusCountWeight = number_format(0, 2);
                        $dataRapidDetails = DB::table('rapid_test_details')
                            ->join('plug_sample_details', 'plug_sample_details.id', 'rapid_test_details.id_plug_sample_detail')
                            ->join('ultraviolets', 'ultraviolets.id', 'rapid_test_details.id_ultraviolet')
                            ->where('ultraviolets.produk_bahan_baku', $finishCarousel->produk_bahan_baku)
                            ->whereIn('rapid_test_details.status_sack', [ /* 99, 98, */97, 96])
                            ->select('rapid_test_details.*')
                            ->get();
                        foreach ($dataRapidDetails as $key => $dataRapidDetails) {
                            $minusCountWeight += number_format($countTotalWeight - $dataRapidDetails->sack_weight_after_reprocess, 2);
                        }
                        $countTotalWeight -= $minusCountWeight;
                        $getDataShipment = DB::table('shipment_details')
                            ->join('ultraviolets', 'ultraviolets.id', 'shipment_details.id_ultraviolet')
                            ->where('ultraviolets.produk_bahan_baku', $finishCarousel->produk_bahan_baku)
                            ->select('shipment_details.*')
                            ->get();
                        if ($getDataShipment) {
                            foreach ($getDataShipment as $key => $getDataShipment) {
                                if ($getDataShipment->id_rapid_test_detail != null) {
                                    $dataRapidDetails = DB::table('rapid_test_details')
                                        ->join('plug_sample_details', 'plug_sample_details.id', 'rapid_test_details.id_plug_sample_detail')
                                        ->where('rapid_test_details.id', $getDataShipment->id_rapid_test_detail)
                                        ->whereNotIn('rapid_test_details.status_sack', [0, 99, 98, 97, 96])
                                        ->select('rapid_test_details.*')
                                        ->first();
                                    $countTotalWeight += number_format($dataRapidDetails->sack_weight, 2);
                                } else {
                                    $pluckWeightSample = DB::table('plug_sample_details')
                                        ->where('plug_sample_details.id', $getDataShipment->id_plug_sample_detail)
                                        ->pluck('plug_sample_details.hasil_sampel')
                                        ->first();
                                    $countTotalWeight += number_format($pluckWeightSample, 2);
                                }
                            }
                        }
                        $getDataRapidTest = DB::table('rapid_test_details')
                            ->join('ultraviolets', 'ultraviolets.id', 'rapid_test_details.id_ultraviolet')
                            ->where('ultraviolets.produk_bahan_baku', $finishCarousel->produk_bahan_baku)
                            ->select('rapid_test_details.*')
                            ->groupBy('rapid_test_details.id_rapid_test')
                            ->get();
                        $dataSampleIn = number_format(0, 2);
                        $dataSampleOut = number_format(0, 2);
                        if ($getDataRapidTest) {
                            foreach ($getDataRapidTest as $key => $dataRapidTest) {
                                $getSampleIn = DB::table('rapid_tests')
                                    ->where('rapid_tests.id', $dataRapidTest->id_rapid_test)
                                    ->pluck('rapid_tests.sample_in')
                                    ->first();
                                $dataSampleIn += number_format($getSampleIn, 2);
                                $getSampleOut = DB::table('rapid_tests')
                                    ->where('rapid_tests.id', $dataRapidTest->id_rapid_test)
                                    ->pluck('rapid_tests.sample_out')
                                    ->first();
                                $dataSampleOut += number_format($getSampleOut, 2);
                            }
                        }
                        $dataSampling = $dataSampleIn - $dataSampleOut;
                        $sumNettoNumbered = $sumNetto - $countTotalWeight - $dataSampling;
                        array_push($dataArrayCarouselFinish, [
                            'index' => $key + 1,
                            'code_raw' => null,
                            'name_raw' => $finishCarousel->produk_bahan_baku,
                            'created' => date('l, d F Y', strtotime(Carbon::now()->today())),
                            'last_netto' => number_format($sumNettoNumbered, 2),
                            'code' => 1,
                        ]);
                    }
                } else {
                    array_push($dataArrayCarouselFinish, [
                        'index' => null,
                        'code_raw' => null,
                        'name_raw' => null,
                        'created' => null,
                        'last_netto' => null,
                        'code' => 0,
                    ]);
                }

                return json_encode($dataArrayCarouselFinish);
            } else {
                return redirect()
                    ->back()
                    ->with('danger', 'Akses tidak diijinkan!');
            }
        } elseif ($this->role() == 'redirect') {
            return redirect()
                ->route('transfer-produksi')
                ->with('warning', 'Anda tidak diperbolehkan masuk ke Dashboard!');
        } else {
            Auth::Logout();

            return redirect()
                ->route('auth-login')
                ->with('info', 'Akun Anda tidak diperbolehkan masuk kedalam sistem.');
        }
    }

    public function get_all_finish(Request $request)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $dateMin = date('Y-m-d 00:00:00', strtotime($request['date_min']));
                $dateMax = date('Y-m-d 23:53:00', strtotime($request['date_max']));
                $nameProduct = Str::squish($request['product']);
                $dataArrayLabelFinish = [];
                $dataArrayLabelFinish = array_fill_keys(array_keys($dataArrayLabelFinish), 0);
                if ($dateMin == null || $dateMax == null || $nameProduct == null) {
                    $dataHome = DB::table('ultraviolets')
                        ->select('ultraviolets.id', 'ultraviolets.created_at', 'ultraviolets.produk_bahan_baku', DB::raw('DATE_FORMAT(ultraviolets.created_at, "%Y-%m-%d") as date'), DB::raw('COUNT(*) as count'))
                        ->where('ultraviolets.status_sorting', 1)
                        ->whereIn('ultraviolets.status_ultraviolet', [0, 1, 92, 93, 95])
                        // ->where('ultraviolets.produk_bahan_baku', 'LIKE', "%$nameProduct%")
                        // ->whereBetween('ultraviolets.created_at', [$dateMin, $dateMax])
                        ->groupBy('ultraviolets.produk_bahan_baku')
                        ->groupBy('date')
                        ->get();
                } elseif ($dateMin != null || $dateMax != null || $nameProduct != null) {
                    $dataHome = DB::table('ultraviolets')
                        ->select('ultraviolets.id', 'ultraviolets.created_at', 'ultraviolets.produk_bahan_baku', DB::raw('DATE_FORMAT(ultraviolets.created_at, "%Y-%m-%d") as date'), DB::raw('COUNT(*) as count'))
                        ->where('ultraviolets.status_sorting', 1)
                        ->whereIn('ultraviolets.status_ultraviolet', [0, 1, 92, 93, 95])
                        ->where('ultraviolets.produk_bahan_baku', 'LIKE', "%$nameProduct%")
                        ->whereBetween('ultraviolets.created_at', [$dateMin, $dateMax])
                        ->groupBy('ultraviolets.produk_bahan_baku')
                        ->groupBy('date')
                        ->get();
                } elseif (($dateMin != null && $dateMax != null) || $nameProduct == null) {
                    $dataHome = DB::table('ultraviolets')
                        ->select('ultraviolets.id', 'ultraviolets.created_at', 'ultraviolets.produk_bahan_baku', DB::raw('DATE_FORMAT(ultraviolets.created_at, "%Y-%m-%d") as date'), DB::raw('COUNT(*) as count'))
                        ->where('ultraviolets.status_sorting', 1)
                        ->whereIn('ultraviolets.status_ultraviolet', [0, 1, 92, 93, 95])
                        // ->where('ultraviolets.produk_bahan_baku', 'LIKE', "%$nameProduct%")
                        ->whereBetween('ultraviolets.created_at', [$dateMin, $dateMax])
                        ->groupBy('ultraviolets.produk_bahan_baku')
                        ->groupBy('date')
                        ->get();
                } elseif ($nameProduct != null || ($dateMin == null || $dateMax == null)) {
                    $dataHome = DB::table('ultraviolets')
                        ->select('ultraviolets.id', 'ultraviolets.created_at', 'ultraviolets.produk_bahan_baku', DB::raw('DATE_FORMAT(ultraviolets.created_at, "%Y-%m-%d") as date'), DB::raw('COUNT(*) as count'))
                        ->where('ultraviolets.status_sorting', 1)
                        ->whereIn('ultraviolets.status_ultraviolet', [0, 1, 92, 93, 95])
                        ->where('ultraviolets.produk_bahan_baku', 'LIKE', "%$nameProduct%")
                        //->whereBetween('ultraviolets.created_at', [$dateMin, $dateMax])
                        ->groupBy('ultraviolets.produk_bahan_baku')
                        ->groupBy('date')
                        ->get();
                } else {
                    $dataHome = DB::table('ultraviolets')
                        ->select('ultraviolets.id', 'ultraviolets.created_at', 'ultraviolets.produk_bahan_baku', DB::raw('DATE_FORMAT(ultraviolets.created_at, "%Y-%m-%d") as date'), DB::raw('COUNT(*) as count'))
                        ->where('ultraviolets.status_sorting', 1)
                        ->whereIn('ultraviolets.status_ultraviolet', [0, 1, 92, 93, 95])
                        // ->where('ultraviolets.produk_bahan_baku', 'LIKE', "%$nameProduct%")
                        // ->whereBetween('ultraviolets.created_at', [$dateMin, $dateMax])
                        ->groupBy('ultraviolets.produk_bahan_baku')
                        ->groupBy('date')
                        ->get();
                }
                if ($dataHome) {
                    foreach ($dataHome as $key => $dataHome) {
                        $checkUltravioletInShipment = DB::table('shipment_details')
                            ->where('id_ultraviolet', $dataHome->id)
                            ->select('*')
                            ->first();
                        if (!$checkUltravioletInShipment) {
                            $dataHomeFinish['id'] = $dataHome->id;
                            $dataHomeFinish['created_at'] = $dataHome->created_at;
                            $dataHomeFinish['nama_bahan_baku'] = $dataHome->produk_bahan_baku;
                            $sumNetto = DB::table('ultraviolets')
                                ->where('ultraviolets.produk_bahan_baku', $dataHome->produk_bahan_baku)
                                ->where(DB::raw("DATE_FORMAT(ultraviolets.created_at, '%Y-%m-%d')"), '=', $dataHome->date)
                                ->whereIn('ultraviolets.status_ultraviolet', [0, 1, 92, 93, 95])
                                ->select('ultraviolets.berat_netto_ultraviolet')
                                ->sum('ultraviolets.berat_netto_ultraviolet');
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
                }

                return json_encode($dataArrayLabelFinish);
            } else {
                return redirect()
                    ->back()
                    ->with('danger', 'Akses tidak diijinkan!');
            }
        } elseif ($this->role() == 'redirect') {
            return redirect()
                ->route('transfer-produksi')
                ->with('warning', 'Anda tidak diperbolehkan masuk ke Dashboard!');
        } else {
            Auth::Logout();

            return redirect()
                ->route('auth-login')
                ->with('info', 'Akun Anda tidak diperbolehkan masuk kedalam sistem.');
        }
    }

    public function get_all_production(Request $request)
    {
        if ($this->role() == 'grant') {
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
        } elseif ($this->role() == 'redirect') {
            return redirect()
                ->route('transfer-produksi')
                ->with('warning', 'Anda tidak diperbolehkan masuk ke Dashboard!');
        } else {
            Auth::Logout();

            return redirect()
                ->route('auth-login')
                ->with('info', 'Akun Anda tidak diperbolehkan masuk kedalam sistem.');
        }
    }

    public function get_all_finish_uv_home(Request $request, $id, $idp, $idl)
    {
        if ($this->role() == 'grant') {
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
        } elseif ($this->role() == 'redirect') {
            return redirect()
                ->route('transfer-produksi')
                ->with('warning', 'Anda tidak diperbolehkan masuk ke Dashboard!');
        } else {
            Auth::Logout();

            return redirect()
                ->route('auth-login')
                ->with('info', 'Akun Anda tidak diperbolehkan masuk kedalam sistem.');
        }
    }

    public function get_all_reject_uv_home(Request $request, $id, $idp, $idl)
    {
        if ($this->role() == 'grant') {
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
        } elseif ($this->role() == 'redirect') {
            return redirect()
                ->route('transfer-produksi')
                ->with('warning', 'Anda tidak diperbolehkan masuk ke Dashboard!');
        } else {
            Auth::Logout();

            return redirect()
                ->route('auth-login')
                ->with('info', 'Akun Anda tidak diperbolehkan masuk kedalam sistem.');
        }
    }

    public function get_all_shrink_production(Request $request)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $dataArrayCarouselShrinkProduction = [];
                $dataArrayCarouselShrinkProduction = array_fill_keys(array_keys($dataArrayCarouselShrinkProduction), 0);
                $shrinkProductionCarousel = DB::table('share_lines')
                    ->join('users', 'users.id', 'share_lines.created_by')
                    ->select('share_lines.*', 'users.name')
                    ->where('share_lines.created_at', '>=', Carbon::now()->today())
                    ->get();
                if ($shrinkProductionCarousel) {
                    foreach ($shrinkProductionCarousel as $keys => $shrinkProductionCarousel) {
                        $labels = DB::table('labels')
                            ->where('id', $shrinkProductionCarousel->id_label)
                            ->select('labels.*')
                            ->first();
                        $production = DB::table('productions')
                            ->where('id', $shrinkProductionCarousel->id_production)
                            ->select('productions.*')
                            ->first();
                        $rawMaterials = DB::table('raw_materials')
                            ->where('id', $labels->id_bahan_baku)
                            ->select('raw_materials.*')
                            ->first();
                        $supplier = DB::table('suppliers')
                            ->where('id', $labels->id_supplier)
                            ->select('suppliers.*')
                            ->first();
                        $shift = DB::table('shifts')
                            ->where('id', $shrinkProductionCarousel->shift)
                            ->select('shifts.*')
                            ->first();
                        $supervisor = DB::table('users')
                            ->where('id', $shrinkProductionCarousel->id_supervisor)
                            ->select('users.*')
                            ->first();
                        $getDate = DB::table('share_lines')
                            ->where('id_production', $shrinkProductionCarousel->id_production)
                            ->where('id_label', $shrinkProductionCarousel->id_label)
                            ->where('id_supervisor', $shrinkProductionCarousel->id_supervisor)
                            ->where('shift', $shrinkProductionCarousel->shift)
                            ->pluck('created_at')
                            ->first();
                        $sumCrackingByLabelAndShift = DB::table('crackings')
                            ->join('productions', 'productions.id', 'crackings.id_production')
                            ->join('labels', 'labels.id', 'crackings.id_label')
                            ->join('shifts', 'shifts.id', 'productions.shift')
                            ->where('crackings.id_production', $shrinkProductionCarousel->id_production)
                            ->where('crackings.id_label', $shrinkProductionCarousel->id_label)
                            ->where('productions.id', $shrinkProductionCarousel->id_production)
                            //->where('productions.shift',$shrinkProductionCarousel->shift)
                            ->where('labels.id', $shrinkProductionCarousel->id_label)
                            ->where('crackings.created_at', '>=', Carbon::now()->today())
                            ->pluck('crackings.berat_netto_cracking')
                            ->sum();
                        $sumShrinkCrackingByLabelAndShift = DB::table('crackings')
                            ->join('productions', 'productions.id', 'crackings.id_production')
                            ->join('labels', 'labels.id', 'crackings.id_label')
                            ->join('shifts', 'shifts.id', 'productions.shift')
                            ->where('crackings.id_production', $shrinkProductionCarousel->id_production)
                            ->where('crackings.id_label', $shrinkProductionCarousel->id_label)
                            ->where('productions.id', $shrinkProductionCarousel->id_production)
                            //->where('productions.shift',$shrinkProductionCarousel->shift)
                            ->where('labels.id', $shrinkProductionCarousel->id_label)
                            ->where('crackings.created_at', '>=', Carbon::now()->today())
                            ->pluck('crackings.susut_cracking')
                            ->sum();
                        $totalSumCrackingByLabelAndShift = $sumCrackingByLabelAndShift + $sumShrinkCrackingByLabelAndShift;
                        $subTotalSummaryProduct = null;
                        $summaryProductFromCutting = DB::table('cuttings')
                            ->join('share_lines', 'share_lines.id', 'cuttings.id_share_line')
                            //->where('cuttings.id_share_line', $shrinkProductionCarousel->id_share_line)
                            ->where('cuttings.id_production', $shrinkProductionCarousel->id_production)
                            ->where('cuttings.id_label', $shrinkProductionCarousel->id_label)
                            ->whereIn('cuttings.status_sorting', [1])
                            ->whereIn('cuttings.status', [1])
                            ->where('share_lines.shift', $shrinkProductionCarousel->shift)
                            ->where('share_lines.id_supervisor', $shrinkProductionCarousel->id_supervisor)
                            ->where('share_lines.created_at', '>=', Carbon::now()->today())
                            ->select('cuttings.*')
                            ->groupBy('cuttings.produk_bahan_baku')
                            ->get();
                        if ($summaryProductFromCutting) {
                            foreach ($summaryProductFromCutting as $key => $summaryProductFromCutting) {
                                $sumTotalNettoCutting = DB::table('cuttings')
                                    ->join('share_lines', 'share_lines.id', 'cuttings.id_share_line')
                                    //->where('cuttings.id_share_line', $shrinkProductionCarousel->id_share_line)
                                    ->where('cuttings.id_production', $shrinkProductionCarousel->id_production)
                                    ->where('cuttings.id_label', $shrinkProductionCarousel->id_label)
                                    //->where('cuttings.no_bagian', $summaryProductFromCutting->no_bagian)
                                    ->where('cuttings.produk_bahan_baku', $summaryProductFromCutting->produk_bahan_baku)
                                    ->where('cuttings.status_sorting', 1)
                                    ->where('cuttings.status', 1)
                                    ->where('share_lines.shift', $shrinkProductionCarousel->shift)
                                    ->where('share_lines.id_supervisor', $shrinkProductionCarousel->id_supervisor)
                                    ->where('share_lines.created_at', '>=', Carbon::now()->today())
                                    ->pluck('cuttings.berat_netto_cutting')
                                    ->sum();
                                $calcPercentsCutting = number_format(($sumTotalNettoCutting / $totalSumCrackingByLabelAndShift) * 100, 2);
                                $subTotalSummaryProduct += $sumTotalNettoCutting;
                            }
                        }
                        $summaryProductFromUltraviolet = DB::table('ultraviolets')
                            ->join('share_lines', 'share_lines.id', 'ultraviolets.id_share_line')
                            //->where('ultraviolets.id_share_line', $shrinkProductionCarousel->id_share_line)
                            ->where('ultraviolets.id_production', $shrinkProductionCarousel->id_production)
                            ->where('ultraviolets.id_label', $shrinkProductionCarousel->id_label)
                            ->whereIn('ultraviolets.status_sorting', [1])
                            //->whereNotIn('ultraviolets.status',[92,93,94,95,96,97,98,99])
                            ->whereNotIn('ultraviolets.status_ultraviolet', [96, 97, 98, 99])
                            ->where('share_lines.shift', $shrinkProductionCarousel->shift)
                            ->where('share_lines.id_supervisor', $shrinkProductionCarousel->id_supervisor)
                            ->where('share_lines.created_at', '>=', Carbon::now()->today())
                            ->select('ultraviolets.*')
                            ->groupBy('ultraviolets.produk_bahan_baku')
                            ->get();
                        if ($summaryProductFromUltraviolet) {
                            foreach ($summaryProductFromUltraviolet as $key => $summaryProductFromUltraviolet) {
                                $sumTotalNettoUltraviolet = DB::table('ultraviolets')
                                    ->join('share_lines', 'share_lines.id', 'ultraviolets.id_share_line')
                                    //->where('ultraviolets.id_share_line', $shrinkProductionCarousel->id_share_line)
                                    ->where('ultraviolets.id_production', $shrinkProductionCarousel->id_production)
                                    ->where('ultraviolets.id_label', $shrinkProductionCarousel->id_label)
                                    //->where('ultraviolets.no_bagian', $summaryProductFromUltraviolet->no_bagian)
                                    ->where('ultraviolets.produk_bahan_baku', $summaryProductFromUltraviolet->produk_bahan_baku)
                                    ->where('ultraviolets.status_sorting', 1)
                                    //->whereNotIn('ultraviolets.status',[92,93,94,95,96,97,98,99])
                                    ->whereNotIn('ultraviolets.status_ultraviolet', [96, 97, 98, 99])
                                    ->where('share_lines.shift', $shrinkProductionCarousel->shift)
                                    ->where('share_lines.id_supervisor', $shrinkProductionCarousel->id_supervisor)
                                    ->where('share_lines.created_at', '>=', Carbon::now()->today())
                                    ->pluck('ultraviolets.berat_netto_ultraviolet')
                                    ->sum();
                                $calcPercentsUltraviolet = number_format(($sumTotalNettoUltraviolet / $totalSumCrackingByLabelAndShift) * 100, 2);
                                $subTotalSummaryProduct += $sumTotalNettoUltraviolet;
                            }
                        }
                        $summaryProductFromSortingShell = DB::table('sortings')
                            ->join('share_lines', 'share_lines.id', 'sortings.id_share_line')
                            //->where('sortings.id_share_line', $shrinkProductionCarousel->id_share_line)
                            ->where('sortings.id_production', $shrinkProductionCarousel->id_production)
                            ->where('sortings.id_label', $shrinkProductionCarousel->id_label)
                            ->whereIn('sortings.status_sorting', [1])
                            ->where('sortings.status', 0)
                            ->where('share_lines.shift', $shrinkProductionCarousel->shift)
                            ->where('share_lines.id_supervisor', $shrinkProductionCarousel->id_supervisor)
                            ->where('share_lines.created_at', '>=', Carbon::now()->today())
                            ->select('sortings.*')
                            ->groupBy('sortings.produk_bahan_baku')
                            ->get();
                        if ($summaryProductFromSortingShell) {
                            foreach ($summaryProductFromSortingShell as $key => $summaryProductFromSortingShell) {
                                $sumTotalNettoSortingShell = DB::table('sortings')
                                    ->join('share_lines', 'share_lines.id', 'sortings.id_share_line')
                                    //->where('sortings.id_share_line', $shrinkProductionCarousel->id_share_line)
                                    ->where('sortings.id_production', $shrinkProductionCarousel->id_production)
                                    ->where('sortings.id_label', $shrinkProductionCarousel->id_label)
                                    //->where('sortings.no_bagian', $summaryProductFromSortingShell->no_bagian)
                                    //->where('sortings.no_urut', $summaryProductFromSortingShell->no_urut)
                                    ->where('sortings.produk_bahan_baku', $summaryProductFromSortingShell->produk_bahan_baku)
                                    ->where('sortings.status_sorting', 1)
                                    ->where('sortings.status', 0)
                                    ->where('share_lines.shift', $shrinkProductionCarousel->shift)
                                    ->where('share_lines.id_supervisor', $shrinkProductionCarousel->id_supervisor)
                                    ->where('share_lines.created_at', '>=', Carbon::now()->today())
                                    ->pluck('sortings.berat_netto_sorting')
                                    ->sum();
                                $calcPercentsSortingShell = number_format(($sumTotalNettoSortingShell / $totalSumCrackingByLabelAndShift) * 100, 2);
                                $subTotalSummaryProduct += $sumTotalNettoSortingShell;
                            }
                        }
                        $summaryProductFromUltravioletShell = DB::table('ultraviolets')
                            ->join('share_lines', 'share_lines.id', 'ultraviolets.id_share_line')
                            //->where('ultraviolets.id_share_line', $shrinkProductionCarousel->id_share_line)
                            ->where('ultraviolets.id_production', $shrinkProductionCarousel->id_production)
                            ->where('ultraviolets.id_label', $shrinkProductionCarousel->id_label)
                            ->whereIn('ultraviolets.status_sorting', [1])
                            ->where('ultraviolets.status', 95)
                            ->where('ultraviolets.status_ultraviolet', 95)
                            ->where('share_lines.shift', $shrinkProductionCarousel->shift)
                            ->where('share_lines.id_supervisor', $shrinkProductionCarousel->id_supervisor)
                            ->where('share_lines.created_at', '>=', Carbon::now()->today())
                            ->select('ultraviolets.*')
                            ->groupBy('ultraviolets.produk_bahan_baku')
                            ->get();
                        if ($summaryProductFromUltravioletShell) {
                            foreach ($summaryProductFromUltravioletShell as $key => $summaryProductFromUltravioletShell) {
                                $sumTotalNettoUltravioletShell = DB::table('ultraviolets')
                                    ->join('share_lines', 'share_lines.id', 'ultraviolets.id_share_line')
                                    //->where('ultraviolets.id_share_line', $shrinkProductionCarousel->id_share_line)
                                    ->where('ultraviolets.id_production', $shrinkProductionCarousel->id_production)
                                    ->where('ultraviolets.id_label', $shrinkProductionCarousel->id_label)
                                    //->where('ultraviolets.no_bagian', $summaryProductFromUltravioletShell->no_bagian)
                                    ->where('ultraviolets.produk_bahan_baku', $summaryProductFromUltravioletShell->produk_bahan_baku)
                                    ->where('ultraviolets.status_sorting', 1)
                                    ->where('ultraviolets.status_ultraviolet', 95)
                                    ->where('share_lines.shift', $shrinkProductionCarousel->shift)
                                    ->where('share_lines.id_supervisor', $shrinkProductionCarousel->id_supervisor)
                                    ->where('share_lines.created_at', '>=', Carbon::now()->today())
                                    ->pluck('ultraviolets.berat_netto_ultraviolet')
                                    ->sum();
                                $calcPercentsUltravioletShell = number_format(($sumTotalNettoUltravioletShell / $totalSumCrackingByLabelAndShift) * 100, 2);
                                $subTotalSummaryProduct += $sumTotalNettoUltravioletShell;
                            }
                        }
                        $summaryProductFromCuttingDust = DB::table('cuttings')
                            ->join('share_lines', 'share_lines.id', 'cuttings.id_share_line')
                            //->where('cuttings.id_share_line', $shrinkProductionCarousel->id_share_line)
                            ->where('cuttings.id_production', $shrinkProductionCarousel->id_production)
                            ->where('cuttings.id_label', $shrinkProductionCarousel->id_label)
                            ->whereIn('cuttings.status_sorting', [0])
                            ->where('cuttings.status', 5)
                            ->where('share_lines.shift', $shrinkProductionCarousel->shift)
                            ->where('share_lines.id_supervisor', $shrinkProductionCarousel->id_supervisor)
                            ->where('share_lines.created_at', '>=', Carbon::now()->today())
                            ->select('cuttings.*')
                            ->groupBy('cuttings.produk_bahan_baku')
                            ->get();
                        if ($summaryProductFromCuttingDust) {
                            foreach ($summaryProductFromCuttingDust as $key => $summaryProductFromCuttingDust) {
                                $sumTotalNettoSortingShell = DB::table('cuttings')
                                    ->join('share_lines', 'share_lines.id', 'cuttings.id_share_line')
                                    //->where('cuttings.id_share_line', $shrinkProductionCarousel->id_share_line)
                                    ->where('cuttings.id_production', $shrinkProductionCarousel->id_production)
                                    ->where('cuttings.id_label', $shrinkProductionCarousel->id_label)
                                    //->where('cuttings.no_bagian', $summaryProductFromCuttingDust->no_bagian)
                                    //->where('cuttings.no_urut', $summaryProductFromCuttingDust->no_urut)
                                    ->where('cuttings.produk_bahan_baku', $summaryProductFromCuttingDust->produk_bahan_baku)
                                    ->where('cuttings.status_sorting', 0)
                                    ->where('cuttings.status', 5)
                                    ->where('share_lines.shift', $shrinkProductionCarousel->shift)
                                    ->where('share_lines.id_supervisor', $shrinkProductionCarousel->id_supervisor)
                                    ->where('share_lines.created_at', '>=', Carbon::now()->today())
                                    ->pluck('cuttings.berat_netto_cutting')
                                    ->sum();
                                $calcPercentsSortingShell = number_format(($sumTotalNettoSortingShell / $totalSumCrackingByLabelAndShift) * 100, 2);
                                $subTotalSummaryProduct += $sumTotalNettoSortingShell;
                            }
                        }
                        $subTotalPercentsSummaryProduct = number_format(($subTotalSummaryProduct / $totalSumCrackingByLabelAndShift) * 100, 2);
                        $summaryByProductFromCuttingReject = DB::table('cuttings')
                            ->join('share_lines', 'share_lines.id', 'cuttings.id_share_line')
                            //->where('cuttings.id_share_line', $shrinkProductionCarousel->id_share_line)
                            ->where('cuttings.id_production', $shrinkProductionCarousel->id_production)
                            ->where('cuttings.id_label', $shrinkProductionCarousel->id_label)
                            ->whereIn('cuttings.status_sorting', [0])
                            //->whereNotIn('cuttings.status',[92,93,94,95,96,97,98,99])
                            ->whereIn('cuttings.status', [6])
                            ->where('share_lines.shift', $shrinkProductionCarousel->shift)
                            ->where('share_lines.id_supervisor', $shrinkProductionCarousel->id_supervisor)
                            ->where('share_lines.created_at', '>=', Carbon::now()->today())
                            ->pluck('cuttings.berat_netto_cutting')
                            ->sum();
                        $summaryByProductFromUltravioletReject = DB::table('ultraviolets')
                            ->join('share_lines', 'share_lines.id', 'ultraviolets.id_share_line')
                            //->where('ultraviolets.id_share_line', $shrinkProductionCarousel->id_share_line)
                            ->where('ultraviolets.id_production', $shrinkProductionCarousel->id_production)
                            ->where('ultraviolets.id_label', $shrinkProductionCarousel->id_label)
                            ->whereIn('ultraviolets.status_sorting', [0])
                            //->whereNotIn('ultraviolets.status',[92,93,94,95,96,97,98,99])
                            ->whereNotIn('ultraviolets.status_ultraviolet', [ /* 95, */96, 97, 98, 99])
                            ->where('ultraviolets.produk_bahan_baku', 'LIKE', '%Jamur%')
                            ->where('share_lines.shift', $shrinkProductionCarousel->shift)
                            ->where('share_lines.id_supervisor', $shrinkProductionCarousel->id_supervisor)
                            ->where('share_lines.created_at', '>=', Carbon::now()->today())
                            ->pluck('ultraviolets.berat_netto_ultraviolet')
                            ->sum();
                        if ($summaryByProductFromUltravioletReject) {
                            $nettoSummaryByProduct = $summaryByProductFromUltravioletReject;
                            $calcPercentsSummaryByProduct = number_format(($summaryByProductFromUltravioletReject / $totalSumCrackingByLabelAndShift) * 100, 2);
                        } else {
                            $nettoSummaryByProduct = $summaryByProductFromCuttingReject;
                            $calcPercentsSummaryByProduct = number_format(($summaryByProductFromCuttingReject / $totalSumCrackingByLabelAndShift) * 100, 2);
                        }
                        $summaryByProductFromSorting = DB::table('sortings')
                            ->join('share_lines', 'share_lines.id', 'sortings.id_share_line')
                            //->where('sortings.id_share_line', $shrinkProductionCarousel->id_share_line)
                            ->where('sortings.id_production', $shrinkProductionCarousel->id_production)
                            ->where('sortings.id_label', $shrinkProductionCarousel->id_label)
                            ->whereIn('sortings.status_sorting', [0])
                            ->where('sortings.status', 0)
                            ->where('share_lines.shift', $shrinkProductionCarousel->shift)
                            ->where('share_lines.id_supervisor', $shrinkProductionCarousel->id_supervisor)
                            // ->where('share_lines.created_at', '>=', Carbon::now()->today())
                            ->select('sortings.*')
                            ->groupBy('sortings.produk_bahan_baku')
                            ->get();
                        $sumSummaryByProductFromSorting = DB::table('sortings')
                            ->join('share_lines', 'share_lines.id', 'sortings.id_share_line')
                            //->where('sortings.id_share_line', $shrinkProductionCarousel->id_share_line)
                            ->where('sortings.id_production', $shrinkProductionCarousel->id_production)
                            ->where('sortings.id_label', $shrinkProductionCarousel->id_label)
                            ->whereIn('sortings.status_sorting', [0])
                            ->where('sortings.status', 0)
                            ->where('share_lines.shift', $shrinkProductionCarousel->shift)
                            ->where('share_lines.id_supervisor', $shrinkProductionCarousel->id_supervisor)
                            ->where('share_lines.created_at', '>=', Carbon::now()->today())
                            ->pluck('sortings.berat_netto_sorting')
                            ->sum();
                        foreach ($summaryByProductFromSorting as $key => $summaryByProductFromSorting) {
                            $sumTotalNettoSorting = DB::table('sortings')
                                ->join('share_lines', 'share_lines.id', 'sortings.id_share_line')
                                //->where('sortings.id_share_line', $shrinkProductionCarousel->id_share_line)
                                ->where('sortings.id_production', $shrinkProductionCarousel->id_production)
                                ->where('sortings.id_label', $shrinkProductionCarousel->id_label)
                                //->where('sortings.no_bagian', $summaryByProductFromSorting->no_bagian)
                                //->where('sortings.no_urut', $summaryByProductFromSorting->no_urut)
                                ->where('sortings.produk_bahan_baku', $summaryByProductFromSorting->produk_bahan_baku)
                                ->where('sortings.status_sorting', 0)
                                ->where('sortings.status', 0)
                                ->where('share_lines.shift', $shrinkProductionCarousel->shift)
                                ->where('share_lines.id_supervisor', $shrinkProductionCarousel->id_supervisor)
                                ->where('share_lines.created_at', '>=', Carbon::now()->today())
                                ->pluck('sortings.berat_netto_sorting')
                                ->sum();
                            $calcPercentsSorting = number_format(($sumTotalNettoSorting / $totalSumCrackingByLabelAndShift) * 100, 2);
                        }
                        $summaryByProductFromUltravioletShell = DB::table('ultraviolets')
                            ->join('share_lines', 'share_lines.id', 'ultraviolets.id_share_line')
                            //->where('ultraviolets.id_share_line', $shrinkProductionCarousel->id_share_line)
                            ->where('ultraviolets.id_production', $shrinkProductionCarousel->id_production)
                            ->where('ultraviolets.id_label', $shrinkProductionCarousel->id_label)
                            ->where('ultraviolets.status_sorting', 0)
                            ->where('ultraviolets.status_ultraviolet', 95)
                            ->whereNot('ultraviolets.produk_bahan_baku', 'LIKE', '%Jamur%')
                            ->where('share_lines.shift', $shrinkProductionCarousel->shift)
                            ->where('share_lines.id_supervisor', $shrinkProductionCarousel->id_supervisor)
                            ->where('share_lines.created_at', '>=', Carbon::now()->today())
                            ->select('ultraviolets.*')
                            ->groupBy('ultraviolets.produk_bahan_baku')
                            ->get();
                        $sumSummaryByProductFromUltravioletShell = DB::table('ultraviolets')
                            ->join('share_lines', 'share_lines.id', 'ultraviolets.id_share_line')
                            //->where('ultraviolets.id_share_line', $shrinkProductionCarousel->id_share_line)
                            ->where('ultraviolets.id_production', $shrinkProductionCarousel->id_production)
                            ->where('ultraviolets.id_label', $shrinkProductionCarousel->id_label)
                            ->where('ultraviolets.status_sorting', 0)
                            ->where('ultraviolets.status_ultraviolet', 95)
                            ->whereNot('ultraviolets.produk_bahan_baku', 'LIKE', '%Jamur%')
                            ->where('share_lines.shift', $shrinkProductionCarousel->shift)
                            ->where('share_lines.id_supervisor', $shrinkProductionCarousel->id_supervisor)
                            ->where('share_lines.created_at', '>=', Carbon::now()->today())
                            ->pluck('ultraviolets.berat_netto_ultraviolet')
                            ->sum();
                        foreach ($summaryByProductFromUltravioletShell as $key => $summaryByProductFromUltravioletShell) {
                            $sumTotalNettoUltravioletShell = DB::table('ultraviolets')
                                ->join('share_lines', 'share_lines.id', 'ultraviolets.id_share_line')
                                //->where('ultraviolets.id_share_line', $shrinkProductionCarousel->id_share_line)
                                ->where('ultraviolets.id_production', $shrinkProductionCarousel->id_production)
                                ->where('ultraviolets.id_label', $shrinkProductionCarousel->id_label)
                                //->where('ultraviolets.no_bagian', $summaryByProductFromUltravioletShell->no_bagian)
                                ->where('ultraviolets.produk_bahan_baku', $summaryByProductFromUltravioletShell->produk_bahan_baku)
                                ->where('ultraviolets.status_sorting', 0)
                                ->where('ultraviolets.status_ultraviolet', 95)
                                ->whereNot('ultraviolets.produk_bahan_baku', 'LIKE', '%Jamur%')
                                ->where('share_lines.shift', $shrinkProductionCarousel->shift)
                                ->where('share_lines.id_supervisor', $shrinkProductionCarousel->id_supervisor)
                                ->where('share_lines.created_at', '>=', Carbon::now()->today())
                                ->pluck('ultraviolets.berat_netto_ultraviolet')
                                ->sum();
                            $calcPercentsUltravioletShell = number_format(($sumTotalNettoUltravioletShell / $totalSumCrackingByLabelAndShift) * 100, 2);
                        }
                        $subTotalSummaryByProduct = $summaryByProductFromUltravioletReject + $sumSummaryByProductFromSorting + $sumSummaryByProductFromUltravioletShell;
                        $subTotalPercentsSummaryByProduct = number_format(($subTotalSummaryByProduct / $totalSumCrackingByLabelAndShift) * 100, 2);
                        $getSummaryShrinkAll = $sumCrackingByLabelAndShift + $sumShrinkCrackingByLabelAndShift - $subTotalSummaryProduct - $subTotalSummaryByProduct;
                        $subTotalPercentsSummaryShrinkAll = number_format(($getSummaryShrinkAll / $totalSumCrackingByLabelAndShift) * 100, 2);
                        if ($subTotalPercentsSummaryShrinkAll >= 1.0) {
                            array_push($dataArrayCarouselShrinkProduction, [
                                'count' => $keys + 1,
                                'index' => $keys + 1,
                                'code_raw' => $labels->label,
                                'name_raw' => $rawMaterials->nama_bahan_baku,
                                'created_by' => $shrinkProductionCarousel->name,
                                'shift' => $shift->shift,
                                'created_at' => $getDate,
                                'percent' => $subTotalPercentsSummaryShrinkAll,
                                'id_label' => $shrinkProductionCarousel->id_label,
                                'id_production' => $shrinkProductionCarousel->id_production,
                                'id_shift' => $shrinkProductionCarousel->shift,
                                'id_supervisor' => $shrinkProductionCarousel->id_supervisor,
                                'code' => 1,
                            ]);
                        }
                    }
                } else {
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
                        'code' => 0,
                    ]);
                }

                return json_encode($dataArrayCarouselShrinkProduction);
            } else {
                return redirect()
                    ->back()
                    ->with('danger', 'Akses tidak diijinkan!');
            }
        } elseif ($this->role() == 'redirect') {
            return redirect()
                ->route('transfer-produksi')
                ->with('warning', 'Anda tidak diperbolehkan masuk ke Dashboard!');
        } else {
            Auth::Logout();

            return redirect()
                ->route('auth-login')
                ->with('info', 'Akun Anda tidak diperbolehkan masuk kedalam sistem.');
        }
    }
}
