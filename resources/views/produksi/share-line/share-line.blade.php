@extends('layouts.app')

@section('title-page')
    Share Line
@endsection

@section('body')
    ui-rounder npc-default has-sidebar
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
@section('share-line-menu-item')
    active current-page
@endsection
@section('sortir-menu-item')
@endsection
@section('cutting-menu-item')
@endsection
@section('reproses-menu-item')
@endsection
@section('ultraviolet-menu-item')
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
                                        <h3 class="nk-block-title page-title">Share Line</h3>
                                        <div class="nk-block-des text-soft">
                                        </div>
                                    </div>
                                    <div class="nk-block-head-content">
                                        <div class="toggle-wrap nk-block-tools-toggle">
                                            <a class="btn btn-icon btn-trigger toggle-expand mr-n1" data-target="pageMenu"
                                                href="#"><em class="icon ni ni-more-v"></em></a>
                                            <div class="toggle-expand-content" data-content="pageMenu">
                                                <ul class="nk-block-tools g-3">
                                                    <li>
                                                        <div class="drodown">
                                                            <a class="dropdown-toggle btn btn-white btn-dim btn-outline-light"
                                                                data-toggle="dropdown" href="#"><em
                                                                    class="d-none d-sm-inline icon ni ni-calender-date"></em><span><span
                                                                        class="d-none d-md-inline">{{ date('l, d F Y') }}</span></a>
                                                        </div>
                                                    </li>
                                                    <li class="nk-block-tools-opt">
                                                        <button class="add-form btn btn-primary" data-target="#modal-add"
                                                            data-toggle="modal" type="button"><em
                                                                class="icon ni ni-plus-c"></em><span>Buat
                                                                Form</span>
                                                        </button>
                                                    </li>
                                                    <li class="nk-block-tools-opt">
                                                        <div class="drodown">
                                                            <a class="dropdown-toggle btn btn-secondary text-white"
                                                                data-toggle="dropdown"><em class="icon ni ni-printer mr-2">
                                                                </em>Export</a>
                                                            <div class="dropdown-menu">
                                                                <ul class="link-list-opt">
                                                                    <li><a data-target="#modal-print"
                                                                            data-toggle="modal"><span>All Summary</span></a>
                                                                    </li>
                                                                    <li><a data-target="#modal-print-po"
                                                                            data-toggle="modal"><span>Summary (PO
                                                                                Number)</span></a>
                                                                    </li>
                                                                </ul>
                                                            </div>
                                                        </div>
                                                    </li>
                                                    <li class="nk-block-tools-opt">
                                                        <button class="add-form btn btn-outline-secondary"
                                                            data-target="#modal-sh" data-toggle="modal" type="button"><em
                                                                class="icon ni ni-globe"></em><span>Sisa Hasil Global</span>
                                                        </button>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="nk-block">
                                @error('email')
                                    <div class="alert alert-dismissible fade show alert-danger alert-block shadow-sm"
                                        data-alerts=”alerts” data-dismiss="alert" data-fade=”5000″ role="alert">
                                        <strong>Error!</strong> {{ $message }}
                                        <button class="close" data-dismiss="alert" type="button"></button>
                                    </div>
                                @enderror
                                @if ($message = Session::get('success'))
                                    <div class="alert alert-dismissible fade show alert-success alert-block shadow-sm"
                                        data-alerts=”alerts” data-dismiss="alert" data-fade=”5000″ role="alert">
                                        <strong>Berhasil!</strong> {{ $message }}
                                        <button class="close" data-dismiss="alert" type="button"></button>
                                    </div>
                                @endif
                                @if ($message = Session::get('warning'))
                                    <div class="alert alert-dismissible fade show alert-warning alert-block shadow-sm"
                                        data-alerts=”alerts” data-dismiss="alert" data-fade=”5000″ role="alert">
                                        <strong>Perhatian!</strong> {{ $message }}
                                        <button class="close" data-dismiss="alert" type="button"></button>
                                    </div>
                                @endif
                                @if ($message = Session::get('info'))
                                    <div class="alert alert-dismissible fade show alert-info alert-block shadow-sm"
                                        data-alerts=”alerts” data-dismiss="alert" data-fade=”5000″ role="alert">
                                        <strong>Info!</strong> {{ $message }}
                                        <button class="close" data-dismiss="alert" type="button"></button>
                                    </div>
                                @endif
                                @if ($message = Session::get('danger'))
                                    <div class="alert alert-dismissible fade show alert-danger alert-block shadow-sm"
                                        data-alerts=”alerts” data-dismiss="alert" data-fade=”5000″ role="alert">
                                        <strong>Gagal!</strong> {{ $message }}
                                        <button class="close" data-dismiss="alert" type="button"></button>
                                    </div>
                                @endif
                                <div class="row g-gs">
                                    <div class="col-xxl-12 col-sm-12">
                                        <div class="card">
                                            <div class="nk-ecwg nk-ecwg6">
                                                <div class="card-inner">
                                                    <div class="card-title-group">
                                                        <div class="card-title">
                                                            <h6 class="title">Total Produksi</h6>
                                                        </div>
                                                    </div>
                                                    <div class="data">
                                                        <div class="data-group">
                                                            <div class="amount total-production"></div>
                                                            <div class="nk-ecwg6-ck">
                                                                <canvas class="ecommerce-line-chart-s3"
                                                                    id="todayOrders"></canvas>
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
                                                        <a class="nav-link active all-shareline" data-toggle="tab"
                                                            href="#all-shareline">All</a>
                                                    </li>
                                                    <li class="nav-item">
                                                        <a class="nav-link today-shareline" data-toggle="tab"
                                                            href="#today-shareline">Today</a>
                                                    </li>
                                                    <li class="nav-item">
                                                        <a class="nav-link yesterday-shareline" data-toggle="tab"
                                                            href="#yesterday-shareline">Yesterday</a>
                                                    </li>
                                                    <li class="nav-item">
                                                        <a class="nav-link weekly-shareline" data-toggle="tab"
                                                            href="#weekly-shareline">Weekly</a>
                                                    </li>
                                                    <li class="nav-item">
                                                        <a class="nav-link monthly-shareline" data-toggle="tab"
                                                            href="#monthly-shareline">Monthly</a>
                                                    </li>
                                                </ul>
                                                <div class="tab-content">
                                                    <div class="tab-pane table-responsive-lg active" id="all-shareline">
                                                        <table class="w-100 table-share-all table">
                                                            <thead>
                                                                <tr>
                                                                    <th>Label</th>
                                                                    <th>Line</th>
                                                                    <th>Team Leader</th>
                                                                    <th>Shift</th>
                                                                    <th>Supervisor</th>
                                                                    <th>Keterangan</th>
                                                                    <th>Sortir</th>
                                                                    <th>Aksi</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody></tbody>
                                                        </table>
                                                    </div>
                                                    <div class="tab-pane table-responsive-lg" id="today-shareline">
                                                        <table class="w-100 table-share-today table">
                                                            <thead>
                                                                <tr>
                                                                    <th>Label</th>
                                                                    <th>Line</th>
                                                                    <th>Team Leader</th>
                                                                    <th>Shift</th>
                                                                    <th>Supervisor</th>
                                                                    <th>Keterangan</th>
                                                                    <th>Sortir</th>
                                                                    <th>Aksi</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody></tbody>
                                                        </table>
                                                    </div>
                                                    <div class="tab-pane table-responsive-lg" id="yesterday-shareline">
                                                        <table class="w-100 table-share-yesterday table">
                                                            <thead>
                                                                <tr>
                                                                    <th>Label</th>
                                                                    <th>Line</th>
                                                                    <th>Team Leader</th>
                                                                    <th>Shift</th>
                                                                    <th>Supervisor</th>
                                                                    <th>Keterangan</th>
                                                                    <th>Sortir</th>
                                                                    <th>Aksi</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody></tbody>
                                                        </table>
                                                    </div>
                                                    <div class="tab-pane table-responsive-lg" id="weekly-shareline">
                                                        <table class="w-100 table-share-weekly table">
                                                            <thead>
                                                                <tr>
                                                                    <th>Label</th>
                                                                    <th>Line</th>
                                                                    <th>Team Leader</th>
                                                                    <th>Shift</th>
                                                                    <th>Supervisor</th>
                                                                    <th>Keterangan</th>
                                                                    <th>Sortir</th>
                                                                    <th>Aksi</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody></tbody>
                                                        </table>
                                                    </div>
                                                    <div class="tab-pane table-responsive-lg" id="monthly-shareline">
                                                        <table class="w-100 table-share-monthly table">
                                                            <thead>
                                                                <tr>
                                                                    <th>Label</th>
                                                                    <th>Line</th>
                                                                    <th>Team Leader</th>
                                                                    <th>Shift</th>
                                                                    <th>Supervisor</th>
                                                                    <th>Keterangan</th>
                                                                    <th>Sortir</th>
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
                    <div class="form-group">
                        <label class="form-label" for="email-address">Label</label>
                        <select class="label-select form-control form-control-lg" style="cursor: pointer;">
                            <option disabled selected value="default_option">- Cari Label -</option>
                        </select>
                    </div>
                    <div class="form-group mt-3">
                        <label class="form-label" for="fv-phone">Line</label>
                        <div class="form-control-wrap">
                            <ul class="custom-control-group line-select">
                                <li>Line Kosong</li>
                            </ul>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-xl-6 col-sm-6">
                            <div class="form-group">
                                <label class="form-label" for="email-address">Leader</label>
                                <div class="form-control-wrap">
                                    <select aria-hidden="true" class="leader-select form-control form-control-lg"
                                        data-search="on">
                                        <option disabled value="default_option">- Pilih Team Lead -</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-6 col-sm-6">
                            <div class="form-group">
                                <label class="form-label" for="default-07">Anggota Line</label>
                                <div class="form-control-wrap">
                                    <select class="user-select form-control form-control-lg"
                                        data-placeholder="Pilih Anggota" data-search="on" multiple="">
                                        <option disabled value="option_select0">- Pilih Anggota -</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="form-group mt-3">
                        <label class="form-label" for="fv-phone">Jam Kerja</label>
                        <div class="form-control-wrap">
                            <select class="shift-select form-control form-control-lg" data-search="on" id="shift"
                                name="shifts">
                                <option disabled selected value="default_option">- Pilih Shift -</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="email-address">Supervisor</label>
                        <div class="form-control-wrap">
                            <select class="supervisor-select form-control form-control-lg" data-search="on">
                                <option disabled value="default_option">- Pilih Supervisor -</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-group text-right">
                        <button class="button-save btn btn-lg btn-primary" type="submit">Simpan</button>
                    </div>
                </div>
                <div class="modal-footer bg-light text-center">
                    <p class="text-left">&copy; 2019 TruSpice Indonesia. All Rights Reserved.</p>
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
                    <div class="row">
                        <div class="col-lg-4">
                            <h4>Data Lama</h4>
                            <div class="form-group">
                                <label class="form-label">Label</label>
                                <input autocomplete="off" class="old-label-update form-control form-control-lg"
                                    disabled="disabled" style="cursor: pointer;" type="text">
                            </div>
                            <div class="form-group">
                                <label class="form-label">Line</label>
                                <input autocomplete="off" class="old-line-update form-control form-control-lg"
                                    disabled="disabled" style="cursor: pointer;" type="text">
                            </div>
                            <div class="form-group">
                                <label class="form-label">Leader</label>
                                <input autocomplete="off" class="old-leader-update form-control form-control-lg"
                                    disabled="disabled" style="cursor: pointer;" type="text">
                            </div>
                            <div class="form-group">
                                <label class="form-label">Anggota Line</label>
                                <input autocomplete="off" class="old-lines-update form-control form-control-lg"
                                    disabled="disabled" style="cursor: pointer;" type="text">
                            </div>
                            <div class="form-group">
                                <label class="form-label">Jam Kerja</label>
                                <input autocomplete="off" class="old-work-update form-control form-control-lg"
                                    disabled="disabled" style="cursor: pointer;" type="text">
                            </div>
                            <div class="form-group">
                                <label class="form-label">Supervisor</label>
                                <input autocomplete="off" class="old-supervisor-update form-control form-control-lg"
                                    disabled="disabled" style="cursor: pointer;" type="text">
                            </div>
                        </div>
                        <div class="col-lg-8">
                            <h4>Data Baru</h4>
                            <input autocomplete="off" class="form-control" hidden id="id" name="id"
                                type="number">
                            <div class="form-group">
                                <label class="form-label" for="email-address">Label</label>
                                <select class="label-select label-select-update form-control form-control-lg"
                                    style="cursor: pointer;">
                                    <option disabled selected value="default_option">- Cari Label -</option>
                                </select>
                            </div>
                            <div class="form-group mt-3">
                                <label class="form-label" for="fv-phone">Line</label>
                                <div class="form-control-wrap">
                                    <ul class="custom-control-group line-select-update">
                                        <li>Line Kosong</li>
                                    </ul>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-xl-6 col-sm-6">
                                    <div class="form-group">
                                        <label class="form-label" for="email-address">Leader</label>
                                        <div class="form-control-wrap">
                                            <select aria-hidden="true"
                                                class="leader-select leader-select-update form-control form-control-lg"
                                                data-search="on">
                                                <option disabled value="default_option">- Pilih Team Lead -</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-xl-6 col-sm-6">
                                    <div class="form-group">
                                        <label class="form-label" for="default-07">Anggota Line</label>
                                        <div class="form-control-wrap">
                                            <select class="user-select user-select-update form-control form-control-lg"
                                                data-placeholder="Pilih Anggota" data-search="on" multiple="">
                                                <option disabled value="option_select0">- Pilih Anggota -</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group mt-3">
                                <label class="form-label" for="fv-phone">Jam Kerja</label>
                                <div class="form-control-wrap">
                                    <select class="shift-select shift-select-update form-control form-control-lg"
                                        data-search="on" id="shift_update" name="shifts">
                                        <option disabled selected value="default_option">- Pilih Shift -</option>
                                    </select>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="form-label" for="email-address">Supervisor</label>
                                <div class="form-control-wrap">
                                    <select class="supervisor-select supervisor-select-update form-control form-control-lg"
                                        data-search="on">
                                        <option disabled value="default_option">- Pilih Supervisor -</option>
                                    </select>
                                </div>
                            </div>
                            <div class="form-group text-right">
                                <button class="button-update btn btn-lg btn-primary" type="submit">Simpan</button>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light text-center">
                    <p class="text-left">&copy; 2019 TruSpice Indonesia. All Rights Reserved.</p>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modal-print">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Laporan Harian Produksi - Summary</h5>
                    <button aria-label="Close" class="close button-close-modal" data-dismiss="modal">
                        <em class="icon ni ni-cross"></em>
                    </button>
                </div>
                <div class="modal-body">
                    <form class="form-validate is-alter">
                        <div class="form-group">
                            <label class="form-label">No. PO / Label</label>
                            <div class="form-control-wrap">
                                <select class="label-select form-control" data-search="on"></select>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-lg">
                                <label class="form-label">Shift</label>
                                <div class="form-control-wrap">
                                    <select class="shift-select form-control" data-search="on"></select>
                                </div>
                            </div>
                            <div class="col-lg">
                                <label class="form-label">Supervisor</label>
                                <div class="form-control-wrap">
                                    <select class="supervisor-select form-control" data-search="on"></select>
                                </div>
                            </div>
                        </div>
                        <div class="row text-right">
                            <div class="col">
                                <div class="form-group mt-3 text-right">
                                    <button class="btn-summary-print btn btn-lg btn-success" type="submit"><em
                                            class="icon ni ni-file-xls mr-2"></em>Excel</button>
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

    <div class="modal fade" id="modal-print-po">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Laporan Harian Produksi - Summary PO</h5>
                    <button aria-label="Close" class="close button-close-modal" data-dismiss="modal">
                        <em class="icon ni ni-cross"></em>
                    </button>
                </div>
                <div class="modal-body">
                    <form class="form-validate is-alter">
                        <div class="form-group">
                            <label class="form-label">No. PO / Label</label>
                            <div class="form-control-wrap">
                                <select class="po-select form-control" data-search="on"></select>
                            </div>
                        </div>
                        <div class="row text-right">
                            <div class="col">
                                <div class="form-group mt-3 text-right">
                                    <button class="btn-summary-print-po btn btn-lg btn-success" type="submit"><em
                                            class="icon ni ni-file-xls mr-2"></em>Excel</button>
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

    <div class="modal fade" id="modal-sh">
        <div class="modal-dialog modal-md" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Sisa Hasil Global</h5>
                    <button aria-label="Close" class="close button-close-modal" data-dismiss="modal">
                        <em class="icon ni ni-cross"></em>
                    </button>
                </div>
                <div class="modal-body">
                    <form class="form-validate is-alter">
                        <div class="form-group">
                            <label class="form-label">No. PO / Label</label>
                            <div class="form-control-wrap">
                                <select class="po-select form-control" data-search="on"></select>
                            </div>
                        </div>
                        <div class="row text-right">
                            <div class="col">
                                <div class="form-group mt-3 text-right">
                                    <button class="sh-next btn btn-lg btn-primary" data-dismiss="modal"
                                        data-target="#modal-sh-next" data-toggle="modal" type="button"><em
                                            class="icon ni ni-arrow-from-right mr-2"></em>Next</button>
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

    <div class="modal fade" id="modal-sh-next">
        <div class="modal-dialog modal-xl" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Data Sisa Hasil</h5>
                    <button aria-label="Close" class="close button-close-modal" data-dismiss="modal">
                        <em class="icon ni ni-cross"></em>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="col-xxl-12">
                        <div class="card card-preview">
                            <div class="card-inner">
                                <div class="alert alert-pro alert-danger mb-3" role="alert">
                                    <div class="alert-text">
                                        <h6>Attention</h6>
                                        <small class="text-secondary"><em
                                                class="icon ni ni-bullet-fill mr-1"></em>Pastikan data yang disimpan adalah
                                            <strong style="font-style: italic">data final</strong>.</small> <br>
                                        <small class="text-secondary"><em class="icon ni ni-bullet-fill mr-1"></em>Data
                                            yang telah disimpan
                                            <strong style="font-style: italic">tidak dapat dihapus</strong></small>
                                    </div>
                                </div>
                                <ul class="nav nav-tabs">
                                    <li class="nav-item">
                                        <a class="nav-link active tab-sh-finish-toggler" data-toggle="tab"
                                            href="#tab-sh-finish">Finish Goods</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link tab-sh-reject-toggler" data-toggle="tab"
                                            href="#tab-sh-reject">Reject</a>
                                    </li>
                                    {{-- <li class="nav-item">
                                        <a class="nav-link tab-sh-history-toggler" data-toggle="tab" href="#tab-sh-history">History</a>
                                    </li> --}}
                                    <li class="nav-item">
                                        <a class="nav-link tab-sh-packing-toggler" data-toggle="tab"
                                            href="#tab-sh-packing">Packing</a>
                                    </li>
                                </ul>
                                <div class="tab-content">
                                    <div class="tab-pane active" id="tab-sh-finish">
                                        <div class="table-responsive">
                                            <table class="display w-100 table-sh-finish table-striped table">
                                                <thead>
                                                    <tr>
                                                        {{-- <th class="text-center">No.</th> --}}
                                                        <th class="text-center">By Product</th>
                                                        <th class="text-center">Label (Y)</th>
                                                        {{-- <th class="text-center">Copy</th> --}}
                                                        <th class="text-center">Sisa Hasil (Kg)</th>
                                                        <th class="text-center">Ketentuan Karung</th>
                                                        <th class="text-center">Hasil</th>
                                                        <th class="text-center">Printed By</th>
                                                        <th class="text-center">Save</th>
                                                        <th class="text-center">Reset</th>
                                                    </tr>
                                                </thead>
                                                <tbody class="table-body">
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                    <div class="tab-pane" id="tab-sh-reject">
                                        <ul class="nav nav-tabs">
                                            <li class="nav-item">
                                                <a class="nav-link active tab-sh-sorting-cutting-toggler"
                                                    data-toggle="tab" href="#tab-sh-sorting-cutting">Sortir / Cutting</a>
                                            </li>
                                            <li class="nav-item">
                                                <a class="nav-link tab-sh-ultraviolet-toggler" data-toggle="tab"
                                                    href="#tab-sh-ultraviolet">Ultraviolet</a>
                                            </li>
                                        </ul>
                                        <div class="tab-content">
                                            <div class="tab-pane active" id="tab-sh-sorting-cutting">
                                                <div class="table-responsive-xl">
                                                    <table class="display w-100 table-sh-sorting-cutting table">
                                                        <thead>
                                                            <tr>
                                                                {{-- <th>No.</th> --}}
                                                                <th>By Product</th>
                                                                <th>Label (Z)</th>
                                                                <th>Total Sisa Hasil (Kg)</th>
                                                                <th>Printed By</th>
                                                                <th>Aksi</th>
                                                                <th>Reset</th>
                                                                <th>Copy</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody class="table-body">
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                            <div class="tab-pane" id="tab-sh-ultraviolet">
                                                <div class="table-responsive-xl">
                                                    <table class="display w-100 table-sh-ultraviolet-reject table">
                                                        <thead>
                                                            <tr>
                                                            <tr>
                                                                {{-- <th>No.</th> --}}
                                                                <th>By Product</th>
                                                                <th>Label (Z)</th>
                                                                <th>Total Sisa Hasil (Kg)</th>
                                                                <th>Printed By</th>
                                                                <th>Aksi</th>
                                                                <th>Reset</th>
                                                                <th>Copy</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody class="table-body">
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    {{-- <div class="tab-pane" id="tab-sh-history">
                                        <ul class="nav nav-tabs">
                                            <li class="nav-item">
                                                <a class="nav-link active tab-sh-history-finish-toggler" data-toggle="tab" href="#tab-sh-history-finish">Finish Goods</a>
                                            </li>
                                            <li class="nav-item">
                                                <a class="nav-link tab-sh-history-reject-toggler" data-toggle="tab" href="#tab-sh-history-reject">Reject</a>
                                            </li>
                                            <li class="nav-item">
                                                <a class="nav-link tab-sh-history-sorting-cutting-toggler" data-toggle="tab" href="#tab-sh-history-sorting-cutting">Sortir / Cutting</a>
                                            </li>
                                        </ul>
                                        <div class="tab-content">
                                            <div class="tab-pane active" id="tab-sh-history-finish">
                                                <div class="table-responsive">
                                                    <table class="display w-100 table-sh-history-finish table-striped table">
                                                        <thead>
                                                            <tr>
                                                                <th class="text-center">By Product</th>
                                                                <th class="text-center">Label (Y)</th>
                                                                <th class="text-center">Sisa Hasil</th>
                                                                <th class="text-center">Ketentuan Karung</th>
                                                                <th class="text-center">Hasil</th>
                                                                <th class="text-center">Printed By</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody class="table-body">
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                            <div class="tab-pane" id="tab-sh-history-reject">
                                                <div class="table-responsive">
                                                    <table class="display w-100 table-sh-history-reject table-striped table">
                                                        <thead>
                                                            <tr>
                                                                <th class="text-center">By Product</th>
                                                                <th class="text-center">Label (Z)</th>
                                                                <th class="text-center">Sisa Hasil</th>
                                                                <th class="text-center">Printed By</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody class="table-body">
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                            <div class="tab-pane" id="tab-sh-history-sorting-cutting">
                                                <div class="table-responsive">
                                                    <table class="display w-100 table-sh-history-sorting-cutting table-striped table">
                                                        <thead>
                                                            <tr>
                                                                <th class="text-center">By Product</th>
                                                                <th class="text-center">Label (Z)</th>
                                                                <th class="text-center">Sisa Hasil</th>
                                                                <th class="text-center">Printed By</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody class="table-body">
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                    </div> --}}
                                    <div class="tab-pane" id="tab-sh-packing">
                                        <div class="table-responsive">
                                            <table class="display w-100 table-sh-packing table-striped table">
                                                <thead>
                                                    <tr>
                                                        {{-- <th class="text-center">No.</th> --}}
                                                        <th class="text-center">By Product</th>
                                                        <th class="text-center">Label (Y)</th>
                                                        {{-- <th class="text-center">Copy</th> --}}
                                                        <th class="text-center">Sisa Hasil (Kg)</th>
                                                        <th class="text-center">Ketentuan Karung</th>
                                                        <th class="text-center">Hasil</th>
                                                        <th class="text-center">Printed By</th>
                                                        <th class="text-center">Save</th>
                                                        <th class="text-center">Reset</th>
                                                    </tr>
                                                </thead>
                                                <tbody class="table-body">
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row text-right">
                            <div class="col">
                                <div class="form-group mt-3 text-right">
                                    <button class="sh-back btn btn-lg btn-primary" data-dismiss="modal"
                                        data-target="#modal-sh" data-toggle="modal" type="button"><em
                                            class="icon ni ni-arrow-from-left mr-2"></em>Kembali</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light mt-2">
                    <p class="text-left">&copy; 2019 TruSpices Indonesia. All Rights Reserved.</p>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('script')
    <script src="https://cdn.datatables.net/1.12.1/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.12.1/js/dataTables.bootstrap4.min.js"></script>
    <script src="{{ asset('lib/js/rowsgroup.datatable.min.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script>
        function resetInputForm() {
            $('.label-select').val('');
            $('.leader-select').val('');
            $('.user-select').val('');
            $('.supervisor-select').val('');
            /* $('input:radio[name=lines]').val('');
            $('input:radio[name=shifts]').val('');
            $('input:radio[name=lines_update]').val('');
            $('input:radio[name=shifts_update]').val(''); */
        }

        function reloadLines(data) {
            $.ajaxSetup({
                headers: {
                    'csrftoken': '{{ csrf_token() }}'
                }
            });
            var token = '{{ Session::token() }}';
            $.ajax({
                url: '{{ route('lines-share-line') }}',
                method: 'GET',
                _token: token,
                data: {},
                async: true,
                dataType: 'json',
                beforeSend: function() {
                    $('.line-select').html('Loading Data Line...');
                },
                success: function(data) {
                    $.each(data.elements, function(index, value) {
                        $('.line-select').html(value.elements);
                    });
                },
                error: function(data, xhr, status, error) {
                    errorMessageToast();
                    //error.play();
                    //clearconsole();
                }
            });
            return data;
        }

        function reloadLinesUpdate(data) {
            $.ajaxSetup({
                headers: {
                    'csrftoken': '{{ csrf_token() }}'
                }
            });
            var token = '{{ Session::token() }}';
            $.ajax({
                url: '{{ route('lines-update-share-line') }}',
                method: 'GET',
                _token: token,
                data: {},
                async: true,
                dataType: 'json',
                beforeSend: function() {
                    $('.line-select-update').html('Loading Data Line...');
                },
                success: function(data) {
                    $.each(data.elements, function(index, value) {
                        $('.line-select-update').html(value.elements);
                    });
                },
                error: function(data, xhr, status, error) {
                    errorMessageToast();
                    //error.play();
                    //clearconsole();
                }
            });
            return data;
        }

        function reloadCountShareLine(data) {
            $.ajaxSetup({
                headers: {
                    'csrftoken': '{{ csrf_token() }}'
                }
            });
            var token = '{{ Session::token() }}';
            $.ajax({
                url: '{{ route('count-share-line') }}',
                method: 'GET',
                _token: token,
                data: {},
                async: true,
                dataType: 'json',
                beforeSend: function() {
                    $('.total-production').html();
                },
                success: function(data) {
                    $('.total-production').html(data.count);
                },
                error: function(data, xhr, status, error) {
                    errorMessageToast();
                    //error.play();
                    //clearconsole();
                }
            });
            return data;
        }

        function reloadTableFinishUV(idp, idl) {
            $.ajaxSetup({
                headers: {
                    'csrftoken': '{{ csrf_token() }}'
                }
            });
            var token = '{{ Session::token() }}';
            var url_sh_finish = '{{ route('sh-finish-ultraviolet', [':idp', ':idl']) }}';
            url_sh_finish = url_sh_finish.replace(':idp', idp);
            url_sh_finish = url_sh_finish.replace(':idl', idl);
            $.ajax({
                url: url_sh_finish,
                method: 'GET',
                _token: token,
                async: true,
                dataType: 'json',
                beforeSend: function() {
                    var table_sh_finish = $('.table-sh-finish').DataTable();
                    table_sh_finish.destroy();
                },
                success: function(data) {
                    table_sh_finish = $('.table-sh-finish').DataTable({
                        data: data,
                        columns: [{
                                data: 'product',
                                orderable: true,
                                searchable: true
                            },
                            {
                                data: 'label',
                                orderable: true,
                                searchable: true
                            },
                            {
                                data: 'remaining_result',
                                orderable: true,
                                searchable: true
                            },
                            {
                                data: 'sack',
                                orderable: true,
                                searchable: true
                            },
                            {
                                data: 'result',
                                orderable: true,
                                searchable: true
                            },
                            {
                                data: 'printed',
                                orderable: true,
                                searchable: true
                            },
                            {
                                data: 'save',
                                orderable: false,
                                searchable: false
                            },
                            {
                                data: 'reset',
                                orderable: false,
                                searchable: false
                            },
                        ]
                    });
                },
                'rowsGroup': [0, 3, 4, 5, 6, 7],
                error: function(data, xhr, status, error) {
                    errorMessageToast();
                    //error.play();
                    //clearconsole();
                }
            });
        }

        function reloadTablePackingUV(idp, idl) {
            $.ajaxSetup({
                headers: {
                    'csrftoken': '{{ csrf_token() }}'
                }
            });
            var token = '{{ Session::token() }}';
            var url_sh_packing = '{{ route('sh-packing-ultraviolet', [':idp', ':idl']) }}';
            url_sh_packing = url_sh_packing.replace(':idp', idp);
            url_sh_packing = url_sh_packing.replace(':idl', idl);
            $.ajax({
                url: url_sh_packing,
                method: 'GET',
                _token: token,
                async: true,
                dataType: 'json',
                beforeSend: function() {
                    var table_sh_packing = $('.table-sh-packing').DataTable();
                    table_sh_packing.destroy();
                },
                success: function(data) {
                    table_sh_packing = $('.table-sh-packing').DataTable({
                        data: data,
                        columns: [{
                                data: 'product',
                                orderable: true,
                                searchable: true
                            },
                            {
                                data: 'label',
                                orderable: true,
                                searchable: true
                            },
                            {
                                data: 'remaining_result',
                                orderable: true,
                                searchable: true
                            },
                            {
                                data: 'sack',
                                orderable: true,
                                searchable: true
                            },
                            {
                                data: 'result',
                                orderable: true,
                                searchable: true
                            },
                            {
                                data: 'printed',
                                orderable: true,
                                searchable: true
                            },
                            {
                                data: 'save',
                                orderable: false,
                                searchable: false
                            },
                            {
                                data: 'reset',
                                orderable: false,
                                searchable: false
                            },
                        ]
                    });
                },
                'rowsGroup': [0, 3, 4, 5, 6, 7],
                error: function(data, xhr, status, error) {
                    errorMessageToast();
                    //error.play();
                    //clearconsole();
                }
            });
        }

        function reloadTableRejectSCUV(idp, idl) {
            $.ajaxSetup({
                headers: {
                    'csrftoken': '{{ csrf_token() }}'
                }
            });
            var token = '{{ Session::token() }}';
            var url_sh_reject_sc = '{{ route('sh-sorting-cutting-ultraviolet', [':idp', ':idl']) }}';
            url_sh_reject_sc = url_sh_reject_sc.replace(':idp', idp);
            url_sh_reject_sc = url_sh_reject_sc.replace(':idl', idl);
            $.ajax({
                url: url_sh_reject_sc,
                method: 'GET',
                _token: token,
                async: true,
                dataType: 'json',
                beforeSend: function() {
                    var table_sh_reject_sc = $('.table-sh-sorting-cutting').DataTable();
                    table_sh_reject_sc.destroy();
                },
                success: function(data) {
                    table_sh_reject_sc = $('.table-sh-sorting-cutting').DataTable({
                        data: data,
                        columns: [{
                                data: 'product',
                                orderable: true,
                                searchable: true
                            },
                            {
                                data: 'label',
                                orderable: true,
                                searchable: true
                            },
                            {
                                data: 'remaining_result',
                                orderable: true,
                                searchable: true
                            },
                            {
                                data: 'printed',
                                orderable: true,
                                searchable: true
                            },
                            {
                                data: 'save',
                                orderable: false,
                                searchable: false
                            },
                            {
                                data: 'reset',
                                orderable: false,
                                searchable: false
                            },
                            {
                                data: 'copy',
                                orderable: false,
                                searchable: false
                            }
                        ]
                    });
                },
                error: function(data, xhr, status, error) {
                    errorMessageToast();
                    //error.play();
                    //clearconsole();
                }
            });
        }

        function reloadTableRejectUV(idp, idl) {
            $.ajaxSetup({
                headers: {
                    'csrftoken': '{{ csrf_token() }}'
                }
            });
            var token = '{{ Session::token() }}';
            var url_sh_reject_uv = '{{ route('sh-reject-ultraviolet', [':idp', ':idl']) }}';
            url_sh_reject_uv = url_sh_reject_uv.replace(':idp', idp);
            url_sh_reject_uv = url_sh_reject_uv.replace(':idl', idl);
            $.ajax({
                url: url_sh_reject_uv,
                method: 'GET',
                _token: token,
                async: true,
                dataType: 'json',
                beforeSend: function() {
                    var table_sh_reject_uv = $('.table-sh-ultraviolet-reject').DataTable();
                    table_sh_reject_uv.destroy();
                },
                success: function(data) {
                    table_sh_reject_uv = $('.table-sh-ultraviolet-reject').DataTable({
                        data: data,
                        columns: [{
                                data: 'product',
                                orderable: true,
                                searchable: true
                            },
                            {
                                data: 'label',
                                orderable: true,
                                searchable: true
                            },
                            {
                                data: 'remaining_result',
                                orderable: true,
                                searchable: true
                            },
                            {
                                data: 'printed',
                                orderable: true,
                                searchable: true
                            },
                            {
                                data: 'save',
                                orderable: false,
                                searchable: false
                            },
                            {
                                data: 'reset',
                                orderable: false,
                                searchable: false
                            },
                            {
                                data: 'copy',
                                orderable: false,
                                searchable: false
                            }
                        ]
                    });
                },
                error: function(data, xhr, status, error) {
                    errorMessageToast();
                    //error.play();
                    //clearconsole();
                }
            });
        }

        function reloadTableHistoryFinishUV(idp, idl) {
            $.ajaxSetup({
                headers: {
                    'csrftoken': '{{ csrf_token() }}'
                }
            });
            var token = '{{ Session::token() }}';
            var url_sh_finish = '{{ route('sh-history-finish-ultraviolet', [':idp', ':idl']) }}';
            url_sh_finish = url_sh_finish.replace(':idp', idp);
            url_sh_finish = url_sh_finish.replace(':idl', idl);
            $.ajax({
                url: url_sh_finish,
                method: 'GET',
                _token: token,
                async: true,
                dataType: 'json',
                beforeSend: function() {
                    var table_sh_history_finish = $('.table-sh-history-finish').DataTable();
                    table_sh_history_finish.destroy();
                },
                success: function(data) {
                    table_sh_history_finish = $('.table-sh-history-finish').DataTable({
                        data: data,
                        columns: [{
                                data: 'product',
                                orderable: true,
                                searchable: true
                            },
                            {
                                data: 'label',
                                orderable: true,
                                searchable: true
                            },
                            {
                                data: 'remaining_result',
                                orderable: true,
                                searchable: true
                            },
                            {
                                data: 'sack',
                                orderable: true,
                                searchable: true
                            },
                            {
                                data: 'result',
                                orderable: true,
                                searchable: true
                            },
                            {
                                data: 'printed',
                                orderable: true,
                                searchable: true
                            },
                        ],
                        rowsGroup: [0]
                    });
                },
                error: function(data, xhr, status, error) {
                    errorMessageToast();
                    //error.play();
                    //clearconsole();
                }
            });
        }

        function reloadTableHistoryRejectUV(idp, idl) {
            $.ajaxSetup({
                headers: {
                    'csrftoken': '{{ csrf_token() }}'
                }
            });
            var token = '{{ Session::token() }}';
            var url_sh_reject = '{{ route('sh-history-reject-ultraviolet', [':idp', ':idl']) }}';
            url_sh_reject = url_sh_reject.replace(':idp', idp);
            url_sh_reject = url_sh_reject.replace(':idl', idl);
            $.ajax({
                url: url_sh_reject,
                method: 'GET',
                _token: token,
                async: true,
                dataType: 'json',
                beforeSend: function() {
                    var table_sh_history_reject = $('.table-sh-history-reject').DataTable();
                    table_sh_history_reject.destroy();
                },
                success: function(data) {
                    table_sh_history_reject = $('.table-sh-history-reject').DataTable({
                        data: data,
                        columns: [{
                                data: 'product',
                                orderable: true,
                                searchable: true
                            },
                            {
                                data: 'label',
                                orderable: true,
                                searchable: true
                            },
                            {
                                data: 'remaining_result',
                                orderable: true,
                                searchable: true
                            },
                            {
                                data: 'printed',
                                orderable: true,
                                searchable: true
                            },
                        ],
                        rowsGroup: [0]
                    });
                },
                error: function(data, xhr, status, error) {
                    errorMessageToast();
                    //error.play();
                    //clearconsole();
                }
            });
        }

        function reloadTableHistorySortingCuttingUV(idp, idl) {
            $.ajaxSetup({
                headers: {
                    'csrftoken': '{{ csrf_token() }}'
                }
            });
            var token = '{{ Session::token() }}';
            var url_sh_reject = '{{ route('sh-history-sorting-cutting-ultraviolet', [':idp', ':idl']) }}';
            url_sh_reject = url_sh_reject.replace(':idp', idp);
            url_sh_reject = url_sh_reject.replace(':idl', idl);
            $.ajax({
                url: url_sh_reject,
                method: 'GET',
                _token: token,
                async: true,
                dataType: 'json',
                beforeSend: function() {
                    var table_sh_history_sorting_cutting = $('.table-sh-history-sorting-cutting').DataTable();
                    table_sh_history_sorting_cutting.destroy();
                },
                success: function(data) {
                    table_sh_history_sorting_cutting = $('.table-sh-history-sorting-cutting').DataTable({
                        data: data,
                        columns: [{
                                data: 'product',
                                orderable: true,
                                searchable: true
                            },
                            {
                                data: 'label',
                                orderable: true,
                                searchable: true
                            },
                            {
                                data: 'remaining_result',
                                orderable: true,
                                searchable: true
                            },
                            {
                                data: 'printed',
                                orderable: true,
                                searchable: true
                            },
                        ],
                        rowsGroup: [0]
                    });
                },
                error: function(data, xhr, status, error) {
                    errorMessageToast();
                    //error.play();
                    //clearconsole();
                }
            });
        }
        $(document).ready(function() {
            $.ajaxSetup({
                headers: {
                    'csrftoken': '{{ csrf_token() }}'
                }
            });
            var token = '{{ Session::token() }}';
            reloadLines();
            reloadLinesUpdate();
            reloadCountShareLine();
            var table_sh_finish = $('.table-sh-finish').DataTable();
            table_sh_finish.destroy();
            var table_sh_packing = $('.table-sh-finish').DataTable();
            table_sh_packing.destroy();
            var table_sh_reject_sc = $('.table-sh-sorting-cutting').DataTable();
            table_sh_reject_sc.destroy();
            var table_sh_reject_uv = $('.table-sh-ultraviolet-reject').DataTable();
            table_sh_reject_uv.destroy();
            var table_sh_history_finish = $('.table-sh-history-finish').DataTable();
            table_sh_history_finish.destroy();
            var table_sh_history_reject = $('.table-sh-history-reject').DataTable();
            table_sh_history_reject.destroy();
            var table_sh_history_sorting_cutting = $('.table-sh-history-sorting-cutting').DataTable();
            table_sh_history_sorting_cutting.destroy();
            $('.shift-select').select2({
                placeholder: 'Pilih Shift',
                ajax: {
                    url: '{{ route('shift-share-line') }}',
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
            $('.line-select-summary').select2({
                placeholder: 'Pilih Shift',
                ajax: {
                    url: '{{ route('lines-other-share-line') }}',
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
            $('.label-select').select2({
                placeholder: 'Pilih Label',
                ajax: {
                    url: '{{ route('label-share-line') }}',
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
            $('.leader-select').select2({
                placeholder: 'Pilih Leader',
                ajax: {
                    url: '{{ route('leader-share-line') }}',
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
            $('.user-select').select2({
                placeholder: 'Pilih User',
                ajax: {
                    url: '{{ route('user-share-line') }}',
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
            $('.supervisor-select').select2({
                placeholder: 'Pilih Supervisor',
                ajax: {
                    url: '{{ route('supervisor-share-line') }}',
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
            $('.po-select').select2({
                placeholder: 'Pilih Label',
                ajax: {
                    url: '{{ route('label-po') }}',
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
            var table_share_all = $('.table-share-all').DataTable({
                autoWidth: true,
                processing: true,
                serverSide: true,
                ajax: '{{ route('all-share-line') }}',
                headers: {
                    'CSRFToken': token
                },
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
                        name: 'users_leader.name',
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
                        name: 'users_supervisor.name',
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
                        data: 'sorting',
                        name: 'sorting',
                        orderable: false,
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
            var table_share_today = $('.table-share-today').DataTable({
                autoWidth: true,
                processing: true,
                serverSide: true,
                ajax: '{{ route('today-share-line') }}',
                headers: {
                    'CSRFToken': token
                },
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
                        name: 'users_leader.name',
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
                        name: 'users_supervisor.name',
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
                        data: 'sorting',
                        name: 'sorting',
                        orderable: false,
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
            var table_share_yesterday = $('.table-share-yesterday').DataTable({
                autoWidth: true,
                processing: true,
                serverSide: true,
                ajax: '{{ route('yesterday-share-line') }}',
                headers: {
                    'CSRFToken': token
                },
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
                        name: 'users_leader.name',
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
                        name: 'users_supervisor.name',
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
                        data: 'sorting',
                        name: 'sorting',
                        orderable: false,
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
            var table_share_weekly = $('.table-share-weekly').DataTable({
                autoWidth: true,
                processing: true,
                serverSide: true,
                ajax: '{{ route('weekly-share-line') }}',
                headers: {
                    'CSRFToken': token
                },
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
                        name: 'users_leader.name',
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
                        name: 'users_supervisor.name',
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
                        data: 'sorting',
                        name: 'sorting',
                        orderable: false,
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
            var table_share_monthly = $('.table-share-monthly').DataTable({
                autoWidth: true,
                processing: true,
                serverSide: true,
                ajax: '{{ route('monthly-share-line') }}',
                headers: {
                    'CSRFToken': token
                },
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
                        name: 'users_leader.name',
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
                        name: 'users_supervisor.name',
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
                        data: 'sorting',
                        name: 'sorting',
                        orderable: false,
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
            $(document).on('click', '.add-form', function(e) {
                reloadLines();
                reloadCountShareLine();
            });
            $(document).on('click', '.button-save', function(e) {
                e.preventDefault();
                var id_label = $('.label-select').val();
                var line = $('input:radio[name=lines]:checked').val();
                var id_leader = $('.leader-select').val();
                var id_user_line = $('.user-select').val();
                var id_supervisor = $('.supervisor-select').val();
                /* var shift = $('input:radio[name=shifts]:checked').val(); */
                var shift = $('.shift-select').val();
                $.ajax({
                    url: '{{ route('tambah-share-line') }}',
                    method: 'GET',
                    _token: token,
                    data: {
                        id_label: id_label,
                        line: line,
                        id_leader: id_leader,
                        id_user_line: id_user_line,
                        id_supervisor: id_supervisor,
                        shift: shift
                    },
                    async: true,
                    dataType: 'json',
                    beforeSend: function() {},
                    success: function(data) {
                        if (data.code == 0) {
                            $('.table-share-all').DataTable().ajax.reload(null, false);
                            $('.table-share-today').DataTable().ajax.reload(null, false);
                            $('.table-share-yesterday').DataTable().ajax.reload(null, false);
                            $('.table-share-weekly').DataTable().ajax.reload(null, false);
                            $('.table-share-monthly').DataTable().ajax.reload(null, false);
                            reloadCountShareLine();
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
                            $('.table-share-all').DataTable().ajax.reload(null, false);
                            $('.table-share-today').DataTable().ajax.reload(null, false);
                            $('.table-share-yesterday').DataTable().ajax.reload(null, false);
                            $('.table-share-weekly').DataTable().ajax.reload(null, false);
                            $('.table-share-monthly').DataTable().ajax.reload(null, false);
                            reloadCountShareLine();
                            reloadDotsNotifications();
                            //getLabel();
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
                resetInputForm();
                reloadLinesUpdate();
                var id = $(this).data('id');
                var id_label = $(this).data('label');
                var line = $(this).data('line');
                var id_leader = $(this).data('user-leader');
                var id_user_line = $(this).data('user-line');
                var id_supervisor = $(this).data('user-supervisor');
                var shift = $(this).data('shift');
                $('.old-label-update').val(id_label);
                $('.old-line-update').val(line);
                $('.old-leader-update').val(id_leader);
                $('.old-lines-update').val(id_user_line);
                $('.old-supervisor-update').val(id_supervisor);
                $('.old-work-update').val(shift);
                $('#id').val(id);
            });
            $(document).on('click', '.button-update', function(e) {
                e.preventDefault();
                var id = $('#id').val();
                var id_label_update = $('.label-select-update').val();
                var line_update = $('input:radio[name=lines_update]:checked').val();
                var id_leader_update = $('.leader-select-update').val();
                var id_user_line_update = $('.user-select-update').val();
                var id_supervisor_update = $('.supervisor-select-update').val();
                //var shift_update = $('input:radio[name=shifts_update]:checked').val();
                var shift_update = $('.shift-select-update').val();
                var url_update = '{{ route('update-share-line', ':id') }}';
                url_update = url_update.replace(':id', id);
                $.ajax({
                    url: url_update,
                    method: 'GET',
                    _token: token,
                    data: {
                        id: id,
                        id_label: id_label_update,
                        line: line_update,
                        id_leader: id_leader_update,
                        id_user_line: id_user_line_update,
                        id_supervisor: id_supervisor_update,
                        shift: shift_update
                    },
                    async: true,
                    dataType: 'json',
                    beforeSend: function() {},
                    success: function(data) {
                        if (data.code == 0) {
                            $('.table-share-all').DataTable().ajax.reload(null, false);
                            $('.table-share-today').DataTable().ajax.reload(null, false);
                            $('.table-share-yesterday').DataTable().ajax.reload(null, false);
                            $('.table-share-weekly').DataTable().ajax.reload(null, false);
                            $('.table-share-monthly').DataTable().ajax.reload(null, false);
                            reloadCountShareLine();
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
                            $('.table-share-all').DataTable().ajax.reload(null, false);
                            $('.table-share-today').DataTable().ajax.reload(null, false);
                            $('.table-share-yesterday').DataTable().ajax.reload(null, false);
                            $('.table-share-weekly').DataTable().ajax.reload(null, false);
                            $('.table-share-monthly').DataTable().ajax.reload(null, false);
                            reloadCountShareLine();
                            reloadDotsNotifications();
                            resetInputForm();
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
                var url = '{{ route('hapus-share-line', ':id') }}';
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
                            enctype: 'multipart/form-data',
                            data: {
                                id: id,
                            },
                            async: true,
                            dataType: 'json',
                            beforeSend: function() {},
                            success: function(data) {
                                if (data.code == 0) {
                                    $('.table-share-all').DataTable().ajax.reload(null,
                                        false);
                                    $('.table-share-today').DataTable().ajax.reload(
                                        null, false);
                                    $('.table-share-yesterday').DataTable().ajax.reload(
                                        null, false);
                                    $('.table-share-weekly').DataTable().ajax.reload(
                                        null, false);
                                    $('.table-share-monthly').DataTable().ajax.reload(
                                        null, false);
                                    reloadCountShareLine();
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
                                } else if (data.code == 2) {
                                    $('.table-share-all').DataTable().ajax.reload(null,
                                        false);
                                    reloadCountShareLine();
                                    Swal.fire({
                                        position: 'top-end',
                                        icon: 'warning',
                                        title: data.message,
                                        showConfirmButton: false,
                                        timer: 5000,
                                        toast: true
                                    });
                                    //error.play();
                                    //clearconsole();
                                } else if (data.code == 1) {
                                    $('.table-share-all').DataTable().ajax.reload(null,
                                        false);
                                    $('.table-share-today').DataTable().ajax.reload(
                                        null, false);
                                    $('.table-share-yesterday').DataTable().ajax.reload(
                                        null, false);
                                    $('.table-share-weekly').DataTable().ajax.reload(
                                        null, false);
                                    $('.table-share-monthly').DataTable().ajax.reload(
                                        null, false);
                                    reloadCountShareLine();
                                    reloadDotsNotifications();
                                    resetInputForm();
                                    Swal.fire({
                                        position: 'top-end',
                                        icon: 'success',
                                        title: data.message,
                                        showConfirmButton: false,
                                        timer: 3000,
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
                        reloadCountTransferProduction();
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
            $(document).on('click', '.tab-sh-finish-toggler', function(e) {
                e.preventDefault();
                // var id_production = $(this).closest('#modal-sh-next').data('id-production');
                // var id_label = $(this).closest('#modal-sh-next').data('id-label');
                $('.table-share-all').DataTable().ajax.reload(null, false);
                $('.table-share-today').DataTable().ajax.reload(null, false);
                $('.table-share-yesterday').DataTable().ajax.reload(null, false);
                $('.table-share-weekly').DataTable().ajax.reload(null, false);
                $('.table-share-monthly').DataTable().ajax.reload(null, false);
                // reloadTableFinishUV(id_production, id_label);
                // reloadTableRejectSCUV(id_production, id_label);
                // reloadTableRejectUV(id_production, id_label);
                // reloadTableHistoryFinishUV(id_production, id_label);
                // reloadTableHistoryRejectUV(id_production, id_label);
                // reloadTableHistorySortingCuttingUV(id_production, id_label);
                // reloadTablePackingUV(id_production, id_label);
                reloadCountShareLine();
            });
            $(document).on('click', '.tab-sh-reject-toggler', function(e) {
                e.preventDefault();
                // var id_production = $(this).closest('#modal-sh-next').data('id-production');
                // var id_label = $(this).closest('#modal-sh-next').data('id-label');
                $('.table-share-all').DataTable().ajax.reload(null, false);
                $('.table-share-today').DataTable().ajax.reload(null, false);
                $('.table-share-yesterday').DataTable().ajax.reload(null, false);
                $('.table-share-weekly').DataTable().ajax.reload(null, false);
                $('.table-share-monthly').DataTable().ajax.reload(null, false);
                // reloadTableFinishUV(id_production, id_label);
                // reloadTableRejectSCUV(id_production, id_label);
                // reloadTableRejectUV(id_production, id_label);
                // reloadTableHistoryFinishUV(id_production, id_label);
                // reloadTableHistoryRejectUV(id_production, id_label);
                // reloadTableHistorySortingCuttingUV(id_production, id_label);
                // reloadTablePackingUV(id_production, id_label);
                reloadCountShareLine();
            });
            $(document).on('click', '.tab-sh-history-toggler', function(e) {
                e.preventDefault();
                // var id_production = $(this).closest('#modal-sh-next').data('id-production');
                // var id_label = $(this).closest('#modal-sh-next').data('id-label');
                $('.table-share-all').DataTable().ajax.reload(null, false);
                $('.table-share-today').DataTable().ajax.reload(null, false);
                $('.table-share-yesterday').DataTable().ajax.reload(null, false);
                $('.table-share-weekly').DataTable().ajax.reload(null, false);
                $('.table-share-monthly').DataTable().ajax.reload(null, false);
                // reloadTableFinishUV(id_production, id_label);
                // reloadTableRejectSCUV(id_production, id_label);
                // reloadTableRejectUV(id_production, id_label);
                // reloadTableHistoryFinishUV(id_production, id_label);
                // reloadTableHistoryRejectUV(id_production, id_label);
                // reloadTableHistorySortingCuttingUV(id_production, id_label);
                // reloadTablePackingUV(id_production, id_label);
                reloadCountShareLine();
            });
            $(document).on('click', '.tab-sh-sorting-cutting-toggler', function(e) {
                e.preventDefault();
                // var id_production = $(this).closest('#modal-sh-next').data('id-production');
                // var id_label = $(this).closest('#modal-sh-next').data('id-label');
                $('.table-share-all').DataTable().ajax.reload(null, false);
                $('.table-share-today').DataTable().ajax.reload(null, false);
                $('.table-share-yesterday').DataTable().ajax.reload(null, false);
                $('.table-share-weekly').DataTable().ajax.reload(null, false);
                $('.table-share-monthly').DataTable().ajax.reload(null, false);
                // reloadTableFinishUV(id_production, id_label);
                // reloadTableRejectSCUV(id_production, id_label);
                // reloadTableRejectUV(id_production, id_label);
                // reloadTableHistoryFinishUV(id_production, id_label);
                // reloadTableHistoryRejectUV(id_production, id_label);
                // reloadTableHistorySortingCuttingUV(id_production, id_label);
                // reloadTablePackingUV(id_production, id_label);
                reloadCountShareLine();
            });
            $(document).on('click', '.tab-sh-ultraviolet-toggler', function(e) {
                e.preventDefault();
                // var id_production = $(this).closest('#modal-sh-next').data('id-production');
                // var id_label = $(this).closest('#modal-sh-next').data('id-label');
                $('.table-share-all').DataTable().ajax.reload(null, false);
                $('.table-share-today').DataTable().ajax.reload(null, false);
                $('.table-share-yesterday').DataTable().ajax.reload(null, false);
                $('.table-share-weekly').DataTable().ajax.reload(null, false);
                $('.table-share-monthly').DataTable().ajax.reload(null, false);
                // reloadTableFinishUV(id_production, id_label);
                // reloadTableRejectSCUV(id_production, id_label);
                // reloadTableRejectUV(id_production, id_label);
                // reloadTableHistoryFinishUV(id_production, id_label);
                // reloadTableHistoryRejectUV(id_production, id_label);
                // reloadTableHistorySortingCuttingUV(id_production, id_label);
                // reloadTablePackingUV(id_production, id_label);
                reloadCountShareLine();
            });
            $(document).on('click', '.tab-sh-ultraviolet-toggler', function(e) {
                e.preventDefault();
                // var id_production = $(this).closest('#modal-sh-next').data('id-production');
                // var id_label = $(this).closest('#modal-sh-next').data('id-label');
                $('.table-share-all').DataTable().ajax.reload(null, false);
                $('.table-share-today').DataTable().ajax.reload(null, false);
                $('.table-share-yesterday').DataTable().ajax.reload(null, false);
                $('.table-share-weekly').DataTable().ajax.reload(null, false);
                $('.table-share-monthly').DataTable().ajax.reload(null, false);
                // reloadTableFinishUV(id_production, id_label);
                // reloadTableRejectSCUV(id_production, id_label);
                // reloadTableRejectUV(id_production, id_label);
                // reloadTableHistoryFinishUV(id_production, id_label);
                // reloadTableHistoryRejectUV(id_production, id_label);
                // reloadTableHistorySortingCuttingUV(id_production, id_label);
                // reloadTablePackingUV(id_production, id_label);
                reloadCountShareLine();
            });
            $(document).on('click', '.tab-sh-history-finish-toggler', function(e) {
                e.preventDefault();
                // var id_production = $(this).closest('#modal-sh-next').data('id-production');
                // var id_label = $(this).closest('#modal-sh-next').data('id-label');
                $('.table-share-all').DataTable().ajax.reload(null, false);
                $('.table-share-today').DataTable().ajax.reload(null, false);
                $('.table-share-yesterday').DataTable().ajax.reload(null, false);
                $('.table-share-weekly').DataTable().ajax.reload(null, false);
                $('.table-share-monthly').DataTable().ajax.reload(null, false);
                // reloadTableFinishUV(id_production, id_label);
                // reloadTableRejectSCUV(id_production, id_label);
                // reloadTableRejectUV(id_production, id_label);
                // reloadTableHistoryFinishUV(id_production, id_label);
                // reloadTableHistoryRejectUV(id_production, id_label);
                // reloadTableHistorySortingCuttingUV(id_production, id_label);
                // reloadTablePackingUV(id_production, id_label);
                reloadCountShareLine();
            });
            $(document).on('click', '.tab-sh-history-reject-toggler', function(e) {
                e.preventDefault();
                // var id_production = $(this).closest('#modal-sh-next').data('id-production');
                // var id_label = $(this).closest('#modal-sh-next').data('id-label');
                $('.table-share-all').DataTable().ajax.reload(null, false);
                $('.table-share-today').DataTable().ajax.reload(null, false);
                $('.table-share-yesterday').DataTable().ajax.reload(null, false);
                $('.table-share-weekly').DataTable().ajax.reload(null, false);
                $('.table-share-monthly').DataTable().ajax.reload(null, false);
                // reloadTableFinishUV(id_production, id_label);
                // reloadTableRejectSCUV(id_production, id_label);
                // reloadTableRejectUV(id_production, id_label);
                // reloadTableHistoryFinishUV(id_production, id_label);
                // reloadTableHistoryRejectUV(id_production, id_label);
                // reloadTableHistorySortingCuttingUV(id_production, id_label);
                // reloadTablePackingUV(id_production, id_label);
                reloadCountShareLine();
            });
            $(document).on('click', '.tab-sh-history-sorting-cutting-toggler', function(e) {
                e.preventDefault();
                // var id_production = $(this).closest('#modal-sh-next').data('id-production');
                // var id_label = $(this).closest('#modal-sh-next').data('id-label');
                $('.table-share-all').DataTable().ajax.reload(null, false);
                $('.table-share-today').DataTable().ajax.reload(null, false);
                $('.table-share-yesterday').DataTable().ajax.reload(null, false);
                $('.table-share-weekly').DataTable().ajax.reload(null, false);
                $('.table-share-monthly').DataTable().ajax.reload(null, false);
                // reloadTableFinishUV(id_production, id_label);
                // reloadTableRejectSCUV(id_production, id_label);
                // reloadTableRejectUV(id_production, id_label);
                // reloadTableHistoryFinishUV(id_production, id_label);
                // reloadTableHistoryRejectUV(id_production, id_label);
                // reloadTableHistorySortingCuttingUV(id_production, id_label);
                // reloadTablePackingUV(id_production, id_label);
                reloadCountShareLine();
            });
            $(document).on('click', '.tab-sh-packing-toggler', function(e) {
                e.preventDefault();
                // var id_production = $(this).closest('#modal-sh-next').data('id-production');
                // var id_label = $(this).closest('#modal-sh-next').data('id-label');
                $('.table-share-all').DataTable().ajax.reload(null, false);
                $('.table-share-today').DataTable().ajax.reload(null, false);
                $('.table-share-yesterday').DataTable().ajax.reload(null, false);
                $('.table-share-weekly').DataTable().ajax.reload(null, false);
                $('.table-share-monthly').DataTable().ajax.reload(null, false);
                // reloadTableFinishUV(id_production, id_label);
                // reloadTableRejectSCUV(id_production, id_label);
                // reloadTableRejectUV(id_production, id_label);
                // reloadTableHistoryFinishUV(id_production, id_label);
                // reloadTableHistoryRejectUV(id_production, id_label);
                // reloadTableHistorySortingCuttingUV(id_production, id_label);
                // reloadTablePackingUV(id_production, id_label);
                reloadCountShareLine();
            });
            $('.sh-next').attr('disabled', 'disabled');
            $(document).on('change', '.po-select', function(e) {
                e.preventDefault();
                $('.sh-next').removeAttr('disabled', 'disabled');
            });
            $(document).on('click', '.sh-next', function(e) {
                e.preventDefault();
                var id = $(this).closest('#modal-sh').find('.po-select').val();
                var url_sh = '{{ route('view-sh-data', [':id']) }}';
                url_sh = url_sh.replace(':id', id);
                $.ajax({
                    url: url_sh,
                    method: 'GET',
                    _token: token,
                    data: {
                        id: id,
                    },
                    async: true,
                    dataType: 'json',
                    beforeSend: function() {},
                    success: function(data) {
                        if (data.code == 0) {
                            $('.table-share-all').DataTable().ajax.reload(null, false);
                            $('.table-share-today').DataTable().ajax.reload(null, false);
                            $('.table-share-yesterday').DataTable().ajax.reload(null, false);
                            $('.table-share-weekly').DataTable().ajax.reload(null, false);
                            $('.table-share-monthly').DataTable().ajax.reload(null, false);
                            reloadCountShareLine();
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
                            $('#modal-sh-next').removeAttr('data-id-production').attr(
                                'data-id-production', data.id_production);
                            $('#modal-sh-next').removeAttr('data-id-label').attr(
                                'data-id-label', data.id_label);
                            $('.table-share-all').DataTable().ajax.reload(null, false);
                            $('.table-share-today').DataTable().ajax.reload(null, false);
                            $('.table-share-yesterday').DataTable().ajax.reload(null, false);
                            $('.table-share-weekly').DataTable().ajax.reload(null, false);
                            $('.table-share-monthly').DataTable().ajax.reload(null, false);
                            reloadCountShareLine();
                            reloadTableFinishUV(data.id_production, data.id_label);
                            reloadTableRejectSCUV(data.id_production, data.id_label);
                            reloadTableRejectUV(data.id_production, data.id_label);
                            // reloadTableHistoryFinishUV(data.id_production, data.id_label);
                            // reloadTableHistoryRejectUV(data.id_production, data.id_label);
                            // reloadTableHistorySortingCuttingUV(data.id_production, data.id_label);
                            reloadTablePackingUV(data.id_production, data.id_label);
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
            $(document).on('change', '.sack-deviation-select', function(e) {
                e.preventDefault();
                var total_weight = $(this).closest('tr').find('.remaining-result').val();
                var final_weight = parseFloat($(this).closest('tr').find('.result').html()) || 0;
                var sack_value = parseFloat($(this).val()) || 0;
                var new_total_sack = ~~(total_weight / sack_value);
                var total_residual = total_weight % sack_value;
                if (total_residual.toFixed(2) == sack_value) {
                    $(this).closest('tr').find('.result').html(0);
                } else {
                    $(this).closest('tr').find('.result').html(total_residual.toFixed(2));
                }
                $(this).closest('tr').find('.save-sh-finish').removeAttr('disabled', 'disabled');
            });
            $(document).on('keyup', '.remaining-result', function() {
                var sack_value = parseFloat($(this).closest('tr').find('.sack-deviation-select').val()) ||
                0;
                var final_weight = parseFloat($(this).closest('tr').find('.result').html()) || 0;
                var find_sack_value = $(this).closest('tr').find('.sack-deviation-select');
                var find_final_weight = $(this).closest('tr').find('.result').html();
                if (find_sack_value && find_final_weight) {
                    var total_weight = $(this).val();
                    var new_total_sack = ~~(total_weight / sack_value);
                    var total_residual = total_weight % sack_value;
                    if (total_residual.toFixed(2) == sack_value) {
                        $(this).closest('tr').find('.result').html(0);
                    } else {
                        $(this).closest('tr').find('.result').html(total_residual.toFixed(2));
                    }
                }
            });
            $(document).on('click', '.save-sh-finish', function(e) {
                e.preventDefault();
                var status = $(this).data('status');
                var product = $(this).data('product');
                var sack_value = parseFloat($(this).closest('tr').find('.sack-deviation-select').val()) ||
                0;
                var total_weight = parseFloat($(this).closest('tr').find('.remaining-result').val()) || 0;
                var result_weight = parseFloat($(this).closest('tr').find('.result').html()) || 0;
                var id_production = $(this).closest('#modal-sh-next').data('id-production');
                var id_label = $(this).closest('#modal-sh-next').data('id-label');
                var url_add_finish_sh = '{{ route('add-sh-finish-ultraviolet', [':idp', ':idl']) }}';
                url_add_finish_sh = url_add_finish_sh.replace(':idp', id_production);
                url_add_finish_sh = url_add_finish_sh.replace(':idl', id_label);
                var print = '{{ route('print-sh-ultraviolet', [':idp', ':idl', ':id']) }}';
                print = print.replace(':idp', id_production);
                print = print.replace(':idl', id_label);
                print = print.replace(':id', product);
                Swal.fire({
                    title: 'Apakah Anda ingin menyimpan Sisa Hasil ini? Mohon cek kembali jika ada yang salah.',
                    showDenyButton: true,
                    confirmButtonText: 'Simpan',
                    denyButtonText: 'Tidak',
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            url: url_add_finish_sh,
                            method: 'GET',
                            _token: token,
                            data: {
                                status: status,
                                product: product,
                                sack: sack_value,
                                weight: total_weight,
                                remaining: result_weight,
                            },
                            async: true,
                            dataType: 'json',
                            beforeSend: function() {},
                            success: function(data) {
                                if (data.code == 0) {
                                    $('.table-share-all').DataTable().ajax.reload(null,
                                        false);
                                    $('.table-share-today').DataTable().ajax.reload(
                                        null, false);
                                    $('.table-share-yesterday').DataTable().ajax.reload(
                                        null, false);
                                    $('.table-share-weekly').DataTable().ajax.reload(
                                        null, false);
                                    $('.table-share-monthly').DataTable().ajax.reload(
                                        null, false);
                                    reloadCountShareLine();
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
                                    //centeredPopup(print, 'myWindow', '1024', '600', 'yes');
                                    $('.table-share-all').DataTable().ajax.reload(null,
                                        false);
                                    $('.table-share-today').DataTable().ajax.reload(
                                        null, false);
                                    $('.table-share-yesterday').DataTable().ajax.reload(
                                        null, false);
                                    $('.table-share-weekly').DataTable().ajax.reload(
                                        null, false);
                                    $('.table-share-monthly').DataTable().ajax.reload(
                                        null, false);
                                    reloadCountShareLine();
                                    reloadTableFinishUV(id_production, id_label);
                                    reloadTableRejectSCUV(id_production, id_label);
                                    reloadTableRejectUV(id_production, id_label);
                                    // reloadTableHistoryFinishUV(id_production, id_label);
                                    // reloadTableHistoryRejectUV(id_production, id_label);
                                    // reloadTableHistorySortingCuttingUV(id_production, id_label);
                                    reloadTablePackingUV(id_production, id_label);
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
                        reloadCountTransferProduction();
                        Swal.fire({
                            position: 'top-end',
                            icon: 'error',
                            title: 'Data tidak disimpan',
                            showConfirmButton: false,
                            timer: 5000,
                            toast: true
                        });
                    }
                });
            });
            $(document).on('click', '.save-sh-reject', function(e) {
                e.preventDefault();
                var id = $(this).data('id');
                var product = $(this).data('product');
                //var sack_value = parseFloat($(this).closest('tr').find('.sack-deviation-select').val()) || 0;
                var total_weight = $(this).closest('tr').find('.remaining-result').val();
                var id_production = $(this).closest('#modal-sh-next').data('id-production');
                var id_label = $(this).closest('#modal-sh-next').data('id-label');
                var url_add_reject_sh = '{{ route('store-sh-reject-ultraviolet', [':idp', ':idl']) }}';
                url_add_reject_sh = url_add_reject_sh.replace(':idp', id_production);
                url_add_reject_sh = url_add_reject_sh.replace(':idl', id_label);
                var print = '{{ route('print-sh-ultraviolet', [':idp', ':idl', ':id']) }}';
                print = print.replace(':idp', id_production);
                print = print.replace(':idl', id_label);
                print = print.replace(':id', product);
                Swal.fire({
                    title: 'Apakah Anda ingin menyimpan Sisa Hasil ini? Mohon cek kembali jika ada yang salah.',
                    showDenyButton: true,
                    confirmButtonText: 'Simpan',
                    denyButtonText: 'Tidak',
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            url: url_add_reject_sh,
                            method: 'GET',
                            _token: token,
                            data: {
                                id: id,
                                product: product,
                                //sack: sack_value,
                                weight: total_weight,
                            },
                            async: true,
                            dataType: 'json',
                            beforeSend: function() {},
                            success: function(data) {
                                if (data.code == 0) {
                                    $('.table-share-all').DataTable().ajax.reload(null,
                                        false);
                                    $('.table-share-today').DataTable().ajax.reload(
                                        null, false);
                                    $('.table-share-yesterday').DataTable().ajax.reload(
                                        null, false);
                                    $('.table-share-weekly').DataTable().ajax.reload(
                                        null, false);
                                    $('.table-share-monthly').DataTable().ajax.reload(
                                        null, false);
                                    reloadCountShareLine();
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
                                    centeredPopup(print, 'myWindow', '1024', '600',
                                        'yes');
                                    $('.table-share-all').DataTable().ajax.reload(null,
                                        false);
                                    $('.table-share-today').DataTable().ajax.reload(
                                        null, false);
                                    $('.table-share-yesterday').DataTable().ajax.reload(
                                        null, false);
                                    $('.table-share-weekly').DataTable().ajax.reload(
                                        null, false);
                                    $('.table-share-monthly').DataTable().ajax.reload(
                                        null, false);
                                    reloadCountShareLine();
                                    reloadTableFinishUV(id_production, id_label);
                                    reloadTableRejectSCUV(id_production, id_label);
                                    reloadTableRejectUV(id_production, id_label);
                                    // reloadTableHistoryFinishUV(id_production, id_label);
                                    // reloadTableHistoryRejectUV(id_production, id_label);
                                    // reloadTableHistorySortingCuttingUV(id_production, id_label);
                                    reloadTablePackingUV(id_production, id_label);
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
                        reloadCountTransferProduction();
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
            $(document).on('click', '.save-sh-sorting-cutting', function(e) {
                e.preventDefault();
                var id = $(this).data('id');
                var product = $(this).data('product');
                //var sack_value = parseFloat($(this).closest('tr').find('.sack-deviation-select').val()) || 0;
                var total_weight = $(this).closest('tr').find('.remaining-result').val();
                var id_production = $(this).closest('#modal-sh-next').data('id-production');
                var id_label = $(this).closest('#modal-sh-next').data('id-label');
                var url_add_sorting_cutting_sh =
                    '{{ route('store-sh-sorting-cutting-ultraviolet', [':idp', ':idl']) }}';
                url_add_sorting_cutting_sh = url_add_sorting_cutting_sh.replace(':idp', id_production);
                url_add_sorting_cutting_sh = url_add_sorting_cutting_sh.replace(':idl', id_label);
                var print = '{{ route('print-sh-ultraviolet', [':idp', ':idl', ':id']) }}';
                print = print.replace(':idp', id_production);
                print = print.replace(':idl', id_label);
                print = print.replace(':id', product);
                Swal.fire({
                    title: 'Apakah Anda ingin menyimpan Sisa Hasil ini? Mohon cek kembali jika ada yang salah.',
                    showDenyButton: true,
                    confirmButtonText: 'Simpan',
                    denyButtonText: 'Tidak',
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            url: url_add_sorting_cutting_sh,
                            method: 'GET',
                            _token: token,
                            data: {
                                id: id,
                                product: product,
                                //sack: sack_value,
                                weight: total_weight,
                            },
                            async: true,
                            dataType: 'json',
                            beforeSend: function() {},
                            success: function(data) {
                                if (data.code == 0) {
                                    $('.table-share-all').DataTable().ajax.reload(null,
                                        false);
                                    $('.table-share-today').DataTable().ajax.reload(
                                        null, false);
                                    $('.table-share-yesterday').DataTable().ajax.reload(
                                        null, false);
                                    $('.table-share-weekly').DataTable().ajax.reload(
                                        null, false);
                                    $('.table-share-monthly').DataTable().ajax.reload(
                                        null, false);
                                    reloadCountShareLine();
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
                                    centeredPopup(print, 'myWindow', '1024', '600',
                                        'yes');
                                    $('.table-share-all').DataTable().ajax.reload(null,
                                        false);
                                    $('.table-share-today').DataTable().ajax.reload(
                                        null, false);
                                    $('.table-share-yesterday').DataTable().ajax.reload(
                                        null, false);
                                    $('.table-share-weekly').DataTable().ajax.reload(
                                        null, false);
                                    $('.table-share-monthly').DataTable().ajax.reload(
                                        null, false);
                                    reloadCountShareLine();
                                    reloadTableFinishUV(id_production, id_label);
                                    reloadTableRejectSCUV(id_production, id_label);
                                    reloadTableRejectUV(id_production, id_label);
                                    // reloadTableHistoryFinishUV(id_production, id_label);
                                    // reloadTableHistoryRejectUV(id_production, id_label);
                                    // reloadTableHistorySortingCuttingUV(id_production, id_label);
                                    reloadTablePackingUV(id_production, id_label);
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
                        reloadCountTransferProduction();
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
            $(document).on('click', '.delete-sh', function(e) {
                e.preventDefault();
                var status = $(this).data('status');
                var id = $(this).data('id');
                //var product = $(this).data('product');]
                var id_production = $(this).closest('#modal-sh-next').data('id-production');
                var id_label = $(this).closest('#modal-sh-next').data('id-label');
                var delete_sh = '{{ route('reset-sh-ultraviolet', [':idp', ':idl']) }}';
                delete_sh = delete_sh.replace(':idp', id_production);
                delete_sh = delete_sh.replace(':idl', id_label);
                Swal.fire({
                    title: 'Apakah Anda ingin menghapus Sisa Hasil ini? Ini akan menghapus semua Sisa Hasil dengan produk yang sama.',
                    showDenyButton: true,
                    confirmButtonText: 'Hapus',
                    denyButtonText: 'Tidak',
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            url: delete_sh,
                            method: 'GET',
                            _token: token,
                            data: {
                                status: status,
                                id: id,
                                //product: product,
                            },
                            async: true,
                            dataType: 'json',
                            beforeSend: function() {},
                            success: function(data) {
                                if (data.code == 0) {
                                    $('.table-share-all').DataTable().ajax.reload(null,
                                        false);
                                    $('.table-share-today').DataTable().ajax.reload(
                                        null, false);
                                    $('.table-share-yesterday').DataTable().ajax.reload(
                                        null, false);
                                    $('.table-share-weekly').DataTable().ajax.reload(
                                        null, false);
                                    $('.table-share-monthly').DataTable().ajax.reload(
                                        null, false);
                                    reloadCountShareLine();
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
                                    $('.table-share-all').DataTable().ajax.reload(null,
                                        false);
                                    $('.table-share-today').DataTable().ajax.reload(
                                        null, false);
                                    $('.table-share-yesterday').DataTable().ajax.reload(
                                        null, false);
                                    $('.table-share-weekly').DataTable().ajax.reload(
                                        null, false);
                                    $('.table-share-monthly').DataTable().ajax.reload(
                                        null, false);
                                    reloadCountShareLine();
                                    reloadTableFinishUV(id_production, id_label);
                                    reloadTableRejectSCUV(id_production, id_label);
                                    reloadTableRejectUV(id_production, id_label);
                                    // reloadTableHistoryFinishUV(id_production, id_label);
                                    // reloadTableHistoryRejectUV(id_production, id_label);
                                    // reloadTableHistorySortingCuttingUV(id_production, id_label);
                                    reloadTablePackingUV(id_production, id_label);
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
                        reloadCountTransferProduction();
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
            $(document).on('click', '.print-sh', function(e) {
                e.preventDefault();
                var id = $(this).data('id');
                var id_production = $(this).closest('#modal-sh-next').data('id-production');
                var id_label = $(this).closest('#modal-sh-next').data('id-label');
                var print = '{{ route('print-sh-ultraviolet', [':idp', ':idl', ':id']) }}';
                print = print.replace(':idp', id_production);
                print = print.replace(':idl', id_label);
                print = print.replace(':id', id);
                centeredPopup(print, 'myWindow', '1024', '600', 'yes');
                $('.table-share-all').DataTable().ajax.reload(null, false);
                $('.table-share-today').DataTable().ajax.reload(null, false);
                $('.table-share-yesterday').DataTable().ajax.reload(null, false);
                $('.table-share-weekly').DataTable().ajax.reload(null, false);
                $('.table-share-monthly').DataTable().ajax.reload(null, false);
                reloadCountShareLine();
                reloadTableFinishUV(id_production, id_label);
                reloadTableRejectSCUV(id_production, id_label);
                reloadTableRejectUV(id_production, id_label);
                // reloadTableHistoryFinishUV(id_production, id_label);
                // reloadTableHistoryRejectUV(id_production, id_label);
                // reloadTableHistorySortingCuttingUV(id_production, id_label);
                reloadTablePackingUV(id_production, id_label);
                Swal.fire({
                    position: 'top-end',
                    icon: 'success',
                    title: 'Print Label Sisa Hasil Berhasil, Silahkan Lihat Jendela Print',
                    showConfirmButton: false,
                    timer: 5000,
                    toast: true
                });
            });
            $(document).on('click', '.btn-copy', function(e) {
                e.preventDefault();
                var label = $(this).closest('tr').find('.clipboard-label').html();
                navigator.clipboard.writeText(label);
                Swal.fire({
                    position: 'top-end',
                    icon: 'success',
                    title: 'Label ' + label + ' Sudah Dicopy pada Clipboard',
                    showConfirmButton: false,
                    timer: 5000,
                    toast: true
                });
            });
            $(document).on('click', '.btn-summary-print', function(e) {
                e.preventDefault();
                var label = $(this).closest('#modal-print').find('.label-select').val();
                var shift = $(this).closest('#modal-print').find('.shift-select').val();
                var supervisor = $(this).closest('#modal-print').find('.supervisor-select').val();
                var url =
                    '{{ route('production-summary') }}?label=:label&shift=:shift&supervisor=:supervisor';
                url = url.replace(':label', label);
                url = url.replace(':shift', shift);
                url = url.replace(':supervisor', supervisor);
                location.href = url;
                $('.button-close-modal').trigger('click');
                $('.table-share-all').DataTable().ajax.reload(null, false);
                $('.table-share-today').DataTable().ajax.reload(null, false);
                $('.table-share-yesterday').DataTable().ajax.reload(null, false);
                $('.table-share-weekly').DataTable().ajax.reload(null, false);
                $('.table-share-monthly').DataTable().ajax.reload(null, false);
                reloadCountShareLine();
                reloadDotsNotifications();
                resetInputForm();
                Swal.fire({
                    position: 'top-end',
                    icon: 'success',
                    title: 'Print Report Berhasil',
                    showConfirmButton: false,
                    timer: 3000,
                    toast: true
                });
            });
            $(document).on('click', '.btn-summary-print-line', function(e) {
                e.preventDefault();
                var share_line = $(this).data('id');
                var line = $(this).data('line');
                var production = $(this).data('id-production');
                var shift = $(this).data('id-shift');
                var label = $(this).data('id-label');
                var supervisor = $(this).data('id-supervisor');
                var url =
                    '{{ route('production-line') }}?share_line=:share_line&production=:production&label=:label&shift=:shift&supervisor=:supervisor&line=:line';
                url = url.replace(':share_line', share_line);
                url = url.replace(':production', production);
                url = url.replace(':label', label);
                url = url.replace(':shift', shift);
                url = url.replace(':line', line);
                url = url.replace(':supervisor', supervisor);
                location.href = url;
                $('.button-close-modal').trigger('click');
                $('.table-share-all').DataTable().ajax.reload(null, false);
                $('.table-share-today').DataTable().ajax.reload(null, false);
                $('.table-share-yesterday').DataTable().ajax.reload(null, false);
                $('.table-share-weekly').DataTable().ajax.reload(null, false);
                $('.table-share-monthly').DataTable().ajax.reload(null, false);
                reloadCountShareLine();
                reloadDotsNotifications();
                resetInputForm();
                Swal.fire({
                    position: 'top-end',
                    icon: 'success',
                    title: 'Print Report Berhasil',
                    showConfirmButton: false,
                    timer: 3000,
                    toast: true
                });
            });
            $(document).on('click', '.btn-summary-print-po', function(e) {
                e.preventDefault();
                var po = $(this).closest('#modal-print-po').find('.po-select').val();
                var url = '{{ route('production-summary-po') }}?po=:po';
                url = url.replace(':po', po);
                location.href = url;
                $('.button-close-modal').trigger('click');
                $('.table-share-all').DataTable().ajax.reload(null, false);
                $('.table-share-today').DataTable().ajax.reload(null, false);
                $('.table-share-yesterday').DataTable().ajax.reload(null, false);
                $('.table-share-weekly').DataTable().ajax.reload(null, false);
                $('.table-share-monthly').DataTable().ajax.reload(null, false);
                reloadCountShareLine();
                reloadDotsNotifications();
                resetInputForm();
                Swal.fire({
                    position: 'top-end',
                    icon: 'success',
                    title: 'Print Report Berhasil',
                    showConfirmButton: false,
                    timer: 3000,
                    toast: true
                });
            });
            $(document).on('click', '.print-data', function(e) {
                e.preventDefault();
                var id = $(this).data('id');
                var url = '{{ route('production-line') }}?id=:id';
                url = url.replace(':id', id);
                location.href = url;
                $('.button-close-modal').trigger('click');
                $('.table-share-all').DataTable().ajax.reload(null, false);
                $('.table-share-today').DataTable().ajax.reload(null, false);
                $('.table-share-yesterday').DataTable().ajax.reload(null, false);
                $('.table-share-weekly').DataTable().ajax.reload(null, false);
                $('.table-share-monthly').DataTable().ajax.reload(null, false);
                reloadCountShareLine();
                reloadDotsNotifications();
                resetInputForm();
                Swal.fire({
                    position: 'top-end',
                    icon: 'success',
                    title: 'Print Report Berhasil',
                    showConfirmButton: false,
                    timer: 3000,
                    toast: true
                });
            });
            $(document).ready(function() {
                $('.button-save').prop('disabled', true);

                function btnAddEnabled() {
                    var buttonDisabled = $('.label-select').val().trim() === '' || $('.leader-select').val()
                        .trim() === '' ||
                        // $('.user-select').val().trim() === '' ||
                        $('.shift-select').val().trim() === '' || $('.supervisor-select').val().trim() ===
                        '';
                    $('.button-save').prop('disabled', buttonDisabled);
                }
                // change form add
                $('.label-select').on('change', btnAddEnabled);
                $('.leader-select').on('change', btnAddEnabled);
                // $('.line-sel input:radio').on('click', btnAddEnabled);
                // $('.user-select').on('change', btnAddEnabled);
                $('.shift-select').on('change', btnAddEnabled);
                $('.supervisor-select').on('change', btnAddEnabled);
            });
        });
    </script>
@endsection
