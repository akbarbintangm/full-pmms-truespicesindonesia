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

<body class="bg-white p-1" onload="printPromot()">
    <div class="row">
        <div class="card col-xl mx-1 my-auto px-3 py-1 text-center"
            style="border-radius: 20px; width: 375px; height: 189px;">
            <h4 class="text-center pt-2">{{ $printDetailLabel->nama_bahan_baku }}</h4>
            <hr style="margin-top: 0.3rem;  margin-bottom: 0.5rem;">
            <p class="h6"><b>Lot Number :</b> {{ $printDetailLabel->label_detail }}</p>
            <div class="mt-1 mx-auto">{!! DNS1D::getBarcodeSVG($printDetailLabel->label_detail_barcode, 'C128', 1.5, 70)
                !!}</div>
            {{-- <h6 class="mt-1 font-weight-lighter" style="font-size: 25px;">{{
                $printDetailLabel->label_detail_barcode }}</h6> --}}
        </div>
        <div class="card col-xl mx-1 my-auto px-3 py-1 text-center"
            style="border-radius: 20px; width: 375px; height: 189px;">
            <h4 class="text-center pt-2">{{ $printDetailLabel->nama_bahan_baku }}</h4>
            <hr style="margin-top: 0.3rem;  margin-bottom: 0.5rem;">
            <p class="h6"><b>Lot Number :</b> {{ $printDetailLabel->label_detail }}</p>
            <div class="mt-1 mx-auto">{!! DNS1D::getBarcodeSVG($printDetailLabel->label_detail_barcode, 'C128', 1.5, 70)
                !!}</div>
            {{-- <h6 class="mt-1 font-weight-lighter" style="font-size: 25px;">{{
                $printDetailLabel->label_detail_barcode }}</h6> --}}
        </div>
        <div class="card col-xl mx-1 my-auto px-3 py-1 text-center"
            style="border-radius: 20px; width: 375px; height: 189px;">
            <h4 class="text-center pt-2">{{ $printDetailLabel->nama_bahan_baku }}</h4>
            <hr style="margin-top: 0.3rem;  margin-bottom: 0.5rem;">
            <p class="h6"><b>Lot Number :</b> {{ $printDetailLabel->label_detail }}</p>
            <div class="mt-1 mx-auto">{!! DNS1D::getBarcodeSVG($printDetailLabel->label_detail_barcode, 'C128', 1.5, 70)
                !!}</div>
            {{-- <h6 class="mt-1 font-weight-lighter" style="font-size: 25px;">{{
                $printDetailLabel->label_detail_barcode }}</h6> --}}
        </div>
    </div>
    <script>
        function printPromot() {
            window.print();
        }
    </script>
</body>

</html>
