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
    <link rel="shortcut icon" href="{{ asset('lib/images/logo-full.png') }}">
    {{-- Fonts --}}
    <link rel="dns-prefetch" href="//fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css?family=Nunito" rel="stylesheet">
    {{-- StyleSheets --}}
    <link rel="stylesheet" href="{{ asset('lib/css/dashlite-dashboard/dashlite.css?ver=2.9.1') }}">
    <link id="skin-default" rel="stylesheet" href="{{ asset('lib/css/dashlite-dashboard/theme.css?ver=2.9.1') }}">
    <link rel="stylesheet" href="{{ asset('lib/css/main.css') }}">
</head>

<body class="bg-white p-1">
    <div class="text-center">
        <img src="{{ asset('lib/images/logo-full.png') }}" width="70" class="img-fluid text-center" alt="">
        <h3 class="mt-3">PT. Truespices Indonesia</h3>
        <p>Pergudangan Meiko Abadi 7 Blok E18 - E19, Jati II, Jimbaran Wetan, Wonoayu, <br> Sidoarjo Regency, East Java
            61261</p>
    </div>
    <hr class="mx-5">
    <div class="text-center">
        <h5>Rekap Incoming Bahan Baku</h5>
        <p>Berat Sak : 0,2 Kg</p>
    </div>

    <div class="table-responsive my-5 px-5">
        <table class="table">
            <thead class="table-dark text-center">
                <tr >
                    <th>{{ date('l, d M Y') }}</th>
                </tr>
                <tr>
                    <th scope="col">No.</th>
                    <th scope="col">Name Product</th>
                    <th scope="col">Label (X)</th>
                    <th scope="col">Berat Bruto (Kg)</th>
                    <th scope="col">Berat Sak (Kg)</th>
                    <th scope="col">Berat Netto (Kg)</th>
                </tr>
            </thead>
            <tbody class="text-center">
                <tr>
                    <th scope="row">1</th>
                    <td>Nutmeg ABCD </td>
                    <td>X.NMAB.VSS.0002/0001</td>
                    
                    <td>30.9</td>
                    <td>0.2</td>
                    <td>30.7</td>
                </tr>
                <tr>
                    <th scope="row">2</th>
                    <td>Nutmeg ABCD </td>
                    <td>X.NMAB.VSS.0002/0001</td>
                    
                    <td>30.9</td>
                    <td>0.2</td>
                    <td>30.7</td>
                </tr>
                <tr>
                    <th scope="row">2</th>
                    <td>Nutmeg ABCD </td>
                    <td>X.NMAB.VSS.0002/0001</td>
                    
                    <td>30.9</td>
                    <td>0.2</td>
                    <td>30.7</td>
                </tr>
            </tbody>
        </table>
    </div>

</body>

</html>
