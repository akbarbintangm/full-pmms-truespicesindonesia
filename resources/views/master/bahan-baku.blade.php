@extends('layouts.app')

@section('title-page')
    Bahan Baku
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
                                        <h3 class="nk-block-title page-title">Data Bahan Baku</h3>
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
                                                        <button type="button" data-toggle="modal" data-target="#modal-add" class="btn btn-primary add-data"><em class="icon ni ni-plus-c"></em><span>Tambah
                                                                Bahan Baku</span></button>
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
                                        <div class="card ">
                                            <div class="nk-ecwg nk-ecwg6">
                                                <div class="card-inner">
                                                    <div class="card-title-group">
                                                        <div class="card-title">
                                                            <h6 class="title">Total Bahan Baku</h6>
                                                        </div>
                                                    </div>
                                                    <div class="data">
                                                        <div class="data-group">
                                                            <div class="amount count-total-raw-material">
                                                                {{ $countTotalRawMaterial }}</div>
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
                                                <table class="table w-100">
                                                    <thead>
                                                        <tr>
                                                            <th>No. Urut</th>
                                                            <th>Kode Bahan Baku</th>
                                                            <th>Nama Bahan Baku</th>
                                                            <th>By Product</th>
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
            @include('layouts.footer')
        </div>
    </div>

    <div class="modal fade" id="modal-add">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Bahan Baku</h5>
                    <button class="button-close-modal close" data-dismiss="modal" aria-label="Close">
                        <em class="icon ni ni-cross"></em>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="form-group row">
                        <div class="col-xl-6">
                            <label class="form-label" for="default-06">No. Bahan Baku</label>
                            <div class="form-control-wrap ">
                                <input autocomplete="off" type="number" name="no_kode_bahan_baku" class="form-control last-id" required id="inPO" readonly>
                            </div>
                        </div>
                        <div class="col-xl-6">
                            <label class="form-label" for="default-06">Kode Bahan Baku</label>
                            <div class="form-control-wrap ">
                                <input autocomplete="off" name="kode_bahan_baku" id="kode_bahan_baku" style="text-transform: uppercase" type="text" class="form-control" required
                                    placeholder="Cth: CL">
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="default-06">Nama Bahan Baku</label>
                        <div class="form-control-wrap ">
                            <input autocomplete="off" name="nama_bahan_baku" id="nama_bahan_baku" style="text-transform: capitalize" type="text" class="form-control" required
                                placeholder="Cth: Cloves">
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="default-06" class="form-label">By Product</label>
                        <input autocomplete="off" id="produk_bahan_baku" name="produk_bahan_baku" style="text-transform: capitalize" data-role="tagsinput" type="text"
                            class="form-control form-tags" required placeholder="Cth: Produk Cloves 1, dst">
                    </div>
                    <div class="form-group text-right mt-3">
                        <button type="reset" data-dismiss="modal" class="btn btn-lg btn-outline-dark">Batal</button>
                        <button type="submit" class="button-save-raw-material btn btn-lg btn-primary">Simpan</button>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <p class="text-left">&copy; 2019 TruSpices Indonesia. All Rights Reserved.</p>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modal-edit">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Bahan Baku</h5>
                    <button class="button-close-modal close" data-dismiss="modal" aria-label="Close">
                        <em class="icon ni ni-cross"></em>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="form-group row">
                        <div class="col-xl-6">
                            <label class="form-label" for="default-06">No. Bahan Baku</label>
                            <div class="form-control-wrap ">
                                <input autocomplete="off" type="number" name="id" id="id" class="form-control" hidden>
                                <input autocomplete="off" type="number" name="no_kode_bahan_baku" class="form-control" required id="no_bahan_baku_update" readonly>
                            </div>
                        </div>
                        <div class="col-xl-6">
                            <label class="form-label" for="default-06">Kode Bahan Baku</label>
                            <div class="form-control-wrap ">
                                <input autocomplete="off" id="kode_bahan_baku_update" name="kode_bahan_baku" style="text-transform: uppercase" type="text" class="form-control" required
                                    placeholder="Cth: CL">
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="default-06">Nama Bahan Baku</label>
                        <div class="form-control-wrap ">
                            <input autocomplete="off" id="nama_bahan_baku_update" name="nama_bahan_baku" style="text-transform: capitalize" type="text" class="form-control" required
                                placeholder="Cth: Cloves">
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="default-06" class="form-label">By Product (Data Lama)</label>
                        <input autocomplete="off" id="old_produk_bahan_baku_update" style="text-transform: capitalize" {{-- data-role="tagsinput" --}} type="text" class="form-control {{-- form-tags --}}"
                            placeholder="Cth: Produk Cloves 1, dst" readonly>
                    </div>
                    <div class="form-group">
                        <label for="default-06" class="form-label">By Product (Data Baru)</label>
                        <input autocomplete="off" id="produk_bahan_baku_update" name="produk_bahan_baku" style="text-transform: capitalize" data-role="tagsinput" type="text"
                            class="form-control form-tags" required placeholder="Cth: Produk Cloves 1, dst">
                    </div>
                    <div class="form-group text-right mt-3">
                        <button type="reset" data-dismiss="modal" class="btn btn-lg btn-outline-dark">Batal</button>
                        <button type="submit" class="button-update-raw-material btn btn-lg btn-primary">Simpan</button>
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
        function lastID(data) {
            $.ajaxSetup({
                headers: {
                    'csrftoken': '{{ csrf_token() }}'
                }
            });
            var token = '{{ Session::token() }}';
            $.ajax({
                url: '{{ route('last-id-bahan-baku') }}',
                method: 'GET',
                _token: token,
                data: {},
                async: true,
                dataType: 'json',
                beforeSend: function() {
                    $('.last-id').val(0);
                },
                success: function(data) {
                    $('.last-id').val(data.id);
                    //clearconsole();
                },
                error: function(data, xhr, status, error) {
                    errorMessageToast();
                    //error.play();
                    //clearconsole();
                }
            });
            return data;
        }

        function reloadCountRawMaterial(data) {
            $.ajaxSetup({
                headers: {
                    'csrftoken': '{{ csrf_token() }}'
                }
            });
            var token = '{{ Session::token() }}';
            $.ajax({
                url: '{{ route('count-bahan-baku') }}',
                method: 'GET',
                _token: token,
                data: {},
                async: true,
                dataType: 'json',
                beforeSend: function() {
                    $('.count-total-raw-material').html();
                },
                success: function(data) {
                    $('.count-total-raw-material').html(data.count);
                    //clearconsole();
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
            var form_tags = $('.form-tags').tagsinput({
                trimValue: true
            });
            var table = $('.table').DataTable({
                autoWidth: true,
                processing: true,
                serverSide: true,
                ajax: "{{ route('all-bahan-baku') }}",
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
                        data: 'kode_bahan_baku',
                        name: 'raw_materials.kode_bahan_baku',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'nama_bahan_baku',
                        name: 'raw_materials.nama_bahan_baku',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'produk_bahan_baku',
                        name: 'raw_materials.produk_bahan_baku',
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
                        data: 'action',
                        name: 'action',
                        orderable: false,
                        searchable: false
                    }
                ]
            });
            $(document).on('click', '.add-data', function(e) {
                lastID();
            });
            $(document).on('click', '.edit-data', function(e) {
                e.preventDefault();
                var id = $(this).data('id');
                var no_bahan_baku = $(this).data('no-bahan-baku');
                var nama_bahan_baku = $(this).data('nama-bahan-baku');
                var kode_bahan_baku = $(this).data('kode-bahan-baku');
                var produk_bahan_baku = $(this).data('produk-bahan-baku');
                $('#no_bahan_baku_update').val(no_bahan_baku);
                $('#nama_bahan_baku_update').val(nama_bahan_baku);
                $('#kode_bahan_baku_update').val(kode_bahan_baku);
                $('#old_produk_bahan_baku_update').val(produk_bahan_baku);
                $('.form-tags').tagsinput('refresh');
                $('.form-tags').tagsinput('removeAll');
                //$('.form-tags').tagsinput('add', produk_bahan_baku);
                $('#id').val(id);
            });
            $(document).on('click', '.button-update-raw-material', function(e) {
                e.preventDefault();
                var id = $('#id').val();
                var no_bahan_baku = $('#no_bahan_baku_update').val();
                var nama_bahan_baku = $('#nama_bahan_baku_update').val();
                var kode_bahan_baku = $('#kode_bahan_baku_update').val();
                var produk_bahan_baku = $('#produk_bahan_baku_update').val();
                var url = '{{ route('update-bahan-baku', ':id') }}';
                url = url.replace(':id', id);
                $.ajax({
                    url: url,
                    method: 'GET',
                    _token: token,
                    enctype: 'multipart/form-data',
                    data: {
                        id: id,
                        nama_bahan_baku: nama_bahan_baku,
                        kode_bahan_baku: kode_bahan_baku,
                        produk_bahan_baku: produk_bahan_baku
                    },
                    async: true,
                    dataType: 'json',
                    beforeSend: function() {},
                    success: function(data) {
                        if (data.code == 0) {
                            $('.table').DataTable().ajax.reload(null, false);
                            reloadCountRawMaterial();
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
                            reloadCountRawMaterial();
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
                            $('#no_bahan_baku_update').val();
                            $('#nama_bahan_baku_update').val();
                            $('#kode_bahan_baku_update').val();
                            $('#produk_bahan_baku_update').val();
                            $('.form-tags').tagsinput('refresh');
                            $('.form-tags').tagsinput('removeAll');
                            $('.button-close-modal').trigger('click');
                            $('.table').DataTable().ajax.reload(null, false);
                            reloadCountRawMaterial();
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
                var url = '{{ route('hapus-bahan-baku', ':id') }}';
                url = url.replace(':id', id);
                Swal.fire({
                    title: 'Apakah Anda ingin menghapus bahan baku ini?',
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
                                    reloadCountRawMaterial();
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
                                    reloadCountRawMaterial();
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
                                    reloadCountRawMaterial();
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
                        reloadCountRawMaterial();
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
            $(document).on('click', '.button-save-raw-material', function(e) {
                e.preventDefault();
                var kode_bahan_baku = $('#kode_bahan_baku').val();
                var nama_bahan_baku = $('#nama_bahan_baku').val();
                var produk_bahan_baku = $('#produk_bahan_baku').val();
                $.ajax({
                    url: '{{ route('tambah-bahan-baku') }}',
                    method: 'GET',
                    _token: token,
                    enctype: 'multipart/form-data',
                    data: {
                        kode_bahan_baku: kode_bahan_baku,
                        nama_bahan_baku: nama_bahan_baku,
                        produk_bahan_baku: produk_bahan_baku
                    },
                    async: true,
                    dataType: 'json',
                    beforeSend: function() {},
                    success: function(data) {
                        if (data.code == 0) {
                            $('.table').DataTable().ajax.reload(null, false);
                            reloadCountRawMaterial();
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
                            reloadCountRawMaterial();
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
                            $('#kode_bahan_baku').val('');
                            $('#nama_bahan_baku').val('');
                            $('#produk_bahan_baku').val('');
                            $('.form-tags').tagsinput('refresh');
                            $('.form-tags').tagsinput('removeAll');
                            $('.button-close-modal').trigger('click');
                            $('.table').DataTable().ajax.reload(null, false);
                            reloadCountRawMaterial();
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
