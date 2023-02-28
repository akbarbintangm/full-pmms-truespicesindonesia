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

    
</head>

<body class="bg-white p-1">

    <div class="table-responsive my-5 px-5">
        <table class="table-borderless">
            <thead class="text-left">
                <tr>
                    <th colspan="5" align="center">
                        <h4>LAPORAN SUMMARY PRODUKSI BY LINE</h4>
                    </th>
                </tr>
                <tr>
                    <td colspan="5"></td>
                </tr>
                <tr>
                    <th>NAMA BAHAN BAKU</th>
                    <td>: {{ $getLabels->nama_bahan_baku }}</td>
                    <th></th>
                    <th>SUPERVISOR / LINE</th>
                    <td>: {{ $dataShareLine->supervisor }} / {{ $dataShareLine->line }}</td>
                </tr>
                <tr>
                    <th>NO. PO</th>
                    <td>: {{ $getLabels->no_po }}</td>
                    <th></th>
                    <th>SHIFT</th>
                    <td>: {{ $dataShareLine->shift }}</td>
                </tr>
                <tr>
                    <th>NAMA SUPPLIER</th>
                    <td>:  {{ $getLabels->kode_supplier }} - {{ $getLabels->nama_supplier }}</td>
                    <th></th>
                    <th>PROSES PRODUKSI</th>
                    <td>: SORTIR, CUTTING, UV</td>
                </tr>
                <tr>
                    <th>TANGGAL. PRODUKSI</th>
                    <td>: {{ date('l, d F Y', strtotime($dataShareLine->created_at)) }}</td>
                    <th></th>
                </tr>
                <tr>
                    <td align="center"></td>
                </tr>
                <tr>
                    <th style="border: 1px solid #000000; font-weight: bold;" align="center">Anggota Line</th>
                    <th style="border: 1px solid #000000; font-weight: bold;" align="center">Absensi</th>
                    <th align="center"></th>
                    <th style="border: 1px solid #000000; font-weight: bold;" align="center" colspan="2">Catatan</th>
                </tr>
                <tr>
                    <td style="border: 1px solid #000000;" align="left">1. {{ $dataShareLine->leader }} (Leader)</td>
                    <td style="border: 1px solid #000000;" align="left">Tidak Masuk</td>
                    <td align="left"></td>
                    <td style="border: 1px solid #000000;" align="left" colspan="2" rowspan="8"></td>
                </tr>
                <tr>
                    <td style="border: 1px solid #000000; vertical-align: top;" align="left" rowspan="7">
                        @foreach ($usersForLine as $key => $usersForLine)
                            {{ $key + 2 }}. {{ $usersForLine->name }} (Anggota) <br>
                        @endforeach
                    </td>
                    <td style="border: 1px solid #000000;" align="left">Datang Telat</td>
                </tr>
                <tr>
                    <td style="border: 1px solid #000000;" align="left">Pulang Awal</td>

                </tr>
                <tr>
                    <td style="border: 1px solid #000000; font-weight: bold;" align="left">Nama :</td>

                </tr>
                <tr>
                    <td style="border: 1px solid #000000;" align="left">1.</td>

                </tr>
                <tr>
                    <td style="border: 1px solid #000000;" align="left">2.</td>

                </tr>
                <tr>
                    <td style="border: 1px solid #000000;" align="left">3.</td>

                </tr>
                <tr>
                    <td style="border: 1px solid #000000;" align="left">4.</td>

                </tr>
            </thead>
        </table>
    </div>
    <div>
        {{-- Sortir --}}
        <table>
            <thead>
                <tr>
                    <th style="border: 1px solid #000000; font-weight: bold; background-color:#5bb1f3;" align="center" colspan="7">
                        PROSES SORTIR</th>
                    <th style="border: 1px solid #000000; font-weight: bold; background-color:#5bb1f3;" align="left" colspan="5">
                        Jam Masuk - Selesai : ........ - .........</th>
                </tr>
                <tr>
                    <th align="center" style="border: 1px solid #000000; font-weight: bold;" rowspan="2">No Sak.</th>
                    <th align="center" style="border: 1px solid #000000; font-weight: bold;" rowspan="2">Label</th>
                    <th align="center" style="border: 1px solid #000000; font-weight: bold;" rowspan="2">Berat (Kg)</th>
                    <th align="center" style="border: 1px solid #000000; font-weight: bold;" rowspan="2">Berat Sak (Kg)</th>
                    <th align="center" style="border: 1px solid #000000; font-weight: bold;" colspan="3">Finish Goods</th>
                    <th align="center" style="border: 1px solid #000000; font-weight: bold;" colspan="3">Reject</th>
                    <th align="center" style="border: 1px solid #000000; font-weight: bold;" rowspan="2">Susut</th>
                    <th align="center" style="border: 1px solid #000000; font-weight: bold;" rowspan="2">Deviasi</th>
                </tr>
                <tr>
                    <th align="center" style="border: 1px solid #000000; font-weight: bold;">Nama</th>
                    <th align="center" style="border: 1px solid #000000; font-weight: bold;">Berat (Kg)</th>
                    <th align="center" style="border: 1px solid #000000; font-weight: bold;">(%)</th>
                    <th align="center" style="border: 1px solid #000000; font-weight: bold;">Nama</th>
                    <th align="center" style="border: 1px solid #000000; font-weight: bold;">Berat (Kg)</th>
                    <th align="center" style="border: 1px solid #000000; font-weight: bold;">(%)</th>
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
        {{-- Cutting --}}
        <table>
            <thead>
                <tr>
                    <th style="border: 1px solid #000000; font-weight: bold; background-color:#5bb1f3;" align="center" colspan="7">
                        PROSES CUTTING</th>
                    <th style="border: 1px solid #000000; font-weight: bold; background-color:#5bb1f3;" align="left" colspan="5">
                        Jam Masuk - Selesai : ........ - .........</th>
                </tr>
            </thead>
            <tbody class="text-center">
                <tr>
                    <td style="border: 1px solid #000000; font-weight: bold;" align="center">INPUT</td>
                    <td align="center" style="border: 1px solid #000000; background-color: #C0DAD9; font-weight: bold;">{{ $dataInputTotalWeight }} Kg</td>
                </tr>
                <tr>
                    <td align="center" style="border: 1px solid #000000; font-weight: bold; background-color: #A6A6A6;">MATERIAL PRODUK</td>
                    {{-- <td align="center" style="border: 1px solid #000000; font-weight: bold; background-color: #A6A6A6">TARGET</td> --}}
                    <td align="center" style="border: 1px solid #000000; font-weight: bold; background-color: #A6A6A6">BERAT (KG)</td>
                    <td align="center" style="border: 1px solid #000000; font-weight: bold; background-color: #A6A6A6">PRESENTASE (%)</td>
                    <td align="center" style="border: 1px solid #000000; font-weight: bold; background-color: #A6A6A6">DEVIASI (%)</td>
                </tr>
                @foreach (json_decode($dataCuttingProduct) as $key => $dataCuttingProduct)
                    <tr>
                        <td align="center" style="border: 1px solid #000000;">{{ $dataCuttingProduct->product }}</td>
                        {{-- <td align="center" style="border: 1px solid #000000;">{{ $dataCuttingProduct->target }}</td> --}}
                        <td align="center" style="border: 1px solid #000000;">{{ $dataCuttingProduct->netto }}</td>
                        <td align="center" style="border: 1px solid #000000;">{{ $dataCuttingProduct->percent }} </td>
                        <td align="center" style="border: 1px solid #000000;">{{ $dataCuttingProduct->deviation }} </td>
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
                    <td align="center" style="border: 1px solid #000000; font-weight: bold; background-color: #A6A6A6;">PRESENTASE (%)</td>
                    <td align="center" style="border: 1px solid #000000; font-weight: bold; background-color: #A6A6A6;">DEVIASI (%)</td>
                </tr>
                @foreach (json_decode($dataCuttingByProduct) as $key => $dataCuttingByProduct)
                    <tr>
                        <td align="center" style="border: 1px solid #000000;">{{ $dataCuttingByProduct->product }}</td>
                        {{-- <td align="center" style="border: 1px solid #000000;">{{ $dataCuttingByProduct->target }}</td> --}}
                        <td align="center" style="border: 1px solid #000000;">{{ $dataCuttingByProduct->netto }}</td>
                        <td align="center" style="border: 1px solid #000000;">{{ $dataCuttingByProduct->percent }} </td>
                        <td align="center" style="border: 1px solid #000000;">{{ $dataCuttingByProduct->deviation }} </td>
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
                    {{-- <td align="center" style="border: 1px solid #000000; background-color: #C0DAD9; font-weight: bold" ></td> --}}
                    <td align="center" style="border: 1px solid #000000; background-color: #C0DAD9; font-weight: bold">{{ $finalSumShrink }}</td>
                    <td align="center" style="border: 1px solid #000000; background-color: #C0DAD9; font-weight: bold">{{ $calcPercentsShrink }} %</td>
                    <td align="center" style="border: 1px solid #000000; background-color: #C0DAD9; font-weight: bold"></td>
                </tr>

            </tbody>
        </table>
        {{-- UV --}}
        <table>
            <thead>
                <tr>
                    <th style="border: 1px solid #000000; font-weight: bold; background-color:#5bb1f3;" align="center" colspan="7">
                        PROSES UV</th>
                    <th style="border: 1px solid #000000; font-weight: bold; background-color:#5bb1f3;" align="left" colspan="5">
                        Jam Masuk - Selesai : ........ - .........</th>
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
    <div>
        <table style=" border-collapse: collapse;">
            <thead>
                <tr>
                    <th style="border: 1px solid #000000; font-weight: bold; background-color:#D9D9D9;" align="center">Dibuat oleh,</th>
                    <th style="border: 1px solid #000000; font-weight: bold; background-color:#D9D9D9;" align="center">Diketahui oleh,</th>
                    <th style="border: 1px solid #000000; font-weight: bold; background-color:#D9D9D9;" align="center" colspan="2">Diperiksa oleh,</th>
                    <th style="border: 1px solid #000000; font-weight: bold; background-color:#D9D9D9;" align="center">Diketahui oleh,</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td style="font-weight: bold; border: 1px solid #000000; " align="center" rowspan="4">Admin Produksi</td>
                    <td style="font-weight: bold; border: 1px solid #000000; " align="center" rowspan="4">Supervisor Produksi</td>
                    <td style="font-weight: bold; border: 1px solid #000000; " align="center" rowspan="4" colspan="2">HR/GA &amp; Adm. Manager</td>
                    <td style="font-weight: bold; border: 1px solid #000000; " align="center" rowspan="4">Finance</td>
                </tr>
            </tbody>
        </table>
    </div>
</body>

</html>
