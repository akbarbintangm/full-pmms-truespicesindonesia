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
    <link href="https://cdn.datatables.net/1.12.1/css/dataTables.bootstrap4.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/datetime/1.3.0/css/dataTables.dateTime.min.css" rel="stylesheet">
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
                                            <a class="btn btn-icon btn-trigger toggle-expand mr-n1" data-target="pageMenu" href="#"><em class="icon ni ni-more-v"></em></a>
                                            <div class="toggle-expand-content" data-content="pageMenu">
                                                <ul class="nk-block-tools g-3">
                                                    <li>
                                                        <div class="drodown">
                                                            <a class="dropdown-toggle btn btn-white btn-dim btn-outline-light" data-toggle="dropdown" href="#"><em class="d-none d-sm-inline icon ni ni-calender-date"></em><span><span class="d-none d-md-inline">{{ date('l, d F Y') }}</span></a>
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
                                    <div class="alert alert-dismissible fade show alert-danger alert-block shadow-sm" data-alerts=”alerts” data-dismiss="alert" data-fade=”5000″ role="alert">
                                        <strong>Error!</strong> {{ $message }}
                                        <button class="close" data-dismiss="alert" type="button"></button>
                                    </div>
                                @enderror
                                @if ($message = Session::get('success'))
                                    <div class="alert alert-dismissible fade show alert-success alert-block shadow-sm" data-alerts=”alerts” data-dismiss="alert" data-fade=”5000″ role="alert">
                                        <strong>Berhasil!</strong> {{ $message }}
                                        <button class="close" data-dismiss="alert" type="button"></button>
                                    </div>
                                @endif
                                @if ($message = Session::get('warning'))
                                    <div class="alert alert-dismissible fade show alert-warning alert-block shadow-sm" data-alerts=”alerts” data-dismiss="alert" data-fade=”5000″ role="alert">
                                        <strong>Perhatian!</strong> {{ $message }}
                                        <button class="close" data-dismiss="alert" type="button"></button>
                                    </div>
                                @endif
                                @if ($message = Session::get('info'))
                                    <div class="alert alert-dismissible fade show alert-info alert-block shadow-sm" data-alerts=”alerts” data-dismiss="alert" data-fade=”5000″ role="alert">
                                        <strong>Info!</strong> {{ $message }}
                                        <button class="close" data-dismiss="alert" type="button"></button>
                                    </div>
                                @endif
                                @if ($message = Session::get('danger'))
                                    <div class="alert alert-dismissible fade show alert-danger alert-block shadow-sm" data-alerts=”alerts” data-dismiss="alert" data-fade=”5000″ role="alert">
                                        <strong>Gagal!</strong> {{ $message }}
                                        <button class="close" data-dismiss="alert" type="button"></button>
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
                                                        <a class="nav-link" data-toggle="tab" href="#penyusutan"><em class="ni ni-alert mr-1"></em> Penyusutan (2)</a>
                                                    </li>
                                                </ul>
                                            </div>
                                            <div class="col-md-12">
                                                <div class="tab-content">
                                                    <div class="tab-pane active" id="stock-opname" role="tabpanel">
                                                        <div class="row">
                                                            <div class="col-lg-8 col-sm-12">
                                                                <ul class="nav nav-tabs">
                                                                    <li class="nav-item">
                                                                        <a class="nav-link active" data-toggle="tab" href="#raw-materials">Raw Materials (X)</a>
                                                                    </li>
                                                                    <li class="nav-item">
                                                                        <a class="nav-link today" data-toggle="tab" href="#finish-goods">Finish Goods (Y)</a>
                                                                    </li>
                                                                </ul>
                                                            </div>
                                                            <div class="col-lg-4 col-sm-12 text-sm-center pt-3 text-right">
                                                                <button class="btn btn-secondary w-100 text-center" data-target="#print-stock-opname" data-toggle="modal"><em class="ni ni-printer mr-1"></em>Export Laporan Stock Opname</button>
                                                            </div>
                                                        </div>
                                                        <div class="tab-content">
                                                            <div class="tab-pane active" id="raw-materials" role="tabpanel">
                                                                <div class="">
                                                                    <div class="">
                                                                        <div class="text-lg-left text-center">
                                                                            <h4 class="mt-4 mb-2">Stok Bahan Baku (X)</h4>
                                                                        </div>
                                                                        <div class="owl-carousel owl-theme" id="owl-raw">
                                                                            <div class="item item-owl-raw">
                                                                                <div class="img-box">
                                                                                    <div class="card card-bordered h-100">
                                                                                        <div class="card-inner">
                                                                                            <div class="card-title-group g-2 pb-3">
                                                                                                <div class="card-title card-title-sm">
                                                                                                    {{-- <h5>{{ $rawCarousel->kode_bahan_baku }} - {{ $rawCarousel->nama_bahan_baku }}</h5> --}}
                                                                                                </div>
                                                                                                <div class="card-tools d-none d-sm-block shrink-0">
                                                                                                    <ul class="nav nav-switch-s2 nav-tabs bg-white">
                                                                                                        <li class="nav-item">
                                                                                                            <a class="nav-link card-date">
                                                                                                                {{-- {{ date('l, d F Y', strtotime($rawCarousel->created_at)) }} --}}
                                                                                                            </a>
                                                                                                        </li>
                                                                                                    </ul>
                                                                                                </div>
                                                                                            </div>
                                                                                            <div class="analytic-ov">
                                                                                                <div class="analytic-data-group analytic-ov-group g-3">
                                                                                                    <div class="analytic-data analytic-ov-data">
                                                                                                        <div class="title"><em class="icon ni ni-card-view mr-1"></em>Stock Akhir Netto</div>
                                                                                                        <div class="amount card-amount">{{-- {{ $rawCarousel->total_netto != 0 ? $rawCarousel->total_netto : 0 }}Kg --}}</div>
                                                                                                    </div>
                                                                                                </div>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                            <div class="item item-owl-raw">
                                                                                <div class="img-box">
                                                                                    <div class="card card-bordered h-100">
                                                                                        <div class="card-inner">
                                                                                            <div class="card-title-group g-2 pb-3">
                                                                                                <div class="card-title card-title-sm">
                                                                                                    {{-- <h5>{{ $rawCarousel->kode_bahan_baku }} - {{ $rawCarousel->nama_bahan_baku }}</h5> --}}
                                                                                                </div>
                                                                                                <div class="card-tools d-none d-sm-block shrink-0">
                                                                                                    <ul class="nav nav-switch-s2 nav-tabs bg-white">
                                                                                                        <li class="nav-item">
                                                                                                            <a class="nav-link card-date">
                                                                                                                {{-- {{ date('l, d F Y', strtotime($rawCarousel->created_at)) }} --}}
                                                                                                            </a>
                                                                                                        </li>
                                                                                                    </ul>
                                                                                                </div>
                                                                                            </div>
                                                                                            <div class="analytic-ov">
                                                                                                <div class="analytic-data-group analytic-ov-group g-3">
                                                                                                    <div class="analytic-data analytic-ov-data">
                                                                                                        <div class="title"><em class="icon ni ni-card-view mr-1"></em>Stock Akhir Netto</div>
                                                                                                        <div class="amount card-amount">{{-- {{ $rawCarousel->total_netto != 0 ? $rawCarousel->total_netto : 0 }}Kg --}}</div>
                                                                                                    </div>
                                                                                                </div>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="card card-preview">
                                                                        <div class="card-inner">
                                                                            <div class="row my-2">
                                                                                <div class="col-lg-5">
                                                                                    <div class="form-group">
                                                                                        <input class="form-control" id="product-raw" placeholder="Cari Raw Materials.." type="text">
                                                                                    </div>
                                                                                </div>
                                                                                <div class="col-lg-5">
                                                                                    <div class="form-group">
                                                                                        <div class="form-control-wrap">
                                                                                            <div class="input-daterange date-picker-range input-group">
                                                                                                <input class="form-control" id="min-date-raw" type="text" />
                                                                                                <div class="input-group-addon">TO</div>
                                                                                                <input class="form-control" id="max-date-raw" type="text" />
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="col-lg-2 text-right">
                                                                                    <button class="btn btn-primary btn-search-raw btn-md w-100"><em class="ni ni-search mr-1"></em> Search</button>
                                                                                </div>
                                                                            </div>
                                                                            <table class="table-raw w-100 table-responsive-lg table-responsive-sm table">
                                                                                <thead>
                                                                                    <tr>
                                                                                        <th>No.</th>
                                                                                        <th>Tanggal</th>
                                                                                        <th>Raw Materials</th>
                                                                                        <th>Stok Akhir Netto (Kg)</th>
                                                                                    </tr>
                                                                                </thead>
                                                                                <tbody></tbody>
                                                                            </table>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="tab-pane" id="finish-goods" role="tabpanel">
                                                                <div class="">
                                                                    <div class="">
                                                                        <div class="text-lg-left text-center">
                                                                            <h4 class="mt-4 mb-2">Stok Finish Goods (Y)</h4>
                                                                        </div>
                                                                        <div class="owl-carousel owl-theme" id="owl-finish">
                                                                            @if (empty($productivityCarousel))
                                                                                <div class="item">
                                                                                    <div class="img-box">
                                                                                        <div class="card card-bordered h-100">
                                                                                            <div class="card-inner">
                                                                                                <div class="card-title-group g-2 pb-3">
                                                                                                    <div class="card-title card-title-sm mx-auto">
                                                                                                        <img alt="" class="img-fluid p-3" src="{{ asset('lib/images/empty.svg') }}" width="50">
                                                                                                        <h5 class="text-center">Belum Ada Aktivitas
                                                                                                        </h5>
                                                                                                    </div>
                                                                                                </div>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            @else
                                                                                @foreach ($finishCarousel as $finishCarousel)
                                                                                    <div class="item">
                                                                                        <div class="img-box">
                                                                                            <div class="card card-bordered h-100">
                                                                                                <div class="card-inner">
                                                                                                    <div class="card-title-group g-2 pb-3">
                                                                                                        <div class="card-title card-title-sm">
                                                                                                            <h5>{{ $finishCarousel->kode_bahan_baku }} - {{ $finishCarousel->nama_bahan_baku }}</h5>
                                                                                                        </div>
                                                                                                        <div class="card-tools d-none d-sm-block shrink-0">
                                                                                                            <ul class="nav nav-switch-s2 nav-tabs bg-white">
                                                                                                                <li class="nav-item">
                                                                                                                    <a class="nav-link">
                                                                                                                        {{ date('l, d F Y', strtotime($finishCarousel->created_at)) }}
                                                                                                                    </a>
                                                                                                                </li>
                                                                                                            </ul>
                                                                                                        </div>
                                                                                                    </div>
                                                                                                    <div class="analytic-ov">
                                                                                                        <div class="analytic-data-group analytic-ov-group g-3">
                                                                                                            <div class="analytic-data analytic-ov-data">
                                                                                                                <div class="title"><em class="icon ni ni-card-view mr-1"></em>Stock Akhir Netto</div>
                                                                                                                <div class="amount">
                                                                                                                    {{ $finishCarousel->total_netto != 0 ? $finishCarousel->total_netto : 0 }}
                                                                                                                    Kg</div>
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
                                                                    <div class="card card-preview">
                                                                        <div class="card-inner table-responsive-xl">
                                                                            <div class="row my-2">
                                                                                <div class="col-lg-5">
                                                                                    <div class="form-group">
                                                                                        <input class="form-control" id="product-finish" placeholder="Cari Finish Goods.." type="text">
                                                                                    </div>
                                                                                </div>
                                                                                <div class="col-lg-5">
                                                                                    <div class="form-group">
                                                                                        <div class="form-control-wrap">
                                                                                            <div class="input-daterange date-picker-range input-group">
                                                                                                <input class="form-control" id="date-min-finish" type="text" />
                                                                                                <div class="input-group-addon">TO</div>
                                                                                                <input class="form-control" id="date-max-finish" type="text" />
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="col-lg-2 text-right">
                                                                                    <button class="btn btn-primary btn-search-finish btn-md w-100"><em class="ni ni-search mr-1"></em> Search</button>
                                                                                </div>
                                                                            </div>
                                                                            <table class="table-finish table-fg table-responsive-lg table-responsive-sm w-100 table">
                                                                                <thead>
                                                                                    <tr>
                                                                                        <th>No.</th>
                                                                                        <th>Tanggal</th>
                                                                                        <th>Finish Goods</th>
                                                                                        <th>Stok Akhir Netto (Kg)</th>
                                                                                    </tr>
                                                                                </thead>
                                                                                <tbody></tbody>
                                                                            </table>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="tab-pane" id="incoming" role="tabpanel">
                                                        <div class="">
                                                            <div class="">
                                                                <h4 class="mb-2">Incoming Bahan Baku</h4>
                                                                <div class="owl-carousel owl-theme" id="owl-demo">
                                                                    @if (empty($checkIncomingCarousel))
                                                                        <div class="item">
                                                                            <div class="img-box">
                                                                                <div class="card card-bordered h-100">
                                                                                    <div class="card-inner">
                                                                                        <div class="card-title-group g-2 pb-3">
                                                                                            <div class="card-title card-title-sm mx-auto">
                                                                                                <img alt="" class="img-fluid p-3" src="{{ asset('lib/images/empty.svg') }}" width="50">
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
                                                        <div class="">
                                                            <div class="">
                                                                <h4 class="mb-2">Produktivitas</h4>
                                                                <div class="owl-carousel owl-theme" id="owl-demo2">
                                                                    @if (empty($checkProductivityCarousel))
                                                                        <div class="item">
                                                                            <div class="img-box">
                                                                                <div class="card card-bordered h-100">
                                                                                    <div class="card-inner">
                                                                                        <div class="card-title-group g-2 pb-3">
                                                                                            <div class="card-title card-title-sm mx-auto">
                                                                                                <img alt="" class="img-fluid p-3" src="{{ asset('lib/images/empty.svg') }}" width="50">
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
                                                                                                            Karung<span><button class="view-productivity btn btn-primary btn-sm ml-2" data-id-label="{{ $productivityCarousel->id_label }}" data-id-production="{{ $productivityCarousel->id_production }}" data-id="{{ $productivityCarousel->id }}" data-target="#view-table" data-toggle="modal"><em class="icon ni ni-search"></em></button></span>
                                                                                                        </div>
                                                                                                    </div>
                                                                                                    <div class="analytic-data analytic-ov-data">
                                                                                                        <div class="title"><em class="icon ni ni-na mr-1"></em>Total
                                                                                                            Berat Reject (Z)</div>
                                                                                                        <div class="amount"><span class="text-danger">{{ $productivityCarousel->total_reject }}</span>
                                                                                                            Karung
                                                                                                            <span><button class="view-productivity btn btn-primary btn-sm ml-2" data-id-label="{{ $productivityCarousel->id_label }}" data-id-production="{{ $productivityCarousel->id_production }}" data-id="{{ $productivityCarousel->id }}" data-target="#view-table" data-toggle="modal"><em class="icon ni ni-search"></em></button></span>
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
                                                                <div class="card-title w-100">
                                                                    <div class="row">
                                                                        <div class="col-lg-10 col-10">
                                                                            <h4 class="title">Susut Harian Produksi</h4>
                                                                            <p>Daftar Susut Harian Produksi Diatas 1%.</p>
                                                                        </div>
                                                                        <div class="col-lg-2 col-2 text-right">
                                                                            <button class="btn btn-white btn-sm d-lg-block d-sm-none d-none">
                                                                                <em class="ni ni-undo mr-1"></em>Reload
                                                                            </button>
                                                                            <button class="btn btn-white btn-sm d-lg-none d-sm-block d-block">
                                                                                <h5><em class="ni ni-undo"></em></h5>
                                                                            </button>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="progress-list gy-5">
                                                                <div class="progress-wrap">
                                                                    <div class="progress-text">
                                                                        <div class="progress-label">
                                                                            <h6>X.NMSA.ELM.9999</h6>
                                                                            <span>
                                                                                <em class="ni ni-user mr-1"></em>
                                                                                Enrico Reky - <span class="badge badge-outline-secondary text-secondary">Shift 1</span>
                                                                            </span> <br>
                                                                            <small class="text-secondary my-2"><em class="ni ni-calendar mr-1"></em> {{ date('D, d M Y - H:i:s') }} WIB</s>
                                                                        </div>
                                                                        <div class="progress-amount">
                                                                            <h5 class="text-right">1.30%</h5>
                                                                        </div>
                                                                    </div>
                                                                    <div class="row">
                                                                        <div class="col-lg-10 col-12">
                                                                            <div class="progress progress-md mt-lg-3 mb-3">
                                                                                <div class="progress-bar" data-progress="1.30"></div>
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-lg-2 col-12 text-right">
                                                                            <button class="btn btn-secondary btn-sm w-100 text-center"><em class="ni ni-printer mr-1"></em>Export</button>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="progress-wrap">
                                                                    <div class="progress-text">
                                                                        <div class="progress-label">
                                                                            <h6>X.NMSA.RDY.1234</h6>
                                                                            <span>
                                                                                <em class="ni ni-user mr-1"></em>
                                                                                Elmasalafi - <span class="badge badge-outline-secondary text-secondary">Shift 2</span>
                                                                            </span> <br>
                                                                            <small class="text-secondary my-2"><em class="ni ni-calendar mr-1"></em> {{ date('D, d M Y - H:i:s') }} WIB</s>
                                                                        </div>
                                                                        <div class="progress-amount">
                                                                            <h5 class="text-right">2.50%</h5>
                                                                        </div>
                                                                    </div>
                                                                    <div class="row">
                                                                        <div class="col-lg-10 col-12">
                                                                            <div class="progress progress-md mt-lg-3 mb-3">
                                                                                <div class="progress-bar" data-progress="2.50"></div>
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-lg-2 col-12 text-right">
                                                                            <button class="btn btn-secondary btn-sm w-100 text-center"><em class="ni ni-printer mr-1"></em>Export</button>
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
            </div>
            @include('layouts.footer')
        </div>
    </div>

    <div class="modal fade" id="print-stock-opname">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Laporan Stok Opname</h5>
                    <button aria-label="Close" class="close button-close-modal" data-dismiss="modal">
                        <em class="icon ni ni-cross"></em>
                    </button>
                </div>
                <div class="modal-body">
                    <form class="form-validate is-alter">
                        <div class="form-group">
                            <div class="form-control-wrap">
                                <div class="form-group">
                                    <label class="form-label" for="">Tanggal Produksi</label>
                                    <div class="form-control-wrap">
                                        <div class="form-icon form-icon-left">
                                            <em class="icon ni ni-calendar"></em>
                                        </div>
                                        <input class="form-control date-picker date-stock" data-date-format="dd-mm-yyyy" type="text">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row text-right">
                            <div class="col"></div>
                            <div class="col"></div>
                            <div class="col">
                                <div class="form-group mt-3 text-right">
                                    <button class="button-print-shipment btn btn-lg btn-success" type="submit"><em class="icon ni ni-file-xls mr-2"></em>Excel</button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer bg-light">
                    <p class="text-left">&copy; 2019 TruSpices Indonesia. All Rights Reserved.</p>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('script')
    <script src="{{ asset('lib/js/dashlite-dashboard/charts/gd-default.min.js') }}"></script>
    <script src="{{ asset('lib/js/dashlite-dashboard/charts/chart-ecommerce.min.js?ver=2.9.1') }}"></script>
    <script src="https://cdn.datatables.net/1.12.1/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.12.1/js/dataTables.bootstrap4.min.js"></script>
    <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.29.2/moment.min.js"></script>
    <script type="text/javascript" src="https://cdn.datatables.net/datetime/1.3.0/js/dataTables.dateTime.min.js"></script>
    <script>
        function reloadCarouselRaw(data) {
            $.ajaxSetup({
                headers: {
                    'csrftoken': '{{ csrf_token() }}'
                }
            });
            var token = '{{ Session::token() }}';
            var url = '{{ route('all-raw-carousel-home') }}';
            $.ajax({
                url: url,
                method: 'GET',
                _token: token,
                data: {},
                async: true,
                dataType: 'json',
                beforeSend: function() {
                    // disini di isi untuk remove semua elemen sebelum meminta diserver, biar ga ketumpuk sama data lawas, karena di dashboard auto-reload setiap 2 menit sekali
                    // atau juga bisa nge create elemen div div nya disini
                },
                success: function(data) {
                    $.each(data, function(index, item) {
                        // item.index Untuk ID setiap class/id attr
                        // item.code_raw - item.name_raw Untuk judul Carousel
                        // item.created Untuk tanggal Carousel
                        // item.last_netto Untuk berat netto Carousel
                        // hapus semua komen ini jika sudah dicoding
                    });
                },
                error: function(data, xhr, status, error) {
                    //errorMessageToast();
                    //error.play();
                    //clearconsole();
                }
            });
            return true;
        }

        function reloadTableRaw(productName, dateMin, dateMax) {
            $.ajaxSetup({
                headers: {
                    'csrftoken': '{{ csrf_token() }}'
                }
            });
            var token = '{{ Session::token() }}';
            var url = '{{ route('all-raw-home') }}';
            $.ajax({
                url: url,
                method: 'GET',
                _token: token,
                data: {
                    product: productName,
                    date_min: dateMin,
                    date_max: dateMax
                },
                async: true,
                dataType: 'json',
                beforeSend: function() {
                    // var table_raw = $('.table-raw').DataTable();
                    // table_raw.destroy();
                },
                success: function(data) {
                    var table_raw = $('.table-raw').DataTable({
                        "bDestroy": true,
                        autoWidth: true,
                        processing: true,
                        data: data,
                        columns: [{
                                data: 'DT_RowIndex',
                                name: 'DT_RowIndex',
                                orderable: false,
                                searchable: false
                            },
                            {
                                data: 'date',
                                name: 'date',
                                orderable: true,
                                searchable: true
                            },
                            {
                                data: 'raw',
                                name: 'raw',
                                orderable: true,
                                searchable: true
                            },
                            {
                                data: 'last_netto',
                                name: 'last_netto',
                                orderable: true,
                                searchable: true
                            }
                        ]
                    });
                },
                error: function(data, xhr, status, error) {
                    //errorMessageToast();
                    //error.play();
                    //clearconsole();
                }
            });
            return true;
        }

        function reloadCarouselFinish(data) {
            $.ajaxSetup({
                headers: {
                    'csrftoken': '{{ csrf_token() }}'
                }
            });
            var token = '{{ Session::token() }}';
            var url = '{{ route('all-finish-carousel-home') }}';
            $.ajax({
                url: url,
                method: 'GET',
                _token: token,
                data: {},
                async: true,
                dataType: 'json',
                beforeSend: function() {
                    // disini di isi untuk remove semua elemen sebelum meminta diserver, biar ga ketumpuk sama data lawas, karena di dashboard auto-reload setiap 2 menit sekali
                    // atau juga bisa nge create elemen div div nya disini
                },
                success: function(data) {
                    $.each(data, function(index, item) {
                        // item.index Untuk ID setiap class/id attr
                        // item.code_raw - item.name_raw Untuk judul Carousel
                        // item.created Untuk tanggal Carousel
                        // item.last_netto Untuk berat netto Carousel
                        // hapus semua komen ini jika sudah dicoding
                    });
                },
                error: function(data, xhr, status, error) {
                    //errorMessageToast();
                    //error.play();
                    //clearconsole();
                }
            });
            return true;
        }

        function reloadTableFinishY(productName, dateMin, dateMax) {
            $.ajaxSetup({
                headers: {
                    'csrftoken': '{{ csrf_token() }}'
                }
            });
            var token = '{{ Session::token() }}';
            var url = '{{ route('all-finish-home') }}';
            $.ajax({
                url: url,
                method: 'GET',
                _token: token,
                data: {
                    product: productName,
                    date_min: dateMin,
                    date_max: dateMax
                },
                async: true,
                dataType: 'json',
                beforeSend: function() {
                    // var table_finish = $('.table-finish').DataTable();
                    // table_finish.destroy();
                },
                success: function(data) {
                    var table_finish = $('.table-finish').DataTable({
                        "bDestroy": true,
                        autoWidth: true,
                        processing: true,
                        data: data,
                        ajax: '{{ route('all-finish-home') }}',
                        columns: [{
                                data: 'DT_RowIndex',
                                name: 'DT_RowIndex',
                                orderable: false,
                                searchable: false
                            }, {
                                data: 'date',
                                name: 'date',
                                orderable: true,
                                searchable: true
                            },
                            {
                                data: 'raw',
                                name: 'raw',
                                orderable: true,
                                searchable: true
                            },
                            {
                                data: 'last_netto',
                                name: 'last_netto',
                                orderable: true,
                                searchable: true
                            }
                        ]
                    });
                },
                error: function(data, xhr, status, error) {
                    //errorMessageToast();
                    //error.play();
                    //clearconsole();
                }
            });
            return true;
        }

        function reloadShrinkProduction(data) {
            $.ajaxSetup({
                headers: {
                    'csrftoken': '{{ csrf_token() }}'
                }
            });
            var token = '{{ Session::token() }}';
            var url = '{{ route('all-shrink-production-home') }}';
            $.ajax({
                url: url,
                method: 'GET',
                _token: token,
                data: {},
                async: true,
                dataType: 'json',
                beforeSend: function() {
                    // disini di isi untuk remove semua elemen sebelum meminta diserver, biar ga ketumpuk sama data lawas, karena di dashboard auto-reload setiap 2 menit sekali
                    // atau juga bisa nge create elemen div div nya disini
                },
                success: function(data) {
                    $.each(data, function(index, item) {
                        // item.code Untuk icon peringatan di judul tab Penyusutan
                        // item.count Untuk total di judul tab Penyusutan
                        // item.index Untuk ID setiap class/id attr
                        // item.code_raw - item.name_raw(opsional) Untuk judul
                        // item.created_by Untuk nama user
                        // item.shift Untuk shift user
                        // item.created_at Untuk tanggal dibuat
                        // item.percent Untuk persentase
                        // item.id_label, item.id_production, item.id_shift, item.id_supervisor ditaruh di button print export summary dengan contoh: data-id-label="+item.id_label+", data-id-production="+item.id_production+", dst.
                        // rumus progress-bar (width): 100/item.percent
                        // hapus semua komen ini jika sudah dicoding
                    });
                },
                error: function(data, xhr, status, error) {
                    //errorMessageToast();
                    //error.play();
                    //clearconsole();
                }
            });
            return true;
        }
        $(document).ready(function() {
            $.ajaxSetup({
                headers: {
                    'csrftoken': '{{ csrf_token() }}'
                }
            });
            var token = '{{ Session::token() }}';
            // diaktifkan ketika sudah ready aja
            /* setInterval(function() {
                $('.table-production').DataTable().ajax.reload(null, false);
                reloadTableRaw(null, null, null);
                reloadTableFinishY(null, null, null);
                reloadCarouselRaw();
                reloadCarouselFinish();
                reloadShrinkProduction();
            }, 120000); */
            reloadTableRaw(null, null, null);
            reloadTableFinishY(null, null, null);
            reloadCarouselRaw();
            reloadCarouselFinish();
            reloadShrinkProduction();
            $(document).on('click', '.btn-search-raw', function(e) {
                e.preventDefault();
                var min_date = $('#min-date-raw').val();
                var max_date = $('#max-date-raw').val();
                var product = $('#product-raw').val();
                reloadTableRaw(product, min_date, max_date);
            });
            $(document).on('click', '.btn-search-finish', function(e) {
                e.preventDefault();
                var min_date = $('#min-date-finish').val();
                var max_date = $('#max-date-finish').val();
                var product = $('#product-finish').val();
                reloadTableFinishY(product, min_date, max_date);
            });
            var table_production = $('.table-production').DataTable({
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
            $(document).on('click', '.btn-print-stok-opname', function(e) {
                e.preventDefault();
                var date = $('.date-stock').val();
                var url = '{{ route('stock-opname-report') }}?date=:date';
                url = url.replace(':date', date);
                location.href = url;
                $('.button-close-modal').trigger('click');
                $('.table-production').DataTable().ajax.reload(null, false);
                reloadTableRaw(null, null, null);
                reloadTableY(null, null, null);
                Swal.fire({
                    position: 'top-end',
                    icon: 'success',
                    title: 'Print Report Berhasil',
                    showConfirmButton: false,
                    timer: 3000,
                    toast: true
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
                itemsMobile: [390, 1], // itemsMobile disabled - inherit from itemsTablet option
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
                itemsMobile: [390, 1], // itemsMobile disabled - inherit from itemsTablet option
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
        });
    </script>
@endsection
