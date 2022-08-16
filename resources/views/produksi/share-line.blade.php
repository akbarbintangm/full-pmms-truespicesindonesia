@extends('layouts.app')

@section('title-page')
    Share Line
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
@section('produksi-harian-data-menu-item')
    active current-page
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
                                        <h3 class="nk-block-title page-title">Share Line</h3>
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
                                                        </div>
                                                    </li>
                                                    <li class="nk-block-tools-opt">
                                                        <button type="button" data-toggle="modal" data-target="#modal-add"
                                                            class="btn btn-primary"><em
                                                                class="icon ni ni-plus-c"></em><span>Buat Form</span>
                                                        </button>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>{{-- .nk-block-head-content --}}
                                </div>{{-- .nk-block-between --}}
                            </div>{{-- .nk-block-head --}}
                            <div class="nk-block">
                                @error('email')
                                <div class="alert alert-dismissible fade show alert-danger alert-block shadow-sm" data-fade=”5000″ data-alerts=”alerts”
                                    data-dismiss="alert" role="alert">
                                    <strong>Error!</strong> {{ $message }}
                                    <button type="button" class="close" data-dismiss="alert"></button>
                                </div>
                                @enderror
                                @if ($message = Session::get('success'))
                                <div class="alert alert-dismissible fade show alert-success alert-block shadow-sm" data-fade=”5000″ data-alerts=”alerts”
                                    data-dismiss="alert" role="alert">
                                    <strong>Berhasil!</strong> {{ $message }}
                                    <button type="button" class="close" data-dismiss="alert"></button>
                                </div>
                                @endif
                                @if ($message = Session::get('warning'))
                                <div class="alert alert-dismissible fade show alert-warning alert-block shadow-sm" data-fade=”5000″ data-alerts=”alerts”
                                    data-dismiss="alert" role="alert">
                                    <strong>Perhatian!</strong> {{ $message }}
                                    <button type="button" class="close" data-dismiss="alert"></button>
                                </div>
                                @endif
                                @if ($message = Session::get('info'))
                                <div class="alert alert-dismissible fade show alert-info alert-block shadow-sm" data-fade=”5000″ data-alerts=”alerts”
                                    data-dismiss="alert" role="alert">
                                    <strong>Info!</strong> {{ $message }}
                                    <button type="button" class="close" data-dismiss="alert"></button>
                                </div>
                                @endif
                                @if ($message = Session::get('danger'))
                                <div class="alert alert-dismissible fade show alert-danger alert-block shadow-sm" data-fade=”5000″ data-alerts=”alerts”
                                    data-dismiss="alert" role="alert">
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
                                                            <h6 class="title">Total Produksi</h6>
                                                        </div>
                                                    </div>
                                                    <div class="data">
                                                        <div class="data-group">
                                                            <div class="amount total-production">{{ $countTotalProduction }}</div>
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
                                                            <th>Label</th>
                                                            <th>Line</th>
                                                            <th>Team Leader</th>
                                                            <th>Shift</th>
                                                            <th>Supervisor</th>
                                                            <th>Keterangan</th>
                                                            <th>Sortir</th>
                                                            {{-- <th>Aksi</th> --}}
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
                    <h5 class="modal-title">Buat Form</h5>
                    <button class="close button-close-modal" data-dismiss="modal" aria-label="Close">
                        <em class="icon ni ni-cross"></em>
                    </button>
                </div>
                <div class="modal-body">
                        <div class="form-group">
                            <label class="form-label" for="email-address">Label</label>
                            <div class="form-control-wrap input-group form-control-select">
                                <select class="label-select {{-- form-select --}} form-control form-control-lg" {{-- data-search="on" --}} style="cursor: pointer;">
                                    <option value="default_option" disabled selected>- Cari Label -</option>
                                </select>
                                <div class="input-group-append">
                                    <button class="reset-label btn btn-outline-secondary dropdown-toggle px-4" type="button"
                                        aria-haspopup="true" aria-expanded="false"><i class="icon ni ni-undo"></i></button>
                                </div>
                            </div>
                            <div class="card card-bordered mt-2 weight-1 card-weight">
                                <div class="card-inner stretch flex-column">
                                    <div class="card-title-group">
                                        <div class="card-title card-title-sm">
                                            <h6 class="title">Total Berat Bersih & Kusam</h6>
                                        </div>
                                        <div class="card-tools">
                                            <div class="drodown"> <a href="#"
                                                    class="btn btn-sm btn-outline-light btn-white"
                                                    data-bs-toggle="dropdown"><em
                                                        class="d-none d-sm-inline icon ni ni-calender-date"></em>
                                                    <span class="d-none d-md-inline">{{ date('d F Y') }}</span> </a>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="device-status my-auto">
                                        <div class="device-status-group text-center">
                                            <div class="device-status-data"> <em data-color="#798bff"
                                                    class="icon ni ni-tile-thumb"></em>
                                                <div class="title">Total Berat Bersih</div>
                                                <div class="amount"><b class="total-net">0</b> Kg</div>
                                            </div>
                                            <div class="device-status-data"> <em data-color="#baaeff"
                                                    class="icon ni ni-tile-thumb-fill"></em>
                                                <div class="title">Total Berat Kusam</div>
                                                <div class="amount"><b class="total-gross">0</b> Kg</div>
                                            </div>
                                        </div><!-- .device-status-group -->
                                    </div><!-- .device-status -->
                                </div>
                            </div><!-- .card -->
                        </div>
                        <div class="form-group mt-3">
                            <label class="form-label" for="fv-phone">Line</label>
                            <div class="form-control-wrap">
                                <ul class="custom-control-group">
                                    <li>
                                        <div class="custom-control custom-radio custom-control-pro no-control"><input
                                                type="radio" class="custom-control-input" name="fv-sex"
                                                id="line-a" required="required" value="A"><label class="custom-control-label"
                                                for="line-a"><strong>A</strong></label>
                                        </div>
                                    </li>
                                    <li>
                                        <div class="custom-control custom-radio custom-control-pro no-control"><input
                                                type="radio" class="custom-control-input" name="fv-sex"
                                                id="line-b" required="required" value="B"><label class="custom-control-label"
                                                for="line-b"><strong>B</strong> </label>
                                        </div>
                                    </li>
                                    <li>
                                        <div class="custom-control custom-radio custom-control-pro no-control"><input
                                                type="radio" class="custom-control-input" name="fv-sex"
                                                id="line-c" required="required" value="C"><label class="custom-control-label"
                                                for="line-c"><strong>C</strong> </label>
                                        </div>
                                    </li>
                                    <li>
                                        <div class="custom-control custom-radio custom-control-pro no-control"><input
                                                type="radio" class="custom-control-input" name="fv-sex"
                                                id="line-d" required="required" value="D"><label class="custom-control-label"
                                                for="line-d"><strong>D</strong> </label>
                                        </div>
                                    </li>
                                    <li>
                                        <div class="custom-control custom-radio custom-control-pro no-control"><input
                                                type="radio" class="custom-control-input" name="fv-sex"
                                                id="line-e" required="required" value="E"><label class="custom-control-label"
                                                for="line-e"><strong>E</strong> </label>
                                        </div>
                                    </li>
                                    <li>
                                        <div class="custom-control custom-radio custom-control-pro no-control"><input
                                                type="radio" class="custom-control-input" name="fv-sex"
                                                id="line-f" required="required" value="F"><label class="custom-control-label"
                                                for="line-f"><strong>F</strong> </label>
                                        </div>
                                    </li>
                                </ul>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-xl-6 col-sm-6">
                                <div class="form-group">
                                    <label class="form-label" for="email-address">Leader</label>
                                    <div class="form-control-wrap">
                                        <select class="form-select leader-select form-control form-control-lg" data-search="on"
                                            tabindex="-1" aria-hidden="true">
                                            <option value="default_option" disabled>- Pilih Team Lead -</option>
                                            @foreach ($listLeaders as $listLeaders)
                                                <option value="{{ $listLeaders->id }}">{{ $listLeaders->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-6 col-sm-6">
                                <div class="form-group">
                                    <label class="form-label" for="default-07">Anggota Line</label>
                                    <div class="form-control-wrap">
                                        <select class="form-select user-select form-control form-control-lg" data-search="on"
                                            data-placeholder="Pilih Anggota" multiple="">
                                            <option value="option_select0" disabled>- Pilih Anggota -</option>
                                            @foreach ($listUsers as $listUsers)
                                            <option value="{{ $listUsers->id }}">{{ $listUsers->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="form-group mt-3">
                            <label class="form-label" for="fv-phone">Jam Kerja</label>
                            <div class="form-control-wrap">
                                <ul class="custom-control-group">
                                    <li>
                                        <div class="custom-control custom-radio custom-control-pro no-control"><input
                                                type="radio" class="custom-control-input shift" name="fv-sex2"
                                                id="shift-1" required="required" value="1"><label class="custom-control-label"
                                                for="shift-1"><strong>Shift 1 </strong> &nbsp; (08.00 - 16.00 WIB)</label>
                                        </div>
                                    </li>
                                    <li>
                                        <div class="custom-control custom-radio custom-control-pro no-control"><input
                                                type="radio" class="custom-control-input shift" name="fv-sex2"
                                                id="shift-2" required="required" value="2"><label class="custom-control-label"
                                                for="shift-2"><strong>Shift 2 </strong> &nbsp; (15.00 - 20.00
                                                WIB)</label></div>
                                    </li>
                                </ul>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="email-address">Supervisor</label>
                            <div class="form-control-wrap">
                                <select class="form-select supervisor-select form-control form-control-lg" data-search="on">
                                    <option value="default_option" disabled>- Pilih Supervisor -</option>
                                    @foreach ($listSupervisors as $listSupervisors)
                                    <option value="{{ $listSupervisors->id }}">{{ $listSupervisors->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="form-group text-right">
                            <button type="submit" class="button-save btn btn-lg btn-primary">Simpan</button>
                        </div>
                </div>
                <div class="modal-footer bg-light text-center">
                    <p class="text-left">&copy; 2019 TruSpice Indonesia. All Rights Reserved.</p>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('script')
    {{-- <script src="{{ asset('lib/js/dashlite-dashboard/charts/gd-default.js') }}"></script>
    <script src="{{ asset('lib/js/dashlite-dashboard/charts/chart-ecommerce.js?ver=2.9.1') }}"></script> --}}
    {{-- <script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.1/jquery.min.js"></script> --}}
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <script src="https://cdn.datatables.net/1.12.1/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.12.1/js/dataTables.bootstrap4.min.js"></script>
    <script>
        /* Count */
        function reloadCountShareLine(data) {
            $.ajaxSetup({ headers: { 'csrftoken' : '{{ csrf_token() }}' } });
            var token = '{{ Session::token() }}';
            $.ajax({
                url: '{{ route('count-share-line') }}',
                method: 'GET',
                _token: token,
                data: {},
                async: true,
                dataType: 'json',
                beforeSend: function() {
                    $('.total-production').html();
                },
                success:function(data) {
                    $('.total-production').html(data.count);
                }
            });
            return data;
        }
        /* Get Sack Lists */
        function getLabel(data) {
            $.ajaxSetup({ headers: { 'csrftoken' : '{{ csrf_token() }}' } });
            var token = '{{ Session::token() }}';
            $.ajax({
                url: '{{ route('label-share-line') }}',
                method: 'GET',
                _token: token,
                data: {},
                async: true,
                dataType: 'json',
                beforeSend: function() {
                    $('.label-select').html('<option value="default_option" disabled selected>- Loading -</option>');
                },
                success:function(data) {
                    $('.label-select').html(data.label_lists);
                    $('.total-net').html(data.net_weights);
                    $('.total-gross').html(data.gross_weights);
                },
                error: function(data, xhr, status, error) {
                    Swal.fire({
                        position: 'top-end',
                        icon: 'error',
                        title: data.message,
                        showConfirmButton: false,
                        timer: 5000,
                        toast: true
                    });
                }
            });
            return data;
        }
        /* Net Gross */
        function getNetGross(data) {
            $.ajaxSetup({ headers: { 'csrftoken' : '{{ csrf_token() }}' } });
            var token = '{{ Session::token() }}';
            var id = $('.label-select').val();
            var url = '{{ route('net-gross-share-line') }}';
            $.ajax({
                url: url,
                method: 'GET',
                _token: token,
                data: {
                    id: id
                },
                async: true,
                dataType: 'json',
                beforeSend: function() {},
                success:function(data) {
                    $('.total-net').html(data.net_weights);
                    $('.total-gross').html(data.gross_weights);
                },
                error: function(data, xhr, status, error) {
                    Swal.fire({
                        position: 'top-end',
                        icon: 'error',
                        title: data.message,
                        showConfirmButton: false,
                        timer: 5000,
                        toast: true
                    });
                }
            });
            return data;
        }
        /* Get Leader Lists */
        function getLeader(data) {
            $.ajaxSetup({ headers: { 'csrftoken' : '{{ csrf_token() }}' } });
            var token = '{{ Session::token() }}';
            $.ajax({
                url: '{{ route('leader-share-line') }}',
                method: 'GET',
                _token: token,
                data: {},
                async: true,
                dataType: 'json',
                beforeSend: function() {
                    $('.leader-select').html('<option value="default_option" disabled selected>- Loading -</option>');
                },
                success:function(data) {
                    $('.leader-select').html(data.leader_lists);
                },
                error: function(data, xhr, status, error) {
                    Swal.fire({
                        position: 'top-end',
                        icon: 'error',
                        title: data.message,
                        showConfirmButton: false,
                        timer: 5000,
                        toast: true
                    });
                }
            });
            return data;
        }
        /* Get User Lists */
        function getUser(data) {
            $.ajaxSetup({ headers: { 'csrftoken' : '{{ csrf_token() }}' } });
            var token = '{{ Session::token() }}';
            $.ajax({
                url: '{{ route('user-share-line') }}',
                method: 'GET',
                _token: token,
                data: {},
                async: true,
                dataType: 'json',
                beforeSend: function() {
                    $('.user-select').html('<option value="default_option" disabled selected>- Loading -</option>');
                },
                success:function(data) {
                    $('.user-select').html(data.user_lists);
                },
                error: function(data, xhr, status, error) {
                    Swal.fire({
                        position: 'top-end',
                        icon: 'error',
                        title: data.message,
                        showConfirmButton: false,
                        timer: 5000,
                        toast: true
                    });
                }
            });
            return data;
        }
        /* Get Supervisor Lists */
        function getSupervisor(data) {
            $.ajaxSetup({ headers: { 'csrftoken' : '{{ csrf_token() }}' } });
            var token = '{{ Session::token() }}';
            $.ajax({
                url: '{{ route('supervisor-share-line') }}',
                method: 'GET',
                _token: token,
                data: {},
                async: true,
                dataType: 'json',
                beforeSend: function() {
                    $('.supervisor-select').html('<option value="default_option" disabled selected>- Loading -</option>');
                },
                success:function(data) {
                    $('.supervisor-select').html(data.supervisor_lists);
                },
                error: function(data, xhr, status, error) {
                    Swal.fire({
                        position: 'top-end',
                        icon: 'error',
                        title: data.message,
                        showConfirmButton: false,
                        timer: 5000,
                        toast: true
                    });
                }
            });
            return data;
        }
        $(document).ready(function() {
            $.ajaxSetup({ headers: { 'csrftoken' : '{{ csrf_token() }}' } });
            var token = '{{ Session::token() }}';
            /* $("#search_label").change(function() {
                $(this).find("option:selected").each(function() {
                    if ($(this).attr("value") == "weight-1") {
                        $(".card-weight").not(".weight-2").hide();
                        $(".weight-1").show();
                    } else if ($(this).attr("value") == "weight-2") {
                        $(".card-weight").not(".weight-1").hide();
                        $(".weight-2").show();
                    }  else {
                        $(".card-weight").hide();
                    }
                });
            }).change(); */
            var table = $('.table').DataTable({
                autoWidth: true,
                processing: true,
                serverSide: true,
                ajax: '{{ route('all-share-line') }}',
                columns: [
                    // {data: 'id', name: 'share_lines.id', orderable:true, searchable:false},
                    {data: 'label', name: 'labels.label', orderable:true, searchable:true},
                    {data: 'line', name: 'share_lines.line', orderable:true, searchable:true},
                    {data: 'leader', name: 'user_leader', orderable:true, searchable:true},
                    {data: 'shift', name: 'share_lines.shift', orderable:true, searchable:true},
                    {data: 'supervisor', name: 'user_supervisor', orderable:true, searchable:true},
                    {data: 'keterangan', name: 'created_by', orderable:true, searchable:false},
                    {data: 'sorting', name: 'sorting', orderable:false, searchable:false},
                    //{data: 'action', name: 'action', orderable:false, searchable:false}
                ]
            });
            /* Sack Select Reload */
            $('.label-select').on('click', function() { getLabel(); });
            /* $('.leader-select').on('click', function() { getLeader(); });
            $('.user-select').on('click', function() { getUser(); });
            $('.supervisor-select').on('click', function() { getSupervisor(); }); */
            $('.label-select').on('change', function() {
                $('.label-select').attr('disabled','disabled');
                getNetGross();
            });
            $('.reset-label').on('click', function() {
                getLabel();
                $('.total-net').html(0);
                $('.total-gross').html(0);
                $('.label-select').removeAttr('disabled','disabled');
            });
            $(document).on('click', '.button-save', function() {
                var id = $('.label-select').val();
                var line = $('input:radio[name=fv-sex]:checked').val();
                var id_leader = $('.leader-select').val();
                var id_user_line = $('.user-select').val();
                var id_supervisor = $('.supervisor-select').val();
                var shift = $('input:radio[name=fv-sex2]:checked').val();
                $.ajax({
                    url: '{{ route('tambah-share-line') }}',
                    method: 'GET',
                    _token: token,
                    data: {
                        id : id,
                        line : line,
                        id_leader : id_leader,
                        id_user_line : id_user_line,
                        id_supervisor : id_supervisor,
                        shift : shift
                    },
                    async: true,
                    dataType: 'json',
                    beforeSend: function() {},
                    success:function(data) {
                        if(data.code == 0) {
                            $('.table').DataTable().ajax.reload(null, false);
                            Swal.fire({
                                position: 'top-end',
                                icon: 'error',
                                title: data.message,
                                showConfirmButton: false,
                                timer: 5000,
                                toast: true
                            });
                        } else if(data.code == 1) {
                            $('.table').DataTable().ajax.reload(null, false);
                            reloadCountShareLine();
                            getLabel();
                            $('.total-net').html(0);
                            $('.total-gross').html(0);
                            $('.label-select').removeAttr('disabled','disabled');
                            $('.button-close-modal').trigger('click');
                            Swal.fire({
                                position: 'top-end',
                                icon: 'success',
                                title: data.message,
                                showConfirmButton: false,
                                timer: 5000,
                                toast: true
                            });
                        }
                    },
                    error: function(data, xhr, status, error) {
                        Swal.fire({
                            position: 'top-end',
                            icon: 'error',
                            title: data.message,
                            showConfirmButton: false,
                            timer: 5000,
                            toast: true
                        });
                    }
                });
            });
        });
    </script>
@endsection
