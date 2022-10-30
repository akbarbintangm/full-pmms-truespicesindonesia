<!DOCTYPE html>
<html lang="zxx" class="js">

<head>
    <base href="{{ url('/') }}">
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    {{-- CSRF Token --}}
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'TruSpices Indonesia') }}</title>
    <link rel="dns-prefetch" href="//fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css?family=Nunito" rel="stylesheet">

    <style>
        .border {
            border: 1px solid #000000;
        }

        .bold {
            font-weight: bold;
        }

        .fill-yellow {
            background-color: #FFFF00;
        }

        .fill-blue {
            background-color: #C0DAD9;
        }

        .fill-gray {
            background-color: #D9D9D9;
        }
    </style>
</head>

<body class="bg-white p-1">

    <div class="table-responsive my-5 px-5">
        <table class="table-borderless">
            <thead class="text-left">

                <tr>
                    <th colspan="5" align="center">
                        <h4>LAPORAN HARIAN PRODUKSI</h4>
                    </th>
                </tr>

                <tr>
                    <td colspan="5"></td>
                </tr>
                <tr>
                    <th>NAMA BAHAN BAKU</th>
                    <td>: Nutmeg In Shell A</td>
                    <th></th>
                    <th>SUPERVISOR</th>
                    <td>: LIYUS</td>
                </tr>

                <tr>
                    <th>NO. PO</th>
                    <td>: 125</td>
                    <th></th>
                    <th>SHIFT</th>
                    <td>: 1</td>
                </tr>
                <tr>
                    <th>NAMA SUPPLIER</th>
                    <td>: BSL</td>
                    <th></th>
                    <th>JUMLAH MANPOWER</th>
                    <td>: 19 Orang</td>
                </tr>
                <tr>
                    <th>TANGGAL. PRODUKSI</th>
                    <td>: {{ date('l, d M Y') }}</td>
                    <th></th>
                    <th>JAM KERJA</th>
                    <td>: 8 JAM</td>
                </tr>
            </thead>
        </table>
    </div>
    <div>
        {{-- Cracking --}}
        <table>
            <thead>
                <tr>
                    <th style="border: 1px solid #000000; font-weight: bold; background-color:#FFFF00;" align="center"
                        colspan="5">
                        PROSES CRACKING</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <th style="font-weight: bold" align="center">INPUT</th>
                    <td align="center">700 KG</td>
                    <td style="font-weight: bold" align="center">WAKTU</td>
                    <td style="background-color: #C0DAD9;" align="center" colspan="2">07:00 - 07:15</td>
                </tr>
                <tr>
                    <th style="border: 1px solid #000000; font-weight: bold; background-color:#D9D9D9;" align="center">
                        NAMA MATERIAL</th>
                    <th style="border: 1px solid #000000; font-weight: bold; background-color:#D9D9D9;" align="center">
                        BERAT (KG)</th>
                    <th style="border: 1px solid #000000; font-weight: bold; background-color:#D9D9D9;" align="center">
                        PRESENTASE (%)</th>
                    <th style="border: 1px solid #000000; font-weight: bold; background-color:#D9D9D9;" align="center"
                        colspan="2">KETERANGAN</th>
                </tr>
                <tr>
                    <th style="border: 1px solid #000000" align="center">Nutmeg In Shell A</th>
                    <td style="border: 1px solid #000000" align="center">700</td>
                    <td style="border: 1px solid #000000" align="center">0.01</td>
                    <td style="border: 1px solid #000000" align="center" colspan="2" rowspan="2"></td>
                </tr>
                <tr>
                    <th style="border: 1px solid #000000; font-weight: bold; background-color:#C0DAD9;" align="center">TOTAL</th>
                    <td style="border: 1px solid #000000; background-color:#C0DAD9;font-weight: bold;" align="center">700</td>
                    <td style="border: 1px solid #000000; background-color:#C0DAD9;font-weight: bold;" align="center"></td>
                </tr>
                <tr>
                    <th style="font-weight: bold" align="center">SUSUT</th>
                    <td style="font-weight: bold; background-color:#C0DAD9;" align="center">700 KG</td>
                    <td style="font-weight: bold; background-color:#C0DAD9;" align="center">0.01 %</td>
                    <td style="border: 1px solid #000000" align="center" colspan="2"></td>

                </tr>
            </tbody>
        </table>

        {{-- Sortir --}}
        <table>
            <thead>
                <tr>
                    <th style="border: 1px solid #000000; font-weight: bold; background-color:#FFFF00;" align="center"
                        colspan="5">
                        PROSES SORTIR</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <th style="font-weight: bold" align="center">INPUT</th>
                    <td align="center">700 KG</td>
                    <td style="font-weight: bold" align="center">WAKTU</td>
                    <td style="background-color: #C0DAD9;" align="center" colspan="2">07:00 - 07:15</td>
                </tr>
                <tr>
                    <th style="border: 1px solid #000000; font-weight: bold; background-color:#D9D9D9;" align="center">
                        MATERIAL PRODUK</th>
                    <th style="border: 1px solid #000000; font-weight: bold; background-color:#D9D9D9;" align="center">
                        TARGET</th>
                    <th style="border: 1px solid #000000; font-weight: bold; background-color:#D9D9D9;" align="center">
                        BERAT (KG)</th>
                    <th style="border: 1px solid #000000; font-weight: bold; background-color:#D9D9D9;" align="center">
                        PRESENTASE (%)</th>
                    <th style="border: 1px solid #000000; font-weight: bold; background-color:#D9D9D9;" align="center">
                        DEVIASI (%)</th>
                </tr>
                <tr>
                    <th style="border: 1px solid #000000" align="center">Nutmeg 80/85</th>
                    <td style="border: 1px solid #000000" align="center">-</td>
                    <td style="border: 1px solid #000000" align="center">40,47</td>
                    <td style="border: 1px solid #000000" align="center">53,51%</td>
                    <td style="border: 1px solid #000000" align="center"></td>
                </tr>
                <tr>
                    <th style="border: 1px solid #000000; font-weight: bold; background-color:#C0DAD9;" align="center">SUB TOTAL</th>
                    <td style="border: 1px solid #000000;background-color:#C0DAD9;" align="center"></td>
                    <td style="border: 1px solid #000000;background-color:#C0DAD9;" align="center">720,76</td>
                    <td style="border: 1px solid #000000;background-color:#C0DAD9;" align="center">94,50%</td>
                    <td style="border: 1px solid #000000;background-color:#C0DAD9;" align="center"></td>
                </tr>
                <tr>
                    <th style="border: 1px solid #000000; font-weight: bold; background-color:#D9D9D9;" align="center">
                        MATERIAL BY PRODUK</th>
                    <th style="border: 1px solid #000000; font-weight: bold; background-color:#D9D9D9;" align="center">
                        TARGET</th>
                    <th style="border: 1px solid #000000; font-weight: bold; background-color:#D9D9D9;" align="center">
                        BERAT (KG)</th>
                    <th style="border: 1px solid #000000; font-weight: bold; background-color:#D9D9D9;"
                        align="center">
                        PRESENTASE (%)</th>
                    <th style="border: 1px solid #000000; font-weight: bold; background-color:#D9D9D9;"
                        align="center">DEVIASI (%)</th>
                </tr>
                <tr>
                    <th style="border: 1px solid #000000" align="center">Nutmeg 80/85</th>
                    <td style="border: 1px solid #000000" align="center">-</td>
                    <td style="border: 1px solid #000000" align="center">40,47</td>
                    <td style="border: 1px solid #000000" align="center">53,51%</td>
                    <td style="border: 1px solid #000000" align="center"></td>
                </tr>
                <tr>
                    <th style="border: 1px solid #000000; font-weight: bold; background-color:#C0DAD9;" align="center">SUB TOTAL</th>
                    <td style="border: 1px solid #000000; background-color:#C0DAD9;" align="center"></td>
                    <td style="border: 1px solid #000000; background-color:#C0DAD9;" align="center">720,76</td>
                    <td style="border: 1px solid #000000; background-color:#C0DAD9;" align="center">94,50%</td>
                    <td style="border: 1px solid #000000; background-color:#C0DAD9;" align="center"></td>
                </tr>
                <tr>
                    <th style="border: 1px solid #000000; font-weight: bold" align="center">SUSUT</th>
                    <td style="border: 1px solid #000000; font-weight: bold; background-color:#C0DAD9;" align="center">-3,14 KG</td>
                    <td style="border: 1px solid #000000; font-weight: bold; background-color:#C0DAD9;" align="center">0,41 %</td>
                    <td style="border: 1px solid #000000" align="center" colspan="2"></td>

                </tr>
            </tbody>
        </table>

        {{-- Cutting --}}
        <table>
            <thead>
                <tr>
                    <th style="border: 1px solid #000000; font-weight: bold; background-color:#FFFF00;" align="center"
                        colspan="5">
                        PROSES CUTTING</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <th style="font-weight: bold" align="center">INPUT</th>
                    <td align="center">700 KG</td>
                    <td style="font-weight: bold" align="center">WAKTU</td>
                    <td style="background-color: #C0DAD9;" align="center" colspan="2">07:00 - 07:15</td>
                </tr>
                <tr>
                    <th style="border: 1px solid #000000; font-weight: bold; background-color:#D9D9D9;" align="center">
                        MATERIAL PRODUK</th>
                    <th style="border: 1px solid #000000; font-weight: bold; background-color:#D9D9D9;" align="center">
                        TARGET</th>
                    <th style="border: 1px solid #000000; font-weight: bold; background-color:#D9D9D9;" align="center">
                        BERAT (KG)</th>
                    <th style="border: 1px solid #000000; font-weight: bold; background-color:#D9D9D9;" align="center">
                        PRESENTASE (%)</th>
                    <th style="border: 1px solid #000000; font-weight: bold; background-color:#D9D9D9;" align="center">
                        DEVIASI (%)</th>
                </tr>
                <tr>
                    <th style="border: 1px solid #000000" align="center">Nutmeg 80/85</th>
                    <td style="border: 1px solid #000000" align="center">-</td>
                    <td style="border: 1px solid #000000" align="center">40,47</td>
                    <td style="border: 1px solid #000000" align="center">53,51%</td>
                    <td style="border: 1px solid #000000" align="center"></td>
                </tr>
                <tr>
                    <th style="border: 1px solid #000000; font-weight: bold; background-color:#C0DAD9;" align="center">SUB TOTAL</th>
                    <td style="border: 1px solid #000000;background-color:#C0DAD9;" align="center"></td>
                    <td style="border: 1px solid #000000;background-color:#C0DAD9;" align="center">720,76</td>
                    <td style="border: 1px solid #000000;background-color:#C0DAD9;" align="center">94,50%</td>
                    <td style="border: 1px solid #000000;background-color:#C0DAD9;" align="center"></td>
                </tr>
                <tr>
                    <th style="border: 1px solid #000000; font-weight: bold; background-color:#D9D9D9;" align="center">
                        MATERIAL BY PRODUK</th>
                    <th style="border: 1px solid #000000; font-weight: bold; background-color:#D9D9D9;" align="center">
                        TARGET</th>
                    <th style="border: 1px solid #000000; font-weight: bold; background-color:#D9D9D9;" align="center">
                        BERAT (KG)</th>
                    <th style="border: 1px solid #000000; font-weight: bold; background-color:#D9D9D9;"
                        align="center">
                        PRESENTASE (%)</th>
                    <th style="border: 1px solid #000000; font-weight: bold; background-color:#D9D9D9;"
                        align="center">DEVIASI (%)</th>
                </tr>
                <tr>
                    <th style="border: 1px solid #000000" align="center">Nutmeg 80/85</th>
                    <td style="border: 1px solid #000000" align="center">-</td>
                    <td style="border: 1px solid #000000" align="center">40,47</td>
                    <td style="border: 1px solid #000000" align="center">53,51%</td>
                    <td style="border: 1px solid #000000" align="center"></td>
                </tr>
                <tr>
                    <th style="border: 1px solid #000000; font-weight: bold; background-color:#C0DAD9;" align="center">SUB TOTAL</th>
                    <td style="border: 1px solid #000000; background-color:#C0DAD9;" align="center"></td>
                    <td style="border: 1px solid #000000; background-color:#C0DAD9;" align="center">720,76</td>
                    <td style="border: 1px solid #000000; background-color:#C0DAD9;" align="center">94,50%</td>
                    <td style="border: 1px solid #000000; background-color:#C0DAD9;" align="center"></td>
                </tr>
                <tr>
                    <th style="border: 1px solid #000000; font-weight: bold" align="center">SUSUT</th>
                    <td style="border: 1px solid #000000; font-weight: bold; background-color:#C0DAD9;" align="center">-3,14 KG</td>
                    <td style="border: 1px solid #000000; font-weight: bold; background-color:#C0DAD9;" align="center">0,41 %</td>
                    <td style="border: 1px solid #000000" align="center" colspan="2"></td>

                </tr>
            </tbody>
        </table>

        {{-- UV --}}
        <table>
            <thead>
                <tr>
                    <th style="border: 1px solid #000000; font-weight: bold; background-color:#FFFF00;" align="center"
                        colspan="5">
                        PROSES UV</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <th style="font-weight: bold" align="center">INPUT</th>
                    <td style="background-color: #C0DAD9;" align="center">700 KG</td>
                    <td style="background-color: #C0DAD9;" align="center">JML TENAGA UV = 6 ORANG</td>
                    <td style="font-weight: bold" align="center">WAKTU</td>
                    <td style="background-color: #C0DAD9;" align="center">07:00 - 07:15</td>
                </tr>
                <tr>
                    <th style="border: 1px solid #000000; font-weight: bold; background-color:#D9D9D9;" align="center">
                        MATERIAL PRODUK</th>
                    <th style="border: 1px solid #000000; font-weight: bold; background-color:#D9D9D9;" align="center">
                        TARGET</th>
                    <th style="border: 1px solid #000000; font-weight: bold; background-color:#D9D9D9;" align="center">
                        BERAT (KG)</th>
                    <th style="border: 1px solid #000000; font-weight: bold; background-color:#D9D9D9;" align="center">
                        PRESENTASE (%)</th>
                    <th style="border: 1px solid #000000; font-weight: bold; background-color:#D9D9D9;" align="center">
                        DEVIASI (%)</th>
                </tr>
                <tr>
                    <th style="border: 1px solid #000000" align="center">Nutmeg 80/85</th>
                    <td style="border: 1px solid #000000" align="center">-</td>
                    <td style="border: 1px solid #000000" align="center">40,47</td>
                    <td style="border: 1px solid #000000" align="center">53,51%</td>
                    <td style="border: 1px solid #000000" align="center"></td>
                </tr>
                <tr>
                    <th style="border: 1px solid #000000; font-weight: bold; background-color:#C0DAD9;" align="center">SUB TOTAL</th>
                    <td style="border: 1px solid #000000;background-color:#C0DAD9;" align="center"></td>
                    <td style="border: 1px solid #000000;background-color:#C0DAD9;" align="center">720,76</td>
                    <td style="border: 1px solid #000000;background-color:#C0DAD9;" align="center">94,50%</td>
                    <td style="border: 1px solid #000000;background-color:#C0DAD9;" align="center"></td>
                </tr>
                <tr>
                    <th style="border: 1px solid #000000; font-weight: bold; background-color:#D9D9D9;" align="center">
                        MATERIAL BY PRODUK</th>
                    <th style="border: 1px solid #000000; font-weight: bold; background-color:#D9D9D9;" align="center">
                        TARGET</th>
                    <th style="border: 1px solid #000000; font-weight: bold; background-color:#D9D9D9;" align="center">
                        BERAT (KG)</th>
                    <th style="border: 1px solid #000000; font-weight: bold; background-color:#D9D9D9;"
                        align="center">
                        PRESENTASE (%)</th>
                    <th style="border: 1px solid #000000; font-weight: bold; background-color:#D9D9D9;"
                        align="center">DEVIASI (%)</th>
                </tr>
                <tr>
                    <th style="border: 1px solid #000000" align="center">Nutmeg 80/85</th>
                    <td style="border: 1px solid #000000" align="center">-</td>
                    <td style="border: 1px solid #000000" align="center">40,47</td>
                    <td style="border: 1px solid #000000" align="center">53,51%</td>
                    <td style="border: 1px solid #000000" align="center"></td>
                </tr>
                <tr>
                    <th style="border: 1px solid #000000; font-weight: bold; background-color:#C0DAD9;" align="center">SUB TOTAL</th>
                    <td style="border: 1px solid #000000; background-color:#C0DAD9;" align="center"></td>
                    <td style="border: 1px solid #000000; background-color:#C0DAD9;" align="center">720,76</td>
                    <td style="border: 1px solid #000000; background-color:#C0DAD9;" align="center">94,50%</td>
                    <td style="border: 1px solid #000000; background-color:#C0DAD9;" align="center"></td>
                </tr>
                <tr>
                    <th style="font-weight: bold" align="center">SUSUT</th>
                    <td style="font-weight: bold; background-color:#C0DAD9;" align="center">-3,14 KG</td>
                    <td style="font-weight: bold; background-color:#C0DAD9;" align="center">0,41 %</td>
                    <td style="border: 1px solid #000000" align="center" colspan="2"></td>

                </tr>
            </tbody>
        </table>

        {{-- LAIN - LAIN--}}
        <table>
            <thead>
                <tr>
                    <th style="border: 1px solid #000000; font-weight: bold; background-color:#FFFF00;" align="center"
                        colspan="5">
                        LAIN - LAIN</th>
                </tr>
            </thead>
            <tbody>
               
                <tr>
                    <th style="border: 1px solid #000000; font-weight: bold; background-color:#D9D9D9;" align="center">
                        ITEMS</th>
                    <th style="border: 1px solid #000000; font-weight: bold; background-color:#D9D9D9;" align="center">
                        TARGET</th>
                    <th style="border: 1px solid #000000; font-weight: bold; background-color:#D9D9D9;" align="center">
                        BERAT (KG)</th>
                    <th style="border: 1px solid #000000; font-weight: bold; background-color:#D9D9D9;" align="center">
                        PRESENTASE (%)</th>
                    <th style="border: 1px solid #000000; font-weight: bold; background-color:#D9D9D9;" align="center">
                        DEVIASI (%)</th>
                </tr>
                <tr>
                    <th style="border: 1px solid #000000" align="center">Sample QC</th>
                    <td style="border: 1px solid #000000" align="center">-</td>
                    <td style="border: 1px solid #000000" align="center"></td>
                    <td style="border: 1px solid #000000" align="center"></td>
                    <td style="border: 1px solid #000000" align="center"></td>
                </tr>
                <tr>
                    <th style="border: 1px solid #000000; font-weight: bold; background-color:#C0DAD9;" align="center">SUB TOTAL</th>
                    <td style="border: 1px solid #000000;background-color:#C0DAD9;" align="center">-</td>
                    <td style="border: 1px solid #000000;background-color:#C0DAD9;" align="center">0,00</td>
                    <td style="border: 1px solid #000000;background-color:#C0DAD9;" align="center">0,00%</td>
                    <td style="border: 1px solid #000000;background-color:#C0DAD9;" align="center">0,00%</td>
                </tr>
                
            </tbody>
        </table>

        {{-- SUMMARY --}}
        <table>
            <thead>
                <tr>
                    <th style="border: 1px solid #000000; font-weight: bold; background-color:#92D050;" align="center"
                        colspan="5">
                        SUMMARY</th>
                </tr>
            </thead>
            <tbody>
               
                <tr>
                    <th style="border: 1px solid #000000; font-weight: bold; background-color:#D9D9D9;" align="center">
                        ITEMS</th>
                    <th style="border: 1px solid #000000; font-weight: bold; background-color:#D9D9D9;" align="center">
                        TARGET</th>
                    <th style="border: 1px solid #000000; font-weight: bold; background-color:#D9D9D9;" align="center">
                        HASIL (KG)</th>
                    <th style="border: 1px solid #000000; font-weight: bold; background-color:#D9D9D9;" align="center">
                        PRESENTASE (%)</th>
                    <th style="border: 1px solid #000000; font-weight: bold; background-color:#D9D9D9;" align="center">
                        DEVIASI (%)</th>
                </tr>
                <tr>
                    <th style="border: 1px solid #000000; font-weight: bold; background-color:#A6A6A6;" align="center"
                        colspan="5">
                        PRODUK</th>
                </tr>
                <tr>
                    <th style="border: 1px solid #000000" align="center">Nutmeg 80/85</th>
                    <td style="border: 1px solid #000000" align="center">-</td>
                    <td style="border: 1px solid #000000" align="center"></td>
                    <td style="border: 1px solid #000000" align="center"></td>
                    <td style="border: 1px solid #000000" align="center"></td>
                </tr>
                <tr>
                    <th style="border: 1px solid #000000; font-weight: bold; background-color:#C0DAD9;" align="center">SUB TOTAL</th>
                    <td style="border: 1px solid #000000;background-color:#C0DAD9;" align="center">-</td>
                    <td style="border: 1px solid #000000;background-color:#C0DAD9;" align="center">0,00</td>
                    <td style="border: 1px solid #000000;background-color:#C0DAD9;" align="center">0,00%</td>
                    <td style="border: 1px solid #000000;background-color:#C0DAD9;" align="center">0,00%</td>
                </tr>
                <tr>
                    <th style="border: 1px solid #000000; font-weight: bold; background-color:#A6A6A6;" align="center"
                        colspan="5">
                        BY PRODUK</th>
                </tr>
                <tr>
                    <th style="border: 1px solid #000000" align="center">Jamur</th>
                    <td style="border: 1px solid #000000" align="center">-</td>
                    <td style="border: 1px solid #000000" align="center"></td>
                    <td style="border: 1px solid #000000" align="center"></td>
                    <td style="border: 1px solid #000000" align="center"></td>
                </tr>
                <tr>
                    <th style="border: 1px solid #000000; font-weight: bold; background-color:#C0DAD9;" align="center">SUB TOTAL</th>
                    <td style="border: 1px solid #000000;background-color:#C0DAD9;" align="center">-</td>
                    <td style="border: 1px solid #000000;background-color:#C0DAD9;" align="center">0,00</td>
                    <td style="border: 1px solid #000000;background-color:#C0DAD9;" align="center">0,00%</td>
                    <td style="border: 1px solid #000000;background-color:#C0DAD9;" align="center">0,00%</td>
                </tr>
                <tr>
                    <th style="border: 1px solid #000000; font-weight: bold; background-color:#A6A6A6;" align="center"
                        colspan="5">
                        PENYUSUTAN</th>
                </tr>
                <tr>
                    <th style="border: 1px solid #000000" align="center">Penyusutan</th>
                    <td style="border: 1px solid #000000" align="center">-</td>
                    <td style="border: 1px solid #000000" align="center"></td>
                    <td style="border: 1px solid #000000" align="center"></td>
                    <td style="border: 1px solid #000000" align="center"></td>
                </tr>
                <tr>
                    <th style="border: 1px solid #000000; font-weight: bold; background-color:#C0DAD9;" align="center">SUB TOTAL</th>
                    <td style="border: 1px solid #000000;background-color:#C0DAD9;" align="center">-</td>
                    <td style="border: 1px solid #000000;background-color:#C0DAD9;" align="center">0,00</td>
                    <td style="border: 1px solid #000000;background-color:#C0DAD9;" align="center">0,00%</td>
                    <td style="border: 1px solid #000000;background-color:#C0DAD9;" align="center">0,00%</td>
                </tr>
                <tr>
                    <th style="border: 1px solid #000000; font-weight: bold; background-color:#A6A6A6;" align="center"
                        colspan="5">
                        LAIN - LAIN</th>
                </tr>
                <tr>
                    <th style="border: 1px solid #000000" align="center">Sample QC</th>
                    <td style="border: 1px solid #000000" align="center">-</td>
                    <td style="border: 1px solid #000000" align="center"></td>
                    <td style="border: 1px solid #000000" align="center"></td>
                    <td style="border: 1px solid #000000" align="center"></td>
                </tr>
                <tr>
                    <th style="border: 1px solid #000000; font-weight: bold; background-color:#C0DAD9;" align="center">SUB TOTAL</th>
                    <td style="border: 1px solid #000000;background-color:#C0DAD9;" align="center">-</td>
                    <td style="border: 1px solid #000000;background-color:#C0DAD9;" align="center">0,00</td>
                    <td style="border: 1px solid #000000;background-color:#C0DAD9;" align="center">0,00%</td>
                    <td style="border: 1px solid #000000;background-color:#C0DAD9;" align="center">0,00%</td>
                </tr>
                
            </tbody>
        </table>

        <table>
            <tbody>
               
                <tr>
                    <th style="border: 1px solid #000000; font-weight: bold; background-color:#D9D9D9;" align="center">
                        ITEMS</th>
                    <th style="border: 1px solid #000000; font-weight: bold; background-color:#D9D9D9;" align="center">
                        TARGET</th>
                    <th style="border: 1px solid #000000; font-weight: bold; background-color:#D9D9D9;" align="center">
                        BERAT TOTAL (KG)</th>
                    <th style="border: 1px solid #000000; font-weight: bold; background-color:#D9D9D9;" align="center">
                        PRESENTASE TOTAL (%)</th>
                    <th style="border: 1px solid #000000; font-weight: bold; background-color:#D9D9D9;" align="center">
                        DEVIASI (%)</th>
                </tr>
                <tr>
                    <th style="border: 1px solid #000000; font-weight: bold; background-color:#C0DAD9;" align="center">TOTAL PROSES PRODUKSI</th>
                    <td style="border: 1px solid #000000;background-color:#C0DAD9;" align="center">-</td>
                    <td style="border: 1px solid #000000;background-color:#C0DAD9;" align="center">0,00</td>
                    <td style="border: 1px solid #000000;background-color:#C0DAD9;" align="center">0,00%</td>
                    <td style="border: 1px solid #000000;background-color:#C0DAD9;" align="center">0,00%</td>
                </tr>
                
            </tbody>
        </table>

    </div>
    <div>
        <table style=" border-collapse: collapse;">
            <thead>
                <tr>
                    <th style="border: 1px solid #000000; font-weight: bold; background-color:#D9D9D9;" align="center">Dibuat oleh,</th>
                    <th style="border: 1px solid #000000; font-weight: bold; background-color:#D9D9D9;" align="center">Diketahui oleh,</th>
                    <th style="border: 1px solid #000000; font-weight: bold; background-color:#D9D9D9;" align="center">Diperiksa oleh,</th>
                    <th style="border: 1px solid #000000; font-weight: bold; background-color:#D9D9D9;" align="center">Diketahui oleh,</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td style="font-weight: bold; border: 1px solid #000000; " align="center" rowspan="4">Admin Produksi</td>
                    <td style="font-weight: bold; border: 1px solid #000000; " align="center" rowspan="4">Supervisor Produksi</td>
                    <td style="font-weight: bold; border: 1px solid #000000; " align="center" rowspan="4">Warehouse</td>
                    <td style="font-weight: bold; border: 1px solid #000000; " align="center" rowspan="4">Finance</td>
                </tr>
            </tbody>
        </table>
    </div>

</body>

</html>
