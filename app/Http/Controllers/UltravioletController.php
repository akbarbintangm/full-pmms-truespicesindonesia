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
                            ->join('users as leader','leader.id','share_lines.id_leader')
                            ->join('users as supervisor','supervisor.id','share_lines.id_supervisor')
                            ->select('share_lines.*','leader.name as leader','supervisor.name as supervisor')
                            ->where('share_lines.id',$id)
                            ->first();
        $pluckDataUserShareLine = DB::table('share_lines')
                            ->where('share_lines.id',$id)
                            ->pluck('share_lines.id_user_line')
                            ->first();
        $explodedUserLine = explode(',',$pluckDataUserShareLine);
        $usersForLine = DB::table('users')
                            ->select('users.name')
                            ->whereIn('users.id',$explodedUserLine)
                            ->get();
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
        $checkDataSorting = DB::table('sortings')
                                ->select('sortings.*')
                                ->where('sortings.id_share_line',$id)
                                ->where('sortings.id_production',$idp)
                                ->where('sortings.id_label',$idl)
                                ->first();
        if (!$checkDataSorting) {
            return redirect()->route('sortir', ['id' => $id, 'idp' => $idp, 'idl' => $idl])->with('danger','Data Sortir belum terisi. Mohon isi data terlebih dahulu.');
        } else {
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
                    'usersForLine',
                    'dataUltraviolet'
                ));
            }
        }
    }

    public function get_count_ultraviolet(Request $request, $id, $idp, $idl)
    {
        if ($request->ajax()) {
            $countTotalUltraviolet = DB::table('ultraviolets')
                ->select('ultraviolets.*')
                ->where('ultraviolets.id_share_line', $id)
                ->where('ultraviolets.id_production', $idp)
                ->where('ultraviolets.id_label', $idl)
                ->count();
            if ($countTotalUltraviolet) {
                return json_encode(['code' => 1, 'count' => $countTotalUltraviolet]);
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
            $sumTotalFinishUltraviolet = DB::table('ultraviolets')
                ->where('ultraviolets.id_share_line', $id)
                ->where('ultraviolets.id_production', $idp)
                ->where('ultraviolets.id_label', $idl)
                ->where('ultraviolets.status_sorting',1)
                ->select('ultraviolets.berat_netto_ultraviolet')
                ->pluck('ultraviolets.berat_netto_ultraviolet')
                ->sum();
            if ($sumTotalFinishUltraviolet) {
                return json_encode(['code' => 1, 'count' => $sumTotalFinishUltraviolet]);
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
            $sumTotalRejectUltraviolet = DB::table('ultraviolets')
                ->select('ultraviolets.*')
                ->where('ultraviolets.id_share_line', $id)
                ->where('ultraviolets.id_production', $idp)
                ->where('ultraviolets.id_label', $idl)
                ->where('ultraviolets.status_sorting',0)
                ->select('ultraviolets.berat_netto_ultraviolet')
                ->pluck('ultraviolets.berat_netto_ultraviolet')
                ->sum();
            if ($sumTotalRejectUltraviolet) {
                return json_encode(['code' => 1, 'count' => $sumTotalRejectUltraviolet]);
            } else {
                return json_encode(['code' => 0, 'count' => '0']);
            }
        } else {
            return redirect()->back()->with('danger', 'Akses tidak diijinkan!');
        }
    }

    public function get_complete_finish_ultraviolet(Request $request, $id, $idp, $idl)
    {
        if ($request->ajax()) {
            $dataFinishUltraviolet = DB::table('ultraviolets')
                ->join('users as users1', 'users1.id', 'ultraviolets.created_by')
                ->join('productions', 'productions.id', 'ultraviolets.id_production')
                ->join('share_lines', 'share_lines.id', 'ultraviolets.id_share_line')
                ->select('ultraviolets.*')
                ->where('ultraviolets.status_sorting',1)
                ->where('ultraviolets.id_share_line', $id)
                ->where('ultraviolets.id_production', $idp)
                ->where('ultraviolets.id_label', $idl)
                ->get();
            if(!$dataFinishUltraviolet) {
                $dataUV[] = [
                    'check'=>'',
                    'number'=>'',
                    'product'=>'',
                    'total_weights'=>'',
                    'status_final'=>'',
                    'berat_bruto_ultraviolet'=>'',
                    'berat_keranjang_ultraviolet'=>'',
                    'berat_netto_ultraviolet'=>'',
                    'susut_ultraviolet'=>'',
                    'status'=>'',
                    'code'=>1
                ];
                return json_encode($dataUV);
            } else {
                $dataUV = [];
                foreach($dataFinishUltraviolet as $key=>$dataFinishUltraviolet) {
                    $newKey = $key+1;
                    $checkPrint = '
                        <div class="custom-control custom-control-sm custom-checkbox">
                            <input data-id="'.$dataFinishUltraviolet->id.'" data-idx="'.$dataFinishUltraviolet->id.'" id="ultraviolet-finish-check-'.$dataFinishUltraviolet->id.'" name="check[]" type="checkbox"
                                class="ultraviolet-finish-check-'.$dataFinishUltraviolet->id.' checker ultraviolet-finish-checker custom-control-input form-control">
                            <label class="custom-control-label" for="ultraviolet-finish-check-'.$dataFinishUltraviolet->id.'"></label>
                        </div>
                    ';
                    $productLists = '
                        <b id="product-name-'.$dataFinishUltraviolet->id.'" class="product-name">'.$dataFinishUltraviolet->produk_bahan_baku.'</b>
                    ';
                    $totalWeights = '
                        <b id="print-value" class="d-none print-value" data-id="'.$dataFinishUltraviolet->id.'" data-idx="'.$dataFinishUltraviolet->id.'" data-status-sorting="'.$dataFinishUltraviolet->status_sorting.'">
                        <b id="total-weight-'.$dataFinishUltraviolet->id.'" class="total-weight">'.$dataFinishUltraviolet->total_berat.'</b> Kg
                    ';
                    if($dataFinishUltraviolet->status_final == '1') {
                        $statusFinal = '
                            <select name="status_final" class="select-status select-status-'.$dataFinishUltraviolet->id.' form-control form-control-lg" id="select-status-'.$dataFinishUltraviolet->id.'" disabled>
                                <option value="'.$dataFinishUltraviolet->status_final.'" selected disabled>Lolos</option>
                            </select>
                        ';
                    } else {
                        $statusFinal = '
                            <select name="status_final" class="select-status select-status-'.$dataFinishUltraviolet->id.' form-control form-control-lg" id="select-status-'.$dataFinishUltraviolet->id.'" disabled>
                                <option value="'.$dataFinishUltraviolet->status_final.'" selected disabled>Tidak Lolos</option>
                            </select>
                        ';
                    }
                    $brutoUV = '
                        <div class="form-group">
                            <input data-id="'.$dataFinishUltraviolet->id.'" data-idx="'.$dataFinishUltraviolet->id.'" id="finish-berat-bruto-ultraviolet-'.$dataFinishUltraviolet->id.'" name="ultraviolet['.$dataFinishUltraviolet->id.'][berat_bruto_ultraviolet]" type="number"
                                class="berat-bruto-ultraviolet input-control input-finish form-control form-control-lg form-control-outlined" placeholder="0" value="'.$dataFinishUltraviolet->berat_bruto_ultraviolet.'" disabled>
                        </div>
                    ';
                    $cartUV = '
                        <div class="form-group">
                            <input data-id="'.$dataFinishUltraviolet->id.'" data-idx="'.$dataFinishUltraviolet->id.'" id="finish-berat-keranjang-ultraviolet-'.$dataFinishUltraviolet->id.'" name="ultraviolet['.$dataFinishUltraviolet->id.'][berat_keranjang_ultraviolet]" type="number"
                                class="berat-keranjang-ultraviolet input-control input-finish form-control form-control-lg form-control-outlined" placeholder="0" value="'.$dataFinishUltraviolet->berat_keranjang_ultraviolet.'" disabled>
                        </div>
                    ';
                    $nettoUV = '
                        <div class="form-group">
                            <input data-id="'.$dataFinishUltraviolet->id.'" data-idx="'.$dataFinishUltraviolet->id.'" id="finish-berat-netto-ultraviolet-'.$dataFinishUltraviolet->id.'" name="ultraviolet['.$dataFinishUltraviolet->id.'][berat_netto_ultraviolet]" type="number"
                                class="berat-netto-ultraviolet input-control input-finish form-control form-control-lg form-control-outlined" placeholder="0" value="'.$dataFinishUltraviolet->berat_netto_ultraviolet.'" disabled>
                        </div>
                    ';
                    $shrinkUV = '
                        <div class="form-group">
                            <input data-id="'.$dataFinishUltraviolet->id.'" data-idx="'.$dataFinishUltraviolet->id.'" id="finish-susut-ultraviolet-'.$dataFinishUltraviolet->id.'" name="ultraviolet['.$dataFinishUltraviolet->id.'][susut_ultraviolet]" type="number"
                                class="susut-ultraviolet input-control input-finish form-control form-control-lg form-control-outlined" placeholder="0" value="'.$dataFinishUltraviolet->susut_ultraviolet.'" disabled>
                        </div>
                    ';
                    $statusUV = '
                        <span class="badge badge-circle badge-success text-dark">
                            UV
                        </span>
                    ';
                    $dataUV[] = [
                        'check'=>$checkPrint,
                        'number'=>$newKey,
                        'product'=>$productLists,
                        'total_weights'=>$totalWeights,
                        'status_final'=>$statusFinal,
                        'berat_bruto_ultraviolet'=>$brutoUV,
                        'berat_keranjang_ultraviolet'=>$cartUV,
                        'berat_netto_ultraviolet'=>$nettoUV,
                        'susut_ultraviolet'=>$shrinkUV,
                        'status'=>$statusUV,
                        'code'=>1
                    ];
                }
                return json_encode($dataUV);
            }
        } else {
            return redirect()->back()->with('danger', 'Akses tidak diijinkan!');
        }
    }

    /* public function get_all_finish_ultraviolet(Request $request, $id, $idp, $idl)
    {
        if ($request->ajax()) {
            $dataFinishUltraviolet = DB::table('ultraviolets')
                ->join('users as users1', 'users1.id', 'ultraviolets.created_by')
                ->join('productions', 'productions.id', 'ultraviolets.id_production')
                ->join('share_lines', 'share_lines.id', 'ultraviolets.id_share_line')
                ->select('ultraviolets.*')
                ->where('ultraviolets.status_sorting',1)
                ->where('ultraviolets.id_share_line', $id)
                ->where('ultraviolets.id_production', $idp)
                ->where('ultraviolets.id_label', $idl)
                ->get();
            $dataFinishSorting = DB::table('share_lines')
                ->join('users as users1', 'users1.id', 'share_lines.created_by')
                ->join('productions', 'productions.id', 'share_lines.id_production')
                ->join('sortings', 'sortings.id_share_line', 'share_lines.id')
                ->select(
                    'sortings.produk_bahan_baku as produk_sorting',
                    'sortings.status_sorting',
                    DB::raw("(SELECT SUM(sortings.berat_netto_sorting) FROM sortings WHERE sortings.produk_bahan_baku = produk_sorting GROUP BY produk_sorting) AS total_sorting_netto"),
                )
                ->where('sortings.status_sorting',1)
                ->where('sortings.id_share_line', $id)
                ->where('sortings.id_production', $idp)
                ->where('sortings.id_label', $idl)
                ->whereIn('sortings.status',[0])
                ->whereNotIn('sortings.status',[1,2,3])
                ->groupBy('produk_sorting')
                ->get();
            $dataFinishCutting = DB::table('share_lines')
                ->join('users as users1', 'users1.id', 'share_lines.created_by')
                ->join('productions', 'productions.id', 'share_lines.id_production')
                ->join('cuttings', 'cuttings.id_share_line', 'share_lines.id')
                ->select(
                    'cuttings.produk_bahan_baku as produk_cutting',
                    'cuttings.status_sorting',
                    DB::raw("(SELECT SUM(cuttings.berat_netto_cutting) FROM cuttings WHERE cuttings.produk_bahan_baku = produk_cutting GROUP BY produk_cutting) AS total_cutting_netto"),
                )
                ->where('cuttings.status_sorting',1)
                ->where('cuttings.id_share_line', $id)
                ->where('cuttings.id_production', $idp)
                ->where('cuttings.id_label', $idl)
                ->whereIn('cuttings.status',[1])
                ->whereNotIn('cuttings.status',[0,2,3])
                ->groupBy('produk_cutting')
                ->get();
            $lastKeyFinish = 0;
            foreach($dataFinishSorting as $key=>$dataFinishSorting) {
                $newKey = $key+1;
                $productLists = '
                    <b id="product-name-'.$newKey.'" class="product-name">'.$dataFinishSorting->produk_sorting.'</b>
                ';
                $totalWeights = '
                    <input type="hidden" id="print-value" class="print-value" data-id="'.$newKey.'" data-idx="'.$newKey.'" data-status-sorting="'.$dataFinishSorting->status_sorting.'" hidden>
                    <b id="total-weight-'.$newKey.'" class="total-weight">'.$dataFinishSorting->total_sorting_netto.'</b> Kg
                ';
                $statusFinal = '
                    <select name="status_final" class="select-status select-status-'.$newKey.' form-control form-control-lg" id="select-status-'.$newKey.'">
                        <option value="0" selected disabled>- Pilih Status -</option>
                        <option value="1">Lolos</option>
                        <option value="0">Tidak Lolos</option>
                    </select>
                ';
                $brutoUV = '
                    <div class="form-group">
                        <input data-id="'.$newKey.'" data-idx="'.$newKey.'" id="finish-berat-bruto-ultraviolet-'.$newKey.'" name="ultraviolet['.$newKey.'][berat_bruto_ultraviolet]" type="number"
                            class="berat-bruto-ultraviolet input-control input-finish form-control form-control-lg form-control-outlined" placeholder="0" value="0">
                    </div>
                ';
                $cartUV = '
                    <div class="form-group">
                        <input data-id="'.$newKey.'" data-idx="'.$newKey.'" id="finish-berat-keranjang-ultraviolet-'.$newKey.'" name="ultraviolet['.$newKey.'][berat_keranjang_ultraviolet]" type="number"
                            class="berat-keranjang-ultraviolet input-control input-finish form-control form-control-lg form-control-outlined" placeholder="0" value="0">
                    </div>
                ';
                $nettoUV = '
                    <div class="form-group">
                        <input data-id="'.$newKey.'" data-idx="'.$newKey.'" id="finish-berat-netto-ultraviolet-'.$newKey.'" name="ultraviolet['.$newKey.'][berat_netto_ultraviolet]" type="number"
                            class="berat-netto-ultraviolet input-control input-finish form-control form-control-lg form-control-outlined" placeholder="0" value="0" readonly>
                    </div>
                ';
                $shrinkUV = '
                    <div class="form-group">
                        <input data-id="'.$newKey.'" data-idx="'.$newKey.'" id="finish-susut-ultraviolet-'.$newKey.'" name="ultraviolet['.$newKey.'][susut_ultraviolet]" type="number"
                            class="susut-ultraviolet input-control input-finish form-control form-control-lg form-control-outlined" placeholder="0" value="0" readonly>
                    </div>
                ';
                $statusUV = '
                    <span class="badge badge-circle badge-success text-dark">
                        UV
                    </span>
                ';
                $save = '
                    <a data-id="'.$newKey.'" data-idx="'.$newKey.'" id="finish-print-button-'.$newKey.'" class="text-light printed btn btn-md btn-primary mb-3 text-right btn-block">
                        <em class="icon ni ni-check"></em>
                    </a>
                ';
                $reset = '
                    <a data-id="'.$newKey.'" data-idx="'.$newKey.'" id="reset-row-'.$newKey.'" class="text-light reset-selected-row btn btn-md btn-danger mb-3 text-right btn-block btn-disabled disabled" disabled>
                        <em class="icon ni ni-undo"></em>
                    </a>
                ';
                $dataFinish[] = [
                    'number'=>$newKey,
                    'product'=>$productLists,
                    'total_weights'=>$totalWeights,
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
                $lastKeyFinish = $newKey;
            }
            $lastKeyUV = 0;
            foreach($dataFinishCutting as $key=>$dataFinishCutting) {
                $lastKeyCutting = $lastKeyFinish + 1;
                $productLists = '
                    <b id="product-name-'.$lastKeyCutting.'" class="product-name">'.$dataFinishCutting->produk_cutting.'</b>
                ';
                $totalWeights = '
                    <input type="hidden" id="print-value" class="print-value" data-id="'.$lastKeyCutting.'" data-idx="'.$lastKeyCutting.'" data-status-sorting="'.$dataFinishCutting->status_sorting.'" hidden>
                    <b id="total-weight-'.$lastKeyCutting.'" class="total-weight">'.$dataFinishCutting->total_cutting_netto.'</b> Kg
                ';
                $statusFinal = '
                    <select name="status_final" class="select-status select-status-'.$lastKeyCutting.' form-control form-control-lg" id="select-status-'.$lastKeyCutting.'">
                        <option value="0" selected disabled>- Pilih Status -</option>
                        <option value="1">Lolos</option>
                        <option value="0">Tidak Lolos</option>
                    </select>
                ';
                $brutoUV = '
                    <div class="form-group">
                        <input data-id="'.$lastKeyCutting.'" data-idx="'.$lastKeyCutting.'" id="finish-berat-bruto-ultraviolet-'.$lastKeyCutting.'" name="ultraviolet['.$lastKeyCutting.'][berat_bruto_ultraviolet]" type="number"
                            class="berat-bruto-ultraviolet input-control input-finish form-control form-control-lg form-control-outlined" placeholder="0" value="0">
                    </div>
                ';
                $cartUV = '
                    <div class="form-group">
                        <input data-id="'.$lastKeyCutting.'" data-idx="'.$lastKeyCutting.'" id="finish-berat-keranjang-ultraviolet-'.$lastKeyCutting.'" name="ultraviolet['.$lastKeyCutting.'][berat_keranjang_ultraviolet]" type="number"
                            class="berat-keranjang-ultraviolet input-control input-finish form-control form-control-lg form-control-outlined" placeholder="0" value="0">
                    </div>
                ';
                $nettoUV = '
                    <div class="form-group">
                        <input data-id="'.$lastKeyCutting.'" data-idx="'.$lastKeyCutting.'" id="finish-berat-netto-ultraviolet-'.$lastKeyCutting.'" name="ultraviolet['.$lastKeyCutting.'][berat_netto_ultraviolet]" type="number"
                            class="berat-netto-ultraviolet input-control input-finish form-control form-control-lg form-control-outlined" placeholder="0" value="0" readonly>
                    </div>
                ';
                $shrinkUV = '
                    <div class="form-group">
                        <input data-id="'.$lastKeyCutting.'" data-idx="'.$lastKeyCutting.'" id="finish-susut-ultraviolet-'.$lastKeyCutting.'" name="ultraviolet['.$lastKeyCutting.'][susut_ultraviolet]" type="number"
                            class="susut-ultraviolet input-control input-finish form-control form-control-lg form-control-outlined" placeholder="0" value="0" readonly>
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
                    <a data-id="'.$lastKeyCutting.'" data-idx="'.$lastKeyCutting.'" id="reset-row-'.$lastKeyCutting.'" class="text-light reset-selected-row btn btn-md btn-danger mb-3 text-right btn-block btn-disabled disabled" disabled>
                        <em class="icon ni ni-undo"></em>
                    </a>
                ';
                $dataFinish[] = [
                    'number'=>$lastKeyCutting,
                    'product'=>$productLists,
                    'total_weights'=>$totalWeights,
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
                $lastKeyUV = $lastKeyCutting;
            }
            $lastKeyUVFinish = 0;
            if($dataFinishUltraviolet) {
                $lastKeyUVFinish = $lastKeyUV + 1;
                foreach($dataFinishUltraviolet as $key=>$dataFinishUltraviolet) {
                    $newKeyUVFinish = $key+$lastKeyUVFinish;
                    $productLists = '
                        <input type="hidden" id="loop-delete" class="loop-delete" data-id="'.$dataFinishUltraviolet->id.'" data-idx="'.$dataFinishUltraviolet->id.'" data-product="'.$dataFinishUltraviolet->produk_bahan_baku.'" hidden>
                        <b id="product-name-'.$dataFinishUltraviolet->id.'" class="product-name">'.$dataFinishUltraviolet->produk_bahan_baku.'</b>
                    ';
                    $totalWeights = '
                        <input type="hidden" id="print-value" class="print-value" data-id="'.$dataFinishUltraviolet->id.'" data-idx="'.$dataFinishUltraviolet->id.'" data-status-sorting="'.$dataFinishUltraviolet->status_sorting.'" hidden>
                        <b id="total-weight-'.$dataFinishUltraviolet->id.'" class="total-weight">'.$dataFinishUltraviolet->total_berat.'</b> Kg
                    ';
                    if($dataFinishUltraviolet->status_final == '1') {
                        $statusFinal = '
                            <select name="status_final" class="select-status select-status-'.$dataFinishUltraviolet->id.' form-control form-control-lg" id="select-status-'.$dataFinishUltraviolet->id.'" disabled>
                                <option value="'.$dataFinishUltraviolet->status_final.'" selected disabled>Lolos</option>
                            </select>
                        ';
                    } else {
                        $statusFinal = '
                            <select name="status_final" class="select-status select-status-'.$dataFinishUltraviolet->id.' form-control form-control-lg" id="select-status-'.$dataFinishUltraviolet->id.'" disabled>
                                <option value="'.$dataFinishUltraviolet->status_final.'" selected disabled>Tidak Lolos</option>
                            </select>
                        ';
                    }
                    $brutoUV = '
                        <div class="form-group">
                            <input data-id="'.$dataFinishUltraviolet->id.'" data-idx="'.$dataFinishUltraviolet->id.'" id="finish-berat-bruto-ultraviolet-'.$dataFinishUltraviolet->id.'" name="ultraviolet['.$dataFinishUltraviolet->id.'][berat_bruto_ultraviolet]" type="number"
                                class="berat-bruto-ultraviolet input-control input-finish form-control form-control-lg form-control-outlined" placeholder="0" value="'.$dataFinishUltraviolet->berat_bruto_ultraviolet.'" disabled>
                        </div>
                    ';
                    $cartUV = '
                        <div class="form-group">
                            <input data-id="'.$dataFinishUltraviolet->id.'" data-idx="'.$dataFinishUltraviolet->id.'" id="finish-berat-keranjang-ultraviolet-'.$dataFinishUltraviolet->id.'" name="ultraviolet['.$dataFinishUltraviolet->id.'][berat_keranjang_ultraviolet]" type="number"
                                class="berat-keranjang-ultraviolet input-control input-finish form-control form-control-lg form-control-outlined" placeholder="0" value="'.$dataFinishUltraviolet->berat_keranjang_ultraviolet.'" disabled>
                        </div>
                    ';
                    $nettoUV = '
                        <div class="form-group">
                            <input data-id="'.$dataFinishUltraviolet->id.'" data-idx="'.$dataFinishUltraviolet->id.'" id="finish-berat-netto-ultraviolet-'.$dataFinishUltraviolet->id.'" name="ultraviolet['.$dataFinishUltraviolet->id.'][berat_netto_ultraviolet]" type="number"
                                class="berat-netto-ultraviolet input-control input-finish form-control form-control-lg form-control-outlined" placeholder="0" value="'.$dataFinishUltraviolet->berat_netto_ultraviolet.'" disabled>
                        </div>
                    ';
                    $shrinkUV = '
                        <div class="form-group">
                            <input data-id="'.$dataFinishUltraviolet->id.'" data-idx="'.$dataFinishUltraviolet->id.'" id="finish-susut-ultraviolet-'.$dataFinishUltraviolet->id.'" name="ultraviolet['.$dataFinishUltraviolet->id.'][susut_ultraviolet]" type="number"
                                class="susut-ultraviolet input-control input-finish form-control form-control-lg form-control-outlined" placeholder="0" value="'.$dataFinishUltraviolet->susut_ultraviolet.'" disabled>
                        </div>
                    ';
                    $statusUV = '
                        <span class="badge badge-circle badge-success text-dark">
                            UV
                        </span>
                    ';
                    $save = '
                        <button data-id="'.$dataFinishUltraviolet->id.'" data-idx="'.$dataFinishUltraviolet->id.'" id="finish-print-button-'.$dataFinishUltraviolet->id.'" class="text-light printed btn btn-md btn-primary mb-3 text-right btn-block btn-disabled" disabled>
                            <em class="icon ni ni-check"></em>
                        </button>
                    ';
                    $reset = '
                        <a data-id="'.$dataFinishUltraviolet->id.'" data-idx="'.$dataFinishUltraviolet->id.'" id="reset-row-'.$dataFinishUltraviolet->id.'" class="text-light reset-selected-row btn btn-md btn-danger mb-3 text-right btn-block">
                            <em class="icon ni ni-undo"></em>
                        </a>
                    ';
                    $dataFinish[$key] = [
                        'number'=>$newKeyUVFinish,
                        'product'=>$productLists,
                        'total_weights'=>$totalWeights,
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
            }
            return json_encode($dataFinish);
        } else {
            return redirect()->back()->with('danger', 'Akses tidak diijinkan!');
        }
    } */

    public function get_all_finish_ultraviolet(Request $request, $id, $idp, $idl)
    {
        //if ($request->ajax()) {
            /* $dataFinishUltraviolet = DB::table('ultraviolets')
                ->join('users as users1', 'users1.id', 'ultraviolets.created_by')
                ->join('productions', 'productions.id', 'ultraviolets.id_production')
                ->join('share_lines', 'share_lines.id', 'ultraviolets.id_share_line')
                ->select('ultraviolets.*')
                ->where('ultraviolets.status_sorting',1)
                ->where('ultraviolets.id_share_line', $id)
                ->where('ultraviolets.id_production', $idp)
                ->where('ultraviolets.id_label', $idl)
                ->get(); */
            $dataFinish = DB::table('share_lines')
                ->join('users as users1', 'users1.id', 'share_lines.created_by')
                ->join('productions', 'productions.id', 'share_lines.id_production')
                ->join('sortings', 'sortings.id_share_line', 'share_lines.id')
                ->join('cuttings', 'cuttings.id_share_line', 'share_lines.id')
                ->select(
                    'sortings.*',
                    'cuttings.*',
                    'sortings.produk_bahan_baku as produk_sorting',
                    'cuttings.produk_bahan_baku as produk_cutting',
                )
                ->where('sortings.status_sorting',1)
                ->where('cuttings.status_sorting',1)
                ->where('sortings.id_share_line', $id)
                ->where('sortings.id_production', $idp)
                ->where('sortings.id_label', $idl)
                ->where('cuttings.id_share_line', $id)
                ->where('cuttings.id_production', $idp)
                ->where('cuttings.id_label', $idl)
                ->whereIn('sortings.status',[0])
                ->whereNotIn('sortings.status',[1,2,3])
                ->whereIn('cuttings.status',[1])
                ->whereNotIn('cuttings.status',[0,2,3])
                ->groupBy('produk_sorting')
                ->get();
            /* $dataFinishCutting = DB::table('share_lines')
                ->join('users as users1', 'users1.id', 'share_lines.created_by')
                ->join('productions', 'productions.id', 'share_lines.id_production')

                ->select(

                )
                ->where('cuttings.status_sorting',1)
                ->where('cuttings.id_share_line', $id)
                ->where('cuttings.id_production', $idp)
                ->where('cuttings.id_label', $idl)
                ->whereIn('cuttings.status',[1])
                ->whereNotIn('cuttings.status',[0,2,3])
                ->groupBy('produk_cutting')
                ->get(); */
            $lastKeyFinish = 0;
            foreach($dataFinish as $key=>$dataFinish) {
                $newKey = $key+1;
                $dataFinishSorting[$key] = DB::table('sortings')
                    ->where('sortings.status_sorting',1)
                    ->where('sortings.id_share_line', $id)
                    ->where('sortings.id_production', $idp)
                    ->where('sortings.id_label', $idl)
                    ->where('sortings.produk_bahan_baku',$dataFinish->produk_sorting)
                    ->whereIn('sortings.status',[0])
                    ->whereNotIn('sortings.status',[1,2,3])
                    ->pluck('sortings.berat_netto_sorting')
                    ->first();
                $dataFinishCutting[$key] = DB::table('cuttings')
                    ->where('cuttings.status_sorting',1)
                    ->where('cuttings.id_share_line', $id)
                    ->where('cuttings.id_production', $idp)
                    ->where('cuttings.id_label', $idl)
                    ->where('cuttings.produk_bahan_baku',$dataFinish->produk_sorting)
                    ->whereIn('cuttings.status',[0])
                    ->whereNotIn('cuttings.status',[1,2,3])
                    ->pluck('cuttings.berat_netto_cutting')
                    ->first();
                if($dataFinishCutting) {
                    $calcFinish = $dataFinishSorting[$key] + $dataFinishCutting[$key];
                } else {
                    $calcFinish = $dataFinishSorting[$key];
                }
                $productLists = '
                    <b id="product-name-'.$newKey.'" class="product-name">'.$dataFinish->produk_sorting.'</b>
                ';
                $totalWeights = '
                    <input type="hidden" id="print-value" class="print-value" data-id="'.$newKey.'" data-idx="'.$newKey.'" data-status-sorting="'.$dataFinish->status_sorting.'" hidden>
                    <b id="total-weight-'.$newKey.'" class="total-weight">'.$calcFinish.'</b> Kg
                ';
                $statusFinal = '
                    <select name="status_final" class="select-status select-status-'.$newKey.' form-control form-control-lg" id="select-status-'.$newKey.'">
                        <option value="0" selected disabled>- Pilih Status -</option>
                        <option value="1">Lolos</option>
                        <option value="0">Tidak Lolos</option>
                    </select>
                ';
                $brutoUV = '
                    <div class="form-group">
                        <input data-id="'.$newKey.'" data-idx="'.$newKey.'" id="finish-berat-bruto-ultraviolet-'.$newKey.'" name="ultraviolet['.$newKey.'][berat_bruto_ultraviolet]" type="number"
                            class="berat-bruto-ultraviolet input-control input-finish form-control form-control-lg form-control-outlined" placeholder="0" value="0">
                    </div>
                ';
                $cartUV = '
                    <div class="form-group">
                        <input data-id="'.$newKey.'" data-idx="'.$newKey.'" id="finish-berat-keranjang-ultraviolet-'.$newKey.'" name="ultraviolet['.$newKey.'][berat_keranjang_ultraviolet]" type="number"
                            class="berat-keranjang-ultraviolet input-control input-finish form-control form-control-lg form-control-outlined" placeholder="0" value="0">
                    </div>
                ';
                $nettoUV = '
                    <div class="form-group">
                        <input data-id="'.$newKey.'" data-idx="'.$newKey.'" id="finish-berat-netto-ultraviolet-'.$newKey.'" name="ultraviolet['.$newKey.'][berat_netto_ultraviolet]" type="number"
                            class="berat-netto-ultraviolet input-control input-finish form-control form-control-lg form-control-outlined" placeholder="0" value="0" readonly>
                    </div>
                ';
                $shrinkUV = '
                    <div class="form-group">
                        <input data-id="'.$newKey.'" data-idx="'.$newKey.'" id="finish-susut-ultraviolet-'.$newKey.'" name="ultraviolet['.$newKey.'][susut_ultraviolet]" type="number"
                            class="susut-ultraviolet input-control input-finish form-control form-control-lg form-control-outlined" placeholder="0" value="0" readonly>
                    </div>
                ';
                $statusUV = '
                    <span class="badge badge-circle badge-success text-dark">
                        UV
                    </span>
                ';
                $save = '
                    <a data-id="'.$newKey.'" data-idx="'.$newKey.'" id="finish-print-button-'.$newKey.'" class="text-light printed btn btn-md btn-primary mb-3 text-right btn-block">
                        <em class="icon ni ni-check"></em>
                    </a>
                ';
                $reset = '
                    <a data-id="'.$newKey.'" data-idx="'.$newKey.'" id="reset-row-'.$newKey.'" class="text-light reset-selected-row btn btn-md btn-danger mb-3 text-right btn-block btn-disabled disabled" disabled>
                        <em class="icon ni ni-undo"></em>
                    </a>
                ';
                $arrayDataFinish[] = [
                    'number'=>$newKey,
                    'product'=>$productLists,
                    'total_weights'=>$totalWeights,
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
                $lastKeyFinish = $newKey;
            }
            /* $lastKeyUV = 0;
            foreach($dataFinishCutting as $key=>$dataFinishCutting) {
                $lastKeyCutting = $lastKeyFinish + 1;
                $productLists = '
                    <b id="product-name-'.$lastKeyCutting.'" class="product-name">'.$dataFinishCutting->produk_cutting.'</b>
                ';
                $totalWeights = '
                    <input type="hidden" id="print-value" class="print-value" data-id="'.$lastKeyCutting.'" data-idx="'.$lastKeyCutting.'" data-status-sorting="'.$dataFinishCutting->status_sorting.'" hidden>
                    <b id="total-weight-'.$lastKeyCutting.'" class="total-weight">'.$dataFinishCutting->total_cutting_netto.'</b> Kg
                ';
                $statusFinal = '
                    <select name="status_final" class="select-status select-status-'.$lastKeyCutting.' form-control form-control-lg" id="select-status-'.$lastKeyCutting.'">
                        <option value="0" selected disabled>- Pilih Status -</option>
                        <option value="1">Lolos</option>
                        <option value="0">Tidak Lolos</option>
                    </select>
                ';
                $brutoUV = '
                    <div class="form-group">
                        <input data-id="'.$lastKeyCutting.'" data-idx="'.$lastKeyCutting.'" id="finish-berat-bruto-ultraviolet-'.$lastKeyCutting.'" name="ultraviolet['.$lastKeyCutting.'][berat_bruto_ultraviolet]" type="number"
                            class="berat-bruto-ultraviolet input-control input-finish form-control form-control-lg form-control-outlined" placeholder="0" value="0">
                    </div>
                ';
                $cartUV = '
                    <div class="form-group">
                        <input data-id="'.$lastKeyCutting.'" data-idx="'.$lastKeyCutting.'" id="finish-berat-keranjang-ultraviolet-'.$lastKeyCutting.'" name="ultraviolet['.$lastKeyCutting.'][berat_keranjang_ultraviolet]" type="number"
                            class="berat-keranjang-ultraviolet input-control input-finish form-control form-control-lg form-control-outlined" placeholder="0" value="0">
                    </div>
                ';
                $nettoUV = '
                    <div class="form-group">
                        <input data-id="'.$lastKeyCutting.'" data-idx="'.$lastKeyCutting.'" id="finish-berat-netto-ultraviolet-'.$lastKeyCutting.'" name="ultraviolet['.$lastKeyCutting.'][berat_netto_ultraviolet]" type="number"
                            class="berat-netto-ultraviolet input-control input-finish form-control form-control-lg form-control-outlined" placeholder="0" value="0" readonly>
                    </div>
                ';
                $shrinkUV = '
                    <div class="form-group">
                        <input data-id="'.$lastKeyCutting.'" data-idx="'.$lastKeyCutting.'" id="finish-susut-ultraviolet-'.$lastKeyCutting.'" name="ultraviolet['.$lastKeyCutting.'][susut_ultraviolet]" type="number"
                            class="susut-ultraviolet input-control input-finish form-control form-control-lg form-control-outlined" placeholder="0" value="0" readonly>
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
                    <a data-id="'.$lastKeyCutting.'" data-idx="'.$lastKeyCutting.'" id="reset-row-'.$lastKeyCutting.'" class="text-light reset-selected-row btn btn-md btn-danger mb-3 text-right btn-block btn-disabled disabled" disabled>
                        <em class="icon ni ni-undo"></em>
                    </a>
                ';
                $dataFinish[] = [
                    'number'=>$lastKeyCutting,
                    'product'=>$productLists,
                    'total_weights'=>$totalWeights,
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
                $lastKeyUV = $lastKeyCutting;
            } */
            /* $lastKeyUVFinish = 0;
            if($dataFinishUltraviolet) {
                $lastKeyUVFinish = $lastKeyUV + 1;
                foreach($dataFinishUltraviolet as $key=>$dataFinishUltraviolet) {
                    $newKeyUVFinish = $key+$lastKeyUVFinish;
                    $productLists = '
                        <input type="hidden" id="loop-delete" class="loop-delete" data-id="'.$dataFinishUltraviolet->id.'" data-idx="'.$dataFinishUltraviolet->id.'" data-product="'.$dataFinishUltraviolet->produk_bahan_baku.'" hidden>
                        <b id="product-name-'.$dataFinishUltraviolet->id.'" class="product-name">'.$dataFinishUltraviolet->produk_bahan_baku.'</b>
                    ';
                    $totalWeights = '
                        <input type="hidden" id="print-value" class="print-value" data-id="'.$dataFinishUltraviolet->id.'" data-idx="'.$dataFinishUltraviolet->id.'" data-status-sorting="'.$dataFinishUltraviolet->status_sorting.'" hidden>
                        <b id="total-weight-'.$dataFinishUltraviolet->id.'" class="total-weight">'.$dataFinishUltraviolet->total_berat.'</b> Kg
                    ';
                    if($dataFinishUltraviolet->status_final == '1') {
                        $statusFinal = '
                            <select name="status_final" class="select-status select-status-'.$dataFinishUltraviolet->id.' form-control form-control-lg" id="select-status-'.$dataFinishUltraviolet->id.'" disabled>
                                <option value="'.$dataFinishUltraviolet->status_final.'" selected disabled>Lolos</option>
                            </select>
                        ';
                    } else {
                        $statusFinal = '
                            <select name="status_final" class="select-status select-status-'.$dataFinishUltraviolet->id.' form-control form-control-lg" id="select-status-'.$dataFinishUltraviolet->id.'" disabled>
                                <option value="'.$dataFinishUltraviolet->status_final.'" selected disabled>Tidak Lolos</option>
                            </select>
                        ';
                    }
                    $brutoUV = '
                        <div class="form-group">
                            <input data-id="'.$dataFinishUltraviolet->id.'" data-idx="'.$dataFinishUltraviolet->id.'" id="finish-berat-bruto-ultraviolet-'.$dataFinishUltraviolet->id.'" name="ultraviolet['.$dataFinishUltraviolet->id.'][berat_bruto_ultraviolet]" type="number"
                                class="berat-bruto-ultraviolet input-control input-finish form-control form-control-lg form-control-outlined" placeholder="0" value="'.$dataFinishUltraviolet->berat_bruto_ultraviolet.'" disabled>
                        </div>
                    ';
                    $cartUV = '
                        <div class="form-group">
                            <input data-id="'.$dataFinishUltraviolet->id.'" data-idx="'.$dataFinishUltraviolet->id.'" id="finish-berat-keranjang-ultraviolet-'.$dataFinishUltraviolet->id.'" name="ultraviolet['.$dataFinishUltraviolet->id.'][berat_keranjang_ultraviolet]" type="number"
                                class="berat-keranjang-ultraviolet input-control input-finish form-control form-control-lg form-control-outlined" placeholder="0" value="'.$dataFinishUltraviolet->berat_keranjang_ultraviolet.'" disabled>
                        </div>
                    ';
                    $nettoUV = '
                        <div class="form-group">
                            <input data-id="'.$dataFinishUltraviolet->id.'" data-idx="'.$dataFinishUltraviolet->id.'" id="finish-berat-netto-ultraviolet-'.$dataFinishUltraviolet->id.'" name="ultraviolet['.$dataFinishUltraviolet->id.'][berat_netto_ultraviolet]" type="number"
                                class="berat-netto-ultraviolet input-control input-finish form-control form-control-lg form-control-outlined" placeholder="0" value="'.$dataFinishUltraviolet->berat_netto_ultraviolet.'" disabled>
                        </div>
                    ';
                    $shrinkUV = '
                        <div class="form-group">
                            <input data-id="'.$dataFinishUltraviolet->id.'" data-idx="'.$dataFinishUltraviolet->id.'" id="finish-susut-ultraviolet-'.$dataFinishUltraviolet->id.'" name="ultraviolet['.$dataFinishUltraviolet->id.'][susut_ultraviolet]" type="number"
                                class="susut-ultraviolet input-control input-finish form-control form-control-lg form-control-outlined" placeholder="0" value="'.$dataFinishUltraviolet->susut_ultraviolet.'" disabled>
                        </div>
                    ';
                    $statusUV = '
                        <span class="badge badge-circle badge-success text-dark">
                            UV
                        </span>
                    ';
                    $save = '
                        <button data-id="'.$dataFinishUltraviolet->id.'" data-idx="'.$dataFinishUltraviolet->id.'" id="finish-print-button-'.$dataFinishUltraviolet->id.'" class="text-light printed btn btn-md btn-primary mb-3 text-right btn-block btn-disabled" disabled>
                            <em class="icon ni ni-check"></em>
                        </button>
                    ';
                    $reset = '
                        <a data-id="'.$dataFinishUltraviolet->id.'" data-idx="'.$dataFinishUltraviolet->id.'" id="reset-row-'.$dataFinishUltraviolet->id.'" class="text-light reset-selected-row btn btn-md btn-danger mb-3 text-right btn-block">
                            <em class="icon ni ni-undo"></em>
                        </a>
                    ';
                    $dataFinish[$key] = [
                        'number'=>$newKeyUVFinish,
                        'product'=>$productLists,
                        'total_weights'=>$totalWeights,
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
            } */
            return json_encode($arrayDataFinish);
        /* } else {
            return redirect()->back()->with('danger', 'Akses tidak diijinkan!');
        } */
    }

    public function get_all_reject_ultraviolet(Request $request, $id, $idp, $idl)
    {
        if ($request->ajax()) {
            $dataRejectUltraviolet = DB::table('ultraviolets')
                ->join('users as users1', 'users1.id', 'ultraviolets.created_by')
                ->join('productions', 'productions.id', 'ultraviolets.id_production')
                ->join('share_lines', 'share_lines.id', 'ultraviolets.id_share_line')
                ->select('ultraviolets.*')
                ->where('ultraviolets.status_sorting',0)
                ->where('ultraviolets.id_share_line', $id)
                ->where('ultraviolets.id_production', $idp)
                ->where('ultraviolets.id_label', $idl)
                ->get();
            $dataRejectSorting = DB::table('share_lines')
                ->join('users as users1', 'users1.id', 'share_lines.created_by')
                ->join('productions', 'productions.id', 'share_lines.id_production')
                ->join('sortings', 'sortings.id_share_line', 'share_lines.id')
                ->select(
                    'sortings.produk_bahan_baku as produk_sorting',
                    'sortings.status_sorting',
                    DB::raw("(SELECT SUM(sortings.berat_netto_sorting) FROM sortings WHERE sortings.produk_bahan_baku = produk_sorting GROUP BY produk_sorting) AS total_sorting_netto"),
                )
                ->where('sortings.status_sorting',0)
                ->where('sortings.id_share_line', $id)
                ->where('sortings.id_production', $idp)
                ->where('sortings.id_label', $idl)
                ->whereNotIn('sortings.status',[1,2,3])
                ->groupBy('produk_sorting')
                ->get();
            $dataRejectCutting = DB::table('share_lines')
                ->join('users as users1', 'users1.id', 'share_lines.created_by')
                ->join('productions', 'productions.id', 'share_lines.id_production')
                ->join('cuttings', 'cuttings.id_share_line', 'share_lines.id')
                ->select(
                    'cuttings.produk_bahan_baku as produk_cutting',
                    'cuttings.status_sorting',
                    DB::raw("(SELECT SUM(cuttings.berat_netto_cutting) FROM cuttings WHERE cuttings.produk_bahan_baku = produk_cutting GROUP BY produk_cutting) AS total_cutting_netto"),
                )
                ->where('cuttings.status_sorting',0)
                ->where('cuttings.id_share_line', $id)
                ->where('cuttings.id_production', $idp)
                ->where('cuttings.id_label', $idl)
                ->whereNotIn('cuttings.status',[0,2,3])
                ->groupBy('produk_cutting')
                ->get();
            $lastKeyReject = 0;
            foreach($dataRejectSorting as $key=>$dataRejectSorting) {
                $newKey = $key+1;
                $checkPrint = '
                    <div class="custom-control custom-control-sm custom-checkbox">
                        <input data-id="'.$newKey.'" data-idx="'.$newKey.'" data-total-weight="'.$dataRejectSorting->total_sorting_netto.'" data-products="'.$dataRejectSorting->produk_sorting.'" id="reject-check-'.$newKey.'" name="check[]" type="checkbox"
                            class="reject-check-'.$newKey.' checker reject-checker custom-control-input form-control">
                        <label class="custom-control-label" for="reject-check-'.$newKey.'"></label>
                    </div>
                ';
                $productLists = '
                    <b id="product-name-'.$newKey.'" class="product-name">'.$dataRejectSorting->produk_sorting.'</b>
                ';
                $totalWeights = '
                    <input type="hidden" id="print-value" class="print-value" data-id="'.$newKey.'" data-idx="'.$newKey.'" data-status-sorting="'.$dataRejectSorting->status_sorting.'" hidden>
                    <b id="total-weight-'.$newKey.'" class="total-weight">'.$dataRejectSorting->total_sorting_netto.'</b> Kg
                ';
                $statusUV = '
                    <span class="badge badge-circle badge-success text-dark">
                        UV
                    </span>
                ';
                $dataReject[$key] = [
                    'check'=>$checkPrint,
                    'number'=>$newKey,
                    'product'=>$productLists,
                    'total_weights'=>$totalWeights,
                    'status'=>$statusUV,
                    'code'=>1
                ];
                $lastKeyReject = $newKey;
            }
            foreach($dataRejectCutting as $key=>$dataRejectCutting) {
                $lastKeyCutting = $lastKeyReject + 1;
                $checkPrint = '
                    <div class="custom-control custom-control-sm custom-checkbox">
                        <input data-id="'.$lastKeyCutting.'" data-idx="'.$lastKeyCutting.'" data-total-weight="'.$dataRejectCutting->total_cutting_netto.'" data-products="'.$dataRejectCutting->produk_cutting.'" id="reject-check-'.$lastKeyCutting.'" name="check[]" type="checkbox"
                            class="reject-check-'.$lastKeyCutting.' checker reject-checker custom-control-input form-control">
                        <label class="custom-control-label" for="reject-check-'.$lastKeyCutting.'"></label>
                    </div>
                ';
                $productLists = '
                    <b id="product-name-'.$lastKeyCutting.'" class="product-name">'.$dataRejectCutting->produk_cutting.'</b>
                ';
                $totalWeights = '
                    <input type="hidden" id="print-value" class="print-value" data-id="'.$lastKeyCutting.'" data-idx="'.$lastKeyCutting.'" data-status-sorting="'.$dataRejectCutting->status_sorting.'" hidden>
                    <b id="total-weight-'.$lastKeyCutting.'" class="total-weight">'.$dataRejectCutting->total_cutting_netto.'</b> Kg
                ';
                $statusUV = '
                    <span class="badge badge-circle badge-success text-dark">
                        UV
                    </span>
                ';
                $dataReject[$key] = [
                    'check'=>$checkPrint,
                    'number'=>$lastKeyCutting,
                    'product'=>$productLists,
                    'total_weights'=>$totalWeights,
                    'status'=>$statusUV,
                    'code'=>1
                ];
            }
            foreach($dataRejectUltraviolet as $key=>$dataRejectUltraviolet) {
                $checkPrint = '
                    <div class="custom-control custom-control-sm custom-checkbox">
                        <input data-id="'.$dataRejectUltraviolet->id.'" data-idx="'.$dataRejectUltraviolet->id.'" data-total-weight="'.$dataRejectUltraviolet->total_berat.'" data-products="'.$dataRejectUltraviolet->produk_bahan_baku.'" id="reject-check-'.$dataRejectUltraviolet->id.'" name="check[]" type="checkbox"
                            class="reject-check-'.$dataRejectUltraviolet->id.' checker reject-checker custom-control-input form-control">
                        <label class="custom-control-label" for="reject-check-'.$dataRejectUltraviolet->id.'"></label>
                    </div>
                ';
                $productLists = '
                    <b id="product-name-'.$dataRejectUltraviolet->id.'" class="product-name">'.$dataRejectUltraviolet->produk_bahan_baku.'</b>
                ';
                $totalWeights = '
                    <input type="hidden" id="print-value" class="print-value" data-id="'.$dataRejectUltraviolet->id.'" data-idx="'.$dataRejectUltraviolet->id.'" data-status-sorting="'.$dataRejectUltraviolet->status_sorting.'" hidden>
                    <b id="total-weight-'.$dataRejectUltraviolet->id.'" class="total-weight">'.$dataRejectUltraviolet->total_berat.'</b> Kg
                ';
                $statusUV = '
                    <span class="badge badge-circle badge-success text-dark">
                        UV
                    </span>
                ';
                $dataReject[$key] = [
                    'check'=>$checkPrint,
                    'number'=>$key+1,
                    'product'=>$productLists,
                    'total_weights'=>$totalWeights,
                    'status'=>$statusUV,
                    'code'=>1
                ];
            }
            return json_encode($dataReject);
        } else {
            return redirect()->back()->with('danger', 'Akses tidak diijinkan!');
        }
    }

    public function store(Request $request, $id, $idp, $idl, $sid)
    {
        if ($request->ajax()) {
            $pluck_label = DB::table('labels')->where('labels.id', $idl)->pluck('labels.label')->first();
            $ultraviolet_data = DB::table('ultraviolets')
                ->where('id_share_line', $id)
                ->where('id_production', $idp)
                ->where('id_label', $idl)
                ->where('no_bagian', $sid)
                ->get();
            if (!$ultraviolet_data) {
                return json_encode(['code' => 0, 'message' => 'Tambah data Ultraviolet gagal']);
            } else {
                $ultraviolet_update = DB::table('ultraviolets')
                    ->insert([
                        'id_share_line' => $id,
                        'id_production' => $idp,
                        'id_label' => $idl,
                        'no_bagian' => $sid,
                        'produk_bahan_baku' => $request['produk_bahan_baku'],
                        'berat_bruto_ultraviolet' => $request['berat_bruto_ultraviolet'],
                        'berat_keranjang_ultraviolet' => $request['berat_keranjang_ultraviolet'],
                        'berat_netto_ultraviolet' => $request['berat_netto_ultraviolet'],
                        'susut_ultraviolet' => $request['susut_ultraviolet'],
                        'status_sorting' => $request['status_sorting'],
                        'status_final' => $request['status_final'],
                        'total_berat' => $request['total_berat'],
                        'status' => 0,
                        'created_by' => Auth::user()->id,
                        'created_at' => Carbon::now(),
                        'updated_by' => Auth::user()->id,
                        'updated_at' => Carbon::now()
                    ]);
                if($ultraviolet_update) {
                    DB::table('histories')
                        ->insert([
                            'name_history' => 'Simpan Ultraviolet',
                            'content_history' => 'Simpan Ultraviolet - ' . $request['produk_bahan_baku'] . ' - ' . $pluck_label . ' - ' . $sid,
                            'alert_history' => 'success',
                            'action_history' => 'plus',
                            'status' => 1,
                            'created_by' => Auth::user()->id,
                            'created_at' => Carbon::now(),
                            'updated_by' => Auth::user()->id,
                            'updated_at' => Carbon::now()
                        ]);
                    $updateSorting = DB::table('sortings')
                        ->where('id_share_line', $id)
                        ->where('id_production', $idp)
                        ->where('id_label', $idl)
                        ->whereNot('status', 1)
                        ->where('produk_bahan_baku', $request['produk_bahan_baku'])
                        ->update(array(
                            'status' => 3,
                            'updated_by' => Auth::user()->id,
                            'updated_at' => Carbon::now()
                        ));
                    $updateCutting = DB::table('cuttings')
                        ->where('id_share_line', $id)
                        ->where('id_production', $idp)
                        ->where('id_label', $idl)
                        ->whereNot('status', 2)
                        ->where('produk_bahan_baku', $request['produk_bahan_baku'])
                        ->update(array(
                            'status' => 3,
                            'updated_by' => Auth::user()->id,
                            'updated_at' => Carbon::now()
                        ));
                    return json_encode(['code' => 1, 'message' => 'Simpan Ultraviolet '.$request['produk_bahan_baku'].' Berhasil.']);
                } else {
                    return json_encode(['code' => 0, 'message' => 'Update Ultraviolet '.$request['produk_bahan_baku'].' Gagal']);
                }
            }
        } else {
            return redirect()->back()->with('danger', 'Akses tidak diijinkan!');
        }
    }

    public function view_print_finish_ultraviolet(Request $request, $id, $idp, $idl)
    {
        if ($request->ajax()) {
            $viewPrintAllFinishLabel = DB::table('ultraviolets')
                ->where('ultraviolets.id_share_line', $id)
                ->where('ultraviolets.id_production', $idp)
                ->where('ultraviolets.id_label', $idl)
                ->where('ultraviolets.status_sorting', 1)
                ->whereIn('ultraviolets.id', $request['data_finish'])
                ->select('ultraviolets.*')
                ->get();
            if(($request['data_finish'] != null) || ($request['data_finish'])) {
                foreach($viewPrintAllFinishLabel as $key=>$viewPrintAllFinishLabel) {
                    $pluckProductName = abbreviate($viewPrintAllFinishLabel->produk_bahan_baku);
                    $setProductCode = Str::upper($pluckProductName);
                    $setCodeFinish = 'Y';
                    $pluckLabel = DB::table('labels')
                        ->where('labels.id', $idl)
                        ->pluck('labels.label')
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
                    $setCodeIO = 'i';
                    $pluckShift = DB::table('share_lines')
                        ->where('share_lines.id', $id)
                        ->where('share_lines.id_production', $idp)
                        ->where('share_lines.id_label', $idl)
                        ->pluck('share_lines.shift')
                        ->first();
                    $replaceLabel = str_replace(['/'], '.', $pluckLabel);
                    $explodedLabel = explode('.', $replaceLabel);
                    $newLabelUltraviolet = $setCodeFinish.'.'.$setProductCode.'.'.$explodedLabel[2].'.'.$explodedLabel[3].'/'.$newDate.'/'.$pluckShareLine.$setCodeIO.'.'.$pluckShift;
                    $newLabelBarcodeUltraviolet = $setCodeFinish.$setProductCode.$explodedLabel[2].$explodedLabel[3].$newDate.$pluckShareLine.$setCodeIO.$pluckShift;
                    $totalWeights = $viewPrintAllFinishLabel->total_berat;
                    $idLoop = $viewPrintAllFinishLabel->id;
                    $BladeElement = '
                        <div class="card card-preview loop-print-finish" data-id="'.$idLoop.'" data-label="'.$newLabelUltraviolet.'">
                            <div class="card-inner">
                                <div class="text-primary bg-white font-weight-bold mb-3 row">
                                    <div class="col-lg">
                                        <h3>
                                            <em class="icon ni ni-scan mr-2"></em><b class="data-label">'.$newLabelUltraviolet.'/1</b>
                                        </h3>
                                    </div>
                                    <div class="col-lg">
                                        <h3>
                                            <em class="icon ni ni-scan mr-2"></em><b class="total-weights">'.$totalWeights.'</b> Kg
                                        </h3>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-lg">
                                        <div class="form-group">
                                            <label class="form-label">Ketentuan Karung (Kg)</label>
                                            <div class="form-control-wrap">
                                                <select class="form-select form-control sack-select" id="sack-select-'.$idLoop.'" data-search="on">
                                                    <option value="- Pilih Berat Karung - " selected disabled>- Pilih Berat Karung - </option>
                                                    <optgroup label="Bunga Pala / Mace"></optgroup>
                                                    <option value="10">10 Kg</option>
                                                    <optgroup label="Shell"></optgroup>
                                                    <option value="15">15 Kg</option>
                                                    <optgroup label="Pala"></optgroup>
                                                    <option value="25">25 Kg</option>
                                                    <option value="50">50 Kg</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg">
                                        <div class="form-group">
                                            <label class="form-label">Hasil Pembagian</label>
                                            <div class="input-group">
                                                <input type="number" name="total_sack" id="total-sack-'.$idLoop.'" class="total-sack form-control" placeholder="0" readonly>
                                                <div class="input-group-append">
                                                    <span class="input-group-text">Karung
                                                    </span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <br>
                                <div class="form-group">
                                    <label class="form-label">Sisa Hasil Pembagian <span><em class="icon ni ni-info" data-toggle="tooltip" title="Sisa Hasil akan"></em></span></label>
                                    <div class="card card-preview bg-transparent text-light">
                                        <div class="card-inner text-center text-light">
                                            <h3 class="text-light">
                                                <span class="h4 text-secondary labelDisabled"><b class="residual-quotient">0</b> Kg</span>
                                            </h3>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    ';
                    $blade[] = [
                        'id' => $idLoop,
                        'data_labels' => $newLabelUltraviolet,
                        'total_weights' => $totalWeights,
                        'elements' => $BladeElement
                    ];
                }
                return json_encode(['code' => 1, 'message' => 'Data View Berhasil', 'elements' => $blade]);
            } else {
                return json_encode(['code' => 0, 'message' => 'Data Tidak Ada! Atau belum dipilih!']);
            }
        } else {
            return redirect()->back()->with('danger', 'Akses tidak diijinkan!');
        }
    }

    public function store_print_finish_ultraviolet(Request $request, $id, $idp, $idl)
    {
        if ($request->ajax()) {
            $idUV = $request['id'];
            $totalWeights = $request['total_weights'];
            $sackSelect = $request['sack_select'];
            $totalSack = $request['total_sack'];
            $residualQuotient = $request['residual_quotient'];
            $dataLabel = $request['data_label'];
            foreach($idUV as $key=>$idUV) {
                $idUVExplode = explode(',',$idUV);
                $productLabel = DB::table('ultraviolets')
                    ->where('ultraviolets.id_share_line', $id)
                    ->where('ultraviolets.id_production', $idp)
                    ->where('ultraviolets.id_label', $idl)
                    ->where('ultraviolets.status_sorting', 1)
                    ->where('ultraviolets.id', $idUVExplode)
                    ->pluck('ultraviolets.produk_bahan_baku')
                    ->first();
                $replaceLabel = str_replace(['/'], '.', $dataLabel[$key]);
                $explodedLabel = explode('.', $replaceLabel);
                $newLabelBarcodeUltraviolet = $explodedLabel[0].$explodedLabel[1].$explodedLabel[2].$explodedLabel[3].$explodedLabel[4].$explodedLabel[5].$explodedLabel[6];
                $dataLabelBarcode = $newLabelBarcodeUltraviolet;
                $updateLastUV[] = DB::table('ultraviolets')
                                    ->where('ultraviolets.id_share_line', $id)
                                    ->where('ultraviolets.id_production', $idp)
                                    ->where('ultraviolets.id_label', $idl)
                                    ->where('ultraviolets.status_sorting', 1)
                                    ->where('ultraviolets.id', $idUVExplode)
                                    ->update(array(
                                        'ketentuan_karung' => $sackSelect[$key],
                                        'hasil_bagi_karung' => $totalSack[$key],
                                        'sisa_hasil_berat' => $residualQuotient[$key],
                                        'label_ultraviolet' => $dataLabel[$key],
                                        'label_ultraviolet_barcode' => $dataLabelBarcode,
                                        'updated_by' => Auth::user()->id,
                                        'updated_at' => Carbon::now()
                                    ));
                $historyUpdateUV[] = [
                    'name_history' => 'Update UV Finish',
                    'content_history' => 'Update UV Finish By Product, Product: '.$productLabel.' - Label: '.$dataLabel[$key],
                    'alert_history' => 'warning',
                    'action_history' => 'edit',
                    'status' => 1,
                    'created_by' => Auth::user()->id,
                    'created_at' => Carbon::now(),
                    'updated_by' => Auth::user()->id,
                    'updated_at' => Carbon::now()
                ];
            }
            if($updateLastUV) {
                DB::table('histories')->insert($historyUpdateUV);
                return json_encode(['code' => 1, 'message' => 'Update Data Reject UV By Product Berhasil, Silahkan lihat jendela Print Label UV']);
            } else {
                return json_encode(['code' => 0, 'message' => 'Update Data Reject UV By Product Gagal, mohon ulangi.']);
            }
        } else {
            return redirect()->back()->with('danger', 'Akses tidak diijinkan!');
        }
    }

    public function store_print_reject_ultraviolet(Request $request, $id, $idp, $idl)
    {
        if ($request->ajax()) {
            $pluck_label = DB::table('labels')->where('labels.id', $idl)->pluck('labels.label')->first();
            $idUV = $request['data_reject'];
            $product = $request['products'];
            $totalWeights = $request['total_weights'];
            $sackSelect = 0;
            $totalSack = 0;
            $residualQuotient = 0;
            $pluck_label = DB::table('labels')->where('labels.id', $idl)->pluck('labels.label')->first();
            if(($idUV != null) || ($idUV)) {
                $checkDB = DB::table('ultraviolets')
                    ->where('ultraviolets.id_share_line', $id)
                    ->where('ultraviolets.id_production', $idp)
                    ->where('ultraviolets.id_label', $idl)
                    ->where('ultraviolets.status_sorting', 0)
                    ->whereIn('ultraviolets.produk_bahan_baku',$product)
                    ->whereIn('ultraviolets.total_berat',$totalWeights)
                    ->first();
                if($checkDB) {
                    return json_encode(['code' => 1, 'message' => 'Tidak ada Perubahan pada Ultraviolet Reject. Silahkan lihat jendela Print.']);
                } else {
                    $UVStep1 = $idUV;
                    foreach($UVStep1 as $key=>$UVStep1) {
                        $idUVExplode = explode(',',$UVStep1);
                        $dataAddUVReject[] = [
                            'id_share_line' => $id,
                            'id_production' => $idp,
                            'id_label' => $idl,
                            'no_bagian' => 1,
                            'produk_bahan_baku' => $product[$key],
                            'berat_bruto_ultraviolet' => 0,
                            'berat_keranjang_ultraviolet' => 0,
                            'berat_netto_ultraviolet' => 0,
                            'susut_ultraviolet' => 0,
                            'status_sorting' => 0,
                            'status_final' => 0,
                            'total_berat' => $totalWeights[$key],
                            'ketentuan_karung' => $sackSelect,
                            'hasil_bagi_karung' => $totalSack,
                            'sisa_hasil_berat' => $residualQuotient,
                            'status' => 0,
                            'created_by' => Auth::user()->id,
                            'created_at' => Carbon::now(),
                            'updated_by' => Auth::user()->id,
                            'updated_at' => Carbon::now()
                        ];
                    }
                    $addUVReject = DB::table('ultraviolets')->insert($dataAddUVReject);
                    $UVStep2 = $idUV;
                    foreach($UVStep2 as $key=>$UVStep2) {
                        $idUVExplodeStep2 = explode(',',$UVStep2);
                        $historyAddUVReject[] = [
                            'name_history' => 'Add UV Reject',
                            'content_history' => 'Tambah UV Reject By Product, Product: '.$product[$key],
                            'alert_history' => 'success',
                            'action_history' => 'plus',
                            'status' => 1,
                            'created_by' => Auth::user()->id,
                            'created_at' => Carbon::now(),
                            'updated_by' => Auth::user()->id,
                            'updated_at' => Carbon::now()
                        ];
                        $updateSorting = DB::table('sortings')
                            ->where('id_share_line', $id)
                            ->where('id_production', $idp)
                            ->where('id_label', $idl)
                            ->where('produk_bahan_baku', $product[$key])
                            ->update(array(
                                'status' => 3,
                                'updated_by' => Auth::user()->id,
                                'updated_at' => Carbon::now()
                        ));
                        $historyUpdateSortingReject[] = [
                            'name_history' => 'Update Sorting Reject',
                            'content_history' => 'Update Sortir Reject By Product, Product: '.$product[$key],
                            'alert_history' => 'warning',
                            'action_history' => 'edit',
                            'status' => 1,
                            'created_by' => Auth::user()->id,
                            'created_at' => Carbon::now(),
                            'updated_by' => Auth::user()->id,
                            'updated_at' => Carbon::now()
                        ];
                        $updateCutting = DB::table('cuttings')
                            ->where('id_share_line', $id)
                            ->where('id_production', $idp)
                            ->where('id_label', $idl)
                            ->where('produk_bahan_baku', $product[$key])
                            ->update(array(
                                'status' => 3,
                                'updated_by' => Auth::user()->id,
                                'updated_at' => Carbon::now()
                        ));
                        $historyUpdateCuttingReject[] = [
                            'name_history' => 'Update Cutting Reject',
                            'content_history' => 'Update Cutting Reject By Product, Product: '.$product[$key],
                            'alert_history' => 'warning',
                            'action_history' => 'edit',
                            'status' => 1,
                            'created_by' => Auth::user()->id,
                            'created_at' => Carbon::now(),
                            'updated_by' => Auth::user()->id,
                            'updated_at' => Carbon::now()
                        ];
                    }
                    if($addUVReject) {
                        $historyUV = DB::table('histories')->insert($historyAddUVReject);
                        $historyUV = DB::table('histories')->insert($historyUpdateSortingReject);
                        $historyUV = DB::table('histories')->insert($historyUpdateCuttingReject);
                        $savePrintRejectLabel = DB::table('ultraviolets')
                                ->where('ultraviolets.id_share_line', $id)
                                ->where('ultraviolets.id_production', $idp)
                                ->where('ultraviolets.id_label', $idl)
                                ->where('ultraviolets.status_sorting', 0)
                                ->whereIn('ultraviolets.produk_bahan_baku',$product)
                                ->whereIn('ultraviolets.total_berat',$totalWeights)
                                ->select('ultraviolets.*')
                                ->get();
                        if($savePrintRejectLabel) {
                            foreach($savePrintRejectLabel as $key=>$savePrintRejectLabel) {
                                $productLabel = DB::table('ultraviolets')
                                    ->where('ultraviolets.id_share_line', $id)
                                    ->where('ultraviolets.id_production', $idp)
                                    ->where('ultraviolets.id_label', $idl)
                                    ->where('ultraviolets.status_sorting', 0)
                                    ->where('ultraviolets.id', $savePrintRejectLabel->id)
                                    ->pluck('ultraviolets.produk_bahan_baku')
                                    ->first();
                                $pluckProductName = abbreviate($savePrintRejectLabel->produk_bahan_baku);
                                $setProductCode = Str::upper($pluckProductName);
                                $setCodeFinish = 'Z';
                                $pluckLabel = DB::table('labels')
                                    ->where('labels.id', $idl)
                                    ->pluck('labels.label')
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
                                $setCodeIO = 'i';
                                $pluckShift = DB::table('share_lines')
                                    ->where('share_lines.id', $id)
                                    ->where('share_lines.id_production', $idp)
                                    ->where('share_lines.id_label', $idl)
                                    ->pluck('share_lines.shift')
                                    ->first();
                                $replaceLabel = str_replace(['/'], '.', $pluckLabel);
                                $explodedLabel = explode('.', $replaceLabel);
                                $newLabelUltraviolet = $setCodeFinish.'.'.$setProductCode.'.'.$explodedLabel[2].'.'.$explodedLabel[3].'/'.$newDate.'/'.$pluckShareLine.$setCodeIO.'.'.$pluckShift;
                                $newLabelBarcodeUltraviolet = $setCodeFinish.$setProductCode.$explodedLabel[2].$explodedLabel[3].$newDate.$pluckShareLine.$setCodeIO.$pluckShift;
                                $updateLastUV[] = DB::table('ultraviolets')
                                    ->where('ultraviolets.id_share_line', $id)
                                    ->where('ultraviolets.id_production', $idp)
                                    ->where('ultraviolets.id_label', $idl)
                                    ->where('ultraviolets.status_sorting', 0)
                                    ->where('ultraviolets.id', $savePrintRejectLabel->id)
                                    ->update(array(
                                        'label_ultraviolet' => $newLabelUltraviolet,
                                        'label_ultraviolet_barcode' => $newLabelBarcodeUltraviolet,
                                        'updated_by' => Auth::user()->id,
                                        'updated_at' => Carbon::now()
                                ));
                                $historyPrintUVReject[] = [
                                    'name_history' => 'Print UV Reject',
                                    'content_history' => 'Print UV Reject By Product, Product: '.$productLabel.' - Label: '.$newLabelUltraviolet,
                                    'alert_history' => 'info',
                                    'action_history' => 'printer-fill',
                                    'status' => 1,
                                    'created_by' => Auth::user()->id,
                                    'created_at' => Carbon::now(),
                                    'updated_by' => Auth::user()->id,
                                    'updated_at' => Carbon::now()
                                ];
                            }
                            if($updateLastUV) {
                                $historyUVPrint = DB::table('histories')->insert($historyPrintUVReject);
                                return json_encode(['code' => 1, 'message' => 'Simpan, Update, dan Print Ultraviolet Reject Berhasil. Silahkan lihat jendela Print.']);
                            } else {
                                return json_encode(['code' => 1, 'message' => 'Update Ultraviolet Reject Gagal']);
                            }
                        } else {
                            return json_encode(['code' => 0, 'message' => 'Data Tidak Ada! Atau belum dipilih!']);
                        }
                    } else {
                        return json_encode(['code' => 0, 'message' => 'Simpan Ultraviolet Reject Gagal']);
                    }
                }
            } else {
                return json_encode(['code' => 0, 'message' => 'Data Tidak Ada! Atau belum dipilih!']);
            }
        } else {
            return redirect()->back()->with('danger', 'Akses tidak diijinkan!');
        }
    }

    public function print_finish_ultraviolet(Request $request, $id, $idp, $idl, $data)
    {
        $pluckLabel = DB::table('labels')->where('labels.id', $idl)->pluck('labels.label')->first();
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
            ->whereIn('ultraviolets.id', $arrayData)
            ->get();
        foreach($printAllFinishLabel as $key=>$printAllFinishLabel) {
            $explodedSack[] = DB::table('ultraviolets')
                ->where('ultraviolets.id_share_line', $id)
                ->where('ultraviolets.id_production', $idp)
                ->where('ultraviolets.id_label', $idl)
                ->where('ultraviolets.status_sorting', 1)
                ->where('ultraviolets.id', $arrayData[$key])
                ->pluck('ultraviolets.hasil_bagi_karung')
                ->first();
            $updateHistoryPrint[] = [
                'name_history'=>'Print Finish Ultraviolet',
                'content_history'=>'Print Finish Ultraviolet - By Product '.$printAllFinishLabel->produk_bahan_baku.', Label '.$printAllFinishLabel->label_ultraviolet.', '.$explodedSack[$key].' Karung.',
                'alert_history'=>'info',
                'action_history'=>'printer-fill',
                'status'=>1,
                'created_by'=>Auth::user()->id,
                'created_at'=>Carbon::now(),
                'updated_by'=>Auth::user()->id,
                'updated_at'=>Carbon::now()
            ];
        }
        foreach ($explodedSack as $key => $explodedLabel) {
            $explodedLabelNew = DB::table('ultraviolets')
                ->where('ultraviolets.id_share_line', $id)
                ->where('ultraviolets.id_production', $idp)
                ->where('ultraviolets.id_label', $idl)
                ->where('ultraviolets.status_sorting', 1)
                ->where('ultraviolets.id', $arrayData[$key])
                ->pluck('ultraviolets.label_ultraviolet')
                ->first();
            $explodedLabelBarcodeNew = DB::table('ultraviolets')
                ->where('ultraviolets.id_share_line', $id)
                ->where('ultraviolets.id_production', $idp)
                ->where('ultraviolets.id_label', $idl)
                ->where('ultraviolets.status_sorting', 1)
                ->where('ultraviolets.id', $arrayData[$key])
                ->pluck('ultraviolets.label_ultraviolet_barcode')
                ->first();
            $explodedProductNew = DB::table('ultraviolets')
                ->where('ultraviolets.id_share_line', $id)
                ->where('ultraviolets.id_production', $idp)
                ->where('ultraviolets.id_label', $idl)
                ->where('ultraviolets.status_sorting', 1)
                ->where('ultraviolets.id', $arrayData[$key])
                ->pluck('ultraviolets.label_ultraviolet_barcode')
                ->first();
            for($valueKey = 0; $valueKey < $explodedSack[$key]; $valueKey++) {
                $dataReturnLabel[] = [
                    'produk_bahan_baku' => $explodedProductNew,
                    'label_ultraviolet' => $explodedLabelNew.'/'.$valueKey+1,
                    'label_ultraviolet_barcode' => $explodedLabelBarcodeNew.$valueKey+1
                ];
            }
        }
        //return $dataReturnLabel;
        DB::table('histories')->insert($updateHistoryPrint);
        return view('produksi/share-line/print-semua-finish-ultraviolet',
            compact('printAllFinishLabel')
        )->with('dataReturnLabel', json_encode($dataReturnLabel, true));
    }

    public function print_reject_ultraviolet(Request $request, $id, $idp, $idl, $data, $total_weight, $product)
    {
        $pluck_label = DB::table('labels')->where('labels.id', $idl)->pluck('labels.label')->first();
        $newData = str_replace('-',',',$data);
        $arrayData = explode(',',$newData);
        $newDataProduct = str_replace('-',',',$product);
        $arrayDataProduct = explode(',',$newDataProduct);
        $newDataTotalWeight = str_replace('-',',',$total_weight);
        $arrayDataTotalWeight = explode(',',$newDataTotalWeight);
        $printAllRejectLabel = DB::table('ultraviolets')
            ->join('labels', 'labels.id', 'ultraviolets.id_label')
            ->join('raw_materials', 'raw_materials.id', 'labels.id_bahan_baku')
            ->select('ultraviolets.*','raw_materials.nama_bahan_baku')
            ->where('ultraviolets.id_share_line', $id)
            ->where('ultraviolets.id_production', $idp)
            ->where('ultraviolets.id_label', $idl)
            ->where('ultraviolets.status_sorting', 0)
            ->whereIn('ultraviolets.total_berat', $arrayDataTotalWeight)
            ->whereIn('ultraviolets.produk_bahan_baku', $arrayDataProduct)
            //->orWhereIn('ultraviolets.id', $arrayData)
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
                ->where('ultraviolets.produk_bahan_baku', $sid)
                ->pluck('ultraviolets.status_sorting')
                ->first();
            $updateSorting = DB::table('sortings')
                ->where('sortings.id_share_line', $id)
                ->where('sortings.id_production', $idp)
                ->where('sortings.id_label', $idl)
                ->where('sortings.produk_bahan_baku', $sid)
                ->whereNot('sortings.status', 1)
                ->where('sortings.status_sorting', $pluck_ultraviolet)
                ->update(array(
                    'status' => 0,
                    'updated_by' => Auth::user()->id,
                    'updated_at' => Carbon::now()
                ));
            $updateCutting = DB::table('cuttings')
                ->where('cuttings.id_share_line', $id)
                ->where('cuttings.id_production', $idp)
                ->where('cuttings.id_label', $idl)
                ->where('cuttings.produk_bahan_baku', $sid)
                ->whereNot('cuttings.status', 2)
                ->where('cuttings.status_sorting', $pluck_ultraviolet)
                ->update(array(
                    'status' => 1,
                    'updated_by' => Auth::user()->id,
                    'updated_at' => Carbon::now()
                ));
            if($updateSorting) {
                $historyUpdateSorting = DB::table('histories')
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
            } else if ($updateCutting) {
                $historyUpdateCutting = DB::table('histories')
                ->insert([
                    'name_history' => 'Update Cutting',
                    'content_history' => 'Update Cutting - ' . $pluck_label . ' - ' . $sid,
                    'alert_history' => 'warning',
                    'action_history' => 'edit',
                    'status' => 1,
                    'created_by' => Auth::user()->id,
                    'created_at' => Carbon::now(),
                    'updated_by' => Auth::user()->id,
                    'updated_at' => Carbon::now()
                ]);
            }
            $deletUV = DB::table('ultraviolets')
                ->where('ultraviolets.id', $zid)
                ->where('ultraviolets.id_production', $idp)
                ->where('ultraviolets.id_label', $idl)
                ->where('ultraviolets.produk_bahan_baku', $sid)
                ->delete();
            if ($deletUV) {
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

    public function by_product(Request $request, $id, $idp, $idl)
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
        $countTotalFinishUltraviolet = DB::table('ultraviolets')
                                    ->select('ultraviolets.*')
                                    ->where('ultraviolets.id_share_line',$id)
                                    ->where('ultraviolets.id_production',$idp)
                                    ->where('ultraviolets.id_label',$idl)
                                    ->where('ultraviolets.status_sorting',1)
                                    ->count();
        $countTotalRejectUltraviolet = DB::table('ultraviolets')
                                    ->select('ultraviolets.*')
                                    ->where('ultraviolets.id_share_line',$id)
                                    ->where('ultraviolets.id_production',$idp)
                                    ->where('ultraviolets.id_label',$idl)
                                    ->where('ultraviolets.status_sorting',0)
                                    ->count();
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
        $checkDataSorting = DB::table('sortings')
                                ->select('sortings.*')
                                ->where('sortings.id_share_line',$id)
                                ->where('sortings.id_production',$idp)
                                ->where('sortings.id_label',$idl)
                                ->first();
        $checkDataUltraviolet = DB::table('ultraviolets')
                                ->select('ultraviolets.*')
                                ->where('ultraviolets.id_share_line',$id)
                                ->where('ultraviolets.id_production',$idp)
                                ->where('ultraviolets.id_label',$idl)
                                ->first();
        if(!$checkDataUltraviolet) {
            return redirect()->route('ultraviolet', ['id' => $id, 'idp' => $idp, 'idl' => $idl])->with('danger','Data Ultraviolet belum terisi. Mohon isi data terlebih dahulu.');
        } else if (!$checkDataSorting) {
            return redirect()->route('sortir', ['id' => $id, 'idp' => $idp, 'idl' => $idl])->with('danger','Data Sortir belum terisi. Mohon isi data terlebih dahulu.');
        } else {
            if (!$dataUltraviolet) {
                return redirect()->route('transfer-produksi')->with('danger','Data Incoming, Transfer, Pre-Cracking, dan Cracking belum terisi. Mohon isi data terlebih dahulu.');
            } else if (!$dataShareLine) {
                return redirect()->route('share-line')->with('danger','Data Share Line belum terisi.');
            } else {
                return view('produksi/share-line/by-product', compact(
                'firstName',
                'lastName',
                'countTotalUltraviolet',
                'countTotalFinishUltraviolet',
                'countTotalRejectUltraviolet',
                'dataShareLine',
                'dataUltraviolet'
            ));
            }
        }
    }

    public function count_finish_by_product(Request $request, $id, $idp, $idl)
    {
        if ($request->ajax()) {
            $countTotalFinishUltraviolet = DB::table('ultraviolets')
                                    ->select('ultraviolets.*')
                                    ->where('ultraviolets.id_share_line',$id)
                                    ->where('ultraviolets.id_production',$idp)
                                    ->where('ultraviolets.id_label',$idl)
                                    ->where('ultraviolets.status_sorting',1)
                                    ->count();
            if ($countTotalFinishUltraviolet) {
                return json_encode(['code' => 1, 'count' => $countTotalFinishUltraviolet]);
            } else {
                return json_encode(['code' => 0, 'count' => '0']);
            }
        } else {
            return redirect()->back()->with('danger', 'Akses tidak diijinkan!');
        }
    }

    public function count_reject_by_product(Request $request, $id, $idp, $idl)
    {
        if ($request->ajax()) {
            $countTotalRejectUltraviolet = DB::table('ultraviolets')
                                    ->select('ultraviolets.*')
                                    ->where('ultraviolets.id_share_line',$id)
                                    ->where('ultraviolets.id_production',$idp)
                                    ->where('ultraviolets.id_label',$idl)
                                    ->where('ultraviolets.status_sorting',0)
                                    ->count();
            if ($countTotalRejectUltraviolet) {
                return json_encode(['code' => 1, 'count' => $countTotalRejectUltraviolet]);
            } else {
                return json_encode(['code' => 0, 'count' => '0']);
            }
        } else {
            return redirect()->back()->with('danger', 'Akses tidak diijinkan!');
        }
    }

    public function get_all_finish_by_product(Request $request, $id, $idp, $idl)
    {
        if($request->ajax()) {
            $dataFinishUltraviolet = DB::table('ultraviolets')
                ->join('users as users1', 'users1.id', 'ultraviolets.created_by')
                ->join('productions', 'productions.id', 'ultraviolets.id_production')
                ->join('share_lines', 'share_lines.id', 'ultraviolets.id_share_line')
                ->select(
                    'ultraviolets.id',
                    'ultraviolets.produk_bahan_baku',
                    'ultraviolets.ketentuan_karung',
                    'ultraviolets.sisa_hasil_berat',
                    'ultraviolets.hasil_bagi_karung',
                    'ultraviolets.label_ultraviolet',
                    'ultraviolets.label_ultraviolet_barcode',
                    'ultraviolets.created_at',
                    'users1.name as created_by'
                )
                ->where('ultraviolets.status_sorting',1)
                ->where('ultraviolets.id_share_line', $id)
                ->where('ultraviolets.id_production', $idp)
                ->where('ultraviolets.id_label', $idl);
            return Datatables::of($dataFinishUltraviolet)
                    ->addIndexColumn()
                    ->addColumn('product', function($row){
                        $dataFinishUltraviolet['id'] = $row->id;
                        $dataFinishUltraviolet['produk_bahan_baku'] = $row->produk_bahan_baku;
                        return view('components.production.by-product.finish.product', $dataFinishUltraviolet);
                    })
                    ->addColumn('label', function($row){
                        $dataFinishUltraviolet['id'] = $row->id;
                        $dataFinishUltraviolet['label_ultraviolet'] = $row->label_ultraviolet;
                        $dataFinishUltraviolet['ketentuan_karung'] = $row->ketentuan_karung;
                        $dataFinishUltraviolet['hasil_bagi_karung'] = $row->hasil_bagi_karung;
                        return view('components.production.by-product.finish.label', $dataFinishUltraviolet);
                    })
                    ->addColumn('sisa_hasil', function($row){
                        $dataFinishUltraviolet['id'] = $row->id;
                        $dataFinishUltraviolet['sisa_hasil_berat'] = $row->sisa_hasil_berat;
                        return view('components.production.by-product.finish.sisa-hasil', $dataFinishUltraviolet);
                    })
                    ->addColumn('keterangan', function($row){
                        $dataFinishUltraviolet['created_by'] = $row->created_by;
                        $dataFinishUltraviolet['created_at'] = $row->created_at;
                        return view('components.production.by-product.finish.date', $dataFinishUltraviolet);
                    })
                    ->addColumn('action', function($row){
                        $dataFinishUltraviolet['id'] = $row->id;
                        return view('components.production.by-product.finish.button-action', $dataFinishUltraviolet);
                    })
                    ->rawColumns(['product','label','sisa_hasil','keterangan','action'])
                    ->escapeColumns([])
                    ->make();
        } else {
            return redirect()->back()->with('danger', 'Akses tidak diijinkan!');
        }
    }

    public function get_all_reject_by_product(Request $request, $id, $idp, $idl)
    {
        if($request->ajax()) {
            $dataFinishUltraviolet = DB::table('ultraviolets')
                ->join('users as users1', 'users1.id', 'ultraviolets.created_by')
                ->join('productions', 'productions.id', 'ultraviolets.id_production')
                ->join('share_lines', 'share_lines.id', 'ultraviolets.id_share_line')
                ->select(
                    'ultraviolets.id',
                    'ultraviolets.produk_bahan_baku',
                    'ultraviolets.ketentuan_karung',
                    'ultraviolets.total_berat',
                    'ultraviolets.label_ultraviolet',
                    'ultraviolets.label_ultraviolet_barcode',
                    'ultraviolets.created_at',
                    'users1.name as created_by'
                )
                ->where('ultraviolets.status_sorting',0)
                ->where('ultraviolets.id_share_line', $id)
                ->where('ultraviolets.id_production', $idp)
                ->where('ultraviolets.id_label', $idl);
            return Datatables::of($dataFinishUltraviolet)
                    ->addIndexColumn()
                    ->addColumn('label', function($row){
                        $dataFinishUltraviolet['id'] = $row->id;
                        $dataFinishUltraviolet['label_ultraviolet'] = $row->label_ultraviolet;
                        //$dataFinishUltraviolet['ketentuan_karung'] = $row->ketentuan_karung;
                        return view('components.production.by-product.reject.label', $dataFinishUltraviolet);
                    })
                    ->addColumn('product', function($row){
                        $dataFinishUltraviolet['id'] = $row->id;
                        $dataFinishUltraviolet['produk_bahan_baku'] = $row->produk_bahan_baku;
                        return view('components.production.by-product.reject.product', $dataFinishUltraviolet);
                    })
                    ->addColumn('total_berat', function($row){
                        $dataFinishUltraviolet['id'] = $row->id;
                        $dataFinishUltraviolet['total_berat'] = $row->total_berat;
                        return view('components.production.by-product.reject.total-weight', $dataFinishUltraviolet);
                    })
                    /* ->addColumn('susut', function($row){
                        $dataFinishUltraviolet['id'] = $row->id;
                        return view('components.production.by-product.reject.susut', $dataFinishUltraviolet);
                    })
                    ->addColumn('keterangan', function($row){
                        $dataFinishUltraviolet['created_by'] = $row->created_by;
                        $dataFinishUltraviolet['created_at'] = $row->created_at;
                        return view('components.production.by-product.reject.date', $dataFinishUltraviolet);
                    })
                    ->addColumn('action', function($row){
                        $dataFinishUltraviolet['id'] = $row->id;
                        return view('components.production.by-product.reject.button-action', $dataFinishUltraviolet);
                    }) */
                    ->rawColumns(['label','product','total_berat'/* ,'susut','keterangan','action' */])
                    ->escapeColumns([])
                    ->make();
        } else {
            return redirect()->back()->with('danger', 'Akses tidak diijinkan!');
        }
    }
}
