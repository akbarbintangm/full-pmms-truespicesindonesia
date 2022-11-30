@extends('layouts.app')

@section('title-page')
    UV [ {{ $dataShareLine->line }} ]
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
@endsection
@section('ultraviolet-menu-item')
    active current-page
@endsection
@section('by-product-menu-item')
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
                                            <a href="{{ route('sortir', ['id' => $dataShareLine->id, 'idp' => $dataUltraviolet->id, 'idl' => $dataUltraviolet->id_label]) }}"
                                                style="cursor: pointer;">
                                                <em class="icon ni ni-chevron-left-c mr-3"></em>
                                            </a>
                                            UV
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
                                                                <p class="card-text"><em class="icon ni ni-panel mr-2"></em>
                                                                    <button class="btn btn-sm btn-outline-secondary"
                                                                        type="button">{{ $dataShareLine->line }}</button>
                                                                </p>
                                                            </div>
                                                            <div class="col-xl-6 text-right">
                                                                <h5 class="card-title">Total :
                                                                    <b class="total-sack">0</b> Karung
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
                                                                <div class="col-xl-3">
                                                                    <div
                                                                        class="nk-order-ovwg-data border-lighter rounded-lg">
                                                                        <div class="amount text-dark">
                                                                            <b class="total-sorting-cutting">0</b>
                                                                            <small class="currenct currency-usd">Kg</small>
                                                                        </div>
                                                                        <div class="title">
                                                                            <em
                                                                                class="icon ni ni-archive text-success"></em>
                                                                            Total Berat Sortir / Cutting
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="col-xl-3">
                                                                    <div
                                                                        class="nk-order-ovwg-data border-lighter rounded-lg">
                                                                        <div class="amount text-dark">
                                                                            <b class="total-finish">0</b>
                                                                            <small class="currenct currency-usd">Kg</small>
                                                                        </div>
                                                                        <div class="title">
                                                                            <em
                                                                                class="icon ni ni-archive text-success"></em>
                                                                            Total Berat Produk
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="col-xl-3">
                                                                    <div
                                                                        class="nk-order-ovwg-data  border-lighter rounded-lg">
                                                                        <div class="amount text-dark">
                                                                            <b class="total-reject">0</b>
                                                                            <small class="currenct currency-usd">Kg</small>
                                                                        </div>
                                                                        <div class="title"><em
                                                                                class="icon ni ni-unarchive text-danger"></em>Total
                                                                            Berat Jamur (UV)</div>
                                                                    </div>
                                                                </div>
                                                                <div class="col-xl-3">
                                                                    <div
                                                                        class="nk-order-ovwg-data  border-lighter rounded-lg">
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
                                                                        class="icon ni ni-user-alt mr-2"></em>{{ $dataUltraviolet->created_by }}<br><em
                                                                        class="icon ni ni-calendar mr-2"></em>{{ date('l, d F Y H:i:s', strtotime($dataUltraviolet->created_at)) }}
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
                                                        <a class="nav-link tab-transfer-toggler" data-toggle="tab"
                                                            href="#tab-transfer">Penggabungan</a>
                                                    </li>
                                                    <li class="nav-item">
                                                        <a class="nav-link tab-reject-product-toggler" data-toggle="tab"
                                                            href="#tab-reject-product">Reject Sortir / Cutting</a>
                                                    </li>
                                                    <li class="nav-item">
                                                        <a class="nav-link tab-reject-toggler" data-toggle="tab"
                                                            href="#tab-reject">Reject UV</a>
                                                    </li>
                                                    <li class="nav-item">
                                                        <a class="nav-link tab-history-toggler" data-toggle="tab"
                                                            href="#tab-history">History UV</a>
                                                    </li>
                                                    <li class="nav-item">
                                                        <a class="nav-link tab-not-ultraviolet-toggler" data-toggle="tab"
                                                            href="#tab-not-ultraviolet">Tidak di UV</a>
                                                    </li>
                                                    <li class="nav-item">
                                                        <a class="nav-link tab-not-passed-toggler" data-toggle="tab"
                                                            href="#tab-not-passed">Tidak Lolos</a>
                                                    </li>
                                                </ul>
                                                <div class="tab-content">
                                                    <div class="tab-pane active" id="tab-finish">
                                                        <div class="row">
                                                            <div class="col text-right">
                                                                <button type="button"
                                                                    class="print-all-finish btn mx-2 btn-success mb-4"
                                                                    data-toggle="modal"
                                                                    data-target="#modal-print-table-y">
                                                                    <em class="icon ni ni-printer"></em>
                                                                    <span>Print Label (Y)</span>
                                                                </button>
                                                            </div>
                                                        </div>
                                                        <div class="table-responsive-xl">
                                                            <table class="display table w-100 table-finish">
                                                                <thead>
                                                                    <tr>
                                                                        <th>No.</th>
                                                                        <th>By Product</th>
                                                                        <th>Total Berat</th>
                                                                        <th>Lolos/Tidak Lolos</th>
                                                                        {{-- <th>Penjumlahan</th>
                                                                        <th>Bruto Baru (Kg)</th> --}}
                                                                        <th>Berat Timbangan (Kg)</th>
                                                                        <th>Berat Keranjang (Kg)</th>
                                                                        <th>Berat Netto (Kg)</th>
                                                                        <th>(%)</th>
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
                                                    <div class="tab-pane" id="tab-transfer">
                                                        <div class="row">
                                                            <div class="col text-left">
                                                                <button type="button"
                                                                    class="add-transfer-merging btn mx-2 btn-primary mb-4">
                                                                    <em class="icon ni ni-plus"></em>
                                                                    <span>Tambah Pemindahan</span>
                                                                </button>
                                                            </div>
                                                            <div class="col text-right">
                                                                <button type="button"
                                                                    class="print-all-finish btn mx-2 btn-success mb-4"
                                                                    data-toggle="modal"
                                                                    data-target="#modal-print-table-y">
                                                                    <em class="icon ni ni-printer"></em>
                                                                    <span>Print Label (Y)</span>
                                                                </button>
                                                            </div>
                                                        </div>
                                                        <div class="table-responsive-xl">
                                                            <table class="display table w-100 table-transfer">
                                                                <thead>
                                                                    <tr>
                                                                        <th>Produk Awal</th>
                                                                        <th>Total Berat (Kg)</th>
                                                                        <th>Metode</th>
                                                                        <th>Produk Akhir</th>
                                                                        <th>Ambil Berat (Kg)</th>
                                                                        <th>Berat Keranjang (Kg)</th>
                                                                        <th>Berat Netto (Kg)</th>
                                                                        <th>Susut (Kg)</th>
                                                                        {{-- <th>Status</th> --}}
                                                                        {{-- <th>Simpan</th> --}}
                                                                        <th>Aksi</th>
                                                                    </tr>
                                                                </thead>
                                                                <tbody class="table-body"></tbody>
                                                            </table>
                                                        </div>
                                                    </div>
                                                    <div class="tab-pane" id="tab-reject">
                                                        <div class="row">
                                                            <div class="col-lg">
                                                                <p class="form-label text-danger blink">
                                                                    <span class="iconify mr-1"
                                                                        data-icon="clarity:warning-standard-solid"
                                                                        data-width="20"></span>
                                                                    Apabila ingin mencetak label, maka cek list produk yg
                                                                    dipilih!
                                                                </p>
                                                            </div>
                                                            <div class="col-lg">
                                                                <div class="row">
                                                                    <div class="col-lg">
                                                                        <button type="button"
                                                                            class="label-all-reject btn mx-2 btn-danger mb-4 btn-block"
                                                                            data-toggle="modal"
                                                                            data-target="#modal-label-z"
                                                                            data-status="ultraviolet">
                                                                            <em class="icon ni ni-code"></em>
                                                                            <span>Kode Label (Z)</span>
                                                                        </button>
                                                                    </div>
                                                                    <div class="col-lg ">
                                                                        <button type="button"
                                                                            class="print-all-reject btn mx-2 btn-danger mb-4 btn-block"
                                                                            data-toggle="modal"
                                                                            data-target="#modal-print-z"
                                                                            data-status="ultraviolet">
                                                                            <em class="icon ni ni-printer"></em>
                                                                            <span>Print Label (Z)</span>
                                                                        </button>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="table-responsive-xl">
                                                            <table class="display table w-100 table-reject">
                                                                <thead>
                                                                    <tr>
                                                                        <th>
                                                                            <div
                                                                                class="custom-control custom-control-sm custom-checkbox">
                                                                                <input autocomplete="off" type="checkbox"
                                                                                    class="custom-control-input reject-check-all form-control"
                                                                                    id="reject-check-all">
                                                                                <label class="custom-control-label"
                                                                                    for="reject-check-all"></label>
                                                                            </div>
                                                                        </th>
                                                                        {{-- <th>No.</th> --}}
                                                                        <th>By Product</th>
                                                                        <th>Status Timbangan (Kg)</th>
                                                                        <th>Berat (Kg)</th>
                                                                        <th>Berat Timbangan (Kg)</th>
                                                                        <th>(%)</th>
                                                                        <th>Loss (Kg)</th>
                                                                        <th>Status</th>
                                                                        <th>Save</th>
                                                                        <th>Aksi</th>
                                                                    </tr>
                                                                </thead>
                                                                <tbody class="table-body"></tbody>
                                                            </table>
                                                        </div>
                                                    </div>
                                                    <div class="tab-pane" id="tab-reject-product">
                                                        <div class="row">
                                                            <div class="col">
                                                                <p class="form-label text-danger blink">
                                                                    <span class="iconify mr-1"
                                                                        data-icon="clarity:warning-standard-solid"
                                                                        data-width="20"></span>
                                                                    Apabila ingin mencetak label, maka cek list produk yg
                                                                    dipilih!
                                                                </p>
                                                            </div>
                                                            <div class="col-lg">
                                                                <div class="row">
                                                                    <div class="col-lg">
                                                                        <button type="button"
                                                                            class="label-all-reject btn mx-2 btn-danger mb-4 btn-block"
                                                                            data-toggle="modal"
                                                                            data-target="#modal-label-z"
                                                                            data-status="sorting">
                                                                            <em class="icon ni ni-code"></em>
                                                                            <span>Kode Label (Z)</span>
                                                                        </button>
                                                                    </div>
                                                                    <div class="col-lg ">
                                                                        <button type="button"
                                                                            class="print-all-reject btn mx-2 btn-danger mb-4 btn-block"
                                                                            data-toggle="modal"
                                                                            data-target="#modal-print-z"
                                                                            data-status="sorting">
                                                                            <em class="icon ni ni-printer"></em>
                                                                            <span>Print Label (Z)</span>
                                                                        </button>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="table-responsive-xl">
                                                            <table class="display table w-100 table-reject-product">
                                                                <thead>
                                                                    <tr>
                                                                        <th>
                                                                            <div
                                                                                class="custom-control custom-control-sm custom-checkbox">
                                                                                <input autocomplete="off" type="checkbox"
                                                                                    class="custom-control-input reject-product-check-all form-control"
                                                                                    id="reject-product-check-all">
                                                                                <label class="custom-control-label"
                                                                                    for="reject-product-check-all"></label>
                                                                            </div>
                                                                        </th>
                                                                        {{-- <th>No.</th> --}}
                                                                        <th>By Product</th>
                                                                        <th>Total Berat</th>
                                                                        {{-- <th>Lolos/Tidak Lolos</th> --}}
                                                                        <th>Berat Timbangan (Kg)</th>
                                                                        <th>Berat Keranjang (Kg)</th>
                                                                        <th>Berat Netto (Kg)</th>
                                                                        <th>(%)</th>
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
                                                    <div class="tab-pane" id="tab-history">
                                                        <div class="row">
                                                            <div class="col text-right">
                                                                <button type="button"
                                                                    class="print-all-finish btn mx-2 btn-success mb-4"
                                                                    data-toggle="modal"
                                                                    data-target="#modal-print-table-y">
                                                                    <em class="icon ni ni-printer"></em>
                                                                    <span>Print Label (Y)</span>
                                                                </button>
                                                            </div>
                                                        </div>
                                                        <div class="table-responsive-xl">
                                                            <table class="display table w-100 table-history">
                                                                <thead>
                                                                    <tr>
                                                                        <th>No.</th>
                                                                        <th>By Product</th>
                                                                        <th>Total Berat</th>
                                                                        <th>Lolos/Tidak Lolos</th>
                                                                        <th>Status Pemindahan</th>
                                                                        <th>Berat Bruto (Kg)</th>
                                                                        <th>Berat Keranjang (Kg)</th>
                                                                        <th>Berat Netto (Kg)</th>
                                                                        {{-- <th>(%)</th> --}}
                                                                        <th>Susut (Kg)</th>
                                                                        <th>Status</th>
                                                                        <th>Keterangan</th>
                                                                    </tr>
                                                                </thead>
                                                                <tbody class="table-body"></tbody>
                                                            </table>
                                                        </div>
                                                    </div>
                                                    <div class="tab-pane" id="tab-not-ultraviolet">
                                                        <div class="row">
                                                            <div class="col text-left">
                                                                <button type="button"
                                                                    class="label-all-not-ultraviolet btn mx-2 btn-primary mb-4"
                                                                    data-toggle="modal"
                                                                    data-target="#modal-label-y-z-not-ultraviolet">
                                                                    <em class="icon ni ni-code"></em>
                                                                    <span>Ganti Label (Z)</span>
                                                                </button>
                                                            </div>
                                                            <div class="col text-center">
                                                                <button type="button"
                                                                    class="print-all-not-ultraviolet btn mx-2 btn-primary mb-4"
                                                                    data-toggle="modal"
                                                                    data-target="#modal-print-table-y-z">
                                                                    <em class="icon ni ni-printer"></em>
                                                                    <span>Print Label (Y / Z)</span>
                                                                </button>
                                                            </div>
                                                            <div class="col text-right">
                                                                <button type="button"
                                                                    class="print-all-y-not-ultraviolet btn mx-2 btn-primary mb-4"
                                                                    data-toggle="modal"
                                                                    data-target="#modal-print-table-y-not-ultraviolet">
                                                                    <em class="icon ni ni-printer"></em>
                                                                    <span>Pembagian Karung Label Bukan UV (Y)</span>
                                                                </button>
                                                            </div>
                                                        </div>
                                                        <div class="table-responsive-xl">
                                                            <table class="display table w-100 table-not-ultraviolet">
                                                                <thead>
                                                                    <tr>
                                                                        <th>
                                                                            <div
                                                                                class="custom-control custom-control-sm custom-checkbox">
                                                                                <input autocomplete="off" type="checkbox"
                                                                                    class="custom-control-input not-ultraviolet-check-all form-control"
                                                                                    id="not-ultraviolet-check-all">
                                                                                <label class="custom-control-label"
                                                                                    for="not-ultraviolet-check-all"></label>
                                                                            </div>
                                                                        </th>
                                                                        {{-- <th>No.</th> --}}
                                                                        <th>By Product</th>
                                                                        <th>Total Berat</th>
                                                                        <th>Status</th>
                                                                        <th>Simpan</th>
                                                                        <th>Aksi</th>
                                                                    </tr>
                                                                </thead>
                                                                <tbody class="table-body"></tbody>
                                                            </table>
                                                        </div>
                                                    </div>
                                                    <div class="tab-pane" id="tab-not-passed">
                                                        <div class="row">
                                                            <div class="col text-right">
                                                                <button type="button"
                                                                    class="print-all-finish btn mx-2 btn-success mb-4"
                                                                    data-toggle="modal"
                                                                    data-target="#modal-print-table-y">
                                                                    <em class="icon ni ni-printer"></em>
                                                                    <span>Print Label (Y)</span>
                                                                </button>
                                                            </div>
                                                        </div>
                                                        <div class="table-responsive-xl">
                                                            <table class="display table w-100 table-not-passed">
                                                                <thead>
                                                                    <tr>
                                                                        <th>No.</th>
                                                                        <th>By Product</th>
                                                                        <th>Total Berat</th>
                                                                        <th>Lolos/Tidak Lolos</th>
                                                                        <th>Berat Timbangan (Kg)</th>
                                                                        <th>Berat Keranjang (Kg)</th>
                                                                        <th>Berat Netto (Kg)</th>
                                                                        {{-- <th>(%)</th> --}}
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

    <div class="modal fade" id="modal-print-table-y">
        <div class="modal-dialog modal-xl" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Data Finish Goods</h5>
                    <button class="close button-close-modal" data-dismiss="modal" aria-label="Close">
                        <em class="icon ni ni-cross"></em>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="card card-preview">
                        <div class="card-inner">
                            <div class="table-responsive-xl">
                                <table class="table w-100 table-ultraviolet-finish">
                                    <thead>
                                        <tr>
                                            <th>
                                                <div class="custom-control custom-control-sm custom-checkbox">
                                                    <input autocomplete="off" type="checkbox"
                                                        class="custom-control-input ultraviolet-finish-check-all form-control"
                                                        id="ultraviolet-finish-check-all">
                                                    <label class="custom-control-label"
                                                        for="ultraviolet-finish-check-all"></label>
                                                </div>
                                            </th>
                                            <th>No.</th>
                                            <th>By Product</th>
                                            <th>Total Berat</th>
                                            <th>Lolos/Tidak Lolos</th>
                                            <th>Berat Timbangan (Kg)</th>
                                            <th>Berat Keranjang (Kg)</th>
                                            <th>Berat Netto (Kg)</th>
                                            <th>(%)</th>
                                            <th>Susut (Kg)</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>
                                    <tbody class="table-body"></tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    <div class="form-group text-right mt-3">
                        <button type="button" data-dismiss="modal" data-toggle="modal"
                            class="button-cancel-view btn btn-lg btn-outline-light">Batal</button>
                        <button type="button" data-dismiss="modal" data-toggle="modal" data-target="#modal-print-y"
                            class="button-add-finish btn btn-lg btn-primary">Next<em
                                class="icon ni ni-arrow-long-right ml-2"></em></button>
                    </div>
                </div>
                <div class="modal-footer bg-light text-center">
                    <p class="text-left">&copy; 2019 TruSpice Indonesia. All Rights Reserved.</p>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modal-print-y">
        <div class="modal-dialog modal-xl" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Print Label (Y)</h5>
                    <button class="close button-close-modal" data-dismiss="modal" aria-label="Close">
                        <em class="icon ni ni-cross"></em>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="print-finish"></div>
                    <div class="form-group text-right mt-3">
                        <button type="button" data-dismiss="modal" data-toggle="modal"
                            data-target="#modal-print-table-y"
                            class="button-cancel-print btn btn-lg btn-outline-light"><em
                                class="icon ni ni-arrow-long-left mr-2"></em>Kembali</button>
                        <button type="submit" class="button-save btn btn-lg btn-primary"><em
                                class="icon ni ni-printer mr-2"></em>Print</button>
                    </div>
                </div>
                <div class="modal-footer bg-light text-center">
                    <p class="text-left">&copy; 2019 TruSpice Indonesia. All Rights Reserved.</p>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modal-label-z">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Kode Label (Z)</h5>
                    <button class="close button-close-modal" data-dismiss="modal" aria-label="Close">
                        <em class="icon ni ni-cross"></em>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="label-reject"></div>
                    <div class="form-group text-right mt-3">
                        <button type="button" data-dismiss="modal"
                            class="button-close-modal btn btn-lg btn-outline-light">Batal</button>
                        <button type="submit" class="code-label-z btn btn-lg btn-primary" data-status=""><em
                                class="icon ni ni-code mr-2"></em>Simpan Kode Label</button>
                    </div>
                </div>
                <div class="modal-footer bg-light text-center">
                    <p class="text-left">&copy; 2019 TruSpice Indonesia. All Rights Reserved.</p>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modal-print-table-y-not-ultraviolet">
        <div class="modal-dialog modal-xl" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Data Tidak di UV</h5>
                    <button class="close button-close-modal" data-dismiss="modal" aria-label="Close">
                        <em class="icon ni ni-cross"></em>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="card card-preview">
                        <div class="card-inner">
                            <div class="table-responsive-xl">
                                <table class="table w-100 table-not-ultraviolet-complete">
                                    <thead>
                                        <tr>
                                            <th>
                                                <div class="custom-control custom-control-sm custom-checkbox">
                                                    <input autocomplete="off" type="checkbox"
                                                        class="custom-control-input not-ultraviolet-complete-check-all form-control"
                                                        id="not-ultraviolet-complete-check-all">
                                                    <label class="custom-control-label"
                                                        for="not-ultraviolet-complete-check-all"></label>
                                                </div>
                                            </th>
                                            <th>By Product</th>
                                            <th>Total Berat</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>
                                    <tbody class="table-body"></tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    <div class="form-group text-right mt-3">
                        <button type="button" data-dismiss="modal" data-toggle="modal"
                            class="button-cancel-view btn btn-lg btn-outline-light">Batal</button>
                        <button type="button" data-dismiss="modal" data-toggle="modal"
                            data-target="#modal-print-y-not-ultraviolet"
                            class="button-add-not-ultraviolet btn btn-lg btn-primary">Next<em
                                class="icon ni ni-arrow-long-right ml-2"></em></button>
                    </div>
                </div>
                <div class="modal-footer bg-light text-center">
                    <p class="text-left">&copy; 2019 TruSpice Indonesia. All Rights Reserved.</p>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modal-print-y-not-ultraviolet">
        <div class="modal-dialog modal-xl" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Print Label Tidak di UV (Y)</h5>
                    <button class="close button-close-modal" data-dismiss="modal" aria-label="Close">
                        <em class="icon ni ni-cross"></em>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="print-not-ultraviolet"></div>
                    <div class="form-group text-right mt-3">
                        <button type="button" data-dismiss="modal" data-toggle="modal"
                            data-target="#modal-print-table-y-not-ultraviolet"
                            class="button-cancel-print btn btn-lg btn-outline-light"><em
                                class="icon ni ni-arrow-long-left mr-2"></em>Kembali</button>
                        <button type="submit" class="button-save-not-ultraviolet btn btn-lg btn-primary"><em
                                class="icon ni ni-printer mr-2"></em>Print</button>
                    </div>
                </div>
                <div class="modal-footer bg-light text-center">
                    <p class="text-left">&copy; 2019 TruSpice Indonesia. All Rights Reserved.</p>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modal-label-y-z-not-ultraviolet">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Kode Label Tidak di UV (Y / Z)</h5>
                    <button class="close button-close-modal" data-dismiss="modal" aria-label="Close">
                        <em class="icon ni ni-cross"></em>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="label-reject-not-ultraviolet"></div>
                    <div class="form-group text-right mt-3">
                        <button type="button" data-dismiss="modal"
                            class="button-close-modal btn btn-lg btn-outline-light">Batal</button>
                        <button type="submit" class="code-label-z-not-ultraviolet btn btn-lg btn-primary"><em
                                class="icon ni ni-code mr-2"></em>Simpan Kode Label</button>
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
                    <h5 class="modal-title">Laporan UV</h5>
                    <button class="close button-close-modal" data-dismiss="modal" aria-label="Close">
                        <em class="icon ni ni-cross"></em>
                    </button>
                </div>
                <div class="modal-body">
                    <form class="form-validate is-alter">
                        <div class="form-group">
                            <label class="form-label">Cetak Laporan <strong>{{ $dataUltraviolet->label }}</strong>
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
    <script src="{{ asset('lib/js/rowsgroup.datatable.min.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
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

        function reloadSumFinishSortingCutting(data) {
            $.ajaxSetup({
                headers: {
                    'csrftoken': '{{ csrf_token() }}'
                }
            });
            var token = '{{ Session::token() }}';
            $.ajax({
                url: '{{ route('sorting-cutting-ultraviolet', ['id' => $dataShareLine->id, 'idp' => $dataUltraviolet->id, 'idl' => $dataUltraviolet->id_label]) }}',
                method: 'GET',
                _token: token,
                data: {},
                async: true,
                dataType: 'json',
                beforeSend: function() {
                    $('.total-sorting-cutting').html();
                },
                success: function(data) {
                    $('.total-sorting-cutting').html(data.count);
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

        function reloadSumShrinkUltraviolet(data) {
            $.ajaxSetup({
                headers: {
                    'csrftoken': '{{ csrf_token() }}'
                }
            });
            var token = '{{ Session::token() }}';
            $.ajax({
                url: '{{ route('shrink-ultraviolet', ['id' => $dataShareLine->id, 'idp' => $dataUltraviolet->id, 'idl' => $dataUltraviolet->id_label]) }}',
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

        function reloadTableFinish(data) {
            $.ajaxSetup({
                headers: {
                    'csrftoken': '{{ csrf_token() }}'
                }
            });
            var token = '{{ Session::token() }}';
            $.ajax({
                url: '{{ route('all-finish-ultraviolet', ['id' => $dataShareLine->id, 'idp' => $dataUltraviolet->id, 'idl' => $dataUltraviolet->id_label]) }}',
                method: 'GET',
                _token: token,
                async: true,
                dataType: 'json',
                beforeSend: function() {
                    var table_finish = $('.table-finish').DataTable();
                    table_finish.destroy();
                },
                success: function(data) {
                    table_finish = $('.table-finish').DataTable({
                        data: data,
                        iDisplayLength: 100,
                        columns: [{
                                data: 'number',
                                orderable: false,
                                searchable: false
                            },
                            {
                                data: 'product',
                                orderable: true,
                                searchable: true
                            },
                            {
                                data: 'total_weights',
                                orderable: true,
                                searchable: true
                            },
                            {
                                data: 'status_final',
                                orderable: true,
                                searchable: true
                            },
                            {
                                data: 'berat_bruto_ultraviolet',
                                orderable: true,
                                searchable: true
                            },
                            {
                                data: 'berat_keranjang_ultraviolet',
                                orderable: true,
                                searchable: true
                            },
                            {
                                data: 'berat_netto_ultraviolet',
                                orderable: true,
                                searchable: true
                            },
                            {
                                data: 'percent',
                                orderable: true,
                                searchable: true
                            },
                            {
                                data: 'susut_ultraviolet',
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
                        ],
                        columnDefs: [{
                                width: 200,
                                targets: 4
                            },
                            {
                                width: 50,
                                targets: 5
                            },
                            {
                                width: 200,
                                targets: 6
                            },
                            {
                                width: 200,
                                targets: 7
                            }
                        ],
                        // fixedColumns: true
                    });
                },
                error: function(data, xhr, status, error) {
                    errorMessageToast();
                    //error.play();
                    //clearconsole();
                }
            });
        }

        function reloadTableNotUV(data) {
            $.ajaxSetup({
                headers: {
                    'csrftoken': '{{ csrf_token() }}'
                }
            });
            var token = '{{ Session::token() }}';
            $.ajax({
                url: '{{ route('all-not-ultraviolet', ['id' => $dataShareLine->id, 'idp' => $dataUltraviolet->id, 'idl' => $dataUltraviolet->id_label]) }}',
                method: 'GET',
                _token: token,
                async: true,
                dataType: 'json',
                beforeSend: function() {
                    var table_not_uv = $('.table-not-ultraviolet').DataTable();
                    table_not_uv.destroy();
                },
                success: function(data) {
                    table_not_uv = $('.table-not-ultraviolet').DataTable({
                        data: data,
                        iDisplayLength: 100,
                        columns: [{
                                data: 'check',
                                orderable: false,
                                searchable: false
                            },
                            /* {
                                                            data: 'number',
                                                            orderable: false,
                                                            searchable: false
                                                        }, */
                            {
                                data: 'product',
                                orderable: true,
                                searchable: true
                            },
                            {
                                data: 'total_weights',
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
                        ],
                    });
                },
                error: function(data, xhr, status, error) {
                    errorMessageToast();
                    //error.play();
                    //clearconsole();
                }
            });
        }

        function reloadTableRejectProduct(data) {
            $.ajaxSetup({
                headers: {
                    'csrftoken': '{{ csrf_token() }}'
                }
            });
            var token = '{{ Session::token() }}';
            $.ajax({
                url: '{{ route('all-reject-product-ultraviolet', ['id' => $dataShareLine->id, 'idp' => $dataUltraviolet->id, 'idl' => $dataUltraviolet->id_label]) }}',
                method: 'GET',
                _token: token,
                async: true,
                dataType: 'json',
                beforeSend: function() {
                    var table_reject_product = $('.table-reject-product').DataTable();
                    table_reject_product.destroy();
                },
                success: function(data) {
                    table_reject_product = $('.table-reject-product').DataTable({
                        data: data,
                        iDisplayLength: 100,
                        columns: [{
                                data: 'check',
                                orderable: false,
                                searchable: false
                            },
                            /* {
                                data: 'number',
                                orderable: false,
                                searchable: false
                            }, */
                            {
                                data: 'product',
                                orderable: true,
                                searchable: true
                            },
                            {
                                data: 'total_weights',
                                orderable: true,
                                searchable: true
                            },
                            /* {
                                data: 'status_final',
                                orderable: true,
                                searchable: true
                            }, */
                            {
                                data: 'berat_bruto_ultraviolet',
                                orderable: true,
                                searchable: true
                            },
                            {
                                data: 'berat_keranjang_ultraviolet',
                                orderable: true,
                                searchable: true
                            },
                            {
                                data: 'berat_netto_ultraviolet',
                                orderable: true,
                                searchable: true
                            },
                            {
                                data: 'percent',
                                orderable: true,
                                searchable: true
                            },
                            {
                                data: 'susut_ultraviolet',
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
                        ],
                        columnDefs: [{
                                width: 200,
                                targets: 4
                            },
                            {
                                width: 50,
                                targets: 5
                            },
                            {
                                width: 200,
                                targets: 6
                            },
                            {
                                width: 200,
                                targets: 7
                            }
                        ],
                        // fixedColumns: true
                    });
                },
                error: function(data, xhr, status, error) {
                    errorMessageToast();
                    //error.play();
                    //clearconsole();
                }
            });
        }

        function reloadTableFinishUV(data) {
            $.ajaxSetup({
                headers: {
                    'csrftoken': '{{ csrf_token() }}'
                }
            });
            var token = '{{ Session::token() }}';
            $.ajax({
                url: '{{ route('complete-finish-ultraviolet', ['id' => $dataShareLine->id, 'idp' => $dataUltraviolet->id, 'idl' => $dataUltraviolet->id_label]) }}',
                method: 'GET',
                _token: token,
                async: true,
                dataType: 'json',
                beforeSend: function() {
                    var table_finish_ultraviolet = $('.table-ultraviolet-finish').DataTable();
                    table_finish_ultraviolet.destroy();
                },
                success: function(data) {
                    table_finish_ultraviolet = $('.table-ultraviolet-finish').DataTable({
                        data: data,
                        iDisplayLength: 100,
                        columns: [{
                                data: 'check',
                                orderable: false,
                                searchable: false
                            },
                            {
                                data: 'number',
                                orderable: false,
                                searchable: false
                            },
                            {
                                data: 'product',
                                orderable: true,
                                searchable: true
                            },
                            {
                                data: 'total_weights',
                                orderable: true,
                                searchable: true
                            },
                            {
                                data: 'status_final',
                                orderable: true,
                                searchable: true
                            },
                            {
                                data: 'berat_bruto_ultraviolet',
                                orderable: true,
                                searchable: true
                            },
                            {
                                data: 'berat_keranjang_ultraviolet',
                                orderable: true,
                                searchable: true
                            },
                            {
                                data: 'berat_netto_ultraviolet',
                                orderable: true,
                                searchable: true
                            },
                            {
                                data: 'percent',
                                orderable: true,
                                searchable: true
                            },
                            {
                                data: 'susut_ultraviolet',
                                orderable: true,
                                searchable: true
                            },
                            {
                                data: 'status',
                                orderable: true,
                                searchable: true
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
            reloadCountUltraviolet();
            reloadSumFinishSortingCutting();
            reloadSumFinishUltraviolet();
            reloadSumRejectUltraviolet();
            reloadSumShrinkUltraviolet();
            var table_finish = $('.table-finish').DataTable();
            var table_reject_product = $('.table-reject-product').DataTable();
            var table_finish_ultraviolet = $('.table-ultraviolet-finish').DataTable();
            var table_not_ultraviolet = $('.table-not-ultraviolet').DataTable();
            table_finish.destroy();
            table_reject_product.destroy();
            table_finish_ultraviolet.destroy();
            table_not_ultraviolet.destroy();
            reloadTableFinish();
            reloadTableRejectProduct();
            reloadTableFinishUV();
            reloadTableNotUV();
            var table_complete_not_ultraviolet = $('.table-not-ultraviolet-complete').DataTable({
                autoWidth: true,
                processing: true,
                serverSide: true,
                iDisplayLength: 100,
                ajax: '{{ route('complete-not-ultraviolet', ['id' => $dataShareLine->id, 'idp' => $dataUltraviolet->id, 'idl' => $dataUltraviolet->id_label]) }}',
                headers: {
                    'CSRFToken': token
                },
                columns: [{
                        data: 'check',
                        orderable: false,
                        searchable: false
                    },
                    /* {
                        data: 'number',
                        orderable: false,
                        searchable: false
                    }, */
                    {
                        data: 'product',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'total_berat',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'status',
                        orderable: true,
                        searchable: true
                    },
                ]
            });
            var table_reject = $('.table-reject').DataTable({
                autoWidth: true,
                processing: true,
                serverSide: true,
                iDisplayLength: 100,
                ajax: '{{ route('all-reject-ultraviolet', ['id' => $dataShareLine->id, 'idp' => $dataUltraviolet->id, 'idl' => $dataUltraviolet->id_label]) }}',
                headers: {
                    'CSRFToken': token
                },
                columns: [{
                        data: 'check',
                        orderable: false,
                        searchable: false
                    },
                    /* {
                        data: 'number',
                        orderable: false,
                        searchable: false
                    }, */
                    {
                        data: 'product',
                        orderable: true,
                        searchable: true,
                    },
                    {
                        data: 'netto',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'bruto',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'actual',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'percent',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'lost',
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
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'reset',
                        orderable: true,
                        searchable: true
                    },
                ],
                autoWidth: true
            });
            var table_history = $('.table-history').DataTable({
                autoWidth: true,
                processing: true,
                serverSide: true,
                iDisplayLength: 100,
                ajax: '{{ route('all-history-ultraviolet', ['id' => $dataShareLine->id, 'idp' => $dataUltraviolet->id, 'idl' => $dataUltraviolet->id_label]) }}',
                headers: {
                    'CSRFToken': token
                },
                columns: [{
                        data: 'number',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'product',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'total_berat',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'status_final',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'status_transfer',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'bruto',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'keranjang',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'netto',
                        orderable: true,
                        searchable: true
                    },
                    /* {
                        data: 'percent',
                        orderable: true,
                        searchable: true
                    }, */
                    {
                        data: 'susut',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'status',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'keterangan',
                        orderable: true,
                        searchable: true
                    },
                ],
                rowsGroup: [0, 1]
            });
            var table_not_passed = $('.table-not-passed').DataTable({
                autoWidth: true,
                processing: true,
                serverSide: true,
                iDisplayLength: 100,
                ajax: '{{ route('all-not-passed-ultraviolet', ['id' => $dataShareLine->id, 'idp' => $dataUltraviolet->id, 'idl' => $dataUltraviolet->id_label]) }}',
                headers: {
                    'CSRFToken': token
                },
                columns: [{
                        data: 'number',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'product',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'total_berat',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'status_final',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'bruto',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'keranjang',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'netto',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'susut',
                        orderable: true,
                        searchable: true
                    },
                    /* {
                        data: 'percent',
                        orderable: true,
                        searchable: true
                    }, */
                    {
                        data: 'status',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'save',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'reset',
                        orderable: true,
                        searchable: true
                    },
                ],
                rowsGroup: [0]
            });
            var table_transfer_merging = $('.table-transfer').DataTable({
                autoWidth: true,
                processing: true,
                serverSide: true,
                iDisplayLength: 100,
                ajax: '{{ route('all-transfer-merging-ultraviolet', ['id' => $dataShareLine->id, 'idp' => $dataUltraviolet->id, 'idl' => $dataUltraviolet->id_label]) }}',
                headers: {
                    'CSRFToken': token
                },
                columns: [{
                        data: 'first_product',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'total_weight',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'calc_action',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'last_product',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'fetch_weight',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'cart',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'netto',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'shrink',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'action',
                        orderable: true,
                        searchable: true
                    },
                    /* {
                        data: 'status',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'save',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'reset',
                        orderable: true,
                        searchable: true
                    }, */
                ]
            });
            var popupWindow = null;
            $(document).on('input', '.input-control', function() {
                var action_select = $(this).closest('tr').find('.action-select').find("option:selected")
                    .val();
                var first_product = $(this).closest('tr').find('.first-select').find("option:selected")
                    .val();
                var total_weight = parseFloat($(this).closest('tr').find('.product-total-weight').val()) ||
                    0;
                var last_product = $(this).closest('tr').find('.last-select').find("option:selected").val();
                var fetch_weight = parseFloat($(this).closest('tr').find('.product-fetch-weight').val()) ||
                    0;
                var cart = parseFloat($(this).closest('tr').find('.product-cart-weight').val()) || 0;
                var netto = parseFloat($(this).closest('tr').find('.product-netto-weight').val()) || 0;
                var shrink = parseFloat($(this).closest('tr').find('.product-shrink-weight').val()) || 0;
                if (action_select == 'plus') {
                    var total_netto_transfer = ((total_weight + (fetch_weight - cart)));
                    var total_shrink_transfer = (total_netto_transfer - total_weight);
                } else if (action_select == 'minus') {
                    var total_netto_transfer = ((total_weight - (fetch_weight - cart)));
                    var total_shrink_transfer = (total_weight - total_netto_transfer);
                }
                $(this).closest('tr').find('.product-netto-weight').val(total_netto_transfer);
                $(this).closest('tr').find('.product-shrink-weight').val(total_shrink_transfer);
                $(document).on('keyup', '.product-fetch-weight', function() {
                    $(this).closest('tr').find('.product-netto-weight').val(total_netto_transfer);
                    $(this).closest('tr').find('.product-shrink-weight').val(total_shrink_transfer);
                });
                $(document).on('keyup', '.product-cart-weight', function() {
                    $(this).closest('tr').find('.product-netto-weight').val(total_netto_transfer);
                    $(this).closest('tr').find('.product-shrink-weight').val(total_shrink_transfer);
                });
            });
            $(document).on('change', '.action-select', function() {
                var action_select = $(this).find("option:selected").val();
                var first_product = $(this).closest('tr').find('.first-select').find("option:selected")
                    .val();
                var total_weight = parseFloat($(this).closest('tr').find('.product-total-weight').val()) ||
                    0;
                var last_product = $(this).closest('tr').find('.last-select').find("option:selected").val();
                var fetch_weight = parseFloat($(this).closest('tr').find('.product-fetch-weight').val()) ||
                    0;
                var cart = parseFloat($(this).closest('tr').find('.product-cart-weight').val()) || 0;
                var netto = parseFloat($(this).closest('tr').find('.product-netto-weight').val()) || 0;
                var shrink = parseFloat($(this).closest('tr').find('.product-shrink-weight').val()) || 0;
                if (action_select == 'plus') {
                    var total_netto_transfer = ((total_weight + (fetch_weight - cart)));
                    var total_shrink_transfer = (total_netto_transfer - total_weight);
                } else if (action_select == 'minus') {
                    var total_netto_transfer = ((total_weight - (fetch_weight - cart)));
                    var total_shrink_transfer = (total_weight - total_netto_transfer);
                }
                $(this).closest('tr').find('.product-netto-weight').val(total_netto_transfer);
                $(this).closest('tr').find('.product-shrink-weight').val(total_shrink_transfer);
            });
            $(document).on('change', '.first-select', function() {
                var id = $(this).find("option:selected").val();
                var product = $(this).find("option:selected").data('product');
                var total_weight_data = $(this).closest('tr').find('.product-total-weight').first();
                $.ajax({
                    url: '{{ route('get-total-weight-product', ['id' => $dataShareLine->id, 'idp' => $dataUltraviolet->id, 'idl' => $dataUltraviolet->id_label]) }}',
                    method: 'GET',
                    _token: token,
                    async: true,
                    dataType: 'json',
                    data: {
                        id: id,
                        product: product
                    },
                    beforeSend: function() {
                        total_weight_data.val();
                    },
                    success: function(data) {
                        total_weight_data.val(data.count);
                    },
                    error: function(data, xhr, status, error) {
                        errorMessageToast();
                        //error.play();
                        //clearconsole();
                    }
                });
                var action_select = $(this).closest('tr').find('.action-select').find("option:selected")
                    .val();
                var first_product = $(this).closest('tr').find('.first-select').find("option:selected")
                    .val();
                var total_weight = parseFloat($(this).closest('tr').find('.product-total-weight').val()) ||
                    0;
                var last_product = $(this).closest('tr').find('.last-select').find("option:selected").val();
                var fetch_weight = parseFloat($(this).closest('tr').find('.product-fetch-weight').val()) ||
                    0;
                var cart = parseFloat($(this).closest('tr').find('.product-cart-weight').val()) || 0;
                var netto = parseFloat($(this).closest('tr').find('.product-netto-weight').val()) || 0;
                var shrink = parseFloat($(this).closest('tr').find('.product-shrink-weight').val()) || 0;
                if (action_select == 'plus') {
                    var total_netto_transfer = ((total_weight + (fetch_weight - cart)));
                    var total_shrink_transfer = (total_netto_transfer - total_weight);
                } else if (action_select == 'minus') {
                    var total_netto_transfer = ((total_weight - (fetch_weight - cart)));
                    var total_shrink_transfer = (total_weight - total_netto_transfer);
                }
                $(this).closest('tr').find('.product-netto-weight').val(total_netto_transfer);
                $(this).closest('tr').find('.product-shrink-weight').val(total_shrink_transfer);
            });
            $(document).on('click', '.transfer-printed', function(e) {
                e.preventDefault();
                var id = $(this).data('id');
                var method = $(this).closest('tr').find('.action-select').find("option:selected").val();
                var first_product = $(this).closest('tr').find('.first-select').find("option:selected")
                    .val();
                var total_weight = parseFloat($(this).closest('tr').find('.product-total-weight').val()) ||
                    0;
                var last_product = $(this).closest('tr').find('.last-select').find("option:selected").val();
                var fetch_weight = parseFloat($(this).closest('tr').find('.product-fetch-weight').val()) ||
                    0;
                var cart = parseFloat($(this).closest('tr').find('.product-cart-weight').val()) || 0;
                var netto = parseFloat($(this).closest('tr').find('.product-netto-weight').val()) || 0;
                var shrink = parseFloat($(this).closest('tr').find('.product-shrink-weight').val()) || 0;
                var url_update =
                    '{{ route('update-transfer-merging-ultraviolet', ['id' => $dataShareLine->id, 'idp' => $dataUltraviolet->id, 'idl' => $dataUltraviolet->id_label, 'sid' => ':sid']) }}';
                url_update = url_update.replace(':sid', id);
                $.ajax({
                    url: url_update,
                    method: 'GET',
                    _token: token,
                    async: true,
                    dataType: 'json',
                    data: {
                        first_product: first_product,
                        last_product: last_product,
                        fetch_weight: fetch_weight,
                        method: method,
                        cart: cart,
                        netto: netto,
                        shrink: shrink
                    },
                    beforeSend: function() {},
                    success: function(data) {
                        if (data.code == 0) {
                            reloadTableFinish();
                            reloadTableRejectProduct();
                            $('.table-reject').DataTable().ajax.reload(null, false);
                            $('.table-history').DataTable().ajax.reload(null, false);
                            $('.table-not-passed').DataTable().ajax.reload(null, false);
                            $('.table-transfer').DataTable().ajax.reload(null, false);
                            $('.table-not-ultraviolet-complete').DataTable().ajax.reload(null,
                                false);
                            reloadTableFinishUV();
                            reloadCountUltraviolet();
                            reloadSumFinishSortingCutting();
                            reloadSumFinishUltraviolet();
                            reloadSumRejectUltraviolet();
                            reloadSumShrinkUltraviolet();
                            reloadTableNotUV();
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
                            reloadTableFinish();
                            reloadTableRejectProduct();
                            $('.table-reject').DataTable().ajax.reload(null, false);
                            $('.table-history').DataTable().ajax.reload(null, false);
                            $('.table-not-passed').DataTable().ajax.reload(null, false);
                            $('.table-transfer').DataTable().ajax.reload(null, false);
                            $('.table-not-ultraviolet-complete').DataTable().ajax.reload(null,
                                false);
                            reloadTableFinishUV();
                            reloadCountUltraviolet();
                            reloadSumFinishSortingCutting();
                            reloadSumFinishUltraviolet();
                            reloadSumRejectUltraviolet();
                            reloadSumShrinkUltraviolet();
                            reloadTableNotUV();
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
            $(document).on('click', '.transfer-printed-done', function(e) {
                e.preventDefault();
                var id = $(this).data('id');
                var url_done =
                    '{{ route('done-transfer-merging-ultraviolet', ['id' => $dataShareLine->id, 'idp' => $dataUltraviolet->id, 'idl' => $dataUltraviolet->id_label, 'sid' => ':sid']) }}';
                url_done = url_done.replace(':sid', id);
                $.ajax({
                    url: url_done,
                    method: 'GET',
                    _token: token,
                    async: true,
                    dataType: 'json',
                    data: {},
                    beforeSend: function() {},
                    success: function(data) {
                        if (data.code == 0) {
                            reloadTableFinish();
                            reloadTableRejectProduct();
                            $('.table-reject').DataTable().ajax.reload(null, false);
                            $('.table-history').DataTable().ajax.reload(null, false);
                            $('.table-not-passed').DataTable().ajax.reload(null, false);
                            $('.table-transfer').DataTable().ajax.reload(null, false);
                            $('.table-not-ultraviolet-complete').DataTable().ajax.reload(null,
                                false);
                            reloadTableFinishUV();
                            reloadCountUltraviolet();
                            reloadSumFinishSortingCutting();
                            reloadSumFinishUltraviolet();
                            reloadSumRejectUltraviolet();
                            reloadSumShrinkUltraviolet();
                            reloadTableNotUV();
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
                            reloadTableFinish();
                            reloadTableRejectProduct();
                            $('.table-reject').DataTable().ajax.reload(null, false);
                            $('.table-history').DataTable().ajax.reload(null, false);
                            $('.table-not-passed').DataTable().ajax.reload(null, false);
                            $('.table-transfer').DataTable().ajax.reload(null, false);
                            $('.table-not-ultraviolet-complete').DataTable().ajax.reload(null,
                                false);
                            reloadTableFinishUV();
                            reloadCountUltraviolet();
                            reloadSumFinishSortingCutting();
                            reloadSumFinishUltraviolet();
                            reloadSumRejectUltraviolet();
                            reloadSumShrinkUltraviolet();
                            reloadTableNotUV();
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
            $(document).on('click', '.transfer-reset-selected-row', function(e) {
                e.preventDefault();
                var id = $(this).data('id');
                var url_destroy =
                    '{{ route('destroy-transfer-merging-ultraviolet', ['id' => $dataShareLine->id, 'idp' => $dataUltraviolet->id, 'idl' => $dataUltraviolet->id_label, 'sid' => ':sid']) }}';
                url_destroy = url_destroy.replace(':sid', id);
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
                            url: url_destroy,
                            method: 'GET',
                            _token: token,
                            async: true,
                            dataType: 'json',
                            data: {},
                            beforeSend: function() {},
                            success: function(data) {
                                if (data.code == 0) {
                                    reloadTableFinish();
                                    reloadTableRejectProduct();
                                    $('.table-reject').DataTable().ajax.reload(null,
                                        false);
                                    $('.table-history').DataTable().ajax.reload(null,
                                        false);
                                    $('.table-not-passed').DataTable().ajax.reload(null,
                                        false);
                                    $('.table-transfer').DataTable().ajax.reload(null,
                                        false);
                                    $('.table-not-ultraviolet-complete').DataTable()
                                        .ajax.reload(null,
                                            false);
                                    reloadTableFinishUV();
                                    reloadCountUltraviolet();
                                    reloadSumFinishSortingCutting();
                                    reloadSumFinishUltraviolet();
                                    reloadSumRejectUltraviolet();
                                    reloadSumShrinkUltraviolet();
                                    reloadTableNotUV();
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
                                    reloadTableFinish();
                                    reloadTableRejectProduct();
                                    $('.table-reject').DataTable().ajax.reload(null,
                                        false);
                                    $('.table-history').DataTable().ajax.reload(null,
                                        false);
                                    $('.table-not-passed').DataTable().ajax.reload(null,
                                        false);
                                    $('.table-transfer').DataTable().ajax.reload(null,
                                        false);
                                    $('.table-not-ultraviolet-complete').DataTable()
                                        .ajax.reload(null,
                                            false);
                                    reloadTableFinishUV();
                                    reloadCountUltraviolet();
                                    reloadSumFinishSortingCutting();
                                    reloadSumFinishUltraviolet();
                                    reloadSumRejectUltraviolet();
                                    reloadSumShrinkUltraviolet();
                                    reloadTableNotUV();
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
            $(document).on('click', '.transfer-delete-selected-row', function(e) {
                e.preventDefault();
                var id = $(this).data('id');
                var url_delete =
                    "{{ route('delete-transfer-merging-ultraviolet', ['id' => $dataShareLine->id, 'idp' => $dataUltraviolet->id, 'idl' => $dataUltraviolet->id_label, 'sid' => ':sid']) }}";
                url_delete = url_delete.replace(':sid', id);
                $.ajax({
                    url: url_delete,
                    method: 'GET',
                    _token: token,
                    async: true,
                    dataType: 'json',
                    data: {},
                    beforeSend: function() {},
                    success: function(data) {
                        if (data.code == 0) {
                            reloadTableFinish();
                            reloadTableRejectProduct();
                            $('.table-reject').DataTable().ajax.reload(null, false);
                            $('.table-history').DataTable().ajax.reload(null, false);
                            $('.table-not-passed').DataTable().ajax.reload(null, false);
                            $('.table-transfer').DataTable().ajax.reload(null, false);
                            $('.table-not-ultraviolet-complete').DataTable().ajax.reload(null,
                                false);
                            reloadTableFinishUV();
                            reloadCountUltraviolet();
                            reloadSumFinishSortingCutting();
                            reloadSumFinishUltraviolet();
                            reloadSumRejectUltraviolet();
                            reloadSumShrinkUltraviolet();
                            reloadTableNotUV();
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
                            reloadTableFinish();
                            reloadTableRejectProduct();
                            $('.table-reject').DataTable().ajax.reload(null, false);
                            $('.table-history').DataTable().ajax.reload(null, false);
                            $('.table-not-passed').DataTable().ajax.reload(null, false);
                            $('.table-transfer').DataTable().ajax.reload(null, false);
                            $('.table-not-ultraviolet-complete').DataTable().ajax.reload(null,
                                false);
                            reloadTableFinishUV();
                            reloadCountUltraviolet();
                            reloadSumFinishSortingCutting();
                            reloadSumFinishUltraviolet();
                            reloadSumRejectUltraviolet();
                            reloadSumShrinkUltraviolet();
                            reloadTableNotUV();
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
            $(document).on('click', '.add-transfer-merging', function(e) {
                e.preventDefault();
                $.ajax({
                    url: '{{ route('add-transfer-merging-ultraviolet', ['id' => $dataShareLine->id, 'idp' => $dataUltraviolet->id, 'idl' => $dataUltraviolet->id_label]) }}',
                    method: 'GET',
                    _token: token,
                    async: true,
                    dataType: 'json',
                    data: {},
                    beforeSend: function() {},
                    success: function(data) {
                        if (data.code == 0) {
                            reloadTableFinish();
                            reloadTableRejectProduct();
                            $('.table-reject').DataTable().ajax.reload(null, false);
                            $('.table-history').DataTable().ajax.reload(null, false);
                            $('.table-not-passed').DataTable().ajax.reload(null, false);
                            $('.table-transfer').DataTable().ajax.reload(null, false);
                            $('.table-not-ultraviolet-complete').DataTable().ajax.reload(null,
                                false);
                            reloadTableFinishUV();
                            reloadCountUltraviolet();
                            reloadSumFinishSortingCutting();
                            reloadSumFinishUltraviolet();
                            reloadSumRejectUltraviolet();
                            reloadSumShrinkUltraviolet();
                            reloadTableNotUV();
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
                            reloadTableFinish();
                            reloadTableRejectProduct();
                            $('.table-reject').DataTable().ajax.reload(null, false);
                            $('.table-history').DataTable().ajax.reload(null, false);
                            $('.table-not-passed').DataTable().ajax.reload(null, false);
                            $('.table-transfer').DataTable().ajax.reload(null, false);
                            $('.table-not-ultraviolet-complete').DataTable().ajax.reload(null,
                                false);
                            reloadTableFinishUV();
                            reloadCountUltraviolet();
                            reloadSumFinishSortingCutting();
                            reloadSumFinishUltraviolet();
                            reloadSumRejectUltraviolet();
                            reloadSumShrinkUltraviolet();
                            reloadTableNotUV();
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
            $('.print-all-reject').attr('disabled', 'disabled');
            $('.print-all-not-ultraviolet').attr('disabled', 'disabled');
            $('.label-all-reject').attr('disabled', 'disabled');
            $('.label-all-not-ultraviolet').attr('disabled', 'disabled');
            $(document).on('click', '.tab-finish-toggler', function(e) {
                e.preventDefault();
                reloadTableFinish();
                reloadTableRejectProduct();
                $('.table-reject').DataTable().ajax.reload(null, false);
                $('.table-history').DataTable().ajax.reload(null, false);
                $('.table-not-passed').DataTable().ajax.reload(null, false);
                $('.table-transfer').DataTable().ajax.reload(null, false);
                $('.table-not-ultraviolet-complete').DataTable().ajax.reload(null, false);
                reloadTableFinishUV();
                reloadCountUltraviolet();
                reloadSumFinishSortingCutting();
                reloadSumFinishUltraviolet();
                reloadSumRejectUltraviolet();
                reloadTableNotUV();
                $('.ultraviolet-finish-check-all').prop('checked', false);
                $('.not-ultraviolet-complete-check-all').prop('checked', false);
                $('.not-ultraviolet-check-all').prop('checked', false);
                $('.reject-check-all').prop('checked', false);
            });
            $(document).on('click', '.tab-reject-toggler', function(e) {
                e.preventDefault();
                reloadTableFinish();
                reloadTableRejectProduct();
                $('.table-reject').DataTable().ajax.reload(null, false);
                $('.table-history').DataTable().ajax.reload(null, false);
                $('.table-not-passed').DataTable().ajax.reload(null, false);
                $('.table-transfer').DataTable().ajax.reload(null, false);
                $('.table-not-ultraviolet-complete').DataTable().ajax.reload(null, false);
                reloadTableFinishUV();
                reloadCountUltraviolet();
                reloadSumFinishSortingCutting();
                reloadSumFinishUltraviolet();
                reloadSumRejectUltraviolet();
                reloadTableNotUV();
                $('.ultraviolet-finish-check-all').prop('checked', false);
                $('.not-ultraviolet-complete-check-all').prop('checked', false);
                $('.not-ultraviolet-check-all').prop('checked', false);
                $('.reject-check-all').prop('checked', false);
            });
            $(document).on('click', '.tab-reject-product-toggler', function(e) {
                e.preventDefault();
                reloadTableFinish();
                reloadTableRejectProduct();
                $('.table-reject').DataTable().ajax.reload(null, false);
                $('.table-history').DataTable().ajax.reload(null, false);
                $('.table-not-passed').DataTable().ajax.reload(null, false);
                $('.table-transfer').DataTable().ajax.reload(null, false);
                $('.table-not-ultraviolet-complete').DataTable().ajax.reload(null, false);
                reloadTableFinishUV();
                reloadCountUltraviolet();
                reloadSumFinishSortingCutting();
                reloadSumFinishUltraviolet();
                reloadSumRejectUltraviolet();
                reloadTableNotUV();
                $('.ultraviolet-finish-check-all').prop('checked', false);
                $('.not-ultraviolet-complete-check-all').prop('checked', false);
                $('.not-ultraviolet-check-all').prop('checked', false);
                $('.reject-check-all').prop('checked', false);
            });
            $(document).on('click', '.tab-history-toggler', function(e) {
                e.preventDefault();
                reloadTableFinish();
                reloadTableRejectProduct();
                $('.table-reject').DataTable().ajax.reload(null, false);
                $('.table-history').DataTable().ajax.reload(null, false);
                $('.table-not-passed').DataTable().ajax.reload(null, false);
                $('.table-transfer').DataTable().ajax.reload(null, false);
                $('.table-not-ultraviolet-complete').DataTable().ajax.reload(null, false);
                reloadTableFinishUV();
                reloadCountUltraviolet();
                reloadSumFinishSortingCutting();
                reloadSumFinishUltraviolet();
                reloadSumRejectUltraviolet();
                reloadTableNotUV();
                $('.ultraviolet-finish-check-all').prop('checked', false);
                $('.not-ultraviolet-complete-check-all').prop('checked', false);
                $('.not-ultraviolet-check-all').prop('checked', false);
                $('.reject-check-all').prop('checked', false);
            });
            $(document).on('click', '.tab-not-ultraviolet-toggler', function(e) {
                e.preventDefault();
                reloadTableFinish();
                reloadTableRejectProduct();
                $('.table-reject').DataTable().ajax.reload(null, false);
                $('.table-history').DataTable().ajax.reload(null, false);
                $('.table-not-passed').DataTable().ajax.reload(null, false);
                $('.table-transfer').DataTable().ajax.reload(null, false);
                $('.table-not-ultraviolet-complete').DataTable().ajax.reload(null, false);
                reloadTableFinishUV();
                reloadCountUltraviolet();
                reloadSumFinishSortingCutting();
                reloadSumFinishUltraviolet();
                reloadSumRejectUltraviolet();
                reloadTableNotUV();
                $('.ultraviolet-finish-check-all').prop('checked', false);
                $('.not-ultraviolet-complete-check-all').prop('checked', false);
                $('.not-ultraviolet-check-all').prop('checked', false);
                $('.reject-check-all').prop('checked', false);
            });
            $(document).on('click', '.tab-not-passed-toggler', function(e) {
                e.preventDefault();
                reloadTableFinish();
                reloadTableRejectProduct();
                $('.table-reject').DataTable().ajax.reload(null, false);
                $('.table-history').DataTable().ajax.reload(null, false);
                $('.table-not-passed').DataTable().ajax.reload(null, false);
                $('.table-transfer').DataTable().ajax.reload(null, false);
                $('.table-not-ultraviolet-complete').DataTable().ajax.reload(null, false);
                reloadTableFinishUV();
                reloadCountUltraviolet();
                reloadSumFinishSortingCutting();
                reloadSumFinishUltraviolet();
                reloadSumRejectUltraviolet();
                reloadTableNotUV();
                $('.ultraviolet-finish-check-all').prop('checked', false);
                $('.not-ultraviolet-complete-check-all').prop('checked', false);
                $('.not-ultraviolet-check-all').prop('checked', false);
                $('.reject-check-all').prop('checked', false);
            });
            $(document).on('click', '.tab-transfer-toggler', function(e) {
                e.preventDefault();
                reloadTableFinish();
                reloadTableRejectProduct();
                $('.table-reject').DataTable().ajax.reload(null, false);
                $('.table-history').DataTable().ajax.reload(null, false);
                $('.table-not-passed').DataTable().ajax.reload(null, false);
                $('.table-transfer').DataTable().ajax.reload(null, false);
                $('.table-not-ultraviolet-complete').DataTable().ajax.reload(null, false);
                reloadTableFinishUV();
                reloadCountUltraviolet();
                reloadSumFinishSortingCutting();
                reloadSumFinishUltraviolet();
                reloadSumRejectUltraviolet();
                reloadTableNotUV();
                $('.ultraviolet-finish-check-all').prop('checked', false);
                $('.not-ultraviolet-complete-check-all').prop('checked', false);
                $('.not-ultraviolet-check-all').prop('checked', false);
                $('.reject-check-all').prop('checked', false);
            });
            $(document).on('click', '.button-cancel-view', function(e) {
                e.preventDefault();
                reloadTableFinish();
                reloadTableRejectProduct();
                $('.table-reject').DataTable().ajax.reload(null, false);
                $('.table-history').DataTable().ajax.reload(null, false);
                $('.table-not-passed').DataTable().ajax.reload(null, false);
                $('.table-transfer').DataTable().ajax.reload(null, false);
                $('.table-not-ultraviolet-complete').DataTable().ajax.reload(null, false);
                reloadTableFinishUV();
                reloadCountUltraviolet();
                reloadSumFinishSortingCutting();
                reloadSumFinishUltraviolet();
                reloadSumRejectUltraviolet();
                reloadTableNotUV();
                $('.ultraviolet-finish-check-all').prop('checked', false);
                $('.not-ultraviolet-complete-check-all').prop('checked', false);
                $('.not-ultraviolet-check-all').prop('checked', false);
                $('.reject-check-all').prop('checked', false);
            });
            $(document).on('click', '.button-cancel-print', function(e) {
                e.preventDefault();
                reloadTableFinish();
                reloadTableRejectProduct();
                $('.table-reject').DataTable().ajax.reload(null, false);
                $('.table-history').DataTable().ajax.reload(null, false);
                $('.table-not-passed').DataTable().ajax.reload(null, false);
                $('.table-transfer').DataTable().ajax.reload(null, false);
                $('.table-not-ultraviolet-complete').DataTable().ajax.reload(null, false);
                reloadTableFinishUV();
                reloadCountUltraviolet();
                reloadSumFinishSortingCutting();
                reloadSumFinishUltraviolet();
                reloadSumRejectUltraviolet();
                reloadTableNotUV();
                $('.ultraviolet-finish-check-all').prop('checked', false);
                $('.not-ultraviolet-complete-check-all').prop('checked', false);
                $('.not-ultraviolet-check-all').prop('checked', false);
                $('.reject-check-all').prop('checked', false);
            });
            $(document).on('click', '.print-all-finish', function(e) {
                e.preventDefault();
                reloadTableFinish();
                reloadTableRejectProduct();
                $('.table-reject').DataTable().ajax.reload(null, false);
                $('.table-history').DataTable().ajax.reload(null, false);
                $('.table-not-passed').DataTable().ajax.reload(null, false);
                $('.table-transfer').DataTable().ajax.reload(null, false);
                $('.table-not-ultraviolet-complete').DataTable().ajax.reload(null, false);
                reloadTableFinishUV();
                reloadCountUltraviolet();
                reloadSumFinishSortingCutting();
                reloadSumFinishUltraviolet();
                reloadSumRejectUltraviolet();
                reloadTableNotUV();
                $('.ultraviolet-finish-check-all').prop('checked', false);
                $('.not-ultraviolet-complete-check-all').prop('checked', false);
                $('.not-ultraviolet-check-all').prop('checked', false);
                $('.reject-check-all').prop('checked', false);
            });
            $(document).on('click', '.print-all-y-not-ultraviolet', function(e) {
                e.preventDefault();
                reloadTableFinish();
                reloadTableRejectProduct();
                $('.table-reject').DataTable().ajax.reload(null, false);
                $('.table-history').DataTable().ajax.reload(null, false);
                $('.table-not-passed').DataTable().ajax.reload(null, false);
                $('.table-transfer').DataTable().ajax.reload(null, false);
                $('.table-not-ultraviolet-complete').DataTable().ajax.reload(null, false);
                reloadTableFinishUV();
                reloadCountUltraviolet();
                reloadSumFinishSortingCutting();
                reloadSumFinishUltraviolet();
                reloadSumRejectUltraviolet();
                reloadTableNotUV();
                $('.ultraviolet-finish-check-all').prop('checked', false);
                $('.not-ultraviolet-complete-check-all').prop('checked', false);
                $('.not-ultraviolet-check-all').prop('checked', false);
                $('.reject-check-all').prop('checked', false);
            });
            $('.table tbody').on('click', '.ultraviolet-finish-checker', function() {
                if ($(this).prop('checked') != true) {
                    $('.ultraviolet-finish-check-all').prop('checked', false);
                }
                let all_checked = $('.table tbody .ultraviolet-finish-checker:checked');
                let status_print = (all_checked.length > 0);
                $('.print-all-finish').prop('disabled', !status_print);
            });
            $(document).on('click', '.ultraviolet-finish-check-all', function() {
                var checkAll = $('.ultraviolet-finish-check-all').prop('checked');
                if (checkAll) {
                    $('.ultraviolet-finish-checker').prop('checked', true);
                    $('.print-all-finish').removeAttr('disabled', 'disabled');
                } else {
                    $('.ultraviolet-finish-checker').prop('checked', false);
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
                    $('.label-all-reject').removeAttr('disabled', 'disabled');
                } else {
                    $('.reject-checker').prop('checked', false);
                    $('.print-all-reject').attr('disabled', 'disabled');
                    $('.label-all-reject').attr('disabled', 'disabled');
                }
            });
            $('.table tbody').on('click', '.reject-product-checker', function() {
                if ($(this).prop('checked') != true) {
                    $('.reject-product-check-all').prop('checked', false);
                }
                let all_checked = $('.table tbody .reject-product-checker:checked');
                let status_print = (all_checked.length > 0);
                $('.print-all-reject').prop('disabled', !status_print);
            });
            $(document).on('click', '.reject-product-check-all', function() {
                var checkAll = $('.reject-product-check-all').prop('checked');
                if (checkAll) {
                    $('.reject-product-checker').prop('checked', true);
                    $('.print-all-reject').removeAttr('disabled', 'disabled');
                    $('.label-all-reject').removeAttr('disabled', 'disabled');
                } else {
                    $('.reject-product-checker').prop('checked', false);
                    $('.print-all-reject').attr('disabled', 'disabled');
                    $('.label-all-reject').attr('disabled', 'disabled');
                }
            });
            $('.table tbody').on('click', '.not-ultraviolet-checker', function() {
                if ($(this).prop('checked') != true) {
                    $('.not-ultraviolet-check-all').prop('checked', false);
                }
                let all_checked = $('.table tbody .not-ultraviolet-checker:checked');
                let status_print = (all_checked.length > 0);
                $('.print-all-not-ultraviolet').prop('disabled', !status_print);
                $('.label-all-not-ultraviolet').prop('disabled', !status_print);
            });
            $(document).on('click', '.not-ultraviolet-check-all', function() {
                var checkAll = $('.not-ultraviolet-check-all').prop('checked');
                if (checkAll) {
                    $('.not-ultraviolet-checker').prop('checked', true);
                    $('.print-all-not-ultraviolet').removeAttr('disabled', 'disabled');
                    $('.label-all-not-ultraviolet').removeAttr('disabled', 'disabled');
                } else {
                    $('.not-ultraviolet-checker').prop('checked', false);
                    $('.print-all-not-ultraviolet').attr('disabled', 'disabled');
                    $('.label-all-not-ultraviolet').attr('disabled', 'disabled');
                }
            });
            $('.table tbody').on('click', '.not-ultraviolet-complete-checker', function() {
                if ($(this).prop('checked') != true) {
                    $('.not-ultraviolet-complete-check-all').prop('checked', false);
                }
                let all_checked = $('.table tbody .not-ultraviolet-complete-checker:checked');
                let status_print = (all_checked.length > 0);
                $('.print-all-not-ultraviolet-complete').prop('disabled', !status_print);
            });
            $(document).on('click', '.not-ultraviolet-complete-check-all', function() {
                var checkAll = $('.not-ultraviolet-complete-check-all').prop('checked');
                if (checkAll) {
                    $('.not-ultraviolet-complete-checker').prop('checked', true);
                    $('.print-all-not-ultraviolet-complete').removeAttr('disabled', 'disabled');
                } else {
                    $('.not-ultraviolet-complete-checker').prop('checked', false);
                    $('.print-all-not-ultraviolet-complete').attr('disabled', 'disabled');
                }
            });
            $(document).on('input', '.input-control', function() {
                var idx = $(this).data('idx');
                var idxmax = 0;
                $(".table tr td input[data-idx]").each(function() {
                    var value = $(this).attr("data-idx");
                    idxmax = idxmax < value ? value : idxmax;
                });
                // var select_deviation = $('#finish-select-deviation-' + idx).val();
                // var finish_new_berat_bruto = parseFloat($('#finish-new-berat-bruto-ultraviolet-' + idx).val()) || 0;
                var finish_berat_netto_sorting = parseFloat($('#finish-berat-netto-sorting-' + idx)
                    .val()) || 0;
                var finish_berat_bruto = parseFloat($('#finish-berat-bruto-ultraviolet-' + idx).val()) || 0;
                var finish_berat_timbangan = parseFloat($('#finish-berat-keranjang-ultraviolet-' + idx)
                    .val()) || 0;
                var finish_berat_netto = parseFloat($('#finish-berat-netto-ultraviolet-' + idx).val()) || 0;
                var finish_susut = parseFloat($('#finish-susut-ultraviolet-' + idx).val()) || 0;
                var finish_total_weight = parseFloat($('#total-weight-' + idx).html()) || 0;
                total_netto_finish = finish_berat_bruto - finish_berat_timbangan;
                total_susut_finish = finish_total_weight - total_netto_finish;
                $('#finish-berat-netto-ultraviolet-' + idx).val(total_netto_finish);
                $('#finish-susut-ultraviolet-' + idx).val(total_susut_finish);
                $('#finish-berat-bruto-ultraviolet-' + idx).on('click', function() {
                    $(this).select().val('');
                }).on('change', function() {
                    $('#finish-berat-netto-ultraviolet-' + idx).val(total_netto_finish);
                    $('#finish-susut-ultraviolet-' + idx).val(total_susut_finish);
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
                    $('#finish-susut-ultraviolet-' + idx).val(total_susut_finish);
                    $('#finish-print-button-' + idx).removeClass('disabled').removeAttr('disabled',
                        'disabled').html('<em class="icon ni ni-printer-fill"></em>');
                });
                $('#finish-new-berat-bruto-ultraviolet-' + idx).on('click', function() {
                    $(this).select().val('');
                }).on('change', function() {
                    $('#finish-berat-netto-ultraviolet-' + idx).val(total_netto_finish);
                    $('#finish-susut-ultraviolet-' + idx).val(total_susut_finish);
                }).on('keyup', function() {
                    let inputStart, inputStop;
                    $('#finish-new-berat-bruto-ultraviolet-' + idx)[0].onpaste = e => e
                        .preventDefault();
                    var lastInput;
                    let checkValidity = () => {
                        if ($('#finish-new-berat-bruto-ultraviolet-' + idx).val().length < 1) {
                            $('#finish-new-berat-bruto-ultraviolet-' + idx).val('');
                        } else {}
                        timeout = false;
                    }
                    let timeout = false;
                    $('#finish-new-berat-bruto-ultraviolet-' + idx).keypress(function(e) {
                        if (performance.now() - lastInput > 50) {
                            $('#finish-new-berat-bruto-ultraviolet-' + idx).val('');
                        }
                        lastInput = performance.now();
                        if (!timeout) {
                            timeout = setTimeout(checkValidity, 50);
                        }
                    });
                    $('#finish-berat-netto-ultraviolet-' + idx).val(total_netto_finish);
                    $('#finish-susut-ultraviolet-' + idx).val(total_susut_finish);
                    $('#finish-print-button-' + idx).removeClass('disabled').removeAttr('disabled',
                        'disabled').html('<em class="icon ni ni-printer-fill"></em>');
                });
                $('#finish-berat-keranjang-ultraviolet-' + idx).on('click', function() {
                    $(this).select().val('');
                }).on('change', function() {
                    $('#finish-berat-netto-ultraviolet-' + idx).val(total_netto_finish);
                    $('#finish-susut-ultraviolet-' + idx).val(total_susut_finish);
                }).on('keyup', function() {
                    $('#finish-berat-keranjang-ultraviolet-' + idx)[0].onpaste = e => e
                        .preventDefault();
                    $('#finish-berat-netto-ultraviolet-' + idx).val(total_netto_finish);
                    $('#finish-susut-ultraviolet-' + idx).val(total_susut_finish);
                    $('#finish-print-button-' + idx).removeClass('disabled').removeAttr('disabled',
                        'disabled').html('<em class="icon ni ni-printer-fill"></em>');
                });
                var reject_berat_bruto = parseFloat($('#reject-berat-bruto-ultraviolet-' + idx).val()) || 0;
                var reject_actual = parseFloat($('#reject-actual-ultraviolet-' + idx).val()) || 0;
                var reject_lost = parseFloat($('#reject-lost-ultraviolet-' + idx).val()) || 0;
                total_lost = reject_berat_bruto - reject_actual;
                $('#reject-lost-ultraviolet-' + idx).val(total_lost);
                $('#reject-actual-ultraviolet-' + idx).on('click', function() {
                    //$(this).select().val('');
                }).on('change', function() {
                    $('#reject-lost-ultraviolet-' + idx).val(total_lost);
                }).on('keyup', function() {
                    /* let inputStart, inputStop;
                    $('#reject-actual-ultraviolet-' + idx)[0].onpaste = e => e
                        .preventDefault();
                    var lastInput;
                    let checkValidity = () => {
                        if ($('#reject-actual-ultraviolet-' + idx).val().length < 1) {
                            $('#reject-actual-ultraviolet-' + idx).val('');
                        } else {}
                        timeout = false;
                    }
                    let timeout = false;
                    $('#reject-actual-ultraviolet-' + idx).keypress(function(e) {
                        if (performance.now() - lastInput > 50) {
                            $('#reject-actual-ultraviolet-' + idx).val('');
                        }
                        lastInput = performance.now();
                        if (!timeout) {
                            timeout = setTimeout(checkValidity, 50);
                        }
                    }); */
                    $('#reject-lost-ultraviolet-' + idx).val(total_lost);
                    $('#reject-print-button-' + idx).removeClass('disabled').removeAttr('disabled',
                        'disabled').html('<em class="icon ni ni-printer-fill"></em>');
                });
                $('#reject-produk-bahan-baku-' + idx).on('click', function() {}).on('change', function() {})
                    .on('keyup', function() {
                        $('#reject-produk-bahan-baku-' + idx)[0].onpaste = e => e.preventDefault();
                        $('#reject-print-button-' + idx).removeClass('disabled').removeAttr('disabled',
                            'disabled').html('<em class="icon ni ni-printer-fill"></em>');
                    });
                var reject_product_berat_netto_sorting = parseFloat($(
                    '#reject-product-berat-netto-sorting-' + idx).val()) || 0;
                var reject_product_berat_bruto = parseFloat($('#reject-product-berat-bruto-ultraviolet-' +
                    idx).val()) || 0;
                var reject_product_berat_timbangan = parseFloat($(
                    '#reject-product-berat-keranjang-ultraviolet-' + idx).val()) || 0;
                var reject_product_berat_netto = parseFloat($('#reject-product-berat-netto-ultraviolet-' +
                    idx).val()) || 0;
                var reject_product_susut = parseFloat($('#reject-product-susut-ultraviolet-' + idx)
                    .val()) || 0;
                var reject_product_total_weight = parseFloat($('#reject-product-total-weight-' + idx)
                    .html()) || 0;
                total_netto_reject_product = reject_product_berat_bruto - reject_product_berat_timbangan;
                total_susut_reject_product = reject_product_total_weight - total_netto_reject_product;
                $('#reject-product-berat-netto-ultraviolet-' + idx).val(total_netto_reject_product);
                $('#reject-product-susut-ultraviolet-' + idx).val(total_susut_reject_product);
                $('#reject-product-berat-bruto-ultraviolet-' + idx).on('click', function() {
                    $(this).select().val('');
                }).on('change', function() {
                    $('#reject-product-berat-netto-ultraviolet-' + idx).val(
                        total_netto_reject_product);
                    $('#reject-product-susut-ultraviolet-' + idx).val(total_susut_reject_product);
                }).on('keyup', function() {
                    let inputStart, inputStop;
                    $('#reject-product-berat-bruto-ultraviolet-' + idx)[0].onpaste = e => e
                        .preventDefault();
                    var lastInput;
                    let checkValidity = () => {
                        if ($('#reject-product-berat-bruto-ultraviolet-' + idx).val().length <
                            1) {
                            $('#reject-product-berat-bruto-ultraviolet-' + idx).val('');
                        } else {}
                        timeout = false;
                    }
                    let timeout = false;
                    $('#reject-product-berat-bruto-ultraviolet-' + idx).keypress(function(e) {
                        if (performance.now() - lastInput > 50) {
                            $('#reject-product-berat-bruto-ultraviolet-' + idx).val('');
                        }
                        lastInput = performance.now();
                        if (!timeout) {
                            timeout = setTimeout(checkValidity, 50);
                        }
                    });
                    $('#reject-product-berat-netto-ultraviolet-' + idx).val(
                        total_netto_reject_product);
                    $('#reject-product-susut-ultraviolet-' + idx).val(total_susut_reject_product);
                    $('#reject-product-print-button-' + idx).removeClass('disabled').removeAttr(
                        'disabled',
                        'disabled').html('<em class="icon ni ni-printer-fill"></em>');
                });
                $('#reject-product-berat-keranjang-ultraviolet-' + idx).on('click', function() {
                    $(this).select().val('');
                }).on('change', function() {
                    $('#reject-product-berat-netto-ultraviolet-' + idx).val(
                        total_netto_reject_product);
                    $('#reject-product-susut-ultraviolet-' + idx).val(total_susut_reject_product);
                }).on('keyup', function() {
                    $('#reject-product-berat-keranjang-ultraviolet-' + idx)[0].onpaste = e => e
                        .preventDefault();
                    $('#reject-product-berat-netto-ultraviolet-' + idx).val(
                        total_netto_reject_product);
                    $('#reject-product-susut-ultraviolet-' + idx).val(total_susut_reject_product);
                    $('#reject-product-print-button-' + idx).removeClass('disabled').removeAttr(
                        'disabled', 'disabled').html(
                        '<em class="icon ni ni-printer-fill"></em>');
                });
                var not_passed_berat_netto_sorting = parseFloat($('#not-passed-berat-netto-sorting-' + idx)
                    .val()) || 0;
                var not_passed_berat_bruto = parseFloat($('#not-passed-berat-bruto-ultraviolet-' + idx)
                    .val()) || 0;
                var not_passed_berat_timbangan = parseFloat($('#not-passed-berat-keranjang-ultraviolet-' +
                        idx)
                    .val()) || 0;
                var not_passed_berat_netto = parseFloat($('#not-passed-berat-netto-ultraviolet-' + idx)
                    .val()) || 0;
                var not_passed_susut = parseFloat($('#not-passed-susut-ultraviolet-' + idx).val()) || 0;
                var not_passed_total_weight = parseFloat($('#not-passed-total-weight-' + idx).html()) || 0;
                total_netto_not_passed = not_passed_berat_bruto - not_passed_berat_timbangan;
                total_susut_reject = not_passed_total_weight - total_netto_not_passed;
                $('#not-passed-berat-netto-ultraviolet-' + idx).val(total_netto_not_passed);
                $('#not-passed-susut-ultraviolet-' + idx).val(total_susut_reject);
                $('#not-passed-berat-bruto-ultraviolet-' + idx).on('click', function() {
                    $(this).select().val('');
                }).on('change', function() {
                    $('#not-passed-berat-netto-ultraviolet-' + idx).val(total_netto_not_passed);
                    $('#not-passed-susut-ultraviolet-' + idx).val(total_susut_reject);
                }).on('keyup', function() {
                    let inputStart, inputStop;
                    $('#not-passed-berat-bruto-ultraviolet-' + idx)[0].onpaste = e => e
                        .preventDefault();
                    var lastInput;
                    let checkValidity = () => {
                        if ($('#not-passed-berat-bruto-ultraviolet-' + idx).val().length < 1) {
                            $('#not-passed-berat-bruto-ultraviolet-' + idx).val('');
                        } else {}
                        timeout = false;
                    }
                    let timeout = false;
                    $('#not-passed-berat-bruto-ultraviolet-' + idx).keypress(function(e) {
                        if (performance.now() - lastInput > 50) {
                            $('#not-passed-berat-bruto-ultraviolet-' + idx).val('');
                        }
                        lastInput = performance.now();
                        if (!timeout) {
                            timeout = setTimeout(checkValidity, 50);
                        }
                    });
                    $('#not-passed-berat-netto-ultraviolet-' + idx).val(total_netto_not_passed);
                    $('#not-passed-susut-ultraviolet-' + idx).val(total_susut_reject);
                    $('#not-passed-print-button-' + idx).removeClass('disabled').removeAttr(
                        'disabled',
                        'disabled').html('<em class="icon ni ni-printer-fill"></em>');
                });
                $('#not-passed-berat-keranjang-ultraviolet-' + idx).on('click', function() {
                    $(this).select().val('');
                }).on('change', function() {
                    $('#not-passed-berat-netto-ultraviolet-' + idx).val(total_netto_not_passed);
                    $('#not-passed-susut-ultraviolet-' + idx).val(total_susut_reject);
                }).on('keyup', function() {
                    $('#not-passed-berat-keranjang-ultraviolet-' + idx)[0].onpaste = e => e
                        .preventDefault();
                    $('#not-passed-berat-netto-ultraviolet-' + idx).val(total_netto_not_passed);
                    $('#not-passed-susut-ultraviolet-' + idx).val(total_susut_reject);
                    $('#not-passed-print-button-' + idx).removeClass('disabled').removeAttr(
                        'disabled', 'disabled').html(
                        '<em class="icon ni ni-printer-fill"></em>');
                });
            });
            $(document).on('click', '.printed', function(e) {
                e.preventDefault();
                //var sid = $(this).closest('tr').find('#print-value').data('idx');
                var sorting_status = $(this).closest('tr').find('#print-value').data('status-sorting');
                var status_final = $(this).closest('tr').find('.select-status').val();
                var total_weight = $(this).closest('tr').find('.total-weight').html();
                var product_name = $(this).closest('tr').find('.product-name').html();
                var berat_bruto_ultraviolet = $(this).closest('tr').find('.berat-bruto-ultraviolet').val();
                var berat_keranjang_ultraviolet = $(this).closest('tr').find('.berat-keranjang-ultraviolet')
                    .val();
                var berat_netto_ultraviolet = $(this).closest('tr').find('.berat-netto-ultraviolet').val();
                var susut_ultraviolet = $(this).closest('tr').find('.susut-ultraviolet').val();
                var url_save =
                    '{{ route('tambah-ultraviolet', ['id' => $dataShareLine->id, 'idp' => $dataUltraviolet->id, 'idl' => $dataUltraviolet->id_label]) }}';
                //url_save = url_save.replace(':sid', sid);
                $.ajax({
                    url: url_save,
                    type: 'GET',
                    _token: token,
                    enctype: 'multipart/form-data',
                    data: {
                        berat_bruto_ultraviolet: berat_bruto_ultraviolet,
                        berat_keranjang_ultraviolet: berat_keranjang_ultraviolet,
                        berat_netto_ultraviolet: berat_netto_ultraviolet,
                        susut_ultraviolet: susut_ultraviolet,
                        produk_bahan_baku: product_name,
                        status_sorting: sorting_status,
                        status_final: status_final,
                        total_berat: total_weight
                    },
                    dataType: 'json',
                    async: true,
                    beforeSend: function() {},
                    success: function(data) {
                        if (data.code == 0) {
                            reloadTableFinish();
                            reloadTableRejectProduct();
                            $('.table-reject').DataTable().ajax.reload(null, false);
                            $('.table-history').DataTable().ajax.reload(null, false);
                            $('.table-not-passed').DataTable().ajax.reload(null, false);
                            $('.table-transfer').DataTable().ajax.reload(null, false);
                            $('.table-not-ultraviolet-complete').DataTable().ajax.reload(null,
                                false);
                            reloadTableFinishUV();
                            reloadCountUltraviolet();
                            reloadSumFinishSortingCutting();
                            reloadSumFinishUltraviolet();
                            reloadSumRejectUltraviolet();
                            reloadSumShrinkUltraviolet();
                            reloadTableNotUV();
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
                            reloadTableFinish();
                            reloadTableRejectProduct();
                            $('.table-reject').DataTable().ajax.reload(null, false);
                            $('.table-history').DataTable().ajax.reload(null, false);
                            $('.table-not-passed').DataTable().ajax.reload(null, false);
                            $('.table-transfer').DataTable().ajax.reload(null, false);
                            $('.table-not-ultraviolet-complete').DataTable().ajax.reload(null,
                                false);
                            reloadTableFinishUV();
                            reloadCountUltraviolet();
                            reloadSumFinishSortingCutting();
                            reloadSumFinishUltraviolet();
                            reloadSumRejectUltraviolet();
                            reloadSumShrinkUltraviolet();
                            reloadTableNotUV();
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
            });
            $(document).on('click', '.button-add-finish', function(e) {
                e.preventDefault();
                var checksackdata = [];
                $('.checker:checked').each(function(e) {
                    checksackdata.push($(this).data('idx'));
                });
                var url_print_all =
                    "{{ route('view-print-finish-ultraviolet', ['id' => $dataShareLine->id, 'idp' => $dataUltraviolet->id, 'idl' => $dataUltraviolet->id_label]) }}";
                //var url_print_all_without_save = "{{ route('print-finish-ultraviolet', ['id' => $dataShareLine->id, 'idp' => $dataUltraviolet->id, 'idl' => $dataUltraviolet->id_label, ':data']) }}";
                var url_print_all_without_save =
                    "{{ route('print-label-y') }}?share_line=:share_line&production=:production&label=:label&number=:number";
                separator = '-';
                var new_checksackdata = checksackdata.join(separator);
                url_print_all_without_save = url_print_all_without_save.replace(':number',
                    new_checksackdata);
                url_print_all_without_save = url_print_all_without_save.replace(':share_line',
                    '{{ $dataShareLine->id }}');
                url_print_all_without_save = url_print_all_without_save.replace(':production',
                    '{{ $dataUltraviolet->id }}');
                url_print_all_without_save = url_print_all_without_save.replace(':label',
                    '{{ $dataUltraviolet->id_label }}');
                $.ajax({
                    url: url_print_all,
                    type: 'GET',
                    _token: token,
                    enctype: 'multipart/form-data',
                    data: {
                        data_finish: checksackdata
                    },
                    dataType: 'json',
                    async: true,
                    beforeSend: function() {
                        $('.print-finish').addClass('text-center').html(
                            '<div class="text-center"><iframe frameBorder="0" class="img-fluid" src="https://embed.lottiefiles.com/animation/99109"></iframe><br><b class="text-dark text-center font-weight-bold lead">Loading...</b></div>'
                        );
                    },
                    success: function(data) {
                        if (data.code == 0) {
                            $('.print-finish').addClass('text-center').html(
                                '<div class="text-center"><iframe frameBorder="0" class="img-fluid" src="https://embed.lottiefiles.com/animation/5081"></iframe> <br><p class="text-secondary text-center font-weight-bold lead">Belum Ada Data!</p></div>'
                            );
                            reloadTableFinish();
                            reloadTableRejectProduct();
                            $('.table-reject').DataTable().ajax.reload(null, false);
                            $('.table-history').DataTable().ajax.reload(null, false);
                            $('.table-not-passed').DataTable().ajax.reload(null, false);
                            $('.table-transfer').DataTable().ajax.reload(null, false);
                            $('.table-not-ultraviolet-complete').DataTable().ajax.reload(null,
                                false);
                            reloadTableFinishUV();
                            reloadCountUltraviolet();
                            reloadSumFinishSortingCutting();
                            reloadSumFinishUltraviolet();
                            reloadSumRejectUltraviolet();
                            reloadSumShrinkUltraviolet();
                            reloadTableNotUV();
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
                            $('.print-finish').removeClass('text-center').html('');
                            $.each(data.elements, function(index, value) {
                                $('.print-finish').append(value.elements);
                                $('.sack-select').select2();
                            });
                            reloadTableFinish();
                            reloadTableRejectProduct();
                            $('.table-reject').DataTable().ajax.reload(null, false);
                            $('.table-history').DataTable().ajax.reload(null, false);
                            $('.table-not-passed').DataTable().ajax.reload(null, false);
                            $('.table-transfer').DataTable().ajax.reload(null, false);
                            $('.table-not-ultraviolet-complete').DataTable().ajax.reload(null,
                                false);
                            reloadTableFinishUV();
                            reloadCountUltraviolet();
                            reloadSumFinishSortingCutting();
                            reloadSumFinishUltraviolet();
                            reloadSumRejectUltraviolet();
                            reloadSumShrinkUltraviolet();
                            reloadTableNotUV();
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
                        } else if (data.code == 2) {
                            $('.print-finish').addClass('text-center').html(
                                '<div class="text-center"><iframe frameBorder="0" class="img-fluid" src="https://embed.lottiefiles.com/animation/5081"></iframe> <br><p class="text-secondary text-center font-weight-bold lead">Data Print Sudah Ada! Lihat Jendela Print!</p></div>'
                            );
                            //centeredPopup(url_print_all_without_save, 'myWindow', '1024', '600', 'yes');
                            location.href = url_print_all_without_save;
                            reloadTableFinish();
                            reloadTableRejectProduct();
                            $('.table-reject').DataTable().ajax.reload(null, false);
                            $('.table-history').DataTable().ajax.reload(null, false);
                            $('.table-not-passed').DataTable().ajax.reload(null, false);
                            $('.table-transfer').DataTable().ajax.reload(null, false);
                            $('.table-not-ultraviolet-complete').DataTable().ajax.reload(null,
                                false);
                            reloadTableFinishUV();
                            reloadCountUltraviolet();
                            reloadSumFinishSortingCutting();
                            reloadSumFinishUltraviolet();
                            reloadSumRejectUltraviolet();
                            reloadSumShrinkUltraviolet();
                            reloadTableNotUV();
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
                        $('.print-finish').addClass('text-center').html(
                            '<div class="text-center"><iframe frameBorder="0" class="img-fluid" src="https://embed.lottiefiles.com/animation/5081"></iframe> <br><p class="text-secondary text-center font-weight-bold lead">Belum Ada Data!</p></div>'
                        );
                        errorMessageToast();
                        //error.play();
                        //clearconsole();
                    }
                });
            });
            $(document).on('change', '.sack-select', function(e) {
                e.preventDefault();
                /* var sid = $(this).closest('.loop-print-finish').data('id');
                var data_label = $(this).closest('.loop-print-finish').data('label'); */
                var total_weights = parseFloat($(this).closest('.loop-print-finish').find('.total-weights')
                    .html()) || 0;
                var sack_select = $(this).closest('.loop-print-finish').find('.sack-select').val();
                var total_sack = parseInt($(this).closest('.loop-print-finish').find('.total-sack').val());
                var residual_quotient = parseFloat($(this).closest('.loop-print-finish').find(
                    '.residual-quotient').html()) || 0;
                var new_total_sack = ~~(total_weights / sack_select);
                var total_residual = total_weights % sack_select;
                $(this).closest('.loop-print-finish').find('.total-sack').val(new_total_sack);
                $(this).closest('.loop-print-finish').find('.residual-quotient').html(total_residual);
                $(this).closest('.loop-print-finish').attr('data-total-weights', total_weights);
                $(this).closest('.loop-print-finish').attr('data-sack-select', sack_select);
                $(this).closest('.loop-print-finish').attr('data-total-sack', new_total_sack);
                $(this).closest('.loop-print-finish').attr('data-residual-quotient', total_residual);
            });
            $(document).on('keyup', '.code-product', function() {
                /* var sid = $(this).closest('.loop-print-finish').data('id');
                var data_label = $(this).closest('.loop-print-finish').data('label'); */
                var first_label_barcode = $(this).closest('.loop-print-finish').find('.data-label-finish')
                    .html();
                var label_product = $(this).val().toUpperCase();
                var last_label_barcode = $(this).closest('.loop-print-finish').find('.last-code-label')
                    .html();
                var all_barcode = first_label_barcode + label_product + last_label_barcode;
                $(this).closest('.loop-print-finish').find('.code-label').html(label_product);
                $(this).closest('.loop-print-finish').attr('data-label', all_barcode);
            });
            $(document).on('change', '.sack-select-not-ultraviolet', function(e) {
                e.preventDefault();
                /* var sid = $(this).closest('.loop-print-not-ultraviolet').data('id');
                var data_label = $(this).closest('.loop-print-not-ultraviolet').data('label'); */
                var total_weights = parseFloat($(this).closest('.loop-print-not-ultraviolet').find(
                        '.total-weights-not-ultraviolet')
                    .html()) || 0;
                var sack_select = $(this).closest('.loop-print-not-ultraviolet').find(
                    '.sack-select-not-ultraviolet').val();
                var total_sack = parseInt($(this).closest('.loop-print-not-ultraviolet').find(
                    '.total-sack-not-ultraviolet').val());
                var residual_quotient = parseFloat($(this).closest('.loop-print-not-ultraviolet').find(
                    '.residual-quotient-not-ultraviolet').html()) || 0;
                var new_total_sack = ~~(total_weights / sack_select);
                var total_residual = total_weights % sack_select;
                $(this).closest('.loop-print-not-ultraviolet').find('.total-sack-not-ultraviolet').val(
                    new_total_sack);
                $(this).closest('.loop-print-not-ultraviolet').find('.residual-quotient-not-ultraviolet')
                    .html(total_residual);
                $(this).closest('.loop-print-not-ultraviolet').attr('data-total-weights', total_weights);
                $(this).closest('.loop-print-not-ultraviolet').attr('data-sack-select', sack_select);
                $(this).closest('.loop-print-not-ultraviolet').attr('data-total-sack', new_total_sack);
                $(this).closest('.loop-print-not-ultraviolet').attr('data-residual-quotient',
                    total_residual);
            });
            $(document).on('keyup', '.code-product-not-ultraviolet', function() {
                /* var sid = $(this).closest('.loop-print-not-ultraviolet').data('id');
                var data_label = $(this).closest('.loop-print-not-ultraviolet').data('label'); */
                var first_label_barcode = $(this).closest('.loop-print-not-ultraviolet').find(
                    '.data-label-finish').html();
                var label_product = $(this).val().toUpperCase();
                var last_label_barcode = $(this).closest('.loop-print-not-ultraviolet').find(
                    '.last-code-label').html();
                var all_barcode = first_label_barcode + label_product + last_label_barcode;
                $(this).closest('.loop-print-not-ultraviolet').find('.code-label').html(label_product);
                $(this).closest('.loop-print-not-ultraviolet').attr('data-label', all_barcode);
            });
            $(document).on('keyup', '.code-product-reject', function() {
                /* var sid = $(this).closest('.loop-print-reject').data('id');
                var data_label = $(this).closest('.loop-print-reject').data('label'); */
                var first_label_barcode = $(this).closest('.loop-print-reject').find('.data-label-finish')
                    .html();
                var label_product = $(this).val().toUpperCase();
                var last_label_barcode = $(this).closest('.loop-print-reject').find('.last-code-label')
                    .html();
                var all_barcode = first_label_barcode + label_product + last_label_barcode;
                $(this).closest('.loop-print-reject').find('.code-label').html(label_product);
                $(this).closest('.loop-print-reject').attr('data-label', all_barcode);
            });
            $(document).on('click', '.button-add-not-ultraviolet', function(e) {
                e.preventDefault();
                var checksackdata = [];
                $('.checker:checked').each(function(e) {
                    checksackdata.push($(this).data('id'));
                });
                var url_print_all =
                    "{{ route('view-print-not-ultraviolet', ['id' => $dataShareLine->id, 'idp' => $dataUltraviolet->id, 'idl' => $dataUltraviolet->id_label]) }}";
                var url_print_all_without_save =
                    "{{ route('print-label-y-z') }}?share_line=:share_line&production=:production&label=:label&number=:number&status=:status";
                separator = '-';
                var new_checksackdata = checksackdata.join(separator);
                url_print_all_without_save = url_print_all_without_save.replace(':number',
                    new_checksackdata);
                url_print_all_without_save = url_print_all_without_save.replace(':share_line',
                    '{{ $dataShareLine->id }}');
                url_print_all_without_save = url_print_all_without_save.replace(':production',
                    '{{ $dataUltraviolet->id }}');
                url_print_all_without_save = url_print_all_without_save.replace(':label',
                    '{{ $dataUltraviolet->id_label }}');
                url_print_all_without_save = url_print_all_without_save.replace(':status',
                    'residual');
                $.ajax({
                    url: url_print_all,
                    type: 'GET',
                    _token: token,
                    enctype: 'multipart/form-data',
                    data: {
                        data_not_ultraviolet: checksackdata
                    },
                    dataType: 'json',
                    async: true,
                    beforeSend: function() {
                        $('.print-not-ultraviolet').addClass('text-center').html(
                            '<div class="text-center"><iframe frameBorder="0" class="img-fluid" src="https://embed.lottiefiles.com/animation/99109"></iframe><br><b class="text-dark text-center font-weight-bold lead">Loading...</b></div>'
                        );
                    },
                    success: function(data) {
                        if (data.code == 0) {
                            $('.print-not-ultraviolet').addClass('text-center').html(
                                '<div class="text-center"><iframe frameBorder="0" class="img-fluid" src="https://embed.lottiefiles.com/animation/5081"></iframe> <br><p class="text-secondary text-center font-weight-bold lead">Belum Ada Data!</p></div>'
                            );
                            reloadTableFinish();
                            reloadTableRejectProduct();
                            $('.table-reject').DataTable().ajax.reload(null, false);
                            $('.table-history').DataTable().ajax.reload(null, false);
                            $('.table-not-passed').DataTable().ajax.reload(null, false);
                            $('.table-transfer').DataTable().ajax.reload(null, false);
                            $('.table-not-ultraviolet-complete').DataTable().ajax.reload(null,
                                false);
                            reloadTableFinishUV();
                            reloadCountUltraviolet();
                            reloadSumFinishSortingCutting();
                            reloadSumFinishUltraviolet();
                            reloadSumRejectUltraviolet();
                            reloadSumShrinkUltraviolet();
                            reloadTableNotUV();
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
                            $('.print-not-ultraviolet').removeClass('text-center').html('');
                            $.each(data.elements, function(index, value) {
                                $('.print-not-ultraviolet').append(value.elements);
                                $('.sack-select-not-ultraviolet').select2();
                            });
                            reloadTableFinish();
                            reloadTableRejectProduct();
                            $('.table-reject').DataTable().ajax.reload(null, false);
                            $('.table-history').DataTable().ajax.reload(null, false);
                            $('.table-not-passed').DataTable().ajax.reload(null, false);
                            $('.table-transfer').DataTable().ajax.reload(null, false);
                            $('.table-not-ultraviolet-complete').DataTable().ajax.reload(null,
                                false);
                            reloadTableFinishUV();
                            reloadCountUltraviolet();
                            reloadSumFinishSortingCutting();
                            reloadSumFinishUltraviolet();
                            reloadSumRejectUltraviolet();
                            reloadSumShrinkUltraviolet();
                            reloadTableNotUV();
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
                        } else if (data.code == 2) {
                            $('.print-not-ultraviolet').addClass('text-center').html(
                                '<div class="text-center"><iframe frameBorder="0" class="img-fluid" src="https://embed.lottiefiles.com/animation/5081"></iframe> <br><p class="text-secondary text-center font-weight-bold lead">Data Print Sudah Ada! Lihat Jendela Print!</p></div>'
                            );
                            //centeredPopup(url_print_all_without_save, 'myWindow', '1024', '600', 'yes');
                            location.href = url_print_all_without_save;
                            reloadTableFinish();
                            reloadTableRejectProduct();
                            $('.table-reject').DataTable().ajax.reload(null, false);
                            $('.table-history').DataTable().ajax.reload(null, false);
                            $('.table-not-passed').DataTable().ajax.reload(null, false);
                            $('.table-transfer').DataTable().ajax.reload(null, false);
                            $('.table-not-ultraviolet-complete').DataTable().ajax.reload(null,
                                false);
                            reloadTableFinishUV();
                            reloadCountUltraviolet();
                            reloadSumFinishSortingCutting();
                            reloadSumFinishUltraviolet();
                            reloadSumRejectUltraviolet();
                            reloadSumShrinkUltraviolet();
                            reloadTableNotUV();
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
                        $('.print-not-ultraviolet').addClass('text-center').html(
                            '<div class="text-center"><iframe frameBorder="0" class="img-fluid" src="https://embed.lottiefiles.com/animation/5081"></iframe> <br><p class="text-secondary text-center font-weight-bold lead">Belum Ada Data!</p></div>'
                        );
                        errorMessageToast();
                        //error.play();
                        //clearconsole();
                    }
                });
            });
            $(document).on('click', '.button-save-not-ultraviolet', function(e) {
                e.preventDefault();
                var sid = [];
                var data_label = [];
                var total_weights = [];
                var sack_select = [];
                var total_sack = [];
                var residual_quotient = [];
                $('.loop-print-not-ultraviolet').each(function() {
                    sid.push($(this).data('id'));
                    data_label.push($(this).data('label'));
                    total_weights.push(parseFloat($(this).data('total-weights')) || 0);
                    sack_select.push($(this).data('sack-select'));
                    total_sack.push(parseInt($(this).find('.total-sack-not-ultraviolet').val()));
                    residual_quotient.push(parseFloat($(this).data('residual-quotient')) || 0);
                });
                var url_update_all =
                    "{{ route('store-print-not-ultraviolet', ['id' => $dataShareLine->id, 'idp' => $dataUltraviolet->id, 'idl' => $dataUltraviolet->id_label]) }}";
                //var url_print_all = "{{ route('print-finish-ultraviolet', ['id' => $dataShareLine->id, 'idp' => $dataUltraviolet->id, 'idl' => $dataUltraviolet->id_label, ':data']) }}";
                var url_print_all =
                    "{{ route('print-label-y-z') }}?share_line=:share_line&production=:production&label=:label&number=:number&status=:status";
                separator = '-';
                var new_checksackdata = sid.join(separator);
                url_print_all = url_print_all.replace(':number', new_checksackdata);
                url_print_all = url_print_all.replace(':share_line', '{{ $dataShareLine->id }}');
                url_print_all = url_print_all.replace(':production', '{{ $dataUltraviolet->id }}');
                url_print_all = url_print_all.replace(':label', '{{ $dataUltraviolet->id_label }}');
                url_print_all = url_print_all.replace(':status', 'residual');
                $.ajax({
                    url: url_update_all,
                    type: 'GET',
                    _token: token,
                    enctype: 'multipart/form-data',
                    data: {
                        id: sid,
                        data_label: data_label,
                        total_weights: total_weights,
                        sack_select: sack_select,
                        total_sack: total_sack,
                        residual_quotient: residual_quotient
                    },
                    dataType: 'json',
                    async: true,
                    beforeSend: function() {},
                    success: function(data) {
                        if (data.code == 0) {
                            reloadTableFinish();
                            reloadTableRejectProduct();
                            $('.table-reject').DataTable().ajax.reload(null, false);
                            $('.table-history').DataTable().ajax.reload(null, false);
                            $('.table-not-passed').DataTable().ajax.reload(null, false);
                            $('.table-transfer').DataTable().ajax.reload(null, false);
                            $('.table-not-ultraviolet-complete').DataTable().ajax.reload(null,
                                false);
                            reloadTableFinishUV();
                            reloadCountUltraviolet();
                            reloadSumFinishSortingCutting();
                            reloadSumFinishUltraviolet();
                            reloadSumRejectUltraviolet();
                            reloadSumShrinkUltraviolet();
                            reloadTableNotUV();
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
                            //centeredPopup(url_print_all, 'myWindow', '1024', '600', 'yes');
                            location.href = url_print_all;
                            reloadTableFinish();
                            reloadTableRejectProduct();
                            $('.table-reject').DataTable().ajax.reload(null, false);
                            $('.table-history').DataTable().ajax.reload(null, false);
                            $('.table-not-passed').DataTable().ajax.reload(null, false);
                            $('.table-transfer').DataTable().ajax.reload(null, false);
                            $('.table-not-ultraviolet-complete').DataTable().ajax.reload(null,
                                false);
                            reloadTableFinishUV();
                            reloadCountUltraviolet();
                            reloadSumFinishSortingCutting();
                            reloadSumFinishUltraviolet();
                            reloadSumRejectUltraviolet();
                            reloadSumShrinkUltraviolet();
                            reloadTableNotUV();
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
            $(document).on('click', '.label-all-not-ultraviolet', function(e) {
                e.preventDefault();
                var checksackdata = [];
                $('.checker:checked').each(function(e) {
                    checksackdata.push($(this).data('id'));
                });
                var url_print_all =
                    "{{ route('view-label-not-ultraviolet', ['id' => $dataShareLine->id, 'idp' => $dataUltraviolet->id, 'idl' => $dataUltraviolet->id_label]) }}";
                var url_print_all_without_save =
                    "{{ route('print-label-y-z') }}?share_line=:share_line&production=:production&label=:label&number=:number&status=:status";
                separator = '-';
                var new_checksackdata = checksackdata.join(separator);
                url_print_all_without_save = url_print_all_without_save.replace(':number',
                    new_checksackdata);
                url_print_all_without_save = url_print_all_without_save.replace(':share_line',
                    '{{ $dataShareLine->id }}');
                url_print_all_without_save = url_print_all_without_save.replace(':production',
                    '{{ $dataUltraviolet->id }}');
                url_print_all_without_save = url_print_all_without_save.replace(':label',
                    '{{ $dataUltraviolet->id_label }}');
                url_print_all_without_save = url_print_all_without_save.replace(':status',
                    'ultraviolet');
                $.ajax({
                    url: url_print_all,
                    type: 'GET',
                    _token: token,
                    enctype: 'multipart/form-data',
                    data: {
                        data_not_ultraviolet: checksackdata
                    },
                    dataType: 'json',
                    async: true,
                    beforeSend: function() {
                        $('.label-reject-not-ultraviolet').addClass('text-center').html(
                            '<div class="text-center"><iframe frameBorder="0" class="img-fluid" src="https://embed.lottiefiles.com/animation/99109"></iframe><br><b class="text-dark text-center font-weight-bold lead">Loading...</b></div>'
                        );
                    },
                    success: function(data) {
                        if (data.code == 0) {
                            $('.label-reject-not-ultraviolet').addClass('text-center').html(
                                '<div class="text-center"><iframe frameBorder="0" class="img-fluid" src="https://embed.lottiefiles.com/animation/5081"></iframe> <br><p class="text-secondary text-center font-weight-bold lead">Belum Ada Data!</p></div>'
                            );
                            reloadTableFinish();
                            reloadTableRejectProduct();
                            $('.table-reject').DataTable().ajax.reload(null, false);
                            $('.table-history').DataTable().ajax.reload(null, false);
                            $('.table-not-passed').DataTable().ajax.reload(null, false);
                            $('.table-transfer').DataTable().ajax.reload(null, false);
                            $('.table-not-ultraviolet-complete').DataTable().ajax.reload(null,
                                false);
                            reloadTableFinishUV();
                            reloadCountUltraviolet();
                            reloadSumFinishSortingCutting();
                            reloadSumFinishUltraviolet();
                            reloadSumRejectUltraviolet();
                            reloadSumShrinkUltraviolet();
                            reloadTableNotUV();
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
                            $('.label-reject-not-ultraviolet').removeClass('text-center').html(
                                '');
                            $.each(data.elements, function(index, value) {
                                $('.label-reject-not-ultraviolet').append(value
                                    .elements);
                                //$('.sack-select-not-ultraviolet').select2();
                            });
                            reloadTableFinish();
                            reloadTableRejectProduct();
                            $('.table-reject').DataTable().ajax.reload(null, false);
                            $('.table-history').DataTable().ajax.reload(null, false);
                            $('.table-not-passed').DataTable().ajax.reload(null, false);
                            $('.table-transfer').DataTable().ajax.reload(null, false);
                            $('.table-not-ultraviolet-complete').DataTable().ajax.reload(null,
                                false);
                            reloadTableFinishUV();
                            reloadCountUltraviolet();
                            reloadSumFinishSortingCutting();
                            reloadSumFinishUltraviolet();
                            reloadSumRejectUltraviolet();
                            reloadSumShrinkUltraviolet();
                            reloadTableNotUV();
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
                        } else if (data.code == 2) {
                            $('.label-reject-not-ultraviolet').addClass('text-center').html(
                                '<div class="text-center"><iframe frameBorder="0" class="img-fluid" src="https://embed.lottiefiles.com/animation/5081"></iframe> <br><p class="text-secondary text-center font-weight-bold lead">Data Print Sudah Ada! Lihat Jendela Print!</p></div>'
                            );
                            //centeredPopup(url_print_all_without_save, 'myWindow', '1024', '600', 'yes');
                            location.href = url_print_all_without_save;
                            reloadTableFinish();
                            reloadTableRejectProduct();
                            $('.table-reject').DataTable().ajax.reload(null, false);
                            $('.table-history').DataTable().ajax.reload(null, false);
                            $('.table-not-passed').DataTable().ajax.reload(null, false);
                            $('.table-transfer').DataTable().ajax.reload(null, false);
                            $('.table-not-ultraviolet-complete').DataTable().ajax.reload(null,
                                false);
                            reloadTableFinishUV();
                            reloadCountUltraviolet();
                            reloadSumFinishSortingCutting();
                            reloadSumFinishUltraviolet();
                            reloadSumRejectUltraviolet();
                            reloadSumShrinkUltraviolet();
                            reloadTableNotUV();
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
                        $('.label-reject-not-ultraviolet').addClass('text-center').html(
                            '<div class="text-center"><iframe frameBorder="0" class="img-fluid" src="https://embed.lottiefiles.com/animation/5081"></iframe> <br><p class="text-secondary text-center font-weight-bold lead">Belum Ada Data!</p></div>'
                        );
                        errorMessageToast();
                        //error.play();
                        //clearconsole();
                    }
                });
            });
            $(document).on('click', '.code-label-z-not-ultraviolet', function(e) {
                e.preventDefault();
                var sid = [];
                var data_label = [];
                /* var total_weights = [];
                var sack_select = [];
                var total_sack = [];
                var residual_quotient = []; */
                $('.loop-print-not-ultraviolet').each(function() {
                    sid.push($(this).data('id'));
                    data_label.push($(this).data('label'));
                    /* total_weights.push(parseFloat($(this).data('total-weights')) || 0);
                    sack_select.push($(this).data('sack-select'));
                    total_sack.push(parseInt($(this).find('.total-sack-not-ultraviolet').val()));
                    residual_quotient.push(parseFloat($(this).data('residual-quotient')) || 0); */
                });
                var url_update_all =
                    "{{ route('store-print-not-ultraviolet', ['id' => $dataShareLine->id, 'idp' => $dataUltraviolet->id, 'idl' => $dataUltraviolet->id_label]) }}";
                //var url_print_all = "{{ route('print-finish-ultraviolet', ['id' => $dataShareLine->id, 'idp' => $dataUltraviolet->id, 'idl' => $dataUltraviolet->id_label, ':data']) }}";
                var url_print_all =
                    "{{ route('print-label-y-z') }}?share_line=:share_line&production=:production&label=:label&number=:number&status=:status";
                separator = '-';
                var new_checksackdata = sid.join(separator);
                url_print_all = url_print_all.replace(':number', new_checksackdata);
                url_print_all = url_print_all.replace(':share_line', '{{ $dataShareLine->id }}');
                url_print_all = url_print_all.replace(':production', '{{ $dataUltraviolet->id }}');
                url_print_all = url_print_all.replace(':label', '{{ $dataUltraviolet->id_label }}');
                url_print_all = url_print_all.replace(':status', 'ultraviolet');
                $.ajax({
                    url: url_update_all,
                    type: 'GET',
                    _token: token,
                    enctype: 'multipart/form-data',
                    data: {
                        id: sid,
                        data_label: data_label,
                        /* total_weights: total_weights,
                        sack_select: sack_select,
                        total_sack: total_sack,
                        residual_quotient: residual_quotient */
                    },
                    dataType: 'json',
                    async: true,
                    beforeSend: function() {},
                    success: function(data) {
                        if (data.code == 0) {
                            reloadTableFinish();
                            reloadTableRejectProduct();
                            $('.table-reject').DataTable().ajax.reload(null, false);
                            $('.table-history').DataTable().ajax.reload(null, false);
                            $('.table-not-passed').DataTable().ajax.reload(null, false);
                            $('.table-transfer').DataTable().ajax.reload(null, false);
                            $('.table-not-ultraviolet-complete').DataTable().ajax.reload(null,
                                false);
                            reloadTableFinishUV();
                            reloadCountUltraviolet();
                            reloadSumFinishSortingCutting();
                            reloadSumFinishUltraviolet();
                            reloadSumRejectUltraviolet();
                            reloadSumShrinkUltraviolet();
                            reloadTableNotUV();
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
                            //centeredPopup(url_print_all, 'myWindow', '1024', '600', 'yes');
                            location.href = url_print_all;
                            reloadTableFinish();
                            reloadTableRejectProduct();
                            $('.table-reject').DataTable().ajax.reload(null, false);
                            $('.table-history').DataTable().ajax.reload(null, false);
                            $('.table-not-passed').DataTable().ajax.reload(null, false);
                            $('.table-transfer').DataTable().ajax.reload(null, false);
                            $('.table-not-ultraviolet-complete').DataTable().ajax.reload(null,
                                false);
                            reloadTableFinishUV();
                            reloadCountUltraviolet();
                            reloadSumFinishSortingCutting();
                            reloadSumFinishUltraviolet();
                            reloadSumRejectUltraviolet();
                            reloadSumShrinkUltraviolet();
                            reloadTableNotUV();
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
            $(document).on('click', '.button-save', function(e) {
                e.preventDefault();
                var sid = [];
                var data_label = [];
                var total_weights = [];
                var sack_select = [];
                var total_sack = [];
                var residual_quotient = [];
                $('.loop-print-finish').each(function() {
                    sid.push($(this).data('id'));
                    data_label.push($(this).data('label'));
                    total_weights.push(parseFloat($(this).data('total-weights')) || 0);
                    sack_select.push($(this).data('sack-select'));
                    total_sack.push(parseInt($(this).find('.total-sack').val()));
                    residual_quotient.push(parseFloat($(this).data('residual-quotient')) || 0);
                });
                var url_update_all =
                    "{{ route('store-print-finish-ultraviolet', ['id' => $dataShareLine->id, 'idp' => $dataUltraviolet->id, 'idl' => $dataUltraviolet->id_label]) }}";
                //var url_print_all = "{{ route('print-finish-ultraviolet', ['id' => $dataShareLine->id, 'idp' => $dataUltraviolet->id, 'idl' => $dataUltraviolet->id_label, ':data']) }}";
                var url_print_all =
                    "{{ route('print-label-y') }}?share_line=:share_line&production=:production&label=:label&number=:number";
                separator = '-';
                var new_checksackdata = sid.join(separator);
                url_print_all = url_print_all.replace(':number', new_checksackdata);
                url_print_all = url_print_all.replace(':share_line', '{{ $dataShareLine->id }}');
                url_print_all = url_print_all.replace(':production', '{{ $dataUltraviolet->id }}');
                url_print_all = url_print_all.replace(':label', '{{ $dataUltraviolet->id_label }}');
                $.ajax({
                    url: url_update_all,
                    type: 'GET',
                    _token: token,
                    enctype: 'multipart/form-data',
                    data: {
                        id: sid,
                        data_label: data_label,
                        total_weights: total_weights,
                        sack_select: sack_select,
                        total_sack: total_sack,
                        residual_quotient: residual_quotient
                    },
                    dataType: 'json',
                    async: true,
                    beforeSend: function() {},
                    success: function(data) {
                        if (data.code == 0) {
                            reloadTableFinish();
                            reloadTableRejectProduct();
                            $('.table-reject').DataTable().ajax.reload(null, false);
                            $('.table-history').DataTable().ajax.reload(null, false);
                            $('.table-not-passed').DataTable().ajax.reload(null, false);
                            $('.table-transfer').DataTable().ajax.reload(null, false);
                            $('.table-not-ultraviolet-complete').DataTable().ajax.reload(null,
                                false);
                            reloadTableFinishUV();
                            reloadCountUltraviolet();
                            reloadSumFinishSortingCutting();
                            reloadSumFinishUltraviolet();
                            reloadSumRejectUltraviolet();
                            reloadSumShrinkUltraviolet();
                            reloadTableNotUV();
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
                            //centeredPopup(url_print_all, 'myWindow', '1024', '600', 'yes');
                            location.href = url_print_all;
                            reloadTableFinish();
                            reloadTableRejectProduct();
                            $('.table-reject').DataTable().ajax.reload(null, false);
                            $('.table-history').DataTable().ajax.reload(null, false);
                            $('.table-not-passed').DataTable().ajax.reload(null, false);
                            $('.table-transfer').DataTable().ajax.reload(null, false);
                            $('.table-not-ultraviolet-complete').DataTable().ajax.reload(null,
                                false);
                            reloadTableFinishUV();
                            reloadCountUltraviolet();
                            reloadSumFinishSortingCutting();
                            reloadSumFinishUltraviolet();
                            reloadSumRejectUltraviolet();
                            reloadSumShrinkUltraviolet();
                            reloadTableNotUV();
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
            $(document).on('click', '.finish-printed', function(e) {
                e.preventDefault();
                var sid = [];
                sid.push($(this).data('id'));
                var url_print_all =
                    "{{ route('print-finish-ultraviolet', ['id' => $dataShareLine->id, 'idp' => $dataUltraviolet->id, 'idl' => $dataUltraviolet->id_label, 'data' => ':data']) }}";
                separator = '-';
                var new_checksackdata = sid.join(separator);
                url_print_all = url_print_all.replace(':data', new_checksackdata);
                centeredPopup(url_print_all, 'myWindow', '1024', '600', 'yes');
                reloadTableFinish();
                reloadTableRejectProduct();
                $('.table-reject').DataTable().ajax.reload(null, false);
                $('.table-history').DataTable().ajax.reload(null, false);
                $('.table-not-passed').DataTable().ajax.reload(null, false);
                $('.table-transfer').DataTable().ajax.reload(null, false);
                $('.table-not-ultraviolet-complete').DataTable().ajax.reload(null, false);
                reloadTableFinishUV();
                reloadCountUltraviolet();
                reloadSumFinishSortingCutting();
                reloadSumFinishUltraviolet();
                reloadSumRejectUltraviolet();
                reloadTableNotUV();
                reloadSumShrinkUltraviolet();
                reloadDotsNotifications();
                Swal.fire({
                    position: 'top-end',
                    icon: 'success',
                    title: 'Print per Label berhasil, cek Jendela Print',
                    showConfirmButton: false,
                    timer: 3000,
                    toast: true
                });
                //success.play();
                //clearconsole();
            });
            $(document).on('click', '.print-all-reject', function(e) {
                e.preventDefault();
                var status = $(this).data('status');
                var checksackdata = [];
                var products = [];
                $('.checker:checked').each(function(e) {
                    checksackdata.push($(this).data('id'));
                    products.push($(this).data('products'));
                });
                var url_print_all_reject =
                    "{{ route('store-print-reject-ultraviolet', ['id' => $dataShareLine->id, 'idp' => $dataUltraviolet->id, 'idl' => $dataUltraviolet->id_label]) }}";
                //var url_print_all = "{{ route('print-reject-ultraviolet', ['id' => $dataShareLine->id, 'idp' => $dataUltraviolet->id, 'idl' => $dataUltraviolet->id_label, ':data']) }}";
                var url_print_all =
                    "{{ route('print-label-z') }}?share_line=:share_line&production=:production&label=:label&number=:number&status=:status";
                separator = '-';
                var new_checksackdata = checksackdata.join(separator);
                url_print_all = url_print_all.replace(':number', new_checksackdata);
                url_print_all = url_print_all.replace(':share_line', '{{ $dataShareLine->id }}');
                url_print_all = url_print_all.replace(':production', '{{ $dataUltraviolet->id }}');
                url_print_all = url_print_all.replace(':label', '{{ $dataUltraviolet->id_label }}');
                url_print_all = url_print_all.replace(':status', status);
                $.ajax({
                    url: url_print_all_reject,
                    type: 'GET',
                    _token: token,
                    enctype: 'multipart/form-data',
                    data: {
                        data_reject: checksackdata,
                        products: products
                    },
                    dataType: 'json',
                    async: true,
                    beforeSend: function() {},
                    success: function(data) {
                        if (data.code == 0) {
                            reloadTableFinish();
                            reloadTableRejectProduct();
                            $('.table-reject').DataTable().ajax.reload(null, false);
                            $('.table-history').DataTable().ajax.reload(null, false);
                            $('.table-not-passed').DataTable().ajax.reload(null, false);
                            $('.table-transfer').DataTable().ajax.reload(null, false);
                            $('.table-not-ultraviolet-complete').DataTable().ajax.reload(null,
                                false);
                            reloadTableFinishUV();
                            reloadCountUltraviolet();
                            reloadSumFinishSortingCutting();
                            reloadSumFinishUltraviolet();
                            reloadSumRejectUltraviolet();
                            reloadSumShrinkUltraviolet();
                            reloadTableNotUV();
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
                            //centeredPopup(url_print_all, 'myWindow', '1024', '600', 'yes');
                            location.href = url_print_all;
                            reloadTableFinish();
                            reloadTableRejectProduct();
                            $('.table-reject').DataTable().ajax.reload(null, false);
                            $('.table-history').DataTable().ajax.reload(null, false);
                            $('.table-not-passed').DataTable().ajax.reload(null, false);
                            $('.table-transfer').DataTable().ajax.reload(null, false);
                            $('.table-not-ultraviolet-complete').DataTable().ajax.reload(null,
                                false);
                            reloadTableFinishUV();
                            reloadCountUltraviolet();
                            reloadSumFinishSortingCutting();
                            reloadSumFinishUltraviolet();
                            reloadSumRejectUltraviolet();
                            reloadSumShrinkUltraviolet();
                            reloadTableNotUV();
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
            $(document).on('click', '.label-all-reject', function(e) {
                e.preventDefault();
                var status = $(this).data('status');
                $('.code-label-z').removeAttr('data-status').attr('data-status', status);
                $('#modal-label-z').removeAttr('data-status').attr('data-status', status);
                var checksackdata = [];
                $('.checker:checked').each(function(e) {
                    checksackdata.push($(this).data('id'));
                });
                var url_print_all =
                    "{{ route('view-label-reject-ultraviolet', ['id' => $dataShareLine->id, 'idp' => $dataUltraviolet->id, 'idl' => $dataUltraviolet->id_label]) }}";
                var url_print_all_without_save =
                    "{{ route('print-label-z') }}?share_line=:share_line&production=:production&label=:label&number=:number&status=:status";
                separator = '-';
                var new_checksackdata = checksackdata.join(separator);
                url_print_all_without_save = url_print_all_without_save.replace(':number',
                    new_checksackdata);
                url_print_all_without_save = url_print_all_without_save.replace(':share_line',
                    '{{ $dataShareLine->id }}');
                url_print_all_without_save = url_print_all_without_save.replace(':production',
                    '{{ $dataUltraviolet->id }}');
                url_print_all_without_save = url_print_all_without_save.replace(':label',
                    '{{ $dataUltraviolet->id_label }}');
                url_print_all_without_save = url_print_all_without_save.replace(':status', status);
                $.ajax({
                    url: url_print_all,
                    type: 'GET',
                    _token: token,
                    enctype: 'multipart/form-data',
                    data: {
                        data_reject: checksackdata
                    },
                    dataType: 'json',
                    async: true,
                    beforeSend: function() {
                        $('.label-reject').addClass('text-center').html(
                            '<div class="text-center"><iframe frameBorder="0" class="img-fluid" src="https://embed.lottiefiles.com/animation/99109"></iframe><br><b class="text-dark text-center font-weight-bold lead">Loading...</b></div>'
                        );
                    },
                    success: function(data) {
                        if (data.code == 0) {
                            $('.label-reject').addClass('text-center').html(
                                '<div class="text-center"><iframe frameBorder="0" class="img-fluid" src="https://embed.lottiefiles.com/animation/5081"></iframe> <br><p class="text-secondary text-center font-weight-bold lead">Belum Ada Data!</p></div>'
                            );
                            reloadTableFinish();
                            reloadTableRejectProduct();
                            $('.table-reject').DataTable().ajax.reload(null, false);
                            $('.table-history').DataTable().ajax.reload(null, false);
                            $('.table-not-passed').DataTable().ajax.reload(null, false);
                            $('.table-transfer').DataTable().ajax.reload(null, false);
                            $('.table-not-ultraviolet-complete').DataTable().ajax.reload(null,
                                false);
                            reloadTableFinishUV();
                            reloadCountUltraviolet();
                            reloadSumFinishSortingCutting();
                            reloadSumFinishUltraviolet();
                            reloadSumRejectUltraviolet();
                            reloadSumShrinkUltraviolet();
                            reloadTableNotUV();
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
                            $('.label-reject').removeClass('text-center').html('');
                            $.each(data.elements, function(index, value) {
                                $('.label-reject').append(value.elements);
                                //$('.sack-select-not-ultraviolet').select2();
                            });
                            reloadTableFinish();
                            reloadTableRejectProduct();
                            $('.table-reject').DataTable().ajax.reload(null, false);
                            $('.table-history').DataTable().ajax.reload(null, false);
                            $('.table-not-passed').DataTable().ajax.reload(null, false);
                            $('.table-transfer').DataTable().ajax.reload(null, false);
                            $('.table-not-ultraviolet-complete').DataTable().ajax.reload(null,
                                false);
                            reloadTableFinishUV();
                            reloadCountUltraviolet();
                            reloadSumFinishSortingCutting();
                            reloadSumFinishUltraviolet();
                            reloadSumRejectUltraviolet();
                            reloadSumShrinkUltraviolet();
                            reloadTableNotUV();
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
                        } else if (data.code == 2) {
                            $('.label-reject').addClass('text-center').html(
                                '<div class="text-center"><iframe frameBorder="0" class="img-fluid" src="https://embed.lottiefiles.com/animation/5081"></iframe> <br><p class="text-secondary text-center font-weight-bold lead">Data Print Sudah Ada! Lihat Jendela Print!</p></div>'
                            );
                            //centeredPopup(url_print_all_without_save, 'myWindow', '1024', '600', 'yes');
                            location.href = url_print_all_without_save;
                            reloadTableFinish();
                            reloadTableRejectProduct();
                            $('.table-reject').DataTable().ajax.reload(null, false);
                            $('.table-history').DataTable().ajax.reload(null, false);
                            $('.table-not-passed').DataTable().ajax.reload(null, false);
                            $('.table-transfer').DataTable().ajax.reload(null, false);
                            $('.table-not-ultraviolet-complete').DataTable().ajax.reload(null,
                                false);
                            reloadTableFinishUV();
                            reloadCountUltraviolet();
                            reloadSumFinishSortingCutting();
                            reloadSumFinishUltraviolet();
                            reloadSumRejectUltraviolet();
                            reloadSumShrinkUltraviolet();
                            reloadTableNotUV();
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
                        $('.label-reject').addClass('text-center').html(
                            '<div class="text-center"><iframe frameBorder="0" class="img-fluid" src="https://embed.lottiefiles.com/animation/5081"></iframe> <br><p class="text-secondary text-center font-weight-bold lead">Belum Ada Data!</p></div>'
                        );
                        errorMessageToast();
                        //error.play();
                        //clearconsole();
                    }
                });
            });
            $(document).on('click', '.code-label-z', function(e) {
                e.preventDefault();
                //var status = $(this).data('status');
                var status = $('#modal-label-z').data('status');
                var sid = [];
                var data_label = [];
                /* var total_weights = [];
                var sack_select = [];
                var total_sack = [];
                var residual_quotient = []; */
                $('.loop-print-reject').each(function() {
                    sid.push($(this).data('id'));
                    data_label.push($(this).data('label'));
                    /* total_weights.push(parseFloat($(this).data('total-weights')) || 0);
                    sack_select.push($(this).data('sack-select'));
                    total_sack.push(parseInt($(this).find('.total-sack-reject').val()));
                    residual_quotient.push(parseFloat($(this).data('residual-quotient')) || 0); */
                });
                var url_update_all =
                    "{{ route('store-label-reject-ultraviolet', ['id' => $dataShareLine->id, 'idp' => $dataUltraviolet->id, 'idl' => $dataUltraviolet->id_label]) }}";
                //var url_print_all = "{{ route('print-finish-ultraviolet', ['id' => $dataShareLine->id, 'idp' => $dataUltraviolet->id, 'idl' => $dataUltraviolet->id_label, ':data']) }}";
                var url_print_all =
                    "{{ route('print-label-z') }}?share_line=:share_line&production=:production&label=:label&number=:number&status=:status";
                separator = '-';
                var new_checksackdata = sid.join(separator);
                url_print_all = url_print_all.replace(':number', new_checksackdata);
                url_print_all = url_print_all.replace(':share_line', '{{ $dataShareLine->id }}');
                url_print_all = url_print_all.replace(':production', '{{ $dataUltraviolet->id }}');
                url_print_all = url_print_all.replace(':label', '{{ $dataUltraviolet->id_label }}');
                url_print_all = url_print_all.replace(':status', status);
                $.ajax({
                    url: url_update_all,
                    type: 'GET',
                    _token: token,
                    enctype: 'multipart/form-data',
                    data: {
                        id: sid,
                        data_label: data_label,
                        /* total_weights: total_weights,
                        sack_select: sack_select,
                        total_sack: total_sack,
                        residual_quotient: residual_quotient */
                    },
                    dataType: 'json',
                    async: true,
                    beforeSend: function() {},
                    success: function(data) {
                        if (data.code == 0) {
                            reloadTableFinish();
                            reloadTableRejectProduct();
                            $('.table-reject').DataTable().ajax.reload(null, false);
                            $('.table-history').DataTable().ajax.reload(null, false);
                            $('.table-not-passed').DataTable().ajax.reload(null, false);
                            $('.table-transfer').DataTable().ajax.reload(null, false);
                            $('.table-not-ultraviolet-complete').DataTable().ajax.reload(null,
                                false);
                            reloadTableFinishUV();
                            reloadCountUltraviolet();
                            reloadSumFinishSortingCutting();
                            reloadSumFinishUltraviolet();
                            reloadSumRejectUltraviolet();
                            reloadSumShrinkUltraviolet();
                            reloadTableNotUV();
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
                            //centeredPopup(url_print_all, 'myWindow', '1024', '600', 'yes');
                            location.href = url_print_all;
                            reloadTableFinish();
                            reloadTableRejectProduct();
                            $('.table-reject').DataTable().ajax.reload(null, false);
                            $('.table-history').DataTable().ajax.reload(null, false);
                            $('.table-not-passed').DataTable().ajax.reload(null, false);
                            $('.table-transfer').DataTable().ajax.reload(null, false);
                            $('.table-not-ultraviolet-complete').DataTable().ajax.reload(null,
                                false);
                            reloadTableFinishUV();
                            reloadCountUltraviolet();
                            reloadSumFinishSortingCutting();
                            reloadSumFinishUltraviolet();
                            reloadSumRejectUltraviolet();
                            reloadSumShrinkUltraviolet();
                            reloadTableNotUV();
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
            $(document).on('click', '.reject-product-printed', function(e) {
                e.preventDefault();
                var sid = [];
                sid.push($(this).data('id'));
                var url_print_all =
                    "{{ route('print-reject-product-ultraviolet', ['id' => $dataShareLine->id, 'idp' => $dataUltraviolet->id, 'idl' => $dataUltraviolet->id_label, 'data' => ':data']) }}";
                separator = '-';
                var new_checksackdata = sid.join(separator);
                url_print_all = url_print_all.replace(':data', new_checksackdata);
                centeredPopup(url_print_all, 'myWindow', '1024', '600', 'yes');
                reloadTableFinish();
                reloadTableRejectProduct();
                $('.table-reject').DataTable().ajax.reload(null, false);
                $('.table-history').DataTable().ajax.reload(null, false);
                $('.table-not-passed').DataTable().ajax.reload(null, false);
                $('.table-transfer').DataTable().ajax.reload(null, false);
                $('.table-not-ultraviolet-complete').DataTable().ajax.reload(null, false);
                reloadTableFinishUV();
                reloadCountUltraviolet();
                reloadSumFinishSortingCutting();
                reloadSumFinishUltraviolet();
                reloadSumRejectUltraviolet();
                reloadTableNotUV();
                reloadSumShrinkUltraviolet();
                reloadDotsNotifications();
                Swal.fire({
                    position: 'top-end',
                    icon: 'success',
                    title: 'Print per Label berhasil, cek Jendela Print',
                    showConfirmButton: false,
                    timer: 3000,
                    toast: true
                });
                //success.play();
                //clearconsole();
            });
            $(document).on('click', '.reject-product-print', function(e) {
                e.preventDefault();
                //var sid = $(this).closest('tr').find('#print-value').data('idx');
                var sorting_status = $(this).closest('tr').find('#print-value').data('status-sorting');
                var status_final = $(this).closest('tr').find('.select-status').val();
                var total_weight = $(this).closest('tr').find('.reject-product-total-weight').html();
                var product_name = $(this).closest('tr').find('.product-name').html();
                var berat_bruto_ultraviolet = $(this).closest('tr').find('.berat-bruto-ultraviolet').val();
                var berat_keranjang_ultraviolet = $(this).closest('tr').find('.berat-keranjang-ultraviolet')
                    .val();
                var berat_netto_ultraviolet = $(this).closest('tr').find('.berat-netto-ultraviolet').val();
                var susut_ultraviolet = $(this).closest('tr').find('.susut-ultraviolet').val();
                var url_save =
                    '{{ route('tambah-reject-product-ultraviolet', ['id' => $dataShareLine->id, 'idp' => $dataUltraviolet->id, 'idl' => $dataUltraviolet->id_label]) }}';
                //url_save = url_save.replace(':sid', sid);
                $.ajax({
                    url: url_save,
                    type: 'GET',
                    _token: token,
                    enctype: 'multipart/form-data',
                    data: {
                        berat_bruto_ultraviolet: berat_bruto_ultraviolet,
                        berat_keranjang_ultraviolet: berat_keranjang_ultraviolet,
                        berat_netto_ultraviolet: berat_netto_ultraviolet,
                        susut_ultraviolet: susut_ultraviolet,
                        produk_bahan_baku: product_name,
                        status_sorting: sorting_status,
                        total_berat: total_weight
                    },
                    dataType: 'json',
                    async: true,
                    beforeSend: function() {},
                    success: function(data) {
                        if (data.code == 0) {
                            reloadTableFinish();
                            reloadTableRejectProduct();
                            $('.table-reject').DataTable().ajax.reload(null, false);
                            $('.table-history').DataTable().ajax.reload(null, false);
                            $('.table-not-passed').DataTable().ajax.reload(null, false);
                            $('.table-transfer').DataTable().ajax.reload(null, false);
                            $('.table-not-ultraviolet-complete').DataTable().ajax.reload(null,
                                false);
                            reloadTableFinishUV();
                            reloadCountUltraviolet();
                            reloadSumFinishSortingCutting();
                            reloadSumFinishUltraviolet();
                            reloadSumRejectUltraviolet();
                            reloadSumShrinkUltraviolet();
                            reloadTableNotUV();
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
                            reloadTableFinish();
                            reloadTableRejectProduct();
                            $('.table-reject').DataTable().ajax.reload(null, false);
                            $('.table-history').DataTable().ajax.reload(null, false);
                            $('.table-not-passed').DataTable().ajax.reload(null, false);
                            $('.table-transfer').DataTable().ajax.reload(null, false);
                            $('.table-not-ultraviolet-complete').DataTable().ajax.reload(null,
                                false);
                            reloadTableFinishUV();
                            reloadCountUltraviolet();
                            reloadSumFinishSortingCutting();
                            reloadSumFinishUltraviolet();
                            reloadSumRejectUltraviolet();
                            reloadSumShrinkUltraviolet();
                            reloadTableNotUV();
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
            });
            $(document).on('click', '.printed-reject', function(e) {
                e.preventDefault();
                //var sid = $(this).closest('tr').find('#print-value').data('idx');
                var actual_ultraviolet = $(this).closest('tr').find('.actual-ultraviolet').val();
                var produk_bahan_baku = $(this).closest('tr').find('.produk-bahan-baku').val();
                var sid = $(this).data('id');
                var url_save =
                    '{{ route('update-reject-ultraviolet', ['id' => $dataShareLine->id, 'idp' => $dataUltraviolet->id, 'idl' => $dataUltraviolet->id_label, ':sid']) }}';
                url_save = url_save.replace(':sid', sid);
                var url_print_all =
                    "{{ route('print-reject-ultraviolet', ['id' => $dataShareLine->id, 'idp' => $dataUltraviolet->id, 'idl' => $dataUltraviolet->id_label, 'data' => ':data']) }}";
                /* separator = '-';
                var new_checksackdata = sid.join(separator); */
                url_print_all = url_print_all.replace(':data', sid);
                $.ajax({
                    url: url_save,
                    type: 'GET',
                    _token: token,
                    enctype: 'multipart/form-data',
                    data: {
                        actual_ultraviolet: actual_ultraviolet,
                        produk_bahan_baku: produk_bahan_baku
                    },
                    dataType: 'json',
                    async: true,
                    beforeSend: function() {},
                    success: function(data) {
                        if (data.code == 0) {
                            reloadTableFinish();
                            reloadTableRejectProduct();
                            $('.table-reject').DataTable().ajax.reload(null, false);
                            $('.table-history').DataTable().ajax.reload(null, false);
                            $('.table-not-passed').DataTable().ajax.reload(null, false);
                            $('.table-transfer').DataTable().ajax.reload(null, false);
                            $('.table-not-ultraviolet-complete').DataTable().ajax.reload(null,
                                false);
                            reloadTableFinishUV();
                            reloadCountUltraviolet();
                            reloadSumFinishSortingCutting();
                            reloadSumFinishUltraviolet();
                            reloadSumRejectUltraviolet();
                            reloadSumShrinkUltraviolet();
                            reloadTableNotUV();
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
                            centeredPopup(url_print_all, 'myWindow', '1024', '600', 'yes');
                            reloadTableFinish();
                            reloadTableRejectProduct();
                            $('.table-reject').DataTable().ajax.reload(null, false);
                            $('.table-history').DataTable().ajax.reload(null, false);
                            $('.table-not-passed').DataTable().ajax.reload(null, false);
                            $('.table-transfer').DataTable().ajax.reload(null, false);
                            $('.table-not-ultraviolet-complete').DataTable().ajax.reload(null,
                                false);
                            reloadTableFinishUV();
                            reloadCountUltraviolet();
                            reloadSumFinishSortingCutting();
                            reloadSumFinishUltraviolet();
                            reloadSumRejectUltraviolet();
                            reloadSumShrinkUltraviolet();
                            reloadTableNotUV();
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
                $(this).closest('.printed-reject').html('<em class="icon ni ni-check"></em>');
            });
            $(document).on('click', '.print-all-not-ultraviolet', function(e) {
                e.preventDefault();
                var checksackdata = [];
                $('.checker:checked').each(function(e) {
                    checksackdata.push($(this).data('id'));
                });
                //separator = '-';
                //var new_checksackdata = checksackdata.join(separator);
                //var url_print_all = "{{ route('print-not-ultraviolet', ['id' => $dataShareLine->id, 'idp' => $dataUltraviolet->id, 'idl' => $dataUltraviolet->id_label, 'data' => ':data']) }}";
                //url_print_all = url_print_all.replace(':data', new_checksackdata);
                var url_print_all =
                    "{{ route('print-label-y-z') }}?share_line=:share_line&production=:production&label=:label&number=:number&status=:status";
                separator = '-';
                var new_checksackdata = checksackdata.join(separator);
                url_print_all = url_print_all.replace(':number', new_checksackdata);
                url_print_all = url_print_all.replace(':share_line', '{{ $dataShareLine->id }}');
                url_print_all = url_print_all.replace(':production', '{{ $dataUltraviolet->id }}');
                url_print_all = url_print_all.replace(':label', '{{ $dataUltraviolet->id_label }}');
                url_print_all = url_print_all.replace(':status', 'ultraviolet');
                //centeredPopup(url_print_all, 'myWindow', '1024', '600', 'yes');
                location.href = url_print_all;
                reloadTableFinish();
                reloadTableRejectProduct();
                $('.table-reject').DataTable().ajax.reload(null, false);
                $('.table-history').DataTable().ajax.reload(null, false);
                $('.table-not-passed').DataTable().ajax.reload(null, false);
                $('.table-transfer').DataTable().ajax.reload(null, false);
                $('.table-not-ultraviolet-complete').DataTable().ajax.reload(null, false);
                reloadTableFinishUV();
                reloadCountUltraviolet();
                reloadSumFinishSortingCutting();
                reloadSumFinishUltraviolet();
                reloadSumRejectUltraviolet();
                reloadSumShrinkUltraviolet();
                reloadTableNotUV();
                reloadDotsNotifications();
                Swal.fire({
                    position: 'top-end',
                    icon: 'success',
                    title: 'Print Label Tidak di UV berhasil, cek Jendela Print',
                    showConfirmButton: false,
                    timer: 3000,
                    toast: true
                });
            });
            $(document).on('click', '.not-ultraviolet-print', function(e) {
                e.preventDefault();
                //var sid = $(this).closest('tr').find('#print-value').data('idx');
                var sorting_status = $(this).closest('tr').find('#print-value').data('status-sorting');
                var total_weight = $(this).closest('tr').find('.total-weight').html();
                var product_name = $(this).closest('tr').find('.product-name').html();
                var sid = $(this).data('id');
                var url_save =
                    '{{ route('add-not-ultraviolet', ['id' => $dataShareLine->id, 'idp' => $dataUltraviolet->id, 'idl' => $dataUltraviolet->id_label, ':sid']) }}';
                url_save = url_save.replace(':sid', sid);
                var url_print_all =
                    "{{ route('print-not-ultraviolet', ['id' => $dataShareLine->id, 'idp' => $dataUltraviolet->id, 'idl' => $dataUltraviolet->id_label, 'data' => ':data']) }}";
                /* separator = '-';
                var new_checksackdata = sid.join(separator); */
                url_print_all = url_print_all.replace(':data', sid);
                $.ajax({
                    url: url_save,
                    type: 'GET',
                    _token: token,
                    enctype: 'multipart/form-data',
                    data: {
                        produk_bahan_baku: product_name,
                        status_sorting: sorting_status,
                        total_berat: total_weight
                    },
                    dataType: 'json',
                    async: true,
                    beforeSend: function() {},
                    success: function(data) {
                        if (data.code == 0) {
                            reloadTableFinish();
                            reloadTableRejectProduct();
                            $('.table-reject').DataTable().ajax.reload(null, false);
                            $('.table-history').DataTable().ajax.reload(null, false);
                            $('.table-not-passed').DataTable().ajax.reload(null, false);
                            $('.table-transfer').DataTable().ajax.reload(null, false);
                            $('.table-not-ultraviolet-complete').DataTable().ajax.reload(null,
                                false);
                            reloadTableFinishUV();
                            reloadCountUltraviolet();
                            reloadSumFinishSortingCutting();
                            reloadSumFinishUltraviolet();
                            reloadSumRejectUltraviolet();
                            reloadSumShrinkUltraviolet();
                            reloadTableNotUV();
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
                            //centeredPopup(url_print_all, 'myWindow', '1024', '600', 'yes');
                            reloadTableFinish();
                            reloadTableRejectProduct();
                            $('.table-reject').DataTable().ajax.reload(null, false);
                            $('.table-history').DataTable().ajax.reload(null, false);
                            $('.table-not-passed').DataTable().ajax.reload(null, false);
                            $('.table-transfer').DataTable().ajax.reload(null, false);
                            $('.table-not-ultraviolet-complete').DataTable().ajax.reload(null,
                                false);
                            reloadTableFinishUV();
                            reloadCountUltraviolet();
                            reloadSumFinishSortingCutting();
                            reloadSumFinishUltraviolet();
                            reloadSumRejectUltraviolet();
                            reloadSumShrinkUltraviolet();
                            reloadTableNotUV();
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
                $(this).closest('.printed-not-ultraviolet').html('<em class="icon ni ni-check"></em>');
            });
            $(document).on('click', '.not-ultraviolet-printed', function(e) {
                e.preventDefault();
                var sid = [];
                sid.push($(this).data('id'));
                var url_print_all =
                    "{{ route('print-not-ultraviolet', ['id' => $dataShareLine->id, 'idp' => $dataUltraviolet->id, 'idl' => $dataUltraviolet->id_label, 'data' => ':data']) }}";
                separator = '-';
                var new_checksackdata = sid.join(separator);
                url_print_all = url_print_all.replace(':data', new_checksackdata);
                centeredPopup(url_print_all, 'myWindow', '1024', '600', 'yes');
                reloadTableFinish();
                reloadTableRejectProduct();
                $('.table-reject').DataTable().ajax.reload(null, false);
                $('.table-history').DataTable().ajax.reload(null, false);
                $('.table-not-passed').DataTable().ajax.reload(null, false);
                $('.table-transfer').DataTable().ajax.reload(null, false);
                $('.table-not-ultraviolet-complete').DataTable().ajax.reload(null, false);
                reloadTableFinishUV();
                reloadCountUltraviolet();
                reloadSumFinishSortingCutting();
                reloadSumFinishUltraviolet();
                reloadSumRejectUltraviolet();
                reloadTableNotUV();
                reloadSumShrinkUltraviolet();
                reloadDotsNotifications();
                Swal.fire({
                    position: 'top-end',
                    icon: 'success',
                    title: 'Print per Label berhasil, cek Jendela Print',
                    showConfirmButton: false,
                    timer: 3000,
                    toast: true
                });
                //success.play();
                //clearconsole();
            });
            $(document).on('click', '.reset-selected-row', function(e) {
                e.preventDefault();
                var sid = $(this).closest('tr').find('#loop-delete').data('product');
                var zid = $(this).closest('tr').find('#loop-delete').data('id');
                var url_delete =
                    '{{ route('hapus-ultraviolet', ['id' => $dataShareLine->id, 'idp' => $dataUltraviolet->id, 'idl' => $dataUltraviolet->id_label, ':sid', ':zid']) }}';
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
                                product: sid,
                                id: zid
                            },
                            dataType: 'json',
                            async: true,
                            beforeSend: function() {},
                            success: function(data) {
                                if (data.code == 0) {
                                    reloadTableFinish();
                                    reloadTableRejectProduct();
                                    $('.table-reject').DataTable().ajax.reload(null,
                                        false);
                                    $('.table-history').DataTable().ajax.reload(null,
                                        false);
                                    $('.table-not-passed').DataTable().ajax.reload(null,
                                        false);
                                    $('.table-transfer').DataTable().ajax.reload(null,
                                        false);
                                    $('.table-not-ultraviolet-complete').DataTable()
                                        .ajax.reload(null,
                                            false);
                                    reloadTableFinishUV();
                                    reloadCountUltraviolet();
                                    reloadSumFinishSortingCutting();
                                    reloadSumFinishUltraviolet();
                                    reloadSumRejectUltraviolet();
                                    reloadSumShrinkUltraviolet();
                                    reloadTableNotUV();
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
                                    reloadTableFinish();
                                    reloadTableRejectProduct();
                                    $('.table-reject').DataTable().ajax.reload(null,
                                        false);
                                    $('.table-history').DataTable().ajax.reload(null,
                                        false);
                                    $('.table-not-passed').DataTable().ajax.reload(null,
                                        false);
                                    $('.table-transfer').DataTable().ajax.reload(null,
                                        false);
                                    $('.table-not-ultraviolet-complete').DataTable()
                                        .ajax.reload(null,
                                            false);
                                    reloadTableFinishUV();
                                    reloadCountUltraviolet();
                                    reloadSumFinishSortingCutting();
                                    reloadSumFinishUltraviolet();
                                    reloadSumRejectUltraviolet();
                                    reloadSumShrinkUltraviolet();
                                    reloadTableNotUV();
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
                var id_share_line = '{{ $dataForPrintUltraviolet->id }}';
                var id_production = '{{ $dataForPrintUltraviolet->id_production }}';
                var id_label = '{{ $dataForPrintUltraviolet->id_label }}';
                var url =
                    '{{ route('ultraviolet-day') }}?share_line=:share_line&production=:production&label=:label';
                url = url.replace(':share_line', id_share_line);
                url = url.replace(':production', id_production);
                url = url.replace(':label', id_label);
                location.href = url;
                $('.button-close-modal').trigger('click');
                reloadTableFinish();
                reloadTableRejectProduct();
                $('.table-reject').DataTable().ajax.reload(null, false);
                $('.table-history').DataTable().ajax.reload(null, false);
                $('.table-not-passed').DataTable().ajax.reload(null, false);
                $('.table-transfer').DataTable().ajax.reload(null, false);
                $('.table-not-ultraviolet-complete').DataTable().ajax.reload(null, false);
                reloadTableFinishUV();
                reloadCountUltraviolet();
                reloadSumFinishSortingCutting();
                reloadSumFinishUltraviolet();
                reloadSumRejectUltraviolet();
                reloadTableNotUV();
                reloadSumShrinkUltraviolet();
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
                var url_save_all = '{{ route('wip-produksi') }}';
                window.location.href = url_save_all;
            });
        });
    </script>
@endsection
