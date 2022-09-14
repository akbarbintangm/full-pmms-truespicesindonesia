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
    <div class="text-center">
        {{-- <img src="{{ asset('lib/images/logo-full.png') }}" width="70" class="img-fluid text-center" alt=""> --}}
        <h3 class="mt-3">PT. Truespices Indonesia</h3>
        <p>Pergudangan Meiko Abadi 7 Blok E18 - E19, Jati II, Jimbaran Wetan, Wonoayu, <br> Sidoarjo Regency, East Java
            61261</p>
    </div>
    <hr class="mx-5">
    <div class="text-center">
        <h4>Summary Report <br>
            <span class="h6 text-gray">Incoming Bahan Baku</span>
        </h4>
    </div>
    <div class="table-responsive my-5 px-5">
        <table class="table-borderless">
            <thead class="text-left">
                <tr>
                    <th scope="col" class="px-4">Nama Material</th>
                    <td>: {{ $dataLabel->nama_bahan_baku }}</td>
                </tr>
                <tr>
                    <th scope="col" class="px-4">Supplier :</th>
                    <td>: {{ $dataLabel->nama_supplier }}</td>
                </tr>
                <tr>
                    <th scope="col" class="px-4">No. PO</th>
                    <td>: {{ $dataLabel->no_po }}</td>
                </tr>
                <tr>
                    <th scope="col" class="px-4">Tgl. Kedatangan</th>
                    <td>: {{ date('l, d M Y', strtotime($dataLabel->created_at)) }}</td>
                </tr>
                <tr>
                    <th scope="col" class="px-4">No. Plat Truk</th>
                    <td>: {{ $truckNumber }}</td>
                </tr>
                <tr>
                    <th scope="col" class="px-4">No. Container</th>
                    <td>: {{ $container }}</td>
                </tr>
                <tr>
                    <th scope="col" class="px-4">Berat Est.</th>
                    <td>: {{ $dataLabel->berat_estimasi }} Kg</td>
                </tr>
            </thead>
        </table>
    </div>

    <div class="table-responsive my-5 px-5">
        <table class="table">
            <thead class="table-dark text-center">
                <tr>
                    <th scope="col">Jumlah Sak</th>
                    <th scope="col">Berat Bruto (Kg)</th>
                    <th scope="col">Berat Sak (Kg)</th>
                    <th scope="col">Berat Netto (Kg)</th>
                    <th scope="col">Deviasi (Kg)</th>
                </tr>
            </thead>
            <tbody class="text-center">
                <tr>
                    <td>{{ $sumSackTotal }}</td>
                    <td>{{ $sumBrutoTotal }}</td>
                    <td>{{ $pluckDataSack }}</td>
                    <td>{{ $sumNettoTotal }}</td>
                    <td>{{ $deviationTotal }}</td>
                </tr>

            </tbody>
        </table>
    </div>

    <div class="table-responsive my-5 px-5">
        <table class="table-borderless w-100">
            <thead class=" text-center">
                <tr>
                    <td scope="col">Dibuat oleh,</td>
                    <td scope="col">Diketahui oleh,</td>
                    <td scope="col">Diperiksa oleh,</td>
                    <td scope="col">Diketahui oleh,</td>
                </tr>
            </thead>
            <tbody class="text-center">
                <tr>
                    <td class="font-weight-bold"><br></td>
                </tr>
                <tr>
                    <td class="font-weight-bold"><br></td>
                </tr>
                <tr>
                    <td class="font-weight-bold"><br></td>
                </tr>
                <tr>
                    <td class="font-weight-bold">(Staff Warehouse)</td>
                    <td class="font-weight-bold">(Purchasing/Adm. Stock)</td>
                    <td class="font-weight-bold">(Finance)</td>
                    <td class="font-weight-bold">(Direktur)</td>
                </tr>

            </tbody>
        </table>
    </div>

</body>

</html>
