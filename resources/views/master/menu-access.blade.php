@extends('layouts.app')

@section('title-page')
    Menu Akses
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
@section('label-jadi-menu-item')
@endsection
@section('label-reject-menu-item')
@endsection

@section('bahan-baku-menu-item')
@endsection
@section('bahan-baku-menu-content')
@endsection
@section('bahan-baku-menu')
@endsection
@section('bahan-baku-data-menu-item')
@endsection
@section('bahan-baku-report-menu-item')
@endsection
@section('bahan-baku-summary-menu-item')
@endsection
@section('bahan-baku-rekap-menu-item')
@endsection

@section('produksi-menu-item')
@endsection
@section('produksi-menu-content')
@endsection
@section('produksi-menu')
@endsection
@section('produksi-transfer-menu-item')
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
@endsection
@section('user-menu-content')
@endsection
@section('user-menu')
@endsection
@section('user-karyawan-menu-item')
@endsection
@section('user-supplier-menu-item')
@endsection

@section('menu-akses-menu-item')
    active current-page
@endsection
@section('menu-akses-content')
    menu-active
@endsection
@section('menu-akses')
    active
@endsection
@section('menu-akses-primary-menu-item')
    active current-page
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
                                        <h3 class="nk-block-title page-title">Data User Role</h3>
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
                                                        <button type="button" data-toggle="modal" data-target="#modal-add" class="btn btn-primary"><em class="icon ni ni-plus-c"></em><span>Tambah User Role</span></button>
                                                    </li>
                                                    <li class="nk-block-tools-opt">
                                                        <div class="drodown">
                                                            <a href="#"
                                                                class="dropdown-toggle btn btn-white btn-dim btn-outline-light"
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
                                                            <h6 class="title">Total User Role</h6>
                                                        </div>
                                                    </div>
                                                    <div class="data">
                                                        <div class="data-group">
                                                            <div class="amount count-total-menu-access">{{ $countTotalMenuAccess }}</div>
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
                                                            <th>No. Role</th>
                                                            <th>Nama Role</th>
                                                            <th>Kode Role</th>
                                                            <th>Menu Akses</th>
                                                            <th>Keterangan</th>
                                                            <th>Aksi</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                    </tbody>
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
                    <h5 class="modal-title">Buat User Role</h5>
                    <button href="#" class="close button-close-modal" data-dismiss="modal" aria-label="Close">
                        <em class="icon ni ni-cross"></em>
                    </button>
                </div>
                <div class="modal-body">
                    {{-- <form id="formAdd" action="{{ route('tambah-menu-access') }}" method="POST" class="form-validate is-alter" enctype="multipart/form-data">
                        @csrf --}}
                        <div class="form-group">
                            <label class="form-label" for="default-06">Nama User Role</label>
                            <div class="form-control-wrap ">
                                <input id="role" name="role" type="text" class="form-control" required placeholder="Cth: Kadek" style="text-transform: capitalize;">
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="default-07">Menu Akses</label>
                            <div class="form-control-wrap">
                                <select id="list_menu" name="list_menu[]" class="form-select form-control form-control-lg" data-search="on" multiple>
                                    <option value="option_select0" disabled>- Pilih Menu -</option>
                                    <optgroup>Incoming</optgroup>
                                    <option value="Kedatangan Bahan Baku">Kedatangan Bahan Baku</option>
                                    <optgroup>Produksi</optgroup>
                                    <option value="Transfer Produksi">Transfer Produksi</option>
                                    <option value="Cracking">Cracking</option>
                                </select>
                            </div>
                        </div>
                        <div class="form-group text-right mt-3">
                            <button type="reset" data-dismiss="modal" class="btn btn-lg btn-outline-dark">Batal</button>
                            <button type="submit" class="button-save-menu-access btn btn-lg btn-primary">Simpan</button>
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
                    <h5 class="modal-title">Edit User Role</h5>
                    <button href="#" class="close button-close-modal" data-dismiss="modal" aria-label="Close">
                        <em class="icon ni ni-cross"></em>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-lg">
                            <h5 class="modal-title">Hak Akses Sebelumnya</h5>
                            <br>
                            <div class="card card-bordered">
                                <ul class="link-list-opt menu_accesses_role">
                                </ul>
                            </div>
                        </div>
                        <div class="col-lg">
                            {{-- <form id="formEdit" method="POST" class="form-validate is-alter" enctype="multipart/form-data">
                                @csrf --}}
                                <div class="form-group">
                                    <label class="form-label" for="default-06">Nama User Role</label>
                                    <div class="form-control-wrap ">
                                        <input id="role_update" name="role" type="text" class="form-control" required placeholder="Cth: Kadek"
                                            style="text-transform: capitalize;">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="form-label" for="default-07">Menu Akses Baru</label>
                                    <div class="form-control-wrap">
                                        <select id="list_menu_update" name="list_menu[]" class="form-select form-control form-control-lg"
                                            data-search="on" multiple>
                                            <option value="option_select0" disabled>- Pilih Menu -</option>
                                            <optgroup>Incoming</optgroup>
                                            <option value="Kedatangan Bahan Baku">Kedatangan Bahan Baku</option>
                                            <optgroup>Produksi</optgroup>
                                            <option value="Transfer Produksi">Transfer Produksi</option>
                                            <option value="Cracking">Cracking</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group text-right mt-3">
                                    <button type="reset" data-dismiss="modal" class="btn btn-lg btn-outline-dark">Batal</button>
                                    <button type="submit" class="button-update-menu-access btn btn-lg btn-primary">Simpan</button>
                                </div>
                            {{-- </form> --}}
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <p class="text-left">&copy; 2019 TruSpices Indonesia. All Rights Reserved.</p>
                </div>
            </div>
        </div>
    </div>

    {{-- <div class="modal fade" tabindex="-1" id="modalDelete">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Hapus Bahan Baku</h5>
                    <a class="close" data-dismiss="modal" aria-label="Close">
                        <em class="icon ni ni-cross"></em>
                    </a>
                </div>
                <div class="modal-body">
                    <label>Apakah Anda ingin menghapus data ini?</label>
                    <div class="form-group text-right mt-3">
                        <button type="reset" data-dismiss="modal" class="btn btn-lg btn-outline-dark">Batal</button>
                        <button type="submit" class="delete-button btn btn-lg btn-primary">Hapus</button>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <p class="text-left">&copy; 2019 TruSpices Indonesia. All Rights Reserved.</p>
                </div>
            </div>
        </div>
    </div> --}}
@endsection

@section('script')
    {{-- <script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.1/jquery.min.js"></script> --}}
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <script src="https://cdn.datatables.net/1.12.1/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.12.1/js/dataTables.bootstrap4.min.js"></script>
    <script>
        function reloadCountMenuAccess(data) {
            $.ajaxSetup({ headers: { 'csrftoken' : '{{ csrf_token() }}' } });
            var token = '{{ Session::token() }}';
            $.ajax({
                url: '{{ route('count-menu-access') }}',
                method: 'GET',
                _token: token,
                data: {},
                async: true,
                dataType: 'json',
                beforeSend: function() {
                    $('.count-total-menu-access').html();
                },
                success:function(data) {
                    $('.count-total-menu-access').html(data.count);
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
                ajax: "{{ route('all-menu-access') }}",
                columns: [
                {data: 'id', name: 'menu_accesses.id', orderable:true, searchable:false},
                {data: 'role', name: 'menu_accesses.role', orderable:true, searchable:true},
                {data: 'kode_role', name: 'menu_accesses.kode_role', orderable:true, searchable:true},
                {data: 'list_menu', name: 'menu_accesses.list_menu', orderable:true, searchable:true},
                {data: 'keterangan', name: 'created_by', orderable:true, searchable:false},
                {data: 'action', name: 'action', orderable:false, searchable:false}
                ]
            })/* .on('draw', function(){
            $('input[name="country_checkbox"]').each(function(){this.checked = false;});
            $('input[name="main_checkbox"]').prop('checked', false);
            $('button#deleteAllBtn').addClass('d-none');
            }) */;
            $(document).on('click', '.edit-data', function(e) {
                e.preventDefault();
                $('.menu_accesses_role').html('');
                var id = $(this).data('id');
                var role = $(this).data('role');
                var list_menu = $(this).data('list-menu');
                $('#infoPO').val(id);
                $('#role_update').val(role);
                $('#list_menu_update').val(list_menu);
                var list_menu_exploded = list_menu.split(',');
                for(var i = 0; i < list_menu_exploded.length; i++) {
                    if (list_menu_exploded[i] == 'Kedatangan Bahan Baku') {
                        $('.menu_accesses_role').append('<li><a><em class="icon ni ni-setting"></em><span>'+list_menu_exploded[i]+'</span></a></li>');
                    } else if (list_menu_exploded[i] == 'Transfer Produksi') {
                        $('.menu_accesses_role').append('<li><a><em class="icon ni ni-notify"></em><span>'+list_menu_exploded[i]+'</span></a></li>');
                    } else if (list_menu_exploded[i] == 'Cracking') {
                        $('.menu_accesses_role').append('<li><a><em class="icon ni ni-activity-alt"></em><span>'+list_menu_exploded[i]+'</span></a></li>');
                    }
                }
                $(document).on('click', '.button-update-menu-access', function(e) {
                    e.preventDefault();
                    var role = $('#role_update').val();
                    var list_menu = $('#list_menu_update').val();
                    $.ajax({
                        url: '{{ route('update-menu-access') }}',
                        method: 'GET',
                        enctype: 'multipart/form-data',
                        data: {
                            id : id,
                            role : role,
                            list_menu : list_menu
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
                            } else if (data.code == 1) {
                                $('#role').val('');
                                $('#list_menu').val('');
                                $('.button-close-modal').trigger('click');
                                $('.table').DataTable().ajax.reload(null, false);
                                reloadCountMenuAccess();
                                reloadDotsNotifications();
                                Swal.fire({
                                    position: 'top-end',
                                    icon: 'success',
                                    title: data.message,
                                    showConfirmButton: false,
                                    timer: 3000,
                                    toast: true
                                });
                            }
                        }
                    });
                });
            });
            $(document).on('click', '.delete-data', function() {
                var id = $(this).data('id');
                var url = '{{ route('hapus-menu-access', ':id') }}';
                url = url.replace(':id', id);
                Swal.fire({
                    title: 'Apakah Anda ingin menghapus menu akses ini?',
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
                                    reloadCountMenuAccess();
                                    Swal.fire({
                                        position: 'top-end',
                                        icon: 'error',
                                        title: data.message,
                                        showConfirmButton: false,
                                        timer: 5000,
                                        toast: true
                                    });
                                } else if (data.code == 1) {
                                    $('.table').DataTable().ajax.reload(null, false);
                                    reloadCountMenuAccess();
                                    reloadDotsNotifications();
                                    Swal.fire({
                                        position: 'top-end',
                                        icon: 'success',
                                        title: data.message,
                                        showConfirmButton: false,
                                        timer: 3000,
                                        toast: true
                                    });
                                }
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
            $('.button-save-menu-access').on('click', function () {
                var role = $('#role').val();
                var list_menu = $('#list_menu').val();
                $.ajax({
                    url: '{{ route('tambah-menu-access') }}',
                    method: 'GET',
                    enctype: 'multipart/form-data',
                    data: {
                        role : role,
                        list_menu : list_menu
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
                        } else if (data.code == 1) {
                            $('#role').val('');
                            $('#list_menu').val('');
                            $('.button-close-modal').trigger('click');
                            $('.table').DataTable().ajax.reload(null, false);
                            reloadCountMenuAccess();
                            reloadDotsNotifications();
                            Swal.fire({
                                position: 'top-end',
                                icon: 'success',
                                title: data.message,
                                showConfirmButton: false,
                                timer: 3000,
                                toast: true
                            });
                        }
                    }
                });
            });
        });
    </script>
@endsection
