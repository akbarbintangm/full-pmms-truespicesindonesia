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
            $dataFinishSorting = DB::table('share_lines')
                ->join('users as users1', 'users1.id', 'share_lines.created_by')
                ->join('productions', 'productions.id', 'share_lines.id_production')
                ->join('sortings', 'sortings.id_share_line', 'share_lines.id')
                ->select(
                    'sortings.produk_bahan_baku as produk_sorting',
                    DB::raw("(SELECT SUM(sortings.berat_netto_sorting) FROM sortings WHERE sortings.produk_bahan_baku = produk_sorting GROUP BY produk_sorting) AS total_sorting_netto"),
                )
                ->where('sortings.status_sorting',1)
                ->where('sortings.id_share_line', $id)
                ->where('sortings.id_production', $idp)
                ->where('sortings.id_label', $idl)
                ->whereNot('sortings.status',1)
                ->groupBy('produk_sorting')
                ->get();
            $dataFinishCutting = DB::table('share_lines')
                ->join('users as users1', 'users1.id', 'share_lines.created_by')
                ->join('productions', 'productions.id', 'share_lines.id_production')
                ->join('cuttings', 'cuttings.id_share_line', 'share_lines.id')
                ->select(
                    'cuttings.produk_bahan_baku as produk_cutting',
                    DB::raw("(SELECT SUM(cuttings.berat_netto_cutting) FROM cuttings WHERE cuttings.produk_bahan_baku = produk_cutting GROUP BY produk_cutting) AS total_cutting_netto"),
                )
                ->where('cuttings.status_sorting',1)
                ->where('cuttings.id_share_line', $id)
                ->where('cuttings.id_production', $idp)
                ->where('cuttings.id_label', $idl)
                ->groupBy('produk_cutting')
                ->get();
            $lastKeyFinish = 0;
            foreach($dataFinishSorting as $key=>$dataFinishSorting) {
                $productLists = $dataFinishSorting->produk_sorting;
                $totalWeights = $dataFinishSorting->total_sorting_netto;
                $statusFinal = '
                    <select name="status_final" class="select-status select-status-'.$key.' form-control" id="select-status-'.$key.'">
                        <option value="0" selected disabled>- Pilih Status -</option>
                        <option value="1">Lolos</option>
                        <option value="0">Tidak Lolos</option>
                    </select>
                ';
                $brutoUV = '
                    <div class="form-group">
                        <input data-id="'.$key.'" data-idx="'.$key.'" id="finish-berat-bruto-ultraviolet-'.$key.'" name="ultraviolet['.$key.'][berat_bruto_ultraviolet]" type="number"
                            class="berat-bruto-ultraviolet input-control input-finish form-control form-control-outlined" placeholder="0" value="0">
                    </div>
                ';
                $cartUV = '
                    <div class="form-group">
                        <input data-id="'.$key.'" data-idx="'.$key.'" id="finish-berat-keranjang-ultraviolet-'.$key.'" name="ultraviolet['.$key.'][berat_keranjang_ultraviolet]" type="number"
                            class="berat-keranjang-ultraviolet input-control input-finish form-control form-control-outlined" placeholder="0" value="0">
                    </div>
                ';
                $nettoUV = '
                    <div class="form-group">
                        <input data-id="'.$key.'" data-idx="'.$key.'" id="finish-berat-netto-ultraviolet-'.$key.'" name="ultraviolet['.$key.'][berat_netto_ultraviolet]" type="number"
                            class="berat-netto-ultraviolet input-control input-finish form-control form-control-outlined" placeholder="0" value="0">
                    </div>
                ';
                $shrinkUV = '
                    <div class="form-group">
                        <input data-id="'.$key.'" data-idx="'.$key.'" id="finish-susut-ultraviolet-'.$key.'" name="ultraviolet['.$key.'][susut_ultraviolet]" type="number"
                            class="susut-ultraviolet input-control input-finish form-control form-control-outlined" placeholder="0" value="0">
                    </div>
                ';
                $statusUV = '
                    <span class="badge badge-circle badge-success text-dark">
                        UV
                    </span>
                ';
                $save = '
                    <a data-id="'.$key.'" data-idx="'.$key.'" id="finish-print-button-'.$key.'" class="text-light printed btn btn-md btn-primary mb-3 text-right btn-block">
                        <em class="icon ni ni-check"></em>
                    </a>
                ';
                $reset = '
                    <a data-id="'.$key.'" data-idx="'.$key.'" id="reset-row-'.$key.'" class="text-light reset-selected-row btn btn-md btn-danger mb-3 text-right btn-block">
                        <em class="icon ni ni-undo"></em>
                    </a>
                ';
                $data[] = [
                    'number'=>$key,
                    'product'=>$productLists,
                    'total_weights'=>$totalWeights.' Kg',
                    'status_final'=>$statusFinal,
                    'berat_bruto_ultraviolet'=>$brutoUV,
                    'berat_keranjang_ultraviolet'=>$cartUV,
                    'berat_netto_ultraviolet'=>$nettoUV,
                    'susut_ultraviolet'=>$shrinkUV,
                    'status'=>$statusUV,
                    'save'=>$save,
                    'reset'=>$reset,
                    'code'=>1
                ];
                $lastKeyFinish = $key;
            }
            foreach($dataFinishCutting as $key=>$dataFinishCutting) {
                $lastKeyCutting = $lastKeyFinish + 1;
                $productLists = $dataFinishCutting->produk_cutting;
                $totalWeights = $dataFinishCutting->total_cutting_netto;
                $statusFinal = '
                    <select name="status_final" class="select-status select-status-'.$lastKeyCutting.' form-control" id="select-status-'.$lastKeyCutting.'">
                        <option value="0" selected disabled>- Pilih Status -</option>
                        <option value="1">Lolos</option>
                        <option value="0">Tidak Lolos</option>
                    </select>
                ';
                $brutoUV = '
                    <div class="form-group">
                        <input data-id="'.$lastKeyCutting.'" data-idx="'.$lastKeyCutting.'" id="finish-berat-bruto-ultraviolet-'.$lastKeyCutting.'" name="ultraviolet['.$lastKeyCutting.'][berat_bruto_ultraviolet]" type="number"
                            class="berat-bruto-ultraviolet input-control input-finish form-control form-control-outlined" placeholder="0" value="0">
                    </div>
                ';
                $cartUV = '
                    <div class="form-group">
                        <input data-id="'.$lastKeyCutting.'" data-idx="'.$lastKeyCutting.'" id="finish-berat-keranjang-ultraviolet-'.$lastKeyCutting.'" name="ultraviolet['.$lastKeyCutting.'][berat_keranjang_ultraviolet]" type="number"
                            class="berat-keranjang-ultraviolet input-control input-finish form-control form-control-outlined" placeholder="0" value="0">
                    </div>
                ';
                $nettoUV = '
                    <div class="form-group">
                        <input data-id="'.$lastKeyCutting.'" data-idx="'.$lastKeyCutting.'" id="finish-berat-netto-ultraviolet-'.$lastKeyCutting.'" name="ultraviolet['.$lastKeyCutting.'][berat_netto_ultraviolet]" type="number"
                            class="berat-netto-ultraviolet input-control input-finish form-control form-control-outlined" placeholder="0" value="0">
                    </div>
                ';
                $shrinkUV = '
                    <div class="form-group">
                        <input data-id="'.$lastKeyCutting.'" data-idx="'.$lastKeyCutting.'" id="finish-susut-ultraviolet-'.$lastKeyCutting.'" name="ultraviolet['.$lastKeyCutting.'][susut_ultraviolet]" type="number"
                            class="susut-ultraviolet input-control input-finish form-control form-control-outlined" placeholder="0" value="0">
                    </div>
                ';
                $statusUV = '
                    <span class="badge badge-circle badge-success text-dark">
                        UV
                    </span>
                ';
                $save = '
                    <a data-id="'.$lastKeyCutting.'" data-idx="'.$lastKeyCutting.'" id="finish-print-button-'.$lastKeyCutting.'" class="text-light printed btn btn-md btn-primary mb-3 text-right btn-block">
                        <em class="icon ni ni-check"></em>
                    </a>
                ';
                $reset = '
                    <a data-id="'.$lastKeyCutting.'" data-idx="'.$lastKeyCutting.'" id="reset-row-'.$lastKeyCutting.'" class="text-light reset-selected-row btn btn-md btn-danger mb-3 text-right btn-block">
                        <em class="icon ni ni-undo"></em>
                    </a>
                ';
                $data[] = [
                    'number'=>$lastKeyCutting,
                    'product'=>$productLists,
                    'total_weights'=>$totalWeights.' Kg',
                    'status_final'=>$statusFinal,
                    'berat_bruto_ultraviolet'=>$brutoUV,
                    'berat_keranjang_ultraviolet'=>$cartUV,
                    'berat_netto_ultraviolet'=>$nettoUV,
                    'susut_ultraviolet'=>$shrinkUV,
                    'status'=>$statusUV,
                    'save'=>$save,
                    'reset'=>$reset,
                    'code'=>1
                ];
            }
            return json_encode($data);
        } else {
            return redirect()->back()->with('danger', 'Akses tidak diijinkan!');
        }
    }

    public function get_all_reject_ultraviolet(Request $request, $id, $idp, $idl)
    {
        if ($request->ajax()) {
            $dataRejectSorting = DB::table('share_lines')
                ->join('users as users1', 'users1.id', 'share_lines.created_by')
                ->join('productions', 'productions.id', 'share_lines.id_production')
                ->join('sortings', 'sortings.id_share_line', 'share_lines.id')
                ->select(
                    'sortings.produk_bahan_baku as produk_sorting',
                    DB::raw("(SELECT SUM(sortings.berat_netto_sorting) FROM sortings WHERE sortings.produk_bahan_baku = produk_sorting GROUP BY produk_sorting) AS total_sorting_netto"),
                )
                ->where('sortings.status_sorting',0)
                ->where('sortings.id_share_line', $id)
                ->where('sortings.id_production', $idp)
                ->where('sortings.id_label', $idl)
                ->whereNot('sortings.status',1)
                ->groupBy('produk_sorting')
                ->get();
            $dataRejectCutting = DB::table('share_lines')
                ->join('users as users1', 'users1.id', 'share_lines.created_by')
                ->join('productions', 'productions.id', 'share_lines.id_production')
                ->join('cuttings', 'cuttings.id_share_line', 'share_lines.id')
                ->select(
                    'cuttings.produk_bahan_baku as produk_cutting',
                    DB::raw("(SELECT SUM(cuttings.berat_netto_cutting) FROM cuttings WHERE cuttings.produk_bahan_baku = produk_cutting GROUP BY produk_cutting) AS total_cutting_netto"),
                )
                ->where('cuttings.status_sorting',0)
                ->where('cuttings.id_share_line', $id)
                ->where('cuttings.id_production', $idp)
                ->where('cuttings.id_label', $idl)
                ->groupBy('produk_cutting')
                ->get();
            $lastKeyReject = 0;
            foreach($dataRejectSorting as $key=>$dataRejectSorting) {
                $checkPrint = '
                    <div class="custom-control custom-control-sm custom-checkbox">
                        <input data-id="'.$key.'" data-idx="'.$key.'" id="reject-check-'.$key.'" name="check[]" type="checkbox"
                            class="reject-check-'.$key.' checker reject-checker custom-control-input form-control">
                        <label class="custom-control-label" for="reject-check-'.$key.'"></label>
                    </div>
                ';
                $productLists = $dataRejectSorting->produk_sorting;
                $totalWeights = $dataRejectSorting->total_sorting_netto;
                $statusUV = '
                    <span class="badge badge-circle badge-success text-dark">
                        UV
                    </span>
                ';
                $data[] = [
                    'check'=>$checkPrint,
                    'number'=>$key,
                    'product'=>$productLists,
                    'total_weights'=>$totalWeights.' Kg',
                    'status'=>$statusUV,
                    'code'=>1
                ];
                $lastKeyReject = $key;
            }
            foreach($dataRejectCutting as $key=>$dataRejectCutting) {
                $lastKeyCutting = $lastKeyReject + 1;
                $checkPrint = '
                    <div class="custom-control custom-control-sm custom-checkbox">
                        <input data-id="'.$lastKeyCutting.'" data-idx="'.$lastKeyCutting.'" id="reject-check-'.$lastKeyCutting.'" name="check[]" type="checkbox"
                            class="reject-check-'.$lastKeyCutting.' checker reject-checker custom-control-input form-control">
                        <label class="custom-control-label" for="reject-check-'.$lastKeyCutting.'"></label>
                    </div>
                ';
                $productLists = $dataRejectCutting->produk_cutting;
                $totalWeights = $dataRejectCutting->total_cutting_netto;
                $statusUV = '
                    <span class="badge badge-circle badge-success text-dark">
                        UV
                    </span>
                ';
                $data[] = [
                    'check'=>$checkPrint,
                    'number'=>$lastKeyCutting,
                    'product'=>$productLists,
                    'total_weights'=>$totalWeights.' Kg',
                    'status'=>$statusUV,
                    'code'=>1
                ];
            }
            return json_encode($data);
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
