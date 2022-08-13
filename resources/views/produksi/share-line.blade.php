@extends('layouts.app')

@section('title-page')
    Share Line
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
@section('produksi-trasfer-data-menu-item')
@endsection
@section('cracking-data-menu-item')
@endsection
@section('produksi-harian-menu-item')
    has-sub active current-page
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
                                        <h3 class="nk-block-title page-title">Share Line</h3>
                                        <div class="nk-block-des text-soft">
                                            {{-- <p>Welcome to TruSpices</p> --}}
                                        </div>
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
                                                    <li class="nk-block-tools-opt">
                                                        <button type="button" data-toggle="modal" data-target="#modal-add"
                                                            class="btn btn-primary"><em
                                                                class="icon ni ni-plus-c"></em><span>Buat Form</span>
                                                        </button>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>{{-- .nk-block-head-content --}}
                                </div>{{-- .nk-block-between --}}
                            </div>{{-- .nk-block-head --}}
                            <div class="nk-block">
                                @error('email')
                                <div class="alert alert-dismissible fade show alert-danger alert-block shadow-sm" data-fade=”5000″ data-alerts=”alerts”
                                    data-dismiss="alert" role="alert">
                                    <strong>Error!</strong> {{ $message }}
                                    <button type="button" class="close" data-dismiss="alert"></button>
                                </div>
                                @enderror
                                @if ($message = Session::get('success'))
                                <div class="alert alert-dismissible fade show alert-success alert-block shadow-sm" data-fade=”5000″ data-alerts=”alerts”
                                    data-dismiss="alert" role="alert">
                                    <strong>Berhasil!</strong> {{ $message }}
                                    <button type="button" class="close" data-dismiss="alert"></button>
                                </div>
                                @endif
                                @if ($message = Session::get('warning'))
                                <div class="alert alert-dismissible fade show alert-warning alert-block shadow-sm" data-fade=”5000″ data-alerts=”alerts”
                                    data-dismiss="alert" role="alert">
                                    <strong>Perhatian!</strong> {{ $message }}
                                    <button type="button" class="close" data-dismiss="alert"></button>
                                </div>
                                @endif
                                @if ($message = Session::get('info'))
                                <div class="alert alert-dismissible fade show alert-info alert-block shadow-sm" data-fade=”5000″ data-alerts=”alerts”
                                    data-dismiss="alert" role="alert">
                                    <strong>Info!</strong> {{ $message }}
                                    <button type="button" class="close" data-dismiss="alert"></button>
                                </div>
                                @endif
                                @if ($message = Session::get('danger'))
                                <div class="alert alert-dismissible fade show alert-danger alert-block shadow-sm" data-fade=”5000″ data-alerts=”alerts”
                                    data-dismiss="alert" role="alert">
                                    <strong>Gagal!</strong> {{ $message }}
                                    <button type="button" class="close" data-dismiss="alert"></button>
                                </div>
                                @endif
                                <div class="row g-gs">
                                    <div class="col-xxl-12 col-sm-12">
                                        <div class="card ">
                                            <div class="nk-ecwg nk-ecwg6">
                                                <div class="card-inner">
                                                    <div class="card-title-group">
                                                        <div class="card-title">
                                                            <h6 class="title">Total Produksi</h6>
                                                        </div>
                                                    </div>
                                                    <div class="data">
                                                        <div class="data-group">
                                                            <div class="amount">100</div>
                                                            <div class="nk-ecwg6-ck">
                                                                <canvas class="ecommerce-line-chart-s3"
                                                                    id="todayOrders"></canvas>
                                                            </div>
                                                        </div>

                                                    </div>
                                                </div>{{-- .card-inner --}}
                                            </div>{{-- .nk-ecwg --}}
                                        </div>{{-- .card --}}
                                    </div>{{-- .col --}}
                                    <div class="col-xxl-12">
                                        {{-- <div class="nk-block nk-block-lg"> --}}
                                        <div class="card card-preview">
                                            <div class="card-inner">
                                                <table class="datatable-init table">
                                                    <thead>
                                                        <tr>
                                                            <th>Label</th>
                                                            <th>Line</th>
                                                            <th>Team Leader</th>
                                                            <th>Shift</th>
                                                            <th>Supervisor</th>
                                                            <th>Keterangan</th>
                                                            <th>Aksi</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <tr>
                                                            <td>X.CL.FRD.001</td>
                                                            <td><button class="btn btn-outline-secondary">A</button></td>
                                                            <td>Brandon</td>
                                                            <td><span
                                                                    class="badge badge-md bg-info text-white border-white round-lg">Shift
                                                                    1</span></td>
                                                            <td>Karjo</td>
                                                            <td>
                                                                Elfath <br>
                                                                <em
                                                                    class="d-none d-sm-inline icon ni ni-calender-date"></em><span><span
                                                                        class="d-none d-md-inline">{{ date('l, d F Y - g:i A') }}</span>
                                                            </td>
                                                            <td><a href="#" class="btn btn-primary"><em
                                                                        class="icon ni ni-filter-fill mr-2"></em> Sortir</a>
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

    <div class="modal fade" tabindex="-1" id="modal-add">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Buat Form</h5>
                    <a href="#" class="close" data-dismiss="modal" aria-label="Close">
                        <em class="icon ni ni-cross"></em>
                    </a>
                </div>
                <div class="modal-body">
                    <form action="#" class="form-validate is-alter">
                        <div class="form-group">
                            <label class="form-label" for="email-address">Label</label>
                            <div class="form-control-wrap">
                                <select class="form-select form-control form-control-lg" data-search="on" id="search_label">
                                    <option value="default_option" disabled>- Cari Label -</option>
                                    <option value="weight-1">X.CL.FRD.001</option>
                                    <option value="weight-2">X.NMSAT.FRD.001</option>
                                    <option value="weight-3">X.NMSHL.STV.001</option>
                                </select>
                            </div>
                            <div class="card card-bordered mt-2 weight-1 card-weight">
                                <div class="card-inner stretch flex-column">
                                    <div class="card-title-group">
                                        <div class="card-title card-title-sm">
                                            <h6 class="title">Total Berat Bersih & Kusam</h6>
                                        </div>
                                        <div class="card-tools">
                                            <div class="drodown"> <a href="#"
                                                    class="btn btn-sm btn-outline-light btn-white"
                                                    data-bs-toggle="dropdown"><em
                                                        class="d-none d-sm-inline icon ni ni-calender-date"></em>
                                                    <span class="d-none d-md-inline">{{ date('d F Y') }}</span> </a>

                                            </div>
                                        </div>
                                    </div>
                                    <div class="device-status my-auto">
                                        <div class="device-status-group text-center">
                                            <div class="device-status-data"> <em data-color="#798bff"
                                                    class="icon ni ni-tile-thumb"></em>
                                                <div class="title">Total Berat Bersih</div>
                                                <div class="amount">84.6 Kg</div>
                                            </div>
                                            <div class="device-status-data"> <em data-color="#baaeff"
                                                    class="icon ni ni-tile-thumb-fill"></em>
                                                <div class="title">Total Berat Kusam</div>
                                                <div class="amount">14.5 Kg</div>
                                            </div>

                                        </div><!-- .device-status-group -->
                                    </div><!-- .device-status -->
                                </div>
                            </div><!-- .card -->

                        </div>

                        <div class="form-group mt-3">
                            <label class="form-label" for="fv-phone">Line</label>
                            <div class="form-control-wrap">
                                <ul class="custom-control-group">
                                    <li>
                                        <div class="custom-control custom-radio custom-control-pro no-control"><input
                                                type="radio" class="custom-control-input" name="fv-sex"
                                                id="line-a" required=""><label class="custom-control-label"
                                                for="line-a"><strong>A</strong></label>
                                        </div>
                                    </li>
                                    <li>
                                        <div class="custom-control custom-radio custom-control-pro no-control"><input
                                                type="radio" class="custom-control-input" name="fv-sex"
                                                id="line-b" required=""><label class="custom-control-label"
                                                for="line-b"><strong>B</strong> </label>
                                        </div>
                                    </li>
                                    <li>
                                        <div class="custom-control custom-radio custom-control-pro no-control"><input
                                                type="radio" class="custom-control-input" name="fv-sex"
                                                id="line-c" required=""><label class="custom-control-label"
                                                for="line-c"><strong>C</strong> </label>
                                        </div>
                                    </li>
                                    <li>
                                        <div class="custom-control custom-radio custom-control-pro no-control"><input
                                                type="radio" class="custom-control-input" name="fv-sex"
                                                id="line-d" required=""><label class="custom-control-label"
                                                for="line-d"><strong>D</strong> </label>
                                        </div>
                                    </li>
                                    <li>
                                        <div class="custom-control custom-radio custom-control-pro no-control"><input
                                                type="radio" class="custom-control-input" name="fv-sex"
                                                id="line-e" required=""><label class="custom-control-label"
                                                for="line-e"><strong>E</strong> </label>
                                        </div>
                                    </li>
                                    <li>
                                        <div class="custom-control custom-radio custom-control-pro no-control"><input
                                                type="radio" class="custom-control-input" name="fv-sex"
                                                id="line-f" required=""><label class="custom-control-label"
                                                for="line-f"><strong>F</strong> </label>
                                        </div>
                                    </li>
                                </ul>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-xl-6 col-sm-6">
                                <div class="form-group">
                                    <label class="form-label" for="email-address">Leader</label>
                                    <div class="form-control-wrap">
                                        <select class="form-select form-control form-control-lg" data-search="on"
                                            tabindex="-1" aria-hidden="true">
                                            <option value="default_option" disabled>- Pilih Team Lead -</option>
                                            <option value="x">Enrico</option>
                                            <option value="y">Alfin</option>
                                            <option value="z">Elfath</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-6 col-sm-6">
                                <div class="form-group">
                                    <label class="form-label" for="default-07">Anggota Line</label>
                                    <div class="form-control-wrap">
                                        <select class="form-select form-control form-control-lg" data-search="on"
                                            data-placeholder="Pilih Anggota" multiple="">
                                            <option value="option_select0" disabled>- Pilih Anggota -</option>
                                            <option value="option_select1">Brandon</option>
                                            <option value="option_select2">Charlie</option>
                                            <option value="option_select2">Sugestian</option>
                                        </select>
                                    </div>
                                </div>
                            </div>

                        </div>
                        <div class="form-group mt-3">
                            <label class="form-label" for="fv-phone">Jam Kerja</label>
                            <div class="form-control-wrap">
                                <ul class="custom-control-group">
                                    <li>
                                        <div class="custom-control custom-radio custom-control-pro no-control"><input
                                                type="radio" class="custom-control-input" name="fv-sex2"
                                                id="shift-1" required=""><label class="custom-control-label"
                                                for="shift-1"><strong>Shift 1 </strong> &nbsp; (08.00 - 16.00 WIB)</label>
                                        </div>
                                    </li>
                                    <li>
                                        <div class="custom-control custom-radio custom-control-pro no-control"><input
                                                type="radio" class="custom-control-input" name="fv-sex2"
                                                id="shift-2" required=""><label class="custom-control-label"
                                                for="shift-2"><strong>Shift 2 </strong> &nbsp; (15.00 - 20.00
                                                WIB)</label></div>
                                    </li>
                                </ul>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="form-label" for="email-address">Supervisor</label>
                            <div class="form-control-wrap">
                                <select class="form-select form-control form-control-lg" data-search="on">
                                    <option value="default_option" disabled>- Pilih Supervisor -</option>
                                    <option value="x">Reky</option>
                                    <option value="x">Elmasalafi</option>
                                    <option value="x">Maulana</option>
                                </select>
                            </div>
                        </div>
                        <div class="form-group text-right">
                            <button type="submit" class="btn btn-lg btn-primary">Simpan</button>
                        </div>
                    </form>
                </div>
                <div class="modal-footer bg-light text-center">
                    <p class="text-left">&copy; 2019 TruSpice Indonesia. All Rights Reserved.</p>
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
        $(document).ready(function() {
            $.ajaxSetup({
                headers: {
                    'csrftoken': '{{ csrf_token() }}'
                }
            });
        });

        $(document).ready(function() {

            $("#search_label").change(function() {
                $(this).find("option:selected").each(function() {
                    if ($(this).attr("value") == "weight-1") {
                        $(".card-weight").not(".weight-2").hide();
                        $(".weight-1").show();
                    } else if ($(this).attr("value") == "weight-2") {
                        $(".card-weight").not(".weight-1").hide();
                        $(".weight-2").show();
                    }  else {
                        $(".card-weight").hide();
                    }
                });
            }).change();
        });
    </script>
@endsection
