@extends('layouts.app')

@section('title-page')
    Re-Proses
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
                                        <h3 class="nk-block-title page-title">
                                            <a onclick="history.back()">
                                                <em class="icon ni ni-chevron-left-c mr-3"></em>
                                            </a>
                                            Re-Proses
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
                                                                <h5 class="card-title">{{ $dataReprocess->kode_bahan_baku }} -
                                                                    {{ $dataReprocess->nama_bahan_baku }}</h5>
                                                                <p class="card-text"><em class="icon ni ni-user-alt mr-2"></em>{{ $dataReprocess->kode_supplier }}
                                                                    - {{ $dataReprocess->nama_supplier }}
                                                                </p>
                                                            </div>
                                                            <div class="col-xl-6 text-right">
                                                                <h5 class="card-title">Total Karung :
                                                                    <b class="total-sack">
                                                                        @if (empty($countTotalReprocess))
                                                                            0
                                                                        @else
                                                                            {{ $countTotalReprocess }}
                                                                        @endif
                                                                    </b>
                                                                    Bag
                                                                </h5>
                                                            </div>
                                                        </div>
                                                        <div class=" my-3">
                                                            <div class="row g-4">
                                                                <div class="col-sm-4">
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
                                                                            Total Berat Finish Goods
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="col-sm-4">
                                                                    <div class="nk-order-ovwg-data  border-lighter rounded-lg">
                                                                        <div class="amount text-dark">
                                                                            <b class="total-reject">
                                                                                @if (empty($sumTotalRejectReprocess))
                                                                                    0
                                                                                @else
                                                                                    {{ $sumTotalRejectReprocess }}
                                                                                @endif
                                                                            </b>
                                                                            <small class="currenct currency-usd">Kg</small>
                                                                        </div>
                                                                        <div class="title"><em class="icon ni ni-unarchive text-danger"></em>Total
                                                                            Berat Reject</div>
                                                                    </div>
                                                                </div>
                                                                <div class="col-sm-4">
                                                                    <div class="nk-order-ovwg-data border-lighter rounded-lg">
                                                                        <div class="amount text-dark">
                                                                            <b class="total-shrink">
                                                                                @if (empty($sumTotalShrinkReprocess))
                                                                                    0
                                                                                @else
                                                                                    {{ $sumTotalShrinkReprocess }}
                                                                                @endif
                                                                            </b>
                                                                            <small class="currenct currency-usd">Kg</small>
                                                                        </div>
                                                                        <div class="title"><em class="icon ni ni-archived text-primary"></em>Total
                                                                            Berat Susut</div>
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
                                                    <div class="col-lg-8">
                                                        <ul class="nav nav-tabs">
                                                            <li class="nav-item">
                                                                <a class="nav-link active tab-net-toggler" data-toggle="tab" href="#tab-finish">Finish Goods</a>
                                                            </li>
                                                            <li class="nav-item">
                                                                <a class="nav-link tab-gross-toggler" data-toggle="tab" href="#tab-reject">Reject</a>
                                                            </li>
                                                        </ul>
                                                    </div>
                                                    <div class="col-lg-4 mt-3 mb-3">
                                                        <div class="row">
                                                            <div class="col-lg-6 text-left">
                                                                <button type="button" data-target="#modal-add-karung" data-toggle="modal" class="btn mx-2 btn-primary mb-4 btn-block">
                                                                    <em class="icon ni ni-search"></em>
                                                                    <span>Cari By Product</span>
                                                                </button>
                                                            </div>
                                                            <div class="col-lg-6 text-right">
                                                                <button type="button" class="save-all-row btn btn-secondary btn-block mb-4">
                                                                    <em class="icon ni ni-light-fill"></em>
                                                                    <span>Next UV</span>
                                                                </button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="tab-content">
                                                    <div class="tab-pane active" id="tab-finish">
                                                        <div class="table-responsive-xl">
                                                            <table class="display table w-100 table-finish">
                                                                <thead>
                                                                    <tr>
                                                                        <th>No.</th>
                                                                        <th>Label</th>
                                                                        <th>By Product</th>
                                                                        <th>Berat Netto (Sortir)</th>
                                                                        <th>Berat Bruto (Kg)</th>
                                                                        <th>Berat Keranjang (Kg)</th>
                                                                        <th>Berat Netto (Kg)</th>
                                                                        <th>Susut</th>
                                                                        <th>Status</th>
                                                                        <th>Simpan</th>
                                                                        <th>Aksi</th>
                                                                        <th>Re-Proses</th>
                                                                    </tr>
                                                                </thead>
                                                                <tbody class="table-body">
                                                                    {{-- <tr>
                                                                        <td rowspan="3">1</td>
                                                                        <td rowspan="3">R2.CL.KDK.1/1</td>
                                                                        <td>Pala Utuh</td>
                                                                        <td><input type="number" class="form-control" disabled></td>
                                                                        <td><input type="number" class="form-control">
                                                                        </td>
                                                                        <td><input type="number" class="form-control">
                                                                        </td>
                                                                        <td><input type="number" class="form-control" disabled></td>
                                                                        <td><input type="number" class="form-control" disabled></td>
                                                                        <td><span class="badge badge-primary">UV</span>
                                                                        </td>
                                                                        <td><button class="btn btn-primary btn-md"><em class="icon ni ni-check"></em></button>
                                                                        </td>
                                                                        <td><button class="btn btn-danger btn-md"><em class="icon ni ni-delete"></em></button>
                                                                        </td>
                                                                        <td rowspan="3"><button class="btn btn-secondary btn-md"><em class="icon ni ni-reload-alt"></em></button>
                                                                        </td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td>Pala Utuh</td>
                                                                        <td><input type="number" class="form-control" disabled></td>
                                                                        <td><input type="number" class="form-control">
                                                                        </td>
                                                                        <td><input type="number" class="form-control">
                                                                        </td>
                                                                        <td><input type="number" class="form-control" disabled></td>
                                                                        <td><input type="number" class="form-control" disabled></td>
                                                                        <td><span class="badge badge-primary">UV</span>
                                                                        </td>
                                                                        <td><button class="btn btn-primary btn-md"><em class="icon ni ni-check"></em></button>
                                                                        </td>
                                                                        <td><button class="btn btn-danger btn-md"><em class="icon ni ni-delete"></em></button>
                                                                        </td>

                                                                    </tr>
                                                                    <tr>
                                                                        <td>Pala Utuh</td>
                                                                        <td><input type="number" class="form-control" disabled></td>
                                                                        <td><input type="number" class="form-control">
                                                                        </td>
                                                                        <td><input type="number" class="form-control">
                                                                        </td>
                                                                        <td><input type="number" class="form-control" disabled></td>
                                                                        <td><input type="number" class="form-control" disabled></td>
                                                                        <td><span class="badge badge-primary">UV</span>

                                                                        </td>
                                                                        <td><button class="btn btn-primary btn-md"><em class="icon ni ni-check"></em></button>
                                                                        </td>
                                                                        <td><button class="btn btn-danger btn-md"><em class="icon ni ni-delete"></em></button>
                                                                        </td>
                                                                    </tr> --}}
                                                                </tbody>
                                                            </table>
                                                        </div>
                                                    </div>
                                                    <div class="tab-pane" id="tab-reject">
                                                        <div class="table-responsive-xl">
                                                            <table class="display table w-100 table-finish">
                                                                <thead>
                                                                    <tr>
                                                                        <th>No.</th>
                                                                        <th>Label</th>
                                                                        <th>By Product</th>
                                                                        <th>Berat Netto (Sortir)</th>
                                                                        <th>Berat Bruto (Kg)</th>
                                                                        <th>Berat Keranjang (Kg)</th>
                                                                        <th>Berat Netto (Kg)</th>
                                                                        <th>Susut</th>
                                                                        <th>Status</th>
                                                                        <th>Simpan</th>
                                                                        <th>Aksi</th>
                                                                        <th>Re-Proses</th>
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
                                        <li class="nav-item">
                                            <a class="nav-link active tab-finish-sorting-toggler" data-toggle="tab" href="#tab-finish-sorting">(Sortir) Finish Goods</a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link tab-reject-sorting-toggler" data-toggle="tab" href="#tab-reject-sorting">(Sortir) Reject</a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link tab-finish-cutting-toggler" data-toggle="tab" href="#tab-finish-cutting">(Cutting) Finish Goods</a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link tab-reject-cutting-toggler" data-toggle="tab" href="#tab-reject-cutting">(Cutting) Reject</a>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                            <div class="tab-content">
                                <div class="tab-pane active" id="tab-finish-sorting">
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
                                </div>
                                <div class="tab-pane" id="tab-reject-sorting">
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
                                <div class="tab-pane" id="tab-finish-cutting">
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
                                </div>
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
            var table_finish = $('.table-finish').DataTable({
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
            });
            var table_finish = $('.table-reject').DataTable({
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
            });
            var table_finish_sorting = $('.table-finish-sorting').DataTable({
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
            });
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
            var table_finish_cutting = $('.table-finish-cutting').DataTable({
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
            });
            $(document).on('click', '.tab-finish-sorting-toggler', function(e) {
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
            });
            $(document).on('click', '.tab-reject-sorting-toggler', function(e) {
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
            });
            $(document).on('click', '.tab-finish-cutting-toggler', function(e) {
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
            });
            $(document).on('click', '.save-all-row', function(e) {
                e.preventDefault();
                var url_save_all = '{{ route('ultraviolet', ['id' => $dataShareLine->id, 'idp' => $dataReprocess->id, 'idl' => $dataReprocess->id_label]) }}';
                window.location.href = url_save_all;
            });
        });
    </script>
@endsection
