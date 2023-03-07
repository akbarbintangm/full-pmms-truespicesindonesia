<?php

namespace App\Http\Controllers;

use DataTables;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Str;
use Response;

class ShipmentController extends Controller
{
    public function role()
    {
        if (Auth::user()->role == 'SA' || Auth::user()->role == 'FIN' || Auth::user()->role == 'MO' || Auth::user()->role == 'HRD' || Auth::user()->role == 'AUD' || Auth::user()->role == 'KW' || Auth::user()->role == 'AWH') {
            return 'grant';
        } elseif (Auth::user()->role == 'AP') {
            return 'redirect';
        } elseif (Auth::user()->role == 'KP' || Auth::user()->role == 'SP') {
            return 'redirect';
        } elseif (Auth::user()->role == 'KQC' || Auth::user()->role == 'QC') {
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
            return view('warehouse/shipment', compact('firstName', 'lastName'));
        } elseif ($this->role() == 'redirect') {
            return redirect()
                ->route('dashboard')
                ->with('warning', 'Anda tidak diperbolehkan masuk ke Shipment!');
        } else {
            Auth::Logout();
            return redirect()
                ->route('auth-login')
                ->with('info', 'Akun Anda tidak diperbolehkan masuk kedalam sistem.');
        }
    }

    public function get_count_shipment(Request $request)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $countTotalShipment = DB::table('shipments')
                    ->select('shipments.*')
                    ->where('shipments.status', 0)
                    ->count();
                if ($countTotalShipment) {
                    return json_encode(['code' => 1, 'count' => $countTotalShipment]);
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
                ->with('warning', 'Anda tidak diperbolehkan masuk ke Shipment!');
        } else {
            Auth::Logout();
            return redirect()
                ->route('auth-login')
                ->with('info', 'Akun Anda tidak diperbolehkan masuk kedalam sistem.');
        }

    }

    public function get_goods_name_shipment(Request $request)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $term = trim($request->q);
                if (empty($term)) {
                    $tags = DB::table('racking_details')
                        ->join('ultraviolets', 'ultraviolets.id', 'racking_details.id_ultraviolet')
                        ->join('plug_sample_details', 'plug_sample_details.id', 'racking_details.id_plug_sample_detail')
                        ->select( /* 'racking_details.*',  */'ultraviolets.id', 'plug_sample_details.label_sample_shipment')
                        ->where('racking_details.status', 0)
                        ->groupBy('plug_sample_details.label_sample_shipment')
                        ->get();
                    $tags2 = DB::table('authority_product_details')
                        ->join('ultraviolets', 'ultraviolets.id', 'authority_product_details.id_ultraviolet')
                        ->join('racking_details', 'racking_details.id', 'authority_product_details.id_racking_detail')
                        ->join('plug_sample_details', 'plug_sample_details.id', 'racking_details.id_plug_sample_detail')
                        ->select( /* 'authority_product_details.*',  */'ultraviolets.id', 'plug_sample_details.label_sample_shipment')
                        ->where('authority_product_details.status', 0)
                        ->groupBy('plug_sample_details.label_sample_shipment')
                        ->get();
                    $formatted_tags = [];
                    foreach ($tags as $tag) {
                        $formatted_tags[] = ['id' => $tag->id, 'text' => $tag->label_sample_shipment];
                    }
                    foreach ($tags2 as $tag) {
                        $formatted_tags[] = ['id' => $tag->id, 'text' => $tag->label_sample_shipment];
                    }
                    return response()->json($formatted_tags);
                }
                $tags = DB::table('racking_details')
                    ->join('ultraviolets', 'ultraviolets.id', 'racking_details.id_ultraviolet')
                    ->join('plug_sample_details', 'plug_sample_details.id', 'racking_details.id_plug_sample_detail')
                    ->select( /* 'racking_details.*',  */'ultraviolets.id', 'plug_sample_details.label_sample_shipment')
                    ->where('racking_details.status', 0)
                    ->where('plug_sample_details.label_sample_shipment', 'LIKE', "%$term%")
                    ->groupBy('plug_sample_details.label_sample_shipment')
                    ->get();
                $tags2 = DB::table('authority_product_details')
                    ->join('ultraviolets', 'ultraviolets.id', 'authority_product_details.id_ultraviolet')
                    ->join('racking_details', 'racking_details.id', 'authority_product_details.id_racking_detail')
                    ->join('plug_sample_details', 'plug_sample_details.id', 'racking_details.id_plug_sample_detail')
                    ->select( /* 'authority_product_details.*',  */'ultraviolets.id', 'plug_sample_details.label_sample_shipment')
                    ->where('authority_product_details.status', 0)
                    ->where('plug_sample_details.label_sample_shipment', 'LIKE', "%$term%")
                    ->groupBy('plug_sample_details.label_sample_shipment')
                    ->get();
                $formatted_tags = [];
                foreach ($tags as $tag) {
                    $formatted_tags[] = ['id' => $tag->id, 'text' => $tag->label_sample_shipment];
                }
                foreach ($tags2 as $tag) {
                    $formatted_tags[] = ['id' => $tag->id, 'text' => $tag->label_sample_shipment];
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
                ->with('warning', 'Anda tidak diperbolehkan masuk ke Shipment!');
        } else {
            Auth::Logout();
            return redirect()
                ->route('auth-login')
                ->with('info', 'Akun Anda tidak diperbolehkan masuk kedalam sistem.');
        }

    }

    public function get_all_shipment(Request $request)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $dataShipment = DB::table('shipments')
                    ->join('users as users1', 'users1.id', 'shipments.created_by')
                    ->select('shipments.id', 'shipments.row_excel', 'shipments.date_shipment', 'shipments.reference_number', 'shipments.passport_number', 'shipments.status', 'shipments.created_at', 'users1.name as created_by')
                    ->where('shipments.status', 0);
                return Datatables::of($dataShipment)
                    ->addIndexColumn()
                    ->addColumn('date', function ($row) {
                        $dataShipment['id'] = $row->id;
                        $dataShipment['date_shipment'] = $row->date_shipment;
                        return view('components.warehouse.shipment.date', $dataShipment);
                    })
                    ->addColumn('reference_number', function ($row) {
                        $dataShipment['id'] = $row->id;
                        $dataShipment['reference_number'] = $row->reference_number;
                        return view('components.warehouse.shipment.reference-number', $dataShipment);
                    })
                    ->addColumn('passport_number', function ($row) {
                        $dataShipment['id'] = $row->id;
                        $dataShipment['passport_number'] = $row->passport_number;
                        return view('components.warehouse.shipment.passport-number', $dataShipment);
                    })
                    ->addColumn('status', function ($row) {
                        $dataShipment['id'] = $row->id;
                        $dataShipment['status'] = $row->status;
                        return view('components.warehouse.shipment.status', $dataShipment);
                    })
                    ->addColumn('created', function ($row) {
                        $dataShipment['id'] = $row->id;
                        $dataShipment['created_at'] = $row->created_at;
                        $dataShipment['created_by'] = $row->created_by;
                        return view('components.warehouse.shipment.created', $dataShipment);
                    })
                    ->addColumn('action', function ($row) {
                        $dataShipment['id'] = $row->id;
                        $dataShipment['row_excel'] = $row->row_excel;
                        $dataShipment['date_shipment'] = $row->date_shipment;
                        $dataShipment['reference_number'] = $row->reference_number;
                        $dataShipment['passport_number'] = $row->passport_number;
                        return view('components.warehouse.shipment.action', $dataShipment);
                    })
                    ->rawColumns(['date', 'reference_number', 'passport_number', 'status', 'created', 'action'])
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
                ->with('warning', 'Anda tidak diperbolehkan masuk ke Shipment!');
        } else {
            Auth::Logout();
            return redirect()
                ->route('auth-login')
                ->with('info', 'Akun Anda tidak diperbolehkan masuk kedalam sistem.');
        }

    }

    public function get_history_shipment(Request $request)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $dataShipment = DB::table('shipments')
                    ->join('users as users1', 'users1.id', 'shipments.created_by')
                    ->select('shipments.id', 'shipments.row_excel', 'shipments.date_shipment', 'shipments.reference_number', 'shipments.passport_number', 'shipments.status', 'shipments.created_at', 'users1.name as created_by')
                    ->where('shipments.status', 1);
                return Datatables::of($dataShipment)
                    ->addIndexColumn()
                    ->addColumn('date', function ($row) {
                        $dataShipment['id'] = $row->id;
                        $dataShipment['date_shipment'] = $row->date_shipment;
                        return view('components.warehouse.shipment.date', $dataShipment);
                    })
                    ->addColumn('reference_number', function ($row) {
                        $dataShipment['id'] = $row->id;
                        $dataShipment['reference_number'] = $row->reference_number;
                        return view('components.warehouse.shipment.reference-number', $dataShipment);
                    })
                    ->addColumn('passport_number', function ($row) {
                        $dataShipment['id'] = $row->id;
                        $dataShipment['passport_number'] = $row->passport_number;
                        return view('components.warehouse.shipment.passport-number', $dataShipment);
                    })
                    ->addColumn('status', function ($row) {
                        $dataShipment['id'] = $row->id;
                        $dataShipment['status'] = $row->status;
                        return view('components.warehouse.shipment.status', $dataShipment);
                    })
                    ->addColumn('created', function ($row) {
                        $dataShipment['id'] = $row->id;
                        $dataShipment['created_at'] = $row->created_at;
                        $dataShipment['created_by'] = $row->created_by;
                        return view('components.warehouse.shipment.created', $dataShipment);
                    })
                    ->addColumn('action', function ($row) {
                        $dataShipment['id'] = $row->id;
                        $dataShipment['row_excel'] = $row->row_excel;
                        $dataShipment['date_shipment'] = $row->date_shipment;
                        $dataShipment['reference_number'] = $row->reference_number;
                        $dataShipment['passport_number'] = $row->passport_number;
                        return view('components.warehouse.shipment.action', $dataShipment);
                    })
                    ->rawColumns(['date', 'reference_number', 'passport_number', 'status', 'created', 'action'])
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
                ->with('warning', 'Anda tidak diperbolehkan masuk ke Shipment!');
        } else {
            Auth::Logout();
            return redirect()
                ->route('auth-login')
                ->with('info', 'Akun Anda tidak diperbolehkan masuk kedalam sistem.');
        }

    }

    public function get_today_shipment(Request $request)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $dataShipment = DB::table('shipments')
                    ->join('users as users1', 'users1.id', 'shipments.created_by')
                    ->select('shipments.id', 'shipments.row_excel', 'shipments.date_shipment', 'shipments.reference_number', 'shipments.passport_number', 'shipments.status', 'shipments.created_at', 'users1.name as created_by')
                    ->where('shipments.created_at', '>=', Carbon::now()->today())
                    ->where('shipments.status', 0);
                return Datatables::of($dataShipment)
                    ->addIndexColumn()
                    ->addColumn('date', function ($row) {
                        $dataShipment['id'] = $row->id;
                        $dataShipment['date_shipment'] = $row->date_shipment;
                        return view('components.warehouse.shipment.date', $dataShipment);
                    })
                    ->addColumn('reference_number', function ($row) {
                        $dataShipment['id'] = $row->id;
                        $dataShipment['reference_number'] = $row->reference_number;
                        return view('components.warehouse.shipment.reference-number', $dataShipment);
                    })
                    ->addColumn('passport_number', function ($row) {
                        $dataShipment['id'] = $row->id;
                        $dataShipment['passport_number'] = $row->passport_number;
                        return view('components.warehouse.shipment.passport-number', $dataShipment);
                    })
                    ->addColumn('status', function ($row) {
                        $dataShipment['id'] = $row->id;
                        $dataShipment['status'] = $row->status;
                        return view('components.warehouse.shipment.status', $dataShipment);
                    })
                    ->addColumn('created', function ($row) {
                        $dataShipment['id'] = $row->id;
                        $dataShipment['created_at'] = $row->created_at;
                        $dataShipment['created_by'] = $row->created_by;
                        return view('components.warehouse.shipment.created', $dataShipment);
                    })
                    ->addColumn('action', function ($row) {
                        $dataShipment['id'] = $row->id;
                        $dataShipment['row_excel'] = $row->row_excel;
                        $dataShipment['date_shipment'] = $row->date_shipment;
                        $dataShipment['reference_number'] = $row->reference_number;
                        $dataShipment['passport_number'] = $row->passport_number;
                        return view('components.warehouse.shipment.action', $dataShipment);
                    })
                    ->rawColumns(['date', 'reference_number', 'passport_number', 'status', 'created', 'action'])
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
                ->with('warning', 'Anda tidak diperbolehkan masuk ke Shipment!');
        } else {
            Auth::Logout();
            return redirect()
                ->route('auth-login')
                ->with('info', 'Akun Anda tidak diperbolehkan masuk kedalam sistem.');
        }

    }

    public function get_yesterday_shipment(Request $request)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $dataShipment = DB::table('shipments')
                    ->join('users as users1', 'users1.id', 'shipments.created_by')
                    ->select('shipments.id', 'shipments.row_excel', 'shipments.date_shipment', 'shipments.reference_number', 'shipments.passport_number', 'shipments.status', 'shipments.created_at', 'users1.name as created_by')
                    ->where('shipments.created_at', '>=', Carbon::now()->yesterday())
                    ->where('shipments.status', 0);
                return Datatables::of($dataShipment)
                    ->addIndexColumn()
                    ->addColumn('date', function ($row) {
                        $dataShipment['id'] = $row->id;
                        $dataShipment['date_shipment'] = $row->date_shipment;
                        return view('components.warehouse.shipment.date', $dataShipment);
                    })
                    ->addColumn('reference_number', function ($row) {
                        $dataShipment['id'] = $row->id;
                        $dataShipment['reference_number'] = $row->reference_number;
                        return view('components.warehouse.shipment.reference-number', $dataShipment);
                    })
                    ->addColumn('passport_number', function ($row) {
                        $dataShipment['id'] = $row->id;
                        $dataShipment['passport_number'] = $row->passport_number;
                        return view('components.warehouse.shipment.passport-number', $dataShipment);
                    })
                    ->addColumn('status', function ($row) {
                        $dataShipment['id'] = $row->id;
                        $dataShipment['status'] = $row->status;
                        return view('components.warehouse.shipment.status', $dataShipment);
                    })
                    ->addColumn('created', function ($row) {
                        $dataShipment['id'] = $row->id;
                        $dataShipment['created_at'] = $row->created_at;
                        $dataShipment['created_by'] = $row->created_by;
                        return view('components.warehouse.shipment.created', $dataShipment);
                    })
                    ->addColumn('action', function ($row) {
                        $dataShipment['id'] = $row->id;
                        $dataShipment['row_excel'] = $row->row_excel;
                        $dataShipment['date_shipment'] = $row->date_shipment;
                        $dataShipment['reference_number'] = $row->reference_number;
                        $dataShipment['passport_number'] = $row->passport_number;
                        return view('components.warehouse.shipment.action', $dataShipment);
                    })
                    ->rawColumns(['date', 'reference_number', 'passport_number', 'status', 'created', 'action'])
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
                ->with('warning', 'Anda tidak diperbolehkan masuk ke Shipment!');
        } else {
            Auth::Logout();
            return redirect()
                ->route('auth-login')
                ->with('info', 'Akun Anda tidak diperbolehkan masuk kedalam sistem.');
        }

    }

    public function get_weekly_shipment(Request $request)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $dataShipment = DB::table('shipments')
                    ->join('users as users1', 'users1.id', 'shipments.created_by')
                    ->select('shipments.id', 'shipments.row_excel', 'shipments.date_shipment', 'shipments.reference_number', 'shipments.passport_number', 'shipments.status', 'shipments.created_at', 'users1.name as created_by')
                    ->where('shipments.created_at', [Carbon::now()->startOfWeek(), Carbon::now()->endOfWeek()])
                    ->where('shipments.status', 0);
                return Datatables::of($dataShipment)
                    ->addIndexColumn()
                    ->addColumn('date', function ($row) {
                        $dataShipment['id'] = $row->id;
                        $dataShipment['date_shipment'] = $row->date_shipment;
                        return view('components.warehouse.shipment.date', $dataShipment);
                    })
                    ->addColumn('reference_number', function ($row) {
                        $dataShipment['id'] = $row->id;
                        $dataShipment['reference_number'] = $row->reference_number;
                        return view('components.warehouse.shipment.reference-number', $dataShipment);
                    })
                    ->addColumn('passport_number', function ($row) {
                        $dataShipment['id'] = $row->id;
                        $dataShipment['passport_number'] = $row->passport_number;
                        return view('components.warehouse.shipment.passport-number', $dataShipment);
                    })
                    ->addColumn('status', function ($row) {
                        $dataShipment['id'] = $row->id;
                        $dataShipment['status'] = $row->status;
                        return view('components.warehouse.shipment.status', $dataShipment);
                    })
                    ->addColumn('created', function ($row) {
                        $dataShipment['id'] = $row->id;
                        $dataShipment['created_at'] = $row->created_at;
                        $dataShipment['created_by'] = $row->created_by;
                        return view('components.warehouse.shipment.created', $dataShipment);
                    })
                    ->addColumn('action', function ($row) {
                        $dataShipment['id'] = $row->id;
                        $dataShipment['row_excel'] = $row->row_excel;
                        $dataShipment['date_shipment'] = $row->date_shipment;
                        $dataShipment['reference_number'] = $row->reference_number;
                        $dataShipment['passport_number'] = $row->passport_number;
                        return view('components.warehouse.shipment.action', $dataShipment);
                    })
                    ->rawColumns(['date', 'reference_number', 'passport_number', 'status', 'created', 'action'])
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
                ->with('warning', 'Anda tidak diperbolehkan masuk ke Shipment!');
        } else {
            Auth::Logout();
            return redirect()
                ->route('auth-login')
                ->with('info', 'Akun Anda tidak diperbolehkan masuk kedalam sistem.');
        }

    }

    public function get_monthly_shipment(Request $request)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $dataShipment = DB::table('shipments')
                    ->join('users as users1', 'users1.id', 'shipments.created_by')
                    ->select('shipments.id', 'shipments.row_excel', 'shipments.date_shipment', 'shipments.reference_number', 'shipments.passport_number', 'shipments.status', 'shipments.created_at', 'users1.name as created_by')
                    ->where('shipments.created_at', [Carbon::now()->startOfMonth(), Carbon::now()->endOfMonth()])
                    ->where('shipments.status', 0);
                return Datatables::of($dataShipment)
                    ->addIndexColumn()
                    ->addColumn('date', function ($row) {
                        $dataShipment['id'] = $row->id;
                        $dataShipment['date_shipment'] = $row->date_shipment;
                        return view('components.warehouse.shipment.date', $dataShipment);
                    })
                    ->addColumn('reference_number', function ($row) {
                        $dataShipment['id'] = $row->id;
                        $dataShipment['reference_number'] = $row->reference_number;
                        return view('components.warehouse.shipment.reference-number', $dataShipment);
                    })
                    ->addColumn('passport_number', function ($row) {
                        $dataShipment['id'] = $row->id;
                        $dataShipment['passport_number'] = $row->passport_number;
                        return view('components.warehouse.shipment.passport-number', $dataShipment);
                    })
                    ->addColumn('status', function ($row) {
                        $dataShipment['id'] = $row->id;
                        $dataShipment['status'] = $row->status;
                        return view('components.warehouse.shipment.status', $dataShipment);
                    })
                    ->addColumn('created', function ($row) {
                        $dataShipment['id'] = $row->id;
                        $dataShipment['created_at'] = $row->created_at;
                        $dataShipment['created_by'] = $row->created_by;
                        return view('components.warehouse.shipment.created', $dataShipment);
                    })
                    ->addColumn('action', function ($row) {
                        $dataShipment['id'] = $row->id;
                        $dataShipment['row_excel'] = $row->row_excel;
                        $dataShipment['date_shipment'] = $row->date_shipment;
                        $dataShipment['reference_number'] = $row->reference_number;
                        $dataShipment['passport_number'] = $row->passport_number;
                        return view('components.warehouse.shipment.action', $dataShipment);
                    })
                    ->rawColumns(['date', 'reference_number', 'passport_number', 'status', 'created', 'action'])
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
                ->with('warning', 'Anda tidak diperbolehkan masuk ke Shipment!');
        } else {
            Auth::Logout();
            return redirect()
                ->route('auth-login')
                ->with('info', 'Akun Anda tidak diperbolehkan masuk kedalam sistem.');
        }

    }

    public function add_shipment(Request $request)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $date = date('Y-m-d', strtotime($request['date']));
                $rows = Str::squish($request['rows']);
                $reference = Str::squish($request['reference']);
                $passport = Str::squish($request['passport']);
                $explodedGoodsName = $request['goods_name_shipment'];
                //$explodedGoodsName = explode(',', $goodsName);
                $explodedGoodsQuantity = $request['goods_quantity_shipment'];
                //$explodedGoodsQuantity = explode(',', $goodsQuantity);
                if ($date != null || $rows != null || $reference != null || $passport != null) {
                    $addShipment = DB::table('shipments')->insertGetId([
                        'row_excel' => $rows,
                        'date_shipment' => $date,
                        'reference_number' => $reference,
                        'passport_number' => $passport,
                        'status' => 0,
                        'created_by' => Auth::user()->id,
                        'created_at' => Carbon::now(),
                        'updated_by' => Auth::user()->id,
                        'updated_at' => Carbon::now(),
                    ]);
                    if (array_key_exists(9, $explodedGoodsName)) {
                        $updateShipment = DB::table('shipments')
                            ->where('id', $addShipment)
                            ->update([
                                'id_product_1' => $explodedGoodsName[0],
                                'total_product_1' => $explodedGoodsQuantity[0],
                                'id_product_2' => $explodedGoodsName[1],
                                'total_product_2' => $explodedGoodsQuantity[1],
                                'id_product_3' => $explodedGoodsName[2],
                                'total_product_3' => $explodedGoodsQuantity[2],
                                'id_product_4' => $explodedGoodsName[3],
                                'total_product_4' => $explodedGoodsQuantity[3],
                                'id_product_5' => $explodedGoodsName[4],
                                'total_product_5' => $explodedGoodsQuantity[4],
                                'id_product_6' => $explodedGoodsName[5],
                                'total_product_6' => $explodedGoodsQuantity[5],
                                'id_product_7' => $explodedGoodsName[6],
                                'total_product_7' => $explodedGoodsQuantity[6],
                                'id_product_8' => $explodedGoodsName[7],
                                'total_product_8' => $explodedGoodsQuantity[7],
                                'id_product_9' => $explodedGoodsName[8],
                                'total_product_9' => $explodedGoodsQuantity[8],
                                'id_product_10' => $explodedGoodsName[9],
                                'total_product_10' => $explodedGoodsQuantity[9],
                            ]);
                    } elseif (array_key_exists(8, $explodedGoodsName)) {
                        $updateShipment = DB::table('shipments')
                            ->where('id', $addShipment)
                            ->update([
                                'id_product_1' => $explodedGoodsName[0],
                                'total_product_1' => $explodedGoodsQuantity[0],
                                'id_product_2' => $explodedGoodsName[1],
                                'total_product_2' => $explodedGoodsQuantity[1],
                                'id_product_3' => $explodedGoodsName[2],
                                'total_product_3' => $explodedGoodsQuantity[2],
                                'id_product_4' => $explodedGoodsName[3],
                                'total_product_4' => $explodedGoodsQuantity[3],
                                'id_product_5' => $explodedGoodsName[4],
                                'total_product_5' => $explodedGoodsQuantity[4],
                                'id_product_6' => $explodedGoodsName[5],
                                'total_product_6' => $explodedGoodsQuantity[5],
                                'id_product_7' => $explodedGoodsName[6],
                                'total_product_7' => $explodedGoodsQuantity[6],
                                'id_product_8' => $explodedGoodsName[7],
                                'total_product_8' => $explodedGoodsQuantity[7],
                                'id_product_9' => $explodedGoodsName[8],
                                'total_product_9' => $explodedGoodsQuantity[8],
                            ]);
                    } elseif (array_key_exists(7, $explodedGoodsName)) {
                        $updateShipment = DB::table('shipments')
                            ->where('id', $addShipment)
                            ->update([
                                'id_product_1' => $explodedGoodsName[0],
                                'total_product_1' => $explodedGoodsQuantity[0],
                                'id_product_2' => $explodedGoodsName[1],
                                'total_product_2' => $explodedGoodsQuantity[1],
                                'id_product_3' => $explodedGoodsName[2],
                                'total_product_3' => $explodedGoodsQuantity[2],
                                'id_product_4' => $explodedGoodsName[3],
                                'total_product_4' => $explodedGoodsQuantity[3],
                                'id_product_5' => $explodedGoodsName[4],
                                'total_product_5' => $explodedGoodsQuantity[4],
                                'id_product_6' => $explodedGoodsName[5],
                                'total_product_6' => $explodedGoodsQuantity[5],
                                'id_product_7' => $explodedGoodsName[6],
                                'total_product_7' => $explodedGoodsQuantity[6],
                                'id_product_8' => $explodedGoodsName[7],
                                'total_product_8' => $explodedGoodsQuantity[7],
                            ]);
                    } elseif (array_key_exists(6, $explodedGoodsName)) {
                        $updateShipment = DB::table('shipments')
                            ->where('id', $addShipment)
                            ->update([
                                'id_product_1' => $explodedGoodsName[0],
                                'total_product_1' => $explodedGoodsQuantity[0],
                                'id_product_2' => $explodedGoodsName[1],
                                'total_product_2' => $explodedGoodsQuantity[1],
                                'id_product_3' => $explodedGoodsName[2],
                                'total_product_3' => $explodedGoodsQuantity[2],
                                'id_product_4' => $explodedGoodsName[3],
                                'total_product_4' => $explodedGoodsQuantity[3],
                                'id_product_5' => $explodedGoodsName[4],
                                'total_product_5' => $explodedGoodsQuantity[4],
                                'id_product_6' => $explodedGoodsName[5],
                                'total_product_6' => $explodedGoodsQuantity[5],
                                'id_product_7' => $explodedGoodsName[6],
                                'total_product_7' => $explodedGoodsQuantity[6],
                            ]);
                    } elseif (array_key_exists(5, $explodedGoodsName)) {
                        $updateShipment = DB::table('shipments')
                            ->where('id', $addShipment)
                            ->update([
                                'id_product_1' => $explodedGoodsName[0],
                                'total_product_1' => $explodedGoodsQuantity[0],
                                'id_product_2' => $explodedGoodsName[1],
                                'total_product_2' => $explodedGoodsQuantity[1],
                                'id_product_3' => $explodedGoodsName[2],
                                'total_product_3' => $explodedGoodsQuantity[2],
                                'id_product_4' => $explodedGoodsName[3],
                                'total_product_4' => $explodedGoodsQuantity[3],
                                'id_product_5' => $explodedGoodsName[4],
                                'total_product_5' => $explodedGoodsQuantity[4],
                                'id_product_6' => $explodedGoodsName[5],
                                'total_product_6' => $explodedGoodsQuantity[5],
                            ]);
                    } elseif (array_key_exists(4, $explodedGoodsName)) {
                        $updateShipment = DB::table('shipments')
                            ->where('id', $addShipment)
                            ->update([
                                'id_product_1' => $explodedGoodsName[0],
                                'total_product_1' => $explodedGoodsQuantity[0],
                                'id_product_2' => $explodedGoodsName[1],
                                'total_product_2' => $explodedGoodsQuantity[1],
                                'id_product_3' => $explodedGoodsName[2],
                                'total_product_3' => $explodedGoodsQuantity[2],
                                'id_product_4' => $explodedGoodsName[3],
                                'total_product_4' => $explodedGoodsQuantity[3],
                                'id_product_5' => $explodedGoodsName[4],
                                'total_product_5' => $explodedGoodsQuantity[4],
                            ]);
                    } elseif (array_key_exists(3, $explodedGoodsName)) {
                        $updateShipment = DB::table('shipments')
                            ->where('id', $addShipment)
                            ->update([
                                'id_product_1' => $explodedGoodsName[0],
                                'total_product_1' => $explodedGoodsQuantity[0],
                                'id_product_2' => $explodedGoodsName[1],
                                'total_product_2' => $explodedGoodsQuantity[1],
                                'id_product_3' => $explodedGoodsName[2],
                                'total_product_3' => $explodedGoodsQuantity[2],
                                'id_product_4' => $explodedGoodsName[3],
                                'total_product_4' => $explodedGoodsQuantity[3],
                            ]);
                    } elseif (array_key_exists(2, $explodedGoodsName)) {
                        $updateShipment = DB::table('shipments')
                            ->where('id', $addShipment)
                            ->update([
                                'id_product_1' => $explodedGoodsName[0],
                                'total_product_1' => $explodedGoodsQuantity[0],
                                'id_product_2' => $explodedGoodsName[1],
                                'total_product_2' => $explodedGoodsQuantity[1],
                                'id_product_3' => $explodedGoodsName[2],
                                'total_product_3' => $explodedGoodsQuantity[2],
                            ]);
                    } elseif (array_key_exists(1, $explodedGoodsName)) {
                        $updateShipment = DB::table('shipments')
                            ->where('id', $addShipment)
                            ->update([
                                'id_product_1' => $explodedGoodsName[0],
                                'total_product_1' => $explodedGoodsQuantity[0],
                                'id_product_2' => $explodedGoodsName[1],
                                'total_product_2' => $explodedGoodsQuantity[1],
                            ]);
                    } elseif (array_key_exists(0, $explodedGoodsName)) {
                        $updateShipment = DB::table('shipments')
                            ->where('id', $addShipment)
                            ->update([
                                'id_product_1' => $explodedGoodsName[0],
                                'total_product_1' => $explodedGoodsQuantity[0],
                            ]);
                    } else {
                    }
                    if ($addShipment) {
                        DB::table('histories')->insert([
                            'name_history' => 'Save Shipment',
                            'content_history' => 'Simpan Shipment Berhasil - ' . $date . ' - ' . $reference . ' - ' . $passport,
                            'alert_history' => 'success',
                            'action_history' => 'plus',
                            'status' => 1,
                            'created_by' => Auth::user()->id,
                            'created_at' => Carbon::now(),
                            'updated_by' => Auth::user()->id,
                            'updated_at' => Carbon::now(),
                        ]);
                        return json_encode(['code' => 1, 'message' => 'Simpan Shipment Berhasil']);
                    } else {
                        return json_encode(['code' => 0, 'message' => 'Simpan Shipment gagal.']);
                    }
                } else {
                    return json_encode(['code' => 0, 'message' => 'Input Shipment tidak boleh kosong.']);
                }
            } else {
                return redirect()
                    ->back()
                    ->with('danger', 'Akses tidak diijinkan!');
            }
        } elseif ($this->role() == 'redirect') {
            return redirect()
                ->route('dashboard')
                ->with('warning', 'Anda tidak diperbolehkan masuk ke Shipment!');
        } else {
            Auth::Logout();
            return redirect()
                ->route('auth-login')
                ->with('info', 'Akun Anda tidak diperbolehkan masuk kedalam sistem.');
        }

    }

    public function update_shipment(Request $request, $id)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $date = date('Y-m-d', strtotime($request['date']));
                $rows = Str::squish($request['rows']);
                $passport = Str::squish($request['passport']);
                if ($date != null || $rows != null || $passport != null) {
                    $updateShipment = DB::table('shipments')
                        ->where('id', $id)
                        ->update([
                            'row_excel' => $rows,
                            'date_shipment' => $date,
                            'passport_number' => $passport,
                            'updated_by' => Auth::user()->id,
                            'updated_at' => Carbon::now(),
                        ]);
                    if ($updateShipment) {
                        $getDataShipment = DB::table('shipments')
                            ->where('id', $id)
                            ->select('*')
                            ->first();
                        DB::table('histories')->insert([
                            'name_history' => 'Update Shipment',
                            'content_history' => 'Update Shipment Berhasil - ' . $getDataShipment->date_shipment . ' - ' . $getDataShipment->reference_number . ' - ' . $getDataShipment->passport_number,
                            'alert_history' => 'warning',
                            'action_history' => 'edit',
                            'status' => 1,
                            'created_by' => Auth::user()->id,
                            'created_at' => Carbon::now(),
                            'updated_by' => Auth::user()->id,
                            'updated_at' => Carbon::now(),
                        ]);
                        return json_encode(['code' => 1, 'message' => 'Update Shipment Berhasil']);
                    } else {
                        return json_encode(['code' => 0, 'message' => 'Update Shipment gagal.']);
                    }
                } else {
                    return json_encode(['code' => 0, 'message' => 'Input Shipment tidak boleh kosong.']);
                }
            } else {
                return redirect()
                    ->back()
                    ->with('danger', 'Akses tidak diijinkan!');
            }
        } elseif ($this->role() == 'redirect') {
            return redirect()
                ->route('dashboard')
                ->with('warning', 'Anda tidak diperbolehkan masuk ke Shipment!');
        } else {
            Auth::Logout();
            return redirect()
                ->route('auth-login')
                ->with('info', 'Akun Anda tidak diperbolehkan masuk kedalam sistem.');
        }

    }

    public function destroy_shipment(Request $request, $id)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $checkDataDetail = DB::table('shipment_details')
                    ->where('id_shipment', $id)
                    ->select('*')
                    ->first();
                if (!$checkDataDetail) {
                    $getDataShipment = DB::table('shipments')
                        ->select('*')
                        ->where('id', $id)
                        ->first();
                    $getDataDetailShipment = DB::table('shipment_details')
                        ->join('shipments', 'shipments.id', 'shipment_details.id_shipment')
                        ->select('*')
                        ->where('id_shipment', $id)
                        ->get();
                    foreach ($getDataDetailShipment as $key => $getDataDetailShipment) {
                        $updateAuthorityProduct = DB::table('authority_product_details')
                            ->where('id_authority_product', $getDataDetailShipment->id_authority_product)
                            ->where('id', $getDataDetailShipment->id_authority_product_detail)
                            ->where('status', 1)
                            ->update([
                                'status' => 0,
                                'updated_by' => Auth::user()->id,
                                'updated_at' => Carbon::now(),
                            ]);
                        $updateRacking = DB::table('rackings')
                            ->where('id_racking', $getDataDetailShipment->id_racking)
                            ->where('id', $getDataDetailShipment->id_racking_detail)
                            ->where('status', 2)
                            ->update([
                                'status' => 0,
                                'updated_by' => Auth::user()->id,
                                'updated_at' => Carbon::now(),
                            ]);
                    }
                    $deleteShipment = DB::table('shipments')
                        ->where('id', $id)
                        ->delete();
                    $deleteShipmentDetail = DB::table('shipment_details')
                        ->where('id_shipment', $id)
                        ->delete();
                    if ($deleteShipment || $deleteShipmentDetail) {
                        DB::table('histories')->insert([
                            'name_history' => 'Delete Shipment',
                            'content_history' => 'Hapus Shipment Berhasil  - ' . $getDataShipment->date_shipment . ' - ' . $getDataShipment->reference_number . ' - ' . $getDataShipment->passport_number,
                            'alert_history' => 'danger',
                            'action_history' => 'trash',
                            'status' => 1,
                            'created_by' => Auth::user()->id,
                            'created_at' => Carbon::now(),
                            'updated_by' => Auth::user()->id,
                            'updated_at' => Carbon::now(),
                        ]);
                        return json_encode(['code' => 1, 'message' => 'Hapus Shipment Berhasil']);
                    } else {
                        return json_encode(['code' => 0, 'message' => 'Hapus Shipment gagal.']);
                    }
                } else {
                    return json_encode(['code' => 0, 'message' => 'Data Detail Shipment Masih Ada!']);
                }
            } else {
                return redirect()
                    ->back()
                    ->with('danger', 'Akses tidak diijinkan!');
            }
        } elseif ($this->role() == 'redirect') {
            return redirect()
                ->route('dashboard')
                ->with('warning', 'Anda tidak diperbolehkan masuk ke Shipment!');
        } else {
            Auth::Logout();
            return redirect()
                ->route('auth-login')
                ->with('info', 'Akun Anda tidak diperbolehkan masuk kedalam sistem.');
        }

    }
}
