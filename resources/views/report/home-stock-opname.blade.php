<!DOCTYPE html>
<html lang="en">

<head>
    <base href="{{ url('/') }}">
    <meta charset="UTF-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="ie=edge" http-equiv="X-UA-Compatible">
    <meta content="{{ csrf_token() }}" name="csrf-token">
    <title>{{ config('app.name', 'TruSpices Indonesia') }}</title>
</head>

<body>
    <div>
        {{-- Table Raw Materials --}}
        <table>
            <thead>
                <tr>
                    <th colspan="4"></th>
                </tr>
                <tr>
                    <th colspan="4"></th>
                </tr>
                <tr>
                    <th colspan="4"></th>
                </tr>
                <tr>
                    <th colspan="4"></th>
                </tr>
                <tr>
                    <th align="center" style="border: 1px solid #000000; font-weight: bold;">STOCK OPNAME HARIAN</th>
                    <th align="right" style="border: 1px solid #000000; font-weight: bold; background-color: #FEF2CC;">
                        {{ date('d M Y', strtotime($date)) }}</th>
                    <th align="center" style="border: 1px solid #000000; font-weight: bold; background-color: #92D050;">
                        +</th>
                    <th align="center" colspan="3"
                        style="border: 1px solid #000000; font-weight: bold; background-color: #FBE4D6;">-</th>
                    <th align="center" colspan="4"
                        style="border: 1px solid #000000; font-weight: bold; background-color: #92D050;">+</th>
                    <th align="center" colspan="5"
                        style="border: 1px solid #000000; font-weight: bold; background-color: #FBE4D6;">-</th>
                    <th align="center" style="border: 1px solid #000000; font-weight: bold; background-color: #FEF2CC;">
                        {{ date('d M Y', strtotime($date . '+ 1 day')) }}</th>
                </tr>
                <tr>
                    <th align="center" rowspan="2"
                        style="font-weight: bold; background-color:#D9E1F2; border: 1px solid #000000; vertical-align: center;">
                        Nama Barang (RAW MATERIAL) </th>
                    <th align="center" rowspan="2"
                        style="font-weight: bold; background-color:#D9E1F2; border: 1px solid #000000; vertical-align: center;">
                        Stok Akhir Netto (Kg) </th>
                    <th align="center" rowspan="2"
                        style="font-weight: bold; background-color:#D9E1F2; border: 1px solid #000000; vertical-align: center;">
                        Pembelian/Penambahan Netto (Kg) </th>
                    <th align="center" colspan="3"
                        style="font-weight: bold; background-color:#D9E1F2; border: 1px solid #000000; vertical-align: center;">
                        Produksi Netto (Kg) </th>
                    <th align="center" colspan="4"
                        style="font-weight: bold; background-color:#D9E1F2; border: 1px solid #000000; vertical-align: center;">
                        Hasil FG &amp; BP (Kg) </th>
                    <th align="center" colspan="5"
                        style="font-weight: bold; background-color:#D9E1F2; border: 1px solid #000000; vertical-align: center;">
                        Penjualan/Kirim sampel Angler/Kirim sampel ke Buyer (KG)</th>
                    <th align="center" rowspan="2"
                        style="font-weight: bold; background-color:#D9E1F2; border: 1px solid #000000; vertical-align: center;">
                        Stok Akhir Netto (Kg)</th>
                </tr>
                <tr>
                    <th align="center"
                        style="font-weight: bold; background-color:#D9E1F2; border: 1px solid #000000; vertical-align: center;">
                        Transfer Ke Produksi</th>
                    <th align="center"
                        style="font-weight: bold; background-color:#D9E1F2; border: 1px solid #000000; vertical-align: center;">
                        Penyusutan</th>
                    <th align="center"
                        style="font-weight: bold; background-color:#D9E1F2; border: 1px solid #000000; vertical-align: center;">
                        Netto Diterima Produksi</th>
                    <th align="center"
                        style="font-weight: bold; background-color:#D9E1F2; border: 1px solid #000000; vertical-align: center;">
                        FG</th>
                    <th align="center"
                        style="font-weight: bold; background-color:#D9E1F2; border: 1px solid #000000; vertical-align: center;">
                        BP</th>
                    <th align="center"
                        style="font-weight: bold; background-color:#D9E1F2; border: 1px solid #000000; vertical-align: center;">
                        Penyusutan</th>
                    <th align="center"
                        style="font-weight: bold; background-color:#D9E1F2; border: 1px solid #000000; vertical-align: center;">
                        Total</th>
                    <th align="center"
                        style="font-weight: bold; background-color:#D9E1F2; border: 1px solid #000000; vertical-align: center;">
                        Ambil Sample</th>
                    <th align="center"
                        style="font-weight: bold; background-color:#D9E1F2; border: 1px solid #000000; vertical-align: center;">
                        Menjadi Jamur</th>
                    <th align="center"
                        style="font-weight: bold; background-color:#D9E1F2; border: 1px solid #000000; vertical-align: center;">
                        Out</th>
                    <th align="center"
                        style="font-weight: bold; background-color:#D9E1F2; border: 1px solid #000000; vertical-align: center;">
                        Penyusutan</th>
                    <th align="center"
                        style="font-weight: bold; background-color:#D9E1F2; border: 1px solid #000000; vertical-align: center;">
                        Total</th>
                </tr>
            </thead>
            <tbody>
                @foreach (json_decode($dataArrayLabelRaw) as $key => $dataArrayLabelRaw)
                    <tr>
                        <th align="center" style="border: 1px solid #000000">{{ $dataArrayLabelRaw->product }}</th>
                        <th align="center" style="border: 1px solid #000000">
                            {{ $dataArrayLabelRaw->stock_netto_incoming_before }}</th>
                        <th align="center" style="border: 1px solid #000000">
                            {{ $dataArrayLabelRaw->stock_netto_incoming_today }}</th>
                        <th align="center" style="border: 1px solid #000000">
                            {{ $dataArrayLabelRaw->netto_transfer_today }}</th>
                        <th align="center" style="border: 1px solid #000000">
                            {{ $dataArrayLabelRaw->shrink_transfer_today }}</th>
                        <th align="center" style="border: 1px solid #000000">
                            {{ $dataArrayLabelRaw->netto_clean_transfer_today }}</th>
                        <th align="center" style="border: 1px solid #000000"></th>
                        <th align="center" style="border: 1px solid #000000"></th>
                        <th align="center" style="border: 1px solid #000000"></th>
                        <th align="center" style="border: 1px solid #000000"></th>
                        <th align="center" style="border: 1px solid #000000"></th>
                        <th align="center" style="border: 1px solid #000000"></th>
                        <th align="center" style="border: 1px solid #000000"></th>
                        <th align="center" style="border: 1px solid #000000"></th>
                        <th align="center" style="border: 1px solid #000000"></th>
                        <th align="center" style="border: 1px solid #000000">
                            {{ $dataArrayLabelRaw->last_netto_today }}</th>
                    </tr>
                @endforeach
                <tr>
                    <th align="center"
                        style="background-color: yellow; border: 1px solid #000000; font-weight: bold;">Total</th>
                    <th align="center" style="background-color: yellow; border: 1px solid #000000">
                        {{ $lastAllNettoRawBefore }}</th>
                    <th align="center" style="background-color: yellow; border: 1px solid #000000">
                        {{ $sumAllNettoAfterSampleToday }}</th>
                    <th align="center" style="background-color: yellow; border: 1px solid #000000">
                        {{ $sumAllNettoTransferToday }}</th>
                    <th align="center" style="background-color: yellow; border: 1px solid #000000">
                        {{ $sumAllNettoTransferShrinkToday }}</th>
                    <th align="center" style="background-color: yellow; border: 1px solid #000000">
                        {{ $sumAllNettoTransferAcceptProductionToday }}</th>
                    <th align="center" style="background-color: yellow; border: 1px solid #000000"></th>
                    <th align="center" style="background-color: yellow; border: 1px solid #000000"></th>
                    <th align="center" style="background-color: yellow; border: 1px solid #000000"></th>
                    <th align="center" style="background-color: yellow; border: 1px solid #000000"></th>
                    <th align="center" style="background-color: yellow; border: 1px solid #000000"></th>
                    <th align="center" style="background-color: yellow; border: 1px solid #000000"></th>
                    <th align="center" style="background-color: yellow; border: 1px solid #000000"></th>
                    <th align="center" style="background-color: yellow; border: 1px solid #000000"></th>
                    <th align="center" style="background-color: yellow; border: 1px solid #000000"></th>
                    <th align="center" style="background-color: yellow; border: 1px solid #000000">
                        {{ $lastAllNettoRawToday }}</th>
                </tr>
            </tbody>
        </table>
        {{-- Table Finish Goods --}}
        <table>
            <thead>
                <tr>
                    <th align="center" rowspan="2"
                        style="font-weight: bold; background-color:#D9E1F2; border: 1px solid #000000; vertical-align: center;">
                        Nama Barang (FINISH GOODS) </th>
                    <th align="center" rowspan="2"
                        style="font-weight: bold; background-color:#D9E1F2; border: 1px solid #000000; vertical-align: center;">
                        Stok Akhir Netto (Kg) </th>
                    <th align="center" rowspan="2"
                        style="font-weight: bold; background-color:#D9E1F2; border: 1px solid #000000; vertical-align: center;">
                        Pembelian/Penambahan Netto (Kg) </th>
                    <th align="center" colspan="3"
                        style="font-weight: bold; background-color:#D9E1F2; border: 1px solid #000000; vertical-align: center;">
                        Produksi Netto (Kg) </th>
                    <th align="center" colspan="4"
                        style="font-weight: bold; background-color:#D9E1F2; border: 1px solid #000000; vertical-align: center;">
                        Hasil FG &amp; BP (Kg) </th>
                    <th align="center" colspan="5"
                        style="font-weight: bold; background-color:#D9E1F2; border: 1px solid #000000; vertical-align: center;">
                        Penjualan Kirim sampel Angler Kirim sampel ke Buyer (KG)</th>
                    <th align="center" rowspan="2"
                        style="font-weight: bold; background-color:#D9E1F2; border: 1px solid #000000; vertical-align: center;">
                        Stok Akhir Netto (Kg)</th>
                </tr>
                <tr>
                    <th align="center"
                        style="font-weight: bold; background-color:#D9E1F2; border: 1px solid #000000; vertical-align: center;">
                        Transfer Ke Produksi</th>
                    <th align="center"
                        style="font-weight: bold; background-color:#D9E1F2; border: 1px solid #000000; vertical-align: center;">
                        Penyusutan</th>
                    <th align="center"
                        style="font-weight: bold; background-color:#D9E1F2; border: 1px solid #000000; vertical-align: center;">
                        Netto Diterima Produksi</th>
                    <th align="center"
                        style="font-weight: bold; background-color:#D9E1F2; border: 1px solid #000000; vertical-align: center;">
                        FG</th>
                    <th align="center"
                        style="font-weight: bold; background-color:#D9E1F2; border: 1px solid #000000; vertical-align: center;">
                        BP</th>
                    <th align="center"
                        style="font-weight: bold; background-color:#D9E1F2; border: 1px solid #000000; vertical-align: center;">
                        Penyusutan</th>
                    <th align="center"
                        style="font-weight: bold; background-color:#D9E1F2; border: 1px solid #000000; vertical-align: center;">
                        Total</th>
                    <th align="center"
                        style="font-weight: bold; background-color:#D9E1F2; border: 1px solid #000000; vertical-align: center;">
                        Ambil Sample</th>
                    <th align="center"
                        style="font-weight: bold; background-color:#D9E1F2; border: 1px solid #000000; vertical-align: center;">
                        Menjadi Jamur</th>
                    <th align="center"
                        style="font-weight: bold; background-color:#D9E1F2; border: 1px solid #000000; vertical-align: center;">
                        Out</th>
                    <th align="center"
                        style="font-weight: bold; background-color:#D9E1F2; border: 1px solid #000000; vertical-align: center;">
                        Penyusutan</th>
                    <th align="center"
                        style="font-weight: bold; background-color:#D9E1F2; border: 1px solid #000000; vertical-align: center;">
                        Total</th>
                </tr>
            </thead>
            <tbody>
                @foreach (json_decode($dataArrayUltraviolet) as $key => $dataArrayUltraviolet)
                    <tr>
                        <th align="center" style="border: 1px solid #000000">{{ $dataArrayUltraviolet->product }}
                        </th>
                        <th align="center" style="border: 1px solid #000000">
                            {{ $dataArrayUltraviolet->stock_netto_incoming_before }}</th>
                        <th align="center" style="border: 1px solid #000000"></th>
                        <th align="center" style="border: 1px solid #000000"></th>
                        <th align="center" style="border: 1px solid #000000"></th>
                        <th align="center" style="border: 1px solid #000000"></th>
                        <th align="center" style="border: 1px solid #000000">
                            {{ $dataArrayUltraviolet->finish_goods_ultraviolet_today }}</th>
                        <th align="center" style="border: 1px solid #000000"></th>
                        <th align="center" style="border: 1px solid #000000"></th>
                        <th align="center" style="border: 1px solid #000000">
                            {{ $dataArrayUltraviolet->total_ultraviolet_today }}</th>
                        <th align="center" style="border: 1px solid #000000">
                            {{ $dataArrayUltraviolet->in_sample_today }}</th>
                        <th align="center" style="border: 1px solid #000000">
                            {{ $dataArrayUltraviolet->in_mushroom_today }}</th>
                        <th align="center" style="border: 1px solid #000000">
                            {{ $dataArrayUltraviolet->in_shipment_today }}</th>
                        <th align="center" style="border: 1px solid #000000"></th>
                        <th align="center" style="border: 1px solid #000000"></th>
                        <th align="center" style="border: 1px solid #000000">
                            {{ $dataArrayUltraviolet->last_netto_today }}</th>
                    </tr>
                @endforeach
                <tr>
                    <th align="center"
                        style="background-color: yellow; border: 1px solid #000000; font-weight: bold;">Total</th>
                    <th align="center" style="background-color: yellow; border: 1px solid #000000">
                        {{ $countAllTotalWeight }}</th>
                    <th align="center" style="background-color: yellow; border: 1px solid #000000"></th>
                    <th align="center" style="background-color: yellow; border: 1px solid #000000"></th>
                    <th align="center" style="background-color: yellow; border: 1px solid #000000"></th>
                    <th align="center" style="background-color: yellow; border: 1px solid #000000"></th>
                    <th align="center" style="background-color: yellow; border: 1px solid #000000">
                        {{ $sumAllNettoUltravioletToday }}</th>
                    <th align="center" style="background-color: yellow; border: 1px solid #000000"></th>
                    <th align="center" style="background-color: yellow; border: 1px solid #000000"></th>
                    <th align="center" style="background-color: yellow; border: 1px solid #000000">
                        {{ $sumAllNettoUltravioletToday }}</th>
                    <th align="center" style="background-color: yellow; border: 1px solid #000000">
                        {{ $sumAllNettoShipmentToday }}</th>
                    <th align="center" style="background-color: yellow; border: 1px solid #000000">
                        {{ $sumAllNettoShipmentToday }}</th>
                    <th align="center" style="background-color: yellow; border: 1px solid #000000">
                        {{ $sumAllNettoShipmentToday }}</th>
                    <th align="center" style="background-color: yellow; border: 1px solid #000000"></th>
                    <th align="center" style="background-color: yellow; border: 1px solid #000000"></th>
                    <th align="center" style="background-color: yellow; border: 1px solid #000000">
                        {{ $sumAllLastNettoUltravioletToday }}</th>
                </tr>
            </tbody>
        </table>
        {{-- Table By Product --}}
        <table>
            <thead>
                <tr>
                    <th align="center" rowspan="2"
                        style="font-weight: bold; background-color:#D9E1F2; border: 1px solid #000000; vertical-align: center;">
                        Nama Barang (BY PRODUCT) </th>
                    <th align="center" rowspan="2"
                        style="font-weight: bold; background-color:#D9E1F2; border: 1px solid #000000; vertical-align: center;">
                        Stok Akhir Netto (Kg) </th>
                    <th align="center" rowspan="2"
                        style="font-weight: bold; background-color:#D9E1F2; border: 1px solid #000000; vertical-align: center;">
                        Pembelian/Penambahan Netto (Kg) </th>
                    <th align="center" colspan="3"
                        style="font-weight: bold; background-color:#D9E1F2; border: 1px solid #000000; vertical-align: center;">
                        Produksi Netto (Kg) </th>
                    <th align="center" colspan="4"
                        style="font-weight: bold; background-color:#D9E1F2; border: 1px solid #000000; vertical-align: center;">
                        Hasil FG &amp; BP (Kg) </th>
                    <th align="center" colspan="5"
                        style="font-weight: bold; background-color:#D9E1F2; border: 1px solid #000000; vertical-align: center;">
                        Penjualan Kirim sampel Angler Kirim sampel ke Buyer (KG)</th>
                    <th align="center" rowspan="2"
                        style="font-weight: bold; background-color:#D9E1F2; border: 1px solid #000000; vertical-align: center;">
                        Stok Akhir Netto (Kg)</th>
                </tr>
                <tr>
                    <th align="center"
                        style="font-weight: bold; background-color:#D9E1F2; border: 1px solid #000000; vertical-align: center;">
                        Transfer Ke Produksi</th>
                    <th align="center"
                        style="font-weight: bold; background-color:#D9E1F2; border: 1px solid #000000; vertical-align: center;">
                        Penyusutan</th>
                    <th align="center"
                        style="font-weight: bold; background-color:#D9E1F2; border: 1px solid #000000; vertical-align: center;">
                        Netto Diterima Produksi</th>
                    <th align="center"
                        style="font-weight: bold; background-color:#D9E1F2; border: 1px solid #000000; vertical-align: center;">
                        FG</th>
                    <th align="center"
                        style="font-weight: bold; background-color:#D9E1F2; border: 1px solid #000000; vertical-align: center;">
                        BP</th>
                    <th align="center"
                        style="font-weight: bold; background-color:#D9E1F2; border: 1px solid #000000; vertical-align: center;">
                        Penyusutan</th>
                    <th align="center"
                        style="font-weight: bold; background-color:#D9E1F2; border: 1px solid #000000; vertical-align: center;">
                        Total</th>
                    <th align="center"
                        style="font-weight: bold; background-color:#D9E1F2; border: 1px solid #000000; vertical-align: center;">
                        Ambil Sample</th>
                    <th align="center"
                        style="font-weight: bold; background-color:#D9E1F2; border: 1px solid #000000; vertical-align: center;">
                        Menjadi Jamur</th>
                    <th align="center"
                        style="font-weight: bold; background-color:#D9E1F2; border: 1px solid #000000; vertical-align: center;">
                        Out</th>
                    <th align="center"
                        style="font-weight: bold; background-color:#D9E1F2; border: 1px solid #000000; vertical-align: center;">
                        Penyusutan</th>
                    <th align="center"
                        style="font-weight: bold; background-color:#D9E1F2; border: 1px solid #000000; vertical-align: center;">
                        Total</th>
                </tr>
            </thead>
            <tbody>
                @foreach (json_decode($dataArrayRejectSorting) as $key => $dataArrayRejectSorting)
                    <tr>
                        <th align="center" style="border: 1px solid #000000; color: blue">
                            {{ $dataArrayRejectSorting->product }}</th>
                        <th align="center" style="border: 1px solid #000000; color: blue">
                            {{ $dataArrayRejectSorting->stock_netto_incoming_before }}</th>
                        <th align="center" style="border: 1px solid #000000; color: blue"></th>
                        <th align="center" style="border: 1px solid #000000; color: blue"></th>
                        <th align="center" style="border: 1px solid #000000; color: blue"></th>
                        <th align="center" style="border: 1px solid #000000; color: blue"></th>
                        <th align="center" style="border: 1px solid #000000; color: blue"></th>
                        <th align="center" style="border: 1px solid #000000; color: blue">
                            {{ $dataArrayRejectSorting->reject_sorting_ultraviolet_today }}</th>
                        <th align="center" style="border: 1px solid #000000; color: blue"></th>
                        <th align="center" style="border: 1px solid #000000; color: blue">
                            {{ $dataArrayRejectSorting->total_reject_sorting_ultraviolet_today }}</th>
                        <th align="center" style="border: 1px solid #000000; color: blue">
                            {{ $dataArrayRejectSorting->total_reject_sorting_ultraviolet_today }}</th>
                        <th align="center" style="border: 1px solid #000000; color: blue">
                            {{ $dataArrayRejectSorting->total_reject_sorting_ultraviolet_today }}</th>
                        <th align="center" style="border: 1px solid #000000; color: blue"></th>
                        <th align="center" style="border: 1px solid #000000; color: blue"></th>
                        <th align="center" style="border: 1px solid #000000; color: blue"></th>
                        <th align="center" style="border: 1px solid #000000; color: blue">
                            {{ $dataArrayRejectSorting->last_netto_today }}</th>
                    </tr>
                @endforeach
                @foreach (json_decode($dataArrayRejectUV) as $key => $dataArrayRejectUV)
                    <tr>
                        <th align="center" style="border: 1px solid #000000; color: black">
                            {{ $dataArrayRejectUV->product }}</th>
                        <th align="center" style="border: 1px solid #000000; color: black">
                            {{ $dataArrayRejectUV->stock_netto_incoming_before }}</th>
                        <th align="center" style="border: 1px solid #000000; color: black"></th>
                        <th align="center" style="border: 1px solid #000000; color: black"></th>
                        <th align="center" style="border: 1px solid #000000; color: black"></th>
                        <th align="center" style="border: 1px solid #000000; color: black"></th>
                        <th align="center" style="border: 1px solid #000000; color: black"></th>
                        <th align="center" style="border: 1px solid #000000; color: black">
                            {{ $dataArrayRejectUV->total_reject_ultraviolet_today }}</th>
                        <th align="center" style="border: 1px solid #000000; color: black"></th>
                        <th align="center" style="border: 1px solid #000000; color: black">
                            {{ $dataArrayRejectUV->total_reject_ultraviolet_today }}</th>
                        <th align="center" style="border: 1px solid #000000; color: black">
                            {{ $dataArrayRejectUV->total_reject_ultraviolet_today }}</th>
                        <th align="center" style="border: 1px solid #000000; color: black">
                            {{ $dataArrayRejectUV->total_reject_ultraviolet_today }}</th>
                        <th align="center" style="border: 1px solid #000000; color: black"></th>
                        <th align="center" style="border: 1px solid #000000; color: black"></th>
                        <th align="center" style="border: 1px solid #000000; color: black"></th>
                        <th align="center" style="border: 1px solid #000000; color: black">
                            {{ $dataArrayRejectUV->last_netto_today }}</th>
                    </tr>
                @endforeach
                @foreach (json_decode($dataArrayRejectNotUV) as $key => $dataArrayRejectNotUV)
                    <tr>
                        <th align="center" style="border: 1px solid #000000; color: red">
                            {{ $dataArrayRejectNotUV->product }}</th>
                        <th align="center" style="border: 1px solid #000000; color: red">
                            {{ $dataArrayRejectNotUV->stock_netto_incoming_before }}</th>
                        <th align="center" style="border: 1px solid #000000; color: red"></th>
                        <th align="center" style="border: 1px solid #000000; color: red"></th>
                        <th align="center" style="border: 1px solid #000000; color: red"></th>
                        <th align="center" style="border: 1px solid #000000; color: red"></th>
                        <th align="center" style="border: 1px solid #000000; color: red"></th>
                        <th align="center" style="border: 1px solid #000000; color: red">
                            {{ $dataArrayRejectNotUV->total_reject_not_ultraviolet_today }}</th>
                        <th align="center" style="border: 1px solid #000000; color: red"></th>
                        <th align="center" style="border: 1px solid #000000; color: red">
                            {{ $dataArrayRejectNotUV->total_reject_not_ultraviolet_today }}</th>
                        <th align="center" style="border: 1px solid #000000; color: red">
                            {{ $dataArrayRejectNotUV->total_reject_not_ultraviolet_today }}</th>
                        <th align="center" style="border: 1px solid #000000; color: red">
                            {{ $dataArrayRejectNotUV->total_reject_not_ultraviolet_today }}</th>
                        <th align="center" style="border: 1px solid #000000; color: red"></th>
                        <th align="center" style="border: 1px solid #000000; color: red"></th>
                        <th align="center" style="border: 1px solid #000000; color: red"></th>
                        <th align="center" style="border: 1px solid #000000; color: red">
                            {{ $dataArrayRejectNotUV->last_netto_today }}</th>
                    </tr>
                @endforeach
                <tr>
                    <th align="center"
                        style="background-color: yellow; border: 1px solid #000000; font-weight: bold;">Total</th>
                    <th align="center" style="background-color: yellow; border: 1px solid #000000">
                        {{ $countAllTotalWeightReject }}</th>
                    <th align="center" style="background-color: yellow; border: 1px solid #000000"></th>
                    <th align="center" style="background-color: yellow; border: 1px solid #000000"></th>
                    <th align="center" style="background-color: yellow; border: 1px solid #000000"></th>
                    <th align="center" style="background-color: yellow; border: 1px solid #000000"></th>
                    <th align="center" style="background-color: yellow; border: 1px solid #000000"></th>
                    <th align="center" style="background-color: yellow; border: 1px solid #000000">
                        {{ $countAllTotalWeightRejectToday }}</th>
                    <th align="center" style="background-color: yellow; border: 1px solid #000000"></th>
                    <th align="center" style="background-color: yellow; border: 1px solid #000000">
                        {{ $countAllTotalWeightRejectToday }}</th>
                    <th align="center" style="background-color: yellow; border: 1px solid #000000">
                        {{ $countAllTotalWeightRejectToday }}</th>
                    <th align="center" style="background-color: yellow; border: 1px solid #000000">
                        {{ $countAllTotalWeightRejectToday }}</th>
                    <th align="center" style="background-color: yellow; border: 1px solid #000000"></th>
                    <th align="center" style="background-color: yellow; border: 1px solid #000000"></th>
                    <th align="center" style="background-color: yellow; border: 1px solid #000000"></th>
                    <th align="center" style="background-color: yellow; border: 1px solid #000000">
                        {{ $sumLastAllTotalWeightRejectToday }}</th>
                </tr>
            </tbody>
        </table>
    </div>
</body>

</html>
