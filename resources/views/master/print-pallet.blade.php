<!DOCTYPE html>
<html lang="zxx" class="js">

<head>
    <base href="{{ url('/') }}">
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    {{-- CSRF Token --}}
    <meta name="csrf-token" content="{{ csrf_token() }}">
    {{-- <title>{{ config('app.name', 'TruSpices Indonesia') }}</title> --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/normalize/7.0.0/normalize.min.css">
    <title>TruSpices Indonesia</title>
    <link rel="shortcut icon" href="{{ asset('lib/images/logo-full.png') }}">
    {{-- Fonts --}}
    <link rel="dns-prefetch" href="//fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css?family=Nunito" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('lib/css/paper.css') }}">


    <style>
        @page {
            size: stiker;
        }
    </style>

    <style>
        body {
            padding: 0;
            margin: 0;
            font-family: Arial, Helvetica, sans-serif
        }

        .good-name {
            font-size: 5mm;
            font-weight: 900;
            line-height: 1mm;
        }

        .lot-number {
            font-size: 5mm;
            font-weight: 500;
            line-height: 10mm;

        }

        .card-label {
            padding: 3mm 0;
            border: 1px solid #000000;
            border-radius: 20px;
        }
    </style>
</head>

<body class="stiker" onload="printPromot()">
    @if (empty($printPallet))
        {{-- Empty State --}}
    @else
        @foreach ($printPallet as $printPallet)
            <section align="center" class="sheet padding-1mm">
                <div class="card-label">
                    <small class="good-name">{{ $printPallet->pallet_code }}</small>
                    <hr>
                    <small class="lot-number"><b>Pallet Number :</b> {{ $printPallet->pallet_code }}</small>
                    <div class="code">{!! DNS1D::getBarcodeSVG($printPallet->pallet_code_barcode, 'C128', 1.7, 80) !!}</div>
                </div>
            </section>
        @endforeach
    @endif
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>

    <script>
        function printPromot() {
            window.print();
        }

        const doc = new jsPDF({
            orientation: "potrait",
            unit: "mm",
            format: [100, 50]
        });

        doc.text("Hello world!", 1, 1);
        doc.save("two-by-four.pdf");
    </script>
</body>

</html>
