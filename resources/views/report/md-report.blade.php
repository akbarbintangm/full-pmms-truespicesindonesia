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
                    <th align="center" colspan="8">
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
                    <td align="left">: {{ $dataProduct->produk_bahan_baku }}</td>
                    <td align="left">{{ $dataLabel->kode_supplier }} {{ $dataLabel->no_po }}</td>
                    <td></td>
                    <th align="left">TANGGAL PRODUKSI</th>
                    <td align="left">: {{ date('l, d M Y', strtotime($dataMetalDetector->date_metal_detector)) }}</td>
                    <td align="left">Doc.No.: FRM.PRO.01.02, Rev.03</td>
                </tr>
                <tr>
                    <th align="left">JENIS PRODUK</th>
                    <td align="left">: <del> NEW PRODUK</del> / REPROSES PRODUK <sup>*) Coret Salah Satu</sup></td>
                    <td></td>
                    <td></td>
                    <th align="left">SHIFT</th>
                    <td align="left">: {{ str_replace('Shift ', '', $dataMetalDetector->shifts) }}</td>
                    {{-- <td align="center"><img src="" alt=""></td>? --}}
                </tr>
                <tr>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <th align="left">SUPERVISOR PRODUKSI</th>
                    <td align="left">: {{ $dataMetalDetector->name }}</td>
                </tr>
                <tr>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <th align="left">PALLET</th>
                    <td align="left">: {{ $dataMetalDetector->pallet_code }}</td>
                </tr>
            </thead>
        </table>
    </div>
    <div>
        <table>
            <thead>
                <tr>
                    <th align="center" rowspan="4" style="border: 1px solid #000000; font-weight: bold">NO</th>
                    <th align="center" colspan="2" rowspan="2" style="border: 1px solid #000000; font-weight: bold">NOMER BAG HASIL PRODUKSI (INPUT BY PRODUCTION DEPT.)</th>
                    <th align="center" colspan="3" style="border: 1px solid #000000; font-weight: bold">WAREHOUSE STEP - 1</th>
                    <th align="center" colspan="4" style="border: 1px solid #000000; font-weight: bold">WAREHOUSE STEP - 2</th>
                </tr>
                <tr>
                    <th align="center" style="border: 1px solid #000000; font-weight: bold">VERIFIKASI TIMBANGAN</th>
                    <th align="center" colspan="2" style="border: 1px solid #000000; font-weight: bold">METAL DETECTOR CHECKING</th>
                    <th align="center" style="border: 1px solid #000000; font-weight: bold">JIKA PASS METAL DETECTOR</th>
                    <th align="center" colspan="3" style="border: 1px solid #000000; font-weight: bold">JIKA NOT PASS METAL DETECTOR</th>
                </tr>
                <tr>
                    <td align="center" rowspan="2" style="border: 1px solid #000000; font-weight: bold">NOMER BAG HASIL PRODUKSI</td>
                    <td align="center" rowspan="2" style="border: 1px solid #000000; font-weight: bold">BERAT (KG)</td>
                    <td align="center" rowspan="2" style="border: 1px solid #000000; font-weight: bold">BERAT SAAT TERIMA (KG)</td>
                    <td align="center" rowspan="2" style="border: 1px solid #000000; font-weight: bold">PASS/ NO PASS (CENTANG/SILANG)</td>
                    <td align="center" rowspan="2" style="border: 1px solid #000000; font-weight: bold">DILAKUKAN OLEH</td>
                    <td></td>
                    <td align="center" colspan="3" style="border: 1px solid #000000;">RETUR KE PRODUKSI</td>
                </tr>
                <tr>
                    <td align="center" style="border: 1px solid #000000; font-weight: bold">NOMOR RACKING</td>
                    <td align="center" style="border: 1px solid #000000; font-weight: bold">DISERAHKAN OLEH PIC WAREHOUSE</td>
                    <td align="center" style="border: 1px solid #000000; font-weight: bold">JAM DIKEMBALIKAN KEPADA PRODUCTION</td>
                    <td align="center" style="border: 1px solid #000000; font-weight: bold">DITERIMA OLEH PIC PRODUCTION</td>
                </tr>
            </thead>
            <tbody>
                @foreach ($dataDetailMetalDetector as $key => $dataDetailMetalDetector)
                    <tr>
                        <td align="center" style="border: 1px solid #000000">{{ $key + 1 }}</td>
                        <td align="center" style="border: 1px solid #000000">{{ $dataDetailMetalDetector->label_sample }}</td>
                        <td align="center" style="border: 1px solid #000000">{{ $dataDetailMetalDetector->hasil_sampel }}</td>
                        <td align="center" style="border: 1px solid #000000">{{ $dataDetailMetalDetector->hasil_sampel }}</td>
                        <td align="center" style="border: 1px solid #000000">
                            @if ($dataDetailMetalDetector->status_sack == 1)
                                &#10004;
                            @else
                                &#10008;
                            @endif
                        </td>
                        <td align="center" style="border: 1px solid #000000"></td>
                        <td align="center" style="border: 1px solid #000000"></td>
                        <td align="center" style="border: 1px solid #000000"></td>
                        <td align="center" style="border: 1px solid #000000"></td>
                        <td align="center" style="border: 1px solid #000000"></td>
                    </tr>
                @endforeach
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
