<?php

namespace App\Http\Controllers;

use DataTables;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class AuthorityProductController extends Controller
{
    public function role()
    {
        if (Auth::user()->role == 'SA' || Auth::user()->role == 'DU' || Auth::user()->role == 'FIN' || Auth::user()->role == 'MO' || Auth::user()->role == 'HRD' || Auth::user()->role == 'AUD' || Auth::user()->role == 'KW' || Auth::user()->role == 'AWH') {
            return 'grant';
        } elseif (Auth::user()->role == 'AP') {
            return 'redirect';
        } elseif (Auth::user()->role == 'KP' || Auth::user()->role == 'SP') {
            return 'redirect';
        } elseif (Auth::user()->role == 'KQC' || Auth::user()->role == 'QC') {
            return 'grant';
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

            return view('warehouse/authority-product', compact('firstName', 'lastName'));
        } elseif ($this->role() == 'redirect') {
            return redirect()
                ->route('dashboard')
                ->with('warning', 'Anda tidak diperbolehkan masuk ke OKKPD!');
        } else {
            Auth::Logout();

            return redirect()
                ->route('auth-login')
                ->with('info', 'Akun Anda tidak diperbolehkan masuk kedalam sistem.');
        }
    }

    public function get_count_authority_product(Request $request)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $countTotalAuthorityProduct = DB::table('authority_products')
                    ->select('authority_products.*')
                    ->where('authority_products.status', 0)
                    ->count();
                if ($countTotalAuthorityProduct) {
                    return json_encode(['code' => 1, 'count' => $countTotalAuthorityProduct]);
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
                ->with('warning', 'Anda tidak diperbolehkan masuk ke OKKPD!');
        } else {
            Auth::Logout();

            return redirect()
                ->route('auth-login')
                ->with('info', 'Akun Anda tidak diperbolehkan masuk kedalam sistem.');
        }
    }

    public function get_all_authority_product(Request $request)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $dataAuthorityProduct = DB::table('authority_products')
                    ->join('users as users1', 'users1.id', 'authority_products.created_by')
                    ->select('authority_products.id', 'authority_products.row_excel', 'authority_products.date_authority_product', 'authority_products.status', 'authority_products.created_at', 'users1.name as created_by')
                    ->where('authority_products.status', 0);

                return Datatables::of($dataAuthorityProduct)
                    ->addIndexColumn()
                    ->addColumn('date', function ($row) {
                        $dataAuthorityProduct['id'] = $row->id;
                        $dataAuthorityProduct['date_authority_product'] = $row->date_authority_product;

                        return view('components.warehouse.authority-product.date', $dataAuthorityProduct);
                    })
                    ->addColumn('total', function ($row) {
                        $dataAuthorityProduct['id'] = $row->id;
                        $dataAuthorityProduct['total'] = DB::table('authority_product_details')
                            ->where('id_authority_product', $row->id)
                            ->count();

                        return view('components.warehouse.authority-product.total', $dataAuthorityProduct);
                    })
                    ->addColumn('status', function ($row) {
                        $dataAuthorityProduct['id'] = $row->id;
                        $dataAuthorityProduct['status'] = DB::table('authority_product_details')
                            ->where('id_authority_product', $row->id)
                            ->pluck('status_sack')
                            ->first();

                        return view('components.warehouse.authority-product.status', $dataAuthorityProduct);
                    })
                    ->addColumn('created', function ($row) {
                        $dataAuthorityProduct['id'] = $row->id;
                        $dataAuthorityProduct['created_at'] = $row->created_at;
                        $dataAuthorityProduct['created_by'] = $row->created_by;

                        return view('components.warehouse.authority-product.created', $dataAuthorityProduct);
                    })
                    ->addColumn('action', function ($row) {
                        $dataAuthorityProduct['id'] = $row->id;
                        $dataAuthorityProduct['row_excel'] = $row->row_excel;
                        $dataAuthorityProduct['date_authority_product'] = $row->date_authority_product;

                        return view('components.warehouse.authority-product.action', $dataAuthorityProduct);
                    })
                    ->rawColumns(['date', 'total', 'status', 'created', 'action'])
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
                ->with('warning', 'Anda tidak diperbolehkan masuk ke OKKPD!');
        } else {
            Auth::Logout();

            return redirect()
                ->route('auth-login')
                ->with('info', 'Akun Anda tidak diperbolehkan masuk kedalam sistem.');
        }
    }

    public function get_history_authority_product(Request $request)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $dataAuthorityProduct = DB::table('authority_products')
                    ->join('users as users1', 'users1.id', 'authority_products.created_by')
                    ->select('authority_products.id', 'authority_products.row_excel', 'authority_products.date_authority_product', 'authority_products.status', 'authority_products.created_at', 'users1.name as created_by')
                    ->where('authority_products.status', 1);

                return Datatables::of($dataAuthorityProduct)
                    ->addIndexColumn()
                    ->addColumn('date', function ($row) {
                        $dataAuthorityProduct['id'] = $row->id;
                        $dataAuthorityProduct['date_authority_product'] = $row->date_authority_product;

                        return view('components.warehouse.authority-product.date', $dataAuthorityProduct);
                    })
                    ->addColumn('total', function ($row) {
                        $dataAuthorityProduct['id'] = $row->id;
                        $dataAuthorityProduct['total'] = DB::table('authority_product_details')
                            ->where('id_authority_product', $row->id)
                            ->count();

                        return view('components.warehouse.authority-product.total', $dataAuthorityProduct);
                    })
                    ->addColumn('status', function ($row) {
                        $dataAuthorityProduct['id'] = $row->id;
                        $dataAuthorityProduct['status'] = DB::table('authority_product_details')
                            ->where('id_authority_product', $row->id)
                            ->pluck('status_sack')
                            ->first();

                        return view('components.warehouse.authority-product.status', $dataAuthorityProduct);
                    })
                    ->addColumn('created', function ($row) {
                        $dataAuthorityProduct['id'] = $row->id;
                        $dataAuthorityProduct['created_at'] = $row->created_at;
                        $dataAuthorityProduct['created_by'] = $row->created_by;

                        return view('components.warehouse.authority-product.created', $dataAuthorityProduct);
                    })
                    ->addColumn('action', function ($row) {
                        $dataAuthorityProduct['id'] = $row->id;
                        $dataAuthorityProduct['row_excel'] = $row->row_excel;
                        $dataAuthorityProduct['date_authority_product'] = $row->date_authority_product;

                        return view('components.warehouse.authority-product.action', $dataAuthorityProduct);
                    })
                    ->rawColumns(['date', 'total', 'status', 'created', 'action'])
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
                ->with('warning', 'Anda tidak diperbolehkan masuk ke OKKPD!');
        } else {
            Auth::Logout();

            return redirect()
                ->route('auth-login')
                ->with('info', 'Akun Anda tidak diperbolehkan masuk kedalam sistem.');
        }
    }

    public function get_today_authority_product(Request $request)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $dataAuthorityProduct = DB::table('authority_products')
                    ->join('users as users1', 'users1.id', 'authority_products.created_by')
                    ->select('authority_products.id', 'authority_products.row_excel', 'authority_products.date_authority_product', 'authority_products.status', 'authority_products.created_at', 'users1.name as created_by')
                    ->where('authority_products.created_at', '>=', Carbon::now()->today())
                    ->where('authority_products.status', 0);

                return Datatables::of($dataAuthorityProduct)
                    ->addIndexColumn()
                    ->addColumn('date', function ($row) {
                        $dataAuthorityProduct['id'] = $row->id;
                        $dataAuthorityProduct['date_authority_product'] = $row->date_authority_product;

                        return view('components.warehouse.authority-product.date', $dataAuthorityProduct);
                    })
                    ->addColumn('total', function ($row) {
                        $dataAuthorityProduct['id'] = $row->id;
                        $dataAuthorityProduct['total'] = DB::table('authority_product_details')
                            ->where('id_authority_product', $row->id)
                            ->count();

                        return view('components.warehouse.authority-product.total', $dataAuthorityProduct);
                    })
                    ->addColumn('status', function ($row) {
                        $dataAuthorityProduct['id'] = $row->id;
                        $dataAuthorityProduct['status'] = DB::table('authority_product_details')
                            ->where('id_authority_product', $row->id)
                            ->pluck('status_sack')
                            ->first();

                        return view('components.warehouse.authority-product.status', $dataAuthorityProduct);
                    })
                    ->addColumn('created', function ($row) {
                        $dataAuthorityProduct['id'] = $row->id;
                        $dataAuthorityProduct['created_at'] = $row->created_at;
                        $dataAuthorityProduct['created_by'] = $row->created_by;

                        return view('components.warehouse.authority-product.created', $dataAuthorityProduct);
                    })
                    ->addColumn('action', function ($row) {
                        $dataAuthorityProduct['id'] = $row->id;
                        $dataAuthorityProduct['row_excel'] = $row->row_excel;
                        $dataAuthorityProduct['date_authority_product'] = $row->date_authority_product;

                        return view('components.warehouse.authority-product.action', $dataAuthorityProduct);
                    })
                    ->rawColumns(['date', 'total', 'status', 'created', 'action'])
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
                ->with('warning', 'Anda tidak diperbolehkan masuk ke OKKPD!');
        } else {
            Auth::Logout();

            return redirect()
                ->route('auth-login')
                ->with('info', 'Akun Anda tidak diperbolehkan masuk kedalam sistem.');
        }
    }

    public function get_yesterday_authority_product(Request $request)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $dataAuthorityProduct = DB::table('authority_products')
                    ->join('users as users1', 'users1.id', 'authority_products.created_by')
                    ->select('authority_products.id', 'authority_products.row_excel', 'authority_products.date_authority_product', 'authority_products.status', 'authority_products.created_at', 'users1.name as created_by')
                    ->where('authority_products.created_at', '>=', Carbon::now()->yesterday())
                    ->where('authority_products.status', 0);

                return Datatables::of($dataAuthorityProduct)
                    ->addIndexColumn()
                    ->addColumn('date', function ($row) {
                        $dataAuthorityProduct['id'] = $row->id;
                        $dataAuthorityProduct['date_authority_product'] = $row->date_authority_product;

                        return view('components.warehouse.authority-product.date', $dataAuthorityProduct);
                    })
                    ->addColumn('total', function ($row) {
                        $dataAuthorityProduct['id'] = $row->id;
                        $dataAuthorityProduct['total'] = DB::table('authority_product_details')
                            ->where('id_authority_product', $row->id)
                            ->count();

                        return view('components.warehouse.authority-product.total', $dataAuthorityProduct);
                    })
                    ->addColumn('status', function ($row) {
                        $dataAuthorityProduct['id'] = $row->id;
                        $dataAuthorityProduct['status'] = DB::table('authority_product_details')
                            ->where('id_authority_product', $row->id)
                            ->pluck('status_sack')
                            ->first();

                        return view('components.warehouse.authority-product.status', $dataAuthorityProduct);
                    })
                    ->addColumn('created', function ($row) {
                        $dataAuthorityProduct['id'] = $row->id;
                        $dataAuthorityProduct['created_at'] = $row->created_at;
                        $dataAuthorityProduct['created_by'] = $row->created_by;

                        return view('components.warehouse.authority-product.created', $dataAuthorityProduct);
                    })
                    ->addColumn('action', function ($row) {
                        $dataAuthorityProduct['id'] = $row->id;
                        $dataAuthorityProduct['row_excel'] = $row->row_excel;
                        $dataAuthorityProduct['date_authority_product'] = $row->date_authority_product;

                        return view('components.warehouse.authority-product.action', $dataAuthorityProduct);
                    })
                    ->rawColumns(['date', 'total', 'status', 'created', 'action'])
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
                ->with('warning', 'Anda tidak diperbolehkan masuk ke OKKPD!');
        } else {
            Auth::Logout();

            return redirect()
                ->route('auth-login')
                ->with('info', 'Akun Anda tidak diperbolehkan masuk kedalam sistem.');
        }
    }

    public function get_weekly_authority_product(Request $request)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $dataAuthorityProduct = DB::table('authority_products')
                    ->join('users as users1', 'users1.id', 'authority_products.created_by')
                    ->select('authority_products.id', 'authority_products.row_excel', 'authority_products.date_authority_product', 'authority_products.status', 'authority_products.created_at', 'users1.name as created_by')
                    ->where('authority_products.created_at', [Carbon::now()->startOfWeek(), Carbon::now()->endOfWeek()])
                    ->where('authority_products.status', 0);

                return Datatables::of($dataAuthorityProduct)
                    ->addIndexColumn()
                    ->addColumn('date', function ($row) {
                        $dataAuthorityProduct['id'] = $row->id;
                        $dataAuthorityProduct['date_authority_product'] = $row->date_authority_product;

                        return view('components.warehouse.authority-product.date', $dataAuthorityProduct);
                    })
                    ->addColumn('total', function ($row) {
                        $dataAuthorityProduct['id'] = $row->id;
                        $dataAuthorityProduct['total'] = DB::table('authority_product_details')
                            ->where('id_authority_product', $row->id)
                            ->count();

                        return view('components.warehouse.authority-product.total', $dataAuthorityProduct);
                    })
                    ->addColumn('status', function ($row) {
                        $dataAuthorityProduct['id'] = $row->id;
                        $dataAuthorityProduct['status'] = DB::table('authority_product_details')
                            ->where('id_authority_product', $row->id)
                            ->pluck('status_sack')
                            ->first();

                        return view('components.warehouse.authority-product.status', $dataAuthorityProduct);
                    })
                    ->addColumn('created', function ($row) {
                        $dataAuthorityProduct['id'] = $row->id;
                        $dataAuthorityProduct['created_at'] = $row->created_at;
                        $dataAuthorityProduct['created_by'] = $row->created_by;

                        return view('components.warehouse.authority-product.created', $dataAuthorityProduct);
                    })
                    ->addColumn('action', function ($row) {
                        $dataAuthorityProduct['id'] = $row->id;
                        $dataAuthorityProduct['row_excel'] = $row->row_excel;
                        $dataAuthorityProduct['date_authority_product'] = $row->date_authority_product;

                        return view('components.warehouse.authority-product.action', $dataAuthorityProduct);
                    })
                    ->rawColumns(['date', 'total', 'status', 'created', 'action'])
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
                ->with('warning', 'Anda tidak diperbolehkan masuk ke OKKPD!');
        } else {
            Auth::Logout();

            return redirect()
                ->route('auth-login')
                ->with('info', 'Akun Anda tidak diperbolehkan masuk kedalam sistem.');
        }
    }

    public function get_monthly_authority_product(Request $request)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $dataAuthorityProduct = DB::table('authority_products')
                    ->join('users as users1', 'users1.id', 'authority_products.created_by')
                    ->select('authority_products.id', 'authority_products.row_excel', 'authority_products.date_authority_product', 'authority_products.status', 'authority_products.created_at', 'users1.name as created_by')
                    ->where('authority_products.created_at', [Carbon::now()->startOfMonth(), Carbon::now()->endOfMonth()])
                    ->where('authority_products.status', 0);

                return Datatables::of($dataAuthorityProduct)
                    ->addIndexColumn()
                    ->addColumn('date', function ($row) {
                        $dataAuthorityProduct['id'] = $row->id;
                        $dataAuthorityProduct['date_authority_product'] = $row->date_authority_product;

                        return view('components.warehouse.authority-product.date', $dataAuthorityProduct);
                    })
                    ->addColumn('total', function ($row) {
                        $dataAuthorityProduct['id'] = $row->id;
                        $dataAuthorityProduct['total'] = DB::table('authority_product_details')
                            ->where('id_authority_product', $row->id)
                            ->count();

                        return view('components.warehouse.authority-product.total', $dataAuthorityProduct);
                    })
                    ->addColumn('status', function ($row) {
                        $dataAuthorityProduct['id'] = $row->id;
                        $dataAuthorityProduct['status'] = DB::table('authority_product_details')
                            ->where('id_authority_product', $row->id)
                            ->pluck('status_sack')
                            ->first();

                        return view('components.warehouse.authority-product.status', $dataAuthorityProduct);
                    })
                    ->addColumn('created', function ($row) {
                        $dataAuthorityProduct['id'] = $row->id;
                        $dataAuthorityProduct['created_at'] = $row->created_at;
                        $dataAuthorityProduct['created_by'] = $row->created_by;

                        return view('components.warehouse.authority-product.created', $dataAuthorityProduct);
                    })
                    ->addColumn('action', function ($row) {
                        $dataAuthorityProduct['id'] = $row->id;
                        $dataAuthorityProduct['row_excel'] = $row->row_excel;
                        $dataAuthorityProduct['date_authority_product'] = $row->date_authority_product;

                        return view('components.warehouse.authority-product.action', $dataAuthorityProduct);
                    })
                    ->rawColumns(['date', 'total', 'status', 'created', 'action'])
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
                ->with('warning', 'Anda tidak diperbolehkan masuk ke OKKPD!');
        } else {
            Auth::Logout();

            return redirect()
                ->route('auth-login')
                ->with('info', 'Akun Anda tidak diperbolehkan masuk kedalam sistem.');
        }
    }

    public function add_authority_product(Request $request)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $date = date('Y-m-d', strtotime($request['date']));
                $rows = Str::squish($request['rows']);
                if ($date != null || $rows != null) {
                    $addAuthorityProduct = DB::table('authority_products')->insertGetId([
                        'row_excel' => $rows,
                        'date_authority_product' => $date,
                        'status' => 0,
                        'created_by' => Auth::user()->id,
                        'created_at' => Carbon::now(),
                        'updated_by' => Auth::user()->id,
                        'updated_at' => Carbon::now(),
                    ]);
                    if ($addAuthorityProduct) {
                        DB::table('histories')->insert([
                            'name_history' => 'Save Authority Product',
                            'content_history' => 'Simpan Authority Product Berhasil - '.$date,
                            'alert_history' => 'success',
                            'action_history' => 'plus',
                            'status' => 1,
                            'created_by' => Auth::user()->id,
                            'created_at' => Carbon::now(),
                            'updated_by' => Auth::user()->id,
                            'updated_at' => Carbon::now(),
                        ]);

                        return json_encode(['code' => 1, 'message' => 'Simpan Authority Product Berhasil']);
                    } else {
                        return json_encode(['code' => 0, 'message' => 'Simpan Authority Product gagal.']);
                    }
                } else {
                    return json_encode(['code' => 0, 'message' => 'Input Authority Product tidak boleh kosong.']);
                }
            } else {
                return redirect()
                    ->back()
                    ->with('danger', 'Akses tidak diijinkan!');
            }
        } elseif ($this->role() == 'redirect') {
            return redirect()
                ->route('dashboard')
                ->with('warning', 'Anda tidak diperbolehkan masuk ke OKKPD!');
        } else {
            Auth::Logout();

            return redirect()
                ->route('auth-login')
                ->with('info', 'Akun Anda tidak diperbolehkan masuk kedalam sistem.');
        }
    }

    public function update_authority_product(Request $request, $id)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $date = date('Y-m-d', strtotime($request['date']));
                $rows = Str::squish($request['rows']);
                if ($date != null || $rows != null) {
                    $updateAuthorityProduct = DB::table('authority_products')
                        ->where('id', $id)
                        ->update([
                            'row_excel' => $rows,
                            'date_authority_product' => $date,
                            'updated_by' => Auth::user()->id,
                            'updated_at' => Carbon::now(),
                        ]);
                    if ($updateAuthorityProduct) {
                        $getDataAuthorityProduct = DB::table('authority_products')
                            ->where('id', $id)
                            ->select('*')
                            ->first();
                        DB::table('histories')->insert([
                            'name_history' => 'Update Authority Product',
                            'content_history' => 'Update Authority Product Berhasil - '.$getDataAuthorityProduct->date_authority_product,
                            'alert_history' => 'warning',
                            'action_history' => 'edit',
                            'status' => 1,
                            'created_by' => Auth::user()->id,
                            'created_at' => Carbon::now(),
                            'updated_by' => Auth::user()->id,
                            'updated_at' => Carbon::now(),
                        ]);

                        return json_encode(['code' => 1, 'message' => 'Update Authority Product Berhasil']);
                    } else {
                        return json_encode(['code' => 0, 'message' => 'Update Authority Product gagal.']);
                    }
                } else {
                    return json_encode(['code' => 0, 'message' => 'Input Authority Product tidak boleh kosong.']);
                }
            } else {
                return redirect()
                    ->back()
                    ->with('danger', 'Akses tidak diijinkan!');
            }
        } elseif ($this->role() == 'redirect') {
            return redirect()
                ->route('dashboard')
                ->with('warning', 'Anda tidak diperbolehkan masuk ke OKKPD!');
        } else {
            Auth::Logout();

            return redirect()
                ->route('auth-login')
                ->with('info', 'Akun Anda tidak diperbolehkan masuk kedalam sistem.');
        }
    }

    public function destroy_authority_product(Request $request, $id)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $checkDataAuthrorityProduct = DB::table('shipment_details')
                    ->where('id_authority_product', $id)
                    ->select('*')
                    ->first();
                if (! $checkDataAuthrorityProduct) {
                    $checkDataDetail = DB::table('authority_product_details')
                        ->where('id_authority_product', $id)
                        ->select('*')
                        ->first();
                    if (! $checkDataDetail) {
                        $getDataAuthorityProduct = DB::table('authority_products')
                            ->select('*')
                            ->where('id', $id)
                            ->first();
                        $getDataDetailAuthorityProduct = DB::table('authority_product_details')
                            ->join('authority_products', 'authority_products.id', 'authority_product_details.id_authority_product')
                            ->select('*')
                            ->where('id_authority_product', $id)
                            ->get();
                        foreach ($getDataDetailAuthorityProduct as $key => $getDataDetailAuthorityProduct) {
                            $updateRacking = DB::table('rackings')
                                ->where('id_racking', $getDataDetailAuthorityProduct->id_racking)
                                ->where('id', $getDataDetailAuthorityProduct->id_racking_detail)
                                ->where('status', 1)
                                ->update([
                                    'status' => 0,
                                    'updated_by' => Auth::user()->id,
                                    'updated_at' => Carbon::now(),
                                ]);
                        }
                        $deleteAuthorityProduct = DB::table('authority_products')
                            ->where('id', $id)
                            ->delete();
                        $deleteAuthorityProductDetail = DB::table('authority_product_details')
                            ->where('id_authority_product', $id)
                            ->delete();
                        if ($deleteAuthorityProduct || $deleteAuthorityProductDetail) {
                            DB::table('histories')->insert([
                                'name_history' => 'Delete Authority Product',
                                'content_history' => 'Hapus Authority Product Berhasil  - '.$getDataAuthorityProduct->date_authority_product,
                                'alert_history' => 'danger',
                                'action_history' => 'trash',
                                'status' => 1,
                                'created_by' => Auth::user()->id,
                                'created_at' => Carbon::now(),
                                'updated_by' => Auth::user()->id,
                                'updated_at' => Carbon::now(),
                            ]);

                            return json_encode(['code' => 1, 'message' => 'Hapus Authority Product Berhasil']);
                        } else {
                            return json_encode(['code' => 0, 'message' => 'Hapus Authority Product gagal.']);
                        }
                    } else {
                        return json_encode(['code' => 0, 'message' => 'Data Detail Authority Product Masih Ada!']);
                    }
                } elseif ($checkDataAuthrorityProduct) {
                    return json_encode(['code' => 0, 'message' => 'Data Authority Product Ada di Shipment!']);
                }
            } else {
                return redirect()
                    ->back()
                    ->with('danger', 'Akses tidak diijinkan!');
            }
        } elseif ($this->role() == 'redirect') {
            return redirect()
                ->route('dashboard')
                ->with('warning', 'Anda tidak diperbolehkan masuk ke OKKPD!');
        } else {
            Auth::Logout();

            return redirect()
                ->route('auth-login')
                ->with('info', 'Akun Anda tidak diperbolehkan masuk kedalam sistem.');
        }
    }
}
