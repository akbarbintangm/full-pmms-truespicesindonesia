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
use Intervention\Image\ImageManager;

class UserController extends Controller
{
    public function index()
    {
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
        /* Validate */
        $validated = $request->validate([
            'name' => 'required|max:255',
            'email' => 'required|email|unique:users',
            'role' => 'required|max:255',
            'phone' => 'required|max:255',
        ], [
            'name' => 'The Field is required',
            'email' => 'The Field is required',
            'role' => 'The Field is required',
            'phone' => 'The Field is required',
        ]);

        /* Get Request & Get Variable */
        $password = Hash::make('truespices');
        $status = 'Nonaktif';

        $userCheck = User::where('email', $validated['email'])->first();

        /* Check Email */
        if (!$userCheck) {
            // Insert to DB
            DB::table('users')
                ->insert([
                    'name' => $validated['name'],
                    'phone' => $validated['phone'],
                    'staff_code' => null,
                    'status_sdm' => null,
                    'status' => $status,
                    'role' => $validated['role'],
                    'email' => $validated['email'],
                    'password' => $password,
                    'created_by' => Auth::user()->id,
                    'created_at' => Carbon::now(),
                    'updated_by' => Auth::user()->id,
                    'updated_at' => Carbon::now()
                ]);

            /* Get Data From DB & String Replace */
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

            /* Update Data to DB */
            /* DB::table('users')
                ->where('email', $validated['email'])
                ->update(array(
                    'profile' => $uploadedProfile,
                    'created_by' => $newData,
                    'created_at' => Carbon::now(),
                    'updated_by' => $newData,
                    'updated_at' => Carbon::now()
                )); */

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

            return redirect()->route('user')->with('success', 'Tambah User berhasil.');
        } else {
            return redirect()->route('user')->with('danger', 'Email user sudah terdaftar, mohon isikan dengan akun email yang lain.');
        }
    }

    public function confirm($id)
    {
        // Update to DB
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
        // Update to DB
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
        /* Validate */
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

        /* Get Data From DB & String Replace */
        $data = [DB::table('users')->where('id', $id)->pluck('id')];
        $newData = str_replace(array('[', '"', ']'), '', $data[0]);

        // Update to DB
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
        /* Get Data From DB & String Replace */
        /* $oldEmailProfile = [DB::table('users')->where('id', $id)->pluck('email')];
        $newOldEmailProfile = str_replace(array('[', '"', ']'), '', $oldEmailProfile[0]);
        $oldPhotoProfile = [DB::table('users')->where('id', $id)->pluck('profile')];
        $newOldPhotoProfile = str_replace(array('[', '"', ']'), '', $oldPhotoProfile[0]); */

        /* Delete Files from Storage */
        /* Storage::delete('lib/images/profile/' . $newOldEmailProfile . '/' . $newOldPhotoProfile);
        Storage::deleteDirectory('lib/images/profile/' . $newOldEmailProfile); */

        /* Insert to History */
        /* DB::table('histories')
        ->insert([
            'name_history'=>$newOldEmailProfile.' Deleted Photo',
            'content_history'=>$newOldPhotoProfile,
            'created_by'=>Auth::user()->id,
            'created_at'=>Carbon::now(),
            'updated_by'=>Auth::user()->id,
            'updated_at'=>Carbon::now()
        ]); */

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
        DB::table('users')
            ->where('users.id', $id)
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
        /* Validate */
        $validated = $request->validate([
            'name' => 'required',
            'phone' => 'required',
        ], [
            'name' => 'The Field is required',
            'phone' => 'The Field is required',
        ]);
        // Update to DB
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
