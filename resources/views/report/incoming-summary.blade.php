<!DOCTYPE html>
<html lang="zxx" class="js">

<head>
    <base href="{{ url('/') }}">
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    {{-- CSRF Token --}}
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'TruSpices Indonesia') }}</title>
    {{-- <title>TruSpices Indonesia</title> --}}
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
        <table class="table-borderless">
            <thead class="text-left">
                <tr>
                    <th colspan="5" align="center">
                        <h3>PT. Truespices Indonesia</h3>
                    </th>
                </tr>
                <tr>
                    <td colspan="5" align="center">
                        <p>Pergudangan Meiko Abadi 7 Blok E18 - E19, Jati II, Jimbaran Wetan, Wonoayu, Sidoarjo Regency,
                            East Java
                            61261</p>
                    </td>
                </tr>
                <tr>
                    <td colspan="5"></td>
                </tr>
                <tr>
                    <th colspan="5" align="center">
                        <h4>Summary Report</h4>
                    </th>
                </tr>
                <tr>
                    <td colspan="5" align="center">Incoming Bahan Baku</td>
                </tr>
                <tr>
                    <td colspan="5"></td>
                </tr>
                <tr>
                    <th>Nama Material</th>
                    <td>: {{ $dataSummary->nama_bahan_baku }}</td>
                </tr>
                <tr>
                    <th>Supplier :</th>
                    <td>: {{ $dataSummary->nama_supplier }}</td>
                </tr>
                <tr>
                    <th>No. PO</th>
                    <td>: {{ $dataSummary->no_po }}</td>
                </tr>
                <tr>
                    <th>Tgl. Kedatangan</th>
                    <td>: {{ date('l, d M Y', strtotime($dataSummary->created_at)) }}</td>
                </tr>
                <tr>
                    <th>No. Plat Truk</th>
                    <td>: {{ $truckNumber }}</td>
                </tr>
                <tr>
                    <th>No. Container</th>
                    <td>: {{ $container }}</td>
                </tr>
                <tr>
                    <th>Berat Est.</th>
                    <td>: {{ $dataSummary->berat_estimasi }} Kg</td>
                </tr>
            </thead>
        </table>
    </div>
    <div>
        <table>
            <thead>
                <tr>
                    <th align="center">Jumlah Sak</th>
                    <th align="center">Berat Timbangan (Kg)</th>
                    <th align="center">Berat Sak (Kg)</th>
                    <th align="center">Berat Netto (Kg)</th>
                    <th align="center">Deviasi (Kg)</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td style="border: 1px solid #000000" align="center">{{ $sumSackTotal }}</td>
                    <td style="border: 1px solid #000000" align="center">{{ $sumBrutoTotal }}</td>
                    <td style="border: 1px solid #000000" align="center">{{ $pluckDataSack }}</td>
                    <td style="border: 1px solid #000000" align="center">{{ $sumNettoTotal }}</td>
                    <td style="border: 1px solid #000000" align="center">{{ $deviationTotal }}</td>
                </tr>
            </tbody>
        </table>
    </div>
    <div>
        <table>
            <thead>
                <tr>
                    <td align="center">Dibuat oleh,</td>
                    <td align="center">Diketahui oleh,</td>
                    <td align="center">Diperiksa oleh,</td>
                    <td align="center">Diketahui oleh,</td>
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
                    <td align="center">(Purchasing/Adm. Stock)</td>
                    <td align="center">(Finance)</td>
                    <td align="center">(General Manager)</td>
                </tr>
            </tbody>
        </table>
    </div>

</body>

</html>
