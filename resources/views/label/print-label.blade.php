<!DOCTYPE html>
<html lang="zxx" class="js">

<head>
    <base href="{{ url('/') }}">
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    {{-- CSRF Token --}}
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/normalize/7.0.0/normalize.min.css">
    {{-- <title>{{ config('app.name', 'TruSpices Indonesia') }}</title> --}}
    <title>{{ $printDetailLabel->label_detail }}</title>
    <link rel="shortcut icon" href="{{ asset('lib/images/logo-full.png') }}">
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
            font-size: 5.5mm;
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

<body onload="printPromot()" class="stiker">
    <section align="center" class="sheet padding-1mm">
        <div class="card-label">
            <small class="good-name">{{ $printDetailLabel->nama_bahan_baku }}</small>
            <hr>
            <small class="lot-number"><b>Lot Number :</b> {{ $printDetailLabel->label_detail }}</small>
            <div class="code">{!! DNS1D::getBarcodeSVG($printDetailLabel->label_detail_barcode, 'C128', 2.3, 80) !!}</div>
        </div>
    </section>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <script>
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
