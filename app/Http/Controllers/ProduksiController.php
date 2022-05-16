<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProduksiController extends Controller
{
    public function index()
    {
        return view('home');
    }

    public function day_production()
    {
        return view('produksi/harian-produksi');
    }

    public function wip_production()
    {
        return view('produksi/wip-produksi');
    }

    public function report_production()
    {
        return view('produksi/report-harian-produksi');
    }

    public function report_detail_production()
    {
        return view('produksi/report-detail-produksi');
    }
    public function detail_line()
    {
        return view('produksi/detail-line');
    }

    public function detail_production()
    {
        return view('produksi/detail-produksi');
    }
    public function trf_production()
    {
        return view('produksi/transfer-produksi');
    }
    public function detail_trf_production()
    {
        return view('produksi/detail-transfer-produksi');
    }
    public function next_step2()
    {
        return view('produksi/step-2');
    }
    public function proses_kemas()
    {
        return view('produksi/proses-kemas');
    }
    public function mesin_cracking()
    {
        return view('produksi/mesin-cracking');
    }
    

}
