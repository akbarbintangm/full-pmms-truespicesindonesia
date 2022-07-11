<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MenuAccessController extends Controller
{
    public function index()
    {
        return view('master/menu-access');
    }
}
