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
        {{-- Table Raw Materials --}}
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
                    <th align="center" style="border: 1px solid #000000; font-style: bold;">STOCK OPNAME HARIAN</th>
                    <th align="right" style="border: 1px solid #000000; font-style: bold; background-color: #FEF2CC;">{{ date('d F Y') }}</th>
                    <th align="center" style="border: 1px solid #000000; font-style: bold; background-color: #92D050;">+</th>
                    <th align="center" colspan="3" style="border: 1px solid #000000; font-style: bold; background-color: #FBE4D6;">-</th>
                    <th align="center" colspan="4" style="border: 1px solid #000000; font-style: bold; background-color: #92D050;">+</th>
                    <th align="center" colspan="3" style="border: 1px solid #000000; font-style: bold; background-color: #FBE4D6;">-</th>
                </tr>
                <tr>
                    <th align="center" rowspan="2" style="font-style: bold; background-color:#D9E1F2; border: 1px solid #000000; vertical-align: center;">Nama Barang (RAW MATERIAL) </th>
                    <th align="center" rowspan="2" style="font-style: bold; background-color:#D9E1F2; border: 1px solid #000000; vertical-align: center;">Stok Akhir Netto (Kg) </th>
                    <th align="center" rowspan="2" style="font-style: bold; background-color:#D9E1F2; border: 1px solid #000000; vertical-align: center;">Pembelian/Penambahan Netto (Kg) </th>
                    <th align="center" colspan="3" style="font-style: bold; background-color:#D9E1F2; border: 1px solid #000000; vertical-align: center;">Produksi Netto (Kg) </th>
                    <th align="center" colspan="4" style="font-style: bold; background-color:#D9E1F2; border: 1px solid #000000; vertical-align: center;">Hasil FG & BP (Kg) </th>
                    <th align="center" colspan="3" style="font-style: bold; background-color:#D9E1F2; border: 1px solid #000000; vertical-align: center;">Penjualan/Kirim sampel Angler/Kirim sampel ke Buyer (KG)</th>
                </tr>
                <tr>
                    <th align="center" style="font-style: bold; background-color:#D9E1F2; border: 1px solid #000000; vertical-align: center;">Transfer Ke Produksi</th>
                    <th align="center" style="font-style: bold; background-color:#D9E1F2; border: 1px solid #000000; vertical-align: center;">Penyusutan</th>
                    <th align="center" style="font-style: bold; background-color:#D9E1F2; border: 1px solid #000000; vertical-align: center;">Netto Diterima Produksi</th>
                    <th align="center" style="font-style: bold; background-color:#D9E1F2; border: 1px solid #000000; vertical-align: center;">FG</th>
                    <th align="center" style="font-style: bold; background-color:#D9E1F2; border: 1px solid #000000; vertical-align: center;">BP</th>
                    <th align="center" style="font-style: bold; background-color:#D9E1F2; border: 1px solid #000000; vertical-align: center;">Penyusutan</th>
                    <th align="center" style="font-style: bold; background-color:#D9E1F2; border: 1px solid #000000; vertical-align: center;">Total</th>
                    <th align="center" style="font-style: bold; background-color:#D9E1F2; border: 1px solid #000000; vertical-align: center;">Out</th>
                    <th align="center" style="font-style: bold; background-color:#D9E1F2; border: 1px solid #000000; vertical-align: center;">Penyusutan</th>
                    <th align="center" style="font-style: bold; background-color:#D9E1F2; border: 1px solid #000000; vertical-align: center;">Total</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td align="center" style="border: 1px solid #000000">Nutmeg In Shell A</td>
                    <td align="center" style="border: 1px solid #000000"> 23,55 </td>
                    <td align="center" style="border: 1px solid #000000"></td>
                    <td align="center" style="border: 1px solid #000000"></td>
                    <th align="center" style="border: 1px solid #000000"></th>
                    <th align="center" style="border: 1px solid #000000"></th>
                    <th align="center" style="border: 1px solid #000000"></th>
                    <th align="center" style="border: 1px solid #000000"></th>
                    <th align="center" style="border: 1px solid #000000"></th>
                    <th align="center" style="border: 1px solid #000000"></th>
                    <th align="center" style="border: 1px solid #000000"></th>
                    <th align="center" style="border: 1px solid #000000"></th>
                    <th align="center" style="border: 1px solid #000000"></th>
                </tr>
                <tr>
                    <td align="center" style="background-color: yellow; border: 1px solid #000000; font-weight: bold;">Total</td>
                    <td align="center" style="background-color: yellow; border: 1px solid #000000">9.518,62</td>
                    <td align="center" style="background-color: yellow; border: 1px solid #000000"></td>
                    <td align="center" style="background-color: yellow; border: 1px solid #000000"></td>
                    <th align="center" style="background-color: yellow; border: 1px solid #000000"></th>
                    <th align="center" style="background-color: yellow; border: 1px solid #000000"></th>
                    <th align="center" style="background-color: yellow; border: 1px solid #000000"></th>
                    <th align="center" style="background-color: yellow; border: 1px solid #000000"></th>
                    <th align="center" style="background-color: yellow; border: 1px solid #000000"></th>
                    <th align="center" style="background-color: yellow; border: 1px solid #000000"></th>
                    <th align="center" style="background-color: yellow; border: 1px solid #000000"></th>
                    <th align="center" style="background-color: yellow; border: 1px solid #000000"></th>
                    <th align="center" style="background-color: yellow; border: 1px solid #000000"></th>
                </tr>
            </tbody>
        </table>

        {{-- Table Finish Goods --}}
        <table class="table-borderless">
            <thead class="text-left">

                <tr>
                    <th align="center" style="border: 1px solid #000000; font-style: bold;"></th>
                    <th align="right" style="border: 1px solid #000000; font-style: bold; background-color: #FEF2CC;">{{ date('d F Y') }}</th>
                    <th align="center" style="border: 1px solid #000000; font-style: bold; background-color: #92D050;">+</th>
                    <th align="center" colspan="3" style="border: 1px solid #000000; font-style: bold; background-color: #FBE4D6;">-</th>
                    <th align="center" colspan="4" style="border: 1px solid #000000; font-style: bold; background-color: #92D050;">+</th>
                    <th align="center" colspan="3" style="border: 1px solid #000000; font-style: bold; background-color: #FBE4D6;">-</th>
                </tr>
                <tr>
                    <th align="center" rowspan="2" style="font-style: bold; background-color:#D9E1F2; border: 1px solid #000000; vertical-align: center;">Nama Barang (FINISH GOODS) </th>
                    <th align="center" rowspan="2" style="font-style: bold; background-color:#D9E1F2; border: 1px solid #000000; vertical-align: center;">Stok Akhir Netto (Kg) </th>
                    <th align="center" rowspan="2" style="font-style: bold; background-color:#D9E1F2; border: 1px solid #000000; vertical-align: center;">Pembelian/Penambahan Netto (Kg) </th>
                    <th align="center" colspan="3" style="font-style: bold; background-color:#D9E1F2; border: 1px solid #000000; vertical-align: center;">Produksi Netto (Kg) </th>
                    <th align="center" colspan="4" style="font-style: bold; background-color:#D9E1F2; border: 1px solid #000000; vertical-align: center;">Hasil FG & BP (Kg) </th>
                    <th align="center" colspan="3" style="font-style: bold; background-color:#D9E1F2; border: 1px solid #000000; vertical-align: center;">Penjualan/Kirim sampel Angler/Kirim sampel ke Buyer (KG)</th>
                </tr>
                <tr>
                    <th align="center" style="font-style: bold; background-color:#D9E1F2; border: 1px solid #000000; vertical-align: center;">Transfer Ke Produksi</th>
                    <th align="center" style="font-style: bold; background-color:#D9E1F2; border: 1px solid #000000; vertical-align: center;">Penyusutan</th>
                    <th align="center" style="font-style: bold; background-color:#D9E1F2; border: 1px solid #000000; vertical-align: center;">Netto Diterima Produksi</th>
                    <th align="center" style="font-style: bold; background-color:#D9E1F2; border: 1px solid #000000; vertical-align: center;">FG</th>
                    <th align="center" style="font-style: bold; background-color:#D9E1F2; border: 1px solid #000000; vertical-align: center;">BP</th>
                    <th align="center" style="font-style: bold; background-color:#D9E1F2; border: 1px solid #000000; vertical-align: center;">Penyusutan</th>
                    <th align="center" style="font-style: bold; background-color:#D9E1F2; border: 1px solid #000000; vertical-align: center;">Total</th>
                    <th align="center" style="font-style: bold; background-color:#D9E1F2; border: 1px solid #000000; vertical-align: center;">Out</th>
                    <th align="center" style="font-style: bold; background-color:#D9E1F2; border: 1px solid #000000; vertical-align: center;">Penyusutan</th>
                    <th align="center" style="font-style: bold; background-color:#D9E1F2; border: 1px solid #000000; vertical-align: center;">Total</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td align="center" style="border: 1px solid #000000">Nutmeg In Shell A</td>
                    <td align="center" style="border: 1px solid #000000"> 23,55 </td>
                    <td align="center" style="border: 1px solid #000000"></td>
                    <td align="center" style="border: 1px solid #000000"></td>
                    <th align="center" style="border: 1px solid #000000"></th>
                    <th align="center" style="border: 1px solid #000000"></th>
                    <th align="center" style="border: 1px solid #000000"></th>
                    <th align="center" style="border: 1px solid #000000"></th>
                    <th align="center" style="border: 1px solid #000000"></th>
                    <th align="center" style="border: 1px solid #000000"></th>
                    <th align="center" style="border: 1px solid #000000"></th>
                    <th align="center" style="border: 1px solid #000000"></th>
                </tr>
                <tr>
                    <td align="center" style="background-color: yellow; border: 1px solid #000000; font-weight: bold;">Total</td>
                    <td align="center" style="background-color: yellow; border: 1px solid #000000">9.518,62</td>
                    <td align="center" style="background-color: yellow; border: 1px solid #000000"></td>
                    <td align="center" style="background-color: yellow; border: 1px solid #000000"></td>
                    <th align="center" style="background-color: yellow; border: 1px solid #000000"></th>
                    <th align="center" style="background-color: yellow; border: 1px solid #000000"></th>
                    <th align="center" style="background-color: yellow; border: 1px solid #000000"></th>
                    <th align="center" style="background-color: yellow; border: 1px solid #000000"></th>
                    <th align="center" style="background-color: yellow; border: 1px solid #000000"></th>
                    <th align="center" style="background-color: yellow; border: 1px solid #000000"></th>
                    <th align="center" style="background-color: yellow; border: 1px solid #000000"></th>
                    <th align="center" style="background-color: yellow; border: 1px solid #000000"></th>
                </tr>
            </tbody>
        </table>
    </div>

</body>

</html>
