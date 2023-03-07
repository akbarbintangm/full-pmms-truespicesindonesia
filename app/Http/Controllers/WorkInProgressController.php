<?php

namespace App\Http\Controllers;

use DataTables;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\View;

class WorkInProgressController extends Controller
{
    public function index()
    {
        $initialsName = Auth::user()->name;
        $name_array = explode(' ', trim($initialsName));
        $firstName = $name_array[0];
        $lastName = $name_array[count($name_array) - 1];

        return view('produksi/wip/wip-produksi', compact(
            'firstName',
            'lastName'
        ));
    }

    public function wip_spreadsheet()
    {
        $initialsName = Auth::user()->name;
        $name_array = explode(' ', trim($initialsName));
        $firstName = $name_array[0];
        $lastName = $name_array[count($name_array) - 1];

        return view('produksi/wip/wip-spreadsheet', compact(
            'firstName',
            'lastName'
        ));
    }

    public function get_count_wip(Request $request)
    {
        if ($request->ajax()) {
            $countTotalWIP = DB::table('work_in_progress')->select('work_in_progress.*')->count();
            if ($countTotalWIP) {
                return json_encode(['code' => 1, 'count' => $countTotalWIP]);
            } else {
                return json_encode(['code' => 0, 'count' => '0']);
            }
        } else {
            return redirect()->back()->with('danger', 'Akses tidak diijinkan!');
        }
    }

    public function get_ultraviolet_finish(Request $request)
    {
        if ($request->ajax()) {
            $term = trim($request->q);
            if (empty($term)) {
                $tags = DB::table('ultraviolets')
                    ->select('ultraviolets.*')
                    ->where('ultraviolets.status_sorting', 1)
                    ->where('ultraviolets.status_final', 1)
                    ->where('ultraviolets.status', 0)
                    ->where('ultraviolets.status_wip', 0)
                    ->whereNotIn('ultraviolets.status_ultraviolet', [94, 96, 97, 98, 99])
                    ->whereNot('ultraviolets.label_ultraviolet', null)
                    ->whereNot('ultraviolets.label_ultraviolet_barcode', null)
                    ->groupBy('ultraviolets.label_wip')
                    ->get();
                $formatted_tags = [];
                foreach ($tags as $tags) {
                    $replaceLabel = str_replace(['/'], '.', $tags->label_ultraviolet);
                    $explodedLabel = explode('.', $replaceLabel);
                    $labelUltraviolet = $explodedLabel[0].'.'.$explodedLabel[1].'.'.$explodedLabel[2].'.'.$explodedLabel[3];
                    $labelUltravioletBarcode = $explodedLabel[0].$explodedLabel[1].$explodedLabel[2].$explodedLabel[3];
                    $formatted_tags[] = ['id' => $labelUltravioletBarcode, 'text' => $labelUltraviolet];
                }

                return response()->json($formatted_tags);
            }
            $tags = DB::table('ultraviolets')
                ->select('ultraviolets.*')
                ->where('ultraviolets.status_sorting', 1)
                ->where('ultraviolets.status_final', 1)
                ->where('ultraviolets.status', 0)
                ->where('ultraviolets.status_wip', 0)
                ->whereNotIn('ultraviolets.status_ultraviolet', [94, 96, 97, 98, 99])
                ->whereNot('ultraviolets.label_ultraviolet', null)
                ->whereNot('ultraviolets.label_ultraviolet_barcode', null)
                ->where('ultraviolets.label_ultraviolet_barcode', 'LIKE', "%$term%")
                ->groupBy('ultraviolets.label_wip')
                //->where('ultraviolets.label_ultraviolet', 'LIKE', "%$term%")
                ->get();
            $formatted_tags = [];
            foreach ($tags as $tags) {
                $replaceLabel = str_replace(['/'], '.', $tags->label_ultraviolet);
                $explodedLabel = explode('.', $replaceLabel);
                $labelUltraviolet = $explodedLabel[0].'.'.$explodedLabel[1].'.'.$explodedLabel[2].'.'.$explodedLabel[3];
                $labelUltravioletBarcode = $explodedLabel[0].$explodedLabel[1].$explodedLabel[2].$explodedLabel[3];
                $formatted_tags[] = ['id' => $labelUltravioletBarcode, 'text' => $labelUltraviolet];
            }

            return response()->json($formatted_tags);
        } else {
            return redirect()->back()->with('danger', 'Akses tidak diijinkan!');
        }
    }

    public function get_detail_ultraviolet_finish(Request $request, $id)
    {
        if ($request->ajax()) {
            $term = trim($request->q);
            $check_db_number = DB::table('work_in_progress_details')
                        ->where('work_in_progress_details.label_wip', $id)
                        ->select('work_in_progress_details.no_bagian')
                        ->get();
            $check_db_shift = DB::table('work_in_progress_details')
                        ->where('work_in_progress_details.label_wip', $id)
                        ->select('work_in_progress_details.shift')
                        ->get();
            $formatted_empty = ['id' => 1, 'text' => 'Data Sudah Penuh!'];
            if (empty($term)) {
                $formatted_tags = [];
                $formatted_all_tags = [];
                $tags = DB::table('ultraviolets')
                    ->select('ultraviolets.*')
                    ->where('ultraviolets.label_wip', $id)
                    ->where('ultraviolets.status_sorting', 1)
                    ->where('ultraviolets.status_final', 1)
                    ->where('ultraviolets.status', 0)
                    //->where('ultraviolets.status_wip',0)
                    ->whereNotIn('ultraviolets.status_ultraviolet', [94, 96, 97, 98, 99])
                    ->whereNot('ultraviolets.label_ultraviolet', null)
                    ->whereNot('ultraviolets.label_ultraviolet_barcode', null)
                    ->get();
                foreach ($tags as $key => $tags) {
                    for ($data = 0; $data < $tags->hasil_bagi_karung; $data++) {
                        $newKey = $data + 1;
                        if ($tags->status_ultraviolet == 93) {
                            $getDataSHFinish = DB::table('ultraviolets')
                                //->where('ultraviolets.status', 0)
                                //->where('ultraviolets.status_wip', 0)
                                ->where('ultraviolets.no_bagian', '<', $tags->no_bagian)
                                ->where('ultraviolets.produk_bahan_baku', $tags->produk_bahan_baku)
                                ->where('ultraviolets.status_sorting', 1)
                                ->where('ultraviolets.status_final', 1)
                                //->where('ultraviolets.id_production',$tags->id_production)
                                ->where('ultraviolets.id_label', $tags->id_label)
                                ->whereIn('ultraviolets.status_ultraviolet', [93])
                                ->pluck('ultraviolets.hasil_bagi_karung')
                                ->sum();
                            if ($getDataSHFinish) {
                                $dataSHFinishBefore = $getDataSHFinish;
                            } else {
                                $dataSHFinishBefore = 0;
                            }
                            $newDataTag = $tags->label_ultraviolet.'/'.$newKey + $dataSHFinishBefore;
                        } else {
                            $newDataTag = $tags->label_ultraviolet.'/'.$newKey;
                        }
                        $replaceLabel = str_replace(['/'], '.', $tags->label_ultraviolet);
                        $explodedLabel = explode('.', $replaceLabel);
                        if (! isset($explodedLabel[6]) || ! $explodedLabel[6] || $explodedLabel[6] == null) {
                            $dataLabelBarcode = $explodedLabel[4];
                        } else {
                            $dataLabelBarcode = $explodedLabel[5];
                        }
                        $check_last_db = DB::table('work_in_progress_details')
                            ->where('work_in_progress_details.id_ultraviolet', $tags->id)
                            ->where('work_in_progress_details.label_wip', $id)
                            ->where('work_in_progress_details.no_bagian', $newKey)
                            ->first();
                        if ((! $check_last_db) || ($check_last_db === null)) {
                            $formatted_all_tags[] = ['id' => $dataLabelBarcode.'-'.$newKey.'-'.$tags->id, 'text' => $newDataTag];
                        } elseif (($check_last_db) && (strpos($check_db_number, $newKey) !== false) && (strpos($check_db_shift, $dataLabelBarcode) !== false)) {
                            unset($check_db_number[$key]);
                            unset($check_db_shift[$key]);
                            $formatted_tags[] = ['id' => $dataLabelBarcode.'-'.$newKey.'-'.$tags->id, 'text' => $newDataTag[$key]];
                        }
                    }
                }
                if ($formatted_all_tags) {
                    return response()->json($formatted_all_tags);
                } elseif ($formatted_tags) {
                    return response()->json($formatted_tags);
                } else {
                    return response()->json($formatted_empty);
                }
            }
            $tags = DB::table('ultraviolets')
                ->select('ultraviolets.*')
                ->where('ultraviolets.label_wip', $id)
                ->where('ultraviolets.status_sorting', 1)
                ->where('ultraviolets.status_final', 1)
                ->where('ultraviolets.status', 0)
                //->where('ultraviolets.status_wip',0)
                ->where('ultraviolets.label_ultraviolet_barcode', 'LIKE', "%$term%")
                ->whereNotIn('ultraviolets.status_ultraviolet', [94, 96, 97, 98, 99])
                ->whereNot('ultraviolets.label_ultraviolet', null)
                ->whereNot('ultraviolets.label_ultraviolet_barcode', null)
                //->orWhere('ultraviolets.label_ultraviolet', 'LIKE', "%$term%")
                ->first();
            $formatted_tags = [];
            $formatted_all_tags = [];
            foreach ($tags as $key => $tags) {
                for ($data = 0; $data < $tags->hasil_bagi_karung; $data++) {
                    $newKey = $data + 1;
                    if ($tags->status_ultraviolet == 93) {
                        $getDataSHFinish = DB::table('ultraviolets')
                            //->where('ultraviolets.status', 0)
                            //->where('ultraviolets.status_wip', 0)
                            ->where('ultraviolets.no_bagian', '<', $tags->no_bagian)
                            ->where('ultraviolets.produk_bahan_baku', $tags->produk_bahan_baku)
                            ->where('ultraviolets.status_sorting', 1)
                            ->where('ultraviolets.status_final', 1)
                            //->where('ultraviolets.id_production',$tags->id_production)
                            ->where('ultraviolets.id_label', $tags->id_label)
                            ->whereIn('ultraviolets.status_ultraviolet', [93])
                            ->pluck('ultraviolets.hasil_bagi_karung')
                            ->sum();
                        if ($getDataSHFinish) {
                            $dataSHFinishBefore = $getDataSHFinish;
                        } else {
                            $dataSHFinishBefore = 0;
                        }
                        $newDataTag = $tags->label_ultraviolet.'/'.$newKey + $dataSHFinishBefore;
                    } else {
                        $newDataTag = $tags->label_ultraviolet.'/'.$newKey;
                    }
                    $replaceLabel = str_replace(['/'], '.', $tags->label_ultraviolet);
                    $explodedLabel = explode('.', $replaceLabel);
                    if (! isset($explodedLabel[6]) || ! $explodedLabel[6] || $explodedLabel[6] == null) {
                        $dataLabelBarcode = $explodedLabel[4];
                    } else {
                        $dataLabelBarcode = $explodedLabel[5];
                    }
                    $check_last_db = DB::table('work_in_progress_details')
                        ->where('work_in_progress_details.id_ultraviolet', $tags->id)
                        ->where('work_in_progress_details.label_wip', $id)
                        ->where('work_in_progress_details.no_bagian', $newKey)
                        ->first();
                    if ((! $check_last_db) || ($check_last_db === null)) {
                        $formatted_all_tags[] = ['id' => $dataLabelBarcode.'-'.$newKey.'-'.$tags->id, 'text' => $newDataTag];
                    } elseif (($check_last_db) && (strpos($check_db_number, $newKey) !== false) && (strpos($check_db_shift, $dataLabelBarcode) !== false)) {
                        unset($check_db_number[$key]);
                        unset($check_db_shift[$key]);
                        $formatted_tags[] = ['id' => $dataLabelBarcode.'-'.$newKey.'-'.$tags->id, 'text' => $newDataTag[$key]];
                    }
                }
            }
            if ($formatted_all_tags) {
                return response()->json($formatted_all_tags);
            } elseif ($formatted_tags) {
                return response()->json($formatted_tags);
            } else {
                return response()->json($formatted_empty);
            }
        } else {
            return redirect()->back()->with('danger', 'Akses tidak diijinkan!');
        }
    }

    public function get_pallet_production(Request $request)
    {
        if ($request->ajax()) {
            $term = trim($request->q);
            if (empty($term)) {
                $tags = DB::table('pallet_productions')->select('pallet_productions.*')->where('pallet_productions.status', 1)->get();
                $formatted_tags = [];
                foreach ($tags as $tag) {
                    $formatted_tags[] = ['id' => $tag->id, 'text' => $tag->pallet_code_barcode];
                }

                return response()->json($formatted_tags);
            }
            $tags = DB::table('pallet_productions')
                ->select('pallet_productions.*')
                ->where('pallet_productions.status', 1)
                ->where('pallet_productions.pallet_code', 'LIKE', "%$term%")
                ->orWhere('pallet_productions.pallet_code_barcode', 'LIKE', "%$term%")
                ->whereNot('pallet_productions.status', 0)
                ->get();
            $formatted_tags = [];
            foreach ($tags as $tag) {
                $formatted_tags[] = ['id' => $tag->id, 'text' => $tag->pallet_code_barcode];
            }

            return response()->json($formatted_tags);
        } else {
            return redirect()->back()->with('danger', 'Akses tidak diijinkan!');
        }
    }

    public function get_contains_production(Request $request)
    {
        if ($request->ajax()) {
            $term = trim($request->q);
            if (empty($term)) {
                $formatted_tags = [];
                $formatted_tags[] = ['id' => 6, 'text' => '6 Karung'];
                $formatted_tags[] = ['id' => 10, 'text' => '10 Karung'];
                $formatted_tags[] = ['id' => 25, 'text' => '25 Karung'];
                $formatted_tags[] = ['id' => 50, 'text' => '50 Karung'];

                return response()->json($formatted_tags);
            }
            $formatted_tags = [];
            $formatted_tags[] = ['id' => 6, 'text' => '6 Karung'];
            $formatted_tags[] = ['id' => 10, 'text' => '10 Karung'];
            $formatted_tags[] = ['id' => 25, 'text' => '25 Karung'];
            $formatted_tags[] = ['id' => 50, 'text' => '50 Karung'];

            return response()->json($formatted_tags);
        } else {
            return redirect()->back()->with('danger', 'Akses tidak diijinkan!');
        }
    }

    public function get_wip(Request $request)
    {
        if ($request->ajax()) {
            $term = trim($request->q);
            if (empty($term)) {
                $tags = DB::table('work_in_progress')->join('pallet_productions', 'pallet_productions.id', 'work_in_progress.id_pallet_production')->select('work_in_progress.*', 'pallet_productions.pallet_code')->get();
                $formatted_tags = [];
                foreach ($tags as $tag) {
                    if ($tag->status_contains == 1) {
                        $status = 'Available';
                    } else {
                        $status = 'Full';
                    }
                    $formatted_tags[] = ['id' => $tag->id, 'text' => $tag->pallet_code.' (Status: '.$status.', Total Karung: '.$tag->total_karung.')'];
                }

                return response()->json($formatted_tags);
            }
            $tags = DB::table('work_in_progress')->join('pallet_productions', 'pallet_productions.id', 'work_in_progress.id_pallet_production')->select('work_in_progress.*', 'pallet_productions.pallet_code')->where('pallet_productions.pallet_code', 'LIKE', "%$term%")->get();
            $formatted_tags = [];
            foreach ($tags as $tag) {
                if ($tag->status_contains == 1) {
                    $status = 'Available';
                } else {
                    $status = 'Full';
                }
                $formatted_tags[] = ['id' => $tag->id, 'text' => $tag->pallet_code.' (Status: '.$status.', Total Karung: '.$tag->total_karung.')'];
            }

            return response()->json($formatted_tags);
        } else {
            return redirect()->back()->with('danger', 'Akses tidak diijinkan!');
        }
    }

    public function get_all_finish_wip(Request $request)
    {
        if ($request->ajax()) {
            $dataWIP = DB::table('work_in_progress')
                //->join('ultraviolets','ultraviolets.label_wip','work_in_progress.id_ultraviolet')
                ->join('pallet_productions', 'pallet_productions.id', 'work_in_progress.id_pallet_production')
                ->join('users as users1', 'users1.id', 'work_in_progress.created_by')
                ->select(
                    'work_in_progress.id',
                    'work_in_progress.id_ultraviolet',
                    'work_in_progress.id_pallet_production',
                    // 'ultraviolets.label_ultraviolet',
                    // 'ultraviolets.produk_bahan_baku',
                    'pallet_productions.pallet_code',
                    'work_in_progress.total_karung',
                    'work_in_progress.max_contains',
                    'work_in_progress.status_contains',
                    'work_in_progress.status',
                    'work_in_progress.created_at',
                    'users1.name as created_by'
                );

            return Datatables::of($dataWIP)
                    ->addIndexColumn()
                    ->addColumn('code_pallet', function ($row) {
                        $dataWIP['id'] = $row->id;
                        $dataWIP['pallet_code'] = $row->pallet_code;

                        return view('components.wip.code-pallet', $dataWIP);
                    })
                    ->addColumn('status_pallet', function ($row) {
                        $dataWIP['id'] = $row->id;
                        $dataWIP['status_contains'] = $row->status_contains;

                        return view('components.wip.status-pallet', $dataWIP);
                    })
                    ->addColumn('total_sack', function ($row) {
                        $dataWIP['id'] = $row->id;
                        $dataWIP['total_karung'] = $row->total_karung;

                        return view('components.wip.total-sack', $dataWIP);
                    })
                    ->addColumn('by_product', function ($row) {
                        $dataWIP['id'] = $row->id;
                        $dataWIP['pallet_code'] = $row->pallet_code;
                        $dataWIP['status_contains'] = $row->status_contains;
                        $dataWIP['total_karung'] = $row->total_karung;
                        $getDataFromUV = DB::table('ultraviolets')->where('label_wip', $row->id_ultraviolet)->select('ultraviolets.*')->first();
                        $dataWIP['produk_bahan_baku'] = $getDataFromUV->produk_bahan_baku;
                        $dataWIP['label_ultraviolet'] = $getDataFromUV->label_ultraviolet;

                        return view('components.wip.by-product', $dataWIP);
                    })
                    ->addColumn('date', function ($row) {
                        $dataWIP['created_by'] = $row->created_by;
                        $dataWIP['created_at'] = $row->created_at;

                        return view('components.wip.date', $dataWIP);
                    })
                    ->addColumn('action', function ($row) {
                        $dataWIP['id'] = $row->id;
                        $dataWIP['pallet_code'] = $row->pallet_code;
                        $dataWIP['status_contains'] = $row->status_contains;
                        $dataWIP['total_karung'] = $row->total_karung;
                        $dataWIP['max_contains'] = $row->max_contains;
                        $dataWIP['id_ultraviolet'] = $row->id_ultraviolet;
                        $getDataFromUV = DB::table('ultraviolets')->where('label_wip', $row->id_ultraviolet)->select('ultraviolets.*')->first();
                        $dataWIP['produk_bahan_baku'] = $getDataFromUV->produk_bahan_baku;
                        $dataWIP['label_ultraviolet'] = $getDataFromUV->label_ultraviolet;

                        return view('components.wip.button-action', $dataWIP);
                    })
                    ->rawColumns(['code_pallet', 'status_pallet', 'total_sack', 'by_product', 'date', 'action'])
                    ->escapeColumns([])
                    ->make();
        } else {
            return redirect()->back()->with('danger', 'Akses tidak diijinkan!');
        }
    }

    public function get_detail_finish_wip(Request $request, $id)
    {
        if ($request->ajax()) {
            $dataDetailWIP = DB::table('work_in_progress_details')
                ->join('work_in_progress', 'work_in_progress.id', 'work_in_progress_details.id_work_in_progress')
                ->join('ultraviolets', 'ultraviolets.id', 'work_in_progress_details.id_ultraviolet')
                ->join('pallet_productions', 'pallet_productions.id', 'work_in_progress_details.id_pallet_production')
                ->join('users as users1', 'users1.id', 'work_in_progress_details.created_by')
                ->select(
                    'work_in_progress_details.id',
                    'work_in_progress_details.id_ultraviolet',
                    'work_in_progress_details.id_pallet_production',
                    'work_in_progress_details.id_work_in_progress',
                    'ultraviolets.id_label',
                    'ultraviolets.label_ultraviolet',
                    'ultraviolets.status_ultraviolet',
                    'ultraviolets.produk_bahan_baku',
                    'ultraviolets.ketentuan_karung',
                    'pallet_productions.pallet_code',
                    'work_in_progress_details.no_bagian',
                    'work_in_progress_details.sampel',
                    'work_in_progress_details.hasil_sampel',
                    'work_in_progress_details.status',
                    'work_in_progress_details.created_at',
                    'work_in_progress.status_contains',
                    'users1.name as created_by'
                )->where('work_in_progress_details.id_work_in_progress', $id)
                ->where('work_in_progress.id', $id)
                ->get();
            $dataSelectedDetailWIP = [];
            foreach ($dataDetailWIP as $key => $dataDetailWIP) {
                /* if($dataDetailWIP->status == 1) {
                    $status = '<span class="badge badge-danger">Tidak Lolos UV</span>';
                } else if($dataDetailWIP->status == 0) {
                    $status = '<span class="badge badge-success">Lolos UV</span>';
                } */
                $dataReturnDetailWIP['id'] = $dataDetailWIP->id;
                $dataReturnDetailWIP['id_work_in_progress'] = $dataDetailWIP->id_work_in_progress;
                $dataReturnDetailWIP['number'] = $dataDetailWIP->no_bagian;
                if ($dataDetailWIP->status_ultraviolet == 93) {
                    $dataReturnDetailWIP['label'] = $dataDetailWIP->label_ultraviolet.'/'.$key + 1;
                } else {
                    $dataReturnDetailWIP['label'] = $dataDetailWIP->label_ultraviolet.'/'.$dataDetailWIP->no_bagian;
                }
                $dataReturnDetailWIP['total_sack'] = $dataDetailWIP->ketentuan_karung;
                $dataReturnDetailWIP['sample'] = $dataDetailWIP->sampel;
                $dataReturnDetailWIP['total_sample'] = $dataDetailWIP->hasil_sampel;
                $dataReturnDetailWIP['status'] = $dataDetailWIP->status;
                $number = View::make('components.wip.detail.number', $dataReturnDetailWIP);
                $label = View::make('components.wip.detail.label', $dataReturnDetailWIP);
                $berat_karung = View::make('components.wip.detail.ketentuan-karung', $dataReturnDetailWIP);
                $berat_sampel = View::make('components.wip.detail.sampel', $dataReturnDetailWIP);
                $hasil_sampel = View::make('components.wip.detail.hasil-sampel', $dataReturnDetailWIP);
                $status = View::make('components.wip.detail.status', $dataReturnDetailWIP);
                $save = View::make('components.wip.detail.button-save', $dataReturnDetailWIP);
                $reset = View::make('components.wip.detail.button-reset', $dataReturnDetailWIP);
                array_push($dataSelectedDetailWIP, [
                    'number' => $key + 1,
                    'label' => "$label",
                    'berat_karung' => "$berat_karung",
                    'berat_sampel' => "$berat_sampel",
                    'hasil_sampel' => "$hasil_sampel",
                    'status' => "$status",
                    'save' => "$save",
                    'reset' => "$reset",
                    'code' => 1,
                ]);
            }
            $dataWIP = DB::table('work_in_progress')
                ->join('pallet_productions', 'pallet_productions.id', 'work_in_progress.id_pallet_production')
                ->select(
                    'work_in_progress.id',
                    'work_in_progress.id_ultraviolet',
                    'work_in_progress.id_pallet_production',
                    'pallet_productions.pallet_code',
                    'work_in_progress.total_karung',
                    'work_in_progress.max_contains',
                    'work_in_progress.status_contains',
                    'work_in_progress.status',
                    'work_in_progress.created_at'
                )
                ->where('work_in_progress.id', $id)
                ->first();
            if ($dataWIP->status_contains == 0) {
                $status = 'Full';
                $statusColor = 'danger';
            } else {
                $status = 'Avalaible';
                $statusColor = 'success';
            }

            return json_encode([
                'code' => 1,
                'pallet' => $dataWIP->pallet_code,
                'max_contains' => $dataWIP->max_contains,
                'status_contains' => $status,
                'status_color' => $statusColor,
                'table' => $dataSelectedDetailWIP,
            ]);
        } else {
            return redirect()->back()->with('danger', 'Akses tidak diijinkan!');
        }
    }

    public function store(Request $request)
    {
        if ($request->ajax()) {
            $labelUltraviolet = $request['label_ultraviolet'];
            $palletProduction = $request['pallet_production'];
            $containsProduction = $request['contains_production'];
            $labelDetailUltraviolet = $request['label_detail_ultraviolet'];
            $implodedDetailUltraviolet = implode($labelDetailUltraviolet);
            $calcDetailUltraviolet = count($labelDetailUltraviolet);
            $getPalletProduction = DB::table('pallet_productions')
                ->where('pallet_productions.id', $palletProduction)
                ->pluck('pallet_productions.pallet_code')
                ->first();
            $maxTotalContains = $containsProduction;
            if ($calcDetailUltraviolet >= $maxTotalContains || $calcDetailUltraviolet == $maxTotalContains) {
                $statusContains = 0;
            } else {
                $statusContains = 1;
            }
            $addWIP = DB::table('work_in_progress')
                ->insertGetId([
                    'id_pallet_production' => $palletProduction,
                    'id_ultraviolet' => $labelUltraviolet,
                    'total_karung' => $calcDetailUltraviolet,
                    'max_contains' => $containsProduction,
                    'status_contains' => $statusContains,
                    'status' => 0,
                    'created_by' => Auth::user()->id,
                    'created_at' => Carbon::now(),
                    'updated_by' => Auth::user()->id,
                    'updated_at' => Carbon::now(),
                ]);
            foreach ($labelDetailUltraviolet as $key => $labelDetailUltraviolet) {
                $explodedDetailUltraviolet = explode('-', $labelDetailUltraviolet);
                $newKey = $key + 1;
                $dataDetailWIP[] = [
                    'id_work_in_progress' => $addWIP,
                    'id_pallet_production' => $palletProduction,
                    'id_ultraviolet' => $explodedDetailUltraviolet[2],
                    'label_wip' => $labelUltraviolet,
                    'shift' => $explodedDetailUltraviolet[0],
                    'no_bagian' => $explodedDetailUltraviolet[1],
                    'status' => 0,
                    'created_by' => Auth::user()->id,
                    'created_at' => Carbon::now(),
                    'updated_by' => Auth::user()->id,
                    'updated_at' => Carbon::now(),
                ];
            }
            $addDetailWIP = DB::table('work_in_progress_details')->insert($dataDetailWIP);
            if ($addWIP && $addDetailWIP) {
                $updatePallet = DB::table('pallet_productions')
                    ->where('pallet_productions.id', $palletProduction)
                    ->update([
                        'status' => 0,
                        'updated_by' => Auth::user()->id,
                        'updated_at' => Carbon::now(),
                    ]);
                $addWIPHistories = DB::table('histories')
                    ->insert([
                        'name_history' => 'Add WIP',
                        'content_history' => 'Tambah WIP pada Pallet '.$getPalletProduction.', dengan Label: '.$labelUltraviolet,
                        'alert_history' => 'success',
                        'action_history' => 'plus',
                        'status' => 1,
                        'created_by' => Auth::user()->id,
                        'created_at' => Carbon::now(),
                        'updated_by' => Auth::user()->id,
                        'updated_at' => Carbon::now(),
                    ]);
                $getDataDetail = DB::table('work_in_progress_details')
                    ->where('id_work_in_progress', $addWIP)
                    ->where('id_pallet_production', $palletProduction)
                    ->where('label_wip', $labelUltraviolet)
                    ->select('work_in_progress_details.*')
                    ->get();
                foreach ($getDataDetail as $key => $getDataDetail) {
                    $getLabelUltraviolet = DB::table('ultraviolets')
                        ->where('id', $getDataDetail->id_ultraviolet)
                        ->pluck('label_ultraviolet')
                        ->first();
                    $getTotalOfEachLabel = DB::table('ultraviolets')
                        ->where('id', $getDataDetail->id_ultraviolet)
                        ->pluck('hasil_bagi_karung')
                        ->first();
                    $getTotalofMaxWIP = DB::table('work_in_progress_details')
                        ->where('id_ultraviolet', $getDataDetail->id_ultraviolet)
                        ->pluck('no_bagian')
                        ->max();
                    if ($getTotalofMaxWIP == $getTotalOfEachLabel) {
                        $updateUltraviolets = DB::table('ultraviolets')
                            ->where('id', $getDataDetail->id_ultraviolet)
                            ->update([
                                'status' => 1,
                                'status_wip' => 1,
                                'updated_by' => Auth::user()->id,
                                'updated_at' => Carbon::now(),
                            ]);
                        $updateUltravioletHistories = DB::table('histories')
                            ->insert([
                                'name_history' => 'Update Ultraviolets',
                                'content_history' => 'Update Ultraviolets, dengan Label: '.$getLabelUltraviolet,
                                'alert_history' => 'success',
                                'action_history' => 'plus',
                                'status' => 1,
                                'created_by' => Auth::user()->id,
                                'created_at' => Carbon::now(),
                                'updated_by' => Auth::user()->id,
                                'updated_at' => Carbon::now(),
                            ]);
                    } elseif ($getTotalofMaxWIP <= $getTotalOfEachLabel) {
                        $updateUltraviolets = DB::table('ultraviolets')
                            ->where('id', $getDataDetail->id_ultraviolet)
                            ->update([
                                'status' => 0,
                                'status_wip' => 1,
                                'updated_by' => Auth::user()->id,
                                'updated_at' => Carbon::now(),
                            ]);
                        $updateUltravioletHistories = DB::table('histories')
                            ->insert([
                                'name_history' => 'Update Ultraviolets',
                                'content_history' => 'Update Ultraviolets, dengan Label: '.$getLabelUltraviolet,
                                'alert_history' => 'success',
                                'action_history' => 'plus',
                                'status' => 1,
                                'created_by' => Auth::user()->id,
                                'created_at' => Carbon::now(),
                                'updated_by' => Auth::user()->id,
                                'updated_at' => Carbon::now(),
                            ]);
                    }
                }
                /* if ($updateUltraviolets) {
                    return json_encode(['code'=>1,'message'=>'Simpan karung pada Label yang dipilih berhasil disimpan.']);
                } else {
                    return json_encode(['code'=>0,'message'=>'Simpan karung pada Label yang dipilih gagal disimpan, mohon ulang.']);
                } */
                return json_encode(['code' => 1, 'message' => 'Simpan karung pada Label yang dipilih berhasil disimpan.']);
            } else {
                return json_encode(['code' => 0, 'message' => 'Simpan karung pada Label yang dipilih gagal disimpan, mohon ulang.']);
            }
        } else {
            return redirect()->back()->with('danger', 'Akses tidak diijinkan!');
        }
    }

    public function update(Request $request, $id)
    {
        if ($request->ajax()) {
            $labelDetailUltraviolet = $request['label_detail_ultraviolet'];
            $implodedDetailUltraviolet = implode($labelDetailUltraviolet);
            $calcDetailUltraviolet = count($labelDetailUltraviolet);
            $labelUltraviolet = DB::table('work_in_progress')
                ->where('work_in_progress.id', $id)
                ->pluck('work_in_progress.id_ultraviolet')
                ->first();
            $getPalletWIP = DB::table('work_in_progress')
                ->where('work_in_progress.id', $id)
                ->pluck('work_in_progress.id_pallet_production')
                ->first();
            $getMaxContainsWIP = DB::table('work_in_progress')
                ->where('work_in_progress.id', $id)
                ->pluck('work_in_progress.max_contains')
                ->first();
            $getMaxSackWIP = DB::table('work_in_progress')
                ->where('work_in_progress.id', $id)
                ->pluck('work_in_progress.total_karung')
                ->first();
            $getPalletProduction = DB::table('pallet_productions')
                ->where('pallet_productions.id', $getPalletWIP)
                ->pluck('pallet_productions.pallet_code')
                ->first();
            $getLabelUltraviolet = DB::table('ultraviolets')
                ->where('ultraviolets.label_wip', $labelUltraviolet)
                ->pluck('ultraviolets.label_ultraviolet')
                ->first();
            $maxTotalContains = $getMaxContainsWIP - $getMaxSackWIP;
            $newCalcDetailUltraviolet = $calcDetailUltraviolet + $getMaxSackWIP;
            if ($calcDetailUltraviolet >= $maxTotalContains || $calcDetailUltraviolet == $maxTotalContains) {
                $statusContains = 0;
            } else {
                $statusContains = 1;
            }
            $addSackInWIP = DB::table('work_in_progress')
                ->where('work_in_progress.id', $id)
                ->where('work_in_progress.id_ultraviolet', $labelUltraviolet)
                ->update([
                    'total_karung' => $newCalcDetailUltraviolet,
                    'status_contains' => $statusContains,
                    'updated_by' => Auth::user()->id,
                    'updated_at' => Carbon::now(),
                ]);
            $getLastIDWIPD = DB::table('work_in_progress_details')
                ->where('work_in_progress_details.id_work_in_progress', $id)
                ->where('work_in_progress_details.label_wip', $labelUltraviolet)
                ->where('work_in_progress_details.label_wip', $labelUltraviolet)
                ->where('work_in_progress_details.id_pallet_production', $getPalletWIP)
                ->latest('work_in_progress_details.no_bagian')
                ->pluck('work_in_progress_details.no_bagian')
                ->first();
            foreach ($labelDetailUltraviolet as $key => $labelDetailUltraviolet) {
                $newKey = $getLastIDWIPD + $key + 1;
                $explodedDetailUltraviolet = explode('-', $labelDetailUltraviolet);
                $dataDetailWIP[] = [
                    'id_work_in_progress' => $id,
                    'id_pallet_production' => $getPalletWIP,
                    'id_ultraviolet' => $explodedDetailUltraviolet[2],
                    'label_wip' => $labelUltraviolet,
                    'shift' => $explodedDetailUltraviolet[0],
                    'no_bagian' => $explodedDetailUltraviolet[1],
                    'status' => 0,
                    'created_by' => Auth::user()->id,
                    'created_at' => Carbon::now(),
                    'updated_by' => Auth::user()->id,
                    'updated_at' => Carbon::now(),
                ];
            }
            $addDetailWIP = DB::table('work_in_progress_details')->insert($dataDetailWIP);
            if ($addSackInWIP && $addDetailWIP) {
                $updatePallet = DB::table('pallet_productions')
                    ->where('pallet_productions.id', $getPalletWIP)
                    ->update([
                        'status' => 0,
                        'updated_by' => Auth::user()->id,
                        'updated_at' => Carbon::now(),
                    ]);
                $addWIPHistories = DB::table('histories')
                    ->insert([
                        'name_history' => 'Add Sack In WIP',
                        'content_history' => 'Tambah Sak di WIP pada Pallet '.$getPalletProduction.', dengan Label: '.$getLabelUltraviolet,
                        'alert_history' => 'success',
                        'action_history' => 'plus',
                        'status' => 1,
                        'created_by' => Auth::user()->id,
                        'created_at' => Carbon::now(),
                        'updated_by' => Auth::user()->id,
                        'updated_at' => Carbon::now(),
                    ]);
                $getDataDetail = DB::table('work_in_progress_details')
                    ->where('id_work_in_progress', $id)
                    ->where('id_pallet_production', $getPalletWIP)
                    ->where('label_wip', $labelUltraviolet)
                    ->select('work_in_progress_details.*')
                    ->get();
                foreach ($getDataDetail as $key => $getDataDetail) {
                    $getLabelUltraviolet = DB::table('ultraviolets')
                        ->where('id', $getDataDetail->id_ultraviolet)
                        ->pluck('label_ultraviolet')
                        ->first();
                    $getTotalOfEachLabel = DB::table('ultraviolets')
                        ->where('id', $getDataDetail->id_ultraviolet)
                        ->pluck('hasil_bagi_karung')
                        ->first();
                    $getTotalofMaxWIP = DB::table('work_in_progress_details')
                        ->where('id_ultraviolet', $getDataDetail->id_ultraviolet)
                        ->pluck('no_bagian')
                        ->max();
                    if ($getTotalofMaxWIP == $getTotalOfEachLabel) {
                        $updateUltraviolets = DB::table('ultraviolets')
                            ->where('id', $getDataDetail->id_ultraviolet)
                            ->update([
                                'status' => 1,
                                'status_wip' => 1,
                                'updated_by' => Auth::user()->id,
                                'updated_at' => Carbon::now(),
                            ]);
                        $updateUltravioletHistories = DB::table('histories')
                            ->insert([
                                'name_history' => 'Update Ultraviolets',
                                'content_history' => 'Update Ultraviolets, dengan Label: '.$getLabelUltraviolet,
                                'alert_history' => 'success',
                                'action_history' => 'plus',
                                'status' => 1,
                                'created_by' => Auth::user()->id,
                                'created_at' => Carbon::now(),
                                'updated_by' => Auth::user()->id,
                                'updated_at' => Carbon::now(),
                            ]);
                    } elseif ($getTotalofMaxWIP <= $getTotalOfEachLabel) {
                        $updateUltraviolets = DB::table('ultraviolets')
                            ->where('id', $getDataDetail->id_ultraviolet)
                            ->update([
                                'status' => 0,
                                'status_wip' => 1,
                                'updated_by' => Auth::user()->id,
                                'updated_at' => Carbon::now(),
                            ]);
                        $updateUltravioletHistories = DB::table('histories')
                            ->insert([
                                'name_history' => 'Update Ultraviolets',
                                'content_history' => 'Update Ultraviolets, dengan Label: '.$getLabelUltraviolet,
                                'alert_history' => 'success',
                                'action_history' => 'plus',
                                'status' => 1,
                                'created_by' => Auth::user()->id,
                                'created_at' => Carbon::now(),
                                'updated_by' => Auth::user()->id,
                                'updated_at' => Carbon::now(),
                            ]);
                    }
                }
                /* if ($updateUltraviolets) {
                    return json_encode(['code'=>1,'message'=>'Simpan karung pada Label yang dipilih berhasil disimpan.']);
                } else {
                    return json_encode(['code'=>0,'message'=>'Simpan karung pada Label yang dipilih gagal disimpan, mohon ulang.']);
                } */
                return json_encode(['code' => 1, 'message' => 'Simpan karung pada Label yang dipilih berhasil disimpan.']);
            } else {
                return json_encode(['code' => 0, 'message' => 'Simpan karung pada Label yang dipilih gagal disimpan, mohon ulang.']);
            }
        } else {
            return redirect()->back()->with('danger', 'Akses tidak diijinkan!');
        }
    }

    public function destroy(Request $request, $id)
    {
        if ($request->ajax()) {
            $dataWIP = DB::table('work_in_progress')
                ->join('ultraviolets', 'ultraviolets.label_wip', 'work_in_progress.id_ultraviolet')
                ->join('pallet_productions', 'pallet_productions.id', 'work_in_progress.id_pallet_production')
                ->select(
                    'work_in_progress.id',
                    'work_in_progress.id_ultraviolet',
                    'work_in_progress.id_pallet_production',
                    'ultraviolets.label_ultraviolet',
                    'ultraviolets.produk_bahan_baku',
                    'pallet_productions.pallet_code'
                )
                ->where('work_in_progress.id', $id)
                ->first();
            $getIDPalletProduction = $dataWIP->id_pallet_production;
            $getIDLabelUltraviolet = $dataWIP->id_ultraviolet;
            if ($dataWIP) {
                $deleteDataWIP = DB::table('work_in_progress')
                    ->where('work_in_progress.id', $id)
                    ->delete();
                $deleteDataDetailWIP = DB::table('work_in_progress_details')
                    ->where('work_in_progress_details.id_work_in_progress', $id)
                    ->delete();
                if ($deleteDataWIP && $deleteDataDetailWIP) {
                    $getPalletProduction = DB::table('pallet_productions')
                        ->where('pallet_productions.id', $getIDPalletProduction)
                        ->pluck('pallet_productions.pallet_code')
                        ->first();
                    $getLabelUltraviolet = DB::table('ultraviolets')
                        ->where('ultraviolets.label_wip', $getIDLabelUltraviolet)
                        ->pluck('ultraviolets.label_ultraviolet')
                        ->first();
                    $deleteWIPHistories = DB::table('histories')
                        ->insert([
                            'name_history' => 'Delete WIP',
                            'content_history' => 'Hapus WIP pada Pallet '.$getPalletProduction.', dengan Label: '.$getLabelUltraviolet,
                            'alert_history' => 'danger',
                            'action_history' => 'trash',
                            'status' => 1,
                            'created_by' => Auth::user()->id,
                            'created_at' => Carbon::now(),
                            'updated_by' => Auth::user()->id,
                            'updated_at' => Carbon::now(),
                        ]);
                    $checkWIP = DB::table('work_in_progress')
                        ->where('work_in_progress.id_ultraviolet', $getIDLabelUltraviolet)
                        ->select('work_in_progress.*')
                        ->first();
                    $checkDetailWIP = DB::table('work_in_progress_details')
                        ->where('work_in_progress_details.id_ultraviolet', $getIDLabelUltraviolet)
                        ->select('work_in_progress_details.*')
                        ->first();
                    if (! $checkWIP || ! $checkDetailWIP) {
                        $updateUltraviolets = DB::table('ultraviolets')
                            ->where('ultraviolets.label_wip', $getIDLabelUltraviolet)
                            ->update([
                                'status' => 0,
                                'status_wip' => 0,
                                'updated_by' => Auth::user()->id,
                                'updated_at' => Carbon::now(),
                            ]);
                        $updatePallet = DB::table('pallet_productions')
                            ->where('pallet_productions.id', $getIDPalletProduction)
                            ->update([
                                'status' => 1,
                                'updated_by' => Auth::user()->id,
                                'updated_at' => Carbon::now(),
                            ]);
                        if ($updateUltraviolets && $updatePallet) {
                            $updatePalletHistories = DB::table('histories')
                                ->insert([
                                    'name_history' => 'Update Pallet Production',
                                    'content_history' => 'Update Pallet Produksi, dengan Code: '.$getPalletProduction,
                                    'alert_history' => 'warning',
                                    'action_history' => 'edit',
                                    'status' => 1,
                                    'created_by' => Auth::user()->id,
                                    'created_at' => Carbon::now(),
                                    'updated_by' => Auth::user()->id,
                                    'updated_at' => Carbon::now(),
                                ]);
                            $updateUltravioletHistories = DB::table('histories')
                                ->insert([
                                    'name_history' => 'Update Ultraviolets',
                                    'content_history' => 'Update Ultraviolets, dengan Label: '.$getLabelUltraviolet,
                                    'alert_history' => 'warning',
                                    'action_history' => 'edit',
                                    'status' => 1,
                                    'created_by' => Auth::user()->id,
                                    'created_at' => Carbon::now(),
                                    'updated_by' => Auth::user()->id,
                                    'updated_at' => Carbon::now(),
                                ]);

                            return json_encode(['code' => 1, 'message' => 'Hapus karung pada Label yang dipilih berhasil.']);
                        } else {
                            return json_encode(['code' => 0, 'message' => 'Hapus karung pada Label yang dipilih gagal, harap coba lagi.']);
                        }
                    } elseif ($checkWIP || $checkDetailWIP) {
                        $updateUltraviolets = DB::table('ultraviolets')
                            ->where('ultraviolets.label_wip', $getIDLabelUltraviolet)
                            ->update([
                                'status' => 0,
                                'updated_by' => Auth::user()->id,
                                'updated_at' => Carbon::now(),
                            ]);
                        $updatePallet = DB::table('pallet_productions')
                            ->where('pallet_productions.id', $getIDPalletProduction)
                            ->update([
                                'status' => 1,
                                'updated_by' => Auth::user()->id,
                                'updated_at' => Carbon::now(),
                            ]);
                        if ($updatePallet) {
                            $updatePalletHistories = DB::table('histories')
                                ->insert([
                                    'name_history' => 'Update Pallet Production',
                                    'content_history' => 'Update Pallet Produksi, dengan Code: '.$getPalletProduction,
                                    'alert_history' => 'warning',
                                    'action_history' => 'edit',
                                    'status' => 1,
                                    'created_by' => Auth::user()->id,
                                    'created_at' => Carbon::now(),
                                    'updated_by' => Auth::user()->id,
                                    'updated_at' => Carbon::now(),
                                ]);
                            $updateUltravioletHistories = DB::table('histories')
                                ->insert([
                                    'name_history' => 'Update Ultraviolets',
                                    'content_history' => 'Update Ultraviolets, dengan Label: '.$getLabelUltraviolet,
                                    'alert_history' => 'warning',
                                    'action_history' => 'edit',
                                    'status' => 1,
                                    'created_by' => Auth::user()->id,
                                    'created_at' => Carbon::now(),
                                    'updated_by' => Auth::user()->id,
                                    'updated_at' => Carbon::now(),
                                ]);

                            return json_encode(['code' => 1, 'message' => 'Hapus karung pada Label yang dipilih berhasil.']);
                        } else {
                            return json_encode(['code' => 0, 'message' => 'Hapus karung pada Label yang dipilih gagal, harap coba lagi.']);
                        }
                    }
                } else {
                    return json_encode(['code' => 0, 'message' => 'Hapus karung pada Label yang dipilih gagal, harap coba lagi.']);
                }
            }
        } else {
            return redirect()->back()->with('danger', 'Akses tidak diijinkan!');
        }
    }

    public function update_detail(Request $request, $id, $sid)
    {
        if ($request->ajax()) {
            $dataDetailWIP = DB::table('work_in_progress_details')
                ->join('work_in_progress', 'work_in_progress.id', 'work_in_progress_details.id_work_in_progress')
                ->join('ultraviolets', 'ultraviolets.id', 'work_in_progress_details.id_ultraviolet')
                ->join('pallet_productions', 'pallet_productions.id', 'work_in_progress_details.id_pallet_production')
                ->select(
                    'work_in_progress_details.id',
                    'work_in_progress_details.id_ultraviolet',
                    'work_in_progress_details.id_pallet_production',
                    'work_in_progress_details.id_work_in_progress',
                    'ultraviolets.label_ultraviolet',
                    'ultraviolets.produk_bahan_baku',
                    'ultraviolets.ketentuan_karung',
                    'pallet_productions.pallet_code',
                    'work_in_progress_details.no_bagian',
                    'work_in_progress_details.sampel',
                    'work_in_progress_details.hasil_sampel',
                    'work_in_progress_details.status',
                    'work_in_progress_details.created_at',
                    'work_in_progress.status_contains'
                )->where('work_in_progress_details.id', $id)
                ->where('work_in_progress_details.no_bagian', $sid)
                ->first();
            if ($dataDetailWIP) {
                //$totalSelectedSack = $request['total_sack'];
                $sampleWeight = $request['sample_weight'];
                $totalSampleWeight = $dataDetailWIP->ketentuan_karung - $sampleWeight;
                $updateDetailWIPForSample = DB::table('work_in_progress_details')
                    ->where('work_in_progress_details.id', $id)
                    ->where('work_in_progress_details.no_bagian', $sid)
                    ->where('work_in_progress_details.id_work_in_progress', $dataDetailWIP->id_work_in_progress)
                    ->where('work_in_progress_details.id_ultraviolet', $dataDetailWIP->id_ultraviolet)
                    ->where('work_in_progress_details.id_pallet_production', $dataDetailWIP->id_pallet_production)
                    ->update([
                        'sampel' => $sampleWeight,
                        'hasil_sampel' => $totalSampleWeight,
                        'updated_by' => Auth::user()->id,
                        'updated_at' => Carbon::now(),
                    ]);
                if ($updateDetailWIPForSample) {
                    $updateDetailPalletHistories = DB::table('histories')
                        ->insert([
                            'name_history' => 'Update Detail Pallet Production',
                            'content_history' => 'Update Detail Pallet Produksi, dengan Code: '.$dataDetailWIP->pallet_code.' - '.$dataDetailWIP->label_ultraviolet.'/'.$dataDetailWIP->no_bagian,
                            'alert_history' => 'warning',
                            'action_history' => 'edit',
                            'status' => 1,
                            'created_by' => Auth::user()->id,
                            'created_at' => Carbon::now(),
                            'updated_by' => Auth::user()->id,
                            'updated_at' => Carbon::now(),
                        ]);

                    return json_encode(['code' => 1, 'message' => 'Update Detail karung pada Label berhasil, '.$dataDetailWIP->pallet_code.' - '.$dataDetailWIP->label_ultraviolet.'/'.$dataDetailWIP->no_bagian]);
                } else {
                    return json_encode(['code' => 0, 'message' => 'Update Detail karung pada Label yang dipilih gagal, harap coba lagi.']);
                }
            } else {
                return json_encode(['code' => 0, 'message' => 'Data karung pada Label yang dipilih gagal, harap coba lagi.']);
            }
        } else {
            return redirect()->back()->with('danger', 'Akses tidak diijinkan!');
        }
    }

    public function reset_detail(Request $request, $id, $sid)
    {
        if ($request->ajax()) {
            $dataDetailWIP = DB::table('work_in_progress_details')
                ->join('work_in_progress', 'work_in_progress.id', 'work_in_progress_details.id_work_in_progress')
                ->join('ultraviolets', 'ultraviolets.id', 'work_in_progress_details.id_ultraviolet')
                ->join('pallet_productions', 'pallet_productions.id', 'work_in_progress_details.id_pallet_production')
                ->select(
                    'work_in_progress_details.id',
                    'work_in_progress_details.id_ultraviolet',
                    'work_in_progress_details.id_pallet_production',
                    'work_in_progress_details.id_work_in_progress',
                    'ultraviolets.label_ultraviolet',
                    'ultraviolets.produk_bahan_baku',
                    'ultraviolets.ketentuan_karung',
                    'pallet_productions.pallet_code',
                    'work_in_progress_details.no_bagian',
                    'work_in_progress_details.sampel',
                    'work_in_progress_details.hasil_sampel',
                    'work_in_progress_details.status',
                    'work_in_progress_details.created_at',
                    'work_in_progress.status_contains'
                )->where('work_in_progress_details.id', $id)
                ->where('work_in_progress_details.no_bagian', $sid)
                ->first();
            if ($dataDetailWIP) {
                $updateDetailWIPForSample = DB::table('work_in_progress_details')
                    ->where('work_in_progress_details.id', $id)
                    ->where('work_in_progress_details.no_bagian', $sid)
                    ->where('work_in_progress_details.id_work_in_progress', $dataDetailWIP->id_work_in_progress)
                    ->where('work_in_progress_details.id_ultraviolet', $dataDetailWIP->id_ultraviolet)
                    ->where('work_in_progress_details.id_pallet_production', $dataDetailWIP->id_pallet_production)
                    ->update([
                        'sampel' => '',
                        'hasil_sampel' => '',
                        'updated_by' => Auth::user()->id,
                        'updated_at' => Carbon::now(),
                    ]);
                if ($updateDetailWIPForSample) {
                    $updateDetailPalletHistories = DB::table('histories')
                        ->insert([
                            'name_history' => 'Reset Detail Pallet Production',
                            'content_history' => 'Reset Detail Pallet Produksi, dengan Code: '.$dataDetailWIP->pallet_code.' - '.$dataDetailWIP->label_ultraviolet.'/'.$dataDetailWIP->no_bagian,
                            'alert_history' => 'warning',
                            'action_history' => 'edit',
                            'status' => 1,
                            'created_by' => Auth::user()->id,
                            'created_at' => Carbon::now(),
                            'updated_by' => Auth::user()->id,
                            'updated_at' => Carbon::now(),
                        ]);

                    return json_encode(['code' => 1, 'message' => 'Reset Detail karung pada Label berhasil, '.$dataDetailWIP->pallet_code.' - '.$dataDetailWIP->label_ultraviolet.'/'.$dataDetailWIP->no_bagian]);
                } else {
                    return json_encode(['code' => 0, 'message' => 'Reset Detail karung pada Label yang dipilih gagal, harap coba lagi.']);
                }
            } else {
                return json_encode(['code' => 0, 'message' => 'Data karung pada Label yang dipilih gagal, harap coba lagi.']);
            }
        } else {
            return redirect()->back()->with('danger', 'Akses tidak diijinkan!');
        }
    }
}
