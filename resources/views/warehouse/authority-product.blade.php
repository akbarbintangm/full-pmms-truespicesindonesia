@extends('layouts.app')

@section('title-page')
    OKKPD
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
@section('ap-menu-item')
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
                                        <h3 class="nk-block-title page-title">Data OKKPD</h3>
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
                                                            <h6 class="title">Total OKKPD</h6>
                                                        </div>
                                                    </div>
                                                    <div class="data">
                                                        <div class="data-group">
                                                            <div class="amount count-total-authority-product">0</div>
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
                                                                    <th>Tanggal OKKPD</th>
                                                                    <th>Total</th>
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
                                                                    <th>Tanggal OKKPD</th>
                                                                    <th>Total</th>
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
                                                                    <th>Total</th>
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
                                                                    <th>Total</th>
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
                                                                    <th>Total</th>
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
                                                                    <th>Total</th>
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
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Buat Form</h5>
                    <button aria-label="Close" class="close button-close-modal" data-dismiss="modal">
                        <em class="icon ni ni-cross"></em>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label class="form-label">Tgl. OKKPD</label>
                        <div class="form-control-wrap">
                            <input class="date-authority-product date form-control date-picker" placeholder="{{ date('d/m/Y') }}" type="text">
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Ketentuan Rows Excel</label>
                        <div class="form-control-wrap">
                            <input class="form-control rows-authority-product" placeholder="Cth: 20" type="number">
                        </div>
                    </div>
                    <div class="form-group mt-3 text-right">
                        <button class="button-reset-authority-product btn btn-lg btn-outline-dark" data-dismiss="modal" type="button">Batal</button>
                        <button class="button-save-authority-product btn btn-lg btn-primary" type="submit">Simpan</button>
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
                            <input class="old-id-authority-product d-none" hidden readonly type="number">
                            <div class="form-group">
                                <label class="form-label">Tgl. OKKPD</label>
                                <div class="form-control-wrap">
                                    <input class="old-date-authority-product date form-control date-picker" readonly type="text">
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Ketentuan Rows Excel</label>
                                <div class="form-control-wrap">
                                    <input class="form-control old-rows-authority-product" placeholder="Cth: 20" readonly type="number">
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
                                    <input class="edit-date-authority-product date form-control date-picker" type="text">
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Ketentuan Rows Excel</label>
                                <div class="form-control-wrap">
                                    <input class="form-control edit-rows-authority-product" placeholder="Cth: 20" type="number">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="dropdown-divider"></div>
                    <div class="form-group mt-3 text-right">
                        <button class="button-reset-authority-product btn btn-lg btn-outline-dark" data-dismiss="modal" type="button">Batal</button>
                        <button class="button-reset-authority-product btn btn-lg btn-dark" type="reset">Reset</button>
                        <button class="button-update-authority-product btn btn-lg btn-primary" type="submit">Simpan</button>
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
            $('.rows-authority-product').val('');
            $('.date-authority-product').val('');
            $('.old-id-authority-product').val('');
            $('.old-date-authority-product').val('');
            $('.old-rows-authority-product').val('');
            $('.edit-date-authority-product').val('');
            $('.edit-rows-authority-product').val('');
        }

        function reloadCountAuthorityProduct(data) {
            $.ajaxSetup({
                headers: {
                    'csrftoken': '{{ csrf_token() }}'
                }
            });
            var token = '{{ Session::token() }}';
            $.ajax({
                url: '{{ route('count-authority-product') }}',
                method: 'GET',
                _token: token,
                data: {},
                async: true,
                dataType: 'json',
                beforeSend: function() {
                    $('.count-total-authority-product').html();
                },
                success: function(data) {
                    $('.count-total-authority-product').html(data.count);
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
            reloadCountAuthorityProduct();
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
                        name: 'authority_products.date_authority_product',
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
                        name: 'authority_products.date_authority_product',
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
                        name: 'authority_products.date_authority_product',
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
                        name: 'authority_products.date_authority_product',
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
                        name: 'authority_products.date_authority_product',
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
            var table_authority_product_history = $('.table-history').DataTable({
                autoWidth: true,
                processing: true,
                serverSide: true,
                ajax: '{{ route('history-authority-product') }}',
                headers: {
                    'CSRFToken': token
                },
                columns: [{
                        data: 'date',
                        name: 'authority_products.date_authority_product',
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
            var table_authority_product_search = $('.table-search').DataTable();
            $(document).on('click', '.tab-all', function(e) {
                e.preventDefault();
                $('.table-all').DataTable().ajax.reload(null, false);
                $('.table-today').DataTable().ajax.reload(null, false);
                $('.table-yesterday').DataTable().ajax.reload(null, false);
                $('.table-weekly').DataTable().ajax.reload(null, false);
                $('.table-monthly').DataTable().ajax.reload(null, false);
                // $('.table-search').DataTable().ajax.reload(null, false);
                $('.table-history').DataTable().ajax.reload(null, false);
                reloadCountAuthorityProduct();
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
                reloadCountAuthorityProduct();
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
                reloadCountAuthorityProduct();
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
                reloadCountAuthorityProduct();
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
                reloadCountAuthorityProduct();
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
                reloadCountAuthorityProduct();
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
                reloadCountAuthorityProduct();
            });
            $(document).on('click', '.button-reset-authority-product', function(e) {
                e.preventDefault();
                resetInputForm();
            });
            $(document).on('click', '.button-save-authority-product', function(e) {
                e.preventDefault();
                var rows = $('.rows-authority-product').val();
                var date = $('.date-authority-product').val();
                $.ajax({
                    url: '{{ route('add-authority-product') }}',
                    method: 'GET',
                    _token: token,
                    data: {
                        rows: rows,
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
                            // $('.table-search').DataTable().ajax.reload(null, false);
                            $('.table-history').DataTable().ajax.reload(null, false);
                            reloadCountAuthorityProduct();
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
                            reloadCountAuthorityProduct();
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
                resetInputForm();
                $('.old-id-authority-product').val(id);
                $('.old-rows-authority-product').val(rows);
                $('.old-date-authority-product').val(date);
            });
            $(document).on('click', '.button-update-authority-product', function(e) {
                e.preventDefault();
                var id = $('.old-id-authority-product').val();
                var rows = $('.edit-rows-authority-product').val();
                var date = $('.edit-date-authority-product').val();
                var url = '{{ route('update-authority-product', ['id' => ':id']) }}';
                url = url.replace(':id', id);
                $.ajax({
                    url: url,
                    method: 'GET',
                    _token: token,
                    data: {
                        id: id,
                        rows: rows,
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
                            // $('.table-search').DataTable().ajax.reload(null, false);
                            $('.table-history').DataTable().ajax.reload(null, false);
                            reloadCountAuthorityProduct();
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
                            reloadCountAuthorityProduct();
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
                var url = '{{ route('destroy-authority-product', ['id' => ':id']) }}';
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
                                    reloadCountAuthorityProduct();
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
                                    reloadCountAuthorityProduct();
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
                        reloadCountAuthorityProduct();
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
                var url = '{{ route('authority-product-report') }}?id=:id';
                url = url.replace(':id', id);
                location.href = url;
                $('.table-all').DataTable().ajax.reload(null, false);
                $('.table-today').DataTable().ajax.reload(null, false);
                $('.table-yesterday').DataTable().ajax.reload(null, false);
                $('.table-weekly').DataTable().ajax.reload(null, false);
                $('.table-monthly').DataTable().ajax.reload(null, false);
                // $('.table-search').DataTable().ajax.reload(null, false);
                $('.table-history').DataTable().ajax.reload(null, false);
                reloadCountAuthorityProduct();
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
