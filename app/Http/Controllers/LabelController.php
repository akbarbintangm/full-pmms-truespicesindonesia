<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LabelController extends Controller
{
    public function index()
    {
        return view('label/label-print');
    }

    public function detail()
    {
        return view('label/detail-label-print');
    }

    public function print_label()
    {
        return view('label/print-label');
    }
}
