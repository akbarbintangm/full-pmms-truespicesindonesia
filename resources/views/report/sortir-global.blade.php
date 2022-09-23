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
                    <th colspan="8" align="center">
                        <h3>LAPORAN HARIAN PRODUKSI</h3>
                    </th>
                </tr>
                <tr>
                    <td colspan="8"></td>
                </tr>
                <tr>
                    <th align="left">Nama Bahan Baku</th>
                    <td align="left">: KAYU</td>
                    <td></td>
                    <th align="left">Anggota Line</th>
                    <th align="left" colspan="2">Absensi</th>
                    <th align="left" colspan="2">Catatan</th>
                </tr>
                <tr>
                    <th align="left">Nama Supplier / No. PO</th>
                    <td align="left">: KDK - Kadek / 001</td>
                    <td></td>
                    <td align="left">1. Akbar B M (Leader)</td>
                    <td align="left" colspan="2">Tidak Masuk</td>
                </tr>
                <tr>
                    <th align="left">Tgl. Produksi / Shift</th>
                    <td align="left">: Jum'at, 23 Sep 2022 / 1</td>
                    <td></td>
                    <td align="left">2. Anggota 1 (Anggota)</td>
                    <td align="left" colspan="2">Datang Telat</td>
                </tr>
                <tr>
                    <th align="left">Supervisor / Line</th>
                    <td align="left">: Elfath / A</td>
                    <td></td>
                    <td align="left">3. Anggota 2 (Anggota)</td>
                    <td align="left" colspan="2">Pulang Awal</td>
                </tr>
                <tr>
                    <th align="left">Proses Produksi</th>
                    <td align="left">: Sortir</td>
                    <td></td>
                    <td align="left">4. Anggota 3 (Anggota)</td>
                    <td align="left" colspan="2">Nama :</td>
                </tr>
                <tr>
                    <th align="left">Jam Masuk - Selesai</th>
                    <td align="left">: 08:00 - 12:59 WIB</td>
                    <td></td>
                    <td align="left">5. Anggota 4 (Anggota)</td>
                    <td align="left" colspan="2">1.</td>
                </tr>
                 <tr>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td align="left">6. Anggota 5 (Anggota)</td>
                    <td align="left" colspan="2">2.</td>
                </tr>
                <tr>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td align="left">7. Anggota 6 (Anggota)</td>
                    <td align="left"colspan="2">3.</td>
                </tr>
                <tr>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td align="left">8. Anggota 7 (Anggota)</td>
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
                    <th align="center" colspan="2">Finish Goods</th>
                    <th align="center" colspan="2">Reject</th>
                    <th align="center" rowspan="2">Susut</th>
                </tr>
                <tr>
                    <th align="center">Nama</th>
                    <th align="center">Berat (Kg)</th>
                    <th align="center">Nama</th>
                    <th align="center">Berat (Kg)</th>
                </tr>
            </thead>
            <tbody class="text-center">
                {{-- @foreach ($dataGlobal as $dataGlobal) --}}
                <tr>
                    <td align="center">no_bagian</td>
                    <td align="center">label_detail</td>
                    <td align="center">berat_netto_cracking</td>
                    <td align="center">berat_sak</td>
                    <td align="center">by_product_finish_good</td>
                    <td align="center">berat_netto_finish_goods</td>
                    <td align="center">by_product_reject</td>
                    <td align="center">berat_netto_reject</td>
                    <td align="center">susut_sorting</td>
                </tr>
                {{-- @endforeach --}}
            </tbody>
        </table>
    </div>
</body>

</html>
