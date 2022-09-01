@extends('layouts.app')

@section('title-page')
    Sortir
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
    active current-page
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
                                        <h3 class="nk-block-title page-title">
                                            <a href="{{ route('share-line') }}" style="cursor: pointer;">
                                                <em class="icon ni ni-chevron-left-c mr-3"></em>
                                            </a>
                                            Sortir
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
                                                        <em class="icon ni ni-scan mr-2"></em>{{ $dataSorting->label }}
                                                    </div>
                                                    <div class="card-body">
                                                        <div class="row">
                                                            <div class="col-xl-6">
                                                                <h5 class="card-title">{{ $dataSorting->kode_bahan_baku }} -
                                                                    {{ $dataSorting->nama_bahan_baku }}</h5>
                                                                <p class="card-text"><em
                                                                        class="icon ni ni-user-alt mr-2"></em>{{ $dataSorting->kode_supplier }}
                                                                    - {{ $dataSorting->nama_supplier }}
                                                                </p>
                                                            </div>
                                                            <div class="col-xl-6 text-right">
                                                                <h5 class="card-title">Total Karung :
                                                                    <b class="total-sack">
                                                                        @if (empty($countTotalSorting))
                                                                            0
                                                                        @else
                                                                            {{ $countTotalSorting }}
                                                                        @endif
                                                                    </b>
                                                                    Bag
                                                                </h5>
                                                            </div>
                                                        </div>
                                                        <div class=" my-3">
                                                            <div class="row g-4">
                                                                <div class="col-sm-4">
                                                                    <div
                                                                        class="nk-order-ovwg-data border-lighter rounded-lg">
                                                                        <div class="amount text-dark">
                                                                            <b class="total-finish">
                                                                                @if (empty($sumTotalFinishSorting))
                                                                                    0
                                                                                @else
                                                                                    {{ $sumTotalFinishSorting }}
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
                                                                <div class="col-sm-4">
                                                                    <div
                                                                        class="nk-order-ovwg-data  border-lighter rounded-lg">
                                                                        <div class="amount text-dark">
                                                                            <b class="total-reject">
                                                                                @if (empty($sumTotalRejectSorting))
                                                                                    0
                                                                                @else
                                                                                    {{ $sumTotalRejectSorting }}
                                                                                @endif
                                                                            </b>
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
                                                                            <b class="total-shrink">
                                                                                @if (empty($sumTotalShrinkSorting))
                                                                                    0
                                                                                @else
                                                                                    {{ $sumTotalShrinkSorting }}
                                                                                @endif
                                                                            </b>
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
                                                                        class="icon ni ni-user-alt mr-2"></em>{{ $dataSorting->created_by }}<br><em
                                                                        class="icon ni ni-calendar mr-2"></em>{{ date('l, d F Y H:i:s', strtotime($dataSorting->created_at)) }}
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
                                                <div class="row col-md-12 float-right w-25">
                                                    <div class="col-10">
                                                        <button type="button"
                                                            class="save-all-row btn btn-secondary btn-block">
                                                            <em class="icon ni ni-light-fill"></em>
                                                            <span>Next UV</span>
                                                        </button>
                                                    </div>
                                                    <div class="drodown col-2">
                                                        <a href="#"
                                                            class="dropdown-toggle btn btn-white btn-dim btn-outline-light"
                                                            data-toggle="dropdown"><em
                                                                class="icon ni ni-menu-alt-r"></em></a>
                                                        <div class="dropdown-menu dropdown-menu-right">
                                                            <ul class="link-list-opt no-bdr">
                                                                <li>
                                                                    <a href=""  class="justify cutting-all">
                                                                        <span><em class="icon ni ni-unfold-less mr-2"></em>Cutting
                                                                        </span></a>
                                                                    </button>
                                                                </li>
                                                                <li>
                                                                    <a href="" class="justify">
                                                                        <span><em class="icon ni ni-reload-alt mr-2"></em>Re-Proses</span>
                                                                        </button></a>
                                                                </li>
                                                                
                                                            </ul>
                                                        </div>
                                                    </div>

                                                </div>
                                                <div class="row">
                                                    <div class="col-lg-12 text-left">
                                                        <ul class="nav nav-tabs">
                                                            <li class="nav-item">
                                                                <a class="nav-link active tab-finish-toggler"
                                                                    data-toggle="tab" href="#tab-finish">Finish Goods</a>
                                                            </li>
                                                            <li class="nav-item">
                                                                <a class="nav-link tab-reject-toggler" data-toggle="tab"
                                                                    href="#tab-reject">Reject</a>
                                                            </li>
                                                            <li class="nav-item">
                                                                <a class="nav-link tab-susut-toggler" data-toggle="tab"
                                                                    href="#tab-susut">Susut</a>
                                                            </li>
                                                        </ul>
                                                    </div>

                                                </div>
                                                <div class="tab-content mt-2">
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
@endsection

@section('script')
    <script src="https://cdn.datatables.net/1.12.1/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.12.1/js/dataTables.bootstrap4.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script>
        $(".js-select2").select2({
            closeOnSelect: false,
            placeholder: "Placeholder",
            allowHtml: true,
            allowClear: true,
            tags: true // создает новые опции на лету
        });

        function reloadCountSorting(data) {
            $.ajaxSetup({
                headers: {
                    'csrftoken': '{{ csrf_token() }}'
                }
            });
            var token = '{{ Session::token() }}';
            $.ajax({
                url: '{{ route('count-sortir', ['id' => $dataShareLine->id, 'idp' => $dataSorting->id, 'idl' => $dataSorting->id_label]) }}',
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

        function reloadSumFinishSorting(data) {
            $.ajaxSetup({
                headers: {
                    'csrftoken': '{{ csrf_token() }}'
                }
            });
            var token = '{{ Session::token() }}';
            $.ajax({
                url: '{{ route('finish-sortir', ['id' => $dataShareLine->id, 'idp' => $dataSorting->id, 'idl' => $dataSorting->id_label]) }}',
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

        function reloadSumRejectSorting(data) {
            $.ajaxSetup({
                headers: {
                    'csrftoken': '{{ csrf_token() }}'
                }
            });
            var token = '{{ Session::token() }}';
            $.ajax({
                url: '{{ route('reject-sortir', ['id' => $dataShareLine->id, 'idp' => $dataSorting->id, 'idl' => $dataSorting->id_label]) }}',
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

        function reloadSumShrinkSorting(data) {
            $.ajaxSetup({
                headers: {
                    'csrftoken': '{{ csrf_token() }}'
                }
            });
            var token = '{{ Session::token() }}';
            $.ajax({
                url: '{{ route('shrink-sortir', ['id' => $dataShareLine->id, 'idp' => $dataSorting->id, 'idl' => $dataSorting->id_label]) }}',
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
            var popupWindow = null;
            // var table_finish = $('.table-finish').DataTable({
            //     autoWidth: true,
            //     processing: true,
            //     serverSide: true,
            //     ajax: '{{ route('all-finish-sortir', ['id' => $dataShareLine->id, 'idp' => $dataSorting->id, 'idl' => $dataSorting->id_label]) }}',
            // headers: {
            //        'CSRFToken': token
            //    },
            //     columns: [{
            //             data: 'no_bagian',
            //             name: 'sortings.no_bagian',
            //             orderable: true,
            //             searchable: true
            //         },
            //         {
            //             data: 'label_detail',
            //             name: 'label_details.label_detail',
            //             orderable: true,
            //             searchable: true
            //         },
            //         {
            //             data: 'berat_bruto_sorting',
            //             name: 'sortings.berat_bruto_sorting',
            //             orderable: true,
            //             searchable: true
            //         },
            //         {
            //             data: 'berat_keranjang_sorting',
            //             name: 'sortings.berat_keranjang_sorting',
            //             orderable: true,
            //             searchable: true
            //         },
            //         {
            //             data: 'berat_netto_sorting',
            //             name: 'sortings.berat_netto_sorting',
            //             orderable: true,
            //             searchable: true
            //         },
            //         {
            //             data: 'status',
            //             name: 'sortings.status',
            //             orderable: true,
            //             searchable: true
            //         },
            //         {
            //             data: 'save',
            //             name: 'save',
            //             orderable: false,
            //             searchable: false
            //         },
            //         {
            //             data: 'reset',
            //             name: 'reset',
            //             orderable: false,
            //             searchable: false
            //         }
            //     ]
            // });
            // var table_reject = $('.table-reject').DataTable({
            //     autoWidth: true,
            //     processing: true,
            //     serverSide: true,
            //     ajax: '{{ route('all-reject-sortir', ['id' => $dataShareLine->id, 'idp' => $dataSorting->id, 'idl' => $dataSorting->id_label]) }}',
            // headers: {
            //      'CSRFToken': token
            //},
            //columns: [{
            //             data: 'no_bagian',
            //             name: 'sortings.no_bagian',
            //             orderable: true,
            //             searchable: true
            //         },
            //         {
            //             data: 'label_detail',
            //             name: 'label_details.label_detail',
            //             orderable: true,
            //             searchable: true
            //         },
            //         {
            //             data: 'berat_bruto_sorting',
            //             name: 'sortings.berat_bruto_sorting',
            //             orderable: true,
            //             searchable: true
            //         },
            //         {
            //             data: 'berat_keranjang_sorting',
            //             name: 'sortings.berat_keranjang_sorting',
            //             orderable: true,
            //             searchable: true
            //         },
            //         {
            //             data: 'berat_netto_sorting',
            //             name: 'sortings.berat_netto_sorting',
            //             orderable: true,
            //             searchable: true
            //         },
            //         {
            //             data: 'status',
            //             name: 'sortings.status',
            //             orderable: true,
            //             searchable: true
            //         },
            //         {
            //             data: 'save',
            //             name: 'save',
            //             orderable: false,
            //             searchable: false
            //         },
            //         {
            //             data: 'reset',
            //             name: 'reset',
            //             orderable: false,
            //             searchable: false
            //         }
            //     ]
            // });
            // var table_susut = $('.table-susut').DataTable({
            //     autoWidth: true,
            //     processing: true,
            //     serverSide: true,
            //     ajax: '{{ route('all-shrink-sortir', ['id' => $dataShareLine->id, 'idp' => $dataSorting->id, 'idl' => $dataSorting->id_label]) }}',
            //     columns: [{
            //             data: 'no_bagian',
            //             name: 'sortings.no_bagian',
            //             orderable: true,
            //             searchable: true
            //         },
            //         {
            //             data: 'label_detail',
            //             name: 'label_details.label_detail',
            //             orderable: true,
            //             searchable: true
            //         },
            //         {
            //             data: 'finish_netto',
            //             orderable: true,
            //             searchable: true
            //         },
            //         {
            //             data: 'reject_netto',
            //             orderable: true,
            //             searchable: true
            //         },
            //         {
            //             data: 'cracking_netto',
            //             orderable: true,
            //             searchable: true
            //         },
            //         {
            //             data: 'susut',
            //             orderable: true,
            //             searchable: true
            //         },
            //     ]
            // });
            $(document).on('click', '.tab-finish-toggler', function(e) {
                e.preventDefault();
                /* $('.table-finish').DataTable().ajax.reload(null, false);
                $('.table-reject').DataTable().ajax.reload(null, false);
                $('.table-susut').DataTable().ajax.reload(null, false); */
                reloadCountSorting();
                reloadSumFinishSorting();
                reloadSumRejectSorting();
                reloadSumShrinkSorting();
            });
            $(document).on('click', '.tab-reject-toggler', function(e) {
                e.preventDefault();
                /* $('.table-finish').DataTable().ajax.reload(null, false);
                $('.table-reject').DataTable().ajax.reload(null, false);
                $('.table-susut').DataTable().ajax.reload(null, false); */
                reloadCountSorting();
                reloadSumFinishSorting();
                reloadSumRejectSorting();
                reloadSumShrinkSorting();
            });
            $(document).on('click', '.tab-susut-toggler', function(e) {
                e.preventDefault();
                /* $('.table-finish').DataTable().ajax.reload(null, false);
                $('.table-reject').DataTable().ajax.reload(null, false);
                $('.table-susut').DataTable().ajax.reload(null, false); */
                reloadCountSorting();
                reloadSumFinishSorting();
                reloadSumRejectSorting();
                reloadSumShrinkSorting();
            });
            $('.button-finish-searchbarcode').on('click', function(e) {
                e.preventDefault;
                var barcode = $('.finish-searchbarcode').val();
                var barcode_length = $('.finish-searchbarcode').val().length;
                var url_search_barcode =
                    '{{ route('search-finish-sortir', ['id' => $dataShareLine->id, 'idp' => $dataSorting->id, 'idl' => $dataSorting->id_label]) }}';
                if (barcode != '' || barcode_length != 0) {
                    $.ajax({
                        url: url_search_barcode,
                        type: 'GET',
                        _token: token,
                        enctype: 'multipart/form-data',
                        data: {
                            'finish_searchbarcode': barcode
                        },
                        async: true,
                        dataType: 'json',
                        beforeSend: function() {},
                        success: function(data) {
                            if (data.code == 0) {
                                $('.table-finish').DataTable().ajax.reload(null, false);
                                $('.table-reject').DataTable().ajax.reload(null, false);
                                $('.table-susut').DataTable().ajax.reload(null, false);
                                reloadCountSorting();
                                reloadSumFinishSorting();
                                reloadSumRejectSorting();
                                reloadSumShrinkSorting();
                                $('.finish-searchbarcode').select().val('').focus();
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
                                $('.table-susut').DataTable().ajax.reload(null, false);
                                reloadCountSorting();
                                reloadSumFinishSorting();
                                reloadSumRejectSorting();
                                reloadSumShrinkSorting();
                                $('.save-all-row').removeAttr('disabled', 'disabled');
                                $('.finish-searchbarcode').select().val('').focus();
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
                                $('.table-finish').DataTable().ajax.reload(null, false);
                                $('.table-reject').DataTable().ajax.reload(null, false);
                                $('.table-susut').DataTable().ajax.reload(null, false);
                                reloadCountSorting();
                                reloadSumFinishSorting();
                                reloadSumRejectSorting();
                                reloadSumShrinkSorting();
                                $('.finish-searchbarcode').select().val('').focus();
                                Swal.fire({
                                    position: 'top-end',
                                    icon: 'warning',
                                    title: data.message,
                                    showConfirmButton: false,
                                    timer: 3000,
                                    toast: true
                                });
                                //error.play();
                                //clearconsole();
                            }
                        },
                        error: function(data, xhr, status, error) {
                            errorMessageToast();
                            //clearconsole();
                        }
                    });
                }
            });
            $('.finish-searchbarcode').on('input', function() {
                $('.finish-searchbarcode').focus();
            }).on('click', function() {
                $(this).val('').select();
                $('.finish-searchbarcode').focus();
            }).on('keyup', function() {
                $('.finish-searchbarcode')[0].onpaste = e => e.preventDefault();
                let inputStart, inputStop;
                var lastInput;
                let checkValidity = () => {
                    if ($('.finish-searchbarcode').val().length < 7) {
                        $('.finish-searchbarcode').val('');
                    } else {}
                    timeout = false;
                }
                let timeout = false;
                $('.finish-searchbarcode').keypress(function(e) {
                    if (performance.now() - lastInput > 500) {
                        $('.finish-searchbarcode').val('');
                    }
                    lastInput = performance.now();
                    if (!timeout) {
                        timeout = setTimeout(checkValidity, 500);
                    }
                });
            }).on('click', function() {
                $(this).val('').select();
                $('.finish-searchbarcode').focus();
            }).on('keypress', function(e) {
                e.preventDefault;
                setTimeout(() => {
                    $('.button-finish-searchbarcode').click();
                    $('.finish-searchbarcode').val('');
                }, 250);
                if (e.keyCode == "13" || e.key == "13") {
                    $('.button-finish-searchbarcode').click();
                }
            });
            $('.button-reject-searchbarcode').on('click', function(e) {
                e.preventDefault;
                var barcode = $('.reject-searchbarcode').val();
                var barcode_length = $('.reject-searchbarcode').val().length;
                if (barcode != '' || barcode_length != 0) {
                    var url_search_barcode =
                        '{{ route('search-reject-sortir', ['id' => $dataShareLine->id, 'idp' => $dataSorting->id, 'idl' => $dataSorting->id_label]) }}';
                    $.ajax({
                        url: url_search_barcode,
                        type: 'GET',
                        _token: token,
                        enctype: 'multipart/form-data',
                        data: {
                            'reject_searchbarcode': barcode
                        },
                        async: true,
                        dataType: 'json',
                        beforeSend: function() {},
                        success: function(data) {
                            if (data.code == 0) {
                                $('.table-finish').DataTable().ajax.reload(null, false);
                                $('.table-reject').DataTable().ajax.reload(null, false);
                                $('.table-susut').DataTable().ajax.reload(null, false);
                                reloadCountSorting();
                                reloadSumFinishSorting();
                                reloadSumRejectSorting();
                                reloadSumShrinkSorting();
                                $('.reject-searchbarcode').select().val('').focus();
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
                                $('.table-susut').DataTable().ajax.reload(null, false);
                                reloadCountSorting();
                                reloadSumFinishSorting();
                                reloadSumRejectSorting();
                                reloadSumShrinkSorting();
                                $('.save-all-row').removeAttr('disabled', 'disabled');
                                $('.reject-searchbarcode').select().val('').focus();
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
                                $('.table-finish').DataTable().ajax.reload(null, false);
                                $('.table-reject').DataTable().ajax.reload(null, false);
                                $('.table-susut').DataTable().ajax.reload(null, false);
                                reloadCountSorting();
                                reloadSumFinishSorting();
                                reloadSumRejectSorting();
                                reloadSumShrinkSorting();
                                $('.reject-searchbarcode').select().val('').focus();
                                Swal.fire({
                                    position: 'top-end',
                                    icon: 'warning',
                                    title: data.message,
                                    showConfirmButton: false,
                                    timer: 3000,
                                    toast: true
                                });
                                //error.play();
                                //clearconsole();
                            }
                        },
                        error: function(data, xhr, status, error) {
                            errorMessageToast();
                            //clearconsole();
                        }
                    });
                }
            });
            $('.reject-searchbarcode').on('input', function() {
                $('.reject-searchbarcode').focus();
            }).on('click', function() {
                $(this).val('').select();
                $('.reject-searchbarcode').focus();
            }).on('keyup', function() {
                $('.reject-searchbarcode')[0].onpaste = e => e.preventDefault();
                let inputStart, inputStop;
                var lastInput;
                let checkValidity = () => {
                    if ($('.reject-searchbarcode').val().length < 7) {
                        $('.reject-searchbarcode').val('');
                    } else {}
                    timeout = false;
                }
                let timeout = false;
                $('.reject-searchbarcode').keypress(function(e) {
                    if (performance.now() - lastInput > 500) {
                        $('.reject-searchbarcode').val('');
                    }
                    lastInput = performance.now();
                    if (!timeout) {
                        timeout = setTimeout(checkValidity, 500);
                    }
                });
            }).on('keypress', function(e) {
                e.preventDefault;
                setTimeout(() => {
                    $('.button-reject-searchbarcode').click();
                    $('.reject-searchbarcode').val('');
                }, 250);
                if (e.keyCode == "13" || e.key == "13") {
                    $('.button-reject-searchbarcode').click();
                }
            });
            $(document).on('input', '.input-control', function() {
                var idx = $(this).data('idx');
                var idxmax = 0;
                $(".table tr td input[data-idx]").each(function() {
                    var value = $(this).attr("data-idx");
                    idxmax = idxmax < value ? value : idxmax;
                });
                var finish_berat_bruto = parseFloat($('#finish-berat-bruto-sorting-' + idx).val()) || 0;
                var finish_berat_timbangan = parseFloat($('#finish-berat-keranjang-sorting-' + idx)
                    .val()) || 0;
                var finish_berat_netto = parseFloat($('#finish-berat-netto-sorting-' + idx).val()) || 0;
                total_netto_finish = finish_berat_bruto - finish_berat_timbangan;
                $('#finish-berat-netto-sorting-' + idx).val(total_netto_finish);
                $('#finish-berat-bruto-sorting-' + idx).on('click', function() {
                    $(this).select().val('');
                }).on('change', function() {
                    $('#finish-berat-netto-sorting-' + idx).val(total_netto_finish);
                }).on('keyup', function() {
                    let inputStart, inputStop;
                    $('#finish-berat-bruto-sorting-' + idx)[0].onpaste = e => e.preventDefault();
                    var lastInput;
                    let checkValidity = () => {
                        if ($('#finish-berat-bruto-sorting-' + idx).val().length < 1) {
                            $('#finish-berat-bruto-sorting-' + idx).val('');
                        } else {}
                        timeout = false;
                    }
                    let timeout = false;
                    $('#finish-berat-bruto-sorting-' + idx).keypress(function(e) {
                        if (performance.now() - lastInput > 50) {
                            $('#finish-berat-bruto-sorting-' + idx).val('');
                        }
                        lastInput = performance.now();
                        if (!timeout) {
                            timeout = setTimeout(checkValidity, 50);
                        }
                    });
                    $('#finish-berat-netto-sorting-' + idx).val(total_netto_finish);
                    $('#finish-print-button-' + idx).removeClass('disabled').removeAttr('disabled',
                        'disabled').html('<em class="icon ni ni-printer-fill"></em>');
                });
                var reject_berat_bruto = parseFloat($('#reject-berat-bruto-sorting-' + idx).val()) || 0;
                var reject_berat_timbangan = parseFloat($('#reject-berat-keranjang-sorting-' + idx)
                    .val()) || 0;
                var reject_berat_netto = parseFloat($('#reject-berat-netto-sorting-' + idx).val()) || 0;
                total_netto_reject = reject_berat_bruto - reject_berat_timbangan;
                $('#reject-berat-netto-sorting-' + idx).val(total_netto_reject);
                $('#reject-berat-bruto-sorting-' + idx).on('click', function() {
                    $(this).select().val('');
                }).on('change', function() {
                    $('#reject-berat-netto-sorting-' + idx).val(total_netto_reject);
                }).on('keyup', function() {
                    let inputStart, inputStop;
                    $('#reject-berat-bruto-sorting-' + idx)[0].onpaste = e => e.preventDefault();
                    var lastInput;
                    let checkValidity = () => {
                        if ($('#reject-berat-bruto-sorting-' + idx).val().length < 1) {
                            $('#reject-berat-bruto-sorting-' + idx).val('');
                        } else {}
                        timeout = false;
                    }
                    let timeout = false;
                    $('#reject-berat-bruto-sorting-' + idx).keypress(function(e) {
                        if (performance.now() - lastInput > 50) {
                            $('#reject-berat-bruto-sorting-' + idx).val('');
                        }
                        lastInput = performance.now();
                        if (!timeout) {
                            timeout = setTimeout(checkValidity, 50);
                        }
                    });
                    $('#reject-berat-netto-sorting-' + idx).val(total_netto_reject);
                    $('#reject-print-button-' + idx).removeClass('disabled').removeAttr('disabled',
                        'disabled').html('<em class="icon ni ni-printer-fill"></em>');
                });
            });
            $(document).on('click', '.printed', function(e) {
                e.preventDefault();
                var sid = $(this).closest('tr').find('#loop-delete').val();
                var zid = $(this).closest('tr').find('#zid').val();
                var berat_bruto_sorting = $(this).closest('tr').find('.berat-bruto-sorting').val();
                var berat_keranjang_sorting = $(this).closest('tr').find('.berat-keranjang-sorting').val();
                var berat_netto_sorting = $(this).closest('tr').find('.berat-netto-sorting').val();
                var url_save =
                    '{{ route('tambah-sortir', ['id' => $dataShareLine->id, 'idp' => $dataSorting->id, 'idl' => $dataSorting->id_label, ':sid', ':zid']) }}';
                url_save = url_save.replace(':sid', sid);
                url_save = url_save.replace(':zid', zid);
                $.ajax({
                    url: url_save,
                    type: 'GET',
                    _token: token,
                    enctype: 'multipart/form-data',
                    data: {
                        berat_bruto_sorting: berat_bruto_sorting,
                        berat_keranjang_sorting: berat_keranjang_sorting,
                        berat_netto_sorting: berat_netto_sorting,
                    },
                    dataType: 'json',
                    async: true,
                    beforeSend: function() {},
                    success: function(data) {
                        if (data.code == 0) {
                            $('.table-finish').DataTable().ajax.reload(null, false);
                            $('.table-reject').DataTable().ajax.reload(null, false);
                            $('.table-susut').DataTable().ajax.reload(null, false);
                            reloadCountSorting();
                            reloadSumFinishSorting();
                            reloadSumRejectSorting();
                            reloadSumShrinkSorting();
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
                            $('.table-susut').DataTable().ajax.reload(null, false);
                            reloadCountSorting();
                            reloadSumFinishSorting();
                            reloadSumRejectSorting();
                            reloadSumShrinkSorting();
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
                $(this).closest('.berat-bruto-sorting').attr('readonly', 'readonly');
                $(this).closest('.berat-keranjang-sorting').attr('readonly', 'readonly');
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
                var sid = $(this).closest('tr').find('#loop-delete').val();
                var zid = $(this).closest('tr').find('#zid').val();
                var url_delete =
                    '{{ route('hapus-sortir', ['id' => $dataShareLine->id, 'idp' => $dataSorting->id, 'idl' => $dataSorting->id_label, ':sid', ':zid']) }}';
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
                            $('.table-finish').DataTable().ajax.reload(null, false);
                            $('.table-reject').DataTable().ajax.reload(null, false);
                            $('.table-susut').DataTable().ajax.reload(null, false);
                            reloadCountSorting();
                            reloadSumFinishSorting();
                            reloadSumRejectSorting();
                            reloadSumShrinkSorting();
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
                            $('.table-susut').DataTable().ajax.reload(null, false);
                            reloadCountSorting();
                            reloadSumFinishSorting();
                            reloadSumRejectSorting();
                            reloadSumShrinkSorting();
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
                    '{{ route('ultraviolet', ['id' => $dataShareLine->id, 'idp' => $dataSorting->id, 'idl' => $dataSorting->id_label]) }}';
                window.location.href = url_save_all;
            });
            $(document).on('click', '.cutting-all', function(e) {
                e.preventDefault();
                var url_cutting =
                    '{{ route('cutting', ['id' => $dataShareLine->id, 'idp' => $dataSorting->id, 'idl' => $dataSorting->id_label]) }}';
                window.location.href = url_cutting;
            });
        });
    </script>
@endsection
