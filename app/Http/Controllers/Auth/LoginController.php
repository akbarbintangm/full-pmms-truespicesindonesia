<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Providers\RouteServiceProvider;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Carbon;
use App\Models\User;

class LoginController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Login Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles authenticating users for the application and
    | redirecting them to your home screen. The controller uses a trait
    | to conveniently provide its functionality to your applications.
    |
    */

    // use AuthenticatesUsers;

    /**
     * Where to redirect users after login.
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
        $this->middleware('guest')->except('logout');
    } */

    public function index()
    {
        return view('auth/login');
    }

    public function login(Request $request)
    {
        /* Get User Remember or Not */
        $remember = $request->has('remember') ? true : false;
        $credentials = $request->validate([
            'email' => 'required',
            'password' => 'required'
        ]);

        /* Get Data From DB*/
        $active = User::where('email',$credentials['email'])->pluck('status')->first();
        $email = User::where('email',$credentials['email'])->pluck('email')->first();
        $password = User::where('email',$credentials['email'])->pluck('password')->first();
        $passwordCheck = Hash::check($password, $request->password);
        /* if($email != $credentials['email']) {
            return redirect()->route('auth-login')->with('danger', 'Your Email is wrong.');
        }
        else {
            if($passwordCheck) { */
                if(($active == "Nonaktif") || ($active == "nonaktif") || ($active == "Tidak Aktif") || ($active == "tidak aktif")) {
                    return redirect()->route('auth-login')->with('info', 'Akun Anda masih belum aktif, mohon hubungi Admin segera.');
                }
                else {
                    /* If Remember */
                    if(Auth::attempt(['email' => $request->input('email'), 'password' => $request->input('password')], $remember)) {
                        $request->session()->regenerate();
                        /* DB::table('histories')
                        ->insert([
                            'name_history'=>'Success Login',
                            'content_history'=>'With Remember Token',
                            'created_by'=>Auth::user()->id,
                            'created_at'=>Carbon::now(),
                            'updated_by'=>Auth::user()->id,
                            'updated_at'=>Carbon::now()
                        ]); */
                        return redirect()->route('home')->with('success', 'Selamat Datang! '.Auth::user()->name);
                    }
                    else if(Auth::attempt($credentials)) {
                        /* If User didn't Click Remember */
                        $request->session()->regenerate();
                        /* DB::table('histories')
                        ->insert([
                            'name_history'=>'Success Login',
                            'content_history'=>'Without Remember Token',
                            'created_by'=>Auth::user()->id,
                            'created_at'=>Carbon::now(),
                            'updated_by'=>Auth::user()->id,
                            'updated_at'=>Carbon::now()
                        ]); */
                        return redirect()->route('home')->with('success', 'Selamat Datang! '.Auth::user()->name);
                    }
                    else {
                        return redirect()->route('auth-login')->with('danger', 'Maaf, mungkin Email atau Password Anda salah, mohon ulangi sekali lagi.');
                    }
                }
            /* }
            else {
                return redirect()->route('auth-login')->with('danger', 'Your Password is wrong.');
            }
        } */
    }

    public function logout(Request $request)
    {
        /* DB::table('histories')
        ->insert([
            'name_history'=>'Success Logout',
            'content_history'=>'',
            'created_by'=>Auth::user()->id,
            'created_at'=>Carbon::now(),
            'updated_by'=>Auth::user()->id,
            'updated_at'=>Carbon::now()
        ]); */
        if($request->ajax()) {
            Auth::Logout();
            return redirect()->route('auth-login')->with('success', 'Mohon Login dengan password baru Anda.');
        }
        else {
            Auth::Logout();
            return redirect()->route('auth-login')->with('success', 'Terima kasih telah menggunakan aplikasi ini!');
        }
    }

    public function password_reset_logout(Request $request)
    {
        /* DB::table('histories')
        ->insert([
            'name_history'=>'Success Logout',
            'content_history'=>'',
            'created_by'=>Auth::user()->id,
            'created_at'=>Carbon::now(),
            'updated_by'=>Auth::user()->id,
            'updated_at'=>Carbon::now()
        ]); */
        Auth::Logout();
        return redirect()->route('auth-login')->with('success', 'Mohon Login dengan password baru Anda.');
    }
}
