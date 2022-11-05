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
                    <td>: {{ $rawMaterials->nama_bahan_baku }}</td>
                    <th></th>
                    <th>SUPERVISOR</th>
                    <td>: {{ $supervisor->name }}</td>
                </tr>
                <tr>
                    <th>NO. PO</th>
                    <td>: {{ $labels->no_po }}</td>
                    <th></th>
                    <th>SHIFT</th>
                    <td>: {{ $shift->shift }}</td>
                </tr>
                <tr>
                    <th>NAMA SUPPLIER</th>
                    <td>: {{ $supplier->nama_supplier }}</td>
                    <th></th>
                    <th>JUMLAH MANPOWER</th>
                    <td>: {{ $totalManPower }} Orang</td>
                </tr>
                <tr>
                    <th>TANGGAL. PRODUKSI</th>
                    <td>: {{ date('l, d M Y') }}</td>
                    <th></th>
                    <th>JAM KERJA</th>
                    <td>: {{ $workHours }} JAM</td>
                </tr>
            </thead>
        </table>
    </div>
    <div>
        {{-- Cracking --}}
        <table>
            <thead>
                <tr>
                    <th style="border: 1px solid #000000; font-weight: bold; background-color:#FFFF00;" align="center" colspan="5">
                        PROSES CRACKING</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <th style="font-weight: bold" align="center">INPUT</th>
                    <td style="font-weight: bold" align="center">{{ $totalSumCrackingByLabelAndShift }} KG</td>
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
                    <th style="border: 1px solid #000000; font-weight: bold; background-color:#D9D9D9;" align="center" colspan="2">KETERANGAN</th>
                </tr>
                @foreach (json_decode($dataCrackingProduct) as $key => $dataCrackingProduct)
                    <tr>
                        <th style="border: 1px solid #000000" align="center">{{ $dataCrackingProduct->product }}</th>
                        <td style="border: 1px solid #000000" align="center">{{ $dataCrackingProduct->netto }}</td>
                        <td style="border: 1px solid #000000" align="center">{{ $dataCrackingProduct->percent }}</td>
                        <td style="border: 1px solid #000000" align="center" colspan="2" rowspan="2"></td>
                    </tr>
                @endforeach
                <tr>
                    <th style="border: 1px solid #000000; font-weight: bold; background-color:#C0DAD9;" align="center">TOTAL</th>
                    <td style="border: 1px solid #000000; background-color:#C0DAD9;font-weight: bold;" align="center">{{ $sumCrackingByLabelAndShift }}</td>
                    <td style="border: 1px solid #000000; background-color:#C0DAD9;font-weight: bold;" align="center"></td>
                </tr>
                <tr>
                    <th style="font-weight: bold" align="center">SUSUT</th>
                    <td style="font-weight: bold; background-color:#C0DAD9;" align="center">{{ $sumShrinkCrackingByLabelAndShift }} KG</td>
                    <td style="font-weight: bold; background-color:#C0DAD9;" align="center">{{ $calcForShrinkPercents }} %</td>
                    <td style="border: 1px solid #000000" align="center" colspan="2"></td>
                </tr>
            </tbody>
        </table>
        {{-- Sortir --}}
        <table>
            <thead>
                <tr>
                    <th style="border: 1px solid #000000; font-weight: bold; background-color:#FFFF00;" align="center" colspan="5">
                        PROSES SORTIR</th>
                </tr>
            </thead>
            <tbody class="text-center">
                <tr>
                    <td style="border: 1px solid #000000; font-weight: bold;" align="center">INPUT</td>
                    <td style="font-weight: bold;" align="center">{{ $dataInputTotalWeightSorting }} KG</td>
                    <td style="font-weight: bold" align="center">WAKTU</td>
                    <td style="background-color: #C0DAD9;" align="center" colspan="2">07:00 - 07:15</td>
                </tr>
                <tr>
                    <td align="center" style="border: 1px solid #000000; font-weight: bold; background-color: #D9D9D9;">MATERIAL PRODUK</td>
                    <td align="center" style="border: 1px solid #000000; font-weight: bold; background-color: #D9D9D9">TARGET</td>
                    <td align="center" style="border: 1px solid #000000; font-weight: bold; background-color: #D9D9D9">BERAT (KG)</td>
                    <td align="center" style="border: 1px solid #000000; font-weight: bold; background-color: #D9D9D9">PRESENTASE (%)</td>
                    <td align="center" style="border: 1px solid #000000; font-weight: bold; background-color: #D9D9D9">DEVIASI (%)</td>
                </tr>
                @foreach (json_decode($dataSortingProduct) as $key => $dataSortingProduct)
                    <tr>
                        <td align="center" style="border: 1px solid #000000;">{{ $dataSortingProduct->product }}</td>
                        <td align="center" style="border: 1px solid #000000;">{{ $dataSortingProduct->target }}</td>
                        <td align="center" style="border: 1px solid #000000;">{{ $dataSortingProduct->netto }}</td>
                        <td align="center" style="border: 1px solid #000000;">{{ $dataSortingProduct->percent }} %</td>
                        <td align="center" style="border: 1px solid #000000;">{{ $dataSortingProduct->deviation }}</td>
                    </tr>
                @endforeach
                <tr>
                    <td style="border: 1px solid #000000; font-weight: bold; background-color:#C0DAD9;" align="center">SUB TOTAL</td>
                    <td style="border: 1px solid #000000; font-weight: bold; background-color:#C0DAD9;" align="center"></td>
                    <td style="border: 1px solid #000000; font-weight: bold; background-color:#C0DAD9;" align="center">{{ $subTotalProductNettoSorting }} KG</td>
                    <td style="border: 1px solid #000000; font-weight: bold; background-color:#C0DAD9;" align="center">{{ $subTotalProductPercentSorting }} %</td>
                    <td style="border: 1px solid #000000; font-weight: bold; background-color:#C0DAD9;" align="center"></td>
                </tr>
                <tr>
                    <td align="center" style="border: 1px solid #000000; font-weight: bold; background-color: #D9D9D9;">MATERIAL BY PRODUK</td>
                    <td align="center" style="border: 1px solid #000000; font-weight: bold; background-color: #D9D9D9;">TARGET</td>
                    <td align="center" style="border: 1px solid #000000; font-weight: bold; background-color: #D9D9D9;">BERAT (KG)</td>
                    <td align="center" style="border: 1px solid #000000; font-weight: bold; background-color: #D9D9D9;">PRESENTASE (%)</td>
                    <td align="center" style="border: 1px solid #000000; font-weight: bold; background-color: #D9D9D9;">DEVIASI (%)</td>
                </tr>
                @foreach (json_decode($dataSortingByProduct) as $key => $dataSortingByProduct)
                    <tr>
                        <td align="center" style="border: 1px solid #000000;">{{ $dataSortingByProduct->product }}</td>
                        <td align="center" style="border: 1px solid #000000;">{{ $dataSortingByProduct->target }}</td>
                        <td align="center" style="border: 1px solid #000000;">{{ $dataSortingByProduct->netto }}</td>
                        <td align="center" style="border: 1px solid #000000;">{{ $dataSortingByProduct->percent }} %</td>
                        <td align="center" style="border: 1px solid #000000;">{{ $dataSortingByProduct->deviation }}</td>
                    </tr>
                @endforeach
                <tr>
                    <td style="border: 1px solid #000000; font-weight: bold; background-color:#C0DAD9;" align="center">SUB TOTAL</td>
                    <td style="border: 1px solid #000000; font-weight: bold; background-color:#C0DAD9;" align="center"></td>
                    <td style="border: 1px solid #000000; font-weight: bold; background-color:#C0DAD9;" align="center">{{ $subTotalByProductNettoSorting }} KG</td>
                    <td style="border: 1px solid #000000; font-weight: bold; background-color:#C0DAD9;" align="center">{{ $subTotalByProductPercentSorting }} %</td>
                    <td style="border: 1px solid #000000; font-weight: bold; background-color:#C0DAD9;" align="center"></td>
                </tr>
                <tr>
                    <td align="center" style="border: 1px solid #000000; font-weight: bold;">SUSUT</td>
                    <td align="center" style="border: 1px solid #000000; background-color: #C0DAD9; font-weight: bold"></td>
                    <td align="center" style="border: 1px solid #000000; background-color: #C0DAD9; font-weight: bold">{{ $finalSumShrinkSorting }}</td>
                    <td align="center" style="border: 1px solid #000000; background-color: #C0DAD9; font-weight: bold">{{ $calcPercentsShrinkSorting }} %</td>
                    <td align="center" style="border: 1px solid #000000; background-color: #C0DAD9; font-weight: bold"></td>
                </tr>
            </tbody>
        </table>
        {{-- Cutting --}}
        <table>
            <thead>
                <tr>
                    <th style="border: 1px solid #000000; font-weight: bold; background-color:#FFFF00;" align="center" colspan="5">
                        PROSES CUTTING</th>
                </tr>
            </thead>
            <tbody class="text-center">
                <tr>
                    <td style="border: 1px solid #000000; font-weight: bold;" align="center">INPUT</td>
                    <td style="font-weight: bold;" align="center">{{ $dataInputTotalWeightCutting }} KG</td>
                    <td style="font-weight: bold" align="center">WAKTU</td>
                    <td style="background-color: #C0DAD9;" align="center" colspan="2">07:00 - 07:15</td>
                </tr>
                <tr>
                    <td align="center" style="border: 1px solid #000000; font-weight: bold; background-color: #D9D9D9;">MATERIAL PRODUK</td>
                    <td align="center" style="border: 1px solid #000000; font-weight: bold; background-color: #D9D9D9">TARGET</td>
                    <td align="center" style="border: 1px solid #000000; font-weight: bold; background-color: #D9D9D9">BERAT (KG)</td>
                    <td align="center" style="border: 1px solid #000000; font-weight: bold; background-color: #D9D9D9">PRESENTASE (%)</td>
                    <td align="center" style="border: 1px solid #000000; font-weight: bold; background-color: #D9D9D9">DEVIASI (%)</td>
                </tr>
                @foreach (json_decode($dataCuttingProduct) as $key => $dataCuttingProduct)
                    <tr>
                        <td align="center" style="border: 1px solid #000000;">{{ $dataCuttingProduct->product }}</td>
                        <td align="center" style="border: 1px solid #000000;">{{ $dataCuttingProduct->target }}</td>
                        <td align="center" style="border: 1px solid #000000;">{{ $dataCuttingProduct->netto }}</td>
                        <td align="center" style="border: 1px solid #000000;">{{ $dataCuttingProduct->percent }} %</td>
                        <td align="center" style="border: 1px solid #000000;">{{ $dataCuttingProduct->deviation }}</td>
                    </tr>
                @endforeach
                <tr>
                    <td style="border: 1px solid #000000; font-weight: bold; background-color:#C0DAD9;" align="center">SUB TOTAL</td>
                    <td style="border: 1px solid #000000; font-weight: bold; background-color:#C0DAD9;" align="center"></td>
                    <td style="border: 1px solid #000000; font-weight: bold; background-color:#C0DAD9;" align="center">{{ $subTotalProductNettoCutting }} KG</td>
                    <td style="border: 1px solid #000000; font-weight: bold; background-color:#C0DAD9;" align="center">{{ $subTotalProductPercentCutting }} %</td>
                    <td style="border: 1px solid #000000; font-weight: bold; background-color:#C0DAD9;" align="center"></td>
                </tr>
                <tr>
                    <td align="center" style="border: 1px solid #000000; font-weight: bold; background-color: #D9D9D9;">MATERIAL BY PRODUK</td>
                    <td align="center" style="border: 1px solid #000000; font-weight: bold; background-color: #D9D9D9;">TARGET</td>
                    <td align="center" style="border: 1px solid #000000; font-weight: bold; background-color: #D9D9D9;">BERAT (KG)</td>
                    <td align="center" style="border: 1px solid #000000; font-weight: bold; background-color: #D9D9D9;">PRESENTASE (%)</td>
                    <td align="center" style="border: 1px solid #000000; font-weight: bold; background-color: #D9D9D9;">DEVIASI (%)</td>
                </tr>
                @foreach (json_decode($dataCuttingByProduct) as $key => $dataCuttingByProduct)
                    <tr>
                        <td align="center" style="border: 1px solid #000000;">{{ $dataCuttingByProduct->product }}</td>
                        <td align="center" style="border: 1px solid #000000;">{{ $dataCuttingByProduct->target }}</td>
                        <td align="center" style="border: 1px solid #000000;">{{ $dataCuttingByProduct->netto }}</td>
                        <td align="center" style="border: 1px solid #000000;">{{ $dataCuttingByProduct->percent }} %</td>
                        <td align="center" style="border: 1px solid #000000;">{{ $dataCuttingByProduct->deviation }}</td>
                    </tr>
                @endforeach
                <tr>
                    <td style="border: 1px solid #000000; font-weight: bold; background-color:#C0DAD9;" align="center">SUB TOTAL</td>
                    <td style="border: 1px solid #000000; font-weight: bold; background-color:#C0DAD9;" align="center"></td>
                    <td style="border: 1px solid #000000; font-weight: bold; background-color:#C0DAD9;" align="center">{{ $subTotalByProductNettoCutting }} KG</td>
                    <td style="border: 1px solid #000000; font-weight: bold; background-color:#C0DAD9;" align="center">{{ $subTotalByProductPercentCutting }} %</td>
                    <td style="border: 1px solid #000000; font-weight: bold; background-color:#C0DAD9;" align="center"></td>
                </tr>
                <tr>
                    <td align="center" style="border: 1px solid #000000; font-weight: bold;">SUSUT</td>
                    <td align="center" style="border: 1px solid #000000; background-color: #C0DAD9; font-weight: bold"></td>
                    <td align="center" style="border: 1px solid #000000; background-color: #C0DAD9; font-weight: bold">{{ $finalSumShrinkCutting }}</td>
                    <td align="center" style="border: 1px solid #000000; background-color: #C0DAD9; font-weight: bold">{{ $calcPercentsShrinkCutting }} %</td>
                    <td align="center" style="border: 1px solid #000000; background-color: #C0DAD9; font-weight: bold"></td>
                </tr>
            </tbody>
        </table>
        {{-- UV --}}
        <table>
            <thead>
                <tr>
                    <th style="border: 1px solid #000000; font-weight: bold; background-color:#FFFF00;" align="center" colspan="5">
                        PROSES UV</th>
                </tr>
            </thead>
            <tbody class="text-center">
                <tr>
                    <td style="border: 1px solid #000000; font-weight: bold;" align="center">INPUT</td>
                    <td style="font-weight: bold;" align="center">{{ $dataInputTotalWeightUltraviolet }} KG</td>
                    <td style="font-weight: bold" align="center">WAKTU</td>
                    <td style="background-color: #C0DAD9;" align="center" colspan="2">07:00 - 07:15</td>
                </tr>
                <tr>
                    <td align="center" style="border: 1px solid #000000; font-weight: bold; background-color: #D9D9D9;">MATERIAL PRODUK</td>
                    <td align="center" style="border: 1px solid #000000; font-weight: bold; background-color: #D9D9D9;">TARGET</td>
                    <td align="center" style="border: 1px solid #000000; font-weight: bold; background-color: #D9D9D9">BERAT (KG)</td>
                    <td align="center" style="border: 1px solid #000000; font-weight: bold; background-color: #D9D9D9">PRESENTASE (%)</td>
                    <td align="center" style="border: 1px solid #000000; font-weight: bold; background-color: #D9D9D9">DEVIASI (%)</td>
                </tr>
                @foreach (json_decode($dataUltravioletProduct) as $key => $dataUltravioletProduct)
                    <tr>
                        <td align="center" style="border: 1px solid #000000;">{{ $dataUltravioletProduct->product }}</td>
                        <td align="center" style="border: 1px solid #000000;">{{ $dataUltravioletProduct->target }}</td>
                        <td align="center" style="border: 1px solid #000000;">{{ $dataUltravioletProduct->netto }}</td>
                        <td align="center" style="border: 1px solid #000000;">{{ $dataUltravioletProduct->percent }} %</td>
                        <td align="center" style="border: 1px solid #000000;">{{ $dataUltravioletProduct->deviation }}</td>
                    </tr>
                @endforeach
                <tr>
                    <td style="border: 1px solid #000000; font-weight: bold; background-color:#C0DAD9;" align="center">SUB TOTAL</td>
                    <td style="border: 1px solid #000000; font-weight: bold; background-color:#C0DAD9;" align="center"></td>
                    <td style="border: 1px solid #000000; font-weight: bold; background-color:#C0DAD9;" align="center">{{ $subTotalProductNettoUltraviolet }} KG</td>
                    <td style="border: 1px solid #000000; font-weight: bold; background-color:#C0DAD9;" align="center">{{ $subTotalProductPercentUltraviolet }} %</td>
                    <td style="border: 1px solid #000000; font-weight: bold; background-color:#C0DAD9;" align="center"></td>
                </tr>
                <tr>
                    <td align="center" style="border: 1px solid #000000; font-weight: bold; background-color: #D9D9D9;">MATERIAL BY PRODUK</td>
                    <td align="center" style="border: 1px solid #000000; font-weight: bold; background-color: #D9D9D9;">TARGET</td>
                    <td align="center" style="border: 1px solid #000000; font-weight: bold; background-color: #D9D9D9;">BERAT (KG)</td>
                    <td align="center" style="border: 1px solid #000000; font-weight: bold; background-color: #D9D9D9;">PROSENTASE (%)</td>
                    <td align="center" style="border: 1px solid #000000; font-weight: bold; background-color: #D9D9D9;">DEVIASI (%)</td>
                </tr>
                @foreach (json_decode($dataUltravioletByProduct) as $key => $dataUltravioletByProduct)
                    <tr>
                        <td align="center" style="border: 1px solid #000000;">{{ $dataUltravioletByProduct->product }}</td>
                        <td align="center" style="border: 1px solid #000000;">{{ $dataUltravioletByProduct->target }}</td>
                        <td align="center" style="border: 1px solid #000000;">{{ $dataUltravioletByProduct->netto }}</td>
                        <td align="center" style="border: 1px solid #000000;">{{ $dataUltravioletByProduct->percent }} %</td>
                        <td align="center" style="border: 1px solid #000000;">{{ $dataUltravioletByProduct->deviation }}</td>
                    </tr>
                @endforeach
                <tr>
                    <td style="border: 1px solid #000000; font-weight: bold; background-color:#C0DAD9;" align="center">SUB TOTAL</td>
                    <td style="border: 1px solid #000000; font-weight: bold; background-color:#C0DAD9;" align="center"></td>
                    <td style="border: 1px solid #000000; font-weight: bold; background-color:#C0DAD9;" align="center">{{ $subTotalByProductNettoUltraviolet }} KG</td>
                    <td style="border: 1px solid #000000; font-weight: bold; background-color:#C0DAD9;" align="center">{{ $subTotalByProductPercentUltraviolet }} %</td>
                    <td style="border: 1px solid #000000; font-weight: bold; background-color:#C0DAD9;" align="center"></td>
                </tr>
                <tr>
                    <td align="center" style="border: 1px solid #000000; font-weight: bold;">SUSUT</td>
                    <td align="center" style="border: 1px solid #000000; background-color: #C0DAD9; font-weight: bold"></td>
                    <td align="center" style="border: 1px solid #000000; background-color: #C0DAD9; font-weight: bold">{{ $finalSumShrinkUltraviolet }} KG</td>
                    <td align="center" style="border: 1px solid #000000; background-color: #C0DAD9; font-weight: bold">{{ $calcPercentsShrinkUltraviolet }} %</td>
                    <td align="center" style="border: 1px solid #000000; background-color: #C0DAD9; font-weight: bold"></td>
                </tr>
            </tbody>
        </table>
        {{-- LAIN - LAIN --}}
        <table>
            <thead>
                <tr>
                    <th style="border: 1px solid #000000; font-weight: bold; background-color:#FFFF00;" align="center" colspan="5">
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
                    <th style="border: 1px solid #000000; font-weight: bold; background-color:#92D050;" align="center" colspan="5">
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
                    <th style="border: 1px solid #000000; font-weight: bold; background-color:#D9D9D9;" align="center" colspan="5">
                        PRODUK</th>
                </tr>
                @foreach (json_decode($dataSummaryProduct) as $key => $dataSummaryProduct)
                    <tr>
                        <td align="center" style="border: 1px solid #000000;">{{ $dataSummaryProduct->product }}</td>
                        <td align="center" style="border: 1px solid #000000;">{{ $dataSummaryProduct->target }}</td>
                        <td align="center" style="border: 1px solid #000000;">{{ $dataSummaryProduct->netto }}</td>
                        <td align="center" style="border: 1px solid #000000;">{{ $dataSummaryProduct->percent }} %</td>
                        <td align="center" style="border: 1px solid #000000;">{{ $dataSummaryProduct->deviation }}</td>
                    </tr>
                @endforeach
                <tr>
                    <td style="border: 1px solid #000000; font-weight: bold; background-color:#C0DAD9;" align="center">SUB TOTAL</td>
                    <td style="border: 1px solid #000000; font-weight: bold; background-color:#C0DAD9;" align="center"></td>
                    <td style="border: 1px solid #000000; font-weight: bold; background-color:#C0DAD9;" align="center">{{ $subTotalSummaryProduct }} KG</td>
                    <td style="border: 1px solid #000000; font-weight: bold; background-color:#C0DAD9;" align="center">{{ $subTotalPercentsSummaryProduct }} %</td>
                    <td style="border: 1px solid #000000; font-weight: bold; background-color:#C0DAD9;" align="center"></td>
                </tr>
                <tr>
                    <th style="border: 1px solid #000000; font-weight: bold; background-color:#D9D9D9;" align="center" colspan="5">
                        BY PRODUK</th>
                </tr>
                @foreach (json_decode($dataSummaryByProduct) as $key => $dataSummaryByProduct)
                    <tr>
                        <td align="center" style="border: 1px solid #000000;">{{ $dataSummaryByProduct->product }}</td>
                        <td align="center" style="border: 1px solid #000000;">{{ $dataSummaryByProduct->target }}</td>
                        <td align="center" style="border: 1px solid #000000;">{{ $dataSummaryByProduct->netto }}</td>
                        <td align="center" style="border: 1px solid #000000;">{{ $dataSummaryByProduct->percent }} %</td>
                        <td align="center" style="border: 1px solid #000000;">{{ $dataSummaryByProduct->deviation }}</td>
                    </tr>
                @endforeach
                <tr>
                    <td style="border: 1px solid #000000; font-weight: bold; background-color:#C0DAD9;" align="center">SUB TOTAL</td>
                    <td style="border: 1px solid #000000; font-weight: bold; background-color:#C0DAD9;" align="center"></td>
                    <td style="border: 1px solid #000000; font-weight: bold; background-color:#C0DAD9;" align="center">{{ $subTotalSummaryByProduct }} KG</td>
                    <td style="border: 1px solid #000000; font-weight: bold; background-color:#C0DAD9;" align="center">{{ $subTotalPercentsSummaryByProduct }} %</td>
                    <td style="border: 1px solid #000000; font-weight: bold; background-color:#C0DAD9;" align="center"></td>
                </tr>
                <tr>
                    <th style="border: 1px solid #000000; font-weight: bold; background-color:#D9D9D9;" align="center" colspan="5">
                        PENYUSUTAN</th>
                </tr>
                @foreach (json_decode($dataSummaryShrinked) as $key => $dataSummaryShrinked)
                    <tr>
                        <td align="center" style="border: 1px solid #000000;">{{ $dataSummaryShrinked->product }}</td>
                        <td align="center" style="border: 1px solid #000000;">{{ $dataSummaryShrinked->target }}</td>
                        <td align="center" style="border: 1px solid #000000;">{{ $dataSummaryShrinked->netto }}</td>
                        <td align="center" style="border: 1px solid #000000;">{{ $dataSummaryShrinked->percent }} %</td>
                        <td align="center" style="border: 1px solid #000000;">{{ $dataSummaryShrinked->deviation }}</td>
                    </tr>
                @endforeach
                <tr>
                    <td style="border: 1px solid #000000; font-weight: bold; background-color:#C0DAD9;" align="center">SUB TOTAL</td>
                    <td style="border: 1px solid #000000; font-weight: bold; background-color:#C0DAD9;" align="center"></td>
                    <td style="border: 1px solid #000000; font-weight: bold; background-color:#C0DAD9;" align="center">{{ $subTotalSummaryShrinkAll }} KG</td>
                    <td style="border: 1px solid #000000; font-weight: bold; background-color:#C0DAD9;" align="center">{{ $subTotalPercentsSummaryShrinkAll }} %</td>
                    <td style="border: 1px solid #000000; font-weight: bold; background-color:#C0DAD9;" align="center"></td>
                </tr>
                <tr>
                    <th style="border: 1px solid #000000; font-weight: bold; background-color:#D9D9D9;" align="center" colspan="5">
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
                    <td style="border: 1px solid #000000;background-color:#C0DAD9;" align="center">0,00 %</td>
                    <td style="border: 1px solid #000000;background-color:#C0DAD9;" align="center">0,00 %</td>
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
                    <td style="border: 1px solid #000000;background-color:#C0DAD9;" align="center">{{ $subTotalProduction }}</td>
                    <td style="border: 1px solid #000000;background-color:#C0DAD9;" align="center">{{ $subTotalPercentsTotalProduction }} %</td>
                    <td style="border: 1px solid #000000;background-color:#C0DAD9;" align="center">0,00 %</td>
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
