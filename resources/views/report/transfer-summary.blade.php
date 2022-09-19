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
                    <th colspan="5" align="center" >
                        <h3>PT. Truespices Indonesia</h3>
                    </th>
                </tr>
                <tr>
                    <td colspan="5" align="center" >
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
                    <td colspan="5" align="center">Transfer Produksi</td>
                </tr>
                <tr>
                    <td colspan="5" align="center">Date of print : {{ date('l, d M Y - H:i:s') }} WIB</td>
                </tr>
                <tr>
                    <td colspan="5"></td>
                </tr>
                
                <tr>
                    <th>Tgl. Permintaan</th>
                    <td>: {{ date('l, d M Y', strtotime($dataTransfer->created_at)) }}</td>
                </tr>
                
            </thead>
        </table>
    </div>
    <div>
        <table>
            <thead>
                <tr>
                    <th align="center">Nama Bahan Baku</th>
                    <th align="center">Label</th>
                    <th align="center">Jumlah Sak</th>
                    <th align="center">Berat Netto Bahan Baku(Kg)</th>
                    <th align="center">Berat Bersih(Kg)</th>
                    <th align="center">Susut (Kg)</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td align="center">{{ $pluckDataProductName }}</td>
                    <td align="center">{{ $pluckDataLabel }}</td>
                    <td align="center">{{ $sumSackTotal }}</td>
                    <td align="center">{{ $sumNettoTotal }}</td>
                    <td align="center">{{ $sumBersihTotal }}</td>
                    <td align="center">{{ $sumSusutTotal }}</td>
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
                    <td align="center">(Direktur)</td>
                </tr>

            </tbody>
        </table>
    </div>

</body>

</html>
