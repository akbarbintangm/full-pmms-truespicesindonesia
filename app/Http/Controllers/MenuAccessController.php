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
use Kbs1\Abbreviations\HasAbbreviation;

class MenuAccessController extends Controller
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

    public function index()
    {
        if ($this->role() == 'grant') {
            $initialsName = Auth::user()->name;
            $name_array = explode(' ', trim($initialsName));
            $firstName = $name_array[0];
            $lastName = $name_array[count($name_array) - 1];
            return view('master/menu-access', compact('firstName', 'lastName'));
        } elseif ($this->role() == 'redirect') {
            return redirect()
                ->route('dashboard')
                ->with('warning', 'Anda tidak diperbolehkan masuk ke Management Hak Akses!');
        } else {
            Auth::Logout();
            return redirect()
                ->route('auth-login')
                ->with('info', 'Akun Anda tidak diperbolehkan masuk kedalam sistem.');
        }
    }

    public function get_count_menu_access(Request $request)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $countTotalMenuAccess = DB::table('menu_accesses')
                    ->where('status', 1)
                    ->count();
                if ($countTotalMenuAccess) {
                    return json_encode(['code' => 1, 'count' => $countTotalMenuAccess]);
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
                ->with('warning', 'Anda tidak diperbolehkan masuk ke Management Hak Akses!');
        } else {
            Auth::Logout();
            return redirect()
                ->route('auth-login')
                ->with('info', 'Akun Anda tidak diperbolehkan masuk kedalam sistem.');
        }
    }

    public function get_all_menu_access(Request $request)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $dataMenuAccess = DB::table('menu_accesses')
                    ->join('users as users1', 'users1.id', 'menu_accesses.created_by')
                    ->select('menu_accesses.*', 'users1.name as created_by')
                    ->select('menu_accesses.id', 'menu_accesses.role', 'menu_accesses.kode_role', 'menu_accesses.list_menu', 'menu_accesses.status', 'menu_accesses.created_at', 'users1.name as created_by')
                    ->where('menu_accesses.status', 1);
                return Datatables::of($dataMenuAccess)
                    ->addIndexColumn()
                    ->addColumn('role', function ($row) {
                        $dataMenuAccess['role'] = $row->role;
                        return view('components.master.menu-access.role', $dataMenuAccess);
                    })
                    ->addColumn('kode_role', function ($row) {
                        $dataMenuAccess['kode_role'] = $row->kode_role;
                        return view('components.master.menu-access.kode-role', $dataMenuAccess);
                    })
                    ->addColumn('list_menu', function ($row) {
                        $dataMenuAccess['list_menu'] = $row->list_menu;
                        return view('components.master.menu-access.list-menu', $dataMenuAccess);
                    })
                    ->addColumn('keterangan', function ($row) {
                        $dataMenuAccess['created_by'] = $row->created_by;
                        $dataMenuAccess['created_at'] = $row->created_at;
                        return view('components.master.menu-access.date', $dataMenuAccess);
                    })
                    ->addColumn('action', function ($row) {
                        $dataMenuAccess['id'] = $row->id;
                        $dataMenuAccess['role'] = $row->role;
                        $dataMenuAccess['kode_role'] = $row->kode_role;
                        $dataMenuAccess['list_menu'] = $row->list_menu;
                        $dataMenuAccess['status'] = $row->status;
                        return view('components.master.menu-access.button-action', $dataMenuAccess);
                    })
                    ->rawColumns(['role', 'kode_role', 'list_menu', 'keterangan', 'action'])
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
                ->with('warning', 'Anda tidak diperbolehkan masuk ke Management Hak Akses!');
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
                $role = Str::squish(Str::title($request['role']));
                $kode_role = abbreviate($role);
                $list_menu = $request['list_menu'];
                $last_list_menu = implode(',', $list_menu);
                $lasts_list_menu = Str::squish(Str::title($last_list_menu));
                $addMenuAccess = DB::table('menu_accesses')->insert([
                    'role' => $request['role'],
                    'kode_role' => $kode_role,
                    'list_menu' => $last_list_menu,
                    'status' => 1,
                    'created_by' => Auth::user()->id,
                    'created_at' => Carbon::now(),
                    'updated_by' => Auth::user()->id,
                    'updated_at' => Carbon::now(),
                ]);
                DB::table('histories')->insert([
                    'name_history' => 'Add Menu Access',
                    'content_history' => 'Tambah Menu Akses: ' . $kode_role . ' - ' . $request['role'],
                    'alert_history' => 'success',
                    'action_history' => 'plus',
                    'status' => 1,
                    'created_by' => Auth::user()->id,
                    'created_at' => Carbon::now(),
                    'updated_by' => Auth::user()->id,
                    'updated_at' => Carbon::now(),
                ]);
                if ($addMenuAccess) {
                    return json_encode(['code' => 1, 'message' => 'Tambah Menu Akses berhasil. <br>' . $kode_role . ' - ' . $request['role']]);
                } else {
                    return json_encode(['code' => 0, 'message' => 'Menu Akses ' . $kode_role . ' - ' . $request['role'] . ' gagal ditambahkan, mohon isikan dengan sekali lagi.']);
                }
            } else {
                return redirect()
                    ->back()
                    ->with('danger', 'Akses tidak diijinkan!');
            }
        } elseif ($this->role() == 'redirect') {
            return redirect()
                ->route('dashboard')
                ->with('warning', 'Anda tidak diperbolehkan masuk ke Management Hak Akses!');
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
                $role = Str::squish(Str::title($request['role']));
                $kode_role = abbreviate($role);
                $list_menu = $request['list_menu'];
                if ($list_menu == null) {
                    $editMenuAccess = DB::table('menu_accesses')
                        ->where('id', $id)
                        ->orWhere('id', $request['id'])
                        ->update([
                            'role' => $role,
                            'kode_role' => $kode_role,
                            'updated_by' => Auth::user()->id,
                            'updated_at' => Carbon::now(),
                        ]);
                } else {
                    $last_list_menu = implode(',', $list_menu);
                    $lasts_list_menu = Str::squish(Str::title($last_list_menu));
                    $editMenuAccess = DB::table('menu_accesses')
                        ->where('id', $id)
                        ->orWhere('id', $request['id'])
                        ->update([
                            'role' => $role,
                            'kode_role' => $kode_role,
                            'list_menu' => $lasts_list_menu,
                            'updated_by' => Auth::user()->id,
                            'updated_at' => Carbon::now(),
                        ]);
                }
                DB::table('histories')->insert([
                    'name_history' => 'Edit Menu Access',
                    'content_history' => 'Edit Menu Akses: ' . $kode_role . ' - ' . $request['role'],
                    'alert_history' => 'success',
                    'action_history' => 'edit',
                    'status' => 1,
                    'created_by' => Auth::user()->id,
                    'created_at' => Carbon::now(),
                    'updated_by' => Auth::user()->id,
                    'updated_at' => Carbon::now(),
                ]);
                if ($editMenuAccess) {
                    return json_encode(['code' => 1, 'message' => 'Edit Menu Akses berhasil. <br>' . $kode_role . ' - ' . $request['role']]);
                } else {
                    return json_encode(['code' => 0, 'message' => 'Menu Akses ' . $kode_role . ' - ' . $request['role'] . ' gagal diedit, mohon isikan dengan sekali lagi.']);
                }
            } else {
                return redirect()
                    ->back()
                    ->with('danger', 'Akses tidak diijinkan!');
            }
        } elseif ($this->role() == 'redirect') {
            return redirect()
                ->route('dashboard')
                ->with('warning', 'Anda tidak diperbolehkan masuk ke Management Hak Akses!');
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
                $newRole = DB::table('menu_accesses')
                    ->where('id', $id)
                    ->pluck('kode_role')
                    ->first();
                $newNameRole = DB::table('menu_accesses')
                    ->where('id', $id)
                    ->pluck('role')
                    ->first();
                DB::table('histories')->insert([
                    'name_history' => 'Deactivate Menu Access',
                    'content_history' => 'Nonaktif Menu Akses: ' . $newRole . ' - ' . $newNameRole,
                    'alert_history' => 'danger',
                    'action_history' => 'trash',
                    'status' => 1,
                    'created_by' => Auth::user()->id,
                    'created_at' => Carbon::now(),
                    'updated_by' => Auth::user()->id,
                    'updated_at' => Carbon::now(),
                ]);
                /* DB::table('menu_accesses')
            ->where('id', $id)
            ->orWhere('id', $request['id'])
            ->delete(); */
                $deleteMenuAccess = DB::table('menu_accesses')
                    ->where('id', $id)
                    ->orWhere('id', $request['id'])
                    ->update([
                        'status' => 0,
                        'updated_by' => Auth::user()->id,
                        'updated_at' => Carbon::now(),
                    ]);
                if ($deleteMenuAccess) {
                    return json_encode(['code' => 1, 'message' => 'Hapus Menu Akses berhasil. <br>' . $newRole . ' - ' . $newNameRole]);
                } else {
                    return json_encode(['code' => 0, 'message' => 'Menu Akses ' . $newRole . ' - ' . $newNameRole . ' gagal dihapus, mohon isikan dengan sekali lagi.']);
                }
            } else {
                return redirect()
                    ->back()
                    ->with('danger', 'Akses tidak diijinkan!');
            }
        } elseif ($this->role() == 'redirect') {
            return redirect()
                ->route('dashboard')
                ->with('warning', 'Anda tidak diperbolehkan masuk ke Management Hak Akses!');
        } else {
            Auth::Logout();
            return redirect()
                ->route('auth-login')
                ->with('info', 'Akun Anda tidak diperbolehkan masuk kedalam sistem.');
        }
    }
}
