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
use \Kbs1\Abbreviations\HasAbbreviation;

class SackWeightController extends Controller
{
    public function index(Request $request)
    {
        $initialsName = Auth::user()->name;
        $name_array = explode(' ', trim($initialsName));
        $firstName = $name_array[0];
        $lastName = $name_array[count($name_array)-1];
        $countTotalSackWeight = DB::table('sack_weights')->where('status',1)->count();
        return view('master/berat-sak', compact('firstName','lastName','countTotalSackWeight'));
    }

    public function get_count_sack_weight(Request $request) {
        if ($request->ajax()) {
            $countTotalSackWeight = DB::table('sack_weights')->where('status',1)->count();
            if ($countTotalSackWeight) {
                return json_encode(['code'=>1,'count'=>$countTotalSackWeight]);
            } else {
                return json_encode(['code'=>0,'count'=>'0']);
            }
        } else {
            return redirect()->back()->with('danger','Akses tidak diijinkan!');
        }
    }

    public function get_all_sack_weight(Request $request) {
        if ($request->ajax()) {
            $dataSackWeight = DB::table('sack_weights')
                    ->join('users as users1','users1.id','sack_weights.created_by')
                    ->select('sack_weights.*','users1.name as created_by')
                    ->select(
                        'sack_weights.id',
                        'sack_weights.sack_weight',
                        'sack_weights.status',
                        'sack_weights.created_at',
                        'users1.name as created_by'
                    )
                    ->where('sack_weights.status',1)
                    ;
            return Datatables::of($dataSackWeight)
                    ->addIndexColumn()
                    ->addColumn('sack_weight', function($row){
                        $dataSackWeight['sack_weight'] = $row->sack_weight;
                        return view('components.master.sack-weight.sack-weight', $dataSackWeight);
                    })
                    ->addColumn('keterangan', function($row){
                        $dataSackWeight['created_by'] = $row->created_by;
                        $dataSackWeight['created_at'] = $row->created_at;
                        return view('components.master.sack-weight.date', $dataSackWeight);
                    })
                    ->addColumn('action', function($row){
                        $dataSackWeight['id'] = $row->id;
                        $dataSackWeight['sack_weight'] = $row->sack_weight;
                        $dataSackWeight['status'] = $row->status;
                        return view('components.master.sack-weight.button-action', $dataSackWeight);
                    })
                    ->rawColumns(['sack_weight','keterangan','action'])
                    ->escapeColumns([])
                    ->make();
        } else {
            return redirect()->back()->with('danger','Akses tidak diijinkan!');
        }
    }

    public function create(Request $request)
    {
        if($request->ajax()) {
            $checkData = DB::table('sack_weights')->select('sack_weights.*')->where('sack_weight',$request['berat_sak'])->first();
            if(!$checkData) {
                $addSackWeight = DB::table('sack_weights')
                ->insert([
                    'sack_weight'=>$request['berat_sak'],
                    'status'=>1,
                    'created_by'=>Auth::user()->id,
                    'created_at'=>Carbon::now(),
                    'updated_by'=>Auth::user()->id,
                    'updated_at'=>Carbon::now()
                ]);
                DB::table('histories')
                ->insert([
                    'name_history'=>'Add Sack Weight',
                    'content_history'=>'Tambah Berat Sak - '.$request['berat_sak'].' Kg',
                    'alert_history'=>'success',
                    'action_history'=>'plus',
                    'status'=>1,
                    'created_by'=>Auth::user()->id,
                    'created_at'=>Carbon::now(),
                    'updated_by'=>Auth::user()->id,
                    'updated_at'=>Carbon::now()
                ]);
                if ($addSackWeight) {
                    return json_encode(['code'=>1,'message'=>'Tambah Berat Sak berhasil. <br> Berat: '.$request['berat_sak'].' Kg']);
                } else {
                    return json_encode(['code'=>0,'message'=>'Berat Sak '.$request['berat_sak'].' Kg gagal ditambahkan, mohon isikan dengan sekali lagi.']);
                }
            } else {
                return json_encode(['code'=>2,'message'=>'Data Sak sudah ada di Database. <br>'.$request['berat_sak'].' Kg']);
            }
        } else {
            return redirect()->back()->with('danger','Akses tidak diijinkan!');
        }
    }

    public function store(Request $request)
    {
        //
    }

    public function show()
    {
        //
    }

    public function edit()
    {
        //
    }

    public function update(Request $request, $id)
    {
        if($request->ajax()) {
            $checkData = DB::table('sack_weights')->select('sack_weights.*')->whereNot('sack_weights.id',$id)->where('sack_weight',$request['berat_sak'])->first();
            $pluckWeight = DB::table('sack_weights')->where('id',$id)->pluck('sack_weight');
            $newWeight = str_replace(array('[','"',']'), '', $pluckWeight[0]);
            $checkDataDetailLabel = DB::table('label_details')->where('berat_sak',$newWeight)->first();
            $checkDataDetailProduction = DB::table('production_details')->where('berat_sak_tf',$newWeight)->first();
            $checkDataCracking = DB::table('crackings')->where('berat_sak_tf_cracking',$newWeight)->first();
            if(!$checkData) {
                if((!$checkDataDetailLabel) && (!$checkDataDetailProduction) && (!$checkDataCracking)) {
                    $updateSackWeight = DB::table('sack_weights')
                    ->where('id', $id)
                    //->orWhere('id', $request['id'])
                    ->update(array(
                        'sack_weight'=>$request['berat_sak'],
                        'updated_by'=>Auth::user()->id,
                        'updated_at'=>Carbon::now()
                    ));
                    DB::table('histories')
                    ->insert([
                        'name_history'=>'Edit Sack Weight',
                        'content_history'=>'Edit Berat Sak - '.$request['berat_sak'].' Kg',
                        'alert_history'=>'success',
                        'action_history'=>'edit',
                        'status'=>1,
                        'created_by'=>Auth::user()->id,
                        'created_at'=>Carbon::now(),
                        'updated_by'=>Auth::user()->id,
                        'updated_at'=>Carbon::now()
                    ]);
                    if ($updateSackWeight) {
                        return json_encode(['code'=>1,'message'=>'Edit Berat Sak berhasil. <br> Berat: '.$request['berat_sak'].' Kg']);
                    } else {
                        return json_encode(['code'=>0,'message'=>'Berat Sak '.$request['berat_sak'].' Kg gagal diupdate, mohon isikan dengan sekali lagi.']);
                    }
                } else if ($checkDataDetailLabel) {
                    return json_encode(['code'=>2,'message'=>'Berat Sak '.$newWeight.' Kg sedang digunakan di Detail Label.']);
                } else if ($checkDataDetailProduction) {
                    return json_encode(['code'=>2,'message'=>'Berat Sak '.$newWeight.' Kg sedang digunakan di Detail Transfer.']);
                } else if ($checkDataCracking) {
                    return json_encode(['code'=>2,'message'=>'Berat Sak '.$newWeight.' Kg sedang digunakan di Cracking.']);
                } else {
                    return json_encode(['code'=>2,'message'=>'Berat Sak '.$newWeight.' Kg sedang digunakan di Data Lain.']);
                }
            } else {
                return json_encode(['code'=>2,'message'=>'Data Sak sudah ada di Database. <br>'.$request['berat_sak'].' Kg']);
            }
        } else {
            return redirect()->back()->with('danger','Akses tidak diijinkan!');
        }
    }

    public function destroy(Request $request, $id)
    {
        if ($request->ajax()) {
            $pluckWeight = DB::table('sack_weights')->where('id',$id)->pluck('sack_weight');
            $newWeight = str_replace(array('[','"',']'), '', $pluckWeight[0]);
            $checkDataDetailLabel = DB::table('label_details')->where('berat_sak',$newWeight)->first();
            $checkDataDetailProduction = DB::table('production_details')->where('berat_sak_tf',$newWeight)->first();
            $checkDataCracking = DB::table('crackings')->where('berat_sak_tf_cracking',$newWeight)->first();
            if((!$checkDataDetailLabel) && (!$checkDataDetailProduction) && (!$checkDataCracking)) {
                DB::table('histories')
                ->insert([
                    'name_history'=>'Deactivate Sack Weight',
                    'content_history'=>'Nonaktif Berat Sak - '.$newWeight.' Kg',
                    'alert_history'=>'danger',
                    'action_history'=>'trash',
                    'status'=>1,
                    'created_by'=>Auth::user()->id,
                    'created_at'=>Carbon::now(),
                    'updated_by'=>Auth::user()->id,
                    'updated_at'=>Carbon::now()
                ]);
                /* DB::table('raw_materials')
                ->where('id', $id)
                ->orWhere('id', $request['id'])
                ->delete(); */
                $deleteSackWeight = DB::table('sack_weights')
                ->where('id', $id)
                //->orWhere('id', $request['id'])
                ->update(array(
                    'status'=>0,
                    'updated_by'=>Auth::user()->id,
                    'updated_at'=>Carbon::now()
                ));
                if ($deleteSackWeight) {
                    return json_encode(['code'=>1,'message'=>'Hapus Berat Sak berhasil. <br> Berat: '.$newWeight.' Kg']);
                } else {
                    return json_encode(['code'=>0,'message'=>'Berat Sak '.$newWeight.' Kg gagal diupdate, mohon isikan dengan sekali lagi.']);
                }
            } else if ($checkDataDetailLabel) {
                return json_encode(['code'=>2,'message'=>'Berat Sak '.$newWeight.' Kg sedang digunakan di Detail Label.']);
            } else if ($checkDataDetailProduction) {
                return json_encode(['code'=>2,'message'=>'Berat Sak '.$newWeight.' Kg sedang digunakan di Detail Transfer.']);
            } else if ($checkDataCracking) {
                return json_encode(['code'=>2,'message'=>'Berat Sak '.$newWeight.' Kg sedang digunakan di Cracking.']);
            } else {
                return json_encode(['code'=>2,'message'=>'Berat Sak '.$newWeight.' Kg sedang digunakan di Data Lain.']);
            }
        } else {
            return redirect()->back()->with('danger','Akses tidak diijinkan!');
        }
    }
}
