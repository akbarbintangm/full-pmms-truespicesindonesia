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
                        <h3>PT. Truespices Indonesia</h3>
                    </th>
                </tr>
                <tr>
                    <td colspan="7" align="center">
                        <p>Pergudangan Meiko Abadi 7 Blok E18 - E19, Jati II, Jimbaran Wetan, Wonoayu, Sidoarjo Regency, East Java 61261</p>
                    </td>
                </tr>
                <tr>
                    <td colspan="7"></td>
                </tr>
                <tr>
                    <th colspan="7" align="center">
                        <h4>LAPORAN CRACKING | {{ $pluckLabelTransfer }}</h4>
                    </th>
                </tr>
                <tr>
                    <td colspan="7"></td>
                </tr>
                <tr>
                    <th align="center">Jam Masuk</th>
                    <td style="background-color: aqua;" align="center">{{ date('H:i', strtotime($firstHour)) }} WIB</td>
                    <th align="center">Jam Selesai</th>
                    <td style="background-color: aqua;" align="center">{{ date('H:i', strtotime($lastHour)) }} WIB</td>
                    <th align="center">Shift {{ $shift }}</th>
                </tr>
                <tr>
                    <th style="border: 1px solid #000000; font-weight: bold; background-color: yellow;" align="center">No.</th>
                    <th style="border: 1px solid #000000; font-weight: bold; background-color: yellow;" align="center">Label (X)</th>
                    <th style="border: 1px solid #000000; font-weight: bold; background-color: yellow;" align="center">Bruto (Kg)</th>
                    <th style="border: 1px solid #000000; font-weight: bold; background-color: yellow;" align="center">Sak (Kg)</th>
                    <th style="border: 1px solid #000000; font-weight: bold; background-color: yellow;" align="center">Bruto (Setelah Cracking)</th>
                    <th style="border: 1px solid #000000; font-weight: bold; background-color: yellow;" align="center">Netto (Setelah Cracking)</th>
                    <th style="border: 1px solid #000000; font-weight: bold; background-color: yellow;" align="center">Susut (Kg)</th>
                </tr>
            </thead>
            <tbody class="text-center">
                @foreach ($dataGlobal as $dataGlobal)
                    <tr>
                        <td style="border: 1px solid #000000" align="center">{{ $dataGlobal->no_bagian }}</td>
                        <td style="border: 1px solid #000000" align="center">{{ $pluckLabelTransfer }}/{{ $dataGlobal->no_bagian }}</td>
                        <td style="border: 1px solid #000000" align="center">{{ $dataGlobal->berat_bruto_tf_cracking }}</td>
                        <td style="border: 1px solid #000000" align="center">{{ $dataGlobal->berat_sak_tf_cracking }}</td>
                        <td style="border: 1px solid #000000" align="center">{{ $dataGlobal->berat_bruto_cracking }}</td>
                        <td style="border: 1px solid #000000" align="center">{{ $dataGlobal->berat_netto_cracking }}</td>
                        <td style="border: 1px solid #000000" align="center">{{ $dataGlobal->susut_cracking }}</td>
                    </tr>
                @endforeach
                 <tr>
                    <th  style="border: 1px solid #000000; font-weight: bold; background-color: yellow;" align="left" colspan="5">GRAND TOTAL</th>
                    <th  style="border: 1px solid #000000; font-weight: bold; background-color: yellow;" align="center">{{ $sumNettoTotal }}</th>
                    <th  style="border: 1px solid #000000; font-weight: bold; background-color: yellow;" align="center">{{ $sumSusutTotal }}</th>
                </tr>
            </tbody>
        </table>
    </div>
</body>

</html>
