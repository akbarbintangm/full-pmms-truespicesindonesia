@extends('layouts.app')

@section('title-page')
    Racking
@endsection

@section('body')
    ui-rounder npc-default has-sidebar
@endsection

@section('wip-menu-item')
    active current-page
@endsection
@section('wip-menu-content')
    menu-active
@endsection
@section('wip-menu')
    active
@endsection
@section('wip-data-menu-item')
@endsection
@section('rk-menu-item')
    active current-page
@endsection

@section('meta-link')
    <link href="https://cdn.datatables.net/1.12.1/css/dataTables.bootstrap4.min.css" rel="stylesheet">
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
                                        <h3 class="nk-block-title page-title">Data Racking</h3>
                                        <div class="nk-block-des text-soft">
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
                                                    <li class="nk-block-tools-opt">
                                                        <button class="btn btn-primary" data-target="#modal-add" data-toggle="modal" type="button"><em class="icon ni ni-plus-c"></em><span>Buat Form</span></button>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="nk-block">
                                <div class="row g-gs">
                                    <div class="col-xxl-4 col-sm-4">
                                        <div class="card">
                                            <div class="nk-ecwg nk-ecwg6">
                                                <div class="card-inner">
                                                    <div class="card-title-group">
                                                        <div class="card-title">
                                                            <h6 class="title">Total Pallet Racking</h6>
                                                        </div>
                                                    </div>
                                                    <div class="data">
                                                        <div class="data-group">
                                                            <div class="amount count-total-racking">0</div>
                                                            <div class="nk-ecwg6-ck">
                                                                <canvas class="ecommerce-line-chart-s3" id="todayOrders"></canvas>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-xxl-4 col-sm-4">
                                        <div class="card">
                                            <div class="nk-ecwg nk-ecwg6">
                                                <div class="card-inner">
                                                    <div class="card-title-group">
                                                        <div class="card-title">
                                                            <h6 class="title">Total Keseluruhan Karung</h6>
                                                        </div>
                                                    </div>
                                                    <div class="data">
                                                        <div class="data-group">
                                                            <div class="amount count-total-sack-racking">0</div>
                                                            <div class="nk-ecwg6-ck">
                                                                <canvas class="ecommerce-line-chart-s3" id="todayOrders"></canvas>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-xxl-4 col-sm-4">
                                        <div class="card">
                                            <div class="nk-ecwg nk-ecwg6">
                                                <div class="card-inner">
                                                    <div class="card-title-group">
                                                        <div class="card-title">
                                                            <h6 class="title">Total Berat Keseluruhan (Kg)</h6>
                                                        </div>
                                                    </div>
                                                    <div class="data">
                                                        <div class="data-group">
                                                            <div class="amount count-total-weight-racking">0</div>
                                                            <div class="nk-ecwg6-ck">
                                                                <canvas class="ecommerce-line-chart-s3" id="todayOrders"></canvas>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-xl-12">
                                        <div class="container">
                                            <h4 class="mb-2">Finish Good On Rack</h4>
                                            <div class="owl-carousel owl-theme" id="owl-demo2">
                                                <div class="item">
                                                    <div class="img-box">
                                                        <div class="card card-bordered h-100">
                                                            <div class="card-inner">
                                                                <div class="card-title-group g-2 pb-3">
                                                                    <div class="card-title card-title-sm">
                                                                        <h3>Y.NMAB.ELM.9999</h3>
                                                                        <div class="row">
                                                                            <span class="ml-3">
                                                                                <h6><em class="icon ni ni-bag mr-2"></em>
                                                                                    NMAB
                                                                                    -
                                                                                    Nutmeg AB
                                                                                </h6>
                                                                            </span>
                                                                            <span class="mx-5">
                                                                                <h6><em class="icon ni ni-users mr-2"></em>
                                                                                    HMD
                                                                                    -
                                                                                    Haji Mud
                                                                                </h6>
                                                                            </span>
                                                                        </div>
                                                                    </div>
                                                                    <div class="card-tools d-none d-sm-block shrink-0">
                                                                        <ul class="nav nav-switch-s2 nav-tabs bg-white">
                                                                            <li class="nav-item">
                                                                                <a class="nav-link">
                                                                                    {{ date('d F Y') }}
                                                                                    -
                                                                                    {{ date('d F Y') }}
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
                                                                                120
                                                                                Karung</div>
                                                                        </div>
                                                                        <div class="analytic-data analytic-ov-data">
                                                                            <div class="title"><em class="icon ni ni-card-view mr-1"></em>Total
                                                                                Berat Aktual</div>
                                                                            <div class="amount">
                                                                                140
                                                                                Kg</div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="item">
                                                    <div class="img-box">
                                                        <div class="card card-bordered h-100">
                                                            <div class="card-inner">
                                                                <div class="card-title-group g-2 pb-3">
                                                                    <div class="card-title card-title-sm">
                                                                        <h3>Y.NMAB.ELM.9999</h3>
                                                                        <div class="row">
                                                                            <span class="ml-3">
                                                                                <h6><em class="icon ni ni-bag mr-2"></em>
                                                                                    NMAB
                                                                                    -
                                                                                    Nutmeg AB
                                                                                </h6>
                                                                            </span>
                                                                            <span class="mx-5">
                                                                                <h6><em class="icon ni ni-users mr-2"></em>
                                                                                    HMD
                                                                                    -
                                                                                    Haji Mud
                                                                                </h6>
                                                                            </span>
                                                                        </div>
                                                                    </div>
                                                                    <div class="card-tools d-none d-sm-block shrink-0">
                                                                        <ul class="nav nav-switch-s2 nav-tabs bg-white">
                                                                            <li class="nav-item">
                                                                                <a class="nav-link">
                                                                                    {{ date('d F Y') }}
                                                                                    -
                                                                                    {{ date('d F Y') }}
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
                                                                                120
                                                                                Karung</div>
                                                                        </div>
                                                                        <div class="analytic-data analytic-ov-data">
                                                                            <div class="title"><em class="icon ni ni-card-view mr-1"></em>Total
                                                                                Berat (Kg)</div>
                                                                            <div class="amount">
                                                                                140
                                                                                Kg</div>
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
                                    <div class="col-xxl-12">
                                        <div class="card card-preview">
                                            <div class="card-inner table-responsive-xl">
                                                <ul class="nav nav-tabs">
                                                    <li class="nav-item">
                                                        <a class="nav-link active all tab-all" data-toggle="tab" href="#all">All</a>
                                                    </li>
                                                    <li class="nav-item">
                                                        <a class="nav-link today tab-today" data-toggle="tab" href="#today">Today</a>
                                                    </li>
                                                    <li class="nav-item">
                                                        <a class="nav-link yesterday tab-yesterday" data-toggle="tab" href="#yesterday">Yesterday</a>
                                                    </li>
                                                    <li class="nav-item">
                                                        <a class="nav-link weekly tab-weekly" data-toggle="tab" href="#weekly">Weekly</a>
                                                    </li>
                                                    <li class="nav-item">
                                                        <a class="nav-link monthly tab-monthly" data-toggle="tab" href="#monthly">Monthly</a>
                                                    </li>
                                                    <li class="nav-item">
                                                        <a class="nav-link history tab-history" data-toggle="tab" href="#history">History</a>
                                                    </li>
                                                    <li class="nav-item">
                                                        <a class="nav-link search tab-search" data-toggle="tab" href="#search"><em class="ni ni-search mr-2"></em> Pencarian Label</a>
                                                    </li>
                                                </ul>
                                                <div class="tab-content">
                                                    <div class="tab-pane table-responsive-lg active" id="all">
                                                        <table class="w-100 table-all table">
                                                            <thead>
                                                                <tr>
                                                                    <th>Kode Rak</th>
                                                                    <th>Pallet</th>
                                                                    <th>Total Karung</th>
                                                                    <th>Tgl. Pemindahan</th>
                                                                    <th>Keterangan</th>
                                                                    <th>Aksi</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody></tbody>
                                                        </table>
                                                    </div>
                                                    <div class="tab-pane table-responsive-lg" id="today">
                                                        <table class="w-100 table-today table">
                                                            <thead>
                                                                <tr>
                                                                    <th>Kode Rak</th>
                                                                    <th>Pallet</th>
                                                                    <th>Total Karung</th>
                                                                    <th>Tgl. Pemindahan</th>
                                                                    <th>Keterangan</th>
                                                                    <th>Aksi</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody></tbody>
                                                        </table>
                                                    </div>
                                                    <div class="tab-pane table-responsive-lg" id="yesterday">
                                                        <table class="w-100 table-yesterday table">
                                                            <thead>
                                                                <tr>
                                                                    <th>Kode Rak</th>
                                                                    <th>Pallet</th>
                                                                    <th>Total Karung</th>
                                                                    <th>Tgl. Pemindahan</th>
                                                                    <th>Keterangan</th>
                                                                    <th>Aksi</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody></tbody>
                                                        </table>
                                                    </div>
                                                    <div class="tab-pane table-responsive-lg" id="weekly">
                                                        <table class="w-100 table-weekly table">
                                                            <thead>
                                                                <tr>
                                                                    <th>Kode Rak</th>
                                                                    <th>Pallet</th>
                                                                    <th>Total Karung</th>
                                                                    <th>Tgl. Pemindahan</th>
                                                                    <th>Keterangan</th>
                                                                    <th>Aksi</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody></tbody>
                                                        </table>
                                                    </div>
                                                    <div class="tab-pane table-responsive-lg" id="monthly">
                                                        <table class="w-100 table-monthly table">
                                                            <thead>
                                                                <tr>
                                                                    <th>Kode Rak</th>
                                                                    <th>Pallet</th>
                                                                    <th>Total Karung</th>
                                                                    <th>Tgl. Pemindahan</th>
                                                                    <th>Keterangan</th>
                                                                    <th>Aksi</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody></tbody>
                                                        </table>
                                                    </div>
                                                    <div class="tab-pane table-responsive-lg" id="history">
                                                        <table class="w-100 table-history table">
                                                            <thead>
                                                                <tr>
                                                                    <th>Kode Rak</th>
                                                                    <th>Pallet</th>
                                                                    <th>Total Karung</th>
                                                                    <th>Tgl. Pemindahan</th>
                                                                    <th>Keterangan</th>
                                                                    <th>Aksi</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody></tbody>
                                                        </table>
                                                    </div>
                                                    <div class="tab-pane table-responsive-lg" id="search">
                                                        <div class="row">
                                                            <div class="col-lg">
                                                                <div class="alert alert-pro alert-danger mb-3" role="alert">
                                                                    <div class="alert-text">
                                                                        <h6>Attention</h6>
                                                                        <small class="text-secondary"><em class="icon ni ni-bullet-fill mr-1"></em> Scan <strong>Label Barcode</strong> di field input dibawah ini.</small>
                                                                        <div class="row">
                                                                            <div class="col-lg-10">
                                                                                <input class="input-scan-search-racking form-control my-3" type="text">
                                                                            </div>
                                                                            <div class="col-lg-2 mt-2">
                                                                                <button class="button-scan-search-racking btn btn-secondary btn-lg btn-block"><i class="ni ni-scan"></i></button>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <table class="w-100 table-rack-search table">
                                                            <thead>
                                                                <tr>
                                                                    <th>Label</th>
                                                                    <th>Rak</th>
                                                                    <th>Pallet</th>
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
    <div class="modal fade" id="modal-add">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Buat Form</h5>
                    <button aria-label="Close" class="close button-close-modal" data-dismiss="modal">
                        <em class="icon ni ni-cross"></em>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="form-group row">
                        <div class="col-lg">
                            <label class="form-label">Rack</label>
                            <div class="form-control-wrap">
                                <select class="form-control rack-select rack-racking" data-search="on"></select>
                            </div>
                        </div>
                        <div class="col-lg">
                            <label class="form-label">Pallet</label>
                            <div class="form-control-wrap">
                                <select class="form-control pallet-select pallet-racking" data-search="on"></select>
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Tgl. Penempatan</label>
                        <div class="form-control-wrap">
                            <input class="date-racking date form-control date-picker" type="text">
                        </div>
                    </div>
                    <div class="form-group mt-3 text-right">
                        <button class="button-reset-racking btn btn-lg btn-outline-dark" data-dismiss="modal" type="button">Batal</button>
                        <button class="button-reset-racking btn btn-lg btn-dark" type="reset">Reset</button>
                        <button class="button-save-racking btn btn-lg btn-primary" type="submit">Simpan</button>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <p class="text-left">&copy; 2019 TruSpices Indonesia. All Rights Reserved.</p>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modal-edit">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Form</h5>
                    <button aria-label="Close" class="close button-close-modal" data-dismiss="modal">
                        <em class="icon ni ni-cross"></em>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="card card-bordered">
                        <div class="card-header border-bottom">Data Lama</div>
                        <div class="card-inner">
                            <div class="form-group row">
                                <div class="col-xl-6 col-sm-6">
                                    <label class="form-label">Rack</label>
                                    <div class="form-control-wrap">
                                        <input class="form-control old-rack" readonly type="text">
                                    </div>
                                </div>
                                <div class="col-xl-6 col-sm-6">
                                    <label class="form-label">Pallet</label>
                                    <div class="form-control-wrap">
                                        <input class="old-id-racking d-none" hidden readonly type="number">
                                        <input class="form-control old-pallet" readonly type="text">
                                    </div>
                                </div>
                            </div>
                            <div class="form-group row">
                                <div class="col-lg">
                                    <label class="form-label">Tgl. Penempatan</label>
                                    <div class="form-control-wrap">
                                        <input class="form-control old-date" readonly type="text">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card card-bordered">
                        <div class="card-header border-bottom">Data Baru</div>
                        <div class="card-inner">
                            <div class="form-group row">
                                <div class="col-lg">
                                    <label class="form-label">Rack</label>
                                    <div class="form-control-wrap">
                                        <select class="form-control rack-select edit-rack-racking" data-search="on"></select>
                                    </div>
                                </div>
                                <div class="col-lg">
                                    <label class="form-label">Pallet</label>
                                    <div class="form-control-wrap">
                                        <select class="form-control pallet-select edit-pallet-racking" data-search="on"></select>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Tgl. Penempatan</label>
                                <div class="form-control-wrap">
                                    <input class="edit-date-racking date form-control date-picker" type="text">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="dropdown-divider"></div>
                    <div class="form-group mt-3 text-right">
                        <button class="button-reset-racking btn btn-lg btn-outline-dark" data-dismiss="modal" type="button">Batal</button>
                        <button class="button-reset-racking btn btn-lg btn-dark" type="reset">Reset</button>
                        <button class="button-update-racking btn btn-lg btn-primary" type="submit">Simpan</button>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <p class="text-left">&copy; 2019 TruSpices Indonesia. All Rights Reserved.</p>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="print-global">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Report Incoming Bahan Baku - Global</h5>
                    <button aria-label="Close" class="close button-close-modal" data-dismiss="modal">
                        <em class="icon ni ni-cross"></em>
                    </button>
                </div>
                <div class="modal-body">
                    <form class="form-validate is-alter">
                        <div class="form-group">
                            <label class="form-label">No. PO / Label</label>
                            <div class="form-control-wrap">
                                <select class="label-select label-select-global form-control" data-search="on">
                                </select>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Tanggal Kedatangan</label>
                            <div class="input-group form-control-wrap">
                                <div class="input-daterange date-picker-range input-group">
                                    <input autocomplete="off" class="date-start form-control" type="text">
                                    <div class="input-group-addon">TO</div>
                                    <input autocomplete="off" class="date-end form-control" type="text">
                                </div>
                            </div>
                        </div>
                        <div class="row text-right">
                            <div class="col"></div>
                            <div class="col"></div>
                            {{-- <div class="col">
                            <div class="form-group text-right mt-3">
                                <button type="submit" class="btn btn-lg btn-danger"><em
                                        class="icon ni ni-file-pdf mr-2"></em>PDF</button>
                            </div>
                        </div> --}}
                            <div class="col">
                                <div class="form-group mt-3 text-right">
                                    <button class="btn-global-print btn btn-lg btn-success" type="submit"><em class="icon ni ni-file-xls mr-2"></em>Excel</button>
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

    <div class="modal fade" id="print-summary">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Report Incoming Bahan Baku - Summary</h5>
                    <button aria-label="Close" class="close button-close-modal" data-dismiss="modal">
                        <em class="icon ni ni-cross"></em>
                    </button>
                </div>
                <div class="modal-body">
                    <form class="form-validate is-alter">
                        <div class="form-group">
                            <label class="form-label">No. PO / Label</label>
                            <div class="form-control-wrap">
                                <select class="label-select label-select-summary form-control" data-search="on"></select>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-lg">
                                <div class="form-group">
                                    <label class="form-label">Tanggal Kedatangan</label>
                                    <div class="form-control-wrap">
                                        <input class="date form-control date-picker" type="text">
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg">
                                <div class="form-group">
                                    <label class="form-label">Berat Estimasi</label>
                                    <div class="form-control-wrap">
                                        <div class="input-group mb-3">
                                            <input class="estimation-number form-control" type="number">
                                            <div class="input-group-append">
                                                <span class="input-group-text" id="basic-addon2">Kg</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-lg">
                                <div class="form-group">
                                    <label class="form-label">No. Plat Truk</label>
                                    <div class="form-control-wrap">
                                        <input class="truck-number form-control" type="text">
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg">
                                <div class="form-group">
                                    <label class="form-label">No. Container</label>
                                    <div class="form-control-wrap">
                                        <input class="form-control container" type="text">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row text-right">
                            <div class="col"></div>
                            <div class="col"></div>
                            {{-- <div class="col">
                            <div class="form-group text-right mt-3">
                                <button type="submit" class="btn btn-lg btn-danger"><em
                                        class="icon ni ni-file-pdf mr-2"></em>PDF</button>
                            </div>
                        </div> --}}
                            <div class="col">
                                <div class="form-group mt-3 text-right">
                                    <button class="btn-summary-print btn btn-lg btn-success" type="submit"><em class="icon ni ni-file-xls mr-2"></em>Excel</button>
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
    <script src="https://cdn.datatables.net/1.12.1/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.12.1/js/dataTables.bootstrap4.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script>
        function resetInputForm() {
            $('.pallet-select').val(null).trigger("change");
            $('.pallet-select').removeAttr('disabled', 'disabled');
            $('.rack-select').val(null).trigger("change");
            $('.rack-select').removeAttr('disabled', 'disabled');
            $('.date-racking').val('');
            $('.old-id-racking').val('');
            $('.old-pallet').val('');
            $('.old-rack').val('');
            $('.old-date').val('');
            $('.edit-pallet-racking').val(null).trigger("change");
            $('.edit-pallet-racking').removeAttr('disabled', 'disabled');
            $('.edit-rack-racking').val(null).trigger("change");
            $('.edit-rack-racking').removeAttr('disabled', 'disabled');
            $('.edit-date-racking').val('');
            //$('.button-save-racking').removeAttr('data-action');
        }

        function reloadCarouselFinishGoods(data) {
            $.ajaxSetup({
                headers: {
                    'csrftoken': '{{ csrf_token() }}'
                }
            });
            var token = '{{ Session::token() }}';
            var url = '{{ route('all-finish-goods-racking') }}';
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
                        if (item.code == 1) {
                            // item.index Untuk ID setiap class/id attr
                            // item.label Untuk Label untuk judul carousel
                            // item.code_raw - item.name_raw Untuk sub judul Carousel kiri (nama bahan baku)
                            // item.code_supplier - item.name_supplier Untuk sub judul Carousel kanan (nama supplier)
                            // item.created Untuk tanggal Carousel
                            // item.total_sack Untuk total karung Carousel
                            // item.total_weight Untuk total berat aktual Carousel
                            // hapus semua komen ini jika sudah dicoding
                        } else if (item.code == 0) {
                            // disini jika tidak ada label harian, alias kosong
                            // langsung tambahkan carousel tidak ada harian (seperti produktivitas)
                        }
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

        function reloadTableSearch(data_label) {
            $.ajaxSetup({
                headers: {
                    'csrftoken': '{{ csrf_token() }}'
                }
            });
            var token = '{{ Session::token() }}';
            var url = '{{ route('search-racking') }}';
            $.ajax({
                url: url,
                method: 'GET',
                _token: token,
                data: {
                    data_label: data_label,
                },
                async: true,
                dataType: 'json',
                beforeSend: function() {
                    // var table_rack_search = $('.table-rack-search').DataTable();
                    // table_rack_search.destroy();
                },
                success: function(data) {
                    var table_rack_search = $('.table-rack-search').DataTable({
                        "bDestroy": true,
                        autoWidth: true,
                        processing: true,
                        data: data,
                        columns: [{
                                data: 'label',
                                name: 'label',
                                orderable: true,
                                searchable: true
                            },
                            {
                                data: 'rack',
                                name: 'rack',
                                orderable: true,
                                searchable: true
                            },
                            {
                                data: 'pallet',
                                name: 'pallet',
                                orderable: true,
                                searchable: true
                            },
                            // {
                            //     data: 'total',
                            //     name: 'total',
                            //     orderable: true,
                            //     searchable: true
                            // },
                            {
                                data: 'created',
                                name: 'created',
                                orderable: true,
                                searchable: true
                            },
                            {
                                data: 'action',
                                name: 'action',
                                orderable: false,
                                searchable: false
                            },
                        ]
                    });
                },
                error: function(data, xhr, status, error) {
                    //errorMessageToast();
                    //error.play();
                    //clearconsole();
                }
            });
        }

        function reloadCountRacking(data) {
            $.ajaxSetup({
                headers: {
                    'csrftoken': '{{ csrf_token() }}'
                }
            });
            var token = '{{ Session::token() }}';
            $.ajax({
                url: '{{ route('count-racking') }}',
                method: 'GET',
                _token: token,
                data: {},
                async: true,
                dataType: 'json',
                beforeSend: function() {
                    $('.count-total-racking').html();
                },
                success: function(data) {
                    $('.count-total-racking').html(data.count);
                },
                error: function(data, xhr, status, error) {
                    errorMessageToast();
                    //error.play();
                    //clearconsole();
                }
            });
            return data;
        }

        function reloadCountSackRacking(data) {
            $.ajaxSetup({
                headers: {
                    'csrftoken': '{{ csrf_token() }}'
                }
            });
            var token = '{{ Session::token() }}';
            $.ajax({
                url: '{{ route('count-sack-racking') }}',
                method: 'GET',
                _token: token,
                data: {},
                async: true,
                dataType: 'json',
                beforeSend: function() {
                    $('.count-total-sack-racking').html();
                },
                success: function(data) {
                    $('.count-total-sack-racking').html(data.count);
                },
                error: function(data, xhr, status, error) {
                    errorMessageToast();
                    //error.play();
                    //clearconsole();
                }
            });
            return data;
        }

        function reloadCountWeightRacking(data) {
            $.ajaxSetup({
                headers: {
                    'csrftoken': '{{ csrf_token() }}'
                }
            });
            var token = '{{ Session::token() }}';
            $.ajax({
                url: '{{ route('count-weight-racking') }}',
                method: 'GET',
                _token: token,
                data: {},
                async: true,
                dataType: 'json',
                beforeSend: function() {
                    $('.count-total-weight-racking').html();
                },
                success: function(data) {
                    $('.count-total-weight-racking').html(data.count);
                },
                error: function(data, xhr, status, error) {
                    errorMessageToast();
                    //error.play();
                    //clearconsole();
                }
            });
            return data;
        }

        $(document).ready(function() {
            $.ajaxSetup({
                headers: {
                    'csrftoken': '{{ csrf_token() }}'
                }
            });
            var token = '{{ Session::token() }}';
            reloadCarouselFinishGoods();
            reloadCountRacking();
            reloadCountSackRacking();
            reloadCountWeightRacking();
            reloadTableSearch(' ');
            $('.pallet-select').select2({
                placeholder: 'Pilih Pallet',
                ajax: {
                    url: '{{ route('pallet-racking') }}',
                    method: 'GET',
                    dataType: 'json',
                    data: function(params) {
                        return {
                            q: $.trim(params.term)
                        };
                    },
                    processResults: function(data) {
                        return {
                            results: data
                        };
                    },
                    cache: true
                }
            });
            $('.rack-select').select2({
                placeholder: 'Pilih Rack',
                ajax: {
                    url: '{{ route('pallet-warehouse-racking') }}',
                    method: 'GET',
                    dataType: 'json',
                    data: function(params) {
                        return {
                            q: $.trim(params.term)
                        };
                    },
                    processResults: function(data) {
                        return {
                            results: data
                        };
                    },
                    cache: true
                }
            });
            var table_racking_history = $('.table-history').DataTable({
                autoWidth: true,
                processing: true,
                serverSide: true,
                ajax: '{{ route('history-racking') }}',
                headers: {
                    'CSRFToken': token
                },
                columns: [{
                        data: 'rack',
                        name: 'rack',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'pallet',
                        name: 'pallet',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'total',
                        name: 'total',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'date',
                        name: 'date',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'created',
                        name: 'created',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'action',
                        name: 'action',
                        orderable: false,
                        searchable: false
                    }
                ]
            });
            var table_racking_all = $('.table-all').DataTable({
                autoWidth: true,
                processing: true,
                serverSide: true,
                ajax: '{{ route('all-racking') }}',
                headers: {
                    'CSRFToken': token
                },
                columns: [{
                        data: 'rack',
                        name: 'rack',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'pallet',
                        name: 'pallet',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'total',
                        name: 'total',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'date',
                        name: 'date',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'created',
                        name: 'created',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'action',
                        name: 'action',
                        orderable: false,
                        searchable: false
                    }
                ]
            });
            var table_racking_today = $('.table-today').DataTable({
                autoWidth: true,
                processing: true,
                serverSide: true,
                ajax: '{{ route('today-racking') }}',
                headers: {
                    'CSRFToken': token
                },
                columns: [{
                        data: 'rack',
                        name: 'rack',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'pallet',
                        name: 'pallet',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'total',
                        name: 'total',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'date',
                        name: 'date',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'created',
                        name: 'created',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'action',
                        name: 'action',
                        orderable: false,
                        searchable: false
                    }
                ]
            });
            var table_racking_yesterday = $('.table-yesterday').DataTable({
                autoWidth: true,
                processing: true,
                serverSide: true,
                ajax: '{{ route('yesterday-racking') }}',
                headers: {
                    'CSRFToken': token
                },
                columns: [{
                        data: 'rack',
                        name: 'rack',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'pallet',
                        name: 'pallet',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'total',
                        name: 'total',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'date',
                        name: 'date',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'created',
                        name: 'created',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'action',
                        name: 'action',
                        orderable: false,
                        searchable: false
                    }
                ]
            });
            var table_racking_weekly = $('.table-weekly').DataTable({
                autoWidth: true,
                processing: true,
                serverSide: true,
                ajax: '{{ route('weekly-racking') }}',
                headers: {
                    'CSRFToken': token
                },
                columns: [{
                        data: 'rack',
                        name: 'rack',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'pallet',
                        name: 'pallet',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'total',
                        name: 'total',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'date',
                        name: 'date',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'created',
                        name: 'created',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'action',
                        name: 'action',
                        orderable: false,
                        searchable: false
                    }
                ]
            });
            var table_racking_monthly = $('.table-monthly').DataTable({
                autoWidth: true,
                processing: true,
                serverSide: true,
                ajax: '{{ route('monthly-racking') }}',
                headers: {
                    'CSRFToken': token
                },
                columns: [{
                        data: 'rack',
                        name: 'rack',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'pallet',
                        name: 'pallet',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'total',
                        name: 'total',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'date',
                        name: 'date',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'created',
                        name: 'created',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'action',
                        name: 'action',
                        orderable: false,
                        searchable: false
                    }
                ]
            });
            $(document).on('click', '.tab-all', function(e) {
                e.preventDefault();
                $('.table-all').DataTable().ajax.reload(null, false);
                $('.table-today').DataTable().ajax.reload(null, false);
                $('.table-yesterday').DataTable().ajax.reload(null, false);
                $('.table-weekly').DataTable().ajax.reload(null, false);
                $('.table-monthly').DataTable().ajax.reload(null, false);
                $('.table-history').DataTable().ajax.reload(null, false);
                reloadCarouselFinishGoods();
                reloadCountRacking();
                reloadCountSackRacking();
                reloadCountWeightRacking();
            });
            $(document).on('click', '.tab-today', function(e) {
                e.preventDefault();
                $('.table-all').DataTable().ajax.reload(null, false);
                $('.table-today').DataTable().ajax.reload(null, false);
                $('.table-yesterday').DataTable().ajax.reload(null, false);
                $('.table-weekly').DataTable().ajax.reload(null, false);
                $('.table-monthly').DataTable().ajax.reload(null, false);
                $('.table-history').DataTable().ajax.reload(null, false);
                reloadCarouselFinishGoods();
                reloadCountRacking();
                reloadCountSackRacking();
                reloadCountWeightRacking();
            });
            $(document).on('click', '.tab-yesterday', function(e) {
                e.preventDefault();
                $('.table-all').DataTable().ajax.reload(null, false);
                $('.table-today').DataTable().ajax.reload(null, false);
                $('.table-yesterday').DataTable().ajax.reload(null, false);
                $('.table-weekly').DataTable().ajax.reload(null, false);
                $('.table-monthly').DataTable().ajax.reload(null, false);
                $('.table-history').DataTable().ajax.reload(null, false);
                reloadCarouselFinishGoods();
                reloadCountRacking();
                reloadCountSackRacking();
                reloadCountWeightRacking();
            });
            $(document).on('click', '.tab-weekly', function(e) {
                e.preventDefault();
                $('.table-all').DataTable().ajax.reload(null, false);
                $('.table-today').DataTable().ajax.reload(null, false);
                $('.table-yesterday').DataTable().ajax.reload(null, false);
                $('.table-weekly').DataTable().ajax.reload(null, false);
                $('.table-monthly').DataTable().ajax.reload(null, false);
                $('.table-history').DataTable().ajax.reload(null, false);
                reloadCarouselFinishGoods();
                reloadCountRacking();
                reloadCountSackRacking();
                reloadCountWeightRacking();
            });
            $(document).on('click', '.tab-monthly', function(e) {
                e.preventDefault();
                $('.table-all').DataTable().ajax.reload(null, false);
                $('.table-today').DataTable().ajax.reload(null, false);
                $('.table-yesterday').DataTable().ajax.reload(null, false);
                $('.table-weekly').DataTable().ajax.reload(null, false);
                $('.table-monthly').DataTable().ajax.reload(null, false);
                $('.table-history').DataTable().ajax.reload(null, false);
                reloadCarouselFinishGoods();
                reloadCountRacking();
                reloadCountSackRacking();
                reloadCountWeightRacking();
            });
            $(document).on('click', '.tab-history', function(e) {
                e.preventDefault();
                $('.table-all').DataTable().ajax.reload(null, false);
                $('.table-today').DataTable().ajax.reload(null, false);
                $('.table-yesterday').DataTable().ajax.reload(null, false);
                $('.table-weekly').DataTable().ajax.reload(null, false);
                $('.table-monthly').DataTable().ajax.reload(null, false);
                $('.table-history').DataTable().ajax.reload(null, false);
                reloadCarouselFinishGoods();
                reloadCountRacking();
                reloadCountSackRacking();
                reloadCountWeightRacking();
            });
            $(document).on('click', '.tab-search', function(e) {
                e.preventDefault();
                $('.table-all').DataTable().ajax.reload(null, false);
                $('.table-today').DataTable().ajax.reload(null, false);
                $('.table-yesterday').DataTable().ajax.reload(null, false);
                $('.table-weekly').DataTable().ajax.reload(null, false);
                $('.table-monthly').DataTable().ajax.reload(null, false);
                $('.table-history').DataTable().ajax.reload(null, false);
                reloadCarouselFinishGoods();
                reloadCountRacking();
                reloadCountSackRacking();
                reloadCountWeightRacking();
            });
            $(document).on('keyup', '.input-scan-search-racking', function(e) {
                e.preventDefault();
                setTimeout(() => {
                    $('.button-scan-search-racking').click();
                }, 0);
                if (e.keyCode == "13" || e.key == "13") {
                    $('.button-scan-search-racking').click();
                }
            });
            $(document).on('click', '.button-scan-search-racking', function(e) {
                e.preventDefault();
                var data_label = $('.input-scan-search-racking').val();
                var data_label_length = $('.input-scan-search-racking').val().length;
                var url = '{{ route('search-racking') }}';
                if (data_label != ' ' || data_label != '' || data_label_length != 0) {
                    reloadTableSearch(data_label);
                } else {
                    reloadTableSearch(' ');
                }
            });
            $(document).on('click', '.button-reset-racking', function(e) {
                e.preventDefault();
                resetInputForm();
            });
            $(document).on('click', '.button-save-racking', function(e) {
                e.preventDefault();
                var pallet = $('.pallet-racking').val();
                var rack = $('.rack-racking').val();
                var date = $('.date-racking').val();
                $.ajax({
                    url: '{{ route('add-racking') }}',
                    method: 'GET',
                    _token: token,
                    data: {
                        pallet: pallet,
                        rack: rack,
                        date: date,
                    },
                    async: true,
                    dataType: 'json',
                    beforeSend: function() {},
                    success: function(data) {
                        if (data.code == 0) {
                            $('.table-all').DataTable().ajax.reload(null, false);
                            $('.table-today').DataTable().ajax.reload(null, false);
                            $('.table-yesterday').DataTable().ajax.reload(null, false);
                            $('.table-weekly').DataTable().ajax.reload(null, false);
                            $('.table-monthly').DataTable().ajax.reload(null, false);
                            $('.table-history').DataTable().ajax.reload(null, false);
                            reloadCarouselFinishGoods();
                            reloadCountRacking();
                            reloadCountSackRacking();
                            reloadCountWeightRacking();
                            Swal.fire({
                                position: 'top-end',
                                icon: 'error',
                                title: data.message,
                                showConfirmButton: false,
                                timer: 5000,
                                toast: true
                            });
                            //error.play();
                            //clearconsole();
                        } else if (data.code == 1) {
                            $('.table-all').DataTable().ajax.reload(null, false);
                            $('.table-today').DataTable().ajax.reload(null, false);
                            $('.table-yesterday').DataTable().ajax.reload(null, false);
                            $('.table-weekly').DataTable().ajax.reload(null, false);
                            $('.table-monthly').DataTable().ajax.reload(null, false);
                            $('.table-history').DataTable().ajax.reload(null, false);
                            reloadCarouselFinishGoods();
                            reloadCountRacking();
                            reloadCountSackRacking();
                            reloadCountWeightRacking();
                            resetInputForm();
                            reloadDotsNotifications();
                            $('.button-close-modal').trigger('click');
                            Swal.fire({
                                position: 'top-end',
                                icon: 'success',
                                title: data.message,
                                showConfirmButton: false,
                                timer: 5000,
                                toast: true
                            });
                            //success.play();
                            //clearconsole();
                        }
                    },
                    error: function(data, xhr, status, error) {
                        errorMessageToast();
                        //error.play();
                        //clearconsole();
                    }
                });
            });
            $(document).on('click', '.edit-data', function(e) {
                e.preventDefault();
                var id = $(this).data('id');
                var pallet = $(this).data('pallet');
                var rack = $(this).data('rack');
                var date = $(this).data('date');
                resetInputForm();
                $('.old-id-racking').val(id);
                $('.old-pallet').val(pallet);
                $('.old-rack').val(rack);
                $('.old-date').val(date);
            });
            $(document).on('click', '.button-update-racking', function(e) {
                e.preventDefault();
                var id = $('.old-id-racking').val();
                var pallet = $('.edit-pallet-racking').val();
                var rack = $('.edit-rack-racking').val();
                var date = $('.edit-date-racking').val();
                var url = '{{ route('update-racking', ['id' => ':id']) }}';
                url = url.replace(':id', id);
                $.ajax({
                    url: url,
                    method: 'GET',
                    _token: token,
                    data: {
                        id: id,
                        pallet: pallet,
                        rack: rack,
                        date: date,
                    },
                    async: true,
                    dataType: 'json',
                    beforeSend: function() {},
                    success: function(data) {
                        if (data.code == 0) {
                            $('.table-all').DataTable().ajax.reload(null, false);
                            $('.table-today').DataTable().ajax.reload(null, false);
                            $('.table-yesterday').DataTable().ajax.reload(null, false);
                            $('.table-weekly').DataTable().ajax.reload(null, false);
                            $('.table-monthly').DataTable().ajax.reload(null, false);
                            $('.table-history').DataTable().ajax.reload(null, false);
                            reloadCarouselFinishGoods();
                            reloadCountRacking();
                            reloadCountSackRacking();
                            reloadCountWeightRacking();
                            Swal.fire({
                                position: 'top-end',
                                icon: 'error',
                                title: data.message,
                                showConfirmButton: false,
                                timer: 5000,
                                toast: true
                            });
                            //error.play();
                            //clearconsole();
                        } else if (data.code == 1) {
                            $('.table-all').DataTable().ajax.reload(null, false);
                            $('.table-today').DataTable().ajax.reload(null, false);
                            $('.table-yesterday').DataTable().ajax.reload(null, false);
                            $('.table-weekly').DataTable().ajax.reload(null, false);
                            $('.table-monthly').DataTable().ajax.reload(null, false);
                            $('.table-history').DataTable().ajax.reload(null, false);
                            reloadCarouselFinishGoods();
                            reloadCountRacking();
                            reloadCountSackRacking();
                            reloadCountWeightRacking();
                            resetInputForm();
                            reloadDotsNotifications();
                            $('.button-close-modal').trigger('click');
                            Swal.fire({
                                position: 'top-end',
                                icon: 'success',
                                title: data.message,
                                showConfirmButton: false,
                                timer: 5000,
                                toast: true
                            });
                            //success.play();
                            //clearconsole();
                        }
                    },
                    error: function(data, xhr, status, error) {
                        errorMessageToast();
                        //error.play();
                        //clearconsole();
                    }
                });
            });
            $(document).on('click', '.delete-data', function(e) {
                e.preventDefault();
                var id = $(this).data('id');
                var url = '{{ route('destroy-racking', ['id' => ':id']) }}';
                url = url.replace(':id', id);
                Swal.fire({
                    title: 'Apakah Anda ingin menghapus data ini?',
                    showDenyButton: true,
                    confirmButtonText: 'Hapus',
                    denyButtonText: 'Tidak',
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            url: url,
                            method: 'GET',
                            _token: token,
                            data: {
                                id: id
                            },
                            async: true,
                            dataType: 'json',
                            beforeSend: function() {},
                            success: function(data) {
                                if (data.code == 0) {
                                    $('.table-all').DataTable().ajax.reload(null, false);
                                    $('.table-today').DataTable().ajax.reload(null, false);
                                    $('.table-yesterday').DataTable().ajax.reload(null, false);
                                    $('.table-weekly').DataTable().ajax.reload(null, false);
                                    $('.table-monthly').DataTable().ajax.reload(null, false);
                                    $('.table-history').DataTable().ajax.reload(null, false);
                                    reloadCarouselFinishGoods();
                                    reloadCountRacking();
                                    reloadCountSackRacking();
                                    reloadCountWeightRacking();
                                    Swal.fire({
                                        position: 'top-end',
                                        icon: 'error',
                                        title: data.message,
                                        showConfirmButton: false,
                                        timer: 5000,
                                        toast: true
                                    });
                                    //error.play();
                                    //clearconsole();
                                } else if (data.code == 1) {
                                    $('.table-all').DataTable().ajax.reload(null, false);
                                    $('.table-today').DataTable().ajax.reload(null, false);
                                    $('.table-yesterday').DataTable().ajax.reload(null, false);
                                    $('.table-weekly').DataTable().ajax.reload(null, false);
                                    $('.table-monthly').DataTable().ajax.reload(null, false);
                                    $('.table-history').DataTable().ajax.reload(null, false);
                                    reloadCarouselFinishGoods();
                                    reloadCountRacking();
                                    reloadCountSackRacking();
                                    reloadCountWeightRacking();
                                    resetInputForm();
                                    reloadDotsNotifications();
                                    $('.button-close-modal').trigger('click');
                                    Swal.fire({
                                        position: 'top-end',
                                        icon: 'success',
                                        title: data.message,
                                        showConfirmButton: false,
                                        timer: 5000,
                                        toast: true
                                    });
                                    //success.play();
                                    //clearconsole();
                                }
                            },
                            error: function(data, xhr, status, error) {
                                errorMessageToast();
                                //error.play();
                                //clearconsole();
                            }
                        });
                    } else if (result.isDenied) {
                        reloadCarouselFinishGoods();
                        reloadCountRacking();
                        reloadCountSackRacking();
                        reloadCountWeightRacking();
                        Swal.fire({
                            position: 'top-end',
                            icon: 'error',
                            title: 'Data tidak dihapus',
                            showConfirmButton: false,
                            timer: 5000,
                            toast: true
                        });
                    }
                });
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
            $(document).on('click', '.print-data', function(e) {
                e.preventDefault();
                var id = $(this).data('id');
                var url = '{{ route('racking-report') }}?id=:id';
                url = url.replace(':id', id);
                location.href = url;
                $('.table-all').DataTable().ajax.reload(null, false);
                $('.table-today').DataTable().ajax.reload(null, false);
                $('.table-yesterday').DataTable().ajax.reload(null, false);
                $('.table-weekly').DataTable().ajax.reload(null, false);
                $('.table-monthly').DataTable().ajax.reload(null, false);
                $('.table-history').DataTable().ajax.reload(null, false);
                reloadCarouselFinishGoods();
                reloadCountRacking();
                reloadCountSackRacking();
                reloadCountWeightRacking();
                resetInputForm();
                reloadDotsNotifications();
                Swal.fire({
                    position: 'top-end',
                    icon: 'success',
                    title: 'Print Report Berhasil',
                    showConfirmButton: false,
                    timer: 3000,
                    toast: true
                });
            });
        });
    </script>
@endsection
