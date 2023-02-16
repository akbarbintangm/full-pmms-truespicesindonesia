<!DOCTYPE html>
<html lang="en">

<head>
    <base href="{{ url('/') }}">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta content="{{ csrf_token() }}" name="csrf-token">
    <title>{{ config('app.name', 'TruSpices Indonesia') }}</title>
</head>

<body>
    <div>
        {{-- Table Raw Materials --}}
        <table>
            <thead>
                <tr>
                    <td colspan="4"></td>
                </tr>
                <tr>
                    <td colspan="4"></td>
                </tr>
                <tr>
                    <td colspan="4"></td>
                </tr>
                <tr>
                    <td colspan="4"></td>
                </tr>
                <tr>
                    <th align="center" style="border: 1px solid #000000; font-weight: bold;">STOCK OPNAME HARIAN</th>
                    <th align="right" style="border: 1px solid #000000; font-weight: bold; background-color: #FEF2CC;">{{ date('d M Y') }}</th>
                    <th align="center" style="border: 1px solid #000000; font-weight: bold; background-color: #92D050;">+</th>
                    <th align="center" colspan="3" style="border: 1px solid #000000; font-weight: bold; background-color: #FBE4D6;">-</th>
                    <th align="center" colspan="4" style="border: 1px solid #000000; font-weight: bold; background-color: #92D050;">+</th>
                    <th align="center" colspan="3" style="border: 1px solid #000000; font-weight: bold; background-color: #FBE4D6;">-</th>
                    <th align="center" style="border: 1px solid #000000; font-weight: bold; background-color: #FEF2CC;">{{ date('d M Y', strtotime('+ 1 day')) }}</th>
                </tr>
                <tr>
                    <th align="center" rowspan="2" style="font-weight: bold; background-color:#D9E1F2; border: 1px solid #000000; vertical-align: center;">Nama Barang (RAW MATERIAL) </th>
                    <th align="center" rowspan="2" style="font-weight: bold; background-color:#D9E1F2; border: 1px solid #000000; vertical-align: center;">Stok Akhir Netto (Kg) </th>
                    <th align="center" rowspan="2" style="font-weight: bold; background-color:#D9E1F2; border: 1px solid #000000; vertical-align: center;">Pembelian/Penambahan Netto (Kg) </th>
                    <th align="center" colspan="3" style="font-weight: bold; background-color:#D9E1F2; border: 1px solid #000000; vertical-align: center;">Produksi Netto (Kg) </th>
                    <th align="center" colspan="4" style="font-weight: bold; background-color:#D9E1F2; border: 1px solid #000000; vertical-align: center;">Hasil FG &amp; BP (Kg) </th>
                    <th align="center" colspan="3" style="font-weight: bold; background-color:#D9E1F2; border: 1px solid #000000; vertical-align: center;">Penjualan/Kirim sampel Angler/Kirim sampel ke Buyer (KG)</th>
                    <th align="center" rowspan="2" style="font-weight: bold; background-color:#D9E1F2; border: 1px solid #000000; vertical-align: center;">Stok Akhir Netto (Kg)</th>
                </tr>
                <tr>
                    <th align="center" style="font-weight: bold; background-color:#D9E1F2; border: 1px solid #000000; vertical-align: center;">Transfer Ke Produksi</th>
                    <th align="center" style="font-weight: bold; background-color:#D9E1F2; border: 1px solid #000000; vertical-align: center;">Penyusutan</th>
                    <th align="center" style="font-weight: bold; background-color:#D9E1F2; border: 1px solid #000000; vertical-align: center;">Netto Diterima Produksi</th>
                    <th align="center" style="font-weight: bold; background-color:#D9E1F2; border: 1px solid #000000; vertical-align: center;">FG</th>
                    <th align="center" style="font-weight: bold; background-color:#D9E1F2; border: 1px solid #000000; vertical-align: center;">BP</th>
                    <th align="center" style="font-weight: bold; background-color:#D9E1F2; border: 1px solid #000000; vertical-align: center;">Penyusutan</th>
                    <th align="center" style="font-weight: bold; background-color:#D9E1F2; border: 1px solid #000000; vertical-align: center;">Total</th>
                    <th align="center" style="font-weight: bold; background-color:#D9E1F2; border: 1px solid #000000; vertical-align: center;">Out</th>
                    <th align="center" style="font-weight: bold; background-color:#D9E1F2; border: 1px solid #000000; vertical-align: center;">Penyusutan</th>
                    <th align="center" style="font-weight: bold; background-color:#D9E1F2; border: 1px solid #000000; vertical-align: center;">Total</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td align="center" style="border: 1px solid #000000">Nutmeg In Shell A</td>
                    <td align="center" style="border: 1px solid #000000"> 23,55 </td>
                    <td align="center" style="border: 1px solid #000000"></td>
                    <td align="center" style="border: 1px solid #000000"></td>
                    <th align="center" style="border: 1px solid #000000"></th>
                    <th align="center" style="border: 1px solid #000000"></th>
                    <th align="center" style="border: 1px solid #000000"></th>
                    <th align="center" style="border: 1px solid #000000"></th>
                    <th align="center" style="border: 1px solid #000000"></th>
                    <th align="center" style="border: 1px solid #000000"></th>
                    <th align="center" style="border: 1px solid #000000"></th>
                    <th align="center" style="border: 1px solid #000000"></th>
                    <th align="center" style="border: 1px solid #000000"></th>
                    <th align="center" style="border: 1px solid #000000"></th>
                </tr>
                <tr>
                    <td align="center" style="background-color: yellow; border: 1px solid #000000; font-weight: bold;">Total</td>
                    <td align="center" style="background-color: yellow; border: 1px solid #000000">9.518,62</td>
                    <td align="center" style="background-color: yellow; border: 1px solid #000000"></td>
                    <td align="center" style="background-color: yellow; border: 1px solid #000000"></td>
                    <th align="center" style="background-color: yellow; border: 1px solid #000000"></th>
                    <th align="center" style="background-color: yellow; border: 1px solid #000000"></th>
                    <th align="center" style="background-color: yellow; border: 1px solid #000000"></th>
                    <th align="center" style="background-color: yellow; border: 1px solid #000000"></th>
                    <th align="center" style="background-color: yellow; border: 1px solid #000000"></th>
                    <th align="center" style="background-color: yellow; border: 1px solid #000000"></th>
                    <th align="center" style="background-color: yellow; border: 1px solid #000000"></th>
                    <th align="center" style="background-color: yellow; border: 1px solid #000000"></th>
                    <th align="center" style="background-color: yellow; border: 1px solid #000000"></th>
                    <th align="center" style="background-color: yellow; border: 1px solid #000000"></th>
                </tr>
            </tbody>
        </table>
        {{-- Table Finish Goods --}}
        <table>
            <thead>

                <tr>
                    <th align="center" rowspan="2" style="font-weight: bold; background-color:#D9E1F2; border: 1px solid #000000; vertical-align: center;">Nama Barang (FINISH GOODS) </th>
                    <th align="center" rowspan="2" style="font-weight: bold; background-color:#D9E1F2; border: 1px solid #000000; vertical-align: center;">Stok Akhir Netto (Kg) </th>
                    <th align="center" rowspan="2" style="font-weight: bold; background-color:#D9E1F2; border: 1px solid #000000; vertical-align: center;">Pembelian/Penambahan Netto (Kg) </th>
                    <th align="center" colspan="3" style="font-weight: bold; background-color:#D9E1F2; border: 1px solid #000000; vertical-align: center;">Produksi Netto (Kg) </th>
                    <th align="center" colspan="4" style="font-weight: bold; background-color:#D9E1F2; border: 1px solid #000000; vertical-align: center;">Hasil FG &amp; BP (Kg) </th>
                    <th align="center" colspan="3" style="font-weight: bold; background-color:#D9E1F2; border: 1px solid #000000; vertical-align: center;">Penjualan Kirim sampel Angler Kirim sampel ke Buyer (KG)</th>
                    <th align="center" rowspan="2" style="font-weight: bold; background-color:#D9E1F2; border: 1px solid #000000; vertical-align: center;">Stok Akhir Netto (Kg)</th>
                </tr>
                <tr>
                    <th align="center" style="font-weight: bold; background-color:#D9E1F2; border: 1px solid #000000; vertical-align: center;">Transfer Ke Produksi</th>
                    <th align="center" style="font-weight: bold; background-color:#D9E1F2; border: 1px solid #000000; vertical-align: center;">Penyusutan</th>
                    <th align="center" style="font-weight: bold; background-color:#D9E1F2; border: 1px solid #000000; vertical-align: center;">Netto Diterima Produksi</th>
                    <th align="center" style="font-weight: bold; background-color:#D9E1F2; border: 1px solid #000000; vertical-align: center;">FG</th>
                    <th align="center" style="font-weight: bold; background-color:#D9E1F2; border: 1px solid #000000; vertical-align: center;">BP</th>
                    <th align="center" style="font-weight: bold; background-color:#D9E1F2; border: 1px solid #000000; vertical-align: center;">Penyusutan</th>
                    <th align="center" style="font-weight: bold; background-color:#D9E1F2; border: 1px solid #000000; vertical-align: center;">Total</th>
                    <th align="center" style="font-weight: bold; background-color:#D9E1F2; border: 1px solid #000000; vertical-align: center;">Out</th>
                    <th align="center" style="font-weight: bold; background-color:#D9E1F2; border: 1px solid #000000; vertical-align: center;">Penyusutan</th>
                    <th align="center" style="font-weight: bold; background-color:#D9E1F2; border: 1px solid #000000; vertical-align: center;">Total</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td align="center" style="border: 1px solid #000000">Nutmeg In Shell A</td>
                    <td align="center" style="border: 1px solid #000000"> 23,55 </td>
                    <td align="center" style="border: 1px solid #000000"></td>
                    <td align="center" style="border: 1px solid #000000"></td>
                    <th align="center" style="border: 1px solid #000000"></th>
                    <th align="center" style="border: 1px solid #000000"></th>
                    <th align="center" style="border: 1px solid #000000"></th>
                    <th align="center" style="border: 1px solid #000000"></th>
                    <th align="center" style="border: 1px solid #000000"></th>
                    <th align="center" style="border: 1px solid #000000"></th>
                    <th align="center" style="border: 1px solid #000000"></th>
                    <th align="center" style="border: 1px solid #000000"></th>
                    <th align="center" style="border: 1px solid #000000"></th>
                    <th align="center" style="border: 1px solid #000000"></th>
                </tr>
                <tr>
                    <td align="center" style="background-color: yellow; border: 1px solid #000000; font-weight: bold;">Total</td>
                    <td align="center" style="background-color: yellow; border: 1px solid #000000">9.518,62</td>
                    <td align="center" style="background-color: yellow; border: 1px solid #000000"></td>
                    <td align="center" style="background-color: yellow; border: 1px solid #000000"></td>
                    <th align="center" style="background-color: yellow; border: 1px solid #000000"></th>
                    <th align="center" style="background-color: yellow; border: 1px solid #000000"></th>
                    <th align="center" style="background-color: yellow; border: 1px solid #000000"></th>
                    <th align="center" style="background-color: yellow; border: 1px solid #000000"></th>
                    <th align="center" style="background-color: yellow; border: 1px solid #000000"></th>
                    <th align="center" style="background-color: yellow; border: 1px solid #000000"></th>
                    <th align="center" style="background-color: yellow; border: 1px solid #000000"></th>
                    <th align="center" style="background-color: yellow; border: 1px solid #000000"></th>
                    <th align="center" style="background-color: yellow; border: 1px solid #000000"></th>
                    <th align="center" style="background-color: yellow; border: 1px solid #000000"></th>
                </tr>
            </tbody>
        </table>
    </div>
</body>

</html>
