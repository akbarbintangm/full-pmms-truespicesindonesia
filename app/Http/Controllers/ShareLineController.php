<?php

namespace App\Http\Controllers;

use App\Models\ShareLine;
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

class ShareLineController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $initialsName = Auth::user()->name;
        $name_array = explode(' ',trim($initialsName));
        $firstName = $name_array[0];
        $lastName = $name_array[count($name_array)-1];
        $countTotalProduction = DB::table('share_lines')->where('status','Aktif')->count();
        $listLeaders = DB::table('users')
            ->select('users.*')
            ->where('users.status','Aktif')
            ->get();
        $listUsers = DB::table('users')
            ->select('users.*')
            ->where('users.status','Aktif')
            ->get();
        $listSupervisors = DB::table('users')
            ->select('users.*')
            ->where('users.status','Aktif')
            ->get();
        return view('produksi/share-line', compact(
            'firstName',
            'lastName',
            'countTotalProduction',
            'listLeaders',
            'listUsers',
            'listSupervisors'
        ));
    }

    public function get_share_line(Request $request)
    {
        if ($request->ajax()) {
            $dataShareLine = DB::table('share_lines')
                                ->join('productions','productions.id','share_lines.id_production')
                                ->join('labels','labels.id','share_lines.id_label')
                                ->join('users as users1','users1.id','share_lines.created_by')
                                ->join('users as users_leader','users_leader.id','share_lines.id_leader')
                                ->join('users as users_line','users_line.id','share_lines.id_user_line')
                                ->join('users as users_supervisor','users_supervisor.id','share_lines.id_supervisor')
                                ->select(
                                    'share_lines.id',
                                    'share_lines.id_production',
                                    'labels.label',
                                    'share_lines.line',
                                    'users_leader.name as user_leader',
                                    'users_line.name as user_line',
                                    'users_supervisor.name as user_supervisor',
                                    'share_lines.shift',
                                    'share_lines.status',
                                    'share_lines.created_at',
                                    'users1.name as created_by'
                                );
            return Datatables::of($dataShareLine)
                    ->addIndexColumn()
                    /* ->addColumn('id', function($row){
                        $dataShareLine['id'] = $row->id;
                        return view('components.production.share-line.id', $dataShareLine);
                    }) */
                    ->addColumn('label', function($row){
                        $dataShareLine['id'] = $row->id;
                        $dataShareLine['label'] = $row->label;
                        return view('components.production.share-line.label', $dataShareLine);
                    })
                    ->addColumn('line', function($row){
                        $dataShareLine['id'] = $row->id;
                        $dataShareLine['line'] = $row->line;
                        return view('components.production.share-line.line', $dataShareLine);
                    })
                    ->addColumn('leader', function($row){
                        $dataShareLine['id'] = $row->id;
                        $dataShareLine['user_leader'] = $row->user_leader;
                        return view('components.production.share-line.leader', $dataShareLine);
                    })
                    ->addColumn('shift', function($row){
                        $dataShareLine['id'] = $row->id;
                        $dataShareLine['shift'] = $row->shift;
                        return view('components.production.share-line.shift', $dataShareLine);
                    })
                    ->addColumn('supervisor', function($row){
                        $dataShareLine['id'] = $row->id;
                        $dataShareLine['user_supervisor'] = $row->user_supervisor;
                        return view('components.production.share-line.supervisor', $dataShareLine);
                    })
                    ->addColumn('keterangan', function($row){
                        $dataShareLine['created_by'] = $row->created_by;
                        $dataShareLine['created_at'] = $row->created_at;
                        return view('components.production.share-line.date', $dataShareLine);
                    })
                    ->addColumn('sorting', function($row){
                        $dataShareLine['id'] = $row->id;
                        return view('components.production.share-line.sorting', $dataShareLine);
                    })
                    /* ->addColumn('action', function($row){
                        $dataShareLine['id'] = $row->id;
                        return view('components.production.share-line.button-action', $dataShareLine);
                    }) */
                    ->rawColumns([/* 'id', */'label','line','leader','shift','supervisor','keterangan','sorting'/* ,'action' */])
                    ->escapeColumns([])
                    ->make();
        }
    }

    public function get_count(Request $request, $id, $sid)
    {
        if ($request->ajax()) {
            $countTotalShareLine = DB::table('share_lines')
                ->where('status','Aktif')
                ->count();
            if ($countTotalShareLine) {
                return json_encode(['code'=>1,'count'=>$countTotalShareLine]);
            } else {
                return json_encode(['code'=>0,'count'=>'0']);
            }
        }
    }


    public function get_label_share_line(Request $request)
    {
        if($request->ajax()) {
            $listLabels = DB::table('productions')
            ->join('labels','labels.id','productions.id_label')
            ->select('productions.id','productions.id_label','labels.label as labels')
            /* ->where('productions.status','Aktif') */
            /* ->where('labels.status','Aktif') */
            ->get();

            $labelLists = '';
            $labelLists .= '<option value="default_option" disabled="disabled" selected="selected">- Pilih Label -</option>';
            foreach($listLabels as $key => $listLabels) {
                $labelLists .= '
                    <option value="'.$listLabels->id.'-'.$listLabels->id_label.'">'.$listLabels->labels.'</option>
                ';
            }


            $data = array(
                'label_lists'  => $labelLists,
                'code' => 1
            );
            return json_encode($data);
        }
    }

    public function get_net_gross_share_line(Request $request)
    {
        if($request->ajax()) {
            $newData = str_replace('-',',',$request['id']);
            $idData = explode(',',$newData);
            $netWeights = DB::table('production_details')
                            ->join('labels', 'labels.id', 'production_details.id_label')
                            ->select('production_details.*','labels.id')
                            ->where('production_details.id_production',$idData[0])
                            ->where('production_details.id_label', $idData[1])
                            ->pluck('production_details.berat_bersih')
                            ->sum();
            $grossWeights = DB::table('pre_crackings')
                            ->select('pre_crackings.*')
                            ->where('pre_crackings.id_production',$idData[0])
                            ->where('pre_crackings.id_label',$idData[1])
                            ->pluck('pre_crackings.berat_kusam')
                            ->sum();
            $net_weights = '';
            $net_weights .= $netWeights;
            $gross_weights = '';
            $gross_weights .= $grossWeights;
            $data = array(
                'net_weights'  => $net_weights,
                'gross_weights'  => $gross_weights,
                'code' => 1
            );
            return json_encode($data);
        }
    }

    public function get_leader_share_line(Request $request)
    {
        if($request->ajax()) {
            $listLeaders = DB::table('users')
            ->select('users.*')
            ->where('users.status','Aktif')
            ->get();
            $leaderLists = '';
            $leaderLists .= '<option value="default_option" disabled="disabled" selected="selected">- Pilih Label -</option>';
            foreach($listLeaders as $key => $listLeaders) {
                $leaderLists .= '
                    <option value="'.$listLeaders->id.'">'.$listLeaders->name.'</option>
                ';
            }
            $data = array(
                'leader_lists'  => $leaderLists,
                'code' => 1
            );
            return json_encode($data);
        }
    }

    public function get_user_share_line(Request $request)
    {
        if($request->ajax()) {
            $listUsers = DB::table('users')
            ->select('users.*')
            ->where('users.status','Aktif')
            ->get();
            $userLists = '';
            $userLists .= '<option value="default_option" disabled="disabled" selected="selected">- Pilih Label -</option>';
            foreach($listUsers as $key => $listUsers) {
                $userLists .= '
                    <option value="'.$listUsers->id.'">'.$listUsers->name.'</option>
                ';
            }
            $data = array(
                'user_lists'  => $userLists,
                'code' => 1
            );
            return json_encode($data);
        }
    }

    public function get_supervisor_share_line(Request $request)
    {
        if($request->ajax()) {
            $listSupervisor = DB::table('users')
            ->select('users.*')
            ->where('users.status','Aktif')
            ->get();
            $supervisorLists = '';
            $supervisorLists .= '<option value="default_option" disabled="disabled" selected="selected">- Pilih Label -</option>';
            foreach($listSupervisor as $key => $listSupervisor) {
                $supervisorLists .= '
                    <option value="'.$listSupervisor->id.'">'.$listSupervisor->name.'</option>
                ';
            }
            $data = array(
                'supervisor_lists'  => $supervisorLists,
                'code' => 1
            );
            return json_encode($data);
        }
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //if($request->ajax()) {
            $newData = str_replace('-',',',$request['id']);
            $idData = explode(',',$newData);
            $list_user = $request['id_user_line'];
            $list_user = implode(',', $list_user);
            $add_share_line = DB::table('share_lines')
            ->insert([
                'id_production'=>$idData[0],
                'id_label'=>$idData[1],
                'line'=>$request['line'],
                'id_leader'=>$request['id_leader'],
                'id_user_line'=>$list_user,
                'id_supervisor'=>$request['id_supervisor'],
                'shift'=>$request['shift'],
                'status'=>'Aktif',
                'created_by'=>Auth::user()->id,
                'created_at'=>Carbon::now(),
                'updated_by'=>Auth::user()->id,
                'updated_at'=>Carbon::now()
            ]);
            DB::table('histories')
            ->insert([
                'name_history'=>'Add Share Line',
                'content_history'=>'Tambah Share Line',
                'alert_history'=>'success',
                'action_history'=>'check',
                'created_by'=>Auth::user()->id,
                'created_at'=>Carbon::now(),
                'updated_by'=>Auth::user()->id,
                'updated_at'=>Carbon::now()
            ]);
            if($add_share_line) {
                return json_encode(['code'=>1,'message'=>'Simpan Share Line Berhasil.']);
            } else {
                return json_encode(['code'=>0,'message'=>'Simpan gagal, serta gagal ditambahkan ke Share Line.']);
            }
        //}
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\ShareLine  $shareLine
     * @return \Illuminate\Http\Response
     */
    public function show(ShareLine $shareLine)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\ShareLine  $shareLine
     * @return \Illuminate\Http\Response
     */
    public function edit(ShareLine $shareLine)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\ShareLine  $shareLine
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, ShareLine $shareLine)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\ShareLine  $shareLine
     * @return \Illuminate\Http\Response
     */
    public function destroy(ShareLine $shareLine)
    {
        //
    }
}
