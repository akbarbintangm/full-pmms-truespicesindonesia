<?php

namespace App\Http\Controllers;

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
use Kbs1\Abbreviations\HasAbbreviation;

/* DON'T DELETE FOR FUTURE */
/* $validated = $request->validate([
    'password_old'=>'required',
    'password_new'=>'required',
], [
    'password_old'=>'The Field is required',
    'password_new'=>'The Field is required',
]); */

class UserController extends Controller
{
    public function role()
    {
        if (Auth::user()->role == 'SA' || Auth::user()->role == 'FIN' || Auth::user()->role == 'MO' || Auth::user()->role == 'HRD' || Auth::user()->role == 'AUD') {
            return 'grant';
        } elseif (Auth::user()->role == 'KW' || Auth::user()->role == 'AWH' || Auth::user()->role == 'KQC' || Auth::user()->role == 'QC' || Auth::user()->role == 'KP' || Auth::user()->role == 'SP' || Auth::user()->role == 'AP') {
            return 'redirect';
        } elseif (Auth::user()->role == 'KB' || Auth::user()->role == '' || Auth::user()->role == ' ' || Auth::user()->role == null) {
            return 'logout';
        }
    }

    public function index(Request $request)
    {
        if ($this->role() == 'grant') {
            $initialsName = Auth::user()->name;
            $name_array = explode(' ', trim($initialsName));
            $firstName = $name_array[0];
            $lastName = $name_array[count($name_array) - 1];
            return view('master/user', compact('firstName', 'lastName'));
        } elseif ($this->role() == 'redirect') {
            return redirect()
                ->route('dashboard')
                ->with('warning', 'Anda tidak diperbolehkan masuk ke Management User!');
        } else {
            Auth::Logout();
            return redirect()
                ->route('auth-login')
                ->with('info', 'Akun Anda tidak diperbolehkan masuk kedalam sistem.');
        }
    }

    public function docs(Request $request)
    {
        $initialsName = Auth::user()->name;
        $name_array = explode(' ', trim($initialsName));
        $firstName = $name_array[0];
        $lastName = $name_array[count($name_array) - 1];
        return view('master/docs', compact('firstName', 'lastName'));
    }

    public function get_last_id_users(Request $request)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $lastID = DB::table('users')->max('id');
                if ($lastID) {
                    return json_encode(['code' => 1, 'id' => $lastID + 1]);
                } else {
                    return json_encode(['code' => 0, 'id' => '0']);
                }
            } else {
                return redirect()
                    ->back()
                    ->with('danger', 'Akses tidak diijinkan!');
            }
        } elseif ($this->role() == 'redirect') {
            return redirect()
                ->route('dashboard')
                ->with('warning', 'Anda tidak diperbolehkan masuk ke Management User!');
        } else {
            Auth::Logout();
            return redirect()
                ->route('auth-login')
                ->with('info', 'Akun Anda tidak diperbolehkan masuk kedalam sistem.');
        }
    }

    public function get_count_users(Request $request)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $countTotalUser = DB::table('users')->count();
                if ($countTotalUser) {
                    return json_encode(['code' => 1, 'count' => $countTotalUser]);
                } else {
                    return json_encode(['code' => 0, 'count' => '0']);
                }
            } else {
                return redirect()
                    ->back()
                    ->with('danger', 'Akses tidak diijinkan!');
            }
        } elseif ($this->role() == 'redirect') {
            return redirect()
                ->route('dashboard')
                ->with('warning', 'Anda tidak diperbolehkan masuk ke Management User!');
        } else {
            Auth::Logout();
            return redirect()
                ->route('auth-login')
                ->with('info', 'Akun Anda tidak diperbolehkan masuk kedalam sistem.');
        }
    }

    public function get_role(Request $request)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $term = trim($request->q);
                if (empty($term)) {
                    $tags = DB::table('menu_accesses')
                        ->where('status', 1)
                        ->get();
                    $formatted_tags = [];
                    foreach ($tags as $tag) {
                        $formatted_tags[] = ['id' => $tag->kode_role, 'text' => $tag->kode_role . ' - ' . $tag->role];
                    }
                    return response()->json($formatted_tags);
                }
                $tags = DB::table('menu_accesses')
                    ->where('menu_accesses.status', 1)
                    ->where('menu_accesses.role', 'LIKE', "%$term%")
                    ->orWhere('menu_accesses.kole_role', 'LIKE', "%$term%")
                    ->get();
                $formatted_tags = [];
                foreach ($tags as $tag) {
                    $formatted_tags[] = ['id' => $tag->kode_role, 'text' => $tag->kode_role . ' - ' . $tag->role];
                }
                return response()->json($formatted_tags);
            } else {
                return redirect()
                    ->back()
                    ->with('danger', 'Akses tidak diijinkan!');
            }
        } elseif ($this->role() == 'redirect') {
            return redirect()
                ->route('dashboard')
                ->with('warning', 'Anda tidak diperbolehkan masuk ke Management User!');
        } else {
            Auth::Logout();
            return redirect()
                ->route('auth-login')
                ->with('info', 'Akun Anda tidak diperbolehkan masuk kedalam sistem.');
        }
    }

    public function get_all_users(Request $request)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $dataUsers = DB::table('users')
                    ->join('users as users1', 'users1.id', 'users.created_by')
                    ->join('menu_accesses', 'menu_accesses.kode_role', 'users.role')
                    ->select('users.id', 'users.name', 'users.phone', 'users.email', 'menu_accesses.role', 'users.status', 'users.staff_code', 'users.status_sdm', 'users.created_at', 'users1.name as created_by');
                return Datatables::of($dataUsers)
                    ->addIndexColumn()
                    ->addColumn('profil', function ($row) {
                        $dataUsers['name'] = $row->name;
                        $dataUsers['phone'] = $row->phone;
                        $dataUsers['email'] = $row->email;
                        return view('components.master.user.profile', $dataUsers);
                    })
                    ->addColumn('role', function ($row) {
                        $dataUsers['role'] = $row->role;
                        return view('components.master.user.role', $dataUsers);
                    })
                    ->addColumn('status', function ($row) {
                        $dataUsers['status'] = $row->status;
                        return view('components.master.user.status', $dataUsers);
                    })
                    ->addColumn('keterangan', function ($row) {
                        $dataUsers['created_by'] = $row->created_by;
                        $dataUsers['created_at'] = $row->created_at;
                        return view('components.master.user.date', $dataUsers);
                    })
                    ->addColumn('action', function ($row) {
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
                    ->rawColumns(['profil', 'role', 'status', 'keterangan', 'action'])
                    ->escapeColumns([])
                    ->make();
            } else {
                return redirect()
                    ->back()
                    ->with('danger', 'Akses tidak diijinkan!');
            }
        } elseif ($this->role() == 'redirect') {
            return redirect()
                ->route('dashboard')
                ->with('warning', 'Anda tidak diperbolehkan masuk ke Management User!');
        } else {
            Auth::Logout();
            return redirect()
                ->route('auth-login')
                ->with('info', 'Akun Anda tidak diperbolehkan masuk kedalam sistem.');
        }
    }

    public function create(Request $request)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $password = Hash::make('truespices');
                $newEmail = Str::squish(Str::lower($request['email_user']));
                $newName = Str::squish(Str::title($request['name_user']));
                $userCheck = DB::table('users')
                    ->where('email', $newEmail)
                    ->first();
                if (!$userCheck) {
                    DB::table('users')->insert([
                        'name' => $newName,
                        'phone' => $request['phone_user'],
                        'staff_code' => null,
                        'status_sdm' => null,
                        'status' => 0,
                        'role' => $request['role_user'],
                        'email' => $newEmail,
                        'password' => $password,
                        'created_by' => Auth::user()->id,
                        'created_at' => Carbon::now(),
                        'updated_by' => Auth::user()->id,
                        'updated_at' => Carbon::now(),
                    ]);
                    DB::table('histories')->insert([
                        'name_history' => 'Add User',
                        'content_history' => 'Tambah User ' . $newEmail,
                        'alert_history' => 'success',
                        'action_history' => 'plus',
                        'status' => 1,
                        'created_by' => Auth::user()->id,
                        'created_at' => Carbon::now(),
                        'updated_by' => Auth::user()->id,
                        'updated_at' => Carbon::now(),
                    ]);
                    $pluckId = DB::table('users')
                        ->where('email', $newEmail)
                        ->pluck('id')
                        ->first();
                    DB::table('histories')->insert([
                        'name_history' => 'Add User',
                        'content_history' => 'Registrasi User oleh Admin',
                        'alert_history' => 'success',
                        'action_history' => 'user-add',
                        'status' => 1,
                        'created_by' => $pluckId,
                        'created_at' => Carbon::now(),
                        'updated_by' => $pluckId,
                        'updated_at' => Carbon::now(),
                    ]);
                    return json_encode(['code' => 1, 'message' => 'Tambah User berhasil. <br> Email: ' . $request['email_user']]);
                } else {
                    return json_encode(['code' => 0, 'message' => 'Email ' . $request['email_user'] . ' sudah terdaftar, mohon isikan dengan akun email yang lain.']);
                }
            } else {
                return redirect()
                    ->back()
                    ->with('danger', 'Akses tidak diijinkan!');
            }
        } elseif ($this->role() == 'redirect') {
            return redirect()
                ->route('dashboard')
                ->with('warning', 'Anda tidak diperbolehkan masuk ke Management User!');
        } else {
            Auth::Logout();
            return redirect()
                ->route('auth-login')
                ->with('info', 'Akun Anda tidak diperbolehkan masuk kedalam sistem.');
        }
    }

    public function confirm(Request $request, $id)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $confirmData = DB::table('users')
                    ->where('id', $id)
                    ->update([
                        'status' => 1,
                        'updated_by' => Auth::user()->id,
                        'updated_at' => Carbon::now(),
                    ]);
                $newEmail = DB::table('users')
                    ->where('id', $id)
                    ->pluck('email')
                    ->first();
                DB::table('histories')->insert([
                    'name_history' => 'Confirm User',
                    'content_history' => 'Konfirmasi User ' . $newEmail,
                    'alert_history' => 'success',
                    'action_history' => 'user-check',
                    'status' => 1,
                    'created_by' => Auth::user()->id,
                    'created_at' => Carbon::now(),
                    'updated_by' => Auth::user()->id,
                    'updated_at' => Carbon::now(),
                ]);
                DB::table('histories')->insert([
                    'name_history' => 'Confirm User',
                    'content_history' => 'Akun Anda Terkonfirmasi',
                    'alert_history' => 'success',
                    'action_history' => 'user-check',
                    'status' => 1,
                    'created_by' => $id,
                    'created_at' => Carbon::now(),
                    'updated_by' => $id,
                    'updated_at' => Carbon::now(),
                ]);
                if ($confirmData) {
                    return json_encode(['code' => 1, 'message' => 'Data berhasil dikonfirmasi ' . $newEmail]);
                } else {
                    return json_encode(['code' => 0, 'message' => 'Data ' . $newEmail . ' gagal dikonfirmasi, mohon coba lagi.']);
                }
            } else {
                return redirect()
                    ->back()
                    ->with('danger', 'Akses tidak diijinkan!');
            }
        } elseif ($this->role() == 'redirect') {
            return redirect()
                ->route('dashboard')
                ->with('warning', 'Anda tidak diperbolehkan masuk ke Management User!');
        } else {
            Auth::Logout();
            return redirect()
                ->route('auth-login')
                ->with('info', 'Akun Anda tidak diperbolehkan masuk kedalam sistem.');
        }
    }

    public function unconfirm(Request $request, $id)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $unconfirmData = DB::table('users')
                    ->where('id', $id)
                    ->update([
                        'status' => 0,
                        'updated_by' => Auth::user()->id,
                        'updated_at' => Carbon::now(),
                    ]);
                $newEmail = DB::table('users')
                    ->where('id', $id)
                    ->pluck('email')
                    ->first();
                DB::table('histories')->insert([
                    'name_history' => 'Unconfirm User',
                    'content_history' => 'Batal Konfirmasi User ' . $newEmail,
                    'alert_history' => 'success',
                    'action_history' => 'user-remove',
                    'status' => 1,
                    'created_by' => Auth::user()->id,
                    'created_at' => Carbon::now(),
                    'updated_by' => Auth::user()->id,
                    'updated_at' => Carbon::now(),
                ]);
                DB::table('histories')->insert([
                    'name_history' => 'Unconfirm User',
                    'content_history' => 'Akun Anda tidak dikonfirmasi',
                    'alert_history' => 'warning',
                    'action_history' => 'user-remove',
                    'status' => 1,
                    'created_by' => $id,
                    'created_at' => Carbon::now(),
                    'updated_by' => $id,
                    'updated_at' => Carbon::now(),
                ]);
                if ($unconfirmData) {
                    return json_encode(['code' => 1, 'message' => 'Data berhasil dikonfirmasi ' . $newEmail]);
                } else {
                    return json_encode(['code' => 0, 'message' => 'Data ' . $newEmail . ' gagal dikonfirmasi, mohon coba lagi.']);
                }
            } else {
                return redirect()
                    ->back()
                    ->with('danger', 'Akses tidak diijinkan!');
            }
        } elseif ($this->role() == 'redirect') {
            return redirect()
                ->route('dashboard')
                ->with('warning', 'Anda tidak diperbolehkan masuk ke Management User!');
        } else {
            Auth::Logout();
            return redirect()
                ->route('auth-login')
                ->with('info', 'Akun Anda tidak diperbolehkan masuk kedalam sistem.');
        }
    }

    public function update(Request $request, $id)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $newEmail = Str::squish(Str::lower($request['email_user']));
                $newName = Str::squish(Str::title($request['name_user']));
                if ($request['role_user'] == null) {
                    $updateData = DB::table('users')
                        ->where('users.id', $id)
                        ->orWhere('users.id', $request['id'])
                        ->update([
                            'name' => $request['name_user'],
                            'phone' => $request['phone_user'],
                            /* 'staff_code'=>null,
                        'status_sdm'=>null,
                        'status'=>$status, */
                            /* 'role'=>$request['role_user'], */
                            'email' => $request['email_user'],
                            /* 'password'=>$password, */
                            'updated_by' => Auth::user()->id,
                            'updated_at' => Carbon::now(),
                        ]);
                } else {
                    $updateData = DB::table('users')
                        ->where('users.id', $id)
                        ->orWhere('users.id', $request['id'])
                        ->update([
                            'name' => $request['name_user'],
                            'phone' => $request['phone_user'],
                            /* 'staff_code'=>null,
                        'status_sdm'=>null,
                        'status'=>$status, */
                            'role' => $request['role_user'],
                            'email' => $request['email_user'],
                            /* 'password'=>$password, */
                            'updated_by' => Auth::user()->id,
                            'updated_at' => Carbon::now(),
                        ]);
                }
                DB::table('histories')->insert([
                    'name_history' => 'Update User',
                    'content_history' => 'Update User ' . $newEmail,
                    'alert_history' => 'success',
                    'action_history' => 'edit',
                    'status' => 1,
                    'created_by' => Auth::user()->id,
                    'created_at' => Carbon::now(),
                    'updated_by' => Auth::user()->id,
                    'updated_at' => Carbon::now(),
                ]);
                if ($updateData) {
                    return json_encode(['code' => 1, 'message' => 'Edit User berhasil. <br> Email: ' . $request['email_user']]);
                } else {
                    return json_encode(['code' => 0, 'message' => 'Email ' . $request['email_user'] . ' tidak bisa diupdate, mohon coba lagi.']);
                }
            } else {
                return redirect()
                    ->back()
                    ->with('danger', 'Akses tidak diijinkan!');
            }
        } elseif ($this->role() == 'redirect') {
            return redirect()
                ->route('dashboard')
                ->with('warning', 'Anda tidak diperbolehkan masuk ke Management User!');
        } else {
            Auth::Logout();
            return redirect()
                ->route('auth-login')
                ->with('info', 'Akun Anda tidak diperbolehkan masuk kedalam sistem.');
        }
    }

    public function destroy(Request $request, $id)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $updateCreatedByData = DB::table('users')
                    ->where('users.created_by', $id)
                    ->update([
                        'created_by' => Auth::user()->id,
                        'created_at' => Carbon::now(),
                    ]);
                $updateUpdatedByData = DB::table('users')
                    ->where('users.updated_by', $id)
                    ->update([
                        'updated_by' => Auth::user()->id,
                        'updated_at' => Carbon::now(),
                    ]);
                $newEmail = DB::table('users')
                    ->where('id', $id)
                    ->pluck('email')
                    ->first();
                DB::table('histories')->insert([
                    'name_history' => 'Delete User',
                    'content_history' => 'Hapus User ' . $newEmail,
                    'alert_history' => 'danger',
                    'action_history' => 'user-cross',
                    'status' => 1,
                    'created_by' => Auth::user()->id,
                    'created_at' => Carbon::now(),
                    'updated_by' => Auth::user()->id,
                    'updated_at' => Carbon::now(),
                ]);
                $deleteData = DB::table('users')
                    ->where('users.id', $id)
                    ->orWhere('users.id', $request['id'])
                    ->delete();
                $deleteDataHistories = DB::table('histories')
                    ->where('histories.created_by', $id)
                    ->orWhere('histories.created_by', $request['id'])
                    ->delete();
                if ($deleteData) {
                    return json_encode(['code' => 1, 'message' => 'Hapus user berhasil.<br>' . $newEmail]);
                } else {
                    return json_encode(['code' => 0, 'message' => 'Data ' . $newEmail . ' gagal dihapus.']);
                }
            } else {
                return redirect()
                    ->back()
                    ->with('danger', 'Akses tidak diijinkan!');
            }
        } elseif ($this->role() == 'redirect') {
            return redirect()
                ->route('dashboard')
                ->with('warning', 'Anda tidak diperbolehkan masuk ke Management User!');
        } else {
            Auth::Logout();
            return redirect()
                ->route('auth-login')
                ->with('info', 'Akun Anda tidak diperbolehkan masuk kedalam sistem.');
        }
    }

    public function view_profile()
    {
        $initialsName = Auth::user()->name;
        $name_array = explode(' ', trim($initialsName));
        $firstName = $name_array[0];
        $lastName = $name_array[count($name_array) - 1];
        return view('master/profile', compact('firstName', 'lastName'));
    }

    public function update_profile(Request $request)
    {
        $validated = $request->validate(
            [
                'name' => 'required',
                'phone' => 'required',
            ],
            [
                'name' => 'The Field is required',
                'phone' => 'The Field is required',
            ],
        );
        DB::table('users')
            ->where('id', Auth::user()->id)
            ->update([
                'name' => $validated['name'],
                'phone' => $validated['phone'],
                'updated_by' => Auth::user()->id,
                'updated_at' => Carbon::now(),
            ]);
        DB::table('histories')->insert([
            'name_history' => 'Update Profile',
            'content_history' => 'Update Data Profil',
            'alert_history' => 'success',
            'action_history' => 'account-setting',
            'status' => 1,
            'created_by' => Auth::user()->id,
            'created_at' => Carbon::now(),
            'updated_by' => Auth::user()->id,
            'updated_at' => Carbon::now(),
        ]);
        return back()->with('success', 'Data Anda berhasil diupdate.');
    }

    public function update_password_profile(Request $request)
    {
        // if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $password = DB::table('users')
                    ->where('id', Auth::user()->id)
                    ->pluck('password')
                    ->first();
                $output = '';
                $data_return = '';
                if (Hash::check($request['password_old'], $password)) {
                    $output .= '
                    <div class="alert alert-dismissible fade show alert-success alert-block shadow-sm" data-alerts=”alerts” data-dismiss="alert" data-fade=”5000″ role="alert">
                        <strong>Berhasil!</strong> Password berhasil diganti, mohon tunggu beberapa detik.
                        <button class="close" data-dismiss="alert" type="button"></button>
                    </div>
                ';
                    $request['password_new'] = Hash::make($request['password_new']);
                    DB::table('users')
                        ->where('id', Auth::user()->id)
                        ->update([
                            'password' => $request['password_new'],
                            'updated_by' => Auth::user()->id,
                            'updated_at' => Carbon::now(),
                        ]);
                    DB::table('histories')->insert([
                        'name_history' => 'Update Password Profile',
                        'content_history' => 'Update Password Profil',
                        'alert_history' => 'success',
                        'action_history' => 'shield',
                        'status' => 1,
                        'created_by' => Auth::user()->id,
                        'created_at' => Carbon::now(),
                        'updated_by' => Auth::user()->id,
                        'updated_at' => Carbon::now(),
                    ]);
                    $data_return .= 'CONNECTION OK';
                    $data = [
                        'alert_data' => $output,
                        'return_data' => $data_return,
                    ];
                    return json_encode($data);
                } else {
                    $output .= '
                    <div class="alert alert-dismissible fade show alert-danger alert-block shadow-sm" data-alerts=”alerts” data-dismiss="alert" data-fade=”5000″ role="alert">
                        <strong>Error!</strong> Maaf Password lama Anda salah! Mohon Ulangi!
                        <button class="close" data-dismiss="alert" type="button"></button>
                    </div>
                ';
                    $data = [
                        'alert_data' => $output,
                    ];
                    return json_encode($data);
                }
            } else {
                return redirect()
                    ->back()
                    ->with('danger', 'Akses tidak diijinkan!');
            }
        /* } elseif ($this->role() == 'redirect') {
            return redirect()
                ->route('dashboard')
                ->with('warning', 'Anda tidak diperbolehkan masuk ke Management User!');
        } else {
            Auth::Logout();
            return redirect()
                ->route('auth-login')
                ->with('info', 'Akun Anda tidak diperbolehkan masuk kedalam sistem.');
        } */
    }

    public function account_activity(Request $request)
    {
        $initialsName = Auth::user()->name;
        $name_array = explode(' ', trim($initialsName));
        $firstName = $name_array[0];
        $lastName = $name_array[count($name_array) - 1];
        return view('master/account-activity', compact('firstName', 'lastName'));
    }

    public function all_account_activity(Request $request)
    {
        // if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $allActivityUsers = DB::table('histories')
                    ->join('users', 'users.id', 'histories.created_by')
                    ->where('histories.created_by', Auth::user()->id)
                    ->select('histories.name_history', 'histories.content_history', 'histories.alert_history', 'histories.action_history', 'histories.created_at')
                    ->where('histories.status', 1)
                    ->orderBy('histories.created_at', 'DESC');
                return Datatables::of($allActivityUsers)
                    ->addIndexColumn()
                    ->addColumn('date', function ($row) {
                        $allActivityUsers['created_at'] = $row->created_at;
                        return view('components.master.user.activity-user.all-date', $allActivityUsers);
                    })
                    ->addColumn('activity', function ($row) {
                        $allActivityUsers['alert_history'] = $row->alert_history;
                        $allActivityUsers['action_history'] = $row->action_history;
                        $allActivityUsers['content_history'] = $row->content_history;
                        $allActivityUsers['created_at'] = $row->created_at;
                        return view('components.master.user.activity-user.all-activity', $allActivityUsers);
                    })
                    ->rawColumns(['date', 'activity'])
                    ->escapeColumns([])
                    ->make();
            } else {
                return redirect()
                    ->back()
                    ->with('danger', 'Akses tidak diijinkan!');
            }
        /* } elseif ($this->role() == 'redirect') {
            return redirect()
                ->route('dashboard')
                ->with('warning', 'Anda tidak diperbolehkan masuk ke Management User!');
        } else {
            Auth::Logout();
            return redirect()
                ->route('auth-login')
                ->with('info', 'Akun Anda tidak diperbolehkan masuk kedalam sistem.');
        } */
    }

    public function today_account_activity(Request $request)
    {
        // if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $todayActivityUsers = DB::table('histories')
                    ->join('users', 'users.id', 'histories.created_by')
                    ->where('histories.created_by', Auth::user()->id)
                    ->where('histories.created_at', '>=', Carbon::now()->today())
                    ->select('histories.name_history', 'histories.content_history', 'histories.alert_history', 'histories.action_history', 'histories.created_at')
                    ->where('histories.status', 1)
                    ->orderBy('histories.created_at', 'DESC');
                return Datatables::of($todayActivityUsers)
                    ->addIndexColumn()
                    ->addColumn('date', function ($row) {
                        $todayActivityUsers['created_at'] = $row->created_at;
                        return view('components.master.user.activity-user.today-date', $todayActivityUsers);
                    })
                    ->addColumn('activity', function ($row) {
                        $todayActivityUsers['alert_history'] = $row->alert_history;
                        $todayActivityUsers['action_history'] = $row->action_history;
                        $todayActivityUsers['content_history'] = $row->content_history;
                        $todayActivityUsers['created_at'] = $row->created_at;
                        return view('components.master.user.activity-user.today-activity', $todayActivityUsers);
                    })
                    ->rawColumns(['date', 'activity'])
                    ->escapeColumns([])
                    ->make();
            } else {
                return redirect()
                    ->back()
                    ->with('danger', 'Akses tidak diijinkan!');
            }
        /* } elseif ($this->role() == 'redirect') {
            return redirect()
                ->route('dashboard')
                ->with('warning', 'Anda tidak diperbolehkan masuk ke Management User!');
        } else {
            Auth::Logout();
            return redirect()
                ->route('auth-login')
                ->with('info', 'Akun Anda tidak diperbolehkan masuk kedalam sistem.');
        } */
    }

    public function weekly_account_activity(Request $request)
    {
        // if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $weeklyActivityUsers = DB::table('histories')
                    ->join('users', 'users.id', 'histories.created_by')
                    ->where('histories.created_by', Auth::user()->id)
                    ->where('histories.status', 1)
                    ->whereBetween('histories.created_at', [Carbon::now()->startOfWeek(), Carbon::now()->endOfWeek()])
                    ->select('histories.name_history', 'histories.content_history', 'histories.alert_history', 'histories.action_history', 'histories.created_at')
                    ->orderBy('histories.created_at', 'DESC');
                return Datatables::of($weeklyActivityUsers)
                    ->addIndexColumn()
                    ->addColumn('date', function ($row) {
                        $weeklyActivityUsers['created_at'] = $row->created_at;
                        return view('components.master.user.activity-user.weekly-date', $weeklyActivityUsers);
                    })
                    ->addColumn('activity', function ($row) {
                        $weeklyActivityUsers['alert_history'] = $row->alert_history;
                        $weeklyActivityUsers['action_history'] = $row->action_history;
                        $weeklyActivityUsers['content_history'] = $row->content_history;
                        $weeklyActivityUsers['created_at'] = $row->created_at;
                        return view('components.master.user.activity-user.weekly-activity', $weeklyActivityUsers);
                    })
                    ->rawColumns(['date', 'activity'])
                    ->escapeColumns([])
                    ->make();
            } else {
                return redirect()
                    ->back()
                    ->with('danger', 'Akses tidak diijinkan!');
            }
        /* } elseif ($this->role() == 'redirect') {
            return redirect()
                ->route('dashboard')
                ->with('warning', 'Anda tidak diperbolehkan masuk ke Management User!');
        } else {
            Auth::Logout();
            return redirect()
                ->route('auth-login')
                ->with('info', 'Akun Anda tidak diperbolehkan masuk kedalam sistem.');
        } */
    }

    public function monthly_account_activity(Request $request)
    {
        // if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $monthlyActivityUsers = DB::table('histories')
                    ->join('users', 'users.id', 'histories.created_by')
                    ->where('histories.created_by', Auth::user()->id)
                    ->where('histories.status', 1)
                    ->whereBetween('histories.created_at', [Carbon::now()->startOfMonth(), Carbon::now()->endOfMonth()])
                    ->select('histories.name_history', 'histories.content_history', 'histories.alert_history', 'histories.action_history', 'histories.created_at')
                    ->orderBy('histories.created_at', 'DESC');
                return Datatables::of($monthlyActivityUsers)
                    ->addIndexColumn()
                    ->addColumn('date', function ($row) {
                        $monthlyActivityUsers['created_at'] = $row->created_at;
                        return view('components.master.user.activity-user.monthly-date', $monthlyActivityUsers);
                    })
                    ->addColumn('activity', function ($row) {
                        $monthlyActivityUsers['alert_history'] = $row->alert_history;
                        $monthlyActivityUsers['action_history'] = $row->action_history;
                        $monthlyActivityUsers['content_history'] = $row->content_history;
                        $monthlyActivityUsers['created_at'] = $row->created_at;
                        return view('components.master.user.activity-user.monthly-activity', $monthlyActivityUsers);
                    })
                    ->rawColumns(['date', 'activity'])
                    ->escapeColumns([])
                    ->make();
            } else {
                return redirect()
                    ->back()
                    ->with('danger', 'Akses tidak diijinkan!');
            }
        /* } elseif ($this->role() == 'redirect') {
            return redirect()
                ->route('dashboard')
                ->with('warning', 'Anda tidak diperbolehkan masuk ke Management User!');
        } else {
            Auth::Logout();
            return redirect()
                ->route('auth-login')
                ->with('info', 'Akun Anda tidak diperbolehkan masuk kedalam sistem.');
        } */
    }
}
