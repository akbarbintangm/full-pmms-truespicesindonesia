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

class RackWarehouseController extends Controller
{
    public function get_count_pallet_warehouse(Request $request)
    {
        if ($request->ajax()) {
            $countTotalRack = DB::table('pallet_warehouses')->count();
            if ($countTotalRack) {
                return json_encode(['code' => 1, 'count' => $countTotalRack]);
            } else {
                return json_encode(['code' => 0, 'count' => '0']);
            }
        } else {
            return redirect()
                ->back()
                ->with('danger', 'Akses tidak diijinkan!');
        }
    }

    public function get_all_pallet_warehouse(Request $request)
    {
        if ($request->ajax()) {
            $dataRack = DB::table('pallet_warehouses')
                ->join('users as users1', 'users1.id', 'pallet_productions.created_by')
                ->select('pallet_productions.id', 'pallet_productions.pallet_code', 'pallet_productions.pallet_content', 'pallet_productions.created_at', 'users1.name as created_by');
            return Datatables::of($dataRack)
                ->addIndexColumn()
                ->addColumn('pallet_code', function ($row) {
                    $dataRack['pallet_code'] = $row->pallet_code;
                    return view('components.master.pallet.code', $dataRack);
                })
                ->addColumn('keterangan', function ($row) {
                    $dataRack['created_by'] = $row->created_by;
                    $dataRack['created_at'] = $row->created_at;
                    return view('components.master.pallet.date', $dataRack);
                })
                ->addColumn('action', function ($row) {
                    $dataRack['id'] = $row->id;
                    $dataRack['pallet_code'] = $row->pallet_code;
                    $dataRack['pallet_content'] = $row->pallet_content;
                    return view('components.master.pallet.button-action', $dataRack);
                })
                ->rawColumns(['pallet_code', 'keterangan', 'action'])
                ->escapeColumns([])
                ->make();
        } else {
            return redirect()
                ->back()
                ->with('danger', 'Akses tidak diijinkan!');
        }
    }

    public function create(Request $request)
    {
        if ($request->ajax()) {
            $lastID = DB::table('pallet_warehouses')
                ->latest('id')
                ->pluck('pallet_code')
                ->first();
            $palletNumber = Str::upper(Str::squish($request['pallet_code']));
            $palletNumberBarcode = str_replace('/', '', $palletNumber);
            if ($palletNumber != null && $palletNumber != 'P/') {
                $checkData = DB::table('pallet_warehouses')
                    ->where('pallet_code', $palletNumber)
                    ->first();
                if (!$checkData) {
                    $addRack = DB::table('pallet_warehouses')->insert([
                        'pallet_code' => $palletNumber,
                        'pallet_code_barcode' => $palletNumberBarcode,
                        'pallet_content' => 0,
                        'status' => 1,
                        'status_sample' => 1,
                        'status_metal_detector' => 1,
                        'status_rapid_test' => 1,
                        'status_racking' => 1,
                        'status_authority_product' => 1,
                        'created_by' => Auth::user()->id,
                        'created_at' => Carbon::now(),
                        'updated_by' => Auth::user()->id,
                        'updated_at' => Carbon::now(),
                    ]);
                    DB::table('histories')->insert([
                        'name_history' => 'Add Rack Production',
                        'content_history' => 'Tambah Rack pada ' . $palletNumber,
                        'alert_history' => 'success',
                        'action_history' => 'plus',
                        'status' => 1,
                        'created_by' => Auth::user()->id,
                        'created_at' => Carbon::now(),
                        'updated_by' => Auth::user()->id,
                        'updated_at' => Carbon::now(),
                    ]);
                    if ($addRack) {
                        return json_encode(['code' => 1, 'message' => 'Tambah Rack di ' . $palletNumber . ' berhasil']);
                    } else {
                        return json_encode(['code' => 0, 'message' => 'Rack ' . $palletNumber . ' gagal ditambahkan, mohon isikan dengan sekali lagi.']);
                    }
                } else {
                    return json_encode(['code' => 2, 'message' => 'Data Rack ' . $palletNumber . ' sudah ada di Database.']);
                }
            } else {
                if ($lastID) {
                    $lastIDExploded = explode('/', $lastID);
                    $arrayIDRackCode = $lastIDExploded[0] . '/' . $lastIDExploded[1] + 1;
                    $arrayIDRackCodeBarcode = $lastIDExploded[0] . $lastIDExploded[1] + 1;
                    $checkData = DB::table('pallet_warehouses')
                        ->where('pallet_code', $arrayIDRackCode)
                        ->first();
                    if (!$checkData) {
                        $addRack = DB::table('pallet_warehouses')->insert([
                            'pallet_code' => $arrayIDRackCode,
                            'pallet_code_barcode' => $arrayIDRackCodeBarcode,
                            'pallet_content' => 0,
                            'status' => 1,
                            'status_sample' => 1,
                            'status_metal_detector' => 1,
                            'status_rapid_test' => 1,
                            'status_racking' => 1,
                            'status_authority_product' => 1,
                            'created_by' => Auth::user()->id,
                            'created_at' => Carbon::now(),
                            'updated_by' => Auth::user()->id,
                            'updated_at' => Carbon::now(),
                        ]);
                        DB::table('histories')->insert([
                            'name_history' => 'Add Rack Production',
                            'content_history' => 'Tambah Rack pada ' . $arrayIDRackCode,
                            'alert_history' => 'success',
                            'action_history' => 'plus',
                            'status' => 1,
                            'created_by' => Auth::user()->id,
                            'created_at' => Carbon::now(),
                            'updated_by' => Auth::user()->id,
                            'updated_at' => Carbon::now(),
                        ]);
                        if ($addRack) {
                            return json_encode(['code' => 1, 'message' => 'Tambah Rack di ' . $arrayIDRackCode . ' berhasil']);
                        } else {
                            return json_encode(['code' => 0, 'message' => 'Rack ' . $arrayIDRackCode . ' gagal ditambahkan, mohon isikan dengan sekali lagi.']);
                        }
                    } else {
                        return json_encode(['code' => 2, 'message' => 'Data Rack ' . $arrayIDRackCode . ' sudah ada di Database.']);
                    }
                } else {
                    $pallet = 'P';
                    $number = 1;
                    $newCodeRack = $pallet . '/' . $number;
                    $newCodeRackBarcode = $pallet . $number;
                    $addRack = DB::table('pallet_warehouses')->insert([
                        'pallet_code' => $newCodeRack,
                        'pallet_code_barcode' => $newCodeRackBarcode,
                        'pallet_content' => 0,
                        'status' => 1,
                        'status_sample' => 1,
                        'status_metal_detector' => 1,
                        'status_rapid_test' => 1,
                        'status_racking' => 1,
                        'status_authority_product' => 1,
                        'created_by' => Auth::user()->id,
                        'created_at' => Carbon::now(),
                        'updated_by' => Auth::user()->id,
                        'updated_at' => Carbon::now(),
                    ]);
                    DB::table('histories')->insert([
                        'name_history' => 'Add Rack Production',
                        'content_history' => 'Tambah Rack pada ' . $newCodeRack,
                        'alert_history' => 'success',
                        'action_history' => 'plus',
                        'status' => 1,
                        'created_by' => Auth::user()->id,
                        'created_at' => Carbon::now(),
                        'updated_by' => Auth::user()->id,
                        'updated_at' => Carbon::now(),
                    ]);
                    if ($addRack) {
                        return json_encode(['code' => 1, 'message' => 'Tambah Rack di ' . $newCodeRack . ' berhasil']);
                    } else {
                        return json_encode(['code' => 0, 'message' => 'Rack ' . $newCodeRack . ' gagal ditambahkan, mohon isikan dengan sekali lagi.']);
                    }
                }
            }
        } else {
            return redirect()
                ->back()
                ->with('danger', 'Akses tidak diijinkan!');
        }
    }

    public function update(Request $request, $id)
    {
        if ($request->ajax()) {
            $pluckDataCode = DB::table('pallet_warehouses')
                ->where('id', $id)
                ->pluck('pallet_code')
                ->first();
            $checkData = DB::table('pallet_warehouses')
                ->whereNot('id', $id)
                ->where('pallet_code', $pluckDataCode)
                ->first();
            if (!$checkData) {
                $updateRack = DB::table('pallet_warehouses')
                    ->where('pallet_productions.id', $id)
                    ->update([
                        'pallet_content' => $contentRack,
                        'updated_by' => Auth::user()->id,
                        'updated_at' => Carbon::now(),
                    ]);
                DB::table('histories')->insert([
                    'name_history' => 'Update Rack Production',
                    'content_history' => 'Update Rack pada ' . $pluckDataCode,
                    'alert_history' => 'warning',
                    'action_history' => 'edit',
                    'status' => 1,
                    'created_by' => Auth::user()->id,
                    'created_at' => Carbon::now(),
                    'updated_by' => Auth::user()->id,
                    'updated_at' => Carbon::now(),
                ]);
                if ($updateRack) {
                    return json_encode(['code' => 1, 'message' => 'Update Rack di ' . $newCodeRack . ' berhasil']);
                } else {
                    return json_encode(['code' => 0, 'message' => 'Rack ' . $newCodeRack . ' gagal diupdate, mohon isikan dengan sekali lagi.']);
                }
            } else {
                return json_encode(['code' => 2, 'message' => 'Data Rack ' . $pluckDataCode . ' sudah ada di Database']);
            }
        } else {
            return redirect()
                ->back()
                ->with('danger', 'Akses tidak diijinkan!');
        }
    }

    public function print(Request $request, $id)
    {
        $pluckLabelRack = DB::table('pallet_warehouses')
            ->where('pallet_productions.id', $id)
            ->pluck('pallet_productions.pallet_code')
            ->first();
        $printRack = DB::table('pallet_warehouses')
            ->where('pallet_productions.id', $id)
            ->select('pallet_productions.*')
            ->get();
        DB::table('histories')->insert([
            'name_history' => 'Print Rack Label',
            'content_history' => 'Print Rack Label - ' . $pluckLabelRack,
            'alert_history' => 'info',
            'action_history' => 'printer-fill',
            'status' => 1,
            'created_by' => Auth::user()->id,
            'created_at' => Carbon::now(),
            'updated_by' => Auth::user()->id,
            'updated_at' => Carbon::now(),
        ]);
        return view('master/print-pallet', compact('printRack'));
    }

    public function destroy(Request $request, $id)
    {
        if ($request->ajax()) {
            $pluckDataCode = DB::table('pallet_warehouses')
                ->where('id', $id)
                ->pluck('pallet_code')
                ->first();
            $pluckDataID = DB::table('pallet_warehouses')
                ->where('id', $id)
                ->pluck('id')
                ->first();
            $checkDataWIP = DB::table('work_in_progress')
                ->where('id_pallet_production', $pluckDataID)
                ->first();
            if (!$checkDataWIP) {
                $deleteRack = DB::table('pallet_warehouses')
                    ->where('id', $id)
                    ->delete();
                DB::table('histories')->insert([
                    'name_history' => 'Delete Rack Production',
                    'content_history' => 'Hapus Rack ' . $pluckDataCode,
                    'alert_history' => 'danger',
                    'action_history' => 'trash',
                    'status' => 1,
                    'created_by' => Auth::user()->id,
                    'created_at' => Carbon::now(),
                    'updated_by' => Auth::user()->id,
                    'updated_at' => Carbon::now(),
                ]);
                if ($deleteRack) {
                    return json_encode(['code' => 1, 'message' => 'Hapus Rack ' . $pluckDataCode . ' berhasil']);
                } else {
                    return json_encode(['code' => 0, 'message' => 'Rack ' . $pluckDataCode . ' gagal dihapus, mohon isikan dengan sekali lagi.']);
                }
            } else {
                return json_encode(['code' => 2, 'message' => 'Data Rack ' . $pluckDataCode . ' sedang digunakan di Data Lain.']);
            }
        } else {
            return redirect()
                ->back()
                ->with('danger', 'Akses tidak diijinkan!');
        }
    }
}
