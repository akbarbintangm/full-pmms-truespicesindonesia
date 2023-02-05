<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;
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

class AuthorityProductController extends Controller
{
    public function index()
    {
        $initialsName = Auth::user()->name;
        $name_array = explode(' ', trim($initialsName));
        $firstName = $name_array[0];
        $lastName = $name_array[count($name_array) - 1];
        return view('warehouse/authority-product', compact('firstName', 'lastName'));
    }

    public function get_count_authority_product(Request $request)
    {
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
    }

    public function get_all_authority_product(Request $request)
    {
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
    }

    public function get_history_authority_product(Request $request)
    {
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
                    $dataAuthorityProduct['status'] = $row->status;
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
    }

    public function get_today_authority_product(Request $request)
    {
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
                    $dataAuthorityProduct['status'] = $row->status;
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
    }

    public function get_yesterday_authority_product(Request $request)
    {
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
                    $dataAuthorityProduct['status'] = $row->status;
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
    }

    public function get_weekly_authority_product(Request $request)
    {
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
                    $dataAuthorityProduct['status'] = $row->status;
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
    }

    public function get_monthly_authority_product(Request $request)
    {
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
                    $dataAuthorityProduct['status'] = $row->status;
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
    }

    public function add_authority_product(Request $request)
    {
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
                        'content_history' => 'Simpan Authority Product Berhasil - ' . $date,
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
    }

    public function update_authority_product(Request $request, $id)
    {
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
                        'content_history' => 'Update Authority Product Berhasil - ' . $getDataAuthorityProduct->date_authority_product,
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
    }

    public function destroy_authority_product(Request $request, $id)
    {
        if ($request->ajax()) {
            $checkDataAuthrorityProduct = DB::table('shipment_details')
                ->where('id_authority_product', $id)
                ->select('*')
                ->first();
            if (!$checkDataAuthrorityProduct) {
                $checkDataDetail = DB::table('authority_product_details')
                    ->where('id_authority_product', $id)
                    ->select('*')
                    ->first();
                if (!$checkDataDetail) {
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
                            'content_history' => 'Hapus Authority Product Berhasil  - ' . $getDataAuthorityProduct->date_authority_product,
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
    }
}
