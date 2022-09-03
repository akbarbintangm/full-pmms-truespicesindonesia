<?php

namespace App\Http\Controllers;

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

class ReprocessController extends Controller
{
    /* NOTES */
    /*
        A. For Status Sorting for Sorting, Cutting, Reprocess, and Ultraviolets:
            0 are Rejected
            1 are Finished Good
        B. For Status in Cutting
            0 in Sorting
            1 in Cutting
            2 in Reprocess
            3 in Ultraviolets
    */
    public function index()
    {
        $initialsName = Auth::user()->name;
        $name_array = explode(' ', trim($initialsName));
        $firstName = $name_array[0];
        $lastName = $name_array[count($name_array) - 1];
        return view('produksi/share-line/reproses', compact(
            'firstName',
            'lastName'
        ));
    }

    public function create()
    {
        //
    }

    public function store(Request $request)
    {
        //
    }

    public function show(Reprocess $reprocess)
    {
        //
    }

    public function edit(Reprocess $reprocess)
    {
        //
    }

    public function update(Request $request, Reprocess $reprocess)
    {
        //
    }

    public function destroy(Reprocess $reprocess)
    {
        //
    }
}
