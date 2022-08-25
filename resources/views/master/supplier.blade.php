@extends('layouts.app')

@section('title-page')
    Supplier
@endsection

@section('body')
    ui-rounder npc-default has-sidebar
@endsection

@section('dashboard-menu-item')
@endsection
@section('dashboard-menu-content')
@endsection
@section('dashboard-menu')
@endsection
@section('dashboard-primary-menu-item')
@endsection

@section('label-menu-item')
@endsection
@section('label-menu-content')
@endsection
@section('label-menu')
@endsection
@section('label-baku-menu-item')
@endsection

@section('bahan-baku-menu-item')
@endsection
@section('bahan-baku-menu-content')
@endsection
@section('bahan-baku-menu')
@endsection
@section('bahan-baku-data-menu-item')
@endsection

@section('produksi-menu-item')
@endsection
@section('produksi-menu-content')
@endsection
@section('produksi-menu')
@endsection
@section('produksi-transfer-menu-item')
@endsection
@section('produksi-trasfer-data-menu-item')
@endsection
@section('cracking-data-menu-item')
@endsection
@section('produksi-harian-menu-item')
@endsection
@section('produksi-harian-data-menu-item')
@endsection
@section('produksi-harian-report-menu-item')
@endsection
@section('produksi-wip-menu-item')
@endsection

@section('users-menu-item')
    active current-page
@endsection
@section('user-menu-content')
    menu-active
@endsection
@section('user-menu')
    active
@endsection
@section('user-karyawan-menu-item')
@endsection
@section('user-supplier-menu-item')
    active current-page
@endsection

@section('menu-akses-menu-item')
@endsection
@section('menu-akses-content')
@endsection
@section('menu-akses')
@endsection
@section('menu-akses-primary-menu-item')
@endsection

@section('meta-link')
    {{-- <link rel="stylesheet" href="https://cdn.datatables.net/1.12.1/css/jquery.dataTables.min.css"> --}}
    <link rel="stylesheet" href="https://cdn.datatables.net/1.12.1/css/dataTables.bootstrap4.min.css">
@endsection

@section('content')
    {{-- sidebar @s --}}
    @include('layouts.sidebar')
    {{-- sidebar @e --}}
    {{-- main @s --}}
    <div class="nk-main">
        {{-- wrap @s --}}
        <div class="nk-wrap">
            {{-- main header @s --}}
            @include('layouts.header')
            {{-- main header @e --}}
            {{-- content @s --}}
            <div class="nk-content ">
                <div class="container-fluid">
                    <div class="nk-content-inner">
                        <div class="nk-content-body">
                            <div class="nk-block-head nk-block-head-sm">
                                <div class="nk-block-between">
                                    <div class="nk-block-head-content">
                                        <h3 class="nk-block-title page-title">Data Supplier</h3>
                                        <div class="nk-block-des text-soft">
                                            {{-- <p>Welcome to TruSpices</p> --}}
                                        </div>
                                    </div>{{-- .nk-block-head-content --}}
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
                                                            {{-- <div class="dropdown-menu dropdown-menu-right">
                                                                <ul class="link-list-opt no-bdr">
                                                                    <li><a href="#"><span>Last 30 Days</span></a></li>
                                                                    <li><a href="#"><span>Last 6 Months</span></a></li>
                                                                    <li><a href="#"><span>Last 1 Years</span></a></li>
                                                                </ul>
                                                            </div> --}}
                                                        </div>
                                                    </li>
                                                    <li class="nk-block-tools-opt">
                                                        <button type="button" data-toggle="modal" data-target="#modal-add"
                                                            class="btn btn-primary add-data"><em
                                                                class="icon ni ni-plus-c"></em><span>Tambah
                                                                Supplier</span></button>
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
                                                                                    class="icon ni ni-file-pdf mr-2"></em>PDF</span></a>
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
                                    </div>{{-- .nk-block-head-content --}}
                                </div>{{-- .nk-block-between --}}
                            </div>{{-- .nk-block-head --}}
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
                                                            <h6 class="title">Total Supplier</h6>
                                                        </div>
                                                    </div>
                                                    <div class="data">
                                                        <div class="data-group">
                                                            <div class="amount count-total-supplier">{{ $countTotalSupplier }}</div>
                                                            <div class="nk-ecwg6-ck">
                                                                <canvas class="ecommerce-line-chart-s3"
                                                                    id="todayOrders"></canvas>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>{{-- .card-inner --}}
                                            </div>{{-- .nk-ecwg --}}
                                        </div>{{-- .card --}}
                                    </div>{{-- .col --}}
                                    <div class="col-xxl-12">
                                        {{-- <div class="nk-block nk-block-lg"> --}}
                                        <div class="card card-preview">
                                            <div class="card-inner table-responsive-xl">
                                                <table class="{{-- datatable-init --}} table w-100">
                                                    <thead>
                                                        <tr>
                                                            <th data-column="id">No. Urut</th>
                                                            <th data-column="kode_supplier">Kode Supplier</th>
                                                            <th data-column="nama_supplier">Nama Supplier</th>
                                                            <th data-column="created_by">Keterangan</th>
                                                            <th data-column="action">Aksi</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody></tbody>
                                                </table>
                                            </div>
                                        </div><!-- .card-preview -->
                                        {{-- </div> --}}
                                        <!-- nk-block -->
                                    </div>
                                </div>{{-- .row --}}
                            </div>{{-- .nk-block --}}
                        </div>
                    </div>
                </div>
            </div>
            {{-- content @e --}}
            {{-- footer @s --}}
            @include('layouts.footer')
            {{-- footer @e --}}
        </div>
        {{-- wrap @s --}}
    </div>
    {{-- main @e --}}

    <div class="modal fade" tabindex="-1" id="modal-add">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Supplier</h5>
                    <button href="#" class="button-close-modal close" data-dismiss="modal" aria-label="Close">
                        <em class="icon ni ni-cross"></em>
                    </button>
                </div>
                <div class="modal-body">
                    {{-- <form id="formAdd" action="{{ route('tambah-supplier') }}" method="POST" class="form-validate is-alter" enctype="multipart/form-data">
                        @csrf --}}
                        <div class="form-group row">
                            <div class="col-xl-6">
                                <label class="form-label" for="default-06">No. Supplier</label>
                                <div class="form-control-wrap ">
                                    <input name="no_kode_supplier" type="number" class="form-control last-id" required id="inPO" readonly
                                    @if (!$lastID)
                                        value="1"
                                    @else
                                        value="{{ $lastID->no_kode_supplier+1 }}"
                                    @endif
                                    >
                                </div>
                            </div>
                            <div class="col-xl-6">
                                <label class="form-label" for="default-06">Kode Supplier</label>
                                <div class="form-control-wrap ">
                                    <input name="kode_supplier" id="kode_supplier" style="text-transform: uppercase" type="text" class="form-control" required placeholder="Cth: KDK">
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="default-06">Nama Supplier</label>
                            <div class="form-control-wrap ">
                                <input name="nama_supplier" id="nama_supplier" style="text-transform: capitalize;" type="text" class="form-control" required placeholder="Cth: Kadek">
                            </div>
                        </div>
                        <div class="form-group text-right mt-3">
                            <button type="reset" data-dismiss="modal" class="btn btn-lg btn-outline-dark">Batal</button>
                            <button type="submit" class="button-save-user btn btn-lg btn-primary">Simpan</button>
                        </div>
                    {{-- </form> --}}
                </div>
                <div class="modal-footer bg-light">
                    <p class="text-left">&copy; 2019 TruSpices Indonesia. All Rights Reserved.</p>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" tabindex="-1" id="modal-edit">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Supplier</h5>
                    <button href="#" class="button-close-modal close" data-dismiss="modal" aria-label="Close">
                        <em class="icon ni ni-cross"></em>
                    </button>
                </div>
                <div class="modal-body">
                    {{-- <form id="formEdit" method="POST" class="form-validate is-alter" enctype="multipart/form-data">
                        @csrf --}}
                        <div class="form-group row">
                            <div class="col-xl-6">
                                <label class="form-label" for="default-06">No. Supplier</label>
                                <div class="form-control-wrap ">
                                    <input id="no_kode_supplier_update" name="no_kode_supplier" type="number" class="form-control" readonly>
                                </div>
                            </div>
                            <div class="col-xl-6">
                                <label class="form-label" for="default-06">Kode Supplier</label>
                                <div class="form-control-wrap ">
                                    <input id="kode_supplier_update" style="text-transform: uppercase" name="kode_supplier" type="text" class="form-control" required placeholder="Cth: KDK">
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="default-06">Nama Supplier</label>
                            <div class="form-control-wrap ">
                                <input id="nama_supplier_update" style="text-transform: capitalize;" name="nama_supplier" type="text" class="form-control" required placeholder="Cth: Kadek">
                            </div>
                        </div>
                        <div class="form-group text-right mt-3">
                            <button type="reset" data-dismiss="modal" class="btn btn-lg btn-outline-dark">Batal</button>
                            <button type="submit" class="button-update-supplier btn btn-lg btn-primary">Simpan</button>
                        </div>
                    {{-- </form> --}}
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
            $.ajaxSetup({ headers: { 'csrftoken' : '{{ csrf_token() }}' } });
            var token = '{{ Session::token() }}';
            $.ajax({
                url: '{{ route('last-id-supplier') }}',
                method: 'GET',
                _token: token,
                data: {},
                async: true,
                dataType: 'json',
                beforeSend: function() {
                    $('.last-id').val();
                },
                success:function(data) {
                    $('.last-id').val(data.id);
                },
                error: function(data, xhr, status, error) {
                    errorMessageToast();
                    //error.play();
                    //clearconsole();
                }
            });
            return data;
        }
        function reloadCountSupplier(data) {
            $.ajaxSetup({ headers: { 'csrftoken' : '{{ csrf_token() }}' } });
            var token = '{{ Session::token() }}';
            $.ajax({
                url: '{{ route('count-supplier') }}',
                method: 'GET',
                _token: token,
                data: {},
                async: true,
                dataType: 'json',
                beforeSend: function() {
                    $('.count-total-supplier').html();
                },
                success:function(data) {
                    $('.count-total-supplier').html(data.count);
                },
                error: function(data, xhr, status, error) {
                    errorMessageToast();
                    //error.play();
                    //clearconsole();
                }
            });
            return data;
        }
        $(document).ready(function () {
            $.ajaxSetup({ headers: { 'csrftoken' : '{{ csrf_token() }}' } });
            var token = '{{ Session::token() }}';
            var table = $('.table').DataTable({
                autoWidth: true,
                processing: true,
                serverSide: true,
                ajax: "{{ route('all-supplier') }}",
                columns: [
                {data: 'DT_RowIndex', name: 'DT_RowIndex', orderable:false, searchable:false},
                {data: 'kode_supplier', name: 'suppliers.kode_supplier', orderable:true, searchable:true},
                {data: 'nama_supplier', name: 'suppliers.nama_supplier', orderable:true, searchable:true},
                {data: 'keterangan', name: 'created_by', orderable:true, searchable:false},
                {data: 'action', name: 'action', orderable:false, searchable:false}
                ]
            });
            $(document).on('click', '.add-data', function(e) { lastID(); });
            $(document).on('click', '.edit-data', function(e) {
                e.preventDefault();
                var id = $(this).data('id');
                var nama_supplier = $(this).data('nama-supplier');
                var kode_supplier = $(this).data('kode-supplier');
                var no_kode_supplier = $(this).data('no-kode-supplier');
                $('#nama_supplier_update').val(nama_supplier);
                $('#kode_supplier_update').val(kode_supplier);
                $('#no_kode_supplier_update').val(no_kode_supplier);
                var url = '{{ route('update-supplier', ':id') }}';
                url = url.replace(':id', id);
                $(document).on('click', '.button-update-supplier', function(e) {
                    e.preventDefault();
                    var nama_supplier = $('#nama_supplier_update').val();
                    var kode_supplier = $('#kode_supplier_update').val();
                    $.ajax({
                        url: url,
                        method: 'GET',
                        enctype: 'multipart/form-data',
                        _token: token,
                        data: {
                            id : id,
                            nama_supplier: nama_supplier,
                            kode_supplier: kode_supplier,
                        },
                        async: false,
                        dataType: 'json',
                        beforeSend: function() {},
                        success:function(data) {
                            if(data.code == 0) {
                                $('.table').DataTable().ajax.reload(null, false);
                                reloadCountSupplier();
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
                                $('#nama_supplier').val('');
                                $('#kode_supplier').val('');
                                $('#no_kode_supplier').val('');
                                $('.button-close-modal').trigger('click');
                                $('.table').DataTable().ajax.reload(null, false);
                                reloadCountSupplier();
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
            $(document).on('click', '.delete-data', function() {
                var id = $(this).data('id');
                var url = '{{ route('hapus-supplier', ':id') }}';
                url = url.replace(':id', id);
                Swal.fire({
                    title: 'Apakah Anda ingin menghapus supplier ini?',
                    showDenyButton: true,
                    confirmButtonText: 'Hapus',
                    denyButtonText: 'Tidak',
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            url: url,
                            method: 'GET',
                            enctype: 'multipart/form-data',
                            data: {
                                id: id,
                            },
                            async: false,
                            dataType: 'json',
                            beforeSend: function() {},
                            success:function(data) {
                                if(data.code == 0) {
                                    $('.table').DataTable().ajax.reload(null, false);
                                    reloadCountSupplier();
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
                                    $('.table').DataTable().ajax.reload(null, false);
                                    reloadCountSupplier();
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
            $('.button-save-user').on('click', function () {
                var nama_supplier = $('#nama_supplier').val();
                var kode_supplier = $('#kode_supplier').val();
                // var no_kode_supplier = $('#no_kode_supplier').val();
                $.ajax({
                    url: '{{ route('tambah-supplier') }}',
                    method: 'GET',
                    enctype: 'multipart/form-data',
                    data: {
                        nama_supplier: nama_supplier,
                        kode_supplier: kode_supplier,
                        // no_kode_supplier: no_kode_supplier
                    },
                    async: false,
                    dataType: 'json',
                    beforeSend: function() {},
                    success:function(data) {
                        if(data.code == 0) {
                            $('.table').DataTable().ajax.reload(null, false);
                            reloadCountSupplier();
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
                            $('#nama_supplier').val('');
                            $('#kode_supplier').val('');
                            $('#no_kode_supplier').val('');
                            $('.button-close-modal').trigger('click');
                            $('.table').DataTable().ajax.reload(null, false);
                            reloadCountSupplier();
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
