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
                    <td>: {{ $rawMaterials->nama_bahan_baku }}</td>
                    <th></th>
                    <th>SUPERVISOR</th>
                    <td>: {{ $supervisor->name }}</td>
                </tr>
                <tr>
                    <th>NO. PO</th>
                    <td>: {{ $labels->no_po }}</td>
                    <th></th>
                    <th>SHIFT/LINE</th>
                    <td>: {{ $shift->shift }}/{{ $lines }}</td>
                </tr>
                <tr>
                    <th>NAMA SUPPLIER</th>
                    <td>: {{ $supplier->nama_supplier }}</td>
                    <th></th>
                    <th>PROSES PRODUKSI</th>
                    <td>: SORTIR, CUTTING, UV</td>
                </tr>
                <tr>
                    <th>TANGGAL. PRODUKSI</th>
                    <td>: {{ date('l, d M Y', strtotime($getDate)) }}</td>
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
                    <th style="border: 1px solid #000000; font-weight: bold; background-color:#5bb1f3;" align="center"
                        colspan="3">
                        PROSES SORTIR</th>
                    <th style="border: 1px solid #000000; font-weight: bold; background-color:#5bb1f3;" align="left"
                        colspan="2">
                        Jam Masuk - Selesai : ........ - .........</th>
                </tr>
            </thead>
            <tbody class="text-center">
                <tr>
                    <td style="border: 1px solid #000000; font-weight: bold;" align="center">INPUT</td>
                    <td style="font-weight: bold;" align="center">{{ $dataInputTotalWeightSorting }}</td>
                    <td style="font-weight: bold" align="center"></td>
                    <td style="background-color: #C0DAD9;" align="center" colspan="2"></td>
                </tr>
                <tr>
                    <td align="center" style="border: 1px solid #000000; font-weight: bold; background-color: #D9D9D9;">
                        MATERIAL PRODUK</td>
                    <td align="center" style="border: 1px solid #000000; font-weight: bold; background-color: #D9D9D9">
                        TARGET</td>
                    <td align="center" style="border: 1px solid #000000; font-weight: bold; background-color: #D9D9D9">
                        BERAT (KG)</td>
                    <td align="center" style="border: 1px solid #000000; font-weight: bold; background-color: #D9D9D9">
                        PRESENTASE (%)</td>
                    <td align="center" style="border: 1px solid #000000; font-weight: bold; background-color: #D9D9D9">
                        DEVIASI (%)</td>
                </tr>
                @foreach (json_decode($dataSortingProduct) as $key => $dataSortingProduct)
                    <tr>
                        <td align="center" style="border: 1px solid #000000;">{{ $dataSortingProduct->product }}</td>
                        <td align="center" style="border: 1px solid #000000;">{{ $dataSortingProduct->target }}</td>
                        <td align="center" style="border: 1px solid #000000;">{{ $dataSortingProduct->netto }}</td>
                        <td align="center" style="border: 1px solid #000000;"></td>
                        <td align="center" style="border: 1px solid #000000;">{{ $dataSortingProduct->deviation }}</td>
                    </tr>
                @endforeach
                <tr>
                    <td style="border: 1px solid #000000; font-weight: bold; background-color:#C0DAD9;" align="center">
                        SUB TOTAL</td>
                    <td style="border: 1px solid #000000; font-weight: bold; background-color:#C0DAD9;" align="center">
                    </td>
                    <td style="border: 1px solid #000000; font-weight: bold; background-color:#C0DAD9;" align="center">
                        {{ $subTotalProductNettoSorting }}</td>
                    <td style="border: 1px solid #000000; font-weight: bold; background-color:#C0DAD9;" align="center">
                        </td>
                    <td style="border: 1px solid #000000; font-weight: bold; background-color:#C0DAD9;" align="center">
                    </td>
                </tr>
                <tr>
                    <td align="center"
                        style="border: 1px solid #000000; font-weight: bold; background-color: #D9D9D9;">MATERIAL BY
                        PRODUK</td>
                    <td align="center"
                        style="border: 1px solid #000000; font-weight: bold; background-color: #D9D9D9;">TARGET</td>
                    <td align="center"
                        style="border: 1px solid #000000; font-weight: bold; background-color: #D9D9D9;">BERAT (KG)
                    </td>
                    <td align="center"
                        style="border: 1px solid #000000; font-weight: bold; background-color: #D9D9D9;">PRESENTASE (%)
                    </td>
                    <td align="center"
                        style="border: 1px solid #000000; font-weight: bold; background-color: #D9D9D9;">DEVIASI (%)
                    </td>
                </tr>
                @foreach (json_decode($dataSortingByProduct) as $key => $dataSortingByProduct)
                    <tr>
                        <td align="center" style="border: 1px solid #000000;">{{ $dataSortingByProduct->product }}
                        </td>
                        <td align="center" style="border: 1px solid #000000;">{{ $dataSortingByProduct->target }}
                        </td>
                        <td align="center" style="border: 1px solid #000000;">{{ $dataSortingByProduct->netto }}</td>
                        <td align="center" style="border: 1px solid #000000;">
                        </td>
                        <td align="center" style="border: 1px solid #000000;">{{ $dataSortingByProduct->deviation }}
                        </td>
                    </tr>
                @endforeach
                <tr>
                    <td style="border: 1px solid #000000; font-weight: bold; background-color:#C0DAD9;"
                        align="center">SUB TOTAL</td>
                    <td style="border: 1px solid #000000; font-weight: bold; background-color:#C0DAD9;"
                        align="center"></td>
                    <td style="border: 1px solid #000000; font-weight: bold; background-color:#C0DAD9;"
                        align="center">{{ $subTotalByProductNettoSorting }}</td>
                    <td style="border: 1px solid #000000; font-weight: bold; background-color:#C0DAD9;"
                        align="center"></td>
                    <td style="border: 1px solid #000000; font-weight: bold; background-color:#C0DAD9;"
                        align="center"></td>
                </tr>
                <tr>
                    <td align="center" style="border: 1px solid #000000; font-weight: bold;">SUSUT</td>
                    <td align="center"
                        style="border: 1px solid #000000; background-color: #C0DAD9; font-weight: bold"></td>
                    <td align="center"
                        style="border: 1px solid #000000; background-color: #C0DAD9; font-weight: bold">
                        {{ $finalSumShrinkSorting }}</td>
                    <td align="center"
                        style="border: 1px solid #000000; background-color: #C0DAD9; font-weight: bold">
                        </td>
                    <td align="center"
                        style="border: 1px solid #000000; background-color: #C0DAD9; font-weight: bold"></td>
                </tr>
            </tbody>
        </table>
        {{-- Cutting --}}
        <table>
            <thead>
                <tr>
                    <th style="border: 1px solid #000000; font-weight: bold; background-color:#5bb1f3;" align="center"
                        colspan="3">
                        PROSES CUTTING</th>
                    <th style="border: 1px solid #000000; font-weight: bold; background-color:#5bb1f3;" align="left"
                        colspan="2">
                        Jam Masuk - Selesai : ........ - .........</th>
                </tr>
            </thead>
            <tbody class="text-center">
                <tr>
                    <td style="border: 1px solid #000000; font-weight: bold;" align="center">INPUT</td>
                    <td style="font-weight: bold;" align="center">{{ $dataInputTotalWeightCutting }} KG</td>
                    <td style="font-weight: bold" align="center"></td>
                    <td style="background-color: #C0DAD9;" align="center" colspan="2"></td>
                </tr>
                <tr>
                    <td align="center"
                        style="border: 1px solid #000000; font-weight: bold; background-color: #D9D9D9;">MATERIAL
                        PRODUK</td>
                    <td align="center"
                        style="border: 1px solid #000000; font-weight: bold; background-color: #D9D9D9">TARGET</td>
                    <td align="center"
                        style="border: 1px solid #000000; font-weight: bold; background-color: #D9D9D9">BERAT (KG)</td>
                    <td align="center"
                        style="border: 1px solid #000000; font-weight: bold; background-color: #D9D9D9">PRESENTASE (%)
                    </td>
                    <td align="center"
                        style="border: 1px solid #000000; font-weight: bold; background-color: #D9D9D9">DEVIASI (%)
                    </td>
                </tr>
                @foreach (json_decode($dataCuttingProduct) as $key => $dataCuttingProduct)
                    <tr>
                        <td align="center" style="border: 1px solid #000000;">{{ $dataCuttingProduct->product }}</td>
                        <td align="center" style="border: 1px solid #000000;">{{ $dataCuttingProduct->target }}</td>
                        <td align="center" style="border: 1px solid #000000;">{{ $dataCuttingProduct->netto }}</td>
                        <td align="center" style="border: 1px solid #000000;">{{ $dataCuttingProduct->percent }} %
                        </td>
                        <td align="center" style="border: 1px solid #000000;">{{ $dataCuttingProduct->deviation }}
                        </td>
                    </tr>
                @endforeach
                <tr>
                    <td style="border: 1px solid #000000; font-weight: bold; background-color:#C0DAD9;"
                        align="center">SUB TOTAL</td>
                    <td style="border: 1px solid #000000; font-weight: bold; background-color:#C0DAD9;"
                        align="center"></td>
                    <td style="border: 1px solid #000000; font-weight: bold; background-color:#C0DAD9;"
                        align="center">{{ $subTotalProductNettoCutting }} KG</td>
                    <td style="border: 1px solid #000000; font-weight: bold; background-color:#C0DAD9;"
                        align="center">{{ $subTotalProductPercentCutting }} %</td>
                    <td style="border: 1px solid #000000; font-weight: bold; background-color:#C0DAD9;"
                        align="center"></td>
                </tr>
                <tr>
                    <td align="center"
                        style="border: 1px solid #000000; font-weight: bold; background-color: #D9D9D9;">MATERIAL BY
                        PRODUK</td>
                    <td align="center"
                        style="border: 1px solid #000000; font-weight: bold; background-color: #D9D9D9;">TARGET</td>
                    <td align="center"
                        style="border: 1px solid #000000; font-weight: bold; background-color: #D9D9D9;">BERAT (KG)
                    </td>
                    <td align="center"
                        style="border: 1px solid #000000; font-weight: bold; background-color: #D9D9D9;">PRESENTASE (%)
                    </td>
                    <td align="center"
                        style="border: 1px solid #000000; font-weight: bold; background-color: #D9D9D9;">DEVIASI (%)
                    </td>
                </tr>
                @foreach (json_decode($dataCuttingByProduct) as $key => $dataCuttingByProduct)
                    <tr>
                        <td align="center" style="border: 1px solid #000000;">{{ $dataCuttingByProduct->product }}
                        </td>
                        <td align="center" style="border: 1px solid #000000;">{{ $dataCuttingByProduct->target }}
                        </td>
                        <td align="center" style="border: 1px solid #000000;">{{ $dataCuttingByProduct->netto }}</td>
                        <td align="center" style="border: 1px solid #000000;">{{ $dataCuttingByProduct->percent }} %
                        </td>
                        <td align="center" style="border: 1px solid #000000;">{{ $dataCuttingByProduct->deviation }}
                        </td>
                    </tr>
                @endforeach
                <tr>
                    <td style="border: 1px solid #000000; font-weight: bold; background-color:#C0DAD9;"
                        align="center">SUB TOTAL</td>
                    <td style="border: 1px solid #000000; font-weight: bold; background-color:#C0DAD9;"
                        align="center"></td>
                    <td style="border: 1px solid #000000; font-weight: bold; background-color:#C0DAD9;"
                        align="center">{{ $subTotalByProductNettoCutting }} KG</td>
                    <td style="border: 1px solid #000000; font-weight: bold; background-color:#C0DAD9;"
                        align="center">{{ $subTotalByProductPercentCutting }} %</td>
                    <td style="border: 1px solid #000000; font-weight: bold; background-color:#C0DAD9;"
                        align="center"></td>
                </tr>
                <tr>
                    <td align="center" style="border: 1px solid #000000; font-weight: bold;">SUSUT</td>
                    <td align="center"
                        style="border: 1px solid #000000; background-color: #C0DAD9; font-weight: bold"></td>
                    <td align="center"
                        style="border: 1px solid #000000; background-color: #C0DAD9; font-weight: bold">
                        {{ $finalSumShrinkCutting }}</td>
                    <td align="center"
                        style="border: 1px solid #000000; background-color: #C0DAD9; font-weight: bold">
                        {{ $calcPercentsShrinkCutting }} %</td>
                    <td align="center"
                        style="border: 1px solid #000000; background-color: #C0DAD9; font-weight: bold"></td>
                </tr>
            </tbody>
        </table>
        {{-- UV --}}
        <table>
            <thead>
                <tr>
                    <th style="border: 1px solid #000000; font-weight: bold; background-color:#5bb1f3;" align="center"
                        colspan="3">
                        PROSES UV</th>
                    <th style="border: 1px solid #000000; font-weight: bold; background-color:#5bb1f3;" align="left"
                        colspan="2">
                        Jam Masuk - Selesai : ........ - .........</th>
                </tr>
            </thead>
            <tbody class="text-center">
                <tr>
                    <td style="border: 1px solid #000000; font-weight: bold;" align="center">INPUT</td>
                    <td style="font-weight: bold;" align="center">{{ $dataInputTotalWeightUltraviolet }} KG</td>
                    <td style="font-weight: bold" align="center"></td>
                    <td style="background-color: #C0DAD9;" align="center" colspan="2"></td>
                </tr>
                <tr>
                    <td align="center"
                        style="border: 1px solid #000000; font-weight: bold; background-color: #D9D9D9;">MATERIAL
                        PRODUK</td>
                    <td align="center"
                        style="border: 1px solid #000000; font-weight: bold; background-color: #D9D9D9;">TARGET</td>
                    <td align="center"
                        style="border: 1px solid #000000; font-weight: bold; background-color: #D9D9D9">BERAT (KG)</td>
                    <td align="center"
                        style="border: 1px solid #000000; font-weight: bold; background-color: #D9D9D9">PRESENTASE (%)
                    </td>
                    <td align="center"
                        style="border: 1px solid #000000; font-weight: bold; background-color: #D9D9D9">DEVIASI (%)
                    </td>
                </tr>
                @foreach (json_decode($dataUltravioletProduct) as $key => $dataUltravioletProduct)
                    <tr>
                        <td align="center" style="border: 1px solid #000000;">{{ $dataUltravioletProduct->product }}
                        </td>
                        <td align="center" style="border: 1px solid #000000;">{{ $dataUltravioletProduct->target }}
                        </td>
                        <td align="center" style="border: 1px solid #000000;">{{ $dataUltravioletProduct->netto }}
                        </td>
                        <td align="center" style="border: 1px solid #000000;">{{ $dataUltravioletProduct->percent }}
                            %</td>
                        <td align="center" style="border: 1px solid #000000;">
                            {{ $dataUltravioletProduct->deviation }}</td>
                    </tr>
                @endforeach
                <tr>
                    <td style="border: 1px solid #000000; font-weight: bold; background-color:#C0DAD9;"
                        align="center">SUB TOTAL</td>
                    <td style="border: 1px solid #000000; font-weight: bold; background-color:#C0DAD9;"
                        align="center"></td>
                    <td style="border: 1px solid #000000; font-weight: bold; background-color:#C0DAD9;"
                        align="center">{{ $subTotalProductNettoUltraviolet }} KG</td>
                    <td style="border: 1px solid #000000; font-weight: bold; background-color:#C0DAD9;"
                        align="center">{{ $subTotalProductPercentUltraviolet }} %</td>
                    <td style="border: 1px solid #000000; font-weight: bold; background-color:#C0DAD9;"
                        align="center"></td>
                </tr>
                <tr>
                    <td align="center"
                        style="border: 1px solid #000000; font-weight: bold; background-color: #D9D9D9;">MATERIAL BY
                        PRODUK</td>
                    <td align="center"
                        style="border: 1px solid #000000; font-weight: bold; background-color: #D9D9D9;">TARGET</td>
                    <td align="center"
                        style="border: 1px solid #000000; font-weight: bold; background-color: #D9D9D9;">BERAT (KG)
                    </td>
                    <td align="center"
                        style="border: 1px solid #000000; font-weight: bold; background-color: #D9D9D9;">PROSENTASE (%)
                    </td>
                    <td align="center"
                        style="border: 1px solid #000000; font-weight: bold; background-color: #D9D9D9;">DEVIASI (%)
                    </td>
                </tr>
                @foreach (json_decode($dataUltravioletByProduct) as $key => $dataUltravioletByProduct)
                    <tr>
                        <td align="center" style="border: 1px solid #000000;">
                            {{ $dataUltravioletByProduct->product }}</td>
                        <td align="center" style="border: 1px solid #000000;">{{ $dataUltravioletByProduct->target }}
                        </td>
                        <td align="center" style="border: 1px solid #000000;">{{ $dataUltravioletByProduct->netto }}
                        </td>
                        <td align="center" style="border: 1px solid #000000;">
                            {{ $dataUltravioletByProduct->percent }} %</td>
                        <td align="center" style="border: 1px solid #000000;">
                            {{ $dataUltravioletByProduct->deviation }}</td>
                    </tr>
                @endforeach
                <tr>
                    <td style="border: 1px solid #000000; font-weight: bold; background-color:#C0DAD9;"
                        align="center">SUB TOTAL</td>
                    <td style="border: 1px solid #000000; font-weight: bold; background-color:#C0DAD9;"
                        align="center"></td>
                    <td style="border: 1px solid #000000; font-weight: bold; background-color:#C0DAD9;"
                        align="center">{{ $subTotalByProductNettoUltraviolet }} KG</td>
                    <td style="border: 1px solid #000000; font-weight: bold; background-color:#C0DAD9;"
                        align="center">{{ $subTotalByProductPercentUltraviolet }} %</td>
                    <td style="border: 1px solid #000000; font-weight: bold; background-color:#C0DAD9;"
                        align="center"></td>
                </tr>
                <tr>
                    <td align="center" style="border: 1px solid #000000; font-weight: bold;">SUSUT</td>
                    <td align="center"
                        style="border: 1px solid #000000; background-color: #C0DAD9; font-weight: bold"></td>
                    <td align="center"
                        style="border: 1px solid #000000; background-color: #C0DAD9; font-weight: bold">
                        {{ $finalSumShrinkUltraviolet }} KG</td>
                    <td align="center"
                        style="border: 1px solid #000000; background-color: #C0DAD9; font-weight: bold">
                        {{ $calcPercentsShrinkUltraviolet }} %</td>
                    <td align="center"
                        style="border: 1px solid #000000; background-color: #C0DAD9; font-weight: bold"></td>
                </tr>
            </tbody>
        </table>

    </div>
    <div>
        <table style=" border-collapse: collapse;">
            <thead>
                <tr>
                    <th style="border: 1px solid #000000; font-weight: bold; background-color:#D9D9D9;"
                        align="center">Dibuat oleh,</th>
                    <th style="border: 1px solid #000000; font-weight: bold; background-color:#D9D9D9;"
                        align="center">Diketahui oleh,</th>
                    <th style="border: 1px solid #000000; font-weight: bold; background-color:#D9D9D9;" align="center"
                        colspan="2">Diperiksa oleh,</th>
                    <th style="border: 1px solid #000000; font-weight: bold; background-color:#D9D9D9;"
                        align="center">Diketahui oleh,</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td style="font-weight: bold; border: 1px solid #000000; " align="center" rowspan="4">Admin
                        Produksi</td>
                    <td style="font-weight: bold; border: 1px solid #000000; " align="center" rowspan="4">
                        Supervisor Produksi</td>
                    <td style="font-weight: bold; border: 1px solid #000000; " align="center" rowspan="4"
                        colspan="2">HR/GA &amp; Adm. Manager</td>
                    <td style="font-weight: bold; border: 1px solid #000000; " align="center" rowspan="4">Finance
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</body>

</html>
