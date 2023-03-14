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
                    <th align="center" colspan="10">
                        <h3>FORM SERAH TERIMA BARANG HASIL PRODUKSI KEPADA WAREHOUSE </h3>
                    </th>
                </tr>
                <tr>
                    <td colspan="10"></td>
                </tr>
                <tr>
                    <td colspan="10"></td>
                </tr>
                <tr>
                    <th align="left" style="font-weight: bold">NAMA PRODUK</th>
                    <td align="left">: {{ $dataLabel->nama_bahan_baku }}</td>
                    <td align="left">{{ $dataLabel->kode_supplier }} {{ $dataLabel->no_po }}</td>
                    <td></td>
                    <th align="left" style="font-weight: bold">TANGGAL PRODUKSI</th>
                    <td align="left">: {{ date('l, d M Y', strtotime($dataMetalDetector->date_metal_detector)) }}</td>
                    <td align="left">Doc.No.: FRM.PRO.01.02, Rev.0</td>
                </tr>
                <tr>
                    <th align="left" style="font-weight: bold">JENIS PRODUK</th>
                    <td align="left">: NEW PRODUK / REPROSES PRODUK <span> *)Coret Salah Satu</span></td>
                    <td></td>
                    <td></td>
                    <th align="left" style="font-weight: bold">SHIFT</th>
                    <td align="left">: {{ str_replace('Shift ', '', $dataMetalDetector->shifts) }}</td>
                </tr>
                <tr>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <th align="left" style="font-weight: bold">SUPERVISOR PRODUKSI</th>
                    <td align="left">: {{ $dataMetalDetector->name }}</td>
                </tr>
                <tr>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <th align="left" style="font-weight: bold">PALLET</th>
                    <td align="left">: {{ $dataMetalDetector->pallet_code }}</td>
                </tr>
            </thead>
        </table>
    </div>
    <div>
        <table>
            <thead>
                <tr>
                    <th align="center" rowspan="4" style="vertical-align: center; border: 1px solid #000000; font-weight: bold">NO</th>
                    <th align="center" colspan="2" rowspan="2" style="vertical-align: center; border: 1px solid #000000; font-weight: bold">NOMER BAG HASIL PRODUKSI (INPUT BY PRODUCTION DEPT.)</th>
                    <th align="center" colspan="3" style="vertical-align: center; border: 1px solid #000000; font-weight: bold">WAREHOUSE STEP - 1</th>
                    <th align="center" colspan="5" style="vertical-align: center; border: 1px solid #000000; font-weight: bold">WAREHOUSE STEP - 2</th>
                </tr>
                <tr>
                    <th align="center" style="vertical-align: center; border: 1px solid #000000; font-weight: bold">VERIFIKASI TIMBANGAN</th>
                    <th align="center" colspan="2" style="vertical-align: center; border: 1px solid #000000; font-weight: bold">METAL DETECTOR CHECKING</th>
                    <th align="center" colspan="2" style="vertical-align: center; border: 1px solid #000000; font-weight: bold">JIKA PASS METAL DETECTOR</th>
                    <th align="center" colspan="3" style="vertical-align: center; border: 1px solid #000000; font-weight: bold">JIKA NOT PASS METAL DETECTOR</th>
                </tr>
                <tr>
                    <td align="center" rowspan="2" style="vertical-align: center; border: 1px solid #000000; font-weight: bold">NOMER BAG HASIL PRODUKSI</td>
                    <td align="center" rowspan="2" style="vertical-align: center; border: 1px solid #000000; font-weight: bold">BERAT (KG)</td>
                    <td align="center" rowspan="2" style="vertical-align: center; border: 1px solid #000000; font-weight: bold">BERAT SAAT TERIMA (KG)</td>
                    <td align="center" rowspan="2" style="vertical-align: center; border: 1px solid #000000; font-weight: bold">PASS/ NO PASS (CENTANG/SILANG)</td>
                    <td align="center" rowspan="2" style="vertical-align: center; border: 1px solid #000000; font-weight: bold">DILAKUKAN OLEH</td>
                    <td colspan="2"></td>
                    <td align="center" colspan="3" style="vertical-align: center; border: 1px solid #000000;">RETUR KE PRODUKSI</td>
                </tr>
                <tr>
                    <td align="center" style="vertical-align: center; border: 1px solid #000000; font-weight: bold">NOMOR PALLET</td>
                    <td align="center" style="vertical-align: center; border: 1px solid #000000; font-weight: bold">NOMOR RACKING</td>
                    <td align="center" style="vertical-align: center; border: 1px solid #000000; font-weight: bold">DISERAHKAN OLEH PIC WAREHOUSE</td>
                    <td align="center" style="vertical-align: center; border: 1px solid #000000; font-weight: bold">JAM DIKEMBALIKAN KEPADA PRODUCTION</td>
                    <td align="center" style="vertical-align: center; border: 1px solid #000000; font-weight: bold">DITERIMA OLEH PIC PRODUCTION</td>
                </tr>
            </thead>
            <tbody>
                @foreach ($dataDetailMetalDetector as $key => $dataDetailMetalDetector)
                    <tr>
                        <td align="center" style="border: 1px solid #000000; font-size: 16px; font-weight: bold;">{{ $key + 1 }}</td>
                        <td align="center" style="border: 1px solid #000000; font-size: 16px; font-weight: bold;">{{ $dataDetailMetalDetector->label_sample }}</td>
                        <td align="center" style="border: 1px solid #000000; font-size: 16px; font-weight: bold;">{{ $dataDetailMetalDetector->hasil_sampel }}</td>
                        <td align="center" style="border: 1px solid #000000; font-size: 16px; font-weight: bold;">{{ $dataDetailMetalDetector->hasil_sampel }}</td>
                        <td align="center" style="border: 1px solid #000000; font-size: 16px; font-weight: bold;">
                            @if ($dataDetailMetalDetector->status_sack != null)
                                @if ($dataDetailMetalDetector->status_sack == 1)
                                    &#10004;
                                @elseif ($dataDetailMetalDetector->status_sack == 2)
                                    &#10008;
                                @else
                                @endif
                            @else
                            @endif
                        </td>
                        <td align="center" style="border: 1px solid #000000; font-size: 16px; font-weight: bold;"></td>
                        <td align="center" style="border: 1px solid #000000; font-size: 16px; font-weight: bold;"></td>
                        <td align="center" style="border: 1px solid #000000; font-size: 16px; font-weight: bold;"></td>
                        <td align="center" style="border: 1px solid #000000; font-size: 16px; font-weight: bold;"></td>
                        <td align="center" style="border: 1px solid #000000; font-size: 16px; font-weight: bold;"></td>
                        <td align="center" style="border: 1px solid #000000; font-size: 16px; font-weight: bold;"></td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div>
        <table>
            <thead>
                <tr>
                    <td align="center" colspan="2" style="font-weight: bold; font-size: 16px;">DISERAHKAN OLEH,</td>
                    <td align="center" colspan="3" style="font-weight: bold; font-size: 16px;">DIBUAT OLEH,</td>
                    <td align="center" colspan="2" style="font-weight: bold; font-size: 16px;">DITERIMA OLEH,</td>
                    <td align="center" colspan="2" style="font-weight: bold; font-size: 16px;">DIKETAHUI OLEH,</td>
                    <td align="center" colspan="2" style="font-weight: bold; font-size: 16px; border: 1px solid #000000">NOTES :</td>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td rowspan="3" colspan="2"><br></td>
                    <td rowspan="3" colspan="3"><br></td>
                    <td rowspan="3" colspan="2"><br></td>
                    <td rowspan="3" colspan="2"><br></td>
                    <td rowspan="4" colspan="2" style="border: 1px solid #000000"><br></td>
                </tr>
                <tr>
                    <td></td>
                </tr>
                <tr>
                    <td></td>
                </tr>
                <tr>
                    <td align="center" style="font-weight: bold; font-size: 16px;" colspan="2"></td>
                    <td align="center" style="font-weight: bold; font-size: 16px;" colspan="3">(PIC Produksi)</td>
                    <td align="center" style="font-weight: bold; font-size: 16px;" colspan="2">(PIC Warehouse)</td>
                    <td align="center" style="font-weight: bold; font-size: 16px;" colspan="2">(Supervisor)</td>
                    <td></td>
                </tr>
            </tbody>
        </table>
    </div>
</body>

</html>
