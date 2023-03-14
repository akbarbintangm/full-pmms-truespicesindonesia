<!DOCTYPE html>
<html lang="zxx" class="js">

<head>
    <base href="{{ url('/') }}">
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    {{-- CSRF Token --}}
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>TruSpices Indonesia</title>
    {{-- Fonts --}}
    <link rel="dns-prefetch" href="//fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css?family=Nunito" rel="stylesheet">
</head>

<body class="bg-white p-1">
    <div class="table-responsive my-5 px-5">
        <table class="table">
            <thead class="table-dark text-center">
                <tr>
                    <th colspan="7" align="center">
                        <h3 style="padding: 10px;">PT. Truespices Indonesia</h3>
                    </th>
                </tr>
                <tr>
                    <td colspan="7" align="center">
                        <p>Pergudangan Meiko Abadi 7 Blok E18 - E19, Jati II, Jimbaran Wetan, Wonoayu, Sidoarjo Regency,
                            East Java
                            61261</p>
                    </td>
                </tr>
                <tr>
                    <td colspan="7"></td>
                </tr>
                <tr>
                    <th colspan="7" align="center">
                        <h4>Rekap Incoming Bahan Baku</h4>
                    </th>
                </tr>
                {{-- <tr>
                    <th colspan="7" align="center">Berat Sak : {{ $pluckDataSack }} Kg</th>
                </tr> --}}
                <tr>
                    <td colspan="7"></td>
                </tr>
                <tr>
                    <th style="border: 1px solid #000000; font-weight: bold; background-color: #f9ca24;" align="center">No.</th>
                    <th style="border: 1px solid #000000; font-weight: bold; background-color: #f9ca24;" align="center">Tgl. Kedatangan</th>
                    <th style="border: 1px solid #000000; font-weight: bold; background-color: #f9ca24;" align="center">Name Product</th>
                    <th style="border: 1px solid #000000; font-weight: bold; background-color: #f9ca24;" align="center">Label (X)</th>
                    <th style="border: 1px solid #000000; font-weight: bold; background-color: #f9ca24;" align="center">Bruto (Kg)</th>
                    <th style="border: 1px solid #000000; font-weight: bold; background-color: #f9ca24;" align="center">Sak (Kg)</th>
                    <th style="border: 1px solid #000000; font-weight: bold; background-color: #f9ca24;" align="center">Netto (Kg)</th>
                </tr>
            </thead>
            <tbody class="text-center">
                @php
                $no = 1;
                @endphp
                @foreach ($dataGlobal as $dataGlobal)
                    <tr>
                        <td style="border: 1px solid #000000" align="center">{{ $no++ }}</td>
                        <td style="border: 1px solid #000000" align="center">{{ date('l, d M Y', strtotime($dataGlobal->created_at)) }}</td>
                        <td style="border: 1px solid #000000" align="center">{{ $dataGlobal->nama_bahan_baku }}</td>
                        <td style="border: 1px solid #000000" align="center">{{ $dataGlobal->label_detail }}</td>
                        <td style="border: 1px solid #000000" align="center">{{ $dataGlobal->berat_bruto }}</td>
                        <td style="border: 1px solid #000000" align="center">{{ $dataGlobal->berat_sak }}</td>
                        <td style="border: 1px solid #000000" align="center">{{ $dataGlobal->berat_netto }}</td>
                    </tr>
                @endforeach
                <tr>
                    <th style="border: 1px solid #000000; font-weight: bold; background-color: #f9ca24;" align="left" colspan="4">GRAND TOTAL</th>
                    <th style="border: 1px solid #000000; font-weight: bold; background-color: #f9ca24;" align="center">{{ $sumBrutoTotal }}</th>
                    <th style="border: 1px solid #000000; font-weight: bold; background-color: #f9ca24;" align="center">{{ $sumSackTotal }}</th>
                    <th style="border: 1px solid #000000; font-weight: bold; background-color: #f9ca24;" align="center">{{ $sumNettoTotal }}</th>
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
                    <td align="center" style="border: 1px solid #000000">(Staff Warehouse)</td>
                    <td align="center" style="border: 1px solid #000000">(Purchasing/Adm. Stock)</td>
                    <td align="center" style="border: 1px solid #000000">(Finance)</td>
                    <td align="center" style="border: 1px solid #000000">(General Manager)</td>
                </tr>
            </tbody>
        </table>
    </div>
</body>

</html>
