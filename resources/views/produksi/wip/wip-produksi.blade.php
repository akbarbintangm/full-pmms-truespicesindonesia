@extends('layouts.app')

@section('title-page')
    WIP
@endsection

@section('body')
    ui-rounder npc-default has-sidebar
@endsection

@section('wip-menu-item')
    active current-page
@endsection
@section('wip-master-menu-item')
    active current-page
@endsection
@section('wip-menu-content')
    menu-active
@endsection
@section('wip-menu')
    active
@endsection
@section('wip-data-menu-item')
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
                                        <h3 class="nk-block-title page-title">Work In Progress</h3>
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
                                                        <button type="button" data-toggle="modal" data-target="#modal-add" class="add-data btn btn-primary"><em class="icon ni ni-plus-c"></em><span>Buat
                                                                WIP
                                                                Produksi</span>
                                                        </button>
                                                    </li>
                                                    <li class="nk-block-tools-opt">
                                                        <button type="button" data-toggle="modal" data-target="#print-pallet" class="btn btn-secondary"><em
                                                                class="icon ni ni-printer"></em><span>Export</span>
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
                                        <div class="card ">
                                            <div class="nk-ecwg nk-ecwg6">
                                                <div class="card-inner">
                                                    <div class="card-title-group">
                                                        <div class="card-title">
                                                            <h6 class="title">Total Finish Goods</h6>
                                                        </div>
                                                    </div>
                                                    <div class="data">
                                                        <div class="data-group">
                                                            <div class="amount total-finish">0</div>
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
                                            <div class="card-inner">
                                                <div class="table-responsive-xl">
                                                    <table class="display table w-100 table-finish">
                                                        <thead>
                                                            <tr>
                                                                <th>Kode Pallet</th>
                                                                <th>Status</th>
                                                                <th>Total Karung</th>
                                                                <th>Finish Goods (By Product)</th>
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
            @include('layouts.footer')
        </div>
    </div>

    <div class="modal fade" id="modal-add">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Cari Finish Goods</h5>
                    <button class="close button-close-modal" data-dismiss="modal" aria-label="Close">
                        <em class="icon ni ni-cross"></em>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="alert alert-pro alert-danger mb-3" role="alert">
                        <div class="alert-text">
                            <h6>Attention</h6>
                            <small class="text-secondary">
                                <em class="icon ni ni-bullet-fill mr-1"></em> Status : <span class="badge badge-status-pallet badge-outline-success">Available</span>
                            </small>
                        </div>
                    </div>
                    <div class="row form-group">
                        <div class="col-lg">
                            <label class="form-label" for="pallet-select">Pallet Number</label>
                            <div class="form-control-wrap">
                                <select name="pallet[]" class="pallet-select form-control form-control-lg" placeholder="Pilih Pallet" data-search="on"></select>
                            </div>
                        </div>
                        <div class="col-lg">
                            <label class="form-label" for="label-select">Kapasitas Karung</label>
                            <div class="form-control-wrap">
                                <select name="contains[]" class="contains-select form-control form-control-lg" placeholder="Pilih Isi Karung" data-search="on"></select>
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="label-select">Label (Y)</label>
                        <div class="form-control-wrap">
                            <select name="label[]" id="label-select" class="label-select form-control form-control-lg" data-max="6" data-search="on"></select>
                        </div>
                    </div>
                    <div class="form-group view-sack-label">
                        <label class="form-label" for="label-sack-select">Daftar Label Sak (Y)</label>
                        <div class="form-control-wrap">
                            <select name="label_detail[]" id="label-sack-select" class="label-sack-select form-control form-control-lg" data-search="on" multiple></select>
                        </div>
                    </div>
                    <div class="form-group text-right mt-3">
                        <button type="button" data-dismiss="modal" data-toggle="modal" class="btn btn-lg mx-2 btn-outline-light">Batal</button>
                        <button type="button" class="button-reset-wip btn btn-lg mx-2 btn-dark">Reset</button>
                        <button type="submit" class="button-add-wip btn btn-lg mx-2 btn-primary">Simpan</button>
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
                    <h5 class="modal-title">Tambah Karung Pada WIP - <b class="badge-pallet-number">P/00</b></h5>
                    <button class="close button-close-modal" data-dismiss="modal" aria-label="Close">
                        <em class="icon ni ni-cross"></em>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="alert alert-pro alert-danger mb-3" role="alert">
                        <div class="alert-text">
                            <h6>Attention</h6>
                            <small class="text-secondary">
                                <em class="icon ni ni-bullet-fill mr-1"></em> Pallet Number : <span class="badge badge-pallet-number">P/00</span>
                            </small>
                            <br>
                            <small class="text-secondary">
                                <em class="icon ni ni-bullet-fill mr-1"></em> Kapasitas Karung : <span class="badge badge-sack-capacity">0</span>
                            </small>
                            <br>
                            <small class="text-secondary">
                                <em class="icon ni ni-bullet-fill mr-1"></em> Label Utama : <span class="badge badge-label">Y</span>
                            </small>
                            <br>
                            <small class="text-secondary">
                                <em class="icon ni ni-bullet-fill mr-1"></em> Status Sebelumnya : <span class="badge badge-status-pallet">Full</span>
                            </small>
                        </div>
                    </div>
                    <div class="card card-preview mb-2">
                        <div class="card-inner">
                            <div class="table-responsive table-responsive-sm table-responsive-md table-responsive-lg table-responsive-xl">
                                <table class="display table w-100 table-detail-finish">
                                    <thead>
                                        <tr>
                                            <th>No.</th>
                                            <th>Label (Y)</th>
                                            <th>Berat Karung (Kg)</th>
                                            <th>Berat Sampel (Kg)</th>
                                            <th>Hasil Sampel (Kg)</th>
                                            <th>Simpan</th>
                                            <th>Reset</th>
                                        </tr>
                                    </thead>
                                    <tbody class="table-body"></tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    <div class="form-group view-sack-label">
                        <label class="form-label" for="label-sack-select-add">Tambah Daftar Label Sak (Y)</label>
                        <div class="form-control-wrap">
                            <select name="label_detail[]" id="label-sack-select-add" class="label-sack-select-add form-control form-control-lg" data-search="on" multiple></select>
                        </div>
                    </div>
                    <div class="form-group text-right mt-3">
                        <button type="button" data-dismiss="modal" data-toggle="modal" class="btn btn-lg mx-2 btn-outline-light">Batal</button>
                        <button type="button" class="button-reset-wip btn btn-lg mx-2 btn-dark">Reset</button>
                        <button type="submit" class="button-add-sack-wip btn btn-lg mx-2 btn-primary">Simpan</button>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <p class="text-left">&copy; 2019 TruSpices Indonesia. All Rights Reserved.</p>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modal-detail-pallet">
        <div class="modal-dialog modal-xl" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Detail Pallet - <b class="title-pallet-number">P/00</b></h5>
                    <button class="close button-close-modal" data-dismiss="modal" aria-label="Close">
                        <em class="icon ni ni-cross"></em>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="alert alert-pro alert-danger mb-3" role="alert">
                        <div class="alert-text">
                            <h6>Attention</h6>
                            <small class="text-secondary">
                                <em class="icon ni ni-bullet-fill mr-1"></em> 1 Pallet Maks. <b class="number-max-contains">0</b> Karung<br>
                                <em class="icon ni ni-bullet-fill mr-1"></em> Status : <span class="badge badge-status-pallet">Full</span>
                            </small>
                        </div>
                    </div>
                    <div class="card card-preview">
                        <div class="card-inner">
                            <div class="table-responsive-xl">
                                <table class="display table w-100 table-detail-finish">
                                    <thead>
                                        <tr>
                                            <th>No.</th>
                                            <th>Label (Y)</th>
                                            <th>Berat Karung (Kg)</th>
                                            <th>Berat Sampel (Kg)</th>
                                            <th>Hasil Sampel (Kg)</th>
                                            <th>Simpan</th>
                                            <th>Reset</th>
                                        </tr>
                                    </thead>
                                    <tbody class="table-body"></tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <p class="text-left">&copy; 2019 TruSpices Indonesia. All Rights Reserved.</p>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="print-pallet">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Laporan Pallet</h5>
                    <button class="close button-close-modal" data-dismiss="modal" aria-label="Close">
                        <em class="icon ni ni-cross"></em>
                    </button>
                </div>
                <div class="modal-body">
                    <form class="form-validate is-alter">
                        <div class="form-group">
                            <label class="form-label">Pallet Number</label>
                            <div class="form-control-wrap">
                                <select class="print-pallet-select form-control" data-search="on"></select>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Goods On Pallet Dated</label>
                            <div class="form-control-wrap">
                                <input type="text" class="date print-goods-date form-control date-picker">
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
                                <div class="form-group text-right mt-3">
                                    <button type="submit" class="btn-pallet-print btn btn-lg btn-success"><em class="icon ni ni-file-xls mr-2"></em>Excel</button>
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
    <script type="text/javascript">
        function resetFormsWIP(data) {
            $('.label-select').html('');
            $('.label-sack-select').html('');
            $('.pallet-select').html('');
            $('.contains-select').html('');
            $('.label-sack-select-add').html('');
            $('.label-select').attr('disabled', 'disabled');
            $('.label-sack-select').attr('disabled', 'disabled');
            $('.pallet-select').removeAttr('disabled', 'disabled');
            $('.contains-select').attr('disabled', 'disabled');
            $('.label-sack-select-add').removeAttr('disabled', 'disabled');
        }

        function reloadCountWIP(data) {
            $.ajaxSetup({
                headers: {
                    'csrftoken': '{{ csrf_token() }}'
                }
            });
            var token = '{{ Session::token() }}';
            $.ajax({
                url: '{{ route('count-wip-produksi') }}',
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

        function getDetailUltraviolet(data) {
            $.ajaxSetup({
                headers: {
                    'csrftoken': '{{ csrf_token() }}'
                }
            });
            var token = '{{ Session::token() }}';
            var url = '{{ route('detail-ultraviolet-finish-wip-produksi', ['id' => ':data']) }}';
            url = url.replace(':data', data);
            $('.label-sack-select').select2({
                allowClear: true,
                placeholder: 'Pilih Label',
                ajax: {
                    url: url,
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
            return data;
        }

        function getDetailUltravioletForAdd(data) {
            $.ajaxSetup({
                headers: {
                    'csrftoken': '{{ csrf_token() }}'
                }
            });
            var token = '{{ Session::token() }}';
            var url = '{{ route('detail-ultraviolet-finish-wip-produksi', ['id' => ':data']) }}';
            url = url.replace(':data', data);
            $('.label-sack-select-add').select2({
                allowClear: true,
                placeholder: 'Pilih Label',
                ajax: {
                    url: url,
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
            return data;
        }

        function reloadTableFinish(data) {
            $.ajaxSetup({
                headers: {
                    'csrftoken': '{{ csrf_token() }}'
                }
            });
            var token = '{{ Session::token() }}';
            var url = '{{ route('detail-finish-wip-produksi', ['id' => ':data']) }}';
            url = url.replace(':data', data);
            $.ajax({
                url: url,
                method: 'GET',
                _token: token,
                async: true,
                dataType: 'json',
                beforeSend: function() {
                    var table_detail_finish = $('.table-detail-finish').DataTable();
                    table_detail_finish.destroy();
                    $('.badge-status-pallet').removeClass('badge-outline-dark');
                },
                success: function(data) {
                    $('.title-pallet-number').html(data.pallet);
                    $('.number-max-contains').html(data.max_contains);
                    $('.badge-status-pallet').html(data.status_contains);
                    $('.badge-status-pallet').addClass('badge-outline-' + data.status_color);
                    table_detail_finish = $('.table-detail-finish').DataTable({
                        data: data.table,
                        columns: [{
                                data: 'number',
                                name: 'number',
                                orderable: false,
                                searchable: false
                            },
                            {
                                data: 'label',
                                name: 'label',
                                orderable: true,
                                searchable: true
                            },
                            {
                                data: 'berat_karung',
                                name: 'berat_karung',
                                orderable: true,
                                searchable: true
                            },
                            {
                                data: 'berat_sampel',
                                name: 'berat_sampel',
                                orderable: true,
                                searchable: true
                            },
                            {
                                data: 'hasil_sampel',
                                name: 'hasil_sampel',
                                orderable: true,
                                searchable: true
                            },
                            {
                                data: 'save',
                                name: 'save',
                                orderable: false,
                                searchable: false
                            },
                            {
                                data: 'reset',
                                name: 'reset',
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
            return data;
        }
        $(document).ready(function() {
            $.ajaxSetup({
                headers: {
                    'csrftoken': '{{ csrf_token() }}'
                }
            });
            var token = '{{ Session::token() }}';
            resetFormsWIP();
            reloadCountWIP();
            var table_detail_finish = $('.table-detail-finish').DataTable();
            table_detail_finish.destroy();
            $('.label-select').select2({
                allowClear: true,
                placeholder: 'Pilih Label',
                ajax: {
                    url: '{{ route('ultraviolet-finish-wip-produksi') }}',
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
            $('.pallet-select').select2({
                allowClear: true,
                placeholder: 'Pilih Pallet',
                ajax: {
                    url: '{{ route('pallet-production-wip-produksi') }}',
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
            $('.contains-select').select2({
                allowClear: true,
                placeholder: 'Pilih Isi Karung',
                ajax: {
                    url: '{{ route('contains-production-wip-produksi') }}',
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
            $('.print-pallet-select').select2({
                allowClear: true,
                placeholder: 'Pilih Pallet WIP',
                ajax: {
                    url: '{{ route('get-wip-produksi') }}',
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
            var table_finish = $('.table-finish').DataTable({
                autoWidth: true,
                processing: true,
                serverSide: true,
                ajax: '{{ route('all-finish-wip-produksi') }}',
                headers: {
                    'CSRFToken': token
                },
                columns: [{
                        data: 'code_pallet',
                        name: 'code_pallet',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'status_pallet',
                        name: 'status_pallet',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'total_sack',
                        name: 'total_sack',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'by_product',
                        name: 'by_product',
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
                        data: 'action',
                        name: 'action',
                        orderable: false,
                        searchable: false
                    }
                ]
            });
            $(document).on('click', '.add-data', function() {
                resetFormsWIP();
            });
            $(document).on('click', '.edit-data', function() {
                resetFormsWIP();
                var id = $(this).data('id');
                var pallet = $(this).data('pallet-code');
                var total_now = $(this).data('total-sack');
                var capacity = $(this).data('max-contains');
                var id_label = $(this).data('id-label');
                //var label = $(this).data('label');
                var status = $(this).data('status-contains');
                $('.badge-pallet-number').html(pallet);
                $('.badge-sack-capacity').html(capacity);
                //$('.badge-label').html(label);
                $('.badge-status-pallet').html(status);
                reloadTableFinish(id);
                getDetailUltravioletForAdd(id_label);
                var total_length = capacity - total_now;
                $('.label-sack-select-add').on('change', function() {
                    if ($(this).val().length == total_length || $(this).val().length >= total_length) {
                        $(this).attr('disabled', 'disabled');
                    } else {
                        $(this).removeAttr('disabled', 'disabled');
                    }
                });
            });
            $(document).on('click', '.delete-data', function() {
                var id = $(this).data('id');
                var url_delete = '{{ route('hapus-wip-produksi', ['id' => ':data']) }}';
                url_delete = url_delete.replace(':data', id);
                Swal.fire({
                    title: 'Apakah Anda ingin menghapus data ini?',
                    showDenyButton: true,
                    confirmButtonText: 'Hapus',
                    denyButtonText: 'Tidak',
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            url: url_delete,
                            type: 'GET',
                            _token: token,
                            enctype: 'multipart/form-data',
                            data: {},
                            async: true,
                            dataType: 'json',
                            beforeSend: function() {},
                            success: function(data) {
                                if (data.code == 0) {
                                    $('.table-finish').DataTable().ajax.reload(null,
                                        false);
                                    reloadCountWIP();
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
                                    $('.table-finish').DataTable().ajax.reload(null,
                                        false);
                                    reloadCountWIP();
                                    resetFormsWIP();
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
            $(document).on('click', '.view-data', function() {
                var id = $(this).data('id');
                reloadTableFinish(id);
            });
            $(document).on('click', '.button-reset-wip', function() {
                resetFormsWIP();
            });
            $(document).on('click', '.button-add-wip', function() {
                var label = $('.label-select').val();
                var label_detail = $('.label-sack-select').val();
                var pallet = $('.pallet-select').val();
                var contains = $('.contains-select').val();
                var url_add = '{{ route('tambah-wip-produksi') }}';
                $.ajax({
                    url: url_add,
                    type: 'GET',
                    _token: token,
                    enctype: 'multipart/form-data',
                    data: {
                        'label_ultraviolet': label,
                        'label_detail_ultraviolet': label_detail,
                        'pallet_production': pallet,
                        'contains_production': contains,
                    },
                    async: true,
                    dataType: 'json',
                    beforeSend: function() {},
                    success: function(data) {
                        if (data.code == 0) {
                            $('.table-finish').DataTable().ajax.reload(null, false);
                            reloadCountWIP();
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
                            $('.button-close-modal').trigger('click');
                            $('.table-finish').DataTable().ajax.reload(null, false);
                            reloadCountWIP();
                            resetFormsWIP();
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
                        //clearconsole();
                    }
                });
            });
            $(document).on('click', '.button-add-sack-wip', function() {
                var id = $('.edit-data').data('id');
                reloadTableFinish(id);
                // var label = $('.edit-data').data('id-label');
                var label_detail_add = $('.label-sack-select-add').val();
                var url_add_sack = '{{ route('tambah-sak-wip-produksi', [':id']) }}';
                url_add_sack = url_add_sack.replace(':id', id);
                $.ajax({
                    url: url_add_sack,
                    type: 'GET',
                    _token: token,
                    enctype: 'multipart/form-data',
                    data: {
                        //'label_ultraviolet': label,
                        'label_detail_ultraviolet': label_detail_add
                    },
                    async: true,
                    dataType: 'json',
                    beforeSend: function() {},
                    success: function(data) {
                        if (data.code == 0) {
                            $('.table-finish').DataTable().ajax.reload(null, false);
                            reloadCountWIP();
                            reloadTableFinish(id);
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
                            $('.button-close-modal').trigger('click');
                            $('.table-finish').DataTable().ajax.reload(null, false);
                            reloadCountWIP();
                            resetFormsWIP();
                            reloadTableFinish(id);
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
                        //clearconsole();
                    }
                });
            });
            $(document).on('click', '.btn-pallet-print', function(e) {
                e.preventDefault();
                var wip = $('.print-pallet-select').val();
                var date = $('.print-goods-date').val();
                var url = '{{ route('wip-report') }}?wip=:wip&date=:date';
                url = url.replace(':wip', wip);
                url = url.replace(':date', date);
                location.href = url;
                $('.button-close-modal').trigger('click');
                $('.table-finish').DataTable().ajax.reload(null, false);
                reloadCountWIP();
                resetFormsWIP();
                reloadDotsNotifications();
                Swal.fire({
                    position: 'top-end',
                    icon: 'success',
                    title: data.message,
                    showConfirmButton: false,
                    timer: 3000,
                    toast: true
                });
            });
            $(document).on('change', '.sample-select', function(e) {
                e.preventDefault();
                var total_sack = parseFloat($(this).closest('tr').find('.total-sack').html()) || 0;
                //var total_sample = parseFloat($(this).closest('tr').find('.total-sample').html()) || 0;
                var sample = $(this).val();
                var final_total_sample = total_sack - sample;
                $(this).closest('tr').find('.total-sample').html(final_total_sample);
            });
            $(document).on('click', '.detail-wip-printed', function(e) {
                e.preventDefault();
                var id_wip = $(this).data('wip');
                var id_wip_detail = $(this).data('id');
                var id_number_wip = $(this).data('idx');
                var sample = $(this).closest('tr').find('.sample-select').val();
                url_edit_detail_wip = "{{ route('edit-detail-wip-produksi', ['id' => ':id', 'sid' => ':sid']) }}";
                url_edit_detail_wip = url_edit_detail_wip.replace(':id', id_wip_detail);
                url_edit_detail_wip = url_edit_detail_wip.replace(':sid', id_number_wip);
                $.ajax({
                    url: url_edit_detail_wip,
                    type: 'GET',
                    _token: token,
                    enctype: 'multipart/form-data',
                    data: {
                        sample_weight: sample,
                    },
                    async: true,
                    dataType: 'json',
                    beforeSend: function() {},
                    success: function(data) {
                        if (data.code == 0) {
                            $('.table-finish').DataTable().ajax.reload(null, false);
                            reloadCountWIP();
                            reloadTableFinish(id_wip);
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
                            //$('.button-close-modal').trigger('click');
                            $('.table-finish').DataTable().ajax.reload(null, false);
                            reloadCountWIP();
                            resetFormsWIP();
                            reloadTableFinish(id_wip);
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
                        //clearconsole();
                    }
                });
            });
            $(document).on('click', '.reset-detail-wip-row', function(e) {
                e.preventDefault();
                var id_wip = $(this).data('wip');
                var id_wip_detail = $(this).data('id');
                var id_number_wip = $(this).data('idx');
                var sample = $(this).closest('tr').find('.sample-select').val();
                url_reset_detail_wip = "{{ route('reset-detail-wip-produksi', ['id' => ':id', 'sid' => ':sid']) }}";
                url_reset_detail_wip = url_reset_detail_wip.replace(':id', id_wip_detail);
                url_reset_detail_wip = url_reset_detail_wip.replace(':sid', id_number_wip);
                $.ajax({
                    url: url_reset_detail_wip,
                    type: 'GET',
                    _token: token,
                    enctype: 'multipart/form-data',
                    data: {},
                    async: true,
                    dataType: 'json',
                    beforeSend: function() {},
                    success: function(data) {
                        if (data.code == 0) {
                            $('.table-finish').DataTable().ajax.reload(null, false);
                            reloadCountWIP();
                            reloadTableFinish(id_wip);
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
                            //$('.button-close-modal').trigger('click');
                            $('.table-finish').DataTable().ajax.reload(null, false);
                            reloadCountWIP();
                            resetFormsWIP();
                            reloadTableFinish(id_wip);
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
                        //clearconsole();
                    }
                });
            });
            $('.pallet-select').on('change', function() {
                $(this).attr('disabled', 'disabled');
                $('.contains-select').html('');
                $('.contains-select').removeAttr('disabled', 'disabled');
            });
            $('.contains-select').on('change', function() {
                $(this).attr('disabled', 'disabled');
                $('.label-select').html('');
                $('.label-select').removeAttr('disabled', 'disabled');
            });
            $('.label-select').on('change', function() {
                var id = $(this).val();
                getDetailUltraviolet(id);
                $(this).attr('disabled', 'disabled');
                $('.label-sack-select').html('');
                $('.label-sack-select').removeAttr('disabled', 'disabled');
            });
            $('.label-sack-select').on('change', function() {
                var contains_value = $('.contains-select').val();
                if ($(this).val().length == contains_value || $(this).val().length >= contains_value) {
                    $(this).attr('disabled', 'disabled');
                } else {
                    $(this).removeAttr('disabled', 'disabled');
                }
            });
        });
    </script>
@endsection
