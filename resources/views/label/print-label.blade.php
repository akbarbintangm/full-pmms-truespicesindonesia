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

        .netto-name {
            font-size: 3mm;
            font-weight: 500;
            line-height: 0.5mm;
        }

        .good-name {
            font-size: 4.5mm;
            font-weight: 850;
            line-height: 0.5mm;
        }

        .lot-number {
            font-size: 3.5mm;
            font-weight: 500;
            line-height: 7mm;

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
            <small class="good-name">{{ $printDetailLabel->nama_bahan_baku }}</small><br>

            <small class="netto-name"><b>Berat Netto : {{ $printDetailLabel->berat_netto }} Kg</b></b></small>
            <hr>
            <small class="lot-number"><b>Lot Number :</b> {{ $printDetailLabel->label_detail }}</small>
            <div class="code">{!! DNS1D::getBarcodeSVG($printDetailLabel->label_detail_barcode, 'C128', 1.3, 71) !!}</div>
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
