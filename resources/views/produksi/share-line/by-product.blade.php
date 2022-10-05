@extends('layouts.app')

@section('title-page')
    By Product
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
@endsection
@section('sortir-menu-item')
@endsection
@section('cutting-menu-item')
@endsection
@section('reproses-menu-item')
@endsection
@section('ultraviolet-menu-item')
@endsection
@section('by-product-menu-item')
    active current-page
@endsection

@section('meta-link')
    <link rel="stylesheet" href="https://cdn.datatables.net/1.12.1/css/dataTables.bootstrap4.min.css">
@endsection

@section('content')
    @include('layouts.sidebar')
    <div class="nk-main">
        <div class="nk-wrap">
            @include('layouts.header')
            <div class="nk-content ">
                <div class="container-fluid">
                    <div class="nk-content-inner">
                        <div class="nk-content-body">
                            <div class="nk-block-head nk-block-head-sm">
                                <div class="nk-block-between">
                                    <div class="nk-block-head-content">
                                        <h3 class="nk-block-title page-title">Data By Product</h3>
                                        <div class="nk-block-des text-soft">
                                        </div>
                                    </div>
                                    <div class="nk-block-head-content">
                                        <div class="toggle-wrap nk-block-tools-toggle">
                                            <a href="#" class="btn btn-icon btn-trigger toggle-expand mr-n1" data-target="pageMenu"><em class="icon ni ni-more-v"></em></a>
                                            <div class="toggle-expand-content" data-content="pageMenu">
                                                <ul class="nk-block-tools g-3">
                                                    <li>
                                                        <div class="drodown">
                                                            <a href="#" class="dropdown-toggle btn btn-white btn-dim btn-outline-light" data-toggle="dropdown"><em
                                                                    class="d-none d-sm-inline icon ni ni-calender-date"></em><span><span class="d-none d-md-inline">{{ date('l, d F Y') }}</span></a>
                                                        </div>
                                                    </li>
                                                    <li class="nk-block-tools-opt">
                                                        <div class="drodown">
                                                            <a href="#" class="dropdown-toggle btn btn-secondary text-white" data-toggle="dropdown"><em
                                                                    class="icon ni ni-printer mr-2"></em>Export</a>
                                                            <div class="dropdown-menu dropdown-menu-right">
                                                                <ul class="link-list-opt no-bdr">
                                                                    <li>
                                                                        <a href="#" class="justify"><span><em class="icon ni ni-file-pdf mr-2 "></em>PDF</span></a>
                                                                    </li>
                                                                    <li>
                                                                        <a href="#" class="justify">
                                                                            <span><em class="icon ni ni-view-panel-sq mr-2"></em>Excel</span>
                                                                        </a>
                                                                    </li>
                                                                </ul>
                                                            </div>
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
                                <div class="row g-gs">
                                    <div class="col-xxl-12 col-sm-12">
                                        <div class="row">
                                            <div class="col-lg">
                                                <div class="card card-bordered pricing text-center">
                                                    <div class="pricing-body">
                                                        <div class="pricing-media"> <img src="{{ asset('lib/images/finish-goods.svg') }}" alt="">
                                                        </div>
                                                        <div class="pricing-title w-220px mx-auto">
                                                            <h5 class="title total-finish">0</h5> <span class="sub-text">Total Finish
                                                                Goods (Y)</span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-lg">
                                                <div class="card card-bordered pricing text-center">
                                                    <div class="pricing-body">
                                                        <div class="pricing-media"> <img src="{{ asset('lib/images/reject.svg') }}" alt="">
                                                        </div>
                                                        <div class="pricing-title w-220px mx-auto">
                                                            <h5 class="title total-reject">0</h5> <span class="sub-text">Total Reject
                                                                (Z)</span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-xxl-12">
                                        <div class="card card-preview">
                                            <div class="card-inner">
                                                <ul class="nav nav-tabs">
                                                    <li class="nav-item">
                                                        <a class="nav-link active tab-finish-toggler" data-toggle="tab" href="#tab-finish">Finish Goods</a>
                                                    </li>
                                                    <li class="nav-item">
                                                        <a class="nav-link tab-reject-toggler" data-toggle="tab" href="#tab-reject">Reject</a>
                                                    </li>
                                                </ul>
                                                <div class="tab-content">
                                                    <div class="tab-pane active" id="tab-finish">
                                                        <div class="table-responsive-xl">
                                                            <table class="display table w-100 table-finish">
                                                                <thead>
                                                                    <tr>
                                                                        <th class="text-center">No.</th>
                                                                        <th class="text-center">By Product</th>
                                                                        <th class="text-center">Label (Y)</th>
                                                                        <th class="text-center">Sisa Hasil</th>
                                                                        <th>Keterangan</th>
                                                                        <th class="text-center">Aksi</th>
                                                                    </tr>
                                                                </thead>
                                                                <tbody class="table-body"></tbody>
                                                            </table>
                                                        </div>
                                                    </div>
                                                    <div class="tab-pane" id="tab-reject">
                                                        <ul class="nav nav-tabs">
                                                            <li class="nav-item">
                                                                <a class="nav-link active tab-sorting-cutting-toggler" data-toggle="tab" href="#tab-sorting-cutting">Sortir / Cutting</a>
                                                            </li>
                                                            <li class="nav-item">
                                                                <a class="nav-link tab-ultraviolet-toggler" data-toggle="tab" href="#tab-ultraviolet">Ultraviolet</a>
                                                            </li>
                                                        </ul>
                                                        <div class="tab-content">
                                                            <div class="row">
                                                                <div class="col-lg text-right">
                                                                    <button type="button" class="print-all-reject btn mx-2 btn-danger mb-4" data-toggle="modal" data-target="#modal-print-z">
                                                                        <em class="icon ni ni-printer"></em>
                                                                        <span>Print Label (Z)</span>
                                                                    </button>
                                                                </div>
                                                            </div>
                                                            <div class="tab-pane active" id="tab-sorting-cutting">
                                                                <div class="table-responsive-xl">
                                                                    <table class="display table w-100 table-sorting-cutting-reject">
                                                                        <thead>
                                                                            <tr>
                                                                                <th>
                                                                                    <div class="custom-control custom-control-sm custom-checkbox">
                                                                                        <input autocomplete="off" type="checkbox"
                                                                                            class="custom-control-input sorting-cutting-reject-check-all form-control"
                                                                                            id="sorting-cutting-reject-check-all">
                                                                                        <label class="custom-control-label" for="sorting-cutting-reject-check-all"></label>
                                                                                    </div>
                                                                                </th>
                                                                                <th>No.</th>
                                                                                <th>Label (Z)</th>
                                                                                <th>By Product</th>
                                                                                <th>Berat Netto (Kg)</th>
                                                                            </tr>
                                                                        </thead>
                                                                        <tbody class="table-body"></tbody>
                                                                    </table>
                                                                </div>
                                                            </div>
                                                            <div class="tab-pane" id="tab-ultraviolet">
                                                                <div class="table-responsive-xl">
                                                                    <table class="display table w-100 table-ultraviolet-reject">
                                                                        <thead>
                                                                            <tr>
                                                                                <th>
                                                                                    <div class="custom-control custom-control-sm custom-checkbox">
                                                                                        <input autocomplete="off" type="checkbox" class="custom-control-input ultraviolet-reject-check-all form-control"
                                                                                            id="ultraviolet-reject-check-all">
                                                                                        <label class="custom-control-label" for="ultraviolet-reject-check-all"></label>
                                                                                    </div>
                                                                                </th>
                                                                                <th>No.</th>
                                                                                <th>Label (Z)</th>
                                                                                <th>By Product</th>
                                                                                <th>Berat Netto (Kg)</th>
                                                                            </tr>
                                                                        </thead>
                                                                        <tbody class="table-body"></tbody>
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
                    </div>
                </div>
            </div>
            @include('layouts.footer')
        </div>
    </div>
@endsection

@section('script')
    <script src="https://cdn.datatables.net/1.12.1/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.12.1/js/dataTables.bootstrap4.min.js"></script>
    <script>
        function reloadTotalFinishUltraviolet(data) {
            $.ajaxSetup({
                headers: {
                    'csrftoken': '{{ csrf_token() }}'
                }
            });
            var token = '{{ Session::token() }}';
            $.ajax({
                url: '{{ route('count-finish-by-product', ['id' => $dataShareLine->id, 'idp' => $dataUltraviolet->id, 'idl' => $dataUltraviolet->id_label]) }}',
                method: 'GET',
                _token: token,
                data: {},
                async: true,
                dataType: 'json',
                beforeSend: function() {
                    $('.total-finish').html();
                },
                success: function(data) {
                    $('.total-finish').html(data.count);
                },
                error: function(data, xhr, status, error) {
                    errorMessageToast();
                    //error.play();
                    //clearconsole();
                }
            });
            return data;
        }

        function reloadTotalRejectUltraviolet(data) {
            $.ajaxSetup({
                headers: {
                    'csrftoken': '{{ csrf_token() }}'
                }
            });
            var token = '{{ Session::token() }}';
            $.ajax({
                url: '{{ route('count-reject-by-product', ['id' => $dataShareLine->id, 'idp' => $dataUltraviolet->id, 'idl' => $dataUltraviolet->id_label]) }}',
                method: 'GET',
                _token: token,
                data: {},
                async: true,
                dataType: 'json',
                beforeSend: function() {
                    $('.total-reject').html();
                },
                success: function(data) {
                    $('.total-reject').html(data.count);
                },
                error: function(data, xhr, status, error) {
                    errorMessageToast();
                    //error.play();
                    //clearconsole();
                }
            });
            return data;
        }

        function reloadTableSortingCutting($data) {
            $.ajaxSetup({
                headers: {
                    'csrftoken': '{{ csrf_token() }}'
                }
            });
            var token = '{{ Session::token() }}';
            $.ajax({
                url: '{{ route('all-sorting-cutting-by-product', ['id' => $dataShareLine->id, 'idp' => $dataUltraviolet->id, 'idl' => $dataUltraviolet->id_label]) }}',
                method: 'GET',
                _token: token,
                async: true,
                dataType: 'json',
                beforeSend: function() {
                    var table_sorting_cutting = $('.table-sorting-cutting-reject').DataTable();
                    table_sorting_cutting.destroy();
                },
                success: function(data) {
                    table_sorting_cutting = $('.table-sorting-cutting-reject').DataTable({
                        data: data,
                        columns: [{
                                data: 'check',
                                orderable: false,
                                searchable: false
                            },
                            {
                                data: 'number',
                                orderable: false,
                                searchable: false
                            },
                            {
                                data: 'label',
                                orderable: true,
                                searchable: true
                            },
                            {
                                data: 'product',
                                orderable: true,
                                searchable: true
                            },
                            {
                                data: 'total_weights',
                                orderable: true,
                                searchable: true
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

        $(document).ready(function() {
            $.ajaxSetup({
                headers: {
                    'csrftoken': '{{ csrf_token() }}'
                }
            });
            var token = '{{ Session::token() }}';
            reloadTotalFinishUltraviolet();
            reloadTotalRejectUltraviolet();
            var table_sorting_cutting = $('.table-sorting-cutting-reject').DataTable();
            table_sorting_cutting.destroy();
            reloadTableSortingCutting();
            var table_finish = $('.table-finish').DataTable({
                autoWidth: true,
                processing: true,
                serverSide: true,
                ajax: '{{ route('all-finish-by-product', ['id' => $dataShareLine->id, 'idp' => $dataUltraviolet->id, 'idl' => $dataUltraviolet->id_label]) }}',
                headers: {
                    'CSRFToken': token
                },
                columns: [{
                        data: 'DT_RowIndex',
                        name: 'DT_RowIndex',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'produk_bahan_baku',
                        name: 'ultraviolets.produk_bahan_baku',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'label',
                        name: 'ultraviolets.label_ultraviolet',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'sisa_hasil',
                        name: 'ultraviolets.sisa_hasil_berat',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'keterangan',
                        name: 'keterangan',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'action',
                        name: 'action',
                        orderable: false,
                        searchable: false
                    }
                ],
                rowsGroup: [0, 1, 3]
            });
            var table_reject = $('.table-ultraviolet-reject').DataTable({
                autoWidth: true,
                processing: true,
                serverSide: true,
                ajax: '{{ route('all-reject-by-product', ['id' => $dataShareLine->id, 'idp' => $dataUltraviolet->id, 'idl' => $dataUltraviolet->id_label]) }}',
                headers: {
                    'CSRFToken': token
                },
                columns: [{
                        data: 'check',
                        name: 'check',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'DT_RowIndex',
                        name: 'DT_RowIndex',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'label_ultraviolet',
                        name: 'ultraviolets.label_ultraviolet',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'produk_bahan_baku',
                        name: 'ultraviolets.produk_bahan_baku',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'netto',
                        name: 'ultraviolets.berat_netto_ultraviolet',
                        orderable: true,
                        searchable: true
                    },
                    /*{
                        data: 'susut',
                        name: 'susut',
                        orderable: true,
                        searchable: true
                    }, */
                    /* {
                        data: 'keterangan',
                        name: 'keterangan',
                        orderable: false,
                        searchable: false
                    }, */
                    /* {
                        data: 'action',
                        name: 'action',
                        orderable: false,
                        searchable: false
                    } */
                ],
                rowsGroup: [0, 1]
            });
            $('.print-all-reject').attr('disabled', 'disabled');
            $('.tab-finish-toggler').on('click', function() {
                reloadTotalFinishUltraviolet();
                reloadTotalRejectUltraviolet();
                reloadTableSortingCutting();
                $('.table-finish').DataTable().ajax.reload(null, false);
                $('.table-ultraviolet-reject').DataTable().ajax.reload(null, false);
            });
            $('.tab-sorting-cutting-toggler').on('click', function() {
                reloadTotalFinishUltraviolet();
                reloadTotalRejectUltraviolet();
                $('.table-finish').DataTable().ajax.reload(null, false);
                $('.table-ultraviolet-reject').DataTable().ajax.reload(null, false);
            });
            $('.tab-ultraviolet-toggler').on('click', function() {
                reloadTotalFinishUltraviolet();
                reloadTotalRejectUltraviolet();
                reloadTableSortingCutting();
                $('.table-finish').DataTable().ajax.reload(null, false);
                $('.table-ultraviolet-reject').DataTable().ajax.reload(null, false);
            });
            $(document).on('click', '.print-all-finish', function(e) {
                e.preventDefault();
                var checksackdata = $(this).data('idx');
                //var url_print_all = '{{ route('print-finish-ultraviolet', ['id' => $dataShareLine->id, 'idp' => $dataUltraviolet->id, 'idl' => $dataUltraviolet->id_label, ':data']) }}';
                var url_print_all = "{{ route('print-label-y-by-product') }}?share_line=:share_line&production=:production&label=:label&number=:number&status=:status";
                url_print_all = url_print_all.replace(':number', checksackdata);
                url_print_all = url_print_all.replace(':share_line', '{{ $dataShareLine->id }}');
                url_print_all = url_print_all.replace(':production', '{{ $dataUltraviolet->id }}');
                url_print_all = url_print_all.replace(':label', '{{ $dataUltraviolet->id_label }}');
                url_print_all = url_print_all.replace(':status', 'sorting');
                //centeredPopup(url_print_all, 'myWindow', '1024', '600', 'yes');
                location.href = url_print_all;
                reloadDotsNotifications();
                Swal.fire({
                    position: 'top-end',
                    icon: 'success',
                    title: 'Berhasil Print Finish UV Beberapa Label',
                    showConfirmButton: false,
                    timer: 3000,
                    toast: true
                });
            });
            $('.table tbody').on('click', '.ultraviolet-reject-checker', function() {
                if ($(this).prop('checked') != true) {
                    $('.ultraviolet-reject-check-all').prop('checked', false);
                }
                let all_checked = $('.table tbody .ultraviolet-reject-checker:checked');
                let status_print = (all_checked.length > 0);
                $('.print-all-reject').prop('disabled', !status_print);
            });
            $(document).on('click', '.ultraviolet-reject-check-all', function() {
                var checkAll = $('.ultraviolet-reject-check-all').prop('checked');
                if (checkAll) {
                    $('.ultraviolet-reject-checker').prop('checked', true);
                    $('.print-all-reject').removeAttr('disabled', 'disabled');
                } else {
                    $('.ultraviolet-reject-checker').prop('checked', false);
                    $('.print-all-reject').attr('disabled', 'disabled');
                }
            });
            $('.table tbody').on('click', '.sorting-cutting-reject-checker', function() {
                if ($(this).prop('checked') != true) {
                    $('.sorting-cutting-reject-check-all').prop('checked', false);
                }
                let all_checked = $('.table tbody .sorting-cutting-reject-checker:checked');
                let status_print = (all_checked.length > 0);
                $('.print-all-reject').prop('disabled', !status_print);
            });
            $(document).on('click', '.sorting-cutting-reject-check-all', function() {
                var checkAll = $('.sorting-cutting-reject-check-all').prop('checked');
                if (checkAll) {
                    $('.sorting-cutting-reject-checker').prop('checked', true);
                    $('.print-all-reject').removeAttr('disabled', 'disabled');
                } else {
                    $('.sorting-cutting-reject-checker').prop('checked', false);
                    $('.print-all-reject').attr('disabled', 'disabled');
                }
            });
            $(document).on('click', '.print-all-reject', function(e) {
                e.preventDefault();
                var checksackdata = [];
                var products = [];
                var weightdata = [];
                var status = [];
                $('.checker:checked').each(function(e) {
                    checksackdata.push($(this).data('idx'));
                    products.push($(this).data('products'));
                    weightdata.push($(this).data('weights'));
                    status.push($(this).data('status'));
                });
                var sentence = ['ultraviolet'];
                /* let found = products.every((item) => string.includes(item));
                let status = found ? "ultraviolet" : "sorting";
                console.log(status); */
                for (var index = 0; index < sentence.length; index++) {
                    for (var outerIndex = 0; outerIndex < status.length; outerIndex++) {
                        if (sentence[index].includes(status[outerIndex])) {
                            print_status = 'ultraviolet';
                        } else {
                            print_status = 'sorting';
                        }
                    }
                }
                var url_print_all_reject =
                    "{{ route('store-print-reject-ultraviolet', ['id' => $dataShareLine->id, 'idp' => $dataUltraviolet->id, 'idl' => $dataUltraviolet->id_label]) }}";
                //var url_print_all = "{{ route('print-reject-ultraviolet', ['id' => $dataShareLine->id, 'idp' => $dataUltraviolet->id, 'idl' => $dataUltraviolet->id_label, ':data']) }}";
                var url_print_all = "{{ route('print-label-z') }}?share_line=:share_line&production=:production&label=:label&number=:number&status=:status";
                separator = '-';
                var new_checksackdata = checksackdata.join(separator);
                url_print_all = url_print_all.replace(':number', new_checksackdata);
                url_print_all = url_print_all.replace(':share_line', '{{ $dataShareLine->id }}');
                url_print_all = url_print_all.replace(':production', '{{ $dataUltraviolet->id }}');
                url_print_all = url_print_all.replace(':label', '{{ $dataUltraviolet->id_label }}');
                url_print_all = url_print_all.replace(':status', print_status);
                $.ajax({
                    url: url_print_all_reject,
                    type: 'GET',
                    _token: token,
                    enctype: 'multipart/form-data',
                    data: {
                        data_reject: checksackdata,
                        products: products,
                        total_weights: weightdata
                    },
                    dataType: 'json',
                    async: true,
                    beforeSend: function() {},
                    success: function(data) {
                        if (data.code == 0) {
                            reloadTotalFinishUltraviolet();
                            reloadTotalRejectUltraviolet();
                            reloadTableSortingCutting();
                            $('.table-finish').DataTable().ajax.reload(null, false);
                            $('.table-ultraviolet-reject').DataTable().ajax.reload(null, false);
                            Swal.fire({
                                position: 'top-end',
                                icon: 'error',
                                title: data.message,
                                showConfirmButton: false,
                                timer: 3000,
                                toast: true
                            });
                            //error.play();
                            //clearconsole();
                        } else if (data.code == 1) {
                            //centeredPopup(url_print_all, 'myWindow', '1024', '600', 'yes');
                            location.href = url_print_all;
                            reloadTotalFinishUltraviolet();
                            reloadTotalRejectUltraviolet();
                            reloadTableSortingCutting();
                            $('.table-finish').DataTable().ajax.reload(null, false);
                            $('.table-ultraviolet-reject').DataTable().ajax.reload(null, false);
                            reloadDotsNotifications();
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
                        } else if (data.code == 2) {
                            $.ajax({
                                url: url_print_all_reject,
                                type: 'GET',
                                _token: token,
                                enctype: 'multipart/form-data',
                                data: {
                                    data_reject: checksackdata,
                                    products: products,
                                    total_weights: weightdata
                                },
                                dataType: 'json',
                                async: true,
                                beforeSend: function() {},
                                success: function(data) {
                                    if (data.code == 0) {
                                        reloadTotalFinishUltraviolet();
                                        reloadTotalRejectUltraviolet();
                                        reloadTableSortingCutting();
                                        $('.table-finish').DataTable().ajax.reload(null, false);
                                        $('.table-ultraviolet-reject').DataTable().ajax.reload(null, false);
                                        Swal.fire({
                                            position: 'top-end',
                                            icon: 'error',
                                            title: data.message,
                                            showConfirmButton: false,
                                            timer: 3000,
                                            toast: true
                                        });
                                        //error.play();
                                        //clearconsole();
                                    } else if (data.code == 1) {
                                        //centeredPopup(url_print_all, 'myWindow', '1024', '600', 'yes');
                                        location.href = url_print_all;
                                        reloadTotalFinishUltraviolet();
                                        reloadTotalRejectUltraviolet();
                                        reloadTableSortingCutting();
                                        $('.table-finish').DataTable().ajax.reload(null, false);
                                        $('.table-ultraviolet-reject').DataTable().ajax.reload(null, false);
                                        reloadDotsNotifications();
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
                        }
                    },
                    error: function(data, xhr, status, error) {
                        errorMessageToast();
                        //error.play();
                        //clearconsole();
                    }
                });
            });
        });
    </script>
@endsection
