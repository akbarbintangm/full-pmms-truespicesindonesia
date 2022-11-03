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
                    <td align="left">: {{ $getLabels->kode_supplier }} - {{ $getLabels->nama_supplier }} /
                        {{ $getLabels->no_po }}</td>
                    <td></td>
                    <td align="left">1. {{ $dataShareLine->leader }} (Leader)</td>
                </tr>
                <tr>
                    <th align="left">Tgl. Produksi / Shift</th>
                    <td align="left">: {{ date('l, d F Y', strtotime($dataShareLine->created_at)) }} /
                        {{ $dataShareLine->shift }}</td>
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
                    <td align="left">: {{ date('H:i', strtotime($pluckFirstUltraviolet)) }} -
                        {{ date('H:i', strtotime($pluckLastUltraviolet)) }} WIB</td>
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

            </thead>
            <tbody class="text-center">
                <tr>
                    <td style="border: 1px solid #000000; font-weight: bold;" align="center">INPUT</td>

                    <td align="center" style="border: 1px solid #000000; background-color: #C0DAD9; font-weight: bold;">{{ $dataInputTotalWeight }} Kg</td>
                </tr>
                <tr>
                    <td align="center" style="border: 1px solid #000000; font-weight: bold; background-color: #A6A6A6;">MATERIAL PRODUK</td>
                    {{-- <td>TARGET</td> --}}
                    <td align="center" style="border: 1px solid #000000; font-weight: bold; background-color: #A6A6A6">BERAT (KG)</td>
                    <td align="center" style="border: 1px solid #000000; font-weight: bold; background-color: #A6A6A6">PRESENTASE (%)</td>
                    <td align="center" style="border: 1px solid #000000; font-weight: bold; background-color: #A6A6A6">DEVIASI (%)</td>
                </tr>
                @foreach (json_decode($dataUltravioletProduct) as $key => $dataUltravioletProduct)
                    <tr>
                        <td align="center" style="border: 1px solid #000000;">{{ $dataUltravioletProduct->product }}</td>
                        {{-- <td align="center" style="border: 1px solid #000000;">{{ $dataUltravioletProduct->target }}</td> --}}
                        <td align="center" style="border: 1px solid #000000;">{{ $dataUltravioletProduct->netto }}</td>
                        <td align="center" style="border: 1px solid #000000;">{{ $dataUltravioletProduct->percent }} %</td>
                        <td align="center" style="border: 1px solid #000000;">{{-- {{ $dataUltravioletProduct->deviation }} % --}}</td>
                    </tr>
                @endforeach
                <tr>
                    <td style="border: 1px solid #000000; font-weight: bold; background-color:#C0DAD9;" align="center">SUB TOTAL</td>
                    {{-- <td style="border: 1px solid #000000; font-weight: bold; background-color:#C0DAD9;" align="center"></td> --}}
                    <td style="border: 1px solid #000000; font-weight: bold; background-color:#C0DAD9;" align="center">{{ $subTotalProductNetto }} Kg</td>
                    <td style="border: 1px solid #000000; font-weight: bold; background-color:#C0DAD9;" align="center">{{ $subTotalProductPercent }} %</td>
                    <td style="border: 1px solid #000000; font-weight: bold; background-color:#C0DAD9;" align="center"></td>
                </tr>
                <tr>
                    <td align="center" style="border: 1px solid #000000; font-weight: bold; background-color: #A6A6A6;">MATERIAL BY PRODUK</td>
                    {{-- <td align="center" style="border: 1px solid #000000; font-weight: bold; background-color: #A6A6A6;">TARGET</td> --}}
                    <td align="center" style="border: 1px solid #000000; font-weight: bold; background-color: #A6A6A6;">BERAT (KG)</td>
                    <td align="center" style="border: 1px solid #000000; font-weight: bold; background-color: #A6A6A6;">PROSENTASE (%)</td>
                    <td align="center" style="border: 1px solid #000000; font-weight: bold; background-color: #A6A6A6;">DEVIASI (%)</td>
                </tr>
                @foreach (json_decode($dataUltravioletByProduct) as $key => $dataUltravioletByProduct)
                    <tr>
                        <td align="center" style="border: 1px solid #000000;">{{ $dataUltravioletByProduct->product }}</td>
                        {{-- <td align="center" style="border: 1px solid #000000;">{{ $dataUltravioletByProduct->target }}</td> --}}
                        <td align="center" style="border: 1px solid #000000;">{{ $dataUltravioletByProduct->netto }}</td>
                        <td align="center" style="border: 1px solid #000000;">{{ $dataUltravioletByProduct->percent }} %</td>
                        <td align="center" style="border: 1px solid #000000;">{{-- {{ $dataUltravioletByProduct->deviation }}  --}}</td>
                    </tr>
                @endforeach
                <tr>
                    <td style="border: 1px solid #000000; font-weight: bold; background-color:#C0DAD9;" align="center">SUB TOTAL</td>
                    {{-- <td style="border: 1px solid #000000; font-weight: bold; background-color:#C0DAD9;" align="center"></td> --}}
                    <td style="border: 1px solid #000000; font-weight: bold; background-color:#C0DAD9;" align="center">{{ $subTotalByProductNetto }} Kg</td>
                    <td style="border: 1px solid #000000; font-weight: bold; background-color:#C0DAD9;" align="center">{{ $subTotalByProductPercent }} %</td>
                    <td style="border: 1px solid #000000; font-weight: bold; background-color:#C0DAD9;" align="center"></td>
                </tr>
                <tr>
                    <td align="center" style="border: 1px solid #000000; font-weight: bold;">SUSUT</td>
                    <td align="center" style="border: 1px solid #000000; background-color: #C0DAD9; font-weight: bold">{{ $finalSumShrink }} Kg</td>
                    <td align="center" style="border: 1px solid #000000; background-color: #C0DAD9; font-weight: bold">{{ $calcPercentsShrink }} %</td>
                    <td align="center" style="border: 1px solid #000000; background-color: #C0DAD9; font-weight: bold"></td>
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
