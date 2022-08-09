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
use Illuminate\Support\Str;
use Illuminate\Support\Arr;
use Illuminate\Support\Collection;
use DataTables;
use Response;
use \Kbs1\Abbreviations\HasAbbreviation;

class MenuAccessController extends Controller
{
    public function index()
    {
        $initialsName = Auth::user()->name;
        $name_array = explode(' ',trim($initialsName));
        $firstName = $name_array[0];
        $lastName = $name_array[count($name_array)-1];
        $countTotalMenuAccess = DB::table('menu_accesses')->where('status','Aktif')->count();
        $allMenuAccess = DB::table('menu_accesses')
                    ->join('users as users1','users1.id','menu_accesses.created_by')
                    ->select('menu_accesses.*','users1.name as created_by')
                    ->get();
        return view('master/menu-access', compact(
            'firstName',
            'lastName',
            'countTotalMenuAccess',
            'allMenuAccess'
        ));
    }

    public function get_count_menu_access(Request $request) {
        if ($request->ajax()) {
            $countTotalMenuAccess = DB::table('menu_accesses')->where('status','Aktif')->count();
            if ($countTotalMenuAccess) {
                return json_encode(['code'=>1,'count'=>$countTotalMenuAccess]);
            } else {
                return json_encode(['code'=>0,'count'=>'0']);
            }
        }
    }

    public function get_all_menu_access(Request $request) {
        if ($request->ajax()) {
            $dataMenuAccess = DB::table('menu_accesses')
                    ->join('users as users1','users1.id','menu_accesses.created_by')
                    ->select('menu_accesses.*','users1.name as created_by')
                    ->select(
                        'menu_accesses.id',
                        'menu_accesses.role',
                        'menu_accesses.kode_role',
                        'menu_accesses.list_menu',
                        'menu_accesses.status',
                        'menu_accesses.created_at',
                        'users1.name as created_by'
                    )
                    ->where('menu_accesses.status','Aktif')
                    ;
            return Datatables::of($dataMenuAccess)
                    ->addIndexColumn()
                    ->addColumn('role', function($row){
                        $dataMenuAccess['role'] = $row->role;
                        return view('components.master.menu-access.role', $dataMenuAccess);
                    })
                    ->addColumn('kode_role', function($row){
                        $dataMenuAccess['kode_role'] = $row->kode_role;
                        return view('components.master.menu-access.kode-role', $dataMenuAccess);
                    })
                    ->addColumn('list_menu', function($row){
                        $dataMenuAccess['list_menu'] = $row->list_menu;
                        return view('components.master.menu-access.list-menu', $dataMenuAccess);
                    })
                    ->addColumn('keterangan', function($row){
                        $dataMenuAccess['created_by'] = $row->created_by;
                        $dataMenuAccess['created_at'] = $row->created_at;
                        return view('components.master.menu-access.date', $dataMenuAccess);
                    })
                    ->addColumn('action', function($row){
                        $dataMenuAccess['id'] = $row->id;
                        $dataMenuAccess['role'] = $row->role;
                        $dataMenuAccess['kode_role'] = $row->kode_role;
                        $dataMenuAccess['list_menu'] = $row->list_menu;
                        $dataMenuAccess['status'] = $row->status;
                        return view('components.master.menu-access.button-action', $dataMenuAccess);
                    })
                    ->rawColumns(['role','kode_role','list_menu','keterangan','action'])
                    ->escapeColumns([])
                    ->make();
        }
    }

    public function create(Request $request)
    {
        if ($request->ajax()) {
            $list_menu = $request->input('list_menu');
            $list_menu = implode(',', $list_menu);
            $kode_role = abbreviate($request->input('role'));
            /* $validated = $request->validate([
                'role' => 'required|max:255',
                'list_menu' => 'required',
            ],[
                'role' => 'The Field is required',
                'list_menu' => 'The Field is required',
            ]); */
            $addMenuAccess = DB::table('menu_accesses')
            ->insert([
                'role'=>$request['role'],
                'kode_role'=>$kode_role,
                'list_menu'=>$list_menu,
                'status'=>/* $request['status'] */ 'Aktif',
                'created_by'=>Auth::user()->id,
                'created_at'=>Carbon::now(),
                'updated_by'=>Auth::user()->id,
                'updated_at'=>Carbon::now()
            ]);
            DB::table('histories')
                ->insert([
                    'name_history'=>'Add Menu Access',
                    'content_history'=>'Tambah Menu Akses - '.$request['role'],
                    'alert_history'=>'success',
                    'action_history'=>'plus',
                    'created_by'=>Auth::user()->id,
                    'created_at'=>Carbon::now(),
                    'updated_by'=>Auth::user()->id,
                    'updated_at'=>Carbon::now()
                ]);
            if ($addMenuAccess) {
                return json_encode(['code'=>1,'message'=>'Tambah Menu Akses berhasil. <br> Nama: '.$request['role']]);
            } else {
                return json_encode(['code'=>0,'message'=>'Nama Menu Akses '.$request['role'].' gagal ditambahkan, mohon isikan dengan sekali lagi.']);
            }
        }
    }

    public function update(Request $request, $id)
    {
        if ($request->ajax()) {
            $kode_role = abbreviate($request['role']);
            /* $validated = $request->validate([
                'role' => 'required|max:255',
                'list_menu' => 'required|max:255',
            ],[
                'role' => 'The Field is required',
                'list_menu' => 'The Field is required',
            ]); */
            if($request['list_menu'] == null) {
                $editMenuAccess = DB::table('menu_accesses')
                ->where('id',$id)
                ->orWhere('id',$request['id'])
                ->update(array(
                    'role'=>$request['role'],
                    'kode_role'=>$kode_role,
                    'updated_by'=>Auth::user()->id,
                    'updated_at'=>Carbon::now()
                ));
            } else {
                $list_menu = $request['list_menu'];
                $list_menu = implode(',', $list_menu);
                $editMenuAccess = DB::table('menu_accesses')
                ->where('id',$id)
                ->orWhere('id',$request['id'])
                ->update(array(
                    'role'=>$request['role'],
                    'kode_role'=>$kode_role,
                    'list_menu'=>$list_menu,
                    'updated_by'=>Auth::user()->id,
                    'updated_at'=>Carbon::now()
                ));
            }
            DB::table('histories')
            ->insert([
                'name_history'=>'Edit Menu Access',
                'content_history'=>'Edit Menu Access - '.$request['role'],
                'alert_history'=>'success',
                'action_history'=>'plus',
                'created_by'=>Auth::user()->id,
                'created_at'=>Carbon::now(),
                'updated_by'=>Auth::user()->id,
                'updated_at'=>Carbon::now()
            ]);
            if($editMenuAccess) {
                return json_encode(['code'=>1,'message'=>'Edit Menu Access berhasil. <br> Nama Role: '.$request['role']]);
            } else {
                return json_encode(['code'=>0,'message'=>'Nama Menu Access '.$request['role'].' gagal diedit, mohon isikan dengan sekali lagi.']);
            }
        }
    }

    public function destroy(Request $request, $id)
    {
        if ($request->ajax()) {
            $pluckId = DB::table('menu_accesses')->where('id',$id)->pluck('role');
            $newDataId = str_replace(array('[','"',']'), '', $pluckId[0]);
            DB::table('histories')
            ->insert([
                'name_history'=>'Deactivate Menu Access',
                'content_history'=>'Nonaktif Menu Access - '.$newDataId,
                'alert_history'=>'danger',
                'action_history'=>'trash',
                'created_by'=>Auth::user()->id,
                'created_at'=>Carbon::now(),
                'updated_by'=>Auth::user()->id,
                'updated_at'=>Carbon::now()
            ]);
            /* DB::table('menu_accesses')
            ->where('id', $id)
            ->orWhere('id', $request['id'])
            ->delete(); */
            $editMenuAccess = DB::table('menu_accesses')
            ->where('id', $id)
            ->orWhere('id', $request['id'])
            ->update(array(
                'status' => 'Nonaktif',
                'updated_by' => Auth::user()->id,
                'updated_at' => Carbon::now()
            ));
            if($editMenuAccess) {
                return json_encode(['code'=>1,'message'=>'Hapus menu akses berhasil.']);
            } else {
                return json_encode(['code'=>0,'message'=>'Data menu akses gagal dihapus.']);
            }
        }
    }
}
