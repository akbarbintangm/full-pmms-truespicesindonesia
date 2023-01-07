<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;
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

class PlugSampleDetailController extends Controller
{
    public function index(Request $request, $id)
    {
        $initialsName = Auth::user()->name;
        $name_array = explode(' ', trim($initialsName));
        $firstName = $name_array[0];
        $lastName = $name_array[count($name_array) - 1];
        $countDataDetailSample = DB::table('plug_sample_details')
            ->select('plug_sample_details.*')
            ->where('plug_sample_details.id_plug_sample',$id)
            ->count();
        $dataSample = DB::table('plug_samples')
            ->join('users as users1', 'users1.id', 'plug_samples.created_by')
            ->join('shifts', 'shifts.id', 'plug_samples.shift')
            ->select(
                'plug_samples.id',
                'plug_samples.date_sample',
                'plug_samples.status',
                'shifts.shift',
                'plug_samples.created_at',
                'users1.name as created_by')
            ->where('plug_samples.id', $id)
            ->first();
        $dataDetailSample = DB::table('plug_sample_details')
            ->join('plug_samples', 'plug_samples.id', 'plug_sample_details.id_plug_sample')
            ->select('*')
            ->where('id_plug_sample', $id)
            ->get();
        return view('warehouse/detail-plug-sample', compact(
            'firstName',
            'lastName',
            'countDataDetailSample',
            'dataSample',
            'dataDetailSample',
        ));
    }
}
