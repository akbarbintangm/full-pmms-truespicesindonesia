@extends('layouts.app')

@section('title-page')
    Share Line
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
@endsection
@section('produksi-trasfer-data-menu-item')
@endsection
@section('cracking-data-menu-item')
@endsection
@section('produksi-harian-menu-item')
    has-sub active current-page
@endsection
@section('share-line-menu-item')
    active current-page
@endsection
@section('sortir-menu-item')
@endsection
@section('cutting-menu-item')
@endsection
@section('reproses-menu-item')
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
                                        <h3 class="nk-block-title page-title">Share Line</h3>
                                        <div class="nk-block-des text-soft">
                                        </div>
                                    </div>
                                    <div class="nk-block-head-content">
                                        <div class="toggle-wrap nk-block-tools-toggle">
                                            <a href="#" class="btn btn-icon btn-trigger toggle-expand mr-n1" data-target="pageMenu"><em class="icon ni ni-more-v"></em></a>
                                            <div class="toggle-expand-content" data-content="pageMenu">
                                                <ul class="nk-block-tools g-3">
                                                    <li>
                                                        <div class="drodown">
                                                            <a href="#" class="dropdown-toggle btn btn-white btn-dim btn-outline-light" data-toggle="dropdown"><em
                                                                    class="d-none d-sm-inline icon ni ni-calender-date"></em><span><span class="d-none d-md-inline">{{ date('l, d F Y') }}</span></a>
                                                        </div>
                                                    </li>
                                                    <li class="nk-block-tools-opt">
                                                        <button type="button" data-toggle="modal" data-target="#modal-add" class="btn btn-primary"><em class="icon ni ni-plus-c"></em><span>Buat
                                                                Form</span>
                                                        </button>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="nk-block">
                                @error('email')
                                    <div class="alert alert-dismissible fade show alert-danger alert-block shadow-sm" data-fade=”5000″ data-alerts=”alerts” data-dismiss="alert" role="alert">
                                        <strong>Error!</strong> {{ $message }}
                                        <button type="button" class="close" data-dismiss="alert"></button>
                                    </div>
                                @enderror
                                @if ($message = Session::get('success'))
                                    <div class="alert alert-dismissible fade show alert-success alert-block shadow-sm" data-fade=”5000″ data-alerts=”alerts” data-dismiss="alert" role="alert">
                                        <strong>Berhasil!</strong> {{ $message }}
                                        <button type="button" class="close" data-dismiss="alert"></button>
                                    </div>
                                @endif
                                @if ($message = Session::get('warning'))
                                    <div class="alert alert-dismissible fade show alert-warning alert-block shadow-sm" data-fade=”5000″ data-alerts=”alerts” data-dismiss="alert" role="alert">
                                        <strong>Perhatian!</strong> {{ $message }}
                                        <button type="button" class="close" data-dismiss="alert"></button>
                                    </div>
                                @endif
                                @if ($message = Session::get('info'))
                                    <div class="alert alert-dismissible fade show alert-info alert-block shadow-sm" data-fade=”5000″ data-alerts=”alerts” data-dismiss="alert" role="alert">
                                        <strong>Info!</strong> {{ $message }}
                                        <button type="button" class="close" data-dismiss="alert"></button>
                                    </div>
                                @endif
                                @if ($message = Session::get('danger'))
                                    <div class="alert alert-dismissible fade show alert-danger alert-block shadow-sm" data-fade=”5000″ data-alerts=”alerts” data-dismiss="alert" role="alert">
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
                                                <table class="table w-100">
                                                    <thead>
                                                        <tr>
                                                            <th>Label</th>
                                                            <th>Line</th>
                                                            <th>Team Leader</th>
                                                            <th>Shift</th>
                                                            <th>Supervisor</th>
                                                            <th>Keterangan</th>
                                                            <th>Sortir</th>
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

    <div class="modal fade" id="modal-add">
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
                        <select class="label-select form-control form-control-lg" style="cursor: pointer;">
                            <option value="default_option" disabled selected>- Cari Label -</option>
                        </select>
                        {{-- <div class="card card-bordered mt-2 weight-1 card-weight">
                            <div class="card-inner stretch flex-column">
                                <div class="card-title-group">
                                    <div class="card-title card-title-sm">
                                        <h6 class="title">Total Berat Bersih & Kusam</h6>
                                    </div>
                                    <div class="card-tools">
                                        <div class="drodown"> <a href="#" class="btn btn-sm btn-outline-light btn-white" data-bs-toggle="dropdown"><em
                                                    class="d-none d-sm-inline icon ni ni-calender-date"></em>
                                                <span class="d-none d-md-inline">{{ date('d F Y') }}</span> </a>
                                        </div>
                                    </div>
                                </div>
                                <div class="device-status my-auto">
                                    <div class="device-status-group text-center">
                                        <div class="device-status-data"> <em data-color="#798bff" class="icon ni ni-tile-thumb"></em>
                                            <div class="title">Total Berat Bersih</div>
                                            <div class="amount"><b class="total-net">0</b> Kg</div>
                                        </div>
                                        <div class="device-status-data"> <em data-color="#baaeff" class="icon ni ni-tile-thumb-fill"></em>
                                            <div class="title">Total Berat Kusam</div>
                                            <div class="amount"><b class="total-gross">0</b> Kg</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div> --}}
                    </div>
                    <div class="form-group mt-3">
                        <label class="form-label" for="fv-phone">Line</label>
                        <div class="form-control-wrap">
                            <ul class="custom-control-group">
                                <li>
                                    <div class="custom-control custom-radio custom-control-pro no-control"><input autocomplete="off" type="radio" class="custom-control-input" name="lines" id="line-a"
                                            required="required" value="A"><label class="custom-control-label" for="line-a"><strong>A</strong></label>
                                    </div>
                                </li>
                                <li>
                                    <div class="custom-control custom-radio custom-control-pro no-control"><input autocomplete="off" type="radio" class="custom-control-input" name="lines" id="line-b"
                                            required="required" value="B"><label class="custom-control-label" for="line-b"><strong>B</strong> </label>
                                    </div>
                                </li>
                                <li>
                                    <div class="custom-control custom-radio custom-control-pro no-control"><input autocomplete="off" type="radio" class="custom-control-input" name="lines" id="line-c"
                                            required="required" value="C"><label class="custom-control-label" for="line-c"><strong>C</strong> </label>
                                    </div>
                                </li>
                                <li>
                                    <div class="custom-control custom-radio custom-control-pro no-control"><input autocomplete="off" type="radio" class="custom-control-input" name="lines" id="line-d"
                                            required="required" value="D"><label class="custom-control-label" for="line-d"><strong>D</strong> </label>
                                    </div>
                                </li>
                                <li>
                                    <div class="custom-control custom-radio custom-control-pro no-control"><input autocomplete="off" type="radio" class="custom-control-input" name="lines" id="line-e"
                                            required="required" value="E"><label class="custom-control-label" for="line-e"><strong>E</strong> </label>
                                    </div>
                                </li>
                                <li>
                                    <div class="custom-control custom-radio custom-control-pro no-control"><input autocomplete="off" type="radio" class="custom-control-input" name="lines" id="line-f"
                                            required="required" value="F"><label class="custom-control-label" for="line-f"><strong>F</strong> </label>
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
                                    <select class="leader-select form-control form-control-lg" aria-hidden="true" data-search="on">
                                        <option value="default_option" disabled>- Pilih Team Lead -</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-6 col-sm-6">
                            <div class="form-group">
                                <label class="form-label" for="default-07">Anggota Line</label>
                                <div class="form-control-wrap">
                                    <select class="user-select form-control form-control-lg" data-placeholder="Pilih Anggota" multiple="" data-search="on">
                                        <option value="option_select0" disabled>- Pilih Anggota -</option>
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
                                    <div class="custom-control custom-radio custom-control-pro no-control"><input autocomplete="off" type="radio" class="custom-control-input shift" name="shifts" id="shift-1"
                                            required="required" value="1"><label class="custom-control-label" for="shift-1"><strong>Shift 1 </strong> &nbsp; (08.00 - 16.00 WIB)</label>
                                    </div>
                                </li>
                                <li>
                                    <div class="custom-control custom-radio custom-control-pro no-control"><input autocomplete="off" type="radio" class="custom-control-input shift" name="shifts" id="shift-2"
                                            required="required" value="2"><label class="custom-control-label" for="shift-2"><strong>Shift 2 </strong> &nbsp; (15.00 - 20.00
                                            WIB)</label></div>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="email-address">Supervisor</label>
                        <div class="form-control-wrap">
                            <select class="supervisor-select form-control form-control-lg" data-search="on">
                                <option value="default_option" disabled>- Pilih Supervisor -</option>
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
    <div class="modal fade" id="modal-edit">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Form</h5>
                    <button class="close button-close-modal" data-dismiss="modal" aria-label="Close">
                        <em class="icon ni ni-cross"></em>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-lg-4">
                            <h4>Data Lama</h4>
                            <div class="form-group">
                                <label class="form-label">Label</label>
                                <input autocomplete="off" class="old-label-update form-control form-control-lg" style="cursor: pointer;" disabled="disabled">
                            </div>
                            <div class="form-group">
                                <label class="form-label">Line</label>
                                <input autocomplete="off" class="old-line-update form-control form-control-lg" style="cursor: pointer;" disabled="disabled">
                            </div>
                            <div class="form-group">
                                <label class="form-label">Leader</label>
                                <input autocomplete="off" class="old-leader-update form-control form-control-lg" style="cursor: pointer;" disabled="disabled">
                            </div>
                            <div class="form-group">
                                <label class="form-label">Anggota Line</label>
                                <input autocomplete="off" class="old-lines-update form-control form-control-lg" style="cursor: pointer;" disabled="disabled">
                            </div>
                            <div class="form-group">
                                <label class="form-label">Jam Kerja</label>
                                <input autocomplete="off" class="old-work-update form-control form-control-lg" style="cursor: pointer;" disabled="disabled">
                            </div>
                            <div class="form-group">
                                <label class="form-label">Supervisor</label>
                                <input autocomplete="off" class="old-supervisor-update form-control form-control-lg" style="cursor: pointer;" disabled="disabled">
                            </div>
                        </div>
                        <div class="col-lg-8">
                            <h4>Data Baru</h4>
                            <input autocomplete="off" type="number" name="id" id="id" class="form-control" hidden>
                            <div class="form-group">
                                <label class="form-label" for="email-address">Label</label>
                                <select class="label-select label-select-update form-control form-control-lg" style="cursor: pointer;">
                                    <option value="default_option" disabled selected>- Cari Label -</option>
                                </select>
                            </div>
                            {{-- <div class="card card-bordered mt-2 weight-1 card-weight">
                                <div class="card-inner stretch flex-column">
                                    <div class="card-title-group">
                                        <div class="card-title card-title-sm">
                                            <h6 class="title">Total Berat Bersih & Kusam</h6>
                                        </div>
                                        <div class="card-tools">
                                            <div class="drodown"> <a href="#" class="btn btn-sm btn-outline-light btn-white" data-bs-toggle="dropdown"><em
                                                        class="d-none d-sm-inline icon ni ni-calender-date"></em>
                                                    <span class="d-none d-md-inline">{{ date('d F Y') }}</span> </a>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="device-status my-auto">
                                        <div class="device-status-group text-center">
                                            <div class="device-status-data"> <em data-color="#798bff" class="icon ni ni-tile-thumb"></em>
                                                <div class="title">Total Berat Bersih</div>
                                                <div class="amount"><b class="total-net">0</b> Kg</div>
                                            </div>
                                            <div class="device-status-data"> <em data-color="#baaeff" class="icon ni ni-tile-thumb-fill"></em>
                                                <div class="title">Total Berat Kusam</div>
                                                <div class="amount"><b class="total-gross">0</b> Kg</div>
                                            </div>
                                        </div>
                                    </div>
                                </div> --}}
                            <div class="form-group mt-3">
                                <label class="form-label" for="fv-phone">Line</label>
                                <div class="form-control-wrap">
                                    <ul class="custom-control-group">
                                        <li>
                                            <div class="custom-control custom-radio custom-control-pro no-control"><input autocomplete="off" type="radio" class="custom-control-input" name="lines_update"
                                                    id="line-a-update" required="required" value="A"><label class="custom-control-label" for="line-a-update"><strong>A</strong></label>
                                            </div>
                                        </li>
                                        <li>
                                            <div class="custom-control custom-radio custom-control-pro no-control"><input autocomplete="off" type="radio" class="custom-control-input" name="lines_update"
                                                    id="line-b-update" required="required" value="B"><label class="custom-control-label" for="line-b-update"><strong>B</strong> </label>
                                            </div>
                                        </li>
                                        <li>
                                            <div class="custom-control custom-radio custom-control-pro no-control"><input autocomplete="off" type="radio" class="custom-control-input" name="lines_update"
                                                    id="line-c-update" required="required" value="C"><label class="custom-control-label" for="line-c-update"><strong>C</strong> </label>
                                            </div>
                                        </li>
                                        <li>
                                            <div class="custom-control custom-radio custom-control-pro no-control"><input autocomplete="off" type="radio" class="custom-control-input" name="lines_update"
                                                    id="line-d-update" required="required" value="D"><label class="custom-control-label" for="line-d-update"><strong>D</strong> </label>
                                            </div>
                                        </li>
                                        <li>
                                            <div class="custom-control custom-radio custom-control-pro no-control"><input autocomplete="off" type="radio" class="custom-control-input" name="lines_update"
                                                    id="line-e-update" required="required" value="E"><label class="custom-control-label" for="line-e-update"><strong>E</strong> </label>
                                            </div>
                                        </li>
                                        <li>
                                            <div class="custom-control custom-radio custom-control-pro no-control"><input autocomplete="off" type="radio" class="custom-control-input" name="lines_update"
                                                    id="line-f-update" required="required" value="F"><label class="custom-control-label" for="line-f-update"><strong>F</strong> </label>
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
                                            <select class="leader-select leader-select-update form-control form-control-lg" aria-hidden="true" data-search="on">
                                                <option value="default_option" disabled>- Pilih Team Lead -</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-xl-6 col-sm-6">
                                    <div class="form-group">
                                        <label class="form-label" for="default-07">Anggota Line</label>
                                        <div class="form-control-wrap">
                                            <select class="user-select user-select-update form-control form-control-lg" data-placeholder="Pilih Anggota" multiple="" data-search="on">
                                                <option value="option_select0" disabled>- Pilih Anggota -</option>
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
                                            <div class="custom-control custom-radio custom-control-pro no-control"><input autocomplete="off" type="radio" class="custom-control-input shift" name="shifts_update"
                                                    id="shift-1-update" required="required" value="1"><label class="custom-control-label" for="shift-1-update"><strong>Shift 1 </strong> &nbsp;
                                                    (08.00 -
                                                    16.00 WIB)</label>
                                            </div>
                                        </li>
                                        <li>
                                            <div class="custom-control custom-radio custom-control-pro no-control"><input autocomplete="off" type="radio" class="custom-control-input shift" name="shifts_update"
                                                    id="shift-2-update" required="required" value="2"><label class="custom-control-label" for="shift-2-update"><strong>Shift 2 </strong> &nbsp;
                                                    (15.00 -
                                                    20.00
                                                    WIB)</label></div>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="form-label" for="email-address">Supervisor</label>
                                <div class="form-control-wrap">
                                    <select class="supervisor-select supervisor-select-update form-control form-control-lg" data-search="on">
                                        <option value="default_option" disabled>- Pilih Supervisor -</option>
                                    </select>
                                </div>
                            </div>
                            <div class="form-group text-right">
                                <button type="submit" class="button-update btn btn-lg btn-primary">Simpan</button>
                            </div>
                        </div>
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
    <script src="https://cdn.datatables.net/1.12.1/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.12.1/js/dataTables.bootstrap4.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script>
        function resetInputForm() {
            $('.label-select').val('');
            $('.leader-select').val('');
            $('.user-select').val('');
            $('.supervisor-select').val('');
            /* $('input:radio[name=lines]').val('');
            $('input:radio[name=shifts]').val('');
            $('input:radio[name=lines_update]').val('');
            $('input:radio[name=shifts_update]').val(''); */
        }

        function reloadCountShareLine(data) {
            $.ajaxSetup({
                headers: {
                    'csrftoken': '{{ csrf_token() }}'
                }
            });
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
                success: function(data) {
                    $('.total-production').html(data.count);
                },
                error: function(data, xhr, status, error) {
                    errorMessageToast();
                    //error.play();
                    //clearconsole();
                }
            });
            return data;
        }
        /* Net Gross */
        /* function getNetGross(data) {
            $.ajaxSetup({
                headers: {
                    'csrftoken': '{{ csrf_token() }}'
                }
            });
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
                success: function(data) {
                    $('.total-net').html(data.net_weights);
                    $('.total-gross').html(data.gross_weights);
                },
                error: function(data, xhr, status, error) {
                    errorMessageToast();
                    //error.play();
                    //clearconsole();
                }
            });
            return data;
        } */
        $(document).ready(function() {
            $.ajaxSetup({
                headers: {
                    'csrftoken': '{{ csrf_token() }}'
                }
            });
            var token = '{{ Session::token() }}';
            $('.label-select').select2({
                placeholder: 'Pilih Label',
                ajax: {
                    url: '{{ route('label-share-line') }}',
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
            $('.leader-select').select2({
                placeholder: 'Pilih Leader',
                ajax: {
                    url: '{{ route('leader-share-line') }}',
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
            $('.user-select').select2({
                placeholder: 'Pilih User',
                ajax: {
                    url: '{{ route('user-share-line') }}',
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
                    url: '{{ route('supervisor-share-line') }}',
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
            var table = $('.table').DataTable({
                autoWidth: true,
                processing: true,
                serverSide: true,
                ajax: '{{ route('all-share-line') }}',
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
                        data: 'line',
                        name: 'share_lines.line',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'leader',
                        name: 'users_leader.name',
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
                        name: 'users_supervisor.name',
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
                        data: 'sorting',
                        name: 'sorting',
                        orderable: false,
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
            $('.label-select').on('change', function() {
                //getNetGross();
            });
            $(document).on('click', '.button-save', function(e) {
                e.preventDefault();
                var id_label = $('.label-select').val();
                var line = $('input:radio[name=lines]:checked').val();
                var id_leader = $('.leader-select').val();
                var id_user_line = $('.user-select').val();
                var id_supervisor = $('.supervisor-select').val();
                var shift = $('input:radio[name=shifts]:checked').val();
                $.ajax({
                    url: '{{ route('tambah-share-line') }}',
                    method: 'GET',
                    _token: token,
                    data: {
                        id_label: id_label,
                        line: line,
                        id_leader: id_leader,
                        id_user_line: id_user_line,
                        id_supervisor: id_supervisor,
                        shift: shift
                    },
                    async: true,
                    dataType: 'json',
                    beforeSend: function() {},
                    success: function(data) {
                        if (data.code == 0) {
                            $('.table').DataTable().ajax.reload(null, false);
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
                            reloadCountShareLine();
                            reloadDotsNotifications();
                            //getLabel();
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
                resetInputForm();
                var id = $(this).data('id');
                var id_label = $(this).data('label');
                var line = $(this).data('line');
                var id_leader = $(this).data('user-leader');
                var id_user_line = $(this).data('user-line');
                var id_supervisor = $(this).data('user-supervisor');
                var shift = $(this).data('shift');
                $('.old-label-update').val(id_label);
                $('.old-line-update').val(line);
                $('.old-leader-update').val(id_leader);
                $('.old-lines-update').val(id_user_line);
                $('.old-supervisor-update').val(id_supervisor);
                $('#id').val(id);
                if (shift == 1) {
                    var shift_morning = 'Shift 1 (08.00 - 16.00 WIB)';
                    $('.old-work-update').val(shift_morning);
                } else if (shift == 2) {
                    var shift_evening = 'Shift 2 (15.00 - 20.00 WIB)';
                    $('.old-work-update').val(shift_evening);
                }
            });
            $(document).on('click', '.button-update', function(e) {
                e.preventDefault();
                var id = $('#id').val();
                var id_label_update = $('.label-select-update').val();
                var line_update = $('input:radio[name=lines_update]:checked').val();
                var id_leader_update = $('.leader-select-update').val();
                var id_user_line_update = $('.user-select-update').val();
                var id_supervisor_update = $('.supervisor-select-update').val();
                var shift_update = $('input:radio[name=shifts_update]:checked').val();
                var url_update = '{{ route('update-share-line', ':id') }}';
                url_update = url_update.replace(':id', id);
                $.ajax({
                    url: url_update,
                    method: 'GET',
                    _token: token,
                    data: {
                        id: id,
                        id_label: id_label_update,
                        line: line_update,
                        id_leader: id_leader_update,
                        id_user_line: id_user_line_update,
                        id_supervisor: id_supervisor_update,
                        shift: shift_update
                    },
                    async: true,
                    dataType: 'json',
                    beforeSend: function() {},
                    success: function(data) {
                        if (data.code == 0) {
                            $('.table').DataTable().ajax.reload(null, false);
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
                            reloadCountShareLine();
                            reloadDotsNotifications();
                            resetInputForm();
                            //$('.total-net').html(0);
                            //$('.total-gross').html(0);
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
                var url = '{{ route('hapus-share-line', ':id') }}';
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
                                    reloadCountShareLine();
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
                                    reloadCountShareLine();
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
                                    reloadCountShareLine();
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
        });
    </script>
@endsection
