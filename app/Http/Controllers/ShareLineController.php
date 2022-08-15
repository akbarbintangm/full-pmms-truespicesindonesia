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
        return view('produksi/share-line', compact(
            'firstName',
            'lastName',
            'countTotalProduction'
        ));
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
            ->select('productions.id_label','labels.label as labels')
            /* ->where('productions.status','Aktif') */
            /* ->where('labels.status','Aktif') */
            ->get();
            $labelLists = '';
            $labelLists .= '<option value="default_option" disabled="disabled" selected="selected">- Pilih Label -</option>';
            foreach($listLabels as $key => $listLabels) {
                $labelLists .= '
                    <option value="'.$listLabels->id_label.'">'.$listLabels->labels.'</option>
                ';
            }
            $data = array(
                'label_lists'  => $labelLists,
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
        //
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
