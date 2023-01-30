<?php

namespace App\Http\Controllers;

use App\Models\AuthorityProductDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthorityProductDetailController extends Controller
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
        return view('warehouse/detail-authority-product', compact('firstName', 'lastName'));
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
     * @param  \App\Models\AuthorityProductDetail  $authorityProductDetail
     * @return \Illuminate\Http\Response
     */
    public function show(AuthorityProductDetail $authorityProductDetail)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\AuthorityProductDetail  $authorityProductDetail
     * @return \Illuminate\Http\Response
     */
    public function edit(AuthorityProductDetail $authorityProductDetail)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\AuthorityProductDetail  $authorityProductDetail
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, AuthorityProductDetail $authorityProductDetail)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\AuthorityProductDetail  $authorityProductDetail
     * @return \Illuminate\Http\Response
     */
    public function destroy(AuthorityProductDetail $authorityProductDetail)
    {
        //
    }
}
