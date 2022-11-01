<!DOCTYPE html>
<html lang="zxx" class="js">

<head>
    <base href="{{ url('/') }}">
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    {{-- CSRF Token --}}
    <meta name="csrf-token" content="{{ csrf_token() }}">
    {{-- <title>{{ config('app.name', 'TruSpices Indonesia') }}</title> --}}
    <title>TruSpices Indonesia</title>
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
        <table class="table">
            <thead class="table-dark text-center">
                <tr>
                    <th colspan="7" align="center">
                        <h3>LAPORAN HARIAN PRODUKSI</h3>
                    </th>
                </tr>
                <tr>
                    <td colspan="7"></td>
                </tr>
                <tr>
                    <th align="left">Nama Bahan Baku</th>
                    <td align="left">: {{ $getLabels->nama_bahan_baku }}</td>
                    <td></td>
                    <th align="left">Anggota Line</th>
                </tr>
                <tr>
                    <th align="left">Nama Supplier / No. PO</th>
                    <td align="left">: {{ $getLabels->kode_supplier }} - {{ $getLabels->nama_supplier }} / {{ $getLabels->no_po }}</td>
                    <td></td>
                    <td align="left">1. {{ $dataShareLine->leader }} (Leader)</td>
                </tr>
                <tr>
                    <th align="left">Tgl. Produksi / Shift</th>
                    <td align="left">: {{ date('l, d F Y', strtotime($dataShareLine->created_at)) }} / {{ $dataShareLine->shift }}</td>
                    <td></td>
                    <td align="left" rowspan="7" style="vertical-align: top;">
                        @foreach ($usersForLine as $key => $usersForLine)
                            {{ $key + 2 }}. {{ $usersForLine->name }} (Anggota) <br>
                        @endforeach
                    </td>
                </tr>
                <tr>
                    <th align="left">Supervisor / Line</th>
                    <td align="left">: {{ $dataShareLine->supervisor }} / {{ $dataShareLine->line }}</td>
                    <td></td>
                </tr>
                <tr>
                    <th align="left">Proses Produksi</th>
                    <td align="left">: UV</td>
                    <td></td>
                </tr>
                <tr>
                    <th align="left">Jam Masuk - Selesai</th>
                    <td align="left">: {{ date('H:i', strtotime($pluckFirstUltraviolet)) }} - {{ date('H:i', strtotime($pluckLastUltraviolet)) }} WIB</td>
                    <td></td>
                </tr>
                <tr>
                    <td></td>
                    <td></td>
                    <td></td>
                </tr>
                <tr>
                    <td></td>
                    <td></td>
                    <td></td>
                </tr>
                <tr>
                    <td></td>
                    <td></td>
                    <td></td>
                </tr>
                <tr>
                    <td colspan="7"></td>
                </tr>
                {{-- <tr>
                    <th align="center" rowspan="2">No.</th>
                    <th align="center" colspan="4">Finish Goods</th>
                    <th align="center" colspan="3">Reject</th>
                    <th align="center" rowspan="2">Susut</th>
                </tr>
                <tr>
                    <th align="center">Nama</th>
                    <th align="center">Berat Sebelum (Kg)</th>
                    <th align="center">Berat Setelah (Kg)</th>
                    <th align="center">(%)</th>
                    <th align="center">Nama</th>
                    <th align="center">Berat(Kg)</th>
                    <th align="center">(%)</th>
                </tr> --}}
            </thead>
            <tbody class="text-center">
                <tr>
                    <td>INPUT</td>
                    <td>{{ $dataInputTotalWeight }} Kg</td>
                </tr>
                <tr>
                    <td>MATERIAL PRODUK</td>
                    <td>TARGET</td>
                    <td>BERAT (KG)</td>
                    <td>PROSENTASE (%)</td>
                    <td>DEVIASI (%)</td>
                </tr>
                @foreach (json_decode($dataUltravioletProduct) as $key => $dataUltravioletProduct)
                    <tr>
                        <td>{{ $dataUltravioletProduct->product }}</td>
                        <td>{{ $dataUltravioletProduct->target }}</td>
                        <td>{{ $dataUltravioletProduct->netto }} Kg</td>
                        <td>{{ $dataUltravioletProduct->percent }} %</td>
                        <td>{{-- {{ $dataUltravioletProduct->deviation }} % --}}</td>
                    </tr>
                @endforeach
                <tr>
                    <td>SUB TOTAL</td>
                    <td></td>
                    <td>{{ $subTotalProductNetto }} Kg</td>
                    <td>{{ $subTotalProductPercent }} %</td>
                    <td></td>
                </tr>
                <tr>
                    <td>MATERIAL PRODUK</td>
                    <td>TARGET</td>
                    <td>BERAT (KG)</td>
                    <td>PROSENTASE (%)</td>
                    <td>DEVIASI (%)</td>
                </tr>
                @foreach (json_decode($dataUltravioletByProduct) as $key => $dataUltravioletByProduct)
                    <tr>
                        <td>{{ $dataUltravioletByProduct->product }}</td>
                        <td>{{ $dataUltravioletByProduct->target }}</td>
                        <td>{{ $dataUltravioletByProduct->netto }} Kg</td>
                        <td>{{ $dataUltravioletByProduct->percent }} %</td>
                        <td>{{-- {{ $dataUltravioletByProduct->deviation }} % --}}</td>
                    </tr>
                @endforeach
                <tr>
                    <td>SUB TOTAL</td>
                    <td></td>
                    <td>{{ $subTotalByProductNetto }} Kg</td>
                    <td>{{ $subTotalByProductPercent }} %</td>
                    <td></td>
                </tr>
                <tr>
                    <td colspan="2">SUSUT = </td>
                    <td>{{ $finalSumShrink }} Kg</td>
                    <td>{{ $calcPercentsShrink }} %</td>
                    <td></td>
                </tr>
                {{-- @foreach (json_decode($dataUVArray) as $key => $dataUVArray)
                    @if ($dataUVArray->shrink != '' || $dataUVArray->shrink != null)
                        <tr>
                            <td style="border: 1px solid #000000" align="center">{{ $dataUVArray->number }}</td>
                            <td style="border: 1px solid #000000" align="center">{{ $dataUVArray->product_finish }}</td>
                            <td style="border: 1px solid #000000" align="center">{{ $dataUVArray->finish_total }}</td>
                            <td style="border: 1px solid #000000" align="center">{{ $dataUVArray->finish_netto }}</td>
                            <td style="border: 1px solid #000000" align="center">{{ $dataUVArray->percent_finish }}</td>
                            <td style="border: 1px solid #000000" align="center">{{ $dataUVArray->product_reject }}</td>
                            <td style="border: 1px solid #000000" align="center">{{ $dataUVArray->reject_netto }}</td>
                            <td style="border: 1px solid #000000" align="center">{{ $dataUVArray->percent_reject }}</td>
                            <td align="center">{{ $dataUVArray->shrink }}</td>
                        </tr>
                    @endif
                @endforeach --}}
            </tbody>
        </table>
    </div>
</body>

</html>
