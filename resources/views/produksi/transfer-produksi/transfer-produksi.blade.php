@extends('layouts.app')

@section('title-page')
    Transfer Produksi
@endsection

@section('body')
    ui-rounder npc-default has-sidebar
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
    has-sub active current-page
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
                                        <h3 class="nk-block-title page-title">Transfer Produksi</h3>
                                        <div class="nk-block-des text-soft">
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
                                                                    class="d-none d-sm-inline icon ni ni-calender-date"></em><span
                                                                    class="d-none d-md-inline">{{ date('l, d F Y') }}</span></a>
                                                        </div>
                                                    </li>
                                                    <li class="nk-block-tools-opt">
                                                        <button type="button" data-toggle="modal" data-target="#modal-add"
                                                            class="btn btn-primary"><em
                                                                class="icon ni ni-plus-c"></em><span>Buat
                                                                Form</span>
                                                        </button>
                                                    </li>
                                                    <li>
                                                        <div class="drodown">
                                                            <a class="dropdown-toggle btn btn-secondary text-white"
                                                                data-toggle="dropdown"><em class="icon ni ni-printer mr-2">
                                                                </em>Export</a>
                                                            <div class="dropdown-menu">
                                                                <ul class="link-list-opt">
                                                                    <li><a data-toggle="modal"
                                                                            data-target="#print-global"><span>Global</span></a>
                                                                    </li>
                                                                    <li><a data-toggle="modal"
                                                                            data-target="#print-summary"><span>Summary</span></a>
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
                                                            <h6 class="title">Total Transfer Produksi</h6>
                                                        </div>
                                                    </div>
                                                    <div class="data">
                                                        <div class="data-group">
                                                            <div class="amount count-total-transfer-produksi">0</div>
                                                            <div class="nk-ecwg6-ck">
                                                                <canvas class="ecommerce-line-chart-s3"
                                                                    id="todayOrder"></canvas>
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
                                                        <a class="nav-link active all" data-toggle="tab"
                                                            href="#all">All</a>
                                                    </li>
                                                    <li class="nav-item">
                                                        <a class="nav-link today" data-toggle="tab"
                                                            href="#today">Today</a>
                                                    </li>
                                                    <li class="nav-item">
                                                        <a class="nav-link yesterday" data-toggle="tab"
                                                            href="#yesterday">Yesterday</a>
                                                    </li>
                                                    <li class="nav-item">
                                                        <a class="nav-link weekly" data-toggle="tab"
                                                            href="#weekly">Weekly</a>
                                                    </li>
                                                    <li class="nav-item">
                                                        <a class="nav-link monthly" data-toggle="tab"
                                                            href="#monthly">Monthly</a>
                                                    </li>
                                                </ul>
                                                <div class="tab-content">
                                                    <div class="tab-pane table-responsive-lg active" id="all">
                                                        <table class="table w-100 text-left table-all">
                                                            <thead>
                                                                <tr>
                                                                    <th>Tgl. Permintaan</th>
                                                                    <th>Label</th>
                                                                    <th>Shift</th>
                                                                    <th>Jml. Permintaan Karung</th>
                                                                    <th>Keterangan</th>
                                                                    <th>Aksi</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody></tbody>
                                                        </table>
                                                    </div>
                                                    <div class="tab-pane table-responsive-lg" id="today">
                                                        <table class="table w-100 text-left table-today">
                                                            <thead>
                                                                <tr>
                                                                    <th>Tgl. Permintaan</th>
                                                                    <th>Label</th>
                                                                    <th>Shift</th>
                                                                    <th>Jml. Permintaan Karung</th>
                                                                    <th>Keterangan</th>
                                                                    <th>Aksi</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody></tbody>
                                                        </table>
                                                    </div>
                                                    <div class="tab-pane table-responsive-lg" id="yesterday">
                                                        <table class="table w-100 text-left table-yesterday">
                                                            <thead>
                                                                <tr>
                                                                    <th>Tgl. Permintaan</th>
                                                                    <th>Label</th>
                                                                    <th>Shift</th>
                                                                    <th>Jml. Permintaan Karung</th>
                                                                    <th>Keterangan</th>
                                                                    <th>Aksi</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody></tbody>
                                                        </table>
                                                    </div>
                                                    <div class="tab-pane table-responsive-lg" id="weekly">
                                                        <table class="table w-100 text-left table-weekly">
                                                            <thead>
                                                                <tr>
                                                                    <th>Tgl. Permintaan</th>
                                                                    <th>Label</th>
                                                                    <th>Shift</th>
                                                                    <th>Jml. Permintaan Karung</th>
                                                                    <th>Keterangan</th>
                                                                    <th>Aksi</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody></tbody>
                                                        </table>
                                                    </div>
                                                    <div class="tab-pane table-responsive-lg" id="monthly">
                                                        <table class="table w-100 text-left table-monthly">
                                                            <thead>
                                                                <tr>
                                                                    <th>Tgl. Permintaan</th>
                                                                    <th>Label</th>
                                                                    <th>Shift</th>
                                                                    <th>Jml. Permintaan Karung</th>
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
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Form Transfer Request</h5>
                    <button class="close button-close-modal" data-dismiss="modal" aria-label="Close">
                        <em class="icon ni ni-cross"></em>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col">
                            <div class="form-group">
                                <label class="form-label">Tgl. Permintaan</label>
                                <div class="form-control-wrap">
                                    <div class="form-icon form-icon-left">
                                        <em class="icon ni ni-calendar"></em>
                                    </div>
                                    <input autocomplete="off" name="tanggal_permintaan" type="text"
                                        class="tanggal_permintaan form-control date-picker" id="datepicker"
                                        data-date-format="dd-mm-yyyy" value="{{ date('Y-m-d') }}" readonly
                                        onclick="this.val({{ date('Y-m-d') }})">
                                </div>
                            </div>
                        </div>
                        <div class="col">
                            <div class="form-group">
                                <label class="form-label" for="email-address">Label</label>
                                <div class="form-control-wrap">
                                    <select name="label" id="label"
                                        class="label-select form-control form-control-lg" data-search="on">
                                        <option value="default_option" disabled selected>- Cari Label -</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="form-group mt-2">
                        <label class="form-label" for="email-address">Shift</label>
                        <div class="form-control-wrap">
                            <select name="shift" id="shift" class="shift-select form-control form-control-lg"
                                data-search="on">
                                <option value="default_option" disabled selected>- Pilih Shift -</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Jumlah Permintaan Karung</label>
                        <div class="form-control-wrap">
                            <input autocomplete="off" name="jumlah_permintaan" id="jumlah_permintaan" type="number"
                                class="form-control" placeholder="Cth: 21">
                        </div>
                    </div>
                    <div class="form-group text-right">
                        <button type="reset" data-dismiss="modal" class="btn btn-lg btn-outline-dark">Batal</button>
                        <button type="submit" class="button-save-transfer btn btn-lg btn-primary">Kirim</button>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <p class="text-left">&copy; 2019 TruSpices Indonesia. All Rights Reserved.</p>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modal-edit">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Form Transfer Request</h5>
                    <button class="close button-close-modal" data-dismiss="modal" aria-label="Close">
                        <em class="icon ni ni-cross"></em>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col">
                            <label class="form-label">Data Lama</label>
                            <div class="dropdown-divier"></div>
                            <div class="form-group">
                                <label class="form-label">Tgl. Permintaan</label>
                                <div class="form-control-wrap">
                                    <div class="form-icon form-icon-left">
                                        <em class="icon ni ni-calendar"></em>
                                    </div>
                                    <input autocomplete="off" disabled id="tanggal_permintaan_disabled"
                                        name="tanggal_permintaan" type="text"
                                        class="tanggal_permintaan_disabled form-control date-picker" id="datepicker2"
                                        data-date-format="dd-mm-yyyy">
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="form-label" for="email-address">Label</label>
                                <div class="form-control-wrap">
                                    <input autocomplete="off" disabled id="label_disabled" name="label"
                                        class="label_disabled form-control">
                                </div>
                            </div>
                            <div class="form-group mt-2">
                                <label class="form-label" for="email-address">Shift</label>
                                <div class="form-control-wrap">
                                    <input autocomplete="off" disabled id="shift_disabled" name="shift"
                                        class="shift_disabled form-control">
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Jumlah Permintaan Karung</label>
                                <div class="form-control-wrap">
                                    <input autocomplete="off" disabled id="jumlah_permintaan_disabled"
                                        name="jumlah_permintaan" type="number"
                                        class="jumlah_permintaan_disabled form-control" placeholder="Cth: 21">
                                </div>
                            </div>
                        </div>
                        <div class="col">
                            <label class="form-label">Data Baru</label>
                            <div class="dropdown-divier"></div>
                            <input autocomplete="off" type="number" name="id" id="id" class="form-control"
                                hidden>
                            <div class="form-group">
                                <label class="form-label">Tgl. Permintaan</label>
                                <div class="form-control-wrap">
                                    <div class="form-icon form-icon-left">
                                        <em class="icon ni ni-calendar"></em>
                                    </div>
                                    <input autocomplete="off" name="tanggal_permintaan" type="text"
                                        class="tanggal_permintaan_update form-control date-picker" id="datepicker3"
                                        data-date-format="dd-mm-yyyy" value="{{ date('Y-m-d') }}" readonly
                                        onclick="this.val({{ date('Y-m-d') }})">
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="form-label" for="email-address">Label</label>
                                <div class="form-control-wrap">
                                    <select name="label" id="label_update"
                                        class="label-select form-control form-control-lg" data-search="on">
                                        <option value="default_option" disabled selected>- Cari Label -</option>
                                    </select>
                                </div>
                            </div>
                            <div class="form-group mt-2">
                                <label class="form-label" for="email-address">Shift</label>
                                <div class="form-control-wrap">
                                    <select id="shift_update" name="shift" class="shift-select form-control"
                                        data-search="on">
                                        <option value="default_option" disabled selected>- Pilih Shift -</option>
                                    </select>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Jumlah Permintaan Karung</label>
                                <div class="form-control-wrap">
                                    <input autocomplete="off" id="jumlah_permintaan_update" name="jumlah_permintaan"
                                        type="text" class="form-control" placeholder="Cth: 21">
                                </div>
                            </div>
                            <div class="form-group text-right">
                                <button type="reset" data-dismiss="modal"
                                    class="btn btn-lg btn-outline-dark">Batal</button>
                                <button type="submit"
                                    class="button-update-transfer btn btn-lg btn-primary">Update</button>
                            </div>
                            </form>
                        </div>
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
                    <h5 class="modal-title">Report Transfer Produksi - Global</h5>
                    <button class="close button-close-modal" data-dismiss="modal" aria-label="Close">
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
                            <label class="form-label">Tanggal Permintaan</label>
                            <div class="input-group form-control-wrap">
                                <div class="input-daterange date-picker-range input-group">
                                    <input autocomplete="off" type="text" class="date-start form-control">
                                    <div class="input-group-addon">TO</div>
                                    <input autocomplete="off" type="text" class="date-end form-control">
                                </div>
                            </div>
                        </div>
                        <div class="form-group ">
                            <label class="form-label" for="email-address">Shift</label>
                            <div class="form-control-wrap">
                                <select name="shift" id="shift_print" class="shift-select form-control form-control-lg"
                                    data-search="on">
                                    <option value="default_option" disabled selected>- Pilih Shift -</option>
                                </select>
                            </div>
                        </div>
                        <div class="row text-right">
                            <div class="col"></div>
                            <div class="col"></div>
                            <div class="col">
                                <div class="form-group text-right mt-3">
                                    <button type="submit" class="btn-global-print btn btn-lg btn-success"><em
                                            class="icon ni ni-file-xls mr-2"></em>Excel</button>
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
                    <h5 class="modal-title">Report Transfer Produksi - Summary</h5>
                    <button class="close button-close-modal" data-dismiss="modal" aria-label="Close">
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
                        <div class="form-group">
                            <label class="form-label">Tanggal Permintaan</label>
                            <div class="form-control-wrap">
                                <input type="text" class="date form-control date-picker">
                            </div>
                        </div>
                        <div class="form-group ">
                            <label class="form-label" for="email-address">Shift</label>
                            <div class="form-control-wrap">
                                <select name="shift" id="shift_summary"
                                    class="shift-select form-control form-control-lg" data-search="on">
                                    <option value="default_option" disabled selected>- Pilih Shift -</option>
                                </select>
                            </div>
                        </div>
                        <div class="row text-right">
                            <div class="col"></div>
                            <div class="col"></div>
                            <div class="col">
                                <div class="form-group text-right mt-3">
                                    <button type="submit" class="btn-summary-print btn btn-lg btn-success"><em
                                            class="icon ni ni-file-xls mr-2"></em>Excel</button>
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
    <script src="https://cdnjs.cloudflare.com/ajax/libs/datepicker/1.0.10/datepicker.min.js"></script>
    <script src="https://cdn.datatables.net/1.12.1/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.12.1/js/dataTables.bootstrap4.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script>
        function resetInputForm() {
            $('.label-select').val('');
            $('#shift').val('');
            $('#shift_update').val('');
            $('#shift_print').val('');
            $('#jumlah_permintaan_update').val('');
            $('#jumlah_permintaan').val('');
        }

        function reloadCountTransferProduction(data) {
            $.ajaxSetup({
                headers: {
                    'csrftoken': '{{ csrf_token() }}'
                }
            });
            var token = '{{ Session::token() }}';
            $.ajax({
                url: '{{ route('count-transfer-produksi') }}',
                method: 'GET',
                _token: token,
                data: {},
                async: true,
                dataType: 'json',
                beforeSend: function() {
                    $('.count-total-transfer-produksi').html();
                },
                success: function(data) {
                    $('.count-total-transfer-produksi').html(data.count);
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
            resetInputForm();
            reloadCountTransferProduction();
            $('.label-select').select2({
                placeholder: 'Pilih Label',
                ajax: {
                    url: '{{ route('label-transfer-produksi') }}',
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
                    url: '{{ route('shift-transfer-produksi') }}',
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
            var table_all = $('.table-all').DataTable({
                autoWidth: true,
                processing: true,
                serverSide: true,
                ajax: "{{ route('all-transfer-produksi') }}",
                headers: {
                    'CSRFToken': token
                },
                columns: [{
                        data: 'tanggal_permintaan',
                        name: 'productions.tanggal_permintaan',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'label',
                        name: 'labels.label',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'shift',
                        name: 'productions.shift',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'jumlah_permintaan',
                        name: 'productions.jumlah_permintaan',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'keterangan',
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
            var table_today = $('.table-today').DataTable({
                autoWidth: true,
                processing: true,
                serverSide: true,
                ajax: "{{ route('today-transfer-produksi') }}",
                headers: {
                    'CSRFToken': token
                },
                columns: [{
                        data: 'tanggal_permintaan',
                        name: 'productions.tanggal_permintaan',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'label',
                        name: 'labels.label',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'shift',
                        name: 'productions.shift',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'jumlah_permintaan',
                        name: 'productions.jumlah_permintaan',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'keterangan',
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
            var table_yesterday = $('.table-yesterday').DataTable({
                autoWidth: true,
                processing: true,
                serverSide: true,
                ajax: "{{ route('yesterday-transfer-produksi') }}",
                headers: {
                    'CSRFToken': token
                },
                columns: [{
                        data: 'tanggal_permintaan',
                        name: 'productions.tanggal_permintaan',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'label',
                        name: 'labels.label',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'shift',
                        name: 'productions.shift',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'jumlah_permintaan',
                        name: 'productions.jumlah_permintaan',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'keterangan',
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
            var table_weekly = $('.table-weekly').DataTable({
                autoWidth: true,
                processing: true,
                serverSide: true,
                ajax: "{{ route('weekly-transfer-produksi') }}",
                headers: {
                    'CSRFToken': token
                },
                columns: [{
                        data: 'tanggal_permintaan',
                        name: 'productions.tanggal_permintaan',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'label',
                        name: 'labels.label',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'shift',
                        name: 'productions.shift',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'jumlah_permintaan',
                        name: 'productions.jumlah_permintaan',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'keterangan',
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
            var table_monthly = $('.table-monthly').DataTable({
                autoWidth: true,
                processing: true,
                serverSide: true,
                ajax: "{{ route('monthly-transfer-produksi') }}",
                headers: {
                    'CSRFToken': token
                },
                columns: [{
                        data: 'tanggal_permintaan',
                        name: 'productions.tanggal_permintaan',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'label',
                        name: 'labels.label',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'shift',
                        name: 'productions.shift',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'jumlah_permintaan',
                        name: 'productions.jumlah_permintaan',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'keterangan',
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

            $(document).on('click', '.edit-data', function(e) {
                e.preventDefault();
                var id = $(this).data('id');
                var tanggal_permintaan = $(this).data('tanggal-permintaan');
                var label = $(this).data('label');
                var shift = $(this).data('shift');
                var jumlah_permintaan = $(this).data('jumlah-permintaan');
                $('.tanggal_permintaan_disabled').val(tanggal_permintaan);
                $('.label_disabled').val(label);
                if (shift = 1) {
                    $('.shift_disabled').val('Shift 1 (08.00 - 16.00 WIB)');
                } else if (shift = 2) {
                    $('.shift_disabled').val('Shift 2 (15.00 - 20.00 WIB)');
                } else {
                    $('.shift_disabled').val(shift);
                }
                $('.jumlah_permintaan_disabled').val(jumlah_permintaan);
                $('#id').val(id);
            });
            $(document).on('click', '.button-update-transfer', function(e) {
                e.preventDefault();
                var id = $('#id').val();
                var tanggal_permintaan = $('.tanggal_permintaan_update').val();
                var label = $('#label_update').val();
                var shift = $('#shift_update').val();
                var jumlah_permintaan = $('#jumlah_permintaan_update').val();
                var url = '{{ route('update-transfer-produksi', ':id') }}';
                url = url.replace(':id', id);
                $.ajax({
                    url: url,
                    method: 'GET',
                    enctype: 'multipart/form-data',
                    data: {
                        tanggal_permintaan: tanggal_permintaan,
                        label: label,
                        shift: shift,
                        jumlah_permintaan: jumlah_permintaan
                    },
                    async: true,
                    dataType: 'json',
                    beforeSend: function() {},
                    success: function(data) {
                        if (data.code == 0) {
                            $('.table').DataTable().ajax.reload(null, false);
                            reloadCountTransferProduction();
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
                            $('.button-close-modal').trigger('click');
                            reloadCountTransferProduction();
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
            });
            $(document).on('click', '.delete-data', function(e) {
                e.preventDefault();
                var id = $(this).data('id');
                var url = '{{ route('hapus-transfer-produksi', ':id') }}';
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
                                    reloadCountTransferProduction();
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
                                    reloadCountTransferProduction();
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
                                    reloadCountTransferProduction();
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
                            }
                        });
                    } else if (result.isDenied) {
                        reloadCountTransferProduction();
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
            $(document).on('click', '.button-save-transfer', function(e) {
                e.preventDefault();
                var tanggal_permintaan = $('.tanggal_permintaan').val();
                var label = $('#label').val();
                var shift = $('#shift').val();
                var jumlah_permintaan = $('#jumlah_permintaan').val();
                $.ajax({
                    url: '{{ route('tambah-transfer-produksi') }}',
                    method: 'GET',
                    enctype: 'multipart/form-data',
                    data: {
                        tanggal_permintaan: tanggal_permintaan,
                        label: label,
                        shift: shift,
                        jumlah_permintaan: jumlah_permintaan
                    },
                    async: true,
                    dataType: 'json',
                    beforeSend: function() {},
                    success: function(data) {
                        if (data.code == 0) {
                            $('.table').DataTable().ajax.reload(null, false);
                            reloadCountTransferProduction();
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
                            $('.button-close-modal').trigger('click');
                            reloadCountTransferProduction();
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
            });
            $(document).on('click', '.btn-global-print', function(e) {
                e.preventDefault();
                var label = $('.label-select-global').val();
                var shift = $('#shift_print').val();
                var date_start = $('.date-start').val();
                var date_end = $('.date-end').val();
                var url =
                    '{{ route('transfer-global') }}?label=:label&shift=:shift&date_start=:date_start&date_end=:date_end';
                url = url.replace(':label', label);
                url = url.replace(':shift', shift);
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
                var shift = $('#shift_summary').val();
                var url = '{{ route('transfer-summary') }}?label=:label&date=:date&shift=:shift';
                url = url.replace(':label', label);
                url = url.replace(':date', date);
                url = url.replace(':shift', shift);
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
        });
    </script>
@endsection
