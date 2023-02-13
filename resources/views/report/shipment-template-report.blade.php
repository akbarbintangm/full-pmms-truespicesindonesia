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
                    <td colspan="4"></td>
                </tr>
                <tr>
                    <td colspan="4"></td>
                </tr>
                <tr>
                    <td colspan="4"></td>
                </tr>
                <tr>
                    <td colspan="4"></td>
                </tr>
                <tr>
                    <th align="center" colspan="4" style="border: 1px solid #000000">WAREHOUSE</th>
                </tr>
                <tr>
                    <th align="left" colspan="4" rowspan="2" style="font-style: bold; border: 1px solid #000000; vertical-align: center;">NO : </th>
                </tr>
            </thead>
        </table>
    </div>
    <div>
        <table>
            <thead>
                <tr>
                    <th align="left" style="border: 1px solid #000000">Tanggal</th>
                    <td align="left" colspan="3" style="border: 1px solid #000000">: {{ date('l, d M Y', strtotime($getDataShipment->date_shipment)) }}</td>
                </tr>
                <tr>
                    <th align="left" style="border: 1px solid #000000">Reff. No</th>
                    <td align="left" colspan="3" style="border: 1px solid #000000">: {{ $getDataShipment->reference_number }}</td>
                </tr>
                <tr>
                    <th align="left" style="border: 1px solid #000000">No. Surat Jalan</th>
                    <td align="left" colspan="3" style="border: 1px solid #000000">: {{ $getDataShipment->passport_number }}</td>
                </tr>
                <tr>
                    <th align="left" style="border: 1px solid #000000">Desc. Of Goods</th>
                    <td align="left" colspan="3" style="border: 1px solid #000000">:
                        @foreach (json_decode($dataShipmentGoods) as $key => $dataShipmentGoodsName)
                            {{ $dataShipmentGoodsName->name_goods }},
                        @endforeach
                    </td>
                </tr>
                <tr>
                    <th align="left" style="border: 1px solid #000000">Bag Qty</th>
                    <td align="left" colspan="3" style="border: 1px solid #000000">:
                        @foreach (json_decode($dataShipmentGoods) as $key => $dataShipmentGoodsTotal)
                            {{ $dataShipmentGoodsTotal->total_goods }},
                        @endforeach
                    </td>
                </tr>
                <tr>
                    <th align="left" style="border: 1px solid #000000">Pallet Number</th>
                    <td align="left" colspan="3" style="border: 1px solid #000000">:
                        @foreach ($getCodePalletOfDetailShipment as $key => $getCodePalletOfDetailShipment)
                            {{ $getCodePalletOfDetailShipment->pallet_code }},
                        @endforeach
                    </td>
                </tr>
            </thead>
        </table>
    </div>
    <div>
        <table>
            <thead>
                <tr>
                    <th align="center" style="background-color: #D9D9D9; font-weight: bold; border: 1px solid #000000">No</th>
                    <th align="center" style="background-color: #D9D9D9; font-weight: bold; border: 1px solid #000000">Pallet</th>
                    <th align="center" style="background-color: #D9D9D9; font-weight: bold; border: 1px solid #000000">Label Barcode (Scan Input)</th>
                    <th align="center" style="background-color: #D9D9D9; font-weight: bold; border: 1px solid #000000">Label Barcode (Validation)</th>
                    <th align="center" style="background-color: #D9D9D9; font-weight: bold; border: 1px solid #000000">Status No. Batch</th>
                    <th align="center" style="background-color: #D9D9D9; font-weight: bold; border: 1px solid #000000">Status No. Batch Yang Dikirim</th>
                </tr>
            </thead>
            <tbody>
                @php
                    $no = 1;
                @endphp
                @foreach (json_decode($dataShipmentDetail) as $keys => $dataShipmentDetailRow)
                    <tr>
                        <td align="center" style="border: 1px solid #000000">{{ $no++ }}</td>
                        <td align="center" style="border: 1px solid #000000">{{ $dataShipmentDetailRow->name_pallet_batch }}</td>
                        <td align="center" style="border: 1px solid #000000"></td>
                        <td align="center" style="border: 1px solid #000000">
                            {{ $dataShipmentDetailRow->shipment_label }}
                        </td>
                        <th align="center" style="font-weight: bold; border: 1px solid #000000"></th>
                        <th align="center" style="font-weight: bold; border: 1px solid #000000"></th>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div>
        <table>
            <thead>
                <tr>
                    <td align="center" colspan="2" style="font-weight: bold">Created,</td>
                    <td align="center" style="font-weight: bold">Checked By,</td>
                    <td align="center" style="font-weight: bold">Checked,</td>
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
                    <td align="center" colspan="2">(Warehouse Operator)</td>
                    <td align="center">(QC/Process Control)</td>
                    <td align="center">(Export Dept.)</td>
                </tr>
            </tbody>
        </table>
    </div>
</body>

</html>
