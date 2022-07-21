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
                                                        <button type="button" data-toggle="modal" data-target="#modalAdd" class="btn btn-primary"><em class="icon ni ni-plus-c"></em><span>Tambah User Role</span></button>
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
                                                            <div class="amount">{{ $countTotalUser }}</div>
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
                                            <div class="card-inner">
                                                <table class="datatable-init table">
                                                    <thead>
                                                        <tr>
                                                            <th>No. Role</th>
                                                            <th>Nama Role</th>
                                                            <th>Menu Akses</th>
                                                            <th>Keterangan</th>
                                                            <th>Aksi</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        @foreach ($allMenuAccess as $allMenuAccess)
                                                        <tr>
                                                            <td>{{ $allMenuAccess->id }}</td>
                                                            <td>
                                                                {{ $allMenuAccess->role }}
                                                            </td>
                                                            <td>
                                                                <div class="card card-bordered">
                                                                    <ul class="link-list-opt">
                                                                        @php
                                                                            $explodedListMenu = explode(',',$allMenuAccess->list_menu);
                                                                            /* $fistExplodedListMenu = $explodedListMenu[0];
                                                                            $secondExplodedListMenu = $explodedListMenu[1];
                                                                            $thirdExplodedListMenu = $explodedListMenu[2]; */
                                                                        @endphp
                                                                        @if ($explodedListMenu[0])
                                                                            <li><a><em class="icon ni ni-setting"></em><span>Kedatangan Bahan Baku</span></a></li>
                                                                        @elseif ($explodedListMenu[1])
                                                                            <li><a><em class="icon ni ni-notify"></em><span>Transfer Produksi</span></a></li>
                                                                        @elseif ($explodedListMenu[2])
                                                                            <li><a><em class="icon ni ni-activity-alt"></em><span>Cracking</span></a></li>
                                                                        @else
                                                                        @endif
                                                                    </ul>
                                                                </div>
                                                            </td>
                                                            <td>
                                                                {{ $allMenuAccess->created_by }} <br>
                                                                <em
                                                                    class="d-none d-sm-inline icon ni ni-calender-date"></em><span
                                                                    class="d-none d-md-inline">{{ date('l, d M Y - H:i:s', strtotime($allMenuAccess->created_at)) }} WIB</span>
                                                            </td>
                                                            <td>
                                                                <li>
                                                                    <div class="drodown">
                                                                        <a href="#"
                                                                            class="dropdown-toggle btn btn-white btn-dim btn-outline-light"
                                                                            data-toggle="dropdown"><em
                                                                                class="icon ni ni-menu-alt-r"></em></a>
                                                                        <div class="dropdown-menu dropdown-menu-right">
                                                                            <ul class="link-list-opt no-bdr">
                                                                                <li>
                                                                                    <a data-toggle="modal" data-target="#modalEdit" class="edit-data justify" style="cursor:pointer;"
                                                                                    data-id="{{ $allMenuAccess->id }}"
                                                                                    data-role="{{ $allMenuAccess->role }}"
                                                                                    data-list-menu="{{ $allMenuAccess->list_menu }}"
                                                                                    data-status="{{ $allMenuAccess->status }}"
                                                                                    >
                                                                                        <span><em class="icon ni ni-pen-alt-fill mr-2"></em>Edit</span>
                                                                                    </a>
                                                                                </li>
                                                                                <li>
                                                                                    <a data-toggle="modal" data-target="#modalDelete" class="delete-data justify" style="cursor:pointer;"
                                                                                    data-id="{{ $allMenuAccess->id }}">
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
                                                        @endforeach
                                                        {{-- <tr>
                                                            <td>X.CLFRD0002</td>
                                                            <td>{{ date('l, d F Y - g:i A') }}</td>
                                                            <td><a href="" class="btn btn-primary">Detail</a></td>
                                                        </tr>
                                                        <tr>
                                                            <td>X.CLFRD0003</td>
                                                            <td>{{ date('l, d F Y - g:i A') }}</td>
                                                            <td><a href="" class="btn btn-primary">Detail</a></td>
                                                        </tr> --}}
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

    <div class="modal fade" tabindex="-1" id="modalAdd">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Buat User Role</h5>
                    <a href="#" class="close" data-dismiss="modal" aria-label="Close">
                        <em class="icon ni ni-cross"></em>
                    </a>
                </div>
                <div class="modal-body">
                    <form id="formAdd" action="{{ route('tambah-menu-access') }}" method="POST" class="form-validate is-alter" enctype="multipart/form-data">
                        @csrf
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
                            <button type="submit" class="btn btn-lg btn-primary">Simpan</button>
                        </div>
                    </form>
                </div>
                <div class="modal-footer bg-light">
                    <p class="text-left">&copy; 2019 TruSpices Indonesia. All Rights Reserved.</p>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade" tabindex="-1" id="modalEdit">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit User Role</h5>
                    <a href="#" class="close" data-dismiss="modal" aria-label="Close">
                        <em class="icon ni ni-cross"></em>
                    </a>
                </div>
                <div class="modal-body">
                    <form id="formEdit" method="POST" class="form-validate is-alter" enctype="multipart/form-data">
                        @csrf
                        <div class="form-group">
                            <label class="form-label" for="default-06">Nama User Role</label>
                            <div class="form-control-wrap ">
                                <input id="role_update" name="role" type="text" class="form-control" required placeholder="Cth: Kadek" style="text-transform: capitalize;">
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="default-07">Menu Akses</label>
                            <div class="form-control-wrap">
                                <select id="list_menu_update" name="list_menu[]" class="form-select form-control form-control-lg" data-search="on" multiple>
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
                            <button type="submit" class="btn btn-lg btn-primary">Simpan</button>
                        </div>
                    </form>
                </div>
                <div class="modal-footer bg-light">
                    <p class="text-left">&copy; 2019 TruSpices Indonesia. All Rights Reserved.</p>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade" tabindex="-1" id="modalDelete">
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
    </div>
@endsection

@section('script')
    {{-- <script src="{{ asset('lib/js/dashlite-dashboard/charts/gd-default.js') }}"></script>
    <script src="{{ asset('lib/js/dashlite-dashboard/charts/chart-ecommerce.js?ver=2.9.1') }}"></script> --}}
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.1/jquery.min.js"></script>
    <script>
        $(document).ready(function () {
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
        });
    </script>
    <script>
        $(document).ready(function() {
            $('#bbSelect').change(function() {
                $('#valBB').html($(this).val());
            }).change();
            $('#supSelect').change(function() {
                $('#valSup').html($(this).val());
            }).change();
            $('#inPO').keyup(function() {
                $('#valPO').html($('#inPO').val());
            });
        });
    </script>
    <script>
        $(document).ready(function() {
            $('.edit-data').on('click', function() {
                $('#formAdd').trigger("reset");
                $('#formEdit').trigger("reset");

                var id = $(this).data('id');
                var role = $(this).data('role');
                var list_menu = $(this).data('list-menu');

                $('#infoPO').val(id);
                $('#role_update').val(role);
                $('#list_menu_update').val(list_menu);

                var url = '{{ route('update-menu-access', ':id') }}';
                url = url.replace(':id', id);
                $('#formEdit').attr('action',url);
            });
        });
    </script>
    <script>
        $(document).ready(function() {
            $('.delete-data').on('click', function() {
                var id = $(this).data('id');
                var url = '{{ route('hapus-menu-access', ':id') }}';
                url = url.replace(':id', id);
                /* $('#formDelete').attr('action',url); */
                $('.delete-button').on('click', function() {
                    location.href = url;
                });
            });
        });
    </script>
@endsection
