<?php

namespace App\Http\Controllers;

use App\Models\History;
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

class HistoryController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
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
     * @param  \App\Models\History  $history
     * @return \Illuminate\Http\Response
     */
    public function show(History $history)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\History  $history
     * @return \Illuminate\Http\Response
     */
    public function edit(History $history)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\History  $history
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, History $history)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\History  $history
     * @return \Illuminate\Http\Response
     */
    public function destroy(History $history)
    {
        //
    }

    public function notifications(Request $request)
    {
        if ($request->ajax()) {
            $allActivityNotifBar = DB::table('histories')
                ->join('users','users.id','histories.created_by')
                ->where('histories.created_by',Auth::user()->id)
                ->select(
                    'histories.name_history',
                    'histories.content_history',
                    'histories.alert_history',
                    'histories.action_history',
                    'histories.created_at'
                )
                ->orderBy('histories.created_at','DESC')
                ->paginate(5);
            $notificationLists = '';
            foreach($allActivityNotifBar as $key => $allActivityNotifBar) {
                $diffTime = Carbon::parse($allActivityNotifBar->created_at)->diffForHumans();
                $notificationLists .= '
                    <div class="nk-notification-item dropdown-inner">
                        <div class="nk-notification-icon">
                            <em class="icon icon-circle bg-'.$allActivityNotifBar->alert_history.'-dim ni ni-'.$allActivityNotifBar->action_history.'"></em>
                        </div>
                        <div class="nk-notification-content">
                            <div class="nk-notification-text">'.$allActivityNotifBar->content_history.'</div>
                            <div class="nk-notification-time">'.$diffTime.'</div>
                        </div>
                    </div>
                ';
            }
            $data = array(
                'notifications'  => $notificationLists,
                'code' => 1
            );
            return json_encode($data);
        }
    }

    public function get_notifications(Request $request)
    {
        if ($request->ajax()) {
            $getAllActivityNotifBar = DB::table('histories')
                ->join('users','users.id','histories.created_by')
                ->where('histories.created_by',Auth::user()->id)
                ->where('histories.created_at', '=', Carbon::now())
                ->select(
                    'histories.name_history',
                    'histories.content_history',
                    'histories.alert_history',
                    'histories.action_history',
                    'histories.created_at'
                )
                ->first();
            $notificationDots = '';
            if($getAllActivityNotifBar) {
                $notificationDots .= 'icon-status-success';
            } else {
                $notificationDots .= 'icon-status-success';
            }
            $data = array(
                'dots_notifications'  => $notificationDots,
                'code' => 1
            );
            return json_encode($data);
        }
    }
}
