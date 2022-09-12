@extends('layouts.app')

@section('title-page')
    Cracking Ulang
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
@endsection
@section('sortir-menu-item')
@endsection
@section('cutting-menu-item')
@endsection
@section('reproses-menu-item')
    active current-page
@endsection
@section('ultraviolet-menu-item')
@endsection

@section('meta-link')
    <link rel="stylesheet" href="https:cdn.datatables.net/1.12.1/css/dataTables.bootstrap4.min.css">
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
                                        <h3 class="nk-block-title page-title">
                                            <a href="{{ route('sortir', ['id' => $dataShareLine->id, 'idp' => $dataReprocess->id, 'idl' => $dataReprocess->id_label]) }}" style="cursor: pointer;">
                                                <em class="icon ni ni-chevron-left-c mr-3"></em>
                                            </a>
                                            Cracking Ulang
                                        </h3>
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
                                                <div class="card card-bordered">
                                                    <div class="card-header border-bottom text-primary bg-white font-weight-bold">
                                                        <em class="icon ni ni-scan mr-2"></em>{{ $dataReprocess->label }}
                                                    </div>
                                                    <div class="card-body">
                                                        <div class="row">
                                                            <div class="col-xl-6">
                                                                <h5 class="card-title">{{ $dataReprocess->kode_bahan_baku }}
                                                                    -
                                                                    {{ $dataReprocess->nama_bahan_baku }}</h5>
                                                                <p class="card-text"><em class="icon ni ni-user-alt mr-2"></em>{{ $dataReprocess->kode_supplier }}
                                                                    - {{ $dataReprocess->nama_supplier }}
                                                                </p>
                                                                <p class="card-text"><em class="icon ni ni-panel mr-2"></em>
                                                                    <button class="btn btn-sm btn-outline-secondary" type="button">B</button>
                                                                </p>
                                                            </div>
                                                            <div class="col-xl-6 text-right">
                                                                <h5 class="card-title">Total :
                                                                    <b class="total-sack">
                                                                        @if (empty($countTotalReprocess))
                                                                            0
                                                                        @else
                                                                            {{ $countTotalReprocess }}
                                                                        @endif
                                                                    </b>
                                                                    Keranjang
                                                                </h5>
                                                                <h5 class="card-title">
                                                                    <li>
                                                                        <div class="drodown">
                                                                            <a href="#" class="dropdown-toggle btn btn-white btn-dim btn-outline-light" data-toggle="dropdown"><em
                                                                                    class="icon ni ni-users mr-2"></em>
                                                                                Lihat Anggota</a>
                                                                            <div class="dropdown-menu dropdown-menu-right">
                                                                                <ul class="link-list-opt no-bdr">
                                                                                    <li>
                                                                                        <a href="#" class="justify">
                                                                                            <span>
                                                                                                <strong>Administrator</strong>
                                                                                                <figcaption class="blockquote-footer">
                                                                                                    Leader</figcaption>
                                                                                            </span>
                                                                                        </a>
                                                                                    </li>
                                                                                    <li>
                                                                                        <a href="#" class="justify">
                                                                                            <span>
                                                                                                <strong>Developer</strong>
                                                                                                <figcaption class="blockquote-footer">
                                                                                                    Anggota</figcaption>
                                                                                            </span>
                                                                                        </a>
                                                                                    </li>
                                                                                    <li>
                                                                                        <a href="#" class="justify">
                                                                                            <span>
                                                                                                <strong>Akbar Bintang
                                                                                                    M.</strong>
                                                                                                <figcaption class="blockquote-footer">
                                                                                                    Anggota</figcaption>
                                                                                            </span>
                                                                                        </a>
                                                                                    </li>
                                                                                    <li>
                                                                                        <a href="#" class="justify">
                                                                                            <span>
                                                                                                <strong>Enrico</strong>
                                                                                                <figcaption class="blockquote-footer">
                                                                                                    Anggota</figcaption>
                                                                                            </span>
                                                                                        </a>
                                                                                    </li>
                                                                                </ul>
                                                                            </div>
                                                                        </div>
                                                                    </li>
                                                                </h5>
                                                                <div class="card-title">
                                                                    <span class="badge badge-outline-secondary">Shift
                                                                        1</span>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class=" my-3">
                                                            <div class="row g-4">
                                                                <div class="col-sm-12">
                                                                    <div class="nk-order-ovwg-data border-lighter rounded-lg">
                                                                        <div class="amount text-dark">
                                                                            <b class="total-finish">
                                                                                @if (empty($sumTotalFinishReprocess))
                                                                                    0
                                                                                @else
                                                                                    {{ $sumTotalFinishReprocess }}
                                                                                @endif
                                                                            </b>
                                                                            <small class="currenct currency-usd">Kg</small>
                                                                        </div>
                                                                        <div class="title">
                                                                            <em class="icon ni ni-archive text-success"></em>
                                                                            Total Berat Netto
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="card-footer border-top text-muted">
                                                        <div class="row">
                                                            <div class="col-xl-4">
                                                                <p class="form-label"></p>
                                                            </div>
                                                            <div class="col-xl-8">
                                                                <p class="card-text text-right">
                                                                    <em class="icon ni ni-user-alt mr-2"></em>{{ $dataReprocess->created_by }}<br><em
                                                                        class="icon ni ni-calendar mr-2"></em>{{ date('l, d F Y H:i:s', strtotime($dataReprocess->created_at)) }}
                                                                    WIB
                                                                </p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-xxl-12">
                                        <div class="card card-preview">
                                            <div class="card-inner">
                                                <div class="row">
                                                    <div class="col-lg-7"></div>
                                                    <div class="col-lg-5 mt-3 mb-3">
                                                        <div class="row">
                                                            <div class="col-lg-7 text-left">
                                                                <button type="button" data-target="#modal-add-karung" data-toggle="modal" class="btn px-2 btn-primary mb-4 btn-block">
                                                                    <em class="icon ni ni-search"></em>
                                                                    <span>Cari By Product</span>
                                                                </button>
                                                            </div>
                                                            <div class="col-lg-5 text-right">
                                                                <button type="button" class="save-all-row btn btn-secondary btn-block mb-4">
                                                                    <em class="icon ni ni-light-fill"></em>
                                                                    <span>Next UV</span>
                                                                </button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="table-responsive-xl">
                                                    <table class="display table w-100 table-reject">
                                                        <thead>
                                                            <tr>
                                                                <th>No.</th>
                                                                <th>Label</th>
                                                                <th>By Product</th>
                                                                <th>Berat Netto (Sortir)</th>
                                                                <th>Berat Bruto (Setelah Cracking)</th>
                                                                <th>Berat Keranjang Kg (Keranjang)</th>
                                                                <th>Berat Netto (Re-Proses)</th>
                                                                <th>Susut (Re-Proses)</th>
                                                                <th>Status</th>
                                                                <th>Simpan</th>
                                                                <th>Aksi</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody class="table-body">
                                                            {{-- <tr>
                                                                <td>1</td>
                                                                <td>X.CL.KDK.1/A</td>
                                                                <td>Pala Utuh</td>
                                                                <td>
                                                                    <input autocomplete="off" type="number" class="form-control" disabled value="24.19">
                                                                </td>
                                                                <td>
                                                                    <input autocomplete="off" type="number" class="form-control" value="24.19">
                                                                </td>
                                                                <td>
                                                                    <input autocomplete="off" type="number" class="form-control" value="24.19">
                                                                </td>
                                                                <td>
                                                                    <input autocomplete="off" type="number" class="form-control" disabled value="24.19">
                                                                </td>
                                                                <td><span class="badge badge-success">Re-Proses</span>
                                                                </td>
                                                                <td><button class="btn btn-primary"><em class="icon ni ni-check"></em></button></td>
                                                                <td><button class="btn btn-danger"><em class="icon ni ni-undo"></em></button></td>
                                                            </tr>
                                                            <tr>
                                                                <td>2</td>
                                                                <td>X.CL.KDK.1/2</td>
                                                                <td>Pala Utuh</td>
                                                                <td>
                                                                    <input autocomplete="off" type="number" class="form-control" disabled value="24.19">
                                                                </td>
                                                                <td>
                                                                    <input autocomplete="off" type="number" class="form-control" value="24.19">
                                                                </td>
                                                                <td>
                                                                    <input autocomplete="off" type="number" class="form-control" value="24.19">
                                                                </td>
                                                                <td>
                                                                    <input autocomplete="off" type="number" class="form-control" disabled value="24.19">
                                                                </td>
                                                                <td><span class="badge badge-success">Re-Proses</span>
                                                                </td>
                                                                <td><button class="btn btn-primary"><em class="icon ni ni-check"></em></button></td>
                                                                <td><button class="btn btn-danger"><em class="icon ni ni-undo"></em></button></td>
                                                            </tr> --}}
                                                        </tbody>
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
            @include('layouts.footer')
        </div>
    </div>

    <div class="modal fade" id="modal-add-karung">
        <div class="modal-dialog modal-xl" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Karung</h5>
                    <button class="close button-close-modal" data-dismiss="modal" aria-label="Close">
                        <em class="icon ni ni-cross"></em>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="card card-preview">
                        <div class="card-inner">
                            <div class="row mb-3">
                                <div class="col-lg">
                                    <ul class="nav nav-tabs">
                                        {{-- <li class="nav-item">
                                            <a class="nav-link tab-finish-sorting-toggler" data-toggle="tab" href="#tab-finish-sorting">(Sortir) Finish Goods</a>
                                        </li> --}}
                                        <li class="nav-item">
                                            <a class="nav-link active tab-reject-sorting-toggler" data-toggle="tab" href="#tab-reject-sorting">(Sortir) Reject</a>
                                        </li>
                                        {{-- <li class="nav-item">
                                            <a class="nav-link tab-finish-cutting-toggler" data-toggle="tab" href="#tab-finish-cutting">(Cutting) Finish Goods</a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link tab-reject-cutting-toggler" data-toggle="tab" href="#tab-reject-cutting">(Cutting) Reject</a>
                                        </li> --}}
                                    </ul>
                                </div>
                            </div>
                            <div class="tab-content">
                                {{-- <div class="tab-pane" id="tab-finish-sorting">
                                    <div class="table-responsive-xl">
                                        <table class="display table w-100 table-finish-sorting">
                                            <thead>
                                                <tr>
                                                    <th>
                                                        <div class="custom-control custom-control-sm custom-checkbox">
                                                            <input type="checkbox" class="custom-control-input finish-sorting-check-all form-control" id="finish-sorting-check-all">
                                                            <label class="custom-control-label" for="finish-sorting-check-all"></label>
                                                        </div>
                                                    </th>
                                                    <th>No. Sak</th>
                                                    <th>Barcode</th>
                                                    <th>By Product</th>
                                                    <th>Berat Bruto (Setelah Sortir = Kg)</th>
                                                    <th>Berat Keranjang (Kg)</th>
                                                    <th>Berat Netto (Setelah Sortir = Kg)</th>
                                                    <th>Status</th>
                                                </tr>
                                            </thead>
                                            <tbody class="table-body"></tbody>
                                        </table>
                                    </div>
                                    <div class="form-group text-right mt-3">
                                        <button type="button" data-dismiss="modal" data-toggle="modal" class="btn btn-lg btn-outline-light button-finish-sorting-reset">Batal</button>
                                        <button type="submit" class="button-finish-sorting-save btn btn-lg btn-primary">Simpan</button>
                                    </div>
                                </div> --}}
                                <div class="tab-pane active" id="tab-reject-sorting">
                                    <div class="table-responsive-xl">
                                        <table class="display table w-100 table-reject-sorting">
                                            <thead>
                                                <tr>
                                                    <th>
                                                        <div class="custom-control custom-control-sm custom-checkbox">
                                                            <input type="checkbox" class="custom-control-input reject-sorting-check-all form-control" id="reject-sorting-check-all">
                                                            <label class="custom-control-label" for="reject-sorting-check-all"></label>
                                                        </div>
                                                    </th>
                                                    <th>No. Sak</th>
                                                    <th>Barcode</th>
                                                    <th>By Product</th>
                                                    <th>Berat Bruto (Setelah Sortir = Kg)</th>
                                                    <th>Berat Keranjang (Kg)</th>
                                                    <th>Berat Netto (Setelah Sortir = Kg)</th>
                                                    <th>Status</th>
                                                </tr>
                                            </thead>
                                            <tbody class="table-body"></tbody>
                                        </table>
                                    </div>
                                    <div class="form-group text-right mt-3">
                                        <button type="button" data-dismiss="modal" data-toggle="modal" class="btn btn-lg btn-outline-light button-reject-sorting-reset">Batal</button>
                                        <button type="submit" class="button-reject-sorting-save btn btn-lg btn-primary">Simpan</button>
                                    </div>
                                </div>
                                {{-- <div class="tab-pane" id="tab-finish-cutting">
                                    <div class="table-responsive-xl">
                                        <table class="display table w-100 table-finish-cutting">
                                            <thead>
                                                <tr>
                                                    <th>
                                                        <div class="custom-control custom-control-sm custom-checkbox">
                                                            <input type="checkbox" class="custom-control-input finish-cutting-check-all form-control" id="finish-cutting-check-all">
                                                            <label class="custom-control-label" for="finish-cutting-check-all"></label>
                                                        </div>
                                                    </th>
                                                    <th>No. Sak</th>
                                                    <th>Barcode</th>
                                                    <th>By Product</th>
                                                    <th>Berat Bruto (Setelah Sortir = Kg)</th>
                                                    <th>Berat Keranjang (Kg)</th>
                                                    <th>Berat Netto (Setelah Sortir = Kg)</th>
                                                    <th>Status</th>
                                                </tr>
                                            </thead>
                                            <tbody class="table-body"></tbody>
                                        </table>
                                    </div>
                                    <div class="form-group text-right mt-3">
                                        <button type="button" data-dismiss="modal" data-toggle="modal" class="btn btn-lg btn-outline-light button-finish-cutting-reset">Batal</button>
                                        <button type="submit" class="button-finish-cutting-save btn btn-lg btn-primary">Simpan</button>
                                    </div>
                                </div>
                                <div class="tab-pane" id="tab-reject-cutting">
                                    <div class="table-responsive-xl">
                                        <table class="display table w-100 table-reject-cutting">
                                            <thead>
                                                <tr>
                                                    <th>
                                                        <div class="custom-control custom-control-sm custom-checkbox">
                                                            <input type="checkbox" class="custom-control-input reject-cutting-check-all form-control" id="reject-cutting-check-all">
                                                            <label class="custom-control-label" for="reject-cutting-check-all"></label>
                                                        </div>
                                                    </th>
                                                    <th>No. Sak</th>
                                                    <th>Barcode</th>
                                                    <th>By Product</th>
                                                    <th>Berat Bruto (Setelah Sortir = Kg)</th>
                                                    <th>Berat Keranjang (Kg)</th>
                                                    <th>Berat Netto (Setelah Sortir = Kg)</th>
                                                    <th>Status</th>
                                                </tr>
                                            </thead>
                                            <tbody class="table-body"></tbody>
                                        </table>
                                    </div>
                                    <div class="form-group text-right mt-3">
                                        <button type="button" data-dismiss="modal" data-toggle="modal" class="btn btn-lg btn-outline-light button-reject-cutting-reset">Batal</button>
                                        <button type="submit" class="button-reject-cutting-save btn btn-lg btn-primary">Simpan</button>
                                    </div>
                                </div> --}}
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
    <script src="https:cdn.datatables.net/1.12.1/js/jquery.dataTables.min.js"></script>
    <script src="https:cdn.datatables.net/1.12.1/js/dataTables.bootstrap4.min.js"></script>
    <script src="{{ asset('lib/js/rowsgroup.datatable.min.js') }}"></script>
    <script>
        function reloadCountReprocess(data) {
            $.ajaxSetup({
                headers: {
                    'csrftoken': '{{ csrf_token() }}'
                }
            });
            var token = '{{ Session::token() }}';
            $.ajax({
                url: '{{ route('count-reproses', ['id' => $dataShareLine->id, 'idp' => $dataReprocess->id, 'idl' => $dataReprocess->id_label]) }}',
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

        function reloadSumFinishReprocess(data) {
            $.ajaxSetup({
                headers: {
                    'csrftoken': '{{ csrf_token() }}'
                }
            });
            var token = '{{ Session::token() }}';
            $.ajax({
                url: '{{ route('finish-reproses', ['id' => $dataShareLine->id, 'idp' => $dataReprocess->id, 'idl' => $dataReprocess->id_label]) }}',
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

        function reloadSumRejectReprocess(data) {
            $.ajaxSetup({
                headers: {
                    'csrftoken': '{{ csrf_token() }}'
                }
            });
            var token = '{{ Session::token() }}';
            $.ajax({
                url: '{{ route('reject-reproses', ['id' => $dataShareLine->id, 'idp' => $dataReprocess->id, 'idl' => $dataReprocess->id_label]) }}',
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

        function reloadSumShrinkReprocess(data) {
            $.ajaxSetup({
                headers: {
                    'csrftoken': '{{ csrf_token() }}'
                }
            });
            var token = '{{ Session::token() }}';
            $.ajax({
                url: '{{ route('shrink-reproses', ['id' => $dataShareLine->id, 'idp' => $dataReprocess->id, 'idl' => $dataReprocess->id_label]) }}',
                method: 'GET',
                _token: token,
                data: {},
                async: true,
                dataType: 'json',
                beforeSend: function() {
                    $('.total-shrink').html();
                },
                success: function(data) {
                    $('.total-shrink').html(data.count);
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
            $('.button-reject-sorting-save').attr('disabled', 'disabled');
            /* var table_finish = $('.table-finish').DataTable({
                autoWidth: true,
                processing: true,
                serverSide: true,
                ajax: '{{ route('all-finish-reproses', ['id' => $dataShareLine->id, 'idp' => $dataReprocess->id, 'idl' => $dataReprocess->id_label]) }}',
                headers: {
                    'CSRFToken': token
                },
                columns: [{
                        data: 'no_bagian',
                        name: 'reprocesses.no_bagian',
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
                        data: 'produk_bahan_baku',
                        name: 'reprocesses.produk_bahan_baku',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'sorting_netto',
                        name: 'sorting_netto',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'berat_bruto_reproses',
                        name: 'reprocesses.berat_bruto_reproses',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'berat_keranjang_reproses',
                        name: 'reprocesses.berat_keranjang_reproses',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'berat_netto_reproses',
                        name: 'reprocesses.berat_netto_reproses',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'berat_susut_reproses',
                        name: 'reprocesses.susut_reproses',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'status',
                        name: 'reprocesses.status',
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
                    },
                    {
                        data: 'reprocess',
                        name: 'reprocess',
                        orderable: false,
                        searchable: false
                    }
                ],
                rowsGroup: [0, 1]
            }); */
            var table_reject = $('.table-reject').DataTable({
                autoWidth: true,
                processing: true,
                serverSide: true,
                ajax: '{{ route('all-reject-reproses', ['id' => $dataShareLine->id, 'idp' => $dataReprocess->id, 'idl' => $dataReprocess->id_label]) }}',
                headers: {
                    'CSRFToken': token
                },
                columns: [{
                        data: 'no_bagian',
                        name: 'reprocesses.no_bagian',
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
                        data: 'produk_bahan_baku',
                        name: 'reprocesses.produk_bahan_baku',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'sorting_netto',
                        name: 'sorting_netto',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'berat_bruto_reproses',
                        name: 'reprocesses.berat_bruto_reproses',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'berat_keranjang_reproses',
                        name: 'reprocesses.berat_keranjang_reproses',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'berat_netto_reproses',
                        name: 'reprocesses.berat_netto_reproses',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'susut_reproses',
                        name: 'reprocesses.susut_reproses',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'status',
                        name: 'reprocesses.status',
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
                ],
                rowsGroup: [0, 1]
            });
            /* var table_finish_sorting = $('.table-finish-sorting').DataTable({
                autoWidth: true,
                processing: true,
                serverSide: true,
                ajax: '{{ route('sorting-finish-reproses', ['id' => $dataShareLine->id, 'idp' => $dataReprocess->id, 'idl' => $dataReprocess->id_label]) }}',
                headers: {
                    'CSRFToken': token
                },
                columns: [{
                        data: 'check',
                        name: 'check',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'no_bagian',
                        name: 'sortings.no_bagian',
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
                        data: 'produk_bahan_baku',
                        name: 'sortings.produk_bahan_baku',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'berat_bruto_sorting',
                        name: 'sortings.berat_bruto_sorting',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'berat_keranjang_sorting',
                        name: 'sortings.berat_keranjang_sorting',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'berat_netto_sorting',
                        name: 'sortings.berat_netto_sorting',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'status',
                        name: 'sortings.status',
                        orderable: true,
                        searchable: true
                    },
                ],
                rowsGroup: [1, 2]
            }); */
            var table_reject_sorting = $('.table-reject-sorting').DataTable({
                autoWidth: true,
                processing: true,
                serverSide: true,
                ajax: '{{ route('sorting-reject-reproses', ['id' => $dataShareLine->id, 'idp' => $dataReprocess->id, 'idl' => $dataReprocess->id_label]) }}',
                headers: {
                    'CSRFToken': token
                },
                columns: [{
                        data: 'check',
                        name: 'check',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'no_bagian',
                        name: 'sortings.no_bagian',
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
                        data: 'produk_bahan_baku',
                        name: 'sortings.produk_bahan_baku',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'berat_bruto_sorting',
                        name: 'sortings.berat_bruto_sorting',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'berat_keranjang_sorting',
                        name: 'sortings.berat_keranjang_sorting',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'berat_netto_sorting',
                        name: 'sortings.berat_netto_sorting',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'status',
                        name: 'sortings.status',
                        orderable: true,
                        searchable: true
                    },
                ],
                rowsGroup: [1, 2]
            });
            /* var table_finish_cutting = $('.table-finish-cutting').DataTable({
                autoWidth: true,
                processing: true,
                serverSide: true,
                ajax: '{{ route('cutting-finish-reproses', ['id' => $dataShareLine->id, 'idp' => $dataReprocess->id, 'idl' => $dataReprocess->id_label]) }}',
                headers: {
                    'CSRFToken': token
                },
                columns: [{
                        data: 'check',
                        name: 'check',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'no_bagian',
                        name: 'cuttings.no_bagian',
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
                        data: 'produk_bahan_baku',
                        name: 'cuttings.produk_bahan_baku',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'berat_bruto_cutting',
                        name: 'cuttings.berat_bruto_cutting',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'berat_keranjang_cutting',
                        name: 'cuttings.berat_keranjang_cutting',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'berat_netto_cutting',
                        name: 'cuttings.berat_netto_cutting',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'status',
                        name: 'cuttings.status',
                        orderable: true,
                        searchable: true
                    },
                ],
                rowsGroup: [1, 2]
            });
            var table_reject_cutting = $('.table-reject-cutting').DataTable({
                autoWidth: true,
                processing: true,
                serverSide: true,
                ajax: '{{ route('cutting-reject-reproses', ['id' => $dataShareLine->id, 'idp' => $dataReprocess->id, 'idl' => $dataReprocess->id_label]) }}',
                headers: {
                    'CSRFToken': token
                },
                columns: [{
                        data: 'check',
                        name: 'check',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'no_bagian',
                        name: 'cuttings.no_bagian',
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
                        data: 'produk_bahan_baku',
                        name: 'cuttings.produk_bahan_baku',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'berat_bruto_cutting',
                        name: 'cuttings.berat_bruto_cutting',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'berat_keranjang_cutting',
                        name: 'cuttings.berat_keranjang_cutting',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'berat_netto_cutting',
                        name: 'cuttings.berat_netto_cutting',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'status',
                        name: 'cuttings.status',
                        orderable: true,
                        searchable: true
                    },
                ],
                rowsGroup: [1, 2]
            }); */
            /* $(document).on('click', '.tab-finish-sorting-toggler', function(e) {
                e.preventDefault();
                $('.table-finish').DataTable().ajax.reload(null, false);
                $('.table-reject').DataTable().ajax.reload(null, false);
                $('.table-finish-sorting').DataTable().ajax.reload(null, false);
                $('.table-reject-sorting').DataTable().ajax.reload(null, false);
                $('.table-finish-cutting').DataTable().ajax.reload(null, false);
                $('.table-reject-cutting').DataTable().ajax.reload(null, false);
                reloadCountReprocess();
                reloadSumFinishReprocess();
                reloadSumRejectReprocess();
                reloadSumShrinkReprocess();
            }); */
            $(document).on('click', '.tab-reject-sorting-toggler', function(e) {
                e.preventDefault();
                //$('.table-finish').DataTable().ajax.reload(null, false);
                $('.table-reject').DataTable().ajax.reload(null, false);
                //$('.table-finish-sorting').DataTable().ajax.reload(null, false);
                $('.table-reject-sorting').DataTable().ajax.reload(null, false);
                /* $('.table-finish-cutting').DataTable().ajax.reload(null, false);
                $('.table-reject-cutting').DataTable().ajax.reload(null, false); */
                reloadCountReprocess();
                reloadSumFinishReprocess();
                reloadSumRejectReprocess();
                reloadSumShrinkReprocess();
            });
            /* $(document).on('click', '.tab-finish-cutting-toggler', function(e) {
                e.preventDefault();
                $('.table-finish').DataTable().ajax.reload(null, false);
                $('.table-reject').DataTable().ajax.reload(null, false);
                $('.table-susut').DataTable().ajax.reload(null, false);
                $('.table-finish-sorting').DataTable().ajax.reload(null, false);
                $('.table-reject-sorting').DataTable().ajax.reload(null, false);
                $('.table-finish-cutting').DataTable().ajax.reload(null, false);
                $('.table-reject-cutting').DataTable().ajax.reload(null, false);
                reloadCountReprocess();
                reloadSumFinishReprocess();
                reloadSumRejectReprocess();
                reloadSumShrinkReprocess();
            });
            $(document).on('click', '.tab-reject-cutting-toggler', function(e) {
                e.preventDefault();
                $('.table-finish').DataTable().ajax.reload(null, false);
                $('.table-reject').DataTable().ajax.reload(null, false);
                $('.table-susut').DataTable().ajax.reload(null, false);
                $('.table-finish-sorting').DataTable().ajax.reload(null, false);
                $('.table-reject-sorting').DataTable().ajax.reload(null, false);
                $('.table-finish-cutting').DataTable().ajax.reload(null, false);
                $('.table-reject-cutting').DataTable().ajax.reload(null, false);
                reloadCountReprocess();
                reloadSumFinishReprocess();
                reloadSumRejectReprocess();
                reloadSumShrinkReprocess();
            }); */
            $('.table tbody').on('click', '.sorting-reject-checker', function() {
                if ($(this).prop('checked') != true) {
                    $('.reject-sorting-check-all').prop('checked', false);
                }
                let all_checked = $('.table tbody .sorting-reject-checker:checked');
                let status_print = (all_checked.length > 0);
                $('.button-reject-sorting-save').prop('disabled', !status_print);
            });
            $(document).on('click', '.reject-sorting-check-all', function() {
                var checkAll = $('.reject-sorting-check-all').prop('checked');
                if (checkAll) {
                    $('.sorting-reject-checker').prop('checked', true);
                    $('.button-reject-sorting-save').removeAttr('disabled', 'disabled');
                } else {
                    $('.sorting-reject-checker').prop('checked', false);
                    $('.button-reject-sorting-save').attr('disabled', 'disabled');
                }
            });
            $(document).on('click', '.button-reject-sorting-save', function(e) {
                e.preventDefault();
                var check_product_data = [];
                $('.checker:checked').each(function(e) {
                    check_product_data.push($(this).data('id'));
                });
                separator = ',';
                var product_lists = check_product_data.join(separator);
                var array_product_lists = product_lists.split(',');
                var url_add = "{{ route('add-sorting-reject-reproses', ['id' => $dataShareLine->id, 'idp' => $dataReprocess->id, 'idl' => $dataReprocess->id_label]) }}";
                $.ajax({
                    url: url_add,
                    type: 'GET',
                    _token: token,
                    enctype: 'multipart/form-data',
                    data: {
                        'reject_product_sorting_lists': array_product_lists,
                    },
                    async: true,
                    dataType: 'json',
                    beforeSend: function() {},
                    success: function(data) {
                        if (data.code == 0) {
                            //$('.table-finish').DataTable().ajax.reload(null, false);
                            $('.table-reject').DataTable().ajax.reload(null, false);
                            //$('.table-finish-sorting').DataTable().ajax.reload(null, false);
                            $('.table-reject-sorting').DataTable().ajax.reload(null, false);
                            /* $('.table-finish-cutting').DataTable().ajax.reload(null, false);
                            $('.table-reject-cutting').DataTable().ajax.reload(null, false); */
                            reloadCountReprocess();
                            reloadSumFinishReprocess();
                            reloadSumRejectReprocess();
                            reloadSumShrinkReprocess();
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
                            //$('.table-finish').DataTable().ajax.reload(null, false);
                            $('.table-reject').DataTable().ajax.reload(null, false);
                            //$('.table-finish-sorting').DataTable().ajax.reload(null, false);
                            $('.table-reject-sorting').DataTable().ajax.reload(null, false);
                            /* $('.table-finish-cutting').DataTable().ajax.reload(null, false);
                            $('.table-reject-cutting').DataTable().ajax.reload(null, false); */
                            reloadCountReprocess();
                            reloadSumFinishReprocess();
                            reloadSumRejectReprocess();
                            reloadSumShrinkReprocess();
                            $('.button-close-modal').trigger('click');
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
                        //clearconsole();
                    }
                });
            });

            $(document).on('input', '.input-control', function() {
                /* var idx = $(this).data('idx');
                var idxmax = 0;
                $(".table tr td input[data-idx]").each(function() {
                    var value = $(this).attr("data-idx");
                    idxmax = idxmax < value ? value : idxmax;
                }); */
                var idx = $(this).data('id');
                var idxmax = 0;
                $(".table tr td input[data-id]").each(function() {
                    var value = $(this).attr("data-id");
                    idxmax = idxmax < value ? value : idxmax;
                });
                var reject_berat_netto_sorting = parseFloat($('#reject-berat-netto-sorting-' + idx).val()) || 0;
                var reject_berat_bruto = parseFloat($('#reject-berat-bruto-reproses-' + idx).val()) || 0;
                var reject_berat_timbangan = parseFloat($('#reject-berat-keranjang-reproses-' + idx)
                    .val()) || 0;
                var reject_berat_netto = parseFloat($('#reject-berat-netto-reproses-' + idx).val()) || 0;
                var total_netto_reject = reject_berat_bruto - reject_berat_timbangan;
                var total_susut = reject_berat_netto_sorting - total_netto_reject;
                $('#reject-berat-netto-reproses-' + idx).val(total_netto_reject);
                $('#reject-susut-reproses-' + idx).val(total_susut);
                $('#reject-berat-bruto-reproses-' + idx).on('click', function() {
                    $(this).select().val('');
                }).on('change', function() {
                    $('#reject-berat-netto-reproses-' + idx).val(total_netto_reject);
                    $('#reject-susut-reproses-' + idx).val(total_susut);
                }).on('keyup', function() {
                    let inputStart, inputStop;
                    $('#reject-berat-bruto-reproses-' + idx)[0].onpaste = e => e.preventDefault();
                    var lastInput;
                    let checkValidity = () => {
                        if ($('#reject-berat-bruto-reproses-' + idx).val().length < 1) {
                            $('#reject-berat-bruto-reproses-' + idx).val('');
                        } else {}
                        timeout = false;
                    }
                    let timeout = false;
                    $('#reject-berat-bruto-reproses-' + idx).keypress(function(e) {
                        if (performance.now() - lastInput > 50) {
                            $('#reject-berat-bruto-reproses-' + idx).val('');
                        }
                        lastInput = performance.now();
                        if (!timeout) {
                            timeout = setTimeout(checkValidity, 50);
                        }
                    });
                    $('#reject-berat-netto-reproses-' + idx).val(total_netto_reject);
                    $('#reject-susut-reproses-' + idx).val(total_susut);
                    $('#reject-print-button-' + idx).removeClass('disabled').removeAttr('disabled',
                        'disabled').html('<em class="icon ni ni-printer-fill"></em>');
                });
            });
            $(document).on('click', '.printed', function(e) {
                e.preventDefault();
                /* var sid = $(this).closest('tr').find('#loop-delete').val();
                var zid = $(this).closest('tr').find('#zid').val(); */
                var sid = $(this).data('idx');
                var zid = $(this).data('id');
                var berat_bruto_reproses = $(this).closest('tr').find('.berat-bruto-reproses').val();
                var berat_keranjang_reproses = $(this).closest('tr').find('.berat-keranjang-reproses').val();
                var berat_netto_reproses = $(this).closest('tr').find('.berat-netto-reproses').val();
                var url_save = '{{ route('tambah-reproses', ['id' => $dataShareLine->id, 'idp' => $dataReprocess->id, 'idl' => $dataReprocess->id_label, ':sid', ':zid']) }}';
                url_save = url_save.replace(':sid', sid);
                url_save = url_save.replace(':zid', zid);
                $.ajax({
                    url: url_save,
                    type: 'GET',
                    _token: token,
                    enctype: 'multipart/form-data',
                    data: {
                        berat_bruto_reproses: berat_bruto_reproses,
                        berat_keranjang_reproses: berat_keranjang_reproses,
                        berat_netto_reproses: berat_netto_reproses,
                    },
                    dataType: 'json',
                    async: true,
                    beforeSend: function() {},
                    success: function(data) {
                        if (data.code == 0) {
                            //$('.table-finish').DataTable().ajax.reload(null, false);
                            $('.table-reject').DataTable().ajax.reload(null, false);
                            //$('.table-finish-sorting').DataTable().ajax.reload(null, false);
                            $('.table-reject-sorting').DataTable().ajax.reload(null, false);
                            /* $('.table-finish-cutting').DataTable().ajax.reload(null, false);
                            $('.table-reject-cutting').DataTable().ajax.reload(null, false); */
                            reloadCountReprocess();
                            reloadSumFinishReprocess();
                            reloadSumRejectReprocess();
                            reloadSumShrinkReprocess();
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
                            //$('.table-finish').DataTable().ajax.reload(null, false);
                            $('.table-reject').DataTable().ajax.reload(null, false);
                            //$('.table-finish-sorting').DataTable().ajax.reload(null, false);
                            $('.table-reject-sorting').DataTable().ajax.reload(null, false);
                            /* $('.table-finish-cutting').DataTable().ajax.reload(null, false);
                            $('.table-reject-cutting').DataTable().ajax.reload(null, false); */
                            reloadCountReprocess();
                            reloadSumFinishReprocess();
                            reloadSumRejectReprocess();
                            reloadSumShrinkReprocess();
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
                $(this).closest('.berat-bruto-cutting').attr('readonly', 'readonly');
                $(this).closest('.berat-keranjang-cutting').attr('readonly', 'readonly');
                $(this).closest('.printed').html('<em class="icon ni ni-check"></em>');
                if ($(this).closest('.printed').html() == '<em class="icon ni ni-printer-fill"></em>') {
                    $('.save-all-row').attr('disabled', 'disabled').attr('title',
                        'Anda harus mengisi dan print beberapa label terlebih dahulu');
                } else {
                    $('.save-all-row').removeAttr('disabled', 'disabled').removeAttr('title',
                        'Anda harus mengisi dan print beberapa label terlebih dahulu');
                }
            });
            $(document).on('click', '.reset-selected-row', function(e) {
                e.preventDefault();
                /* var sid = $(this).closest('tr').find('#loop-delete').val();
                var zid = $(this).closest('tr').find('#zid').val(); */
                var sid = $(this).data('idx');
                var zid = $(this).data('id');
                var url_delete = '{{ route('hapus-reproses', ['id' => $dataShareLine->id, 'idp' => $dataReprocess->id, 'idl' => $dataReprocess->id_label, ':sid', ':zid']) }}';
                url_delete = url_delete.replace(':sid', sid);
                url_delete = url_delete.replace(':zid', zid);
                $.ajax({
                    url: url_delete,
                    type: 'GET',
                    _token: token,
                    enctype: 'multipart/form-data',
                    data: {
                        no_bagian: sid,
                        id: zid
                    },
                    dataType: 'json',
                    async: true,
                    beforeSend: function() {},
                    success: function(data) {
                        if (data.code == 0) {
                            //$('.table-finish').DataTable().ajax.reload(null, false);
                            $('.table-reject').DataTable().ajax.reload(null, false);
                            //$('.table-finish-sorting').DataTable().ajax.reload(null, false);
                            $('.table-reject-sorting').DataTable().ajax.reload(null, false);
                            /* $('.table-finish-cutting').DataTable().ajax.reload(null, false);
                            $('.table-reject-cutting').DataTable().ajax.reload(null, false); */
                            reloadCountReprocess();
                            reloadSumFinishReprocess();
                            reloadSumRejectReprocess();
                            reloadSumShrinkReprocess();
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
                            //$('.table-finish').DataTable().ajax.reload(null, false);
                            $('.table-reject').DataTable().ajax.reload(null, false);
                            //$('.table-finish-sorting').DataTable().ajax.reload(null, false);
                            $('.table-reject-sorting').DataTable().ajax.reload(null, false);
                            /* $('.table-finish-cutting').DataTable().ajax.reload(null, false);
                            $('.table-reject-cutting').DataTable().ajax.reload(null, false); */
                            reloadCountReprocess();
                            reloadSumFinishReprocess();
                            reloadSumRejectReprocess();
                            reloadSumShrinkReprocess();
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
            $(document).on('click', '.save-all-row', function(e) {
                e.preventDefault();
                var url_save_all =
                    '{{ route('ultraviolet', ['id' => $dataShareLine->id, 'idp' => $dataReprocess->id, 'idl' => $dataReprocess->id_label]) }}';
                window.location.href = url_save_all;
            });
        });
    </script>
@endsection
