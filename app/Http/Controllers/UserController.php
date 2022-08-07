<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Http\Requests\StoreUserRequest;
use App\Http\Requests\UpdateUserRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Carbon;
use DataTables;
use Response;

class UserController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $dataUsers = DB::table('users')
                    ->join('users as users1','users1.id','users.created_by')
                    ->select(
                        'users.id',
                        'users.name',
                        'users.phone',
                        'users.email',
                        'users.role',
                        'users.status',
                        'users.staff_code',
                        'users.status_sdm',
                        'users.created_at',
                        'users1.name as created_by'
                    );
            return Datatables::of($dataUsers)
                    ->addIndexColumn()
                    ->addColumn('profil', function($row){
                        $dataUsers['name'] = $row->name;
                        $dataUsers['phone'] = $row->phone;
                        $dataUsers['email'] = $row->email;
                        return view('components.master.user.profile', $dataUsers);
                    })
                    ->addColumn('role', function($row){
                        $dataUsers['role'] = $row->role;
                        return view('components.master.user.role', $dataUsers);
                    })
                    ->addColumn('status', function($row){
                        $dataUsers['status'] = $row->status;
                        return view('components.master.user.status', $dataUsers);
                    })
                    ->addColumn('keterangan', function($row){
                        $dataUsers['created_by'] = $row->created_by;
                        $dataUsers['created_at'] = $row->created_at;
                        return view('components.master.user.date', $dataUsers);
                    })
                    ->addColumn('action', function($row){
                        $dataUsers['id'] = $row->id;
                        $dataUsers['name'] = $row->name;
                        $dataUsers['phone'] = $row->phone;
                        $dataUsers['email'] = $row->email;
                        $dataUsers['role'] = $row->role;
                        $dataUsers['status'] = $row->status;
                        $dataUsers['staff_code'] = $row->staff_code;
                        $dataUsers['status_sdm'] = $row->status_sdm;
                        return view('components.master.user.button-action', $dataUsers);
                    })
                    ->rawColumns(['profil','role','status','keterangan','action'])
                    ->escapeColumns([])
                    ->make();
        }
        $initialsName = Auth::user()->name;
        $name_array = explode(' ',trim($initialsName));
        $firstName = $name_array[0];
        $lastName = $name_array[count($name_array)-1];
        $countTotalUser = DB::table('users')->count();
        $lastID = DB::table('users')->latest()->first();
        $allUsers = DB::table('users')
                    ->join('users as users1','users1.id','users.created_by')
                    ->select('users.*','users1.name as created_by')
                    ->get();
        return view('master/user', compact(
            'countTotalUser',
            'lastID',
            'allUsers',
            'firstName',
            'lastName'
        ));
    }

    public function create(Request $request)
    {
        /* $validated = $request->validate([
            'name' => 'required|max:255',
            'email' => 'required|email|unique:users',
            'role' => 'required|max:255',
            'phone' => 'required|max:255',
        ], [
            'name' => 'The Field is required',
            'email' => 'The Field is required',
            'role' => 'The Field is required',
            'phone' => 'The Field is required',
        ]); */
        if($request->ajax()) {
            $password = Hash::make('truespices');
            $status = 'Nonaktif';
            $userCheck = DB::table('users')->where('email',$request['email_user'])->first();
            if (!$userCheck) {
                DB::table('users')
                    ->insert([
                        'name' => $request['name_user'],
                        'phone' => $request['phone_user'],
                        'staff_code' => null,
                        'status_sdm' => null,
                        'status' => $status,
                        'role' => $request['role_user'],
                        'email' => $request['email_user'],
                        'password' => $password,
                        'created_by' => Auth::user()->id,
                        'created_at' => Carbon::now(),
                        'updated_by' => Auth::user()->id,
                        'updated_at' => Carbon::now()
                    ]);
                /* $data = [DB::table('users')->where('email', $validated['email'])->pluck('id')];
                $newData = str_replace(array('[', '"', ']'), '', $data[0]);
                $lowerString = strtolower($validated['name']);
                $newNameString = str_replace([' '], '_', $lowerString);
                $uploadedProfile = $newNameString . '.png';
                if (file_exists(public_path('lib/images/profile/' . $validated['email']))) {
                    Storage::delete('lib/images/profile/' . $validated['email'] . '/' . $uploadedProfile);
                    Storage::deleteDirectory('lib/images/profile/' . $validated['email']);
                    Storage::makeDirectory('lib/images/profile/' . $validated['email']);
                    Storage::copy('lib/images/profile/example.jpg', 'lib/images/profile/' . $validated['email'] . '/' . $uploadedProfile);
                } else {
                    Storage::makeDirectory('lib/images/profile/' . $validated['email']);
                    Storage::copy('lib/images/profile/example.jpg', 'lib/images/profile/' . $validated['email'] . '/' . $uploadedProfile);
                } */
                /* DB::table('users')
                    ->where('email', $validated['email'])
                    ->update(array(
                        'profile' => $uploadedProfile,
                        'created_by' => $newData,
                        'created_at' => Carbon::now(),
                        'updated_by' => $newData,
                        'updated_at' => Carbon::now()
                    )); */
                /* DB::table('histories')
                ->insert([
                    'name_history'=>'Success Register Account',
                    'content_history'=>'Not Verified',
                    'created_by'=>$newData,
                    'created_at'=>Carbon::now(),
                    'updated_by'=>$newData,
                    'updated_at'=>Carbon::now()
                ]); */
                return json_encode(['code'=>1,'message'=>'Tambah User berhasil. <br> Email: '.$request['email_user']]);
            } else {
                return json_encode(['code'=>0,'message'=>'Email '.$request['email_user'].' sudah terdaftar, mohon isikan dengan akun email yang lain.']);
            }
        }
    }

    public function confirm($id)
    {
        DB::table('users')
            ->where('id', $id)
            ->update(array(
                'status' => 'Aktif',
                'created_by' => Auth::user()->id,
                'created_at' => Carbon::now(),
                'updated_by' => Auth::user()->id,
                'updated_at' => Carbon::now()
            ));
        return redirect()->route('user')->with('success', 'Data berhasil dikonfirmasi.');
    }

    public function unconfirm($id)
    {
        DB::table('users')
            ->where('id', $id)
            ->update(array(
                'status' => 'Nonaktif',
                'created_by' => Auth::user()->id,
                'created_at' => Carbon::now(),
                'updated_by' => Auth::user()->id,
                'updated_at' => Carbon::now()
            ));
        return redirect()->route('user')->with('success', 'Data berhasil dibatal konfirmasi.');
    }

    public function update($id, Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|max:255',
            'email' => 'required|email',
            'role' => 'required|max:255',
            'phone' => 'required|max:255',
        ], [
            'name' => 'The Field is required',
            'email' => 'The Field is required',
            'role' => 'The Field is required',
            'phone' => 'The Field is required',
        ]);
        $data = [DB::table('users')->where('id', $id)->pluck('id')];
        $newData = str_replace(array('[', '"', ']'), '', $data[0]);
        DB::table('users')
            ->where('id', $id)
            ->update(array(
                'name' => $validated['name'],
                'phone' => $validated['phone'],
                /* 'staff_code'=>null,
                'status_sdm'=>null,
                'status'=>$status, */
                'role' => $validated['role'],
                'email' => $validated['email'],
                /* 'password'=>$password, */
                'created_by' => Auth::user()->id,
                'created_at' => Carbon::now(),
                'updated_by' => Auth::user()->id,
                'updated_at' => Carbon::now()
            ));
        return redirect()->route('user')->with('success', 'Data User berhasil diedit.');
    }

    public function destroy($id)
    {
        /* DB::table('histories')
        ->insert([
            'name_history'=>$newOldEmailProfile.' Deleted Photo',
            'content_history'=>$newOldPhotoProfile,
            'created_by'=>Auth::user()->id,
            'created_at'=>Carbon::now(),
            'updated_by'=>Auth::user()->id,
            'updated_at'=>Carbon::now()
        ]); */
        /* DB::table('products')
        ->where('created_by',Auth::user()->id)
        ->update(array(
            'created_by' => Auth::user()->id,
            'updated_at' => Carbon::now(),
            'updated_by' => Auth::user()->id
        )); */
        /* DB::table('histories')
        ->insert([
            'name_history'=>'Admin has changed the Products Information',
            'content_history'=>'All product created by '.$newOldEmailProfile,
            'created_by'=>Auth::user()->id,
            'created_at'=>Carbon::now(),
            'updated_by'=>Auth::user()->id,
            'updated_at'=>Carbon::now()
        ]); */
        /* DB::table('histories')
        ->where('histories.created_by', Auth::user()->id)
        ->where('histories.updated_by', Auth::user()->id)
        ->delete(); */
        DB::table('users')
            ->where('users.id', $id)
            ->delete();
        /* DB::table('histories')
        ->insert([
            'name_history'=>$newOldEmailProfile.' Deleted Account',
            'content_history'=>'History and Files has been deleted.',
            'created_by'=>Auth::user()->id,
            'created_at'=>Carbon::now(),
            'updated_by'=>Auth::user()->id,
            'updated_at'=>Carbon::now()
        ]); */
        return back()->with(['success' => 'Data User berhasil dihapus.']);
    }

    public function view_profile()
    {
        $initialsName = Auth::user()->name;
        $name_array = explode(' ',trim($initialsName));
        $firstName = $name_array[0];
        $lastName = $name_array[count($name_array)-1];
        return view('master/profile', compact(
            'firstName',
            'lastName'
        ));
    }

    public function update_profile(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required',
            'phone' => 'required',
        ], [
            'name' => 'The Field is required',
            'phone' => 'The Field is required',
        ]);
        DB::table('users')
            ->where('id', Auth::user()->id)
            ->update(array(
                'name' => $validated['name'],
                'phone' => $validated['phone'],
                'updated_by' => Auth::user()->id,
                'updated_at' => Carbon::now()
            ));
        return back()->with('success', 'Data Anda berhasil diupdate.');
    }

    public function update_password_profile(Request $request)
    {
        if($request->ajax()) {
            /* $validated = $request->validate([
                'password_old' => 'required',
                'password_new' => 'required',
            ], [
                'password_old' => 'The Field is required',
                'password_new' => 'The Field is required',
            ]); */
            $password = User::where('id',Auth::user()->id)->pluck('password')->first();
            $output = '';
            $data_return = '';
            if(Hash::check($request['password_old'], $password)) {
                $output .= '
                    <div class="alert alert-dismissible fade show alert-success alert-block shadow-sm" data-fade=”5000″ data-alerts=”alerts” data-dismiss="alert" role="alert">
                        <strong>Berhasil!</strong> Password berhasil diganti, mohon tunggu beberapa detik.
                        <button type="button" class="close" data-dismiss="alert"></button>
                    </div>
                ';
                $request['password_new'] = Hash::make($request['password_new']);
                DB::table('users')
                    ->where('id', Auth::user()->id)
                    ->update(array(
                        'password' => $request['password_new'],
                        'updated_by' => Auth::user()->id,
                        'updated_at' => Carbon::now()
                    ));
                $data_return .= 'CONNECTION OK';
                $data = array(
                    'alert_data'  => $output,
                    'return_data' => $data_return
                );
                return json_encode($data);
            }
            else {
                $output .= '
                    <div class="alert alert-dismissible fade show alert-danger alert-block shadow-sm" data-fade=”5000″ data-alerts=”alerts” data-dismiss="alert" role="alert">
                        <strong>Error!</strong> Maaf Password lama Anda salah! Mohon Ulangi!
                        <button type="button" class="close" data-dismiss="alert"></button>
                    </div>
                ';
                $data = array(
                    'alert_data'  => $output
                );
                return json_encode($data);
            }
        }
    }

    public function account_activity()
    {
        $initialsName = Auth::user()->name;
        $name_array = explode(' ',trim($initialsName));
        $firstName = $name_array[0];
        $lastName = $name_array[count($name_array)-1];
        return view('master/account-activity', compact(
            'firstName',
            'lastName'
        ));
    }
}
