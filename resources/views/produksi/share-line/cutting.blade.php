@extends('layouts.app')

@section('title-page')
    Cutting [ {{ $dataShareLine->line }} ]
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
    active current-page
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
                                        <h3 class="nk-block-title page-title">
                                            <a
                                                href="{{ route('sortir', ['id' => $dataShareLine->id, 'idp' => $dataCutting->id, 'idl' => $dataCutting->id_label]) }}">
                                                <em class="icon ni ni-chevron-left-c mr-3"></em>
                                            </a>
                                            Cutting
                                        </h3>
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
                                                    <li>
                                                        <div class="drodown">
                                                            <a class="dropdown-toggle btn btn-secondary text-white"
                                                                data-toggle="modal" data-target="#print-detail"
                                                                data-toggle="dropdown"><em class="icon ni ni-printer mr-2">
                                                                </em>Export</a>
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
                                                <div class="card card-bordered">
                                                    <div
                                                        class="card-header border-bottom text-primary bg-white font-weight-bold">
                                                        <em class="icon ni ni-scan mr-2"></em>{{ $dataCutting->label }}
                                                    </div>
                                                    <div class="card-body">
                                                        <div class="row">
                                                            <div class="col-xl-6">
                                                                <h5 class="card-title">{{ $dataCutting->kode_bahan_baku }} -
                                                                    {{ $dataCutting->nama_bahan_baku }}</h5>
                                                                <p class="card-text"><em
                                                                        class="icon ni ni-user-alt mr-2"></em>{{ $dataCutting->kode_supplier }}
                                                                    - {{ $dataCutting->nama_supplier }}
                                                                </p>
                                                                <p class="card-text"><em class="icon ni ni-panel mr-2"></em>
                                                                    <button class="btn btn-sm btn-outline-secondary"
                                                                        type="button">{{ $dataShareLine->line }}</button>
                                                                </p>
                                                            </div>
                                                            <div class="col-xl-6 text-right">
                                                                <h5 class="card-title">Total :
                                                                    <b class="total-sack">0</b> Keranjang
                                                                </h5>
                                                                <h5 class="card-title">
                                                                    <li>
                                                                        <div class="drodown">
                                                                            <a href="#"
                                                                                class="dropdown-toggle btn btn-white btn-dim btn-outline-light"
                                                                                data-toggle="dropdown"><em
                                                                                    class="icon ni ni-users mr-2"></em>
                                                                                Lihat Anggota</a>
                                                                            <div class="dropdown-menu dropdown-menu-right">
                                                                                <ul class="link-list-opt no-bdr">
                                                                                    <li>
                                                                                        <a class="justify">
                                                                                            <span>
                                                                                                <strong>{{ $dataShareLine->supervisor }}</strong>
                                                                                                <figcaption
                                                                                                    class="blockquote-footer">
                                                                                                    Supervisor</figcaption>
                                                                                            </span>
                                                                                        </a>
                                                                                    </li>
                                                                                    <li>
                                                                                        <a class="justify">
                                                                                            <span>
                                                                                                <strong>{{ $dataShareLine->leader }}</strong>
                                                                                                <figcaption
                                                                                                    class="blockquote-footer">
                                                                                                    Leader</figcaption>
                                                                                            </span>
                                                                                        </a>
                                                                                    </li>
                                                                                    @foreach ($usersForLine as $usersForLine)
                                                                                        <li>
                                                                                            <a class="justify">
                                                                                                <span>
                                                                                                    <strong>{{ $usersForLine->name }}</strong>
                                                                                                    <figcaption
                                                                                                        class="blockquote-footer">
                                                                                                        Anggota</figcaption>
                                                                                                </span>
                                                                                            </a>
                                                                                        </li>
                                                                                    @endforeach
                                                                                </ul>
                                                                            </div>
                                                                        </div>
                                                                    </li>
                                                                </h5>
                                                                <div class="card-title">
                                                                    <span
                                                                        class="badge badge-outline-secondary">{{ $dataShareLine->shift }}</span>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class=" my-3">
                                                            <div class="row g-4">
                                                                <div class="col-sm-4">
                                                                    <div
                                                                        class="nk-order-ovwg-data border-lighter rounded-lg">
                                                                        <div class="amount text-dark">
                                                                            <b class="total-finish">0</b>
                                                                            <small class="currenct currency-usd">Kg</small>
                                                                        </div>
                                                                        <div class="title">
                                                                            <em
                                                                                class="icon ni ni-archive text-success"></em>
                                                                            Total Berat Finish Goods
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="col-sm-4">
                                                                    <div
                                                                        class="nk-order-ovwg-data  border-lighter rounded-lg">
                                                                        <div class="amount text-dark">
                                                                            <b class="total-reject">0 </b>
                                                                            <small class="currenct currency-usd">Kg</small>
                                                                        </div>
                                                                        <div class="title"><em
                                                                                class="icon ni ni-unarchive text-danger"></em>Total
                                                                            Berat Reject</div>
                                                                    </div>
                                                                </div>
                                                                <div class="col-sm-4">
                                                                    <div
                                                                        class="nk-order-ovwg-data border-lighter rounded-lg">
                                                                        <div class="amount text-dark">
                                                                            <b class="total-shrink">0</b>
                                                                            <small class="currenct currency-usd">Kg</small>
                                                                        </div>
                                                                        <div class="title"><em
                                                                                class="icon ni ni-archived text-primary"></em>Total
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
                                                                    <em
                                                                        class="icon ni ni-user-alt mr-2"></em>{{ $dataCutting->created_by }}<br><em
                                                                        class="icon ni ni-calendar mr-2"></em>{{ date('l, d F Y H:i:s', strtotime($dataCutting->created_at)) }}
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
                                                    <div class="col-lg-5 text-left">
                                                        <ul class="nav nav-tabs">
                                                            <li class="nav-item">
                                                                <a class="nav-link active tab-finish-toggler"
                                                                    data-toggle="tab" href="#tab-finish">Finish Goods</a>
                                                            </li>
                                                            <li class="nav-item">
                                                                <a class="nav-link tab-reject-toggler" data-toggle="tab"
                                                                    href="#tab-reject">By Product</a>
                                                            </li>
                                                            <li class="nav-item">
                                                                <a class="nav-link tab-reject-view-toggler"
                                                                    data-toggle="tab" href="#tab-reject-view">Reject</a>
                                                            </li>
                                                            <li class="nav-item">
                                                                <a class="nav-link tab-susut-toggler" data-toggle="tab"
                                                                    href="#tab-susut">Susut</a>
                                                            </li>
                                                            <li class="nav-item">
                                                                <a class="nav-link tab-tracing-toggler" data-toggle="tab"
                                                                    href="#tab-tracing">Tracing</a>
                                                            </li>
                                                        </ul>
                                                    </div>
                                                    <div class="col-lg-7 text-right">
                                                        <div class="row">
                                                            <div class="col-4">
                                                                <button type="button" data-target="#modal-add-karung"
                                                                    data-toggle="modal"
                                                                    class="add-sack mt-3 btn btn-primary btn-block">
                                                                    <em class="icon ni ni-search"></em>
                                                                    <span>Cari By Product</span>
                                                                </button>
                                                            </div>
                                                            <div class="col-4">
                                                                <button type="button"
                                                                    class="reprocess-all mt-3 btn btn-outline-secondary btn-block">
                                                                    <em class="icon ni ni-reload-alt"></em>
                                                                    <span>Cracking Ulang</span>
                                                                </button>
                                                            </div>
                                                            <div class="col-4">
                                                                <button type="button"
                                                                    class="save-all-row mt-3 btn btn-secondary btn-block">
                                                                    <em class="icon ni ni-light-fill"></em>
                                                                    <span>Next UV</span>
                                                                </button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="tab-content mt-2">
                                                    <div class="tab-pane active" id="tab-finish">
                                                        <div class="table-responsive-xl">
                                                            <table class="display table w-100 table-finish">
                                                                <thead>
                                                                    <tr>
                                                                        {{-- <th>No. Sak</th>
                                                                        <th>Barcode</th> --}}
                                                                        <th>By Product</th>
                                                                        <th>Berat Netto (Sortir)</th>
                                                                        <th>Berat Timbangan (Kg)</th>
                                                                        <th>Berat Keranjang (Kg)</th>
                                                                        <th>Berat Netto (Kg)</th>
                                                                        <th>%</th>
                                                                        <th>Susut (Kg)</th>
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
                                                        <div class="table-responsive-xl">
                                                            <table class="display table w-100 table-reject">
                                                                <thead>
                                                                    <tr>
                                                                        {{-- <th>No. Sak</th>
                                                                        <th>Barcode</th> --}}
                                                                        <th>By Product</th>
                                                                        <th>Berat Netto (Sortir)</th>
                                                                        <th>Berat Timbangan (Kg)</th>
                                                                        <th>Berat Keranjang (Kg)</th>
                                                                        <th>Berat Netto (Kg)</th>
                                                                        <th>%</th>
                                                                        <th>Susut (Kg)</th>
                                                                        <th>Status</th>
                                                                        <th>Simpan</th>
                                                                        <th>Aksi</th>
                                                                    </tr>
                                                                </thead>
                                                                <tbody class="table-body"></tbody>
                                                            </table>
                                                        </div>
                                                    </div>
                                                    <div class="tab-pane" id="tab-reject-view">
                                                        <div class="table-responsive-xl">
                                                            <table class="display table w-100 table-reject-view">
                                                                <thead>
                                                                    <tr>
                                                                        {{-- <th>No. Sak</th>
                                                                        <th>Barcode</th> --}}
                                                                        <th>By Product</th>
                                                                        <th>Berat Sebelumnya (Kg)</th>
                                                                        <th>Berat Netto (Kg)</th>
                                                                        <th>%</th>
                                                                        <th>Simpan</th>
                                                                    </tr>
                                                                </thead>
                                                                <tbody class="table-body"></tbody>
                                                            </table>
                                                        </div>
                                                    </div>
                                                    <div class="tab-pane" id="tab-susut">
                                                        <div class="table-responsive-xl">
                                                            <table class="display table w-100 table-susut">
                                                                <thead>
                                                                    <tr>
                                                                        {{-- <th>No. Sak</th>
                                                                        <th>Barcode</th> --}}
                                                                        <th>By Product</th>
                                                                        <th>Berat Netto (Finish Goods)</th>
                                                                        <th>Berat Netto (Reject)</th>
                                                                        <th>Berat Netto (Sortir)</th>
                                                                        <th>%</th>
                                                                        <th>Susut</th>
                                                                        <th>Total Susut</th>
                                                                    </tr>
                                                                </thead>
                                                                <tbody class="table-body"></tbody>
                                                            </table>
                                                        </div>
                                                    </div>
                                                    <div class="tab-pane" id="tab-tracing">
                                                        <div class="table-responsive-xl">
                                                            <table class="display table w-100 table-tracing">
                                                                <thead>
                                                                    <tr>
                                                                        {{-- <th>No. Sak</th>
                                                                        <th>Barcode</th> --}}
                                                                        <th>Nama Produk Baru</th>
                                                                        <th>Total Berat</th>
                                                                        <th>Finish Goods</th>
                                                                        <th>Reject</th>
                                                                        <th>Status</th>
                                                                        <th>Simpan</th>
                                                                        <th>Aksi</th>
                                                                    </tr>
                                                                </thead>
                                                                <tbody class="table-body">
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
                </div>
            </div>
            @include('layouts.footer')
        </div>
    </div>

    <div class="modal fade" id="modal-add-karung">
        <div class="modal-dialog modal-xl" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Cari By Product</h5>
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
                                            <a class="nav-link active tab-finish-sorting-toggler" data-toggle="tab"
                                                href="#tab-finish-sorting">Finish Goods</a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link tab-reject-sorting-toggler" data-toggle="tab"
                                                href="#tab-reject-sorting">Reject</a>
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
                                                            <input autocomplete="off" type="checkbox"
                                                                class="custom-control-input finish-check-all form-control"
                                                                id="finish-check-all">
                                                            <label class="custom-control-label"
                                                                for="finish-check-all"></label>
                                                        </div>
                                                    </th>
                                                    {{-- <th>No. Sak</th>
                                                    <th>Barcode</th> --}}
                                                    <th>By Product</th>
                                                    <th>Total Berat Bruto (Kg)</th>
                                                    {{-- <th>Total Berat Keranjang (Kg)</th> --}}
                                                    <th>Total Berat Netto (Kg)</th>
                                                    <th>Status</th>
                                                </tr>
                                            </thead>
                                            <tbody class="table-body"></tbody>
                                        </table>
                                    </div>
                                    <div class="form-group text-right mt-3">
                                        <button type="button" data-dismiss="modal" data-toggle="modal"
                                            class="btn btn-lg btn-outline-light button-finish-reset">Batal</button>
                                        <button type="submit"
                                            class="button-finish-save btn btn-lg btn-primary">Simpan</button>
                                    </div>
                                </div>
                                <div class="tab-pane" id="tab-reject-sorting">
                                    <div class="table-responsive-xl">
                                        <table class="display table w-100 table-reject-sorting">
                                            <thead>
                                                <tr>
                                                    <th>
                                                        <div class="custom-control custom-control-sm custom-checkbox">
                                                            <input autocomplete="off" type="checkbox"
                                                                class="custom-control-input reject-check-all form-control"
                                                                id="reject-check-all">
                                                            <label class="custom-control-label"
                                                                for="reject-check-all"></label>
                                                        </div>
                                                    </th>
                                                    <th>No. Sak</th>
                                                    {{-- <th>Barcode</th>
                                                    <th>By Product</th> --}}
                                                    <th>Total Berat Bruto (Setelah Sortir = Kg)</th>
                                                    {{-- <th>Total Berat Keranjang (Kg)</th> --}}
                                                    <th>Total Berat Netto (Setelah Sortir = Kg)</th>
                                                    <th>Status</th>
                                                </tr>
                                            </thead>
                                            <tbody class="table-body"></tbody>
                                        </table>
                                    </div>
                                    <div class="form-group text-right mt-3">
                                        <button type="button" data-dismiss="modal" data-toggle="modal"
                                            class="btn btn-lg btn-outline-light button-reject-reset">Batal</button>
                                        <button type="submit"
                                            class="button-reject-save btn btn-lg btn-primary">Simpan</button>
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
    <div class="modal fade" id="print-detail">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Laporan Cutting</h5>
                    <button class="close button-close-modal" data-dismiss="modal" aria-label="Close">
                        <em class="icon ni ni-cross"></em>
                    </button>
                </div>
                <div class="modal-body">
                    <form class="form-validate is-alter">
                        <div class="form-group">
                            <label class="form-label">Cetak Laporan <strong>{{ $dataCutting->label }}</strong>
                                ini?</label>
                        </div>
                        <div class="row text-right">
                            <div class="col"></div>
                            <div class="col"></div>
                            {{-- <div class="col">
                                <div class="form-group text-right mt-3">
                                    <button type="submit" class="btn btn-lg btn-danger"><em class="icon ni ni-file-pdf mr-2"></em>PDF</button>
                                </div>
                            </div> --}}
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
@endsection

@section('script')
    <script src="https://cdn.datatables.net/1.12.1/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.12.1/js/dataTables.bootstrap4.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script src="{{ asset('lib/js/rowsgroup.datatable.min.js') }}"></script>
    <script>
        function reloadCountCutting(data) {
            $.ajaxSetup({
                headers: {
                    'csrftoken': '{{ csrf_token() }}'
                }
            });
            var token = '{{ Session::token() }}';
            $.ajax({
                url: '{{ route('count-cutting', ['id' => $dataShareLine->id, 'idp' => $dataCutting->id, 'idl' => $dataCutting->id_label]) }}',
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

        function reloadSumFinishCutting(data) {
            $.ajaxSetup({
                headers: {
                    'csrftoken': '{{ csrf_token() }}'
                }
            });
            var token = '{{ Session::token() }}';
            $.ajax({
                url: '{{ route('finish-cutting', ['id' => $dataShareLine->id, 'idp' => $dataCutting->id, 'idl' => $dataCutting->id_label]) }}',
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

        function reloadSumRejectCutting(data) {
            $.ajaxSetup({
                headers: {
                    'csrftoken': '{{ csrf_token() }}'
                }
            });
            var token = '{{ Session::token() }}';
            $.ajax({
                url: '{{ route('reject-cutting', ['id' => $dataShareLine->id, 'idp' => $dataCutting->id, 'idl' => $dataCutting->id_label]) }}',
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

        function reloadSumShrinkCutting(data) {
            $.ajaxSetup({
                headers: {
                    'csrftoken': '{{ csrf_token() }}'
                }
            });
            var token = '{{ Session::token() }}';
            $.ajax({
                url: '{{ route('shrink-cutting', ['id' => $dataShareLine->id, 'idp' => $dataCutting->id, 'idl' => $dataCutting->id_label]) }}',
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

        function reloadTableTracing() {
            $.ajaxSetup({
                headers: {
                    'csrftoken': '{{ csrf_token() }}'
                }
            });
            var token = '{{ Session::token() }}';
            $.ajax({
                url: '{{ route('all-tracing-cutting', ['id' => $dataShareLine->id, 'idp' => $dataCutting->id, 'idl' => $dataCutting->id_label]) }}',
                method: 'GET',
                _token: token,
                async: true,
                iDisplayLength: 100,
                dataType: 'json',
                beforeSend: function() {
                    var table_tracing = $('.table-tracing').DataTable();
                    table_tracing.destroy();
                },
                success: function(data) {
                    table_tracing = $('.table-tracing').DataTable({
                        data: data,
                        columns: [
                            /* {
                                                            data: 'number',
                                                            orderable: false,
                                                            searchable: false
                                                        },
                                                        {
                                                            data: 'label',
                                                            orderable: true,
                                                            searchable: true
                                                        }, */
                            {
                                data: 'product',
                                orderable: true,
                                searchable: true
                            },
                            {
                                data: 'total_weight',
                                orderable: true,
                                searchable: true
                            },
                            {
                                data: 'finish_tracing',
                                orderable: true,
                                searchable: true
                            },
                            {
                                data: 'reject_tracing',
                                orderable: true,
                                searchable: true
                            },
                            {
                                data: 'status',
                                orderable: true,
                                searchable: true
                            },
                            {
                                data: 'save',
                                orderable: false,
                                searchable: false
                            },
                            {
                                data: 'reset',
                                orderable: false,
                                searchable: false
                            }
                        ]
                    });
                },
                error: function(data, xhr, status, error) {
                    errorMessageToast();
                    //error.play();
                    //clearconsole();
                }
            });
        }

        $(document).ready(function() {
            $.ajaxSetup({
                headers: {
                    'csrftoken': '{{ csrf_token() }}'
                }
            });
            var token = '{{ Session::token() }}';
            reloadCountCutting();
            reloadSumFinishCutting();
            reloadSumRejectCutting();
            reloadSumShrinkCutting();
            /* var table_tracing = $('.table-tracing').DataTable();
            table_tracing.destroy();
            reloadTableTracing(); */
            var table_finish = $('.table-finish').DataTable({
                autoWidth: true,
                processing: true,
                serverSide: true,
                iDisplayLength: 100,
                ajax: '{{ route('all-finish-cutting', ['id' => $dataShareLine->id, 'idp' => $dataCutting->id, 'idl' => $dataCutting->id_label]) }}',
                headers: {
                    'CSRFToken': token
                },
                columns: [
                    /* {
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
                                        }, */
                    {
                        data: 'produk_bahan_baku',
                        name: 'cuttings.produk_bahan_baku',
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
                        data: 'percents',
                        name: 'percents',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'susut_cutting',
                        name: 'cuttings.susut_cutting',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'status',
                        name: 'cuttings.status',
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
                /* ,
                                rowsGroup: [0, 1] */
            });
            var table_reject = $('.table-reject').DataTable({
                autoWidth: true,
                processing: true,
                serverSide: true,
                iDisplayLength: 100,
                ajax: '{{ route('all-reject-cutting', ['id' => $dataShareLine->id, 'idp' => $dataCutting->id, 'idl' => $dataCutting->id_label]) }}',
                headers: {
                    'CSRFToken': token
                },
                columns: [
                    /* {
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
                                        }, */
                    {
                        data: 'produk_bahan_baku',
                        name: 'cuttings.produk_bahan_baku',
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
                        data: 'percents',
                        name: 'percents',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'susut_cutting',
                        name: 'cuttings.susut_cutting',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'status',
                        name: 'cuttings.status',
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
                /* ,
                                rowsGroup: [0, 1] */
            });
            var table_reject_view = $('.table-reject-view').DataTable({
                autoWidth: true,
                processing: true,
                serverSide: true,
                iDisplayLength: 100,
                ajax: '{{ route('all-reject-view-cutting', ['id' => $dataShareLine->id, 'idp' => $dataCutting->id, 'idl' => $dataCutting->id_label]) }}',
                headers: {
                    'CSRFToken': token
                },
                columns: [
                    /* {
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
                                        }, */
                    {
                        data: 'produk_bahan_baku',
                        name: 'cuttings.produk_bahan_baku',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'shrink_before',
                        name: 'cuttings.susut_cutting',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'susut_cutting',
                        name: 'susut_cutting',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'percents',
                        name: 'percents',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'save',
                        name: 'save',
                        orderable: true,
                        searchable: true
                    }
                ]
                /* ,
                                rowsGroup: [0, 1] */
            });
            var table_susut = $('.table-susut').DataTable({
                autoWidth: true,
                processing: true,
                serverSide: true,
                iDisplayLength: 100,
                ajax: '{{ route('all-shrink-cutting', ['id' => $dataShareLine->id, 'idp' => $dataCutting->id, 'idl' => $dataCutting->id_label]) }}',
                columns: [
                    /* {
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
                                        }, */
                    {
                        data: 'produk_bahan_baku',
                        name: 'cuttings.produk_bahan_baku',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'finish_netto',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'reject_netto',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'sorting_netto',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'percents',
                        name: 'percents',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'susut',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'total_susut',
                        orderable: true,
                        searchable: true
                    },
                ],
                rowsGroup: [6]
            });
            var table_finish_sorting = $('.table-finish-sorting').DataTable({
                autoWidth: true,
                processing: true,
                serverSide: true,
                iDisplayLength: 100,
                ajax: '{{ route('sorting-finish-cutting', ['id' => $dataShareLine->id, 'idp' => $dataCutting->id, 'idl' => $dataCutting->id_label]) }}',
                headers: {
                    'CSRFToken': token
                },
                columns: [{
                        data: 'check',
                        name: 'check',
                        orderable: false,
                        searchable: false
                    },
                    /* {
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
                    }, */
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
                    /* {
                        data: 'berat_keranjang_sorting',
                        name: 'sortings.berat_keranjang_sorting',
                        orderable: true,
                        searchable: true
                    }, */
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
                iDisplayLength: 100,
                ajax: '{{ route('sorting-reject-cutting', ['id' => $dataShareLine->id, 'idp' => $dataCutting->id, 'idl' => $dataCutting->id_label]) }}',
                headers: {
                    'CSRFToken': token
                },
                columns: [{
                        data: 'check',
                        name: 'check',
                        orderable: false,
                        searchable: false
                    },
                    /* {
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
                    }, */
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
                    /* {
                        data: 'berat_keranjang_sorting',
                        name: 'sortings.berat_keranjang_sorting',
                        orderable: true,
                        searchable: true
                    }, */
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
            $(document).on('click', '.tab-finish-toggler', function(e) {
                e.preventDefault();
                $('.table-finish').DataTable().ajax.reload(null, false);
                $('.table-reject').DataTable().ajax.reload(null, false);
                $('.table-reject-view').DataTable().ajax.reload(null, false);
                $('.table-susut').DataTable().ajax.reload(null, false);
                //$('.table-tracing').DataTable().ajax.reload(null, false);
                reloadTableTracing();
                $('.table-finish-sorting').DataTable().ajax.reload(null, false);
                $('.table-reject-sorting').DataTable().ajax.reload(null, false);
                reloadCountCutting();
                reloadSumFinishCutting();
                reloadSumRejectCutting();
                reloadSumShrinkCutting();
            });
            $(document).on('click', '.tab-reject-toggler', function(e) {
                e.preventDefault();
                $('.table-finish').DataTable().ajax.reload(null, false);
                $('.table-reject').DataTable().ajax.reload(null, false);
                $('.table-reject-view').DataTable().ajax.reload(null, false);
                $('.table-susut').DataTable().ajax.reload(null, false);
                //$('.table-tracing').DataTable().ajax.reload(null, false);
                reloadTableTracing();
                $('.table-finish-sorting').DataTable().ajax.reload(null, false);
                $('.table-reject-sorting').DataTable().ajax.reload(null, false);
                reloadCountCutting();
                reloadSumFinishCutting();
                reloadSumRejectCutting();
                reloadSumShrinkCutting();
            });
            $(document).on('click', '.tab-reject-view-toggler', function(e) {
                e.preventDefault();
                $('.table-finish').DataTable().ajax.reload(null, false);
                $('.table-reject').DataTable().ajax.reload(null, false);
                $('.table-reject-view').DataTable().ajax.reload(null, false);
                $('.table-susut').DataTable().ajax.reload(null, false);
                //$('.table-tracing').DataTable().ajax.reload(null, false);
                reloadTableTracing();
                $('.table-finish-sorting').DataTable().ajax.reload(null, false);
                $('.table-reject-sorting').DataTable().ajax.reload(null, false);
                reloadCountCutting();
                reloadSumFinishCutting();
                reloadSumRejectCutting();
                reloadSumShrinkCutting();
            });
            $(document).on('click', '.tab-susut-toggler', function(e) {
                e.preventDefault();
                $('.table-finish').DataTable().ajax.reload(null, false);
                $('.table-reject').DataTable().ajax.reload(null, false);
                $('.table-reject-view').DataTable().ajax.reload(null, false);
                $('.table-susut').DataTable().ajax.reload(null, false);
                //$('.table-tracing').DataTable().ajax.reload(null, false);
                reloadTableTracing();
                $('.table-finish-sorting').DataTable().ajax.reload(null, false);
                $('.table-reject-sorting').DataTable().ajax.reload(null, false);
                reloadCountCutting();
                reloadSumFinishCutting();
                reloadSumRejectCutting();
                reloadSumShrinkCutting();
            });
            $(document).on('click', '.tab-tracing-toggler', function(e) {
                e.preventDefault();
                $('.table-finish').DataTable().ajax.reload(null, false);
                $('.table-reject').DataTable().ajax.reload(null, false);
                $('.table-reject-view').DataTable().ajax.reload(null, false);
                $('.table-susut').DataTable().ajax.reload(null, false);
                //$('.table-tracing').DataTable().ajax.reload(null, false);
                reloadTableTracing();
                $('.table-finish-sorting').DataTable().ajax.reload(null, false);
                $('.table-reject-sorting').DataTable().ajax.reload(null, false);
                reloadCountCutting();
                reloadSumFinishCutting();
                reloadSumRejectCutting();
                reloadSumShrinkCutting();
            });
            $(document).on('click', '.tab-finish-sorting-toggler', function(e) {
                e.preventDefault();
                $('.table-finish').DataTable().ajax.reload(null, false);
                $('.table-reject').DataTable().ajax.reload(null, false);
                $('.table-reject-view').DataTable().ajax.reload(null, false);
                $('.table-susut').DataTable().ajax.reload(null, false);
                //$('.table-tracing').DataTable().ajax.reload(null, false);
                reloadTableTracing();
                $('.table-finish-sorting').DataTable().ajax.reload(null, false);
                $('.table-reject-sorting').DataTable().ajax.reload(null, false);
                reloadCountCutting();
                reloadSumFinishCutting();
                reloadSumRejectCutting();
                reloadSumShrinkCutting();
            });
            $(document).on('click', '.tab-reject-sorting-toggler', function(e) {
                e.preventDefault();
                $('.table-finish').DataTable().ajax.reload(null, false);
                $('.table-reject').DataTable().ajax.reload(null, false);
                $('.table-reject-view').DataTable().ajax.reload(null, false);
                $('.table-susut').DataTable().ajax.reload(null, false);
                //$('.table-tracing').DataTable().ajax.reload(null, false);
                reloadTableTracing();
                $('.table-finish-sorting').DataTable().ajax.reload(null, false);
                $('.table-reject-sorting').DataTable().ajax.reload(null, false);
                reloadCountCutting();
                reloadSumFinishCutting();
                reloadSumRejectCutting();
                reloadSumShrinkCutting();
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
            $(document).on('click', '.button-finish-save', function(e) {
                e.preventDefault();
                var check_product_data = [];
                $('.checker:checked').each(function(e) {
                    check_product_data.push($(this).data('id'));
                });
                separator = ',';
                var product_lists = check_product_data.join(separator);
                var array_product_lists = product_lists.split(',');
                var url_add =
                    "{{ route('add-sorting-finish-cutting', ['id' => $dataShareLine->id, 'idp' => $dataCutting->id, 'idl' => $dataCutting->id_label]) }}";
                $.ajax({
                    url: url_add,
                    type: 'GET',
                    _token: token,
                    enctype: 'multipart/form-data',
                    data: {
                        'finish_product_lists': array_product_lists,
                    },
                    async: true,
                    dataType: 'json',
                    beforeSend: function() {},
                    success: function(data) {
                        if (data.code == 0) {
                            $('.table-finish').DataTable().ajax.reload(null, false);
                            $('.table-reject').DataTable().ajax.reload(null, false);
                            $('.table-reject-view').DataTable().ajax.reload(null, false);
                            $('.table-susut').DataTable().ajax.reload(null, false);
                            //$('.table-tracing').DataTable().ajax.reload(null, false);
                            reloadTableTracing();
                            $('.table-finish-sorting').DataTable().ajax.reload(null, false);
                            $('.table-reject-sorting').DataTable().ajax.reload(null, false);
                            reloadCountCutting();
                            reloadSumFinishCutting();
                            reloadSumRejectCutting();
                            reloadSumShrinkCutting();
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
                            $('.table-reject-view').DataTable().ajax.reload(null, false);
                            $('.table-susut').DataTable().ajax.reload(null, false);
                            //$('.table-tracing').DataTable().ajax.reload(null, false);
                            reloadTableTracing();
                            $('.table-finish-sorting').DataTable().ajax.reload(null, false);
                            $('.table-reject-sorting').DataTable().ajax.reload(null, false);
                            reloadCountCutting();
                            reloadSumFinishCutting();
                            reloadSumRejectCutting();
                            reloadSumShrinkCutting();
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
            $(document).on('click', '.button-reject-save', function(e) {
                e.preventDefault();
                var check_product_data = [];
                $('.checker:checked').each(function(e) {
                    check_product_data.push($(this).data('id'));
                });
                separator = ',';
                var product_lists = check_product_data.join(separator);
                var array_product_lists = product_lists.split(',');
                var url_add =
                    "{{ route('add-sorting-reject-cutting', ['id' => $dataShareLine->id, 'idp' => $dataCutting->id, 'idl' => $dataCutting->id_label]) }}";
                $.ajax({
                    url: url_add,
                    type: 'GET',
                    _token: token,
                    enctype: 'multipart/form-data',
                    data: {
                        'reject_product_lists': array_product_lists,
                    },
                    async: true,
                    dataType: 'json',
                    beforeSend: function() {},
                    success: function(data) {
                        if (data.code == 0) {
                            $('.table-finish').DataTable().ajax.reload(null, false);
                            $('.table-reject').DataTable().ajax.reload(null, false);
                            $('.table-reject-view').DataTable().ajax.reload(null, false);
                            $('.table-susut').DataTable().ajax.reload(null, false);
                            //$('.table-tracing').DataTable().ajax.reload(null, false);
                            reloadTableTracing();
                            $('.table-finish-sorting').DataTable().ajax.reload(null, false);
                            $('.table-reject-sorting').DataTable().ajax.reload(null, false);
                            reloadCountCutting();
                            reloadSumFinishCutting();
                            reloadSumRejectCutting();
                            reloadSumShrinkCutting();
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
                            $('.table-reject-view').DataTable().ajax.reload(null, false);
                            $('.table-susut').DataTable().ajax.reload(null, false);
                            //$('.table-tracing').DataTable().ajax.reload(null, false);
                            reloadTableTracing();
                            $('.table-finish-sorting').DataTable().ajax.reload(null, false);
                            $('.table-reject-sorting').DataTable().ajax.reload(null, false);
                            reloadCountCutting();
                            reloadSumFinishCutting();
                            reloadSumRejectCutting();
                            reloadSumShrinkCutting();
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
                var finish_berat_bruto = parseFloat($('#finish-berat-bruto-cutting-' + idx).val()) || 0;
                var finish_berat_timbangan = parseFloat($('#finish-berat-keranjang-cutting-' + idx)
                    .val()) || 0;
                var finish_berat_netto = parseFloat($('#finish-berat-netto-cutting-' + idx).val()) || 0;
                var finish_total_sorting = parseFloat($('#finish-netto-sorting-' + idx).html()) || 0;
                total_netto_finish = finish_berat_bruto - finish_berat_timbangan;
                total_susut_finish = finish_total_sorting - total_netto_finish;
                $('#finish-berat-netto-cutting-' + idx).val(total_netto_finish);
                $('#finish-susut-cutting-' + idx).val(total_susut_finish);
                $('#finish-berat-bruto-cutting-' + idx).on('click', function() {
                    $(this).select().val('');
                }).on('change', function() {
                    $('#finish-berat-netto-cutting-' + idx).val(total_netto_finish);
                    $('#finish-susut-cutting-' + idx).val(total_susut_finish);
                }).on('keyup', function() {
                    let inputStart, inputStop;
                    $('#finish-berat-bruto-cutting-' + idx)[0].onpaste = e => e.preventDefault();
                    var lastInput;
                    let checkValidity = () => {
                        if ($('#finish-berat-bruto-cutting-' + idx).val().length < 1) {
                            $('#finish-berat-bruto-cutting-' + idx).val('');
                        } else {}
                        timeout = false;
                    }
                    let timeout = false;
                    $('#finish-berat-bruto-cutting-' + idx).keypress(function(e) {
                        if (performance.now() - lastInput > 50) {
                            $('#finish-berat-bruto-cutting-' + idx).val('');
                        }
                        lastInput = performance.now();
                        if (!timeout) {
                            timeout = setTimeout(checkValidity, 50);
                        }
                    });
                    $('#finish-berat-netto-cutting-' + idx).val(total_netto_finish);
                    $('#finish-susut-cutting-' + idx).val(total_susut_finish);
                    $('#finish-print-button-' + idx).removeClass('disabled').removeAttr('disabled',
                        'disabled').html('<em class="icon ni ni-printer-fill"></em>');
                });
                var reject_berat_bruto = parseFloat($('#reject-berat-bruto-cutting-' + idx).val()) || 0;
                var reject_berat_timbangan = parseFloat($('#reject-berat-keranjang-cutting-' + idx)
                    .val()) || 0;
                var reject_berat_netto = parseFloat($('#reject-berat-netto-cutting-' + idx).val()) || 0;
                var reject_total_sorting = parseFloat($('#reject-netto-sorting-' + idx).html()) || 0;
                total_netto_reject = reject_berat_bruto - reject_berat_timbangan;
                total_susut_reject = reject_total_sorting - total_netto_reject;
                $('#reject-berat-netto-cutting-' + idx).val(total_netto_reject);
                $('#reject-susut-cutting-' + idx).val(total_susut_reject);
                $('#reject-berat-bruto-cutting-' + idx).on('click', function() {
                    $(this).select().val('');
                }).on('change', function() {
                    $('#reject-berat-netto-cutting-' + idx).val(total_netto_reject);
                    $('#reject-susut-cutting-' + idx).val(total_susut_reject);
                }).on('keyup', function() {
                    let inputStart, inputStop;
                    $('#reject-berat-bruto-cutting-' + idx)[0].onpaste = e => e.preventDefault();
                    var lastInput;
                    let checkValidity = () => {
                        if ($('#reject-berat-bruto-cutting-' + idx).val().length < 1) {
                            $('#reject-berat-bruto-cutting-' + idx).val('');
                        } else {}
                        timeout = false;
                    }
                    let timeout = false;
                    $('#reject-berat-bruto-cutting-' + idx).keypress(function(e) {
                        if (performance.now() - lastInput > 50) {
                            $('#reject-berat-bruto-cutting-' + idx).val('');
                        }
                        lastInput = performance.now();
                        if (!timeout) {
                            timeout = setTimeout(checkValidity, 50);
                        }
                    });
                    $('#reject-berat-netto-cutting-' + idx).val(total_netto_reject);
                    $('#reject-susut-cutting-' + idx).val(total_susut_reject);
                    $('#reject-print-button-' + idx).removeClass('disabled').removeAttr('disabled',
                        'disabled').html('<em class="icon ni ni-printer-fill"></em>');
                });
                $('#tracing-product-cutting-' + idx).on('keyup', function() {
                    $('#tracing-product-cutting-' + idx)[0].onpaste = e => e.preventDefault();
                    $('#tracing-print-button-' + idx).removeClass('disabled').removeAttr('disabled',
                        'disabled').html('<em class="icon ni ni-printer-fill"></em>');
                });
                var reject_view_netto = parseFloat($('#reject-view-susut-cutting-' + idx).html()) || 0;
                $('#reject-view-susut-cutting-' + idx).on('click', function() {
                    $(this).select().val('');
                }).on('change', function() {}).on('keyup', function() {
                    /* let inputStart, inputStop;
                    $('#reject-view-susut-cutting-' + idx)[0].onpaste = e => e.preventDefault();
                    var lastInput;
                    let checkValidity = () => {
                        if ($('#reject-view-susut-cutting-' + idx).val().length < 1) {
                            $('#reject-view-susut-cutting-' + idx).val('');
                        } else {}
                        timeout = false;
                    }
                    let timeout = false;
                    $('#reject-view-susut-cutting-' + idx).keypress(function(e) {
                        if (performance.now() - lastInput > 50) {
                            $('#reject-view-susut-cutting-' + idx).val('');
                        }
                        lastInput = performance.now();
                        if (!timeout) {
                            timeout = setTimeout(checkValidity, 50);
                        }
                    }); */
                    $('#reject-view-print-button-' + idx).removeClass('disabled').removeAttr(
                        'disabled', 'disabled').html(
                        '<em class="icon ni ni-printer-fill"></em>');
                });
            });
            $(document).on('click', '.printed', function(e) {
                e.preventDefault();
                /* var sid = $(this).closest('tr').find('#loop-delete').val();
                var zid = $(this).closest('tr').find('#zid').val(); */
                var sid = $(this).data('idx');
                var zid = $(this).data('id');
                var berat_bruto_cutting = $(this).closest('tr').find('.berat-bruto-cutting').val();
                var berat_keranjang_cutting = $(this).closest('tr').find('.berat-keranjang-cutting').val();
                var berat_netto_cutting = $(this).closest('tr').find('.berat-netto-cutting').val();
                var url_save =
                    '{{ route('tambah-cutting', ['id' => $dataShareLine->id, 'idp' => $dataCutting->id, 'idl' => $dataCutting->id_label, ':sid', ':zid']) }}';
                url_save = url_save.replace(':sid', sid);
                url_save = url_save.replace(':zid', zid);
                $.ajax({
                    url: url_save,
                    type: 'GET',
                    _token: token,
                    enctype: 'multipart/form-data',
                    data: {
                        berat_bruto_cutting: berat_bruto_cutting,
                        berat_keranjang_cutting: berat_keranjang_cutting,
                        berat_netto_cutting: berat_netto_cutting,
                    },
                    dataType: 'json',
                    async: true,
                    beforeSend: function() {},
                    success: function(data) {
                        if (data.code == 0) {
                            $('.table-finish').DataTable().ajax.reload(null, false);
                            $('.table-reject').DataTable().ajax.reload(null, false);
                            $('.table-reject-view').DataTable().ajax.reload(null, false);
                            $('.table-susut').DataTable().ajax.reload(null, false);
                            //$('.table-tracing').DataTable().ajax.reload(null, false);
                            reloadTableTracing();
                            $('.table-finish-sorting').DataTable().ajax.reload(null, false);
                            $('.table-reject-sorting').DataTable().ajax.reload(null, false);
                            reloadCountCutting();
                            reloadSumFinishCutting();
                            reloadSumRejectCutting();
                            reloadSumShrinkCutting();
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
                            $('.table-reject-view').DataTable().ajax.reload(null, false);
                            $('.table-susut').DataTable().ajax.reload(null, false);
                            //$('.table-tracing').DataTable().ajax.reload(null, false);
                            reloadTableTracing();
                            $('.table-finish-sorting').DataTable().ajax.reload(null, false);
                            $('.table-reject-sorting').DataTable().ajax.reload(null, false);
                            reloadCountCutting();
                            reloadSumFinishCutting();
                            reloadSumRejectCutting();
                            reloadSumShrinkCutting();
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
                if ($(this).closest('.printed').html() == '<em class="icon ni ni-printer-fill"></em>') {
                    $('.save-all-row').attr('disabled', 'disabled').attr('title',
                        'Anda harus mengisi dan print beberapa label terlebih dahulu');
                } else {
                    $('.save-all-row').removeAttr('disabled', 'disabled').removeAttr('title',
                        'Anda harus mengisi dan print beberapa label terlebih dahulu');
                }
            });
            $(document).on('click', '.reject-view-printed', function(e) {
                e.preventDefault();
                /* var sid = $(this).closest('tr').find('#loop-delete').val();
                var zid = $(this).closest('tr').find('#zid').val(); */
                var sid = $(this).data('idx');
                var zid = $(this).data('id');
                var susut_cutting = $(this).closest('tr').find('.susut-cutting').val();
                var url_save =
                    '{{ route('update-shrink-cutting', ['id' => $dataShareLine->id, 'idp' => $dataCutting->id, 'idl' => $dataCutting->id_label, ':sid', ':zid']) }}';
                url_save = url_save.replace(':sid', sid);
                url_save = url_save.replace(':zid', zid);
                $.ajax({
                    url: url_save,
                    type: 'GET',
                    _token: token,
                    enctype: 'multipart/form-data',
                    data: {
                        susut_cutting: susut_cutting,
                    },
                    dataType: 'json',
                    async: true,
                    beforeSend: function() {},
                    success: function(data) {
                        if (data.code == 0) {
                            $('.table-finish').DataTable().ajax.reload(null, false);
                            $('.table-reject').DataTable().ajax.reload(null, false);
                            $('.table-reject-view').DataTable().ajax.reload(null, false);
                            $('.table-susut').DataTable().ajax.reload(null, false);
                            //$('.table-tracing').DataTable().ajax.reload(null, false);
                            reloadTableTracing();
                            $('.table-finish-sorting').DataTable().ajax.reload(null, false);
                            $('.table-reject-sorting').DataTable().ajax.reload(null, false);
                            reloadCountCutting();
                            reloadSumFinishCutting();
                            reloadSumRejectCutting();
                            reloadSumShrinkCutting();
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
                            $('.table-reject-view').DataTable().ajax.reload(null, false);
                            $('.table-susut').DataTable().ajax.reload(null, false);
                            //$('.table-tracing').DataTable().ajax.reload(null, false);
                            reloadTableTracing();
                            $('.table-finish-sorting').DataTable().ajax.reload(null, false);
                            $('.table-reject-sorting').DataTable().ajax.reload(null, false);
                            reloadCountCutting();
                            reloadSumFinishCutting();
                            reloadSumRejectCutting();
                            reloadSumShrinkCutting();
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
                $(this).closest('.reject-view-printed').html('<em class="icon ni ni-check"></em>');
            });
            $(document).on('click', '.tracing-printed', function(e) {
                e.preventDefault();
                /* var sid = $(this).closest('tr').find('#loop-delete').val();
                var zid = $(this).closest('tr').find('#zid').val(); */
                var sid = $(this).data('idx');
                var zid = $(this).data('id');
                var new_product = $(this).closest('tr').find('.product-cutting').val();
                var finish_product = $(this).closest('tr').find('.finish-select').val();
                var reject_product = $(this).closest('tr').find('.reject-select').val();
                var url_save_tracing =
                    '{{ route('tambah-tracing-cutting', ['id' => $dataShareLine->id, 'idp' => $dataCutting->id, 'idl' => $dataCutting->id_label, ':sid', ':zid']) }}';
                url_save_tracing = url_save_tracing.replace(':sid', sid);
                url_save_tracing = url_save_tracing.replace(':zid', zid);
                $.ajax({
                    url: url_save_tracing,
                    type: 'GET',
                    _token: token,
                    enctype: 'multipart/form-data',
                    data: {
                        new_product: new_product,
                        finish_product: finish_product,
                        reject_product: reject_product,
                    },
                    dataType: 'json',
                    async: true,
                    beforeSend: function() {},
                    success: function(data) {
                        if (data.code == 0) {
                            $('.table-finish').DataTable().ajax.reload(null, false);
                            $('.table-reject').DataTable().ajax.reload(null, false);
                            $('.table-reject-view').DataTable().ajax.reload(null, false);
                            $('.table-susut').DataTable().ajax.reload(null, false);
                            //$('.table-tracing').DataTable().ajax.reload(null, false);
                            reloadTableTracing();
                            $('.table-finish-sorting').DataTable().ajax.reload(null, false);
                            $('.table-reject-sorting').DataTable().ajax.reload(null, false);
                            reloadCountCutting();
                            reloadSumFinishCutting();
                            reloadSumRejectCutting();
                            reloadSumShrinkCutting();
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
                            $('.table-reject-view').DataTable().ajax.reload(null, false);
                            $('.table-susut').DataTable().ajax.reload(null, false);
                            //$('.table-tracing').DataTable().ajax.reload(null, false);
                            reloadTableTracing();
                            $('.table-finish-sorting').DataTable().ajax.reload(null, false);
                            $('.table-reject-sorting').DataTable().ajax.reload(null, false);
                            reloadCountCutting();
                            reloadSumFinishCutting();
                            reloadSumRejectCutting();
                            reloadSumShrinkCutting();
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
                var url_delete =
                    '{{ route('hapus-cutting', ['id' => $dataShareLine->id, 'idp' => $dataCutting->id, 'idl' => $dataCutting->id_label, ':sid', ':zid']) }}';
                url_delete = url_delete.replace(':sid', sid);
                url_delete = url_delete.replace(':zid', zid);
                Swal.fire({
                    title: 'Delete Row',
                    text: "You won't be able to delete this!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Yes'
                }).then((result) => {
                    if (result.isConfirmed) {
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
                                    $('.table-finish').DataTable().ajax.reload(null,
                                        false);
                                    $('.table-reject').DataTable().ajax.reload(null,
                                        false);
                                    $('.table-reject-view').DataTable().ajax.reload(
                                        null, false);
                                    $('.table-susut').DataTable().ajax.reload(null,
                                        false);
                                    //$('.table-tracing').DataTable().ajax.reload(null, false);
                                    reloadTableTracing();
                                    $('.table-finish-sorting').DataTable().ajax.reload(
                                        null, false);
                                    $('.table-reject-sorting').DataTable().ajax.reload(
                                        null, false);
                                    reloadCountCutting();
                                    reloadSumFinishCutting();
                                    reloadSumRejectCutting();
                                    reloadSumShrinkCutting();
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
                                    $('.table-finish').DataTable().ajax.reload(null,
                                        false);
                                    $('.table-reject').DataTable().ajax.reload(null,
                                        false);
                                    $('.table-reject-view').DataTable().ajax.reload(
                                        null, false);
                                    $('.table-susut').DataTable().ajax.reload(null,
                                        false);
                                    //$('.table-tracing').DataTable().ajax.reload(null, false);
                                    reloadTableTracing();
                                    $('.table-finish-sorting').DataTable().ajax.reload(
                                        null, false);
                                    $('.table-reject-sorting').DataTable().ajax.reload(
                                        null, false);
                                    reloadCountCutting();
                                    reloadSumFinishCutting();
                                    reloadSumRejectCutting();
                                    reloadSumShrinkCutting();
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
                    }
                })

            });
            $(document).on('click', '.btn-global-print', function(e) {
                e.preventDefault();
                var id_share_line = '{{ $dataForPrintCutting->id }}';
                var id_production = '{{ $dataForPrintCutting->id_production }}';
                var id_label = '{{ $dataForPrintCutting->id_label }}';
                var url =
                    '{{ route('cutting-day') }}?share_line=:share_line&production=:production&label=:label';
                url = url.replace(':share_line', id_share_line);
                url = url.replace(':production', id_production);
                url = url.replace(':label', id_label);
                location.href = url;
                $('.button-close-modal').trigger('click');
                $('.table-finish').DataTable().ajax.reload(null, false);
                $('.table-reject').DataTable().ajax.reload(null, false);
                $('.table-susut').DataTable().ajax.reload(null, false);
                $('.table-finish-sorting').DataTable().ajax.reload(null, false);
                $('.table-reject-sorting').DataTable().ajax.reload(null, false);
                reloadCountCutting();
                reloadSumFinishCutting();
                reloadSumRejectCutting();
                reloadSumShrinkCutting();
                reloadDotsNotifications();
                Swal.fire({
                    position: 'top-end',
                    icon: 'success',
                    title: 'Print Report Berhasil',
                    showConfirmButton: false,
                    timer: 3000,
                    toast: true
                });
            });
            $(document).on('click', '.save-all-row', function(e) {
                e.preventDefault();
                var url_save_all =
                    '{{ route('ultraviolet', ['id' => $dataShareLine->id, 'idp' => $dataCutting->id, 'idl' => $dataCutting->id_label]) }}';
                window.location.href = url_save_all;
            });
            $(document).on('click', '.reprocess-all', function(e) {
                e.preventDefault();
                var url_reprocess =
                    '{{ route('reproses', ['id' => $dataShareLine->id, 'idp' => $dataCutting->id, 'idl' => $dataCutting->id_label]) }}';
                window.location.href = url_reprocess;
            });
        });
    </script>
@endsection
