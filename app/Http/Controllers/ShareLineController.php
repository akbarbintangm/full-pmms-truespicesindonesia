<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;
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
        return view('produksi/share-line/share-line', compact(
            'firstName',
            'lastName',
        ));
    }

    public function get_share_line(Request $request)
    {
        if ($request->ajax()) {
            $dataShareLine = DB::table('share_lines')
                ->join('shifts','shifts.id','share_lines.shift')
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
                    'shifts.shift',
                    'shifts.work_hour_first',
                    'shifts.work_hour_last',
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
                        $shiftShareLine = $row->work_hour_first . ' - ' . $row->work_hour_last;
                        $getUserShareLine = DB::table('share_lines')
                            ->where('share_lines.id',$row->id)
                            ->pluck('share_lines.id_user_line')
                            ->first();
                        $explodedUserLine = explode(',',$getUserShareLine);
                        $userShareLine = DB::table('users')
                            ->select('users.name')
                            ->whereIn('users.id',$explodedUserLine)
                            ->get();
                        $dataShareLine['id'] = $row->id;
                        $dataShareLine['id_production'] = $row->id_production;
                        $dataShareLine['label'] = $row->label;
                        $dataShareLine['shift'] = $shiftShareLine;
                        $dataShareLine['line'] = $row->line;
                        $dataShareLine['user_line'] = $userShareLine;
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

    public function get_lines_share_line(Request $request)
    {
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

    public function get_shift_share_line(Request $request)
    {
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

    public function get_lines_update_share_line(Request $request)
    {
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
                        ->join('shifts','shifts.id','productions.shift')
                        ->join('labels','labels.id','productions.id_label')
                        ->select('productions.id as id','productions.tanggal_permintaan as tanggal_permintaan','shifts.shift as shift','productions.id_label as ids','labels.label as labels', 'productions.updated_at' )
                        ->get();
                $formatted_tags = [];
                foreach ($tags as $tag) {
                    $date = date('d M Y H:i:s', strtotime($tag->updated_at));
                    $formatted_tags[] = ['id' => $tag->id.'-'.$tag->ids, 'text' => $tag->labels . ' ['.$tag->shift.' - '.$date .' WIB]'];
                }
                return response()->json($formatted_tags);
            }
            $tags = DB::table('productions')
                        ->join('shifts','shifts.id','productions.shift')
                        ->join('labels','labels.id','productions.id_label')
                        ->select('productions.id as id','productions.tanggal_permintaan as tanggal_permintaan','shifts.shift as shift','productions.id_label as ids','labels.label as labels', 'productions.updated_at' )
                        ->where('labels.label', 'LIKE', "%$term%")
                        ->get();
            $formatted_tags = [];
            foreach ($tags as $tag) {
                $date = date('d M Y H:i:s', strtotime($tag->updated_at));
                $formatted_tags[] = ['id' => $tag->id.'-'.$tag->ids, 'text' => $tag->labels . ' ['.$tag->shift.' - '.$date .' WIB]'];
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

    public function view_sh(Request $request, $data) {
        if ($request->ajax()) {
            $exploded = str_replace('-',',',$data);
            $labels = explode(',',$exploded);
            return json_encode(['code'=>1,'message'=>'View Table Sisa Hasil Finish UV dan Reject UV berhasil.','id_production'=>$labels[0],'id_label'=>$labels[1]]);
        } else {
            return redirect()->back()->with('danger','Akses tidak diijinkan!');
        }
    }

    public function all_finish_sh(Request $request, $idp, $idl) {
        if ($request->ajax()) {
            $tableSHFinish = DB::table('ultraviolets')
                ->join('users as users1', 'users1.id', 'ultraviolets.created_by')
                ->select('ultraviolets.*','users1.name')
                ->where('ultraviolets.status_sorting',1)
                ->where('ultraviolets.status_final',1)
                ->where('ultraviolets.id_production',$idp)
                ->where('ultraviolets.id_label',$idl)
                ->whereIn('ultraviolets.status_ultraviolet',[93])
                ->get();
            $tableSHFinishFromUV = DB::table('ultraviolets')
                ->join('users as users1', 'users1.id', 'ultraviolets.created_by')
                ->select('ultraviolets.*','users1.name')
                ->where('ultraviolets.status_sorting',1)
                ->where('ultraviolets.status_final',1)
                ->where('ultraviolets.id_production',$idp)
                ->where('ultraviolets.id_label',$idl)
                ->whereNotIn('ultraviolets.status_ultraviolet',[94,96,97,98,99])
                ->whereNot('ultraviolets.berat_bruto_ultraviolet',0)
                ->whereNot('ultraviolets.berat_keranjang_ultraviolet',0)
                ->whereNot('ultraviolets.berat_netto_ultraviolet',0)
                ->whereNot('ultraviolets.susut_ultraviolet',null)
                ->whereNot('ultraviolets.total_berat',null)
                ->whereNot('ultraviolets.ketentuan_karung',null)
                ->whereNot('ultraviolets.hasil_bagi_karung',null)
                ->whereNot('ultraviolets.sisa_hasil_berat',null)
                ->whereNot('ultraviolets.sisa_hasil_berat_sh',null)
                ->groupBy('ultraviolets.produk_bahan_baku')
                ->get();
            $dataSHFinish = [];
            foreach($tableSHFinish as $key=>$tableSHFinish) {
                $dataReturnSHFinish['status'] = 'printed';
                $dataReturnSHFinish['id'] = $tableSHFinish->id;
                $dataReturnSHFinish['produk_bahan_baku'] = $tableSHFinish->produk_bahan_baku;
                $dataReturnSHFinish['label_ultraviolet'] = $tableSHFinish->label_ultraviolet;
                $dataReturnSHFinish['total_berat'] = $tableSHFinish->total_berat;
                $dataReturnSHFinish['sisa_hasil_berat'] = $tableSHFinish->sisa_hasil_berat;
                $dataReturnSHFinish['user'] = $tableSHFinish->name;
                $number = View::make('components.production.share-line.sh.finish.number', $dataReturnSHFinish);
                $product = View::make('components.production.share-line.sh.finish.product', $dataReturnSHFinish);
                $label = View::make('components.production.share-line.sh.finish.label', $dataReturnSHFinish);
                $remainingResult = View::make('components.production.share-line.sh.finish.remaining-result', $dataReturnSHFinish);
                $sack = View::make('components.production.share-line.sh.finish.sack', $dataReturnSHFinish);
                $result = View::make('components.production.share-line.sh.finish.result', $dataReturnSHFinish);
                $printed = View::make('components.production.share-line.sh.finish.printed', $dataReturnSHFinish);
                $save = View::make('components.production.share-line.sh.finish.save', $dataReturnSHFinish);
                $reset = View::make('components.production.share-line.sh.finish.reset', $dataReturnSHFinish);
                $copy = View::make('components.production.share-line.sh.finish.copy', $dataReturnSHFinish);
                array_push($dataSHFinish, [
                    'number'=>"$number",
                    'product'=>"$product",
                    'label'=>"$label",
                    'remaining_result'=>"$remainingResult",
                    'sack'=>"$sack",
                    'result'=>"$result",
                    'printed'=>"$printed",
                    'save'=>"$save",
                    'reset'=>"$reset",
                    'copy'=>"$copy",
                    'code'=>1
                ]);
            }
            foreach($tableSHFinishFromUV as $key=>$tableSHFinishFromUV) {
                $totalWeight = DB::table('ultraviolets')
                    ->select('ultraviolets.*')
                    ->where('ultraviolets.status_sorting',1)
                    ->where('ultraviolets.status_final',1)
                    ->where('ultraviolets.id_production',$idp)
                    ->where('ultraviolets.id_label',$idl)
                    ->where('ultraviolets.produk_bahan_baku',$tableSHFinishFromUV->produk_bahan_baku)
                    ->whereNotIn('ultraviolets.status_ultraviolet',[93,94,96,97,98,99])
                    ->whereNot('ultraviolets.berat_bruto_ultraviolet',0)
                    ->whereNot('ultraviolets.berat_keranjang_ultraviolet',0)
                    ->whereNot('ultraviolets.berat_netto_ultraviolet',0)
                    ->whereNot('ultraviolets.susut_ultraviolet',null)
                    ->whereNot('ultraviolets.total_berat',null)
                    //->whereNot('ultraviolets.ketentuan_karung',null)
                    //->whereNot('ultraviolets.hasil_bagi_karung',null)
                    //->whereNot('ultraviolets.sisa_hasil_berat',null)
                    ->pluck('ultraviolets.sisa_hasil_berat_sh')
                    ->sum();
                $dataReturnSHFinish['status'] = 'unprinted';
                $dataReturnSHFinish['id'] = 0;
                $dataReturnSHFinish['produk_bahan_baku'] = $tableSHFinishFromUV->produk_bahan_baku;
                $dataReturnSHFinish['label_ultraviolet'] = '';
                $dataReturnSHFinish['total_weight'] = $totalWeight;
                $dataReturnSHFinish['total_final'] = 0;
                $dataReturnSHFinish['user'] = $tableSHFinishFromUV->name;
                $number = View::make('components.production.share-line.sh.finish.number', $dataReturnSHFinish);
                $product = View::make('components.production.share-line.sh.finish.product', $dataReturnSHFinish);
                $label = View::make('components.production.share-line.sh.finish.label', $dataReturnSHFinish);
                $remainingResult = View::make('components.production.share-line.sh.finish.remaining-result', $dataReturnSHFinish);
                $sack = View::make('components.production.share-line.sh.finish.sack', $dataReturnSHFinish);
                $result = View::make('components.production.share-line.sh.finish.result', $dataReturnSHFinish);
                $printed = View::make('components.production.share-line.sh.finish.printed', $dataReturnSHFinish);
                $save = View::make('components.production.share-line.sh.finish.save', $dataReturnSHFinish);
                $reset = View::make('components.production.share-line.sh.finish.reset', $dataReturnSHFinish);
                $copy = View::make('components.production.share-line.sh.finish.copy', $dataReturnSHFinish);
                array_push($dataSHFinish, [
                    'number'=>"$number",
                    'product'=>"$product",
                    'label'=>"$label",
                    'remaining_result'=>"$remainingResult",
                    'sack'=>"$sack",
                    'result'=>"$result",
                    'printed'=>"$printed",
                    'save'=>"$save",
                    'reset'=>"$reset",
                    'copy'=>"$copy",
                    'code'=>1
                ]);
            }
            return json_encode($dataSHFinish);
        } else {
            return redirect()->back()->with('danger','Akses tidak diijinkan!');
        }
    }

    public function all_sorting_cutting_sh(Request $request, $idp, $idl) {
        if ($request->ajax()) {
            $tableSHSortingCutting = DB::table('ultraviolets')
                ->join('users as users1', 'users1.id', 'ultraviolets.created_by')
                ->select('ultraviolets.*','users1.name')
                ->where('ultraviolets.status_sorting',0)
                ->where('ultraviolets.status_final',1)
                ->where('ultraviolets.id_production',$idp)
                ->where('ultraviolets.id_label',$idl)
                ->whereIn('ultraviolets.status_ultraviolet',[93])
                ->get();
            $tableSHSortingCuttingFromUV = DB::table('ultraviolets')
                ->join('users as users1', 'users1.id', 'ultraviolets.created_by')
                ->select('ultraviolets.*','users1.name')
                ->where('ultraviolets.status_sorting',0)
                ->where('ultraviolets.status_final',1)
                ->where('ultraviolets.id_production',$idp)
                ->where('ultraviolets.id_label',$idl)
                ->whereNotIn('ultraviolets.status_ultraviolet',[94,96,97,98,99])
                ->whereNot('ultraviolets.berat_bruto_ultraviolet',0)
                ->whereNot('ultraviolets.berat_keranjang_ultraviolet',0)
                ->whereNot('ultraviolets.berat_netto_ultraviolet',0)
                ->whereNot('ultraviolets.susut_ultraviolet',null)
                ->whereNot('ultraviolets.total_berat',null)
                //->whereNot('ultraviolets.ketentuan_karung',null)
                //->whereNot('ultraviolets.hasil_bagi_karung',null)
                //->whereNot('ultraviolets.sisa_hasil_berat',null)
                //->whereNot('ultraviolets.sisa_hasil_berat_sh',null)
                ->groupBy('ultraviolets.produk_bahan_baku')
                ->get();
            $dataSHSortingCutting = [];
            foreach($tableSHSortingCutting as $key=>$tableSHSortingCutting) {
                $dataReturnSHSortingCutting['status'] = 'printed';
                $dataReturnSHSortingCutting['id'] = $tableSHSortingCutting->id;
                $dataReturnSHSortingCutting['produk_bahan_baku'] = $tableSHSortingCutting->produk_bahan_baku;
                $dataReturnSHSortingCutting['label_ultraviolet'] = $tableSHSortingCutting->label_ultraviolet;
                $dataReturnSHSortingCutting['total_berat'] = $tableSHSortingCutting->total_berat;
                //$dataReturnSHSortingCutting['sisa_hasil_berat'] = $tableSHSortingCutting->sisa_hasil_berat;
                $dataReturnSHSortingCutting['user'] = $tableSHSortingCutting->name;
                $number = View::make('components.production.share-line.sh.sorting-cutting.number', $dataReturnSHSortingCutting);
                $product = View::make('components.production.share-line.sh.sorting-cutting.product', $dataReturnSHSortingCutting);
                $label = View::make('components.production.share-line.sh.sorting-cutting.label', $dataReturnSHSortingCutting);
                $remainingResult = View::make('components.production.share-line.sh.sorting-cutting.remaining-result', $dataReturnSHSortingCutting);
                //$sack = View::make('components.production.share-line.sh.sorting-cutting.sack', $dataReturnSHSortingCutting);
                //$result = View::make('components.production.share-line.sh.sorting-cutting.result', $dataReturnSHSortingCutting);
                $printed = View::make('components.production.share-line.sh.sorting-cutting.printed', $dataReturnSHSortingCutting);
                $save = View::make('components.production.share-line.sh.sorting-cutting.save', $dataReturnSHSortingCutting);
                $reset = View::make('components.production.share-line.sh.sorting-cutting.reset', $dataReturnSHSortingCutting);
                $copy = View::make('components.production.share-line.sh.sorting-cutting.copy', $dataReturnSHSortingCutting);
                array_push($dataSHSortingCutting, [
                    'number'=>"$number",
                    'product'=>"$product",
                    'label'=>"$label",
                    'remaining_result'=>"$remainingResult",
                    //'sack'=>"$sack",
                    //'result'=>"$result",
                    'printed'=>"$printed",
                    'save'=>"$save",
                    'reset'=>"$reset",
                    'copy'=>"$copy",
                    'code'=>1
                ]);
            }
            foreach($tableSHSortingCuttingFromUV as $key=>$tableSHSortingCuttingFromUV) {
                $totalWeight = DB::table('ultraviolets')
                    ->select('ultraviolets.*')
                    ->where('ultraviolets.status_sorting',0)
                    ->where('ultraviolets.status_final',1)
                    ->where('ultraviolets.id_production',$idp)
                    ->where('ultraviolets.id_label',$idl)
                    ->where('ultraviolets.produk_bahan_baku',$tableSHSortingCuttingFromUV->produk_bahan_baku)
                    ->whereNotIn('ultraviolets.status_ultraviolet',[93,94,96,97,98,99])
                    ->whereNot('ultraviolets.berat_bruto_ultraviolet',0)
                    ->whereNot('ultraviolets.berat_keranjang_ultraviolet',0)
                    ->whereNot('ultraviolets.berat_netto_ultraviolet',0)
                    ->whereNot('ultraviolets.susut_ultraviolet',null)
                    ->whereNot('ultraviolets.total_berat',null)
                    //->whereNot('ultraviolets.ketentuan_karung',null)
                    //->whereNot('ultraviolets.hasil_bagi_karung',null)
                    //->whereNot('ultraviolets.sisa_hasil_berat',null)
                    ->pluck('ultraviolets.total_berat')
                    ->sum();
                $dataReturnSHSortingCutting['status'] = 'unprinted';
                $dataReturnSHSortingCutting['id'] = 0;
                $dataReturnSHSortingCutting['produk_bahan_baku'] = $tableSHSortingCuttingFromUV->produk_bahan_baku;
                $dataReturnSHSortingCutting['label_ultraviolet'] = '';
                $dataReturnSHSortingCutting['total_weight'] = $totalWeight;
                //$dataReturnSHSortingCutting['total_final'] = 0;
                $dataReturnSHSortingCutting['user'] = $tableSHSortingCuttingFromUV->name;
                $number = View::make('components.production.share-line.sh.sorting-cutting.number', $dataReturnSHSortingCutting);
                $product = View::make('components.production.share-line.sh.sorting-cutting.product', $dataReturnSHSortingCutting);
                $label = View::make('components.production.share-line.sh.sorting-cutting.label', $dataReturnSHSortingCutting);
                $remainingResult = View::make('components.production.share-line.sh.sorting-cutting.remaining-result', $dataReturnSHSortingCutting);
                //$sack = View::make('components.production.share-line.sh.sorting-cutting.sack', $dataReturnSHSortingCutting);
                //$result = View::make('components.production.share-line.sh.sorting-cutting.result', $dataReturnSHSortingCutting);
                $printed = View::make('components.production.share-line.sh.sorting-cutting.printed', $dataReturnSHSortingCutting);
                $save = View::make('components.production.share-line.sh.sorting-cutting.save', $dataReturnSHSortingCutting);
                $reset = View::make('components.production.share-line.sh.sorting-cutting.reset', $dataReturnSHSortingCutting);
                $copy = View::make('components.production.share-line.sh.sorting-cutting.copy', $dataReturnSHSortingCutting);
                array_push($dataSHSortingCutting, [
                    'number'=>"$number",
                    'product'=>"$product",
                    'label'=>"$label",
                    'remaining_result'=>"$remainingResult",
                    //'sack'=>"$sack",
                    //'result'=>"$result",
                    'printed'=>"$printed",
                    'save'=>"$save",
                    'reset'=>"$reset",
                    'copy'=>"$copy",
                    'code'=>1
                ]);
            }
            return json_encode($dataSHSortingCutting);
        } else {
            return redirect()->back()->with('danger','Akses tidak diijinkan!');
        }
    }

    public function all_reject_sh(Request $request, $idp, $idl) {
        if ($request->ajax()) {
            $tableSHReject = DB::table('ultraviolets')
                ->join('users as users1', 'users1.id', 'ultraviolets.created_by')
                ->select('ultraviolets.*','users1.name')
                ->where('ultraviolets.status_sorting',0)
                ->where('ultraviolets.status_final',0)
                ->where('ultraviolets.id_production',$idp)
                ->where('ultraviolets.id_label',$idl)
                ->whereIn('ultraviolets.status_ultraviolet',[93])
                ->get();
            $tableSHRejectFromUV = DB::table('ultraviolets')
                ->join('users as users1', 'users1.id', 'ultraviolets.created_by')
                ->select('ultraviolets.*','users1.name')
                ->where('ultraviolets.status_sorting',0)
                ->where('ultraviolets.status_final',0)
                ->where('ultraviolets.id_production',$idp)
                ->where('ultraviolets.id_label',$idl)
                ->whereNotIn('ultraviolets.status_ultraviolet',[94,96,97,98,99])
                //->whereNot('ultraviolets.berat_bruto_ultraviolet',0)
                //->whereNot('ultraviolets.berat_keranjang_ultraviolet',0)
                //->whereNot('ultraviolets.berat_netto_ultraviolet',0)
                //->whereNot('ultraviolets.susut_ultraviolet',null)
                ->whereNot('ultraviolets.total_berat',null)
                //->whereNot('ultraviolets.ketentuan_karung',null)
                //->whereNot('ultraviolets.hasil_bagi_karung',null)
                //->whereNot('ultraviolets.sisa_hasil_berat',null)
                //->whereNot('ultraviolets.sisa_hasil_berat_sh',null)
                ->groupBy('ultraviolets.produk_bahan_baku')
                ->get();
            $dataSHReject = [];
            foreach($tableSHReject as $key=>$tableSHReject) {
                $dataReturnSHReject['status'] = 'printed';
                $dataReturnSHReject['id'] = $tableSHReject->id;
                $dataReturnSHReject['produk_bahan_baku'] = $tableSHReject->produk_bahan_baku;
                $dataReturnSHReject['label_ultraviolet'] = $tableSHReject->label_ultraviolet;
                $dataReturnSHReject['total_berat'] = $tableSHReject->total_berat;
                //$dataReturnSHReject['sisa_hasil_berat'] = $tableSHReject->sisa_hasil_berat;
                $dataReturnSHReject['user'] = $tableSHReject->name;
                $number = View::make('components.production.share-line.sh.sorting-cutting.number', $dataReturnSHReject);
                $product = View::make('components.production.share-line.sh.sorting-cutting.product', $dataReturnSHReject);
                $label = View::make('components.production.share-line.sh.sorting-cutting.label', $dataReturnSHReject);
                $remainingResult = View::make('components.production.share-line.sh.sorting-cutting.remaining-result', $dataReturnSHReject);
                //$sack = View::make('components.production.share-line.sh.sorting-cutting.sack', $dataReturnSHReject);
                //$result = View::make('components.production.share-line.sh.sorting-cutting.result', $dataReturnSHReject);
                $printed = View::make('components.production.share-line.sh.sorting-cutting.printed', $dataReturnSHReject);
                $save = View::make('components.production.share-line.sh.sorting-cutting.save', $dataReturnSHReject);
                $reset = View::make('components.production.share-line.sh.sorting-cutting.reset', $dataReturnSHReject);
                $copy = View::make('components.production.share-line.sh.sorting-cutting.copy', $dataReturnSHReject);
                array_push($dataSHReject, [
                    'number'=>"$number",
                    'product'=>"$product",
                    'label'=>"$label",
                    'remaining_result'=>"$remainingResult",
                    //'sack'=>"$sack",
                    //'result'=>"$result",
                    'printed'=>"$printed",
                    'save'=>"$save",
                    'reset'=>"$reset",
                    'copy'=>"$copy",
                    'code'=>1
                ]);
            }
            foreach($tableSHRejectFromUV as $key=>$tableSHRejectFromUV) {
                $totalWeight = DB::table('ultraviolets')
                    ->select('ultraviolets.*')
                    ->where('ultraviolets.status_sorting',0)
                    ->where('ultraviolets.status_final',0)
                    ->where('ultraviolets.id_production',$idp)
                    ->where('ultraviolets.id_label',$idl)
                    ->where('ultraviolets.produk_bahan_baku',$tableSHRejectFromUV->produk_bahan_baku)
                    ->whereNotIn('ultraviolets.status_ultraviolet',[93,94,96,97,98,99])
                    //->whereNot('ultraviolets.berat_bruto_ultraviolet',0)
                    //->whereNot('ultraviolets.berat_keranjang_ultraviolet',0)
                    //->whereNot('ultraviolets.berat_netto_ultraviolet',0)
                    //->whereNot('ultraviolets.susut_ultraviolet',null)
                    ->whereNot('ultraviolets.total_berat',null)
                    //->whereNot('ultraviolets.ketentuan_karung',null)
                    //->whereNot('ultraviolets.hasil_bagi_karung',null)
                    //->whereNot('ultraviolets.sisa_hasil_berat',null)
                    ->pluck('ultraviolets.total_berat')
                    ->sum();
                $dataReturnSHReject['status'] = 'unprinted';
                $dataReturnSHReject['id'] = 0;
                $dataReturnSHReject['produk_bahan_baku'] = $tableSHRejectFromUV->produk_bahan_baku;
                $dataReturnSHReject['label_ultraviolet'] = '';
                $dataReturnSHReject['total_weight'] = $totalWeight;
                //$dataReturnSHReject['total_final'] = 0;
                $dataReturnSHReject['user'] = $tableSHRejectFromUV->name;
                $number = View::make('components.production.share-line.sh.sorting-cutting.number', $dataReturnSHReject);
                $product = View::make('components.production.share-line.sh.sorting-cutting.product', $dataReturnSHReject);
                $label = View::make('components.production.share-line.sh.sorting-cutting.label', $dataReturnSHReject);
                $remainingResult = View::make('components.production.share-line.sh.sorting-cutting.remaining-result', $dataReturnSHReject);
                //$sack = View::make('components.production.share-line.sh.sorting-cutting.sack', $dataReturnSHReject);
                //$result = View::make('components.production.share-line.sh.sorting-cutting.result', $dataReturnSHReject);
                $printed = View::make('components.production.share-line.sh.sorting-cutting.printed', $dataReturnSHReject);
                $save = View::make('components.production.share-line.sh.sorting-cutting.save', $dataReturnSHReject);
                $reset = View::make('components.production.share-line.sh.sorting-cutting.reset', $dataReturnSHReject);
                $copy = View::make('components.production.share-line.sh.sorting-cutting.copy', $dataReturnSHReject);
                array_push($dataSHReject, [
                    'number'=>"$number",
                    'product'=>"$product",
                    'label'=>"$label",
                    'remaining_result'=>"$remainingResult",
                    //'sack'=>"$sack",
                    //'result'=>"$result",
                    'printed'=>"$printed",
                    'save'=>"$save",
                    'reset'=>"$reset",
                    'copy'=>"$copy",
                    'code'=>1
                ]);
            }
            return json_encode($dataSHReject);
        } else {
            return redirect()->back()->with('danger','Akses tidak diijinkan!');
        }
    }
    // Y.NB.HDR.0114/201022/SHi.1/1
    public function add_finish_sh(Request $request, $idp, $idl) {
        if ($request->ajax()) {
            $checkDataSHFinish = DB::table('ultraviolets')
                ->select('ultraviolets.*')
                ->where('ultraviolets.status_sorting',1)
                ->where('ultraviolets.status_final',1)
                ->where('ultraviolets.id_production',$idp)
                ->where('ultraviolets.id_label',$idl)
                ->whereIn('ultraviolets.status_ultraviolet',[93])
                ->where('ultraviolets.id',$id)
                ->first();
            $sumDataSHFinish = "";
            $addDataSHFinish ="";
            $disabledDataSHFinish ="";
        } else {
            return redirect()->back()->with('danger','Akses tidak diijinkan!');
        }
    }
}
