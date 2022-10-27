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
    <style>
        .cell-border {
            border: 1px solid #000000;
        }
    </style>
</head>

<body class="bg-white p-1">
    <div class="table-responsive my-5 px-5">
        <table class="table">
            <thead class="table-dark text-center">
                <tr>
                    <th colspan="6" align="center">
                        <h3>PT. Truespices Indonesia</h3>
                    </th>
                </tr>
                <tr>
                    <td colspan="6" align="center">
                        <p>Pergudangan Meiko Abadi 7 Blok E18 - E19, Jati II, Jimbaran Wetan, Wonoayu, Sidoarjo Regency,
                            East Java 61261</p>
                    </td>
                </tr>
                <tr>
                    <td colspan="6"></td>
                </tr>
                <tr>
                    <th colspan="6" align="center">
                        <h4>REKAP PENGAMBILAN BAHAN BAKU KE PRODUKSI</h4>
                    </th>
                </tr>
                <tr>
                    <td colspan="6"></td>
                </tr>
                <tr>
                    <th align="center">No.</th>
                    <th align="center">Tgl. Permintaan</th>
                    <th align="center">Label (X)</th>
                    <th align="center">Nama Bahan Baku</th>
                    <th align="center">Berat Netto Bahan Baku (Kg)</th>
                    <th align="center">Berat Timbangan (Kg)</th>
                    <th align="center">Berat Sak (Kg)</th>
                    <th align="center">Berat Bersih (Kg)</th>
                    <th align="center">Susut (Kg)</th>
                </tr>
            </thead>
            <tbody class="text-center">
                @foreach ($dataGlobal as $dataGlobal)
                    <tr>
                        <td style="border: 1px solid #000000" align="center">{{ $dataGlobal->no_bagian }}</td>
                        <td style="border: 1px solid #000000" align="center">{{ $dataGlobal->tanggal_permintaan }}</td>
                        <td style="border: 1px solid #000000" align="center">{{ $dataGlobal->label_detail }}</td>
                        <td style="border: 1px solid #000000" align="center">{{ $dataGlobal->nama_bahan_baku }}</td>
                        <td style="border: 1px solid #000000" align="center">{{ $dataGlobal->berat_netto_tf }}</td>
                        <td style="border: 1px solid #000000" align="center">{{ $dataGlobal->berat_bruto_tf }}</td>
                        <td style="border: 1px solid #000000" align="center">{{ $dataGlobal->berat_sak_tf }}</td>
                        <td style="border: 1px solid #000000" align="center">{{ $dataGlobal->berat_bersih }}</td>
                        <td style="border: 1px solid #000000" align="center">{{ $dataGlobal->susut }}</td>
                    </tr>
                @endforeach
                <tr>
                    <th style="border: 1px solid #000000" align="left" colspan="5">GRAND TOTAL</th>
                    <th style="border: 1px solid #000000" align="center">{{ $sumBrutoTotal }}</th>
                    <th style="border: 1px solid #000000" align="center">{{ $sumSakTotal }}</th>
                    <th style="border: 1px solid #000000" align="center">{{ $sumBersihTotal }}</th>
                    <th style="border: 1px solid #000000" align="center">{{ $sumSusutTotal }}</th>
                </tr>
            </tbody>
        </table>
    </div>
    <div>
        <table>
            <thead>
                <tr>
                    <td align="center">Dibuat oleh,</td>
                    <td align="center">Diketahui oleh,</td>
                    <td align="center">Diperiksa oleh,</td>
                    <td align="center">Diketahui oleh,</td>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><br></td>
                </tr>
                <tr>
                    <td><br></td>
                </tr>
                <tr>
                    <td><br></td>
                </tr>
                <tr>
                    <td align="center" style="border: 1px solid #000000">(Warehouse)</td>
                    <td align="center" style="border: 1px solid #000000">(Produksi)</td>
                    <td align="center" style="border: 1px solid #000000">(Finance)</td>
                    <td align="center" style="border: 1px solid #000000">(General Manager)</td>
                </tr>
            </tbody>
        </table>
    </div>
</body>

</html>
