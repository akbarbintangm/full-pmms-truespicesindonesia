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

class LineController extends Controller
{
    public function index()
    {
        $initialsName = Auth::user()->name;
        $name_array = explode(' ', trim($initialsName));
        $firstName = $name_array[0];
        $lastName = $name_array[count($name_array) - 1];
        $countTotalLine = DB::table('lines')->where('status',1)->count();
        return view('master/line', compact(
            'firstName',
            'lastName',
            'countTotalLine'
        ));
    }

    /* public function get_last_id_lines(Request $request) {
        if ($request->ajax()) {
            $lastID = DB::table('lines')->latest('line')->pluck('line')->first();
            $lastIDExploded = explode(' ',$lastID);
            $calcLastID = $lastIDExploded[1]+1;
            $lastIDImploded = $lastIDExploded[0].' '.$calcLastID;
            if ($lastID) {
                return json_encode(['code'=>1,'id'=>$lastIDImploded]);
            } else {
                return json_encode(['code'=>0,'id'=>'0']);
            }
        } else {
            return redirect()->back()->with('danger','Akses tidak diijinkan!');
        }
    } */

    public function get_count_lines(Request $request) {
        if ($request->ajax()) {
            $countTotalLine = DB::table('lines')->where('status',1)->count();
            if ($countTotalLine) {
                return json_encode(['code'=>1,'count'=>$countTotalLine]);
            } else {
                return json_encode(['code'=>0,'count'=>'0']);
            }
        } else {
            return redirect()->back()->with('danger','Akses tidak diijinkan!');
        }
    }

    public function get_all_lines(Request $request) {
        if ($request->ajax()) {
            $dataShifts = DB::table('lines')
                    ->join('users as users1','users1.id','lines.created_by')
                    ->select(
                        'lines.id',
                        'lines.line',
                        'lines.created_at',
                        'users1.name as created_by'
                    )
                    ->where('lines.status',1)
                    ;
            return Datatables::of($dataShifts)
                    ->addIndexColumn()
                    ->addColumn('line', function($row){
                        $dataShifts['line'] = $row->line;
                        return view('components.master.line.line', $dataShifts);
                    })
                    ->addColumn('keterangan', function($row){
                        $dataShifts['created_by'] = $row->created_by;
                        $dataShifts['created_at'] = $row->created_at;
                        return view('components.master.line.date', $dataShifts);
                    })
                    ->addColumn('action', function($row){
                        $dataShifts['id'] = $row->id;
                        $dataShifts['line'] = $row->line;
                        return view('components.master.line.button-action', $dataShifts);
                    })
                    ->rawColumns(['line','keterangan','action'])
                    ->escapeColumns([])
                    ->make();
        } else {
            return redirect()->back()->with('danger','Akses tidak diijinkan!');
        }
    }

    public function create(Request $request)
    {
        if($request->ajax()) {
            $lineUpper = Str::squish(Str::upper($request['line']));
            if(!str_contains($lineUpper, ' ')) {
                $checkData = DB::table('lines')->where('line',$lineUpper)->first();
                if (!$checkData) {
                    $addShift = DB::table('lines')
                        ->insert([
                            'line'=>$lineUpper,
                            'status'=>1,
                            'created_by'=>Auth::user()->id,
                            'created_at'=>Carbon::now(),
                            'updated_by'=>Auth::user()->id,
                            'updated_at'=>Carbon::now()
                        ]);
                    DB::table('histories')
                        ->insert([
                            'name_history'=>'Add Lines',
                            'content_history'=>'Tambah Line '.$lineUpper,
                            'alert_history'=>'success',
                            'action_history'=>'plus',
                            'status'=>1,
                            'created_by'=>Auth::user()->id,
                            'created_at'=>Carbon::now(),
                            'updated_by'=>Auth::user()->id,
                            'updated_at'=>Carbon::now()
                        ]);
                    if ($addShift) {
                        return json_encode(['code'=>1,'message'=>'Tambah Line '.$lineUpper.' berhasil']);
                    } else {
                        return json_encode(['code'=>0,'message'=>'Line '.$lineUpper.' gagal ditambahkan, mohon isikan dengan sekali lagi.']);
                    }
                } else {
                    return json_encode(['code'=>2,'message'=>'Data Line '.$lineUpper.' sudah ada di Database.']);
                }
            } else {
                return json_encode(['code'=>0,'message'=>'Line '.$lineUpper.' gagal ditambahkan, mohon isikan dengan sekali lagi. Error: Hanya diperbolehkan 1 Huruf.']);
            }
        } else {
            return redirect()->back()->with('danger','Akses tidak diijinkan!');
        }
    }

    public function update(Request $request, $id)
    {
        if($request->ajax()) {
            $lineUpper = Str::squish(Str::upper($request['line']));
            if(!str_contains($lineUpper, ' ')) {
                $checkDataShareLine = DB::table('share_lines')->where('line',$lineUpper)->first();
                $checkData = DB::table('lines')->whereNot('id',$id)->where('line',$lineUpper)->first();
                if (!$checkData) {
                    if(!$checkDataShareLine) {
                        $updateShift = DB::table('lines')
                            ->where('lines.id',$id)
                            ->update(array(
                                'line'=>$lineUpper,
                                'updated_by'=>Auth::user()->id,
                                'updated_at'=>Carbon::now()
                            ));
                        DB::table('histories')
                            ->insert([
                                'name_history'=>'Update Lines',
                                'content_history'=>'Update Line '.$lineUpper,
                                'alert_history'=>'warning',
                                'action_history'=>'edit',
                                'status'=>1,
                                'created_by'=>Auth::user()->id,
                                'created_at'=>Carbon::now(),
                                'updated_by'=>Auth::user()->id,
                                'updated_at'=>Carbon::now()
                            ]);
                        if ($updateShift) {
                            return json_encode(['code'=>1,'message'=>'Update Line '.$lineUpper.' berhasil']);
                        } else {
                            return json_encode(['code'=>0,'message'=>'Line '.$lineUpper.' gagal diupdate, mohon isikan dengan sekali lagi.']);
                        }
                    } else if ($checkDataShareLine) {
                        return json_encode(['code'=>2,'message'=>'Data Line '.$lineUpper.' sedang digunakan di Share Line.']);
                    } else {
                        return json_encode(['code'=>2,'message'=>'Data Line '.$lineUpper.' sedang digunakan di Data Lain.']);
                    }
                } else {
                    return json_encode(['code'=>2,'message'=>'Data Line '.$lineUpper.' sudah ada di Database']);
                }
            } else {
                return json_encode(['code'=>0,'messages'=>'Line '.$lineUpper.' gagal diupdate, mohon isikan dengan sekali lagi. Error: Hanya diperbolehkan 1 Huruf.']);
            }
        } else {
            return redirect()->back()->with('danger','Akses tidak diijinkan!');
        }
    }

    public function destroy(Request $request, $id)
    {
        if($request->ajax()) {
            $lines = $request['line'];
            $lineUpper = Str::upper($lines);
            $checkDataShareLine = DB::table('share_lines')->where('line',$lineUpper)->first();
            if(!$checkDataShareLine) {
                $deleteShift = DB::table('lines')->where('id',$id)->delete();
                DB::table('histories')
                    ->insert([
                        'name_history'=>'Delete Lines',
                        'content_history'=>'Hapus Line '.$lineUpper,
                        'alert_history'=>'danger',
                        'action_history'=>'trash',
                        'status'=>1,
                        'created_by'=>Auth::user()->id,
                        'created_at'=>Carbon::now(),
                        'updated_by'=>Auth::user()->id,
                        'updated_at'=>Carbon::now()
                    ]);
                if ($deleteShift) {
                    return json_encode(['code'=>1,'message'=>'Hapus Line '.$lineUpper.' berhasil']);
                } else {
                    return json_encode(['code'=>0,'message'=>'Line '.$lineUpper.' gagal dihapus, mohon isikan dengan sekali lagi.']);
                }
            } else if ($checkDataShareLine) {
                return json_encode(['code'=>2,'message'=>'Data Line '.$lineUpper.' sedang digunakan di Share Line.']);
            } else {
                return json_encode(['code'=>2,'message'=>'Data Line '.$lineUpper.' sedang digunakan di Data Lain.']);
            }
        } else {
            return redirect()->back()->with('danger','Akses tidak diijinkan!');
        }
    }
}
