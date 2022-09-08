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

class ShareLineController extends Controller
{
    public function index(Request $request)
    {
        $initialsName = Auth::user()->name;
        $name_array = explode(' ',trim($initialsName));
        $firstName = $name_array[0];
        $lastName = $name_array[count($name_array)-1];
        $countTotalProduction = DB::table('share_lines')->where('status',1)->count();
        return view('produksi/share-line/share-line', compact(
            'firstName',
            'lastName',
            'countTotalProduction'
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
                                    'share_lines.id_label',
                                    'labels.label',
                                    'share_lines.line',
                                    'users_leader.name as user_leader',
                                    'share_lines.id_user_line as user_line',
                                    'users_supervisor.name as user_supervisor',
                                    'share_lines.shift',
                                    'share_lines.status',
                                    'share_lines.created_at',
                                    'users1.name as created_by'
                                );
            return Datatables::of($dataShareLine)
                    ->addIndexColumn()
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
                        $dataShareLine['id_production'] = $row->id_production;
                        $dataShareLine['id_label'] = $row->id_label;
                        return view('components.production.share-line.sorting', $dataShareLine);
                    })
                    ->addColumn('action', function($row){
                        $dataShareLine['id'] = $row->id;
                        $dataShareLine['id_production'] = $row->id_production;
                        $dataShareLine['label'] = $row->label;
                        $dataShareLine['shift'] = $row->shift;
                        $dataShareLine['line'] = $row->line;
                        $dataShareLine['user_line'] = $row->user_line;
                        $dataShareLine['user_leader'] = $row->user_leader;
                        $dataShareLine['user_supervisor'] = $row->user_supervisor;
                        return view('components.production.share-line.button-action', $dataShareLine);
                    })
                    ->rawColumns(['label','line','leader','shift','supervisor','keterangan','sorting','action'])
                    ->escapeColumns([])
                    ->make();
        } else {
            return redirect()->back()->with('danger','Akses tidak diijinkan!');
        }
    }

    public function get_lines_share_line(Request $request) {
        if ($request->ajax()) {
            $dataLines = DB::table('lines')
                ->select('lines.line','lines.id')
                ->where('lines.status',1)
                ->get()
                ->sortBy('lines.line');
            if($dataLines) {
                $BladeElement = '';
                foreach($dataLines as $key=>$dataLine) {
                    $idLoop = $dataLine->id;
                    $lowerLine = $dataLine->line;
                    $upperLine = $dataLine->line;
                    $BladeElement .= '
                        <li>
                            <div class="custom-control custom-radio custom-control-pro no-control"><input autocomplete="off" type="radio" class="custom-control-input" name="lines" id="line-'.$lowerLine.'"
                                    required="required" value="'.$dataLine->line.'"><label class="custom-control-label" for="line-'.$lowerLine.'"><strong>'.$dataLine->line.'</strong></label>
                            </div>
                        </li>
                    ';
                }
                $blade[] = [
                    'id' => $idLoop,
                    'lines_lower' => $lowerLine,
                    'lines_upper' => $upperLine,
                    'elements' => $BladeElement
                ];
                return json_encode(['code' => 1, 'message' => 'Data View Line Berhasil', 'elements' => $blade]);
            } else {
                return json_encode(['code' => 0, 'message' => 'Belum Mengisi Daftar Line', 'elements' => 'Line Kosong.']);
            }
        } else {
            return redirect()->back()->with('danger','Akses tidak diijinkan!');
        }
    }

    public function get_shift_share_line(Request $request) {
        if ($request->ajax()) {
            $term = trim($request->q);
            if (empty($term)) {
                $tags = DB::table('shifts')->select('shifts.*')->get();
                $formatted_tags = [];
                foreach ($tags as $tag) {
                    $formatted_tags[] = ['id' => $tag->id, 'text' => $tag->shift.' ('.$tag->work_hour_first.' - '.$tag->work_hour_last.' WIB)'];
                }
                return response()->json($formatted_tags);
            }
            $tags = DB::table('shifts')->select('shifts.*')
                ->where('shifts.shift', 'LIKE', "%$term%")
                ->orWhere('shifts.id', 'LIKE', "%$term%")
                ->orWhere('shifts.work_hour_first', 'LIKE', "%$term%")
                ->orWhere('shifts.work_hour_last', 'LIKE', "%$term%")
                ->get();
            $formatted_tags = [];
            foreach ($tags as $tag) {
                $formatted_tags[] = ['id' => $tag->id, 'text' => $tag->shift.' ('.$tag->work_hour_first.' - '.$tag->work_hour_last.' WIB)'];
            }
            return response()->json($formatted_tags);
        } else {
            return redirect()->back()->with('danger','Akses tidak diijinkan!');
        }
    }

    public function get_lines_update_share_line(Request $request) {
        if ($request->ajax()) {
            $dataLines = DB::table('lines')
                ->select('lines.line','lines.id')
                ->where('lines.status',1)
                ->get()
                ->sortBy('lines.line');
            if($dataLines) {
                $BladeElement = '';
                foreach($dataLines as $key=>$dataLine) {
                    $idLoop = $dataLine->id;
                    $lowerLine = $dataLine->line;
                    $upperLine = $dataLine->line;
                    $BladeElement .= '
                        <li>
                            <div class="custom-control custom-radio custom-control-pro no-control"><input autocomplete="off" type="radio" class="custom-control-input" name="lines_update" id="line-'.$lowerLine.'-update"
                                    required="required" value="'.$dataLine->line.'"><label class="custom-control-label" for="line-'.$lowerLine.'-update"><strong>'.$dataLine->line.'</strong></label>
                            </div>
                        </li>
                    ';
                }
                $blade[] = [
                    'id' => $idLoop,
                    'lines_lower' => $lowerLine,
                    'lines_upper' => $upperLine,
                    'elements' => $BladeElement
                ];
                return json_encode(['code' => 1, 'message' => 'Data View Line Berhasil', 'elements' => $blade]);
            } else {
                return json_encode(['code' => 0, 'message' => 'Belum Mengisi Daftar Line', 'elements' => 'Line Kosong.']);
            }
        } else {
            return redirect()->back()->with('danger','Akses tidak diijinkan!');
        }
    }

    public function get_count_share_line(Request $request)
    {
        if ($request->ajax()) {
            $countTotalShareLine = DB::table('share_lines')
                ->where('status',1)
                ->count();
            if ($countTotalShareLine) {
                return json_encode(['code'=>1,'count'=>$countTotalShareLine]);
            } else {
                return json_encode(['code'=>0,'count'=>'0']);
            }
        } else {
            return redirect()->back()->with('danger','Akses tidak diijinkan!');
        }
    }


    public function get_label_share_line(Request $request)
    {
        if($request->ajax()) {
            $term = trim($request->q);
            if (empty($term)) {
                $tags = DB::table('productions')
                        ->join('labels','labels.id','productions.id_label')
                        ->select('productions.id as id','productions.id_label as ids','labels.label as labels')
                        ->get();
                $formatted_tags = [];
                foreach ($tags as $tag) {
                    $formatted_tags[] = ['id' => $tag->id.'-'.$tag->ids, 'text' => $tag->labels];
                }
                return response()->json($formatted_tags);
            }
            $tags = DB::table('productions')
                        ->join('labels','labels.id','productions.id_label')
                        ->select('productions.id as id','productions.id_label as ids','labels.label as labels')
                        ->where('labels.label', 'LIKE', "%$term%")
                        ->get();
            $formatted_tags = [];
            foreach ($tags as $tag) {
                $formatted_tags[] = ['id' => $tag->id.'-'.$tag->ids, 'text' => $tag->labels];
            }
            return response()->json($formatted_tags);
        } else {
            return redirect()->back()->with('danger','Akses tidak diijinkan!');
        }
    }

    public function get_leader_share_line(Request $request)
    {
        if($request->ajax()) {
            $term = trim($request->q);
            if (empty($term)) {
                $tags = DB::table('users')
                        ->select('users.*')
                        ->where('users.status',1)
                        ->get();
                $formatted_tags = [];
                foreach ($tags as $tag) {
                    $formatted_tags[] = ['id' => $tag->id, 'text' => $tag->name];
                }
                return response()->json($formatted_tags);
            }
            $tags = DB::table('users')
                        ->select('users.*')
                        ->where('users.status',1)
                        ->where('users.name', 'LIKE', "%$term%")
                        ->get();
            $formatted_tags = [];
            foreach ($tags as $tag) {
                $formatted_tags[] = ['id' => $tag->id, 'text' => $tag->name];
            }
            return response()->json($formatted_tags);
        } else {
            return redirect()->back()->with('danger','Akses tidak diijinkan!');
        }
    }

    public function get_user_share_line(Request $request)
    {
        if($request->ajax()) {
            $term = trim($request->q);
            if (empty($term)) {
                $tags = DB::table('users')
                        ->select('users.*')
                        ->where('users.status',1)
                        ->get();
                $formatted_tags = [];
                foreach ($tags as $tag) {
                    $formatted_tags[] = ['id' => $tag->id, 'text' => $tag->name];
                }
                return response()->json($formatted_tags);
            }
            $tags = DB::table('users')
                        ->select('users.*')
                        ->where('users.status',1)
                        ->where('users.name', 'LIKE', "%$term%")
                        ->get();
            $formatted_tags = [];
            foreach ($tags as $tag) {
                $formatted_tags[] = ['id' => $tag->id, 'text' => $tag->name];
            }
            return response()->json($formatted_tags);
        } else {
            return redirect()->back()->with('danger','Akses tidak diijinkan!');
        }
    }

    public function get_supervisor_share_line(Request $request)
    {
        if($request->ajax()) {
            $term = trim($request->q);
            if (empty($term)) {
                $tags = DB::table('users')
                        ->select('users.*')
                        ->where('users.status',1)
                        ->get();
                $formatted_tags = [];
                foreach ($tags as $tag) {
                    $formatted_tags[] = ['id' => $tag->id, 'text' => $tag->name];
                }
                return response()->json($formatted_tags);
            }
            $tags = DB::table('users')
                        ->select('users.*')
                        ->where('users.status',1)
                        ->where('users.name', 'LIKE', "%$term%")
                        ->get();
            $formatted_tags = [];
            foreach ($tags as $tag) {
                $formatted_tags[] = ['id' => $tag->id, 'text' => $tag->name];
            }
            return response()->json($formatted_tags);
        } else {
            return redirect()->back()->with('danger','Akses tidak diijinkan!');
        }
    }

    public function get_net_gross_share_line(Request $request)
    {   /* UNUSED */
        if($request->ajax()) {
            /* $newData = str_replace('-',',',$request['id']);
            $idData = explode(',',$newData); */
            $netWeights = DB::table('production_details')
                            ->join('labels', 'labels.id', 'production_details.id_label')
                            ->select('production_details.*','labels.id')
                            //->where('production_details.id_production',$idData[0])
                            //->where('production_details.id_label', $idData[1])
                            ->where('production_details.id_production', $request['id'])
                            ->pluck('production_details.berat_bersih')
                            ->sum();
            /* $grossWeights = DB::table('pre_crackings')
                            ->select('pre_crackings.*')
                            //->where('pre_crackings.id_production',$idData[0])
                            //->where('pre_crackings.id_label',$idData[1])
                            ->where('production_details.id_label', $request['id'])
                            ->pluck('pre_crackings.berat_kusam')
                            ->sum(); */
            $net_weights = '';
            $gross_weights = '';
            $net_weights .= $netWeights;
            $gross_weights .= /* $grossWeights */'';
            $data = array(
                'net_weights'=>$net_weights,
                'gross_weights'=>$gross_weights,
                'code'=>1
            );
            return json_encode($data);
        } else {
            return redirect()->back()->with('danger','Akses tidak diijinkan!');
        }
    }

    public function store(Request $request)
    {
        if($request->ajax()) {
            $newData = str_replace('-',',',$request['id_label']);
            $idData = explode(',',$newData);
            $list_user = $request['id_user_line'];
            $list_user = implode(',', $list_user);
            $pluck_label = DB::table('labels')->where('labels.id', $idData[1])->pluck('labels.label')->first();
            $add_share_line = DB::table('share_lines')
            ->insert([
                'id_production'=>$idData[0],
                'id_label'=>$idData[1],
                'line'=>$request['line'],
                'id_leader'=>$request['id_leader'],
                'id_user_line'=>$list_user,
                'id_supervisor'=>$request['id_supervisor'],
                'shift'=>$request['shift'],
                'status'=>1,
                'created_by'=>Auth::user()->id,
                'created_at'=>Carbon::now(),
                'updated_by'=>Auth::user()->id,
                'updated_at'=>Carbon::now()
            ]);
            DB::table('histories')
            ->insert([
                'name_history'=>'Add Share Line',
                'content_history'=>'Tambah Share Line - '.$pluck_label,
                'alert_history'=>'success',
                'action_history'=>'plus',
                'status'=>1,
                'created_by'=>Auth::user()->id,
                'created_at'=>Carbon::now(),
                'updated_by'=>Auth::user()->id,
                'updated_at'=>Carbon::now()
            ]);
            if($add_share_line) {
                return json_encode(['code'=>1,'message'=>'Simpan Share Line Berhasil. '.$pluck_label]);
            } else {
                return json_encode(['code'=>0,'message'=>'Simpan Share Line '.$pluck_label.' gagal']);
            }
        } else {
            return redirect()->back()->with('danger','Akses tidak diijinkan!');
        }
    }

    public function update(Request $request, $id)
    {
        if($request->ajax()) {
            $newData = str_replace('-',',',$request['id_label']);
            $idData = explode(',',$newData);
            $list_user = $request['id_user_line'];
            $list_user = implode(',', $list_user);
            $pluck_label = DB::table('labels')->where('labels.id', $idData[1])->pluck('labels.label')->first();
            $update_share_line = DB::table('share_lines')
            ->where('share_lines.id',$id)
            ->update(array(
                'id_production'=>$idData[0],
                'id_label'=>$idData[1],
                'line'=>$request['line'],
                'id_leader'=>$request['id_leader'],
                'id_user_line'=>$list_user,
                'id_supervisor'=>$request['id_supervisor'],
                'shift'=>$request['shift'],
                'updated_by'=>Auth::user()->id,
                'updated_at'=>Carbon::now()
            ));
            DB::table('histories')
            ->insert([
                'name_history'=>'Update Share Line',
                'content_history'=>'Update Share Line - '.$pluck_label,
                'alert_history'=>'warning',
                'action_history'=>'edit',
                'status'=>1,
                'created_by'=>Auth::user()->id,
                'created_at'=>Carbon::now(),
                'updated_by'=>Auth::user()->id,
                'updated_at'=>Carbon::now()
            ]);
            if($update_share_line) {
                return json_encode(['code'=>1,'message'=>'Update Share Line '.$pluck_label.' berhasil.']);
            } else {
                return json_encode(['code'=>0,'message'=>'Update Share Line '.$pluck_label.' gagal.']);
            }
        } else {
            return redirect()->back()->with('danger','Akses tidak diijinkan!');
        }
    }

    public function destroy(Request $request, $id)
    {
        if ($request->ajax()) {
            $newDataLine = DB::table('share_lines')->where('id',$id)->pluck('line')->first();
            $newDataLabel = DB::table('share_lines')->where('id',$id)->pluck('id_label')->first();
            $pluck_label = DB::table('labels')->where('labels.id', $newDataLabel)->pluck('labels.label')->first();
            $checkDataSorting = DB::table('sortings')->where('id_share_line',$id)->first();
            $checkDataCutting = DB::table('cuttings')->where('id_share_line',$id)->first();
            $checkDataReprocess = DB::table('reprocesses')->where('id_share_line',$id)->first();
            $checkDataUV = DB::table('ultraviolets')->where('id_share_line',$id)->first();
            if((!$checkDataSorting) && (!$checkDataCutting) && (!$checkDataReprocess) && (!$checkDataUV)) {
                $deleteShareLine = DB::table('share_lines')
                    ->where('share_lines.id', $id)
                    ->delete();
                /* DB::table('sortings')
                    ->where('sortings.id_share_line', $id)
                    ->delete();
                DB::table('ultraviolets')
                    ->where('ultraviolets.id_share_line', $id)
                    ->delete(); */
                DB::table('histories')
                    ->insert([
                        'name_history'=>'Delete Share Line',
                        'content_history'=>'Hapus Share Line Berhasil - Line '.$newDataLine.', Label '.$pluck_label,
                        'alert_history'=>'danger',
                        'action_history'=>'trash',
                        'status'=>1,
                        'created_by'=>Auth::user()->id,
                        'created_at'=>Carbon::now(),
                        'updated_by'=>Auth::user()->id,
                        'updated_at'=>Carbon::now()
                    ]);
                if($deleteShareLine) {
                    return json_encode(['code'=>1,'message'=>'Share Line berhasil dihapus - Line '.$newDataLine.', Label '.$pluck_label]);
                } else {
                    return json_encode(['code'=>0,'message'=>'Share Line gagal dihapus, mohon coba lagi.']);
                }
            } else if($checkDataSorting) {
                return json_encode(['code'=>2,'message'=>'Share Line '.$newDataLine.' dengan Label '.$pluck_label.' <br> Terhubung di Sortir']);
            } else if($checkDataCutting) {
                return json_encode(['code'=>2,'message'=>'Share Line '.$newDataLine.' dengan Label '.$pluck_label.' <br> Terhubung di Cutting.']);
            } else if($checkDataReprocess) {
                return json_encode(['code'=>2,'message'=>'Share Line '.$newDataLine.' dengan Label '.$pluck_label.' <br> Terhubung di Reproses.']);
            } else if($checkDataUV) {
                return json_encode(['code'=>2,'message'=>'Share Line '.$newDataLine.' dengan Label '.$pluck_label.' <br> Terhubung di Ultraviolet.']);
            } else {
                return json_encode(['code'=>2,'message'=>'Share Line '.$newDataLine.' dengan Label '.$pluck_label.' <br> Terhubung di Data Lain.']);
            }
        } else {
            return redirect()->back()->with('danger','Akses tidak diijinkan!');
        }
    }
}
