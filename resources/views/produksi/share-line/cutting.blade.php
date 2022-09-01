@extends('layouts.app')

@section('title-page')
    Cutting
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
                                            <a onclick="history.back()">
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
                                                        <em class="icon ni ni-scan mr-2"></em>X.CL.KDK.001
                                                    </div>
                                                    <div class="card-body">
                                                        <div class="row">
                                                            <div class="col-xl-6">
                                                                <h5 class="card-title">CL - CLOVES
                                                                </h5>
                                                                <p class="card-text"><em
                                                                        class="icon ni ni-user-alt mr-2"></em>KDK -
                                                                    Kadek
                                                                </p>
                                                            </div>
                                                            <div class="col-xl-6 text-right">
                                                                <h5 class="card-title">Total Karung :
                                                                    <b class="total-sack"> 10
                                                                    </b>
                                                                    Bag
                                                                </h5>
                                                            </div>
                                                        </div>
                                                        <div class=" my-3">
                                                            <div class="row g-4">
                                                                <div class="col-xl-4">
                                                                    <div
                                                                        class="nk-order-ovwg-data border-lighter rounded-lg">
                                                                        <div class="amount text-dark">
                                                                            <b class="total-bersih">
                                                                                10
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
                                                                <div class="col-xl-4">
                                                                    <div
                                                                        class="nk-order-ovwg-data  border-lighter rounded-lg">
                                                                        <div class="amount text-dark">
                                                                            <b class="total-kusam">
                                                                                10
                                                                            </b>
                                                                            <small class="currenct currency-usd">Kg</small>
                                                                        </div>
                                                                        <div class="title"><em
                                                                                class="icon ni ni-unarchive text-danger"></em>Total
                                                                            Berat Reject</div>
                                                                    </div>
                                                                </div>
                                                                <div class="col-xl-4">
                                                                    <div
                                                                        class="nk-order-ovwg-data  border-lighter rounded-lg">
                                                                        <div class="amount text-dark">
                                                                            <b class="total-kusam">
                                                                                10
                                                                            </b>
                                                                            <small class="currenct currency-usd">Kg</small>
                                                                        </div>
                                                                        <div class="title"><em
                                                                                class="icon ni ni-archived  text-primary"></em>Total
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
                                                                        class="icon ni ni-user-alt mr-2"></em>Administrator<br><em
                                                                        class="icon ni ni-calendar mr-2"></em>{{ date('l, d F Y H:i:s') }}
                                                                </p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-xxl-12">
                                        {{-- <div class="nk-block nk-block-lg"> --}}
                                        <div class="card card-preview">
                                            <div class="card-inner">
                                                <div class="row">
                                                    <div class="col-lg-6 text-left">
                                                        <ul class="nav nav-tabs">
                                                            <li class="nav-item">
                                                                <a class="nav-link active tab-net-toggler"
                                                                    data-toggle="tab" href="#tab-finish">Finish Goods</a>
                                                            </li>
                                                            <li class="nav-item">
                                                                <a class="nav-link tab-gross-toggler" data-toggle="tab"
                                                                    href="#tab-reject">Reject</a>
                                                            </li>
                                                            <li class="nav-item">
                                                                <a class="nav-link tab-gross-toggler" data-toggle="tab"
                                                                    href="#tab-susut">Susut</a>
                                                            </li>
                                                        </ul>
                                                    </div>
                                                    <div class="col-lg-6 text-right">
                                                        <div class="row">
                                                            <div class="col-6">
                                                                <button type="button" data-target="#modal-add-karung"
                                                                    data-toggle="modal"
                                                                    class="add-sack mt-3 btn btn-primary btn-block">
                                                                    <em class="icon ni ni-plus"></em>
                                                                    <span>Tambah Karung</span>
                                                                </button>
                                                            </div>
                                                            <div class="col-3">
                                                                <button type="button"
                                                                    class="reprocess-all-row mt-3 btn btn-outline-secondary btn-block">
                                                                    <em class="icon ni ni-reload-alt"></em>
                                                                    <span>Re-Proses</span>
                                                                </button>
                                                            </div>
                                                            <div class="col-3">
                                                                <button type="button"
                                                                    class="save-all-row mt-3 btn btn-secondary btn-block">
                                                                    <em class="icon ni ni-light-fill"></em>
                                                                    <span>Next UV</span>
                                                                </button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="tab-content mt-2 ">
                                                    <div class="tab-pane active" id="tab-finish">
                                                        <p class="form-label text-danger blink">
                                                            <span class="iconify mr-1"
                                                                data-icon="clarity:warning-standard-solid"
                                                                data-width="20"></span>
                                                            Gunakan dropdown untuk mencari by product
                                                        </p>
                                                        <div class="row mb-2 mt-2">
                                                            <div class="col-6">
                                                                <select class="form-select form-control form-control-xl"
                                                                    data-size="5" data-style="btn-outline-warning"
                                                                    multiple data-actions-box="true"
                                                                    data-selected-text-format="count">
                                                                    <optgroup label="Condiments">
                                                                        <option>Mustard</option>
                                                                        <option>Ketchup</option>
                                                                        <option>Relish</option>
                                                                    </optgroup>
                                                                    <optgroup label="Breads">
                                                                        <option>Plain</option>
                                                                        <option>Steamed</option>
                                                                        <option>Toasted</option>
                                                                    </optgroup>
                                                                </select>
                                                            </div>
                                                            <div class="col-6">
                                                                <div class=" form-control-wrap">
                                                                    <div class="input-group">
                                                                        <input type="text" name="searchbarcode"
                                                                            id="searchbarcode"
                                                                            class="searchbarcode form-control form-control-outlined outlined"
                                                                            placeholder="Klik disini, untuk melakukan scan label"
                                                                            disabled="disabled">
                                                                        <div class="input-group-append">
                                                                            <button
                                                                                class="button-searchbarcode btn btn-outline-secondary dropdown-toggle px-4"
                                                                                type="button" aria-haspopup="true"
                                                                                aria-expanded="false">Cari</button>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="table-responsive-xl">
                                                            <table class="display table w-100 table-finish">
                                                                <thead>
                                                                    <tr>
                                                                        <th>No. Sak</th>
                                                                        <th>Barcode</th>
                                                                        <th>By Product</th>
                                                                        <th>Berat Bruto</th>
                                                                        <th>Berat Keranjang (Kg)</th>
                                                                        <th>Berat Netto</th>
                                                                        <th>Status</th>
                                                                        <th>Simpan</th>
                                                                        <th>Aksi</th>
                                                                    </tr>
                                                                </thead>
                                                                <tbody class="table-body">
                                                                    <tr>
                                                                        <td rowspan="3">1</td>
                                                                        <td rowspan="3">X.CL.KDK.1/1</td>
                                                                        <td>Pala Utuh</td>
                                                                        <td><input type="number" class="form-control">
                                                                        </td>
                                                                        <td><input type="number" class="form-control">
                                                                        </td>
                                                                        <td><input type="number" class="form-control"
                                                                                disabled></td>
                                                                        <td><span class="badge badge-primary">UV</span>
                                                                        </td>
                                                                        <td><button class="btn btn-primary btn-md"><em
                                                                                    class="icon ni ni-check"></em></button>
                                                                        </td>
                                                                        <td><button class="btn btn-danger btn-md"><em
                                                                                    class="icon ni ni-delete"></em></button>
                                                                        </td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td>Pala Utuh</td>
                                                                        <td><input type="number" class="form-control">
                                                                        </td>
                                                                        <td><input type="number" class="form-control">
                                                                        </td>
                                                                        <td><input type="number" class="form-control"
                                                                                disabled></td>
                                                                        <td><span class="badge badge-primary">UV</span>
                                                                        </td>
                                                                        <td><button class="btn btn-primary btn-md"><em
                                                                                    class="icon ni ni-check"></em></button>
                                                                        </td>
                                                                        <td><button class="btn btn-danger btn-md"><em
                                                                                    class="icon ni ni-delete"></em></button>
                                                                        </td>

                                                                    </tr>
                                                                    <tr>
                                                                        <td>Pala Utuh</td>
                                                                        <td><input type="number" class="form-control">
                                                                        </td>
                                                                        <td><input type="number" class="form-control">
                                                                        </td>
                                                                        <td><input type="number" class="form-control"
                                                                                disabled></td>
                                                                        <td><span class="badge badge-primary">UV</span>
                                                                        </td>
                                                                        <td><button class="btn btn-primary btn-md"><em
                                                                                    class="icon ni ni-check"></em></button>
                                                                        </td>
                                                                        <td><button class="btn btn-danger btn-md"><em
                                                                                    class="icon ni ni-delete"></em></button>
                                                                        </td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td rowspan="3">2</td>
                                                                        <td rowspan="3">X.CL.KDK.1/2</td>
                                                                        <td>Cloves Stemps</td>
                                                                        <td><input type="number" class="form-control">
                                                                        </td>
                                                                        <td><input type="number" class="form-control">
                                                                        </td>
                                                                        <td><input type="number" class="form-control"
                                                                                disabled></td>
                                                                        <td><span class="badge badge-primary">UV</span>
                                                                        </td>
                                                                        <td><button class="btn btn-primary btn-md"><em
                                                                                    class="icon ni ni-check"></em></button>
                                                                        </td>
                                                                        <td><button class="btn btn-danger btn-md"><em
                                                                                    class="icon ni ni-delete"></em></button>
                                                                        </td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td>Cloves B</td>
                                                                        <td><input type="number" class="form-control">
                                                                        </td>
                                                                        <td><input type="number" class="form-control">
                                                                        </td>
                                                                        <td><input type="number" class="form-control"
                                                                                disabled></td>
                                                                        <td><span class="badge badge-primary">UV</span>
                                                                        </td>
                                                                        <td><button class="btn btn-primary btn-md"><em
                                                                                    class="icon ni ni-check"></em></button>
                                                                        </td>
                                                                        <td><button class="btn btn-danger btn-md"><em
                                                                                    class="icon ni ni-delete"></em></button>
                                                                        </td>

                                                                    </tr>
                                                                    <tr>
                                                                        <td>Cloves C</td>
                                                                        <td><input type="number" class="form-control">
                                                                        </td>
                                                                        <td><input type="number" class="form-control">
                                                                        </td>
                                                                        <td><input type="number" class="form-control"
                                                                                disabled></td>
                                                                        <td><span class="badge badge-primary">UV</span>
                                                                        </td>
                                                                        <td><button class="btn btn-primary btn-md"><em
                                                                                    class="icon ni ni-check"></em></button>
                                                                        </td>
                                                                        <td><button class="btn btn-danger btn-md"><em
                                                                                    class="icon ni ni-delete"></em></button>
                                                                        </td>
                                                                    </tr>
                                                                </tbody>
                                                            </table>
                                                        </div>
                                                    </div>
                                                    <div class="tab-pane" id="tab-reject">
                                                        <p class="form-label text-danger blink">
                                                            <span class="iconify mr-1"
                                                                data-icon="clarity:warning-standard-solid"
                                                                data-width="20"></span>
                                                            Gunakan dropdown untuk mencari by product
                                                        </p>
                                                        <div class="row mb-2 mt-2">
                                                            <div class="col-6">
                                                                <select class="form-select form-control form-control-xl"
                                                                    data-size="5" data-style="btn-outline-warning"
                                                                    multiple data-actions-box="true"
                                                                    data-selected-text-format="count">
                                                                    <optgroup label="Condiments">
                                                                        <option>Mustard</option>
                                                                        <option>Ketchup</option>
                                                                        <option>Relish</option>
                                                                    </optgroup>
                                                                    <optgroup label="Breads">
                                                                        <option>Plain</option>
                                                                        <option>Steamed</option>
                                                                        <option>Toasted</option>
                                                                    </optgroup>
                                                                </select>
                                                            </div>
                                                            <div class="col-6">
                                                                <div class=" form-control-wrap">
                                                                    <div class="input-group">
                                                                        <input type="text" name="searchbarcode"
                                                                            id="searchbarcode"
                                                                            class="searchbarcode form-control  form-control-outlined outlined"
                                                                            placeholder="Klik disini, untuk melakukan scan label"
                                                                            disabled="disabled">
                                                                        <div class="input-group-append">
                                                                            <button
                                                                                class="button-searchbarcode btn btn-outline-secondary dropdown-toggle px-4"
                                                                                type="button" aria-haspopup="true"
                                                                                aria-expanded="false">Cari</button>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>

                                                        </div>
                                                        <div class="table-responsive-xl">
                                                            <table class="display table w-100 table-finish">
                                                                <thead>
                                                                    <tr>
                                                                        <th>No. Sak</th>
                                                                        <th>Barcode</th>
                                                                        <th>By Product</th>
                                                                        <th>Berat Bruto</th>
                                                                        <th>Berat Keranjang (Kg)</th>
                                                                        <th>Berat Netto</th>
                                                                        <th>Status</th>
                                                                        <th>Simpan</th>
                                                                        <th>Aksi</th>
                                                                    </tr>
                                                                </thead>
                                                                <tbody class="table-body">
                                                                    <tr>
                                                                        <td rowspan="3">1</td>
                                                                        <td rowspan="3">X.CL.KDK.1/1</td>
                                                                        <td>Pala Utuh</td>
                                                                        <td><input type="number" class="form-control">
                                                                        </td>
                                                                        <td><input type="number" class="form-control">
                                                                        </td>
                                                                        <td><input type="number" class="form-control"
                                                                                disabled></td>
                                                                        <td><span class="badge badge-primary">UV</span>
                                                                        </td>
                                                                        <td><button class="btn btn-primary btn-md"><em
                                                                                    class="icon ni ni-check"></em></button>
                                                                        </td>
                                                                        <td><button class="btn btn-danger btn-md"><em
                                                                                    class="icon ni ni-delete"></em></button>
                                                                        </td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td>Pala Utuh</td>
                                                                        <td><input type="number" class="form-control">
                                                                        </td>
                                                                        <td><input type="number" class="form-control">
                                                                        </td>
                                                                        <td><input type="number" class="form-control"
                                                                                disabled></td>
                                                                        <td><span class="badge badge-primary">UV</span>
                                                                        </td>
                                                                        <td><button class="btn btn-primary btn-md"><em
                                                                                    class="icon ni ni-check"></em></button>
                                                                        </td>
                                                                        <td><button class="btn btn-danger btn-md"><em
                                                                                    class="icon ni ni-delete"></em></button>
                                                                        </td>

                                                                    </tr>
                                                                    <tr>
                                                                        <td>Pala Utuh</td>
                                                                        <td><input type="number" class="form-control">
                                                                        </td>
                                                                        <td><input type="number" class="form-control">
                                                                        </td>
                                                                        <td><input type="number" class="form-control"
                                                                                disabled></td>
                                                                        <td><span class="badge badge-primary">UV</span>
                                                                        </td>
                                                                        <td><button class="btn btn-primary btn-md"><em
                                                                                    class="icon ni ni-check"></em></button>
                                                                        </td>
                                                                        <td><button class="btn btn-danger btn-md"><em
                                                                                    class="icon ni ni-delete"></em></button>
                                                                        </td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td rowspan="3">2</td>
                                                                        <td rowspan="3">X.CL.KDK.1/2</td>
                                                                        <td>Cloves Stemps</td>
                                                                        <td><input type="number" class="form-control">
                                                                        </td>
                                                                        <td><input type="number" class="form-control">
                                                                        </td>
                                                                        <td><input type="number" class="form-control"
                                                                                disabled></td>
                                                                        <td><span class="badge badge-primary">UV</span>
                                                                        </td>
                                                                        <td><button class="btn btn-primary btn-md"><em
                                                                                    class="icon ni ni-check"></em></button>
                                                                        </td>
                                                                        <td><button class="btn btn-danger btn-md"><em
                                                                                    class="icon ni ni-delete"></em></button>
                                                                        </td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td>Cloves B</td>
                                                                        <td><input type="number" class="form-control">
                                                                        </td>
                                                                        <td><input type="number" class="form-control">
                                                                        </td>
                                                                        <td><input type="number" class="form-control"
                                                                                disabled></td>
                                                                        <td><span class="badge badge-primary">UV</span>
                                                                        </td>
                                                                        <td><button class="btn btn-primary btn-md"><em
                                                                                    class="icon ni ni-check"></em></button>
                                                                        </td>
                                                                        <td><button class="btn btn-danger btn-md"><em
                                                                                    class="icon ni ni-delete"></em></button>
                                                                        </td>

                                                                    </tr>
                                                                    <tr>
                                                                        <td>Cloves C</td>
                                                                        <td><input type="number" class="form-control">
                                                                        </td>
                                                                        <td><input type="number" class="form-control">
                                                                        </td>
                                                                        <td><input type="number" class="form-control"
                                                                                disabled></td>
                                                                        <td><span class="badge badge-primary">UV</span>
                                                                        </td>
                                                                        <td><button class="btn btn-primary btn-md"><em
                                                                                    class="icon ni ni-check"></em></button>
                                                                        </td>
                                                                        <td><button class="btn btn-danger btn-md"><em
                                                                                    class="icon ni ni-delete"></em></button>
                                                                        </td>
                                                                    </tr>
                                                                </tbody>
                                                            </table>
                                                        </div>
                                                    </div>
                                                    <div class="tab-pane" id="tab-susut">

                                                        <div class="table-responsive-xl">
                                                            <table class="display table w-100 table-susut">
                                                                <thead>
                                                                    <tr>
                                                                        {{-- <th>
                                                                            <div class="custom-control custom-control-sm custom-checkbox">
                                                                                <input type="checkbox" class="custom-control-input check-all form-control" id="check-all">
                                                                                <label class="custom-control-label" for="check-all"></label>
                                                                            </div>
                                                                        </th> --}}
                                                                        <th>No. Sak</th>
                                                                        <th>Barcode</th>
                                                                        <th>By Product</th>
                                                                        <th>Berat Netto (Finish Goods)</th>
                                                                        <th>Berat Netto (Reject)</th>
                                                                        <th>Berat Netto (Cracking)</th>
                                                                        <th>Susut</th>
                                                                    </tr>
                                                                </thead>
                                                                <tbody class="table-body">
                                                                    <tr>
                                                                        <td rowspan="3">1</td>
                                                                        <td rowspan="3">X.CL.KDK.1/1</td>
                                                                        <td>Pala Utuh</td>
                                                                        <td><input type="number" class="form-control"
                                                                                disabled></td>
                                                                        <td><input type="number" class="form-control"
                                                                                disabled></td>
                                                                        <td><input type="number" class="form-control"
                                                                                disabled></td>
                                                                        <td><input type="number" class="form-control"
                                                                                disabled></td>

                                                                    </tr>
                                                                    <tr>
                                                                        <td>Pala Utuh</td>
                                                                        <td><input type="number" class="form-control"
                                                                                disabled></td>
                                                                        <td><input type="number" class="form-control"
                                                                                disabled></td>
                                                                        <td><input type="number" class="form-control"
                                                                                disabled></td>
                                                                        <td><input type="number" class="form-control"
                                                                                disabled></td>


                                                                    </tr>
                                                                    <tr>
                                                                        <td>Pala Utuh</td>
                                                                        <td><input type="number" class="form-control"
                                                                                disabled></td>
                                                                        <td><input type="number" class="form-control"
                                                                                disabled></td>
                                                                        <td><input type="number" class="form-control"
                                                                                disabled></td>
                                                                        <td><input type="number" class="form-control"
                                                                                disabled></td>

                                                                    </tr>
                                                                    <tr>
                                                                        <td rowspan="3">2</td>
                                                                        <td rowspan="3">X.CL.KDK.1/2</td>
                                                                        <td>Cloves Stemps</td>
                                                                        <td><input type="number" class="form-control"
                                                                                disabled></td>
                                                                        <td><input type="number" class="form-control"
                                                                                disabled></td>
                                                                        <td><input type="number" class="form-control"
                                                                                disabled></td>
                                                                        <td><input type="number" class="form-control"
                                                                                disabled></td>

                                                                    </tr>
                                                                    <tr>
                                                                        <td>Cloves B</td>
                                                                        <td><input type="number" class="form-control"
                                                                                disabled></td>
                                                                        <td><input type="number" class="form-control"
                                                                                disabled></td>
                                                                        <td><input type="number" class="form-control"
                                                                                disabled></td>
                                                                        <td><input type="number" class="form-control"
                                                                                disabled></td>


                                                                    </tr>
                                                                    <tr>
                                                                        <td>Cloves C</td>
                                                                        <td><input type="number" class="form-control"
                                                                                disabled></td>
                                                                        <td><input type="number" class="form-control"
                                                                                disabled></td>
                                                                        <td><input type="number" class="form-control"
                                                                                disabled></td>
                                                                        <td><input type="number" class="form-control"
                                                                                disabled></td>

                                                                    </tr>
                                                                </tbody>
                                                            </table>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        {{-- </div> --}}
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
                            <div class="row">
                                <div class="col-lg">
                                    <ul class="nav nav-tabs">
                                        <li class="nav-item">
                                            <a class="nav-link active tab-net-toggler" data-toggle="tab"
                                                href="#tab-finish-sorting">Finish Goods</a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link tab-gross-toggler" data-toggle="tab"
                                                href="#tab-reject-sorting">Reject</a>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                            <div class="tab-content">
                                <div class="tab-pane active" id="tab-finish-sorting">
                                    <div class="row mt-2 mb-2">
                                        <div class="col-lg text-left">
                                            <select class="label-finish-select form-control" disabled="disabled"
                                                style="cursor: pointer;">
                                                <option value="default_option" disabled selected>
                                                    {{ $dataRawMaterial->kode_bahan_baku }} -
                                                    {{ $dataRawMaterial->nama_bahan_baku }}</option>
                                            </select>
                                        </div>
                                        <div class="col-lg text-left">
                                            <select class="product-finish-select product-select form-control"
                                                style="cursor: pointer;">
                                                <option value="default_option" disabled selected>- Pilih Produk Bahan Baku
                                                    -</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="table-responsive-xl">
                                        <table class="display table w-100 table-finish-sorting">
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
                                                    <th>Berat Bruto (Setelah Cracking = Kg)</th>
                                                    <th>Berat Keranjang (Kg)</th>
                                                    <th>Berat Netto (Setelah Cracking = Kg)</th>
                                                    <th>Status</th>
                                                </tr>
                                            </thead>
                                            <tbody class="table-body"></tbody>
                                        </table>
                                    </div>
                                </div>
                                <div class="tab-pane" id="tab-reject-sorting">
                                    <div class="row mt-2 mb-2">
                                        <div class="col-lg text-left">
                                            <select class="label-reject-select form-control" disabled="disabled"
                                                style="cursor: pointer;">
                                                <option value="default_option" disabled selected>
                                                    {{ $dataRawMaterial->kode_bahan_baku }} -
                                                    {{ $dataRawMaterial->nama_bahan_baku }}</option>
                                            </select>
                                        </div>
                                        <div class="col-lg text-left">
                                            <select class="product-reject-select product-select form-control"
                                                style="cursor: pointer;">
                                                <option value="default_option" disabled selected>- Pilih Produk Bahan Baku
                                                    -</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="table-responsive-xl">
                                        <table class="display table w-100 table-reject-sorting">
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
                                                    <th>Berat Bruto (Setelah Cracking = Kg)</th>
                                                    <th>Berat Keranjang (Kg)</th>
                                                    <th>Berat Netto (Setelah Cracking = Kg)</th>
                                                    <th>Status</th>
                                                </tr>
                                            </thead>
                                            <tbody class="table-body"></tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>=
                    <div class="form-group text-right mt-3">
                        <button type="button" data-dismiss="modal" data-toggle="modal"
                            class="btn btn-lg btn-outline-light">Batal</button>
                        <button type="submit" class="button-save btn btn-lg btn-primary">Simpan</button>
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
        $(document).ready(function() {
            $.ajaxSetup({
                headers: {
                    'csrftoken': '{{ csrf_token() }}'
                }
            });
            var token = '{{ Session::token() }}';
            $('.product-select').select2({
                placeholder: 'Pilih Produk Label',
                ajax: {
                    url: '{{ route('produk-cutting', ['id' => $dataShareLine->id, 'idp' => $dataCutting->id, 'idl' => $dataCutting->id_label]) }}',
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
        });
    </script>
@endsection
