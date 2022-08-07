@extends('layouts.app')

@section('title-page')
    Proses Kemas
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

@section('bahan-baku-menu-item')
@endsection
@section('bahan-baku-menu-content')
@endsection
@section('bahan-baku-menu')
@endsection
@section('bahan-baku-data-menu-item')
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
@section('produksi-trasfer-data-menu-item')
@endsection
@section('cracking-data-menu-item')
@endsection
@section('produksi-harian-data-menu-item')
    active current-page
@endsection
@section('produksi-harian-report-menu-item')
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
    {{-- <link rel="stylesheet" href="https://cdn.datatables.net/1.12.1/css/jquery.dataTables.min.css"> --}}
    <link rel="stylesheet" href="https://cdn.datatables.net/1.12.1/css/dataTables.bootstrap4.min.css">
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
                                            <a href="{{ route('step-2') }}"><em
                                                    class="icon ni ni-chevron-left-c mr-3"></em></a>
                                            Proses Kemas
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

                                                </ul>
                                            </div>
                                        </div>
                                    </div>{{-- .nk-block-head-content --}}
                                </div>{{-- .nk-block-between --}}
                            </div>{{-- .nk-block-head --}}
                            <div class="nk-block">
                                <div class="row g-gs">
                                    <div class="col-xxl-12 col-sm-12">
                                        <div class="card ">
                                            <div class="nk-ecwg nk-ecwg6">
                                                <!-- With Footer Header -->
                                                <div class="card card-bordered">
                                                    <div
                                                        class="card-header border-bottom text-primary bg-white font-weight-bold">
                                                        <em class="icon ni ni-scan mr-2"></em>X.CL.FRD.0001
                                                    </div>
                                                    <div class="card-body">
                                                        <div class="row">
                                                            <div class="col-xl-6">
                                                                <h5 class="card-title">CL - Cloves</h5>
                                                                <p class="card-text"><em
                                                                        class="icon ni ni-user-alt mr-2"></em>Ferdy</p>
                                                                <a href="#" class="btn btn-info">
                                                                    <p>Shift 1 ( {{ date('g:i A') }} &mdash;
                                                                        {{ date('g:i A') }} )</p>
                                                                </a>
                                                            </div>
                                                            <div class="col-xl-6 text-right">
                                                                <h5 class="card-title">Total : 170 Karung</h5>
                                                                <p class="card-text"><em
                                                                        class="icon ni ni-user-alt mr-2"></em>Enrico Reky
                                                                </p>
                                                                <li>
                                                                    <div class="drodown">
                                                                        <a href="#"
                                                                            class="dropdown-toggle btn btn-white btn-dim btn-outline-light"
                                                                            data-toggle="dropdown"><em
                                                                                class="icon ni ni-users mr-3"></em><span><span
                                                                                    class="d-none d-md-inline">Line
                                                                                    A</span></a>
                                                                        <div class="dropdown-menu dropdown-menu-right">
                                                                            <ul class="link-list-opt no-bdr">
                                                                                <li>
                                                                                    <a href="#" class="justify">
                                                                                        <p>Brandon <span
                                                                                                class="ml-3 badge badge-outline-success">Team
                                                                                                Lead</span></p>
                                                                                    </a>
                                                                                </li>
                                                                                <li>
                                                                                    <a href="#" class="justify">
                                                                                        <p>Charlie <span
                                                                                                class="ml-3 badge badge-outline-info">Anggota</span>
                                                                                        </p>
                                                                                    </a>
                                                                                </li>
                                                                                <li>
                                                                                    <a href="#" class="justify">
                                                                                        <p>Sukajan <span
                                                                                                class="ml-3 badge badge-outline-info">Anggota</span>
                                                                                        </p>
                                                                                    </a>
                                                                                </li>
                                                                                <li>
                                                                                    <a href="#" class="justify">
                                                                                        <p>Dadang <span
                                                                                                class="ml-3 badge badge-outline-info">Anggota</span>
                                                                                        </p>
                                                                                    </a>
                                                                                </li>
                                                                                <li>
                                                                                    <a href="#" class="justify">
                                                                                        <p>Dany <span
                                                                                                class="ml-3 badge badge-outline-info">Anggota</span>
                                                                                        </p>
                                                                                    </a>
                                                                                </li>

                                                                            </ul>
                                                                        </div>
                                                                    </div>
                                                                </li>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="card-footer border-top text-muted">

                                                    </div>
                                                </div>


                                            </div>{{-- .nk-ecwg --}}
                                        </div>{{-- .card --}}
                                    </div>{{-- .col --}}
                                    <div class="col-xxl-12">
                                        {{-- <div class="nk-block nk-block-lg"> --}}
                                        <div class="card card-preview">
                                            <div class="card-inner">
                                                <div class="text-right">
                                                    <a href="{{ route('print-label') }}" target="_blank"
                                                        class="btn btn-primary mb-3 text-right"><em
                                                            class="icon ni ni-printer-fill"></em><span>Proses Kemas</span>
                                                    </a>

                                                </div>
                                                <table class="datatable-init table">
                                                    <thead>
                                                        <tr>
                                                            <th colspan="3" class="text-center">Hasil Proses 2</th>
                                                            <th colspan="3" class="text-center">Reject 2</th>
                                                            <th rowspan="2" class="text-center">Jam Selesai</th>
                                                        </tr>
                                                        <tr class="text-center">
                                                            <th>Item</th>
                                                            <th>Berat (Kg)</th>
                                                            <th>Presentase (%)</th>
                                                            <th>Item</th>
                                                            <th>Berat (Kg)</th>
                                                            <th>Presentase (%)</th>
                                                        </tr>

                                                    </thead>
                                                    <tbody>
                                                        <tr class="text-center">
                                                            <td>AB</td>
                                                            <td>16.36 Kg</td>
                                                            <td>16%</td>
                                                            <td>
                                                                <div class="form-control-wrap">
                                                                    <select
                                                                        class="form-select form-control form-control-lg selectpicker"
                                                                        data-search="on">
                                                                        <option value="" disabled>- Pilih Item -</option>
                                                                        <option value="x">CL - Cloves</option>
                                                                        <option value="y">CLS - Cloves Stems</option>
                                                                        <option value="z">CLHPS - Cloves HPS</option>
                                                                    </select>
                                                                </div>
                                                            </td>
                                                            <td>
                                                                <div class="form-group">
                                                                    <input type="text" class="form-control"
                                                                        placeholder="Berat Bruto (Kg)">
                                                                </div>
                                                            </td>
                                                            <td>
                                                                <div class="form-group">
                                                                    <input type="text" class="form-control"
                                                                        placeholder="Berat Bruto (Kg)" disabled>
                                                                </div>
                                                            </td>
                                                            <td>
                                                                <div class="form-group">
                                                                    <input type="time" class="form-control"
                                                                        placeholder="Berat Bruto (Kg)">
                                                                </div>
                                                            </td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div><!-- .card-preview -->
                                        {{-- </div> --}}
                                        <!-- nk-block -->
                                    </div>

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

    {{-- Add Modal --}}
    <div class="modal fade" tabindex="-1" id="modal-add">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Item</h5>
                    <a href="#" class="close" data-dismiss="modal" aria-label="Close">
                        <em class="icon ni ni-cross"></em>
                    </a>
                </div>
                <div class="modal-body">

                    <form action="#" class="form-validate is-alter">
                        {{-- Input Bahan Baku --}}
                        <div class="nk-block-head">
                            <div class="nk-block-head-content">
                                <h6 class="title nk-block-title">Input Bahan Baku </h6><span><em
                                        class="icon ni ni-scan mr-2 text-primary"></em>X.CL.FRD.0001</span>
                            </div>
                        </div>
                        <div class="card card-bordered">
                            <div class="card-inner">
                                <div class="row">
                                    <div class="col-xl-6">
                                        <div class="form-group">
                                            <label class="form-label" for="email-address">No. Urut Sak</label>
                                            <div class="form-control-wrap">
                                                <select class="form-select form-control form-control-lg selectpicker"
                                                    data-search="on">
                                                    <option value="" disabled>- Cari No. Urut Sak -</option>
                                                    <option value="x">001</option>
                                                    <option value="y">002</option>
                                                    <option value="z">003</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-xl-6">
                                        <div class="form-group">
                                            <label class="form-label">Jam Masuk</label>
                                            <input type="time" class="form-control" id="pay-amount"
                                                placeholder="{{ Carbon\Carbon::parse()->format('H:i') }}">
                                        </div>
                                    </div>
                                </div>

                                <div class="row mt-3">
                                    <div class="col-xl-4">
                                        <div class="form-group">
                                            <label class="form-label">Berat Bahan Baku (Kg)</label>
                                            <input type="number" class="form-control" id="pay-amount"
                                                placeholder="Cth: 10" disabled>
                                        </div>
                                    </div>
                                    <div class="col-xl-4">
                                        <div class="form-group">
                                            <label class="form-label">Berat (Kg)</label>
                                            <input type="number" class="form-control" id="pay-amount"
                                                placeholder="Cth: 10">
                                        </div>
                                    </div>
                                    <div class="col-xl-4">
                                        <div class="form-group">
                                            <label class="form-label">Susut (Kg)</label>
                                            <input type="number" class="form-control" id="pay-amount"
                                                placeholder="Cth: 10" disabled>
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

    {{-- Next Step 1 Modal --}}
    <div class="modal fade" tabindex="-1" id="next-step1">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Item</h5>
                    <a href="#" class="close" data-dismiss="modal" aria-label="Close">
                        <em class="icon ni ni-cross"></em>
                    </a>
                </div>
                <div class="modal-body">

                    <form action="#" class="form-validate is-alter">

                        <div class="nk-block-head">
                            <div class="nk-block-head-content">
                                <h6 class="title nk-block-title">Proses Step 1</h6>
                            </div>
                        </div>
                        <div class="card card-bordered">
                            <div class="card-inner">
                                <h6>Hasil Proses 1</h6>
                                <hr>
                                <div class="form-group">
                                    <label class="form-label" for="email-address">Bahan Baku</label>
                                    <div class="form-control-wrap">
                                        <select class="form-select form-control form-control-lg selectpicker"
                                            data-search="on">
                                            <option value="" disabled>- Pilih Bahan Baku -</option>
                                            <option value="x">CL - Cloves</option>
                                            <option value="y">CLS - Cloves Stems</option>
                                            <option value="z">CLHPS - Cloves HPS</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-xl-6">
                                        <div class="form-group">
                                            <label class="form-label">Berat (Kg)</label>
                                            <input type="number" class="form-control" id="pay-amount"
                                                placeholder="Cth: 10">
                                        </div>
                                    </div>
                                    <div class="col-xl-6">
                                        <div class="form-group">
                                            <label class="form-label">Presentase (%)</label>
                                            <input type="number" class="form-control" id="pay-amount"
                                                placeholder="Cth: 50%" disabled>
                                        </div>
                                    </div>
                                </div>

                                <h6 class="mt-5">Reject 1</h6>
                                <hr>
                                <div class="form-group">
                                    <label class="form-label" for="email-address">Bahan Baku</label>
                                    <div class="form-control-wrap">
                                        <select class="form-select form-control form-control-lg selectpicker"
                                            data-search="on">
                                            <option value="" disabled>- Pilih Bahan Baku -</option>
                                            <option value="x">CL - Cloves</option>
                                            <option value="y">CLS - Cloves Stems</option>
                                            <option value="z">CLHPS - Cloves HPS</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-xl-6">
                                        <div class="form-group">
                                            <label class="form-label">Berat (Kg)</label>
                                            <input type="number" class="form-control" id="pay-amount"
                                                placeholder="Cth: 10">
                                        </div>
                                    </div>
                                    <div class="col-xl-6">
                                        <div class="form-group">
                                            <label class="form-label">Presentase (%)</label>
                                            <input type="number" class="form-control" id="pay-amount"
                                                placeholder="Cth: 50%" disabled>
                                        </div>
                                    </div>
                                </div>

                                <h6 class="mt-5">Susut</h6>
                                <hr>

                                <div class="row">
                                    <div class="col-xl-6">
                                        <div class="form-group">
                                            <label class="form-label">Susut (Kg)</label>
                                            <input type="number" class="form-control" id="pay-amount"
                                                placeholder="Cth: 10">
                                        </div>
                                    </div>
                                    <div class="col-xl-6">
                                        <div class="form-group">
                                            <label class="form-label">Presentase (%)</label>
                                            <input type="number" class="form-control" id="pay-amount"
                                                placeholder="Cth: 50%" disabled>
                                        </div>
                                    </div>
                                </div>

                                <div class="form-group mt-3">
                                    <label class="form-label">Jam Selesai</label>
                                    <input type="time" class="form-control" id="pay-amount"
                                        placeholder="{{ Carbon\Carbon::parse()->format('H:i') }}">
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
    {{-- <script src="{{ asset('lib/js/dashlite-dashboard/charts/gd-default.js') }}"></script>
    <script src="{{ asset('lib/js/dashlite-dashboard/charts/chart-ecommerce.js?ver=2.9.1') }}"></script> --}}
    {{-- <script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.1/jquery.min.js"></script> --}}
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <script src="https://cdn.datatables.net/1.12.1/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.12.1/js/dataTables.bootstrap4.min.js"></script>
    <script type="text/javascript">
    $(document).ready(function () {
        $.ajaxSetup({ headers: { 'csrftoken' : '{{ csrf_token() }}' } });
        $('.dropify').dropify();
    });
    <script>
@endsection
