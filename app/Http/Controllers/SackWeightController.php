<?php

namespace App\Http\Controllers;

use App\Models\SackWeight;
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
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $initialsName = Auth::user()->name;
        $name_array = explode(' ', trim($initialsName));
        $firstName = $name_array[0];
        $lastName = $name_array[count($name_array) - 1];
        $countTotalSackWeight = DB::table('sack_weights')->where('status','Aktif')->count();
        return view('master/berat-sak', compact('firstName','lastName','countTotalSackWeight'));
    }

    public function get_count_sack_weight(Request $request) {
        if ($request->ajax()) {
            $countTotalSackWeight = DB::table('sack_weights')->where('status','Aktif')->count();
            if ($countTotalSackWeight) {
                return json_encode(['code'=>1,'count'=>$countTotalSackWeight]);
            } else {
                return json_encode(['code'=>0,'count'=>'0']);
            }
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
                    ->where('sack_weights.status','Aktif')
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
        }
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create(Request $request)
    {
        /* $request = $request->validate([
            'berat_sak' => 'required|max:255'
        ], [
            'berat_sak' => 'The Field is required'
        ]); */
        if($request->ajax()) {
            $addSackWeight = DB::table('sack_weights')
            ->insert([
                'sack_weight' => $request['berat_sak'],
                'status' => 'Aktif',
                'created_by' => Auth::user()->id,
                'created_at' => Carbon::now(),
                'updated_by' => Auth::user()->id,
                'updated_at' => Carbon::now()
            ]);
            DB::table('histories')
            ->insert([
                'name_history'=>'Add Sack Weight',
                'content_history'=>'Tambah Berat Sak - '.$request['berat_sak'].' Kg',
                'alert_history'=>'success',
                'action_history'=>'plus',
                'created_by'=>Auth::user()->id,
                'created_at'=>Carbon::now(),
                'updated_by'=>Auth::user()->id,
                'updated_at'=>Carbon::now()
            ]);
            if ($addSackWeight) {
                return json_encode(['code'=>1,'message'=>'Tambah Berat Sak berhasil. <br> Berat: '.$request['berat_sak'].' Kg']);
            } else {
                return json_encode(['code'=>0,'message'=>'Nama Berat Sak '.$request['berat_sak'].' Kg gagal ditambahkan, mohon isikan dengan sekali lagi.']);
            }
        }
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\SackWeight  $sackWeight
     * @return \Illuminate\Http\Response
     */
    public function show(SackWeight $sackWeight)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\SackWeight  $sackWeight
     * @return \Illuminate\Http\Response
     */
    public function edit(SackWeight $sackWeight)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\SackWeight  $sackWeight
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, SackWeight $sackWeight, $id)
    {
        /* $request = $request->validate([
            'berat_sak' => 'required|max:255'
        ], [
            'berat_sak' => 'The Field is required'
        ]); */
        if($request->ajax()) {
            $updateSackWeight = DB::table('sack_weights')
            ->where('id', $id)
            ->orWhere('id', $request['id'])
            ->update(array(
                'sack_weight' => $request['berat_sak'],
                'updated_by' => Auth::user()->id,
                'updated_at' => Carbon::now()
            ));
            DB::table('histories')
            ->insert([
                'name_history'=>'Update Sack Weight',
                'content_history'=>'Update Berat Sak - '.$request['berat_sak'].' Kg',
                'alert_history'=>'success',
                'action_history'=>'plus',
                'created_by'=>Auth::user()->id,
                'created_at'=>Carbon::now(),
                'updated_by'=>Auth::user()->id,
                'updated_at'=>Carbon::now()
            ]);
            if ($updateSackWeight) {
                return json_encode(['code'=>1,'message'=>'Edit Berat Sak berhasil. <br> Berat: '.$request['berat_sak'].' Kg']);
            } else {
                return json_encode(['code'=>0,'message'=>'Nama Berat Sak '.$request['berat_sak'].' Kg gagal diupdate, mohon isikan dengan sekali lagi.']);
            }
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\SackWeight  $sackWeight
     * @return \Illuminate\Http\Response
     */
    public function destroy(SackWeight $sackWeight, Request $request, $id)
    {
        if ($request->ajax()) {
            $pluckId = DB::table('sack_weights')->where('id',$id)->pluck('sack_weight');
            $newDataId = str_replace(array('[','"',']'), '', $pluckId[0]);
            DB::table('histories')
            ->insert([
                'name_history'=>'Deactivate Raw Material',
                'content_history'=>'Nonaktif Berat Sak - '.$newDataId.' Kg',
                'alert_history'=>'danger',
                'action_history'=>'trash',
                'created_by'=>Auth::user()->id,
                'created_at'=>Carbon::now(),
                'updated_by'=>Auth::user()->id,
                'updated_at'=>Carbon::now()
            ]);
            /* DB::table('raw_materials')
            ->where('id', $id)
            ->orWhere('id', $request['id'])
            ->delete(); */
            $editMenuAccess = DB::table('sack_weights')
            ->where('id', $id)
            ->orWhere('id', $request['id'])
            ->update(array(
                'status' => 'Nonaktif',
                'updated_by' => Auth::user()->id,
                'updated_at' => Carbon::now()
            ));
            if($editMenuAccess) {
                return json_encode(['code'=>1,'message'=>'Hapus berat sak berhasil.']);
            } else {
                return json_encode(['code'=>0,'message'=>'Data berat sak gagal dihapus.']);
            }
        }
    }
}
