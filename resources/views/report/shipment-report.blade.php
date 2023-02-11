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
                    <td align="left" colspan="2" style="border: 1px solid #000000">: {{ date('l, d M Y', strtotime($getDataShipment->date_shipment)) }}</td>
                    <td align="left" colspan="4" style="border: 1px solid #000000"></td>
                    <td align="left" colspan="4" style="border: 1px solid #000000"></td>
                </tr>
                <tr>
                    <th align="left" style="border: 1px solid #000000">Reff. No</th>
                    <td align="left" colspan="2" style="border: 1px solid #000000">: {{ $getDataShipment->reference_number }}</td>
                    <td align="left" colspan="4" style="border: 1px solid #000000"></td>
                    <td align="left" colspan="4" style="border: 1px solid #000000"></td>
                </tr>
                <tr>
                    <th align="left" style="border: 1px solid #000000">No. Surat Jalan</th>
                    <td align="left" colspan="2" style="border: 1px solid #000000">: {{ $getDataShipment->passport_number }}</td>
                    <td align="left" colspan="4" style="border: 1px solid #000000"></td>
                    <td align="left" colspan="4" style="border: 1px solid #000000"></td>
                </tr>
                <tr>
                    <th align="left" style="border: 1px solid #000000">Desc. Of Goods</th>
                    <td align="left" colspan="2" style="border: 1px solid #000000">:
                        @foreach (json_decode($dataShipmentGoods) as $key => $dataShipmentGoodsName)
                            {{ $dataShipmentGoodsName->name_goods }},
                        @endforeach
                    </td>
                    <td align="left" colspan="4" style="border: 1px solid #000000"></td>
                    <td align="left" colspan="4" style="border: 1px solid #000000"></td>
                </tr>
                <tr>
                    <th align="left" style="border: 1px solid #000000">Bag Qty</th>
                    <td align="left" colspan="2" style="border: 1px solid #000000">:
                        @foreach (json_decode($dataShipmentGoods) as $key => $dataShipmentGoodsTotal)
                            {{ $dataShipmentGoodsTotal->total_goods }},
                        @endforeach
                    </td>
                    <td align="left" colspan="4" style="border: 1px solid #000000"></td>
                    <td align="left" colspan="4" style="border: 1px solid #000000"></td>
                </tr>
                <tr>
                    <th align="left" style="border: 1px solid #000000">Pallet Number</th>
                    <td align="left" colspan="2" style="border: 1px solid #000000">:
                        @foreach ($getCodePalletOfDetailShipment as $key => $getCodePalletOfDetailShipment)
                            {{ $getCodePalletOfDetailShipment->pallet_code }},
                        @endforeach
                    </td>
                    <td align="left" colspan="4" style="border: 1px solid #000000"></td>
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
                @foreach (json_decode($dataShipmentDetail) as $keys => $dataShipmentDetailRow)
                    <tr>
                        @foreach (json_decode($dataShipmentDetailPalletBatch) as $key => $dataShipmentDetailPalletBatchRow)
                            @php
                                $keyNow = $keys + $getDataShipment->row_excel;
                            @endphp
                            {{-- @if ($dataShipmentDetailRow->label_key == $keys && $dataShipmentDetailRow->pallet_key == $key && $dataShipmentDetailPalletBatchRow->name_pallet_batch == $dataShipmentDetailRow->name_pallet_batch) --}}
                                <td align="center" style="border: 1px solid #000000">{{ $dataShipmentDetailRow->label_key + 1 }}</td>
                                <td align="center" style="border: 1px solid #000000">
                                    {{ $dataShipmentDetailRow->name_pallet_batch . ' ' . $dataShipmentDetailRow->shipment_label }}
                                </td>
                                <td align="center" style="border: 1px solid #000000"></td>
                                <td></td>
                            {{-- @endif --}}
                        @endforeach
                    </tr>
                @endforeach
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
