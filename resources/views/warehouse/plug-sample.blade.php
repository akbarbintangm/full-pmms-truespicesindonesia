@extends('layouts.app')

@section('title-page')
    Sample QC
@endsection

@section('body')
    ui-rounder npc-default has-sidebar
@endsection

@section('wip-menu-item')
    active current-page
@endsection
@section('wip-menu-content')
    menu-active
@endsection
@section('wip-menu')
    active
@endsection
@section('wip-data-menu-item')
@endsection
@section('as-menu-item')
    active current-page
@endsection

@section('meta-link')
    <link href="https://cdn.datatables.net/1.12.1/css/dataTables.bootstrap4.min.css" rel="stylesheet">
@endsection

@section('content')
    @include('layouts.sidebar')
    <div class="nk-main">
        <div class="nk-wrap">
            @include('layouts.header')
            <div class="nk-content">
                <div class="container-fluid">
                    <div class="nk-content-inner">
                        <div class="nk-content-body">
                            <div class="nk-block-head nk-block-head-sm">
                                <div class="nk-block-between">
                                    <div class="nk-block-head-content">
                                        <h3 class="nk-block-title page-title">Data Sample QC</h3>
                                        <div class="nk-block-des text-soft">
                                        </div>
                                    </div>
                                    <div class="nk-block-head-content">
                                        <div class="toggle-wrap nk-block-tools-toggle">
                                            <a class="btn btn-icon btn-trigger toggle-expand mr-n1" data-target="pageMenu" href="#"><em class="icon ni ni-more-v"></em></a>
                                            <div class="toggle-expand-content" data-content="pageMenu">
                                                <ul class="nk-block-tools g-3">
                                                    <li>
                                                        <div class="drodown">
                                                            <a class="dropdown-toggle btn btn-white btn-dim btn-outline-light" data-toggle="dropdown" href="#"><em class="d-none d-sm-inline icon ni ni-calender-date"></em><span><span class="d-none d-md-inline">{{ date('l, d F Y') }}</span></a>
                                                        </div>
                                                    </li>
                                                    <li class="nk-block-tools-opt">
                                                        <button class="btn btn-primary" data-target="#modal-add" data-toggle="modal" type="button"><em class="icon ni ni-plus-c"></em><span>Buat
                                                                Form</span>
                                                        </button>
                                                    </li>
                                                    {{-- <li>
                                                        <div class="drodown">
                                                            <a class="dropdown-toggle btn btn-secondary text-white" data-toggle="dropdown"><em class="icon ni ni-printer mr-2">
                                                                </em>Export</a>
                                                            <div class="dropdown-menu">
                                                                <ul class="link-list-opt">
                                                                    <li><a data-target="#print-global" data-toggle="modal"><span>Global</span></a>
                                                                    </li>
                                                                    <li><a data-target="#print-summary" data-toggle="modal"><span>Summary</span></a>
                                                                    </li>
                                                                </ul>
                                                            </div>
                                                        </div>
                                                    </li> --}}
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="nk-block">
                                <div class="row g-gs">
                                    <div class="col-xxl-12 col-sm-12">
                                        <div class="card">
                                            <div class="nk-ecwg nk-ecwg6">
                                                <div class="card-inner">
                                                    <div class="card-title-group">
                                                        <div class="card-title">
                                                            <h6 class="title">Total Sample</h6>
                                                        </div>
                                                    </div>
                                                    <div class="data">
                                                        <div class="data-group">
                                                            <div class="amount count-total-sample">0</div>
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
                                                <ul class="nav nav-tabs">
                                                    <li class="nav-item">
                                                        <a class="nav-link active all tab-all" data-toggle="tab" href="#all">All</a>
                                                    </li>
                                                    <li class="nav-item">
                                                        <a class="nav-link today tab-today" data-toggle="tab" href="#today">Today</a>
                                                    </li>
                                                    <li class="nav-item">
                                                        <a class="nav-link yesterday tab-yesterday" data-toggle="tab" href="#yesterday">Yesterday</a>
                                                    </li>
                                                    <li class="nav-item">
                                                        <a class="nav-link weekly tab-weekly" data-toggle="tab" href="#weekly">Weekly</a>
                                                    </li>
                                                    <li class="nav-item">
                                                        <a class="nav-link monthly tab-monthly" data-toggle="tab" href="#monthly">Monthly</a>
                                                    </li>
                                                </ul>
                                                <div class="tab-content">
                                                    <div class="tab-pane table-responsive-lg active" id="all">
                                                        <table class="w-100 table-all table">
                                                            <thead>
                                                                <tr>
                                                                    <th>No.</th>
                                                                    <th>Shift</th>
                                                                    <th>Total Karung</th>
                                                                    <th>Keterangan</th>
                                                                    <th>Aksi</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody></tbody>
                                                        </table>
                                                    </div>
                                                    <div class="tab-pane table-responsive-lg" id="today">
                                                        <table class="w-100 table-today table">
                                                            <thead>
                                                                <tr>
                                                                    <th>No.</th>
                                                                    <th>Shift</th>
                                                                    <th>Total Karung</th>
                                                                    <th>Keterangan</th>
                                                                    <th>Aksi</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody></tbody>
                                                        </table>
                                                    </div>
                                                    <div class="tab-pane table-responsive-lg" id="yesterday">
                                                        <table class="w-100 table-yesterday table">
                                                            <thead>
                                                                <tr>
                                                                    <th>No.</th>
                                                                    <th>Shift</th>
                                                                    <th>Total Karung</th>
                                                                    <th>Keterangan</th>
                                                                    <th>Aksi</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody></tbody>
                                                        </table>
                                                    </div>
                                                    <div class="tab-pane table-responsive-lg" id="weekly">
                                                        <table class="w-100 table-weekly table">
                                                            <thead>
                                                                <tr>
                                                                    <th>No.</th>
                                                                    <th>Shift</th>
                                                                    <th>Total Karung</th>
                                                                    <th>Keterangan</th>
                                                                    <th>Aksi</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody></tbody>
                                                        </table>
                                                    </div>
                                                    <div class="tab-pane table-responsive-lg" id="monthly">
                                                        <table class="w-100 table-monthly table">
                                                            <thead>
                                                                <tr>
                                                                    <th>No.</th>
                                                                    <th>Shift</th>
                                                                    <th>Total Karung</th>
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
                </div>
            </div>
            @include('layouts.footer')
        </div>
    </div>
    <div class="modal fade" id="modal-add">
        <div class="modal-dialog modal-xl" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Buat Form</h5>
                    <button aria-label="Close" class="close button-close-modal" data-dismiss="modal">
                        <em class="icon ni ni-cross"></em>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        {{-- <div class="col-lg">
                            <div class="row">
                                <div class="col-lg">
                                    <label class="form-label">Ambil Sample dari Rapid Test</label>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Tgl. Sample QC</label>
                                <div class="form-control-wrap">
                                    <input class="date-sh-rapid-test date form-control date-picker" readonly type="text" value="{{ date('d/m/Y') }}">
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Label Rapid Test</label>
                                <div class="form-control-wrap">
                                    <select class="rapid-test-select label-sh-rapid-test form-control" data-search="on"></select>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Shift</label>
                                <div class="form-control-wrap">
                                    <select class="shift-select shift-sh-rapid-test form-control" data-search="on"></select>
                                </div>
                            </div>
                        </div> --}}
                        <div class="col-lg">
                            <div class="row">
                                <div class="col-lg">
                                    <label class="form-label">Ambil Sample dari Sisa Hasil</label>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Tgl. Sample QC</label>
                                <div class="form-control-wrap">
                                    <input class="date-sh date form-control date-picker" readonly type="text" value="{{ date('d/m/Y') }}">
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="form-label">No. PO / Label</label>
                                <div class="form-control-wrap">
                                    <select class="po-select label-sh form-control" data-search="on"></select>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Shift</label>
                                <div class="form-control-wrap">
                                    <select class="form-control shift-select shift-sh" data-search="on"></select>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg">
                            <div class="row">
                                <div class="col-lg">
                                    <label class="form-label">Ambil Sample dari Share Line</label>
                                </div>
                            </div>
                            <div class="form-group">
                                <div class="form-group">
                                    <label class="form-label">No. PO / Label</label>
                                    <div class="form-control-wrap">
                                        <select class="label-select label-share-line form-control" data-search="on"></select>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Shift</label>
                                    <div class="form-control-wrap">
                                        <select class="shift-select shift-share-line form-control" data-search="on"></select>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Supervisor</label>
                                    <div class="form-control-wrap">
                                        <select class="supervisor-select supervisor-share-line form-control" data-search="on"></select>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg">
                            <div class="row">
                                <div class="col-lg">
                                    <label class="form-label">Ambil Sample Manual Scan</label>
                                </div>
                            </div>
                            <div class="form-group">
                                <div class="form-group">
                                    <label class="form-label">Tgl. Sample QC</label>
                                    <div class="form-control-wrap">
                                        <input class="date-sample date form-control date-picker" type="text">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Shift</label>
                                    <div class="form-control-wrap">
                                        <select class="form-control shift-select shift-sample" data-search="on"></select>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="form-group mt-3 text-right">
                        <button class="button-reset-sample btn btn-lg btn-outline-dark" data-dismiss="modal" type="button">Batal</button>
                        <button class="button-reset-sample btn btn-lg btn-dark" type="reset">Reset</button>
                        <button class="button-save-sample btn btn-lg btn-primary" data-action="" type="submit">Simpan</button>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <p class="text-left">&copy; 2019 TruSpices Indonesia. All Rights Reserved.</p>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modal-edit">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Form</h5>
                    <button aria-label="Close" class="close button-close-modal" data-dismiss="modal">
                        <em class="icon ni ni-cross"></em>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="card card-bordered">
                        <div class="card-header border-bottom">Data Lama</div>
                        <div class="card-inner">
                            <div class="form-group row">
                                <div class="col-xl-6 col-sm-6">
                                    <label class="form-label">Tgl. Sample QC</label>
                                    <div class="form-control-wrap">
                                        <input class="old-id-sample d-none" hidden readonly type="number">
                                        <input class="old-date-sample form-control" readonly type="text">
                                    </div>
                                </div>
                                <div class="col-xl-6 col-sm-6">
                                    <label class="form-label">Shift</label>
                                    <div class="form-control-wrap">
                                        <div class="form-control-wrap">
                                            <input class="old-shift form-control" readonly type="text">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card card-bordered">
                        <div class="card-header border-bottom">Data Baru</div>
                        <div class="card-inner">
                            <div class="form-group row">
                                <div class="col-xl-6 col-sm-6">
                                    <label class="form-label">Tgl. Sample QC</label>
                                    <div class="form-control-wrap">
                                        <input class="edit-date-sample date form-control date-picker" type="text">
                                    </div>
                                </div>
                                <div class="col-xl-6 col-sm-6">
                                    <label class="form-label">Shift</label>
                                    <div class="form-control-wrap"></div>
                                    <select class="form-control shift-select edit-shift" data-search="on" name="shift">
                                        <option disabled selected value="default_option">- Pilih Shift -</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="dropdown-divider"></div>
                    <div class="form-group mt-3 text-right">
                        <button class="button-reset-metal-detector btn btn-lg btn-outline-dark" data-dismiss="modal" type="button">Batal</button>
                        <button class="button-reset-metal-detector btn btn-lg btn-dark" type="reset">Reset</button>
                        <button class="button-update-sample btn btn-lg btn-primary" type="submit">Simpan</button>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <p class="text-left">&copy; 2019 TruSpices Indonesia. All Rights Reserved.</p>
                </div>
            </div>
        </div>
    </div>

    {{-- <div class="modal fade" id="print-global">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Report Incoming Bahan Baku - Global</h5>
                    <button aria-label="Close" class="close button-close-modal" data-dismiss="modal">
                        <em class="icon ni ni-cross"></em>
                    </button>
                </div>
                <div class="modal-body">
                    <form class="form-validate is-alter">
                        <div class="form-group">
                            <label class="form-label">No. PO / Label</label>
                            <div class="form-control-wrap">
                                <select class="label-select label-select-global form-control" data-search="on">
                                </select>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Tanggal Kedatangan</label>
                            <div class="input-group form-control-wrap">
                                <div class="input-daterange date-picker-range input-group">
                                    <input autocomplete="off" class="date-start form-control" type="text">
                                    <div class="input-group-addon">TO</div>
                                    <input autocomplete="off" class="date-end form-control" type="text">
                                </div>
                            </div>
                        </div>
                        <div class="row text-right">
                            <div class="col"></div>
                            <div class="col"></div>
                            <div class="col">
                                <div class="form-group text-right mt-3">
                                    <button type="submit" class="btn btn-lg btn-danger"><em
                                            class="icon ni ni-file-pdf mr-2"></em>PDF</button>
                                </div>
                            </div>
                            <div class="col">
                                <div class="form-group mt-3 text-right">
                                    <button class="btn-global-print btn btn-lg btn-success" type="submit"><em class="icon ni ni-file-xls mr-2"></em>Excel</button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer bg-light">
                    <p class="text-left">&copy; 2019 TruSpices Indonesia. All Rights Reserved.</p>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="print-summary">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Report Incoming Bahan Baku - Summary</h5>
                    <button aria-label="Close" class="close button-close-modal" data-dismiss="modal">
                        <em class="icon ni ni-cross"></em>
                    </button>
                </div>
                <div class="modal-body">
                    <form class="form-validate is-alter">
                        <div class="form-group">
                            <label class="form-label">No. PO / Label</label>
                            <div class="form-control-wrap">
                                <select class="label-select label-select-summary form-control" data-search="on"></select>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-lg">
                                <div class="form-group">
                                    <label class="form-label">Tanggal Kedatangan</label>
                                    <div class="form-control-wrap">
                                        <input class="date form-control date-picker" type="text">
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg">
                                <div class="form-group">
                                    <label class="form-label">Berat Estimasi</label>
                                    <div class="form-control-wrap">
                                        <div class="input-group mb-3">
                                            <input class="estimation-number form-control" type="number">
                                            <div class="input-group-append">
                                                <span class="input-group-text" id="basic-addon2">Kg</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-lg">
                                <div class="form-group">
                                    <label class="form-label">No. Plat Truk</label>
                                    <div class="form-control-wrap">
                                        <input class="truck-number form-control" type="text">
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg">
                                <div class="form-group">
                                    <label class="form-label">No. Container</label>
                                    <div class="form-control-wrap">
                                        <input class="form-control container" type="text">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row text-right">
                            <div class="col"></div>
                            <div class="col"></div>
                            <div class="col">
                                <div class="form-group text-right mt-3">
                                    <button type="submit" class="btn btn-lg btn-danger"><em
                                            class="icon ni ni-file-pdf mr-2"></em>PDF</button>
                                </div>
                            </div>
                            <div class="col">
                                <div class="form-group mt-3 text-right">
                                    <button class="btn-summary-print btn btn-lg btn-success" type="submit"><em class="icon ni ni-file-xls mr-2"></em>Excel</button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer bg-light">
                    <p class="text-left">&copy; 2019 TruSpices Indonesia. All Rights Reserved.</p>
                </div>
            </div>
        </div>
    </div> --}}
@endsection

@section('script')
    <script src="https://cdn.datatables.net/1.12.1/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.12.1/js/dataTables.bootstrap4.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script>
        function resetInputForm() {
            $('.label-select').val(null).trigger("change");
            $('.po-select').val(null).trigger("change");
            $('.rapid-test-select').val(null).trigger("change");
            $('.supervisor-select').val(null).trigger("change");
            $('.shift-select').val(null).trigger("change");
            $('.label-select').removeAttr('disabled', 'disabled');
            $('.po-select').removeAttr('disabled', 'disabled');
            $('.rapid-test-select').removeAttr('disabled', 'disabled');
            $('.supervisor-select').removeAttr('disabled', 'disabled');
            $('.shift-select').removeAttr('disabled', 'disabled');
            $('.date-sample').val('').removeAttr('disabled', 'disabled');
            $('.old-id-sample').val('');
            $('.old-shift').val('');
            $('.old-date-sample').val('');
            $('.edit-shift').val(null).trigger("change");
            $('.edit-shift').removeAttr('disabled', 'disabled');
            $('.edit-date-sample').val('').removeAttr('disabled', 'disabled');
            $('.button-save-sample').removeAttr('data-action');
        }

        function reloadCountSample(data) {
            $.ajaxSetup({
                headers: {
                    'csrftoken': '{{ csrf_token() }}'
                }
            });
            var token = '{{ Session::token() }}';
            $.ajax({
                url: '{{ route('count-plug-sample') }}',
                method: 'GET',
                _token: token,
                data: {},
                async: true,
                dataType: 'json',
                beforeSend: function() {
                    $('.count-total-sample').html();
                },
                success: function(data) {
                    $('.count-total-sample').html(data.count);
                },
                error: function(data, xhr, status, error) {
                    errorMessageToast();
                    //error.play();
                    //clearconsole();
                }
            });
            return data;
        }

        function dataSampleDisabled(data) {
            $('.shift-sample').removeAttr('disabled', 'disabled').attr('disabled', 'disabled');
            $('.date-sample').removeAttr('disabled', 'disabled').attr('disabled', 'disabled');
            if (($('.shift-share-line').val() != null) && ($('.shift-sample').val() != null)) {
                Swal.fire({
                    position: 'center',
                    icon: 'warning',
                    title: 'Anda harus memilih salah satu Aksi Form.',
                    showConfirmButton: true,
                });
                resetInputForm();
            }
            return data;
        }

        function dataSHRapidTestDisabled(data) {
            $('.label-sh-rapid-test').removeAttr('disabled', 'disabled').attr('disabled', 'disabled');
            $('.shift-sh-rapid-test').removeAttr('disabled', 'disabled').attr('disabled', 'disabled');
            return data;
        }

        function dataSHDisabled(data) {
            $('.label-sh').removeAttr('disabled', 'disabled').attr('disabled', 'disabled');
            $('.shift-sh').removeAttr('disabled', 'disabled').attr('disabled', 'disabled');
            return data;
        }

        function dataShareLineDisabled(data) {
            $('.label-share-line').removeAttr('disabled', 'disabled').attr('disabled', 'disabled');
            $('.supervisor-share-line').removeAttr('disabled', 'disabled').attr('disabled', 'disabled');
            $('.shift-share-line').removeAttr('disabled', 'disabled').attr('disabled', 'disabled');
            if (($('.shift-share-line').val() != null) && ($('.shift-sample').val() != null)) {
                Swal.fire({
                    position: 'center',
                    icon: 'warning',
                    title: 'Anda harus memilih salah satu Aksi Form.',
                    showConfirmButton: true,
                });
                resetInputForm();
            }
            return data;
        }

        $(document).ready(function() {
            $.ajaxSetup({
                headers: {
                    'csrftoken': '{{ csrf_token() }}'
                }
            });
            var token = '{{ Session::token() }}';
            reloadCountSample();
            $('.rapid-test-select').select2({
                placeholder: 'Pilih Shift',
                ajax: {
                    url: '{{ route('rapid-test-plug-sample') }}',
                    method: 'GET',
                    dataType: 'json',
                    data: function(params) {
                        return {
                            q: $.trim(params.term)
                        };
                    },
                    processResults: function(data) {
                        return {
                            results: data
                        };
                    },
                    cache: true
                }
            });
            $('.shift-select').select2({
                placeholder: 'Pilih Shift',
                ajax: {
                    url: '{{ route('shift-plug-sample') }}',
                    method: 'GET',
                    dataType: 'json',
                    data: function(params) {
                        return {
                            q: $.trim(params.term)
                        };
                    },
                    processResults: function(data) {
                        return {
                            results: data
                        };
                    },
                    cache: true
                }
            });
            $('.label-select').select2({
                placeholder: 'Pilih Label',
                ajax: {
                    url: '{{ route('label-plug-sample') }}',
                    method: 'GET',
                    dataType: 'json',
                    data: function(params) {
                        return {
                            q: $.trim(params.term)
                        };
                    },
                    processResults: function(data) {
                        return {
                            results: data
                        };
                    },
                    cache: true
                }
            });
            $('.po-select').select2({
                placeholder: 'Pilih Label',
                ajax: {
                    url: '{{ route('po-plug-sample') }}',
                    method: 'GET',
                    dataType: 'json',
                    data: function(params) {
                        return {
                            q: $.trim(params.term)
                        };
                    },
                    processResults: function(data) {
                        return {
                            results: data
                        };
                    },
                    cache: true
                }
            });
            $('.supervisor-select').select2({
                placeholder: 'Pilih Supervisor',
                ajax: {
                    url: '{{ route('supervisor-plug-sample') }}',
                    method: 'GET',
                    dataType: 'json',
                    data: function(params) {
                        return {
                            q: $.trim(params.term)
                        };
                    },
                    processResults: function(data) {
                        return {
                            results: data
                        };
                    },
                    cache: true
                }
            });
            var table_sample_all = $('.table-all').DataTable({
                autoWidth: true,
                processing: true,
                serverSide: true,
                ajax: '{{ route('all-plug-sample') }}',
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
                        data: 'shift',
                        name: 'shifts.shift',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'total',
                        name: 'total',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'created',
                        name: 'created_by',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'action',
                        name: 'action',
                        orderable: false,
                        searchable: false
                    }
                ]
            });
            var table_sample_today = $('.table-today').DataTable({
                autoWidth: true,
                processing: true,
                serverSide: true,
                ajax: '{{ route('today-plug-sample') }}',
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
                        data: 'shift',
                        name: 'shifts.shift',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'total',
                        name: 'total',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'created',
                        name: 'created_by',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'action',
                        name: 'action',
                        orderable: false,
                        searchable: false
                    }
                ]
            });
            var table_sample_yesterday = $('.table-yesterday').DataTable({
                autoWidth: true,
                processing: true,
                serverSide: true,
                ajax: '{{ route('yesterday-plug-sample') }}',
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
                        data: 'shift',
                        name: 'shifts.shift',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'total',
                        name: 'total',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'created',
                        name: 'created_by',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'action',
                        name: 'action',
                        orderable: false,
                        searchable: false
                    }
                ]
            });
            var table_sample_weekly = $('.table-weekly').DataTable({
                autoWidth: true,
                processing: true,
                serverSide: true,
                ajax: '{{ route('weekly-plug-sample') }}',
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
                        data: 'shift',
                        name: 'shifts.shift',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'total',
                        name: 'total',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'created',
                        name: 'created_by',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'action',
                        name: 'action',
                        orderable: false,
                        searchable: false
                    }
                ]
            });
            var table_sample_monthly = $('.table-monthly').DataTable({
                autoWidth: true,
                processing: true,
                serverSide: true,
                ajax: '{{ route('monthly-plug-sample') }}',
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
                        data: 'shift',
                        name: 'shifts.shift',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'total',
                        name: 'total',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'created',
                        name: 'created_by',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'action',
                        name: 'action',
                        orderable: false,
                        searchable: false
                    }
                ]
            });
            $(document).on('click', '.tab-all', function(e) {
                e.preventDefault();
                $('.table-all').DataTable().ajax.reload(null, false);
                $('.table-today').DataTable().ajax.reload(null, false);
                $('.table-yesterday').DataTable().ajax.reload(null, false);
                $('.table-weekly').DataTable().ajax.reload(null, false);
                $('.table-monthly').DataTable().ajax.reload(null, false);
                reloadCountSample();
            });
            $(document).on('click', '.tab-today', function(e) {
                e.preventDefault();
                $('.table-all').DataTable().ajax.reload(null, false);
                $('.table-today').DataTable().ajax.reload(null, false);
                $('.table-yesterday').DataTable().ajax.reload(null, false);
                $('.table-weekly').DataTable().ajax.reload(null, false);
                $('.table-monthly').DataTable().ajax.reload(null, false);
                reloadCountSample();
            });
            $(document).on('click', '.tab-yesterday', function(e) {
                e.preventDefault();
                $('.table-all').DataTable().ajax.reload(null, false);
                $('.table-today').DataTable().ajax.reload(null, false);
                $('.table-yesterday').DataTable().ajax.reload(null, false);
                $('.table-weekly').DataTable().ajax.reload(null, false);
                $('.table-monthly').DataTable().ajax.reload(null, false);
                reloadCountSample();
            });
            $(document).on('click', '.tab-weekly', function(e) {
                e.preventDefault();
                $('.table-all').DataTable().ajax.reload(null, false);
                $('.table-today').DataTable().ajax.reload(null, false);
                $('.table-yesterday').DataTable().ajax.reload(null, false);
                $('.table-weekly').DataTable().ajax.reload(null, false);
                $('.table-monthly').DataTable().ajax.reload(null, false);
                reloadCountSample();
            });
            $(document).on('click', '.tab-monthly', function(e) {
                e.preventDefault();
                $('.table-all').DataTable().ajax.reload(null, false);
                $('.table-today').DataTable().ajax.reload(null, false);
                $('.table-yesterday').DataTable().ajax.reload(null, false);
                $('.table-weekly').DataTable().ajax.reload(null, false);
                $('.table-monthly').DataTable().ajax.reload(null, false);
                reloadCountSample();
            });
            $(document).on('change', '.label-sh-rapid-test', function(e) {
                e.preventDefault();
                Swal.fire({
                    position: 'top-end',
                    icon: 'warning',
                    title: 'Anda memilih form dari Sisa Hasil Rapid Test.',
                    showConfirmButton: false,
                    timer: 5000,
                    toast: true
                });
                dataSampleDisabled();
                dataShareLineDisabled();
                dataSHDisabled();
                $('.button-save-sample').removeAttr('data-action').attr('data-action', 'sh');
            });
            $(document).on('change', '.shift-sh-rapid-test', function(e) {
                e.preventDefault();
                Swal.fire({
                    position: 'top-end',
                    icon: 'warning',
                    title: 'Anda memilih form dari Sisa Hasil Rapid Test.',
                    showConfirmButton: false,
                    timer: 5000,
                    toast: true
                });
                dataSampleDisabled();
                dataShareLineDisabled();
                dataSHDisabled();
                $('.button-save-sample').removeAttr('data-action').attr('data-action', 'sh');
            });
            $(document).on('change', '.label-sh', function(e) {
                e.preventDefault();
                Swal.fire({
                    position: 'top-end',
                    icon: 'warning',
                    title: 'Anda memilih form dari Sisa Hasil.',
                    showConfirmButton: false,
                    timer: 5000,
                    toast: true
                });
                dataSampleDisabled();
                dataShareLineDisabled();
                dataSHRapidTestDisabled();
                $('.button-save-sample').removeAttr('data-action').attr('data-action', 'sh');
            });
            $(document).on('change', '.shift-sh', function(e) {
                e.preventDefault();
                Swal.fire({
                    position: 'top-end',
                    icon: 'warning',
                    title: 'Anda memilih form dari Sisa Hasil.',
                    showConfirmButton: false,
                    timer: 5000,
                    toast: true
                });
                dataSampleDisabled();
                dataShareLineDisabled();
                dataSHRapidTestDisabled();
                $('.button-save-sample').removeAttr('data-action').attr('data-action', 'sh');
            });
            $(document).on('change', '.label-share-line', function(e) {
                e.preventDefault();
                Swal.fire({
                    position: 'top-end',
                    icon: 'warning',
                    title: 'Anda memilih form dari Share Line.',
                    showConfirmButton: false,
                    timer: 5000,
                    toast: true
                });
                dataSampleDisabled();
                dataSHDisabled();
                dataSHRapidTestDisabled();
                $('.button-save-sample').removeAttr('data-action').attr('data-action', 'share-line');
            });
            $(document).on('change', '.shift-share-line', function(e) {
                e.preventDefault();
                Swal.fire({
                    position: 'top-end',
                    icon: 'warning',
                    title: 'Anda memilih form dari Share Line.',
                    showConfirmButton: false,
                    timer: 5000,
                    toast: true
                });
                dataSampleDisabled();
                dataSHDisabled();
                dataSHRapidTestDisabled();
                $('.button-save-sample').removeAttr('data-action').attr('data-action', 'share-line');
            });
            $(document).on('change', '.supervisor-share-line', function(e) {
                e.preventDefault();
                Swal.fire({
                    position: 'top-end',
                    icon: 'warning',
                    title: 'Anda memilih form dari Share Line.',
                    showConfirmButton: false,
                    timer: 5000,
                    toast: true
                });
                dataSampleDisabled();
                dataSHDisabled();
                dataSHRapidTestDisabled();
                $('.button-save-sample').removeAttr('data-action').attr('data-action', 'share-line');
            });
            $(document).on('change', '.shift-sample', function(e) {
                e.preventDefault();
                Swal.fire({
                    position: 'top-end',
                    icon: 'warning',
                    title: 'Anda memilih form Sample Baru.',
                    showConfirmButton: false,
                    timer: 5000,
                    toast: true
                });
                dataShareLineDisabled();
                dataSHDisabled();
                dataSHRapidTestDisabled();
                $('.button-save-sample').removeAttr('data-action').attr('data-action', 'sample');
            });
            $(document).on('click', '.date-sample', function(e) {
                e.preventDefault();
                Swal.fire({
                    position: 'top-end',
                    icon: 'warning',
                    title: 'Anda memilih form Sample Baru.',
                    showConfirmButton: false,
                    timer: 5000,
                    toast: true
                });
                dataShareLineDisabled();
                dataSHDisabled();
                dataSHRapidTestDisabled();
                $('.button-save-sample').removeAttr('data-action').attr('data-action', 'sample');
            });
            $(document).on('click', '.button-reset-sample', function(e) {
                e.preventDefault();
                resetInputForm();
            });
            $(document).on('click', '.button-save-sample', function(e) {
                e.preventDefault();
                // var status_form = $(this).data('action');
                var date_sample = $('.date-sample').val();
                var label = $('.label-select').val();
                var po = $('.po-select').val();
                var supervisor = $('.supervisor-select').val();
                var shift_sample = $('.shift-sample').val();
                var shift_share_line = $('.shift-share-line').val();
                var shift_sh = $('.shift-sh').val();
                if (shift_sample != null) {
                    var shift = shift_sample;
                    var status_form = 'sample';
                } else if (shift_share_line != null) {
                    var shift = shift_share_line;
                    var status_form = 'share-line';
                } else if (shift_sh != null) {
                    var shift = shift_sh;
                    var status_form = 'sh';
                }
                $.ajax({
                    url: '{{ route('add-plug-sample') }}',
                    method: 'GET',
                    _token: token,
                    data: {
                        status_form: status_form,
                        label: label,
                        po: po,
                        supervisor: supervisor,
                        shift: shift,
                        date_sample: date_sample
                    },
                    async: true,
                    dataType: 'json',
                    beforeSend: function() {},
                    success: function(data) {
                        if (data.code == 0) {
                            $('.table-all').DataTable().ajax.reload(null, false);
                            $('.table-today').DataTable().ajax.reload(null, false);
                            $('.table-yesterday').DataTable().ajax.reload(null, false);
                            $('.table-weekly').DataTable().ajax.reload(null, false);
                            $('.table-monthly').DataTable().ajax.reload(null, false);
                            reloadCountSample();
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
                            $('.table-all').DataTable().ajax.reload(null, false);
                            $('.table-today').DataTable().ajax.reload(null, false);
                            $('.table-yesterday').DataTable().ajax.reload(null, false);
                            $('.table-weekly').DataTable().ajax.reload(null, false);
                            $('.table-monthly').DataTable().ajax.reload(null, false);
                            reloadCountSample();
                            resetInputForm();
                            reloadDotsNotifications();
                            $('.button-close-modal').trigger('click');
                            Swal.fire({
                                position: 'top-end',
                                icon: 'success',
                                title: data.message,
                                showConfirmButton: false,
                                timer: 5000,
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
            $(document).on('click', '.edit-data', function(e) {
                e.preventDefault();
                var id = $(this).data('id');
                var shift = $(this).data('shift');
                var date_sample = $(this).data('date-sample');
                resetInputForm();
                $('.old-id-sample').val(id);
                $('.old-shift').val(shift);
                $('.old-date-sample').val(date_sample);
            });
            $(document).on('click', '.button-update-sample', function(e) {
                e.preventDefault();
                var id = $('.old-id-sample').val();
                var shift = $('.edit-shift').val();
                var date_sample = $('.edit-date-sample').val();
                var url = '{{ route('update-plug-sample', ['id' => ':id']) }}';
                url = url.replace(':id', id);
                $.ajax({
                    url: url,
                    method: 'GET',
                    _token: token,
                    data: {
                        id: id,
                        shift: shift,
                        date_sample: date_sample
                    },
                    async: true,
                    dataType: 'json',
                    beforeSend: function() {},
                    success: function(data) {
                        if (data.code == 0) {
                            $('.table-all').DataTable().ajax.reload(null, false);
                            $('.table-today').DataTable().ajax.reload(null, false);
                            $('.table-yesterday').DataTable().ajax.reload(null, false);
                            $('.table-weekly').DataTable().ajax.reload(null, false);
                            $('.table-monthly').DataTable().ajax.reload(null, false);
                            reloadCountSample();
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
                            $('.table-all').DataTable().ajax.reload(null, false);
                            $('.table-today').DataTable().ajax.reload(null, false);
                            $('.table-yesterday').DataTable().ajax.reload(null, false);
                            $('.table-weekly').DataTable().ajax.reload(null, false);
                            $('.table-monthly').DataTable().ajax.reload(null, false);
                            reloadCountSample();
                            resetInputForm();
                            reloadDotsNotifications();
                            $('.button-close-modal').trigger('click');
                            Swal.fire({
                                position: 'top-end',
                                icon: 'success',
                                title: data.message,
                                showConfirmButton: false,
                                timer: 5000,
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
                var url = '{{ route('destroy-plug-sample', ['id' => ':id']) }}';
                url = url.replace(':id', id);
                Swal.fire({
                    title: 'Apakah Anda ingin menghapus data ini?',
                    showDenyButton: true,
                    confirmButtonText: 'Hapus',
                    denyButtonText: 'Tidak',
                }).then((result) => {
                    if (result.isConfirmed) {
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
                            success: function(data) {
                                if (data.code == 0) {
                                    $('.table-all').DataTable().ajax.reload(null, false);
                                    $('.table-today').DataTable().ajax.reload(null, false);
                                    $('.table-yesterday').DataTable().ajax.reload(null, false);
                                    $('.table-weekly').DataTable().ajax.reload(null, false);
                                    $('.table-monthly').DataTable().ajax.reload(null, false);
                                    reloadCountSample();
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
                                    $('.table-all').DataTable().ajax.reload(null, false);
                                    $('.table-today').DataTable().ajax.reload(null, false);
                                    $('.table-yesterday').DataTable().ajax.reload(null, false);
                                    $('.table-weekly').DataTable().ajax.reload(null, false);
                                    $('.table-monthly').DataTable().ajax.reload(null, false);
                                    reloadCountSample();
                                    resetInputForm();
                                    reloadDotsNotifications();
                                    $('.button-close-modal').trigger('click');
                                    Swal.fire({
                                        position: 'top-end',
                                        icon: 'success',
                                        title: data.message,
                                        showConfirmButton: false,
                                        timer: 5000,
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
                        reloadCountSample();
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
        });
    </script>
@endsection
