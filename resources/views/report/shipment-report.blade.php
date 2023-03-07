<!DOCTYPE html>
<html class="js" lang="zxx">

<head>
    <base href="{{ url('/') }}">
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1, shrink-to-fit=no" name="viewport">
    {{-- CSRF Token --}}
    <meta content="{{ csrf_token() }}" name="csrf-token">
    <title>{{ config('app.name', 'TruSpices Indonesia') }}</title>
    {{-- <title>TruSpices Indonesia</title> --}}
    {{-- <link rel="shortcut icon" href="{{ asset('lib/images/logo-full.png') }}"> --}}
    {{-- Fonts --}}
    <link href="//fonts.gstatic.com" rel="dns-prefetch">
    <link href="https://fonts.googleapis.com/css?family=Nunito" rel="stylesheet">
    {{-- StyleSheets --}}
    {{-- <link rel="stylesheet" href="{{ asset('lib/css/dashlite-dashboard/dashlite.css?ver=2.9.1') }}">
    <link id="skin-default" rel="stylesheet" href="{{ asset('lib/css/dashlite-dashboard/theme.css?ver=2.9.1') }}">
    <link rel="stylesheet" href="{{ asset('lib/css/main.css') }}"> --}}
</head>

<body class="bg-white p-1">
    <div class="table-responsive my-5 px-5">
        <table class="table-borderless">
            <thead class="text-left">
                <tr>
                    <td colspan="5"></td>
                </tr>
                <tr>
                    <td colspan="5"></td>
                </tr>
                <tr>
                    <td colspan="5"></td>
                </tr>
                <tr>
                    <td colspan="5"></td>
                </tr>
                <tr>
                    <th align="center" colspan="3" style="border: 1px solid #000000">WAREHOUSE</th>
                    <td align="center" colspan="4" style="font-style: bold; border: 1px solid #000000">FORM</td>
                    <td align="center" colspan="4" style="font-style: bold; border: 1px solid #000000"></td>
                </tr>
                <tr>
                    <th align="left" colspan="3" rowspan="2" style="font-style: bold; border: 1px solid #000000; vertical-align: center;">NO : </th>
                    <td align="center" colspan="4" rowspan="2" style="font-style: bold; border: 1px solid #000000; vertical-align: center;">FG LOADING MAP AND CHECKLIST</td>
                    <td align="left" colspan="4" style="font-style: bold; border: 1px solid #000000">Effective : </td>
                </tr>
                <tr>
                    <th align="left" colspan="4" style="font-style: bold; border: 1px solid #000000">Rev : 00</th>
                </tr>
            </thead>
        </table>
    </div>
    <div>
        <table>
            <thead>
                <tr>
                    <th align="left" style="border: 1px solid #000000">Tanggal</th>
                    <td align="left" colspan="6" style="border: 1px solid #000000">: {{ date('l, d M Y', strtotime($getDataShipment->date_shipment)) }}</td>
                    <td align="left" colspan="4" style="border: 1px solid #000000"></td>
                </tr>
                <tr>
                    <th align="left" style="border: 1px solid #000000">Reff. No</th>
                    <td align="left" colspan="6" style="border: 1px solid #000000">: {{ $getDataShipment->reference_number }}</td>
                    <td align="left" colspan="4" style="border: 1px solid #000000"></td>
                </tr>
                <tr>
                    <th align="left" style="border: 1px solid #000000">No. Surat Jalan</th>
                    <td align="left" colspan="6" style="border: 1px solid #000000">: {{ $getDataShipment->passport_number }}</td>
                    <td align="left" colspan="4" style="border: 1px solid #000000"></td>
                </tr>
                <tr>
                    <th align="left" style="border: 1px solid #000000">Desc. Of Goods</th>
                    <td align="left" colspan="6" style="border: 1px solid #000000">:
                        @foreach (json_decode($dataShipmentGoods) as $key => $dataShipmentGoodsName)
                            {{ $dataShipmentGoodsName->name_goods }},
                        @endforeach
                    </td>
                    <td align="left" colspan="4" style="border: 1px solid #000000"></td>
                </tr>
                <tr>
                    <th align="left" style="border: 1px solid #000000">Bag Qty</th>
                    <td align="left" colspan="6" style="border: 1px solid #000000">:
                        @foreach (json_decode($dataShipmentGoods) as $key => $dataShipmentGoodsTotal)
                            {{ $dataShipmentGoodsTotal->total_goods }},
                        @endforeach
                    </td>
                    <td align="left" colspan="4" style="border: 1px solid #000000"></td>
                </tr>
                <tr>
                    <th align="left" style="border: 1px solid #000000">Pallet Number</th>
                    <td align="left" colspan="6" style="border: 1px solid #000000">:
                        @foreach ($getCodePalletOfDetailShipment as $key => $getCodePalletOfDetailShipment)
                            {{ $getCodePalletOfDetailShipment->pallet_code }},
                        @endforeach
                    </td>
                    <td align="left" colspan="4" style="border: 1px solid #000000"></td>
                </tr>
            </thead>
        </table>
    </div>
    <div>
        <table>
            <thead>
                <tr>
                    @foreach (json_decode($dataShipmentDetailPalletBatch) as $key => $dataShipmentDetailPalletBatchTop)
                        <th align="center" style="background-color: #D9D9D9; font-weight: bold; border: 1px solid #000000">No</th>
                        <th align="center" style="background-color: #D9D9D9; font-weight: bold; border: 1px solid #000000">Batch Number</th>
                        <th align="center" style="background-color: #D9D9D9; font-weight: bold; border: 1px solid #000000">Row No</th>
                        <th></th>
                    @endforeach
                </tr>
                {{-- <tr>
                    @foreach (json_decode($dataShipmentDetailPalletBatch) as $key => $dataShipmentDetailPalletBatchHead)
                        <th align="center" style="font-weight: bold; border: 1px solid #000000"></th>
                        <th align="center" style="background-color: #92D050; font-weight: bold; border: 1px solid #000000">{{ $dataShipmentDetailPalletBatchHead->name_pallet_batch }}</th>
                        <th align="center" style="font-weight: bold; border: 1px solid #000000"></th>
                        <th></th>
                    @endforeach
                </tr> --}}
            </thead>
            <tbody>
                <tr>
                    @foreach (json_decode($dataShipmentDetailPalletBatch) as $key => $dataShipmentDetailPalletBatcHead)
                        <th align="center" style="font-weight: bold; border: 1px solid #000000"></th>
                        <th align="center" style="background-color: #92D050; font-weight: bold; border: 1px solid #000000">{{ $dataShipmentDetailPalletBatcHead->name_pallet_batch }}</th>
                        <th align="center" style="font-weight: bold; border: 1px solid #000000"></th>
                        <th></th>
                    @endforeach
                </tr>

                <tr>
                    @foreach (json_decode($dataShipmentDetailPalletBatch) as $key => $dataShipmentDetailPalletBatcHead)
                        @php
                            $getDataDetailShipmentByPallet = DB::table('shipment_details')
                                ->join('plug_sample_details', 'plug_sample_details.id', 'shipment_details.id_plug_sample_detail')
                                ->join('racking_details', 'racking_details.id', 'shipment_details.id_racking_detail')
                                ->join('rackings', 'rackings.id', 'shipment_details.id_racking')
                                ->join('pallet_productions', 'pallet_productions.id', 'racking_details.id_pallet_production')
                                ->select('plug_sample_details.label_sample', 'pallet_productions.pallet_code', 'racking_details.id_pallet_production', DB::raw('GROUP_CONCAT(pallet_productions.pallet_code) as pallets, GROUP_CONCAT(plug_sample_details.label_sample) as labels'))
                                ->where('rackings.id_pallet_production', $dataShipmentDetailPalletBatcHead->id_batch)
                                ->where('racking_details.id_pallet_production', $dataShipmentDetailPalletBatcHead->id_batch)
                                ->where('pallet_productions.id', $dataShipmentDetailPalletBatcHead->id_batch)
                                ->where('shipment_details.id_shipment', $getDataShipment->id)
                                ->get();
                        @endphp
                        @foreach ($getDataDetailShipmentByPallet as $dataShipmentDetailRow)
                            @php
                                $keyNow = 1;
                            @endphp
                            {{-- @if ($dataShipmentDetailRow->pallet_code == $dataShipmentDetailPalletBatcHead->name_pallet_batch) --}}
                            <td align="center" style="border: 1px solid #000000">{{ $keyNow++ }}</td>
                            <td align="center" style="border: 1px solid #000000">{{ $dataShipmentDetailRow->pallet_code . ' - ' . $dataShipmentDetailRow->label_sample }}</td>
                            <td align="center" style="border: 1px solid #000000"></td>
                            <td></td>
                            {{-- @endif --}}
                        @endforeach
                    @endforeach
                </tr>
            </tbody>
        </table>
    </div>
    <div>
        <table>
            <thead>
                <tr>
                    <td align="center" colspan="3" style="font-weight: bold">Created,</td>
                    <td align="center" colspan="4" style="font-weight: bold">Checked By,</td>
                    <td align="center" colspan="4" style="font-weight: bold">Checked,</td>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><br></td>
                </tr>
                <tr>
                    <td><br></td>
                </tr>
                <tr>
                    <td><br></td>
                </tr>
                <tr>
                    <td align="center" colspan="3">(Warehouse Operator)</td>
                    <td align="center" colspan="4">(QC/Process Control)</td>
                    <td align="center" colspan="4">(Export Dept.)</td>
                </tr>
            </tbody>
        </table>
    </div>
</body>

</html>
