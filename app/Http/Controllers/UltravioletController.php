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

class UltravioletController extends Controller
{
    public function index(Request $request, $id, $idp, $idl)
    {
        $initialsName = Auth::user()->name;
        $name_array = explode(' ', trim($initialsName));
        $firstName = $name_array[0];
        $lastName = $name_array[count($name_array) - 1];
        $countTotalUltraviolet = DB::table('ultraviolets')
                                        ->select('ultraviolets.*')
                                        ->where('ultraviolets.id_share_line',$id)
                                        ->where('ultraviolets.id_production',$idp)
                                        ->where('ultraviolets.id_label',$idl)
                                        ->count();
        $sumTotalFinishUltraviolet = DB::table('ultraviolets')
                                    ->where('ultraviolets.id_share_line',$id)
                                    ->where('ultraviolets.id_production',$idp)
                                    ->where('ultraviolets.id_label',$idl)
                                    ->where('ultraviolets.status_sorting',1)
                                    ->select('ultraviolets.berat_netto_ultraviolet')
                                    ->pluck('ultraviolets.berat_netto_ultraviolet')
                                    ->sum();
        $sumTotalRejectUltraviolet = DB::table('ultraviolets')
                                    ->where('ultraviolets.id_share_line',$id)
                                    ->where('ultraviolets.id_production',$idp)
                                    ->where('ultraviolets.id_label',$idl)
                                    ->where('ultraviolets.status_sorting',0)
                                    ->select('ultraviolets.berat_netto_ultraviolet')
                                    ->pluck('ultraviolets.berat_netto_ultraviolet')
                                    ->sum();
        $sumTotalShrinkUltraviolet = DB::table('ultraviolets')
                                    ->where('ultraviolets.id_share_line',$id)
                                    ->where('ultraviolets.id_production',$idp)
                                    ->where('ultraviolets.id_label',$idl)
                                    ->select('ultraviolets.susut_ultraviolet')
                                    ->pluck('ultraviolets.susut_ultraviolet')
                                    ->sum();
        $dataShareLine = DB::table('share_lines')
                            ->where('share_lines.id',$id)
                            ->first();
        $dataUltraviolet = DB::table('productions')
                                ->join('users as users1','users1.id','productions.created_by')
                                ->join('labels','labels.id','productions.id_label')
                                ->join('suppliers','suppliers.id','labels.id_supplier')
                                ->join('raw_materials','raw_materials.id','labels.id_bahan_baku')
                                ->select(
                                    'productions.*',
                                    'labels.label',
                                    'raw_materials.kode_bahan_baku',
                                    'raw_materials.nama_bahan_baku',
                                    'suppliers.nama_supplier',
                                    'suppliers.kode_supplier',
                                    'users1.name as created_by'
                                )
                                ->where('productions.id',$idp)
                                ->where('productions.id_label',$idl)
                                ->first();
        if (!$dataUltraviolet) {
            return redirect()->route('transfer-produksi')->with('danger','Data Incoming, Transfer, Pre-Cracking, dan Cracking belum terisi. Mohon isi data terlebih dahulu.');
        } else if (!$dataShareLine) {
            return redirect()->route('share-line')->with('danger','Data Share Line belum terisi.');
        } else {
            return view('produksi/share-line/ultraviolet', compact(
                'firstName',
                'lastName',
                'countTotalUltraviolet',
                'sumTotalFinishUltraviolet',
                'sumTotalRejectUltraviolet',
                'sumTotalShrinkUltraviolet',
                'dataShareLine',
                'dataUltraviolet'
            ));
        }
    }

    public function get_count_ultraviolet(Request $request, $id, $idp, $idl)
    {
        if ($request->ajax()) {
            $countTotalSorting = DB::table('ultraviolets')
                ->select('ultraviolets.*')
                ->where('ultraviolets.id_share_line', $id)
                ->where('ultraviolets.id_production', $idp)
                ->where('ultraviolets.id_label', $idl)
                ->count();
            if ($countTotalSorting) {
                return json_encode(['code' => 1, 'count' => $countTotalSorting]);
            } else {
                return json_encode(['code' => 0, 'count' => '0']);
            }
        } else {
            return redirect()->back()->with('danger', 'Akses tidak diijinkan!');
        }
    }

    public function get_finish_ultraviolet(Request $request, $id, $idp, $idl)
    {
        if ($request->ajax()) {
            $sumTotalFinishSorting = DB::table('ultraviolets')
                ->where('ultraviolets.id_share_line', $id)
                ->where('ultraviolets.id_production', $idp)
                ->where('ultraviolets.id_label', $idl)
                ->where('ultraviolets.status_sorting',1)
                ->select('ultraviolets.berat_netto_ultraviolet')
                ->pluck('ultraviolets.berat_netto_ultraviolet')
                ->sum();
            if ($sumTotalFinishSorting) {
                return json_encode(['code' => 1, 'count' => $sumTotalFinishSorting]);
            } else {
                return json_encode(['code' => 0, 'count' => '0']);
            }
        } else {
            return redirect()->back()->with('danger', 'Akses tidak diijinkan!');
        }
    }

    public function get_reject_ultraviolet(Request $request, $id, $idp, $idl)
    {
        if ($request->ajax()) {
            $sumTotalRejectSorting = DB::table('ultraviolets')
                ->select('ultraviolets.*')
                ->where('ultraviolets.id_share_line', $id)
                ->where('ultraviolets.id_production', $idp)
                ->where('ultraviolets.id_label', $idl)
                ->where('ultraviolets.status_sorting',0)
                ->select('ultraviolets.berat_netto_ultraviolet')
                ->pluck('ultraviolets.berat_netto_ultraviolet')
                ->sum();
            if ($sumTotalRejectSorting) {
                return json_encode(['code' => 1, 'count' => $sumTotalRejectSorting]);
            } else {
                return json_encode(['code' => 0, 'count' => '0']);
            }
        } else {
            return redirect()->back()->with('danger', 'Akses tidak diijinkan!');
        }
    }

    public function get_all_finish_ultraviolet(Request $request, $id, $idp, $idl)
    {
        if ($request->ajax()) {
            $dataFinishUltraviolet = DB::table('ultraviolets')
                ->join('users as users1', 'users1.id', 'ultraviolets.created_by')
                ->join('label_details','label_details.no_bagian', 'ultraviolets.no_bagian')
                ->join('productions', 'productions.id', 'ultraviolets.id_production')
                ->join('share_lines', 'share_lines.id', 'ultraviolets.id_share_line')
                ->select(
                    'ultraviolets.id',
                    'ultraviolets.id_share_line',
                    'ultraviolets.id_production',
                    'ultraviolets.id_label',
                    'ultraviolets.no_bagian',
                    'label_details.label_detail',
                    'ultraviolets.berat_netto_sorting',
                    'ultraviolets.berat_keranjang_ultraviolet',
                    'ultraviolets.berat_bruto_ultraviolet',
                    'ultraviolets.berat_netto_ultraviolet',
                    'ultraviolets.susut_ultraviolet',
                    'ultraviolets.status_sorting',
                    'ultraviolets.status',
                    'ultraviolets.created_at',
                    'users1.name as created_by'
                )
                ->where('ultraviolets.status_sorting',1)
                ->where('ultraviolets.id_share_line', $id)
                ->where('ultraviolets.id_production', $idp)
                ->where('ultraviolets.id_label', $idl)
                ->where('label_details.id_label', $idl)
                ->where('share_lines.id', $id);
            return Datatables::of($dataFinishUltraviolet)
                ->addIndexColumn()
                ->addColumn('check', function ($row) {
                    $dataFinishUltraviolet['id'] = $row->id;
                    $dataFinishUltraviolet['no_bagian'] = $row->no_bagian;
                    return view('components.production.ultraviolet.finish.check-button', $dataFinishUltraviolet);
                })
                ->addColumn('no_bagian', function ($row) {
                    $dataFinishUltraviolet['id'] = $row->id;
                    $dataFinishUltraviolet['no_bagian'] = $row->no_bagian;
                    return view('components.production.ultraviolet.finish.no-bagian', $dataFinishUltraviolet);
                })
                ->addColumn('label_detail', function ($row) {
                    $dataFinishUltraviolet['no_bagian'] = $row->no_bagian;
                    $dataFinishUltraviolet['label_detail'] = $row->label_detail;
                    return view('components.production.ultraviolet.finish.label-detail', $dataFinishUltraviolet);
                })
                ->addColumn('berat_netto_sorting', function ($row) {
                    $dataFinishUltraviolet['no_bagian'] = $row->no_bagian;
                    $dataFinishUltraviolet['berat_netto_sorting'] = $row->berat_netto_sorting;
                    return view('components.production.ultraviolet.finish.berat-netto-sortir', $dataFinishUltraviolet);
                })
                ->addColumn('berat_keranjang_ultraviolet', function ($row) {
                    $dataFinishUltraviolet['no_bagian'] = $row->no_bagian;
                    $dataFinishUltraviolet['berat_keranjang_ultraviolet'] = $row->berat_keranjang_ultraviolet;
                    return view('components.production.ultraviolet.finish.berat-keranjang-ultraviolet', $dataFinishUltraviolet);
                })
                ->addColumn('berat_bruto_ultraviolet', function ($row) {
                    $dataFinishUltraviolet['no_bagian'] = $row->no_bagian;
                    $dataFinishUltraviolet['berat_bruto_ultraviolet'] = $row->berat_bruto_ultraviolet;
                    return view('components.production.ultraviolet.finish.berat-bruto-ultraviolet', $dataFinishUltraviolet);
                })
                ->addColumn('berat_netto_ultraviolet', function ($row) {
                    $dataFinishUltraviolet['no_bagian'] = $row->no_bagian;
                    $dataFinishUltraviolet['berat_netto_ultraviolet'] = $row->berat_netto_ultraviolet;
                    return view('components.production.ultraviolet.finish.berat-netto-ultraviolet', $dataFinishUltraviolet);
                })
                ->addColumn('status', function ($row) {
                    $dataFinishUltraviolet['no_bagian'] = $row->no_bagian;
                    $dataFinishUltraviolet['status'] = $row->status;
                    return view('components.production.ultraviolet.finish.status', $dataFinishUltraviolet);
                })
                ->addColumn('save', function ($row) {
                    $dataFinishUltraviolet['no_bagian'] = $row->no_bagian;
                    $dataFinishUltraviolet['status'] = $row->status;
                    $dataFinishUltraviolet['berat_bruto_ultraviolet'] = $row->berat_bruto_ultraviolet;
                    return view('components.production.ultraviolet.finish.button-save', $dataFinishUltraviolet);
                })
                ->addColumn('reset', function ($row) {
                    $dataFinishUltraviolet['status'] = $row->status;
                    $dataFinishUltraviolet['no_bagian'] = $row->no_bagian;
                    return view('components.production.ultraviolet.finish.button-reset', $dataFinishUltraviolet);
                })
                /* ->addColumn('keterangan', function($row){
                        $dataFinishUltraviolet['created_by'] = $row->created_by;
                        $dataFinishUltraviolet['created_at'] = $row->created_at;
                        return view('components.production.ultraviolet.finish.date', $dataFinishUltraviolet);
                    }) */
                /* ->addColumn('action', function($row){
                        $dataFinishUltraviolet['id'] = $row->id;
                        return view('components.production.ultraviolet.finish.button-action', $dataFinishUltraviolet);
                    }) */
                ->rawColumns([
                    'check',
                    'no_bagian',
                    'label_detail',
                    'berat_netto_sorting',
                    'berat_bruto_ultraviolet',
                    'berat_keranjang_ultraviolet',
                    'berat_netto_ultraviolet',
                    'status',
                    'save',
                    'reset'
                    /* ,'keterangan',
                        'action' */
                ])
                ->escapeColumns([])
                ->make();
        } else {
            return redirect()->back()->with('danger', 'Akses tidak diijinkan!');
        }
    }

    public function get_all_reject_ultraviolet(Request $request, $id, $idp, $idl)
    {
        if ($request->ajax()) {
            $dataRejectUltraviolet = DB::table('ultraviolets')
                ->join('users as users1', 'users1.id', 'ultraviolets.created_by')
                ->join('label_details','label_details.no_bagian', 'ultraviolets.no_bagian')
                ->join('productions', 'productions.id', 'ultraviolets.id_production')
                ->join('share_lines', 'share_lines.id', 'ultraviolets.id_share_line')
                ->select(
                    'ultraviolets.id',
                    'ultraviolets.id_share_line',
                    'ultraviolets.id_production',
                    'ultraviolets.id_label',
                    'ultraviolets.no_bagian',
                    'label_details.label_detail',
                    'ultraviolets.berat_netto_sorting',
                    'ultraviolets.berat_keranjang_ultraviolet',
                    'ultraviolets.berat_bruto_ultraviolet',
                    'ultraviolets.berat_netto_ultraviolet',
                    'ultraviolets.susut_ultraviolet',
                    'ultraviolets.status_sorting',
                    'ultraviolets.status',
                    'ultraviolets.created_at',
                    'users1.name as created_by'
                )
                ->where('ultraviolets.status_sorting',0)
                ->where('ultraviolets.id_share_line', $id)
                ->where('ultraviolets.id_production', $idp)
                ->where('ultraviolets.id_label', $idl)
                ->where('label_details.id_label', $idl)
                ->where('share_lines.id', $id);
            return Datatables::of($dataRejectUltraviolet)
                ->addIndexColumn()
                ->addColumn('check', function ($row) {
                    $dataRejectUltraviolet['id'] = $row->id;
                    $dataRejectUltraviolet['no_bagian'] = $row->no_bagian;
                    return view('components.production.ultraviolet.reject.check-button', $dataRejectUltraviolet);
                })
                ->addColumn('no_bagian', function ($row) {
                    $dataRejectUltraviolet['id'] = $row->id;
                    $dataRejectUltraviolet['no_bagian'] = $row->no_bagian;
                    return view('components.production.ultraviolet.reject.no-bagian', $dataRejectUltraviolet);
                })
                ->addColumn('label_detail', function ($row) {
                    $dataRejectUltraviolet['no_bagian'] = $row->no_bagian;
                    $dataRejectUltraviolet['label_detail'] = $row->label_detail;
                    return view('components.production.ultraviolet.reject.label-detail', $dataRejectUltraviolet);
                })
                ->addColumn('berat_netto_sorting', function ($row) {
                    $dataRejectUltraviolet['no_bagian'] = $row->no_bagian;
                    $dataRejectUltraviolet['berat_netto_sorting'] = $row->berat_netto_sorting;
                    return view('components.production.ultraviolet.reject.berat-netto-sortir', $dataRejectUltraviolet);
                })
                ->addColumn('berat_keranjang_ultraviolet', function ($row) {
                    $dataRejectUltraviolet['no_bagian'] = $row->no_bagian;
                    $dataRejectUltraviolet['berat_keranjang_ultraviolet'] = $row->berat_keranjang_ultraviolet;
                    return view('components.production.ultraviolet.reject.berat-keranjang-ultraviolet', $dataRejectUltraviolet);
                })
                ->addColumn('berat_bruto_ultraviolet', function ($row) {
                    $dataRejectUltraviolet['no_bagian'] = $row->no_bagian;
                    $dataRejectUltraviolet['berat_bruto_ultraviolet'] = $row->berat_bruto_ultraviolet;
                    return view('components.production.ultraviolet.reject.berat-bruto-ultraviolet', $dataRejectUltraviolet);
                })
                ->addColumn('berat_netto_ultraviolet', function ($row) {
                    $dataRejectUltraviolet['no_bagian'] = $row->no_bagian;
                    $dataRejectUltraviolet['berat_netto_ultraviolet'] = $row->berat_netto_ultraviolet;
                    return view('components.production.ultraviolet.reject.berat-netto-ultraviolet', $dataRejectUltraviolet);
                })
                ->addColumn('status', function ($row) {
                    $dataRejectUltraviolet['no_bagian'] = $row->no_bagian;
                    $dataRejectUltraviolet['status'] = $row->status;
                    return view('components.production.ultraviolet.reject.status', $dataRejectUltraviolet);
                })
                ->addColumn('save', function ($row) {
                    $dataRejectUltraviolet['no_bagian'] = $row->no_bagian;
                    $dataRejectUltraviolet['status'] = $row->status;
                    $dataRejectUltraviolet['berat_bruto_ultraviolet'] = $row->berat_bruto_ultraviolet;
                    return view('components.production.ultraviolet.reject.button-save', $dataRejectUltraviolet);
                })
                ->addColumn('reset', function ($row) {
                    $dataRejectUltraviolet['status'] = $row->status;
                    $dataRejectUltraviolet['no_bagian'] = $row->no_bagian;
                    return view('components.production.ultraviolet.reject.button-reset', $dataRejectUltraviolet);
                })
                /* ->addColumn('keterangan', function($row){
                        $dataRejectUltraviolet['created_by'] = $row->created_by;
                        $dataRejectUltraviolet['created_at'] = $row->created_at;
                        return view('components.production.ultraviolet.reject.date', $dataRejectUltraviolet);
                    }) */
                /* ->addColumn('action', function($row){
                        $dataRejectUltraviolet['id'] = $row->id;
                        return view('components.production.ultraviolet.reject.button-action', $dataRejectUltraviolet);
                    }) */
                ->rawColumns([
                    'check',
                    'no_bagian',
                    'label_detail',
                    'berat_netto_sorting',
                    'berat_bruto_ultraviolet',
                    'berat_keranjang_ultraviolet',
                    'berat_netto_ultraviolet',
                    'status',
                    'save',
                    'reset'
                    /* ,'keterangan',
                        'action' */
                ])
                ->escapeColumns([])
                ->make();
        } else {
            return redirect()->back()->with('danger', 'Akses tidak diijinkan!');
        }
    }

    public function store(Request $request, $id, $idp, $idl, $sid, $zid)
    {
        if ($request->ajax()) {
            $pluck_label = DB::table('labels')->where('labels.id', $idl)->pluck('labels.label')->first();
            $ultraviolet_data = DB::table('ultraviolets')
                ->where('id', $zid)
                ->where('id_share_line', $id)
                ->where('id_production', $idp)
                ->where('id_label', $idl)
                ->where('no_bagian', $sid)
                ->get();
            if (!$ultraviolet_data) {
                return json_encode(['code' => 0, 'message' => 'Tambah data Ultraviolet gagal']);
            } else {
                $ultraviolet_update = DB::table('ultraviolets')
                    ->where('id', $zid)
                    ->where('id_share_line', $id)
                    ->where('id_production', $idp)
                    ->where('id_label', $idl)
                    ->where('no_bagian', $sid)
                    ->update(array(
                        'berat_netto_sorting' => $request['berat_netto_sorting'],
                        'berat_bruto_ultraviolet' => $request['berat_bruto_ultraviolet'],
                        'berat_keranjang_ultraviolet' => $request['berat_keranjang_ultraviolet'],
                        'berat_netto_ultraviolet' => $request['berat_netto_ultraviolet'],
                        'updated_by' => Auth::user()->id,
                        'updated_at' => Carbon::now()
                    ));
                if($ultraviolet_update) {
                    DB::table('histories')
                        ->insert([
                            'name_history' => 'Update Ultraviolet',
                            'content_history' => 'Update Ultraviolet - ' . $pluck_label . ' - ' . $sid,
                            'alert_history' => 'warning',
                            'action_history' => 'edit',
                            'status' => 1,
                            'created_by' => Auth::user()->id,
                            'created_at' => Carbon::now(),
                            'updated_by' => Auth::user()->id,
                            'updated_at' => Carbon::now()
                        ]);
                    $setCodeFinish = 'Y';
                    $setCodeReject = 'Z';
                    $pluckLabelDetail = DB::table('production_details')
                        ->join('productions', 'productions.id', 'production_details.id_production')
                        ->join('label_details', 'label_details.no_bagian', 'production_details.no_bagian')
                        ->where('production_details.id_production', $idp)
                        ->where('production_details.id_label', $idl)
                        ->where('production_details.no_bagian', $sid)
                        ->pluck('label_details.label_detail')
                        ->first();
                    $pluckDate = DB::table('share_lines')
                        ->where('share_lines.id', $id)
                        ->where('share_lines.id_production', $idp)
                        ->where('share_lines.id_label', $idl)
                        ->pluck('share_lines.created_at')
                        ->first();
                    $newDate = Carbon::parse($pluckDate)->format('dmy');
                    $pluckShareLine = DB::table('share_lines')
                        ->where('share_lines.id', $id)
                        ->where('share_lines.id_production', $idp)
                        ->where('share_lines.id_label', $idl)
                        ->pluck('share_lines.line')
                        ->first();
                    $setCodeIO = 'I';
                    $pluckShift = DB::table('share_lines')
                        ->where('share_lines.id', $id)
                        ->where('share_lines.id_production', $idp)
                        ->where('share_lines.id_label', $idl)
                        ->pluck('share_lines.shift')
                        ->first();
                    $dataSelectedUltraviolet = DB::table('ultraviolets')
                        ->where('id', $zid)
                        ->where('id_share_line', $id)
                        ->where('id_production', $idp)
                        ->where('id_label', $idl)
                        ->where('no_bagian', $sid)
                        ->pluck('status_sorting')
                        ->first();
                    if ($dataSelectedUltraviolet == 1) {
                        $replaceLabelDetail = str_replace(['/'], '.', $pluckLabelDetail);
                        $explodedLabelDetail = explode('.', $replaceLabelDetail);
                        $newLabelUltraviolet = $setCodeFinish.'.'.$explodedLabelDetail[1].'.'.$explodedLabelDetail[2].'.'.$explodedLabelDetail[3].'/'.$newDate.'/'.$pluckShareLine.$setCodeIO.'.'.$pluckShift.'/'.$sid;
                        $newLabelBarcodeUltraviolet = $setCodeFinish.$explodedLabelDetail[1].$explodedLabelDetail[2].$explodedLabelDetail[3].$newDate.$pluckShareLine.$setCodeIO.$pluckShift.$sid;
                        $ultraviolet_update = DB::table('ultraviolets')
                            ->where('id', $zid)
                            ->where('id_share_line', $id)
                            ->where('id_production', $idp)
                            ->where('id_label', $idl)
                            ->where('no_bagian', $sid)
                            ->update(array(
                                'label_ultraviolet' => $newLabelUltraviolet,
                                'label_ultraviolet_barcode' => $newLabelBarcodeUltraviolet,
                                'updated_by' => Auth::user()->id,
                                'updated_at' => Carbon::now()
                            ));
                        DB::table('histories')
                            ->insert([
                                'name_history' => 'Update Ultraviolet',
                                'content_history' => 'Update Ultraviolet - ' . $newLabelUltraviolet,
                                'alert_history' => 'warning',
                                'action_history' => 'edit',
                                'status' => 1,
                                'created_by' => Auth::user()->id,
                                'created_at' => Carbon::now(),
                                'updated_by' => Auth::user()->id,
                                'updated_at' => Carbon::now()
                            ]);
                        return json_encode(['code' => 1, 'message' => 'Update Ultraviolet Finish Berhasil: ' . $newLabelUltraviolet]);
                    } else if ($dataSelectedUltraviolet == 0) {
                        $replaceLabelDetail = str_replace(['/'], '.', $pluckLabelDetail);
                        $explodedLabelDetail = explode('.', $replaceLabelDetail);
                        $newLabelUltraviolet = $setCodeReject.'.'.$explodedLabelDetail[1].'.'.$explodedLabelDetail[2].'.'.$explodedLabelDetail[3].'/'.$newDate.'/'.$pluckShareLine.$setCodeIO.'.'.$pluckShift.'/'.$sid;
                        $newLabelBarcodeUltraviolet = $setCodeReject.$explodedLabelDetail[1].$explodedLabelDetail[2].$explodedLabelDetail[3].$newDate.$pluckShareLine.$setCodeIO.$pluckShift.$sid;
                        $ultraviolet_update = DB::table('ultraviolets')
                            ->where('id', $zid)
                            ->where('id_share_line', $id)
                            ->where('id_production', $idp)
                            ->where('id_label', $idl)
                            ->where('no_bagian', $sid)
                            ->update(array(
                                'label_ultraviolet' => $newLabelUltraviolet,
                                'label_ultraviolet_barcode' => $newLabelBarcodeUltraviolet,
                                'updated_by' => Auth::user()->id,
                                'updated_at' => Carbon::now()
                            ));
                        DB::table('histories')
                            ->insert([
                                'name_history' => 'Update Ultraviolet',
                                'content_history' => 'Update Ultraviolet - ' . $newLabelUltraviolet,
                                'alert_history' => 'warning',
                                'action_history' => 'edit',
                                'status' => 1,
                                'created_by' => Auth::user()->id,
                                'created_at' => Carbon::now(),
                                'updated_by' => Auth::user()->id,
                                'updated_at' => Carbon::now()
                            ]);
                        return json_encode(['code' => 1, 'message' => 'Update Ultraviolet Reject Berhasil: ' . $newLabelUltraviolet]);
                    } else {
                        return json_encode(['code' => 0, 'message' => 'Update Ultraviolet Gagal']);
                    }
                } else {
                    return json_encode(['code' => 0, 'message' => 'Update Ultraviolet Gagal']);
                }
            }
        } else {
            return redirect()->back()->with('danger', 'Akses tidak diijinkan!');
        }
    }

    public function print_finish_ultraviolet(Request $request, $id, $idp, $idl, $data)
    {
        $pluck_label = DB::table('labels')->where('labels.id', $idl)->pluck('labels.label')->first();
        $newData = str_replace('-',',',$data);
        $arrayData = explode(',',$newData);
        $printAllFinishLabel = DB::table('ultraviolets')
            ->join('labels', 'labels.id', 'ultraviolets.id_label')
            ->join('raw_materials', 'raw_materials.id', 'labels.id_bahan_baku')
            ->select('ultraviolets.*','raw_materials.nama_bahan_baku')
            ->where('ultraviolets.id_share_line', $id)
            ->where('ultraviolets.id_production', $idp)
            ->where('ultraviolets.id_label', $idl)
            ->where('ultraviolets.status_sorting', 1)
            ->whereIn('ultraviolets.no_bagian', $arrayData)
            ->get();
        DB::table('histories')
            ->insert([
                'name_history'=>'Print Finish Ultraviolet',
                'content_history'=>'Print Finish Ultraviolet - Label '.$pluck_label.', No Karung '.$data,
                'alert_history'=>'info',
                'action_history'=>'printer-fill',
                'status'=>1,
                'created_by'=>Auth::user()->id,
                'created_at'=>Carbon::now(),
                'updated_by'=>Auth::user()->id,
                'updated_at'=>Carbon::now()
            ]);
        return view('produksi/share-line/print-semua-finish-ultraviolet', compact(
                'printAllFinishLabel'
            ));
    }

    public function print_reject_ultraviolet(Request $request, $id, $idp, $idl, $data)
    {
        $pluck_label = DB::table('labels')->where('labels.id', $idl)->pluck('labels.label')->first();
        $newData = str_replace('-',',',$data);
        $arrayData = explode(',',$newData);
        $printAllRejectLabel = DB::table('ultraviolets')
            ->join('labels', 'labels.id', 'ultraviolets.id_label')
            ->join('raw_materials', 'raw_materials.id', 'labels.id_bahan_baku')
            ->select('ultraviolets.*','raw_materials.nama_bahan_baku')
            ->where('ultraviolets.id_share_line', $id)
            ->where('ultraviolets.id_production', $idp)
            ->where('ultraviolets.id_label', $idl)
            ->where('ultraviolets.status_sorting', 0)
            ->whereIn('ultraviolets.no_bagian', $arrayData)
            ->get();
        DB::table('histories')
            ->insert([
                'name_history'=>'Print Reject Ultraviolet',
                'content_history'=>'Print Reject Ultraviolet - Label '.$pluck_label.', No Karung '.$data,
                'alert_history'=>'info',
                'action_history'=>'printer-fill',
                'status'=>1,
                'created_by'=>Auth::user()->id,
                'created_at'=>Carbon::now(),
                'updated_by'=>Auth::user()->id,
                'updated_at'=>Carbon::now()
            ]);
        return view('produksi/share-line/print-semua-reject-ultraviolet', compact(
                'printAllRejectLabel'
            ));
    }

    public function destroy(Request $request, $id, $idp, $idl, $sid, $zid)
    {
        if ($request->ajax()) {
            $pluck_label = DB::table('labels')->where('labels.id', $idl)->pluck('labels.label')->first();
            $pluck_ultraviolet = DB::table('ultraviolets')
                ->where('ultraviolets.id', $zid)
                ->where('ultraviolets.id_production', $idp)
                ->where('ultraviolets.id_label', $idl)
                ->where('ultraviolets.no_bagian', $sid)
                ->pluck('ultraviolets.status_sorting')
                ->first();
            DB::table('sortings')
                ->where('sortings.id_share_line', $id)
                ->where('sortings.id_production', $idp)
                ->where('sortings.id_label', $idl)
                ->where('sortings.no_bagian', $sid)
                ->where('sortings.status_sorting', $pluck_ultraviolet)
                ->update(array(
                    'status' => 0,
                    'updated_by' => Auth::user()->id,
                    'updated_at' => Carbon::now()
                ));
            DB::table('histories')
            ->insert([
                'name_history' => 'Update Sorting',
                'content_history' => 'Update Sortir - ' . $pluck_label . ' - ' . $sid,
                'alert_history' => 'warning',
                'action_history' => 'edit',
                'status' => 1,
                'created_by' => Auth::user()->id,
                'created_at' => Carbon::now(),
                'updated_by' => Auth::user()->id,
                'updated_at' => Carbon::now()
            ]);
            $delete_ultraviolet = DB::table('ultraviolets')
                ->where('ultraviolets.id', $zid)
                ->where('ultraviolets.id_production', $idp)
                ->where('ultraviolets.id_label', $idl)
                ->where('ultraviolets.no_bagian', $sid)
                ->delete();
            if ($delete_ultraviolet) {
                DB::table('histories')
                ->insert([
                    'name_history' => 'Delete Ultraviolet',
                    'content_history' => 'Delete Ultraviolet - ' . $pluck_label . ' - ' . $sid,
                    'alert_history' => 'danger',
                    'action_history' => 'trash',
                    'status' => 1,
                    'created_by' => Auth::user()->id,
                    'created_at' => Carbon::now(),
                    'updated_by' => Auth::user()->id,
                    'updated_at' => Carbon::now()
                ]);
                return json_encode(['code' => 1, 'message' => 'Hapus Ultraviolet berhasil. Label. : ' . $pluck_label . ' - ' . $sid]);
            } else {
                return json_encode(['code' => 0, 'message' => 'Ultraviolet gagal dihapus, mohon coba sekali lagi.']);
            }
        } else {
            return redirect()->back()->with('danger', 'Akses tidak diijinkan!');
        }
    }
}
