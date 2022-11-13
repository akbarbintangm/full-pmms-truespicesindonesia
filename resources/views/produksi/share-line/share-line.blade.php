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
                                                    <li class="nk-block-tools-opt">
                                                        <button type="button" data-toggle="modal" data-target="#modal-add"
                                                            class="add-form btn btn-primary"><em
                                                                class="icon ni ni-plus-c"></em><span>Buat
                                                                Form</span>
                                                        </button>
                                                    </li>
                                                    <li class="nk-block-tools-opt">
                                                        <button type="button" data-toggle="modal"
                                                            data-target="#modal-print"
                                                            class="add-form btn btn-secondary"><em
                                                                class="icon ni ni-printer"></em><span>Print Summary</span>
                                                        </button>
                                                    </li>
                                                    <li class="nk-block-tools-opt">
                                                        <button type="button" data-toggle="modal" data-target="#modal-sh"
                                                            class="add-form btn btn-outline-secondary"><em
                                                                class="icon ni ni-globe"></em><span>Sisa Hasil Global</span>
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
                                                            <h6 class="title">Total Produksi</h6>
                                                        </div>
                                                    </div>
                                                    <div class="data">
                                                        <div class="data-group">
                                                            <div class="amount total-production"></div>
                                                            <div class="nk-ecwg6-ck">
                                                                <canvas class="ecommerce-line-chart-s3"
                                                                    id="todayOrders"></canvas>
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
                    </div>
                    <div class="form-group mt-3">
                        <label class="form-label" for="fv-phone">Line</label>
                        <div class="form-control-wrap">
                            <ul class="custom-control-group line-select">
                                <li>Line Kosong</li>
                            </ul>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-xl-6 col-sm-6">
                            <div class="form-group">
                                <label class="form-label" for="email-address">Leader</label>
                                <div class="form-control-wrap">
                                    <select class="leader-select form-control form-control-lg" aria-hidden="true"
                                        data-search="on">
                                        <option value="default_option" disabled>- Pilih Team Lead -</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-6 col-sm-6">
                            <div class="form-group">
                                <label class="form-label" for="default-07">Anggota Line</label>
                                <div class="form-control-wrap">
                                    <select class="user-select form-control form-control-lg"
                                        data-placeholder="Pilih Anggota" multiple="" data-search="on">
                                        <option value="option_select0" disabled>- Pilih Anggota -</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="form-group mt-3">
                        <label class="form-label" for="fv-phone">Jam Kerja</label>
                        <div class="form-control-wrap">
                            <select name="shifts" id="shift" class="shift-select form-control form-control-lg"
                                data-search="on">
                                <option value="default_option" disabled selected>- Pilih Shift -</option>
                            </select>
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
                                <input autocomplete="off" type="text"
                                    class="old-label-update form-control form-control-lg" style="cursor: pointer;"
                                    disabled="disabled">
                            </div>
                            <div class="form-group">
                                <label class="form-label">Line</label>
                                <input autocomplete="off" type="text"
                                    class="old-line-update form-control form-control-lg" style="cursor: pointer;"
                                    disabled="disabled">
                            </div>
                            <div class="form-group">
                                <label class="form-label">Leader</label>
                                <input autocomplete="off" type="text"
                                    class="old-leader-update form-control form-control-lg" style="cursor: pointer;"
                                    disabled="disabled">
                            </div>
                            <div class="form-group">
                                <label class="form-label">Anggota Line</label>
                                <input autocomplete="off" type="text"
                                    class="old-lines-update form-control form-control-lg" style="cursor: pointer;"
                                    disabled="disabled">
                            </div>
                            <div class="form-group">
                                <label class="form-label">Jam Kerja</label>
                                <input autocomplete="off" type="text"
                                    class="old-work-update form-control form-control-lg" style="cursor: pointer;"
                                    disabled="disabled">
                            </div>
                            <div class="form-group">
                                <label class="form-label">Supervisor</label>
                                <input autocomplete="off" type="text"
                                    class="old-supervisor-update form-control form-control-lg" style="cursor: pointer;"
                                    disabled="disabled">
                            </div>
                        </div>
                        <div class="col-lg-8">
                            <h4>Data Baru</h4>
                            <input autocomplete="off" type="number" name="id" id="id" class="form-control"
                                hidden>
                            <div class="form-group">
                                <label class="form-label" for="email-address">Label</label>
                                <select class="label-select label-select-update form-control form-control-lg"
                                    style="cursor: pointer;">
                                    <option value="default_option" disabled selected>- Cari Label -</option>
                                </select>
                            </div>
                            <div class="form-group mt-3">
                                <label class="form-label" for="fv-phone">Line</label>
                                <div class="form-control-wrap">
                                    <ul class="custom-control-group line-select-update">
                                        <li>Line Kosong</li>
                                    </ul>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-xl-6 col-sm-6">
                                    <div class="form-group">
                                        <label class="form-label" for="email-address">Leader</label>
                                        <div class="form-control-wrap">
                                            <select class="leader-select leader-select-update form-control form-control-lg"
                                                aria-hidden="true" data-search="on">
                                                <option value="default_option" disabled>- Pilih Team Lead -</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-xl-6 col-sm-6">
                                    <div class="form-group">
                                        <label class="form-label" for="default-07">Anggota Line</label>
                                        <div class="form-control-wrap">
                                            <select class="user-select user-select-update form-control form-control-lg"
                                                data-placeholder="Pilih Anggota" multiple="" data-search="on">
                                                <option value="option_select0" disabled>- Pilih Anggota -</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group mt-3">
                                <label class="form-label" for="fv-phone">Jam Kerja</label>
                                <div class="form-control-wrap">
                                    <select name="shifts" id="shift_update"
                                        class="shift-select shift-select-update form-control form-control-lg"
                                        data-search="on">
                                        <option value="default_option" disabled selected>- Pilih Shift -</option>
                                    </select>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="form-label" for="email-address">Supervisor</label>
                                <div class="form-control-wrap">
                                    <select class="supervisor-select supervisor-select-update form-control form-control-lg"
                                        data-search="on">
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

    <div class="modal fade" id="modal-print">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Laporan Harian Produksi - Summary</h5>
                    <button class="close button-close-modal" data-dismiss="modal" aria-label="Close">
                        <em class="icon ni ni-cross"></em>
                    </button>
                </div>
                <div class="modal-body">
                    <form class="form-validate is-alter">
                        <div class="form-group">
                            <label class="form-label">No. PO / Label</label>
                            <div class="form-control-wrap">
                                <select class="label-select  label-select-summary form-control" data-search="on"></select>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-lg">
                                <label class="form-label">Shift</label>
                                <div class="form-control-wrap">
                                    <select class="shift-select label-select-summary form-control"
                                        data-search="on"></select>
                                </div>
                            </div>
                            <div class="col-lg">
                                <label class="form-label">Supervisor</label>
                                <div class="form-control-wrap">
                                    <select class="supervisor-select label-select-summary form-control"
                                        data-search="on"></select>
                                </div>
                            </div>
                        </div>
                        <div class="row text-right">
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

    <div class="modal fade" id="modal-sh">
        <div class="modal-dialog modal-xl" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Sisa Hasil Global</h5>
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

                        <div class="row text-right">
                            <div class="col">
                                <div class="form-group text-right mt-3">
                                    <button type="button" data-dismiss="modal" data-toggle="modal"
                                        data-target="#modal-sh-next" class="btn btn-lg btn-primary"><em
                                            class="icon ni ni-arrow-from-right mr-2"></em>Next</button>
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

    <div class="modal fade" id="modal-sh-next">
        <div class="modal-dialog modal-xl" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Data Sisa Hasil</h5>
                    <button class="close button-close-modal" data-dismiss="modal" aria-label="Close">
                        <em class="icon ni ni-cross"></em>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="col-xxl-12">
                        <div class="card card-preview">
                            <div class="card-inner">
                                <ul class="nav nav-tabs">
                                    <li class="nav-item">
                                        <a class="nav-link active tab-sisa-finish-toggler" data-toggle="tab"
                                            href="#tab-sisa-finish">Finish Goods</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link tab-sisa-reject-toggler" data-toggle="tab"
                                            href="#tab-sisa-reject">Reject</a>
                                    </li>
                                </ul>
                                <div class="tab-content">
                                    <div class="tab-pane active" id="tab-sisa-finish">
                                        <div class="table-responsive">
                                            <table class="display table w-100 table-sisa-finish">
                                                <thead>
                                                    <tr>
                                                        <th class="text-center">No.</th>
                                                        <th class="text-center">By Product</th>
                                                        <th class="text-center">Label (Y)</th>
                                                        <th class="text-center">Sisa Hasil</th>
                                                        <th class="text-center">Ketentuan Karung</th>
                                                        <th class="text-center">Hasil</th>
                                                        <th class="text-center">Printed By</th>
                                                        <th class="text-center">Aksi</th>
                                                    </tr>
                                                </thead>
                                                <tbody class="table-body">
                                                    <tr>
                                                        <td>1</td>
                                                        <td>Nutmeg BWP</td>
                                                        <td>Y.NB.HDR.0114/201022/SHi.1/1</td>
                                                        <td>19 Kg</td>
                                                        <td>
                                                            <select name="" class="form-select form-control" id="">
                                                                <option value="- Pilih Berat Karung - " selected disabled>- Pilih Berat Karung - </option>
                                                                <optgroup label="Bunga Pala / Mace"></optgroup>
                                                                <option value="10.04">10,04 Kg</option>
                                                                <optgroup label="Shell"></optgroup>
                                                                <option value="15">15 Kg</option>
                                                                <optgroup label="Pala"></optgroup>
                                                                <option value="25.1">25,1 Kg</option>
                                                                <option value="50.2">50,2 Kg</option>
                                                            </select>
                                                        </td>
                                                        <td>10</td>
                                                        <td>Administrator <br> {{ date('l, d M Y - g:i A') }}</td>
                                                        <td><button class="btn btn-primary"><i
                                                                    class="icon ni ni-printer mr-2"></i><i class="icon ni ni-check"></i></button>
                                                                    <button class="btn btn-danger"><i
                                                                    class="icon ni ni-undo mr-2"></i><i class="icon ni ni-check"></i></button>
                                                        </td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                    <div class="tab-pane" id="tab-sisa-reject">
                                        <ul class="nav nav-tabs">
                                            <li class="nav-item">
                                                <a class="nav-link active tab-sorting-cutting-toggler" data-toggle="tab"
                                                    href="#tab-sorting-cutting">Sortir / Cutting</a>
                                            </li>
                                            <li class="nav-item">
                                                <a class="nav-link tab-ultraviolet-toggler" data-toggle="tab"
                                                    href="#tab-ultraviolet">Ultraviolet</a>
                                            </li>
                                        </ul>
                                        <div class="tab-content">

                                            <div class="tab-pane active" id="tab-sorting-cutting">
                                                <div class="table-responsive-xl">
                                                    <table class="display table w-100 table-sorting-cutting-reject">
                                                        <thead>
                                                            <tr>
                                                                <th>No.</th>
                                                                <th>By Product</th>
                                                                <th>Label (Z)</th>
                                                                <th>Total Sisa Hasil (Kg)</th>
                                                                <th>Printed By</th>
                                                                <th>Aksi</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody class="table-body">
                                                            <tr>
                                                                <td>1</td>
                                                                <td>Nutmeg BWP</td>
                                                                <td>Z.NB.HDR.0114/201022/1</td>
                                                                <td>10 Kg</td>
                                                                <td>Administrator <br> {{ date('l, d M Y - g:i A') }}
                                                                </td>
                                                                <td><button class="btn btn-secondary"><i
                                                                            class="icon ni ni-printer mr-2"></i>
                                                                        Print</button>
                                                                </td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                            <div class="tab-pane" id="tab-ultraviolet">
                                                <div class="table-responsive-xl">
                                                    <table class="display table w-100 table-ultraviolet-reject">
                                                        <thead>
                                                            <tr>
                                                            <tr>
                                                                <th>No.</th>
                                                                <th>By Product</th>
                                                                <th>Label (Z)</th>
                                                                <th>Total Sisa Hasil (Kg)</th>
                                                                <th>Printed By</th>
                                                                <th>Aksi</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody class="table-body">
                                                            <tr>
                                                                <td>1</td>
                                                                <td>Nutmeg BWP</td>
                                                                <td>Z.NB.HDR.0114/201022/1</td>
                                                                <td>10 Kg</td>
                                                                <td>Administrator <br> {{ date('l, d M Y') }}
                                                                </td>
                                                                <td><button class="btn btn-secondary"><i
                                                                            class="icon ni ni-printer mr-2"></i>
                                                                        Print</button>
                                                                </td>
                                                            </tr>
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
            $('.label-select').val('');
            $('.leader-select').val('');
            $('.user-select').val('');
            $('.supervisor-select').val('');
            /* $('input:radio[name=lines]').val('');
            $('input:radio[name=shifts]').val('');
            $('input:radio[name=lines_update]').val('');
            $('input:radio[name=shifts_update]').val(''); */
        }

        function reloadLines(data) {
            $.ajaxSetup({
                headers: {
                    'csrftoken': '{{ csrf_token() }}'
                }
            });
            var token = '{{ Session::token() }}';
            $.ajax({
                url: '{{ route('lines-share-line') }}',
                method: 'GET',
                _token: token,
                data: {},
                async: true,
                dataType: 'json',
                beforeSend: function() {
                    $('.line-select').html('Loading Data Line...');
                },
                success: function(data) {
                    $.each(data.elements, function(index, value) {
                        $('.line-select').html(value.elements);
                    });
                },
                error: function(data, xhr, status, error) {
                    errorMessageToast();
                    //error.play();
                    //clearconsole();
                }
            });
            return data;
        }

        function reloadLinesUpdate(data) {
            $.ajaxSetup({
                headers: {
                    'csrftoken': '{{ csrf_token() }}'
                }
            });
            var token = '{{ Session::token() }}';
            $.ajax({
                url: '{{ route('lines-update-share-line') }}',
                method: 'GET',
                _token: token,
                data: {},
                async: true,
                dataType: 'json',
                beforeSend: function() {
                    $('.line-select-update').html('Loading Data Line...');
                },
                success: function(data) {
                    $.each(data.elements, function(index, value) {
                        $('.line-select-update').html(value.elements);
                    });
                },
                error: function(data, xhr, status, error) {
                    errorMessageToast();
                    //error.play();
                    //clearconsole();
                }
            });
            return data;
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
        $(document).ready(function() {
            $.ajaxSetup({
                headers: {
                    'csrftoken': '{{ csrf_token() }}'
                }
            });
            var token = '{{ Session::token() }}';
            reloadLines();
            reloadLinesUpdate();
            reloadCountShareLine();
            $('.shift-select').select2({
                placeholder: 'Pilih Shift',
                ajax: {
                    url: '{{ route('shift-share-line') }}',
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
            $(document).on('click', '.add-form', function(e) {
                reloadLines();
            });
            $(document).on('click', '.button-save', function(e) {
                e.preventDefault();
                var id_label = $('.label-select').val();
                var line = $('input:radio[name=lines]:checked').val();
                var id_leader = $('.leader-select').val();
                var id_user_line = $('.user-select').val();
                var id_supervisor = $('.supervisor-select').val();
                /* var shift = $('input:radio[name=shifts]:checked').val(); */
                var shift = $('.shift-select').val();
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
                reloadLinesUpdate();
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
                $('.old-work-update').val(shift);
                $('#id').val(id);
            });
            $(document).on('click', '.button-update', function(e) {
                e.preventDefault();
                var id = $('#id').val();
                var id_label_update = $('.label-select-update').val();
                var line_update = $('input:radio[name=lines_update]:checked').val();
                var id_leader_update = $('.leader-select-update').val();
                var id_user_line_update = $('.user-select-update').val();
                var id_supervisor_update = $('.supervisor-select-update').val();
                //var shift_update = $('input:radio[name=shifts_update]:checked').val();
                var shift_update = $('.shift-select-update').val();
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
            $(document).on('click', '.btn-summary-print', function(e) {
                e.preventDefault();
                var label = $(this).closest('#modal-print').find('.label-select').val();
                var shift = $(this).closest('#modal-print').find('.shift-select').val();
                var supervisor = $(this).closest('#modal-print').find('.supervisor-select').val();
                var url =
                    '{{ route('production-summary') }}?label=:label&shift=:shift&supervisor=:supervisor';
                url = url.replace(':label', label);
                url = url.replace(':shift', shift);
                url = url.replace(':supervisor', supervisor);
                // url = url.replace(':label', label);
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
