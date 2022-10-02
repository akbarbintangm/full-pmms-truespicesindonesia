<!DOCTYPE html>
<html lang="zxx" class="js">

<head>
    <base href="{{ url('/') }}">
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    {{-- CSRF Token --}}
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'TruSpices Indonesia') }}</title>
    <title>TruSpices Indonesia</title>
    <link rel="shortcut icon" href="{{ asset('lib/images/logo-full.png') }}">
    {{-- Fonts --}}
    <link rel="dns-prefetch" href="//fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css?family=Nunito" rel="stylesheet">
    {{-- StyleSheets --}}
    <link rel="stylesheet" href="{{ asset('lib/css/dashlite-dashboard/dashlite.css?ver=2.9.1') }}">
    <link id="skin-default" rel="stylesheet" href="{{ asset('lib/css/dashlite-dashboard/theme.css?ver=2.9.1') }}">
    <link rel="stylesheet" href="{{ asset('lib/css/main.css') }}">
    <link rel="stylesheet" href="{{ asset('lib/css/paper.css') }}">
    <style>
        @page {
            size: A4 landscape
        }
    </style>
</head>

<body class="A4 landscape">
    {{-- Desain PDF --}}
    {{-- <section class="sheet padding-10mm">
        <div class="mx-auto" align="center">
            <img src="{{ asset('lib/images/logo-full.png') }}" width="100" class="mb-2" alt="">
            <h4>PT. Truespice Indonesia</h4>
            <small>Pergudangan Meiko Abadi 7 Blok E18 - E19, Jati II, Jimbaran Wetan, Wonoayu, Sidoarjo Regency, East
                Java
                61261</small>
        </div>
        <div class="mx-auto my-3" align="center">
            <p class="font-weight-bold">LAPORAN HARIAN PRODUKSI</p>
        </div>
        <div class="my-5">
            <div class="row">
                <div class="col-5 px-1">
                    <table class="table-borderless">
                        <tr>
                            <th>Nama Bahan Baku</th>
                            <td class="pl-2">: Kayu Manis</td>
                        </tr>
                        <tr>
                            <th>Nama Supplier / No. PO</th>
                            <td class="pl-2">: KDK - Kadek / 001</td>
                        </tr>
                        <tr>
                            <th>Tgl. Produksi / Shift</th>
                            <td class="pl-2">: {{ date('l, d M Y') }} / 1</td>
                        </tr>
                        <tr>
                            <th>Supervisor / Line</th>
                            <td class="pl-2">: Bernard Otto / A</td>
                        </tr>
                        <tr>
                            <th>Proses Produksi</th>
                            <td class="pl-2">: Sotir</td>
                        </tr>
                        <tr>
                            <th>Jam Masuk - Selesai</th>
                            <td class="pl-2">: {{ date('H.i - H.i') }} WIB</td>
                        </tr>
                    </table>
                </div>
                <div class="col-7 px-1">
                    <div class="row">
                        <div class="col-sm">
                            <div class="px-2">
                                <table class="table-bordered">
                                    <tr class="text-center">
                                        <th>Anggota Line</th>
                                        <th>Absensi</th>
                                        <th class="px-5 w-175px">Catatan</th>
                                    </tr>
                                    <tr>
                                        <td><b>Akbar Bintang Mahendra (Leader)</b></td>
                                        <td>Tidak Masuk ..... <sub>Orang</sub></td>
                                        <td rowspan="8" class="px-5 w-175px"><br></td>
                                    </tr>
                                    <tr>
                                        <td>Anggota 1 (Anggota)</td>
                                        <td>Datang Telat ..... <sub>Orang</sub></td>
                                    </tr>
                                    <tr>
                                        <td>Anggota 2 (Anggota)</td>
                                        <td>Pulang Awal ..... <sub>Orang</sub></td>
                                    </tr>
                                    <tr>
                                        <td>Anggota 3 (Anggota)</td>
                                        <td>1.</td>
                                    </tr>
                                    <tr>
                                        <td>Anggota 4 (Anggota)</td>
                                        <td>2.</td>
                                    </tr>
                                    <tr>
                                        <td>Anggota 5 (Anggota)</td>
                                        <td>3.</td>
                                    </tr>
                                    <tr>
                                        <td>Anggota 6 (Anggota)</td>
                                        <td>4.</td>
                                    </tr>
                                    <tr>
                                        <td>Anggota 7 (Anggota)</td>
                                        <td>5.</td>
                                    </tr>
                                </table>

                            </div>

                        </div>

                    </div>

                </div>
            </div>
        </div>
        <div class="my-5">
            <table class="table-bordered w-100 text-center">
                <thead>
                    <tr>
                        <th rowspan="2">No. Sak</th>
                        <th rowspan="2">Label</th>
                        <th rowspan="2">Berat (Kg)</th>
                        <th rowspan="2">Berat Sak(Kg)</th>
                        <th colspan="2">Finish Goods</th>
                        <th colspan="2">Reject</th>
                        <th rowspan="2">Susut</th>
                    </tr>
                    <tr>
                        <th>Nama</th>
                        <th>Berat (Kg)</th>
                        <th>Nama</th>
                        <th>Berat (Kg)</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td rowspan="5">1</td>
                        <td rowspan="5">X.OLV.RZA.1/1</td>
                        <td rowspan="5">80</td>
                        <td rowspan="5">1</td>
                        <td>Cloves SS</td>
                        <td>20</td>
                        <td>Cloves AB</td>
                        <td>1</td>
                        <td rowspan="5">-20</td>
                    </tr>
                    <tr>
                        <td>Cloves SS</td>
                        <td>20</td>
                        <td>Cloves AB</td>
                        <td>1</td>
                    </tr>
                    <tr>
                        <td>Cloves SS</td>
                        <td>20</td>
                        <td>Cloves AB</td>
                        <td>1</td>
                    </tr>
                    <tr>
                        <td>Cloves SS</td>
                        <td>20</td>
                        <td>Cloves AB</td>
                        <td>1</td>
                    </tr>
                    <tr>
                        <td>Cloves SS</td>
                        <td>20</td>
                        <td>Cloves AB</td>
                        <td>1</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </section> --}}

    {{-- Desain Excel --}}
    <div class="table-responsive my-5 px-5">
        <table class="table">
            <thead class="table-dark text-center">
                <tr>
                    <th colspan="8" align="center">
                        <h3>LAPORAN HARIAN PRODUKSI</h3>
                    </th>
                </tr>
                <tr>
                    <td colspan="8"></td>
                </tr>
                <tr>
                    <th align="left">Nama Bahan Baku</th>
                    <td align="left">: {{ $getLabels->nama_bahan_baku }}</td>
                    <td></td>
                    <th align="left">Anggota Line</th>
                    <th align="left" colspan="2">Absensi</th>
                    <th align="left" colspan="2">Catatan</th>
                </tr>
                <tr>
                    <th align="left">Nama Supplier / No. PO</th>
                    <td align="left">: {{ $getLabels->kode_supplier }} - {{ $getLabels->nama_supplier }} / {{ $getLabels->no_po }}</td>
                    <td></td>
                    <td align="left">1. {{ $dataShareLine->leader }} (Leader)</td>
                    <td align="left" colspan="2">Tidak Masuk</td>
                </tr>
                <tr>
                    <th align="left">Tgl. Produksi / Shift</th>
                    <td align="left">: {{ date('l, d F Y', strtotime($dataShareLine->created_at)) }} / {{ $dataShareLine->shift }}</td>
                    <td></td>
                    <td align="left" rowspan="7" style="vertical-align:text-top; width: 100%">
                        @foreach ($usersForLine as $key => $usersForLine)
                            {{ $key + 2 }}. {{ $usersForLine->name }} (Anggota) <br>
                        @endforeach
                    </td>
                    <td align="left" colspan="2">Datang Telat</td>
                </tr>
                <tr>
                    <th align="left">Supervisor / Line</th>
                    <td align="left">: {{ $dataShareLine->supervisor }} / {{ $dataShareLine->line }}</td>
                    <td></td>
                    <td align="left" colspan="2">Pulang Awal</td>
                </tr>
                <tr>
                    <th align="left">Proses Produksi</th>
                    <td align="left">: Sortir</td>
                    <td></td>
                    <td align="left" colspan="2">Nama :</td>
                </tr>
                <tr>
                    <th align="left">Jam Masuk - Selesai</th>
                    <td align="left">: {{ date('H:i', strtotime($dataShareLine->created_at)) }} - {{ date('H:i', strtotime($pluckLastSorting)) }} WIB</td>
                    <td></td>
                    <td align="left" colspan="2">1.</td>
                </tr>
                <tr>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td align="left" colspan="2">2.</td>
                </tr>
                <tr>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td align="left"colspan="2">3.</td>
                </tr>
                <tr>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td align="left" colspan="2">4.</td>
                </tr>
                <tr>
                    <td colspan="8"></td>
                </tr>
                <tr>
                    <th align="center" rowspan="2">No Sak.</th>
                    <th align="center" rowspan="2">Label</th>
                    <th align="center" rowspan="2">Berat (Kg)</th>
                    <th align="center" rowspan="2">Berat Sak (Kg)</th>
                    <th align="center" colspan="2">Finish Goods</th>
                    <th align="center" colspan="2">Reject</th>
                    <th align="center" rowspan="2">Susut</th>
                </tr>
                <tr>
                    <th align="center">Nama</th>
                    <th align="center">Berat (Kg)</th>
                    <th align="center">Nama</th>
                    <th align="center">Berat (Kg)</th>
                </tr>
            </thead>
            <tbody class="text-center">
                @foreach (json_decode($dataSortingArray) as $key => $dataSortingArray)
                    <tr>
                        <td  style="border: 1px solid #000000" align="center">{{ $dataSortingArray->number }}</td>
                        <td  style="border: 1px solid #000000" align="center">{{ $dataSortingArray->label }}</td>
                        <td  style="border: 1px solid #000000" align="center">{{ $dataSortingArray->cracking_weight }}</td>
                        <td  style="border: 1px solid #000000" align="center">{{ $dataSortingArray->sack_weight }}</td>
                        {{-- @if ($dataSortingArray->reprocess_finish == 0)
                            <td  style="border: 1px solid #000000" align="center">{{ $dataSortingArray->product_finish }}</td>
                        @elseif ($dataSortingArray->reprocess_finish >= 1)
                            <td  style="border: 1px solid #000000" align="center">{{ $dataSortingArray->product_finish }} (R{{ $dataSortingArray->reprocess_finish }})</td>
                        @endif --}}
                        <td  style="border: 1px solid #000000" align="center">{{ $dataSortingArray->product_finish }}</td>
                        <td  style="border: 1px solid #000000" align="center">{{ $dataSortingArray->netto_finish }}</td>
                        {{-- @if ($dataSortingArray->reprocess_reject == 0)
                            <td  style="border: 1px solid #000000" align="center">{{ $dataSortingArray->product_reject }}</td>
                        @elseif ($dataSortingArray->reprocess_reject >= 1)
                            <td  style="border: 1px solid #000000" align="center">{{ $dataSortingArray->product_reject }} (R{{ $dataSortingArray->reprocess_reject }})</td>
                        @endif --}}
                        <td  style="border: 1px solid #000000" align="center">{{ $dataSortingArray->product_reject }}</td>
                        <td  style="border: 1px solid #000000" align="center">{{ $dataSortingArray->netto_reject }}</td>
                        <td  style="border: 1px solid #000000" align="center">{{ $dataSortingArray->shrink }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</body>

</html>
