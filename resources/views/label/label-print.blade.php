@extends('layouts.app')

@section('title-page')
    Incoming Goods
@endsection

@section('body')
    ui-rounder npc-default has-sidebar
@endsection

@section('label-menu-item')
    active current-page
@endsection
@section('label-menu-content')
    menu-active
@endsection
@section('label-menu')
    active
@endsection
@section('label-baku-menu-item')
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
                                        <h3 class="nk-block-title page-title">Data Incoming Bahan Baku</h3>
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
                                                                Label</span>
                                                        </button>
                                                    </li>
                                                    <li>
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
                                                    </li>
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
                                                            <h6 class="title">Total Kedatangan</h6>
                                                        </div>
                                                    </div>
                                                    <div class="data">
                                                        <div class="data-group">
                                                            <div class="amount count-total-label">0</div>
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
                                                        <a class="nav-link active all" data-toggle="tab" href="#all">All</a>
                                                    </li>
                                                    <li class="nav-item">
                                                        <a class="nav-link today" data-toggle="tab" href="#today">Today</a>
                                                    </li>
                                                    <li class="nav-item">
                                                        <a class="nav-link yesterday" data-toggle="tab" href="#yesterday">Yesterday</a>
                                                    </li>
                                                    <li class="nav-item">
                                                        <a class="nav-link weekly" data-toggle="tab" href="#weekly">Weekly</a>
                                                    </li>
                                                    <li class="nav-item">
                                                        <a class="nav-link monthly" data-toggle="tab" href="#monthly">Monthly</a>
                                                    </li>
                                                </ul>
                                                <div class="tab-content">
                                                    <div class="tab-pane table-responsive-lg active" id="all">
                                                        <table class="w-100 table-all table">
                                                            <thead>
                                                                <tr>
                                                                    <th>Label</th>
                                                                    <th>Berat Estimasi (Kg)</th>
                                                                    <th>Keterangan</th>
                                                                    <th>Action</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody></tbody>
                                                        </table>
                                                    </div>
                                                    <div class="tab-pane table-responsive-lg" id="today">
                                                        <table class="w-100 table-today table">
                                                            <thead>
                                                                <tr>
                                                                    <th>Label</th>
                                                                    <th>Berat Estimasi (Kg)</th>
                                                                    <th>Keterangan</th>
                                                                    <th>Action</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody></tbody>
                                                        </table>
                                                    </div>
                                                    <div class="tab-pane table-responsive-lg" id="yesterday">
                                                        <table class="w-100 table-yesterday table">
                                                            <thead>
                                                                <tr>
                                                                    <th>Label</th>
                                                                    <th>Berat Estimasi (Kg)</th>
                                                                    <th>Keterangan</th>
                                                                    <th>Action</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody></tbody>
                                                        </table>
                                                    </div>
                                                    <div class="tab-pane table-responsive-lg" id="weekly">
                                                        <table class="w-100 table-weekly table">
                                                            <thead>
                                                                <tr>
                                                                    <th>Label</th>
                                                                    <th>Berat Estimasi (Kg)</th>
                                                                    <th>Keterangan</th>
                                                                    <th>Action</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody></tbody>
                                                        </table>
                                                    </div>
                                                    <div class="tab-pane table-responsive-lg" id="monthly">
                                                        <table class="w-100 table-monthly table">
                                                            <thead>
                                                                <tr>
                                                                    <th>Label</th>
                                                                    <th>Berat Estimasi (Kg)</th>
                                                                    <th>Keterangan</th>
                                                                    <th>Action</th>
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
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Buat Label</h5>
                    <button aria-label="Close" class="close button-close-modal" data-dismiss="modal">
                        <em class="icon ni ni-cross"></em>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="form-group row">
                        <div class="col-xl-6 col-sm-6">
                            <label class="form-label" for="email-address">Bahan Baku</label>
                            <div class="form-control-wrap">
                                <select class="form-control" data-search="on" id="bbSelect" name="bahan_baku">
                                    <option disabled selected value="default_option">- Pilih Bahan Baku -</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-xl-6 col-sm-6">
                            <label class="form-label">Supplier</label>
                            <div class="form-control-wrap">
                                <select class="form-control" data-search="on" id="supSelect" name="supplier">
                                    <option disabled selected value="default_option">- Pilih Supplier -</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="form-group row">
                        <div class="col-xl-6">
                            <label class="form-label" for="default-06">No. PO</label>
                            <div class="form-control-wrap">
                                <input autocomplete="off" class="form-control" id="inPO" name="no_po" placeholder="Cth: 0001" required type="number">
                            </div>
                        </div>
                        <div class="col-xl-6">
                            <label class="form-label" for="default-06">Berat Estimasi</label>
                            <div class="form-control-wrap">
                                <input autocomplete="off" class="form-control" id="berat_estimasi" name="berat_estimasi" placeholder="Cth: 10 Kg" required type="number">
                            </div>
                        </div>
                    </div>
                    <label class="form-label">Label <span><em class="icon ni ni-info" data-toggle="tooltip" title="001 sebagai awal untuk penomoran PO"></em></span></label>
                    <div class="card card-preview">
                        <div class="card-inner text-center">
                            <h4>
                                <span class="h4">X</span>.<span class="h4"id="valBB">CL</span>.<span class="h4" id="valSup">FRD</span>.<span class="h4" id="valPO">0</span>
                            </h4>
                        </div>
                    </div>
                    <div class="form-group mt-3 text-right">
                        <button class="btn btn-lg btn-outline-dark" data-dismiss="modal" type="reset">Batal</button>
                        <button class="button-save-label btn btn-lg btn-primary" type="submit">Simpan</button>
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
                    <h5 class="modal-title">Edit Label</h5>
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
                                    <label class="form-label" for="email-address">Bahan Baku</label>
                                    <div class="form-control-wrap">
                                        <div class="form-control-wrap">
                                            <input autocomplete="off" class="form-control" disabled id="bbSelectDisabled" name="" type="text">
                                        </div>
                                    </div>
                                </div>
                                <div class="col-xl-6 col-sm-6">
                                    <label class="form-label">Supplier</label>
                                    <div class="form-control-wrap">
                                        <div class="form-control-wrap">
                                            <input autocomplete="off" class="form-control" disabled id="supSelectDisabled" name="" type="text">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group row">
                                <div class="col-xl-6">
                                    <label class="form-label" for="default-06">No. PO</label>
                                    <div class="form-control-wrap">
                                        <input autocomplete="off" class="form-control" disabled id="inPODisabled" name="" type="number">
                                    </div>
                                </div>
                                <div class="col-xl-6">
                                    <label class="form-label" for="default-06">Berat Estimasi</label>
                                    <div class="form-control-wrap">
                                        <input autocomplete="off" class="form-control" disabled id="estimasiDisabled" name="" type="text">
                                    </div>
                                </div>
                            </div>
                            <label class="form-label">Label <span><em class="icon ni ni-info" data-toggle="tooltip" title="001 sebagai awal untuk penomoran PO"></em></span></label>
                            <div class="card card-preview bg-secondary text-light">
                                <div class="card-inner text-light text-center">
                                    <h4 class="text-light">
                                        <span class="h4 text-light labelDisabled"></span>
                                    </h4>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card card-bordered">
                        <div class="card-header border-bottom">Data Baru</div>
                        <div class="card-inner">
                            <div class="form-group row">
                                <div class="col-xl-6 col-sm-6">
                                    <label class="form-label" for="email-address">Bahan Baku</label>
                                    <div class="form-control-wrap">
                                        <input autocomplete="off" class="form-control" hidden id="id" name="id" type="number">
                                        <select class="form-control" data-search="on" id="bbSelectUpdate" name="bahan_baku">
                                            <option disabled selected value="default_option">- Pilih Bahan Baku -
                                            </option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-xl-6 col-sm-6">
                                    <label class="form-label">Supplier</label>
                                    <div class="form-control-wrap">
                                        <select class="form-control" data-search="on" id="supSelectUpdate" name="supplier">
                                            <option disabled selected value="default_option">- Pilih Supplier -
                                            </option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group row">
                                <div class="col-xl-6">
                                    <label class="form-label" for="default-06">No. PO</label>
                                    <div class="form-control-wrap">
                                        <input autocomplete="off" class="form-control" id="inPOUpdate" name="no_po" placeholder="Cth: 0001" required type="text">
                                    </div>
                                </div>
                                <div class="col-xl-6">
                                    <label class="form-label" for="default-06">Berat Estimasi</label>
                                    <div class="form-control-wrap">
                                        <input autocomplete="off" class="form-control" id="berat_estimasi_update" name="berat_estimasi" placeholder="Cth: 10 Kg" required type="text">
                                    </div>
                                </div>
                            </div>
                            <label class="form-label">Label <span><em class="icon ni ni-info" data-toggle="tooltip" title="001 sebagai awal untuk penomoran PO"></em></span></label>
                            <div class="card card-preview">
                                <div class="card-inner text-center">
                                    <h4>
                                        <span class="h4">X</span>.<span class="h4" id="valBBUpdate">XX</span>.<span class="h4" id="valSupUpdate">XXX</span>.<span class="h4" id="valPOUpdate">0000</span>
                                    </h4>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="dropdown-divider"></div>
                    <div class="form-group mt-3 text-right">
                        <button class="btn btn-lg btn-outline-dark" data-dismiss="modal" type="reset">Batal</button>
                        <button class="button-update-label btn btn-lg btn-primary" type="submit">Simpan</button>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <p class="text-left">&copy; 2019 TruSpices Indonesia. All Rights Reserved.</p>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="print-global">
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
                            {{-- <div class="col">
                                <div class="form-group text-right mt-3">
                                    <button type="submit" class="btn btn-lg btn-danger"><em
                                            class="icon ni ni-file-pdf mr-2"></em>PDF</button>
                                </div>
                            </div> --}}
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
                            {{-- <div class="col">
                                <div class="form-group text-right mt-3">
                                    <button type="submit" class="btn btn-lg btn-danger"><em
                                            class="icon ni ni-file-pdf mr-2"></em>PDF</button>
                                </div>
                            </div> --}}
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
    </div>
@endsection

@section('script')
    <script src="https://cdn.datatables.net/1.12.1/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.12.1/js/dataTables.bootstrap4.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script>
        function resetInputForm() {
            $('#bbSelect').val('').removeClass('is-invalid').removeClass('is-valid');
            $('#supSelect').val('').removeClass('is-invalid').removeClass('is-valid');
            $('#inPO').val('').removeClass('is-invalid').removeClass('is-valid');
            $('#berat_estimasi').val('').removeClass('is-invalid').removeClass('is-valid');
            $('#bbSelectUpdate').val('').removeClass('is-invalid').removeClass('is-valid');
            $('#supSelectUpdate').val('').removeClass('is-invalid').removeClass('is-valid');
            $('#inPOUpdate').val('').removeClass('is-invalid').removeClass('is-valid');
            $('#berat_estimasi_update').val('').removeClass('is-invalid').removeClass('is-valid');
        }

        function formErrorInvalid() {
            $('#bbSelect').addClass('is-invalid').removeClass('is-valid');
            $('#supSelect').addClass('is-invalid').removeClass('is-valid');
            $('#inPO').addClass('is-invalid').removeClass('is-valid');
            $('#berat_estimasi').addClass('is-invalid').removeClass('is-valid');
            $('#bbSelectUpdate').addClass('is-invalid').removeClass('is-valid');
            $('#supSelectUpdate').addClass('is-invalid').removeClass('is-valid');
            $('#inPOUpdate').addClass('is-invalid').removeClass('is-valid');
            $('#berat_estimasi_update').addClass('is-invalid').removeClass('is-valid');
        }

        function formSuccessValid() {
            $('#bbSelect').removeClass('is-invalid').addClass('is-valid');
            $('#supSelect').removeClass('is-invalid').addClass('is-valid');
            $('#inPO').removeClass('is-invalid').addClass('is-valid');
            $('#berat_estimasi').removeClass('is-invalid').addClass('is-valid');
            $('#bbSelectUpdate').removeClass('is-invalid').addClass('is-valid');
            $('#supSelectUpdate').removeClass('is-invalid').addClass('is-valid');
            $('#inPOUpdate').removeClass('is-invalid').addClass('is-valid');
            $('#berat_estimasi_update').removeClass('is-invalid').addClass('is-valid');
        }

        function reloadCountLabel(data) {
            $.ajaxSetup({
                headers: {
                    'csrftoken': '{{ csrf_token() }}'
                }
            });
            var token = '{{ Session::token() }}';
            $.ajax({
                url: '{{ route('count-label-print') }}',
                method: 'GET',
                _token: token,
                data: {},
                async: true,
                dataType: 'json',
                beforeSend: function() {
                    $('.count-total-label').html();
                },
                success: function(data) {
                    $('.count-total-label').html(data.count);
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
            reloadCountLabel();
            $('.label-select').select2({
                placeholder: 'Pilih Bahan Baku',
                ajax: {
                    url: '{{ route('get-label-print') }}',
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
            $('#bbSelect').select2({
                placeholder: 'Pilih Bahan Baku',
                ajax: {
                    url: '{{ route('raw-material-label-print') }}',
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
            $('#supSelect').select2({
                placeholder: 'Pilih Supplier',
                ajax: {
                    url: '{{ route('supplier-label-print') }}',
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
            $('#bbSelectUpdate').select2({
                placeholder: 'Pilih Bahan Baku',
                ajax: {
                    url: '{{ route('raw-material-label-print') }}',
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
            $('#supSelectUpdate').select2({
                placeholder: 'Pilih Supplier',
                ajax: {
                    url: '{{ route('supplier-label-print') }}',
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
            $('#bbSelect').on('change', function() {
                $('#valBB').html($('#bbSelect').val());
            });
            $('#supSelect').on('change', function() {
                $('#valSup').html($('#supSelect').val());
            });
            $('#inPO').on('keyup', function() {
                $('#valPO').html($('#inPO').val());
            });
            $('#bbSelectUpdate').on('change', function() {
                $('#valBBUpdate').html($('#bbSelectUpdate').val());
            });
            $('#supSelectUpdate').on('change', function() {
                $('#valSupUpdate').html($('#supSelectUpdate').val());
            });
            $('#inPOUpdate').on('keyup', function() {
                $('#valPOUpdate').html($('#inPOUpdate').val());
            });
            var table_all = $('.table-all').DataTable({
                autoWidth: true,
                processing: true,
                serverSide: true,
                ajax: "{{ route('all-label-print') }}",
                headers: {
                    'CSRFToken': token
                },
                columns: [{
                        data: 'label',
                        name: 'labels.label',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'berat_estimasi',
                        name: 'labels.berat_estimasi',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'keterangan',
                        name: 'labels.created_by',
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
            var table_today = $('.table-today').DataTable({
                autoWidth: true,
                processing: true,
                serverSide: true,
                ajax: "{{ route('today-label-print') }}",
                headers: {
                    'CSRFToken': token
                },
                columns: [{
                        data: 'label',
                        name: 'labels.label',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'berat_estimasi',
                        name: 'labels.berat_estimasi',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'keterangan',
                        name: 'labels.created_by',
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
            var table_yesterday = $('.table-yesterday').DataTable({
                autoWidth: true,
                processing: true,
                serverSide: true,
                ajax: "{{ route('yesterday-label-print') }}",
                headers: {
                    'CSRFToken': token
                },
                columns: [{
                        data: 'label',
                        name: 'labels.label',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'berat_estimasi',
                        name: 'labels.berat_estimasi',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'keterangan',
                        name: 'labels.created_by',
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
            var table_weekly = $('.table-weekly').DataTable({
                autoWidth: true,
                processing: true,
                serverSide: true,
                ajax: "{{ route('weekly-label-print') }}",
                headers: {
                    'CSRFToken': token
                },
                columns: [{
                        data: 'label',
                        name: 'labels.label',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'berat_estimasi',
                        name: 'labels.berat_estimasi',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'keterangan',
                        name: 'labels.created_by',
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
            var table_monthly = $('.table-monthly').DataTable({
                autoWidth: true,
                processing: true,
                serverSide: true,
                ajax: "{{ route('monthly-label-print') }}",
                headers: {
                    'CSRFToken': token
                },
                columns: [{
                        data: 'label',
                        name: 'labels.label',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'berat_estimasi',
                        name: 'labels.berat_estimasi',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'keterangan',
                        name: 'labels.created_by',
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
            $(document).on('click', '.edit-data', function(e) {
                e.preventDefault();
                var id = $(this).data('id');
                var label = $(this).data('label');
                var label_barcode = $(this).data('label-barcode');
                var berat_estimasi = $(this).data('berat-estimasi');
                var no_po = $(this).data('no-po');
                var bahan_baku = $(this).data('bahan-baku');
                var supplier = $(this).data('supplier');
                var nama_bahan_baku = $(this).data('nama-bahan-baku');
                var nama_supplier = $(this).data('nama-supplier');
                $('.labelDisabled').html('X.' + bahan_baku + '.' + supplier + '.' + no_po);
                $('#bbSelectDisabled').val(bahan_baku + ' - ' + nama_bahan_baku);
                $('#supSelectDisabled').val(supplier + ' - ' + nama_supplier);
                $('#inPODisabled').val(no_po);
                $('#estimasiDisabled').val(berat_estimasi + ' Kg');
                $('#id').val(id);
            });
            $(document).on('click', '.button-update-label', function(e) {
                e.preventDefault();
                var id = $('#id').val();
                var url = '{{ route('update-label-print', ':id') }}';
                url = url.replace(':id', id);
                var bahan_baku = $('#bbSelectUpdate').val();
                var supplier = $('#supSelectUpdate').val();
                var no_po = $('#inPOUpdate').val();
                var berat_estimasi = $('#berat_estimasi_update').val();
                if (bahan_baku != null || supplier != null || no_po != null || berat_estimasi != null) {
                    $.ajax({
                        url: url,
                        method: 'GET',
                        _token: token,
                        enctype: 'multipart/form-data',
                        data: {
                            id: id,
                            bahan_baku: bahan_baku,
                            supplier: supplier,
                            no_po: no_po,
                            berat_estimasi: berat_estimasi
                        },
                        async: true,
                        dataType: 'json',
                        beforeSend: function() {},
                        success: function(data) {
                            if (data.code == 0) {
                                $('.table').DataTable().ajax.reload(null, false);
                                reloadCountLabel();
                                Swal.fire({
                                    position: 'top-end',
                                    icon: 'error',
                                    title: data.message,
                                    showConfirmButton: false,
                                    timer: 5000,
                                    toast: true
                                });
                                formErrorInvalid();
                                //error.play();
                                //clearconsole();
                            } else if (data.code == 2) {
                                $('.table').DataTable().ajax.reload(null, false);
                                reloadCountLabel();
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
                                $('.button-close-modal').trigger('click');
                                $('.table').DataTable().ajax.reload(null, false);
                                reloadCountLabel();
                                reloadDotsNotifications();
                                resetInputForm();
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
                } else {
                    formErrorInvalid();
                }
            });
            $(document).on('click', '.delete-data', function(e) {
                e.preventDefault();
                var id = $(this).data('id');
                var url = '{{ route('hapus-label-print', ':id') }}';
                url = url.replace(':id', id);
                Swal.fire({
                    title: 'Apakah Anda ingin menghapus label ini?',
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
                                    reloadCountLabel();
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
                                    reloadCountLabel();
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
                                    reloadCountLabel();
                                    reloadDotsNotifications();
                                    resetInputForm();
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
                        reloadCountLabel();
                        Swal.fire({
                            position: 'top-end',
                            icon: 'error',
                            title: 'Data tidak dihapus',
                            showConfirmButton: false,
                            timer: 5000,
                            toast: true
                        });
                        //error.play();
                        //clearconsole();
                    }
                });
            });
            $(document).on('click', '.button-save-label', function(e) {
                e.preventDefault();
                var bahan_baku = $('#bbSelect').val();
                var supplier = $('#supSelect').val();
                var no_po = $('#inPO').val();
                var berat_estimasi = $('#berat_estimasi').val();
                if (bahan_baku != null || supplier != null || no_po != null || berat_estimasi != null) {
                    $.ajax({
                        url: '{{ route('tambah-label-print') }}',
                        method: 'GET',
                        _token: token,
                        enctype: 'multipart/form-data',
                        data: {
                            bahan_baku: bahan_baku,
                            supplier: supplier,
                            no_po: no_po,
                            berat_estimasi: berat_estimasi
                        },
                        async: true,
                        dataType: 'json',
                        beforeSend: function() {},
                        success: function(data) {
                            if (data.code == 0) {
                                $('.table').DataTable().ajax.reload(null, false);
                                reloadCountLabel();
                                Swal.fire({
                                    position: 'top-end',
                                    icon: 'error',
                                    title: data.message,
                                    showConfirmButton: false,
                                    timer: 5000,
                                    toast: true
                                });
                                formErrorInvalid();
                                //error.play();
                                //clearconsole();
                            } else if (data.code == 2) {
                                $('.table').DataTable().ajax.reload(null, false);
                                reloadCountLabel();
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
                                $('.button-close-modal').trigger('click');
                                $('.table').DataTable().ajax.reload(null, false);
                                reloadCountLabel();
                                reloadDotsNotifications();
                                resetInputForm();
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
                } else {
                    formErrorInvalid();
                }
            });
            $(document).on('click', '.btn-global-print', function(e) {
                e.preventDefault();
                var label = $('.label-select-global').val();
                var date_start = $('.date-start').val();
                var date_end = $('.date-end').val();
                var url =
                    '{{ route('incoming-global') }}?label=:label&date_start=:date_start&date_end=:date_end';
                url = url.replace(':label', label);
                url = url.replace(':date_start', date_start);
                url = url.replace(':date_end', date_end);
                location.href = url;
                $('.button-close-modal').trigger('click');
                $('.table').DataTable().ajax.reload(null, false);
                reloadCountLabel();
                reloadDotsNotifications();
                resetInputForm();
                Swal.fire({
                    position: 'top-end',
                    icon: 'success',
                    title: 'Print Report Berhasil',
                    showConfirmButton: false,
                    timer: 3000,
                    toast: true
                });
            });
            $(document).on('click', '.btn-summary-print', function(e) {
                e.preventDefault();
                var label = $('.label-select-summary').val();
                var date = $('.date').val();
                var truck_number = $('.truck-number').val();
                var container = $('.container').val();
                var estimation = $('.estimation-number').val();
                var url =
                    '{{ route('incoming-summary') }}?label=:label&date=:date&truck_number=:truck_number&container=:container&estimation=:estimation';
                url = url.replace(':label', label);
                url = url.replace(':date', date);
                url = url.replace(':truck_number', truck_number);
                url = url.replace(':container', container);
                url = url.replace(':estimation', estimation);
                location.href = url;
                $('.button-close-modal').trigger('click');
                $('.table').DataTable().ajax.reload(null, false);
                reloadCountLabel();
                reloadDotsNotifications();
                resetInputForm();
                Swal.fire({
                    position: 'top-end',
                    icon: 'success',
                    title: 'Print Report Berhasil',
                    showConfirmButton: false,
                    timer: 3000,
                    toast: true
                });
            });
            $(document).ready(function() {
                $('.button-save-label').prop('disabled', true);
                $('.button-update-label').prop('disabled', true);

                function btnAddEnabled() {
                    var buttonDisabled = $('#bbSelect').val().trim() === '' || $('#supSelect').val().trim() === '' || $('#inPO').val().trim() === '' || $('#berat_estimasi').val().trim() === '';
                    $('.button-save-label').prop('disabled', buttonDisabled);
                }

                function btnUpdateEnabled() {
                    var buttonDisabled = $('#bbSelectUpdate').val().trim() === '' || $('#supSelectUpdate').val().trim() === '' || $('#inPOUpdate').val().trim() === '' || $('#berat_estimasi_update').val().trim() === '';
                    $('.button-update-label').prop('disabled', buttonDisabled);
                }

                // keyup form add
                $('#bbSelect').on('change', btnAddEnabled);
                $('#supSelect').on('change', btnAddEnabled);
                $('#inPO').on('keyup', btnAddEnabled);
                $('#berat_estimasi').on('keyup', btnAddEnabled);

                // keyup form update
                $('#bbSelectUpdate').on('change', btnUpdateEnabled);
                $('#supSelectUpdate').on('change', btnUpdateEnabled);
                $('#inPOUpdate').on('keyup', btnUpdateEnabled);
                $('#berat_estimasi_update').on('keyup', btnUpdateEnabled);
            });
        });
    </script>
@endsection
