<!DOCTYPE html>
<html class="js" lang="zxx">

<head>
    <base href="{{ url('/') }}">
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1, shrink-to-fit=no" name="viewport">
    {{-- CSRF Token --}}
    <meta content="{{ csrf_token() }}" name="csrf-token">
    <title>{{ config('app.name', 'TruSpices Indonesia') }}</title>
    {{-- <title>TruSpices Indonesia</title> --}}
    {{-- <link rel="shortcut icon" href="{{ asset('lib/images/logo-full.png') }}"> --}}
    {{-- Fonts --}}
    <link href="//fonts.gstatic.com" rel="dns-prefetch">
    <link href="https://fonts.googleapis.com/css?family=Nunito" rel="stylesheet">
    {{-- StyleSheets --}}
    {{-- <link rel="stylesheet" href="{{ asset('lib/css/dashlite-dashboard/dashlite.css?ver=2.9.1') }}">
    <link id="skin-default" rel="stylesheet" href="{{ asset('lib/css/dashlite-dashboard/theme.css?ver=2.9.1') }}">
    <link rel="stylesheet" href="{{ asset('lib/css/main.css') }}"> --}}
</head>

<body class="bg-white p-1">
    <div class="table-responsive my-5 px-5">
        <table class="table-borderless">
            <thead class="text-left">
                <tr>
                    <th align="center" colspan="5">
                        <h3>PT. Truespices Indonesia</h3>
                    </th>
                </tr>
                <tr>
                    <td align="center" colspan="5">
                        <p>Pergudangan Meiko Abadi 7 Blok E18 - E19, Jati II, Jimbaran Wetan, Wonoayu, Sidoarjo Regency,
                            East Java
                            61261</p>
                    </td>
                </tr>
                <tr>
                    <td colspan="5"></td>
                </tr>
                <tr>
                    <th align="center" colspan="5">
                        <h4>LAPORAN RAPID TEST (REPROSES)</h4>
                    </th>
                </tr>
                <tr>
                    <td colspan="5"></td>
                </tr>
                <tr>
                    <th align="left">Pallet Number</th>
                    <td align="left">: {{ $dataRapidTest->pallet_code }}</td>
                </tr>
                <tr>
                    <th align="left">Goods On Pallet Dated</th>
                    <td align="left">: {{ date('l, d M Y', strtotime($dataRapidTest->date_rapid)) }}</td>
                </tr>
                <tr>
                    <th align="left">Goods Name</th>
                    <td align="left">: {{ $dataLabel->nama_bahan_baku }}</td>
                </tr>
                <tr>
                    <td colspan="5"></td>
                </tr>
            </thead>
        </table>
    </div>
    <div>
        <table>
            <thead>
                <tr>
                    <th align="center">No</th>
                    <th align="center">Bag Number</th>
                    <th align="center">Weight (Kg)</th>
                    <th align="center">Berat Diserahkan Produksi (Kg)</th>
                    <th align="center">Berat Reproses UV (Kg)</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($dataDetailRapidTest as $key => $dataDetailRapidTest)
                    <tr>
                        <td align="center" style="border: 1px solid #000000">{{ $key + 1 }}</td>
                        <td align="center" style="border: 1px solid #000000">{{ $dataDetailRapidTest->label_sample }}</td>
                        <td align="center" style="border: 1px solid #000000">{{ $dataDetailRapidTest->hasil_sampel }}</td>
                        <td align="center" style="border: 1px solid #000000">{{ $dataDetailRapidTest->sack_weight_to_production }}</td>
                        <td align="center" style="border: 1px solid #000000">{{ $dataDetailRapidTest->sack_weight_after_reprocess }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div>
        <table>
            <thead>
                <tr>
                    <td align="center" style="font-weight: bold">DIBUAT OLEH,</td>
                    <td align="center" style="font-weight: bold">DIKETAHUI OLEH,</td>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><br></td>
                </tr>
                <tr>
                    <td><br></td>
                </tr>
                <tr>
                    <td><br></td>
                </tr>
                <tr>
                    <td align="center">(Staff Warehouse)</td>
                    <td align="center">(PRODUKSI)</td>
                </tr>
            </tbody>
        </table>
    </div>
</body>

</html>
