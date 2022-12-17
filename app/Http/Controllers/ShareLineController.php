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
        $name_array = explode(' ', trim($initialsName));
        $firstName = $name_array[0];
        $lastName = $name_array[count($name_array) - 1];
        return view('produksi/share-line/share-line', compact(
            'firstName',
            'lastName',
        ));
    }

    public function get_share_line_all(Request $request)
    {
        if ($request->ajax()) {
            $dataShareLine = DB::table('share_lines')
                ->join('shifts', 'shifts.id', 'share_lines.shift')
                ->join('productions', 'productions.id', 'share_lines.id_production')
                ->join('labels', 'labels.id', 'share_lines.id_label')
                ->join('users as users1', 'users1.id', 'share_lines.created_by')
                ->join('users as users_leader', 'users_leader.id', 'share_lines.id_leader')
                ->join('users as users_line', 'users_line.id', 'share_lines.id_user_line')
                ->join('users as users_supervisor', 'users_supervisor.id', 'share_lines.id_supervisor')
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
                ->addColumn('label', function ($row) {
                    $dataShareLine['id'] = $row->id;
                    $dataShareLine['label'] = $row->label;
                    return view('components.production.share-line.label', $dataShareLine);
                })
                ->addColumn('line', function ($row) {
                    $dataShareLine['id'] = $row->id;
                    $dataShareLine['line'] = $row->line;
                    return view('components.production.share-line.line', $dataShareLine);
                })
                ->addColumn('leader', function ($row) {
                    $dataShareLine['id'] = $row->id;
                    $dataShareLine['user_leader'] = $row->user_leader;
                    return view('components.production.share-line.leader', $dataShareLine);
                })
                ->addColumn('shift', function ($row) {
                    $dataShareLine['id'] = $row->id;
                    $dataShareLine['shift'] = $row->shift;
                    return view('components.production.share-line.shift', $dataShareLine);
                })
                ->addColumn('supervisor', function ($row) {
                    $dataShareLine['id'] = $row->id;
                    $dataShareLine['user_supervisor'] = $row->user_supervisor;
                    return view('components.production.share-line.supervisor', $dataShareLine);
                })
                ->addColumn('keterangan', function ($row) {
                    $dataShareLine['created_by'] = $row->created_by;
                    $dataShareLine['created_at'] = $row->created_at;
                    return view('components.production.share-line.date', $dataShareLine);
                })
                ->addColumn('sorting', function ($row) {
                    $dataShareLine['id'] = $row->id;
                    $dataShareLine['id_production'] = $row->id_production;
                    $dataShareLine['id_label'] = $row->id_label;
                    return view('components.production.share-line.sorting', $dataShareLine);
                })
                ->addColumn('action', function ($row) {
                    $shiftShareLine = $row->work_hour_first . ' - ' . $row->work_hour_last;
                    $getUserShareLine = DB::table('share_lines')
                        ->where('share_lines.id', $row->id)
                        ->pluck('share_lines.id_user_line')
                        ->first();
                    $explodedUserLine = explode(',', $getUserShareLine);
                    $userShareLine = DB::table('users')
                        ->select('users.name')
                        ->whereIn('users.id', $explodedUserLine)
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
                ->rawColumns(['label', 'line', 'leader', 'shift', 'supervisor', 'keterangan', 'sorting', 'action'])
                ->escapeColumns([])
                ->make();
        } else {
            return redirect()->back()->with('danger', 'Akses tidak diijinkan!');
        }
    }

    public function get_share_line_today(Request $request)
    {
        if ($request->ajax()) {
            $dataShareLine = DB::table('share_lines')
                ->join('shifts', 'shifts.id', 'share_lines.shift')
                ->join('productions', 'productions.id', 'share_lines.id_production')
                ->join('labels', 'labels.id', 'share_lines.id_label')
                ->join('users as users1', 'users1.id', 'share_lines.created_by')
                ->join('users as users_leader', 'users_leader.id', 'share_lines.id_leader')
                ->join('users as users_line', 'users_line.id', 'share_lines.id_user_line')
                ->join('users as users_supervisor', 'users_supervisor.id', 'share_lines.id_supervisor')
                ->where('share_lines.created_at', '>=', Carbon::now()->today())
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
                ->addColumn('label', function ($row) {
                    $dataShareLine['id'] = $row->id;
                    $dataShareLine['label'] = $row->label;
                    return view('components.production.share-line.label', $dataShareLine);
                })
                ->addColumn('line', function ($row) {
                    $dataShareLine['id'] = $row->id;
                    $dataShareLine['line'] = $row->line;
                    return view('components.production.share-line.line', $dataShareLine);
                })
                ->addColumn('leader', function ($row) {
                    $dataShareLine['id'] = $row->id;
                    $dataShareLine['user_leader'] = $row->user_leader;
                    return view('components.production.share-line.leader', $dataShareLine);
                })
                ->addColumn('shift', function ($row) {
                    $dataShareLine['id'] = $row->id;
                    $dataShareLine['shift'] = $row->shift;
                    return view('components.production.share-line.shift', $dataShareLine);
                })
                ->addColumn('supervisor', function ($row) {
                    $dataShareLine['id'] = $row->id;
                    $dataShareLine['user_supervisor'] = $row->user_supervisor;
                    return view('components.production.share-line.supervisor', $dataShareLine);
                })
                ->addColumn('keterangan', function ($row) {
                    $dataShareLine['created_by'] = $row->created_by;
                    $dataShareLine['created_at'] = $row->created_at;
                    return view('components.production.share-line.date', $dataShareLine);
                })
                ->addColumn('sorting', function ($row) {
                    $dataShareLine['id'] = $row->id;
                    $dataShareLine['id_production'] = $row->id_production;
                    $dataShareLine['id_label'] = $row->id_label;
                    return view('components.production.share-line.sorting', $dataShareLine);
                })
                ->addColumn('action', function ($row) {
                    $shiftShareLine = $row->work_hour_first . ' - ' . $row->work_hour_last;
                    $getUserShareLine = DB::table('share_lines')
                        ->where('share_lines.id', $row->id)
                        ->pluck('share_lines.id_user_line')
                        ->first();
                    $explodedUserLine = explode(',', $getUserShareLine);
                    $userShareLine = DB::table('users')
                        ->select('users.name')
                        ->whereIn('users.id', $explodedUserLine)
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
                ->rawColumns(['label', 'line', 'leader', 'shift', 'supervisor', 'keterangan', 'sorting', 'action'])
                ->escapeColumns([])
                ->make();
        } else {
            return redirect()->back()->with('danger', 'Akses tidak diijinkan!');
        }
    }


    public function get_share_line_yesterday(Request $request)
    {
        if ($request->ajax()) {
            $dataShareLine = DB::table('share_lines')
                ->join('shifts', 'shifts.id', 'share_lines.shift')
                ->join('productions', 'productions.id', 'share_lines.id_production')
                ->join('labels', 'labels.id', 'share_lines.id_label')
                ->join('users as users1', 'users1.id', 'share_lines.created_by')
                ->join('users as users_leader', 'users_leader.id', 'share_lines.id_leader')
                ->join('users as users_line', 'users_line.id', 'share_lines.id_user_line')
                ->join('users as users_supervisor', 'users_supervisor.id', 'share_lines.id_supervisor')
                ->where('share_lines.created_at', '>=', Carbon::now()->yesterday())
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
                ->addColumn('label', function ($row) {
                    $dataShareLine['id'] = $row->id;
                    $dataShareLine['label'] = $row->label;
                    return view('components.production.share-line.label', $dataShareLine);
                })
                ->addColumn('line', function ($row) {
                    $dataShareLine['id'] = $row->id;
                    $dataShareLine['line'] = $row->line;
                    return view('components.production.share-line.line', $dataShareLine);
                })
                ->addColumn('leader', function ($row) {
                    $dataShareLine['id'] = $row->id;
                    $dataShareLine['user_leader'] = $row->user_leader;
                    return view('components.production.share-line.leader', $dataShareLine);
                })
                ->addColumn('shift', function ($row) {
                    $dataShareLine['id'] = $row->id;
                    $dataShareLine['shift'] = $row->shift;
                    return view('components.production.share-line.shift', $dataShareLine);
                })
                ->addColumn('supervisor', function ($row) {
                    $dataShareLine['id'] = $row->id;
                    $dataShareLine['user_supervisor'] = $row->user_supervisor;
                    return view('components.production.share-line.supervisor', $dataShareLine);
                })
                ->addColumn('keterangan', function ($row) {
                    $dataShareLine['created_by'] = $row->created_by;
                    $dataShareLine['created_at'] = $row->created_at;
                    return view('components.production.share-line.date', $dataShareLine);
                })
                ->addColumn('sorting', function ($row) {
                    $dataShareLine['id'] = $row->id;
                    $dataShareLine['id_production'] = $row->id_production;
                    $dataShareLine['id_label'] = $row->id_label;
                    return view('components.production.share-line.sorting', $dataShareLine);
                })
                ->addColumn('action', function ($row) {
                    $shiftShareLine = $row->work_hour_first . ' - ' . $row->work_hour_last;
                    $getUserShareLine = DB::table('share_lines')
                        ->where('share_lines.id', $row->id)
                        ->pluck('share_lines.id_user_line')
                        ->first();
                    $explodedUserLine = explode(',', $getUserShareLine);
                    $userShareLine = DB::table('users')
                        ->select('users.name')
                        ->whereIn('users.id', $explodedUserLine)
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
                ->rawColumns(['label', 'line', 'leader', 'shift', 'supervisor', 'keterangan', 'sorting', 'action'])
                ->escapeColumns([])
                ->make();
        } else {
            return redirect()->back()->with('danger', 'Akses tidak diijinkan!');
        }
    }

    public function get_share_line_weekly(Request $request)
    {
        if ($request->ajax()) {
            $dataShareLine = DB::table('share_lines')
                ->join('shifts', 'shifts.id', 'share_lines.shift')
                ->join('productions', 'productions.id', 'share_lines.id_production')
                ->join('labels', 'labels.id', 'share_lines.id_label')
                ->join('users as users1', 'users1.id', 'share_lines.created_by')
                ->join('users as users_leader', 'users_leader.id', 'share_lines.id_leader')
                ->join('users as users_line', 'users_line.id', 'share_lines.id_user_line')
                ->join('users as users_supervisor', 'users_supervisor.id', 'share_lines.id_supervisor')
                ->whereBetween('share_lines.created_at', [
                    Carbon::now()->startOfWeek(),
                    Carbon::now()->endOfWeek()
                ])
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
                ->addColumn('label', function ($row) {
                    $dataShareLine['id'] = $row->id;
                    $dataShareLine['label'] = $row->label;
                    return view('components.production.share-line.label', $dataShareLine);
                })
                ->addColumn('line', function ($row) {
                    $dataShareLine['id'] = $row->id;
                    $dataShareLine['line'] = $row->line;
                    return view('components.production.share-line.line', $dataShareLine);
                })
                ->addColumn('leader', function ($row) {
                    $dataShareLine['id'] = $row->id;
                    $dataShareLine['user_leader'] = $row->user_leader;
                    return view('components.production.share-line.leader', $dataShareLine);
                })
                ->addColumn('shift', function ($row) {
                    $dataShareLine['id'] = $row->id;
                    $dataShareLine['shift'] = $row->shift;
                    return view('components.production.share-line.shift', $dataShareLine);
                })
                ->addColumn('supervisor', function ($row) {
                    $dataShareLine['id'] = $row->id;
                    $dataShareLine['user_supervisor'] = $row->user_supervisor;
                    return view('components.production.share-line.supervisor', $dataShareLine);
                })
                ->addColumn('keterangan', function ($row) {
                    $dataShareLine['created_by'] = $row->created_by;
                    $dataShareLine['created_at'] = $row->created_at;
                    return view('components.production.share-line.date', $dataShareLine);
                })
                ->addColumn('sorting', function ($row) {
                    $dataShareLine['id'] = $row->id;
                    $dataShareLine['id_production'] = $row->id_production;
                    $dataShareLine['id_label'] = $row->id_label;
                    return view('components.production.share-line.sorting', $dataShareLine);
                })
                ->addColumn('action', function ($row) {
                    $shiftShareLine = $row->work_hour_first . ' - ' . $row->work_hour_last;
                    $getUserShareLine = DB::table('share_lines')
                        ->where('share_lines.id', $row->id)
                        ->pluck('share_lines.id_user_line')
                        ->first();
                    $explodedUserLine = explode(',', $getUserShareLine);
                    $userShareLine = DB::table('users')
                        ->select('users.name')
                        ->whereIn('users.id', $explodedUserLine)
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
                ->rawColumns(['label', 'line', 'leader', 'shift', 'supervisor', 'keterangan', 'sorting', 'action'])
                ->escapeColumns([])
                ->make();
        } else {
            return redirect()->back()->with('danger', 'Akses tidak diijinkan!');
        }
    }

    public function get_share_line_monthly(Request $request)
    {
        if ($request->ajax()) {
            $dataShareLine = DB::table('share_lines')
            ->join('shifts', 'shifts.id', 'share_lines.shift')
            ->join('productions', 'productions.id', 'share_lines.id_production')
            ->join('labels', 'labels.id', 'share_lines.id_label')
            ->join('users as users1', 'users1.id', 'share_lines.created_by')
            ->join('users as users_leader', 'users_leader.id', 'share_lines.id_leader')
            ->join('users as users_line', 'users_line.id', 'share_lines.id_user_line')
            ->join('users as users_supervisor', 'users_supervisor.id', 'share_lines.id_supervisor')
            ->whereBetween('share_lines.created_at', [
                Carbon::now()->startOfMonth(),
                Carbon::now()->endOfMonth()
            ])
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
                ->addColumn('label', function ($row) {
                    $dataShareLine['id'] = $row->id;
                    $dataShareLine['label'] = $row->label;
                    return view('components.production.share-line.label', $dataShareLine);
                })
                ->addColumn('line', function ($row) {
                    $dataShareLine['id'] = $row->id;
                    $dataShareLine['line'] = $row->line;
                    return view('components.production.share-line.line', $dataShareLine);
                })
                ->addColumn('leader', function ($row) {
                    $dataShareLine['id'] = $row->id;
                    $dataShareLine['user_leader'] = $row->user_leader;
                    return view('components.production.share-line.leader', $dataShareLine);
                })
                ->addColumn('shift', function ($row) {
                    $dataShareLine['id'] = $row->id;
                    $dataShareLine['shift'] = $row->shift;
                    return view('components.production.share-line.shift', $dataShareLine);
                })
                ->addColumn('supervisor', function ($row) {
                    $dataShareLine['id'] = $row->id;
                    $dataShareLine['user_supervisor'] = $row->user_supervisor;
                    return view('components.production.share-line.supervisor', $dataShareLine);
                })
                ->addColumn('keterangan', function ($row) {
                    $dataShareLine['created_by'] = $row->created_by;
                    $dataShareLine['created_at'] = $row->created_at;
                    return view('components.production.share-line.date', $dataShareLine);
                })
                ->addColumn('sorting', function ($row) {
                    $dataShareLine['id'] = $row->id;
                    $dataShareLine['id_production'] = $row->id_production;
                    $dataShareLine['id_label'] = $row->id_label;
                    return view('components.production.share-line.sorting', $dataShareLine);
                })
                ->addColumn('action', function ($row) {
                    $shiftShareLine = $row->work_hour_first . ' - ' . $row->work_hour_last;
                    $getUserShareLine = DB::table('share_lines')
                    ->where('share_lines.id', $row->id)
                        ->pluck('share_lines.id_user_line')
                        ->first();
                    $explodedUserLine = explode(',', $getUserShareLine);
                    $userShareLine = DB::table('users')
                    ->select('users.name')
                    ->whereIn('users.id', $explodedUserLine)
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
                ->rawColumns(['label', 'line', 'leader', 'shift', 'supervisor', 'keterangan', 'sorting', 'action'])
                ->escapeColumns([])
                ->make();
        } else {
            return redirect()->back()->with('danger', 'Akses tidak diijinkan!');
        }
    }


    public function get_lines_share_line(Request $request)
    {
        if ($request->ajax()) {
            $dataLines = DB::table('lines')
                ->select('lines.line', 'lines.id')
                ->where('lines.status', 1)
                ->get()
                ->sortBy('lines.line');
            if ($dataLines) {
                $BladeElement = '';
                foreach ($dataLines as $key => $dataLine) {
                    $idLoop = $dataLine->id;
                    $lowerLine = $dataLine->line;
                    $upperLine = $dataLine->line;
                    $BladeElement .= '
                        <li>
                            <div class="custom-control custom-radio custom-control-pro no-control"><input autocomplete="off" type="radio" class="custom-control-input" name="lines" id="line-' . $lowerLine . '"
                                    required="required" value="' . $dataLine->line . '"><label class="custom-control-label" for="line-' . $lowerLine . '"><strong>' . $dataLine->line . '</strong></label>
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
            return redirect()->back()->with('danger', 'Akses tidak diijinkan!');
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
                    $formatted_tags[] = ['id' => $tag->id, 'text' => $tag->shift . ' (' . $tag->work_hour_first . ' - ' . $tag->work_hour_last . ' WIB)'];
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
                $formatted_tags[] = ['id' => $tag->id, 'text' => $tag->shift . ' (' . $tag->work_hour_first . ' - ' . $tag->work_hour_last . ' WIB)'];
            }
            return response()->json($formatted_tags);
        } else {
            return redirect()->back()->with('danger', 'Akses tidak diijinkan!');
        }
    }

    public function get_lines_update_share_line(Request $request)
    {
        if ($request->ajax()) {
            $dataLines = DB::table('lines')
                ->select('lines.line', 'lines.id')
                ->where('lines.status', 1)
                ->get()
                ->sortBy('lines.line');
            if ($dataLines) {
                $BladeElement = '';
                foreach ($dataLines as $key => $dataLine) {
                    $idLoop = $dataLine->id;
                    $lowerLine = $dataLine->line;
                    $upperLine = $dataLine->line;
                    $BladeElement .= '
                        <li>
                            <div class="custom-control custom-radio custom-control-pro no-control"><input autocomplete="off" type="radio" class="custom-control-input" name="lines_update" id="line-' . $lowerLine . '-update"
                                    required="required" value="' . $dataLine->line . '"><label class="custom-control-label" for="line-' . $lowerLine . '-update"><strong>' . $dataLine->line . '</strong></label>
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
            return redirect()->back()->with('danger', 'Akses tidak diijinkan!');
        }
    }

    public function get_count_share_line(Request $request)
    {
        if ($request->ajax()) {
            $countTotalShareLine = DB::table('share_lines')
                ->where('status', 1)
                ->count();
            if ($countTotalShareLine) {
                return json_encode(['code' => 1, 'count' => $countTotalShareLine]);
            } else {
                return json_encode(['code' => 0, 'count' => '0']);
            }
        } else {
            return redirect()->back()->with('danger', 'Akses tidak diijinkan!');
        }
    }

    public function get_label_share_line(Request $request)
    {
        if ($request->ajax()) {
            $term = trim($request->q);
            if (empty($term)) {
                $tags = DB::table('productions')
                    ->join('shifts', 'shifts.id', 'productions.shift')
                    ->join('labels', 'labels.id', 'productions.id_label')
                    ->select('productions.id as id', 'productions.tanggal_permintaan as tanggal_permintaan', 'shifts.shift as shift', 'productions.id_label as ids', 'labels.label as labels', 'productions.updated_at')
                    ->get();
                $formatted_tags = [];
                foreach ($tags as $tag) {
                    $date = date('d M Y H:i:s', strtotime($tag->updated_at));
                    $formatted_tags[] = ['id' => $tag->id . '-' . $tag->ids, 'text' => $tag->labels . ' [' . $tag->shift . ' - ' . $date . ' WIB]'];
                }
                return response()->json($formatted_tags);
            }
            $tags = DB::table('productions')
                ->join('shifts', 'shifts.id', 'productions.shift')
                ->join('labels', 'labels.id', 'productions.id_label')
                ->select('productions.id as id', 'productions.tanggal_permintaan as tanggal_permintaan', 'shifts.shift as shift', 'productions.id_label as ids', 'labels.label as labels', 'productions.updated_at')
                ->where('labels.label', 'LIKE', "%$term%")
                ->get();
            $formatted_tags = [];
            foreach ($tags as $tag) {
                $date = date('d M Y H:i:s', strtotime($tag->updated_at));
                $formatted_tags[] = ['id' => $tag->id . '-' . $tag->ids, 'text' => $tag->labels . ' [' . $tag->shift . ' - ' . $date . ' WIB]'];
            }
            return response()->json($formatted_tags);
        } else {
            return redirect()->back()->with('danger', 'Akses tidak diijinkan!');
        }
    }

    public function get_label_po(Request $request)
    {
        if ($request->ajax()) {
            $term = trim($request->q);
            if (empty($term)) {
                $tags = DB::table('labels')->select('labels.*')->get();
                $formatted_tags = [];
                foreach ($tags as $tag) {
                    $formatted_tags[] = ['id' => $tag->id, 'text' => $tag->label];
                }
                return response()->json($formatted_tags);
            }
            $tags = DB::table('labels')->select('labels.*')
                ->where('labels.label', 'LIKE', "%$term%")
                ->orWhere('labels.label_barcode', 'LIKE', "%$term%")
                ->get();
            $formatted_tags = [];
            foreach ($tags as $tag) {
                $formatted_tags[] = ['id' => $tag->id, 'text' => $tag->label];
            }
            return response()->json($formatted_tags);
        } else {
            return redirect()->back()->with('danger', 'Akses tidak diijinkan!');
        }
    }

    public function get_leader_share_line(Request $request)
    {
        if ($request->ajax()) {
            $term = trim($request->q);
            if (empty($term)) {
                $tags = DB::table('users')
                    ->select('users.*')
                    ->where('users.status', 1)
                    ->get();
                $formatted_tags = [];
                foreach ($tags as $tag) {
                    $formatted_tags[] = ['id' => $tag->id, 'text' => $tag->name];
                }
                return response()->json($formatted_tags);
            }
            $tags = DB::table('users')
                ->select('users.*')
                ->where('users.status', 1)
                ->where('users.name', 'LIKE', "%$term%")
                ->get();
            $formatted_tags = [];
            foreach ($tags as $tag) {
                $formatted_tags[] = ['id' => $tag->id, 'text' => $tag->name];
            }
            return response()->json($formatted_tags);
        } else {
            return redirect()->back()->with('danger', 'Akses tidak diijinkan!');
        }
    }

    public function get_user_share_line(Request $request)
    {
        if ($request->ajax()) {
            $term = trim($request->q);
            if (empty($term)) {
                $tags = DB::table('users')
                    ->select('users.*')
                    ->where('users.status', 1)
                    ->get();
                $formatted_tags = [];
                foreach ($tags as $tag) {
                    $formatted_tags[] = ['id' => $tag->id, 'text' => $tag->name];
                }
                return response()->json($formatted_tags);
            }
            $tags = DB::table('users')
                ->select('users.*')
                ->where('users.status', 1)
                ->where('users.name', 'LIKE', "%$term%")
                ->get();
            $formatted_tags = [];
            foreach ($tags as $tag) {
                $formatted_tags[] = ['id' => $tag->id, 'text' => $tag->name];
            }
            return response()->json($formatted_tags);
        } else {
            return redirect()->back()->with('danger', 'Akses tidak diijinkan!');
        }
    }

    public function get_supervisor_share_line(Request $request)
    {
        if ($request->ajax()) {
            $term = trim($request->q);
            if (empty($term)) {
                $tags = DB::table('users')
                    ->select('users.*')
                    ->where('users.status', 1)
                    ->get();
                $formatted_tags = [];
                foreach ($tags as $tag) {
                    $formatted_tags[] = ['id' => $tag->id, 'text' => $tag->name];
                }
                return response()->json($formatted_tags);
            }
            $tags = DB::table('users')
                ->select('users.*')
                ->where('users.status', 1)
                ->where('users.name', 'LIKE', "%$term%")
                ->get();
            $formatted_tags = [];
            foreach ($tags as $tag) {
                $formatted_tags[] = ['id' => $tag->id, 'text' => $tag->name];
            }
            return response()->json($formatted_tags);
        } else {
            return redirect()->back()->with('danger', 'Akses tidak diijinkan!');
        }
    }

    public function store(Request $request)
    {
        if ($request->ajax()) {
            $newData = str_replace('-', ',', $request['id_label']);
            $idData = explode(',', $newData);
            $list_user = $request['id_user_line'];
            $list_user = implode(',', $list_user);
            $pluck_label = DB::table('labels')->where('labels.id', $idData[1])->pluck('labels.label')->first();
            $add_share_line = DB::table('share_lines')
                ->insert([
                    'id_production' => $idData[0],
                    'id_label' => $idData[1],
                    'line' => $request['line'],
                    'id_leader' => $request['id_leader'],
                    'id_user_line' => $list_user,
                    'id_supervisor' => $request['id_supervisor'],
                    'shift' => $request['shift'],
                    'status' => 1,
                    'created_by' => Auth::user()->id,
                    'created_at' => Carbon::now(),
                    'updated_by' => Auth::user()->id,
                    'updated_at' => Carbon::now()
                ]);
            DB::table('histories')
                ->insert([
                    'name_history' => 'Add Share Line',
                    'content_history' => 'Tambah Share Line - ' . $pluck_label,
                    'alert_history' => 'success',
                    'action_history' => 'plus',
                    'status' => 1,
                    'created_by' => Auth::user()->id,
                    'created_at' => Carbon::now(),
                    'updated_by' => Auth::user()->id,
                    'updated_at' => Carbon::now()
                ]);
            if ($add_share_line) {
                return json_encode(['code' => 1, 'message' => 'Simpan Share Line Berhasil. ' . $pluck_label]);
            } else {
                return json_encode(['code' => 0, 'message' => 'Simpan Share Line ' . $pluck_label . ' gagal']);
            }
        } else {
            return redirect()->back()->with('danger', 'Akses tidak diijinkan!');
        }
    }

    public function update(Request $request, $id)
    {
        if ($request->ajax()) {
            $newData = str_replace('-', ',', $request['id_label']);
            $idData = explode(',', $newData);
            $list_user = $request['id_user_line'];
            $list_user = implode(',', $list_user);
            $pluck_label = DB::table('labels')->where('labels.id', $idData[1])->pluck('labels.label')->first();
            $update_share_line = DB::table('share_lines')
                ->where('share_lines.id', $id)
                ->update(array(
                    'id_production' => $idData[0],
                    'id_label' => $idData[1],
                    'line' => $request['line'],
                    'id_leader' => $request['id_leader'],
                    'id_user_line' => $list_user,
                    'id_supervisor' => $request['id_supervisor'],
                    'shift' => $request['shift'],
                    'updated_by' => Auth::user()->id,
                    'updated_at' => Carbon::now()
                ));
            DB::table('histories')
                ->insert([
                    'name_history' => 'Update Share Line',
                    'content_history' => 'Update Share Line - ' . $pluck_label,
                    'alert_history' => 'warning',
                    'action_history' => 'edit',
                    'status' => 1,
                    'created_by' => Auth::user()->id,
                    'created_at' => Carbon::now(),
                    'updated_by' => Auth::user()->id,
                    'updated_at' => Carbon::now()
                ]);
            if ($update_share_line) {
                return json_encode(['code' => 1, 'message' => 'Update Share Line ' . $pluck_label . ' berhasil.']);
            } else {
                return json_encode(['code' => 0, 'message' => 'Update Share Line ' . $pluck_label . ' gagal.']);
            }
        } else {
            return redirect()->back()->with('danger', 'Akses tidak diijinkan!');
        }
    }

    public function destroy(Request $request, $id)
    {
        if ($request->ajax()) {
            $newDataLine = DB::table('share_lines')->where('id', $id)->pluck('line')->first();
            $newDataLabel = DB::table('share_lines')->where('id', $id)->pluck('id_label')->first();
            $pluck_label = DB::table('labels')->where('labels.id', $newDataLabel)->pluck('labels.label')->first();
            $checkDataSorting = DB::table('sortings')->where('id_share_line', $id)->first();
            $checkDataCutting = DB::table('cuttings')->where('id_share_line', $id)->first();
            $checkDataReprocess = DB::table('reprocesses')->where('id_share_line', $id)->first();
            $checkDataUV = DB::table('ultraviolets')->where('id_share_line', $id)->first();
            if ((!$checkDataSorting) && (!$checkDataCutting) && (!$checkDataReprocess) && (!$checkDataUV)) {
                $deleteShareLine = DB::table('share_lines')
                    ->where('share_lines.id', $id)
                    ->delete();
                DB::table('histories')
                    ->insert([
                        'name_history' => 'Delete Share Line',
                        'content_history' => 'Hapus Share Line Berhasil - Line ' . $newDataLine . ', Label ' . $pluck_label,
                        'alert_history' => 'danger',
                        'action_history' => 'trash',
                        'status' => 1,
                        'created_by' => Auth::user()->id,
                        'created_at' => Carbon::now(),
                        'updated_by' => Auth::user()->id,
                        'updated_at' => Carbon::now()
                    ]);
                if ($deleteShareLine) {
                    return json_encode(['code' => 1, 'message' => 'Share Line berhasil dihapus - Line ' . $newDataLine . ', Label ' . $pluck_label]);
                } else {
                    return json_encode(['code' => 0, 'message' => 'Share Line gagal dihapus, mohon coba lagi.']);
                }
            } else if ($checkDataSorting) {
                return json_encode(['code' => 2, 'message' => 'Share Line ' . $newDataLine . ' dengan Label ' . $pluck_label . ' <br> Terhubung di Sortir']);
            } else if ($checkDataCutting) {
                return json_encode(['code' => 2, 'message' => 'Share Line ' . $newDataLine . ' dengan Label ' . $pluck_label . ' <br> Terhubung di Cutting.']);
            } else if ($checkDataReprocess) {
                return json_encode(['code' => 2, 'message' => 'Share Line ' . $newDataLine . ' dengan Label ' . $pluck_label . ' <br> Terhubung di Reproses.']);
            } else if ($checkDataUV) {
                return json_encode(['code' => 2, 'message' => 'Share Line ' . $newDataLine . ' dengan Label ' . $pluck_label . ' <br> Terhubung di Ultraviolet.']);
            } else {
                return json_encode(['code' => 2, 'message' => 'Share Line ' . $newDataLine . ' dengan Label ' . $pluck_label . ' <br> Terhubung di Data Lain.']);
            }
        } else {
            return redirect()->back()->with('danger', 'Akses tidak diijinkan!');
        }
    }

    public function view_sh(Request $request, $data)
    {
        if ($request->ajax()) {
            /* $exploded = str_replace('-',',',$data);
            $labels = explode(',',$exploded); */
            return json_encode(['code' => 1, 'message' => 'View Table Sisa Hasil Finish UV dan Reject UV berhasil.', 'id_production' =>/* $labels[0] */ 0, 'id_label' => $data]);
        } else {
            return redirect()->back()->with('danger', 'Akses tidak diijinkan!');
        }
    }

    public function all_finish_sh(Request $request, $idp, $idl)
    {
        if ($request->ajax()) {
            $tableSHFinish = DB::table('ultraviolets')
                ->join('users as users1', 'users1.id', 'ultraviolets.created_by')
                ->select('ultraviolets.*', 'users1.name')
                //->where('ultraviolets.status', 0)
                //->where('ultraviolets.status_wip', 0)
                ->where('ultraviolets.status_sorting', 1)
                ->where('ultraviolets.status_final', 1)
                //->where('ultraviolets.id_production',$idp)
                ->where('ultraviolets.id_label', $idl)
                ->whereIn('ultraviolets.status_ultraviolet', [93])
                ->get();
            $tableSHFinishFromUV = DB::table('ultraviolets')
                ->join('users as users1', 'users1.id', 'ultraviolets.created_by')
                ->select('ultraviolets.*', 'users1.name')
                //->where('ultraviolets.status', 0)
                //->where('ultraviolets.status_wip', 0)
                ->where('ultraviolets.status_sorting', 1)
                ->where('ultraviolets.status_final', 1)
                //->where('ultraviolets.id_production',$idp)
                ->where('ultraviolets.id_label', $idl)
                ->whereNotIn('ultraviolets.status_ultraviolet', [92, 93, 94, 96, 97, 98, 99])
                ->whereNot('ultraviolets.berat_bruto_ultraviolet', 0)
                ->whereNot('ultraviolets.berat_keranjang_ultraviolet', 0)
                ->whereNot('ultraviolets.berat_netto_ultraviolet', 0)
                ->whereNot('ultraviolets.susut_ultraviolet', null)
                ->whereNot('ultraviolets.total_berat', null)
                // ->whereNot('ultraviolets.ketentuan_karung',null)
                // ->whereNot('ultraviolets.hasil_bagi_karung',null)
                ->whereNot('ultraviolets.sisa_hasil_berat', null)
                ->whereNot('ultraviolets.sisa_hasil_berat_sh', null)
                ->groupBy('ultraviolets.produk_bahan_baku')
                ->get();
            $dataSHFinish = [];
            foreach ($tableSHFinish as $key => $tableSHFinish) {
                $dataReturnSHFinish['status'] = 'printed';
                $dataReturnSHFinish['id'] = $tableSHFinish->id;
                $dataReturnSHFinish['produk_bahan_baku'] = $tableSHFinish->produk_bahan_baku;
                $dataReturnSHFinish['ketentuan_karung'] = $tableSHFinish->ketentuan_karung;
                $dataReturnSHFinish['hasil_bagi_karung'] = $tableSHFinish->hasil_bagi_karung;
                $getDataSHFinish = DB::table('ultraviolets')
                    //->where('ultraviolets.status', 0)
                    //->where('ultraviolets.status_wip', 0)
                    ->where('ultraviolets.no_bagian', $tableSHFinish->no_bagian - 1)
                    ->where('ultraviolets.produk_bahan_baku', $tableSHFinish->produk_bahan_baku)
                    ->where('ultraviolets.status_sorting', 1)
                    ->where('ultraviolets.status_final', 1)
                    //->where('ultraviolets.id_production',$idp)
                    ->where('ultraviolets.id_label', $idl)
                    ->whereIn('ultraviolets.status_ultraviolet', [93])
                    ->whereNotIn('ultraviolets.status_ultraviolet', [94])
                    ->pluck('ultraviolets.hasil_bagi_karung')
                    ->first();
                if ($getDataSHFinish) {
                    if($tableSHFinish->no_bagian == 2) {
                        $dataReturnSHFinish['hasil_bagi_karung_sebelumnya'] = $getDataSHFinish;
                    } else if($tableSHFinish->no_bagian > 2) {
                        $dataReturnSHFinish['hasil_bagi_karung_sebelumnya'] = $getDataSHFinish + $tableSHFinish->hasil_bagi_karung + 1;
                    }
                } else {
                    $dataReturnSHFinish['hasil_bagi_karung_sebelumnya'] = 0;
                }
                $dataReturnSHFinish['label_ultraviolet'] = $tableSHFinish->label_ultraviolet;
                $dataReturnSHFinish['total_berat'] = $tableSHFinish->total_berat;
                $dataReturnSHFinish['sisa_hasil_berat'] = $tableSHFinish->sisa_hasil_berat;
                $dataReturnSHFinish['user'] = $tableSHFinish->name;
                $dataReturnSHFinish['created_at'] = $tableSHFinish->created_at;
                $number = View::make('components.production.share-line.sh.finish.number', $dataReturnSHFinish);
                $product = View::make('components.production.share-line.sh.finish.product', $dataReturnSHFinish);
                $label = View::make('components.production.share-line.sh.finish.label', $dataReturnSHFinish);
                $remainingResult = View::make('components.production.share-line.sh.finish.remaining-result', $dataReturnSHFinish);
                $sack = View::make('components.production.share-line.sh.finish.sack', $dataReturnSHFinish);
                $result = View::make('components.production.share-line.sh.finish.result', $dataReturnSHFinish);
                $printed = View::make('components.production.share-line.sh.finish.printed', $dataReturnSHFinish);
                $save = View::make('components.production.share-line.sh.finish.save', $dataReturnSHFinish);
                $getDataSHFinish = DB::table('ultraviolets')
                    //->where('ultraviolets.status', 0)
                    //->where('ultraviolets.status_wip', 0)
                    ->where('ultraviolets.id', $tableSHFinish->id)
                    ->where('ultraviolets.produk_bahan_baku', $tableSHFinish->produk_bahan_baku)
                    ->where('ultraviolets.status_sorting', 1)
                    ->where('ultraviolets.status_final', 1)
                    //->where('ultraviolets.id_production',$idp)
                    ->where('ultraviolets.id_label', $idl)
                    ->whereIn('ultraviolets.status_ultraviolet', [93])
                    ->whereNotIn('ultraviolets.status_ultraviolet', [94])
                    ->pluck('ultraviolets.no_bagian')
                    ->first();
                if ($getDataSHFinish == 1) {
                    $reset = View::make('components.production.share-line.sh.finish.reset', $dataReturnSHFinish);
                } else {
                    $reset = '';
                }
                $copy = View::make('components.production.share-line.sh.finish.copy', $dataReturnSHFinish);
                array_push($dataSHFinish, [
                    'number' => "$number",
                    'product' => "$product",
                    'label' => "$label",
                    'remaining_result' => "$remainingResult",
                    'sack' => "$sack",
                    'result' => "$result",
                    'printed' => "$printed",
                    'save' => "$save",
                    'reset' => "$reset",
                    'copy' => "$copy",
                    'code' => 1
                ]);
            }
            foreach ($tableSHFinishFromUV as $key => $tableSHFinishFromUV) {
                $totalWeightOld = DB::table('ultraviolets')
                    ->select('ultraviolets.*')
                    //->where('ultraviolets.status', 0)
                    //->where('ultraviolets.status_wip', 0)
                    ->where('ultraviolets.status_sorting', 1)
                    ->where('ultraviolets.status_final', 1)
                    //->where('ultraviolets.id_production',$idp)
                    ->where('ultraviolets.id_label', $idl)
                    ->where('ultraviolets.produk_bahan_baku', $tableSHFinishFromUV->produk_bahan_baku)
                    ->whereNotIn('ultraviolets.status_ultraviolet', [92, 93, 94, 96, 97, 98, 99])
                    ->whereNot('ultraviolets.berat_bruto_ultraviolet', 0)
                    ->whereNot('ultraviolets.berat_keranjang_ultraviolet', 0)
                    ->whereNot('ultraviolets.berat_netto_ultraviolet', 0)
                    ->whereNot('ultraviolets.susut_ultraviolet', null)
                    ->whereNot('ultraviolets.total_berat', null)
                    //->whereNot('ultraviolets.ketentuan_karung',null)
                    //->whereNot('ultraviolets.hasil_bagi_karung',null)
                    ->whereNot('ultraviolets.sisa_hasil_berat', null)
                    ->whereNot('ultraviolets.sisa_hasil_berat_sh', null)
                    ->pluck('ultraviolets.sisa_hasil_berat_sh')
                    ->sum();
                $getDataSHFinish = DB::table('ultraviolets')
                    //->where('ultraviolets.status', 0)
                    //->where('ultraviolets.status_wip', 0)
                    ->where('ultraviolets.produk_bahan_baku', $tableSHFinishFromUV->produk_bahan_baku)
                    ->where('ultraviolets.status_sorting', 1)
                    ->where('ultraviolets.status_final', 1)
                    //->where('ultraviolets.id_production',$idp)
                    ->where('ultraviolets.id_label', $idl)
                    ->whereIn('ultraviolets.status_ultraviolet', [93])
                    ->whereNotIn('ultraviolets.status_ultraviolet', [94])
                    ->select('ultraviolets.sisa_hasil_berat_sh', 'ultraviolets.ketentuan_karung')
                    ->first();
                $dataReturnSHFinish['status'] = 'unprinted';
                $dataReturnSHFinish['id'] = 0;
                $dataReturnSHFinish['produk_bahan_baku'] = $tableSHFinishFromUV->produk_bahan_baku;
                $dataReturnSHFinish['label_ultraviolet'] = '';
                $dataReturnSHFinish['user'] = $tableSHFinishFromUV->name;
                $dataReturnSHFinish['created_at'] = $tableSHFinishFromUV->created_at;
                if ($getDataSHFinish) {
                    $totalWeight = $totalWeightOld/*  + $getDataSHFinish->sisa_hasil_berat_sh */;
                    $sackWeight = $getDataSHFinish->ketentuan_karung;
                    $deviationSackForNew = ~~($totalWeight / $getDataSHFinish->ketentuan_karung);
                    $totalFinal = number_format($totalWeight - ($getDataSHFinish->ketentuan_karung * $deviationSackForNew), 2);
                    $reset = '';
                } else {
                    $totalWeight = $totalWeightOld;
                    $sackWeight = null;
                    $totalFinal = 0;
                    $reset = View::make('components.production.share-line.sh.finish.reset', $dataReturnSHFinish);
                }
                $dataReturnSHFinish['total_weight'] = $totalWeight;
                $dataReturnSHFinish['sack_weight'] = $sackWeight;
                $dataReturnSHFinish['total_final'] = $totalFinal;
                $number = View::make('components.production.share-line.sh.finish.number', $dataReturnSHFinish);
                $product = View::make('components.production.share-line.sh.finish.product', $dataReturnSHFinish);
                $label = View::make('components.production.share-line.sh.finish.label', $dataReturnSHFinish);
                $remainingResult = View::make('components.production.share-line.sh.finish.remaining-result', $dataReturnSHFinish);
                $sack = View::make('components.production.share-line.sh.finish.sack', $dataReturnSHFinish);
                $result = View::make('components.production.share-line.sh.finish.result', $dataReturnSHFinish);
                $printed = View::make('components.production.share-line.sh.finish.printed', $dataReturnSHFinish);
                $save = View::make('components.production.share-line.sh.finish.save', $dataReturnSHFinish);
                $copy = View::make('components.production.share-line.sh.finish.copy', $dataReturnSHFinish);
                array_push($dataSHFinish, [
                    'number' => "$number",
                    'product' => "$product",
                    'label' => "$label",
                    'remaining_result' => "$remainingResult",
                    'sack' => "$sack",
                    'result' => "$result",
                    'printed' => "$printed",
                    'save' => "$save",
                    'reset' => "$reset",
                    'copy' => "$copy",
                    'code' => 1
                ]);
            }
            return json_encode($dataSHFinish);
        } else {
            return redirect()->back()->with('danger', 'Akses tidak diijinkan!');
        }
    }

    public function all_packing_sh(Request $request, $idp, $idl)
    {
        if ($request->ajax()) {
            $tableSHFinish = DB::table('ultraviolets')
                ->join('users as users1', 'users1.id', 'ultraviolets.created_by')
                ->select('ultraviolets.*', 'users1.name')
                //->where('ultraviolets.status', 0)
                //->where('ultraviolets.status_wip', 0)
                ->where('ultraviolets.status_sorting', 1)
                ->where('ultraviolets.status_final', 1)
                //->where('ultraviolets.id_production',$idp)
                ->where('ultraviolets.id_label', $idl)
                ->whereIn('ultraviolets.status_ultraviolet', [92])
                ->get();
            $tableSHFinishFromSHFinish = DB::table('ultraviolets')
                ->join('users as users1', 'users1.id', 'ultraviolets.created_by')
                ->select('ultraviolets.*', 'users1.name')
                //->where('ultraviolets.status', 0)
                //->where('ultraviolets.status_wip', 0)
                ->where('ultraviolets.status_sorting', 1)
                ->where('ultraviolets.status_final', 1)
                //->where('ultraviolets.id_production',$idp)
                ->where('ultraviolets.id_label', $idl)
                ->whereIn('ultraviolets.status_ultraviolet', [93])
                ->whereNotIn('ultraviolets.status_ultraviolet', [0, 1, 92, 94, 96, 97, 98, 99])
                ->whereNot('ultraviolets.berat_bruto_ultraviolet', 0)
                ->whereNot('ultraviolets.berat_keranjang_ultraviolet', 0)
                ->whereNot('ultraviolets.berat_netto_ultraviolet', 0)
                ->whereNot('ultraviolets.susut_ultraviolet', null)
                ->whereNot('ultraviolets.total_berat', null)
                // ->whereNot('ultraviolets.ketentuan_karung',null)
                // ->whereNot('ultraviolets.hasil_bagi_karung',null)
                ->whereNot('ultraviolets.sisa_hasil_berat', null)
                ->whereNot('ultraviolets.sisa_hasil_berat_sh', null)
                ->groupBy('ultraviolets.produk_bahan_baku')
                ->get();
            $dataSHFinish = [];
            foreach ($tableSHFinish as $key => $tableSHFinish) {
                $dataReturnSHFinish['status'] = 'printed';
                $dataReturnSHFinish['id'] = $tableSHFinish->id;
                $dataReturnSHFinish['produk_bahan_baku'] = $tableSHFinish->produk_bahan_baku;
                $dataReturnSHFinish['ketentuan_karung'] = $tableSHFinish->ketentuan_karung;
                $dataReturnSHFinish['hasil_bagi_karung'] = $tableSHFinish->hasil_bagi_karung;
                $getDataSHFinish = DB::table('ultraviolets')
                    //->where('ultraviolets.status', 0)
                    //->where('ultraviolets.status_wip', 0)
                    ->where('ultraviolets.no_bagian', $tableSHFinish->no_bagian - 1)
                    ->where('ultraviolets.produk_bahan_baku', $tableSHFinish->produk_bahan_baku)
                    ->where('ultraviolets.status_sorting', 1)
                    ->where('ultraviolets.status_final', 1)
                    //->where('ultraviolets.id_production',$idp)
                    ->where('ultraviolets.id_label', $idl)
                    ->whereIn('ultraviolets.status_ultraviolet', [92])
                    ->whereNotIn('ultraviolets.status_ultraviolet', [94])
                    ->pluck('ultraviolets.hasil_bagi_karung')
                    ->first();
                if ($getDataSHFinish) {
                    if($tableSHFinish->no_bagian == 2) {
                        $dataReturnSHFinish['hasil_bagi_karung_sebelumnya'] = $getDataSHFinish;
                    } else if($tableSHFinish->no_bagian > 2) {
                        $dataReturnSHFinish['hasil_bagi_karung_sebelumnya'] = $getDataSHFinish + $tableSHFinish->hasil_bagi_karung + 1;
                    }
                } else {
                    $dataReturnSHFinish['hasil_bagi_karung_sebelumnya'] = 0;
                }
                $dataReturnSHFinish['label_ultraviolet'] = $tableSHFinish->label_ultraviolet;
                $dataReturnSHFinish['total_berat'] = $tableSHFinish->total_berat;
                $dataReturnSHFinish['sisa_hasil_berat'] = $tableSHFinish->sisa_hasil_berat;
                $dataReturnSHFinish['user'] = $tableSHFinish->name;
                $dataReturnSHFinish['created_at'] = $tableSHFinish->created_at;
                $number = View::make('components.production.share-line.sh.finish.number', $dataReturnSHFinish);
                $product = View::make('components.production.share-line.sh.finish.product', $dataReturnSHFinish);
                $label = View::make('components.production.share-line.sh.finish.label', $dataReturnSHFinish);
                $remainingResult = View::make('components.production.share-line.sh.finish.remaining-result', $dataReturnSHFinish);
                $sack = View::make('components.production.share-line.sh.finish.sack', $dataReturnSHFinish);
                $result = View::make('components.production.share-line.sh.finish.result', $dataReturnSHFinish);
                $printed = View::make('components.production.share-line.sh.finish.printed', $dataReturnSHFinish);
                $save = View::make('components.production.share-line.sh.finish.save', $dataReturnSHFinish);
                $getDataSHFinish = DB::table('ultraviolets')
                    //->where('ultraviolets.status', 0)
                    //->where('ultraviolets.status_wip', 0)
                    ->where('ultraviolets.id', $tableSHFinish->id)
                    ->where('ultraviolets.produk_bahan_baku', $tableSHFinish->produk_bahan_baku)
                    ->where('ultraviolets.status_sorting', 1)
                    ->where('ultraviolets.status_final', 1)
                    //->where('ultraviolets.id_production',$idp)
                    ->where('ultraviolets.id_label', $idl)
                    ->whereIn('ultraviolets.status_ultraviolet', [92])
                    ->whereNotIn('ultraviolets.status_ultraviolet', [94])
                    ->pluck('ultraviolets.no_bagian')
                    ->first();
                if ($getDataSHFinish == 1) {
                    $reset = View::make('components.production.share-line.sh.finish.reset', $dataReturnSHFinish);
                } else {
                    $reset = '';
                }
                $copy = View::make('components.production.share-line.sh.finish.copy', $dataReturnSHFinish);
                array_push($dataSHFinish, [
                    'number' => "$number",
                    'product' => "$product",
                    'label' => "$label",
                    'remaining_result' => "$remainingResult",
                    'sack' => "$sack",
                    'result' => "$result",
                    'printed' => "$printed",
                    'save' => "$save",
                    'reset' => "$reset",
                    'copy' => "$copy",
                    'code' => 1
                ]);
            }
            foreach ($tableSHFinishFromSHFinish as $key => $tableSHFinishFromSHFinish) {
                $totalWeightOld = DB::table('ultraviolets')
                    ->select('ultraviolets.*')
                    //->where('ultraviolets.status', 0)
                    //->where('ultraviolets.status_wip', 0)
                    ->where('ultraviolets.status_sorting', 1)
                    ->where('ultraviolets.status_final', 1)
                    //->where('ultraviolets.id_production',$idp)
                    ->where('ultraviolets.id_label', $idl)
                    ->where('ultraviolets.produk_bahan_baku', $tableSHFinishFromSHFinish->produk_bahan_baku)
                    ->whereIn('ultraviolets.status_ultraviolet', [93])
                    ->whereNot('ultraviolets.berat_bruto_ultraviolet', 0)
                    ->whereNot('ultraviolets.berat_keranjang_ultraviolet', 0)
                    ->whereNot('ultraviolets.berat_netto_ultraviolet', 0)
                    ->whereNot('ultraviolets.susut_ultraviolet', null)
                    ->whereNot('ultraviolets.total_berat', null)
                    //->whereNot('ultraviolets.ketentuan_karung',null)
                    //->whereNot('ultraviolets.hasil_bagi_karung',null)
                    ->whereNot('ultraviolets.sisa_hasil_berat', null)
                    ->whereNot('ultraviolets.sisa_hasil_berat_sh', null)
                    ->pluck('ultraviolets.sisa_hasil_berat_sh')
                    ->sum();
                $getDataSHFinish = DB::table('ultraviolets')
                    //->where('ultraviolets.status', 0)
                    //->where('ultraviolets.status_wip', 0)
                    ->where('ultraviolets.produk_bahan_baku', $tableSHFinishFromSHFinish->produk_bahan_baku)
                    ->where('ultraviolets.status_sorting', 1)
                    ->where('ultraviolets.status_final', 1)
                    //->where('ultraviolets.id_production',$idp)
                    ->where('ultraviolets.id_label', $idl)
                    ->whereIn('ultraviolets.status_ultraviolet', [92])
                    ->whereNotIn('ultraviolets.status_ultraviolet', [94])
                    ->select('ultraviolets.sisa_hasil_berat_sh', 'ultraviolets.ketentuan_karung')
                    ->first();
                $dataReturnSHFinish['status'] = 'unprinted';
                $dataReturnSHFinish['id'] = 0;
                $dataReturnSHFinish['produk_bahan_baku'] = $tableSHFinishFromSHFinish->produk_bahan_baku;
                $dataReturnSHFinish['label_ultraviolet'] = '';
                $dataReturnSHFinish['user'] = $tableSHFinishFromSHFinish->name;
                $dataReturnSHFinish['created_at'] = $tableSHFinishFromSHFinish->created_at;
                if ($getDataSHFinish) {
                    $totalWeight = $totalWeightOld/*  + $getDataSHFinish->sisa_hasil_berat_sh */;
                    $sackWeight = $getDataSHFinish->ketentuan_karung;
                    $deviationSackForNew = ~~($totalWeight / $getDataSHFinish->ketentuan_karung);
                    $totalFinal = number_format($totalWeight - ($getDataSHFinish->ketentuan_karung * $deviationSackForNew), 2);
                    $reset = '';
                } else {
                    $totalWeight = $totalWeightOld;
                    $sackWeight = null;
                    $totalFinal = 0;
                    $reset = View::make('components.production.share-line.sh.finish.reset', $dataReturnSHFinish);
                }
                $dataReturnSHFinish['total_weight'] = $totalWeight;
                $dataReturnSHFinish['sack_weight'] = $sackWeight;
                $dataReturnSHFinish['total_final'] = $totalFinal;
                $number = View::make('components.production.share-line.sh.finish.number', $dataReturnSHFinish);
                $product = View::make('components.production.share-line.sh.finish.product', $dataReturnSHFinish);
                $label = View::make('components.production.share-line.sh.finish.label', $dataReturnSHFinish);
                $remainingResult = View::make('components.production.share-line.sh.finish.remaining-result', $dataReturnSHFinish);
                $sack = View::make('components.production.share-line.sh.finish.sack', $dataReturnSHFinish);
                $result = View::make('components.production.share-line.sh.finish.result', $dataReturnSHFinish);
                $printed = View::make('components.production.share-line.sh.finish.printed', $dataReturnSHFinish);
                $save = View::make('components.production.share-line.sh.finish.save', $dataReturnSHFinish);
                $copy = View::make('components.production.share-line.sh.finish.copy', $dataReturnSHFinish);
                array_push($dataSHFinish, [
                    'number' => "$number",
                    'product' => "$product",
                    'label' => "$label",
                    'remaining_result' => "$remainingResult",
                    'sack' => "$sack",
                    'result' => "$result",
                    'printed' => "$printed",
                    'save' => "$save",
                    'reset' => "$reset",
                    'copy' => "$copy",
                    'code' => 1
                ]);
            }
            return json_encode($dataSHFinish);
        } else {
            return redirect()->back()->with('danger', 'Akses tidak diijinkan!');
        }
    }

    public function all_sorting_cutting_sh(Request $request, $idp, $idl)
    {
        if ($request->ajax()) {
            $tableSHSortingCutting = DB::table('ultraviolets')
                ->join('users as users1', 'users1.id', 'ultraviolets.created_by')
                ->select('ultraviolets.*', 'users1.name')
                //->where('ultraviolets.status', 0)
                //->where('ultraviolets.status_wip', 0)
                ->where('ultraviolets.status_sorting', 0)
                ->where('ultraviolets.status_final', 1)
                //->where('ultraviolets.id_production',$idp)
                ->where('ultraviolets.id_label', $idl)
                ->whereIn('ultraviolets.status_ultraviolet', [93])
                ->get();
            $tableSHSortingCuttingFromUV = DB::table('ultraviolets')
                ->join('users as users1', 'users1.id', 'ultraviolets.created_by')
                ->select('ultraviolets.*', 'users1.name')
                //->where('ultraviolets.status', 0)
                //->where('ultraviolets.status_wip', 0)
                ->where('ultraviolets.status_sorting', 0)
                ->where('ultraviolets.status_final', 1)
                //->where('ultraviolets.id_production',$idp)
                ->where('ultraviolets.id_label', $idl)
                ->whereNotIn('ultraviolets.status_ultraviolet', [93, 94, 96, 97, 98, 99])
                // ->whereNot('ultraviolets.berat_bruto_ultraviolet',0)
                // ->whereNot('ultraviolets.berat_keranjang_ultraviolet',0)
                // ->whereNot('ultraviolets.berat_netto_ultraviolet',0)
                // ->whereNot('ultraviolets.susut_ultraviolet',null)
                //->whereNot('ultraviolets.total_berat',null)
                //->whereNot('ultraviolets.ketentuan_karung',null)
                //->whereNot('ultraviolets.hasil_bagi_karung',null)
                ->whereNot('ultraviolets.sisa_hasil_berat', null)
                ->whereNot('ultraviolets.sisa_hasil_berat_sh', null)
                ->groupBy('ultraviolets.produk_bahan_baku')
                ->get();
            $dataSHSortingCutting = [];
            foreach ($tableSHSortingCutting as $key => $tableSHSortingCutting) {
                $dataReturnSHSortingCutting['status'] = 'printed';
                $dataReturnSHSortingCutting['id'] = $tableSHSortingCutting->id;
                $dataReturnSHSortingCutting['produk_bahan_baku'] = $tableSHSortingCutting->produk_bahan_baku;
                $dataReturnSHSortingCutting['label_ultraviolet'] = $tableSHSortingCutting->label_ultraviolet;
                $checkDataSHBefore = DB::table('ultraviolets')
                    //->where('ultraviolets.status', 0)
                    //->where('ultraviolets.status_wip', 0)
                    ->where('ultraviolets.status_sorting', 0)
                    ->where('ultraviolets.status_final', 1)
                    //->where('ultraviolets.id_production',$idp)
                    ->where('ultraviolets.id_label', $idl)
                    ->where('ultraviolets.produk_bahan_baku', $tableSHSortingCutting->produk_bahan_baku)
                    ->whereNotIn('ultraviolets.status_ultraviolet', [93, 94, 96, 97, 98, 99])
                    ->whereNot('ultraviolets.sisa_hasil_berat', null)
                    ->whereNot('ultraviolets.sisa_hasil_berat_sh', null)
                    ->first();
                if ($checkDataSHBefore) {
                    $getTotalWeightBefore = DB::table('ultraviolets')
                        //->where('ultraviolets.status', 0)
                        //->where('ultraviolets.status_wip', 0)
                        ->where('ultraviolets.status_sorting', 0)
                        ->where('ultraviolets.status_final', 1)
                        //->where('ultraviolets.id_production',$idp)
                        ->where('ultraviolets.id_label', $idl)
                        ->where('ultraviolets.produk_bahan_baku', $tableSHSortingCutting->produk_bahan_baku)
                        ->whereNotIn('ultraviolets.status_ultraviolet', [93, 94, 96, 97, 98, 99])
                        ->whereNot('ultraviolets.sisa_hasil_berat', null)
                        ->whereNot('ultraviolets.sisa_hasil_berat_sh', null)
                        ->pluck('ultraviolets.sisa_hasil_berat_sh')
                        ->sum();
                    $dataReturnSHSortingCutting['total_berat'] = $tableSHSortingCutting->sisa_hasil_berat_sh;
                    $dataReturnSHSortingCutting['total_berat_akhir'] = $getTotalWeightBefore;
                } else {
                    $dataReturnSHSortingCutting['total_berat'] = $tableSHSortingCutting->sisa_hasil_berat_sh;
                    $dataReturnSHSortingCutting['total_berat_akhir'] = null;
                }
                //$dataReturnSHSortingCutting['sisa_hasil_berat'] = $tableSHSortingCutting->sisa_hasil_berat;
                $dataReturnSHSortingCutting['user'] = $tableSHSortingCutting->name;
                $dataReturnSHSortingCutting['created_at'] = $tableSHSortingCutting->created_at;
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
                    'number' => "$number",
                    'product' => "$product",
                    'label' => "$label",
                    'remaining_result' => "$remainingResult",
                    //'sack'=>"$sack",
                    //'result'=>"$result",
                    'printed' => "$printed",
                    'save' => "$save",
                    'reset' => "$reset",
                    'copy' => "$copy",
                    'code' => 1
                ]);
            }
            foreach ($tableSHSortingCuttingFromUV as $key => $tableSHSortingCuttingFromUV) {
                $totalWeight = DB::table('ultraviolets')
                    ->select('ultraviolets.*')
                    //->where('ultraviolets.status', 0)
                    //->where('ultraviolets.status_wip', 0)
                    ->where('ultraviolets.status_sorting', 0)
                    ->where('ultraviolets.status_final', 1)
                    //->where('ultraviolets.id_production',$idp)
                    ->where('ultraviolets.id_label', $idl)
                    ->where('ultraviolets.produk_bahan_baku', $tableSHSortingCuttingFromUV->produk_bahan_baku)
                    ->whereNotIn('ultraviolets.status_ultraviolet', [93, 94, 96, 97, 98, 99])
                    // ->whereNot('ultraviolets.berat_bruto_ultraviolet',0)
                    // ->whereNot('ultraviolets.berat_keranjang_ultraviolet',0)
                    // ->whereNot('ultraviolets.berat_netto_ultraviolet',0)
                    // ->whereNot('ultraviolets.susut_ultraviolet',null)
                    // ->whereNot('ultraviolets.total_berat',null)
                    //->whereNot('ultraviolets.ketentuan_karung',null)
                    //->whereNot('ultraviolets.hasil_bagi_karung',null)
                    //->whereNot('ultraviolets.sisa_hasil_berat',null)
                    ->whereNot('ultraviolets.sisa_hasil_berat_sh', null)
                    ->pluck('ultraviolets.sisa_hasil_berat_sh')
                    ->sum();
                $dataReturnSHSortingCutting['status'] = 'unprinted';
                $dataReturnSHSortingCutting['id'] = 0;
                $dataReturnSHSortingCutting['produk_bahan_baku'] = $tableSHSortingCuttingFromUV->produk_bahan_baku;
                $dataReturnSHSortingCutting['label_ultraviolet'] = '';
                $checkDataSHBefore = DB::table('ultraviolets')
                    ->select('ultraviolets.*')
                    //->where('ultraviolets.status', 0)
                    //->where('ultraviolets.status_wip', 0)
                    ->where('ultraviolets.status_sorting', 0)
                    ->where('ultraviolets.status_final', 1)
                    //->where('ultraviolets.id_production',$idp)
                    ->where('ultraviolets.id_label', $idl)
                    ->whereIn('ultraviolets.status_ultraviolet', [93])
                    ->whereNotIn('ultraviolets.status_ultraviolet', [94])
                    ->where('ultraviolets.produk_bahan_baku', $tableSHSortingCuttingFromUV->produk_bahan_baku)
                    ->first();
                if (!$checkDataSHBefore) {
                    $dataReturnSHSortingCutting['total_weight'] = $totalWeight;
                    //$dataReturnSHSortingCutting['total_final'] = 0;
                    $dataReturnSHSortingCutting['user'] = $tableSHSortingCuttingFromUV->name;
                    $dataReturnSHSortingCutting['created_at'] = $tableSHSortingCuttingFromUV->created_at;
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
                        'number' => "$number",
                        'product' => "$product",
                        'label' => "$label",
                        'remaining_result' => "$remainingResult",
                        //'sack'=>"$sack",
                        //'result'=>"$result",
                        'printed' => "$printed",
                        'save' => "$save",
                        'reset' => "$reset",
                        'copy' => "$copy",
                        'code' => 1
                    ]);
                }
            }
            return json_encode($dataSHSortingCutting);
        } else {
            return redirect()->back()->with('danger', 'Akses tidak diijinkan!');
        }
    }

    public function all_reject_sh(Request $request, $idp, $idl)
    {
        if ($request->ajax()) {
            $tableSHReject = DB::table('ultraviolets')
                ->join('users as users1', 'users1.id', 'ultraviolets.created_by')
                ->select('ultraviolets.*', 'users1.name')
                //->where('ultraviolets.status', 0)
                //->where('ultraviolets.status_wip', 0)
                ->where('ultraviolets.status_sorting', 0)
                ->where('ultraviolets.status_final', 0)
                //->where('ultraviolets.id_production',$idp)
                ->where('ultraviolets.id_label', $idl)
                ->whereIn('ultraviolets.status_ultraviolet', [93])
                ->get();
            $tableSHRejectFromUV = DB::table('ultraviolets')
                ->join('users as users1', 'users1.id', 'ultraviolets.created_by')
                ->select('ultraviolets.*', 'users1.name')
                //->where('ultraviolets.status', 0)
                //->where('ultraviolets.status_wip', 0)
                ->where('ultraviolets.status_sorting', 0)
                ->where('ultraviolets.status_final', 0)
                //->where('ultraviolets.id_production',$idp)
                ->where('ultraviolets.id_label', $idl)
                ->whereNotIn('ultraviolets.status_ultraviolet', [93, 94, 96, 97, 98, 99])
                //->whereNot('ultraviolets.berat_bruto_ultraviolet',0)
                //->whereNot('ultraviolets.berat_keranjang_ultraviolet',0)
                //->whereNot('ultraviolets.berat_netto_ultraviolet',0)
                //->whereNot('ultraviolets.susut_ultraviolet',null)
                //->whereNot('ultraviolets.total_berat',null)
                //->whereNot('ultraviolets.ketentuan_karung',null)
                //->whereNot('ultraviolets.hasil_bagi_karung',null)
                ->whereNot('ultraviolets.sisa_hasil_berat', null)
                ->whereNot('ultraviolets.sisa_hasil_berat_sh', null)
                ->groupBy('ultraviolets.produk_bahan_baku')
                ->get();
            $dataSHReject = [];
            foreach ($tableSHReject as $key => $tableSHReject) {
                $checkDataSHBefore = DB::table('ultraviolets')
                    //->where('ultraviolets.status', 0)
                    //->where('ultraviolets.status_wip', 0)
                    ->where('ultraviolets.status_sorting', 0)
                    ->where('ultraviolets.status_final', 1)
                    //->where('ultraviolets.id_production',$idp)
                    ->where('ultraviolets.id_label', $idl)
                    ->where('ultraviolets.produk_bahan_baku', $tableSHReject->produk_bahan_baku)
                    ->whereNotIn('ultraviolets.status_ultraviolet', [93, 94, 96, 97, 98, 99])
                    ->whereNot('ultraviolets.sisa_hasil_berat', null)
                    ->whereNot('ultraviolets.sisa_hasil_berat_sh', null)
                    ->first();
                if ($checkDataSHBefore) {
                    $getTotalWeightBefore = DB::table('ultraviolets')
                        //->where('ultraviolets.status', 0)
                        //->where('ultraviolets.status_wip', 0)
                        ->where('ultraviolets.status_sorting', 0)
                        ->where('ultraviolets.status_final', 0)
                        //->where('ultraviolets.id_production',$idp)
                        ->where('ultraviolets.id_label', $idl)
                        ->where('ultraviolets.produk_bahan_baku', $tableSHReject->produk_bahan_baku)
                        ->whereNotIn('ultraviolets.status_ultraviolet', [93, 94, 96, 97, 98, 99])
                        ->whereNot('ultraviolets.sisa_hasil_berat', null)
                        ->whereNot('ultraviolets.sisa_hasil_berat_sh', null)
                        ->pluck('ultraviolets.sisa_hasil_berat_sh')
                        ->sum();
                    $dataReturnSHReject['total_berat'] = $tableSHReject->sisa_hasil_berat_sh;
                    $dataReturnSHReject['total_berat_akhir'] = $getTotalWeightBefore;
                } else {
                    $dataReturnSHReject['total_berat'] = $tableSHReject->sisa_hasil_berat_sh;
                    $dataReturnSHReject['total_berat_akhir'] = null;
                }
                $dataReturnSHReject['status'] = 'printed';
                $dataReturnSHReject['id'] = $tableSHReject->id;
                $dataReturnSHReject['produk_bahan_baku'] = $tableSHReject->produk_bahan_baku;
                $dataReturnSHReject['label_ultraviolet'] = $tableSHReject->label_ultraviolet;
                //$dataReturnSHReject['sisa_hasil_berat'] = $tableSHReject->sisa_hasil_berat;
                $dataReturnSHReject['user'] = $tableSHReject->name;
                $dataReturnSHReject['created_at'] = $tableSHReject->created_at;
                $number = View::make('components.production.share-line.sh.reject.number', $dataReturnSHReject);
                $product = View::make('components.production.share-line.sh.reject.product', $dataReturnSHReject);
                $label = View::make('components.production.share-line.sh.reject.label', $dataReturnSHReject);
                $remainingResult = View::make('components.production.share-line.sh.reject.remaining-result', $dataReturnSHReject);
                //$sack = View::make('components.production.share-line.sh.reject.sack', $dataReturnSHReject);
                //$result = View::make('components.production.share-line.sh.reject.result', $dataReturnSHReject);
                $printed = View::make('components.production.share-line.sh.reject.printed', $dataReturnSHReject);
                $save = View::make('components.production.share-line.sh.reject.save', $dataReturnSHReject);
                $reset = View::make('components.production.share-line.sh.reject.reset', $dataReturnSHReject);
                $copy = View::make('components.production.share-line.sh.reject.copy', $dataReturnSHReject);
                array_push($dataSHReject, [
                    'number' => "$number",
                    'product' => "$product",
                    'label' => "$label",
                    'remaining_result' => "$remainingResult",
                    //'sack'=>"$sack",
                    //'result'=>"$result",
                    'printed' => "$printed",
                    'save' => "$save",
                    'reset' => "$reset",
                    'copy' => "$copy",
                    'code' => 1
                ]);
            }
            foreach ($tableSHRejectFromUV as $key => $tableSHRejectFromUV) {
                $totalWeight = DB::table('ultraviolets')
                    ->select('ultraviolets.*')
                    //->where('ultraviolets.status', 0)
                    //->where('ultraviolets.status_wip', 0)
                    ->where('ultraviolets.status_sorting', 0)
                    ->where('ultraviolets.status_final', 0)
                    //->where('ultraviolets.id_production',$idp)
                    ->where('ultraviolets.id_label', $idl)
                    ->where('ultraviolets.produk_bahan_baku', $tableSHRejectFromUV->produk_bahan_baku)
                    ->whereNotIn('ultraviolets.status_ultraviolet', [93, 94, 96, 97, 98, 99])
                    //->whereNot('ultraviolets.berat_bruto_ultraviolet',0)
                    //->whereNot('ultraviolets.berat_keranjang_ultraviolet',0)
                    //->whereNot('ultraviolets.berat_netto_ultraviolet',0)
                    //->whereNot('ultraviolets.susut_ultraviolet',null)
                    //->whereNot('ultraviolets.total_berat',null)
                    //->whereNot('ultraviolets.ketentuan_karung',null)
                    //->whereNot('ultraviolets.hasil_bagi_karung',null)
                    ->whereNot('ultraviolets.sisa_hasil_berat_sh', null)
                    ->pluck('ultraviolets.sisa_hasil_berat_sh')
                    ->sum();
                $checkDataSHBefore = DB::table('ultraviolets')
                    ->select('ultraviolets.*')
                    //->where('ultraviolets.status', 0)
                    //->where('ultraviolets.status_wip', 0)
                    ->where('ultraviolets.status_sorting', 0)
                    ->where('ultraviolets.status_final', 0)
                    //->where('ultraviolets.id_production',$idp)
                    ->where('ultraviolets.id_label', $idl)
                    ->whereIn('ultraviolets.status_ultraviolet', [93])
                    ->whereNotIn('ultraviolets.status_ultraviolet', [94])
                    ->where('ultraviolets.produk_bahan_baku', $tableSHRejectFromUV->produk_bahan_baku)
                    ->first();
                if (!$checkDataSHBefore) {
                    $dataReturnSHReject['status'] = 'unprinted';
                    $dataReturnSHReject['id'] = 0;
                    $dataReturnSHReject['produk_bahan_baku'] = $tableSHRejectFromUV->produk_bahan_baku;
                    $dataReturnSHReject['label_ultraviolet'] = '';
                    $dataReturnSHReject['total_weight'] = $totalWeight;
                    //$dataReturnSHReject['total_final'] = 0;
                    $dataReturnSHReject['user'] = $tableSHRejectFromUV->name;
                    $dataReturnSHReject['created_at'] = $tableSHRejectFromUV->created_at;
                    $number = View::make('components.production.share-line.sh.reject.number', $dataReturnSHReject);
                    $product = View::make('components.production.share-line.sh.reject.product', $dataReturnSHReject);
                    $label = View::make('components.production.share-line.sh.reject.label', $dataReturnSHReject);
                    $remainingResult = View::make('components.production.share-line.sh.reject.remaining-result', $dataReturnSHReject);
                    //$sack = View::make('components.production.share-line.sh.reject.sack', $dataReturnSHReject);
                    //$result = View::make('components.production.share-line.sh.reject.result', $dataReturnSHReject);
                    $printed = View::make('components.production.share-line.sh.reject.printed', $dataReturnSHReject);
                    $save = View::make('components.production.share-line.sh.reject.save', $dataReturnSHReject);
                    $reset = View::make('components.production.share-line.sh.reject.reset', $dataReturnSHReject);
                    $copy = View::make('components.production.share-line.sh.reject.copy', $dataReturnSHReject);
                    array_push($dataSHReject, [
                        'number' => "$number",
                        'product' => "$product",
                        'label' => "$label",
                        'remaining_result' => "$remainingResult",
                        //'sack'=>"$sack",
                        //'result'=>"$result",
                        'printed' => "$printed",
                        'save' => "$save",
                        'reset' => "$reset",
                        'copy' => "$copy",
                        'code' => 1
                    ]);
                }
            }
            return json_encode($dataSHReject);
        } else {
            return redirect()->back()->with('danger', 'Akses tidak diijinkan!');
        }
    }

    public function all_history_finish_sh(Request $request, $idp, $idl)
    {
        if ($request->ajax()) {
            $tableHistorySHFinish = DB::table('ultraviolets')
                ->join('users as users1', 'users1.id', 'ultraviolets.created_by')
                ->select('ultraviolets.*', 'users1.name')
                //->where('ultraviolets.status', 0)
                //->where('ultraviolets.status_wip', 0)
                ->where('ultraviolets.status_sorting', 1)
                ->where('ultraviolets.status_final', 1)
                //->where('ultraviolets.id_production',$idp)
                ->where('ultraviolets.id_label', $idl)
                ->whereIn('ultraviolets.status_ultraviolet', [93,94])
                ->get();
            $dataSHFinishHistory = [];
            foreach ($tableHistorySHFinish as $key => $tableHistorySHFinish) {
                $dataReturnSHFinishHistory['status'] = 'printed';
                $dataReturnSHFinishHistory['hasil_bagi_karung'] = $tableHistorySHFinish->hasil_bagi_karung;
                $dataReturnSHFinishHistory['label_ultraviolet'] = $tableHistorySHFinish->label_ultraviolet;
                $product = $tableHistorySHFinish->produk_bahan_baku;
                $label = /* View::make('components.production.share-line.sh.finish.label', $dataReturnSHFinishHistory) */ '';
                $remainingResult = $tableHistorySHFinish->total_berat . ' Kg';
                $sack = $tableHistorySHFinish->ketentuan_karung . ' Kg';
                $result = $tableHistorySHFinish->sisa_hasil_berat . ' Kg';
                $printed = $tableHistorySHFinish->name . '<br>' . date('l, d M Y - g:i A', strtotime($tableHistorySHFinish->created_at));
                array_push($dataSHFinishHistory, [
                    'product' => $product,
                    'label' => "$label",
                    'remaining_result' => $remainingResult,
                    'sack' => $sack,
                    'result' => $result,
                    'printed' => $printed,
                    'code' => 1
                ]);
            }
            return json_encode($dataSHFinishHistory);
        } else {
            return redirect()->back()->with('danger', 'Akses tidak diijinkan!');
        }
    }

    public function all_history_reject_sh(Request $request, $idp, $idl)
    {
        if ($request->ajax()) {
            $tableHistorySHReject = DB::table('ultraviolets')
                ->join('users as users1', 'users1.id', 'ultraviolets.created_by')
                ->select('ultraviolets.*', 'users1.name')
                //->where('ultraviolets.status', 0)
                //->where('ultraviolets.status_wip', 0)
                ->where('ultraviolets.status_sorting', 0)
                ->where('ultraviolets.status_final', 0)
                //->where('ultraviolets.id_production',$idp)
                ->where('ultraviolets.id_label', $idl)
                ->whereIn('ultraviolets.status_ultraviolet', [94])
                ->get();
            $dataSHRejectHistory = [];
            foreach ($tableHistorySHReject as $key => $tableHistorySHReject) {
                $product = $tableHistorySHReject->produk_bahan_baku;
                $label = $tableHistorySHReject->label_ultraviolet;
                $remainingResult = $tableHistorySHReject->total_berat;
                /* $sack = $tableHistorySHReject->ketentuan_karung;
                $result = $tableHistorySHReject->sisa_hasil_berat; */
                $printed = $tableHistorySHReject->name . '<br>' . date('l, d M Y - g:i A', strtotime($tableHistorySHReject->created_at));
                array_push($dataSHRejectHistory, [
                    'product' => $product,
                    'label' => $label,
                    'remaining_result' => $remainingResult,
                    /* 'sack' => $sack,
                    'result' => $result, */
                    'printed' => $printed,
                    'code' => 1
                ]);
            }
            return json_encode($dataSHRejectHistory);
        } else {
            return redirect()->back()->with('danger', 'Akses tidak diijinkan!');
        }
    }

    public function all_history_sorting_cutting_sh(Request $request, $idp, $idl)
    {
        if ($request->ajax()) {
            $tableHistorySHSortingCutting = DB::table('ultraviolets')
                ->join('users as users1', 'users1.id', 'ultraviolets.created_by')
                ->select('ultraviolets.*', 'users1.name')
                //->where('ultraviolets.status', 0)
                //->where('ultraviolets.status_wip', 0)
                ->where('ultraviolets.status_sorting', 0)
                ->where('ultraviolets.status_final', 1)
                //->where('ultraviolets.id_production',$idp)
                ->where('ultraviolets.id_label', $idl)
                ->whereIn('ultraviolets.status_ultraviolet', [94])
                ->get();
            $dataSHSortingCuttingHistory = [];
            foreach ($tableHistorySHSortingCutting as $key => $tableHistorySHSortingCutting) {
                $product = $tableHistorySHSortingCutting->produk_bahan_baku;
                $label = $tableHistorySHSortingCutting->label_ultraviolet;
                $remainingResult = $tableHistorySHSortingCutting->total_berat;
                /* $sack = $tableHistorySHSortingCutting->ketentuan_karung;
                $result = $tableHistorySHSortingCutting->sisa_hasil_berat; */
                $printed = $tableHistorySHSortingCutting->name . '<br>' . date('l, d M Y - g:i A', strtotime($tableHistorySHSortingCutting->created_at));
                array_push($dataSHSortingCuttingHistory, [
                    'product' => $product,
                    'label' => $label,
                    'remaining_result' => $remainingResult,
                    /* 'sack' => $sack,
                    'result' => $result, */
                    'printed' => $printed,
                    'code' => 1
                ]);
            }
            return json_encode($dataSHSortingCuttingHistory);
        } else {
            return redirect()->back()->with('danger', 'Akses tidak diijinkan!');
        }
    }

    public function add_finish_sh(Request $request, $idp, $idl)
    {
        if ($request->ajax()) {
            $product = $request['product'];
            $sack = $request['sack'];
            $weight = $request['weight'];
            $getDataUVFinish = DB::table('ultraviolets')
                //->where('ultraviolets.status', 0)
                //->where('ultraviolets.status_wip', 0)
                ->where('ultraviolets.status_sorting', 1)
                ->where('ultraviolets.status_final', 1)
                //->where('ultraviolets.id_production',$idp)
                ->where('ultraviolets.id_label', $idl)
                ->where('ultraviolets.produk_bahan_baku', $product)
                ->whereNotIn('ultraviolets.status_ultraviolet', [93, 94, 96, 97, 98, 99])
                ->whereNot('ultraviolets.berat_bruto_ultraviolet', 0)
                ->whereNot('ultraviolets.berat_keranjang_ultraviolet', 0)
                ->whereNot('ultraviolets.berat_netto_ultraviolet', 0)
                ->whereNot('ultraviolets.susut_ultraviolet', null)
                //->whereNot('ultraviolets.ketentuan_karung',null)
                //->whereNot('ultraviolets.hasil_bagi_karung',null)
                //->whereNot('ultraviolets.sisa_hasil_berat',null)
                ->whereNot('ultraviolets.sisa_hasil_berat_sh', null)
                ->select('ultraviolets.*')
                ->first();
            $getSumDataSHFinishBeforeFromUV = DB::table('ultraviolets')
                //->where('ultraviolets.status', 0)
                //->where('ultraviolets.status_wip', 0)
                ->where('ultraviolets.status_sorting', 1)
                ->where('ultraviolets.status_final', 1)
                //->where('ultraviolets.id_production',$idp)
                ->where('ultraviolets.id_label', $idl)
                ->where('ultraviolets.produk_bahan_baku', $product)
                ->whereNotIn('ultraviolets.status_ultraviolet', [93, 94, 96, 97, 98, 99])
                ->whereNot('ultraviolets.berat_bruto_ultraviolet', 0)
                ->whereNot('ultraviolets.berat_keranjang_ultraviolet', 0)
                ->whereNot('ultraviolets.berat_netto_ultraviolet', 0)
                ->whereNot('ultraviolets.susut_ultraviolet', null)
                //->whereNot('ultraviolets.ketentuan_karung',null)
                //->whereNot('ultraviolets.hasil_bagi_karung',null)
                //->whereNot('ultraviolets.sisa_hasil_berat',null)
                ->whereNot('ultraviolets.sisa_hasil_berat_sh', null)
                ->pluck('ultraviolets.sisa_hasil_berat_sh')
                ->sum();
            //$newDate = Carbon::now()->format('dmy');
            $pluckShareLine = 'SH';
            $setCodeIO = 'i';
            $pluckShift = '1';
            $replaceLabel = str_replace(['/'], '.', $getDataUVFinish->label_ultraviolet);
            $explodedLabel = explode('.', $replaceLabel);
            $labelUltravioletSH = $explodedLabel[0] . '.' . $explodedLabel[1] . '.' . $explodedLabel[2] . '.' . $explodedLabel[3] . '/' /* . $newDate . '/' */ . $pluckShareLine . $setCodeIO . '.' . $pluckShift;
            $labelUltravioletBarcodeSH = $explodedLabel[0] . $explodedLabel[1] . $explodedLabel[2] . $explodedLabel[3] /* . $newDate */ . $pluckShareLine . $setCodeIO . $pluckShift;
            $labelWIPBarcodeSH = $explodedLabel[0] . $explodedLabel[1] . $explodedLabel[2] . $explodedLabel[3];
            $checkDataSHFinish = DB::table('ultraviolets')
                ->select('ultraviolets.*')
                //->where('ultraviolets.status', 0)
                //->where('ultraviolets.status_wip', 0)
                ->where('ultraviolets.status_sorting', 1)
                ->where('ultraviolets.status_final', 1)
                //->where('ultraviolets.id_production',$idp)
                ->where('ultraviolets.id_label', $idl)
                ->whereIn('ultraviolets.status_ultraviolet', [93])
                ->where('ultraviolets.produk_bahan_baku', $product)
                ->first();
            $getNumberSH = DB::table('ultraviolets')
                //->where('ultraviolets.status', 0)
                //->where('ultraviolets.status_wip', 0)
                ->where('ultraviolets.status_sorting', 1)
                ->where('ultraviolets.status_final', 1)
                //->where('ultraviolets.id_production',$idp)
                ->where('ultraviolets.id_label', $idl)
                ->where('ultraviolets.produk_bahan_baku', $product)
                ->whereIn('ultraviolets.status_ultraviolet', [93])
                ->latest('ultraviolets.created_at')
                ->pluck('ultraviolets.no_bagian')
                ->first();
            if($getSumDataSHFinishBeforeFromUV == $weight) {
                $getSumDataSHFinishBefore = $getSumDataSHFinishBeforeFromUV;
            } else {
                $getSumDataSHFinishBefore = $weight;
            }
            if (!$checkDataSHFinish) {
                $deviationSack = ~~($getSumDataSHFinishBefore / $sack);
                $finalSumDeviationSack = number_format($getSumDataSHFinishBefore - ($sack * $deviationSack), 2);
                $addDataSHFinish = DB::table('ultraviolets')
                    ->insert([
                        'id_production' => $idp,
                        'id_label' => $idl,
                        'no_bagian' => $getNumberSH + 1,
                        'produk_bahan_baku' => $product,
                        'berat_bruto_ultraviolet' => 0,
                        'berat_keranjang_ultraviolet' => 0,
                        'berat_netto_ultraviolet' => 0,
                        'susut_ultraviolet' => 0,
                        'status_sorting' => 1,
                        'status_final' => 1,
                        'total_berat' => $getSumDataSHFinishBefore,
                        'ketentuan_karung' => $sack,
                        'hasil_bagi_karung' => $deviationSack,
                        'sisa_hasil_berat' => $finalSumDeviationSack,
                        'sisa_hasil_berat_sh' => $finalSumDeviationSack,
                        'status_ultraviolet' => 93,
                        'label_ultraviolet' => $labelUltravioletSH,
                        'label_ultraviolet_barcode' => $labelUltravioletBarcodeSH,
                        'label_wip' => $labelWIPBarcodeSH,
                        'status' => 0,
                        'status_wip' => 0,
                        'created_by' => Auth::user()->id,
                        'created_at' => Carbon::now(),
                        'updated_by' => Auth::user()->id,
                        'updated_at' => Carbon::now()
                    ]);
                if ($addDataSHFinish) {
                    $updateRemainingSHForUV = DB::table('ultraviolets')
                        //->where('ultraviolets.status', 0)
                        //->where('ultraviolets.status_wip', 0)
                        ->where('ultraviolets.produk_bahan_baku', $product)
                        ->where('ultraviolets.status_sorting', 1)
                        ->where('ultraviolets.status_final', 1)
                        //->where('ultraviolets.id_production',$idp)
                        ->where('ultraviolets.id_label', $idl)
                        ->whereNotIn('ultraviolets.status_ultraviolet', [93, 94, 96, 97, 98, 99])
                        ->whereNot('ultraviolets.berat_bruto_ultraviolet', 0)
                        ->whereNot('ultraviolets.berat_keranjang_ultraviolet', 0)
                        ->whereNot('ultraviolets.berat_netto_ultraviolet', 0)
                        ->whereNot('ultraviolets.susut_ultraviolet', null)
                        ->whereNot('ultraviolets.total_berat', null)
                        // ->whereNot('ultraviolets.ketentuan_karung',null)
                        // ->whereNot('ultraviolets.hasil_bagi_karung',null)
                        ->whereNot('ultraviolets.sisa_hasil_berat', null)
                        ->whereNot('ultraviolets.sisa_hasil_berat_sh', null)
                        ->update(array(
                            'sisa_hasil_berat_sh' => null,
                            'updated_by' => Auth::user()->id,
                            'updated_at' => Carbon::now()
                        ));
                    $historySHUV = DB::table('histories')
                        ->insert([
                            'name_history' => 'Add Remaining of UV',
                            'content_history' => 'Tambah Sisa Hasil ' . $product . ' dari UV.',
                            'alert_history' => 'success',
                            'action_history' => 'plus',
                            'status' => 1,
                            'created_by' => Auth::user()->id,
                            'created_at' => Carbon::now(),
                            'updated_by' => Auth::user()->id,
                            'updated_at' => Carbon::now()
                        ]);
                    return json_encode(['code' => 1, 'message' => 'Tambah UV Sisa Hasil Berhasil. Produk UV: ' . $product]);
                } else {
                    return json_encode(['code' => 0, 'message' => 'Tambah UV Sisa Hasil Gagal. Produk UV: ' . $product]);
                }
            } else {
                $getDataSHFinish = DB::table('ultraviolets')
                    //->where('ultraviolets.status', 0)
                    //->where('ultraviolets.status_wip', 0)
                    ->where('ultraviolets.produk_bahan_baku', $product)
                    ->where('ultraviolets.status_sorting', 1)
                    ->where('ultraviolets.status_final', 1)
                    //->where('ultraviolets.id_production',$idp)
                    ->where('ultraviolets.id_label', $idl)
                    ->whereIn('ultraviolets.status_ultraviolet', [93])
                    ->whereNotIn('ultraviolets.status_ultraviolet', [94])
                    ->select('ultraviolets.no_bagian', 'ultraviolets.ketentuan_karung', 'ultraviolets.total_berat', 'ultraviolets.label_ultraviolet', 'ultraviolets.label_ultraviolet_barcode', 'ultraviolets.label_wip')
                    ->first();
                /* $pluckProductName = abbreviate($product);
                $setProductCode = Str::upper($pluckProductName);
                $setCodeFinish = 'Y';
                $pluckLabel = DB::table('labels')
                    ->where('labels.id',$idl)
                    ->pluck('labels.label')
                    ->first(); */
                $pluckDate = DB::table('share_lines')
                    //->where('share_lines.id',$id)
                    ->where('share_lines.id_production', $idp)
                    ->where('share_lines.id_label', $idl)
                    ->pluck('share_lines.created_at')
                    ->first();
                //$newDate = Carbon::/* parse($pluckDate) */now()->format('dmy');
                /* $pluckShareLine = 'SH';
                $setCodeIO = 'i';
                $pluckShift = DB::table('share_lines')
                    //->where('share_lines.id',$id)
                    ->where('share_lines.id_production',$idp)
                    ->where('share_lines.id_label',$idl)
                    ->pluck('share_lines.shift')
                    ->first(); */
                // $replaceLabel = str_replace(['/'], '.', $getDataSHFinish->label_ultraviolet);
                // $explodedLabel = explode('.', $replaceLabel);
                // $labelUltravioletSHNew = $explodedLabel[0] . '.' . $explodedLabel[1] . '.' . $explodedLabel[2] . '.' . $explodedLabel[3] . '/' /* . $newDate . '/' */ . $explodedLabel[4] . $explodedLabel[5] . '.' . $explodedLabel[6];
                // $labelUltravioletBarcodeSHNew = $explodedLabel[0] . $explodedLabel[1] . $explodedLabel[2] . $explodedLabel[3] /* . $newDate */ . $explodedLabel[4] . $explodedLabel[5] . $explodedLabel[6];
                $sumDataSHForNew = $getSumDataSHFinishBefore /* + $getDataSHFinish->total_berat */;
                $deviationSackForNew = ~~($sumDataSHForNew / $getDataSHFinish->ketentuan_karung);
                $finalSumDeviationSackForNew = number_format($sumDataSHForNew - ($getDataSHFinish->ketentuan_karung * $deviationSackForNew), 2);
                if ($getDataSHFinish) {
                    $addNewDataSHFinish = DB::table('ultraviolets')
                        ->insertGetId([
                            'id_production' => $idp,
                            'id_label' => $idl,
                            'no_bagian' => $getNumberSH + 1,
                            'produk_bahan_baku' => $product,
                            'berat_bruto_ultraviolet' => 0,
                            'berat_keranjang_ultraviolet' => 0,
                            'berat_netto_ultraviolet' => 0,
                            'susut_ultraviolet' => 0,
                            'status_sorting' => 1,
                            'status_final' => 1,
                            'total_berat' => $sumDataSHForNew,
                            'ketentuan_karung' => $getDataSHFinish->ketentuan_karung,
                            'hasil_bagi_karung' => $deviationSackForNew,
                            'sisa_hasil_berat' => $finalSumDeviationSackForNew,
                            'sisa_hasil_berat_sh' => $finalSumDeviationSackForNew,
                            'status_ultraviolet' => 93,
                            'label_ultraviolet' => $getDataSHFinish->label_ultraviolet,
                            'label_ultraviolet_barcode' => $getDataSHFinish->label_ultraviolet_barcode,
                            'label_wip' => $getDataSHFinish->label_wip,
                            'status' => 0,
                            'status_wip' => 0,
                            'created_by' => Auth::user()->id,
                            'created_at' => Carbon::now(),
                            'updated_by' => Auth::user()->id,
                            'updated_at' => Carbon::now()
                        ]);
                    if ($addNewDataSHFinish) {
                        $updateRemainingSHForUV = DB::table('ultraviolets')
                            //->where('ultraviolets.status', 0)
                            //->where('ultraviolets.status_wip', 0)
                            ->where('ultraviolets.produk_bahan_baku', $product)
                            ->where('ultraviolets.status_sorting', 1)
                            ->where('ultraviolets.status_final', 1)
                            //->where('ultraviolets.id_production',$idp)
                            ->where('ultraviolets.id_label', $idl)
                            ->whereNotIn('ultraviolets.status_ultraviolet', [93, 94, 96, 97, 98, 99])
                            ->whereNot('ultraviolets.berat_bruto_ultraviolet', 0)
                            ->whereNot('ultraviolets.berat_keranjang_ultraviolet', 0)
                            ->whereNot('ultraviolets.berat_netto_ultraviolet', 0)
                            ->whereNot('ultraviolets.susut_ultraviolet', null)
                            ->whereNot('ultraviolets.total_berat', null)
                            // ->whereNot('ultraviolets.ketentuan_karung',null)
                            // ->whereNot('ultraviolets.hasil_bagi_karung',null)
                            ->whereNot('ultraviolets.sisa_hasil_berat', null)
                            ->whereNot('ultraviolets.sisa_hasil_berat_sh', null)
                            ->update(array(
                                'sisa_hasil_berat_sh' => null,
                                'updated_by' => Auth::user()->id,
                                'updated_at' => Carbon::now()
                            ));
                        /* $updateAndDisabledOldDataSHFinish = DB::table('ultraviolets')
                            //->where('ultraviolets.status', 0)
                            //->where('ultraviolets.status_wip', 0)
                            ->where('ultraviolets.produk_bahan_baku', $product)
                            ->where('ultraviolets.status_sorting', 1)
                            ->where('ultraviolets.status_final', 1)
                            //->where('ultraviolets.id_production',$idp)
                            ->where('ultraviolets.id_label', $idl)
                            ->whereIn('ultraviolets.status_ultraviolet', [93])
                            ->whereNotIn('ultraviolets.status_ultraviolet', [94])
                            ->whereNot('ultraviolets.id', $addNewDataSHFinish)
                            ->update(array(
                                'sisa_hasil_berat_sh' => null,
                                'status_ultraviolet' => 94,
                                'updated_by' => Auth::user()->id,
                                'updated_at' => Carbon::now()
                            )); */
                        $historySHUV = DB::table('histories')
                            ->insert([
                                'name_history' => 'Add Remaining of UV',
                                'content_history' => 'Tambah Sisa Hasil ' . $product . ' dari UV.',
                                'alert_history' => 'success',
                                'action_history' => 'plus',
                                'status' => 1,
                                'created_by' => Auth::user()->id,
                                'created_at' => Carbon::now(),
                                'updated_by' => Auth::user()->id,
                                'updated_at' => Carbon::now()
                            ]);
                        return json_encode(['code' => 1, 'message' => 'Tambah UV Sisa Hasil Berhasil. Produk UV: ' . $product]);
                    } else {
                        return json_encode(['code' => 0, 'message' => 'Tambah UV Sisa Hasil Gagal. Produk UV: ' . $product]);
                    }
                }
            }
        } else {
            return redirect()->back()->with('danger', 'Akses tidak diijinkan!');
        }
    }

    public function add_packing_sh(Request $request, $idp, $idl)
    {
        if ($request->ajax()) {
            $product = $request['product'];
            $sack = $request['sack'];
            $weight = $request['weight'];
            $getDataUVFinish = DB::table('ultraviolets')
                //->where('ultraviolets.status', 0)
                //->where('ultraviolets.status_wip', 0)
                ->where('ultraviolets.status_sorting', 1)
                ->where('ultraviolets.status_final', 1)
                //->where('ultraviolets.id_production',$idp)
                ->where('ultraviolets.id_label', $idl)
                ->where('ultraviolets.produk_bahan_baku', $product)
                ->whereNotIn('ultraviolets.status_ultraviolet', [92, 93, 94, 96, 97, 98, 99])
                ->whereNot('ultraviolets.berat_bruto_ultraviolet', 0)
                ->whereNot('ultraviolets.berat_keranjang_ultraviolet', 0)
                ->whereNot('ultraviolets.berat_netto_ultraviolet', 0)
                ->whereNot('ultraviolets.susut_ultraviolet', null)
                //->whereNot('ultraviolets.ketentuan_karung',null)
                //->whereNot('ultraviolets.hasil_bagi_karung',null)
                //->whereNot('ultraviolets.sisa_hasil_berat',null)
                ->whereNot('ultraviolets.sisa_hasil_berat_sh', null)
                ->select('ultraviolets.*')
                ->first();
            $getSumDataSHFinishBeforeFromUV = DB::table('ultraviolets')
                //->where('ultraviolets.status', 0)
                //->where('ultraviolets.status_wip', 0)
                ->where('ultraviolets.status_sorting', 1)
                ->where('ultraviolets.status_final', 1)
                //->where('ultraviolets.id_production',$idp)
                ->where('ultraviolets.id_label', $idl)
                ->where('ultraviolets.produk_bahan_baku', $product)
                ->whereNotIn('ultraviolets.status_ultraviolet', [92, 93, 94, 96, 97, 98, 99])
                ->whereNot('ultraviolets.berat_bruto_ultraviolet', 0)
                ->whereNot('ultraviolets.berat_keranjang_ultraviolet', 0)
                ->whereNot('ultraviolets.berat_netto_ultraviolet', 0)
                ->whereNot('ultraviolets.susut_ultraviolet', null)
                //->whereNot('ultraviolets.ketentuan_karung',null)
                //->whereNot('ultraviolets.hasil_bagi_karung',null)
                //->whereNot('ultraviolets.sisa_hasil_berat',null)
                ->whereNot('ultraviolets.sisa_hasil_berat_sh', null)
                ->pluck('ultraviolets.sisa_hasil_berat_sh')
                ->sum();
            //$newDate = Carbon::now()->format('dmy');
            $pluckShareLine = 'SH';
            $setCodeIO = 'i';
            $pluckShift = '1';
            $replaceLabel = str_replace(['/'], '.', $getDataUVFinish->label_ultraviolet);
            $explodedLabel = explode('.', $replaceLabel);
            $labelUltravioletSH = $explodedLabel[0] . '.' . $explodedLabel[1] . '.' . $explodedLabel[2] . '.' . $explodedLabel[3] . '/' /* . $newDate . '/' */ . $pluckShareLine . $setCodeIO . '.' . $pluckShift;
            $labelUltravioletBarcodeSH = $explodedLabel[0] . $explodedLabel[1] . $explodedLabel[2] . $explodedLabel[3] /* . $newDate */ . $pluckShareLine . $setCodeIO . $pluckShift;
            $labelWIPBarcodeSH = $explodedLabel[0] . $explodedLabel[1] . $explodedLabel[2] . $explodedLabel[3];
            $checkDataSHFinish = DB::table('ultraviolets')
                ->select('ultraviolets.*')
                //->where('ultraviolets.status', 0)
                //->where('ultraviolets.status_wip', 0)
                ->where('ultraviolets.status_sorting', 1)
                ->where('ultraviolets.status_final', 1)
                //->where('ultraviolets.id_production',$idp)
                ->where('ultraviolets.id_label', $idl)
                ->whereIn('ultraviolets.status_ultraviolet', [92])
                ->where('ultraviolets.produk_bahan_baku', $product)
                ->first();
            $getNumberSH = DB::table('ultraviolets')
                //->where('ultraviolets.status', 0)
                //->where('ultraviolets.status_wip', 0)
                ->where('ultraviolets.status_sorting', 1)
                ->where('ultraviolets.status_final', 1)
                //->where('ultraviolets.id_production',$idp)
                ->where('ultraviolets.id_label', $idl)
                ->where('ultraviolets.produk_bahan_baku', $product)
                ->whereIn('ultraviolets.status_ultraviolet', [92])
                ->latest('ultraviolets.created_at')
                ->pluck('ultraviolets.no_bagian')
                ->first();
            if($getSumDataSHFinishBeforeFromUV == $weight) {
                $getSumDataSHFinishBefore = $getSumDataSHFinishBeforeFromUV;
            } else {
                $getSumDataSHFinishBefore = $weight;
            }
            if (!$checkDataSHFinish) {
                $deviationSack = ~~($getSumDataSHFinishBefore / $sack);
                $finalSumDeviationSack = number_format($getSumDataSHFinishBefore - ($sack * $deviationSack), 2);
                $addDataSHFinish = DB::table('ultraviolets')
                    ->insert([
                        'id_production' => $idp,
                        'id_label' => $idl,
                        'no_bagian' => $getNumberSH + 1,
                        'produk_bahan_baku' => $product,
                        'berat_bruto_ultraviolet' => 0,
                        'berat_keranjang_ultraviolet' => 0,
                        'berat_netto_ultraviolet' => 0,
                        'susut_ultraviolet' => 0,
                        'status_sorting' => 1,
                        'status_final' => 1,
                        'total_berat' => $getSumDataSHFinishBefore,
                        'ketentuan_karung' => $sack,
                        'hasil_bagi_karung' => $deviationSack,
                        'sisa_hasil_berat' => $finalSumDeviationSack,
                        'sisa_hasil_berat_sh' => $finalSumDeviationSack,
                        'status_ultraviolet' => 92,
                        'label_ultraviolet' => $labelUltravioletSH,
                        'label_ultraviolet_barcode' => $labelUltravioletBarcodeSH,
                        'label_wip' => $labelWIPBarcodeSH,
                        'status' => 0,
                        'status_wip' => 0,
                        'created_by' => Auth::user()->id,
                        'created_at' => Carbon::now(),
                        'updated_by' => Auth::user()->id,
                        'updated_at' => Carbon::now()
                    ]);
                if ($addDataSHFinish) {
                    $updateRemainingSHForUV = DB::table('ultraviolets')
                        //->where('ultraviolets.status', 0)
                        //->where('ultraviolets.status_wip', 0)
                        ->where('ultraviolets.produk_bahan_baku', $product)
                        ->where('ultraviolets.status_sorting', 1)
                        ->where('ultraviolets.status_final', 1)
                        //->where('ultraviolets.id_production',$idp)
                        ->where('ultraviolets.id_label', $idl)
                        ->whereNotIn('ultraviolets.status_ultraviolet', [92, 93, 94, 96, 97, 98, 99])
                        ->whereNot('ultraviolets.berat_bruto_ultraviolet', 0)
                        ->whereNot('ultraviolets.berat_keranjang_ultraviolet', 0)
                        ->whereNot('ultraviolets.berat_netto_ultraviolet', 0)
                        ->whereNot('ultraviolets.susut_ultraviolet', null)
                        ->whereNot('ultraviolets.total_berat', null)
                        // ->whereNot('ultraviolets.ketentuan_karung',null)
                        // ->whereNot('ultraviolets.hasil_bagi_karung',null)
                        ->whereNot('ultraviolets.sisa_hasil_berat', null)
                        ->whereNot('ultraviolets.sisa_hasil_berat_sh', null)
                        ->update(array(
                            'sisa_hasil_berat_sh' => null,
                            'updated_by' => Auth::user()->id,
                            'updated_at' => Carbon::now()
                        ));
                    $historySHUV = DB::table('histories')
                        ->insert([
                            'name_history' => 'Add Remaining of UV',
                            'content_history' => 'Tambah Sisa Hasil ' . $product . ' dari UV.',
                            'alert_history' => 'success',
                            'action_history' => 'plus',
                            'status' => 1,
                            'created_by' => Auth::user()->id,
                            'created_at' => Carbon::now(),
                            'updated_by' => Auth::user()->id,
                            'updated_at' => Carbon::now()
                        ]);
                    return json_encode(['code' => 1, 'message' => 'Tambah UV Sisa Hasil Berhasil. Produk UV: ' . $product]);
                } else {
                    return json_encode(['code' => 0, 'message' => 'Tambah UV Sisa Hasil Gagal. Produk UV: ' . $product]);
                }
            } else {
                $getDataSHFinish = DB::table('ultraviolets')
                    //->where('ultraviolets.status', 0)
                    //->where('ultraviolets.status_wip', 0)
                    ->where('ultraviolets.produk_bahan_baku', $product)
                    ->where('ultraviolets.status_sorting', 1)
                    ->where('ultraviolets.status_final', 1)
                    //->where('ultraviolets.id_production',$idp)
                    ->where('ultraviolets.id_label', $idl)
                    ->whereIn('ultraviolets.status_ultraviolet', [92])
                    ->whereNotIn('ultraviolets.status_ultraviolet', [94])
                    ->select('ultraviolets.no_bagian', 'ultraviolets.ketentuan_karung', 'ultraviolets.total_berat', 'ultraviolets.label_ultraviolet', 'ultraviolets.label_ultraviolet_barcode', 'ultraviolets.label_wip')
                    ->first();
                /* $pluckProductName = abbreviate($product);
                $setProductCode = Str::upper($pluckProductName);
                $setCodeFinish = 'Y';
                $pluckLabel = DB::table('labels')
                    ->where('labels.id',$idl)
                    ->pluck('labels.label')
                    ->first(); */
                $pluckDate = DB::table('share_lines')
                    //->where('share_lines.id',$id)
                    ->where('share_lines.id_production', $idp)
                    ->where('share_lines.id_label', $idl)
                    ->pluck('share_lines.created_at')
                    ->first();
                //$newDate = Carbon::/* parse($pluckDate) */now()->format('dmy');
                /* $pluckShareLine = 'SH';
                $setCodeIO = 'i';
                $pluckShift = DB::table('share_lines')
                    //->where('share_lines.id',$id)
                    ->where('share_lines.id_production',$idp)
                    ->where('share_lines.id_label',$idl)
                    ->pluck('share_lines.shift')
                    ->first(); */
                // $replaceLabel = str_replace(['/'], '.', $getDataSHFinish->label_ultraviolet);
                // $explodedLabel = explode('.', $replaceLabel);
                // $labelUltravioletSHNew = $explodedLabel[0] . '.' . $explodedLabel[1] . '.' . $explodedLabel[2] . '.' . $explodedLabel[3] . '/' /* . $newDate . '/' */ . $explodedLabel[4] . $explodedLabel[5] . '.' . $explodedLabel[6];
                // $labelUltravioletBarcodeSHNew = $explodedLabel[0] . $explodedLabel[1] . $explodedLabel[2] . $explodedLabel[3] /* . $newDate */ . $explodedLabel[4] . $explodedLabel[5] . $explodedLabel[6];
                $sumDataSHForNew = $getSumDataSHFinishBefore /* + $getDataSHFinish->total_berat */;
                $deviationSackForNew = ~~($sumDataSHForNew / $getDataSHFinish->ketentuan_karung);
                $finalSumDeviationSackForNew = number_format($sumDataSHForNew - ($getDataSHFinish->ketentuan_karung * $deviationSackForNew), 2);
                if ($getDataSHFinish) {
                    $addNewDataSHFinish = DB::table('ultraviolets')
                        ->insertGetId([
                            'id_production' => $idp,
                            'id_label' => $idl,
                            'no_bagian' => $getNumberSH + 1,
                            'produk_bahan_baku' => $product,
                            'berat_bruto_ultraviolet' => 0,
                            'berat_keranjang_ultraviolet' => 0,
                            'berat_netto_ultraviolet' => 0,
                            'susut_ultraviolet' => 0,
                            'status_sorting' => 1,
                            'status_final' => 1,
                            'total_berat' => $sumDataSHForNew,
                            'ketentuan_karung' => $getDataSHFinish->ketentuan_karung,
                            'hasil_bagi_karung' => $deviationSackForNew,
                            'sisa_hasil_berat' => $finalSumDeviationSackForNew,
                            'sisa_hasil_berat_sh' => $finalSumDeviationSackForNew,
                            'status_ultraviolet' => 92,
                            'label_ultraviolet' => $getDataSHFinish->label_ultraviolet,
                            'label_ultraviolet_barcode' => $getDataSHFinish->label_ultraviolet_barcode,
                            'label_wip' => $getDataSHFinish->label_wip,
                            'status' => 0,
                            'status_wip' => 0,
                            'created_by' => Auth::user()->id,
                            'created_at' => Carbon::now(),
                            'updated_by' => Auth::user()->id,
                            'updated_at' => Carbon::now()
                        ]);
                    if ($addNewDataSHFinish) {
                        $updateRemainingSHForUV = DB::table('ultraviolets')
                            //->where('ultraviolets.status', 0)
                            //->where('ultraviolets.status_wip', 0)
                            ->where('ultraviolets.produk_bahan_baku', $product)
                            ->where('ultraviolets.status_sorting', 1)
                            ->where('ultraviolets.status_final', 1)
                            //->where('ultraviolets.id_production',$idp)
                            ->where('ultraviolets.id_label', $idl)
                            ->whereNotIn('ultraviolets.status_ultraviolet', [92, 93, 94, 96, 97, 98, 99])
                            ->whereNot('ultraviolets.berat_bruto_ultraviolet', 0)
                            ->whereNot('ultraviolets.berat_keranjang_ultraviolet', 0)
                            ->whereNot('ultraviolets.berat_netto_ultraviolet', 0)
                            ->whereNot('ultraviolets.susut_ultraviolet', null)
                            ->whereNot('ultraviolets.total_berat', null)
                            // ->whereNot('ultraviolets.ketentuan_karung',null)
                            // ->whereNot('ultraviolets.hasil_bagi_karung',null)
                            ->whereNot('ultraviolets.sisa_hasil_berat', null)
                            ->whereNot('ultraviolets.sisa_hasil_berat_sh', null)
                            ->update(array(
                                'sisa_hasil_berat_sh' => null,
                                'updated_by' => Auth::user()->id,
                                'updated_at' => Carbon::now()
                            ));
                        /* $updateAndDisabledOldDataSHFinish = DB::table('ultraviolets')
                            //->where('ultraviolets.status', 0)
                            //->where('ultraviolets.status_wip', 0)
                            ->where('ultraviolets.produk_bahan_baku', $product)
                            ->where('ultraviolets.status_sorting', 1)
                            ->where('ultraviolets.status_final', 1)
                            //->where('ultraviolets.id_production',$idp)
                            ->where('ultraviolets.id_label', $idl)
                            ->whereIn('ultraviolets.status_ultraviolet', [92])
                            ->whereNotIn('ultraviolets.status_ultraviolet', [94])
                            ->whereNot('ultraviolets.id', $addNewDataSHFinish)
                            ->update(array(
                                'sisa_hasil_berat_sh' => null,
                                'status_ultraviolet' => 94,
                                'updated_by' => Auth::user()->id,
                                'updated_at' => Carbon::now()
                            )); */
                        $historySHUV = DB::table('histories')
                            ->insert([
                                'name_history' => 'Add Remaining of UV',
                                'content_history' => 'Tambah Sisa Hasil ' . $product . ' dari UV.',
                                'alert_history' => 'success',
                                'action_history' => 'plus',
                                'status' => 1,
                                'created_by' => Auth::user()->id,
                                'created_at' => Carbon::now(),
                                'updated_by' => Auth::user()->id,
                                'updated_at' => Carbon::now()
                            ]);
                        return json_encode(['code' => 1, 'message' => 'Tambah UV Sisa Hasil Berhasil. Produk UV: ' . $product]);
                    } else {
                        return json_encode(['code' => 0, 'message' => 'Tambah UV Sisa Hasil Gagal. Produk UV: ' . $product]);
                    }
                }
            }
        } else {
            return redirect()->back()->with('danger', 'Akses tidak diijinkan!');
        }
    }

    public function store_reject_sh(Request $request, $idp, $idl)
    {
        if ($request->ajax()) {
            $product = $request['product'];
            $weight = $request['weight'];
            $getDataUVReject = DB::table('ultraviolets')
                //->where('ultraviolets.status', 0)
                //->where('ultraviolets.status_wip', 0)
                ->where('ultraviolets.status_sorting', 0)
                ->where('ultraviolets.status_final', 0)
                //->where('ultraviolets.id_production',$idp)
                ->where('ultraviolets.id_label', $idl)
                ->where('ultraviolets.produk_bahan_baku', $product)
                ->whereNotIn('ultraviolets.status_ultraviolet', [93, 94, 96, 97, 98, 99])
                // ->whereNot('ultraviolets.berat_bruto_ultraviolet',0)
                // ->whereNot('ultraviolets.berat_keranjang_ultraviolet',0)
                // ->whereNot('ultraviolets.berat_netto_ultraviolet',0)
                // ->whereNot('ultraviolets.susut_ultraviolet',null)
                //->whereNot('ultraviolets.ketentuan_karung',null)
                //->whereNot('ultraviolets.hasil_bagi_karung',null)
                //->whereNot('ultraviolets.sisa_hasil_berat',null)
                ->whereNot('ultraviolets.sisa_hasil_berat_sh', null)
                ->select('ultraviolets.*')
                ->first();
            $getSumDataSHRejectBeforeFromUV = DB::table('ultraviolets')
                //->where('ultraviolets.status', 0)
                //->where('ultraviolets.status_wip', 0)
                ->where('ultraviolets.status_sorting', 0)
                ->where('ultraviolets.status_final', 0)
                //->where('ultraviolets.id_production',$idp)
                ->where('ultraviolets.id_label', $idl)
                ->where('ultraviolets.produk_bahan_baku', $product)
                ->whereNotIn('ultraviolets.status_ultraviolet', [93, 94, 96, 97, 98, 99])
                // ->whereNot('ultraviolets.berat_bruto_ultraviolet',0)
                // ->whereNot('ultraviolets.berat_keranjang_ultraviolet',0)
                // ->whereNot('ultraviolets.berat_netto_ultraviolet',0)
                // ->whereNot('ultraviolets.susut_ultraviolet',null)
                //->whereNot('ultraviolets.ketentuan_karung',null)
                //->whereNot('ultraviolets.hasil_bagi_karung',null)
                //->whereNot('ultraviolets.sisa_hasil_berat',null)
                ->whereNot('ultraviolets.sisa_hasil_berat_sh', null)
                ->pluck('ultraviolets.sisa_hasil_berat_sh')
                ->sum();
            //$newDate = Carbon::now()->format('dmy');
            $pluckShareLine = 'SH';
            $setCodeIO = 'i';
            $pluckShift = '1';
            $replaceLabel = str_replace(['/'], '.', $getDataUVReject->label_ultraviolet);
            $explodedLabel = explode('.', $replaceLabel);
            $labelUltravioletSH = $explodedLabel[0] . '.' . $explodedLabel[1] . '.' . $explodedLabel[2] . '.' . $explodedLabel[3] . '/' /* . $newDate . '/' */ . $pluckShareLine . $setCodeIO . '.' . $pluckShift;
            $labelUltravioletBarcodeSH = $explodedLabel[0] . $explodedLabel[1] . $explodedLabel[2] . $explodedLabel[3] /* . $newDate */ . $pluckShareLine . $setCodeIO . $pluckShift;
            $labelWIPBarcodeSH = $explodedLabel[0] . $explodedLabel[1] . $explodedLabel[2] . $explodedLabel[3];
            $checkDataSHReject = DB::table('ultraviolets')
                ->select('ultraviolets.*')
                //->where('ultraviolets.status', 0)
                //->where('ultraviolets.status_wip', 0)
                ->where('ultraviolets.status_sorting', 0)
                ->where('ultraviolets.status_final', 0)
                //->where('ultraviolets.id_production',$idp)
                ->where('ultraviolets.id_label', $idl)
                ->whereIn('ultraviolets.status_ultraviolet', [93])
                ->where('ultraviolets.produk_bahan_baku', $product)
                ->first();
            $getNumberSH = DB::table('ultraviolets')
                //->where('ultraviolets.status', 0)
                //->where('ultraviolets.status_wip', 0)
                ->where('ultraviolets.status_sorting', 0)
                ->where('ultraviolets.status_final', 0)
                //->where('ultraviolets.id_production',$idp)
                ->where('ultraviolets.id_label', $idl)
                ->whereIn('ultraviolets.status_ultraviolet', [93])
                ->pluck('ultraviolets.no_bagian')
                ->first();
            if($getSumDataSHRejectBeforeFromUV == $weight) {
                $getSumDataSHRejectBefore = $getSumDataSHRejectBeforeFromUV;
            } else {
                $getSumDataSHRejectBefore = $weight;
            }
            if (!$checkDataSHReject) {
                //$deviationSack = ~~($getSumDataSHRejectBefore / $sack);
                //$finalSumDeviationSack = number_format($getSumDataSHRejectBefore - ($sack * $deviationSack),2);
                $addDataSHReject = DB::table('ultraviolets')
                    ->insert([
                        'id_production' => $idp,
                        'id_label' => $idl,
                        'no_bagian' => $getNumberSH + 1,
                        'produk_bahan_baku' => $product,
                        'berat_bruto_ultraviolet' => 0,
                        'berat_keranjang_ultraviolet' => 0,
                        'berat_netto_ultraviolet' => 0,
                        'susut_ultraviolet' => 0,
                        'status_sorting' => 0,
                        'status_final' => 0,
                        'total_berat' => $getSumDataSHRejectBefore,
                        /* 'ketentuan_karung'=>$sack,
                        'hasil_bagi_karung'=>$deviationSack, */
                        'sisa_hasil_berat' => $getSumDataSHRejectBefore,
                        'sisa_hasil_berat_sh' => $getSumDataSHRejectBefore,
                        'status_ultraviolet' => 93,
                        'label_ultraviolet' => $labelUltravioletSH,
                        'label_ultraviolet_barcode' => $labelUltravioletBarcodeSH,
                        'label_wip' => $labelWIPBarcodeSH,
                        'status' => 0,
                        'status_wip' => 0,
                        'created_by' => Auth::user()->id,
                        'created_at' => Carbon::now(),
                        'updated_by' => Auth::user()->id,
                        'updated_at' => Carbon::now()
                    ]);
                if ($addDataSHReject) {
                    $updateRemainingSHForUV = DB::table('ultraviolets')
                        //->where('ultraviolets.status', 0)
                        //->where('ultraviolets.status_wip', 0)
                        ->where('ultraviolets.produk_bahan_baku', $product)
                        ->where('ultraviolets.status_sorting', 0)
                        ->where('ultraviolets.status_final', 0)
                        //->where('ultraviolets.id_production',$idp)
                        ->where('ultraviolets.id_label', $idl)
                        ->whereNotIn('ultraviolets.status_ultraviolet', [93, 94, 96, 97, 98, 99])
                        // ->whereNot('ultraviolets.berat_bruto_ultraviolet',0)
                        // ->whereNot('ultraviolets.berat_keranjang_ultraviolet',0)
                        // ->whereNot('ultraviolets.berat_netto_ultraviolet',0)
                        // ->whereNot('ultraviolets.susut_ultraviolet',null)
                        // ->whereNot('ultraviolets.total_berat',null)
                        // ->whereNot('ultraviolets.ketentuan_karung',null)
                        // ->whereNot('ultraviolets.hasil_bagi_karung',null)
                        ->whereNot('ultraviolets.sisa_hasil_berat', null)
                        ->whereNot('ultraviolets.sisa_hasil_berat_sh', null)
                        ->update(array(
                            'sisa_hasil_berat_sh' => null,
                            'updated_by' => Auth::user()->id,
                            'updated_at' => Carbon::now()
                        ));
                    $historySHUV = DB::table('histories')
                        ->insert([
                            'name_history' => 'Add Remaining of UV',
                            'content_history' => 'Tambah Sisa Hasil ' . $product . ' dari UV.',
                            'alert_history' => 'success',
                            'action_history' => 'plus',
                            'status' => 1,
                            'created_by' => Auth::user()->id,
                            'created_at' => Carbon::now(),
                            'updated_by' => Auth::user()->id,
                            'updated_at' => Carbon::now()
                        ]);
                    return json_encode(['code' => 1, 'message' => 'Tambah UV Sisa Hasil Berhasil. Produk UV: ' . $product]);
                } else {
                    return json_encode(['code' => 0, 'message' => 'Tambah UV Sisa Hasil Gagal. Produk UV: ' . $product]);
                }
            } else {
                $getDataSHReject = DB::table('ultraviolets')
                    //->where('ultraviolets.status', 0)
                    //->where('ultraviolets.status_wip', 0)
                    ->where('ultraviolets.produk_bahan_baku', $product)
                    ->where('ultraviolets.status_sorting', 0)
                    ->where('ultraviolets.status_final', 0)
                    //->where('ultraviolets.id_production',$idp)
                    ->where('ultraviolets.id_label', $idl)
                    ->whereIn('ultraviolets.status_ultraviolet', [93])
                    ->whereNotIn('ultraviolets.status_ultraviolet', [94])
                    ->select('ultraviolets.no_bagian',/* 'ultraviolets.ketentuan_karung', */ 'ultraviolets.sisa_hasil_berat_sh', 'ultraviolets.label_ultraviolet', 'ultraviolets.label_ultraviolet_barcode', 'ultraviolets.label_wip')
                    ->first();
                /* $pluckProductName = abbreviate($product);
                $setProductCode = Str::upper($pluckProductName);
                $setCodeReject = 'Z';
                $pluckLabel = DB::table('labels')
                    ->where('labels.id',$idl)
                    ->pluck('labels.label')
                    ->first(); */
                /* $pluckDate = DB::table('share_lines')
                    //->where('share_lines.id',$id)
                    ->where('share_lines.id_production',$idp)
                    ->where('share_lines.id_label',$idl)
                    ->pluck('share_lines.created_at')
                    ->first(); */
                //$newDate = Carbon::/* parse($pluckDate) */now()->format('dmy');
                /* $pluckShareLine = 'SH';
                $setCodeIO = 'i';
                $pluckShift = DB::table('share_lines')
                    //->where('share_lines.id',$id)
                    ->where('share_lines.id_production',$idp)
                    ->where('share_lines.id_label',$idl)
                    ->pluck('share_lines.shift')
                    ->first(); */
                // $replaceLabel = str_replace(['/'], '.', $getDataSHReject->label_ultraviolet);
                // $explodedLabel = explode('.', $replaceLabel);
                // $labelUltravioletSHNew = $explodedLabel[0] . '.' . $explodedLabel[1] . '.' . $explodedLabel[2] . '.' . $explodedLabel[3] . '/' /* . $newDate . '/' */ . $explodedLabel[4] . $explodedLabel[5] . '.' . $explodedLabel[6];
                // $labelUltravioletBarcodeSHNew = $explodedLabel[0] . $explodedLabel[1] . $explodedLabel[2] . $explodedLabel[3] /* . $newDate */ . $explodedLabel[4] . $explodedLabel[5] . $explodedLabel[6];
                $sumDataSHForNew = $getSumDataSHRejectBefore/*  + $getDataSHReject->sisa_hasil_berat_sh */;
                //$deviationSackForNew = ~~($sumDataSHForNew / $getDataSHReject->ketentuan_karung);
                //$finalSumDeviationSackForNew = number_format($sumDataSHForNew - ($getDataSHReject->ketentuan_karung * $deviationSackForNew),2);
                if ($getDataSHReject) {
                    $addNewDataSHReject = DB::table('ultraviolets')
                        ->insertGetId([
                            'id_production' => $idp,
                            'id_label' => $idl,
                            'no_bagian' => $getDataSHReject->no_bagian,
                            'produk_bahan_baku' => $product,
                            'berat_bruto_ultraviolet' => 0,
                            'berat_keranjang_ultraviolet' => 0,
                            'berat_netto_ultraviolet' => 0,
                            'susut_ultraviolet' => 0,
                            'status_sorting' => 0,
                            'status_final' => 0,
                            'total_berat' => $sumDataSHForNew,
                            /* 'ketentuan_karung'=>$getDataSHReject->ketentuan_karung,
                            'hasil_bagi_karung'=>$deviationSackForNew, */
                            'sisa_hasil_berat' => $sumDataSHForNew,
                            'sisa_hasil_berat_sh' => $sumDataSHForNew,
                            'status_ultraviolet' => 93,
                            'label_ultraviolet' => $getDataSHReject->label_ultraviolet,
                            'label_ultraviolet_barcode' => $getDataSHReject->label_ultraviolet_barcode,
                            'label_wip' => $getDataSHReject->label_wip,
                            'status' => 0,
                            'status_wip' => 0,
                            'created_by' => Auth::user()->id,
                            'created_at' => Carbon::now(),
                            'updated_by' => Auth::user()->id,
                            'updated_at' => Carbon::now()
                        ]);
                    if ($addNewDataSHReject) {
                        $updateRemainingSHForUV = DB::table('ultraviolets')
                            //->where('ultraviolets.status', 0)
                            //->where('ultraviolets.status_wip', 0)
                            ->where('ultraviolets.produk_bahan_baku', $product)
                            ->where('ultraviolets.status_sorting', 0)
                            ->where('ultraviolets.status_final', 0)
                            //->where('ultraviolets.id_production',$idp)
                            ->where('ultraviolets.id_label', $idl)
                            ->whereNotIn('ultraviolets.status_ultraviolet', [93, 94, 96, 97, 98, 99])
                            // ->whereNot('ultraviolets.berat_bruto_ultraviolet',0)
                            // ->whereNot('ultraviolets.berat_keranjang_ultraviolet',0)
                            // ->whereNot('ultraviolets.berat_netto_ultraviolet',0)
                            // ->whereNot('ultraviolets.susut_ultraviolet',null)
                            // ->whereNot('ultraviolets.total_berat',null)
                            // ->whereNot('ultraviolets.ketentuan_karung',null)
                            // ->whereNot('ultraviolets.hasil_bagi_karung',null)
                            //->whereNot('ultraviolets.sisa_hasil_berat',null)
                            ->whereNot('ultraviolets.sisa_hasil_berat_sh', null)
                            ->update(array(
                                'sisa_hasil_berat_sh' => null,
                                'updated_by' => Auth::user()->id,
                                'updated_at' => Carbon::now()
                            ));
                        $updateAndDisabledOldDataSHReject = DB::table('ultraviolets')
                            //->where('ultraviolets.status', 0)
                            //->where('ultraviolets.status_wip', 0)
                            ->where('ultraviolets.produk_bahan_baku', $product)
                            ->where('ultraviolets.status_sorting', 0)
                            ->where('ultraviolets.status_final', 0)
                            //->where('ultraviolets.id_production',$idp)
                            ->where('ultraviolets.id_label', $idl)
                            ->whereIn('ultraviolets.status_ultraviolet', [93])
                            ->whereNotIn('ultraviolets.status_ultraviolet', [94])
                            ->whereNot('ultraviolets.id', $addNewDataSHReject)
                            ->update(array(
                                'sisa_hasil_berat_sh' => null,
                                'status_ultraviolet' => 94,
                                'updated_by' => Auth::user()->id,
                                'updated_at' => Carbon::now()
                            ));
                        $historySHUV = DB::table('histories')
                            ->insert([
                                'name_history' => 'Add Remaining of UV',
                                'content_history' => 'Tambah Sisa Hasil ' . $product . ' dari UV.',
                                'alert_history' => 'success',
                                'action_history' => 'plus',
                                'status' => 1,
                                'created_by' => Auth::user()->id,
                                'created_at' => Carbon::now(),
                                'updated_by' => Auth::user()->id,
                                'updated_at' => Carbon::now()
                            ]);
                        return json_encode(['code' => 1, 'message' => 'Tambah UV Sisa Hasil Berhasil. Produk UV: ' . $product]);
                    } else {
                        return json_encode(['code' => 0, 'message' => 'Tambah UV Sisa Hasil Gagal. Produk UV: ' . $product]);
                    }
                }
            }
        } else {
            return redirect()->back()->with('danger', 'Akses tidak diijinkan!');
        }
    }

    public function store_sorting_cutting_sh(Request $request, $idp, $idl)
    {
        if ($request->ajax()) {
            $product = $request['product'];
            $weight = $request['weight'];
            $getDataUVSortingCutting = DB::table('ultraviolets')
                //->where('ultraviolets.status', 0)
                //->where('ultraviolets.status_wip', 0)
                ->where('ultraviolets.status_sorting', 0)
                ->where('ultraviolets.status_final', 1)
                //->where('ultraviolets.id_production',$idp)
                ->where('ultraviolets.id_label', $idl)
                ->where('ultraviolets.produk_bahan_baku', $product)
                ->whereNotIn('ultraviolets.status_ultraviolet', [93, 94, 96, 97, 98, 99])
                // ->whereNot('ultraviolets.berat_bruto_ultraviolet',0)
                // ->whereNot('ultraviolets.berat_keranjang_ultraviolet',0)
                // ->whereNot('ultraviolets.berat_netto_ultraviolet',0)
                // ->whereNot('ultraviolets.susut_ultraviolet',null)
                //->whereNot('ultraviolets.ketentuan_karung',null)
                //->whereNot('ultraviolets.hasil_bagi_karung',null)
                //->whereNot('ultraviolets.sisa_hasil_berat',null)
                ->whereNot('ultraviolets.sisa_hasil_berat_sh', null)
                ->select('ultraviolets.*')
                ->first();
            $getSumDataSHRejectBeforeFromUV = DB::table('ultraviolets')
                ->select('ultraviolets.*')
                //->where('ultraviolets.status', 0)
                //->where('ultraviolets.status_wip', 0)
                ->where('ultraviolets.status_sorting', 0)
                ->where('ultraviolets.status_final', 1)
                //->where('ultraviolets.id_production',$idp)
                ->where('ultraviolets.id_label', $idl)
                ->where('ultraviolets.produk_bahan_baku', $product)
                ->whereNotIn('ultraviolets.status_ultraviolet', [93, 94, 96, 97, 98, 99])
                // ->whereNot('ultraviolets.berat_bruto_ultraviolet',0)
                // ->whereNot('ultraviolets.berat_keranjang_ultraviolet',0)
                // ->whereNot('ultraviolets.berat_netto_ultraviolet',0)
                // ->whereNot('ultraviolets.susut_ultraviolet',null)
                //->whereNot('ultraviolets.ketentuan_karung',null)
                //->whereNot('ultraviolets.hasil_bagi_karung',null)
                //->whereNot('ultraviolets.sisa_hasil_berat',null)
                ->whereNot('ultraviolets.sisa_hasil_berat_sh', null)
                ->pluck('ultraviolets.sisa_hasil_berat_sh')
                ->sum();
            //$newDate = Carbon::now()->format('dmy');
            $pluckShareLine = 'SH';
            $setCodeIO = 'i';
            $pluckShift = '1';
            $replaceLabel = str_replace(['/'], '.', $getDataUVSortingCutting->label_ultraviolet);
            $explodedLabel = explode('.', $replaceLabel);
            $labelUltravioletSH = $explodedLabel[0] . '.' . $explodedLabel[1] . '.' . $explodedLabel[2] . '.' . $explodedLabel[3] . '/' /* . $newDate . '/' */ . $pluckShareLine . $setCodeIO . '.' . $pluckShift;
            $labelUltravioletBarcodeSH = $explodedLabel[0] . $explodedLabel[1] . $explodedLabel[2] . $explodedLabel[3] /* . $newDate */ . $pluckShareLine . $setCodeIO . $pluckShift;
            $labelWIPBarcodeSH = $explodedLabel[0] . $explodedLabel[1] . $explodedLabel[2] . $explodedLabel[3];
            $checkDataSHReject = DB::table('ultraviolets')
                ->select('ultraviolets.*')
                //->where('ultraviolets.status', 0)
                //->where('ultraviolets.status_wip', 0)
                ->where('ultraviolets.status_sorting', 0)
                ->where('ultraviolets.status_final', 1)
                //->where('ultraviolets.id_production',$idp)
                ->where('ultraviolets.id_label', $idl)
                ->whereIn('ultraviolets.status_ultraviolet', [93])
                ->where('ultraviolets.produk_bahan_baku', $product)
                ->first();
            $getNumberSH = DB::table('ultraviolets')
                //->where('ultraviolets.status', 0)
                //->where('ultraviolets.status_wip', 0)
                ->where('ultraviolets.status_sorting', 0)
                ->where('ultraviolets.status_final', 1)
                //->where('ultraviolets.id_production',$idp)
                ->where('ultraviolets.id_label', $idl)
                ->whereIn('ultraviolets.status_ultraviolet', [93])
                ->pluck('ultraviolets.no_bagian')
                ->first();
            if($getSumDataSHRejectBeforeFromUV == $weight) {
                $getSumDataSHRejectBefore = $getSumDataSHRejectBeforeFromUV;
            } else {
                $getSumDataSHRejectBefore = $weight;
            }
            if (!$checkDataSHReject) {
                //$deviationSack = ~~($getSumDataSHRejectBefore / $sack);
                //$finalSumDeviationSack = number_format($getSumDataSHRejectBefore - ($sack * $deviationSack),2);
                $addDataSHReject = DB::table('ultraviolets')
                    ->insert([
                        'id_production' => $idp,
                        'id_label' => $idl,
                        'no_bagian' => $getNumberSH + 1,
                        'produk_bahan_baku' => $product,
                        'berat_bruto_ultraviolet' => 0,
                        'berat_keranjang_ultraviolet' => 0,
                        'berat_netto_ultraviolet' => 0,
                        'susut_ultraviolet' => 0,
                        'status_sorting' => 0,
                        'status_final' => 1,
                        'total_berat' => $getSumDataSHRejectBefore,
                        /* 'ketentuan_karung'=>$sack,
                        'hasil_bagi_karung'=>$deviationSack, */
                        'sisa_hasil_berat' => $getSumDataSHRejectBefore,
                        'sisa_hasil_berat_sh' => $getSumDataSHRejectBefore,
                        'status_ultraviolet' => 93,
                        'label_ultraviolet' => $labelUltravioletSH,
                        'label_ultraviolet_barcode' => $labelUltravioletBarcodeSH,
                        'label_wip' => $labelWIPBarcodeSH,
                        'status' => 0,
                        'status_wip' => 0,
                        'created_by' => Auth::user()->id,
                        'created_at' => Carbon::now(),
                        'updated_by' => Auth::user()->id,
                        'updated_at' => Carbon::now()
                    ]);
                if ($addDataSHReject) {
                    $updateRemainingSHForUV = DB::table('ultraviolets')
                        //->where('ultraviolets.status', 0)
                        //->where('ultraviolets.status_wip', 0)
                        ->where('ultraviolets.produk_bahan_baku', $product)
                        ->where('ultraviolets.status_sorting', 0)
                        ->where('ultraviolets.status_final', 1)
                        //->where('ultraviolets.id_production',$idp)
                        ->where('ultraviolets.id_label', $idl)
                        ->whereNotIn('ultraviolets.status_ultraviolet', [93, 94, 96, 97, 98, 99])
                        // ->whereNot('ultraviolets.berat_bruto_ultraviolet',0)
                        // ->whereNot('ultraviolets.berat_keranjang_ultraviolet',0)
                        // ->whereNot('ultraviolets.berat_netto_ultraviolet',0)
                        // ->whereNot('ultraviolets.susut_ultraviolet',null)
                        // ->whereNot('ultraviolets.total_berat',null)
                        // ->whereNot('ultraviolets.ketentuan_karung',null)
                        // ->whereNot('ultraviolets.hasil_bagi_karung',null)
                        //->whereNot('ultraviolets.sisa_hasil_berat',null)
                        ->whereNot('ultraviolets.sisa_hasil_berat_sh', null)
                        ->update(array(
                            'sisa_hasil_berat_sh' => null,
                            'updated_by' => Auth::user()->id,
                            'updated_at' => Carbon::now()
                        ));
                    $historySHUV = DB::table('histories')
                        ->insert([
                            'name_history' => 'Add Remaining of UV',
                            'content_history' => 'Tambah Sisa Hasil ' . $product . ' dari UV.',
                            'alert_history' => 'success',
                            'action_history' => 'plus',
                            'status' => 1,
                            'created_by' => Auth::user()->id,
                            'created_at' => Carbon::now(),
                            'updated_by' => Auth::user()->id,
                            'updated_at' => Carbon::now()
                        ]);
                    return json_encode(['code' => 1, 'message' => 'Tambah UV Sisa Hasil Berhasil. Produk UV: ' . $product]);
                } else {
                    return json_encode(['code' => 0, 'message' => 'Tambah UV Sisa Hasil Gagal. Produk UV: ' . $product]);
                }
            } else {
                $getDataSHReject = DB::table('ultraviolets')
                    //->where('ultraviolets.status', 0)
                    //->where('ultraviolets.status_wip', 0)
                    ->where('ultraviolets.produk_bahan_baku', $product)
                    ->where('ultraviolets.status_sorting', 0)
                    ->where('ultraviolets.status_final', 1)
                    //->where('ultraviolets.id_production',$idp)
                    ->where('ultraviolets.id_label', $idl)
                    ->whereIn('ultraviolets.status_ultraviolet', [93])
                    ->whereNotIn('ultraviolets.status_ultraviolet', [94])
                    ->select('ultraviolets.no_bagian',/* 'ultraviolets.ketentuan_karung', */ 'ultraviolets.sisa_hasil_berat_sh', 'ultraviolets.label_ultraviolet', 'ultraviolets.label_ultraviolet_barcode', 'ultraviolets.label_wip')
                    ->first();
                /* $pluckProductName = abbreviate($product);
                $setProductCode = Str::upper($pluckProductName);
                $setCodeReject = 'Z';
                $pluckLabel = DB::table('labels')
                    ->where('labels.id',$idl)
                    ->pluck('labels.label')
                    ->first(); */
                /* $pluckDate = DB::table('share_lines')
                    //->where('share_lines.id',$id)
                    ->where('share_lines.id_production',$idp)
                    ->where('share_lines.id_label',$idl)
                    ->pluck('share_lines.created_at')
                    ->first(); */
                //$newDate = Carbon::/* parse($pluckDate) */now()->format('dmy');
                /* $pluckShareLine = 'SH';
                $setCodeIO = 'i';
                $pluckShift = DB::table('share_lines')
                    //->where('share_lines.id',$id)
                    ->where('share_lines.id_production',$idp)
                    ->where('share_lines.id_label',$idl)
                    ->pluck('share_lines.shift')
                    ->first(); */
                // $replaceLabel = str_replace(['/'], '.', $getDataSHReject->label_ultraviolet);
                // $explodedLabel = explode('.', $replaceLabel);
                // $labelUltravioletSHNew = $explodedLabel[0] . '.' . $explodedLabel[1] . '.' . $explodedLabel[2] . '.' . $explodedLabel[3] . '/' /* . $newDate . '/' */ . $explodedLabel[4] . $explodedLabel[5] . '.' . $explodedLabel[6];
                // $labelUltravioletBarcodeSHNew = $explodedLabel[0] . $explodedLabel[1] . $explodedLabel[2] . $explodedLabel[3] /* . $newDate */ . $explodedLabel[4] . $explodedLabel[5] . $explodedLabel[6];
                $sumDataSHForNew = $getSumDataSHRejectBefore/*  + $getDataSHReject->sisa_hasil_berat_sh */;
                //$deviationSackForNew = ~~($sumDataSHForNew / $getDataSHReject->ketentuan_karung);
                //$finalSumDeviationSackForNew = number_format($sumDataSHForNew - ($getDataSHReject->ketentuan_karung * $deviationSackForNew),2);
                if ($getDataSHReject) {
                    $addNewDataSHReject = DB::table('ultraviolets')
                        ->insertGetId([
                            'id_production' => $idp,
                            'id_label' => $idl,
                            'no_bagian' => $getDataSHReject->no_bagian,
                            'produk_bahan_baku' => $product,
                            'berat_bruto_ultraviolet' => 0,
                            'berat_keranjang_ultraviolet' => 0,
                            'berat_netto_ultraviolet' => 0,
                            'susut_ultraviolet' => 0,
                            'status_sorting' => 0,
                            'status_final' => 1,
                            'total_berat' => $sumDataSHForNew,
                            /* 'ketentuan_karung'=>$getDataSHReject->ketentuan_karung,
                            'hasil_bagi_karung'=>$deviationSackForNew, */
                            'sisa_hasil_berat' => $sumDataSHForNew,
                            'sisa_hasil_berat_sh' => $sumDataSHForNew,
                            'status_ultraviolet' => 93,
                            'label_ultraviolet' => $getDataSHReject->label_ultraviolet,
                            'label_ultraviolet_barcode' => $getDataSHReject->label_ultraviolet_barcode,
                            'label_wip' => $getDataSHReject->label_wip,
                            'status' => 0,
                            'status_wip' => 0,
                            'created_by' => Auth::user()->id,
                            'created_at' => Carbon::now(),
                            'updated_by' => Auth::user()->id,
                            'updated_at' => Carbon::now()
                        ]);
                    if ($addNewDataSHReject) {
                        $updateRemainingSHForUV = DB::table('ultraviolets')
                            //->where('ultraviolets.status', 0)
                            //->where('ultraviolets.status_wip', 0)
                            ->where('ultraviolets.produk_bahan_baku', $product)
                            ->where('ultraviolets.status_sorting', 0)
                            ->where('ultraviolets.status_final', 1)
                            //->where('ultraviolets.id_production',$idp)
                            ->where('ultraviolets.id_label', $idl)
                            ->whereNotIn('ultraviolets.status_ultraviolet', [93, 94, 96, 97, 98, 99])
                            // ->whereNot('ultraviolets.berat_bruto_ultraviolet',0)
                            // ->whereNot('ultraviolets.berat_keranjang_ultraviolet',0)
                            // ->whereNot('ultraviolets.berat_netto_ultraviolet',0)
                            // ->whereNot('ultraviolets.susut_ultraviolet',null)
                            // ->whereNot('ultraviolets.total_berat',null)
                            // ->whereNot('ultraviolets.ketentuan_karung',null)
                            // ->whereNot('ultraviolets.hasil_bagi_karung',null)
                            //->whereNot('ultraviolets.sisa_hasil_berat',null)
                            ->whereNot('ultraviolets.sisa_hasil_berat_sh', null)
                            ->update(array(
                                'sisa_hasil_berat_sh' => null,
                                'updated_by' => Auth::user()->id,
                                'updated_at' => Carbon::now()
                            ));
                        $updateAndDisabledOldDataSHReject = DB::table('ultraviolets')
                            //->where('ultraviolets.status', 0)
                            //->where('ultraviolets.status_wip', 0)
                            ->where('ultraviolets.produk_bahan_baku', $product)
                            ->where('ultraviolets.status_sorting', 0)
                            ->where('ultraviolets.status_final', 1)
                            //->where('ultraviolets.id_production',$idp)
                            ->where('ultraviolets.id_label', $idl)
                            ->whereIn('ultraviolets.status_ultraviolet', [93])
                            ->whereNotIn('ultraviolets.status_ultraviolet', [94])
                            ->whereNot('ultraviolets.id', $addNewDataSHReject)
                            ->update(array(
                                'sisa_hasil_berat_sh' => null,
                                'status_ultraviolet' => 94,
                                'updated_by' => Auth::user()->id,
                                'updated_at' => Carbon::now()
                            ));
                        $historySHUV = DB::table('histories')
                            ->insert([
                                'name_history' => 'Add Remaining of UV',
                                'content_history' => 'Tambah Sisa Hasil ' . $product . ' dari UV.',
                                'alert_history' => 'success',
                                'action_history' => 'plus',
                                'status' => 1,
                                'created_by' => Auth::user()->id,
                                'created_at' => Carbon::now(),
                                'updated_by' => Auth::user()->id,
                                'updated_at' => Carbon::now()
                            ]);
                        return json_encode(['code' => 1, 'message' => 'Tambah UV Sisa Hasil Berhasil. Produk UV: ' . $product]);
                    } else {
                        return json_encode(['code' => 0, 'message' => 'Tambah UV Sisa Hasil Gagal. Produk UV: ' . $product]);
                    }
                }
            }
        } else {
            return redirect()->back()->with('danger', 'Akses tidak diijinkan!');
        }
    }

    public function reset_sh(Request $request, $idp, $idl)
    {
        if ($request->ajax()) {
            $id = $request['id'];
            $getDataSH = DB::table('ultraviolets')
                ->select('ultraviolets.*')
                ->where('ultraviolets.id', $id)
                ->get();
            foreach ($getDataSH as $key => $getDataSH) {
                $getDataUVForUpdate = DB::table('ultraviolets')
                    ->where('produk_bahan_baku', $getDataSH->produk_bahan_baku)
                    ->where('status_sorting', $getDataSH->status_sorting)
                    ->where('status_final', $getDataSH->status_final)
                    //->where('status_wip', $getDataSH->status_wip)
                    //->where('status', $getDataSH->status)
                    ->select('ultraviolets.*')
                    ->get();
                foreach ($getDataUVForUpdate as $key => $getDataUVForUpdate) {
                    $updateUV = DB::table('ultraviolets')
                        ->where('id', $getDataUVForUpdate->id)
                        ->update(array(
                            'sisa_hasil_berat_sh' => $getDataUVForUpdate->sisa_hasil_berat
                        ));
                }
                /* $deleteOldDataSH = DB::table('ultraviolets')
                    ->where('ultraviolets.produk_bahan_baku', $getDataSH->produk_bahan_baku)
                    ->where('ultraviolets.status_ultraviolet', 94)
                    ->delete(); */
                $deleteOldDataSH = DB::table('ultraviolets')
                    ->where('ultraviolets.produk_bahan_baku', $getDataSH->produk_bahan_baku)
                    ->where('ultraviolets.status_ultraviolet', 93)
                    ->whereNot('ultraviolets.id', $id)
                    ->delete();
            }
            $deleteDataSH = DB::table('ultraviolets')
                ->where('ultraviolets.id', $id)
                ->delete();
            if ($deleteDataSH) {
                $historySHUV = DB::table('histories')
                    ->insert([
                        'name_history' => 'Delete Remaining of UV',
                        'content_history' => 'Reset Sisa Hasil dari UV.',
                        'alert_history' => 'danger',
                        'action_history' => 'trash',
                        'status' => 1,
                        'created_by' => Auth::user()->id,
                        'created_at' => Carbon::now(),
                        'updated_by' => Auth::user()->id,
                        'updated_at' => Carbon::now()
                    ]);
                return json_encode(['code' => 1, 'message' => 'Hapus UV Sisa Hasil Berhasil.']);
            } else {
                return json_encode(['code' => 0, 'message' => 'Hapus UV Sisa Hasil Gagal.']);
            }
        } else {
            return redirect()->back()->with('danger', 'Akses tidak diijinkan!');
        }
    }

    public function print_sh(Request $request, $idp, $idl, $id)
    {
        $pluckLabel = DB::table('labels')->where('labels.id', $idl)->pluck('labels.label')->first();
        $arrayData = $id;
        $printAllSHLabel = DB::table('ultraviolets')
            ->join('labels', 'labels.id', 'ultraviolets.id_label')
            ->join('raw_materials', 'raw_materials.id', 'labels.id_bahan_baku')
            ->select('ultraviolets.*', 'raw_materials.nama_bahan_baku')
            ->whereIn('ultraviolets.id', [$arrayData])
            ->orWhere('ultraviolets.produk_bahan_baku', $arrayData)
            ->where('ultraviolets.id_label', $idl)
            //->where('ultraviolets.id_production',$idp)
            //->where('ultraviolets.status_sorting', 1)
            ->whereIn('ultraviolets.status_ultraviolet', [93])
            ->whereNotIn('ultraviolets.status_ultraviolet', [0, 94, 95, 96, 97, 98, 99])
            ->first();
        if ($printAllSHLabel->status_sorting == 1) {
            $updateHistoryPrint[] = [
                'name_history' => 'Print Remaining UV Ultraviolet Finish',
                'content_history' => 'Print Sisa Hasil Ultraviolet Finish - By Product ' . $printAllSHLabel->produk_bahan_baku . ', Label ' . $printAllSHLabel->label_ultraviolet . ', ' . $printAllSHLabel->hasil_bagi_karung . ' Karung.',
                'alert_history' => 'info',
                'action_history' => 'printer-fill',
                'status' => 1,
                'created_by' => Auth::user()->id,
                'created_at' => Carbon::now(),
                'updated_by' => Auth::user()->id,
                'updated_at' => Carbon::now()
            ];
            $getDataSHFinish = DB::table('ultraviolets')
                //->where('ultraviolets.status', 0)
                //->where('ultraviolets.status_wip', 0)
                ->where('ultraviolets.no_bagian', $printAllSHLabel->no_bagian - 1)
                ->where('ultraviolets.produk_bahan_baku', $printAllSHLabel->produk_bahan_baku)
                ->where('ultraviolets.status_sorting', 1)
                ->where('ultraviolets.status_final', 1)
                //->where('ultraviolets.id_production',$idp)
                ->where('ultraviolets.id_label', $idl)
                ->whereIn('ultraviolets.status_ultraviolet', [93])
                ->whereNotIn('ultraviolets.status_ultraviolet', [94])
                ->pluck('ultraviolets.hasil_bagi_karung')
                ->first();
            if ($getDataSHFinish) {
                    if($printAllSHLabel->no_bagian == 2) {
                        $dataSHFinishBefore = $getDataSHFinish;
                    } else if($printAllSHLabel->no_bagian > 2) {
                        $dataSHFinishBefore = $getDataSHFinish + $printAllSHLabel->hasil_bagi_karung + 1;
                    }
                } else {
                    $dataSHFinishBefore = 0;
                }
            for ($value = 0; $value < $printAllSHLabel->hasil_bagi_karung; $value++) {
                $explodedLabelNew = DB::table('ultraviolets')
                    ->where('ultraviolets.id', $arrayData)
                    ->orWhere('ultraviolets.produk_bahan_baku', $arrayData)
                    //->where('ultraviolets.id_production',$idp)
                    ->where('ultraviolets.id_label', $idl)
                    ->where('ultraviolets.status_sorting', 1)
                    ->whereIn('ultraviolets.status_ultraviolet', [93])
                    ->whereNotIn('ultraviolets.status_ultraviolet', [0, 94, 95, 96, 97, 98, 99])
                    ->pluck('ultraviolets.label_ultraviolet')
                    ->first();
                $explodedLabelBarcodeNew = DB::table('ultraviolets')
                    ->where('ultraviolets.id', $arrayData)
                    ->orWhere('ultraviolets.produk_bahan_baku', $arrayData)
                    //->where('ultraviolets.id_production',$idp)
                    ->where('ultraviolets.id_label', $idl)
                    ->where('ultraviolets.status_sorting', 1)
                    ->whereIn('ultraviolets.status_ultraviolet', [93])
                    ->whereNotIn('ultraviolets.status_ultraviolet', [0, 94, 95, 96, 97, 98, 99])
                    ->pluck('ultraviolets.label_ultraviolet_barcode')
                    ->first();
                $explodedProductNew = DB::table('ultraviolets')
                    ->where('ultraviolets.id', $arrayData)
                    ->orWhere('ultraviolets.produk_bahan_baku', $arrayData)
                    //->where('ultraviolets.id_production',$idp)
                    ->where('ultraviolets.id_label', $idl)
                    ->where('ultraviolets.status_sorting', 1)
                    ->whereIn('ultraviolets.status_ultraviolet', [93])
                    ->whereNotIn('ultraviolets.status_ultraviolet', [0, 94, 95, 96, 97, 98, 99])
                    ->pluck('ultraviolets.produk_bahan_baku')
                    ->first();
                $explodedWeightNew = DB::table('ultraviolets')
                    ->where('ultraviolets.id', $arrayData)
                    ->orWhere('ultraviolets.produk_bahan_baku', $arrayData)
                    //->where('ultraviolets.id_production',$idp)
                    ->where('ultraviolets.id_label', $idl)
                    ->where('ultraviolets.status_sorting', 1)
                    ->whereIn('ultraviolets.status_ultraviolet', [93])
                    ->whereNotIn('ultraviolets.status_ultraviolet', [0, 94, 95, 96, 97, 98, 99])
                    ->pluck('ultraviolets.ketentuan_karung')
                    ->first();
                if ($dataSHFinishBefore != 0) {
                    $dataReturnLabel[] = [
                        'produk_bahan_baku' => $explodedProductNew,
                        'ketentuan_karung' => $explodedWeightNew,
                        'label_ultraviolet' => $explodedLabelNew . '/' . $value + 1 + $dataSHFinishBefore,
                        'label_ultraviolet_barcode' => $explodedLabelBarcodeNew . $value + 1 + $dataSHFinishBefore
                    ];
                } else {
                    $dataReturnLabel[] = [
                        'produk_bahan_baku' => $explodedProductNew,
                        'ketentuan_karung' => $explodedWeightNew,
                        'label_ultraviolet' => $explodedLabelNew . '/' . $value + 1,
                        'label_ultraviolet_barcode' => $explodedLabelBarcodeNew . $value + 1
                    ];
                }
            }
        } else {
            $updateHistoryPrint[] = [
                'name_history' => 'Print Remaining UV Reject Ultraviolet',
                'content_history' => 'Print Sisa Hasil Ultraviolet Reject - By Product ' . $printAllSHLabel->produk_bahan_baku . ', Label ' . $printAllSHLabel->label_ultraviolet . ', 1 Karung.',
                'alert_history' => 'info',
                'action_history' => 'printer-fill',
                'status' => 1,
                'created_by' => Auth::user()->id,
                'created_at' => Carbon::now(),
                'updated_by' => Auth::user()->id,
                'updated_at' => Carbon::now()
            ];
            $printAllSHRejectLabel = DB::table('ultraviolets')
                ->join('labels', 'labels.id', 'ultraviolets.id_label')
                ->join('raw_materials', 'raw_materials.id', 'labels.id_bahan_baku')
                ->select('ultraviolets.*', 'raw_materials.nama_bahan_baku')
                ->whereIn('ultraviolets.id', [$arrayData])
                ->orWhere('ultraviolets.produk_bahan_baku', $arrayData)
                //->where('ultraviolets.id_production',$idp)
                ->where('ultraviolets.id_label', $idl)
                ->where('ultraviolets.status_sorting', 0)
                ->whereIn('ultraviolets.status_ultraviolet', [93])
                ->whereNotIn('ultraviolets.status_ultraviolet', [0, 94, 95, 96, 97, 98, 99])
                ->get();
            foreach ($printAllSHRejectLabel as $key => $printAllSHRejectLabel) {
                $dataReturnLabel[] = [
                    'produk_bahan_baku' => $printAllSHRejectLabel->produk_bahan_baku,
                    'ketentuan_karung' => 0,
                    'label_ultraviolet' => $printAllSHRejectLabel->label_ultraviolet,
                    'label_ultraviolet_barcode' => $printAllSHRejectLabel->label_ultraviolet_barcode
                ];
            }
        }
        DB::table('histories')->insert($updateHistoryPrint);
        return view(
            'produksi/share-line/print-semua-sh-ultraviolet',
            compact('printAllSHLabel')
        )->with('dataReturnLabel', json_encode($dataReturnLabel, true));
    }
}
