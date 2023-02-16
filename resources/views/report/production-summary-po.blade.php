<!DOCTYPE html>
<html class="js" lang="zxx">

<head>
    <base href="{{ url('/') }}">
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1, shrink-to-fit=no" name="viewport">
    {{-- CSRF Token --}}
    <meta content="{{ csrf_token() }}" name="csrf-token">
    <title>{{ config('app.name', 'TruSpices Indonesia') }}</title>
    <link href="//fonts.gstatic.com" rel="dns-prefetch">
    <link href="https://fonts.googleapis.com/css?family=Nunito" rel="stylesheet">
</head>

<body class="bg-white p-1">

    <div class="table-responsive my-5 px-5">
        <table class="table-borderless">
            <thead class="text-left">
                <tr>
                    <th align="center" colspan="5">
                        <h4>LAPORAN HARIAN PRODUKSI - PO</h4>
                    </th>
                </tr>
                <tr>
                    <td colspan="5"></td>
                </tr>
                <tr>
                    <th>NAMA BAHAN BAKU</th>
                    <td>: {{ $rawMaterials->nama_bahan_baku }}</td>
                    <th></th>
                </tr>
                <tr>
                    <th>NO. PO</th>
                    <td>: {{ $labels->no_po }}</td>
                    <th></th>
                </tr>
                <tr>
                    <th>NAMA SUPPLIER</th>
                    <td>: {{ $supplier->nama_supplier }}</td>
                    <th></th>

                </tr>
            </thead>
        </table>
    </div>
    <div>
        {{-- Cracking --}}
        <table>
            <thead>
                <tr>
                    <th align="center" colspan="5" style="border: 1px solid #000000; font-weight: bold; background-color:#53b94d;">
                        PROSES CRACKING</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <th align="center" style="font-weight: bold">INPUT</th>
                    <td align="center" style="font-weight: bold">{{ $totalSumCrackingByLabelAndShift }} KG</td>
                    <td align="center" style="font-weight: bold"></td>
                    <td align="center" colspan="2" style="background-color: #C0DAD9;"></td>
                </tr>
                <tr>
                    <th align="center" style="border: 1px solid #000000; font-weight: bold; background-color:#D9D9D9;">
                        NAMA MATERIAL</th>
                    <th align="center" style="border: 1px solid #000000; font-weight: bold; background-color:#D9D9D9;">
                        BERAT (KG)</th>
                    <th align="center" style="border: 1px solid #000000; font-weight: bold; background-color:#D9D9D9;">
                        PRESENTASE (%)</th>
                    <th align="center" colspan="2" style="border: 1px solid #000000; font-weight: bold; background-color:#D9D9D9;">KETERANGAN</th>
                </tr>
                @foreach (json_decode($dataCrackingProduct) as $key => $dataCrackingProduct)
                    <tr>
                        <th align="center" style="border: 1px solid #000000">{{ $dataCrackingProduct->product }}</th>
                        <td align="center" style="border: 1px solid #000000">{{ $dataCrackingProduct->netto }}</td>
                        <td align="center" style="border: 1px solid #000000">{{ $dataCrackingProduct->percent }} %</td>
                        <td align="center" colspan="2" rowspan="2" style="border: 1px solid #000000"></td>
                    </tr>
                @endforeach
                <tr>
                    <th align="center" style="border: 1px solid #000000; font-weight: bold; background-color:#C0DAD9;">TOTAL</th>
                    <td align="center" style="border: 1px solid #000000; background-color:#C0DAD9;font-weight: bold;">{{ $sumCrackingByLabelAndShift }}</td>
                    <td align="center" style="border: 1px solid #000000; background-color:#C0DAD9;font-weight: bold;"></td>
                </tr>
                <tr>
                    <th align="center" style="font-weight: bold">SUSUT</th>
                    <td align="center" style="font-weight: bold; background-color:#C0DAD9;">{{ $sumShrinkCrackingByLabelAndShift }} KG</td>
                    <td align="center" style="font-weight: bold; background-color:#C0DAD9;">{{ $calcForShrinkPercents }} %</td>
                    <td align="center" colspan="2" style="border: 1px solid #000000"></td>
                </tr>
            </tbody>
        </table>
        {{-- Sortir --}}
        <table>
            <thead>
                <tr>
                    <th align="center" colspan="3" style="border: 1px solid #000000; font-weight: bold; background-color:#53b94d;">
                        PROSES SORTIR</th>
                    <th style="border: 1px solid #000000; font-weight: bold; background-color:#09d609;" align="left" colspan="2">
                        Jam Masuk - Selesai : ........ - .........</th>
                </tr>
            </thead>
            <tbody class="text-center">
                <tr>
                    <td align="center" style="border: 1px solid #000000; font-weight: bold;">INPUT</td>
                    <td align="center" style="font-weight: bold;">{{ $dataInputTotalWeightSorting }} KG</td>
                    <td align="center" style="font-weight: bold"></td>
                    <td align="center" colspan="2" style="background-color: #C0DAD9;"></td>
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
                    <td align="center" style="border: 1px solid #000000; font-weight: bold; background-color:#C0DAD9;">SUB TOTAL</td>
                    <td align="center" style="border: 1px solid #000000; font-weight: bold; background-color:#C0DAD9;"></td>
                    <td align="center" style="border: 1px solid #000000; font-weight: bold; background-color:#C0DAD9;">{{ $subTotalProductNettoSorting }} KG</td>
                    <td align="center" style="border: 1px solid #000000; font-weight: bold; background-color:#C0DAD9;">{{ $subTotalProductPercentSorting }} %</td>
                    <td align="center" style="border: 1px solid #000000; font-weight: bold; background-color:#C0DAD9;"></td>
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
                    <td align="center" style="border: 1px solid #000000; font-weight: bold; background-color:#C0DAD9;">SUB TOTAL</td>
                    <td align="center" style="border: 1px solid #000000; font-weight: bold; background-color:#C0DAD9;"></td>
                    <td align="center" style="border: 1px solid #000000; font-weight: bold; background-color:#C0DAD9;">{{ $subTotalByProductNettoSorting }} KG</td>
                    <td align="center" style="border: 1px solid #000000; font-weight: bold; background-color:#C0DAD9;">{{ $subTotalByProductPercentSorting }} %</td>
                    <td align="center" style="border: 1px solid #000000; font-weight: bold; background-color:#C0DAD9;"></td>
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
                    <th align="center" colspan="3" style="border: 1px solid #000000; font-weight: bold; background-color:#53b94d;">
                        PROSES CUTTING</th>
                    <th style="border: 1px solid #000000; font-weight: bold; background-color:#09d609;" align="left" colspan="2">
                        Jam Masuk - Selesai : ........ - .........</th>
                </tr>
            </thead>
            <tbody class="text-center">
                <tr>
                    <td align="center" style="border: 1px solid #000000; font-weight: bold;">INPUT</td>
                    <td align="center" style="font-weight: bold;">{{ $dataInputTotalWeightCutting }} KG</td>
                    <td align="center" style="font-weight: bold"></td>
                    <td align="center" colspan="2" style="background-color: #C0DAD9;"></td>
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
                    <td align="center" style="border: 1px solid #000000; font-weight: bold; background-color:#C0DAD9;">SUB TOTAL</td>
                    <td align="center" style="border: 1px solid #000000; font-weight: bold; background-color:#C0DAD9;"></td>
                    <td align="center" style="border: 1px solid #000000; font-weight: bold; background-color:#C0DAD9;">{{ $subTotalProductNettoCutting }} KG</td>
                    <td align="center" style="border: 1px solid #000000; font-weight: bold; background-color:#C0DAD9;">{{ $subTotalProductPercentCutting }} %</td>
                    <td align="center" style="border: 1px solid #000000; font-weight: bold; background-color:#C0DAD9;"></td>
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
                    <td align="center" style="border: 1px solid #000000; font-weight: bold; background-color:#C0DAD9;">SUB TOTAL</td>
                    <td align="center" style="border: 1px solid #000000; font-weight: bold; background-color:#C0DAD9;"></td>
                    <td align="center" style="border: 1px solid #000000; font-weight: bold; background-color:#C0DAD9;">{{ $subTotalByProductNettoCutting }} KG</td>
                    <td align="center" style="border: 1px solid #000000; font-weight: bold; background-color:#C0DAD9;">{{ $subTotalByProductPercentCutting }} %</td>
                    <td align="center" style="border: 1px solid #000000; font-weight: bold; background-color:#C0DAD9;"></td>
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
                    <th align="center" colspan="3" style="border: 1px solid #000000; font-weight: bold; background-color:#53b94d;">
                        PROSES UV</th>
                    <th style="border: 1px solid #000000; font-weight: bold; background-color:#09d609;" align="left" colspan="2">
                        Jam Masuk - Selesai : ........ - .........</th>
                </tr>
            </thead>
            <tbody class="text-center">
                <tr>
                    <td align="center" style="border: 1px solid #000000; font-weight: bold;">INPUT</td>
                    <td align="center" style="font-weight: bold;">{{ $dataInputTotalWeightUltraviolet }} KG</td>
                    <td align="center" style="font-weight: bold"></td>
                    <td align="center" colspan="2" style="background-color: #C0DAD9;"></td>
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
                    <td align="center" style="border: 1px solid #000000; font-weight: bold; background-color:#C0DAD9;">SUB TOTAL</td>
                    <td align="center" style="border: 1px solid #000000; font-weight: bold; background-color:#C0DAD9;"></td>
                    <td align="center" style="border: 1px solid #000000; font-weight: bold; background-color:#C0DAD9;">{{ $subTotalProductNettoUltraviolet }} KG</td>
                    <td align="center" style="border: 1px solid #000000; font-weight: bold; background-color:#C0DAD9;">{{ $subTotalProductPercentUltraviolet }} %</td>
                    <td align="center" style="border: 1px solid #000000; font-weight: bold; background-color:#C0DAD9;"></td>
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
                    <td align="center" style="border: 1px solid #000000; font-weight: bold; background-color:#C0DAD9;">SUB TOTAL</td>
                    <td align="center" style="border: 1px solid #000000; font-weight: bold; background-color:#C0DAD9;"></td>
                    <td align="center" style="border: 1px solid #000000; font-weight: bold; background-color:#C0DAD9;">{{ $subTotalByProductNettoUltraviolet }} KG</td>
                    <td align="center" style="border: 1px solid #000000; font-weight: bold; background-color:#C0DAD9;">{{ $subTotalByProductPercentUltraviolet }} %</td>
                    <td align="center" style="border: 1px solid #000000; font-weight: bold; background-color:#C0DAD9;"></td>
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
                    <th align="center" colspan="3" style="border: 1px solid #000000; font-weight: bold; background-color:#53b94d;">
                        LAIN - LAIN</th>
                        <th style="border: 1px solid #000000; font-weight: bold; background-color:#09d609;" align="left" colspan="2">
                        Jam Masuk - Selesai : ........ - .........</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <th align="center" style="border: 1px solid #000000; font-weight: bold; background-color:#D9D9D9;">
                        ITEMS</th>
                    <th align="center" style="border: 1px solid #000000; font-weight: bold; background-color:#D9D9D9;">
                        TARGET</th>
                    <th align="center" style="border: 1px solid #000000; font-weight: bold; background-color:#D9D9D9;">
                        BERAT (KG)</th>
                    <th align="center" style="border: 1px solid #000000; font-weight: bold; background-color:#D9D9D9;">
                        PRESENTASE (%)</th>
                    <th align="center" style="border: 1px solid #000000; font-weight: bold; background-color:#D9D9D9;">
                        DEVIASI (%)</th>
                </tr>
                <tr>
                    <th align="center" style="border: 1px solid #000000">Sample QC</th>
                    <td align="center" style="border: 1px solid #000000">-</td>
                    <td align="center" style="border: 1px solid #000000"></td>
                    <td align="center" style="border: 1px solid #000000"></td>
                    <td align="center" style="border: 1px solid #000000"></td>
                </tr>
                <tr>
                    <th align="center" style="border: 1px solid #000000; font-weight: bold; background-color:#C0DAD9;">SUB TOTAL</th>
                    <td align="center" style="border: 1px solid #000000;background-color:#C0DAD9;">-</td>
                    <td align="center" style="border: 1px solid #000000;background-color:#C0DAD9;">0,00</td>
                    <td align="center" style="border: 1px solid #000000;background-color:#C0DAD9;">0,00%</td>
                    <td align="center" style="border: 1px solid #000000;background-color:#C0DAD9;">0,00%</td>
                </tr>
            </tbody>
        </table>
        {{-- SUMMARY --}}
        <table>
            <thead>
                <tr>
                    <th align="center" colspan="3" style="border: 1px solid #000000; font-weight: bold; background-color:#92D050;">
                        SUMMARY</th>
                        <th style="border: 1px solid #000000; font-weight: bold; background-color:#09d609;" align="left" colspan="2">
                        Jam Masuk - Selesai : ........ - .........</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <th align="center" style="border: 1px solid #000000; font-weight: bold; background-color:#D9D9D9;">
                        ITEMS</th>
                    <th align="center" style="border: 1px solid #000000; font-weight: bold; background-color:#D9D9D9;">
                        TARGET</th>
                    <th align="center" style="border: 1px solid #000000; font-weight: bold; background-color:#D9D9D9;">
                        HASIL (KG)</th>
                    <th align="center" style="border: 1px solid #000000; font-weight: bold; background-color:#D9D9D9;">
                        PRESENTASE (%)</th>
                    <th align="center" style="border: 1px solid #000000; font-weight: bold; background-color:#D9D9D9;">
                        DEVIASI (%)</th>
                </tr>
                <tr>
                    <th align="center" colspan="5" style="border: 1px solid #000000; font-weight: bold; background-color:#D9D9D9;">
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
                    <td align="center" style="border: 1px solid #000000; font-weight: bold; background-color:#C0DAD9;">SUB TOTAL</td>
                    <td align="center" style="border: 1px solid #000000; font-weight: bold; background-color:#C0DAD9;"></td>
                    <td align="center" style="border: 1px solid #000000; font-weight: bold; background-color:#C0DAD9;">{{ $subTotalSummaryProduct }} KG</td>
                    <td align="center" style="border: 1px solid #000000; font-weight: bold; background-color:#C0DAD9;">{{ $subTotalPercentsSummaryProduct }} %</td>
                    <td align="center" style="border: 1px solid #000000; font-weight: bold; background-color:#C0DAD9;"></td>
                </tr>
                <tr>
                    <th align="center" colspan="5" style="border: 1px solid #000000; font-weight: bold; background-color:#D9D9D9;">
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
                    <td align="center" style="border: 1px solid #000000; font-weight: bold; background-color:#C0DAD9;">SUB TOTAL</td>
                    <td align="center" style="border: 1px solid #000000; font-weight: bold; background-color:#C0DAD9;"></td>
                    <td align="center" style="border: 1px solid #000000; font-weight: bold; background-color:#C0DAD9;">{{ $subTotalSummaryByProduct }} KG</td>
                    <td align="center" style="border: 1px solid #000000; font-weight: bold; background-color:#C0DAD9;">{{ $subTotalPercentsSummaryByProduct }} %</td>
                    <td align="center" style="border: 1px solid #000000; font-weight: bold; background-color:#C0DAD9;"></td>
                </tr>
                <tr>
                    <th align="center" colspan="5" style="border: 1px solid #000000; font-weight: bold; background-color:#D9D9D9;">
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
                    <td align="center" style="border: 1px solid #000000; font-weight: bold; background-color:#C0DAD9;">SUB TOTAL</td>
                    <td align="center" style="border: 1px solid #000000; font-weight: bold; background-color:#C0DAD9;"></td>
                    <td align="center" style="border: 1px solid #000000; font-weight: bold; background-color:#C0DAD9;">{{ $subTotalSummaryShrinkAll }} KG</td>
                    <td align="center" style="border: 1px solid #000000; font-weight: bold; background-color:#C0DAD9;">{{ $subTotalPercentsSummaryShrinkAll }} %</td>
                    <td align="center" style="border: 1px solid #000000; font-weight: bold; background-color:#C0DAD9;"></td>
                </tr>
                <tr>
                    <th align="center" colspan="5" style="border: 1px solid #000000; font-weight: bold; background-color:#D9D9D9;">
                        LAIN - LAIN</th>
                </tr>
                <tr>
                    <th align="center" style="border: 1px solid #000000">Sample QC</th>
                    <td align="center" style="border: 1px solid #000000">-</td>
                    <td align="center" style="border: 1px solid #000000"></td>
                    <td align="center" style="border: 1px solid #000000"></td>
                    <td align="center" style="border: 1px solid #000000"></td>
                </tr>
                <tr>
                    <th align="center" style="border: 1px solid #000000; font-weight: bold; background-color:#C0DAD9;">SUB TOTAL</th>
                    <td align="center" style="border: 1px solid #000000;background-color:#C0DAD9;">-</td>
                    <td align="center" style="border: 1px solid #000000;background-color:#C0DAD9;">0,00</td>
                    <td align="center" style="border: 1px solid #000000;background-color:#C0DAD9;">0,00 %</td>
                    <td align="center" style="border: 1px solid #000000;background-color:#C0DAD9;">0,00 %</td>
                </tr>
            </tbody>
        </table>
        <table>
            <tbody>
                <tr>
                    <th align="center" style="border: 1px solid #000000; font-weight: bold; background-color:#D9D9D9;">
                        ITEMS</th>
                    <th align="center" style="border: 1px solid #000000; font-weight: bold; background-color:#D9D9D9;">
                        TARGET</th>
                    <th align="center" style="border: 1px solid #000000; font-weight: bold; background-color:#D9D9D9;">
                        BERAT TOTAL (KG)</th>
                    <th align="center" style="border: 1px solid #000000; font-weight: bold; background-color:#D9D9D9;">
                        PRESENTASE TOTAL (%)</th>
                    <th align="center" style="border: 1px solid #000000; font-weight: bold; background-color:#D9D9D9;">
                        DEVIASI (%)</th>
                </tr>
                <tr>
                    <th align="center" style="border: 1px solid #000000; font-weight: bold; background-color:#C0DAD9;">TOTAL PROSES PRODUKSI</th>
                    <td align="center" style="border: 1px solid #000000;background-color:#C0DAD9;">-</td>
                    <td align="center" style="border: 1px solid #000000;background-color:#C0DAD9;">{{ $subTotalProduction }}</td>
                    <td align="center" style="border: 1px solid #000000;background-color:#C0DAD9;">{{ $subTotalPercentsTotalProduction }} %</td>
                    <td align="center" style="border: 1px solid #000000;background-color:#C0DAD9;">0,00 %</td>
                </tr>
            </tbody>
        </table>
    </div>
    <div>
        <table style=" border-collapse: collapse;">
            <thead>
                <tr>
                    <th align="center" style="border: 1px solid #000000; font-weight: bold; background-color:#D9D9D9;">Dibuat oleh,</th>
                    <th align="center" style="border: 1px solid #000000; font-weight: bold; background-color:#D9D9D9;">Diketahui oleh,</th>
                    <th align="center" style="border: 1px solid #000000; font-weight: bold; background-color:#D9D9D9;">Diperiksa oleh,</th>
                    <th align="center" style="border: 1px solid #000000; font-weight: bold; background-color:#D9D9D9;">Diketahui oleh,</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td align="center" rowspan="4" style="font-weight: bold; border: 1px solid #000000; ">Admin Produksi</td>
                    <td align="center" rowspan="4" style="font-weight: bold; border: 1px solid #000000; ">Supervisor Produksi</td>
                    <td align="center" rowspan="4" style="font-weight: bold; border: 1px solid #000000; ">Warehouse</td>
                    <td align="center" rowspan="4" style="font-weight: bold; border: 1px solid #000000; ">Finance</td>
                </tr>
            </tbody>
        </table>
    </div>
</body>

</html>
