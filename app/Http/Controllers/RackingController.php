<?php

namespace App\Http\Controllers;

use DataTables;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Str;

class RackingController extends Controller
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

            return view('warehouse/racking', compact('firstName', 'lastName'));
        } elseif ($this->role() == 'redirect') {
            return redirect()
                ->route('dashboard')
                ->with('warning', 'Anda tidak diperbolehkan masuk ke Racking!');
        } else {
            Auth::Logout();

            return redirect()
                ->route('auth-login')
                ->with('info', 'Akun Anda tidak diperbolehkan masuk kedalam sistem.');
        }
    }

    public function get_all_finish_goods_racking(Request $request)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $dataArrayCarouselFinish = [];
                $dataArrayCarouselFinish = array_fill_keys(array_keys($dataArrayCarouselFinish), 0);
                $dataHome = DB::table('racking_details')
                    ->join('rackings', 'rackings.id', 'racking_details.id_racking')
                    ->join('plug_sample_details', 'plug_sample_details.id', 'racking_details.id_plug_sample_detail')
                    ->join('pallet_productions', 'pallet_productions.id', 'rackings.id_pallet_production')
                    ->join('pallet_warehouses', 'pallet_warehouses.id', 'rackings.id_pallet_warehouse')
                    ->whereNot('racking_details.status', [1, 2])
                    ->select('rackings.id', 'rackings.id_pallet_production', 'rackings.id_pallet_warehouse', 'plug_sample_details.label_sample', 'plug_sample_details.label_sample_short', 'pallet_warehouses.pallet_code as rack_code', 'pallet_productions.pallet_code as pallet_code', 'racking_details.created_at')
                    // ->groupBy('rackings.id_pallet_production')
                    // ->groupBy('rackings.id_pallet_warehouse')
                    ->groupBy('plug_sample_details.label_sample_short')
                    ->get();
                if ($dataHome) {
                    foreach ($dataHome as $keys => $dataHome) {
                        $getDataForCarousel = DB::table('racking_details')
                            ->join('plug_sample_details', 'plug_sample_details.id', 'racking_details.id_plug_sample_detail')
                            ->whereNot('racking_details.status', [1, 2])
                            ->where('plug_sample_details.label_sample_short', $dataHome->label_sample_short);
                        $countTotalSack = $getDataForCarousel->select('plug_sample_details.label_sample_short')->count('plug_sample_details.label_sample_short');
                        $countTotalWeight = null;
                        $getDataDetailRacking = $getDataForCarousel->select('racking_details.*')->get();
                        $getFirstDetailRacking = $getDataForCarousel->select('racking_details.*')->first();
                        $getDetailShareLines = DB::table('ultraviolets')
                            ->join('share_lines', 'share_lines.id', 'ultraviolets.id_share_line')
                            ->join('labels', 'labels.id', 'share_lines.id_label')
                            ->join('raw_materials', 'raw_materials.id', 'labels.id_bahan_baku')
                            ->join('suppliers', 'suppliers.id', 'labels.id_supplier')
                            ->where('ultraviolets.id', $getFirstDetailRacking->id_ultraviolet)
                            ->select('raw_materials.kode_bahan_baku', 'raw_materials.nama_bahan_baku', 'suppliers.kode_supplier', 'suppliers.nama_supplier')
                            ->first();
                        $getDetailMixLabel = DB::table('ultraviolets')
                            ->join('share_lines', 'share_lines.id', 'ultraviolets.id_share_line')
                            ->where('ultraviolets.id', $getFirstDetailRacking->id_ultraviolet)
                            ->whereNotNull('ultraviolets.id_plug_sample')
                            ->select('ultraviolets.*')
                            ->first();
                        if ($getDetailShareLines) {
                            $codeRaw = $getDetailShareLines->kode_bahan_baku;
                            $nameRaw = $getDetailShareLines->nama_bahan_baku;
                            $codeSupplier = $getDetailShareLines->kode_supplier;
                            $nameSupplier = $getDetailShareLines->nama_supplier;
                        } elseif ($getDetailMixLabel) {
                            $getDetailMixLabel->label_ultraviolet;
                            $replaceLabel = str_replace(['/'], '.', $codeProduct);
                            $explodedLabel = explode('.', $replaceLabel);
                            $codeRaw = $getDetailMixLabel->produk_bahan_baku;
                            $nameRaw = $explodedLabel[1];
                            $codeSupplier = 'MIX';
                            $nameSupplier = 'Mix';
                        } else {
                            $codeRaw = null;
                            $nameRaw = null;
                            $codeSupplier = null;
                            $nameSupplier = null;
                        }
                        foreach ($getDataDetailRacking as $key => $getDataDetailRacking) {
                            if ($getDataDetailRacking->id_rapid_test_detail != null) {
                                $dataRapidDetails = DB::table('rapid_test_details')
                                    ->join('plug_sample_details', 'plug_sample_details.id', 'rapid_test_details.id_plug_sample_detail')
                                    ->where('rapid_test_details.id', $getDataDetailRacking->id_rapid_test_detail)
                                    ->select('rapid_test_details.*')
                                    ->first();
                                if ($dataRapidDetails->sack_weight_after_reprocess != null) {
                                    $countTotalWeight += $dataRapidDetails->sack_weight_after_reprocess;
                                } else {
                                    $countTotalWeight += $dataRapidDetails->sack_weight;
                                }
                            } else {
                                $countTotalWeight += DB::table('plug_sample_details')
                                    ->where('plug_sample_details.id', $getDataDetailRacking->id_plug_sample_detail)
                                    ->pluck('plug_sample_details.hasil_sampel')
                                    ->first();
                            }
                        }
                        array_push($dataArrayCarouselFinish, [
                            'index' => $keys + 1,
                            'label' => $dataHome->label_sample_short,
                            'code_raw' => $codeRaw,
                            'name_raw' => $nameRaw,
                            'code_supplier' => $codeSupplier,
                            'name_supplier' => $nameSupplier,
                            'created' => date('l, d F Y', strtotime($dataHome->created_at)),
                            'total_sack' => $countTotalSack,
                            'total_weight' => $countTotalWeight,
                            'code' => 1,
                        ]);
                    }
                } else {
                    array_push($dataArrayCarouselFinish, [
                        'index' => 1,
                        'label' => null,
                        'code_raw' => null,
                        'name_raw' => null,
                        'code_supplier' => null,
                        'name_supplier' => null,
                        'created' => null,
                        'total_sack' => null,
                        'total_weight' => null,
                        'code' => 0,
                    ]);
                }

                return json_encode($dataArrayCarouselFinish);
            } else {
                return redirect()
                    ->back()
                    ->with('danger', 'Akses tidak diijinkan!');
            }
        } elseif ($this->role() == 'redirect') {
            return redirect()
                ->route('dashboard')
                ->with('warning', 'Anda tidak diperbolehkan masuk ke Racking!');
        } else {
            Auth::Logout();

            return redirect()
                ->route('auth-login')
                ->with('info', 'Akun Anda tidak diperbolehkan masuk kedalam sistem.');
        }
    }

    public function get_count_racking(Request $request)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $countTotalRacking = DB::table('rackings')
                    ->select('rackings.*')
                    ->where('rackings.status', 0)
                    ->count();
                if ($countTotalRacking) {
                    return json_encode(['code' => 1, 'count' => $countTotalRacking]);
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
                ->with('warning', 'Anda tidak diperbolehkan masuk ke Racking!');
        } else {
            Auth::Logout();

            return redirect()
                ->route('auth-login')
                ->with('info', 'Akun Anda tidak diperbolehkan masuk kedalam sistem.');
        }
    }

    public function get_sack_racking(Request $request)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $countTotalRacking = DB::table('racking_details')
                    ->join('rackings', 'rackings.id', 'racking_details.id_racking')
                    ->select('racking_details.*')
                    ->where('rackings.status', 0)
                    ->count();
                if ($countTotalRacking) {
                    return json_encode(['code' => 1, 'count' => $countTotalRacking]);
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
                ->with('warning', 'Anda tidak diperbolehkan masuk ke Racking!');
        } else {
            Auth::Logout();

            return redirect()
                ->route('auth-login')
                ->with('info', 'Akun Anda tidak diperbolehkan masuk kedalam sistem.');
        }
    }

    public function get_weight_racking(Request $request)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $dataRackingDetails = DB::table('racking_details')
                    ->select('*')
                    ->get();
                $countTotalRacking = null;
                foreach ($dataRackingDetails as $key => $dataRackingDetails) {
                    if ($dataRackingDetails->id_rapid_test_detail == null || $dataRackingDetails->id_rapid_test == null) {
                        $countTotalRacking += DB::table('plug_sample_details')
                            ->join('racking_details', 'racking_details.id_plug_sample_detail', 'plug_sample_details.id')
                            ->join('rackings', 'rackings.id', 'racking_details.id_racking')
                            ->where('plug_sample_details.id', $dataRackingDetails->id_plug_sample_detail)
                            ->where('rackings.status', 0)
                            ->pluck('plug_sample_details.hasil_sampel')
                            ->first();
                    } else {
                        $dataRapidDetails = DB::table('rapid_test_details')
                            ->join('racking_details', 'racking_details.id_rapid_test_detail', 'rapid_test_details.id')
                            ->join('rackings', 'rackings.id', 'racking_details.id_racking')
                            ->join('plug_sample_details', 'plug_sample_details.id', 'rapid_test_details.id_plug_sample_detail')
                            ->where('rapid_test_details.id', $dataRackingDetails->id_rapid_test_detail)
                            ->where('rapid_test_details.id_rapid_test', $dataRackingDetails->id_rapid_test)
                            ->where('rackings.status', 0)
                            ->select('rapid_test_details.*')
                            ->first();
                        if ($dataRapidDetails) {
                            if ($dataRapidDetails->sack_weight_after_reprocess == null || $dataRapidDetails->sack_weight_after_reprocess == '') {
                                $countTotalRacking += $dataRapidDetails->sack_weight;
                            } else {
                                $countTotalRacking += $dataRapidDetails->sack_weight_after_reprocess;
                            }
                        } else {
                            $countTotalRacking += 0;
                        }
                    }
                }
                if ($countTotalRacking) {
                    return json_encode(['code' => 1, 'count' => number_format($countTotalRacking, 2)]);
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
                ->with('warning', 'Anda tidak diperbolehkan masuk ke Racking!');
        } else {
            Auth::Logout();

            return redirect()
                ->route('auth-login')
                ->with('info', 'Akun Anda tidak diperbolehkan masuk kedalam sistem.');
        }
    }

    public function get_pallet_racking(Request $request)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $term = trim($request->q);
                if (empty($term)) {
                    $tags = DB::table('pallet_productions')
                        ->select('pallet_productions.*')
                        ->where('pallet_productions.status_racking', 1)
                        ->whereNot('pallet_productions.status_racking', 0)
                        ->get();
                    $formatted_tags = [];
                    foreach ($tags as $tag) {
                        $formatted_tags[] = ['id' => $tag->id, 'text' => $tag->pallet_code];
                    }

                    return response()->json($formatted_tags);
                }
                $tags = DB::table('pallet_productions')
                    ->select('pallet_productions.*')
                    ->where('pallet_productions.status_racking', 1)
                    ->whereNot('pallet_productions.status_racking', 0)
                    ->where('pallet_productions.pallet_code', 'LIKE', "%$term%")
                    ->orWhere('pallet_productions.pallet_code_barcode', 'LIKE', "%$term%")
                    ->where('pallet_productions.status_racking', 1)
                    ->whereNot('pallet_productions.status_racking', 0)
                    ->get();
                $formatted_tags = [];
                foreach ($tags as $tag) {
                    $formatted_tags[] = ['id' => $tag->id, 'text' => $tag->pallet_code];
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
                ->with('warning', 'Anda tidak diperbolehkan masuk ke Racking!');
        } else {
            Auth::Logout();

            return redirect()
                ->route('auth-login')
                ->with('info', 'Akun Anda tidak diperbolehkan masuk kedalam sistem.');
        }
    }

    public function get_pallet_warehouse_racking(Request $request)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $term = trim($request->q);
                if (empty($term)) {
                    $tags = DB::table('pallet_warehouses')
                        ->select('pallet_warehouses.*')
                        ->where('pallet_warehouses.status_racking', 1)
                        ->whereNot('pallet_warehouses.status_racking', 0)
                        ->get();
                    $formatted_tags = [];
                    foreach ($tags as $tag) {
                        $formatted_tags[] = ['id' => $tag->id, 'text' => $tag->pallet_code];
                    }

                    return response()->json($formatted_tags);
                }
                $tags = DB::table('pallet_warehouses')
                    ->select('pallet_warehouses.*')
                    ->where('pallet_warehouses.status_racking', 1)
                    ->whereNot('pallet_warehouses.status_racking', 0)
                    ->where('pallet_warehouses.pallet_code', 'LIKE', "%$term%")
                    ->orWhere('pallet_warehouses.pallet_code_barcode', 'LIKE', "%$term%")
                    ->where('pallet_warehouses.status_racking', 1)
                    ->whereNot('pallet_warehouses.status_racking', 0)
                    ->get();
                $formatted_tags = [];
                foreach ($tags as $tag) {
                    $formatted_tags[] = ['id' => $tag->id, 'text' => $tag->pallet_code];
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
                ->with('warning', 'Anda tidak diperbolehkan masuk ke Racking!');
        } else {
            Auth::Logout();

            return redirect()
                ->route('auth-login')
                ->with('info', 'Akun Anda tidak diperbolehkan masuk kedalam sistem.');
        }
    }

    public function get_search_racking(Request $request)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $dataLabelRequest = $request['data_label'];
                $dataLabel = Str::squish(Str::upper($dataLabelRequest));
                $explodedDataLabel = str_replace(['.'], '', $dataLabel);
                $dataArrayDetailRacking = [];
                $dataArrayDetailRacking = array_fill_keys(array_keys($dataArrayDetailRacking), 0);
                if ($dataLabelRequest != null || $dataLabelRequest != '' || $dataLabelRequest != ' ' || $dataLabelRequest != '%20') {
                    $dataDetailRacking = DB::table('racking_details')
                        ->join('rackings', 'rackings.id', 'racking_details.id_racking')
                        ->join('users as users1', 'users1.id', 'rackings.created_by')
                        ->join('plug_sample_details', 'plug_sample_details.id', 'racking_details.id_plug_sample_detail')
                        ->join('pallet_productions', 'pallet_productions.id', 'rackings.id_pallet_production')
                        ->join('pallet_warehouses', 'pallet_warehouses.id', 'rackings.id_pallet_warehouse')
                        ->select('rackings.id', 'rackings.id_pallet_production', 'rackings.id_pallet_warehouse', 'plug_sample_details.label_sample', 'plug_sample_details.label_sample_short', 'pallet_warehouses.pallet_code as rack_code', 'pallet_productions.pallet_code as pallet_code', 'racking_details.created_at', 'users1.name as created_by', DB::raw('MAX(racking_details.created_at) as latest_created_at'), DB::raw('MAX(racking_details.id_racking) as latest_id_racking'))
                        ->orderBy('racking_details.created_at', 'DESC')
                        ->latest('latest_created_at')
                        ->latest('racking_details.created_at')
                        ->groupBy('racking_details.id_plug_sample_detail')
                        ->where('plug_sample_details.label_sample_short', 'LIKE', "%$dataLabel%")
                        ->orWhere('plug_sample_details.label_sample_short_barcode', 'LIKE', "%$explodedDataLabel%")
                        ->orWhere('plug_sample_details.label_sample', 'LIKE', "%$dataLabel%")
                        ->orWhere('plug_sample_details.label_sample_barcode', 'LIKE', "%$explodedDataLabel%")
                        ->get();
                    if ($dataDetailRacking) {
                        foreach ($dataDetailRacking as $key => $dataDetailRacking) {
                            $dataReturnDetailRacking['id'] = $dataDetailRacking->latest_id_racking;
                            $dataReturnDetailRacking['label'] = $dataDetailRacking->label_sample;
                            $dataReturnDetailRacking['rack_code'] = $dataDetailRacking->rack_code;
                            $dataReturnDetailRacking['pallet_code'] = $dataDetailRacking->pallet_code;
                            $dataReturnDetailRacking['created_at'] = $dataDetailRacking->latest_created_at;
                            $dataReturnDetailRacking['created_by'] = $dataDetailRacking->created_by;
                            $dataReturnDetailRacking['total'] = DB::table('racking_details')
                                ->join('plug_sample_details', 'plug_sample_details.id', 'racking_details.id_plug_sample_detail')
                                ->join('rackings', 'rackings.id', 'racking_details.id_racking')
                                ->where('racking_details.id_racking', $dataDetailRacking->id)
                                ->where('rackings.id_pallet_production', $dataDetailRacking->id_pallet_production)
                                ->where('rackings.id_pallet_warehouse', $dataDetailRacking->id_pallet_warehouse)
                                ->where('plug_sample_details.label_sample_short', 'LIKE', "%$dataLabel%")
                                ->orWhere('plug_sample_details.label_sample_short_barcode', 'LIKE', "%$explodedDataLabel%")
                                ->orWhere('plug_sample_details.label_sample', 'LIKE', "%$dataLabel%")
                                ->orWhere('plug_sample_details.label_sample_barcode', 'LIKE', "%$explodedDataLabel%")
                                ->count();
                            $label = View::make('components.warehouse.racking.label', $dataReturnDetailRacking);
                            $rack = View::make('components.warehouse.racking.rack', $dataReturnDetailRacking);
                            $pallet = View::make('components.warehouse.racking.pallet', $dataReturnDetailRacking);
                            $total = View::make('components.warehouse.racking.total', $dataReturnDetailRacking);
                            $created = View::make('components.warehouse.racking.created', $dataReturnDetailRacking);
                            $action = View::make('components.warehouse.racking.button-go', $dataReturnDetailRacking);
                            array_push($dataArrayDetailRacking, [
                                'label' => "$label",
                                'rack' => "$rack",
                                'pallet' => "$pallet",
                                'total' => "$total",
                                'created' => "$created",
                                'action' => "$action",
                                'code' => 1,
                            ]);
                        }
                    } else {
                        array_push($dataArrayDetailRacking, [
                            'label' => null,
                            'rack' => null,
                            'pallet' => null,
                            'total' => null,
                            'created' => null,
                            'action' => null,
                            'code' => 0,
                        ]);
                    }
                } else {
                    array_push($dataArrayDetailRacking, [
                        'label' => null,
                        'rack' => null,
                        'pallet' => null,
                        'total' => null,
                        'created' => null,
                        'action' => null,
                        'code' => 0,
                    ]);
                }

                return json_encode($dataArrayDetailRacking);
            } else {
                return redirect()
                    ->back()
                    ->with('danger', 'Akses tidak diijinkan!');
            }
        } elseif ($this->role() == 'redirect') {
            return redirect()
                ->route('dashboard')
                ->with('warning', 'Anda tidak diperbolehkan masuk ke Racking!');
        } else {
            Auth::Logout();

            return redirect()
                ->route('auth-login')
                ->with('info', 'Akun Anda tidak diperbolehkan masuk kedalam sistem.');
        }
    }

    public function get_all_racking(Request $request)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $dataRacking = DB::table('rackings')
                    ->join('users as users1', 'users1.id', 'rackings.created_by')
                    ->join('pallet_productions', 'pallet_productions.id', 'rackings.id_pallet_production')
                    ->join('pallet_warehouses', 'pallet_warehouses.id', 'rackings.id_pallet_warehouse')
                    ->select('rackings.id', 'rackings.date_movement', 'rackings.status', 'pallet_warehouses.pallet_code as rack_code', 'pallet_productions.pallet_code as pallet_code', 'rackings.created_at', 'users1.name as created_by')
                    ->where('rackings.status', 0)
                    ->orderBy('rackings.created_at', 'ASC');

                return Datatables::of($dataRacking)
                    ->addIndexColumn()
                    ->addColumn('rack', function ($row) {
                        $dataRacking['id'] = $row->id;
                        $dataRacking['rack_code'] = $row->rack_code;

                        return view('components.warehouse.racking.rack', $dataRacking);
                    })
                    ->addColumn('pallet', function ($row) {
                        $dataRacking['id'] = $row->id;
                        $dataRacking['pallet_code'] = $row->pallet_code;

                        return view('components.warehouse.racking.pallet', $dataRacking);
                    })
                    ->addColumn('total', function ($row) {
                        $dataRacking['id'] = $row->id;
                        $dataRacking['total'] = DB::table('racking_details')
                            ->select('racking_details.*')
                            ->where('racking_details.id_racking', $row->id)
                            ->count();

                        return view('components.warehouse.racking.total', $dataRacking);
                    })
                    ->addColumn('date', function ($row) {
                        $dataRacking['id'] = $row->id;
                        $dataRacking['date_movement'] = $row->date_movement;

                        return view('components.warehouse.racking.date', $dataRacking);
                    })
                    ->addColumn('created', function ($row) {
                        $dataRacking['id'] = $row->id;
                        $dataRacking['created_at'] = $row->created_at;
                        $dataRacking['created_by'] = $row->created_by;

                        return view('components.warehouse.racking.created', $dataRacking);
                    })
                    ->addColumn('action', function ($row) {
                        $dataRacking['id'] = $row->id;
                        $dataRacking['pallet_code'] = $row->pallet_code;
                        $dataRacking['rack_code'] = $row->rack_code;
                        $dataRacking['date_movement'] = $row->date_movement;

                        return view('components.warehouse.racking.action', $dataRacking);
                    })
                    ->rawColumns(['pallet', 'total', 'created', 'action'])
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
                ->with('warning', 'Anda tidak diperbolehkan masuk ke Racking!');
        } else {
            Auth::Logout();

            return redirect()
                ->route('auth-login')
                ->with('info', 'Akun Anda tidak diperbolehkan masuk kedalam sistem.');
        }
    }

    public function get_history_racking(Request $request)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $dataRacking = DB::table('rackings')
                    ->join('users as users1', 'users1.id', 'rackings.created_by')
                    ->join('pallet_productions', 'pallet_productions.id', 'rackings.id_pallet_production')
                    ->join('pallet_warehouses', 'pallet_warehouses.id', 'rackings.id_pallet_warehouse')
                    ->select('rackings.id', 'rackings.date_movement', 'rackings.status', 'pallet_warehouses.pallet_code as rack_code', 'pallet_productions.pallet_code as pallet_code', 'rackings.created_at', 'users1.name as created_by')
                    ->where('rackings.status', 1);

                return Datatables::of($dataRacking)
                    ->addIndexColumn()
                    ->addColumn('rack', function ($row) {
                        $dataRacking['id'] = $row->id;
                        $dataRacking['rack_code'] = $row->rack_code;

                        return view('components.warehouse.racking.rack', $dataRacking);
                    })
                    ->addColumn('pallet', function ($row) {
                        $dataRacking['id'] = $row->id;
                        $dataRacking['pallet_code'] = $row->pallet_code;

                        return view('components.warehouse.racking.pallet', $dataRacking);
                    })
                    ->addColumn('total', function ($row) {
                        $dataRacking['id'] = $row->id;
                        $dataRacking['total'] = DB::table('racking_details')
                            ->select('racking_details.*')
                            ->where('racking_details.id_racking', $row->id)
                            ->count();

                        return view('components.warehouse.racking.total', $dataRacking);
                    })
                    ->addColumn('date', function ($row) {
                        $dataRacking['id'] = $row->id;
                        $dataRacking['date_movement'] = $row->date_movement;

                        return view('components.warehouse.racking.date', $dataRacking);
                    })
                    ->addColumn('created', function ($row) {
                        $dataRacking['id'] = $row->id;
                        $dataRacking['created_at'] = $row->created_at;
                        $dataRacking['created_by'] = $row->created_by;

                        return view('components.warehouse.racking.created', $dataRacking);
                    })
                    ->addColumn('action', function ($row) {
                        $dataRacking['id'] = $row->id;
                        $dataRacking['pallet_code'] = $row->pallet_code;
                        $dataRacking['rack_code'] = $row->rack_code;
                        $dataRacking['date_movement'] = $row->date_movement;

                        return view('components.warehouse.racking.action', $dataRacking);
                    })
                    ->rawColumns(['pallet', 'total', 'created', 'action'])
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
                ->with('warning', 'Anda tidak diperbolehkan masuk ke Racking!');
        } else {
            Auth::Logout();

            return redirect()
                ->route('auth-login')
                ->with('info', 'Akun Anda tidak diperbolehkan masuk kedalam sistem.');
        }
    }

    public function get_today_racking(Request $request)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $dataRacking = DB::table('rackings')
                    ->join('users as users1', 'users1.id', 'rackings.created_by')
                    ->join('pallet_productions', 'pallet_productions.id', 'rackings.id_pallet_production')
                    ->join('pallet_warehouses', 'pallet_warehouses.id', 'rackings.id_pallet_warehouse')
                    ->select('rackings.id', 'rackings.date_movement', 'rackings.status', 'pallet_warehouses.pallet_code as rack_code', 'pallet_productions.pallet_code as pallet_code', 'rackings.created_at', 'users1.name as created_by')
                    ->where('rackings.created_at', '>=', Carbon::now()->today())
                    ->where('rackings.status', 0);

                return Datatables::of($dataRacking)
                    ->addIndexColumn()
                    ->addColumn('rack', function ($row) {
                        $dataRacking['id'] = $row->id;
                        $dataRacking['rack_code'] = $row->rack_code;

                        return view('components.warehouse.racking.rack', $dataRacking);
                    })
                    ->addColumn('pallet', function ($row) {
                        $dataRacking['id'] = $row->id;
                        $dataRacking['pallet_code'] = $row->pallet_code;

                        return view('components.warehouse.racking.pallet', $dataRacking);
                    })
                    ->addColumn('total', function ($row) {
                        $dataRacking['id'] = $row->id;
                        $dataRacking['total'] = DB::table('racking_details')
                            ->select('racking_details.*')
                            ->where('racking_details.id_racking', $row->id)
                            ->count();

                        return view('components.warehouse.racking.total', $dataRacking);
                    })
                    ->addColumn('date', function ($row) {
                        $dataRacking['id'] = $row->id;
                        $dataRacking['date_movement'] = $row->date_movement;

                        return view('components.warehouse.racking.date', $dataRacking);
                    })
                    ->addColumn('created', function ($row) {
                        $dataRacking['id'] = $row->id;
                        $dataRacking['created_at'] = $row->created_at;
                        $dataRacking['created_by'] = $row->created_by;

                        return view('components.warehouse.racking.created', $dataRacking);
                    })
                    ->addColumn('action', function ($row) {
                        $dataRacking['id'] = $row->id;
                        $dataRacking['pallet_code'] = $row->pallet_code;
                        $dataRacking['rack_code'] = $row->rack_code;
                        $dataRacking['date_movement'] = $row->date_movement;

                        return view('components.warehouse.racking.action', $dataRacking);
                    })
                    ->rawColumns(['pallet', 'total', 'created', 'action'])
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
                ->with('warning', 'Anda tidak diperbolehkan masuk ke Racking!');
        } else {
            Auth::Logout();

            return redirect()
                ->route('auth-login')
                ->with('info', 'Akun Anda tidak diperbolehkan masuk kedalam sistem.');
        }
    }

    public function get_yesterday_racking(Request $request)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $dataRacking = DB::table('rackings')
                    ->join('users as users1', 'users1.id', 'rackings.created_by')
                    ->join('pallet_productions', 'pallet_productions.id', 'rackings.id_pallet_production')
                    ->join('pallet_warehouses', 'pallet_warehouses.id', 'rackings.id_pallet_warehouse')
                    ->select('rackings.id', 'rackings.date_movement', 'rackings.status', 'pallet_warehouses.pallet_code as rack_code', 'pallet_productions.pallet_code as pallet_code', 'rackings.created_at', 'users1.name as created_by')
                    ->where('rackings.created_at', '>=', Carbon::now()->yesterday())
                    ->where('rackings.status', 0);

                return Datatables::of($dataRacking)
                    ->addIndexColumn()
                    ->addColumn('rack', function ($row) {
                        $dataRacking['id'] = $row->id;
                        $dataRacking['rack_code'] = $row->rack_code;

                        return view('components.warehouse.racking.rack', $dataRacking);
                    })
                    ->addColumn('pallet', function ($row) {
                        $dataRacking['id'] = $row->id;
                        $dataRacking['pallet_code'] = $row->pallet_code;

                        return view('components.warehouse.racking.pallet', $dataRacking);
                    })
                    ->addColumn('total', function ($row) {
                        $dataRacking['id'] = $row->id;
                        $dataRacking['total'] = DB::table('racking_details')
                            ->select('racking_details.*')
                            ->where('racking_details.id_racking', $row->id)
                            ->count();

                        return view('components.warehouse.racking.total', $dataRacking);
                    })
                    ->addColumn('date', function ($row) {
                        $dataRacking['id'] = $row->id;
                        $dataRacking['date_movement'] = $row->date_movement;

                        return view('components.warehouse.racking.date', $dataRacking);
                    })
                    ->addColumn('created', function ($row) {
                        $dataRacking['id'] = $row->id;
                        $dataRacking['created_at'] = $row->created_at;
                        $dataRacking['created_by'] = $row->created_by;

                        return view('components.warehouse.racking.created', $dataRacking);
                    })
                    ->addColumn('action', function ($row) {
                        $dataRacking['id'] = $row->id;
                        $dataRacking['pallet_code'] = $row->pallet_code;
                        $dataRacking['rack_code'] = $row->rack_code;
                        $dataRacking['date_movement'] = $row->date_movement;

                        return view('components.warehouse.racking.action', $dataRacking);
                    })
                    ->rawColumns(['pallet', 'total', 'created', 'action'])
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
                ->with('warning', 'Anda tidak diperbolehkan masuk ke Racking!');
        } else {
            Auth::Logout();

            return redirect()
                ->route('auth-login')
                ->with('info', 'Akun Anda tidak diperbolehkan masuk kedalam sistem.');
        }
    }

    public function get_weekly_racking(Request $request)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $dataRacking = DB::table('rackings')
                    ->join('users as users1', 'users1.id', 'rackings.created_by')
                    ->join('pallet_productions', 'pallet_productions.id', 'rackings.id_pallet_production')
                    ->join('pallet_warehouses', 'pallet_warehouses.id', 'rackings.id_pallet_warehouse')
                    ->select('rackings.id', 'rackings.date_movement', 'rackings.status', 'pallet_warehouses.pallet_code as rack_code', 'pallet_productions.pallet_code as pallet_code', 'rackings.created_at', 'users1.name as created_by')
                    ->where('rackings.created_at', [Carbon::now()->startOfWeek(), Carbon::now()->endOfWeek()])
                    ->where('rackings.status', 0);

                return Datatables::of($dataRacking)
                    ->addIndexColumn()
                    ->addColumn('rack', function ($row) {
                        $dataRacking['id'] = $row->id;
                        $dataRacking['rack_code'] = $row->rack_code;

                        return view('components.warehouse.racking.rack', $dataRacking);
                    })
                    ->addColumn('pallet', function ($row) {
                        $dataRacking['id'] = $row->id;
                        $dataRacking['pallet_code'] = $row->pallet_code;

                        return view('components.warehouse.racking.pallet', $dataRacking);
                    })
                    ->addColumn('total', function ($row) {
                        $dataRacking['id'] = $row->id;
                        $dataRacking['total'] = DB::table('racking_details')
                            ->select('racking_details.*')
                            ->where('racking_details.id_racking', $row->id)
                            ->count();

                        return view('components.warehouse.racking.total', $dataRacking);
                    })
                    ->addColumn('date', function ($row) {
                        $dataRacking['id'] = $row->id;
                        $dataRacking['date_movement'] = $row->date_movement;

                        return view('components.warehouse.racking.date', $dataRacking);
                    })
                    ->addColumn('created', function ($row) {
                        $dataRacking['id'] = $row->id;
                        $dataRacking['created_at'] = $row->created_at;
                        $dataRacking['created_by'] = $row->created_by;

                        return view('components.warehouse.racking.created', $dataRacking);
                    })
                    ->addColumn('action', function ($row) {
                        $dataRacking['id'] = $row->id;
                        $dataRacking['pallet_code'] = $row->pallet_code;
                        $dataRacking['rack_code'] = $row->rack_code;
                        $dataRacking['date_movement'] = $row->date_movement;

                        return view('components.warehouse.racking.action', $dataRacking);
                    })
                    ->rawColumns(['pallet', 'total', 'created', 'action'])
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
                ->with('warning', 'Anda tidak diperbolehkan masuk ke Racking!');
        } else {
            Auth::Logout();

            return redirect()
                ->route('auth-login')
                ->with('info', 'Akun Anda tidak diperbolehkan masuk kedalam sistem.');
        }
    }

    public function get_monthly_racking(Request $request)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $dataRacking = DB::table('rackings')
                    ->join('users as users1', 'users1.id', 'rackings.created_by')
                    ->join('pallet_productions', 'pallet_productions.id', 'rackings.id_pallet_production')
                    ->join('pallet_warehouses', 'pallet_warehouses.id', 'rackings.id_pallet_warehouse')
                    ->select('rackings.id', 'rackings.date_movement', 'rackings.status', 'pallet_warehouses.pallet_code as rack_code', 'pallet_productions.pallet_code as pallet_code', 'rackings.created_at', 'users1.name as created_by')
                    ->where('rackings.created_at', [Carbon::now()->startOfMonth(), Carbon::now()->endOfMonth()])
                    ->where('rackings.status', 0);

                return Datatables::of($dataRacking)
                    ->addIndexColumn()
                    ->addColumn('rack', function ($row) {
                        $dataRacking['id'] = $row->id;
                        $dataRacking['rack_code'] = $row->rack_code;

                        return view('components.warehouse.racking.rack', $dataRacking);
                    })
                    ->addColumn('pallet', function ($row) {
                        $dataRacking['id'] = $row->id;
                        $dataRacking['pallet_code'] = $row->pallet_code;

                        return view('components.warehouse.racking.pallet', $dataRacking);
                    })
                    ->addColumn('total', function ($row) {
                        $dataRacking['id'] = $row->id;
                        $dataRacking['total'] = DB::table('racking_details')
                            ->select('racking_details.*')
                            ->where('racking_details.id_racking', $row->id)
                            ->count();

                        return view('components.warehouse.racking.total', $dataRacking);
                    })
                    ->addColumn('date', function ($row) {
                        $dataRacking['id'] = $row->id;
                        $dataRacking['date_movement'] = $row->date_movement;

                        return view('components.warehouse.racking.date', $dataRacking);
                    })
                    ->addColumn('created', function ($row) {
                        $dataRacking['id'] = $row->id;
                        $dataRacking['created_at'] = $row->created_at;
                        $dataRacking['created_by'] = $row->created_by;

                        return view('components.warehouse.racking.created', $dataRacking);
                    })
                    ->addColumn('action', function ($row) {
                        $dataRacking['id'] = $row->id;
                        $dataRacking['pallet_code'] = $row->pallet_code;
                        $dataRacking['rack_code'] = $row->rack_code;
                        $dataRacking['date_movement'] = $row->date_movement;

                        return view('components.warehouse.racking.action', $dataRacking);
                    })
                    ->rawColumns(['pallet', 'total', 'created', 'action'])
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
                ->with('warning', 'Anda tidak diperbolehkan masuk ke Racking!');
        } else {
            Auth::Logout();

            return redirect()
                ->route('auth-login')
                ->with('info', 'Akun Anda tidak diperbolehkan masuk kedalam sistem.');
        }
    }

    public function add_racking(Request $request)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $pallet = $request['pallet'];
                $rack = $request['rack'];
                $date = date('Y-m-d', strtotime($request['date']));
                $getPalletCode = DB::table('pallet_productions')
                    ->select('pallet_productions.*')
                    ->where('pallet_productions.id', $pallet)
                    ->select('*')
                    ->first();
                $getRackCode = DB::table('pallet_warehouses')
                    ->select('pallet_warehouses.*')
                    ->where('pallet_warehouses.id', $rack)
                    ->select('*')
                    ->first();
                if ($pallet != null) {
                    $addRacking = DB::table('rackings')->insertGetId([
                        'id_pallet_production' => $pallet,
                        'id_pallet_warehouse' => $rack,
                        'date_movement' => $date,
                        'status' => 0,
                        'created_by' => Auth::user()->id,
                        'created_at' => Carbon::now(),
                        'updated_by' => Auth::user()->id,
                        'updated_at' => Carbon::now(),
                    ]);
                    if ($addRacking) {
                        $updatePallet = DB::table('pallet_productions')
                            ->where('id', $pallet)
                            ->update([
                                'status_racking' => 0,
                                'updated_by' => Auth::user()->id,
                                'updated_at' => Carbon::now(),
                            ]);
                        $updateRack = DB::table('pallet_warehouses')
                            ->where('id', $rack)
                            ->update([
                                'status_racking' => 0,
                                'updated_by' => Auth::user()->id,
                                'updated_at' => Carbon::now(),
                            ]);
                        DB::table('histories')->insert([
                            'name_history' => 'Save Racking',
                            'content_history' => 'Simpan Racking Berhasil - '.$getPalletCode->pallet_code.' - '.$getRackCode->pallet_code,
                            'alert_history' => 'success',
                            'action_history' => 'plus',
                            'status' => 1,
                            'created_by' => Auth::user()->id,
                            'created_at' => Carbon::now(),
                            'updated_by' => Auth::user()->id,
                            'updated_at' => Carbon::now(),
                        ]);

                        return json_encode(['code' => 1, 'message' => 'Simpan Racking Berhasil']);
                    } else {
                        return json_encode(['code' => 0, 'message' => 'Simpan Racking gagal.']);
                    }
                } else {
                    return json_encode(['code' => 0, 'message' => 'Input Racking tidak boleh kosong.']);
                }
            } else {
                return redirect()
                    ->back()
                    ->with('danger', 'Akses tidak diijinkan!');
            }
        } elseif ($this->role() == 'redirect') {
            return redirect()
                ->route('dashboard')
                ->with('warning', 'Anda tidak diperbolehkan masuk ke Racking!');
        } else {
            Auth::Logout();

            return redirect()
                ->route('auth-login')
                ->with('info', 'Akun Anda tidak diperbolehkan masuk kedalam sistem.');
        }
    }

    public function update_racking(Request $request, $id)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $pallet = $request['pallet'];
                $rack = $request['rack'];
                $date = date('Y-m-d', strtotime($request['date']));
                $getPalletCode = DB::table('pallet_productions')
                    ->select('pallet_productions.*')
                    ->where('pallet_productions.id', $pallet)
                    ->select('*')
                    ->first();
                $getRackCode = DB::table('pallet_warehouses')
                    ->select('pallet_warehouses.*')
                    ->where('pallet_warehouses.id', $rack)
                    ->select('*')
                    ->first();
                if ($pallet != null) {
                    $getDataRacking = DB::table('rackings')
                        ->where('id', $id)
                        ->select('*')
                        ->first();
                    $updatePalletFromRacking = DB::table('pallet_productions')
                        ->where('id', $getDataRacking->id_pallet_production)
                        ->update([
                            'status_racking' => 1,
                            'updated_by' => Auth::user()->id,
                            'updated_at' => Carbon::now(),
                        ]);
                    $updatePallet = DB::table('pallet_productions')
                        ->where('id', $pallet)
                        ->update([
                            'status_racking' => 0,
                            'updated_by' => Auth::user()->id,
                            'updated_at' => Carbon::now(),
                        ]);
                    $updateRackFromRacking = DB::table('pallet_warehouses')
                        ->where('id', $getDataRacking->id_pallet_warehouse)
                        ->update([
                            'status_racking' => 1,
                            'updated_by' => Auth::user()->id,
                            'updated_at' => Carbon::now(),
                        ]);
                    $updateRack = DB::table('pallet_warehouses')
                        ->where('id', $rack)
                        ->update([
                            'status_racking' => 0,
                            'updated_by' => Auth::user()->id,
                            'updated_at' => Carbon::now(),
                        ]);
                    $updateRacking = DB::table('rackings')
                        ->where('id', $id)
                        ->update([
                            'id_pallet_production' => $pallet,
                            'id_pallet_warehouse' => $rack,
                            'date_movement' => $date,
                            'updated_by' => Auth::user()->id,
                            'updated_at' => Carbon::now(),
                        ]);
                    if ($updateRacking) {
                        DB::table('histories')->insert([
                            'name_history' => 'Update Racking',
                            'content_history' => 'Update Racking Berhasil - '.$getPalletCode->pallet_code.' - '.$getRackCode->pallet_code,
                            'alert_history' => 'warning',
                            'action_history' => 'edit',
                            'status' => 1,
                            'created_by' => Auth::user()->id,
                            'created_at' => Carbon::now(),
                            'updated_by' => Auth::user()->id,
                            'updated_at' => Carbon::now(),
                        ]);

                        return json_encode(['code' => 1, 'message' => 'Update Racking Berhasil']);
                    } else {
                        return json_encode(['code' => 0, 'message' => 'Update Racking gagal.']);
                    }
                } else {
                    return json_encode(['code' => 0, 'message' => 'Input Racking tidak boleh kosong.']);
                }
            } else {
                return redirect()
                    ->back()
                    ->with('danger', 'Akses tidak diijinkan!');
            }
        } elseif ($this->role() == 'redirect') {
            return redirect()
                ->route('dashboard')
                ->with('warning', 'Anda tidak diperbolehkan masuk ke Racking!');
        } else {
            Auth::Logout();

            return redirect()
                ->route('auth-login')
                ->with('info', 'Akun Anda tidak diperbolehkan masuk kedalam sistem.');
        }
    }

    public function destroy_racking(Request $request, $id)
    {
        if ($this->role() == 'grant') {
            if ($request->ajax()) {
                $checkDataAuthrorityProduct = DB::table('authority_product_details')
                    ->where('id_racking', $id)
                    ->select('*')
                    ->first();
                if (! $checkDataAuthrorityProduct) {
                    $checkDataDetail = DB::table('racking_details')
                        ->where('id_racking', $id)
                        ->select('*')
                        ->first();
                    if (! $checkDataDetail) {
                        $getDataRacking = DB::table('rackings')
                            ->join('pallet_productions', 'pallet_productions.id', 'rackings.id_pallet_production')
                            ->join('pallet_warehouses', 'pallet_warehouses.id', 'rackings.id_pallet_warehouse')
                            ->select('rackings.*', 'pallet_productions.pallet_code as pallet_code', 'pallet_warehouses.pallet_code as rack_code')
                            ->where('rackings.id', $id)
                            ->first();
                        $updatePalletFromRacking = DB::table('pallet_productions')
                            ->where('id', $getDataRacking->id_pallet_production)
                            ->update([
                                'status_racking' => 1,
                                'updated_by' => Auth::user()->id,
                                'updated_at' => Carbon::now(),
                            ]);
                        $updateRackFromRacking = DB::table('pallet_warehouses')
                            ->where('id', $getDataRacking->id_pallet_warehouse)
                            ->update([
                                'status_racking' => 1,
                                'updated_by' => Auth::user()->id,
                                'updated_at' => Carbon::now(),
                            ]);
                        $getDataDetailRacking = DB::table('racking_details')
                            ->join('rackings', 'rackings.id', 'racking_details.id_racking')
                            ->select('*')
                            ->where('id_racking', $id)
                            ->get();
                        foreach ($getDataDetailRacking as $key => $getDataDetailRacking) {
                            $updateRapidTest = DB::table('rapid_test_details')
                                ->where('id_rapid_test', $getDataDetailRacking->id_rapid_test)
                                ->where('id', $getDataDetailRacking->id_rapid_test_detail)
                                ->where('status', 1)
                                ->update([
                                    'status' => 0,
                                    'updated_by' => Auth::user()->id,
                                    'updated_at' => Carbon::now(),
                                ]);
                            $updateMetalDetector = DB::table('metal_detector_details')
                                ->where('id_metal_detector', $getDataDetailRacking->id_metal_detector)
                                ->where('id', $getDataDetailRacking->id_metal_detector_detail)
                                ->where('status', 2)
                                ->update([
                                    'status' => 0,
                                    'updated_by' => Auth::user()->id,
                                    'updated_at' => Carbon::now(),
                                ]);
                        }
                        $deleteRacking = DB::table('rackings')
                            ->where('id', $id)
                            ->delete();
                        $deleteRackingDetail = DB::table('racking_details')
                            ->where('id_racking', $id)
                            ->delete();
                        if ($deleteRacking || $deleteRackingDetail) {
                            DB::table('histories')->insert([
                                'name_history' => 'Delete Racking',
                                'content_history' => 'Hapus Racking Berhasil  - '.$getDataRacking->pallet_code.' - '.$getDataRacking->rack_code,
                                'alert_history' => 'danger',
                                'action_history' => 'trash',
                                'status' => 1,
                                'created_by' => Auth::user()->id,
                                'created_at' => Carbon::now(),
                                'updated_by' => Auth::user()->id,
                                'updated_at' => Carbon::now(),
                            ]);

                            return json_encode(['code' => 1, 'message' => 'Hapus Racking Berhasil']);
                        } else {
                            return json_encode(['code' => 0, 'message' => 'Hapus Racking gagal.']);
                        }
                    } else {
                        return json_encode(['code' => 0, 'message' => 'Data Detail Racking Masih Ada!']);
                    }
                } elseif ($checkDataAuthrorityProduct) {
                    return json_encode(['code' => 0, 'message' => 'Data Racking Ada di OKKPD!']);
                }
            } else {
                return redirect()
                    ->back()
                    ->with('danger', 'Akses tidak diijinkan!');
            }
        } elseif ($this->role() == 'redirect') {
            return redirect()
                ->route('dashboard')
                ->with('warning', 'Anda tidak diperbolehkan masuk ke Racking!');
        } else {
            Auth::Logout();

            return redirect()
                ->route('auth-login')
                ->with('info', 'Akun Anda tidak diperbolehkan masuk kedalam sistem.');
        }
    }
}
