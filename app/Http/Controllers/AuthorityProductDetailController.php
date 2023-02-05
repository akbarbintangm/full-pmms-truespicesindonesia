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

class AuthorityProductDetailController extends Controller
{
    public function index(Request $request, $id)
    {
        $initialsName = Auth::user()->name;
        $name_array = explode(' ', trim($initialsName));
        $firstName = $name_array[0];
        $lastName = $name_array[count($name_array) - 1];
        $dataAuthorityProduct = DB::table('authority_products')
            ->join('users as users1', 'users1.id', 'authority_products.created_by')
            ->select('authority_products.*', 'users1.name as created_by')
            ->where('authority_products.id', $id)
            ->first();
        $dataDetailAuthorityProduct = DB::table('authority_product_details')
            ->select('authority_product_details.*')
            ->where('authority_product_details.id_authority_product', $id)
            ->first();
        return view('warehouse/detail-authority-product', compact('firstName', 'lastName', 'dataAuthorityProduct', 'dataDetailAuthorityProduct'));
    }

    public function get_count_sack_detail_authority_product(Request $request, $id)
    {
        if ($request->ajax()) {
            $countTotalAuthorityProduct = DB::table('authority_product_details')
                ->select('authority_product_details.*')
                ->where('authority_product_details.id_authority_product', $id)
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

    public function get_count_pallet_detail_authority_product(Request $request, $id)
    {
        if ($request->ajax()) {
            $countTotalPalletAuthorityProduct = DB::table('authority_product_details')
                ->join('racking_details', 'racking_details.id', 'authority_product_details.id_racking_detail')
                ->select('racking_details.id_pallet_production')
                ->where('authority_product_details.id_authority_product', $id)
                ->groupBy('racking_details.id_pallet_production')
                ->count();
            if ($countTotalPalletAuthorityProduct) {
                return json_encode(['code' => 1, 'count' => $countTotalPalletAuthorityProduct]);
            } else {
                return json_encode(['code' => 0, 'count' => '0']);
            }
        } else {
            return redirect()
                ->back()
                ->with('danger', 'Akses tidak diijinkan!');
        }
    }

    public function get_racking_detail_authority_product(Request $request, $id)
    {
        if ($request->ajax()) {
            $term = trim($request->q);
            if (empty($term)) {
                $tags = DB::table('rackings')
                    ->join('pallet_productions', 'pallet_productions.id', 'rackings.id_pallet_production')
                    ->join('pallet_warehouses', 'pallet_warehouses.id', 'rackings.id_pallet_warehouse')
                    ->select('rackings.id', 'pallet_warehouses.pallet_code as rack_code', 'pallet_productions.pallet_code as pallet_code')
                    ->where('rackings.status', 0)
                    ->get();
                $formatted_tags = [];
                foreach ($tags as $tag) {
                    $checkEmptyDetailRackings = DB::table('racking_details')
                        ->where('racking_details.id_racking', $tag->id)
                        ->select('racking_details.*')
                        ->first();
                    if (!$checkEmptyDetailRackings) {
                        $formatted_tags[] = ['id' => $tag->id, 'text' => $tag->rack_code . ' - ' . $tag->pallet_code];
                    }
                }
                return response()->json($formatted_tags);
            }
            $tags = DB::table('rackings')
                ->join('pallet_productions', 'pallet_productions.id', 'rackings.id_pallet_production')
                ->join('pallet_warehouses', 'pallet_warehouses.id', 'rackings.id_pallet_warehouse')
                ->select('rackings.id', 'pallet_warehouses.pallet_code as rack_code', 'pallet_productions.pallet_code as pallet_code')
                ->where('rackings.status', 0)
                ->where('pallet_warehouses.pallet_code', 'LIKE', "%$term%")
                ->orWhere('pallet_warehouses.pallet_code_barcode', 'LIKE', "%$term%")
                ->orWhere('pallet_productions.pallet_code', 'LIKE', "%$term%")
                ->orWhere('pallet_productions.pallet_code_barcode', 'LIKE', "%$term%")
                ->get();
            $formatted_tags = [];
            foreach ($tags as $tag) {
                $checkEmptyDetailRackings = DB::table('racking_details')
                    ->where('racking_details.id_racking', $tag->id)
                    ->select('racking_details.*')
                    ->first();
                if (!$checkEmptyDetailRackings) {
                    $formatted_tags[] = ['id' => $tag->id, 'text' => $tag->rack_code . ' - ' . $tag->pallet_code];
                }
            }
            return response()->json($formatted_tags);
        } else {
            return redirect()
                ->back()
                ->with('danger', 'Akses tidak diijinkan!');
        }
    }

    public function save_racking_detail_authority_product(Request $request, $id)
    {
        if ($request->ajax()) {
            $palletData = str_replace('-', ',', $pid);
            $arrayPalletData = explode(',', $palletData);
            $rackData = str_replace('-', ',', $rid);
            $arrayRackData = explode(',', $rackData);
            $checkRequestDataPallet = $request['data_pallet'];
            $checkRequestDataRack = $request['data_rack'];
            if ($checkRequestDataPallet != null || $checkRequestDataRack != null) {
                foreach ($arrayPalletData as $key => $arrayPalletData) {
                    /* $updateRackinginAuthorityProduct = DB::table('racking_details')
                        ->where('id_pallet_production', $arrayPalletData)
                        //->where('id_racking', $arrayRackData[$key])
                        ->where('status', 1)
                        ->update([
                            'status' => 0,
                            'updated_by' => Auth::user()->id,
                            'updated_at' => Carbon::now(),
                        ]); */
                    $getDataDetailAuthorityProduct = DB::table('authority_product_details')
                        ->join('plug_sample_details', 'plug_sample_details.id', 'authority_product_details.id_plug_sample_detail')
                        ->join('rackings', 'rackings.id', 'authority_product_details.id_racking')
                        ->join('racking_details', 'racking_details.id', 'authority_product_details.id_racking_detail')
                        ->join('pallet_productions', 'pallet_productions.id', 'rackings.id_pallet_production')
                        ->where('authority_product_details.id_authority_product', $id)
                        ->where('racking_details.id_pallet_production', $arrayPalletData)
                        //->where('racking_details.id_racking', $arrayRackData[$key])
                        ->select('pallet_productions.pallet_code', 'rackings_details.id_racking', 'racking_details.id_pallet_production', 'authority_product_details.id_authority_product', 'authority_product_details.id', 'authority_product_details.status', 'authority_product_details.status_sack', 'authority_product_details.status_move', 'authority_product_details.id_plug_sample_detail', 'authority_product_details.id_rapid_test_detail', 'rackings.id_pallet_production', 'plug_sample_details.label_sample', 'plug_sample_details.hasil_sampel')
                        ->first();
                    if ($updateRapidTestInPallet) {
                        DB::table('histories')->insert([
                            'name_history' => 'Delete Detail Authority Product',
                            'content_history' => 'Hapus Detail OKKPD Berhasil - ' . $getDataDetailAuthorityProduct->label_sample,
                            'alert_history' => 'danger',
                            'action_history' => 'trash',
                            'status' => 1,
                            'created_by' => Auth::user()->id,
                            'created_at' => Carbon::now(),
                            'updated_by' => Auth::user()->id,
                            'updated_at' => Carbon::now(),
                        ]);
                        $deleteDataDetailAuthorityProduct = DB::table('authority_product_details')
                            ->join('racking_details', 'racking_details.id', 'authority_product_details.id_racking_detail')
                            ->where('racking_details.id_pallet_production', $arrayPalletData)
                            //->where('racking_details.id_racking', $arrayRackData[$key])
                            ->update([
                                'authority_product_details.status_move' => 1,
                                'authority_product_details.updated_by' => Auth::user()->id,
                                'authority_product_details.updated_at' => Carbon::now(),
                            ]);
                    }
                }
                return json_encode(['code' => 1, 'message' => 'Hapus OKKPD berhasil!']);
            } else {
                return json_encode(['code' => 0, 'message' => 'Hapus OKKPD gagal!']);
            }
        } else {
            return redirect()
                ->back()
                ->with('danger', 'Akses tidak diijinkan!');
        }
    }

    public function all_detail_authority_product(Request $request, $id)
    {
        if ($request->ajax()) {
            $dataDetailAuthorityProduct = DB::table('authority_product_details')
                ->join('plug_sample_details', 'plug_sample_details.id', 'authority_product_details.id_plug_sample_detail')
                ->join('rackings', 'rackings.id', 'authority_product_details.id_racking')
                ->join('racking_details', 'racking_details.id', 'authority_product_details.id_racking_detail')
                ->join('pallet_productions', 'pallet_productions.id', 'rackings.id_pallet_production')
                ->where('authority_product_details.id_authority_product', $id)
                ->select('pallet_productions.pallet_code', 'racking_details.id_racking', 'racking_details.id_pallet_production', 'authority_product_details.id_authority_product', 'authority_product_details.id', 'authority_product_details.status', 'authority_product_details.status_sack', 'authority_product_details.status_move', 'authority_product_details.id_plug_sample_detail', 'authority_product_details.id_rapid_test_detail', 'rackings.id_pallet_production', 'plug_sample_details.label_sample', 'plug_sample_details.hasil_sampel');
            return Datatables::of($dataDetailAuthorityProduct)
                ->addIndexColumn()
                ->addColumn('check', function ($row) {
                    $dataDetailAuthorityProduct['id'] = $row->id;
                    $dataDetailAuthorityProduct['status'] = $row->status;
                    $dataDetailAuthorityProduct['status_move'] = $row->status_move;
                    $dataDetailAuthorityProduct['id_pallet_production'] = $row->id_pallet_production;
                    $dataDetailAuthorityProduct['id_racking'] = $row->id_racking;
                    // $dataDetailAuthorityProduct['id_plug_sample_detail'] = $row->id_plug_sample_detail;
                    /* $checkFirstIDPallet = DB::table('authority_product_details')
                        ->join('plug_sample_details', 'plug_sample_details.id', 'authority_product_details.id_plug_sample_detail')
                        ->join('rackings', 'rackings.id', 'authority_product_details.id_racking')
                        ->join('racking_details', 'racking_details.id', 'authority_product_details.id_racking_detail')
                        ->where('authority_product_details.id_authority_product', $row->id_authority_product)
                        ->where('racking_details.id_pallet_production', $row->id_pallet_production)
                        ->where('authority_product_details.id', $row->id)
                        ->select('racking_details.id_pallet_production')
                        ->count();
                    $checkCountIDPallet = DB::table('authority_product_details')
                        ->join('plug_sample_details', 'plug_sample_details.id', 'authority_product_details.id_plug_sample_detail')
                        ->join('rackings', 'rackings.id', 'authority_product_details.id_racking')
                        ->join('racking_details', 'racking_details.id', 'authority_product_details.id_racking_detail')
                        ->where('authority_product_details.id_authority_product', $row->id_authority_product)
                        ->where('racking_details.id_pallet_production', $row->id_pallet_production)
                        ->select('racking_details.id_pallet_production')
                        ->count();
                    if ($checkFirstIDPallet == 1) {
                        return view('components.warehouse.authority-product.detail.check', $dataDetailAuthorityProduct);
                    } elseif ($checkCountIDPallet >= 2) {
                        return null;
                    } */
                    return view('components.warehouse.authority-product.detail.check', $dataDetailAuthorityProduct);
                })
                ->addColumn('pallet', function ($row) {
                    $dataDetailAuthorityProduct['id'] = $row->id;
                    $dataDetailAuthorityProduct['pallet_code'] = $row->pallet_code;
                    return view('components.warehouse.authority-product.detail.pallet', $dataDetailAuthorityProduct);
                })
                ->addColumn('label', function ($row) {
                    $dataDetailAuthorityProduct['id'] = $row->id;
                    $dataDetailAuthorityProduct['label_sample'] = $row->label_sample;
                    return view('components.warehouse.authority-product.detail.label', $dataDetailAuthorityProduct);
                })
                ->addColumn('weight', function ($row) {
                    $dataDetailAuthorityProduct['id'] = $row->id;
                    if ($row->id_rapid_test_detail != null) {
                        $dataRapidDetails = DB::table('rapid_test_details')
                            ->join('plug_sample_details', 'plug_sample_details.id', 'rapid_test_details.id_plug_sample_detail')
                            ->where('rapid_test_details.id', $row->id_rapid_test_detail)
                            ->select('rapid_test_details.*')
                            ->first();
                        if ($dataRapidDetails->sack_weight_after_reprocess != null) {
                            $dataDetailAuthorityProduct['weight'] = $dataRapidDetails->sack_weight_after_reprocess;
                        } else {
                            $dataDetailAuthorityProduct['weight'] = $dataRapidDetails->sack_weight;
                        }
                    } else {
                        $dataDetailAuthorityProduct['weight'] = DB::table('plug_sample_details')
                            ->where('plug_sample_details.id', $row->id_plug_sample_detail)
                            ->pluck('plug_sample_details.hasil_sampel')
                            ->first();
                    }
                    return view('components.warehouse.authority-product.detail.weight', $dataDetailAuthorityProduct);
                })
                ->addColumn('status_sack', function ($row) {
                    $dataDetailAuthorityProduct['id'] = $row->id;
                    $dataDetailAuthorityProduct['status_sack'] = $row->status_sack;
                    return view('components.warehouse.authority-product.detail.status-sack', $dataDetailAuthorityProduct);
                })
                ->addColumn('status', function ($row) {
                    $dataDetailAuthorityProduct['id'] = $row->id;
                    $dataDetailAuthorityProduct['status'] = $row->status;
                    return view('components.warehouse.authority-product.detail.status', $dataDetailAuthorityProduct);
                })
                ->addColumn('status_move', function ($row) {
                    $dataDetailAuthorityProduct['id'] = $row->id;
                    $dataDetailAuthorityProduct['status_move'] = $row->status_move;
                    return view('components.warehouse.authority-product.detail.status-move', $dataDetailAuthorityProduct);
                })
                ->rawColumns(['check', 'pallet', 'label', 'weight', 'status_sack', 'status', 'status_move'])
                ->escapeColumns([])
                ->make();
        } else {
            return redirect()
                ->back()
                ->with('danger', 'Akses tidak diijinkan!');
        }
    }

    public function add_detail_authority_product(Request $request, $id)
    {
        
    }

    public function update_detail_authority_product(Request $request, $id)
    {
        if ($request->ajax()) {
            $status = $request['status_sack'];
            if ($status != null) {
                if ($status == 0) {
                    $sackStatus = 'Tidak Lolos';
                } else {
                    $sackStatus = 'Lolos';
                }
                $updateAllDetailAuthorityProduct = DB::table('authority_product_details')
                    ->where('id_authority_product', $id)
                    ->whereNot('status', 1)
                    ->whereNot('status_move', 1)
                    ->update([
                        'status_sack' => $status,
                        'updated_by' => Auth::user()->id,
                        'updated_at' => Carbon::now(),
                    ]);
                if ($updateAllDetailAuthorityProduct) {
                    DB::table('histories')->insert([
                        'name_history' => 'Update Status Detail Authority Product',
                        'content_history' => 'Update Status Semua Sak Detail OKKPD Berhasil - Status: ' . $sackStatus,
                        'alert_history' => 'success',
                        'action_history' => 'plus',
                        'status' => 1,
                        'created_by' => Auth::user()->id,
                        'created_at' => Carbon::now(),
                        'updated_by' => Auth::user()->id,
                        'updated_at' => Carbon::now(),
                    ]);
                    return json_encode(['code' => 1, 'message' => 'Update Status Semua Sak Detail OKKPD - Status: ' . $sackStatus . ' berhasil!']);
                } else {
                    return json_encode(['code' => 1, 'message' => 'Update Status Semua Sak Detail OKKPD gagal!']);
                }
            } else {
                return json_encode(['code' => 1, 'message' => 'Input Status Semua Sak Detail OKKPD Tidak Boleh Kosong!']);
            }
        } else {
            return redirect()
                ->back()
                ->with('danger', 'Akses tidak diijinkan!');
        }
    }

    public function destroy_detail_authority_product(Request $request, $id, $pid, $rid)
    {
        if ($request->ajax()) {
            $palletData = str_replace('-', ',', $pid);
            $arrayPalletData = explode(',', $palletData);
            $rackData = str_replace('-', ',', $rid);
            $arrayRackData = explode(',', $rackData);
            $checkRequestDataPallet = $request['data_pallet'];
            $checkRequestDataRack = $request['data_rack'];
            if ($checkRequestDataPallet != null || $checkRequestDataRack != null) {
                foreach ($arrayPalletData as $key => $arrayPalletData) {
                    $updateRackinginAuthorityProduct = DB::table('racking_details')
                        ->where('id_pallet_production', $arrayPalletData)
                        //->where('id_racking', $arrayRackData[$key])
                        ->where('status', 1)
                        ->update([
                            'status' => 0,
                            'updated_by' => Auth::user()->id,
                            'updated_at' => Carbon::now(),
                        ]);
                    $getDataDetailAuthorityProduct = DB::table('authority_product_details')
                        ->join('plug_sample_details', 'plug_sample_details.id', 'authority_product_details.id_plug_sample_detail')
                        ->join('rackings', 'rackings.id', 'authority_product_details.id_racking')
                        ->join('racking_details', 'racking_details.id', 'authority_product_details.id_racking_detail')
                        ->join('pallet_productions', 'pallet_productions.id', 'rackings.id_pallet_production')
                        ->where('authority_product_details.id_authority_product', $id)
                        ->where('racking_details.id_pallet_production', $arrayPalletData)
                        //->where('racking_details.id_racking', $arrayRackData[$key])
                        ->select('pallet_productions.pallet_code', 'rackings_details.id_racking', 'racking_details.id_pallet_production', 'authority_product_details.id_authority_product', 'authority_product_details.id', 'authority_product_details.status', 'authority_product_details.status_sack', 'authority_product_details.status_move', 'authority_product_details.id_plug_sample_detail', 'authority_product_details.id_rapid_test_detail', 'rackings.id_pallet_production', 'plug_sample_details.label_sample', 'plug_sample_details.hasil_sampel')
                        ->first();
                    if ($updateRackinginAuthorityProduct) {
                        DB::table('histories')->insert([
                            'name_history' => 'Delete Detail Authority Product',
                            'content_history' => 'Hapus Detail OKKPD Berhasil - ' . $getDataDetailAuthorityProduct->label_sample,
                            'alert_history' => 'danger',
                            'action_history' => 'trash',
                            'status' => 1,
                            'created_by' => Auth::user()->id,
                            'created_at' => Carbon::now(),
                            'updated_by' => Auth::user()->id,
                            'updated_at' => Carbon::now(),
                        ]);
                        $deleteDataDetailAuthorityProduct = DB::table('authority_product_details')
                            ->join('racking_details', 'racking_details.id', 'authority_product_details.id_racking_detail')
                            ->where('racking_details.id_pallet_production', $arrayPalletData)
                            //->where('racking_details.id_racking', $arrayRackData[$key])
                            ->delete();
                    }
                }
                return json_encode(['code' => 1, 'message' => 'Hapus OKKPD berhasil!']);
            } else {
                return json_encode(['code' => 0, 'message' => 'Hapus OKKPD gagal!']);
            }
        } else {
            return redirect()
                ->back()
                ->with('danger', 'Akses tidak diijinkan!');
        }
    }

    public function finish_detail_authority_product(Request $request, $id)
    {
        if ($request->ajax()) {
            $getDataAuthorityProduct = DB::table('authority_products')
                ->where('id', $id)
                ->select('*')
                ->first();
            $updateDataAuthorityProduct = DB::table('authority_products')
                ->where('id', $id)
                ->update([
                    'status' => 1,
                    'updated_by' => Auth::user()->id,
                    'updated_at' => Carbon::now(),
                ]);
            if ($updateDataAuthorityProduct) {
                DB::table('histories')->insert([
                    'name_history' => 'Finish Authority Product',
                    'content_history' => 'Finish OKKPD Berhasil - ' . $getDataAuthorityProduct->date_shipment . ' - ' . $getDataAuthorityProduct->reference_number . ' - ' . $getDataAuthorityProduct->passport_number,
                    'alert_history' => 'success',
                    'action_history' => 'check',
                    'status' => 1,
                    'created_by' => Auth::user()->id,
                    'created_at' => Carbon::now(),
                    'updated_by' => Auth::user()->id,
                    'updated_at' => Carbon::now(),
                ]);
            }
            return json_encode(['code' => 1, 'message' => 'Finish OKKPD berhasil!']);
        } else {
            return redirect()
                ->back()
                ->with('danger', 'Akses tidak diijinkan!');
        }
    }
}
