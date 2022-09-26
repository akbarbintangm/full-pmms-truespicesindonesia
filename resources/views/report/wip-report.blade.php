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
                        <h4>LAPORAN PALLET</h4>
                    </th>
                </tr>
                <tr>
                    <td colspan="5"></td>
                </tr>
                <tr>
                    <th align="left">Pallet Number</th>
                    <td align="left">: {{ $dataWIP->pallet_code }}</td>
                </tr>
                <tr>
                    <th align="left">Rack Number</th>
                    <td align="left">: </td>
                </tr>
                <tr>
                    <th align="left">Goods On Pallet Dated</th>
                    <td align="left">: {{ date('d/m/Y', strtotime($goodsOnPalletDated)) }}</td>
                </tr>
                <tr>
                    <th align="left">Goods Name</th>
                    <td align="left">: {{ $dataWIP->produk_bahan_baku }}</td>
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
                    <th align="center">Production Date</th>
                    <th align="center">Reference</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($dataDetailWIP as $dataDetailWIP)
                    <tr>
                        <td align="center">{{ $dataDetailWIP->no_bagian }}</td>
                        <td align="center">{{ $dataDetailWIP->label_ultraviolet }}/{{ $dataDetailWIP->no_bagian }}</td>
                        <td align="center">{{ $dataDetailWIP->ketentuan_karung }}</td>
                        <td align="center">{{ date('d/m/Y', strtotime($dataDetailWIP->created_at)) }}</td>
                        <td align="center"></td>
                    </tr>
                @endforeach

            </tbody>
        </table>
    </div>
    <div>
        <table>
            <thead>
                <tr>
                    <td align="center">Dibuat oleh,</td>
                    <td align="center">PIC Checking Pallet (2 ORANG),</td>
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
                    <td align="center">(Warehouse)</td>
                    <td align="center">(Finance)</td>
                    <td align="center">(Direktur)</td>
                </tr>
            </tbody>
        </table>
    </div>
</body>

</html>
