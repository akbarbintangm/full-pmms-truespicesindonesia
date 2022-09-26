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
            {{-- <thead class="table-dark text-center">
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
                    <td align="center">{{ date('H:i', strtotime($firstHour)) }} WIB</td>
                    <th align="center">Jam Selesai</th>
                    <td align="center">{{ date('H:i', strtotime($lastHour)) }} WIB</td>
                </tr>
                <tr>
                    <th align="center">No.</th>
                    <th align="center">Label (X)</th>
                    <th align="center">Berat Bruto (Kg)</th>
                    <th align="center">Berat Sak (Kg)</th>
                    <th align="center">Berat Bruto (Setelah Cracking)</th>
                    <th align="center">Berat Netto (Setelah Cracking)</th>
                    <th align="center">Susut (Kg)</th>
                </tr>
            </thead> --}}
            <thead class="table-dark text-center">
                <tr>
                    <th>Bahan Baku</th>
                    <th>Label Detail</th>
                    <th>Code Barcode</th>
                </tr>
            </thead>
            <tbody class="text-center">
                @foreach ($labels as $labels)
                    <tr>
                        <td></td>
                        <td></td>
                        <td></td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</body>

</html>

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
                    <td align="center">{{ date('H:i', strtotime($firstHour)) }} WIB</td>
                    <th align="center">Jam Selesai</th>
                    <td align="center">{{ date('H:i', strtotime($lastHour)) }} WIB</td>
                </tr>
                <tr>
                    <th align="center">No.</th>
                    <th align="center">Label (X)</th>
                    <th align="center">Berat Bruto (Kg)</th>
                    <th align="center">Berat Sak (Kg)</th>
                    <th align="center">Berat Bruto (Setelah Cracking)</th>
                    <th align="center">Berat Netto (Setelah Cracking)</th>
                    <th align="center">Susut (Kg)</th>
                </tr>
            </thead>
            <tbody class="text-center">
                @foreach ($dataGlobal as $dataGlobal)
                    <tr>
                        <td align="center">{{ $dataGlobal->no_bagian }}</td>
                        <td align="center">{{ $pluckLabelTransfer }}/{{ $dataGlobal->no_bagian }}</td>
                        <td align="center">{{ $dataGlobal->berat_bruto_tf_cracking }}</td>
                        <td align="center">{{ $dataGlobal->berat_sak_tf_cracking }}</td>
                        <td align="center">{{ $dataGlobal->berat_bruto_cracking }}</td>
                        <td align="center">{{ $dataGlobal->berat_netto_cracking }}</td>
                        <td align="center">{{ $dataGlobal->susut_cracking }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</body>

</html>
