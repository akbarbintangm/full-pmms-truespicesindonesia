<?php

namespace App\Http\Controllers;

use App\Models\BahanBaku;
use App\Http\Requests\StoreUserRequest;
use App\Http\Requests\UpdateUserRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Carbon;
use Intervention\Image\ImageManager;

class BahanBakuController extends Controller
{
    public function index()
    {
        $countTotalBahanBaku = DB::table('bahan_bakus')->count();
        $lastID = DB::table('bahan_bakus')->orderBy('id','DESC')->first();
        $allBahanBaku = DB::table('bahan_bakus')->get();
        return view('master/bahan-baku', compact(
            'countTotalBahanBaku',
            'lastID',
            'allBahanBaku'
        ));
    }

    public function add()
    {
        $lastID = DB::table('bahan_bakus')->orderBy('id','DESC')->first();
        return view('master.bahan-baku.create')->with([
            'lastID' => $lastID
        ]);
    }

    public function create(Request $request)
    {
        /* Validate */
        $validated = $request->validate([
            'nama_bahan_baku' => 'required|max:255',
            'kode_bahan_baku' => 'required|max:255',
            /* 'no_kode_bahan_baku' => 'required|max:255', */
        ],[
            'nama_bahan_baku' => 'The Field is required',
            'kode_bahan_baku' => 'The Field is required',
            /* 'no_kode_bahan_baku' => 'The Field is required', */
        ]);

        // Insert to DB
        DB::table('bahan_bakus')
        ->insert([
            'nama_bahan_baku'=>$validated['nama_bahan_baku'],
            'kode_bahan_baku'=>$validated['kode_bahan_baku'],
            'no_kode_bahan_baku'=>/* $validated['no_kode_bahan_baku'] */ '',
            'created_by'=>Auth::user()->id,
            'created_at'=>Carbon::now(),
            'updated_by'=>Auth::user()->id,
            'updated_at'=>Carbon::now()
        ]);


        /* Insert to History */
        /* DB::table('histories')
        ->insert([
            'name_history'=>'Success Register Account',
            'content_history'=>'Not Verified',
            'created_by'=>$newData,
            'created_at'=>Carbon::now(),
            'updated_by'=>$newData,
            'updated_at'=>Carbon::now()
        ]); */

        return redirect()->route('bahan-baku')->with('success', 'Tambah Bahan Baku berhasil.');
    }

    /* public function confirm($id)
    {
        // Update to DB
        DB::table('bahan_bakus')
        ->where('id',$id)
        ->update(array(
            'status'=>'Aktif',
            'created_by'=>Auth::supplier()->id,
            'created_at'=>Carbon::now(),
            'updated_by'=>Auth::supplier()->id,
            'updated_at'=>Carbon::now()
        ));
        return redirect()->route('bahan-baku')->with('success', 'Data berhasil dikonfirmasi.');
    }

    public function unconfirm($id)
    {
        // Update to DB
        DB::table('bahan_bakus')
        ->where('id',$id)
        ->update(array(
            'status'=>'Nonaktif',
            'created_by'=>Auth::supplier()->id,
            'created_at'=>Carbon::now(),
            'updated_by'=>Auth::supplier()->id,
            'updated_at'=>Carbon::now()
        ));
        return redirect()->route('bahan-baku')->with('success', 'Data berhasil dibatal konfirmasi.');
    } */

    public function edit($id)
    {
        $data = DB::table('bahan_bakus')->where('id',$id)->first();
        return view('master.bahan-baku.edit')->with([
            'data' => $data
        ]);
    }

    public function update($id, Request $request)
    {
        /* Validate */
        $validated = $request->validate([
            'nama_bahan_baku' => 'required|max:255',
            'kode_bahan_baku' => 'required|max:255',
            /* 'no_kode_bahan_baku' => 'required|max:255', */
        ],[
            'nama_bahan_baku' => 'The Field is required',
            'kode_bahan_baku' => 'The Field is required',
            /* 'no_kode_bahan_baku' => 'The Field is required', */
        ]);

        // Update to DB
        DB::table('bahan_bakus')
        ->where('id',$id)
        ->update(array(
            'nama_bahan_baku'=>$validated['nama_bahan_baku'],
            'kode_bahan_baku'=>$validated['kode_bahan_baku'],
            'no_kode_bahan_baku'=>/* $validated['no_kode_bahan_baku'] */'',
            'created_by'=>Auth::user()->id,
            'created_at'=>Carbon::now(),
            'updated_by'=>Auth::user()->id,
            'updated_at'=>Carbon::now()
        ));
        return redirect()->route('bahan-baku')->with('success', 'Data Bahan Baku berhasil diedit.');
    }

    public function destroy($id)
    {
        /* Insert to History */
        /* DB::table('histories')
        ->insert([
            'name_history'=>'Admin has changed the Products Information',
            'content_history'=>'All product created by '.$newOldEmailProfile,
            'created_by'=>Auth::supplier()->id,
            'created_at'=>Carbon::now(),
            'updated_by'=>Auth::supplier()->id,
            'updated_at'=>Carbon::now()
        ]); */

        /* Delete Row from DB */
        /* DB::table('histories')
        ->where('histories.created_by', Auth::supplier()->id)
        ->where('histories.updated_by', Auth::supplier()->id)
        ->delete(); */

        /* Delete Row from DB */
        DB::table('bahan_bakus')
        ->where('bahan_bakus.id', $id)
        ->delete();

        /* Insert to History */
        /* DB::table('histories')
        ->insert([
            'name_history'=>$newOldEmailProfile.' Deleted Account',
            'content_history'=>'History and Files has been deleted.',
            'created_by'=>Auth::supplier()->id,
            'created_at'=>Carbon::now(),
            'updated_by'=>Auth::supplier()->id,
            'updated_at'=>Carbon::now()
        ]); */

        return back()->with(['success' => 'Data Bahan Baku berhasil dihapus.']);
    }
}
