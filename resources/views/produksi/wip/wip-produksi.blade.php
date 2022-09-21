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
                                                        <button type="button" data-toggle="modal" data-target="#modal-add" class="btn btn-secondary"><em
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
                                                            <div class="amount total-finish">{{ $countTotalWIP }}</div>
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
                                                        <tbody>
                                                            {{-- <tr>
                                                            <td><span class="badge badge-dim bg-transparent p-1"><em class="icon ni ni-layer mr-1"></em>P/01</span>
                                                            </td>
                                                            <td><span class="badge badge-outline-success">Available</span>
                                                            </td>
                                                            <td>
                                                                <span class="badge badge-dim bg-transparent p-1"><em class="icon ni ni-caution mr-1"></em>Belum Ada
                                                                    Data</span>
                                                            </td>
                                                            <td>
                                                                <span class="badge badge-dim bg-transparent p-1"><em class="icon ni ni-caution mr-1"></em>Belum Ada
                                                                    Data</span>

                                                            </td>
                                                            <td>
                                                                Elfath <br>
                                                                <em class="d-none d-sm-inline icon ni ni-calender-date"></em><span class="d-none d-md-inline">{{ date('l, d F Y - g:i A') }}</span>
                                                            </td>
                                                            <td>
                                                                <li>
                                                                    <div class="drodown">
                                                                        <a href="#" class="dropdown-toggle btn btn-white btn-dim btn-outline-light" data-toggle="dropdown"><em
                                                                                class="icon ni ni-menu-alt-r"></em></a>
                                                                        <div class="dropdown-menu dropdown-menu-right">
                                                                            <ul class="link-list-opt no-bdr">

                                                                                <li>
                                                                                    <a href="" data-toggle="modal" data-target="#edit-modal" class="justify">
                                                                                        <span><em class="icon ni ni-pen-alt-fill mr-2"></em>Edit</span></a>
                                                                                </li>
                                                                                <li>
                                                                                    <a href="#" class="justify">
                                                                                        <span><em class="icon ni ni-trash-fill mr-2"></em>Delete</span>
                                                                                    </a>
                                                                                </li>
                                                                            </ul>
                                                                        </div>
                                                                    </div>
                                                                </li>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td><span class="badge badge-dim bg-transparent p-1"><em class="icon ni ni-layer mr-1"></em>P/02</span></td>
                                                            <td><span class="badge badge-outline-success">Available</span>
                                                            </td>
                                                            <td>
                                                                4 Karung
                                                            </td>

                                                            <td>
                                                                <button type="button" data-toggle="modal" data-target="#modal-detail-pallet" class="btn btn-primary"><em
                                                                        class="icon ni ni-dot-box-fill mr-1"></em>Lihat
                                                                    Detail</button>

                                                            </td>
                                                            <td>
                                                                Elfath <br>
                                                                <em class="d-none d-sm-inline icon ni ni-calender-date"></em><span class="d-none d-md-inline">{{ date('l, d F Y - g:i A') }}</span>
                                                            </td>
                                                            <td>
                                                                <li>
                                                                    <div class="drodown">
                                                                        <a href="#" class="dropdown-toggle btn btn-white btn-dim btn-outline-light" data-toggle="dropdown"><em
                                                                                class="icon ni ni-menu-alt-r"></em></a>
                                                                        <div class="dropdown-menu dropdown-menu-right">
                                                                            <ul class="link-list-opt no-bdr">

                                                                                <li>
                                                                                    <a href="" data-toggle="modal" data-target="#edit-modal" class="justify">
                                                                                        <span><em class="icon ni ni-pen-alt-fill mr-2"></em>Edit</span></a>
                                                                                </li>
                                                                                <li>
                                                                                    <a href="#" class="justify">
                                                                                        <span><em class="icon ni ni-trash-fill mr-2"></em>Delete</span>
                                                                                    </a>
                                                                                </li>
                                                                            </ul>
                                                                        </div>
                                                                    </div>
                                                                </li>
                                                            </td>
                                                        </tr> --}}
                                                            {{-- <tr>
                                                                <td></td>
                                                                <td>
                                                                </td>
                                                                <td>
                                                                    6 Karung
                                                                </td>

                                                                <td>


                                                                </td>
                                                                <td>
                                                                    Elfath <br>
                                                                    <em class="d-none d-sm-inline icon ni ni-calender-date"></em><span class="d-none d-md-inline">{{ date('l, d F Y - g:i A') }}</span>
                                                                </td>
                                                                <td>
                                                                    <li>
                                                                        <div class="drodown">
                                                                            <a href="#" class="dropdown-toggle btn btn-white btn-dim btn-outline-light" data-toggle="dropdown"><em
                                                                                    class="icon ni ni-menu-alt-r"></em></a>
                                                                            <div class="dropdown-menu dropdown-menu-right">
                                                                                <ul class="link-list-opt no-bdr">

                                                                                    <li>
                                                                                        <a href="" data-toggle="modal" data-target="#edit-modal" class="justify">
                                                                                            <span><em class="icon ni ni-pen-alt-fill mr-2"></em>Edit</span></a>
                                                                                    </li>
                                                                                    <li>
                                                                                        <a href="#" class="justify">
                                                                                            <span><em class="icon ni ni-trash-fill mr-2"></em>Delete</span>
                                                                                        </a>
                                                                                    </li>
                                                                                </ul>
                                                                            </div>
                                                                        </div>
                                                                    </li>
                                                                </td>
                                                            </tr> --}}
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

    <div class="modal fade" id="modal-detail-pallet">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Detail Pallet - <b class="title-pallet-number">P/03</b></h5>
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
                                            <th>Status</th>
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
            $('.label-select').attr('disabled', 'disabled');
            $('.label-sack-select').attr('disabled', 'disabled');
            $('.pallet-select').removeAttr('disabled', 'disabled');
            $('.contains-select').attr('disabled', 'disabled');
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
                    console.log(data.pallet);
                    table_detail_finish = $('.table-detail-finish').DataTable({
                        data: data.table,
                        columns: [{
                                data: 'number',
                                name: 'number',
                                orderable: true,
                                searchable: true
                            },
                            {
                                data: 'label',
                                name: 'label',
                                orderable: true,
                                searchable: true
                            },
                            {
                                data: 'status',
                                name: 'status',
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
            return data;
        }
        $(document).ready(function() {
            $.ajaxSetup({
                headers: {
                    'csrftoken': '{{ csrf_token() }}'
                }
            });
            var token = '{{ Session::token() }}';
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
            $(document).on('click', '.button-edit-wip', function() {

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
