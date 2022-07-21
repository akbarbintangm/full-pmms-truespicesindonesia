@extends('layouts.app')

@section('title-page')
    User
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
    active current-page
@endsection
@section('user-supplier-menu-item')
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
                                        <h3 class="nk-block-title page-title">Data User</h3>
                                        <div class="nk-block-des text-soft">
                                            {{-- <p>Welcome to TruSpices</p> --}}
                                        </div>
                                    </div>{{-- .nk-block-head-content --}}
                                    <div class="nk-block-head-content">
                                        <div class="toggle-wrap nk-block-tools-toggle">
                                            <a class="btn btn-icon btn-trigger toggle-expand mr-n1"
                                                data-target="pageMenu"><em class="icon ni ni-more-v"></em></a>
                                            <div class="toggle-expand-content" data-content="pageMenu">
                                                <ul class="nk-block-tools g-3">
                                                    <li>
                                                        <div class="drodown">
                                                            <a class="dropdown-toggle btn btn-white btn-dim btn-outline-light"
                                                                data-toggle="dropdown"><em
                                                                    class="d-none d-sm-inline icon ni ni-calender-date"></em><span><span
                                                                        class="d-none d-md-inline">{{ date('l, d F Y') }}</span></a>
                                                            {{-- <div class="dropdown-menu dropdown-menu-right">
                                                            <ul class="link-list-opt no-bdr">
                                                                <li><a><span>Last 30 Days</span></a></li>
                                                                <li><a><span>Last 6 Months</span></a></li>
                                                                <li><a><span>Last 1 Years</span></a></li>
                                                            </ul>
                                                        </div> --}}
                                                        </div>
                                                    </li>
                                                    <li class="nk-block-tools-opt">
                                                        <button type="button" data-toggle="modal" data-target="#modalAdd"
                                                            class="btn btn-primary"><em
                                                                class="icon ni ni-plus-c"></em><span>Tambah
                                                                User</span></button>
                                                    </li>
                                                    <li class="nk-block-tools-opt">
                                                        <div class="drodown">
                                                            <a class="dropdown-toggle btn btn-white btn-dim btn-outline-light"
                                                                data-toggle="dropdown"><em class="icon ni ni-printer mr-2">
                                                                    </em>Export</a>
                                                            <div class="dropdown-menu dropdown-menu-right">
                                                                <ul class="link-list-opt no-bdr">
                                                                    <li>
                                                                        <a class="justify"><span><em
                                                                                    class="icon ni ni-file-pdf mr-2"></em>PDF</span></a>
                                                                    </li>
                                                                    <li>
                                                                        <a class="justify">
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
                                                            <h6 class="title">Total User</h6>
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
                                                            <th>No. User</th>
                                                            <th>Profil User</th>
                                                            <th>Role</th>
                                                            <th>Status</th>
                                                            <th>Keterangan</th>
                                                            <th>Aksi</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        @foreach ($allUsers as $allUsers)
                                                            <tr>
                                                                <td>{{ $allUsers->id }}</td>
                                                                <td>
                                                                    <h5>{{ $allUsers->name }}</h5>
                                                                    <span> <em
                                                                            class="icon ni ni-call-fill mr-1"></em>{{ $allUsers->phone }}</span>
                                                                    &mdash; <span><em
                                                                            class="icon ni ni-emails-fill mr-1"></em>{{ $allUsers->email }}</span>
                                                                </td>
                                                                <td><span
                                                                        class="badge badge-circle badge-dark">{{ $allUsers->role }}</span>
                                                                </td>
                                                                <td>
                                                                    <span
                                                                        class="badge badge-circle {{ $allUsers->status == "Nonaktif" ? "badge-secondary" : "badge-success text-dark" }}">{{ $allUsers->status == "Nonaktif" ? "Not Verified" : "Verified" }}
                                                                    </span>
                                                                </td>
                                                                <td>
                                                                    {{ $allUsers->created_by }} <br>
                                                                    <em
                                                                        class="d-none d-sm-inline icon ni ni-calender-date"></em><span
<<<<<<< HEAD
                                                                        class="d-none d-md-inline">{{ date('l, d M Y H:i:s', strtotime($allUsers->created_at)) }} WIB</span>
=======
                                                                        class="d-none d-md-inline">{{ date('l, d F Y - H:i:s', strtotime($allUsers->created_at)) }} WIB</span>
>>>>>>> 92ff15b8edb77c1ed547354dfb35ab2436da6b2b
                                                                </td>
                                                                <td>
                                                                    <li>
                                                                        <div class="drodown">
                                                                            <a class="dropdown-toggle btn btn-white btn-dim btn-outline-light"
                                                                                data-toggle="dropdown"><em
                                                                                    class="icon ni ni-menu-alt-r"></em></a>
                                                                            <div class="dropdown-menu dropdown-menu-right">
                                                                                <ul class="link-list-opt no-bdr">
                                                                                    @if($allUsers->email == Auth::user()->email)
                                                                                    <li>
                                                                                        <a style="cursor: pointer;"
                                                                                            class="justify">
                                                                                            <span><em class="icon ni ni-server-fill mt-1 mr-2"></em>Nothing action for you!</span>
                                                                                        </a>
                                                                                    </li>
                                                                                    @else
                                                                                        @if($allUsers->status == "Nonaktif")
                                                                                            <li>
                                                                                                <a onClick="window.location.href='{{ route('konfirmasi-user', ['id' => $allUsers->id]) }}';"
                                                                                                    style="cursor: pointer;"
                                                                                                    class="justify">
                                                                                                    <span><em
                                                                                                            class="icon ni ni-check mr-2"></em>Konfirmasi</span>
                                                                                                </a>
                                                                                            </li>
                                                                                        @elseif($allUsers->status == "Aktif")
                                                                                            <li>
                                                                                                <a onClick="window.location.href='{{ route('batal-konfirmasi-user', ['id' => $allUsers->id]) }}';"
                                                                                                    style="cursor: pointer;"
                                                                                                    class="justify">
                                                                                                    <span><em
                                                                                                            class="icon ni ni-user mr-2"></em>Batal Konfirmasi</span>
                                                                                                </a>
                                                                                            </li>
                                                                                        @else
                                                                                            <li>
                                                                                                <a onClick="window.location.href='{{ route('batal-konfirmasi-user', ['id' => $allUsers->id]) }}';"
                                                                                                    style="cursor: pointer;"
                                                                                                    class="justify">
                                                                                                    <span><em
                                                                                                            class="icon ni ni-user mr-2"></em>Batal Konfirmasi</span>
                                                                                                </a>
                                                                                        </li>
                                                                                        @endif
                                                                                        <li>
                                                                                            <a id="editData" onclick="editData()" data-toggle="modal" data-target="#modalEdit" class="justify" style="cursor:pointer;"
                                                                                            data-id="{{ $allUsers->id }}"
                                                                                            data-name="{{ $allUsers->name }}"
                                                                                            data-phone="{{ $allUsers->phone }}"
                                                                                            data-staff-code="{{ $allUsers->staff_code }}"
                                                                                            data-status-sdm="{{ $allUsers->status_sdm }}"
                                                                                            data-status="{{ $allUsers->status }}"
                                                                                            data-role="{{ $allUsers->role }}"
                                                                                            data-profile="{{ $allUsers->profile }}"
                                                                                            data-email="{{ $allUsers->email }}"
                                                                                            >
                                                                                                <span><em class="icon ni ni-pen-alt-fill mr-2"></em>Edit</span>
                                                                                            </a>
                                                                                        </li>
                                                                                        <li>
                                                                                            <a id="deleteData" data-toggle="modal" data-target="#modalDelete" data-id="{{ $allUsers->id }}"
                                                                                                style="cursor: pointer;"
                                                                                                class="justify">
                                                                                                <span><em class="icon ni ni-trash-fill mr-2"></em>Delete</span>
                                                                                            </a>
                                                                                        </li>
                                                                                    @endif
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
                    <h5 class="modal-title">Tambah User</h5>
                    <a class="close" data-dismiss="modal" aria-label="Close">
                        <em class="icon ni ni-cross"></em>
                    </a>
                </div>
                <div class="modal-body">
                    <form id="formAdd" action="{{ route('tambah-user') }}" method="POST" class="form-validate is-alter" enctype="multipart/form-data">
                        @csrf
                        <div class="form-group row">
                            <div class="col-xl-6">
                                {{-- <div class="form-group"> --}}
                                    <label class="form-label" for="default-06">No. User</label>
                                    <div class="form-control-wrap ">
                                        <input type="text" class="form-control" required id="inPO"
                                        value="{{ $lastID->id + 1 }}" disabled>
                                    </div>
                                    {{-- </div> --}}
                                </div>
                                <div class="col-xl-6">
                                    <label class="form-label" for="email-address">Role</label>
                                    <div class="form-control-wrap">
                                        <div class="form-control-select">
                                            <select name="role" class="form-control js-select2" id="role_user" data-search="on">
                                            <option value="default_option" disabled>- Pilih Role -</option>
                                            <option value="CL">Supervisor</option>
                                            <option value="NMAB">Super Admin</option>
                                            <option value="MCF">Finance</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="default-06">Nama User</label>
                            <div class="form-control-wrap ">
                                <input name="name" id="name_user" type="text" class="form-control" required
                                placeholder="Cth: Kadek">
                            </div>
                        </div>
                        <div class="form-group row">
                            <div class="col-xl-6">
                                <label class="form-label" for="default-06">Email</label>
                                <div class="form-control-wrap ">
                                    <input name="email" id="email_user" type="email" class="form-control" required
                                    placeholder="Cth: enricoreky@gmail.com">
                                </div>
                            </div>
                            <div class="col-xl-6">
                                <label class="form-label" for="default-06">No. Telpon</label>
                                <div class="form-control-wrap ">
                                    <input name="phone" id="phone_user" type="text" class="form-control" required
                                    placeholder="Cth: 08974879215">
                                </div>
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
                    <h5 class="modal-title">Edit User</h5>
                    <a class="close" data-dismiss="modal" aria-label="Close">
                        <em class="icon ni ni-cross"></em>
                    </a>
                </div>
                <div class="modal-body">
                    <form id="formEdit" method="POST" class="form-validate is-alter" enctype="multipart/form-data">
                        @csrf
                        <div class="form-group row">
                            <div class="col-xl-6">
                                <label class="form-label" for="default-06">No. User</label>
                                <div class="form-control-wrap ">
                                    <input type="text" class="form-control" required id="inPO" disabled>
                                </div>
                            </div>
                            <div class="col-xl-6">
                                <label class="form-label" for="email-address">Role</label>
                                <div class="form-control-wrap">
                                    <div class="form-control-select">
                                        <select name="role" class="form-control js-select2" id="role_user_update" data-search="on">
                                            <option value="default_option" disabled>- Pilih Role -</option>
                                            <option value="CL">Supervisor</option>
                                            <option value="NMAB">Super Admin</option>
                                            <option value="MCF">Finance</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="default-06">Nama User</label>
                            <div class="form-control-wrap ">
                                <input name="name" id="name_user_update" type="text" class="form-control" required
                                placeholder="Cth: Kadek">
                            </div>
                        </div>
                        <div class="form-group row">
                            <div class="col-xl-6">
                                <label class="form-label" for="default-06">Email</label>
                                <div class="form-control-wrap ">
                                    <input name="email" id="email_user_update" type="email" class="form-control" required
                                    placeholder="Cth: enricoreky@gmail.com">
                                </div>
                            </div>
                            <div class="col-xl-6">
                                <label class="form-label" for="default-06">No. Telpon</label>
                                <div class="form-control-wrap ">
                                    <input name="phone" id="phone_user_update" type="text" class="form-control" required
                                    placeholder="Cth: 08974879215">
                                </div>
                            </div>
                        </div>
                        <div class="form-group text-right mt-3">
                            <button type="reset" data-dismiss="modal" class="btn btn-lg btn-outline-dark">Batal</button>
                            <button type="submit" class="btn btn-lg btn-primary">Edit</button>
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
                        <button id="deleteButton" type="submit" class="btn btn-lg btn-primary">Hapus</button>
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
            $('#role_user').change(function() {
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
            $('#editData').on('click', function() {
                $('#formAdd').trigger("reset");
                $('#formEdit').trigger("reset");

                var id = $('#editData').data('id');
                var name = $('#editData').data('name');
                var phone = $('#editData').data('phone');
                var staffcode = $('#editData').data('staff-code');
                var statussdm = $('#editData').data('statu-sdm');
                var status = $('#editData').data('status');
                var role = $('#editData').data('role');
                var profile = $('#editData').data('profile');
                var email = $('#editData').data('email');

                $('#infoPO').val(id);
                $('#role_user_update').val(role);
                $('#name_user_update').val(name);
                $('#email_user_update').val(email);
                $('#phone_user_update').val(phone);

                var url = '{{ route('update-user', ':id') }}';
                url = url.replace(':id', id);
                $('#formEdit').attr('action',url);
            });
        });
    </script>
    <script>
        $(document).ready(function() {
            $('#deleteData').on('click', function() {
                var id = $('#deleteData').data('id');
                var url = '{{ route('hapus-user', ':id') }}';
                url = url.replace(':id', id);
                /* $('#formDelete').attr('action',url); */
                $('#deleteButton').on('click', function() {
                    location.href = url;
                });
            });
        });
    </script>
@endsection
