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

class PalletProductionController extends Controller
{
    public function index()
    {
        $initialsName = Auth::user()->name;
        $name_array = explode(' ', trim($initialsName));
        $firstName = $name_array[0];
        $lastName = $name_array[count($name_array) - 1];
        return view('master/pallet', compact('firstName', 'lastName'));
    }

    public function get_last_id_pallets(Request $request)
    {
        if ($request->ajax()) {
            $lastID = DB::table('pallet_productions')
                ->latest('id')
                ->pluck('pallet_code')
                ->first();
            if ($lastID) {
                $lastIDExploded = explode('/', $lastID);
                $calcLastID = $lastIDExploded[1] + 1;
                $lastIDImploded = $lastIDExploded[0] . '/' . $calcLastID;
                return json_encode(['code' => 1, 'id' => $lastIDImploded]);
            } else {
                $pallet = 'P';
                $number = 1;
                $newCodePallet = $pallet . '/' . $number;
                return json_encode(['code' => 0, 'id' => $newCodePallet]);
            }
        } else {
            return redirect()
                ->back()
                ->with('danger', 'Akses tidak diijinkan!');
        }
    }

    public function get_count_pallets(Request $request)
    {
        if ($request->ajax()) {
            $countTotalPallet = DB::table('pallet_productions') /* ->where('status',1) */
                ->count();
            if ($countTotalPallet) {
                return json_encode(['code' => 1, 'count' => $countTotalPallet]);
            } else {
                return json_encode(['code' => 0, 'count' => '0']);
            }
        } else {
            return redirect()
                ->back()
                ->with('danger', 'Akses tidak diijinkan!');
        }
    }

    public function get_all_pallets(Request $request)
    {
        if ($request->ajax()) {
            $dataPallet = DB::table('pallet_productions')
                ->join('users as users1', 'users1.id', 'pallet_productions.created_by')
                ->select('pallet_productions.id', 'pallet_productions.pallet_code', 'pallet_productions.pallet_content', 'pallet_productions.created_at', 'users1.name as created_by');
            return Datatables::of($dataPallet)
                ->addIndexColumn()
                ->addColumn('pallet_code', function ($row) {
                    $dataPallet['pallet_code'] = $row->pallet_code;
                    return view('components.master.pallet.code', $dataPallet);
                })
                ->addColumn('keterangan', function ($row) {
                    $dataPallet['created_by'] = $row->created_by;
                    $dataPallet['created_at'] = $row->created_at;
                    return view('components.master.pallet.date', $dataPallet);
                })
                ->addColumn('action', function ($row) {
                    $dataPallet['id'] = $row->id;
                    $dataPallet['pallet_code'] = $row->pallet_code;
                    $dataPallet['pallet_content'] = $row->pallet_content;
                    return view('components.master.pallet.button-action', $dataPallet);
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
            $lastID = DB::table('pallet_productions')
                ->latest('id')
                ->pluck('pallet_code')
                ->first();
            $palletNumber = Str::upper(Str::squish($request['pallet_code']));
            $palletNumberBarcode = str_replace('/', '', $palletNumber);
            if ($palletNumber != null && $palletNumber != 'P/') {
                $checkData = DB::table('pallet_productions')
                    ->where('pallet_code', $palletNumber)
                    ->first();
                if (!$checkData) {
                    $addPallet = DB::table('pallet_productions')->insert([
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
                        'name_history' => 'Add Pallet Production',
                        'content_history' => 'Tambah Pallet pada ' . $palletNumber,
                        'alert_history' => 'success',
                        'action_history' => 'plus',
                        'status' => 1,
                        'created_by' => Auth::user()->id,
                        'created_at' => Carbon::now(),
                        'updated_by' => Auth::user()->id,
                        'updated_at' => Carbon::now(),
                    ]);
                    if ($addPallet) {
                        return json_encode(['code' => 1, 'message' => 'Tambah Pallet di ' . $palletNumber . ' berhasil']);
                    } else {
                        return json_encode(['code' => 0, 'message' => 'Pallet ' . $palletNumber . ' gagal ditambahkan, mohon isikan dengan sekali lagi.']);
                    }
                } else {
                    return json_encode(['code' => 2, 'message' => 'Data Pallet ' . $palletNumber . ' sudah ada di Database.']);
                }
            } else {
                if ($lastID) {
                    $lastIDExploded = explode('/', $lastID);
                    $arrayIDPalletCode = $lastIDExploded[0] . '/' . $lastIDExploded[1] + 1;
                    $arrayIDPalletCodeBarcode = $lastIDExploded[0] . $lastIDExploded[1] + 1;
                    $checkData = DB::table('pallet_productions')
                        ->where('pallet_code', $arrayIDPalletCode)
                        ->first();
                    if (!$checkData) {
                        $addPallet = DB::table('pallet_productions')->insert([
                            'pallet_code' => $arrayIDPalletCode,
                            'pallet_code_barcode' => $arrayIDPalletCodeBarcode,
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
                            'name_history' => 'Add Pallet Production',
                            'content_history' => 'Tambah Pallet pada ' . $arrayIDPalletCode,
                            'alert_history' => 'success',
                            'action_history' => 'plus',
                            'status' => 1,
                            'created_by' => Auth::user()->id,
                            'created_at' => Carbon::now(),
                            'updated_by' => Auth::user()->id,
                            'updated_at' => Carbon::now(),
                        ]);
                        if ($addPallet) {
                            return json_encode(['code' => 1, 'message' => 'Tambah Pallet di ' . $arrayIDPalletCode . ' berhasil']);
                        } else {
                            return json_encode(['code' => 0, 'message' => 'Pallet ' . $arrayIDPalletCode . ' gagal ditambahkan, mohon isikan dengan sekali lagi.']);
                        }
                    } else {
                        return json_encode(['code' => 2, 'message' => 'Data Pallet ' . $arrayIDPalletCode . ' sudah ada di Database.']);
                    }
                } else {
                    $pallet = 'P';
                    $number = 1;
                    $newCodePallet = $pallet . '/' . $number;
                    $newCodePalletBarcode = $pallet . $number;
                    $addPallet = DB::table('pallet_productions')->insert([
                        'pallet_code' => $newCodePallet,
                        'pallet_code_barcode' => $newCodePalletBarcode,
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
                        'name_history' => 'Add Pallet Production',
                        'content_history' => 'Tambah Pallet pada ' . $newCodePallet,
                        'alert_history' => 'success',
                        'action_history' => 'plus',
                        'status' => 1,
                        'created_by' => Auth::user()->id,
                        'created_at' => Carbon::now(),
                        'updated_by' => Auth::user()->id,
                        'updated_at' => Carbon::now(),
                    ]);
                    if ($addPallet) {
                        return json_encode(['code' => 1, 'message' => 'Tambah Pallet di ' . $newCodePallet . ' berhasil']);
                    } else {
                        return json_encode(['code' => 0, 'message' => 'Pallet ' . $newCodePallet . ' gagal ditambahkan, mohon isikan dengan sekali lagi.']);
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
            $pluckDataCode = DB::table('pallet_productions')
                ->where('id', $id)
                ->pluck('pallet_code')
                ->first();
            $checkData = DB::table('pallet_productions')
                ->whereNot('id', $id)
                ->where('pallet_code', $pluckDataCode)
                ->first();
            if (!$checkData) {
                $updatePallet = DB::table('pallet_productions')
                    ->where('pallet_productions.id', $id)
                    ->update([
                        'pallet_content' => $contentPallet,
                        'updated_by' => Auth::user()->id,
                        'updated_at' => Carbon::now(),
                    ]);
                DB::table('histories')->insert([
                    'name_history' => 'Update Pallet Production',
                    'content_history' => 'Update Pallet pada ' . $pluckDataCode,
                    'alert_history' => 'warning',
                    'action_history' => 'edit',
                    'status' => 1,
                    'created_by' => Auth::user()->id,
                    'created_at' => Carbon::now(),
                    'updated_by' => Auth::user()->id,
                    'updated_at' => Carbon::now(),
                ]);
                if ($updatePallet) {
                    return json_encode(['code' => 1, 'message' => 'Update Pallet di ' . $newCodePallet . ' berhasil']);
                } else {
                    return json_encode(['code' => 0, 'message' => 'Pallet ' . $newCodePallet . ' gagal diupdate, mohon isikan dengan sekali lagi.']);
                }
            } else {
                return json_encode(['code' => 2, 'message' => 'Data Pallet ' . $pluckDataCode . ' sudah ada di Database']);
            }
        } else {
            return redirect()
                ->back()
                ->with('danger', 'Akses tidak diijinkan!');
        }
    }

    public function print(Request $request, $id)
    {
        $pluckLabelPallet = DB::table('pallet_productions')
            ->where('pallet_productions.id', $id)
            ->pluck('pallet_productions.pallet_code')
            ->first();
        $printPallet = DB::table('pallet_productions')
            ->where('pallet_productions.id', $id)
            ->select('pallet_productions.*')
            ->get();
        DB::table('histories')->insert([
            'name_history' => 'Print Pallet Label',
            'content_history' => 'Print Pallet Label - ' . $pluckLabelPallet,
            'alert_history' => 'info',
            'action_history' => 'printer-fill',
            'status' => 1,
            'created_by' => Auth::user()->id,
            'created_at' => Carbon::now(),
            'updated_by' => Auth::user()->id,
            'updated_at' => Carbon::now(),
        ]);
        return view('master/print-pallet', compact('printPallet'));
    }

    public function destroy(Request $request, $id)
    {
        if ($request->ajax()) {
            $pluckDataCode = DB::table('pallet_productions')
                ->where('id', $id)
                ->pluck('pallet_code')
                ->first();
            $pluckDataID = DB::table('pallet_productions')
                ->where('id', $id)
                ->pluck('id')
                ->first();
            $checkDataWIP = DB::table('work_in_progress')
                ->where('id_pallet_production', $pluckDataID)
                ->first();
            if (!$checkDataWIP) {
                $deletePallet = DB::table('pallet_productions')
                    ->where('id', $id)
                    ->delete();
                DB::table('histories')->insert([
                    'name_history' => 'Delete Pallet Production',
                    'content_history' => 'Hapus Pallet ' . $pluckDataCode,
                    'alert_history' => 'danger',
                    'action_history' => 'trash',
                    'status' => 1,
                    'created_by' => Auth::user()->id,
                    'created_at' => Carbon::now(),
                    'updated_by' => Auth::user()->id,
                    'updated_at' => Carbon::now(),
                ]);
                if ($deletePallet) {
                    return json_encode(['code' => 1, 'message' => 'Hapus Pallet ' . $pluckDataCode . ' berhasil']);
                } else {
                    return json_encode(['code' => 0, 'message' => 'Pallet ' . $pluckDataCode . ' gagal dihapus, mohon isikan dengan sekali lagi.']);
                }
            } else {
                return json_encode(['code' => 2, 'message' => 'Data Pallet ' . $pluckDataCode . ' sedang digunakan di Data Lain.']);
            }
        } else {
            return redirect()
                ->back()
                ->with('danger', 'Akses tidak diijinkan!');
        }
    }
}
