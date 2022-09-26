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
                    <td align="left">2. Anggota 1 (Anggota)</td>
                </tr>
                <tr>
                    <th align="left">Supervisor / Line</th>
                    <td align="left">: {{ $dataShareLine->supervisor }} / {{ $dataShareLine->leader }}</td>
                    <td></td>
                    <td align="left">3. Anggota 2 (Anggota)</td>
                </tr>
                <tr>
                    <th align="left">Proses Produksi</th>
                    <td align="left">: UV</td>
                    <td></td>
                    <td align="left">4. Anggota 3 (Anggota)</td>
                </tr>
                <tr>
                    <th align="left">Jam Masuk - Selesai</th>
                    <td align="left">: {{ date('H:i', strtotime($pluckFirstUltraviolet)) }} - {{ date('H:i', strtotime($pluckLastUltraviolet)) }} WIB</td>
                    <td></td>
                    <td align="left">5. Anggota 4 (Anggota)</td>
                </tr>
                <tr>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td align="left">6. Anggota 5 (Anggota)</td>
                </tr>
                <tr>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td align="left">7. Anggota 6 (Anggota)</td>
                </tr>
                <tr>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td align="left">8. Anggota 7 (Anggota)</td>
                </tr>
                <tr>
                    <td colspan="7"></td>
                </tr>
                <tr>
                    <th align="center" rowspan="2">No.</th>
                    <th align="center" colspan="3">Finish Goods</th>
                    <th align="center" colspan="2">Reject</th>
                    <th align="center" rowspan="2">Susut</th>
                </tr>
                <tr>
                    <th align="center">Nama</th>
                    <th align="center">Berat Sebelum (Kg)</th>
                    <th align="center">Berat Setelah (Kg)</th>
                    <th align="center">Nama</th>
                    <th align="center">Berat(Kg)</th>
                </tr>
            </thead>
            <tbody class="text-center">
                @foreach ($dataUltraviolet as $dataUltraviolet)
                    <tr>
                        <td align="center">{{ $dataUltraviolet->no_bagian }}</td>
                        @if ($dataUltraviolet->status_sorting == 1)
                            <td align="center">{{ $dataUltraviolet->produk_bahan_baku }}</td>
                            <td align="center">{{ $dataUltraviolet->total_berat }}</td>
                            <td align="center">{{ $dataUltraviolet->berat_netto_ultraviolet }}</td>
                            <td align="center"></td>
                            <td align="center"></td>
                        @elseif ($dataUltraviolet->status_sorting == 0)
                            <td align="center"></td>
                            <td align="center"></td>
                            <td align="center"></td>
                            <td align="center">{{ $dataUltraviolet->produk_bahan_baku }}</td>
                            <td align="center">{{ $dataUltraviolet->berat_netto_ultraviolet }}</td>
                        @endif
                        <td align="center">{{ $dataUltraviolet->susut_ultraviolet }}</td>
                    </tr>
                @endforeach
                {{-- @foreach ($data_ultraviolet as $data_ultraviolet)
                    <tr>
                        <td align="center">{{ $data_ultraviolet->number }}</td>
                        <td align="center">{{ $data_ultraviolet->product_finish }}</td>
                        <td align="center">{{ $data_ultraviolet->finish_total }}</td>
                        <td align="center">{{ $data_ultraviolet->finish_netto }}</td>
                        <td align="center">{{ $data_ultraviolet->product_reject }}</td>
                        <td align="center">{{ $data_ultraviolet->reject_total }}</td>
                        <td align="center">{{ $data_ultraviolet->shrink }}</td>
                    </tr>
                @endforeach --}}
            </tbody>
        </table>
    </div>
</body>

</html>
