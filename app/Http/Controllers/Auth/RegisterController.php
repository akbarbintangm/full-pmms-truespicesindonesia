<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Providers\RouteServiceProvider;
use Illuminate\Foundation\Auth\RegistersUsers;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;
use App\Models\User;

class RegisterController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Register Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles the registration of new users as well as their
    | validation and creation. By default this controller uses a trait to
    | provide this functionality without requiring any additional code.
    |
    */

    use RegistersUsers;

    /**
     * Where to redirect users after registration.
     *
     * @var string
     */
    protected $redirectTo = RouteServiceProvider::HOME;

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    /* public function __construct()
    {
        $this->middleware('guest');
    } */

    public function index()
    {
        return view('auth/register');
    }

    /**
     * Get a validator for an incoming registration request.
     *
     * @param  array  $data
     * @return \Illuminate\Contracts\Validation\Validator
     */
    protected function validator(array $data)
    {
        /* return Validator::make($data, [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]); */
    }

    /**
     * Create a new user instance after a valid registration.
     *
     * @param  array  $data
     * @return \App\Models\User
     */
    protected function create(array $data)
    {
        /* return User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
        ]); */
    }

    public function register(Request $request)
    {
        /* Validate */
        $validated = $request->validate([
            'name' => 'required|max:255',
            'email' => 'required|unique:users',
            'password' => 'required|min:3|max:255'
        ],[
            'name' => 'The Field is required',
            'email' => 'The Field is required',
            'password' => 'The Field is required'
        ]);

        /* Get Request & Get Variable */
        $validated['password'] = Hash::make($validated['password']);
        $role = 2;
        $status = 'Nonaktif';

        $userCheck = User::where('email',$request->email)->first();

        /* Check Email */
        if(!$userCheck) {
            // Insert to DB
            User::create($validated);

            /* Get Data From DB & String Replace */
            $data = [DB::table('users')->where('email',$request->email)->pluck('id')];
            $newData = str_replace(array('[','"',']'), '', $data[0]);

            /* String to lower & String Replace */
            $lowerString = strtolower($request->name);
            $newNameString = str_replace([' '], '_', $lowerString);

            /* Rename Files */
            $uploadedProfile = $newNameString.'.png';

            // Check Photo Profile Files
            if(file_exists(public_path('lib/images/profile/'.$request->email))) {
                /* Deleting Folder if Exists */
                Storage::delete('lib/images/profile/'.$request->email.'/'.$uploadedProfile);
                Storage::deleteDirectory('lib/images/profile/'.$request->email);
                /* Uploading Processes */
                Storage::makeDirectory('lib/images/profile/'.$request->email);
                Storage::copy('lib/images/profile/example.jpg', 'lib/images/profile/'.$request->email.'/'.$uploadedProfile);
            }
            else {
                /* Uploading Processes */
                Storage::makeDirectory('lib/images/profile/'.$request->email);
                Storage::copy('lib/images/profile/example.jpg', 'lib/images/profile/'.$request->email.'/'.$uploadedProfile);
            }

            /* Update Data to DB */
            DB::table('users')
            ->where('email',$request->email)
            ->update(array(
                'profile'=>$uploadedProfile,
                'role'=>$role,
                'status'=>$status,
                'created_by'=>$newData,
                'updated_by'=>$newData
            ));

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

            return redirect()->route('auth-login')->with('success', 'Register berhasil, silahkan login dengan akun yang telah diregistrasi.');
        }
        else {
            return redirect()->route('auth-register')->with('danger', 'Email sudah terdaftar, mohon login dengan akun email lama Anda.');
        }
    }
}
