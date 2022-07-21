<?php

namespace App\Http\Controllers;

use App\Models\MenuAccess;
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

class MenuAccessController extends Controller
{
    public function index()
    {
        $initialsName = Auth::user()->name;
        $name_array = explode(' ',trim($initialsName));
        $firstName = $name_array[0];
        $lastName = $name_array[count($name_array)-1];

        $countTotalUser = DB::table('menu_accesses')->count();
        $allMenuAccess = DB::table('menu_accesses')
                    ->join('users as users1','users1.id','menu_accesses.created_by')
                    ->select('menu_accesses.*','users1.name as created_by')
                    ->get();
        return view('master/menu-access', compact(
            'firstName',
            'lastName',
            'countTotalUser',
            'allMenuAccess'
        ));
    }

    public function create(Request $request)
    {
        /* Array to String */
        $list_menu = $request->input('list_menu');
        $list_menu = implode(',', $list_menu);

        /* Validate */
        $validated = $request->validate([
            'role' => 'required|max:255',
            'list_menu' => 'required',
            /* 'status' => 'required|max:255', */
        ],[
            'role' => 'The Field is required',
            'list_menu' => 'The Field is required',
            /* 'status' => 'The Field is required', */
        ]);

        // Insert to DB
        DB::table('menu_accesses')
        ->insert([
            'role'=>$validated['role'],
            'list_menu'=>$list_menu,
            'status'=>/* $validated['status'] */ 'Aktif',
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

        return redirect()->route('menu-access')->with('success', 'Tambah Menu Akses berhasil.');
    }

    /* public function confirm($id)
    {
        // Update to DB
        DB::table('menu_accesses')
        ->where('id',$id)
        ->update(array(
            'status'=>'Aktif',
            'created_by'=>Auth::user()->id,
            'created_at'=>Carbon::now(),
            'updated_by'=>Auth::user()->id,
            'updated_at'=>Carbon::now()
        ));
        return redirect()->route('user')->with('success', 'Data Role berhasil dikonfirmasi.');
    }

    public function unconfirm($id)
    {
        // Update to DB
        DB::table('menu_accesses')
        ->where('id',$id)
        ->update(array(
            'status'=>'Nonaktif',
            'created_by'=>Auth::user()->id,
            'created_at'=>Carbon::now(),
            'updated_by'=>Auth::user()->id,
            'updated_at'=>Carbon::now()
        ));
        return redirect()->route('user')->with('success', 'Data Role berhasil dibatal konfirmasi.');
    } */

    public function edit($id)
    {
        $data = DB::table('menu_accesses')->where('id',$id)->first();
        return view('master.menu-access.edit')->with([
            'data' => $data
        ]);
    }

    public function update($id, Request $request)
    {
        /* Validate */
        $validated = $request->validate([
            'role' => 'required|max:255',
            'list_menu' => 'required|max:255',
            /* 'status' => 'required|max:255', */
        ],[
            'role' => 'The Field is required',
            'list_menu' => 'The Field is required',
            /* 'status' => 'The Field is required', */
        ]);

        // Update to DB
        DB::table('menu_accesses')
        ->where('id',$id)
        ->update(array(
            'role'=>$validated['role'],
            'list_menu'=>$validated['list_menu'],
            'status'=>/* $validated['status'] */ 'Aktif',
            'created_by'=>Auth::user()->id,
            'created_at'=>Carbon::now(),
            'updated_by'=>Auth::user()->id,
            'updated_at'=>Carbon::now()
        ));
        return redirect()->route('menu-access')->with('success', 'Data Role berhasil diedit.');
    }

    public function destroy($id)
    {

        /* Update Row from DB */
        /* DB::table('products')
        ->where('created_by',Auth::user()->id)
        ->update(array(
            'created_by' => Auth::user()->id,
            'updated_at' => Carbon::now(),
            'updated_by' => Auth::user()->id
        )); */

        /* Insert to History */
        /* DB::table('histories')
        ->insert([
            'name_history'=>'Admin has changed the Products Information',
            'content_history'=>'All product created by '.$newOldEmailProfile,
            'created_by'=>Auth::user()->id,
            'created_at'=>Carbon::now(),
            'updated_by'=>Auth::user()->id,
            'updated_at'=>Carbon::now()
        ]); */

        /* Delete Row from DB */
        /* DB::table('histories')
        ->where('histories.created_by', Auth::user()->id)
        ->where('histories.updated_by', Auth::user()->id)
        ->delete(); */

        /* Delete Row from DB */
        DB::table('menu_accesses')
        ->where('menu_accesses.id', $id)
        ->delete();

        /* Insert to History */
        /* DB::table('histories')
        ->insert([
            'name_history'=>$newOldEmailProfile.' Deleted Account',
            'content_history'=>'History and Files has been deleted.',
            'created_by'=>Auth::user()->id,
            'created_at'=>Carbon::now(),
            'updated_by'=>Auth::user()->id,
            'updated_at'=>Carbon::now()
        ]); */

        return back()->with(['success' => 'Data Menu Akses dan Role berhasil dihapus.']);
    }
}
