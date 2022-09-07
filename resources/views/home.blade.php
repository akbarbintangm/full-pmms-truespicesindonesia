@extends('layouts.app')

@section('title-page')
    Dashboard
@endsection

@section('body')
    ui-rounder npc-default has-sidebar
@endsection

@section('dashboard-menu-item')
    active current-page
@endsection
@section('dashboard-menu-content')
    menu-active
@endsection
@section('dashboard-menu')
    active
@endsection
@section('dashboard-primary-menu-item')
    active current-page
@endsection

@section('label-menu-item')
@endsection
@section('label-menu-content')
@endsection
@section('label-menu')
@endsection
@section('label-baku-menu-item')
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
@section('share-line-menu-item')
@endsection
@section('sortir-menu-item')
@endsection
@section('ultraviolet-menu-item')
@endsection

@section('wip-menu-item')
@endsection
@section('wip-menu-content')
@endsection
@section('wip-menu')
@endsection
@section('wip-data-menu-item')
@endsection

@section('bahan-baku-menu-item')
@endsection
@section('bahan-baku-menu-content')
@endsection
@section('bahan-baku-menu')
@endsection
@section('bahan-baku-data-menu-item')
@endsection
@section('berat-sak-data-menu-item')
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
                                        <h3 class="nk-block-title page-title">Dashboard</h3>
                                        <div class="nk-block-des text-soft">
                                            <p>Welcome to TruSpices</p>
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
                                                    {{-- <li class="nk-block-tools-opt"><a href="#" class="btn btn-primary"><em class="icon ni ni-plus-c"></em><span>Reports</span></a>
                                                    </li> --}}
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
                                    <div class="col-xl-12">
                                        <div class="container">
                                            <h4 class="mb-2">Incoming Bahan Baku</h4>
                                            <div id="owl-demo" class="owl-carousel owl-theme">
                                                @if (empty($checkIncomingCarousel))
                                                    <div class="item">
                                                        <div class="img-box">
                                                            <div class="card card-bordered h-100">
                                                                <div class="card-inner">
                                                                    <div class="card-title-group pb-3 g-2">
                                                                        <div class="card-title card-title-sm mx-auto">
                                                                            <img src="{{ asset('lib/images/empty.svg') }}"
                                                                                class="img-fluid p-3" width="50" alt="">
                                                                            <h5 class="text-center">Belum Ada Aktivitas</h5>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                @else
                                                    @foreach ($incomingCarousel as $incomingCarousel)
                                                        <div class="item">
                                                            <div class="img-box">
                                                                <div class="card card-bordered h-100">
                                                                    <div class="card-inner">
                                                                        <div class="card-title-group pb-3 g-2">
                                                                            <div class="card-title card-title-sm">
                                                                                <h3>{{ $incomingCarousel->label }}</h3>
                                                                                <div class="row">
                                                                                    <span class="ml-3">
                                                                                        <h6><em
                                                                                                class="icon ni ni-bag mr-2"></em>
                                                                                            {{ $incomingCarousel->kode_bahan_baku }}
                                                                                            -
                                                                                            {{ $incomingCarousel->nama_bahan_baku }}
                                                                                        </h6>
                                                                                    </span>
                                                                                    <span class="mx-5">
                                                                                        <h6><em
                                                                                                class="icon ni ni-users mr-2"></em>
                                                                                            {{ $incomingCarousel->kode_supplier }}
                                                                                            -
                                                                                            {{ $incomingCarousel->nama_supplier }}
                                                                                        </h6>
                                                                                    </span>
                                                                                </div>
                                                                            </div>
                                                                            <div
                                                                                class="card-tools shrink-0 d-none d-sm-block">
                                                                                <ul
                                                                                    class="nav nav-switch-s2 nav-tabs bg-white">
                                                                                    <li class="nav-item">
                                                                                        <a class="nav-link">
                                                                                            {{ date('d F Y', strtotime($incomingCarousel->created_at)) }}
                                                                                            -
                                                                                            {{ date('d F Y', strtotime($incomingCarousel->created_at)) }}
                                                                                        </a>
                                                                                    </li>
                                                                                </ul>
                                                                            </div>
                                                                        </div>
                                                                        <div class="analytic-ov">
                                                                            <div
                                                                                class="analytic-data-group analytic-ov-group g-3">
                                                                                <div class="analytic-data analytic-ov-data">
                                                                                    <div class="title"><em
                                                                                            class="icon ni ni-archived mr-1"></em>Total
                                                                                        Karung</div>
                                                                                    <div class="amount">
                                                                                        {{ $incomingCarousel->total_karung }}
                                                                                        Karung</div>
                                                                                </div>
                                                                                <div class="analytic-data analytic-ov-data">
                                                                                    <div class="title"><em
                                                                                            class="icon ni ni-card-view mr-1"></em>Total
                                                                                        Berat Aktual</div>
                                                                                    <div class="amount">
                                                                                        {{ $incomingCarousel->total_aktual }}
                                                                                        Kg</div>
                                                                                </div>
                                                                                <div
                                                                                    class="analytic-data analytic-ov-data">
                                                                                    <div class="title"><em
                                                                                            class="icon ni ni-wallet-out mr-1"></em>Total
                                                                                        Sudah Ditransfer</div>
                                                                                    <div class="amount"><span
                                                                                            class="text-success">{{ $incomingCarousel->total_transfer }}</span>
                                                                                        Karung
                                                                                    </div>
                                                                                </div>
                                                                                <div
                                                                                    class="analytic-data analytic-ov-data">
                                                                                    <div class="title"><em
                                                                                            class="icon ni ni-wallet-in mr-1"></em>Total
                                                                                        Belum Ditransfer</div>
                                                                                    <div class="amount"><span
                                                                                            class="text-danger">{{ $incomingCarousel->total_belum_transfer }}</span>
                                                                                        Karung
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    @endforeach
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-xl-12">
                                        <div class="container">
                                            <h4 class="mb-2">Produktivitas</h4>
                                            <div id="owl-demo2" class="owl-carousel owl-theme">
                                                @if (empty($checkProductivityCarousel))
                                                    <div class="item">
                                                        <div class="img-box">
                                                            <div class="card card-bordered h-100">
                                                                <div class="card-inner">
                                                                    <div class="card-title-group pb-3 g-2">
                                                                        <div class="card-title card-title-sm mx-auto">
                                                                            <img src="{{ asset('lib/images/empty.svg') }}"
                                                                                class="img-fluid p-3" width="50" alt="">
                                                                            <h5 class="text-center">Belum Ada Aktivitas
                                                                            </h5>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                @else
                                                    @foreach ($productivityCarousel as $productivityCarousel)
                                                        <div class="item">
                                                            <div class="img-box">
                                                                <div class="card card-bordered h-100">
                                                                    <div class="card-inner">
                                                                        <div class="card-title-group pb-3 g-2">
                                                                            <div class="card-title card-title-sm">
                                                                                <h3>{{ $productivityCarousel->label }}</h3>
                                                                                <div class="row">
                                                                                    <span class="ml-3">
                                                                                        <h6><em
                                                                                                class="icon ni ni-bag mr-2"></em>
                                                                                            {{ $productivityCarousel->kode_bahan_baku }}
                                                                                            -
                                                                                            {{ $productivityCarousel->nama_bahan_baku }}
                                                                                        </h6>
                                                                                    </span>
                                                                                    <span class="mx-5">
                                                                                        <h6><em
                                                                                                class="icon ni ni-users mr-2"></em>
                                                                                            {{ $productivityCarousel->kode_supplier }}
                                                                                            -
                                                                                            {{ $productivityCarousel->nama_supplier }}
                                                                                        </h6>
                                                                                    </span>
                                                                                </div>
                                                                            </div>
                                                                            <div
                                                                                class="card-tools shrink-0 d-none d-sm-block">
                                                                                <ul
                                                                                    class="nav nav-switch-s2 nav-tabs bg-white">
                                                                                    <li class="nav-item">
                                                                                        <a class="nav-link">
                                                                                            {{ date('d F Y', strtotime($productivityCarousel->created_at)) }}
                                                                                            -
                                                                                            {{ date('d F Y', strtotime($productivityCarousel->created_at)) }}
                                                                                        </a>
                                                                                    </li>
                                                                                </ul>
                                                                            </div>
                                                                        </div>
                                                                        <div class="analytic-ov">
                                                                            <div
                                                                                class="analytic-data-group analytic-ov-group g-3">
                                                                                <div
                                                                                    class="analytic-data analytic-ov-data">
                                                                                    <div class="title"><em
                                                                                            class="icon ni ni-archived mr-1"></em>Total
                                                                                        Karung</div>
                                                                                    <div class="amount">
                                                                                        {{ $productivityCarousel->total_karung }}
                                                                                        Karung</div>
                                                                                </div>
                                                                                <div
                                                                                    class="analytic-data analytic-ov-data">
                                                                                    <div class="title"><em
                                                                                            class="icon ni ni-card-view mr-1"></em>Total
                                                                                        Berat Aktual</div>
                                                                                    <div class="amount">
                                                                                        {{ $productivityCarousel->total_aktual }}
                                                                                        Kg</div>
                                                                                </div>
                                                                                <div
                                                                                    class="analytic-data analytic-ov-data">
                                                                                    <div class="title"><em
                                                                                            class="icon ni ni-check-circle-cut mr-1"></em>Total
                                                                                        Berat Finish Goods (Y)</div>
                                                                                    <div class="amount"><span
                                                                                            class="text-success">{{ $productivityCarousel->total_finish }}</span>
                                                                                        Karung<span><button
                                                                                                class="view-productivity btn btn-primary btn-sm ml-2"
                                                                                                data-toggle="modal"
                                                                                                data-target="#view-table"
                                                                                                data-id="{{ $productivityCarousel->id }}"
                                                                                                data-id-production="{{ $productivityCarousel->id_production }}"
                                                                                                data-id-label="{{ $productivityCarousel->id_label }}"><em
                                                                                                    class="icon ni ni-search"></em></button></span>
                                                                                    </div>
                                                                                </div>
                                                                                <div
                                                                                    class="analytic-data analytic-ov-data">
                                                                                    <div class="title"><em
                                                                                            class="icon ni ni-na mr-1"></em>Total
                                                                                        Berat Reject (Z)</div>
                                                                                    <div class="amount"><span
                                                                                            class="text-danger">{{ $productivityCarousel->total_reject }}</span>
                                                                                        Karung
                                                                                        <span><button
                                                                                                class="view-productivity btn btn-primary btn-sm ml-2"
                                                                                                data-toggle="modal"
                                                                                                data-target="#view-table"
                                                                                                data-id="{{ $productivityCarousel->id }}"
                                                                                                data-id-production="{{ $productivityCarousel->id_production }}"
                                                                                                data-id-label="{{ $productivityCarousel->id_label }}"><em
                                                                                                    class="icon ni ni-search"></em></button></span>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    @endforeach
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-xxl-12">
                                        <div class="card card-preview">
                                            <div class="card-inner table-responsive-xl">
                                                <h5 class="mb-3">Produksi Hari Ini</h5>
                                                <table class="table table-production w-100">
                                                    <thead>
                                                        <tr>
                                                            <th>Label</th>
                                                            <th>Line</th>
                                                            <th>Team Leader</th>
                                                            <th>Shift</th>
                                                            <th>Supervisor</th>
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
    <div class="modal fade" id="view-table">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <button class="close close-button-modal" data-dismiss="modal" aria-label="Close"><em
                        class="icon ni ni-cross"></em></button>
                <div class="modal-header">
                    <h5 class="modal-title">Data Produktivitas Bahan Baku</h5>
                    </h5>
                </div>
                <div class="modal-body">
                    <div class="card card-preview">
                        <div class="card-inner">
                            <ul class="nav nav-tabs">
                                <li class="nav-item">
                                    <a class="nav-link active tab-finish-toggler" data-toggle="tab"
                                        href="#tab-finish">Finish Goods</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link tab-reject-toggler" data-toggle="tab"
                                        href="#tab-reject">Reject</a>
                                </li>
                            </ul>
                            <div class="tab-content">
                                <div class="tab-pane active" id="tab-finish">
                                    <div class="row">
                                        <div class="col text-right">
                                            <button type="button" class="print-all-finish btn mx-2 btn-success mb-4">
                                                <em class="icon ni ni-printer"></em>
                                                <span>Print Label (Y)</span>
                                            </button>
                                        </div>
                                    </div>
                                    <div class="table-responsive-xl">
                                        <table class="display table w-100 table-finish">
                                            <thead>
                                                <tr>
                                                    <th>
                                                        <div class="custom-control custom-control-sm custom-checkbox">
                                                            <input type="checkbox"
                                                                class="custom-control-input finish-check-all form-control"
                                                                id="finish-check-all">
                                                            <label class="custom-control-label"
                                                                for="finish-check-all"></label>
                                                        </div>
                                                    </th>
                                                    <th>No. Sak</th>
                                                    <th>Barcode</th>
                                                    <th>Berat Netto (Kg)</th>
                                                    <th>Status</th>
                                                </tr>
                                            </thead>
                                            <tbody class="table-body"></tbody>
                                        </table>
                                    </div>
                                </div>
                                <div class="tab-pane" id="tab-reject">
                                    <div class="row">
                                        <div class="col-lg text-right">
                                            <button type="button" class="print-all-reject btn mx-2 btn-danger mb-4">
                                                <em class="icon ni ni-printer"></em>
                                                <span>Print Label (Z)</span>
                                            </button>
                                        </div>
                                    </div>
                                    <div class="table-responsive-xl">
                                        <table class="display table w-100 table-reject">
                                            <thead>
                                                <tr>
                                                    <th>
                                                        <div class="custom-control custom-control-sm custom-checkbox">
                                                            <input type="checkbox"
                                                                class="custom-control-input reject-check-all form-control"
                                                                id="reject-check-all">
                                                            <label class="custom-control-label"
                                                                for="reject-check-all"></label>
                                                        </div>
                                                    </th>
                                                    <th>No. Sak</th>
                                                    <th>Barcode</th>
                                                    <th>Berat Netto (Kg)</th>
                                                    <th>Status</th>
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
                <div class="modal-footer bg-light">
                    <p class="text-left">&copy; 2019 TruSpice Indonesia. All Rights Reserved.</p>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('script')
    <script src="{{ asset('lib/js/dashlite-dashboard/charts/gd-default.min.js') }}"></script>
    <script src="{{ asset('lib/js/dashlite-dashboard/charts/chart-ecommerce.min.js?ver=2.9.1') }}"></script>
    <script src="https://cdn.datatables.net/1.12.1/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.12.1/js/dataTables.bootstrap4.min.js"></script>
    <script>
        $(document).ready(function() {
            $.ajaxSetup({
                headers: {
                    'csrftoken': '{{ csrf_token() }}'
                }
            });
            var token = '{{ Session::token() }}';
            var table = $('.table-production').DataTable({
                autoWidth: true,
                processing: true,
                serverSide: true,
                ajax: '{{ route('all-production-home') }}',
                columns: [{
                        data: 'label',
                        name: 'labels.label',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'line',
                        name: 'share_lines.line',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'leader',
                        name: 'user_leader',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'shift',
                        name: 'share_lines.shift',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'supervisor',
                        name: 'user_supervisor',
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
            /* var table_finish = $('.table-finish').DataTable({
                autoWidth: true,
                processing: true,
                serverSide: true,
                ajax: '{{ route('all-finish-uv-home', [':id', ':idp', ':idl']) }}',
                columns: [{
                        data: 'check',
                        name: 'check',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'no_bagian',
                        name: 'ultraviolets.no_bagian',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'label_detail',
                        name: 'label_details.label_detail',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'berat_netto_ultraviolet',
                        name: 'ultraviolets.berat_netto_ultraviolet',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'status',
                        name: 'ultraviolets.status',
                        orderable: true,
                        searchable: true
                    }
                ]
            }); */
            /* var table_reject = $('.table-reject').DataTable({
                autoWidth: true,
                processing: true,
                serverSide: true,
                ajax: '{{ route('all-reject-uv-home', [':id', ':idp', ':idl']) }}',
                columns: [{
                        data: 'check',
                        name: 'check',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'no_bagian',
                        name: 'ultraviolets.no_bagian',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'label_detail',
                        name: 'label_details.label_detail',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'berat_netto_ultraviolet',
                        name: 'ultraviolets.berat_netto_ultraviolet',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'status',
                        name: 'ultraviolets.status',
                        orderable: true,
                        searchable: true
                    }
                ]
            }); */
            $('.print-all-finish').attr('disabled', 'disabled');
            $('.print-all-reject').attr('disabled', 'disabled');
            $(document).on('click', '.view-productivity', function() {
                var id_share_line = $(this).data('id');
                var id_production = $(this).data('id-production');
                var id_label = $(this).data('id-label');
                var url_finish = '{{ route('all-finish-uv-home', [':id', ':idp', ':idl']) }}';
                url_finish = url_finish.replace(':id', id_share_line);
                url_finish = url_finish.replace(':idp', id_production);
                url_finish = url_finish.replace(':idl', id_label);
                var url_reject = '{{ route('all-reject-uv-home', [':id', ':idp', ':idl']) }}';
                url_reject = url_reject.replace(':id', id_share_line);
                url_reject = url_reject.replace(':idp', id_production);
                url_reject = url_reject.replace(':idl', id_label);
                table_finish.ajax.url(url_finish).load();
                table_reject.ajax.url(url_reject).load();
                $(document).on('click', '.tab-finish-toggler', function(e) {
                    e.preventDefault();
                    table_finish.ajax.url(url_finish).load();
                    table_reject.ajax.url(url_reject).load();
                    $('.finish-check-all').prop('checked', false);
                    $('.reject-check-all').prop('checked', false);
                });
                $(document).on('click', '.tab-reject-toggler', function(e) {
                    e.preventDefault();
                    table_finish.ajax.url(url_finish).load();
                    table_reject.ajax.url(url_reject).load();
                    $('.finish-check-all').prop('checked', false);
                    $('.reject-check-all').prop('checked', false);
                });
                $('.table tbody').on('click', '.finish-checker', function() {
                    if ($(this).prop('checked') != true) {
                        $('.finish-check-all').prop('checked', false);
                    }
                    let all_checked = $('.table tbody .finish-checker:checked');
                    let status_print = (all_checked.length > 0);
                    $('.print-all-finish').prop('disabled', !status_print);
                });
                $(document).on('click', '.finish-check-all', function() {
                    var checkAll = $('.finish-check-all').prop('checked');
                    if (checkAll) {
                        $('.finish-checker').prop('checked', true);
                        $('.print-all-finish').removeAttr('disabled', 'disabled');
                    } else {
                        $('.finish-checker').prop('checked', false);
                        $('.print-all-finish').attr('disabled', 'disabled');
                    }
                });
                $('.table tbody').on('click', '.reject-checker', function() {
                    if ($(this).prop('checked') != true) {
                        $('.reject-check-all').prop('checked', false);
                    }
                    let all_checked = $('.table tbody .reject-checker:checked');
                    let status_print = (all_checked.length > 0);
                    $('.print-all-reject').prop('disabled', !status_print);
                });
                $(document).on('click', '.reject-check-all', function() {
                    var checkAll = $('.reject-check-all').prop('checked');
                    if (checkAll) {
                        $('.reject-checker').prop('checked', true);
                        $('.print-all-reject').removeAttr('disabled', 'disabled');
                    } else {
                        $('.reject-checker').prop('checked', false);
                        $('.print-all-reject').attr('disabled', 'disabled');
                    }
                });
                $(document).on('click', '.print-all-finish', function(e) {
                    e.preventDefault();
                    var checksackdata = [];
                    $('.checker:checked').each(function(e) {
                        checksackdata.push($(this).data('idx'));
                    });
                    separator = '-';
                    var new_checksackdata = checksackdata.join(separator);
                    var url_print_all =
                        '{{ route('store-print-finish-ultraviolet', [':id', ':idp', ':idl', ':data']) }}';
                    url_print_all = url_print_all.replace(':id', id_share_line);
                    url_print_all = url_print_all.replace(':idp', id_production);
                    url_print_all = url_print_all.replace(':idl', id_label);;
                    url_print_all = url_print_all.replace(':data', new_checksackdata);
                    centeredPopup(url_print_all, 'myWindow', '1024', '600', 'yes');
                    table_finish.ajax.url(url_finish).load();
                    table_reject.ajax.url(url_reject).load();
                    reloadDotsNotifications();
                    Swal.fire({
                        position: 'top-end',
                        icon: 'success',
                        title: 'Berhasil Print Beberapa Label',
                        showConfirmButton: false,
                        timer: 3000,
                        toast: true
                    });
                });
                $(document).on('click', '.print-all-reject', function(e) {
                    e.preventDefault();
                    var checksackdata = [];
                    $('.checker:checked').each(function(e) {
                        checksackdata.push($(this).data('idx'));
                    });
                    separator = '-';
                    var new_checksackdata = checksackdata.join(separator);
                    var url_print_all =
                        '{{ route('store-print-reject-ultraviolet', [':id', ':idp', ':idl', ':data']) }}';
                    url_print_all = url_print_all.replace(':id', id_share_line);
                    url_print_all = url_print_all.replace(':idp', id_production);
                    url_print_all = url_print_all.replace(':idl', id_label);;
                    url_print_all = url_print_all.replace(':data', new_checksackdata);
                    centeredPopup(url_print_all, 'myWindow', '1024', '600', 'yes');
                    table_finish.ajax.url(url_finish).load();
                    table_reject.ajax.url(url_reject).load();
                    reloadDotsNotifications();
                    Swal.fire({
                        position: 'top-end',
                        icon: 'success',
                        title: 'Berhasil Print Beberapa Label',
                        showConfirmButton: false,
                        timer: 3000,
                        toast: true
                    });
                });
            });
        });

        var Lowl = $("#owl-demo");
        Lowl.owlCarousel({
            items: 1, //10 items above 1000px browser width
            itemsDesktop: [1000, 2], //5 items between 1000px and 901px
            itemsDesktopSmall: [991, 2], // 3 items betweem 900px and 601px
            itemsTablet: [600, 2], //2 items between 600 and 0;
            //  itemsMobile : false , // itemsMobile disabled - inherit from itemsTablet option
            dots: true,
            stagePadding: Number, //stagePadding: 50,
            loop: false,
            margin: 30,
            pagination: true,
            margin: 15,
            nav: true,
            navText: [
                '<div class="customNavigation prev_next"><a class="prev text-left float-left"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-chevron-left"><polyline points="15 18 9 12 15 6"></polyline></svg></a></div>',
                '<div class="customNavigation prev_next"><a class="next text-right float-right"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-chevron-right"> <polyline points="9 18 15 12 9 6"></polyline> </svg> </a></div>'
            ],
        });
        var Lowl = $("#owl-demo2");
        Lowl.owlCarousel({
            items: 1, //10 items above 1000px browser width
            itemsDesktop: [1000, 2], //5 items between 1000px and 901px
            itemsDesktopSmall: [991, 2], // 3 items betweem 900px and 601px
            itemsTablet: [600, 2], //2 items between 600 and 0;
            //  itemsMobile : false , // itemsMobile disabled - inherit from itemsTablet option
            dots: true,
            stagePadding: Number, //stagePadding: 50,
            loop: false,
            margin: 30,
            pagination: true,
            margin: 15,
            nav: true,
            navText: [
                '<div class="customNavigation prev_next"><a class="prev text-left float-left"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-chevron-left"><polyline points="15 18 9 12 15 6"></polyline></svg></a></div>',
                '<div class="customNavigation prev_next"><a class="next text-right float-right"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-chevron-right"> <polyline points="9 18 15 12 9 6"></polyline> </svg> </a></div>'
            ],
        });
    </script>
@endsection
