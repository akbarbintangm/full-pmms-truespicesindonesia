@extends('layouts.app')

@section('title-page')
    Storage
@endsection

@section('body')
    ui-rounder npc-default has-sidebar
@endsection

@section('master-data-menu-item')
    active current-page
@endsection
@section('master-data-menu-content')
    menu-active
@endsection
@section('master-data-menu')
    active
@endsection
@section('pallet-data-menu-item')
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
                                        <h3 class="nk-block-title page-title">Data Storage</h3>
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
                                                        <div class="drodown">
                                                            <a class="dropdown-toggle btn btn-secondary text-white"
                                                                data-toggle="dropdown" href="#"><em
                                                                    class="icon ni ni-printer mr-2"></em>Export</a>
                                                            <div class="dropdown-menu dropdown-menu-right">
                                                                <ul class="link-list-opt no-bdr">
                                                                    <li>
                                                                        <a class="justify" href="#"><span><em
                                                                                    class="icon ni ni-file-pdf mr-2"></em>PDF</span></a>
                                                                    </li>
                                                                    <li>
                                                                        <a class="justify" href="#">
                                                                            <span><em
                                                                                    class="icon ni ni-view-panel-sq mr-2"></em>Excel</span>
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
                                    <div class="col-xxl-6 col-sm-6">
                                        <div class="card">
                                            <div class="nk-ecwg nk-ecwg6">
                                                <div class="card-inner">
                                                    <div class="card-title-group">
                                                        <div class="card-title">
                                                            <h6 class="title">Total Pallet</h6>
                                                        </div>
                                                    </div>
                                                    <div class="data">
                                                        <div class="data-group">
                                                            <div class="amount count-total-pallet">0</div>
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
                                    <div class="col-xxl-6 col-sm-6">
                                        <div class="card">
                                            <div class="nk-ecwg nk-ecwg6">
                                                <div class="card-inner">
                                                    <div class="card-title-group">
                                                        <div class="card-title">
                                                            <h6 class="title">Total Rack</h6>
                                                        </div>
                                                    </div>
                                                    <div class="data">
                                                        <div class="data-group">
                                                            <div class="amount count-total-rack">0</div>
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
                                            <div class="card-inner">
                                                <ul class="nav nav-tabs">
                                                    <li class="nav-item">
                                                        <a class="nav-link active tab-pallet-toggler" data-toggle="tab"
                                                            href="#tab-pallet">Pallet</a>
                                                    </li>
                                                    <li class="nav-item">
                                                        <a class="nav-link tab-warehouse-toggler" data-toggle="tab"
                                                            href="#tab-rak">Rack</a>
                                                    </li>
                                                </ul>
                                                <div class="tab-content">
                                                    <div class="tab-pane active" id="tab-pallet">
                                                        <div class="row">
                                                            <div class="col-lg text-right">
                                                                <button
                                                                    class="add-data-pallet btn btn-primary float-lg-right mb-3"
                                                                    data-target="#modal-add-pallet" data-toggle="modal"
                                                                    type="button"><em
                                                                        class="icon ni ni-plus-c"></em><span>Tambah
                                                                        Pallet</span>
                                                                </button>
                                                            </div>
                                                        </div>
                                                        <div class="table-responsive-xl">
                                                            <table class="display w-100 table-pallet table">
                                                                <thead>
                                                                    <tr>
                                                                        <th>No.</th>
                                                                        <th>Kode Pallet</th>
                                                                        <th>Keterangan</th>
                                                                        <th>Aksi</th>
                                                                    </tr>
                                                                </thead>
                                                                <tbody class="table-body"></tbody>
                                                            </table>
                                                        </div>
                                                    </div>
                                                    <div class="tab-pane" id="tab-rak">
                                                        <div class="row">
                                                            <div class="col-lg text-right">
                                                                <button
                                                                    class="add-data-rack btn btn-primary float-lg-right mb-3"
                                                                    data-target="#modal-add-rack" data-toggle="modal"
                                                                    type="button"><em
                                                                        class="icon ni ni-plus-c"></em><span>Tambah
                                                                        Rack</span>
                                                                </button>
                                                            </div>
                                                        </div>
                                                        <div class="table-responsive-xl">
                                                            <table class="display w-100 table-warehouse table">
                                                                <thead>
                                                                    <tr>
                                                                        <th>No.</th>
                                                                        <th>Kode Rak</th>
                                                                        <th>Keterangan</th>
                                                                        <th>Aksi</th>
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
            @include('layouts.footer')
        </div>
    </div>

    <div class="modal fade" id="modal-add-pallet">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Pallet</h5>
                    <button aria-label="Close" class="close button-close-modal" data-dismiss="modal">
                        <em class="icon ni ni-cross"></em>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="form-control-wrap row">
                        <div class="col-lg">
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text"><em class="icon ni ni-hash"></em>
                                    </span>
                                </div>
                                <input autocomplete="off" class="form-control" id="pallet_code" name="pallet_code"
                                    placeholder="P/01" type="text">
                            </div>
                        </div>
                    </div>
                    <div class="form-group mt-3 text-right">
                        <button class="btn btn-lg btn-outline-dark" data-dismiss="modal" type="reset">Batal</button>
                        <button class="button-add-pallet btn btn-lg btn-primary" type="submit">Simpan</button>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <p class="text-left">&copy; 2019 TruSpices Indonesia. All Rights Reserved.</p>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade" id="modal-add-rack">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Rack</h5>
                    <button aria-label="Close" class="close button-close-modal" data-dismiss="modal">
                        <em class="icon ni ni-cross"></em>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="form-control-wrap row">
                        <div class="col-lg">
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text"><em class="icon ni ni-hash"></em>
                                    </span>
                                </div>
                                <input autocomplete="off" class="form-control" id="pallet_code_rack"
                                    name="pallet_code_rack" placeholder="I-A1" type="text">
                            </div>
                        </div>
                    </div>
                    <div class="form-group mt-3 text-right">
                        <button class="btn btn-lg btn-outline-dark" data-dismiss="modal" type="reset">Batal</button>
                        <button class="button-add-rack btn btn-lg btn-primary" type="submit">Simpan</button>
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
    <script>
        function lastIDPallet(data) {
            $.ajaxSetup({
                headers: {
                    'csrftoken': '{{ csrf_token() }}'
                }
            });
            var token = '{{ Session::token() }}';
            $.ajax({
                url: '{{ route('last-id-pallet') }}',
                method: 'GET',
                _token: token,
                data: {},
                async: true,
                dataType: 'json',
                beforeSend: function() {
                    $('#pallet_code').val(0);
                },
                success: function(data) {
                    $('#pallet_code').val(data.id);
                },
                error: function(data, xhr, status, error) {
                    errorMessageToast();
                    //error.play();
                    //clearconsole();
                }
            });
            return data;
        }

        function reloadCountPallet(data) {
            $.ajaxSetup({
                headers: {
                    'csrftoken': '{{ csrf_token() }}'
                }
            });
            var token = '{{ Session::token() }}';
            $.ajax({
                url: '{{ route('count-pallet') }}',
                method: 'GET',
                _token: token,
                data: {},
                async: true,
                dataType: 'json',
                beforeSend: function() {
                    $('.count-total-pallet').html();
                },
                success: function(data) {
                    $('.count-total-pallet').html(data.count);
                },
                error: function(data, xhr, status, error) {
                    errorMessageToast();
                    //error.play();
                    //clearconsole();
                }
            });
            return data;
        }

        function reloadCountRack(data) {
            $.ajaxSetup({
                headers: {
                    'csrftoken': '{{ csrf_token() }}'
                }
            });
            var token = '{{ Session::token() }}';
            $.ajax({
                url: '{{ route('count-pallet-warehouse') }}',
                method: 'GET',
                _token: token,
                data: {},
                async: true,
                dataType: 'json',
                beforeSend: function() {
                    $('.count-total-rack').html();
                },
                success: function(data) {
                    $('.count-total-rack').html(data.count);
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
            lastIDPallet();
            reloadCountPallet();
            reloadCountRack();
            var table_pallet = $('.table-pallet').DataTable({
                autoWidth: true,
                processing: true,
                serverSide: true,
                ajax: '{{ route('all-pallet') }}',
                headers: {
                    'CSRFToken': token
                },
                columns: [{
                        data: 'DT_RowIndex',
                        name: 'DT_RowIndex',
                        orderable: false,
                        searchable: false,
                    },
                    {
                        data: 'pallet_productions.pallet_code',
                        name: 'pallet_productions.pallet_code',
                        orderable: true,
                        searchable: true,
                    },
                    {
                        data: 'keterangan',
                        name: 'keterangan',
                        orderable: true,
                        searchable: true,
                    },
                    {
                        data: 'action',
                        name: 'action',
                        orderable: false,
                        searchable: false,
                    }
                ]
            });
            var table_warehouse = $('.table-warehouse').DataTable({
                autoWidth: true,
                processing: true,
                serverSide: true,
                ajax: '{{ route('all-pallet-warehouse') }}',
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
                        data: 'pallet_warehouses.pallet_code',
                        name: 'pallet_warehouses.pallet_code',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'keterangan',
                        name: 'keterangan',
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
            $(document).on('click', '.add-data-pallet', function(e) {
                e.preventDefault();
                lastIDPallet();
            });
            $(document).on('click', '.add-data-rack', function(e) {
                e.preventDefault();
                $('#pallet_code_rack').val('');
            });
            $(document).on('click', '.delete-data-pallet', function(e) {
                e.preventDefault();
                var id = $(this).data('id');
                var url = '{{ route('hapus-pallet', ':id') }}';
                url = url.replace(':id', id);
                Swal.fire({
                    title: 'Apakah Anda ingin menghapus pallet ini?',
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
                                id: id
                            },
                            async: true,
                            dataType: 'json',
                            beforeSend: function() {},
                            success: function(data) {
                                if (data.code == 0) {
                                    $('.table-pallet').DataTable().ajax.reload(null,
                                        false);
                                    $('.table-warehouse').DataTable().ajax.reload(null,
                                        false);
                                    reloadCountPallet();
                                    reloadCountRack();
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
                                    $('.table-pallet').DataTable().ajax.reload(null,
                                        false);
                                    $('.table-warehouse').DataTable().ajax.reload(null,
                                        false);
                                    reloadCountPallet();
                                    reloadCountRack();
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
                                    $('.table-pallet').DataTable().ajax.reload(null,
                                        false);
                                    $('.table-warehouse').DataTable().ajax.reload(null,
                                        false);
                                    reloadCountPallet();
                                    reloadCountRack();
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
                    } else if (result.isDenied) {
                        reloadCountSupplier();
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
            $(document).on('click', '.button-add-pallet', function(e) {
                e.preventDefault();
                var pallet_code = $('#pallet_code').val();
                $.ajax({
                    url: '{{ route('tambah-pallet') }}',
                    method: 'GET',
                    _token: token,
                    enctype: 'multipart/form-data',
                    data: {
                        pallet_code: pallet_code,
                    },
                    async: true,
                    dataType: 'json',
                    beforeSend: function() {},
                    success: function(data) {
                        if (data.code == 0) {
                            $('.table-pallet').DataTable().ajax.reload(null, false);
                            $('.table-warehouse').DataTable().ajax.reload(null, false);
                            reloadCountPallet();
                            reloadCountRack();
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
                            $('.table-pallet').DataTable().ajax.reload(null, false);
                            $('.table-warehouse').DataTable().ajax.reload(null, false);
                            reloadCountPallet();
                            reloadCountRack();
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
                            $('#pallet_content').val('');
                            $('.button-close-modal').trigger('click');
                            $('.table-pallet').DataTable().ajax.reload(null, false);
                            $('.table-warehouse').DataTable().ajax.reload(null, false);
                            reloadCountPallet();
                            reloadCountRack();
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
            });
            $(document).on('click', '.print-data-pallet', function(e) {
                e.preventDefault();
                var id = $(this).data('id');
                var url = '{{ route('print-pallet', ':id') }}';
                url = url.replace(':id', id);
                centeredPopup(url, 'myWindow', '1024', '600', 'yes');
                $('.table-pallet').DataTable().ajax.reload(null, false);
                $('.table-warehouse').DataTable().ajax.reload(null, false);
                reloadCountPallet();
                reloadCountRack();
                Swal.fire({
                    position: 'top-end',
                    icon: 'success',
                    title: 'Print Label Pallet Berhasil, periksa Jendela Print.',
                    showConfirmButton: false,
                    timer: 5000,
                    toast: true
                });
                //error.play();
                //clearconsole();
            });
            $(document).on('click', '.delete-data-rack', function(e) {
                e.preventDefault();
                var id = $(this).data('id');
                var url = '{{ route('hapus-pallet-warehouse', ':id') }}';
                url = url.replace(':id', id);
                Swal.fire({
                    title: 'Apakah Anda ingin menghapus pallet ini?',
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
                                id: id
                            },
                            async: true,
                            dataType: 'json',
                            beforeSend: function() {},
                            success: function(data) {
                                if (data.code == 0) {
                                    $('.table-pallet').DataTable().ajax.reload(null,
                                        false);
                                    $('.table-warehouse').DataTable().ajax.reload(null,
                                        false);
                                    reloadCountPallet();
                                    reloadCountRack();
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
                                    $('.table-pallet').DataTable().ajax.reload(null,
                                        false);
                                    $('.table-warehouse').DataTable().ajax.reload(null,
                                        false);
                                    reloadCountPallet();
                                    reloadCountRack();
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
                                    $('.table-pallet').DataTable().ajax.reload(null,
                                        false);
                                    $('.table-warehouse').DataTable().ajax.reload(null,
                                        false);
                                    reloadCountPallet();
                                    reloadCountRack();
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
                    } else if (result.isDenied) {
                        reloadCountSupplier();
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
            $(document).on('click', '.button-add-rack', function(e) {
                e.preventDefault();
                var pallet_code = $('#pallet_code_rack').val();
                $.ajax({
                    url: '{{ route('tambah-pallet-warehouse') }}',
                    method: 'GET',
                    _token: token,
                    enctype: 'multipart/form-data',
                    data: {
                        pallet_code: pallet_code,
                    },
                    async: true,
                    dataType: 'json',
                    beforeSend: function() {},
                    success: function(data) {
                        if (data.code == 0) {
                            $('.table-pallet').DataTable().ajax.reload(null, false);
                            $('.table-warehouse').DataTable().ajax.reload(null, false);
                            reloadCountPallet();
                            reloadCountRack();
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
                            $('.table-pallet').DataTable().ajax.reload(null, false);
                            $('.table-warehouse').DataTable().ajax.reload(null, false);
                            reloadCountPallet();
                            reloadCountRack();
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
                            $('#pallet_content').val('');
                            $('.button-close-modal').trigger('click');
                            $('.table-pallet').DataTable().ajax.reload(null, false);
                            $('.table-warehouse').DataTable().ajax.reload(null, false);
                            reloadCountPallet();
                            reloadCountRack();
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
            });
            $(document).on('click', '.print-data-rack', function(e) {
                e.preventDefault();
                var id = $(this).data('id');
                var url = '{{ route('print-pallet-warehouse', ':id') }}';
                url = url.replace(':id', id);
                centeredPopup(url, 'myWindow', '1024', '600', 'yes');
                $('.table-pallet').DataTable().ajax.reload(null, false);
                $('.table-warehouse').DataTable().ajax.reload(null, false);
                reloadCountPallet();
                reloadCountRack();
                Swal.fire({
                    position: 'top-end',
                    icon: 'success',
                    title: 'Print Label Pallet Berhasil, periksa Jendela Print.',
                    showConfirmButton: false,
                    timer: 5000,
                    toast: true
                });
                //error.play();
                //clearconsole();
            });
        });
    </script>
@endsection
