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

<body class="bg-white p-5" onload="printPromot()">
    <div class="card col-xl-4 mx-auto p-3 text-center" style="border-radius: 20px">
        <h4 class="text-center pt-3">Nutmeg In Shell AT</h4>
        <hr>
        <p class="h6"><b>Lot Number :</b> {{ $printDetailLabel->label_detail }}</p>
        @php
            $barcode = $printDetailLabel->label_detail_barcode;
        @endphp
        <div class="mt-1 mx-auto">{!! DNS1D::getBarcodeSVG($printDetailLabel->label_detail_barcode, 'C128', 1.5, 70) !!}</div>
        <h6 class="mt-1 font-weight-lighter" style="font-size: 25px;">{{ $printDetailLabel->label_detail_barcode }}</h6>
    </div>
    <script>
        function printPromot() {
            window.print();
        }
    </script>
</body>

</html>
