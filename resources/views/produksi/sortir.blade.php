@extends('layouts.app')

@section('title-page')
    Sortir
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
    active current-page
@endsection
@section('produksi-trasfer-data-menu-item')
@endsection
@section('cracking-data-menu-item')
    has-sub active current-page
@endsection
@section('produksi-harian-menu-item')
@endsection
@section('produksi-harian-data-menu-item')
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
                                            <a href="#">
                                                <em class="icon ni ni-chevron-left-c mr-3"></em>
                                            </a>
                                            Sortir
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
                                @error('email')
                                    <div class="alert alert-dismissible fade show alert-danger alert-block shadow-sm"
                                        data-fade=”5000″ data-alerts=”alerts” data-dismiss="alert" role="alert">
                                        <strong>Error!</strong> {{ $message }}
                                        <button type="button" class="close" data-dismiss="alert"></button>
                                    </div>
                                @enderror
                                @if ($message = Session::get('success'))
                                    <div class="alert alert-dismissible fade show alert-success alert-block shadow-sm"
                                        data-fade=”5000″ data-alerts=”alerts” data-dismiss="alert" role="alert">
                                        <strong>Berhasil!</strong> {{ $message }}
                                        <button type="button" class="close" data-dismiss="alert"></button>
                                    </div>
                                @endif
                                @if ($message = Session::get('warning'))
                                    <div class="alert alert-dismissible fade show alert-warning alert-block shadow-sm"
                                        data-fade=”5000″ data-alerts=”alerts” data-dismiss="alert" role="alert">
                                        <strong>Perhatian!</strong> {{ $message }}
                                        <button type="button" class="close" data-dismiss="alert"></button>
                                    </div>
                                @endif
                                @if ($message = Session::get('info'))
                                    <div class="alert alert-dismissible fade show alert-info alert-block shadow-sm"
                                        data-fade=”5000″ data-alerts=”alerts” data-dismiss="alert" role="alert">
                                        <strong>Info!</strong> {{ $message }}
                                        <button type="button" class="close" data-dismiss="alert"></button>
                                    </div>
                                @endif
                                @if ($message = Session::get('danger'))
                                    <div class="alert alert-dismissible fade show alert-danger alert-block shadow-sm"
                                        data-fade=”5000″ data-alerts=”alerts” data-dismiss="alert" role="alert">
                                        <strong>Gagal!</strong> {{ $message }}
                                        <button type="button" class="close" data-dismiss="alert"></button>
                                    </div>
                                @endif
                                <div class="row g-gs">
                                    <div class="col-xxl-12 col-sm-12">
                                        <div class="card ">
                                            <div class="nk-ecwg nk-ecwg6">
                                                <!-- With Footer Header -->
                                                <div class="card card-bordered">
                                                    <div
                                                        class="card-header border-bottom text-primary bg-white font-weight-bold">
                                                        <em class="icon ni ni-scan mr-2"></em>X.CL.KDK.001
                                                    </div>
                                                    <div class="card-body">
                                                        <div class="row">
                                                            <div class="col-xl-6">
                                                                <h5 class="card-title">CL - CLOVES
                                                                </h5>
                                                                <p class="card-text"><em
                                                                        class="icon ni ni-user-alt mr-2"></em>KDK -
                                                                    Kadek
                                                                </p>
                                                            </div>
                                                            <div class="col-xl-6 text-right">
                                                                <h5 class="card-title">Total Karung :
                                                                    <b class="total-sack"> 10
                                                                    </b>
                                                                    Bag
                                                                </h5>
                                                            </div>
                                                        </div>
                                                        <div class=" my-3">
                                                            <div class="row g-4">
                                                                <div class="col-sm-4">
                                                                    <div
                                                                        class="nk-order-ovwg-data border-lighter rounded-lg">
                                                                        <div class="amount text-dark">
                                                                            <b class="total-bersih">
                                                                                10
                                                                            </b>
                                                                            <small class="currenct currency-usd">Kg</small>
                                                                        </div>
                                                                        <div class="title">
                                                                            <em
                                                                                class="icon ni ni-archive text-success"></em>
                                                                            Total Berat Finish Goods
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="col-sm-4">
                                                                    <div
                                                                        class="nk-order-ovwg-data  border-lighter rounded-lg">
                                                                        <div class="amount text-dark">
                                                                            <b class="total-kusam">
                                                                                10
                                                                            </b>
                                                                            <small class="currenct currency-usd">Kg</small>
                                                                        </div>
                                                                        <div class="title"><em
                                                                                class="icon ni ni-unarchive text-danger"></em>Total
                                                                            Berat Reject</div>
                                                                    </div>
                                                                </div>
                                                                <div class="col-sm-4">
                                                                    <div
                                                                        class="nk-order-ovwg-data border-lighter rounded-lg">
                                                                        <div class="amount text-dark">
                                                                            <b class="total-kusam">
                                                                                10
                                                                            </b>
                                                                            <small class="currenct currency-usd">Kg</small>
                                                                        </div>
                                                                        <div class="title"><em
                                                                                class="icon ni ni-archived text-primary"></em>Total
                                                                            Berat Susut</div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div><!-- .col -->
                                                    </div>
                                                    <div class="card-footer border-top text-muted">
                                                        <div class="row">
                                                            <div class="col-xl-4">
                                                                <p class="form-label"></p>
                                                            </div>
                                                            <div class="col-xl-8">
                                                                <p class="card-text text-right">
                                                                    <em
                                                                        class="icon ni ni-user-alt mr-2"></em>Administrator<br><em
                                                                        class="icon ni ni-calendar mr-2"></em>{{ date('l, d F Y H:i:s') }}
                                                                </p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>{{-- .nk-ecwg --}}
                                        </div>{{-- .card --}}
                                    </div>{{-- .col --}}
                                    <div class="col-xxl-12">
                                        {{-- <div class="nk-block nk-block-lg"> --}}
                                        <div class="card card-preview">
                                            <div class="card-inner">
                                                <a href="{{ route('ultraviolet') }}">
                                                    <button type="button"
                                                        class="save-all-row btn btn-secondary mb-4 text-right float-lg-right">
                                                        <em class="icon ni ni-light-fill"></em>
                                                        <span>Next UV</span>
                                                    </button>
                                                </a>
                                                <ul class="nav nav-tabs">
                                                    <li class="nav-item">
                                                        <a class="nav-link active tab-net-toggler" data-toggle="tab"
                                                            href="#tab-finish">Finish Goods</a>
                                                    </li>
                                                    <li class="nav-item">
                                                        <a class="nav-link tab-gross-toggler" data-toggle="tab"
                                                            href="#tab-reject">Reject</a>
                                                    </li>
                                                    <li class="nav-item">
                                                        <a class="nav-link tab-gross-toggler" data-toggle="tab"
                                                            href="#tab-susut">Susut</a>
                                                    </li>
                                                </ul>

                                                <div class="tab-content">

                                                    <div class="tab-pane active" id="tab-finish">
                                                        <p class="form-label text-danger blink">
                                                            <span class="iconify mr-1"
                                                                data-icon="clarity:warning-standard-solid"
                                                                data-width="20"></span>
                                                            Klik disini, untuk memulai scan label!
                                                        </p>
                                                        <div class="row">
                                                            <div class="form-group col-12">
                                                                <input type="text" name="searchbarcode"
                                                                    id="searchbarcode"
                                                                    class="searchbarcode form-control form-control-xl form-control-outlined outlined"
                                                                    placeholder="Klik disini, untuk melakukan scan label">
                                                            </div>

                                                        </div>
                                                        <div class="table-responsive-xl">
                                                            <table class="display table w-100 table-net">
                                                                <thead>
                                                                    <tr>
                                                                        <th>
                                                                            <div
                                                                                class="custom-control custom-control-sm custom-checkbox">
                                                                                <input type="checkbox"
                                                                                    class="custom-control-input check-all form-control"
                                                                                    id="check-all">
                                                                                <label class="custom-control-label"
                                                                                    for="check-all"></label>
                                                                            </div>
                                                                        </th>
                                                                        <th>No. Sak</th>
                                                                        <th>Barcode</th>
                                                                        {{-- Berat Bruto Setelah Cracking input field read only --}}
                                                                        <th>Berat Bruto (Setelah Cracking = Kg)</th>
                                                                        {{-- Berat Keranjang input field type=text --}}
                                                                        <th>Berat Keranjang (Kg)</th>
                                                                        <th>Berat Netto (Setelah Cracking = Kg)</th>
                                                                        <th>Status</th>
                                                                        <th>Simpan</th>
                                                                        <th>Aksi</th>
                                                                    </tr>
                                                                </thead>
                                                                <tbody class="table-body"></tbody>
                                                            </table>
                                                        </div>
                                                    </div>
                                                    <div class="tab-pane" id="tab-reject">
                                                        <p class="form-label text-danger blink">
                                                            <span class="iconify mr-1"
                                                                data-icon="clarity:warning-standard-solid"
                                                                data-width="20"></span>
                                                            Klik disini, untuk memulai scan label!
                                                        </p>
                                                        <div class="row">
                                                            <div class="form-group col-12">
                                                                <input type="text" name="searchbarcode"
                                                                    id="searchbarcode"
                                                                    class="searchbarcode form-control form-control-xl form-control-outlined outlined"
                                                                    placeholder="Klik disini, untuk melakukan scan label">
                                                            </div>

                                                        </div>
                                                        <div class="table-responsive-xl">
                                                            <table class="display table w-100 table-gross">
                                                                <thead>
                                                                    <tr>
                                                                        <th>
                                                                            <div
                                                                                class="custom-control custom-control-sm custom-checkbox">
                                                                                <input type="checkbox"
                                                                                    class="custom-control-input check-all form-control"
                                                                                    id="check-all">
                                                                                <label class="custom-control-label"
                                                                                    for="check-all"></label>
                                                                            </div>
                                                                        </th>
                                                                        <th>No. Sak</th>
                                                                        <th>Barcode</th>
                                                                        {{-- Berat Bruto Setelah Cracking input field read only --}}
                                                                        <th>Berat Bruto (Setelah Cracking = Kg)</th>
                                                                        {{-- Berat Keranjang input field type=text --}}
                                                                        <th>Berat Keranjang (Kg)</th>
                                                                        <th>Berat Netto (Setelah Cracking = Kg)</th>
                                                                        <th>Status</th>
                                                                        <th>Simpan</th>
                                                                        <th>Aksi</th>
                                                                    </tr>
                                                                </thead>
                                                                <tbody class="table-body"></tbody>
                                                            </table>
                                                        </div>
                                                    </div>
                                                    <div class="tab-pane" id="tab-susut">

                                                        <a href="{{ route('cutting') }}">
                                                            <button type="button"
                                                                class="btn btn-primary mb-4 text-right float-lg-right">
                                                                <em class="icon ni ni-unfold-less"></em>
                                                                <span>Proses Cutting</span>
                                                            </button>
                                                        </a>
                                                        <div class="table-responsive-xl">
                                                            <table class="display table w-100 table-gross">
                                                                <thead>
                                                                    <tr>
                                                                        <th>
                                                                            <div
                                                                                class="custom-control custom-control-sm custom-checkbox">
                                                                                <input type="checkbox"
                                                                                    class="custom-control-input check-all form-control"
                                                                                    id="check-all">
                                                                                <label class="custom-control-label"
                                                                                    for="check-all"></label>
                                                                            </div>
                                                                        </th>
                                                                        <th>No. Sak</th>
                                                                        <th>Barcode</th>
                                                                        <th>Berat Netto (Finish Goods)</th>
                                                                        <th>Berat Netto (Reject)</th>
                                                                        <th>Berat Netto (Setelah Cracking)</th>
                                                                        <th>Susut</th>
                                                                        <th>Status</th>
                                                                        <th>Simpan</th>
                                                                        <th>Aksi</th>
                                                                    </tr>
                                                                </thead>
                                                                <tbody class="table-body"></tbody>
                                                            </table>
                                                        </div>
                                                    </div>
                                                </div>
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
@endsection

@section('script')
    <script src="https://cdn.datatables.net/1.12.1/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.12.1/js/dataTables.bootstrap4.min.js"></script>
@endsection
