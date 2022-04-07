<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class BahanBakuControler extends Controller
{
    public function index()
    {
        return view('bahan-baku/bahan-baku');
    }
}
