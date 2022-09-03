@extends('layouts.app')

@section('title-page')
    Pallet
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
@section('bahan-baku-data-menu-item')
@endsection
@section('berat-sak-data-menu-item')
@endsection
@section('pallet-data-menu-item')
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
                                        <h3 class="nk-block-title page-title">Data Pallet</h3>
                                        <div class="nk-block-des text-soft">
                                            {{-- <p>Welcome to TruSpices</p> --}}
                                        </div>
                                    </div>
                                    <div class="nk-block-head-content">
                                        <div class="toggle-wrap nk-block-tools-toggle">
                                            <a href="#" class="btn btn-icon btn-trigger toggle-expand mr-n1"
                                                data-target="pageMenu"><em class="icon ni ni-more-v"></em></a>
                                            <div class="toggle-expand-content" data-content="pageMenu">
                                                <ul class="nk-block-tools g-3">
                                                    <li>
                                                        <div class="drodown">
                                                            <a href="#"
                                                                class="dropdown-toggle btn btn-white btn-dim btn-outline-light"
                                                                data-toggle="dropdown"><em
                                                                    class="d-none d-sm-inline icon ni ni-calender-date"></em><span><span
                                                                        class="d-none d-md-inline">{{ date('l, d F Y') }}</span></a>
                                                        </div>
                                                    </li>
                                                    <li class="nk-block-tools-opt">
                                                        <div class="drodown">
                                                            <a href="#"
                                                                class="dropdown-toggle btn btn-secondary text-white"
                                                                data-toggle="dropdown"><em
                                                                    class="icon ni ni-printer mr-2"></em>Export</a>
                                                            <div class="dropdown-menu dropdown-menu-right">
                                                                <ul class="link-list-opt no-bdr">
                                                                    <li>
                                                                        <a href="#" class="justify"><span><em
                                                                                    class="icon ni ni-file-pdf mr-2 "></em>PDF</span></a>
                                                                    </li>
                                                                    <li>
                                                                        <a href="#" class="justify">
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
                                        data-fade=”5000″ data-alerts=”alerts” data-dismiss="alert" role="alert">
                                        <strong>Error!</strong> {{ $message }}
                                        <button type="button" class="close" data-dismiss="alert"></button>
                                    </div>
                                @enderror
                                @if ($message = Session::get('success'))
                                    <div class="alert alert-dismissible fade show alert-success alert-block shadow-sm"
                                        data-fade=”5000″ data-alerts=”alerts” data-dismiss="alert" role="alert">
                                        <strong>Berhasil!</strong> {{ $message }}
                                        <button type="button" class="close" data-dismiss="alert"></button>
                                    </div>
                                @endif
                                @if ($message = Session::get('warning'))
                                    <div class="alert alert-dismissible fade show alert-warning alert-block shadow-sm"
                                        data-fade=”5000″ data-alerts=”alerts” data-dismiss="alert" role="alert">
                                        <strong>Perhatian!</strong> {{ $message }}
                                        <button type="button" class="close" data-dismiss="alert"></button>
                                    </div>
                                @endif
                                @if ($message = Session::get('info'))
                                    <div class="alert alert-dismissible fade show alert-info alert-block shadow-sm"
                                        data-fade=”5000″ data-alerts=”alerts” data-dismiss="alert" role="alert">
                                        <strong>Info!</strong> {{ $message }}
                                        <button type="button" class="close" data-dismiss="alert"></button>
                                    </div>
                                @endif
                                @if ($message = Session::get('danger'))
                                    <div class="alert alert-dismissible fade show alert-danger alert-block shadow-sm"
                                        data-fade=”5000″ data-alerts=”alerts” data-dismiss="alert" role="alert">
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
                                                            <h6 class="title">Total Pallet</h6>
                                                        </div>
                                                    </div>
                                                    <div class="data">
                                                        <div class="data-group">
                                                            <div class="amount count-total-sack-weight">1</div>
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
                                        {{-- <div class="nk-block nk-block-lg"> --}}
                                        <div class="card card-preview">
                                            <div class="card-inner">
                                                <ul class="nav nav-tabs">
                                                    <li class="nav-item">
                                                        <a class="nav-link active tab-net-toggler" data-toggle="tab"
                                                            href="#tab-finish">Produksi</a>
                                                    </li>
                                                    <li class="nav-item">
                                                        <a class="nav-link tab-gross-toggler" data-toggle="tab"
                                                            href="#tab-reject">Warehouse</a>
                                                    </li>
                                                </ul>
                                                <div class="tab-content">
                                                    <div class="tab-pane active" id="tab-finish">
                                                        <button type="button" data-toggle="modal"
                                                            data-target="#modal-add"
                                                            class="btn btn-primary float-lg-right mb-3"><em
                                                                class="icon ni ni-plus-c"></em><span>Tambah
                                                                Pallet</span>
                                                        </button>
                                                        <div class="table-responsive-xl">
                                                            <table class="display table w-100 table-net">
                                                                <thead>
                                                                    <tr>
                                                                        <th>No.</th>
                                                                        <th>Kode Pallet</th>
                                                                        <th>Total Karung</th>
                                                                        <th>Status</th>
                                                                        <th>Keterangan</th>
                                                                        <th>Aksi</th>
                                                                    </tr>
                                                                </thead>
                                                                <tbody class="table-body">
                                                                    <tr>
                                                                        <td>1</td>
                                                                        <td>P/01</td>
                                                                        <td>6 Karung</td>
                                                                        <td><button
                                                                                class="btn btn-sm btn-danger">Full</button>
                                                                        </td>
                                                                        <td>
                                                                            <strong>Elfath</strong><br>
                                                                            <em
                                                                                class="icon ni ni-calender-date mr-2"></em>{{ date('l, d M Y - H:i:s') }}
                                                                            WIB
                                                                        </td>
                                                                        <td>
                                                                            <li>
                                                                                <div class="drodown">
                                                                                    <a href="#"
                                                                                        class="dropdown-toggle btn btn-white btn-dim btn-outline-light"
                                                                                        data-toggle="dropdown"><em
                                                                                            class="icon ni ni-menu-alt-r"></em></a>
                                                                                    <div
                                                                                        class="dropdown-menu dropdown-menu-right">
                                                                                        <ul class="link-list-opt no-bdr">

                                                                                            <li>
                                                                                                <a href=""
                                                                                                    data-toggle="modal"
                                                                                                    data-target="#edit-modal"
                                                                                                    class="justify">
                                                                                                    <span><em
                                                                                                            class="icon ni ni-plus mr-2"></em>Tambah
                                                                                                        Karung</span></a>
                                                                                            </li>
                                                                                            <li>
                                                                                                <a href="#"
                                                                                                    class="justify">
                                                                                                    <span><em
                                                                                                            class="icon ni ni-trash-fill mr-2"></em>Delete</span>
                                                                                                </a>
                                                                                            </li>
                                                                                        </ul>
                                                                                    </div>
                                                                                </div>
                                                                            </li>
                                                                        </td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td>2</td>
                                                                        <td>P/02</td>
                                                                        <td>4 Karung</td>
                                                                        <td><button
                                                                                class="btn btn-sm btn-outline-info">Available</button>
                                                                        </td>
                                                                        <td>
                                                                            <strong>Elfath</strong><br>
                                                                            <em
                                                                                class="icon ni ni-calender-date mr-2"></em>{{ date('l, d M Y - H:i:s') }}
                                                                            WIB
                                                                        </td>
                                                                        <td>
                                                                            <li>
                                                                                <div class="drodown">
                                                                                    <a href="#"
                                                                                        class="dropdown-toggle btn btn-white btn-dim btn-outline-light"
                                                                                        data-toggle="dropdown"><em
                                                                                            class="icon ni ni-menu-alt-r"></em></a>
                                                                                    <div
                                                                                        class="dropdown-menu dropdown-menu-right">
                                                                                        <ul class="link-list-opt no-bdr">

                                                                                            <li>
                                                                                                <a href=""
                                                                                                    data-toggle="modal"
                                                                                                    data-target="#edit-modal"
                                                                                                    class="justify">
                                                                                                    <span><em
                                                                                                            class="icon ni ni-plus mr-2"></em>Tambah
                                                                                                        Karung</span></a>
                                                                                            </li>
                                                                                            <li>
                                                                                                <a href="#"
                                                                                                    class="justify">
                                                                                                    <span><em
                                                                                                            class="icon ni ni-trash-fill mr-2"></em>Delete</span>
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
                                                    <div class="tab-pane" id="tab-reject">
                                                        <button type="button" data-toggle="modal"
                                                            data-target="#modal-add"
                                                            class="btn btn-primary float-lg-right mb-3"><em
                                                                class="icon ni ni-plus-c"></em><span>Tambah Rak</span>
                                                        </button>
                                                        <div class="table-responsive-xl">
                                                            <table class="display table w-100 table-net">
                                                                <thead>
                                                                    <tr>
                                                                        <th>No.</th>
                                                                        <th>Rak</th>
                                                                        <th>Total Pallet</th>
                                                                        <th>Total Karung</th>
                                                                        <th>Status</th>
                                                                        <th>Keterangan</th>
                                                                        <th>Aksi</th>
                                                                    </tr>
                                                                </thead>
                                                                <tbody class="table-body">
                                                                    <tr>
                                                                        <td>1</td>
                                                                        <td><button
                                                                                class="btn btn-sm btn-outline-secondary">A</button>
                                                                        </td>
                                                                        <td>6 Pallet</td>
                                                                        <td>6 Karung</td>
                                                                        <td><button
                                                                                class="btn btn-sm btn-danger">Full</button>
                                                                        </td>
                                                                        <td>
                                                                            <strong>Elfath</strong><br>
                                                                            <em
                                                                                class="icon ni ni-calender-date mr-2"></em>{{ date('l, d M Y - H:i:s') }}
                                                                            WIB
                                                                        </td>
                                                                        <td>
                                                                            <li>
                                                                                <div class="drodown">
                                                                                    <a href="#"
                                                                                        class="dropdown-toggle btn btn-white btn-dim btn-outline-light"
                                                                                        data-toggle="dropdown"><em
                                                                                            class="icon ni ni-menu-alt-r"></em></a>
                                                                                    <div
                                                                                        class="dropdown-menu dropdown-menu-right">
                                                                                        <ul class="link-list-opt no-bdr">

                                                                                            <li>
                                                                                                <a href=""
                                                                                                    data-toggle="modal"
                                                                                                    data-target="#edit-modal"
                                                                                                    class="justify">
                                                                                                    <span><em
                                                                                                            class="icon ni ni-plus mr-2"></em>Tambah
                                                                                                        Karung</span></a>
                                                                                            </li>
                                                                                            <li>
                                                                                                <a href="#"
                                                                                                    class="justify">
                                                                                                    <span><em
                                                                                                            class="icon ni ni-trash-fill mr-2"></em>Delete</span>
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
                                        {{-- </div> --}}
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
                    <h5 class="modal-title">Tambah Pallet</h5>
                    <button class="close button-close-modal" data-dismiss="modal" aria-label="Close">
                        <em class="icon ni ni-cross"></em>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="form-control-wrap row">
                        <div class="input-group col-lg">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><em class="icon ni ni-hash"></em>
                                </span>
                            </div>
                            <input type="number" name="id" id="id" class="form-control" hidden>
                            <input type="number" name="berat_sak" id="berat_sak_update" class="form-control"
                                placeholder="P/01" disabled>
                        </div>
                        <div class="input-group col-lg">
                            <input type="number" name="id" id="id" class="form-control" hidden>
                            <input type="number" name="berat_sak" id="berat_sak_update" class="form-control"
                                placeholder="Cth: 10">
                            <div class="input-group-append">
                                <span class="input-group-text">Pallet
                                </span>
                            </div>
                        </div>
                    </div>
                    <div class="form-group text-right mt-3">
                        <button type="reset" data-dismiss="modal" class="btn btn-lg btn-outline-dark">Batal</button>
                        <button type="submit" class="button-save-sack-weight btn btn-lg btn-primary">Simpan</button>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <p class="text-left">&copy; 2019 TruSpices Indonesia. All Rights Reserved.</p>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="edit-modal">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Karung</h5>
                    <button class="close button-close-modal" data-dismiss="modal" aria-label="Close">
                        <em class="icon ni ni-cross"></em>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="alert alert-pro alert-danger mb-3" role="alert">
                        <div class="alert-text">
                            <h6>Attention</h6>
                            <small class="text-secondary"><em class="icon ni ni-bullet-fill mr-1"></em> 1 Pallet Maks. <strong>6</strong> Karung</small> <br>
                            <small class="text-secondary"><em class="icon ni ni-bullet-fill mr-1"></em> Status : <span class="badge badge-outline-info">Available</span></small>
                        </div>
                    </div>
                    <div class="form-group"> <label class="form-label">Jumlah Karung</label>
                        <div class="form-control-wrap number-spinner-wrap">
                            <button class="btn btn-icon btn-outline-light number-spinner-btn number-minus"
                                data-number="minus"><em class="icon ni ni-minus"></em>
                            </button>
                            <input type="number" class="form-control number-spinner" value="4">
                            <button class="btn btn-icon btn-outline-light number-spinner-btn number-plus"
                                data-number="plus"><em class="icon ni ni-plus"></em>
                            </button>
                        </div>
                    </div>
                    <div class="form-group text-right mt-3">
                        <button type="reset" data-dismiss="modal" class="btn btn-lg btn-outline-dark">Batal</button>
                        <button type="submit" class="button-update-sack-weight btn btn-lg btn-primary">Simpan</button>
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
        function reloadCountSackWeight(data) {
            $.ajaxSetup({
                headers: {
                    'csrftoken': '{{ csrf_token() }}'
                }
            });
            var token = '{{ Session::token() }}';
            $.ajax({
                url: '{{ route('count-berat-sak') }}',
                method: 'GET',
                _token: token,
                data: {},
                async: true,
                dataType: 'json',
                beforeSend: function() {
                    $('.count-total-sack-weight').html();
                },
                success: function(data) {
                    $('.count-total-sack-weight').html(data.count);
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
            // var table = $('.table').DataTable({
            //     autoWidth: true,
            //     processing: true,
            //     serverSide: true,
            //     ajax: "{{ route('all-berat-sak') }}",
            //     headers: {
            //         'CSRFToken': token
            //     },
            //     columns: [{
            //             data: 'DT_RowIndex',
            //             name: 'DT_RowIndex',
            //             orderable: false,
            //             searchable: false
            //         },
            //         {
            //             data: 'sack_weight',
            //             name: 'sack_weights.sack_weight',
            //             orderable: true,
            //             searchable: true
            //         },
            //         {
            //             data: 'sack_weight',
            //             name: 'sack_weights.sack_weight',
            //             orderable: true,
            //             searchable: true
            //         },
            //         {
            //             data: 'sack_weight',
            //             name: 'sack_weights.sack_weight',
            //             orderable: true,
            //             searchable: true
            //         },
            //         {
            //             data: 'keterangan',
            //             name: 'created_by',
            //             orderable: true,
            //             searchable: false
            //         },
            //         {
            //             data: 'action',
            //             name: 'action',
            //             orderable: false,
            //             searchable: false
            //         }
            //     ]
            // });
            $(document).on('click', '.edit-data', function(e) {
                e.preventDefault();
                var id = $(this).data('id');
                var berat_sak = $(this).data('berat-sak');
                $('#berat_sak_update').val(berat_sak);
                $('#id').val(id);
            });
            $(document).on('click', '.button-update-sack-weight', function(e) {
                e.preventDefault();
                var id = $('#id').val();
                var url = '{{ route('update-berat-sak', ':id') }}';
                url = url.replace(':id', id);
                var berat_sak = $('#berat_sak_update').val();
                $.ajax({
                    url: url,
                    method: 'GET',
                    _token: token,
                    enctype: 'multipart/form-data',
                    data: {
                        id: id,
                        berat_sak: berat_sak
                    },
                    async: true,
                    dataType: 'json',
                    beforeSend: function() {},
                    success: function(data) {
                        if (data.code == 0) {
                            $('.table').DataTable().ajax.reload(null, false);
                            reloadCountSackWeight();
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
                            $('.table').DataTable().ajax.reload(null, false);
                            reloadCountSackWeight();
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
                            $('#berat_sak_update').val('');
                            $('.button-close-modal').trigger('click');
                            $('.table').DataTable().ajax.reload(null, false);
                            reloadCountSackWeight();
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
            $(document).on('click', '.delete-data', function(e) {
                e.preventDefault();
                var id = $(this).data('id');
                var url = '{{ route('hapus-berat-sak', ':id') }}';
                url = url.replace(':id', id);
                Swal.fire({
                    title: 'Apakah Anda ingin menghapus Pallet ini?',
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
                                    $('.table').DataTable().ajax.reload(null, false);
                                    reloadCountSackWeight();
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
                                    $('.table').DataTable().ajax.reload(null, false);
                                    reloadCountSackWeight();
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
                                    $('.table').DataTable().ajax.reload(null, false);
                                    reloadCountSackWeight();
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
                        reloadCountSackWeight();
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
            $(document).on('click', '.button-save-sack-weight', function(e) {
                e.preventDefault();
                var berat_sak = $('#berat_sak').val();
                $.ajax({
                    url: '{{ route('tambah-berat-sak') }}',
                    method: 'GET',
                    _token: token,
                    enctype: 'multipart/form-data',
                    data: {
                        berat_sak: berat_sak
                    },
                    async: true,
                    dataType: 'json',
                    beforeSend: function() {},
                    success: function(data) {
                        if (data.code == 0) {
                            $('.table').DataTable().ajax.reload(null, false);
                            reloadCountSackWeight();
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
                            $('.table').DataTable().ajax.reload(null, false);
                            reloadCountSackWeight();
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
                            $('#berat_sak').val('');
                            $('.button-close-modal').trigger('click');
                            $('.table').DataTable().ajax.reload(null, false);
                            reloadCountSackWeight();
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
        });
    </script>
@endsection
