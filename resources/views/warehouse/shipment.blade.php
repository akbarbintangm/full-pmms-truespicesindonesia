@extends('layouts.app')

@section('title-page')
    Shipment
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
@section('sp-menu-item')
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
                                        <h3 class="nk-block-title page-title">Data Shipment</h3>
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
                                    <div class="col-xxl-12 col-sm-12">
                                        <div class="card">
                                            <div class="nk-ecwg nk-ecwg6">
                                                <div class="card-inner">
                                                    <div class="card-title-group">
                                                        <div class="card-title">
                                                            <h6 class="title">Total Shipment</h6>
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

                                    <div class="col-xxl-12">
                                        <div class="card card-preview">
                                            <div class="card-inner table-responsive-xl">
                                                <ul class="nav nav-tabs">
                                                    <li class="nav-item">
                                                        <a class="nav-link active all" data-toggle="tab" href="#all">All</a>
                                                    </li>
                                                    <li class="nav-item">
                                                        <a class="nav-link today" data-toggle="tab" href="#today">Today</a>
                                                    </li>
                                                    <li class="nav-item">
                                                        <a class="nav-link yesterday" data-toggle="tab" href="#yesterday">Yesterday</a>
                                                    </li>
                                                    <li class="nav-item">
                                                        <a class="nav-link weekly" data-toggle="tab" href="#weekly">Weekly</a>
                                                    </li>
                                                    <li class="nav-item">
                                                        <a class="nav-link monthly" data-toggle="tab" href="#monthly">Monthly</a>
                                                    </li>
                                                    <li class="nav-item">
                                                        <a class="nav-link history" data-toggle="tab" href="#history">History</a>
                                                    </li>
                                                    <li class="nav-item">
                                                        <a class="nav-link search" data-toggle="tab" href="#search"><em class="ni ni-search mr-2"></em> Pencarian Label</a>
                                                    </li>
                                                </ul>
                                                <div class="tab-content">
                                                    <div class="tab-pane table-responsive-lg active" id="all">
                                                        <table class="w-100 table-all table">
                                                            <thead>
                                                                <tr>
                                                                    <th>Tanggal Shipment</th>
                                                                    <th>Reff No.</th>
                                                                    <th>No. Surat Jalan</th>
                                                                    <th>Status</th>
                                                                    <th>Keterangan</th>
                                                                    <th>Aksi</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                <tr>
                                                                    <td><em class="ni ni-calendar mr-1"></em> {{ date('d-m-Y') }}</td>
                                                                    <td>R01/23/12</td>
                                                                    <td>SJ01/23/12</td>
                                                                    <td><span class="badge badge-info badge-sm">Shipment</span></td>
                                                                    <td>Administrator <br>
                                                                        <em class="d-none d-sm-inline icon ni ni-calender-date"></em><span class="d-none d-md-inline">{{ date('l. d M Y - H:i:s') }} WIB</span>
                                                                    </td>
                                                                    <td>
                                                                        <li>
                                                                            <div class="drodown">
                                                                                <a class="dropdown-toggle btn btn-white btn-dim btn-outline-light" data-toggle="dropdown" href="#"><em class="icon ni ni-menu-alt-r"></em></a>
                                                                                <div class="dropdown-menu dropdown-menu-right">
                                                                                    <ul class="link-list-opt no-bdr">
                                                                                        <li>
                                                                                            <a class="justify" href="{{ route('detail-shipment') }}" style="cursor: pointer;">
                                                                                                <span><em class="icon ni ni-eye-fill mr-2"></em>View
                                                                                                    Detail</span>
                                                                                            </a>
                                                                                        </li>
                                                                                        <li>
                                                                                            <a class="edit-data justify" data-target="#modal-edit" data-toggle="modal" style="cursor:pointer;">
                                                                                                <span><em class="icon ni ni-pen-alt-fill mr-2"></em>Edit</span>
                                                                                            </a>
                                                                                        </li>
                                                                                        <li>
                                                                                            <a class="delete-data justify" style="cursor: pointer;">
                                                                                                <span><em class="icon ni ni-trash-fill mr-2"></em>Delete</span>
                                                                                            </a>
                                                                                        </li>
                                                                                        <li>
                                                                                            <a class="print-data justify" style="cursor: pointer;">
                                                                                                <span><em class="icon ni ni-printer mr-2"></em>Export</span>
                                                                                            </a>
                                                                                        </li>
                                                                                    </ul>
                                                                                </div>
                                                                            </div>
                                                                        </li>

                                                                    </td>
                                                                </tr>
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                    <div class="tab-pane table-responsive-lg" id="today">
                                                        <table class="w-100 table-today table">
                                                            <thead>
                                                                <tr>
                                                                    <th>Tanggal OKKPD</th>
                                                                    <th>Total Karung</th>
                                                                    <th>Status</th>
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
                                                                    <th>Tanggal OKKPD</th>
                                                                    <th>Total Karung</th>
                                                                    <th>Status</th>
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
                                                                    <th>Tanggal OKKPD</th>
                                                                    <th>Total Karung</th>
                                                                    <th>Status</th>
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
                                                                    <th>Tanggal OKKPD</th>
                                                                    <th>Total Karung</th>
                                                                    <th>Status</th>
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
                                                                    <th>Tanggal OKKPD</th>
                                                                    <th>Total Karung</th>
                                                                    <th>Status</th>
                                                                    <th>Keterangan</th>
                                                                    <th>Aksi</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                <tr>
                                                                    <td>{{ date('d-m-Y') }}</td>
                                                                    <td>20 Karung</td>
                                                                    <td><span class="badge badge-success badge-sm">Lolos</span></td>
                                                                    <td>Administrator <br>
                                                                        <em class="d-none d-sm-inline icon ni ni-calender-date"></em><span class="d-none d-md-inline">{{ date('l. d M Y - H:i:s') }} WIB</span>
                                                                    </td>
                                                                    <td>
                                                                        <li>
                                                                            <div class="drodown">
                                                                                <a class="dropdown-toggle btn btn-white btn-dim btn-outline-light" data-toggle="dropdown" href="#"><em class="icon ni ni-menu-alt-r"></em></a>
                                                                                <div class="dropdown-menu dropdown-menu-right">
                                                                                    <ul class="link-list-opt no-bdr">
                                                                                        <li>
                                                                                            <a class="justify" href="#" style="cursor: pointer;">
                                                                                                <span><em class="icon ni ni-eye-fill mr-2"></em>View
                                                                                                    Detail</span>
                                                                                            </a>
                                                                                        </li>
                                                                                        <li>
                                                                                            <a class="edit-data justify" data-target="#modal-edit" data-toggle="modal" style="cursor:pointer;">
                                                                                                <span><em class="icon ni ni-pen-alt-fill mr-2"></em>Edit</span>
                                                                                            </a>
                                                                                        </li>
                                                                                        <li>
                                                                                            <a class="delete-data justify" style="cursor: pointer;">
                                                                                                <span><em class="icon ni ni-trash-fill mr-2"></em>Delete</span>
                                                                                            </a>
                                                                                        </li>
                                                                                        <li>
                                                                                            <a class="print-data justify" style="cursor: pointer;">
                                                                                                <span><em class="icon ni ni-printer mr-2"></em>Export</span>
                                                                                            </a>
                                                                                        </li>
                                                                                    </ul>
                                                                                </div>
                                                                            </div>
                                                                        </li>

                                                                    </td>
                                                                </tr>
                                                            </tbody>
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
        <div class="modal-dialog modal-xl" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Buat Form</h5>
                    <button aria-label="Close" class="close button-close-modal" data-dismiss="modal">
                        <em class="icon ni ni-cross"></em>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="row my-2">
                        <div class="col-lg">
                            <div class="form-group">
                                <label class="form-label">Tgl. Shipment</label>
                                <div class="form-control-wrap">
                                    <input class="date-racking date form-control date-picker" placeholder="{{ date('d/m/Y') }}" type="text">
                                </div>
                            </div>
                        </div>
                        <div class="col-lg">
                            <div class="form-group">
                                <label class="form-label">Ketentuan Rows Excel</label>
                                <div class="form-control-wrap">
                                    <input class="form-control" type="number" placeholder="Cth: 20">
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row my-2">
                        <div class="col-lg">
                            <div class="form-group">
                                <label class="form-label">No. Ref</label>
                                <div class="form-control-wrap">
                                    <input class="form-control" placeholder="Cth : Ref-01/02/23" type="text">
                                </div>
                            </div>
                        </div>
                        <div class="col-lg">
                            <div class="form-group">
                                <label class="form-label">No. Surat Jalan</label>
                                <div class="form-control-wrap">
                                    <input class="form-control" placeholder="Cth : SJ-01/02/23" type="text">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card card-bordered my-2">
                        <div class="card-inner">
                            <div class="row">
                                <div class="col-lg-10">
                                    <div class="row dynamic-field my-1" id="dynamic-field-1">
                                        <div class="col-8">
                                            <div class="form-group">
                                                <label class="form-label">Goods</label>
                                                <div class="form-control-wrap">
                                                    <input class="form-control" placeholder="Cth : MCF" type="text">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-4">
                                            <div class="form-group">
                                                <label class="form-label">Qty</label>
                                                <div class="form-control-wrap">
                                                    <input class="form-control" placeholder="10" type="number">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-2 mt-5 mb-1">
                                    <div class="row">
                                        <div class="col-6">
                                            <div class="form-group">
                                                <div class="form-control-wrap">
                                                    <button type="button" class="btn btn-md btn-primary add-button"><em class="ni ni-plus"></em></button>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            <div class="form-group">
                                                <div class="form-control-wrap">
                                                    <button type="button" class="btn btn-md btn-danger remove-button" disabled="disabled"><em class="ni ni-minus"></em></button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>

                    <div class="form-group mt-3 text-right">
                        <button class="button-reset-racking btn btn-lg btn-outline-dark" data-dismiss="modal" type="button">Batal</button>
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
                            <div class="form-group">
                                <label class="form-label">Tgl. OKKPD</label>
                                <div class="form-control-wrap">
                                    <input class="date-racking date form-control date-picker" type="text" readonly>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Ketentuan Rows Excel</label>
                                <div class="form-control-wrap">
                                    <input class="form-control" type="number" placeholder="Cth: 20" readonly>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card card-bordered">
                        <div class="card-header border-bottom">Data Baru</div>
                        <div class="card-inner">
                            <div class="form-group">
                                <label class="form-label">Tgl. OKKPD</label>
                                <div class="form-control-wrap">
                                    <input class="date-racking date form-control date-picker" type="text">
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Ketentuan Rows Excel</label>
                                <div class="form-control-wrap">
                                    <input class="form-control" type="number" placeholder="Cth: 20">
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

        function reloadCountAuthorityProduct(data) {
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



        $(document).ready(function() {
            $.ajaxSetup({
                headers: {
                    'csrftoken': '{{ csrf_token() }}'
                }
            });
            var token = '{{ Session::token() }}';
            reloadCountRacking();
            reloadCountSackRacking();
            reloadCountWeightRacking();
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

            var table_authority_product_all = $('.table-all').DataTable({
                autoWidth: true,
                processing: true,
                serverSide: true,
                ajax: '{{ route('all-authority-product') }}',
                headers: {
                    'CSRFToken': token
                },
                columns: [{
                        data: 'date',
                        name: 'date',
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
                        data: 'status',
                        name: 'status',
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
            var table_authority_product_today = $('.table-today').DataTable({
                autoWidth: true,
                processing: true,
                serverSide: true,
                ajax: '{{ route('today-authority-product') }}',
                headers: {
                    'CSRFToken': token
                },
                columns: [{
                        data: 'date',
                        name: 'date',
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
                        data: 'status',
                        name: 'status',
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
            var table_authority_product_yesterday = $('.table-yesterday').DataTable({
                autoWidth: true,
                processing: true,
                serverSide: true,
                ajax: '{{ route('yesterday-authority-product') }}',
                headers: {
                    'CSRFToken': token
                },
                columns: [{
                        data: 'date',
                        name: 'date',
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
                        data: 'status',
                        name: 'status',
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
            var table_authority_product_weekly = $('.table-weekly').DataTable({
                autoWidth: true,
                processing: true,
                serverSide: true,
                ajax: '{{ route('weekly-authority-product') }}',
                headers: {
                    'CSRFToken': token
                },
                columns: [{
                        data: 'date',
                        name: 'date',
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
                        data: 'status',
                        name: 'status',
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
            var table_authority_product_monthly = $('.table-monthly').DataTable({
                autoWidth: true,
                processing: true,
                serverSide: true,
                ajax: '{{ route('monthly-authority-product') }}',
                headers: {
                    'CSRFToken': token
                },
                columns: [{
                        data: 'date',
                        name: 'date',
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
                        data: 'status',
                        name: 'status',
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
            var table_authority_product_search = $('.table-search').DataTable();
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

    <script>
        $(document).ready(function() {
            var buttonAdd = $(".add-button");
            var buttonRemove = $(".remove-button");
            var className = ".dynamic-field";
            var count = 0;
            var field = "";
            var maxFields = 10;

            function totalFields() {
                return $(className).length;
            }

            function addNewField() {
                count = totalFields() + 1;
                field = $("#dynamic-field-1").clone();
                field.attr("id", "dynamic-field-" + count);
                field.children("label").text("Field " + count);
                field.find("input").val("");
                $(className + ":last").after($(field));
            }

            function removeLastField() {
                if (totalFields() > 1) {
                    $(className + ":last").remove();
                }
            }

            function enableButtonRemove() {
                if (totalFields() === 2) {
                    buttonRemove.removeAttr("disabled");
                    buttonRemove.addClass("shadow-sm");
                }
            }

            function disableButtonRemove() {
                if (totalFields() === 1) {
                    buttonRemove.attr("disabled", "disabled");
                    buttonRemove.removeClass("shadow-sm");
                }
            }

            function disableButtonAdd() {
                if (totalFields() === maxFields) {
                    buttonAdd.attr("disabled", "disabled");
                    buttonAdd.removeClass("shadow-sm");
                }
            }

            function enableButtonAdd() {
                if (totalFields() === (maxFields - 1)) {
                    buttonAdd.removeAttr("disabled");
                    buttonAdd.addClass("shadow-sm");
                }
            }

            buttonAdd.click(function() {
                addNewField();
                enableButtonRemove();
                disableButtonAdd();
            });

            buttonRemove.click(function() {
                removeLastField();
                disableButtonRemove();
                enableButtonAdd();
            });
        });
    </script>
@endsection
