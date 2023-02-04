@extends('layouts.app')

@section('title-page')
    Dashboard
@endsection

@section('body')
    ui-rounder npc-default has-sidebar
@endsection

@section('dashboard-menu-item')
    active current-page
@endsection
@section('dashboard-menu-content')
    menu-active
@endsection
@section('dashboard-menu')
    active
@endsection
@section('dashboard-primary-menu-item')
    active current-page
@endsection

@section('label-menu-item')
@endsection
@section('label-menu-content')
@endsection
@section('label-menu')
@endsection
@section('label-baku-menu-item')
@endsection

@section('produksi-menu-item')
@endsection
@section('produksi-menu-content')
@endsection
@section('produksi-menu')
@endsection
@section('produksi-transfer-menu-item')
@endsection
@section('produksi-trasfer-data-menu-item')
@endsection
@section('cracking-data-menu-item')
@endsection
@section('produksi-harian-menu-item')
@endsection
@section('share-line-menu-item')
@endsection
@section('sortir-menu-item')
@endsection
@section('ultraviolet-menu-item')
@endsection

@section('wip-menu-item')
@endsection
@section('wip-menu-content')
@endsection
@section('wip-menu')
@endsection
@section('wip-data-menu-item')
@endsection

@section('bahan-baku-menu-item')
@endsection
@section('bahan-baku-menu-content')
@endsection
@section('bahan-baku-menu')
@endsection
@section('bahan-baku-data-menu-item')
@endsection
@section('berat-sak-data-menu-item')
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
    <link rel="stylesheet" href="https://cdn.datatables.net/1.12.1/css/dataTables.bootstrap4.min.css">
@endsection

@section('content')
    @include('layouts.sidebar')
    <div class="nk-main">
        <div class="nk-wrap">
            @include('layouts.header')
            <div class="nk-content">
                <div class="container-fluid">
                    <div class="nk-content-inner">
                        <div class="nk-content-body">
                            <div class="nk-block-head nk-block-head-sm">
                                <div class="nk-block-between">
                                    <div class="nk-block-head-content">
                                        <h3 class="nk-block-title page-title">Dashboard</h3>
                                        <div class="nk-block-des text-soft">
                                            <p>Welcome to TruSpices</p>
                                        </div>
                                    </div>
                                    <div class="nk-block-head-content">
                                        <div class="toggle-wrap nk-block-tools-toggle">
                                            <a href="#" class="btn btn-icon btn-trigger toggle-expand mr-n1" data-target="pageMenu"><em class="icon ni ni-more-v"></em></a>
                                            <div class="toggle-expand-content" data-content="pageMenu">
                                                <ul class="nk-block-tools g-3">
                                                    <li>
                                                        <div class="drodown">
                                                            <a href="#" class="dropdown-toggle btn btn-white btn-dim btn-outline-light" data-toggle="dropdown"><em class="d-none d-sm-inline icon ni ni-calender-date"></em><span><span class="d-none d-md-inline">{{ date('l, d F Y') }}</span></a>
                                                        </div>
                                                    </li>

                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="nk-block">
                                @error('email')
                                    <div class="alert alert-dismissible fade show alert-danger alert-block shadow-sm" data-fade=”5000″ data-alerts=”alerts” data-dismiss="alert" role="alert">
                                        <strong>Error!</strong> {{ $message }}
                                        <button type="button" class="close" data-dismiss="alert"></button>
                                    </div>
                                @enderror
                                @if ($message = Session::get('success'))
                                    <div class="alert alert-dismissible fade show alert-success alert-block shadow-sm" data-fade=”5000″ data-alerts=”alerts” data-dismiss="alert" role="alert">
                                        <strong>Berhasil!</strong> {{ $message }}
                                        <button type="button" class="close" data-dismiss="alert"></button>
                                    </div>
                                @endif
                                @if ($message = Session::get('warning'))
                                    <div class="alert alert-dismissible fade show alert-warning alert-block shadow-sm" data-fade=”5000″ data-alerts=”alerts” data-dismiss="alert" role="alert">
                                        <strong>Perhatian!</strong> {{ $message }}
                                        <button type="button" class="close" data-dismiss="alert"></button>
                                    </div>
                                @endif
                                @if ($message = Session::get('info'))
                                    <div class="alert alert-dismissible fade show alert-info alert-block shadow-sm" data-fade=”5000″ data-alerts=”alerts” data-dismiss="alert" role="alert">
                                        <strong>Info!</strong> {{ $message }}
                                        <button type="button" class="close" data-dismiss="alert"></button>
                                    </div>
                                @endif
                                @if ($message = Session::get('danger'))
                                    <div class="alert alert-dismissible fade show alert-danger alert-block shadow-sm" data-fade=”5000″ data-alerts=”alerts” data-dismiss="alert" role="alert">
                                        <strong>Gagal!</strong> {{ $message }}
                                        <button type="button" class="close" data-dismiss="alert"></button>
                                    </div>
                                @endif
                                <div class="card card-bordered card-preview mb-3">
                                    <div class="card-inner">
                                        <div class="row g-gs">
                                            <div class="col-md-12">
                                                <ul class="nav nav-tabs">
                                                    <li class="nav-item">
                                                        <a class="nav-link active" data-toggle="tab" href="#stock-opname">Stock Opname</a>
                                                    </li>
                                                    <li class="nav-item">
                                                        <a class="nav-link" data-toggle="tab" href="#incoming">Incoming</a>
                                                    </li>
                                                    <li class="nav-item">
                                                        <a class="nav-link" data-toggle="tab" href="#produktivitas">Produktivitas</a>
                                                    </li>
                                                    <li class="nav-item">
                                                        <a class="nav-link" data-toggle="tab" href="#penyusutan">Penyusutan</a>
                                                    </li>
                                                </ul>
                                            </div>
                                            <div class="col-md-12">
                                                <div class="tab-content">
                                                    <div class="tab-pane active" id="stock-opname" role="tabpanel">
                                                        <ul class="nav nav-tabs">
                                                            <li class="nav-item">
                                                                <a class="nav-link active" data-toggle="tab" href="#raw-materials">Raw Materials (X)</a>
                                                            </li>
                                                            <li class="nav-item">
                                                                <a class="nav-link today" data-toggle="tab" href="#finish-goods">Finish Goods (Y)</a>
                                                            </li>
                                                        </ul>
                                                        <div class="tab-content">
                                                            <div class="tab-pane active" id="raw-materials" role="tabpanel">
                                                                <div class="col-xl-12">
                                                                    <div class="container">
                                                                        <h4 class="mb-2">Stok Bahan Baku (X)</h4>
                                                                        <div id="owl-raw" class="owl-carousel owl-theme">
                                                                            <div class="item w-100">
                                                                                <div class="img-box">
                                                                                    <div class="card card-bordered h-100">
                                                                                        <div class="card-inner">
                                                                                            <div class="card-title-group g-2 pb-3">
                                                                                                <div class="card-title card-title-sm">
                                                                                                    <h5>NMSA - Nutmeg In Shell Auto</h5>
                                                                                                    <div class="row">
                                                                                                        <span class="ml-3">
                                                                                                            <p class="text-muted"><em class="icon ni ni-bag mr-1"></em>
                                                                                                                Stok Akhir Bruto (Kg)
                                                                                                            </p>
                                                                                                        </span>
                                                                                                    </div>
                                                                                                    <div class="row my-1">
                                                                                                        <span class="ml-3">
                                                                                                            <h3>
                                                                                                                25.5 Kg
                                                                                                            </h3>
                                                                                                        </span>
                                                                                                    </div>
                                                                                                </div>
                                                                                                <div class="card-tools d-none d-sm-block shrink-0">
                                                                                                    <ul class="nav nav-switch-s2 nav-tabs bg-white">
                                                                                                        <li class="nav-item">
                                                                                                            <a class="nav-link">
                                                                                                                {{ date('l, d F Y') }}
                                                                                                            </a>
                                                                                                        </li>
                                                                                                    </ul>
                                                                                                </div>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                            <div class="item w-100">
                                                                                <div class="img-box">
                                                                                    <div class="card card-bordered h-100">
                                                                                        <div class="card-inner">
                                                                                            <div class="card-title-group g-2 pb-3">
                                                                                                <div class="card-title card-title-sm">
                                                                                                    <h5>NMSA - Nutmeg In Shell Auto</h5>
                                                                                                    <div class="row">
                                                                                                        <span class="ml-3">
                                                                                                            <p class="text-muted"><em class="icon ni ni-bag mr-1"></em>
                                                                                                                Stok Akhir Bruto (Kg)
                                                                                                            </p>
                                                                                                        </span>
                                                                                                    </div>
                                                                                                    <div class="row my-1">
                                                                                                        <span class="ml-3">
                                                                                                            <h3>
                                                                                                                25.5 Kg
                                                                                                            </h3>
                                                                                                        </span>
                                                                                                    </div>
                                                                                                </div>
                                                                                                <div class="card-tools d-none d-sm-block shrink-0">
                                                                                                    <ul class="nav nav-switch-s2 nav-tabs bg-white">
                                                                                                        <li class="nav-item">
                                                                                                            <a class="nav-link">
                                                                                                                {{ date('l, d F Y') }}
                                                                                                            </a>
                                                                                                        </li>
                                                                                                    </ul>
                                                                                                </div>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                            <div class="item w-100">
                                                                                <div class="img-box">
                                                                                    <div class="card card-bordered h-100">
                                                                                        <div class="card-inner">
                                                                                            <div class="card-title-group g-2 pb-3">
                                                                                                <div class="card-title card-title-sm">
                                                                                                    <h5>NMSA - Nutmeg In Shell Auto</h5>
                                                                                                    <div class="row">
                                                                                                        <span class="ml-3">
                                                                                                            <p class="text-muted"><em class="icon ni ni-bag mr-1"></em>
                                                                                                                Stok Akhir Bruto (Kg)
                                                                                                            </p>
                                                                                                        </span>
                                                                                                    </div>
                                                                                                    <div class="row my-1">
                                                                                                        <span class="ml-3">
                                                                                                            <h3>
                                                                                                                25.5 Kg
                                                                                                            </h3>
                                                                                                        </span>
                                                                                                    </div>
                                                                                                </div>
                                                                                                <div class="card-tools d-none d-sm-block shrink-0">
                                                                                                    <ul class="nav nav-switch-s2 nav-tabs bg-white">
                                                                                                        <li class="nav-item">
                                                                                                            <a class="nav-link">
                                                                                                                {{ date('l, d F Y') }}
                                                                                                            </a>
                                                                                                        </li>
                                                                                                    </ul>
                                                                                                </div>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="card card-preview">
                                                                        <div class="card-inner table-responsive-xl">
                                                                            {{-- <h5 class="mb-3">Produksi Hari Ini</h5> --}}
                                                                            <table class="table-raw w-100 table">
                                                                                <thead>
                                                                                    <tr>
                                                                                        <th>No.</th>
                                                                                        <th>Tanggal</th>
                                                                                        <th>Raw Materials</th>
                                                                                        <th>Stok Akhir Bruto (Kg)</th>
                                                                                        <th>Stok Akhir Netto (Kg)</th>
                                                                                    </tr>
                                                                                </thead>
                                                                                <tbody>
                                                                                    <tr>
                                                                                        <td>1</td>
                                                                                        <td><em class="ni ni-calendar mr-1"></em>{{ date('d M Y') }}</td>
                                                                                        <td>Nutmeg Broken</td>
                                                                                        <td>25.5 Kg</td>
                                                                                        <td>24.2 Kg</td>
                                                                                    </tr>
                                                                                </tbody>
                                                                            </table>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="tab-pane" id="finish-goods" role="tabpanel">
                                                                <div class="col-xl-12">
                                                                    <div class="container">
                                                                        <h4 class="mb-2">Stok Finish Goods (X)</h4>
                                                                        <div id="owl-finish" class="owl-carousel owl-theme">
                                                                            <div class="item w-100">
                                                                                <div class="img-box">
                                                                                    <div class="card card-bordered h-100">
                                                                                        <div class="card-inner">
                                                                                            <div class="card-title-group g-2 pb-3">
                                                                                                <div class="card-title card-title-sm">
                                                                                                    <h5>NMSA - Nutmeg In Shell Auto</h5>
                                                                                                    <div class="row">
                                                                                                        <span class="ml-3">
                                                                                                            <p class="text-muted"><em class="icon ni ni-bag mr-1"></em>
                                                                                                                Stok Akhir Netto (Kg)
                                                                                                            </p>
                                                                                                        </span>
                                                                                                    </div>
                                                                                                    <div class="row my-1">
                                                                                                        <span class="ml-3">
                                                                                                            <h3>
                                                                                                                25.5 Kg
                                                                                                            </h3>
                                                                                                        </span>
                                                                                                    </div>
                                                                                                </div>
                                                                                                <div class="card-tools d-none d-sm-block shrink-0">
                                                                                                    <ul class="nav nav-switch-s2 nav-tabs bg-white">
                                                                                                        <li class="nav-item">
                                                                                                            <a class="nav-link">
                                                                                                                {{ date('l, d F Y') }}
                                                                                                            </a>
                                                                                                        </li>
                                                                                                    </ul>
                                                                                                </div>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                            <div class="item w-100">
                                                                                <div class="img-box">
                                                                                    <div class="card card-bordered h-100">
                                                                                        <div class="card-inner">
                                                                                            <div class="card-title-group g-2 pb-3">
                                                                                                <div class="card-title card-title-sm">
                                                                                                    <h5>NMSA - Nutmeg In Shell Auto</h5>
                                                                                                    <div class="row">
                                                                                                        <span class="ml-3">
                                                                                                            <p class="text-muted"><em class="icon ni ni-bag mr-1"></em>
                                                                                                                Stok Akhir Netto (Kg)
                                                                                                            </p>
                                                                                                        </span>
                                                                                                    </div>
                                                                                                    <div class="row my-1">
                                                                                                        <span class="ml-3">
                                                                                                            <h3>
                                                                                                                25.5 Kg
                                                                                                            </h3>
                                                                                                        </span>
                                                                                                    </div>
                                                                                                </div>
                                                                                                <div class="card-tools d-none d-sm-block shrink-0">
                                                                                                    <ul class="nav nav-switch-s2 nav-tabs bg-white">
                                                                                                        <li class="nav-item">
                                                                                                            <a class="nav-link">
                                                                                                                {{ date('l, d F Y') }}
                                                                                                            </a>
                                                                                                        </li>
                                                                                                    </ul>
                                                                                                </div>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                            <div class="item w-100">
                                                                                <div class="img-box">
                                                                                    <div class="card card-bordered h-100">
                                                                                        <div class="card-inner">
                                                                                            <div class="card-title-group g-2 pb-3">
                                                                                                <div class="card-title card-title-sm">
                                                                                                    <h5>NMSA - Nutmeg In Shell Auto</h5>
                                                                                                    <div class="row">
                                                                                                        <span class="ml-3">
                                                                                                            <p class="text-muted"><em class="icon ni ni-bag mr-1"></em>
                                                                                                                Stok Akhir Netto (Kg)
                                                                                                            </p>
                                                                                                        </span>
                                                                                                    </div>
                                                                                                    <div class="row my-1">
                                                                                                        <span class="ml-3">
                                                                                                            <h3>
                                                                                                                25.5 Kg
                                                                                                            </h3>
                                                                                                        </span>
                                                                                                    </div>
                                                                                                </div>
                                                                                                <div class="card-tools d-none d-sm-block shrink-0">
                                                                                                    <ul class="nav nav-switch-s2 nav-tabs bg-white">
                                                                                                        <li class="nav-item">
                                                                                                            <a class="nav-link">
                                                                                                                {{ date('l, d F Y') }}
                                                                                                            </a>
                                                                                                        </li>
                                                                                                    </ul>
                                                                                                </div>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="card card-preview">
                                                                        <div class="card-inner table-responsive-xl">
                                                                            {{-- <h5 class="mb-3">Produksi Hari Ini</h5> --}}
                                                                            <table class="table-fg w-100 table">
                                                                                <thead>
                                                                                    <tr>
                                                                                        <th>No.</th>
                                                                                        <th>Tanggal</th>
                                                                                        <th>Raw Materials</th>
                                                                                        <th>Stok Akhir Netto (Kg)</th>
                                                                                    </tr>
                                                                                </thead>
                                                                                <tbody>
                                                                                    <tr>
                                                                                        <td>1</td>
                                                                                        <td><em class="ni ni-calendar mr-1"></em>{{ date('d M Y') }}</td>
                                                                                        <td>Nutmeg Broken</td>
                                                                                        <td>24.2 Kg</td>
                                                                                    </tr>
                                                                                </tbody>
                                                                            </table>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="tab-pane" id="incoming" role="tabpanel">
                                                        <div class="col-xl-12">
                                                            <div class="container">
                                                                <h4 class="mb-2">Incoming Bahan Baku</h4>
                                                                <div id="owl-demo" class="owl-carousel owl-theme">
                                                                    @if (empty($checkIncomingCarousel))
                                                                        <div class="item">
                                                                            <div class="img-box">
                                                                                <div class="card card-bordered h-100">
                                                                                    <div class="card-inner">
                                                                                        <div class="card-title-group g-2 pb-3">
                                                                                            <div class="card-title card-title-sm mx-auto">
                                                                                                <img src="{{ asset('lib/images/empty.svg') }}" class="img-fluid p-3" width="50" alt="">
                                                                                                <h5 class="text-center">Belum Ada Aktivitas</h5>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    @else
                                                                        @foreach ($incomingCarousel as $incomingCarousel)
                                                                            <div class="item">
                                                                                <div class="img-box">
                                                                                    <div class="card card-bordered h-100">
                                                                                        <div class="card-inner">
                                                                                            <div class="card-title-group g-2 pb-3">
                                                                                                <div class="card-title card-title-sm">
                                                                                                    <h3>{{ $incomingCarousel->label }}</h3>
                                                                                                    <div class="row">
                                                                                                        <span class="ml-3">
                                                                                                            <h6><em class="icon ni ni-bag mr-2"></em>
                                                                                                                {{ $incomingCarousel->kode_bahan_baku }}
                                                                                                                -
                                                                                                                {{ $incomingCarousel->nama_bahan_baku }}
                                                                                                            </h6>
                                                                                                        </span>
                                                                                                        <span class="mx-5">
                                                                                                            <h6><em class="icon ni ni-users mr-2"></em>
                                                                                                                {{ $incomingCarousel->kode_supplier }}
                                                                                                                -
                                                                                                                {{ $incomingCarousel->nama_supplier }}
                                                                                                            </h6>
                                                                                                        </span>
                                                                                                    </div>
                                                                                                </div>
                                                                                                <div class="card-tools d-none d-sm-block shrink-0">
                                                                                                    <ul class="nav nav-switch-s2 nav-tabs bg-white">
                                                                                                        <li class="nav-item">
                                                                                                            <a class="nav-link">
                                                                                                                {{ date('d F Y', strtotime($incomingCarousel->created_at)) }}
                                                                                                                -
                                                                                                                {{ date('d F Y', strtotime($incomingCarousel->created_at)) }}
                                                                                                            </a>
                                                                                                        </li>
                                                                                                    </ul>
                                                                                                </div>
                                                                                            </div>
                                                                                            <div class="analytic-ov">
                                                                                                <div class="analytic-data-group analytic-ov-group g-3">
                                                                                                    <div class="analytic-data analytic-ov-data">
                                                                                                        <div class="title"><em class="icon ni ni-archived mr-1"></em>Total
                                                                                                            Karung</div>
                                                                                                        <div class="amount">
                                                                                                            {{ $incomingCarousel->total_karung }}
                                                                                                            Karung</div>
                                                                                                    </div>
                                                                                                    <div class="analytic-data analytic-ov-data">
                                                                                                        <div class="title"><em class="icon ni ni-card-view mr-1"></em>Total
                                                                                                            Berat Aktual</div>
                                                                                                        <div class="amount">
                                                                                                            {{ $incomingCarousel->total_aktual }}
                                                                                                            Kg</div>
                                                                                                    </div>
                                                                                                    <div class="analytic-data analytic-ov-data">
                                                                                                        <div class="title"><em class="icon ni ni-wallet-out mr-1"></em>Total
                                                                                                            Sudah Ditransfer</div>
                                                                                                        <div class="amount"><span class="text-success">{{ $incomingCarousel->total_transfer }}</span>
                                                                                                            Karung
                                                                                                        </div>
                                                                                                    </div>
                                                                                                    <div class="analytic-data analytic-ov-data">
                                                                                                        <div class="title"><em class="icon ni ni-wallet-in mr-1"></em>Total
                                                                                                            Belum Ditransfer</div>
                                                                                                        <div class="amount"><span class="text-danger">{{ $incomingCarousel->total_belum_transfer }}</span>
                                                                                                            Karung
                                                                                                        </div>
                                                                                                    </div>
                                                                                                </div>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        @endforeach
                                                                    @endif
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="tab-pane" id="produktivitas" role="tabpanel">
                                                        <div class="col-xl-12">
                                                            <div class="container">
                                                                <h4 class="mb-2">Produktivitas</h4>
                                                                <div id="owl-demo2" class="owl-carousel owl-theme">
                                                                    @if (empty($checkProductivityCarousel))
                                                                        <div class="item">
                                                                            <div class="img-box">
                                                                                <div class="card card-bordered h-100">
                                                                                    <div class="card-inner">
                                                                                        <div class="card-title-group g-2 pb-3">
                                                                                            <div class="card-title card-title-sm mx-auto">
                                                                                                <img src="{{ asset('lib/images/empty.svg') }}" class="img-fluid p-3" width="50" alt="">
                                                                                                <h5 class="text-center">Belum Ada Aktivitas
                                                                                                </h5>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    @else
                                                                        @foreach ($productivityCarousel as $productivityCarousel)
                                                                            <div class="item">
                                                                                <div class="img-box">
                                                                                    <div class="card card-bordered h-100">
                                                                                        <div class="card-inner">
                                                                                            <div class="card-title-group g-2 pb-3">
                                                                                                <div class="card-title card-title-sm">
                                                                                                    <h3>{{ $productivityCarousel->label }}</h3>
                                                                                                    <div class="row">
                                                                                                        <span class="ml-3">
                                                                                                            <h6><em class="icon ni ni-bag mr-2"></em>
                                                                                                                {{ $productivityCarousel->kode_bahan_baku }}
                                                                                                                -
                                                                                                                {{ $productivityCarousel->nama_bahan_baku }}
                                                                                                            </h6>
                                                                                                        </span>
                                                                                                        <span class="mx-5">
                                                                                                            <h6><em class="icon ni ni-users mr-2"></em>
                                                                                                                {{ $productivityCarousel->kode_supplier }}
                                                                                                                -
                                                                                                                {{ $productivityCarousel->nama_supplier }}
                                                                                                            </h6>
                                                                                                        </span>
                                                                                                    </div>
                                                                                                </div>
                                                                                                <div class="card-tools d-none d-sm-block shrink-0">
                                                                                                    <ul class="nav nav-switch-s2 nav-tabs bg-white">
                                                                                                        <li class="nav-item">
                                                                                                            <a class="nav-link">
                                                                                                                {{ date('d F Y', strtotime($productivityCarousel->created_at)) }}
                                                                                                                -
                                                                                                                {{ date('d F Y', strtotime($productivityCarousel->created_at)) }}
                                                                                                            </a>
                                                                                                        </li>
                                                                                                    </ul>
                                                                                                </div>
                                                                                            </div>
                                                                                            <div class="analytic-ov">
                                                                                                <div class="analytic-data-group analytic-ov-group g-3">
                                                                                                    <div class="analytic-data analytic-ov-data">
                                                                                                        <div class="title"><em class="icon ni ni-archived mr-1"></em>Total
                                                                                                            Karung</div>
                                                                                                        <div class="amount">
                                                                                                            {{ $productivityCarousel->total_karung }}
                                                                                                            Karung</div>
                                                                                                    </div>
                                                                                                    <div class="analytic-data analytic-ov-data">
                                                                                                        <div class="title"><em class="icon ni ni-card-view mr-1"></em>Total
                                                                                                            Berat Aktual</div>
                                                                                                        <div class="amount">
                                                                                                            {{ $productivityCarousel->total_aktual }}
                                                                                                            Kg</div>
                                                                                                    </div>
                                                                                                    <div class="analytic-data analytic-ov-data">
                                                                                                        <div class="title"><em class="icon ni ni-check-circle-cut mr-1"></em>Total
                                                                                                            Berat Finish Goods (Y)</div>
                                                                                                        <div class="amount"><span class="text-success">{{ $productivityCarousel->total_finish }}</span>
                                                                                                            Karung<span><button class="view-productivity btn btn-primary btn-sm ml-2" data-toggle="modal" data-target="#view-table" data-id="{{ $productivityCarousel->id }}" data-id-production="{{ $productivityCarousel->id_production }}" data-id-label="{{ $productivityCarousel->id_label }}"><em class="icon ni ni-search"></em></button></span>
                                                                                                        </div>
                                                                                                    </div>
                                                                                                    <div class="analytic-data analytic-ov-data">
                                                                                                        <div class="title"><em class="icon ni ni-na mr-1"></em>Total
                                                                                                            Berat Reject (Z)</div>
                                                                                                        <div class="amount"><span class="text-danger">{{ $productivityCarousel->total_reject }}</span>
                                                                                                            Karung
                                                                                                            <span><button class="view-productivity btn btn-primary btn-sm ml-2" data-toggle="modal" data-target="#view-table" data-id="{{ $productivityCarousel->id }}" data-id-production="{{ $productivityCarousel->id_production }}" data-id-label="{{ $productivityCarousel->id_label }}"><em class="icon ni ni-search"></em></button></span>
                                                                                                        </div>
                                                                                                    </div>
                                                                                                </div>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        @endforeach
                                                                    @endif
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="col-xxl-12">
                                                            <div class="card card-preview">
                                                                <div class="card-inner table-responsive-xl">
                                                                    <h5 class="mb-3">Produksi Hari Ini</h5>
                                                                    <table class="table-production w-100 table">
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
                                                                        <tbody></tbody>
                                                                    </table>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="tab-pane" id="penyusutan" role="tabpanel">
                                                        <div class="card-inner d-flex flex-column h-100">
                                                            <div class="card-title-group mb-3">
                                                                <div class="card-title">
                                                                    <h4 class="title">Susut Harian Produksi</h4>
                                                                    <p>Daftar Susut Harian Produksi Diatas 1%.</p>
                                                                </div>
                                                            </div>
                                                            <div class="progress-list gy-3">
                                                                <div class="progress-wrap">
                                                                    <div class="progress-text">
                                                                        <div class="progress-label">
                                                                            <h6>X.NMSA.ELM.9999</h6>
                                                                            <span>
                                                                                <em class="ni ni-user mr-1"></em>
                                                                                Enrico Reky - <span class="badge badge-outline-secondary text-secondary">Shift 1</span>
                                                                            </span>
                                                                        </div>
                                                                        <div class="progress-amount">
                                                                            <span class="badge badge-outline-secondary text-secondary my-2">{{ date('l, d F Y') }}</span>
                                                                            <h6 class="text-right">1.30%</h6>
                                                                        </div>
                                                                    </div>
                                                                    <div class="progress progress-md">
                                                                        <div class="progress-bar" data-progress="1.30"></div>
                                                                    </div>
                                                                </div>
                                                                <div class="progress-wrap">
                                                                    <div class="progress-text">
                                                                        <div class="progress-label">
                                                                            <h6>X.NMSA.RDY.1234</h6>
                                                                            <span>
                                                                                <em class="ni ni-user mr-1"></em>
                                                                                Elmasalafi - <span class="badge badge-outline-secondary text-secondary">Shift 2</span>
                                                                            </span>
                                                                        </div>
                                                                        <div class="progress-amount">
                                                                            <span class="badge badge-outline-secondary text-secondary my-2">{{ date('l, d F Y') }}</span>
                                                                            <h6 class="text-right">2.50%</h6>
                                                                        </div>
                                                                    </div>
                                                                    <div class="progress progress-md">
                                                                        <div class="progress-bar" data-progress="2.50"></div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @include('layouts.footer')
        </div>
    </div>
@endsection

@section('script')
    <script src="{{ asset('lib/js/dashlite-dashboard/charts/gd-default.min.js') }}"></script>
    <script src="{{ asset('lib/js/dashlite-dashboard/charts/chart-ecommerce.min.js?ver=2.9.1') }}"></script>
    <script src="https://cdn.datatables.net/1.12.1/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.12.1/js/dataTables.bootstrap4.min.js"></script>
    <script>
        $(document).ready(function() {
            $.ajaxSetup({
                headers: {
                    'csrftoken': '{{ csrf_token() }}'
                }
            });
            var token = '{{ Session::token() }}';
            var table = $('.table-production').DataTable({
                autoWidth: true,
                processing: true,
                serverSide: true,
                ajax: '{{ route('all-production-home') }}',
                columns: [{
                        data: 'label',
                        name: 'labels.label',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'line',
                        name: 'share_lines.line',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'leader',
                        name: 'user_leader',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'shift',
                        name: 'share_lines.shift',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'supervisor',
                        name: 'user_supervisor',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'keterangan',
                        name: 'created_by',
                        orderable: true,
                        searchable: false
                    },
                    {
                        data: 'action',
                        name: 'action',
                        orderable: false,
                        searchable: false
                    }
                ]
            });
            var table_raw = $('.table-raw').DataTable({
                autoWidth: true,
                processing: true,
                serverSide: true,

            });
            var table_finish = $('.table-fg').DataTable({
                autoWidth: true,
                processing: true,
                serverSide: true,

            });

        });

        var Lowl = $("#owl-demo");
        Lowl.owlCarousel({
            items: 1, //10 items above 1000px browser width
            itemsDesktop: [1000, 2], //5 items between 1000px and 901px
            itemsDesktopSmall: [991, 2], // 3 items betweem 900px and 601px
            itemsTablet: [600, 2], //2 items between 600 and 0;
            //  itemsMobile : false , // itemsMobile disabled - inherit from itemsTablet option
            dots: true,
            stagePadding: Number, //stagePadding: 50,
            loop: false,
            margin: 30,
            pagination: true,
            margin: 15,
            nav: true,
            navText: [
                '<div class="customNavigation prev_next"><a class="prev text-left float-left"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-chevron-left"><polyline points="15 18 9 12 15 6"></polyline></svg></a></div>',
                '<div class="customNavigation prev_next"><a class="next text-right float-right"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-chevron-right"> <polyline points="9 18 15 12 9 6"></polyline> </svg> </a></div>'
            ],
        });
        var Lowl = $("#owl-raw");
        Lowl.owlCarousel({
            items: 1, //10 items above 1000px browser width
            itemsDesktop: [1000, 2], //5 items between 1000px and 901px
            itemsDesktopSmall: [991, 2], // 3 items betweem 900px and 601px
            itemsTablet: [600, 2], //2 items between 600 and 0;
            //  itemsMobile : false , // itemsMobile disabled - inherit from itemsTablet option
            dots: true,
            stagePadding: Number, //stagePadding: 50,
            loop: false,
            margin: 30,
            pagination: true,
            margin: 15,
            nav: true,
            navText: [
                '<div class="customNavigation prev_next"><a class="prev text-left float-left"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-chevron-left"><polyline points="15 18 9 12 15 6"></polyline></svg></a></div>',
                '<div class="customNavigation prev_next"><a class="next text-right float-right"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-chevron-right"> <polyline points="9 18 15 12 9 6"></polyline> </svg> </a></div>'
            ],
        });
        var Lowl = $("#owl-finish");
        Lowl.owlCarousel({
            items: 1, //10 items above 1000px browser width
            itemsDesktop: [1000, 2], //5 items between 1000px and 901px
            itemsDesktopSmall: [991, 2], // 3 items betweem 900px and 601px
            itemsTablet: [600, 2], //2 items between 600 and 0;
            //  itemsMobile : false , // itemsMobile disabled - inherit from itemsTablet option
            dots: true,
            stagePadding: Number, //stagePadding: 50,
            loop: false,
            margin: 30,
            pagination: true,
            margin: 15,
            nav: true,
            navText: [
                '<div class="customNavigation prev_next"><a class="prev text-left float-left"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-chevron-left"><polyline points="15 18 9 12 15 6"></polyline></svg></a></div>',
                '<div class="customNavigation prev_next"><a class="next text-right float-right"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-chevron-right"> <polyline points="9 18 15 12 9 6"></polyline> </svg> </a></div>'
            ],
        });
        var Lowl = $("#owl-demo2");
        Lowl.owlCarousel({
            items: 1, //10 items above 1000px browser width
            itemsDesktop: [1000, 2], //5 items between 1000px and 901px
            itemsDesktopSmall: [991, 2], // 3 items betweem 900px and 601px
            itemsTablet: [600, 2], //2 items between 600 and 0;
            //  itemsMobile : false , // itemsMobile disabled - inherit from itemsTablet option
            dots: true,
            stagePadding: Number, //stagePadding: 50,
            loop: false,
            margin: 30,
            pagination: true,
            margin: 15,
            nav: true,
            navText: [
                '<div class="customNavigation prev_next"><a class="prev text-left float-left"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-chevron-left"><polyline points="15 18 9 12 15 6"></polyline></svg></a></div>',
                '<div class="customNavigation prev_next"><a class="next text-right float-right"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-chevron-right"> <polyline points="9 18 15 12 9 6"></polyline> </svg> </a></div>'
            ],
        });
    </script>
@endsection
