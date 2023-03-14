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
                                                            <div class="amount count-total-shipment">0</div>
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
                                                    {{-- <li class="nav-item">
                                                        <a class="nav-link search tab-search" data-toggle="tab" href="#search"><em class="ni ni-search mr-2"></em> Pencarian Label</a>
                                                    </li> --}}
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
                                                            <tbody></tbody>
                                                        </table>
                                                    </div>
                                                    <div class="tab-pane table-responsive-lg" id="today">
                                                        <table class="w-100 table-today table">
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
                                                            <tbody></tbody>
                                                        </table>
                                                    </div>
                                                    <div class="tab-pane table-responsive-lg" id="yesterday">
                                                        <table class="w-100 table-yesterday table">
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
                                                            <tbody></tbody>
                                                        </table>
                                                    </div>
                                                    <div class="tab-pane table-responsive-lg" id="weekly">
                                                        <table class="w-100 table-weekly table">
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
                                                            <tbody></tbody>
                                                        </table>
                                                    </div>
                                                    <div class="tab-pane table-responsive-lg" id="monthly">
                                                        <table class="w-100 table-monthly table">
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
                                                            <tbody></tbody>
                                                        </table>
                                                    </div>
                                                    <div class="tab-pane table-responsive-lg" id="history">
                                                        <table class="w-100 table-history table">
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
                                    <input class="date-shipment date form-control date-picker" placeholder="{{ date('d/m/Y') }}" type="text">
                                </div>
                            </div>
                        </div>
                        <div class="col-lg">
                            <div class="form-group">
                                <label class="form-label">Ketentuan Rows Excel</label>
                                <div class="form-control-wrap">
                                    <input class="form-control rows-shipment" placeholder="Cth: 20" type="number">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row my-2">
                        <div class="col-lg">
                            <div class="form-group">
                                <label class="form-label">No. Ref</label>
                                <div class="form-control-wrap">
                                    <input class="form-control reference-number-shipment" placeholder="Cth : Ref-01/02/23" type="text">
                                </div>
                            </div>
                        </div>
                        <div class="col-lg">
                            <div class="form-group">
                                <label class="form-label">No. Surat Jalan</label>
                                <div class="form-control-wrap">
                                    <input class="form-control passport-number-shipment" placeholder="Cth : SJ-01/02/23" type="text">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card card-bordered my-2">
                        <div class="card-inner">
                            <div class="row">
                                <div class="col-lg-10">
                                    <div class="row shipment-goods-field my-1" id="shipment-goods-field-1">
                                        <div class="col-8">
                                            <div class="form-group">
                                                <label class="form-label">Goods</label>
                                                <div class="form-control-wrap">
                                                    <select class="form-control goods-name-shipment" data-search="on"></select>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-4">
                                            <div class="form-group">
                                                <label class="form-label">Qty</label>
                                                <div class="form-control-wrap">
                                                    <input class="form-control goods-quantity-shipment" placeholder="10" type="number">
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
                                                    <button class="btn btn-md btn-primary add-button" type="button"><em class="ni ni-plus"></em></button>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            <div class="form-group">
                                                <div class="form-control-wrap">
                                                    <button class="btn btn-md btn-danger remove-button" disabled="disabled" type="button"><em class="ni ni-minus"></em></button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="form-group mt-3 text-right">
                        <button class="button-reset-shipment btn btn-lg btn-outline-dark" data-dismiss="modal" type="button">Batal</button>
                        <button class="button-save-shipment btn btn-lg btn-primary" type="submit">Simpan</button>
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
                            <input class="old-id-shipment d-none" hidden readonly type="number">
                            <div class="form-group">
                                <label class="form-label">Tgl. Shipment</label>
                                <div class="form-control-wrap">
                                    <input class="old-date-shipment date form-control date-picker" readonly type="text">
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="form-label">No. Surat Jalan</label>
                                <div class="form-control-wrap">
                                    <input class="form-control old-passport-number-shipment" placeholder="Cth : SJ-01/02/23" readonly type="text">
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Ketentuan Rows Excel</label>
                                <div class="form-control-wrap">
                                    <input class="form-control old-rows-shipment" placeholder="Cth: 20" readonly type="number">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card card-bordered">
                        <div class="card-header border-bottom">Data Baru</div>
                        <div class="card-inner">
                            <div class="form-group">
                                <label class="form-label">Tgl. Shipment</label>
                                <div class="form-control-wrap">
                                    <input class="edit-date-shipment date form-control date-picker" type="text">
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="form-label">No. Surat Jalan</label>
                                <div class="form-control-wrap">
                                    <input class="form-control edit-passport-number-shipment" placeholder="Cth : SJ-01/02/23" type="text">
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Ketentuan Rows Excel</label>
                                <div class="form-control-wrap">
                                    <input class="form-control edit-rows-shipment" placeholder="Cth: 20" type="number">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="dropdown-divider"></div>
                    <div class="form-group mt-3 text-right">
                        <button class="button-reset-shipment btn btn-lg btn-outline-dark" data-dismiss="modal" type="button">Batal</button>
                        <button class="button-reset-shipment btn btn-lg btn-dark" type="reset">Reset</button>
                        <button class="button-update-shipment btn btn-lg btn-primary" type="submit">Simpan</button>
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
        var buttonAdd = $(".add-button");
        var buttonRemove = $(".remove-button");
        var className = ".shipment-goods-field";
        var count = 0;
        var field = "";
        var maxFields = 10;

        function totalFields() {
            return $(className).length;
        }

        function addNewField() {
            count = totalFields() + 1;
            field = $("#shipment-goods-field-1").clone();
            field.attr("id", "shipment-goods-field-" + count);
            field.children("label").text("Field " + count);
            field.find("input").val("");
            $(className + ":last").after($(field));
            $('.goods-name-shipment').select2({
                placeholder: 'Pilih Nama Barang',
                ajax: {
                    url: '{{ route('goods-name-shipment') }}',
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
            field.find('.goods-name-shipment').last().next().next().remove();
            field.find('.goods-name-shipment').val(null).trigger("change");
            field.find('.goods-name-shipment').removeAttr('disabled', 'disabled');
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

        function resetInputForm() {
            $('.goods-name-shipment').val(null).trigger("change");
            $('.goods-name-shipment').removeAttr('disabled', 'disabled');
            $('.goods-quantity-shipment').val('');
            $('.rows-shipment').val('');
            $('.date-shipment').val('');
            $('.reference-number-shipment').val('');
            $('.passport-number-shipment').val('');
            $('.old-id-shipment').val('');
            $('.old-passport-number-shipment').val('');
            $('.old-date-shipment').val('');
            $('.old-rows-shipment').val('');
            $('.edit-passport-number-shipment').val('');
            $('.edit-date-shipment').val('');
            $('.edit-rows-shipment').val('');
        }

        function reloadCountShipment(data) {
            $.ajaxSetup({
                headers: {
                    'csrftoken': '{{ csrf_token() }}'
                }
            });
            var token = '{{ Session::token() }}';
            $.ajax({
                url: '{{ route('count-shipment') }}',
                method: 'GET',
                _token: token,
                data: {},
                async: true,
                dataType: 'json',
                beforeSend: function() {
                    $('.count-total-shipment').html();
                },
                success: function(data) {
                    $('.count-total-shipment').html(data.count);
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
            reloadCountShipment();
            $('.goods-name-shipment').select2({
                placeholder: 'Pilih Nama Barang',
                ajax: {
                    url: '{{ route('goods-name-shipment') }}',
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
            var table_shipment_all = $('.table-all').DataTable({
                autoWidth: true,
                processing: true,
                serverSide: true,
                ajax: '{{ route('all-shipment') }}',
                headers: {
                    'CSRFToken': token
                },
                columns: [{
                        data: 'date',
                        name: 'shipments.date_shipment',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'reference_number',
                        name: 'shipments.reference_number',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'passport_number',
                        name: 'shipments.passport_number',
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
                        name: 'created_by',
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
            var table_shipment_today = $('.table-today').DataTable({
                autoWidth: true,
                processing: true,
                serverSide: true,
                ajax: '{{ route('today-shipment') }}',
                headers: {
                    'CSRFToken': token
                },
                columns: [{
                        data: 'date',
                        name: 'shipments.date_shipment',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'reference_number',
                        name: 'shipments.reference_number',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'passport_number',
                        name: 'shipments.passport_number',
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
                        name: 'created_by',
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
            var table_shipment_yesterday = $('.table-yesterday').DataTable({
                autoWidth: true,
                processing: true,
                serverSide: true,
                ajax: '{{ route('yesterday-shipment') }}',
                headers: {
                    'CSRFToken': token
                },
                columns: [{
                        data: 'date',
                        name: 'shipments.date_shipment',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'reference_number',
                        name: 'shipments.reference_number',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'passport_number',
                        name: 'shipments.passport_number',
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
                        name: 'created_by',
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
            var table_shipment_weekly = $('.table-weekly').DataTable({
                autoWidth: true,
                processing: true,
                serverSide: true,
                ajax: '{{ route('weekly-shipment') }}',
                headers: {
                    'CSRFToken': token
                },
                columns: [{
                        data: 'date',
                        name: 'shipments.date_shipment',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'reference_number',
                        name: 'shipments.reference_number',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'passport_number',
                        name: 'shipments.passport_number',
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
                        name: 'created_by',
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
            var table_shipment_monthly = $('.table-monthly').DataTable({
                autoWidth: true,
                processing: true,
                serverSide: true,
                ajax: '{{ route('monthly-shipment') }}',
                headers: {
                    'CSRFToken': token
                },
                columns: [{
                        data: 'date',
                        name: 'shipments.date_shipment',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'reference_number',
                        name: 'shipments.reference_number',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'passport_number',
                        name: 'shipments.passport_number',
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
                        name: 'created_by',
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
            var table_shipment_history = $('.table-history').DataTable({
                autoWidth: true,
                processing: true,
                serverSide: true,
                ajax: '{{ route('history-shipment') }}',
                headers: {
                    'CSRFToken': token
                },
                columns: [{
                        data: 'date',
                        name: 'shipments.date_shipment',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'reference_number',
                        name: 'shipments.reference_number',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'passport_number',
                        name: 'shipments.passport_number',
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
                        name: 'created_by',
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
            var table_shipment_search = $('.table-search').DataTable();
            $(document).on('click', '.tab-all', function(e) {
                e.preventDefault();
                $('.table-all').DataTable().ajax.reload(null, false);
                $('.table-today').DataTable().ajax.reload(null, false);
                $('.table-yesterday').DataTable().ajax.reload(null, false);
                $('.table-weekly').DataTable().ajax.reload(null, false);
                $('.table-monthly').DataTable().ajax.reload(null, false);
                // $('.table-search').DataTable().ajax.reload(null, false);
                $('.table-history').DataTable().ajax.reload(null, false);
                reloadCountShipment();
            });
            $(document).on('click', '.tab-today', function(e) {
                e.preventDefault();
                $('.table-all').DataTable().ajax.reload(null, false);
                $('.table-today').DataTable().ajax.reload(null, false);
                $('.table-yesterday').DataTable().ajax.reload(null, false);
                $('.table-weekly').DataTable().ajax.reload(null, false);
                $('.table-monthly').DataTable().ajax.reload(null, false);
                // $('.table-search').DataTable().ajax.reload(null, false);
                $('.table-history').DataTable().ajax.reload(null, false);
                reloadCountShipment();
            });
            $(document).on('click', '.tab-yesterday', function(e) {
                e.preventDefault();
                $('.table-all').DataTable().ajax.reload(null, false);
                $('.table-today').DataTable().ajax.reload(null, false);
                $('.table-yesterday').DataTable().ajax.reload(null, false);
                $('.table-weekly').DataTable().ajax.reload(null, false);
                $('.table-monthly').DataTable().ajax.reload(null, false);
                // $('.table-search').DataTable().ajax.reload(null, false);
                $('.table-history').DataTable().ajax.reload(null, false);
                reloadCountShipment();
            });
            $(document).on('click', '.tab-weekly', function(e) {
                e.preventDefault();
                $('.table-all').DataTable().ajax.reload(null, false);
                $('.table-today').DataTable().ajax.reload(null, false);
                $('.table-yesterday').DataTable().ajax.reload(null, false);
                $('.table-weekly').DataTable().ajax.reload(null, false);
                $('.table-monthly').DataTable().ajax.reload(null, false);
                // $('.table-search').DataTable().ajax.reload(null, false);
                $('.table-history').DataTable().ajax.reload(null, false);
                reloadCountShipment();
            });
            $(document).on('click', '.tab-monthly', function(e) {
                e.preventDefault();
                $('.table-all').DataTable().ajax.reload(null, false);
                $('.table-today').DataTable().ajax.reload(null, false);
                $('.table-yesterday').DataTable().ajax.reload(null, false);
                $('.table-weekly').DataTable().ajax.reload(null, false);
                $('.table-monthly').DataTable().ajax.reload(null, false);
                // $('.table-search').DataTable().ajax.reload(null, false);
                $('.table-history').DataTable().ajax.reload(null, false);
                reloadCountShipment();
            });
            $(document).on('click', '.tab-history', function(e) {
                e.preventDefault();
                $('.table-all').DataTable().ajax.reload(null, false);
                $('.table-today').DataTable().ajax.reload(null, false);
                $('.table-yesterday').DataTable().ajax.reload(null, false);
                $('.table-weekly').DataTable().ajax.reload(null, false);
                $('.table-monthly').DataTable().ajax.reload(null, false);
                // $('.table-search').DataTable().ajax.reload(null, false);
                $('.table-history').DataTable().ajax.reload(null, false);
                reloadCountShipment();
            });
            $(document).on('click', '.tab-search', function(e) {
                e.preventDefault();
                $('.table-all').DataTable().ajax.reload(null, false);
                $('.table-today').DataTable().ajax.reload(null, false);
                $('.table-yesterday').DataTable().ajax.reload(null, false);
                $('.table-weekly').DataTable().ajax.reload(null, false);
                $('.table-monthly').DataTable().ajax.reload(null, false);
                // $('.table-search').DataTable().ajax.reload(null, false);
                $('.table-history').DataTable().ajax.reload(null, false);
                reloadCountShipment();
            });
            $(document).on('click', '.button-reset-shipment', function(e) {
                e.preventDefault();
                resetInputForm();
            });
            $(document).on('click', '.button-save-shipment', function(e) {
                e.preventDefault();
                var goods_name = $('.goods-name-shipment');
                var goods_name_shipment = [];
                goods_name.each(function(e) {
                    goods_name_shipment.push($(this).val());
                });
                var goods_quantity = $('.goods-quantity-shipment');
                var goods_quantity_shipment = [];
                goods_quantity.each(function(e) {
                    goods_quantity_shipment.push($(this).val());
                });
                var rows = $('.rows-shipment').val();
                var date = $('.date-shipment').val();
                var reference = $('.reference-number-shipment').val();
                var passport = $('.passport-number-shipment').val();
                $.ajax({
                    url: '{{ route('add-shipment') }}',
                    method: 'GET',
                    _token: token,
                    data: {
                        goods_name_shipment: goods_name_shipment,
                        goods_quantity_shipment: goods_quantity_shipment,
                        rows: rows,
                        date: date,
                        reference: reference,
                        passport: passport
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
                            // $('.table-search').DataTable().ajax.reload(null, false);
                            $('.table-history').DataTable().ajax.reload(null, false);
                            reloadCountShipment();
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
                            // $('.table-search').DataTable().ajax.reload(null, false);
                            $('.table-history').DataTable().ajax.reload(null, false);
                            reloadCountShipment();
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
                var rows = $(this).data('rows');
                var date = $(this).data('date');
                var passport = $(this).data('passport-number');
                resetInputForm();
                $('.old-id-shipment').val(id);
                $('.old-rows-shipment').val(rows);
                $('.old-date-shipment').val(date);
                $('.old-passport-number-shipment').val(passport);
            });
            $(document).on('click', '.button-update-shipment', function(e) {
                e.preventDefault();
                var id = $('.old-id-shipment').val();
                var rows = $('.edit-rows-shipment').val();
                var date = $('.edit-date-shipment').val();
                var passport = $('.edit-passport-number-shipment').val();
                var url = '{{ route('update-shipment', ['id' => ':id']) }}';
                url = url.replace(':id', id);
                $.ajax({
                    url: url,
                    method: 'GET',
                    _token: token,
                    data: {
                        id: id,
                        rows: rows,
                        date: date,
                        passport: passport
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
                            // $('.table-search').DataTable().ajax.reload(null, false);
                            $('.table-history').DataTable().ajax.reload(null, false);
                            reloadCountShipment();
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
                            // $('.table-search').DataTable().ajax.reload(null, false);
                            $('.table-history').DataTable().ajax.reload(null, false);
                            reloadCountShipment();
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
                var url = '{{ route('destroy-shipment', ['id' => ':id']) }}';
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
                                    // $('.table-search').DataTable().ajax.reload(null, false);
                                    $('.table-history').DataTable().ajax.reload(null, false);
                                    reloadCountShipment();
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
                                    // $('.table-search').DataTable().ajax.reload(null, false);
                                    $('.table-history').DataTable().ajax.reload(null, false);
                                    reloadCountShipment();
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
                        reloadCountShipment();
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
            $(document).on('click', '.print-data', function(e) {
                e.preventDefault();
                var id = $(this).data('id');
                var url = '{{ route('shipments-template-report') }}?id=:id';
                url = url.replace(':id', id);
                location.href = url;
                $('.table-all').DataTable().ajax.reload(null, false);
                $('.table-today').DataTable().ajax.reload(null, false);
                $('.table-yesterday').DataTable().ajax.reload(null, false);
                $('.table-weekly').DataTable().ajax.reload(null, false);
                $('.table-monthly').DataTable().ajax.reload(null, false);
                // $('.table-search').DataTable().ajax.reload(null, false);
                $('.table-history').DataTable().ajax.reload(null, false);
                reloadCountShipment();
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
