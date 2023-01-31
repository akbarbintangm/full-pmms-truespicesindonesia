<?php

namespace App\Http\Controllers;

use App\Models\ShipmentDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ShipmentDetailController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $initialsName = Auth::user()->name;
        $name_array = explode(' ', trim($initialsName));
        $firstName = $name_array[0];
        $lastName = $name_array[count($name_array) - 1];
        return view('warehouse/detail-shipment', compact('firstName', 'lastName'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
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
     * @param  \App\Models\ShipmentDetail  $shipmentDetail
     * @return \Illuminate\Http\Response
     */
    public function show(ShipmentDetail $shipmentDetail)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\ShipmentDetail  $shipmentDetail
     * @return \Illuminate\Http\Response
     */
    public function edit(ShipmentDetail $shipmentDetail)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\ShipmentDetail  $shipmentDetail
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, ShipmentDetail $shipmentDetail)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\ShipmentDetail  $shipmentDetail
     * @return \Illuminate\Http\Response
     */
    public function destroy(ShipmentDetail $shipmentDetail)
    {
        //
    }
}
