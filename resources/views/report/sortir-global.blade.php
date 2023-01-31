<!DOCTYPE html>
<html lang="zxx" class="js">

<head>
    <base href="{{ url('/') }}">
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    {{-- CSRF Token --}}
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'TruSpices Indonesia') }}</title>
    <title>TruSpices Indonesia</title>
    <link rel="shortcut icon" href="{{ asset('lib/images/logo-full.png') }}">
    {{-- Fonts --}}
    <link rel="dns-prefetch" href="//fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css?family=Nunito" rel="stylesheet">
    {{-- StyleSheets --}}
    <link rel="stylesheet" href="{{ asset('lib/css/dashlite-dashboard/dashlite.css?ver=2.9.1') }}">
    <link id="skin-default" rel="stylesheet" href="{{ asset('lib/css/dashlite-dashboard/theme.css?ver=2.9.1') }}">
    <link rel="stylesheet" href="{{ asset('lib/css/main.css') }}">
    <link rel="stylesheet" href="{{ asset('lib/css/paper.css') }}">
    <style>
        @page {
            size: A4 landscape
        }
    </style>
</head>

<body class="A4 landscape">


    {{-- Desain Excel --}}
    <div class="table-responsive my-5 px-5">
        <table class="table">
            <thead class="table-dark text-center">
                <tr>
                    <th colspan="8" align="center">
                        <h3>LAPORAN HARIAN PRODUKSI</h3>
                    </th>
                </tr>
                <tr>
                    <td colspan="8"></td>
                </tr>
                <tr>
                    <th align="left">Nama Bahan Baku</th>
                    <td align="left">: {{ $getLabels->nama_bahan_baku }}</td>
                    <td></td>
                    <th align="left">Anggota Line</th>
                    <th align="left" colspan="2">Absensi</th>
                    <th align="left" colspan="2">Catatan</th>
                </tr>
                <tr>
                    <th align="left">Nama Supplier / No. PO</th>
                    <td align="left">: {{ $getLabels->kode_supplier }} - {{ $getLabels->nama_supplier }} / {{ $getLabels->no_po }}</td>
                    <td></td>
                    <td align="left">1. {{ $dataShareLine->leader }} (Leader)</td>
                    <td align="left" colspan="2">Tidak Masuk</td>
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
                    <td align="left" colspan="2">Datang Telat</td>
                </tr>
                <tr>
                    <th align="left">Supervisor / Line</th>
                    <td align="left">: {{ $dataShareLine->supervisor }} / {{ $dataShareLine->line }}</td>
                    <td></td>
                    <td align="left" colspan="2">Pulang Awal</td>
                </tr>
                <tr>
                    <th align="left">Proses Produksi</th>
                    <td align="left">: Sortir</td>
                    <td></td>
                    <td align="left" colspan="2">Nama :</td>
                </tr>
                <tr>
                    <th align="left">Jam Masuk - Selesai</th>
                    <td align="left">: {{ date('H:i', strtotime($dataShareLine->created_at)) }} - {{ date('H:i', strtotime($pluckLastSorting)) }} WIB</td>
                    <td></td>
                    <td align="left" colspan="2">1.</td>
                </tr>
                <tr>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td align="left" colspan="2">2.</td>
                </tr>
                <tr>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td align="left"colspan="2">3.</td>
                </tr>
                <tr>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td align="left" colspan="2">4.</td>
                </tr>
                <tr>
                    <td colspan="8"></td>
                </tr>
                <tr>
                    <th align="center" rowspan="2">No Sak.</th>
                    <th align="center" rowspan="2">Label</th>
                    <th align="center" rowspan="2">Berat (Kg)</th>
                    <th align="center" rowspan="2">Berat Sak (Kg)</th>
                    <th align="center" colspan="3">Finish Goods</th>
                    <th align="center" colspan="3">Reject</th>
                    <th align="center" rowspan="2">Susut</th>
                    <th align="center" rowspan="2">Deviasi</th>
                </tr>
                <tr>
                    <th align="center">Nama</th>
                    <th align="center">Berat (Kg)</th>
                    <th align="center">(%)</th>
                    <th align="center">Nama</th>
                    <th align="center">Berat (Kg)</th>
                    <th align="center">(%)</th>
                </tr>
            </thead>
            <tbody class="text-center">
                @foreach (json_decode($dataSortingArray) as $key => $dataSortingArray)
                    @if ($key == 0)
                    <tr>
                        <td style="border: 1px solid #000000" align="center">{{ $dataSortingArray->number }}</td>
                        <td style="border: 1px solid #000000" align="center">{{ $dataSortingArray->label }}</td>
                        <td style="border: 1px solid #000000" align="center">{{ $dataSortingArray->cracking_weight }}</td>
                        <td style="border: 1px solid #000000" align="center">{{ $dataSortingArray->sack_weight }}</td>
                        {{-- @if ($dataSortingArray->reprocess_finish == 0)
                            <td  style="border: 1px solid #000000" align="center">{{ $dataSortingArray->product_finish }}</td>
                        @elseif ($dataSortingArray->reprocess_finish >= 1)
                            <td  style="border: 1px solid #000000" align="center">{{ $dataSortingArray->product_finish }} (R{{ $dataSortingArray->reprocess_finish }})</td>
                        @endif --}}
                        <td style="border: 1px solid #000000" align="center">{{ $dataSortingArray->product_finish }}</td>
                        <td style="border: 1px solid #000000" align="center">{{ $dataSortingArray->netto_finish }}</td>
                        <td style="border: 1px solid #000000" align="center">{{ $dataSortingArray->percent_finish }} </td>
                        {{-- @if ($dataSortingArray->reprocess_reject == 0)
                            <td  style="border: 1px solid #000000" align="center">{{ $dataSortingArray->product_reject }}</td>
                        @elseif ($dataSortingArray->reprocess_reject >= 1)
                            <td  style="border: 1px solid #000000" align="center">{{ $dataSortingArray->product_reject }} (R{{ $dataSortingArray->reprocess_reject }})</td>
                        @endif --}}
                        <td style="border: 1px solid #000000" align="center">{{ $dataSortingArray->product_reject }}</td>
                        <td style="border: 1px solid #000000" align="center">{{ $dataSortingArray->netto_reject }}</td>
                        <td style="border: 1px solid #000000" align="center">{{ $dataSortingArray->percent_reject }} </td>
                        <td style="border: 1px solid #000000" align="center">{{ $dataSortingArray->shrink }}</td>
                        <td style="border: 1px solid #000000" align="center">{{ $dataSortingArray->deviation }} </td>
                    </tr>
                    @else
                    <tr>
                        <td style="border: 1px solid #000000" align="center"></td>
                        <td style="border: 1px solid #000000" align="center"></td>
                        <td style="border: 1px solid #000000" align="center"></td>
                        <td style="border: 1px solid #000000" align="center"></td>
                        {{-- @if ($dataSortingArray->reprocess_finish == 0)
                            <td  style="border: 1px solid #000000" align="center">{{ $dataSortingArray->product_finish }}</td>
                        @elseif ($dataSortingArray->reprocess_finish >= 1)
                            <td  style="border: 1px solid #000000" align="center">{{ $dataSortingArray->product_finish }} (R{{ $dataSortingArray->reprocess_finish }})</td>
                        @endif --}}
                        <td style="border: 1px solid #000000" align="center">{{ $dataSortingArray->product_finish }}</td>
                        <td style="border: 1px solid #000000" align="center">{{ $dataSortingArray->netto_finish }}</td>
                        <td style="border: 1px solid #000000" align="center">{{ $dataSortingArray->percent_finish }} </td>
                        {{-- @if ($dataSortingArray->reprocess_reject == 0)
                            <td  style="border: 1px solid #000000" align="center">{{ $dataSortingArray->product_reject }}</td>
                        @elseif ($dataSortingArray->reprocess_reject >= 1)
                            <td  style="border: 1px solid #000000" align="center">{{ $dataSortingArray->product_reject }} (R{{ $dataSortingArray->reprocess_reject }})</td>
                        @endif --}}
                        <td style="border: 1px solid #000000" align="center">{{ $dataSortingArray->product_reject }}</td>
                        <td style="border: 1px solid #000000" align="center">{{ $dataSortingArray->netto_reject }}</td>
                        <td style="border: 1px solid #000000" align="center">{{ $dataSortingArray->percent_reject }}</td>
                        <td style="border: 1px solid #000000" align="center"></td>
                        <td style="border: 1px solid #000000" align="center"></td>
                    </tr>
                    @endif
                @endforeach
            </tbody>
        </table>
    </div>
</body>

</html>
