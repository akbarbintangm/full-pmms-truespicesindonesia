@extends('layouts.app')

@section('title-page')
    UV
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
    active current-page
@endsection
@section('produksi-trasfer-data-menu-item')
@endsection
@section('cracking-data-menu-item')
    has-sub active current-page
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
                                        <h3 class="nk-block-title page-title">
                                            {{-- <a href="#"> --}}
                                            <a style="cursor: pointer;" onclick="history.back()">
                                                <em class="icon ni ni-chevron-left-c mr-3"></em>
                                            </a>
                                            {{-- </a> --}}
                                            UV
                                        </h3>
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
                                                <!-- With Footer Header -->
                                                <div class="card card-bordered">
                                                    <div
                                                        class="card-header border-bottom text-primary bg-white font-weight-bold">
                                                        <em class="icon ni ni-scan mr-2"></em>{{ $dataUltraviolet->label }}
                                                    </div>
                                                    <div class="card-body">
                                                        <div class="row">
                                                            <div class="col-xl-6">
                                                                <h5 class="card-title">
                                                                    {{ $dataUltraviolet->kode_bahan_baku }} -
                                                                    {{ $dataUltraviolet->nama_bahan_baku }}</h5>
                                                                <p class="card-text"><em
                                                                        class="icon ni ni-user-alt mr-2"></em>{{ $dataUltraviolet->kode_supplier }}
                                                                    - {{ $dataUltraviolet->nama_supplier }}
                                                                </p>
                                                            </div>
                                                            <div class="col-xl-6 text-right">
                                                                <h5 class="card-title">Total Karung :
                                                                    <b class="total-sack">
                                                                        @if (empty($countTotalUltraviolet))
                                                                            0
                                                                        @else
                                                                            {{ $countTotalUltraviolet }}
                                                                        @endif
                                                                    </b>
                                                                    Bag
                                                                </h5>
                                                            </div>
                                                        </div>
                                                        <div class=" my-3">
                                                            <div class="row g-4">
                                                                <div class="col-xl-6">
                                                                    <div
                                                                        class="nk-order-ovwg-data border-lighter rounded-lg">
                                                                        <div class="amount text-dark">
                                                                            <b class="total-finish">
                                                                                @if (empty($sumTotalFinishUltraviolet))
                                                                                    0
                                                                                @else
                                                                                    {{ $sumTotalFinishUltraviolet }}
                                                                                @endif
                                                                            </b>
                                                                            <small class="currenct currency-usd">Kg</small>
                                                                        </div>
                                                                        <div class="title">
                                                                            <em
                                                                                class="icon ni ni-archive text-success"></em>
                                                                            Total Berat Finish Goods
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="col-xl-6">
                                                                    <div
                                                                        class="nk-order-ovwg-data  border-lighter rounded-lg">
                                                                        <div class="amount text-dark">
                                                                            <b class="total-reject">
                                                                                @if (empty($sumTotalRejectUltraviolet))
                                                                                    0
                                                                                @else
                                                                                    {{ $sumTotalRejectUltraviolet }}
                                                                                @endif
                                                                            </b>
                                                                            <small class="currenct currency-usd">Kg</small>
                                                                        </div>
                                                                        <div class="title"><em
                                                                                class="icon ni ni-unarchive text-danger"></em>Total
                                                                            Berat Reject</div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div><!-- .col -->
                                                    </div>
                                                    <div class="card-footer border-top text-muted">
                                                        <div class="row">
                                                            <div class="col-xl-4">
                                                                <p class="form-label"></p>
                                                            </div>
                                                            <div class="col-xl-8">
                                                                <p class="card-text text-right">
                                                                    <em
                                                                        class="icon ni ni-user-alt mr-2"></em>{{ $dataUltraviolet->created_by }}<br><em
                                                                        class="icon ni ni-calendar mr-2"></em>{{ date('l, d F Y H:i:s', strtotime($dataUltraviolet->created_at)) }}
                                                                </p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>{{-- .nk-ecwg --}}
                                        </div>{{-- .card --}}
                                    </div>{{-- .col --}}
                                    <div class="col-xxl-12">
                                        {{-- <div class="nk-block nk-block-lg"> --}}
                                        <div class="card card-preview">
                                            <div class="card-inner">
                                                <button type="button"
                                                    class="save-all-row btn btn-secondary mb-4 text-right float-lg-right">
                                                    <em class="icon ni ni-masonry"></em>
                                                    <span>WIP Produksi</span>
                                                </button>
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
                                                        <button type="button"
                                                            class="print-all-finish btn mx-2 btn-success mb-4 text-right float-lg-right">
                                                            <em class="icon ni ni-printer"></em>
                                                            <span>Print Label (Y)</span>
                                                        </button>
                                                        <div class="table-responsive-xl">
                                                            <table class="display table w-100 table-finish">
                                                                <thead>
                                                                    <tr>
                                                                        <th>
                                                                            <div
                                                                                class="custom-control custom-control-sm custom-checkbox">
                                                                                <input type="checkbox"
                                                                                    class="custom-control-input finish-check-all form-control"
                                                                                    id="finish-check-all">
                                                                                <label class="custom-control-label"
                                                                                    for="finish-check-all"></label>
                                                                            </div>
                                                                        </th>
                                                                        <th>No. Sak</th>
                                                                        <th>Barcode</th>
                                                                        {{-- Berat Bruto Setelah Cracking input field read only --}}
                                                                        <th>Berat Netto (Sortir)</th>
                                                                        {{-- Berat Keranjang input field type=text --}}
                                                                        <th>Berat Keranjang (Kg)</th>
                                                                        <th>Berat Bruto (Kg)</th>
                                                                        <th>Berat Netto (Kg)</th>
                                                                        <th>Status</th>
                                                                        <th>Simpan</th>
                                                                        <th>Aksi</th>
                                                                    </tr>
                                                                </thead>
                                                                <tbody class="table-body"></tbody>
                                                            </table>
                                                        </div>
                                                    </div>
                                                    <div class="tab-pane" id="tab-reject">
                                                        <button type="button"
                                                            class="print-all-reject btn mx-2 btn-danger mb-4 text-right float-lg-right">
                                                            <em class="icon ni ni-printer"></em>
                                                            <span>Print Label (Z)</span>
                                                        </button>
                                                        <div class="table-responsive-xl">
                                                            <table class="display table w-100 table-reject">
                                                                <thead>
                                                                    <tr>
                                                                        <th>
                                                                            <div
                                                                                class="custom-control custom-control-sm custom-checkbox">
                                                                                <input type="checkbox"
                                                                                    class="custom-control-input reject-check-all form-control"
                                                                                    id="reject-check-all">
                                                                                <label class="custom-control-label"
                                                                                    for="reject-check-all"></label>
                                                                            </div>
                                                                        </th>
                                                                        <th>No. Sak</th>
                                                                        <th>Barcode</th>
                                                                        {{-- Berat Bruto Setelah Cracking input field read only --}}
                                                                        <th>Berat Netto (Sortir)</th>
                                                                        {{-- Berat Keranjang input field type=text --}}
                                                                        <th>Berat Keranjang (Kg)</th>
                                                                        <th>Berat Bruto (Kg)</th>
                                                                        <th>Berat Netto (Kg)</th>
                                                                        <th>Status</th>
                                                                        <th>Simpan</th>
                                                                        <th>Aksi</th>
                                                                    </tr>
                                                                </thead>
                                                                <tbody class="table-body"></tbody>
                                                            </table>
                                                        </div>
                                                    </div>
                                                </div>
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
@endsection

@section('script')
    <script src="https://cdn.datatables.net/1.12.1/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.12.1/js/dataTables.bootstrap4.min.js"></script>
    <script>
        function reloadCountUltraviolet(data) {
            $.ajaxSetup({
                headers: {
                    'csrftoken': '{{ csrf_token() }}'
                }
            });
            var token = '{{ Session::token() }}';
            $.ajax({
                url: '{{ route('count-ultraviolet', ['id' => $dataShareLine->id, 'idp' => $dataUltraviolet->id, 'idl' => $dataUltraviolet->id_label]) }}',
                method: 'GET',
                _token: token,
                data: {},
                async: true,
                dataType: 'json',
                beforeSend: function() {
                    $('.total-sack').html();
                },
                success: function(data) {
                    $('.total-sack').html(data.count);
                },
                error: function(data, xhr, status, error) {
                    errorMessageToast();
                    //error.play();
                    //clearconsole();
                }
            });
            return data;
        }

        function reloadSumFinishUltraviolet(data) {
            $.ajaxSetup({
                headers: {
                    'csrftoken': '{{ csrf_token() }}'
                }
            });
            var token = '{{ Session::token() }}';
            $.ajax({
                url: '{{ route('finish-ultraviolet', ['id' => $dataShareLine->id, 'idp' => $dataUltraviolet->id, 'idl' => $dataUltraviolet->id_label]) }}',
                method: 'GET',
                _token: token,
                data: {},
                async: true,
                dataType: 'json',
                beforeSend: function() {
                    $('.total-finish').html();
                },
                success: function(data) {
                    $('.total-finish').html(data.count);
                },
                error: function(data, xhr, status, error) {
                    errorMessageToast();
                    //error.play();
                    //clearconsole();
                }
            });
            return data;
        }

        function reloadSumRejectUltraviolet(data) {
            $.ajaxSetup({
                headers: {
                    'csrftoken': '{{ csrf_token() }}'
                }
            });
            var token = '{{ Session::token() }}';
            $.ajax({
                url: '{{ route('reject-ultraviolet', ['id' => $dataShareLine->id, 'idp' => $dataUltraviolet->id, 'idl' => $dataUltraviolet->id_label]) }}',
                method: 'GET',
                _token: token,
                data: {},
                async: true,
                dataType: 'json',
                beforeSend: function() {
                    $('.total-reject').html();
                },
                success: function(data) {
                    $('.total-reject').html(data.count);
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
            var popupWindow = null;
            $('.print-all-finish').attr('disabled', 'disabled');
            $('.print-all-reject').attr('disabled', 'disabled');
            var table_finish = $('.table-finish').DataTable({
                autoWidth: true,
                processing: true,
                serverSide: true,
                ajax: '{{ route('all-finish-ultraviolet', ['id' => $dataShareLine->id, 'idp' => $dataUltraviolet->id, 'idl' => $dataUltraviolet->id_label]) }}',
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
                        data: 'berat_netto_sorting',
                        name: 'ultraviolets.berat_netto_sorting',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'berat_keranjang_ultraviolet',
                        name: 'ultraviolets.berat_keranjang_ultraviolet',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'berat_bruto_ultraviolet',
                        name: 'ultraviolets.berat_bruto_ultraviolet',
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
                    },
                    {
                        data: 'save',
                        name: 'save',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'reset',
                        name: 'reset',
                        orderable: false,
                        searchable: false
                    }
                ]
            });
            var table_reject = $('.table-reject').DataTable({
                autoWidth: true,
                processing: true,
                serverSide: true,
                ajax: '{{ route('all-reject-ultraviolet', ['id' => $dataShareLine->id, 'idp' => $dataUltraviolet->id, 'idl' => $dataUltraviolet->id_label]) }}',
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
                        data: 'berat_netto_sorting',
                        name: 'ultraviolets.berat_netto_sorting',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'berat_keranjang_ultraviolet',
                        name: 'ultraviolets.berat_keranjang_ultraviolet',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'berat_bruto_ultraviolet',
                        name: 'ultraviolets.berat_bruto_ultraviolet',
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
                    },
                    {
                        data: 'save',
                        name: 'save',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'reset',
                        name: 'reset',
                        orderable: false,
                        searchable: false
                    }
                ]
            });
            $(document).on('click', '.tab-finish-toggler', function() {
                $('.table-finish').DataTable().ajax.reload(null, false);
                $('.table-reject').DataTable().ajax.reload(null, false);
                reloadCountUltraviolet();
                reloadSumFinishUltraviolet();
                reloadSumRejectUltraviolet();
                $('.finish-check-all').prop('checked', false);
                $('.reject-check-all').prop('checked', false);
            });
            $(document).on('click', '.tab-reject-toggler', function() {
                $('.table-finish').DataTable().ajax.reload(null, false);
                $('.table-reject').DataTable().ajax.reload(null, false);
                reloadCountUltraviolet();
                reloadSumFinishUltraviolet();
                reloadSumRejectUltraviolet();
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
            $(document).on('click', '.print-all-finish', function() {
                var checksackdata = [];
                $('.checker:checked').each(function(e) {
                    checksackdata.push($(this).data('idx'));
                });
                var url_print_all =
                    "{{ route('print-finish-ultraviolet', ['id' => $dataShareLine->id, 'idp' => $dataUltraviolet->id, 'idl' => $dataUltraviolet->id_label, ':data']) }}";
                separator = '-';
                var new_checksackdata = checksackdata.join(separator);
                url_print_all = url_print_all.replace(':data', new_checksackdata);
                centeredPopup(url_print_all, 'myWindow', '1024', '600', 'yes');
                reloadCountUltraviolet();
                reloadSumFinishUltraviolet();
                reloadSumRejectUltraviolet();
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
            $(document).on('click', '.print-all-reject', function() {
                var checksackdata = [];
                $('.checker:checked').each(function(e) {
                    checksackdata.push($(this).data('idx'));
                });
                var url_print_all =
                    "{{ route('print-reject-ultraviolet', ['id' => $dataShareLine->id, 'idp' => $dataUltraviolet->id, 'idl' => $dataUltraviolet->id_label, ':data']) }}";
                separator = '-';
                var new_checksackdata = checksackdata.join(separator);
                url_print_all = url_print_all.replace(':data', new_checksackdata);
                centeredPopup(url_print_all, 'myWindow', '1024', '600', 'yes');
                reloadCountUltraviolet();
                reloadSumFinishUltraviolet();
                reloadSumRejectUltraviolet();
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
            $(document).on('input', '.input-control', function() {
                var idx = $(this).data('idx');
                var idxmax = 0;
                $(".table tr td input[data-idx]").each(function() {
                    var value = $(this).attr("data-idx");
                    idxmax = idxmax < value ? value : idxmax;
                });
                /* Finish */
                var finish_berat_netto_sorting = parseFloat($('#finish-berat-netto-sorting-' + idx)
                .val()) || 0;
                var finish_berat_bruto = parseFloat($('#finish-berat-bruto-ultraviolet-' + idx).val()) || 0;
                var finish_berat_timbangan = parseFloat($('#finish-berat-keranjang-ultraviolet-' + idx)
                .val()) || 0;
                var finish_berat_netto = parseFloat($('#finish-berat-netto-ultraviolet-' + idx).val()) || 0;
                total_netto_finish = finish_berat_bruto - finish_berat_timbangan;
                $('#finish-berat-netto-ultraviolet-' + idx).val(total_netto_finish);
                $('#finish-berat-bruto-ultraviolet-' + idx).on('click', function() {
                    $(this).select().val('');
                }).on('change', function() {
                    $('#finish-berat-netto-ultraviolet-' + idx).val(total_netto_finish);
                }).on('keyup', function() {
                    let inputStart, inputStop;
                    $('#finish-berat-bruto-ultraviolet-' + idx)[0].onpaste = e => e
                .preventDefault();
                    var lastInput;
                    let checkValidity = () => {
                        if ($('#finish-berat-bruto-ultraviolet-' + idx).val().length < 1) {
                            $('#finish-berat-bruto-ultraviolet-' + idx).val('');
                        } else {}
                        timeout = false;
                    }
                    let timeout = false;
                    $('#finish-berat-bruto-ultraviolet-' + idx).keypress(function(e) {
                        if (performance.now() - lastInput > 50) {
                            $('#finish-berat-bruto-ultraviolet-' + idx).val('');
                        }
                        lastInput = performance.now();
                        if (!timeout) {
                            timeout = setTimeout(checkValidity, 50);
                        }
                    });
                    $('#finish-berat-netto-ultraviolet-' + idx).val(total_netto_finish);
                    /* if (($('#finish-berat-bruto-ultraviolet-' + idx).val() == 0)) {
                        $('#finish-print-button-' + idx).addClass('disabled').attr('disabled', 'disabled').html('<em class="icon ni ni-printer-fill"></em>');
                    } else {
                        $('#finish-print-button-' + idx).removeClass('disabled').removeAttr('disabled','disabled').html('<em class="icon ni ni-printer-fill"></em>');
                    } */
                    $('#finish-print-button-' + idx).removeClass('disabled').removeAttr('disabled',
                        'disabled').html('<em class="icon ni ni-printer-fill"></em>');
                });
                /* Reject */
                var reject_berat_netto_sorting = parseFloat($('#reject-berat-netto-sorting-' + idx)
                .val()) || 0;
                var reject_berat_bruto = parseFloat($('#reject-berat-bruto-ultraviolet-' + idx).val()) || 0;
                var reject_berat_timbangan = parseFloat($('#reject-berat-keranjang-ultraviolet-' + idx)
                .val()) || 0;
                var reject_berat_netto = parseFloat($('#reject-berat-netto-ultraviolet-' + idx).val()) || 0;
                total_netto_reject = reject_berat_bruto - reject_berat_timbangan;
                $('#reject-berat-netto-ultraviolet-' + idx).val(total_netto_reject);
                $('#reject-berat-bruto-ultraviolet-' + idx).on('click', function() {
                    $(this).select().val('');
                }).on('change', function() {
                    $('#reject-berat-netto-ultraviolet-' + idx).val(total_netto_reject);
                }).on('keyup', function() {
                    let inputStart, inputStop;
                    $('#reject-berat-bruto-ultraviolet-' + idx)[0].onpaste = e => e
                .preventDefault();
                    var lastInput;
                    let checkValidity = () => {
                        if ($('#reject-berat-bruto-ultraviolet-' + idx).val().length < 1) {
                            $('#reject-berat-bruto-ultraviolet-' + idx).val('');
                        } else {}
                        timeout = false;
                    }
                    let timeout = false;
                    $('#reject-berat-bruto-ultraviolet-' + idx).keypress(function(e) {
                        if (performance.now() - lastInput > 50) {
                            $('#reject-berat-bruto-ultraviolet-' + idx).val('');
                        }
                        lastInput = performance.now();
                        if (!timeout) {
                            timeout = setTimeout(checkValidity, 50);
                        }
                    });
                    $('#reject-berat-netto-ultraviolet-' + idx).val(total_netto_reject);
                    /* if (($('#reject-berat-bruto-ultraviolet-' + idx).val() == 0)) {
                        $('#reject-print-button-' + idx).addClass('disabled').attr('disabled', 'disabled').html('<em class="icon ni ni-printer-fill"></em>');
                    } else {
                        $('#reject-print-button-' + idx).removeClass('disabled').removeAttr('disabled','disabled').html('<em class="icon ni ni-printer-fill"></em>');
                    } */
                    $('#reject-print-button-' + idx).removeClass('disabled').removeAttr('disabled',
                        'disabled').html('<em class="icon ni ni-printer-fill"></em>');
                });
            });
            $(document).on('click', '.printed', function() {
                var sid = $(this).closest('tr').find('#loop-delete').val();
                var zid = $(this).closest('tr').find('#zid').val();
                var berat_netto_sorting = $(this).closest('tr').find('.berat-netto-sorting').val();
                var berat_bruto_ultraviolet = $(this).closest('tr').find('.berat-bruto-ultraviolet').val();
                var berat_keranjang_ultraviolet = $(this).closest('tr').find('.berat-keranjang-ultraviolet')
                    .val();
                var berat_netto_ultraviolet = $(this).closest('tr').find('.berat-netto-ultraviolet').val();
                var url_save =
                    '{{ route('tambah-ultraviolet', ['id' => $dataShareLine->id, 'idp' => $dataUltraviolet->id, 'idl' => $dataUltraviolet->id_label, ':sid', ':zid']) }}';
                url_save = url_save.replace(':sid', sid);
                url_save = url_save.replace(':zid', zid);
                $.ajax({
                    url: url_save,
                    type: 'GET',
                    enctype: 'multipart/form-data',
                    data: {
                        berat_netto_sorting: berat_netto_sorting,
                        berat_bruto_ultraviolet: berat_bruto_ultraviolet,
                        berat_keranjang_ultraviolet: berat_keranjang_ultraviolet,
                        berat_netto_ultraviolet: berat_netto_ultraviolet,
                    },
                    dataType: 'json',
                    async: false,
                    beforeSend: function() {},
                    success: function(data) {
                        if (data.code == 0) {
                            $('.table-finish').DataTable().ajax.reload(null, false);
                            $('.table-reject').DataTable().ajax.reload(null, false);
                            reloadCountUltraviolet();
                            reloadSumFinishUltraviolet();
                            reloadSumRejectUltraviolet();
                            Swal.fire({
                                position: 'top-end',
                                icon: 'error',
                                title: data.message,
                                showConfirmButton: false,
                                timer: 3000,
                                toast: true
                            });
                            //error.play();
                            //clearconsole();
                        } else if (data.code == 1) {
                            $('.table-finish').DataTable().ajax.reload(null, false);
                            $('.table-reject').DataTable().ajax.reload(null, false);
                            reloadCountUltraviolet();
                            reloadSumFinishUltraviolet();
                            reloadSumRejectUltraviolet();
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
                $(this).closest('.printed').html('<em class="icon ni ni-check"></em>');
                $(this).closest('.berat-bruto-ultraviolet').attr('readonly', 'readonly');
                $(this).closest('.berat-keranjang-ultraviolet').attr('readonly', 'readonly');
                $(this).closest('.printed').html('<em class="icon ni ni-check"></em>');
                if ($(this).closest('.printed').html() == '<em class="icon ni ni-printer-fill"></em>') {
                    $('.save-all-row').attr('disabled', 'disabled').attr('title',
                        'Anda harus mengisi dan print beberapa label terlebih dahulu');
                } else {
                    $('.save-all-row').removeAttr('disabled', 'disabled').removeAttr('title',
                        'Anda harus mengisi dan print beberapa label terlebih dahulu');
                }
            });
            $(document).on('click', '.reset-selected-row', function() {
                var sid = $(this).closest('tr').find('#loop-delete').val();
                var zid = $(this).closest('tr').find('#zid').val();
                var url_delete =
                    '{{ route('hapus-ultraviolet', ['id' => $dataShareLine->id, 'idp' => $dataUltraviolet->id, 'idl' => $dataUltraviolet->id_label, ':sid', ':zid']) }}';
                url_delete = url_delete.replace(':sid', sid);
                url_delete = url_delete.replace(':zid', zid);
                $.ajax({
                    url: url_delete,
                    type: 'GET',
                    enctype: 'multipart/form-data',
                    data: {
                        no_bagian: sid,
                        id: zid
                    },
                    dataType: 'json',
                    async: false,
                    beforeSend: function() {},
                    success: function(data) {
                        if (data.code == 0) {
                            $('.table-finish').DataTable().ajax.reload(null, false);
                            $('.table-reject').DataTable().ajax.reload(null, false);
                            reloadCountUltraviolet();
                            reloadSumFinishUltraviolet();
                            reloadSumRejectUltraviolet();
                            Swal.fire({
                                position: 'top-end',
                                icon: 'success',
                                title: data.message,
                                showConfirmButton: false,
                                timer: 3000,
                                toast: true
                            });
                            //error.play();
                            //clearconsole();
                        } else if (data.code == 1) {
                            $('.table-finish').DataTable().ajax.reload(null, false);
                            $('.table-reject').DataTable().ajax.reload(null, false);
                            reloadCountUltraviolet();
                            reloadSumFinishUltraviolet();
                            reloadSumRejectUltraviolet();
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
            $(document).on('click', '.save-all-row', function() {
                var url_save_all = '{{ route('wip-produksi') }}';
                window.location.href = url_save_all;
            });
        });
    </script>
@endsection
