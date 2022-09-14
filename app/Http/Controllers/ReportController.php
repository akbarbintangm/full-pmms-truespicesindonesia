<?php

namespace App\Http\Controllers;

use App\Exports\IncomingReportsGlobal;
use App\Exports\IncomingReportsSummary;

use Illuminate\Http\Request;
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
use \Kbs1\Abbreviations\HasAbbreviation;
use Maatwebsite\Excel\Facades\Excel;

class ReportController extends Controller
{
    public function incoming_global()
    {
        return Excel::download(new IncomingReportsGlobal, 'incoming_reports_global.xlsx');
    }

    public function incoming_summary()
    {
        return Excel::download(new IncomingReportsSummary, 'incoming_reports_summary.xlsx');
    }
}
