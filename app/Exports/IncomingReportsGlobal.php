<?php

namespace App\Exports;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\WithDrawings;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing;

class IncomingReportsGlobal implements FromView
{
    public function view(): View
    {
        return view('report.incoming-report-global');
    }
}
