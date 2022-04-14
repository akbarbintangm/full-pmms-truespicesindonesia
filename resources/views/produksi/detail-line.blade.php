@extends('layouts.app')

@section('title-page')
    Detail Produksi
@endsection

@section('body')
    ui-rounder npc-default has-sidebar
@endsection

@section('dashboard-menu-item')
@endsection
@section('dashboard-menu-content')
@endsection
@section('dashboard-menu')
@endsection
@section('dashboard-primary-menu-item')
@endsection

@section('label-menu-item')
@endsection
@section('label-menu-content')
@endsection
@section('label-menu')
@endsection
@section('label-baku-menu-item')
@endsection
@section('label-jadi-menu-item')
@endsection
@section('label-reject-menu-item')
@endsection

@section('bahan-baku-menu-item')
@endsection
@section('bahan-baku-menu-content')
@endsection
@section('bahan-baku-menu')
@endsection
@section('bahan-baku-data-menu-item')
@endsection
@section('bahan-baku-report-menu-item')
@endsection
@section('bahan-baku-summary-menu-item')
@endsection
@section('bahan-baku-rekap-menu-item')
@endsection

@section('produksi-menu-item')
    active current-page
@endsection
@section('produksi-menu-content')
    menu-active
@endsection
@section('produksi-menu')
    active
@endsection
@section('produksi-transfer-menu-item')
@endsection
@section('produksi-harian-menu-item')
    has-sub active current-page
@endsection
@section('produksi-harian-data-menu-item')
    active current-page
@endsection
@section('produksi-harian-buruh-menu-item')
@endsection
@section('produksi-wip-menu-item')
@endsection

@section('users-menu-item')
@endsection
@section('user-menu-content')
@endsection
@section('user-menu')
@endsection
@section('user-karyawan-menu-item')
@endsection
@section('user-supplier-menu-item')
@endsection

@section('menu-akses-menu-item')
@endsection
@section('menu-akses-content')
@endsection
@section('menu-akses')
@endsection
@section('menu-akses-primary-menu-item')
@endsection

@section('meta-link')
@endsection

@section('content')
    {{-- sidebar @s --}}
    @include('layouts.sidebar')
    {{-- sidebar @e --}}
    {{-- main @s --}}
    <div class="nk-main">
        {{-- wrap @s --}}
        <div class="nk-wrap">
            {{-- main header @s --}}
            @include('layouts.header')
            {{-- main header @e --}}
            {{-- content @s --}}
            <div class="nk-content ">
                <div class="container-fluid">
                    <div class="nk-content-inner">
                        <div class="nk-content-body">
                            <div class="nk-block-head nk-block-head-sm">
                                <div class="nk-block-between">
                                    <div class="nk-block-head-content">
                                        <h3 class="nk-block-title page-title">
                                            <a href="{{ route('report-detail-produksi') }}"><em
                                                    class="icon ni ni-chevron-left-c mr-3"></em></a>
                                            Detail Line
                                        </h3>
                                    </div>{{-- .nk-block-head-content --}}
                                    <div class="nk-block-head-content">
                                        <div class="toggle-wrap nk-block-tools-toggle">
                                            <a href="#" class="btn btn-icon btn-trigger toggle-expand mr-n1"
                                                data-target="pageMenu"><em class="icon ni ni-more-v"></em></a>
                                            <div class="toggle-expand-content" data-content="pageMenu">
                                                <ul class="nk-block-tools g-3">
                                                    <li>
                                                        <div class="drodown">
                                                            <a href="#"
                                                                class="dropdown-toggle btn btn-white btn-dim btn-outline-light"
                                                                data-toggle="dropdown"><em
                                                                    class="d-none d-sm-inline icon ni ni-calender-date"></em><span><span
                                                                        class="d-none d-md-inline">{{ date('l, d F Y') }}</span></a>
                                                        </div>
                                                    </li>
                                                    <li>
                                                        <div class="dropdown">
                                                            <button type="button" data-toggle="modal"
                                                                data-target="#modal-pack"
                                                                class="dropdown-toggle btn btn-white btn-dim btn-outline-secondary"><em
                                                                    class="icon ni ni-printer-fill"></em><span>Proses
                                                                    Kemas</span>
                                                            </button>
                                                        </div>
                                                    </li>
                                                    <li>
                                                        <div class="dropdown">
                                                            <button type="button" data-toggle="modal"
                                                                data-target="#print-label-bahan"
                                                                class="dropdown-toggle btn btn-white btn-dim btn-outline-primary"><em
                                                                    class="icon ni ni-printer-fill"></em><span>Cetak
                                                                    Label</span>
                                                            </button>
                                                        </div>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>{{-- .nk-block-head-content --}}
                                </div>{{-- .nk-block-between --}}
                            </div>{{-- .nk-block-head --}}
                            <div class="nk-block">
                                <div class="row g-gs">
                                    <div class="col-xxl-12 col-sm-12">
                                        <div class="nk-block">
                                            <div class="invoice">
                                                <div class="invoice-action">
                                                    <a class="btn btn-icon btn-lg btn-white btn-dim btn-outline-primary"
                                                        href="{{ asset('html/invoice-print.html') }}" target="_blank"><em
                                                            class="icon ni ni-printer-fill"></em></a>
                                                </div><!-- .invoice-actions -->
                                                <div class="invoice-wrap">
                                                    <div class="invoice-brand text-center">
                                                        <img src="{{ asset('lib/images/logo2x.png') }}"
                                                            srcset="{{ asset('lib/images/logodark2x.png') }}" alt="">
                                                        <h6 class="title mt-3">LAPORAN HARIAN PRODUKSI</h6>
                                                    </div>
                                                    <div class="invoice-head ">
                                                        <div class="table-responsive">

                                                            <table class="table table-bordered text-left">
                                                                <tbody>
                                                                    <tr class="text-left">
                                                                        <th>No. PO :</th>
                                                                        <td>0001</td>
                                                                        <th colspan="10"></th>
                                                                        <th>No. PO :</th>
                                                                        <td>0001</td>
                                                                        <th colspan="10"></th>
                                                                        <th>No. PO :</th>
                                                                        <td>0001</td>
                                                                        <th colspan="10"></th>
                                                                        {{-- <td colspan="6">1. Enrico (Team Lead)</td> --}}

                                                                    </tr>
                                                                    <tr>
                                                                        <th colspan="6">No. PO :</th>
                                                                        <td colspan="6">0001</td>
                                                                        <th colspan="6">Tgl. Produksi</th>
                                                                        <td colspan="6">24/04/2022</td>
                                                                        <th colspan="6">Anggota</th>
                                                                        {{-- <td colspan="6">1. Enrico (Team Lead)</td> --}}

                                                                    </tr>

                                                                </tbody>

                                                            </table>
                                                        </div>

                                                    </div><!-- .invoice-head -->
                                                    <div class="invoice-bills">
                                                        <div class="table-responsive text-dark">
                                                            <table
                                                                class="table table-bordered border-top text-center text-dark">
                                                                <thead class="text-center">
                                                                    <tr>
                                                                        <th colspan="3">INPUT BAHAN BAKU</th>
                                                                        <th colspan="9">PROSES SORTIR</th>
                                                                        <th colspan="10" class="text-center">PROSES
                                                                            CUTTING</th>
                                                                        <th colspan="9" class="text-center">PROSES UV
                                                                        </th>
                                                                        <th colspan="5" class="text-center">PROSES KEMAS
                                                                        </th>
                                                                    </tr>
                                                                    <tr>
                                                                        <th rowspan="2">No. Urut Sak</th>
                                                                        <th rowspan="2">Berat (Kg)</th>
                                                                        <th rowspan="2">Jam Masuk</th>
                                                                        <th colspan="3">Hasil Proses</th>
                                                                        <th colspan="3">Reject</th>
                                                                        <th colspan="2">Susut</th>
                                                                        <th rowspan="2">Jam Selesai</th>
                                                                        <th colspan="4">Hasil Proses</th>
                                                                        <th colspan="3">Reject</th>
                                                                        <th colspan="2">Susut</th>
                                                                        <th rowspan="2" class="text-center">Jam Selesai
                                                                        </th>
                                                                        <th colspan="3">Hasil Proses</th>
                                                                        <th colspan="3">Reject</th>
                                                                        <th colspan="2">Susut</th>
                                                                        <th rowspan="2">Jam Selesai</th>
                                                                        <th rowspan="2" class="text-center nowrap">No. Bag
                                                                        </th>
                                                                        <th colspan="2" class="text-center">Finished
                                                                            Goods</th>
                                                                        <th rowspan="2" class="text-center">Jam Selesai
                                                                        </th>
                                                                        <th rowspan="2" class="text-center">Keterangan
                                                                        </th>

                                                                    </tr>
                                                                    <tr>
                                                                        <th>Item</th>
                                                                        <th>Berat (Kg)</th>
                                                                        <th>(%)</th>
                                                                        <th>Item</th>
                                                                        <th>Berat (Kg)</th>
                                                                        <th>(%)</th>
                                                                        <th>Berat (Kg)</th>
                                                                        <th>(%)</th>
                                                                        <th>Bahan Baku</th>
                                                                        <th>Item</th>
                                                                        <th>Berat (Kg)</th>
                                                                        <th>(%)</th>
                                                                        <th>Item</th>
                                                                        <th>Berat (Kg)</th>
                                                                        <th>(%)</th>
                                                                        <th>Berat (Kg)</th>
                                                                        <th>(%)</th>
                                                                        <th>Item</th>
                                                                        <th>Berat (Kg)</th>
                                                                        <th>(%)</th>
                                                                        <th>Item</th>
                                                                        <th>Berat (Kg)</th>
                                                                        <th>(%)</th>
                                                                        <th>Berat (Kg)</th>
                                                                        <th>(%)</th>
                                                                        <th>Berat (Kg)</th>
                                                                        <th>(%)</th>
                                                                    </tr>
                                                                </thead>
                                                                <tbody>
                                                                    <tr>
                                                                        <td></td>
                                                                        <td></td>
                                                                        <td></td>
                                                                        <td></td>
                                                                        <td></td>
                                                                        <td></td>
                                                                        <td></td>
                                                                        <td></td>
                                                                        <td></td>
                                                                        <td></td>
                                                                        <td></td>
                                                                        <td></td>
                                                                        <td></td>
                                                                        <td></td>
                                                                        <td></td>
                                                                        <td></td>
                                                                        <td></td>
                                                                        <td></td>
                                                                        <td></td>
                                                                        <td></td>
                                                                        <td></td>
                                                                        <td></td>
                                                                        <td></td>
                                                                        <td></td>
                                                                        <td></td>
                                                                        <td></td>
                                                                        <td></td>
                                                                        <td></td>
                                                                        <td></td>
                                                                        <td></td>
                                                                        <td></td>
                                                                        <td></td>
                                                                        <td></td>
                                                                        <td></td>
                                                                        <td></td>
                                                                        <td></td>
                                                                    </tr>
                                                                    <tr>
                                                                        <th colspan="2">TOTAL</th>
                                                                        <th></th>
                                                                        <th></th>
                                                                        <th></th>
                                                                        <th></th>
                                                                        <th></th>
                                                                        <th></th>
                                                                        <th></th>
                                                                        <th></th>
                                                                        <th></th>
                                                                        <th></th>
                                                                        <th></th>
                                                                        <th></th>
                                                                        <th></th>
                                                                        <th></th>
                                                                        <th></th>
                                                                        <th></th>
                                                                        <th></th>
                                                                        <th></th>
                                                                        <th></th>
                                                                        <th></th>
                                                                        <th></th>
                                                                        <th></th>
                                                                        <th></th>
                                                                        <th></th>
                                                                        <th></th>
                                                                        <th></th>
                                                                        <th></th>
                                                                        <th></th>
                                                                        <th></th>
                                                                        <th></th>
                                                                        <th></th>
                                                                        <th></th>
                                                                        <th></th>
                                                                        <th></th>
                                                                    </tr>

                                                                </tbody>

                                                            </table>

                                                            <table class="mt-5 table table-borderless text-center">
                                                                <thead>
                                                                    <tr>
                                                                        <th>Dibuat Oleh,</th>
                                                                        <th>Diketahui Oleh,</th>
                                                                        <th>Diperiksa Oleh,</th>
                                                                        <th>Diketahui Oleh,</th>
                                                                    </tr>
                                                                </thead>
                                                                <tbody>
                                                                    <tr>
                                                                        <td></td>
                                                                        <td></td>
                                                                        <td></td>
                                                                        <td></td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td></td>
                                                                        <td></td>
                                                                        <td></td>
                                                                        <td></td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td></td>
                                                                        <td></td>
                                                                        <td></td>
                                                                        <td></td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td>Team Leader</td>
                                                                        <td>PIC Produksi</td>
                                                                        <td>Finance</td>
                                                                        <td>Direktur</td>
                                                                    </tr>
                                                                </tbody>
                                                            </table>
                                                        </div>
                                                    </div><!-- .invoice-bills -->
                                                </div><!-- .invoice-wrap -->
                                            </div><!-- .invoice -->
                                        </div><!-- .nk-block -->
                                    </div>{{-- .col --}}


                                </div>{{-- .row --}}
                            </div>{{-- .nk-block --}}
                        </div>
                    </div>
                </div>
            </div>
            {{-- content @e --}}
            {{-- footer @s --}}
            @include('layouts.footer')

            {{-- footer @e --}}
        </div>
        {{-- wrap @s --}}
    </div>
    {{-- main @e --}}

    <div class="modal fade" tabindex="-1" id="print-label-bahan">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Cetak Label Sisa Bahan</h5>
                    <a href="#" class="close" data-dismiss="modal" aria-label="Close">
                        <em class="icon ni ni-cross"></em>
                    </a>
                </div>
                <div class="modal-body">
                    <form action="#" class="form-validate is-alter">

                        <div class="form-group row">
                            <div class="col-xl-6 col-sm-6">
                                <label class="form-label">Status Buruh</label>
                                <div class="form-control-wrap">
                                    <div class="form-control-select">
                                        <select class="form-control" data-search="on" id="buruhSelect">
                                            <option value="default_option" disabled>- Pilih Status Buruh -</option>
                                            <option value="i">Internal</option>
                                            <option value="o">Outsourcing</option>
                                        </select>
                                    </div>
                                </div>

                            </div>
                            <div class="col-xl-6 col-sm-6">
                                <label class="form-label">No. Urut Sak</label>
                                <div class="form-control-wrap">
                                    <div class="form-control-select">
                                        <select class="form-control" data-search="on" id="sakSelect">
                                            <option value="default_option" disabled>- Pilih No. Urut Sak -</option>
                                            <option value="0001">0001</option>
                                            <option value="0002">0002</option>
                                            <option value="0003">0003</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <label class="form-label">Label <span><em class="icon ni ni-info" data-toggle="tooltip"
                                    title="001 sebagai awal untuk penomoran PO"></em></span></label>
                        <div class="card card-preview">
                            <div class="card-inner text-center">
                                <h4><span class="h4">Y</span>.<span class="h4"
                                        id="valBB">CL</span>.<span class="h4" id="valSup">FRD</span>.<span
                                        class="h4">001</span>/<span class="h4">240921</span>/<span
                                        id="valLine" class="h4">B</span><span id="valBuruh"
                                        class="h4">i</span>.<span id="valShift"
                                        class="h4">1</span>/<span class="h4"
                                        id="valUrutSak">0013</span></h4>
                            </div>
                        </div>
                        <div class="form-group text-right mt-3">
                            <button type="submit" class="btn btn-lg btn-primary">Print</button>
                        </div>
                    </form>

                </div>
                <div class="modal-footer bg-light text-center">
                    <p class="text-left">&copy; 2019 TruSpices Indonesia. All Rights Reserved.</p>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" tabindex="-1" id="modal-pack">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Ketentuan Kemas</h5>
                    <a href="#" class="close" data-dismiss="modal" aria-label="Close">
                        <em class="icon ni ni-cross"></em>
                    </a>
                </div>
                <div class="modal-body">

                    <form action="#" class="form-validate is-alter">
                        <div class="card card-bordered">
                            <div class="card-inner">
                                <div class="row">
                                    <div class="col-xl-6">
                                        <div class="form-group">
                                            <label class="form-label" for="email-address">Item</label>
                                            <div class="form-control-wrap">
                                                <select class="form-select form-control form-control-lg selectpicker"
                                                    data-search="on">
                                                    <option value="default_option" disabled>- Pilih Item -</option>
                                                    <option value="CL">CL - Cloves</option>
                                                    <option value="NMAB">NMAB - Nutmeg ABCD</option>
                                                    <option value="MCF">MCF - Mace Whole FAQ</option>
                                                    <option value="CHI">CHI - Chilli</option>
                                                    <option value="KYT">KYT - Kunyit</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-xl-6">
                                        <div class="form-group">
                                            <label class="form-label">Berat (Kg)</label>
                                            <input type="number" class="form-control" id="pay-amount"
                                                placeholder="0.8 Kg" disabled>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group mt-3">
                                    <label class="form-label" for="email-address">Ketentuan Berat/Karung</label>
                                    <div class="form-control-wrap">
                                        <select class="form-select form-control form-control-lg selectpicker"
                                            data-search="on">
                                            <option value="" disabled>- Pilih Berat -</option>
                                            <option value="x">15 Kg</option>
                                            <option value="y">25 Kg</option>
                                            <option value="z">50 Kg</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-xl-6">
                                        <div class="form-group">
                                            <label class="form-label">Terpacking (Karung)</label>
                                            <input type="number" class="form-control" id="pay-amount"
                                                placeholder="5 Karung" disabled>
                                        </div>
                                    </div>
                                    <div class="col-xl-6">
                                        <div class="form-group">
                                            <label class="form-label">Sisa Hasil (Kg)</label>
                                            <input type="number" class="form-control" id="pay-amount"
                                                placeholder="0.8 Kg" disabled>
                                        </div>
                                    </div>
                                </div>


                            </div>
                        </div>


                        <div class="form-group text-right mt-3">
                            <button type="submit" class="btn btn-lg btn-primary">Simpan</button>
                        </div>
                    </form>

                </div>
                <div class="modal-footer bg-light text-center">
                    <p class="text-left">&copy; 2019 TruSpices Indonesia. All Rights Reserved.</p>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('script')
    <script>
        $(document).ready(function() {
            $('#buruhSelect').change(function() {
                $('#valBuruh').html($(this).val());
            }).change();
            $('#sakSelect').change(function() {
                $('#valUrutSak').html($(this).val());
            }).change();
        });
    </script>
@endsection
