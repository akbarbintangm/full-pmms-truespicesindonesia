<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class TrackingController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */

    public function role()
    {
        if (Auth::user()->role == 'SA' || Auth::user()->role == 'DU' || Auth::user()->role == 'FIN' || Auth::user()->role == 'MO' || Auth::user()->role == 'HRD' || Auth::user()->role == 'AUD' || Auth::user()->role == 'KW' || Auth::user()->role == 'AWH') {
            return 'grant';
        } elseif (Auth::user()->role == 'AP') {
            return 'redirect';
        } elseif (Auth::user()->role == 'KP' || Auth::user()->role == 'SP') {
            return 'redirect';
        } elseif (Auth::user()->role == 'KQC' || Auth::user()->role == 'QC') {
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

            $query = "SELECT
            a.id_pallet_production,
            a.pallet_code,
            a.id_ultraviolet,
            a.id_plug_sample_detail,
            a.updated_at,
            MAX(a.sack_weight) AS sack_weight,
            MAX(a.label_sample) AS label_sample,
            MAX(a.track_status) AS track_status,
            MAX(a.status_sack) AS status_sack
          FROM
            (
              SELECT
                a.id_pallet_production,
                c.pallet_code,
                a.id_ultraviolet,
                a.id_plug_sample_detail,
                a.updated_at,
                b.label_sample AS label_sample,
                a.sack_weight,
                CASE
                  WHEN a.status = 0 THEN 'Rapid Test'
                  ELSE 'Racking'
                END AS track_status,
                a.status_sack
              FROM
                rapid_test_details a
                LEFT JOIN plug_sample_details b ON b.id = a.id_plug_sample_detail
                LEFT JOIN pallet_productions c ON c.id = a.id_pallet_production
              UNION ALL
              SELECT
                a.id_pallet_production,
                c.pallet_code,
                a.id_ultraviolet,
                a.id_plug_sample_detail,
                a.updated_at,
                b.label_sample AS label_sample,
                b.hasil_sampel AS sack_weight,
                CASE
                  WHEN a.status = 0 THEN 'Racking'
                  WHEN a.status = 1 THEN 'OKKPD'
                  ELSE 'Shipment'
                END AS track_status,
                '-' AS status_sack
              FROM
                racking_details a
                LEFT JOIN plug_sample_details b ON b.id = a.id_plug_sample_detail
                LEFT JOIN pallet_productions c ON c.id = a.id_pallet_production
              UNION ALL
              SELECT
                c.id_pallet_production,
                d.pallet_code,
                a.id_ultraviolet,
                a.id_plug_sample_detail,
                a.updated_at,
                b.label_sample AS label_sample,
                b.hasil_sampel AS sack_weight,
                CASE
                  WHEN a.status = 0 THEN 'OKKPD'
                  ELSE 'Shipment'
                END AS track_status,
                a.status_sack
              FROM
                authority_product_details a
                LEFT JOIN plug_sample_details b ON b.id = a.id_plug_sample_detail
                LEFT JOIN racking_details c ON c.id = a.id_racking_detail
                LEFT JOIN pallet_productions d ON d.id = c.id_pallet_production
              UNION ALL
              SELECT
                c.id_pallet_production,
                d.pallet_code,
                a.id_ultraviolet,
                a.id_plug_sample_detail,
                a.updated_at,
                b.label_sample AS label_sample,
                b.hasil_sampel AS sack_weight,
                CASE
                  WHEN a.status = 0 THEN 'Shipment'
                  ELSE 'Ready to Shipment'
                END AS track_status,
                '-' AS status_sack
              FROM
                shipment_details a
                LEFT JOIN plug_sample_details b ON b.id = a.id_plug_sample_detail
                LEFT JOIN racking_details c ON c.id = a.id_racking_detail
                LEFT JOIN pallet_productions d ON d.id = c.id_pallet_production
            ) a
          GROUP BY
            a.id_pallet_production,
            a.pallet_code,
            a.id_ultraviolet,
            a.id_plug_sample_detail,
            a.updated_at";
            $tracking_status = DB::select($query);

            return view('warehouse/tracking', compact('firstName', 'lastName', 'tracking_status'));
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

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function export_pdf(Request $request)
    {
        if ($this->role() == 'grant') {
            $initialsName = Auth::user()->name;
            $name_array = explode(' ', trim($initialsName));
            $firstName = $name_array[0];
            $lastName = $name_array[count($name_array) - 1];


            $track = $request->input('track');
            $query = "SELECT
            a.id_pallet_production,
            a.pallet_code,
            a.id_ultraviolet,
            a.id_plug_sample_detail,
            a.updated_at,
            MAX(a.sack_weight) AS sack_weight,
            MAX(a.label_sample) AS label_sample,
            MAX(a.track_status) AS track_status,
            MAX(a.status_sack) AS status_sack

          FROM
            (
              SELECT
                a.id_pallet_production,
                c.pallet_code,
                a.id_ultraviolet,
                a.id_plug_sample_detail,
                a.updated_at,
                b.label_sample AS label_sample,
                a.sack_weight,
                CASE
                  WHEN a.status = 0 THEN 'Rapid Test'
                  ELSE 'Racking'
                END AS track_status,
                a.status_sack
              FROM
                rapid_test_details a
                LEFT JOIN plug_sample_details b ON b.id = a.id_plug_sample_detail
                LEFT JOIN pallet_productions c ON c.id = a.id_pallet_production
              UNION ALL
              SELECT
                a.id_pallet_production,
                c.pallet_code,
                a.id_ultraviolet,
                a.id_plug_sample_detail,
                a.updated_at,
                b.label_sample AS label_sample,
                b.hasil_sampel AS sack_weight,
                CASE
                  WHEN a.status = 0 THEN 'Racking'
                  WHEN a.status = 1 THEN 'OKKPD'
                  ELSE 'Shipment'
                END AS track_status,
                '-' AS status_sack
              FROM
                racking_details a
                LEFT JOIN plug_sample_details b ON b.id = a.id_plug_sample_detail
                LEFT JOIN pallet_productions c ON c.id = a.id_pallet_production
              UNION ALL
              SELECT
                c.id_pallet_production,
                d.pallet_code,
                a.id_ultraviolet,
                a.id_plug_sample_detail,
                a.updated_at,
                b.label_sample AS label_sample,
                b.hasil_sampel AS sack_weight,
                CASE
                  WHEN a.status = 0 THEN 'OKKPD'
                  ELSE 'Shipment'
                END AS track_status,
                a.status_sack
              FROM
                authority_product_details a
                LEFT JOIN plug_sample_details b ON b.id = a.id_plug_sample_detail
                LEFT JOIN racking_details c ON c.id = a.id_racking_detail
                LEFT JOIN pallet_productions d ON d.id = c.id_pallet_production
              UNION ALL
              SELECT
                c.id_pallet_production,
                d.pallet_code,
                a.id_ultraviolet,
                a.id_plug_sample_detail,
                a.updated_at,
                b.label_sample AS label_sample,
                b.hasil_sampel AS sack_weight,
                CASE
                  WHEN a.status = 0 THEN 'Shipment'
                  ELSE 'Ready to Shipment'
                END AS track_status,
                '-' AS status_sack
              FROM
                shipment_details a
                LEFT JOIN plug_sample_details b ON b.id = a.id_plug_sample_detail
                LEFT JOIN racking_details c ON c.id = a.id_racking_detail
                LEFT JOIN pallet_productions d ON d.id = c.id_pallet_production
            ) a
WHERE a.track_status='" . $track . "'
          GROUP BY
            a.id_pallet_production,
            a.pallet_code,
            a.id_ultraviolet,
            a.id_plug_sample_detail,
            a.updated_at";
            $tracking_status = DB::select($query);

            return view('warehouse/tracking-pdf', compact('firstName', 'lastName', 'tracking_status', 'track'));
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

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
}
