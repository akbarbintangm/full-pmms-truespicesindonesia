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

class HistoryController extends Controller
{
    public function index()
    {
        //
    }

    public function create()
    {
        //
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

    public function update(Request $request)
    {
        //
    }

    public function destroy()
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
            foreach($allActivityNotifBar as $key=>$allActivityNotifBar) {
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
                'notifications'=>$notificationLists,
                'code'=>1
            );
            return json_encode($data);
        } else {
            return redirect()->back()->with('danger','Akses tidak diijinkan!');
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
                'dots_notifications'=>$notificationDots,
                'code'=>1
            );
            return json_encode($data);
        } else {
            return redirect()->back()->with('danger','Akses tidak diijinkan!');
        }
    }
}
