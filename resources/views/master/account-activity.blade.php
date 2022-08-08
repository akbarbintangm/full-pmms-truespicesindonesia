@extends('layouts.app')

@section('title-page')
    Account Activity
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
                            <div class="nk-block">
                                <div class="card card-bordered">
                                    <div class="card-aside-wrap">
                                        <div class="card-inner card-inner-lg">
                                            <div class="nk-block-head nk-block-head-lg">
                                                <div class="nk-block-between">
                                                    <div class="nk-block-head-content">
                                                        <h4 class="nk-block-title">Account Activity</h4>
                                                        <div class="nk-block-des">
                                                            <p>Monitoring every activity on this website</p>
                                                        </div>
                                                    </div>
                                                    <div class="nk-block-head-content align-self-start d-lg-none">
                                                        <a href="#" class="toggle btn btn-icon btn-trigger mt-n1"
                                                            data-target="userAside"><em
                                                                class="icon ni ni-menu-alt-r"></em></a>
                                                    </div>
                                                </div>
                                            </div><!-- .nk-block-head -->
                                            <div class="nk-block">
                                                <div class="card card-preview">
                                                    <div class="card-inner">
                                                        <ul class="nav nav-tabs">
                                                            <li class="nav-item">
                                                                <a class="nav-link active all_history" data-toggle="tab"
                                                                    href="#all_history">All</a>
                                                            </li>
                                                            <li class="nav-item">
                                                                <a class="nav-link today_history" data-toggle="tab"
                                                                    href="#today_history">Today</a>
                                                            </li>
                                                            <li class="nav-item">
                                                                <a class="nav-link weekly_history" data-toggle="tab"
                                                                    href="#weekly_history">Weekly</a>
                                                            </li>
                                                            <li class="nav-item">
                                                                <a class="nav-link monthly_history" data-toggle="tab"
                                                                    href="#monthly_history">Monthly</a>
                                                            </li>
                                                        </ul>
                                                        <div class="tab-content">
                                                            <div class="tab-pane table-responsive-lg active" id="all_history">
                                                                <table class="{{-- datatable-init --}} table w-100 table-all-activity">
                                                                    <thead>
                                                                        <tr>
                                                                            <th>Date & Time</th>
                                                                            <th>Activity</th>
                                                                        </tr>
                                                                    </thead>
                                                                    <tbody></tbody>
                                                                </table>
                                                            </div>
                                                            <div class="tab-pane table-responsive-lg" id="today_history">
                                                                <table class="{{-- datatable-init --}} table w-100 table-today-activity">
                                                                    <thead>
                                                                        <tr>
                                                                            <th>Date & Time</th>
                                                                            <th>Activity</th>
                                                                        </tr>
                                                                    </thead>
                                                                    <tbody></tbody>
                                                                </table>
                                                            </div>
                                                            <div class="tab-pane table-responsive-lg" id="weekly_history">
                                                                <table class="{{-- datatable-init --}} table w-100 table-weekly-activity">
                                                                    <thead>
                                                                        <tr>
                                                                            <th>Date & Time</th>
                                                                            <th>Activity</th>
                                                                        </tr>
                                                                    </thead>
                                                                    <tbody></tbody>
                                                                </table>
                                                            </div>
                                                            <div class="tab-pane table-responsive-lg" id="monthly_history">
                                                                <table class="{{-- datatable-init --}} table w-100 table-monthly-activity">
                                                                    <thead>
                                                                        <tr>
                                                                            <th>Date & Time</th>
                                                                            <th>Activity</th>
                                                                        </tr>
                                                                    </thead>
                                                                    <tbody></tbody>
                                                                </table>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div><!-- .card-preview -->
                                            </div><!-- .nk-block -->
                                        </div>
                                        <div class="card-aside card-aside-left user-aside toggle-slide toggle-slide-left toggle-break-lg"
                                            data-content="userAside" data-toggle-screen="lg" data-toggle-overlay="true">
                                            <div class="card-inner-group" data-simplebar>
                                                <div class="card-inner">
                                                    <div class="user-card">
                                                        <div class="user-avatar bg-primary">
                                                            <span>
                                                                {{ $firstName[0]."".$lastName[0] }}
                                                            </span>
                                                        </div>
                                                        <div class="user-info">
                                                            <span class="lead-text">{{ Auth::user()->name; }}</span>
                                                            <span class="sub-text">{{ Auth::user()->role; }}</span>
                                                        </div>
                                                    </div><!-- .user-card -->
                                                </div><!-- .card-inner -->
                                                <div class="card-inner p-0">
                                                    <ul class="link-list-menu">
                                                        <li><a href="{{ route('view-profile') }}"><em
                                                                    class="icon ni ni-user-fill-c"></em><span>Personal
                                                                    Infomation</span></a></li>
                                                        <li><a class="active" href="{{ route('account-activity') }}"><em
                                                                    class="icon ni ni-activity-round-fill"></em><span>Account
                                                                    Activity</span></a></li>
                                                    </ul>
                                                </div><!-- .card-inner -->
                                            </div><!-- .card-inner-group -->
                                        </div><!-- card-aside -->
                                    </div><!-- .card-aside-wrap -->
                                </div><!-- .card -->
                            </div><!-- .nk-block -->
                        </div>
                    </div>
                </div>
            </div>
            <!-- content @e -->
            {{-- content @e --}}
            {{-- footer @s --}}
            @include('layouts.footer')
            {{-- footer @e --}}
        </div>
        {{-- wrap @s --}}
    </div>
    {{-- main @e --}}
@endsection

@section('script')
    {{-- <script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.1/jquery.min.js"></script> --}}
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <script src="https://cdn.datatables.net/1.12.1/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.12.1/js/dataTables.bootstrap4.min.js"></script>
    <script>
    $(document).ready(function() {
        $.ajaxSetup({ headers: { 'csrftoken' : '{{ csrf_token() }}' } });
        var token = '{{ Session::token() }}';
        var all_histories_table = $('.table-all-activity').DataTable({
            autoWidth: true,
            processing: true,
            serverSide: true,
            ajax: "{{ route('all-account-activity') }}",
            columns: [
            {data: 'date', name: 'histories.created_at', orderable:true, searchable:false},
            {data: 'activity', name: 'histories.content_history', orderable:true, searchable:true}
            ]
        })/* .on('draw', function(){
        $('input[name="country_checkbox"]').each(function(){this.checked = false;});
        $('input[name="main_checkbox"]').prop('checked', false);
        $('button#deleteAllBtn').addClass('d-none');
        }) */;
        var today_histories_table = $('.table-today-activity').DataTable({
            autoWidth: true,
            processing: true,
            serverSide: true,
            ajax: "{{ route('today-account-activity') }}",
            columns: [
            {data: 'date', name: 'histories.created_at', orderable:true, searchable:false},
            {data: 'activity', name: 'histories.content_history', orderable:true, searchable:true}
            ]
        })/* .on('draw', function(){
        $('input[name="country_checkbox"]').each(function(){this.checked = false;});
        $('input[name="main_checkbox"]').prop('checked', false);
        $('button#deleteAllBtn').addClass('d-none');
        }) */;
        var weekly_histories_table = $('.table-weekly-activity').DataTable({
            autoWidth: true,
            processing: true,
            serverSide: true,
            ajax: "{{ route('weekly-account-activity') }}",
            columns: [
            {data: 'date', name: 'histories.created_at', orderable:true, searchable:false},
            {data: 'activity', name: 'histories.content_history', orderable:true, searchable:true}
            ]
        })/* .on('draw', function(){
        $('input[name="country_checkbox"]').each(function(){this.checked = false;});
        $('input[name="main_checkbox"]').prop('checked', false);
        $('button#deleteAllBtn').addClass('d-none');
        }) */;
        var monthly_histories_table = $('.table-monthly-activity').DataTable({
            autoWidth: true,
            processing: true,
            serverSide: true,
            ajax: "{{ route('monthly-account-activity') }}",
            columns: [
            {data: 'date', name: 'histories.created_at', orderable:true, searchable:false},
            {data: 'activity', name: 'histories.content_history', orderable:true, searchable:true}
            ]
        })/* .on('draw', function(){
        $('input[name="country_checkbox"]').each(function(){this.checked = false;});
        $('input[name="main_checkbox"]').prop('checked', false);
        $('button#deleteAllBtn').addClass('d-none');
        }) */;
    });
    $(document).on('click', 'nav-item', function() {
        $('.table-all-activity').DataTable().ajax.reload(null, false);
        $('.table-today-activity').DataTable().ajax.reload(null, false);
        $('.table-weekly-activity').DataTable().ajax.reload(null, false);
        $('.table-monthly-activity').DataTable().ajax.reload(null, false);
    })
    </script>
@endsection
