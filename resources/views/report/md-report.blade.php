<!DOCTYPE html>
<html lang="zxx" class="js">

<head>
    <base href="{{ url('/') }}">
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    {{-- CSRF Token --}}
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'TruSpices Indonesia') }}</title>
    {{-- <title>TruSpices Indonesia</title> --}}
    {{-- <link rel="shortcut icon" href="{{ asset('lib/images/logo-full.png') }}"> --}}
    {{-- Fonts --}}
    <link rel="dns-prefetch" href="//fonts.gstatic.com">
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
                    <th colspan="8" align="center">
                        <h3>FORM SERAH TERIMA BARANG HASIL PRODUKSI KEPADA WAREHOUSE </h3>
                    </th>
                </tr>
                <tr>
                    <td colspan="8"></td>
                </tr>
                <tr>
                    <td colspan="8"></td>
                </tr>
                <tr>
                    <th align="left">NAMA PRODUK</th>
                    <td align="left">: NUTMEG FRUIT</td>
                    <td align="left">HMD 133</td>
                    <td></td>
                    <th align="left">TANGGAL PRODUKSI</th>
                    <td align="left">: {{ date('l, d M Y') }}</td>
                    <td align="left">Doc.No.: FRM.PRO.01.02, Rev.03</td>
                </tr>
                <tr>
                    <th align="left">JENIS PRODUK</th>
                    <td align="left">: <del> NEW PRODUK</del> / REPROSES PRODUK <sup>*) Coret Salah Satu</sup></td>
                    <td></td>
                    <td></td>
                    <th align="left">SHIFT</th>
                    <td align="left">: 1</td>
                    {{-- <td align="center"><img src="" alt=""></td>? --}}
                </tr>
                <tr>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <th align="left">SUPERVISOR PRODUKSI</th>
                    <td align="left">: RIO</td>
                </tr>
                <tr>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <th align="left">PALLET</th>
                    <td align="left">: 94</td>
                </tr>
            </thead>
        </table>
    </div>
    <div>
        <table>
            <thead>
                <tr>
                    <th align="center" style="border: 1px solid #000000; font-weight: bold" rowspan="4">NO</th>
                    <th align="center" style="border: 1px solid #000000; font-weight: bold" rowspan="2" colspan="2">NOMER BAG HASIL PRODUKSI (INPUT BY PRODUCTION DEPT.)</th>
                    <th align="center" style="border: 1px solid #000000; font-weight: bold" colspan="3">WAREHOUSE STEP - 1</th>
                    <th align="center" style="border: 1px solid #000000; font-weight: bold" colspan="4">WAREHOUSE STEP - 2</th>

                </tr>
                <tr>

                    <th align="center" style="border: 1px solid #000000; font-weight: bold">VERIFIKASI TIMBANGAN</th>
                    <th align="center" style="border: 1px solid #000000; font-weight: bold" colspan="2">METAL DETECTOR CHECKING</th>
                    <th align="center" style="border: 1px solid #000000; font-weight: bold">JIKA PASS METAL DETECTOR</th>
                    <th align="center" style="border: 1px solid #000000; font-weight: bold" colspan="3">JIKA NOT PASS METAL DETECTOR</th>
                </tr>
                <tr>
                    <td align="center" style="border: 1px solid #000000; font-weight: bold" rowspan="2">NOMER BAG HASIL PRODUKSI</td>
                    <td align="center" style="border: 1px solid #000000; font-weight: bold" rowspan="2">BERAT (KG)</td>
                    <td align="center" style="border: 1px solid #000000; font-weight: bold" rowspan="2">BERAT SAAT TERIMA (KG)</td>
                    <td align="center" style="border: 1px solid #000000; font-weight: bold" rowspan="2">PASS/ NO PASS (CENTANG/SILANG)</td>
                    <td align="center" style="border: 1px solid #000000; font-weight: bold" rowspan="2">DILAKUKAN OLEH</td>
                    <td></td>
                    <td align="center" style="border: 1px solid #000000;" colspan="3">RETUR KE PRODUKSI</td>

                </tr>
                <tr>
                    <td align="center" style="border: 1px solid #000000; font-weight: bold">NOMOR RACKING</td>
                    <td align="center" style="border: 1px solid #000000; font-weight: bold">DISERAHKAN OLEH PIC WAREHOUSE</td>
                    <td align="center" style="border: 1px solid #000000; font-weight: bold">JAM DIKEMBALIKAN KEPADA PRODUCTION</td>
                    <td align="center" style="border: 1px solid #000000; font-weight: bold">DITERIMA OLEH PIC PRODUCTION</td>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td style="border: 1px solid #000000" align="center">1</td>
                    <td style="border: 1px solid #000000" align="center">Y.NMF.HMD.0133/160123/Ai.1/004</td>
                    <td style="border: 1px solid #000000" align="center">10</td>
                    <td style="border: 1px solid #000000" align="center">10</td>
                    <td style="border: 1px solid #000000" align="center">&#10004;</td>
                    <td style="border: 1px solid #000000" align="center">-</td>
                    <td style="border: 1px solid #000000" align="center">-</td>
                    <td style="border: 1px solid #000000" align="center">-</td>
                    <td style="border: 1px solid #000000" align="center">-</td>
                    <td style="border: 1px solid #000000" align="center">-</td>

                </tr>
                <tr>
                    <td style="border: 1px solid #000000" align="center">2</td>
                    <td style="border: 1px solid #000000" align="center">Y.NMF.HMD.0133/160123/Ai.1/004</td>
                    <td style="border: 1px solid #000000" align="center">10</td>
                    <td style="border: 1px solid #000000" align="center">10</td>
                    <td style="border: 1px solid #000000" align="center">&#10008;</td>
                    <td style="border: 1px solid #000000" align="center">-</td>
                    <td style="border: 1px solid #000000" align="center">-</td>
                    <td style="border: 1px solid #000000" align="center">-</td>
                    <td style="border: 1px solid #000000" align="center">-</td>
                    <td style="border: 1px solid #000000" align="center">-</td>

                </tr>
            </tbody>
        </table>
    </div>
    <div>
        <table>
            <thead>
                <tr></tr>
                <tr>
                    <td align="center">Dibuat oleh,</td>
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
                    <td align="center">(Staff Warehouse)</td>
                </tr>
            </tbody>
        </table>
    </div>
</body>

</html>
