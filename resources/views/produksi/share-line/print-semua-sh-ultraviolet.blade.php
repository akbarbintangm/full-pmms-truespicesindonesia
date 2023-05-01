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

<body class="stiker" onload="printPromot()">
    @if (empty(json_decode($dataReturnLabel)))
        {{-- Empty State --}}
    @else
        @foreach (json_decode($dataReturnLabel) as $dataReturnLabel)
            {{-- <div class="card col-xl mx-1 my-auto px-3 py-1 text-center"
                    style="border-radius: 20px; width: 375px; height: 189px;">
                    <h4 class="text-center pt-2">{{ $dataReturnLabel->produk_bahan_baku }}</h4>
                    <hr style="margin-top: 0.3rem;  margin-bottom: 0.5rem;">
                    <p class="h6"><b>Lot Number :</b> {{ $dataReturnLabel->label_ultraviolet }}</p>
                    <div class="mt-1 mx-auto">{!! DNS1D::getBarcodeSVG($dataReturnLabel->label_ultraviolet_barcode, 'C128', 1.5, 70) !!}</div>
                </div> --}}
            <section align="center" class="sheet padding-1mm">
                <div class="card-label">
                    <small class="good-name">{{ $dataReturnLabel->produk_bahan_baku }}</small><br>
                    @if ($dataReturnLabel->ketentuan_karung != null)
                        <small class="netto-name">{{ number_format($dataReturnLabel->ketentuan_karung, 0) }} Kg</small>
                    @else
                        <small class="netto-name">Berat Netto : {{ $dataReturnLabel->sisa_hasil_berat_sh }} Kg</small>
                    @endif
                    <hr>
                    <small class="lot-number">{{ $dataReturnLabel->label_ultraviolet }}</small>
                    <div class="code">{!! DNS1D::getBarcodeSVG($dataReturnLabel->label_ultraviolet_barcode, 'C128', 1.0, 70) !!}</div>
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
